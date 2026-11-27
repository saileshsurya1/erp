<?php include("../../config.php"); ?>
<?php
if(isset($_POST['pr_type'])) {
?>
  <?php
  $pq = "SELECT id,fullname FROM mstr_emp WHERE `status`='1'";
  $res=mysqli_query($con,$pq); 
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>-- Select --</option>";
    while($row = mysqli_fetch_object($res)) {
        echo "<option value='".$row->id."'>".$row->fullname."</option>";
    }
  }
}
?>