<?php
require_once __DIR__ . '/../models/RequestModel.php';
require_once __DIR__ . '/../models/NotificationModel.php';

class SeekerController
{
    private RequestModel $requests;
    private NotificationModel $notifications;

    public function __construct()
    {
        $this->requests = new RequestModel();
        $this->notifications = new NotificationModel();
    }

    public function createRequest(array $data): int
    {
        return $this->requests->create($data);
    }

    public function listRequests(int $seekerId): array
    {
        return $this->requests->listForSeeker($seekerId);
    }

    public function notifySeeker(array $data): void
    {
        $this->notifications->create($data);
    }
}
?>
