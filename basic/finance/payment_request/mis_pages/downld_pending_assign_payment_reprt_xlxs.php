<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
$filename="pendingpayment_report_excel".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";
 $lineData = array("#","Organisation Name","Account Name","Account Number","Bank Name","Branch Name","Upload By","Request For","PR No","Payee Name","Transaction Type","Credit","Debit","Upload Date","Transaction Date","Delay","STG-1 APV DATE","Approver","Delay");

fputcsv($file,$lineData);

$whrcon=""; 
	if ($_GET['req_for']) {
	$req_for = $_GET['req_for'];
	$whrcon .=" AND x.trnscto LIKE '%".$req_for."%' ";
	}
	if ($_GET['orgpdfrm']) {
	$orgpdfrm = $_GET['orgpdfrm'];
	$whrcon .=" AND x.orgnsn_name='".$orgpdfrm."' ";
	}
	if ($_GET['bnkaccnt']) {
	$bnkaccnt = $_GET['bnkaccnt'];
	$whrcon .=" AND z.bnkacc_id='".$bnkaccnt."' ";
	}
	if ($_GET['from_date'] && $_GET['to_date']) {
	$date1 = date("Y-m-d", strtotime($_GET['from_date']));
	$date2 = date("Y-m-d", strtotime($_GET['to_date']));
	$whrcon .="  AND DATE(y.`transac_dt`) BETWEEN '$date1' AND '$date2' ";
	}
	if ($_GET['hiddt']) {
	$hiddt = $_GET['hiddt'];
	}else{
	$hiddt = " ";
	}
	// $result = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ORDER BY y.`transac_dt` DESC");
	if($_GET['hiddt']!=''){
	$result = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ".$whrcon." ORDER BY y.`transac_dt` DESC");
	}else{
	$result = mysqli_query($con,"SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.* FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ORDER BY y.`transac_dt` DESC");
	}
	$res2 = mysqli_query($con, $result);
	$st=1;      
	while ($fetch = mysqli_fetch_object($result)) {   
 	$bankresult = mysqli_query($con,"SELECT * FROM `fin_bankaccount` x WHERE `id`= ".$fetch->bnkacc_id);
	$fetchbank = mysqli_fetch_object($bankresult);
	if ($fetchbank->acc_type=='1') 
	{
	$tablename = "fin_bank";
	}else if($fetchbank->acc_type=='2'){
	$tablename = "fin_work_capital";
	}
	$bnkqr = mysqli_query($con, "SELECT x.*, y.organisation FROM ".$tablename." x, `prj_organisation` y WHERE x.`orgname`=y.`id` AND x.`id`= '".$fetchbank->bnkname."'");
	$bankdetails = mysqli_fetch_object($bnkqr);
	$orgns=$bankdetails->organisation ? $bankdetails->organisation:'Not Available';
	$bnkname = $bankdetails->bnkname ? $bankdetails->bnkname:'Not Available';
	$branchname = $bankdetails->branch ? $bankdetails->branch:'Not Available';
	$accntname=$fetchbank->accnm ? $fetchbank->accnm:'Not Available';//account name
	$accntnumber=$fetchbank->accntnum ? $fetchbank->accntnum:'Not Available';//account name
	$empresult = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`= ".$fetch->upload_by);
	$empdetails=mysqli_fetch_object($empresult);

  $a = $orgns;
  $b = $accntname;
  $c = $accntnumber;
  $d = $bnkname;
  $e = $branchname;
	$f = $empdetails->fullname;
	$g = $fetch->trnscto;

	if ($fetch->pr_num!="") {
		$h = $fetch->pr_num;
	}else{
		$h = "NA";
	}
	
	$i = $fetch->payee_name;

		$j = $fetch->transac_type;
	if($fetch->transac_type == 'Credit'){ 
		$k = $fetch->transac_amt;
	}else{
		$k = '0.00' ;
	}
	if($fetch->transac_type == 'Debit'){
	 $l = $fetch->transac_amt;
	}else{
		$l = '0.00' ;
	}

	$m = $fetch->upload_dt;

	$n = $fetch->transac_dt;
	$uploaddt = date('Y-m-d', strtotime($fetch->upload_dt));
	$transcdt = date('Y-m-d', strtotime($fetch->transac_dt));
	$days = (strtotime($uploaddt) - strtotime($transcdt)) / (60 * 60 * 24);
	$o = $days;
	$p = $fetch->frst_apprv_date;
	$fetch->frst_apprv;
	$empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->frst_apprv'");
	$empnm = mysqli_fetch_object($empqr);
	$q = $empnm->fullname;
	$todatdt = date("Y-m-d");
	$newsdate = date('Y-m-d', strtotime($fetch->frst_apprv_date));
	$days = (strtotime($todatdt) - strtotime($newsdate)) / (60 * 60 * 24);
	$r = $days;

	$lineData = array($st,$a,$b,$c,$d,$e,$f,$g,$h,$i,$j,$k,$l,$m,$n,$o,$p,$q,$r);

	fputcsv($file,$lineData); 
	$st++; } 

	fclose($file);

	header("Content-Description: File Transfer");

	header("Content-Disposition: attachment; filename=".$filename);
	header("Content-Type: application/csv"); 
	header("Content-Type: text/html");
  if(isset($_GET['from_date']) && isset($_GET['to_date']) ) 
  {
    $a= "Displaying From Date : ($date1) To Date : ($date2) ";
  }else{
    $a= "No data to show";
  }
	$contents = "$a \t \n";
	echo $contents;
	readfile($filename); 
	unlink($filename);
exit();
?>

