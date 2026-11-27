<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../functions.php');
date_default_timezone_set("Asia/Calcutta");
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->req_by)){    


    $reqn = mysqli_query($con,"SELECT pmr_no FROM prj_mtrl_rtrn_gdwn WHERE status = '1' ORDER BY id DESC LIMIT 1 ");

	$count = mysqli_num_rows($reqn);

    if($count >= 1) {

		$ftcr = mysqli_fetch_object($reqn);
 
		$pmr_no = $ftcr->pmr_no+1;

	}else{

		$pmr_no = 1;
	}

	

	$date_req       = date('Y-m-d H:i:s');
	$req_by         = $data->req_by;
	$vndr_id        = $data->vndr_id;
	$prj_id         = $data->prj_id;
	$sp_id          = $data->sp_id;
	$bms            = $data->bms;
	$godown         = $data->godown;
	$vhcl_no        = $data->vhcl_no;
	$drvr_nm        = $data->drvr_nm;
	$drvr_no        = $data->drvr_no;
	$orgn_id        = $data->orgn_id;
	$random         = date("Ymdhis");
	$created_on     = date('Y-m-d H:i:s');
	$prsnid         = $data->user_id;
	$remark     = $data->remark ?? '';


	$query = "INSERT INTO `prj_mtrl_rtrn_gdwn`(`unique_id`, `rspn_by_id`, `pmr_no`, `date_req`, `prj_id`, `sp_id`, `vndr_id`,`orgn_id`, `godown_id`, `vhcl_no`, `drvr_nm`, `drvr_no`, `bms`, `created_on`, `status`) VALUES ('$random','$req_by','$pmr_no','$date_req','$prj_id','$sp_id','$vndr_id','$orgn_id', '$godown','$vhcl_no','$drvr_nm','$drvr_no','$bms','$created_on','1')";



	$sql = mysqli_query($con , $query);
	$getid=mysqli_insert_id($con );



	if ($sql) {
		//Entry to approval history
		$squeryl = mysqli_query($con,"INSERT INTO `prj_mtrl_rtn_gdwn_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$remark','$prsnid','$created_on','0')");
		
		$mat_dtls =  $data->materialList;
		    $count = count($mat_dtls);
	
	    if($count >0){
            

		    for($i=0; $i < $count ; $i++) { 

    	
	            $stock_qty = $mat_dtls[$i]->stock;
	            $mat_id = $mat_dtls[$i]->mat_id;
	            $returned_qty = $mat_dtls[$i]->returned_qty;
			    $balance_qty = $mat_dtls[$i]->balance_qty;

			   $new_query = "INSERT INTO `prj_mtrl_rtrn_gdwn_dtl` (`mat_id`, `stock_qty`, `returned_qty` , `balance_qty`, `unique_id`) VALUES ('$mat_id', '$stock_qty', '$returned_qty' , '$balance_qty', '$random')"; 
	    	    
	    	    $new_sql = mysqli_query($con, $new_query);



   			    //FOR NEW STORE TRANSUCTION TABLE

   			

                $url= $_SERVER['HTTP_HOST'];    
                $url.= $_SERVER['REQUEST_URI'];   
                $createdBy = $data->user_id;
                
                //$data = json_decode($bodydata);
                
                $transacDate = date('Y-m-d');
                $createdAt = date("Y-m-d h:i:s");

       

                 $sql = "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, 
                `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withBMS`, `transac_withOrganisation`, `transac_store`, 
                `transac_organisation`, `transac_project`, `transac_subProject`, `transac_BMS`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`, 
                `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`) 
                VALUES ('$mat_id','$transacDate','$returned_qty','0','$vndr_id','Vendor','$prj_id','$sp_id','$bms','$orgn_id','$godown','$orgn_id','$prj_id','$sp_id','$bms','$random','Material Return to Godown',
                '$createdBy','$prsnid','$createdBy','$createdAt','$url')";


                $stmt = mysqli_query($con, $sql);

              
                //ALTER VENDOR TRANSACTION


                $sql = "INSERT INTO `prj_vendor_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, 
                `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withBMS`, `transac_withOrganisation`, `transac_store`, 
                `transac_organisation`, `transac_project`, `transac_subProject`, `transac_BMS`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`, 
                `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`) 
                VALUES ('$mat_id','$transacDate','0','$returned_qty','$godown','Godown','$prj_id','$sp_id','$bms','$orgn_id','$vndr_id','$orgn_id','$prj_id','$sp_id','$bms','$random','Material Return to Godown',
                '$createdBy','$prsnid','$createdBy','$createdAt','$url')";

                $stmt = mysqli_query($con, $sql);

                //FOR NEW STORE TRANSUCTION TABLE

		    }


	    }
    }


    $result['status'] = "200";
    $result['message'] = "Credential Matched.";

    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>