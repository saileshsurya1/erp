<?php include("../../config.php"); ?>
<?php
	
	
		if(isset($_POST['bm_id'])) { 

            $bm_id = $_POST['bm_id'];
            //echo $bm_id;
	        $sql_fetchs = mysqli_query($con,"SELECT alias_name FROM `prj_sub_bms` WHERE `id` = '$bm_id' ");
	        $fetchs = mysqli_fetch_object($sql_fetchs);

	        echo $fetchs->alias_name;

	    ?>

<?php } ?>
