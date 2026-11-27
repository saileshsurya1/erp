<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');

date_default_timezone_set("Asia/Calcutta");
include_once('view_comp_assignment_details.php');

$page_url = 'maintenance/manage_complaints/complain_assignment/approval_assignment.php';
$page_url1 = 'maintenance/manage_complaints/complain_assignment/user_complaint_list.php';
$ip_address = getUserIpAddr();
$sessionid = $_SESSION['ERP_SESS_ID'];
$approve_date = date('Y-m-d H:i:s');

if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}

// Get approval status from POST if available
$apval_status = isset($_POST['apval_status']) ? $_POST['apval_status'] : 0;

$appr_code = "";
if ($apval_status == 1) {
    $appr_code = "post";
} else {
    $appr_code = "during";
}

$query2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name limit 1");
$fetch1 = mysqli_fetch_array($query2);

// APPROVE ACTION
if ($action == "Approve") {
    $msg = $_POST[$fetch1['name']];
    $main_id = $_POST['main_id'];
    $menuid = $_POST['menuid'];
    $assign_to = $_POST['assign_to'];
    $stage_no = $_POST['stage_no'];
    $apval_status = $_POST['apval_status'];
    $creator = $_POST['creator'];
    $deptid = getdeptid($con, $creator);
    $proj_nm = $_POST['prj_name'];
    $sub_proj_nm = $_POST['subprj_name'];
    $approve_date = date('Y-m-d H:i:s');
    $approve_datess = date('d-m-Y');

    $histrytable = "main_comp_assignment_history";
    $history_fornid = "assign_id";
    $histry_apvlid = "approve_by";
    $histry_act_status = 'status';
    $histry_remrk = "remark";
    $stagenocol = "apvl_stage";
    $main_table = "main_comp_assignment";
    $details_table = "main_comp_assignment_history";
    $approve = "status";
    $refidcol = "assign_id";
    $approvercol = "approve_by";
    $rate = '';
    $orgn_id = '';
    $group_id_nm = "group_id";
    $main_table_stat_nm = "status";
    $main_table_stg_nm = "apprv_stage";

    // Get project and subproject IDs
    $fetch_prj = mysqli_query($con, "SELECT `prj_id`, `subprj_id`, `orgnist` FROM `main_comp_assignment` WHERE `id` = '$main_id'");
    $prj_data = mysqli_fetch_object($fetch_prj);
    $project_id = $prj_data->prj_id;
    $subproj_id = $prj_data->subprj_id;
    $orgn_id = $prj_data->orgnist;

    // Get group_id from history table
    $where = "$refidcol = '$main_id' ORDER BY `id` DESC LIMIT 1";
    $group_id = getDbResult($con, $group_id_nm, $details_table, $where);

    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $rate, $main_id, $apval_status, $details_table, $refidcol, $approvercol, $histry_act_status, $project_id, $subproj_id, $deptid, $creator, $orgn_id, $stagenocol, $group_id_nm, $group_id);

    $nstatus = $resultdatas[0]; // status for main table
    $custage = $resultdatas[1]; // stage no for main table
    $apstatus = $resultdatas[2]; // status for history table
    $remark = $resultdatas[3]; // remark for history table
    $apprvstageno = $resultdatas[4]; // stage no for history table
    $apprvgroupid = $resultdatas[5]; // group id for history table

    $appupd = mysqli_query($con, "UPDATE `main_comp_assignment` SET `status` = '$nstatus', `apprv_stage`='$custage',`approved_by`='$sessionid' WHERE `id` ='$main_id'");

    $squeryl = mysqli_query($con, "INSERT INTO `main_comp_assignment_history`(`assign_id`,`dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`" . ($apprvgroupid != '' ? ", `group_id`" : "") . ") VALUES ('$main_id','$sessionid','$approve_date','$apstatus','$remark','$apprvstageno','$msg','$ip_address'" . ($apprvgroupid != '' ? ",'$apprvgroupid'" : "") . ")");

    if ($appupd && $squeryl) {
        if ($nstatus == 1) {
            // Final approval - notify creator and assigned employee
            $sql_fetch = mysqli_query($con, "SELECT x.*, p.pname, sp.spname, e.fullname as assigned_emp
                                             FROM main_comp_assignment x
                                             LEFT JOIN prj_project p ON x.prj_id = p.id
                                             LEFT JOIN prj_subproject sp ON x.subprj_id = sp.id
                                             LEFT JOIN mstr_emp e ON x.assign_to = e.id
                                             WHERE x.id = '$main_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            
            $approver_id = $creator;
            $notificationmsg = "CMC Complaint Assignment for Project: " . $fetch->pname . " and Sub Project: " . $fetch->spname . " created on date: " . $approve_datess . " is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            saveNotice($con, $main_id, "CMC Complaint Assignment", "", $page_url1, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
            
            // Notify assigned employee
            $notificationmsg_emp = "You have been assigned a CMC Complaint for Project: " . $fetch->pname . " and Sub Project: " . $fetch->spname;
            saveNotice($con, $main_id, "CMC Complaint Assignment", "", $page_url1, "", $notificationmsg_emp, $assign_to, $sessionid, $approve_date);
        } else {
            // Intermediate approval - notify next approver
            $sql_fetch = mysqli_query($con, "SELECT x.*, p.pname, sp.spname
                                             FROM main_comp_assignment x
                                             LEFT JOIN prj_project p ON x.prj_id = p.id
                                             LEFT JOIN prj_subproject sp ON x.subprj_id = sp.id
                                             WHERE x.id = '$main_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            
            $status_apvl = $fetch->status;
            $stage_no1 = $fetch->apprv_stage;
            $project_nm = $fetch->prj_id;
            $subproject_nm = $fetch->subprj_id;
            $value = '';

            $get_tbl = "main_comp_assignment_history";
            $frngky = "assign_id";
            $frntbl_app = "approve_by";
            $frntbl_sts = "status";
            $frntbl_stg = "apvl_stage";
            
            $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl, $project_nm, $subproject_nm, $deptid, $value, $creator, $get_tbl, $frngky, $main_id, $frntbl_sts, $frntbl_stg, $frntbl_app, $orgn_id, $group_id_nm, $apprvgroupid);
            $approver_ids = explode(',', $employeeid);
            
            $empName = getEmpByName($con, $creator);
            $notificationmsg = "CMC Complaint Assignment for Project: " . $fetch->pname . " and Sub Project: " . $fetch->spname . " created on date: " . $approve_datess . " is Requested By " . $empName . " and is Pending for Approval from your Side";
            
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $main_id, "CMC Complaint Assignment", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
            }
        }
        echo 1;
    } else {
        echo 2;
    }
}

