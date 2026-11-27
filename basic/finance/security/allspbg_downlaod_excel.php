<?php
require_once('../../config.php');
require_once('../../auth.php');


$filename = 'allspbg.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Organisation","Prepared By", "Prepared Date","Date","Amount", "Department","State", 
 "Return Date","Status");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];
$sesid = $_GET['sesid'];


// CONDITION
  //for normal

if($tabid == '10'){    
    $result = mysqli_query($con, "SELECT b.* , m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname,s.id as sid, s.sname as sname ,
    t.tndrnum as tndr , d.department as dept FROM fin_spbgdtls as b INNER JOIN mstr_emp as m on b.created_by = m.id 
    INNER JOIN prj_organisation as p on b.orgnstion = p.id INNER JOIN prj_state as s on b.state_spbg = s.id 
    INNER JOIN tend_searching as t on t.id = b.spbg_tender_no INNER JOIN tend_department as d ON d.id = b.spbg_dept ORDER BY b.id DESC");   
}
else if($tabid == '0'){
    if($sesid == '43'){
        $result = mysqli_query($con, "SELECT b.* , m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname,s.id as sid, s.sname as sname ,
        t.tndrnum as tndr , d.department as dept FROM fin_spbgdtls as b INNER JOIN mstr_emp as m on b.created_by = m.id 
        INNER JOIN prj_organisation as p on b.orgnstion = p.id INNER JOIN prj_state as s on b.state_spbg = s.id 
        INNER JOIN tend_searching as t on t.id = b.spbg_tender_no INNER JOIN tend_department as d ON d.id = b.spbg_dept where  b.status = '1' ");
    }else{
        $result = mysqli_query($con, "SELECT b.* , m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname,s.id as sid, s.sname as sname ,
        t.tndrnum as tndr , d.department as dept FROM fin_spbgdtls as b INNER JOIN mstr_emp as m on b.created_by = m.id 
        INNER JOIN prj_organisation as p on b.orgnstion = p.id INNER JOIN prj_state as s on b.state_spbg = s.id 
        INNER JOIN tend_searching as t on t.id = b.spbg_tender_no INNER JOIN tend_department as d ON d.id = b.spbg_dept where  b.status = '0' ");
    }
    
}else if($tabid == '2'){
    $result = mysqli_query($con, "SELECT b.* , m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname,s.id as sid, s.sname as sname ,
    t.tndrnum as tndr , d.department as dept FROM fin_spbgdtls as b INNER JOIN mstr_emp as m on b.created_by = m.id 
    INNER JOIN prj_organisation as p on b.orgnstion = p.id INNER JOIN prj_state as s on b.state_spbg = s.id 
    INNER JOIN tend_searching as t on t.id = b.spbg_tender_no INNER JOIN tend_department as d ON d.id = b.spbg_dept where  b.status = '2' ");
}else if($tabid == '6'){
    $result = mysqli_query($con, "SELECT b.* , m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname,s.id as sid, s.sname as sname ,
    t.tndrnum as tndr , d.department as dept FROM fin_spbgdtls as b INNER JOIN mstr_emp as m on b.created_by = m.id 
    INNER JOIN prj_organisation as p on b.orgnstion = p.id INNER JOIN prj_state as s on b.state_spbg = s.id 
    INNER JOIN tend_searching as t on t.id = b.spbg_tender_no INNER JOIN tend_department as d ON d.id = b.spbg_dept where   (b.status = '6' or b.status = '7')");
}else if($tabid == '8'){
    $result = mysqli_query($con, "SELECT b.* , m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname,s.id as sid, s.sname as sname ,
    t.tndrnum as tndr , d.department as dept FROM fin_spbgdtls as b INNER JOIN mstr_emp as m on b.created_by = m.id 
    INNER JOIN prj_organisation as p on b.orgnstion = p.id INNER JOIN prj_state as s on b.state_spbg = s.id 
    INNER JOIN tend_searching as t on t.id = b.spbg_tender_no INNER JOIN tend_department as d ON d.id = b.spbg_dept where  (b.status = '8' or b.status = '9')");
}



$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
    if($fetch->status == 0){
                                                                    
        $status = "Waiting For Approval";
    
    }elseif ($fetch->status == 1) {
    
        $status = "First Stage (Approve)";
    
    }elseif ($fetch->status == 2) {
    
        $status = "Approved";
    
    }elseif ($fetch->status == 3) {
    
        $status = "Used";
    
    }elseif ($fetch->status == 4) {
    
        $status = "Return";
    
    }elseif ($fetch->status == 5) {
    
        $status = "Encashed";
    
    }elseif ($fetch->status == 6) {
    
        $status = "First Stage(Cancel)";
    
    }elseif ($fetch->status == 7) {
    
        $status = "Second Stage(Cancel)";
    
    }elseif ($fetch->status == 8) {
    
        $status = "First Stage (Recheck)";
    
    }elseif($fetch->status == 9){
    
        $status = "Second Stage(Recheck)";
    
    }elseif($fetch->status == 10){
    
        $status = "Cancel After Approval";
    
    }
    if($fetch->return_dt != '0000-00-00'){$rtrndt = $fetch->return_dt;}else{$rtrndt = "Not Available";}
    $data = array($i,$fetch->pname, $fetch->mname,$fetch->created_on, $fetch->spbgd_dt, $fetch->spbg_amnt,$fetch->dept, $fetch->sname,$rtrndt,$status);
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
