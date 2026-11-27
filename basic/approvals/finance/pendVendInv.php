<?php require_once('../../auth.php'); ?>
<?php require_once("../../config.php");
require_once('../../finance/dbFun.php');
include('../../approvalmatrixfunction.php');
$db = new Dbfun($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
?>

<script>
	$(document).ready(function() {
		$('.dlrtbl').DataTable({
			"pagingType": "simple_numbers"
		});
	});
</script>
<style>
	.table>thead>tr>th,
	.table>tbody>tr>td {
		text-align: center;
		vertical-align: middle;
	}
</style>

<div class="panel panel-default mt-1">
	<div class="panel-heading p-3" style="background-color: #6eaef2eb;color:black">
		<label class="">My Pendings</label>
	</div>
	<div class="panel-body table-responsive" style="padding:5px" style="background-color: #6aedf2;">

		<table class="table table-hover table-bordered w-100 dlrtbl" >
			<thead class="head_style" style="background-color: #e7ecf3;">
				<tr class="active">
					<th>S/N</th>
					<th>Invoice No</th>
					<th>Invoice Date</th>
					<th>Invoice Amount</th>
					<th>Vendor Name</th>
					<th>Project</th>
					<th>Job order</th>
					<th>Status</th>
					<th>Status Details</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$stmnt1 = mysqli_query($con, "SELECT a.*,d.jon,c.pname,b.vendor_name FROM `fin_voucher`a LEFT JOIN prj_vendor b ON (b.id=a.vendornm) LEFT JOIN prj_project c ON(c.id = a.projnm) LEFT JOIN prj_joborder_req d ON(d.id = a.joborder) WHERE (a.status = 0 OR a.status = 2) ORDER BY a.id DESC ");
				$url = "finance/VendorAll/VendorInvApv.php";
				$menuid = getMenuById($con, $url);

				$i =  0;
				while ($ftchsr = mysqli_fetch_object($stmnt1)) {

					$vchr_id = $ftchsr->id;
					$totl = $db->shownamefromidAlt("SUM(totl)", "fin_voucher_details", "voucher_id=$vchr_id");
					$refno = $ftchsr->refno;
					$enterby = $ftchsr->enterby;
					$cdt = $ftchsr->cdt;
					$empcode = $ftchsr->empcode;
					$invtype = $ftchsr->invtype;
					$userdt = $ftchsr->userdt;
					$invno = $ftchsr->invno;
					$cinvno = $ftchsr->cinvno;
					$is_cancel = $ftchsr->is_cancel;
					$vendornm = $ftchsr->vendornm;
					$projid = $ftchsr->projnm;
					$subprojid = $db->shownamefromidAlt("subproj", "fin_voucher_details", "voucher_id=$vchr_id");
					$joborder = $ftchsr->joborder;
					$status = $ftchsr->status;
					$stageNo = $ftchsr->stageNo;
					$totalamount  = $ftchsr->totalamount;

					$uniqid = $ftchsr->uniqid;

					$table = 'fin_voucher_history';
					$fieldname = 'voucher_id';
					$refid = $vchr_id;
					$getfield = 'remark';
					$refcolmn = 'status';
					$deptid = getdeptid($con, $empcode);
					if ($status == 0) {
						$data = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, '', $empcode);
						if ($data == '') {
							$data = 'Not Available';
						}
						$stname = "Raised";
						$ststyle = "style='color:orange';";
					} else if ($status == 2) {
						$data = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, '', $empcode);
						if ($data == '') {
							$data = 'Not Available';
						}
						$stname = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
						if ($stname == 'Not Available') {
							$stname = "Passed-1";
						}
						$ststyle = "style='color:darkgreen';";
					}


					$cdt = date('d-m-Y', strtotime($cdt));
					$userdt = date('d-m-Y', strtotime($userdt));

					$projnm = $db->shownamefromidAlt('pname', 'prj_project', "id=$projid");
					$vendor = $db->shownamefromidAlt('vendor_name', 'prj_vendor', "id=$vendornm");
					$vendor = ucwords(strtolower($vendor));
					$projnm = ucwords(strtolower($projnm));

					$matt = mysqli_query($con, "SELECT jon FROM `prj_joborder_req` WHERE id='$joborder'");
					while ($rowms = mysqli_fetch_object($matt)) {
						$jon = $rowms->jon;
					}


					$approverarray = [];
					$approver = getapprover($con, $menuid, $stageNo, $status, $projid, $subprojid, $deptid, $totl, $empcode);
					if (strpos($approver, ',') !== false) {
						$approverarray = array_map('trim', explode(',', $approver));
					} else {
						$approverarray = array(trim($approver));
					}

				?>
					<tr>
						<?php
						if (in_array($sessionid, $approverarray)) {
							$i++;
						?>

							<td class="text-center"><?php echo  $i; ?> </td>
							<td class="text-center"><?php echo $invno; ?></td>
							<td class="text-center"><?php echo $userdt; ?></td>
							<td class="text-right"><?php echo  $totl; ?></td>
							<td><?php echo $vendor; ?></td>
							<td><?php echo $projnm; ?></td>
							<td class="text-center"><?php echo $jon; ?></td>
							<td class="text-center fw-bold" <?php echo $ststyle ?>><?php echo $stname; ?></td>
							<td class="text-center" <?php echo $ststyle ?>><?php echo $data ?></td>
							<td class="text-center">
								<a href="../finance/VendorAll/VendorInvApvViewPage.php?vchr_id=<?php echo $vchr_id ?>&prv=lst3" class="btn btn-success fw-bolder" style="float:left">View</a>
							</td>

					<?php
						}
					}
					?>
					</tr>
			</tbody>
		</table>

	</div>
</div>