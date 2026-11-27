<?php
session_start(); // Start the session
require_once('../config.php');
$sessionId = $_SESSION['ERP_SESS_ID'];

$filename = "list_format_control_excel_file.csv";
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Format Created By", "Raise By", "Format Name", "Description", "Format To be Used By", "Update date & time");

// Write column headers to the file
fputcsv($file, $column_headers);

// Prepare SQL statement with parameter binding
if(isset($_GET['formatCreatedBy'])  && $_GET['formatCreatedBy'] !=""){
    $formatCreatedBy=$_GET['formatCreatedBy'];
    $srch_pct_id="raise_format_control.format_created_by='$formatCreatedBy'";
    }else{
    $srch_pct_id="1=1";   
    }

    if(isset($_GET['raiser_pn']) && $_GET['raiser_pn'] !=""){
        $raiser_pname = $_GET['raiser_pn'];
        $srch_raise_id = "raise_format_control.raiser_pn = '$raiser_pname'";
    }else{
        $srch_raise_id="1=1";
    }
    
    if(isset($GET['formatName']) && $_GET['formatName'] !=""){
        $formatName = $_GET['formatName'];
        $srch_formatname="raise_format_control.format_name =' $formatName'";
    }else{
        $srch_formatname_id ="1=1";
    }

    if(isset($_GET['formatToBeUsed']) && $_GET['formatToBeUsed'] !=""){
        $formatToBeUsed = $_GET['formatToBeUsed'];
        $srch_formatToBeUsed ="raise_format_control.format_to_be_used_by_dept='$formatToBeUsed'";
    }else{
        $srch_formatToBeUsed="1=1";
    }

    if(isset($_GET['fromDateInput']) && $_GET['fromDateInput'] !="" && isset($_GET['toDateInput']) && $_GET['toDateInput'] !="")
    {
        $todate = $_GET['toDateInput'];
        $formdate =$_GET['fromDateInput'];
        $srch_formdate_raise ="raise_format_control.raised_dt BETWEEN  '$formdate' AND '$todate'";
    }else{
        $srch_formdate_raise ="1=1";
    }
//echo "SELECT raise_format_control.id AS main_id,a.fullname AS employee_fullname, b.fullname as raisedby, master_type_dtls.mstr_type_value AS format_name, raise_format_control.description AS description, hr_department.dept_name AS department_name, raise_format_control.raised_dt AS update_datetime,raise_format_control.format_to_be_used_by_dept FROM raise_format_control INNER JOIN mstr_emp a ON raise_format_control.format_created_by = a.id INNER JOIN mstr_emp b ON raiser_pn = b.id INNER JOIN master_type_dtls ON raise_format_control.format_name = master_type_dtls.id LEFT JOIN hr_department ON raise_format_control.format_to_be_used_by_dept = hr_department.id WHERE $srch_pct_id AND $srch_raise_id AND $srch_formatname_id AND $srch_formatToBeUsed AND $srch_formdate_raise";exit;
    $sql = "SELECT raise_format_control.id AS main_id,a.fullname AS employee_fullname, b.fullname as raisedby, master_type_dtls.mstr_type_value AS format_name, raise_format_control.description AS description, hr_department.dept_name AS department_name, raise_format_control.raised_dt AS update_datetime,raise_format_control.format_to_be_used_by_dept FROM raise_format_control INNER JOIN mstr_emp a ON raise_format_control.format_created_by = a.id INNER JOIN mstr_emp b ON raiser_pn = b.id INNER JOIN master_type_dtls ON raise_format_control.format_name = master_type_dtls.id LEFT JOIN hr_department ON raise_format_control.format_to_be_used_by_dept = hr_department.id WHERE $srch_pct_id AND $srch_raise_id AND $srch_formatname_id AND $srch_formatToBeUsed AND $srch_formdate_raise";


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
        $row['employee_fullname'],
        $row['raisedby'],
        $row['format_name'],
        $row['description'],
        $detsn,
        $row['update_datetime']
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
