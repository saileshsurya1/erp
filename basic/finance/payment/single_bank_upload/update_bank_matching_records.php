<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];

if (!empty($_SERVER['DOCUMENT_ROOT'])) {
    $page_path = str_replace($_SERVER['DOCUMENT_ROOT'], '', __FILE__);
} else {
    $page_path = __FILE__;
}
$page_path = str_replace('\\', '/', $page_path); // Windows path ho to forward-slash me convert
$page_path = ltrim($page_path, '/');
define('PAGE_NAME', $page_path);

header('Content-Type: application/json');

//----------------------------------------------------------------------
function sql_val($con, $value) {
    if ($value === null || $value === '') {
        return "NULL";
    }
    return "'" . mysqli_real_escape_string($con, (string)$value) . "'";
}

function log_run($con, $created_by, $update_type, $pagename, $logdetails_array)
{
    $sql_created_by  = sql_val($con, $created_by);
    $sql_update_type = sql_val($con, $update_type);
    $sql_pagename    = sql_val($con, $pagename);

    $json_log = json_encode(
        $logdetails_array,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
    );

    if ($json_log === false) {
        error_log("JSON Encode Error: " . json_last_error_msg());
        return;
    }

    $sql_logdetails = sql_val($con, $json_log);

    $log_sql = "INSERT INTO fin_bank_statement_matching_log
        (
            created_date,
            created_by,
            update_type,
            pagename,
            logdetails
        )
        VALUES
        (
            NOW(),
            {$sql_created_by},
            {$sql_update_type},
            {$sql_pagename},
            {$sql_logdetails}
        )";

    if (!mysqli_query($con, $log_sql)) {
        error_log(
            "Run log insert failed: " . mysqli_error($con)
        );
    }
}


$target_date     = date('Y-m-d');
$target_date_esc = mysqli_real_escape_string($con, $target_date);

$response = [
    'success'     => false,
    'message'     => '',
    'target_date' => $target_date,
    'total_bu'    => 0,
    'total_val'   => 0,
    'matched'     => 0,
    'inserted'    => 0,
    'updated'     => 0,
    'failed'      => 0,
];

//----------------------------------------------------------------------
// STEP 1: BU (bank import) records 
//----------------------------------------------------------------------
$bu_records = [];
$bu_query = "SELECT id, transac_dt, account_num, transac_type, transac_amt, reference, dscrptn
             FROM fin_banking_imports
             WHERE DATE(transac_dt) = '{$target_date_esc}'";
$bu_result = mysqli_query($con, $bu_query);
if (!$bu_result) {
    $response['message'] = "BU Query Error: " . mysqli_error($con);
    echo json_encode($response);
    exit;
}
while ($row = mysqli_fetch_assoc($bu_result)) {
    $bu_records[$row['id']] = $row;
}

//----------------------------------------------------------------------
// STEP 2: VALIDATION (single_statement_details) records - 
//----------------------------------------------------------------------
$val_records = [];
$val_query = "SELECT id, transaction_date, account_number, amount_type, amount, utr_number, `description`
              FROM single_statement_details
              WHERE DATE(transaction_date) = '{$target_date_esc}'";
$val_result = mysqli_query($con, $val_query);
if (!$val_result) {
    $response['message'] = "Validation Query Error: " . mysqli_error($con);
    echo json_encode($response);
    exit;
}
while ($row = mysqli_fetch_assoc($val_result)) {
    $val_records[$row['id']] = $row;
}

$response['total_bu']  = count($bu_records);
$response['total_val'] = count($val_records);

if (count($bu_records) === 0 && count($val_records) === 0) {
    $response['success'] = true;
    $response['message'] = "No BU / Validation records found for today ({$target_date}).";
    echo json_encode($response);
    exit;
}


$candidates_by_tier = [1 => [], 2 => [], 3 => [], 4 => [], 5 => []];

foreach ($bu_records as $bu_id => $bu) {
    foreach ($val_records as $val_id => $val) {

        $account_match = trim((string)$bu['account_num']) === trim((string)$val['account_number']);
        if (!$account_match) {
            continue;
        }

        $type_match      = strtolower(trim((string)$bu['transac_type'])) === strtolower(trim((string)$val['amount_type']));
        $amount_match    = (float)$bu['transac_amt'] === (float)$val['amount'];
        $reference_match = strtolower(str_replace(' ', '', (string)$bu['reference'])) === strtolower(str_replace(' ', '', (string)$val['utr_number']));

        if ($type_match && $amount_match && $reference_match) {
            $tier = 1;
        } elseif ($type_match && $amount_match) {
            $tier = 2;
        } elseif ($amount_match) {
            $tier = 3;
        } elseif ($type_match) {
            $tier = 4;
        } else {
            $tier = 5;
        }

        $candidates_by_tier[$tier][] = [
            'bu_id'  => $bu_id,
            'val_id' => $val_id,
        ];
    }
}

