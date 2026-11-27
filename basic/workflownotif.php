<?php 
  //sandeep
  function saveNotice($con, $last_id, $type_name, $req_no, $page_url, $amount, $msg, $apprv_id, $created_id, $created_on){
    $wf_entry = mysqli_query($con,"INSERT INTO `wf_notification`(`last_id`,`type_name`, `req_no`, `page_url`, `amount`, `not_msg`, `approve_id`, `created_id`, `read_status`, `new_notif_status`, `created_at`) VALUES ('$last_id','$type_name','$req_no','$page_url','$amount','$msg','$apprv_id','$created_id', '0', '0', '$created_on')");
  }

  //banita
  function sendWfnotification($con, $msg, $last_id, $type_name, $req_no, $amount, $apprv_id, $page_url, $created_id){
    //return $msg;
    $idarry = preg_split("/\,/", $apprv_id);
    $cnt_id = count($idarry);
    for ($i=0; $i < $cnt_id; $i++){ 
      $wf_entry = mysqli_query($con,"INSERT INTO `wf_notification`(`last_id`,`type_name`, `req_no`, `page_url`, `amount`, `not_msg`, `approve_id`, `created_id`) VALUES ('$last_id','$type_name','$req_no','$page_url','$amount','$msg','$idarry[$i]','$created_id')");

    }
  }
?>

 