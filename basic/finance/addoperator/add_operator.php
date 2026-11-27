<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once('operatorajax.php');
include_once("../../erp_reports/all_activity/function.php");
?>
<?php
error_reporting(0);
$sesuserid = $_SESSION['ERP_SESS_ID'];
$currdate = date('Ymd');
$ip_addrs = $_SERVER['REMOTE_ADDR'];
#Code to Add the Operator
if (isset($_POST['sbmtbtn'])) {
    # Basic Information
    $optrname     = mysqli_real_escape_string($con, strtoupper($_POST['txtoptrname']));
    $fathername   = mysqli_real_escape_string($con, strtoupper($_POST['txtfathername']));
    $optrdob      = mysqli_real_escape_string($con, date('Y-m-d', strtotime($_POST['txtdob'])));
    $optrcontno   = mysqli_real_escape_string($con, $_POST['txtcontno']);
    $optraddrs    = mysqli_real_escape_string($con, ucwords($_POST['txtaddrs']));
    $optrmsg      = mysqli_real_escape_string($con, $_POST['txtmsg']);
    # Project Information with organisation
    $orgid        = mysqli_real_escape_string($con, $_POST['org']);
    $projname     = mysqli_real_escape_string($con, $_POST['selprojname']);
    $project_name = mysqli_real_escape_string($con, $_POST['hidprjname']);
    $subprjname   = mysqli_real_escape_string($con, $_POST['selsubprj']);
    $sub_prj_name = mysqli_real_escape_string($con, $_POST['hidsbprjname']);

    $state         = mysqli_real_escape_string($con, $_POST['selstate']);
    $dist          = mysqli_real_escape_string($con, $_POST['seldist']);
    $block         = mysqli_real_escape_string($con, ucwords($_POST['selblock']));
    $gp            = mysqli_real_escape_string($con, strtoupper($_POST['selgp']));
    $village       = mysqli_real_escape_string($con, strtoupper($_POST['selvillage']));
    $habitatnameid = mysqli_real_escape_string($con, $_POST['selhabitat']);
    $arrHabitat    = explode("#", $habitatnameid);
    $habitat       = $arrHabitat[0];

    $unitid       = mysqli_real_escape_string($con, $_POST['txtunit']);
    $unithandover = mysqli_real_escape_string($con, $_POST['txtunithandover']);
    $unitassgn    = mysqli_real_escape_string($con, $_POST['txtunitassgn']);
    $fromdate     = mysqli_real_escape_string($con, date('Y-m-d', strtotime($_POST['txtfromdt'])));
    $todate       = mysqli_real_escape_string($con, date('Y-m-d', strtotime($_POST['txttodt'])));
    // File Uploads
    $upload_dir    = "../images/operatorpayment/";
    $agrmnt_files  = $attachment_files = [];
    $agrmnt_errors = $attachment_errors = [];
    handleFileUploads('txtagrmnt', $upload_dir, $agrmnt_files, $agrmnt_errors);
    handleFileUploads('txtattachment', $upload_dir, $attachment_files, $attachment_errors);
    $agrmnt_paths     = implode(",", $agrmnt_files);
    $attachment_paths = implode(",", $attachment_files);

    $bnkdtls_file = $bhimscreenshot_file = "";
    $bnkdtls_error = $bhimscreenshot_error = "";
    handleSingleFileUpload('bnkdtls_attch', $upload_dir, $bnkdtls_file, $bnkdtls_error);
    handleSingleFileUpload('bhimscrnshot_attch', $upload_dir, $bhimscreenshot_file, $bhimscreenshot_error);

    # Bank Information
    $paymode  = mysqli_real_escape_string($con, $_POST['selpaymode']);
    $aadhar   = mysqli_real_escape_string($con, $_POST['txtaadharno']);
    $aadharno = base64_encode($aadhar);

    $pannum = mysqli_real_escape_string($con, strtoupper($_POST['txtpanno']));
    $panno  = base64_encode($pannum);

    $benfname = mysqli_real_escape_string($con, ucwords($_POST['txtbenfname']));
    $relation = mysqli_real_escape_string($con, ucwords($_POST['txtrelation']));
    $subtype  = mysqli_real_escape_string($con, strtoupper($_POST['selsubtype']));
    $acc_type = mysqli_real_escape_string($con, ucwords($_POST['selacctype']));
    if ($acc_type == 'Domestic') {
        $bankname = mysqli_real_escape_string($con, strtoupper($_POST['domtic_banknm']));
        $bankaccnum = mysqli_real_escape_string($con, $_POST['reenter_account_no']);
        $bankaccno = base64_encode($bankaccnum);
        $branch_nm = mysqli_real_escape_string($con, $_POST['domtic_branchnam']);
        $ifscno = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
    } else if ($acc_type == 'International') {
        $bankname = mysqli_real_escape_string($con, strtoupper($_POST['intrntnal_banknm']));
        $bankaccnum = mysqli_real_escape_string($con, $_POST['reenter_intrnal_account_no']);
        $bankaccno = base64_encode($bankaccnum);
        $branch_nm = mysqli_real_escape_string($con, $_POST['intrntnal_branchnam']);
        $ifscno = mysqli_real_escape_string($con, ucwords($_POST['swift_code']));
    }

    try {

        // ======================================= 
        // TRANSACTION START 
        // ======================================= 
        mysqli_begin_transaction($con);

        # Operator ID creation
        $result = mysqli_query($con, "SELECT id FROM prj_optr_master");
        if (!$result) {
            throw new Exception("Operator ID creation : " . mysqli_error($con));
        }
        $totRows = mysqli_num_rows($result);
        if ($totRows == 0) {
            $totRows = 1;
        } else {
            $totRows = $totRows + 1;
        }
        $optrid = $currdate . $totRows;


        // Duplicate Record Checking
        $duplicatesql =  "SELECT * FROM `prj_optr_bankdetails` WHERE `aadharno`='$aadharno' OR `pan`='$panno' OR `bankaccntno`='$bankaccno'";
        $duplicatedata = mysqli_query($con, $duplicatesql);

        if (!$duplicatedata) {
            throw new Exception("Duplicate Check Failed : " . mysqli_error($con));
        }

        if (mysqli_num_rows($duplicatedata) >= 1) {
            $errorMessages = [];
            while ($row = mysqli_fetch_assoc($duplicatedata)) {
                if ($row['aadharno'] == $aadharno) {
                    $errorMessages[] = "Aadhar number already registered.";
                }
                if ($row['pan'] == $panno) {
                    $errorMessages[] = "PAN number already registered.";
                }
                if ($row['bankaccntno'] == $bankaccno) {
                    $errorMessages[] = "Bank account number already registered.";
                }
            }

            $errorMessages = array_unique($errorMessages);
            throw new Exception(implode("\\n", $errorMessages));
        }

        // =======================================
        // Insert Master
        // =======================================
        $masterInsert = "INSERT INTO `prj_optr_master` (`operatorid`,`operatorname`,`operatorfathername`,`operatordob`,`operatorcontact`,`operatoraddrs`,`operatormsg`,`orgid`,`prjid`,`subprjid`,`isreplaced`,`replacedbyid`,`status`,`approvalstatus`,`stage_no`,`holdstatus`,`createdon`,`enteredby`) VALUES('$optrid','$optrname','$fathername','$optrdob','$optrcontno','$optraddrs','$optrmsg','$orgid','$projname','$subprjname','0','Null','1','0','0','0',NOW(),'$sesuserid')";

        $mstr_inserted = mysqli_query($con, $masterInsert);
        if (!$mstr_inserted) {
            throw new Exception("Master Insert Failed: " . mysqli_error($con));
        }


        $last_id = mysqli_insert_id($con);
        $req_no  = "OPR_" . $last_id;


        // =======================================
        // Update Request No
        // =======================================
        $update_maintable = mysqli_query($con, "UPDATE `prj_optr_master` SET `req_no`='$req_no' WHERE `id`='$last_id'");
        if (!$update_maintable) {
            throw new Exception("Request Number Update Failed: " . mysqli_error($con));
        }

        // =======================================
        // Insert Project Details
        // =======================================
        $prjdetailsInsert = "INSERT INTO `prj_optr_prjdetails` (`optrmstrid`,`optrid`,`orgid`,`prjid`,`subprjid`,`stateid`,`distid`,`blockid`,`gpid`,`villageid`,`habitatid`,`unitid`,`unithandover`,`unitassigned`,`agrmnt`,`fromdate`,`todate`) VALUES('$last_id','$optrid','$orgid','$projname','$subprjname','$state','$dist','$block','$gp','$village','$habitat','$unitid','$unithandover','$unitassgn','$agrmnt_paths','$fromdate','$todate')";

        $proj_inserted = mysqli_query($con, $prjdetailsInsert);
        if (!$proj_inserted) {
            throw new Exception("Project Details Insert Failed: " . mysqli_error($con));
        }

        // =======================================
        // Insert Bank Details
        // =======================================
        $prjbankInsert = "INSERT INTO `prj_optr_bankdetails`(`optrmstrid`, `optrid`, `paymentmode`, `aadharno`, `pan`, `subtype`, `accunt_type`, `bankname`, `branchnam`, `bankaccntno`, `bankifsc`, `beneficiaryname`, `relationship`, `attachment`,`bankdetails_attach`, `bhimscrnshot_attch`) VALUES ('$last_id','$optrid','$paymode','$aadharno','$panno','$subtype','$acc_type','$bankname','$branch_nm','$bankaccno','$ifscno','$benfname','$relation','$attachment_paths','$bnkdtls_file','$bhimscreenshot_file')";

        $bank_inserted = mysqli_query($con, $prjbankInsert);
        if (!$bank_inserted) {
            throw new Exception("Bank Details Insert Failed: " . mysqli_error($con));
        }

        // =======================================
        // Approval History
        // =======================================
        $sqlApproval = "INSERT INTO `prj_optr_approval_details`(`optrid`, `approvaldate` , `approvalstatus`, `stage_no`, `message`, `ip_addrs`, `approvedby`, `remarks`, `group_id`) VALUES ('$optrid', NOW(), '0', '0','$optrmsg','$ip_addrs', '$sesuserid', 'Raised','1')";

        $insertApproval = mysqli_query($con, $sqlApproval);
        if (!$insertApproval) {
            throw new Exception("History Insert Failed: " . mysqli_error($con));
        }

        $url         = 'finance/addoperator/operator_pending.php';
        $menuid      = getMenuById($con, $url);
        $deptid      = getdeptid($con, $sesuserid);
        $stage_no    = 0;
        $status      = 0;
        $reqst_amt   = '';
        $table       = 'prj_optr_approval_details';
        $fieldname   = 'optrid';
        $refid       = $optrid;
        $refcolmn    = 'approvalstatus';
        $stage_nm    = 'stage_no';
        $getfield_id = "approvedby";
        $tblid       = 'operatorid';
        $getfield    = "remarks";

        $group_id_name  = 'group_id';
        $groupid        = '1';

        $employeeid  = getapprover($con, $menuid, $stage_no, $status, $projname, $subprjname, $deptid, $reqst_amt, $sesuserid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgid, $group_id_name, $groupid);
        $notificationmsg = "New Operator with Reff No:" . $req_no . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
        $abc = sendWfnotification($con, $notificationmsg, $last_id, "Operator Registration", '', '', $employeeid, "finance/addoperator/operator_view.php?opid=" . base64_encode($optrid) . "&pgnm=pending", $sesuserid);
        // All Activity Details | SANTOSH
        $module = "Finance";
        $sub_module = "Operator Payment";
        $sub_sub_module = "ADD OPERATOR";
        $sub_sub_module2 = "N/A";
        $sts_dtls = "Raised"; // put action status details
        $module_dtls = "finance/addoperator/operator_view.php?opid=" . $optrid;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $sesuserid, $sub_sub_module, $sub_sub_module2);
        //End
        mysqli_commit($con);
        echo "<script>alert('Operator Data saved successfully!');window.location.replace('operator_list.php');</script>";
    } catch (Exception $e) {

        mysqli_rollback($con);

        echo "<script>
            alert('Transaction Failed : " . addslashes($e->getMessage()) . "');
            window.location = 'add_operator.php';
          </script>";
    }
}

