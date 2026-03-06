<?php
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../core/AuthManager.php';
$config = require __DIR__ . '/../../config/env.php';
$pdo = $pdo ?? (require __DIR__ . '/../../config/database.php');
$body = json_decode(file_get_contents('php://input'), true);
if (!$body) { http_response_code(400); echo json_encode(['error'=>'invalid_json']); exit; }
if (empty($body['name']) || empty($body['email']) || empty($body['password'])) { http_response_code(400); echo json_encode(['error'=>'missing']); exit; }
$auth = new AuthManager($pdo, $config['JWT_SECRET']);
try {
    $id = $auth->register($body['name'], $body['email'], $body['password']);
    echo json_encode(['id'=>$id]);
} catch (Exception $e) {
    http_response_code(500); echo json_encode(['error'=>$e->getMessage()]);
}
