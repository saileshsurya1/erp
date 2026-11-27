<?php include("../../config.php"); ?>

<?php

if(isset($_POST['g_id'])) {

	$gid = $_POST['g_id'];

  $sql = "SELECT  * from `prj_gpanchayat` where `bid`= '$gid' AND `status` = '1'";

  $res = mysqli_query($con, $sql);

  if(mysqli_num_rows($res) > 0) {

    echo "<option value=''>------- Select Grampanchayat --------</option>";

    while($row = mysqli_fetch_object($res)) {

      echo "<option value='".$row->id."'>".$row->gpname."</option>";

    }

  }

} 
else {

  header('location: addvillage.php');

}

?>