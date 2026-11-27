<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$trans = $_REQUEST['trans'];
$org = $_REQUEST['org'];
$st = $_REQUEST['st'];
$invno = $_REQUEST['invno'];

	$sqls = mysqli_query($con, "SELECT * FROM `transport_entry` WHERE org='$org' AND transporter='$trans' AND billstate='$st' AND invno='$invno'");
	while ($rowms = mysqli_fetch_object($sqls))
			{ 

		      $project = $rowms->project;
			}

	   $pjid = "";
	   $pname = "";

   
	$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_project WHERE id='$project'");
	   
		while ($rowm = mysqli_fetch_object($sql_fetchs))
			{ 
		      $pjid = $rowm->id;
		      $pname = $rowm->pname;
			}
?>

<input type="text" name="pr_ids" id="pr_ids" readonly class="form-control" value="<?php echo $pname; ?>">
<input type="hidden" name="pr_id" id="pr_id" class="form-control" value="<?php echo $pjid; ?>">


<?php /* <select name="pr_id" id="pr_id" class="form-control" onchange="subProjLoad()">
<?php 
	   $pjid = "";
	   $pname = "";

   
	$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_project WHERE id='$project'");
	   
		while ($rowm = mysqli_fetch_object($sql_fetchs))
			{ 
		      $pjid = $rowm->id;
		      $pname = $rowm->pname;
			  
			 ?>
			<option value="<?php echo $pjid; ?>"><?php echo $pname; ?></option>
			<?php  
			  
		    }

?>
</select> */?>

<script type="text/javascript">
subProjLoad();
</script>