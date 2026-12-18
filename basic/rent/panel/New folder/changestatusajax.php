<?php include("../../config.php"); 
include_once "../../erp_reports/all_activity/function.php";
?>
<?php
  $action = $_REQUEST['action'];
  if($action=="updaterentapprv") {
    $id = $_POST['id'];
    $status = $_POST['status'];
    if ($status==1) {
      $nwsts = 0;
    }else{
      $nwsts = 1;
    }
    $updt = "UPDATE `rent_approval` SET `status`='$nwsts' WHERE `id`='$id'";
    if (mysqli_query($con, $updt)) {
          $module = "Rent";
          $sub_module = "Rent Approval";
          $sub_sub_module = "";
          $sub_sub_sub_module = "";
          $sts_dtls = "Status Changed"; // put action status details 
          $ipaddress = $_SERVER['REMOTE_ADDR'];
          $reqbyid = $_SESSION['ERP_SESS_ID'];
          $module_dtls = "rent/panel/vw_rent_aprvl.php?id=" . $id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
      echo 1;
    } else {
      echo 2;
    }
  }
  if($action=="updaterentdtls") {
    $id = $_POST['id'];
    $status = $_POST['status'];
    if ($status==1) {
      $nwsts = 0;
    }else{
      $nwsts = 1;
    }
    $updt = "UPDATE `rent_entry_details` SET `status`='$nwsts' WHERE `id`='$id'";
    if (mysqli_query($con, $updt)) {
          $module = "Rent";
          $sub_module = "Rent Details";
          $sub_sub_module = "";
          $sub_sub_sub_module = "";
          $sts_dtls = "Status Changed"; // put action status details 
          $ipaddress = $_SERVER['REMOTE_ADDR'];
          $reqbyid = $_SESSION['ERP_SESS_ID'];
          $module_dtls = "rent/panel/vw_rent_dtls.php?id=" . $id;
          storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
      echo 1;
    } else {
      echo 2;
    }
  }
?>

