<?php
require_once('../../../auth.php'); 
require_once('../../../config.php'); 
include_once('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";   
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
header('Content-Type: application/json');


$module          = "Finance";
$sub_module      = "Payment";
$sub_sub_module  = "Bank Statement Validation Upload";
$sub_sub_module2 = "Manual Matching Bank Statement Validation Upload Report";
$sessionid       = $_SESSION['ERP_SESS_ID'];

try {
    $manual_id = isset($_POST['manual_id']) ? intval($_POST['manual_id']) : 0;
    $editMode = ($manual_id > 0);
    // $manual_id   = intval($_POST['manual_id']);
    $details_id    = intval($_POST['details_id']);
    $new_utr       = trim($_POST['newutr']);
    $bank_id       = intval($_POST['bank_id']);
    $remark        = mysqli_real_escape_string($con, $_POST['remark']);
    $org_id        = $_POST['org_id'];
    $project_id    = $_POST['project_id'];
    $subproject_id = $_POST['subproject_id'];
    $created_by    = $_SESSION['ERP_SESS_ID'];
    $amount        = $_POST['amount'];


    // Fetch existing UTR
    $q = mysqli_query($con, "SELECT ssd.utr_number, sms.amount, sms.manual_appr_status FROM single_statement_details AS ssd LEFT JOIN single_manual_statement AS sms ON sms.single_deatils_id = ssd.id WHERE ssd.id = '$details_id'");
    $ex = mysqli_fetch_assoc($q);
    $existing_utr = $ex['utr_number'];
    $e_amount     = $ex['amount'];
    $e_appr_status = $ex['manual_appr_status'];

    if ($new_utr == "" || $details_id <= 0) {
        echo json_encode(['status'=>'error','message'=>'Missing required fields']);
        exit;
    }

    // ================= DUPLICATE Reference CHECK =================
    $check_utr_q = mysqli_query($con, "SELECT id FROM single_statement_details  WHERE utr_number = '$new_utr' AND id = '$details_id'");
    if (mysqli_num_rows($check_utr_q) > 0) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'This Reference Number already exists in the bank statement.'
        ]);
        exit;
    }
    // ========================INSERT===============================
    if ($editMode) {
        $sql = "UPDATE single_manual_statement 
                SET new_utr ='$new_utr', old_utr = '$existing_utr',
                    remark ='$remark',
                    manual_created_by ='$created_by',
                    manual_created_on =NOW()
                WHERE id='$manual_id'";

        $last_id =$manual_id;
        //==============================================
        $created_on      = date('Y-m-d H:i:s');
        $page_url        = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
        $menuid          = getMenuById($con, $page_url);
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = 0;
        $stage_no        = 0;
        $datefomat       = date('Y-m-d H:i:s'); 
        $table           = "single_manual_statement_history";
        $fieldname       = "manual_id";
        $refid           = $last_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $created_by;
        $deptid          = getdeptid($con, $empid);
        $approver_array  = array();
        $project_id      = $project_id;
        $subproj_id      = $subproject_id;
        $request_amount  = $amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";

        $group_q      = mysqli_query($con, "SELECT group_id FROM single_manual_statement_history WHERE id = '$refid'");
        $group_row    = mysqli_fetch_object($group_q);
        $group_id     = $group_row->group_id;
        $group_id_nm  = "group_id";

        $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                  
        $notificationmsg = "Manual Match Bank Statement Validation Upload For (Reference Number: ".$new_utr.") Created By ".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side.";
        $message        = $remark;
        $ip_address     = $_SERVER['REMOTE_ADDR'];

        // mysqli_query($con, "UPDATE `single_statement_details` SET `utr_number` = '$new_utr' WHERE `id`='$details_id'");
        mysqli_query($con, "UPDATE single_manual_statement_history SET `appr_status`='94' WHERE `manual_id`='$id' AND (`appr_status` = 2 OR `appr_status` = 99)");      
        mysqli_query($con, "UPDATE single_manual_statement SET manual_stage_no = '0',manual_appr_status='0',manual_approve_by='' WHERE id='$last_id'");

        $stage_remark = ($e_appr_status == 0) ? 'Updated' : 'Updated';

        mysqli_query($con, "INSERT INTO `single_manual_statement_history`(`manual_id`,`act_prsn`,`appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`,`ip_add`,`nw_utr`,`group_id`) VALUES ('$last_id','$sessionid','0','0','$message','$stage_remark','$created_on','$ip_address','$new_utr','1')");
        saveNotice($con, $last_id, "Manual Match Bank Statement rate List", '',"finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

        $sts_dtls = "Updated"; 
        $module_dtls = "finance/payment/single_bank_upload/manual_statement_view.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        // /////////////////////////
        mysqli_query($con, $sql);
        echo json_encode([
            'status' => 'success',
            'message' => 'Reference Number updated successfully!'
        ]);
        exit;

    } else {
        /* =======================================================
       INSERT  LOGIC
       ======================================================= */
        $sql_main = "INSERT INTO single_manual_statement 
            (old_utr, new_utr, amount, single_deatils_id, org_id, project_id, subproject_id, manual_created_by, manual_created_on, remark) 
            VALUES ('$existing_utr','$new_utr','$amount','$details_id', '$org_id', '$project_id', '$subproject_id', '$created_by', NOW(), '$remark')";

        mysqli_query($con, $sql_main);
        $parent_id = mysqli_insert_id($con); 

        $unique_id     = 'SMM-' . str_pad($parent_id, 3, '0', STR_PAD_LEFT);
        mysqli_query($con,"UPDATE single_manual_statement SET manual_unique_id ='$unique_id' WHERE id='$parent_id'");

        //=====================================================
        $created_on      = date('Y-m-d H:i:s');
        $page_url        = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
        $menuid          = getMenuById($con, $page_url);
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = 0;
        $stage_no        = 0;
        $datefomat       = date('Y-m-d H:i:s'); 
        $table           = "single_manual_statement_history";
        $fieldname       = "manual_id";
        $refid           = $parent_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $created_by;
        $deptid          = getdeptid($con, $empid);
        $approver_array  = array();
        $project_id      = $project_id;
        $subproj_id      = $subproject_id;
        $request_amount  = $amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";


        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid   = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);

        $notificationmsg = "Manual Match Bank Statement Validation Upload For (Reference Number: ".$new_utr.") Created By ".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side.";
        $message        = $remark;
        $ip_address     = $_SERVER['REMOTE_ADDR'];


        mysqli_query($con, "UPDATE `single_manual_statement` SET `manual_stage_no` = '0', `manual_appr_status` = '0' WHERE `id`='$parent_id'");
        mysqli_query($con, "INSERT INTO `single_manual_statement_history`
            (`manual_id`, `act_prsn`, `appr_status`, `stage_no`, `msg`, `stage_remark`, `act_time`, `ip_add`,`group_id`, `nw_utr`) 
            VALUES ('$parent_id', '$sessionid', '0', '0', '$remark', 'Raised', '$created_on', '$ip_address','1', '$new_utr')");

        saveNotice($con, $parent_id, "Manual Match Bank Statement Validation List", '',"finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending",'', $notificationmsg, $employeeid, $sessionid, $created_on);

        $sts_dtls = "Raised"; 
        $module_dtls = "finance/payment/single_bank_upload/manual_statement_view.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        echo json_encode([
            'status' => 'success',
            'message' => 'Reference saved successfully!'
        ]);
        exit;
    }
} catch (Exception $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Exception: ' . $e->getMessage()
    ]);
    exit;
}

?>
