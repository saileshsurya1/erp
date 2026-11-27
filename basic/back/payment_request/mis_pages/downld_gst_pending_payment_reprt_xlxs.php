<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
$filename="pendingpayment_report_excel".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";
 $lineData = array("#","Request Number","Request By","Request Date","Request Amount","Amount Type","Party Name","Project","Sub Project","STG-1 APV DATE","Delay","STG-2 APV DATE","STG-2 APV DATE","STG-3 APV DATE","Delay","STG-4 APV DATE","Delay","STG-5 APV DATE","Delay","Final Stage APV DATE","Delay","Payment Status","Final APV AMT");

fputcsv($file,$lineData);

function getMenuById($con,$menuurl){//get menu id from url
  $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$menuurl."'");
  $getmenid = mysqli_fetch_object($getmenuid);
  $menuid = $getmenid->id;
  return $menuid;
}
if ($_GET['tab']=="Supplier") {
$whrcon=""; 
	if ($_GET['req_number']) {
	  $req_number = $_GET['req_number'];
	  $whrcon .=" AND x.pr_num LIKE '%".$req_number."%' ";
	}
	if ($_GET['party_name']) {
	  $party_name = $_GET['party_name'];
	  $whrcon .=" AND x.party_name='".$party_name."' ";
	}
	if ($_GET['prjctnm']) {
	  $prjctnm = $_GET['prjctnm'];
	  $whrcon .=" AND x.sub_prj='".$prjctnm."' ";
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
	  $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
	}else{
		if($_GET['hiddt']!=''){
	  	$sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ".$whrcon." ORDER BY x.`id` Desc";
		}else{
			$sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Supplier'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
		}
	}

	$res2 = mysqli_query($con, $sql2);
	if (mysqli_num_rows($res2) > 0 && mysqli_num_rows($res) > 0) {
	  $i = 1;
    
   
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
	$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[0]."'");
  $getmsg = mysqli_fetch_object($getapprvdt);
  $firstdt = $getmsg->created_on;
 	$i = $newdate = date('Y:m:d', strtotime($firstdt));
 	$newfdate = date('Y-m-d', strtotime($firstdt));
	$newsdate = date('Y-m-d', strtotime($row->payreq_dt));
	$days1 = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
	$j = $days1;
	$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[1]."'");
	$getmsg = mysqli_fetch_object($getapprvdt);
	$secdt = $getmsg->created_on;
	$k = $newdate = date('Y:m:d', strtotime($secdt));
	$newfdate = date('Y-m-d', strtotime($firstdt));
	$newsdate = date('Y-m-d', strtotime($secdt));
	$days2 = (strtotime($newsdate) - strtotime($newfdate)) / (60 * 60 * 24);
	$l = $days2;
	$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[2]."'");
	$getmsg = mysqli_fetch_object($getapprvdt);
	$thirddt = $getmsg->created_on;
	$m = $newdate = date('Y:m:d', strtotime($thirddt));
	$newsdate = date('Y-m-d', strtotime($secdt));
	$newtdate = date('Y-m-d', strtotime($thirddt));
	$days3 = (strtotime($newtdate) - strtotime($newsdate)) / (60 * 60 * 24);
	$n = $days3;
	$o = "";
	$p = "";
	$q = "";
	$r = "";
	$s = "";
	$newtdate = date('Y-m-d', strtotime($thirddt));
	$todatdt = date("Y-m-d");
	$days = (strtotime($todatdt) - strtotime($newtdate)) / (60 * 60 * 24);
	$t = $days;
	$u = "Pending";
	$v = $row->payreq_amt;

	$lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$i,$j,$k,$l,$m,$n,$o,$p,$q,$r,$s,$t,$u,$v);

	fputcsv($file,$lineData); 
	$i++; } }
}
if ($_GET['tab']=="Vendor") {
$whrcon=""; 
	if ($_GET['req_number']) {
	  $req_number = $_GET['req_number'];
	  $whrcon .=" AND x.pr_num LIKE '%".$req_number."%' ";
	}
	if ($_GET['party_name']) {
	  $party_name = $_GET['party_name'];
	  $whrcon .=" AND x.party_name='".$party_name."' ";
	}
	if ($_GET['prjctnm']) {
	  $prjctnm = $_GET['prjctnm'];
	  $whrcon .=" AND x.sub_prj='".$prjctnm."' ";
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
    $url = 'finance/payapproval_vendor.php';
    $menuid = getMenuById($con,$url);
    $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '43'";
    $res = mysqli_query($con, $sql);
    $stage_details = mysqli_fetch_object($res);
    $stage_no = $stage_details->stage_no;
    if($stage_no != 0){
      $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` DESC";
    }else{
    	if($_GET['hiddt']!=''){
      $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ".$whrcon." ORDER BY x.`id` DESC";
			}else{
      $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE $paystat AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` DESC";
			}
    }

	$res2 = mysqli_query($con, $sql2);
	if (mysqli_num_rows($res2) > 0 && mysqli_num_rows($res) > 0) {
	  $i = 1;
    
   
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
	$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[0]."'");
  $getmsg = mysqli_fetch_object($getapprvdt);
  $firstdt = $getmsg->created_on;
 	$i = $newdate = date('Y:m:d', strtotime($firstdt));
 	$newfdate = date('Y-m-d', strtotime($firstdt));
	$newsdate = date('Y-m-d', strtotime($row->payreq_dt));
	$days1 = (strtotime($newfdate) - strtotime($newsdate)) / (60 * 60 * 24);
	$j = $days1;
	$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[1]."'");
	$getmsg = mysqli_fetch_object($getapprvdt);
	$secdt = $getmsg->created_on;
	$k = $newdate = date('Y:m:d', strtotime($secdt));
	$newfdate = date('Y-m-d', strtotime($firstdt));
	$newsdate = date('Y-m-d', strtotime($secdt));
	$days2 = (strtotime($newsdate) - strtotime($newfdate)) / (60 * 60 * 24);
	$l = $days2;
	$getapprvdt = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `id`='".$apprvidss[2]."'");
	$getmsg = mysqli_fetch_object($getapprvdt);
	$thirddt = $getmsg->created_on;
	$m = $newdate = date('Y:m:d', strtotime($thirddt));
	$newsdate = date('Y-m-d', strtotime($secdt));
	$newtdate = date('Y-m-d', strtotime($thirddt));
	$days3 = (strtotime($newtdate) - strtotime($newsdate)) / (60 * 60 * 24);
	$n = $days3;
	$o = "";
	$p = "";
	$q = "";
	$r = "";
	$s = "";
	$newtdate = date('Y-m-d', strtotime($thirddt));
	$todatdt = date("Y-m-d");
	$days = (strtotime($todatdt) - strtotime($newtdate)) / (60 * 60 * 24);
	$t = $days;
	$u = "Pending";
	$v = $row->payreq_amt;

	$lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,$i,$j,$k,$l,$m,$n,$o,$p,$q,$r,$s,$t,$u,$v);

	fputcsv($file,$lineData); 
	$i++; } }
}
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

