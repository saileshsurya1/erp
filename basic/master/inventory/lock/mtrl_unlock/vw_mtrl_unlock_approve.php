<?php
    require_once('../../../../auth.php');
    require_once('../../../../config.php');
    include_once('../../../../workflownotif.php');  // Workflow Notification 
    include_once('../../../../approvalmatrixfunction.php'); /// dynamic approve_status
    include_once "../../../../erp_reports/all_activity/function.php";
    date_default_timezone_set("Asia/Calcutta");
    include_once('mtrl_unlock_details_page.php');
?>

<?php
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $module = "Master Data";
    $sub_module = "Inventory";
    $sub_sub_module = "Lock";
    $sub_sub_module2 = "Material Unlock/My Pending";
?>

<?php
$datetime = date('Y-m-d H:i:s');
if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}
$qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name limit 1");
$fetch1 = mysqli_fetch_array($qry2);

if ($action == 'approve') {
    $msg = mysqli_real_escape_string($con, $_POST['approve_rf']);
    $menuid = mysqli_real_escape_string($con, $_POST['menu_id']);
    $apval_status = mysqli_real_escape_string($con, $_POST['apval_status']);
    $created_by = mysqli_real_escape_string($con, $_POST['created_by']);
    $parent_id = mysqli_real_escape_string($con, $_POST['parent_id']);
    $stage_no = mysqli_real_escape_string($con, $_POST['stage_no']);
    $req_amt = mysqli_real_escape_string($con, $_POST['req_amt']);
    $url = mysqli_real_escape_string($con, $_POST['url']);
    $created_at = date('Y-m-d H:i:s');
    $ip_address = getUserIpAddr();
    $unq_id = "MTUL".$parent_id;

    $main_table = "invt_mtrl_unlock";
    $details_table = "invt_mtrl_unlock_hist";
    $approve = "status";
    $refidcol = "par_id"; // parent id coulmn name in approval details table
    $approvercol = "created_by";
    $dept_id = getdeptid($con, $created_by);
    $stage_no_col = 'stage';
    $select_value = mysqli_query($con, "SELECT `id`,`prj_name`,`sub_prj_name`,`orgn_name`,`status`,`stage`,`created_by`,`created_on`,`approved_by` FROM `invt_mtrl_unlock` WHERE `id` ='" . $parent_id . "'");
    $rqt_red = mysqli_fetch_object($select_value);
    $status = $rqt_red->status;
    $created__by = $rqt_red->created_by;
    $amount = "";
    // $rent_no = $rqt_red->req_no_rt;
    $stage_num = $rqt_red->stage;
    $orgn = $rqt_red->orgn_name;
    $project_id = $rqt_red->prj_name;
    $subproj_id = $rqt_red->sub_prj;
    $deptid = getdeptid($con, $created__by);

    $trans_dt = date("Y-m-d", strtotime($rqt_red->created_on));
    $trans_dts = date("Y-m-d H:i:s", strtotime($rqt_red->created_on));

    $group_id_name = "group_id";
    $where = "$refidcol = '$parent_id' ORDER BY `id` DESC LIMIT 1";
    $groupid = getDbResult($con, $group_id_name, $details_table, $where);

    $approve_status = "status";

    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $req_amt, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $approve, $project_id, $subproj_id, $deptid, $created__by, $orgn, $stage_no_col, $group_id_name, $groupid);

    $trans_url = $_SERVER['HTTP_HOST']; 
    $trans_url .= $_SERVER['REQUEST_URI'];
    $nstatus = $resultdatas[0]; //status  for main table 
    $custage = $resultdatas[1]; // stage no for main table 
    $apstatus = $resultdatas[2]; //status for history table
    $remark = $resultdatas[3]; //remark for history table
    $apprvstageno = $resultdatas[4]; //stage no for history table
    $apprvgroupid = $resultdatas[5]; //group id for history table

    $sql = approval_details($con, $parent_id, $approve_status, $main_table, $details_table, $nstatus, $custage, $sessionid, $msg, $remark, $ip_address, $apstatus, $apprvstageno, $apprvgroupid);

    if ($sql) {
        $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
        $emp_created = mysqli_fetch_object($emp_dtls);
        $created_nm = $emp_created->fullname;
        $last_id = $parent_id;
        $emp_id_dtls = getapprover($con, $menuid, $stage_no, $apval_status, '', '', $dept_id, $req_amt, $created_by, 'invt_mtrl_unlock_hist', 'par_id', $parent_id, 'status', 'stage', 'created_by', $orgn, 'group_id', $groupid);
        if ($nstatus == 1 && $apstatus == 1) {
            $mtrl_qry = mysqli_query($con, "SELECT `mtrl_name` FROM `invt_mtrl_unlock` WHERE `id` = " . $parent_id);
            $mtrl_fetch = mysqli_fetch_object($mtrl_qry);
            $mtrl_name = $mtrl_fetch->mtrl_name;

            $act_upd_qry = mysqli_query($con, "UPDATE `invt_mtrl_lock` SET `act_status` = '0' WHERE `mtrl_name` = " . $mtrl_name . " ORDER BY `id` DESC LIMIT 1");
            $sts_dtls = "Final Approval"; // put action status details
            $module_dtls = "master/inventory/lock/mtrl_unlock/vw_mtrl_unlock.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            $notificationmsg = "Material Unlock Request, Unique ID: ".$unq_id." is Final Approved By:  " . $created_nm . "."; //notification msg
            saveNotice($con, $last_id, "Material Unlock Request", '0', "master/inventory/lock/mtrl_unlock/my_request.php", $req_amt, $notificationmsg, $created_by, $sessionid,$datetime);
        }else {
            $sts_dtls = "Approved"; // put action status details
            $module_dtls = "master/inventory/lock/mtrl_unlock/vw_mtrl_unlock.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

            $where_j = "par_id = $last_id ORDER BY `id` DESC LIMIT 1";
            // echo "'group_id', 'ddcrm_credit_lmt_cust_history', $where_j";
            // exit;
            $sql_g = "SELECT group_id 
            FROM invt_mtrl_unlock_hist
            WHERE $where_j";
            // exit;

            $result =  mysqli_query($con, $sql_g);

            $groupid_j = null;
            if ($result && $row = $result->fetch_assoc()) {
                $groupid_j = $row['group_id'];
            }

            $main_table_query = mysqli_query($con, "SELECT `stage`, `status` FROM `invt_mtrl_unlock` WHERE `id`='$last_id'");

            $row = mysqli_fetch_assoc($main_table_query);
            $stage_no_r = $row['stage'];
            $apval_status_r = $row['status'];

            $emp_id_dtls = getapprover($con, $menuid, $stage_no_r, $apval_status_r, $project_id, $subproj_id, $dept_id, $req_amt, $created_by, 'invt_mtrl_unlock_hist', 'par_id', $parent_id, 'status', 'stage', 'created_by', $orgn, 'group_id', $groupid);

            $notificationmsg = "Material Unlock Request, Unique ID: ".$unq_id." is Approved By:  " . $created_nm . " Now Pending For Approval In Your Side, Kindly Check it."; //notification msg
            // exit;

            saveNotice($con, $last_id, "Material Unlock Request", '0', $url, $req_amt, $notificationmsg, $emp_id_dtls, $sessionid, $datetime);
        }
        echo 1;
    }else{
        echo 2;
    }

}

