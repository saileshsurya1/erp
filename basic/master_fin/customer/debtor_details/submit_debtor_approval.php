<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../../approvalmatrixfunction.php');


/* tables / columns */
$maintable   = "debtor_details";
$histrytable = "debtor_details_history";
$refidcol    = "dd_id";          // history -> debtor_details.id
$approvercol = "created_by";     // history -> action by
$approve     = "status";         // history -> approval status
$stagenocol  = "stage_no";
$group_id_nm = "group_id";

/* customer master that gets the new PAN / GSTIN on FINAL approval */
$cust_table      = "fin_customers";
$cust_pan_col    = "pan";      // fixed (was pan_no)
$cust_gstin_col  = "gstin";    // fixed (was gstin_no)

/* urls */
$menu_url   = 'master_fin/customer/debtor_details/approve_debtor_details.php?type=pending';
$notif_next = 'master_fin/customer/debtor_details/approve_debtor_details.php?type=pending&request_id=%d&prv=notif';   // next-stage approver
$notif_my   = 'master_fin/customer/debtor_details/my_debtor_details.php?type=my_all';                                  // creator
$notice_hd  = 'Debtor Details';

$sessionid     = (int) ($_SESSION['ERP_SESS_ID'] ?? 0);
$sessionname   = $_SESSION['ERP_SESS_FULLNAME'] ?? '';
$ip_address    = $_SERVER['REMOTE_ADDR'];
$approval_date = date("Y-m-d H:i:s");

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
  echo 'Invalid request method.';
  exit();
}
if ($sessionid <= 0) {
  echo 'Your session has expired. Please login again.';
  exit();
}

$act = isset($_POST['action']) ? $_POST['action'] : '';
$id  = (int) ($_POST['request_id'] ?? 0);