#Code to Replace the Operator
if (isset($_POST['replacebtn'])) {
    $currdate = date('Ymd');
    $ip_addrs = $_SERVER['REMOTE_ADDR'];

    $hidoptrid = mysqli_real_escape_string($con, $_POST['hidoptrid']);

    # Basic Information
    $optrname     = mysqli_real_escape_string($con, strtoupper($_POST['txtoptrname']));
    $fathername   = mysqli_real_escape_string($con, strtoupper($_POST['txtfathername']));
    $optrdob      = mysqli_real_escape_string($con, $_POST['txtrepldob']);
    $optrcontno   = mysqli_real_escape_string($con, $_POST['txtcontno']);
    $optraddrs    = mysqli_real_escape_string($con, ucwords($_POST['txtaddrs']));
    $optrmsg      = mysqli_real_escape_string($con, $_POST['txtmsg']);
    # Project Information
    $org          = mysqli_real_escape_string($con, $_POST['org']);
    $projname     = mysqli_real_escape_string($con, $_POST['selprojname']);
    $project_name = mysqli_real_escape_string($con, $_POST['hidprjname']);

    $subprjname   = mysqli_real_escape_string($con, $_POST['selsubprj']);
    $sub_prj_name = mysqli_real_escape_string($con, $_POST['hidsbprjname']);

    $state   = mysqli_real_escape_string($con, $_POST['selstate']);
    $dist    = mysqli_real_escape_string($con, $_POST['seldist']);
    $block   = mysqli_real_escape_string($con, ucwords($_POST['selblock']));
    $gp      = mysqli_real_escape_string($con, strtoupper($_POST['selgp']));
    $village = mysqli_real_escape_string($con, strtoupper($_POST['selvillage']));
    //$habitat = mysqli_real_escape_string($con, $_POST['selhabitat']);

    $habitatnameid = mysqli_real_escape_string($con, $_POST['selhabitat']);
    $arrHabitat    = explode("#", $habitatnameid);
    $habitat       = $arrHabitat[0];

    $unitid       = mysqli_real_escape_string($con, $_POST['txtunit']);
    $unithandover = mysqli_real_escape_string($con, $_POST['txtunithandover']);
    $unitassgn    = mysqli_real_escape_string($con, $_POST['txtunitassgn']);
    $fromdate     = mysqli_real_escape_string($con, $_POST['txtreplfromdt']);
    $todate       = mysqli_real_escape_string($con, date('Y-m-d', strtotime($_POST['txttodt'])));

    // File Uploads
    $upload_dir = "../images/operatorpayment/";
    //$agrmnt_files = [];
    $attachment_files = [];
    //$agrmnt_errors = [];
    $attachment_errors = [];
    //handleFileUploads('txtreplagrmnt', $upload_dir, $agrmnt_files, $agrmnt_errors);
    handleFileUploads('txtattachment', $upload_dir, $attachment_files, $attachment_errors);
    //$agrmnt_paths = implode(",", $agrmnt_files);
    $attachment_paths = implode(",", $attachment_files);

    $bnkdtls_file = $bhimscreenshot_file = "";
    $bnkdtls_error = $bhimscreenshot_error = "";
    handleSingleFileUpload('bnkdtls_attch', $upload_dir, $bnkdtls_file, $bnkdtls_error);
    handleSingleFileUpload('bhimscrnshot_attch', $upload_dir, $bhimscreenshot_file, $bhimscreenshot_error);

    # Bank Information
    $paymode  = mysqli_real_escape_string($con, $_POST['selpaymode']);
    $aadhar   = mysqli_real_escape_string($con, $_POST['txtaadharno']);
    $aadharno = base64_encode($aadhar);

    $pannum = mysqli_real_escape_string($con, strtoupper($_POST['txtpanno']));
    $panno  = base64_encode($pannum);

    $benfname = mysqli_real_escape_string($con, ucwords($_POST['txtbenfname']));
    $relation = mysqli_real_escape_string($con, ucwords($_POST['txtrelation']));
    $subtype  = mysqli_real_escape_string($con, strtoupper($_POST['selsubtype']));
    $acc_type = mysqli_real_escape_string($con, ucwords($_POST['selacctype']));
    if ($acc_type == 'Domestic') {
        $bankname   = mysqli_real_escape_string($con, strtoupper($_POST['domtic_banknm']));
        $bankaccnum = mysqli_real_escape_string($con, $_POST['reenter_account_no']);
        $bankaccno  = base64_encode($bankaccnum);
        $branch_nm  = mysqli_real_escape_string($con, $_POST['domtic_branchnam']);
        $ifscno     = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
    } else if ($acc_type == 'International') {
        $bankname   = mysqli_real_escape_string($con, strtoupper($_POST['intrntnal_banknm']));
        $bankaccnum = mysqli_real_escape_string($con, $_POST['reenter_intrnal_account_no']);
        $bankaccno  = base64_encode($bankaccnum);
        $branch_nm  = mysqli_real_escape_string($con, $_POST['intrntnal_branchnam']);
        $ifscno     = mysqli_real_escape_string($con, ucwords($_POST['swift_code']));
    }

    try {

        // ======================================= 
        // TRANSACTION START 
        // ======================================= 
        mysqli_begin_transaction($con);

        # Operator ID creation
        $result = mysqli_query($con, "SELECT id FROM prj_optr_master");
        if (!$result) {
            throw new Exception("Operator ID creation : " . mysqli_error($con));
        }
        $totRows = mysqli_num_rows($result);
        if ($totRows == 0) {
            $totRows = 1;
        } else {
            $totRows = $totRows + 1;
        }
        $optrid = $currdate . $totRows;

        // Duplicate Record Checking
        $duplicatesql =  "SELECT * FROM `prj_optr_bankdetails` WHERE `aadharno`='$aadharno' OR `pan`='$panno' OR `bankaccntno`='$bankaccno'";
        $duplicatedata = mysqli_query($con, $duplicatesql);
        if (!$duplicatedata) {
            throw new Exception("Duplicate Check Failed : " . mysqli_error($con));
        }


        if (mysqli_num_rows($duplicatedata) >= 1) {
            $errorMessages = [];
            while ($row = mysqli_fetch_assoc($duplicatedata)) {
                if ($row['aadharno'] == $aadharno) {
                    $errorMessages[] = "Aadhar number already registered.";
                }
                if ($row['pan'] == $panno) {
                    $errorMessages[] = "PAN number already registered.";
                }
                if ($row['bankaccntno'] == $bankaccno) {
                    $errorMessages[] = "Bank account number already registered.";
                }
            }

            $errorMessages = array_unique($errorMessages);

            throw new Exception(implode("\\n", $errorMessages));
        }

        $masterInsert = "INSERT INTO `prj_optr_master` (`operatorid`,`operatorname`,`operatorfathername`,`operatordob`,`operatorcontact`,`operatoraddrs`,`operatormsg`,`prjid`,`subprjid`,`isreplaced`,`replacedbyid`,`status`,`approvalstatus`,`stage_no`,`createdon`,`enteredby`) VALUES('$optrid','$optrname','$fathername','$optrdob','$optrcontno','$optraddrs','$optrmsg','$projname','$subprjname','1','$hidoptrid','1','0','0',NOW(),'$sesuserid')";

        $mstr_inserted = mysqli_query($con, $masterInsert);
        if (!$mstr_inserted) {
            throw new Exception("Master Insert Failed: " . mysqli_error($con));
        }

        $last_id = mysqli_insert_id($con);
        $req_no  = "OPR_" . $last_id;
        $update_maintable = mysqli_query($con, "UPDATE `prj_optr_master` SET `req_no`='$req_no' WHERE `id`='$last_id'");
        if (!$update_maintable) {
            throw new Exception("Request Number Update Failed: " . mysqli_error($con));
        }

        #Update Operator Status when replace
        $mstrtblupdt = "UPDATE `prj_optr_master` SET `status`='0',`modifiedon`=NOW() WHERE `operatorid`='$hidoptrid'";
        $mstr_updated = mysqli_query($con, $mstrtblupdt);
        if (!$mstr_updated) {
            throw new Exception("Operator Status Update Failed: " . mysqli_error($con));
        }

        $agrmtattach = mysqli_query($con, "SELECT x.agrmnt,y.replacedbyid FROM prj_optr_prjdetails x,prj_optr_master y WHERE x.optrid = y.operatorid AND y.`operatorid` = '$hidoptrid'");
        if (!$agrmtattach) {
            throw new Exception("Agreement Attachment : " . mysqli_error($con));
        }
        $agrmntfetch = mysqli_fetch_object($agrmtattach);
        $agrmnt_paths = $agrmntfetch->agrmnt;

        $prjdetailsInsert = "INSERT INTO `prj_optr_prjdetails` (`optrmstrid`,`optrid`,`prjid`,`subprjid`,`stateid`,`distid`,`blockid`,`gpid`,`villageid`,`habitatid`,`unitid`,`unithandover`,`unitassigned`,`agrmnt`,`fromdate`,`todate`) VALUES('$last_id','$optrid','$projname','$subprjname','$state','$dist','$block','$gp','$village','$habitat','$unitid','$unithandover','$unitassgn','$agrmnt_paths','$fromdate','$todate')";

        $proj_inserted = mysqli_query($con, $prjdetailsInsert);
        if (!$proj_inserted) {
            throw new Exception("Project Details Insert Failed: " . mysqli_error($con));
        }

        $prjbankInsert = "INSERT INTO `prj_optr_bankdetails` (`optrmstrid`,`optrid`,`paymentmode`,`aadharno`,`pan`, `subtype`, `accunt_type`,`bankname`, `branchnam`,`bankaccntno`,`bankifsc`,`beneficiaryname`,`relationship`,`attachment`,`bankdetails_attach`, `bhimscrnshot_attch`) VALUES('$last_id','$optrid','$paymode','$aadharno','$panno','$subtype','$acc_type','$bankname','$branch_nm','$bankaccno','$ifscno','$benfname','$relation','$attachment_paths','$bnkdtls_file','$bhimscreenshot_file')";
        $bank_inserted = mysqli_query($con, $prjbankInsert);
        if (!$bank_inserted) {
            throw new Exception("Bank Details Insert Failed: " . mysqli_error($con));
        }

        $sqlApproval = "INSERT INTO `prj_optr_approval_details`(`optrid`, `approvaldate` , `approvalstatus`, `stage_no`, `message`, `ip_addrs`, `approvedby`, `remarks`, `group_id`) VALUES ('$optrid', NOW(), '0', '0','$optrmsg','$ip_addrs', '$sesuserid', 'Replaced', '1')";

        $insertApproval = mysqli_query($con, $sqlApproval);
        if (!$insertApproval) {
            throw new Exception("History Insert Failed: " . mysqli_error($con));
        }

        $url         = 'finance/addoperator/operator_pending.php';
        $menuid      = getMenuById($con, $url);
        $deptid      = getdeptid($con, $sesuserid);
        $stage_no    = 0;
        $status      = 0;
        $reqst_amt   = '';
        $table       = 'prj_optr_approval_details';
        $fieldname   = 'optrid';
        $refid       = $optrid;
        $refcolmn    = 'approvalstatus';
        $stage_nm    = 'stage_no';
        $getfield_id = "approvedby";
        $tblid       = 'operatorid';
        $getfield    = "remarks";

        $group_id_name  = 'group_id';
        $groupid        = '1';

        $employeeid  = getapprover($con, $menuid, $stage_no, $status, $projname, $subprjname, $deptid, $reqst_amt, $sesuserid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgid, $group_id_name, $groupid);
        $notificationmsg = "New Operator with Reff No:" . $optrid . " Replaced By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
        sendWfnotification($con, $notificationmsg, $last_id, "Operator Registration", '', '', $employeeid, "finance/addoperator/operator_view.php?opid=" . base64_encode($optrid) . "&pgnm=pending", $sesuserid);
        // End
        mysqli_commit($con);
        echo "<script>alert('Operator Data saved successfully!');window.location.replace('operator_list.php');</script>";
    } catch (Exception $e) {

        mysqli_rollback($con);

        echo "<script>
            alert('Transaction Failed : " . addslashes($e->getMessage()) . "');
            window.location = 'add_operator.php';
          </script>";
    }
}

