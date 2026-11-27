<?php
include("../../config.php");
    $prjid = $_POST['prid'];
    $reid = $_POST['rid'];
    if(isset($_POST['prid'])) { 

    	$que = mysqli_query($con,"SELECT `unique_id` FROM `prj_rfq` WHERE `prj_id` = $prjid AND rfq_no = $reid; ");
    	$ftch = mysqli_fetch_object($que);
    	echo $ftch->unique_id;
    }
?>