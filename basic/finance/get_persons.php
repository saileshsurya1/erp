<?php include("../config.php"); ?>
<?php

	if(isset($_POST['ledgtyp'])) {

		$lgtyp = mysqli_real_escape_string($con, $_POST['ledgtyp']);

		if ($lgtyp == "Vendor") {
			$vqr = mysqli_query($con, "SELECT x.*, y.vendor_name FROM `fin_ledger` x, `prj_vendor` y WHERE x.`ledger_type`='Vendor' AND x.`person_id`=y.`id`");
			echo "<option value=''>Select Vendor Name</option>";
			while ($fthvndr = mysqli_fetch_object($vqr)) {
				echo "<option value='".$fthvndr->person_id."'>".$fthvndr->vendor_name."</option>";
			}
		}

		else if ($lgtyp == "Supplier") {
			$splrqr = mysqli_query($con, "SELECT x.*, y.prj_supplier FROM `fin_ledger` x, `prj_vendor` y WHERE x.`ledger_type`='Supplier' AND x.`person_id`=y.`id`");
			echo "<option value=''>Select Supplier Name</option>";
			while ($fthsplr = mysqli_fetch_object($splrqr)) {
				echo "<option value='".$fthsplr->person_id."'>".$fthsplr->prj_supplier."</option>";
			}
		}

		else if ($lgtyp == "Customer") {
			echo "<option value=''>Select Customer Name</option>";
		}

		else if ($lgtyp == "Employee") {
			$empqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_ledger` x, `mstr_emp` y WHERE x.`ledger_type`='Employee' AND x.`person_id`=y.`id`");
			echo "<option value=''>Select Employee Name</option>";
			while ($fthemp = mysqli_fetch_object($empqr)) {
				echo "<option value='".$fthemp->person_id."'>".$fthemp->fullname."</option>";
			}
		}
	}

?>