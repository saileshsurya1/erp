<?php 
	require_once('../../auth.php'); 
	require_once('../../config.php');
?>

<strong style="color: #b91341;"><?php //echo $organisation; ?></strong>
<input type="hidden" name="orgns" id="orgns" value="<?php //echo $idm; ?>">
<div class="col-lg-12">
<?php
if(isset($_GET['id'])){
	$id=$_GET['id'];
	$query = mysqli_query($con,"select * from dolr_expense_order where id='$id'");
	$fetch = mysqli_fetch_object($query);
}
if(isset($_GET['eid'])){
	$eid=$_GET['eid'];
	$query = mysqli_query($con,"select * from dolr_expense_order where dolr_exp_id='$eid'");
	$fetch = mysqli_fetch_object($query);
}  ?>
	
	<div class="col-lg-3">              
		<div class="form-group">
			<label for="ltr_ctg_nm">Order Value:</label>
			<!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
			<div class="input-group">
			<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
			<input type="text" class="form-control" name="odrval" id="odrval" value="<?php if(isset($_GET['eid'])){ if($fetch->ordervalue!=''){ echo $fetch->ordervalue; }}   ?>" autocomplete="off" placeholder="Enter Request Value" autocomplete="off" required>
			</div> 
		</div>
	</div>
