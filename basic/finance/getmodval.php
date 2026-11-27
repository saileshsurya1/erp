<?php
	require_once('../auth.php');
	require_once('../config.php');
	include "dbFunctions.php";
	$db = new Dbfunctions($con);
	$action=$_REQUEST['action'];
	if($action=="showlc"){
	$id = $_REQUEST['modid'];
?>
<?php 
	$query = mysqli_query($con,"SELECT x.*,c.`lcnum`, z.`bnkname`, z.`accnum`, y.`organisation`, a.`supplier_name`,b.`fullname` FROM `fin_lcasgn` x,`prj_organisation` y,`fin_bank` z,`prj_supplier` a,`mstr_emp` b,`fin_lce` c WHERE x.`orgid`=y.`id` AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` AND x.`created_by`=b.`id` AND x.`status`='1' AND x.`lcnumid`='$id' and x.`lcnumid`=c.`id` ORDER BY x.`id` DESC");
	$fetcheddata = mysqli_fetch_object($query); 
?>
<div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
	<div class="panel-body" id="showledgerstmtdiv">
		<div class="table-responsive">
			<div class="col-lg-12">
				<legend><h5><b>Invoice Details: </b></h5></legend>
				<table class="table table-hover table-bordered">
					<thead>
						<tr class="info">
							<th>Sl. No.</th>
							<th>Organisation</th>
							<th>Invoice No.</th>
							<th>Due date</th>
							<th>Invoice Date</th>
							<th>Amount</th>
							<th>Supplier</th>
							<th>LC No.</th>
							<th>Credit Days</th>
							<th>Status</th>
						</tr>
					</thead>
					<tbody>
						<?php 
							$ttlpramnt=0;
							$sqlquery=mysqli_query($con,"SELECT x.*, y.`organisation`,c.`lcnum`, z.`bnkname`, z.`accnum`, a.`supplier_name` FROM `fin_lcasgn_stmt` x,`prj_organisation` y,`fin_lce` c ,`fin_bank` z,`prj_supplier` a WHERE x.`orgid`=y.`id` AND x.`lcnumid`=c.`id` AND x.`lcnumid`='$id' AND x.`bnkid`=z.`id` AND x.`splrid`=a.`id` and x.`rcrdstatus`='0' ORDER BY x.`duedte` DESC");
							$cntdt=mysqli_num_rows($sqlquery); 
							if($cntdt>0){
							$sl=1; 
							$totalinvcamnt=0;
							while($fetch=mysqli_fetch_object($sqlquery)){ 
							$totalinvcamnt=$totalinvcamnt+$fetch->invcamnt;
						?>
						<tr>
							<td><?php echo $sl; $sl++; ?></td>
							<td><?php  echo $fetch->organisation; ?></td>
							<td><?php  echo $fetch->invcno; ?></td>
							<td><?php  $duedte=$fetch->duedte; echo $fetch->duedte; ?></td>
							<td><?php  $invcdt=$fetch->invcdt; echo $invcdt; ?></td>
							<td><?php  echo $fetch->invcamnt; ?></td>
							<td><?php  echo $fetch->supplier_name; ?></td>
							<td><?php  echo $fetch->lcnum; ?></td>  
							<td><?php  echo $fetch->cday; ?></td>
							<td>
								<?php
									if($fetch->rcrdstatus=='0'){
										if($duedte < $prsntdate){
											echo "<span style=color:red><b>OVERDUE</b></span>";
										}else{
											echo "<span style=color:blue><b>LIVE</b></span>";
										}
									}else{
										if($fetch->rcrdstatus=='1'){
											echo "Complete";
										}else{
											echo "Closed";
										}
									} 
								?>
							</td>
						</tr>
						<?php } }else{ ?>
						<tr>
							<td colspan='4'>No Records Found </td>
						</tr>
						<?php } ?>
					</tbody>
					<tfoot>
						<tr>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td><b>Total :</b></td>
							<td><?php echo number_format($totalinvcamnt, 2); ?></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>
</div>
<?php } ?>