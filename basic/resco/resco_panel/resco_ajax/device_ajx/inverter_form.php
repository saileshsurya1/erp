<?php 
    require_once('../../../../auth.php');
    require_once('../../../../config.php');
?>
<?php
if(isset($_POST['category']))
{
    if(isset($_POST['hidden_id']))
    {
        $category = $_POST['category'];
        $hidden_id = $_POST['hidden_id'];
        $data = mysqli_query($con,"SELECT * FROM `resco_device_details` WHERE `category`='$category' AND `id`='$hidden_id' AND `status` = '1'");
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
                <input type="text" name="device_name" id="device_name" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->device_name; } } ?>" placeholder="*" >
    	    </div>
        </div>
    	<div class="col-lg-4">
    		<div class="form-group">
                <label for="device_key">Unit Key:</label>
                <input type="text" name="device_key" id="device_key" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->device_key; } }?>" placeholder="*">
    	    </div>

            <div class="col-md-12" id="erroruntky" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="untkymsg"></strong> 
            </div>
        </div>
    	<!-- <div class="col-lg-4">
    		<div class="form-group">
               <label for="project">Project:</label>
                <?php 
                $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$project."'");
                $f_prj_name = mysqli_fetch_object($prj_name);
                echo $f_prj_name->pname;
                ?>
                <input type="text" name="project" id="project" class="form-control" value="<?php echo $f_prj_name->pname; ?>" readonly>
    	    </div>
        </div> -->
	
        <!-- <div class="col-lg-4">
            <div class="form-group">
                <label for="sub_project">Sub Project:</label>
                <?php 
                $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_project."'");
                $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                echo $f_subprj_name->spname;
                ?>

                <input type="text" name="sub_project" id="sub_project" class="form-control" value="<?php echo $f_subprj_name->spname; ?>" readonly>
            </div>
        </div> -->
        <!-- <div class="col-lg-4">
            <div class="form-group">
                <label for="billing_milestone">Billing Milestone:</label>
                <input type="text" name="billing_milestone" id="billing_milestone" class="form-control" value="<?php echo $unit; ?>" disabled>
            </div>
        </div> -->
    	<div class="col-lg-4">
    		<div class="form-group">
                <label for="category">Category:</label>
                <input type="text" name="category" id="category" class="form-control" value="<?php echo $category; ?>" readonly>
    	    </div>
        </div>
        <div class="col-lg-4" style="display: none;">
    		<div class="form-group">
                <label for="created_date"> Unit Created Date:</label>
                <input type="text" name="created_date" id="created_date" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->unit_created; } }?>" placeholder="*" >
        	</div>
        </div>
        <div class="col-lg-4" style="display: none;">
        	<div class="form-group">
                <label for="device_nu">Device Phone Number:</label>
                <input type="text" name="device_nu" id="device_nu" class="form-control" onkeypress="return validateNumber(event);" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->device_ph; } }?>" placeholder="*">
        	</div>
        </div>
        <div class="col-lg-4" style="display: none;">
        	<div class="form-group" >
                <label for="expiry_date">Expiry Date:</label>
                <input type="text" name="expiry_date" id="expiry_date" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->expiry_dt; } }?>" placeholder="*">
        	</div>
        </div>

        <div class="col-lg-4">
        	<div class="form-group">
                <label for="brand">Brand:</label>
                <input type="text" name="brand" id="brand" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->brand; } }?>" placeholder="*">
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="brand_model">Brand Model:</label>
                <input type="text" name="brand_model" id="brand_model" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->brand_model; } }?>" placeholder="*">
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="start_hr">Operational Start Hour:</label>
                <input type="text" name="start_hr" id="start_hr" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if($fetch_data->operational_start_hr!='')
                {  echo $fetch_data->operational_start_hr; } }?>">
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="start_min">Operational Start Minute:</label>
                <input type="text" name="start_min" id="start_min" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if($fetch_data->operational_start_min!='')
                {  echo $fetch_data->operational_start_min; } }?>">
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="end_hr">Operational End Hour:</label>
                <input type="text" name="end_hr" id="end_hr" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if($fetch_data->operational_end_hr!='')
                {  echo $fetch_data->operational_end_hr; } }?>">
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="end_min">Operational End Minute:</label>
                <input type="text" name="end_min" id="end_min" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if($fetch_data->operational_end_min!='')
                {  echo $fetch_data->operational_end_min; } }?>">
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="panel_brand">Panel Brand:</label>
                <input type="text" name="panel_brand" id="panel_brand" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if($fetch_data->panel_brand!='')
                {  echo $fetch_data->panel_brand; } }?>">
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="panel_model">Panel Model:</label>
                <input type="text" name="panel_model" id="panel_model" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if($fetch_data->panel_model!='')
                {  echo $fetch_data->panel_model; } }?>">
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="dc_capacity">DC Capacity In KW</label>
                <input type="text" name="dc_capacity" id="dc_capacity" class="form-control" autocomplete="off" onkeypress="return validateNumber(event);" value = "<?php if (isset($_POST['hidden_id'])){ if($fetch_data->dc_capacity!='')
                {  echo $fetch_data->dc_capacity; } }?>" >
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="ac_capacity">AC Capacity In KW:</label>
                <input type="text" name="ac_capacity" id="ac_capacity" class="form-control" autocomplete="off" onkeypress="return validateNumber(event);" value = "<?php if (isset($_POST['hidden_id'])){ if(mysqli_num_rows($data)>0)
                {  echo $fetch_data->ac_capacity; } }?>" placeholder="*">
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="panel_count">Panel Count:</label>
                <input type="text" name="panel_count" id="panel_count" class="form-control" autocomplete="off" onkeypress="return validateNumber(event);" value = "<?php if (isset($_POST['hidden_id'])){ if($fetch_data->panel_count!='')
                {  echo $fetch_data->panel_count; } }?>">
        	</div>
        </div>
        <div class="col-lg-4">
        	<div class="form-group">
                <label for="tags">Tags:</label>
                <input type="text" name="tags" id="tags" class="form-control" autocomplete="off" value = "<?php if (isset($_POST['hidden_id'])){ if($fetch_data->tags!='')
                {  echo $fetch_data->tags; } }?>">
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
    <script>
        $(document).ready(function(){
          var compnt_nm= false;
          $("#device_key").keyup(function(){
            var device_key = $(this).val().trim();
            if(device_key != ''){
              $.ajax({
                url:'resco_ajax/device_ajx/getcheck_dvkey_avaibility.php',
                type: 'post',
                data: {device_key:device_key},
                success: function(response){
                  if (response == '1' ) {
                    compnt_nm = false;
                    $("#untkymsg").html("! Sorry.. Not Available");
                    $("#erroruntky").show().delay(6000).fadeOut();
                    $("#device_name,#brand,#brand_model,#meter_type,#ac_capacity,#unitsbmt").prop('disabled',true);

                  }else if (response == '0') {
                    compnt_nm = true;
                    // $("#untmsg").html("! Available");
                    // $("#errorunt").show().delay(6000).fadeOut();
                    $("#device_name,#brand,#brand_model,#meter_type,#ac_capacity,#unitsbmt").prop('disabled',false);
                    $("#erroruntky").hide();
                  }
                }
              });
            }else{
              $("#device_key").val('');
              $("#device_name,#brand,#brand_model,#meter_type,#ac_capacity,#unitsbmt").prop('disabled',false);
            }
          });
        });
      </script>

	<?php
}
?>