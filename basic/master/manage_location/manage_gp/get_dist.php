<?php
include('../../../config.php');

if(isset($_POST['state'])){
    $state_id = $_POST['state'];

    echo '<option value="">--Select District--</option>';
    $query = mysqli_query($con,"SELECT id,`distname` FROM prj_district WHERE `sid` = '$state_id' AND `status` = '1'");
    if(mysqli_num_rows($query)>0){
        while($row = mysqli_fetch_assoc($query)){
            echo '<option value="'.$row['id'].'">'.$row['distname'].'</option>';
        }
    }
    
}
?>