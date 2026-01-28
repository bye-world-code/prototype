<?php
require_once __DIR__ . '/../models/StockModel.php';
require_once __DIR__ . '/../models/RequestModel.php';
require_once __DIR__ . '/../models/NotificationModel.php';

class BankController
{
    private StockModel $stock;
    private RequestModel $requests;
    private NotificationModel $notifications;

    public function __construct()
    {
        $this->stock = new StockModel();
        $this->requests = new RequestModel();
        $this->notifications = new NotificationModel();
    }

    public function listStock(int $bankId): array
    {
        return $this->stock->listByBank($bankId);
    }

    public function updateStock(int $bankId, string $group, int $qty): void
    {
        $this->stock->upsert($bankId, $group, $qty);
    }

    public function listRequests(int $bankId): array
    {
        return $this->requests->listForTarget($bankId);
    }

    public function updateRequestStatus(int $requestId, string $status): void
    {
        $this->requests->updateStatus($requestId, $status);
    }

    public function notifySeeker(array $data): void
    {
        $this->notifications->create($data);
    }
}
?>
