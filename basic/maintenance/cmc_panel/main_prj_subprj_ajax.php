<?php
 require_once('../../auth.php');
 require_once('../../config.php');

if (isset($_POST['prj_id'])) {
    $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
    $subprj_query = "SELECT distinct x.id as xid ,y.id as yid ,y.`spname` FROM `prj_project` x LEFT JOIN `prj_subproject` y ON x.`id` = y.pid WHERE y.pid ='".$prj_id."' AND x.status='1' AND x.`ptype` = 'EPC' GROUP BY y.spname ORDER BY y.spname ASC";
    $subprj_result = mysqli_query($con, $subprj_query);

    $options = '<option value="" disabled selected>--Select Sub Project--</option>';
    while ($row = mysqli_fetch_assoc($subprj_result)) {
        $options .= '<option value="' . $row["yid"] . '">' . $row["spname"] . '</option>';
    }

    echo $options;
}
?>