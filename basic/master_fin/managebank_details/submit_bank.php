<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once('mng_bankacc_count.php');
date_default_timezone_set("Asia/Calcutta");

//Rashmi's Activity start
include_once("../../erp_reports/all_activity/function.php");

$module          = "Master Data";
$sub_module      = "Finance";
$sub_sub_module  = "Manage Bank Account";
$sub_sub_module2 = "Manage Bank Account Number Details";
$ip_address      = $_SERVER['REMOTE_ADDR'];
//rashmi's Activity end
?>

<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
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

    if($action=='approve'){
        $msg = $_POST[$fetch1['name']];
        $menuid = $_POST['menu_id'];
        $apval_status = $_POST['apval_status'];
        $created_by = $_POST['created_by'];
        $parent_id = $_POST['parent_id'];
        $dept_id = getdeptid($con, $created_by);
        $stage_no = $_POST['stage_no'];
        $total_aprv_stage = getTotalapprovalstage($con,$menuid); 
        $created_at = date('Y-m-d H:i:s');
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $cashstatus = Checkcashstatus($con, $menuid);
        $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getrecid = mysqli_fetch_object($recordetails);
        $approveparent_id = $getrecid->id;
        if ($cashstatus == '0'){
            $approval_dtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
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
        $main_table = "fin_bank";
        $details_table = "fin_bank_history_details";
        $approve = "status";
        $sql=approval_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark);
        if($sql){
            $url ="master_fin/managebank_details/mngbankaccount.php";
            $menuid = getMenuById($con, $url);
            $rqt_dtls = mysqli_query($con,"SELECT `id`, `orgname`, `nickname`, `cifno`, `bnkname`, `branch`, `accnum`, `ifsc`, `location`, `chequebook`, `account_doc`, `passbook`, `created_on`, `created_by`, `status`, `updated_at`, `stage_no`, `approved_by` FROM `fin_bank` WHERE `id` ='" . $parent_id . "'");
            $rqt_red =  mysqli_fetch_object($rqt_dtls);
            $status1 = $rqt_red->status;
            $stage_no1 = $rqt_red->stage_no;
            $accountnum = $rqt_red->accnum;
            $createdby = $rqt_red->created_by;
            $mainid = $rqt_red->id;
            
            $emp_dt= mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
            $emp_created1 = mysqli_fetch_object($emp_dt);
            $created_nm1 = $emp_created1->fullname;
            $projectid = '';
            $subprojectid = '';
            $reqstamnt = '';
            $deptid = getdeptid($con, $createdby);
            $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
            $emp_created = mysqli_fetch_object($emp_dtls);
            $created_nm = $emp_created->fullname;
            $refdata1 = $rqt_red->id;
            
            $gettable = 'fin_bank_history_details';    
            $colfield1 = 'parent_id';
            $historytb_apvlid = 'created_by';
            $historytable_apvl_status = 'approve_status'; 
            $approval_date = date("Y-m-d H:i:s");
            $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt, $createdby);
            $approver_ids = explode(',', $emp_id_dtls);
            if ($status1 == 1) {
                $raiser_notification_msg = "Bank Account Number :".$accountnum." your requested by". $created_nm1 . " has been approved by " . $created_nm . ".";
                saveNotice($con, $refdata1, " Bank Account Details", '', "master_fin/managebank_details/viewbankaccount.php?id=$mainid&menuid=$menuid", '', $raiser_notification_msg, $createdby, $sessionid, $approval_date);
            } else {
                $notificationmsg ="Bank Account Number  :".$accountnum." of new bank account number requested by " . $created_nm1 . " is approved by approver: " . $created_nm . " Now waiting for the next approval. It is pending on your side.";

                foreach ($approver_ids as $approver_id) {
                    saveNotice($con, $refdata1, "Bank Account Details", '', "master_fin/managebank_details/viewbankaccount.php?id=$mainid&menuid=$menuid", '', $notificationmsg, $approver_id, $sessionid, $approval_date);
                }
            }
            //Rashmi's Activity Start
            if ($status1 == 1) {
                $sts_dtls = "Final Approved";
            } else {
                $sts_dtls = "Approved";
            }
            $module_dtls = "master_fin/managebank_details/viewbankaccount.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            //Rashmi's Activity End
            echo 1;
        }
    }
    
