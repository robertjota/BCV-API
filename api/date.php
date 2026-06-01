<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

if (!isset($_GET['date'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Parameter date is required']);
    exit;
}

$date = $_GET['date'];

$stmt = $pdo->prepare("SELECT * FROM exchange_rates WHERE rate_date = :date LIMIT 1");
$stmt->execute(['date' => $date]);
$rate = $stmt->fetch();

if (!$rate) {
    http_response_code(404);
    echo json_encode(['error' => 'No rates found for this date']);
    exit;
}

echo json_encode($rate);
