<?php
include('../../config.php');

    if(isset($_POST['sctgory'])){
        $scategory = $_POST['sctgory'];

        // Get subgroup base code
        $t_data = mysqli_query($con,"SELECT * FROM prj_subcategory WHERE status='1' AND id = '$scategory'");
        $fetct = mysqli_fetch_object($t_data);
        $code = $fetct->code;

        // Get last inserted material for this subgroup
        $query = mysqli_query($con,"SELECT * FROM prj_group WHERE subcategory_id = '$scategory' ORDER BY id DESC LIMIT 1");

        if(mysqli_num_rows($query) == 0){
            // No record → start with 1
            echo $code . '1';
        }else{
            $row = mysqli_fetch_object($query);
            $data_increment = $row->code;

            // Extract numeric part
            $numeric_part = substr($data_increment, strlen($code));
            $increment_LastNo = $numeric_part + 1;

            echo $code . $increment_LastNo;
        }
    }
?>