<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
//include_once('../functions.php');
include_once('../../approvalmatrixfunction.php');
$data = json_decode(file_get_contents("php://input"));

if( !empty($data->id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $id = $data->id; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();
    $result1 = array();
    $result2 = array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result5 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result5);
    if($count1 > 0){ 



            $sqlwrkval="SELECT prj_str_dispatch_req_svp.*,mstr_emp.fullname, A.inventory_name as FromStore, B.inventory_name as ToStore,prj_organisation.organisation,
            prj_project.pname,prj_subproject.spname 
            FROM prj_str_dispatch_req_svp 
            INNER JOIN mstr_emp ON prj_str_dispatch_req_svp.dispatchReq_by = mstr_emp.id
            INNER JOIN prj_inventory A ON prj_str_dispatch_req_svp.dispatchReq_fromStr = A.id
            LEFT JOIN prj_project ON prj_str_dispatch_req_svp.dispatchReq_fromPrj = prj_project.id
            LEFT JOIN prj_subproject ON prj_str_dispatch_req_svp.dispatchReq_fromSubPrj = prj_subproject.id
            INNER JOIN prj_inventory B ON prj_str_dispatch_req_svp.dispatchReq_toStr = B.id
            LEFT JOIN prj_organisation ON prj_str_dispatch_req_svp.dispatchReq_fromOrg = prj_organisation.id
            WHERE prj_str_dispatch_req_svp.dispatchReq_id = '$id'";

            $sql_fetch = mysqli_query($con,$sqlwrkval);
           
            
	       // $fetchs = mysqli_fetch_all($sql_fetch, MYSQLI_ASSOC);
	       while($fetchs=mysqli_fetch_object($sql_fetch)){
	            
                $emp_host = $fetchs->dispatchReq_by;
                $emp_name = getAllemployeedetails($con, $emp_host);
                
                $result1['dispatchReq_id'] = $fetchs->dispatchReq_id;
                $result1['dispatchReq_date'] = $fetchs->dispatchReq_date;
                $result1['dispatchReq_by'] = $fetchs->dispatchReq_by;
                $result1['dispatchReq_fromPrj'] = $fetchs->dispatchReq_fromPrj;
                $result1['dispatchReq_fromSubPrj'] = $fetchs->dispatchReq_fromSubPrj;
                $result1['dispatchReq_fromOrg'] = $fetchs->dispatchReq_fromOrg;
                $result1['dispatchReq_fromStr'] = $fetchs->dispatchReq_fromStr;
                $result1['dispatchReq_toPrj'] = $fetchs->dispatchReq_toPrj;
                $result1['dispatchReq_toSubPrj'] = $fetchs->dispatchReq_toSubPrj;
                $result1['dispatchReq_toOrg'] = $fetchs->dispatchReq_toOrg;
                $result1['dispatchReq_toStr'] = $fetchs->dispatchReq_toStr;
                $result1['dispatchReq_remark'] = $fetchs->dispatchReq_remark;
                $result1['dispatchReq_stat'] = $fetchs->dispatchReq_stat;
                $result1['created_at'] = $fetchs->created_at;
                $result1['stage'] = $fetchs->stage;
                $result1['approve_by'] = $fetchs->approve_by;
                $result1['fullname'] = $emp_name;
                $result1['FromStore'] = $fetchs->FromStore;
                $result1['ToStore'] = $fetchs->ToStore;
                $result1['organisation'] = $fetchs->organisation;
                $result1['pname'] = $fetchs->pname;
                $result1['spname'] = $fetchs->spname;
                
                

            
             array_push($response,$result1);
	    
            $sqlwrkval="SELECT prj_str_dispatch_req_mtrl_svp.*,prj_material.material_name,prj_material.uom FROM prj_str_dispatch_req_mtrl_svp
            INNER JOIN prj_material ON prj_str_dispatch_req_mtrl_svp.dispatchReqMtrl_mtrl = prj_material.id
            WHERE dispatchReqMtrl_reqNo = '$id'";

            $sql_fetch = mysqli_query($con,$sqlwrkval);

            $mat = array() ;
    	    $fetchs2 = mysqli_fetch_all($sql_fetch,MYSQLI_ASSOC);
    	    foreach($fetchs2 as $key=>$record){
    	        
    	        $sqlSum = "SELECT SUM(`dispatchIssueMtrl_qty`) as DeliveredQty FROM `prj_str_dispatch_issue_mtrl_svp` 
                    WHERE `dispatchIssueMtrl_reqMtrlTbl` = '".$record['dispatchReqMtrl_id']."' AND dispatchIssueMtrl_stat = 1";
                    $resSum = mysqli_query($con,$sqlSum);
                    $rowSum = mysqli_fetch_assoc($resSum);
                    
                    
                    $childSql1 = "SELECT (SUM(transac_receivedQty) - SUM(transac_issuedQty)) AS openingBalance FROM prj_store_material_transaction_svp 
                    WHERE transac_material = '".$record['dispatchReqMtrl_mtrl']."' AND transac_organisation='".$fetchs->dispatchReq_fromOrg."' AND transac_store='".$fetchs->dispatchReq_fromStr."' AND transac_stat = 1";
                    
                    $childFetchQuery1 = mysqli_query($con,$childSql1);
                    $childFetch1 = mysqli_fetch_assoc($childFetchQuery1);
                    
                    
                    
                if(($record['dispatchReqMtrl_qty'] - $rowSum['DeliveredQty']) < $childFetch1['openingBalance']){
                    $max = $record['dispatchReqMtrl_qty'] - $rowSum['DeliveredQty'];
                }
                else{
                    $max = $childFetch1['openingBalance'];
                }
                
                
                $mat[$key]['material_id'] = $record['dispatchReqMtrl_mtrl'];
    	        $mat[$key]['material_name'] = $record['material_name'];
    	        $mat[$key]['uom'] = $record['uom'];
    	        $mat[$key]['openingBalance'] = $childFetch1['openingBalance'];
    	        $mat[$key]['dispatchReqMtrl_qty'] = $record['dispatchReqMtrl_qty'];
    	        $mat[$key]['DeliveredQty'] = $rowSum['DeliveredQty'];
    	        $mat[$key]['pendingQty'] = $record['dispatchReqMtrl_qty'] - $record['DeliveredQty'];
    	        
    	    }
	       }
	    
            
        $sqlwrkval="SELECT prj_str_dispatch_req_stat_svp.*,mstr_emp.fullname FROM prj_str_dispatch_req_stat_svp
            INNER JOIN mstr_emp ON mstr_emp.id = prj_str_dispatch_req_stat_svp.dispReqStat_by
            WHERE prj_str_dispatch_req_stat_svp.dispReqStat_reqNo = '$id'";

            $sql_hisfetchs = mysqli_query($con,$sqlwrkval);

	    //$fetchs3 = mysqli_fetch_all($sql_fetch,MYSQLI_ASSOC);
	    while($his_fetchs=mysqli_fetch_object($sql_hisfetchs)){
                $emp_host = $his_fetchs->dispReqStat_by;
                $emp_name = getAllemployeedetails($con, $emp_host);

                $result2['id'] = $his_fetchs->id;
                $result2['dispReqStat_id '] = $his_fetchs->dispReqStat_id  ?? '';
                $result2['dispReqStat_reqNo'] = $his_fetchs->dispReqStat_reqNo ?? '';
                $result2['dispReqStat_by'] = $his_fetchs->dispReqStat_by ?? '';
                $result2['dispReqStat_stat'] = $his_fetchs->dispReqStat_stat ?? '';
                $result2['dispReqStat_msg'] = $his_fetchs->dispReqStat_msg ?? '';
                $result2['created_at'] = $his_fetchs->created_at ?? '';
                $result2['fullname'] = $emp_name ?? '';
                $result2['ip_address'] = $his_fetchs->ip_address ?? '';

                array_push($response2,$result2);
            }
         


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data1'] = $response;
        $result['MatData'] = $mat;
        $result['apprvalTrail'] = $response2;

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