<?php
require_once __DIR__ . '/../config/db.php';

class NotificationModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO notifications (sender_id, receiver_id, type, message, is_read, created_at, request_id) VALUES (:sender_id, :receiver_id, :type, :message, :is_read, NOW(), :request_id)');
        $stmt->execute([
            ':sender_id' => $data['sender_id'],
            ':receiver_id' => $data['receiver_id'],
            ':type' => $data['type'],
            ':message' => $data['message'],
            ':is_read' => $data['is_read'] ?? 0,
            ':request_id' => $data['request_id'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function listForUser(int $userId): array
    {
        $stmt = $this->pdo->prepare('SELECT n.*, u.name AS sender_name FROM notifications n LEFT JOIN users u ON n.sender_id = u.user_id WHERE receiver_id = :receiver_id ORDER BY created_at DESC');
        $stmt->execute([':receiver_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function markRead(int $notificationId, int $userId): void
    {
        $stmt = $this->pdo->prepare('UPDATE notifications SET is_read = 1 WHERE notification_id = :id AND receiver_id = :user_id');
        $stmt->execute([':id' => $notificationId, ':user_id' => $userId]);
    }
}
?>
