<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../functions.php');
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth)){    


    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $resp_prsn_id       = $data->user_id;
    $resp_prsn_code     = $data->resp_prsn_code;

    $mtrli = mysqli_query($con,"SELECT min_no FROM prj_mtrl_issue WHERE status = '1' ORDER BY id DESC ");
		$ftmi = mysqli_fetch_object($mtrli);
		if(isset($ftmi->min_no)){
			$min_no = $ftmi->min_no+1;
		}else{
			$min_no = '1';
		}
    $min_no             = $min_no;
    $prj_id             = $data->prj_id;
    $sp_id              = $data->sp_id;
    $req_date           = $data->req_date; 
    $vndr_nm            = $data->vendor_id; 
    $rcvd_by            = $data->rcvd_by; 
    $godown             = $data->gdwn_id; 
    $vhcl_no            = $data->vhcl_no; 
    $drvr_nm            = $data->drvr_nm; 
    $drvr_nmbr          = $data->drvr_nmbr; 
    $orgn_id            = $data->orgn_id; 
    $to_orgn_id         = $data->to_orgn_id; 
    $bms_id             = $data->bms_id; 
    $prsnid             = $data->user_id; 
    $reqnos             = $data->req_no; 

    $created_on         = date('Y-m-d h:i:s');
    $random             = date("Ymdhis");
    $matdetails_list    = $data->matdetails_list;
    $fromprj_id         = $data->from_prj_id; 
    $fromsubprj_id      = $data->from_sp_id; 


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        //  `main_sitereports` Table Insert
		 $query = "INSERT INTO `prj_mtrl_issue` (`unique_id`, `resp_prsn_id`, `resp_prsn_code`, `min_no`, `prj_id`, `sp_id`, `req_date`, `vndr_nm`, `rcvd_by`, `godown`, `vhcl_no`, `orgn_id`,`bms_id`,`drvr_nm`, `drvr_nmbr`, `created_on`, `status`) VALUES ('$random', '$resp_prsn_id', '$resp_prsn_code', '$min_no', '$prj_id', '$sp_id', '$req_date', '$vndr_nm', '$rcvd_by', '$godown', '$vhcl_no','$orgn_id','$bms_id', '$drvr_nm', '$drvr_nmbr', '$created_on', '1')";
		$sql = mysqli_query($con , $query);
		$getid=mysqli_insert_id($con );

        if ($sql) {
			$squeryl = mysqli_query($con,"INSERT INTO `prj_mtrl_issue_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','Raised','$prsnid','$created_on','0')");

            $sub = count($matdetails_list);
		    for($j=0;$j<$sub;$j++){
                $matid = $matdetails_list[$j]->material_id;
                $stock_godown = $matdetails_list[$j]->stock_godown;
                $reqd_qty = $matdetails_list[$j]->reqd_qty;
                $issued_qty = $matdetails_list[$j]->issued_qty;
                
                
                $new_query = "INSERT INTO `prj_mtrl_issue_details` (`unique_id`, `reqno`, `matid` , `stock_godown`, `reqd_qty`, `issued_qty`) VALUES ('$random', '$reqnos', '$matid' , '$stock_godown', '$reqd_qty', '$issued_qty')";
                $new_sql = mysqli_query($con, $new_query);
                
                
                   
        //FOR NEW STORE TRANSUCTION TABLE
        
            $url= $_SERVER['HTTP_HOST'];    
              $url.= $_SERVER['REQUEST_URI'];   
              $createdBy = $_SESSION['ERP_SESS_ID'];
              //$data = json_decode($bodydata);
              $transacDate = date('Y-m-d');
              $createdAt = date("Y-m-d h:i:sa");
              
              $toorgn_id = $to_orgn_id;
              $fromorgn_id = $orgn_id;
        
               $sql = "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, 
              `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withBMS`, `transac_withOrganisation`, `transac_store`, 
              `transac_organisation`, `transac_project`, `transac_subProject`, `transac_BMS`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`, 
              `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`) 
              VALUES ('$matid','$transacDate','0','$issued_qty','$vndr_nm','Vendor','$prj_id','$sp_id','$bms_id','$toorgn_id','$godown','$fromorgn_id','$fromprj_id','$fromsubprj_id','$bms_id','$random','Material Issued to Vendor',
              '$createdBy','$prsnid','$createdBy','$createdAt','".$url."')";
              
              
              
              $stmt = mysqli_query($con, $sql);
              
              
              //ALTER VENDOR TRANSACTION
                
               $sql = "INSERT INTO `prj_vendor_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, 
              `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withBMS`, `transac_withOrganisation`, `transac_store`, 
              `transac_organisation`, `transac_project`, `transac_subProject`, `transac_BMS`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`, 
              `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`) 
              VALUES ('$matid','$transacDate','$issued_qty','0','$godown','Godown','$fromprj_id','$fromsubprj_id','$bms_id','$toorgn_id','$vndr_nm','$fromorgn_id','$prj_id','$sp_id','$bms_id','$random','Material Issued to Vendor',
              '$createdBy','$prsnid','$createdBy','$createdAt','".$url."')";
              
              $stmt = mysqli_query($con, $sql);
      
            //FOR NEW STORE TRANSUCTION TABLE

            }

        }



        $result['status'] = "200";
        $result['message'] = "Successfully Submitted.";
        //$result['query'] = $query;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Data not Submitted! Please Try Again.";    
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>