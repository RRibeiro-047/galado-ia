<?php
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../config/env.php';
require __DIR__ . '/../../middleware/AuthMiddleware.php';
$pdo = $pdo ?? (require __DIR__ . '/../../config/database.php');
$config = require __DIR__ . '/../../config/env.php';
$auth = new AuthMiddleware($config['JWT_SECRET']);
$uid = $auth->authenticate();
if (!$uid) { http_response_code(401); echo json_encode(['error'=>'unauth']); exit; }
// In a real app check is_admin bit
$users = $pdo->query('SELECT COUNT(*) AS c FROM users')->fetchColumn();
$convs = $pdo->query('SELECT COUNT(*) AS c FROM conversations')->fetchColumn();
$logs = @file_get_contents(__DIR__ . '/../../storage/logs/system.log');
echo json_encode(['users'=> (int)$users, 'conversations'=> (int)$convs, 'logs_preview'=> substr($logs, -2000)]);
