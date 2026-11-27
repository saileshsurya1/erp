<?php
//error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
$location_type = $_POST['loc_type'];
$location_id = $_POST['loc'];
$department_id = $_POST['dept_id'];
$org_nm = $_POST['org'];
$currmont = $_POST['year'].'-'.$_POST['month']; 
$today = date('Y-m-d');
$total_ctc = $_POST['total_ctc'];
$total_ctc_pay = $_POST['total_ctc_pay'];
$total_ctc_arrear_pay = $_POST['total_ctc_arrear_pay'];
$total_basic = $_POST['total_basic'];
$total_hra = $_POST['total_hra'];
$total_ca = $_POST['total_ca'];
$total_ma = $_POST['total_ma'];
$total_sp = $_POST['total_sp'];
$total_gross = $_POST['total_gross'];
$total_esi_emye = $_POST['total_esi_emye'];
$total_epf = $_POST['total_epf'];
$total_esi_empr = $_POST['total_esi_empr'];
$total_s_adv = $_POST['total_s_adv'];
$total_esi_emye = $_POST['total_esi_emye'];
$total_epf1 = $_POST['total_epf1'];
$total_esi_empr = $_POST['total_esi_empr'];
$total_s_adv = $_POST['total_s_adv'];
$total_l_adv = $_POST['total_l_adv'];
$total_ast_fin = $_POST['total_ast_fin'];
$total_net_amount = $_POST['total_net_amount'];

$total_fooding = $_POST['total_fooding'];

$total_net_pay = $_POST['total_net_pay'];


$insqry= mysqli_query($con, "INSERT INTO `hr_employee_salary_processing`(`month`,`org_nm`,`loc_type`,`loc_id`,`dept_id`, `total_ctc`, `total_ctc_pay`,`total_ctc_arrear_pay`, `total_basic`, `total_hra`, `total_ca`, `total_ma`, `total_sp`, `total_gross`, `total_esi_emye`, `total_epf`, `total_esi_empr`, `total_s_adv`, `total_l_adv`,`total_ast_fin`, `total_net`,`total_fooding`,`total_net_pay`,  `status`, `created_on`) VALUES ('$currmont','$org_nm','$location_type','$location_id','$department_id', '$total_ctc', '$total_ctc_pay','$total_ctc_arrear_pay', '$total_basic', '$total_hra', '$total_ca','$total_ma','$total_sp','$total_gross','$total_esi_emye','$total_epf','$total_esi_empr','$total_s_adv','$total_l_adv','$total_ast_fin','$total_net_amount','$total_fooding','$total_net_pay', '1', '$today')");
$last_id = mysqli_insert_id($con);

$chk1 = count($_POST['deductions']);
for($k=0; $k<$chk1; $k++){
$appr_nm = $_POST['deductions'][$k];
$appr_amount1 = $_POST['total_deductions'][$k];

   $insqry3= mysqli_query($con, "INSERT INTO `hr_employee_total_deduction`(`req_id`,  `meta_key`, `meta_value`) VALUES ('$last_id', '$appr_nm', '$appr_amount1')");
 
}

