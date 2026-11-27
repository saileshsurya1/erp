<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$sid = $_POST['sp_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT po_no FROM `prj_po_order` WHERE `prj_id`= $id");
	        $fetchs = mysqli_fetch_object($sql_fetchs);
	    ?>

	  	<div class="form-group">
			<label for="pono">PO No</label>
			<input type="text" class="form-control" name="po_no" id="po_no" value="<?php if(isset($fetchs->po_no)){echo $fetchs->po_no;}else{echo "No PO Generated";} ?>" readonly>
		</div>

<?php } ?>
