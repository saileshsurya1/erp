<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../../approvalmatrixfunction.php');


if(isset($_POST['action'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/insurance/insurance_list.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $id             = $_POST['ins_id'];
  $stocken_id     = $_POST['stocken_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $date           = date('Y-m-d ');
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $ins_valid      = $_POST['ins_valid'];
  $ins_attach     = $_POST['ins_attach'];
  $ins_date       = $_POST['ins_date'];
  $ins_com        = $_POST['ins_com'];
  $ins_no         = $_POST['ins_no'];
  $ip_addrs  = $_SERVER['REMOTE_ADDR'];
  // $asset_no       = $_POST['aset_id'];
  // $total_cost     = $_POST['estimated_cost'];
  // $hid_no         = $_POST['hid_no'];
  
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
     $updstat = mysqli_query($con, "UPDATE `aset_update_ins` SET `stage` = '11',`appr_status`='1',`fltr_status`='1' WHERE `name_id`='$stocken_id' AND `id` = '$id'");

     $updstat = mysqli_query($con, "UPDATE aset_stock_entry_vechile SET`ins_valid` = '$ins_valid',`ins_file` = '$ins_attach',`ins_comp` = '$ins_com',`ins_no` = '$ins_no' WHERE `name_id`='$stocken_id'");

     $sql = mysqli_query($con, "INSERT INTO `aset_update_ins_msg`(`ins_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id', '$emp_name','0','1','0','$message','$stage_remarks','$approval_date','$ip_addrs')");


  }else{
    $payreq_status = 2;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $updstat = mysqli_query($con, "UPDATE `aset_update_ins` SET  `stage` = '".$newstage."', `appr_status`='2',`fltr_status`='2' WHERE `name_id`='$stocken_id' AND `id` = '$id'");

    $sql = mysqli_query($con, "INSERT INTO `aset_update_ins_msg`(`ins_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id', '$emp_name','0','2','$newstage','$message','$stage_remarks','$approval_date','$ip_addrs')");
  }
  if($updstat){
    $vendordetails = mysqli_query($con, "SELECT * FROM `aset_update_ins` WHERE `name_id`='$stocken_id' AND `id` = '$id'");
    $final_req = mysqli_fetch_object($vendordetails);
      if($final_req->appr_status == 1){
          $sessionid = $_SESSION['ERP_SESS_ID'];
          
          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $final_req->updated_by . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $sessid = $_SESSION['ERP_SESS_ID'];
          $employeeid = $final_req->updated_by;
          $last_id = $final_req->id;
        
         $qry = mysqli_query($con,"SELECT auto_serial,description FROM aset_stock_entry WHERE id = $stocken_id");
        $qryy = mysqli_fetch_object($qry);

        $notificationmsg = "Insurance of ".$qryy->description." with Asset No ".$qryy->auto_serial." is Approved by ".$_SESSION['ERP_SESS_FULLNAME']. "";

         // sendWfnotification($con,$notificationmsg,$last_id,"Maintenance",'','',$requestbyid,"asset/asset_panel/maintenance_list.php",$sessionid);

        saveNotice($con, $last_id,"Insurance Update", '', "asset/asset_panel/insurance/insurance_list.php", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
    
      }elseif($final_req->appr_status == 2){
        $url = 'asset/asset_panel/insurance/insurance_list.php';
        $menuid = getMenuById($con,$url);
        $status = $final_req->appr_status;
        $sessid = $_SESSION['ERP_SESS_ID'];
        $sessionid      =  $final_req->updated_by;
        $deptid = getdeptid($con,$sessionid);
        //$employeeid = getapprover($con,$menuid,$newstage,$status);
        //$employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'');
        $employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'',$sessionid);
        $last_id = $final_req->id;
        $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;

        $qry = mysqli_query($con,"SELECT auto_serial,description FROM aset_stock_entry WHERE id = $stocken_id");
        $qryy = mysqli_fetch_object($qry);

        $notificationmsg = "Insurance of ".$qryy->description." with Asset No ".$qryy->auto_serial." is Approved by ".$_SESSION['ERP_SESS_FULLNAME']. " and pending for approval in your side";

         // sendWfnotification($con,$notificationmsg,$last_id,"Maintenance",'','',$requestbyid,"asset/asset_panel/maintenance_list.php",$sessionid);

        saveNotice($con, $last_id,"Insurance Update", '', "asset/asset_panel/insurance/insurance_view.php?id=" . $stocken_id . "&a_id=" . $id . "", '', $notificationmsg, $employeeid, $sessionid, $approval_date);

    }
  echo 1;
  }
}

if(isset($_POST['actioncancel'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/insurance/insurance_list.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $id             = $_POST['ins_id'];
  $stocken_id     = $_POST['stocken_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $date           = date('Y-m-d ');
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $ins_valid      = $_POST['ins_valid'];
  $ins_attach     = $_POST['ins_attach'];
  $ins_date       = $_POST['ins_date'];
  $ins_com        = $_POST['ins_com'];
  $ins_no         = $_POST['ins_no'];
  $ip_addrs  = $_SERVER['REMOTE_ADDR'];

  $check_stage_no = mysqli_query($con, "SELECT * FROM `aset_update_ins` WHERE `name_id`='$stocken_id' AND `id` = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
 //echo $fId= $stage_no_res->id; exit;  
  $creator         = $stage_no_res->updated_by;
  //$last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `aset_update_ins` SET `appr_status`='6',`fltr_status`='6' WHERE `name_id`='$stocken_id' AND `id` = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_update_ins_msg`(`ins_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id', '$emp_name','0','6','$stageNo','$message','$stage_remarks','$approval_date','$ip_addrs')");


  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_update_ins_msg` WHERE `ins_id` = '".$id."' AND `app_status` = '6'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->approved_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_update_ins`WHERE `name_id`='$stocken_id' AND `id` = '$id'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->updated_by;//created by this person
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $requestbyid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $qry = mysqli_query($con,"SELECT auto_serial,description FROM aset_stock_entry WHERE id = $stocken_id");
    $qryy = mysqli_fetch_object($qry);

    $notificationmsg = "Insurance of ".$qryy->description." with Asset No ".$qryy->auto_serial." is cancelled by ".$_SESSION['ERP_SESS_FULLNAME']."";

     // sendWfnotification($con,$notificationmsg,$last_id,"Maintenance",'','',$requestbyid,"asset/asset_panel/maintenance_list.php",$sessionid);

    saveNotice($con, $last_id,"Insurance Update", '', "asset/asset_panel/insurance/insurance_list.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
     
    } 
}

if(isset($_POST['actionhold'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/insurance/insurance_list.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $id             = $_POST['ins_id'];
  $stocken_id     = $_POST['stocken_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $date           = date('Y-m-d ');
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $ins_valid      = $_POST['ins_valid'];
  $ins_attach     = $_POST['ins_attach'];
  $ins_date       = $_POST['ins_date'];
  $ins_com        = $_POST['ins_com'];
  $ins_no         = $_POST['ins_no'];
  $ip_addrs  = $_SERVER['REMOTE_ADDR'];

  $check_stage_no = mysqli_query($con, "SELECT * FROM `aset_update_ins` WHERE `name_id`='$stocken_id' AND `id` = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
 //echo $fId= $stage_no_res->id; exit;  
  $creator         = $stage_no_res->updated_by;
  //$last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `aset_update_ins` SET `appr_status`='4',`fltr_status`='4' WHERE `name_id`='$stocken_id' AND `id` = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_update_ins_msg`(`ins_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id', '$emp_name','0','4','$stageNo','$message','$stage_remarks','$approval_date','$ip_addrs')");


  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_update_ins_msg` WHERE `ins_id` = '".$id."' AND `app_status` = '4'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->approved_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_update_ins` WHERE `name_id`='$stocken_id' AND `id` = '$id'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->updated_by;//created by this person
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $requestbyid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $qry = mysqli_query($con,"SELECT auto_serial,description FROM aset_stock_entry WHERE id = $stocken_id");
    $qryy = mysqli_fetch_object($qry);

    $notificationmsg = "Insurance of ".$qryy->description." with Asset No ".$qryy->auto_serial." is hold by ".$_SESSION['ERP_SESS_FULLNAME']."";

     // sendWfnotification($con,$notificationmsg,$last_id,"Maintenance",'','',$requestbyid,"asset/asset_panel/maintenance_list.php",$sessionid);

    saveNotice($con, $last_id,"Insurance Update", '', "asset/asset_panel/insurance/insurance_list.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);

    } 
}

if(isset($_POST['actionrecheck'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/insurance/insurance_list.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $id             = $_POST['ins_id'];
  $stocken_id     = $_POST['stocken_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $date           = date('Y-m-d ');
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $ins_valid      = $_POST['ins_valid'];
  $ins_attach     = $_POST['ins_attach'];
  $ins_date       = $_POST['ins_date'];
  $ins_com        = $_POST['ins_com'];
  $ins_no         = $_POST['ins_no'];
  $ip_addrs  = $_SERVER['REMOTE_ADDR'];

  $check_stage_no = mysqli_query($con, "SELECT * FROM `aset_update_ins` WHERE `name_id`='$stocken_id' AND `id` = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
 //echo $fId= $stage_no_res->id; exit;  
  $creator         = $stage_no_res->updated_by;
  //$last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);


  $update_stage_no = mysqli_query($con, "UPDATE `aset_update_ins` SET `appr_status`='3',`fltr_status`='3' WHERE `name_id`='$stocken_id' AND `id` = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `aset_update_ins_msg`(`ins_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id', '$emp_name','0','3','$stageNo','$message','$stage_remarks','$approval_date','$ip_addrs')");


  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `aset_update_ins_msg` WHERE `ins_id` = '".$id."' AND `app_status` = '3'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->approved_by."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_update_ins` WHERE `name_id`='$stocken_id' AND `id` = '$id'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->updated_by;//created by this person
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $requestbyid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

    $qry = mysqli_query($con,"SELECT auto_serial,description FROM aset_stock_entry WHERE id = $stocken_id");
    $qryy = mysqli_fetch_object($qry);

    $notificationmsg = "Insurance of ".$qryy->description." with Asset No ".$qryy->auto_serial." is rechecked by ".$_SESSION['ERP_SESS_FULLNAME']."";

     // sendWfnotification($con,$notificationmsg,$last_id,"Maintenance",'','',$requestbyid,"asset/asset_panel/maintenance_list.php",$sessionid);

    saveNotice($con, $last_id,"Insurance Update", '', "asset/asset_panel/insurance/insurance_appr.php?insurance_type=recheck", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
    } 
}
?>