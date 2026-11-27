<?php 
require_once('../auth.php');
include("../config.php"); ?>

<?php
	if(isset($_POST['customer'])) {
		$customer = $_POST['customer'];
	  	$sql = "SELECT x.*, y.sname FROM `fin_customers` as x LEFT JOIN prj_state as y on x.bilstate = y.id WHERE x.`status` = '1' AND x.`cust_status`='1'  AND x.`id`='$customer'   ";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		echo json_encode(array('address' => $row->biladd,'gstin'=>$row->gstin,'title'=>$row->prmcontnm ,'cell'=>$row->workph,'email'=>$row->cusmail,'shpcountry' => $row->shpcntry,'billcountry' => $row->bilcntry,'shpaddress' => $row->shpadd,'billcity' => $row->bilcity,'shpcity' => $row->shpcity,'billstate' => $row->sname,'shpstate' => $row->shpstate,'billzip' => $row->bilzip,'shpzip' => $row->shpzip,'billphone' => $row->bilphone,'shpphone' => $row->shpphone,'billfax' => $row->bilfax,'shpfax' => $row->shpfax,'gstin' => $row->gstin));
	  
	}

?>