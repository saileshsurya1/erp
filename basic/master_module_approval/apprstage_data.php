<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
	if(isset($_POST['mainmoduleid']) && isset($_POST['menuid'])){
		$mainmenuid = $_POST['mainmoduleid'];
		$menuid = $_POST['menuid'];
		$stprqr = mysqli_query($con, "SELECT * FROM `module_approval_stage` WHERE `menu_id` = '$menuid' AND `main_parent_id` = '$mainmenuid' ORDER BY `id`");
		if (mysqli_num_rows($stprqr) > 0) {
			$fthvndr = mysqli_fetch_object($stprqr);
			$stagesss = mysqli_query($con, "SELECT * FROM `module_approval_stage_details` WHERE `module_stage_id` = '$fthvndr->id' AND `status` = '1'");
			while ($fthvndr = mysqli_fetch_object($stagesss)) {
              	echo "<option value='".$fthvndr->id."'>".$fthvndr->stage_name."</option>";
            }
		}else{
			echo '<option value="">--No Stages--</option>';
		}
	}
	if(isset($_POST['parameter']) && $_POST['parameter'] == 'stageadd'){
		$mainmenuid = $_POST['mmodule'];
		$menuid = $_POST['menuid'];
		$x = $_POST['count'];
		$stprqr = mysqli_query($con, "SELECT * FROM `module_approval_stage` WHERE `menu_id` = '$menuid' AND `main_parent_id` =
		 '$mainmenuid' ORDER BY `id`");
		 if (mysqli_num_rows($stprqr) > 0) {
			$fthvndr = mysqli_fetch_object($stprqr);
		$stagesss = mysqli_query($con, "SELECT * FROM `module_approval_stage_details` WHERE `module_stage_id` = '$fthvndr->id' AND `status` = '1'");
		echo'<div class="col-lg-12" id="append2"><div class="col-lg-10" style="border: 3px double #1f5d4b; border-radius: 10px;
		 margin-bottom: 20px;"><div class="row" style="margin-top: 10px;"><div class="col-lg-4"><div class="form-group"> <label
		  for="stgnm">Select Stage</label> <select class="form-control pmntPosition" name="stgnm[]" id="stgnm" required><option value="">--- Select ---</option>';
		while ($fthvndr = mysqli_fetch_object($stagesss)) {
		echo  '<option value="'.$fthvndr->id.'">'.$fthvndr->stage_name.'</option>';
		}
		echo'</select></div></div><div class="col-lg-8"><div id="newEmp"><div class="row"><div class="col-lg-4"><div class="form-group"><label for="aprvlemp">Approval Employee Type</label><select class="form-control" name="emptype'.$x.'[]" id="emptype1" onchange="empdiv('.$x.')"><option value="">--- Select Approval Employee Type---</option><option value="employee">Employee</option><option value="department">Department Head</option><option value="vertical">Vertical Head</option><option value="">Responsible Person</option></select></div></div><div class="col-lg-5"><div
		 class="form-group"> <label for="aprvlemp">Approval Employee</label> <select class="form-control" id="aprvlemp'.$x.'"
		 name="aprvlemp'.$x.'[]"  required><option value="">--- Select Employee ---</option>';
		$empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC"); while ($getemp =
		 mysqli_fetch_object($empqr)) {
		echo '<option value="'.$getemp->id.'">'.$getemp->fullname.'</option>';
		}
		echo '</select></div></div><div class="col-lg-3"><div class="form-group"> <label>Add</label><div> <button type="button"
		 class="btn btn-primary btn-xs" id="addEmp"><strong>+</strong></button></div></div></div></div></div></div></div></div>
		  <button class="btn btn-danger" id="rmv_stg" style="margin-left: 40px;margin-top: 25px;"><strong>X</strong></button>
		   </div>';
	}
	}
?>
