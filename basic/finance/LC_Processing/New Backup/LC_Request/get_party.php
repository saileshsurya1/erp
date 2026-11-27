<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>		                         
<?php
$perpose = $_REQUEST['perpose'];

$supp_select = $vend_select = $transport_select = '';

//for edit part
if ($_REQUEST['rcrdid'] !='') 
{
	$query = mysqli_query($con,"SELECT * FROM `fin_lcr` WHERE status='1' AND id='".$_REQUEST['rcrdid']."' ");
	$fetch_data = mysqli_fetch_object($query);
	$party_id = $fetch_data->party;
}
?>

<select name="party" id="party" class="form-control" onchange="return getPo();">
	<option value="">Select Party</option>
	<?php 


	if($perpose == 'Supplier')
	{
		$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_supplier where status='1' AND sup_status = '1' order by supplier_name");

		while ($rowm = mysqli_fetch_object($sql_fetchs))
		{ 
			$sid = $rowm->id;
			$supplier_name = $rowm->supplier_name;

			//for edit part
			if ($_REQUEST['rcrdid'] !='') 
			{
				$supp_select = ($party_id==$sid)? 'selected' : '';
			}

			?>
			<option value="<?php echo $sid; ?>" <?php echo $supp_select;?> ><?php echo $supplier_name; ?></option>
			<?php
		}
	}

	if($perpose == 'Vendor')
	{
		$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_vendor where status='1' AND vendor_status = '1' order by vendor_name");

		while ($rowm = mysqli_fetch_object($sql_fetchs))
		{ 
			$vid = $rowm->id;
			$vendor_name = $rowm->vendor_name;

			//for edit part
			if ($_REQUEST['rcrdid'] !='') 
			{
				$vend_select = ($party_id==$vid)? 'selected' : '';
			}

			?>
			<option value="<?php echo $vid; ?>" <?php echo $vend_select;?> ><?php echo $vendor_name; ?></option>
			<?php  

		}
	}

	if($perpose == 'Transporter')
	{
		$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_transport where status='1' order by transport_name");
		while ($rowm = mysqli_fetch_object($sql_fetchs))
		{ 
			$tid = $rowm->id;
			$transport_name = $rowm->transport_name;

			//for edit part
			if ($_REQUEST['rcrdid'] !='') 
			{
				$transport_select = ($party_id==$tid)? 'selected' : '';
			}

			?>
			<option value="<?php echo $tid; ?>" <?php echo $transport_select;?> ><?php echo $transport_name; ?></option>
			<?php  
		}
	}



	?>
</select>
<script type="text/javascript">
	$(function() {
		$("#party").select2();
	});
</script>