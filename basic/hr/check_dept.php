<?php include("../config.php"); ?>
<?php
if(isset($_POST['emp_id'])) {
	
	  $empname_id = $_POST['emp_id'];

	  $ftquery=mysqli_query($con, "SELECT * From hr_assign_department where empname_id='$empname_id' AND status='1' ");

  if(mysqli_num_rows($ftquery) > 0) 
			{
	      
	      echo "Department Already Assigned For The Employee.-1";
            }
		
} 
?>