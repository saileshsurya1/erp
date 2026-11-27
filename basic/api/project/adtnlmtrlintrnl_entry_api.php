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

     $reqn = mysqli_query($con,"SELECT req_no FROM prj_material_rqst WHERE status = '1' ORDER BY req_no DESC ");
	$ftcr = mysqli_fetch_object($reqn);
	if(isset($ftcr->req_no)){
		$req_no = $ftcr->req_no+1;
	}else{
		$req_no = '1';
	}

    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $date_req           = $data->date_req; 
    $req_by             = $data->req_by; 
    $req_no             = $req_no; 
    $orgn_id            = $data->orgn_id; 
    $vndr_id            = $data->vndr_id; 
    $prj_id             = $data->prj_id; 
    $sp_id              = $data->sp_id; 
    $bms                = $data->bms; 
    $godown             = $data->godown; 
    $prsnid             = $data->user_id; 
    $created_on         = date('Y-m-d H:i:s');
    $random             = date("Ymdhis");
    $matdetails_list    = $data->matdetails_list;



    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        //  `main_sitereports` Table Insert
		$query = "INSERT INTO `prj_material_rqst`(`unique_id`, `req_no`, `date_req`, `req_by`, `orgn_id`, `vndr_id`, `prj_id`, `sp_id`, `bms`, `godown`, `created_on`, `status`,`matrl_status`) VALUES ('$random','$req_no','$date_req','$req_by', '$orgn_id', '$vndr_id','$prj_id','$sp_id','$bms','$godown','$created_on','1','1')";
		$sql = mysqli_query($con , $query);
		$getid=mysqli_insert_id($con );

        if ($sql) {
			$squeryl = mysqli_query($con,"INSERT INTO `prj_material_rqst_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,`status`) VALUES ('$getid','Raised','$prsnid','$created_on','0')");

            $sub = count($matdetails_list);
		    for($j=0;$j<$sub;$j++){
                $mat_id = $matdetails_list[$j]->id;
                $stock_qty = $matdetails_list[$j]->stck_qty;
                $rcv_qty = $matdetails_list[$j]->rcv_qty;
                $apv_qty = $matdetails_list[$j]->rqst_qty;
                $cnsm_qty = $matdetails_list[$j]->cnsm_qty;
                $reqd_qty = $matdetails_list[$j]->reqd_qty;
                
					$new_query = "INSERT INTO `prj_mtrl_all_rqst` (`mat_id`, `avl_qty`, `apv_qty` , `rcv_qty`, `cnsm_qty`, `reqd_qty`, `unique_id`) VALUES ('$mat_id', '$stock_qty', '$apv_qty' , '$rcv_qty', '$cnsm_qty', '$reqd_qty', '$random')"; 
					$new_sql = mysqli_query($con, $new_query);
    

            }

        }
		if ($sql) {

			$appfirstid=[];
			 $slq2=mysqli_query($con,"SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y , hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='6' AND z.`loc_type`='office'  UNION (SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='6' AND z.`loc_type`='office')");
				if(mysqli_num_rows($slq2)>0)
				{
					while($rows=mysqli_fetch_array($slq2)){
					 $entryemp[]  = $rows['empID'];
					 }
					$appfirstid=implode(',', $entryemp);
				}
				$proj_nm = getDtls($con,'pname','prj_project','id',$prj_id);
				$sub_proj_nm = getDtls($con,'spname','prj_subproject','id',$sp_id);
	
				$notmsg = "New Material request Raised For Project: ". $proj_nm. " and Sub project: ".$sub_proj_nm." Req No:". $req_no. " and Req date:".$date_req." Added by:".$prsnid." is pending for approval";
				sendWfnotification($con,$notmsg,$getid,"Material Request",$req_no,'',$appfirstid,"project/panel/vw_material_pending.php",$prsnid);
				//End Notification
				$msg="Material Requested Successfully.";
				$history="-2";
	
			 $response1['status']='success';
			  $response1['message'] = 'material Internal Request Entry successfull.';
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