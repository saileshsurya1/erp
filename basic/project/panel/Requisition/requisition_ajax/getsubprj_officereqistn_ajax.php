<?php
 require_once('../../../../auth.php');
 require_once('../../../../config.php');

if ((isset($_POST['prj_id'])) && (!empty($_POST['prj_id']))) {
    $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
    $subprj_query = "SELECT x.`sp_id`,y.`id`,y.`spname` FROM `prj_requisition` x
                    LEFT JOIN `prj_subproject` y ON x.`sp_id` = y.`id` 
                    WHERE x.status='1' AND x.`project_type` = 'Office' AND x.`project_name` ='$prj_id' GROUP BY y.spname ORDER BY y.spname ASC";
    $subprj_result = mysqli_query($con, $subprj_query);

    $options = '<option value="" disabled selected>--Select Sub Project--</option>';
    while ($row = mysqli_fetch_assoc($subprj_result)) {
        $options .= '<option value="' . $row["id"] . '">' . $row["spname"] . '</option>';
    }

    echo $options;
}else{
    $subprj_query = "SELECT x.`sp_id`,y.`id`,y.`spname` FROM `prj_requisition` x
                    LEFT JOIN `prj_subproject` y ON x.`sp_id` = y.`id` 
                    WHERE x.status='1' AND x.`project_type` = 'Office' GROUP BY y.spname ORDER BY y.spname ASC";
    $subprj_result = mysqli_query($con, $subprj_query);

    $options = '<option value="" selected>--Select Sub Project--</option>';
    while ($row = mysqli_fetch_assoc($subprj_result)) {
        $options .= '<option value="' . $row["id"] . '">' . $row["spname"] . '</option>';
    }

    echo $options;
}
?>