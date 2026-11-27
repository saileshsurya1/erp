<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');

//Rashmi's Activity Start
include('../../erp_reports/all_activity/function.php');
//Rashmi's Activity End

if ($_POST['action'] === 'updatesbmt') {
    $id = $_GET['id'];    
    $bankname = mysqli_real_escape_string($con, $_POST['bnkname']); 
    $sql = mysqli_query($con, "SELECT `id` FROM `fin_bankname` WHERE `bankname` LIKE '$bankname' AND `id` != '$id'");
    $count = mysqli_num_rows($sql);
    if ($count > 0) {
        echo "2"; // Bank name already exists
    } else {
      
        $up_state = "UPDATE `fin_bankname` SET `bankname`='$bankname', `status`='0', `stage_no`= '0' WHERE `id`='$id'";
        $up_state_sql = mysqli_query($con, $up_state);
        $message = "Bank Name: $bankname updated successfully.";     
        $created_at = date("Y-m-d H:i:s");
        $created_by = $_SESSION['ERP_SESS_ID'];
        $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
        $stage_no = '0';
        $approve_status = '0';
        $parent_id = $id;
        $remark = "Rechecked"; 
       
        $up_state_history_details = "INSERT INTO `fin_bank_history_details` (`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES ('$parent_id', '$message', '0', '$created_at', '$created_by', '$remark', '$stage_no', '0000-00-00', '$approve_status', '$ip_address')";      
        $up_state_history_details_sql = mysqli_query($con, $up_state_history_details);      
        if ($up_state_sql && $up_state_history_details_sql) {       
          
            // Send notification
            $menuurl = "master_fin/manageBank/mng_bankname.php";        
            $menuid = getMenuById($con, $menuurl);                
            $empid = $created_by; 
            $dept_id = getdeptid($con, $empid);          
            $stage_no = '0';
            $status = '0';
            $employeeid = getapprover($con, $menuid, $stage_no, $status, "", "", $dept_id, "");        
            $status_type = "Updated";
            $last_id = '';
            $page_url = "master_fin/manageBank/mng_bankname.php";        

            $notmsg = "Bank Name :". $bankname . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
            sendWfnotification($con,$notmsg,$last_id,"Bank Details",'','',$employeeid,$page_url,$created_by);
            //Rashmi's Activity Start
            $module          = "Master Data";
            $sub_module      = "Finance";
            $sub_sub_module  = "Manage Bank";
            $sub_sub_module2 = "Update An Organisation";
            $sts_dtls        = "Updated";
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $module_dtls     = "master_fin/manageBank/view_bank.php?id=" . $id;
            $storeActivity = storeAllActivity(
                $con,
                $module,
                $sub_module,
                $module_dtls,
                $sts_dtls,
                $ip_address,
                $sessionid,
                $sub_sub_module,
                $sub_sub_module2
            );
            //Rashmi's Activity End
            echo "1"; // Success
        } else {
            echo "0"; // Error
        }
    } 
}
?>
