<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/AssessmentModel.php';

class AdminController
{
    private UserModel $users;
    private AssessmentModel $assessments;

    public function __construct()
    {
        $this->users = new UserModel();
        $this->assessments = new AssessmentModel();
    }

    public function listUsers(): array
    {
        return $this->users->listAll();
    }

    public function addUser(array $data): int
    {
        $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->users->create($data);
    }

    public function deactivateUser(int $userId): void
    {
        $this->users->updateStatus($userId, 'deactivated');
    }

    public function activateUser(int $userId): void
    {
        $this->users->updateStatus($userId, 'active');
    }

    public function addAssessment(array $data): int
    {
        return $this->assessments->create($data);
    }

    public function listAssessments(int $donorId): array
    {
        return $this->assessments->listByDonor($donorId);
    }
}
?>
