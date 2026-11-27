<?php
require_once('../config.php');

$filename = 'Manage_Creditor_Supplier.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Primary Contact", "Company Name", "Sub Type", "Work Phone", "GST Treatment", "Created By", "Created On");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];

// CONDITION

if ($_GET['contact_person'] != '' || $_GET['supplier_name'] != '' || $_GET['subtypenm'] != '' || $_GET['supplier_contact'] != '' || $_GET['gsttreat'] != '' || $_GET['fullname'] != '')
{

    $contact_person = mysqli_real_escape_string($con, $_GET['contact_person']); // Prevent SQL-Injection
    $supplier_name = mysqli_real_escape_string($con, $_GET['supplier_name']);
    $subtypenm = mysqli_real_escape_string($con, $_GET['subtypenm']);
    $supplier_contact = mysqli_real_escape_string($con, $_GET['supplier_contact']);
    $gsttreat = mysqli_real_escape_string($con, $_GET['gsttreat']);
    $fullname = mysqli_real_escape_string($con, $_GET['fullname']);
    if($tabid == '10'){
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE `contact_person` LIKE '%$contact_person%' AND `supplier_name` LIKE '%$supplier_name%' AND `subtypenm` LIKE '%$subtypenm%' AND `supplier_contact` LIKE '%$supplier_contact%' AND `gsttreat` LIKE '%$gsttreat%' AND `fullname` LIKE '%$fullname%' AND x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' GROUP BY x.`id` DESC ");
    } else
    { 
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE `contact_person` LIKE '%$contact_person%' AND `supplier_name` LIKE '%$supplier_name%' AND `subtypenm` LIKE '%$subtypenm%' AND `supplier_contact` LIKE '%$supplier_contact%' AND `gsttreat` LIKE '%$gsttreat%' AND `fullname` LIKE '%$fullname%' AND x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`sup_status`='" . $tabid . "' GROUP BY x.`id` DESC ");
    }
}else // For Normal
{
    if ($tabid == '10') {
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x, `fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`='1' ORDER BY x.`supplier_name` ASC ");
    } else {
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`sup_status`='" . $tabid . "' ORDER BY x.`supplier_name` DESC ");
    }
}

$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $data = array($i, $fetch->contact_person, $fetch->supplier_name, $fetch->subtypenm, $fetch->supplier_contact, $fetch->gsttreat, $fetch->fullname, $fetch->created_on);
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
