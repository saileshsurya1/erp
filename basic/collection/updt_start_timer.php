<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
date_default_timezone_set("Asia/Calcutta");
include '../download_right_function.php';?>
<?php 
if(isset($_POST['type']) && $_POST['type']==1){
$sessionid=$_SESSION['ERP_SESS_ID'];
$ses_emp_id=$_POST['ses_emp_id'];
$session_menu=$_POST['session_menu'];

$fetch_inputer=Get_inputter_download($con,$ses_emp_id,$session_menu);

if($fetch_inputer[0]!=0 AND $fetch_inputer[1]>0){
$inputter_id=$fetch_inputer[0];

$download_access_sql=mysqli_query($con,"SELECT * FROM module_download_access WHERE request_by='$sessionid' AND inputter_id='$inputter_id' AND approve_status='1' AND timer_status!='1'");
if(mysqli_num_rows($download_access_sql)>0){
$fetch_row=mysqli_fetch_object($download_access_sql);
$access_time = $fetch_row->access_time;
$access_time_type = $fetch_row->access_time_type;
$updt_id=$fetch_row->id;
}else{
$access_time = 0;
$access_time_type = 0;
}
$approve_date=date('Y-m-d H:i:s');
if($access_time_type==1){
$access_sec=($access_time*60)*60;
}else{
$access_sec=$access_time*60;
}

$approve_date_time=strtotime($approve_date);
$access_date_time=$approve_date_time+$access_sec;

$time_update=mysqli_query($con,"UPDATE `module_download_access` SET `timer_status`='1',`approve_date_time`='$approve_date_time',`access_date_time`='$access_date_time' WHERE request_by='$sessionid' AND inputter_id='$inputter_id' AND approve_status='1' AND id='$updt_id'");
if($time_update){
  echo 1;
}else{
  echo 2;
}
?>

<?php }?>
<?php }?>
<?php
if(isset($_POST['type']) && $_POST['type']==2){
$sessionid=$_SESSION['ERP_SESS_ID'];
$ses_emp_id=$_POST['ses_emp_id'];
$session_menu=$_POST['session_menu']; 
$fetch_inputer=Get_inputter_download($con,$ses_emp_id,$session_menu);

if($fetch_inputer[0]!=0 AND $fetch_inputer[1]>0){
$inputter_id=$fetch_inputer[0];
$todaysDate=date('Y-m-d H:i:s');
$today_date_sec=strtotime($todaysDate);

$download_access_sql1=mysqli_query($con,"SELECT * FROM module_download_access WHERE request_by='$sessionid' AND inputter_id='$inputter_id' AND approve_status!='9' AND approve_status!='1' AND timer_status!='1'");

$download_access_sql2=mysqli_query($con,"SELECT * FROM module_download_access WHERE request_by='$sessionid' AND inputter_id='$inputter_id' AND approve_status!='9' AND approve_status='1' AND timer_status!='1'");
//echo "SELECT * FROM module_download_access WHERE request_by='$sessionid' AND inputter_id='$inputter_id' AND approve_status='1' AND $todaysDate < access_date_time AND $todaysDate > approve_date_time";
$download_access_sql=mysqli_query($con,"SELECT * FROM module_download_access WHERE request_by='$sessionid' AND inputter_id='$inputter_id' AND approve_status='1' AND timer_status='1' AND approve_status!='9' AND $today_date_sec < access_date_time AND $today_date_sec > approve_date_time");

//echo "SELECT * FROM module_download_access WHERE request_by='$sessionid' AND inputter_id='$inputter_id' AND approve_status!='1' AND $todaysDate < access_date_time AND $todaysDate > approve_date_time";

?>
<?php 
if(mysqli_num_rows($download_access_sql)>0 && mysqli_num_rows($download_access_sql1)==0 && mysqli_num_rows($download_access_sql2)==0){
?>
<?php 
$d_fetch=mysqli_fetch_object($download_access_sql);
$d_date=$d_fetch->access_date_time-$today_date_sec; echo gmdate("H:i:s", $d_date);
}else{
  echo 1;
}
}
}
?>