<?php
require_once('../auth.php');
require_once('../config.php');
include_once('../workflownotif.php');  // Workflow Notification 
include_once('../approvalmatrixfunction.php'); /// dynamic approve_status
include_once "../erp_reports/all_activity/function.php";

?>

<?php //echo("hello");exit;
date_default_timezone_set("Asia/Calcutta");
include_once('address_pur_details_page.php');

$page_url = 'master/approve_mngaddress.php'; //- for notification for approval
$page_url1 = 'master/mngaddress.php';  //- for notification for user
$sessionid = $_SESSION['ERP_SESS_ID'];
$approve_date = date('Y-m-d H:i:s');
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
$ip_address = $_SERVER['REMOTE_ADDR'];

$query2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name limit 1");
$fetch1 = mysqli_fetch_array($query2);
//---- for searching approval-----
if ($action == "approve") {

    // $po_id = $_POST['po_id'];
    // $bid_eng = $_POST['bid_by_id'];
    $msg = $_POST['approve_rf'];
    $main_id = $_POST['parent_id'];
    $action_type = $_POST['action_type'];
    // echo $action_type;
    // exit;
    // $unique_id_value = $_POST['unique_id']; //- unique id for po block unblock
    $menuid = $_POST['menu_id'];
    $stage_no = $_POST['stage_no'];
    $apval_status = $_POST['apval_status'];
    $creator = $_POST['created_by'];
    $deptid = getdeptid($con, $creator); //department id
    $approve_date = date('Y-m-d H:i:s');
    $histrytable = "pur_address_approval_history"; //- history table 
    $history_fornid = "rel_id";
    //$maintbl_id = $main_id; // - main table id
    $histry_apvlid = "approve_by"; //= history table approve_status by id
    $histry_act_status = 'status'; //= history table where approve_status status store
    $histry_remrk = "remark"; //history table 
    $stagenocol = "apvl_stage"; //- history table stage no
    $main_table = "pur_address";
    $details_table = "pur_address_approval_history";
    $approve = "status";
    // echo $approve;
    // exit;
    $refidcol = "rel_id"; //parent id coulmn name in approval details table
    $approvercol = "approve_by"; // approved by column name in approval details table
    $rate = '';
    // $orgn_id = 'org_id

    // echo "SELECT org_id FROM pur_address WHERE id = '$main_id'";

    // echo "after query";

    $select_org_id = mysqli_query($con, "SELECT subprj_id , prj_id , org_id FROM pur_address WHERE id = '$main_id'");
    $fetch3 = mysqli_fetch_array($select_org_id);
    $org_value = $fetch3['org_id'];
    $prj_id = $fetch3['prj_id'];
    $subprj_id = $fetch3['subprj_id'];

    //   echo "menuid = $menuid<br>stage_no = $stage_no<br>rate = $rate<br>main_id = $main_id<br>apval_status = $apval_status<br>details_table = $details_table<br>refidcol = $refidcol<br>approvercol = $approvercol<br>approve = $approve<br>deptid = $deptid<br>creator = $creator<br>org_value = $org_value<br>stagenocol = $stagenocol";
// exit;



    //   echo "afterecho of all variable";

    $where = "$refidcol = '$main_id' ORDER BY `id` DESC LIMIT 1";
    $group_id = getDbResult($con, 'group_id', $details_table, $where);


    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $rate, $main_id, $apval_status, $details_table, $refidcol, $approvercol, $approve, $prj_id, $subprj_id, $deptid, $creator, $org_value, $stagenocol, 'group_id', $group_id);
    $nstatus = $resultdatas[0];//status  for main table 1
    $custage = $resultdatas[1];// stage no for main table 11
    $apstatus = $resultdatas[2];//status for history table 1
    $remark = $resultdatas[3];//remark for history table App
    $apprvstageno = $resultdatas[4];//stage no for history table 11
    $apprvgroupid = $resultdatas[5];//group id for history table


    // echo $nstatus;
    // echo $custage;
    // echo $apstatus;
    // echo $apprvstageno;
    // exit;

    $appupd = mysqli_query($con, "UPDATE `pur_address` SET `final_approval` = '$nstatus', `approved_by` = '$sessionid', `approval_stage`='$custage' WHERE `id` ='$main_id'");


    $squeryl = mysqli_query($con, "INSERT INTO `pur_address_approval_history`(`rel_id`, `dtlmsg`, `approve_by`, `approve_dt`, `status`, `remark`, `apvl_stage`,`group_id`, `ip_address`) VALUES ('$main_id','$msg','$sessionid','$approve_date','$apstatus','$remark','$apprvstageno','$apprvgroupid','$ip_address')");





    if ($nstatus == 1 && $custage == 11 && $apprvstageno == 11) {
        $appupd = mysqli_query($con, "UPDATE `pur_address` SET `status` = '1' WHERE `id` ='$main_id'");
        // echo "if";
        // exit;
    }




    if ($appupd) {
        if ($nstatus == 1 && $custage == 11 && $apprvstageno == 11) {
            $sql_fetch_tndr = mysqli_query($con, "
            SELECT 
                x.addrss_type, x.sid, x.did, x.pin_code , x.gst_no,
                state.sname AS state_name,
                district.distname AS district_name,
                approver.fullname AS approved_by_name
            FROM pur_address_approval_history a
            LEFT JOIN pur_address x ON a.rel_id = x.id
            LEFT JOIN prj_state state ON x.sid = state.id
            LEFT JOIN prj_district district ON x.did = district.id
            LEFT JOIN mstr_emp approver ON a.approve_by = approver.id
            WHERE a.rel_id = '$main_id'
            LIMIT 0, 1");

            // $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            // $emp_created = mysqli_fetch_object($emp_dtls);
            // $created_nm = $emp_created->fullname;


            $tndr = mysqli_fetch_object($sql_fetch_tndr);

            $address_type = $tndr->addrss_type;
            $approved_by_name = $tndr->approved_by_name;
            $dist_name = $tndr->district_name;
            $state_name = $tndr->state_name;
            $gst_no = $tndr->gst_no;
            $pincode = $tndr->pin_code;

            $notificationmsg = $address_type . " with state: " . $state_name . " and district: " . $dist_name . " and pin: " . $pincode . " has been Approved by " . $_SESSION['ERP_SESS_FULLNAME'] . " on " . $approve_date . ".";
            // echo $notificationmsg;
            // exit;

            $approver_id = $creator;
            saveNotice($con, $main_id, $address_type, " ", "master/mngaddressAll.php", "", $notificationmsg, $approver_id, $sessionid, $approve_date);
            
            $module = "Master data";
            $sub_module = "Purchase";
            $sts_dtls = "Approved"; // put action status details
            $module_dtls = "master/viewaddrss_details.php?id=" . $main_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, "Manage Address", "");


        } else {
            // Fetch details from tend_searching for requester notification
            $sql_fetch = mysqli_query($con, "
            SELECT 
                x.*,
                x.addrss_type, x.sid, x.did, x.pin_code , x.gst_no,
                state.sname AS state_name,
                district.distname AS district_name,
                approver.fullname AS approved_by_name
            FROM pur_address_approval_history a
            LEFT JOIN pur_address x ON a.rel_id = x.id
            LEFT JOIN prj_state state ON x.sid = state.id
            LEFT JOIN prj_district district ON x.did = district.id
            LEFT JOIN mstr_emp approver ON a.approve_by = approver.id
            WHERE a.rel_id = '$main_id'
            LIMIT 0, 1");

            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->final_approval;
            $stage_no1 = $fetch->approval_stage;
            $project_nm = $fetch->prj_id;
            $subproject_nm = $fetch->subprj_id;
            $org_id = $fetch->org_id;
            $value = "";


            $address_type = $fetch->addrss_type;
            $approved_by_name = $fetch->approved_by_name;
            $dist_name = $fetch->district_name;
            $state_name = $fetch->state_name;
            $gst_no = $fetch->gst_no;
            $pincode = $fetch->pin_code;


            $empid = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$creator'");
            $ftchempid = mysqli_fetch_object($empid);
            $empName = $ftchempid->fullname;

            $get_tbl = "pur_address_approval_history";
            $frngky = "rel_id";
            $main_id_ss = "id";
            $frntbl_app = "approve_by";
            $frntbl_sts = "status";
            $frntbl_stg = "apvl_stage";

            $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl, $project_nm, $subproject_nm, $deptid, $value, $creator, $get_tbl, $frngky, $main_id, $frntbl_sts, $frntbl_stg, $frntbl_app, $org_id, 'group_id', $group_id);





            $approver_ids = explode(',', $employeeid);

            $notificationmsg = $address_type . "with state: " . $state_name . " and district: " . $dist_name . " and pin: " . $pincode . " is pending for your approval.";


            // $notificationmsg = $address_type. " with state: " . $state_name . " and district: " . $dist_name .  " and pin: " . $pincode . " has been Approved by " . $approved_by_name . " on " . $approve_date . ".";

            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $main_id, $address_type, " ", "master/approve_mngaddress.php", "", $notificationmsg, $approver_id, $sessionid, $approve_date);
            }
            
            $module = "Master data";
            $sub_module = "Purchase";
            $sts_dtls = "Approved"; // put action status details
            $module_dtls = "master/viewaddrss_details.php?id=" . $main_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, "Manage Address", "");
        }
        echo 1;
    } else {
        echo 2;
    }
}






