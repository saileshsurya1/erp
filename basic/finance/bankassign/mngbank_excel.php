<?php
require_once('../../config.php');
$filename = 'mngbank.csv';
$file = fopen($filename, 'w');
$column_headers = array("Slno","Account name","Account Number","Bank & Branch.","Organisation","Account Type","Account Description","Ammount","Running Amount","Created By","Created On");
fputcsv($file, $column_headers);
   
$session_id = $_GET['session_id'];
$today = date("Y-m-d");
$org = $_GET['slctorg'];
$accountname = $_GET['from_date'];
$to_date = $_GET['to_date'];
$emp_name = $_GET['emp_name'];

//$search .= "x.`orgid` LIKE '%$org%'  AND x.`accnm` LIKE '%$accountname%' AND x.`created_by` LIKE '%$session_id%' AND x.`accntnum` LIKE '%$accountnumber%' AND x.`acc_type` LIKE '%$accounttype%'";
$search .= "x.`orgid` LIKE '%$org%' AND x.`accnm` LIKE '%$accountname%' AND x.`accntnum` LIKE '%$accountnumber%' AND x.`acc_type` LIKE '%$accounttype%'";
$result = mysqli_query($con, "SELECT x.*,y.organisation,y.id as orgid,z.fullname FROM fin_bankaccount x JOIN prj_organisation y ON y.id = x.orgid JOIN mstr_emp z ON x.created_by = z.id where  $search ORDER BY `id` DESC");
$total_results = mysqli_num_rows($result);
if ($total_results == 0) // Set For Record Not Found
{
    $Error_message = "NO RECORDS FOUND.";
}
$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
    if ($fetch->acc_type =='1') 
    {
        $acctype = 'Bank';
    }elseif ($fetch->acc_type =='2'){
        $acctype = 'Working Capital';
    }
    $slno = $i;
    $accounname = $fetch->accnm;
    $accountnumber = $fetch->accntnum;
    $bankbranch = $bankname.''.$branch_name;
    $accountype = $acctype;
    $accdescr = $fetch->accdesc;
    $amount = $fetch->accamount;
    $runningamt = $fetch->update_amt;
    $createdby= $fetch->fullname;
    $createdon = $fetch->created_on;
    $organ = $fetch->organisation;
    $data = array($slno,$accounname,$accountnumber,$bankbranch,$organ,$accountype,$accdescr,$amount,$runningamt,$createdby,$createdon);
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