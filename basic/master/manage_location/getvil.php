<?php include("../../config.php"); ?>

<?php

if(isset($_POST['v_id'])) {

	$vlg = $_POST['v_id'];

  $sql = "select * from `prj_village` where `gid`= '$vlg' AND status = '1' ";

  $res = mysqli_query($con, $sql);

  if(mysqli_num_rows($res) > 0) {

    echo "<option value=''>------- Select Village--------</option>";

    while($row = mysqli_fetch_object($res)) {

      echo "<option value='".$row->id."'>".$row->villagename."</option>";

    }

  }

} else {

  header('location: addhabitat.php');

}

?>