<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include('../../workflownotif.php');
    include('../../approvalmatrixfunction.php');
    //Rashmi's Activity Start
    include('../../erp_reports/all_activity/function.php');
    //Rashmi's Activity End
    $msg = '';
if ($_POST['action'] === 'usrsbmt') {
    $bankname = mysqli_real_escape_string($con, $_POST['bnkname']);     
    $created_by = $_SESSION['ERP_SESS_ID'];      
    $checkQuery = "SELECT `id` FROM `fin_bankname` WHERE `bankname` LIKE '$bankname'";
    $checkResult = mysqli_query($con, $checkQuery);
    $rowcount=mysqli_num_rows($checkResult);
    if ($rowcount > 0 ) {
        echo 2;     
    } else {       
       
    $created_on = date('Y-m-d H:i:s');
    $hold_end_date = "0000-00-00";
    $approve_status = 0; 
    $insquery = "INSERT INTO `fin_bankname` (`bankname`, `created_on`,`created_by`, `status`, `stage_no`) VALUES ('$bankname', '$created_on','$created_by', '0','0')";  
    $sql = mysqli_query($con, $insquery); 
    if($sql){
            
    $created_on = date('Y-m-d H:i:s');
    $last_inserted_id = mysqli_insert_id($con); // Get the last inserted ID
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    // Insert into the history table using the last inserted ID
    $historyInsertQuery = "INSERT INTO `fin_bank_history_details` (`parent_id`, `message`, `hold_days`,`created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES ('$last_inserted_id', 'Request Raised', '0', '$created_on', '$created_by', 'Raised','0', '$hold_end_date', '$approve_status', '$ip_address')";   
    $historySql = mysqli_query($con, $historyInsertQuery);
    if($historySql){
               
                //*******notification add*********//
                $menuurl = "master_fin/manageBank/mng_bankname.php";  
                         
                $menuid = getMenuById($con,$menuurl); 
                 
                $empid = $_SESSION['ERP_SESS_ID']; 
                                                      
                $dept_id = getdeptid($con, $empid);
                      
                $stage_no = '0';
                
                $status = '0';                
                $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"",$empid);
                
                $status_type = "Added";            
                $last_id =$last_inserted_id;
                $page_url = "master_fin/manageBank/mng_bankname.php";
                $notmsg = "Bank Name :". $bankname ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";   
                sendWfnotification($con,$notmsg,$last_id,"Bank Details",'','',$employeeid,$page_url,$created_by);
                //Rashmi's Activity Start
                $module          = "Master Data";
                $sub_module      = "Finance";
                $sub_sub_module  = "Manage Bank";
                $sub_sub_module2 = "Add Bank Name";
                $sts_dtls        = "Raised";
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $module_dtls     = "master_fin/manageBank/view_bank.php?id=" . $last_inserted_id;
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
              
                /*notification */
                echo "1"; // Success indicator
            }else{
                echo "3";// error message
            }  
        }            
    }
}

?>

