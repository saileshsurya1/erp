<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->date) ){   
   
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $dpr_date           = $data->date; 
    $asset_no           = $data->asset_no; 
    $asset_name         = $data->asset_name; 
    $vechileno          = $data->vechileno; 
    $project_site       = $data->project_site; 
    $preading           = $data->preading; 
    $reading            = $data->reading; 
    $asset_id           = $data->asset_id; 
    $HavingDPR          = $data->HavingDPR;//Array1
    $dpr_value          = 'YES';
    $CreatedAt          = date('Y-m-d h:i:s');
    $folderPath         = "../../collection/images/dpr/";
    $folderPath2         = "../../collection/images/dpraset/";

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    if($count1 > 0){ 

        /* =========== Having DPR =========== */
        $num_results = count($HavingDPR);

        for($i = 0; $i < $num_results; $i++) {
          $project     = $HavingDPR[$i]->project;//
          $sub_proj = $HavingDPR[$i]->sub_proj;//
          $intime = $HavingDPR[$i]->intime;//
          $outtime = $HavingDPR[$i]->outtime;//
          $workdtls = $HavingDPR[$i]->workdtls;
          $workdtls = $HavingDPR[$i]->workdtls;//
          $prjproblemss = $HavingDPR[$i]->prjproblemss;//
          $bfrwrkpic = $HavingDPR[$i]->bfrwrkpic;//
          $aftrwrkpic = $HavingDPR[$i]->aftrwrkpic;//
          $mtwhm = $HavingDPR[$i]->mtwhm;
          $discussion = $HavingDPR[$i]->discussion;


          $bfrwrkpic64     = base64_decode($HavingDPR[$i]->bfrwrkpic);
          $bfrwrkpic       = $folderPath .'BEFORE'.$i.time().'.png';
          $bdocs   = 'BEFORE'.$i.time().'.png';

          $aftrwrkpic64     = base64_decode($HavingDPR[$i]->aftrwrkpic);
          $aftrwrkpic       = $folderPath .'AFTER'.$i.time().'.png';
          $adocs   = 'AFTER'.$i.time().'.png';
          
          $vehiclepic64     = base64_decode($data->vehiclepic);
          $vehiclepic       = $folderPath2 .'VEHICLE'. time() .$i. '.png';
          $vdocs   = 'VEHICLE'.time() .$i. '.png';
          
          file_put_contents($bfrwrkpic, $bfrwrkpic64);
          file_put_contents($aftrwrkpic, $aftrwrkpic64);
          file_put_contents($vehiclepic, $vehiclepic64);

          $insquery = "INSERT INTO `coll_dpr` (`dpr_date`,`projectID`,`subprojectID`,`in_time`, `out_time`,`workdtls`,`prjproblemss`, `bfrwrkpic`, `aftrwrkpic`, `created_by`, `created_on`) VALUES ('$dpr_date','$project','$sub_proj','$intime','$outtime','$workdtls','$prjproblemss', '$bdocs', '$adocs', '$user_id', '$CreatedAt')";
          $stmt = mysqli_query($con, $insquery);

          $last_insert = mysqli_insert_id($con);

          $inquery2 = mysqli_query($con,"INSERT INTO `coll_detail_dpr` (`mtwhm`, `discussion`,`id`, `created_on`) VALUES ('$mtwhm', '$discussion', '$last_insert', '$created_on')");
            if($prjproblemss!= '')
            {
                $created_date=date('Y-m-d H:i:s');
                $sql3="INSERT INTO coll_dpr_problem (`dpr_id`,`raised_by`, `created_on`,`status`) VALUES ('$last_insert','$user_id', '$created_date', '0')";
                $sql4 = mysqli_query($con, $sql3);  
            }
            if($preading!= ''){      
            $sql5="INSERT INTO aset_vehicle_report (`aset_no`,`vname`, `vserial`,`date`,`location`,`pr_reading`,`reading`,`updated_by`, `asset_id`,`status`,`created_time`,`today_image`) VALUES ('$asset_no', '$asset_name','$vechileno', '$dpr_date', '$project_site', '$preading', '$reading','$user_id','$asset_id', '1',
            '$CreatedAt','$vdocs')";
            $sql6 = mysqli_query($con, $sql5); 
            }
        }

        

        if($stmt){
            $stat = '200';
            $msg = 'DPR has been Updated';
        }else{
            $stat = '406';
            $msg = 'Something went wrong.';
        }
        
        $result['status'] = $stat;
        $result['message'] = $msg;   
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