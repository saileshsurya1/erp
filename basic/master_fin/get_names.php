<?php include("../config.php"); 
?>

<?php
  if (isset($_POST['opnbaltyp'])) {
  	
		$nmtyp = $_POST['opnbaltyp'];
		$typeid = $_POST['typid'];
		$orgnsn=$_POST['orgnsn'];

		if ($nmtyp == "Supplier") {
			$gtsplr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND (id, '$orgnsn') NOT IN (SELECT seltypname, orgnsn FROM fin_opening_balance) ORDER BY `supplier_name` ASC");
	    echo "<option value=''>--- Pick Supplier Name ---</option>";
	    while ($fthsplr = mysqli_fetch_object($gtsplr)) {
	    	$slct = '';
	    	if ($typeid == $fthsplr->id) {
	    		$slct = "selected";
	    	}
	    	echo "<option value='".$fthsplr->id."' ".$slct.">".$fthsplr->supplier_name."</option>";
	    }
		}

		else if ($nmtyp == "Vendor") {
			$gtvndr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`='1' AND (id, '$orgnsn') NOT IN (SELECT seltypname, orgnsn FROM fin_opening_balance) ORDER BY `vendor_name` ASC");
	    echo "<option value=''>--- Pick Vendor Name ---</option>";
	    while ($fthvndr = mysqli_fetch_object($gtvndr)) {
	    	$slct = '';
	    	if ($typeid == $fthvndr->id) {
	    		$slct = "selected";
	    	}
	    	echo "<option value='".$fthvndr->id."' ".$slct.">".$fthvndr->vendor_name."</option>";
	    }
		}

		else if ($nmtyp == "Transporter") {
			$gttrnsprt = mysqli_query($con, "SELECT * FROM `prj_transport` WHERE `status`='1' AND (id, '$orgnsn') NOT IN (SELECT seltypname, orgnsn FROM fin_opening_balance) ORDER BY `transport_name` ASC");
	    echo "<option value=''>--- Pick Transporter Name ---</option>";
	    while ($fthtrnsprt = mysqli_fetch_object($gttrnsprt)) {
	    	$slct = '';
	    	if ($typeid == $fthtrnsprt->id) {
	    		$slct = "selected";
	    	}
	    	echo "<option value='".$fthtrnsprt->id."' ".$slct.">".$fthtrnsprt->transport_name."</option>";
	    }
		}

		else if ($nmtyp == "Employee") {
			$gtemp = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND (id, '$orgnsn') NOT IN (SELECT seltypname, orgnsn FROM fin_opening_balance) ORDER BY `fullname` ASC");
	    echo "<option value=''>--- Pick Employee Name ---</option>";
	    while ($fthemp = mysqli_fetch_object($gtemp)) {
	    	$slct = '';
	    	if ($typeid == $fthemp->id) {
	    		$slct = "selected";
	    	}
	    	echo "<option value='".$fthemp->id."' ".$slct.">".$fthemp->fullname."</option>";
	    }
		}

		else if ($nmtyp == "Manufacture Debtors") {
			
			$gtemp = mysqli_query($con, "SELECT id,companynm FROM `fin_customers` WHERE group_type=5 AND group_subtype=11 AND `status`='1' AND (id, '$orgnsn') NOT IN (SELECT seltypname, orgnsn FROM fin_opening_balance ) ORDER BY `companynm` ASC");
	    echo "<option value=''>--- Pick Manufacture Debtor's Name ---</option>";
	    while ($fthemp = mysqli_fetch_object($gtemp)) {
	    	$slct = '';
	    	if ($typeid == $fthemp->id) {
	    		$slct = "selected";
	    	}
	    	echo "<option value='".$fthemp->id."' ".$slct.">".$fthemp->companynm."</option>";
	    }
		}
  }

?>