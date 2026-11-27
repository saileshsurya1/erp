 <?php 
        require_once('../../../config.php');
    ?>
    <?php
    //print_r($_POST['prj_id']); exit();
    if(isset($_POST['unit_key_id']))
	{
	    $unit_key_id = $_POST['unit_key_id'];
	    ?>
	    <label for="parmnm">Parameters</label>
		<select name="parmnm" id="parmnm" class="form-control parmnm">
			<!-- <option value="">--Select-Sub-Project--</option> -->
		    <?php 
		    $get_parm = mysqli_query($con,"SELECT * FROM `resco_trckso_parm` WHERE `unitkey_id` = '$unit_key_id' AND `status`='1'");
		    if(mysqli_num_rows($get_parm) > 0){
                echo "<option value=''>--Select-Parameters--</option>";
			    while($ftch_parm = mysqli_fetch_object($get_parm))
				{
				   echo "<option value='".$ftch_parm->parm_nm."'>".$ftch_parm->parm_nm."</option>";
				}
			}
			else{
			    echo "<option value=''>No Records Found</option>";
		    }
		    ?>
		</select>   
	<?php 
	}

    ?>
    <script>
      $(function() {
        $("#parmnm").chosen();
      });
    </script>