<?php include("../../config.php"); ?>
<?php
	if(isset($_POST['spjd'])) { 
		$pjd = $_POST['pjd'];
		$spjd = $_POST['spjd'];
		$did = $_POST['did'];
		$bid = $_POST['bid'];
		$gid = $_POST['gid'];
		$vid = $_POST['vid'];
		$habitat = $_POST['habitat'];
		$sub_work = $_POST['sub_work'];
		$vendor_name = $_POST['vendor_name'];
		$jo_no = $_POST['jo_no'];
 ?>
		

<?php



$sql = mysqli_query($con,"SELECT old_jono From prj_joborder_req where jon='$jo_no' and vendor='$vendor_name'");

$old_jo = mysqli_fetch_object($sql);

$get_jono = $old_jo->old_jono;

$get_sql = mysqli_query($con,"SELECT vendor From prj_joborder_req where jon='$get_jono' ");

$get_res = mysqli_fetch_object($get_sql);

$get_ven = $get_res->vendor;





$sqllb = mysqli_query($con,"SELECT SUM(x.`work_percent`) as wpcnt FROM `prj_dpr_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`did`='$did' AND x.`bid`='$bid' AND x.`gid`='$gid'AND x.`vid`='$vid'AND x.`habitat`='$habitat'AND x.`sub_work`='$sub_work'AND x.`vendor_name`='$get_ven' AND x.`jo_no`='$get_jono' AND x.`unique_id` = y.`unique_id` AND y.`approve` = '0'");


$fetc_wp = mysqli_fetch_object($sqllb);


if(isset($fetc_wp->wpcnt)){
$wpc = $fetc_wp->wpcnt;

}else{

	$wpc=0;
}


$get_query = mysqli_query($con,"SELECT SUM(x.`habi_work_percent`) as wpcnt FROM `prj_dpr_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`did`='$did' AND x.`bid`='$bid' AND x.`gid`='$gid'AND x.`vid`='$vid'AND x.`habitat`='$habitat'AND x.`sub_work`='$sub_work'AND x.`vendor_name`='$vendor_name' AND x.`jo_no`='$jo_no' AND x.`unique_id` = y.`unique_id` AND y.`approve` = '0'");


$fetc = mysqli_fetch_object($get_query);

if(isset($fetc->wpcnt)){

	echo $wpcnt = $fetc->wpcnt+$wpc;

	}
else{


echo $wpcnt =$wpc;


}

//echo $wpc;






?>

		
<?php } ?>



