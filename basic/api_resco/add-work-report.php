<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->comp_id)){    

    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $comp_id            = $data->comp_id;
    $unique_id          = time();
    $created_on         = date('Y-m-d h:i:sa');
    $folderPath         = "../resco/resco_panel/images/";

    $complaint_by       = $data->complaint_by;
    $ticket_number      = $data->ticket_number;
    $empid              = $data->empid;
    $empfname           = $data->empfname;
    $costcent           = $data->costcent;
    $sub_proj           = $data->sub_proj;
    $sid                = $data->sid;
    $did                = $data->did;
    $bid                = $data->bid;
    $gpid               = $data->gpid;
    $vid                = $data->vid;
    $hid                = $data->hid;

    $startedLocation    = $data->startedLocation;
    $lastLocation       = $data->lastLocation;
    $startingTime       = $data->startingTime;
    $closingTime        = $data->closingTime;
    $reachedTime        = $data->reachedTime;
    $distanceCovered    = $data->distanceCovered;
    $workDetails        = $data->workDetails;
    //$problemFaced       = $data->problemFaced;//Array1
    //$actionTaken        = $data->actionTaken;//Array1
    $problemFaced       = $data->problemFaced;//Array1
    $labourExpenses     = $data->labourExpenses;
    $fuelExpenses       = $data->fuelExpenses;
    //$labourExpFile      = $data->labourExpFile;
    $labourExpFile64    = base64_decode($data->labourExpFile);
    $labourExpFile      = $folderPath .'labourpics/'. time() . '.png';
    $labourExpFileName  = time() . '.png';
    //$fuelExpFile        = $data->fuelExpFile;
    $fuelExpFile64      = base64_decode($data->fuelExpFile);
    $fuelExpFile        = $folderPath .'fuelpics/'. time() . '.png';
    $fuelExpFileName    = time() . '.png';
    $otherExpenses      = $data->otherExpenses;
    $otherExpDtls       = $data->otherExpDtls;
    //$otherExpFile       = $data->otherExpFile;
    $otherExpFile64     = base64_decode($data->otherExpFile);
    $otherExpFile       = $folderPath .'otherpics/'. time() . '.png';
    $otherExpFileName   = time() . '.png';
    //$siteFile           = $data->siteFile;
    $siteFile64         = base64_decode($data->siteFile);
    $siteFile           = $folderPath .'sites/'. time() . '.png';
    $siteFileName       = time() . '.png';
    //$beforeWrkFile      = $data->beforeWrkFile;
    $beforeWrkFile64    = base64_decode($data->beforeWrkFile);
    $beforeWrkFile      = $folderPath .'beforewrk/'. time() . '.png';
    $beforeWrkFileName  = time() . '.png';
    //$duringWrkFile      = $data->duringWrkFile;
    $duringWrkFile64    = base64_decode($data->duringWrkFile);
    $duringWrkFile      = $folderPath .'works/'. time() . '.png';
    $duringWrkFileName  = time() . '.png';
    //$afterWrkFile       = $data->afterWrkFile;
    $afterWrkFile64     = base64_decode($data->afterWrkFile);
    $afterWrkFile       = $folderPath .'afterwrk/'. time() . '.png';
    $afterWrkFileName   = time() . '.png';
    $compStat = $complaintStatus    = $data->complaintStatus;
    //$organisation       = $data->organisation;//Array2
    //$godown             = $data->godown;//Array2
    //$material           = $data->material;//Array2
    //$quantity           = $data->quantity;//Array2
    $newMaterial        = $data->newMaterial;//Array2
    $damageGodown       = $data->damageGodown;
    $nowrntclm          = $data->nowrntclm;
    $wrntclm            = $data->wrntclm;

    file_put_contents($labourExpFile, $labourExpFile64);
    file_put_contents($fuelExpFile, $fuelExpFile64);
    file_put_contents($otherExpFile, $otherExpFile64);
    file_put_contents($siteFile, $siteFile64);
    file_put_contents($beforeWrkFile, $beforeWrkFile64);
    file_put_contents($duringWrkFile, $duringWrkFile64);
    file_put_contents($afterWrkFile, $afterWrkFile64);


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        //  `main_sitereports` Table Insert
        $insquery = "INSERT INTO `main_sitereports` (`unique_id`, `complaint_id`, `complaint_by`, `ticket_number`, `empid`, `empfname`, `costcent`,  `sub_proj`,`sid`, `did`, `bid`, `gpid`, `vid`,`hid`, `geoloc`, `geotime`, `sitereachtime`, `lstloc`, `comptime`, `discvr`, `wrntclm`, `nowrntclm`, `dmgmatloc`, `lbrexp`, `fuelexp`, `otherexp`, `otherexpdtls`, `sitepic`, `befrpic`, `wrkpic`, `aftrpic`, `lbrpic`, `fuelpic`, `wrkdtls`, `cuscntct`, `created_on`, `complaint_status`, `status`) VALUES ('$unique_id', '$comp_id', '$complaint_by' , '$ticket_number', '$empid', '$empfname', '$costcent', '$sub_proj','$sid', '$did', '$bid', '$gpid', '$vid','$hid', '$startedLocation', '$startingTime', '$reachedTime', '$lastLocation', '$closingTime', '$distanceCovered', '$wrntclm', '$nowrntclm', '$damageGodown', '$labourExpenses', '$fuelExpenses', '$otherExpenses', '$otherExpDtls', '$siteFileName', '$beforeWrkFileName', '$duringWrkFileName', '$afterWrkFileName', '$labourExpFileName', '$fuelExpFileName', '$workDetails', '', '$created_on', '$compStat', '1')";

        $sql = mysqli_query($con, $insquery);

        //
        if ($sql) {

            $insert = mysqli_query($con,"INSERT INTO `main_sitereports_otherpics` (`unique_id`,`ticket_number`,`othrpics`,`created_on`,`status`) VALUES ('$unique_id','$ticket_number','$otherExpFileName','$created_on','1')");

            $num_results = count($problemFaced);

            for($i = 0; $i < $num_results; $i++) {
              $prblm = $problemFaced[$i]->problem;
              $actiontkn = $problemFaced[$i]->action;
              
              $inquery = "INSERT INTO `main_problems` (`prblm`, `actiontkn`, `unique_id`, `created_on`, `status`) VALUES ('$prblm', '$actiontkn', '$unique_id', '$created_on', '1')";

              $newsql = mysqli_query($con, $inquery);
            }
        }
        //
        if($sql){
        
          $numresults = count($newMaterial);

          for($j = 0; $j < $numresults; $j++) {
            $organisations = $newMaterial[$j]->org;
            $godowns = $newMaterial[$j]->godown;
            $materials = $newMaterial[$j]->material;
            $matslno = $newMaterial[$j]->qty;
            $damage = $newMaterial[$j]->damage;
            $theft = $newMaterial[$j]->theft;
            $lpp = $newMaterial[$j]->lPP;
            $prj_id = $newMaterial[$j]->costcent;
            $subPrj_id = $newMaterial[$j]->sub_proj;
            
            
            $query = "INSERT INTO `main_materials_replaced` (`organisation`,`godown`,`materials`,`matslno`, `unique_id`, `created_on`, `status`) VALUES ('$organisations','$godowns','$materials','$matslno', '$unique_id', '$created_on', '1')";
            $url= $_SERVER['HTTP_HOST'];    
            $url.= $_SERVER['REQUEST_URI'];   
            $createdBy = $_SESSION['ERP_SESS_ID'];
            $transacDate = date('Y-m-d');
            $createdAt = date("Y-m-d h:i:sa");
        	mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, `transac_subProject`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`)  VALUES ('$materials','$transacDate','0','$matslno','Use','Resco Complaint','NA','NA','NA','$godown','$organisation','$prj_id','$subPrj_id','$unique_id','Material Used in Resco Complaint', '$createdBy','NA','$createdBy','$createdAt','$url')");	
        	
        	mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, `transac_subProject`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`)  VALUES ('$materials','$transacDate','0','$damage','Damage','Resco Complaint','NA','NA','NA','$godown','$organisation','$prj_id','$subPrj_id','$unique_id','Material Damage in Resco Complaint', '$createdBy','NA','$createdBy','$createdAt','$url')");	
        		
        	mysqli_query($con, "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, `transac_subProject`, `transac_refNo`, `transac_category`, `transac_raisedBy`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`)  VALUES ('$materials','$transacDate','0','$theft','Theft','Resco Complaint','NA','NA','NA','$godown','$organisation','$prj_id','$subPrj_id','$unique_id','Material Theft in Resco Complaint', '$createdBy','NA','$createdBy','$createdAt','$url')");	
            $que = mysqli_query($con, $query);
            // print_r($query);
            // die();
          }
        }        

        $up="UPDATE `main_complaints` SET `complaint_status`='$complaintStatus' WHERE `id`=".$comp_id;

        $upsql = mysqli_query($con , $up);
        

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['up'] = $up;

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