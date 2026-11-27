<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
date_default_timezone_set("Asia/Calcutta");
include '../download_right_function.php';?>


<?php 
if(isset($_POST['type']) && $_POST['type']==1){
$sessionid=$_SESSION['ERP_SESS_ID'];
$ses_emp_id=$_POST['ses_emp_id'];
$session_menu=$_POST['session_menu'];
$total_pending=$_POST['total_pending'];
$total_coll_pending=$_POST['total_coll_pending'];
?>

<?php
$fetch_inputer=Get_inputter_download($con,$ses_emp_id,$session_menu);

if($fetch_inputer[0]!=0 AND $fetch_inputer[1]>0){
$inputter_id=$fetch_inputer[0];
$todaysDate=date('Y-m-d H:i:s');
$today_date_sec=strtotime($todaysDate);

$download_access_sql1=mysqli_query($con,"SELECT * FROM module_download_access WHERE request_by='$sessionid' AND inputter_id='$inputter_id' AND approve_status!='6' AND approve_status!='1' AND timer_status!='1'");

$download_access_sql2=mysqli_query($con,"SELECT * FROM module_download_access WHERE request_by='$sessionid' AND inputter_id='$inputter_id' AND approve_status!='6' AND approve_status='1' AND timer_status!='1'");
//echo "SELECT * FROM module_download_access WHERE request_by='$sessionid' AND inputter_id='$inputter_id' AND approve_status='1' AND $todaysDate < access_date_time AND $todaysDate > approve_date_time";
$download_access_sql=mysqli_query($con,"SELECT * FROM module_download_access WHERE request_by='$sessionid' AND inputter_id='$inputter_id' AND approve_status='1' AND timer_status='1' AND approve_status!='5' AND $today_date_sec < access_date_time AND $today_date_sec > approve_date_time");

//echo "SELECT * FROM module_download_access WHERE request_by='$sessionid' AND inputter_id='$inputter_id' AND approve_status='1' AND timer_status='1' AND approve_status!='5' AND $today_date_sec < access_date_time AND $today_date_sec > approve_date_time"

?>
<?php 
if(mysqli_num_rows($download_access_sql)>0 && mysqli_num_rows($download_access_sql1)==0 && mysqli_num_rows($download_access_sql2)==0){
$d_fetch=mysqli_fetch_object($download_access_sql);
$d_date=$d_fetch->access_date_time-$today_date_sec; 
?>

<span style="float:right; padding-right:10px;margin-bottom:5px;" id="cnt_dwn"><?php echo gmdate("H:i:s", $d_date);?></span>
<span style="float:right; padding-right:10px;margin-bottom:5px;">
<a href="cmc_dwnld_unexe_oreder_excel.php?type=1&total_pending_amt=<?php echo  $total_pending;?>&total_coll_pending=<?php echo  $total_coll_pending;?>" class="btn btn-primary btn-xs">Excel</a>
</span>
<span style="float:right; padding-right:10px;margin-bottom:5px;">
<a href="cmc_dwnld_unexe_oreder_pdf.php?type=1&total_pending_amt=<?php echo  $total_pending;?>&total_coll_pending=<?php echo  $total_coll_pending;?>" class="btn btn-warning btn-xs">PDF</a>
</span>
<?php }else if(mysqli_num_rows($download_access_sql1)==0 && mysqli_num_rows($download_access_sql)==0 && mysqli_num_rows($download_access_sql2)==0){?>
<span style="float:right; padding-right:10px;margin-bottom:5px;">
<a class="btn btn-primary btn-xs" data-toggle="modal" data-target="#myModal">Download</a>
</span>
<?php }else if(mysqli_num_rows($download_access_sql)==0 && mysqli_num_rows($download_access_sql1)==0 && mysqli_num_rows($download_access_sql2)>0){?>
<span style="float:right; padding-right:10px;margin-bottom:5px;">
<a class="btn btn-primary btn-xs" onclick="return Get_timer();">Download</a>
</span>
<?php }else{?>
<span style="float:right; padding-right:10px;margin-bottom:5px;">
<a class="btn btn-default btn-xs" onclick="return Alrdy_exist()">Download</a>
</span>
<?php }?>
<?php }}?>
