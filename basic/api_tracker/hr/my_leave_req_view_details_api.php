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
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 


                $qry2="SELECT * FROM  hr_leave_app x WHERE id='$id'";
                $sql = mysqli_query($con,$qry2);
                $fetch = mysqli_fetch_object($sql);
                $eid=$fetch->name;
                
                $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid'");
                $res = mysqli_fetch_object($qry);
                $a = $res->mstr_ref_id;
                if($a == 0){
                
                $ftchfrmsrvc = mysqli_query($con, "SELECT x.id, x.fullname,z.dept_name, k.lname, y.reporting_person,za.organisation FROM mstr_emp x, hr_employee_service_register y, hr_department z, prj_organisation za, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.org_nm= za.id AND y.location_id=k.id AND x.id='$eid'");
                $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
                    
                } else {
                    
                $ftchfrmsrvc = mysqli_query($con, "SELECT x.id, x.fullname,y.dept_head,z.dept_name, k.lname, y.reporting_person,za.organisation FROM mstr_emp x, hr_employee_service_register y, hr_department z, prj_organisation za, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.org_nm= za.id AND y.location_id=k.id AND y.ref_id='$a'");
                $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
            
                }
                $result2['fullname']= $mstrdata->fullname;
                $result2['organisation']= $mstrdata->organisation;
                $result2['dept_name']= $mstrdata->dept_name;
                $dhead = $mstrdata->reporting_person;
                $deph_name=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$dhead'");
                $deph_namers=mysqli_fetch_object($deph_name);
                $reportingprsn= $deph_namers->fullname;
                $result2['reportingprsn']= $reportingprsn;
                $result2['lname']= $mstrdata->lname;
                $result2['lv_type']= $fetch->lv_type;
                $result2['from_date']= $fetch->from_date;
                $result2['to_date']= $fetch->to_date;
                $result2['type']= $fetch->type;
                $result2['lv_duration']= $fetch->lv_duration;
                $result2['fullday']= $fetch->fullday;
                $result2['halfday']= $fetch->halfday;
                $result2['lv_balance']= $fetch->lv_balance;
                $result2['t_lv_apply']= $fetch->t_lv_apply;
                $result2['no_of_paid']= $fetch->no_of_paid;
                $result2['no_of_unpaid']= $fetch->no_of_unpaid;
                $result2['res_of_lv']= $fetch->res_of_lv;

                array_push($response,$result2);


            $sql_applied = mysqli_query($con,"SELECT * FROM hr_chk_leave WHERE unique_id='$fetch->unique_id'");
            while($fetch_applied = mysqli_fetch_object($sql_applied)){
               $result3['dated']= $fetch_applied->dated;
               $fullday= $fetch_applied->fullday; if($fetch_applied->fullday !='' && $fetch_applied->cancel_status == '1'){$fullday="Canceled";}
               $result3['full_day']= $fullday;
               $frststhlf= $fetch_applied->first_half;if($fetch_applied->first_half !='' && $fetch_applied->cancel_status == '1'){$frststhlf="Canceled";}
               $result3['frststhlf']= $frststhlf;
               $scndhlf= $fetch_applied->second_half;if($fetch_applied->second_half !='' && $fetch_applied->cancel_status == '1'){$scndhlf="Canceled";}
               $result3['second_half']= $scndhlf;
               array_push($response2,$result3);
         }
           if($fetch->reject_msg != ''){
             $rejectmsg= $fetch->reject_msg;
               }

        $sql3 = "SELECT hr_leave_app_history.*,mstr_emp.fullname FROM hr_leave_app_history INNER JOIN mstr_emp ON mstr_emp.id = hr_leave_app_history.action_by  WHERE hr_leave_app_history.lv_id = '$id' ";
        $res = mysqli_query($con, $sql3);
        $aprvTrail = mysqli_fetch_all($res, MYSQLI_ASSOC);
        

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['all_details'] = $response;
        $result['leave_applied'] = $response2;
        $result['reject_msg'] = $rejectmsg;
        $result['apprvTrail'] = $aprvTrail;
        //$result['query']=$qry2;
       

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