<?php 

require_once('../config.php');

    $last_id = $_GET['id'];

$filename = "empsalarylist_report_sheet.csv";

$file = fopen($filename,"w");

$sql_fetchm1 = mysqli_query($con,"SELECT * FROM `hr_employee_salary_processing` WHERE `id` = '$last_id'");

$fetchm1 = mysqli_fetch_object($sql_fetchm1);

$month = $fetchm1->month;

$month = explode('-', $month);

$d=cal_days_in_month(CAL_GREGORIAN,$month[1],$month[0]); 

$lineData = array("Month: ", $fetchm1->month);

fputcsv($file,$lineData);

$lineData = array("Total Working Days: ", $d);

fputcsv($file,$lineData);

$lineData = array("Generated On: ", $fetchm1->created_on);

fputcsv($file,$lineData);

$deduct =array();



 

                                 

       $result1 = mysqli_query($con,"SELECT y.* FROM `hr_employee_total_deduction` x, `hr_mstr_deductions` y WHERE x.`req_id` = '$last_id' AND x.`meta_key` = y.`id` ");

                                  while($fetch1=mysqli_fetch_object($result1))

      { $deduct[] = $fetch1->deduction_type;   

   

      }                                

    

$lineData = array("EMPLOYEE NAME","EMP ID","ORGANISATION","LOCATION","DEPARTMENT","GRADE","CONSOL","PF","ESI","CTC","PAY DAYS","ARR. PAY DAYS","CTC PAY","ARR. CTC PAY","BASIC","HRA","CA","MA","SP","GROSS","ESI EMYE","EPF EMYE","ESI EMPR","EPF EMPR","S. ADV","L. ADV","AST FIN","NET SAL","FDA","NET PAY");

$deduct = array_merge($lineData,$deduct);

fputcsv($file,$deduct);



$sql_fetchm = mysqli_query($con,"SELECT * FROM `hr_employee_salary_report` WHERE `unique_id` = '$last_id'");

                         

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) {

                                                                           

                            $query5 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$fetchm->emp_id'");

                                        $exp5 = mysqli_fetch_object($query5);

                                        $full_nm = $exp5->fullname;                      

                          

                         $employ_id = $fetchm->employ_id;



                         $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetchm->org_nm'");

                                       $ftporg= mysqli_fetch_object($orgp);                                      

                                       $organisation = $ftporg->organisation; 

                                     $locp= mysqli_query($con, "SELECT `lname` FROM `hr_location` WHERE `id`='$fetchm->location_id'");

                                       $ftploc= mysqli_fetch_object($locp);                                      

                                       $lname = $ftploc->lname;

                                       $dept= mysqli_query($con, "SELECT `dept_name` FROM `hr_department` WHERE `id`='$fetchm->department_id'");
                                       $ftdept= mysqli_fetch_object($dept);                                      
                                       $deptname = $ftdept->dept_name;

                                       $grade = $fetchm->grade;

                                       $console = $fetchm->console;

                                       $esi  = $fetchm->esi;

                                       $epfappli  = $fetchm->epfappli;

                                       $pay_days = $fetchm->pay_days;

                                       $arrear_day = $fetchm->arrear_day;

                                       $ctc = $fetchm->ctc;

                                       $ctc_pay  = $fetchm->ctc_pay;

                                       $arrear_ctc_pay  = $fetchm->arrear_ctc_pay;

                                       $basic  = $fetchm->basic_pay;

                                       $hra = $fetchm->hra_pay;

                                       $ca = $fetchm->ca_pay;

                                       $ma  = $fetchm->ma_pay;

                                       $sp  = $fetchm->sp_pay;

                                       $gross  = $fetchm->gross_pay;

                                       $esi_emye = $fetchm->esi_emye_pay;

                                       $epf = $fetchm->epf_pay;

                                       $esi_empr  = $fetchm->esi_empr_pay;

                                       $s_adv  = $fetchm->s_adv;

                                       $l_adv  = $fetchm->l_adv;

                                       $ast_fin  = $fetchm->ast_fin;                                       

                                       $net  = $fetchm->net;
                                       $fooding  = $fetchm->fooding_pay;
                                       $net_pay  = $fetchm->net_pay;

$appr_amount = array();

                                



$result1 = mysqli_query($con,"SELECT x.* FROM `hr_employee_total_deduction` x, `hr_mstr_deductions` y WHERE y.`status` = '1' AND x.`req_id` = '$last_id' AND  x.`meta_key` = y.`id` ");

                                  while($fetch1=mysqli_fetch_object($result1))

      {

        $result2 = mysqli_query($con,"SELECT * FROM `hr_employee_salary_deduction` WHERE `req_id` = '$last_id' AND `emp_id` = '$fetchm->emp_id' AND `meta_key` = '$fetch1->meta_key' "); 

        $count1 = mysqli_num_rows($result2); 

        if($count1 > 0) {                                 

                                  $fetch2=mysqli_fetch_object($result2);

      

        

        

$appr_amount[] = $fetch2->meta_value;



      } else{ $appr_amount[] = '0.00';} }





$lineData = array($full_nm,$employ_id,$organisation,$lname,$deptname,$grade,$console,$epfappli,$esi,$ctc,$pay_days,$arrear_day,$ctc_pay,$arrear_ctc_pay,$basic,$hra,$ca,$ma,$sp,$gross,$esi_emye,$epf,$esi_empr,$epf,$s_adv,$l_adv,$ast_fin,$net,$fooding,$net_pay );

$appr_amount = array_merge($lineData,$appr_amount);

fputcsv($file,$appr_amount);    

}



$total_deduct =array();



 $result4 = mysqli_query($con,"SELECT * FROM `hr_employee_total_deduction` WHERE `req_id` = '$last_id' ");

                                  while($fetch4=mysqli_fetch_object($result4))

      {  $total_deduct[] = $fetch4->meta_value;    

      } 





 $result3 = mysqli_query($con,"SELECT * FROM `hr_employee_salary_processing` WHERE `id` = '$last_id' ");

                                  $fetch3=mysqli_fetch_object($result3);

        $total_ctc = $fetch3->total_ctc;

        $total_ctc_pay = $fetch3->total_ctc_pay; 

         $total_ctc_arrear_pay = $fetch3->total_ctc_arrear_pay; 

        $total_basic = $fetch3->total_basic; 

        $total_hra = $fetch3->total_hra; 

        $total_ca = $fetch3->total_ca; 

        $total_ma = $fetch3->total_ma; 

        $total_sp = $fetch3->total_sp; 

        $total_gross = $fetch3->total_gross; 

        $total_esi_emye = $fetch3->total_esi_emye; 

        $total_epf = $fetch3->total_epf; 

        $total_esi_empr = $fetch3->total_esi_empr;   

        $total_s_adv = $fetch3->total_s_adv; 

        $total_l_adv = $fetch3->total_l_adv; 

        $total_ast_fin = $fetch3->total_ast_fin;

        $total_net = $fetch3->total_net;
        $total_fooding = $fetch3->total_fooding;
        $total_net_pay = $fetch3->total_net_pay;

      $lineData = array("","","","","","","","","TOTAL",$total_ctc,"","",$total_ctc_pay,$total_ctc_arrear_pay,$total_basic,$total_hra,$total_ca,$total_ma,$total_sp,$total_gross,$total_esi_emye,$total_epf,$total_esi_empr,$total_epf,$total_s_adv,$total_l_adv,$total_ast_fin,$total_net,$total_fooding,$total_net_pay);

    $total_deduct = array_merge($lineData,$total_deduct);



fputcsv($file,$total_deduct);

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