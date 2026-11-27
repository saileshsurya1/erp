<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../approvalmatrixfunction.php');

if (isset($_POST['sbmt'])) {
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $url = 'hr/WFH/hr_wfh_list.php';
  $menuid = getMenuById($con,$url);// provide menu ida
  $sl=1;
 foreach($_POST["update"] as $updatekey=>$total_record){
 //echo "<pre>" ;print_r( $_POST );exit;
  $sl               = $_POST['sl'][$updatekey]; 
  $unique_id        = $sl.'-'.WFH.'-'.date("Y-m-d H:i:s");  
  $total_record     = count($_POST['update'][$updatekey]); 
  $stage            = $_POST['stage'];
  $appr_status      = $_POST['appr_status'];
  $remark           = $_POST['remark'];
  $created_on       = date("Y-m-d H:i:s");
  $created_by       = $_SESSION['ERP_SESS_ID'];
  $status           = $_POST['status'];
  $mstr_emp_id      = $_POST['mstr_emp_id'][$updatekey]; 
  $service_reg_id   = $_POST['srvc_reg_id'][$updatekey]; 
  $dept_id          = $_POST['dept_id'][$updatekey];
  $loc_id           = $_POST['loc_id'][$updatekey];
  $dept_head        = $_POST['dept_head'][$updatekey];
  $ra               = $_POST['ra'][$updatekey];
  $emp_code         = $_POST['emp_code'][$updatekey];
  $fromdt           = $_POST['from_dt'][$updatekey];
  $todt             = $_POST['to_dt'][$updatekey];
  $purpose          = $_POST['purpose'][$updatekey];

  $sql1="INSERT INTO `hr_wfh_emp_details`(`unique_id`,`mstr_emp_id`, `srvc_reg_id`, `dept_id`, `loc_id`, `dep_head`, `ra`, `emp_code`, `from_dt`, `to_dt`, `purpose`, `created_on`, `created_by`,`stage`, `status`,`appr_status`,`remark`,`reconcile_status`,`reconcile_stage`) VALUES ('$unique_id','$mstr_emp_id','$service_reg_id','$dept_id','$loc_id','$dept_head','$ra','$emp_code','$fromdt','$todt','$purpose','$created_on','$created_by','0','0','0','$remark','5','5')";
 $sql7 = mysqli_query($con, $sql1);
 $last_id = $con->insert_id; 
 }
  if ($sql7) {
    $created_on = date('Y-m-d H:i:s');
    $page_url = "hr/WFH/hr_wfh_list.php";
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $stage_no = 0;
    $status = 0;

    $deptid = getdeptid($con,$sessionid); 
     $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,''); 
    $notificationmsg = "WFH is Created  by :  " . $created_by . " and pending for Approval in your side. "; //notification msg

   sendWfnotification($con, $notificationmsg, $last_id, "HR", '', '',  $reciever, "hr/WFH/hr_wfh_list.php?id=" . $last_id . "&menuid=" . $menuid . "", $sessionid);

   echo "<script>alert('WFH notification send Successfully.');window.location.replace('hr_wfh_list.php');</script>";
   }
}

//////////////////////////////// Approval Work for WFH page ///////////////////////////////////////////

