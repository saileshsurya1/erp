<?php
require_once('../config.php');
include('attendance_function.php');
$id= $_GET['id'];
$viewquery = mysqli_query($con, "SELECT x.*, y.`month` FROM `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND x.`id` = '$id'");
$fetchview =mysqli_fetch_object($viewquery);

$time = explode('-', $fetchview->month);
$d=cal_days_in_month(CAL_GREGORIAN,$time[1],$time[0]);

$last_date = $fetchview->month.'-'.$d.' 00:00:00';

$currmont = $time[0].'-'.$time[1];


                                                
                                                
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
                                                           
                                              
                                              
                                               

?>
<?php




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

 ?>
 <head>
<link href="<?php echo SITE_URL;?>/basic/css/bootstrap.min.css" rel="stylesheet">

<link href="<?php echo SITE_URL;?>/basic/css/custom-menu.css" rel="stylesheet">
   
    
 <title>Salaryslip - <?php echo $fetchview->req_id;?></title> 
 </head>   

  
      <section class="container salarytable">
         <div class="row">
               <div class="col-lg-12">                  
                  
                  
                  <span style="float:right;margin-right:1em;">
                    <a class="btn btn-warning btn-xs" target="_blank" href="download_salary_slip.php?id=<?php echo $id;?>" style="font-weight: bold; ">Download PDF</a>
                  </span>
               </div>
            </div>                         
            <div class="row">
               <div class="col-lg-2 col-md-2"></div>
               <div class="col-lg-8 col-md-8 text-center float-left">
                  <?php
                                    $orgp= mysqli_query($con, "SELECT `organisation`, `cin_no` FROM `prj_organisation` WHERE `id`='$fetchview->org_nm'");
                                       $ftporg= mysqli_fetch_object($orgp);
                                       $og_nm = $ftporg->organisation;
                                     ?>
                  <h4><?php echo $og_nm;?> - (<?php  echo $gt_year.'-'.$newyr; ?>)</h4>
                  <?php if($fetchview->org_nm=='2'){?>
                  <h5>2ND LANE, GANDHI NAGAR, NEAR KALKI TEMPLE, BERHAMPUR, ODISHA 760001</h5>
               <?php } else {?>
                  <h5>A/24, BDA HIG DUPLEX ANANT VIHAR PHASE 2, POKHARIPUT, BHUBANESWAR, ODISHA 751020</h5>
               <?php }?>
                  <h5>CIN NO. <?php echo strtoupper($ftporg->cin_no); ?></h5>
               </div>
               <div class="col-lg-2 col-md-2">
                  <img src="images/logo.png" alt="logo" class="img-responsive float-right" width="80">
               </div>
            </div>    

            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0" style="border-right:1px solid #747474 !important; border-left:1px solid #747474 !important; border-top: 1px dashed #747474!important;">
                  <h4 class="text-center" style="border-bottom:1px dashed #747474!important; font-weight: bold;">Pay Slip For <?php echo date('F - Y',strtotime($fetchview->month.'-01'));?></h4>
               </div>
               <div class="col-lg-12 col-md-12 col-sm-12 p-0">
                  <table class="table mb-0" style="border-right:1px solid #747474 !important; border-left:1px solid #747474 !important;">
                    <tbody>
                     <tr>
                        <td class="border-0 fw-bolder">Employee Code</td>
                        <?php 
                        $empcode= mysqli_query($con, "SELECT z.`employee_id` as emplID FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = '$fetchview->emp_id' UNION ALL SELECT  z.`employee_id` as emplID FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` AND k.`id` = '$fetchview->emp_id'");
                                       $ftempcode= mysqli_fetch_object($empcode);?>
                        <td class="border-0"> : <?php echo $ftempcode->emplID;?></td>
                        <td class="border-0 fw-bolder">Name</td>
                        <?php                        
                        $ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchview->emp_id'");
                        $ftchres = mysqli_fetch_object($ftchqry);                                        
                      ?>
                        <td class="border-0"> : <?php echo $ftchres->fullname;?></td>
                         <td class="border-0 fw-bolder">Tax Regime</td>
                        <td class="border-0"> : Regular Tax Regime</td>
                     </tr>
                     <tr>
                        <td class="border-0 fw-bolder">Department</td>
                        <?php                        
                                    $deptp= mysqli_query($con, "SELECT k.`dept_name`, a.*, l.`lname` FROM  `hr_department` k, `hr_location` l, (SELECT z.`department_id`, z.`position`, z.`location_id`, z.`statutory_pan_no`, z.`statutory_uan_no`, z.`statutory_pf_no`, z.`statutory_esi_no`, z.`bank_name`, z.`date_of_joining`, z.`basic`, z.`hra`, z.`ca`, z.`ma`, z.`id` as empID, z.`appointed_for` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = '$fetchview->emp_id' UNION ALL SELECT z.`department_id`, z.`position`, z.`location_id`, z.`statutory_pan_no`, z.`statutory_uan_no`, z.`statutory_pf_no`, z.`statutory_esi_no`, z.`bank_name`, z.`date_of_joining`, z.`basic`, z.`hra`, z.`ca`, z.`ma`, z.`id` as empID, z.`appointed_for` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` AND k.`id` = '$fetchview->emp_id') AS a WHERE a.`department_id` = k.`id` AND a.`location_id`=l.`id`");
                                      
                                       $ftpdept= mysqli_fetch_object($deptp);

                                       $query9 = mysqli_query($con, "SELECT k.`dept_name`, a.*, l.`lname` FROM  `hr_department` k, `hr_location` l, (SELECT z.`department`, z.`designation` AS position, z.`location`, w.`statutory_pan_no`, w.`statutory_uan_no`, w.`statutory_pf_no`, w.`statutory_esi_no`, w.`bank_name`, w.`date_of_joining`, z.`basic`, z.`hra`, z.`ca`, z.`ma`, z.`inc`, w.`id` as empID, w.`appointed_for` FROM `hr_employee_service_register` w, `mstr_emp` k, `hr_assignment_promotion_archive_new` z WHERE w.`ref_id` = 0 AND w.`emp_name` = '$fetchview->emp_id' AND z.`id` IN (SELECT MAX(`id`) FROM `hr_assignment_promotion_archive_new` GROUP BY `lst_applied_month`) UNION ALL SELECT z.`department`, z.`designation` AS position, z.`location`, w.`statutory_pan_no`, w.`statutory_uan_no`, w.`statutory_pf_no`, w.`statutory_esi_no`, w.`bank_name`, w.`date_of_joining`, z.`basic`, z.`hra`, z.`ca`, z.`ma`, z.`inc`, w.`id` as empID, w.`appointed_for` FROM `hr_employee_service_register` z, `mstr_emp` k, `hr_assignment_promotion_archive_new` z WHERE w.`ref_id` <> 0 AND k.`mstr_ref_id` = w.`ref_id` AND k.`id` = '$fetchview->emp_id' AND z.`id` IN (SELECT MAX(`id`) FROM `hr_assignment_promotion_archive_new` GROUP BY `lst_applied_month`)) AS a WHERE a.`department` = k.`id` AND a.`location`=l.`id` AND a.`lst_applied_month` > '$currmont' ORDER BY a.`id` ASC LIMIT 0, 1");

                                       
                          
                                          $count4 = mysqli_num_rows($query9);
                                         if ($count4 > 0)
                                         {
                                         $exp = mysqli_fetch_object($query9);
                                         $basic = (int)str_replace(',', '',$exp->basic); 
                                          $ca = (int)str_replace(',', '',$exp->ca); 
                                          $ma = (int)str_replace(',', '',$exp->ma);
                                          $hra = (int)str_replace(',', '',$exp->hra);
                                          
                                         }
                                         else{
                                          $basic = (int)str_replace(',', '',$ftpdept->basic); 
                                          $ca = (int)str_replace(',', '',$ftpdept->ca); 
                                          $ma = (int)str_replace(',', '',$ftpdept->ma);
                                          $hra = (int)str_replace(',', '',$ftpdept->hra);
                                           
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
                                         } else{ $epf = 0; $esi = 0; $esi_emye=0; $esi_empr=0; $total_gross = $fetchview->ctc;}

                                         $esi_emye1 = $esi_emye/$d*$fetchview->pay_days;

                                         $total_gross1 = $total_gross/$d*$fetchview->pay_days;

                                         if($exp->appointed_for=="Site"){
                                             $inc = $total_gross*0.1;                           
                                           } else{
                                              $inc = 0;     
                                           }

                                         

                                         $sp =  (float)$total_gross - ((float)$basic + (float)$hra + (float)$ca + (float)$ma + (float)$inc) ;

                                     $sp1 = (float)$total_gross1 - ((float)$fetchview->basic + (float)$fetchview->hra + (float)$fetchview->ca + (float)$fetchview->ma + (float)$fetchview->inc); 

                                     $sp2 = (float)$fetchview->gross_arrear - ((float)$fetchview->basic_arrear + (float)$fetchview->hra_arrear + (float)$fetchview->ca_arrear + (float)$fetchview->ma_arrear + (float)$fetchview->inc_arrear);

                                       $tot_gross_earn = (float)$basic + (float)$hra + (float)$ca + (float)$ma + (float)$sp + (float)$inc;

                                       $tot_net_earn = (float)$fetchview->basic + (float)$fetchview->hra + (float)$fetchview->ca + (float)$fetchview->ma + (float)$sp1 + (float)$fetchview->inc;

                                       $tot_arrear_earn = (float)$fetchview->basic_arrear + (float)$fetchview->hra_arrear + (float)$fetchview->ca_arrear + (float)$fetchview->ma_arrear + (float)$sp2 + (float)$fetchview->inc_arrear;


                                     ?>
                        <td class="border-0"> : <?php echo $ftpdept->dept_name;?></td>
                        <td class="border-0 fw-bolder">Designation</td>
                        <td class="border-0"> : <?php echo $ftpdept->position;?></td>
                         <td class="border-0 fw-bolder">Income Tax Number (PAN)</td>
                        <td class="border-0"> : <?php echo $ftpdept->statutory_pan_no;?></td>
                     </tr>
                     <tr>
                        <td class="border-0 fw-bolder">Location</td>
                        <td class="border-0"> : <?php echo $ftpdept->lname;?></td>
                        <td class="border-0 fw-bolder">PF Account Number</td>
                         <td class="border-0"> : <?php echo $ftpdept->statutory_pf_no;?></td>
                        <td class="border-0 fw-bolder">Universal Account Number (UAN)</td>
                        <td class="border-0"> : <?php echo $ftpdept->statutory_uan_no;?></td>
                     </tr>
                     <tr>
                        <td class="border-0 fw-bolder">Bank Details</td>
                        <td class="border-0"> : <?php //echo $ftpdept->bank_name;?></td>
                        <td class="border-0 fw-bolder">ESI Number</td>
                         <td class="border-0"> : <?php echo $ftpdept->statutory_esi_no;?></td>
                        <td class="border-0 fw-bolder">PR Account Number (PRAN)</td>
                        <td class="border-0"> : </td>
                      </tr>
                     <tr>
                        <td class="border-0 fw-bolder">Date of Joining</td>
                        <td class="border-0"> : <?php echo date('d F Y', strtotime($ftpdept->date_of_joining));?></td>
                        <td class="border-0" style="font-weight: bold;">Working Days</td>
                         <td class="border-0"> : <?php echo $d;?></td>
                        <td class="border-0" style="font-weight: bold;">Present Days</td>
                        <td class="border-0"> : <?php echo $fetchview->pay_days;?></td>
                      </tr>
                      <?php if($fetchview->arrear_day>0){?>
                      <tr>
                        <td class="border-0"> </td>
                        <td class="border-0"> </td>
                        <td class="border-0"> </td>
                        <td class="border-0"> </td>
                        <td class="border-0 fw-bolder">Arrear Days</td>
                        <td class="border-0"> : <?php echo $fetchview->arrear_day;?></td>
                      </tr>
                   <?php }?>
                    </tbody>
                  </table>
               </div>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0" style="border-top: 1px solid #747474!important; border-bottom: 1px solid #747474 !important;">
                  <table class="table mb-0" style="border-right:1px solid #747474 !important; border-left:1px solid #747474 !important;">
                     <tr>
                        <td class="p-0">
                        <table class="border-0 table">
                           <thead class="bg-dark text-white">
                               <tr class="fw-bolder fs-4">
                                 <th>Earnings</th>
                                 <th style="text-align: right;">Gross Salary</th>
                                 <th style="text-align: right;">Net Salary</th>
                                 <th style="text-align: right;">Arrear Salary</th>
                               </tr>
                             </thead>
                             <tbody>
                               <tr>
                                 <td class="fs-5 border-0 border-dashedrs">Basic pay</td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($basic, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->basic, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->basic_arrear, 2);?></td>
                                 
                               </tr>
                               <tr>
                                 <td class="fs-5 border-0 border-dashedrs">HRA</td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($hra, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->hra, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->hra_arrear, 2);?></td>
                               </tr>
                               <tr>
                                 <td class="fs-5 border-0 border-dashedrs">Conveyance Allowance</td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($ca, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->ca, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->ca_arrear, 2);?></td>
                               </tr>
                               
                               <tr>
                                 <td class="fs-5 border-0 border-dashedrs">Medical Allowance</td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($ma, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->ma, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->ma_arrear, 2);?></td>
                               </tr>
                            <?php if($fetchview->location_type=="Site"){?>
                               <tr>
                                 <td class="fs-5 border-0 border-dashedrs">Incentive</td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($inc, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->inc, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->inc_arrear, 2);?></td>
                               </tr>
                               <?php }?>
                               <tr>
                                 <td class="fs-5 border-0 border-dashedrs">Special Allowance</td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($sp, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($sp1, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($sp2, 2);?></td>
                               </tr>                              
                             </tbody>
                        </table>
                     </td>
                     <td class="p-0">
                        <table class="table border-0">
                           <thead class="bg-dark text-white">
                               <tr class="fw-bolder fs-4">                                 
                                  <th>Deductions</th>
                                 <th style="text-align: right;">Gross Salary</th>
                                 <th style="text-align: right;">Net Salary</th>
                                 <th style="text-align: right;">Arrear Salary</th>
                               </tr>
                             </thead>
                             <tbody>
                                                               
                                 <?php if($epf==0){?>                                    
                                 <?php }else{?>
                                    <tr>
                                    <td class="fs-5 border-0 border-dashedrs">Employee Deduction EPR @ <?php echo $epf_rate;?>%</td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->epf_empr, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->epf_empr_pay+$fetchview->epf_empe_pay, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->epf_empr_arr+$fetchview->epf_empe_arr, 2);?></td>
                              </tr>
                                 <?php }?>

                                 <?php if($esi_emye==0){?>                                    
                                 <?php }else{?>
                                    <tr>
                                    <td class="fs-5 border-0 border-dashedrs">Employee Deduction ESI @ <?php echo $exp4->value;?>%</td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($esi_emye, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($esi_emye1, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->esi_emye1_arrear, 2);?></td>
                              </tr>
                                 <?php }?>

                                 <?php if($fetchview->s_adv=='0.00'){?>                                    
                                 <?php }else{?>
                                    <tr>
                                    <td class="fs-5 border-0 border-dashedrs">Advance Salary</td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->s_adv, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->s_adv, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">0.00</td>
                              </tr>
                                 <?php }?>

                                 <?php if($fetchview->l_adv=='0.00'){?>                                    
                                 <?php }else{?>
                                    <tr>
                                    <td class="fs-5 border-0 border-dashedrs">Loan Advance EMI</td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->l_adv, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->l_adv, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">0.00</td>
                              </tr>
                                 <?php }?>

                                 <?php if($fetchview->ast_fin=='0.00'){?>                                    
                                 <?php }else{?>
                                    <tr>
                                    <td class="fs-5 border-0 border-dashedrs">Asset Finance EMI</td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->ast_fin, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->ast_fin, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">0.00</td>
                              </tr>
                                 <?php }?>
                              
                                                                
                                 <?php                            
                                 $result1 = mysqli_query($con,"SELECT y.`deduction_type`, x.`meta_value` FROM `hr_employee_salary_deduction` x, `hr_mstr_deductions` y WHERE x.`req_id` = '$fetchview->unique_id' AND `emp_id` = '$fetchview->emp_id' AND x.`meta_key` = y.`id` ");
                                 $total_amount = 0;
                                        while($fetch1=mysqli_fetch_object($result1))
            {                             $total_amount = $total_amount + (float)$fetch1->meta_value;
         
                                             ?>
                                             <tr>
                                 <td class="fs-5 border-0 border-dashedrs"><?php echo $fetch1->deduction_type;?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetch1->meta_value, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetch1->meta_value, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">0.00</td>
                                 </tr>
                            <?php }  
                              $tot_gross_deduct = (float)$epf + (float)$esi_emye + (float)$fetchview->s_adv + (float)$fetchview->l_adv + (float)$fetchview->ast_fin + $total_amount;

                                       $tot_net_deduct = (float)$fetchview->epf + (float)$esi_emye1 + (float)$fetchview->s_adv + (float)$fetchview->l_adv + (float)$fetchview->ast_fin + $total_amount;

                                       $tot_arrear_deduct = (float)$fetchview->epf_arrear + (float)$fetchview->esi_emye_arrear;

                                       $totl_gross = $tot_gross_earn - $tot_gross_deduct;
                                       $totl_net = ($tot_net_earn + $tot_arrear_earn + $fetchview->fooding_pay) - ($tot_net_deduct + $tot_arrear_deduct);

                                       if($fetchview->location_type == 'project'){
                                          $timestamp    = strtotime($currmont);
                                         $first_dt = date('Y-m-01', $timestamp);
                                         $last_dt  = date('Y-m-t', $timestamp);
                             
                              
                                      //Fetching fooding amount from fooding module.....
                                      $ftchfood = mysqli_query($con,"SELECT x.`id`, x.`current_rate` FROM `fin_food_expense_details_prev` x WHERE x.`emp_id`='$fetchview->emp_id' AND x.`status`='1' AND x.`applicable_date` < '$last_dt' ORDER BY x.`id` DESC LIMIT 0, 1");
                                      
                                      $ftchfoodrw = mysqli_num_rows($ftchfood);
                                      
                                         if($ftchfoodrw >0)
                                           { 
                                            $ftchfoodrs = mysqli_fetch_object($ftchfood);
                                            $foodc = $ftchfoodrs->current_rate;   }
                                         else{
                                              $foodc = 0.00;
                                            }

                                            $food = $d * $foodc;
                                      }
                                      

                                       ?>
                             </tbody>
                           
                        </table>
                     </td>
                  </tr>
                  <tr>
                     <td colspan="2" class="p-0">
                        <table class="border-0 table m-0">
                           <tr class="bg-dark">
                                 <td class="fs-5 fw-bolder border-solidb bg-dark">Total Earnings</td>
                                 <td class="fs-5 fw-bolder border-solidb bg-dark" align="right">&#x20B9; <?php echo number_format($tot_gross_earn, 2);?></td>
                                 <td class="fs-5 fw-bolder border-solidb bg-dark" align="right">&#x20B9; <?php echo number_format($tot_net_earn, 2);?></td>
                                 <td class="fs-5 fw-bolder border-solidb bg-dark" align="right">&#x20B9; <?php echo number_format($tot_arrear_earn, 2);?></td>
                                 <td class="fs-5 fw-bolder border-solidb bg-dark">Total Deductions</td>
                                 <td class="fs-5 fw-bolder border-solidb bg-dark" align="right">&#x20B9; <?php echo number_format($tot_gross_deduct, 2);?></td>
                                 <td class="fs-5 fw-bolder border-solidb bg-dark" align="right">&#x20B9; <?php echo number_format($tot_net_deduct, 2);?></td>
                                 <td class="fs-5 fw-bolder border-solidb bg-dark" align="right">&#x20B9; <?php echo number_format($tot_arrear_deduct, 2);?></td>
                               </tr>
                              <tr>
                                 <td class="fs-5 border-0 border-dashedrs">Food Allowance</td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($food, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->fooding, 2);?></td>
                                 <td class="fs-5 border-0 border-dashedrs" align="right">&#x20B9; <?php echo number_format($fetchview->fooding_arrear, 2);?></td>
                                 <td></td>
                                 <td class="fs-5 fw-bolder bg-dark" height="10">Net Payable</td>
                                 <td class="fs-5 fw-bolder bg-dark" align="right"> <?php //echo number_format($totl_gross, 2);?></td>
                                 <td class="fs-5 fw-bolder bg-dark" align="right">&#x20B9; <?php echo number_format($totl_net, 2);?></td>
                               </tr>
                        </table>
                        
                     </td>
                  </tr>
                       
                  </table>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 p-0" style="border-top:1px solid #747474 !important;">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 p-0">
                     <h5 class="fs-5">Amount (in Words):</h5>
                     <h5 class="fw-bolder">INR <?php echo AmountInWords(round($totl_net)); ?> Only</h5>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 p-0">
                     <h5 class="float-right fw-bolder">for <?php echo strtoupper($og_nm);?> - (<?php  echo $gt_year.'-'.$newyr; ?>)</h5>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h5 class="float-right fw-bolder fs-5">Authorised Signatory</h5>
                  </div>
               </div>
            </div>
            <div class="row noprint">
               <div class="col-lg-12 col-md-12 col-sm-12 mt-3">
                  <div class="col-lg-6 col-md-6 col-sm-6">
                     <div class="dataTables_length">
                        <h5 class="fw-bolder fs-5 pull-left">Attendance Details</h5>
                     </div>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-6 text-right">
                    <p><span class="bg-success p-1">FL:-</span>&nbsp;<b><span>Full Day Absent</span></b>&nbsp;&nbsp;
                        <span class="bg-danger p-1">HD:-</span>&nbsp;<b><span>Half Day Absent</span></b>&nbsp;&nbsp;
                     </p>
                  </div>
               </div>
               <div class="clearfix"></div>
               <?php 
               $query7 = mysqli_query($con,"SELECT `ap`, `ab`, `la`, `ao` FROM `hr_attendance_monthly_details` WHERE `pyear` = '$time[0]' AND `pmonth` = '$time[1]' AND `mstr_id` = '$fetchview->emp_id'");
               $exp7 = mysqli_fetch_object($query7);  

               $ftch_qry1 = mysqli_query($con,"SELECT `monthly_cb`,`monthly_ob` FROM `hr_add_monthly_leave` WHERE `emp_id`='$ftpdept->empID'  AND month(per_month_1st_date)='$time[1]' AND year(per_month_1st_date)='$time[0]'");//match with id $empid

               $ftch_lv_blnc1 = mysqli_fetch_object($ftch_qry1); //if previous data exists get the closing balance of current i.e ob+1.5-(leave taken in that month).

                                    
                        
               ?>
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <div class="table-responsive">
                      <table class="table">
                        <thead>
                          <tr>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                           <?php 

                           $ftch=mysqli_query($con,"SELECT * FROM `hr_attendance_mstr` WHERE `mstr_emp_id`='$fetchview->emp_id' AND month(`pdate`)='$time[1]' AND year(`pdate`)='$time[0]' AND status='1'");
                           $egdcnt = 0;
                           $lcdcnt = 0;
                              while($row=mysqli_fetch_array($ftch))// Here this loop is used to iterate All dates in a month.
                                 {
                                   $loc_type = $row['loc_type'];

                                   $loc_id = $row['loc_id'];

                                   $newDate = $row['pdate'];

                                    $emp_id = $fetchview->emp_id;

                                  $array = attStatus($con, $newDate, $time[0], $loc_id, $loc_type, $emp_id, $lcdcnt, $egdcnt);
                                  $lcdcnt=$array['ltcnt'];
                                 $egdcnt=$array['egocnt']; 
                                 $tdatacnt= count($array['status']);

                                 
                                  
                              if(in_array('A', $array['status']) || in_array('FL', $array['status'])){

                 
            echo '<td class="border-dashedr bg-success" style="border-right:1px dashed #747474">'.date('d', strtotime($newDate)).'</td>';            
        } else if (in_array('FHD', $array['status']) || in_array('SHD', $array['status']) || in_array('FHL', $array['status']) || in_array('SHL', $array['status']) || in_array('HD', $array['status'])){
            echo '<td class="border-dashedr bg-danger" style="border-right:1px dashed #747474">'.date('d', strtotime($newDate)).'</td>';
        } else {
        echo '<td class="border-dashedr" style="border-right:1px dashed #747474">'.date('d', strtotime($newDate)).'</td>';
        } 
        }    


                          ?>
                          </tr>
                          <tr class="border-bottom">
                            <td colspan="13" class="fs-5 fw-bolder">Total Days : <?php echo $d;?></td>
                            <td colspan="13" class="fs-5 fw-bolder">Present Days : <?php echo $exp7->ap;?></td>
                            <td colspan="5" class="fs-5 fw-bolder">Absent Days : <?php echo $exp7->ab;?></td>
                          </tr>
                          <tr class="border-bottom">
                            <td colspan="13" class="fs-5 fw-bolder">Leave Available : <?php echo $ftch_lv_blnc1->monthly_ob + $exp7->ao;?></td>
                            <td colspan="13" class="fs-5 fw-bolder">Leave Adjust : <?php echo $exp7->la;?></td>
                            <td colspan="5" class="fs-5 fw-bolder">Leave Balance : <?php echo $ftch_lv_blnc1->monthly_cb;?></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
               </div>
            </div>
         </section>
         
