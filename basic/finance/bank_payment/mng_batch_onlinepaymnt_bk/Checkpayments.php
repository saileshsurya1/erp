<?php
require_once('../../../auth.php');
require_once('../../../config.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

if (isset($_POST['action']) && $_POST['action'] === 'checkPaymentStatus' && isset($_POST['reqfor']) && $_POST['reqfor'] !== 'HR') {
    
    if (empty($_POST['rqNumbers']) || empty($_POST['reqfor'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
        exit;
    }

    $reqfor = mysqli_real_escape_string($con, $_POST['reqfor']);
    $rawRqNumbers = $_POST['rqNumbers'];

    // 💡 STRONG FIX: Agar data array nahi hai, toh comma se todkar array banayein
    if (!is_array($rawRqNumbers)) {
        // Agar string mein comma hai toh explode karein, nahi toh single element array banayein
        $rqNumbers = (strpos($rawRqNumbers, ',') !== false) ? explode(',', $rawRqNumbers) : [$rawRqNumbers];
    } else {
        $rqNumbers = $rawRqNumbers;
    }

    // Har number ke aage-piche se space hatayein (trim) aur khali elements ko remove karein
    $rqNumbers = array_filter(array_map('trim', $rqNumbers));

    if (empty($rqNumbers)) {
        echo json_encode(['status' => 'error', 'message' => 'No valid request numbers found']);
        exit;
    }

    // Database safe escaping
    $escapedNumbers = array_map(function ($num) use ($con) {
        return "'" . mysqli_real_escape_string($con, $num) . "'";
    }, $rqNumbers);

    $inClause = implode(',', $escapedNumbers);

    // Query execution
    $sql = "SELECT DISTINCT request_number FROM fin_online_payment_details WHERE request_number IN ($inClause) AND request_for = '$reqfor'"; 
    $res = mysqli_query($con, $sql);

    if ($res) {
        $paidNumbers = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $paidNumbers[] = trim($row['request_number']); 
        }

        if (count($paidNumbers) > 0) {
            echo json_encode([
                'status' => 'paid',
                'count' => count($paidNumbers),
                'paidNumbers' => $paidNumbers
            ]);
        } else {
            echo json_encode([
                'status' => 'unpaid'
            ]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Query Failed']);
    }

} else if (isset($_POST['reqfor']) && $_POST['reqfor'] === 'HR') {
    echo json_encode(['status' => 'unpaid']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request']);
}

?>