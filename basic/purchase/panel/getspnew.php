<?php include("../../config.php"); ?>
<?php
if(isset($_POST['prid'])) {
  $sql = "SELECT * from `prj_subproject` where `pid`=".$_POST['prid'];
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>Select Sub Project</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->spname."</option>";
    }
  }
} 
?>