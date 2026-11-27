<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../approvalmatrixfunction.php');

if(isset($_POST['itemsbmt'])) {
 //echo "<pre>";print_r($_POST);exit;
  $inventory_name      = mysqli_real_escape_string($con,$_POST['inventory_name']);
  $godown_incharge     = $_POST['godown_incharge'];
  $godown_mngr         = $_POST['godown_mngr'];
  $godown_keeper       = $_POST['godown_keeper'];
  $godown_type         = $_POST['godown_type'];
  $godown_category     = $_POST['godown_category'];
  $ip_addrs            = $_SERVER['REMOTE_ADDR'];
  $remark              = $_POST['itemmsg'];
  $created_on          = date("Y-m-d H:i:s");
  $created_by          = $_SESSION['ERP_SESS_ID'];
  $get_emp_ser_regt_data = mysqli_fetch_assoc(mysqli_query($con,"SELECT org_nm AS org_id, prj_id AS project_id, subprj_id AS subproject_id FROM hr_employee_service_register WHERE emp_name = '$created_by'"));
  $orgn_id = (int) $get_emp_ser_regt_data['org_id'];
  $prj_id = (int) $get_emp_ser_regt_data['project_id'];
  $subprj_id = (int) $get_emp_ser_regt_data['subproject_id'];
  $hold_days = 0;
  $hold_end_date = "0000-00-00";
 
  $inrtqry="INSERT INTO `prj_inventory` (`inventory_name`, `godown_incharge`, `godown_mngr`, `godown_keeper`, `godown_type`, `godown_category`, `prj_name`, `sub_prj_name`, `orgn_name`, `created_on`, `old_status`,`status`,`stage`,`created_by`) VALUES ('$inventory_name', '$godown_incharge', '$godown_mngr', '$godown_keeper', '$godown_type', '$godown_category', '$prj_id', '$subprj_id', '$orgn_id', '$created_on', '1','0','0','$created_by')";

  $sqlqry = mysqli_query($con, $inrtqry);
  
  if($sqlqry){
  $last_id = mysqli_insert_id($con);
  $query2 = "INSERT INTO `prj_inventory_histry`(`inventory_id`, `approved_by`, `status`, `app_status`, `stage_no`,`godown_incharge`, `godown_mngr`, `godown_keeper`, `message`, `stage_remark`, `hold_days`, `hold_end_date`, `created_on`, `ip_addrs`, `group_id`) VALUES ('$last_id', '$created_by', '1', '0', '0','$godown_incharge', '$godown_mngr', '$godown_keeper','$remark', 'Request Raised', '$hold_days', '$hold_end_date', '$created_on','$ip_addrs', 1)";

  $result2 = mysqli_query($con, $query2);
   }
  
  if ($sqlqry && $result2) {
    $created_on = date('Y-m-d H:i:s');
    $page_url = "master/manage_godown/pendinggodown.php";
    $menuid = getMenuById($con,$page_url);
    $sessionid      = $_SESSION['ERP_SESS_ID'];
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    //$employeeid = $final_req->created_by;

     $stage_no = 0;
     $status = 0;
     $sessionid      = $_SESSION['ERP_SESS_ID'];
     $deptid = getdeptid($con,$sessionid);
     $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
     // $sqlqry = mysqli_multi_query($con, $inrtqry);  
     //$last_id = mysqli_insert_id($con);
     $qry = mysqli_query($con,"SELECT subtypenm FROM fin_grouping_subtype WHERE id = $subtype");
     $qry1 = mysqli_fetch_object($qry);
     $sub = $qry1->subtypenm;
     
     $notificationmsg = "Godown $inventory_name created by ".$created_by." is waiting for approval in your side.";
     
     saveNotice($con, $last_id,"Godown", '', "master/manage_godown/godown_view.php?id=" . $last_id . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $sessionid, $created_on);
      echo "<script>alert('Godown Added Successfully.');window.location.replace('mygodown.php');</script>";
    }
}
if(isset($_POST['action'])) {
  //echo "<pre>"; print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master/manage_godown/pendinggodown.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $id             = $_POST['inventory_id'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $stageno        = $_POST['stageno'];
  $godown_incharge     = $_POST['godown_incharge'];
  $godown_mngr         = $_POST['godown_mngr'];
  $godown_keeper       = $_POST['godown_keeper'];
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

      $check_inventory = mysqli_query($con, "SELECT * FROM prj_inventory WHERE id = $id");
      $res = mysqli_fetch_object($check_inventory);

      $check_history = mysqli_query($con, "SELECT * FROM prj_inventory_histry WHERE inventory_id = '$id' AND godown_mngr = '".$res->godown_mngr."' AND godown_incharge = '".$res->godown_incharge."' AND godown_keeper = '".$res->godown_keeper."'");
      $res_check_history = mysqli_fetch_object($check_history);


       if($id == $res_check_history->inventory_id && $godown_incharge == $res_check_history->godown_incharge && $godown_mngr == $res_check_history->godown_mngr && $godown_keeper == $res_check_history->godown_keeper) {
        $status = $res_check_history->status;
      } else {
        $status = $res_check_history->status + 1;
      }
      

     $updstat = mysqli_query($con, "UPDATE `prj_inventory` SET `status` = '1',`stage` = '11' WHERE `id`='$id'");

    $sql = mysqli_query($con, "INSERT INTO `prj_inventory_histry`(`inventory_id`, `approved_by`, `status`, `app_status`,`stage_no`,`godown_incharge`, `godown_mngr`, `godown_keeper`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','$status','1','0','$godown_incharge', '$godown_mngr', '$godown_keeper','$message','$stage_remarks','$approval_date','$ip_addrs')");

  }else{
    $payreq_status = 2;
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $check_inventory = mysqli_query($con, "SELECT * FROM prj_inventory WHERE id = $id");
      $res = mysqli_fetch_object($check_inventory);

      $check_history = mysqli_query($con, "SELECT * FROM prj_inventory_histry WHERE inventory_id = '$id' AND godown_mngr = '".$res->godown_mngr."' AND godown_incharge = '".$res->godown_incharge."' AND godown_keeper = '".$res->godown_keeper."'");
      $res_check_history = mysqli_fetch_object($check_history);


       if($id == $res_check_history->inventory_id && $godown_incharge == $res_check_history->godown_incharge && $godown_mngr == $res_check_history->godown_mngr && $godown_keeper == $res_check_history->godown_keeper) {
        $status = $res_check_history->status;
      } else {
        $status = $res_check_history->status + 1;
      }

    $updstat = mysqli_query($con, "UPDATE `prj_inventory` SET  `stage` = '".$newstage."', `status`='2' WHERE `id`='$id'");

    $sql = mysqli_query($con, "INSERT INTO `prj_inventory_histry`(`inventory_id`, `approved_by`, `status`, `app_status`,`stage_no`,`godown_incharge`, `godown_mngr`, `godown_keeper`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','$status','2','$newstage','$godown_incharge', '$godown_mngr', '$godown_keeper','$message','$stage_remarks','$approval_date','$ip_addrs')");
  }
  if($updstat){
    $vendordetails = mysqli_query($con, "SELECT * FROM `prj_inventory` WHERE `id` = '".$id."'");
    $final_req = mysqli_fetch_object($vendordetails);

      if($final_req->status == 1){
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $approval_date = date("Y-m-d H:i:s");
          $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
          $efqcr = mysqli_query($con, $eqcr);
          $egqcr = mysqli_fetch_object($efqcr);
          $created_by = $egqcr->fullname;
          $employeeid = $final_req->created_by;
          $last_id = $final_req->id;
          $notificationmsg = "Godown $final_req->inventory_name is Approved by " .$_SESSION['ERP_SESS_FULLNAME'];

         saveNotice($con, $last_id,"Godown", '', "master/manage_godown/allgodown.php?id=" . $last_id . "&menuid=" . $menuid . "", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
      }else if($final_req->status == 2){
        $url = 'master/manage_godown/pendinggodown.php';
        $menuid = getMenuById($con,$url);
        $status = $final_req->status;
        $sessid = $_SESSION['ERP_SESS_ID'];
        $sessionid      =  $final_req->created_by;
        $deptid = getdeptid($con,$sessionid);
        $employeeid = getapprover($con,$menuid,$newstage,$status,'','',$deptid,'',$sessionid);
        $last_id = $final_req->id;
        $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
        $efqcr = mysqli_query($con, $eqcr);
        $egqcr = mysqli_fetch_object($efqcr);
        $created_by = $egqcr->fullname;

        $notificationmsg = "Godown $final_req->inventory_name is Approved by " .$_SESSION['ERP_SESS_FULLNAME']." waiting for approval in your side.";

        saveNotice($con, $last_id,"Godown", '', "master/manage_godown/godown_view.php?id=" . $last_id . "&menuid=" . $menuid . "", '', $notificationmsg, $employeeid, $sessionid, $approval_date);
        $i++;

    }
  echo 1;
  }
}
if(isset($_POST['actionrecheck'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master/manage_godown/pendinggodown.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $id             = $_POST['inventory_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM prj_inventory WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $godown_incharge     = $_POST['godown_incharge'];
  $godown_mngr         = $_POST['godown_mngr'];
  $godown_keeper       = $_POST['godown_keeper'];
  $creator         = $stage_no_res->created_by;
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $check_inventory = mysqli_query($con, "SELECT * FROM prj_inventory WHERE id = $id");
  $res = mysqli_fetch_object($check_inventory);

  $check_history = mysqli_query($con, "SELECT * FROM prj_inventory_histry WHERE inventory_id = '$id' AND godown_mngr = '".$res->godown_mngr."' AND godown_incharge = '".$res->godown_incharge."' AND godown_keeper = '".$res->godown_keeper."'");
  $res_check_history = mysqli_fetch_object($check_history);


   if($id == $res_check_history->inventory_id && $godown_incharge == $res_check_history->godown_incharge && $godown_mngr == $res_check_history->godown_mngr && $godown_keeper == $res_check_history->godown_keeper) {
    $status = $res_check_history->status;
  } else {
    $status = $res_check_history->status + 1;
  }

  $update_stage_no = mysqli_query($con, "UPDATE `prj_inventory` SET  `status`='3' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `prj_inventory_histry`(`inventory_id`, `approved_by`, `status`, `app_status`,`stage_no`,`godown_incharge`, `godown_mngr`, `godown_keeper`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','$status','3','$stageNo','$godown_incharge', '$godown_mngr', '$godown_keeper','$message','','$approval_date','$ip_addrs')");


  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `prj_inventory_histry` WHERE `inventory_id` = '".$id."' AND `app_status` = '3'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `prj_inventory` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    
    $notificationmsg = "Godown $requestby->inventory_name is Rechecked by ".$_SESSION['ERP_SESS_FULLNAME'];

    saveNotice($con, $last_id,"Godown", '', "master/manage_godown/mygodown.php?godown_type=recheck", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);


     echo 1;
    } 
}
if(isset($_POST['actioncancel'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master/manage_godown/pendinggodown.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $id             = $_POST['inventory_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM prj_inventory WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $godown_incharge     = $_POST['godown_incharge'];
  $godown_mngr         = $_POST['godown_mngr'];
  $godown_keeper       = $_POST['godown_keeper'];
  $creator         = $stage_no_res->created_by;
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $check_inventory = mysqli_query($con, "SELECT * FROM prj_inventory WHERE id = $id");
  $res = mysqli_fetch_object($check_inventory);

  $check_history = mysqli_query($con, "SELECT * FROM prj_inventory_histry WHERE inventory_id = '$id' AND godown_mngr = '".$res->godown_mngr."' AND godown_incharge = '".$res->godown_incharge."' AND godown_keeper = '".$res->godown_keeper."'");
  $res_check_history = mysqli_fetch_object($check_history);


   if($id == $res_check_history->inventory_id && $godown_incharge == $res_check_history->godown_incharge && $godown_mngr == $res_check_history->godown_mngr && $godown_keeper == $res_check_history->godown_keeper) {
    $status = $res_check_history->status;
  } else {
    $status = $res_check_history->status + 1;
  }

  $update_stage_no = mysqli_query($con, "UPDATE `prj_inventory` SET  `status`='6' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `prj_inventory_histry`(`inventory_id`, `approved_by`, `status`, `app_status`,`stage_no`,`godown_incharge`, `godown_mngr`, `godown_keeper`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','$status','6','$stageNo','$godown_incharge', '$godown_mngr', '$godown_keeper','$message','','$approval_date','$ip_addrs')");

  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `prj_inventory_histry` WHERE `inventory_id` = '".$id."' AND `app_status` = '6'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `prj_inventory` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    
    $notificationmsg = "Godown $requestby->inventory_name is cancelled by ".$_SESSION['ERP_SESS_FULLNAME'];

    saveNotice($con, $last_id,"Godown", '', "master/manage_godown/allgodown.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);


     echo 1;
    } 
}
if(isset($_POST['actionhold'])) {
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'master/manage_godown/pendinggodown.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = mysqli_real_escape_string($con,$_POST['msg']);
  $id             = $_POST['inventory_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM prj_inventory WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
  $godown_incharge     = $_POST['godown_incharge'];
  $godown_mngr         = $_POST['godown_mngr'];
  $godown_keeper       = $_POST['godown_keeper'];
  $creator         = $stage_no_res->created_by;
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $check_inventory = mysqli_query($con, "SELECT * FROM prj_inventory WHERE id = $id");
  $res = mysqli_fetch_object($check_inventory);

  $check_history = mysqli_query($con, "SELECT * FROM prj_inventory_histry WHERE inventory_id = '$id' AND godown_mngr = '".$res->godown_mngr."' AND godown_incharge = '".$res->godown_incharge."' AND godown_keeper = '".$res->godown_keeper."'");
  $res_check_history = mysqli_fetch_object($check_history);


   if($id == $res_check_history->inventory_id && $godown_incharge == $res_check_history->godown_incharge && $godown_mngr == $res_check_history->godown_mngr && $godown_keeper == $res_check_history->godown_keeper) {
    $status = $res_check_history->status;
  } else {
    $status = $res_check_history->status + 1;
  }

  $update_stage_no = mysqli_query($con, "UPDATE `prj_inventory` SET  `status`='4' WHERE id = '$id'");

  $sql = mysqli_query($con, "INSERT INTO `prj_inventory_histry`(`inventory_id`, `approved_by`, `status`, `app_status`,`stage_no`,`godown_incharge`, `godown_mngr`, `godown_keeper`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$emp_name','$status','4','$stageNo','$godown_incharge', '$godown_mngr', '$godown_keeper','$message','','$approval_date','$ip_addrs')");


  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `prj_inventory_histry` WHERE `inventory_id` = '".$id."' AND `app_status` = '4'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id;
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `prj_inventory` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    
    $notificationmsg = "Godown $requestby->inventory_name is hold by ".$_SESSION['ERP_SESS_FULLNAME'];

    saveNotice($con, $last_id,"Godown", '', "master/manage_godown/allgodown.php", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);


     echo 1;
    } 
}

?>
