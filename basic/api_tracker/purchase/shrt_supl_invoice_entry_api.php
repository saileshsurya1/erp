<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth)){    

    
    $user_id            = $data->user_id;
    $createdby_id       = $data->user_id;
    $auth               = $data->auth; 
    $unique_id          = time();
    $created_on         = date('Y-m-d h:i:sa');
    $smrn_dte            = date('Y-m-d');
    $folderPath         = "../../purchase/panel/";
    $id                 = $data->id;
    $mrn_status         = $data->mrn_status;
    $mrn_status         = $data->mrn_status;
    $up_msg             = $data->up_msg;
    $random             = date("Ymdhis");

    $mrn_matids         = $data->mrn_matids;
    $project_names      = $data->project_names;
    $image              = $data->image;

    if (!empty($hi_desc)) {
        $hi_desc = mysqli_real_escape_string($con,$hi_desc);
    } else {
        $hi_desc = 'N/A';
    }


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
            if (!isset($smrn_status))

            {
                $up_qry = mysqli_query($con, "INSERT INTO `prj_smrn` SET `ref_mrn_id` = " . $id . ",`created_on`='" . $smrn_dte . "',`status`='2',`unique_id` = " . $random . ",`created_by` = " . $createdby_id);
                if ($up_qry)
                {
                    $mtid = count($mrn_matids);
                    for($n=0;$n<$mtid;$n++){
                        $smrn_matid = $mrn_matids[$n]->smrn_matid;
                        $smrn_uom = $mrn_matids[$n]->smrn_uom;
                        $smrn_qty_disp = $mrn_matids[$n]->smrn_qty_disp;
                        $smrn_qty_recv = $mrn_matids[$n]->smrn_qty_vrtl;
                        $smrn_qty_prev_recv = $mrn_matids[$n]->smrn_qty_recv;
                        $shrt_excs = $mrn_matids[$n]->shrt_excs;

                        $qry = mysqli_query($con, "INSERT INTO `prj_smrn_material_received`(`smrn_matid`, `smrn_uom`, `smrn_qty_disp`, `smrn_qty_prev_recv`,  `smrn_qty_recv`, `shrt_excs`, `unique_id`, `status`) VALUES ('$smrn_matid', '$smrn_uom', '$smrn_qty_disp', '$smrn_qty_prev_recv','$smrn_qty_recv', '$shrt_excs', '$random_id', '1')");
                    }
                    $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_smrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`) VALUES ('$up_msg', '$createdby_id', '$smrn_dte', '$random')");
                }
            }else{
                    if ($smrn_status == 1)

                    {
                        $up_qry = mysqli_query($con, "UPDATE `prj_smrn` SET `status`='2' WHERE `ref_mrn_id`=" . $id);
                        
                        if ($up_qry)
                        {
                            $mtid = count($mrn_matids);
                            for($n=0;$n<$mtid;$n++){
                                $apndnw_id = $mrn_matids[$n]->apndnw_id;
                                $shrt_excs = $mrn_matids[$n]->shrt_excs;
                                $smrn_qty_recv = $mrn_matids[$n]->smrn_qty_vrtl;
                                $smrn_qty_prev_recv = $mrn_matids[$n]->smrn_qty_recv;

                                $qry = mysqli_query($con, "UPDATE `prj_smrn_material_received` SET `smrn_qty_prev_recv` = '$smrn_qty_prev_recv', `smrn_qty_recv`='$smrn_qty_recv',`shrt_excs`='$shrt_excs' WHERE `id`=" . $apndnw_id);
                            }
                           $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_smrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`) VALUES ('$up_msg', '$createdby_id', '$smrn_dte', '$random_id')");
                        }
                    }

            }
                



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        //$result['query'] = $queryr;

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