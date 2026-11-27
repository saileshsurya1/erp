<?php require_once('../auth.php');
include("../config.php"); 
$d=cal_days_in_month(CAL_GREGORIAN,$_POST['month'],$_POST['year']);
$thisday = date('d/m/Y');
$filename = "empsalaryprocessing_report.csv";
$file = fopen($filename,"w");

function calFoodA($startDt, $endDt, $empId, $con){
    $sqlQry = mysqli_query($con,"SELECT * FROM `fin_food_expense_details_prev` WHERE `id` IN (SELECT MAX(`id`) AS id FROM `fin_food_expense_details_prev` WHERE `emp_id` = '$empId' AND `status` = '1' AND (`applicable_date` BETWEEN '$startDt' AND '$endDt') GROUP BY `applicable_date`)");
    $rowCnt = mysqli_num_rows($sqlQry);
    
    $ftchfood = mysqli_query($con,"SELECT `current_rate` FROM `fin_food_expense_details_prev` WHERE `emp_id`='$empId' AND `status`='1' AND `applicable_date` < '$startDt' ORDER BY `id` DESC LIMIT 0, 1");
        $ftchfoodrw = mysqli_num_rows($ftchfood);
        if($ftchfoodrw >0){             
            $ftchfoodrs = mysqli_fetch_object($ftchfood);
            $foodc = $ftchfoodrs->current_rate;
        }else{
            $foodc = 0.00;
        }
        if($rowCnt==0){
        $fooddy = calFoodA1($startDt, $endDt, $empId, $con);
            if($fooddy >0){
                $food = $fooddy * $foodc;
            }else{
                $food = 0.00;
            }
            return $food;
           
        }else{
            $foodye = 0;
            $ALLDATA = array();
             
                while ($fethQry = mysqli_fetch_array($sqlQry)) {
                  array_push($ALLDATA, $fethQry);
                }
                $startDt1 = $startDt;
               for($j=0; $j<=$rowCnt; $j++){
                   
                
                
                  if($startDt1>=$ALLDATA[0]['applicable_date']){
                
                  $foodc = $ALLDATA[$j-1]['current_rate'];
                  
               } else{
                $foodc = $foodc;
               }

                  
               

                
                           
                if($j==$rowCnt){
                  $endDt1  = $endDt;
                }else {
                    $endDt1  = date('Y-m-d', strtotime('-1 day', strtotime($ALLDATA[$j]['applicable_date'])));
                }
                 // $startDt1.'/'.$endDt1.'<br>';
                $fooddy = calFoodA1($startDt1, $endDt1, $empId, $con);
                if($fooddy >0){
                   $foody = $fooddy * $foodc;
                }else{
                    $foody = 0.00;
                }
                $foodye = $foodye + $foody; 
               
                
                $startDt1 = $ALLDATA[$j]['applicable_date'];
            } 
            
             
            return $foodye;
            
    }
}

function calFoodA1($startDt, $endDt, $empId, $con){
    $totalhalfdprdy = mysqli_query($con,"SELECT COUNT(*) AS hfddpr FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$empId' AND `pdate` BETWEEN '$startDt' AND '$endDt' AND ((`in_app_status`='1' AND `out_app_status`='0') OR (`in_app_status`='0' AND `out_app_status`='1') OR (`in_app_status`='1' AND `out_app_status`='1'))");
    $totalhalfdprdyrs = mysqli_fetch_object($totalhalfdprdy);
    return $totalhalfdprdyrs->hfddpr;   
}
function calFoodA2($year, $month, $empId, $con){

  $totalhalfdprdy1 = mysqli_query($con,"SELECT x.`date` AS hfddpr1 FROM `hr_arrear_enrty` y, `hr_arrear_detail` x WHERE y.`year` = '$year' AND y.`month` = '$month' AND y.`emp_id` = '$empId' AND y.`arrear_att_type` = 'project'  AND x.`leave_adjest` = 'NO' AND x.`arrear_id` = y.`id`");
    $foodye1 = 0;                                         
    while($totalhalfdprdyrs1 = mysqli_fetch_object($totalhalfdprdy1)){
    $fooddy1 = $totalhalfdprdyrs1->hfddpr1;
                                              
           
    
        $ftchfood = mysqli_query($con,"SELECT `current_rate` FROM `fin_food_expense_details_prev` WHERE `emp_id`='$empId' AND `status`='1' AND `applicable_date` <= '$fooddy1' ORDER BY `id` DESC LIMIT 0, 1");
        $ftchfoodrw = mysqli_num_rows($ftchfood);
        if($ftchfoodrw >0){            
            $ftchfoodrs = mysqli_fetch_object($ftchfood);
            $foodc = $ftchfoodrs->current_rate;
        }else{
            $foodc = 0.00;
        }
        
      

      $foodye1 = $foodye1 + $foodc; 
  }
  return $foodye1;  
}

