<?php
    require_once('../../config.php');
    if(isset($_POST['block_id'])){
        $block = $_POST['block_id'];
        $gp_option = '<option value="">Select GramaPanchayat</option>';
        
        $query = "SELECT id,gpname FROM prj_gpanchayat WHERE `bid` = '$block'";
        $result = mysqli_query($con,$query);
        while($row = mysqli_fetch_assoc($result)){
            $gp_option .= '<option value="'.$row['id'].'">'.$row['gpname'].'</option>';
        }
        echo json_encode([
            'gp' => $gp_option
        ]);
    }
?>