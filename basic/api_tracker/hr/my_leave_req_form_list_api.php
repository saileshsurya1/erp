<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
include_once 'function.php';
$data = json_decode(file_get_contents("php://input"));

if( !empty($data->user_id) && !empty($data->auth)){      

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $pm_id = $data->rtrn_id; 
    $frmdate = $data->frmdate; 
    $todate = $data->todate; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();
    $response4=array();
    $response5=array();
    $response6=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
                
                $chkattmnth = mysqli_query($con,"SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`='$user_id' GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1");
                $chkattmnthrw = mysqli_num_rows($chkattmnth);
                $chkattmnthrs = mysqli_fetch_object($chkattmnth);
                if($chkattmnthrw >0)
                {
                    $ldt =  $chkattmnthrs->dater;
                }
                else
                {
                    $ldt = '2020-12-31';
                }
                $result4['ldt']=$ldt;
                $disable_date = array();
                $sql_disble_date = mysqli_query($con,"SELECT x.created_by,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$user_id' AND x.first_approve_status !='2' AND y.cancel_status !='1' GROUP BY y.dated");
                //echo "SELECT x.created_by,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$_SESSION[ERP_SESS_ID]' GROUP BY y.dated";
                if(mysqli_num_rows($sql_disble_date) > 0){
                while($fetch_disble_date = mysqli_fetch_object($sql_disble_date)){
                    $disable_date[] = $fetch_disble_date->dated;
                    $result4['disabledate'] = $disable_date;
                 }
                }else{
                    $result4['disabledate']='';
                }
                array_push($response4,$result4);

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
                                                            WHERE x.name='$user_id' 
                                                            AND ((x.from_date BETWEEN '$first_dt' AND '$last_dt') OR (x.to_date BETWEEN '$first_dt' AND '$last_dt')) 
                                                            AND x.unique_id=y.unique_id AND y.dated BETWEEN '$first_dt' AND '$last_dt' 
                                                            AND (y.fullday='fullday' OR y.fullday='1' ) 
                                                            AND x.first_approve_status='1' AND y.cancel_status='0'");
                        $ftchflrw = mysqli_num_rows($ftchfl);
                        $ftchhl = mysqli_query($con,"SELECT DISTINCT y.dated FROM hr_leave_app x, hr_chk_leave y 
                                                            WHERE x.name='$user_id' AND x.from_date BETWEEN '$first_dt' AND '$last_dt' 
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
               
                $result3['name']=$mstrdata->fullname;
                $result3['mstrid']=$mstrdata->mstrid;
                $result3['srvc_id']=$mstrdata->id;
                $result3['dept_name']=$mstrdata->dept_name;
                $result3['department_id']=$mstrdata->department_id;
                $rpersonid=$mstrdata->reporting_person;
                $ftchhdname=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$rpersonid'");
                $ftchhdnamers=mysqli_fetch_object($ftchhdname);
                $result3['reporting_prsn']=$ftchhdnamers->fullname;
                $result3['dept_head']=$mstrdata->dept_head;
                $result3['location_name']=$mstrdata->lname;
                $result3['location_id']=$mstrdata->location_id;
                $result3['loc_type']=$mstrdata->loc_type;
                $result3['leave_balance']=$lvblnc;

               array_push($response2,$result3);
                //echo "SELECT y.dated,y.program FROM hr_holidays x,hr_common_holidays y WHERE x.unique_id = y.unique_id AND x.office='$mstrdata->location_id' GROUP BY dated";
               $sql_common = mysqli_query($con,"SELECT y.dated,y.program FROM hr_holidays x,hr_common_holidays y WHERE x.unique_id = y.unique_id AND x.office='$mstrdata->location_id' GROUP BY dated");

               if(mysqli_num_rows($sql_common) > 0 ){
                   $cmn = array();
                   
                   while($fetch_common = mysqli_fetch_object($sql_common)){
                       $date =  $fetch_common->dated;
                       $cmn[] = $date;
                   }
               }else{
                   $cmn[] = 0;
               }
               //print_r($cmn);
               $result5['holiday_list'] = $cmn;
               $sql_addtional = mysqli_query($con,"SELECT dated FROM hr_addional_holidays x,hr_holidays y WHERE y.id = x.holiday_id AND y.office='$mstrdata->location_id'  GROUP BY dated");

               if(mysqli_num_rows($sql_addtional) > 0 ){
                   $ntf=1;
                   $addtional = array();
                   while($fetch_addtional = mysqli_fetch_object($sql_addtional)){
                       $dated =  $fetch_addtional->dated;
                       $addtional[] = $dated;
                   }
               }else{
                   $addtional[] = 0;
               }
               $sql_check_emp = mysqli_query($con,"SELECT x.created_by,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id=y.unique_id AND x.created_by='$user_id' AND first_approve_status !='2' AND y.cancel_status !='1' GROUP BY y.dated");
               $sql_chk = mysqli_query($con,"SELECT loc_type FROM hr_location WHERE id = '$mstrdata->location_id'");
                $fetch_chk  = mysqli_fetch_object($sql_chk);
               if(mysqli_num_rows($sql_check_emp) > 0 ){
                $emp = array();
                    while($fetch_check_emp = mysqli_fetch_object($sql_check_emp)){
                        $dated =  $fetch_check_emp->dated;
                        $emp[] = $dated;
                    }
                }else{
                    $emp[] = 0;
                }
                $Date1 = $frmdate; 
                $Date2 = $todate; 
                $array = array(); 
                $Variable1 = strtotime($Date1); 
                $Variable2 = strtotime($Date2); 
                for($currentDate = $Variable1; $currentDate <= $Variable2;  	
                $currentDate += (86400)) {       
                $Store = date('Y-m-d', $currentDate); 
                $array[] = $Store; 
                } 
               foreach($array as $key => $value){ 
                if($fetch_chk->loc_type == "office"){ 
                    if (in_array($value,$cmn)) {
                        $yr = date('Y', strtotime($value));
                        $resultrs = dynamicAccess($con);
                        //echo "SELECT y.program FROM hr_holidays x, hr_common_holidays y WHERE x.unique_id=y.unique_id AND x.year='$yr' AND x.office='$resultrs[6]' AND y.dated='$value' ";
                        $daynm = mysqli_query($con,"SELECT y.program FROM hr_holidays x, hr_common_holidays y WHERE x.unique_id=y.unique_id AND x.year='$yr' AND x.office='$resultrs[6]' AND y.dated='$value' ");
                        $daynmrs = mysqli_fetch_object($daynm);
                        $dynm = $daynmrs->program;
                        $result6['holiday_date']= $value;
                        $result6['holiday_val']= "Holiday";
                        $result6['holiday_desc']= $dynm;
                    }
                    elseif (in_array($value,$addtional)) {
                       
                        $yrr = date('Y', strtotime($value));
                       $addhlnm = mysqli_query($con,"SELECT program FROM hr_addional_holidays  WHERE dated='$value' ");
                       $addhlnmrs = mysqli_fetch_object($addhlnm);
                       $dynm2 = $addhlnmrs->program;
                       $result6['holiday_date']= $value;
                       $result6['holiday_val']= "Holiday";
                       $result6['holiday_desc']= $dynm2;
                    }
                    else{
                        $result6['holiday_date']= $value;
                        $result6['holiday_val']= "Not Holiday";
                        $result6['holiday_desc']= "";
                    }
                }
                if($fetch_chk->loc_type == "project"){ 
                      if(in_array($value,$emp)){
                        $result6['holiday_date']= $value;
                        $result6['holiday_val']= "Holiday";
                        $result6['holiday_desc']= "";
                      }else{
                        $result6['holiday_date']= $value;
                        $result6['holiday_val']= "Not Holiday";
                        $result6['holiday_desc']= "";
                      }
                }
                
                array_push($response6,$result6);

               }
               

         


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data_details'] = $response2;
        $result['disable_dates'] = $response4;
        $result['holiday_dates'] = $response6;
        //$result['addn_holiday-dates'] = $addtional;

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