if(isset($_POST['action'])) {
    //print_r($_POST);exit;
    $sl             =1;
    $uniqueid       =  $sl++.'/'.WFH.'/'.date("YmdHis"); 
    $id             = $_POST['wfh_id'];
    $reqaprvlmsg    =$_POST['msg'];
    $menuid         = $_POST['menu_id'];
    $status         = $_POST['status'];
    $stageno        = $_POST['stageno'];
    $approval_date  = date("Y-m-d H:i:s");
    $approved_by    = $_SESSION['ERP_SESS_ID'];
    $stat_msg_by    = $_SESSION['ERP_SESS_ID'];
    $emp_name       = $_SESSION['ERP_SESS_ID'];
    $created_on     = date("Y-m-d H:i:s");
    $approval_sqry  = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
    $getapproval=mysqli_fetch_object($approval_sqry);
    $parent_id = $getapproval->id;
    $financial_status = $getapproval->financial_status;
    $cash_range = $getapproval->cash_range_req;

    if($financial_status == '0'){
       $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
       $stage_count = mysqli_num_rows($approval_sqrydtls); 

       $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
    }else if($financial_status == '1' && $cash_range == '1'){
        $amount_fatch = mysqli_query($con,"SELECT * FROM fin_all_pay_request WHERE `id`='$allpayreqid'");

        $amount_data = $getapproval=mysqli_fetch_object($amount_fatch);

        $request_amount = $amount_data->payreq_amt;

        $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");

        $stage_count = mysqli_num_rows($approval_sqrydtls); 

        $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);

    }

    $newstage = $getapproval_emp->stage_no;//stage number
    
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
       $updstat = mysqli_query($con, "UPDATE `hr_wfh_emp_details` SET `stage` = '11',`status`='1' WHERE `id`='$id'");
       
       $sql = mysqli_query($con, "INSERT INTO `hr_wfh_msg_details`(`unique_id`, `wfh_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `stage_remark`,`created_on`, `status`,`emp_name`)VALUES ('$uniqueid','$id','$sessionid', '1', '$newstage', '$reqaprvlmsg', '$stage_remarks','$created_on', '0','$emp_name')");

      // $final_ap_date = mysqli_query($con, "UPDATE `fin_payment_request` SET `final_approved_date`='$created_on' WHERE `id`='$payreqid'");

    } else {
       $payreq_status = 2;
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $updstat = mysqli_query($con, "UPDATE `hr_wfh_emp_details` SET  `stage` = '".$newstage."', `status`='2' WHERE `id`='$id'");
       
        $sql = mysqli_query($con, "INSERT INTO `hr_wfh_msg_details`(`unique_id`, `wfh_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `stage_remark`,`created_on`, `status`,`emp_name`)VALUES ('$uniqueid','$id','$sessionid', '2', '$newstage', '$reqaprvlmsg', '$stage_remarks','$created_on', '0','$emp_name')");
    }
    
    if($updstat){
        $vendordetails = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `id` = '".$id."'");

        $final_req = mysqli_fetch_object($vendordetails);

        if($final_req->status == 1){
             $sessionid = $_SESSION['ERP_SESS_ID'];
            $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
            $efqcr = mysqli_query($con, $eqcr);
            $egqcr = mysqli_fetch_object($efqcr);
            $created_by = $egqcr->fullname;
            $employeeid = $final_req->created_by;

            $last_id = $final_req->id;

            $notificationmsg = "Wfh Request Approved By ".$_SESSION['ERP_SESS_FULLNAME'];

            sendWfnotification($con,$notificationmsg,$last_id,"wfh",'','',$employeeid,"hr/WFH/hr_wfh_list.php",'');

        }elseif($final_req->status == 2){
            $url = 'hr/WFH/hr_wfh_list.php';

            $menuid = getMenuById($con,$url);

            $status = $final_req->status;

            $employeeid = getapprover($con,$menuid,$newstage,$status);

            $last_id = $final_req->id;
            $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
            $efqcr = mysqli_query($con, $eqcr);
            $egqcr = mysqli_fetch_object($efqcr);
            $created_by = $egqcr->fullname;

            $notificationmsg = "WFH is Approved  by :  " . $_SESSION['ERP_SESS_FULLNAME'] . " and pending for Approval in your side. "; //notification msg


            sendWfnotification($con,$notificationmsg,$last_id,"wfh",'','',$employeeid,"hr/WFH/hr_wfh_list.php",'');
        }

            echo 1;
    }
}
if(isset($_POST['actionrecheck'])) {
   //print_r($_POST['actionrecheck']);exit;
  $sl             =1;
  $uniqueid       =  $sl++.'/'.WFH.'/'.date("YmdHis");
  $id             = $_POST['wfh_id'];
  $message        = $_POST['msg'];
  $status         = $_POST['status'];
  $stageno        = $_POST['stage'];
  $created_on     = date("Y-m-d H:i:s");
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $sessionid      = $_SESSION['ERP_SESS_ID'];
  
  $sql="INSERT INTO `hr_wfh_msg_details`(`unique_id`, `wfh_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `created_on`, `status`,`emp_name`)VALUES ('$uniqueid','$id','$sessionid', '3', '$stageNo', '$message', '$created_on', '0','$emp_name')";

  $result = mysqli_query($con,$sql);
  if($result) {
      
    $fnlstat = mysqli_query($con, "UPDATE `hr_wfh_emp_details` SET `status`='3' WHERE `id`='".$id."'");

    $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `arrear_id` = '".$id."' AND `status` = '3'");

    $final_req = mysqli_fetch_object($supplierdetails);

    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");

    $empdtls = mysqli_fetch_object($empdetails);

    $empname = $empdtls->fullname;//Action Done by this person

    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `id`='".$id."'");

    $requestby = mysqli_fetch_object($requestbydtls);

    $requestbyid = $requestby->created_by;//created by this person

    /*notification */

    $notificationmsg = "WFH is rechecked  by :  " .$created_by ; //notification msg

    sendWfnotification($con,$notificationmsg,$last_id,"wfh",'','',$requestbyid,"hr/WFH/hr_wfh_list.php",'');  
    }  
}
if(isset($_POST['actioncancel'])) {
  $sl             =1;
  $uniqueid       =  $sl++.'/'.WFH.'/'.date("YmdHis");
  $id             = $_POST['wfh_id'];
  $message        = $_POST['msg'];
  $status         = $_POST['status'];
  $stageno        = $_POST['stage'];
  $created_on     = date("Y-m-d H:i:s");
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $sessionid      = $_SESSION['ERP_SESS_ID'];
  
  $sql="INSERT INTO `hr_wfh_msg_details`(`unique_id`, `wfh_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `created_on`, `status`,`emp_name`)VALUES ('$uniqueid','$id','$sessionid', '6', '$stageNo', '$message', '$created_on', '0','$emp_name')";

  $result = mysqli_query($con,$sql);
  if($result) {
      
    $fnlstat = mysqli_query($con, "UPDATE `hr_wfh_emp_details` SET `status`='6' WHERE `id`='".$id."'");

    $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `arrear_id` = '".$id."' AND `status` = '6'");

    $final_req = mysqli_fetch_object($supplierdetails);

    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");

    $empdtls = mysqli_fetch_object($empdetails);

    $empname = $empdtls->fullname;//Action Done by this person

    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `id`='".$id."'");

    $requestby = mysqli_fetch_object($requestbydtls);

    $requestbyid = $requestby->created_by;//created by this person

    /*notification */

         $notificationmsg = "WFH is cancel  by :  " .$created_by ; //notification msg

        sendWfnotification($con,$notificationmsg,$last_id,"wfh",'','',$requestbyid,"hr/WFH/hr_wfh_list.php",'');  
    }    
}
if(isset($_POST['actionhold'])) {
  $sl             =1;
  $uniqueid       =  $sl++.'/'.WFH.'/'.date("YmdHis");
  $id             = $_POST['wfh_id'];
  $message        = $_POST['msg'];
  $status         = $_POST['status'];
  $stageno        = $_POST['stage'];
  $created_on     = date("Y-m-d H:i:s");
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $sessionid      = $_SESSION['ERP_SESS_ID'];
  
  $sql="INSERT INTO `hr_wfh_msg_details`(`unique_id`, `wfh_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `created_on`, `status`,`emp_name`)VALUES ('$uniqueid','$id','$sessionid', '4', '$stageNo', '$message', '$created_on', '0','$emp_name')";

  $result = mysqli_query($con,$sql);
  if($result) {
      
    $fnlstat = mysqli_query($con, "UPDATE `hr_wfh_emp_details` SET `status`='4' WHERE `id`='".$id."'");

    $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `arrear_id` = '".$id."' AND `status` = '4'");

    $final_req = mysqli_fetch_object($supplierdetails);

    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");

    $empdtls = mysqli_fetch_object($empdetails);

    $empname = $empdtls->fullname;//Action Done by this person

    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `id`='".$id."'");

    $requestby = mysqli_fetch_object($requestbydtls);

    $requestbyid = $requestby->created_by;//created by this person

    /*notification */

        $notificationmsg = "WFH is hold  by :  " .$created_by ; //notification msg
        sendWfnotification($con,$notificationmsg,$last_id,"wfh",'','',$requestbyid,"hr/WFH/hr_wfh_list.php",'');  
    }  
}
  
   //////////////// APPROVAL SECTION FOR RECONCILE PAGE OF WFH APPLICATION ////////////////////////

 if(isset($_POST['reconcileaction'])) {
    //print_r($_POST);exit;
    $sl                =1;
    $uniqueid          =  $sl++.'/'.WFH.'/'.date("YmdHis"); 
    $id                = $_POST['wfh_id'];
    $reqaprvlmsg       =$_POST['msg'];
    $menuid            = $_POST['menu_id'];
    $status            = $_POST['status'];
    $stageno           = $_POST['stageno'];
    $reconcile_status  = $_POST['rec_status'];
    $reconcile_stage   = $_POST['rec_stage'];
    $approval_date     = date("Y-m-d H:i:s");
    $approved_by       = $_SESSION['ERP_SESS_ID'];
    $stat_msg_by       =    $_SESSION['ERP_SESS_ID'];
    $emp_name          = $_SESSION['ERP_SESS_ID'];
    $created_on        = date("Y-m-d H:i:s");
    $approval_sqry     = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
    $getapproval=mysqli_fetch_object($approval_sqry);

    $parent_id = $getapproval->id;
    $financial_status = $getapproval->financial_status;
    $cash_range = $getapproval->cash_range_req;

    if($financial_status == '0'){
       $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$reconcile_stage' ORDER BY stage_no ASC LIMIT 1");
       $stage_count = mysqli_num_rows($approval_sqrydtls); 

       $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);

    }else if($financial_status == '1' && $cash_range == '1'){
    $amount_fatch = mysqli_query($con,"SELECT * FROM fin_all_pay_request WHERE `id`='$allpayreqid'");

    $amount_data = $getapproval=mysqli_fetch_object($amount_fatch);

    $request_amount = $amount_data->payreq_amt;

    $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$reconcile_stage' ORDER BY stage_no ASC LIMIT 1");

    $stage_count = mysqli_num_rows($approval_sqrydtls); 

    $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);

}

    $newstage = $getapproval_emp->stage_no;//stage number
    
    $remarksdetails = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '".$newstage."'"); 

    $stageremarks=mysqli_fetch_object($remarksdetails);

    $stage_remarks = $stageremarks->remarks;
