<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
if (session_id() == "") {
  session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
if (isset($_POST['cstmrsbmt'])) // Add query
{
  $group_type = mysqli_real_escape_string($con, $_POST['group_type']);
  $group_subtype = mysqli_real_escape_string($con, $_POST['group_subtype']);
  $cstmrtype = mysqli_real_escape_string($con, $_POST['cstmrtype']);
  $prmcontact = mysqli_real_escape_string($con, $_POST['prmcontact']);
  $companynm = mysqli_real_escape_string($con, $_POST['companynm']);
  $cusmail = mysqli_real_escape_string($con, $_POST['cusmail']);
  $workph = mysqli_real_escape_string($con, $_POST['workph']);
  $mobileno = mysqli_real_escape_string($con, $_POST['mobileno']);
  $dsgntn = mysqli_real_escape_string($con, $_POST['dsgntn']);
  $dprtmnt = mysqli_real_escape_string($con, $_POST['dprtmnt']);
  $website = mysqli_real_escape_string($con, $_POST['website']);
  $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
  $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
  if ($_FILES['gstin_attach']['name'] != '') {
    $extq = pathinfo($_FILES['gstin_attach']['name'], PATHINFO_EXTENSION);
    $gstin_attach = time() . rand(1000, 9999) . '.' . $extq;
    $appntupl = move_uploaded_file($_FILES["gstin_attach"]["tmp_name"], '../customer_attach/gst_attach/' . $gstin_attach);
  } else {
    $gstin_attach = '';
  }
  if ($_FILES['pan_attach']['name'] != '') {
    $extn = pathinfo($_FILES['pan_attach']['name'], PATHINFO_EXTENSION);
    $pan_attach = time() . rand(1000, 9999) . '.' . $extn;
    $appntupl = move_uploaded_file($_FILES["pan_attach"]["tmp_name"], '../customer_attach/pan_attach/' . $pan_attach);
  } else {
    $pan_attach = '';
  }
  $pan_or_tan_prefer = mysqli_real_escape_string($con, $_POST['pan_or_tan_prefer']);
  if (strtolower($pan_or_tan_prefer) == "tan") {
    $pan_or_tan_prefer = '1';
  } else {
    $pan_or_tan_prefer = '0';
  }

  $pan = mysqli_real_escape_string($con, $_POST['pan']);
  $tan = mysqli_real_escape_string($con, $_POST['tan']);
  $supplyplace = mysqli_real_escape_string($con, $_POST['supplyplace']);
  $taxprefer = mysqli_real_escape_string($con, $_POST['taxprefer']);
  if ($taxprefer == "Taxable") {
    $exmrsn = '';
  } else {
    $exmrsn = mysqli_real_escape_string($con, $_POST['exmrsn']);
  }
  $bilattn = mysqli_real_escape_string($con, $_POST['bilattn']);
  $bilcntry = mysqli_real_escape_string($con, $_POST['bilcntry']);
  $biladd = mysqli_real_escape_string($con, $_POST['biladd']);
  $bilcity = mysqli_real_escape_string($con, $_POST['bilcity']);
  $bilstate = mysqli_real_escape_string($con, $_POST['bilstate']);
  $bilzip = mysqli_real_escape_string($con, $_POST['bilzip']);
  $bilphone = mysqli_real_escape_string($con, $_POST['bilphone']);
  $bilfax = mysqli_real_escape_string($con, $_POST['bilfax']);
  $shpattn = mysqli_real_escape_string($con, $_POST['shpattn']);
  $shpcntry = mysqli_real_escape_string($con, $_POST['shpcntry']);
  $shpadd = mysqli_real_escape_string($con, $_POST['shpadd']);
  $shpcity = mysqli_real_escape_string($con, $_POST['shpcity']);
  $shpstate = mysqli_real_escape_string($con, $_POST['shpstate']);
  $shpzip = mysqli_real_escape_string($con, $_POST['shpzip']);
  $shpphone = mysqli_real_escape_string($con, $_POST['shpphone']);
  $shpfax = mysqli_real_escape_string($con, $_POST['shpfax']);
  //$created_by = $_SESSION['ERP_SESS_ID'];
  $created_by = $sessionid;
  $stage_no = '0';
  $page = "mngcreditor.php";
  $sup_status = '0';
  $unique_id = date('Ymdhis');
  $created_on = date('Y-m-d H:i:s');

  if ($group_subtype == '1') {
    if (($gsttreat == 'Registered Business - Regular' || $gsttreat == 'Registered Business - Composition') && $taxprefer == 'Taxable') {
      $fetchchk = mysqli_query($con, "SELECT `sup_tin_no`,`gsttreat`,`sup_status` FROM `prj_supplier` WHERE `sup_tin_no`='$gstin'  ");
      $numchk = mysqli_num_rows($fetchchk);
    }
    if ($numchk > 0) {
      $msg = "Supplier Details Already Added";
    } else {

      $query = "INSERT INTO `prj_supplier`(`group_type`, `group_subtype`, `cstmrtype`, `supplier_name`, `supplier_contact`, `supplier_altno`, `contact_person`, `supplier_mail`, `dsgntn`, `dprtmnt`, `website`, `gsttreat`, `sup_tin_no`, `gstin_attach`, `pan_or_tan_prefer`, `supplier_pan`, `supplier_tan`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `supplier_address`, `bilcity`, `bilstate`, `bilphone`, `bilfax`, `suplr_pincode`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`,`created_by`,`sup_status`, `stage_no`,`unique_id`, `created_on`, `status`) VALUES ('$group_type','$group_subtype','$cstmrtype','$companynm','$workph','$mobileno','$prmcontact','$cusmail','$dsgntn','$dprtmnt','$website','$gsttreat','$gstin','$gstin_attach', '$pan_or_tan_prefer', '$pan', '$tan', '$pan_attach','$supplyplace','$taxprefer','$exmrsn','$bilattn','$bilcntry','$biladd','$bilcity','$bilstate','$bilphone','$bilfax','$bilzip','$shpattn','$shpcntry','$shpadd','$shpcity','$shpstate','$shpzip','$shpphone','$shpfax','$created_by','$sup_status','$stage_no','$unique_id','$created_on','1')";

      $sql = mysqli_query($con, $query);
      $last_id = mysqli_insert_id($con);
      //Umesh Code -----------
      $check_query = "SELECT `id` FROM `pur_supplier` WHERE `supplier_pan` = '$pan'";
     $check_result = mysqli_query($con, $check_query);
    if (mysqli_num_rows($check_result) > 0) {
    // If PAN exists, fetch the ID
        $row = mysqli_fetch_assoc($check_result);
        $new_sup_id = $row['id'];

    // Update pur_supplier with the new_sup_id
        $update_query = "UPDATE `prj_supplier` SET `new_sup_id` = '$new_sup_id' WHERE `supplier_pan` = '$pan' AND `id` = '$last_id'";
        $update_result = mysqli_query($con, $update_query);
        $update_id=mysqli_query($con,"UPDATE pur_supplier SET old_id='$last_id' WHERE id='$new_sup_id'");
   }
    //Umesh Code -------------
      if ($sql) {
        $oth = count($_POST['other_name']);
        for ($i = 0; $i < $oth; $i++) {
          if ($_POST['other_name'][0] != '') {
            $other_name = $_POST['other_name'][$i];

            if ($_FILES['other_attach']['name'][$i] != '') {

              $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

              $other_attach = time() . rand(1000, 9999) . '.' . $exn;

              $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], '../customer_attach/other_attach/' . $other_attach);
            } else {
              $other_attach = '';
            }
            $othins = mysqli_query($con, "INSERT INTO `prj_supplier_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
          }
        }

        $hold_days = '0';
        $created_by = $sessionid;
        $message = "New Supplier is Created and pending for Approval in your side. ";
        $remark = "Request Raised";
        $stage_no = '0';
        $hold_end_date = '0000-00-00';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $table_name = "prj_supplier";
        $type = "Supplier";
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $history_query = "INSERT INTO `prj_creditor_history_details`(`parent_id`, `message`, `hold_days`, `created_at`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `act_status`, `type`, `table_name`, `ip_address`) VALUES ('$last_id', '$message', '$hold_days', '$created_at', '$hold_end_date', '$created_by', '$remark', '$stage_no', '$act_status', '$type', '$table_name', '$ip_address')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_query) {
          $url = "master/creditor/mngcreditor.php";
          $menuid = getMenuById($con, $url);
          $stage_no = '0';
          $status = '0';
          $project_id = '';
          $subproj_id = '';
          $reqamount = '';
          $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$sessionid'");
          $fetch = mysqli_fetch_object($qry);
          $created_by = $fetch->fullname;
          $empid = $_SESSION['ERP_SESS_ID'];
          $deptid = getdeptid($con, $empid);
          $req_no = '';
          $request_amount = '';
          $approval_date = date("Y-m-d H:i:s");
          $reciever = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
          $notificationmsg = "New Supplier is Created by " . $created_by . " and is pending for Approval in your side. "; //notification msg
          saveNotice($con, $last_id, "Supplier", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
          //=========Work Flow Notification============
          echo "<script>alert('Supplier Details Added Successfully.')</script>";
          echo "<script>";
          echo "document.location='mngcreditor.php'";
          echo "</script>";
        }
      }
    }
  } else if ($group_subtype == '2') {

    $page = "mng_crdtr_vendor.php";
    $vendor_status = 0;
    $login_id = time();
    $login_pass = hash_hmac('sha512', 'password', 'surya');
    $login_stat = '1';
    if (($gsttreat == 'Registered Business - Regular' || $gsttreat == 'Registered Business - Composition') && $taxprefer == 'Taxable') {
      $fetchchk = mysqli_query($con, "SELECT `tin_no`,`gsttreat`,`vendor_status` FROM `prj_vendor` WHERE `tin_no`='$gstin' ");
      $numchk = mysqli_num_rows($fetchchk);
    }
    if ($numchk > 0) {
      $msg = "Vendor Details Already Added";
    } else {
      $query = "INSERT INTO `prj_vendor`(`group_type`, `group_subtype`, `cstmrtype`, `vendor_name`, `vendor_contact`, `vendor_altno`, `vendor_mail`, `contact_name`, `desgn`, `dprtmnt`, `website`, `gsttreat`, `tin_no`, `gstin_attach`, `pan_or_tan_prefer`, `vendor_pan`, `vendor_tan`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `vendor_address`, `bilcity`, `bilstate`, `bilphone`, `bilfax`, `pin`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`, `created_by`, `vendor_status`, `stage_no`, `unique_id`, `created_on`, `status`, `login_id`, `login_pass`, `login_stat`) VALUES ('$group_type','$group_subtype','$cstmrtype','$companynm','$workph','$mobileno','$cusmail','$prmcontact','$dsgntn','$dprtmnt','$website','$gsttreat','$gstin','$gstin_attach','$pan_or_tan_prefer', '$pan', '$tan','$pan_attach','$supplyplace','$taxprefer','$exmrsn','$bilattn','$bilcntry','$biladd','$bilcity','$bilstate','$bilphone','$bilfax','$bilzip','$shpattn','$shpcntry','$shpadd','$shpcity','$shpstate','$shpzip','$shpphone','$shpfax','$created_by','$vendor_status','$stage_no','$unique_id','$created_on','1','$login_id','$login_pass','$login_stat')";

      $sql = mysqli_query($con, $query);
      $last_id = mysqli_insert_id($con);
      if ($sql) {
        $oth = count($_POST['other_name']);
        for ($i = 0; $i < $oth; $i++) {
          if ($_POST['other_name'][0] != '') {
            $other_name = $_POST['other_name'][$i];

            if ($_FILES['other_attach']['name'][$i] != '') {

              $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

              $other_attach = time() . rand(1000, 9999) . '.' . $exn;

              $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], '../customer_attach/other_attach/' . $other_attach);
            } else {
              $other_attach = '';
            }
            $othins = mysqli_query($con, "INSERT INTO `prj_vendor_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
          }
        }

        $hold_days = '0';
        $created_by = $sessionid;
        $message = "New Vendor is Created and pending for Approval in your side. ";
        $remark = "Request Raised";
        $stage_no = '0';
        $hold_end_date = '0000-00-00';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $table_name = "prj_vendor";
        $type = "Vendor";
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $history_query = "INSERT INTO `prj_creditor_history_details`(`parent_id`, `message`, `hold_days`, `created_at`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `act_status`, `type`, `table_name`, `ip_address`) VALUES ('$last_id', '$message', '$hold_days', '$created_at', '$hold_end_date', '$created_by', '$remark', '$stage_no', '$act_status', '$type', '$table_name', '$ip_address')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_query) {
          $url = "master/creditor/mng_crdtr_vendor.php";
          $menuid = getMenuById($con, $url);
          $stage_no = '0';
          $status = '0';
          $project_id = '';
          $subproj_id = '';
          $reqamount = '';
          $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$sessionid'");
          $fetch = mysqli_fetch_object($qry);
          $created_by = $fetch->fullname;
          $empid = $_SESSION['ERP_SESS_ID'];
          $deptid = getdeptid($con, $empid);
          $req_no = '';
          $request_amount = '';
          $approval_date = date("Y-m-d H:i:s");
          $reciever = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
          $notificationmsg = "New Vendor is Created by " . $created_by . " and pending for Approval in your side. "; //notification msg
          saveNotice($con, $last_id, "Vendor", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
          //=========Work Flow Notification============
          echo "<script>alert('Vendor Details Added Successfully.')</script>";
          echo "<script>";
          echo "document.location='mng_crdtr_vendor.php'";
          echo "</script>";
        }
      }
    }
  } else if ($group_subtype == '3') {

    $page = "mng_crdtr_transport.php";
    $tport_status = '0';
    if (($gsttreat == 'Registered Business - Regular' || $gsttreat == 'Registered Business - Composition') && $taxprefer == 'Taxable') {
      $fetchchk = mysqli_query($con, "SELECT `gstin`,`gsttreat`,`tport_status` FROM `prj_transport` WHERE `gstin`='$gstin' ");
      $numchk = mysqli_num_rows($fetchchk);
    }
    if ($numchk > '0') {
      $msg = "Transporter Details Already Added";
    } else {
      $query = "INSERT INTO `prj_transport`(`group_type`, `group_subtype`, `cstmrtype`, `transport_name`, `transport_person`, `transport_contact`, `transport_altno`, `transport_mail`, `dsgntn`, `dprtmnt`, `website`, `gsttreat`, `gstin`, `gstin_attach`, `pan_or_tan_prefer`, `pan`, `tsnprt_tan`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `transport_address`, `bilcity`, `bilstate`, `bilphone`, `bilfax`, `bilzip`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`, `created_by`, `tport_status`, `stage_no`, `unique_id`, `created_on`, `status`) VALUES ('$group_type', '$group_subtype', '$cstmrtype', '$companynm', '$prmcontact', '$workph', '$mobileno', '$cusmail', '$dsgntn', '$dprtmnt', '$website', '$gsttreat', '$gstin', '$gstin_attach', '$pan_or_tan_prefer', '$pan', '$tan', '$pan_attach', '$supplyplace', '$taxprefer', '$exmrsn', '$bilattn', '$bilcntry', '$biladd', '$bilcity', '$bilstate', '$bilphone', '$bilfax', '$bilzip', '$shpattn', '$shpcntry', '$shpadd', '$shpcity', '$shpstate', '$shpzip', '$shpphone', '$shpfax', '$created_by', '$tport_status', '$stage_no', '$unique_id', '$created_on', '1')";
      $sql = mysqli_query($con, $query);
      $last_id = mysqli_insert_id($con);
      if ($sql) {
        $oth = count($_POST['other_name']);
        for ($i = 0; $i < $oth; $i++) {
          if ($_POST['other_name'][0] != '') {
            $other_name = $_POST['other_name'][$i];
            if ($_FILES['other_attach']['name'][$i] != '') {
              $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);
              $other_attach = time() . rand(1000, 9999) . '.' . $exn;
              $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], '../customer_attach/other_attach/' . $other_attach);
            } else {
              $other_attach = '';
            }
            $othins = mysqli_query($con, "INSERT INTO `prj_transport_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
          }
        }

        $hold_days = '0';
        $created_by = $sessionid;
        $message = "New Transport is Created and pending for Approval in your side. ";
        $remark = "Request Raised";
        $stage_no = '0';
        $hold_end_date = '0000-00-00';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $table_name = "prj_transport";
        $type = "Transport";
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $history_query = "INSERT INTO `prj_creditor_history_details`(`parent_id`, `message`, `hold_days`, `created_at`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `act_status`, `type`, `table_name`, `ip_address`) VALUES ('$last_id', '$message', '$hold_days', '$created_at', '$hold_end_date', '$created_by', '$remark', '$stage_no', '$act_status', '$type', '$table_name', '$ip_address')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_query) {
          $url = "master/creditor/mng_crdtr_transport.php";
          $menuid = getMenuById($con, $url);
          $stage_no = '0';
          $status = '0';
          $project_id = '';
          $subproj_id = '';
          $reqamount = '';
          $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$sessionid'");
          $fetch = mysqli_fetch_object($qry);
          $created_by = $fetch->fullname;
          $empid = $_SESSION['ERP_SESS_ID'];
          $deptid = getdeptid($con, $empid);
          $req_no = '';
          $request_amount = '';
          $approval_date = date("Y-m-d H:i:s");
          $reciever = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
          $notificationmsg = "New Transporter is Created by " . $created_by . " and pending for Approval in your side. "; //notification msg
          saveNotice($con, $last_id, "Transport", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
          //=========Work Flow Notification============
          echo "<script>alert('Transport Details Added Successfully.')</script>";
          echo "<script>";
          echo "document.location='mng_crdtr_transport.php'";
          echo "</script>";
        }
      }
    }
  } else {
    $page = "mng_crdtr_other.php";
    $cred_status = '0';
    if (($gsttreat == 'Registered Business - Regular' || $gsttreat == 'Registered Business - Composition') && $taxprefer == 'Taxable') {
      $fetchchk = mysqli_query($con, "SELECT `gstin`,`gsttreat`,`cred_status` FROM `prj_creditor` WHERE `gstin`='$gstin' AND group_subtype = " . $group_subtype . " ");
      $numchk = mysqli_num_rows($fetchchk);
    }
    if ($numchk > 0) {
      $msg = "Creditor Details Already Added";
    } else {
      $query = "INSERT INTO `prj_creditor`( `group_type`, `group_subtype`, `cstmrtype`, `prmcontact`, `companynm`, `cusmail`, `workph`, `mobileno`, `dsgntn`, `dprtmnt`, `website`, `gsttreat`, `gstin`, `pan_or_tan_prefer`, `pan`, `tan`, `gstin_attach`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `biladd`, `bilcity`, `bilstate`, `bilzip`, `bilphone`, `bilfax`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`, `created_by`, `created_on`, `cred_status`, `stage_no` , `unique_id`, `status`) VALUES ('$group_type', '$group_subtype', '$cstmrtype', '$prmcontact', '$companynm', '$cusmail', '$workph', '$mobileno', '$dsgntn', '$dprtmnt', '$website', '$gsttreat', '$gstin', '$pan_or_tan_prefer', '$pan', '$tan', '$gstin_attach', '$pan_attach', '$supplyplace', '$taxprefer', '$exmrsn', '$bilattn', '$bilcntry', '$biladd', '$bilcity', '$bilstate', '$bilzip', '$bilphone', '$bilfax', '$shpattn', '$shpcntry', '$shpadd', '$shpcity', '$shpstate', '$shpzip', '$shpphone', '$shpfax', '$created_by', '$created_on', '$cred_status', '$stage_no', '$unique_id', '1')";

      $sql = mysqli_query($con, $query);
      $last_id = mysqli_insert_id($con);
      if ($sql) {
        $oth = count($_POST['other_name']);
        for ($i = 0; $i < $oth; $i++) {
          if ($_POST['other_name'][0] != '') {
            $other_name = $_POST['other_name'][$i];

            if ($_FILES['other_attach']['name'][$i] != '') {

              $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

              $other_attach = time() . rand(1000, 9999) . '.' . $exn;

              $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], '../customer_attach/other_attach/' . $other_attach);
            } else {
              $other_attach = '';
            }
            $othins = mysqli_query($con, "INSERT INTO `prj_creditor_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
          }
        }

        $hold_days = '0';
        $created_by = $sessionid;
        $message = "Other section is Created and pending for Approval in your side. ";
        $remark = "Request Raised";
        $stage_no = '0';
        $hold_end_date = '0000-00-00';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $table_name = "prj_creditor";
        $type = "Other";
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $history_query = "INSERT INTO `prj_creditor_history_details`(`parent_id`, `message`, `hold_days`, `created_at`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `act_status`, `type`, `table_name`, `ip_address`) VALUES ('$last_id', '$message', '$hold_days', '$created_at', '$hold_end_date', '$created_by', '$remark', '$stage_no', '$act_status', '$type', '$table_name', '$ip_address')";
        $history_sql = mysqli_query($con, $history_query);

        if ($history_query) {
          $url = "master/creditor/mng_crdtr_other.php";
          $menuid = getMenuById($con, $url);
          $stage_no = '0';
          $status = '0';
          $project_id = '';
          $subproj_id = '';
          $reqamount = '';
          $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$sessionid'");
          $fetch = mysqli_fetch_object($qry);
          $created_by = $fetch->fullname;
          $empid = $_SESSION['ERP_SESS_ID'];
          $deptid = getdeptid($con, $empid);
          $req_no = '';
          $request_amount = '';
          $approval_date = date("Y-m-d H:i:s");
          $reciever = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
          $notificationmsg = "Other Creditor is Created by " . $created_by . " and pending for Approval in your side. "; //notification msg
          saveNotice($con, $last_id, "Other", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
          //=========Work Flow Notification============
          echo "<script>alert('Other Creditor Details Added Successfully.')</script>";
          echo "<script>";
          echo "document.location='mng_crdtr_other.php'";
          echo "</script>";
        }
      }
    }
  }
}

