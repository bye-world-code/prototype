<?php
require_once __DIR__ . '/../config/db.php';

class UserModel
{
    public PDO $pdo;

    public function __construct()
    {
        $this->pdo = getPDO();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO users (name, email, password_hash, contact, location, role, status, created_at) VALUES (:name, :email, :password_hash, :contact, :location, :role, :status, NOW())');
        $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':password_hash' => $data['password_hash'],
            ':contact' => $data['contact'],
            ':location' => $data['location'],
            ':role' => $data['role'],
            ':status' => $data['status'] ?? 'active',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE user_id = :id');
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function listAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM users ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function updateStatus(int $userId, string $status): void
    {
        $stmt = $this->pdo->prepare('UPDATE users SET status = :status WHERE user_id = :id');
        $stmt->execute([':status' => $status, ':id' => $userId]);
    }

    public function updateBasics(int $userId, array $data): void
    {
        $stmt = $this->pdo->prepare('UPDATE users SET name = :name, contact = :contact, location = :location WHERE user_id = :id');
        $stmt->execute([
            ':name' => $data['name'],
            ':contact' => $data['contact'],
            ':location' => $data['location'],
            ':id' => $userId,
        ]);
    }

    public function upsertDonorProfile(int $userId, array $data): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO donor_profile (donor_id, blood_group, last_donation_date) VALUES (:id, :blood_group, :last_donation_date)
            ON DUPLICATE KEY UPDATE blood_group = VALUES(blood_group), last_donation_date = VALUES(last_donation_date)');
        $stmt->execute([
            ':id' => $userId,
            ':blood_group' => $data['blood_group'],
            ':last_donation_date' => $data['last_donation_date'],
        ]);
    }

    public function upsertSeekerProfile(int $userId, array $data): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO seeker_profile (seeker_id, notes, address_details) VALUES (:id, :notes, :address_details)
            ON DUPLICATE KEY UPDATE notes = VALUES(notes), address_details = VALUES(address_details)');
        $stmt->execute([
            ':id' => $userId,
            ':notes' => $data['notes'],
            ':address_details' => $data['address_details'],
        ]);
    }

    public function upsertBankProfile(int $userId, array $data): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO bloodbank_profile (bank_id, bank_name, address, operating_hours) VALUES (:id, :bank_name, :address, :operating_hours)
            ON DUPLICATE KEY UPDATE bank_name = VALUES(bank_name), address = VALUES(address), operating_hours = VALUES(operating_hours)');
        $stmt->execute([
            ':id' => $userId,
            ':bank_name' => $data['bank_name'],
            ':address' => $data['address'],
            ':operating_hours' => $data['operating_hours'],
        ]);
    }

    public function getDonorProfile(int $userId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM donor_profile WHERE donor_id = :id');
        $stmt->execute([':id' => $userId]);
        $profile = $stmt->fetch();
        return $profile ?: null;
    }

    public function getSeekerProfile(int $userId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM seeker_profile WHERE seeker_id = :id');
        $stmt->execute([':id' => $userId]);
        $profile = $stmt->fetch();
        return $profile ?: null;
    }

    public function getBankProfile(int $userId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM bloodbank_profile WHERE bank_id = :id');
        $stmt->execute([':id' => $userId]);
        $profile = $stmt->fetch();
        return $profile ?: null;
    }
}
?>
