<?php 
require_once('../auth.php');
require_once('../config.php'); 
require_once('function.php');
$empid = $_SESSION['ERP_SESS_ID'];

$nrttn = "";
$vvl = $_REQUEST['vvl'];
$kkl = $_REQUEST['kkl'];
$nrttn = rawurldecode($_REQUEST['nrttn']);



if($empid == '216' && $kkl == '1')
{
	$delquery=mysqli_query($con,"update lcr set c_status='$kkl' , a_status='1' where id='$vvl'") or die(mysqli_error());
	?>
	<script>
	alert('LC Request 1st stage approve ......');
	history.go(-1);
	</script>
	<?php
}
else if($empid == '215' && $kkl == '1')
{
	$delquery=mysqli_query($con,"update lcr set c_status='$kkl' , a_status='2' where id='$vvl'") or die(mysqli_error());
	?>
	<script>
	alert('LC Request 2nd stage approve ......');
	history.go(-1);
	</script>
	<?php
}
else if($empid == '219' && $kkl == '1')
{
	$delquery=mysqli_query($con,"update lcr set c_status='$kkl' , a_status='3' where id='$vvl'") or die(mysqli_error());
	?>
	<script>
	alert('LC Request 3rd stage approve ......');
	history.go(-1);
	</script>
	<?php
}
else if($kkl == '3')
{
	$delquery=mysqli_query($con,"update lcr set status='0' , c_status='$kkl' where id='$vvl'") or die(mysqli_error());
	?>
	<script>
	alert('LC Request Cancelled ......');
	history.go(-1);
	</script>
	<?php
}
else if($empid == '216' && $kkl == '2')
{
	$delquery=mysqli_query($con,"update lcr set c_status='$kkl', nrtn1='$nrttn' where id='$vvl'") or die(mysqli_error());
	?>
	<script>
	alert('LC Request 1st stage re-check ......');
	history.go(-1);
	</script>
	<?php
}
else if($empid == '215' && $kkl == '2')
{
	$delquery=mysqli_query($con,"update lcr set c_status='$kkl', nrtn2='$nrttn' where id='$vvl'") or die(mysqli_error());
	?>
	<script>
	alert('LC Request 2nd stage re-check......');
	history.go(-1);
	</script>
	<?php
}
else if($empid == '219' && $kkl == '2')
{
	$delquery=mysqli_query($con,"update lcr set c_status='$kkl', nrtn3='$nrttn' where id='$vvl'") or die(mysqli_error());
	?>
	<script>
	alert('LC Request 3rd stage re-check......');
	history.go(-1);
	</script>
	<?php
}
else if($empid == '216' && $kkl == '4')
{
	$delquery=mysqli_query($con,"update lcr set c_status='$kkl', a_status='0' where id='$vvl'") or die(mysqli_error());
	?>
	<script>
	alert('LC Request 1st stage hold ......');
	history.go(-1);
	</script>
	<?php
}
else if($empid == '215' && $kkl == '4')
{
	$delquery=mysqli_query($con,"update lcr set c_status='$kkl', a_status='1' where id='$vvl'") or die(mysqli_error());
	?>
	<script>
	alert('LC Request 2nd stage hold ......');
	history.go(-1);
	</script>
	<?php
}
else if($empid == '219' && $kkl == '4')
{
	$delquery=mysqli_query($con,"update lcr set c_status='$kkl', a_status='2' where id='$vvl'") or die(mysqli_error());
	?>
	<script>
	alert('LC Request 3rd stage hold ......');
	history.go(-1);
	</script>
	<?php
}



?>