$chk = count($_POST['choose_emp']);
for($i=0; $i<$chk; $i++){
    $id = $_POST['choose_emp'][$i];
    $id = $id - 1;
$emp_id = $_POST['emp_id'][$id];
$employ_id = $_POST['employ_id'][$id];
$grade = $_POST['grade'][$id];

$org_nm = $_POST['emp_org'][$id];

$ctc = $_POST['ctc'][$id];
$pay_day = $_POST['pay_day'][$id];
$arrear_day = $_POST['arrear_pay_day'][$id];
$ctc_pay = $_POST['ctc_pay'][$id];
$arrear_ctc_pay = $_POST['arrear_ctc_pay'][$id];
$basic_pay = $_POST['basic_pay'][$id];
$basic = $_POST['basic'][$id];
$basic_arrear = $_POST['basic_arrear'][$id];
$hra_pay = $_POST['hra_pay'][$id];
$hra = $_POST['hra'][$id];
$hra_arrear = $_POST['hra_arrear'][$id];
$ca_pay = $_POST['ca_pay'][$id];
$ca = $_POST['ca'][$id];
$ca_arrear = $_POST['ca_arrear'][$id];
$ma_pay = $_POST['ma_pay'][$id];
$ma = $_POST['ma'][$id];
$ma_arrear = $_POST['ma_arrear'][$id];
$epf_pay = $_POST['epf_pay'][$id];
$epf = $_POST['epf'][$id];
$epf_arrear = $_POST['epf_arrear'][$id];
$epf_empe_pay = $_POST['epf_empe_pay'][$id];
$epf_empr = $_POST['epf_empr'][$id];
$epf_empr_arrear = $_POST['epf_empr_arrear'][$id];
$epf_empe = $_POST['epf_empe'][$id];
$epf_empe_arrear = $_POST['epf_empe_arrear'][$id];
$esi_emye_pay = $_POST['esi_emye_pay'][$id];
$esi_emye = $_POST['esi_emye'][$id];
$esi_emye_arrear = $_POST['esi_emye_arrear'][$id];
$gross_pay = $_POST['gross_pay'][$id];
$gross = $_POST['gross'][$id];
$gross_arrear = $_POST['gross_arrear'][$id];
$sp_pay = $_POST['sp_pay'][$id];
$sp = $_POST['sp'][$id];
$sp_arrear = $_POST['sp_arrear'][$id];
$esi_empr_pay = $_POST['esi_empr_pay'][$id];
$esi_empr = $_POST['esi_empr'][$id];
$esi_empr_arrear = $_POST['esi_empr_arrear'][$id];
$net = $_POST['total_net'][$id];
$fooding = $_POST['fooding'][$id];
$fooding_pay = $_POST['fooding_pay'][$id];
$fooding_arrear = $_POST['fooding_arrear'][$id];
$net_pay = $_POST['net_pay'][$id];

$consol = $_POST['consol'][$id];
$esi = $_POST['esi'][$id];
$epfappli = $_POST['epfappli'][$id];

$s_adv = $_POST['sadv'][$id];
$l_adv = $_POST['ladv'][$id];
$ast_fin = $_POST['astfin'][$id];

$ftchreq_id = mysqli_query($con,"SELECT `id` FROM `hr_employee_salary_report` order by `id` DESC limit 1;");
$count = mysqli_num_rows($ftchreq_id);
if($count >= 1) {
$get_lastreq_id = mysqli_fetch_object($ftchreq_id);
$astc = $get_lastreq_id->id+1;
$af_req_id = 'SASHP/'.$astc;
} else {
$af_req_id = 'SASHP/1';
}
 
$insqry1= mysqli_query($con, "INSERT INTO `hr_employee_salary_report`(`req_id`, `unique_id`, `emp_id`, `employ_id`, `org_nm`,`location_type`, `location_id`,`department_id`,  `grade`, `console`, `epfappli`, `esi`, `ctc`, `pay_days`,`arrear_day`, `ctc_pay`,`arrear_ctc_pay`, `basic_pay`,`basic`,`basic_arrear`,`hra_pay`, `hra`,`hra_arrear`, `ca_pay`,`ca`,`ca_arrear`, `ma_pay`,`ma`,`ma_arrear`, `sp_pay`, `sp`, `sp_arrear`, `gross_pay`,`gross`,`gross_arrear`, `esi_emye_pay`,`esi_emye`,`esi_emye_arrear`, `epf_pay`,`epf`,`epf_arrear`, `epf_empr_arr`, `epf_empe_pay`, `epf_empe_arr`, `epf_empr`,  `epf_empr_pay`, `esi_empr_pay`,`esi_empr`,`esi_empr_arrear`, `s_adv`,`l_adv`,`ast_fin`, `net`,`net_pay`,`fooding`,`fooding_pay`,`fooding_arrear`) VALUES ('$af_req_id','$last_id', '$emp_id', '$employ_id', '$org_nm','$location_type', '$location_id','$department_id', '$grade', '$consol', '$epfappli', '$esi', '$ctc', '$pay_day','$arrear_day', '$ctc_pay','$arrear_ctc_pay', '$basic_pay','$basic','$basic_arrear', '$hra_pay','$hra','$hra_arrear', '$ca_pay','$ca','$ca_arrear', '$ma_pay','$ma','$ma_arrear', '$sp_pay','$sp','$sp_arrear', '$gross_pay','$gross','$gross_arrear', '$esi_emye_pay','$esi_emye','$esi_emye_arrear', '$epf_pay','$epf','$epf_arrear',  '$epf_empr_arrear', '$epf_empe', '$epf_empe_arrear', '$epf_empe_pay', '$epf_empr', '$esi_empr_pay','$esi_empr','$esi_empr_arrear', '$s_adv','$l_adv','$ast_fin', '$net','$net_pay','$fooding','$fooding_pay','$fooding_arrear')");

$chk1 = count($_POST['deductions']);
$id = $id+1;
for($j=0; $j<$chk1; $j++){
$appr = $_POST['deductions'][$j];
$l = $j+1;
$appr_amount = $_POST[$l.$id.'deduct_amount'];
if($appr_amount>0){
   $insqry2= mysqli_query($con, "INSERT INTO `hr_employee_salary_deduction`(`req_id`, `emp_id`, `meta_key`, `meta_value`) VALUES ('$last_id', '$emp_id', '$appr', '$appr_amount')");   
}
 
}

}
echo '<script>location.href="mngempsalaryreport.php?msg=1"</script>';
//header('Location: mngempsalaryreport.php?msg=1'); 
exit();
?>