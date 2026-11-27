<?php include("../../config.php"); ?>
<?php
$id = $_POST['p_id'];
$subid = $_POST['sid'];
if(isset($_POST['p_id']) && isset($_POST['sid'])) { ?>
	
	<div class="col-lg-12">
		<div class="col-lg-3"><br>
			<a href="req_ofc.php?pid=<?php echo $id;?>&spid=<?php echo $subid;?>" class="btn btn-primary">Office Requsition Form </a>
		</div>
		
	</div>

<?php 
	
} ?>
