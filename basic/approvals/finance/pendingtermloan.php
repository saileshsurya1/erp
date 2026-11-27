<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php include('../functions.php'); ?>

<?php
include "../../finance/fin_loan/clsLoan.php";
$objLoan = new clsLoan($con);
$sesid = $_SESSION['ERP_SESS_ID'];
?>

<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">

<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#respTable').DataTable({
		"pagingType": "simple_numbers"
    });
  });
</script>

<?php
if($sesid=='43')
{?>
	<div class="table-responsive" style="border:1px solid #CCC; padding:10px;">
		<div class="panel-heading">
			<ul class="nav nav-tabs" style="font-weight: bold">
				<li class="active">
					<a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo pendingTermLoan($con,$sesid);?>)</a>
				</li>
			</ul>
        </div>
		  
		<table class="table table-bordered table-condensed" id="respTable">
			<thead> 
				<tr class="bg-info"> 
					<th>#</th>
					<th class="text-center">Reff No</th>
					<th class="text-center">Organization</th>
					<th class="text-center">Category</th>
					<th class="text-center">Loan Type</th>
					<th>Institution</th>
					<th>Acc No</th>
					<th>Rcv Amnt</th>
					<th>Sanctioned Date</th>
					<th>Status</th>
					<th>Action</th>
				</tr>
			</thead>
			
			<tbody>
				<?php
				$sts = "Pend";
				$arrDatas = $objLoan->fetchAllDatas($sts);
				if($arrDatas !="" || $arrDatas !=null)
				{
					$i = 1;
					foreach($arrDatas as $datas)
					{
						$rowid = $datas->id;
					?>
						<tr>
							<td align="center"><?php echo $i;?></td>
							<td class="text-left"><?php echo $datas->reffno;?></td>
							<td class="text-left"><?php echo $datas->orgid;?></td>
							<td class="text-left"><?php echo $datas->loan_category;?></td>
							<td class="text-center"><?php echo $datas->loan_type;?></td>
							<td class="text-center">
								<?php 
								$insttype = $datas->inst_type;
								if($insttype=='BANK'){
									$bankid = $datas->bankname;
									$arrBankData = $objLoan->getBankName($bankid);
									echo $arrBankData->bankname;
								}
								if($insttype=='NBFC'){
									$nbfcid = $datas->nbfcname;
									$arrNBFCData = $objLoan->getNBFCName($nbfcid);
									echo $arrNBFCData->nbfcname;
								}?>
							</td>
							<td class="text-left"><?php echo $datas->loan_accntno;?></td>
							<td class="text-left"><?php echo $datas->rcvamnt;?></td>
							<td class="text-left">
								<?php 
								$sanctiondate = explode(" ",$datas->sancdate);
								echo $sanctiondate[0];
								?>
							</td>
							<td class="text-left">
								<?php 
								$status = $datas->approvalstatus;
								if($status==0){
									echo "<span class='badge'> Pending </span>";
								}
								if($status==1){
									echo "<span class='badge'> Passed </span>";
								}
								if($status==2){
									echo "<span class='badge'> Approved </span>";
								}
								if($status==3){
									echo "<span class='badge'> Cancel </span>";
								}
								if($status==4){
									echo "<span class='badge'> Recheck </span>";
								}
								?>
							</td>
							<td align="left" width="10%">
								<?php 
								$category = $datas->loan_category;
								if($category=='SECURED'){
									$key = 'sec';
								}
								if($category=='UNSECURED'){
									$key = 'usec';
								}
								$enteredid = $datas->userid;
								$finalaprv = $datas->approvalstatus;
								$src = "paprv";
								?>
								<a class='btn btn-xs btn-default' href="../finance/viewloandetails.php?id=<?php echo $datas->id;?>&key=<?=$key;?>&s=<?=$src;?>"> <b>View</b> </a>
							</td>
						</tr>
					<?php
					$i++;
					}
				}?>
			</tbody>
		</table>
	</div>
<?php
}?>
