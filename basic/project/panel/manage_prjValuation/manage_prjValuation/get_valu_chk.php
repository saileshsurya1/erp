<?php 
    include("../../../config.php"); 
?>
<?php
	$id = $_POST['p_id'];
	$subid = $_POST['sid'];
	if(isset($_POST['p_id'])) { 
		$selvill = mysqli_query($con, "SELECT `project_id`,`subprj_id` FROM `prj_village_qty` WHERE `project_id` = $id AND `subprj_id` = $subid AND `first_stage_aprrove`='1' and `second_stage_aprrove`='1' and  `status` = '1'");
		$countvill = mysqli_num_rows($selvill);
	    if($countvill>0){
	    	//--old query
		    //$sel = mysqli_query($con, "SELECT `project_id`,`subprj_id` FROM `prj_valuation` WHERE `project_id` = $id AND `subprj_id` = $subid AND first_stage_aprrove!='3' AND second_stage_aprrove!='3' AND `status` = '1'");
		    //-- new query
		    $sel = mysqli_query($con, "SELECT `project_id`,`subprj_id` FROM `prj_valuation` WHERE `project_id` = $id AND `subprj_id` = $subid AND approve_status!='6' AND `status` = '1'");
		    $countn = mysqli_num_rows($sel);
		    if($countn > 0){

				$selfetch = mysqli_fetch_object($sel);

				$pid = $selfetch->project_id;
				$soid = $selfetch->subprj_id;
			}

		    $sels = mysqli_query($con, "SELECT `project_id`,`subprj_id` FROM `prj_bms_valuation` WHERE `project_id` = $id AND `subprj_id` = $subid AND `status` = '1'");

		    $countno = mysqli_num_rows($sels);

			if($countno > 0){
				$selfetchs = mysqli_fetch_object($sels);
				$prid = $selfetchs->project_id;
				$sbid = $selfetchs->subprj_id;
			}

	        ?>
	        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"><br>
					<a href="prj_valuation_add.php?prj_id=<?php echo $id;?>&sub_id=<?php echo $subid;?>" class="btn btn-primary" <?php if($countn > 0 && $pid == $id && $soid == $subid){echo "disabled";} ?>><?php if($countn > 0 && $pid == $id && $soid == $subid){echo"Project Valuation Completed";}else{echo "Project Valuation";} ?> </a>
				</div>

				<!-- <div class="col-lg-3"><br>
					<a href="bms_valuation.php?prj_id=<?php echo $id;?>&sub_id=<?php echo $subid;?>" class="btn btn-success" <?php if($countno > 0 && $prid == $id && $sbid == $subid){echo "disabled";} ?>><?php if($countno > 0 && $prid == $id && $sbid == $subid){echo"Billing Milestone Valuation Completed";}else{echo "Billing Milestone Valuation";} ?></a>
				</div> -->
			</div>
		    <?php 
		}else{
			$sql_fetchs = mysqli_query($con,"SELECT x.* FROM `prj_bill_material` x, `prj_order` y WHERE  x.`project_name` = y.`id` AND y.`project_name`='$id' and x.`sub_id`='$subid'  ");
			if(mysqli_num_rows($sql_fetchs) > 0) {
	        	$sel = mysqli_query($con, "SELECT `project_id`,`subprj_id` FROM `prj_valuation` WHERE `project_id` = $id AND `subprj_id` = $subid AND approve_status!='3' AND `status` = '1'");

				$countn = mysqli_num_rows($sel);
	            ?>
		        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"><br>
						<a href="prj_valuation_add.php?prj_id=<?php echo $id;?>&sub_id=<?php echo $subid;?>" class="btn btn-primary" <?php if($countn > 0 ){echo "disabled";} ?>><?php if($countn > 0){echo"Project Valuation Completed";}else{echo "Project Valuation";} ?> </a>
					</div>

					<!-- <div class="col-lg-3"><br>
						<a href="bms_valuation.php?prj_id=<?php echo $id;?>&sub_id=<?php echo $subid;?>" class="btn btn-success" <?php if($countno > 0 && $prid == $id && $sbid == $subid){echo "disabled";} ?>><?php if($countno > 0 && $prid == $id && $sbid == $subid){echo"Billing Milestone Valuation Completed";}else{echo "Billing Milestone Valuation";} ?></a>
					</div> -->
				</div>

		        <?php
		    }else{
		    	?>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="notes">
						<h5>No Village Qty Found On this Sub-Project.Please Add BMS Village Qty in <a href="../add_village_qty.php" >Village Qty</a> section.</h5>
					</div>
					
				</div>
				<?php
			}
        }
    }
  ?>

