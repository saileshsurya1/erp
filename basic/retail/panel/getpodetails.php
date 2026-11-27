<?php include("../../config.php"); ?>


<?php
	if(isset($_POST['po_no'])) {
		$po_no = $_POST['po_no'];
		$customer = $_POST['customer'];
	  	$sql = "SELECT x.* FROM `rtl_add_so` x WHERE x.`status` = '1' AND x.`po_status`='1' AND x.`po_no`='$po_no' AND x.`customer`='$customer'   ";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		$po_org=getCompanyName($con,$row->organisation);//$po_org = getCompanyName($con,1)
		echo json_encode(array('po_contact' => $row->shipping_contperson,'po_cell'=>$row->shipping_phone,'po_org'=>$po_org ,'po_id'=>$row->id));
	  
	}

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
	  
	
function getCompanyName($con,$comid)//function getCompanyName($con,1)
      {
        $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$comid'");
        $fthst = mysqli_fetch_object($splyqr);
        return $fthst->organisation;
      }
?>