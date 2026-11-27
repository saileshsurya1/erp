
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['s_id'])) {
  $s_id = $_POST['s_id'];
  $sql = "SELECT * from prj_subproject where `pid` = '$s_id' AND `status`='1'";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {?>
     <option value=''>--SELECT--</option>
   <?php while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->spname."</option>";
    }
  }
} 
?>


