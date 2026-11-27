<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Calcutta");
include_once('sbmt_loan_apvl.php');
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
        $rate = $_POST['total'];
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $ip_address = getUserIpAddr();
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        
        $approveparent_id = $getrecid->id;
        if ($cashstatus == '0'){
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
            $getstage_details = mysqli_fetch_object($approval_dtls);
            $approve_stage_no = $getstage_details->stage_no; 
            $remark = getdynamicRemarks($con, $approveparent_id, $approve_stage_no);
        }else{
            $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no` FROM module_approval_matrix_details WHERE '$rate' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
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
        $main_table = "fin_loan_sanction";
        $details_table = "fin_loan_sanction_history_details";
        $approve = "finaldd_status";

        $sql=approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$ip_address);

        if($sql){
            $url ="finance/loan_sanction/loansanction.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `finaldd_status`,`created_by`,`sanc_amt`,`sanc_id`,`stage_no` FROM `fin_loan_sanction` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status = $rqt_red->finaldd_status;
            $created_by = $rqt_red->created_by;
            $amount = $rqt_red->sanc_amt;
            $sanc_id = $rqt_red->sanc_id;
            $deptid = getdeptid($con, $created_by);
            $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $last_id = $parent_id; 
            $project_id = '';
            $subproj_id = '';
            $emp_id_dtls = getapprover($con, $menuid, $updatestage_no, $status, $project_id,$subproj_id,$deptid,$amount,$created_by);
            if($emp_id_dtls != ''){
                $nxt_aprvr_id = $emp_id_dtls;
                $notificationmsg = "Loan Sanction No: ". $sanc_id ."  of Rs. ".$rate."  Approved By:  " . $created_nm . " Now Pending For Approval In Your Side, Kindly Check it."; //notification msg
            }else{
                $nxt_aprvr_id = $rqt_red->created_by;
                $notificationmsg = "Loan Sanction No: ". $sanc_id ."  of Rs. ".$rate."  Approved By:  " . $created_nm . " In Final Stage"; //notification msg
            }
           

            saveNotice($con, $last_id, "Loan Sanction", '0', $url, $amount, $notificationmsg, $nxt_aprvr_id, $sessionid, $datetime);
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
            $rate = $_POST['total'];
            $ip_address = getUserIpAddr();
            $status = getStatusForActionValue($con,$actionValue,$stage_no);
            $main_table = "fin_loan_sanction";
            $details_table = "fin_loan_sanction_history_details";
            $approve = "finaldd_status";

            $cashstatus = Checkcashstatus($con, $menuid);
            $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getrecid = mysqli_fetch_object($recordetails);
            $approveparent_id = $getrecid->id;
            if ($cashstatus == '0'){
                $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
                $getstage_details = mysqli_fetch_object($approval_dtls);
                $stage_name = $getstage_details->stage; 
            }else{
                $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$rate' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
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
                $url = "finance/loan_sanction/loansanction.php";
                $menuid = getMenuById($con, $url);
                $rqt_dtls = mysqli_query($con,"SELECT `finaldd_status`,`created_by`,`sanc_amt`,`sanc_id`,`stage_no` FROM `fin_loan_sanction` WHERE `id` ='" . $parent_id . "'");
                $rqt_red =  mysqli_fetch_object($rqt_dtls);
                $status = $rqt_red->check_status;
                $amount = $rqt_red->sanc_amt;
                $created_by = $rqt_red->created_by;
                $sanc_id = $rqt_red->sanc_id;
                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;
                $project_id = $rqt_red->prj_id;
                $subproj_id = $rqt_red->sub_prj_id;
                $emp_id_dtls = getapprover($con, $menuid, $stage_no, $status,$project_id,$subproj_id,$deptid,$amount,$created_by);
                $notificationmsg = "Loan Sanction No: ".$sanc_id." of Rs. ".$rate." ".$actionValue." By Approver: ".$created_nm." In ".$stage_name." Stage";
                saveNotice($con, $parent_id, "Loan Sanction", '0', $url, $amount, $notificationmsg, $created_by, $sessionid, $datetime);
                echo 1;
            }else{
                echo 2;
            }
        }
    }
?>
