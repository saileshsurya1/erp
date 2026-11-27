<?php require_once('../../auth.php');?>
<?php require_once('../../config.php');?>

<?php
if(isset($_POST['sub_category']) && !empty($_POST['sub_category'])){
 
    $sub_category = $_POST['sub_category'];

    $t_data = mysqli_query($con,"SELECT * FROM prj_subcategory WHERE status='1' AND id = '$sub_category'");

    $fetct= mysqli_fetch_object($t_data);

    $code = $fetct->code.'0'.'0';

    $code;

    $group_auto_incriment = mysqli_query($con,"SELECT * FROM prj_material WHERE subcategory_id = '$sub_category' ORDER BY id DESC LIMIT 1");

    $auto_incrment_count = mysqli_num_rows($group_auto_incriment);

    $auto_incrment_no = mysqli_fetch_object($group_auto_incriment);

    $data_incriment = $auto_incrment_no->code;

    if($auto_incrment_count == 0){

        echo $code .'0';

    }else{

        echo $data_incriment;

    }
}
?>