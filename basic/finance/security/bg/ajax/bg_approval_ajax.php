<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');
require_once('../../../../workflownotif.php');
require_once('../../../../approvalmatrixfunction.php');
require_once('../../../../erp_reports/all_activity/function.php');
require_once('../classes/BGApproval.php');
require_once('../classes/BGFunction.php');

header('Content-Type: application/json');

$session_id = $_SESSION['ERP_SESS_ID'];

$bgFunction = new BGFunction($con, $session_id, false);
$approval   = new BGApproval($con, $session_id, $bgFunction);

$response = $approval->processApproval($_POST);

echo json_encode($response);
exit;
