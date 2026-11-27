<?php
require_once ('../../config.php');
$result = mysqli_query($con,"SELECT y.*,DATE(y.`created_on`) as apprv_date,y.`id` as po_id FROM `prj_po_order` y WHERE y.`po_acceptance_status` = '1'");
	while($fetch = mysqli_fetch_object($result)){
		$accqry = mysqli_query($con,"INSERT `prj_po_acptnc` SET  `po_acptnc_id`='$fetch->po_id', `po_attachment`='$fetch->po_attachment', `accepted_by` = '$fetch->approved_by', `po_acceptance_status` = '1'");

	}
?>