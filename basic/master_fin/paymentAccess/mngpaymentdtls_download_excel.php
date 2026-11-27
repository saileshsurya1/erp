<?php
    require_once('../../config.php');
    $filename = 'payment_request.csv';
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.", "type", "Payment Request", "Employee Assigned", "Created On", "Created By");

    fputcsv($file, $column_headers);
    $sessionid = $_GET['empid'];
    if (isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != '') {
        $date1 = date("Y-m-d", strtotime($_GET['from_date']));
        $date2 = date("Y-m-d", strtotime($_GET['to_date']));
        $dates = " AND CAST(x.`created_on` AS DATE) >= '$date1' AND CAST(x.`created_on` AS DATE) <= '$date2'";
    } else {
        $dates = "";
    }
    if (isset($_GET['payment']) && $_GET['payment'] != '') {
        $payment = mysqli_real_escape_string($con, $_GET['payment']);
        $payment_condition = " AND x.`payment` = '$payment'";
    } else {
        $payment_condition = "";
    }
    if (isset($_GET['fullname']) && $_GET['fullname'] != '') {
        $fullname = mysqli_real_escape_string($con, $_GET['fullname']);
        $fullname_condition = " AND y.`fullname` = '$fullname'";
    } else {
        $fullname_condition = "";
    }
    $query = "SELECT x.*, y.fullname FROM `fin_payment_access` x, `mstr_emp` y WHERE x.`created_by` = y.`id` $dates $payment_condition $fullname_condition ORDER BY x.`payment` ASC";
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {
        $Error_message = "NO RECORDS FOUND.";
    }
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $employee_ids = explode(', ', $fetch->employees);
        $employee_names = array();
        if($fetch->type == '1'){
            $type = 'Urgent';
        }else{
            $type = 'Normal';
        }
        foreach ($employee_ids as $employee_id) {
            $emp_query = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE  `id` = '$employee_id'");

            if ($emp_row = mysqli_fetch_assoc($emp_query)) {
                $employee_names[] = $emp_row['fullname'];
            }
        }
        $data = array($i, $type, $fetch->payment, implode(', ', $employee_names), $fetch->created_on, $fetch->fullname);
        fputcsv($file, $data);
        $i++;
    }
    fclose($file);
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    header("Content-Type: text/html");

    readfile($filename);
    unlink($filename);
    exit();
?>
