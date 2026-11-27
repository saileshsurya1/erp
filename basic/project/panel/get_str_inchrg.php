<?php include("../../config.php"); ?>
<?php
	$godown_id = $_POST['godown_id'];
	if(isset($_POST['godown_id'])) { ?>

		<?php
                                
            $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$godown_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
            $resm = mysqli_query($con,$newm);
            $fetchs = mysqli_fetch_object($resm);
            if(isset($fetchs->fullname)){
            	echo $fetchs->fullname;
            }
        ?>

<?php } ?>
