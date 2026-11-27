<?php 
// start 15-09-2026 sailesh
require_once('../../config.php'); 

if (isset($_POST['action']) && $_POST['action'] == 'get_subproject') {
    $prjid = mysqli_real_escape_string($con, $_POST['prjid']);
    echo "<option value=''>--- Select Sub Project ---</option>";
    if (!empty($prjid) && $prjid != '0') {
        $spqr = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE `pid`='$prjid'");
        if (mysqli_num_rows($spqr) > 0) {
            while ($spdata = mysqli_fetch_object($spqr)) {
                echo "<option value='{$spdata->id}'>{$spdata->spname}</option>";
            }
        } else {
            echo "<option value='0'>NA</option>";
        }
    }
    exit;
}

if (isset($_POST['organisation'])) {
    $org_id = mysqli_real_escape_string($con, $_POST['organisation']);
    echo "<option value=''>--- Select Project ---</option>";
    if (!empty($org_id)) {
        $prjqr = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE `status`='1' AND (`ptype_org`='$org_id' OR `ptype`='Corporate') ORDER BY `pname` ASC");
        while ($row = mysqli_fetch_object($prjqr)) {
            echo "<option value='{$row->id}'>{$row->pname}</option>";
        }
    }
    exit;
}
// 15-09-2026 sailesh
?>
