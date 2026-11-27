<?php 
include("../config.php");?>
<?php     
	if(isset($_GET['coll_type']) && isset($_GET['orgid']) && isset($_GET['coll_type_id'])) {
		$coll_type = mysqli_real_escape_string($con, $_GET['coll_type']);
		$orgid = mysqli_real_escape_string($con, $_GET['orgid']);
		$coll_type_id = mysqli_real_escape_string($con, $_GET['coll_type_id']);
		$tdatel= date('Y-m-d');
		if ($coll_type=="FD") {
			$sql = mysqli_query($con,"SELECT * FROM `fin_fddtls` WHERE  `orgnist`='$orgid' AND `id`='$coll_type_id'");
			$fthpuramt = mysqli_fetch_object($sql);
  			echo $fthpuramt->remaingfd_amt;

		}elseif($coll_type=="BG"){
			$sql = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE  `orgnstion`='$orgid' AND `id`='$coll_type_id'");
			$fthpuramt = mysqli_fetch_object($sql);
  			echo $fthpuramt->bg_amnt;

		}elseif($coll_type=="DD"){
			$sql = mysqli_query($con,"SELECT * FROM `fin_ddtls` WHERE  `orgns_dd`='$orgid' AND `id`='$coll_type_id'");
			$fthpuramt = mysqli_fetch_object($sql);
  			echo $fthpuramt->dd_amt;

		}elseif($coll_type=="TC"){
			
		}elseif($coll_type=="TD"){
			
		}elseif($coll_type=="RTGS"){
			
		}elseif($coll_type=="Others"){
			
		}
	} 
?>