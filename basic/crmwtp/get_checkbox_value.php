<?php require_once('../config.php'); ?>


<?php

if (isset($_POST['action'])) {
	$action = $_POST['action'];
}

if ($action=='so_fix_value') {
	$id = $_POST['po_id'];
	$res=[];
	$result2 = mysqli_query($con,"SELECT x.* FROM `crmwtp_po_items` x WHERE  x.`po_id`=".$id." ORDER BY x.`id` ASC ");
	while($row2=mysqli_fetch_object($result2))
	{
		if ($row2->material_id == "transport") {
			$res[]['trs']=$row2;
		}
		if ($row2->material_id == "insurance") {
			$res[]['ins']=$row2;
		}
		if (!is_numeric($row2->material_id)&&$row2->material_id != "transport"&&$row2->material_id != "insurance") {
			$res[]['otr']=$row2;
		}

	}
	echo json_encode($res);
}


if ($action=='igst_cgst_sgst_value') {
	$igst = $_POST['igst'];
	$cgst = $_POST['cgst'];
	$sgst = $_POST['sgst'];
	if ($igst!='') {
		$vls = $igst;
	}if ($cgst!='') {
		$vls = $cgst;
	}if ($sgst!='') {
		$vls = $sgst;
	}
	$plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and  `status`='1'");
	while ($fthplc = mysqli_fetch_object($plcqr)) {
		$intstrate = explode('.', $fthplc->intstrate);
		if ($vls==$intstrate[0]) {
			echo "<option value='".$fthplc->intstrate."' selected>".$fthplc->gstslab."</option>";
		}else{
			echo "<option value='".$fthplc->intstrate."'>".$fthplc->gstslab."</option>";
		}
	 
	}
}

?>