mysqli_begin_transaction($con);
try {

  if (!in_array($act, ['approve', 'hold', 'recheck', 'cancel', 'release'])) {
    throw new Exception('Invalid action.');
  }
  if ($id <= 0) {
    throw new Exception('Invalid request.');
  }

  $raw_msg = trim($_POST['msg'] ?? '');
  if ($raw_msg == '') {
    throw new Exception('Enter Message !');
  }
  $message_hist = mysqli_real_escape_string($con, mb_substr($raw_msg, 0, 250));

  /* ---------- request (locked until commit) ---------- */
  $sql_fetch = mysqli_query($con, "SELECT * FROM $maintable WHERE id = '$id' FOR UPDATE");
  $fetch     = mysqli_fetch_object($sql_fetch);
  if (!$fetch) {
    throw new Exception('Request not found.');
  }

  $requestbyid = $fetch->created_by;
  $deptid      = getdeptid($con, $requestbyid);
  $menuid      = getMenuById($con, $menu_url);
  $stageNo     = $fetch->stage_no;
  $hist_pan    = mysqli_real_escape_string($con, (string) $fetch->pan_number);
  $hist_gstin  = mysqli_real_escape_string($con, (string) $fetch->gstin_number);

  if (empty($menuid)) {
    throw new Exception('Approval menu is not configured. Please contact the administrator.');
  }

  /* latest group id of this request (1 when there is none) */
  $group_id = getDbResult($con, $group_id_nm, $histrytable, "$refidcol = '$id' ORDER BY id DESC LIMIT 1");
  if (empty($group_id)) {
    $group_id = 1;
  }

  /* ---------- who can act (same rule as the view page) ---------- */
  if ($act == 'release') {
    if ($fetch->status != 4) {
      throw new Exception('Unable to process your request! This request is not on Hold.');
    }
    $hq = mysqli_query($con, "SELECT `$approvercol` AS b FROM `$histrytable` WHERE `$refidcol` = '$id' AND `$approve` = '4' ORDER BY id DESC LIMIT 1");
    $hr = $hq ? mysqli_fetch_object($hq) : null;
    if (!$hr || $hr->b != $sessionid) {
      throw new Exception('Only the person who put this request on Hold can release it.');
    }
  } else {
    if (in_array((string) $fetch->status, ['1', '3', '4', '5'])) {
      throw new Exception('Unable to process your request! Multiple submission not allowed.');
    }
    $apr_btn  = checkbutton($con, $menuid, $fetch->stage_no, $fetch->status, '', '', $deptid, '', $histrytable, $refidcol, $id, $approvercol, $approve, $requestbyid, $stagenocol, '', $group_id_nm, $group_id);
    $apr_emps = array_map('trim', explode(',', (string) $apr_btn));
    if (!in_array((string) $sessionid, $apr_emps)) {
      throw new Exception('You are not allowed to take action on this request.');
    }
  }


  /* ============================== APPROVE ============================== */
  if ($act == 'approve') {
    $stageno = $fetch->stage_no;
    $status  = $fetch->status;

    // project, sub project, amount and organisation are not used here, so they are passed empty
    $resultdatas = getapprovaldetails($con, $menuid, $stageno, '', $id, $status, $histrytable, $refidcol, $approvercol, $approve, '', '', $deptid, $requestbyid, '', $stagenocol, $group_id_nm, $group_id);

    $nstatus            = $resultdatas[0]; //status for main table
    $custage            = $resultdatas[1]; //stage no for main table
    $apstatus           = $resultdatas[2]; //status for history table
    $remark             = $resultdatas[3]; //remark for history table
    $apprvstageno       = $resultdatas[4]; //stage no for history table
    $group_id_app_value = $resultdatas[5]; //group id for history table

    /* same person, same action within 10 minutes is a double click */
    $timeLimit    = date("Y-m-d H:i:s", strtotime("-10 minutes"));
    $checkHistory = mysqli_query($con, "SELECT id FROM $histrytable WHERE $refidcol = '$id' AND `$approve` = '$apstatus' AND $stagenocol = '$apprvstageno' AND $approvercol = '$sessionid' AND created_on >= '$timeLimit' LIMIT 1");
    if (mysqli_num_rows($checkHistory) > 0) {
      throw new Exception("Duplicate approval within 10 minutes not allowed.");
    }

    /* 1) main table : new status + stage (approve_by / approve_date only on FINAL approval) */
    if ($nstatus == 1) {
      $appupd = mysqli_query($con, "UPDATE `$maintable` SET `status` = '$nstatus', `stage_no` = '$custage', `approve_by` = '$sessionid', `approve_date` = '$approval_date' WHERE `id` = '$id'");
    } else {
      $appupd = mysqli_query($con, "UPDATE `$maintable` SET `status` = '$nstatus', `stage_no` = '$custage' WHERE `id` = '$id'");
    }
    if (!$appupd) {
      throw new Exception("Update failed");
    }

    /* 2) history table : one row for this approval */
    $sql = mysqli_query($con, "INSERT INTO `$histrytable`(`$refidcol`,`pan`,`gstin`,`$approvercol`,`created_on`,`status`,`stage_no`,`msg`,`remark`,`ip_address`,`group_id`) VALUES ('$id','$hist_pan','$hist_gstin','$sessionid','$approval_date','$apstatus','$apprvstageno','$message_hist','$remark','$ip_address','$group_id_app_value')");
    if (!$sql) {
      throw new Exception("Insert failed");
    }

    $check_stage_no1 = mysqli_query($con, "SELECT * FROM $maintable WHERE id = '$id'");
    $stage_no_res1   = mysqli_fetch_object($check_stage_no1);

    //-Notification --
    if ($nstatus == 1) {

      /* ---------- FINAL APPROVAL : update PAN / GSTIN of the debtor in the customer master ----------
         change_type 1 = PAN, 2 = GSTIN, 3 = PAN & GSTIN
         Same transaction: if anything fails, the whole approval is rolled back. */
      $debtor_id = (int) $fetch->debtor_id;
      if ($debtor_id <= 0) {
        throw new Exception('Debtor reference is missing.');
      }
      $set = [];
      if ($fetch->change_type == 1 || $fetch->change_type == 3) {
        if (empty($fetch->pan_number)) {
          throw new Exception('New PAN is missing.');
        }
        $set[] = "`$cust_pan_col` = '" . mysqli_real_escape_string($con, $fetch->pan_number) . "'";
      }
      if ($fetch->change_type == 2 || $fetch->change_type == 3) {
        if (empty($fetch->gstin_number)) {
          throw new Exception('New GSTIN is missing.');
        }
        $set[] = "`$cust_gstin_col` = '" . mysqli_real_escape_string($con, $fetch->gstin_number) . "'";
      }
      if (empty($set)) {
        throw new Exception('Change type is invalid.');
      }
      $cu = mysqli_query($con, "UPDATE `$cust_table` SET " . implode(', ', $set) . " WHERE `id` = '$debtor_id'");
      if (!$cu) {
        throw new Exception('Customer update failed');
      }

      // final approval -> tell the creator
      $notificationmsg = "Debtor Details Change Request is Finally Approved By " . $sessionname;
      saveNotice($con, $id, $notice_hd, '', $notif_my, '', $notificationmsg, $stage_no_res1->created_by, $sessionid, $approval_date);

    } else {
      // next stage -> tell the next approver(s)
      $group_id_now = getDbResult($con, $group_id_nm, $histrytable, "$refidcol = '$id' ORDER BY id DESC LIMIT 1");

      $action_button_show = getapprover($con, $menuid, $stage_no_res1->stage_no, $stage_no_res1->status, '', '', $deptid, '', $stage_no_res1->created_by, $histrytable, $refidcol, $id, $approve, $stagenocol, $approvercol, '', $group_id_nm, $group_id_now);

      $approvers = array_unique(array_filter(array_map('intval', explode(',', (string) $action_button_show))));
      if (empty($approvers) || strpos((string) $action_button_show, 'Error') === 0) {
        error_log('Debtor details approve: next approver not found for request ' . $id . ' | ' . var_export($action_button_show, true));
      }

      $notificationmsg = "Debtor Details Change Request is Approved By " . $sessionname . " is pending for Next stage approval on your side.";
      foreach ($approvers as $approver) {
        saveNotice($con, $id, $notice_hd, '', sprintf($notif_next, $id), '', $notificationmsg, $approver, $sessionid, $approval_date);
      }
    }

    mysqli_commit($con);
    echo "APPROVED";
    exit();
  }


  /* ============================== RECHECK (status 3) ============================== */
  if ($act == 'recheck') {
    if (!mysqli_query($con, "UPDATE `$maintable` SET `status`='3' WHERE id = '$id'")) {
      throw new Exception("Update Failed");
    }
    $sql = mysqli_query($con, "INSERT INTO `$histrytable`(`$refidcol`,`pan`,`gstin`,`$approvercol`,`created_on`,`status`,`stage_no`,`msg`,`remark`,`ip_address`,`group_id`) VALUES ('$id','$hist_pan','$hist_gstin','$sessionid','$approval_date','3','$stageNo','$message_hist','Recheck','$ip_address','$group_id')");
    if (!$sql) {
      throw new Exception("Insert Failed");
    }
    $notificationmsg = "Debtor Details Change Request is Rechecked By " . $sessionname;
    saveNotice($con, $id, $notice_hd, '', $notif_my, '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
    mysqli_commit($con);
    echo "RECHECKED";
    exit();
  }


  /* ============================== HOLD (status 4) ============================== */
  if ($act == 'hold') {
    $hold_days = intval($_POST['hold_days'] ?? 0);
    if ($hold_days <= 0) {
      throw new Exception('Enter valid Hold Days !');
    }
    if (!mysqli_query($con, "UPDATE `$maintable` SET `status`='4' WHERE id = '$id'")) {
      throw new Exception("Update Failed");
    }
    $sql = mysqli_query($con, "INSERT INTO `$histrytable`(`$refidcol`,`pan`,`gstin`,`$approvercol`,`created_on`,`status`,`stage_no`,`msg`,`remark`,`ip_address`,`hold_days`,`group_id`) VALUES ('$id','$hist_pan','$hist_gstin','$sessionid','$approval_date','4','$stageNo','$message_hist','Hold','$ip_address','$hold_days','$group_id')");
    if (!$sql) {
      throw new Exception("Insert Failed");
    }
    $notificationmsg = "Debtor Details Change Request is put on Hold By " . $sessionname . " for " . $hold_days . " day(s)";
    saveNotice($con, $id, $notice_hd, '', $notif_my, '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
    mysqli_commit($con);
    echo "Hold";
    exit();
  }


  /* ============================== RELEASE (back to the same stage) ============================== */
  if ($act == 'release') {
    $nstatus = ($stageNo == 0) ? 0 : 2;
    if (!mysqli_query($con, "UPDATE `$maintable` SET `status`='$nstatus' WHERE id='$id'")) {
      throw new Exception("Update Failed");
    }
    if (!mysqli_query($con, "UPDATE `$histrytable` SET `status`='96' WHERE `$refidcol`='$id' AND `status` = 4")) {
      throw new Exception("Hold Update Failed");
    }
    $sql = mysqli_query($con, "INSERT INTO `$histrytable`(`$refidcol`,`pan`,`gstin`,`$approvercol`,`created_on`,`status`,`stage_no`,`msg`,`remark`,`ip_address`,`group_id`) VALUES ('$id','$hist_pan','$hist_gstin','$sessionid','$approval_date','95','$stageNo','$message_hist','Released','$ip_address','$group_id')");
    if (!$sql) {
      throw new Exception("Insert Failed");
    }
    $notificationmsg = "Debtor Details Change Request is Released by " . $sessionname;
    saveNotice($con, $id, $notice_hd, '', $notif_my, '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
    mysqli_commit($con);
    echo "Release";
    exit();
  }


  /* ============================== REJECT (status 6 = Cancel) ============================== */
  if ($act == 'cancel') {
    $update_stage_no = mysqli_query($con, "UPDATE `$maintable` SET `status`='6' WHERE id = '$id'");
    if (!$update_stage_no) {
      throw new Exception("Update Failed");
    }
    $sql = mysqli_query($con, "INSERT INTO `$histrytable`(`$refidcol`,`pan`,`gstin`,`$approvercol`,`created_on`,`status`,`stage_no`,`msg`,`remark`,`ip_address`,`group_id`) VALUES ('$id','$hist_pan','$hist_gstin','$sessionid','$approval_date','6','$stageNo','$message_hist','Reject','$ip_address','$group_id')");
    if (!$sql) {
      throw new Exception("Insert Failed");
    }

    $notificationmsg = "Debtor Details Change Request is Rejected By " . $sessionname;
    saveNotice($con, $id, $notice_hd, '', $notif_my, '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
    mysqli_commit($con);
    echo "CANCELLED";
    exit(); 
  }

} catch (mysqli_sql_exception $e) {
  // database problem: real reason goes to the log only
  mysqli_rollback($con);
  error_log('Debtor details approval SQL error: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
  echo 'Database error while saving the action. Please contact the administrator.';
  exit();
} catch (Exception $e) {
  mysqli_rollback($con);
  echo $e->getMessage();
  exit();
}
?>