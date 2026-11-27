<?php 
require_once('../auth.php');
require_once('../config.php');
require_once('function.php');
$invno=$_GET['invno'];
$result = mysqli_query($con,"select * from transport_entry where invno='$invno'"); 
$tcnt = mysqli_num_rows($result);
if($tcnt > 0)
{
	?>
	<script>
	swal("Invoice number already exist !","Please enter a new invoice no. .......","error");
	setTimeout(function() {
    location.reload();
     }, 1500);
	//window.location.reload();
	</script>
	<?php
	
}
else
{
	?>
	<script>
	swal("Invoice number is valid !","Please continue.......","success");
	</script>
	<?php
}
?>