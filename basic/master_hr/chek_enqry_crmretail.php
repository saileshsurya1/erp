<?php include("../config.php"); ?>
<?php
if(isset($_POST['prd_id'])) {
  $sql = "SELECT * from `crmretail_subprdct` where `prdct_id`=".mysqli_real_escape_string($con, $_POST['prd_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->sub_prdct_nme."</option>";
    }
  }
} 
?>