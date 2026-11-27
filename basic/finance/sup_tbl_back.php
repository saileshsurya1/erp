	<?php 
	require_once('../auth.php');
	require_once('../config.php');
	require_once('function.php');
	$firdt = date('Y-m-d');
    $firdts = date('Y-m-01', strtotime($firdt));
	$fdt = "";
	$tdt = "";
	$supplier_id = "";
	$orgns = "";
	// fin_opening_balance
	$supplier_id = $_REQUEST['supplier_id'];
	$orgns = $_REQUEST['orgns'];

	$suplrn = getDtls($con,'suplr_id','fin_inv_proc_supplier','id',$supplier_id); 

	$getss = mysqli_query($con, "SELECT * FROM `fin_opening_balance` WHERE opnbalfor='Supplier' AND `seltypname`='$suplrn'") or die(mysqli_error($con));


	$pcount = mysqli_num_rows($getss);

	$amt_type = 0;
	$opnbalamt = 0;
	$opnbalfor = "";

	if($pcount > 0)
	{
	while($fet=mysqli_fetch_object($getss))
	{
	$opnbalfor = $fet->opnbalfor;
	$amt_type = $fet->amt_type;
	$opnbalamt = $fet->opnbalamt;
	}
	}
	$ddt = "";
	$ddtsm = "";

	if(isset($_REQUEST['fdt']) && isset($_REQUEST['tdt']))
	{
	$fdt = date('Y-m-d', strtotime($_REQUEST['fdt']));
	$tdt = date('Y-m-d', strtotime($_REQUEST['tdt']));
	$ddt = " and (`challan_dt` between '$fdt' and '$tdt')";
	$ddtsm = " and (`ddt` between '$fdt' and '$tdt')";
	$dval =1;
	}
	else
	{
		
	$ddt = " and (`challan_dt` between '$firdts' and '$firdt')";
	$ddtsm = " and (`ddt` between '$firdts' and '$firdt')";
	$dval = 0;
	}

	?>
	<table id="supltbls" class="table table-striped table-hover" width="100%" style="margin-top: 2px;">
	<thead class="thead-dark"> 
	<tr> 
	<th width="5%" style="background-color: #566573;color: white;text-align:center;">#</th>
	<th width="10%" style="background-color: #566573;color: white;text-align:center;">Date</th>
	<th width="10%" style="background-color: #566573;color: white;text-align:center;">Particulars</th>
	<th width="10%" style="background-color: #566573;color: white;text-align:center;">Ref No.</th>
	<th width="10%" style="background-color: #566573;color: white;text-align:center;">Dr.</th>
	<th width="10%" style="background-color: #566573;color: white;text-align:center;">Cr.</th>
	<th width="10%" style="background-color: #566573;color: white;text-align:center;">R.Bal</th>
	<th width="15%" style="background-color: #566573;color: white;text-align:center;">Project</th>

	</tr>
	</thead> 
	<tbody>

	<?php
	$opvals = $opnbalamt;
	$tots = 0;
	$totp = 0;
	$totpp = 0;
	$runbs = 0;
	$totsk = 0;
	$totskk = 0;
	
    $opvalsp = str_replace("-", " ", $opvals);
	$runb = $opvalsp;
	

	$getimps = mysqli_query($con, "SELECT id as ids, uniqid as uids, challan_no as invn, challan_dt as invdt, po_no as ponm, invno as inv FROM `fin_inv_proc_supplier` WHERE `suplr_id` = '$suplrn' AND `org_id`='$orgns' $ddt UNION ALL SELECT id as ids, uniqid as uids, did as invn, ddt as invdt, po_no as ponm, invno as inv FROM `debitnote_supplier` WHERE `nm` = '$suplrn' AND `org`='$orgns' $ddtsm") or die(mysqli_error($con)); 
	
	

    $cnt = mysqli_num_rows($getimps); 
    	

	$i=1;
	while( $row = mysqli_fetch_array($getimps)){

	$idr = $row['ids'];
	$challan_dt = $row['invdt'];
	$challan_no = $row['invn'];
	$po_no = $row['ponm'];
	$uids = $row['uids'];
	$inv = $row['inv'];

	$dtt = date('d-m-Y', strtotime($challan_dt));


	$getinv="";
	$getinvp = mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier` WHERE `id`='$inv'") or die(mysqli_error($con));

	while($ro=mysqli_fetch_object($getinvp))
	{
	$getinv = $ro->challan_no;
	}
	

	$getprojid = getDtls($con,'prj_id','prj_po_order','po_no',$po_no); 
	$getproj = getDtls($con,'pname','prj_project','id',$getprojid); 	

	$gets = mysqli_query($con, "SELECT sum(totl) as tots FROM `fin_inv_proc_meterial` WHERE `inv_supplier_id`='$idr'") or die(mysqli_error($con));
    $tots = 0;
	while($fetchs=mysqli_fetch_object($gets))
	{
	$tots = $fetchs->tots; //Credit
	}
	
	

	$cal1 = mysqli_query($con, "SELECT x.challan_no, sum(y.totl) as totp FROM `fin_inv_proc_supplier` x, `fin_inv_proc_meterial` y WHERE y.inv_supplier_id='$idr' $ddt") or die(mysqli_error($con));

    $cnt3 = mysqli_num_rows($cal1);
	if($cnt3 != 0)
	{
		while($roo=mysqli_fetch_object($cal1))
		{
		$totpk = $roo->totp;
		}
        $totp = $totp + $totpk;		
	}
	else
	{
		$totp = 0;
	}


	
	

	$getss = mysqli_query($con, "SELECT sum(totalamnt) as totsk FROM `debitnote_supplier_list` WHERE `uniqid`='$uids'") or die(mysqli_error($con));
    $totss = 0;
	while($fetchss=mysqli_fetch_object($getss))
	{
	$totss = $fetchss->totsk; // Debit
	}
	
	
	$cal2 = mysqli_query($con, "SELECT x.did, sum(y.totalamnt) as totpp FROM `debitnote_supplier` x, `debitnote_supplier_list` y WHERE y.uniqid='$uids' $ddtsm") or die(mysqli_error($con));
    $cnt2 = mysqli_num_rows($cal2);
	if($cnt2 != 0)
	{
		while($rooo=mysqli_fetch_object($cal2))
		{
		$totpps = $rooo->totpp;
		}
       $totpp = $totpp + $totpps;		
	}
	else
	{
		$totpp = 0;
	}
	
	
	

	$totsk = $totsk + $tots; // Credit
	$totskk = $totskk + $totss; // Debit


	
	

	if($totss != "")
	{
	$typs = "D";
	}
	else
	{
	$typs = "C";
	}
	
	?>
	<tr align="center" style="cursor: pointer;" onClick="goDetails('<?php echo $idr; ?>','<?php echo $typs; ?>')">
	<td><?php echo $i; ?>.</td>
	<td><?php echo $dtt; ?></td>
	<td><?php echo $challan_no; ?></td>
	<?php 
	if($totss != "")
	{
	?>
	<td><?php echo $getinv; ?></td>
	<?php
	}
	else
	{
	?>
	<td><?php echo $po_no; ?></td>
	<?php
	}
	?>


	<?php
	if($totss != "")
	{
	$runb = $runb -$totss;
	?>
	<td><?php echo $totss; ?></td>
	<td><?php echo ""; ?></td> 

	<?php
	}
	else
	{
		$runb = $runb + $tots;
	?>
	<td><?php echo ""; ?></td>
	<td><?php echo $tots; ?></td> 
	<?php
	}
	?>
	 
	<td><?php echo $runb; ?></td>
	<td><?php echo $getproj; ?></td>
	</tr>
	<?php 
	
	
	
	$i++;
	}
	
	$calval = ($totpp - $totp) ;
	
    $opvalspr = ($opvalsp + $calval);
	
	
	?>
	<b>Opening Balance : </b><font color="red"><b><?php echo $opvalspr; ?> </b></font>&nbsp;&nbsp; <b>( <?php echo strtoupper($amt_type); ?> )</b>
	<div class="row">
			<div class="col-lg-8" style="text-align:right;">


	</div>
	<div class="col-lg-4" style="text-align:right;margin-bottom:5px;"> 
	<span style="float:right;">
	<button onClick='back()' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
	</span>	 
	</div>
	<!-- /.col-lg-12 -->
	</div>
	</tbody>
	</table>
	<script>
	$(document).ready(function() {
	   $('#supltbls').DataTable({
		searching: false,   
		pagingType: "full_numbers",
		stateSave: true
	   });
	});
	</script>

	<script>
	function back()
	{
	javascript:history.go(-1);

	}
	</script>