<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');
require_once('../../../../workflownotif.php');
require_once('../../../../approvalmatrixfunction.php');
require_once('../../../../erp_reports/all_activity/function.php');
require_once('../classes/OCLApproval.php');

header('Content-Type: application/json');

$session_id = $_SESSION['ERP_SESS_ID'];
$approval   = new OCLApproval($con, $session_id);
$response   = $approval->processApproval($_POST);

echo json_encode($response);
exit;
