<?php
require_once('../../../auth.php');
require_once('../../../config.php');

$orgid = $_REQUEST['org'] ?? '';

$options = '<option value="">-- Select Project --</option>';

if ($orgid != '') {
    $q = mysqli_query($con, "SELECT id, pname FROM prj_project 
                             WHERE ptype_org = '" . $orgid . "' 
                             ORDER BY pname ASC");
    while ($r = mysqli_fetch_object($q)) {
        $options .= '<option value="' . $r->id . '">' . $r->pname . '</option>';
    }
}
echo $options;
