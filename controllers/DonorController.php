<?php
require_once __DIR__ . '/../models/NotificationModel.php';
require_once __DIR__ . '/../models/RequestModel.php';

class DonorController
{
    private NotificationModel $notifications;
    private RequestModel $requests;

    public function __construct()
    {
        $this->notifications = new NotificationModel();
        $this->requests = new RequestModel();
    }

    public function listNotifications(int $userId): array
    {
        return $this->notifications->listForUser($userId);
    }

    public function markNotificationRead(int $notificationId, int $userId): void
    {
        $this->notifications->markRead($notificationId, $userId);
    }

    public function listRequests(int $donorId): array
    {
        return $this->requests->listForTarget($donorId);
    }

    public function updateRequestStatus(int $requestId, string $status): void
    {
        $this->requests->updateStatus($requestId, $status);
    }
}
?>
