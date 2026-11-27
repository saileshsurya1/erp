<?php
require_once('../../config.php');


$filename = 'allregister_emd.csv';
$file = fopen($filename, 'w');
$column_headers = array("Slno","Organisation","Date","Amount","Tender No","State","Prepared By","Department","Status");
fputcsv($file, $column_headers);

$btnid = $_GET['btnid'];
$today = date("Y-m-d");
$prepby = $_GET['prepby'];
$date = $_GET['date'];
$dept = $_GET['dept'];
$state = $_GET['state'];
$tender_no = $_GET['tender_no'];
$date =  $_GET['date'];
$orgnisation = $_GET['orgnisation'];
$altbsurch = $_GET['altbsurch'];


$search .= " AND  created_by LIKE '%$prepby%'  AND dept_emd LIKE '%$dept%' AND state_emd LIKE '%$state%' AND emd_tender_no LIKE '%$tender_no%' AND emdpreprd_dt LIKE '%$date%' AND orgnstion LIKE '%$orgnisation%'  ";
$search_2 .= " AND  (created_by LIKE '%$altbsurch%'  OR dept_emd LIKE '%$altbsurch%' OR state_emd LIKE '%$altbsurch%' OR emd_tender_no LIKE '%$altbsurch%' OR emdpreprd_dt LIKE '%$altbsurch%' OR orgnstion LIKE '%$altbsurch%'  ) ";


if($btnid == 'live' || $btnid == ''){    
    $result = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `status`='2' $search  $search_2   ORDER BY `id` DESC");   
}else if($btnid == 'closed'){
    $result = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE (`status`='4' or `status`='5' or `status`='3' or `status`='10')  $search  $search_2 ORDER BY `id` DESC");
}


$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    if($pg_type == "live"){
        $status = "Live";
    }else if($pg_type == "closed"){
        $status = "Closed";
    }else{
        $status = "Live";
    }
    $slno =  $i;

 
    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
    $ftporg= mysqli_fetch_object($orgp);
    $org =  $ftporg->organisation; 
    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->emd_tender_no'");
    $tendorg= mysqli_fetch_object($tend);
    if(!empty($tendorg->tndrnum)){
        $tenderno = $tendorg->tndrnum;
    }else{
        $tenderno = "Not Available";
    } 
    $bds=$fetch->state_emd;
    $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
    $fetchst = mysqli_fetch_object($sqry);
    $state = $fetchst->sname;
    $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
    $fetche= mysqli_fetch_object($emps);
    $preby = $fetche->fullname;
    $getdpr = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$fetch->dept_emd'");
    $getnmdprts = mysqli_fetch_object($getdpr);
    $dept = $getnmdprts->department;
    $total_emd_amt = $total_emd_amt + $fetch->emd_amnt;
    
    $date = $fetch->emdpreprd_dt;
    $emdamt = $fetch->emd_amnt;


    
  $data = array($slno,$org,$date,$emdamt,$tenderno,$state,$preby,$dept,$status);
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
