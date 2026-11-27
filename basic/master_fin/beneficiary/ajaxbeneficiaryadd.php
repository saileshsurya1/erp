<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  
  ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

  include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
  include_once('../../workflownotif.php'); //-for noftification
  if(isset($_POST['subtype'])) // Add query
  {
    $subtype = mysqli_real_escape_string($con, $_POST['subtype']);
    $beneficiary_nm = mysqli_real_escape_string($con, $_POST['beneficiary_nm']);
    $accunt_type = mysqli_real_escape_string($con, $_POST['accunt_type']);
    $domtic_ifsc = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
    $swift_code = mysqli_real_escape_string($con, $_POST['swift_code']);
    if($accunt_type == 'Domestic'){
      $account_no = mysqli_real_escape_string($con, $_POST['domtic_account_no']);
      $banknm = mysqli_real_escape_string($con, $_POST['domtic_banknm']);
      $branchnam = mysqli_real_escape_string($con, $_POST['domtic_branchnam']);
      $domtic_ifsc = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
      $swift_code = '';

    }else{
      $account_no = mysqli_real_escape_string($con, $_POST['intrntnal_account_no']);
      $banknm = mysqli_real_escape_string($con, $_POST['intrntnal_banknm']);
      $branchnam = mysqli_real_escape_string($con, $_POST['intrntnal_branchnam']);
      $domtic_ifsc = '';
      $swift_code = mysqli_real_escape_string($con, $_POST['swift_code']);
    }
     // === Helper Function to fetch PAN ===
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
          case 'prj_optr_master':
            $row1 = mysqli_fetch_object(mysqli_query($con, "SELECT operatorid FROM prj_optr_master WHERE id = '$id'"));
            $operatorid = !empty($row1->operatorid) ? $row1->operatorid : '';
            $row = mysqli_fetch_object(mysqli_query($con, "SELECT pan FROM prj_optr_bankdetails WHERE optrid = '$operatorid'"));
            $pan = !empty($row->pan) ? $row->pan : '';
            break;
        }
        return $pan;
      }
      // === Step 1: Get subtype details of new request ===
      $dupQry = mysqli_query($con,"SELECT * FROM fin_beneficiary_accuntdtls WHERE account_no='$account_no' AND subtype='$subtype' AND beneficiary_nm='$beneficiary_nm' AND apvl_status !='6'");
      if (mysqli_num_rows($dupQry) > 0) {
        echo json_encode([
                'success' => false,
                'errormsg' => "Same beneficiary with this account number already exists"
            ]);
        exit;
        
      }
      $detailsQry = mysqli_query($con, "SELECT * FROM fin_grouping_subtype WHERE id = '{$subtype}'");
      $fthdDeQry  = mysqli_fetch_object($detailsQry);
      
      // === Step 2: If employee only check duplicate account ===
      if ($fthdDeQry->lnkwith == 'mstr_emp') {
        $q = "SELECT * FROM fin_beneficiary_accuntdtls 
              WHERE account_no='$account_no' AND subtype='$subtype' AND apvl_status != '6'";
        $exists = mysqli_query($con, $q);
        $allowReuse = true; // assume allowed by default
        while ($existRow = mysqli_fetch_object($exists)) {
            // Check if beneficiary is an employee and their status
            $empRow = mysqli_fetch_object(mysqli_query($con, "SELECT status FROM mstr_emp WHERE id='{$existRow->beneficiary_nm}'"));
            if ($empRow && $empRow->status == 1) {
                // Active employee already has this account block
                $allowReuse = false;
                break;
            }
            // If status = 0 (resigned), continue allowing
        }
        if (!$allowReuse) {
            echo json_encode([
                'success' => false,
                'errormsg' => "Account already exists with an active employee!"
            ]);
            exit;
            
        }
      } else {
        // === Step 3: Fetch new PAN ===
        $new_pan = getPan($fthdDeQry->lnkwith, $beneficiary_nm, $con);
    
        // === Step 4: If same account exists, validate PAN ===
        $existingAcc = mysqli_query($con, "SELECT * FROM fin_beneficiary_accuntdtls WHERE account_no = '$account_no' AND apvl_status !='6'");
        if (mysqli_num_rows($existingAcc) > 0) {
          $existRow     = mysqli_fetch_object($existingAcc);
          $existSubtype = $existRow->subtype;
          $existBenefNm = $existRow->beneficiary_nm;
    
          // Get old PAN
          $subtypeQry = mysqli_query($con, "SELECT * FROM fin_grouping_subtype WHERE id = '{$existSubtype}'");
          $subObj     = mysqli_fetch_object($subtypeQry);
          $old_pan    = getPan($subObj->lnkwith, $existBenefNm, $con);
    
          // === Step 5: Compare PANs ===
          if(empty($old_pan) || empty($new_pan)) {
            echo json_encode([
                'success' => false,
                'errormsg' => "PAN numbers are missing. Please update PAN.!"
            ]);
            exit;
          }else if ($old_pan !== $new_pan) {
            echo json_encode([
                'success' => false,
                'errormsg' => "Account already exists with different PAN number!"
            ]);
            exit;
          }
          
        }
      }
    //////////////////////////Passbook Details Attachment/////////////////////////////
    if($_FILES['bnkdtls_attch']['name'] !='' && !empty($_FILES['bnkdtls_attch']['name'])){

    $bnkfile = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $bnkext = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $bnkdtls_attch = $bnkfile.'-'.time().'.'.$bnkext;
    move_uploaded_file($_FILES["bnkdtls_attch"]["tmp_name"], 'images/bnkdtls_attch/'.$bnkdtls_attch);
    }  else{
      $bnkdtls_attch="";
    }

    //////////////////////////Bhim Screenshot Attachment/////////////////////////////
    if($_FILES['bhimscrnshot_attch']['name']!= '' && !empty($_FILES['bhimscrnshot_attch']['name'])){
      $bhim_file = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $bhim_ext = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $bhimscrnshot_attch = $bhim_file.'-'.time().'.'.$bhim_ext;
      move_uploaded_file($_FILES["bhimscrnshot_attch"]["tmp_name"], 'images/bhimscreenshot_attch/'.$bhimscrnshot_attch);
    }else{
        $bhimscrnshot_attch="";
    }

    //////////////////////////Cheque book Attachment/////////////////////////////
    if (isset($_FILES['chqbook_attch']) && $_FILES['chqbook_attch']['error'] == 0) {
        $chqbook_file = pathinfo($_FILES['chqbook_attch']['name'], PATHINFO_FILENAME);
        $chqbook_ext  = pathinfo($_FILES['chqbook_attch']['name'], PATHINFO_EXTENSION);
        $chqbook_attch_dtls = $chqbook_file . '-' . time() . '.' . $chqbook_ext;
        move_uploaded_file($_FILES["chqbook_attch"]["tmp_name"], 'images/chqbook_attachmnt/' . $chqbook_attch_dtls);

        $verifyStatus = mysqli_real_escape_string($con, $_POST['apiAttachVerifi']);
        $verifyReason = mysqli_real_escape_string($con, $_POST['apiAttachVerifiMsg']);
    } else {
        $chqbook_attch_dtls = '';
        $verifyStatus       = '';
        $verifyReason       = '';
    }

    $result = mysqli_query($con,"SELECT * FROM `fin_beneficiary_accuntdtls`  WHERE account_no = '$account_no' AND apvl_status !='6'");
      $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
      $created_byid = $_SESSION['ERP_SESS_ID'];
      $creation_on = date('Y-m-d');
      $insqry = mysqli_query($con, "INSERT INTO `fin_beneficiary_accuntdtls`(`subtype`, `beneficiary_nm`, `accunt_type`, `account_no`, `banknm`, `branchnam`, `domtic_ifsc`, `swift_code`, `bnkdtls_attch`, `bhimscrnshot_attch`, `reqmsg`, `created_by`, `creation_on`,`apvl_status`,`stage_no`,`chqbook_attch`, `verifyStatus`, `verifyReason`) VALUES ('$subtype', '$beneficiary_nm', '$accunt_type', '$account_no', '$banknm', '$branchnam', '$domtic_ifsc', '$swift_code', '$bnkdtls_attch', '$bhimscrnshot_attch', '$reqmsg', '$created_byid', '$creation_on','0','0','$chqbook_attch_dtls', '$verifyStatus', '$verifyReason')");
      $last_id = mysqli_insert_id($con);
      if ($insqry) {
        $message = $account_no." Added Successfully";
        $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
        $created_at = date('Y-m-d H:i:s');
        $created_time = date('H:i:s');
        $sessionid=$_SESSION['ERP_SESS_ID'];
        $query1 = mysqli_query($con, "INSERT INTO `fin_beneficiary_accunt_apvl` (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`,`ip_address`,`created_at`,`created_time`,`created_by`, `remarks`,`act_status`, `updated_on`)VALUES('$last_id','0', '$sessionid', 'Not Available','$message', '$ip_address', '$created_at','$created_time','$sessionid','Raised','0','$created_at')");
          if($query1){
            //=========Work Flow Notification============
            $stage_no = 0;
            $apvl_status = 0;
            $page_url = "master_fin/beneficiary/beneficiary_acuntlist.php";
            $employeeid = getapprover($con, $menuid, $stage_no, $apvl_status, '', '', $deptid, '',$sessionid);
            $notificationmsg = "New Beneficiary Account- " .$account_no. " is Created  by :  " . $empfull_name . " and pending for Approval in your side. "; 
            sendWfnotification($con,$notificationmsg,$last_id,"Beneficiary", '', '',$employeeid,$page_url,$sessionid);
            //=========Work Flow Notification============
            //echo "<script>alert('Beneficiary Account Added Successfully.');window.location.replace('beneficiary_acuntlist.php');</script>";
            $result = mysqli_query($con,"SELECT * FROM `fin_beneficiary_accuntdtls`  WHERE id = '".$last_id."'");
            $beni = mysqli_fetch_object($result);
            if($accunt_type == 'Domestic'){
              $domtic_ifsc = $beni->domtic_ifsc;
            }else{
              $domtic_ifsc = $beni->swift_code;
            }
            $data = array(
                'success' => true,
                'subtype' => $beni->subtype,
                'beneficiaryid' => $beni->beneficiary_nm,
                'beneficiaryaccountno' => $beni->account_no,
                'beneficiaryifsc' => $domtic_ifsc,
                'bankname' => $beni->banknm
            );

            // Output JSON response
            header('Content-Type: application/json');
            echo json_encode($data);
          }
      }

      else {
        $errormsg = "Unable To Add Details";
      }
    
  }
?>
