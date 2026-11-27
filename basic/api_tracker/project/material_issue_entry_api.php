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
    $bms_id             = $data->bms_id; 
    $prsnid             = $data->user_id; 
    $reqnos             = $data->req_no; 

    $created_on         = date('Y-m-d h:i:sa');
    $random             = date("Ymdhis");
    $matdetails_list    = $data->matdetails_list;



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

            }

        }
		if ($sql) {

                    	//WF Notification added
                    $proj_nm = getDtls($con,'pname','prj_project','id',$prj_id);
                    $sub_proj_nm = getDtls($con,'spname','prj_subproject','id',$sp_id);
                    $notmsg = "New Material Issued For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm."  MIN No:". $min_no. " and Issued date:".$req_date." Issued by:".$_SESSION['ERP_SESS_FULLNAME']." is pending for approval";
                    sendWfnotification($con,$notmsg,$getid,"Material Issued",$min_no,'',$rcvd_by,"project/panel/mtrl_issue_dtls.php",$prsnid);
                    //End Notification

                    $msg="Material Issued Successfully.";	
                    $history="-2";
		}


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        //$result['query'] = $query;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>