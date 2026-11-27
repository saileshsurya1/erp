<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$perpose = $_REQUEST['perpose'];

?>

<select name="party" id="party" class="form-control">
<option value="">Select Party</option>
<?php 

if($perpose == 'Supplier')
{
		$sql_fetchs = mysqli_query($con, "SELECT * FROM prj_supplier where status='1' order by supplier_name");
	   
		while ($rowm = mysqli_fetch_object($sql_fetchs))
			{ 
		      $sid = $rowm->id;
		      $supplier_name = $rowm->supplier_name;
			  
			 ?>
			<option value="<?php echo $sid; ?>"><?php echo $supplier_name; ?></option>
			<?php  
			  
		    }
}
else if($perpose == 'Vendor')
{
	   $sql_fetchs = mysqli_query($con, "SELECT * FROM prj_vendor where status='1' order by vendor_name");
	   
		while ($rowm = mysqli_fetch_object($sql_fetchs))
			{ 
		      $vid = $rowm->id;
		      $vendor_name = $rowm->vendor_name;
			  
			 ?>
			<option value="<?php echo $vid; ?>"><?php echo $vendor_name; ?></option>
			<?php  
			  
		    }
}
else if($perpose == 'Transporter')
{
	   $sql_fetchs = mysqli_query($con, "SELECT * FROM prj_transport where status='1' order by transport_name");
	   
		while ($rowm = mysqli_fetch_object($sql_fetchs))
			{ 
		      $tid = $rowm->id;
		      $transport_name = $rowm->transport_name;
			  
			 ?>
			<option value="<?php echo $tid; ?>"><?php echo $transport_name; ?></option>
			<?php  
			  
		    }
}
   


?>
</select>
<script type="text/javascript">
$(function() {
$("#party").chosen();
});
</script>