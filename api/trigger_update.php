<?php
// Ensure this script is not accessed directly via browser for security.
header('Content-Type: application/json');

// Function to log messages, similar to the one in the scraper
function logMessage(string $message): void
{
    $logFile = __DIR__ . '/../logs/scraper.log';
    $date = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$date] [TRIGGER] $message\n", FILE_APPEND);
}

// Path to the daily update script
$script_path = __DIR__ . '/../scraper/update_daily.php';

// Find the PHP executable
// This is a basic search; a more robust solution might be needed in a complex environment.
$php_executable = 'php'; // Or provide a full path like 'C:/path/to/php/php.exe'

// Command to execute the script
$command = escapeshellarg($php_executable) . ' ' . escapeshellarg($script_path);

logMessage("Executing command: $command");

// Execute the command and capture output
$descriptor_spec = [
    0 => ["pipe", "r"], // stdin
    1 => ["pipe", "w"], // stdout
    2 => ["pipe", "w"], // stderr
];

$process = proc_open($command, $descriptor_spec, $pipes);

if (is_resource($process)) {
    // We don't need to write to stdin
    fclose($pipes[0]);

    // Read output streams
    $stdout = stream_get_contents($pipes[1]);
    fclose($pipes[1]);

    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[2]);

    // Close the process
    $return_value = proc_close($process);

    logMessage("STDOUT: " . trim($stdout));
    logMessage("STDERR: " . trim($stderr));
    logMessage("Exit code: $return_value");

    echo json_encode([
        'status' => 'update_attempted',
        'message' => 'Daily update process executed.',
        'output' => trim($stdout),
        'error' => trim($stderr),
        'exit_code' => $return_value
    ]);
} else {
    logMessage("Failed to execute proc_open for command: $command");
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to initiate the update process.'
    ]);
}

exit;