//------------------------------------------------------------------
// STEP 4: TIER-WISE GREEDY UNIQUE MATCHING
//------------------------------------------------------------------
$used_bu       = [];
$used_val      = [];
$matched_pairs = [];

for ($tier = 1; $tier <= 5; $tier++) {
    $tier_candidates = $candidates_by_tier[$tier];

    usort($tier_candidates, function ($a, $b) {
        return $a['val_id'] <=> $b['val_id'];
    });

    foreach ($tier_candidates as $c) {
        if (isset($used_bu[$c['bu_id']]) || isset($used_val[$c['val_id']])) {
            continue;
        }
        $matched_pairs[] = $c;
        $used_bu[$c['bu_id']]   = true;
        $used_val[$c['val_id']] = true;
    }
}

$response['matched'] = count($matched_pairs);

//----------------------------------------------------------------
// STEP 5: FINAL RECORD LIST for today
//----------------------------------------------------------------
$final_records = [];

foreach ($matched_pairs as $pair) {
    $final_records[] = ['bu' => $bu_records[$pair['bu_id']], 'val' => $val_records[$pair['val_id']]];
}
foreach ($bu_records as $bu_id => $bu) {
    if (!isset($used_bu[$bu_id])) {
        $final_records[] = ['bu' => $bu, 'val' => null];
    }
}
foreach ($val_records as $val_id => $val) {
    if (!isset($used_val[$val_id])) {
        $final_records[] = ['bu' => null, 'val' => $val];
    }
}

$inserted_count = 0;
$updated_count  = 0;
$failed_count   = 0;

