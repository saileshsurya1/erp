<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php

$supid = "";
$invno = "";

$supid = $_REQUEST['supid'];
$invno = $_REQUEST['invno'];


//echo "select * from fin_inv_proc_supplier where challan_no='$invno' and suplr_id='$supid'";

$ssw = mysqli_query($con,"select * from fin_inv_proc_supplier where challan_no='$invno' and suplr_id='$supid'") or die($con);
while($rrw = mysqli_fetch_object($ssw))
{ 
   $po_no = $rrw->po_no;
   
}
$ssq = mysqli_query($con,"select * from prj_po_order where po_no='$po_no'") or die($con);
	while($rrq = mysqli_fetch_object($ssq))
	{ 
	   $bill_addrss_id = $rrq->bill_addrss_id;
	}
	
	
	$sname = "";
	$sss = mysqli_query($con,"select * from prj_state where id='$bill_addrss_id' and status='1'") or die(mysqli_error($con));
	while($rs = mysqli_fetch_object($sss))
	{
	$sname = $rs->sname;

	}



?>

<input type="text" name="st" id="st" value="<?php echo $sname; ?>" class="form-control" readonly>

<input type="hidden" name="po_no" id="po_no" value="<?php echo $po_no; ?>" class="form-control" readonly>







