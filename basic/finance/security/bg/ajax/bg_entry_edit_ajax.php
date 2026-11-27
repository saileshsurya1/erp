<?php
header('Content-Type: application/json');

require_once('../../../../auth.php');
require_once('../../../../config.php');
require_once('../classes/BGEntry.php');
include_once("../../../../erp_reports/all_activity/function.php");
include_once('../../../../workflownotif.php');
include_once('../../../../approvalmatrixfunction.php');
include_once('../classes/BGFunction.php');

if (isset($_POST['action'], $_POST['session_id']) && $_POST['session_id'] === $_SESSION['ERP_SESS_ID']) {

    $bgFunction = new BGFunction($con, $_SESSION['ERP_SESS_ID'], false);

    if ($_POST['action'] === 'submit_bg') {
        $bgEntry = new BGEntry($con, $_SESSION['ERP_SESS_ID'], $bgFunction);

        $result = $bgEntry->save();
        $defaultMessage = 'Unable to save BG details.';
    } elseif ($_POST['action'] === 'update_bg') {
        $bg_id = (int)($_POST['bg_id'] ?? 0);

        if ($bg_id <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid BG ID.']);
            exit;
        }

        $bgEntry = new BGUpdate($con, $_SESSION['ERP_SESS_ID'], $bgFunction);

        $result = $bgEntry->edit($bg_id);
        $defaultMessage = 'Unable to update BG details.';
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
        exit;
    }

    echo json_encode([
        'status'  => !empty($result['status']) ? 'success' : 'error',
        'message' => $result['message'] ?? $defaultMessage
    ]);
    exit;
}

echo json_encode([
    'status'  => 'error',
    'message' => 'Invalid request.'
]);
exit;
