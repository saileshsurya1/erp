<?php
require_once('../config.php');

$filename = "manage_local_supplier.csv";
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Supplier Name", "Supplier Type", "Company Name", "Supply Place", "Created By", "Approval Status");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];

if (($_GET['prmcontnm'] != '' || $_GET['suplrtyp'] != '' || $_GET['companynm'] != '' || $_GET['sname'] != '' || $_GET['fullname'] != '')) { // For Search

    $prmcontnm = mysqli_real_escape_string($con, $_GET['prmcontnm']);
    $suplrtyp = mysqli_real_escape_string($con, $_GET['suplrtyp']);
    $companynm = mysqli_real_escape_string($con, $_GET['companynm']);
    $sname = mysqli_real_escape_string($con, $_GET['sname']);
    $fullname = mysqli_real_escape_string($con, $_GET['fullname']); // Prevent SQL-Injection

    if($tabid == '10'){
        //echo "SELECT x.*,y.fullname, z.subtypenm FROM `fin_customers` x, `mstr_emp` y, `fin_grouping_subtype` z WHERE `prmcontnm` LIKE '%$prmcontnm%' AND `companynm` LIKE '%$companynm%' AND `companynm` LIKE '%$companynm%' AND `workph` LIKE '%$workph%' AND `gsttreat` LIKE '%$gsttreat%' AND `fullname` LIKE '%$fullname%'  AND x.`created_by`=y.`id` AND x.`group_subtype`=z.`id` AND x.`status`='1' ORDER BY x.`companynm` ASC";exit;
        $result = mysqli_query($con, "SELECT x.*, y.`sname`, z.`fullname` FROM `fin_local_supplier` x, `prj_state` y, `mstr_emp` z WHERE `prmcontnm` LIKE '%$prmcontnm%' AND `suplrtyp` LIKE '%$suplrtyp%' AND `companynm` LIKE '%$companynm%' AND `sname` LIKE '%$sname%' AND `fullname` LIKE '%$fullname%'  AND x.`supplyplace`=y.`id` AND x.`created_by`=z.`id` AND x.`status`='1' GROUP BY x.`id`");
    }else{
        $result = mysqli_query($con, "SELECT x.*, y.`sname`, z.`fullname` FROM `fin_local_supplier` x, `prj_state` y, `mstr_emp` z WHERE `prmcontnm` LIKE '%$prmcontnm%' AND `suplrtyp` LIKE '%$suplrtyp%' AND `companynm` LIKE '%$companynm%' AND `sname` LIKE '%$sname%' AND `fullname` LIKE '%$fullname%' AND x.`supplyplace`=y.`id` AND x.`created_by`=z.`id` AND x.`status`='1' AND x.`isapprove`='".$tabid."' GROUP BY x.`id`");
    }
} else // For Normal
{
    if($tabid == '10'){
        $result = mysqli_query($con, "SELECT x.*, y.`sname`, z.`fullname` FROM `fin_local_supplier` x, `prj_state` y, `mstr_emp` z WHERE x.`supplyplace`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' ORDER BY x.`companynm` ASC ");
    }else{
        $result = mysqli_query($con, "SELECT x.*, y.`sname`, z.`fullname` FROM `fin_local_supplier` x, `prj_state` y, `mstr_emp` z WHERE x.`supplyplace`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`isapprove`='".$tabid."' ORDER BY x.`companynm` ASC ");
    }
}

$total_results = mysqli_num_rows($result);

if ($total_results == 0) {
    $Error_message = "NO RECORDS FOUND.";
} else {
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $approval_status = ($fetch->isapprove == '1' ? 'Approved' : ($fetch->isapprove == '2' ? 'Rejected' : ($fetch->isapprove == '0' ? 'Pending' : 'Not Available')));
        $data = array($i, $fetch->prmcontnm, $fetch->suplrtyp, $fetch->companynm, $fetch->sname, $fetch->fullname, $approval_status);
        fputcsv($file, $data);
        $i++;
    }
}

fclose($file);

// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// Deleting the file
unlink($filename);
exit();
