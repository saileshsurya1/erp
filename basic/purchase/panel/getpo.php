<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$sid = $_POST['sp_id'];
	if(isset($_POST['p_id'])) { 
                  
	    $sql_fetchs = mysqli_query($con,"SELECT po_no FROM `prj_po_order` WHERE `prj_id`= $id AND `sp_id` = $sid");

	    echo "<option value=''>Select PO No</option>";
    		while($fetchs = mysqli_fetch_object($sql_fetchs)) {
      			echo "<option value='".$fetchs->po_no."'>".$fetchs->po_no."</option>";
    		}
			
} 
?>

