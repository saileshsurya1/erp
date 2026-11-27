 <?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['m_id']))
{
	$id = $_POST['m_id'];
	$material = mysqli_query($con,"SELECT * FROM `resco_prj_material` WHERE `id`='$id'");

	$material_details = mysqli_fetch_object($material);
	//echo $material_details->qty;
	echo $material_details->totl_cpty;
                               
}
if(isset($_POST['l_mat']))
{
	$id = $_POST['l_mat'];
	$current_date = $_POST['c_d'];
	$next_date = $_POST['n_d'];
	
	$unique = $_POST['u_id'];
	$material = mysqli_query($con,"SELECT x.*, SUM(y.comp_qty) as total_comp_qty FROM resco_prj_material x,  resco_cleaning_followup y WHERE x.id = y.material AND y.material = '$id' AND  y.unique_id ='$unique' AND y.follow_date BETWEEN '$current_date' AND '$next_date' AND y.status ='1'");
	
	
	if(mysqli_num_rows($material)>0)
	{
		
		$total_pend = mysqli_fetch_object($material);
		//$total_qty = $total_pend->qty;
		$total_qty = $total_pend->totl_cpty; 
		$total_comp = $total_pend->total_comp_qty; 
		if($total_comp != '')
		{
		 	// echo"2";
			echo $total_qty-$total_comp;

		}

	 else
	 {
	 	$qty = mysqli_query($con,"SELECT * FROM `resco_prj_material` WHERE `id`='$id'");
	$material_details = mysqli_fetch_object($qty);
	echo $material_details->totl_cpty;
	 	// echo $total_pend->qty;
	//echo $material_details->qty;
	 }
	}
	else
	{
		$qty = mysqli_query($con,"SELECT * FROM `resco_prj_material` WHERE `id`='$id'");
		$material_details = mysqli_fetch_object($qty);
		//echo $material_details->qty;
		echo $material_details->totl_cpty;
	}
                               
}
?>