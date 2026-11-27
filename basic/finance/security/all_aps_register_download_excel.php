<?php
require_once('../../config.php');


$filename = 'all_register_aps.csv';
$file = fopen($filename, 'w');
$column_headers = array("Slno","APS NO","Organisation","Tender No.","State","Dept","APS Amount","P. Date","R. Date","Raised By","Security Type","Security No","Amount","Amount Used","Status");
fputcsv($file, $column_headers);

$btnid = $_GET['btnid'];
$today = date("Y-m-d");
$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$aps_no = $_GET['aps_no'];
$tend_no = $_GET['account_no'];
$emp_name =  $_GET['emp_name'];
$state = $_GET['state'];
$orgnisation =  $_GET['orgnisation'];
$dept = $_GET['dept'];
$amnt = $_GET['amnt'];

if($date1 != '' && $date2 != ''){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(`apspreprd_dt`) BETWEEN '$date1' AND '$date2' ";
}else if($date1){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $dates .="  AND DATE(`apspreprd_dt`) = '$date1' ";
}else if($date2){
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(`return_dt`) = '$date2' ";
}else{
    $dates = "";
}

$search .= " AND  `id` LIKE '%$aps_no%'  AND `aps_tender_no` LIKE '%$tend_no%' AND `created_by` LIKE '%$emp_name%' AND `state_aps` LIKE '%$state%' AND `orgnstion` LIKE '%$orgnisation%' AND `dept_aps` LIKE '%$dept%' AND `aps_amnt` LIKE '%$amnt%' ";



$tdatel= date('Y-m-d');
if($btnid == 'live' || $btnid == ''){  
    $status2="Live";  
    $result = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `status`='1'  AND `return_dt` >= '$tdatel'  $search $dates ORDER BY `id` DESC");    
}else if($btnid == 'closed'){
    $status2="Closed";
    $result = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `status`='1' and `return_dt` < '$tdatel' $search $dates ORDER BY `id` DESC");
}


$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $orgn= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
    $fetchorgn = mysqli_fetch_object($orgn);
    if($fetchorgn != ""){
        $orgn_name = $fetchorgn->organisation;
        
    }else{
        $orgn_name = "NOT AVAILABLE";
    }
    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->aps_tender_no'");
    $fetchtend = mysqli_fetch_object($tend);
    if($fetchtend != ""){
        $tend_name = $fetchtend->tndrnum;
        
    }else{
        $tend_name = "NOT AVAILABLE";
    }

    $state= mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `id`='$fetch->state_aps'");
    $fetchstate = mysqli_fetch_object($state);
    if($fetchstate != ""){
        $state_name = $fetchstate->sname;
        
    }else{
        $state_name = "NOT AVAILABLE";
    }
    $dept= mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$fetch->dept_aps'");
    $fetchdept = mysqli_fetch_object($dept);
    if($fetchdept != ""){
        $dept_name = $fetchdept->department;
        
    }else{
        $dept_name = "NOT AVAILABLE";
    }

    $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
    $fetchemp = mysqli_fetch_object($sqlrby);
    $rname = $fetchemp->fullname;

    $slctapnd = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$fetch->id'");
    $count_aps = mysqli_num_rows($slctapnd);
    if ($count_aps > 0) {
        while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
            
            if($fetchbgap->secrytpe =='FD'){
                $getdpr = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetchbgap->docno_emd'");
                $getnmdprts = mysqli_fetch_object($getdpr);
                $accno = $getnmdprts->fd_no;
                $usedammount = $fetchbgap->fdamt_usdg;
            }elseif($fetchbgap->secrytpe =='BG'){
                $getdpr = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$fetchbgap->docno_emd'");
                $getnmdprts = mysqli_fetch_object($getdpr);
                $accno = $getnmdprts->bgdoc_no;
                $usedammount = $fetchbgap->amtfd_emd;
            }elseif($fetchbgap->secrytpe =='DD'){
                $getdpr = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetchbgap->docno_emd'");
                $getnmdprts = mysqli_fetch_object($getdpr);
                $accno = $getnmdprts->dd_no;
                $usedammount = $fetchbgap->amtfd_emd;
            }elseif($fetchbgap->secrytpe =='TD' || $fetchbgap->secrytpe =='TC' || $fetchbgap->secrytpe =='RTGS' || $fetchbgap->secrytpe =='Others'){
                $accno = $fetchbgap->docno_emd;
                $usedammount = $fetchbgap->amtfd_emd;
            }
            $secrytpe = $fetchbgap->secrytpe;
       }
    }

    if($fetch->status == 0){
        $status = "Closed";
    } 
    else if($fetch->status == 0){ 
        $status = "Encashed";
    }else if($fetch->status == 2){
        $status = "Live";
    }

    $slno =  $i;
    
    $apsno = "APS$fetch->id";
    $amnt = $fetch->aps_amnt;
    $pdate = $fetch->apspreprd_dt;
    $rdate = $fetch->return_dt;
    
     
     
     
    
  $chst= $status2;
  $data = array($slno,$apsno,$orgn_name,$tend_name,$state_name,$dept_name,$amnt,$pdate,$rdate,$rname,$secrytpe,$accno,$ammount,$usedammount,$chst);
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
