<?php

include("../../config.php");

$chk_cnt = count($_POST['choose_mat']);

$unq = $_POST['unqt'];
$prj_id = $_POST['prj_id'];
$site_name = $_POST['site_name'];
$sub_work = $_POST['sub_work'];
$created_on = date('Y-m-d H:i:s');

for($i = 0; $i < $chk_cnt;  $i++)
  {
  	$cnt_mat = $_POST['choose_mat'][$i];
	$material_name = $_POST["mtrl_name$cnt_mat"];
	$uom = $_POST["uomt$cnt_mat"];

	$sql = mysqli_query($con,"INSERT INTO `prj_req_temp`(`unique_id`, `material_id`, `uom`, `project_id`, `sub_work`, `site_name`,`created_on`) VALUES ('$unq','$material_name','$uom','$prj_id','$sub_work','$site_name','$created_on')");
	//echo "INSERT INTO `prj_req_temp`(`unique_id`, `material_id`, `uom`, `project_id`, `sub_work`, `site_name`,`created_on`) VALUES ('$unq','$material_name','$uom','$prj_id','$sub_work','$site_name','$created_on')";
	}
?>