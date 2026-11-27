<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 

if(isset($_POST['org'])){
		$org=$_POST['org'];
		$ecsql=mysqli_query($con,"select organisation from `prj_organisation` where id ='$org'");
		$sbtpnmdta=mysqli_fetch_object($ecsql);

		$sbtpnmdta=$sbtpnmdta->organisation;
		$lineData = " Organisation Name = ".$sbtpnmdta;
		
	}

	if(isset($_POST['rsn']))
	{
		$rsn=$_POST['rsn'];
		$splrnmsql=mysqli_query($con,"select companynm,id from `fin_local_supplier` where id='$rsn' and status='1'");
		$sbtpnmdta=mysqli_fetch_object($splrnmsql);

		$splrnm=$sbtpnmdta->companynm;
		$splrnm = " Supplier Name = ".$splrnm;

		// echo $splrnm;
		// exit();
	}
$dtmn='';
	if (isset($_POST['fdt']) && isset($_POST['tdt']))
	{
		$fdt = $_POST['fdt'];
		$tdt = $_POST['tdt'];
		$dtmn = "Supplier Bill Entry from dated ".$fdt." to ".$tdt;
	}
	$tblhead = "Sl No "."\t"."Date"."\t"."Invoice Number"."\t"."Amount";

	$i=1;
	$rsn=$_POST['rsn'];
	$org=$_POST['org'];
	$i=1;
	$whr = "";
	if (isset($_POST['fdt']) && isset($_POST['tdt']))
	{
	    $fdt = $_POST['fdt'];
	    $tdt = $_POST['tdt'];
	    // echo $fdt." ".$tdt;
	    $whr .= "AND `rcdentrydate` >= '" . $fdt . "' AND `rcdentrydate` <= '" . $tdt . "'";
	}

		$sql=mysqli_query($con,"SELECT rcdentrydate,invc_no,total_amount FROM `exp_suplr_bill_entry`WHERE orgid='$org' and suplr_comp_nm='$rsn' ".$whr." ORDER BY id ASC");
		
		$rows=mysqli_num_rows($sql);        
        $ttlamnt=0;
        $setData='';
        $tbldt='';   // LOCAL VENDOR INDIVIDUAL STATEMENT
		if($rows>0)
		{ 
			while($data=mysqli_fetch_object($sql))
			{ 
				$slno=$i; $i++;
				
				$rcddt=$data->rcdentrydate; //getdate
                $frmtrcddt=date_format(new DateTime($rcddt),"Y-m-d"); // modify format
				$invcno=$data->invc_no;
				$amnt=$data->total_amount;
				$ttlamnt=$ttlamnt+$amnt;
				$tbldt = $slno."\t".$frmtrcddt."\t".$invcno."\t".$amnt."\t";
				$setData .= trim($tbldt) . "\n";
			}
			$ttlamnt = " "."\t"." "."\t"." Total "."\t".$ttlamnt;
		}

header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=splrindivsllist.xls");
header("Pragma: no-cache");
header("Expires: 0");

   echo $lineData."\n".$splrnm."\n".$dtmn."\n".ucwords($tblhead) . "\n" . $setData . $ttlamnt;
 ?>