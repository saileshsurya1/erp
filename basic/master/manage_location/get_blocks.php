<?php include("../../config.php"); ?>

<?php

if(isset($_POST['d_id'])) {

	$did = $_POST['d_id'];

  $sql = "SELECT * FROM `prj_block` WHERE `did`= '$did' AND status = '1' " ;

  $res = mysqli_query($con, $sql);

  if(mysqli_num_rows($res) > 0) {

  echo "<option value=''>------- Select Block--------</option>";

    while($row = mysqli_fetch_object($res)) {

      echo "<option value='".$row->id."'>".$row->blockname."</option>";

    }

  }

} else {

  header('location: addgpanchayat.php');

}

?>