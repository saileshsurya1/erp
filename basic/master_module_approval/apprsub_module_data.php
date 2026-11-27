<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
	if(!empty($_POST['module'])){
		$module=$_POST['module'];
	}
	if(!empty($_POST['submodule'])){
		$submodule=$_POST['submodule'];
	}
	if(!empty($_POST['parameter'])){
		$parameter = $_POST['parameter'];
	}
	if(!empty($_POST['s_sub_module'])){
		$s_sub_module=$_POST['s_sub_module'];
	}
	if(!empty($_POST['sss_sub_module'])){
		$sss_sub_module=$_POST['sss_sub_module'];
	}
	if($module != '' && $parameter == 'module'){
		$eq = "SELECT * FROM `master_menu` WHERE `parent_id`=".$module." AND ( (`menu_link` != '' AND `is_approval` = '1') OR ((`menu_link` = '' OR `menu_link` IS NULL) AND `active_status` = '1')) ";
		$efq = mysqli_query($con, $eq);
		$numrows =mysqli_num_rows($efq);
		if($numrows > 0 ){
		echo '<option value="">--Select--</option>';
		while ($getsprj = mysqli_fetch_object($efq))
			{
				echo '<option value="'. $getsprj->id . '">' . $getsprj->menu_nme .'</option>';
			}
		} else{
			echo '1';//result not found
		}
	}elseif($submodule != '' && $module != '' && $parameter == 'submodule'){
		$eq = "SELECT * FROM `master_menu` WHERE `parent_id`=".$submodule." AND ( (`menu_link` != '' AND `is_approval` = '1') OR ((`menu_link` = '' OR `menu_link` IS NULL) AND `active_status` = '1'))  ";
		$efq = mysqli_query($con, $eq);
		$numrows =mysqli_num_rows($efq);
		if($numrows > 0 ){
		echo '<option value="">--Select --</option>';
		while ($getsprj = mysqli_fetch_object($efq))
			{
				echo '<option value="'. $getsprj->id . '">' . $getsprj->menu_nme .'</option>';
			}
		} else{
			echo '1';//result not found
		}
	}elseif($s_sub_module != '' && $submodule != '' && $module != '' && $parameter == 'subsubmodule'){
		$eq = "SELECT * FROM `master_menu` WHERE `parent_id`=".$s_sub_module." AND ( (`menu_link` != '' AND `is_approval` = '1') OR ((`menu_link` = '' OR `menu_link` IS NULL) AND `active_status` = '1'))  ";
		$efq = mysqli_query($con, $eq);
		$numrows =mysqli_num_rows($efq);
		if($numrows > 0 ){
			echo '<option value="">--Select --</option>';
		while ($getsprj = mysqli_fetch_object($efq))
			{
				echo '<option value="'. $getsprj->id . '">' . $getsprj->menu_nme .'</option>';
			}
		} else{
			echo '1';//result not found
		}
	}elseif($sss_sub_module != '' && $s_sub_module != '' && $submodule != '' && $module != '' && $parameter == 'subsubsubmodule'){
		$eq = "SELECT * FROM `master_menu` WHERE `parent_id`=".$sss_sub_module." AND ( (`menu_link` != '' AND `is_approval` = '1') OR ((`menu_link` = '' OR `menu_link` IS NULL) AND `active_status` = '1')) ";
		$efq = mysqli_query($con, $eq);
		$numrows =mysqli_num_rows($efq);
		if($numrows > 0 ){
			echo '<option value="">--Select --</option>';
		while ($getsprj = mysqli_fetch_object($efq))
			{
				echo '<option value="'. $getsprj->id . '">' . $getsprj->menu_nme .'</option>';
			}
		} else{
			echo '1';//result not found
		}
	}

?>