?>
<link href="<?php echo SITE_URL; ?>/basic/master/creditor/css/mng_creditor.css" rel="stylesheet">
<title><?php if (isset($_GET['id'])) {
          echo "Update Creditor Details";
        } else {
          echo "Add Creditor Details";
        } ?> : Suryam Group</title>
<?php
if (isset($_GET['id'])) {

  $id = $_GET['id'];

  $subtype = $_GET['subtype'];


  if ($subtype == '1') {

    $sql_fetch = mysqli_query($con, "SELECT x.`id`, x.`contact_person`, x.`supplier_name`, x.`supplier_contact`, x.`gsttreat`, x.`created_by`, x.`created_on`, x.`sup_status`, x.`stage_no`, x.`status`,x.`group_subtype`, x.`supplyplace`, x.`bilstate`, x.`shpstate`, x.`cstmrtype`, x.`supplier_mail`, x.`dsgntn`, x.`dprtmnt`, x.`website`, x.`taxprefer`, x.`sup_tin_no`, x.`supplier_pan`, x.supplier_tan, x.`bilattn`, x.`bilcntry`, x.`supplier_address`, x.`bilcity`, x.`suplr_pincode`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpzip`, x.`shpphone`, x.`shpfax`, x.`gstin_attach`, x.`pan_attach`, x.`unique_id`,y.`typenm`,z.`subtypenm`,a.`sname` FROM `prj_supplier` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=" . $id);

    $fetch = mysqli_fetch_object($sql_fetch);
  } else if ($subtype == '2') {

    $sql_fetch = mysqli_query($con, "SELECT x.`id`, x.`contact_name`, x.`vendor_name`, x.`vendor_contact`, x.`created_by`, x.`group_subtype`, x.`status`, x.`gsttreat`, x.`created_on`, x.`stage_no`, x.`vendor_status`, x.`supplyplace`, x.`bilstate`, x.`shpstate`, x.`cstmrtype`, x.`vendor_mail`, x.`desgn`, x.`dprtmnt`, x.`website`, x.`taxprefer`, x.`tin_no`, x.`vendor_pan`, x.vendor_tan, x.`bilattn`, x.`bilcntry`, x.`vendor_address`, x.`bilcity`, x.`pin`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpzip`, x.`shpphone`, x.`shpfax`, x.`gstin_attach`, x.`pan_attach`, x.`unique_id`,y.`typenm`,z.`subtypenm`,a.`sname` FROM `prj_vendor` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=" . $id);

    $fetch = mysqli_fetch_object($sql_fetch);
  } else if ($subtype == '3') {

    $sql_fetch = mysqli_query($con, "SELECT x.`id`, x.`transport_person`, x.`transport_name`, x.`transport_contact`, x.`gsttreat`, x.`created_by`, x.`created_on`, x.`tport_status`, x.`stage_no`, x.`status` , x.`supplyplace`, x.`bilstate`, x.`shpstate`, x.`cstmrtype`, x.`transport_mail`, x.`dsgntn`, x.`dprtmnt`, x.`website`, x.`taxprefer`, x.`gstin`, x.`pan`, x.tsnprt_tan, x.`bilattn`, x.`bilcntry`, x.`transport_address`, x.`bilcity`, x.`bilzip`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpzip`, x.`shpphone`, x.`shpfax`, x.`gstin_attach`, x.`pan_attach`, x.`unique_id`,y.`typenm`,z.`subtypenm`,a.`sname` FROM `prj_transport` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=" . $id);

    $fetch = mysqli_fetch_object($sql_fetch);
  } else {

    $sql_fetch = mysqli_query($con, "SELECT x.`id`, x.`prmcontact`, x.`companynm`, x.`workph`, x.`gsttreat`, x.`created_by`, x.`created_on`, x.`cred_status`, x.`stage_no`, x.`status`, x.`supplyplace`, x.`bilstate`, x.`shpstate`, x.`cstmrtype`, x.`cusmail`, x.`dsgntn`, x.`dprtmnt`, x.`website`, x.`taxprefer`, x.`gstin`, x.`pan`, x.tan, x.`bilattn`, x.`bilcntry`, x.`biladd`, x.`bilcity`, x.`bilzip`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpzip`, x.`shpphone`, x.`shpfax`, x.`gstin_attach`, x.`pan_attach`, x.`unique_id`, y.`typenm`, z.`subtypenm`, a.`sname` FROM `prj_creditor` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=" . $id);

    $fetch = mysqli_fetch_object($sql_fetch);
  }
}

