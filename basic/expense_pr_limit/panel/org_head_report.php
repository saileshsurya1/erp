<?php
require_once('../../auth.php');
require_once('../../config.php'); 
$orgns = $_REQUEST['orgns'];  
?>
		
        <div class="row">	
			<div class="col-lg-12">		
				<div class="panel-body" >	
					<table class="table table-striped table-bordered" width="100%">
						<thead class="thead-dark"> 
							<tr> 
								<th width="5%" style="background-color: #85929E;color: white;">SL.NO.</th>
								<th width="10%" style="background-color: #85929E;color: white;">Particular</th>
								<th width="10%" style="background-color: #85929E;color: white;">Opening</th>
								<th width="10%" style="background-color: #85929E;color: white;">Debit</th>
								<th width="10%" style="background-color: #85929E;color: white;">Credit</th>
								<th width="10%" style="background-color: #85929E;color: white;">Closing</th>
							</tr>
						</thead> 
						<tbody>
						<?php
						$i=1;
						$totalcredit=0;
						$totalopening=0;
						$totalclosing=0;
						$totaldebit=0;
						if (isset($_GET['headname']))
						{
							$headname = $_GET['headname'];
							$headsql=mysqli_query($con,"SELECT id,subtypenm FROM `fin_grouping_subtype` WHERE `status`='1' AND subtypenm like '%$headname%'");
						}else{
							$headsql=mysqli_query($con,"SELECT id,subtypenm FROM `fin_grouping_subtype` WHERE `status`='1'");
						}						
						$rows=mysqli_num_rows($headsql);
						if($rows>0){ 
						while($data=mysqli_fetch_object($headsql)) { 
						?>
						<tr>
							<td>
								<?php echo $i; $i++; ?>
							</td>
							<td>
								<?php
								$orgnstn = $_GET['orgns']; 
								?>
								<?php if(isset($_GET['fdt'])) { ?>
								<a href="particularsdetails.php?rsn=<?php echo $data->id; ?>&org=<?php echo $orgnstn; ?>&fdt=<?php echo $fdt; ?>&tdt=<?php echo $tdt; ?>"><?php echo $data->subtypenm; ?></a>
								<?php } else { ?>
								<a href="particularsdetails.php?rsn=<?php echo $data->id; ?>&org=<?php echo $orgnstn; ?>"><?php echo $data->subtypenm; ?></a>
								<?php } ?>
								<?php // echo $data->subtypenm; ?>								
							</td>
								<?php
								$whr="";
								if (isset($_GET['fdt']) && isset($_GET['tdt']))
								{
								    $fdt = $_GET['fdt'];
								    $tdt = $_GET['tdt'];
								    $newdate = strtotime('+1 day' , strtotime ( $tdt ));
								    $ndt = date ( 'Y-m-j' , $newdate );
								    $whr .= "AND x.`created_on` BETWEEN '" . $fdt . "' AND '" . $ndt . "' ";
								}
								$opblamnt=0;
								if(isset($_GET['fdt']))
								{
								$opblsql=mysqli_query($con," SELECT y.amount FROM `exp_journal_entry` x, `exp_journal_expenditure` y WHERE x.`id`=y.`journal_id` AND y.`expense_reasons`='$data->id' AND y.`expense_reasons_subgroup`='0' AND x.`organisation`='$orgnstn' AND x.`created_on` < '$fdt' ");                                
								$opblcnt=mysqli_num_rows($opblsql);
								if($opblcnt > 0){
								while($opget=mysqli_fetch_object($opblsql)){
								$opbldata=$opget->amount;
								//  echo "<br>$amount<br>";
								$opblamnt=$opbldata+$opblamnt;
								}
								}
								else{
								$opblamnt=0;
								}
								}
								else { 
								$opblamnt=0;
								}
								$totalopening=$totalopening+$opblamnt;
								?>
							<td>
								&#x20B9; <?php echo $opblamnt; ?>								
							</td>
							<td>
								&#x20B9; <?php $debit=0; echo $debit; $totaldebit=$totaldebit+$debit; ?> 
							</td>
								<?php
								$crdtflamnt=0; 
								$sqlamount=mysqli_query($con,"SELECT y.`amount` from `exp_journal_entry` x, `exp_journal_expenditure` y WHERE x.`id`=y.`journal_id` AND y.`expense_reasons`='$data->id' AND y.`expense_reasons_subgroup`='0' AND x.`organisation`='$orgnstn'".$whr);
								while($dtamnt=mysqli_fetch_object($sqlamount)){
								$amount=$dtamnt->amount;
								$crdtflamnt=$amount+$crdtflamnt;
								} 
								$totalcredit=$totalcredit+$crdtflamnt;
								?> 
							<td>
								&#x20B9; <?php echo $crdtflamnt; ?>
							</td>
							<td>&#x20B9; 
								<?php  
								$clsamnt=$opblamnt+$crdtflamnt-$debit; 
								echo $clsamnt;
								$totalclosing=$clsamnt+$totalclosing; 
								?> 
							</td>
						</tr>
						<?php     }   ?>
							<tr>
								<td colspan="2" align="center">Total</td>
								<td>&#x20B9; <?php echo $totalopening; ?></td>
								<td>&#x20B9; <?php echo $totaldebit; ?></td>
								<td>&#x20B9; <?php echo $totalcredit; ?></td>
								<td>&#x20B9; <?php echo $totalclosing; ?></td>
							</tr>						
					<?php    }else{ ?>
							<tr> 
								<td colspan="8" style="text-align: center;"> no records found ...</td>
							</tr>
					<?php	} ?>											
							</tbody>
						</table>
					</div>
				</div>
			</div>
<script>
	$(document).ready(function () {
	  //Pagination numbers
	  $('#paginationSimpleNumbers').DataTable({
		"pagingType": "simple_numbers"
	  });
	});
</script>