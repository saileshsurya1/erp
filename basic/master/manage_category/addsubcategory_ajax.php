<?php require_once('../../auth.php');?>
<?php require_once('../../config.php');?>

<?php
 
 $category_under = $_POST['category_under'];
 ?>
<?php
$t_data = mysqli_query($con,"SELECT * FROM prj_category WHERE status='1' AND id = '$category_under'");

$fetct= mysqli_fetch_object($t_data);

$data = $fetct->code;

$subcategory_auto_incriment = mysqli_query($con,"SELECT * FROM prj_subcategory WHERE category_id = '$category_under' ORDER BY id DESC LIMIT 1");

$auto_incrment_count = mysqli_num_rows($subcategory_auto_incriment);

$auto_incrment_no = mysqli_fetch_object($subcategory_auto_incriment);

$data_incriment = $auto_incrment_no->code;


if($auto_incrment_count == 0){

    echo $data.'0';

}else{

echo $data_incriment;

}

 ?>
 