<?php
require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php'); /// dynamic approval 
include_once('../workflownotif.php');

date_default_timezone_set("Asia/Calcutta");
include_once('special_case_Aproval_dtls.php');
// print_r($_POST);exit();

$page_url = 'DPR_special_case/approval_dpr.php'; //- for notification for approval
$page_url1 = 'DPR_special_case/user_dpr.php'; //- for notification for user
// $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address


// function getUserIpAddr(){
//         if(!empty($_SERVER['HTTP_CLIENT_IP'])){
//             $ip = $_SERVER['HTTP_CLIENT_IP'];
//         }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
//             $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
//         }else{
//             $ip = $_SERVER['REMOTE_ADDR'];
//         }
//         return $ip;
//     }
$ip_address = getUserIpAddr(); //-ip address

//- for get status satrt ---
// function getStatusForActionValue($con,$actionValue) {
//         switch($actionValue) {
//             case 'Reject':
//                 return 6;
//                 break ;
//             case 'Release':
//                 return 2;
//                 break;
//             case 'Recheck':
//                 return 3;
//                 break;
//             case 'Hold':
//                 return 4;
//                 break;
//             default:
//                 return 0; 
//         }
//     }
//- for get status end ---

$sessionid = $_SESSION['ERP_SESS_ID'];
$approve_date = date('Y-m-d H:i:s');

if (!empty($_POST['action'])) {
    $action = $_POST['action'];
}
$appr_code = "";
if ($apval_status == 1) {
    $appr_code = "post";
} else {
    $appr_code = "during";
}


$query2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name limit 1");

$fetch1 = mysqli_fetch_array($query2);

//---- for SPECIAL CASE DPR approval-----
if (($action == "Approve") && (isset($_POST['Present'])||isset($_POST['FirstHalf'])|| isset($_POST['SecondHalf'])!="")) {

    $msg = $_POST[$fetch1['name']];
    $main_id = $_POST['main_id'];
    $menuid = $_POST['menuid'];
    $stage_no = $_POST['stage_no'];
    $apval_status = $_POST['apval_status'];
    $creator = $_POST['creator'];
    $pdate = $_POST['pdate'];

    $deptid = getdeptid($con, $creator); //department id

    //- status with
    $histrytable = "special_case_dpr_history"; //- history table 
    $history_fornid = "spcldpr_ref_id";
    // $maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approve_by"; //= history table approve_status by id
    $histry_act_status = 'status'; //= history table where approve_status status store
    $histry_remrk = "remark"; //history table 
    $stagenocol = "apvl_stage"; //- history table stage no

    $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;

    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_sqrydtls);
        $appro_stage_no = $getstage_details->stage_no; //= get approval stage number 
        $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
    }

    if ($appro_stage_no == 0) {
        $cust_status = 1;
        $updatestage_no = 11;
    } else {
        $cust_status = 2;
        $updatestage_no = $appro_stage_no;
    }
    $appupd = mysqli_query($con, "UPDATE `special_case_dpr` SET `approve_status` = '$cust_status', `approved_by` = '$sessionid', `stage_no`='$updatestage_no',`ip_address`='$ip_address' WHERE `id` ='$main_id'");

    $squeryl = mysqli_query($con, "INSERT INTO `special_case_dpr_history`(`spcldpr_ref_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$cust_status','$remarks','$updatestage_no','$ip_address')");
    

    $qrys = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$creator'");
    $ress = mysqli_fetch_object($qrys);
    $m_refs = $ress->mstr_ref_id;
    if ($m_refs == 0) {
        $ftchmstrdata = mysqli_query($con, "SELECT y.`id`, y.`location_id`, y.`department_id`, y.`dept_head` FROM `mstr_emp` x, `hr_employee_service_register` y WHERE x.`id` = y.`emp_name` AND x.`id` = '$creator'");
    } else {
        $ftchmstrdata = mysqli_query($con, "SELECT y.`id`, y.`location_id`, y.`department_id`, y.`dept_head` FROM `mstr_emp` x, `hr_employee_service_register` y WHERE x.`mstr_ref_id` = y.`ref_id` AND y.`ref_id` = '$m_refs'");
    }
    $afmstrdata = mysqli_fetch_object($ftchmstrdata);

    $emp_srvc_reg_id = $afmstrdata->id;
    $location = $afmstrdata->location_id;
    $dept_id = $afmstrdata->department_id;
    $dept_head = $afmstrdata->dept_head;


    if (isset($_POST['Present']) && $_POST['Present'] == 'Present') {
        $sss = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='1' , `out_status`='1' , `out_app_status`='1' WHERE mstr_emp_id='$creator' AND pdate='$pdate' ");
    }
    if (isset($_POST['FirstHalf']) && $_POST['FirstHalf'] == 'FirstHalf') {
        $sss = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='1' WHERE mstr_emp_id='$creator' AND pdate='$pdate' ");
    }
    if (isset($_POST['SecondHalf']) && $_POST['SecondHalf'] == 'SecondHalf') {
        $sss = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `out_status`='1' , `out_app_status`='1' WHERE mstr_emp_id='$creator' AND pdate='$pdate' ");
    }

