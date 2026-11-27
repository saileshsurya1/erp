<?php
include "../../../../config.php"; 

if (isset($_POST['prj_id']) && !empty($_POST['prj_id'])) {

    $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);

    $qry = "SELECT id FROM `prj_order` WHERE `project_name`='$prj_id' AND `approve_status`='1'";
    $result = mysqli_query($con, $qry);

    $prj_type_query = "SELECT ptype FROM prj_project WHERE id='$prj_id'";
    $prj_type_res = mysqli_query($con, $prj_type_query);
    $fetch_typ = mysqli_fetch_object($prj_type_res);
    $prj_type = $fetch_typ->ptype;
    $order_id_arr = [];
    while($fetch = mysqli_fetch_object($result)){
        $order_id_arr[] = $fetch->id;
    }
    if($prj_type == 'EPC'){
        if(!empty($order_id_arr)){
            $order_ids = implode(',', $order_id_arr);
            $qry2 = "SELECT DISTINCT x.material_name AS mtrl_id, y.material_name AS mtrl_nm  FROM prj_material_info x INNER JOIN prj_material y ON x.material_name = y.id WHERE x.project_id IN($order_ids)";
            $result2 = mysqli_query($con, $qry2);
            if ($result2 && mysqli_num_rows($result2) > 0) {
                while ($row = mysqli_fetch_assoc($result2)) {
                    echo '<option value="'.$row['mtrl_id'].'">'
                        .$row['mtrl_nm'].
                        '</option>';
                }
            } else {
                echo '<option value="">No Materials Found</option>';
            }
        } else {
            echo '<option value="">No Orders Found</option>';
        }
    }else{
        $qry2 = "SELECT id AS mtrl_id, material_name AS mtrl_nm FROM prj_material WHERE status='1'";
        $result2 = mysqli_query($con, $qry2);
        if ($result2 && mysqli_num_rows($result2) > 0) {
            while ($row = mysqli_fetch_assoc($result2)) {
                echo '<option value="'.$row['mtrl_id'].'">'
                    .$row['mtrl_nm'].
                    '</option>';
            }
        } else {
            echo '<option value="">No Materials Found</option>';
        }
    }
} else {
    echo '<option value="">Invalid Project</option>';
}
?>