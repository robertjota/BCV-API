<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->query("SELECT * FROM exchange_rates ORDER BY rate_date DESC LIMIT 1");
$rate = $stmt->fetch();

if (!$rate) {
    http_response_code(404);
    echo json_encode(['error' => 'No rates found']);
    exit;
}

echo json_encode($rate);
