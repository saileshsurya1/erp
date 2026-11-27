<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth)&& !empty($data->edit_id)){      

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $edit_id = $data->edit_id; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();
    
    $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$user_id'");
    $res = mysqli_fetch_object($qry);
    $a = $res->mstr_ref_id;
    if($a == 0){
    
    $ftchfrmsrvc = mysqli_query($con, "SELECT x.id as mstrid, x.fullname,y.id,y.department_id, y.dept_head, y.location_id, z.dept_name, k.lname, k.loc_type, y.reporting_person FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$user_id'");
    $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
      
    } else {
      
    $ftchfrmsrvc = mysqli_query($con, "SELECT x.id as mstrid, x.fullname,y.id,y.department_id, y.dept_head, y.location_id, z.dept_name, k.lname, k.loc_type, y.reporting_person FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$a'");
    $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
    
    
    }
    
    $ftchlvblnc = mysqli_query($con,"SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$mstrdata->id' ORDER BY `id` DESC LIMIT 1");
    $ftchlvblncrs = mysqli_fetch_object($ftchlvblnc);
    $ftchlvblncrw = mysqli_num_rows($ftchlvblnc);
    if($ftchlvblncrw > 0)
    {
             $timestamp    = date('Y-m-d');
             $first_dt = date('Y-m-01', $timestamp);
             $last_dt  = date('Y-m-t', $timestamp);

         $ftchfl = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y 
                                               WHERE x.name='$session_id' 
                                               AND ((x.from_date BETWEEN '$first_dt' AND '$last_dt') OR (x.to_date BETWEEN '$first_dt' AND '$last_dt')) 
                                               AND x.unique_id=y.unique_id AND y.dated BETWEEN '$first_dt' AND '$last_dt' 
                                               AND (y.fullday='fullday' OR y.fullday='1' ) 
                                               AND x.first_approve_status='1' AND y.cancel_status='0'");
         $ftchflrw = mysqli_num_rows($ftchfl);
         $ftchhl = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y 
                                              WHERE x.name='$session_id' AND x.from_date BETWEEN '$first_dt' AND '$last_dt' 
                                              AND x.unique_id=y.unique_id AND y.dated BETWEEN '$first_dt' AND '$last_dt' 
                                              AND ((y.first_half='1st_half' OR y.first_half='0.5') OR (y.second_half='2nd_half' OR y.second_half='0.5')) 
                                              AND x.first_approve_status='1' AND (x.cncl_status='0' OR x.cncl_status='2')");
        $ftchhlrw = mysqli_num_rows($ftchhl);
        $ttllv = $ftchflrw + $ftchhlrw;
        $lvblnc = $ftchlvblncrs->monthly_ob - $ttllv;
        if($ftchlvblncrs->monthly_ob >= $ttllv)
        {
            $nopdylv = $ttllv;
            $nounpdylv = 0;
        }
        else{
            $nopdylv = $ftchlvblncrs->monthly_ob;
            $nounpdylv = $ttllv - $ftchlvblncrs->monthly_ob;
        }
        
    }
    else{
        $lvblnc = 0;  
        $nopdylv = 0;
        $nounpdylv = 0;
    }


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 



            $sql_edt = mysqli_query($con,"SELECT * FROM hr_leave_app WHERE id = '$edit_id'");
            $fetch_edt = mysqli_fetch_object($sql_edt);

                if(isset($edit_id)){$emp_id= $fetch_edt->name;}else{$emp_id= $mstrdata->mstrid;}
                $result3['emp_id']=$emp_id;
                $result3['emp_name']=$mstrdata->fullname;
                if(isset($edit_id)){$service_id= $fetch_edt->srvc_id;}else{$service_id= $mstrdata->id;}
                $result3['srvc_id']=$service_id;
                $result3['dept_name']=$mstrdata->dept_name;
                if(isset($edit_id)){$dept_id= $fetch_edt->dept;}else{$dept_id= $mstrdata->department_id;}
                $result3['dept_id']=$dept_id;
                 $rpersonid=$mstrdata->reporting_person;
                 $ftchhdname=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$rpersonid'");
                 $ftchhdnamers=mysqli_fetch_object($ftchhdname);
                $result3['reporting_prsn']=$ftchhdnamers->fullname;
                if(isset($edit_id)){$rprt_prsn= $fetch_edt->dept_head;}else{ $rprt_prsn= $mstrdata->dept_head;}
                $result3['reporting_prsn_id']=$rprt_prsn;
                $result3['location_name']=$mstrdata->lname;
                if(isset($edit_id)){$loc_id= $fetch_edt->location;}else{ $loc_id= $mstrdata->location_id;}
                $result3['location_id']=$loc_id;
                $result3['lv_type']=$fetch_edt->lv_type;
                $result3['from_date']=$fetch_edt->from_date;
                $result3['to_date']=$fetch_edt->to_date;
                if(isset($edit_id)){$loc_type= $fetch_edt->type;}else{ $loc_type= $mstrdata->loc_type;}
                $result3['loc_type']=$loc_type;
                $result3['leave_balance']=$fetch_edt->lv_balance;
                $result3['full_day']=$fetch_edt->fullday;
                $result3['half_day']=$fetch_edt->halfday;
                $result3['total_leave_apply']=$fetch_edt->t_lv_apply;
                $result3['reason_of_leave']=$fetch_edt->res_of_lv;
                $result3['unique_id']=$fetch_edt->unique_id;
                array_push($response2,$result3);

                $unique_id=$fetch_edt->unique_id;
                $sqlwrkval="SELECT * FROM hr_chk_leave WHERE hr_chk_leave.unique_id = '$unique_id'";
                $res = $con -> query($sqlwrkval);
                $resultset = $res -> fetch_all(MYSQLI_ASSOC);


        
         


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";

        $result['data_details'] = $response2;
        $result['leave_details'] = $resultset;

        //$result['query'] = $mtrqry;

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