?>

<div id="page-wrapper">
  <section class="top-sec">
    <div class="row mt-2">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel tabbed-panel panel-info">
          <div class="clearfix panel-heading px-2">
            <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11">
              <h4 class="text-center fw-bolder"><?php if (isset($_GET['id'])) {
                                                  echo "Update Creditor Details";
                                                } else {
                                                  echo "Add Creditor Details";
                                                } ?></h4>
            </div>
            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 panel-title pull-right mt-1">
              <div class="list_icon text-right mt-1">
                <a onClick='<?php if (isset($_GET['id'])) {
                              if ($subtype == 1) {
                                echo 'javascript:location.href="mngcreditor.php"';
                              } else if ($subtype == 2) {
                                echo 'javascript:location.href="mng_crdtr_vendor.php"';
                              } else if ($subtype == 3) {
                                echo 'javascript:location.href="mng_crdtr_transport.php"';
                              } else {
                                echo 'javascript:location.href="mng_crdtr_other.php"';
                              }
                            } ?>' href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
              </div>
            </div>
          </div>

          <?php if (isset($msg)) {
            echo "<i style=color:#33D15B;>" . $msg . "</i>";
          } ?>
          <div class="panel-body p-0">
            <div class="row">
              <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                  <div class="form-row">
                    <div class="col-lg-12">
                      <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                          <label for="cstmrtype">Type </label><br>
                          <select class="form-control " name="group_type" readonly>
                            <?php
                            $plcqr = mysqli_query($con, "SELECT `id`,`typenm`,`status` FROM `fin_grouping_type` WHERE `status`='1' and id='3'");
                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                              $select = '';
                              if ($fetch->group_type == $fthplc->id) {
                                $select = 'selected';
                              }
                              echo "<option value='" . $fthplc->id . "'" . $select . ">" . $fthplc->typenm . "</option>";
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                          <label for="cstmrtype"> SubType</label><br>
                          <select class="form-control select2" name="group_subtype" id="group_subtype">

                            <option value="">--- Select ---</option>
                            <?php
                            $plcqr = mysqli_query($con, "SELECT `id`,`undergrp`,`grptypnm`,`status`,`subtypenm` FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='3' and  `status`='1'");
                            while ($fthplc = mysqli_fetch_object($plcqr)) {
                              $select = '';
                              if (isset($_GET['id'])) {
                                if ($fetch->group_subtype == $fthplc->id) {
                                  $select = 'selected';
                                }
                              }
                              echo "<option value='" . $fthplc->id . "'" . $select . ">" . $fthplc->subtypenm . "</option>";
                            }
                            ?>
                          </select>
                          <div class="col-md-12" id="errorgroup_subtype" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="group_subtypemsg"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                          <label for="cstmrtype">Customer Type</label><br>
                          <input type="radio" name="cstmrtype" id="cstmrtype" value="Business" <?php
                                                                                                if (isset($_GET['id'])) {
                                                                                                  if ($fetch->cstmrtype == "Business") {
                                                                                                    echo "checked";
                                                                                                  }
                                                                                                } else {
                                                                                                  echo "checked";
                                                                                                }
                                                                                                ?>> Business &nbsp; &nbsp;
                          <input type="radio" name="cstmrtype" id="cstmrtype" value="Individual" <?php
                                                                                                  if (isset($_GET['id'])) {
                                                                                                    if ($fetch->cstmrtype == "Individual") {
                                                                                                      echo "checked";
                                                                                                    }
                                                                                                  }
                                                                                                  ?>> Individual
                        </div>
                      </div>
                      <?php
                      if (isset($_GET['id'])) { ?>
                        <script>
                          $("#group_subtype").css("pointer-events", "none");
                        </script>

                      <?php } ?>
                      <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                        <div class="form-group">
                          <label for="prmcontact">Primary Contact</label><br>
                          <input type="text" class="form-control" name="prmcontact" id="prmcontact" placeholder="Name of The Customer" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                if ($subtype == '1') {
                                                                                                                                                  echo $fetch->contact_person;
                                                                                                                                                } else if ($subtype == '2') {
                                                                                                                                                  echo $fetch->contact_name;
                                                                                                                                                } else if ($subtype == '3') {
                                                                                                                                                  echo $fetch->transport_person;
                                                                                                                                                } else {
                                                                                                                                                  echo $fetch->prmcontact;
                                                                                                                                                }
                                                                                                                                              } ?>" autocomplete="off">

                          <div id="errorprmcontact" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="prmcontactmsg"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                        <div class="form-group">
                          <label for="companynm">Company Name</label><br>
                          <input type="text" class="form-control" name="companynm" id="companynm" value="<?php if (isset($_GET['id'])) {
                                                                                                            if ($subtype == '1') {
                                                                                                              echo $fetch->supplier_name;
                                                                                                            } else if ($subtype == '2') {
                                                                                                              echo $fetch->vendor_name;
                                                                                                            } else if ($subtype == '3') {
                                                                                                              echo $fetch->transport_name;
                                                                                                            } else {
                                                                                                              echo $fetch->companynm;
                                                                                                            }
                                                                                                          } ?>" placeholder="Name of The Company" autocomplete="off">
                          <div class="col-md-12" id="errorcompanynm" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="companynmmsg"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                        <div class="form-group">
                          <label for="cusmail">Customer Email</label><br>
                          <input type="email" class="form-control" name="cusmail" id="cusmail" value="<?php if (isset($_GET['id'])) {
                                                                                                        if ($subtype == '1') {
                                                                                                          echo $fetch->supplier_mail;
                                                                                                        } else if ($subtype == '2') {
                                                                                                          echo $fetch->vendor_mail;
                                                                                                        } else if ($subtype == '3') {
                                                                                                          echo $fetch->transport_mail;
                                                                                                        } else {
                                                                                                          echo $fetch->cusmail;
                                                                                                        }
                                                                                                      } ?>" placeholder="Mail ID of The Customer" autocomplete="off">
                          <div class="col-md-12" id="errorcusmail" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="cusmailmsg"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                        <div class="form-group">
                          <label for="cusphone">Customer Phone</label><br>
                          <input type="text" class="form-control" name="workph" id="workph" value="<?php if (isset($_GET['id'])) {
                                                                                                      if ($subtype == '1') {
                                                                                                        echo $fetch->supplier_contact;
                                                                                                      } else if ($subtype == '2') {
                                                                                                        echo $fetch->vendor_contact;
                                                                                                      } else if ($subtype == '3') {
                                                                                                        echo $fetch->transport_contact;
                                                                                                      } else {
                                                                                                        echo $fetch->workph;
                                                                                                      }
                                                                                                    } ?>" placeholder="Work Phone" autocomplete="off">
                          <div class="col-md-12" id="errorworkph" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="workphmmsg"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                        <div class="form-group">
                          <label for="cusphone">Additional Phone</label><br>
                          <input type="text" class="form-control" name="mobileno" id="mobileno" value="<?php if (isset($_GET['id'])) {
                                                                                                          if ($subtype == '1') {
                                                                                                            echo $fetch->supplier_altno;
                                                                                                          } else if ($subtype == '2') {
                                                                                                            echo $fetch->vendor_altno;
                                                                                                          } else if ($subtype == '3') {
                                                                                                            echo $fetch->transport_altno;
                                                                                                          } else {
                                                                                                            echo $fetch->mobileno;
                                                                                                          }
                                                                                                        } ?>" placeholder="Mobile" autocomplete="off">
                          <div class="col-md-12" id="errorworkph" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="workphmmsg"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                        <div class="form-group">
                          <label for="dsgntn">Designation</label><br>
                          <input type="text" class="form-control" name="dsgntn" id="dsgntn" value="<?php if (isset($_GET['id'])) {
                                                                                                      if ($subtype == '1') {
                                                                                                        echo $fetch->dsgntn;
                                                                                                      } else if ($subtype == '2') {
                                                                                                        echo $fetch->desgn;
                                                                                                      } else if ($subtype == '3') {
                                                                                                        echo $fetch->dsgntn;
                                                                                                      } else {
                                                                                                        echo $fetch->dsgntn;
                                                                                                      }
                                                                                                    } ?>" placeholder="Mention Designation" autocomplete="off">
                          <div class="col-md-12" id="errordsgntn" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="dsgntnmsg"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                        <div class="form-group">
                          <label for="dprtmnt">Department</label><br>
                          <input type="text" class="form-control" name="dprtmnt" id="dprtmnt" value="<?php if (isset($_GET['id'])) {
                                                                                                        if ($subtype == '1') {
                                                                                                          echo $fetch->dprtmnt;
                                                                                                        } else if ($subtype == '2') {
                                                                                                          echo $fetch->dprtmnt;
                                                                                                        } else if ($subtype == '3') {
                                                                                                          echo $fetch->dprtmnt;
                                                                                                        } else {
                                                                                                          echo $fetch->dprtmnt;
                                                                                                        }
                                                                                                      } ?>" placeholder="Department Name" autocomplete="off">
                          <div class="col-md-12" id="errordprtmnt" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="dprtmntmsg"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                        <div class="form-group">
                          <label for="website">Website</label><br>
                          <input type="text" class="form-control" name="website" id="website" value="<?php if (isset($_GET['id'])) {
                                                                                                        if ($subtype == '1') {
                                                                                                          echo $fetch->website;
                                                                                                        } else if ($subtype == '2') {
                                                                                                          echo $fetch->website;
                                                                                                        } else if ($subtype == '3') {
                                                                                                          echo $fetch->website;
                                                                                                        } else {
                                                                                                          echo $fetch->website;
                                                                                                        }
                                                                                                      } ?>" placeholder="www.websitename.com" autocomplete="off">
                          <div class="col-md-12" id="errorwebsite" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="websitemsg"></strong>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ml-1">
                      <!-- Nav tabs -->
                      <ul class="nav nav-tabs">
                        <li class="active"><a href="#othrdtls" data-toggle="tab">Other Details</a></li>
                        <li><a href="#address" data-toggle="tab" id="addrs">Address</a></li>
                      </ul>

                      <!-- Tab panes -->
                      <div class="tab-content">
                        <div class="tab-pane fade in active" id="othrdtls">
                          <div class="othrcontent" style="margin-top: 10px;">
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                              <div class="form-group">
                                <label for="gsttreat">GST Treatment</label><br>
                                <select class="form-control select2" name="gsttreat" id="gsttreat">
                                  <?php
                                  if (isset($_GET['id'])) {
                                    echo "<option value='" . $fetch->gsttreat . "'>" . $fetch->gsttreat . "</option>";
                                  }
                                  ?>
                                  <option value="">--- Select ---</option>
                                  <option value="Registered Business - Regular">Registered Business - Regular</option>
                                  <option value="Registered Business - Composition">Registered Business - Composition</option>
                                  <option value="Unregistered Business">Unregistered Business</option>
                                  <option value="Consumer">Consumer</option>
                                  <option value="Overseas">Overseas</option>
                                  <option value="Special Economic Zone">Special Economic Zone</option>
                                  <option value="Deemed Export">Deemed Export</option>
                                </select>
                                <div class="col-md-12" id="errorgsttreat" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 10px;" id="gsttreatmsg"></strong>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                              <div class="form-group">
                                <label for="supplyplace">Place Of Supply</label><br>
                                <select class="form-control select2" name="supplyplace" id="supplyplace">
                                  <?php
                                  if (isset($_GET['id'])) {
                                    $stid = $fetch->supplyplace;
                                    $splyqr = mysqli_query($con, "SELECT `id`,`sname` FROM `prj_state` WHERE `id`='$stid'");
                                    $fthst = mysqli_fetch_object($splyqr);
                                    echo "<option value='" . $fthst->id . "'>" . $fthst->sname . "</option>";
                                  }
                                  ?>
                                  <option value="">--- Select ---</option>
                                  <?php
                                  $plcqr = mysqli_query($con, "SELECT `id`,`status`,`sname` FROM `prj_state` WHERE `status`='1'");
                                  while ($fthplc = mysqli_fetch_object($plcqr)) {
                                    echo "<option value='" . $fthplc->id . "'>" . $fthplc->sname . "</option>";
                                  }
                                  ?>
                                </select>
                                <div class="col-md-12" id="errorsupplyplace" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 10px;" id="supplyplacemsg"></strong>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                              <div class="form-group">
                                <label for="taxprefer">Tax Preference</label><br>
                                <input type="hidden" id="getradioval" value="1">
                                <input type="radio" name="taxprefer" id="taxprefer" value="Taxable" <?php
                                                                                                    if (isset($_GET['id'])) {
                                                                                                      if ($fetch->taxprefer == "Taxable") {
                                                                                                        echo "checked";
                                                                                                      }
                                                                                                    } else {
                                                                                                      echo "checked";
                                                                                                    }
                                                                                                    ?>> Taxable &nbsp; &nbsp;
                                <input type="radio" name="taxprefer" id="taxprefer" value="Tax Exempt" <?php
                                                                                                        if (isset($_GET['id'])) {
                                                                                                          if ($fetch->taxprefer == "Tax Exempt") {
                                                                                                            echo "checked";
                                                                                                          }
                                                                                                        }
                                                                                                        ?>> Tax Exempt
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12"  style="<?php
                                                                                if (isset($_GET['id'])) {
                                                                                  if ($fetch->taxprefer == "Taxable") {
                                                                                    echo "display: block;";
                                                                                  }
                                                                                } else {
                                                                                  echo "display: block;";
                                                                                }
                                                                                ?>">
                              <div class="form-group" id="showReason">
                                <label for="exmrsn">Exemption Reason</label><br>
                                <input type="text" class="form-control" name="exmrsn" id="exmrsn" value="<?php if (isset($_GET['id'])) {
                                                                                                            echo $fetch->exmrsn;
                                                                                                          } ?>" placeholder="Reason for Excluding This Contact From GST" autocomplete="off">
                                <div class="col-md-12" id="errorexmrsn" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 10px;" id="exmrsnmsg"></strong>
                                </div>
                              </div>

                              <div class="form-group" id="showtaxemptn">
                                <label for="gstin">GSTIN / UIN</label><br>
                                <input type="text" class="form-control" name="gstin" id="gstin" value="<?php if (isset($_GET['id'])) {
                                                                                                          if ($subtype == '1') {
                                                                                                            echo $fetch->sup_tin_no;
                                                                                                          } else if ($subtype == '2') {
                                                                                                            echo $fetch->tin_no;
                                                                                                          } else if ($subtype == '3') {
                                                                                                            echo $fetch->gstin;
                                                                                                          } else {
                                                                                                            echo $fetch->gstin;
                                                                                                          }
                                                                                                        } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off" <?php if (isset($_GET['id'])) {
                                                                                                                                                                    echo 'readonly';
                                                                                                                                                                  } ?>>
                                <input type="hidden" name="gstinval" id="gstinval" value="">
                                <div class="col-md-12" id="errorgstinval" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 10px;" id="gstinvalmsg"></strong>
                                </div>
                              </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                              <label for="gstin_attach">GSTIN Attachment</label><br>
                              <input type="file" class="form-control" name="gstin_attach" id="gstin_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off">
                              <?php if (isset($_GET['id'])) { ?>
                                <br>
                                <span><a href="customer_attach/gst_attach/<?php echo $fetch->gstin_attach;  ?>" target="_blank"><?php echo $fetch->gstin_attach;  ?></a></span>

                                <input type="hidden" name="gstin_attach_u" value="<?php if ($fetch->gstin_attach != '') {
                                                                                    echo $fetch->gstin_attach;
                                                                                  } else {
                                                                                    echo ' ';
                                                                                  } ?>" class="form-control">
                              <?php } ?>
                              <div class="col-md-12" id="errorgstinattach" style="display:none;" align="center">
                                <strong style="color:red;font-size: 10px;" id="gstinmsg"></strong>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                              <label for="pan_or_tan_prefer">PAN/TAN Preference</label><br>
                              <input type="hidden" id="getradiopantanval" value="0">
                              <input type="radio" name="pan_or_tan_prefer" id="pan_or_tan_prefer" value="Pan" <?php if (isset($_GET['id'])) {
                                                                                                                if ($fetch->pan_or_tan_prefer == "Pan") {
                                                                                                                  echo "checked";
                                                                                                                }
                                                                                                              } else {
                                                                                                                echo "checked";
                                                                                                              } ?>> Pan &nbsp; &nbsp;
                              <input type="radio" name="pan_or_tan_prefer" id="pan_or_tan_prefer" value="Tan" <?php if (isset($_GET['id'])) {
                                                                                                                if ($fetch->pan_or_tan_prefer == "Tan") {
                                                                                                                  echo "checked";
                                                                                                                }
                                                                                                              } ?>> Tan
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" id="showpan" style="display: none;">
                            <div class="form-group">
                              <label for="pan">PAN</label><br>
                              <input type="text" class="form-control" name="pan" id="pan" value="<?php if (isset($_GET['id'])) {
                                                                                                    if ($subtype == '1') {
                                                                                                      echo $fetch->supplier_pan;
                                                                                                    } else if ($subtype == '2') {
                                                                                                      echo $fetch->vendor_pan;
                                                                                                    } else if ($subtype == '3') {
                                                                                                      echo $fetch->pan;
                                                                                                    } else {
                                                                                                      echo $fetch->pan;
                                                                                                    }
                                                                                                  } ?>" placeholder="Provide PAN" autocomplete="off">
                              <div class="col-md-12" id="errorpan" style="display:none;" align="center">
                                <strong style="color:red;font-size: 10px;" id="panmsg"></strong>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" id="showtan" style="display: none;">
                            <div class="form-group">
                              <label for="TAN">TAN</label><br>
                              <input type="text" class="form-control" name="tan" id="tan" value="<?php if (isset($_GET['id'])) {
                                                                                                    if ($subtype == '1') {
                                                                                                      echo $fetch->supplier_tan;
                                                                                                    } else if ($subtype == '2') {
                                                                                                      echo $fetch->vendor_tan;
                                                                                                    } else if ($subtype == '3') {
                                                                                                      echo $fetch->tsnprt_tan;
                                                                                                    } else {
                                                                                                      echo $fetch->tan;
                                                                                                    }
                                                                                                  } ?>" placeholder="Provide TAN" autocomplete="off" <?php if (isset($_GET['id'])) {
                                                                                                                                                        echo 'readonly';
                                                                                                                                                      } ?>>
                              <input type="hidden" name="tanval" id="tanval" value="">
                              <div class="col-md-12" id="errortan" style="display:none;" align="center">
                                <strong style="color:red;font-size: 10px;" id="tanmsg"></strong>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                              <label for="pan_attach">Pan/Tan Attachment</label><br>
                              <input type="file" class="form-control" name="pan_attach" id="pan_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off">
                              <?php if (isset($_GET['id'])) { ?>
                                <br>
                                <span><a href="customer_attach/pan_attach/<?php echo $fetch->pan_attach;  ?>" target="_blank"><?php echo $fetch->pan_attach;  ?></a></span>
                                <input type="hidden" name="pan_attach_u" value="<?php if ($fetch->pan_attach != '') {
                                                                                  echo $fetch->pan_attach;
                                                                                } else {
                                                                                  echo ' ';
                                                                                } ?>" class="form-control">
                              <?php } ?>
                              <div class="col-md-12" id="errorpan_attach" style="display:none;" align="center">
                                <strong style="color:red;font-size: 10px;" id="pan_tan_attachmsg"></strong>
                              </div>
                            </div>
                          </div>
                          <div class="input_fields_wrap">
                            <?php if (isset($_GET['id'])) { ?>
                              <input type="hidden" name="unique_id" value="<?php echo $fetch->unique_id; ?>">
                            <?php  } ?>
                            <?php if (!isset($_GET['id'])) { ?>
                              <div class="clearfix"></div>
                              <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                  <label for="other_name">Other</label><br>
                                  <input type="text" class="form-control" name="other_name[]" id="other_name" placeholder="Enter Attachment Name" autocomplete="off">
                                  <div class="col-md-12" id="errorother_name" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 10px;" id="other_namemsg"></strong>
                                  </div>
                                </div>
                              </div>

                              <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                  <label for="other_attach">Other Attachment</label><br>
                                  <input type="file" class="form-control" name="other_attach[]" id="other_attach" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                  <?php if (isset($_GET['id'])) { ?>
                                    <br>
                                    <span><a href="customer_attach/other_attach/<?php echo $fetch->doc_attach;  ?>" target="_blank"><?php echo $fetch->doc_attach;  ?></a></span>
                                    <input type="hidden" name="other_attach" value="<?php if ($fetch->doc_attach != '') {
                                                                                      echo $fetch->doc_attach;
                                                                                    } else {
                                                                                      echo ' ';
                                                                                    } ?>" class="form-control">
                                  <?php } ?>
                                  <div class="col-md-12" id="errorother_attach" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 10px;" id="other_attachmsg"></strong>
                                  </div>
                                </div>
                              </div>
                            <?php } ?>
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                              <div class="form-group">
                                <label for="other">&nbsp;</label>
                                <button type="button" class="btn btn-primary btn-xs add_field_button" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                              </div>
                            </div>
                          </div>
                          <?php if (isset($_GET['id'])) {
                            if ($subtype == '1') {
                              $attachother = mysqli_query($con, "SELECT * FROM `prj_supplier_otherdocs` WHERE `status`='1' and unique_id='" . $fetch->unique_id . "'");
                              $coun = mysqli_num_rows($attachother);
                            } else if ($subtype == '2') {
                              $attachother = mysqli_query($con, "SELECT * FROM `prj_vendor_otherdocs` WHERE `status`='1' and unique_id='" . $fetch->unique_id . "'");
                              $coun = mysqli_num_rows($attachother);
                            } else if ($subtype == '3') {
                              $attachother = mysqli_query($con, "SELECT * FROM `prj_transport_otherdocs` WHERE `status`='1' and unique_id='" . $fetch->unique_id . "'");
                              $coun = mysqli_num_rows($attachother);
                            } else {
                              $attachother = mysqli_query($con, "SELECT * FROM `prj_creditor_otherdocs` WHERE `status`='1' and unique_id='" . $fetch->unique_id . "'");
                              $coun = mysqli_num_rows($attachother);
                            }
                            if ($coun > 0) {
                              $k = 1;
                              while ($fthother = mysqli_fetch_object($attachother)) { ?>
                                <div class="col-lg-12" id="append">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                      <input type="text" class="form-control" name="other_name[]" id="other_name" value="" placeholder="Enter Name" autocomplete="off">
                                    </div>
                                  </div>
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                      <input type="file" class="form-control" name="other_attach[]" value="" id="other_attach" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                      <?php if ($fthother->doc_attach != '') { ?>

                                        <input type="hidden" name="other_attach[]" value="" class="form-control">
                                      <?php } ?>
                                      <span><a href="customer_attach/other_attach/<?php echo  $fthother->doc_attach;  ?>" target="_blank"><?php echo  $fthother->doc_attach;  ?></a></span>
                                    </div>
                                  </div>

                                  <?php if ($k > 1) { ?>
                                    <button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                                  <?php } ?>
                                </div>
                              <?php $k++;
                              }
                            } else { ?>
                              <div class="col-lg-12" id="append3">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                  <div class="form-group"> <input type="text" class="form-control" name="other_name[]" id="other_name" placeholder="Enter Name" autocomplete="off"> </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                  <div class="form-group"> <input type="file" class="form-control" name="other_attach[]" id="other_attach" placeholder="Mention GSTIN/UIN" autocomplete="off"></div>
                                </div>
                              </div>
                          <?php }
                          } ?>
                        </div>
                        <div class="tab-pane fade" id="address">
                          <div class="adrs" style="margin-top: 10px;">
                            <div class="row">
                              <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <h5><strong style="text-decoration: underline;">BILLING ADDRESS</strong></h5>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="bilattn">Attention</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input class="form-control" type="text" name="bilattn" id="bilattn" value="<?php if (isset($_GET['id'])) {
                                                                                                                  echo $fetch->bilattn;
                                                                                                                } ?>" placeholder="Billing Attention" autocomplete="off">
                                    <div class="col-md-12" id="errorbilattn" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="bilattnmsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="bilcntry">Country</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <select class="form-control" name="bilcntry" id="bilcntry">
                                      <?php
                                      if (isset($_GET['id'])) {
                                        echo "<option value='" . $fetch->bilcntry . "'>" . $fetch->bilcntry . "</option>";
                                      }
                                      ?>
                                      <option value="">Select</option>
                                      <option value="India">India</option>
                                      <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                      <option value="Sri Lanka">Sri Lanka</option>
                                      <option value="Bangladesh">Bangladesh</option>
                                      <option value="Thailand">Thailand</option>
                                      <option value="China">China</option>
                                      <option value="UK">UK</option>
                                    </select>
                                    <div class="col-md-12" id="errorbilcntry" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="bilcntrynmsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="biladd">Address</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <textarea class="form-control" name="biladd" id="biladd" rows="3" placeholder="Billing Address Details" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) {
                                                                                                                                                                                        if ($subtype == '1') {
                                                                                                                                                                                          echo $fetch->supplier_address;
                                                                                                                                                                                        } else if ($subtype == '2') {
                                                                                                                                                                                          echo $fetch->vendor_address;
                                                                                                                                                                                        } else if ($subtype == '3') {
                                                                                                                                                                                          echo $fetch->transport_address;
                                                                                                                                                                                        } else {
                                                                                                                                                                                          echo $fetch->biladd;
                                                                                                                                                                                        }
                                                                                                                                                                                      } ?></textarea>
                                    <div class="col-md-12" id="errorbiladd" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="biladdmsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="bilcity">City</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input class="form-control" type="text" name="bilcity" id="bilcity" value="<?php if (isset($_GET['id'])) {
                                                                                                                  echo $fetch->bilcity;
                                                                                                                } ?>" placeholder="Name of The City" autocomplete="off">
                                    <div class="col-md-12" id="errorbilcity" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="bilcitymsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="bilstate">State</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <select class="form-control" name="bilstate" id="bilstate">
                                      <?php
                                      if (isset($_GET['id'])) {
                                        $blstid = $fetch->bilstate;
                                        $sqr = mysqli_query($con, "SELECT `id`,`sname` FROM `prj_state` WHERE `id`='$blstid'");
                                        $fst = mysqli_fetch_object($sqr);
                                        echo "<option value='" . $fst->id . "'>" . $fst->sname . "</option>";
                                      } ?>
                                      <option value="">--Select--</option>
                                      <?php
                                      $sqr = mysqli_query($con, "SELECT `id`,`sname`,`status` FROM `prj_state` WHERE `status`='1'");
                                      while ($fthst = mysqli_fetch_object($sqr)) {
                                        echo "<option value='" . $fthst->id . "'>" . $fthst->sname . "</option>";
                                      }
                                      ?>
                                    </select>
                                    <div class="col-md-12" id="errorbilstate" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="bilstatemsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="bilzip">Zip Code</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="bilzip" id="bilzip" value="<?php if (isset($_GET['id'])) {
                                                                                                                if ($subtype == '1') {
                                                                                                                  echo $fetch->suplr_pincode;
                                                                                                                } else if ($subtype == '2') {
                                                                                                                  echo $fetch->pin;
                                                                                                                } else if ($subtype == '3') {
                                                                                                                  echo $fetch->bilzip;
                                                                                                                } else {
                                                                                                                  echo $fetch->bilzip;
                                                                                                                }
                                                                                                              } ?>" placeholder="Enter ZIP" autocomplete="off">
                                    <div class="col-md-12" id="errorbilzip" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="bilzipmsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="bilphone">Phone</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="bilphone" id="bilphone" value="<?php if (isset($_GET['id'])) {
                                                                                                                    echo $fetch->bilphone;
                                                                                                                  } ?>" placeholder="Provide Phone Number" autocomplete="off">
                                    <div class="col-md-12" id="errorbilphone" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="bilphonemsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="bilfax">Fax</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="bilfax" id="bilfax" value="<?php if (isset($_GET['id'])) {
                                                                                                                echo $fetch->bilfax;
                                                                                                              } ?>" placeholder="Fax Number If Any" autocomplete="off">
                                  </div>
                                </div>
                              </div>
                              <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <div class="row">
                                  <div class="col-lg-5">
                                    <h5><strong style="text-decoration: underline;">SHIPPING ADDRESS</strong></h5>
                                  </div>
                                  <div class="col-lg-7">
                                    <input type="button" class="btn btn-info" name="copybildtls" id="copybildtls" value="▼ Copy Billing Address" onClick="getShipDtls();">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="shpattn">Attention</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input class="form-control" type="text" name="shpattn" id="shpattn" value="<?php if (isset($_GET['id'])) {
                                                                                                                  echo $fetch->shpattn;
                                                                                                                } ?>" placeholder="Shipping Attention" autocomplete="off">
                                    <div class="col-md-12" id="errorshpattn" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="shpattnmsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="shpcntry">Country</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <select class="form-control" name="shpcntry" id="shpcntry">
                                      <?php
                                      if (isset($_GET['id'])) {
                                        echo "<option value='" . $fetch->shpcntry . "'>" . $fetch->shpcntry . "</option>";
                                      }
                                      ?>
                                      <option value="">--Select--</option>
                                      <option value="India">India</option>
                                      <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                      <option value="Sri Lanka">Sri Lanka</option>
                                      <option value="Bangladesh">Bangladesh</option>
                                      <option value="Thailand">Thailand</option>
                                      <option value="China">China</option>
                                      <option value="UK">UK</option>
                                    </select>
                                    <div class="col-md-12" id="errorshpcntry" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="shpcntrymsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="shpadd">Address</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <textarea class="form-control" name="shpadd" id="shpadd" rows="3" placeholder="Shipping Address Details" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) {
                                                                                                                                                                                        echo $fetch->shpadd;
                                                                                                                                                                                      } ?></textarea>
                                    <div class="col-md-12" id="errorshpadd" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="shpaddmsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="shpcity">City</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input class="form-control" type="text" name="shpcity" id="shpcity" value="<?php if (isset($_GET['id'])) {
                                                                                                                  echo $fetch->shpcity;
                                                                                                                } ?>" placeholder="Name of The City" autocomplete="off">
                                    <div class="col-md-12" id="errorshpcity" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="shpcitymsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="shpstate">State</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <select class="form-control" name="shpstate" id="shpstate">
                                      <?php
                                      if (isset($_GET['id'])) {
                                        $sid = $fetch->shpstate;
                                        $stateqr = mysqli_query($con, "SELECT `id`,`sname` FROM `prj_state` WHERE `id`='$sid'");
                                        $fhst = mysqli_fetch_object($stateqr);

                                        echo "<option value='" . $fhst->id . "'>" . $fhst->sname . "</option>";
                                      } ?>
                                      <option value="">Select</option>
                                      <?php
                                      $sqr = mysqli_query($con, "SELECT `id`,`sname`,`status` FROM `prj_state` WHERE `status`='1'");
                                      while ($fthst = mysqli_fetch_object($sqr)) {
                                        echo "<option value='" . $fthst->id . "'>" . $fthst->sname . "</option>";
                                      }
                                      ?>
                                    </select>
                                    <div class="col-md-12" id="errorshpstate" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="shpstatemsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="shpzip">Zip Code</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="shpzip" id="shpzip" value="<?php if (isset($_GET['id'])) {
                                                                                                                echo $fetch->shpzip;
                                                                                                              } ?>" placeholder="Enter ZIP" autocomplete="off">
                                    <div class="col-md-12" id="errorshpzip" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="shpzipmsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="shpphone">Phone</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="shpphone" id="shpphone" value="<?php if (isset($_GET['id'])) {
                                                                                                                    echo $fetch->shpphone;
                                                                                                                  } ?>" placeholder="Provide Phone Number" autocomplete="off">
                                    <div class="col-md-12" id="errorshpphone" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="shpphonemsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <label for="shpfax">Fax</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="shpfax" id="shpfax" value="<?php if (isset($_GET['id'])) {
                                                                                                                echo $fetch->shpfax;
                                                                                                              } ?>" placeholder="Fax Number If Any" autocomplete="off">
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- /.col-lg-6 -->
                    <div class="col-lg-12">
                      <div class="form-group">
                        <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                      echo "upcstmrsbmt";
                                                    } else {
                                                      echo "cstmrsbmt";
                                                    } ?>" id="cstmrsbmt" value="<?php if (isset($_GET['id'])) {
                                                                                  echo "UPDATE";
                                                                                } else {
                                                                                  echo "ADD";
                                                                                } ?>" class="btn btn-success mr-2 mb-2" style="margin-top: 15px; float: right;">
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!-- //Body Ends Here -->
      </div>
    </div>
  </section>
