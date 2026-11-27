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
	} elseif ($project_type == 7) {
		$sqlp = "SELECT  * FROM `prj_project` WHERE `ptype` = 'Corporate'  AND status= '1' ORDER BY `pname` ASC  ";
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
	$subprjid = $_POST['subprj'];
	$project_type = $_POST['ptype'];
	
	?>
	
	<?php
	//foreach($subprj as $subprjid){
	if ($project_type == 4) {
		$sqll = "SELECT  DISTINCT(y.`material_name`)as mtrl_nm,y.`id` FROM `resco_material_add` x,`prj_material` y WHERE x.`project_id` ='$project_ref_id' AND x.`material` = y.`id` AND x.`subproject_id` = '$subprjid' UNION ALL SELECT DISTINCT(a.`material_name`)as mtrl_nm,a.`id` FROM `prj_bill_material` x,`prj_material_info` y, `prj_order` z,`prj_material` a WHERE x.`project_name` = z.`id` AND z.`project_name`  ='$project_ref_id' AND x.`sub_id`  ='$subprjid' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = a.`id` AND z.`id` =y.`project_id` AND x.`status` ='1' AND x.`purchase_status` = '1' ";
		
	} elseif ($project_type == 3) {
	    
		$sqll = "SELECT  DISTINCT(y.`material_name`)as mtrl_nm,y.`id` FROM `main_material_add` x,`prj_material` y WHERE x.`project_id` ='$project_ref_id' AND x.`material` = y.`id` AND x.`subproject_id` = '$subprjid' UNION ALL SELECT DISTINCT(a.`material_name`)as mtrl_nm,a.`id` FROM `prj_bill_material` x,`prj_material_info` y, `prj_order` z,`prj_material` a WHERE x.`project_name` = z.`id` AND z.`project_name`  ='$project_ref_id' AND x.`sub_id`  ='$subprjid' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = a.`id` AND z.`id` =y.`project_id` AND x.`status` ='1' AND x.`purchase_status` = '1'";
		
	} elseif ($project_type == 5) {
		$sqll = "SELECT x.*, x.`prj_matid` as `id`,x.`name`as `mtrl_nm` FROM `aset_item_creation` x WHERE x.`status`='1' ORDER BY x.`name` ASC";
	} elseif ($project_type == 6) {
		$sqll = "SELECT x.*, a.`material_name` as `mtrl_nm`, a.`id` as `id` FROM `prj_ofc_mat` x, `prj_ofc_bom` z, `prj_material` a WHERE z.`prj_id`= $project_ref_id AND z.`sprj_id` = '$subprjid' AND z.`status`='1' AND x.`mat_id` = a.`id` AND x.`unique_id` = z.`unique_id` ";
		
	} elseif ($project_type == 7) {
		
		echo $sqll = "SELECT  y.`material_name` as `mtrl_nm`, y.`id` FROM `order_requirement_product_details` x, `prj_material` y, `materialmanagement_add_material` z, order_requirement_stock a WHERE a.`Unit_Name`= $project_ref_id AND a.`Plant_Name` = '$subprjid' AND a.`id` = x.`Stock_id` AND x.`Material_Name` = z.`id` AND y.`id` = z.`Material_Name` ";
		
	} else {
		$sqll = "SELECT DISTINCT(a.`material_name`)as `mtrl_nm`,a.`id` FROM `prj_bill_material` x,`prj_material_info` y, `prj_order` z,`prj_material` a WHERE x.`project_name` = z.`id` AND z.`project_name`  ='$project_ref_id' AND x.`sub_id`  ='$subprjid' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = a.`id` AND z.`id` =y.`project_id` AND x.`status` ='1' AND x.`purchase_status` = '1'";
		
	}
	$ress = mysqli_query($con, $sqll); ?>
	<option value="">--Select--</option>
<?php

	while ($row = mysqli_fetch_object($ress)) {
		echo "<option value='" . $row->id . "'>" . $row->mtrl_nm . "</option>";
	}
//}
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
	$subprj = $_POST['subprj'];
	if ($prptype == 1) {
		 $resp = mysqli_query($con,"SELECT y.`reqno`,z.`spname` FROM `prj_order` x, `prj_requisition` y,`prj_subproject` z, `prj_req_approval` a WHERE x.`project_name` = '$project_id' AND y.`sp_id` = '$subprj' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND y.`sp_id`=z.`id` AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'EPC' ");
	}
	
	if ($prptype == 3) {
		$resp = mysqli_query($con,"SELECT x.`cmcpr_no` as reqno,y.`spname` FROM `main_pr_req` x,`prj_subproject` y WHERE x.`subprj_id`=y.`id` AND x.`approval`= '2'  AND x.`project_id`=".$project_id." AND x.`subprj_id` = '$subprj'");
	}
	if ($prptype == 4) {
		$resp = mysqli_query($con,"SELECT x.`rescopr_no` as reqno, y.`spname` FROM `resco_pr_req` x,`prj_subproject` y WHERE x.`subprj_id`=y.`id` AND x.`approval`= '1' AND x.`project_id`=".$project_id." AND x.`subprj_id` = '$subprj'");
	}
	if ($prptype == 5) {
		$resp = mysqli_query($con,"SELECT x.`aset_pr_no` as reqno, '' as spname  FROM `aset_pr` x WHERE x.`status`= '1' AND x.`project`=".$project_id);
	}
	if ($prptype == 6) {
	    
		$resp = mysqli_query($con,"SELECT y.`reqno`,z.`spname` FROM  `prj_requisition` y,`prj_subproject` z, `prj_req_approval` a WHERE y.`project_name` = '$project_id' AND y.`sp_id` = '$subprj' AND y.`unique_id` = a.`unique_id` AND z.`id` = y.`sp_id` AND a.`approve` = '1'  AND y.`status` = '1' AND y.`project_type` = 'Office'");
	}
	if ($prptype == 7) {
		$resp = mysqli_query($con,"SELECT y.`Stock_Order_No` as reqno,  z.`spname` FROM  `order_requirement_stock` y, `prj_subproject` z WHERE y.`Unit_Name` = '$project_id' AND y.`Plant_Name` = '$subprj' AND y.`Plant_Name`=z.`id` AND y.`Approve_status` = 'APPROVE'");
	}

	 ?>
	<option value="">--Select--</option>
	<?php
	while ($row = mysqli_fetch_object($resp)) {
		 echo "<option value='" . $row->reqno ."'>" . $row->reqno."    (".$row->spname.")</option>";
	}
}
if (isset($_POST['prno'])) {
	$prptype = $_POST['prptype'];
	$prno = $_POST['prno'];

	if($prptype == 1 || $prptype == 6){

	$resp = mysqli_query($con,"SELECT z.`material_name`,z.`uom`,z.`hsn_code`,z.`id` as matide FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_material` z WHERE x.`reqno` = '$prno' AND x.`unique_id` = y.`unique_id` AND z.`status`='1' AND y.`material_name` = z.`id` GROUP BY y.`material_name`");
	}
	if($prptype == '3'){
		$resp = mysqli_query($con,"SELECT z.`material_name`,z.`uom`,z.`hsn_code`,z.`id` as `matide` FROM  `main_pr_req` x,`main_pr_req_detail` y,`prj_material`z WHERE x.`unique_id` = y.`unique_id` AND x.`cmcpr_no`='$prno' AND y.`material`= z.`id` GROUP BY y.`material` ");
	}
	if($prptype == '4'){
		$resp = mysqli_query($con,"SELECT z.`uom`,z.`hsn_code`,z.`material_name`,z.`id` as `matide` FROM  `resco_pr_req` x,`resco_pr_req_details` y,`prj_material`z WHERE x.`unique_id` = y.`unique_id` AND x.`rescopr_no`='$prno' AND y.`material`= z.`id`  GROUP BY y.`material` ");
	}
	if($prptype == '5'){
		$resp = mysqli_query($con,"SELECT z.`UOM`,z.`hsn`,z.`name` as `material_name`,z.`prj_matid` as `matide` FROM  `aset_pr` x,`aset_pr_detail` y,`aset_item_creation`z WHERE x.`id` = y.`last_id` AND x.`aset_pr_no`='$prno' AND y.`aset_name`= z.`id`  GROUP BY y.`aset_name` ");
	}
    if($prptype == '7'){
        
		$resp = mysqli_query($con,"SELECT x.UOM_Second, x.HSN_Code_Second, y.material_name, z.`Material_Name` as `matide` FROM `order_requirement_product_details` x, `prj_material` y, `materialmanagement_add_material` z, order_requirement_stock a WHERE a.`Stock_Order_No`='$prno' AND a.`id` = x.`Stock_id` AND x.`Material_Name` = z.`id` AND y.`id` = z.`Material_Name`  GROUP BY(x.Material_Name)");
	}
	 
	 ?>
	<option value="">Select Material Name</option>
	<?php
	while ($row = mysqli_fetch_object($resp)) {
		echo "<option value='" . $row->matide . "'>" . $row->material_name . "</option>";
	}
}

?>