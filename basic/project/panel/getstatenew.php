<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { ?>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT x.* , y.*,  z.*  FROM `prj_order_details` x , `prj_order` y, `prj_state` z WHERE x.unique_id =y.unique_id AND  x.sid = z.id AND y.project_name = $id AND x.status='1' ");
	        $fetchs = mysqli_fetch_assoc($sql_fetchs);
	    ?>

	  	<div class="form-group">
			<label for="district">State Name</label>
			<select name="state" id="state" class="form-control" readonly>
				<?php echo "<option value='" . $fetchs['id'] ."'>" . $fetchs['sname']."</option>";?>			
			</select>
		</div>

<?php } ?>
