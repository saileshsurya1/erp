<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');
//$action = $_REQUEST['action'];
 
if (isset($_POST['prj_id']) ) {
    $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
    /*$subprj_query = "SELECT x.`sp_id`,y.`id`,y.`spname` FROM `prj_requisition` x
                    LEFT JOIN `prj_order` b ON x.`project_name` = b.`id`
                    LEFT JOIN `prj_subproject` y ON x.`sp_id` = y.`id` 
                    WHERE x.status='1' AND x.`project_type` = 'EPC' AND x.`project_name` ='$prj_id' GROUP BY y.spname ORDER BY y.spname ASC";*/
    $subprj_query = "SELECT x.`sp_id`,y.`id`,y.`spname` FROM `prj_requisition` x
                    LEFT JOIN `prj_order` b ON x.`project_name` = b.`id`
                    LEFT JOIN `prj_subproject` y ON x.`sp_id` = y.`id` 
                    WHERE x.status='1' AND x.`project_type` = 'EPC' AND b.`project_name` ='$prj_id' GROUP BY y.spname ORDER BY y.spname ASC";
                    
    $subprj_result = mysqli_query($con, $subprj_query);

    $options = '<option value="" disabled selected>--Select Sub Project--</option>';
    while ($row = mysqli_fetch_assoc($subprj_result)) {
        $options .= '<option value="' . $row["id"] . '">' . $row["spname"] . '</option>';
    }

    echo $options;
}

// PR Status subproject
/*if($action =="prj_pr_stats_subprj"){
    $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
    $subprj_query = "SELECT x.`sp_id`,y.`id`,y.`spname` FROM `prj_requisition` x
                    LEFT JOIN `prj_order` b ON x.`project_name` = b.`id`
                    LEFT JOIN `prj_subproject` y ON x.`sp_id` = y.`id` 
                    WHERE x.status='1' AND x.`project_type` = 'EPC' AND b.`project_name` ='$prj_id' GROUP BY y.spname ORDER BY y.spname ASC";
    echo "SELECT x.`sp_id`,y.`id`,y.`spname` FROM `prj_requisition` x
                    LEFT JOIN `prj_order` b ON x.`project_name` = b.`id`
                    LEFT JOIN `prj_subproject` y ON x.`sp_id` = y.`id` 
                    WHERE x.status='1' AND x.`project_type` = 'EPC' AND b.`project_name` ='$prj_id' GROUP BY y.spname ORDER BY y.spname ASC";
    $subprj_result = mysqli_query($con, $subprj_query);

    $options = '<option value="" disabled selected>--Select Sub Project--</option>';
    while ($row = mysqli_fetch_assoc($subprj_result)) {
        $options .= '<option value="' . $row["id"] . '">' . $row["spname"] . '</option>';
    }

    echo $options;
}*/
?>