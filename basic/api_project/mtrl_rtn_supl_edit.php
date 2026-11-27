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
	$smrn_no            = $data->sm_id;
	$suplr_id           = $data->suplr_id;
	$no_bags            = $data->no_bags;
	$trns_id            = $data->trns_id;
	$mode               = $data->mode;
	$gdwn_id            = $data->gdwn_id;
	$vhcl               = $data->vhcl;
	$cnsgn_no           = $data->cnsgn_no;
	$dsptch_frm         = $data->dsptch_frm;
	$req_date           = $data->req_date;
	$dsptch_frm_cntct   = $data->dsptch_frm_cntct;
	$dsptch_to          = $data->dsptch_to;
    $arrvl_date         = $data->arrvl_date;
    $dsptch_to_cntct    = $data->dsptch_to_cntct;
    $frght_amnt         = $data->frght_amnt;
    $frght_type         = $data->frght_type;
    $advnc_amnt         = $data->advnc_amnt;
    $final_amnt         = $data->final_amnt;
    $arrvl_last_date    = $data->arrvl_last_date;
    $arvl_flag          = $data->arvl_flag;
    $trns_status        = $data->trns_status;
    $mat_ids            = $data->mat_ids;


    $unique_id          = time();
    $created_on         = date('Y-m-d h:i:sa');
    $folderPath         = "../project/panel/";

    


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 



        $queryd = "UPDATE `prj_mtrl_rtrn_splr` SET `smrn_no`='$smrn_no',`unique_id`='$unq_id',`suplr_id`='$suplr_id',`no_bags`='$no_bags',`trns_id`='$trns_id',`mode`='$mode',`gdwn_id`='$gdwn_id',`vhcl`='$vhcl',`cnsgn_no`='$cnsgn_no',`dsptch_frm`='$dsptch_frm',`req_date`='$req_date',`dsptch_frm_cntct`='$dsptch_frm_cntct',`dsptch_to`='$dsptch_to',`arrvl_date`='$arrvl_date',`dsptch_to_cntct`='$dsptch_to_cntct',`frght_amnt`='$frght_amnt',`frght_type`='$frght_type',`advnc_amnt`='$advnc_amnt',`final_amnt`='$final_amnt',`arrvl_last_date`='$arrvl_last_date',`trns_status`='$trns_status',`arvl_flag`='$arvl_flag',`created_on`='$created_on',`status`='1',`updated_by`='$user_id' WHERE smrn_no = '$smrn_no' ";
	    $sqld = mysqli_query($con , $queryd);

        if ($sqld) {

        $delete1 = mysqli_query($con, "DELETE FROM `prj_suplr_rtrn_dtls` WHERE `unique_id` = '$unq_id'");

        //if(isset($mat_ids)){
            $nm = count($mat_ids);
            
                for ($i=0; $i <$nm ; $i++) { 

                    //$numat = $mat_ids[$i]->unq_id;
                    $material_id = mysqli_real_escape_string($con, $mat_ids[$i]->material_id);
                    $invc_no = mysqli_real_escape_string($con, $mat_ids[$i]->invoiceNumber);
                    $uom = mysqli_real_escape_string($con, $mat_ids[$i]->uom);
                    $invc_qty = mysqli_real_escape_string($con, $mat_ids[$i]->inv_qty);
                    $rtrn_qty = mysqli_real_escape_string($con, $mat_ids[$i]->return_qty);

                    $new_query = "INSERT INTO `prj_suplr_rtrn_dtls`(`unique_id`, `invc_no`, `material_name`, `uom`, `invc_qty`, `rtrn_qty`) VALUES ('$unq_id','$invc_no','$material_id','$uom','$invc_qty','$rtrn_qty')"; 

                    $new_sql = mysqli_query($con, $new_query);


                }
           // }
        }


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        //$result['query'] = $sqld;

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