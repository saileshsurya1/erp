<?php include("../../config.php"); ?>
<?php
$sesid = $_SESSION['ERP_SESS_ID'];
if(isset($_POST['store_followup'])){
  $followup_id = $_POST['call_tracking_id'];
  $followup_msg = mysqli_real_escape_string($con, $_POST['follow_msg']);
  $new_follow_date = $_POST['new_follow_date'];
  $f_status = $_POST['status'];
  $created_on = date('Y-m-d H:i:s');
  $sql = mysqli_query($con, "INSERT INTO hr_call_tracking_followup(follow_up_id,remark,new_followup_dt,created_on,followup_status,status)VALUES('$followup_id','$followup_msg','$new_follow_date','$created_on','$f_status','1')");

  if($sql){
    $insqry = mysqli_query($con, "UPDATE hr_call_tracking SET is_shortlisted = '$f_status' WHERE id=".$followup_id);
  }
}
?>