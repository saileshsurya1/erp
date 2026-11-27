<?php include("../config.php"); ?>

<?php

if(isset($_POST['employee_id'])) {

	

	  $employee_id = $_POST['employee_id'];

	  $ftquery=mysqli_query($con, "SELECT * From hr_employee_service_register where employee_id='$employee_id' AND status='1'");



  if(mysqli_num_rows($ftquery) > 0) 

			{

	      echo "Employee Service For The Selected Employee Has Already Been Registered.-1";

            }

		

} 

?>