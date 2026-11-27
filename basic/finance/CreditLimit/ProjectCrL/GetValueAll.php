<?php
include("../../../config.php");
include("../../../auth.php");

if (isset($_POST['action']) && ($_POST['action'] == 'getSprjList')) { // not used any more but still for the old work reference we can kep this to 
    if (isset($_POST['p_id'])) {
        $p_id = $_POST['p_id'];
        $Sp_id = isset($_POST['Sp_id']) ? $_POST['Sp_id'] : '';

        $squery = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE pid= '$p_id' ORDER BY spname ASC");
        $row = mysqli_num_rows($squery);

        $options = "<option value=''> Select Sub-Project</option>"; // Default option
        if ($row > 0) {
            while ($res = mysqli_fetch_object($squery)) {
                $id = $res->id;
                $spname = $res->spname;
                $selected = ($Sp_id == $id) ? ' selected' : '';
                $options .= "<option value='$id'$selected>$spname</option>";
            }
        } else {
            $options .= "<option value=''>No sub-projects available</option>";
        }

        echo $options; // Echo all options at once
    }
} else if (isset($_POST['action']) && ($_POST['action'] == 'getSprjVal')) {   // not used any more but still for the old work reference we can kep this to 
    $p_id = $_POST['p_id'];
    $Sp_id = $_POST['Sp_id'];

    $squery = mysqli_query($con, "SELECT subprj_id,project_id,project_value FROM `prj_valuation` WHERE `project_id` = '$p_id' AND `subprj_id` = '$Sp_id' AND `approve_status` = '1' ORDER BY `project_id` DESC ");
    $row = mysqli_num_rows($squery);
    if ($row > 0) {
        while ($res = mysqli_fetch_object($squery)) {
            $prjValutionid = $res->id;
            $project_id = $res->project_id;
            $subprj_id = $res->subprj_id;
            $project_value = $res->project_value;
            echo $project_value;
        }
    } else {
        echo '0.00';
    }
} else if (isset($_POST['action']) && ($_POST['action'] == 'getPrjValue')) {
    $p_id = $_POST['p_id'];

    $response = [
        'project_value' => '0.00',
        'credit_type' => 3
    ];

    $query = "SELECT SUM(project_value) AS totProjectValue FROM `prj_valuation` 
              WHERE `project_id` = '$p_id' AND `approve_status` = '1'";

    $squery = mysqli_query($con, $query);

    if ($res = mysqli_fetch_object($squery)) {
        $total = $res->totProjectValue;

        if ($total > 0) {
            $response['project_value'] = $total;
            $response['credit_type'] = 1;
        } else {
            $response['project_value'] = '0.00';
            $response['credit_type'] = 3;
        }
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
