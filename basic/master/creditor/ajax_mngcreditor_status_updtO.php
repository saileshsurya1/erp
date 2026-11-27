<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('status_updt.php');
date_default_timezone_set("Asia/Calcutta");
?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}

// for approve
if ($action == 'approve') {
    $msg = $_POST['appr_msg'];
    $menuid = $_POST['menu_id'];
    $status = $_POST['status'];
    $creator = $_POST['creator'];
    $history_table_fk_id = $_POST['prj_sup_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_POST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $approve_stage_no = $getstage_details->stage_no;
        $remarks = getdynamicRemarks($con, $parent_id, $approve_stage_no);
    }
    if ($approve_stage_no == 0) {
        $sup_status = 1;
        $updatestage_no = 11;
        //Umesh Code -------------
        // Update pur_supplier with the new_sup_id
        $requestdetails = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id` = '" . $history_table_fk_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $pan = $requestrecord->supplier_pan;
        $check_query = "SELECT `id` FROM `pur_supplier` WHERE `supplier_pan` = '$pan'";
        $check_result = mysqli_query($con, $check_query);
        if (mysqli_num_rows($check_result) > 0 && $pan !='') {
        // If PAN exists, fetch the ID
            $row = mysqli_fetch_assoc($check_result);
            $new_sup_id = $row['id'];
            $update_query = "UPDATE `prj_supplier` SET `new_sup_id` = '$new_sup_id' WHERE `supplier_pan` = '$pan' AND `id` = '$history_table_fk_id'";
            $update_result = mysqli_query($con, $update_query);
        
            $update_id=mysqli_query($con,"UPDATE pur_supplier SET old_id='$history_table_fk_id' WHERE id='$new_sup_id'");
            //Umesh Code -------------
                    // beneficiary added to finance table
        $subtype_name = $_POST['subtype_name'];
        $parent_id = $_POST['prj_sup_id'];
        $created_at = date('Y-m-d H:i:s');
        $created_time = date('H:i:s');
        $bank_sql=mysqli_query($con,"SELECT * FROM `creditor_bank_details` where parent_id='$parent_id' and subtype_name='$subtype_name'");
        if($bank_sql){
            $row = mysqli_fetch_object($bank_sql);
            $benificiary_sql = mysqli_query($con, "INSERT INTO `fin_beneficiary_accuntdtls`(`subtype`, `beneficiary_nm`, `accunt_type`, `account_no`, `banknm`, `branchnam`, `domtic_ifsc`, `swift_code`, `bnkdtls_attch`, `bhimscrnshot_attch`, `reqmsg`, `created_by`, `creation_on`,`apvl_status`,`stage_no`) VALUES ('$row->subtype', '$parent_id', '$row->accunt_type', '$row->account_no', '$row->banknm', '$row->branchnam', '$row->domtic_ifsc', '$row->swift_code', '$row->bnkdtls_attch', '$row->bhimscrnshot_attch', '$row->reqmsg', '$row->created_by', '$row->creation_on','0','0')");
            $last_id = mysqli_insert_id($con);
            if($benificiary_sql){
                mysqli_query($con, "INSERT INTO `fin_beneficiary_accunt_apvl` (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`,`ip_address`,`created_at`,`created_time`,`created_by`, `remarks`,`act_status`, `updated_on`)VALUES('$last_id','0', '$sessionid', '','', '$ip_address', '$created_at','$created_time','$sessionid','','0','$row->creation_on')");
            }
        }
        } else {
            $sup_status = 2;
            $updatestage_no = $approve_stage_no;
        }
        $approve_culumn = "sup_status";
        $main_table = "prj_supplier";
        $history_table = "prj_creditor_history_details";
        $type = "supplier";
        //$ip_address = $_SERVER['REMOTE_ADDR'];

        $sql_query = Set_status_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $sup_status, $updatestage_no, $sessionid, $msg, $remarks, $type, $ip_address);
        if ($sql_query == '1') {
            $empid = $_SESSION['ERP_SESS_ID'];
            $url = "master/creditor/mngcreditor.php";
            $menuid = getMenuById($con, $url);
            $requestdetails = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id` = '" . $history_table_fk_id . "'");
            $requestrecord = mysqli_fetch_object($requestdetails);
            $sup_status = $requestrecord->sup_status;
            $created_by = $requestrecord->created_by;
            $stage_no = $requestrecord->stage_no;
            $deptid = getdeptid($con, $created_by);
            $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
            $egqcr = mysqli_fetch_object($empdetails);
            $creatornm = $egqcr->fullname;
            $project_id = '';
            $subproj_id = '';
            $reqamount = '';
            $req_no = '';
            $request_amount = '';
            $approval_date = date("Y-m-d H:i:s");
            $reciever = getapprover($con, $menuid, $stage_no, $sup_status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
            $notificationmsg = "New Supplier is approved by approver :  " . $creatornm . " and pending for approval in your side"; //notification msg
            saveNotice($con, $history_table_fk_id, "Supplier", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
            echo 1;
        } else if ($sql_query == '2') {
            echo 2;
        }
    }
}

// for reject
if ($action == 'reject') {
    $msg = $_REQUEST['rejct_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $history_table_fk_id = $_REQUEST['prj_sup_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'reject';
    $sup_status = 6;
    $approve_culumn = "sup_status";
    $main_table = "prj_supplier";
    $history_table = "prj_creditor_history_details";
    $type = "supplier";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $updatestage_no = $stage_no;
    $sql_query = Set_status_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $sup_status, $updatestage_no, $sessionid, $msg, $remarks, $type, $ip_address);
    if ($sql_query) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "master/creditor/mngcreditor.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id` = '" . $history_table_fk_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $sup_status = $requestrecord->sup_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr = mysqli_fetch_object($empdetails);
        $creatornm = $egqcr->fullname;
        $project_id = '';
        $subproj_id = '';
        $reqamount = '';
        $req_no = '';
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");
        $reciever = getapprover($con, $menuid, $stage_no, $sup_status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
        $notificationmsg = "Supplier is Rejected by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $history_table_fk_id, "Supplier", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
        echo 1;
    }
}

