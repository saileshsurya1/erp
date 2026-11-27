<?php
session_start();

$botToken = 'YOUR_BOT_TOKEN';
$chatID = 'YOUR_CHAT_ID';

$username = $_SESSION['ERP_SESS_USER'] ?? 'unknown';
$logFile = __DIR__ . "/log/{$username}_log.txt";

if (file_exists($logFile)) {
    $logContent = file_get_contents($logFile);
    $message = "Auto-Logout Log for $username:\n\n" . $logContent;

    $chunks = str_split($message, 4000);
    foreach ($chunks as $chunk) {
        file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatID&text=" . urlencode($chunk));
    }
    // Optional: unlink($logFile);
}
session_unset();
session_destroy();
