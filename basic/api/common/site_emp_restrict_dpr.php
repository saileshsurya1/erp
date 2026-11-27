<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once('../../config.php');

$data   = json_decode(file_get_contents("php://input"));
$emp_id = isset($data->user_id) ? mysqli_real_escape_string($con, $data->user_id) : '';

if (empty($emp_id)) {
    echo json_encode([
        'status'  => false,
        'message' => 'User ID is required.'
    ]);
    exit;
}

function getDprStatusText($dueDate) {
    $today     = new DateTime(date('Y-m-d'));
    $due_date  = new DateTime($dueDate);
    $diff_days = $today->diff($due_date)->days;

    if ($today < $due_date) {
        if ($diff_days <= 2) {
            return $diff_days . " days remaining (DPR Block Soon..)";
        }
        return $diff_days . " days remaining for DPR Block";
    } elseif ($today->format('Y-m-d') === $due_date->format('Y-m-d')) {
        return "Due Today";
    } else {
        return "Overdue by " . $diff_days . " days";
    }
}

function getMrnStatusText($mrn_status) {
    switch ($mrn_status) {
        case '0': return 'Pending Submission';
        case '1': return 'Submitted - Awaiting Approval';
        default:  return 'Unknown';
    }
}

$has_block = false;
$blockdata = [];   // Single unified list for everything

/* ---------- 1. MRN BLOCK CHECK ---------- */
$today      = date('Y-m-d');
$twoDaysAgo = date('Y-m-d', strtotime('-2 days'));

$mrn_block = mysqli_query(
    $con,
    "SELECT id, arrival_dte, mrn_status 
     FROM prj_mrn 
     WHERE rspnb_prsn_id = '$emp_id' 
     AND status = '1'
     AND (
         (mrn_status = '0' AND arrival_dte < '$twoDaysAgo') 
         OR 
         (mrn_status = '1')
     )
     ORDER BY arrival_dte ASC"
);

if (!$mrn_block) {
    echo json_encode([
        'status'  => false,
        'message' => 'MRN query failed: ' . mysqli_error($con)
    ]);
    exit;
}

if (mysqli_num_rows($mrn_block) > 0) {
    $has_block = true;
    while ($fetch_mrn = mysqli_fetch_object($mrn_block)) {
        $blockdata[] = [
            'request_type'   => 'MRN',
            'requestno'    => $fetch_mrn->id,
            'create_date'  => date('d-M-Y', strtotime($fetch_mrn->arrival_dte)),
            'due_date'     => date('d-M-Y', strtotime($fetch_mrn->arrival_dte)),
            'mrn_status'   => getMrnStatusText($fetch_mrn->mrn_status),
            'due_days'     => getDprStatusText($fetch_mrn->arrival_dte)
        ];
    }
}

/* ---------- 2. PENDING DPR BLOCK CHECK (Audit/PFR/HITOMI) ---------- */
$get_data_total = mysqli_query(
    $con,
    "SELECT request_type, request_No, req_Created_dt, req_Due_dt
     FROM mstr_au_hi_pfr
     WHERE responsible_person = '$emp_id'
     AND status = '0'
     AND req_Due_dt <= CURDATE()
     ORDER BY req_Due_dt ASC"
);

if (!$get_data_total) {
    echo json_encode([
        'status'  => false,
        'message' => 'DPR block query failed: ' . mysqli_error($con)
    ]);
    exit;
}

if (mysqli_num_rows($get_data_total) > 0) {
    $has_block = true;
    while ($fetch_block = mysqli_fetch_object($get_data_total)) {
        $blockdata[] = [
            'request_type'  => $fetch_block->request_type,
            'requestno'   => $fetch_block->request_No,
            'create_date' => date('d-M-Y', strtotime($fetch_block->req_Created_dt)),
            'due_date'    => date('d-M-Y', strtotime($fetch_block->req_Due_dt)),
            'due_days'    => getDprStatusText($fetch_block->req_Due_dt)
        ];
    }
}

/* ---------- 3. RETURN RESPONSE ---------- */
if ($has_block) {
    echo json_encode([
        'status'    => false,
        'message'   => 'Your DPR submission is blocked due to pending items.',
        'blockdata' => $blockdata
    ]);
} else {
    echo json_encode([
        'status'    => true,
        'message'   => 'No blocks found. DPR submission is allowed.',
        'blockdata' => []
    ]);
}
exit;