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


    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $matdetails_list    = $data->matdetails_list;
    $reqNo              = $data->reqNo;
    
    $issueId = time();
    $createdAt = date('Y-m-d H:i:s');
    $entry_date = date('Y-m-d');
    
    $fromProject = $data->prj_id;
    $fromSubProject = $data->subprj_id;
    $fromOrg = $data->orgn_id;

    

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
        
        $sub = count($matdetails_list);
         
	    for($j=0;$j<$sub;$j++){
		        
	        $reqMtrlTblId = $matdetails_list[$j]->reqMtrlTblId;
            $issueQty = $matdetails_list[$j]->issueQty;
            
            $sqlfetch1="SELECT * FROM `prj_str_dispatch_req_mtrl_svp` WHERE dispatchReqMtrl_id = '".$reqMtrlTblId."'";
            $resfetch1 = mysqli_query($con,$sqlfetch1);
            $rowfetch1 = mysqli_fetch_assoc($resfetch1);
            
            $sqlfetch2="SELECT * FROM `prj_str_dispatch_req_svp` WHERE dispatchReq_id  = '".$reqNo."'";
            $resfetch2 = mysqli_query($con,$sqlfetch2);
            $rowfetch2 = mysqli_fetch_assoc($resfetch2);
            
            $sqlInsert1="INSERT INTO `prj_str_dispatch_issue_mtrl_svp`(`dispatchIssueMtrl_id`, `dispatchIssueMtrl_reqNo`, `dispatchIssueMtrl_reqMtrl`, 
            `dispatchIssueMtrl_reqMtrlTbl`, `dispatchIssueMtrl_qty`, `created_at`) 
            VALUES ('$issueId','".$reqNo."','".$rowfetch1['dispatchReqMtrl_mtrl']."','".$reqMtrlTblId."','".$issueQty."','$createdAt')";
            
            $resInsert1 = mysqli_query($con,$sqlInsert1);

            if($resInsert1){
    
                $url= "Through App";  
            
                $sqlInsert2 = "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, 
                `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, 
                `transac_subProject`, `transac_refNo`, `transac_category`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`) 
                VALUES ('".$rowfetch1['dispatchReqMtrl_mtrl']."','$entry_date','".$issueQty."','0','".$rowfetch2['dispatchReq_toStr']."','Godown','$fromProject',
                '$fromSubProject','".$fromOrg."','".$rowfetch2['dispatchReq_fromStr']."','".$rowfetch2['dispatchReq_fromOrg']."','".$rowfetch2['dispatchReq_fromPrj']."',
                '".$rowfetch2['dispatchReq_fromSubPrj']."','$issueId','Stor to Store Material Issue','NA','".$user_id."','$createdAt','$url')";
            
                $resInsert2 = mysqli_query($con,$sqlInsert2);
            
            
                
                $sqlInsert3 = "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, 
                `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, 
                `transac_subProject`, `transac_refNo`, `transac_category`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`) 
                VALUES ('".$rowfetch1['dispatchReqMtrl_mtrl']."','$entry_date','0','".$issueQty."','".$rowfetch2['dispatchReq_fromStr']."','Godown',
                '".$rowfetch2['dispatchReq_fromPrj']."','".$rowfetch2['dispatchReq_fromSubPrj']."','".$rowfetch2['dispatchReq_fromOrg']."','".$rowfetch2['dispatchReq_toStr']."',
                '".$fromOrg."','$fromProject','$fromSubProject','$issueId','Stor to Store Material Issue','NA','".$user_id."','$createdAt','$url')";
            
                $resInsert3 = mysqli_query($con,$sqlInsert3);

            }
        }
                
        


        $result['status'] = "200";
        $result['message'] = "Submit Successfull.";
        //$result['query'] = $apprvsql;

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