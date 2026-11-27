<?php
//error_reporting(0);
 require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
$arrear_id = 169;
       $dateCurrent = date('Y-m-d');
       $arrear_cal_id = mysqli_query($con, "SELECT * FROM `hr_arrear_mstr` WHERE `arrear_id` = '$arrear_id' AND `status` = '1' AND (applicable_date = '$dateCurrent' OR applicable_date < '$dateCurrent') ORDER BY arrear_id ASC LIMIT 1");
       $arrearcaldata = mysqli_fetch_object($arrear_cal_id);
       $arrear_calculation_id = $arrearcaldata->arrear_calculation_id;
       $year = $_POST['year'];
       $month = $_POST['month'];
       $org = $_POST['org'];
       $created_on = date('Y-m-d H:i:s');
       $created_by = $sessionid;
       $status = 0;
       $stage_no = 0;
      $remarks = mysqli_real_escape_string($con, $_POST['remarks']);
      $insqry = mysqli_query($con, "INSERT INTO `hr_arrear_salary_mstr` (`arrear_id`,`year`, `month`, `remarks`,`stage_no`,`status`,`created_on`,`created_by`,`org`,`arrear_cal_id`) VALUES 
      ('$arrear_id','$year','$month', '$remarks', '$stage_no','$status','$created_on','$created_by','$org','$arrear_calculation_id')");
      $last_id = mysqli_insert_id($con);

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
$epfempr = $_POST['epfempr'][$id];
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

$expn_sql_prev=  "INSERT INTO `hr_arrear_salary_detail` (`arrear_salary_id`,`emp_id`,`arrear_days`,`ctc_pay`,`basic`,`hra`,`ca`,`ma`,`sp`,`gross`,`esiemye`,`epf`,`esiempr`,`sadv`,`ladv`,`ast`,`net`,`grade`,`ctc`,`dection`,`consol`,`epfempr`,`total_netwfooding`) 
    VALUES ('$last_id','$emp_id','$arrear_days','$ctc_pay','$basic','$hra','$ca','$ma','$sp','$gross','$esi_emye','$epf','$esi_empr','$s_adv','$l_adv','$ast_fin','$net','$grade','$ctc','$dection','$consol','$epfempr','$netwfood')";
    $sql7 = mysqli_query($con, $expn_sql_prev);
}
//echo '<script>location.href="mngempsalaryreport.php?msg=1"</script>';
//header('Location: mngempsalaryreport.php?msg=1'); 
echo "<script>window.location.href = 'mngarrearpayment.php'</script>";
?>