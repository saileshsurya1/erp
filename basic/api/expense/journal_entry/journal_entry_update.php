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
$data = json_decode(file_get_contents("php://input"));
$requiredFields = [
  'ip_address',
  'employee_name',
  'entered_by',
  'enter_by_empcode',
  'date',
  'expense_for_empcode',
  'project_id',
  'sub_project_id',
  'total_amount',
  'organization_id',
  'message',
  'entries'
];

$missingFields = [];

foreach ($requiredFields as $field) {
  if (!isset($data->$field) || (is_string($data->$field) && trim($data->$field) === '')) {
    $missingFields[] = $field;
  }
}

// If any required fields are missing, return error
if (!empty($missingFields)) {
  http_response_code(400);
  echo json_encode([
    "status" => "failed",
    "message" => "Missing required fields: " . implode(', ', $missingFields)
  ]);
  exit;
}

// Begin transaction
mysqli_begin_transaction($con);
try {

  $id = $data->id;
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
  $org = $data->organization_id;
  $mssg = $data->message;

  $prj_co = $getdata->prj_co;
  $dept_head = $getdata->dept_head;
  $apprvl_stg = ($prj_co == 0) ? 2 : 1;
  $frstapprvr = ($prj_co == 0) ? $dept_head : $prj_co;
  $upd_qry = mysqli_query($con, "UPDATE exp_journal_entry SET dt='$dt', project = '$projectnm', subproject = '$subproject ', billing_milestone = '$bmsnm' ,total_amount = '$total_amount', organisation='$org' , msg='$mssg', finl_aprvl='0' WHERE id='$id'");
  if (!$upd_qry) {
    throw new Exception("Failed to update journal entry: " . mysqli_error($con));
  }

  $sqlmove = mysqli_query($con, "SELECT * FROM exp_journal_entry WHERE id='$id' AND status='1'");
  $expenseid = mysqli_fetch_object($sqlmove);
  $entered_by = $expenseid->entered_by;
  $created_on = date('Y-m-d H:i:s');
  $his_qry = mysqli_query($con, "INSERT INTO exp_journal_approval_new (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$mssg','$ipaddr', 0, 'Raised', '$enteredby','$created_on')");
  if (!$his_qry) {
    throw new Exception("Failed to insert approval log: " . mysqli_error($con));
  }
  $full_name = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$enteredby'");
  $get_full_name = mysqli_fetch_object($full_name);
  $notmsg = "Rechecked Expense no. " . $expenseid->ref_no . " of Rs." . $total_amount . " Modified By " . $get_full_name->fullname;

  session_start();
  $_SESSION["exp_journal_expenditure"] = [];
  $_SESSION["exp_journal_expenditure_orginal"] = [];

  $exp_expen = mysqli_query($con, "SELECT id FROM exp_journal_expenditure WHERE journal_id='$id'");
  while ($row = mysqli_fetch_assoc($exp_expen)) {
    $_SESSION["exp_journal_expenditure"][] = $row['id'];
  }
  $exp_expen_orgnl = mysqli_query($con, "SELECT id FROM exp_journal_expenditure_orginal WHERE journal_id='$id'");
  while ($row1 = mysqli_fetch_assoc($exp_expen_orgnl)) {
    $_SESSION["exp_journal_expenditure_orginal"][] = $row1['id'];
  }

  $uploadDir = '../../../expense/JournalExpense/Uploads/';
  if (!mysqli_query($con, "DELETE FROM exp_journal_expenditure WHERE journal_id = '$id'")) {
    throw new Exception("Failed to delete exp_journal_expenditure: " . mysqli_error($con));
  }
  if (!mysqli_query($con, "DELETE FROM exp_journal_expenditure_orginal WHERE journal_id = '$id'")) {
    throw new Exception("Failed to delete exp_journal_expenditure_orginal: " . mysqli_error($con));
  }

  $index = 0;
  $seen = [];

  foreach ($data->entries as $entry) {
    $exp_dt    = mysqli_real_escape_string($con, $entry->exp_dt);
    $expres    = mysqli_real_escape_string($con, $entry->expense_head);
    $expresdt  = mysqli_real_escape_string($con, $entry->sub_category);
    $amount    = mysqli_real_escape_string($con, $entry->amount);
    $remark    = mysqli_real_escape_string($con, $entry->remark);

    // --- Duplicate detection ---
    $key = $exp_dt . '_' . $expres . '_' . $expresdt;
    if (isset($seen[$key])) {
      throw new Exception("Duplicate Record Entry");
    }
    $seen[$key] = true;
    $checkDup = mysqli_query($con, "SELECT 1 FROM exp_journal_expenditure u JOIN exp_journal_entry b ON u.journal_id = b.id
    WHERE u.exp_dt = '$exp_dt' AND u.expense_reasons = '$expres' AND u.expense_reasons_subgroup = '$expresdt' AND b.employee_name = '$empnm' AND b.project = '$projectnm' AND b.subproject = '$subproject' AND b.finl_aprvl != '2' AND b.id != '$id'");
    if (mysqli_num_rows($checkDup) > 0) {
      throw new Exception("This expense already existed");
    }
    $exp_qry = mysqli_query($con, "INSERT INTO exp_journal_expenditure (
    journal_id, amount, expense_reasons, expense_reasons_subgroup, attachment, exp_dt, remark)
    VALUES ('$id', '$amount', '$expres', '$expresdt', '', '$exp_dt', '$remark')");
    if (!$exp_qry) {
      throw new Exception("Failed to insert exp_journal_expenditure: " . mysqli_error($con));
    }
    $exp_id1 = mysqli_insert_id($con);
    $expo_qry = mysqli_query($con, "INSERT INTO exp_journal_expenditure_orginal (
    journal_id, amount, expense_reasons, expense_reasons_subgroup, attachment, exp_dt, remark, created_by)
    VALUES ('$id', '$amount', '$expres', '$expresdt', '', '$exp_dt', '$remark', '$enteredby')");
    if (!$expo_qry) {
      throw new Exception("Failed to insert exp_journal_expenditure_orginal: " . mysqli_error($con));
    }
    $resultinslast_id = mysqli_query($con, "SELECT MAX(id) AS lastid FROM exp_journal_expenditure_orginal");
    $fetchlast_idexp = mysqli_fetch_object($resultinslast_id);
    $exp_id2 = $fetchlast_idexp->lastid;

    if (!empty($entry->attachments)) {
      $old_exp_id = $_SESSION["exp_journal_expenditure"][$index] ? $_SESSION["exp_journal_expenditure"][$index] : 0;
      $old_exp_org_id = $_SESSION["exp_journal_expenditure_orginal"][$index] ? $_SESSION["exp_journal_expenditure_orginal"][$index] : 0;
      $oldAttachments = mysqli_query($con, "SELECT attachment FROM exp_journal_attachment 
      WHERE journal_id = '$id' AND (expenditure_id = '$old_exp_id' OR expenditure_id = '$old_exp_org_id')");
      while ($row = mysqli_fetch_assoc($oldAttachments)) {
        $filePath = $uploadDir . $row['attachment'];
        if (file_exists($filePath)) unlink($filePath);
      }
      $del_att = mysqli_query($con, "DELETE FROM exp_journal_attachment 
      WHERE journal_id = '$id' AND (expenditure_id = '$old_exp_id' OR expenditure_id = '$old_exp_org_id')");
      if (!$del_att) {
        throw new Exception("Failed to delete old attachments: " . mysqli_error($con));
      }
      foreach ($entry->attachments as $attachment) {
        // $originalName = mysqli_real_escape_string($con, $attachment->filename);
        // $filedata = $attachment->filedata;
        // $uniqueName = date('dmYHis') . '-' . uniqid() . '-' . $originalName;
        // $uploadPath = $uploadDir . $uniqueName;
        // $decoded = base64_decode($filedata);
        $originalName = mysqli_real_escape_string($con, $attachment->filename);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $filedata = $attachment->filedata;
        $uniqueName = "{$exp_id1}_{$exp_dt}_{$amount}_" . substr(time(), -2) . "." . $ext;
        $uploadPath = $uploadDir . $uniqueName;
        $decoded = base64_decode($filedata);
        $status =  mysqli_real_escape_string($con, $attachment->status);
        $reason =  mysqli_real_escape_string($con, $attachment->reason);
        if ($decoded !== false && file_put_contents($uploadPath, $decoded)) {
          $qry = mysqli_query($con, "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment, verifyStatus, verifyReason) 
          VALUES ('$id', '$exp_id1', '$uniqueName','$status','$reason')");
          if (!$qry) {
            throw new Exception("Failed to insert attachments: " . mysqli_error($con));
          }
          $qry1 = mysqli_query($con, "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, attachment, verifyStatus, verifyReason) 
          VALUES ('$id', '$exp_id2', '$uniqueName','$status','$reason')");
          if (!$qry1) {
            throw new Exception("Failed to insert  attachments: " . mysqli_error($con));
          }
        }
      }
    } else {
      $old_exp_id = $_SESSION["exp_journal_expenditure"][$index] ? $_SESSION["exp_journal_expenditure"][$index] : 0;
      $old_exp_org_id = $_SESSION["exp_journal_expenditure_orginal"][$index] ? $_SESSION["exp_journal_expenditure_orginal"][$index] : 0;
      $upexp_qry = mysqli_query($con, "UPDATE exp_journal_attachment SET expenditure_id = '$exp_id1' WHERE journal_id = '$id' AND expenditure_id = '$old_exp_id'");
      if (!$upexp_qry) {
        throw new Exception("Failed to update attachments: " . mysqli_error($con));
      }
      $upexp_qry1 = mysqli_query($con, "UPDATE exp_journal_attachment SET expenditure_id = '$exp_id2' WHERE journal_id = '$id' AND expenditure_id = '$old_exp_org_id'");
      if (!$upexp_qry1) {
        throw new Exception("Failed to update attachments: " . mysqli_error($con));
      }
    }
    $index++;
  }
  sendWfnotification($con, $notmsg, $id, "Journal Entry", $expenseid->ref_no, $total_amount, $frstapprvr, "expense/panel/journalrequest.php", $enteredby);
  mysqli_commit($con);
  $response1['status'] = 'success';
  $response1['message'] = 'Successfully Updated';
  session_destroy();
} catch (Exception $e) {
  mysqli_rollback($con);
  $response1['status'] = 'failed';
  $response1['message'] = $e->getMessage();
}

echo json_encode($response1);
