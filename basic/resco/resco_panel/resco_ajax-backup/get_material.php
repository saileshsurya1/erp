    <?php 
        require_once('../../../config.php');
    ?>

    <?php
	if(isset($_POST['prj_id']) && isset($_POST['sub_p_id']))
	{
		$prj_id = $_POST['prj_id'];
		$sub_p_id = $_POST['sub_p_id'];
		// $ide = $_POST['ide'];
	?>

	    <!-- <select name="mat_name[]" id="mat_name<?php //echo $ide;?>" class="form-control mat_name" required>

		    <option value="">--Select-Material--</option> -->

		    <?php
		    $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.* FROM resco_material_add x,prj_material y WHERE x.project_id ='$prj_id' AND x.subproject_id = '$sub_p_id' AND x.material = y.id ORDER BY y.`material_name` ASC");
            echo "<option value=''>--Select-Material--</option>";
			if(mysqli_num_rows($result1) > 0)
			{
				while($material = mysqli_fetch_object($result1))
				{
				    echo "<option value='".$material->id."'>".$material->material_name."</option>";
			    }
			} ?>
	    <!-- </select> -->
	<?php
    }	
    ?>
	<!-- <script>
      $(function() {
        $("#mat_name<?php //echo $ide;?>").chosen();
      });
    </script> -->
