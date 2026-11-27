<?php 
	require_once('../../auth.php'); 
	require_once('../../config.php'); 

	$organisation = "Organisation Name";
	$idd = $_REQUEST['idd'];
	
  $query = mysqli_query($con, "SELECT * from prj_organisation WHERE id='$idd'");

	while($fetch=mysqli_fetch_object($query))
	{
		$idm = $fetch->id;
		$organisation = $fetch->organisation;
	}
?>

<strong style="color: #b91341;"><?php echo $organisation; ?></strong>
<input type="hidden" name="orgns" id="orgns" value="<?php echo $idm; ?>">

<script>
		//        window.location.reload();

</script>
