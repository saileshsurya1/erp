<?php require_once('../auth.php');
include("../config.php"); 
$d=cal_days_in_month(CAL_GREGORIAN,$_POST['month'],$_POST['year']);
$thisday = date('d/m/Y');
$filename = "empsalaryprocessing_report.csv";
$file = fopen($filename,"w");
$whr5='';
$whr4='';
 $whr1='';
                       if( isset($_POST['org'])){
                          $orgntn1 = $_POST['org'];
                          if($orgntn1!='' && $orgntn1!=0){
                            $whr1.=" AND z.`org_nm` = $orgntn1 ";
                          }
                        }
                        if( isset($_POST['loc'])){
                          $loc1 = $_POST['loc'];
                          if($loc1!=''){
                            $whr1.=" AND z.`loc_id` = $loc1 ";
                          }
                        } 
                        $year = $_POST['year'];
                          $month = $_POST['month'];
                        $currmont = $year.'-'.$month;
                  $result8 = mysqli_query($con,"SELECT COUNT(*) as processed  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` z WHERE x.`unique_id` = z.`id` AND z.`status`='1' AND z.`month`= '$currmont' $whr1");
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
                        if( isset($_POST['loc'])){
                          $loc = $_POST['loc'];
                          if($loc!=''){
                            $whr.=" AND `location_id` = $loc ";
                            $whr4.=" AND x.`location` =$loc ";
                             $whr5.=" AND x.`location` NOT IN ($loc) ";
                          }
                        }
                        if( isset($_POST['orgntn']) && isset($_POST['loc'])){
                             $whr5='';
                             $whr5.=" AND ( x.`org_nm` NOT IN ($orgntn) OR x.`location` NOT IN ($loc)) ";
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
                        $empID=array();
                        $empID1=array();
                        $sql_fetchm1 = mysqli_query($con,"SELECT x.* FROM  hr_assignment_promotion_archive x, hr_employee_service_register y WHERE x.`promotion_final_status`='Raised' AND  x.`from_dt` >= '$currmont' AND x.row_id = y.id  $whr4 AND (y.`addnl_lst_wrking_dt`='0000-00-00' OR y.`addnl_lst_wrking_dt`>'$last_date') AND y.`date_of_joining`< '$last_date' AND y.`emp_srvc_reg_update` = '1' GROUP BY x.`row_id`  DESC");
                         while ($fetchm1 = mysqli_fetch_object($sql_fetchm1)) {
                             array_push($empID, $fetchm1->row_id);
                         }
                         $output = implode(', ', $empID);
                         if(!$output==''){
                             $whr2="OR (`id` IN ($output))";}
                             
                             $sql_fetchm2 = mysqli_query($con,"SELECT x.* FROM  hr_assignment_promotion_archive x,  hr_employee_service_register y WHERE x.`promotion_final_status`='Raised' AND  x.`from_dt` >= '$currmont' AND x.row_id = y.id $whr5  AND (y.`addnl_lst_wrking_dt`='0000-00-00' OR y.`addnl_lst_wrking_dt`>'$last_date') AND y.`date_of_joining`< '$last_date' AND y.`emp_srvc_reg_update` = '1' GROUP BY x.`row_id` DESC ");
                         while ($fetchm2 = mysqli_fetch_object($sql_fetchm2)) {
                             array_push($empID1, $fetchm2->row_id);
                         }
                         $output1 = implode(', ', $empID1);
                         if(!$output1==''){
                             $whr3="AND `id` NOT IN ($output1)";  }
                        $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE ((`addnl_lst_wrking_dt`='0000-00-00' OR `addnl_lst_wrking_dt`>'$last_date') AND `date_of_joining`< '$last_date' AND `emp_srvc_reg_update` = '1' $whr $whr3) $whr2"); 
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
$lineData = array("EMPLOYEE NAME","EMP ID","ORGANISATION","LOCATION","CONSOL","PF","ESI","CTC","PAY DAYS","CTC PAY","BASIC","HRA","CA","MA","SP","GROSS","ESI EMYE","EPF EMYE","ESI EMPR","EPF EMPR","S. ADV","L. ADV","AST FIN","NET","STATUS");
$deduct = array_merge($lineData,$deduct);

fputcsv($file,$deduct);
while ($fetchm = mysqli_fetch_object($sql_fetchm)) {
                            if($fetchm->ref_id==0) {
                          $emp_id = $fetchm->emp_name;                          
                          } else {
                          $query6 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status`='1' AND `mstr_ref_id` = '$fetchm->ref_id'");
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
                        $query9 = mysqli_query($con, "SELECT `basic`, `inc_present_ctc`, `consolidated_or_not` FROM `hr_assignment_increment_archive` WHERE `inc_final_status`='Raised' AND `row_id` = '$fetchm->id' AND `from_dt` >= '$currmont' ORDER BY `id` DESC");
                        
                          //$query = mysqli_query($con,"SELECT * FROM `hr_mstr_sal_component_copy` WHERE `status`='1' AND `grade` = '$grd' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                         $count4 = mysqli_num_rows($query9);
        if ($count4 > 0)
        {
        $exp = mysqli_fetch_object($query9);
        $basic = $exp->basic;
         $ctc = $exp->inc_present_ctc;
        $consolidated=$exp->consolidated_or_not;
        }
        else{
         $basic = $fetchm->basic;  
         $ctc = $fetchm->total_ctc;
         $consolidated=$fetchm->consolidated_or_not;  
        } 
                          $ctc_pay = $ctc/$d*$working_days;                        
                          if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                            $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp1 = mysqli_fetch_object($query1);
                          $epf_rate = $exp1->value;
                         $epf = $basic*$epf_rate/100;                           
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
                          } else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }
                          $basic1 = $basic/$d*$working_days; 
                          $ca = $exp->ca/$d*$working_days; 
                          $ma = $exp->ma/$d*$working_days;
                          $hra = $exp->hra/$d*$working_days;
                          $sp = $ctc_pay - ( $basic1 + $hra + $ca + $ma );                                                      
                          $result = mysqli_query($con,"SELECT SUM(z.emi) as paid  FROM  `hr_earlysalary_request` x, `hr_earlysalary_emi_details` z WHERE x.`early_sal_req_id` = z.`early_sal_req_id` AND x.`fullname_id` = $emp_id AND x.`status`='1' AND z.`espay_status` = '1' AND x.`esadv_id` != '' AND z.month= '$currmont' GROUP BY z.`early_sal_req_id`");
                           $rs =mysqli_fetch_object($result); 
                           $result1 = mysqli_query($con,"SELECT SUM(z.emi_amount) as paid  FROM  `hr_advanceloan_request` x, `hr_advloan_emi_month_details` z WHERE x.`req_id` = z.`req_id` AND x.`fullname_id` = $emp_id AND x.`status`='1' AND z.`pay_status` = '1'AND z.`my_details`= '$currmont' GROUP BY z.`req_id`");
                           $rs1 =mysqli_fetch_object($result1); 
                           $result2 = mysqli_query($con,"SELECT SUM(z.amount_paid) as paid  FROM  `hr_assetfinance_request` x, `hr_assetfinance_emi_month_details` z WHERE x.`af_req_id` = z.`af_req_id` AND x.`name_id` = $emp_id AND x.`status`='1' AND z.`pay_status` = '1'AND z.`my_details`= '$currmont' GROUP BY z.`req_id`");
                           $rs2 =mysqli_fetch_object($result2); 
                           $total_gross1 = $total_gross/$d*$working_days;
                           $esi_emye1 = $esi_emye/$d*$working_days;
                           $epf1 = $epf/$d*$working_days;
                           $net = $total_gross1 - ($esi_emye1 + $epf1 + $rs->paid + $rs1->paid + $rs2->paid);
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
                                    $query10 = mysqli_query($con, "SELECT `org_nm` FROM `hr_assignment_promotion_archive` WHERE `promotion_final_status`='Raised' AND `row_id` = '$fetchm->id' AND `from_dt` >= '$currmont' ORDER BY `id` DESC");
                          
                          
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

                                       $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$fetchm->location_id'");
                                       $ftploc= mysqli_fetch_object($locp);                                      
                                       $lname = $ftploc->lname;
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
                                      $basic = number_format($basic1,2);
                                      $hra = number_format($hra,2);
                                      $ca = number_format($ca,2);
                                      $ma = number_format($ma,2);
                                      $sp = number_format($sp,2);
                                      $gross = number_format($total_gross/$d*$working_days,2);
                                      $esi_emye = number_format($esi_emye/$d*$working_days,2);
                                      $epf = number_format($epf/$d*$working_days,2);
                                      $esi_empr =  number_format($esi_empr/$d*$working_days,2);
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
     } $total_net = $net - $total_appr_amount; $total_net = number_format($total_net,2);

$lineData = array($full_nm,$employ_id,$organisation,$lname,$console,$epfappli,$esi,$ctc,$pay_days,$ctc_pay,$basic,$hra,$ca,$ma,$sp,$gross,$esi_emye,$epf,$esi_empr,$epf,$s_adv,$l_adv,$ast_fin,$total_net,$status );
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