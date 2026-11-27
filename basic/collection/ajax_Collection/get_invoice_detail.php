<?php
require_once('../../auth.php');
require_once('../../config.php');

$invoice_detail=array();

$select_val = $_REQUEST['select_val'];
$bill_type = $_REQUEST['bill_type'];

if ( $bill_type == 'PI' ) 
{
	$billprnt_id = $_REQUEST['bp_id'];
	$unique_id = $_REQUEST['unique_id'];
	$sql = mysqli_query($con,"SELECT * FROM prj_billprint  WHERE id='".$billprnt_id."' ");
}

if ( $bill_type == 'EI' ) 
{
	$ei_id = $_REQUEST['ei_id'];
	$ei_inv_no = $_REQUEST['ei_inv_no'];	
	$sql = mysqli_query($con,"SELECT * FROM prj_billprint_ei  WHERE id='".$ei_id."' ");
}

if($sql->num_rows > 0)
{
	while ( $fetch_sql = mysqli_fetch_object($sql) ) 
	{ 
		if ( $bill_type == 'PI' ) 
		{
			$inv_no = $fetch_sql->inv_no;
			$inv_dte = $fetch_sql->invoice_date;
		}

		if ( $bill_type == 'EI' ) 
		{
			$inv_no = $fetch_sql->EI_inv_no;
			$inv_dte = $fetch_sql->EI_invoice_date;
		}

		$proj_name =  mysqli_query($con,"SELECT * FROM prj_project  WHERE id='".$fetch_sql->project_id."' ");
		$res_proj_name = mysqli_fetch_object($proj_name);

		$subproj_name =  mysqli_query($con,"SELECT * FROM prj_subproject  WHERE id='".$fetch_sql->sp_id."' ");
		$res_subproj_name = mysqli_fetch_object($subproj_name);

 		$invoice_detail[]=array(
 			"inv_no"	=> $inv_no,
 			"inv_date"	=> $inv_dte,
 			"bill_type"	=> $bill_type,
 			"pname"	=> $res_proj_name->pname,
 			"sub_pname"	=> $res_subproj_name->spname,
 			"datay"	=> "1",
 		);

	} 
}
else 
{  
	$invoice_detail[]=array(
		"datay"	=> "0",
 	);
} 
echo json_encode($invoice_detail);
?>

