<?php include("../../config.php"); ?>

<?php

if(isset($_POST['s_id'])) {

	$st_id = $_POST['s_id'];

  $sql = "SELECT * FROM `prj_district` WHERE `sid`= '$st_id' AND status = '1' ";

  $res = mysqli_query($con, $sql);

  if(mysqli_num_rows($res) > 0) {

    echo "<option value=''>------- Select District --------</option>";

    while($row = mysqli_fetch_object($res)) {

      echo "<option value='".$row->id."'>".$row->distname."</option>";

    }

  }

} else {

  header('location: addblock.php');

}

?>