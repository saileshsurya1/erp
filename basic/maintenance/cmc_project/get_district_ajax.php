<?php
    require_once('../../config.php');
    if(isset($_POST['state_id'])){
        $state = $_POST['state_id'];
        $district_option = '<option value="">Select District</option>';
        
        $query = "SELECT id,distname FROM prj_district WHERE `sid` = '$state'";
        $result = mysqli_query($con,$query);
        while($row = mysqli_fetch_assoc($result)){
            $district_option .= '<option value="'.$row['id'].'">'.$row['distname'].'</option>';
        }
        echo json_encode([
            'district' => $district_option
        ]);
    }
?>