</div>
<!-- /#wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
  // Form Validation
  $(document).ready(function() {
    $("input[type='text']").on("input", function() {
      $(this).css("border-color", "");
    });

    $("input[type='email']").on("input", function() {
      $(this).css("border-color", "");
    });

    $("input[type='file']").on("input", function() {
      $(this).css("border-color", "");
    });

    $("#cstmrsbmt").click(function() {
      $("input[type='text']").css("border-color", "");
      var group_subtype = $("#group_subtype").val();
      var prmcontact = $("#prmcontact").val();
      var companynm = $("#companynm").val();
      var cusmail = $("#cusmail").val();
      var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
      var workph = $("#workph").val();
      var dsgntn = $("#dsgntn").val();
      var dprtmnt = $("#dprtmnt").val();
      //var website = $("#website").val();
      var gsttreat = $("#gsttreat").val();
      var gstin = $("#gstin").val();
      var pan = $("#pan").val();
      var regex = /([A-Z]){5}([0-9]){4}([A-Z]){1}$/;
      var tan = $("#tan").val();
      //var regex_tan = /^[A-Z]{4}\d{5}[A-Z]{1}$/;
      var regex_tan = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;
      var supplyplace = $("#supplyplace").val();
      var exmrsn = $("#exmrsn").val();
      var bilattn = $("#bilattn").val();
      var bilcntry = $("#bilcntry").val();
      var biladd = $("#biladd").val();
      var bilcity = $("#bilcity").val();
      var bilstate = $("#bilstate").val();
      var bilzip = $("#bilzip").val();
      var isValidZip = /^[1-9]{1}[0-9]{2}\s{0,1}[0-9]{3}$/gm;
      var isVldUK = /[A-Z]{1,2}[0-9][0-9A-Z]?\s?[0-9][A-Z]{2}/gi;
      var isValidZipshpzp = /^[1-9]{1}[0-9]{2}\s{0,1}[0-9]{3}$/gm;
      var isVldUKshpzp = /[A-Z]{1,2}[0-9][0-9A-Z]?\s?[0-9][A-Z]{2}/gi;
      var bilphone = $("#bilphone").val();
      var shpattn = $("#shpattn").val();
      var shpcntry = $("#shpcntry").val();
      var shpadd = $("#shpadd").val();
      var shpcity = $("#shpcity").val();
      var shpstate = $("#shpstate").val();
      var shpzip = $("#shpzip").val();
      var shpphone = $("#shpphone").val();
      var getradioval = $("#getradioval").val();
      var getradiopantanval = $("#getradiopantanval").val();
      var exmrsnval = $("#exmrsn").val();
      var gstin_val = $("#gstin").val();
      var pan_val = $("#pan").val();
      var tan_val = $("#tan").val();
      var gstin_attach = $("#gstin_attach").val();
      var pan_attach = $("#pan_attach").val();
      var other_name = $("#other_name").val();
      var other_attach = $('#other_attach').val();

      // Checking for Blank Fields.
      if (group_subtype == '') {
        $("#group_subtypemsg").html("! Select The Group Sub type For Creditor");
        $("#errorgroup_subtype").show().delay(6000).fadeOut();
        $('#group_subtype').css("border", "1px solid #ec1313");
        $('#group_subtype').focus();
        return false;
      } else if (prmcontact == '') {
        $("#prmcontactmsg").html("! Mention The Primary Contact Name");
        $("#errorprmcontact").show().delay(6000).fadeOut();
        $('#prmcontact').css("border", "1px solid #ec1313");
        $('#prmcontact').focus();
        return false;
      } else if (!isNaN(prmcontact)) {
        $("#prmcontactmsg").html("! The Primary Contact Name should be in letters");
        $("#errorprmcontact").show().delay(6000).fadeOut();
        $('#prmcontact').css("border", "1px solid #ec1313");
        $('#prmcontact').focus();
        return false;
      } else if (companynm == '') {
        $("#companynmmsg").html("! Mention The Company Name");
        $("#errorcompanynm").show().delay(6000).fadeOut();
        $('#companynm').css("border", "1px solid #ec1313");
        $('#companynm').focus();
        return false;
      } else if (group_subtype != '73' && cusmail == '') {
        $("#cusmailmsg").html("! Mention The email");
        $("#errorcusmail").show().delay(6000).fadeOut();
        $('#cusmail').css("border", "1px solid #ec1313");
        $('#cusmail').focus();
        return false;
      } else if (!re.test(cusmail) && group_subtype != '73') {
        $("#cusmailmsg").html("! invalid email id");
        $("#errorcusmail").show().delay(6000).fadeOut();
        $('#cusmail').css("border", "1px solid #ec1313");
        $('#cusmail').focus();
        return false;
      } else if (workph == '') {
        $("#workphmmsg").html("!Provide The Work Phone Number");
        $("#errorworkph").show().delay(6000).fadeOut();
        $('#workph').css("border", "1px solid #ec1313");
        $('#workph').focus();
        return false;
      } else if (isNaN(workph)) {
        $("#workphmmsg").html("!The Work Phone Number should be in digits only");
        $("#errorworkph").show().delay(6000).fadeOut();
        $('#workph').css("border", "1px solid #ec1313");
        $('#workph').focus();
        return false;
      } else if (dsgntn == '') {
        $("#dsgntnmsg").html("!Provide The designation");
        $("#errordsgntn").show().delay(6000).fadeOut();
        $('#dsgntn').css("border", "1px solid #ec1313");
        $('#dsgntn').focus();
        return false;
      } else if (dprtmnt == '') {
        $("#dprtmntmsg").html("!Provide The department");
        $("#errordprtmnt").show().delay(6000).fadeOut();
        $('#dprtmnt').css("border", "1px solid #ec1313");
        $('#dprtmnt').focus();
        return false;
      } else if (gsttreat == '') {
        $("#gsttreatmsg").html("!Select The GST Treatment");
        $("#errorgsttreat").show().delay(6000).fadeOut();
        $('#gsttreat').css("border", "1px solid #ec1313");
        $('#gsttreat').focus();
        return false;
      } else if (supplyplace == '') {
        $("#supplyplacemsg").html("!Select The supply place");
        $("#errorsupplyplace").show().delay(6000).fadeOut();
        $('#supplyplace').css("border", "1px solid #ec1313");
        $('#supplyplace').focus();
        return false;
      } else if (getradioval == '1' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition') && gstin_val == '') {
        $("#gstinvalmsg").html("! Mention GSTIN / UIN");
        $("#errorgstinval").show().delay(6000).fadeOut();
        $('#gstin').css("border", "1px solid #ec1313");
        $('#gstin').focus();
        return false;
      } else if (getradioval == '2' && exmrsnval == '') {
        $("#exmrsnmsg").html("! Mention Exemption Reason");
        $("#errorexmrsn").show().delay(6000).fadeOut();
        $('#exmrsnval').css("border", "1px solid #ec1313");
        $('#exmrsnval').focus();
        return false;
      } else if (getradioval == '1' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition') && gstin_attach == '') {
        $("#gstinmsg").html("! Attach The GSTIN / UIN");
        $("#errorgstinattach").show().delay(6000).fadeOut();
        $('#gstin_attach').css("border", "1px solid #ec1313");
        $('#gstin_attach').focus();
        return false;
      } else if (getradiopantanval == '0' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition') && pan_val == '') {
        $("#panmsg").html("!Mention the PAN");
        $("#errorpan").show().delay(6000).fadeOut();
        $('#pan').css("border", "1px solid #ec1313");
        $('#pan').focus();
        return false;
      } else if (getradiopantanval == '0' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition') && !regex.test(pan_val)) {
        $("#panmsg").html("!Incorrect PAN");
        $("#errorpan").show().delay(6000).fadeOut();
        $('#pan').css("border", "1px solid #ec1313");
        $('#pan').focus();
        return false;
      } else if (getradiopantanval != '0' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition') && tan_val == '') {
        $("#tanmsg").html("!Mention the TAN");
        $("#errortan").show().delay(6000).fadeOut();
        $('#tan').css("border", "1px solid #ec1313");
        $('#tan').focus();
        return false;
      } else if (getradiopantanval != '0' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition') && !regex_tan.test(tan_val)) {
        $("#tanmsg").html("!Incorrect TAN");
        $("#errortan").show().delay(6000).fadeOut();
        $('#tan').css("border", "1px solid #ec1313");
        $('#tan').focus();
        return false;
      } else if (getradioval == '1' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition') && pan_attach == '') {
        $("#pan_tan_attachmsg").html("! Please upload Pan/Tan attachment file");
        $("#errorpan_attach").show().delay(6000).fadeOut();
        $('#pan_attach').css("border", "1px solid #ec1313");
        $('#pan_attach').focus();
        return false;
      } else if (other_name == '') {
        $("#other_namemsg").html("! Mention Other Name");
        $("#errorother_name").show().delay(6000).fadeOut();
        $('#other_name').css("border", "1px solid #ec1313");
        $('#other_name').focus();
        return false;
      } else if (other_attach == '') {
        //console.log("No file uploaded"); // Debugging line
        $("#other_attachmsg").html("! Upload the Other attachment file");
        $("#errorother_attach").show().delay(6000).fadeOut();
        $('#other_attach').css("border", "1px solid #ec1313");
        $('#other_attach').focus();
        return false;
      } else if (bilattn == '') {
        $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #supplyplace').css("border", "1px solid #D3D3D3");
        alert("Please Move to next Tab!");
        $("#bilattnmsg").html("!Mention The Billing Attention");
        $("#errorbilattn").show().delay(6000).fadeOut();
        $('#bilattn').css("border", "1px solid #ec1313");
        $('#bilattn').focus();
        return false;
      } else if (bilcntry == '') {
        $("#bilcntrynmsg").html("!Mention The Billing Country Name");
        $("#errorbilcntry").show().delay(6000).fadeOut();
        $('#billcntry').css("border", "1px solid #ec1313");
        $('#bilcntry').focus();
        return false;
      } else if (biladd == '') {
        $("#biladdmsg").html("!Mention The Billing Address");
        $("#errorbiladd").show().delay(6000).fadeOut();
        $('#billadd').css("border", "1px solid #ec1313");
        $('#biladd').focus();
        return false;
      } else if (bilcity == '') {
        $("#bilcitymsg").html("!Mention The Billing City");
        $("#errorbilcity").show().delay(6000).fadeOut();
        $('#bilcity').css("border", "1px solid #ec1313");
        $('#bilcity').focus();
        return false;
      } else if (bilstate == '') {
        $("#bilstatemsg").html("!Mention The Billing State");
        $("#errorbilstate").show().delay(6000).fadeOut();
        $('#billstate').css("border", "1px solid #ec1313");
        $('#bilstate').focus();
        return false;
      } else if (bilzip == '') {
        $("#bilzipmsg").html("!Mention The Zip Code");
        $("#errorbilzip").show().delay(6000).fadeOut();
        $('#bilzip').css("border", "1px solid #ec1313");
        $('#bilzip').focus();
        return false;
      } else if (bilcntry != 'UK' && !isValidZip.test(bilzip)) {
        $("#bilzipmsg").html("!Write The Correct Zip Code.It should Be Six Digits");
        $("#errorbilzip").show().delay(6000).fadeOut();
        $('#bilzip').css("border", "1px solid #ec1313");
        $('#bilzip').focus();
        return false;
      } else if (bilcntry == 'UK' && !isVldUK.test(bilzip)) {
        $("#bilzipmsg").html("!Write The Correct Zip Code");
        $("#errorbilzip").show().delay(6000).fadeOut();
        $('#bilzip').css("border", "1px solid #ec1313");
        $('#bilzip').focus();
        return false;
      } else if (bilphone == '') {
        $("#bilphonemsg").html("!Mention The Billing Phone Number");
        $("#errorbilphone").show().delay(6000).fadeOut();
        $('#bilphone').css("border", "1px solid #ec1313");
        $('#bilphone').focus();
        return false;
      } else if (isNaN(bilphone)) {
        $("#bilphonemsg").html("!The Phone Number should be in digits only");
        $("#errorbilphone").show().delay(6000).fadeOut();
        $('#bilphone').css("border", "1px solid #ec1313");
        $('#bilphone').focus();
        return false;
      } else if (shpattn == '') {
        $("#shpattnmsg").html("!Mention The Shipping Attention");
        $("#errorshpattn").show().delay(6000).fadeOut();
        $('#shpattn').css("border", "1px solid #ec1313");
        $('#shpattn').focus();
        return false;
      } else if (shpcntry == '') {
        $("#shpcntrymsg").html("!Mention The Shipping Country");
        $("#errorshpcntry").show().delay(6000).fadeOut();
        $('#shppcntry').css("border", "1px solid #ec1313");
        $('#shpcntry').focus();
        return false;
      } else if (shpadd == '') {
        $("#shpaddmsg").html("!Mention The Shipping Address");
        $("#errorshpadd").show().delay(6000).fadeOut();
        $('#shppadd').css("border", "1px solid #ec1313");
        $('#shpadd').focus();
        return false;
      } else if (shpcity == '') {
        $("#shpcitymsg").html("!Mention The Shipping City");
        $("#errorshpcity").show().delay(6000).fadeOut();
        $('#shpcity').css("border", "1px solid #ec1313");
        $('#shpcity').focus();
        return false;
      } else if (shpstate == '') {
        $("#shpstatemsg").html("!Mention The Shipping State!");
        $("#errorshpstate").show().delay(6000).fadeOut();
        $('#shppstate').css("border", "1px solid #ec1313");
        $('#shpstate').focus();
        return false;
      } else if (shpzip == '') {
        $("#shpzipmsg").html("!MWrite The Correct Zip Code.It should Be Six Digits");
        $("#errorshpzip").show().delay(6000).fadeOut();
        $('#shpzip').css("border", "1px solid #ec1313");
        $('#shpzip').focus();
        return false;
      } else if (shpcntry != 'UK' && !isValidZipshpzp.test(shpzip)) {
        $("#shpzipmsg").html("!MWrite The Correct Zip Code.It should Be Six Digits");
        $("#errorshpzip").show().delay(6000).fadeOut();
        $('#shpzip').css("border", "1px solid #ec1313");
        $('#shpzip').focus();
        return false;
      } else if (shpcntry == 'UK' && !isVldUKshpzp.test(shpzip)) {
        $("#shpzipmsg").html("!Write The Correct Zip Code");
        $("#errorshpzip").show().delay(6000).fadeOut();
        $('#shpzip').css("border", "1px solid #ec1313");
        $('#shpzip').focus();
        return false;
      } else if (shpphone == '') {
        $("#shpphonemsg").html("!Mention The Shipping Attention");
        $("#errorshpphone").show().delay(6000).fadeOut();
        $('#shpphone').css("border", "1px solid #ec1313");
        $('#shpphone').focus();
        return false;
      } else {
        return true;
      }
    });
  });
