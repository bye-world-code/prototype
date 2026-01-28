<?php
require_once __DIR__ . '/../config/db.php';

class AssessmentModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO assessments (donor_id, admin_id, assessment_date, health_metrics, result) VALUES (:donor_id, :admin_id, :assessment_date, :health_metrics, :result)');
        $stmt->execute([
            ':donor_id' => $data['donor_id'],
            ':admin_id' => $data['admin_id'],
            ':assessment_date' => $data['assessment_date'],
            ':health_metrics' => $data['health_metrics'],
            ':result' => $data['result'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function listByDonor(int $donorId): array
    {
        $stmt = $this->pdo->prepare('SELECT a.*, u.name AS admin_name FROM assessments a JOIN users u ON a.admin_id = u.user_id WHERE donor_id = :donor_id ORDER BY assessment_date DESC');
        $stmt->execute([':donor_id' => $donorId]);
        return $stmt->fetchAll();
    }
}
?>
