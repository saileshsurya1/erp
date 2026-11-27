<?php include("../config.php");?>
<?php     
	if(isset($_GET['ddno'])) {
	$ddno = mysqli_real_escape_string($con, $_GET['ddno']);
	$sql = mysqli_query($con,"SELECT `purpose_dd` FROM `fin_ddtls` WHERE `id`='$ddno'");
  	$fthpurpose = mysqli_fetch_object($sql);
  	echo $fthpurpose->purpose_dd;
	} 
	if(isset($_GET['chqno'])) {
	$chqno = mysqli_real_escape_string($con, $_GET['chqno']);
	$chqsql = mysqli_query($con,"SELECT `prps_typ` FROM `chqissueentry` WHERE `id`='$chqno'");
  	$fthpurposechq = mysqli_fetch_object($chqsql);

  	if($fthpurposechq->prps_typ==0) { echo "OTHERS(SPECIFY DETAILS)"; }else if($fthpurposechq->prps_typ==2){ echo "Insurance";  }else if($fthpurposechq->prps_typ==3){ echo "Finance"; }else if($fthpurposechq->prps_typ==4){ echo "New account Opening"; }else if($fthpurposechq->prps_typ==5){ echo "For Unsecured Loan"; }else if($fthpurposechq->prps_typ==6){ echo "DD"; }else if($fthpurposechq->prps_typ==7){ echo "FD"; }else if($fthpurposechq->prps_typ==8){ echo "Vendor"; }else if($fthpurposechq->prps_typ==9){ echo "Transporter"; }else if($fthpurposechq->prps_typ==10){ echo "Employee"; }else if($fthpurposechq->prps_typ==1){ echo "SUPPLY";}
	}
?>