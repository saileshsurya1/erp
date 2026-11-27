<?php include("../../config.php"); ?>
<?php
    if (isset($_POST['undergrp'])) {
        $undergrp = mysqli_real_escape_string($con, $_POST['undergrp']);
        $grtid = isset($_POST['grptypid']) ? $_POST['grptypid'] : '';
        
        if ($undergrp == "Head") {
            $hdqr = mysqli_query($con, "SELECT `id`, `headnm`,`status` FROM `fin_grouping_head` WHERE `status`='1'");
            echo "<option value=''>--- Select Head ---</option>";
            while ($fthhd = mysqli_fetch_object($hdqr)) {
                $slct = ($grtid == $fthhd->id) ? "selected" : "";
                echo "<option value='".$fthhd->id."' ".$slct.">".$fthhd->headnm."</option>";
            }
        } elseif ($undergrp == "Group") {
            $grpqr = mysqli_query($con, "SELECT `id`, `groupnm`,`status` FROM `fin_grouping_group` WHERE `status`='1'");
            echo "<option value=''>--- Select Group ---</option>";
            while ($fthgrp = mysqli_fetch_object($grpqr)) {
                $slct = ($grtid == $fthgrp->id) ? "selected" : "";
                echo "<option value='".$fthgrp->id."' ".$slct.">".$fthgrp->groupnm."</option>";
            }
        } elseif ($undergrp == "Sub Group") {
            $sbgrpqr = mysqli_query($con, "SELECT `id`, `subgrpnm`,`status` FROM `fin_grouping_subgroup` WHERE `status`='1'");
            echo "<option value=''>--- Select Sub Group ---</option>";
            while ($fthsbgrp = mysqli_fetch_object($sbgrpqr)) {
                $slct = ($grtid == $fthsbgrp->id) ? "selected" : "";
                echo "<option value='".$fthsbgrp->id."' ".$slct.">".$fthsbgrp->subgrpnm."</option>";
            }
        } elseif ($undergrp == "Type") {
            $typqr = mysqli_query($con, "SELECT `id`, `typenm`,`status` FROM `fin_grouping_type` WHERE `status`='1'");
            echo "<option value=''>--- Select Type ---</option>";
            while ($fthtyp = mysqli_fetch_object($typqr)) {
                $slct = ($grtid == $fthtyp->id) ? "selected" : "";
                echo "<option value='".$fthtyp->id."' ".$slct.">".$fthtyp->typenm."</option>";
            }
        }
    } else {
        echo "<option value=''>Select A Valid Grouping Under</option>";
    }

?>