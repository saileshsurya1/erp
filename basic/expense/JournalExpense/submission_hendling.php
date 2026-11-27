<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
require_once('../../finance/dbFun.php');
$db = new Dbfun($con);

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$createdDate = date('Y-m-d');
$createdDateTime = date('Y-m-d H:i:s');
$user_ip = $_SERVER['REMOTE_ADDR'];
$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];
$modify_by = $sessionid;
// All Activity Details || Santosh
include_once("../../erp_reports/all_activity/function.php");
$module          = "Expense";
$sub_module      = "Journal Entry Expense";
$sub_sub_module  = "Journal Entry Expense By Me";
// End 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'NewJournlExpEntry') {

	try {
		mysqli_begin_transaction($con);

		// Get Employee Data
		$empcode = "SELECT x.id AS empID,x.position as desig, y.fullname AS name,d.dept_name,x.employee_id  FROM hr_employee_service_register x  JOIN mstr_emp y ON x.emp_name = y.id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$sessionid'  UNION  SELECT x.id AS empID,x.position as desig, x.emp_name AS name,d.dept_name,x.employee_id  FROM hr_employee_service_register x  JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '$sessionid'";
		$empcodequery = mysqli_query($con, $empcode);
		if (!$empcodequery) throw new Exception("Employee data fetch failed: " . mysqli_error($con));
		$empcodedata = mysqli_fetch_object($empcodequery);

		$employee_id = (isset($empcodedata->employee_id)) ? $empcodedata->employee_id : 'NA';

		// Get Approval Details
		$res = mysqli_query($con, "SELECT prj_co,dept_head,emp_type FROM mstr_emp_type WHERE emp_id='$sessionid' AND status='1'");
		$prj_co = 0;
		$dept_head = 0;
		$emp_type = '';
		$frstapprvr = '';

		if ($res && mysqli_num_rows($res) > 0) {
			$row = mysqli_fetch_object($res);
			$prj_co = $row->prj_co;
			$dept_head = $row->dept_head;
			$emp_type = $row->emp_type;
			$frstapprvr = ($prj_co == 0) ? $dept_head : $prj_co;
		}
		$apprvl_stg = ($prj_co == 0) ? 2 : 1;

		$prjNm = isset($_POST['prjNm']) ? $_POST['prjNm'] : '';
		$spjNm = isset($_POST['spjNm']) ? $_POST['spjNm'] : '';
		$bmsnm = isset($_POST['bmsnm']) ? $_POST['bmsnm'] : '';
		$org   = isset($_POST['org'])   ? $_POST['org']   : '';
		$description = mysqli_real_escape_string($con, isset($_POST['description']) ? $_POST['description'] : '');
		$expenseTotalAmount = isset($_POST['expenseTotalAmount']) ? $_POST['expenseTotalAmount'] : 0;

		$missingFields = array();
		if ($emp_type == '') $missingFields[] = 'Employee Type';
		if (!$prjNm) $missingFields[] = 'Project Name';
		if (!$spjNm) $missingFields[] = 'Subproject Name';
		if (!$org) $missingFields[] = 'Organisation';
		if (!$description) $missingFields[] = 'Description';
		if ($expenseTotalAmount <= 0) $missingFields[] = 'Expense Total Amount';

		if (!empty($missingFields)) {
			throw new Exception("Missing or invalid fields: " . implode(', ', $missingFields));
		}

		// Main Journal Entry
		$insertQuery = "INSERT INTO exp_journal_entry (entered_by, entered_by_empcode, emptype, empprjcord, empdepthd, employee_name, enteredfor_empcode, project, subproject, billing_milestone, dt, apprvl_stg, created_by, created_on, organisation, msg, is_new, lastUpdateDt) VALUES ('$sessionid', '$employee_id','$emp_type','$prj_co','$dept_head', '$sessionid', '$employee_id', '$prjNm', '$spjNm', '$bmsnm', '$createdDate', '$apprvl_stg', '$sessionid', '$createdDateTime', '$org', '$description', 1,'$createdDateTime')";
		if (!mysqli_query($con, $insertQuery)) throw new Exception("Journal entry insert failed: " . mysqli_error($con));

		$last_insert_id = mysqli_insert_id($con);
		$ref_no = "Exp-$last_insert_id";
		if (!mysqli_query($con, "UPDATE exp_journal_entry SET ref_no = '$ref_no' WHERE id = '$last_insert_id'")) throw new Exception("Reference number update failed.");

		// Approval Log
		$approvalQuery = "INSERT INTO exp_journal_approval_new (jrnl_id, emp_type, aprvl_msg, aprvl_ip, aprvl_stg, action, aprvl_id, created_on) VALUES ('$last_insert_id', '$emp_type', '$description', '$user_ip', 0, 'Raised', '$sessionid', '$createdDateTime')";
		if (!mysqli_query($con, $approvalQuery)) throw new Exception("Approval log failed: " . mysqli_error($con));

		// Arrays & Tracking //#Updated for duplicate Submission #sre 19-08-2026
		$expenseHead = isset($_POST['expenseHead']) ? array_values($_POST['expenseHead']) : array();
        $expenseHeadSub = isset($_POST['expenseHeadSub']) ? array_values($_POST['expenseHeadSub']) : array();
        $expenseDate = isset($_POST['expenseDate']) ? array_values($_POST['expenseDate']) : array();
        $expenseRemark = isset($_POST['expenseRemark']) ? array_values($_POST['expenseRemark']) : array();
        $amount = isset($_POST['amount']) ? array_values($_POST['amount']) : array();
        $apiAttachVerifi = isset($_POST['apiAttachVerifi']) ? array_values($_POST['apiAttachVerifi']) : array();
        $apiAttachVerifiMsg = isset($_POST['apiAttachVerifiMsg']) ? array_values($_POST['apiAttachVerifiMsg']) : array();
        
        $attachments_name = isset($_FILES['attachment']['name']) ? array_values($_FILES['attachment']['name']) : array();
        $attachments_tmp_name = isset($_FILES['attachment']['tmp_name']) ? array_values($_FILES['attachment']['tmp_name']) : array();
        $attachments_size = isset($_FILES['attachment']['size']) ? array_values($_FILES['attachment']['size']) : array();
        $patty_request_no = isset($_POST['patty_pay_id']) ? array_values($_POST['patty_pay_id']) : array();
        
        $rowsInserted = 0;
        $expenseTotalAmountServrSideCount = 0;
        $uploadedFiles = array();
        
        foreach ($expenseHead as $index => $head) {
        	$subHead = isset($expenseHeadSub[$index]) ? $expenseHeadSub[$index] : '';
        	$rawDate = isset($expenseDate[$index]) ? $expenseDate[$index] : '';
        	$remark  = mysqli_real_escape_string($con, isset($expenseRemark[$index]) ? $expenseRemark[$index] : '');
        	$amt     = isset($amount[$index]) ? $amount[$index] : 0;
            $pattyRequestNo = isset($patty_request_no[$index]) ? $patty_request_no[$index] : '';
        
        	if (!is_numeric($amt) || $amt <= 0) throw new Exception("Invalid amount at row " . ($index + 1));
        
        	// Logic for individual verification status mapping
        	$apiVerifRaw = isset($apiAttachVerifi[$index]) ? $apiAttachVerifi[$index] : '0';
        	$apiVerifMsgRaw = isset($apiAttachVerifiMsg[$index]) ? $apiAttachVerifiMsg[$index] : '0';
        
        	$statusMap = explode(',', $apiVerifRaw);
        	// $statusMsgMap = explode(',', $apiVerifMsgRaw);
        	$statusMsgMap = explode('|', $apiVerifMsgRaw);
        
        	// Date Validation
        	$formattedDate = '';
        	if (!empty($rawDate)) {
        		$dateTime = DateTime::createFromFormat('d-m-Y', $rawDate);
        		if (!$dateTime) throw new Exception("Invalid date format at row " . ($index + 1));
        		$formattedDate = $dateTime->format('Y-m-d');
        		if ($dateTime > new DateTime()) throw new Exception("Future dates not allowed.");
        	}
        
        	if (empty($head) || $subHead === '' || empty($formattedDate) || empty($remark)) throw new Exception("Incomplete data in row " . ($index + 1));
        
        
        	/*
        	|--------------------------------------------------------------------------
        	| SERVER SIDE BLOCK DATE VALIDATION
        	|--------------------------------------------------------------------------
        	*/
        	$checkHead = mysqli_real_escape_string($con, $head);
        	$checkSubHead = mysqli_real_escape_string($con, $subHead);
        	$checkExpenseDate = mysqli_real_escape_string($con, $formattedDate);
        	$checkExpenseFor = $sessionid;
        	$checkProject = mysqli_real_escape_string($con, $prjNm);
        	$checkSubProject = mysqli_real_escape_string($con, $spjNm);
        	$checkJournalId = (int)$last_insert_id;
        
        	$blockedDateCheckSql = "SELECT u.exp_dt FROM exp_journal_expenditure u JOIN exp_journal_entry b	ON u.journal_id = b.id WHERE u.expense_reasons = '$checkHead' AND u.expense_reasons_subgroup = '$checkSubHead' AND u.exp_dt = '$checkExpenseDate' AND b.employee_name = '$checkExpenseFor' AND b.project = '$checkProject' AND b.subproject = '$checkSubProject' AND b.finl_aprvl != '2' AND b.id != '$checkJournalId' LIMIT 1 ";
        	$blockedDateCheckResult = mysqli_query($con, $blockedDateCheckSql);
        
        	if (!$blockedDateCheckResult) {
        		throw new Exception("Unable to validate expense date at row " .	($index + 1) . ": " .	mysqli_error($con) );
        	}
        
        	if (mysqli_num_rows($blockedDateCheckResult) > 0) {
        		throw new Exception( "Expense date " . $rawDate . " is already blocked for the selected expense details at row " . ($index + 1) . "." );
        	}
        
        
        	// Expenditure Inserts
        	$expInsert = "INSERT INTO exp_journal_expenditure (journal_id, amount, expense_reasons, expense_reasons_subgroup, exp_dt, remark, patty_request_no) VALUES ('$last_insert_id', '$amt', '$head', '$subHead', '$formattedDate', '$remark','$pattyRequestNo')";
        	if (!mysqli_query($con, $expInsert)) throw new Exception("Expenditure insert failed at row " . ($index + 1));
        	$expenditureId = mysqli_insert_id($con);
        
        	$expOrgInsert = "INSERT INTO exp_journal_expenditure_orginal (journal_id, amount, expense_reasons, expense_reasons_subgroup, exp_dt, remark, created_on, created_by,patty_request_no) VALUES ('$last_insert_id', '$amt', '$head', '$subHead', '$formattedDate', '$remark', '$createdDateTime', '$sessionid','$pattyRequestNo')";
        	if (!mysqli_query($con, $expOrgInsert)) throw new Exception("Original expenditure insert failed.");
        	$originalExpenditureId = mysqli_insert_id($con);
        
        	// Attachment Handling
        	if (isset($attachments_name[$index]) && !empty($attachments_name[$index])) {
        		$current_files = is_array($attachments_name[$index]) ? $attachments_name[$index] : array($attachments_name[$index]);
        		$current_tmps  = is_array($attachments_tmp_name[$index]) ? $attachments_tmp_name[$index] : array($attachments_tmp_name[$index]);
        
        		foreach ($current_files as $fKey => $fileName) {
        			if (empty($fileName)) continue;
        
        			// --- ASSIGN INDIVIDUAL STATUS ---
        			$individualFileStatus = isset($statusMap[$fKey]) ? $statusMap[$fKey] : $statusMap[0];
        			$individualFileStatusMsg = isset($statusMsgMap[$fKey]) ? $statusMsgMap[$fKey] : $statusMsgMap[0];
        
        			$individualFileStatusMsg = mysqli_real_escape_string($con, $individualFileStatusMsg);
        
        			$fileTmp = $current_tmps[$fKey];
        			$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        			$newfilename = $expenditureId . "_" . uniqid() . "_" . $fKey . "." . $ext;
        			$targetPath  = __DIR__ . "/Uploads/" . $newfilename;
        
        			// --- IMAGE COMPRESSION LOGIC ---
        			$moved = false;
        			if (extension_loaded('gd') && in_array($ext, ['jpg', 'jpeg', 'png'])) {
        				ini_set('memory_limit', '512M');
        				if ($ext === 'png') {
        					$imgObj = @imagecreatefrompng($fileTmp);
        					if ($imgObj) {
        						imagepalettetotruecolor($imgObj);
        						$moved = imagepng($imgObj, $targetPath, 6);
        					}
        				} else {
        					$imgObj = @imagecreatefromjpeg($fileTmp);
        					if ($imgObj) {
        						$moved = imagejpeg($imgObj, $targetPath, 70);
        					}
        				}
        				if (isset($imgObj) && $imgObj) imagedestroy($imgObj);
        			}
        
        			if (!$moved) {
        				$moved = move_uploaded_file($fileTmp, $targetPath);
        			}
        
        			if ($moved) {
        				$uploadedFiles[] = $targetPath;
        				// Use $individualFileStatus instead of row-wide $apiVerif
        				$attachSql1 = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, verifyStatus,verifyReason, attachment) VALUES ('$last_insert_id', '$expenditureId', '$individualFileStatus', '$individualFileStatusMsg', '$newfilename')";
        				if (!mysqli_query($con, $attachSql1)) throw new Exception("Attachment DB Error: " . mysqli_error($con));
        
        				$attachSql2 = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, verifyStatus,verifyReason, attachment) VALUES ('$last_insert_id', '$originalExpenditureId', '$individualFileStatus','$individualFileStatusMsg', '$newfilename')";
        				if (!mysqli_query($con, $attachSql2)) throw new Exception("Original Attachment DB Error.");
        			} else {
        				throw new Exception("File upload failed for: $fileName");
        			}
        		}
        	} else {
        		throw new Exception("Attachment required at row " . ($index + 1));
        	}
        
        	$rowsInserted++;
        	$expenseTotalAmountServrSideCount += $amt;
        }
        
        if ($rowsInserted === 0) throw new Exception("No valid rows submitted.");
		

		if (!mysqli_query($con, "UPDATE exp_journal_entry SET `total_amount`='$expenseTotalAmountServrSideCount' WHERE id='$last_insert_id'")) throw new Exception("Final amount update failed.");

		$notificationmsg = "The journal expense entry for Rs $expenseTotalAmountServrSideCount, request $ref_no raised by $Sessionname.";
		saveNotice($con, $last_insert_id, 'Journal Expense', '', "expense/JournalExpense/vwJournlExpense.php?id=$last_insert_id&prv=notif", '', $notificationmsg, $frstapprvr, $sessionid, $createdDateTime);

		$module_dtls = "expense/JournalExpense/vwJournlExpense.php?id=$last_insert_id&prv=notif";
		storeAllActivity($con, $module, $sub_module, $module_dtls, 'Raised', $user_ip, $sessionid, $sub_sub_module, "Journal Expense");

		mysqli_commit($con);
		echo json_encode(array("success" => true, "message" => "Journal Entry Created: $ref_no"));
	} catch (Exception $e) {
		mysqli_rollback($con);
		foreach ($uploadedFiles as $filePath) {
			if (file_exists($filePath)) {
				unlink($filePath);
			}
		}
		echo json_encode(array("success" => false, "message" => "Transaction Failed: " . $e->getMessage()));
	}
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'ApproveSubmit') {

	$required_fields = array(
		'jrnlExpentryId' => 'Journal Expense Primary Key',
		'appr_msg' => 'Approver Description',
	);

	foreach ($required_fields as $field => $description) {
		if (!isset($_POST[$field]) || $_POST[$field] === '') {
			echo json_encode(array('status' => 'error', 'message' => "$description is missing in form submission."));
			exit();
		}
	}

	$jrnlExpentryId = $_POST['jrnlExpentryId'];
	$descp = mysqli_real_escape_string($con, $_POST['appr_msg']);
	$modify_by = $sessionid; // Ensuring consistency with your session variable

	// Fetch journal entry
	$result = mysqli_query($con, "SELECT * FROM exp_journal_entry WHERE status='1' AND id='$jrnlExpentryId' LIMIT 1");
	if (!$result || mysqli_num_rows($result) === 0) {
		echo json_encode(array('status' => 'error', 'message' => "Invalid Journal Entry."));
		exit();
	}
	$data = mysqli_fetch_object($result);

	// Determine commercial approval ID based on organisation
	$commempid = ($data->organisation == "5") ? array('740') : array('536', '1215');

	// Fetch employee hierarchy
	$empDetails  = $db->getEmployeeDetails($data->entered_by);
	$prj_co      = $empDetails['prj_co_id'];
	$dept_head   = $empDetails['dept_head_id'];
	$emp_type    = $empDetails['emp_type'];
	$prj_co_name    = $empDetails['prj_co_name'];
	$dept_head_name = $empDetails['dept_head_name'];
	$addemptype     = $empDetails['addemptype'];

	// FIRST APPROVER
	$frstapprvrid = ($emp_type == "0") ? $prj_co : null;

	// DEPT HEAD APPROVER (single or multiple)
	$sectapprvrid = array();
	if ($dept_head == '1') {
		$secsql = mysqli_query($con, "SELECT id FROM mstr_emp WHERE id IN ('1','42')");
		while ($tmp = mysqli_fetch_object($secsql)) {
			$sectapprvrid[] = $tmp->id;
		}
	} else {
		$sectapprvrid[] = $dept_head;
	}

	// Fetch current approval stage
	$checkStageQuery = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$jrnlExpentryId' ORDER BY id DESC LIMIT 1");
	$nfetchqapprv = mysqli_fetch_object($checkStageQuery);
	$current_stage = (isset($nfetchqapprv->aprvl_stg)) ? $nfetchqapprv->aprvl_stg : "0";

	// Initialise variables
	$new_stage = null;
	$approvalProcessFail = 0;
	$do_final_processing = false;
	$status_type = "Approved";
	$totlamnt = $data->total_amount;
	$notify_to = null;

	// ==========================================
	// LOGIC FOR NEW FLOW (is_new == 1)
	// ==========================================
	if ($data->is_new == '1') {

		if ($current_stage == "0" && $emp_type == "0" && $frstapprvrid == $sessionid) {
			$new_stage = 1;
			$sts_dtls            = "Approved";
		} elseif ($current_stage == "1" && $emp_type == "0" && (in_array($sessionid, $sectapprvrid))) {
			$new_stage = 2;
			$sts_dtls            = "Approved";
		} elseif (($current_stage == "0" || $current_stage == "1") && $emp_type == "1" && in_array($sessionid, $sectapprvrid)) {
			$new_stage = 2;
			$sts_dtls            = "Approved";
		} elseif ($current_stage == "2" && in_array($sessionid, $commempid)) {
			$new_stage = 9;
			$status_type = "Initial Approved";
			$sts_dtls            = "Approved";
		} elseif ($current_stage == "9" && in_array($sessionid, array('1', '895', '42'))) {
			$new_stage = 3;
			$do_final_processing = true;
			$sts_dtls            = "Final Approval";
		}
	}
	// ==========================================
	// LOGIC FOR LEGACY FLOW (is_new != 1)
	// ==========================================
	else {
		$sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId'");
		$fetchqapprv = mysqli_fetch_object($sql);

		if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetchqapprv->depthd_status == "0" && $frstapprvrid == $modify_by) {
			mysqli_query($con, "UPDATE exp_journal_approval set `pro_co_status`='1',`pro_co_id`='$modify_by',`pro_co_appv_dt`='$createdDateTime',`pro_co_apprv_rsn`='$descp',prjcr_ipaddr='$user_ip' WHERE journal_id='$jrnlExpentryId' ");
			$notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
			sendWfnotification($con, $notmsg, $jrnlExpentryId, "Journal Entry", $data->ref_no, $data->total_amount, $dept_head, "expense/panel/journalrequest.php", $modify_by);
			$approvalProcessFail = 1;
			$sts_dtls            = "Approved";
		} else if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && in_array($modify_by, $sectapprvrid)) {
			mysqli_query($con, "UPDATE exp_journal_approval set `depthd_status`='1',`depthd_id`='$modify_by',`depthd_appv_dt`='$createdDateTime',`depthd_apprv_rsn`='$descp',dpthd_ipaddr='$user_ip' WHERE journal_id='$jrnlExpentryId' AND `pro_co_status`='1'");
			$notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
			sendWfnotification($con, $notmsg, $jrnlExpentryId, "Journal Entry", $data->ref_no, $data->total_amount, $commempid, "expense/panel/journalrequest.php", $modify_by);
			$approvalProcessFail = 1;
			$sts_dtls            = "Approved";
		} else if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && in_array($modify_by, $sectapprvrid)) {
			mysqli_query($con, "UPDATE exp_journal_approval set `depthd_status`='1',`depthd_id`='$modify_by',`depthd_appv_dt`='$createdDateTime',`depthd_apprv_rsn`='$descp',dpthd_ipaddr='$user_ip' WHERE journal_id='$jrnlExpentryId'");
			$notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
			sendWfnotification($con, $notmsg, $jrnlExpentryId, "Journal Entry", $data->ref_no, $data->total_amount, $commempid, "expense/panel/journalrequest.php", $modify_by);
			$approvalProcessFail = 1;
			$sts_dtls            = "Approved";
		} else if ($fetchqapprv->depthd_status == "1" && in_array($sessionid, $commempid)) {
			$sql_cnt = mysqli_query($con, "SELECT id FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId' AND `depthd_status`='1' AND `comm_emp_status`='0'");
			if (mysqli_num_rows($sql_cnt) == 1) {
				mysqli_query($con, "UPDATE exp_journal_approval SET `comm_emp_status`='1',`comm_emp_id`='$modify_by',`comm_emp_appv_dt`='$createdDateTime',`comm_emp_apprv_rsn`='$descp',comemp_ipaddr='$user_ip'  WHERE journal_id='$jrnlExpentryId'");
				mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='9', lastUpdateDt = '$createdDateTime' WHERE id='$jrnlExpentryId'");

				$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
				sendWfnotification($con, $notmsg, $jrnlExpentryId, "Journal Entry", $data->ref_no, $totlamnt, array('1', '42', '895'), "expense/panel/journalrequest.php", $sessionid);
				$approvalProcessFail = 1;
			}
			$sts_dtls            = "Approved";
		} else if ($data->finl_aprvl == "9" && $fetchqapprv->comm_emp_status == "1" && in_array($sessionid, array('1', '42', '895'))) {
			$sql_cnt = mysqli_query($con, "SELECT id FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId' AND `comm_emp_status`='1' AND final_apv_status='0'");
			if (mysqli_num_rows($sql_cnt) == 1) {
				mysqli_query($con, "UPDATE exp_journal_approval SET `final_apv_status`='1',`final_apv_id`='$modify_by',`final_apv_dt`='$createdDateTime',`final_apv_msg`='$descp',final_apv_ipadrs='$user_ip'  WHERE journal_id='$jrnlExpentryId'");
				mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1', lastUpdateDt = '$createdDateTime' WHERE id='$jrnlExpentryId'");

				// Legacy Final Ledger Entry
				$exp_result = mysqli_query($con, "SELECT * FROM `exp_journal_expenditure` WHERE `journal_id`='$jrnlExpentryId'");
				while ($row = mysqli_fetch_object($exp_result)) {
					mysqli_query($con, "INSERT INTO exp_employee_ledger(`dt`,`empname`,`amount`,`amnttyp`,`tblnm`,`refid`,`org`,`projectnm`,`expense_reasons`,`expense_reasons_subgroup`,`created_by`,`created_on`) VALUES ('$data->dt','$data->employee_name','$row->amount','credit','exp_journal_entry','$jrnlExpentryId','$data->organisation','$data->project','$row->expense_reasons','$row->expense_reasons_subgroup','$data->created_by','$data->created_on')");

					mysqli_query($con, "INSERT INTO `exp_head_stmt` (`refid`, `enteredfor`, `enteredfor_empcode`, `project`, `subproject`, `expense_reasons`, `dt`, `organisation`, `amount`, `amnttyp`, `tblnm`, `created_by`, `created_on`) VALUES ('$jrnlExpentryId', '$data->employee_name', '$data->enteredfor_empcode', '$data->project', '$data->subproject', '$row->expense_reasons', '$data->dt', '$data->organisation', '$row->amount', 'credit', 'exp_journal_entry', '$data->created_by', '$data->created_on')");
				}

				$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " Final Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
				sendWfnotification($con, $notmsg, $jrnlExpentryId, "Journal Entry", $data->ref_no, $totlamnt, $data->created_by, "expense/panel/journalrequest.php", $sessionid);
				$approvalProcessFail = 1;
			}
			$sts_dtls            = "Final Approval";
		}

		if ($approvalProcessFail == 1) {
			echo json_encode(array('status' => 'success', 'message' => 'Journal Expense Approved Successfully.'));
			exit;
		}
	}

	// ==========================================
	// EXECUTE NEW APPROVAL STAGE
	// ==========================================
	if ($new_stage !== null) {
		mysqli_begin_transaction($con);
		try {
			mysqli_query($con, "INSERT INTO exp_journal_approval_new (jrnl_id, emp_type, aprvl_msg, aprvl_ip, aprvl_stg, action, aprvl_id, created_on) VALUES ('$jrnlExpentryId', '$emp_type', '$descp', '$user_ip', '$new_stage', 'Approved', '$sessionid', '$createdDateTime')");

			if ($new_stage == 9) {
				mysqli_query($con, "UPDATE exp_journal_approval SET comm_emp_status='1', comm_emp_id='$sessionid', comm_emp_appv_dt='$createdDateTime', comm_emp_apprv_rsn='$descp', comemp_ipaddr='$user_ip' WHERE journal_id='$jrnlExpentryId'");
				mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='9' ,lastUpdateDt = '$createdDateTime'  WHERE id='$jrnlExpentryId'");
			}

			if ($new_stage == 3) {
				mysqli_query($con, "UPDATE exp_journal_approval SET final_apv_status='1', final_apv_id='$sessionid', final_apv_dt='$createdDateTime', final_apv_msg='$descp', final_apv_ipadrs='$user_ip' WHERE journal_id='$jrnlExpentryId'");
				mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1', lastUpdateDt = '$createdDateTime' WHERE id='$jrnlExpentryId'");
			}

			if ($do_final_processing) {
				$exp_result = mysqli_query($con, "SELECT * FROM exp_journal_expenditure WHERE journal_id='$jrnlExpentryId'");
				while ($row = mysqli_fetch_object($exp_result)) {
					mysqli_query($con, "INSERT INTO exp_employee_ledger (dt, empname, amount, amnttyp, tblnm, refid, org, projectnm, expense_reasons, expense_reasons_subgroup, created_by, created_on) VALUES ('$data->dt', '$data->employee_name', '$row->amount', 'credit', 'exp_journal_entry', '$jrnlExpentryId', '$data->organisation', '$data->project', '$row->expense_reasons', '$row->expense_reasons_subgroup', '$data->created_by', '$data->created_on')");

					mysqli_query($con, "INSERT INTO exp_head_stmt (refid, enteredfor, enteredfor_empcode, project, subproject, expense_reasons, dt, organisation, amount, amnttyp, tblnm, created_by, created_on) VALUES ('$jrnlExpentryId', '$data->employee_name', '$data->enteredfor_empcode', '$data->project', '$data->subproject', '$row->expense_reasons', '$data->dt', '$data->organisation', '$row->amount', 'credit', 'exp_journal_entry', '$data->created_by', '$data->created_on')");
				}
			}

			// Notification Logic for New Stages
			if ($new_stage == 1) {
				$notify_to = $sectapprvrid;
			} else if ($new_stage == 2) {
				$notify_to = $commempid;
			} else if ($new_stage == 9) {
				$notify_to = array('1', '895', '42');
			} else if ($new_stage == 3) {
				$notify_to = $data->created_by;
			}

			$notificationmsg = "Expense no {$data->ref_no} of Rs.{$totlamnt} {$status_type} By {$_SESSION['ERP_SESS_FULLNAME']}. Pending for Verification from your Side.";

			if ($notify_to) {
				if (is_array($notify_to)) {
					foreach ($notify_to as $notifyUserId) {
						saveNotice($con, $jrnlExpentryId, 'Journal Entry', "$data->ref_no", "expense/JournalExpense/vwJournalExpenseEntry.php?id=$jrnlExpentryId&prv=lst3", "$totlamnt", $notificationmsg, $notifyUserId, $sessionid, $createdDateTime);
					}
				} else {
					saveNotice($con, $jrnlExpentryId, 'Journal Entry', "$data->ref_no", "expense/JournalExpense/vwJournalExpenseEntry.php?id=$jrnlExpentryId&prv=lst3", "$totlamnt", $notificationmsg, $notify_to, $sessionid, $createdDateTime);
				}
			}
			// All Activity Details || Santosh
			$sub_sub_module2 = "Journal Expense Entry Details";
			$module_dtls     = "expense/JournalExpense/vwJournalExpenseEntry.php?id=" . $jrnlExpentryId;
			storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);
			// end 
			mysqli_commit($con);
			$approvalProcessFail = 1;
			echo json_encode(array('status' => 'success', 'message' => 'Journal Expense Approved Successfully.'));
		} catch (Exception $e) {
			mysqli_rollback($con);
			echo json_encode(array('status' => 'error', 'message' => 'Approval process failed: ' . $e->getMessage()));
		}
	}

	if ($approvalProcessFail == 0) {
		echo json_encode(array('status' => 'error', 'message' => 'Unable to process approval for this stage or you are not an authorized approver.'));
	}
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'RejectSubmit') {

	// 1. Validation for PHP 5.6 compatibility (array() instead of [])
	$required_fields = array(
		'jrnlExpentryId' => 'Journal Expense ID',
		'cancel_rf'      => 'Rejection Message'
	);

	foreach ($required_fields as $key => $label) {
		if (!isset($_POST[$key]) || trim($_POST[$key]) === '') {
			echo json_encode(array('status' => 'error', 'message' => "$label is required."));
			exit;
		}
	}

	$jrnlExpentryId = $_POST['jrnlExpentryId'];
	$reason = mysqli_real_escape_string($con, $_POST['cancel_rf']);
	$modify_by = $sessionid; // Consistency for Legacy flow

	// 2. Fetch main journal entry
	$entry_res = mysqli_query($con, "SELECT * FROM exp_journal_entry WHERE status='1' AND id='$jrnlExpentryId' LIMIT 1");
	if (!$entry_res || mysqli_num_rows($entry_res) === 0) {
		echo json_encode(array('status' => 'error', 'message' => "Invalid or inactive journal entry."));
		exit;
	}

	$data = mysqli_fetch_object($entry_res);
	$totlamnt = $data->total_amount;

	// 3. Determine committee approvers
	$commempid = ($data->organisation == "5") ? array('740') : array('536', '1215');

	// 4. Fetch employee hierarchy
	$empDetails = $db->getEmployeeDetails($data->entered_by);
	$emp_type   = $empDetails['emp_type'];
	$prj_co     = $empDetails['prj_co_id'];
	$dept_head  = $empDetails['dept_head_id'];

	// First Approver
	$frstapprvrid = ($emp_type == "0") ? $prj_co : null;

	// Dept Head Approver (single/multiple)
	$sectapprvrid = array();
	if ($dept_head == '1') {
		$secsql = mysqli_query($con, "SELECT id FROM mstr_emp WHERE id IN ('1','42')");
		while ($tmp = mysqli_fetch_object($secsql)) {
			$sectapprvrid[] = $tmp->id;
		}
	} else {
		$sectapprvrid[] = $dept_head;
	}

	// 5. Get latest approval stage (Replacing ?? for PHP 5.6)
	$latest_apprvl_res = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$jrnlExpentryId' ORDER BY id DESC LIMIT 1");
	$latest_apprvl = mysqli_fetch_object($latest_apprvl_res);
	$current_stage = (isset($latest_apprvl->aprvl_stg)) ? $latest_apprvl->aprvl_stg : "0";

	$validRejection = false;
	$approvalProcessFail = 0;

	// ==========================================
	// PATH A: NEW FLOW REJECTION (is_new == 1)
	// ==========================================
	if ($data->is_new == '1') {
		if ($current_stage == "0" && $emp_type == "0" && $frstapprvrid == $sessionid) {
			$validRejection = true;
		} elseif ($current_stage == "1" && $emp_type == "0" && in_array($sessionid, $sectapprvrid)) {
			$validRejection = true;
		} elseif (($current_stage == "0" || $current_stage == "1") && $emp_type == "1" && in_array($sessionid, $sectapprvrid)) {
			$validRejection = true;
		} elseif ($current_stage == "2" && in_array($sessionid, $commempid)) {
			$validRejection = true;
		} elseif ($current_stage == "9" && in_array($sessionid, array('1', '895', '42'))) {
			$validRejection = true;
		}
	}
	// ==========================================
	// PATH B: LEGACY FLOW REJECTION (is_new != 1)
	// ==========================================
	else {
		$sqlLegacy = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId'");
		$legacy = mysqli_fetch_object($sqlLegacy);

		if ($emp_type == "0" && $legacy->pro_co_status == "0" && $frstapprvrid == $modify_by) {
			mysqli_query($con, "UPDATE exp_journal_approval SET `pro_co_status`='2', `pro_co_id`='$modify_by', `pro_co_appv_dt`='$createdDateTime', `pro_co_apprv_rsn`='$reason', `prjcr_ipaddr`='$user_ip' WHERE journal_id='$jrnlExpentryId'");
			$validRejection = true;
		} else if ($legacy->depthd_status == "0" && in_array($modify_by, $sectapprvrid)) {
			mysqli_query($con, "UPDATE exp_journal_approval SET `depthd_status`='2', `depthd_id`='$modify_by', `depthd_appv_dt`='$createdDateTime', `depthd_apprv_rsn`='$reason', `dpthd_ipaddr`='$user_ip' WHERE journal_id='$jrnlExpentryId'");
			$validRejection = true;
		} else if ($legacy->depthd_status == "1" && $legacy->comm_emp_status == "0" && in_array($sessionid, $commempid)) {
			mysqli_query($con, "UPDATE exp_journal_approval SET `comm_emp_status`='2', `comm_emp_id`='$modify_by', `comm_emp_appv_dt`='$createdDateTime', `comm_emp_apprv_rsn`='$reason', `comemp_ipaddr`='$user_ip' WHERE journal_id='$jrnlExpentryId'");
			$validRejection = true;
		} else if ($data->finl_aprvl == "9" && in_array($sessionid, array('1', '895', '42'))) {
			mysqli_query($con, "UPDATE exp_journal_approval SET `final_apv_status`='2', `final_apv_id`='$modify_by', `final_apv_dt`='$createdDateTime', `final_apv_msg`='$reason', `final_apv_ipadrs`='$user_ip' WHERE journal_id='$jrnlExpentryId'");
			$validRejection = true;
		}

		if ($validRejection) {
			mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='2' , lastUpdateDt = '$createdDateTime' WHERE id='$jrnlExpentryId'");
			$notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " Rejected By " . $_SESSION['ERP_SESS_FULLNAME'];
			sendWfnotification($con, $notmsg, $jrnlExpentryId, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/canceljournallist.php", $modify_by);

			echo json_encode(array('status' => 'success', 'message' => 'Journal Expense Rejected successfully.'));
			exit;
		}
	}

	if (!$validRejection) {
		echo json_encode(array('status' => 'error', 'message' => "You are not authorized to reject this journal entry at this stage."));
		exit;
	}

	// 6. Execute New Flow Rejection
	mysqli_begin_transaction($con);
	try {
		if ($data->is_new == '1') {
			// Insert rejection into history table
			mysqli_query($con, "INSERT INTO exp_journal_approval_new (jrnl_id, emp_type, aprvl_msg, aprvl_ip, aprvl_stg, action, aprvl_id, created_on) VALUES ('$jrnlExpentryId', '$emp_type', '$reason', '$user_ip', '88', 'Rejected', '$sessionid', '$createdDateTime')");

			// Update main status to 2 (Rejected)
			mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='2', lastUpdateDt = '$createdDateTime' WHERE id='$jrnlExpentryId'");

			// Send Notification to Initiator
			$notificationmsg = "Expense no {$data->ref_no} of Rs.{$totlamnt} Rejected By {$_SESSION['ERP_SESS_FULLNAME']}";
			saveNotice($con, $jrnlExpentryId, 'Journal Entry', $data->ref_no, "expense/JournalExpense/vwJournalExpenseEntry.php?id=$jrnlExpentryId", $totlamnt, $notificationmsg, $data->created_by, $sessionid, $createdDateTime);
		}
		// All Activity Details || Santosh
		$sub_sub_module2 = "Journal Expense Entry Details";
		$sts_dtls        = "Rejected";
		$module_dtls     = "expense/JournalExpense/vwJournalExpenseEntry.php?id=" . $jrnlExpentryId;
		storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);
		// end
		mysqli_commit($con);
		echo json_encode(array('status' => 'success', 'message' => 'Journal Expense Rejected successfully.'));
	} catch (Exception $e) {
		mysqli_rollback($con);
		echo json_encode(array('status' => 'error', 'message' => 'Rejection process failed: ' . $e->getMessage()));
	}
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'RecheckSubmit') {

	// 1. Validation for PHP 5.6 compatibility
	$required_fields = array(
		'jrnlExpentryId' => 'Journal Expense ID',
		'rechk_msg'      => 'Recheck Message'
	);

	foreach ($required_fields as $key => $label) {
		if (!isset($_POST[$key]) || trim($_POST[$key]) === '') {
			echo json_encode(array('status' => 'error', 'message' => "$label is required."));
			exit;
		}
	}

	$jrnlExpentryId = $_POST['jrnlExpentryId'];
	$reason = mysqli_real_escape_string($con, $_POST['rechk_msg']);
	$modify_by = $sessionid; // Standardizing session ID

	// 2. Fetch main journal entry
	$entry_res = mysqli_query($con, "SELECT * FROM exp_journal_entry WHERE status='1' AND id='$jrnlExpentryId' LIMIT 1");
	if (!$entry_res || mysqli_num_rows($entry_res) === 0) {
		echo json_encode(array('status' => 'error', 'message' => "Invalid or inactive journal entry."));
		exit;
	}

	$data = mysqli_fetch_object($entry_res);
	$totlamnt = $data->total_amount;

	// 3. Determine committee approvers
	$commempid = ($data->organisation == "5") ? array('740') : array('536', '1215');

	// 4. Fetch employee hierarchy
	$empDetails = $db->getEmployeeDetails($data->entered_by);
	$emp_type   = $empDetails['emp_type'];
	$prj_co     = $empDetails['prj_co_id'];
	$dept_head  = $empDetails['dept_head_id'];

	// Define Approver logic
	$frstapprvrid = ($emp_type == "0") ? $prj_co : null;
	$sectapprvrid = array();
	if ($dept_head == '1') {
		$secsql = mysqli_query($con, "SELECT id FROM mstr_emp WHERE id IN ('1','42')");
		while ($tmp = mysqli_fetch_object($secsql)) {
			$sectapprvrid[] = $tmp->id;
		}
	} else {
		$sectapprvrid[] = $dept_head;
	}

	// 5. Get latest stage (PHP 5.6 Fix)
	$latest_apprvl_res = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$jrnlExpentryId' ORDER BY id DESC LIMIT 1");
	$latest_apprvl = mysqli_fetch_object($latest_apprvl_res);
	$current_stage = (isset($latest_apprvl->aprvl_stg)) ? $latest_apprvl->aprvl_stg : "0";

	$validRecheck = false;
	$approvalProcessFail = 0;

	// ==========================================
	// PATH A: NEW FLOW RECHECK (is_new == 1)
	// ==========================================
	if ($data->is_new == '1') {
		if ($current_stage == "0" && $emp_type == "0" && $frstapprvrid == $sessionid) {
			$validRecheck = true;
		} elseif ($current_stage == "1" && $emp_type == "0" && in_array($sessionid, $sectapprvrid)) {
			$validRecheck = true;
		} elseif (($current_stage == "0" || $current_stage == "1") && $emp_type == "1" && in_array($sessionid, $sectapprvrid)) {
			$validRecheck = true;
		} elseif ($current_stage == "2" && in_array($sessionid, $commempid)) {
			$validRecheck = true;
		} elseif ($current_stage == "9" && in_array($sessionid, array('1', '895', '42'))) {
			$validRecheck = true;
		}
	} else {
		$sqlLegacy = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId'");
		$legacy = mysqli_fetch_object($sqlLegacy);

		// Check if current user is an authorized approver for this record
		if (($emp_type == "0" && $frstapprvrid == $modify_by) ||
			(in_array($modify_by, $sectapprvrid)) ||
			(in_array($sessionid, $commempid)) ||
			(in_array($sessionid, array('1', '895', '42')))
		) {

			mysqli_begin_transaction($con);
			try {
				// 1. Archive current status
				mysqli_query($con, "INSERT INTO exp_journal_approval_rej (`journal_id`,`pro_co_status`,`pro_co_id`,`pro_co_appv_dt`,`pro_co_apprv_rsn`,`prjcr_ipaddr`,`depthd_status`,`depthd_id`,`depthd_appv_dt`,`depthd_apprv_rsn`,`dpthd_ipaddr`,`comm_emp_status`,`comm_emp_id`,`comm_emp_appv_dt`,`comm_emp_apprv_rsn`,`comemp_ipaddr`) 
                                    SELECT `journal_id`,`pro_co_status`,`pro_co_id`,`pro_co_appv_dt`,`pro_co_apprv_rsn`,`prjcr_ipaddr`,`depthd_status`,`depthd_id`,`depthd_appv_dt`,`depthd_apprv_rsn`,`dpthd_ipaddr`,`comm_emp_status`,`comm_emp_id`,`comm_emp_appv_dt`,`comm_emp_apprv_rsn`,`comemp_ipaddr` 
                                    FROM exp_journal_approval WHERE `journal_id`='$jrnlExpentryId'");

				// 2. Clear current approval row for resubmission
				mysqli_query($con, "UPDATE exp_journal_approval SET `pro_co_status`='', `pro_co_id`='', `pro_co_appv_dt`='', `pro_co_apprv_rsn`='', `prjcr_ipaddr`='', `depthd_status`='', `depthd_id`='', `depthd_appv_dt`='', `depthd_apprv_rsn`='', `dpthd_ipaddr`='', `comm_emp_status`='', `comm_emp_id`='', `comm_emp_appv_dt`='', `comm_emp_apprv_rsn`='', `comemp_ipaddr`='', `final_apv_status`='', `final_apv_id`='', `final_apv_dt`='', `final_apv_msg`='', `final_apv_ipadrs`='' WHERE journal_id='$jrnlExpentryId'");

				// 3. Update main journal status to 3 (Rechecked)
				mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='3', lastUpdateDt = '$createdDateTime' WHERE id='$jrnlExpentryId'");

				$notmsg = "Expense no " . $data->ref_no . " of Rs." . $data->total_amount . " Rechecked By " . $_SESSION['ERP_SESS_FULLNAME'];
				sendWfnotification($con, $notmsg, $jrnlExpentryId, "Journal Entry", $data->ref_no, $data->total_amount, $data->created_by, "expense/panel/journalrequest.php", $modify_by);

				mysqli_commit($con);
				echo json_encode(array('status' => 'success', 'message' => 'Journal Expense marked for recheck.'));
				exit;
			} catch (Exception $e) {
				mysqli_rollback($con);
				echo json_encode(array('status' => 'error', 'message' => 'Legacy recheck failed.'));
				exit;
			}
		}
	}

	if (!$validRecheck) {
		echo json_encode(array('status' => 'error', 'message' => "You are not authorized to recheck this journal entry at this stage."));
		exit;
	}

	// 6. Execute New Flow Recheck
	mysqli_begin_transaction($con);
	try {
		if ($data->is_new == '1') {
			// Log recheck action in New history table
			mysqli_query($con, "INSERT INTO exp_journal_approval_new (jrnl_id, emp_type, aprvl_msg, aprvl_ip, aprvl_stg, action, aprvl_id, created_on) VALUES ('$jrnlExpentryId', '$emp_type', '$reason', '$user_ip', '99', 'Recheck', '$sessionid', '$createdDateTime')");

			// Update main journal status to 3 (Rechecked)
			mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='3', lastUpdateDt = '$createdDateTime' WHERE id='$jrnlExpentryId'");

			// Notify Initiator
			$notificationmsg = "Expense no {$data->ref_no} of Rs.{$totlamnt} Rechecked (Returned) By {$_SESSION['ERP_SESS_FULLNAME']}";
			saveNotice($con, $jrnlExpentryId, 'Journal Entry', $data->ref_no, "expense/JournalExpense/vwJournalExpenseEntry.php?id=$jrnlExpentryId", $totlamnt, $notificationmsg, $data->created_by, $sessionid, $createdDateTime);
		}
		// All Activity Details || Santosh
		$sub_sub_module2 = "Journal Expense Entry Details";
		$sts_dtls        = "Rechecked";
		$module_dtls     = "expense/JournalExpense/vwJournalExpenseEntry.php?id=" . $jrnlExpentryId;
		storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);
		// end
		mysqli_commit($con);
		echo json_encode(array('status' => 'success', 'message' => 'Journal Expense marked for recheck.'));
	} catch (Exception $e) {
		mysqli_rollback($con);
		echo json_encode(array('status' => 'error', 'message' => 'Recheck process failed: ' . $e->getMessage()));
	}
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['formType']) && $_POST['formType'] === 'UpdateWithApprove') {
	mysqli_begin_transaction($con);

	try {
		// Sanitize input & Fetch Designation (PHP 5.6 Compatibility)
		$designation = $db->shownamefromidAlt("designation", "mstr_emp", "id =$sessionid");
		$totlamnt = mysqli_real_escape_string($con, isset($_POST['expenseTotalAmount']) ? $_POST['expenseTotalAmount'] : 0);
		$jrnlExpentryId = isset($_POST['jrnlExpentryId']) ? $_POST['jrnlExpentryId'] : '';
		$jrnlExpentryEntDate = isset($_POST['jrnlExpentryEntDate']) ? $_POST['jrnlExpentryEntDate'] : '';
		$descp = mysqli_real_escape_string($con, isset($_POST['Modiappr_msg']) ? $_POST['Modiappr_msg'] : '');
		$appv_res =  mysqli_real_escape_string($con, isset($_POST['Modiappr_msg']) ? $_POST['Modiappr_msg'] : '');

		// Validate required fields
		$required_fields = array(
			'jrnlExpentryId' => 'Journal Expense Primary Key',
			'Modiappr_msg' => 'Approver Description',
		);

		foreach ($required_fields as $field => $label) {
			if (empty($_POST[$field])) {
				throw new Exception("$label is missing in form submission.");
			}
		}

		if ($totlamnt == 0) {
			throw new Exception("Expense Total Request Amount can't be Zero (0).");
		}
		// 1. Insert into Journal History
		$insertJournalHistoryQuery = "INSERT INTO exp_jrnl_hstry (`journal_id`, `total_amount`, `modify_by`, `designation`, `updt_on`)  VALUES ('$jrnlExpentryId', '$totlamnt', '$sessionid', '$designation', '$createdDateTime')";
		if (!mysqli_query($con, $insertJournalHistoryQuery)) {
			throw new Exception("Failed to insert into journal history.");
		}
		$last_history_id = mysqli_insert_id($con);

		// 2. Process expense rows (Compatible Array Fetching)
		$ExpanditureId  = isset($_POST['ExpanditureId'])  ? array_values($_POST['ExpanditureId'])  : array();
		$expenseHead    = isset($_POST['expenseHead'])    ? array_values($_POST['expenseHead'])    : array();
		$expenseHeadSub = isset($_POST['expenseHeadSub']) ? array_values($_POST['expenseHeadSub']) : array();
		$expenseDate    = isset($_POST['expenseDate'])    ? array_values($_POST['expenseDate'])    : array();
		$expenseRemark  = isset($_POST['expenseRemark'])  ? array_values($_POST['expenseRemark'])  : array();
		$amount         = isset($_POST['amount'])         ? array_values($_POST['amount'])         : array();
		$patty_request_no = isset($_POST['patty_pay_id']) ? array_values($_POST['patty_pay_id']) : array();

		$rowsInserted = 0;

		foreach ($expenseHead as $index => $head) {
			$ExpRowId = isset($ExpanditureId[$index])  ? $ExpanditureId[$index]  : '';
			$subHead  = isset($expenseHeadSub[$index]) ? $expenseHeadSub[$index] : '';
			$rawDate  = isset($expenseDate[$index])    ? $expenseDate[$index]    : '';
			$remark   = isset($expenseRemark[$index])  ? mysqli_real_escape_string($con, $expenseRemark[$index]) : '';
			$pattyRequestNo = isset($patty_request_no[$index]) ? $patty_request_no[$index] : '';
			$amt      = isset($amount[$index])         ? $amount[$index]         : 0;
			if (!is_numeric($amt) || $amt < 0) {  // Zero amount Validation is Removed as per the Requrment (Issue raised by the Balbir sir in 2nd stage group)
				throw new Exception("Amount is not Valid: " . $amt);
			}

			// Date Normalization Logic
			if (!empty($rawDate)) {
				$dateTime = DateTime::createFromFormat('d-m-Y', $rawDate);
				if (!$dateTime) throw new Exception("Invalid date format in row " . ($index + 1));

				$formatted_date = $dateTime->format('Y-m-d');
				$dateTime->setTime(0, 0, 0);

				// Entry Date Comparison
				$entryDateObj = DateTime::createFromFormat('d-m-Y H:i:s', $jrnlExpentryEntDate);
				if (!$entryDateObj) $entryDateObj = new DateTime($jrnlExpentryEntDate);
				$entryDateObj->setTime(0, 0, 0);

				$specialCutoff = new DateTime('2026-04-01');

				if ($dateTime > $entryDateObj) {
					throw new Exception("Expense date cannot be a future date (Row " . ($index + 1) . ").");
				}

				if ($entryDateObj > $specialCutoff) {
					$minDate = clone $entryDateObj;
					$minDate->modify('-30 days');
					if ($dateTime < $minDate) {
						throw new Exception("Expense date older than 30 days not allowed (Row " . ($index + 1) . ").");
					}
				}
			} else {
				throw new Exception("Date is required for row " . ($index + 1));
			}

			// 3. Update Line Items
			$insertAppend = "INSERT INTO exp_journal_append_hstry (`jid`, `jrnl_hsty_id`, `exp_date`, `amnt`, `rsn`, `sub_rsn`,patty_request_no)  VALUES ('$jrnlExpentryId', '$last_history_id', '$formatted_date', '$amt', '$head', '$subHead','$pattyRequestNo')";
			mysqli_query($con, $insertAppend);

			$updateExp = "UPDATE exp_journal_expenditure SET `amount`='$amt', `expense_reasons`='$head', `expense_reasons_subgroup`='$subHead', `exp_dt`='$formatted_date', `remark`='$remark',`patty_request_no`='$pattyRequestNo' WHERE id='$ExpRowId' AND journal_id='$jrnlExpentryId'";
			mysqli_query($con, $updateExp);

			$rowsInserted++;
		}

		// 4. Update Total Amount in Main Entry
		mysqli_query($con, "UPDATE exp_journal_entry SET `total_amount`='$totlamnt', lastUpdateDt = '$createdDateTime' WHERE id='$jrnlExpentryId'");

		// 5. Workflow Stage Determination
		$data_res = mysqli_query($con, "SELECT * FROM exp_journal_entry WHERE id='$jrnlExpentryId' LIMIT 1");
		$data = mysqli_fetch_object($data_res);

		$empDetails = $db->getEmployeeDetails($data->entered_by);
		$commempid = ($data->organisation == "5") ? array('740') : array('536', '1215');

		$prj_co    = $empDetails['prj_co_id'];
		$dept_head = $empDetails['dept_head_id'];
		$emp_type  = $empDetails['emp_type'];
		$frstapprvrid = ($emp_type == "0") ? $prj_co : null;

		$sectapprvrid = array();
		if ($dept_head == '1') {
			$secsql = mysqli_query($con, "SELECT id FROM mstr_emp WHERE id IN ('1','42')");
			while ($tmp = mysqli_fetch_object($secsql)) {
				$sectapprvrid[] = $tmp->id;
			}
		} else {
			$sectapprvrid[] = $dept_head;
		}

		$latest_app_res = mysqli_query($con, "SELECT aprvl_stg FROM exp_journal_approval_new WHERE jrnl_id='$jrnlExpentryId' ORDER BY id DESC LIMIT 1");
		$latest_app = mysqli_fetch_object($latest_app_res);
		$current_stage = (isset($latest_app->aprvl_stg)) ? $latest_app->aprvl_stg : "0";

		$new_stage = null;
		$do_final_processing = false;
		$status_type = "Modified & Approved";

		if ($data->is_new == '1') {
			if ($current_stage == "0" && $emp_type == "0" && $frstapprvrid == $sessionid) $new_stage = 1;
			elseif ($current_stage == "1" && $emp_type == "0" && in_array($sessionid, $sectapprvrid)) $new_stage = 2;
			elseif (($current_stage == "0" || $current_stage == "1") && $emp_type == "1" && in_array($sessionid, $sectapprvrid)) $new_stage = 2;
			elseif ($current_stage == "2" && in_array($sessionid, $commempid)) $new_stage = 9;
			elseif ($current_stage == "9" && in_array($sessionid, array('1', '895', '42'))) {
				$new_stage = 3;
				$do_final_processing = true;
			}

			if ($new_stage !== null) {

				$insertApp = "INSERT INTO exp_journal_approval_new (jrnl_id, emp_type, aprvl_msg, aprvl_ip, aprvl_stg, action, aprvl_id, created_on) VALUES ('$jrnlExpentryId', '$emp_type', '$descp', '$user_ip', '$new_stage', '$status_type', '$sessionid', '$createdDateTime')";
				mysqli_query($con, $insertApp);

				if ($new_stage == 9) {
					mysqli_query($con, "UPDATE exp_journal_approval SET comm_emp_status='1', comm_emp_id='$sessionid', comm_emp_appv_dt='$createdDateTime', comm_emp_apprv_rsn='$descp', comemp_ipaddr='$user_ip' WHERE journal_id='$jrnlExpentryId'");
					mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='9', lastUpdateDt = '$createdDateTime' WHERE id='$jrnlExpentryId'");
				}

				if ($new_stage == 3) {
					mysqli_query($con, "UPDATE exp_journal_approval SET final_apv_status='1', final_apv_id='$sessionid', final_apv_dt='$createdDateTime', final_apv_msg='$descp', final_apv_ipadrs='$user_ip' WHERE journal_id='$jrnlExpentryId'");
					mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1', lastUpdateDt = '$createdDateTime' WHERE id='$jrnlExpentryId'");
				}

				if ($do_final_processing) {
					$exp_result = mysqli_query($con, "SELECT * FROM exp_journal_expenditure WHERE journal_id='$jrnlExpentryId'");
					while ($row = mysqli_fetch_object($exp_result)) {
						mysqli_query($con, "INSERT INTO exp_employee_ledger (dt, empname, amount, amnttyp, tblnm, refid, org, projectnm, expense_reasons, expense_reasons_subgroup, created_by, created_on) VALUES ('$data->dt', '$data->employee_name', '$row->amount', 'credit', 'exp_journal_entry', '$jrnlExpentryId', '$data->organisation', '$data->project', '$row->expense_reasons', '$row->expense_reasons_subgroup', '$data->created_by', '$data->created_on')");

						mysqli_query($con, "INSERT INTO exp_head_stmt (refid, enteredfor, enteredfor_empcode, project, subproject, expense_reasons, dt, organisation, amount, amnttyp, tblnm, created_by, created_on) VALUES ('$jrnlExpentryId', '$data->employee_name', '$data->enteredfor_empcode', '$data->project', '$data->subproject', '$row->expense_reasons', '$data->dt', '$data->organisation', '$row->amount', 'credit', 'exp_journal_entry', '$data->created_by', '$data->created_on')");
					}
				}

				// Notification Routing
				$notify_to = array();
				if ($new_stage == 1) $notify_to = $sectapprvrid;
				else if ($new_stage == 2) $notify_to = $commempid;
				else if ($new_stage == 9) $notify_to = array('1', '895', '42');
				else if ($new_stage == 3) $notify_to = array($data->created_by);

				$not_msg = "Expense no {$data->ref_no} of Rs.{$totlamnt} {$status_type} By {$_SESSION['ERP_SESS_FULLNAME']}.";
				foreach ($notify_to as $uid) {
					saveNotice($con, $jrnlExpentryId, 'Journal Entry', $data->ref_no, "expense/JournalExpense/vwJournalExpenseEntry.php?id=$jrnlExpentryId", $totlamnt, $not_msg, $uid, $sessionid, $createdDateTime);
				}

				mysqli_commit($con);
				echo json_encode(array('status' => 'success', 'message' => 'Modified & Approved successfully.'));
			} else {
				throw new Exception("Authorization failed for this stage.");
			}
		} else {
			$sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId'");
			$fetchqapprv = mysqli_fetch_object($sql);

			if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetchqapprv->depthd_status == "0" && $frstapprvrid == $modify_by) {
				$prjco = 1;
				$sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId' AND `pro_co_status`='0'");
				$cnt = mysqli_num_rows($sql);
				if ($cnt == 1) {
					$sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `pro_co_status`='1',`pro_co_id`='$sessionid',`pro_co_appv_dt`='$createdDateTime',`pro_co_apprv_rsn`='$appv_res',prjcr_ipaddr='$user_ip' WHERE journal_id='$jrnlExpentryId' AND `pro_co_status`='0'");
				}
				$status_type = "Modified and Approved";
				$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
				sendWfnotification($con, $notmsg, $jrnlExpentryId, "Journal Entry", $data->ref_no, $totlamnt, $dept_head, "expense/panel/journalrequest.php", $sessionid);
			} else if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $sectapprvrid == $modify_by) {
				$depthead = 1;
				$sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId' AND `pro_co_status`='1' AND `depthd_status`='0'");
				$cnt = mysqli_num_rows($sql);
				if ($cnt == 1) {
					$sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `depthd_status`='1',`depthd_id`='$sessionid',`depthd_appv_dt`='$createdDateTime',`depthd_apprv_rsn`='$appv_res',dpthd_ipaddr='$user_ip' WHERE journal_id='$jrnlExpentryId' AND `pro_co_status`='1' AND `depthd_status`='0'");
				}

				$status_type = "Modified and Approved";
				$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
				sendWfnotification($con, $notmsg, $jrnlExpentryId, "Journal Entry", $data->ref_no, $totlamnt, "536", "expense/panel/journalrequest.php", $sessionid);
			} else if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $sectapprvrid == $modify_by) {
				$depthead = 1;
				$orgn = $_POST['orgnstn'];
				$qry = mysqli_query($con, "UPDATE exp_journal_entry SET organisation='$orgn', lastUpdateDt = '$createdDateTime' WHERE `status`='1'  AND id='$jrnlExpentryId'");
				$sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId'");
				$cnt = mysqli_num_rows($sql);
				if ($cnt == 1) {
					$sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `depthd_status`='1',`depthd_id`='$sessionid',`depthd_appv_dt`='$createdDateTime',`depthd_apprv_rsn`='$appv_res',dpthd_ipaddr='$user_ip' WHERE journal_id='$jrnlExpentryId' AND `depthd_status`='0'");
				}

				$status_type = "Modified and Approved";
				$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
				sendWfnotification($con, $notmsg, $jrnlExpentryId, "Journal Entry", $data->ref_no, $totlamnt, "536", "expense/panel/journalrequest.php", $sessionid);
			} else if ($fetchqapprv->depthd_status == "1" && in_array($_SESSION['ERP_SESS_ID'], $commempid)) {  // Need modify hear 29-10-224
				$comm = 1;
				$orgn = $data->organisation;
				$qry = mysqli_query($con, "UPDATE exp_journal_entry SET organisation='$orgn' , lastUpdateDt = '$createdDateTime' WHERE `status`='1'  AND id='$jrnlExpentryId'");
				$sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId' AND `depthd_status`='1' AND `comm_emp_status`='0'");
				$cnt = mysqli_num_rows($sql);
				if ($cnt == 1) {
					$sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `comm_emp_status`='1',`comm_emp_id`='$sessionid',`comm_emp_appv_dt`='$createdDateTime',`comm_emp_apprv_rsn`='$appv_res',comemp_ipaddr='$user_ip'  WHERE journal_id='$jrnlExpentryId' AND `depthd_status`='1' AND `comm_emp_status`='0'");
					$jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='9', lastUpdateDt = '$createdDateTime' WHERE `status`='1'  AND id='$jrnlExpentryId'");
				}

				$status_type = "Modified and Approved";
				$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
				sendWfnotification($con, $notmsg, $jrnlExpentryId, "Journal Entry", $data->ref_no, $totlamnt, '1', "expense/panel/journalrequest.php", $sessionid);
			} else if ($data->finl_aprvl == "9" && $fetchqapprv->comm_emp_status == "1"  && in_array($sessionid, array('1', '895', '42'))) {
				$comm = 1;
				$orgn = $data->organisation;
				$sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId' AND `depthd_status`='1' AND `comm_emp_status`='1'");
				$cnt = mysqli_num_rows($sql);
				if ($cnt == 1) {
					$sqlupdt = mysqli_query($con, "UPDATE exp_journal_approval SET `final_apv_status`='1',`final_apv_id`='$modify_by',`final_apv_dt`='$createdDateTime',`final_apv_msg`='$appv_res',final_apv_ipadrs='$user_ip'  WHERE journal_id='$jrnlExpentryId' AND `comm_emp_status`='1'");

					$jrnlupdt = mysqli_query($con, "UPDATE exp_journal_entry SET finl_aprvl='1', lastUpdateDt = '$createdDateTime' WHERE `status`='1'  AND id='$jrnlExpentryId'");

					$query = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `id`='$jrnlExpentryId'");
					$fetch = mysqli_fetch_object($query);

					// for employee ledger...
					$query = mysqli_query($con, "SELECT * from `exp_journal_entry` WHERE `id`='$jrnlExpentryId'");
					$fetch = mysqli_fetch_object($query);
					$dt = $fetch->dt;
					$employee_name = $fetch->employee_name;
					$typ = 'credit';
					$tblename = 'exp_journal_entry';
					$organisation = $fetch->organisation;
					$project = $fetch->project;
					$created_by = $fetch->created_by;
					// $created_on = $fetch->created_on;    // this is again assigned as same varible old query #sree Changed on 07-11-2024
					$Reqst_created_on = $fetch->created_on;

					//for head statement...
					$hdstmt_employeefor_code = $fetch->enteredfor_empcode;
					$hdstmt_dt = $fetch->dt;
					$hdstmt_employee_name = $fetch->employee_name;
					$hdstmt_typ = 'credit';
					$hdstmt_tblename = 'exp_journal_entry';
					$hdstmt_organisation = $fetch->organisation;
					$hdstmt_project = $fetch->project;
					$hdstmt_subproject = $fetch->subproject;
					$hdstmt_created_by = $fetch->created_by;
					$hdstmt_created_on = $fetch->created_on;

					$query = mysqli_query($con, "SELECT * from `exp_journal_expenditure` WHERE `journal_id`='$jrnlExpentryId'");
					while ($fetch = mysqli_fetch_object($query)) {
						$amount = $fetch->amount;
						$expense_reason = $fetch->expense_reasons;
						$expredt = $fetch->expense_reasons_subgroup;

						//for head statement
						$hdstmt_amount = $fetch->amount;
						$hdstmt_expense_reason = $fetch->expense_reasons;

						$appendentry = mysqli_query($con, "INSERT INTO exp_employee_ledger(`dt`,`empname`,`amount`,`amnttyp`,`tblnm`,`refid`,`org`,`projectnm`,`expense_reasons`,`expense_reasons_subgroup`,`created_by`,`created_on`) VALUES ('$dt','$employee_name','$amount','credit','$tblename','$jrnlExpentryId','$organisation','$project','$expense_reason','$expredt','$created_by','$Reqst_created_on')");
						$appendentry = mysqli_query($con, "INSERT INTO `exp_head_stmt` (`refid`, `enteredfor`, `enteredfor_empcode`, `project`, `subproject`, `expense_reasons`, `dt`, `organisation`, `amount`, `amnttyp`, `tblnm`, `created_by`, `created_on`) VALUES ('$jrnlExpentryId', '$hdstmt_employee_name', '$hdstmt_employeefor_code', '$hdstmt_project', '$hdstmt_subproject', '$hdstmt_expense_reason', '$hdstmt_dt', '$hdstmt_organisation', '$hdstmt_amount', '$hdstmt_typ', '$hdstmt_tblename', '$hdstmt_created_by', '$hdstmt_created_on')");
					}

					$status_type = "Modified & Approved";
					$notmsg = "Expense no " . $data->ref_no . " of Rs." . $totlamnt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
					sendWfnotification($con, $notmsg, $jrnlExpentryId, "Journal Entry", $data->ref_no, $totlamnt, $data->created_by, "expense/panel/journalrequest.php", $sid);
				}
			}
			mysqli_commit($con);
			echo json_encode(array('status' => 'success', 'message' => 'Modified & Approved successfully.'));
		}
		// All Activity Details || Santosh
		$sub_sub_module2 = "Journal Expense Entry Details";
		$sts_dtls        = "Modifiy Expanditure and Approved";
		$module_dtls     = "expense/JournalExpense/vwJournalExpenseEntry.php?id=" . $jrnlExpentryId;
		storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);
		// end
	} catch (Exception $e) {
		mysqli_rollback($con);
		echo json_encode(array('status' => 'error', 'message' => $e->getMessage()));
	}
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['UpdateJournalEntryId']) && $_POST['formType'] === 'UpdateJournlExpEntry') {

	mysqli_begin_transaction($con);
	try {
		// 1. Authorization & Initial Data
		$UpdateJournalEntryId = isset($_POST['UpdateJournalEntryId']) ? (int)$_POST['UpdateJournalEntryId'] : 0;
		if ($UpdateJournalEntryId > 0) {
			$CreatedBy = $db->shownamefromidAlt("entered_by", "exp_journal_entry", "id = $UpdateJournalEntryId");
			if ($CreatedBy != $sessionid) {
				$CreatedForId = $db->shownamefromidAlt("employee_name", "exp_journal_entry", "id = $UpdateJournalEntryId");
				if ($CreatedForId != $sessionid) {
					throw new Exception("You are not authorized to Update this Request.");
				}
			}
		} else {
			throw new Exception("Invalid Journal ID for update.");
		}

		$empcode = "SELECT x.id AS empID,x.position as desig, y.fullname AS name,d.dept_name,x.employee_id  FROM hr_employee_service_register x  JOIN mstr_emp y ON x.emp_name = y.id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$sessionid'  UNION  SELECT x.id AS empID,x.position as desig, x.emp_name AS name,d.dept_name,x.employee_id  FROM hr_employee_service_register x  JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '$sessionid'";
		$empcodequery = mysqli_query($con, $empcode);
		if (!$empcodequery) throw new Exception("Employee fetch error: " . mysqli_error($con));
		$empcodedata = mysqli_fetch_object($empcodequery);
		$employee_id = $empcodedata ? $empcodedata->employee_id : 'NA';

		$res = mysqli_query($con, "SELECT prj_co,dept_head,emp_type FROM mstr_emp_type WHERE emp_id='$sessionid' AND status='1'");
		$apprvl_stg = '';
		$frstapprvr = '';
		$emp_type = '';
		$prj_co = 0;
		$dept_head = 0;

		if ($res && mysqli_num_rows($res) > 0) {
			$row = mysqli_fetch_object($res);
			$prj_co = $row->prj_co;
			$dept_head = $row->dept_head;
			$emp_type = $row->emp_type;
			$apprvl_stg = ($prj_co == 0) ? 2 : 1;
			$frstapprvr = ($prj_co == 0) ? $dept_head : $prj_co;
		}

		$ref_no = isset($_POST['refNo']) ? $_POST['refNo'] : '';
		$prjNm = isset($_POST['prjNm']) ? $_POST['prjNm'] : '';
		$spjNm = isset($_POST['spjNm']) ? $_POST['spjNm'] : '';
		$bmsnm = isset($_POST['bmsnm']) ? $_POST['bmsnm'] : '';
		$org = isset($_POST['org']) ? $_POST['org'] : '';
		$description = mysqli_real_escape_string($con, isset($_POST['description']) ? $_POST['description'] : '');
		$expenseTotalAmount = isset($_POST['expenseTotalAmount']) ? $_POST['expenseTotalAmount'] : 0;
		$jrnlExpentryEntDate = $_POST['jrnlExpentryEntDate'];

		// 2. Validation
		$missingFields = [];
		if ($emp_type == '') $missingFields[] = 'Employee Type';
		if (!$prjNm) $missingFields[] = 'Project Name';
		if (!$spjNm) $missingFields[] = 'Subproject Name';
		if (!$org) $missingFields[] = 'Organisation';
		if (!$description) $missingFields[] = 'Description';
		if ($expenseTotalAmount <= 0) $missingFields[] = 'Expense Amount';
		if (!empty($missingFields)) throw new Exception("Missing fields: " . implode(', ', $missingFields));

		// 3. Main Update
		$updateQuery = "UPDATE exp_journal_entry SET entered_by = '$sessionid', entered_by_empcode = '$employee_id', emptype = '$emp_type', empprjcord = '$prj_co', empdepthd = '$dept_head',  project = '$prjNm', subproject = '$spjNm', billing_milestone = '$bmsnm', dt = '$createdDate', apprvl_stg = '$apprvl_stg', finl_aprvl='0', organisation = '$org', msg = '$description', lastUpdateDt = '$createdDateTime' WHERE id = '$UpdateJournalEntryId'";  // WHILE DOING EDIT ANY ONE CAN EDIT THIS SO I HAVE REMOVED THIS employee_name = '$sessionid', enteredfor_empcode = '$employee_id', FORM 01-04-2026
		if (!mysqli_query($con, $updateQuery)) throw new Exception("Main update failed: " . mysqli_error($con));

		$last_insert_id = $UpdateJournalEntryId;

		$approvalQuery = "INSERT INTO exp_journal_approval_new (jrnl_id, emp_type, aprvl_msg, aprvl_ip, aprvl_stg, action, aprvl_id, created_on) VALUES ('$last_insert_id', '$emp_type', '$description', '$user_ip', 0, 'Updated', '$sessionid', '$createdDateTime')";
		if (!mysqli_query($con, $approvalQuery)) throw new Exception("Approval log failed.");


		// 4. Handle Old Records & Cache Existing Statuses
		$filesToCleanupFromFolder = [];
		$removed_files = $_POST['removed_files'] ?? [];
		$existingStatusCache = [];
		$existingStatusMsgCache = [];

		// Step A: Collect filenames to delete physically later
		foreach ($removed_files as $removedString) {
			if (!empty($removedString)) {
				$filesInRow = explode(',', $removedString);
				foreach ($filesInRow as $fName) {
					$filesToCleanupFromFolder[] = trim($fName);
				}
			}
		}

		// Step B: Cache CURRENT verifyStatus from DB (Existing files status is NOT sent by frontend)
		$res = mysqli_query($con, "SELECT attachment, verifyStatus,verifyReason FROM exp_journal_attachment WHERE journal_id='$last_insert_id'");
		while ($row = mysqli_fetch_assoc($res)) {
			$existingStatusCache[trim($row['attachment'])] = $row['verifyStatus'];
			$existingStatusMsgCache[trim($row['attachment'])] = $row['verifyReason'];
		}

		// Step C: Delete old mapping records
		if (!mysqli_query($con, "DELETE FROM exp_journal_expenditure WHERE journal_id='$last_insert_id'")) throw new Exception("Expenditure delete failed.");
		if (!mysqli_query($con, "DELETE FROM exp_journal_expenditure_orginal WHERE journal_id='$last_insert_id'")) throw new Exception("Original expenditure delete failed.");
		if (!mysqli_query($con, "DELETE FROM exp_journal_attachment WHERE journal_id='$last_insert_id'")) throw new Exception("Original exp_journal_attachment delete failed.");


		// 5. Processing Rows
		$expenseHead = $_POST['expenseHead'] ?? [];
		$expenseHeadSub = $_POST['expenseHeadSub'] ?? [];
		$expenseDate = $_POST['expenseDate'] ?? [];
		$expenseRemark = $_POST['expenseRemark'] ?? [];
		$amount = $_POST['amount'] ?? [];
		$exeistAttacment = $_POST['exeistAttacment'] ?? [];
		$apiAttachVerifi = array_values($_POST['apiAttachVerifi'] ?? []);
		$apiAttachVerifiMsg = isset($_POST['apiAttachVerifiMsg']) ? array_values($_POST['apiAttachVerifiMsg']) : array();
		$patty_request_no = isset($_POST['patty_pay_id']) ? array_values($_POST['patty_pay_id']) : array();

		$rowsInserted = 0;
		$expenseTotalAmountServrSideCount = 0;

		foreach ($expenseHead as $index => $head) {
			$subHead = $expenseHeadSub[$index] ?? '';
			$dateStr = $expenseDate[$index] ?? '';
			$remark  = mysqli_real_escape_string($con, $expenseRemark[$index] ?? '');
			$amt     = $amount[$index] ?? 0;
			$pattyRequestNo = isset($patty_request_no[$index]) ? $patty_request_no[$index] : '';

			if (!is_numeric($amt) || $amt <= 0) throw new Exception("Invalid amount at row " . ($index + 1));

			// Status map sent from frontend (Contains status ONLY for new file inputs)
			$apiVerifRaw = $apiAttachVerifi[$index] ?? '';
			$apiVerifMsgRaw = isset($apiAttachVerifiMsg[$index]) ? $apiAttachVerifiMsg[$index] : '0';

			$statusMap = ($apiVerifRaw !== '') ? explode(',', $apiVerifRaw) : [];
			$statusMsgMap = explode('|', $apiVerifMsgRaw);

			// Date Conversion
			$formattedDate = '';
			if (!empty($dateStr)) {
				$dateTime = DateTime::createFromFormat('d-m-Y', $dateStr);
				if ($dateTime) $formattedDate = $dateTime->format('Y-m-d');
			}

			if (empty($head) || $subHead === '' || empty($formattedDate) || empty($remark)) throw new Exception("Incomplete data in row " . ($index + 1));

			// Insert Expenditure Rows
			$expInsert = "INSERT INTO exp_journal_expenditure (journal_id, amount, expense_reasons, expense_reasons_subgroup, exp_dt, remark,patty_request_no) VALUES ('$last_insert_id', '$amt', '$head', '$subHead', '$formattedDate', '$remark','$pattyRequestNo')";
			if (!mysqli_query($con, $expInsert)) {
				throw new Exception("Insert exp_journal_expenditure failed at row " . ($index + 1));
			}
			$expenditureId = mysqli_insert_id($con);

			$expOrgInsert = "INSERT INTO exp_journal_expenditure_orginal (journal_id, amount, expense_reasons, expense_reasons_subgroup, exp_dt, remark, created_on, created_by,patty_request_no) VALUES ('$last_insert_id', '$amt', '$head', '$subHead', '$formattedDate', '$remark', '$createdDateTime', '$sessionid','$pattyRequestNo')";
			if (!mysqli_query($con, $expOrgInsert)) {
				throw new Exception("Insert exp_journal_expenditure_orginal failed at row " . ($index + 1));
			}
			$originalExpenditureId = mysqli_insert_id($con);

			// --- ATTACHMENT LOGIC ---
			$rowExistFiles = $exeistAttacment[$index] ?? '';
			$rowRemovedFiles = $removed_files[$index] ?? '';
			$existArr = !empty($rowExistFiles) ? explode(',', $rowExistFiles) : [];
			$reMovtArr = !empty($rowRemovedFiles) ? explode(',', $rowRemovedFiles) : [];
			$finalKeepArr = array_values(array_diff(array_map('trim', $existArr), array_map('trim', $reMovtArr)));

			foreach ($finalKeepArr as $existFile) {
				$trimmedFile = trim($existFile);
				if (empty($trimmedFile)) continue;

				// Take status strictly from Database Cache
				$fileStatus_ = $existingStatusCache[$trimmedFile] ?? 0;
				$fileStatusMsg_ = $existingStatusMsgCache[$trimmedFile] ?? 0;
				$safeFile = mysqli_real_escape_string($con, $trimmedFile);

				$sql = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, verifyStatus,verifyReason, attachment) VALUES ('$last_insert_id', '$expenditureId', '$fileStatus_', '$fileStatusMsg_','$safeFile')";
				if (!mysqli_query($con, $sql)) {
					throw new Exception("Insert exp_journal_attachment 1failed at row " . ($index + 1));
				}

				$sqlOrg = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, verifyStatus,verifyReason, attachment) VALUES ('$last_insert_id', '$originalExpenditureId', '$fileStatus_', '$fileStatusMsg_','$safeFile')";
				if (!mysqli_query($con, $sqlOrg)) {
					throw new Exception("Insert exp_journal_attachment org 1failed at row " . ($index + 1));
				}
			}

			// 2. Process New Uploads (Retrieve status from Frontend StatusMap)
			$newFiles = $_FILES['attachment']['name'][$index + 1] ?? [];
			$newRowFiles = $_FILES['attachmentNEW']['name'][$index] ?? [];

			$filesToProcess = [];
			if (!empty(array_filter((array)$newFiles))) {
				$filesToProcess = ['field' => 'attachment', 'key' => $index + 1];
			} elseif (!empty(array_filter((array)$newRowFiles))) {
				$filesToProcess = ['field' => 'attachmentNEW', 'key' => $index];
			}

			if (!empty($filesToProcess)) {
				$fField = $filesToProcess['field'];
				$fKey   = $filesToProcess['key'];

				foreach ($_FILES[$fField]['name'][$fKey] as $k => $fileName) {
					if (empty($fileName)) continue;

					// Take status strictly from the frontend statusMap ($k starts at 0 for each row's new files)
					$fileStatus = $statusMap[$k] ?? 0;
					$fileStatusMsg = $statusMsgMap[$k] ?? 0;

					$fileTmp = $_FILES[$fField]['tmp_name'][$fKey][$k];
					$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
					$newfilename = ($fField == 'attachmentNEW' ? "NEW_" : "") . "{$expenditureId}_" . uniqid() . "_{$k}." . $ext;
					$targetPath = __DIR__ . "/Uploads/" . $newfilename;

					// Compression
					$moved = false;
					if (extension_loaded('gd') && in_array($ext, ['jpg', 'jpeg', 'png'])) {
						ini_set('memory_limit', '512M');
						if ($ext === 'png') {
							$img = @imagecreatefrompng($fileTmp);
							if ($img) {
								imagepalettetotruecolor($img);
								$moved = imagepng($img, $targetPath, 6);
							}
						} else {
							$img = @imagecreatefromjpeg($fileTmp);
							if ($img) {
								$moved = imagejpeg($img, $targetPath, 70);
							}
						}
						if (isset($img) && $img) imagedestroy($img);
					}

					if (!$moved) $moved = move_uploaded_file($fileTmp, $targetPath);

					if ($moved) {
						$sql6 = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, verifyStatus,verifyReason, attachment) VALUES ('$last_insert_id', '$expenditureId', '$fileStatus', '$fileStatusMsg', '$newfilename')";

						if (!mysqli_query($con, $sql6)) {
							throw new Exception("Insert exp_journal_attachment 2failed at row " . ($index + 1));
						}

						$sql3 = "INSERT INTO exp_journal_attachment (journal_id, expenditure_id, verifyStatus,verifyReason, attachment) VALUES ('$last_insert_id', '$originalExpenditureId', '$fileStatus', '$fileStatusMsg', '$newfilename')";
						if (!mysqli_query($con, $sql3)) {
							throw new Exception("Insert exp_journal_attachment org 2failed at row " . ($index + 1));
						}
					}
				}
			}

			$rowsInserted++;
			$expenseTotalAmountServrSideCount += $amt;
		}

		// 6. Final Sync & Folder Cleanup
		mysqli_query($con, "UPDATE exp_journal_entry SET `total_amount`='$expenseTotalAmountServrSideCount', lastUpdateDt = '$createdDateTime' WHERE id='$last_insert_id'");

		foreach (array_unique($filesToCleanupFromFolder) as $fileToDelete) {
			if (empty($fileToDelete)) continue;
			$check = mysqli_query($con, "SELECT id FROM exp_journal_attachment WHERE attachment='" . mysqli_real_escape_string($con, $fileToDelete) . "'");
			if (mysqli_num_rows($check) == 0) {
				$fullPath = __DIR__ . "/Uploads/" . $fileToDelete;
				if (is_file($fullPath)) {
					@unlink($fullPath);
				}
			}
		}
		saveNotice($con, $last_insert_id, 'Journal Expense', '', "expense/JournalExpense/vwJournlExpense.php?id=$last_insert_id&prv=notif", '', "Request $ref_no updated by $Sessionname", $frstapprvr, $sessionid, $createdDateTime);

		storeAllActivity($con, $module, $sub_module, "expense/JournalExpense/vwJournalExpenseEntry.php?id=$last_insert_id", "Updated", $user_ip, $sessionid, $sub_sub_module, "Journal Expense");

		mysqli_commit($con);
		echo json_encode(["success" => true, "message" => "Journal Entry Updated: $ref_no"]);
	} catch (Exception $e) {
		mysqli_rollback($con);
		// foreach ($uploadedPhysicalFiles as $pPath) {
		// 	if (is_file($pPath)) {
		// 		@unlink($pPath);
		// 	}
		// }
		echo json_encode(["success" => false, "error" => $e->getMessage()]);
	}
}
