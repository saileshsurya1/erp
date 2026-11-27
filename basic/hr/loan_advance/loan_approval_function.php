<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../approvalmatrixfunction.php');

          ////////////////////// Approval work for Manage Loction //////////////////////////////

if(isset($_POST['action'])) {
   // echo "<pre>"; print_r($_POST); exit;

  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'hr/loan_advance/loan_listing_approve_user.php?lo_type=pending';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $approval_sqry  = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
  $getapproval=mysqli_fetch_object($approval_sqry);
  $parent_id = $getapproval->id;
  $financial_status = $getapproval->financial_status;
  $cash_range = $getapproval->cash_range_req;

    if($financial_status == '0'){
       $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
      
       $stage_count = mysqli_num_rows($approval_sqrydtls); 

       $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
    } else if($financial_status == '1' && $cash_range == '1'){
        $amount_fatch = mysqli_query($con,"SELECT * FROM fin_all_pay_request WHERE `id`='$allpayreqid'");

        $amount_data = $getapproval=mysqli_fetch_object($amount_fatch);

        $request_amount = $amount_data->payreq_amt;

        $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");

        $stage_count = mysqli_num_rows($approval_sqrydtls); 

        $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
    }

    $newstage = $getapproval_emp->stage_no;
    $remarksdetails = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '".$newstage."'"); 

    $stageremarks=mysqli_fetch_object($remarksdetails);

    $stage_remarks = $stageremarks->remarks;

    // if ($stage_count == 0) {
    //      $payreq_status = 1;
    // }else{
    //     $payreq_status = 2;
    // }
  if ($stage_count == '0') {
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $payreq_status = 1;
       $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

       $updstat = mysqli_query($con, "UPDATE `hr_advanceloan_request` SET `stage` = '11',`app_status`='1',`appr_by` = '$action_by' WHERE `id`='$id'");
       $sql = mysqli_query($con, "INSERT INTO `hr_advanceloan_request_history`(`lo_id`, `action_by`,`app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`,`ip_add`) VALUES ('$id','$action_by','1','0','$message','$stage_remarks','$approval_date','$ip_address')");

        $query_req = mysqli_query($con, "SELECT emp_srvc_reg_id,req_id FROM `hr_advanceloan_request`  WHERE id = '$id'");
        $fetch_req =mysqli_fetch_object($query_req);
          $emp_srvc_reg_id1= $fetch_req->emp_srvc_reg_id;
          $reqid = $fetch_req->req_id;
          $bank_name          = mysqli_real_escape_string($con, $_POST['bank_name']);
          $cheque_no          = mysqli_real_escape_string($con, $_POST['cheque_no']);
          $approved_amount    = $_POST['approved_amount'];
          $emi                = $_POST['emi'];
          $tenure             = $_POST['tenure'];
          $start_month        = $_POST['start_month'];
          $end_month          = $_POST['end_month'];
              //-------------------Insert Bank Cheque Details.
          $insertbankdetails  = mysqli_query($con, "INSERT INTO hr_advanceloan_cheque_details (req_id,emp_srvc_reg_id, bank_name,approved_amount, emi, tenure, cheque_no , start_month, end_month ,status) VALUES ('$reqid','$emp_srvc_reg_id1', '$bank_name', '$approved_amount', '$emi', '$tenure', '$cheque_no', '$start_month', '$end_month' , '1')");



          //----------------fINANCE APROVAL PART.
          //-------------------------------Loan ID and Loan date Calculation Part.
            $loan_date = date('Y-m-d H:i:s');
            $lid = mysqli_query($con,"SELECT `loan_id` FROM `hr_advanceloan_request` where `loan_id` !='' AND `app_status`='1' ORDER BY `loan_date` DESC limit 1");
            $count = mysqli_num_rows($lid);
            $get_last_id = mysqli_fetch_object($lid);

              if($get_last_id->loan_id != NULL) {
                $lloanid = $get_last_id->loan_id;
                //echo $lloanid.'<br>';
                $num=explode('PR', $lloanid);
                if (isset($num[1]) || !empty($num[1])){
                  $nwno = $num[1]+1;
                  $loan_id = 'LA/PR'.$nwno;
                  //echo $nwno;
                }  
              }else{
                $loan_id = 'LA/PR1';
              }
        
          //-------------------------------Update Finance Approval Approval
            $sql12 = mysqli_query($con, "UPDATE hr_advanceloan_request SET loan_id='$loan_id', loan_date='$loan_date' WHERE req_id='$reqid'");
                 
            if($sql12){//-------------------------------Fetching bank details.
               $fetchdateqry = mysqli_query($con, "SELECT x.`emi`, x.`start_month`, x.`end_month`, y.`fullname_id` FROM `hr_advanceloan_cheque_details` x, `hr_advanceloan_request` y WHERE x.req_id='$reqid' AND x.`req_id`=y.req_id");
                    $fetchdate =mysqli_fetch_object($fetchdateqry);
                    
                  $emi=$fetchdate->emi;
                //-------------------------------Calculating the months in between dates
                  $sdate=$fetchdate->start_month;
                    $edate=$fetchdate->end_month;
          
                  $pay_tatus='';
                    $startDate = new DateTime($sdate);
                    $endDate = new DateTime($edate);
                  $endDate = $endDate->modify( '+1 month' );
            
                    $dateInterval = new DateInterval('P1M');
                    $datePeriod   = new DatePeriod($startDate, $dateInterval, $endDate);
                     
                   $monthCount = 0;
                //------------------------------- Loop for inserting Month.
                foreach ($datePeriod as $date) {
                  $month=$date->format('F');
                  $my_details=$date->format('Y-m');
                  $emp_id = $fetchdate->fullname_id;
                  $chkp = mysqli_query($con,"SELECT * FROM hr_employee_salary_processing x ,hr_employee_salary_report y WHERE x.month='$my_details' AND x.id = y.unique_id AND y.emp_id='$emp_id' AND x.f_appr = '3'");
                    $chkprw = mysqli_num_rows($chkp);
                  if($chkprw>0){
                     $pay_status = '2';
                  }else{
                     $pay_status = '0';
                  }
                 $created_on = date('Y-m-d H:i:s');
                 $update_on = '';

                 //-------------------------------Insert Emi Details.
                  $insert_month_details = mysqli_query($con, "INSERT INTO `hr_advloan_emi_month_details` (`req_id`, `loan_id`,`my_details`, `months`, `emi_amount`,`amount_paid`, `pay_status`, `created_on`, `update_on`, `status`) VALUES ('$reqid','$loan_id','$my_details', '$month', '$emi','0','$pay_status', '$created_on', '$update_on', '1')");
                  $monthCount++;
                }
                      //CHECKING NUMBER OF CANCELLED MONTHS.
                   $chkcnclmnth = mysqli_query($con,"SELECT COUNT(my_details) AS num FROM `hr_advloan_emi_month_details` WHERE `req_id`='$reqid' AND `pay_status`='2'");
                   $chkcnclmnthrs = mysqli_fetch_object($chkcnclmnth);
                      //echo $chkcnclmnthrs->num;
                if($chkcnclmnthrs->num>0){
                  $count = $chkcnclmnthrs->num;
                  for($i=0;$i<=$count;$i++){
                     //fetching last month of loan id.
                     $ftchlstmnth = mysqli_query($con,"SELECT * FROM `hr_advloan_emi_month_details` where req_id= '$reqid'AND id IN ( SELECT max(id) FROM `hr_advloan_emi_month_details` group by loan_id)");
                     $ftchlstmnthdata=mysqli_fetch_object($ftchlstmnth);
                     $req_id=$ftchlstmnthdata->req_id;
                     $loan_id2=$ftchlstmnthdata->loan_id;
                      //echo $loan_id2;
                     $my_details1=$ftchlstmnthdata->my_details;
                     $my_details=date('Y-m', strtotime($my_details1. ' + 1 month')); // adding one more month to the cancellec month
                     $months=date('F', strtotime($my_details));
                     $emi_amount=$ftchlstmnthdata->emi_amount;
       
                     $pay_status='0';
                     $created_on=date('Y-m-d H:i:s');
                     $status='1';
                        //------------insert new month for the cancelation of emi
                      $addrowal=mysqli_query($con,"INSERT INTO `hr_advloan_emi_month_details` (req_id, loan_id, my_details, months, emi_amount, amount_paid, pay_status, created_on,update_on,status) VALUES('$reqid','$loan_id2','$my_details','$months','$emi_amount','0','$pay_status','$created_on','','$status')");
                           $i++;
                  }
                }        
            }


  }else{
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $payreq_status = 2;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $updstat = mysqli_query($con, "UPDATE `hr_advanceloan_request` SET  `stage` = '".$newstage."', `app_status`='2' ,`appr_by` = '$action_by' WHERE `id`='$id'");
         
    $sql = mysqli_query($con, "INSERT INTO `hr_advanceloan_request_history`(`lo_id`, `action_by`,`app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`,`ip_add`) VALUES ('$id','$action_by','1','$newstage','$message','$stage_remarks','$approval_date','$ip_address')");

  }
  if($updstat){
    $leave_all = mysqli_query($con, "SELECT * FROM `hr_advanceloan_request` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($leave_all);
      if($final_req->app_status == 1){
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $employeeid = $final_req->fullname_id;
         $last_id = $final_req->id;
         $req_id = $final_req->req_id;
         $notificationmsg = " loan Request ".$final_req->req_id." is Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
        saveNotice($con, $last_id,"loan request", '', "hr/loan_advance/viewadvanceloan.php?id=".$req_id." &view_id=". $last_id . "", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
      }elseif($final_req->app_status == 2){
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $url = 'hr/loan_advance/loan_listing_approve_user.php?lo_type=pending';
        $sessionid =  $final_req->fullname_id;
        $deptid = getdeptid($con,$sessionid);
        $menuid = getMenuById($con,$url);
        $status = $final_req->app_status;
        // $employeeid = getapprover($con,$menuid,$newstage,$status);
        $employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'',$sessionid);
        $last_id = $final_req->id;
        $req_id = $final_req->req_id;
        $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;
        $notificationmsg = "loan Request ".$final_req->req_id." is Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
       saveNotice($con, $last_id,"loan request", '', "hr/loan_advance/viewadvanceloan.php?id=".$req_id." &view_id=". $last_id . "", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
    }
  }
}

if(isset($_POST['actionrecheck'])) {
  //echo "<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'hr/loan_advance/loan_listing_approve_user.php?lo_type=pending';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_advanceloan_request WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->fullname_id;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `hr_advanceloan_request` SET  `app_status`='3' ,`appr_by` = '$action_by' WHERE id = '$id'");
  
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sql = mysqli_query($con, "INSERT INTO `hr_advanceloan_request_history`(`lo_id`, `action_by`,`app_status`, `stage_no`, `msg`,`created_on`,`ip_add`) VALUES ('$id','$action_by','3','$stageNo','$message','$approval_date','$ip_address')");
  
  if($sql) {
    $locdetails = mysqli_query($con, "SELECT * FROM `hr_advanceloan_request` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id;
    $req_id = $final_req->req_id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_advanceloan_request` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->fullname_id;//created by this person
    $notificationmsg = " loan request ".$final_req->req_id." is rechecked  by :  " . $created_by ; //notification msg
    saveNotice($con, $last_id,"loan request", '', "hr/loan_advance/viewadvanceloan.php?id=".$req_id." &view_id=". $last_id . "", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}




if(isset($_POST['actioncancel'])) {
  // echo "<pre>";print_r($_POST); exit;
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'hr/loan_advance/loan_listing_approve_user.php?lo_type=pending';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_advanceloan_request WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage; 
  $creator         = $stage_no_res->fullname_id;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $update_stage_no = mysqli_query($con, "UPDATE `hr_advanceloan_request` SET  `app_status`='6' ,`appr_by` = '$action_by' WHERE id = '$id'");
  $sql = mysqli_query($con, "INSERT INTO `hr_advanceloan_request_history`(`lo_id`, `action_by`, `app_status`, `stage_no`, `msg`,`created_on`,`ip_add`) VALUES ('$id','$action_by','6','$stageNo','$message','$approval_date','$ip_address')");
  
  if($sql) {
    $locdetails = mysqli_query($con, "SELECT * FROM `hr_advanceloan_request` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id;
    $req_id = $final_req->req_id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_advanceloan_request` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->fullname_id;//created by this person

    $notificationmsg = "loan request ".$final_req->req_id." is cancelled by :  " . $created_by ; //notification msg
    saveNotice($con, $last_id,"loan request", '', "hr/loan_advance/viewadvanceloan.php?id=".$req_id." &view_id=". $last_id . "", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}




if(isset($_POST['actionhold'])) {
  //echo "<pre>";print_r($_POST); exit;
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'hr/loan_advance/loan_listing_approve_user.php?lo_type=pending';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['lo_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $action_by       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM hr_advanceloan_request WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $creator         = $stage_no_res->fullname_id;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `hr_advanceloan_request` SET  `app_status`='4' ,`appr_by` = '$action_by' WHERE id = '$id'");

  
  $sql = mysqli_query($con, "INSERT INTO `hr_advanceloan_request_history`(`lo_id`, `action_by`, `app_status`, `stage_no`, `msg`,`created_on`,`ip_add`) VALUES ('$id','$action_by','4','$stageNo','$message','$approval_date','$ip_address')");


  
  if($sql) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $locdetails = mysqli_query($con, "SELECT * FROM `hr_advanceloan_request` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($locdetails);
    $last_id = $final_req->id; 
    $req_id = $final_req->req_id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->action_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_advanceloan_request` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->fullname_id;//created by this person
    $notificationmsg = "loan request ".$final_req->req_id." is hold by :  " . $created_by ; //notification msg
    saveNotice($con, $last_id,"loan request", '', "hr/loan_advance/viewadvanceloan.php?id=".$req_id." &view_id=". $last_id . "", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
     
    } 
}                 

?>
