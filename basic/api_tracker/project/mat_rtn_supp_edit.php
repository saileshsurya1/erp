<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();
$result   =array();

 ?>
 <?php require_once('../../workflownotif.php'); ?>


<?php
$prsnid = $_POST['user_id'];
if(isset($_POST['user_id'])) // Add query
{
	$reqn = mysqli_query($con,"SELECT smrn_no FROM prj_mtrl_rtrn_splr WHERE status = '1' ORDER BY id DESC LIMIT 1 ");
	$count = mysqli_num_rows($reqn);
    if($count >= 1) {
		$ftcr = mysqli_fetch_object($reqn);
		$smrn_no = $ftcr->smrn_no+1;
	}else{
		$smrn_no = 1;
	}
	
	$random = date("Ymdhis");
	$suplr_id = $_POST['suplr_id'];
	$no_bags = mysqli_real_escape_string($con,$_POST['no_bags']);
	$trns_id = $_POST['trns_id'];
	$mode = $_POST['mode'];
	$gdwn_id = $_POST['gdwn_id'];
	$vhcl = mysqli_real_escape_string($con,$_POST['vhcl']);
	$cnsgn_no = mysqli_real_escape_string($con,$_POST['cnsgn_no']);
	$dsptch_frm = mysqli_real_escape_string($con,$_POST['dsptch_frm']);
	$req_date = $_POST['req_date'];
	$dsptch_frm_cntct = $_POST['dsptch_frm_cntct'];
	$dsptch_to = mysqli_real_escape_string($con,$_POST['dsptch_to']);
	$arrvl_date = $_POST['arrvl_date'];
	$dsptch_to_cntct = $_POST['dsptch_to_cntct'];
	$frght_amnt = $_POST['frght_amnt'];
	$frght_type = $_POST['frght_type'];
	$advnc_amnt = $_POST['advnc_amnt'];
	$final_amnt = $_POST['final_amnt'];
	$arrvl_last_date = $_POST['arrvl_last_date'];
	$trns_status = mysqli_real_escape_string($con,$_POST['trns_status']);
	$created_on = date('Y-m-d H:i:s');
	$created_by = $_POST['user_id'];
	$orgn_id = $_POST['orgn_id'];

	$query = "INSERT INTO `prj_mtrl_rtrn_splr`(`smrn_no`, `unique_id`, `suplr_id`, `no_bags`, `trns_id`, `mode`, `gdwn_id`,`orgn_id`, `vhcl`, `cnsgn_no`, `dsptch_frm`, `req_date`, `dsptch_frm_cntct`, `dsptch_to`, `arrvl_date`, `dsptch_to_cntct`, `frght_amnt`, `frght_type`, `advnc_amnt`, `final_amnt`, `arrvl_last_date`, `trns_status`, `arvl_flag`, `created_on`, `status`, `created_by`) VALUES ('$smrn_no','$random','$suplr_id','$no_bags','$trns_id','$mode','$gdwn_id','$orgn_id', '$vhcl','$cnsgn_no','$dsptch_frm','$req_date','$dsptch_frm_cntct','$dsptch_to','$arrvl_date','$dsptch_to_cntct','$frght_amnt','$frght_type','$advnc_amnt','$final_amnt','$arrvl_last_date','$trns_status','0','$created_on','1','$created_by')";

	$sql = mysqli_query($con , $query);
	$getid=mysqli_insert_id($con );

	if ($sql) {
		//Entry to approval history
		$squeryl = mysqli_query($con,"INSERT INTO `prj_mtrl_rtrn_splr_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','Raised','$created_by','$created_on','0')");

		$material_list=json_decode($_POST['material_list']);
		$invc = count($material_list);

		for($i=0; $i < $invc ; $i++) { 

			$invc_no = mysqli_real_escape_string($con,$material_list[$i]->invoiceNumber);
	        $material_name = $material_list[$i]->material_id;
	        $uom = $material_list[$i]->uom;
	        $invc_qty = $material_list[$i]->inv_qty;
			$rtrn_qty = $material_list[$i]->return_qty;

			$new_query = "INSERT INTO `prj_suplr_rtrn_dtls`(`unique_id`, `invc_no`, `material_name`, `uom`, `invc_qty`, `rtrn_qty`) VALUES ('$random','$invc_no','$material_name','$uom','$invc_qty','$rtrn_qty')"; 
	    	$new_sql = mysqli_query($con, $new_query);

	    	$new_sql_del = mysqli_query($con, "DELETE FROM `prj_suplr_mat_temp` WHERE unique_id='$random'");


	    	
		}

	}

	if ($sql) {

		$entryemp=[];
	  $get_appv = mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y , hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='10' AND z.`loc_type`='office'  UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='10' AND z.`loc_type`='office')");
	   while($appvstatus = mysqli_fetch_object($get_appv))
	   {
	    $rcvd_by  = $appvstatus->empID;
	    $entryemp[]=$rcvd_by;
	   }
	   $apprv_by=implode(',', $entryemp);

			//WF Notification added
	        $notmsg = "New Material Return to Supplier SMRN No:". $smrn_no. " and Return date:".$req_date." is pending for approval";
	        sendWfnotification($con,$notmsg,$getid,"Material Return to Supplier",$smrn_no,'',$apprv_by,"project/panel/vw_mtrl_rtrn.php",$prsnid);
	        //End Notification

	        $response1['status']='success';
	        $response1['message'] = 'material return to Supplier  update successfull.';
	}
	else{


       $response1['status'] = 'failed';

	 $response1['message'] = 'material return to Supplier  update Failed.';

	}
					

}
else{


   $response1['status'] = 'failed';

 $response1['message'] = 'Data  not found';

}
 echo json_encode($response1);

?>