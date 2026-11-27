<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
//include_once('../functions.php');
date_default_timezone_set("Asia/Calcutta");
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth)){    

    $result1 = array();
    $response1 = array();
    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result2 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result2);
    if($count1 > 0){ 

        //  `main_sitereports` Table Insert
		$sql = "SELECT x.id, x.pmr_no, x.date_req, x.unique_id, x.orgn_id, x.godown_id, o.organisation, i.inventory_name, y.pname, z.spname, d.fullname, e.vendor_name, f.sub_bms, x.first_stage_aprrove, x.rspn_by_id FROM prj_mtrl_rtrn_gdwn AS x INNER JOIN prj_project AS y ON x.prj_id = y.id INNER JOIN prj_subproject AS z ON x.sp_id = z.id INNER JOIN prj_vendor AS e ON x.vndr_id = e.id INNER JOIN prj_sub_bms AS f ON x.bms = f.id INNER JOIN mstr_emp AS d ON x.rspn_by_id = d.id INNER JOIN prj_organisation AS o ON x.orgn_id = o.id INNER JOIN prj_inventory AS i ON x.godown_id = i.id WHERE x.rspn_by_id = '$user_id' ORDER BY x.created_on DESC";
		
		 
		$resultSet = mysqli_query($con, $sql);
		
        while($fetchs1 =mysqli_fetch_object($resultSet)){
            
            $emp_host = $fetchs1->rspn_by_id;
            $emp_name = getAllemployeedetails($con, $emp_host);
            
            $result1['id'] = $fetchs1->id;;
            $result1['pmr_no'] = $fetchs1->pmr_no;
            $result1['date_req'] = $fetchs1->date_req;
            $result1['unique_id'] = $fetchs1->unique_id;
            $result1['orgn_id'] = $fetchs1->orgn_id;
            $result1['godown_id'] = $fetchs1->godown_id;
            $result1['organisation'] = $fetchs1->organisation;
            $result1['inventory_name'] = $fetchs1->inventory_name;
            $result1['pname'] = $fetchs1->pname;
            $result1['spname'] = $fetchs1->spname;
            $result1['fullname'] = $emp_name;
            $result1['vendor_name'] = $fetchs1->vendor_name;
            $result1['sub_bms'] = $fetchs1->sub_bms;
            $result1['first_stage_aprrove'] = $fetchs1->first_stage_aprrove;
            
            array_push($response1,$result1);
        }

        // Fetch all
        //$results = mysqli_fetch_all($resultSet, MYSQLI_ASSOC);
		
        $msg="Material Issued Successfully.";	
        $history="-2";
		


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['records'] = $response1;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
        $result['records'] = '';
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
    $result['records'] = '';
}

echo json_encode($result);

?>