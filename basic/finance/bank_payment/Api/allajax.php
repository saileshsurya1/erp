<?php 
require_once('../config.php');

	if($organisation != '' && $parameter == 'togetbank'){
		$eq = "SELECT * FROM `fin_bank` WHERE `orgname`=".$organisation."";
		$efq = mysqli_query($con, $eq);
		$numrows =mysqli_num_rows($efq);
		if($numrows > 0 ){
		echo '<option value="">--Select--</option>';
		while ($getsprj = mysqli_fetch_object($efq))
			{
				echo '<option value="'. $getsprj->nickname . '">' . $getsprj->nickname .'</option>';
			}
		} else{
			echo '1';//result not found
		}
	}
	
?>