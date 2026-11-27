<?php
session_start();

if (isset($_SESSION['reload_pendingapproval']) && $_SESSION['reload_pendingapproval']) {
    // The flag is set, perform necessary action and unset it
    unset($_SESSION['reload_pendingapproval']);
    echo "Session flag checked and unset.";  // You can return any appropriate response here
} else {
    // No session flag, do nothing or return a different message
    echo "No reload required.";
}
?>