<?php

require_once('../config.php');

include_once('mpdf/mpdf/mpdf.php');



$mpdf = new mPDF('c',    // mode - default ''

 'A4-L',    // format - A4, for example, default ''

 11,     // font size - default 0

 'Calibri',    // default font family

 10,    // margin_left

 10,    // margin right

 10,    // margin top

 10,    // margin bottom

 5,     // margin header

 5,     // margin footer

 'L');  // L - landscape, P - portrait



ob_start();

$id= $_GET['id'];

$viewquery = mysqli_query($con, "SELECT x.*, y.`month` FROM `hr_employee_salary_report` x, `hr_employee_salary_processing` y WHERE x.`unique_id` = y.`id` AND x.`id` = '$id'");

$fetchview =mysqli_fetch_object($viewquery);

$time = explode('-', $fetchview->month);

$d=cal_days_in_month(CAL_GREGORIAN,$time[1],$time[0]);

$last_date = $fetchview->month.'-'.$d.' 00:00:00';
$currmont = $time[0].'-'.$time[1];
$typ = $fetchview->location_id;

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



            <div style="display:flex;flex-wrap:wrap;">

               <div style="flex:0 0 auto;width:16%; float:left;">&nbsp;</div>

               <div class="text-center" style="flex:1 0 auto;width:66%; float:left;">

                  <?php

                                    $orgp= mysqli_query($con, "SELECT `organisation`, `cin_no` FROM `prj_organisation` WHERE `id`='$fetchview->org_nm'");

                                       $ftporg= mysqli_fetch_object($orgp);

                                       $og_nm = $ftporg->organisation;

                                     ?>

                  <h5><?php echo $ftporg->organisation;?> - (<?php  echo $gt_year.'-'.$newyr; ?>)</h5>

                  <?php if($fetchview->org_nm=='2'){?>

                  <p>2ND LANE, GANDHI NAGAR, NEAR KALKI TEMPLE, BERHAMPUR, ODISHA 760001</p>

               <?php } else {?>

                  <p>A/24, BDA HIG DUPLEX ANANT VIHAR PHASE 2, POKHARIPUT, BHUBANESWAR, ODISHA 751020</p>

               <?php }?>

                  <p>CIN NO. <?php echo strtoupper($ftporg->cin_no); ?></p>

               </div>

               <div style="flex:0 0 auto;width:16%; float:left;">

                  <img src="images/logo.png" alt="logo" class="img-responsive float-right" width="80">

               </div>

            </div>    



            <div style="display:flex;flex-wrap:wrap;">

               <div  style="border-right:1px solid #747474; border-left:1px solid #747474; border-top: 1px dashed #747474;">

                  <h4 class="text-center" style="border-bottom:1px dashed #747474; font-weight: bold;">Pay Slip For <?php echo date('F - Y',strtotime($fetchview->month.'-01'));?></h4>

               </div>

               

                  <table class="table m-0" style="border-right:1px solid #747474; border-left:1px solid #747474;" cellpadding="5">

                    <tbody>

                     <tr>

                        <td class="border-0" style="font-weight: bold;" width="12%">Employee Code</td>

                        <?php 

                        $empcode= mysqli_query($con, "SELECT z.`employee_id` as emplID FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = '$fetchview->emp_id' UNION ALL SELECT  z.`employee_id` as emplID FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` AND k.`id` = '$fetchview->emp_id'");

                                       $ftempcode= mysqli_fetch_object($empcode);?>

                        <td class="border-0" width="15%"> : <?php echo $ftempcode->emplID;?></td>                        

                        <td class="border-0" style="font-weight: bold;" width="12%">Name</td>

                        <?php                        

                        $ftchqry = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetchview->emp_id'");

                        $ftchres = mysqli_fetch_object($ftchqry);                                        

                      ?>

                        <td class="border-0" width="25%"> : <?php echo $ftchres->fullname;?></td>

                         <td class="border-0" style="font-weight: bold;" width="18%">Tax Regime</td>

                        <td class="border-0" width="15%"> : Regular Tax Regime</td>

                     </tr>

                     <tr>

                        <td class="border-0" style="font-weight: bold;">Department</td>

                        <?php                        

                                    $deptp= mysqli_query($con, "SELECT k.`dept_name`, a.*, l.`lname` FROM  `hr_department` k, `hr_location` l, (SELECT z.`department_id`, z.`position`, z.`location_id`, z.`statutory_pan_no`, z.`statutory_uan_no`, z.`statutory_pf_no`, z.`statutory_esi_no`, z.`bank_name`, z.`date_of_joining`, z.`basic`, z.`hra`, z.`ca`, z.`ma`, z.`appointed_for` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = '$fetchview->emp_id' UNION ALL SELECT z.`department_id`, z.`position`, z.`location_id`, z.`statutory_pan_no`, z.`statutory_uan_no`, z.`statutory_pf_no`, z.`statutory_esi_no`, z.`bank_name`, z.`date_of_joining`, z.`basic`, z.`hra`, z.`ca`, z.`ma`, z.`appointed_for` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` AND k.`id` = '$fetchview->emp_id') AS a WHERE a.`department_id` = k.`id` AND a.`location_id`=l.`id`");

                                       $ftpdept= mysqli_fetch_object($deptp);

                                       //$query9 = mysqli_query($con, "SELECT k.`dept_name`, a.*, l.`lname` FROM  `hr_department` k, `hr_location` l, (SELECT z.`department`, z.`designation` AS position, z.`location`, w.`statutory_pan_no`, w.`statutory_uan_no`, w.`statutory_pf_no`, w.`statutory_esi_no`, w.`bank_name`, w.`date_of_joining`, z.`basic`, z.`hra`, z.`ca`, z.`ma`, w.`id` as empID, w.`appointed_for` FROM `hr_employee_service_register` w, `mstr_emp` k, `hr_assignment_promotion_archive` z WHERE w.`ref_id` = 0 AND w.`emp_name` = '$fetchview->emp_id' UNION ALL SELECT z.`department`, z.`designation` AS position, z.`location`, w.`statutory_pan_no`, w.`statutory_uan_no`, w.`statutory_pf_no`, w.`statutory_esi_no`, w.`bank_name`, w.`date_of_joining`, z.`basic`, z.`hra`, z.`ca`, z.`ma`, w.`id` as empID, w.`appointed_for` FROM `hr_employee_service_register` z, `mstr_emp` k, `hr_assignment_promotion_archive` z WHERE w.`ref_id` <> 0 AND k.`mstr_ref_id` = w.`ref_id` AND k.`id` = '$fetchview->emp_id' AND z.`id` IN (SELECT MAX(`id`) FROM `hr_assignment_promotion_archive` GROUP BY `lst_applied_month`)) AS a WHERE a.`department` = k.`id` AND a.`location`=l.`id` AND a.`lst_applied_month` > '$currmont' ORDER BY a.`id` ASC LIMIT 0, 1");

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

                                         $gross2 = $fetchview->ctc - $epf;                        

                                         $gross =  ($fetchview->ctc - $epf) * 100 / (100 + $esi_rate);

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

                        <td class="border-0" style="font-weight: bold;">Designation</td>

                        <td class="border-0"> : <?php echo $ftpdept->position;?></td>

                         <td class="border-0" style="font-weight: bold;">Income Tax No. (PAN)</td>

                        <td class="border-0"> : <?php echo $ftpdept->statutory_pan_no;?></td>

                     </tr>

                     <tr>

                        <td class="border-0" style="font-weight: bold;">Location</td>

                        <td class="border-0"> : <?php echo $ftpdept->lname;?></td>

                        <td class="border-0" style="font-weight: bold;">PF Account No.</td>

                         <td class="border-0"> : <?php echo $ftpdept->statutory_pf_no;?></td>

                        <td class="border-0" style="font-weight: bold;">Universal Account No. (UAN)</td>

                        <td class="border-0"> : <?php echo $ftpdept->statutory_uan_no;?></td>

                     </tr>

                     <tr>

                        <td class="border-0" style="font-weight: bold;">Bank Details</td>

                        <td class="border-0"> : <?php //echo $ftpdept->bank_name;?></td>

                        <td class="border-0" style="font-weight: bold;">ESI Number</td>

                         <td class="border-0"> : <?php echo $ftpdept->statutory_esi_no;?></td>

                        <td class="border-0" style="font-weight: bold;">PR Account No. (PRAN)</td>

                        <td class="border-0"> : </td>

                        

                      </tr>

                     <tr>

                        <td class="border-0" style="font-weight: bold;">Date of Joining</td>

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

                        <td class="border-0" style="font-weight: bold;">Arrear Days</td>

                        <td class="border-0"> : <?php echo $fetchview->arrear_day;?></td>

                      </tr>
                   <?php }?>
                    </tbody>

                  </table>

               </div>

               <div style="border-top: 1px solid #747474; border-bottom: 1px solid #747474;">

                  <table class="table m-0" style="border-right:1px solid #747474; border-left:1px solid #747474;">

                     <tr>

                        <td class="p-0" width="50%">

                           <table class="table border-0 p-0 m-0" cellpadding="5">

                              <thead>

                                  <tr>

                                    <th class="bg-dark" width="24%">Earnings</th>

                                    <th class="bg-dark" width="13%" style="text-align:right;">Gross Salary</th>

                                    <th class="bg-dark" width="13%" style="text-align:right;">Net Salary</th>

                                    <th class="bg-dark" width="13%" style="text-align:right;">Arrear Salary</th>                                     

                                  </tr>

                                </thead>

                                <tbody>

                                  <tr>

                                    <td class="border-0">Basic pay</td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($basic, 2);?></td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->basic, 2);?></td>
                                    <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->basic_arrear, 2);?></td>                                    

                                  </tr>

                                  <tr>

                                    <td class="border-0">HRA</td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($hra, 2);?></td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->hra, 2);?></td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->hra_arrear, 2);?></td>                                    

                                  </tr>

                                  <tr>

                                    <td class="border-0">Conveyance Allowance</td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($ca, 2);?></td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->ca, 2);?></td>

                                    <td  class="border-0" align="right">Rs. <?php echo number_format($fetchview->ca_arrear, 2);?></td>                                    

                                  </tr>

                                  <tr>

                                    <td class="border-0">Medical Allowance</td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($ma, 2);?></td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->ma, 2);?></td>

                                    <td  class="border-0" align="right">Rs. <?php echo number_format($fetchview->ma_arrear, 2);?></td>                                    

                                  </tr>

                                   <?php if($fetchview->location_type=="Site"){?>

                                  <tr>

                                    <td class="border-0">Incentive</td>


                                    <td class="border-0" align="right">Rs. <?php echo number_format($inc, 2);?></td>


                                    <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->inc, 2);?></td>


                                    <td  class="border-0" align="right">Rs. <?php echo number_format($fetchview->inc_arrear, 2);?></td>
                                    
                               </tr>
                               <?php }?>
                                  <tr>

                                    <td class="border-0">Special Allowance</td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($sp, 2);?></td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($sp1, 2);?></td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($sp2, 2);?></td>                                    

                                  </tr>                                 

                                </tbody>                              

                           </table>

                        </td>

                        <td  class="p-0" width="50%">

                           <table class="table border-0 p-0 m-0" cellpadding="5">

                              <thead>

                                  <tr>                                    

                                     <th class="bg-dark" width="24%">Deductions</th>

                                    <th class="bg-dark" width="13%" style="text-align:right;">Gross Salary </th>

                                    <th class="bg-dark" width="13%" style="text-align:right;">Net Salary</th>

                                     <th class="bg-dark" width="13%" style="text-align:right;">Arrear Salary</th>

                                  </tr>

                                </thead>

                                <tbody>                                                                      

                                    <?php if($epf==0 && $fetchview->epf_arrear==0){?>                                    

                                 <?php }else{?>

                                    <tr>

                                    <td class="border-0"><span style="font-size:12px;">Employee Deduction EPR @ <?php echo $epf_rate;?>%</span></td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->epf_empr, 2);?></td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->epf_empr_pay+$fetchview->epf_empe_pay, 2);?></td>

                                    <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->epf_empr_arr+$fetchview->epf_empe_arr, 2);?></td>

                                     </tr>

                                    <?php

                                    }

                                    ?>

                                 

                                  <?php if($esi_emye==0 && $fetchview->esi_emye_arrear==0){?>                                    

                                 <?php }else{?>

                                    <tr>

                                    <td class="border-0"><span style="font-size:12px;">Employee Deduction ESI @ <?php echo $exp4->value;?>%</span></td>

                                 <td class="border-0" align="right">Rs. <?php echo number_format($esi_emye, 2);?></td>

                                 <td class="border-0" align="right">Rs. <?php echo number_format($esi_emye1, 2);?></td>

                                 <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->esi_emye_arrear, 2);?></td>

                              </tr>

                                 <?php }?>



                                 <?php if($fetchview->s_adv=='0.00'){?>                                    

                                 <?php }else{?>

                                    <tr>

                                    <td class="border-0">Advance Salary</td>

                                 <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->s_adv, 2);?></td>

                                 <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->s_adv, 2);?></td>

                                 <td class="border-0" align="right">Rs. 0.00</td>

                              </tr>

                                 <?php }?>



                                 <?php if($fetchview->l_adv=='0.00'){?>                                    

                                 <?php }else{?>

                                    <tr>

                                    <td class="border-0">Loan Advance EMI</td>

                                 <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->l_adv, 2);?></td>

                                 <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->l_adv, 2);?></td>

                                 <td class="border-0" align="right">Rs. 0.00</td>

                              </tr>

                                 <?php }?>



                                 <?php if($fetchview->ast_fin=='0.00'){?>                                    

                                 <?php }else{?>

                                    <tr>

                                    <td class="border-0">Asset Finance EMI</td>

                                <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->ast_fin, 2);?></td>

                                 <td class="border-0" align="right">Rs. <?php echo number_format($fetchview->ast_fin, 2);?></td>

                                 <td class="border-0" align="right">Rs. 0.00</td>

                              </tr>

                                 <?php }?>

                              

                                                                

                                 <?php                            

                                 $result1 = mysqli_query($con,"SELECT y.`deduction_type`, x.`meta_value` FROM `hr_employee_salary_deduction` x, `hr_mstr_deductions` y WHERE x.`req_id` = '$fetchview->unique_id' AND `emp_id` = '$fetchview->emp_id' AND x.`meta_key` = y.`id` ");

                                 $total_amount = 0;

                                        while($fetch1=mysqli_fetch_object($result1))

            { 

                        $total_amount = $total_amount + (float)$fetch1->meta_value;

                                             ?>

                                             <tr>

                                 <td class="border-0"><?php echo $fetch1->deduction_type;?></td>

                                 <td class="border-0" align="right">Rs. <?php echo number_format($fetch1->meta_value, 2);?></td>

                                 <td class="border-0" align="right">Rs. <?php echo number_format($fetch1->meta_value, 2);?></td>

                                 <td class="border-0" align="right">Rs. 0.00</td>

                                 </tr>

                            <?php }  

                            $tot_gross_deduct = (float)$epf + (float)$esi_emye + (float)$fetchview->s_adv + (float)$fetchview->l_adv + (float)$fetchview->ast_fin + $total_amount;



                                       $tot_net_deduct = (float)$fetchview->epf + (float)$esi_emye1 + (float)$fetchview->s_adv + (float)$fetchview->l_adv + (float)$fetchview->ast_fin + $total_amount;

                                       $tot_arrear_deduct = (float)$fetchview->epf_arrear + (float)$fetchview->esi_emye_arrear;

                                       $totl_gross = $tot_gross_earn - $tot_gross_deduct;

                                       //$totl_net = $tot_net_earn - $tot_net_deduct;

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

                  </table>                  

                           <table class="border-0 p-0 m-0 table" style="border-right:1px solid #747474; border-left:1px solid #747474;" cellpadding="5">

                              <tr>

                                    <td class="bg-dark" style="font-weight: bold;" width="24%">Total Earnings</td>

                                    <td class="bg-dark" style="font-weight: bold;" width="13%" align="right">Rs. <?php echo number_format($tot_gross_earn, 2);?></td>

                                    <td class="bg-dark" style="font-weight: bold;" width="13%" align="right">Rs. <?php echo number_format($tot_net_earn, 2);?></td>

                                    <td class="bg-dark" style="font-weight: bold;" width="13%" align="right">Rs. <?php echo number_format($tot_arrear_earn, 2);?></td>

                                    <td class="bg-dark" style="font-weight: bold;" width="24%">Total Deductions</td>

                                    <td class="bg-dark" style="font-weight: bold;" width="13%" align="right">Rs. <?php echo number_format($tot_gross_deduct, 2);?></td>

                                    <td class="bg-dark" style="font-weight: bold;" width="13%" align="right">Rs. <?php echo number_format($tot_net_deduct, 2);?></td>

                                    <td class="bg-dark" style="font-weight: bold;" width="13%" align="right">Rs. <?php echo number_format($tot_arrear_deduct, 2);?></td>

                                  </tr>

                                 <tr>

                                 <td style="font-weight: bold;" width="24%">Food Allowance</td>
                                 <td style="font-weight: bold;" width="13%" align="right">Rs. <?php echo number_format($food, 2);?></td>
                                 <td style="font-weight: bold;" width="13%" align="right">Rs. <?php echo number_format($fetchview->fooding, 2);?></td>
                                 <td style="font-weight: bold;" width="13%" align="right">Rs. <?php echo number_format($fetchview->fooding_arrear, 2);?></td>
                                 <td width="13%"></td>
                                    <td class="bg-dark" style="font-weight: bold;" width="24%">Net Payable</td>

                                    <td class="bg-dark" style="font-weight: bold;" width="13%" align="right"> <?php //echo number_format($totl_gross, 2);?></td>

                                    <td class="bg-dark" style="font-weight: bold;" width="13%" align="right">Rs. <?php echo number_format($totl_net, 2);?></td>

                                  </tr>                              

                           </table>

                        

               </div>

            </div>

            

               <div style="border-top:1px solid #747474;" style="display:flex;flex-wrap:wrap;">

                  <div style="flex:0 0 auto;width:50%; float:left;">

                     <h4>Amount (in Words):</h4>

                     <h4 style="font-weight: bold;">INR <?php echo AmountInWords(round($totl_net)); ?> Only</h4>

                  </div>

                  <div style="flex:0 0 auto;width:50%; text-align: right;">

                     <h4 style="font-weight: bold;">for <?php echo strtoupper($og_nm);?> - (<?php  echo $gt_year.'-'.$newyr; ?>)</h4>

                     <p>&nbsp;<br /></p>

                     <h4 style="font-weight: bold;">Authorised Signatory</h4>

                  </div>                  

               </div>

               <div style="position: absolute; top:0;">               

               <?php echo date('Y/m/d h:i A');?>               

            </div>

               <div style="position: absolute; bottom:0;">

               <p>This is a Computer Generated Pay Slip. No Signature Required.</p>

               <?php echo isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://';

               echo $_SERVER['HTTP_HOST'].''.$_SERVER['REQUEST_URI'];?>

               <p>&nbsp;</p>

            </div>

                       