$check_leave = mysqli_query($con, "SELECT x.dated as h_date, y.dated as a_date  FROM hr_holidays z
INNER JOIN hr_common_holidays x ON z.unique_id = x.unique_id 
LEFT JOIN hr_addional_holidays y ON z.id = y.holiday_id 
LEFT JOIN hr_location w ON w.id = z.office 
WHERE (x.dated = '$pdate' OR y.dated = '$pdate') AND z.office = '$location'");

    $check_row = mysqli_num_rows($check_leave); // Check the number of rows returned by the query

    $dayOfWeek = date('w', strtotime($pdate));

    if ($dayOfWeek == '0' || $check_row != '0') {
        include_once("dpr_cl.php");
    }

    $appupd = 1;

    if ($appupd) {
        //-Notification --
        if ($appro_stage_no == 0) {
            $sql_fetch = mysqli_query($con, "SELECT approve_status,stage_no FROM `special_case_dpr` WHERE `id` = '$main_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approve_status;
            $stage_no1 = $fetch->stage_no;
            $approver_id = $creator;
            $notificationmsg = "Special Case DPR : is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];

            saveNotice($con, $main_id, "Special Case DPR", "", $page_url1, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
        } else {
            $sql_fetch = mysqli_query($con, "SELECT approve_status, stage_no, created_by FROM `special_case_dpr` WHERE `id` = '$main_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approve_status;
            $stage_no1 = $fetch->stage_no;
            // $project_value = $fetch->project_value;

            //- employee name
            $empName = getEmpByName($con, $fetch->created_by);

            $empid = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$creator' ");
            $ftchempid = mysqli_fetch_object($empid);
            $empName = $ftchempid->fullname;

            $get_tbl="special_case_dpr_history";
            $frngky="spcldpr_ref_id";
            $main_id_ss="id";
            $frntbl_app="approve_by";
            $frntbl_sts="status";
            $frntbl_stg="apvl_stage";

            $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl,'','', $deptid, '',$creator,$get_tbl,$frngky,$main_id,$frntbl_sts, $frntbl_stg,$frntbl_app);


            // $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl, $deptid, '', $creator);

            $approver_ids = explode(',', $employeeid);

            $notificationmsg = "New Special Case DPR  : is  Requested By " . $empName . " and is Pending for Approval from your Side";

            // print_r($approver_ids);exit;
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $main_id, "Special Case DPR ", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
            }
        }

        echo 1;
    } else {
        echo 2;
    }
} else if ($action == "Approve") {
    $msg = $_POST[$fetch1['name']];
    $main_id = $_POST['main_id'];
    $menuid = $_POST['menuid'];
    $stage_no = $_POST['stage_no'];
    $apval_status = $_POST['apval_status'];
    $creator = $_POST['creator'];

    $deptid = getdeptid($con, $creator); //department id

    //- status with
    $histrytable = "special_case_dpr_history"; //- history table 
    $history_fornid = "spcldpr_ref_id";
    // $maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approve_by"; //= history table approve_status by id
    $histry_act_status = 'status'; //= history table where approve_status status store
    $histry_remrk = "remark"; //history table 
    $stagenocol = "apvl_stage"; //- history table stage no

    $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;

    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_sqrydtls);
        $appro_stage_no = $getstage_details->stage_no; //= get approval stage number 
        $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no); // Get Dynamic Remark
    }

    if ($appro_stage_no == 0) {
        $cust_status = 1;
        $updatestage_no = 11;
    } else {
        $cust_status = 2;
        $updatestage_no = $appro_stage_no;
    }
    $appupd = mysqli_query($con, "UPDATE `special_case_dpr` SET `approve_status` = '$cust_status', `approved_by` = '$sessionid', `stage_no`='$updatestage_no' `ip_address`='$ip_address' WHERE `id` ='$main_id'");

    $squeryl = mysqli_query($con, "INSERT INTO `special_case_dpr_history`(`spcldpr_ref_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$cust_status','$remarks','$updatestage_no','$ip_address')");

    $appupd = 1;

    if ($appupd) {
        //-Notification --
        if ($appro_stage_no == 0) {
            $sql_fetch = mysqli_query($con, "SELECT approve_status,stage_no FROM `special_case_dpr` WHERE `id` = '$main_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approve_status;
            $stage_no1 = $fetch->stage_no;
            $approver_id = $creator;
            $notificationmsg = "Special Case DPR : is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];

            saveNotice($con, $main_id, "Special Case DPR", "", $page_url1, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
        } else {
            $sql_fetch = mysqli_query($con, "SELECT approve_status, stage_no, created_by FROM `special_case_dpr` WHERE `id` = '$main_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approve_status;
            $stage_no1 = $fetch->stage_no;
            // $project_value = $fetch->project_value;

            //- employee name
            $empName = getEmpByName($con, $fetch->created_by);

            $empid = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$creator' ");
            $ftchempid = mysqli_fetch_object($empid);
            $empName = $ftchempid->fullname;

            $get_tbl="special_case_dpr_history";
            $frngky="spcldpr_ref_id";
            $main_id_ss="id";
            $frntbl_app="approve_by";
            $frntbl_sts="status";
            $frntbl_stg="apvl_stage";
            $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl,'','', $deptid, '',$creator,$get_tbl,$frngky,$main_id,$frntbl_sts, $frntbl_stg,$frntbl_app);

            // $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl, $deptid, '', $creator);

            $approver_ids = explode(',', $employeeid);

            $notificationmsg = "New Special Case DPR  : is  Requested By " . $empName . " and is Pending for Approval from your Side";

            //print_r($approver_ids);exit;
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $main_id, "Special Case DPR ", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
            }
        }

        echo 1;
    } else {
        echo 2;
    }
}
//----for hold, relaese, reject
$qry3 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 10 OFFSET 1");
$i = 1;