// OTHER ACTIONS (Hold, Release, Reject, Recheck)
$qry3 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 10 OFFSET 1");
$i = 1;

while ($fetch = mysqli_fetch_array($qry3)) {
    $actionValue = $fetch['name'];
    
    if ($action == $actionValue) {
        $msg = $_POST[$actionValue];
        $main_id = $_POST['main_id'];
        $assign_to = $_POST['assign_to'];
        $menuid = $_POST['menuid'];
        $stage_no = $_POST['stage_no'];
        $apval_status = $_POST['apval_status'];
        $creator = $_POST['creator'];
        $hold_days = isset($_POST['hold_days']) ? $_POST['hold_days'] : 0;
        $remarks = $actionValue;
        $status = getStatusForActionValue($con, $actionValue, $stage_no);
        $main_table = "main_comp_assignment";
        $histrytable = "main_comp_assignment_history";
        $main_apvlstatus = "status";
        $main_approved_by = "approved_by"; //main table approved by 
        $approve_date = date('Y-m-d H:i:s');
        $approve_datess = date('d-m-Y');
        $hold_end_date = '';
        $group_id_nm = "group_id";

        // Get group_id
        $where_grp = "assign_id = '$main_id' ORDER BY `id` DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $histrytable, $where_grp);

        // Get is_parallel for release
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;

        $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no = '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $get_parallel_details = mysqli_fetch_object($parallel_dtls);
        $is_parallel = $get_parallel_details->is_parallel;

        if ($status == 6) { // Reject
            $remarks = $actionValue . 'ed';
            $updatestage_no = $stage_no;
            $sql = mysqli_query($con, "UPDATE `main_comp_assignment` SET `status` = '$status', `apprv_stage`='$updatestage_no',`approved_by`='$sessionid' WHERE `id` ='$main_id'");
            $squeryl = mysqli_query($con, "INSERT INTO `main_comp_assignment_history`(`assign_id`, `approve_by`,`dtlmsg`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`" . ($group_id != '' ? ", `group_id`" : "") . ") VALUES ('$main_id','$sessionid','$msg','$approve_date','$status','$remarks','$updatestage_no','$ip_address'" . ($group_id != '' ? ",'$group_id'" : "") . ")");
            
            if ($sql && $squeryl) {
                $sql = 1;
            } else {
                $sql = 2;
            }
        } elseif ($status == 2) { // Release
            $updatestage_no = $stage_no;
            $sql = release_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $is_parallel, $group_id,$main_approved_by);
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;
            $sql = recheck_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $group_id,$main_approved_by);
        } elseif ($status == 4) { // Hold
            $updatestage_no = 0;
            $sql = hold_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $hold_days, $hold_end_date, $ip_address, $group_id,$main_approved_by);
        }

        if ($sql == 1) {
            $sql_fetch = mysqli_query($con, "SELECT x.*, p.pname, sp.spname
                                             FROM main_comp_assignment x
                                             LEFT JOIN prj_project p ON x.prj_id = p.id
                                             LEFT JOIN prj_subproject sp ON x.subprj_id = sp.id
                                             WHERE x.id = '$main_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            
            $notificationmsg = "CMC Complaint Assignment for Project: " . $fetch->pname . " and Sub Project: " . $fetch->spname . " created on date: " . $approve_datess . " is " . $actionValue . " by: " . $_SESSION['ERP_SESS_FULLNAME'];
            saveNotice($con, $main_id, "CMC Complaint Assignment", "", $page_url1, "", $notificationmsg, $creator, $sessionid, $approve_date);
            echo 1;
        } else {
            echo 2;
        }
    }
}
?>