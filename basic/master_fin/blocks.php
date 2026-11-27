<?php include("../config.php"); ?>

<?php

if(isset($_POST['did'])) {

  $sql = "SELECT * FROM main_block WHERE did=".mysqli_real_escape_string($con, $_POST['did']) ." ORDER BY `bname` ASC";

  $res = mysqli_query($con, $sql);

  if(mysqli_num_rows($res) > 0) {

    echo "<option value=''>Choose Block</option>";

    while($row = mysqli_fetch_object($res)) {

      echo "<option value='".$row->id."'>".$row->bname."</option>";

    }

  }

} else {

  header('location: add_gp.php');

}

?>