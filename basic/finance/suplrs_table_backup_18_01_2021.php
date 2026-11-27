<?php 
require_once('../auth.php');
require_once('../config.php');

$fdt = "";
$tdt = "";

$supplier_id = $_REQUEST['supplier_id'];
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
	$pbal =0;
}
else
{
	$ddt = " and (preqdate between '$fdt' and '$tdt')";
	$ddts = " and preqdate < '$fdt'";
	$pbal =1;
}



?>
      <table id="paginationSimpleNumbers" class="table table-striped table-hover" width="100%" style="margin-top: 2px;">
   <thead class="thead-dark"> 
	<tr> 
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">SL.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Date</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">INV No.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">PO No.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Dr.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Cr.</th>
		<th width="10%" style="background-color: #566573;color: white;text-align:center;">Running Balance</th>
		<th width="15%" style="background-color: #566573;color: white;text-align:center;">Project</th>
		
	</tr>
</thead> 
<tbody>

<?php
$opvals = 2000;
if($pbal != 0)
{

       $getimps1 = mysqli_query($con, "SELECT x.*, y.*, Z.pname FROM `fin_payment_entry` x, `fin_payment_entry_supplier` y, `prj_project` z WHERE x.`unique_code`=y.`unq_code` AND x.`projectnm` = z.`id` AND y.`splrnm`='$supplier_id' AND x.`orgnsn_name`='$orgns' $ddts") or die(mysqli_error($con));
	   
	      
		  while($fetch1=mysqli_fetch_object($getimps1))
    	    {
				$trnsc_types = $fetch1->trnsc_type;
				$paidamts = $fetch1->paidamt;
				
				if($trnsc_types == "Money In")
				{
					$opvals = $opvals + $paidamts;
				}
				else
				{
					$opvals = $opvals - $paidamts;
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
}


$cval  = 0;
$dval  = 0;
$opval = 0;



echo "SELECT x.*, y.* FROM `fin_payment_entry` x, `fin_payment_entry_supplier` y, `prj_project` z WHERE x.`unique_code`=y.`unq_code` AND x.`projectnm` = z.`id` AND y.`splrnm`='$supplier_id' AND x.`orgnsn_name`='$orgns' $ddt order by preqdate";


          $getimps = mysqli_query($con, "SELECT x.*, y.* FROM `fin_payment_entry` x, `fin_payment_entry_supplier` y, `prj_project` z WHERE x.`unique_code`=y.`unq_code` AND x.`projectnm` = z.`id` AND y.`splrnm`='$supplier_id' AND x.`orgnsn_name`='$orgns' $ddt order by preqdate") or die(mysqli_error($con));

        $i=1;
        while($fetch=mysqli_fetch_object($getimps))
    	    {

				$preqdate = $fetch->preqdate;
				$po_num = $fetch->po_num;
				$trnsc_type = $fetch->trnsc_type;
				$orgnsn_name = $fetch->orgnsn_name;
				$projectnm = $fetch->projectnm;
				$paidamt = $fetch->paidamt;
				
			
            $sqll = mysqli_query($con,"select * from prj_project where id='$projectnm'") or die(mysqli_error($con));
			while($rr = mysqli_fetch_object($sqll))
			{
				$pname = $rr->pname;
			}
				
				
				$dtt = date('d-m-Y', strtotime($preqdate));
				
				
				
				if($trnsc_type == "Money In")
				{
					if($i == 1)
					{
						$opval = $opval + $paidamt + $opvals;
					}
					else
					{
						$opval = $opval + $paidamt;
					}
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
            <td><?php echo ""; ?></td>
            <td align="center"><?php echo $po_num; ?></td>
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
			if($pbal != 0)
			{
				
				if($trnsc_type == 'Money In')
				{
					$aa = substr($opvals, 2);
					$aas = substr($aa, 1);
					if($i == 1)
					{
						$opvalr = $aas + $paidamt;
					}
					else
					{
						$opvalr = $opvalr + $paidamt;
					}
					

					 ?>	
					 <td align="center"><?php echo $opvalr; ?></td>
					 <?php
				}
				else
				{
				    $aa = substr($opvals, 2);
					$aas = substr($aa, 1);
					if($i == 1)
					{
						$opvalr = $aas - $paidamt;
					}
					else
					{
						$opvalr = $opvalr - $paidamt;
					}
					
					
					 ?>	
					 <td align="center"><?php echo $opvalr; ?></td>
					 <?php
				}
			
			}
			else
			{
				?>
				 <td align="center"><?php echo $opval; ?></td> 
				<?php
			}
			?>

           
            <td align="left"><?php echo $pname; ?></td>
			
		</tr>
<?php 
$i++;
}



?>
<font color="red"><b><?php echo "Opening Balance : ".$opvals; ?>(This is demo data/amount)</b></font>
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