<?php
require_once('../config.php');

$filename = 'Manage_Bank_Account.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Organisation Name", "Bank Name", "Branch", "Account Number", "Location", "Account Opening Document", "Created By");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];

// CONDITION
if (($_GET['organisation'] != '' || $_GET['branch'] != '' || $_GET['accnum'] != '' || $_GET['fullname'] != ''))  // For Search
{
    $organisation = mysqli_real_escape_string($con, $_GET['organisation']);
    $branch = mysqli_real_escape_string($con, $_GET['branch']);
    $accnum = mysqli_real_escape_string($con, $_GET['accnum']);
    $fullname = mysqli_real_escape_string($con, $_GET['fullname']); // Prevent SQL-Injection
    
    if($tabid == '10'){
        $result = mysqli_query($con, "SELECT x.*,y.lname,z.organisation, a.fullname, b.bankname FROM `fin_bank` x,`fin_location` y,`prj_organisation` z, `mstr_emp` a, `fin_bankname` b WHERE x.`nickname`= b.id AND x.`orgname` = z.`id` AND x.`created_by`=a.`id` AND `organisation` LIKE '%" . $organisation . "%'  AND `branch` LIKE '%" . $branch . "%' AND `accnum` LIKE '%" . $accnum . "%' AND `fullname` LIKE '%" . $fullname . "%'  GROUP BY x.`id` ASC");
    }else{
        $result = mysqli_query($con, "SELECT x.*,y.lname,z.organisation, a.fullname, b.bankname FROM `fin_bank` x,`fin_location` y,`prj_organisation` z, `mstr_emp` a, `fin_bankname` b WHERE x.`nickname`= b.id AND x.`orgname` = z.`id` AND x.`created_by`=a.`id` AND x.`status`='".$tabid."' AND `organisation` LIKE '%" . $organisation . "%'  AND `branch` LIKE '%" . $branch . "%' AND `accnum` LIKE '%" . $accnum . "%' AND `fullname` LIKE '%" . $fullname . "%'  GROUP BY x.`id` ASC");
    }
} else // For Normal
{
    if($tabid == '10'){
        $result = mysqli_query($con, "SELECT x.*,y.lname,z.organisation, a.fullname, b.bankname FROM `fin_bank` x,`fin_location` y,`prj_organisation` z, `mstr_emp` a, `fin_bankname` b WHERE x.`nickname`= b.id AND x.`orgname` = z.`id` AND x.`created_by`=a.`id` GROUP BY x.`id` ASC ");
    }else{
        $result = mysqli_query($con, "SELECT x.*,y.lname,z.organisation, a.fullname, b.bankname FROM `fin_bank` x,`fin_location` y,`prj_organisation` z, `mstr_emp` a, `fin_bankname` b WHERE x.`nickname`= b.id AND x.`orgname` = z.`id` AND x.`created_by`=a.`id` AND x.`status`='".$tabid."' GROUP BY x.`id` ASC ");
    }
}

$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $data = array($i, $fetch->organisation,$fetch->bankname, $fetch->branch, $fetch->accnum, $fetch->lname, $fetch->account_doc, $fetch->fullname);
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