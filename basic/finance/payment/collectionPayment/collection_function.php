<?php
include("../../../config.php");
include("../../../auth.php");
include('../../../approvalmatrixfunction.php');

// =============== Getting project List ==============
if (isset($_POST['organisation'])) {
	$organisation = mysqli_real_escape_string($con, $_POST['organisation']);
	// Getting BMS
	$orgqr = mysqli_query($con, "SELECT * FROM `prj_project` WHERE status='1' AND (ptype_org='$organisation' OR ptype='Corporate')");

	if (mysqli_num_rows($orgqr) > 0) {
		$prj = "<option value=''>--- Pick Project ---</option>";
		while ($getprj = mysqli_fetch_object($orgqr)) {
			$prj .= "<option value='" . $getprj->id . "'>" . $getprj->pname . "</option>";
		}
	} else {
		$prj = "<option value=''>No Project Found</option>";
	}
	$final_list = ['tprj' => $prj];
	echo json_encode($final_list);
}

// =============== Getting subproject ==============
if (isset($_POST['prjid'])) {
	$prjid = mysqli_real_escape_string($con, $_POST['prjid']);

	$sql = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `status`='1' AND `pid`='$prjid'");

	if (mysqli_num_rows($sql) > 0) {
		$sbprj = "<option value=''>--- Pick Sub Project ---</option>";
		while ($row = mysqli_fetch_object($sql)) {
			$sbprj .= "<option value='" . $row->id . "'>" . $row->spname . "</option>";
		}
	} else {
		$sbprj = "<option value=''>No Sub Project Found</option>";
	}
	$final_list = ['subprjs' => $sbprj];
	echo json_encode($final_list);
}

// =============== geeting client name =============
if (isset($_POST['action']) && $_POST['action'] == 'fetch_clients') {
	//     $dbtr_typ = mysqli_real_escape_string($con, $_POST['dbtr_typ']);
	//     getClientsByDebtorType($con, $dbtr_typ);
	// }

	$dbtr_typ = mysqli_real_escape_string($con, $_POST['dbtr_typ']);
	$clntid = mysqli_real_escape_string($con, $_POST['clnt']);

	$sql = mysqli_query($con, "SELECT id, companynm, pan, dsgntn FROM `fin_customers` WHERE `status`='1' AND `group_subtype`='$dbtr_typ' ORDER BY `companynm` ASC");


	if (mysqli_num_rows($sql) > 0) {
		echo "<option value=''>--- Pick A Client ---</option>";
		while ($clntnm = mysqli_fetch_object($sql)) {

			echo "<option value='" . $clntnm->id . "'>" . $clntnm->companynm . " (" . $clntnm->pan . ", " . $clntnm->dsgntn . ")</option>";
		}
	} else {
		echo "<option value=''>No Client Found</option>";
	}
}

// ================ GET BENEFICIARY DETAILS =================
if (isset($_POST['action']) && $_POST['action'] == 'get_beneficiary_details') {

	$beneficiaryid = $_POST['id'] ?? '';

	if (empty($beneficiaryid)) {

		echo json_encode([
			'status' => 'error',
			'message' => 'Invalid Beneficiary'
		]);

		exit;
	}

	// ================= BENEFICIARY DETAILS =================

	$lnkwith = 'fin_customers';

	$subtypeIds = getSubtypeIds($con, $lnkwith);

	$details = getBeneficiaryDetails($con, $subtypeIds, $beneficiaryid);

	if (empty($details)) {

		echo json_encode([
			'status' => 'error',
			'message' => 'No beneficiary details found'
		]);

		exit;
	}
	ob_start();
?>
	<div class="col-lg-12">

		<div class="table-responsive">

			<table id="aptbl" width="100%" class="table table-bordered">

				<thead>

					<tr class="success">

						<th>Beneficiary Name</th>
						<th>SubType</th>
						<th>Account Type</th>
						<th>Account Number</th>
						<th>Bank Name</th>
						<th>IFSC/SWIFT Code</th>
						<th>Branch Name</th>

					</tr>

				</thead>

				<tbody>

					<tr>

						<td class="clblue"><?= htmlspecialchars($details['beneficiary_name']); ?></td>

						<td class="clblue"><?= htmlspecialchars($details['subtype_name']); ?></td>

						<td class="clblue"><?= htmlspecialchars($details['accunt_type']); ?></td>

						<td class="clblue"><?= htmlspecialchars($details['account_no']); ?></td>

						<td class="clblue"><?= htmlspecialchars($details['bankname']); ?></td>

						<td class="clblue"><?= htmlspecialchars($details['ifsccode']); ?></td>

						<td class="clblue"><?= htmlspecialchars($details['branchname']); ?></td>

					</tr>

				</tbody>

			</table>

			<input type="hidden" name="acc_type"
				value="<?= htmlspecialchars($details['accunt_type']); ?>">

			<input type="hidden" name="acc_number"
				value="<?= htmlspecialchars($details['account_no']); ?>">

			<input type="hidden" name="bnk_name"
				value="<?= htmlspecialchars($details['bankname']); ?>">

			<input type="hidden" name="bnk_ifsc"
				value="<?= htmlspecialchars($details['ifsccode']); ?>">

			<input type="hidden" name="bnk_brnc"
				value="<?= htmlspecialchars($details['branchname']); ?>">

		</div>

	</div>
<?php

	$html = ob_get_clean();

	echo json_encode([

		'status' => 'success',

		'html' => $html

	]);

	exit;
}

