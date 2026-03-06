<?php
use Firebase\JWT\JWT;

class AuthManager {
    protected $pdo;
    protected $jwtSecret;
    public function __construct(PDO $pdo, $jwtSecret) {
        $this->pdo = $pdo;
        $this->jwtSecret = $jwtSecret;
    }
    public function register($name, $email, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare('INSERT INTO users (name,email,password,created_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$name,$email,$hash]);
        return $this->pdo->lastInsertId();
    }
    public function login($email, $password) {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password'])) return false;
        $now = time();
        $payload = [
            'iat'=>$now,
            'exp'=>$now + 60*60*24,
            'sub'=>$user['id']
        ];
        return JWT::encode($payload, $this->jwtSecret, 'HS256');
    }
}
