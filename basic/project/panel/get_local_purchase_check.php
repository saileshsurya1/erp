<?php include("../../config.php"); ?>
<?php
$id = $_POST['p_id'];
$subid = $_POST['sid'];
if(isset($_POST['p_id'])) { ?>
	
	<?php
		$test = "SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' AND y.`project_name`='$id' AND z.`sp_name`='$subid' AND y.approve_status='1'  ORDER BY y.`id` DESC";
        $result = mysqli_query($con,$test); // Modified later
        $cnt = mysqli_num_rows($result);
    if($cnt>0)
   	{
        $fetchp=mysqli_fetch_object($result);
        //Bom wise requisition check and create.
        $sel = mysqli_query($con, "SELECT * FROM `prj_bill_material` WHERE `project_name` = '$fetchp->id' AND `sub_id` = '$subid' AND `first_aprv_status`='1' AND `second_aprv_status`='1' AND `status` = '1'");
        $countn = mysqli_num_rows($sel);
        if($countn > 0){
        $row=mysqli_fetch_object($sel);
        if($row->bom_type=='0')
        {
	?>
	<div class="col-lg-12">
		<div class="col-lg-3"><br>
			<a href="local_purchase.php?id=<?php echo $fetchp->id;?>" class="btn btn-primary">Raise Local Purchase </a>
		</div>
		
	</div>
	<?php }
		else{ ?>

		<div class="col-lg-12">
			<div class="col-lg-3"><br>
				<a href="local_purchase.php?id=<?php echo $fetchp->id;?>" class="btn btn-primary">Raise Local Purchase </a>
			</div>
			
		</div>

	<?php  } 
	 } else{ ?>

	<div class="col-lg-12">
		<div class="col-lg-3"><br>
			<a href="local_purchase.php?id=<?php echo $fetchp->id;?>" class="btn btn-primary">Raise Local Purchase</a>
		</div>
		
	</div>

<?php  } 
	}
	else{
		?>
		<div class="col-lg-12">
		<div class="notes">
			<h5>No Order Receipt Found On this Sub-Project.Please Create Order in <a href="order_receipt.php" >order receipt</a> section.</h5>
		</div>
		
	</div>
	<?php
	}
} ?>
