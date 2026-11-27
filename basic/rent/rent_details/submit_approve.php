<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('rentfunction.php'); 

?>
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    date_default_timezone_set('Asia/Kolkata');
    $datetime = date('Y-m-d H:i:s');
    if (!empty($_POST['action'])) {
        $action = $_POST['action'];
    }
    $appr_code = "";
    if ($apval_status == 1) {
        $appr_code = "post";
    }else{
        $appr_code = "during";
    }

    $qry2 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name limit 1");

    $fetch1 = mysqli_fetch_array($qry2);

    if($action=='Approve'){

        $msg = $_POST[$fetch1['name']];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $ip_address = getUserIpAddr();
        $approveparent_id = $getrecid->id;
        if ($cashstatus == '0'){
            // echo"SELECT `id`,`stage_no` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1";die();
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $approve_stage_no = $getstage_details->stage_no; 
            $remark = getdynamicRemarks($con, $approveparent_id, $approve_stage_no);
        }

        if($approve_stage_no == 0){
            $status = 1;
            $updatestage_no = 11;
        }else {
            $status = 2;
            $updatestage_no = $approve_stage_no;
        }
        $main_table = "rent_entry_details";
        $details_table = "rent_details_approval_history";
        $approve = "ent_status";

        $sql=approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address);

        if($sql){
            $url = "rent/rent_details/mng_rent_apprvl.php?lo_type=pending";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `rent_code`,`ent_status`,`stage_no`,`prj_id`,`sp_id`,`rent_rate`,`owner_id`,`created_by` FROM `rent_entry_details` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->ent_status;
            $created_by = $rqt_red->created_by;
            $amount = $rqt_red->rent_rate;
            $rent_code = $rqt_red->rent_code;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $last_id = $parent_id; 
            $project_id = $rqt_red->prj_id;
            $subproj_id = $rqt_red->sp_id;
            $owner_id = $rqt_red->owner_id;
            $created_by = $rqt_red->created_by;
            $emp_id_dtls = getapprover($con, $menuid, $updatestage_no, $status, $project_id,$subproj_id,$deptid,$amount,$created_by);
            $ownerdetails = mysqli_query($con, "SELECT `companynm` FROM `prj_creditor` WHERE `id`='".$owner_id."'");
                            $ownerdtls = mysqli_fetch_object($ownerdetails);
                            $ownername = $ownerdtls->companynm;
            $notificationmsg = "Rent Details Having Rent Code : ".$rent_code." AND Owner Name : ".$ownername." Of Rs ".$amount." Is Pending For  Approval In ".$stage_name." Stage"; 
            // sendWfnotification($con, $notificationmsg, $last_id, "RENT", '0', $amount, $emp_id_dtls, $url, $sessionid);
            saveNotice($con, $last_id, "RENT", '0', $url, $amount, $notificationmsg, $emp_id_dtls, $_SESSION['ERP_SESS_ID'], $datetime);
            echo 1;            
        }else{
            echo 2;
        }
    }
    
    $qry3 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name LIMIT 10 OFFSET 1");
    $i = 1;
    
    while ($fetch = mysqli_fetch_array($qry3)){
        $actionValue = $fetch['name'];
    
        if($action == $actionValue){

            $msg = $_POST[$actionValue];
            $menuid = $_POST['menu_id'];
            $apval_status = $_POST['apval_status'];
            $created_by = $_POST['created_by'];
            $parent_id = $_POST['parent_id'];
            $dept_id = getdeptid($con, $created_by);
            $stage_no = $_POST['stage_no']; 
            $created_at = date('Y-m-d H:i:s');
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $cashstatus = Checkcashstatus($con, $menuid);
            $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getrecid = mysqli_fetch_object($recordetails);
            $approveparent_id = $getrecid->id;
            $remark = $actionValue; 
            $hold_days = $_POST['hold_days'];
            $ip_address = getUserIpAddr();
            $status = getStatusForActionValue($con,$actionValue);
            $main_table = "rent_entry_details";
            $details_table = "rent_details_approval_history";
            $approve = "ent_status";

            $cashstatus = Checkcashstatus($con, $menuid);
            $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getrecid = mysqli_fetch_object($recordetails);
            $approveparent_id = $getrecid->id;
            if ($cashstatus == '0'){
                $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
                $getstage_details = mysqli_fetch_object($approval_dtls);
                $stage_name = $getstage_details->stage; 

            }
            
            if($status == 6){ // Reject
                $updatestage_no=$stage_no;
                $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark,$ip_address);
            } elseif($status == 2){ // Release
                $updatestage_no=$stage_no;
                $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark,$ip_address);
            } elseif($status == 3){ // Recheck
                $updatestage_no=0;
                $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark,$ip_address);
            } elseif($status == 4){ // Hold
                $updatestage_no=0;
                $sql = hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date,$ip_address);
            }
            
            if($sql==1){
                $url = "rent/rent_details/mng_rent_apprvl.php?lo_type=pending";
                $menuid = getMenuById($con, $url);
                $rqt_dtls = mysqli_query($con,"SELECT `rent_code`,`ent_status`,`stage_no`,`prj_id`,`sp_id`,`rent_rate`,`owner_id`,`created_by` FROM `rent_entry_details` WHERE `id` ='" . $parent_id . "'");
                $rqt_red =  mysqli_fetch_object($rqt_dtls);
                $status = $rqt_red->ent_status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->rent_rate;
                $rent_code = $rqt_red->rent_code;    
                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;
                $last_id = $parent_id; 
                $project_id = $rqt_red->prj_id;
                $subproj_id = $rqt_red->sp_id;
                $owner_id = $rqt_red->owner_id;

                $notificationmsg = "Rent Details Having Rent Code : ".$rent_code." AND Owner Name : ".$ownername." Of Rs ".$amount." Is ".$actionValue." In ".$stage_name." Stage by approver: ".$created_nm."";//notification msg
                // sendWfnotification($con, $notificationmsg, $parent_id, "RENT", '0', $amount, $created_by, $url, $sessionid);
                saveNotice($con, $last_id, "RENT", '0', $url, $amount, $notificationmsg, $created_by, $sessionid, $datetime);
                echo 1;
            }else{
                echo 2;
            }
        }
    }


    function getUserIpAddr(){
        if(!empty($_SERVER['HTTP_CLIENT_IP'])){
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }else{
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }
?>