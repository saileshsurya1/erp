<?php
require_once('../config.php');

$filename = 'Manage_creditor_other.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Primary Contact", "Company Name", "Sub Type", "Work Phone", "GST Treatment", "Created By", "Created On");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];

// CONDITION

if (($_GET['prmcontact'] != '' || $_GET['companynm'] != '' || $_GET['subtypenm'] != '' || $_GET['workph'] != '' || $_GET['gsttreat'] != '' || $_GET['fullname'] != '')) // For Search
{
    //echo "hii";
    $prmcontact = mysqli_real_escape_string($con, $_GET['prmcontact']);
    $companynm = mysqli_real_escape_string($con, $_GET['companynm']);
    $subtypenm = mysqli_real_escape_string($con, $_GET['subtypenm']);
    $workph = mysqli_real_escape_string($con, $_GET['workph']);
    $gsttreat = mysqli_real_escape_string($con, $_GET['gsttreat']);
    $fullname = mysqli_real_escape_string($con, $_GET['fullname']);  // Prevent SQL-Injection
    if($tabid == '10'){
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_creditor` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE `prmcontact` LIKE '%$prmcontact%' AND `companynm` LIKE '%$companynm%' AND `subtypenm` LIKE '%$subtypenm%' AND `workph` LIKE '%$workph%' AND `gsttreat` LIKE '%$gsttreat%' AND `fullname` LIKE '%$fullname%'  AND x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' ORDER BY x.`id` DESC ");
    }
    else{
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_creditor` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE `prmcontact` LIKE '%$prmcontact%' AND `companynm` LIKE '%$companynm%' AND `subtypenm` LIKE '%$subtypenm%' AND `workph` LIKE '%$workph%' AND `gsttreat` LIKE '%$gsttreat%' AND `fullname` LIKE '%$fullname%'  AND x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`cred_status`='".$tabid."' ORDER BY x.`id` DESC ");
    }
} 
else // For Normal
{
    if($tabid == '10'){
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_creditor` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`='1' ORDER BY x.`id` ASC ");
    }else{
        $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_creditor` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`='1' AND x.`cred_status`='".$tabid."' ORDER BY x.`id` ASC ");
    }
}

$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $data = array($i, $fetch->prmcontact, $fetch->companynm, $fetch->subtypenm, $fetch->workph, $fetch->gsttreat, $fetch->fullname, $fetch->created_on);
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