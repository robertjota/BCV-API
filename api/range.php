<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

if (!isset($_GET['from'], $_GET['to'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Parameters from and to are required']);
    exit;
}

$from = $_GET['from'];
$to = $_GET['to'];

$stmt = $pdo->prepare("SELECT * FROM exchange_rates WHERE rate_date BETWEEN :from AND :to ORDER BY rate_date ASC");
$stmt->execute(['from' => $from, 'to' => $to]);

$rates = $stmt->fetchAll();

if (!$rates) {
    http_response_code(404);
    echo json_encode(['error' => 'No rates found in this range']);
    exit;
}

echo json_encode($rates);
