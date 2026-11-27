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

$issue_pending = array();
$issue_closed = array();
$result1 = array();
$result2 = array();
 

 
if( !empty($data->user_id)){  

    $gid = $data->user_id;

    //Material list fetch

    $sql_isucls="SELECT * FROM ( SELECT x.id, x.req_no, x.date_req, x.req_by, x.vndr_id, x.prj_id, x.sp_id, x.bms, x.godown, x.created_on, x.orgn_id, o.organisation, y.pname, z.spname, c.sub_bms, d.fullname, e.vendor_name, f.inventory_name, x.first_stage_aprrove, req_agg.req_total, iss_agg.issued_total FROM prj_material_rqst x INNER JOIN prj_project y ON x.prj_id = y.id INNER JOIN prj_subproject z ON x.sp_id = z.id INNER JOIN prj_organisation o ON x.orgn_id = o.id INNER JOIN prj_sub_bms c ON x.bms = c.id INNER JOIN mstr_emp d ON x.req_by = d.id INNER JOIN prj_vendor e ON x.vndr_id = e.id INNER JOIN prj_inventory f ON x.godown = f.id LEFT JOIN ( SELECT r.req_no, SUM(a.reqd_qty) AS req_total FROM prj_material_rqst r INNER JOIN prj_mtrl_all_rqst a ON r.unique_id = a.unique_id GROUP BY r.req_no ) AS req_agg ON req_agg.req_no = x.req_no LEFT JOIN ( SELECT dtl.reqno, SUM(dtl.issued_qty) AS issued_total FROM prj_mtrl_issue_details dtl INNER JOIN prj_mtrl_issue i ON i.unique_id = dtl.unique_id WHERE i.first_stage_aprrove != 6 GROUP BY dtl.reqno ) AS iss_agg ON iss_agg.reqno = x.req_no WHERE f.godown_incharge = '$gid' AND x.first_stage_aprrove = '1' AND req_agg.req_total = iss_agg.issued_total ) AS X";
    $sql_cls_fetchs = mysqli_query($con,$sql_isucls);


    while($issue_fetchs=mysqli_fetch_object($sql_cls_fetchs)){
        $emp_host = $issue_fetchs->req_by;
        $emp_name = getAllemployeedetails($con, $emp_host);

        $smt = $issue_fetchs->req_total;
        $imt = $issue_fetchs->issued_total;
        if($smt == $imt){        
            $val= "Completed";
        } else{
            continue;
            $val= "In Progress";
        }
        if($issue_fetchs->first_stage_aprrove == '1'){                          
            $stat = "Approved";
        }

        if($issue_fetchs->first_stage_aprrove == '3'){
            $stat = "Recheck";
        }

        if($issue_fetchs->first_stage_aprrove == '0'){
            $stat = "Pending";
        }

        if($issue_fetchs->first_stage_aprrove == '6'){
            $stat = "Rejected";
        }
        if($smt != $imt){ 
            $apprvbtn="yes";   
        }else{
            $apprvbtn="no";
        }
        $result1['id']= $issue_fetchs->id;
        $result1['req_no']= $issue_fetchs->req_no;
        $result1['date']= $issue_fetchs->date_req;
        $result1['pname']= $issue_fetchs->pname;
        $result1['spname']= $issue_fetchs->spname;
        $result1['sub_bms']= $issue_fetchs->sub_bms;
        $result1['sub_bms']= $issue_fetchs->sub_bms;
        $result1['req_by']= $emp_name;
        $result1['vendor_name']= $issue_fetchs->vendor_name;
        $result1['from_store']= $issue_fetchs->inventory_name;
        $result1['orgn_name']= $issue_fetchs->organisation;
        $result1['smt']= $smt;
        $result1['imt']= $imt;
        $result1['mat_status']= $val;
        $result1['apprv']= $stat;
        $result1['apprv_btn']=  $apprvbtn;

        array_push($issue_closed,$result1);
    }

    $sql_isupnd = "SELECT * FROM (SELECT x.id, x.req_no, x.date_req, x.req_by, x.vndr_id, x.prj_id, x.sp_id, x.bms, x.godown, x.created_on, x.orgn_id, o.organisation, y.pname, z.spname, c.sub_bms, d.fullname, e.vendor_name, f.inventory_name, f.godown_incharge, f.godown_mngr, f.godown_keeper, x.first_stage_aprrove, req_agg.req_total, iss_agg.issued_total FROM prj_material_rqst x INNER JOIN prj_project y ON x.prj_id = y.id INNER JOIN prj_subproject z ON x.sp_id = z.id INNER JOIN prj_organisation o ON x.orgn_id = o.id INNER JOIN prj_sub_bms c ON x.bms = c.id INNER JOIN mstr_emp d ON x.req_by = d.id INNER JOIN prj_vendor e ON x.vndr_id = e.id INNER JOIN prj_inventory f ON x.godown = f.id LEFT JOIN (SELECT r.req_no, SUM(a.reqd_qty) AS req_total FROM prj_material_rqst r INNER JOIN prj_mtrl_all_rqst a ON r.unique_id = a.unique_id GROUP BY r.req_no) AS req_agg ON req_agg.req_no = x.req_no LEFT JOIN (SELECT dtl.reqno, SUM(dtl.issued_qty) AS issued_total FROM prj_mtrl_issue_details dtl INNER JOIN prj_mtrl_issue i ON i.unique_id = dtl.unique_id WHERE i.first_stage_aprrove != 6 GROUP BY dtl.reqno) AS iss_agg ON iss_agg.reqno = x.req_no WHERE x.first_stage_aprrove = '1' AND ('$gid' = f.godown_incharge OR '$gid' = f.godown_mngr OR '$gid' = f.godown_keeper OR '$gid' = 74) AND (req_agg.req_total != iss_agg.issued_total OR iss_agg.issued_total IS NULL)) AS X";

    $sql_pnd_fetchs = mysqli_query($con,$sql_isupnd);

    while($pnd_fetchs=mysqli_fetch_object($sql_pnd_fetchs)){
        $emp_host = $pnd_fetchs->req_by;
        $emp_name = getAllemployeedetails($con, $emp_host);

        $smt = $pnd_fetchs->req_total;
        $imt = $pnd_fetchs->issued_total;

        if($imt == 0){               
            $val= "Pending";
        }
        else if($smt == $imt){
            $val= "Completed";
        } else{
            $val= "In Progress";
        }
        if($pnd_fetchs->first_stage_aprrove == '1'){                          
            $stat = "Approved";
        }

        if($pnd_fetchs->first_stage_aprrove == '3'){
            $stat = "Recheck";
        }

        if($pnd_fetchs->first_stage_aprrove == '0'){
            $stat = "Pending";
        }

        if($pnd_fetchs->first_stage_aprrove == '6'){
            $stat = "Rejected";
        }
        if($smt != $imt){ 
            $apprvbtn="yes";   
        }else{
            $apprvbtn="no";
        }
        $result2['id']= $pnd_fetchs->id;
        $result2['req_no']= $pnd_fetchs->req_no;
        $result2['date']= $pnd_fetchs->date_req;
        $result2['pname']= $pnd_fetchs->pname;
        $result2['spname']= $pnd_fetchs->spname;
        $result2['sub_bms']= $pnd_fetchs->sub_bms;
        $result2['sub_bms']= $pnd_fetchs->sub_bms;
        $result2['req_by']= $emp_name;
        $result2['vendor_name']= $pnd_fetchs->vendor_name;
        $result2['from_store']= $pnd_fetchs->inventory_name;
        $result2['orgn_name']= $pnd_fetchs->organisation;
        $result2['smt']= $smt;
        $result2['imt']= $imt;
        $result2['mat_status']= $val;
        $result2['apprv']= $stat;
        $result2['apprv_btn']=  $apprvbtn;

        array_push($issue_pending,$result2);
    }
    

    $response1['status'] = "200";
    $response1['message'] = "Credential Matched.";
    $response1['issue_closed']=$issue_closed;
    $response1['issue_pending']=$issue_pending;
    //$result['query'] = $sql_fetchsqry;	

}
else{
    $response1['status'] = 'failed';
    $response1['message'] = 'details list not found';
}
                

echo json_encode($response1);
?>