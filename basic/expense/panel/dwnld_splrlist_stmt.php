<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
// All Activity Details || Santosh
include_once("../../erp_reports/all_activity/function.php");
$module          = "Expense";
$sub_module      = "Expense Report";
$sub_sub_module  = "Supplier Statement";
$sub_sub_module2 = "Supplier Bill Entry Statement";
$sts_dtls        = "Excel Data";
$module_dtls     = "expense/panel/lclsplrstmt.php";
$ip_address      = $_SERVER['REMOTE_ADDR'];
$sessionid       = $_SESSION['ERP_SESS_ID'];
// End
if (isset($_POST['orgns'])) {

	$orgns = $_POST['orgns'];
	$ecsql = mysqli_query($con, "select organisation from `prj_organisation` where id ='$orgns'");
	$sbtpnmdta = mysqli_fetch_object($ecsql);
	$sbtpnmdta = $sbtpnmdta->organisation;
	$lineData = " Organisation Name = " . $sbtpnmdta;
}
$dtmn = '';
if (isset($_POST['fdt']) && isset($_POST['tdt'])) {
	$fdt = $_POST['fdt'];
	$tdt = $_POST['tdt'];
	$dtmn = "Supplier Bill Entry from dated " . $fdt . " to " . $tdt;
}
$tblhead = "Sl No " . "\t" . "Particular" . "\t" . "Amount";

$i = 1;
$totalcredit = 0;
$totalopening = 0;
$totalclosing = 0;
$totaldebit = 0;
$whr = "";
if (isset($_POST['fdt']) && isset($_POST['tdt'])) {
	$fdt = $_POST['fdt'];
	$tdt = $_POST['tdt'];
	$newdate = strtotime('+1 day', strtotime($tdt));
	$ndt = date('Y-m-j', $newdate);
	$whr .= "AND x.`rcdentrydate` >= '" . $fdt . "' AND x.`rcdentrydate` <= '" . $tdt . "' ";
}
if (isset($_POST['headname'])) {
	$headname = $_POST['headname'];
	$headsql = mysqli_query($con, "SELECT x.`suplr_comp_nm`, y.`companynm`, SUM(x.`total_amount`) AS amount  FROM `exp_suplr_bill_entry` x , `fin_local_supplier` y   WHERE  y.`id`=x.`suplr_comp_nm` AND x.`orgid`='$orgns'AND " . $whr . " y.`companynm` like '%$headname%' GROUP BY x.`suplr_comp_nm` order by x.id asc ");
} else {
	$headsql = mysqli_query($con, "SELECT x.`suplr_comp_nm`, y.`companynm`, SUM(x.`total_amount`) AS amount  FROM `exp_suplr_bill_entry` x , `fin_local_supplier` y  WHERE  y.`id`=x.`suplr_comp_nm` AND x.`orgid`='$orgns' " . $whr . " GROUP BY x.`suplr_comp_nm` order by x.id asc");
}
$rows = mysqli_num_rows($headsql);
$totalamount = 0;
$setData = '';
if ($rows > 0) {
	while ($data = mysqli_fetch_object($headsql)) {
		$slno = $i;
		$i++;
		$companynm = $data->companynm;
		$amount = $data->amount;
		$totalamount = $totalamount + $amount;

		$tbldt = $slno . "\t" . $companynm . "\t" . $amount . "\t";
		$setData .= trim($tbldt) . "\n";
	}
	$ttlamnt = " " . "\t" . " Total " . "\t" . $totalamount;
}

header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=splrliststmt.xls");
header("Pragma: no-cache");
header("Expires: 0");
 // All Activity Details || Santosh
  storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
  // End 
echo $lineData . "\n" . $dtmn . "\n" . ucwords($tblhead) . "\n" . $setData . $ttlamnt;
?>