<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approve_status
?>
<?php //echo("hello");exit;
date_default_timezone_set("Asia/Calcutta");
include_once('manpower_assign_dtls.php');
//print_r($_POST);exit();
$main_id = $_POST['main_id'];

$page_url = 'project/manpower/assign_manpower_approval.php'; //- for notification for approval
$page_url1 = 'project/manpower/assign_manpower_user.php'; //- for notification for user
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

   $sql_fetch = mysqli_query($con,"SELECT 
                    x.*,x.id AS main_id,
                    h.status AS his_status,h.prjm_id,
                    y.pname,
                    z.sp_name,
                    g.organisation,
                    a.spname,
                    m.fullname AS empflnm,
                    k.id AS dist_id, 
                    o.id AS block_id,  
                    c.id AS gram_id, 
                    b.id AS village_id,
                    v.sprv_assign, 
                    v.habitat, 
                    sv.company_supervisor
                                 
                FROM 
                    prj_manpower_temp x
                LEFT JOIN `prj_manpower_history` h ON h.`prjm_id` = x.`id`
                LEFT JOIN `prj_order` t ON x.`prj_id` = t.`id`
                LEFT JOIN prj_project y ON y.id = t.project_name
                LEFT JOIN prj_order_details z ON t.unique_id = z.unique_id
                LEFT JOIN prj_subproject a ON z.sp_name = a.id
                LEFT JOIN prj_organisation g ON t.orgn_name = g.id
                LEFT JOIN mstr_emp m ON t.created_by = m.id
                LEFT JOIN prj_supervisor_assign_temp sv ON x.unique_id = sv.unique_id

                LEFT JOIN prj_manpower_person_assign_temp v ON x.unique_id = v.unique_id
                LEFT JOIN prj_district k ON v.did = k.id
                LEFT JOIN prj_block o ON v.bid = o.id
                LEFT JOIN prj_gpanchayat c ON v.gid = c.id
                LEFT JOIN prj_village b ON v.vid = b.id                                    
                WHERE x.status='1' AND x.id= '$main_id'");

             $fetch = mysqli_fetch_object($sql_fetch);
            //  echo '<pre>';print_r($fetch);exit;
             $status_apvl = $fetch->approved_status;
            $stage_no1 = $fetch->apprv_stage;
            $project_nm = $fetch->sp_name;
            $subproject_nm = $fetch->subprj_id;
            $unique_id = $fetch->unique_id;
            // echo  $unique_id;exit;
            $prj_id = $fetch->prj_id;
            $project_manager = $fetch->project_manager;
            $project_crdntr = $fetch->project_crdntr;
            $site_empl = $fetch->site_empl;
            $created_on = date('Y-m-d H:i:s');
            $status = $fetch->status;
            $created_by = $fetch->created_by;
            $approved_status = $fetch->approved_status;
            $apprv_stage = $fetch->apprv_stage;
            $approved_by= $fetch->approved_by;
            $company_supervisor= $fetch->company_supervisor;
            // echo "hhhh".$company_supervisor;exit;

            $dist_id= $fetch->dist_id;
            $block_id= $fetch->block_id;
            $gram_id= $fetch->gram_id;
            $village_id= $fetch->village_id;
            $habitat= $fetch->habitat;
            $sprv_assign= $fetch->sprv_assign;

            //$org_id = $fetch->org;
             $org_id = '';
            $value="";

$query2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name limit 1");
// echo $action;exit;
$fetch1 = mysqli_fetch_array($query2);
if ($action == "Approve") {
    //  print_r($_POST); 
    $msg = $_POST[$fetch1['name']];
    //$unique_id =$_POST['unique_id'];
    $main_id = $_POST['main_id'];
    $menuid = $_POST['menuid'];
    $stage_no = $_POST['stage_no'];
    $apval_status = $_POST['apval_status'];
    $creator = $_POST['creator'];
    $proj_nm= $_POST['prj_name'];
    $sub_proj_nm= $_POST['subprj_name'];
    $deptid = getdeptid($con, $creator); //department id
   // $org_name= $_POST['organisation'];
    $approve_date = date('Y-m-d H:i:s A');
    //- status with
    $histrytable = "prj_manpower_history"; //- history table 
    $history_fornid = "prjm_id";
    //$maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approve_by"; //= history table approve_status by id
    $histry_act_status = 'status'; //= history table where approve_status status store
    $histry_remrk = "remark"; //history table 
    $stagenocol = "apvl_stage"; //- history table stage no

    $main_table = "prj_manpower_temp";
    $details_table = "prj_manpower_history";
    $approve = "status";
    $refidcol = "prjm_id"; //parent id coulmn name in approval details table
    $approvercol ="approve_by"; // approved by column name in approval details table
    $rate = '';

    $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$rate,$main_id,$apval_status,$details_table,$refidcol,$approvercol,$approve,$org_id);
//   echo '<pre>';print_r($resultdatas);exit;

    $nstatus = $resultdatas[0];//status  for main table 1
    $custage = $resultdatas[1];// stage no for main table 11
    $apstatus = $resultdatas[2];//status for history table 1
    $remark = $resultdatas[3];//remark for history table App
    $apprvstageno = $resultdatas[4];//stage no for history table 11

    //  echo "UPDATE `main_pr_req` SET `approved_status` = '$nstatus', `approved_by` = '$sessionid', `apprv_stage`='$custage' WHERE `id` ='$main_id'";exit;

    $appupd = mysqli_query($con, "UPDATE `prj_manpower_temp` SET `approved_status` = '$nstatus', `approved_by` = '$sessionid', `apprv_stage`='$custage' WHERE `id` ='$main_id'");
    $squeryl = mysqli_query($con, "INSERT INTO `prj_manpower_history`(`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$apstatus','$remark','$apprvstageno','$ip_address')");
    
   if ($appupd) {
        //-Notification --
       if ($nstatus == 1 && $custage == 11) {

            $query = "INSERT INTO `prj_manpower` (`unique_id`, `prj_id`, `project_manager`, `project_crdntr`, `site_empl`, `created_on`,`status`) VALUES ('$unique_id', '$prj_id', '$project_manager', '$project_crdntr', '$site_empl', '$created_on', '$status')";
            $sql_query= mysqli_query($con, $query);
            $query2 = "INSERT INTO `prj_supervisor_assign` (`company_supervisor`, `unique_id`) VALUES ('$company_supervisor', '$unique_id')";
            $sql_query3= mysqli_query($con, $query2);
          $query4 = "INSERT INTO `prj_manpower_person_assign` (`unique_id`, `did`, `bid`, `gid`, `vid`, `habitat`, `sprv_assign`) VALUES ('$unique_id', '$dist_id', '$block_id', '$gram_id', '$village_id', '$habitat', '$sprv_assign')";
            $sql_query6= mysqli_query($con, $query4);
           
            // prj_manpower_person_assign_temp
                    
            $sql_fetch = mysqli_query($con, "SELECT 
                    x.*,x.id AS main_id,
                    t.id,t.unique_id,t.orgn_name,
                    h.status AS his_status,h.prjm_id,
                    y.pname,
                    z.sp_name,
                    g.organisation,
                    a.spname,
                    m.fullname AS empflnm

                FROM 
                    prj_manpower_temp x
                LEFT JOIN `prj_manpower_history` h ON h.`prjm_id` = x.`id`
                LEFT JOIN `prj_order` t ON x.`prj_id` = t.`id`
                LEFT JOIN prj_project y ON y.id = t.project_name
                LEFT JOIN prj_order_details z ON t.unique_id = z.unique_id
                LEFT JOIN prj_subproject a ON z.sp_name = a.id
                LEFT JOIN prj_organisation g ON t.orgn_name = g.id
                LEFT JOIN mstr_emp m ON t.created_by = m.id
                WHERE x.status='1' AND x.prj_id= '$main_id'");

            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approved_status;
            $stage_no1 = $fetch->apprv_stage;
            $approver_id = $creator;
            $notificationmsg = "Assign manpower for Project: " . $fetch->pname . " and sub project: " . $fetch->spname . " and created on date:" . $approve_date . " Assign manpower is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];

            saveNotice($con, $main_id, "Assign manpower", "", "project/manpower/assign_manpower_approval.php", "", $notificationmsg, $approver_id, $sessionid, $approve_date);
            } 
       
            //- employee name
            $empName = getEmpByName($con,$fetch->report_submit_by); 

            $empid = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$creator' ");
            $ftchempid = mysqli_fetch_object($empid);
            $empName = $ftchempid->fullname;
            $get_tbl="prj_manpower_history";
            $frngky="prjm_id";
            $main_id_ss="id";
            $frntbl_app="approve_by";
            $frntbl_sts="status";
            $frntbl_stg="apvl_stage";
            $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl,$project_nm,$subproject_nm, $deptid,$value,$creator,$get_tbl,$frngky,$main_id,$frntbl_sts, $frntbl_stg,$frntbl_app);

            $approver_ids = explode(',', $employeeid);

            $notificationmsg = "Assign manpower Project: " . $fetch->pname . " and sub project: " . $fetch->spname . " and created on date:" . $approve_date . " Assign manpower is  Requested By " . $empName . " and is Pending for Approval from your Side";
          
            //print_r($approver_ids);exit;
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $main_id, "Assign manpower update", "", $page_url, "", $notificationmsg, $approver_id, $sessionid, $approve_date);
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
        $main_table = "prj_manpower_temp";
        $histrytable = "prj_manpower_history"; //- history table 
        $main_apvlstatus = "approved_status"; //main table status 
        $main_approved_by = "approved_by"; //main table approved by 
        $approve_date = date('Y-m-d H:i:s A');
        //  $created_on = date('d-m-Y', strtotime($fetchp->created_on));
        if ($status == 6) { //-- Reject
            $updatestage_no = $stage_no;

            $sql = mysqli_query($con, "UPDATE `prj_manpower_temp` SET `approved_status` = '$status', `approved_by` = '$sessionid', `apprv_stage`='$updatestage_no' WHERE `id` ='$main_id'");

            $squeryl = mysqli_query($con, "INSERT INTO `prj_manpower_history`(`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$status','$remarks','$updatestage_no','$ip_address')");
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
            $sql_fetch = mysqli_query($con, "SELECT 
                    x.*,x.id AS main_id,
                    t.id,t.unique_id,t.orgn_name,
                    h.status AS his_status,h.prjm_id,
                    y.pname,
                    z.sp_name,
                    g.organisation,
                    a.spname,
                    m.fullname AS empflnm

                FROM 
                    prj_manpower_temp x
                LEFT JOIN `prj_manpower_history` h ON h.`prjm_id` = x.`id`
                LEFT JOIN `prj_order` t ON x.`prj_id` = t.`id`
                LEFT JOIN prj_project y ON y.id = t.project_name
                LEFT JOIN prj_order_details z ON t.unique_id = z.unique_id
                LEFT JOIN prj_subproject a ON z.sp_name = a.id
                LEFT JOIN prj_organisation g ON t.orgn_name = g.id
                LEFT JOIN mstr_emp m ON t.created_by = m.id
                WHERE x.status='1' AND a.prjm_id= '$main_id'");

            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approved_status;
            $stage_no1 = $fetch->apprv_stage;

            $notificationmsg = "Assign manpower for Project: " . $fetch->pname . " and sub project: " . $fetch->spname . " and created on date:" . $approve_date . " Assign manpower is " . $actionValue . " by:" . $_SESSION['ERP_SESS_FULLNAME'];

            sendWfnotification($con,$notificationmsg,$main_id,"Assign manpower update ",'','',$apprv_id,$page_url,$sessionid);
            saveNotice($con, $main_id, "Assign manpower update", "", $page_url1, "", $notificationmsg, $creator, $sessionid, $approve_date);
            echo 1;
        } else {
            echo 2;
        }
    }
}

?>