//----------------------------------------------------------------
// STEP 6: UPSERT (INSERT / UPDATE) + HISTORY LOG
//----------------------------------------------------------------
foreach ($final_records as $rec) {
    $bu  = $rec['bu'];
    $val = $rec['val'];

    //---------------- BU Section ----------------
    $bu_id        = $bu ? $bu['id'] : null;
    $bu_date      = ($bu && !empty($bu['transac_dt'])) ? date('Y-m-d', strtotime($bu['transac_dt'])) : null;
    $bu_account   = $bu ? $bu['account_num'] : null;
    $bu_type      = $bu ? $bu['transac_type'] : null;
    $bu_amount    = ($bu && $bu['transac_amt'] !== null && $bu['transac_amt'] !== '') ? $bu['transac_amt'] : null;
    $bu_reference = $bu ? $bu['reference'] : null;
    $bu_dscrptn   = $bu ? $bu['dscrptn'] : null;

    //---------------- VALIDATION Section ----------------
    $validation_id           = $val ? $val['id'] : null;
    $validation_date         = ($val && !empty($val['transaction_date'])) ? date('Y-m-d', strtotime($val['transaction_date'])) : null;
    $validation_account      = $val ? $val['account_number'] : null;
    $validation_type         = $val ? $val['amount_type'] : null;
    $validation_amount       = ($val && $val['amount'] !== null && $val['amount'] !== '') ? $val['amount'] : null;
    $validation_reference    = $val ? $val['utr_number'] : null;
    $validation_description  = $val ? $val['description'] : null;

    //---------------- STATUS ----------------
    if ($bu === null || $val === null) {
        $date_status = $account_status = $type_status = $amount_status = $reference_status = 'NA';
    } else {
        $date_status      = (date('Y-m-d', strtotime($bu['transac_dt'])) === date('Y-m-d', strtotime($val['transaction_date']))) ? 'OK' : 'WRONG';
        $account_status   = (trim((string)$bu['account_num']) === trim((string)$val['account_number'])) ? 'OK' : 'WRONG';
        $type_status      = (strtolower(trim((string)$bu['transac_type'])) === strtolower(trim((string)$val['amount_type']))) ? 'OK' : 'WRONG';
        $amount_status    = ((float)$bu['transac_amt'] === (float)$val['amount']) ? 'OK' : 'WRONG';
        $reference_status = (strtolower(str_replace(' ', '', (string)$bu['reference'])) === strtolower(str_replace(' ', '', (string)$val['utr_number']))) ? 'OK' : 'WRONG';
    }

    $sql_bu_id        = ($bu_id === null) ? "NULL" : (int)$bu_id;
    $sql_bu_date      = sql_val($con, $bu_date);
    $sql_bu_account   = sql_val($con, $bu_account);
    $sql_bu_type      = sql_val($con, $bu_type);
    $sql_bu_amount    = ($bu_amount === null) ? "NULL" : (float)$bu_amount;
    $sql_bu_reference = sql_val($con, $bu_reference);
    $sql_bu_dscrptn   = sql_val($con, $bu_dscrptn);

    $sql_validation_id          = ($validation_id === null) ? "NULL" : (int)$validation_id;
    $sql_validation_date        = sql_val($con, $validation_date);
    $sql_validation_account     = sql_val($con, $validation_account);
    $sql_validation_type        = sql_val($con, $validation_type);
    $sql_validation_amount      = ($validation_amount === null) ? "NULL" : (float)$validation_amount;
    $sql_validation_reference   = sql_val($con, $validation_reference);
    $sql_validation_description = sql_val($con, $validation_description);

    $sql_date_status      = sql_val($con, $date_status);
    $sql_account_status   = sql_val($con, $account_status);
    $sql_type_status      = sql_val($con, $type_status);
    $sql_amount_status    = sql_val($con, $amount_status);
    $sql_reference_status = sql_val($con, $reference_status);

    $insert_sql = "INSERT INTO fin_bank_statement_matching_report
        (bu_id, bu_date, bu_account, bu_type, bu_amount, bu_reference, bu_dscrptn,
         validation_id, validation_date, validation_account, validation_type, validation_amount, validation_reference, validation_description,
         date_status, account_status, type_status, amount_status, reference_status,
         created_at)
        VALUES (
            {$sql_bu_id}, {$sql_bu_date}, {$sql_bu_account}, {$sql_bu_type}, {$sql_bu_amount}, {$sql_bu_reference}, {$sql_bu_dscrptn},
            {$sql_validation_id}, {$sql_validation_date}, {$sql_validation_account}, {$sql_validation_type}, {$sql_validation_amount}, {$sql_validation_reference}, {$sql_validation_description},
            {$sql_date_status}, {$sql_account_status}, {$sql_type_status}, {$sql_amount_status}, {$sql_reference_status},
            NOW()
        )";

    
    // UPDATE/ INSERT.
    $exist_conditions = [];
    if ($sql_bu_id !== "NULL") {
        $exist_conditions[] = "bu_id = {$sql_bu_id}";
    }
    if ($sql_validation_id !== "NULL") {
        $exist_conditions[] = "validation_id = {$sql_validation_id}";
    }

    $existing_row_id = null;
    if (!empty($exist_conditions)) {
        $exist_where  = implode(" OR ", $exist_conditions);
        $check_sql    = "SELECT id FROM fin_bank_statement_matching_report WHERE ({$exist_where}) LIMIT 1";
        $check_result = mysqli_query($con, $check_sql);
        if ($check_result && ($check_row = mysqli_fetch_assoc($check_result))) {
            $existing_row_id = (int)$check_row['id'];
        }
    }

    if ($existing_row_id !== null) {
        //---------------- UPDATE existing row ----------------
        $update_sql = "UPDATE fin_bank_statement_matching_report SET
                bu_id = {$sql_bu_id}, bu_date = {$sql_bu_date}, bu_account = {$sql_bu_account}, bu_type = {$sql_bu_type},
                bu_amount = {$sql_bu_amount}, bu_reference = {$sql_bu_reference}, bu_dscrptn = {$sql_bu_dscrptn},
                validation_id = {$sql_validation_id}, validation_date = {$sql_validation_date}, validation_account = {$sql_validation_account},
                validation_type = {$sql_validation_type}, validation_amount = {$sql_validation_amount}, validation_reference = {$sql_validation_reference},
                validation_description = {$sql_validation_description},
                date_status = {$sql_date_status}, account_status = {$sql_account_status}, type_status = {$sql_type_status},
                amount_status = {$sql_amount_status}, reference_status = {$sql_reference_status},
                updated_at = NOW()
            WHERE id = {$existing_row_id}";

        if (mysqli_query($con, $update_sql)) {
            $updated_count++;
            // log_history($con, $existing_row_id, $sql_bu_id, $sql_validation_id, $bu_reference, $validation_reference);
        } else {
            $failed_count++;
            error_log("Update failed (date={$target_date}, row_id={$existing_row_id}, bu_id={$bu_id}, validation_id={$validation_id}): " . mysqli_error($con));
        }
    } else {
        //---------------- INSERT new row ----------------
        if (mysqli_query($con, $insert_sql)) {
            $inserted_count++;
            $new_row_id = mysqli_insert_id($con);
            // log_history($con, $new_row_id, $sql_bu_id, $sql_validation_id, $bu_reference, $validation_reference);
        } else {
            $failed_count++;
            error_log("Insert failed (date={$target_date}, bu_id={$bu_id}, validation_id={$validation_id}): " . mysqli_error($con));
        }
    }
}

$logdetails = [
    'target_date'     => $target_date,
    'total_bu'        => $response['total_bu'],
    'total_val'       => $response['total_val'],
    'total_matched'   => $response['matched'],
    'total_inserted'  => $inserted_count,
    'total_updated'   => $updated_count,
    'total_failed'    => $failed_count
];

log_run($con, $sessionid, 'MANUAL', PAGE_NAME, $logdetails);

$response['success']  = true;
$response['inserted'] = $inserted_count;
$response['updated']  = $updated_count;
$response['failed']   = $failed_count;
$response['message']  = "Updated Successfully";

echo json_encode($response);
exit;
