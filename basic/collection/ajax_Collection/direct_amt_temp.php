<?php

require_once('../../auth.php');

require_once('../../config.php');

// echo "<pre>"; print_r($_POST); 
$sessionid = $_SESSION['ERP_SESS_ID'];

$project_id = $_POST['prj_id'];
$subproj_id = $_POST['subprj_id'];
$type_temp = $_POST['type_temp'];

//$bill_from = $_POST['bill_frm_id'];


if ( $type_temp=='new_temp' ) {

	$get_temp_data = mysqli_query($con,"SELECT * FROM  prj_amt_details_temp WHERE unique_id='".$_POST['uniq_id']."' ");
	$get_temp_trial = mysqli_query($con,"SELECT * FROM  prj_amt_trial_details_temp WHERE unique_id='".$_POST['uniq_id']."' "); 

    if ( $get_temp_data->num_rows>0 || $get_temp_trial->num_rows>0 ) {
        echo json_encode(1);
    }
	else
	{
		echo json_encode(2);
	}
}
?>