<?php include("../../config.php"); ?>
<?php
	if(isset($_POST['spjd'])) { 
		$pjd = $_POST['pjd'];
		$spjd = $_POST['spjd'];
		$sub_work = $_POST['sub_work'];
		$jo_no = $_POST['jo_no'];
 ?>
		

<?php

$vendorid="SELECT prj_vendor.vendor_name,prj_vendor.id as vendorid,prj_joborder_req_dtls.bm FROM prj_joborder_req
									  LEFT JOIN prj_joborder_req_dtls ON prj_joborder_req_dtls.uniqcode = prj_joborder_req.uniqval 
									  LEFT JOIN prj_vendor ON prj_vendor.id = prj_joborder_req.vendor 
									  WHERE prj_joborder_req.proj_id= '$pjd' AND prj_joborder_req_dtls.bm='$sub_work' AND prj_joborder_req.jon='$jo_no'";
$resb = mysqli_query($con,$vendorid);
$rowb = mysqli_fetch_object($resb);
$vendid=$rowb->vendorid;

$sql = mysqli_query($con,"SELECT old_jono From prj_joborder_req where jon='$jo_no' and vendor='$vendid'");

$old_jo = mysqli_fetch_object($sql);

$get_jono = $old_jo->old_jono;

$get_sql = mysqli_query($con,"SELECT vendor From prj_joborder_req where jon='$get_jono' ");

$get_res = mysqli_fetch_object($get_sql);

$get_ven = $get_res->vendor;



$get_query = mysqli_query($con,"SELECT SUM(x.`habi_work_percent`) as wpcnt FROM `prj_dpr_subwork` x, `prj_adj_job_dpr_work` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`sub_work`='$sub_work'AND x.`vendor_name`='$vendid' AND x.`jo_no`='$get_jono' AND x.`unique_id` = y.`unique_id` AND y.`status`!= '6'");


$fetc = mysqli_fetch_object($get_query);

if(isset($fetc->wpcnt)){

	echo $wpc = $fetc->wpcnt;

	}
else{

$sqllb = mysqli_query($con,"SELECT SUM(x.`work_percent`) as wpcnt FROM `prj_dpr_subwork` x, `prj_adj_job_dpr_work` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`sub_work`='$sub_work'AND x.`vendor_name`='$vendid' AND x.`jo_no`='$get_jono' AND x.`unique_id` = y.`unique_id` AND y.`status`!= '6'");


$fetc_wp = mysqli_fetch_object($sqllb);


echo $wpc = $fetc_wp->wpcnt;


}

//echo $wpc;






?>

		
<?php } ?>



