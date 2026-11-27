<?php include("../config.php"); ?>

<?php
  if (isset($_POST['undergrp'])) {

		$undergrp = mysqli_real_escape_string($con, $_POST['undergrp']);
    $grtid = (isset($_POST['grptypid']))?$_POST['grptypid']:'';

    if ($undergrp == "Head") {
      $hdqr = mysqli_query($con, "SELECT * FROM `fin_grouping_head` WHERE `status`='1'");
      echo "<option value=''>--- Pick A Head ---</option>";
      while ($fthhd = mysqli_fetch_object($hdqr)) {
        $slct = '';
        if ($grtid == $fthhd->id) {
          $slct = "selected";
        }
        echo "<option value='".$fthhd->id."' ".$slct.">".$fthhd->headnm."</option>";
      }
    }

    else if ($undergrp == "Group") {
      $grpqr = mysqli_query($con, "SELECT * FROM `fin_grouping_group` WHERE `status`='1'");
      echo "<option value=''>--- Pick A Group ---</option>";
      while ($fthgrp = mysqli_fetch_object($grpqr)) {
        $slct = '';
        if ($grtid == $fthgrp->id) {
          $slct = "selected";
        }
        echo "<option value='".$fthgrp->id."' ".$slct.">".$fthgrp->groupnm."</option>";
      }
    }

    else if ($undergrp == "Sub Group") {
      $sbgrpqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subgroup` WHERE `status`='1'");
      echo "<option value=''>--- Pick A Sub Group ---</option>";
      while ($fthsbgrp = mysqli_fetch_object($sbgrpqr)) {
        $slct = '';
        if ($grtid == $fthsbgrp->id) {
          $slct = "selected";
        }
        echo "<option value='".$fthsbgrp->id."' ".$slct.">".$fthsbgrp->subgrpnm."</option>";
      }
    }

    else if ($undergrp == "Type") {
      $typqr = mysqli_query($con, "SELECT * FROM `fin_grouping_type` WHERE `status`='1'");
      echo "<option value=''>--- Pick A Type ---</option>";
      while ($fthtyp = mysqli_fetch_object($typqr)) {
        $slct = '';
        if ($grtid == $fthtyp->id) {
          $slct = "selected";
        }
        echo "<option value='".$fthtyp->id."' ".$slct.">".$fthtyp->typenm."</option>";
      }
    }
  }

  else {
    echo "<option value=''>Select A Valid Grouping Under</option>";
  }

?>