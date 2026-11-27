<?php
require_once('../../config.php');


$filename = 'all_register_cpbg.csv';
$file = fopen($filename, 'w');
$column_headers = array("Slno","CPBG NO","Organisation","Tender No.","State","Dept","CPBG Amount","P. Date","R. Date","Raised By","Security Type","Security No","Amount","Amount Used","Status");
fputcsv($file, $column_headers);

$btnid = $_GET['btnid'];
$today = date("Y-m-d");
$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$cpbg_no = $_GET['cpbg_no'];
$tend_no = $_GET['account_no'];
$emp_name =  $_GET['emp_name'];
$state = $_GET['state'];
$orgnisation =  $_GET['orgnisation'];
$dept = $_GET['dept'];
$amnt = $_GET['amnt'];

if($date1 != '' && $date2 != ''){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(`cpbgpreprd_dt`) BETWEEN '$date1' AND '$date2' ";
}else if($date1){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $dates .="  AND DATE(`cpbgpreprd_dt`) = '$date1' ";
}else if($date2){
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(`return_dt`) = '$date2' ";
}else{
    $dates = "";
}

$search .= " AND  `id` LIKE '%$cpbg_no%'  AND `cpbg_tender_no` LIKE '%$tend_no%' AND `created_by` LIKE '%$emp_name%' AND `state_cpbg` LIKE '%$state%' AND `orgnstion` LIKE '%$orgnisation%' AND `dept_cpbg` LIKE '%$dept%' AND `cpbg_amnt` LIKE '%$amnt%' ";
//$search_2 .= " AND  (`dd_no` LIKE '%$altbsurch%'  OR `dd_accntno` LIKE '%$altbsurch%' OR `dd_banknm` LIKE '%$altbsurch%' OR `ddexpr_date` LIKE '%$altbsurch%' OR `dd_date` LIKE '%$altbsurch%' OR `dd_amt` LIKE '%$altbsurch%'  OR `benfry_dd` LIKE '%$altbsurch%' OR `pbranch_dd` LIKE '%$altbsurch%') ";


$tdatel= date('Y-m-d');
if($btnid == 'live' || $btnid == ''){  
    $status2="Live";  
    $result = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `status`='2'  AND `return_dt` >= '$tdatel'  $search $dates ORDER BY `id` DESC");    
}else if($btnid == 'closed'){
    $status2="Closed";
    $result = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE ((`status`='2' and `return_dt` < '$tdatel') or ( `status`='3' or `status`='4' or `status`='5' or `status`='10')) $search $dates ORDER BY `id` DESC");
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
    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->cpbg_tender_no'");
    $fetchtend = mysqli_fetch_object($tend);
    if($fetchtend != ""){
        $tend_name = $fetchtend->tndrnum;
        
    }else{
        $tend_name = "NOT AVAILABLE";
    }

    $state= mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `id`='$fetch->state_cpbg'");
    $fetchstate = mysqli_fetch_object($state);
    if($fetchstate != ""){
        $state_name = $fetchstate->sname;
        
    }else{
        $state_name = "NOT AVAILABLE";
    }
    $dept= mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$fetch->dept_cpbg'");
    $fetchdept = mysqli_fetch_object($dept);
    if($fetchdept != ""){
        $dept_name = $fetchdept->department;
        
    }else{
        $dept_name = "NOT AVAILABLE";
    }

    $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
    $fetchemp = mysqli_fetch_object($sqlrby);
    $rname = $fetchemp->fullname;

    $slctapnd = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$fetch->id'");
    $count_cpbg = mysqli_num_rows($slctapnd);
    if ($count_cpbg > 0) {
        while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
            
            if($fetchbgap->secrytpe =='FD'){
                $getdpr = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetchbgap->docno_emd'");
                $getnmdprts = mysqli_fetch_object($getdpr);
                $accno = $getnmdprts->fd_no;
            }elseif($fetchbgap->secrytpe =='BG'){
                $getdpr = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$fetchbgap->docno_emd'");
                $getnmdprts = mysqli_fetch_object($getdpr);
                $accno = $getnmdprts->bgdoc_no;
            }elseif($fetchbgap->secrytpe =='DD'){
                $getdpr = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetchbgap->docno_emd'");
                $getnmdprts = mysqli_fetch_object($getdpr);
                $accno = $getnmdprts->dd_no;
            }elseif($fetchbgap->secrytpe =='EMD'){
                $getdpr = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$fetchbgap->docno_emd'");
                $getnmdprts = mysqli_fetch_object($getdpr);
                $accno = "EMD_".$getnmdprts->id;
            }elseif($fetchbgap->secrytpe =='TD' || $fetchbgap->secrytpe =='TC' || $fetchbgap->secrytpe =='RTGS' || $fetchbgap->secrytpe =='Others'){
                $accno = $fetchbgap->docno_emd;
            }
             $ammount = $fetchbgap->amtfd_emd;
             $secrytpe = $fetchbgap->secrytpe;
            if($fetchbgap->secrytpe =='Others'){
                $fdamt_usdg = $fetchbgap->amtfd_emd;
            }else{
                $fdamt_usdg = $fetchbgap->fdamt_usdg;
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
    
    $cpbgno = "CPBG$fetch->id";
    $amnt = $fetch->cpbg_amnt;
    $pdate = $fetch->cpbgpreprd_dt;
    $rdate = $fetch->return_dt;
    
     
     
     
    
  $chst= $status2;
  $data = array($slno,$cpbgno,$orgn_name,$tend_name,$state_name,$dept_name,$amnt,$pdate,$rdate,$rname,$secrytpe,$accno,$ammount,$fdamt_usdg,$chst);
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
