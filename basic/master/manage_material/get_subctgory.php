<?php
include('../../config.php');

if(isset($_POST['ctgory'])){
    $category = $_POST['ctgory'];

    echo '<option value="">Select SubCategory</option>';
    $query = mysqli_query($con,"SELECT id,`name` FROM prj_subcategory WHERE status = '1' AND category_id = '$category'");
    if(mysqli_num_rows($query)>0){
        while($row = mysqli_fetch_assoc($query)){
            echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
        }
    }
    
}
?>