<?php
//error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['loc'])){ $location_id = $_POST['loc']; }
else{ $location_id = 0;}

$org_nm = $_POST['org'];
$currmont = $_POST['year'].'-'.$_POST['month']; 
$today = date('Y-m-d');
$total_ctc = $_POST['total_ctc'];
$total_ctc_pay = $_POST['total_ctc_pay'];
$total_basic = $_POST['total_basic'];
$total_hra = $_POST['total_hra'];
$total_ca = $_POST['total_ca'];
$total_ma = $_POST['total_ma'];
$total_sp = $_POST['total_sp'];
$total_food = $_POST['total_food_deduction'];
$total_gross = $_POST['total_gross'];
$total_esi_emye = $_POST['total_esi_emye'];
$total_epf = $_POST['total_epf'];
$total_esi_empr = $_POST['total_esi_empr'];
$total_s_adv = $_POST['total_s_adv'];$total_esi_emye = $_POST['total_esi_emye'];
$total_epf = $_POST['total_epf'];
$total_esi_empr = $_POST['total_esi_empr'];
$total_s_adv = $_POST['total_s_adv'];
$total_l_adv = $_POST['total_l_adv'];
$total_ast_fin = $_POST['total_ast_fin'];
$total_net_amount = $_POST['total_net_amount'];
$total_netwfood = $_POST['total_netwfood_amount'];

$query1 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYER EPF' AND `created_on` < '$last_date' ORDER BY `id` DESC");
$exp1 = mysqli_fetch_object($query1);
$employer_epf = $exp1->subtype;                           
$query2 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYER EPS' AND `created_on` < '$last_date' ORDER BY `id` DESC");
$exp2 = mysqli_fetch_object($query2);
$employer_eps = $exp2->subtype;
$query3 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
$exp3 = mysqli_fetch_object($query3);
$epf_employee = $exp3->subtype;
$query4 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
$exp4 = mysqli_fetch_object($query4);
$esi_employee = $exp4->subtype;
$query5 = mysqli_query($con,"SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
$exp5 = mysqli_fetch_object($query5);
$esi_employer = $exp5->subtype;

$insqry= mysqli_query($con, "INSERT INTO `hr_employee_salary_processing`(`month`,`org_nm`,`loc_id`, `total_ctc`, `total_ctc_pay`, `total_basic`, `total_hra`, `total_ca`, `total_ma`, `total_sp`, `total_food`,`total_gross`, `total_esi_emye`, `total_epf`, `total_esi_empr`, `total_s_adv`, `total_l_adv`,`total_ast_fin`, `total_net`,`total_netwfood`,  `status`, `employer_epf`,`employer_eps`,`epf_employee`,`esi_employee`,`esi_employer`,`created_on`) 
                                                                VALUES ('$currmont','$org_nm','$location_id', '$total_ctc', '$total_ctc_pay', '$total_basic', '$total_hra', '$total_ca','$total_ma','$total_sp','$total_food','$total_gross','$total_esi_emye','$total_epf','$total_esi_empr','$total_s_adv','$total_l_adv','$total_ast_fin','$total_net_amount','$total_netwfood', '1', '$employer_epf','$employer_eps','$epf_employee','$esi_employee','$esi_employer', '$today')");
//echo mysqli_error($con);
$last_id = mysqli_insert_id($con);

$chk1 = count($_POST['deductions']);
for($k=0; $k<$chk1; $k++){
$appr_nm = $_POST['deductions'][$k];
$appr_amount1 = $_POST['total_deductions'][$k];

   $insqry3= mysqli_query($con, "INSERT INTO `hr_employee_total_deduction`(`req_id`,  `meta_key`, `meta_value`) VALUES ('$last_id', '$appr_nm', '$appr_amount1')");
 //echo mysqli_error($con);
}

$chk = count($_POST['choose_emp']);
for($i=0; $i<$chk; $i++){
    $id = $_POST['choose_emp'][$i];
    $id = $id - 1;
$emp_id = $_POST['emp_id'][$id];
$employ_id = $_POST['employ_id'][$id];
$grade = $_POST['grade'][$id];

$ctc = $_POST['ctc'][$id];
$pay_day = $_POST['pay_day'][$id];
$ctc_pay = $_POST['ctc_pay'][$id];
$basic = $_POST['basic'][$id];
$hra = $_POST['hra'][$id];
$ca = $_POST['ca'][$id];
$ma = $_POST['ma'][$id];
$epf = $_POST['epf'][$id];
$esi_emye = $_POST['esi_emye'][$id];
$gross = $_POST['gross'][$id];
$sp = $_POST['sp'][$id];
$food = $_POST['food'][$id];
$esi_empr = $_POST['esi_empr'][$id];
$net = $_POST['total_net'][$id];

$consol = $_POST['consol'][$id];
$esi = $_POST['esi'][$id];
$epfappli = $_POST['epfappli'][$id];

$s_adv = $_POST['sadv'][$id];
$l_adv = $_POST['ladv'][$id];
$ast_fin = $_POST['astfin'][$id];
$netwfood = $_POST['total_netwfooding'][$id];

$ftchreq_id = mysqli_query($con,"SELECT `id` FROM `hr_employee_salary_report` order by `id` DESC limit 1;");
$count = mysqli_num_rows($ftchreq_id);
if($count >= 1) {
$get_lastreq_id = mysqli_fetch_object($ftchreq_id);
$astc = $get_lastreq_id->id+1;
$af_req_id = 'SASHP/'.$astc;
} else {
$af_req_id = 'SASHP/1';
}

$insqry1= mysqli_query($con, "INSERT INTO `hr_employee_salary_report`(`req_id`, `unique_id`, `emp_id`, `employ_id`, `org_nm`, `location_id`,  `grade`, `console`, `epfappli`, `esi`, `ctc`, `pay_days`, `ctc_pay`, `basic`, `hra`, `ca`, `ma`, `sp`, `foodinga`,`gross`, `esi_emye`, `epf`, `esi_empr`,`s_adv`,`l_adv`,`ast_fin`, `net`,`netwfood`) VALUES ('$af_req_id','$last_id', '$emp_id', '$employ_id', '$org_nm', '$location_id', '$grade', '$consol', '$epfappli', '$esi', '$ctc', '$pay_day', '$ctc_pay', '$basic', '$hra', '$ca', '$ma', '$sp', '$food','$gross', '$esi_emye', '$epf', '$esi_empr','$s_adv','$l_adv','$ast_fin', '$net','$netwfood')");
//echo mysqli_error($con);
$id = $id+1;
for($j=0; $j<$chk1; $j++){
$appr = $_POST['deductions'][$j];
$l = $j+1;
$appr_amount = $_POST[$l.$id.'deduct_amount'];
if($appr_amount>0){
   $insqry2= mysqli_query($con, "INSERT INTO `hr_employee_salary_deduction`(`req_id`, `emp_id`, `meta_key`, `meta_value`) VALUES ('$last_id', '$emp_id', '$appr', '$appr_amount')");
   //echo mysqli_error($con);
}
 
}

}
//echo '<script>location.href="mngempsalaryreport.php?msg=1"</script>';
//header('Location: mngempsalaryreport.php?msg=1'); 
exit();
?>