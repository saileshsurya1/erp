<?php
include('../../config.php');

if(isset($_POST['sbctgory'])){
    $subcategory = $_POST['sbctgory'];

    echo '<option value="">Select Group</option>';
    $query = mysqli_query($con,"SELECT id,`name` FROM prj_group WHERE status = '1' AND subcategory_id = '$subcategory'");
    if(mysqli_num_rows($query)>0){
        while($row = mysqli_fetch_assoc($query)){
            echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
        }
    }
    
}
?>