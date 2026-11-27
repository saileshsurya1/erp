<?php include("../config.php"); ?>
<?php
if(isset($_POST['l_id'])) {
  $sql = "SELECT * from `crmretail_locality` where status='1' AND `distid`=".mysqli_real_escape_string($con, $_POST['l_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->localityname."</option>";
    }
  }
} 
?>