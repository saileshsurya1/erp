<?php
require_once('../../config.php');

$filename = 'mange_head_with_all_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Name of The Head", "Created By", "Created On");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];

if (($_GET['from_date'] != '' || $_GET['to_date'] != ''|| $_GET['nmoth'] != '' || $_GET['fullname'] != ''))  
{
    
    $nmoth = mysqli_real_escape_string($con, $_GET['nmoth']);
    $fullname = mysqli_real_escape_string($con, $_GET['fullname']); 
    if(isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != '')
    {  
        $date1 = date("Y-m-d", strtotime($_GET['from_date']));
        $date2 = date("Y-m-d", strtotime($_GET['to_date']));
        $dates .="  AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2' ";
    }else {
        $dates = "";
    }
    if($tabid == '10'){
        $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_grouping_head` x, `mstr_emp` y  WHERE `headnm` LIKE '%$nmoth%'  AND `fullname` LIKE '%$fullname%'  AND x.`created_by`=y.`id` ".$dates." ORDER BY x.`headnm` ASC");
    }else{
        $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_grouping_head` x, `mstr_emp` y WHERE `headnm` LIKE '%$nmoth%'  AND `fullname` LIKE '%$fullname%'  AND x.`created_by`=y.`id` ".$dates." AND x.`status`='".$tabid."' ORDER BY x.`headnm` ASC");
    }
}else
{
    if($tabid == '10'){
        $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_grouping_head` x, `mstr_emp` y WHERE x.`created_by`=y.`id`  ORDER BY x.`headnm` ASC ");
    }else{
        $result = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_grouping_head` x, `mstr_emp` y WHERE x.`created_by`=y.`id`  AND  x.`status`='".$tabid."' ORDER BY x.`headnm` ASC ");
    }
}
$total_results = mysqli_num_rows($result);
if ($total_results == 0) 
{
    $Error_message = "NO RECORDS FOUND.";
}
$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
    $data = array($i, $fetch->headnm, $fetch->fullname, $fetch->created_on);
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