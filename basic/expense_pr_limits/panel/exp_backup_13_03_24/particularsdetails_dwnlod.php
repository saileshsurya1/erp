<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['smtdown_treport'])){
$filename = "Particular head Statement.csv";
$file = fopen($filename,"w");
$lineData = array(" ");
fputcsv($file,$lineData);
$lineData = array(" ","","Particular ","Head","Ledger");
fputcsv($file,$lineData);
  $todaydate = date("Y-m-d");
  $prsntdate=$todaydate;
  $whr = "";
  $xwhr = "";
  if( isset($_POST['prid'])){
    $prid = $_POST['prid'];
  }
if( isset($_POST['org'])){
  $org = $_POST['org'];
  $whr.=  " AND organisation = '$org'";
  $xwhr.=" AND x.organisation = '$org'";
  $sqlamount=mysqli_query($con,"SELECT organisation FROM `prj_organisation` where id='$org'");
  $fch=mysqli_fetch_object($sqlamount);
  $organisation=$fch->organisation;
  $lineData = array(" ");
  fputcsv($file,$lineData);
  $lineData = array(" Organisation","$organisation");
  fputcsv($file,$lineData);
}
if( isset($_POST['srchbox'])){ //input search box
  $srchbox = $_POST['srchbox'];
  $xwhr.=" AND (y.`fullname` like '%$srchbox%' or b.`pname`  like '%$srchbox%' or c.`spname`  like '%$srchbox%') ";
$lineData = array(" ");
fputcsv($file,$lineData);
$lineData = array(" Searched For the term ","$srchbx");
fputcsv($file,$lineData);
}
if(isset($_POST['fdt']) && isset($_POST['tdt'])) // DATE Search ######
{
  $fdt = $_POST['fdt'];
  $tdt = $_POST['tdt'];
  if($fdt !== "" && $tdt !== "")
  {
    $whr .= " AND `dt` >= '" . $fdt . "' AND `dt` <= '" . $tdt . "'";
    $xwhr .= " AND x.`dt` >= '" . $fdt . "' AND x.`dt` <= '" . $tdt . "'";
    $prsntdate=$fdt;
  $lineData = array(" ");
  fputcsv($file,$lineData);
  $lineData = array(" Dated From  ",$fdt," to ",$tdt);
  fputcsv($file,$lineData); 
  }
}else{
  $todaydate = date("Y-m-d");
  $firstdate = date('Y-m-01');
  $whr .= " AND `dt` >= '".$firstdate."' AND `dt` <= '" .$todaydate."'";
  $xwhr .= " AND x.`dt` >= '".$firstdate . "' AND x.`dt` <= '".$todaydate."'"; 
  $lineData = array(" ");
  fputcsv($file,$lineData);
  $lineData = array(" Dated From  ",$firstdate," to ",$todaydate);
  fputcsv($file,$lineData); 
}
$clsg=0;  //closing start
$clsgfltr="";
if(isset($_POST['fdt']) && isset($_POST['tdt']))
{
  $fdt = $_POST['fdt'];
  $tdt = $_POST['tdt'];
  $clsgfltr.=" AND `dt`< '$fdt'";
 }
 if( isset($_POST['org'])){
  $org = $_POST['org'];
  $clsgfltr.=" AND `organisation`='$org'";
} 
$sqlamount=mysqli_query($con,"SELECT sum(amount) as sumamount FROM `exp_head_stmt` where expense_reasons='$prid' and amnttyp='credit' ".$clsgfltr." ");
$rows=mysqli_num_rows($sqlamount);
$credit=0;
if($rows>0)
{
  $dataamount=mysqli_fetch_object($sqlamount);
  $credit=$dataamount->sumamount;
}
$debit=0;
$clsg=$clsg+$credit-$debit; 
$clsgend=0;  //closing end initial
$sqlamount=mysqli_query($con,"SELECT sum(x.`amount`) as sumamount FROM `exp_head_stmt` x, `prj_project` b,`prj_subproject` c, mstr_emp y WHERE x.`project`=b.`id` AND x.`expense_reasons`='$prid' AND c.`id`=x.`subproject` AND y.`id`=x.`enteredfor` and x.`amnttyp`='credit' ".$xwhr." ");  //totalcredit
$rows=mysqli_num_rows($sqlamount);
$totalcreditamount=0;
if($rows>0)
{
  $dataamount=mysqli_fetch_object($sqlamount);
  $totalcreditamount=$dataamount->sumamount;
}else{
  $totalcreditamount=0;
}
$sqldebitamount=mysqli_query($con,"SELECT sum(x.`amount`) as sumamount FROM `exp_head_stmt` x, `prj_project` b,`prj_subproject` c, mstr_emp y WHERE x.`project`=b.`id` AND x.`expense_reasons`='$prid' AND c.`id`=x.`subproject` AND y.`id`=x.`enteredfor` and x.`amnttyp`='debit' ".$xwhr." ");  //totaldebit
$rows=mysqli_num_rows($sqldebitamount);
$totaldebitamount=0;
if($rows>0)
{
  $dataamount=mysqli_fetch_object($sqldebitamount);
  if($dataamount->sumamount!=''){    
    $totaldebitamount=$dataamount->sumamount;
  }else{
    $totaldebitamount=0;
  }
}
$rslt = mysqli_query($con,"SELECT `subtypenm` FROM fin_grouping_subtype  WHERE `id`='$prid' "); // head name
$ftch=mysqli_fetch_object($rslt);
$headname=$ftch->subtypenm;
$clsgend=$clsg+$totalcreditamount-$totaldebitamount;
$lineData = array(" ");
fputcsv($file,$lineData);
$lineData = array("Head Name","Opening","Total Debit","Total Credit","Closing");
fputcsv($file,$lineData);
$lineData = array($headname,$clsg,$totaldebitamount,$totalcreditamount,$clsgend);
fputcsv($file,$lineData);
$lineData = array(" ");
fputcsv($file,$lineData);
$lineData = array("Sl. No.","Date","Employee","Employee Code","debit","credit","Closing","Project","Sub - Project");
fputcsv($file,$lineData);
$ttlcredit=0;
$ttldebit=0;
$bal=0;
$ttlbal=0;
  $sql = mysqli_query($con,"SELECT x.*,y.`fullname`, b.`pname`,c.`spname` FROM `exp_head_stmt` x, `prj_project` b,`prj_subproject` c, mstr_emp y WHERE x.`project`=b.`id` AND x.`expense_reasons`='$prid' AND c.`id`=x.`subproject` AND y.`id`=x.`enteredfor` ".$xwhr." ORDER BY x.`id` DESC");
  $total_results = mysqli_num_rows($sql);
  $i=1;
  while($fetch=mysqli_fetch_object($sql))
  {  
$slno=$i;  $i++;  //slno
$dt=$fetch->dt;
if($fetch->enteredfor!=''){  $fullname=$fetch->fullname; }else{  $fullname="NA"; }
if($fetch->enteredfor_empcode!='' && $fetch->enteredfor_empcode!=0){  $enteredfor_empcode=$fetch->enteredfor_empcode; }else{  $enteredfor_empcode="NA"; }
$debit=0; $ttldebit=$ttldebit+$debit;
if($fetch->amnttyp=="credit"){ $credit=$fetch->amount; $ttlcredit=$ttlcredit+$credit; }
$clsg=$clsg+$credit-$debit; $clsg; 
$pname=$fetch->pname;
 $spname=$fetch->spname;
  $lineData = array($slno,$dt,$fullname,$enteredfor_empcode,$debit,$credit,$clsg,$pname,$spname);
  fputcsv($file,$lineData);
}
  $lineData = array("","","","Total = ",$ttldebit,$ttlcredit);
fputcsv($file,$lineData);
fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 
readfile($filename);
exit();
}
?>