<?php include("../config.php"); ?>

<?php

if(isset($_POST['gpid'])) {

  $sql = "SELECT * FROM main_village WHERE gpid=".mysqli_real_escape_string($con, $_POST['gpid'])." ORDER BY `vname` ASC";

  $res = mysqli_query($con, $sql);

  if(mysqli_num_rows($res) > 0) {

    echo "<option value=''>Choose Village</option>";

    while($row = mysqli_fetch_object($res)) {

      echo "<option value='".$row->id."'>".$row->vname."</option>";

    }

  }

} else {

  header('location: add_village.php');

}

?>