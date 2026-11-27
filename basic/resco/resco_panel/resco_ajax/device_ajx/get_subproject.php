    <?php 
        require_once('../../../../config.php');
    ?>
    <?php
    //print_r($_POST['prj_id']); exit();
    if(isset($_POST['prj_id']))
	{
	    $prj_id = $_POST['prj_id'];
	    ?>
	    <label for="sub_project">Sub Project</label>
		<select name="sub_project" id="sub_p" class="form-control">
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
	<script>
    $(function() {
      $("#sub_p").chosen();
    });
  </script>
  <!-- <script>
  	//////////////get billing milstone ///////////
    function load_bilmilston()
    {
      var project = $('#project').val();
      var sub_p = $('#sub_p').val();
      if(sub_p !=''){
        $.ajax({
          url:'resco_ajax/device_ajx/get_bilmilston.php',
          data:{prj_id:project,sub_p:sub_p},
          type:'POST',
          success:function(response){
            var sd = $.trim(response);
            $('#billing_milston').html(sd);
          }
        });
      }
      else{
        $('#billing_milston').html('');
      }
    }
  </script> -->