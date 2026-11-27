<?php include("../../config.php"); ?>


<?php
	if(isset($_POST['factory'])) 
	{
		$factory = $_POST['factory'];
	  	$sql = "SELECT x.* FROM `crmwtp_factory` x WHERE x.`status` = '1' AND x.`id`='$factory'   ";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		echo  json_encode(array('factory_contact' => $row->contact_person,'factory_cell'=>$row->cell ));
		/*

		The json_encode() function is an inbuilt function in PHP which is used to convert PHP array or object into JSON representation.

Example:

// Declare an array 
$value = array(
    "name"=>"GFG",
    "email"=>"abc@gfg.com");
   
// Use json_encode() function
$json = json_encode($value);
   
// Display the output
echo($json);


o/p-  {"name":"GFG","email":"abc@gfg.com"}
		*/
	  
	}
?>