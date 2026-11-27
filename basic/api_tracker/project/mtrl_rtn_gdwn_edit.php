<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();
$result   =array();

 ?>
 <?php require_once('../../workflownotif.php'); ?>

<?php
if(isset($_POST['user_id'])) // Add query
{
	$reqn = mysqli_query($con,"SELECT pmr_no FROM prj_mtrl_rtrn_gdwn WHERE status = '1' ORDER BY id DESC LIMIT 1 ");
	$count = mysqli_num_rows($reqn);
    if($count >= 1) {
		$ftcr = mysqli_fetch_object($reqn);
		$pmr_no = $ftcr->pmr_no+1;
	}else{
		$pmr_no = 1;
	}
	
	$date_req = date('Y-m-d H:i:s');
	$req_by = $_POST['req_by'];
	$vndr_id = $_POST['vndr_id'];
	$prj_id = $_POST['prj_id'];
	$sp_id = $_POST['sp_id'];
	$bms = $_POST['bms'];
	$godown = $_POST['godown'];
	$vhcl_no = $_POST['vhcl_no'];
	$drvr_nm = $_POST['drvr_nm'];
	$drvr_no = $_POST['drvr_no'];
	$orgn_id = $_POST['orgn_id'];
	$random = date("Ymdhis");
	$created_on = date('Y-m-d H:i:s');
	$prsnid = $_POST['user_id'];


	$query = "INSERT INTO `prj_mtrl_rtrn_gdwn`(`unique_id`, `rspn_by_id`, `pmr_no`, `date_req`, `prj_id`, `sp_id`, `vndr_id`,`orgn_id`, `godown_id`, `vhcl_no`, `drvr_nm`, `drvr_no`, `bms`, `created_on`, `status`) VALUES ('$random','$req_by','$pmr_no','$date_req','$prj_id','$sp_id','$vndr_id','$orgn_id', '$godown','$vhcl_no','$drvr_nm','$drvr_no','$bms','$created_on','1')";

	$sql = mysqli_query($con , $query);
	$getid=mysqli_insert_id($con );

	if ($sql) {
		//Entry to approval history
		$squeryl = mysqli_query($con,"INSERT INTO `prj_mtrl_rtn_gdwn_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','Raised','$prsnid','$created_on','0')");

		$material_list=json_decode($_POST['material_list']);
		$choose_mat = count($material_list);

		for($i=0; $i < $choose_mat ; $i++) { 

	        $mat_id = $material_list[$i]->material_id;
	        $stock_qty = $material_list[$i]->stock_qty;
	        $returned_qty = $material_list[$i]->return_qty;
			$balance_qty = $material_list[$i]->balance_mrg;

			$new_query = "INSERT INTO `prj_mtrl_rtrn_gdwn_dtl` (`mat_id`, `stock_qty`, `returned_qty` , `balance_qty`, `unique_id`) VALUES ('$mat_id', '$stock_qty', '$returned_qty' , '$balance_qty', '$random')"; 
	    	$new_sql = mysqli_query($con, $new_query);

	    	
		}

	}

	if ($sql) {

		$get_appv = mysqli_query($con,"SELECT * FROM prj_inventory where id='$godown'");
       $appvstatus = mysqli_fetch_object($get_appv);
        $apprv_by  = $appvstatus->godown_incharge;

		//WF Notification added
	        $notmsg = "New Material Return to Godown PMR No:". $pmr_no. " and Return date:".$date_req." is pending for approval";
	        sendWfnotification($con,$notmsg,$getid,"Material Return to Godown",$pmr_no,'',$apprv_by,"project/panel/vw_mtrl_gdwn.php",$prsnid);
	        //End Notification

		 $response1['status']='success';
	      $response1['message'] = 'material return to Godown  Update successfull.';
	}
	else{


       $response1['status'] = 'failed';

	 $response1['message'] = 'material return to Godown  Update Failed.';

	}
}
else{


   $response1['status'] = 'failed';

 $response1['message'] = 'Data  not found';

}

 echo json_encode($response1);

?>