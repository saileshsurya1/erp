<?php include("../config.php"); ?>

<?php
	if(isset($_POST['po_no'])) {
		$po_no = $_POST['po_no'];
		
	  	$sql = "SELECT x.* FROM `crmmed_po_details` x WHERE x.`status` = '1' AND x.`po_no`='$po_no' and x.`po_status`='1'   ";
		$res = mysqli_query($con, $sql);
		$row = mysqli_fetch_object($res);
		$num=mysqli_num_rows($res);
		if($num>0)
		{
			$amount = $_POST['amount'];
			$collection_amount=$amount+$row->collection_amount;

			if($collection_amount<=$row->po_amount)
			{
				$po_id=  $row->id;
				$msg='';	
			}
			else{
				$po_id='';
				$msg='Amount should not exceed to po amount.';
			}
			
		}
		else{
			$po_id='';
			$msg='PO No Does not exist.';
		}
		
		echo json_encode( array('chk_po' => $num ,'po_id'=>$po_id,'msg'=>$msg));
		
	  
	}
?>