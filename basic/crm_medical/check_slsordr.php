 
<?php include("../config.php"); ?>

 <?php
if(isset($_POST['c_id'])) {
  $sql = "SELECT * from `crmmed_payment_entry` where status='1'  AND `customer_id`=".mysqli_real_escape_string($con, $_POST['c_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->amnt_val."</option>";
    }
  }
} 
?>

<?php

if(isset($_POST['amnt_chck'])) {

  

    $amnt_chck_id = $_POST['amnt_chck'];

    $ftquery=mysqli_query($con, "SELECT * From crmmed_sales_order where amnt_id='$amnt_chck_id' AND status='1'");



  if(mysqli_num_rows($ftquery) > 0) 

      {

        echo "Sales Order For The Payment Entry has Already Made.-1";

            }

    

} 

?>