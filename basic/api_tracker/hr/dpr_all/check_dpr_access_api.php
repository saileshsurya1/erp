<?php
session_start();
require_once('index.php');
$emp_id = $input_files->user_id;
function getDprStatusText($dueDate){
    $today    = new DateTime(date('Y-m-d'));
    $due_date = new DateTime($dueDate);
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
/* ---------- 2. PENDING DPR BLOCK CHECK ---------- */
$get_data_total = mysqli_query(
    $con,
    "SELECT request_type, request_No, req_Created_dt, req_Due_dt
     FROM mstr_au_hi_pfr
     WHERE responsible_person = '$emp_id'
     AND status = '0'
     AND req_Due_dt <= CURDATE()
     ORDER BY req_Due_dt ASC"
);

$get_data_count = mysqli_num_rows($get_data_total);

if ($get_data_count > 0) {

    $blockdata1 = array();

    while ($fetch_block = mysqli_fetch_object($get_data_total)) {
       
            
        $blockdata = array(
            'request_type' => $fetch_block->request_type,
            'requestno'   => $fetch_block->request_No,
            'create_date' => date('d-M-Y', strtotime($fetch_block->req_Created_dt)),
            'due_date'    => date('d-M-Y', strtotime($fetch_block->req_Due_dt)),
            'due_days'    => getDprStatusText($fetch_block->req_Due_dt)
        );
        array_push($blockdata1, $blockdata);
    }

    echo json_encode([
        'status'    => false,
        'blockdata' => $blockdata1
    ]);
    exit;
}

/* ---------- NO BLOCK ---------- */
echo json_encode([
    'status' => true
]);
exit;
