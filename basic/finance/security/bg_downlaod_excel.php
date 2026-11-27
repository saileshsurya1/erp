<?php
require_once('../../config.php');

$filename = 'bg.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Organisation","BG Date",  "Doc Number", "Amount", "Bank","Expiry", "Issued To", "State", "Prepared By","Dept.", "Status");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];
$sesid = $_GET['sesid'];
if (isset ($_GET['sesid'])){
    $sesid = $_GET['sesid'];
    $condition = "AND m.id = '$sesid'";
}else {
    $condition = "";
}



// CONDITION
  //for normal prj_state

if($tabid == '10'){    
    $result = mysqli_query($con, "SELECT b.* , m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname,s.id as sid, s.sname as sname 
    FROM fin_bgdtls as b INNER JOIN mstr_emp as m on b.created_by = m.id INNER JOIN prj_organisation as p on b.orgnstion = p.id INNER JOIN prj_state as s on 
    b.state_bg = s.id ORDER BY b.id DESC");
}
else if($tabid == '0'){
    if($sesid == '43'){
    $result = mysqli_query($con, "SELECT b.* , m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname,s.id as sid, s.sname as sname 
        FROM fin_bgdtls as b INNER JOIN mstr_emp as m on b.created_by = m.id INNER JOIN prj_organisation as p on b.orgnstion = p.id INNER JOIN prj_state as s on 
        b.state_bg = s.id where b.status = '1'");
    }else {
        $result = mysqli_query($con, "SELECT b.* , m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname,s.id as sid, s.sname as sname 
        FROM fin_bgdtls as b INNER JOIN mstr_emp as m on b.created_by = m.id INNER JOIN prj_organisation as p on b.orgnstion = p.id INNER JOIN prj_state as s on 
        b.state_bg = s.id  where b.status = '0'");
    }
}else if($tabid == '2'){
    $result = mysqli_query($con, "SELECT b.* , m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname,s.id as sid, s.sname as sname 
    FROM fin_bgdtls as b INNER JOIN mstr_emp as m on b.created_by = m.id INNER JOIN prj_organisation as p on b.orgnstion = p.id INNER JOIN prj_state as s on 
    b.state_bg = s.id  where b.status = '2'");
}else if($tabid == '6'){
    $result = mysqli_query($con, "SELECT b.* , m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname,s.id as sid, s.sname as sname 
    FROM fin_bgdtls as b INNER JOIN mstr_emp as m on b.created_by = m.id INNER JOIN prj_organisation as p on b.orgnstion = p.id INNER JOIN prj_state as s on 
    b.state_bg = s.id  where (b.status = '6' or b.status = '7') $condition");
}else if($tabid == '8'){
    $result = mysqli_query($con, "SELECT b.* , m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname,s.id as sid, s.sname as sname 
    FROM fin_bgdtls as b INNER JOIN mstr_emp as m on b.created_by = m.id INNER JOIN prj_organisation as p on b.orgnstion = p.id INNER JOIN prj_state as s on 
    b.state_bg = s.id  where (b.status = '8' or b.status = '9') $condition");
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

        $status ="First Stage (Approve)";

    }elseif ($fetch->status == 2) {

        $status ="Approved";

    }elseif ($fetch->status == 3) {

        $status = "Used";

    }elseif ($fetch->status == 4) {

        $status = "Return";

    }elseif ($fetch->status == 5) {

        $status = "Return";

    }elseif ($fetch->status == 6) {

        $status = "First Stage(Cancel)";

    }elseif ($fetch->status == 7) {

        $status ="Second Stage(Cancel)";

    }elseif ($fetch->status == 8) {

        $status = "First Stage (Recheck)";

    }elseif($fetch->status == 9){

        $status = "Second Stage(Recheck)";

    }elseif($fetch->status == 10){

        $status = "Cancel After Approval";

    }
    $data = array($i,"$fetch->pname",$fetch->bgpreprd_dt, $fetch->bgdoc_no, $fetch->bg_amnt, $fetch->bg_bnknm, $fetch->bgexpr_dt , $fetch->isuedto ,
     $fetch->sname, $fetch->mname,$fetch->dept_bg, $status);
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
