<?php include("../config.php"); ?>

<?php
	if(isset($_POST['do_no'])) {
		$do_no = $_POST['do_no'];
	  	$sql = "SELECT x.*,y.*,c.prmcontnm,c.workph FROM `crmwtp_dispatch_warranty` x,crmwtp_return_inward y,fin_customers c WHERE x.`status` = '1' AND x.`dispatch_status`='1' AND x.`id`='$do_no'    and x.`return_id`=y.`id` and x.`customer_id`=y.`customer_id` and c.`id`=x.`customer_id`";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		$so_no='<option value="'.$row->return_inward_no.'">'.$row->return_inward_no.'</option>';
		echo  json_encode(array('so_no'=>$so_no,'so_contact' => $row->prmcontnm,'so_cell'=>$row->workph,'so_date'=>$row->date ,'do_date'=>$row->date,'factory'=>$row->factory ,'customer'=>$row->customer_id,'delivery_schdl'=>$row->message,'company_addr'=>$row->company_address));
	  
	}

?>