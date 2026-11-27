<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

    if( !empty($data->user_id)){  
    $user_id = $data->user_id; 
    $total=$data->unit;
    $id=$data->id;

    $schedule_date=$data->schedule_date;
    $response2=array();
    $response3=array();

        $maintenance_pblm = mysqli_query($con,"SELECT x.*,y.* FROM `additional_dpr_problem` x,`additional_dpr`y WHERE x.id = $id AND y.id=x.dpr_id");
        $fetch=mysqli_fetch_object($maintenance_pblm);
     
                $result2['prblm_dtls']=$fetch->prjproblemss;
                $result2['raised_on']=$fetch->created_on;
                $result2['dpr_no']=$fetch->dpr_id;
                $dpr_byS = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetch->raised_by."' ");
                $fetch_dpr_byS=mysqli_fetch_object($dpr_byS);
                $result2['raised_by']=$fetch_dpr_byS->fullname;
                $result2['dapr_date']=$fetch->pdate;

                $get_appv = mysqli_query($con,"SELECT x.*,y.*,x.status as prj_status FROM `additional_dpr_problem` x,`additional_dpr`y WHERE x.id = $id AND y.id=x.dpr_id AND x.raised_by=y.created_by");
                $appvstatus = mysqli_fetch_object($get_appv);
                $app_first  = $appvstatus->prj_status;
                $app_second  = $appvstatus->dpr_id;
                if($app_first=='2' && $user_id && $app_first!='1'){
                    $result2['aprv_type']="admin_approve";
                }
                if(($app_first=='0'||$app_first=='5') && $user_id && $app_first!='1'){
                    $result2['aprv_type']="approve";
                }
                array_push($response2,$result2);

                $resultapp = mysqli_query($con,"SELECT * from `additional_dpr_prblm_dtls` where prblm_id='$id'");
                $a=1;
                while($ftchappv = mysqli_fetch_object($resultapp)){
                    $result3['sl_no.']=$a;
                    $result3['message']=$ftchappv->update_msg;
                    $result3['date']=$ftchappv->update_on;
                    $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$ftchappv->update_by."' ");
                    $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                    $result3['by']=$fetch_dpr_by->fullname;
                    if($ftchappv->status == '0'){
                        $status="Raised";
                    }
                    if($ftchappv->status == '1'){
                        $status="Solved";
                    }
                    if($ftchappv->status == '2'){
                        $status="Raised";
                    }
                    if($ftchappv->status == '3'){
                        $status="Closed";
                    }
                    if($ftchappv->status == '4'){
                        $status="Reopen";
                    }
                    if($ftchappv->status == '5'){
                        $status="Open";
                    }
                    $result3['aprv_status']=$status;

                    array_push($response3,$result3);
                }


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $response2;
        $result['resultset_details'] = $response3;
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>