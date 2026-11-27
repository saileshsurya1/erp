<?php include("../config.php"); ?>
<?php
if(isset($_POST['empname_id'])) {
	
	  $emp_id = $_POST['empname_id'];
	  $ftquery=mysqli_query($con, "SELECT * From hr_leave_entitled where emp_id='$emp_id' AND status='1'");

  if(mysqli_num_rows($ftquery) > 0) 
			{
	      echo "Leave Already Assigned To The Selected Employee.-1";
	    //  $data = 1;
            }
		
} 
?>