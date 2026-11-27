<?php include("../config.php"); ?>
<?php
if(isset($_POST['emp_id'])) {
	
	  $employee_id = $_POST['emp_id'];
	  $ftquery=mysqli_query($con, "SELECT * From hr_mobile_policy where pname_id='$employee_id' AND status='1'");

  if(mysqli_num_rows($ftquery) > 0) 
			{
	      echo "The Selected Employee Has Already Taken Mobile Policy.-1";
            }
		
} 
?>