<?php
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../config/env.php';
require __DIR__ . '/../../core/Logger.php';
require __DIR__ . '/../../core/MemoryManager.php';
require __DIR__ . '/../../core/ContextManager.php';
require __DIR__ . '/../../core/CommandRouter.php';
require __DIR__ . '/../../core/AIEngine.php';
require __DIR__ . '/../../services/OpenAIService.php';
require __DIR__ . '/../../commands/TimeCommand.php';
require __DIR__ . '/../../commands/DateCommand.php';
require __DIR__ . '/../../commands/SearchCommand.php';
require __DIR__ . '/../../commands/OpenWebsiteCommand.php';
require __DIR__ . '/../../middleware/AuthMiddleware.php';

$config = require __DIR__ . '/../../config/env.php';
$pdo = $pdo ?? (require __DIR__ . '/../../config/database.php');
$logger = new Logger(__DIR__ . '/../../storage/logs');
$memory = new MemoryManager($pdo);
$context = new ContextManager($memory);
$openai = new OpenAIService($config['OPENAI_KEY']);
$ai = new AIEngine($openai, $logger);
$router = new CommandRouter();
$router->register(new TimeCommand());
$router->register(new DateCommand());
$router->register(new SearchCommand());
$router->register(new OpenWebsiteCommand());

$authM = new AuthMiddleware($config['JWT_SECRET']);
$userId = $authM->authenticate();
if (!$userId) { http_response_code(401); echo json_encode(['error'=>'unauth']); exit; }

$body = json_decode(file_get_contents('php://input'), true);
if (empty($body['text'])) { http_response_code(400); echo json_encode(['error'=>'missing_text']); exit; }
$text = $body['text'];

// Wake word check
if (!preg_match('/\bgalado\b/i', $text)) {
    echo json_encode(['type'=>'ignore','message'=>'missing_wake_word']);
    exit;
}

// strip wake word
$text = preg_replace('/\bgalado\b\s*/i','', $text);

// Try command router
$res = $router->route($userId, $text);
if ($res) {
    // Persist conversation
    $memory->addMessage($userId, 'user', $text);
    $memory->addMessage($userId, 'assistant', $res['message'] ?? json_encode($res));
    echo json_encode($res);
    exit;
}

// Fallback to AI
$history = $context->buildContext($userId, 10);
$history[] = ['role'=>'user','content'=>$text];
$aiResp = $ai->ask($history);
$memory->addMessage($userId, 'user', $text);
$memory->addMessage($userId, 'assistant', $aiResp);
echo json_encode(['type'=>'speech','message'=>$aiResp]);
