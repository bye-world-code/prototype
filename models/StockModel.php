<?php
require_once __DIR__ . '/../config/db.php';

class StockModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    public function listByBank(int $bankId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM blood_stock WHERE bank_id = :bank_id ORDER BY blood_group');
        $stmt->execute([':bank_id' => $bankId]);
        return $stmt->fetchAll();
    }

    public function upsert(int $bankId, string $bloodGroup, int $quantity): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO blood_stock (bank_id, blood_group, quantity, last_updated) VALUES (:bank_id, :blood_group, :quantity, NOW())
            ON DUPLICATE KEY UPDATE quantity = VALUES(quantity), last_updated = NOW()');
        $stmt->execute([
            ':bank_id' => $bankId,
            ':blood_group' => $bloodGroup,
            ':quantity' => $quantity,
        ]);
    }
}
?>
