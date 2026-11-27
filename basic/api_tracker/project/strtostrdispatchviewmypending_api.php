<?php 
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
include_once('../../config.php');
include('../../approvalmatrixfunction.php');

$data = json_decode(file_get_contents("php://input"));
$response=array();
$response1=array();
$result   =array();
$closed_response=array();
$pending_response=array();
$result1 = array();
$result2 = array();
$flag = "0";
?>
<?php
    if( !empty($data->user_id)){  

        $gid = $data->user_id;

        $issue_pending = "SELECT * FROM (SELECT s.*, emp.fullname, A.inventory_name AS FromStore, B.inventory_name AS ToStore, org.organisation, prj.pname, sp.spname, (SELECT COUNT(id) FROM prj_inventory WHERE id = s.dispatchReq_toStr AND (godown_incharge = '".$gid."' OR godown_mngr = '".$gid."' OR godown_keeper = '".$gid."')) AS total, (SELECT SUM(dispatchIssueMtrl_qty) FROM prj_str_dispatch_issue_mtrl_svp WHERE dispatchIssueMtrl_reqNo = s.dispatchReq_id AND dispatchIssueMtrl_stat = 1) AS DeliveredQty, (SELECT SUM(dispatchReqMtrl_qty) FROM prj_str_dispatch_req_mtrl_svp WHERE dispatchReqMtrl_reqNo = s.dispatchReq_id) AS RequestedQty FROM prj_str_dispatch_req_svp s INNER JOIN mstr_emp emp ON s.dispatchReq_by = emp.id INNER JOIN prj_inventory A ON s.dispatchReq_fromStr = A.id INNER JOIN prj_inventory B ON s.dispatchReq_toStr = B.id LEFT JOIN prj_project prj ON s.dispatchReq_fromPrj = prj.id LEFT JOIN prj_subproject sp ON s.dispatchReq_fromSubPrj = sp.id LEFT JOIN prj_organisation org ON s.dispatchReq_fromOrg = org.id WHERE s.dispatchReq_stat = 1 AND (SELECT COUNT(id) FROM prj_inventory WHERE id = s.dispatchReq_toStr AND (godown_incharge = '".$gid."' OR godown_mngr = '".$gid."' OR godown_keeper = '".$gid."')) > 0 AND ((SELECT SUM(dispatchIssueMtrl_qty) FROM prj_str_dispatch_issue_mtrl_svp WHERE dispatchIssueMtrl_reqNo = s.dispatchReq_id AND dispatchIssueMtrl_stat = 1) != (SELECT SUM(dispatchReqMtrl_qty) FROM prj_str_dispatch_req_mtrl_svp WHERE dispatchReqMtrl_reqNo = s.dispatchReq_id) OR (SELECT SUM(dispatchIssueMtrl_qty) FROM prj_str_dispatch_issue_mtrl_svp WHERE dispatchIssueMtrl_reqNo = s.dispatchReq_id AND dispatchIssueMtrl_stat = 1) IS NULL)) AS X WHERE 1=1";

        $sql_issue_fetch = mysqli_query($con,$issue_pending);

        while($issue_fetchs=mysqli_fetch_object($sql_issue_fetch)){
            
            $emp_host = $issue_fetchs->dispatchReq_by;
            $emp_name = getAllemployeedetails($con, $emp_host);
            $delivered = !empty($issue_fetchs->DeliveredQty) ? (float)$issue_fetchs->DeliveredQty : 0;
            $requested = !empty($issue_fetchs->RequestedQty) ? (float)$issue_fetchs->RequestedQty : 0;
            if ($delivered == $requested && $requested > 0) {
                $stat = 'Completed';
            } elseif ($delivered > 0 && $delivered < $requested) {
                $stat = 'In-Progress';
            } else {
                $stat = 'Pending';
            }
            $app_stat = "Approved";
            if ($issue_fetchs->DeliveredQty != $issue_fetchs->RequestedQty) {
                $flag = "1";
            }

            $result1['dispatchReq_id'] = $issue_fetchs->dispatchReq_id;
            $result1['dts'] = $issue_fetchs->created_at;
            $result1['emp_name'] = $emp_name;
            $result1['dispatchReq_remark'] = $issue_fetchs->dispatchReq_remark;
            $result1['fullname'] = $emp_name;
            $result1['FromStore'] = $issue_fetchs->FromStore;
            $result1['ToStore'] = $issue_fetchs->ToStore;
            $result1['stat'] = $stat;
            $result1['app_stat'] = $app_stat;
            $result1['organisation'] = $issue_fetchs->organisation;
            $result1['pname'] = $issue_fetchs->pname;
            $result1['spname'] = $issue_fetchs->spname;
            $result1['flag'] = $flag;

            array_push($pending_response,$result1);
        }

        

        $issue_closed = "SELECT * FROM (SELECT s.*, emp.fullname, A.inventory_name AS FromStore, B.inventory_name AS ToStore, org.organisation, prj.pname, sp.spname, (SELECT SUM(dispatchIssueMtrl_qty) FROM prj_str_dispatch_issue_mtrl_svp WHERE dispatchIssueMtrl_reqNo = s.dispatchReq_id AND dispatchIssueMtrl_stat = 1) AS DeliveredQty, (SELECT SUM(dispatchReqMtrl_qty) FROM prj_str_dispatch_req_mtrl_svp WHERE dispatchReqMtrl_reqNo = s.dispatchReq_id) AS RequestedQty FROM prj_str_dispatch_req_svp s INNER JOIN mstr_emp emp ON s.dispatchReq_by = emp.id INNER JOIN prj_inventory A ON s.dispatchReq_fromStr = A.id INNER JOIN prj_inventory B ON s.dispatchReq_toStr = B.id LEFT JOIN prj_project prj ON s.dispatchReq_fromPrj = prj.id LEFT JOIN prj_subproject sp ON s.dispatchReq_fromSubPrj = sp.id LEFT JOIN prj_organisation org ON s.dispatchReq_fromOrg = org.id WHERE s.dispatchReq_stat = 1 AND s.dispatchReq_by = '".$gid."' AND (((SELECT SUM(dispatchIssueMtrl_qty) FROM prj_str_dispatch_issue_mtrl_svp WHERE dispatchIssueMtrl_reqNo = s.dispatchReq_id AND dispatchIssueMtrl_stat = 1) = (SELECT SUM(dispatchReqMtrl_qty) FROM prj_str_dispatch_req_mtrl_svp WHERE dispatchReqMtrl_reqNo = s.dispatchReq_id)) OR ((SELECT SUM(dispatchIssueMtrl_qty) FROM prj_str_dispatch_issue_mtrl_svp WHERE dispatchIssueMtrl_reqNo = s.dispatchReq_id AND dispatchIssueMtrl_stat = 1) IS NULL AND (SELECT SUM(dispatchReqMtrl_qty) FROM prj_str_dispatch_req_mtrl_svp WHERE dispatchReqMtrl_reqNo = s.dispatchReq_id) IS NULL))) AS X WHERE 1=1";

        $sql_closed_fetch = mysqli_query($con,$issue_closed);

        while($closed_fetchs=mysqli_fetch_object($sql_closed_fetch)){
            
            
            $emp_host = $closed_fetchs->dispatchReq_by;
            $emp_name = getAllemployeedetails($con, $emp_host);
            $delivered = !empty($closed_fetchs->DeliveredQty) ? (float)$closed_fetchs->DeliveredQty : 0;
            $requested = !empty($closed_fetchs->RequestedQty) ? (float)$closed_fetchs->RequestedQty : 0;
            if ($delivered == $requested && $requested > 0) {
                $stat = 'Completed';
            } elseif ($delivered > 0 && $delivered < $requested) {
                $stat = 'In-Progress';
            } else {
                $stat = 'Pending';
            }
            $app_stat = "Approved";
            $flag = "0";

            $result2['dispatchReq_id'] = $closed_fetchs->dispatchReq_id;
            $result2['dts'] = $closed_fetchs->created_at;
            $result2['emp_name'] = $emp_name;
            $result2['dispatchReq_remark'] = $closed_fetchs->dispatchReq_remark;
            $result2['fullname'] = $emp_name;
            $result2['FromStore'] = $closed_fetchs->FromStore;
            $result2['ToStore'] = $closed_fetchs->ToStore;
            $result2['stat'] = $stat;
            $result2['app_stat'] = $app_stat;
            $result2['organisation'] = $closed_fetchs->organisation;
            $result2['pname'] = $closed_fetchs->pname;
            $result2['spname'] = $closed_fetchs->spname;
            $result2['flag'] = $flag;

            array_push($closed_response,$result2);
        }

        $response1['status'] = "200";
        $response1['message'] = "Credential Matched.";
        $response1['issue_pending']=$pending_response;
        $response1['issue_closed']=$closed_response;
        //$result['query'] = $sql_fetchsqry;	

    }
    else{

        $response1['status'] = 'failed';
        $response1['message'] = 'details list not found';

    }
    echo json_encode($response1);
?>