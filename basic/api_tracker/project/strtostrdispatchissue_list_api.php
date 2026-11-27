<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include('../../approvalmatrixfunction.php');

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth)){ 
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $issueList=array();
    $pendingList=array();
    $issue_response=array();
    $pending_response=array();
    $result1 = array();
    $result2 = array();

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result5 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result5);
    if($count1 > 0){ 
        
        $issue_result1 = "SELECT * FROM (SELECT A.*,B.dispatchReq_fromStr,B.dispatchReq_toStr,B.dispatchReq_by,B.dispatchReq_remark,B.dispatchReq_fromSubPrj,B.dispatchReq_fromPrj,B.dispatchReq_fromOrg,C.fullname,D.inventory_name AS FromStore,E.inventory_name AS ToStore,F.material_name,O.organisation,P.pname,SP.spname FROM prj_str_dispatch_issue_mtrl_svp A INNER JOIN prj_str_dispatch_req_svp B ON B.dispatchReq_id=A.dispatchIssueMtrl_reqNo INNER JOIN mstr_emp C ON C.id=B.dispatchReq_by INNER JOIN prj_inventory D ON B.dispatchReq_fromStr=D.id INNER JOIN prj_inventory E ON B.dispatchReq_toStr=E.id INNER JOIN prj_material F ON A.dispatchIssueMtrl_reqMtrl=F.id LEFT JOIN prj_project P ON B.dispatchReq_fromPrj=P.id LEFT JOIN prj_subproject SP ON B.dispatchReq_fromSubPrj=SP.id LEFT JOIN prj_organisation O ON B.dispatchReq_fromOrg=O.id WHERE B.dispatchReq_by='".$user_id."') AS X WHERE 1=1";

        $sql_issue_fetch = mysqli_query($con,$issue_result1);
        while($issue_fetchs=mysqli_fetch_object($sql_issue_fetch)){
            $emp_host = $issue_fetchs->dispatchReq_by;
            $emp_name = getAllemployeedetails($con, $emp_host);

            $result1['dispatchIssueMtrl_id'] = $issue_fetchs->dispatchIssueMtrl_id;
            $result1['dispatchIssueMtrl_reqNo'] = $issue_fetchs->dispatchIssueMtrl_reqNo;
            $result1['dispatchIssueMtrl_reqMtrl'] = $issue_fetchs->dispatchIssueMtrl_reqMtrl;
            $result1['dispatchIssueMtrl_reqMtrlTbl'] = $issue_fetchs->dispatchIssueMtrl_reqMtrlTbl;
            $result1['dispatchIssueMtrl_qty'] = $issue_fetchs->dispatchIssueMtrl_qty;
            $result1['dispatchIssueMtrl_stat'] = $issue_fetchs->dispatchIssueMtrl_stat;
            $result1['dispatchIssueMtrl_accepStat'] = $issue_fetchs->dispatchIssueMtrl_accepStat;
            $result1['created_at'] = $issue_fetchs->created_at;
            $result1['dispatchReq_remark'] = $issue_fetchs->dispatchReq_remark;
            $result1['fullname'] = $emp_name;
            $result1['FromStore'] = $issue_fetchs->FromStore;
            $result1['ToStore'] = $issue_fetchs->ToStore;
            $result1['material_name'] = $issue_fetchs->material_name;
            $result1['organisation'] = $issue_fetchs->organisation;
            $result1['pname'] = $issue_fetchs->pname;
            $result1['spname'] = $issue_fetchs->spname;

            array_push($issue_response,$result1);
        }
        //$issue_fetchs = mysqli_fetch_all($sql_issue_fetch, MYSQLI_ASSOC);
        
        $pending_result1 = "SELECT * FROM (SELECT A.*,B.dispatchReq_fromStr,B.dispatchReq_toStr,B.dispatchReq_by,B.dispatchReq_remark,B.dispatchReq_fromSubPrj,B.dispatchReq_fromPrj,B.dispatchReq_fromOrg,C.fullname,D.inventory_name AS FromStore,E.inventory_name AS ToStore,F.material_name,O.organisation,P.pname,SP.spname FROM prj_str_dispatch_issue_mtrl_svp A INNER JOIN prj_str_dispatch_req_svp B ON B.dispatchReq_id=A.dispatchIssueMtrl_reqNo INNER JOIN mstr_emp C ON C.id=B.dispatchReq_by AND B.dispatchReq_id=A.dispatchIssueMtrl_reqNo INNER JOIN prj_inventory D ON B.dispatchReq_fromStr=D.id AND B.dispatchReq_id=A.dispatchIssueMtrl_reqNo INNER JOIN prj_inventory E ON B.dispatchReq_toStr=E.id AND B.dispatchReq_id=A.dispatchIssueMtrl_reqNo INNER JOIN prj_material F ON A.dispatchIssueMtrl_reqMtrl=F.id LEFT JOIN prj_project P ON B.dispatchReq_fromPrj=P.id LEFT JOIN prj_subproject SP ON B.dispatchReq_fromSubPrj=SP.id LEFT JOIN prj_organisation O ON B.dispatchReq_fromOrg=O.id WHERE B.dispatchReq_by='".$user_id."' AND A.dispatchIssueMtrl_accepStat=0) AS X WHERE 1=1";
        $sql_pending_fetch = mysqli_query($con,$pending_result1);
        
        while($pending_fetchs=mysqli_fetch_object($sql_pending_fetch)){
            $emp_host = $pending_fetchs->dispatchReq_by;
            $emp_name = getAllemployeedetails($con, $emp_host);

            $result2['dispatchIssueMtrl_id'] = $pending_fetchs->dispatchIssueMtrl_id;
            $result2['dispatchIssueMtrl_reqNo'] = $pending_fetchs->dispatchIssueMtrl_reqNo;
            $result2['dispatchIssueMtrl_reqMtrl'] = $pending_fetchs->dispatchIssueMtrl_reqMtrl;
            $result2['dispatchIssueMtrl_reqMtrlTbl'] = $pending_fetchs->dispatchIssueMtrl_reqMtrlTbl;
            $result2['dispatchIssueMtrl_qty'] = $pending_fetchs->dispatchIssueMtrl_qty;
            $result2['dispatchIssueMtrl_stat'] = $pending_fetchs->dispatchIssueMtrl_stat;
            $result2['dispatchIssueMtrl_accepStat'] = $pending_fetchs->dispatchIssueMtrl_accepStat;
            $result2['created_at'] = $pending_fetchs->created_at;
            $result2['dispatchReq_remark'] = $pending_fetchs->dispatchReq_remark;
            $result2['fullname'] = $emp_name;
            $result2['FromStore'] = $pending_fetchs->FromStore;
            $result2['ToStore'] = $pending_fetchs->ToStore;
            $result2['material_name'] = $pending_fetchs->material_name;
            $result2['organisation'] = $pending_fetchs->organisation;
            $result2['pname'] = $pending_fetchs->pname;
            $result2['spname'] = $pending_fetchs->spname;
            array_push($pending_response,$result2);
        }

        //$pending_fetchs = mysqli_fetch_all($sql_pending_fetch, MYSQLI_ASSOC);
        
        http_response_code(200);
        $result['status'] = "200";
        $result['issueDtls'] = $issue_response;  
        $result['pendingDtls'] = $pending_response;
        $result['message'] = "Credential Matched."; 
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