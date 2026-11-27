<?php include("../config.php"); ?>

<?php


if(isset($_POST['mobile'])) {


	


	  $mobile = $_POST['mobile'];





	  $ftquery=mysqli_query($con, "SELECT * From crmwtp_enquiry where mob_no LIKE '%$mobile%' AND status='1' ");





  if(mysqli_num_rows($ftquery) > 0) 


			{


	      


	      echo "Mobile Number Already Belongs To An Existing Costumer.";


            }

            else {

            	echo "This Number Doesn't Belong To Any Existing Customer.";
            }


		


} 


?>