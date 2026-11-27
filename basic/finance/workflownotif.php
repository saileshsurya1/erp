<?php require_once('../config.php'); ?>
<?php 
  //sendWfnotification($con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on); 
  function sendWfnotification($con,$msg,$last_id,$type_name,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on) {
    $wf_entry = mysqli_query($con,"INSERT INTO `wf_notification`(`last_id`,`type_name`, `req_no`, `page_url`, `amount`, `not_msg`, `approve_id`, `created_id`, `created_at`) VALUES ('$last_id','$type_name','$req_no','$page_url','$amount','$msg','$apprv_id','$created_id', '$created_on')");
  }

?>



 