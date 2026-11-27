<?php
include("../../../config.php");

if (!empty($_REQUEST['prjj']) && !empty($_REQUEST['supl'])) {
    $option = '';
    $prj  = intval($_REQUEST['prjj']);
    $supl = intval($_REQUEST['supl']);
    $getsprj = mysqli_query($con, "SELECT x.proj_id,y.id,y.`spname` FROM `prj_joborder_req` x,`prj_subproject` y WHERE x.`status`='1' AND x.`proj_id`='$prj' AND x.`vendor`='$supl' AND y.pid = '$prj' GROUP BY y.spname");

    if (mysqli_num_rows($getsprj) > 0) {
        $option .= "<option value=''>---Select Sub Project---</option>";
        while ($row = mysqli_fetch_object($getsprj)) {
            $option .= "<option value='" . htmlspecialchars($row->id, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($row->spname, ENT_QUOTES, 'UTF-8') . "</option>";
        }
    } else {
        $option .= "<option value=''>No Record Found</option>";
    }
    echo $option;
    exit();
}
