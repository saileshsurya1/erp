<?php include("../config.php"); ?>

<?php
	if(isset($_POST['do_no'])) {
		$do_no = $_POST['do_no'];
	  	$sql = "SELECT x.*,y.* FROM `crmwtp_solist` x,crmwtp_po_details y WHERE x.`status` = '1' AND x.`so_status`='1' AND x.`id`='$do_no'    and x.`po_no`=y.`po_no` and x.`customer_id`=y.`customer`";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		$so_no='<option value="'.$row->ref_id.'">'.$row->ref_id.'</option>';
		echo  json_encode(array('so_no'=>$so_no,'so_contact' => $row->shipping_contperson,'so_cell'=>$row->shipping_phone,'so_date'=>$row->po_date ,'do_date'=>$row->so_date,'factory'=>$row->factory ,'customer'=>$row->customer_id,'delivery_schdl'=>$row->delivery_schdl,'company_addr'=>$row->company_address));
	  
	}

?>