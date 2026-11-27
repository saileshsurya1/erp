<?php include("../config.php"); ?>
<?php
if(isset($_POST['emp_id'])) {
	
	  $empname_id = $_POST['emp_id'];

	  $ftquery=mysqli_query($con, "SELECT * From hr_salary_allocation where emp_name_id='$empname_id' AND status='1' ");

  if(mysqli_num_rows($ftquery) > 0) 
			{
	      
	     echo "-1";
            }
            else{
            	echo "Salary Has Not Been Allocate For The Selected Employee.";
            }
		
} 
?>

<?php
if(isset($_POST['month'])) {
	
	  $employee_name_id = $_POST['employee'];
	  $month_name = $_POST['month'];

	  $fquery=mysqli_query($con, "SELECT * From hr_salary_slip where employee_name_id='$employee_name_id' AND month_name='$month_name' AND status='1' ");

  if(mysqli_num_rows($fquery) > 0) 
			{
	      
	     
            	echo "Salary Slip For THis Month Has Already Been Generated.-1";
            }
		
} 
?>