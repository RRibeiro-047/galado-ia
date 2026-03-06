<?php
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../../core/AuthManager.php';
$config = require __DIR__ . '/../../config/env.php';
$pdo = $pdo ?? (require __DIR__ . '/../../config/database.php');
$body = json_decode(file_get_contents('php://input'), true);
if (!$body) { http_response_code(400); echo json_encode(['error'=>'invalid_json']); exit; }
if (empty($body['email']) || empty($body['password'])) { http_response_code(400); echo json_encode(['error'=>'missing']); exit; }
$auth = new AuthManager($pdo, $config['JWT_SECRET']);
$token = $auth->login($body['email'], $body['password']);
if (!$token) { http_response_code(401); echo json_encode(['error'=>'invalid_credentials']); exit; }
echo json_encode(['token'=>$token]);
