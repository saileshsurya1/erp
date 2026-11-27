<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
// All Activity Details || Santosh
include_once("../../erp_reports/all_activity/function.php");
$module          = "Expense";
$sub_module      = "Expense Report";
$sub_sub_module  = "Head Statement";
$sub_sub_module2 = "Expense Head Statement";
$sts_dtls        = "Download List";
$module_dtls     = "expense/panel/exporghdstmt.php";
$ip_address      = $_SERVER['REMOTE_ADDR'];
$sessionid       = $_SESSION['ERP_SESS_ID'];
// End 
if (isset($_POST['smtdown_treport'])) {
  $filename = "EmployeeLedgerOverall.csv";
  $file = fopen($filename, "w");
  $lineData = array(" ");
  fputcsv($file, $lineData);
  $lineData = array(" ", "", "Expense", "Overall", "Head", "Ledger ");
  fputcsv($file, $lineData);
  $todaydate = date("Y-m-d");
  $prsntdate = $todaydate;
  $whr = "";
  $mainwhr = "";
  if (isset($_POST['org'])) {
    $org = $_POST['org'];
    $whr .=  " AND organisation = '$org'";
    $sqlamount = mysqli_query($con, "SELECT organisation FROM `prj_organisation` where id='$org'");
    $fch = mysqli_fetch_object($sqlamount);
    $organisation = $fch->organisation;
    $lineData = array(" ");
    fputcsv($file, $lineData);
    $lineData = array(" Organisation", "$organisation");
    fputcsv($file, $lineData);
  }
  if (isset($_POST['srchbx'])) {  //search box
    $srchbx = $_POST['srchbx'];
    $mainwhr .= " AND subtypenm like '%$srchbx%' ";
    $lineData = array(" ");
    fputcsv($file, $lineData);
    $lineData = array(" Searched For the term ", "$srchbx");
    fputcsv($file, $lineData);
  }
  if (isset($_POST['fdt']) && isset($_POST['tdt']))  // DATE Search ###### 
  {
    $fdt = $_POST['fdt'];
    $tdt = $_POST['tdt'];
    if ($fdt !== "" && $tdt !== "") {
      $whr .= " AND `dt` >= '" . $fdt . "' AND `dt` <= '" . $tdt . "'";
      $prsntdate = $fdt;
      $lineData = array(" ");
      fputcsv($file, $lineData);
      $lineData = array(" Dated From  ", $fdt, " to ", $tdt);
      fputcsv($file, $lineData);
    }
  } else {
    $todaydate = date("Y-m-d");
    $firstdate = date('Y-m-01');
    $whr .= " AND `dt` >= '" . $firstdate . "' AND `dt` <= '" . $todaydate . "'";
    $lineData = array("");
    fputcsv($file, $lineData);
    $lineData = array(" Dated From  ", $firstdate, " to ", $todaydate);
    fputcsv($file, $lineData);
  }
  $ttlcredit = 0;
  $ttldebit = 0;
  $bal = 0;
  $ttlbal = 0;
  $lineData = array("");
  fputcsv($file, $lineData);
  $lineData = array("Sl No.", "Particular", "Opening", "Debit", "Credit", "Closing");
  fputcsv($file, $lineData);
  $sql = mysqli_query($con, "SELECT * FROM fin_grouping_subtype WHERE status='1' " . $mainwhr . " ");
  $total_results = mysqli_num_rows($sql);
  $i = 1;
  while ($fetch = mysqli_fetch_object($sql)) {
    $slno = $i;
    $i++;
    $subtypenm = $fetch->subtypenm;
    $openbal = 0;
    $openfltr = "";
    if (isset($_POST['fdt']) && isset($_POST['tdt'])) {
      $fdt = $_POST['fdt'];
      $tdt = $_POST['tdt'];
      $openfltr .= " AND `dt`< '$fdt'";
    }
    if (isset($_POST['org'])) {
      $org = $_POST['org'];
      $openfltr .= " AND `organisation`='$org'";
    }
    $sqlamount = mysqli_query($con, "SELECT sum(amount) as sumamount FROM `exp_head_stmt` where expense_reasons='$fetch->id' and amnttyp='credit' " . $openfltr . " ");
    $rows = mysqli_num_rows($sqlamount);
    $prvscredit = 0;
    $dataamount = mysqli_fetch_object($sqlamount);
    if ($dataamount->sumamount != '') {
      $prvscredit = $dataamount->sumamount;
    }
    $prvsdebit = 0;
    $openbal = $openbal + $prvscredit - $prvsdebit;
    //debit
    $ext = mysqli_query($con, "SELECT sum(amount) AS sumamount FROM `exp_head_stmt` WHERE expense_reasons='$fetch->id' AND amnttyp='debit' " . $whr . "");
    $rows = mysqli_num_rows($ext);
    $singledebit = 0;
    if ($rows > 0) {
      $dataamount = mysqli_fetch_object($ext);
      if ($dataamount->sumamount != '') {
        $singledebit = $dataamount->sumamount;
      } else {
        $singledebit = 0;
      }
    }
    $sqlamount = mysqli_query($con, "SELECT sum(amount) as sumamount FROM `exp_head_stmt` where expense_reasons='$fetch->id' and amnttyp='credit' " . $whr . " ");  //credit
    $rows = mysqli_num_rows($sqlamount);
    $singlecredit = 0;
    if ($rows > 0) {
      $dataamount = mysqli_fetch_object($sqlamount);
      if ($dataamount->sumamount != '') {
        $singlecredit = $dataamount->sumamount;
      } else {
        $singlecredit = 0;
      }
    }
    $ttldebit = $ttldebit + $singledebit;  //total debit
    $ttlcredit = $ttlcredit + $singlecredit;  //total credit
    $singleclosing = $openbal + $singlecredit - $singledebit;  //single closing
    $lineData = array($slno, $subtypenm, $openbal, $singledebit, $singlecredit, $singleclosing);
    fputcsv($file, $lineData);
  }
  $lineData = array("", "", "Total = ", $ttldebit, $ttlcredit);
  fputcsv($file, $lineData);
  fclose($file);
  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=" . $filename);
  header("Content-Type: application/csv");
  readfile($filename);
  // All Activity Details || Santosh
  storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
  // End 
  exit();
}
?>