<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
$filename="pendingpayment_report_excel".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";
 $lineData = array("#","Request Number","Request By","Request Date","Request Amount","Amount Type","Party Name","Project","Sub Project","STG-1 APV DATE","Approver","Delay","STG-2 APV DATE","Approver","Delay","STG-3 APV DATE","Approver","Delay","STG-4 APV DATE","Approver","Delay","STG-5 APV DATE","Approver","Delay","Final Stage APV DATE","Delay","Payment Status","Final APV AMT");

fputcsv($file,$lineData);


		$whrcon=""; 
			if ($_GET['from_date'] && $_GET['to_date']) {
				$date1 = date("Y-m-d", strtotime($_GET['from_date']));
				$date2 = date("Y-m-d", strtotime($_GET['to_date']));
				$whrcon .="  AND DATE(x.`payreq_dt`) BETWEEN '$date1' AND '$date2' ";
				}
				if ($_GET['hiddt']) {
				$hiddt = $_GET['hiddt'];
				}else{
				$hiddt = " ";
				}
    		$paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
			  if($_GET['hiddt']!=''){

			  $sql = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_rent` y WHERE $paystat AND x.`request_for`='Rent' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ".$whrcon." ORDER BY x.`id` ASC";
			}else{
			  $sql = "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_rent` y WHERE $paystat AND x.`request_for`='Rent' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND y.`empnm`='43' ORDER BY x.`id` ASC";
			}

	$res2 = mysqli_query($con, $sql);
	if (mysqli_num_rows($res2) > 0) {
	$i=1;      
	while ($row = mysqli_fetch_object($res2)) {   
 	if ($row->is_multiple_prnum == 0) {
    $a = $row->pr_num;
  }
  else {
    $prnums = explode('#', $row->pr_num);
    foreach ($prnums as $key => $value) {
      $a = $value;
    }
  }
  $rbid = $row->payreq_by_id;
  $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$rbid'");
  $empnm = mysqli_fetch_object($empqr);
  $b = $empnm->fullname;
  $c = $row->payreq_dt;
  $d = $row->payreq_amt;
  $e = $row->amt_type;
  $partynm = $row->party_name;
  if ($row->request_for == "Supplier") {
    $getsuplr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id`='$partynm'");
    $suplrnm = mysqli_fetch_object($getsuplr);
    $f = $suplrnm->supplier_name;
  }
	$projectdtls = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier` WHERE `payreq_id`='".$row->pay_request_id."'");
	$project = mysqli_fetch_object($projectdtls);
	$projectid =  $project->prjctnm;
	$projectdetails = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='".$projectid."'");
	$projectnam = mysqli_fetch_object($projectdetails);
	$g = $projectnam->pname;
	$h = "Not availabale";
	$rqstid = $row->pay_request_id;
	$msgqr = mysqli_query($con, "SELECT id FROM `fin_payreq_aprvl_msg` WHERE `payreqid`='$rqstid'");
	$apprvidss = array();
	while ($approvaldet=mysqli_fetch_array($msgqr)){
	$apprvidss[] = $approvaldet['id'];
	}
	$getapprvdt = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' AND  x.`id`='".$apprvidss[0]."'");
  $getmsg = mysqli_fetch_object($getapprvdt);
  $firstdt = $getmsg->created_on;
 	$i = $newdate = date('Y:m:d', strtotime($firstdt));
 	$j = $getmsg->fullname;
 	$newfdate = date('Y-m-d', strtotime($firstdt));
	$newsdate = date('Y-m-d', strtotime($row->payreq_dt));
	$days1 = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
	$k = $days1;
	$getapprvdt = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' AND  x.`id`='".$apprvidss[1]."'");
	$getmsg = mysqli_fetch_object($getapprvdt);
	$secdt = $getmsg->created_on;
	$l = $newdate = date('Y:m:d', strtotime($secdt));
 	$m = $getmsg->fullname;
	$newfdate = date('Y-m-d', strtotime($firstdt));
	$newsdate = date('Y-m-d', strtotime($secdt));
	$days2 = (strtotime($newsdate) - strtotime($newfdate)) / (60 * 60 * 24);
	$n = $days2;
	$getapprvdt = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid' AND  x.`id`='".$apprvidss[2]."'");
	$getmsg = mysqli_fetch_object($getapprvdt);
	$thirddt = $getmsg->created_on;
	$o = $newdate = date('Y:m:d', strtotime($thirddt));
 	$p = $getmsg->fullname;
	$newsdate = date('Y-m-d', strtotime($secdt));
	$newtdate = date('Y-m-d', strtotime($thirddt));
	$days3 = (strtotime($newtdate) - strtotime($newsdate)) / (60 * 60 * 24);
	$q = $days3;
	$r = "NA";
	$s = "NA";
	$t = "NA";
	$u = "NA";
	$v = "NA";
	$w = "NA";
	$x = "NA";
	$newtdate = date('Y-m-d', strtotime($thirddt));
	$todatdt = date("Y-m-d");
	$days = (strtotime($todatdt) - strtotime($newtdate)) / (60 * 60 * 24);
	$y = $days;
	$z = "Pending";
	$za = $row->payreq_amt;

	$lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$i,$j,$k,$l,$m,$n,$o,$p,$q,$r,$s,$t,$u,$v,$w,$x,$y,$z,$za);

	fputcsv($file,$lineData); 
	$i++; } }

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

