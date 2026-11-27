<?php
	include("../../config.php"); ?>

<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: input_ofc_form.php <self page name>
# About Page: This page is used to add material details in temporary table of office material.
        
# Creation By: Prabhat Pani 
# Creation Date: 2021-08-15

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-18

# Linked Page(s): office_material.php
# Database Tables: prj_bom_ofc_temp

-->


<?php
	$unq = $_POST['unqd'];
	$created_on = date('Y-m-d H:i:s');
	$chk_cnt = count($_POST['sub_sply'])/2;
	//echo "COUNT IS- ----" .$chk_cnt;
	//exit();
	
	for($i = 0; $i < $chk_cnt;  $i++)
	{
		$sub_sply = $_POST['sub_sply'][$i];
		$sub_wrk = $_POST['sub_wrk'][$i];
	 	$mat_name = $_POST['mat_name'][$i];
	  $uom = $_POST['uom'][$i];

		$sql = mysqli_query($con,"INSERT INTO `prj_bom_ofc_temp`(`unique_id`, `bms_work`, `bms_supply`, `mat_name`, `uom`, `created_on`) VALUES ('$unq','$sub_wrk','$sub_sply','$mat_name','$uom', '$created_on')");
	}
?>