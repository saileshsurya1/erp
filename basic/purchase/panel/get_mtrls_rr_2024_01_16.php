<?php include("../../config.php"); ?>
<?php
if (isset($_POST['p_type'])) {
	$project_type = $_POST['p_type'];
	if ($project_type == 5) {
		$sqlp = "SELECT  * FROM `prj_project` WHERE status= '1' ORDER BY `pname` ASC  ";
		$resp = mysqli_query($con, $sqlp); ?>
		<option value="">--Select--</option>
		<?php
		while ($row = mysqli_fetch_object($resp)) {
			echo "<option value='" . $row->id . "'>" . $row->pname . "</option>";
		}
	} elseif ($project_type == 3) {
		$sqlp = "SELECT  * FROM `prj_project` WHERE `ptype` = 'EPC'  AND status= '1' ORDER BY `pname` ASC  ";
		$resp = mysqli_query($con, $sqlp); ?>
		<option value="">--Select--</option>
		<?php
		while ($row = mysqli_fetch_object($resp)) {
			echo "<option value='" . $row->id . "'>" . $row->pname . "</option>";
		}
	} else {
		$sqlpt = "SELECT  * FROM `mstr_rate_rqst_type` WHERE `id` = '$project_type'";
		$respt = mysqli_query($con, $sqlpt);
		$resfpt = mysqli_fetch_object($respt);
		$sqlp = "SELECT  * FROM `prj_project` WHERE `ptype` = '$resfpt->prj_type'  AND status= '1' ORDER BY `pname` ASC  ";
		$resp = mysqli_query($con, $sqlp); ?>
		<option value="">--Select--</option>
		<?php
		while ($row = mysqli_fetch_object($resp)) {
			echo "<option value='" . $row->id . "'>" . $row->pname . "</option>";
		}
	}
}
if (isset($_POST['prj_type'])) {
	$project_type = $_POST['prj_type'];
	$project_id = $_POST['prj'];
	$sqlp = "SELECT  * FROM `prj_subproject` WHERE status= '1' AND `pid` = '$project_id' ORDER BY `spname` ASC  ";
	$resp = mysqli_query($con, $sqlp); ?>
	<option value="">--Select--</option>
	<?php
	while ($row = mysqli_fetch_object($resp)) {
		echo "<option value='" . $row->id . "'>" . $row->spname . "</option>";
	}
}
if (isset($_POST['p_id'])) {
	$project_ref_id = $_POST['p_id'];
	$subprj = $_POST['subprj'];
	$project_type = $_POST['ptype'];
	
	?>
	<option value="">Select Sub Project Name</option>
	<?php
	foreach($subprj as $subprjid){
	if ($project_type == 4) {
		$sqll = "SELECT  DISTINCT(y.`material_name`)as `mtrl_nm`,y.* FROM resco_material_add x,prj_material y WHERE x.project_id ='$project_ref_id' AND x.material = y.id AND x.subproject_id = '$subprjid' UNION ALL SELECT DISTINCT(a.`material_name`)as `mtrl_nm`,a.* FROM `prj_bill_material` x,`prj_material_info` y, `prj_order` z,`prj_material` a WHERE x.`project_name` = z.`id` AND z.`project_name`  ='$project_ref_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = a.`id` AND x.`status` ='1' AND x.`purchase_status` = '1' ";
		// $sqll = "SELECT  DISTINCT(`material_name`)as `mtrl_nm`,`id`  FROM `prj_material`";
	} elseif ($project_type == 3) {
		$sqll = "SELECT  DISTINCT(y.`material_name`)as `mtrl_nm`,y.id FROM main_material_add x,prj_material y WHERE x.project_id ='$project_ref_id' AND x.material = y.id AND x.subproject_id = '$subprjid' UNION ALL SELECT  DISTINCT(z.`material_name`)as `mtrl_nm`,z.`id`  FROM `prj_order` x,`prj_material_info` y,`prj_material` z WHERE x.`project_name`='$project_ref_id' AND x.`id` =y.`project_id` AND y.`material_name` = z.`id`";
		// $sqll = "SELECT  DISTINCT(`material_name`)as `mtrl_nm`,`id`  FROM `prj_material`";
	} elseif ($project_type == 5) {
		$sqll = "SELECT x.*, x.`prj_matid` as `id`,x.`name`as `mtrl_nm` FROM `aset_item_creation` x WHERE x.`status`='1' ORDER BY x.`name` ASC";
	} elseif ($project_type == 6) {
		$sqll = "SELECT x.*, a.`material_name` as `mtrl_nm`, a.`id` as `id` FROM `prj_ofc_mat` x, `prj_ofc_bom` z, `prj_material` a WHERE z.`prj_id`= $project_ref_id AND z.sprj_id = '$subprjid' AND z.`status`='1' AND x.`mat_id` = a.`id` AND x.`unique_id` = z.`unique_id` ";
		// $sqll = "SELECT  DISTINCT(`material_name`)as `mtrl_nm`,`id`  FROM `prj_material`";
	} else {
		$sqll = "SELECT  DISTINCT(z.`material_name`)as `mtrl_nm`,z.`id`  FROM `prj_order` x,`prj_material_info` y,`prj_material` z WHERE x.`project_name`='$project_ref_id' AND x.`id` =y.`project_id` AND y.`material_name` = z.`id`";
		// $sqll = "SELECT  DISTINCT(`material_name`)as `mtrl_nm`,`id`  FROM `prj_material`";
	}
	$ress = mysqli_query($con, $sqll); ?>
	<!--<option value="">--Select--</option>-->
<?php

	while ($row = mysqli_fetch_object($ress)) {
		echo "<option value='" . $row->id . "'>" . $row->mtrl_nm . "</option>";
	}
}
}
?>
<?php
if (isset($_POST['mtrl_id'])) {
	$project_type = $_POST['ptype'];
	$mid = $_POST['mtrl_id'];
	if ($project_type == 5) {
		$m_qry = mysqli_query($con, "SELECT `UOM` FROM `aset_item_creation` WHERE `prj_matid`=" . $mid);
		$m_ftch = mysqli_fetch_object($m_qry);
		echo $m_ftch->UOM;
	} else {
		$m_qry = mysqli_query($con, "SELECT `uom` FROM `prj_material` WHERE `id`=" . $mid);
		$m_ftch = mysqli_fetch_object($m_qry);
		echo $m_ftch->uom;
	}
}
if (isset($_POST['mtrlId'])) {
	$project_type = $_POST['ptype'];
	$mid = $_POST['mtrlId'];
	if ($project_type == 5) {
		$m_qry = mysqli_query($con, "SELECT `UOM` as uom,`hsn_code` FROM `aset_item_creation` WHERE `prj_matid`=" . $mid);
		//echo $m_ftch->UOM;
	} else {
		$m_qry = mysqli_query($con, "SELECT `uom`,`hsn_code` FROM `prj_material` WHERE `id`=" . $mid);
		//echo $m_ftch->uom;
	}
	$m_ftch = mysqli_fetch_object($m_qry);
	echo  json_encode(array('uom' => $m_ftch->uom, 'hsn' => $m_ftch->hsn_code));
}
if (isset($_POST['prjid'])) {
	$project_id = $_POST['prjid'];
	$prptype = $_POST['prptype'];
	if ($prptype == 1) {
		$project_type = 'EPC';
	}
	if ($prptype == 2) {
		$project_type = '';
	}
	if ($prptype == 3) {
		$project_type = 'CMC';
	}
	if ($prptype == 4) {
		$project_type = 'RESCOCMC';
	}
	if ($prptype == 5) {
		$project_type = 'RESCOCMC';
	}
	if ($prptype == 6) {
		$project_type = 'Office';
	}

	$sqlp = "SELECT * FROM `prj_requisition` WHERE  status= '1' AND `project_name` = '$project_id' AND project_type = '$project_type' ORDER BY `reqno` ASC  ";
	$resp = mysqli_query($con, $sqlp); ?>
	<option value="">--Select--</option>
	<?php
	while ($row = mysqli_fetch_object($resp)) {
		echo "<option value='" . $row->id . "'>" . $row->reqno . "</option>";
	}
}
if (isset($_POST['prno'])) {
	$project_id = $_POST['prjid'];
	$prno = $_POST['prno'];
// foreach($totprno as $prno){
	 $sqlp = "SELECT x.*,y.material_name FROM `prj_requisition_bom` x, `prj_material` y WHERE  x.status= '1' AND x.`reqno` = '$prno' AND x.`material_name` = y.`id` ORDER BY y.`material_name` ASC  ";
	$resp = mysqli_query($con, $sqlp); ?>
	<option value="">Select Sub Project Name</option>
	<?php
	while ($row = mysqli_fetch_object($resp)) {
		echo "<option value='" . $row->id . "'>" . $row->material_name . "</option>";
	}
}
// }
?>