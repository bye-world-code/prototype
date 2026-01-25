<?php
require 'config.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM donors WHERE id = ?');
    $stmt->execute([$id]);
}

header('Location: admin_view.php');
exit;
