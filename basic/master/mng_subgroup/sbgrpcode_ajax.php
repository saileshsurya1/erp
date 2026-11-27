<?php
    include('../../config.php');
    if(isset($_POST['group_under']) && !empty($_POST['group_under'])){
 
        $group_under = $_POST['group_under'];
        
        $t_data = mysqli_query($con,"SELECT * FROM prj_group WHERE status='1' AND id = '$group_under'");
        $fetct= mysqli_fetch_object($t_data);
        
        $code = $fetct->code;
        
        $code;
        
        $group_auto_incriment = mysqli_query($con,"SELECT * FROM prj_subgroup WHERE group_id = '$group_under' ORDER BY id DESC LIMIT 1");
        
        $auto_incrment_count = mysqli_num_rows($group_auto_incriment);
        
        if($auto_incrment_count == 0){
        
            echo $code . 0;
        
        }else{
            $auto_incrment_no = mysqli_fetch_object($group_auto_incriment);
        
            $data_increment = $auto_incrment_no->code;
            $numeric_part = substr($data_increment, strlen($code)); 
            $increment_LastNo = $numeric_part+1;
            echo $code.$increment_LastNo;
        
            ///echo $data_incriment;
        
        }
    }
?>