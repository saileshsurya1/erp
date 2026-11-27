<?php

require_once('../../config.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// Get values safely
$tabid     = isset($_GET['id']) ? $_GET['id'] : '10';
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date   = isset($_GET['to_date']) ? $_GET['to_date'] : '';
$headnm    = isset($_GET['headnm']) ? $_GET['headnm'] : '';
$fullname  = isset($_GET['fullname']) ? $_GET['fullname'] : '';
$status    = isset($_GET['status']) ? $_GET['status'] : '';
$search    = isset($_GET['altbsurch']) ? $_GET['altbsurch'] : '';

// Escape
$headnm   = mysqli_real_escape_string($con, $headnm);
$fullname = mysqli_real_escape_string($con, $fullname);
$status   = mysqli_real_escape_string($con, $status);
$search   = mysqli_real_escape_string($con, $search);

// Base query
$query = "
    SELECT 
        x.*,
        m.fullname
    FROM fin_head_link x
    LEFT JOIN mstr_emp m 
        ON x.created_by = m.id
    WHERE 1=1
";

// Tab filter
if ($tabid == '1') {
    $query .= " AND x.status = '1'";
} elseif ($tabid == '0') {
    $query .= " AND x.status = '0'";
}

// Date filter
if ($from_date != '' && $to_date != '') {

    $date1 = date("Y-m-d", strtotime($from_date));
    $date2 = date("Y-m-d", strtotime($to_date));

    $query .= "
        AND DATE(x.created_on) >= '$date1'
        AND DATE(x.created_on) <= '$date2'
    ";

} elseif ($from_date != '') {

    $date1 = date("Y-m-d", strtotime($from_date));

    $query .= "
        AND DATE(x.created_on) >= '$date1'
    ";

} elseif ($to_date != '') {

    $date2 = date("Y-m-d", strtotime($to_date));

    $query .= "
        AND DATE(x.created_on) <= '$date2'
    ";
}

// Head filter
if ($headnm != '') {
    $query .= " AND x.head_name = '$headnm'";
}

// Created By filter
if ($fullname != '') {
    $query .= " AND x.created_by = '$fullname'";
}

// Status filter
if ($status != '') {
    $query .= " AND x.status = '$status'";
}

// Search filter
if ($search != '') {

    $query .= "
        AND (
            x.created_on LIKE '%$search%'
            OR x.head_name LIKE '%$search%'
            OR x.tbl_name LIKE '%$search%'
            OR x.col_name LIKE '%$search%'
            OR m.fullname LIKE '%$search%'
            OR x.status LIKE '%$search%'
            OR x.created_by LIKE '%$search%'
        )
    ";
}

// Order
$query .= " ORDER BY x.id DESC";

// Execute query
$result = mysqli_query($con, $query);

// VERY IMPORTANT: Check SQL error
if (!$result) {
    die(
        "SQL ERROR: " . mysqli_error($con) .
        "<br><br>QUERY:<br>" . $query
    );
}


// CSV download headers
$filename = "manage_head_with_all_excel.csv";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

// Open output stream
$output = fopen('php://output', 'w');

// Column headers
fputcsv($output, array(
    "Sl.No.",
    "Head Name",
    "Table Name",
    "Column Name",
    "Approval Column Name",
    "Created On",
    "Created By",
    "Status"
));

// Data
$i = 1;

while ($fetch = mysqli_fetch_assoc($result)) {

    $statusText = ($fetch['status'] == 1)
        ? "Approved"
        : "Pending";

    fputcsv($output, array(
        $i,
        $fetch['head_name'],
        $fetch['tbl_name'],
        $fetch['col_name'],
        $fetch['col_appr_status'],
        $fetch['created_on'],
        $fetch['fullname'],
        $statusText
    ));

    $i++;
}

fclose($output);
exit;
?>