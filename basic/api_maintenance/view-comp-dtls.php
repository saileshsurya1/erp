<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) && !empty($data->comp_id)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $comp_id = $data->comp_id;

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


        $sql="SELECT main_complaints.hid,main_complaints.cuscontact,main_complaints.complaint,main_complaints.usdhbtt,main_complaints.clsdur,main_complaints.created_on,prj_project.pname,prj_organisation.organisation,prj_project.ptype_org, prj_subproject.spname,prj_village.villagename, main_complain_mstr.cname,mstr_status.sname,prj_state.sname as state,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname FROM main_complaints 
            INNER JOIN prj_subproject ON main_complaints.sub_proj = prj_subproject.id 
            INNER JOIN prj_project ON prj_subproject.pid = prj_project.id 
            INNER JOIN prj_organisation ON prj_project.ptype_org = prj_organisation.id
            INNER JOIN prj_village ON prj_village.id = main_complaints.vid 
            INNER JOIN prj_state ON prj_state.id = prj_village.sid 
            INNER JOIN prj_district ON prj_district.id = prj_village.did 
            INNER JOIN prj_block ON prj_block.id = prj_village.bid 
            INNER JOIN prj_gpanchayat ON prj_gpanchayat.id = prj_village.gid 
            INNER JOIN main_complain_mstr ON main_complain_mstr.id = main_complaints.cid 
            INNER JOIN mstr_status ON mstr_status.id = main_complaints.complaint_status 
        WHERE main_complaints.id = '".$comp_id."'";

        

        $res = $con -> query($sql);

        // Fetch all
        $resultset = $res -> fetch_all(MYSQLI_ASSOC);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resultset'] = $resultset;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";   
        $result['resultset'] = array();
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
    $result['resultset'] = array();
}

echo json_encode($result);

?>