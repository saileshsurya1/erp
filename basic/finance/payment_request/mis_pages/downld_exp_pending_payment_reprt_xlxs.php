<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
$filename="pendingpayment_report_excel".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";
 $lineData = array("#","Request Number","Request By","Request Date","Request Amount","Amount Type","Party Name","Project","Sub Project","STG-1 APV DATE","Approver","Delay","STG-2 APV DATE","Approver","Delay","STG-3 APV DATE","Approver","Delay","STG-4 APV DATE","Approver","Delay","STG-5 APV DATE","Approver","Delay","Final Stage APV DATE","Delay","Payment Status","Final APV AMT");

fputcsv($file,$lineData);

$whrcon=""; 
	if ($_GET['req_number']) {
	$req_number = $_GET['req_number'];
	$whrcon .=" AND x.req_no LIKE '%".$req_number."%' ";
	}
	if ($_GET['prjctnm']) {
	$prjctnm = $_GET['prjctnm'];
	$whrcon .=" AND x.project_id='".$prjctnm."' ";
	}
	if ($_GET['from_date'] && $_GET['to_date']) {
	$date1 = date("Y-m-d", strtotime($_GET['from_date']));
	$date2 = date("Y-m-d", strtotime($_GET['to_date']));
	$whrcon .=" AND DATE(x.`req_time`) BETWEEN '$date1' AND '$date2' ";
	}
	if ($_GET['hiddt']) {
	$hiddt = $_GET['hiddt'];
	}else{
	$hiddt = " ";
	}
	if($_GET['hiddt']!=''){
		$sql2 = "SELECT x.* FROM `exp_payment_request` x,`exp_pyrq_payaprv_emp` z WHERE (x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6') AND z.`pyrq_amtid`=x.`amt_range_id` AND x.`nxt_aprvl_stage`=z.`pyrq_stage` AND z.`pyrq_empnm`='43' ".$whrcon." ORDER BY x.`id` DESC";
	}else{
		$sql2 = "SELECT x.* FROM `exp_payment_request` x,`exp_pyrq_payaprv_emp` z WHERE (x.`is_approve_show`!='4' AND x.`is_approve_show`!='5' AND x.`is_approve_show`!='6') AND z.`pyrq_amtid`=x.`amt_range_id` AND x.`nxt_aprvl_stage`=z.`pyrq_stage` AND z.`pyrq_empnm`='43' ORDER BY x.`id` DESC";
	}
	$res = mysqli_query($con, $sql2);
	if (mysqli_num_rows($res) > 0) {
	$st=1;      
	while ($row = mysqli_fetch_object($res)) {

  	$a = $row->req_no;
  	$req_byid = $row->req_by;
	$empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$req_byid'");
	$empnm = mysqli_fetch_object($empqr);

	$req_bynm=$empnm->fullname; 
	$b = $req_bynm;
  	
	$c = $row->req_time;

	$d = $row->total_amount;
	$e = "Debit";
    $f =  "NA";
    $sqlprojnm=mysqli_query($con,"SELECT pname,id from `prj_project` where id=$row->project_id");
	$prjnm = mysqli_fetch_object($sqlprojnm);
	$g = $prjnm->pname; 
	$sqlsubprojnm=mysqli_query($con,"SELECT `spname` FROM `prj_subproject` WHERE `id`= $row->sub_project_id");
	$subprjnm = mysqli_fetch_object($sqlsubprojnm);
	$h =  $subprjnm->spname;
	$msgqr = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `exp_pyrq_aprvl_rcrd` x,`mstr_emp` y WHERE exp_pyrq_id='$row->id'  and x.`aprvr_id`=y.`id` order by x.`created_on`");
	$apprvidss = array();
	while ($approvaldet=mysqli_fetch_array($msgqr)){
	$apprvidss[] = $approvaldet['id'];
	}
	$sqlapprv=mysqli_query($con,"SELECT x.fullname,y.* from `mstr_emp` x, `exp_pyrq_aprvl_rcrd` y where x.id=y.aprvr_id and y.id='$apprvidss[0]'");
	$fetchqwerty=mysqli_fetch_object($sqlapprv);
	$firstdt = date('Y-m-d', strtotime($fetchqwerty->created_on));

	$sqlapprv1=mysqli_query($con,"SELECT x.fullname,y.* from `mstr_emp` x, `exp_pyrq_aprvl_rcrd` y where x.id=y.aprvr_id and y.id='$apprvidss[1]'");
	$fetchqwerty1=mysqli_fetch_object($sqlapprv1);
	$secnddt = date('Y-m-d', strtotime($fetchqwerty1->created_on));
	$i = $firstdt;
	$j = $fetchqwerty->fullname;
	$newfdate = date('Y-m-d', strtotime($firstdt));
	$newsdate = date('Y-m-d', strtotime($row->req_time));
	$days = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
	$k = $days;
	$l = $secnddt;
	$m = $fetchqwerty1->fullname;
	$newsdate = date('Y-m-d', strtotime($row->req_time));
	$days = (strtotime($secnddt) - strtotime($firstdt)) / (60 * 60 * 24);
	$n = $days;
	$o = "NA";
	$p = "NA";
	$q = "NA";
	$r = "NA";
	$s = "NA";
	$t = "NA";
	$u = "NA";
	$v = "NA";
	$w = "NA";
	$x = "NA";
	$newtdate = date('Y-m-d', strtotime($firstdt));
	$todatdt = date("Y-m-d");
	$days = (strtotime($todatdt) - strtotime($secnddt)) / (60 * 60 * 24);
	$y =  $days;
	$z = "Pending";
	$za = $row->total_amount;

	$lineData = array($st,$a,$b,$c,$d,$e,$f,$g,$h,$i,$j,$k,$l,$m,$n,$o,$p,$q,$r,$s,$t,$u,$v,$w,$x,$y,$z,$za);

	fputcsv($file,$lineData); 
	$st++; } }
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

