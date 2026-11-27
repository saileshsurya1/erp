<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
$data = json_decode(file_get_contents("php://input"));

$response=array();
$resultset=array();
 
if( !empty($data->emp_search_name)){   
	$emp_expence_name = $data->emp_search_name;
    $query="SELECT `id`, `fullname` FROM `mstr_emp` WHERE `fullname` like '$emp_expence_name%' ";
	$resultqry=mysqli_query($con , $query);
	$response=array();
	$response1=array();
	if(mysqli_num_rows($resultqry) > 0) 
	{	
		while($data = mysqli_fetch_array($resultqry))
		{
			$empid=$data['id'];
			$empcode="SELECT * from hr_assign_department where empname_id ='$empid' "; 
			$empcodequery=mysqli_query($con,$empcode);
			$empcodedata=mysqli_fetch_object($empcodequery);
			if(mysqli_num_rows($empcodequery) > 0){
					$emp_code = $empcodedata->emp_cre_id;
			}else{
				$emp_code = "NA";
			}
			$deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$empid' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$empid')");
			$fetchdept = mysqli_fetch_object($deptquery);
			$dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id)'");	
			$fetchdptnm = mysqli_fetch_object($dptnmquery);		
			$department = $fetchdptnm->dept_name;		
			$result2['ID']= $empid;
			$result2['Empl_Name']= $data['fullname'];
			$result2['Empl_Code']= $emp_code;
			$result2['Dept_Id']= $empcodedata->department_id;
			$result2['Dept_Name']= $department;
			$resultset = array("ID" => $data['id'],"Empl_Name" =>$data['fullname'],"Empl_Code" =>$emp_code, "Dept_Id" =>$empcodedata->department_id, "Dept_Name" =>$department);
			array_push($response,$resultset);
		}
    }
}else{
$sql = "SELECT `id`,`fullname` from mstr_emp";
$resqry=mysqli_query($con,$sql);
$i=0;
while($dataqry=mysqli_fetch_array($resqry))
	{ 
	    $i++;
	    $idname= $dataqry['id'];
	    $empname= $dataqry['fullname'];
		$empexp = array("ID" => $idname, "Empl_Name" =>$empname);
		array_push($response, $empexp);
	} 
// $res = $con -> query($sql);
// $resultset = $res -> fetch_all(MYSQLI_ASSOC);
}

$result['status'] = "200";
$result['message'] = "Credential Matched.";
$result['resultset'] = $response;

function utf8ize($d)
{ 
    if (is_array($d) || is_object($d))
        foreach ($d as &$v) $v = utf8ize($v);
    else
        return utf8_encode($d);

    return $d;
}


echo json_encode(utf8ize($result));


?>