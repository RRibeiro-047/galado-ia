<?php
class MemoryManager {
    protected $pdo;
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }
    public function addMessage($userId, $role, $message) {
        $stmt = $this->pdo->prepare('INSERT INTO conversations (user_id, role, message, timestamp) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$userId, $role, $message]);
    }
    public function getRecent($userId, $limit = 10) {
        $stmt = $this->pdo->prepare('SELECT role, message, timestamp FROM conversations WHERE user_id = ? ORDER BY id DESC LIMIT ?');
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();
        return array_reverse($rows);
    }
}
