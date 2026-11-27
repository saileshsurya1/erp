<?php include("../config.php"); ?>

<?php

if(isset($_POST['emp_id'])) {

	

	  $empname_id = $_POST['emp_id'];



	  $ftquery=mysqli_query($con, "SELECT * From hr_salary_allocation where emp_name_id='$empname_id' AND status='1' ");



  if(mysqli_num_rows($ftquery) > 0) 

			{

	      

	      echo "Salary Already Allocated For The Employee.-1";

            }

		

} 

?>