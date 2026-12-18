<?php include("../../config.php"); ?>
<?php
  $action = $_REQUEST['action'];
  if($action=="updaterentapprv") {
    $id = $_POST['id'];
    $status = $_POST['status'];
    if ($status==1) {
      $nwsts = 0;
    }else{
      $nwsts = 1;
    }
    $updt = "UPDATE `rent_approval` SET `status`='$nwsts' WHERE `id`='$id'";
    if (mysqli_query($con, $updt)) {
      echo 1;
    } else {
      echo 2;
    }
  }
  if($action=="updaterentdtls") {
    $id = $_POST['id'];
    $status = $_POST['status'];
    if ($status==1) {
      $nwsts = 0;
    }else{
      $nwsts = 1;
    }
    $updt = "UPDATE `rent_entry_details` SET `status`='$nwsts' WHERE `id`='$id'";
    if (mysqli_query($con, $updt)) {
      echo 1;
    } else {
      echo 2;
    }
  }
?>

