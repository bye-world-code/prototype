<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/middleware/auth.php';
requireLogin();
$user = currentUser();

switch ($user['role']) {
    case ROLE_ADMIN:
        header('Location: /admin/users.php');
        exit;
    case ROLE_BANK:
        header('Location: /bank/stock.php');
        exit;
    case ROLE_DONOR:
        header('Location: /donor/requests.php');
        exit;
    case ROLE_SEEKER:
        header('Location: /seeker/search_donors.php');
        exit;
    default:
        header('Location: /access_denied.php');
        exit;
}
?>
