<?php
date_default_timezone_set('Asia/Kolkata');
require_once('../config.php');

if (isset($_POST["duration"])) {
    $out = $_POST['outtime'];
    $new_date_format = date('Y-m-d H:i:s', strtotime($out));
    //print_r($new_date_format);exit;
    $datetime1  = new DateTime($_POST['intime']);
    $datetime2  = new DateTime($new_date_format);
    $interval   = $datetime1->diff($datetime2);
    $days       = $interval->format('%d');
    $hour       = $interval->format('%H');
    $minute     = $interval->format('%i');
    $response   = (array("day" => $days,"hours" => $hour,"minute" => $minute));
    echo json_encode($response);
}
?>