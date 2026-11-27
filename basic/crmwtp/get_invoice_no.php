 
<?php include("../config.php"); ?>

 <?php
if(isset($_POST['customer_id'])) {
	$comp_id=$_POST['company'];
  $sql = "SELECT x.* from `crmwtp_dispatch_details` x ,crmwtp_po_details y where x.status='1' AND x.`dispatch_status` = '3' AND x.`so_no`=y.`ref_id` AND y.`organisation`='$comp_id' AND x.`customer`=".mysqli_real_escape_string($con, $_POST['customer_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->invoice_no ."</option>";
    }
  }
} 
?>