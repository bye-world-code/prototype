<?php
require_once __DIR__ . '/../config/db.php';

class RequestModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO requests (seeker_id, target_id, target_type, blood_group, units_needed, urgency, message, status, created_at) VALUES (:seeker_id, :target_id, :target_type, :blood_group, :units_needed, :urgency, :message, :status, NOW())');
        $stmt->execute([
            ':seeker_id' => $data['seeker_id'],
            ':target_id' => $data['target_id'],
            ':target_type' => $data['target_type'],
            ':blood_group' => $data['blood_group'],
            ':units_needed' => $data['units_needed'],
            ':urgency' => $data['urgency'],
            ':message' => $data['message'],
            ':status' => $data['status'] ?? 'pending',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function listForTarget(int $targetId): array
    {
        $stmt = $this->pdo->prepare('SELECT r.*, u.name AS seeker_name FROM requests r JOIN users u ON r.seeker_id = u.user_id WHERE r.target_id = :target_id ORDER BY r.created_at DESC');
        $stmt->execute([':target_id' => $targetId]);
        return $stmt->fetchAll();
    }

    public function listForSeeker(int $seekerId): array
    {
        $stmt = $this->pdo->prepare('SELECT r.*, u.name AS target_name FROM requests r JOIN users u ON r.target_id = u.user_id WHERE r.seeker_id = :seeker_id ORDER BY r.created_at DESC');
        $stmt->execute([':seeker_id' => $seekerId]);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $requestId, string $status): void
    {
        $stmt = $this->pdo->prepare('UPDATE requests SET status = :status WHERE request_id = :id');
        $stmt->execute([':status' => $status, ':id' => $requestId]);
    }

    public function findById(int $requestId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM requests WHERE request_id = :id');
        $stmt->execute([':id' => $requestId]);
        $request = $stmt->fetch();
        return $request ?: null;
    }
}
?>
