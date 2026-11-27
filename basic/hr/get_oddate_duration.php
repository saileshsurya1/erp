<?php 
require_once('../auth.php');
require_once('../config.php');
if(isset($_POST['date'])) {
    $date = $_POST['date'];
    $get_previousDate   = mysqli_query($con, "SELECT intime FROM hr_outstation_duty WHERE p_name = '".$_SESSION['ERP_SESS_ID']."' ORDER BY intime DESC LIMIT 1");
    $res_previousDate   = mysqli_fetch_object($get_previousDate);
    $getonlytime        = date('Y-m-d H:i', strtotime($res_previousDate->intime));
    $getminHrTime       =  date('Y-m-d H:i A', strtotime($getonlytime.'+1 hour'));
    $getactldate      =  date('Y-m-d H:i A', strtotime($date));
    if($getminHrTime >= $getactldate) {
        echo "Apply Atleast After 1hr !";
    }
}
?>