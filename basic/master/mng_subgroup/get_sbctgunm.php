<?php
    include('../../config.php');
    if(isset($_POST['subcategory_under_name'])){
        $subcategory_under_name = $_POST['subcategory_under_name'];

        $t_data = mysqli_query($con,"SELECT * FROM prj_subcategory WHERE status='1' AND id = '$subcategory_under_name'");

        $fetct= mysqli_fetch_object($t_data);

        $code = $fetct->code;

        $code;

        $group_auto_incriment = mysqli_query($con,"SELECT * FROM prj_subgroup WHERE sub_category_id = '$subcategory_under_name' ORDER BY id DESC LIMIT 1");

        $auto_incrment_count = mysqli_num_rows($group_auto_incriment);

        if($auto_incrment_count != 0){
            $auto_incrment_no = mysqli_fetch_object($group_auto_incriment);
            $data_incriment = $auto_incrment_no->code;

        }
        if($auto_incrment_count == 0){
            echo $code . 1;
        }else{
            echo $data_incriment;
        }
    }
?>