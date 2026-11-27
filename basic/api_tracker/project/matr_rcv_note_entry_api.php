<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include_once('../../workflownotif.php');
//require_once('function.php');
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth)){    


    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $id                 = $data->id;

    $pmr_no             = $data->pmr_no;
    $date_req           = date('Y-m-d h:i:sa');
    $req_by             = $data->rspn_by_id;
    $vndr_id            = $data->vndr_id;
    $prj_id             = $data->prj_id; 
    $sp_id              = $data->sp_id; 
    $godown             = $data->godown; 
    $vhcl_no            = $data->vhcl_no; 
    $drvr_nm            = $data->drvr_nm; 
    $drvr_no            = $data->drvr_no; 

    $created_on         = date('Y-m-d h:i:sa');
    
    $random             = date("Ymdhis");
    $matdetails_list    = $data->matdetails_list;



    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        //  `main_sitereports` Table Insert
		$query = "INSERT INTO `prj_mtrl_mrn`(`unique_id`, `rspn_by_id`, `pmr_no`, `date_req`, `prj_id`, `sp_id`, `vndr_id`, `godown_id`, `vhcl_no`, `drvr_nm`, `drvr_no`, `created_on`, `status`) VALUES ('$random','$req_by','$pmr_no','$date_req','$prj_id','$sp_id','$vndr_id','$godown','$vhcl_no','$drvr_nm','$drvr_no','$created_on','1')";
		$sql = mysqli_query($con , $query);
		//$getid=mysqli_insert_id($con );

        if ($sql) {
		

            $sub = count($matdetails_list);
		    for($j=0;$j<$sub;$j++){
                $matid = $matdetails_list[$j]->mat_id;
                $returned_qty = $matdetails_list[$j]->returned_qty;
                $received_qty = $matdetails_list[$j]->received_qty;
                $short_qty = $matdetails_list[$j]->short_qty;
                
                
                $new_query = "INSERT INTO `prj_mtrl_mrn_dtl` (`mat_id`, `returned_qty`, `received_qty` , `short_qty`, `unique_id`) VALUES ('$mat_id', '$returned_qty', '$received_qty' , '$short_qty', '$random')";
                $new_sql = mysqli_query($con, $new_query);

            }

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