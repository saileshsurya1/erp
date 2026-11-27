<?php include("../../config.php"); ?>

<?php

if(isset($_POST['prj_tp'])) {

	

	  $prj_type = $_POST['prj_tp'];



	  $ftquery=mysqli_query($con, "SELECT * From mstr_rate_rqst_type where prj_type='$prj_type' AND status='1' ");



  if(mysqli_num_rows($ftquery) > 0) 

			{

	      echo "";

	    

            }

            else{

            	 echo "Master Rate Request Approval Has Not Been Added.-1";

            }

		

} 

?>