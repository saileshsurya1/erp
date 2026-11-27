<?php include("../config.php"); ?>
<?php
if(isset($_POST['s_id'])) {
  $sql = "SELECT * from `crmwtp_district` where status='1' AND `sid`=".mysqli_real_escape_string($con, $_POST['s_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->distname."</option>";
    }
  }
} 
?>

<?php

if(isset($_POST['cust_id'])) {
  
  $c_id = $_POST['cust_id'];
  $sqll = "SELECT x.`model_id`, y.`model_name`,y.`price` from `crm_enquiry` x,`crm_product_details` y where x.`model_id`=y.`id` AND x.`id`=".$c_id;
  $resl = mysqli_query($con, $sqll);
  if(mysqli_num_rows($resl) > 0) {
    
    while($rowl = mysqli_fetch_object($resl)) {
      echo $rowl->model_name.'*'.$rowl->price;
    }
  }
} 



 ?>