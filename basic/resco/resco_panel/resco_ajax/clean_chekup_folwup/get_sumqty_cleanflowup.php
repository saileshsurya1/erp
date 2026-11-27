<?php 
require_once('../../../../auth.php');
require_once('../../../../config.php');
?>
	<?php

	if(isset($_POST['m_id']))
	{
		$m_id = $_POST['m_id'];
		$unique_id = $_POST['unique_id'];
		$current_date = $_POST['current_date'];
		$next_date = $_POST['next_date'];
		
		$material = mysqli_query($con,"SELECT * FROM resco_cleaning_followup WHERE material = '$m_id' AND unique_id ='$unique_id' AND follow_date BETWEEN '$current_date' AND '$next_date' AND status ='1' ORDER BY id DESC");
		//echo "SELECT * FROM resco_cleaning_followup WHERE material = '$m_id' AND unique_id ='$unique_id' AND follow_date BETWEEN '$current_date' AND '$next_date' AND status ='1' ORDER BY id DESC";
		if(mysqli_num_rows($material) >0){
			$fetch = mysqli_fetch_object($material);
		    if($fetch->totl_sum_qty !=''){
		    	echo $sum_comqty = $fetch->comp_qty+$fetch->totl_sum_qty;

		    }
		}
	    else{
	    	echo $sum_comqty = '0';
	    }
		

	}
	?>