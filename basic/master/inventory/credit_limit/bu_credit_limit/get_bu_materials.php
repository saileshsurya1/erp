<?php
include "../../../../config.php"; 
if (isset($_POST['bu_id']) && !empty($_POST['bu_id'])) {
    $bu_id = mysqli_real_escape_string($con, $_POST['bu_id']);
    echo "SELECT DISTINCT prj_id FROM `module_prj_assignment` WHERE `bsnsunit_id`='$bu_id'";
    $prj_qry = mysqli_query($con, "SELECT DISTINCT prj_id FROM `module_prj_assignment` WHERE `bsnsunit_id`='$bu_id'");
    $prj_id_arr = [];

    while ($fetch = mysqli_fetch_object($prj_qry)) {
        $prj_id_arr[] = $fetch->prj_id;
    }

    if (!empty($prj_id_arr)) {
        $prj_ids = implode(',', $prj_id_arr);
        
        $order_qry = mysqli_query($con, "SELECT id FROM `prj_order` WHERE `project_name` IN($prj_ids) AND `approve_status`='1'");
        $order_id_arr = [];
        while ($fetch = mysqli_fetch_object($order_qry)) {
            $order_id_arr[] = $fetch->id;
        }
        if (!empty($order_id_arr)) {
            $order_ids = implode(',', $order_id_arr);
            $result = mysqli_query($con, "SELECT DISTINCT x.material_name AS mtrl_id, y.material_name AS mtrl_nm FROM prj_material_info x INNER JOIN prj_material y ON x.material_name = y.id WHERE x.project_id IN($order_ids)");

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<option value="' . $row['mtrl_id'] . '">'
                         . $row['mtrl_nm'] .
                         '</option>';
                }
            } else {
                echo '<option value="">No Materials Found</option>';
            }
        } else {
            echo '<option value="">No Approved Orders Found</option>';
        }
    } else {
        echo '<option value="">No Projects Assigned to this BU</option>';
    }

} else {
    echo '<option value="">Invalid BU</option>';
}
?>