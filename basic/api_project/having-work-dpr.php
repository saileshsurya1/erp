<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->date)){   
   
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $dpr_date = $date   = $data->date; 
    $HavingDPR          = $data->HavingDPR;//Array1
    $StoreDPR           = $data->StoreDPR;//Array2
    $SiteVisitDPR       = $data->SiteVisitDPR;//Array3

    $dpr_value          = 'YES';
    $CreatedAt          = date('Y-m-d h:i:sa');
    $folderPath         = "../project/panel/images/dpr/";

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
          $sid = $HavingDPR[$i]->sid;
          $did = $HavingDPR[$i]->did;
          $bid = $HavingDPR[$i]->bid;
          $gid = $HavingDPR[$i]->gid;
          $vid = $HavingDPR[$i]->vid;
          $hid = $HavingDPR[$i]->hid;
          $workdtls = $HavingDPR[$i]->workdtls;
          $bfrwrkpic = $HavingDPR[$i]->bfrwrkpic;
          $aftrwrkpic = $HavingDPR[$i]->aftrwrkpic;


          $bfrwrkpic64     = base64_decode($HavingDPR[$i]->bfrwrkpic);
          $bfrwrkpic       = $folderPath .'HAVING_BEFORE'. time() . '.png';
          $bdocs   = 'HAVING_BEFORE'.time() .'.png';

          $aftrwrkpic64     = base64_decode($HavingDPR[$i]->aftrwrkpic);
          $aftrwrkpic       = $folderPath .'HAVING_AFTER'. time() . '.png';
          $adocs   = 'HAVING_AFTER'.time() .'.png';
          
          file_put_contents($bfrwrkpic, $bfrwrkpic64);
          file_put_contents($aftrwrkpic, $aftrwrkpic64);
          
          $insquery = "INSERT INTO `prj_dpr` (`dpr_date`,`projectID`,`subprojectID`,`dpr_value`,`sid`, `did`, `bid`, `gid`, `vid`,`hid`, `workdtls`, `bfrwrkpic`, `aftrwrkpic`, `created_by`, `created_on`) VALUES ('$dpr_date','$project','$sub_proj','YES','$sid', '$did', '$bid', '$gid', '$vid','$hid', '$workdtls', '$bdocs', '$adocs', '$user_id', '$CreatedAt')";

          $stmt1 = mysqli_query($con, $insquery);
        }

        /* =========== Store DPR =========== */
        $num_results = count($StoreDPR);

        for($i = 0; $i < $num_results; $i++) {
          $godown     = $StoreDPR[$i]->godown;
          $project = $StoreDPR[$i]->project;
          $sub_proj = $StoreDPR[$i]->sub_proj;
          $materialissue = $StoreDPR[$i]->materialissue;
          $materialreceive = $StoreDPR[$i]->materialreceive;
          $workdtls = $StoreDPR[$i]->workdtls;

          $bfrwrkpic64     = base64_decode($StoreDPR[$i]->bfrwrkpic);
          $bfrwrkpic       = $folderPath .'STORE_BEFORE'. time() . '.png';
          $bdocs   = 'STORE_BEFORE'.time() .'.png';

          file_put_contents($bfrwrkpic, $bfrwrkpic64);
          
          $insquery = "INSERT INTO `prj_dpr` (`dpr_date`,`dpr_value`,`godown`,`projectID`,`subprojectID`, `workdtls`,`materialreceive`,`materialissue`, `bfrwrkpic`, `created_by`,`created_on`) VALUES ('$dpr_date','STORE','$godown','$project','$sub_proj', '$workdtls','$materialreceive','$materialissue', '$bdocs', '$user_id', '$CreatedAt')";

          $stmt2 = mysqli_query($con, $insquery);
        }


         /* =========== Site Visit DPR =========== */
        $num_results = count($SiteVisitDPR);

        for($i = 0; $i < $num_results; $i++) {
          $project     = $SiteVisitDPR[$i]->project;
          $sub_proj = $SiteVisitDPR[$i]->sub_proj;
          $sid = $SiteVisitDPR[$i]->sid;
          $did = $SiteVisitDPR[$i]->did;
          $bid = $SiteVisitDPR[$i]->bid;
          $gid = $SiteVisitDPR[$i]->gid;
          $vid = $SiteVisitDPR[$i]->vid;
          $hid = $SiteVisitDPR[$i]->hid;
          $workdtls = $SiteVisitDPR[$i]->workdtls;

          $bfrwrkpic64     = base64_decode($SiteVisitDPR[$i]->bfrwrkpic);
          $bfrwrkpic       = $folderPath .'SITEVISIT_BEFORE'. time() . '.png';
          $bdocs   = 'SITEVISIT_BEFORE'.time().'.png';

          $aftrwrkpic64     = base64_decode($SiteVisitDPR[$i]->aftrwrkpic);
          $aftrwrkpic       = $folderPath .'SITEVISIT_AFTER'. time() . '.png';
          $adocs   = 'SITEVISIT_AFTER'.time() .'.png';
          
          file_put_contents($bfrwrkpic, $bfrwrkpic64);
          file_put_contents($aftrwrkpic, $aftrwrkpic64);
          
          $insquery = "INSERT INTO `prj_dpr` (`dpr_date`,`projectID`,`subprojectID`,`dpr_value`,`sid`, `did`, `bid`, `gid`, `vid`,`hid`, `workdtls`, `bfrwrkpic`, `aftrwrkpic`, `created_by`, `created_on`) VALUES ('$dpr_date','$project','$sub_proj','SITEVISIT','$sid', '$did', '$bid', '$gid', '$vid','$hid', '$workdtls', '$bdocs', '$adocs', '$user_id', '$CreatedAt')";

          $stmt3 = mysqli_query($con, $insquery);
        }

        if($stmt1 || $stmt2 || $stmt3){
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