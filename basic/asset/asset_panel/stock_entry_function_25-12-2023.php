<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");
include_once('../../approvalmatrixfunction.php');
         
          ////////////////////// Approval work for aset item details //////////////////////////////
if(isset($_POST['action'])) {
    //echo"<pre>";print_r($_POST['asetname']); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/stock_list_appr.php';
  $menuid         = $_POST['menu_id'];// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['stock_id'];
  $description    = $_POST['asetname']; 
  $name           = $_POST['name'];
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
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
       $updstat = mysqli_query($con, "UPDATE `aset_stock_entry` SET `stage` = '11',`status`='1' WHERE `id`='$id'");
       
       $sql = mysqli_query($con, "INSERT INTO `asset_stock_entry_msg_dtls`(`stock_entry_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`)VALUES ('$id','$emp_name','1','1','$newstage','$message', '$stage_remarks','$approval_date')");

    } else {
       $payreq_status = 2;
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $updstat = mysqli_query($con, "UPDATE `aset_stock_entry` SET  `stage` = '".$newstage."', `status`='2' WHERE `id`='$id'");
       
        $sql = mysqli_query($con, "INSERT INTO `asset_stock_entry_msg_dtls`(`stock_entry_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`)VALUES ('$id','$emp_name','1','2','$newstage','$message', '$stage_remarks','$approval_date')");
    }
    
    if($updstat){
        $vendordetails = mysqli_query($con, "SELECT * FROM `aset_stock_entry` WHERE id = '$id'");

        $final_req = mysqli_fetch_object($vendordetails);

        if($final_req->status == 1){

            $sessionid = $_SESSION['ERP_SESS_ID'];
            
            $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
            $efqcr = mysqli_query($con, $eqcr);
            $egqcr = mysqli_fetch_object($efqcr);
            $created_by = $egqcr->fullname;
            $employeeid = $final_req->created_by;
            $last_id = $final_req->id;
            $page_url = "asset/asset_panel/stock_list_appr.php";
            $menuid = getMenuById($con,$page_url);
            $stage_no = 0;
             $status = 0;
             $deptid = getdeptid($con,$sessionid);
             $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');

            $notificationmsg = "Asset named ".$description." under item named ".$name." is Approved successfully by ".$created_by." under stock entry. ";

            // sendWfnotification($con,$notificationmsg,$last_id,"Stock",'','',$employeeid,"asset/asset_panel/stock_list.php",'');
            sendWfnotification($con, $notificationmsg, $last_id, "stock", '', '',  $employeeid, "asset/asset_panel/stock_list_appr.php?id=" . $last_id . "&menuid=" . $menuid . "", $sessionid);

            
        }elseif($final_req->status == 2){
            $url = 'asset/asset_panel/stock_list_appr.php';

            $menuid = getMenuById($con,$url);

            $status = $final_req->status;


        echo "employeeid :- ".$menuid."---".$newstage."---".$status;exit();
            $employeeid = getapprover($con,$menuid,$newstage,$status);
            echo "employeeid :- ".$employeeid;exit();

            $last_id = $final_req->id;
            $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
            $efqcr = mysqli_query($con, $eqcr);
            $egqcr = mysqli_fetch_object($efqcr);
            $created_by = $egqcr->fullname;
            $page_url = "asset/asset_panel/stock_list_appr.php";
            $menuid = getMenuById($con,$page_url);
            $stage_no = 0;
             $status = 0;
             $deptid = getdeptid($con,$sessionid);
             $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
           // $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$last_id'AND x.item_name = z.id AND z.sub_type = w.id");
           //  $fetch_dtl = mysqli_fetch_object($vw);

            $notificationmsg = "Asset named ".$description." under item named ".$name." is Approved successfully by ".$created_by." under stock entry waiting for final approval in your side."; //notification msg


            echo $notificationmsg, $last_id, "stock", '', '',  $employeeid, "asset/asset_panel/stock_list_appr.php?id=" . $last_id . "&menuid=" . $menuid . "", $sessionid;
            
            // Asset named  under item named WALL FAN is Approved successfully by Janmejaya Giri under stock entry waiting for final approval in your side.441stockasset/asset_panel/stock_list_appr.php?id=441&menuid=1179545
            
            exit();

            // sendWfnotification($con,$notificationmsg,$last_id,"Stock",'','',$employeeid,"asset/asset_panel/stock_list.php",'');
            sendWfnotification($con, $notificationmsg, $last_id, "stock", '', '',  $employeeid, "asset/asset_panel/stock_list_appr.php?id=" . $last_id . "&menuid=" . $menuid . "", $sessionid);
        }
            echo 1;
    }
}
if(isset($_POST['actioncancel'])) {
   // echo"<pre>";print_r($_POST['asetname']); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/stock_list_appr.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['stock_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $description    = $_POST['asetname'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_stock_entry WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
 //echo $fId= $stage_no_res->id; exit;  
  $creator         = $stage_no_res->created_by;
  //$last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_stock_entry` SET `status`='6' WHERE id = '$id'");
  
  $sql = mysqli_query($con, "INSERT INTO `asset_stock_entry_msg_dtls`(`stock_entry_id`, `approved_by`,`status`, `app_status`, `stage_no`, `message`,`created_on`) VALUES ('$id','$emp_name','1','6','$stageNo','$message','$approval_date')");

  //$result = mysqli_query($con,$sql);
  
  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `asset_stock_entry_msg_dtls` WHERE `stock_entry_id` = '".$id."' AND `status` = '6'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $page_url = "asset/asset_panel/stock_list_appr.php";
    $menuid = getMenuById($con,$page_url);
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_stock_entry` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $stage_no = 0;
     $status = 0;
     $deptid = getdeptid($con,$sessionid);
     $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
    $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$last_id'AND x.item_name = z.id AND z.sub_type = w.id");
    $fetch_dtl = mysqli_fetch_object($vw);
    $notificationmsg = "Asset named ".$description." under item named ".$fetch_dtl->name." is cancelled by :  " . $created_by ; //notification msg
    // sendWfnotification($con,$notificationmsg,$last_id,"Asset Field",'','',$requestbyid,"asset/asset_panel/stock_list.php",'');
    sendWfnotification($con, $notificationmsg, $last_id, "stock", '', '',  $reciever, "asset/asset_panel/stock_list_appr.php?id=" . $last_id . "&menuid=" . $menuid . "", $sessionid);

     echo 1;
    } 
}
if(isset($_POST['actionhold'])) {
   // echo"<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/stock_list_appr.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['stock_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $description    = $_POST['asetname'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_stock_entry WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
 //echo $fId= $stage_no_res->id; exit;  
  $creator         = $stage_no_res->created_by;
  //$last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_stock_entry` SET `status`='4' WHERE id = '$id'");
  
  $sql = mysqli_query($con, "INSERT INTO `asset_stock_entry_msg_dtls`(`stock_entry_id`, `approved_by`,`status`, `app_status`, `stage_no`, `message`,`created_on`) VALUES ('$id','$emp_name','1','4','$stageNo','$message','$approval_date')");


  //$result = mysqli_query($con,$sql);
  
  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `asset_stock_entry_msg_dtls` WHERE `stock_entry_id` = '".$id."' AND `status` = '4'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_stock_entry` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$last_id'AND x.item_name = z.id AND z.sub_type = w.id");
    $fetch_dtl = mysqli_fetch_object($vw);
    $notificationmsg = "Asset named ".$description." under item named ".$fetch_dtl->name." is hold by :  " . $created_by ; //notification msg
    sendWfnotification($con,$notificationmsg,$last_id,"Asset Field",'','',$requestbyid,"asset/asset_panel/stock_list_appr.php",'');

     echo 1;
    } 
}
if(isset($_POST['actionrecheck'])) {
   // echo"<pre>";print_r($_POST); exit;
  $sessionid      = $_SESSION['ERP_SESS_ID']; 
  $url            = 'asset/asset_panel/stock_list_appr.php';
  $menuid         = getMenuById($con,$url);// provide menu id
  $message        = $_POST['msg'];
  $id             = $_POST['stock_id']; 
  $approval_date  = date("Y-m-d H:i:s");
  $emp_name       = $_SESSION['ERP_SESS_ID'];
  $description    = $_POST['asetname'];
  $check_stage_no = mysqli_query($con, "SELECT * FROM aset_stock_entry WHERE id = '$id'");
  $stage_no_res   = mysqli_fetch_object($check_stage_no);
  $stageNo        = $stage_no_res->stage;
 //echo $fId= $stage_no_res->id; exit;  
  $creator         = $stage_no_res->created_by;
  //$last_id = $con->insert_id; 
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=".$sessionid ;
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);

  $update_stage_no = mysqli_query($con, "UPDATE `aset_stock_entry` SET `status`='3' WHERE id = '$id'");
  
  $sql = mysqli_query($con, "INSERT INTO `asset_stock_entry_msg_dtls`(`stock_entry_id`, `approved_by`,`status`, `app_status`, `stage_no`, `message`,`created_on`) VALUES ('$id','$emp_name','1','3','$stageNo','$message','$approval_date')");
  //$result = mysqli_query($con,$sql);
  
  if($sql) {
    $supplierdetails = mysqli_query($con, "SELECT * FROM `asset_stock_entry_msg_dtls` WHERE `stock_entry_id` = '".$id."' AND `status` = '3'");
    $final_req = mysqli_fetch_object($supplierdetails);
    $last_id = $final_req->id; 
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->emp_name."'");
    $empdtls = mysqli_fetch_object($empdetails);
    $empname = $empdtls->fullname;//Action Done by this person
    $requestbydtls = mysqli_query($con, "SELECT * FROM `aset_stock_entry` WHERE `id`='".$id."'");
    $requestby = mysqli_fetch_object($requestbydtls);
    $requestbyid = $requestby->created_by;//created by this person
    $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$last_id'AND x.item_name = z.id AND z.sub_type = w.id");
    $fetch_dtl = mysqli_fetch_object($vw);
    $notificationmsg = "Asset named ".$description." under item named ".$fetch_dtl->name." is rechecked by :  " . $created_by ; //notification msg
    sendWfnotification($con,$notificationmsg,$last_id,"Asset Field",'','',$requestbyid,"asset/asset_panel/stock_list_appr.php",'');

     echo 1;
    } 
} 
?>