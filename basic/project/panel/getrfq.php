<?php include("../../config.php"); ?>
<?php
if(isset($_POST['prid'])) {
  $sql = "select DISTINCT `rfq_no` from `prj_quotation` where `prj_id`=".$_POST['prid'];
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>------- Select --------</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->rfq_no."'>".$row->rfq_no."</option>";
    }
  }
} 
?>