</script>

<script>
  // Function to check if PAN field is not empty
  function isPANNotEmpty() {
    var panValue = document.getElementById("pan").value;
    return panValue.trim() !== "";
  }

  // Function to check if TAN field is not empty
  function isTANNotEmpty() {
    var tanValue = document.getElementById("tan").value;
    return tanValue.trim() !== "";
  }

  // Function to clear the other field if one field is not empty
  function clearOtherField(fieldId) {
    var otherFieldId = fieldId === "pan" ? "tan" : "pan";
    var otherFieldValue = document.getElementById(otherFieldId).value;

    if (otherFieldValue.trim() !== "") {
      document.getElementById(otherFieldId).value = "";
    }
  }

  // Function to handle input event on PAN field
  function handlePANInput() {
    if (isPANNotEmpty()) {
      clearOtherField("pan");
    }
  }

  // Function to handle input event on TAN field
  function handleTANInput() {
    if (isTANNotEmpty()) {
      clearOtherField("tan");
    }
  }

  // Attach event listeners to input fields
  document.getElementById("pan").addEventListener("input", handlePANInput);
  document.getElementById("tan").addEventListener("input", handleTANInput);
</script>

<script type="text/javascript">
  $(document).ready(function() {
    document.getElementById("showReason").style.display = 'none'
    $("input[type='radio']").change(function() {
      if ($(this).val() == "Tax Exempt") {
        document.getElementById("getradioval").value = "2";
        document.getElementById("showReason").style.display = 'block'
        document.getElementById("showtaxemptn").style.display = 'none'
      }

      if ($(this).val() == "Taxable") {
        document.getElementById("getradioval").value = "1";
        document.getElementById("showReason").style.display = 'none'
        document.getElementById("showtaxemptn").style.display = 'block'
      }
    });
  });

  $(document).ready(function() {
    $("input[name='pan_or_tan_prefer']").change(function() {
      if ($(this).val() == "Pan") {
        $("#showpan").show();
        $("#showtan").hide();
        $("#getradiopantanval").val(0);
      } else if ($(this).val() == "Tan") {
        $("#showpan").hide();
        $("#showtan").show();
        $("#getradiopantanval").val(1);
      }
    });
    $("input[name='pan_or_tan_prefer']:checked").trigger("change");
  });

  $(document).ready(function() {
    var max_fields = 7; //Maximum input boxes allowed
    var wrapper = $(".input_fields_wrap"); //Fields wrapper
    var add_button = $(".add_field_button"); //Add button ID

    var x = 1; //initlal text box count
    var s = 2;
    $(add_button).click(function(e) { //on add input button click
      e.preventDefault();
      if (x < max_fields) { //max input box allowed
        x++; //text box increment
        $(wrapper).append('<div class="col-lg-12" id="append"> <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"> <input type="text" class="form-control other_name" name="other_name[]" id="other_name' + s + '"  placeholder="Enter Name" autocomplete="off"> </div>   </div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"> <input type="file" class="form-control" name="other_attach[]" id="other_attach' + s + '" placeholder="Mention GSTIN/UIN" autocomplete="off"></div></div><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button> </div>'); //add input box
      }
    });
    s++;
    $(wrapper).on("click", ".remove_field", function(e) { //user click on remove text
      e.preventDefault();
      $(this).parent('#append').remove();
      x--;
    })

  });

  if (window.history.replaceState) {
    history.replaceState(null, null, window.location.href);
  }
