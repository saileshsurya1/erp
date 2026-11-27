<?php
session_start(); // Start the session
require_once('../config.php');
$sessionId = $_SESSION['ERP_SESS_ID'];

$filename = "list_format_control_excel_file.csv";
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Raiser Person Name","Raiser Person Dept.", "Format Name","Format To Used By Dept", "Description", "Attachement", "Update date & time","Format Created By","Dept." );

// Write column headers to the file
fputcsv($file, $column_headers);

// Prepare SQL statement with parameter binding
$sql = "SELECT raise_format_control.id AS main_id,a.fullname AS employee_fullname, b.fullname as raisedby,c.dept_name as raise_pd, master_type_dtls.mstr_type_value AS format_name, raise_format_control.description AS description,raise_format_control.attachment AS attachment, hr_department.dept_name AS department_name, raise_format_control.raised_dt AS update_datetime,raise_format_control.format_to_be_used_by_dept FROM raise_format_control INNER JOIN mstr_emp a ON raise_format_control.format_created_by = a.id INNER JOIN mstr_emp b ON raiser_pn = b.id INNER JOIN hr_department c ON raise_pd = c.id INNER JOIN master_type_dtls ON raise_format_control.format_name = master_type_dtls.id LEFT JOIN hr_department ON raise_format_control.format_to_be_used_by_dept = hr_department.id";


// Prepare and bind parameters to prevent SQL injection
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_execute($stmt);

// Get the result set from the prepared statement
$result = mysqli_stmt_get_result($stmt);

// Write data rows to the file
$a=1;
while ($row = mysqli_fetch_assoc($result)) {
    $depts = explode(',',$row['format_to_be_used_by_dept']);
    $deptsn=array();
    for($i=0;$i<count($depts);$i++){
        $query2 = "SELECT hr_department.dept_name AS department_names FROM hr_department WHERE id= $depts[$i]";
        $query2 =  mysqli_query($con ,$query2);
        $row2 = mysqli_fetch_assoc($query2);
        $deptsn[$i]=$row2['department_names'];
    }
    $detsn = implode($deptsn,',');
    $data = array(
        $a,
        $row['raisedby'],
        $row['raise_pd'],
        $row['format_name'],
        $detsn,
        $row['description'],
        $row['attachment'],
        $row['update_datetime'],
        $row['employee_fullname'],
        $row['raise_pd']
    );
    $a++;
    fputcsv($file, $data);
}

fclose($file);

// Provide the file as a download
header("Content-Disposition: attachment; filename=\"" . $filename . "\"");
header("Content-Type: application/csv");
header("Content-Length: " . filesize($filename));
readfile($filename);

// Delete the file after download
unlink($filename);
exit();
?>