<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['smtdown_treport'])){
$todaydate = date("Y-m-d");
$prsntdate=$todaydate;
$whr="";
// DATE Search ######   
if (isset($_POST['fdt']) && isset($_POST['tdt']))
{
  $fdt = $_POST['fdt'];
  $tdt = $_POST['tdt'];
  if($fdt !== "" && $tdt !== ""){
    $whr .= "AND x.`duedte` >= '" . $fdt . "' AND x.`duedte` <= '" . $tdt . "'";
    $prsntdate=$fdt;
  }
}else{
  $prsntdate=$todaydate;
}
if(isset($_POST['live'])){
$filename = "lcduelist_live.csv";
}else{
	$filename = "lcduelist_close.csv";
}
$file = fopen($filename,"w");
if(isset($_POST['live'])){
	$sqlqry=mysqli_query($con,"SELECT sum(x.`invcamnt`) as sumamnt FROM `fin_lcasgn_stmt` x,`prj_organisation` y,`fin_lce` c ,`fin_bank` z,`prj_supplier` a WHERE x.`orgid`=y.`id`  ".$whr." AND x.`lcnumid`=c.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` and x.`rcrdstatus`='0'");
  $fch=mysqli_fetch_object($sqlqry);
  $totlrslt = mysqli_num_rows($sqlqry);
  if($fch->sumamnt!=''){
    $amnt=$fch->sumamnt;
  }else{
    $amnt=0;
  }
}else{
	$sqlqry=mysqli_query($con,"SELECT sum(x.`invcamnt`) as sumamnt FROM `fin_lcasgn_stmt` x,`prj_organisation` y,`fin_lce` c ,`fin_bank` z,`prj_supplier` a WHERE x.`orgid`=y.`id`  ".$whr." AND x.`lcnumid`=c.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` AND x.`rcrdstatus`<>'0' ORDER BY x.`duedte` DESC");
  $fch=mysqli_fetch_object($sqlqry);
  $totlrslt = mysqli_num_rows($sqlqry);
  if($fch->sumamnt!=''){
    $amnt=$fch->sumamnt;
  }else{
    $amnt=0;
  }
}
$lineData = array("","",""," LC DUE LIST ");
fputcsv($file,$lineData);
if(isset($_POST['fdt']) && isset($_POST['tdt']))
{
	$lineData = array(" ");
	fputcsv($file,$lineData); // echo "Dated From $fdt to $tdt";
	$lineData = array("","Dated From ","",$fdt,"","to","",$tdt);
	fputcsv($file,$lineData);
}
$lineData = array(" ");
fputcsv($file,$lineData);
$lineData = array(" Total Amount = ",$amnt);
fputcsv($file,$lineData);
$lineData = array(" ");
fputcsv($file,$lineData);
$lineData = array("Sl No.","Organisation","Invoice No","Due Date","Invoice Date","Amount","Supplier","LC No","Credit Days","Status");
fputcsv($file,$lineData);
if(isset($_POST['live'])){
	$sql = mysqli_query($con,"SELECT x.*, y.`organisation`,c.`lcnum`, z.`bnkname`, z.`accnum`, a.`supplier_name` FROM `fin_lcasgn_stmt` x,`prj_organisation` y,`fin_lce` c ,`fin_bank` z,`prj_supplier` a WHERE x.`orgid`=y.`id`  ".$whr." AND x.`lcnumid`=c.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` and x.`rcrdstatus`='0' ORDER BY x.`duedte` DESC");
}else{
	$sql = mysqli_query($con,"SELECT x.*, y.`organisation`,c.`lcnum`, z.`bnkname`, z.`accnum`, a.`supplier_name` FROM `fin_lcasgn_stmt` x,`prj_organisation` y,`fin_lce` c ,`fin_bank` z,`prj_supplier` a WHERE x.`orgid`=y.`id`  ".$whr." AND x.`lcnumid`=c.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` AND x.`rcrdstatus`<>'0' ORDER BY x.`duedte` DESC");
}
	$total_results = mysqli_num_rows($sql);
	$i=1;
	while($fetch=mysqli_fetch_object($sql))
	{
	  $slno=$i;  $i++;  //slno
		$organisation=$fetch->organisation;
		$invcno=$fetch->invcno;
		$invcdt=$fetch->invcdt;
		$invcamnt=$fetch->invcamnt;
		$supplier_name=$fetch->supplier_name;
		$lcnum=$fetch->lcnum;
		$cday=$fetch->cday;
		$duedte=$fetch->duedte;
		if($fetch->rcrdstatus=='0'){
			if($duedte < $prsntdate){
				$stts="OVERDUE";
			}else{
				$stts="LIVE";
			  }
		}else{
			if($fetch->rcrdstatus=='1'){
				$stts="Complete";
			}else{
				$stts="Closed";
			}
		}
		$lineData = array($slno,$organisation,$invcno,$duedte,$invcdt,$invcamnt,$supplier_name,$lcnum,$cday,$stts);
		fputcsv($file,$lineData);											
  }
fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 
readfile($filename);
exit();
}
?>
<!-- // deleting file
//unlink($filename); -->