//print_r($newstage);exit;
    // if ($stage_count == 0) {
    //      $payreq_status = 1;
    // }else{
    //     $payreq_status = 2;
    // }

    if ($stage_count == '0') {
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $payreq_status = 1;
      $updstat = mysqli_query($con, "UPDATE `hr_wfh_emp_details` SET `reconcile_stage` = '11',`reconcile_status`='1' WHERE `id`='$id'");
       $sql = mysqli_query($con,"INSERT INTO `hr_wfh_reconcile_msg`(`unique_id`, `wfh_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`, `status`)VALUES ('$uniqueid','$id','$approved_by', '1','$stageno', '$reqaprvlmsg', '$stage_remarks','$created_on', '0')");

      // $final_ap_date = mysqli_query($con, "UPDATE `fin_payment_request` SET `final_approved_date`='$created_on' WHERE `id`='$payreqid'");

    } else {
       $payreq_status = 2;
       $sessionid = $_SESSION['ERP_SESS_ID'];
      $updstat = mysqli_query($con, "UPDATE `hr_wfh_emp_details` SET  `reconcile_stage` = '".$newstage."', `reconcile_status`='2' WHERE `id`='$id'");
       
       
        $sql = mysqli_query($con, "INSERT INTO `hr_wfh_reconcile_msg`(`unique_id`, `wfh_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`, `status`)VALUES ('$uniqueid','$id','$approved_by', '1','$stageno', '$reqaprvlmsg', '$stage_remarks','$created_on', '0')");
    }

    if($updstat){
        $vendordetails = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `id` = '".$id."'");

        $final_req = mysqli_fetch_object($vendordetails);

        if($final_req->status == 1){
             $sessionid = $_SESSION['ERP_SESS_ID'];
            $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
            $efqcr = mysqli_query($con, $eqcr);
            $egqcr = mysqli_fetch_object($efqcr);
            $created_by = $egqcr->fullname;
            $employeeid = $final_req->created_by;

            $last_id = $final_req->id;

            $notificationmsg = "Reconcile is Approved By ".$_SESSION['ERP_SESS_FULLNAME'];

            sendWfnotification($con,$notificationmsg,$last_id,"wfh",'','',$employeeid,"hr/WFH/hr_wfh_list.php",'');

        }elseif($final_req->status == 2){
            $url = 'hr/WFH/hr_wfh_list.php';

            $menuid = getMenuById($con,$url);

            $status = $final_req->status;

            $employeeid = getapprover($con,$menuid,$newstage,$status);

            $last_id = $final_req->id;
            $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
            $efqcr = mysqli_query($con, $eqcr);
            $egqcr = mysqli_fetch_object($efqcr);
            $created_by = $egqcr->fullname;

            $notificationmsg = "Reconcile is Approved  by :  " . $_SESSION['ERP_SESS_FULLNAME'] . " and pending for Approval in your side. "; //notification msg


            sendWfnotification($con,$notificationmsg,$last_id,"wfh",'','',$employeeid,"hr/WFH/hr_wfh_list.php",'');
        }

            echo 1;
    }
}
   if(isset($_POST['reconcilerecheck'])) {
   //print_r($_POST['actionrecheck']);exit;
  $sl                =1;
  $uniqueid          =  $sl++.'/'.WFH.'/'.date("YmdHis");
  $id                = $_POST['wfh_id'];
  $message           = $_POST['msg'];
  $status            = $_POST['status'];
  $stageno           = $_POST['stage'];
  $reconcile_status  = $_POST['reconcile_status'];
  $reconcile_stage   = $_POST['reconcile_stage'];
  $created_on        = date("Y-m-d H:i:s");
  $approval_date     = date("Y-m-d H:i:s");
  $emp_name          = $_SESSION['ERP_SESS_ID'];
  $sessionid         = $_SESSION['ERP_SESS_ID'];

  $sql="INSERT INTO `hr_wfh_reconcile_msg`(`unique_id`, `wfh_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`, `status`)VALUES ('$uniqueid','$id','$sessionid', '3', ' $stageno', '$message', '$stage_remarks','$created_on', '0')";

  $result = mysqli_query($con,$sql);
  if($result) {
      
    $fnlstat = mysqli_query($con, "UPDATE `hr_wfh_emp_details` SET `reconcile_status`='3' WHERE `id`='$id'");

    $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `arrear_id` = '".$id."' AND `reconcile_status` = '3'");

    $final_req = mysqli_fetch_object($supplierdetails);

    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");

    $empdtls = mysqli_fetch_object($empdetails);

    $empname = $empdtls->fullname;//Action Done by this person

    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `id`='".$id."'");

    $requestby = mysqli_fetch_object($requestbydtls);

    $requestbyid = $requestby->created_by;//created by this person

    /*notification */

    $notificationmsg = "Reconcile is rechecked  by :  " .$created_by ; //notification msg

    sendWfnotification($con,$notificationmsg,$last_id,"wfh",'','',$requestbyid,"hr/WFH/hr_wfh_list.php",'');  
    }  
}
if(isset($_POST['reconcilecancel'])) {
  $sl                =1;
  $uniqueid          =  $sl++.'/'.WFH.'/'.date("YmdHis");
  $id                = $_POST['wfh_id'];
  $message           = $_POST['msg'];
  $status            = $_POST['status'];
  $stageno           = $_POST['stage'];
  $reconcile_status  = $_POST['reconcile_status'];
  $reconcile_stage   = $_POST['reconcile_stage'];
  $created_on        = date("Y-m-d H:i:s");
  $approval_date     = date("Y-m-d H:i:s");
  $emp_name          = $_SESSION['ERP_SESS_ID'];
  $sessionid         = $_SESSION['ERP_SESS_ID'];
  
  $sql="INSERT INTO `hr_wfh_reconcile_msg`(`unique_id`, `wfh_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`, `status`)VALUES ('$uniqueid','$id','$sessionid', '6', ' $stageno', '$message', '$stage_remarks','$created_on', '')";

  $result = mysqli_query($con,$sql);
  if($result) {
      
    $fnlstat = mysqli_query($con, "UPDATE `hr_wfh_emp_details` SET `reconcile_status`='6' WHERE `id`='$id'");

    $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `arrear_id` = '".$id."' AND `reconcile_status` = '6'");

    $final_req = mysqli_fetch_object($supplierdetails);

    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");

    $empdtls = mysqli_fetch_object($empdetails);

    $empname = $empdtls->fullname;//Action Done by this person

    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `id`='".$id."'");

    $requestby = mysqli_fetch_object($requestbydtls);

    $requestbyid = $requestby->created_by;//created by this person

    /*notification */

         $notificationmsg = "Reconcile is canceled  by :  " .$created_by ; //notification msg

        sendWfnotification($con,$notificationmsg,$last_id,"wfh",'','',$requestbyid,"hr/WFH/hr_wfh_list.php",'');  
    }    
    }
    if(isset($_POST['reconcilehold'])) {
  $sl                =1;
  $uniqueid          =  $sl++.'/'.WFH.'/'.date("YmdHis");
  $id                = $_POST['wfh_id'];
  $message           = $_POST['msg'];
  $status            = $_POST['status'];
  $stageno           = $_POST['stage'];
  $reconcile_status  = $_POST['reconcile_status'];
  $reconcile_stage   = $_POST['reconcile_stage'];
  $created_on        = date("Y-m-d H:i:s");
  $approval_date     = date("Y-m-d H:i:s");
  $emp_name          = $_SESSION['ERP_SESS_ID'];
  $sessionid         = $_SESSION['ERP_SESS_ID'];
  
  $sql="INSERT INTO `hr_wfh_reconcile_msg`(`unique_id`, `wfh_id`, `msg_by`, `app_status`, `stage_no`, `msg`, `stage_remark`, `created_on`, `status`)VALUES ('$uniqueid','$id','$sessionid', '4', ' $stageno', '$message', '$stage_remarks','$created_on', '0')";

  $result = mysqli_query($con,$sql);
  if($result) {
      
    $fnlstat = mysqli_query($con, "UPDATE `hr_wfh_emp_details` SET `reconcile_status`='4' WHERE `id`='$id'");

    $supplierdetails = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `arrear_id` = '".$id."' AND `reconcile_status` = '4'");

    $final_req = mysqli_fetch_object($supplierdetails);

    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");

    $empdtls = mysqli_fetch_object($empdetails);

    $empname = $empdtls->fullname;//Action Done by this person

    $requestbydtls = mysqli_query($con, "SELECT * FROM `hr_wfh_emp_details` WHERE `id`='".$id."'");

    $requestby = mysqli_fetch_object($requestbydtls);

    $requestbyid = $requestby->created_by;//created by this person

    /*notification */

        $notificationmsg = "Reconcile is hold  by :  " .$created_by ; //notification msg
        sendWfnotification($con,$notificationmsg,$last_id,"wfh",'','',$requestbyid,"hr/WFH/hr_wfh_list.php",'');  
    }
}
?>   