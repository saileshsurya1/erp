<?php require_once('../auth.php');
include("../config.php"); 
$d=cal_days_in_month(CAL_GREGORIAN,$_POST['month'],$_POST['year']);
$thisday = date('d/m/Y');

$filename = "empepf_report.csv";
$file = fopen($filename,"w");
 $whr1='';
 $whr5='';
$whr4='';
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
                        
$lineData = array("Month: ", $_POST['month'].'/'.$_POST['year']);
fputcsv($file,$lineData);
$lineData = array("Total Working Days: ", $d);
fputcsv($file,$lineData);
$lineData = array("Generated On: ", $thisday );
fputcsv($file,$lineData);
     
$lineData = array("EMPLOYEE NAME","ORGANISATION","LOCATION","UAN NO.","PRESENT DAYS","BASIC","BASIC PAY","EMPLOYEE EPF","EPF EMYE","EPF EMPR");


fputcsv($file,$lineData);


                    $all_fullbasic=0;
                    $all_basic=0;
                    $all_epf=0;
                    $all_epf_emye=0;
                    $all_epf_empr=0;
                    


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
                                                
                          if (isset($consolidated) && ($consolidated=='No' || $consolidated=='n/a')) {
                            $query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp1 = mysqli_fetch_object($query1);
                          $epf_rate = $exp1->value;
                         $epf = $basic*$epf_rate/100;                           
                         $query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYER EPF' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp2 = mysqli_fetch_object($query2);
                          $epf_emye_rate = $exp2->value;
                         $epf_emye = $basic*$epf_emye_rate/100;

                         $query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYER EPS' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp3 = mysqli_fetch_object($query3);
                          $epf_empr_rate = $exp3->value;
                         $epf_empr = $basic*$epf_empr_rate/100;  
                         
                          } else{ $epf = 0;  }
                             if(!$epf==0) { 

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
                                       
                                       $query11 = mysqli_query($con, "SELECT `location` FROM `hr_assignment_promotion_archive` WHERE `promotion_final_status`='Raised' AND `row_id` = '$fetchm->id' AND `from_dt` >= '$currmont' ORDER BY `id` DESC");
                          
                          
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
                                       $epf_no = $fetchm->exp_epf_no;
                                      
                                      $pay_days = $working_days;
                                      
                                     $basic1 = $basic/$d*$working_days;
                                      $fullbasic = number_format($basic,2);
                                      $basic_pay = number_format($basics/$d*$working_days,2);
                                      $epf = number_format($epf/$d*$working_days,2);
                                      $epf_emye = number_format($epf_emye/$d*$working_days,2);
                                      
                                      $epf_empr =  number_format($epf_empr/$d*$working_days,2);

                                      $all_fullbasic+=$basic;
                                      $all_basic+=$basic1;
                                      $all_epf+=$epf;
                                      $all_epf_emye+=$epf_emye;
                                      $all_epf_empr+=$epf_empr;


$lineData = array($full_nm,$organisation,$lname,$epf_no,$pay_days,$fullbasic,$basic,$epf,$epf_emye,$epf_empr);

fputcsv($file,$lineData);  
}      
}
$all_fullbasic = number_format($all_fullbasic,2);
                  $all_basic = number_format($all_basic,2);
                  $all_epf = number_format($all_epf,2);
                  $all_epf_emye = number_format($all_epf_emye,2);
                  $all_epf_empr = number_format($all_epf_empr,2);
$lineData = array('','','','','',$all_fullbasic,$all_basic,$all_epf,$all_epf_emye,$all_epf_empr);

fputcsv($file,$lineData); 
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