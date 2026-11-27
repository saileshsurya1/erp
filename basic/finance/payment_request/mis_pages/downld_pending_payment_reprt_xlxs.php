<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
$filename="pendingpayment_report_excel".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";
 $lineData = array("Sl no","Request Number","Request By","Request Date","Request Amount","Amount Type","Party Name","Project","Sub Project","STG-1 APV DATE","Approver","Delay","STG-2 APV DATE","Approver","Delay","STG-3 APV DATE","Approver","Delay","STG-4 APV DATE","Approver","Delay","STG-5 APV DATE","Approver","Delay","Final Stage APV DATE","Delay","Payment Status","Final APV AMT");

fputcsv($file,$lineData);

function getMenuById($con,$menuurl){//get menu id from url
  $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$menuurl."'");
  $getmenid = mysqli_fetch_object($getmenuid);
  $menuid = $getmenid->id;
  return $menuid;
}
$whrcon=""; 
	if ($_GET['reqno']) {
	  $req_number = $_GET['reqno'];
	  $whrcon .=" AND x.pr_num LIKE '%".$req_number."%' ";
	}
	if ($_GET['partynm']) {
	  $party_name = $_GET['partynm'];
	  $whrcon .=" AND x.party_name='".$party_name."' ";
	}
	if ($_GET['prjctnm']) {
	$prjctnm = $_GET['prjctnm'];
	$whrcon .=" AND y.prjctnm='".$prjctnm."' ";
	}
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

	$paystat = "(x.`payreq_status`='0' OR x.`payreq_status`='2')";
	$url = 'finance/payapproval_supplier.php';
	$menuid = getMenuById($con,$url);
	$sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '43'";
	$res = mysqli_query($con, $sql);
	$stage_details = mysqli_fetch_object($res);
	$stage_no = $stage_details->stage_no;
	if($stage_no != 0){
	$sql2 = "SELECT x.*,y.`prjctnm` FROM `fin_all_pay_request` x JOIN `fin_payment_request_supplier` y ON y.`payreq_id`=x.`pay_request_id`WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
	}else{
	if($_GET['hiddt']!=''){
	$sql2 = "SELECT x.*,y.`prjctnm` FROM `fin_all_pay_request` x JOIN `fin_payment_request_supplier` y ON y.`payreq_id`=x.`pay_request_id` WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ".$whrcon." ORDER BY x.`id` Desc";
	}else{
	$sql2 = "SELECT x.*,y.`payreq_id`,y.`prjctnm` FROM `fin_all_pay_request` x JOIN `fin_payment_request_supplier` y ON y.`payreq_id`=x.`pay_request_id` WHERE $paystat AND x.`request_for`='Supplier' AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
	}
	}

	$res2 = mysqli_query($con, $sql2);
	if (mysqli_num_rows($res2) > 0 && mysqli_num_rows($res) > 0) {
	$st=1;      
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

