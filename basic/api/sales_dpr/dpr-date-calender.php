<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth)){    

    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $date = $data->date; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
        $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$user_id'");
        $res = mysqli_fetch_object($qry);
        $m_ref = $res->mstr_ref_id;
        if($m_ref == 0){
                    $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$user_id'");
        } else {
                    $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");
        }
        $afmstrdata = mysqli_fetch_object($ftchmstrdata);

        if (!$afmstrdata) {
            $result['status'] = "404";
            $result['message'] = "Employee service details not found.";
            echo json_encode($result);
            exit;
        }
        
        $loc_id = $afmstrdata->location_id;
        $dept_id = $afmstrdata->department_id;
        $location_type = $afmstrdata->loc_type;
        $curmonth = date('m');
        $lastmonth = date('m', strtotime('-1 month'));
            if ($curmonth == '01') {
                $current_year = date('Y') - 1;
            } else {
                $current_year = date('Y');
            }
            $ftchatdmonth = mysqli_query($con,"SELECT x.id, x.fyear, x.fmonth,y.unique_id FROM hr_attendance_appr_details x, hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND y.mstr_id='$user_id' AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1");

            $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
            $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
            {
                $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                $month;
                $date = new DateTime($month);
                $date->modify('last day of this month');
                $ldt1 = $date->format('Y-m-d');
                $ldt = $ldt1;
            }
            else{
                $ldt = '2020-12-31';
            }
            $disable_date = array();
            $att_date = array();
            $resultarr= array();
               $link_attendance = mysqli_query(
                        $con,
                        "SELECT pdate 
                         FROM hr_attendance_mstr 
                         WHERE mstr_emp_id='$user_id' 
                         AND loc_type='office'"
                    ) or die("Attendance Query Error: " . mysqli_error($con));
                while($fetch_link_attendance = mysqli_fetch_object($link_attendance)){
                $att_date[] = $fetch_link_attendance->pdate;
                }
            $sql_disble_date = mysqli_query($con,"SELECT * FROM `additional_dpr` WHERE created_by='$user_id' AND status !='3'  GROUP BY pdate");
               if (mysqli_num_rows($sql_disble_date) > 0) {
                     while($fetch_disble_date = mysqli_fetch_object($sql_disble_date)){
                        $disable_date[] = $fetch_disble_date->pdate;
                     }
                    $resultarr = array_merge($att_date, $disable_date);
                }else{

                    $resultarr[] = '';
                }

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";       
        $result['dpr_date'] = $resultarr; 
        $result['loc_type'] = $location_type;       
        $result['joining_date'] = $afmstrdata->date_of_joining;
        // $sql2="SELECT * FROM main_dpr WHERE created_by ='$user_id' AND pdate ='$date' AND status <> '3'";
        // $result2 = mysqli_query($con,$sql2); 
        // $count2= mysqli_num_rows($result2);
      
        // if($count2 > 0){
        //     $result['status'] = "406";
        //     $result['message'] = "Date Not Available";
        // }
        // else{
        //     $result['status'] = "202";
        //     $result['message'] = "Date Available";
        // }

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