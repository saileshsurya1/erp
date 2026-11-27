<?php include("../config.php"); ?>

<?php
	if(isset($_POST['po_no'])) {
		$po_no = $_POST['po_no'];
		$customer = $_POST['customer'];
	  	$sql = "SELECT x.* FROM `crmwtp_po_details` x WHERE x.`status` = '1' AND x.`po_status`='1' AND x.`po_no`='$po_no' AND x.`customer`='$customer'   ";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		$po_org=getCompanyName($con,$row->organisation);
		echo json_encode(array('po_contact' => $row->shipping_contperson,'po_cell'=>$row->shipping_phone,'po_org'=>$po_org ,'po_id'=>$row->id));
	  
	}
function getCompanyName($con,$comid)
      {
        $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$comid'");
        $fthst = mysqli_fetch_object($splyqr);
        return $fthst->organisation;
      }
?>