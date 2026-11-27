<?php
require_once('../../../auth.php');
require_once('../../../config.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1); 

//=============== 1 Fetch all active subtype IDs
$sql1 = "SELECT id, subtypenm, lnkwith FROM fin_grouping_subtype 
         WHERE status = '1' 
           AND lnkwith != 'Indivisual' 
           AND lnkwith != '' 
         ORDER BY subtypenm ASC";
$result1 = $con->query($sql1);
$subtypes = [];
while ($row = $result1->fetch_assoc()) {
    $subtypes[] = [
        'id' => trim($row['id']),
        'subtypenm' => trim($row['subtypenm']),
        'lnkwith' => trim($row['lnkwith'])
    ];
}

//================= 2 Fetch all existing UTR numbers
$sql2 = "SELECT DISTINCT de.id AS detail_id,de.utr_number,de.account_number
            FROM single_statement_details de
            LEFT JOIN single_statement_main_details md ON md.id = de.parent_id
            WHERE md.bank_statement_app_status != 6
            AND de.utr_number IS NOT NULL AND de.account_number IS NOT NULL";

$result2 = $con->query($sql2);
 $utrs = [];
while ($row = $result2->fetch_assoc()) {
    $utrs[] = [
        'id'  => $row['detail_id'],
        'utr' => trim($row['utr_number']),
        'account_number' => trim($row['account_number'])
    ];
}

//================= 3 Fetch existing records for duplicate checking
$sql3 = "SELECT 
            d.id AS details_id, DATE_FORMAT(transaction_date, '%d-%m-%Y') AS transaction_date, 
            amount, d.amount_type,d.utr_number,d.description,d.account_number 
         FROM single_statement_details d 
         INNER JOIN single_statement_main_details m 
            ON d.parent_id = m.id WHERE m.bank_statement_app_status != 6";
$result3 = $con->query($sql3);

$existingRecords = [];
while ($row = $result3->fetch_assoc()) {
    $existingRecords[] = [
        'details_id'       => $row['details_id'],
        'transaction_date' => $row['transaction_date'],
        'amount'           => $row['amount'],
        'amount_type'      => strtoupper(trim($row['amount_type'])),
        'utr_number'       => strtoupper(trim($row['utr_number'])),
        'description'      => strtolower(trim($row['description'])),
        'account_number'   => trim($row['account_number'])
    ];
}

//============= 4 Check Payee ID if sent with head/subtype
$payeeExists = null;
if (isset($_GET['payee']) && isset($_GET['head'])) {
    $payeeId = mysqli_real_escape_string($con, trim($_GET['payee']));
    $headId  = mysqli_real_escape_string($con, trim($_GET['head']));

    //echo"SELECT lnkwith FROM fin_grouping_subtype WHERE id = '$headId'";exit();

    // Get linked table for this subtype/head
    $lnkRes = mysqli_query($con, "SELECT lnkwith FROM fin_grouping_subtype WHERE id = '$headId'");
    $lnkRow = mysqli_fetch_assoc($lnkRes);

   

    if ($lnkRow) {
        $linkedTable = $lnkRow['lnkwith'];
        // Check if the Payee ID exists in the linked table
         //echo"SELECT COUNT(*) AS cnt FROM `$linkedTable` WHERE id = '$payeeId' AND status = '1'";exit();
        $payeeRes = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM `$linkedTable` WHERE id = '$payeeId' AND status = '1'");
        $payeeRow = mysqli_fetch_assoc($payeeRes);
        $payeeExists = $payeeRow['cnt'] > 0;
    } else {
        $payeeExists = false;
    }
}



header('Content-Type: application/json');
echo json_encode([
    'subtypes'        => $subtypes,
    'utrs'            => $utrs,
    'existingRecords' => $existingRecords,
    'payeeExists'     => $payeeExists,
    'linkedTable'     => $linkedTable
    // 'autoMatchExists' => $autoMatchExists
    
]);
?>