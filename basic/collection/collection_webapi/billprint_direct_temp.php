<?php

require_once('../../auth.php');

require_once('../../config.php');



// echo "<pre>";print_r($_POST);exit;

$sessionid = $_SESSION['ERP_SESS_ID'];

$project_id = $_POST['project_id'];

$subproject_id = $_POST['subproject_id'];

$bill_against = $_POST['bill_against'];

$bill_from = $_POST['billing_frm'];

$bill_type = $_POST['bill_type'];



if ( $_POST['uniq_id_further'] !='' ) {
    $temp_row_id = $_POST['temp_row_id'];
	$unique = $_POST['uniq_id_further'];
    if($temp_row_id==""){
    $get_temp_data = mysqli_query($con,"SELECT * FROM  prj_amt_details_temp WHERE unique_id='".$unique."' ");
        if(mysqli_num_rows($get_temp_data)>0){
            if($bill_against!=3){
            $del_temp_data = mysqli_query($con,"DELETE FROM `prj_amt_details_temp` WHERE unique_id='".$unique."' AND bill_against='$bill_against'");
            }else{
            $del_temp_trial = mysqli_query($con,"DELETE FROM `prj_amt_trial_details_temp` WHERE unique_id='".$unique."' AND bill_against='$bill_against'");
            }
        }
    }
    else{
        if($bill_against!=3){
            if($bill_type=="PI"){
            $del_temp_data = mysqli_query($con,"UPDATE `prj_amt_details` SET `status`='1' WHERE id='".$temp_row_id."' AND bill_against='$bill_against'");
            $del_per_data = mysqli_query($con,"UPDATE `prj_amt_details_per` SET `status`='1' WHERE id='".$temp_row_id."' AND bill_against='$bill_against'");
            }else{
            $del_temp_data = mysqli_query($con,"UPDATE `prj_amt_details_ei` SET `status`='1' WHERE id='".$temp_row_id."' AND bill_against='$bill_against'"); 
            }
        }else{
            if($bill_type=="PI"){
            $del_temp_trial = mysqli_query($con,"UPDATE `prj_amt_trial_details` SET `status`='1'  WHERE id='".$temp_row_id."' AND bill_against='$bill_against'");
            $del_per_trial = mysqli_query($con,"UPDATE `prj_amt_trial_details` SET `status`='1'  WHERE id='".$temp_row_id."' AND bill_against='$bill_against'");
            }else{
            $del_temp_trial = mysqli_query($con,"UPDATE `prj_amt_trial_details_ei` SET `status`='1'  WHERE id='".$temp_row_id."' AND bill_against='$bill_against'");
            }
        }
    }
}else{
    $del_temp_data = mysqli_query($con,"DELETE FROM `prj_amt_details_temp`");
    $del_temp_trial = mysqli_query($con,"DELETE FROM `prj_amt_trial_details_temp`");
	$unique = date("YmdHis");

}



if ( ($bill_against == '1' || $bill_against == '2') && isset($_POST['checked_BM']) ) {



	foreach ( $_POST['checked_BM'] as $key => $checked_BM_value ) {

		//$BM_id = $checked_BM_value['BM_id'];

		$BM_desc = addslashes(html_entity_decode($checked_BM_value['BM_desc']));

		$BM_total_unit = $checked_BM_value['BM_total_unit'];

        $BM_uom = $checked_BM_value['BM_uom'];

		$BM_rate = $checked_BM_value['BM_rate'];

        if($checked_BM_value['BM_igst']!=0){
		$BM_igst = $checked_BM_value['BM_igst'];
        }else{
        $BM_igst=0;
        }
        if($checked_BM_value['BM_cgst']!=0){
		$BM_cgst = $checked_BM_value['BM_cgst'];
        }else{
        $BM_cgst=0;
        }

        if($checked_BM_value['BM_sgst']!=0){
        $BM_sgst = $checked_BM_value['BM_sgst'];
        }else{
        $BM_sgst=0;
        }
		

		$BM_gst_val = $checked_BM_value['BM_gst_val'];

		$BM_amount = $checked_BM_value['BM_amount'];

		$basic_percent = $checked_BM_value['basic_percent'];

        if($temp_row_id==""){

		$collec_amt_temp = mysqli_query($con,"INSERT INTO prj_amt_details_temp(unique_id, bms_desc, total_unit, uom, rate, igst, cgst, sgst, gst_val, amount, basic_percent, project_id, sub_proj_id, bill_against, billing_from,created_by) VALUES('".$unique."', '".$BM_desc."', '".$BM_total_unit."', '".$BM_uom."', '".$BM_rate."', '".$BM_igst."', '".$BM_cgst."', '".$BM_sgst."', '".$BM_gst_val."', '".$BM_amount."', '".$basic_percent."', '".$project_id."', '".$subproject_id."', '".$bill_against."', '".$bill_from."', '".$sessionid."' )");
        }else{
            $exist_sql=mysqli_query($con,"SELECT * FROM prj_amt_details_temp WHERE edit_id='$temp_row_id'");
            if(mysqli_num_rows($exist_sql)>0){
                $del_temp_data = mysqli_query($con,"DELETE FROM `prj_amt_details_temp` WHERE edit_id='$temp_row_id'");
            }
            $collec_amt_temp = mysqli_query($con,"INSERT INTO prj_amt_details_temp(unique_id, bms_desc, total_unit, uom, rate, igst, cgst, sgst, gst_val, amount, basic_percent, project_id, sub_proj_id, bill_against, billing_from,created_by,edit_id) VALUES('".$unique."', '".$BM_desc."', '".$BM_total_unit."', '".$BM_uom."', '".$BM_rate."', '".$BM_igst."', '".$BM_cgst."', '".$BM_sgst."', '".$BM_gst_val."', '".$BM_amount."', '".$basic_percent."', '".$project_id."', '".$subproject_id."', '".$bill_against."', '".$bill_from."', '".$sessionid."','".$temp_row_id."' )");

        }

	}






	if ( $collec_amt_temp ) {

		echo json_encode($unique);

	}else{

		echo json_encode(2);

	}

}



