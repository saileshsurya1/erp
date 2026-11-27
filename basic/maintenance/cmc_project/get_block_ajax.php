<?php
    require_once('../../config.php');
    if(isset($_POST['dist'])){
        $district = $_POST['dist'];
        $block_option = '<option value="">Select Block</option>';
        
        $query = "SELECT id,blockname FROM prj_block WHERE `did` = '$district'";
        $result = mysqli_query($con,$query);
        while($row = mysqli_fetch_assoc($result)){
            $block_option .= '<option value="'.$row['id'].'">'.$row['blockname'].'</option>';
        }
        echo json_encode([
            'block' => $block_option
        ]);
    }
?>