<?php
require_once('../../auth.php');
require_once('../../config.php');

// echo "<pre>";
// print_r($_POST);


$dlt_alltemp_row=$con->prepare("DELETE FROM prj_amt_details_temp WHERE unique_id='".$_POST['uniq_id']."' ");
$dlt_alltemp_row->execute();

$dlt_temp_billPreq=$con->prepare("DELETE FROM prj_billprint_request_temp WHERE unique_id='".$_POST['uniq_id']."' ");
$dlt_temp_billPreq->execute();
?>
