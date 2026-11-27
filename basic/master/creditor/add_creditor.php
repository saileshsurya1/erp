<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../erp_reports/all_activity/function.php");
require_once('../../new_header.php');
include('mng_function.php');

if (session_id() == "") {
  session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
if (isset($_POST['cstmrsbmt'])) // Add query
{
  try {

    if (!mysqli_begin_transaction($con)) {
      throw new Exception("Failed to start transaction: " . mysqli_error($con));
    }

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

    // Get Subtype Name :- Santosh
    $subtype_sql = mysqli_query($con, "SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$group_subtype'");
    if (!$subtype_sql) {
      throw new Exception("Subtype Name Error" . mysqli_error($con));
    }
    $subtype_name_sql = $subtype_sql->fetch_assoc();
    $subtype_name     = $subtype_name_sql['subtypenm'];

    // Files 
    $uploadedFiles = array();

    // GSTIN Attachment
    $gstin_attach = '';
    if (isset($_FILES['gstin_attach']) && $_FILES['gstin_attach']['name'] != '') {
      $uploadResult = uploadCustomerAttachment(
        $_FILES['gstin_attach'],
        __DIR__ . '/../customer_attach/gst_attach/',
        array('jpg', 'jpeg', 'png', 'pdf')
      );

      if (!$uploadResult['status']) {
        throw new Exception('GSTIN Attachment: ' . $uploadResult['error']);
      }
      $gstin_attach = $uploadResult['filename'];
      $uploadedFiles[] = __DIR__ . '/../customer_attach/gst_attach/' . $gstin_attach;
    }

    // PAN/TAN Attachment
    $pan_attach = '';
    if (isset($_FILES['pan_attach']) && $_FILES['pan_attach']['name'] != '') {
      $uploadResult = uploadCustomerAttachment(
        $_FILES['pan_attach'],
        __DIR__ . '/../customer_attach/pan_attach/',
        array('jpg', 'jpeg', 'png', 'pdf')
      );

      if (!$uploadResult['status']) {
        throw new Exception('PAN/TAN Attachment: ' . $uploadResult['error']);
      }

      $pan_attach = $uploadResult['filename'];
      $uploadedFiles[] = __DIR__ . '/../customer_attach/pan_attach/' . $pan_attach;
    }

    // if ($_FILES['gstin_attach']['name'] != '') {
    //   $extq = pathinfo($_FILES['gstin_attach']['name'], PATHINFO_EXTENSION);
    //   $gstin_attach = time() . rand(1000, 9999) . '.' . $extq;
    //   $appntupl = move_uploaded_file($_FILES["gstin_attach"]["tmp_name"], '../customer_attach/gst_attach/' . $gstin_attach);
    // } else {
    //   $gstin_attach = '';
    // }
    // if ($_FILES['pan_attach']['name'] != '') {
    //   $extn = pathinfo($_FILES['pan_attach']['name'], PATHINFO_EXTENSION);
    //   $pan_attach = time() . rand(1000, 9999) . '.' . $extn;
    //   $appntupl = move_uploaded_file($_FILES["pan_attach"]["tmp_name"], '../customer_attach/pan_attach/' . $pan_attach);
    // } else {
    //   $pan_attach = '';
    // }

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

    // Bank Details :- Santosh
    $accunt_type = mysqli_real_escape_string($con, $_POST['accunt_type']);
    if ($accunt_type == 'Domestic') {
      $account_no = mysqli_real_escape_string($con, $_POST['domtic_account_no']);
      $banknm = mysqli_real_escape_string($con, $_POST['domtic_banknm']);
      $branchnam = mysqli_real_escape_string($con, $_POST['domtic_branchnam']);
      $domtic_ifsc = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
      $swift_code = '';
    } else {
      $account_no = mysqli_real_escape_string($con, $_POST['intrntnal_account_no']);
      $banknm = mysqli_real_escape_string($con, $_POST['intrntnal_banknm']);
      $branchnam = mysqli_real_escape_string($con, $_POST['intrntnal_branchnam']);
      $domtic_ifsc = '';
      $swift_code = mysqli_real_escape_string($con, $_POST['swift_code']);
    }
    if (!empty($domtic_ifsc)) {
      if (!preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', $domtic_ifsc)) {
        echo '<script> alert("Invalid IFSC Code format."); window.location.href = "add_creditor.php";</script>';
        exit;
      }
    } else if (!empty($swift_code)) {
      if (!preg_match('/^[A-Z]{4}[A-Z]{2}[A-Z0-9]{2}([A-Z0-9]{3})?$/', $swift_code)) {
        echo '<script> alert("Invalid SWIFT Code format."); window.location.href = "add_creditor.php"; </script>';
        exit;
      }
    }

    // Bank Details Attachment
    $bnkdtls_attch = '';
    if (isset($_FILES['bnkdtls_attch']) && $_FILES['bnkdtls_attch']['name'] != '') {
      $uploadResult = uploadCustomerAttachment(
        $_FILES['bnkdtls_attch'],
        __DIR__ . '/../customer_attach/bank_attach/',
        array('jpg', 'jpeg', 'png')
      );

      if (!$uploadResult['status']) {
        throw new Exception('Bank Details Attachment: ' . $uploadResult['error']);
      }

      $bnkdtls_attch = $uploadResult['filename'];
      $uploadedFiles[] = __DIR__ . '/../customer_attach/bank_attach/' . $bnkdtls_attch;
    }

    // BHIM Screenshot Attachment
    $bhimscrnshot_attch = '';
    if (isset($_FILES['bhimscrnshot_attch']) && $_FILES['bhimscrnshot_attch']['name'] != '') {
      $uploadResult = uploadCustomerAttachment(
        $_FILES['bhimscrnshot_attch'],
        __DIR__ . '/../customer_attach/bank_attach/',
        array('jpg', 'jpeg', 'png')
      );

      if (!$uploadResult['status']) {
        throw new Exception('BHIM Screenshot Attachment: ' . $uploadResult['error']);
      }

      $bhimscrnshot_attch = $uploadResult['filename'];
      $uploadedFiles[] = __DIR__ . '/../customer_attach/bank_attach/' . $bhimscrnshot_attch;
    }

    // $bnkfile = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_FILENAME);
    // $bnkext = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_EXTENSION);
    // $bnkdtls_attch = $bnkfile . '-' . time() . '.' . $bnkext;
    // move_uploaded_file($_FILES["bnkdtls_attch"]["tmp_name"], '../customer_attach/bank_attach/' . $bnkdtls_attch);

    // $bhim_file = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_FILENAME);
    // $bhim_ext = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_EXTENSION);
    // $bhimscrnshot_attch = $bhim_file . '-' . time() . '.' . $bhim_ext;
    // move_uploaded_file($_FILES["bhimscrnshot_attch"]["tmp_name"], '../customer_attach/bank_attach/' . $bhimscrnshot_attch);

    $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
    $creation_on = date('Y-m-d');

    $created_by = $sessionid;
    $stage_no = '0';
    $page = "mngcreditor.php";
    $sup_status = '0';
    $unique_id = date('Ymdhis');
    $created_on = date('Y-m-d H:i:s');

    $numchk = 0;
    if ($group_subtype == '1') {
      if (($gsttreat == 'Registered Business - Regular' || $gsttreat == 'Registered Business - Composition') && $taxprefer == 'Taxable') {
        $fetchchk = mysqli_query($con, "SELECT `sup_tin_no`,`gsttreat`,`sup_status` FROM `prj_supplier` WHERE `sup_tin_no`='$gstin'  ");
        $numchk = mysqli_num_rows($fetchchk);
        if (!$fetchchk) {
          throw new Exception("Supplier Check Failed " . mysqli_error($con));
        }
      }

      if ($numchk > 0) {
        $msg = "Supplier Details Already Added";
      } else {

        $query = "INSERT INTO `prj_supplier`(`group_type`, `group_subtype`, `cstmrtype`, `supplier_name`, `supplier_contact`, `supplier_altno`, `contact_person`, `supplier_mail`, `dsgntn`, `dprtmnt`, `website`, `gsttreat`, `sup_tin_no`, `gstin_attach`, `pan_or_tan_prefer`, `supplier_pan`, `supplier_tan`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `supplier_address`, `bilcity`, `bilstate`, `bilphone`, `bilfax`, `suplr_pincode`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`,`created_by`,`sup_status`, `stage_no`,`unique_id`, `created_on`, `status`) VALUES ('$group_type','$group_subtype','$cstmrtype','$companynm','$workph','$mobileno','$prmcontact','$cusmail','$dsgntn','$dprtmnt','$website','$gsttreat','$gstin','$gstin_attach', '$pan_or_tan_prefer', '$pan', '$tan', '$pan_attach','$supplyplace','$taxprefer','$exmrsn','$bilattn','$bilcntry','$biladd','$bilcity','$bilstate','$bilphone','$bilfax','$bilzip','$shpattn','$shpcntry','$shpadd','$shpcity','$shpstate','$shpzip','$shpphone','$shpfax','$created_by','$sup_status','$stage_no','$unique_id','$created_on','1')";

        $sql = mysqli_query($con, $query);
        if (!$sql) {
          throw new Exception("Main Insert " . mysqli_error($con));
        }

        $last_id = mysqli_insert_id($con);
        //Umesh Code -----------
        $check_query = "SELECT `id` FROM `pur_supplier` WHERE `supplier_pan` = '$pan'";
        $check_result = mysqli_query($con, $check_query);
        if (!$check_result) {
          throw new Exception("Pur Supplier Query Error: " . mysqli_error($con));
        }
        if ($pan != '' && mysqli_num_rows($check_result) > 0) {
          // If PAN exists, fetch the ID
          $row = mysqli_fetch_assoc($check_result);
          $new_sup_id = $row['id'];

          // Update pur_supplier with the new_sup_id
          $update_query = "UPDATE `prj_supplier` SET `new_sup_id` = '$new_sup_id' WHERE `supplier_pan` = '$pan' AND `id` = '$last_id' AND `sup_status` = '1'";
          // $update_result = mysqli_query($con, $update_query);
          //$update_id=mysqli_query($con,"UPDATE pur_supplier SET old_id='$last_id' WHERE id='$new_sup_id'");
        }
        //Umesh Code -------------

        // ===========================================
        // Reflect In Ledger Linking || Santosh
        // ===========================================
        if (!empty($pan)) {
          $pan_tan_type = '0';
          $pan_tan      = $pan;
        } elseif (!empty($tan)) {
          $pan_tan_type = '1';
          $pan_tan      = $tan;
        } else {
          $pan_tan_type = '';
          $pan_tan      = '';
        }

        $pantan_result   = mysqli_query($con, "SELECT pan_tan_no FROM  fin_ledger_linking WHERE pan_tan_no IS NOT NULL AND pan_tan_no = '$pan_tan' AND status != 6");
        if (!$pantan_result) {
          throw new Exception("Pan/TAN Query Error: " . mysqli_error($con));
        }

        if (mysqli_num_rows($pantan_result) < 1) {

          list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);

          $main_query = mysqli_query($con, "INSERT INTO `fin_ledger_linking` (`comp_name`,`pan_tan`,`pan_tan_no`,`pantan_attmt`,`gst_treat`,`gst_no`,`gst_attmt`,`biz_place`,`cont_person`,`conn_no`,`desig`,`cont_no`,`status`,`stage`,`created_by`,`org_id`,`prj_id`,`subprj_id`,`created_on`,`cred_cust_id`,`from_where`) VALUES ('$companynm','$pan_tan_type','$pan_tan','$pan_attach','$gsttreat','$gstin','$gstin_attach','$biladd','$prmcontact','$workph','$dsgntn','$mobileno','0','0','$created_by','$org_id','$prj_id','$subprj_id','$created_on','$last_id','$group_subtype')");
          if (!$main_query) {
            throw new Exception("Ledger Insert Error: " . mysqli_error($con));
          }

          $last_ledgerId = mysqli_insert_id($con);
          $req_no        = "LDGRLNK_" . $last_ledgerId;
          $reqNo_query   = mysqli_query($con, "UPDATE `fin_ledger_linking` SET `req_no`='$req_no' WHERE `id`='$last_ledgerId'");
          if (!$reqNo_query) {
            throw new Exception("Request Number Update Error: " . mysqli_error($con));
          }

          $remark        = "Request Raised";
          $status        = 0;
          $stage_no      = 0;
          $hold_days     = 0;
          $hold_end_date = "0000-00-00";
          $ip_address    = $_SERVER['REMOTE_ADDR'];

          $history_sql = mysqli_query($con, "INSERT INTO `fin_ledger_linking_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`,`group_id`) VALUES ('$last_ledgerId','$reqmsg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$created_on', '$ip_address','1')");
          if (!$history_sql) {
            throw new Exception("Ledger History Insert Error: " . mysqli_error($con));
          }
        }
        // ===========================================
        // End
        //============================================ 

        // Santosh code
        $insqry = "INSERT INTO `creditor_bank_details`(`parent_id`, `subtype`, `subtype_name`, `accunt_type`, `account_no`, `banknm`, `branchnam`, `domtic_ifsc`, `swift_code`, `bnkdtls_attch`, `bhimscrnshot_attch`, `reqmsg`, `created_by`, `creation_on`,`apvl_status`,`stage_no`) VALUES ('$last_id', '$group_subtype', '$subtype_name', '$accunt_type', '$account_no', '$banknm', '$branchnam', '$domtic_ifsc', '$swift_code', '$bnkdtls_attch', '$bhimscrnshot_attch', '$reqmsg', '$created_by', '$creation_on','0','0')";
        $bank_sql = mysqli_query($con, $insqry);
        if (!$bank_sql) {
          throw new Exception("Bank Details Insert Error: " . mysqli_error($con));
        }

        $oth = count($_POST['other_name']);
        for ($i = 0; $i < $oth; $i++) {
          if ($_POST['other_name'][0] != '') {
            $other_name = $_POST['other_name'][$i];

            // Other Attachment
            $other_attach = '';

            if ($_FILES['other_attach']['name'][$i] != '') {
              $file = array(
                'name'     => $_FILES['other_attach']['name'][$i],
                'type'     => $_FILES['other_attach']['type'][$i],
                'tmp_name' => $_FILES['other_attach']['tmp_name'][$i],
                'error'    => $_FILES['other_attach']['error'][$i],
                'size'     => $_FILES['other_attach']['size'][$i]
              );

              $uploadResult = uploadCustomerAttachment(
                $file,
                __DIR__ . '/../customer_attach/other_attach/',
                array('jpg', 'jpeg', 'png', 'pdf')
              );

              if (!$uploadResult['status']) {
                throw new Exception('Other Attachment: ' . $uploadResult['error']);
              }

              $other_attach = $uploadResult['filename'];
              $uploadedFiles[] = __DIR__ . '/../customer_attach/other_attach/' . $other_attach;
            }

            $othins = mysqli_query($con, "INSERT INTO `prj_supplier_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
            if (!$othins) {
              throw new Exception("Other Documents Insert Error: " . mysqli_error($con));
            }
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
        if (!$history_sql) {
          throw new Exception("History Insert Error: " . mysqli_error($con));
        }

        $module_dtls     = "master/creditor/vw_crdtr_suplier.php?id=" . $last_id;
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

        // Activity
        $sub_sub_module2 = "Add Supplier Details";

        //=========Work Flow Notification============
        echo "<script>alert('Supplier Details Added Successfully.')</script>";
        echo "<script>";
        echo "document.location='mngcreditor.php'";
        echo "</script>";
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
        if (!$fetchchk) {
          throw new Exception("Supplier Check Failed " . mysqli_error($con));
        }
      }
      if ($numchk > 0) {
        $msg = "Vendor Details Already Added";
      } else {
        $query = "INSERT INTO `prj_vendor`(`group_type`, `group_subtype`, `cstmrtype`, `vendor_name`, `vendor_contact`, `vendor_altno`, `vendor_mail`, `contact_name`, `desgn`, `dprtmnt`, `website`, `gsttreat`, `tin_no`, `gstin_attach`, `pan_or_tan_prefer`, `vendor_pan`, `vendor_tan`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `vendor_address`, `bilcity`, `bilstate`, `bilphone`, `bilfax`, `pin`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`, `created_by`, `vendor_status`, `stage_no`, `unique_id`, `created_on`, `status`, `login_id`, `login_pass`, `login_stat`,`vendor_type`) VALUES ('$group_type','$group_subtype','$cstmrtype','$companynm','$workph','$mobileno','$cusmail','$prmcontact','$dsgntn','$dprtmnt','$website','$gsttreat','$gstin','$gstin_attach','$pan_or_tan_prefer', '$pan', '$tan','$pan_attach','$supplyplace','$taxprefer','$exmrsn','$bilattn','$bilcntry','$biladd','$bilcity','$bilstate','$bilphone','$bilfax','$bilzip','$shpattn','$shpcntry','$shpadd','$shpcity','$shpstate','$shpzip','$shpphone','$shpfax','$created_by','$vendor_status','$stage_no','$unique_id','$created_on','1','$login_id','$login_pass','$login_stat','vendor')";

        $sql = mysqli_query($con, $query);
        if (!$sql) {
          throw new Exception("Main Insert Error: " . mysqli_error($con));
        }

        $last_id = mysqli_insert_id($con);

        // ===========================================
        // Reflect In Ledger Linking || Santosh
        // ===========================================
        if (!empty($pan)) {
          $pan_tan_type = '0';
          $pan_tan      = $pan;
        } elseif (!empty($tan)) {
          $pan_tan_type = '1';
          $pan_tan      = $tan;
        } else {
          $pan_tan_type = '';
          $pan_tan      = '';
        }
        $pantan_result   = mysqli_query($con, "SELECT pan_tan_no FROM  fin_ledger_linking WHERE pan_tan_no IS NOT NULL AND pan_tan_no = '$pan_tan' AND status != 6");
        if (!$pantan_result) {
          throw new Exception("Pan/TAN Query Error: " . mysqli_error($con));
        }

        if (mysqli_num_rows($pantan_result) < 1) {

          list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);

          $main_query = mysqli_query($con, "INSERT INTO `fin_ledger_linking` (`comp_name`,`pan_tan`,`pan_tan_no`,`pantan_attmt`,`gst_treat`,`gst_no`,`gst_attmt`,`biz_place`,`cont_person`,`conn_no`,`desig`,`cont_no`,`status`,`stage`,`created_by`,`org_id`,`prj_id`,`subprj_id`,`created_on`,`cred_cust_id`,`from_where`) VALUES ('$companynm','$pan_tan_type','$pan_tan','$pan_attach','$gsttreat','$gstin','$gstin_attach','$biladd','$prmcontact','$workph','$dsgntn','$mobileno','0','0','$created_by','$org_id','$prj_id','$subprj_id','$created_on','$last_id','$group_subtype')");
          if (!$main_query) {
            throw new Exception("Ledger Insert Error: " . mysqli_error($con));
          }

          $last_ledgerId = mysqli_insert_id($con);
          $req_no        = "LDGRLNK_" . $last_ledgerId;
          $reqNo_query   = mysqli_query($con, "UPDATE `fin_ledger_linking` SET `req_no`='$req_no' WHERE `id`='$last_ledgerId'");
          if (!$reqNo_query) {
            throw new Exception("Request Number Update Error: " . mysqli_error($con));
          }

          $remark        = "Request Raised";
          $status        = 0;
          $stage_no      = 0;
          $hold_days     = 0;
          $hold_end_date = "0000-00-00";
          $ip_address    = $_SERVER['REMOTE_ADDR'];

          $history_sql = mysqli_query($con, "INSERT INTO `fin_ledger_linking_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`,`group_id`) VALUES ('$last_ledgerId','$reqmsg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$created_on', '$ip_address','1')");
          if (!$history_sql) {
            throw new Exception("Ledger History Insert Error: " . mysqli_error($con));
          }
        }
        // ===========================================
        // End
        //============================================ 

        // Santosh code
        $insqry = "INSERT INTO `creditor_bank_details`(`parent_id`, `subtype`, `subtype_name`, `accunt_type`, `account_no`, `banknm`, `branchnam`, `domtic_ifsc`, `swift_code`, `bnkdtls_attch`, `bhimscrnshot_attch`, `reqmsg`, `created_by`, `creation_on`,`apvl_status`,`stage_no`) VALUES ('$last_id', '$group_subtype', '$subtype_name', '$accunt_type', '$account_no', '$banknm', '$branchnam', '$domtic_ifsc', '$swift_code', '$bnkdtls_attch', '$bhimscrnshot_attch', '$reqmsg', '$created_by', '$creation_on','0','0')";
        $bank_sql = mysqli_query($con, $insqry);
        if (!$bank_sql) {
          throw new Exception("Bank Details Insert Error: " . mysqli_error($con));
        }

        $oth = count($_POST['other_name']);
        for ($i = 0; $i < $oth; $i++) {
          if ($_POST['other_name'][0] != '') {
            $other_name = $_POST['other_name'][$i];

            // Other Attachment
            $other_attach = '';

            if ($_FILES['other_attach']['name'][$i] != '') {
              $file = array(
                'name'     => $_FILES['other_attach']['name'][$i],
                'type'     => $_FILES['other_attach']['type'][$i],
                'tmp_name' => $_FILES['other_attach']['tmp_name'][$i],
                'error'    => $_FILES['other_attach']['error'][$i],
                'size'     => $_FILES['other_attach']['size'][$i]
              );

              $uploadResult = uploadCustomerAttachment(
                $file,
                __DIR__ . '/../customer_attach/other_attach/',
                array('jpg', 'jpeg', 'png', 'pdf')
              );

              if (!$uploadResult['status']) {
                throw new Exception('Other Attachment: ' . $uploadResult['error']);
              }

              $other_attach = $uploadResult['filename'];
              $uploadedFiles[] = __DIR__ . '/../customer_attach/other_attach/' . $other_attach;
            }

            $othins = mysqli_query($con, "INSERT INTO `prj_vendor_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
            if (!$othins) {
              throw new Exception("Other Documents Insert Error: " . mysqli_error($con));
            }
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
        if (!$history_sql) {
          throw new Exception("Bank History Insert Error: " . mysqli_error($con));
        }

        $module_dtls     = "master/creditor/view_crdtr_vendor.php?id=" . $last_id;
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

        // Activity
        $sub_sub_module2 = "Add Vendor Details";

        //=========Work Flow Notification============
        echo "<script>alert('Vendor Details Added Successfully.')</script>";
        echo "<script>";
        echo "document.location='mng_crdtr_vendor.php'";
        echo "</script>";
      }
    } else if ($group_subtype == '3') {

      $page = "mng_crdtr_transport.php";
      $tport_status = '0';
      if (($gsttreat == 'Registered Business - Regular' || $gsttreat == 'Registered Business - Composition') && $taxprefer == 'Taxable') {
        $fetchchk = mysqli_query($con, "SELECT `gstin`,`gsttreat`,`tport_status` FROM `prj_transport` WHERE `gstin`='$gstin' ");
        $numchk = mysqli_num_rows($fetchchk);
        if (!$fetchchk) {
          throw new Exception("Supplier Check Failed " . mysqli_error($con));
        }
      }
      if ($numchk > '0') {
        $msg = "Transporter Details Already Added";
      } else {
        $query = "INSERT INTO `prj_transport`(`group_type`, `group_subtype`, `cstmrtype`, `transport_name`, `transport_person`, `transport_contact`, `transport_altno`, `transport_mail`, `dsgntn`, `dprtmnt`, `website`, `gsttreat`, `gstin`, `gstin_attach`, `pan_or_tan_prefer`, `pan`, `tsnprt_tan`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `transport_address`, `bilcity`, `bilstate`, `bilphone`, `bilfax`, `bilzip`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`, `created_by`, `tport_status`, `stage_no`, `unique_id`, `created_on`, `status`) VALUES ('$group_type', '$group_subtype', '$cstmrtype', '$companynm', '$prmcontact', '$workph', '$mobileno', '$cusmail', '$dsgntn', '$dprtmnt', '$website', '$gsttreat', '$gstin', '$gstin_attach', '$pan_or_tan_prefer', '$pan', '$tan', '$pan_attach', '$supplyplace', '$taxprefer', '$exmrsn', '$bilattn', '$bilcntry', '$biladd', '$bilcity', '$bilstate', '$bilphone', '$bilfax', '$bilzip', '$shpattn', '$shpcntry', '$shpadd', '$shpcity', '$shpstate', '$shpzip', '$shpphone', '$shpfax', '$created_by', '$tport_status', '$stage_no', '$unique_id', '$created_on', '1')";
        $sql = mysqli_query($con, $query);
        if (!$sql) {
          throw new Exception("Main Insert Error: " . mysqli_error($con));
        }

        $last_id = mysqli_insert_id($con);
        if ($sql) {

          // ===========================================
          // Reflect In Ledger Linking || Santosh
          // ===========================================
          if (!empty($pan)) {
            $pan_tan_type = '0';
            $pan_tan      = $pan;
          } elseif (!empty($tan)) {
            $pan_tan_type = '1';
            $pan_tan      = $tan;
          } else {
            $pan_tan_type = '';
            $pan_tan      = '';
          }
          $pantan_result   = mysqli_query($con, "SELECT pan_tan_no FROM  fin_ledger_linking WHERE pan_tan_no IS NOT NULL AND pan_tan_no = '$pan_tan' AND status != 6");
          if (!$pantan_result) {
            throw new Exception("Pan/TAN Query Error: " . mysqli_error($con));
          }

          if (mysqli_num_rows($pantan_result) < 1) {
            list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);

            $main_query = mysqli_query($con, "INSERT INTO `fin_ledger_linking` (`comp_name`,`pan_tan`,`pan_tan_no`,`pantan_attmt`,`gst_treat`,`gst_no`,`gst_attmt`,`biz_place`,`cont_person`,`conn_no`,`desig`,`cont_no`,`status`,`stage`,`created_by`,`org_id`,`prj_id`,`subprj_id`,`created_on`,`cred_cust_id`,`from_where`) VALUES ('$companynm','$pan_tan_type','$pan_tan','$pan_attach','$gsttreat','$gstin','$gstin_attach','$biladd','$prmcontact','$workph','$dsgntn','$mobileno','0','0','$created_by','$org_id','$prj_id','$subprj_id','$created_on','$last_id','$group_subtype')");
            if (!$main_query) {
              throw new Exception("Ledger Insert Error: " . mysqli_error($con));
            }

            if ($main_query) {

              $last_ledgerId = mysqli_insert_id($con);
              $req_no        = "LDGRLNK_" . $last_ledgerId;
              $reqNo_query   = mysqli_query($con, "UPDATE `fin_ledger_linking` SET `req_no`='$req_no' WHERE `id`='$last_ledgerId'");
              if (!$reqNo_query) {
                throw new Exception("Request Number Update Error: " . mysqli_error($con));
              }

              $remark        = "Request Raised";
              $status        = 0;
              $stage_no      = 0;
              $hold_days     = 0;
              $hold_end_date = "0000-00-00";
              $ip_address    = $_SERVER['REMOTE_ADDR'];

              $history_sql = mysqli_query($con, "INSERT INTO `fin_ledger_linking_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`,`group_id`) VALUES ('$last_ledgerId','$reqmsg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$created_on', '$ip_address','1')");
              if (!$history_sql) {
                throw new Exception("Ledger History Insert Error: " . mysqli_error($con));
              }

              if ($history_sql) {

                $menuurl    = "finance/Ledger_Linking/ledger_linking_approval.php";
                $menuid     = getMenuById($con, $menuurl);
                $dept_id    = getdeptid($con, $created_by);
                $reqamount  = '';
                $table      = 'fin_ledger_linking_history';
                $fieldname  = 'parent_id';
                $refid      = $last_ledgerId;
                $getfield   = "sts_remark";
                $statuscol  = 'status';
                $stage_nm   = "stage";
                $getfld_id  = 'approve_by';
                $group_id_name  = 'group_id';
                $where          = "$fieldname = '$last_ledgerId' ORDER BY `id` DESC LIMIT 1";
                $groupid        = getDbResult($con, $group_id_name, $table, $where);
                $employeeid = getapprover($con, $menuid, $stage_no, $status, $prj_id, $subprj_id, $dept_id, $reqamount, $created_by, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfld_id, $org_id, $group_id_name, $groupid);
                $notmsg     = "Ledger Linking : " . $req_no . " Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For First Stage Approval ";
                saveNotice($con, $last_ledgerId, "Ledger Linking", '0', $menuurl, $reqamount, $notmsg, $employeeid, $created_by, $created_on);
              }
            }
          }
          // ===========================================
          // End
          //============================================ 

          // Santosh code
          $insqry = "INSERT INTO `creditor_bank_details`(`parent_id`, `subtype`, `subtype_name`, `accunt_type`, `account_no`, `banknm`, `branchnam`, `domtic_ifsc`, `swift_code`, `bnkdtls_attch`, `bhimscrnshot_attch`, `reqmsg`, `created_by`, `creation_on`,`apvl_status`,`stage_no`) VALUES ('$last_id', '$group_subtype', '$subtype_name', '$accunt_type', '$account_no', '$banknm', '$branchnam', '$domtic_ifsc', '$swift_code', '$bnkdtls_attch', '$bhimscrnshot_attch', '$reqmsg', '$created_by', '$creation_on','0','0')";
          $bank_sql = mysqli_query($con, $insqry);
          if (!$bank_sql) {
            throw new Exception("Bank Details Insert Error: " . mysqli_error($con));
          }

          if ($bank_sql) {
            $oth = count($_POST['other_name']);
            for ($i = 0; $i < $oth; $i++) {
              if ($_POST['other_name'][0] != '') {
                $other_name = $_POST['other_name'][$i];

                // Other Attachment
                $other_attach = '';

                if ($_FILES['other_attach']['name'][$i] != '') {
                  $file = array(
                    'name'     => $_FILES['other_attach']['name'][$i],
                    'type'     => $_FILES['other_attach']['type'][$i],
                    'tmp_name' => $_FILES['other_attach']['tmp_name'][$i],
                    'error'    => $_FILES['other_attach']['error'][$i],
                    'size'     => $_FILES['other_attach']['size'][$i]
                  );

                  $uploadResult = uploadCustomerAttachment(
                    $file,
                    __DIR__ . '/../customer_attach/other_attach/',
                    array('jpg', 'jpeg', 'png', 'pdf')
                  );

                  if (!$uploadResult['status']) {
                    throw new Exception('Other Attachment: ' . $uploadResult['error']);
                  }

                  $other_attach = $uploadResult['filename'];
                  $uploadedFiles[] = __DIR__ . '/../customer_attach/other_attach/' . $other_attach;
                }

                $othins = mysqli_query($con, "INSERT INTO `prj_transport_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
                if (!$othins) {
                  throw new Exception("Other Documents Insert Error: " . mysqli_error($con));
                }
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
            if (!$history_sql) {
              throw new Exception("Bank History Insert Error: " . mysqli_error($con));
            }

            if ($history_query) {
              $module_dtls     = "master/creditor/view_crdtr_transport.php?id=" . $last_id;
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

              // Activity
              $sub_sub_module2 = "Add Transport Details";

              //=========Work Flow Notification============
              echo "<script>alert('Transport Details Added Successfully.')</script>";
              echo "<script>";
              echo "document.location='mng_crdtr_transport.php'";
              echo "</script>";
            }
          }
        }
      }
    } else {
      $page = "mng_crdtr_other.php";
      $cred_status = '0';
      if (($gsttreat == 'Registered Business - Regular' || $gsttreat == 'Registered Business - Composition') && $taxprefer == 'Taxable') {
        $fetchchk = mysqli_query($con, "SELECT `gstin`,`gsttreat`,`cred_status` FROM `prj_creditor` WHERE `gstin`='$gstin' AND group_subtype = " . $group_subtype . " ");
        $numchk = mysqli_num_rows($fetchchk);
        if (!$fetchchk) {
          throw new Exception("Supplier Check Failed " . mysqli_error($con));
        }
      }
      if ($numchk > 0) {
        $msg = "Creditor Details Already Added";
      } else {
        $query = "INSERT INTO `prj_creditor`( `group_type`, `group_subtype`, `cstmrtype`, `prmcontact`, `companynm`, `cusmail`, `workph`, `mobileno`, `dsgntn`, `dprtmnt`, `website`, `gsttreat`, `gstin`, `pan_or_tan_prefer`, `pan`, `tan`, `gstin_attach`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `biladd`, `bilcity`, `bilstate`, `bilzip`, `bilphone`, `bilfax`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`, `created_by`, `created_on`, `cred_status`, `stage_no` , `unique_id`, `status`) VALUES ('$group_type', '$group_subtype', '$cstmrtype', '$prmcontact', '$companynm', '$cusmail', '$workph', '$mobileno', '$dsgntn', '$dprtmnt', '$website', '$gsttreat', '$gstin', '$pan_or_tan_prefer', '$pan', '$tan', '$gstin_attach', '$pan_attach', '$supplyplace', '$taxprefer', '$exmrsn', '$bilattn', '$bilcntry', '$biladd', '$bilcity', '$bilstate', '$bilzip', '$bilphone', '$bilfax', '$shpattn', '$shpcntry', '$shpadd', '$shpcity', '$shpstate', '$shpzip', '$shpphone', '$shpfax', '$created_by', '$created_on', '$cred_status', '$stage_no', '$unique_id', '1')";
        $sql = mysqli_query($con, $query);
        if (!$sql) {
          throw new Exception("Main Insert Error: " . mysqli_error($con));
        }

        $last_id = mysqli_insert_id($con);

        // ===========================================
        // Reflect In Ledger Linking || Santosh
        // ===========================================
        if (!empty($pan)) {
          $pan_tan_type = '0';
          $pan_tan      = $pan;
        } elseif (!empty($tan)) {
          $pan_tan_type = '1';
          $pan_tan      = $tan;
        } else {
          $pan_tan_type = '';
          $pan_tan      = '';
        }

        $pantan_result   = mysqli_query($con, "SELECT pan_tan_no FROM  fin_ledger_linking WHERE pan_tan_no IS NOT NULL AND pan_tan_no = '$pan_tan' AND status != 6");
        if (!$pantan_result) {
          throw new Exception("Pan/TAN Query Error: " . mysqli_error($con));
        }

        if (mysqli_num_rows($pantan_result) < 1) {

          list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);

          $main_query = mysqli_query($con, "INSERT INTO `fin_ledger_linking` (`comp_name`,`pan_tan`,`pan_tan_no`,`pantan_attmt`,`gst_treat`,`gst_no`,`gst_attmt`,`biz_place`,`cont_person`,`conn_no`,`desig`,`cont_no`,`status`,`stage`,`created_by`,`org_id`,`prj_id`,`subprj_id`,`created_on`,`cred_cust_id`,`from_where`) VALUES ('$companynm','$pan_tan_type','$pan_tan','$pan_attach','$gsttreat','$gstin','$gstin_attach','$biladd','$prmcontact','$workph','$dsgntn','$mobileno','0','0','$created_by','$org_id','$prj_id','$subprj_id','$created_on','$last_id','$group_subtype')");
          if (!$main_query) {
            throw new Exception("Ledger Insert Error: " . mysqli_error($con));
          }

          $last_ledgerId = mysqli_insert_id($con);
          $req_no        = "LDGRLNK_" . $last_ledgerId;
          $reqNo_query   = mysqli_query($con, "UPDATE `fin_ledger_linking` SET `req_no`='$req_no' WHERE `id`='$last_ledgerId'");
          if (!$reqNo_query) {
            throw new Exception("Request Number Update Error: " . mysqli_error($con));
          }

          $remark        = "Request Raised";
          $status        = 0;
          $stage_no      = 0;
          $hold_days     = 0;
          $hold_end_date = "0000-00-00";
          $ip_address    = $_SERVER['REMOTE_ADDR'];

          $history_sql = mysqli_query($con, "INSERT INTO `fin_ledger_linking_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`,`group_id`) VALUES ('$last_ledgerId','$reqmsg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$created_on', '$ip_address','1')");
          if (!$history_sql) {
            throw new Exception("Ledger History Insert Error: " . mysqli_error($con));
          }

          $menuurl    = "finance/Ledger_Linking/ledger_linking_approval.php";
          $menuid     = getMenuById($con, $menuurl);
          $dept_id    = getdeptid($con, $created_by);
          $reqamount  = '';
          $table      = 'fin_ledger_linking_history';
          $fieldname  = 'parent_id';
          $refid      = $last_ledgerId;
          $getfield   = "sts_remark";
          $statuscol  = 'status';
          $stage_nm   = "stage";
          $getfld_id  = 'approve_by';
          $group_id_name  = 'group_id';
          $where          = "$fieldname = '$last_ledgerId' ORDER BY `id` DESC LIMIT 1";
          $groupid        = getDbResult($con, $group_id_name, $table, $where);
          $employeeid = getapprover($con, $menuid, $stage_no, $status, $prj_id, $subprj_id, $dept_id, $reqamount, $created_by, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfld_id, $org_id, $group_id_name, $groupid);
          $notmsg     = "Ledger Linking : " . $req_no . " Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending For First Stage Approval ";
          saveNotice($con, $last_ledgerId, "Ledger Linking", '0', $menuurl, $reqamount, $notmsg, $employeeid, $created_by, $created_on);
        }
        // ===========================================
        // End
        //============================================ 

        // Santosh code
        $insqry = "INSERT INTO `creditor_bank_details`(`parent_id`, `subtype`, `subtype_name`, `accunt_type`, `account_no`, `banknm`, `branchnam`, `domtic_ifsc`, `swift_code`, `bnkdtls_attch`, `bhimscrnshot_attch`, `reqmsg`, `created_by`, `creation_on`,`apvl_status`,`stage_no`) VALUES ('$last_id', '$group_subtype', '$subtype_name', '$accunt_type', '$account_no', '$banknm', '$branchnam', '$domtic_ifsc', '$swift_code', '$bnkdtls_attch', '$bhimscrnshot_attch', '$reqmsg', '$created_by', '$creation_on','0','0')";
        $bank_sql = mysqli_query($con, $insqry);
        if (!$bank_sql) {
          throw new Exception("Bank Details Insert Error: " . mysqli_error($con));
        }


        $oth = count($_POST['other_name']);
        for ($i = 0; $i < $oth; $i++) {
          if ($_POST['other_name'][0] != '') {
            $other_name = $_POST['other_name'][$i];

            // Other Attachment
            $other_attach = '';

            if ($_FILES['other_attach']['name'][$i] != '') {
              $file = array(
                'name'     => $_FILES['other_attach']['name'][$i],
                'type'     => $_FILES['other_attach']['type'][$i],
                'tmp_name' => $_FILES['other_attach']['tmp_name'][$i],
                'error'    => $_FILES['other_attach']['error'][$i],
                'size'     => $_FILES['other_attach']['size'][$i]
              );

              $uploadResult = uploadCustomerAttachment(
                $file,
                __DIR__ . '/../customer_attach/other_attach/',
                array('jpg', 'jpeg', 'png', 'pdf')
              );

              if (!$uploadResult['status']) {
                throw new Exception('Other Attachment: ' . $uploadResult['error']);
              }

              $other_attach = $uploadResult['filename'];
              $uploadedFiles[] = __DIR__ . '/../customer_attach/other_attach/' . $other_attach;
            }

            $othins = mysqli_query($con, "INSERT INTO `prj_creditor_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
            if (!$othins) {
              throw new Exception("Other Documents Insert Error: " . mysqli_error($con));
            }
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
        if (!$history_sql) {
          throw new Exception("Bank History Insert Error: " . mysqli_error($con));
        }

        $module_dtls     = "master/creditor/view_crdtr_other.php?id=" . $last_id;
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

        // Activity
        $sub_sub_module2 = "Add Creditor Details";

        echo "<script>alert('Other Creditor Details Added Successfully.')</script>";
        echo "<script>";
        echo "document.location='mng_crdtr_other.php'";
        echo "</script>";
      }
    }

    // =========================
    // Activity
    // =========================
    $module          = "Master Data";
    $sub_module      = "General";
    $sub_sub_module  = "Manage Creditors";
    $sts_dtls        = "Raised"; // put action status details
    $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

    // ================= COMMIT =================
    mysqli_commit($con);
  } catch (Exception $e) {
    mysqli_rollback($con);

    foreach ($uploadedFiles as $uploadedFile) {
      if (file_exists($uploadedFile)) {
        @unlink($uploadedFile);
      }
    }

    echo '<script>
        alert("Error: ' . addslashes($e->getMessage()) . '");
    </script>';
  }
}
// Get prject and subproject 
function getPrjSubprj($con, $empid)
{
  $sql = mysqli_query($con, "SELECT x.org_nm, x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$empid' UNION SELECT x.org_nm, x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '$empid'");
  if ($sql && mysqli_num_rows($sql) > 0) {
    $row = mysqli_fetch_assoc($sql);
    return [$row['org_nm'], $row['prj_id'], $row['subprj_id']];
  }
}
?>
<link href="<?php echo SITE_URL; ?>/basic/master/creditor/css/mng_creditor.css" rel="stylesheet">
<title><?php if (isset($_GET['id'])) {
          echo "Update Creditor Details";
        } else {
          echo "Add Creditor Details";
        } ?> : Suryam Group</title>
<style>
  .star {
    color: red;
  }
</style>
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
                          <span class="star">*</span>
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
                          <!--//<span class="star">*</span>-->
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
                          <span class="star">*</span>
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
                          <span class="star">*</span>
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
                          <span class="star">*</span>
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
                          <span class="star">*</span>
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
                          <span class="star">*</span>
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
                          <span class="star">*</span>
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
                        <li><a href="#bank" data-toggle="tab" id="">Bank Details</a></li>
                      </ul>

                      <!-- Tab panes -->
                      <div class="tab-content">
                        <div class="tab-pane fade in active" id="othrdtls">
                          <div class="othrcontent" style="margin-top: 10px;">
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                              <div class="form-group">
                                <span class="star">*</span>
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
                                <span class="star">*</span>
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
                                <span class="star">*</span>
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
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" style="<?php
                                                                                        if (isset($_GET['id'])) {
                                                                                          if ($fetch->taxprefer == "Taxable") {
                                                                                            echo "display: block;";
                                                                                          }
                                                                                        } else {
                                                                                          echo "display: block;";
                                                                                        }
                                                                                        ?>">
                              <div class="form-group" id="showReason">
                                <span class="star">*</span>
                                <label for="exmrsn">Exemption Reason</label><br>
                                <input type="text" class="form-control" name="exmrsn" id="exmrsn" value="<?php if (isset($_GET['id'])) {
                                                                                                            echo $fetch->exmrsn;
                                                                                                          } ?>" placeholder="Reason for Excluding This Contact From GST" autocomplete="off">
                                <div class="col-md-12" id="errorexmrsn" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 10px;" id="exmrsnmsg"></strong>
                                </div>
                              </div>

                              <div class="form-group" id="showtaxemptn">
                                <span class="star">*</span>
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
                              <span class="star">*</span>
                              <label for="gstin_attach">GSTIN Attachment</label><br>
                              <input type="file" class="form-control" name="gstin_attach" id="gstin_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                              <?php if (isset($_GET['id'])) { ?>
                                <br>
                                <span><a href="../customer_attach/gst_attach/<?php echo $fetch->gstin_attach;  ?>" target="_blank"><?php echo $fetch->gstin_attach;  ?></a></span>

                                <input type="hidden" name="gstin_attach_u" value="<?php if ($fetch->gstin_attach != '') {
                                                                                    echo $fetch->gstin_attach;
                                                                                  } else {
                                                                                    echo ' ';
                                                                                  } ?>" class="form-control">
                              <?php } ?>
                              <span style="font-size:12px;" class="text-primary"> Only jpg, jpeg, png & pdf allowed.
    File size must be less than 3 MB.</span>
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
                              <span class="star">*</span>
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
                              <span class="star">*</span>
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
                              <span class="star">*</span>
                              <label for="pan_attach">Pan/Tan Attachment</label><br>
                              <input type="file" class="form-control" name="pan_attach" id="pan_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                              <?php if (isset($_GET['id'])) { ?>
                                <br>
                                <span><a href="../customer_attach/pan_attach/<?php echo $fetch->pan_attach;  ?>" target="_blank"><?php echo $fetch->pan_attach;  ?></a></span>
                                <input type="hidden" name="pan_attach_u" value="<?php if ($fetch->pan_attach != '') {
                                                                                  echo $fetch->pan_attach;
                                                                                } else {
                                                                                  echo ' ';
                                                                                } ?>" class="form-control">
                              <?php } ?>
                              <span style="font-size:12px;" class="text-primary"> Only jpg, jpeg, png & pdf allowed.
    File size must be less than 3 MB.</span>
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
                                  <input type="file" class="form-control" name="other_attach[]" id="other_attach" placeholder="Mention GSTIN/UIN" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                                  <?php if (isset($_GET['id'])) { ?>
                                    <br>
                                    <span><a href="../customer_attach/other_attach/<?php echo $fetch->doc_attach;  ?>" target="_blank"><?php echo $fetch->doc_attach;  ?></a></span>
                                    <input type="hidden" name="other_attach" value="<?php if ($fetch->doc_attach != '') {
                                                                                      echo $fetch->doc_attach;
                                                                                    } else {
                                                                                      echo ' ';
                                                                                    } ?>" class="form-control">
                                  <?php } ?>
                                  <span style="font-size:12px;" class="text-primary"> Only jpg, jpeg, png & pdf allowed.
    File size must be less than 3 MB.</span>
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
                                      <span><a href="../customer_attach/other_attach/<?php echo  $fthother->doc_attach;  ?>" target="_blank"><?php echo  $fthother->doc_attach;  ?></a></span>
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
                                    <span class="star">*</span>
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
                                    <span class="star">*</span>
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
                                      <option value="Laos">Laos</option>
                                      <option value="Singapore">Singapore</option>
                                    </select>
                                    <div class="col-md-12" id="errorbilcntry" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="bilcntrynmsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <span class="star">*</span>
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
                                    <span class="star">*</span>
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
                                    <span class="star">*</span>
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
                                    <span class="star">*</span>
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
                                    <span class="star">*</span>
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
                                    <span class="star">*</span>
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
                                    <span class="star">*</span>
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
                                      <option value="Laos">Laos</option>
                                      <option value="Singapore">Singapore</option>
                                    </select>
                                    <div class="col-md-12" id="errorshpcntry" style="display:none;" align="center">
                                      <strong style="color:red;font-size: 10px;" id="shpcntrymsg"></strong>
                                    </div>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <span class="star">*</span>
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
                                    <span class="star">*</span>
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
                                    <span class="star">*</span>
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
                                    <span class="star">*</span>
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
                                    <span class="star">*</span>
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
                        <!-- Santosh Code -->
                        <div class="tab-pane fade in" id="bank">
                          <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <span class="star">*</span>
                              <label for="accunt_type">Account Type</label>
                              <div id="accunt_typediv">
                                <select class="form-control" name="accunt_type" id="accunt_type">
                                  <option value="">-- Select Account Type --</option>
                                  <option value="Domestic">Domestic</option>
                                  <option value="International">International</option>
                                </select>
                              </div>
                              <div class="col-md-12" id="erroraccunt_type" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="accunt_typemsg"></strong>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group imgDiv">
                              <span class="star">*</span>
                              <label for="bnkdtls_attch">Bank Details</label>
                              <input type="file" name="bnkdtls_attch" id="bnkdtls_attch" class="form-control attmt" autocomplete="off" accept=".jpg, .jpeg, .png">
                              <span style="font-size:12px;" class="text-primary">(Upload
                                passbook and cheque
                                book front page )Only JPG,JPEG,PNG Image
                                allowed.File size must be less than 3 MB.</span>
                              <div class="col-md-12" id="errorbnkdtls_attch" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="bnkdtls_attchmsg"></strong>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group imgDiv">
                              <span class="star">*</span>
                              <label for="bhimscrnshot_attch">Bhim Screenshot</label>
                              <input type="file" name="bhimscrnshot_attch" id="bhimscrnshot_attch" class="form-control attmt" autocomplete="off" accept=".jpg, .jpeg, .png">
                              <span style="font-size:10px;" class="text-primary">Only
                                JPG,JPEG,PNG Image allowed.File size must be less than 3 MB.</span>
                              <div class="col-md-12" id="errorbhimscrnshot_attch" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="bhimscrnshot_attchmsg"></strong>
                              </div>
                            </div>
                          </div>
                          <!-- Domestic Bank Details -->

                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="domesticdtls">
                            <div class="form-row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <span class="star">*</span>
                                  <label for="domtic_account_no">Account
                                    Number</label>
                                  <input type="password" style="display:none">
                                  <input type="password" class="form-control numbr" name="domtic_account_no" id="domtic_account_no" placeholder="Enter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                                </div>
                                <div class="col-md-12" id="errordomtic_account_no" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="domtic_account_nomsg"></strong>
                                </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <span class="star">*</span>
                                  <label for="reenter_account_no">Re enter Account
                                    Number</label>
                                  <input type="text" class="form-control numbr" name="reenter_account_no" id="reenter_account_no" placeholder="ReEnter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                                </div>
                                <div class="col-md-12" id="errorreenter_account_no" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="reenter_account_nomsg"></strong>
                                </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <span class="star">*</span>
                                  <label for="domtic_banknm">Bank Name</label>
                                  <input type="text" class="form-control alphbt" name="domtic_banknm" id="domtic_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" autocomplete="off">
                                </div>
                                <div class="col-md-12" id="errordomtic_banknm" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="domtic_banknmmsg"></strong>
                                </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <span class="star">*</span>
                                  <label for="domtic_branchnam">Branch Name</label>
                                  <input type="text" class="form-control" name="domtic_branchnam" id="domtic_branchnam" placeholder="Enter Branch Name" autocomplete="off">
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12" id="errordomtic_branchnam" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="domtic_branchnammsg"></strong>
                                </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="ifscdtls">
                                <div class="form-group">
                                  <span class="star">*</span>
                                  <label for="domtic_ifsc">IFSC Code</label>
                                  <input type="text" class="form-control" name="domtic_ifsc" id="domtic_ifsc" placeholder="Enter IFSC Code" maxlength="11" autocomplete="off">
                                </div>
                                <div class="col-md-12" id="errordomtic_ifsc" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="domtic_ifscmsg"></strong>
                                </div>
                              </div>
                            </div>
                          </div>
                          <!--  -->
                          <!--  -->
                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="internationaldtls">
                            <div class="form-row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <span class="star">*</span>
                                  <label for="intrntnal_account_no">Account
                                    Number</label>
                                  <input type="password" class="form-control numbr" name="intrntnal_account_no" id="intrntnal_account_no" placeholder="Enter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                                </div>
                                <div class="col-lg-12" id="errorintrntnal_account_no" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="intrntnal_account_nomsg"></strong>
                                </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <span class="star">*</span>
                                  <label for="reenter_intrnal_account_no">Re enter
                                    Account Number</label>
                                  <input type="text" class="form-control numbr" name="reenter_intrnal_account_no" id="reenter_intrnal_account_no" placeholder="ReEnter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                                </div>
                                <div class="col-md-12" id="errorreenter_intrnal_account_no" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="reenter_intrnal_account_nomsg"></strong>
                                </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <span class="star">*</span>
                                  <label for="intrntnal_banknm">Bank Name</label>
                                  <input type="text" class="form-control alphbt" name="intrntnal_banknm" id="intrntnal_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" autocomplete="off">
                                </div>
                                <div class="col-md-12" id="errorintrntnal_banknm" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="intrntnal_banknmmsg"></strong>
                                </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <span class="star">*</span>
                                  <label for="intrntnal_branchnam">Branch Name</label>
                                  <input type="text" class="form-control" name="intrntnal_branchnam" id="intrntnal_branchnam" placeholder="Enter Branch Name" autocomplete="off">
                                </div>
                                <div class="col-md-12" id="errorintrntnal_branchnam" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="intrntnal_branchnammsg"></strong>
                                </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="swift_codedtls">
                                <div class="form-group">
                                  <span class="star">*</span>
                                  <label for="swift_code">SWIFT Code</label>
                                  <input type="text" class="form-control" name="swift_code" id="swift_code" placeholder="Enter SWIFT Code" autocomplete="off" maxlength='11'>
                                </div>
                                <div class="col-md-12" id="errorswift_code" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 12px;" id="swift_codemsg"></strong>
                                </div>
                              </div>
                            </div>
                          </div>
                          <!--  -->
                          <!--  -->
                          <!-- <div class="col-lg-12"> -->
                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <span class="star">*</span>
                              <label for="reqmsg">Message/Remarks</label>
                              <textarea class="form-control" name="reqmsg" id="reqmsg" rows="3" placeholder="Any Remarks or Message" autocomplete="off" style="resize: none;"></textarea>
                              <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="reqmsgmsg"></strong>
                              </div>
                            </div>
                          </div>
                          <!-- </div> -->
                          <!--  -->
                          <!--  -->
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
<script src="<?php echo SITE_URL; ?>/basic/master/creditor/js/common_file_validation.js"></script>

<script>
  // Santosh code
  $(document).ready(function() {
    $("#domesticdtls, #internationaldtls").hide();

    $("#accunt_type").change(function() {
      var accunt_type = $(this).val();

      $("#domesticdtls, #internationaldtls").hide();

      if (accunt_type === "Domestic") {
        $("#domesticdtls").show();
      } else if (accunt_type === "International") {
        $("#internationaldtls").show();
      }
    });
  });
  // Santosh code
  $(document).ready(function() {
    var acunt_num = false;
    $("#intrntnal_account_no,#domtic_account_no").keyup(function() {

      var account_numbr = $(this).val().trim();

      if (account_numbr != '') {
        $.ajax({
          url: 'get_account_no.php',
          type: 'POST',
          data: {
            action: "check_accuntno",
            account_numbr: account_numbr
          },
          success: function(response) {
            if (response == 1) {
              acunt_num = false;
              $("#domtic_account_nomsg,#intrntnal_account_nomsg").html(
                "! Sorry.. Account Number Not Available");

              $("#errordomtic_account_no,#errorintrntnal_account_no").show()
                .delay(6000).fadeOut();
              $('#cstmrsbmt').prop('disabled', true);
            } else if (response == 0) {
              acunt_num = true;
              $('#cstmrsbmt').prop('disabled', false);
              $("#errordomtic_account_no,#errorintrntnal_account_no").hide();

            }

          }

        });

      } else {

        $("#intrntnal_account_no,#domtic_account_no").val('');

      }

    });

  });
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
      var regex_tan = /^[A-Z]{4}\d{5}[A-Z]{1}$/;
      //var regex_tan = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;
      var skipPanTan = (gsttreat.toLowerCase() === "overseas"); // Skip PAN/TAN validation if GST Treatment is Overseas
      var supplyplace = $("#supplyplace").val();
      var exmrsn = $("#exmrsn").val();
      var bilattn = $("#bilattn").val();
      var bilcntry = $("#bilcntry").val();
      var biladd = $("#biladd").val();
      var bilcity = $("#bilcity").val();
      var bilstate = $("#bilstate").val();
      var bilzip = $("#bilzip").val();
      var isValidIndiaZip = /^[1-9][0-9]{5}$/;
      var isValidUniversalZip = /^[A-Za-z0-9\s\-]{3,10}$/;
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
      //var tan_val = $("#tan").val();
      var gstin_attach = $("#gstin_attach").val();
      var pan_attach = $("#pan_attach").val();
      var other_name = $("#other_name").val();
      var other_attach = $('#other_attach').val();
      // Santosh code
      //BANK 
      var accunt_type = $("#accunt_type").val();
      var domtic_account_no = $("#domtic_account_no").val();
      var domtic_banknm = $("#domtic_banknm").val();
      var domtic_branchnam = $("#domtic_branchnam").val();
      var domtic_ifsc = $("#domtic_ifsc").val();
      var intrntnal_account_no = $("#intrntnal_account_no").val();
      var intrntnal_banknm = $("#intrntnal_banknm").val();
      var intrntnal_branchnam = $("#intrntnal_branchnam").val();
      var swift_code = $("#swift_code").val();
      var bnkdtls_attch = $("#bnkdtls_attch").val();
      var bhimscrnshot_attch = $("#bhimscrnshot_attch").val();
      var reqmsg = $("#reqmsg").val();
      var domtic_reaccount_no = $("#reenter_account_no").val();
      var intrntnal_reaccount_no = $("#reenter_intrnal_account_no").val();

      // Attachment extension and size validation


     

// Checking for Blank Fields.
// Tumhara existing if...else if validation yahan se continue hoga.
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
        //} else if (getradiopantanval == '0' && pan_val == '') {
      }
      else if (!validateAttachment('gstin_attach','GSTIN Document',['jpg', 'jpeg', 'png', 'pdf'],3)) {
        return false;
      }
       else if (!skipPanTan && getradiopantanval == '0' && pan_val == '') {
        $("#panmsg").html("!Mention the PAN");
        $("#errorpan").show().delay(6000).fadeOut();
        $('#pan').css("border", "1px solid #ec1313");
        $('#pan').focus();
        return false;
        //} else if (getradiopantanval == '0' && !regex.test(pan_val)) {
      } else if (!skipPanTan && getradiopantanval == '0' && !regex.test(pan_val)) {
        $("#panmsg").html("!Incorrect PAN");
        $("#errorpan").show().delay(6000).fadeOut();
        $('#pan').css("border", "1px solid #ec1313");
        $('#pan').focus();
        return false;
        //} else if (getradiopantanval != '0' && tan == '') {
      } else if (!skipPanTan && getradiopantanval != '0' && tan == '') {
        $("#tanmsg").html("!Mention the TAN");
        $("#errortan").show().delay(6000).fadeOut();
        $('#tan').css("border", "1px solid #ec1313");
        $('#tan').focus();
        return false;
        //} else if (getradiopantanval != '0' && !regex_tan.test(tan)) {
      } else if (!skipPanTan && getradiopantanval != '0' && !regex_tan.test(tan)) {
        $("#tanmsg").html("!Incorrect TAN");
        $("#errortan").show().delay(6000).fadeOut();
        $('#tan').css("border", "1px solid #ec1313");
        $('#tan').focus();
        return false;
        //} else if (getradioval == '1' && pan_attach == '') {
      } else if (!skipPanTan && getradioval == '1' && pan_attach == '') {
        $("#pan_tan_attachmsg").html("! Please upload Pan/Tan attachment file");
        $("#errorpan_attach").show().delay(6000).fadeOut();
        $('#pan_attach').css("border", "1px solid #ec1313");
        $('#pan_attach').focus();
        return false;
        /* } else if (other_name == '') {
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
          return false; */
      }
      else if (!validateAttachment('pan_attach','PAN/TAN Document',['jpg', 'jpeg', 'png', 'pdf'],3)) {
        return false;
      }
      else if (!validateOtherAttachments(3)) {
        return false;
      }
      else if (bilattn == '') {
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
      } else if (bilcntry === "India" && !isValidIndiaZip.test(bilzip)) {
        $("#bilzipmsg").html("!Enter a valid 6-digit Indian PIN code");
        $("#errorbilzip").show().delay(6000).fadeOut();
        $('#bilzip').css("border", "1px solid #ec1313").focus();
        return false;
      } else if (bilcntry !== "India" && !isValidUniversalZip.test(bilzip)) {
        $("#bilzipmsg").html("!Enter a valid ZIP/Postal Code");
        $("#errorbilzip").show().delay(6000).fadeOut();
        $('#bilzip').css("border", "1px solid #ec1313").focus();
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
        $("#shpzipmsg").html("!Mention The Zip Code");
        $("#errorshpzip").show().delay(6000).fadeOut();
        $('#shpzip').css("border", "1px solid #ec1313");
        $('#shpzip').focus();
        return false;
      } else if (shpcntry === "India" && !isValidIndiaZip.test(shpzip)) {
        $("#shpzipmsg").html("!Enter a valid 6-digit Indian PIN code");
        $("#errorshpzip").show().delay(6000).fadeOut();
        $('#shpzip').css("border", "1px solid #ec1313").focus();
        return false;
      } else if (shpcntry !== "India" && !isValidUniversalZip.test(shpzip)) {
        $("#shpzipmsg").html("!Enter a valid ZIP/Postal Code");
        $("#errorshpzip").show().delay(6000).fadeOut();
        $('#shpzip').css("border", "1px solid #ec1313").focus();
        return false;
      } else if (shpphone == '') {
        $("#shpphonemsg").html("!Mention The Shipping Attention");
        $("#errorshpphone").show().delay(6000).fadeOut();
        $('#shpphone').css("border", "1px solid #ec1313");
        $('#shpphone').focus();
        return false;
      }
      // BANK Santosh Code
      else if (accunt_type == '') {
        $('#bilattn,#billcntry,#billadd,#bilcity,#billstate, #bilphone,#shpattn,#shppcntry, #shppadd, #shpcity, #shppstate, #shpzip, #shpphone')
          .css("border", "1px solid #D3D3D3");
        alert("Please Move to next Tab!");
        $('#accunt_typemsg').html("Select The Account Type !");
        $('#erroraccunt_type').show().delay(6000).fadeOut();
        $('#accunt_typediv').focus();
        return false;
      } else if (bnkdtls_attch == '') {
        $('#bnkdtls_attchmsg').html("Provide Bank Details Attachment !");
        $('#errorbnkdtls_attch').show().delay(6000).fadeOut();
        $('#bnkdtls_attch').focus();
        return false;
      }
       else if (!validateAttachment('bnkdtls_attch','Bank Details Attachment',['jpg', 'jpeg', 'png'],3)) {
        return false;
      }
      else if (bhimscrnshot_attch == '') {
        $('#bhimscrnshot_attchmsg').html("Provide Bhim Screenshot Attachment !");
        $('#errorbhimscrnshot_attch').show().delay(6000).fadeOut();
        $('#bhimscrnshot_attch').focus();
        return false;
      }
      else if (!validateAttachment('bhimscrnshot_attch','BHIM Screenshot',['jpg', 'jpeg', 'png'],3)) {
        return false;
      } else if (accunt_type == 'Domestic' && domtic_account_no == '') {
        $('#domtic_account_nomsg').html("Enter The Account Number !");
        $('#errordomtic_account_no').show().delay(6000).fadeOut();
        $('#domtic_account_no').focus();
        return false;
      } else if (accunt_type == 'Domestic' && domtic_account_no.length < 9) {
        $('#domtic_account_nomsg').html("Account number must be at least 9 digits long.");
        $('#errordomtic_account_no').show().delay(6000).fadeOut();
        $('#domtic_account_no').focus();
        return false;
      } else if (accunt_type == 'Domestic' && domtic_reaccount_no == '') {
        $('#reenter_account_nomsg').html("Enter The Account Number !");
        $('#errorreenter_account_no').show().delay(6000).fadeOut();
        $('#reenter_account_no').focus();
        return false;
      } else if (domtic_reaccount_no != domtic_account_no) {
        $('#reenter_account_nomsg').html(
          "Account number and Re-enter account number dose not match !");
        $('#errorreenter_account_no').show().delay(6000).fadeOut();
        $('#reenter_account_no').focus();
        return false;
      } else if (accunt_type == 'Domestic' && domtic_banknm == '') {
        $('#domtic_banknmmsg').html("Enter The Bank Name !");
        $('#errordomtic_banknm').show().delay(6000).fadeOut();
        $('#domtic_banknm').focus();
        return false;
      } else if (accunt_type == 'Domestic' && domtic_branchnam == '') {
        $('#domtic_branchnammsg').html("Enter The Branch Name !");
        $('#errordomtic_branchnam').show().delay(6000).fadeOut();
        $('#domtic_branchnam').focus();
        return false;
      } else if (accunt_type == 'Domestic' && domtic_ifsc == '') {
        $('#domtic_ifscmsg').html("Enter The IFSC Code !");
        $('#errordomtic_ifsc').show().delay(6000).fadeOut();
        $('#domtic_ifsc').focus();
        return false;
      } else if (accunt_type == 'Domestic' && domtic_ifsc != '') {
        let ifsc = domtic_ifsc.toUpperCase().trim();
        $('#domtic_ifsc').val(ifsc);
        const isValid = /^[A-Z]{4}0[A-Z0-9]{6}$/.test(ifsc);

        if (!isValid) {
          $('#domtic_ifscmsg').html("Enter a valid IFSC Code!");
          $('#errordomtic_ifsc').show().delay(6000).fadeOut();
          $('#domtic_ifsc').focus();
          return false;
        } else if (reqmsg == '') {
          $('#reqmsgmsg').html("Enter Message Or Remarks !");
          $('#errorreqmsg').show().delay(6000).fadeOut();
          $('#reqmsg').focus();
          return false;
        } else {
          return true;
        }
      } else if (accunt_type == 'International' && intrntnal_account_no == '') {
        $('#intrntnal_account_nomsg').html("Enter The Account Number !");
        $('#errorintrntnal_account_no').show().delay(6000).fadeOut();
        $('#intrntnal_account_no').focus();
        return false;
      } else if (accunt_type == 'International' && intrntnal_account_no.length < 9) {
        $('#intrntnal_account_nomsg').html("Account number must be at least 9 digits long.");
        $('#errorintrntnal_account_no').show().delay(6000).fadeOut();
        $('#intrntnal_account_no').focus();
        return false;
      } else if (accunt_type == 'International' && intrntnal_reaccount_no == '') {
        $('#reenter_intrnal_account_nomsg').html("Enter The Account Number !");
        $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
        $('#reenter_intrnal_account_no').focus();
        return false;
      } else if (intrntnal_reaccount_no != intrntnal_account_no) {
        $('#reenter_intrnal_account_nomsg').html(
          "Account number and Re-enter account number dose not match !");
        $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
        $('#reenter_intrnal_account_no').focus();
        return false;
      } else if (accunt_type == 'International' && intrntnal_banknm == '') {
        $('#intrntnal_banknmmsg').html("Enter The Bank Name !");
        $('#errorintrntnal_banknm').show().delay(6000).fadeOut();
        $('#intrntnal_banknm').focus();
        return false;
      } else if (accunt_type == 'International' && intrntnal_branchnam == '') {
        $('#intrntnal_branchnammsg').html("Enter The Branch Name !");
        $('#errorintrntnal_branchnam').show().delay(6000).fadeOut();
        $('#intrntnal_branchnam').focus();
        return false;
      } else if (accunt_type == 'International' && swift_code == '') {
        $('#swift_codemsg').html("Enter The SWIFT Code !");
        $('#errorswift_code').show().delay(6000).fadeOut();
        $('#swift_code').focus();
        return false;
      } else if (accunt_type == 'International' && swift_code !== '') {
        let swift = swift_code.toUpperCase().trim();
        $('#swift_code').val(swift);
        const isValid = /^[A-Z]{4}[A-Z]{2}[A-Z0-9]{2}([A-Z0-9]{3})?$/.test(swift);

        if (!isValid) {
          $('#swift_codemsg').html("Enter a valid SWIFT Code!");
          $('#errorswift_code').show().delay(6000).fadeOut();
          $('#swift_code').focus();
          return false;
        } else if (reqmsg == '') {
          $('#reqmsgmsg').html("Enter Message Or Remarks !");
          $('#errorreqmsg').show().delay(6000).fadeOut();
          $('#reqmsg').focus();
          return false;
        } else {
          return true;
        }
      } else if (reqmsg == '') {
        $('#reqmsgmsg').html("Enter Message Or Remarks !");
        $('#errorreqmsg').show().delay(6000).fadeOut();
        $('#reqmsg').focus();
        return false;
      } 
      else {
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
<script>
  $(document).ready(function() { //allow only number
    $('.numbr').each(function() {
      $(this).keyup(function() {
        this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');
      });
    });
  });

  // santosh
  $('.attmt').on('change', function() {
    const file = this.files[0];

    if (!file) return;

    const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    const fileName = file.name.toLowerCase();
    const validExtensions = ['.jpg', '.jpeg', '.png'];

    const isValidType = validTypes.includes(file.type);
    const isValidExtension = validExtensions.some(ext => fileName.endsWith(ext));

    if (!isValidType || !isValidExtension) {
      alert('Only JPG, JPEG, and PNG files are allowed.');

      $(this).val(''); // reset input
    }
  });
</script>