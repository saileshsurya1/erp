<?php include("../config.php"); ?>
<?php
if(isset($_POST['cur'])) {
	
	  $cur_mnth = $_POST['cur'];
	  $name_id = $_POST['namee'];
	  $ftquery=mysqli_query($con, "SELECT * From hr_performance_review where name_id='$name_id' AND cur_mnth = '$cur_mnth' AND status='1'");

  if(mysqli_num_rows($ftquery) > 0) 
			{
	      
	      echo "Performance Review Has Been Submitted For This Month.-1";
            }
		
} 
?>