?>
<?php
    $qry3 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name LIMIT 10 OFFSET 1");
    $i = 1;
    
    while ($fetch = mysqli_fetch_array($qry3)){
        $actionValue = $fetch['name'];
    
        if($action == $actionValue){
           // echo $actionValue;
           //print_r($_POST);exit;
            $msg = $_POST[$actionValue];
            $menuid = $_POST['menu_id'];
            $apval_status = $_POST['apval_status'];
            $created_by = $_POST['created_by'];
            $parent_id = $_POST['parent_id'];
            $dept_id = getdeptid($con, $created_by);
            $stage_no = $_POST['stage_no'];
            $total_aprv_stage = getTotalapprovalstage($con, $menuid); 
            $created_at = date('Y-m-d H:i:s');
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $cashstatus = Checkcashstatus($con, $menuid);
            $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getrecid = mysqli_fetch_object($recordetails);
            $approveparent_id = $getrecid->id;
            $remark = $actionValue; 
    
            $status = getStatusForActionValue($con,$actionValue);
    
            $main_table = "fin_bank";
            $details_table = "fin_bank_history_details";
            $approve = "status";
            
            if($status == 6){ // Reject
                $updatestage_no=$stage_no;
                $sql = approval_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark);
            } elseif($status == 2){ // Release
                $updatestage_no=$stage_no;
                $sql = release_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark);
            } elseif($status == 3){ // Recheck
                $updatestage_no=0;
                $sql = recheck_details($con, $parent_id, $approve, $main_table, $details_table, $status, $updatestage_no, $sessionid, $msg, $remark);
            } elseif($status == 4){ // Hold
                $updatestage_no=$stage_no;
                $sql = hold_details($con,$parent_id,$approve,$main_table,$details_table,$status,$updatestage_no,$sessionid,$msg,$remark,$hold_days,$hold_end_date);
            }
    
            if($sql==1){
                $url ="master_fin/managebank_details/mngbankaccount.php";
                $menuid = getMenuById($con, $url);
                $rqt_dtls = mysqli_query($con,"SELECT `id`, `orgname`, `nickname`, `cifno`, `bnkname`, `branch`, `accnum`, `ifsc`, `location`, `chequebook`, `account_doc`, `passbook`, `created_on`, `created_by`, `status`, `updated_at`, `stage_no`, `approved_by` FROM `fin_bank` WHERE `id` ='" . $parent_id . "'");
                $rqt_red =  mysqli_fetch_object($rqt_dtls);
                $status1 = $rqt_red->status;
                $stage_no1 = $rqt_red->stage_no;
                $accountnum = $rqt_red->accnum;
                $createdby = $rqt_red->created_by;
                $emp_dt= mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $createdby);
                $emp_created1 = mysqli_fetch_object($emp_dt);
                $created_nm1 = $emp_created1->fullname;
                $mainid = $rqt_red->id;
                $projectid = '';
                $subprojectid = '';
                $reqstamnt = '';
                $deptid = getdeptid($con, $createdby);
                $emp_dtls = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id =" . $sessionid);
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;
                $refdata1 = $rqt_red->id;
                $gettable = 'fin_bank_history_details';    
                $colfield1 = 'parent_id';
                $historytb_apvlid = 'created_by';
                $historytable_apvl_status = 'approve_status'; 
                $approval_date = date("Y-m-d H:i:s");
                $emp_id_dtls = getapprover($con, $menuid, $stage_no1, $status1, $projectid, $subprojectid, $deptid, $reqstamnt, $createdby);
                $notificationmsg ="Bank Account Number :".$accountnum." of new bank account number requested by " . $created_nm1 . " is ".$actionValue." by approver: " . $created_nm . ".";
                //$notificationmsg = "Bank Account Details $actionValue by approver: $created_nm"; //notification msg
                saveNotice($con, $refdata1, "Bank Account Details", '', "master_fin/managebank_details/viewbankaccount.php?id=$mainid&menuid=$menuid", '', $notificationmsg, $createdby, $sessionid, $approval_date);
                //Rashmi's Activity Start
                $status_map = array(
                    'Reject' => 'Rejected',
                    'Hold' => 'Hold',
                    'Release' => 'Released',
                    'Recheck' => 'Rechecked'
                );
                $sts_dtls = isset($status_map[$actionValue]) ? $status_map[$actionValue] : $actionValue;
                $module_dtls = "master_fin/managebank_details/viewbankaccount.php?id=" . $parent_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
                //Rashmi's Activity End
                echo 1;
            }else{
                echo 2;
            }
        }
    }
?>