 
<?php include("../config.php"); ?>

 <?php
if(isset($_POST['c_id'])) {
  $sql = "SELECT * from `crmwtp_proforma_invoice` where status='1' AND `pi_status` = 'Accepted' AND `customer_id`=".mysqli_real_escape_string($con, $_POST['c_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->invce_no ."</option>";
    }
  }
} 
?>


<?php
if(isset($_POST['invc_id'])) {
    $inv_nm = $_POST['invc_id'];
  $sql1 = "SELECT x.*,y.`distname`,z.`sname` FROM `crmwtp_proforma_invoice` x,`crmwtp_district` y,`crmwtp_state` z WHERE x.`state_id`=z.`id` AND x.`dist_id`= y.`id` AND x.`status`='1' AND x.`id`=".$inv_nm;
  $res1 = mysqli_query($con, $sql1);
  if(mysqli_num_rows($res1) > 0) {
 
    while($row1 = mysqli_fetch_object($res1)) {

        echo $row1->bill_addrss.'*'.$row1->sname.'*'.$row1->distname.'*'.$row1->mob_no.'*'.$row1->email.'*'.$row1->amnt_in_totl .'*'.$row1->state_id.'*'.$row1->dist_id ; 
      
    }
  }
} 
?>

<?php

if(isset($_POST['invoice_chck'])) {

  

    $invoice_chck_id = $_POST['invoice_chck'];

    $ftquery=mysqli_query($con, "SELECT * From crmwtp_payment_entry where inv_id='$invoice_chck_id' AND status='1'");



  if(mysqli_num_rows($ftquery) > 0) 

      {

        echo "Payment Entry For The Invoice No has Already Made.-1";

            }

    

} 

?>