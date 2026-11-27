<?php
include('../../config.php');

if(isset($_POST['grp'])){
    $group = $_POST['grp'];

    echo '<option value="">Select Subgroup</option>';
    $query = mysqli_query($con,"SELECT id,`name` FROM prj_subgroup WHERE status = '1' AND group_id = '$group'");
    if(mysqli_num_rows($query)>0){
        while($row = mysqli_fetch_assoc($query)){
            echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
        }
    }
    
}
?>