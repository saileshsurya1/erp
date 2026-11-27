<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
$data = json_decode(file_get_contents("php://input"));

if( !empty($data->id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $id = $data->id; 
    $req = $data->req; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


                  $sql = mysqli_query($con,"SELECT y.*,x.unique_id AS uniq,x.reject_msg FROM  hr_leave_cancel x,hr_leave_app y WHERE x.id='$id' AND x.lv_app_req='$req' AND x.lv_app_req=y.req_no");
                              
                  $fetch = mysqli_fetch_object($sql);
                    $eid=$fetch->name;
                    $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid'");
                    $res = mysqli_fetch_object($qry);
                    $a = $res->mstr_ref_id;
                    if($a == 0){
                  $ftchfrmsrvc = mysqli_query($con, "SELECT x.id, x.fullname,z.dept_name, k.lname, y.reporting_person FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid'");
                  $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
                    } else {
                  $ftchfrmsrvc = mysqli_query($con, "SELECT x.id, x.fullname,y.dept_head,z.dept_name, k.lname, y.reporting_person FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$a'");
                  $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
                }
                $result2['fullname']= $mstrdata->fullname;
                $result2['dept_name']= $mstrdata->dept_name;
                $dhead = $mstrdata->reporting_person;
                $rperson = $mstrdata->reporting_person;
                $deph_name=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$rperson'");
                $deph_namers=mysqli_fetch_object($deph_name);
                $reportingprsn= $deph_namers->fullname;
                $result2['reportingprsn']= $reportingprsn;
                $result2['lname']= $mstrdata->lname;
                $result2['lv_type']= $fetch->lv_type;
                $result2['req_no'] = $fetch->req_no;
                if($fetch->reject_msg != ''){ 
                   $rejmsg= $fetch->reject_msg;
                     }
                $result2['rejmsg'] = $rejmsg;    
                array_push($response,$result2);


              $sql_appliedsql="SELECT * FROM hr_chk_lv_cancel WHERE unique_id='$fetch->uniq'";
              $sql_applied = mysqli_query($con,$sql_appliedsql);
            while($fetch_applied = mysqli_fetch_object($sql_applied)){
               $result3['dated']= $fetch_applied->dated;
               $result3['full_day']= $fetch_applied->fullday;
               $result3['first_half']= $fetch_applied->first_half;
               $result3['second_half']= $fetch_applied->second_half;
               array_push($response2,$result3);
         }

         $sql3 = "SELECT hr_leave_cancel_history.*,mstr_emp.fullname FROM hr_leave_cancel_history INNER JOIN mstr_emp ON mstr_emp.id = hr_leave_cancel_history.action_by  WHERE hr_leave_cancel_history.lv_id = '$id' ";
        $res = mysqli_query($con, $sql3);
        $aprvTrail = mysqli_fetch_all($res, MYSQLI_ASSOC);

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['all_details'] = $response;
        $result['leave_applied'] = $response2;
        $result['apprvTrail'] = $aprvTrail;
        //$result['query']=$sql_appliedsql;
       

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