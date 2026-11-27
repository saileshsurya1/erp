    <?php 
        require_once('../../../config.php');
    ?>
    <?php
    //print_r($_POST['prj_id']); exit();
    if(isset($_POST['prj_id']))
	{
	    $prj_id = $_POST['prj_id'];
	    ?>
	    <label for="sub_project">Sub Project</label>
		<select name="sub_project" id="sub_p" class="form-control">
			<!-- <option value="">--Select-Sub-Project--</option> -->
		    <?php 
		    $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid` = '$prj_id' AND `status`='1'");
		    if(mysqli_num_rows($sub_project) > 0){
                echo "<option value=''>--Select-Sub-Project--</option>";
			    while($sub_project_name = mysqli_fetch_object($sub_project))
				{
				   echo "<option value='".$sub_project_name->id."'>".$sub_project_name->spname."</option>";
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
     <?php
    //print_r($_POST['hiden_id']); exit();
    if((isset($_POST['prj_id'])) && (isset($_POST['hiden_id'])))
	{
	    $prj_id = $_POST['prj_id'];
	    $id = $_POST['hiden_id'];
	    
	    ?>
	    <label for="sub_project">Sub Project</label>
		<select name="sub_project" id="sub_p" class="form-control">
			<!-- <option value="">--Select-Sub-Project--</option> -->
		    <?php 
		    $data = mysqli_query($con,"SELECT * FROM `resco_pr_req` WHERE  id ='$id'");
            $fetch = mysqli_fetch_object($data);
		    $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid` = '$prj_id' AND `status`='1'");
		    if(mysqli_num_rows($sub_project) > 0){
                echo "<option value=''>--Select-Sub-Project--</option>";
			    while($sub_project_name = mysqli_fetch_object($sub_project))
				{
				    if(isset($_POST['hiden_id'])){ 
                    ?>
                        <option value="<?php echo $sub_project_name->id; ?>" <?php if($sub_project_name->id == $fetch->subprj_id){ echo "selected";} ?> > <?php echo $sub_project_name->spname; ?></option> 
                    <?php 
                    }else{
                        if($sub_project_name->pid!=0){
                          echo "<option value='".$sub_project_name->id."'>".$sub_project_name->spname."</option>";
                        }
                    }
				}
			}
			
		    ?>
		</select>   
	<?php 
	}

    ?>
	<script>
      $(function() {
        $("#sub_p").chosen();
      });
    </script>