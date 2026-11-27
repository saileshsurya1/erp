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
	$query = mysqli_query($con,"select * from dolr_pymnt_entry where id='$id'");
	$fetch = mysqli_fetch_object($query);
}
if(isset($_GET['eid'])){
	$eid=$_GET['eid'];
	$query = mysqli_query($con,"select * from dolr_paymnt_rqst_orderdtl where dolr_py_rqid='$eid'");
	$fetch = mysqli_fetch_object($query);
}  ?>
	<div class="col-lg-3">
		<div class="form-group">
			<label for="ltr_ctg_nm">Percentage :</label>
			<!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
			<div class="input-group">
			<input type="text" step="0.01" class="form-control" name="prcntg" id="prcntg"   value="<?php if(isset($_GET['eid'])) { if($fetch->ordrprcnt!=''){ $prcnt=$fetch->ordrprcnt; echo "$prcnt"; } }else{ $prcnt=$fetch->agr_prcnt; echo $prcnt;  } ?>"  readonly>
			<span class="input-group-addon"><i class="fa fa-percent"></i></span>
			</div>
		</div>
	</div>
	<div class="col-lg-3">
		<div class="form-group">
			<label for="ltr_ctg_nm">Amount:</label>
			<!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
			<div class="input-group">
			<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
			<input type="text" step="0.01" class="form-control" name="amnt" id="amnt" value="<?php if(isset($_GET['eid'])) { if($fetch->ordramnt!=''){ $amnt=$fetch->ordramnt; echo "$amnt"; } }else{ $ordramnt=$fetch->ordr_val; $amnt=($ordramnt*$prcnt)/100; echo $amnt; } ?>"    readonly>
			</div> 
		</div>
	</div>
	<div class="col-lg-3">              
		<div class="form-group">
			<label for="ltr_ctg_nm">Paid:</label>
			<!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
			<div class="input-group">
			<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
			<input type="text" step="0.01" class="form-control" name="paid" id="paid"  value="<?php if(isset($_GET['eid'])) { if($fetch->ordrpaid!=''){ $paid=$fetch->ordrpaid; echo "$paid"; } }else{ $paid=0; echo $paid; } ?>"    value="<?php $paid=0; echo $paid; ?>" readonly>
			</div> 
		</div>
	</div>
	<div class="col-lg-3">              
		<div class="form-group">
			<label for="ltr_ctg_nm">Balance:</label>
			<!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
			<div class="input-group">
			<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
			<input type="text" step="0.01" class="form-control" name="balnc" id="balnc"   value="<?php if(isset($_GET['eid'])) { if($fetch->ordrblnc!=''){ $balnc=$fetch->ordrblnc; echo "$balnc"; } }else{ $balnc=$amnt-$paid; echo $balnc; } ?>" readonly>
			</div> 
		</div>
	</div>
	<div class="col-lg-3">              
		<div class="form-group">
			<label for="ltr_ctg_nm">Request:</label>
			<!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table     --------------------->
			<div class="input-group">
			<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
			<input type="text" step="0.01" class="form-control" name="rqst" id="rqst" value="<?php if(isset($_GET['eid'])){ if($fetch->ordrrqst!=''){ echo $fetch->ordrrqst; }}   ?>"   autocomplete="off" placeholder="Enter Request Value" autocomplete="off">
			</div> 
		</div>
	</div>


<script>
	$("#prcntg").keyup(function(){ 
		var ordramnt = $("#ordramnt").val();
		var prcntg = $("#prcntg").val();
		if(prcntg!=''){
		var amnt=(ordramnt*prcntg)/100;
		$('#amnt').val(amnt);
		}else{
		var amnt=0;
		$('#amnt').val(amnt);
		}
	});
</script>
