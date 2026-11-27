<?php require_once('../../config.php'); ?>
<?php
$month = mysqli_real_escape_string($con, $_POST['month']);
$year = mysqli_real_escape_string($con, $_POST['year']);
$empid = mysqli_real_escape_string($con, $_POST['empid']);

$f_date = date('Y-m-d', strtotime(date("$year-$month")." +1 month"));
// $date = $year.'.'.$month.'.'.'01';
$qry_leave_frwd = mysqli_query($con, "SELECT * FROM `hr_add_monthly_leave` WHERE `emp_id`='$empid' AND `per_month_1st_date` < '$f_date'  ORDER BY `id` DESC LIMIT 1");
$fetct= mysqli_fetch_array($qry_leave_frwd);

$data = json_encode($fetct);

print_r ($data);

?>