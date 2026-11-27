<?php
// Set response headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
// DB connection
include_once '../../../config.php';
$data = json_decode(file_get_contents("php://input"));
// Preload all employee names
$response = [];
$response1 = [];
if(isset($data->user_id)){
  $nm = $data->user_id;
  $sql = "SELECT * FROM hr_assign_department WHERE empname_id='$nm' AND `status`='1'";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0)
  {
    $row = mysqli_fetch_object($res);
    $empcode=$row->emp_cre_id;
  }else{
    $empcode="NA";
  }
  // empdepthd
  $res = mysqli_query($con, "SELECT dept_head FROM mstr_emp_type WHERE `emp_id`='$nm' AND status='1'");
  if(mysqli_num_rows($res) > 0) 
  {
    $row = mysqli_fetch_object($res);
    $sql=mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$row->dept_head'  AND status='1'");
    $data=mysqli_fetch_object($sql);
    $empdepthd= $data->fullname;   
  }else{
    $empdepthd="NA";
  }

  // empprjcord
  $res = mysqli_query($con, "SELECT prj_co from mstr_emp_type where `emp_id`='$nm' and status='1'");
  if(mysqli_num_rows($res) > 0) 
  {
     $row = mysqli_fetch_object($res);

     if($row->prj_co!=0){

      $sql=mysqli_query($con, "SELECT fullname from mstr_emp where id='$row->prj_co'  and status='1'");
      $data=mysqli_fetch_object($sql);    
      $empprjcord=$data->fullname;
     }else
     {
       $empprjcord="NA";
     }
  }else{
    $empprjcord="NA";
  }
  //emptype
  $res = mysqli_query($con, "SELECT emp_type from mstr_emp_type where `emp_id`='$nm'  and status='1'");
  if(mysqli_num_rows($res) > 0) 
  {
     $row = mysqli_fetch_object($res);
     $row->emp_type;
     if($row->emp_type=='0')
     {
       $emptype="Site Employee";
     }else{
      $emptype="Office Employee";
     }  
  }else{
    $emptype="NA";
  }
    $list = array("employee_code"=>$empcode,"emp_dept_head"=>$empdepthd,"emp_type"=>$emptype,"emp_pro_cordinator"=>$empprjcord);
    array_push($response, $list);
    $response1['status'] = 'success';
    $response1['employee_details'] = $response;
    $response1['message'] = 'Employee details successfully retrieved';
} else{
    $response1['status'] = 'failed';
    $response1['employee_details'] = [];
    $response1['message'] = 'user_id is requrired';
}
// Output JSON
echo json_encode($response1);
 ?>