<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['smtdown_treport'])){
$filename = "EmployeeLedgerIndividual.csv";
$file = fopen($filename,"w");
$lineData = array("");
fputcsv($file,$lineData);
$lineData = array("","","My "," Expense "," Ledger ");
fputcsv($file,$lineData);
$todaydate = date("Y-m-d");
$prsntdate=$todaydate;
$whr = "";
$emplyid=$_POST['emplyid'];
if( isset($_POST['org'])){
$org = $_POST['org'];
$whr.= " AND org = '$org'";
$sqlamount=mysqli_query($con,"SELECT organisation FROM `prj_organisation` where id='$org'");
$fch=mysqli_fetch_object($sqlamount);
$organisation=$fch->organisation;
$lineData = array("");
fputcsv($file,$lineData);
$lineData = array(" Organisation","$organisation");
fputcsv($file,$lineData);
}
if (isset($_POST['fdt']) && isset($_POST['tdt']))  // DATE Search ###### 
{
$fdt = $_POST['fdt'];
$tdt = $_POST['tdt'];
if($fdt !== "" && $tdt !== ""){
$whr .= " AND `dt` >= '".$fdt."' AND `dt` <= '".$tdt."'";
$prsntdate=$fdt;
$lineData = array("");
fputcsv($file,$lineData);
$lineData = array("Dated ","From = ",$fdt," to ",$tdt);
fputcsv($file,$lineData);
}
}else{
$todaydate = date("Y-m-d");
$firstdate = date('Y-m-01');
$whr .= " AND `dt` >= '".$firstdate."' AND `dt` <= '".$todaydate."'";
$lineData = array("");
fputcsv($file,$lineData);
$lineData = array("Dated ","From = ",$firstdate," to ",$todaydate);
fputcsv($file,$lineData);
} 
$todaydate = date("Y-m-d");
$prsntdate=$todaydate;
$opblnce=0;  //opening balance start 
$spnrml="";
if( isset($_POST['fdt']) && isset($_POST['tdt']) ){
$spnrml.=" AND `dt` < '" . $fdt ."'";
}else{
$firstdate = date('Y-m-01');
$spnrml.=" AND `dt` < '" . $firstdate ."'";
}
if( isset($_POST['org'])){
$org = $_POST['org'];
$spnrml.=" AND org = '$org'";
}
$ext=mysqli_query($con,"SELECT * from fin_opening_balance where seltypname='$emplyid'"); //$emplyid'
if(mysqli_num_rows($ext)>0){
$dta=mysqli_fetch_object($ext);
$amount=$dta->opnbalamt;
}else{
$amount=0;
}
$opblnce=$opblnce+$amount;
$prdebt=0; //<!-- previous debit -->
$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_employee_ledger` where amnttyp='credit' AND empname='$emplyid'".$spnrml."");  //<!-- previous credit -->
$fch=mysqli_fetch_object($sqlamount);
$totlrslt = mysqli_num_rows($sqlamount);
if($fch->sumamount!=''){
  $prcrdt=$fch->sumamount;
}else{
  $prcrdt=0;
}
$openbal=$opblnce-$prdebt+$prcrdt;
$bal=$opblnce-$prdebt+$prcrdt;
$ttlcrdt=0;  //total credit
$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_employee_ledger` where amnttyp='credit' AND empname='$emplyid' ".$whr."");
$fch=mysqli_fetch_object($sqlamount);
if($fch->sumamount!=''){
$ttlcrdt=$fch->sumamount;
}else{
$ttlcrdt=0;
} 
$ttldbt=0; //total debit
$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_employee_ledger` where amnttyp='debit' AND empname='$emplyid' ".$whr."");
$fch=mysqli_fetch_object($sqlamount);
if($fch->sumamount!=''){
$ttldbt=$fch->sumamount;
}else{
$ttldbt=0;
} 
$ttlclsg=0; //total closing end
$ttlclsg=$openbal+$ttlcrdt-$ttldbt; 
$emplyid=$_POST['emplyid']; //emloyee name
$sql=mysqli_query($con,"SELECT * FROM mstr_emp where id='$emplyid'");
$data=mysqli_fetch_object($sql);
$empname=$data->fullname;
$ecsql=mysqli_query($con,"SELECT * FROM hr_assign_department WHERE empname_id =$emplyid");
$cnt=mysqli_num_rows($ecsql);  //Employee Code
if($cnt>0)
{
$ecdata=mysqli_fetch_object($ecsql);
$ecdata=$ecdata->emp_cre_id;
}else{
$ecdata="NA";
}  
$org=$_POST['org']; //organisation
$sqll = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE status='1' AND id='$org'");
$orgdt = mysqli_fetch_object($sqll);
$orgname=$orgdt->organisation;
$lineData = array("");
fputcsv($file,$lineData);
$lineData = array(" Organisation ","Employee Name ","Employee Code","Current Opening Balance","Total Credit","Total Debit","Balance");
fputcsv($file,$lineData);
$lineData = array("");
fputcsv($file,$lineData);
$lineData = array($orgname,$empname,$ecdata,$openbal,$ttlcrdt,$ttldbt,$ttlclsg);
fputcsv($file,$lineData);
$obdata=$bal;
$ttldebit=0;
$ttlcredit=0;
$lineData = array("");
fputcsv($file,$lineData);
$lineData = array("Sl No.","Date","Project","Particulars","Debit","Credit","Balance");
fputcsv($file,$lineData);
$sql = mysqli_query($con,"SELECT x.* , z.`subtypenm` , z.`col_nm` ,z.`lnkwith` ,b.`pname` from exp_employee_ledger x ,fin_grouping_subtype z,`prj_project` b  where x.`empname`='$emplyid' and z.`id`=x.`expense_reasons` and x.`projectnm`=b.`id`  " .$whr." order by x.`id` desc ");
$total_results = mysqli_num_rows($sql);
$i=1;
while($fetch=mysqli_fetch_object($sql))
{
$slno=$i;  $i++;  //slno
$dt=$fetch->dt;
$pname=$fetch->pname;
if($fetch->expense_reasons_subgroup==0){
$particular=$fetch->subtypenm;
}else{
$colmn=$fetch->col_nm;
$rsnsql=mysqli_query($con,"SELECT $colmn from $fetch->lnkwith where id='$fetch->expense_reasons_subgroup'");
$datarsn=mysqli_fetch_object($rsnsql);
$particular=$datarsn->$colmn;
} 
$debit=0;
if($fetch->amnttyp=="debit"){
$debit=$fetch->amount; 
}
$debit; 
$ttldebit=$ttldebit+$debit;  
$credit=0;
if($fetch->amnttyp=="credit"){
$credit=$fetch->amount;
}
$ttlcredit=$ttlcredit+$credit; 
$obdata=$obdata-$debit+$credit; 
$shob=number_format((float)$obdata, 2, '.', ''); 
$lineData = array($slno,$dt,$pname,$particular,$debit,$credit,$shob);
fputcsv($file,$lineData);
}
$lineData = array("","","","Total = ",$ttldebit,$ttlcredit,$obdata);
fputcsv($file,$lineData);
fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 
readfile($filename);
exit();
}
?>