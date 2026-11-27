<?php include("../../config.php"); ?>

<?php
if(isset($_POST['o_id'])) {
  $sql = "SELECT x.*,y.`sname` from `pur_address` x,`prj_state` y where x.`status`='1' AND x.`addrss_type` = 'Billing Address' AND x.`sid`=y.`id` AND x.`org_id`=". $_POST['o_id'];
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->sname."</option>";
    }
  }
  else{
  	 echo "<option value=''>--Select--</option>";
  }
} 
?>

<?php
if(isset($_POST['or_id'])) {
  $sql1 = "SELECT x.*,y.`sname` from `pur_address` x,`prj_state` y where x.`status`='1'  AND x.`sid`=y.`id` AND x.`org_id`=". $_POST['or_id'];
  $res1 = mysqli_query($con, $sql1);
  if(mysqli_num_rows($res1) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row1 = mysqli_fetch_object($res1)) {
      echo "<option value='".$row1->id."'>".$row1->sname."</option>";
    }
  }
  else{
  	 echo "<option value=''>--Select--</option>";
  }
} 
?>


<?php
if(isset($_POST['bill_id'])) {
  $sql2 = "SELECT x.*,y.`distname` from `pur_address` x,`prj_district` y where x.`status`='1'  AND x.`did`=y.`id` AND x.`id`=". $_POST['bill_id'];
  $res2 = mysqli_query($con, $sql2);
  if(mysqli_num_rows($res2) > 0) {
   
    while($row2 = mysqli_fetch_object($res2)) {

    ?>
	<div class="form-group">
		<label for="">Billing Details</label>
	    <textarea name="billing_address" id="billing_address" class="form-control" readonly>District: <?php echo $row2->distname; ?>&#13;&#10;Address: <?php echo $row2->addrs_1; ?>, <?php echo $row2->addrs_2; ?>, <?php echo $row2->addrs_3; ?>&#13;&#10;GST No: <?php echo $row2->gst_no; ?>
	    </textarea>	
	</div>
     
 <?php   }
  }

} 
?>

<?php
if(isset($_POST['ship_id'])) {
  $sql3 = "SELECT x.*,y.`distname` from `pur_address` x,`prj_district` y where x.`status`='1'  AND x.`did`=y.`id` AND x.`id`=". $_POST['ship_id'];
  $res3 = mysqli_query($con, $sql3);
  if(mysqli_num_rows($res3) > 0) {
   
    while($row3 = mysqli_fetch_object($res3)) {

    ?>	
	<div class="form-group">
		<label for="">Shipping Details</label>
	    <textarea name="shipping_address" id="shipping_address" class="form-control" readonly>District: <?php echo $row3->distname; ?>&#13;&#10;Address: <?php echo $row3->addrs_1; ?>, <?php echo $row3->addrs_2; ?>, <?php echo $row3->addrs_3; ?>&#13;&#10;GST No: <?php echo $row3->gst_no; ?>
	    </textarea>	
	</div>
     
 <?php   }
  }

} 
?>