if ( $bill_against == '3') {

    foreach ( $_POST['checked_BM'] as $key => $checked_BM_value ) {

        $BM_desc = addslashes(html_entity_decode($checked_BM_value['BM_desc']));

		$BM_total_unit = $checked_BM_value['BM_total_unit'];

		$BM_rate = $checked_BM_value['BM_rate'];

        $BM_uom = $checked_BM_value['BM_uom'];

        if($checked_BM_value['BM_igst']!=0){
		$BM_igst = $checked_BM_value['BM_igst'];
        }else{
        $BM_igst=0;
        }
        if($checked_BM_value['BM_cgst']!=0){
		$BM_cgst = $checked_BM_value['BM_cgst'];
        }else{
        $BM_cgst=0;
        }

        if($checked_BM_value['BM_sgst']!=0){
        $BM_sgst = $checked_BM_value['BM_sgst'];
        }else{
        $BM_sgst=0;
        }
		

		$BM_gst_val = $checked_BM_value['BM_gst_val'];

		$BM_amount = $checked_BM_value['BM_amount'];

		$basic_percent = $checked_BM_value['basic_percent'];

        if($temp_row_id==""){
 		$trial_temp = mysqli_query($con,"INSERT INTO prj_amt_trial_details_temp(unique_id, trial_desc, total_unit, uom, rate, igst, cgst, sgst, gst_val, amount, basic_raise_prcnt, project_id, sub_proj_id, bill_against, billing_from, created_by) VALUES('".$unique."', '".$BM_desc."', '".$BM_total_unit."', '".$BM_uom."', '".$BM_rate."', '".$BM_igst."', '".$BM_cgst."', '".$BM_sgst."', '".$BM_gst_val."', '".$BM_amount."', '".$basic_percent."', '".$project_id."', '".$subproject_id."', '".$bill_against."', '".$bill_from."', '".$sessionid."')");
        }else{
            $exist_sql=mysqli_query($con,"SELECT * FROM prj_amt_trial_details_temp WHERE edit_id='$temp_row_id'");
            if(mysqli_num_rows($exist_sql)>0){
                $del_temp_data = mysqli_query($con,"DELETE FROM `prj_amt_trial_details_temp` WHERE edit_id='$temp_row_id'");
            }
            $trial_temp = mysqli_query($con,"INSERT INTO prj_amt_trial_details_temp(unique_id, trial_desc, total_unit, uom, rate, igst, cgst, sgst, gst_val, amount, basic_raise_prcnt, project_id, sub_proj_id, bill_against, billing_from, created_by,edit_id) VALUES('".$unique."', '".$BM_desc."', '".$BM_total_unit."', '".$BM_uom."', '".$BM_rate."', '".$BM_igst."', '".$BM_cgst."', '".$BM_sgst."', '".$BM_gst_val."', '".$BM_amount."', '".$basic_percent."', '".$project_id."', '".$subproject_id."', '".$bill_against."', '".$bill_from."', '".$sessionid."','".$temp_row_id."')");
        }

 	}



 	if ( $trial_temp ) {

 		echo json_encode($unique);

 	}else{

 		echo json_encode(2);

 	}

}

?>



