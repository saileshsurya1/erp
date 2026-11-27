<?php
// Set response headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
// DB connection
include_once '../../../config.php';
include_once('../../../workflownotif.php');
// Start transaction
mysqli_begin_transaction($con);

try {
  $data = json_decode(file_get_contents("php://input"));
  $ipaddr = $data->ip_address;
  $response = [];
  $emptyp = mysqli_query($con, "SELECT * from mstr_emp_type where status='1' and emp_id='$data->employee_name'");
  $getdata = mysqli_fetch_object($emptyp);
  $emp_type = $getdata->emp_type;
  $enteredby = $data->entered_by;
  $created_on = date('Y-m-d H:i:s');
  $entbyempcod = $data->enter_by_empcode;
  if ($entbyempcod == 'NA') {
    $entbyempcod = 0;
  }
  $dt = date('Y-m-d', strtotime($data->date));
  $empnm = $data->employee_name;
  $empcode = ($data->expense_for_empcode == 'NA') ? 0 : $data->expense_for_empcode;
  $projectnm = $data->project_id;
  $subproject = $data->sub_project_id;
  $bmsnm = $data->billing_milestone;
  $total_amount = $data->total_amount;
  $current_date = date("Y-m-d H:i:s");
  $mssg = $data->message;
  $org = $data->organization_id;
  // Generate refno
  $prrecd = mysqli_query($con, "SELECT ref_no FROM exp_journal_entry WHERE status='1' ORDER BY id DESC LIMIT 1");
  $refno = (mysqli_num_rows($prrecd) > 0) ? 'Exp-' . ((int)explode("-", mysqli_fetch_object($prrecd)->ref_no)[1] + 1) : 'Exp-1';

  // Approval logic
  $prj_co = $getdata->prj_co;
  $dept_head = $getdata->dept_head;
  $apprvl_stg = ($prj_co == 0) ? 2 : 1;
  $frstapprvr = ($prj_co == 0) ? $dept_head : $prj_co;

  // Insert journal entry
  $datamove = mysqli_query($con, "INSERT INTO exp_journal_entry(ref_no,entered_by,entered_by_empcode,employee_name,enteredfor_empcode,project,subproject,billing_milestone,total_amount,dt,apprvl_stg,created_by,created_on,organisation,msg,is_new) VALUES ('$refno','$enteredby','$entbyempcod','$empnm','$empcode','$projectnm','$subproject','$bmsnm','$total_amount','$dt','$apprvl_stg','$enteredby','$current_date','$org','$mssg', 1)");
  if (!$datamove) throw new Exception("Failed to insert journal entry.");

  $resultlast_id = mysqli_query($con, "SELECT MAX(id) AS lastid FROM exp_journal_entry");
  $last_id = mysqli_fetch_object($resultlast_id)->lastid;

  $datamove1 = mysqli_query($con, "INSERT INTO exp_journal_approval_new (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$last_id','$emp_type','$mssg','$ipaddr', 0, 'Raised', '$enteredby','$created_on')");
  if (!$datamove1) throw new Exception("Failed to insert journal approval.");

  $notmsg = "Expense no. $refno of Rs. $total_amount Added By " . mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$enteredby'"))->fullname;
  $seen = [];
  $duplicate_found = false;

  foreach ($data->entries as $entry) {
    $exp_dt = mysqli_real_escape_string($con, $entry->exp_dt);
    $expres = mysqli_real_escape_string($con, $entry->expense_head);
    $expresdt = mysqli_real_escape_string($con, $entry->sub_category);
    $amount = mysqli_real_escape_string($con, $entry->amount);
    $remark = mysqli_real_escape_string($con, $entry->remark);
    // --- Duplicate detection ---
    $key = $exp_dt . '_' . $expres . '_' . $expresdt;
    if (isset($seen[$key])) {
      throw new Exception("Duplicate Record Entry");
    }

    $seen[$key] = true;

    $checkDup = mysqli_query($con, "SELECT 1 FROM exp_journal_expenditure u
      JOIN exp_journal_entry b ON u.journal_id = b.id
      WHERE u.exp_dt = '$exp_dt' AND u.expense_reasons = '$expres' AND u.expense_reasons_subgroup = '$expresdt'
      AND b.employee_name = '$empnm' AND b.project = '$projectnm' AND b.subproject = '$subproject'
      AND b.finl_aprvl != '2'");

    if (mysqli_num_rows($checkDup) > 0) {
      throw new Exception("This expense already existed");
    }

    $q1 = mysqli_query($con, "INSERT INTO exp_journal_expenditure (journal_id, amount, expense_reasons, expense_reasons_subgroup, attachment, exp_dt, remark) VALUES ('$last_id', '$amount', '$expres', '$expresdt', '', '$exp_dt', '$remark')");
    $last_id1 = mysqli_insert_id($con);
    if (!$q1) throw new Exception("Failed to insert journal entry.");
    $q2 = mysqli_query($con, "INSERT INTO exp_journal_expenditure_orginal (journal_id, amount, expense_reasons, expense_reasons_subgroup, attachment, exp_dt, remark, created_by) VALUES ('$last_id', '$amount', '$expres', '$expresdt', '', '$exp_dt', '$remark', '$enteredby')");
    if (!$q2) throw new Exception("Failed to insert journal entry.");
    $lastins_id = mysqli_fetch_object(mysqli_query($con, "SELECT MAX(id) AS lastid FROM exp_journal_expenditure_orginal"))->lastid;
    if (!empty($entry->attachments)) {
      foreach ($entry->attachments as $attachment) {
        $originalName = mysqli_real_escape_string($con, $attachment->filename);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $filedata = $attachment->filedata;
        // $uniqueName = date('dmYHis') . '-' . uniqid() . '-' . $originalName;
        // $uploadPath = '../../../expense/panel/uploads/exp_journal/' . $uniqueName;
        // 
        $uniqueName = "{$last_id1}_{$exp_dt}_{$amount}_" . substr(time(), -2) . "." . $ext;
        $uploadPath = '../../../expense/JournalExpense/Uploads/' . $uniqueName;
        // 
        $decoded = base64_decode($filedata);
        if ($decoded !== false && file_put_contents($uploadPath, $decoded)) {
          $q3 = mysqli_query($con, "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment) VALUES ('$last_id', '$last_id1', '$uniqueName')");
          if (!$q3) throw new Exception("Failed to insert journal entry.");
          $q4 = mysqli_query($con, "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment) VALUES ('$last_id', '$lastins_id', '$uniqueName')");
          if (!$q3) throw new Exception("Failed to insert journal entry.");
        }
      }
    }
  }

  sendWfnotification($con, $notmsg, $last_id, "Journal Entry", $refno, $total_amount, $frstapprvr, "expense/panel/journalrequest.php", $enteredby);
  mysqli_commit($con);

  echo json_encode(["status" => "success", "message" => "Successfully Inserted"]);
} catch (Exception $e) {
  mysqli_rollback($con);
  echo json_encode(["status" => "failed", "message" => $e->getMessage()]);
}
