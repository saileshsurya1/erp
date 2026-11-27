<?php
require_once('index.php');
date_default_timezone_set("Asia/Kolkata");
// Report all PHP errors
//error_reporting(E_ALL);

// Force display of errors to the screen
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);*/
//**********************************

if (isset($input_files->update)) {
   
   $id_fetch = mysqli_real_escape_string($con, $input_files->id);
   $asset_no = mysqli_real_escape_string($con, $input_files->aname);
   $created_on = date("Y-m-d H:i:s");
   $total_cost = mysqli_real_escape_string($con, $input_files->estimated_cost);
   $sessionid = $input_files->emp_id;
   $stage_no = 0;
   $status = 0;
   $ip_addrs = $_SERVER['REMOTE_ADDR'];
   $msg = mysqli_real_escape_string($con, $input_files->message_level);
   $abc = mysqli_query($con, "UPDATE aset_req_details SET asset_id ='$asset_no',total_amount = '$total_cost',appr_status='0',stage_no='0' WHERE id = '$id_fetch'");

   $sql1 = mysqli_query($con, "INSERT INTO `aset_req_to`(`req_id`, `req_by`,`req_to`,`date`, `status`, `app_status`, `stage_no`, `stage_remark`, `message`,`ip_addrs`,`group_id`) VALUES ('$id_fetch','$sessionid','0','$created_on','1','0','0','Update','$msg','$ip_addrs','1')");
   
   $mess_age =  mysqli_query($con, "UPDATE `aset_req_msg` SET `req_id`='$id_fetch',`message`='$msg',`message_by`='$sessionid',`created_on`='$created_on',`status`=1 WHERE `req_id` = '$id_fetch'");

   $sql = mysqli_query($con, "DELETE FROM aset_feild_entry_maintain WHERE aset_id='$id_fetch'");
   $total = count($input_files->changes_required);
   for ($i = 0; $i < $total; $i++) {
      $change_item = $input_files->changes_required[$i];
     $feild_name = mysqli_real_escape_string($con, $change_item->change);
     $amount = mysqli_real_escape_string($con, $change_item->amount);
      $sql = mysqli_query($con, "INSERT INTO `aset_feild_entry_maintain`(`aset_id`, `feild_name`, `amount`, `date`) VALUES ('$id_fetch','$feild_name','$amount','$created_on')");
   }

   if ($abc) {

      $created_on = date('Y-m-d H:i:s');
      $page_url = "asset/asset_panel/maintenance/maintenance_list.php";
      $menuid = getMenuById($con, $page_url);
      
      $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
      $efqcr = mysqli_query($con, $eqcr);
      $egqcr = mysqli_fetch_object($efqcr);
      $created_by = $egqcr->fullname;
      $stage_no = 0;
      $status = 0;
     
      $deptid = getdeptid($con, $sessionid);
      $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '');
      $last_id = mysqli_insert_id($con);

      $notificationmsg = "In Maintenance Request with asset no. " . $asset_no . " AFTER RECHECK by " . $sessionid . " with amount " . $total_cost . " waiting for 1st stage approval.";

      saveNotice($con, $id_fetch, "Maintenance Request", '', "asset/asset_panel/maintenance_new/maintenance_view.php?id=" . $id_fetch . "&a_id=" . $asset_no . "", '', $notificationmsg, $reciever, $sessionid, $created_on);

      //=========Activity Log============
     /* $module = "Assets";
      $sub_module = "Maintenance Request New";
      $sts_dtls = "Raised Data"; // put action status details
      $module_dtls = "asset/asset_panel/maintenance_new/maintenance_view.php?id=" . $req_id;
      storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $sessionid, '', '');*/
     $result = ["status"=>"Success","message"=>"Maintenance data updated successfully"];
      echo json_encode($result);
   }
}
?>