// ================= CREDIT LIMIT =================
if (isset($_POST['action']) && $_POST['action'] == 'get_credit_limit') {

	$dbtr_id  = $_POST['dbtr_id'];
	$dbtr_typ = $_POST['dbtr_typ'];

	$credit_limit = getCreditLimit($con, $dbtr_id, $dbtr_typ);

	echo json_encode([
		'status'  => 'success',
		'crdlmt'  => $credit_limit
	]);

	exit;
}

// ================= INPROCESS AMOUNT =================
if (isset($_POST['action']) && $_POST['action'] == 'get_inprocess_amt') {

	$dbtr_id  = $_POST['dbtr_id'];
	$dbtr_typ = $_POST['dbtr_typ'];

	$inprocess_amt = getInprocessAmount($con, $dbtr_id, $dbtr_typ);

	echo json_encode([
		'status'     => 'success',
		'inprsamt'   => $inprocess_amt
	]);

	exit;
}

// ================= CALCULATE BALANCE =================
if (isset($_POST['action']) && $_POST['action'] == 'calculate_balance') {

	try {

		$dbtr_id  = mysqli_real_escape_string($con, $_POST['dbtr_id']);
		$dbtr_typ = mysqli_real_escape_string($con, $_POST['dbtr_typ']);

		// ===== Frontend Values =====
		$front_credit_limit    = (float)$_POST['credit_limit'];
		$front_inprocess_amt   = (float)$_POST['inprocess_amt'];
		$front_closing_balance = (float)$_POST['closing_balance'];

		// ===== Backend Values =====
		$backend_credit_limit  = getCreditLimit($con, $dbtr_id, $dbtr_typ);

		$backend_inprocess_amt = getInprocessAmount($con, $dbtr_id, $dbtr_typ);

		// ===== Security Check =====
		if ($front_credit_limit != $backend_credit_limit || $front_inprocess_amt != $backend_inprocess_amt) {
			throw new Exception("Value mismatch detected");
		}

		// ===== Final Calculation =====
		$balance =
			($backend_credit_limit + $front_closing_balance)
			- $backend_inprocess_amt;

		// STORE BALANCE IN SESSION
		$_SESSION['balance'] = $balance;

		echo json_encode([
			'status'            => 'success',
			'credit_limit'      => $backend_credit_limit,
			'inprocess_amt'     => $backend_inprocess_amt,
			'closing_balance'   => $front_closing_balance,
			'balance'           => $balance
		]);
	} catch (Exception $e) {

		echo json_encode([
			'status'  => 'error',
			'message' => $e->getMessage()
		]);
	}

	exit;
}

// ================= DELETE ATTACHMENT =================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete_attachment') {
	$file = $_POST['file'];
	$payreq_id = $_POST['payreq_id'];

	$filePath = '../uploads/collectionpayment/' . $file;

	// Get current attachments from the database
	$query = "SELECT attachments FROM fin_payment_request_collection WHERE payreq_id = '$payreq_id'";
	$result = mysqli_query($con, $query);

	if ($result && mysqli_num_rows($result) > 0) {
		$row = mysqli_fetch_assoc($result);
		$attachments = $row['attachments'];
		// Convert string to array, remove the file, then convert back to string
		$files = explode(',', $attachments);
		$files = array_map('trim', $files); // Trim whitespace
		$updatedFiles = array_filter($files, function ($f) use ($file) {

			return $f !== $file;
		});

		$newAttachments = implode(',', $updatedFiles);

		// Update the database
		$updateSql = "UPDATE fin_payment_request_collection SET attachments = '$newAttachments' WHERE payreq_id = '$payreq_id'";

		$updateResult = mysqli_query($con, $updateSql);

		if ($updateResult) {
			// Delete the file from the server
			if (file_exists($filePath)) {
				unlink($filePath);
			}
			echo "success";
		} else {
			echo "Database update failed.";
		}
	} else {
		echo "Record not found.";
	}
}


// ========================================================================================================
// Upper Side Is Based On Action, Below Side Is Based On Function
// ========================================================================================================


// ================= CREDIT LIMIT FUNCTION =================
function getCreditLimit($con, $dbtr_id, $dbtr_typ)
{
	$dbtr_id  = mysqli_real_escape_string($con, $dbtr_id);
	$dbtr_typ = mysqli_real_escape_string($con, $dbtr_typ);

	$currentDate = date('Y-m-d H:i:s');

	$sql = mysqli_query($con, "SELECT cust_amount FROM ddcrm_credit_lmt_cust WHERE debtor_type = '$dbtr_typ' AND cust_id = '$dbtr_id' AND status = '1' AND '$currentDate' >= fromdt AND '$currentDate' <= todt_Expdt ORDER BY created_on DESC LIMIT 1");

	if (mysqli_num_rows($sql) > 0) {

		$row = mysqli_fetch_assoc($sql);

		return $row['cust_amount'];
	}

	return 0;
}

// ================= INPROCESS AMOUNT FUNCTION =================
function getInprocessAmount($con, $dbtr_id, $dbtr_typ)
{
	$dbtr_id  = mysqli_real_escape_string($con, $dbtr_id);
	$dbtr_typ = mysqli_real_escape_string($con, $dbtr_typ);

	$sql = mysqli_query($con, "SELECT SUM(rqst_amnt) AS total_amt FROM fin_payment_request_collection WHERE dbtr_typ = '$dbtr_typ' AND client_nm = '$dbtr_id' AND status = '1'");

	$row = mysqli_fetch_assoc($sql);

	return $row['total_amt'] ?? 0;
}

function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
	$sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
	while ($fetchs = mysqli_fetch_object($sqlqry)) {
		$returnfld = $fetchs->$scrchfld;
	}
	return $returnfld;
}