$whr8='';
                $whr7='';
                $whr6='';
                $whr9='';
                $whr5='';
                $whr4='';
                $whr1='';
                       if( isset($_POST['org'])){
                          $orgntn1 = $_POST['org'];
                          if($orgntn1!='' && $orgntn1!=0){
                            $whr1.=" AND z.`org_nm` = $orgntn1 ";
                          }
                        }
                        if( isset($_POST['loc_type'])){
                          $loc_type1 = $_POST['loc_type'];                          
                          if($loc_type1!=''){
                            $whr1.=" AND z.`loc_type` = $loc_type1 ";
                          }
                        } 
                        if(isset($_POST['loc_type']) && $_POST['loc_type']=="office"){
                        if( isset($_POST['loc'])){
                          $loc1 = $_POST['loc'];                          
                          if($loc1!=''){
                            $whr9=" AND z.`loc_id` = $loc1 ";
                          }
                        }
                      }
                         if(isset($_POST['loc_type']) && $_POST['loc_type']=="project"){ 
                        if( isset($_POST['dept_id'])){
                          $dept_id1 = $_POST['dept_id'];                          
                          if($dept_id1!=''){
                            $whr9=" AND z.`dept_id` = $dept_id1 ";
                          }
                        }
                      }
                        $year = $_POST['year'];
                          $month = $_POST['month'];
                        $currmont = $year.'-'.$month;
                  $result8 = mysqli_query($con,"SELECT COUNT(*) as processed  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` z WHERE x.`unique_id` = z.`id` AND z.`status`='1' AND z.`month`= '$currmont' $whr1 $whr9");
                  $count2 = mysqli_num_rows($result8);
                          if($count2 > 0) {
                           $rs8 = mysqli_fetch_object($result8); 
                           $process =  $rs8->processed;
                           } else {
                            $process = 0;
                           } 
                           $whr='';
                        if( isset($_POST['org'])){
                          $orgntn = $_POST['org'];
                          if($orgntn!='' && $orgntn!=0){
                            $whr.=" AND `org_nm` = $orgntn ";
                            $whr4.=" AND x.`org_nm` =$orgntn ";
                             $whr5.=" AND x.`org_nm` NOT IN ($orgntn) ";
                          }
                        }
                        if( isset($_POST['loc_type'])){
                          $loc_type = $_POST['loc_type'];
                          if($loc_type!=''){
                            
                            $whr.=" AND y.`loc_type` = '$loc_type' ";
                            $whr4.=" AND z.`loc_type` ='$loc_type' ";
                             $whr5.=" AND z.`loc_type` NOT IN ('$loc_type') ";
                          }
                        }
                        if(isset($_POST['loc_type']) && $_POST['loc_type']=="office"){
                        if( isset($_POST['loc']) ){
                          $loc = $_POST['loc'];
                          if($loc!=''){
                            $whr7=" AND x.`location_id` = $loc ";
                            $whr8=" AND x.`location` =$loc ";
                             $whr6=" AND x.`location` NOT IN ($loc) ";
                          }
                        }
                      }
                      if(isset($_POST['loc_type']) && $_POST['loc_type']=="project"){
                        if( isset($_POST['dept_id'])){
                          $dept_id = $_POST['dept_id'];
                          if($dept_id!=''){
                            $whr7=" AND x.`department_id` = $dept_id ";
                            $whr8=" AND x.`department` =$dept_id ";
                             $whr6=" AND x.`department` NOT IN ($dept_id) ";
                          }
                        }
                      }
                        if( isset($_POST['orgntn']) && isset($_POST['loc']) && isset($_POST['loc_type']) && isset($_POST['loc']) && isset($_POST['dept_id'])){
                             $whr5='';
                             $whr5.=" AND ( x.`org_nm` NOT IN ($orgntn) OR x.`location` NOT IN ($loc) OR x.`department` NOT IN ($dept_id) OR z.`loc_type` NOT IN ('$loc_type')) ";
                         }
                          if($year!='' && $month!=''){
                            $last_date = $year.'-'.$month.'-'.$d.' 00:00:00';
                          }                         
                           if( isset($_POST['emp'])){
                          $emp = $_POST['emp'];
                          if($emp!=''){
                            //$whr.=" AND `emp_name` LIKE '%$emp%' ";
                          }
                        }
                        $d1 = new \DateTimeImmutable($last_date, new \DateTimeZone('UTC')); 
                        $firstDay = $d1->modify('first day of previous month');
                        $year1 = $firstDay->format('Y');
                        $month1 = $firstDay->format('m');

                        $currmont1 = $year1.'-'.$month1;

                        $d2=cal_days_in_month(CAL_GREGORIAN,$month1,$year1);

                        $last_date1 = $year1.'-'.$month1.'-'.$d2.' 00:00:00';

                        
                        $empID=array();
                        $empID1=array();
                        $sql_fetchm1 = mysqli_query($con,"SELECT x.* FROM  `hr_assignment_promotion_archive_new` x, `hr_employee_service_register` y, `hr_location` z WHERE x.`location`=z.`id` AND x.`status_action` IN ('1','') AND  x.`from_mnt` <= '$currmont' AND x.`row_id` = y.`id`  $whr4.' '.$whr8 AND (y.`addnl_lst_wrking_dt`='0000-00-00' OR y.`addnl_lst_wrking_dt`>'$last_date') AND y.`date_of_joining`< '$last_date' AND y.`emp_srvc_reg_update` = '1' GROUP BY x.`row_id`  DESC");
                         while ($fetchm1 = mysqli_fetch_object($sql_fetchm1)) {
                             array_push($empID, $fetchm1->row_id);
                         }
                         $output = implode(', ', $empID);
                         if(!$output==''){
                             $whr2="OR (`id` IN ($output))";}
                             
                             $sql_fetchm2 = mysqli_query($con,"SELECT x.* FROM  `hr_assignment_promotion_archive_new` x,  `hr_employee_service_register` y, `hr_location` z WHERE x.`location`=z.`id` AND x.`status_action` IN ('1','') AND  x.`from_mnt` <= '$currmont' AND x.`row_id` = y.`id` $whr5.' '.$whr6  AND (y.`addnl_lst_wrking_dt`='0000-00-00' OR y.`addnl_lst_wrking_dt`>'$last_date') AND y.`date_of_joining`< '$last_date' AND y.`emp_srvc_reg_update` = '1' GROUP BY x.`row_id` DESC ");
                         while ($fetchm2 = mysqli_fetch_object($sql_fetchm2)) {
                             array_push($empID1, $fetchm2->row_id);
                         }
                         $output1 = implode(', ', $empID1);
                         if(!$output1==''){
                             $whr3="AND `id` NOT IN ($output1)";  }
                        $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` x, `hr_location` y WHERE x.`location_id`=y.`id` AND ((x.`addnl_lst_wrking_dt`='0000-00-00' OR x.`addnl_lst_wrking_dt`>'$last_date') AND x.`date_of_joining`< '$last_date' AND x.`emp_srvc_reg_update` = '1' $whr $whr7 $whr3) $whr2"); 
                        $count3 = mysqli_num_rows($sql_fetchm);
                           $emp_count =  $count3 - $process ;
$lineData = array("Month: ", $_POST['month'].'/'.$_POST['year']);
fputcsv($file,$lineData);
$lineData = array("Total Working Days: ", $d);
fputcsv($file,$lineData);
$lineData = array("Total Employee Processed: ", $process);
fputcsv($file,$lineData);
$lineData = array("Total Employee Pending: ", $emp_count);
fputcsv($file,$lineData);
$lineData = array("Generated On: ", $thisday );
fputcsv($file,$lineData);
$deduct =array();
 $result1 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$currmont' GROUP BY x.`id` ");
                                  while($fetch1=mysqli_fetch_object($result1))
      {  $deduct[] = $fetch1->deduction_type;    
      }      
$lineData = array("EMPLOYEE NAME","EMP ID","ORGANISATION","LOCATION","DEPARTMENT","CONSOL","PF","ESI","CTC","PAY DAYS","ARR. PAY DAYS","CTC PAY","ARR. CTC PAY","BASIC","HRA","CA","MA","INCENTIVE","SP","GROSS","ESI EMYE","EPF EMYE","ESI EMPR","EPF EMPR","S. ADV","L. ADV","AST FIN","NET SAL","FDA","NET PAY","STATUS");
$deduct = array_merge($lineData,$deduct);

fputcsv($file,$deduct);
while ($fetchm = mysqli_fetch_object($sql_fetchm)) {
                            if($fetchm->ref_id==0) {
                          $emp_id = $fetchm->emp_name;                          
                          } else {
                          $query6 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `mstr_ref_id` = '$fetchm->ref_id'");
                          $exp6 = mysqli_fetch_object($query6);
                          $emp_id = $exp6->id;
                          }                          
                            $grdp= mysqli_query($con, "SELECT `grade_name` FROM `hr_mstr_grade` WHERE `id`='$fetchm->grade'");
                            $ftpgrd= mysqli_fetch_object($grdp);
                          $grd = $ftpgrd->grade_name; 
                           $query7 = mysqli_query($con,"SELECT x.`pd` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`pyear` = '$year' AND x.`pmonth` = '$month' AND x.`mstr_id` = '$emp_id'"); 
                           $count1 = mysqli_num_rows($query7);
                          if($count1 > 0) {
                          $exp7 = mysqli_fetch_object($query7);
                          $working_days =  $exp7->pd;
                        }else{
                            $working_days =  0;
                        }
                        $query12 = mysqli_query($con,"SELECT (SUM(`l_adjast`)+SUM(`wol`)) AS ad FROM `hr_arrear_enrty ` WHERE `year` = '$year1' AND `month` = '$month1' AND `emp_id` = '$emp_id'");  
                           $count7 = mysqli_num_rows($query12);
                          if($count7 > 0) {
                          $exp12 = mysqli_fetch_object($query12);
                          $arrear_days =  $exp12->ad;
                        }else{
                            $arrear_days =  0;
                        }
                        $query9 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not`, `ca`, `ma`, `hra`, `from_mnt` FROM `hr_assignment_promotion_archive_new` WHERE `row_id` = '$fetchm->id' AND `from_mnt` <= '$currmont' AND `status_action` IN ('1','') ORDER BY `id` DESC LIMIT 0, 1");
                        
                          //$query = mysqli_query($con,"SELECT * FROM `hr_mstr_sal_component_copy` WHERE `status`='1' AND `grade` = '$grd' AND `created_on` < '$last_date' $query12 = mysqli_query($con,"SELECT (SUM(`l_adjast`)+SUM(`wol`)) AS ad FROM `hr_arrear_enrty ` WHERE `year` = '$year1' AND `month` = '$month1' AND `emp_id` = '$emp_id'");  
                           $count7 = mysqli_num_rows($query12);
                          if($count7 > 0) {
                          $exp12 = mysqli_fetch_object($query12);
                          $arrear_days =  $exp12->ad;
                        }else{
                            $arrear_days =  0;
                        };
                         $count4 = mysqli_num_rows($query9);
        if ($count4 > 0)
        {
        $exp = mysqli_fetch_object($query9);
        $basic = (int)str_replace(',', '',$exp->basic);
         $ctc = (int)str_replace(',', '',$exp->inc_present_ctc);
        $consolidated=$exp->consolidated_or_not;
        }
        else{
         $basic = (int)str_replace(',', '',$fetchm->basic);  
         $ctc = (int)str_replace(',', '',$fetchm->total_ctc);
         $consolidated=$fetchm->consolidated_or_not;  
        } 

       $query13 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not`, `ca`, `ma`, `hra`, `from_mnt` FROM `hr_assignment_promotion_archive_new` WHERE `row_id` = '$fetchm->id' AND `from_mnt` <= '$currmont1' AND `status_action` IN ('1','') ORDER BY `id` DESC LIMIT 0, 1");
                          
                           $count8 = mysqli_num_rows($query13);
        if ($count8 > 0)
        {
        $exp8 = mysqli_fetch_object($query13);
        $basic2 = (int)str_replace(',', '',$exp8->basic); 
         $ca2 = (int)str_replace(',', '',$exp8->ca); 
         $ma2 = (int)str_replace(',', '',$exp8->ma);
         $hra2 = (int)str_replace(',', '',$exp8->hra);
         $ctc1 = (int)str_replace(',', '',$exp8->inc_present_ctc); 
        $consolidated1=$exp8->consolidated_or_not;
        }
        else{         
  
         $basic2 = (int)str_replace(',', '',$fetchm->basic); 
         $ca2 = (int)str_replace(',', '',$fetchm->ca); 
         $ma2 = (int)str_replace(',', '',$fetchm->ma);
         $hra2 = (int)str_replace(',', '',$fetchm->hra);
         $ctc1 = (int)str_replace(',', '',$fetchm->total_ctc);
         $consolidated1=$fetchm->consolidated_or_not; 
        }


                          $ctc_pay = $ctc/$d*$working_days; 
                          $arrear_ctc_pay =  round($ctc1/$d2*$arrear_days);                        
                          if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                            $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp1 = mysqli_fetch_object($query1);
                          $epf_rate = $exp1->value;
                         $epf = $basic*$epf_rate/100; 
                         $query_1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYER EPF' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp_1 = mysqli_fetch_object($query_1);
                          $epf_rate_empr = $exp_1->value;
                         $empr_rate = $basic*$epf_rate_empr/100;
                         $query_2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYER EPS' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp_2 = mysqli_fetch_object($query_2);
                          $epf_rate_empe = $exp_2->value;
                         $empe_rate = $basic*$epf_rate_empe/100;                          
                          $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp2 = mysqli_fetch_object($query2);
                          $esi_rate = $exp2->value;                         
                          $gross =  ($ctc - $epf) * 100 / (100 + $esi_rate);
                          $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp3 = mysqli_fetch_object($query3);
                          $esi_upto = $exp3->value;
                          if($gross>$esi_upto) {                            
                            $total_gross = $ctc - $epf;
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
                          } else{ $epf = 0;  $empr_rate=0; $empe_rate=0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }

                          if (isset($consolidated1) && ($consolidated1=='No' || $consolidated1=='n/a')) {
                            $query14 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date1' ORDER BY `id` ASC LIMIT 0, 1");
                          $exp9 = mysqli_fetch_object($query14);
                          $epf_rate1 = $exp9->value;
                         $epf1 = $basic2*$epf_rate1/100; 
                          $query_11 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYER EPF' AND `created_on` < '$last_date1' ORDER BY `id` DESC");
                          $exp_11 = mysqli_fetch_object($query_11);
                          $epf_rate_empr1 = $exp_11->value;
                         $empr_rate1 = $basic*$epf_rate_empr1/100;
                         $query_21 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYER EPS' AND `created_on` < '$last_date1' ORDER BY `id` DESC");
                          $exp_21 = mysqli_fetch_object($query_21);
                          $epf_rate_empe1 = $exp_21->value;
                         $empe_rate1 = $basic*$epf_rate_empe1/100;                            
                          $query15 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date1' ORDER BY `id` DESC");
                          $exp10 = mysqli_fetch_object($query15);
                          $esi_rate1 = $exp10->value;                         
                          $gross3 =  ($ctc2 - $epf1) * 100 / (100 + $esi_rate1);
                          $gross4 = $ctc2 - $epf1;
                          $query16 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp11 = mysqli_fetch_object($query16);
                          $esi_upto1 = $exp11->value;
                          if($gross4>$esi_upto1) {                            
                            $total_gross2 = $gross4;
                            $esi_appli1 = 'No';
                            $esi_emye1 = 0;
                            $esi_empr1=0;
                          }  else {
                            $total_gross2 = $gross3;
                            $esi_appli1 = 'Yes';
                            $query16 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date1' ORDER BY `id` ASC LIMIT 0, 1");
                          $exp16 = mysqli_fetch_object($query16);
                          $esi_emye1 = $total_gross2 * $exp16->value/100;
                          $esi_empr1 = $gross3*$esi_rate1/100;         
                          }
                          } else{ $epf1 = 0; $empr_rate1=0; $empe_rate1=0; $esi1 = 0; $total_gross2 = $ctc2;$esi_emye1=0; $esi_empr1=0; }


                          $basic1 = $basic/$d*$working_days; 
                          $ca = $exp->ca/$d*$working_days; 
                          $ma = $exp->ma/$d*$working_days;
                          $hra = $exp->hra/$d*$working_days;
                          if($fetchm->appointed_for=="Site"){
                              $inc = $total_gross2*0.1;                             
                            } else{
                               $inc = 0;     
                            }
                          $sp = $total_gross2 - ( $basic1 + $hra + $ca + $ma + $inc );  

                          $basic2 = round($basic2/$d2*$arrear_days); 
                          $ca2 = round($ca2/$d2*$arrear_days); 
                          $ma2 = round($ma2/$d2*$arrear_days);
                          $hra2 = round($hra2/$d2*$arrear_days);


                          $result = mysqli_query($con,"SELECT SUM(z.emi) as paid  FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = $emp_id AND x.`status`='1' AND z.`espay_status` = '1' AND x.`esadv_id` != '' AND z.month= '$currmont' GROUP BY z.`early_sal_req_id`");
                           $rs =mysqli_fetch_object($result); 
                           $result1 = mysqli_query($con,"SELECT SUM(z.emi_amount) as paid  FROM  `hr_advanceloan_request` x, `hr_advloan_emi_month_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = $emp_id AND x.`status`='1' AND z.`pay_status` = '1'AND z.`my_details`= '$currmont' GROUP BY z.`req_id`");
                           $rs1 =mysqli_fetch_object($result1); 
                           $result2 = mysqli_query($con,"SELECT SUM(z.amount_paid) as paid  FROM  `hr_assetfinance_request` x, `hr_assetfinance_emi_month_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = $emp_id AND x.`status`='1' AND z.`pay_status` = '1'AND z.`my_details`= '$currmont' GROUP BY z.`req_id`");
                           $rs2 =mysqli_fetch_object($result2); 

                           $total_gross1 = $total_gross/$d*$working_days;
                           $esi_emye1 = $esi_emye/$d*$working_days;
                           $epf4 = $epf/$d*$working_days;
                           $epf_empr = $empr_rate/$d*$working_days;
                           $epf_empe = $empe_rate/$d*$working_days;
                           $net = $total_gross1 - ($esi_emye1 + $epf4 + $rs->paid + $rs1->paid + $rs2->paid);

                           $total_gross3 = $total_gross2/$d2*$arrear_days;
                           $esi_emye2 = $esi_emye1/$d2*$arrear_days;
                           $esi_empr2 = $esi_empr1/$d2*$arrear_days;
                           $epf2 = $epf1/$d2*$arrear_days;
                           $epf_empr2 = $empr_rate1/$d2*$arrear_days;
                           $epf_empe2 = $empe_rate1/$d2*$arrear_days;
                           if($fetchm->appointed_for=="Site"){
                              $inc1 = $total_gross3*0.1;                             
                            } else{
                               $inc1 = 0;     
                            }
                           $sp1 = $total_gross3 - ( $basic2 + $hra2 + $ca2 + $ma2 + $inc1);
                           $net1 = $total_gross3 - ($esi_emye2 + $epf2);


                           $result7 = mysqli_query($con,"SELECT *  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` z WHERE x.`unique_id` = z.`id` AND x.`emp_id` = $emp_id AND z.`status`='1' AND z.month= '$currmont'");
                           $rs7 = mysqli_affected_rows($con); 
                           if($rs7 > 0){ $status = "Raised";}  else{ $status = "Not Raised";} 
                           if (isset($fetchm->emp_name)){
                                      if($fetchm->ref_id==0) {
                                        $emp_name = $fetchm->emp_name;
                                        $query5 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$emp_name'");
                                        $exp5 = mysqli_fetch_object($query5);
                                        $full_nm = $exp5->fullname;
                                      } else {
                                        $full_nm = $fetchm->emp_name;
                                      } 
                                    }
                                    $employ_id = $fetchm->employee_id;
                                    $query10 = mysqli_query($con, "SELECT `orgn_nm` FROM `hr_assignment_promotion_archive_new` WHERE `row_id` = '$fetchm->id'AND `from_mnt` <= '$currmont' AND `status_action` IN ('1','') ORDER BY `id` DESC LIMIT 0, 1");
                          
                          
                          $count5 = mysqli_num_rows($query10);
        if ($count5 > 0)
        {
        $exp1 = mysqli_fetch_object($query10);
        $orgn_nm = $exp1->org_nm;
        }
        else{
         $orgn_nm = $fetchm->org_nm;  
        }
                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$orgn_nm'");
                                       $ftporg= mysqli_fetch_object($orgp);                                      
                                       $organisation = $ftporg->organisation;

                                       $query11 = mysqli_query($con, "SELECT `location` FROM `hr_assignment_promotion_archive_new` WHERE `row_id` = '$fetchm->id' AND  `from_mnt` <= '$currmont' AND `status_action` IN ('1','') ORDER BY `id` DESC LIMIT 0, 1");
                          $count6 = mysqli_num_rows($query11);
                          if ($count6 > 0)
                          {
                          $exp2 = mysqli_fetch_object($query11);
                          $loc = $exp2->location;
                          }
                          else{
                           $loc = $fetchm->location_id;  
                          }
                                    

                                       $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$loc'");
                                       $ftploc= mysqli_fetch_object($locp);                                      
                                       $lname = $ftploc->lname;

                                       $query11 = mysqli_query($con, "SELECT `department` FROM `hr_assignment_promotion_archive_new` WHERE `row_id` = '$fetchm->id' AND `from_mnt` <= '$currmont' AND `status_action` IN ('1','') ORDER BY `id` DESC LIMIT 0, 1");
                          
                          
                          $count6 = mysqli_num_rows($query11);
                                    if ($count6 > 0)
                                    {
                                    $exp2 = mysqli_fetch_object($query11);
                                    $dept = $exp2->department;
                                    }
                                    else{
                                     $dept = $fetchm->department_id;  
                                    }
        
                                    $locp= mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$dept'");
                                       $ftploc= mysqli_fetch_object($locp);                                      
                                       $deptname = $ftploc->dept_name; 
                                    
                                       $console = $consolidated;
                                       if ($consolidated=='No' || $consolidated=='n/a') { 
                                      $epfappli = 'Yes'; 
                                      } else {
                                      $epfappli = 'No';
                                      }
                                      if ($consolidated=='Yes') { 
                                      $esi = 'NA'; 
                                      } else { 
                                      $esi = $esi_appli;                                       
                                      }  
                                      $ctc = number_format($ctc,2);
                                      $pay_days = $working_days;

                                      $ctc_pay = number_format($ctc_pay,2);
                                      $arrear_ctc_pay = number_format($arrear_ctc_pay,2);
                                      $basic = number_format($basic1+$basic2,2);
                                      $hra = number_format($hra+$hra2,2);
                                      $ca = number_format($ca+$ca2,2);
                                      $ma = number_format($ma+$ma2,2);
                                      $inc = number_format($inc+$inc1,2);
                                      $sp = number_format($sp+$sp1,2);
                                      $gross = number_format($total_gross/$d*$working_days+$total_gross3,2);
                                      $esi_emye = number_format($esi_emye/$d*$working_days+$esi_emye2,2);
                                      $epf = number_format($epf/$d*$working_days+$epf2,2);
                                      $epf4 = number_format($epf_empr+$epf_empe+$epf_empr2+$epf_empe2,2);
                                      $esi_empr =  number_format($esi_empr/$d*$working_days+$esi_empr2,2);
                                      if($rs->paid){$s_adv = $rs->paid;}else{$s_adv = '0.00';}
                                       if($rs1->paid){$l_adv = $rs1->paid;}else{$l_adv = '0.00';}
                                       if($rs2->paid){$ast_fin = $rs2->paid;}else{$ast_fin = '0.00';}

                                $result2 = mysqli_query($con,"SELECT x.* FROM `hr_mstr_deductions` x, `hr_monthly_deduction` y WHERE y.`deduction_id` = x.`id` AND y.month = '$currmont' GROUP BY x.`id` ");
                                   $total_appr_amount = 0; 
                                  while($fetch2=mysqli_fetch_object($result2))
      {    
      $appr_amount1 =array();     
        $emidetails = mysqli_query($con , "SELECT SUM(y.`appr_amount`) as amount FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`deduction_id` = '$fetch2->id' AND x.`month` = '$currmont' AND x.`approval_status` = '2' AND y.`emp_srvc_reg_id` = '$fetchm->id' AND x.`uniqueid` = y.`uniqueid` GROUP BY y.`emp_srvc_reg_id`");
                   $fetchemidetails = mysqli_fetch_object($emidetails);
$appr_amount = $fetchemidetails->amount;
$appr_amount1[] = $fetchemidetails->amount;
if($appr_amount==''){  $appr_amount = 0; $appr_amount1[] = '0.00'; 
                 }        
               $appr_amount =  number_format($appr_amount,2);
               $total_appr_amount = $total_appr_amount + $appr_amount;
     } $total_net = $net - $total_appr_amount; $total_net = number_format($total_net+$net1,2);
     
                                        
                                      //if($ftploc->loc_type == 'project' && $working_days != 0){
                                          $timestamp    = strtotime($currmont);
                                         $first_dt = date('Y-m-01', $timestamp);
                                         $last_dt  = date('Y-m-t', $timestamp);
                                        $food = calFoodA($first_dt, $last_dt, $emp_id, $con);                             
                                      

                                             

                                         $food1 = calFoodA2($year1, $month1, $emp_id, $con);                                      
                                            
                                       
                                      

                                             $fooding = number_format($food+$food1,2);

                                             $total_net_pay = number_format($total_net+$fooding,2);

$lineData = array($full_nm,$employ_id,$organisation,$lname,$deptname,$console,$epfappli,$esi,$ctc,$pay_days,$arrear_days,$ctc_pay,$arrear_ctc_pay,$basic,$hra,$ca,$ma,$inc,$sp,$gross,$esi_emye,$epf,$esi_empr,$epf4,$s_adv,$l_adv,$ast_fin,$total_net,$fooding,$total_net_pay,$status );
$appr_amount1 = array_merge($lineData,$appr_amount1);
fputcsv($file,$appr_amount1);  
}      
fclose($file); 
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 
readfile($filename);
// deleting file
unlink($filename);
exit();
?>
