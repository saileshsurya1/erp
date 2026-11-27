<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         


<select name="nm" id="nm" class="form-control" onchange="getState(),getInvoice()">
<option value="">---Select---</option>
<?php 
  
   $sss = mysqli_query($con,"select * from prj_supplier where status='1'") or die(mysqli_error($con));
   while($rs = mysqli_fetch_object($sss))
   {
	   $idk = $rs->id;
	   $supplier_name = $rs->supplier_name;
	   ?>
	   <option value="<?php echo $idk; ?>"><?php echo $supplier_name; ?></option>
	   <?php 
   }
?>

</select>

