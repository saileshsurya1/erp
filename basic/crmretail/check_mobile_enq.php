<?php include("../config.php"); ?>

<?php


if(isset($_POST['mobile'])) {


	


	  $mobile = $_POST['mobile'];





	  $ftquery=mysqli_query($con, "SELECT * From crmretail_enquiry where mob_no LIKE '%$mobile%' AND status='1' ");





  if(mysqli_num_rows($ftquery) > 0) 


			{


	      


	      echo "Mobile Number Already Belongs To An Existing Customer.";


            }

            else {

            	echo "This Number Doesn't Belongs To Any Existing Customer.";
            }


		


} 


?>