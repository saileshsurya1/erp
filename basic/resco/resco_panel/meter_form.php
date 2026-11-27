 <?php 
    require_once('../../auth.php'); 
    require_once('../../config.php'); 
?>
<?php
if(isset($_POST['category'])&&isset($_POST['project'])&& isset($_POST['sub_project'])&& isset($_POST['unit']))
{
	// $category = $_POST['category'];
	$project = $_POST['project'];
	$sub_project = $_POST['sub_project'];
	$unit = $_POST['unit'];
    if(isset($_POST['wcategory']))
    {
        $category = $_POST['wcategory'];
        $key = $_POST['key'];
        $data = mysqli_query($con,"SELECT * FROM `resco_device_details` WHERE `project`='$project' AND `sub_project` = '$sub_project' AND `unit` = '$unit' AND `category`='$category' AND `device_key`='$key' AND `status` = '1'");
        if(mysqli_num_rows($data)>0)
        {
            $fetch_data = mysqli_fetch_object($data);
        }
    }
    else{
        $category = $_POST['category'];
    }
	?>
	<div class="col-lg-12">
	    <div class="col-lg-4">
    		<div class="form-group">
                <label for="device_name">Device Name:</label>
                <input type="text" name="device_name" id="device_name" class="form-control" autocomplete="off"  value = "<?php if (isset($_POST['wcategory'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->device_name; } } ?>"placeholder="*" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?>>
	        </div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="device_key">Unit Key:</label>
                <input type="text" name="device_key" id="device_key" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['wcategory'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->device_key; } }?>"placeholder="*" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?>>
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="project">Project:</label>
                <?php 
                $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$project."'");
                $f_prj_name = mysqli_fetch_object($prj_name);
                echo $f_prj_name->pname;
                ?>
                <input type="text" name="project" id="project" class="form-control" value="<?php echo $f_prj_name->pname; ?>" disabled>
        	</div>
        </div>
	
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="sub_project">Sub Project:</label>
                <?php 
                $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_project."'");
                $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                echo $f_subprj_name->spname;
                ?>

                <input type="text" name="sub_project" id="sub_project" class="form-control" value="<?php echo $f_subprj_name->spname; ?>" readonly>
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="billing_milestone">Billing Milestone:</label>
                <input type="text" name="billing_milestone" id="billing_milestone" class="form-control" value="<?php echo $unit; ?>" readonly>
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="category">Category:</label>
                <input type="text" name="category" id="category" class="form-control" value="<?php echo $category; ?>" readonly>
        	</div>
        </div>
        <div class="col-lg-4" style="display: none;">
        	<div class="form-group">
                <label for="created_date"> Unit Created Date:</label>
                <input type="text" name="created_date" id="created_date" class="form-control" autocomplete="off"  value = "<?php if (isset($_POST['wcategory'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->unit_created; } }?>"placeholder="*" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?>>
        	</div>
        </div>
        <div class="col-lg-4"  style="display: none;">
        	<div class="form-group">
                <label for="device_nu">Device Phone Number:</label>
                <input type="text" name="device_nu" id="device_nu" class="form-control" onkeypress="return validateNumber(event);" autocomplete="off" value = "<?php if (isset($_POST['wcategory'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->device_ph; } }?>" placeholder="*" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?>>
        	</div>
        </div>
        <div class="col-lg-4" style="display: none;">
        	<div class="form-group" >
                <label for="expiry_date">Expiry Date:</label>
                <input type="text" name="expiry_date" id="expiry_date" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['wcategory'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->expiry_dt; } }?>" placeholder="*" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?>>
        	</div>
        </div>

        <div class="col-lg-4">
        	<div class="form-group">
                <label for="brand">Brand:</label>
                <input type="text" name="brand" id="brand" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['wcategory'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->brand; } }?>" placeholder="*" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?>>
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="brand_model">Brand Model:</label>
                <input type="text" name="brand_model" id="brand_model" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['wcategory'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->brand_model; } }?>" placeholder="*" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?>>
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="start_hr">Operational Start Hour:</label>
                <input type="text" name="start_hr" id="start_hr" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['wcategory'])){ if($fetch_data->operational_start_hr!='')
                {  echo $fetch_data->operational_start_hr; } }?>" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?>>
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="start_min">Operational Start Minute:</label>
                <input type="text" name="start_min" id="start_min" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['wcategory'])){ if($fetch_data->operational_start_min!='')
                {  echo $fetch_data->operational_start_min; } }?>" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?> >
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="end_hr">Operational End Hour:</label>
                <input type="text" name="end_hr" id="end_hr" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['wcategory'])){ if($fetch_data->operational_end_hr!='')
                {  echo $fetch_data->operational_end_hr; } }?>" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?>>
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="end_min">Operational End Minute:</label>
                <input type="text" name="end_min" id="end_min" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['wcategory'])){ if($fetch_data->operational_end_min!='')
                {  echo $fetch_data->operational_end_min; } }?>" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?>>
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="meter_type">Meter Type:</label>
                <input type="text" name="meter_type" id="meter_type" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['wcategory'])){ if($fetch_data->meter_type!='')
                {  echo $fetch_data->meter_type; } }?>" placeholder="*" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?>>
        	</div>
        </div>

        <div class="col-lg-4">
        	<div class="form-group">
                <label for="tags">Tags:</label>
                <input type="text" name="tags" id="tags" class="form-control" autocomplete="off"  value = "<?php if (isset($_POST['wcategory'])){ if($fetch_data->tags!='')
                {  echo $fetch_data->tags; } }?>" <?php if (isset($_POST['wcategory'])){?>echo  readonly ; <?php } ?>>
        	</div>
        </div>
    </div>
    <script type="text/javascript">
        $(document).ready(function () {
            $('#created_date,#expiry_date').datetimepicker({
                format:'YYYY-MM-DD',
                widgetPositioning:{
                    horizontal: 'auto',
                    vertical: 'bottom'
                }
            });
        });
    </script>
    <script type="text/javascript">
        function validateNumber(event) {
            var key = window.event ? event.keyCode : event.which;
            if (event.keyCode === 8 || event.keyCode === 46) {
                return true;
            } else if ( key < 48 || key > 57 ) {
                return false;
            } else {
                return true;
            }
        }
    </script>
<?php
}
?>