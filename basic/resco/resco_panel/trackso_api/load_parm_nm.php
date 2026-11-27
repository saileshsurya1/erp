
<?php 
    require_once('../../../config.php');
?>
<?php 
	if(isset($_POST['unit_key_id']))
	{
		$unit_key_id = $_POST['unit_key_id'];
		$get_parm = mysqli_query($con,"SELECT * FROM `resco_trckso_parm` WHERE `unitkey_id` = '$unit_key_id' AND `status`='1'");
		//echo "SELECT * FROM `resco_trckso_parm` WHERE `unitkey_id` = '$unit_key_id' AND `status`='1'";
		while($fetch = mysqli_fetch_object($get_parm))
		{
		    $w[]= $fetch->parm_nm;
		}
	    echo implode(',', $w);
	}
	
?>