</script>

<script>
  function getShipDtls() {

    var bilattn = document.getElementById("bilattn");
    var shpattn = document.getElementById("shpattn");
    var attn = bilattn.value;
    shpattn.value = attn;

    var bilcntry = document.getElementById("bilcntry");
    var shpcntry = document.getElementById("shpcntry");
    var cntry = bilcntry.value;
    shpcntry.value = cntry;

    var biladd = document.getElementById("biladd");
    var shpadd = document.getElementById("shpadd");
    var addrs = biladd.value;
    shpadd.value = addrs;

    var bilcity = document.getElementById("bilcity");
    var shpcity = document.getElementById("shpcity");
    var city = bilcity.value;
    shpcity.value = city;

    var bilstate = document.getElementById("bilstate");
    var shpstate = document.getElementById("shpstate");
    var state = bilstate.value;
    shpstate.value = state;

    var bilzip = document.getElementById("bilzip");
    var shpzip = document.getElementById("shpzip");
    var zip = bilzip.value;
    shpzip.value = zip;

    var bilphone = document.getElementById("bilphone");
    var shpphone = document.getElementById("shpphone");
    var phone = bilphone.value;
    shpphone.value = phone;

    var bilfax = document.getElementById("bilfax");
    var shpfax = document.getElementById("shpfax");
    var fax = bilfax.value;
    shpfax.value = fax;
  }
</script>