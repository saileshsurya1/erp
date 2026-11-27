<?php 
require_once('../../auth.php');
require_once('../../config.php');
if (isset($_GET['type'])) {
    $type = $_GET['type'];
    $query =  mysqli_query($con,"SELECT mstr_type_value FROM `master_type_dtls` WHERE `status` = '1' AND `parent_id` = '7' ORDER BY `mstr_type_value` DESC");
    $ddDetails = mysqli_fetch_object($sql);
    // Getting Project Details
       if (mysqli_num_rows($query) > 0) {
			echo "<option value=''>--Select--</option>";
			while ($row = mysqli_fetch_object($query)) { 
                $sql = mysqli_query($con, "SELECT id FROM `fin_payment_access` WHERE `type`='$type' AND payment='$row->mstr_type_value'");
                if(mysqli_num_rows($sql)==0){
                    echo "<option value='" .$row->mstr_type_value."'>" .$row->mstr_type_value."</option>";
                }
				
			}
		}
		else {
			echo "<option value=''>No Payment Request Access</option>";
		}
}
?>
