<?php
require_once __DIR__ . '/functions.php';
require_login();

$connection = db();
$bloodGroup = trim($_GET['blood_group'] ?? '');
$city = trim($_GET['city'] ?? '');

$query = 'SELECT full_name, age, gender, blood_group, contact_number, city FROM donors WHERE 1=1';
$params = [];
$types = '';

if ($bloodGroup !== '') {
    $query .= ' AND blood_group = ?';
    $params[] = $bloodGroup;
    $types .= 's';
}

if ($city !== '') {
    $query .= ' AND city LIKE ?';
    $params[] = '%' . $city . '%';
    $types .= 's';
}

$query .= ' ORDER BY full_name ASC';

$stmt = $connection->prepare($query);

if ($params) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$donors = [];

while ($row = $result->fetch_assoc()) {
    $donors[] = $row;
}

$stmt->close();

header('Content-Type: application/json');
echo json_encode($donors);
