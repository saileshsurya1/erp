<?php 
require_once('../config.php'); 
require_once('../auth.php');

if(isset($_POST['loc']) && $_POST['loc']==2) {
	$t=$_POST['t'];
	$project_id=$_POST['project_id'];
	$sp_id=$_POST['sp_id'];
?>

<label for="lc">NEXT LOCATION</label>
<select name="location1" id="location" class="form-control" required>
<option value="">Choose Location</option>
<?php
$sql_location = mysqli_query($con,"SELECT x.*,y.cmcflowloc,y.id as flow_loc_id FROM coll_cmc_master x,coll_cmcflowloc y WHERE x.pid='$project_id' AND x.spid='$sp_id' AND x.cmcflow_match_id=y.cmcflow_match_id");
while($fetch_location = mysqli_fetch_object($sql_location)){
	if($fetch_location->cmcflowloc!=""){
	$master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$fetch_location->cmcflowloc' AND parent_name='master-jccflowlocation'");
	if(mysqli_num_rows($master_type_dtls_sql)>0){
	$cmcflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
	$mstr_type_value=$cmcflowloc_row->mstr_type_value;
	}
	}else{
	$mstr_type_value="";
	}
?>
<option value="<?php echo $fetch_location->flow_loc_id;?>"><?php echo $mstr_type_value;?></option>
<?php }
?>
</select>
<?php }else{?>
<?php }?>