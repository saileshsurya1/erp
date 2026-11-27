<?php
 require_once('../auth.php');
 require_once('../config.php');

if ((isset($_POST['prj_id'])) && (!empty($_POST['prj_id']))) {
    $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
    // $subprj_query = "SELECT y.`sp_name`,z.`id`,z.`spname` FROM `prj_order` x 
    //                       LEFT JOIN `prj_order_details` y ON x.`unique_id`=y.`unique_id`
    //                       LEFT JOIN `prj_subproject` z ON y.`sp_name` = z.`id` WHERE x.`status`='1' AND x.`project_name`='$prj_id' GROUP BY y.sp_name ORDER BY y.sp_name ASC";
    
    $subprj_query = "SELECT z.`id`,z.`spname` FROM `prj_project` x LEFT JOIN `prj_subproject` z ON x.`id` = z.`pid` WHERE x.`id`='$prj_id' GROUP BY z.spname ORDER BY z.spname ASC";
    
    
    $subprj_result = mysqli_query($con, $subprj_query);

    $options = '<option value="" disabled selected>--Select Sub Project--</option>';
    while ($row = mysqli_fetch_assoc($subprj_result)) {
        $options .= '<option value="' . $row["id"] . '">' . $row["spname"] . '</option>';
    }

    echo $options;
}else{
    // $subprj_query = "SELECT y.`sp_name`,z.`id`,z.`spname` FROM `prj_order` x 
    //                       LEFT JOIN `prj_order_details` y ON x.`unique_id`=y.`unique_id`
    //                       LEFT JOIN `prj_subproject` z ON y.`sp_name` = z.`id` WHERE x.`status`='1'GROUP BY y.sp_name ORDER BY y.sp_name ASC";
    
    $subprj_query = "SELECT z.`id`,z.`spname` FROM `prj_project` x LEFT JOIN `prj_subproject` z ON x.`id` = z.`pid` GROUP BY z.spname ORDER BY z.spname ASC";
   
    $subprj_result = mysqli_query($con, $subprj_query);

    $options = '<option value="" selected>--Select Sub Project--</option>';
    while ($row = mysqli_fetch_assoc($subprj_result)) {
        $options .= '<option value="' . $row["id"] . '">' . $row["spname"] . '</option>';
    }

    echo $options;
}
?>