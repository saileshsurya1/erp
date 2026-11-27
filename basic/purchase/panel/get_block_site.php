<?php include("../../config.php"); ?>
<?php
	$id = $_POST['d_id'];
	if(isset($_POST['d_id'])) { ?>
		<option value="">Select Block</option>

		<?php   
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT *  FROM `prj_block` WHERE did = $id AND status='1' ");
	     
			while($fetchs = mysqli_fetch_assoc($sql_fetchs)){ ?>
				
		<?php
				echo "<option value='" . $fetchs['id'] ."'>" . $fetchs['blockname']."</option>";
			}
		?>			
			

<?php } ?>


