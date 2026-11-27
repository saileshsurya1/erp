    <?php 
        require_once('../../../config.php');
    ?>
    <?php
    //print_r($_POST['prj_id']); exit();
    if(isset($_POST['unit_key_id']))
	{
	    $unit_key_id = $_POST['unit_key_id'];
	    
		$sub_untnm = mysqli_query($con,"SELECT * FROM `resco_tracso_unit` WHERE `unit_key` = '$unit_key_id' AND `status`='1'");
	    if(mysqli_num_rows($sub_untnm) > 0){
            while($fetch = mysqli_fetch_object($sub_untnm))
			{
			   echo $fetch->unit_nm;
			}
		}
	
	}

    ?>
    