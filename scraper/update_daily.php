<?php
date_default_timezone_set('America/Caracas');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/scrape_bcv.php';

function upsertRate(PDO $pdo, string $date, float $usd, float $eur): bool
{
    $stmt = $pdo->prepare(
        'INSERT INTO exchange_rates (rate_date, usd_rate, eur_rate)
         VALUES (:date, :usd, :eur)
         ON DUPLICATE KEY UPDATE usd_rate = VALUES(usd_rate), eur_rate = VALUES(eur_rate)'
    );

    $stmt->execute([
        'date' => $date,
        'usd'  => $usd,
        'eur'  => $eur
    ]);

    return $stmt->rowCount() > 0;
}

function logMessage(string $message): void
{
    $dir = __DIR__ . '/../logs';

    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $file = $dir . '/scraper.log';
    $date = date('Y-m-d H:i:s');

    file_put_contents($file, "[$date] $message\n", FILE_APPEND);
}


try {
    $html = fetchBCVHtml();

    $usd  = extractRate($html, 'USD');
    $eur  = extractRate($html, 'EUR');
    $date = extractDate($html);

    $changed = upsertRate($pdo, $date, $usd, $eur);

    if ($changed) {
        logMessage("Upserted rates for $date | USD: $usd | EUR: $eur");
        echo "Upserted rates for $date\n";
    } else {
        logMessage("Rates unchanged for $date | USD: $usd | EUR: $eur");
        echo "Rates unchanged for $date\n";
    }

} catch (Throwable $e) {
    logMessage('ERROR: ' . $e->getMessage());
    echo 'Error: ' . $e->getMessage();
}
