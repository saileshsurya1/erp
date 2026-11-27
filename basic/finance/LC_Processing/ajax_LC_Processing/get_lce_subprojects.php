<?php
require_once('../../../auth.php');
require_once('../../../config.php');

$pid = $_REQUEST['prj_id'] ?? '';

$options = '<option value="">-- Select Sub Project --</option>';

if ($pid != '') {
    $q = mysqli_query($con, "SELECT id, spname FROM prj_subproject 
                             WHERE pid = '" . $pid . "' 
                             ORDER BY spname ASC");
    while ($r = mysqli_fetch_object($q)) {
        $options .= '<option value="' . $r->id . '">' . $r->spname . '</option>';
    }
}
echo $options;
