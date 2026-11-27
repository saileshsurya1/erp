<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
include_once('../../workflownotif.php');
include_once "../../erp_reports/all_activity/function.php";

if (isset($_POST['subtype']) && isset($_POST['rowid'])) {

  $id             = mysqli_real_escape_string($con, $_POST['rowid']);
  $subtype        = mysqli_real_escape_string($con, $_POST['subtype']);
  $beneficiary_nm = mysqli_real_escape_string($con, $_POST['beneficiary_nm']);
  $accunt_type    = mysqli_real_escape_string($con, $_POST['accunt_type']);
  $domtic_ifsc    = mysqli_real_escape_string($con, $_POST['domtic_ifsc'] ?? '');
  $swift_code     = mysqli_real_escape_string($con, $_POST['swift_code']  ?? '');

  /* Org / Prj / SubPrj */
  $org_id    = mysqli_real_escape_string($con, $_POST['org_id']    ?? '');
  $prj_id    = mysqli_real_escape_string($con, $_POST['prj_id']    ?? '');
  $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id'] ?? '');

  if ($accunt_type == 'Domestic') {
    $account_no  = mysqli_real_escape_string($con, $_POST['domtic_account_no']);
    $banknm      = mysqli_real_escape_string($con, $_POST['domtic_banknm']);
    $branchnam   = mysqli_real_escape_string($con, $_POST['domtic_branchnam']);
    $domtic_ifsc = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
    $swift_code  = '';
  } else {
    $account_no  = mysqli_real_escape_string($con, $_POST['intrntnal_account_no']);
    $banknm      = mysqli_real_escape_string($con, $_POST['intrntnal_banknm']);
    $branchnam   = mysqli_real_escape_string($con, $_POST['intrntnal_branchnam']);
    $domtic_ifsc = '';
    $swift_code  = mysqli_real_escape_string($con, $_POST['swift_code']);
  }

  /* ---- PAN helper ---- */
  function getPan($lnkwith, $id, $con)
  {
    $pan = '';
    switch ($lnkwith) {
      case 'prj_supplier':
        $row = mysqli_fetch_object(mysqli_query($con, "SELECT supplier_pan AS pan FROM prj_supplier WHERE id = '$id'"));
        $pan = !empty($row->pan) ? $row->pan : '';
        break;
      case 'prj_vendor':
        $row = mysqli_fetch_object(mysqli_query($con, "SELECT vendor_pan AS pan FROM prj_vendor WHERE id = '$id'"));
        $pan = !empty($row->pan) ? $row->pan : '';
        break;
      case 'prj_transport':
        $row = mysqli_fetch_object(mysqli_query($con, "SELECT pan FROM prj_transport WHERE id = '$id'"));
        $pan = !empty($row->pan) ? $row->pan : '';
        break;
      case 'prj_creditor':
        $row = mysqli_fetch_object(mysqli_query($con, "SELECT pan FROM prj_creditor WHERE id = '$id'"));
        $pan = !empty($row->pan) ? $row->pan : '';
        break;
      case 'fin_customers':
        $row = mysqli_fetch_object(mysqli_query($con, "SELECT pan FROM fin_customers WHERE id = '$id'"));
        $pan = !empty($row->pan) ? $row->pan : '';
        break;
    }
    return $pan;
  }

  /* ---- Duplicate checks (unchanged) ---- */
  $dupQry = mysqli_query($con, "SELECT * FROM fin_beneficiary_accuntdtls WHERE id != '$id' AND account_no='$account_no' AND subtype='$subtype' AND beneficiary_nm='$beneficiary_nm' AND apvl_status !='6'");
  if (mysqli_num_rows($dupQry) > 0) {
    echo json_encode(['success' => false, 'errormsg' => "Same beneficiary with this account number already exists"]);
    exit;
  }

  $detailsQry = mysqli_query($con, "SELECT * FROM fin_grouping_subtype WHERE id = '{$subtype}'");
  $fthdDeQry  = mysqli_fetch_object($detailsQry);

  if ($fthdDeQry->lnkwith == 'mstr_emp') {
    $q = "SELECT * FROM fin_beneficiary_accuntdtls WHERE id != '$id' AND account_no='$account_no' AND apvl_status != '6'";
    $exists = mysqli_query($con, $q);
    $allowReuse = true;
    while ($existRow = mysqli_fetch_object($exists)) {
      $empRow = mysqli_fetch_object(mysqli_query($con, "SELECT status FROM mstr_emp WHERE id='{$existRow->beneficiary_nm}'"));
      if ($empRow && $empRow->status == 1) {
        $allowReuse = false;
        break;
      }
    }
    if (!$allowReuse) {
      echo json_encode(['success' => false, 'errormsg' => "Account already exists with an active employee!"]);
      exit;
    }
  } else {
    $new_pan = getPan($fthdDeQry->lnkwith, $beneficiary_nm, $con);
    $existingAcc = mysqli_query($con, "SELECT * FROM fin_beneficiary_accuntdtls WHERE id != '$id' AND account_no = '$account_no' AND apvl_status !='6' AND subtype='$subtype'");
    if (mysqli_num_rows($existingAcc) > 0) {
      $existRow     = mysqli_fetch_object($existingAcc);
      $existSubtype = $existRow->subtype;
      $existBenefNm = $existRow->beneficiary_nm;
      $subtypeQry   = mysqli_query($con, "SELECT * FROM fin_grouping_subtype WHERE id = '{$existSubtype}'");
      $subObj       = mysqli_fetch_object($subtypeQry);
      $old_pan      = getPan($subObj->lnkwith, $existBenefNm, $con);
      if (empty($old_pan) || empty($new_pan)) {
        echo json_encode(['success' => false, 'errormsg' => "PAN numbers are missing. Please update PAN.!"]);
        exit;
      } else if ($old_pan !== $new_pan) {
        echo json_encode(['success' => false, 'errormsg' => "Account already exists with a different PAN!"]);
        exit;
      }
    }
  }

  /* ---- File uploads (unchanged) ---- */
  if ($_POST['oldbnkdtls_attch'] != '' && $_FILES['bnkdtls_attch']['name'] == FALSE) {
    $bnkdtls_attch = $_POST['oldbnkdtls_attch'];
  } else if ($_FILES['bnkdtls_attch']['name'] != '') {
    $bnkfile = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_FILENAME);
    $bnkext  = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_EXTENSION);
    $bnkdtls_attch = $bnkfile . '-' . time() . '.' . $bnkext;
    move_uploaded_file($_FILES["bnkdtls_attch"]["tmp_name"], 'images/bnkdtls_attch/' . $bnkdtls_attch);
  } else {
    $bnkdtls_attch = '';
  }

  if ($_POST['oldbhimscrnshot_attch'] != '' && $_FILES['bhimscrnshot_attch']['name'] == FALSE) {
    $bhimscrnshot_attch = $_POST['oldbhimscrnshot_attch'];
  } else if ($_FILES['bhimscrnshot_attch']['name'] != '') {
    $bhim_file = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_FILENAME);
    $bhim_ext  = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_EXTENSION);
    $bhimscrnshot_attch = $bhim_file . '-' . time() . '.' . $bhim_ext;
    move_uploaded_file($_FILES["bhimscrnshot_attch"]["tmp_name"], 'images/bhimscreenshot_attch/' . $bhimscrnshot_attch);
  } else {
    $bhimscrnshot_attch = '';
  }

  if (!empty($_FILES['chqbook_attch']['name'])) {
    $chqbook_file = pathinfo($_FILES['chqbook_attch']['name'], PATHINFO_FILENAME);
    $chqbook_ext  = pathinfo($_FILES['chqbook_attch']['name'], PATHINFO_EXTENSION);
    $chqbook_attch_dtls = $chqbook_file . '-' . time() . '.' . $chqbook_ext;
    move_uploaded_file($_FILES["chqbook_attch"]["tmp_name"], 'images/chqbook_attachmnt/' . $chqbook_attch_dtls);
  } else {
    $chqbook_attch_dtls = $_POST['oldchqbook_attch'] ?? '';
  }

  $verifyStatus = mysqli_real_escape_string($con, $_POST['apiAttachVerifi']    ?? '');
  $verifyReason = mysqli_real_escape_string($con, $_POST['apiAttachVerifiMsg'] ?? '');
  $reqmsg       = mysqli_real_escape_string($con, $_POST['reqmsg']);

  $created_byid = $_SESSION['ERP_SESS_ID'];
  $sessionid    = $_SESSION['ERP_SESS_ID'];
  $creation_on  = date('Y-m-d');
  $ip_address   = $_SERVER['REMOTE_ADDR'];
  $created_at   = date('Y-m-d H:i:s');
  $created_time = date('H:i:s');

  /* ==========================================================
       UPDATE main record — includes org_id / prj_id / subprj_id
       ========================================================== */
  $updateqry = mysqli_query($con, "UPDATE `fin_beneficiary_accuntdtls` SET 
        `subtype`='$subtype', 
        `beneficiary_nm`='$beneficiary_nm', 
        `accunt_type`='$accunt_type', 
        `account_no`='$account_no', 
        `banknm`='$banknm', 
        `branchnam`='$branchnam', 
        `domtic_ifsc`='$domtic_ifsc', 
        `swift_code`='$swift_code', 
        `bnkdtls_attch`='$bnkdtls_attch', 
        `bhimscrnshot_attch`='$bhimscrnshot_attch', 
        `reqmsg`='$reqmsg', 
        `created_by`='$created_byid', 
        `creation_on`='$creation_on', 
        `apvl_status`='0',
        `stage_no`='0', 
        `chqbook_attch`='$chqbook_attch_dtls', 
        `verifyStatus`='$verifyStatus', 
        `verifyReason`='$verifyReason',
        `org_id`='$org_id',
        `prj_id`='$prj_id',
        `subprj_id`='$subprj_id'
        WHERE id='" . $id . "' ");

  if (!$updateqry) {
    echo json_encode(['success' => false, 'errormsg' => 'Unable To Update Details']);
    exit;
  }

  /* ---- History record ---- */
  $message = "Update Successfully";
  $query1 = mysqli_query($con, "INSERT INTO `fin_beneficiary_accunt_apvl` 
        (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`,
         `ip_address`, `created_at`, `created_time`, `created_by`, `remarks`,
         `act_status`, `updated_on`, `group_id`)
        VALUES
        ('$id','0', '$created_byid', '', '$message',
         '$ip_address', '$created_at','$created_time','$created_byid','Update',
         '0','$created_at', '1')");

  /* ==========================================================
       APPROVER LOOKUP — full 18-argument matrix-aware call
       ========================================================== */
  $page_url = "master_fin/beneficiary/pending_beneficiary_accountlist.php";
  $menuid   = getMenuById($con, $page_url);

  $emp_res      = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$sessionid'");
  $emp_data     = mysqli_fetch_object($emp_res);
  $empfull_name = $emp_data->fullname ?? '';
  $deptid       = getdeptid($con, $sessionid);

  /* Latest history row for this record — for group_id */
  $details_table = 'fin_beneficiary_accunt_apvl';
  $refidcol      = 'benficary_acunt_id';
  $group_id_nm   = 'group_id';
  $where         = "$refidcol = '$id' ORDER BY `id` DESC LIMIT 1";
  $group_id_val  = getDbResult($con, $group_id_nm, $details_table, $where);
  if (empty($group_id_val)) $group_id_val = 1;

  $stage_no    = 0;
  $apvl_status = 0;

  $employeeid = getapprover(
    $con,
    $menuid,              // 1  menu id
    $stage_no,            // 2  stage
    $apvl_status,         // 3  status
    $prj_id,              // 4  project id
    $subprj_id,           // 5  sub-project id
    $deptid,              // 6  dept id
    '',                   // 7  request amount
    $sessionid,           // 8  created by (employee id)
    $details_table,       // 9  history table
    $refidcol,            // 10 history FK col
    $id,                  // 11 ref id (main row id)
    'act_status',         // 12 history status col
    'aprvl_stage',        // 13 history stage col
    'aprvl_id',           // 14 history approver col
    $org_id,              // 15 org id
    $group_id_nm,         // 16 group column name
    $group_id_val         // 17 group value
  );

  /* ---- Notification to approver ---- */
  $notificationmsg = "New Beneficiary Account- " . $account_no . " is Updated by : " . $empfull_name . " and pending for Approval in your side.";
  sendWfnotification($con, $notificationmsg, $id, "Beneficiary", '', '', $employeeid, $page_url, $sessionid);

  /* ---- Activity log ---- */
  $module          = "Master Data";
  $sub_module      = "Finance";
  $sub_sub_module  = "Beneficiary Addition";
  $sub_sub_module2 = "Update Beneficiary Account";
  $sts_dtls        = "Updated";
  $module_dtls     = "master_fin/beneficiary/view_beneficiary_accunt.php?id=" . $id;
  storeAllActivity(
    $con,
    $module,
    $sub_module,
    $module_dtls,
    $sts_dtls,
    $ip_address,
    $sessionid,
    $sub_sub_module,
    $sub_sub_module2
  );

  /* ---- Response ---- */
  $result = mysqli_query($con, "SELECT * FROM `fin_beneficiary_accuntdtls` WHERE id = '" . $id . "'");
  $beni   = mysqli_fetch_object($result);
  $domtic_ifsc = ($accunt_type == 'Domestic') ? $beni->domtic_ifsc : $beni->swift_code;

  $data = array(
    'success'              => true,
    'subtype'              => $beni->subtype,
    'beneficiaryid'        => $beni->beneficiary_nm,
    'beneficiaryaccountno' => $beni->account_no,
    'beneficiaryifsc'      => $domtic_ifsc,
    'bankname'             => $beni->banknm
  );

  header('Content-Type: application/json');
  echo json_encode($data);
}
