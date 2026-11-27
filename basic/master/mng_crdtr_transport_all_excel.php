<?php
require_once('../config.php');

$filename = 'Manage_Creditor_Transport.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Primary Contact", "Company Name", "Sub Type", "Work Phone", "GST Treatment", "Created By", "Created On", "Customer Type", "Customer Email", "Designation", "Department", "Website", "Place Of Supply", "Tax Preference", "GSTIN / UIN", "PAN", "Billing Attention", "Billing Country", "Billing Address", "Billing City", "Billing State", "Billing Zip", "Billing Phone", "Billing Fax", "Shipping Attention", "Shipping Country", "Shipping Address", "Shipping City", "Shipping State", "Shipping Zip Code", "Shipping Phone", "Shipping Fax");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];

// CONDITION

if (isset($_GET['cstmrnm'])) // For Search
{
    $cstmrnm = mysqli_real_escape_string($con, $_GET['cstmrnm']); // Prevent SQL-Injection

    $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname`, a.sname AS `supplyplace`, a.sname AS `bilstate`, a.sname AS `shpstate` FROM `prj_transport` x,`fin_grouping_subtype` y,`mstr_emp` z, `prj_state` a WHERE (`transport_person` LIKE '%$cstmrnm%' OR `transport_name` LIKE '%$cstmrnm%')  AND x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.supplyplace = a.id AND x.bilstate = a.id AND x.shpstate = a.id AND x.`status`= '1' AND x.`tport_status`='".$tabid."' ORDER BY x.`transport_person` DESC ");
} 
else // For Normal
{
    if ($tabid == '10') {
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname`, a.sname AS `supplyplace`, a.sname AS `bilstate`, a.sname AS `shpstate` FROM `prj_transport` x, `fin_grouping_subtype` y,`mstr_emp` z, `prj_state` a WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.supplyplace = a.id AND x.bilstate = a.id AND x.shpstate = a.id AND x.`status`='1' ORDER BY x.`transport_person` ASC ");
    }else{
    $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname`, a.sname AS `supplyplace`, a.sname AS `bilstate`, a.sname AS `shpstate` FROM `prj_transport` x,`fin_grouping_subtype` y,`mstr_emp` z, `prj_state` a WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.supplyplace = a.id AND x.bilstate = a.id AND x.shpstate = a.id AND x.`status`= '1' AND x.`tport_status`='".$tabid."' ORDER BY x.`id` DESC ");
    }
}

$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $data = array($i, $fetch->transport_person, $fetch->transport_name, $fetch->subtypenm, $fetch->transport_contact, $fetch->gsttreat, $fetch->fullname, $fetch->created_on, $fetch->cstmrtype, $fetch->transport_mail, $fetch->dsgntn, $fetch->dprtmnt, $fetch->website, $fetch->supplyplace, $fetch->taxprefer, $fetch->gstin, $fetch->pan, $fetch->bilattn, $fetch->bilcntry, $fetch->transport_address, $fetch->bilcity, $fetch->bilstate, $fetch->bilzip, $fetch->bilzip, $fetch->bilphone, $fetch->bilfax, $fetch->shpattn, $fetch->shpcntry, $fetch->shpadd, $fetch->shpcity, $fetch->shpstate, $fetch->shpzip, $fetch->shpzip, $fetch->shpphone, $fetch->shpfax);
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
