<?php
/**
 * Secure Cascading Menu Loader for Approval Matrix & Organisation Manager
 */
require_once('../auth.php');
require_once('../config.php');
require_once(__DIR__ . '/includes/mma_common.php');
mma_require_admin();
mma_require_post_csrf_json();

$parentId = mma_int_param('parent_id', 0, 'POST');
if ($parentId <= 0) {
    $parentId = mma_int_param('sss_sub_module', mma_int_param('s_sub_module', mma_int_param('submodule', mma_int_param('module', 0, 'POST'), 'POST'), 'POST'), 'POST');
}

if ($parentId <= 0) {
    mma_json_response(array('ok' => true, 'options' => array()));
}

$sql = "SELECT id, menu_nme, menu_link
        FROM master_menu
        WHERE parent_id = ?
          AND ((menu_link <> '' AND is_approval = '1') OR ((menu_link = '' OR menu_link IS NULL) AND active_status = '1'))
        ORDER BY menu_nme ASC";
$rows = mma_db_all($con, $sql, 'i', array($parentId));
if ($rows === false) {
    mma_json_response(array('ok' => false, 'error' => 'Unable to load child menus.'), 500);
}

mma_json_response(array('ok' => true, 'options' => $rows));
