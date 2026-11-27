<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
$data = json_decode(file_get_contents("php://input"));

if( !empty($data->user_id) && !empty($data->auth)){      

    $user_id = $data->user_id;
    $auth = $data->auth;

    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response2=array();
    $response3=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
                //$result = dynamicAccess($con);
                $ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$user_id'");
                $ftchres = mysqli_fetch_object($ftchqry);
                $nm = $ftchres->fullname;     

                $resultqr = mysqli_query($con,"SELECT * FROM `hr_mstr_deductions` WHERE `status` = '1'");
                $colnames=array();
                while($fetch1=mysqli_fetch_object($resultqr))
                { 
                    $disable_date[]=$fetch1->deduction_type;
                    $result2['colnames']=$disable_date;
                }                                 
                array_push($response3,$result2);
                $deptp= mysqli_query($con, "SELECT z.`basic` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = '$user_id' UNION ALL SELECT  z.`basic` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` AND k.`id` = '$user_id'");
                                       $ftpdept= mysqli_fetch_object($deptp);

                                       $basic = (int)str_replace(',', '',$ftpdept->basic);    
                $abc="SELECT x.*, y.`month`, y.`id` as rowId FROM `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND y.`f_appr` = '3' AND x.`emp_id` = '$user_id' ORDER BY y.`id` DESC";
                $viewquery = mysqli_query($con, "SELECT x.*, y.`month`, y.`id` as rowId FROM `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND y.`f_appr` = '3' AND x.`emp_id` = '$user_id' ORDER BY y.`id` DESC");

                    $i = 1;
                    while ($fetchview =mysqli_fetch_object($viewquery)) {
                            $time = explode('-', $fetchview->month);
                            $d=cal_days_in_month(CAL_GREGORIAN,$time[1],$time[0]);

                            $last_date = $fetchview->month.'-'.$d.' 00:00:00';  

                            $query7 = mysqli_query($con,"SELECT x.`pd` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`pyear` = '$time[0]' AND x.`pmonth` = '$time[1]' AND x.`mstr_id` = '$user_id'"); 
                            $count1 = mysqli_num_rows($query7);
                            if($count1 > 0) {
                            $exp7 = mysqli_fetch_object($query7);
                            $working_days =  $exp7->pd;
                            }else{
                                $working_days =  0;
                            }  

                            if (isset($fetchview->console) && ($fetchview->console=='No' || $fetchview->console=='n/a')) {
                                $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                $exp1 = mysqli_fetch_object($query1);
                                $epf_rate = $exp1->value;
                                $epf = $basic*$epf_rate/100;                           
                                $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                $exp2 = mysqli_fetch_object($query2);
                                $esi_rate = $exp2->value;                         
                                $gross =  ($fetchview->ctc - $epf) * 100 / (100 + $esi_rate);
                                $gross2 = $fetchview->ctc - $epf;
                                $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                $exp3 = mysqli_fetch_object($query3);
                                $esi_upto = $exp3->value;
                                if($gross2>$esi_upto) {                            
                                $total_gross = $gross2;
                                $esi_appli = 'No';
                                $esi_emye = 0;
                                $esi_empr=0;
                                }  else {
                                $total_gross = $gross;
                                $esi_appli = 'Yes';
                                $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                                $exp4 = mysqli_fetch_object($query4);
                                $esi_emye = $total_gross * $exp4->value/100;
                                $esi_empr = $gross*$esi_rate/100;         
                                }
                                } else{ $epf = 0; $esi = 0; $esi_emye=0; $esi_empr=0; }

                            $total_gross1 = $total_gross/$d*$working_days;
                                $esi_emye1 = $esi_emye/$d*$working_days;
                                $sp1 = (float)$total_gross1 - ((float)$fetchview->basic + (float)$fetchview->hra + (float)$fetchview->ca + (float)$fetchview->ma);
                                
                                $net = $total_gross1 - ($esi_emye1 + $fetchview->epf + $fetchview->s_adv + $fetchview->l_adv + $fetchview->ast_fin);    

              
               
                            $result3['id']=$fetchview->id;
                                if (isset($fetchview->req_id)){ 
                                    $month= $fetchview->month; 
                                }
                            $result3['month']=$month;
                                $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$fetchview->location_id'");
                                $ftploc= mysqli_fetch_object($locp);                                      
                                $location= $ftploc->lname; 
                            $result3['location']=$location;
                            $result3['grade']=$fetchview->grade;
                                if (isset($fetchview->console)) { 
                                    $console= $fetchview->console; 
                                } 
                            $result3['console']=$console;
                                if (isset($fetchview->epfappli)) { 
                                    $pf= $fetchview->epfappli; 
                                } 
                            $result3['pf']=$pf;
                            $result3['ctc']=$fetchview->ctc;
                            $result3['pay_days']=$fetchview->pay_days;
                            $result3['ctc_pay']=$fetchview->ctc_pay;
                            $result3['basic']=$fetchview->basic;
                            $result3['hra']=$fetchview->hra;
                            $result3['ca']=$fetchview->ca;
                            $result3['ma']=$fetchview->ma;
                            $result3['sp']=round($sp1);
                            $result3['gross']=round($total_gross1);
                            $result3['esi_emye']=round($esi_emye/$d*$working_days);
                            $result3['epf_emye']=round($fetchview->epf);
                            $result3['esi_empr']=round($esi_empr/$d*$working_days);
                            $result3['epf_empr']=round($fetchview->epf);
                            $result3['sal_adv']=$fetchview->s_adv;
                            $result3['loan_adv']=$fetchview->l_adv;
                            $result3['ast_fin']=$fetchview->ast_fin;
                            $result3['net_sal']=$fetchview->net;
                            $result3['intencive']=$fetchview->inc;
                            $result4 = mysqli_query($con,"SELECT * FROM `hr_mstr_deductions` WHERE `status` = '1'");
                            $total_appr_amount = 0;
                            while($fetch3=mysqli_fetch_object($result4))
                                {
                                    $result2 = mysqli_query($con,"SELECT * FROM `hr_employee_salary_deduction` WHERE `req_id` = '$fetchview->rowId' AND `emp_id` = '$user_id' AND `meta_key` = '$fetch3->id' "); 
                                    $count1 = mysqli_num_rows($result2); 
                                    if($count1 > 0) {    
                                            $fetch2=mysqli_fetch_object($result2);
                                            $colval= $fetch2->meta_value;$appr_amount = $fetch2->meta_value;
                                    } 
                                    else{ 
                                        $colval= $appr_amount = 0;
                                    }  
                                    $total_appr_amount = $total_appr_amount + round($appr_amount);
                                }   
                            $result3['col_val']=$colval;
                            $result3['net']=round($net - $total_appr_amount);
                    array_push($response2,$result3);
                    }
                    
              
         


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data'] = $response3;
        $result['data_details'] = $response2;

        //$result['query'] = $abc;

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