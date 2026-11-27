<?php
$filename = "Buffer_Days.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: text/csv");
header("Pragma: no-cache");
header("Expires: 0");

ob_start();
session_start();
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

$output = fopen('php://output', 'w');

$lineData = ["SL.NO", "UNIQUE ID", "CREATED BY", "CREATED DATE", "FREQUENCY", "BUFFER DATE", "IP ADDRESS"];

fputcsv($output, $lineData);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sessionid          = $_SESSION['ERP_SESS_ID'];
    $limit              = isset($_POST['limit']) ? $_POST['limit'] : '';
    $start              = isset($_POST['start']) ? $_POST['start'] : '';
    $unique             = isset($_POST['unique']) ? $_POST['unique'] : '';
    $created_by         = isset($_POST['created_by']) ? $_POST['created_by'] : '';
    $create_on         = isset($_POST['create_on']) ? $_POST['create_on'] : '';
    $query              = isset($_POST['query']) ? $_POST['query'] : '';
    $search_input_all   = isset($_POST['search_input_all']) ? $_POST['search_input_all'] : '';

     if ($unique != '') {
        $query .= " AND x.`unique_id` LIKE '%" . mysqli_real_escape_string($con, $unique) . "%'";
    }

    if ($created_by != '') {
        $query .= " AND x.`created_by` LIKE '%" . mysqli_real_escape_string($con, $created_by) . "%'";
    }

    if ($create_on) {
        $query .= " AND x.`created_on` LIKE '%" . mysqli_real_escape_string($con, $create_on) . "%'";
    }
    
    if ($search_input_all !== '') {

        $is_date = false;
        $dateFormats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d', 'd-m-Y H:i:s'];

        for ($i = 0; $i < count($dateFormats); $i++) {
            $format = $dateFormats[$i];
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date && $date->format($format) === $search_input_all) {
                if ($format === 'd-m-Y H:i:s') {
                    $formattedDateTime = $date->format('Y-m-d H:i:s');
                    $query .= " AND (x.created_on = '" . $formattedDateTime . "')";
                } else {
                    $formattedDate = $date->format('Y-m-d');
                    $query .= " AND (DATE(x.created_on) = '" . $formattedDate . "')";
                }
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $query .= " AND (x.`unique_id` LIKE '%" . $search_input_all . "%' OR mp.`fullname` LIKE '%" . $search_input_all . "%' OR x.`created_on` LIKE '%" . $search_input_all . "%')";
        }
    }

    $query .= " ORDER BY x.`id` DESC ";
        // echo $query; exit();
        $result = mysqli_query($con, $query);
        $i = 1; 
        
        if (mysqli_num_rows($result) > 0) {
            while ($fetch = mysqli_fetch_object($result)) {

                $uniqueid = $fetch->unique_id;

                $created_by = getAllemployeedetails($con, $fetch->created_by, true);

                $created_date = date('d-m-Y H:i:s', strtotime($fetch->created_on));

                $bufferquery = mysqli_query($con, "SELECT y.*, md.mstr_type_name FROM master_testrestriction_buffer_date_dtls y LEFT JOIN master_testrestriction_buffer_date a ON a.id = y.buffer_date_id LEFT JOIN master_type_dtls md ON y.frequency_name = md.id WHERE a.id = '$fetch->id' ORDER BY y.id DESC");

                if (mysqli_num_rows($bufferquery) > 0) {
                    while ($bufferfatch = mysqli_fetch_object($bufferquery)) {

                        $frequency = $bufferfatch->mstr_type_name;

                        $buffer_date = $bufferfatch->buffer_days;

                        $ip_address = $bufferfatch->ip_address;
                        
                        $slno = $i++;
                        $lineData = [$slno, $uniqueid, $created_by, $created_date, $frequency, $buffer_date, $ip_address];
                        fputcsv($output,$lineData);
                    
                    }
                }
        }
    }
    // fclose($output);
    // exit();
    fclose($output);
    ob_end_flush();
    exit;
}
