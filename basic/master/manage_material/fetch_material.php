<?php
require_once('../../config.php');

if(isset($_POST['query'])){
    $search = mysqli_real_escape_string($con, $_POST['query']);

    $query = "SELECT material_name 
              FROM prj_material 
              WHERE material_name LIKE '%$search%' 
              LIMIT 10";

    $result = mysqli_query($con, $query);

    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
            echo '<a href="#" class="list-group-item list-group-item-action mtrl-item">'
                 .$row['material_name'].
                 '</a>';
        }
    } else {
        echo '<a href="#" class="list-group-item disabled">No Data Found</a>';
    }
}
?>