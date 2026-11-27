<?php //require_once('../auth.php'); ?>
<?php require_once('../config.php');
session_start();
 ?>
<?php 
if(!isset($_SESSION['ERP_SESS_ID']) || (trim($_SESSION['ERP_SESS_ID']) == '')) {
    echo"<script>";
    echo"window.location.reload(true)";
    echo"</script>";
    /*header("location:".SITE_URL."/index.php?msg=3");
    exit();*/
  }
$emp_name=$_POST['emp_name'];
	 $sql="SELECT * FROM `mstr_emp` where fullname like '$emp_name%' and  `status`='1'";
	$res= mysqli_query($con,$sql);
	while ($row = mysqli_fetch_assoc($res))
	{
	?>
	<li><a  onclick="setEmployeeId(<?php echo $row['id']; ?>);" style="color:#000;"> <span class="fa arrow"></span> <?php echo $row['fullname']; ?> </a></li>
<?php } ?>