while ($fetch = mysqli_fetch_array($qry3)) {
    $actionValue = $fetch['name'];

    if ($action == $actionValue) {
        //print_r($_POST); exit;
        $msg = $_POST[$actionValue];
        $main_id = $_POST['main_id'];
        $menuid = $_POST['menuid'];
        $stage_no = $_POST['stage_no'];
        $apval_status = $_POST['apval_status'];
        $creator = $_POST['creator'];

        $hold_days = $_POST['hold_days']; //- for hold day
        //$hold_end_date = '0000-00-00 00:00:00'; 
        $remarks = $actionValue;

        //- for get status satrt ---
        $status = getStatusForActionValue($con, $actionValue);

        $main_table = "special_case_dpr";
        $histrytable = "special_case_dpr_history"; //- history table 
        $main_apvlstatus = "approve_status"; //main table status 
        $main_approved_by = "approved_by"; //main table approved by 

        if ($status == 6) { //-- Reject
            $updatestage_no = $stage_no;

            $sql = mysqli_query($con, "UPDATE `special_case_dpr` SET `approve_status` = '$status', `approved_by` = '$sessionid', `stage_no`='$updatestage_no' WHERE `id` ='$main_id'");

            $squeryl = mysqli_query($con, "INSERT INTO `special_case_dpr_history`(`spcldpr_ref_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$status','$remarks','$updatestage_no','$ip_address')");
        } elseif ($status == 2) {  //-- Release
            $updatestage_no = $stage_no;

            $sql = release_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $main_approved_by);
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;

            $sql = recheck_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $main_approved_by);
            // print_r($sql);echo'<pre>';
        } elseif ($status == 4) { // Hold
            $updatestage_no = 0;
            $sql = hold_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $hold_days, $hold_end_date, $ip_address, $main_approved_by);
        }
        if ($sql == 1) {
            //-Notification --
            $sql_fetch = mysqli_query($con, "SELECT approve_status,stage_no FROM `special_case_dpr` WHERE `id` = '$main_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approve_status;
            $stage_no1 = $fetch->stage_no;

            $notificationmsg = "Special Case DPR: is " . $actionValue . " by:" . $_SESSION['ERP_SESS_FULLNAME'];

            sendWfnotification($con, $notificationmsg, $last_id, "Order Receipt ", '', '', $apprv_id, $page_url, $sessionid);
            saveNotice($con, $main_id, "Special Case DPR", "", $page_url1, "", $notificationmsg, $creator, $sessionid, $approve_date);
            echo 1;
        } else {
            echo 2;
        }
    }
}