<?php



$html = ob_get_contents();

ob_end_clean();

$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra

$stylesheet = '<style>'.file_get_contents('https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css').'</style>';



$stylesheet .= '<style>'.file_get_contents(SITE_URL.'/basic/css/custom-menu.css').'</style>';



//$stylesheet .= '<style type="text/css" >.fw-bolder{font-weight:bolder !important}.noprint{visibility:hidden}.fs-5{font-size:1.50rem !important}.fs-4{font-size:1.5rem !important}.p-0{padding:0 !important}.mt-1{margin-top:4px !important}.mt-2{margin-top:18px !important}.pt-1{padding-top:4px !important}.pt-2{padding-top:24px !important}.py-1{padding-top:2px !important;padding-bottom:2px !important}.border-0{border:0 !important}.border-bottom-0{border-bottom:0 !important}.border-solidb{border-bottom:1px solid #a3a3a3 !important}.border-dashedb{border-bottom:1px dashed #747474 !important}.border-dashedt{border-top:1px dashed #747474 !important}.border-solidl{border-left:1px solid #747474 !important}.border-dashedr{border-right:1px dashed #747474 !important}.mt-3{margin-top:22px !important}</style>';



$mpdf->WriteHTML($stylesheet,1);

// send the captured HTML from the output buffer to the mPDF class for processing.

$mpdf->WriteHTML($html, 2);

// D is for download, I is for browser output, F is for local save, S is to return as string.

$mpdf->Output('Salaryslip-'.$fetchview->req_id.'.pdf', 'I'); 

exit;

?>