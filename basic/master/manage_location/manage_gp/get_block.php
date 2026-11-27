<?php
    include('../../../config.php');
    if(isset($_POST['dist'])){
        $dist_id = $_POST['dist'];
        echo '<option value="">--Select Block--</option>';
        $qry = mysqli_query($con,"SELECT id,blockname FROM prj_block WHERE `did`='$dist_id' AND `status` = '1'");
        if($qry->num_rows > 0 ){
            while( $ftch_qry = $qry->fetch_object()){
                echo "<option value = '".$ftch_qry->id."'>".$ftch_qry->blockname."</option>";
            }
                
        }
    }
?>