$appr_code = "";
if ($apval_status == 1) {
    $appr_code = "post";
} else {
    $appr_code = "during";
}

$qry3 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 10 OFFSET 1");
$i = 1;


while ($fetch = mysqli_fetch_array($qry3)) {
    $actionValue = $fetch['name'];
    if ($action == $actionValue) {
        $can_msg = mysqli_real_escape_string($con, $_POST['cancel_rf']);
        $rec_msg = mysqli_real_escape_string($con, $_POST['recheck_rf']);
        $hld_msg = mysqli_real_escape_string($con, $_POST['hold_rf']);
        $rel_msg = mysqli_real_escape_string($con, $_POST['release_rf']);
        $menuid = mysqli_real_escape_string($con, $_POST['menu_id']);
        $apval_status = mysqli_real_escape_string($con, $_POST['apval_status']);
        $created_by = mysqli_real_escape_string($con, $_POST['created_by']);
        $parent_id = mysqli_real_escape_string($con, $_POST['parent_id']);
        $url = mysqli_real_escape_string($con, $_POST['url']);
        $dept_id = getdeptid($con, $created_by);
        $stage_no = mysqli_real_escape_string($con, $_POST['stage_no']);
        $group_id = mysqli_real_escape_string($con, $_POST['group_id']);
        $created_at = date('Y-m-d H:i:s');
        $unq_id = "MTUL".$parent_id;

        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;

        $remark = $actionValue;
        $hold_days = mysqli_real_escape_string($con, $_POST['hold_days']);
        $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
        $req_amt = mysqli_real_escape_string($con, $_POST['req_amt']);
        $ip_address = getUserIpAddr();
        $status = getStatusForActionValue($con, $actionValue, $stage_no);
        $main_table = "invt_mtrl_unlock";
        $details_table = "invt_mtrl_unlock_hist";
        $approve = "status";

        if ($cashstatus == '0') {
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $stage_name = $getstage_details->stage;
        } else {
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$req_amt' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $stage_name = $getstage_details->stage;
        }
        $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $get_parallel_details = mysqli_fetch_object($parallel_dtls);
        $is_parallel = $get_parallel_details->is_parallel;

        if ($status == 6) { // Reject
            $updatestage_no = $stage_no;
            $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $can_msg, $remark, $ip_address, $status, $updatestage_no, $group_id);

            $sts_dtls = "Rejected"; // put action status details
            $module_dtls = "master/inventory/lock/mtrl_unlock/vw_mtrl_unlock.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        } elseif ($status == 2) { // Release
            $updatestage_no = $stage_no;
            $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $rel_msg, $remark, $ip_address, $is_parallel, $group_id);

            $sts_dtls = "Released"; // put action status details
            $module_dtls = "master/inventory/lock/mtrl_unlock/vw_mtrl_unlock.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;
            $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $rec_msg, $remark, $ip_address, $group_id);

            $sts_dtls = "Rechecked"; // put action status details
            $module_dtls = "master/inventory/lock/mtrl_unlock/vw_mtrl_unlock.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        } elseif ($status == 4) { // Hold
            $updatestage_no = $stage_no;
            $sql = hold_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $hld_msg, $remark, $hold_days, $hold_end_date, $ip_address, $group_id);

            $sts_dtls = "Hold"; // put action status details
            $module_dtls = "master/inventory/lock/mtrl_unlock/vw_mtrl_unlock.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
        }
        if ($sql == 1) {
            $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;

            $select_value = mysqli_query($con, "SELECT `id`,`prj_name`,`sub_prj_name`,`orgn_name`,`status`,`stage`,`created_by`,`created_on`,`approved_by` FROM `invt_mtrl_unlock` WHERE `id` ='" . $parent_id . "'");
            $rqt_red = mysqli_fetch_object($select_value);
            $status = $rqt_red->status;
            $created__by = $rqt_red->created_by;
            $amount = "";
            // $rent_no = $rqt_red->req_no_rt; 
            $stage_num = $rqt_red->stage;
            $orgn = $rqt_red->orgn_name;
            $project_id = $rqt_red->prj_name;
            $subproj_id = $rqt_red->sub_prj_name;

            $emp_id_dtls = getapprover($con, $menuid, $stage_num, $status, $project_id, $subproj_id, $dept_id, $req_amt, $created_by, 'invt_mtrl_unlock_hist', 'par_id', $parent_id, 'status', 'stage', 'created_by', $orgn, 'group_id', $groupid);
            //$emp_id_dtls = getapprover($con, $menuid, $stage_no, $status, '', '', $dept_id, $req_amt, $created_by);
            $notificationmsg = "Material Unlock Request, Unique ID: ".$unq_id." is " . $actionValue . " By Approver: " . $created_nm . " In " . $stage_name . " Stage";
            saveNotice($con, $parent_id, "Material Unlock Request", '0', $url, $req_amt, $notificationmsg, $created_by, $sessionid, $datetime);
            echo 1;
        } else {
            echo 2;
        }

    }
}
?>