<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../approvalmatrixfunction.php');
         
     ////////////////////// Approval work for aset FIELD details //////////////////////////////

if(isset($_POST['action'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/asset_field_appr.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['feild_id'];
  $fieldid        = $_POST['fieldid']; 
  $add_item       = $_POST['fieldname'];
  $created_on     = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $val            = $_POST['val']; 
  $stageno        = $_POST['stageno'];
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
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

    // if ($stbbage_count == 0) {
    //      $payreq_status = 1;
    // }else{
    //     $payreq_status = 2;
    // }

    if ($stage_count == '0') {
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $payreq_status = 1;
       $updstat = mysqli_query($con, "UPDATE `aset_feild_entry` SET `aprvl_stage` = '11',`status`='1',`fltr_status` = '1',`reason`='$message' WHERE sub_type_id = '$id' AND `id`='$val'");

        $sql = mysqli_query($con, "INSERT INTO `aset_feild_msg_dtls`(`feild_id`,`feild_subtype_id`,`approved_by`, `status`, `app_status`,`stage_no`, `message`, `stage_remark`,`created_on`,`ip_addrs`)VALUES ('$val','$id','$emp_name', '1', '1','0', '$message', '$stage_remarks','$created_on','$ip_addrs')");
    } else {
       $payreq_status = 2;
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $updstat = mysqli_query($con, "UPDATE `aset_feild_entry` SET  `aprvl_stage` = '".$newstage."', `status`='2',`fltr_status` = '2',`reason`='$message' WHERE sub_type_id = '$id' AND `id`='$val'");
       
         $sql = mysqli_query($con, "INSERT INTO `aset_feild_msg_dtls`(`feild_id`,`feild_subtype_id`,`approved_by`, `status`, `app_status`,`stage_no`, `message`, `stage_remark`,`created_on`,`ip_addrs`)VALUES ('$val','$id','$emp_name', '1', '2','$newstage', '$message', '$stage_remarks','$created_on','$ip_addrs')");
    }
    
    if($updstat){
        $vendordetails = mysqli_query($con, "SELECT * FROM `aset_feild_entry` WHERE sub_type_id = '$id' AND `id`='$val'");

        $final_req = mysqli_fetch_object($vendordetails);

        if($final_req->status == 1){
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $sessid = $_SESSION['ERP_SESS_ID'];
          $employeeid = $final_req->created_by;
             $last_id = $final_req->id;
        
            $sub_type_qry = mysqli_query($con,"SELECT x.*,y.subtypenm FROM aset_feild_entry x, fin_grouping_subtype y WHERE x.sub_type_id = y.id AND y.id='$id'");
     
            $sub_type_name = mysqli_fetch_object($sub_type_qry);

            $msg1 = "In Field details of asset module Field name ".$add_item." under sub type ".$sub_type_name->subtypenm." approved by ".$_SESSION['ERP_SESS_FULLNAME']."";

            //sendWfnotification($con, $msg1, $last_id, "Asset Field", '', '',  $employeeid, "asset/asset_panel/add_asset_field.php",'');
            saveNotice($con, $last_id, "Asset Field", '', "asset/asset_panel/add_asset_field.php?id=" . $last_id . "&menuid=" . $menuid . "", '', $msg1, $employeeid, $sessid, $created_on);

            
        }elseif($final_req->status == 2){
            $url = 'asset/asset_panel/asset_field_appr.php';

            $menuid = getMenuById($con,$url);
            $status = $final_req->status;
            $sessid = $_SESSION['ERP_SESS_ID'];
            $sessionid      =  $final_req->created_by;
            $deptid = getdeptid($con,$sessionid);
            //$employeeid = getapprover($con,$menuid,$newstage,$status);
            //$employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'');
            $employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'',$sessionid);
            $last_id = $final_req->id;
            $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
            $efqcr = mysqli_query($con, $eqcr);
            $egqcr = mysqli_fetch_object($efqcr);
            $created_by = $egqcr->fullname;
            
            $sub_type_qry = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND y.`id`='$id'");
     
             $sub_type_name = mysqli_fetch_object($sub_type_qry);

            $msg1 = "In Field details of asset module Field name ".$add_item." added under sub type ".$sub_type_name->subtypenm." Approved by ".$_SESSION['ERP_SESS_FULLNAME']."  waiting for approval in your side.";
           
           saveNotice($con, $last_id, "Asset Field", '', "asset/asset_panel/asset_field_creation_view.php?id=" . $id . "&xid=" . $fieldid . "&sub_type_id=".$id."", '', $msg1, $employeeid, $sessid, $created_on);

        }
            echo 1;
    }
}





if(isset($_POST['actioncancel'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/asset_field_appr.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['feild_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $val            = $_POST['val']; 
  $subtype        = $_POST['itemtype'];
  $add_item       = $_POST['fieldname'];
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$id' AND id='$val'");
  $stage_no_res = mysqli_fetch_object($check_stage_no);
  $stageNo = $stage_no_res->aprvl_stage;
  $creator = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_feild_entry` SET `status`='6',`fltr_status` = '6',`reason`='$message' WHERE sub_type_id = '$id' AND `id`='$val'");
  
  $sql = mysqli_query($con, "INSERT INTO `aset_feild_msg_dtls`(`feild_id`,`feild_subtype_id`,`approved_by`, `status`, `app_status`,`stage_no`, `message`, `stage_remark`,`created_on`,`ip_addrs`)VALUES ('$val','$id','$emp_name', '6', '6','$stageNo', '$message', 'Reject','$approval_date','$ip_addrs')");
  if($sql) {
   
    $supplierdetails = mysqli_query($con, "SELECT * FROM aset_feild_msg_dtls WHERE feild_subtype_id = '".$id."' AND status = '6' ORDER BY id DESC LIMIT 1");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$id' AND id='$val'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    
    $sub_type_qry = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND y.`id`='$id'");
     
    $sub_type_name = mysqli_fetch_object($sub_type_qry);


    $msg1 = "In Field details of asset module Field name ".$add_item." under sub type ".$sub_type_name->subtypenm." cancelled by ".$_SESSION['ERP_SESS_FULLNAME']."";

    saveNotice($con, $last_id, "Asset Field", '', "asset/asset_panel/add_asset_field.php", '', $msg1, $requestbyid, $sessionid, $approval_date);

     echo 1;
    } 
}
 if(isset($_POST['actionhold'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/asset_field_appr.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['feild_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $add_item          = $_POST['fieldname'];
  $val            = $_POST['val']; 
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$id'");
  $stage_no_res = mysqli_fetch_object($check_stage_no);
  $stageNo = $stage_no_res->aprvl_stage;
  $creator = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_feild_entry` SET `status`='4',`fltr_status` = '4',`reason`='$message' WHERE sub_type_id = '$id' AND `id`='$val'");
  
  $sql = mysqli_query($con, "INSERT INTO `aset_feild_msg_dtls`(`feild_id`,`feild_subtype_id`,`approved_by`, `status`, `app_status`,`stage_no`, `message`, `stage_remark`,`created_on`,`ip_addrs`)VALUES ('$val','$id','$emp_name', '4', '4','$stageNo', '$message', 'HOLD','$approval_date','$ip_addrs')");

  
  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM aset_feild_msg_dtls WHERE feild_subtype_id = '".$id."' AND status = '4' ORDER BY id DESC LIMIT 1");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$id' AND id='$val'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
     //notification msg
    $sub_type_qry = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND y.`id`='$id'");
     
             $sub_type_name = mysqli_fetch_object($sub_type_qry);


    $msg1 = "In Field details of asset module Field name ".$add_item." under sub type ".$sub_type_name->subtypenm." hold by ".$_SESSION['ERP_SESS_FULLNAME']."";
    saveNotice($con, $last_id, "Asset Field", '', "asset/asset_panel/add_asset_field.php", '', $msg1, $requestbyid, $sessionid, $approval_date);

     echo 1;
    } 
}
if(isset($_POST['actionrchk'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/asset_field_appr.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['feild_id']; 
  $add_item          = $_POST['fieldname'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $val            = $_POST['val']; 
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$id'");
  $stage_no_res = mysqli_fetch_object($check_stage_no);
  $stageNo = $stage_no_res->aprvl_stage;
  $creator = $stage_no_res->created_by;
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_feild_entry` SET `status`='3',`fltr_status` = '3',`reason`='$message' WHERE sub_type_id = '$id' AND `id`='$val'");
  
  $sql = mysqli_query($con, "INSERT INTO `aset_feild_msg_dtls`(`feild_id`,`feild_subtype_id`,`approved_by`, `status`, `app_status`,`stage_no`, `message`, `stage_remark`,`created_on`,`ip_addrs`)VALUES ('$val','$id','$emp_name', '3', '3','$stageNo', '$message', 'RECHECK','$approval_date','$ip_addrs')");

  
  if($sql) {
   
    $supplierdetails = mysqli_query($con, "SELECT * FROM aset_feild_msg_dtls WHERE feild_subtype_id = '".$id."' AND status = '3' ORDER BY id DESC LIMIT 1");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$id' AND id='$val'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    
    $sub_type_qry = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND y.`id`='$id'");
     
             $sub_type_name = mysqli_fetch_object($sub_type_qry);


    $msg1 = "In Field details of asset module Field name ".$add_item." under sub type ".$sub_type_name->subtypenm." rechecked by ".$_SESSION['ERP_SESS_FULLNAME']."";
    saveNotice($con, $last_id, "Asset Field", '', "asset/asset_panel/asset_field_appr.php?field_type=recheck", '', $msg1, $requestbyid, $sessionid, $approval_date);

     echo 1;
    } 
}             

?>
