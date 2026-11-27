<?php
//======================================================================================
# Module Name: HR Module
# Page Name: pdfdownload.php
# About Page: This page is used for PDF download for ESI Reports.
# Creation Date: 2022-04-06
//======================================================================================

error_reporting(0);
require_once('html2pdf/html2pdf.class.php');
require_once('../auth.php');
include("../config.php");  
$d=cal_days_in_month(CAL_GREGORIAN,$_POST['month'],$_POST['year']);

                                     
$msgg='';
                  
                           $whr='';
                            $whr5='';
$whr4='';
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
                         $year = $_POST['year'];
                          $month = $_POST['month'];
                        $currmont = $year.'-'.$month;
                          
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
                        $sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_service_register` WHERE ((`addnl_lst_wrking_dt`='0000-00-00' OR `addnl_lst_wrking_dt`>'$last_date') AND `date_of_joining`< '$last_date' AND `emp_srvc_reg_update` = '1'  $whr $whr3) $whr2");    

        $msgg.="
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:8px;font-size:12px;}
                    .alright{text-align: right;}
                    .addrs{width: 340px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
                $msgg.="
                <table align='center' style='width:680px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='9' align='center'><strong>ESI REPORT</strong></td></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class='addrs' colspan='4'>
                                <strong>Month : </strong>$currmont    
                            </td>
                            <td class='addrs'  colspan='5'>
                                <strong>Total Working Days : </strong>$d
                            </td>
                        </tr>
                        <tr style='background-color:#a2fc8b;'>                                                         
                            <td>EMPLOYEE NAME</td>                            
                            <td>ORGANISATION</td>
                            <td>LOCATION</td>
                            <td>ESI NO.</td>                            
                            <td>PRESENT DAYS</td>                            
                            <td>GROSS</td>
                            <td>GROSS PAY</td> 
                            <td>ESI EMYE</td>                            
                            <td>ESI EMPR</td>                      
                          </tr>";

                          $all_fullgross=0;
                    $all_gross=0;
                    $all_esi_emye=0;
                    $all_esi_empr=0;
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
                            
                            $esi_emye = 0;
                            $esi_empr=0;
                          }  else {
                            $total_gross = $gross;
                            
                            $query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                          $exp4 = mysqli_fetch_object($query4);
                          $esi_emye = $total_gross * $exp4->value/100;
                          $esi_empr = $gross*$esi_rate/100;         
                          }
                          } else{ $epf = 0; $esi = 0; $total_gross = $ctc;$esi_emye=0; $esi_empr=0; }
                                                                               
                           if(!$esi_emye==0) { 
                           
                           $esi_emye1 = $esi_emye/$d*$working_days;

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
                                       $esi_no = $fetchm->exp_esi_no;
                                      
                                      $pay_days = $working_days;
                                      
                                     $gross1 = $total_gross/$d*$working_days;
                                      $fullgross = number_format($total_gross,2);
                                      $gross = number_format($total_gross/$d*$working_days,2);
                                      $esi_emye = number_format($esi_emye/$d*$working_days,2);
                                      
                                      $esi_empr =  number_format($esi_empr/$d*$working_days,2);

                                      $all_fullgross+=$total_gross;
                                      $all_gross+=$gross1;
                                      $all_esi_emye+=$esi_emye;
                                      $all_esi_empr+=$esi_empr;

                    $msgg.="<tr> 
                            <td>$full_nm</td>                            
                            <td>$organisation</td>                            
                            <td>$lname</td>
                            <td>$esi_no</td>
                            <td>$pay_days</td>                            
                            <td>$fullgross</td>                            
                            <td>$gross</td>
                            <td>$esi_emye</td> 
                            <td>$esi_empr</td>  
                          </tr>";
                      }
                  }
                  $all_fullgross = number_format($all_fullgross,2);
                  $all_gross = number_format($all_gross,2);
                  $all_esi_emye = number_format($all_esi_emye,2);
                  $all_esi_empr = number_format($all_esi_empr,2);
                  $msgg.="  </tbody>
                  <tfoot>
                                <tr style='background-color:#ed7b88;'>
                            
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                                                       
                            <th><strong>$all_fullgross</strong></th>
                            
                            <th><strong>$all_gross</strong></th>
                            <th><strong>$all_esi_emye</strong></th>
                            <th><strong>$all_esi_empr</strong></th>                           
                            
                          </tr>
                            </tfoot>
                </table>
            </body>
        </html>";


//echo $msgg;exit();

if(isset($msgg)){
    try{        
        
        $html2pdf = new HTML2PDF('L', 'A4', 'en', true, 'UTF-8', array(5, 5, 5, 5));
        $html2pdf->setDefaultFont("dejavuserif");
        $html2pdf->setTestTdInOnePage(false);
        $html2pdf->pdf->SetDisplayMode('real','continuous');        
        $html2pdf->writeHTML($msgg);
        $pdffilename = "esi_report.pdf";
        ob_end_clean();        
        $html2pdf->Output($pdffilename,'D');//Download Without Saving.

    }catch(HTML2PDF_exception $e){ echo $e; exit; }
}        
?>

