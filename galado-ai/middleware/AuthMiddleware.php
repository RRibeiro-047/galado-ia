<?php
use Firebase\JWT\JWT;
class AuthMiddleware {
    protected $jwtSecret;
    public function __construct($jwtSecret) { $this->jwtSecret = $jwtSecret; }
    public function authenticate() {
        $h = getallheaders();
        if (empty($h['Authorization']) && empty($h['authorization'])) return null;
        $auth = $h['Authorization'] ?? $h['authorization'];
        if (!preg_match('/Bearer\s+(\S+)/', $auth, $m)) return null;
        $token = $m[1];
        try {
            $payload = JWT::decode($token, $this->jwtSecret, ['HS256']);
            return $payload->sub ?? null;
        } catch (Exception $e) {
            return null;
        }
    }
}
