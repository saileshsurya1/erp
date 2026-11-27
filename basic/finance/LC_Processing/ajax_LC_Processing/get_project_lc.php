<?php
require_once('../../../auth.php');
require_once('../../../config.php');

$get_project_arr = array();

$org = $_REQUEST['org'];
$purpose = $_REQUEST['purpose'];

//for edit part
if ($_REQUEST['rcrdid'] != '') {
	$query = mysqli_query($con, "SELECT pr_id,spr_id FROM `fin_lcr` WHERE status='1' AND id='" . $_REQUEST['rcrdid'] . "' ");
	$fetch_data = mysqli_fetch_object($query);
	$pr_id = $fetch_data->pr_id;
	$spr_id = $fetch_data->spr_id;
}

if ($purpose == "Supplier") {

	$sql_fetchs = mysqli_query($con, "SELECT x.`prj_id`, y.`pname`, y.`id` as pid FROM `prj_po_order` x, `prj_project` y WHERE x.`prj_id`=y.`id` AND x.`org_id`='$org' GROUP BY y.`pname`");
} else if ($purpose == "Vendor") {

	$sql_fetchs = mysqli_query($con, "SELECT x.`proj_id`, y.`pname`, y.`id` as pid FROM `prj_joborder_req` x, `prj_project` y WHERE x.`proj_id`=y.`id` AND x.`orgn`='$org' GROUP BY y.`pname`");
}


if ($sql_fetchs->num_rows > 0) {
	while ($rowm = mysqli_fetch_object($sql_fetchs)) {
		$pjid = $rowm->pid;
		$pname = $rowm->pname;

		if ($_REQUEST['rcrdid'] != '') {
			$select = ($pjid == $pr_id) ? 'selected' : '';
		} else {
			$select = '';
		}

		$get_project_arr[] = array(
			"opt_val" => $pjid,
			"select_option" => $select,
			"opt_name" => $pname,
		);
	}
} else {
	$get_project_arr[] = array(
		"opt_val" => '',
		"select_option" => '',
		"opt_name" => "NO DATA FOUND",
	);
}
echo json_encode($get_project_arr);
