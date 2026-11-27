 
<?php include("../../config.php"); ?>


 <?php
if(isset($_POST['customer_id'])) {
	$comp_id=$_POST['company'];
    $sql = "SELECT x.* from `rtl_dispatch_details` x ,rtl_add_so y where x.status='1' AND x.`dispatch_status` = '1' AND x.`so_no`=y.`ref_id` AND y.`organisation`='$comp_id' AND x.`customer`=".mysqli_real_escape_string($con, $_POST['customer_id']);

     // $sql = "SELECT x.* from `rtl_dispatch_details` x ,rtl_add_so y, rtl_return_inward_items z where x.status='1' AND x.`dispatch_status` = '1' AND x.`so_no`=y.`ref_id` AND z.`return_id`= x.`do_id` AND y.`organisation`='$comp_id' AND x.`customer`=".mysqli_real_escape_string($con, $_POST['customer_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->challan_no ."</option>";
    }
  }
} 
?>