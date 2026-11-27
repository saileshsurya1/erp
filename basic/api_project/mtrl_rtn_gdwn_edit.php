<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->mat_ids)){    

    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
	$unq_id             = $data->unq_id;
	$pmr_no             = $data->pm_id;
	$date_req           = $data->date_req;
	$req_by             = $data->req_by;
	$vndr_id            = $data->vndr_id;
	$prj_id             = $data->prj_id;
	$sp_id              = $data->sp_id;
	$bms                = $data->bms;
	$godown             = $data->godown;
	$vhcl_no            = $data->vhcl_no;
	$drvr_nm            = $data->drvr_nm;
	$drvr_no            = $data->drvr_no;

    $unique_id          = time();
    $created_on         = date('Y-m-d h:i:sa');
    $folderPath         = "../project/panel/";
    $random             = date("Ymdhis");
    $mat_ids            = $data->mat_ids;

    


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

		$delete1 = mysqli_query($con, "DELETE FROM `prj_mtrl_rtrn_gdwn_dtl` WHERE `unique_id` = '$unq_id'");

		$queryd = "UPDATE `prj_mtrl_rtrn_gdwn` SET `unique_id`='$unq_id',`rspn_by_id`='$req_by',`pmr_no`='$pmr_no',`date_req`='$date_req',`prj_id`='$prj_id',`sp_id`='$sp_id',`vndr_id`='$vndr_id',`godown_id`='$godown',`vhcl_no`='$vhcl_no',`drvr_nm`='$drvr_nm',`drvr_no`='$drvr_no',`bms`='$bms',`created_on`='$created_on',`status`='1' WHERE pmr_no = $pmr_no ";
	    $sqld = mysqli_query($con , $queryd);

        //if(isset($mat_ids)){
            $nm = count($mat_ids);
            
                for ($i=0; $i <$nm ; $i++) { 

                    //$numat = $mat_ids[$i]->unq_id;
                    $mat_id = mysqli_real_escape_string($con, $mat_ids[$i]->mat_id);
                    $stock_qty = mysqli_real_escape_string($con, $mat_ids[$i]->stock_qty);
                    $returned_qty = mysqli_real_escape_string($con, $mat_ids[$i]->returned_qty);
                    $balance_qty = mysqli_real_escape_string($con, $mat_ids[$i]->balance_qty);

                    $new_query = "INSERT INTO `prj_mtrl_rtrn_gdwn_dtl` (`mat_id`, `stock_qty`, `returned_qty` , `balance_qty`, `unique_id`) VALUES ('$mat_id', '$stock_qty', '$returned_qty' , '$balance_qty', '$unq_id')"; 

                    $new_sql = mysqli_query($con, $new_query);


                }
            //}


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        //$result['up'] = $up;
       // $result['query'] = $insert;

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