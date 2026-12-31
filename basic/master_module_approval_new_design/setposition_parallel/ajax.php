<?php
/**
 * Secure AJAX helper for setposition_parallel/
 */
require_once('../../auth.php');
require_once('../../config.php');
require_once(__DIR__ . '/../includes/mma_common.php');
mma_require_admin();
mma_require_post_csrf_json();

$action = mma_param('parameter', mma_param('parmeter', '', 'POST'), 'POST');
if ($action === 'subprojects' || isset($_POST['pname']) || isset($_POST['pname2'])) {
    $pid = mma_int_param('pid', mma_int_param('pname', mma_int_param('pname2', 0, 'POST'), 'POST'), 'POST');
    if ($pid <= 0) {
        mma_json_response(array('ok' => true, 'options' => array()));
    }
    $rows = mma_db_all($con, "SELECT id, spname FROM prj_subproject WHERE pid = ? AND status = '1' ORDER BY spname ASC", 'i', array($pid));
    if ($rows === false) {
        mma_json_response(array('ok' => false, 'error' => 'Failed to load sub-projects.'), 500);
    }
    mma_json_response(array('ok' => true, 'options' => $rows));
}

mma_json_response(array('ok' => false, 'error' => 'Unsupported action.'), 400);
