<?php
require_once('../config.php');
$filename = 'Manage_segment.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Segmnent Name", "Purpose", "Created On", "Created By");
fputcsv($file, $column_headers);
$date1 = $_GET['date1'];
$date2 = $_GET['date2'];
$segment_name = $_GET['segment_name'];
$prps = $_GET['prps'];
$cby =  $_GET['cby'];
$workph = $_GET['workph'];
$fullname =  $_GET['fullname'];
if ($date1 != '' && $date2 != '') {
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .= "  AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2' ";
} else if ($date1) {
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $dates .= "  AND DATE(x.`created_on`) = '$date1' ";
} else if ($date2) {
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .= "  AND DATE(x.`created_on`) = '$date2' ";
} else {
    $dates = "";
}
$search .= " AND  x.`segment_name` LIKE '%$segment_name%'  AND x.`purpose` LIKE '%$prps%' AND x.`created_on` LIKE '%$date1%' AND x.`created_by` LIKE '%$cby%'  ";
$result = mysqli_query($con, "SELECT x.*,z.`fullname` FROM `module_segment` x,`mstr_emp` z WHERE x.`created_by`=z.`id` AND x.`status`= '1' $dates $search");
$total_results = mysqli_num_rows($result);
if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}
$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
    $data = array($i, $fetch->segment_name, $fetch->purpose, $fetch->created_on, $fetch->fullname);
    fputcsv($file, $data);
}
$i++;
fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
// deleting file
unlink($filename);
exit();
//}
function getdateformat($con)
{ // get currency form dynamic table
    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");
    $getdate = mysqli_fetch_assoc($getdateformatdetails);
    return $getdate['value'];
}
