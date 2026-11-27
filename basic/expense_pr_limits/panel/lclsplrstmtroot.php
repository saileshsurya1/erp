<?php
require_once('../../auth.php');
require_once('../../config.php'); 
$orgns = $_REQUEST['orgns']; 

if (isset($_GET['fdt']) && isset($_GET['tdt']))
{ 
$fdt = $_GET['fdt'];
$tdt = $_GET['tdt'];
}


if(isset($_GET['headname']))
{
$headname = $_GET['headname'];
}
?>

		<?php 
		if (isset($_GET['fdt']) && isset($_GET['tdt']))
		{ ?>
		<span style="float:right; padding-right:10px;padding-top:10px;">
			<form method="get" class="form-inline" action="dwnld_splrlist_stmt_pdf.php">
						<input type="hidden" name="fdt" value="<?php echo $fdt;?>">
						<input type="hidden" name="tdt" value="<?php echo $tdt;?>">                                     
						<input type="hidden" name="orgns" value="<?php echo $orgns;?>">
						<input type="submit" name="smtdown_treport" value="PDF" class="btn btn-primary btn-xs">
			</form>
		</span>
		<span style="float:right; padding-right:10px;padding-top:10px;">                               
	        <form method="post" class="form-inline" action="dwnld_splrlist_stmt.php">
	        	<input type="hidden" name="fdt" value="<?php echo $fdt;?>">
	        	<input type="hidden" name="tdt" value="<?php echo $tdt;?>">                                     
	            <input type="hidden" name="orgns" value="<?php echo $orgns;?>">
	            <input type="submit" name="smtdown_treport" value="Excel" class="btn btn-success btn-xs">
	        </form>
	    </span>
		<?php 
		}else if(isset($_GET['headname']))
		{   ?>
		<span style="float:right; padding-right:10px;padding-top:10px;margin-right:10px;">
			<form method="get" class="form-inline" action="dwnld_splrlist_stmt_pdf.php">
					<input type="hidden" name="headname" value="<?php echo $headname;?>">
					<input type="hidden" name="orgns" value="<?php echo $orgns;?>">
					<input type="submit" name="smtdown_treport" value="PDF" class="btn btn-primary btn-xs">
			</form>
		</span>
		<span style="float:right; padding-right:10px;padding-top:10px;margin-right:10px;">
		
	        <form method="post" class="form-inline" action="dwnld_splrlist_stmt.php">
	        	<input type="hidden" name="headname" value="<?php echo $headname;?>">
	            <input type="hidden" name="orgns" value="<?php echo $orgns;?>">
	            <input type="submit" name="smtdown_treport" value="Excel" class="btn btn-success btn-xs">
	        </form>
	    </span>
		<?php 
		}else{
		?>
		<span style="float:right; padding-right:10px;padding-top:10px;margin-right:10px;">
			<form method="get" class="form-inline" action="dwnld_splrlist_stmt_pdf.php">
					<input type="hidden" name="orgns" value="<?php echo $orgns;?>">
					<input type="submit" name="smtdown_treport" value="PDF" class="btn btn-primary btn-xs">
		    </form>
		</span>
		<span style="float:right; padding-right:10px;padding-top:10px;margin-right:10px;">
	        <form method="post" class="form-inline" action="dwnld_splrlist_stmt.php">
	            <input type="hidden" name="orgns" value="<?php echo $orgns;?>">
	            <input type="submit" name="smtdown_treport" value="Excel" class="btn btn-success btn-xs">
	        </form>
	    </span>
		<?php
		}
		?>
		
        <div class="row">	
			<div class="col-lg-12">		
				<div class="panel-body" >	
					<table class="table table-striped table-bordered" width="100%">
						<thead> 
							<tr class="info"> 
								<th width="5%">SL.NO.</th>
								<th width="10%">Particular</th>
								<th width="10%">Amount</th>
							</tr>
						</thead> 
						<tbody>
						<?php
						$i=1;
						$totalcredit=0;
						$totalopening=0;
						$totalclosing=0;
						$totaldebit=0;
						$whr="";
						if (isset($_GET['fdt']) && isset($_GET['tdt']))
						{
						    $fdt = $_GET['fdt'];
						    $tdt = $_GET['tdt'];
						    $newdate = strtotime('+1 day' , strtotime ( $tdt ));
						    $ndt = date ( 'Y-m-j' , $newdate );
						    $whr .= "AND x.`rcdentrydate` >= '" . $fdt . "' AND x.`rcdentrydate` <= '" . $tdt . "' ";

						    echo "Supplier Bill Entry from dated     <b>$fdt<b>     to       <b>$tdt<b>";	
						}
						if (isset($_GET['headname']))
						{
							$headname = $_GET['headname'];
							$headsql=mysqli_query($con,"SELECT x.`suplr_comp_nm`, y.`companynm`, SUM(x.`total_amount`) AS amount  FROM `exp_suplr_bill_entry` x , `fin_local_supplier` y   WHERE  y.`id`=x.`suplr_comp_nm` AND x.`orgid`='$orgns'AND ".$whr." y.`companynm` like '%$headname%' GROUP BY x.`suplr_comp_nm` order by x.id desc ");
						}else{
							$headsql=mysqli_query($con,"SELECT x.`suplr_comp_nm`, y.`companynm`, SUM(x.`total_amount`) AS amount  FROM `exp_suplr_bill_entry` x , `fin_local_supplier` y  WHERE  y.`id`=x.`suplr_comp_nm` AND x.`orgid`='$orgns' ".$whr." GROUP BY x.`suplr_comp_nm` order by x.id desc");
						}
						$rows=mysqli_num_rows($headsql);
						$totalamount=0;
						if($rows>0){
						while($data=mysqli_fetch_object($headsql)){
						?>
						<tr>
							<td>
								<?php echo $i."<br>"; $i++; ?>
							</td>
							<td>
								<?php
								$orgnstn = $_GET['orgns'];								
								if(isset($_GET['fdt'])) { ?>
								<a href="indvlssplrstmt.php?rsn=<?php echo $data->suplr_comp_nm; ?>&org=<?php echo $orgnstn; ?>&fdt=<?php echo $fdt; ?>&tdt=<?php echo $tdt; ?>"><?php echo $data->companynm; ?></a>
								<?php } else { ?>
								<a href="indvlssplrstmt.php?rsn=<?php echo $data->suplr_comp_nm; ?>&org=<?php echo $orgnstn; ?>">
								<?php echo $data->companynm; ?></a>
								<?php } ?>

								<?php //echo "$data->suplr_comp_nm $data->companynm"; ?>
							</td>
							<td>
								&#x20B9; <?php echo "$data->amount";
									$amount= $data->amount;
									$totalamount=$totalamount+$amount;
								?>								
							</td>
						</tr>
						<?php     }   ?>
							<tr>
								<td colspan="2" align="center">Total</td>
								<td>&#x20B9; <?php echo $totalamount; ?></td>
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