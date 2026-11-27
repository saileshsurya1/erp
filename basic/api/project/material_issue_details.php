<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include('../../approvalmatrixfunction.php');
//include_once('../functions.php');

$data = json_decode(file_get_contents("php://input"));

if( !empty($data->id)){   
    $result1 = array();
    $result2 = array();
    $response1 = array();
    $response2 = array(); 

    $gid = $data->id; 



    $sqlwrkval="SELECT x.*,y.organisation,z.vendor_name,c.drvr_nm,c.vhcl_no,c.drvr_nmbr,c.rcvd_by,a.inventory_name,b.fullname,de.fullname as rcvByN, p.pname, s.spname FROM `prj_material_rqst` x,
    prj_organisation y,prj_vendor z,prj_inventory a,mstr_emp b,mstr_emp de,prj_mtrl_issue c,prj_mtrl_issue_details d, prj_project p, prj_subproject s
    WHERE  y.`id` = x.`orgn_id` AND z.id=x.vndr_id AND a.id=x.godown AND b.id=x.req_by AND c.unique_id=d.unique_id AND 
    c.rcvd_by=de.id and c.id='$gid' and d.reqno=x.req_no limit 1";

    $sql_fetch = mysqli_query($con,$sqlwrkval);
    while($fetchs=mysqli_fetch_object($sql_fetch)){
        $req_emp_host = $fetchs->req_by;
        $req_emp_name = getAllemployeedetails($con, $req_emp_host);

        $recv_emp_host = $fetchs->rcvd_by;
        $recv_emp_name = getAllemployeedetails($con, $recv_emp_host);

        $result1['id'] = $fetchs->id;
        $result1['unique_id'] = $fetchs->unique_id;
        $result1['req_no'] = $fetchs->req_no;
        $result1['date_req'] = $fetchs->date_req;
        $result1['first_stage_aprrove'] = $fetchs->first_stage_aprrove;
        $result1['created_on'] = $fetchs->created_on;
        $result1['matrl_status'] = $fetchs->matrl_status;
        $result1['organisation'] = $fetchs->organisation;
        $result1['vendor_name'] = $fetchs->vendor_name;
        $result1['drvr_nm'] = $fetchs->drvr_nm;
        $result1['vhcl_no'] = $fetchs->vhcl_no;
        $result1['drvr_nmbr'] = $fetchs->drvr_nmbr;
        $result1['inventory_name'] = $fetchs->inventory_name;
        $result1['fullname'] = $req_emp_name;
        $result1['rcvByN'] = $recv_emp_name;

        array_push($response1,$result1);
    }




    //$ftch1 = mysqli_fetch_all($sql_fetch,MYSQLI_ASSOC);


    $sqlwrkval="SELECT y.*, z.`material_name` FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y, `prj_material` z 
    WHERE x.`id` = $gid AND x.`unique_id` = y.`unique_id` AND y.`matid` = z.`id` ";

    $sql_fetch = mysqli_query($con,$sqlwrkval);
    $ftch2 = mysqli_fetch_all($sql_fetch,MYSQLI_ASSOC);


    /*$sqlwrkval="SELECT drvr_nm,vhcl_no,drvr_nmbr FROM prj_mtrl_issue WHERE id = '$gid' ";

    $sql_fetch = mysqli_query($con,$sqlwrkval);
    $ftch3 = mysqli_fetch_all($sql_fetch,MYSQLI_ASSOC);*/


    $sqlwrkvals="SELECT prj_mtrl_issue_aprrove.*,mstr_emp.fullname as approvername from prj_mtrl_issue_aprrove INNER JOIN mstr_emp ON prj_mtrl_issue_aprrove.approve_by = mstr_emp.id where prjm_id='$gid'";

    $sql_fetchs = mysqli_query($con,$sqlwrkvals);
    while($fetch=mysqli_fetch_object($sql_fetchs)){
        $emp_host = $fetch->approve_by;
        $emp_name = getAllemployeedetails($con, $emp_host);

        $result2['id'] = $fetch->id;
        $result2['prjm_id'] = $fetch->prjm_id;
        $result2['dtlmsg'] = $fetch->dtlmsg;
        $result2['approve_by'] = $fetch->approve_by;
        $result2['approve_date'] = $fetch->approve_date;
        $result2['status'] = $fetch->status;
        $result2['approvername'] = $emp_name;
        array_push($response2,$result2);
    }

    //$ftch3 = mysqli_fetch_all($sql_fetch,MYSQLI_ASSOC);

            


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['dtls'] = $response1;
        $result['material'] = $ftch2;
        $result['appr_trail'] = $response2;

}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>