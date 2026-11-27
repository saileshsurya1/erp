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
    $id = $data->id; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response2=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
               
                $viewquery = mysqli_query($con, "SELECT x.*, y.`month` FROM `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND x.`id` = '$id'");
                $fetchview =mysqli_fetch_object($viewquery);
                
                $time = explode('-', $fetchview->month);
                $d=cal_days_in_month(CAL_GREGORIAN,$time[1],$time[0]);
                $a1 = mysqli_query($con, "SELECT `year`, `strated_from` FROM `hr_leave_master` WHERE `strated_from` < '$last_date' ORDER BY `year` DESC");
                                    
                $res1 = mysqli_fetch_object($a1);
                $yr= $res1->year;
                    $dt = $res1->strated_from;
                $gt_year = date('Y', strtotime($dt));
                    
                    if(($gt_year)/4==0){
                    $effectiveDate = strtotime("+365 days", strtotime($dt));//leap year
                    } else {
                    $effectiveDate = strtotime("+364 days", strtotime($dt));//not a leap year 
                    }
                
                $date_format = date("Y-m-d", $effectiveDate);
                $newyr = date('Y', $effectiveDate);


                function checkforHoliday($con,$newDate)
                {
                $ftchhldy = mysqli_query($con,"SELECT COUNT(*) AS holidy FROM hr_common_holidays WHERE dated='$newDate'");
                $ftchhldyrs = mysqli_fetch_object($ftchhldy);
                return $ftchhldyrs->holidy;
                }

                //Function to check sunday or not..............................................................................................................
                function checkSunday($newDate)
                {
                    $givendate=$newDate;
                    $MyGivenDateIn = strtotime($givendate);
                    $ConverDate = date("l", $MyGivenDateIn);
                    $ConverDateTomatch = strtolower($ConverDate);
                return $ConverDateTomatch;
                }
                //Function to check additional holiday or not..................................................................................................
                function checkAdditionalholiday($con,$newDate)
                {
                $ftchadhldy = mysqli_query($con,"SELECT COUNT(*) AS adhly FROM hr_addional_holidays WHERE dated='$newDate'");
                                    $ftchadhldyrs = mysqli_fetch_object($ftchadhldy);
                                    $adhldy = $ftchadhldyrs->adhly;
                return $adhldy;
                                    
                }

                //Function to check Leave taken for the date or not(for single dates)..........................................................................
                function FullLeaveornot($con,$dt,$mstr_id)
                {
                
                    $leavetakeornot = mysqli_query($con,"SELECT COUNT(*) AS clv FROM `hr_leave_app` x,`hr_chk_leave` y WHERE x.`name`='$mstr_id' and '$dt' BETWEEN x.`from_date` AND x.`to_date` AND x.`first_approve_status`='1' AND x.`unique_id`=y.`unique_id` AND y.`dated`='$dt' AND y.`cancel_status`='0' AND y.`fullday`='fullday'");
                                                
                    $leavetakeornotrs = mysqli_fetch_object($leavetakeornot);//-----------------exist in leave or not.
                    $leavetakeornotcount = $leavetakeornotrs->clv;
                    
                    return $leavetakeornotcount;
                }

                function AmountInWords($amount, $currency_id)
                {
                $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
                // Check if there is any number after decimal
                $amt_hundred = null;
                $count_length = strlen($num);
                $x = 0;
                $string = array();
                $change_words = array(0 => '', 1 => 'One', 2 => 'Two',
                    3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
                    7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
                    10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
                    13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
                    16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
                    19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
                    40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
                    70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');
                    $here_digits = array('', 'Hundred','Thousand','Lakh', 'Crore');
                    while( $x < $count_length ) {
                    $get_divider = ($x == 2) ? 10 : 100;
                    $amount = floor($num % $get_divider);
                    $num = floor($num / $get_divider);
                    $x += $get_divider == 10 ? 1 : 2;
                    if ($amount) {
                    $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;
                    $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
                    $string [] = ($amount < 21) ? $change_words[$amount].' '. $here_digits[$counter]. $add_plural.' 
                    '.$amt_hundred:$change_words[floor($amount / 10) * 10].' '.$change_words[$amount % 10]. ' 
                    '.$here_digits[$counter].$add_plural.' '.$amt_hundred;
                        }
                else $string[] = null;
                }
                $implode_to_Rupees = implode('', array_reverse($string));
                $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 
                " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';
                return ($implode_to_Rupees ? $currency_id. '' . $implode_to_Rupees : '') . $get_paise;
                }

                $orgp= mysqli_query($con, "SELECT `organisation`, `cin_no` FROM `prj_organisation` WHERE `id`='$fetchview->org_nm'");
                $ftporg= mysqli_fetch_object($orgp);
                $og_nm = $ftporg->organisation;

                        $result2['org_name']=$og_nm;
                        $result2['year']=$gt_year.'-'.$newyr;
                if($fetchview->org_nm=='2'){
                    $addr="2ND LANE, GANDHI NAGAR, NEAR KALKI TEMPLE, BERHAMPUR, ODISHA 760001";
                }
                else {
                    $addr="A/24, BDA HIG DUPLEX ANANT VIHAR PHASE 2, POKHARIPUT, BHUBANESWAR, ODISHA 751020";
                }
                        $result2['address']=$addr;
                        $result2['cin_no']=strtoupper($ftporg->cin_no);
                        $result2['pay_slip_for']=date('F - Y',strtotime($fetchview->month.'-01'));
                $empcode= mysqli_query($con, "SELECT z.`employee_id` as emplID FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = '$fetchview->emp_id' UNION ALL SELECT  z.`employee_id` as emplID FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` AND k.`id` = '$fetchview->emp_id'");
                $ftempcode= mysqli_fetch_object($empcode);
                       $result2['emp_code']=$ftempcode->emplID;     
                $ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchview->emp_id'");
                $ftchres = mysqli_fetch_object($ftchqry); 
                       $result2['emp_name']=$ftchres->fullname;   
                $deptp= mysqli_query($con, "SELECT k.`dept_name`, a.*, l.`lname` FROM  `hr_department` k, `hr_location` l, (SELECT z.`department_id`, z.`position`, z.`location_id`, z.`statutory_pan_no`, z.`statutory_uan_no`, z.`statutory_pf_no`, z.`statutory_esi_no`, z.`bank_name`, z.`date_of_joining`, z.`basic`, z.`hra`, z.`ca`, z.`ma`, z.`id` as empID FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = '$fetchview->emp_id' UNION ALL SELECT z.`department_id`, z.`position`, z.`location_id`, z.`statutory_pan_no`, z.`statutory_uan_no`, z.`statutory_pf_no`, z.`statutory_esi_no`, z.`bank_name`, z.`date_of_joining`, z.`basic`, z.`hra`, z.`ca`, z.`ma`, z.`id` as empID FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` AND k.`id` = '$fetchview->emp_id') AS a WHERE a.`department_id` = k.`id` AND a.`location_id`=l.`id`");
                $ftpdept= mysqli_fetch_object($deptp);

                $basic = (int)str_replace(',', '',$ftpdept->basic); 
                $ca = (int)str_replace(',', '',$ftpdept->ca); 
                $ma = (int)str_replace(',', '',$ftpdept->ma);
                $hra = (int)str_replace(',', '',$ftpdept->hra);  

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

                  $esi_emye1 = $esi_emye/$d*$fetchview->pay_days;

                  $total_gross1 = $total_gross/$d*$fetchview->pay_days;

                  $sp =  (float)$total_gross - ((float)$basic + (float)$hra + (float)$ca + (float)$ma) ;

                 $sp1 = (float)$total_gross1 - ((float)$fetchview->basic + (float)$fetchview->hra + (float)$fetchview->ca + (float)$fetchview->ma); 

                $tot_gross_earn = (float)$basic + (float)$hra + (float)$ca + (float)$ma + (float)$sp;

                $tot_net_earn = (float)$fetchview->basic + (float)$fetchview->hra + (float)$fetchview->ca + (float)$fetchview->ma + (float)$sp1;
                        $result2['dept_name']=$ftpdept->dept_name;
                        $result2['position']=$ftpdept->position;
                        $result2['pan_no']=$ftpdept->statutory_pan_no;
                        $result2['location']=$ftpdept->lname;
                        $result2['pf_account_no']=$ftpdept->statutory_pf_no;
                        $result2['uan']=$ftpdept->statutory_uan_no;
                        $result2['esi']=$ftpdept->statutory_esi_no;
                        $result2['pran']='';
                        $result2['doj']=date('d F Y', strtotime($ftpdept->date_of_joining));
                        $result2['working_days']=$d;
                        $result2['present_days']=$fetchview->pay_days;
                        $result2['basic_pay_1']=number_format($basic, 2);
                        $result2['basic_pay_2']=number_format($fetchview->basic, 2);
                        $result2['hra_1']=number_format($hra, 2);
                        $result2['hra_2']=number_format($fetchview->hra, 2);
                        $result2['ca_1']=number_format($ca, 2);
                        $result2['ca_2']=number_format($fetchview->ca, 2);
                        $result2['medical_all_1']=number_format($ma, 2);
                        $result2['medical_all_2']=number_format($fetchview->ma, 2);
                        $result2['special_all_1']=number_format($sp, 2);
                        $result2['special_all_2']=number_format($sp1, 2);
                //deduction
                if($epf==0){
                }else{
                    $result2['emp_ded_epr_rate']=$epf_rate;
                    $result2['emp_ded_epr1']=number_format($epf, 2);
                    $result2['emp_ded_epr2']=number_format($fetchview->epf, 2);
                }
                if($esi_emye==0){
                 }else{
                    $result2['emp_ded_esi_rate']=$epf_rate;
                    $result2['emp_ded_esi1']=number_format($epf, 2);
                    $result2['emp_ded_esi2']=number_format($fetchview->epf, 2);
                    }
                if($fetchview->s_adv=='0.00'){
                }else{
                    $result2['sal_adv1']=number_format($fetchview->s_adv, 2);
                    $result2['sal_adv2']=number_format($fetchview->s_adv, 2);
                    }
                if($fetchview->l_adv=='0.00'){
                }else{
                    $result2['laon_adv1']=number_format($fetchview->l_adv, 2);
                    $result2['loan_adv2']=number_format($fetchview->l_adv, 2);
                }
                if($fetchview->ast_fin=='0.00'){
                }else{
                    $result2['asst_fin1']=number_format($fetchview->ast_fin, 2);
                    $result2['asst_fin2']=number_format($fetchview->ast_fin, 2);
                }
                $result1 = mysqli_query($con,"SELECT y.`deduction_type`, x.`meta_value` FROM `hr_employee_salary_deduction` x, `hr_mstr_deductions` y WHERE x.`req_id` = '$fetchview->unique_id' AND `emp_id` = '$fetchview->emp_id' AND x.`meta_key` = y.`id` ");
                $total_amount = 0;
                       while($fetch1=mysqli_fetch_object($result1))
                            {                        
                                $total_amount = $total_amount + (float)$fetch1->meta_value;
                                $result2['ded_typ']=$fetch1->deduction_type;
                                $result2['ded_met_val1']=number_format($fetch1->meta_value, 2);
                                $result2['ded_met_val2']=number_format($fetch1->meta_value, 2);
                            }
                $tot_gross_deduct = (float)$epf + (float)$esi_emye + (float)$fetchview->s_adv + (float)$fetchview->l_adv + (float)$fetchview->ast_fin + $total_amount;
                $tot_net_deduct = (float)$fetchview->epf + (float)$esi_emye1 + (float)$fetchview->s_adv + (float)$fetchview->l_adv + (float)$fetchview->ast_fin + $total_amount;
                $totl_gross = $tot_gross_earn - $tot_gross_deduct;
                $totl_net = $tot_net_earn - $tot_net_deduct;
                        $result2['total_earning']=number_format($tot_gross_earn, 2);
                        $result2['total_net']=number_format($tot_net_earn, 2);
                        $result2['total_deduction']=number_format($tot_gross_deduct, 2);
                        $result2['total_net_deduction']=number_format($tot_net_deduct, 2);
                        $result2['ttl_gross']=number_format($totl_gross, 2);
                        $result2['ttl_net']=number_format($totl_net, 2);
            //end
                        $result2['amt_in_words']=AmountInWords(round($totl_net));
                        $result2['for']=strtoupper($og_nm);
                        $result2['get_year']=$gt_year.'-'.$newyr;
                $query7 = mysqli_query($con,"SELECT `ap`, `ab`, `la`, `ao` FROM `hr_attendance_monthly_details` WHERE `pyear` = '$time[0]' AND `pmonth` = '$time[1]' AND `mstr_id` = '$fetchview->emp_id'");
                $exp7 = mysqli_fetch_object($query7);  

                $ftch_qry1 = mysqli_query($con,"SELECT `monthly_cb`,`monthly_ob` FROM `hr_add_monthly_leave` WHERE `emp_id`='$ftpdept->empID'  AND month(per_month_1st_date)='$time[1]' AND year(per_month_1st_date)='$time[0]'");//match with id $empid

                $ftch_lv_blnc1 = mysqli_fetch_object($ftch_qry1); //if previous data exists get the closing balance of current i.e ob+1.5-(leave taken in that month).
                $ftch=mysqli_query($con,"SELECT * FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$fetchview->emp_id' AND month(`pdate`)='$time[1]' AND year(`pdate`)='$time[0]' AND status='1'");
                while($row=mysqli_fetch_array($ftch))// Here this loop is used to iterate All dates in a month.
                   {
                            $loc_type = $row['loc_type'];
                            $newDate = $row['pdate'];
                            $emp_id = $fetchview->emp_id;
                            if (isset($loc_type) && $loc_type == 'office') { 
                                $holi = checkforHoliday($con,$newDate);
                                $ConverDateTomatch = checkSunday($newDate);
                                $adhldy = checkAdditionalholiday($con,$newDate);  
                                $ftchflrs = FullLeaveornot($con, $newDate, $emp_id);
                                $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM `hr_leave_app` x, `hr_chk_leave` y WHERE  x.`name`='$emp_id' AND  '$newDate' BETWEEN x.`from_date` AND x.`to_date` AND x.`unique_id`=y.`unique_id` AND x.`first_approve_status` = '1' AND x.`cncl_status` <> '1' AND y.`dated`='$newDate' AND (y.`first_half`='1st_half' OR y.`first_half`='0.5')");
                                $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                                $fhl = $ftch1sthlrw->fsthlf;
                                $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM `hr_leave_app` x, `hr_chk_leave` y WHERE  x.`name`='$emp_id' AND  '$newDate' BETWEEN x.`from_date` AND x.`to_date` AND x.`unique_id`=y.`unique_id` AND x.`first_approve_status` = '1' AND x.`cncl_status` <> '1' AND y.`dated`='$newDate' AND (y.`second_half`='2nd_half' OR y.`second_half`='0.5')");
                                $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                                $shl = $ftch2ndhlrw->scndhlf;

                                $ftchouttime   = mysqli_query($con, "SELECT COUNT(*)AS hlfabs FROM `hr_attendance_mstr` x WHERE x.`in_app_status` IN ('1','2','3') 
                                AND x.`out_app_status`='0' AND x.`pdate` = '$newDate' AND x.`mstr_emp_id`='$emp_id' 
                                AND NOT EXISTS(SELECT z.* FROM `hr_leave_app` z WHERE z.`name`='$emp_id' AND x.`pdate` BETWEEN z.`from_date` AND z.`to_date` AND z.`first_approve_status` = '1' AND z.`cncl_status`<>'1') AND DAYNAME(x.`pdate`) not in ('Sunday') 
                                AND NOT EXISTS(SELECT k.`dated` FROM `hr_common_holidays` k,`hr_holidays` l WHERE k.`unique_id`=l.`unique_id` AND l.`office`='$fetchview->location_id' AND l.`year`='$time[0]' AND k.`dated` = x.`pdate`) 
                                AND NOT EXISTS(SELECT m.`dated` FROM `hr_addional_holidays` m, `hr_holidays` n WHERE m.`holiday_id`=n.`id` AND n.`office`='$fetchview->location_id' AND n.`year`='$time[0]' AND m.`dated` = x.`pdate`)
                                AND NOT EXISTS(SELECT DATE(p.`intime`) AS oddate1 FROM `hr_outstation_duty` p WHERE p.`p_name`='$emp_id' AND p.`od_type`='Onduty' AND DATE(p.`intime`)=x.`pdate` AND p.`ofc_intime`='After' AND DATE(p.`outtime`)=x.`pdate` AND p.`ofc_outtime`='After' AND p.`od_status`= 'Approved')
                                AND NOT EXISTS(SELECT DATE(q.`intime`) AS oddate2 FROM `hr_outstation_duty` q WHERE q.`p_name`='$emp_id' AND q.`od_type`='Outstation Duty' AND DATE(q.`intime`)=x.`pdate` AND q.`ofc_intime`='After' AND q.`od_status`= 'Approved')");
                                        $ftchouttimerw = mysqli_fetch_object($ftchouttime);
                                        $outnull = $ftchouttimerw->hlfabs;

                                $ttlfulabsnt1 = mysqli_query($con, "SELECT x.pdate FROM `hr_attendance_mstr` x WHERE x.`in_app_status` IN ('1','2','3') 
                                AND ((x.`out_app_status`='1' AND x.`p_out_time` < (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 )) OR ((x.`out_app_status`='2' OR x.`out_app_status`='3') AND TIME(x.`m_out_time`) < (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 ))) AND x.`pdate` = '$newDate' AND x.`mstr_emp_id`='$emp_id'
                                AND NOT EXISTS(SELECT y.`dated` FROM `hr_leave_app` z, `hr_chk_leave` y WHERE z.`unique_id`=y.`unique_id` AND x.`pdate` BETWEEN z.`from_date` AND z.`to_date` AND z.`name`='$emp_id' AND z.`first_approve_status` = '1' AND z.`cncl_status` <> '1' AND (y.`fullday`='fullday' OR y.`fullday`='1'))
                                AND DAYNAME(`pdate`) not in ('Sunday') 
                                AND NOT EXISTS(SELECT k.`dated` FROM `hr_common_holidays` k,`hr_holidays` l WHERE k.`unique_id`=l.`unique_id` AND l.`office`='$fetchview->location_id' AND l.`year`='$time[0]' AND k.`dated` = x.`pdate`) 
                                AND NOT EXISTS(SELECT n.`dated` FROM `hr_holidays` m, `hr_addional_holidays` n WHERE m.`id`=n.`holiday_id` AND m.`office`='$fetchview->location_id' AND m.`year`='$time[0]' AND n.`dated` = x.`pdate`)
                                AND NOT EXISTS(SELECT DATE(p.`intime`) AS oddate1 FROM `hr_outstation_duty` p WHERE p.`p_name`='$emp_id' AND p.`od_type`='Onduty' AND DATE(p.`intime`)=x.`pdate` AND p.`ofc_intime`='After' AND DATE(p.`outtime`)=x.`pdate` AND p.`ofc_outtime`='After' AND p.`od_status`= 'Approved')
                                AND NOT EXISTS(SELECT DATE(q.`intime`) AS oddate2 FROM `hr_outstation_duty` q WHERE q.`p_name`='$emp_id' AND q.`od_type`='Outstation Duty' AND DATE(q.`intime`)=x.`pdate` AND q.`ofc_intime`='After' AND q.`od_status`= 'Approved')GROUP BY x.`pdate`");
                                $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt1);

                                $ttlhlfabsntpin = mysqli_query($con, "SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.`in_app_status` IN ('1','2','3') 
                                AND ((x.`in_app_status`='1' AND x.`p_in_time` > (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 ) 
                                AND x.`p_in_time` < (SELECT SUBTIME(STR_TO_DATE(`out_time`, '%l:%i %p'),'01:00:00') FROM `hr_timing` WHERE office='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 )) OR ((x.`in_app_status`='2' OR x.`in_app_status`='3') AND x.`m_in_time` > (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 ) 
                                AND x.`m_in_time` < (SELECT SUBTIME(STR_TO_DATE(`out_time`, '%l:%i %p'), '01:00:00') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 ))) AND x.`pdate`='$newDate' AND x.`mstr_emp_id`='$emp_id' 
                                AND NOT EXISTS(SELECT y.`dated` FROM `hr_leave_app` z, `hr_chk_leave` y WHERE z.`unique_id`=y.`unique_id` AND x.`pdate` BETWEEN z.`from_date` AND z.`to_date` AND z.`name`='$emp_id' AND z.`first_approve_status` = '1' AND z.`cncl_status` <> '1' AND y.`dated=`x.`pdate` AND (y.`first_half`='1st_half' OR y.`second_half`='0.5'))
                                AND DAYNAME(`pdate`) NOT IN ('Sunday') 
                                AND NOT EXISTS(SELECT k.`dated` FROM `hr_common_holidays` k,`hr_holidays` l WHERE k.`unique_id`=l.`unique_id` AND l.`office`='$fetchview->location_id' AND l.`year`='$time[0]' AND k.`dated` = x.`pdate`) 
                                AND NOT EXISTS(SELECT n.`dated` FROM `hr_holidays` m, `hr_addional_holidays` n WHERE m.`id`=n.`holiday_id` AND m.`office`='$fetchview->location_id' AND m.`year`='$time[0]' AND n.`dated` = x.`pdate`)
                                AND NOT EXISTS(SELECT DATE(p.`intime`) AS oddate1 FROM `hr_outstation_duty` p WHERE p.`p_name`='$emp_id' AND p.`od_type`='Onduty' AND DATE(p.`intime`)=x.`pdate` AND p.`ofc_intime`='Before' AND DATE(p.`outtime`)=x.`pdate` AND p.`od_status`= 'Approved')
                                AND NOT EXISTS(SELECT DATE(q.`intime`) AS oddate2 FROM `hr_outstation_duty` q WHERE q.`p_name`='$emp_id' AND q.`od_type`='Outstation Duty' AND DATE(q.`intime`)=x.`pdate` AND q.`ofc_outtime`='Before' AND q.`od_status`= 'Approved') GROUP BY x.`pdate`");
                                $ttlhlfabsntpinrw = mysqli_num_rows($ttlhlfabsntpin);

                                $halfdydctnin = mysqli_query($con, "SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.`in_app_status` IN ('1','2','3') AND ((x.`in_app_status`='1' AND x.`p_in_time` > (SELECT ADDTIME(STR_TO_DATE(`in_time`, '%l:%i %p'), '01:10:00') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1) AND x.`p_in_time` < (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 )) OR ((x.`in_app_status`='2' OR x.`in_app_status`='3') AND x.`m_in_time` > (SELECT ADDTIME(STR_TO_DATE(`in_time`, '%l:%i %p'), '01:10:00') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND dated < x.`pdate` ORDER BY `dated` DESC LIMIT 1) AND x.`m_in_time` < (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 ))) AND x.`pdate`='$newDate' AND x.`mstr_emp_id`='$emp_id' AND NOT EXISTS(SELECT k.`dated` FROM `hr_leave_app` z, `hr_chk_leave` k WHERE z.`unique_id`=k.`unique_id` AND z.`name`='$emp_id' AND x.`pdate` BETWEEN z.`from_date` AND z.`to_date` AND k.`dated`=x.`pdate` AND z.`cncl_status` <> '1' AND (k.`first_half`='1st_half' OR k.`first_half`='0.5') AND z.`first_approve_status`='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM `hr_outstation_duty` k WHERE k.`p_name`='$emp_id' AND x.`pdate`=date(k.`intime`) AND k.`ofc_intime` = 'Before' AND k.`od_status`= 'Approved' AND k.`od_type` = 'Onduty') AND DAYNAME(`pdate`) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.`dated` FROM `hr_common_holidays` k,`hr_holidays` l WHERE k.`unique_id`=l.`unique_id` AND l.`office`='$fetchview->location_id' AND l.`year`='$time[0]' AND k.`dated` = x.`pdate`) AND NOT EXISTS(SELECT n.`dated` FROM `hr_holidays` m, `hr_addional_holidays` n WHERE m.`id`=n.`holiday_id` AND m.`office`='$fetchview->location_id' AND m.`year`='$time[0]' AND n.`dated` = x.`pdate`)");
                                $halfdydctninrw = mysqli_num_rows($halfdydctnin);
                                
                                $halfdydctnout   = mysqli_query($con, "SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.`in_app_status` IN ('1','2','3') 
                                AND (
                                (x.`out_app_status`='1' AND x.`p_out_time` > (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1) AND x.`p_out_time` < (SELECT SUBTIME(STR_TO_DATE(`out_time`, '%l:%i %p'),'01:10:00') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 )
                                ) 
                                OR 
                                ((x.`out_app_status`='2' OR x.`out_app_status`='3') AND TIME(x.`m_out_time`) > (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated`<x.`pdate` ORDER BY `dated` DESC LIMIT 1) AND TIME(x.`m_out_time`) < (SELECT SUBTIME(STR_TO_DATE(`out_time`, '%l:%i %p'), '01:10:00') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 )
                                )
                                ) AND x.`pdate`='$newDate' AND x.`mstr_emp_id`='$emp_id' 
                                AND NOT EXISTS(SELECT y.`dated` FROM `hr_leave_app` z, `hr_chk_leave` y WHERE z.`unique_id`=y.`unique_id` AND x.`pdate` BETWEEN z.`from_date` AND z.`to_date` AND z.`name`='$emp_id' AND z.`first_approve_status` = '1' AND z.`cncl_status`<>'1' AND y.`dated`=x.`pdate` AND (y.`second_half`='2nd_half' OR y.`second_half`='0.5')) 
                                AND DAYNAME(`pdate`) NOT IN ('Sunday') 
                                AND NOT EXISTS(SELECT a.`dated` FROM `hr_od` a WHERE a.`office`='$fetchview->location_id' AND a.`dated`= x.`pdate` AND a.`out_time` < (SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 ))
                                AND NOT EXISTS(SELECT k.`dated` FROM `hr_common_holidays` k,`hr_holidays` l WHERE k.`unique_id`=l.`unique_id` AND l.`office`='$fetchview->location_id' AND l.`year`='$time[0]' AND k.`dated` = x.`pdate`) 
                                AND NOT EXISTS(SELECT n.`dated` FROM `hr_holidays` m, `hr_addional_holidays` n WHERE m.`id`=n.`holiday_id` AND m.`office`='$fetchview->location_id' AND m.`year`='$time[0]' AND n.`dated` = x.`pdate`) 
                                AND NOT EXISTS(SELECT DATE(p.`intime`) AS oddate1 FROM `hr_outstation_duty` p WHERE p.`p_name`='$emp_id' AND p.`od_type`='Onduty' AND DATE(p.`intime`)=x.`pdate` AND p.`ofc_intime`='After' AND DATE(p.`outtime`)=x.`pdate` AND p.`ofc_outtime`='After' AND p.`od_status`= 'Approved') 
                                AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.`ofc_intime`='After' AND q.`od_status`= 'Approved') GROUP BY x.`pdate`");
                                $halfdydctnoutrw = mysqli_num_rows($halfdydctnout);

                                $ttlqry4 = mysqli_query($con, "SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.`in_app_status` IN ('1','2','3') AND ((x.`in_app_status`='1' AND x.`p_in_time` > (SELECT ADDTIME(STR_TO_DATE(`in_time`, '%l:%i %p'), '00:45:00') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1) AND x.`p_in_time` < (SELECT ADDTIME(STR_TO_DATE(`in_time`, '%l:%i %p'), '01:10:00') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1)) OR ((x.`in_app_status`='2' OR x.`in_app_status`='3') AND x.`m_in_time` > (SELECT ADDTIME(STR_TO_DATE(`in_time`, '%l:%i %p'), '00:45:00') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1) AND x.`m_in_time` < (SELECT ADDTIME(STR_TO_DATE(`in_time`, '%l:%i %p'), '01:10:00') FROM `hr_timing` WHERE `office`='$fetchview->location_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 ))) AND x.`pdate`='$newDate' AND x.`mstr_emp_id`='$emp_id' AND NOT EXISTS(SELECT k.`dated` FROM `hr_leave_app` z, `hr_chk_leave` k WHERE z.`unique_id`=k.`unique_id` AND z.`name`='$emp_id' AND x.`pdate` BETWEEN z.`from_date` AND z.`to_date` AND k.`dated`=x.`pdate` AND z.`cncl_status` <> '1' AND (k.`first_half`='1st_half' OR k.`first_half`='0.5') AND z.`first_approve_status`='1') AND NOT EXISTS(SELECT DATE(k.`intime`) AS oddate1l FROM `hr_outstation_duty` k WHERE k.`p_name`='$emp_id' AND x.`pdate`=date(k.`intime`) AND k.`ofc_intime` = 'Before' AND k.`od_status`= 'Approved' AND k.`od_type` = 'Onduty') AND DAYNAME(`pdate`) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.`dated` FROM `hr_common_holidays` k,`hr_holidays` l WHERE k.`unique_id`=l.`unique_id` AND l.`office`='$fetchview->location_id' AND l.`year`='$time[0]' AND k.`dated` = x.`pdate`) AND NOT EXISTS(SELECT n.`dated` FROM `hr_holidays` m, `hr_addional_holidays` n WHERE m.`id`=n.`holiday_id` AND m.`office`='$fetchview->location_id' AND m.`year`='$time[0]' AND n.`dated` = x.`pdate`)");
                                $latecmrw = mysqli_num_rows($ttlqry4);

                                $ttlfrtherly = mysqli_query($con, "SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.`in_app_status` IN('1','2','3') AND ((x.`out_app_status`='1' AND x.`p_out_time` > (SELECT SUBTIME(STR_TO_DATE(`out_time`, '%l:%i %p'),'01:10:00') FROM `hr_timing` WHERE `office`='$loc_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1) AND x.`p_out_time` < (SELECT SUBTIME(STR_TO_DATE(`out_time`, '%l:%i %p'),'00:45:00') FROM `hr_timing` WHERE office='$loc_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 )) OR ((x.`out_app_status`='2' OR x.`out_app_status`='3') AND TIME(x.`m_out_time`) > (SELECT SUBTIME(STR_TO_DATE(`out_time`, '%l:%i %p'),'01:10:00') FROM `hr_timing` WHERE `office`='$loc_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1) AND TIME(x.`m_out_time`) < (SELECT SUBTIME(STR_TO_DATE(`out_time`, '%l:%i %p'), '00:45:00') FROM `hr_timing` WHERE `office`='$loc_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1))) AND x.`pdate`='$newDate' AND x.`mstr_emp_id`='$emp_id' AND NOT EXISTS(SELECT y.`dated` FROM `hr_leave_app` z, `hr_chk_leave` y WHERE z.`unique_id`=y.`unique_id` AND x.`pdate` BETWEEN z.`from_date` AND z.`to_date` AND z.`name`='$emp_id' AND z.`first_approve_status` = '1' AND z.`cncl_status` <> '1' AND y.`dated`=x.`pdate` AND (y.`second_half`='2nd_half' OR y.`second_half`='0.5')) AND DAYNAME(`pdate`) NOT IN ('Sunday') AND NOT EXISTS(SELECT a.`dated` FROM `hr_od` a WHERE a.`office`='$loc_id' AND a.`dated`= x.`pdate` AND a.`out_time` < (SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1 )) AND NOT EXISTS(SELECT k.`dated` FROM `hr_common_holidays` k,`hr_holidays` l WHERE k.`unique_id`=l.`unique_id` AND l.`office`='$loc_id' AND l.`year`='$year' AND k.`dated` = x.`pdate`) AND NOT EXISTS(SELECT n.`dated` FROM `hr_holidays` m, `hr_addional_holidays` n WHERE m.`id`=n.`holiday_id` AND m.`office`='$loc_id' AND m.`year`='$year' AND n.`dated` = x.`pdate`) AND NOT EXISTS(SELECT DATE(p.`intime`) AS oddate1 FROM `hr_outstation_duty` p WHERE p.`p_name`='$emp_id' AND p.`od_type`='Onduty' AND DATE(p.`intime`)=x.`pdate` AND p.`ofc_intime`='After' AND DATE(p.`outtime`)=x.`pdate` AND p.`ofc_outtime`='After' AND p.`od_status`= 'Approved') AND NOT EXISTS(SELECT DATE(q.`intime`) AS oddate2 FROM `hr_outstation_duty` q WHERE q.`p_name`='$emp_id' AND q.`od_type`='Outstation Duty' AND DATE(q.`intime`)=x.`pdate` AND q.`ofc_intime`='After' AND q.`od_status`= 'Approved')GROUP BY x.`pdate`");
                                $earlygorw = mysqli_num_rows($ttlfrtherly);

                                if ($row['in_app_status'] == '0' || $row['in_app_status'] == '4' || $row['in_app_status'] == '5') {        
                                    if ($ftchflrs > 0) {            
                                        $newdate= date('d', strtotime($newDate));           
                                    }
                                    else if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0)
                                          {
                                             $nwdate=date('d', strtotime($newDate));
                                          }
                                    else{
                                        $nwdate= date('d', strtotime($newDate));
                                    }
                                    
                                } else {        
                                    if ($ftchflrs > 0) {            
                                        $nwdate= date('d', strtotime($newDate));            
                                    } else if ($outnull > 0 || $ttlhlfabsntpinrw > 0 || $halfdydctninrw > 0 || $halfdydctnoutrw > 0) {
                                        $sum = $outnull + $ttlhlfabsntpinrw + $halfdydctninrw + $halfdydctnoutrw;
                                        if ($sum > 1) {
                                            $nwdate= date('d', strtotime($newDate));
                                        } else {                
                                            $nwdate=date('d', strtotime($newDate));
                                        }
                                    } else if ($ttlfulabsntrw > 0) {            
                                        $nwdate= date('d', strtotime($newDate));            
                                    } else if ($fhl > 0) {
                                        $nwdate=date('d', strtotime($newDate));
                                    } else if ($shl > 0) {
                                        $nwdate=date('d', strtotime($newDate));
                                    } else {
                                    $nwdate= date('d', strtotime($newDate));
                                    }        
                                    //Late Come deduction....
                                    
                                    if ($latecmrw > 0 && $lcdcnt == 0) {            
                                        $lcdcnt++;
                                    } else if ($latecmrw > 0 && $lcdcnt != 0) {
                                        $nwdate=date('d', strtotime($newDate));
                                    }        
                                    //Early Go deduction....
                                    if ($earlygorw > 0 && $egdcnt == 0) {            
                                        $egdcnt++;
                                    } else if ($earlygorw > 0 && $egdcnt != 0) {
                                        $nwdate=date('d', strtotime($newDate));
                                    }
                            
                                 }

                            }else{
                                    $holi = checkforHoliday($con,$newDate);
                                    $ConverDateTomatch = checkSunday($newDate);
                                    $adhldy = checkAdditionalholiday($con,$newDate);
                                    $ftchflrs = FullLeaveornot($con, $newDate, $emp_id); 
                                                
                                        if($row['in_app_status'] == '1')
                                        {
                                            if($ftchflrs >0)
                                            {
                                                $nwdate= date('d', strtotime($newDate));
                                            }
                                            else
                                            {
                                            $nwdate= date('d', strtotime($newDate));
                                            }
                                        }
                                        else
                                        {
                                            if ($ftchflrs > 0) {
                                                    $nwdate= date('d', strtotime($newDate));
                                                } 
                                                else if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0)
                                            {
                                                $nwdate= date('d', strtotime($newDate));
                                            }
                                            else {
                                                $nwdate= date('d', strtotime($newDate));
                                                }
                                            
                                
                                        }   
                                if ($ftchflrs > 0) {
                                    $nwdate= date('d', strtotime($newDate));
                                } else {
                                    $nwdate= date('d', strtotime($newDate));
                                }
                            }
                            $result2['new_date']=$nwdate;
                            $result2['total_days']=$d;
                            $result2['present_days']=$exp7->ap;
                            $result2['absent_days']=$exp7->ab;
                            $result2['leave_available']=$ftch_lv_blnc1->monthly_ob + $exp7->ao;
                            $result2['leave_adjust']=$exp7->la;
                            $result2['leave_balance']=$ftch_lv_blnc1->monthly_cb;
                 }
     
                 array_push($response2,$result2);
         


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data_details'] = $response2;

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