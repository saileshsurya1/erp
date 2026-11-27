<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['smtdown_treport'])){
$filename = "EmployeeLedgerOverall.csv";
$file = fopen($filename,"w");
$lineData = array(" ");
fputcsv($file,$lineData);
$lineData = array(" ","","Employee","Overall"," Ledger ");
fputcsv($file,$lineData);
  $todaydate = date("Y-m-d");
  $prsntdate=$todaydate;
  $whr = "";
  $xwhr = "";
  $prvwhr = "";
if( isset($_POST['org'])){
  $org = $_POST['org'];
  $whr.=  " AND org = '$org'";
  $xwhr.=" AND x.org = '$org'";
  $prvwhr .= " AND org = '$org'";
$sqlamount=mysqli_query($con,"SELECT organisation FROM `prj_organisation` where id='$org'");
  $fch=mysqli_fetch_object($sqlamount);
  $organisation=$fch->organisation;
  $lineData = array(" ");
  fputcsv($file,$lineData);
  $lineData = array(" Organisation","$organisation");
  fputcsv($file,$lineData);
}
$sbx="";
if( isset($_POST['srchbx']))  //search box
{
  $srchbx = $_POST['srchbx'];
  $sbx.=" AND fullname like '%$srchbx%' ";
  $lineData = array("");
  fputcsv($file,$lineData);
  $lineData = array(" Searched For the term ","$srchbx");
  fputcsv($file,$lineData);
}
if(isset($_POST['fdt']) && isset($_POST['tdt']))  // DATE Search ######
{
  $fdt = $_POST['fdt'];
  $tdt = $_POST['tdt'];
  if($fdt !== "" && $tdt !== ""){
    $whr .= " AND `dt` >= '" . $fdt . "' AND `dt` <= '" . $tdt . "'";
    $xwhr .= " AND x.`dt` >= '" . $fdt . "' AND x.`dt` <= '" . $tdt . "'";
    $prvwhr .= " AND `dt` < '" . $fdt .  "'";
    $prsntdate=$fdt;
    $lineData = array(" ");
    fputcsv($file,$lineData);
    $lineData = array(" Dated From  ",$fdt," to ",$tdt);
    fputcsv($file,$lineData);
  }
}else{
  $todaydate = date("Y-m-d");
  $firstdate = date('Y-m-01');
  $whr .= " AND `dt` >= '".$firstdate . "' AND `dt` <= '" .$todaydate."'";
  $xwhr .= " AND x.`dt` >= '".$firstdate . "' AND x.`dt` <= '".$todaydate."'"; 
  $prvwhr .= " AND `dt` < '".$firstdate ."'";
  $lineData = array("");
  fputcsv($file,$lineData);
  $lineData = array(" Dated From  ",$firstdate," to ",$todaydate);
  fputcsv($file,$lineData);
}
$ttlcredit=0;
$ttldebit=0;
$bal=0;
$ttlbal=0;
$lineData = array(" ");
fputcsv($file,$lineData);
$lineData = array("Sl No.","Employees Name","Employees Code","Opening Balance","Debit","Credit","Balance");
fputcsv($file,$lineData);
  $sql = mysqli_query($con,"SELECT * FROM `mstr_emp` where status='1' ".$sbx." order by fullname");
  $total_results = mysqli_num_rows($sql);
  $i=1;
  while($fetch=mysqli_fetch_object($sql))
  {  
$slno=$i;  $i++;  //slno
$fullname=$fetch->fullname;
$empcode=mysqli_query($con,"SELECT emp_cre_id from hr_assign_department WHERE empname_id ='$fetch->id' and status='1'");   //Employee Code
$rows=mysqli_num_rows($empcode);
if($rows>0){
  $empcode=mysqli_fetch_object($empcode);
  $empcode=$empcode->emp_cre_id;
}else{
  $empcode="NA";
}
$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_employee_ledger` where empname='$fetch->id' and amnttyp='credit'  ".$prvwhr." ORDER BY `id` DESC");
$fch=mysqli_fetch_object($sqlamount);
  if($fch->sumamount!=''){
    $prvsttlcredit=$fch->sumamount;
  }else{
    $prvsttlcredit=0;
  }
$prvsdebit=0;  //credit before date
$ext=mysqli_query($con,"SELECT * from fin_opening_balance where seltypname='$fetch->id'"); //initial opening
if(mysqli_num_rows($ext)>0){
  $dta=mysqli_fetch_object($ext);
  $amount=$dta->opnbalamt;
}else{
  $amount=0;
} 
$openingamount=$amount+$prvsttlcredit-$prvsdebit; 
$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_employee_ledger` where empname='$fetch->id' and amnttyp='credit'  ".$whr." ORDER BY `id` DESC");  //total credit
$rows=mysqli_num_rows($sqlamount);
$singlecredit=0;
$dataamount=mysqli_fetch_object($sqlamount);
$fch=mysqli_fetch_object($sqlamount);
  if($dataamount->sumamount!=''){
    $singlecredit=$dataamount->sumamount;
  }else{
    $singlecredit=0;
  }
$singledebit=0;  
$bal=$openingamount-$singledebit+$singlecredit;  //balance  //initial balance to for particular Employee
$ttlbal=$ttlbal+$bal; //sum of balance of all Emloyee
$lineData = array($slno,$fullname,$empcode,$openingamount,$singledebit,$singlecredit,$bal);
fputcsv($file,$lineData);
$ttldebit=$ttldebit+$singledebit; //total debit
$ttlcredit=$ttlcredit+$singlecredit;
}
$lineData = array("","","","Total = ",$ttldebit,$ttlcredit,$ttlbal);
fputcsv($file,$lineData);
fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 
readfile($filename);
exit();
}
?>