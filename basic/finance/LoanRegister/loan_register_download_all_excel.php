<?php
require_once('../../config.php');


$filename = 'register_loan_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Slno","Organisation Name","Reff No","Category","Loan Type","Institution Type","Institution Name","Institution Location","Loan Acc No","Amount Recieved","Sanction Date","Loan Amount","Deduction","Processing Fee","Insurance","Refund","Other Amount","Tenure(In Year)","EMI Type","No. of EMI","EMI Start Date","EMI End Date","Interest Rate(%)","EMI Amount","EMI Pay Account","Pay Mode","Created By","Loan Status");
fputcsv($file, $column_headers);

$btnid = $_GET['btnid'];
$today = date("Y-m-d");
$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$loan_acc_no = $_GET['loan_acc_no'];
$reff_no = $_GET['reff_no'];
$emp_name =  $_GET['emp_name'];
$loan_type = $_GET['loan_type'];
$orgnisation =  $_GET['orgnisation'];
$institution_type = $_GET['institution_type'];
$institution_name = $_GET['institution_name'];
$sancdate = $_GET['sancdate'];
$loanamnt = $_GET['loanamnt'];
$intrst = $_GET['intrst'];
$emi = $_GET['emi'];
$emi_amt = $_GET['emi_amt'];
$altbsurch = $_GET['altbsurch'];

if($date1 != '' && $date2 != ''){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(y.`emi_startdate`) BETWEEN '$date1' AND '$date2' ";
}else if($date1){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $dates .="  AND DATE(y.`emi_startdate`) = '$date1' ";
}else if($date2){
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(x.`emi_enddate`) = '$date2' ";
}else{
    $dates = "";
}

$search .= " AND  x.`reffno` LIKE '%$reff_no%'  AND x.`loan_accntno` LIKE '%$loan_acc_no%' AND x.`userid` LIKE '%$emp_name%' AND x.`loan_type` LIKE '%$loan_type%' AND x.`orgid` LIKE '%$orgnisation%'  AND x.`inst_type` LIKE '%$institution_type%'  AND x.`bankname` LIKE '%$institution_name%'  AND x.`sancdate` LIKE '%$sancdate%'  AND x.`loanamnt` LIKE '%$loanamnt%' AND y.`intrst_rate` LIKE '%$intrst%' AND y.`noofemi` LIKE '%$emi%' AND y.`emi_amount`  LIKE '%$emi_amt%'  ";

$search_2 .= " AND  (x.`reffno` LIKE '%$altbsurch%'  OR x.`sancdate` LIKE '%$altbsurch%' OR o.`organisation` LIKE '%$altbsurch%' OR x.`inst_type` LIKE '%$altbsurch%' OR y.`emi_amount` LIKE '%$altbsurch%' OR x.`loan_accntno` LIKE '%$altbsurch%'  OR x.`loanamnt` LIKE '%$altbsurch%' OR x.`loan_type` LIKE '%$altbsurch%' OR y.`intrst_rate` LIKE '%$altbsurch%' OR m.`fullname` LIKE '%$altbsurch%') ";
// CONDITION
//for normal

if($btnid == 'live' || $btnid == ''){  
    $status2="Live";  
    $result = mysqli_query($con, "SELECT x.*, y.* FROM fin_loan_master x, fin_loan_emi_details y,prj_organisation o , mstr_emp m WHERE x.reffno=y.flmreffno AND x.approvalstatus='2' AND x.status='1' AND y.status='1'AND x.orgid = o.id AND x.userid = m.id AND y.`emi_enddate` > NOW() $search $dates  $search_2  ORDER BY x.`id` DESC");    
}else if($btnid == 'closed'){
    $status2="Closed";
    $result = mysqli_query($con, "SELECT x.*, y.* FROM fin_loan_master x, fin_loan_emi_details y ,prj_organisation o , mstr_emp m WHERE x.reffno=y.flmreffno AND x.approvalstatus='2' AND x.status='1' AND y.status='1'  AND x.orgid = o.id AND x.userid = m.id AND y.`emi_enddate` < NOW()  $search $dates  $search_2 ORDER BY x.`id` DESC");
}



$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->userid'");
    $fetchemp = mysqli_fetch_object($sqlrby);
    $name = $fetchemp->fullname;

    $orgn= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgid' AND `status` = '1' ");
    $fetchorgn = mysqli_fetch_object($orgn);
    if($fetchorgn != ""){
        $orgn_name = $fetchorgn->organisation;
        
    }else{
        $orgn_name = "NOT AVAILABLE";
    }

     $insttype = $fetch->inst_type;
    
    if($insttype=='BANK'){
        $sql = mysqli_query($con,"SELECT bankname FROM fin_bankname WHERE status='1' AND id='$fetch->bankname'");
        $instName = mysqli_fetch_object($sql);
        $bname = $instName->bankname;   
        $bloc =  $fetch->banklocation;
    }
    
    if($insttype=='NBFC'){
        $sql = mysqli_query($con,"SELECT nbfcname FROM fin_nbfc WHERE status='1' AND id='$fetch->nbfcname'");
        $instName = mysqli_fetch_object($sql);
        $bname = $instName->nbfcname; 
        $bloc =  $fetch->nbfclocation;
    }

    $pay_accnt = $fetch->emi_pay_accnt;
    if($pay_accnt){
        $sql_acc = mysqli_query($con,"SELECT id, bnkname, branch, accnum FROM fin_bank WHERE id='$pay_accnt'");
        $acc_Name = mysqli_fetch_object($sql_acc);
        $bankname = $acc_Name->bnkname;
        $branchname = $acc_Name->branch;
        $accntnum = $acc_Name->accnum;
        $bankDetails = $bankname.'-'.$branchname.'-'.$accntnum;
    }


    if($btnid == "live"){
        $status = "Live";
    }else if($btnid == "closed"){
        $status = "Closed";
    }else{
        $status = "Live";
    }
    
    $noRec = "--";
    


    $slno =  $i;
    $organ = $orgn_name;
    $reff = $fetch->reffno;
    $category = $fetch->loan_category;
    $i_type = $fetch->loan_type;
    $i_name = $fetch->inst_type;
    $bname;
    $bloc;
    $l_accno = "'".$fetch->loan_accntno."'";
    $rcv_amnt = $fetch->rcvamnt;
    $sanc_dt = $fetch->sancdate;
    $l_amt = $fetch->loanamnt;
    $d_amt = $fetch->deductionamnt;
    $p_fee = $fetch->processfee;
    $lns_amt = $fetch->insrncamnt;
    $rfnd_amt = $fetch->refundamnt;
    $othr_amt = $fetch->otheramnt;
    $tenure = $fetch->tenure;
    $emi_type = $fetch->emi_type;
    $no_emi = $fetch->noofemi;
    $sdate = $fetch->emi_startdate;
    $edate = $fetch->emi_enddate;
    $i_rate = $fetch->intrst_rate ;
    $emi_amnt = $fetch->emi_amount;
    $bankDetails;
    $pay_mode = $fetch->emi_paymode;
    $name;
    $status;

    



  $data = array($slno,$organ,$reff,$category,$i_type,$i_name,$bname,$bloc,$l_accno,$rcv_amnt,$sanc_dt,$l_amt,$d_amt,$p_fee,$lns_amt,$rfnd_amt,$othr_amt,$tenure,$emi_type,$no_emi,$sdate,$edate,$i_rate,$emi_amnt,$bankDetails,$pay_mode,$name,$status);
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