// ----for hold, relaese, reject
$qry3 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name LIMIT 10 OFFSET 1");
$i = 1;

while ($fetch = mysqli_fetch_array($qry3)) {
    $actionValue = $fetch['name'];
    //echo  $action;exit;

    if ($action == $actionValue) {
        // print_r($_POST); exit;
        $msg_rej = $_POST['cancel_rf'];
        // $po_id = $_POST['po_id'];
        // $bid_eng = $_POST['bid_by_id'];
        $msg = $_POST[$actionValue];
        $main_id = $_POST['parent_id'];
        // $unique_id_value = $_POST['unique_id']; //- unique id for po block unblock
        $menuid = $_POST['menu_id'];
        $stage_no = $_POST['stage_no'];
        $apval_status = $_POST['apval_status'];
        $creator = $_POST['created_by'];
        $hold_days = $_POST['hold_days']; //- for hold day
        $remarks = $actionValue;
        $status = getStatusForActionValue($con, $actionValue);
        // echo $status; // Debugging output
        $main_table = "pur_address";
        $histrytable = "pur_address_approval_history"; //- history table 
        $main_apvlstatus = "final_approval"; //main table status 
        $main_approved_by = "approved_by"; //main table approved by 
        $approve_date = date('Y-m-d H:i:s');
        $msg_hold = $_POST['hold_rf'];
        $msg_release = $_POST['release_rf'];
        $msg_recheck = $_POST['recheck_rf'];
        $remarks = $actionValue;

        $where = "`rel_id` = '$main_id' ORDER BY `id` DESC LIMIT 1";
        $group_id = getDbResult($con, 'group_id', $histrytable, $where);

        if ($status == 6) { //-- Reject
            $updatestage_no = $stage_no;
            // echo "hehd6";
            // exit;
            $sql = mysqli_query($con, "UPDATE `pur_address` SET `final_approval` = '$status', `approved_by` = '$sessionid', `approval_stage`='$updatestage_no' , `status` = '6' WHERE `id` ='$main_id'");

            $squeryl = mysqli_query($con, "INSERT INTO `pur_address_approval_history`(`rel_id`, `dtlmsg`, `approve_by`, `approve_dt`, `status`, `remark`, `apvl_stage`,`group_id`, `ip_address`) VALUES ('$main_id','$msg_rej','$sessionid','$approve_date','$status','$remarks','$updatestage_no',$group_id,'$ip_address')");
        } elseif ($status == 2) {  //-- Release
            $updatestage_no = $stage_no;



            $sql = release_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg_release, $remarks, $ip_address, $main_approved_by, $group_id);
            // print_r($sql);  echo'<pre>';
            // // exit;
        } elseif ($status == 3) { // Recheck
            $updatestage_no = 0;

            $sql = recheck_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg_recheck, $remarks, $ip_address, $main_approved_by, $group_id);
            // print_r($sql);echo'<pre>';
        } elseif ($status == 4) { // Hold
            $updatestage_no = 0;
            $sql = hold_details($con, $main_id, $main_apvlstatus, $main_table, $histrytable, $status, $updatestage_no, $sessionid, $msg_hold, $remarks, $hold_days, $hold_end_date, $ip_address, $main_approved_by, $group_id);

            // echo $sql;
            // exit;
        }
        if ($sql == 1) {
            // echo "success";
            // exit;
            // -Notification --
            $sql_fetch = mysqli_query($con, "SELECT 
                x.*,
                x.addrss_type, x.sid, x.did, x.pin_code , x.gst_no,
                a.approve_by,
                state.sname AS state_name,
                district.distname AS district_name,
                approver.fullname AS approved_by_name
            FROM pur_address_approval_history a
            LEFT JOIN pur_address x ON a.rel_id = x.id
            LEFT JOIN prj_state state ON x.sid = state.id
            LEFT JOIN prj_district district ON x.did = district.id
            LEFT JOIN mstr_emp approver ON a.approve_by = approver.id
            WHERE a.rel_id = '$main_id'
            LIMIT 0, 1");

            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approved_status;
            $stage_no1 = $fetch->apprv_stage;

            $address_type = $fetch->addrss_type;
            $approved_by_name = $fetch->approved_by_name;
            $dist_name = $fetch->district_name;
            $state_name = $fetch->state_name;
            $gst_no = $fetch->gst_no;
            $pincode = $fetch->pin_code;



            $notificationmsg = $address_type . " with state: " . $state_name . " and district: " . $dist_name . " and pin: " . $pincode . " " . $actionValue . " by: " . $_SESSION['ERP_SESS_FULLNAME'] . " on " . $approve_date;


            saveNotice($con, $main_id, "$addrss_type WITH PINCODE $pin_code AND GST NO $gst_no", " ", "master/mngaddress.php", "", $notificationmsg, $creator, $sessionid, $approve_date);



            $module = "Master data";
            $sub_module = "Purchase";
            $sts_dtls = $actionValue; // put action status details
            $module_dtls = "master/viewaddrss_details.php?id=" . $main_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, "Manage Address", "");



            echo 1;

        } else {
            // echo "error";
            echo 2;
        }

    }
}
?>