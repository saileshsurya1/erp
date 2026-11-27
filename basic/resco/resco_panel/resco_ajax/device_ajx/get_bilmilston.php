    <?php 
        require_once('../../../../config.php');
    ?>
    <?php
    //print_r($_POST['prj_id']); exit();
    if(isset($_POST['prj_id']))
	  {
	    $prj_id = $_POST['prj_id'];
	    $sub_p = $_POST['sub_p'];
	    ?>
	    <select name="billing_milston" id="billing_milston" class="form-control">
	    <?php  
		    $get_bilmil = mysqli_query($con,"SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$prj_id' AND `subprj_id`='$sub_p' AND `apvl_status`='1' AND `status`='1'");
		    if(mysqli_num_rows($get_bilmil) > 0)
		    {
		    	echo "<option value=''>--Select Billing Milestone--</option>";
				  while($fetch_data = mysqli_fetch_object($get_bilmil))
					{
					  echo "<option value='".$fetch_data->id."'>".$fetch_data->unit."</option>";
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
	