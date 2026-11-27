<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->date) ){   
   
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $dpr_date = $date   = $data->date; 
    $HavingDPR          = $data->HavingDPR;//Array1
    $dpr_value          = 'YES';
    $CreatedAt          = date('Y-m-d h:i:sa');
    $folderPath         = "../collection/images/dpr/";

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    $resultset = array();
    if($count1 > 0){ 

        /* =========== Having DPR =========== */
        $num_results = count($HavingDPR);

        for($i = 0; $i < $num_results; $i++) {
          $project     = $HavingDPR[$i]->project;
          $sub_proj = $HavingDPR[$i]->sub_proj;
          $intime = $HavingDPR[$i]->intime;
          $outtime = $HavingDPR[$i]->outtime;
          $workdtls = $HavingDPR[$i]->workdtls;
          $bfrwrkpic = $HavingDPR[$i]->bfrwrkpic;
          $aftrwrkpic = $HavingDPR[$i]->aftrwrkpic;
          $mtwhm = $HavingDPR[$i]->mtwhm;
          $discussion = $HavingDPR[$i]->discussion;


          $bfrwrkpic64     = base64_decode($HavingDPR[$i]->bfrwrkpic);
          $bfrwrkpic       = $folderPath .'BEFORE'.$i.time().'.png';
          $bdocs   = 'BEFORE'.$i.time().'.png';

          $aftrwrkpic64     = base64_decode($HavingDPR[$i]->aftrwrkpic);
          $aftrwrkpic       = $folderPath .'AFTER'.$i.time().'.png';
          $adocs   = 'AFTER'.$i.time().'.png';
          
          file_put_contents($bfrwrkpic, $bfrwrkpic64);
          file_put_contents($aftrwrkpic, $aftrwrkpic64);

          $insquery = "INSERT INTO `coll_dpr` (`dpr_date`,`projectID`,`subprojectID`,`in_time`, `out_time`,`workdtls`, `bfrwrkpic`, `aftrwrkpic`, `created_by`, `created_on`) VALUES ('$dpr_date','$project','$sub_proj','$intime','$outtime','$workdtls', '$bdocs', '$adocs', '$user_id', '$CreatedAt')";
          $stmt = mysqli_query($con, $insquery);

          $last_insert = mysqli_insert_id($con);

          $inquery2 = mysqli_query($con,"INSERT INTO `coll_detail_dpr` (`mtwhm`, `discussion`,`id`, `created_on`) VALUES ('$mtwhm', '$discussion', '$last_insert', '$created_on')");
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