<?php

function fetchBCVHtml(): string
{
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false
        ],
        'http' => [
            'timeout' => 30,
            'user_agent' => 'BCV-API-Scraper/1.0'
        ]
    ]);

    $html = @file_get_contents('https://www.bcv.org.ve/', false, $context);

    if ($html === false) {
        throw new Exception('Could not fetch BCV HTML');
    }

    return $html;
}

function extractRate(string $html, string $currency): float
{
    $pos = strpos($html, $currency);

    if ($pos === false) {
        throw new Exception("Currency $currency not found");
    }

    // Buscar el primer número con coma después de la moneda
    if (!preg_match('/' . $currency . '.*?([0-9]+\,[0-9]+)/s', $html, $m)) {
        throw new Exception("Rate for $currency not found");
    }

    return normalizeNumber($m[1]);
}

function normalizeNumber(string $value): float
{
    $value = str_replace('.', '', $value); // miles
    $value = str_replace(',', '.', $value);
    return (float) $value;
}

function extractDate(string $html): string
{
    if (preg_match('/Fecha\s+Valor:\s*[A-Za-záéíóúñ]+,\s*([0-9]{1,2})\s+([A-Za-záéíóúñ]+)\s+([0-9]{4})/i', $html, $m)) {
        return parseSpanishDate("{$m[1]} {$m[2]} {$m[3]}");
    }

    return date('Y-m-d');
}

function parseSpanishDate(string $date): string
{
    $months = [
        'enero' => '01', 'febrero' => '02', 'marzo' => '03',
        'abril' => '04', 'mayo' => '05', 'junio' => '06',
        'julio' => '07', 'agosto' => '08', 'septiembre' => '09',
        'octubre' => '10', 'noviembre' => '11', 'diciembre' => '12'
    ];

    if (preg_match('/([0-9]{1,2})\s+([a-záéíóúñ]+)\s+([0-9]{4})/i', $date, $m)) {
        $day = str_pad($m[1], 2, '0', STR_PAD_LEFT);
        $month = $months[strtolower($m[2])] ?? '01';
        $year = $m[3];
        return "$year-$month-$day";
    }

    return date('Y-m-d');
}


