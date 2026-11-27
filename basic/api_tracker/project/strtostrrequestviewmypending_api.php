<?php 
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
include_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

$data = json_decode(file_get_contents("php://input"));
$response=array();
$response1=array();
$result   =array();

 ?>
  <?php
   if( !empty($data->user_id)){  

     $gid = $data->user_id;

     //Material list fetch

    $sql_fetchsqry="SELECT s.*,e.fullname,fs.inventory_name AS FromStore,ts.inventory_name AS ToStore,
    COALESCE(C.DeliveredQty, 0) AS DeliveredQty,COALESCE(D.RequestedQty, 0) AS RequestedQty, o.organisation, y.pname, z.spname FROM prj_str_dispatch_req_svp s 
    INNER JOIN mstr_emp e ON s.dispatchReq_by = e.id 
    INNER JOIN prj_inventory fs ON s.dispatchReq_fromStr = fs.id 
    INNER JOIN prj_inventory ts ON s.dispatchReq_toStr = ts.id 
    INNER JOIN prj_project y ON s.dispatchReq_fromPrj = y.id
    INNER JOIN prj_subproject z ON s.dispatchReq_fromSubPrj = z.id
    INNER JOIN prj_organisation o ON s.dispatchReq_fromOrg = o.id
    LEFT JOIN (
        SELECT dispatchIssueMtrl_reqNo, SUM(dispatchIssueMtrl_qty) AS DeliveredQty FROM prj_str_dispatch_issue_mtrl_svp 
        WHERE dispatchIssueMtrl_stat = 1 GROUP BY dispatchIssueMtrl_reqNo 
    ) C ON s.dispatchReq_id = C.dispatchIssueMtrl_reqNo

    LEFT JOIN ( 
        SELECT dispatchReqMtrl_reqNo, SUM(dispatchReqMtrl_qty) AS RequestedQty FROM prj_str_dispatch_req_mtrl_svp
        GROUP BY dispatchReqMtrl_reqNo 
    ) D ON s.dispatchReq_id = D.dispatchReqMtrl_reqNo
    
    WHERE s.dispatchReq_by = '$gid' GROUP BY s.dispatchReq_id;
    ";
                                                                                 
     $sql_fetchs = mysqli_query($con,$sql_fetchsqry);

     $str_to_str_rqst_list = array();

     while ($fetch = mysqli_fetch_object($sql_fetchs)) {

        // Wrap each row so one bad record can't kill the whole response
        try {

            $emp_host = $fetch->dispatchReq_by;

            $emp_name = getAllemployeedetails($con, $emp_host);

            $table = 'prj_str_dispatch_req_stat_svp';
            $fieldname = 'dispReqStat_reqNo';
            $refid = $fetch->dispatchReq_id;
            $getfield = "dispReqStat_stat";
            $statuscol = 'status';

            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

            $menuurl = "inventory/Store-To-Store-Request/mtrl_str_dsptch_req_my_pend.php";
            $menuid = getMenuById($con, $menuurl);

            $stage_no = $fetch->stage ?? '';
            $stat = $fetch->dispatchReq_stat;
            $empid = $fetch->dispatchReq_by;
            $deptid = getdeptid($con, $empid);
            $request_amount = "";
            $getfield_id = 'dispReqStat_by';
            $tblid = 'dispatchReq_id';
            $stage_nm = "stage";
            $maintable = "prj_str_dispatch_req_svp";
            $maintable_status = "dispatchReq_stat";
            $maintable_stage = "stage";
            $org_id = $fetch->dispatchReq_fromOrg;
            $group_id_name = "group_id";
            $prj_id = $fetch->dispatchReq_fromPrj;
            $sub_prj_id = $fetch->dispatchReq_fromSubPrj;

            $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
            $group_id = (getDbResult($con, 'group_id', $table, $where)) ?? '';

            $flag = 0;

            if ($stat == 0 || $stat == 2) {

                $rowdata = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $group_id, $maintable, $maintable_status, $maintable_stage);

            } else {
                $rowdata = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
            }

            $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

            $wheres = "$fieldname = $refid ORDER BY id DESC LIMIT 1";
            $hist_status = getDbResult($con, $getfield, $table, $wheres);

            if (($stat == '0' || $stat == '3') && $empid == $gid && ($hist_status != '99' && $hist_status != '92' && $hist_status != '91')){
                $flag = 1;
            }

            $str_to_str_rqst_list[] = array(
                'dispatchReq_id' => $fetch->dispatchReq_id,
                'dispatchReq_date' => $fetch->dispatchReq_date,
                'dispatchReq_remark' => $fetch->dispatchReq_remark,
                'dispatchReq_stat' => $fetch->dispatchReq_stat,
                'created_at' => $fetch->created_at,
                'stage' => $fetch->stage,
                'approve_by' => $fetch->approve_by,
                'fullname' => $fetch->fullname,
                'FromStore' => $fetch->FromStore,
                'ToStore' => $fetch->ToStore,
                'DeliveredQty' => $fetch->DeliveredQty,
                'RequestedQty' => $fetch->RequestedQty,
                'organisation' => $fetch->organisation,
                'pname' => $fetch->pname,
                'spname' => $fetch->spname,
                'emp_name' => $emp_name,
                'approval_status' => $status,
                'approval_data' => $rowdata,
                'stage_remark' => $stageremark,
                'flag' => $flag
            );

        } catch (mysqli_sql_exception $e) {
            // Log which record broke and why, but keep processing the rest
            error_log("get_mtrl_str_dsptch_my_req (str_to_str list) - dispatchReq_id={$fetch->dispatchReq_id}: " . $e->getMessage());
            continue;
        }

     }

     $response1['status'] = "200";
     $response1['message'] = "Credential Matched.";
     $response1['str_to_str_rqst_list'] = $str_to_str_rqst_list;

}
else{

 $response1['status'] = 'failed';
 $response1['message'] = 'details list not found';

}
					

 echo json_encode($response1);
?>