<?php include("../../config.php"); ?>
<?php
    if (isset($_POST['groupid'])) {
		$groupid = mysqli_real_escape_string($con, $_POST['groupid']);
        $gtsbgrp = mysqli_query($con, "SELECT `id`, `groupid`, `subgrpnm`, `status` FROM `fin_grouping_subgroup` WHERE `groupid`='$groupid' AND `status`='1'");
        if (mysqli_num_rows($gtsbgrp) > 0) {
    	    echo "<option value=''>--- Select The Sub Group Name ---</option>";
	        while ($fthsbgrp = mysqli_fetch_object($gtsbgrp)) {
	    	    echo "<option value='".$fthsbgrp->id."'>".$fthsbgrp->subgrpnm."</option>";
	        }
        }
        else {
    	    echo "<option value=''>No Sub Groups Found</option>";
        }
    }
?>