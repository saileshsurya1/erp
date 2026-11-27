<?php
	include('../../../config.php');
	include('../../../auth.php');
?>
<?php 
    if($_POST['tab_type'] == 'details'){
    	$get_untdtls = mysqli_query($con, "SELECT * FROM `resco_tracso_unit` WHERE unit_key='".$_POST['unit_key']."' ");
        $fetch = mysqli_fetch_object($get_untdtls);
        //echo $fetch->site_name;
        if($fetch->unit_category_name == 'Inverter')
        {
            ?>
	        <div class="col-lg-6">
	        	<div class="col-lg-6">
		            <div class="form-group">
		              <label for="Name">Name:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->unit_nm?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Device Key">Device Key:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->device_key?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Description">Description:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Device Phone Number">Device Phone Number:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->device_phone_number;?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Site">Site:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->site_name;?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Expiry Date">Expiry Date:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Category">Category:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->unit_category_name?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Unit Created At">Unit Created At:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Brand">Brand:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Brand Model:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational Start Hour:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational Start Minute:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational End Hour:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational End Minute:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Panel Brand:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Panel Model:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">DC Capacity:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">AC Capacity:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Panel Count:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Tags:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
	        </div>
            <?php
        }
        if($fetch->unit_category_name == 'Meter')
        {
        	?>
        	<div class="col-lg-6">
	        	<div class="col-lg-6">
		            <div class="form-group">
		              <label for="Name">Name:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->unit_nm?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Device Key">Device Key:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->device_key?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Description">Description:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Device Phone Number">Device Phone Number:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->device_phone_number;?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Site">Site:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->site_name;?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Expiry Date">Expiry Date:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Category">Category:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->unit_category_name?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Unit Created At">Unit Created At:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Brand">Brand:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Brand Model:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational Start Hour:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational Start Minute:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational End Hour:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational End Minute:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Meter Installation Type:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Alarm Enabled:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Meter Category:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Tags:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
	        </div>
        	<?php
        }
        if($fetch->unit_category_name == 'Weather Monitoring')
        {
        	?>
        	<div class="col-lg-6">
	        	<div class="col-lg-6">
		            <div class="form-group">
		              <label for="Name">Name:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->unit_nm?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Device Key">Device Key:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->device_key?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Description">Description:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Device Phone Number">Device Phone Number:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->device_phone_number;?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Site">Site:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->site_name;?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Expiry Date">Expiry Date:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Category">Category:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->unit_category_name?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Unit Created At">Unit Created At:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Brand">Brand:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Brand Model:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational Start Hour:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational Start Minute:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational End Hour:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Alarm Enabled:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Tags:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
	        </div>
        	<?php
        }
        if($fetch->unit_category_name == 'Derived')
        {
        	?>
        	<div class="col-lg-6">
	        	<div class="col-lg-6">
		            <div class="form-group">
		              <label for="Name">Name:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->unit_nm?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Device Key">Device Key:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Description">Description:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Device Phone Number">Device Phone Number:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Site">Site:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?php echo $fetch->site_name;?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Expiry Date">Expiry Date:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Category">Category:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="<?=$fetch->unit_category_name?>" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Unit Created At">Unit Created At:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="Brand">Brand:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Brand Model:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational Start Hour:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational Start Minute:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Operational End Hour:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Alarm Enabled:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
		        <div class="col-lg-6">
		            <div class="form-group">
		              <label for="device_name">Tags:</label>
		              <input type="text"  class="form-control" autocomplete="off" value="" readonly>
		            </div>
		        </div>
	        </div>
        	<?php
        }
        
    }
?>
