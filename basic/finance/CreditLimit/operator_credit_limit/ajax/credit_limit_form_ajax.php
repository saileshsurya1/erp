<?php
header('Content-Type: application/json');

require_once('../../../../auth.php');
require_once('../../../../config.php');
include_once("../../../../erp_reports/all_activity/function.php");
include_once('../../../../workflownotif.php');
include_once('../../../../approvalmatrixfunction.php');
require_once('../classes/OCLEntry.php');
require_once('../classes/OCLEdit.php');

if (isset($_POST['action'], $_POST['session_id']) && $_POST['session_id'] === $_SESSION['ERP_SESS_ID']) {

    if ($_POST['action'] === 'submit') {
        $oclEntry = new OCLEntry($con, $_SESSION['ERP_SESS_ID']);

        $result = $oclEntry->execute();
        $defaultMessage = 'Unable to save Operator Credit Limit details.';
    } elseif ($_POST['action'] === 'update') {
        $ocl_id = (int)($_POST['ocl_id'] ?? 0);

        if ($ocl_id <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid Credit Limit ID.']);
            exit;
        }

        $bgEntry = new OCLEdit($con, $_SESSION['ERP_SESS_ID']);

        $result = $bgEntry->execute($ocl_id);
        $defaultMessage = 'Unable to update Operator Credit Limit details.';
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
        exit;
    }

    echo json_encode([
        'status'  => !empty($result['status']) ? 'success' : 'error',
        'message' => $result['message'] ?? $defaultMessage,
        'developer_message' => $result['developer_message'] ?? '',
        'error_step' => $result['error_step'] ?? ''
    ]);
    exit;
}

echo json_encode([
    'status'  => 'error',
    'message' => 'Invalid request.'
]);
exit;
