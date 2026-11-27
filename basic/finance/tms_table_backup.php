<?php 
require_once('../auth.php');
require_once('../config.php');

$fdt = "";
$tdt = "";

$trans_id = $_REQUEST['trans_id'];
$orgns = $_REQUEST['orgns'];



if(isset($_REQUEST['fdt']) && isset($_REQUEST['tdt']))
{
	$fdt = date('Y-m-d', strtotime($_REQUEST['fdt']));
    $tdt = date('Y-m-d', strtotime($_REQUEST['tdt']));
}


if($fdt =="" && $tdt == "")
{
	$ddt ="";
	$ddts ="";
}
else
{
	$ddt = " and (preqdate between '$fdt' and '$tdt')";
	$ddts = " and preqdate < '$fdt'";
}



?>
      <table id="paginationSimpleNumbers" class="table table-striped table-hover" width="100%" style="margin-top: 2px;">
   <thead class="thead-dark"> 
	<tr> 
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">SL.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Date</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">INV No.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Job No.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Dr.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Cr.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Running Balance</th>
		<th width="15%" style="background-color: #566573;color: white;text-align:center;">Project</th>
		
	</tr>
</thead> 
<tbody>

<?php
$cval = 0;
$dval = 0;
$opval = 0;
$jobodrnum = "";
$opvalss ="0";

          $getimps = mysqli_query($con, "SELECT x.*, y.*, Z.pname FROM `fin_payment_entry` x, `fin_payment_entry_transporter` y, `prj_project` z WHERE x.`unique_code`=y.`unq_code` AND x.`projectnm` = z.`id` AND y.`trnsprtr_name`='$trans_id' AND x.`orgnsn_name`='$orgns' $ddt order by preqdate") or die(mysqli_error($con));
		  
		  	 $getimps11 = mysqli_query($con, "SELECT x.*, y.*, Z.pname FROM `fin_payment_entry` x, `fin_payment_entry_transporter` y, `prj_project` z WHERE x.`unique_code`=y.`unq_code` AND x.`projectnm` = z.`id` AND y.`trnsprtr_name`='$trans_id' AND x.`orgnsn_name`='$orgns' $ddts") or die(mysqli_error($con));
			 
			 while($fetch12=mysqli_fetch_object($getimps11))
    	    {
				$trnsc_types2 = $fetch12->trnsc_type;
				$paidamts2 = $fetch12->paidamt;
				
				if($trnsc_types2 == "Money In")
				{
					$opvalss = $opvalss + $paidamts2;
					//$credit = $credit + $paidamts;
				}
				else if($trnsc_types2 == "Money Out")
				{
					$opvalss = $opvalss - $paidamts2;
					//$debit = $debit + $paidamts;
				}
				else
				{
					$opvalss = $opvalss;
				}
			}
			 
			 if(substr($opvalss,0,1) == '-')
				{
					$opvv = substr($opvalss,1);
					$opvalss = "Dr. ".$opvv;
				}
				else
				{
					$opvv = $opvalss;
					$opvalss = "Cr. ".$opvv;
				}

        $i=1;
        while($fetch=mysqli_fetch_object($getimps))
    	    {
				
			/*  `id`, `unique_code`, `bankacc_id`, `preqnum`, `preqdate`, `preqby`, `preqbyid`, `trnsc_type`, `orgnsn_name`, `projectnm`, `subprjnm`, `billmile`, `payee_nm`, `reqamt`, `paidamt`, `trnscto`, `created_by`, `created_on`, `status`  */	
				
				// Money In  ,, Money Out
				
				$preqdate = $fetch->preqdate;
				//$po_num = $fetch->po_num;
				$trnsc_type = $fetch->trnsc_type;
				$orgnsn_name = $fetch->orgnsn_name;
				$projectnm = $fetch->projectnm;
				$paidamt = $fetch->paidamt;
				$pname = $fetch->pname;
				$jobodrnum = $fetch->jobodrnum;
				
				$dtt = date('d-m-Y', strtotime($preqdate));
				
				
				
				if($trnsc_type == "Money In")
				{
					$opval = $opval + $paidamt;
				}
				else if($trnsc_type == "Money Out")
				{
					$opval = $opval - $paidamt;
				}
				else
				{
					$opval = $opval;
				}
				
				
    ?>
        <tr>
			<td align="center"><?php echo $i; ?></td>
            <td align="center"><?php echo $dtt; ?></td>
            <td align="center"><?php echo ""; ?></td>
            <td align="center"><?php echo $jobodrnum; ?></td>
			<?php 
			if($trnsc_type == 'Money In')
			{
			?>	
			<td align="center"><?php echo "0"; ?></td>
			<td align="center"><?php echo $paidamt; ?></td>
			<?php
			}
			else
			{
			?>
			<td align="center"><?php echo $paidamt; ?></td>
			<td align="center"><?php echo "0"; ?></td>
			<?php
			}
			?>
			
			<?php 
			if($trnsc_type == 'Money In')
			{
			?>	
			<td align="center"><?php echo $opval + $opvv; ?></td>
			<?php
			}
			else
			{
			?>
			<td align="center"><?php echo $opval - $opvv; ?></td>
			<?php
			}
			?>
            <td align="left"><?php echo $pname; ?></td>
          
           
			<!--
			<td>
			<input type="button" name="shwdtls" id="shwdtls" class="btn btn-success" value="Details" onclick="getDetails()">
			</td>
			-->
			
		</tr>
<?php 
$i++;
}
$opvals = 0;
$credit = 0;
$debit = 0;
//echo "SELECT x.*, y.*, Z.pname FROM `fin_payment_entry` x, `fin_payment_entry_supplier` y, `prj_project` z WHERE x.`unique_code`=y.`unq_code` AND x.`projectnm` = z.`id` AND y.`splrnm`='$supplier_id' AND x.`orgnsn_name`='$orgns' $ddts";

	   
	 $getimps1 = mysqli_query($con, "SELECT x.*, y.*, Z.pname FROM `fin_payment_entry` x, `fin_payment_entry_transporter` y, `prj_project` z WHERE x.`unique_code`=y.`unq_code` AND x.`projectnm` = z.`id` AND y.`trnsprtr_name`='$trans_id' AND x.`orgnsn_name`='$orgns' $ddts") or die(mysqli_error($con));
	   
	   
	   
	   
	   
	   
	   
	   
		  while($fetch1=mysqli_fetch_object($getimps1))
    	    {
				$trnsc_types = $fetch1->trnsc_type;
				$paidamts = $fetch1->paidamt;
				
				if($trnsc_types == "Money In")
				{
					$opvals = $opvals + $paidamts;
					//$credit = $credit + $paidamts;
				}
				else if($trnsc_types == "Money Out")
				{
					$opvals = $opvals - $paidamts;
					//$debit = $debit + $paidamts;
				}
				else
				{
					$opvals = $opvals;
				}
			}


if(substr($opvals,0,1) == '-')
{
	$opv = substr($opvals,1);
	$opvals = "Dr. ".$opv;
}
else
{
	$opv = $opvals;
	$opvals = "Cr. ".$opv;
}

//echo "Opening Balance : ".$opval;

?>
<font color="red"><b><?php echo "Opening Balance : ".$opvals; ?></b></font>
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
				history.go(-1);
				
			}
			</script>