<?php require_once('../auth.php');?>
<?php require_once('../config.php');?>

<?php
 
 $category_id = $_POST['category_id'];
 ?>
<?php
$t_data = mysqli_query($con,"SELECT * FROM prj_category WHERE status='2' AND id = '$category_id'");

$fetct= mysqli_fetch_object($t_data);

$code = $fetct->code.'0'.'0'.'0';

$code;

$group_auto_incriment = mysqli_query($con,"SELECT * FROM prj_material WHERE category_id = '$category_id' ORDER BY id DESC LIMIT 1");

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

 ?>