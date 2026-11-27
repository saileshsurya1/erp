<?php include("../../config.php"); ?>


<?php
if(isset($_POST['suplr_id'])) {
  $suplr_id = $_POST['suplr_id'];

  $sql1 = "SELECT * FROM `prj_supplier` x WHERE `id` = $suplr_id";

  $res1 = mysqli_query($con, $sql1);
  $row1 = mysqli_fetch_object($res1);

  
  echo $row1->supplier_address.'*'.$row1->sup_tin_no.'*'.$row1->supplier_mail.'*'.$row1->supplier_contact; 
} 
?>