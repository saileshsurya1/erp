<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once('../../config.php');
include_once "../../erp_reports/all_activity/function.php";

$response=array();

$response1=array();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->user_id) && !empty($data->auth) && !empty($data->reqNo)) {

    $user_id  = $data->user_id;
    $auth     = $data->auth;
    $reqNo    = $data->reqNo;
    $fromProject   = !empty($data->prj_id)    ? $data->prj_id    : '';
    $fromSubProject    = !empty($data->subprj_id) ? $data->subprj_id : '';
    $fromOrg  = !empty($data->orgn_id)   ? $data->orgn_id   : '';
    $to_store = !empty($data->to_store)  ? $data->to_store  : '';
    $mat_id = !empty($data->mat_id)  ? $data->mat_id  : '';
    $issueQty = !empty($data->issue_qty)  ? $data->issue_qty  : '';

    $sql1 = "SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result5 = mysqli_query($con, $sql1);
    $count1 = mysqli_num_rows($result5);

    if ($count1 > 0) {
        if($issueQty > 0){
            $issueId = time();
            $createdAt = date('Y-m-d H:i:s');
            $entry_date = date('Y-m-d');

            $sqlfetch1="SELECT * FROM `prj_str_dispatch_req_mtrl_svp` WHERE dispatchReqMtrl_id = '".$mat_id."'";
            $resfetch1 = mysqli_query($con,$sqlfetch1);
            $rowfetch1 = mysqli_fetch_assoc($resfetch1);

            $sqlfetch2="SELECT * FROM `prj_str_dispatch_req_svp` WHERE dispatchReq_id  = '".$reqNo."'";
            $resfetch2 = mysqli_query($con,$sqlfetch2);
            $rowfetch2 = mysqli_fetch_assoc($resfetch2);

            $sqlInsert1="INSERT INTO `prj_str_dispatch_issue_mtrl_svp`(`dispatchIssueMtrl_id`, `dispatchIssueMtrl_reqNo`, `dispatchIssueMtrl_reqMtrl`, 
            `dispatchIssueMtrl_reqMtrlTbl`, `dispatchIssueMtrl_qty`, `created_at`) 
            VALUES ('$issueId','".$reqNo."','".$rowfetch1['dispatchReqMtrl_mtrl']."','".$mat_id."','".$issueQty."','$createdAt')";
            $getid = $reqNo;
            $module ="Inventory";
            $sub_module = "Store to Store Dispatch"; 
            $sub_sub_module = "My Request";
            $sub_sub_module2 = "";
            $sts_dtls = "Issued"; // put action status details
            $module_dtls = "project/panel/vw_str_disp_req.php?reqNo=" . $getid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            
            $resInsert1 = mysqli_query($con,$sqlInsert1);

            if($resInsert1){
                
                $url= $_SERVER['HTTP_HOST'];    
                $url.= $_SERVER['REQUEST_URI'];  
            
                $sqlInsert2 = "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, 
                `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, 
                `transac_subProject`, `transac_refNo`, `transac_category`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`) 
                VALUES ('".$rowfetch1['dispatchReqMtrl_mtrl']."','$entry_date','".$issueQty."','0','".$rowfetch2['dispatchReq_toStr']."','Godown','$fromProject',
                '$fromSubProject','".$fromOrg."','".$rowfetch2['dispatchReq_fromStr']."','".$rowfetch2['dispatchReq_fromOrg']."','".$rowfetch2['dispatchReq_fromPrj']."',
                '".$rowfetch2['dispatchReq_fromSubPrj']."', '$issueId','Stor to Store Material Issue','NA','".$user_id."','$createdAt','$url')";
                // echo $sqlInsert2;
            
                $resInsert2 = mysqli_query($con,$sqlInsert2);
            
                $sqlInsert3 = "INSERT INTO `prj_store_material_transaction_svp`(`transac_material`, `transac_date`, `transac_receivedQty`, `transac_issuedQty`, `transac_with`, 
                `transac_withType`, `transac_withProject`, `transac_withSubProject`, `transac_withOrganisation`, `transac_store`, `transac_organisation`, `transac_project`, 
                `transac_subProject`, `transac_refNo`, `transac_category`, `transac_approvedBy`, `transac_createdBy`, `transac_createdAt`, `transac_createdFrom`) 
                VALUES ('".$rowfetch1['dispatchReqMtrl_mtrl']."','$entry_date','0','".$issueQty."','".$rowfetch2['dispatchReq_fromStr']."','Godown',
                '".$rowfetch2['dispatchReq_fromPrj']."','".$rowfetch2['dispatchReq_fromSubPrj']."','".$rowfetch2['dispatchReq_fromOrg']."','".$rowfetch2['dispatchReq_toStr']."',
                '".$fromOrg."','$fromProject','$fromSubProject','$issueId','Stor to Store Material Issue','NA','".$user_id."','$createdAt','$url')";
                // echo $sqlInsert3;
                // exit;

                $resInsert3 = mysqli_query($con,$sqlInsert3);
            
            }

            if($resInsert2 && $resInsert3){
                $response1['status']='success';
	            $response1['message'] = 'Store to Store Dispatch Issue successfull.';
                
            } else {
                $response1['status'] = 'failed';
                $response1['message'] = 'Store to Store Dispatch Issue Failed.';
                
            }
        } else {
            $response1['status'] = 'failed';
            $response1['message'] = 'Please Enter a Valid Issue Quantity.';
        }
    } else {
        $response1['status'] = 'failed';
        $response1['message'] = 'Credential mis Matched.';
    }
}
else{
    $response1['status'] = 'failed';
    $response1['message'] = 'Data not found';
}

echo json_encode($response1);

?>