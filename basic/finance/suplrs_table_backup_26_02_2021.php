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
	
    $dval = 0;

	if(isset($_REQUEST['fdt']) && isset($_REQUEST['tdt']))
	{
	$dval =1;	
	$fdt = date('Y-m-d', strtotime($_REQUEST['fdt']));
	$tdt = date('Y-m-d', strtotime($_REQUEST['tdt']));
	$ddt = " and (`main_table_inv_dt` between '$fdt' and '$tdt')";
	
	$rbcr = " and main_table_inv_dt < '$fdt'";
	
	
	}
	else
	{
	$dval = 2;	
	$ddt = " and (`main_table_inv_dt` between '$firdts' and '$firdt')";
	
	$rbcr = " and main_table_inv_dt < '$firdts'";
	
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
	$runb = 0;
    $rb = 0;
	$totp = 0;
	$totps = 0;
	$v = "";
	
	// echo "SELECT sum(total_amnt) as totp FROM `fin_common_for_report` WHERE `type_nm_id` = '$suplrn' AND `org`='$orgns' $rbcr";
	
	$getimp = mysqli_query($con, "SELECT sum(total_amnt) as totp FROM `fin_common_for_report` WHERE `type_nm_id` = '$suplrn' AND `org`='$orgns' $rbcr") or die(mysqli_error($con));
	while( $row = mysqli_fetch_array($getimp))
	{
	$totp = $row['totp'];
	}

    $opvalsp = str_replace("-", " ", $opnbalamt);

	$getimps = mysqli_query($con, "SELECT * FROM `fin_common_for_report` WHERE `type_nm_id` = '$suplrn' AND `org`='$orgns' $ddt") or die(mysqli_error($con)); 
	
	$cnt = mysqli_num_rows($getimps);
	
	$i=1;
	while( $row = mysqli_fetch_array($getimps)){

	$idr = $row['id'];
	$challan_dt = $row['main_table_inv_dt'];
	$challan_no = $row['main_table_inv_no'];
	$po_no = $row['po_no'];
	$main_tbl_id = $row['main_tbl_id'];
	$cr_dr_typ = $row['cr_dr_typ'];
	$refno = $row['refno'];
	$total_amnt = $row['total_amnt'];
	



	$dtt = date('d-m-Y', strtotime($challan_dt));
	
	$getprojid = getDtls($con,'prj_id','prj_po_order','po_no',$po_no); 
	$getproj = getDtls($con,'pname','prj_project','id',$getprojid); 


	if($cr_dr_typ == "Debit")
	{
	$typs = "D";
	$totps = $totp - $opvalsp;
	}
	else
	{
	$typs = "C";
	$totps = $totp + $opvalsp;
	}
	
	if(substr($totps,0,1) == '-')
	{
		$v = 'Debit';
	}
	else
	{
		$v = 'Credit';
	}
	
	if($cr_dr_typ == "Debit")
	{

	$val = $total_amnt;
	$rb = $rb - $total_amnt;
	}
	else
	{
	$val = 0;
	}
	
	if($cr_dr_typ == "Credit")
	{

	$vals = $total_amnt;
	$rb = $rb + $total_amnt;
	}
	else
	{
	$vals = 0;
	}
	
	?>
	<tr align="center" style="cursor: pointer;" onClick="goDetails('<?php echo $main_tbl_id; ?>','<?php echo $typs; ?>')">
	<td><?php echo $i; ?>.</td>
	<td><?php echo $dtt; ?></td>
	<td><?php echo $challan_no; ?></td>
	<td><?php echo $refno; ?></td>
	<td><?php echo $val; ?></td>
	<td><?php echo $vals; ?></td>
	<td><?php echo $rb + $totps; ?></td>
	<td><?php echo $getproj; ?></td>
	</tr>
	<?php 
	
	
	
	$i++;
	}

	?>
	<b>Opening Balance : </b><font color="red"><b>
	<?php 
	if($cnt > 0)
	{
	echo $totps;
	}
    else
	{
	$getimp = mysqli_query($con, "SELECT sum(total_amnt) as totptot FROM `fin_common_for_report` WHERE `cr_dr_typ`='Credit' AND `type_nm_id` = '$suplrn' AND `org`='$orgns' $rbcr") or die(mysqli_error($con));
	while( $row = mysqli_fetch_array($getimp))
	{
	$totptot = $row['totptot'];
	}
	
	$getimp = mysqli_query($con, "SELECT sum(total_amnt) as totptotr FROM `fin_common_for_report` WHERE `cr_dr_typ`='Debit' AND `type_nm_id` = '$suplrn' AND `org`='$orgns' $rbcr") or die(mysqli_error($con));
	while( $row = mysqli_fetch_array($getimp))
	{
	$totptotr = $row['totptotr'];
	}
	$vv = ($totptot-$totptotr);
	if($amt_type = 'Debit')
	{
		$vvv = ($vv - $opvalsp);
	}
	else
	{
		$vvv = ($vv + $opvalsp);
	}
	
	echo $vvv;
	
	if(substr($vvv,0,1) == '-')
	{
		$v = 'Debit';
	}
	else
	{
		$v = 'Credit';
	}
	
	
	}	
	?> </b></font>&nbsp;&nbsp; <b>( <?php echo strtoupper($v); ?> )</b>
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