<?php
require_once('../config.php');

$filename = 'Manage_Bank_Account_all.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Organisation Name", "Bank Name", "Alias Name", "Branch", "Account Number", "IFSC Code", "Location", "CIF No/ CRN No", "Cheque Book", "Account Opening Document", "Passbook", "Created By");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];

// CONDITION

    if($tabid == '10'){
        $result = mysqli_query($con, "SELECT x.*,y.lname,z.organisation, a.fullname, b.bankname FROM `fin_bank` x,`fin_location` y,`prj_organisation` z, `mstr_emp` a, `fin_bankname` b WHERE x.`nickname`= b.id AND x.`orgname` = z.`id` AND x.`created_by`=a.`id` GROUP BY x.`id` ASC ");
    }else{
        $result = mysqli_query($con, "SELECT x.*,y.lname,z.organisation, a.fullname, b.bankname FROM `fin_bank` x,`fin_location` y,`prj_organisation` z, `mstr_emp` a, `fin_bankname` b WHERE x.`nickname`= b.id AND x.`orgname` = z.`id` AND x.`created_by`=a.`id` AND x.`status`='".$tabid."' GROUP BY x.`id` ASC ");
    }

$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $data = array($i, $fetch->organisation, $fetch->bankname, $fetch->bnkname, $fetch->branch, $fetch->accnum, $fetch->ifsc, $fetch->lname, $fetch->cifno, $fetch->chequebook, $fetch->passbook, $fetch->account_doc, $fetch->fullname);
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

//}
?>