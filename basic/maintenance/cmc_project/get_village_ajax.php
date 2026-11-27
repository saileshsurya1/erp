<?php
    require_once('../../config.php');
    if(isset($_POST['gp_id'])){
        $gp = $_POST['gp_id'];
        $vlg_option = '<option value="">Select Village</option>';
        
        $query = "SELECT id,villagename FROM prj_village WHERE `gid` = '$gp'";
        $result = mysqli_query($con,$query);
        while($row = mysqli_fetch_assoc($result)){
            $vlg_option .= '<option value="'.$row['id'].'">'.$row['villagename'].'</option>';
        }
        echo json_encode([
            'village' => $vlg_option
        ]);
    }
?>