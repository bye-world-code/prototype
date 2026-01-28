<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function register(array $data): int
    {
        $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->users->create($data);
    }

    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->users->findByEmail($email);
        if (!$user) {
            return null;
        }
        if ($user['status'] !== 'active') {
            return ['error' => 'deactivated'];
        }
        if (!password_verify($password, $user['password_hash'])) {
            return null;
        }
        return $user;
    }
}
?>