#Record Replacing Block
if (isset($_GET['opid']) && $_GET['opid'] != "") {
    $optrid = base64_decode($_GET['opid']);

    $checkquery = "SELECT `rqst_date` FROM `prj_optr_payrqst` WHERE `operatorid` = '$optrid' ORDER BY `rqst_date` DESC LIMIT 1";

    $checkoptr = mysqli_query($con, $checkquery);

    if ($checkoptr && mysqli_num_rows($checkoptr) > 0) {
        $results = mysqli_fetch_object($checkoptr);
        $fromdate = date('Y-m-d', strtotime($results->rqst_date));
    }

    $fetchsql =  "SELECT * FROM `prj_optr_prjdetails` WHERE `optrid`='$optrid'";

    $arrdata = mysqli_query($con, $fetchsql);
    $num_rows = mysqli_num_rows($arrdata);
    if ($num_rows == 1) {
        while ($results = mysqli_fetch_object($arrdata)) {

            $orgid = $results->orgid;
            $prjid = $results->prjid;
            $subprjid = $results->subprjid;

            $stateid = $results->stateid;
            $distid = $results->distid;

            $blockid = $results->blockid;
            $gpid = $results->gpid;

            $villageid = $results->villageid;
            $habitatid = $results->habitatid;

            $totalunit = $results->unitid;
            $unithandover = $results->unithandover;
            $unitassigned = $results->unitassigned;
            $agrmntattach = $results->agrmnt;
            //$fromdate = date('Y-m-d',strtotime($results->fromdate));
            $todate = date('d-m-Y', strtotime($results->todate));
            $sql3 = "SELECT x.unitassigned FROM `prj_optr_prjdetails` x JOIN `prj_optr_master` y WHERE x.optrmstrid=y.id AND x.prjid = '$results->prjid' AND x.subprjid = '$results->subprjid' AND x.stateid = '$results->stateid' AND x.distid = '$results->distid' AND x.blockid = '$results->blockid' AND x.gpid = '$results->gpid' AND x.villageid = '$results->villageid' AND x.habitatid = '$results->habitatid' AND y.approvalstatus = '1'";

            $result = mysqli_query($con, $sql3);

            $totalUnitassgn = 0;
            $totalUnitavlble = 0;
            if ($result) {
                while ($row = mysqli_fetch_object($result)) {
                    $totalunitassigned += $row->unitassigned;
                }
            }
            $totalUnitavlble = $totalunit - $totalunitassigned;
        }
    }
}
?>
<style type="text/css">
    .form-control {
        border-radius: 0px;
    }

    label {
        font-weight: 100
    }

    .bg-heading {
        background: #31708f;
        color: #fff;
        padding: 3px;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper input {
        padding-right: 40px;
        /* space for eye icon */
    }

    .toggle-eye {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #6c757d;
    }

    .toggle-eye:hover {
        color: #000;
    }

    .masked-input {
        -webkit-text-security: disc;
        text-security: disc;
        /* fallback */
    }

    .span {
        color: red;
    }
</style>

<title>Add New Operator: Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-1 fw-bolder text-center">ADD OPERATOR
                    <span class="float-right list_icon ">
                        <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-sx"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" class="well well-sm" method="POST" enctype="multipart/form-data" id="frmOptr">

                            <div class="row">
                                <div class="col-lg-12">
                                    <h6 class="bg-heading">Basic Information</h6>
                                </div>
                            </div>

                            <section style="border:1px solid #ddd; padding:5px">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="project">Operator Name</label><span class="span"> *</span>
                                            <input type="text" class="form-control" placeholder="Operator Name" name="txtoptrname" id="txtoptrname" autocomplete="off" />
                                            <strong style="color:red;font-size: 12px;" id="oprtermsg"></strong>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="subprj">Father's Name</label><span class="span"> *</span>
                                            <input type="text" class="form-control" placeholder="Father's Name" name="txtfathername" id="txtfathername" autocomplete="off" />
                                            <strong style="color:red;font-size: 12px;" id="fathermsg"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="dob">Date of Birth</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo '<input type="date" class="form-control" name="txtrepldob" id="txtrepldob" autocomplete="off"><strong style="color:red;font-size: 12px;" id="repldobmsg"></strong>';
                                            } else {
                                                echo '<div class="input-group date datetimepicker">
                                          <input type="text" name="txtdob" id="txtdob" class="form-control" placeholder="dd-mm-yyyy" value="" autocomplete="off">
                                          <span class="input-group-addon">
                                              <span class="glyphicon glyphicon-calendar"></span>
                                          </span>
                                        </div><strong style="color:red;font-size: 12px;" id="dobmsg"></strong>';
                                            }
                                            ?>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Contact No</label><span class="span"> *</span>
                                            <input type="text" class="form-control" placeholder="Contact No" name="txtcontno" id="txtcontno" maxlength="10" pattern="[1-9]{1}[0-9]{9}" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                                            <span style="color:#888; font-size:10px">Hint:10 digit number</span>
                                            <strong style="color:red;font-size: 12px;" id="contctmsg"></strong>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="rate">Permanent Address</label><span class="span"> *</span>
                                            <textarea class="form-control w-100" name="txtaddrs" id="txtaddrs" value="" autocomplete="off"> </textarea>
                                            <strong style="color:red;font-size: 12px;" id="addrsmsg"></strong>
                                        </div>
                                    </div>

                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="rate">Message</label><span class="span"> *</span>
                                            <textarea class="form-control w-100" name="txtmsg" id="txtmsg" value="" autocomplete="off" placeholder="Any Message" style="resize: none;"> </textarea>
                                            <strong style="color:red;font-size: 12px;" id="msgbox"></strong>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <div class="row">
                                <div class="col-lg-12">
                                    <h6 class="bg-heading">Professional Information</h6>
                                </div>
                            </div>

                            <section style="border:1px solid #ddd; padding:5px">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="org">Organisation Name</label><span class="span"> *</span>

                                            <!-- <select class="form-control select2" name="org" id="org" required>
                                                <option value="">--Select--</option> -->

                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selprojname' id='selprojname' disabled>";
                                                $sql1 = "SELECT id, organisation FROM `prj_organisation` WHERE id='$orgid' AND status='1'";
                                                $result1 = mysqli_query($con, $sql1);
                                                $numrows = mysqli_num_rows($result1);
                                                if ($numrows > 0) {
                                                    while ($orgdata = mysqli_fetch_object($result1)) {
                                                        echo "<option value='$orgdata->id' selected> $orgdata->organisation </option>";
                                                    }
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='org' id='org' required>";
                                                echo "<option value=''>--Select--</option>";
                                                $sql2 = "SELECT DISTINCT x.orgn_name, y.organisation FROM `prj_order` x JOIN `prj_organisation` y ON x.`orgn_name` = y.`id` AND x.approve_status !=6 AND y.`status` = '1' ORDER BY y.organisation";
                                                $result2 = mysqli_query($con, $sql2);

                                                if (mysqli_num_rows($result2) > 0) {
                                                    while ($orgdata = mysqli_fetch_object($result2)) {
                                                        echo "<option value='{$orgdata->orgn_name}'>" .
                                                            htmlspecialchars($orgdata->organisation) .
                                                            "</option>";
                                                    }
                                                } else {
                                                    echo "<option value=''>Not Available</option>";
                                                }
                                            }
                                            ?>
                                            </select>
                                            <strong style='color:red;font-size: 12px;' id='orgmsg'></strong>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="project">Project Name</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selprojname' id='selprojname' disabled>";
                                                $sql1 = "SELECT id, pname FROM `prj_project` WHERE id='$prjid' AND status='1'";
                                                $result1 = mysqli_query($con, $sql1);
                                                $numrows = mysqli_num_rows($result1);
                                                if ($numrows > 0) {
                                                    while ($projdata = mysqli_fetch_object($result1)) {
                                                        echo "<option value='$projdata->id' selected> $projdata->pname </option>";
                                                    }
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='selprojname' id='selprojname' required onchange='getProjectName()'>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='projmsg'></strong>";
                                            } ?>

                                            <input type="hidden" name="hidprjname" id="hidprjname" readonly />
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="subprj">Sub Project</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selsubprj' id='selsubprj' disabled>";
                                                $sql2 = "SELECT id, spname FROM `prj_subproject` WHERE pid='$prjid' AND id='$subprjid' AND status='1'";
                                                $result2 = mysqli_query($con, $sql2);
                                                $numrows = mysqli_num_rows($result2);
                                                if ($numrows > 0) {
                                                    while ($subprojdata = mysqli_fetch_object($result2)) {
                                                        echo "<option value='$subprojdata->id' selected> $subprojdata->spname </option>";
                                                    }
                                                } else {
                                                    echo "<option value=''> Not Available </option>";
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='selsubprj' id='selsubprj' required onchange='getSubProjectName()'>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='subprojmsg'></strong>";
                                            } ?>

                                            <input type="hidden" name="hidsbprjname" id="hidsbprjname" readonly />
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">State</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selstate' id='selstate' disabled>";
                                                $sql3 = "SELECT id, sname FROM `prj_state` WHERE id='$stateid' AND status='1' ORDER BY sname";
                                                $result3 = mysqli_query($con, $sql3);
                                                $numrows = mysqli_num_rows($result3);
                                                if ($numrows > 0) {
                                                    while ($statedata = mysqli_fetch_object($result3)) {
                                                        echo "<option value='$statedata->id' selected> $statedata->sname </option>";
                                                    }
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='selstate' id='selstate' required><option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='statemsg'></strong>";
                                            } ?>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">District</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='seldist' id='seldist' disabled>";
                                                $sql4 = "SELECT id, distname FROM `prj_district` WHERE sid='$stateid' AND id='$distid' AND status='1'";
                                                $result4 = mysqli_query($con, $sql4);
                                                $numrows = mysqli_num_rows($result4);
                                                if ($numrows > 0) {
                                                    while ($distdata = mysqli_fetch_object($result4)) {
                                                        echo "<option value='$distdata->id' selected> $distdata->distname </option>";
                                                    }
                                                } else {
                                                    echo "<option value=''> Not Available </option>";
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='seldist' id='seldist' required>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='distmsg'></strong>";
                                            } ?>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Block</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selblock' id='selblock' disabled>";
                                                $sql5 = "SELECT id, blockname FROM `prj_block` WHERE sid='$stateid' AND did='$distid' AND id='$blockid' AND status='1'";
                                                $result5 = mysqli_query($con, $sql5);
                                                $numrows = mysqli_num_rows($result5);
                                                if ($numrows > 0) {
                                                    while ($blockdata = mysqli_fetch_object($result5)) {
                                                        echo "<option value='$blockdata->id' selected> $blockdata->blockname </option>";
                                                    }
                                                } else {
                                                    echo "<option value=''> Not Available </option>";
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='selblock' id='selblock' required>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='blockmsg'></strong>";
                                            } ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">GP</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selgp' id='selgp' disabled>";
                                                $sql6 = "SELECT id, gpname FROM `prj_gpanchayat` WHERE sid='$stateid' AND did='$distid' AND bid='$blockid' AND id='$gpid' AND status='1'";
                                                $result6 = mysqli_query($con, $sql6);
                                                $numrows = mysqli_num_rows($result6);
                                                if ($numrows > 0) {
                                                    while ($gpdata = mysqli_fetch_object($result6)) {
                                                        echo "<option value='$gpdata->id'> $gpdata->gpname </option>";
                                                    }
                                                } else {
                                                    echo "<option value=''> Not Available </option>";
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='selgp' id='selgp' required>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='gpmsg'></strong>";
                                            } ?>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="project">Village</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selvillage' id='selvillage' disabled>";

                                                $sql7 = "SELECT id, villagename FROM `prj_village` WHERE sid='$stateid' AND did='$distid' AND bid='$blockid' AND gid='$gpid' AND id='$villageid' AND status='1'";
                                                $result7 = mysqli_query($con, $sql7);
                                                $numrows = mysqli_num_rows($result7);
                                                if ($numrows > 0) {
                                                    while ($villagedata = mysqli_fetch_object($result7)) {
                                                        echo "<option value='$villagedata->id'> $villagedata->villagename </option>";
                                                    }
                                                } else {
                                                    echo "<option value=''> Not Available </option>";
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='selvillage' id='selvillage' required>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='villagemsg'></strong>";
                                            } ?>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="subprj">Habitat</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<select class='form-control select2' name='selhabitat' id='selhabitat' disabled onchange='getTotalUnit()'>";

                                                $sql8 = "SELECT poa.id, poa.unique_id, poa.habitatname
                              FROM prj_order po, prj_order_details pod, prj_order_add poa
                              WHERE 
                              po.unique_id=pod.unique_id AND 
                              po.unique_id=poa.unique_id AND 
                              pod.unique_id=poa.unique_id AND
                              po.status=pod.status=1 AND po.status=poa.status=1 AND 
                              po.project_name='$prjid' AND pod.sp_name='$subprjid' AND pod.sid='$stateid' AND 
                              poa.did='$distid' AND poa.bid='$blockid' AND poa.gid='$gpid' AND poa.vid='$villageid'";

                                                $fetchdata = mysqli_query($con, $sql8);
                                                $numrows = mysqli_num_rows($fetchdata);
                                                if ($numrows > 0) {
                                                    $habitatdata = mysqli_fetch_object($fetchdata);
                                                    echo "<option value='$habitatdata->id#$habitatdata->habitatname'>$habitatdata->habitatname</option>";
                                                } else {
                                                    $habitatsql = "SELECT habitatname FROM `main_prj_add` WHERE `project_id`='$prjid' AND `subprj_id`='$subprjid' 
                                              AND `sid`='$stateid' AND `did`='$distid' AND `bid`='$blockid' AND `gid`='$gpid' AND `vid`='$villageid' AND status='1'";
                                                    $fetchhabitat = mysqli_query($con, $habitatsql);
                                                    $num_rows = mysqli_num_rows($fetchhabitat);
                                                    if ($num_rows > 0) {
                                                        echo "<option value='$habitatdata->id#$habitatdata->habitatname'>$habitatdata->habitatname</option>";
                                                    } else {
                                                        echo "<option value=''> Not Available </option>";
                                                    }
                                                }
                                                echo "</select>";
                                            } else {
                                                echo "<select class='form-control select2' name='selhabitat' id='selhabitat' required onchange='getTotalUnit()'>";
                                                echo "<option value=''>--Select--</option></select><strong style='color:red;font-size: 12px;' id='habitatmsg'></strong>";
                                            } ?>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Unit</label>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<input type='text' class='form-control' name='txtunit' id='txtunit' value='$totalunit' readonly />";
                                            } else {
                                                echo "<input type='text' class='form-control' name='txtunit' id='txtunit' readonly />";
                                            } ?>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Unit Handover</label>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<input type='text' class='form-control' name='txtunithandover' id='txtunithandover' value='$unithandover' readonly />";
                                            } else {
                                                echo "<input type='text' class='form-control' name='txtunithandover' id='txtunithandover' readonly />";
                                            } ?>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Unit Assigned</label>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<input type='text' class='form-control' name='txtunitassgn' id='txtunitassgn' autocomplete='off' value='$unitassigned' readonly/>";
                                            } else {
                                                echo "<input type='number' class='form-control' name='txtunitassgn' id='txtunitassgn' autocomplete='off' min='0'>";
                                            } ?>
                                        </div>
                                        <strong style='color:red;font-size: 10px;' id='unitassgnmsg'></strong>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Total Unit Assigned</label>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<input type='text' class='form-control' name='txttotalunitassign' id='txttotalunitassign' autocomplete='off'  value = '$totalunitassigned' readonly/>";
                                            } else {
                                                echo "<input type='text' class='form-control' name='txttotalunitassign' id='txttotalunitassign' readonly />";
                                            } ?>
                                            <!-- <input type='text' class='form-control' name='txttotalunitassign' id='txttotalunitassign' readonly /> -->
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Unit Available</label>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                echo "<input type='text' class='form-control' name='txtunitavailable' id='txtunitavailable' autocomplete='off'  value = '$totalUnitavlble' readonly/>";
                                            } else {
                                                echo "<input type='text' class='form-control' name='txtunitavailable' id='txtunitavailable' readonly />";
                                            } ?>
                                            <!-- <input type='text' class='form-control' name='txtunitavailable' id='txtunitavailable' readonly /> -->
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Agreement<span style="color:blue;">(multiple attachment) </span></label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] != "") { ?>
                                                <input type="hidden" name="attchfile[]" value="<?= htmlspecialchars($agrmntattach) ?>">
                                                <input type="file" class="form-control" name="txtreplagrmnt[]" id="txtreplagrmnt" multiple disabled>

                                                <?php
                                                $attachments = explode(',', $agrmntattach);
                                                foreach ($attachments as $attachment) {
                                                    $attachment = trim($attachment);
                                                    if (!empty($attachment)) {
                                                        echo '<div style="margin-bottom: 5px;">';
                                                        echo '<a href="../images/operatorpayment/' . $attachment . '" target="_blank">' . $attachment . '</a>';
                                                        // echo ' <button type="button" class="btn btn-danger btn-sm remove-attachment" data-file="' . $attachment . '">X</button>';
                                                        echo '</div>';
                                                    }
                                                }
                                                ?>

                                            <?php } else { ?>
                                                <input type="file" class="form-control" name="txtagrmnt[]" id="txtagrmnt" multiple>
                                                <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG,PDF file allowed.</span>
                                                <strong style='color:red;font-size: 12px;' id='attachmsg'></strong>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <div class="row">
                                <div class="col-lg-12">
                                    <h6 class="bg-heading">Other Information</h6>
                                </div>
                            </div>

                            <section style="border:1px solid #ddd; padding:5px">
                                <div class="row">
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="fromdt">From Date</label><span class="span"> *</span>
                                            <?php
                                            if (isset($_GET['opid']) && $_GET['opid'] !== "") {
                                                echo "<input type='date' name='txtreplfromdt' id='txtreplfromdt' class='form-control' placeholder='dd-mm-yyyy' autocomplete='off'>
                                                        <input type='hidden' name='from_date' id='from_date' value='$fromdate'>";
                                            } else {
                                                echo '<div class="input-group date datetimepicker">
                                                        <input type="text" name="txtfromdt" id="txtfromdt" class="form-control" placeholder="dd-mm-yyyy" value="" autocomplete="off">
                                                        <span class="input-group-addon">
                                                            <span class="glyphicon glyphicon-calendar"></span>
                                                        </span>
                                                    </div>';
                                            }
                                            ?>

                                            <strong style="color:red; font-size: 12px;" id="fromdtmsg"></strong>
                                            <strong style="color:red; font-size: 12px;" id="replfromdtmsg"></strong>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="todt">To Date</label><span class="span"> *</span>
                                            <div class='input-group date datetimepicker'>
                                                <?php
                                                if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                                    echo "<input type='text' name='txttodt' id='txttodt' class='form-control' placeholder='dd-mm-yyyy' value='$todate' autocomplete='off' readonly>";
                                                } else {
                                                    echo "<input type='text' name='txttodt' id='txttodt' class='form-control' placeholder='dd-mm-yyyy' autocomplete='off'>";
                                                }
                                                ?>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                                <strong style='color:red;font-size: 12px;' id='todtmsg'></strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Payment Mode</label><span class="span"> *</span>
                                            <select class="form-control select2" name="selpaymode" id="selpaymode" required>
                                                <option value="">--Select--</option>
                                                <option value="Monthly">Monthly</option>
                                                <option value="Quaterly">Quaterly</option>
                                                <option value="Yearly">Yearly</option>
                                            </select>
                                            <strong style='color:red;font-size: 12px;' id='paymodemsg'></strong>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Aadhar No</label><span class="span"> *</span>
                                            <input type="text" class="form-control check" name="txtaadharno" id="txtaadharno" maxlength="12" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,12);" autocomplete="off" required />
                                            <span style="color:#888; font-size:10px">Hint:12 digit number</span>
                                            <strong style="color:red;font-size: 10px;" id="adhar_nomsg"></strong>
                                        </div>
                                    </div>

                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">PAN</label><span class="span"> *</span>
                                            <input type="text" class="form-control check" name="txtpanno" id="txtpanno" maxlength="10" autocomplete="off" required />
                                            <span style="color:#888; font-size:10px">Hint:10 digit number</span>
                                            <strong style="color:red;font-size: 10px;" id="txtpannomsg"></strong>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Attachment<span style="color:blue;">(multiple attachment) </span></label>
                                            <input type="file" class="form-control" name="txtattachment[]" id="txtattachment" multiple />
                                            <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG,PDF file allowed.</span>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <div class="row">
                                <div class="col-lg-12">
                                    <h6 class="bg-heading">Bank Detail Information</h6>
                                </div>
                            </div>
                            <section style="border:1px solid #ddd; padding:5px">
                                <div class="row">
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Subtypes</label><span class="span"> *</span>
                                            <select class='form-control select2' name='selsubtype' id='selsubtype'>
                                                <?php
                                                $sql1 = "SELECT id,subtypenm FROM fin_grouping_subtype WHERE lnkwith !='' AND lnkwith != 'Indivisual'";

                                                $result1 = mysqli_query($con, $sql1);
                                                $numrows = mysqli_num_rows($result1);
                                                if ($numrows > 0) {
                                                    echo "<option value=''>--Select--</option>";
                                                    while ($subtype = mysqli_fetch_object($result1)) {
                                                        echo "<option value='$subtype->id'> $subtype->subtypenm </option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                            <strong style='color:red;font-size: 12px;' id='subtypemsg'></strong>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="subprj">Beneficiary Name</label><span class="span"> *</span>
                                            <input type="text" class="form-control" name="txtbenfname" id="txtbenfname" autocomplete="off">
                                            <strong style='color:red;font-size: 12px;' id='benifmsg'></strong>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Account Type</label><span class="span"> *</span>
                                            <select class='form-control select2' name='selacctype' id='selacctype'>
                                                <option value="">--Select--</option>
                                                <option value="Domestic">Domestic</option>
                                                <option value="International">International</option>
                                            </select>
                                            <strong style='color:red;font-size: 12px;' id='acctypemsg'></strong>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group">
                                            <label for="rate">Relationship</label><span class="span"> *</span>
                                            <input type="text" class="form-control" name="txtrelation" id="txtrelation" autocomplete="off" required />
                                            <strong style='color:red;font-size: 12px;' id='relationmsg'></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group imgDiv">
                                            <label for="bnkdtls_attch">Bank Details</label><span class="span"> *</span>
                                            <input type="file" name="bnkdtls_attch" id="bnkdtls_attch" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="">
                                            <span style="font-size:12px;" class="text-primary">(Upload passbook and cheque book front page )Only JPG,JPEG,PNG Image allowed.</span>
                                            <div class="col-md-12" id="errorbnkdtls_attch" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="bnkdtls_attchmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group imgDiv">
                                            <label for="bhimscrnshot_attch">Bhim Screenshot</label><span class="span"> *</span>
                                            <input type="file" name="bhimscrnshot_attch" id="bhimscrnshot_attch" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
                                            <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>
                                            <div class="col-md-12" id="errorbhimscrnshot_attch" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="bhimscrnshot_attchmsg"></strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="domesticdtls" style='display: none;'>
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="domtic_account_no">Account Number</label><span class="span"> *</span>
                                                    <div class="password-wrapper">
                                                        <input type="text" class="form-control numbr masked-input check" name="acc_num_masked" id="domtic_account_no" placeholder="Enter Account Number" maxlength="20" inputmode="numeric" pattern="\d*" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,18);" oncopy="return false" ondrag="return false" ondrop="return false" onpaste="return false">
                                                        <span class="toggle-eye toggleaccunt">
                                                            <i class="fa fa-eye eye"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-md-12" id="errordomtic_account_no" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="domtic_account_nomsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="reenter_account_no">Re enter Account Number</label><span class="span"> *</span>
                                                    <input type="text" class="form-control numbr" name="reenter_account_no" id="reenter_account_no" placeholder="ReEnter Account Number" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,20);" maxlength="20" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                                                </div>
                                                <div class="col-md-12" id="errorreenter_account_no" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="reenter_account_nomsg"></strong>
                                                </div>
                                                <div class="accountMismatchError" style="color: red; font-size: 12px; display: none; text-align: center;">
                                                    Domestic account numbers do not match.
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="domtic_banknm">Bank Name</label><span class="span"> *</span>
                                                    <input type="text" class="form-control alphbt" name="domtic_banknm" id="domtic_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" value="" autocomplete="off">
                                                </div>
                                                <div class="col-md-12" id="errordomtic_banknm" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="domtic_banknmmsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="domtic_branchnam">Branch Name</label><span class="span"> *</span>
                                                    <input type="text" class="form-control" name="domtic_branchnam" id="domtic_branchnam" placeholder="Enter Branch Name" value="" autocomplete="off">
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12" id="errordomtic_branchnam" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="domtic_branchnammsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12" id="ifscdtls">
                                                <div class="form-group">
                                                    <label for="domtic_ifsc">IFSC Code <span style="font-size:12px;" class="text-primary">(maximum 11 Alphanumeric)</span><span class="span"> *</span></label>
                                                    <input type="text" class="form-control" name="domtic_ifsc" id="domtic_ifsc" placeholder="Enter IFSC Code" maxlength="11" value="" autocomplete="off" oninput="this.value = this.value.replace(/[^a-zA-Z0-9]/g, '')">
                                                </div>
                                                <div class="col-md-12" id="errordomtic_ifsc" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="domtic_ifscmsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="internationaldtls" style='display: none;'>
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="intrntnal_account_no">Account Number</label><span class="span"> *</span>
                                                    <div class="password-wrapper">
                                                        <input type="text" class="form-control numbr masked-input check" name="intrntnal_account_no" id="intrntnal_account_no" oninput="this.value = this.value.toUpperCase();" placeholder="Enter Account Number" maxlength="20" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                                                        <span class="toggle-eye toggleaccunt">
                                                            <i class="fa fa-eye" class='eye'></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" id="errorintrntnal_account_no" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="intrntnal_account_nomsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="reenter_intrnal_account_no">Re enter Account Number</label><span class="span"> *</span>
                                                    <input type="text" class="form-control numbr" name="reenter_intrnal_account_no" id="reenter_intrnal_account_no" placeholder="ReEnter Account Number" oninput="this.value = this.value.toUpperCase();" maxlength="20" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                                                </div>
                                                <div class="col-md-12" id="errorreenter_intrnal_account_no" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="reenter_intrnal_account_nomsg"></strong>
                                                </div>
                                                <div class="accountMismatchError" style="color: red; font-size: 12px; display: none; text-align: center;">
                                                    International account numbers do not match.
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="intrntnal_banknm">Bank Name</label><span class="span"> *</span>
                                                    <input type="text" class="form-control alphbt" name="intrntnal_banknm" id="intrntnal_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" value="" autocomplete="off">
                                                </div>
                                                <div class="col-md-12" id="errorintrntnal_banknm" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="intrntnal_banknmmsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="intrntnal_branchnam">Branch Name</label><span class="span"> *</span>
                                                    <input type="text" class="form-control" name="intrntnal_branchnam" id="intrntnal_branchnam" placeholder="Enter Branch Name" value="" autocomplete="off">
                                                </div>
                                                <div class="col-md-12" id="errorintrntnal_branchnam" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="intrntnal_branchnammsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12" id="swift_codedtls">
                                                <div class="form-group">
                                                    <label for="swift_code">SWIFT Code</label><span class="span"> *</span>
                                                    <input type="text" class="form-control" name="swift_code" id="swift_code" placeholder="Enter SWIFT Code" value="" autocomplete="off">
                                                </div>
                                                <div class="col-md-12" id="errorswift_code," style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="swift_codemsg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <br />
                            <div class="row">
                                <div class="col-lg-12 text-right">
                                    <?php
                                    if (isset($_GET['opid']) && $_GET['opid'] != "") {
                                        echo "<button type='submit' class='btn btn-success btn-xs validsubmit' name='replacebtn' id='replacebtn'> Replace </button>";
                                        echo "<input type='hidden' name='hidoptrid' id='hidoptrid' value='$optrid' readonly />";
                                    } else {
                                        echo "<button type='submit' class='btn btn-success btn-xs validsubmit' name='sbmtbtn' id='sbmtbtn'> Save Details </button>";
                                    } ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    // Form Validation
    $(document).ready(function() {
        $("#sbmtbtn").click(function() {
            var oprtrnm = $("#txtoptrname").val();
            var father_nm = $("#txtfathername").val();
            var dob = $("#txtdob").val();
            var contact_no = $("#txtcontno").val();
            var permant_addrs = $("#txtaddrs").val().trim();
            var message = $("#txtmsg").val().trim();

            var org_nm = $("#org").val();
            var prj_nm = $("#selprojname").val();
            var subprj_nm = $("#selsubprj").val();
            var state = $("#selstate").val();
            var district = $("#seldist").val();
            var block = $("#selblock").val();
            var gampach = $("#selgp").val();
            var village = $("#selvillage").val();
            var habitat = $("#selhabitat").val();
            var unitassgnInput = $("#txtunitassgn");
            var handover = parseInt($("#txtunithandover").val()) || 0;
            var avbleunit = parseInt($("#txtunitavailable").val()) || 0;
            var assigned = parseInt($("#txtunitassgn").val()) || 0;
            var attach = $("#txtagrmnt").val();

            var from_dt = $("#txtfromdt").val();
            var to_dt = $("#txttodt").val();
            var pay_mode = $("#selpaymode").val();
            var txtpanno = $("#txtpanno").val();
            var adhar_no = $("#txtaadharno").val();
            var relation = $("#txtrelation").val();

            var subtype = $("#selsubtype").val();
            var beneficiary_nm = $("#txtbenfname").val();
            var accunt_type = $("#selacctype").val();
            var domtic_account_no = $("#domtic_account_no").val();
            var domtic_reaccount_no = $("#reenter_account_no").val();
            var domtic_banknm = $("#domtic_banknm").val();
            var domtic_branchnam = $("#domtic_branchnam").val();
            var domtic_ifsc = $("#domtic_ifsc").val();
            var intrntnal_account_no = $("#intrntnal_account_no").val();
            var intrntnal_reaccount_no = $("#reenter_intrnal_account_no").val();
            var intrntnal_banknm = $("#intrntnal_banknm").val();
            var intrntnal_branchnam = $("#intrntnal_branchnam").val();
            var swift_code = $("#swift_code").val();
            var bnkdtls_attch = $("#bnkdtls_attch").val();
            var bhimscrnshot_attch = $("#bhimscrnshot_attch").val();
            var ibanRegex = /^[A-Z]{2}[0-9]{2}[A-Z0-9]{11,30}$/;

            function validatePAN(pan) {
                const panPattern = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
                return panPattern.test(pan);
            }

            function validateADHAR(adhar) {
                const adharPattern = /^\d{12}$/;
                return adharPattern.test(adhar);
            }

            // // START: Field Validations
            if (oprtrnm == '') {
                $('#txtoptrname').css("border", "2px solid #ec1313");
                $('#oprtermsg').html("Enter operator name !").show().delay(4000).fadeOut();
                return false;
            } else if (father_nm == '') {
                $('#txtfathername').css("border", "2px solid #ec1313");
                $('#fathermsg').html("Enter Father's name !").show().delay(4000).fadeOut();
                return false;
            } else if (dob == '') {
                $('#txtdob').css("border", "2px solid #ec1313");
                $('#dobmsg').html("Enter dob !").show().delay(4000).fadeOut();
                return false;
            } else {
                var today = new Date();
                var parts = dob.split("-");
                var dobFormatted = parts[2] + "-" + parts[1] + "-" + parts[0];
                var dateParts = dobFormatted.split("-");
                var birthDate = new Date(parseInt(dateParts[0]), parseInt(dateParts[1]) - 1, parseInt(dateParts[2]));
                var age = today.getFullYear() - birthDate.getFullYear();

                var m = today.getMonth() - birthDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }

                if (age < 18) {
                    $('#txtdob').css("border", "2px solid #ec1313");
                    $('#dobmsg').html("Age must be 18 years or above!").show().delay(5000).fadeOut();
                    return false;
                }
            }
            if (contact_no == '') {
                $('#txtcontno').css("border", "2px solid #ec1313");
                $('#contctmsg').html("Enter Valid contact no. !").show().delay(4000).fadeOut();
                return false;
            } else if (permant_addrs == '') {
                $('#txtaddrs').css("border", "2px solid #ec1313");
                $('#addrsmsg').html("Enter address here !").show().delay(4000).fadeOut();
                return false;
            } else if (message == '') {
                $('#txtmsg').css("border", "2px solid #ec1313");
                $('#msgbox').html("Write your message here !").show().delay(4000).fadeOut();
                return false;
            } else if (org_nm == '') {
                $('#org').css("border", "2px solid #ec1313");
                $('#orgmsg').html("Select Organisation !").show().delay(4000).fadeOut();
                return false;
            } else if (prj_nm == '') {
                $('#selprojname').css("border", "2px solid #ec1313");
                $('#projmsg').html("Select Project !").show().delay(4000).fadeOut();
                return false;
            } else if (subprj_nm == '') {
                $('#selsubprj').css("border", "2px solid #ec1313");
                $('#subprojmsg').html("Select Sub Project !").show().delay(4000).fadeOut();
                return false;
            } else if (state == '') {
                $('#selstate').css("border", "2px solid #ec1313");
                $('#statemsg').html("Select State !").show().delay(4000).fadeOut();
                return false;
            } else if (district == '') {
                $('#seldist').css("border", "2px solid #ec1313");
                $('#distmsg').html("Select District !").show().delay(4000).fadeOut();
                return false;
            } else if (block == '') {
                $('#selblock').css("border", "2px solid #ec1313");
                $('#blockmsg').html("Select Block !").show().delay(4000).fadeOut();
                return false;
            } else if (gampach == '') {
                $('#selgp').css("border", "2px solid #ec1313");
                $('#gpmsg').html("Select Grampanchayat !").show().delay(4000).fadeOut();
                return false;
            } else if (village == '') {
                $('#selvillage').css("border", "2px solid #ec1313");
                $('#villagemsg').html("Select Village !").show().delay(4000).fadeOut();
                return false;
            } else if (habitat == '') {
                $('#selhabitat').css("border", "2px solid #ec1313");
                $('#habitatmsg').html("Select Habitat !").show().delay(4000).fadeOut();
                return false;
            } else if (handover <= 0) {
                if (unitassgnInput.val() === '' || isNaN(assigned) || assigned <= 0) {
                    unitassgnInput.css("border", "2px solid #ec1313");
                    $('#unitassgnmsg').html("Unit assign cannot be blank or negative!").show().delay(4000).fadeOut();
                    return false;
                } else if (assigned > handover) {
                    alert("Assigned Unit is more than Handover Unit");
                    unitassgnInput.val('');
                    return false;
                } else if (assigned > avbleunit) {
                    alert("Assigned Unit is more than Available Unit");
                    unitassgnInput.val('');
                    return false;
                }
            }

            // ATTACHMENT VALIDATION
            if (attach == '') {
                $('#txtagrmnt').css("border", "2px solid #ec1313");
                $('#attachmsg').html("Provide agreement attachment !").show().delay(4000).fadeOut();
                return false;
            } else {
                var file = $('#txtagrmnt')[0].files[0];
                var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.pdf)$/i;

                // Check extension
                if (!allowedExtensions.exec(attach)) {
                    alert("Invalid file format! Only JPG, JPEG, PNG, or PDF files are allowed.");
                    $('#txtagrmnt').val('');
                    return false;
                }

                // Check size (max 2MB = 2 * 1024 * 1024 bytes)
                if (file.size > 2 * 1024 * 1024) {
                    alert("File size must be less than or equal to 2 MB.");
                    $('#txtagrmnt').val('');
                    return false;
                }
            }


            if (from_dt == '') {
                $('#txtfromdt').css("border", "2px solid #ec1313");
                $('#fromdtmsg').html("Provide From date !").show().delay(4000).fadeOut();
                return false;
            } else if (to_dt == '') {
                $('#txttodt').css("border", "2px solid #ec1313");
                $('#todtmsg').html("Provide To date !").show().delay(4000).fadeOut();
                return false;
            } else if (pay_mode == '') {
                $('#selpaymode').css("border", "2px solid #ec1313");
                $('#paymodemsg').html("Select Payment Mode !").show().delay(4000).fadeOut();
                return false;
            } else if (adhar_no == '' || !validateADHAR(adhar_no)) {
                $("#adhar_nomsg").html("! Invalid Adhar Number Format.").show().delay(6000).fadeOut();
                $('#txtaadharno').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (txtpanno == '' || !validatePAN(txtpanno)) {
                $("#txtpannomsg").html("! Invalid Pan Number Format.").show().delay(6000).fadeOut();
                $('#txtpanno').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (subtype == '') {
                $('#selsubtype').css("border", "2px solid #ec1313");
                $('#subtypemsg').html("Enter Subtypes !").show().delay(4000).fadeOut();
                return false;
            } else if (beneficiary_nm == '') {
                $('#txtbenfname').css("border", "2px solid #ec1313");
                $('#benifmsg').html("Enter Benificiary Name !").show().delay(4000).fadeOut();
                return false;
            } else if (accunt_type == '') {
                $('#selacctype').css("border", "2px solid #ec1313");
                $('#acctypemsg').html("Select Account Type !").show().delay(4000).fadeOut();
                return false;
            }

            // Domestic Account Validations
            if (accunt_type === 'Domestic') {
                if (domtic_account_no == '') {
                    $('#domtic_account_nomsg').html("Enter The Account Number !");
                    $('#errordomtic_account_no').show().delay(6000).fadeOut();
                    $('#domtic_account_no').focus();
                    return false;
                } else if (!/^\d{9,18}$/.test(domtic_account_no)) {
                    $('#domtic_account_nomsg').html("Account number must be 9 to 18 digits only!");
                    $('#errordomtic_account_no').show().delay(6000).fadeOut();
                    $('#domtic_account_no').focus();
                    return false;
                } else if (domtic_reaccount_no == '') {
                    $('#reenter_account_nomsg').html("Enter The Account Number !");
                    $('#errorreenter_account_no').show().delay(6000).fadeOut();
                    $('#reenter_account_no').focus();
                    return false;
                } else if (domtic_reaccount_no != domtic_account_no) {
                    $('#reenter_account_nomsg').html("Account number and Re-enter account number does not match !");
                    $('#errorreenter_account_no').show().delay(6000).fadeOut();
                    $('#reenter_account_no').focus();
                    return false;
                } else if (domtic_banknm == '') {
                    $('#domtic_banknmmsg').html("Enter The Bank Name !");
                    $('#errordomtic_banknm').show().delay(6000).fadeOut();
                    $('#domtic_banknm').focus();
                    return false;
                } else if (domtic_branchnam == '') {
                    $('#domtic_branchnammsg').html("Enter The Branch Name !");
                    $('#errordomtic_branchnam').show().delay(6000).fadeOut();
                    $('#domtic_branchnam').focus();
                    return false;
                } else
                if (domtic_ifsc == '') {
                    $('#domtic_ifscmsg').html("Enter The IFSC Code !");
                    $('#errordomtic_ifsc').show().delay(6000).fadeOut();
                    $('#domtic_ifsc').focus();
                    return false;
                } else if (!/^[A-Z]{4}0[A-Z0-9]{6}$/.test(domtic_ifsc)) {
                    $('#domtic_ifscmsg').html("Invalid IFSC Code! Must be 11 characters (e.g., ABCD0XXXXXX) with no special characters.");
                    $('#errordomtic_ifsc').show().delay(6000).fadeOut();
                    $('#domtic_ifsc').focus();
                    return false;
                }

            }

            // International Account Validations
            if (accunt_type === 'International') {
                if (intrntnal_account_no == '') {
                    $('#intrntnal_account_nomsg').html("Enter The Account Number !");
                    $('#errorintrntnal_account_no').show().delay(6000).fadeOut();
                    $('#intrntnal_account_no').focus();
                    return false;
                } else if (!ibanRegex.test(intrntnal_account_no)) {
                    $('#intrntnal_account_nomsg').html("Enter a valid International Account Number (IBAN)!");
                    $('#errorintrntnal_account_no').show().delay(6000).fadeOut();
                    $('#intrntnal_account_no').focus();
                    return false;
                } else if (intrntnal_reaccount_no == '') {
                    $('#reenter_intrnal_account_nomsg').html("Enter The Account Number !");
                    $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
                    $('#reenter_intrnal_account_no').focus();
                    return false;
                } else if (intrntnal_reaccount_no != intrntnal_account_no) {
                    $('#reenter_intrnal_account_nomsg').html("Account number and Re-enter account number does not match !");
                    $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
                    $('#reenter_intrnal_account_no').focus();
                    return false;
                } else if (intrntnal_banknm == '') {
                    $('#intrntnal_banknmmsg').html("Enter The Bank Name !");
                    $('#errorintrntnal_banknm').show().delay(6000).fadeOut();
                    $('#intrntnal_banknm').focus();
                    return false;
                } else if (intrntnal_branchnam == '') {
                    $('#intrntnal_branchnammsg').html("Enter The Branch Name !");
                    $('#errorintrntnal_branchnam').show().delay(6000).fadeOut();
                    $('#intrntnal_branchnam').focus();
                    return false;
                } else if (swift_code == '') {
                    $('#swift_codemsg').html("Enter The SWIFT Code !");
                    $('#errorswift_code').show().delay(6000).fadeOut();
                    $('#swift_code').focus();
                    return false;
                }
            }

            if (relation == '') {
                $('#txtrelation').css("border", "2px solid #ec1313");
                $('#relationmsg').html("Fill this field !").show().delay(4000).fadeOut();
                return false;
            }

            // Validate Bank Details Attachment
            if (bnkdtls_attch == '') {
                $('#bnkdtls_attchmsg').html("Provide Bank Details Attachment !");
                $('#errorbnkdtls_attch').show().delay(6000).fadeOut();
                $('#bnkdtls_attch').focus();
                return false;
            } else {
                var bnkFile = $('#bnkdtls_attch')[0].files[0];
                var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;

                if (!allowedExtensions.exec(bnkdtls_attch)) {
                    alert("Invalid format for Bank Details Attachment! Only JPG, JPEG, PNG, or PDF files are allowed.");
                    $('#bnkdtls_attch').val('');
                    return false;
                }

                if (bnkFile.size > 2 * 1024 * 1024) {
                    alert("Bank Details Attachment must be 2 MB or less.");
                    $('#bnkdtls_attch').val('');
                    return false;
                }
            }

            // Validate BHIM Screenshot Attachment
            if (bhimscrnshot_attch == '') {
                $('#bhimscrnshot_attchmsg').html("Provide Bhim Screenshot Attachment !");
                $('#errorbhimscrnshot_attch').show().delay(6000).fadeOut();
                replacebt
                $('#bhimscrnshot_attch').focus();
                return false;
            } else {
                var bhimFile = $('#bhimscrnshot_attch')[0].files[0];

                if (!allowedExtensions.exec(bhimscrnshot_attch)) {
                    alert("Invalid format for BHIM Screenshot! Only JPG, JPEG, PNG, or PDF files are allowed.");
                    $('#bhimscrnshot_attch').val('');
                    return false;
                }

                if (bhimFile.size > 2 * 1024 * 1024) {
                    alert("BHIM Screenshot must be 2 MB or less.");
                    $('#bhimscrnshot_attch').val('');
                    return false;
                }
            }
            return true;
        });


        $("#replacebtn").click(function() {
            var oprtrnm = $("#txtoptrname").val();
            var father_nm = $("#txtfathername").val();
            var repldob = $("#txtrepldob").val();
            var contact_no = $("#txtcontno").val();
            var permant_addrs = $("#txtaddrs").val().trim();
            var message = $("#txtmsg").val().trim();

            var replfrom_dt = $("#txtreplfromdt").val();
            var pay_mode = $("#selpaymode").val();
            var txtpanno = $("#txtpanno").val();
            var adhar_no = $("#txtaadharno").val();
            var relation = $("#txtrelation").val();

            var subtype = $("#selsubtype").val();
            var beneficiary_nm = $("#txtbenfname").val();
            var accunt_type = $("#selacctype").val();
            var domtic_account_no = $("#domtic_account_no").val();
            var domtic_reaccount_no = $("#reenter_account_no").val();
            var domtic_banknm = $("#domtic_banknm").val();
            var domtic_branchnam = $("#domtic_branchnam").val();
            var domtic_ifsc = $("#domtic_ifsc").val();
            var intrntnal_account_no = $("#intrntnal_account_no").val();
            var intrntnal_reaccount_no = $("#reenter_intrnal_account_no").val();
            var intrntnal_banknm = $("#intrntnal_banknm").val();
            var intrntnal_branchnam = $("#intrntnal_branchnam").val();
            var swift_code = $("#swift_code").val();
            var bnkdtls_attch = $("#bnkdtls_attch").val();
            var bhimscrnshot_attch = $("#bhimscrnshot_attch").val();

            function validatePAN(pan) {
                const panPattern = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
                return panPattern.test(pan);
            }

            function validateADHAR(adhar) {
                const adharPattern = /^\d{12}$/;
                return adharPattern.test(adhar);
            }

            if (oprtrnm == '') {
                $('#txtoptrname').css("border", "2px solid #ec1313");
                $('#oprtermsg').html("Enter operator name !").show().delay(4000).fadeOut();
                return false;
            } else if (father_nm == '') {
                $('#txtfathername').css("border", "2px solid #ec1313");
                $('#fathermsg').html("Enter Father's name !").show().delay(4000).fadeOut();
                return false;
            } else if (repldob == '') {
                $('#txtrepldob').css("border", "2px solid #ec1313");
                $('#repldobmsg').html("Enter dob !").show().delay(4000).fadeOut();
                return false;
            } else if (contact_no == '') {
                $('#txtcontno').css("border", "2px solid #ec1313");
                $('#contctmsg').html("Enter Valid contact no. !").show().delay(4000).fadeOut();
                return false;
            } else if (permant_addrs == '') {
                $('#txtaddrs').css("border", "2px solid #ec1313");
                $('#addrsmsg').html("Enter address here !").show().delay(4000).fadeOut();
                return false;
            } else if (message == '') {
                $('#txtmsg').css("border", "2px solid #ec1313");
                $('#msgbox').html("Write your message here !").show().delay(4000).fadeOut();
                return false;
            } else if (replfrom_dt == '') {
                $('#txtreplfromdt').css("border", "2px solid #ec1313");
                $('#replfromdtmsg').html("Provide From date !").show().delay(4000).fadeOut();
                return false;
            } else if (pay_mode == '') {
                $('#selpaymode').css("border", "2px solid #ec1313");
                $('#paymodemsg').html("Select Payment Mode !").show().delay(4000).fadeOut();
                return false;
            } else if (adhar_no == '' || !validateADHAR(adhar_no)) {
                $("#adhar_nomsg").html("! Invalid Adhar Number Format.").show().delay(6000).fadeOut();
                $('#txtaadharno').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (txtpanno == '' || !validatePAN(txtpanno)) {
                $("#txtpannomsg").html("! Invalid Pan Number Format.").show().delay(6000).fadeOut();
                $('#txtpanno').css("border", "1px solid #ec1313").focus();
                return false;
            } else if (subtype == '') {
                $('#selsubtype').css("border", "2px solid #ec1313");
                $('#subtypemsg').html("Enter Subtypes !").show().delay(4000).fadeOut();
                return false;
            } else if (beneficiary_nm == '') {
                $('#txtbenfname').css("border", "2px solid #ec1313");
                $('#benifmsg').html("Enter Benificiary Name !").show().delay(4000).fadeOut();
                return false;
            } else if (accunt_type == '') {
                $('#selacctype').css("border", "2px solid #ec1313");
                $('#acctypemsg').html("Select Account Type !").show().delay(4000).fadeOut();
                return false;
            }
            // Domestic Account Validations
            if (accunt_type === 'Domestic') {
                if (domtic_account_no == '') {
                    $('#domtic_account_nomsg').html("Enter The Account Number !");
                    $('#errordomtic_account_no').show().delay(6000).fadeOut();
                    $('#domtic_account_no').focus();
                    return false;
                } else if (domtic_reaccount_no == '') {
                    $('#reenter_account_nomsg').html("Enter The Account Number !");
                    $('#errorreenter_account_no').show().delay(6000).fadeOut();
                    $('#reenter_account_no').focus();
                    return false;
                } else if (domtic_reaccount_no != domtic_account_no) {
                    $('#reenter_account_nomsg').html("Account number and Re-enter account number does not match !");
                    $('#errorreenter_account_no').show().delay(6000).fadeOut();
                    $('#reenter_account_no').focus();
                    return false;
                } else if (domtic_banknm == '') {
                    $('#domtic_banknmmsg').html("Enter The Bank Name !");
                    $('#errordomtic_banknm').show().delay(6000).fadeOut();
                    $('#domtic_banknm').focus();
                    return false;
                } else if (domtic_branchnam == '') {
                    $('#domtic_branchnammsg').html("Enter The Branch Name !");
                    $('#errordomtic_branchnam').show().delay(6000).fadeOut();
                    $('#domtic_branchnam').focus();
                    return false;
                } else if (domtic_ifsc == '') {
                    $('#domtic_ifscmsg').html("Enter The IFSC Code !");
                    $('#errordomtic_ifsc').show().delay(6000).fadeOut();
                    $('#domtic_ifsc').focus();
                    return false;
                }
            }

            // International Account Validations
            if (accunt_type === 'International') {
                if (intrntnal_account_no == '') {
                    $('#intrntnal_account_nomsg').html("Enter The Account Number !");
                    $('#errorintrntnal_account_no').show().delay(6000).fadeOut();
                    $('#intrntnal_account_no').focus();
                    return false;
                } else if (intrntnal_reaccount_no == '') {
                    $('#reenter_intrnal_account_nomsg').html("Enter The Account Number !");
                    $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
                    $('#reenter_intrnal_account_no').focus();
                    return false;
                } else if (intrntnal_reaccount_no != intrntnal_account_no) {
                    $('#reenter_intrnal_account_nomsg').html("Account number and Re-enter account number does not match !");
                    $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
                    $('#reenter_intrnal_account_no').focus();
                    return false;
                } else if (intrntnal_banknm == '') {
                    $('#intrntnal_banknmmsg').html("Enter The Bank Name !");
                    $('#errorintrntnal_banknm').show().delay(6000).fadeOut();
                    $('#intrntnal_banknm').focus();
                    return false;
                } else if (intrntnal_branchnam == '') {
                    $('#intrntnal_branchnammsg').html("Enter The Branch Name !");
                    $('#errorintrntnal_branchnam').show().delay(6000).fadeOut();
                    $('#intrntnal_branchnam').focus();
                    return false;
                } else if (swift_code == '') {
                    $('#swift_codemsg').html("Enter The SWIFT Code !");
                    $('#errorswift_code').show().delay(6000).fadeOut();
                    $('#swift_code').focus();
                    return false;
                }
            }

            if (relation == '') {
                $('#txtrelation').css("border", "2px solid #ec1313");
                $('#relationmsg').html("Fill this field !").show().delay(4000).fadeOut();
                return false;
            }

            // Validate Bank Details Attachment
            if (bnkdtls_attch == '') {
                $('#bnkdtls_attchmsg').html("Provide Bank Details Attachment !");
                $('#errorbnkdtls_attch').show().delay(6000).fadeOut();
                $('#bnkdtls_attch').focus();
                return false;
            } else {
                var bnkFile = $('#bnkdtls_attch')[0].files[0];
                var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;

                if (!allowedExtensions.exec(bnkdtls_attch)) {
                    alert("Invalid format for Bank Details Attachment! Only JPG, JPEG, PNG, or PDF files are allowed.");
                    $('#bnkdtls_attch').val('');
                    return false;
                }

                if (bnkFile.size > 2 * 1024 * 1024) {
                    alert("Bank Details Attachment must be 2 MB or less.");
                    $('#bnkdtls_attch').val('');
                    return false;
                }
            }

            // Validate BHIM Screenshot Attachment
            if (bhimscrnshot_attch == '') {
                $('#bhimscrnshot_attchmsg').html("Provide Bhim Screenshot Attachment !");
                $('#errorbhimscrnshot_attch').show().delay(6000).fadeOut();
                $('#bhimscrnshot_attch').focus();
                return false;
            } else {
                var bhimFile = $('#bhimscrnshot_attch')[0].files[0];

                if (!allowedExtensions.exec(bhimscrnshot_attch)) {
                    alert("Invalid format for BHIM Screenshot! Only JPG, JPEG, PNG, or PDF files are allowed.");
                    $('#bhimscrnshot_attch').val('');
                    return false;
                }

                if (bhimFile.size > 2 * 1024 * 1024) {
                    alert("BHIM Screenshot must be 2 MB or less.");
                    $('#bhimscrnshot_attch').val('');
                    return false;
                }
            }
            return true;
        });
    });
</script>
<script type="text/javascript">
    const requestDate = document.getElementById('from_date').value;
    const toDateInput = document.getElementById('txttodt').value;
    const dateInput = document.getElementById('txtreplfromdt');

    let formattedToDate = "";

    const parts = toDateInput.split('-');
    if (parts.length === 3) {
        const day = parts[0];
        const month = parts[1];
        const year = parts[2];

        const toDateObj = new Date(`${year}-${month}-${day}`);
        formattedToDate = `${year}-${month.padStart(2, '0')}-${day.padStart(2, '0')}`;
    }

    if (dateInput && formattedToDate) {
        dateInput.min = requestDate;
        dateInput.max = formattedToDate;
    }
</script>
<script language="javascript">
    $(document).ready(function() {
        $('#selacctype').change(function() {
            if (this.value == 'Domestic') {
                $('#domesticdtls').show();
                $('#internationaldtls').hide();
            } else if (this.value == 'International') {
                $('#internationaldtls').show();
                $('#domesticdtls').hide();
            } else {
                $('#domesticdtls').hide();
                $('#internationaldtls').hide();
            }
        });
        //Fetching Project Name
        $('#org').on('change', function() {
            $("#selprojname,#selsubprj,#selstate,#seldist,#selblock,#selgp,#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var orgVal = $(this).val();
            if (!orgVal) {
                return;
            }

            $.ajax({
                url: "operatorajax.php",
                type: "GET",
                data: {
                    org_id: orgVal
                },
                success: function(data) {

                    if (data && data.trim() !== '') {
                        $("#selprojname").html(data);
                    } else {
                        $("#selprojname").html('<option value="">No Project Available</option>');
                    }

                },
                error: function() {
                    $("#selprojname").html('<option value="">Error loading projects</option>');
                }
            });
        });

        //Fetching Sub Project Name
        $('#selprojname').on('change', function() {
            $("#selsubprj,#selstate,#seldist,#selblock,#selgp,#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var prjVal = $("#selprojname").val();
            var aarval = prjVal.split("#");
            var optVal = aarval[0];

            $.ajax({
                url: "operatorajax.php",
                type: "GET",
                data: {
                    proj_id: optVal
                },
                success: function(data) {
                    if (data && data.trim() !== '') {
                        $("#selsubprj").html(data);
                    } else {
                        $("#selsubprj").html('<option value="">--Select--</option>');
                    }
                }
            });
        });

        //Fetching state name from sub project
        $('#selsubprj').on('change', function() {
            $("#selstate,#seldist,#selblock,#selgp,#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var subprjVal = $("#selsubprj").val();
            var aarval = subprjVal.split("#");
            var optVal = aarval[0];

            $.ajax({
                url: "operatorajax.php",
                type: "GET",
                data: {
                    subproj_id: optVal
                },
                success: function(data) {
                    $("#selstate").html(data);
                }
            });
        });

        //Fetching Project's State Name
        /* var state_name = "statename";
        $.get("operator_payment/operatorajax.php", {stnm:state_name} , function(data){
          $("#selstate").html(data);
        }); */

        //Fetching Project's District Name
        $('#selstate').on('change', function() {
            $("#seldist,#selblock,#selgp,#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var stateid = $("#selstate").val();
            $.get("operatorajax.php", {
                dist_stid: stateid
            }, function(data) {
                $("#seldist").html(data);
            });
        });

        //Fetching Project's Block Name
        $('#seldist').on('change', function() {
            $("#selblock,#selgp,#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var distictid = $("#seldist").val();

            if (distictid != "") {
                $.get("operatorajax.php", {
                    blk_distid: distictid
                }, function(data) {
                    $("#selblock").html(data);
                });
            }
        });

        //Fetching Project's GP Name
        $('#selblock').on('change', function() {
            $("#selgp,#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var blockid = $("#selblock").val();

            if (blockid != "") {
                $.get("operatorajax.php", {
                    gp_blkid: blockid
                }, function(data) {
                    $("#selgp").html(data);
                });
            }
        });

        //Fetching Project's Village Name
        $('#selgp').on('change', function() {
            $("#selvillage,#selhabitat")
                .html('<option value="">--Select--</option>');
            var gpid = $("#selgp").val();

            if (gpid != "") {
                $.get("operatorajax.php", {
                    vlg_gpid: gpid
                }, function(data) {
                    $("#selvillage").html(data);
                });
            }
        });

        //Fetching Project's Habitat Name
        $('#selvillage').on('change', function() {
            $("#selhabitat")
                .html('<option value="">--Select--</option>');
            var villageid = $("#selvillage").val();

            if (villageid != "") {
                $.get("operatorajax.php", {
                    hbit_villageid: villageid
                }, function(data) {
                    $("#selhabitat").html(data);
                });
            }
        });

        //Auto setting Project name during operator replace case
        var selprojname = $("#selprojname option:selected").text();
        if (selprojname != "" || selprojname != null) {
            $("#hidprjname").val(selprojname);
        }

        //Auto setting sub-project name during operator replace case
        var selsubprj = $("#selsubprj option:selected").text();
        if (selsubprj != "" || selsubprj != null) {
            $("#hidsbprjname").val(selsubprj);
        }

    });

    function getProjectName() {
        var selprojname = $("#selprojname option:selected").text();
        $("#hidprjname").val(selprojname);
    }

    function getSubProjectName() {
        var selsubprj = $("#selsubprj option:selected").text();
        $("#hidsbprjname").val(selsubprj);
    }

    function getTotalUnit() {
        $("#txtunit").val('');
        $("#txtunithandover").val('');
        $("#txttotalunitassign").val('');
        $("#txtunitavailable").val('');

        dataObj = new Object();
        dataObj.projectname = $("#selprojname").val();
        dataObj.subprojectname = $("#selsubprj").val();
        dataObj.state = $("#selstate").val();
        dataObj.district = $("#seldist").val();
        dataObj.block = $("#selblock").val();
        dataObj.panchayat = $("#selgp").val();
        dataObj.village = $("#selvillage").val();
        //dataObj.habitat = $("#selhabitat").val();
        var postData = $.param(dataObj);

        var habitatdata = $("#selhabitat").val();

        if ($("#selvillage").val() != "") {
            $.ajax({
                url: "operatorajax.php",
                type: "POST",
                data: {
                    post_data: postData,
                    habitatdetails: habitatdata
                },
                success: function(resp) {
                    var result = resp.split("#");
                    $("#txtunit").val(result[0]);
                    $("#txtunithandover").val(result[1]);
                    $("#txttotalunitassign").val(result[2]);
                    $("#txtunitavailable").val(result[3]);

                    var unithandover = result[1];
                    if (unithandover == 0) {
                        $('#txtunitassgn').prop("readonly", true);
                    } else {
                        $('#txtunitassgn').prop('readonly', false);
                    }
                    //checkTotalAssign();
                }
            });
        }
    }
    $('.check').on('blur', function() {

        var field = $(this);
        var field_name = field.attr('name');
        var field_value = field.val();

        if (field_value !== '') {
            $.ajax({
                url: 'operatorajax.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    field_name: field_name,
                    value: field_value,
                    action_validaion: 'check_exists'
                },
                success: function(response) {
                    field.next('.error').remove();
                    if (response.status == 'errorMsg') {
                        field.after('<strong class="error" style="color:red;">' + response.message + '</strong>');
                    }
                    if ($('.error').length > 0) {
                        $('button[type="submit"]').prop('disabled', true);
                    } else {
                        $('button[type="submit"]').prop('disabled', false);
                    }
                }
            });
        }

    });

    function blockManualInput(id) {
        const element = document.getElementById(id);
        if (!element) {
            console.warn('Element not found: ' + id);
            return;
        }

        element.addEventListener('keydown', function(event) {
            event.preventDefault(); // Blocks all key input including arrow keys
        });

        element.addEventListener('paste', function(event) {
            event.preventDefault(); // Blocks pasting
        });
    }
    blockManualInput('txtdob');
    blockManualInput('txtrepldob');
    blockManualInput('txtfromdt');
    blockManualInput('txtreplfromdt');
    blockManualInput('txttodt');

    $(function() {
        function initializeDatePicker(selector) {
            $(selector).datetimepicker({
                allowInputToggle: true,
                showClose: true,
                showClear: true,
                showTodayButton: true,
                format: 'DD-MM-YYYY',
                icons: {
                    time: 'fa-sharp fa-solid fa-alarm-clock',
                    date: 'fa-duotone fa-trash-can',
                    up: 'fa fa-chevron-up',
                    down: 'fa fa-chevron-down',
                    previous: 'fa fa-chevron-left',
                    next: 'fa fa-chevron-right',
                    today: 'fa fa-chevron-up',
                    clear: 'fa fa-trash',
                    close: 'fa fa-close'
                },
            });
        }

        initializeDatePicker('#txtfromdt');
        initializeDatePicker('#txttodt');
        initializeDatePicker('#txtdob');
        initializeDatePicker('#txtrepfromdt');

        $('#txtfromdt').on('dp.change', function(e) {
            var date1 = moment(e.date, 'DD/MM/YYYY HH:mm:ss'); // 24-hour format
            if (date1.isValid()) {
                $('#txttodt').data("DateTimePicker").minDate(date1);
            } else {
                $('#txttodt').data("DateTimePicker").maxDate(false);
            }
        });

        $('#txtfromdt').on('dp.change', function(e) {
            var fromDate = e.date;
            if (fromDate) {
                var toDate = moment(fromDate).add(30, 'days');
                var toDateTimePicker = $('#txttodt').data('DateTimePicker');
                toDateTimePicker.minDate(toDate);
                toDateTimePicker.date(toDate);
            }
        });
        // function to show the account number
        $('.toggleaccunt').on('click', function() {
            const wrapper = $(this).closest('.password-wrapper');
            const input = wrapper.find('input');
            const icon = $(this).find('.eye');

            if (input.hasClass('masked-input')) {
                input.removeClass('masked-input');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.addClass('masked-input');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
    });
</script>