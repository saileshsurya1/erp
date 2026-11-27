<?php include("../config.php");?>
<?php 
	if(isset($_GET['chqno'])) {
	$chqno = mysqli_real_escape_string($con, $_GET['chqno']);
	$chqsql = mysqli_query($con,"SELECT `prps_typ`,`party_rl_nm` FROM `chqissueentry` WHERE `id`='$chqno'");
  	$fthpurposechq = mysqli_fetch_object($chqsql);

  	if($fthpurposechq->prps_typ==1) {
  		$splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fthpurposechq->party_rl_nm'");
        while ($fthsplr = mysqli_fetch_object($splrqr)){
          echo "<option value='".$fthsplr->id."'>".$fthsplr->supplier_name."</option>";
        }
  	}else{
		$getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1' AND lnkwith!='Indivisual'");
		while ($fthbms = mysqli_fetch_object($getbmsqr)) { 
		echo "<option value='".$fthbms->id."'>".$fthbms->subtypenm."</option>";
		}  
  	}

	}
?>