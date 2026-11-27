<?php
require_once('../../config.php');


$filename = 'all_register_bg.csv';
$file = fopen($filename, 'w');
$column_headers = array("Slno","Organisation","BG Date","Doc No.","Doc Date","BG Amount","Bank Name","Expiry Date","Issued","State","Prepared By","Dept","Purpose","Status","Final Approved Date","Final Approver Name","Used At");
fputcsv($file, $column_headers);

$btnid = $_GET['btnid'];
$today = date("Y-m-d");
$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$doc_no = $_GET['doc_no'];
$doc_dt = $_GET['doc_dt'];
$amnt = $_GET['amnt'];
$emp_name =  $_GET['emp_name'];
$bank_nm = $_GET['bank_nm'];
$expry = $_GET['expry'];
$isued = $_GET['isued'];
$state = $_GET['state'];
$dept = $_GET['dept'];
$orgnisation =  $_GET['orgnisation'];
$altbsurch = $_GET['altbsurch'];

if($date1 != '' && $date2 != ''){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND CAST(x.`bgpreprd_dt` AS DATE) >= '$date1' AND CAST(x.`bgexpr_dt` AS DATE) <= '$date2' ";
}else if($date1){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $dates .="  AND DATE(x.`bgpreprd_dt`) = '$date1' ";
}else if($date2){
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(x.`bgexpr_dt`) = '$date2' ";
}else{
    $dates = "";
}

$search .= " AND  x.`bgdoc_no` LIKE '%$doc_no%'  AND x.`bgd_dt` LIKE '%$doc_dt%' AND x.`created_by` LIKE '%$emp_name%' AND x.`bg_bnknm` LIKE '%$bank_nm%' AND x.`orgnstion` LIKE '%$orgnisation%' AND x.`bg_amnt` LIKE '%$amnt%' AND x.`bgexpr_dt` LIKE '%$expry%' AND x.`isuedto` LIKE '%$isued%' AND x.`state_bg` LIKE '%$state%' AND x.`dept_bg` LIKE '%$dept%' ";

$search_2 .= " AND  (x.`bgpreprd_dt` LIKE '%$altbsurch%'  OR x.`bgexpr_dt` LIKE '%$altbsurch%' OR x.`bgdoc_no` LIKE '%$altbsurch%' OR x.`bgd_dt` LIKE '%$altbsurch%' OR x.`bg_bnknm` LIKE '%$altbsurch%' OR x.`bg_amnt` LIKE '%$altbsurch%'  OR x.`isuedto` LIKE '%$altbsurch%' OR x.`dept_bg` LIKE '%$altbsurch%' OR o.`organisation` LIKE '%$altbsurch%' OR s.`sname` LIKE '%$altbsurch%' OR m.`fullname` LIKE '%$altbsurch%') ";
// CONDITION
//for normal

if($btnid == 'live' || $btnid == ''){  
    $status2="Live";  
    $result = mysqli_query($con, "SELECT x.* FROM fin_bgdtls x JOIN prj_organisation o ON x.orgnstion = o.id JOIN mstr_emp m ON x.created_by = m.id JOIN prj_state s ON x.state_bg = s.id WHERE (x.status = '1' AND x.bg_encashed != '5') AND x.bgexpr_dt > NOW()
     $search $dates  $search_2  ORDER BY x.`id` DESC");    
}else if($btnid == 'closed'){
    $status2="Closed";
    $result = mysqli_query($con, "SELECT x.* FROM fin_bgdtls x JOIN prj_organisation o ON x.orgnstion = o.id JOIN mstr_emp m ON x.created_by = m.id JOIN prj_state s ON x.state_bg = s.id WHERE (x.bg_encashed IN ('5','7','10') OR (NOW() >= x.bgexpr_dt AND x.status = '1')) $search $dates  $search_2 ORDER BY x.`id` DESC");
}



$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $orgn= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion' AND `status` = '1'");
    $fetchorgn = mysqli_fetch_object($orgn);
    if($fetchorgn != ""){
        $orgn_name = $fetchorgn->organisation;
        
    }else{
        $orgn_name = "NOT AVAILABLE";
    }
    
    $hstry_fd= mysqli_query($con, "SELECT  h.created_by as h_cby,h.created_on ,m.fullname as m_name FROM `fin_bg_enquiry_msgs` h INNER JOIN `mstr_emp` m ON h.`created_by` = m.`id`  WHERE h.`bg_id`='$fetch->id' AND h.`bg_status`='1' ");
    $fd_hstry = mysqli_fetch_object($hstry_fd);
    if($fd_hstry != ''){
        $update_Date = $fd_hstry->created_on;
        $newDate = date("Y-m-d", strtotime($update_Date));
        $final_apr_name = $fd_hstry->m_name;
    }else{
        $newDate = "Not Available";
        $final_apr_name ="Not Available";
    }

    $used_fd= mysqli_query($con, "SELECT  u.type,u.security_no FROM `fin_bg_useddetail` u  WHERE u.`bg_id`='$fetch->id' ");
    $demo = "";
    $total_usedfd = mysqli_num_rows($used_fd);
    if($total_usedfd > 0){
    while ($row = mysqli_fetch_assoc($used_fd)) {
        $used_at= $row["type"]; 
        $security= $row["security_no"]; 
         $demo .=$used_at.'-'.$security.',';
    }
    }else{
        $demo = "Not used";
    }
    
    $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
    $fetchemp = mysqli_fetch_object($sqlrby);

    $sqry= mysqli_query($con, "SELECT sname FROM `prj_state` WHERE `id`= '$fetch->state_bg'");         
    $fetchst = mysqli_fetch_object($sqry);

    $slno =  $i;
    
    $orgn_name = $orgn_name;
    $bgdate = $fetch->bgpreprd_dt;
    $doc_no = "'".$fetch->bgdoc_no."'";
    $doc_dt = $fetch->bgd_dt;
    $bg_amnt = $fetch->bg_amnt;
    $bgbaknm = $fetch->bg_bnknm;
    $bgexpdt = $fetch->bgexpr_dt;
    $issued = $fetch->isuedto;
    $state = $fetchst->sname;
    $fdby = $fetchemp->fullname;
    $dept = $fetch->dept_bg;
    $purpose = $fetch->purpose_bg;
    $chst= $status2;
    

  $data = array($slno,$orgn_name,$bgdate,$doc_no,$doc_dt,$bg_amnt,$bgbaknm,$bgexpdt,$issued,$state,$fdby,$dept,$purpose,$chst,$newDate,$final_apr_name,$demo);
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
