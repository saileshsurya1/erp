<?php 
require_once('../auth.php');
require_once('../config.php');
require_once('function.php');

$fdt = "";
$tdt = "";
$vndr_id = "";
$orgns = "";

// fin_opening_balance

$vndr_id = $_REQUEST['vndr_id'];
$orgns = $_REQUEST['orgns'];

$suplrn = getDtls($con,'vendornm','fin_voucher','id',$vndr_id); 

$getss = mysqli_query($con, "SELECT * FROM `fin_opening_balance` WHERE opnbalfor='Vendor' AND `seltypname`='$suplrn'") or die(mysqli_error($con));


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

 
if(isset($_REQUEST['fdt']) && isset($_REQUEST['tdt']))
{
	$fdt = date('Y-m-d', strtotime($_REQUEST['fdt']));
    $tdt = date('Y-m-d', strtotime($_REQUEST['tdt']));
	$ddt = " and (`challan_dt` between '$fdt' and '$tdt')";
	$ddtsm = " and (`ddt` between '$fdt' and '$tdt')";
}
else
{
	$ddt = "";
	$ddtsm = "";
}

?>
   <table id="paginationSimpleNumbers" class="table table-striped table-hover" width="100%" style="margin-top: 2px;">
   <thead class="thead-dark"> 
	<tr> 
		<th width="5%" style="background-color: #566573;color: white;text-align:center;">#</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Date</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Particulars</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Reference No.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Dr.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Cr.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">R.Balance</th>
		<th width="15%" style="background-color: #566573;color: white;text-align:center;">Project</th>
		
	</tr>
</thead> 
<tbody>

<?php
$opvals = $opnbalamt;
$tots = 0;
$runb = 0;
$totsk = 0;
$totskk = 0;

// `id`, `refno`, `enterby`, `cdt`, `empcode`, `invtype`, `invno`, `userdt`, `vendornm`, `projnm`, `joborder`, `org`, `uniqid`, `billstate`, `descpp`, `descp_commer`, `descp_finance`, `modify_dt_commer`, `modify_dt_financ`, `modify_by_finance`, `status`



// `id`, `did`, `enteredby`, `empcode`, `ddt`, `hed`, `vendnm`, `invno`, `st`, `org`, `pr_id`, `jobordr`, `dtyp`, `descpp`, `uniqid`, `status`, `created_on`, `approve_by`, `approve_dt`, `descpp2`




 $getimps = mysqli_query($con, "SELECT id as ids, uniqid as uids, invno as invn, userdt as invdt, joborder as jbno, invs as inv, projnm as prj FROM `fin_voucher` WHERE `vendornm` = '$suplrn' AND `org`='$orgns' $ddt UNION ALL SELECT id as ids, uniqid as uids, did as invn, ddt as invdt, jobordr as jbno, invno as inv, pr_id as prj FROM `debitnote_vendor` WHERE `vendnm` = '$suplrn' AND `org`='$orgns' $ddtsm") or die(mysqli_error($con)); 



		$i=1;
         while( $row = mysqli_fetch_array($getimps)){

				$idr = $row['ids'];
				$challan_dt = $row['invdt'];
				$challan_no = $row['invn'];
				$jbno = $row['jbno'];
				$uids = $row['uids'];
				$inv = $row['inv'];
				$prj = $row['prj'];
				
			$dtt = date('d-m-Y', strtotime($challan_dt));
			
			

			$gets = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `id`='$jbno' AND `proj_id`='$prj' AND `orgn`='$orgns'") or die(mysqli_error($con));

			while($fetchs=mysqli_fetch_object($gets))
			{
			$jbnos = $fetchs->jon;
			}
			

	        $getproj = getDtls($con,'pname','prj_project','id',$prj); 	
            
			$gets = mysqli_query($con, "SELECT sum(totl) as tots FROM `fin_voucher_details` WHERE `voucher_uniqid`='$uids'") or die(mysqli_error($con));
			
			while($fetchs=mysqli_fetch_object($gets))
			{
			$tots = $fetchs->tots;
			}
			
			
			$getss = mysqli_query($con, "SELECT sum(totalamnt) as totsk FROM `debitnote_vendor_list` WHERE `uniqid`='$uids'") or die(mysqli_error($con));
			
			while($fetchss=mysqli_fetch_object($getss))
			{
			$totss = $fetchss->totsk;
			}
			
			
			$totsk = $totsk + $tots; // Credit
			$totskk = $totskk + $totss; // Debit
			
			
			
			$opvalsp = str_replace("-", " ", $opvals);
			
			if($amt_type =='Debit')
			{ 
			$runb =  $runb + $totss + $opvalsp;
			
			}
			else
			{
			 $runb = $runb + $opvalsp + $tots;
			 
			}
	
			

    ?>
        <tr align="center">
			<td><?php echo $i; ?>.</td>
            <td><?php echo $dtt; ?></td>
            <td><?php echo $challan_no; ?></td>
			<?php 
			if($tots != "")
			{
				
			?>
            <td><?php echo $jbnos; ?></td>
			<?php
			}
			else if($totss != "")
			{
				
			?>
			<td><?php echo $inv; ?></td>
			<?php
			}
			?>
			
			
			<?php
			if($totss != "")
			{
				
				?>
				<td><?php echo $totss; ?></td>
                <td><?php echo ""; ?></td> 
				
				<?php
			}
			else
			{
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

?>
<b>Opening Balance : </b><font color="red"><b><?php echo str_replace("-", " ", $opvals); ?> </b></font>&nbsp;&nbsp; <b>( <?php echo strtoupper($amt_type); ?> )</b>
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
			function back()
			{
				javascript:history.go(-1);
				
			}
			</script>