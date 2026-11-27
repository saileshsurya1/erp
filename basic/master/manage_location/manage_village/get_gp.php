<?php
    include('../../../config.php');
    if(isset($_POST['block'])){
        $blk_id = $_POST['block'];
        echo '<option value="">--Select GP--</option>';
        $qry = mysqli_query($con,"SELECT id,gpname FROM prj_gpanchayat WHERE `bid`='$blk_id' AND `status`= '1'");
        if($qry->num_rows > 0 ){
            while( $ftch_qry = $qry->fetch_object()){
                echo "<option value = '".$ftch_qry->id."'>".$ftch_qry->gpname."</option>";
            }
                
        }
    }
?>