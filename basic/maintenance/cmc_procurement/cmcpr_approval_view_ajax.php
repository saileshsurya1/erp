<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approve_status
include_once "../../erp_reports/all_activity/function.php";
?>

<?php //echo("hello");exit;
date_default_timezone_set("Asia/Calcutta");
include_once('cmc_pr_approval_dtls.php');
//print_r($_POST);exit();
 $module ="Maintenance";
 $sub_module = "CMC Procurement";
$page_url = 'maintenance/cmc_procurement/cmc_pr_approval.php'; //- for notification for approval
$page_url1 = 'maintenance/cmc_procurement/cmc_procrument_user.php'; //- for notification for user
// $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

$ip_address = getUserIpAddr(); //-ip address
$sessionid = $_SESSION['ERP_SESS_ID'];
$approve_date = date('Y-m-d H:i:s A');

if (!empty($_POST['action'])) {
    $action = $_POST['action'];
    $apval_status = $_POST['apval_status'];

}
$appr_code = "";
if ($apval_status == 1) {
    $appr_code = "post";
} else {
    $appr_code = "during";
}


$query2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name limit 1");
//echo $action;
$fetch1 = mysqli_fetch_array($query2);
//---- for cmc_procurement approval-----
if ($action == "Approve") {
    //  print_r($_POST); 
     $main_id = $_POST['main_id'];
    $sql_fetch = mysqli_query($con,"SELECT p.pname,sp.spname,o.organisation,x.*
             FROM  main_approval_accept a LEFT JOIN  main_pr_req x ON a.rel_id = x.id  
               LEFT JOIN prj_project p ON p.id=x.project_id 
               LEFT JOIN  prj_subproject sp ON x.subprj_id = sp.id  
               LEFT JOIN prj_organisation o ON x.org = o.id  
               LEFT JOIN mstr_emp m ON x.placed_by = m.id 
               WHERE  x.status = '1' AND a.rel_id= '$main_id'");

             $fetch = mysqli_fetch_object($sql_fetch);
           
            $org_id = $fetch->org;
            $project_id = $fetch->project_id;
            $subproj_id = $fetch->subprj_id;
            
            $value="";
    $msg = $_POST[$fetch1['name']];
    //$unique_id =$_POST['unique_id'];
   
    $menuid = $_POST['menuid'];
    $stage_no = $_POST['stage_no'];
    $apval_status = $_POST['apval_status'];
    $creator = $_POST['creator'];
    $proj_nm= $_POST['prj_name'];
    $sub_proj_nm= $_POST['subprj_name'];
    $deptid = getdeptid($con, $creator); //department id
    $org_name= $_POST['organisation'];
    $approve_date = date('Y-m-d H:i:s A');
    //- status with
    $histrytable = "main_approval_accept"; //- history table 
    $history_fornid = "rel_id";
    //$maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approve_by"; //= history table approve_status by id
    $histry_act_status = 'status'; //= history table where approve_status status store
    $histry_remrk = "remark"; //history table 
    $stagenocol = "apvl_stage"; //- history table stage no

    $main_table = "main_pr_req";
    $details_table = "main_approval_accept";
    $approve = "status";
    $refidcol = "rel_id"; //parent id coulmn name in approval details table
    $approvercol ="approve_by"; // approved by column name in approval details table
    $rate = $fetchp->grand_total;
    // $orgn_id='';
    
    $group_id_nm = "group_id";
    $where = "$refidcol = '$main_id' ORDER BY id DESC LIMIT 1";
    $group_id = getDbResult($con, $group_id_nm, $details_table, $where);

    // $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$rate,$main_id,$apval_status,$details_table,$refidcol,$approvercol,$approve,$org_id);
    $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$rate,$main_id,$apval_status,$details_table,$refidcol,$approvercol,$approve, $project_id, $subproj_id, $deptid, $creator, $org_id, $stagenocol, $group_id_nm, $group_id);
            
  // echo '<pre>';print_r($resultdatas);exit;

    $nstatus = $resultdatas[0];//status  for main table 1
    $custage = $resultdatas[1];// stage no for main table 11
    $apstatus = $resultdatas[2];//status for history table 1
    $remark = $resultdatas[3];//remark for history table App
    $apprvstageno = $resultdatas[4];//stage no for history table 11
    $group_id_app_value = $resultdatas[5];//stage no for history table

    //  echo "UPDATE `main_pr_req` SET `approved_status` = '$nstatus', `approved_by` = '$sessionid', `apprv_stage`='$custage' WHERE `id` ='$main_id'";exit;

    $appupd = mysqli_query($con, "UPDATE `main_pr_req` SET `approved_status` = '$nstatus', `approved_by` = '$sessionid', `apprv_stage`='$custage' WHERE `id` ='$main_id'");
    $squeryl = mysqli_query($con, "INSERT INTO `main_approval_accept`(`rel_id`, `dtlmsg`, `approve_by`, `approve_dt`, `status`, `remark`, `apvl_stage`, `ip_address`,`group_id`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$apstatus','$remark','$apprvstageno','$ip_address','$group_id_app_value')");
    
      if ($nstatus == 1 && $custage == 11) {
            $module_dtls = "maintenance/cmc_procurement/cmcpr_approval_view.php?id=" . $main_id;
            $sts_dtls = "Final Approval"; // put action status details
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid);
        }else{
            $module_dtls = "maintenance/cmc_procurement/cmcpr_approval_view.php?id=" . $main_id;
            $sts_dtls = "Approved"; // put action status details
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid);
        }
   if ($appupd) {
        //-Notification --
       if ($nstatus == 1 && $custage == 11) {
            // $sql_fetch = mysqli_query($con, "SELECT p.pname,sp.spname,o.organisation 
            // FROM  `main_approval_accept` a LEFT JOIN  `main_pr_req` x ON a.`rel_id` = x.`id`  
            //   LEFT JOIN prj_project p ON p.id=x.project_id 
            //   LEFT JOIN  prj_subproject sp ON x.`subprj_id` = sp.id  
            //   LEFT JOIN `prj_organisation` o ON x.`org` = o.`id`  
            //   LEFT JOIN `mstr_emp` m ON x.`placed_by` = m.`id` 
            //   WHERE  x.`status` = '1' AND a.rel_id= '$main_id'");

            // $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approved_status;
            $stage_no1 = $fetch->apprv_stage;
            $approver_id = $creator;
            $notificationmsg = "CMC Procurement for Project: " . $fetch->pname . " and sub project: " . $fetch->spname . " Organisation:" . $fetch->organisation . " and created on date:" . $approve_date . " CMC Procurement is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];

            saveNotice($con, $main_id, "CMC Procurement", "", "maintenance/cmc_procurement/cmc_procrument_user.php", "", $notificationmsg, $approver_id, $sessionid, $approve_date);
         } else {
            // $sql_fetch = mysqli_query($con,"SELECT p.pname,sp.spname,o.organisation,x.*
            // FROM  `main_approval_accept` a LEFT JOIN  `main_pr_req` x ON a.`rel_id` = x.`id`  
            //   LEFT JOIN prj_project p ON p.id=x.project_id 
            //   LEFT JOIN  prj_subproject sp ON x.`subprj_id` = sp.id  
            //   LEFT JOIN `prj_organisation` o ON x.`org` = o.`id`  
            //   LEFT JOIN `mstr_emp` m ON x.`placed_by` = m.`id` 
            //   WHERE  x.`status` = '1' AND a.rel_id= '$main_id'");

            // $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approved_status;
            $stage_no1 = $fetch->apprv_stage;
            $project_nm = $fetch->project_id;
            $subproject_nm = $fetch->subprj_id;
            $org_id = $fetch->org;
            $value="";
             // $value=$fetch->work_value;
            //- employee name
            $empName = getEmpByName($con,$fetch->report_submit_by); 

            $empid = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$creator' ");
            $ftchempid = mysqli_fetch_object($empid);
            $empName = $ftchempid->fullname;
            $get_tbl="main_approval_accept";
            $frngky="rel_id";
            $main_id_ss="id";
            $frntbl_app="approve_by";
            $frntbl_sts="status";
            $frntbl_stg="apvl_stage";
            $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl,$project_nm,$subproject_nm, $deptid,$value,$creator,$get_tbl,$frngky,$main_id,$frntbl_sts, $frntbl_stg,$frntbl_app,$org_id);

            $approver_ids = explode(',', $employeeid);

            $notificationmsg = "CMC Procurement for Project: " . $fetch->pname . " and sub project: " . $fetch->spname . " Organisation:" . $fetch->organisation . " and created on date:" . $approve_date . " CMC Procurement is  Requested By " . $empName . " and is Pending for Approval from your Side";
          
            //print_r($approver_ids);exit;
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $main_id, "CMC Procurement update", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date);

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
    //echo  $action;exit;

    if ($action == $actionValue) {
       // print_r($_POST); exit;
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
        $main_table = "main_pr_req";
        $histrytable = "main_approval_accept"; //- history table 
        $main_apvlstatus = "approved_status"; //main table status 
        $main_approved_by = "approved_by"; //main table approved by 
        $approve_date = date('Y-m-d H:i:s A');
        //  $created_on = date('d-m-Y', strtotime($fetchp->created_on));
        if ($status == 6) { //-- Reject
            $updatestage_no = $stage_no;

            $sql = mysqli_query($con, "UPDATE `main_pr_req` SET `approved_status` = '$status', `approved_by` = '$sessionid', `apprv_stage`='$updatestage_no' WHERE `id` ='$main_id'");

            $squeryl = mysqli_query($con, "INSERT INTO `main_approval_accept`(`rel_id`, `dtlmsg`, `approve_by`, `approve_dt`, `status`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$status','$remarks','$updatestage_no','$ip_address')");
             $module_dtls = "maintenance/cmc_procurement/cmcpr_approval_view.php?id=" . $main_id;
                $sts_dtls = "Rejected"; // put action status details
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid);
           } elseif ($status == 2) {  //-- Release
            $updatestage_no = $stage_no;

            $sql = release_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $main_approved_by);

            $module_dtls = "maintenance/cmc_procurement/cmcpr_approval_view.php?id=" . $main_id;
                $sts_dtls = "Released"; // put action status details
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid);
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;

            $sql = recheck_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $ip_address, $main_approved_by);

            $module_dtls = "maintenance/cmc_procurement/cmcpr_approval_view.php?id=" . $main_id;
                $sts_dtls = "Rechecked"; // put action status details
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid);
            // print_r($sql);echo'<pre>';
        } elseif ($status == 4) { // Hold
            $updatestage_no = 0;
            $sql = hold_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg, $remarks, $hold_days, $hold_end_date, $ip_address, $main_approved_by);

            $module_dtls = "maintenance/cmc_procurement/cmcpr_approval_view.php?id=" . $main_id;
                $sts_dtls = "Hold"; // put action status details
               storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid);
        }
        if ($sql == 1) {
            //-Notification --
            $sql_fetch = mysqli_query($con, "SELECT p.pname,sp.spname,o.organisation 
            FROM  `main_approval_accept` a LEFT JOIN  `main_pr_req` x ON a.`rel_id` = x.`id`  
              LEFT JOIN prj_project p ON p.id=x.project_id 
              LEFT JOIN  prj_subproject sp ON x.`subprj_id` = sp.id  
              LEFT JOIN `prj_organisation` o ON x.`org` = o.`id`  
              LEFT JOIN `mstr_emp` m ON x.`placed_by` = m.`id` 
              WHERE  x.`status` = '1' AND a.rel_id= '$main_id'");

            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approved_status;
            $stage_no1 = $fetch->apprv_stage;

            $notificationmsg = "CMC Procurement for Project: " . $fetch->pname . " and sub project: " . $fetch->spname . " Organisation:" . $fetch->organisation . " and created on date:" . $approve_date . " CMC Procurement is " . $actionValue . " by:" . $_SESSION['ERP_SESS_FULLNAME'];

            sendWfnotification($con,$notificationmsg,$main_id,"CMC Procurement update ",'','',$apprv_id,$page_url,$sessionid);
            saveNotice($con, $main_id, "CMC Procurement update", "", $page_url1, "", $notificationmsg, $creator, $sessionid, $approve_date);
            echo 1;
        } else {
            echo 2;
        }
    }
}


?>