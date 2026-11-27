<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->return_id)){  
    $return_id = $data->return_id;
    $auth = $data->auth;
    
    $result1 = array();
    $result2 = array();
    $result3 = array();
    $response1 = array();
    $response2 = array();
    $response3 = array();
    

    $sql = "SELECT x.*,y.organisation,z.vendor_name,a.inventory_name,b.fullname,p.pname,s.spname,sb.sub_bms FROM `prj_mtrl_rtrn_gdwn` x,prj_organisation y,prj_vendor z,prj_inventory a,mstr_emp b,prj_project p,prj_subproject s,prj_sub_bms sb WHERE x.`id` = '$return_id'  AND y.`id` = x.`orgn_id` AND z.id=x.vndr_id AND a.id=x.godown_id AND b.id=x.rspn_by_id AND x.`prj_id`=p.`id` and x.`sp_id`=s.`id` and x.`bms`=sb.`id`";
		 
	$resultSet = mysqli_query($con, $sql);
    while($fetchs1 =mysqli_fetch_object($resultSet)){
        $emp_host = $fetchs1->rspn_by_id;
        $emp_name = getAllemployeedetails($con, $emp_host);

        $result1['id'] = $fetchs1->id;
        $result1['unique_id'] = $fetchs1->unique_id;
        $result1['rspn_by_id'] = $fetchs1->rspn_by_id;
        $result1['pmr_no'] = $fetchs1->pmr_no;
        $result1['date_req'] = $fetchs1->date_req;
        $result1['prj_id'] = $fetchs1->prj_id;
        $result1['sp_id'] = $fetchs1->sp_id;
        $result1['vndr_id'] = $fetchs1->vndr_id;
        $result1['orgn_id'] = $fetchs1->orgn_id;
        $result1['godown_id'] = $fetchs1->godown_id;
        $result1['vhcl_no'] = $fetchs1->vhcl_no;
        $result1['drvr_nm'] = $fetchs1->drvr_nm;
        $result1['drvr_no'] = $fetchs1->drvr_no;
        $result1['bms'] = $fetchs1->bms;
        $result1['first_stage_aprrove'] = $fetchs1->first_stage_aprrove;
        $result1['created_on'] = $fetchs1->created_on;
        $result1['status'] = $fetchs1->status;
        $result1['organisation'] = $fetchs1->organisation;
        $result1['vendor_name'] = $fetchs1->vendor_name;
        $result1['inventory_name'] = $fetchs1->inventory_name;
        $result1['fullname'] = $emp_name;
        $result1['pname'] = $fetchs1->pname;
        $result1['spname'] = $fetchs1->spname;
        $result1['sub_bms'] = $fetchs1->sub_bms;

        array_push($response1,$result1);
    }

    //  `main_sitereports` Table Insert
    $sql = "SELECT y.*, z.`material_name` FROM `prj_mtrl_rtrn_gdwn` x, `prj_mtrl_rtrn_gdwn_dtl` y, `prj_material` z WHERE x.`id` = $return_id AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` ";
    
    $resultSet = mysqli_query($con, $sql);

    // Fetch all
    $response2 = mysqli_fetch_all($resultSet, MYSQLI_ASSOC);

    $sql = "SELECT prj_mtrl_rtn_gdwn_aprrove.`id`,prj_mtrl_rtn_gdwn_aprrove.prjm_id,prj_mtrl_rtn_gdwn_aprrove.dtlmsg,prj_mtrl_rtn_gdwn_aprrove.approve_date,prj_mtrl_rtn_gdwn_aprrove.status, prj_mtrl_rtn_gdwn_aprrove.approve_by, mstr_emp.fullname FROM prj_mtrl_rtn_gdwn_aprrove INNER JOIN mstr_emp ON mstr_emp.id = prj_mtrl_rtn_gdwn_aprrove.approve_by WHERE prj_mtrl_rtn_gdwn_aprrove.prjm_id='$return_id'";
		 
	$resultSet3 = mysqli_query($con, $sql);
    while($fetchs3 =mysqli_fetch_object($resultSet3)){
        $emp_host = $fetchs3->approve_by;
        $emp_name = getAllemployeedetails($con, $emp_host);

        $result3['id'] = $fetchs3->id;
        $result3['prjm_id'] = $fetchs3->prjm_id;
        $result3['dtlmsg'] = $fetchs3->dtlmsg;
        $result3['approve_date'] = $fetchs3->approve_date;
        $result3['status'] = $fetchs3->status;
        $result3['approve_by'] = $emp_name;

        array_push($response3,$result3);
    }

    http_response_code(200);
    $result['status'] = "200";
    $result['message'] = "Credential Matched.";
    $result['records'] = $response1;  
    $result['materials'] = $response2;
    $result['approvalTrials'] = $response3;
     
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
    $result['records'] = '';
    $result['materials'] = '';
}

echo json_encode($result);