//for hold
if ($action == 'hold') {
    $msg = $_REQUEST['hold_msg'];
    $hold_days = $_REQUEST['hold_days'];
    $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $history_table_fk_id = $_REQUEST['prj_sup_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'Hold';
    $sup_status = 4;
    $updatestage_no = $stage_no;
    $approve_culumn = "sup_status";
    $main_table = "prj_supplier";
    $history_table = "prj_creditor_history_details";
    $type = "supplier";
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $sql_query = Set_status_hold_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $sup_status, $updatestage_no, $sessionid, $hold_days, $hold_end_date, $msg, $remarks, $type, $ip_address);
    if ($sql_query) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "master/creditor/mngcreditor.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id` = '" . $history_table_fk_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $sup_status = $requestrecord->sup_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr = mysqli_fetch_object($empdetails);
        $creatornm = $egqcr->fullname;
        $project_id = '';
        $subproj_id = '';
        $reqamount = '';
        $req_no = '';
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");
        $reciever = getapprover($con, $menuid, $stage_no, $sup_status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
        $notificationmsg = "Supplier is Holded by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $history_table_fk_id, "Supplier", $req_no, $url, $request_amount, $notificationmsg, $created_by, $empid, $approval_date);
        echo 1;
    }
}

//for release
if ($action == 'release') {
    $msg = $_REQUEST['release_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $history_table_fk_id = $_REQUEST['prj_sup_id'];
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'released';
    $sup_status = 2;
    $updatestage_no = $stage_no;
    $approve_culumn = "sup_status";
    $main_table = "prj_supplier";
    $history_table = "prj_creditor_history_details";
    $type = "supplier";
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $sql_query = Set_status_release_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $sup_status, $updatestage_no, $sessionid, $msg, $remarks, $type, $ip_address);
    if ($sql_query) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "master/creditor/mngcreditor.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id` = '" . $history_table_fk_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $sup_status = $requestrecord->sup_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr = mysqli_fetch_object($empdetails);
        $creatornm = $egqcr->fullname;
        $project_id = '';
        $subproj_id = '';
        $reqamount = '';
        $req_no = '';
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");
        $reciever = getapprover($con, $menuid, $stage_no, $sup_status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
        $notificationmsg = "Supplier is Released by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $history_table_fk_id, "Supplier", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
        echo 1;
    }
}

//for recheck
if ($action == 'recheck') {
    $msg = $_REQUEST['rechk_msg'];
    $menuid = $_REQUEST['menu_id'];
    $status = $_REQUEST['status'];
    $creator = $_REQUEST['creator'];
    $history_table_fk_id = $_REQUEST['prj_sup_id'];
    $dept_id = getdeptid($con, $creator);
    $stage_no = $_REQUEST['stage_no'];
    $tot_stage = getTotalapprovalstage($con, $menuid);
    $created_on = date('Y-m-d H:i:s');
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $cashstatus = Checkcashstatus($con, $menuid); // to get financial status
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    $remarks = 'Recheck';
    $sup_status = 3;
    $updatestage_no = 0;
    $approve_culumn = "sup_status";
    $main_table = "prj_supplier";
    $history_table = "prj_creditor_history_details";
    $type = "Supplier";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sql_query = Set_status_recheck_details($con, $history_table_fk_id, $approve_culumn, $main_table, $history_table, $sup_status, $updatestage_no, $sessionid, $msg, $remarks, $type, $ip_address);
    if ($sql_query) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $url = "master/creditor/mngcreditor.php";
        $menuid = getMenuById($con, $url);
        $requestdetails = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id` = '" . $history_table_fk_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $sup_status = $requestrecord->sup_status;
        $created_by = $requestrecord->created_by;
        $stage_no = $requestrecord->stage_no;
        $deptid = getdeptid($con, $created_by);
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id =" . $sessionid);
        $egqcr = mysqli_fetch_object($empdetails);
        $creatornm = $egqcr->fullname;
        $project_id = '';
        $subproj_id = '';
        $reqamount = '';
        $req_no = '';
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");
        $reciever = getapprover($con, $menuid, $stage_no, $sup_status, $project_id, $subproj_id, $deptid, $reqamount, $empid);
        $notificationmsg = "Supplier is Rechecked by approver :  " . $creatornm . ""; //notification msg
        saveNotice($con, $history_table_fk_id, "Supplier", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
        echo 1;
    }
}
?>