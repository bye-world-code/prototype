<?php
require_once __DIR__ . '/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin_view.php');
    exit();
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    set_flash('Invalid donor selection.', 'error');
    header('Location: admin_view.php');
    exit();
}

$connection = db();
$connection->begin_transaction();

try {
    $stmt = $connection->prepare('SELECT user_id FROM donors WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $donor = $result->fetch_assoc();
    $stmt->close();

    $deleteDonor = $connection->prepare('DELETE FROM donors WHERE id = ?');
    $deleteDonor->bind_param('i', $id);
    $deleteDonor->execute();
    $deleteDonor->close();

    if (!empty($donor['user_id'])) {
        $deleteUser = $connection->prepare('DELETE FROM users WHERE id = ?');
        $deleteUser->bind_param('i', $donor['user_id']);
        $deleteUser->execute();
        $deleteUser->close();
    }

    $connection->commit();
    set_flash('Donor deleted successfully.');
} catch (Throwable $e) {
    $connection->rollback();
    set_flash('Unable to delete donor right now.', 'error');
}

header('Location: admin_view.php');
exit();
