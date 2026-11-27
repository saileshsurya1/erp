<?php require_once('../../auth.php');?>
<?php require_once('../../config.php');?>

<?php
if(isset($_POST['category_id']) && !empty($_POST['category_id'])){
 
    $category_id = $_POST['category_id'];

    //echo "SELECT * FROM `prj_category` WHERE status='1' AND id = '$category_id'";
    $t_data = mysqli_query($con,"SELECT * FROM `prj_category` WHERE status='1' AND id = '$category_id'");

    $fetct= mysqli_fetch_object($t_data);

    $code = $fetct->code.'0'.'0'.'0';

    $code;
    //echo "SELECT * FROM `prj_material` WHERE category_id = '$category_id' ORDER BY id DESC LIMIT 1";
    $group_auto_incriment = mysqli_query($con,"SELECT * FROM prj_material WHERE category_id = '$category_id' ORDER BY id DESC LIMIT 1");

    $auto_incrment_count = mysqli_num_rows($group_auto_incriment);

    if($auto_incrment_count != 0){

        $auto_incrment_no = mysqli_fetch_object($group_auto_incriment);

        $data_incriment = $auto_incrment_no->code;

    }

    if($auto_incrment_count == 0){

        echo $code .'0'.'1';

    }else{
        $Y = substr($data_incriment, 4);
        $Y = $Y+1;
        $Z = substr($data_incriment, 0,4);
        echo $Z.$Y ;

    }
}
 ?>