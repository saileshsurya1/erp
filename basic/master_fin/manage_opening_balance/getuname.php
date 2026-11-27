<?php include("../../config.php");


if (isset($_POST['action']) && $_POST['action'] == 'getuname') {
	$nmtyp = $_POST['opnbaltyp'];
	$typeid = $_POST['typid'];
	$orgnsn = $_POST['orgnsn'];

	if ($nmtyp == 1 || $nmtyp == 73) { //Supplier
		$gtsplr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' and sup_status='1' AND (id,'$nmtyp','$orgnsn') NOT IN (SELECT seltypname,opnbalfor,orgnsn FROM fin_opening_balance) ORDER BY `supplier_name` ASC");
		echo "<option value=''>Pick Supplier Name</option>";
		while ($fthsplr = mysqli_fetch_object($gtsplr)) {
			$slct = '';
			if ($typeid == $fthsplr->id) {
				$slct = "selected";
			}
			echo "<option value='" . $fthsplr->id . "' " . $slct . ">" . $fthsplr->supplier_name . "</option>";
		}
	} else if ($nmtyp == 2) { //Vendor
		//echo"SELECT * FROM `prj_vendor` WHERE `status`='1' AND (id, '$orgnsn') NOT IN (SELECT seltypname, orgnsn FROM fin_opening_balance)";
		$gtvndr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`='1' and vendor_status='1' AND (id,'$nmtyp','$orgnsn') NOT IN (SELECT seltypname,opnbalfor,orgnsn FROM fin_opening_balance) ORDER BY `vendor_name` ASC");
		echo "<option value=''> Pick Vendor Name </option>";
		while ($fthvndr = mysqli_fetch_object($gtvndr)) {
			$slct = '';
			if ($typeid == $fthvndr->id) {
				$slct = "selected";
			}
			echo "<option value='" . $fthvndr->id . "' " . $slct . ">" . $fthvndr->vendor_name . "</option>";
		}
	} else if ($nmtyp == 3) { //Transporter
		$gttrnsprt = mysqli_query($con, "SELECT * FROM `prj_transport` WHERE `status`='1' and tport_status = '1' AND (id,'$nmtyp', '$orgnsn') NOT IN (SELECT seltypname,opnbalfor,orgnsn FROM fin_opening_balance) ORDER BY `transport_name` ASC");
		echo "<option value=''>Pick Transporter Name</option>";
		while ($fthtrnsprt = mysqli_fetch_object($gttrnsprt)) {
			$slct = '';
			if ($typeid == $fthtrnsprt->id) {
				$slct = "selected";
			}
			echo "<option value='" . $fthtrnsprt->id . "' " . $slct . ">" . $fthtrnsprt->transport_name . "</option>";
		}
	} else if ($nmtyp == 38 || $nmtyp == 65 || $nmtyp == 66 || $nmtyp == 67 || $nmtyp == 78) { //Employee
		$gtemp = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND (id,'$nmtyp','$orgnsn') NOT IN (SELECT seltypname,opnbalfor,orgnsn FROM fin_opening_balance) ORDER BY `fullname` ASC");
		echo "<option value=''>Pick Employee Name</option>";
		while ($fthemp = mysqli_fetch_object($gtemp)) {
			$slct = '';
			if ($typeid == $fthemp->id) {
				$slct = "selected";
			}
			echo "<option value='" . $fthemp->id . "' " . $slct . ">" . $fthemp->fullname . "</option>";
		}
	} else if ($nmtyp == 11) { //Manufacture Debtors

		$gtemp = mysqli_query($con, "SELECT id,companynm FROM `fin_customers` WHERE group_type=5 AND group_subtype=11 AND `status`='1' and cust_status = '1' AND (id,'$nmtyp', '$orgnsn') NOT IN (SELECT seltypname,opnbalfor,orgnsn FROM fin_opening_balance ) ORDER BY `companynm` ASC");
		echo "<option value=''>Pick Manufacture Debtor's Name</option>";
		while ($fthemp = mysqli_fetch_object($gtemp)) {
			$slct = '';
			if ($typeid == $fthemp->id) {
				$slct = "selected";
			}
			echo "<option value='" . $fthemp->id . "' " . $slct . ">" . $fthemp->companynm . "</option>";
		}
	} else if ($nmtyp == 10) { //gst

		$gtemp = mysqli_query($con, "SELECT id,gstslab,iotyp FROM `fin_gst_slab` WHERE status='1' AND (id,'$nmtyp','$orgnsn') NOT IN (SELECT seltypname,opnbalfor,orgnsn FROM fin_opening_balance ) ORDER BY `gstslab` ASC");
		echo "<option value=''>Pick GST Slab</option>";
		while ($fthemp = mysqli_fetch_object($gtemp)) {
			$slct = '';
			if ($typeid == $fthemp->id) {
				$slct = "selected";
			}
			echo "<option value='" . $fthemp->id . "' " . $slct . ">" . $fthemp->gstslab . " ($fthemp->iotyp)</option>";
		}
	} else { ?>
		<option value='-1'> N/A </option>
	<?php }
} else if (isset($_POST['action']) && $_POST['action'] == 'getvalidhead') {

	//$nmtyp = $_POST['opnbaltyp'];
	//$typeid = $_POST['typid'];
	$orgnsn = $_POST['orgnsn'];
	?><option value="">Select Balance For</option><?php
													$getbmsqr = mysqli_query($con, "select id,subtypenm FROM fin_grouping_subtype where status='1' AND ((id NOT IN(1,2,3,10,11,38,65,66,67,73,78) AND (id, '$orgnsn') NOT IN (SELECT opnbalfor, orgnsn FROM fin_opening_balance)) OR (id IN(1,2,3,10,11,38,65,66,67,73,78)))");
													while ($fthbms = mysqli_fetch_object($getbmsqr)) {
														$id = $fthbms->id;
														$subtypenm = $fthbms->subtypenm;
													?><option value="<?= $id ?>"><?= $subtypenm ?></option><?php
														}
													}

															?>