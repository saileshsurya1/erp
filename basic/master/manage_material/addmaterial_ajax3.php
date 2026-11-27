<?php require_once('../../auth.php');?>
<?php require_once('../../config.php');?>

<?php
if(isset($_POST['subgroup_id']) && !empty($_POST['subgroup_id'])){
    $subgroup_id = $_POST['subgroup_id'];

    $t_data = mysqli_query($con,"SELECT * FROM prj_subgroup WHERE status='1' AND id = '$subgroup_id'");

    $fetct= mysqli_fetch_object($t_data);

    $code = $fetct->code;

    $code;

    $group_auto_incriment = mysqli_query($con,"SELECT * FROM prj_material WHERE subgroup_id = '$subgroup_id' ORDER BY id DESC LIMIT 1");

    $auto_incrment_count = mysqli_num_rows($group_auto_incriment);

    if($auto_incrment_count != 0){

        $auto_incrment_no = mysqli_fetch_object($group_auto_incriment);

        $data_incriment = $auto_incrment_no->code;

    }

    if($auto_incrment_count == 0){
        echo $code .'0';
    }else{
        echo $data_incriment;
    }
}

 ?>