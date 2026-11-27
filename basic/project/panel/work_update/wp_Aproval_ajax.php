<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php'); /// dynamic approval 
include_once('../../../workflownotif.php');

date_default_timezone_set("Asia/Calcutta");
include_once('wp_Aproval_dtls.php');
// print_r($_POST);exit();

$page_url = 'project/panel/work_update/wp_approver_list.php'; //- for notification for approval
$page_url1 = 'project/panel/work_update/wp_user_list.php'; //- for notification for user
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

//---- for CREATE CASE approval-----
if ($action == "Approve") {
    //  print_r($_POST); 
    $msg = $_POST[$fetch1['name']];
    $unique_id =$_POST['unique_id'];
    $main_id = $_POST['main_id'];
    $menuid = $_POST['menuid'];
    $stage_no = $_POST['stage_no'];
    $apval_status = $_POST['apval_status'];
    $creator = $_POST['creator'];
    $deptid = getdeptid($con, $creator); //department id
    $proj_nm= $_POST['pname'];
    $sub_proj_nm= $_POST['spname'];
    $habitat= $_POST['habitat'];
    $approve_date = date('Y-m-d H:i:s');
    $approve_datess = date('d-m-Y');
    //- status with
    $histrytable = "prj_dpr_aprrove"; //- history table 
    $history_fornid = "dpr_id";
    //$maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approve_by"; //= history table approve_status by id
    $histry_act_status = 'status'; //= history table where approve_status status store
    $histry_remrk = "remark"; //history table 
    $stagenocol = "apvl_stage"; //- history table stage no

    $main_table = "prj_dpr_work";
    $details_table = "prj_dpr_aprrove";
    $approve = "status";
    $refidcol = "dpr_id"; // parent id coulmn name in approval details table
    $approvercol ="approve_by";// approved by column name in approval details table
    $rate = '';

    $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$rate,$main_id,$apval_status,$details_table,$refidcol,$approvercol,$approve);
    //  print_r($resultdatas);
    $nstatus = $resultdatas[0];//status  for main table 1
    $custage = $resultdatas[1];// stage no for main table 11
    $apstatus = $resultdatas[2];//status for history table 1
    $remark = $resultdatas[3];//remark for history table App
    $apprvstageno = $resultdatas[4];//stage no for history table 11
    $appupd = mysqli_query($con, "UPDATE `prj_dpr_work` SET `approve` = '$nstatus', `approved_by` = '$sessionid', `apprv_stage`='$custage' WHERE `id` ='$main_id'");
    $squeryl = mysqli_query($con, "INSERT INTO `prj_dpr_aprrove`(`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`,`dpr_id`) VALUES ('$unique_id','$msg','$sessionid','$approve_date','$apstatus','$remark','$apprvstageno','$ip_address','$main_id')");
    //$appupd = 1;
          //  $notificationmsg = "New Work update for Project: " . $proj_nm . " and sub project: " . $sub_proj_nm . " Habitat:" . $habitat . " and created on date:" . $created_on . " Work update by:" . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for approval from your Side";

    if ($appupd) {
        //-Notification --
       if ($nstatus == 1 && $custage == 11) {
            $sql_fetch = mysqli_query($con, "SELECT prj_dpr_work.approve,prj_dpr_work.apprv_stage,prj_dpr_work.report_submit_by,prj_project.pname,prj_subproject.spname,prj_dpr_subwork.habitat FROM `prj_dpr_work`  INNER JOIN prj_dpr_subwork ON prj_dpr_work.unique_id=prj_dpr_subwork.unique_id AND prj_dpr_work.`id`= prj_dpr_subwork.dprwrk_id INNER JOIN prj_project ON prj_dpr_subwork.project_name=prj_project.id INNER JOIN prj_subproject ON prj_dpr_subwork.`project_name`=prj_subproject.id WHERE prj_dpr_work.`id` = '$main_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approve;
            $stage_no1 = $fetch->apprv_stage;
            $approver_id = $creator;
            $notificationmsg = "Work update for Project: " . $fetch->pname . " and sub project: " . $fetch->spname . " Habitat:" . $fetch->habitat . " and created on date:" . $approve_datess . " Work is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];

            saveNotice($con, $main_id, "Work update", "", "project/panel/work_update/wp_user_list.php", "", $notificationmsg, $approver_id, $sessionid, $approve_date);
         } else {
            $sql_fetch = mysqli_query($con,"SELECT prj_dpr_work.approve,prj_dpr_work.apprv_stage,prj_dpr_work.report_submit_by,prj_project.pname,prj_subproject.spname,prj_dpr_subwork.habitat,prj_dpr_subwork.project_name,prj_dpr_subwork.sub_prj_id,prj_dpr_subwork.work_value FROM `prj_dpr_work`  INNER JOIN prj_dpr_subwork ON prj_dpr_work.unique_id=prj_dpr_subwork.unique_id AND prj_dpr_work.`id`= prj_dpr_subwork.dprwrk_id INNER JOIN prj_project ON prj_dpr_subwork.project_name=prj_project.id INNER JOIN prj_subproject ON prj_dpr_subwork.`project_name`=prj_subproject.id WHERE prj_dpr_work.`id` = '$main_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approve;
            $stage_no1 = $fetch->apprv_stage;
            $project_nm = $fetch->project_name;
            $subproject_nm = $fetch->sub_prj_id;
            $value=$fetch->work_value;
            //- employee name
            $empName = getEmpByName($con,$fetch->report_submit_by); 

            $empid = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$creator' ");
            $ftchempid = mysqli_fetch_object($empid);
            $empName = $ftchempid->fullname;
            $get_tbl="prj_dpr_aprrove";
            $frngky="dpr_id";
            $main_id_ss="id";
            $frntbl_app="approve_by";
            $frntbl_sts="status";
            $frntbl_stg="apvl_stage";
            $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl,$project_nm,$subproject_nm, $deptid,$value,$creator,$get_tbl,$frngky,$main_id,$frntbl_sts, $frntbl_stg,$frntbl_app);

            $approver_ids = explode(',', $employeeid);

            $notificationmsg = "Work update for Project: " . $fetch->pname . " and sub project: " . $fetch->spname . " Habitat:" . $fetch->habitat . " and created on date:" . $approve_datess . " Work is  Requested By " . $empName . " and is Pending for Approval from your Side";

            //print_r($approver_ids);exit;
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $main_id, "Work update", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date);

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
        $unique_id =$_POST['unique_id'];
        $case_id = $_POST['case_id'];
        // echo "helloooo".$case_id; exit();

        $hold_days = $_POST['hold_days']; //- for hold day
        //$hold_end_date = '0000-00-00 00:00:00'; 
        $remarks = $actionValue;

        //- for get status satrt ---
        $status = getStatusForActionValue($con, $actionValue);

        $main_table = "prj_dpr_work";
        $histrytable = "prj_dpr_aprrove"; //- history table 
        $main_apvlstatus = "approve"; //main table status 
        $main_approved_by = "approved_by"; //main table approved by 
        $approve_date = date('Y-m-d H:i:s');
         $approve_datess = date('d-m-Y');
        //  $created_on = date('d-m-Y', strtotime($fetchp->created_on));
        if ($status == 6) { //-- Reject
            $updatestage_no = $stage_no;

            $sql = mysqli_query($con, "UPDATE `prj_dpr_work` SET `approve` = '$status', `approved_by` = '$sessionid', `apprv_stage`='$updatestage_no' WHERE `id` ='$main_id'");

            $squeryl = mysqli_query($con, "INSERT INTO `prj_dpr_aprrove`(`dpr_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`,`prjm_id`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$status','$remarks','$updatestage_no','$ip_address','$unique_id')");
        } elseif ($status == 2) {  //-- Release
            $updatestage_no = $stage_no;

            $sql = release_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $main_approved_by,$unique_id);
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;

            $sql = recheck_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $main_approved_by,$unique_id);
            // print_r($sql);echo'<pre>';
        } elseif ($status == 4) { // Hold
            $updatestage_no = 0;
            $sql = hold_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $hold_days, $hold_end_date, $ip_address, $main_approved_by,$unique_id);
        }
        if ($sql == 1) {
            //-Notification --
            $sql_fetch = mysqli_query($con, "SELECT prj_dpr_work.approve,prj_dpr_work.apprv_stage,prj_dpr_work.report_submit_by,prj_project.pname,prj_subproject.spname,prj_dpr_subwork.habitat FROM `prj_dpr_work`  INNER JOIN prj_dpr_subwork ON prj_dpr_work.unique_id=prj_dpr_subwork.unique_id AND prj_dpr_work.`id`= prj_dpr_subwork.dprwrk_id INNER JOIN prj_project ON prj_dpr_subwork.project_name=prj_project.id INNER JOIN prj_subproject ON prj_dpr_subwork.`project_name`=prj_subproject.id WHERE prj_dpr_work.`id` = '$main_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approve_status;
            $stage_no1 = $fetch->apprv_stage;

            $notificationmsg = "Work update for Project: " . $fetch->pname . " and sub project: " . $fetch->spname . " Habitat:" . $fetch->habitat . " and created on date:" . $approve_datess . " Work is " . $actionValue . " by:" . $_SESSION['ERP_SESS_FULLNAME'];

            sendWfnotification($con,$notificationmsg,$main_id,"Work update ",'','',$apprv_id,$page_url,$sessionid);
            saveNotice($con, $main_id, "Work update", "", $page_url1, "", $notificationmsg, $creator, $sessionid, $approve_date);
            echo 1;
        } else {
            echo 2;
        }
    }
}


?>