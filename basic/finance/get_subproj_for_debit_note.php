<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php

$trans = $_REQUEST['trans'];
$org = $_REQUEST['org'];
$st = $_REQUEST['st'];
$pr_id = $_REQUEST['pr_id'];
$invno = $_REQUEST['invno'];

 //echo "SELECT * FROM `transport_entry` WHERE org='$org' AND transporter='$trans' AND billstate='$st' AND invno='$invno' AND project='$pr_id'";

 $subproj ="";
 $project ="";
 
	$sqls = mysqli_query($con, "SELECT * FROM `transport_entry` WHERE org='$org' AND transporter='$trans' AND billstate='$st' AND invno='$invno' AND project='$pr_id'");
	while ($rowms = mysqli_fetch_object($sqls))
			{ 

		      $subproj = $rowms->subproj;
		      $project = $rowms->project;
		      $uniqs = $rowms->uniqids;
			}

	   $pjid = "";
	   $spname = "";


	$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_subproject WHERE id='$subproj' and pid='$project'");
	   
		while ($rowm = mysqli_fetch_object($sql_fetchs))
			{ 
		      $pjid = $rowm->pid;
		      $spname = $rowm->spname;
			}
?>

<input type="text" name="subprojs" id="subprojs" readonly class="form-control" value="<?php echo $spname; ?>">
<input type="hidden" name="subproj" id="subproj" class="form-control" value="<?php echo $pjid; ?>">


<?php /*  <select name="subproj" id="subproj" class="form-control" onchange="getDetails()">
<?php 
	   $pjid = "";
	   $spname = "";


	$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_subproject WHERE id='$subproj' and pid='$project'");
	   
		while ($rowm = mysqli_fetch_object($sql_fetchs))
			{ 
		      $pjid = $rowm->pid;
		      $spname = $rowm->spname;
			  
			 ?>
			<option value="<?php echo $pjid; ?>"><?php echo $spname; ?></option>
			<?php  
			  
		    }

?>
</select>  */?>



<input type="hidden" name="uniqs" id="uniqs" value="<?php echo $uniqs; ?>">

<script type="text/javascript">
getDetails();
</script>