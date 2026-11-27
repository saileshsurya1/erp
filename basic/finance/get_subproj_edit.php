<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$vendnm = $_REQUEST['vendnm'];
$pjid = $_REQUEST['prid'];
$jrqid = $_REQUEST['jrqid'];
$bmstr = $_REQUEST['bmstr'];

 

$matt = "SELECT * FROM `prj_joborder_req` WHERE vendor='$vendnm' AND  proj_id='$pjid' AND jon='$jrqid' AND `status`= '1'";


$ftchv = mysqli_query($con,$matt); 
while ($rowv = mysqli_fetch_object($ftchv))
	{ 
       $uniqval = $rowv->uniqval;
	}



?>

<select name="subproj[]" id="subproj" class="form-control" onchange="getbm(this.value,<?php echo $bmstr; ?>)">
<option value="">Select Sub Project</option>
<?php 

$matts = mysqli_query($con,"SELECT * FROM `prj_joborder_req_dtls` WHERE uniqcode='$uniqval' AND `status`= '1' GROUP BY sub_proj_id");
while ($rowms = mysqli_fetch_object($matts))
	{ 
       $sub_proj_id = $rowms->sub_proj_id;
	   
	$mattsw = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id='$sub_proj_id' AND `status`= '1'");
	while ($rowmsw = mysqli_fetch_object($mattsw))
		{ 
		   $spid = $rowmsw->id;
		   $spname = $rowmsw->spname;
		}
?>
<option value="<?php echo $spid; ?>"><?php echo $spname; ?></option>
<?php 	
}

?>
</select>
