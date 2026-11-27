<?php
require_once('../../auth.php');
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
include_once('../../workflownotif.php'); //-for noftification
$sessionid=$_SESSION['ERP_SESS_ID'];
?>
<?php
date_default_timezone_set("Asia/Calcutta");
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

$action = $_POST['action'];
//print_r($_POST); exit;
if($action =='approval_btn'){
    //print_r($_POST); exit;
    $main_id = $_POST['main_id'];
    $stage_no = $_POST['stage_no'];
    $apvl_status = $_POST['apvl_status'];
    $menuid = $_POST['menu_id'];
    $creator = $_POST['creator'];
    $msg = $_POST['apvl_msg'];
    if($_FILES['apvl_attch']['name'] !='' && !empty($_FILES['apvl_attch']['name'])){
   
    $bnkfile = pathinfo($_FILES['apvl_attch']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $bnkext = pathinfo($_FILES['apvl_attch']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $apvl_attch = $bnkfile.'-'.time().'.'.$bnkext;
    move_uploaded_file($_FILES["apvl_attch"]["tmp_name"], 'images/approval_attch/'.$apvl_attch);
    }
    else{
        $apvl_attch="";
    }

    $tot_stage = getTotalapprovalstage($con, $menuid); 
    $deptid = getdeptid($con, $creator); //=department id
    $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse 
    $created_at = date('Y-m-d H:i:s');
    $created_time = date('H:i:s');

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
        $updatestage_no = $stage_no+1;
        // for primary account set up 
        $query_bene_nm = mysqli_query($con, "SELECT beneficiary_nm,subtype FROM fin_beneficiary_accuntdtls WHERE id='" . $main_id . "'");
        $result_query_bene_nm = mysqli_fetch_object($query_bene_nm);
        $result_bene = mysqli_query($con, "SELECT * FROM fin_beneficiary_accuntdtls WHERE beneficiary_nm = '$result_query_bene_nm->beneficiary_nm' AND subtype = '$result_query_bene_nm->subtype' AND apvl_status != '6'");
        if(mysqli_num_rows($result_bene) > 1) {
            $reset_primary = mysqli_query($con, "UPDATE fin_beneficiary_accuntdtls SET primry_ac_stus = '0' WHERE beneficiary_nm = '$result_query_bene_nm->beneficiary_nm' AND subtype = '$result_query_bene_nm->subtype' AND id != '$main_id'");
            $updateqry = mysqli_query($con, "UPDATE `fin_beneficiary_accuntdtls` SET `primry_ac_stus`='1',`status`='1' WHERE id='".$main_id."'");
        }else{
            $updateqry = mysqli_query($con, "UPDATE `fin_beneficiary_accuntdtls` SET `primry_ac_stus`='1',`status`='1' WHERE id='".$main_id."' ");
        }
    } else {
        $cust_status = 2;
        $updatestage_no = $appro_stage_no;
    }
    $approve_culumn = "apvl_status"; //= main table approval column name
    $main_table = "fin_beneficiary_accuntdtls";
    $history_table = "fin_beneficiary_accunt_apvl"; //=approval histroy table

    if ($main_table != "" && $approve_culumn != "") {
        if ($cust_status == 1 || $cust_status == 2) {
            $statusvalue = $cust_status;
        } else if ($cust_status == 6) {
            $statusvalue = $cust_status;
        }
        $querydt = mysqli_query($con, "UPDATE `$main_table` SET `$approve_culumn`='$statusvalue',`stage_no`='$appro_stage_no' WHERE id = $main_id");
    }
    
    if ($querydt) {
        $query1 = mysqli_query($con, "INSERT INTO `$history_table` (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`,`ip_address`,`created_at`,`created_time`,`created_by`, `remarks`,`act_status`, `updated_on`)VALUES('$main_id','$appro_stage_no', '$sessionid', '$apvl_attch','$msg', '$ip_address', '$created_at','$created_time','$sessionid','$remarks','$cust_status','$created_at')");
    }
    
    if($query1){
        $get_maindtls = mysqli_query($con, "SELECT * FROM `fin_beneficiary_accuntdtls` WHERE `id` = '" . $main_id . "'");
        $finlapvl_dtls = mysqli_fetch_object($get_maindtls);
        if($finlapvl_dtls->apvl_status == 1){
            $apprv_id = $creator;
            $last_id = $main_id;
            $page_url = "master_fin/beneficiary/beneficiary_acuntlist.php";
            $notificationmsg = "This Beneficiary Account-" . $finlapvl_dtls->account_no . " Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con,$notificationmsg,$last_id,"Beneficiary ",'','',$apprv_id,$page_url,$sessionid);
          }else if($finlapvl_dtls->apvl_status == 2){
            $apvl_status1 = $finlapvl_dtls->apvl_status;
            $created_by1 = $finlapvl_dtls->created_by;
            $stage_no1 = $finlapvl_dtls->stage_no;
            $employeeid = getapprover($con, $menuid, $stage_no1, $apvl_status1, '', '', $deptid, '', $created_by1);
            $last_id = $main_id;
            $page_url = "master_fin/beneficiary/beneficiary_acuntlist.php";
            $notificationmsg = "This Beneficiary Account-" . $finlapvl_dtls->account_no . " Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
            
            sendWfnotification($con,$notificationmsg,$last_id,"Beneficiary",'','',$employeeid,$page_url,$sessionid);
        }
    	echo 1;
    }else{
    	echo 2;
    }
}
if($action == 'recheck_btn'){
    $main_id = $_POST['main_id'];
    $stage_no = $_POST['stage_no'];
    $apvl_status = $_POST['apvl_status'];
    $menuid = $_POST['menu_id'];
    $creator = $_POST['creator'];
    $msg = $_POST['rechek_msg'];

    $tot_stage = getTotalapprovalstage($con, $menuid); 
    $deptid = getdeptid($con, $creator); //=department id
    $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse 
    $created_at = date('Y-m-d H:i:s');
    $created_time = date('H:i:s');

    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_sqrydtls);
        $appro_stage_no = $getstage_details->stage_no; //= get approval stage number 
        $remarks = 'Recheck'; // Get Dynamic Remark
        
    }
    
    $cust_status = 3;
    $approve_culumn = "apvl_status"; //= main table approval column name
    $main_table = "fin_beneficiary_accuntdtls";
    $history_table = "fin_beneficiary_accunt_apvl"; //=approval histroy table

    $querydt = mysqli_query($con, "UPDATE `$main_table` SET `$approve_culumn`='$cust_status',`stage_no`='$appro_stage_no' WHERE id = $main_id");
    if ($querydt) {
        $query1 = mysqli_query($con, "INSERT INTO `$history_table` (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`,`ip_address`,`created_at`,`created_time`,`created_by`, `remarks`,`act_status`, `updated_on`)VALUES('$main_id','$appro_stage_no', '$sessionid', '$apvl_attch','$msg', '$ip_address', '$created_at','$created_time','$sessionid','$remarks','$cust_status','$created_at')");
    }
    
    if($query1){
        $get_maindtls = mysqli_query($con, "SELECT * FROM `fin_beneficiary_accuntdtls` WHERE `id` = '" . $main_id . "'");
        $finlapvl_dtls = mysqli_fetch_object($get_maindtls);
        $apprv_id = $creator;
        $last_id = $main_id;
        $page_url = "master_fin/beneficiary/beneficiary_acuntlist.php";
        $notificationmsg = "This Beneficiary Account-" . $finlapvl_dtls->account_no . " Rechecked By ".$_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con,$notificationmsg,$last_id,"Beneficiary",'','',$apprv_id,$page_url,$sessionid);
        
        echo 1;
    }else{
        echo 2;
    }

}
//-Rejected 
if($action == 'reject_btn'){
    $main_id = $_POST['main_id'];
    $stage_no = $_POST['stage_no'];
    $apvl_status = $_POST['apvl_status'];
    $menuid = $_POST['menu_id'];
    $creator = $_POST['creator'];
    $msg = $_POST['cancel_msg'];

    $tot_stage = getTotalapprovalstage($con, $menuid); 
    $deptid = getdeptid($con, $creator); //=department id
    $cashstatus = Checkcashstatus($con, $menuid); //  financial cash statuse 
    $created_at = date('Y-m-d H:i:s');
    $created_time = date('H:i:s');

    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $parent_id = $getrecid->id;
    if ($cashstatus == '0') {
        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $parent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_sqrydtls);
        $appro_stage_no = $getstage_details->stage_no; //= get approval stage number 
        $remarks = 'Reject'; // Get Dynamic Remark
        
    }
    
    $cust_status = 6;
    $approve_culumn = "apvl_status"; //= main table approval column name
    $main_table = "fin_beneficiary_accuntdtls";
    $history_table = "fin_beneficiary_accunt_apvl"; //=approval histroy table

    $querydt = mysqli_query($con, "UPDATE `$main_table` SET `$approve_culumn`='$cust_status',`stage_no`='$appro_stage_no' WHERE id = $main_id");
    if ($querydt) {
        $query1 = mysqli_query($con, "INSERT INTO `$history_table` (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`,`ip_address`,`created_at`,`created_time`,`created_by`, `remarks`,`act_status`, `updated_on`)VALUES('$main_id','$appro_stage_no', '$sessionid', '$apvl_attch','$msg', '$ip_address', '$created_at','$created_time','$sessionid','$remarks','$cust_status','$created_at')");
    }
    
    if($query1){
        $get_maindtls = mysqli_query($con, "SELECT * FROM `fin_beneficiary_accuntdtls` WHERE `id` = '" . $main_id . "'");
        $finlapvl_dtls = mysqli_fetch_object($get_maindtls);
        $apprv_id = $creator;
        $last_id = $main_id;
        $page_url = "master_fin/beneficiary/beneficiary_acuntlist.php";
        $notificationmsg = "This Beneficiary Account-" . $finlapvl_dtls->account_no . " Rechecked By ".$_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con,$notificationmsg,$last_id,"Beneficiary",'','',$apprv_id,$page_url,$sessionid);
        
        echo 1;
    }else{
        echo 2;
    }

}
?>