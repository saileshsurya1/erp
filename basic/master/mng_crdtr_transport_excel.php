<?php
require_once('../config.php');

$filename = 'Manage_Creditor_Transport.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Primary Contact", "Company Name", "Sub Type", "Work Phone", "GST Treatment", "Created By", "Created On");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];


// CONDITION

if (($_GET['transport_person'] != '' || $_GET['transport_name'] != '' || $_GET['subtypenm'] != '' || $_GET['transport_contact'] != '' || $_GET['gsttreat'] != '' || $_GET['fullname'] != '')) // For Search
{
    //echo "hii";
    $transport_person = mysqli_real_escape_string($con, $_GET['transport_person']);
    $transport_name = mysqli_real_escape_string($con, $_GET['transport_name']);
    $subtypenm = mysqli_real_escape_string($con, $_GET['subtypenm']);
    $transport_contact = mysqli_real_escape_string($con, $_GET['transport_contact']);
    $gsttreat = mysqli_real_escape_string($con, $_GET['gsttreat']);
    $fullname = mysqli_real_escape_string($con, $_GET['fullname']);  // Prevent SQL-Injection
    if($tabid == '10'){
        
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_transport` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE `transport_person` LIKE '%$transport_person%' AND `transport_name` LIKE '%$transport_name%' AND `subtypenm` LIKE '%$subtypenm%' AND `transport_contact` LIKE '%$transport_contact%' AND `gsttreat` LIKE '%$gsttreat%' AND `fullname` LIKE '%$fullname%'  AND x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' ORDER BY x.`id` DESC ");
    }
    else{
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_transport` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE `transport_person` LIKE '%$transport_person%' AND `transport_name` LIKE '%$transport_name%' AND `subtypenm` LIKE '%$subtypenm%' AND `transport_contact` LIKE '%$transport_contact%' AND `gsttreat` LIKE '%$gsttreat%' AND `fullname` LIKE '%$fullname%'  AND x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`tport_status`='".$tabid."' ORDER BY x.`id` DESC ");
    }
} 
else // For Normal
{
    if($tabid == '10'){
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_transport` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' ORDER BY x.`id` DESC ");
    }else{
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_transport` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`tport_status`='".$tabid."' ORDER BY x.`id` DESC ");
    }
        
}

$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $data = array($i, $fetch->transport_person, $fetch->transport_name, $fetch->subtypenm, $fetch->transport_contact, $fetch->gsttreat, $fetch->fullname, $fetch->created_on);
    fputcsv($file, $data);
    $i++;
}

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
?>