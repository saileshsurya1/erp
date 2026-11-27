<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>		                         
<?php
$ityp = $_REQUEST['ityp'];


if($ityp == '1')
{
$matt = mysqli_query($con,"SELECT * FROM `prj_supplier` WHERE `status`= '1'");	
}

else if($ityp == '2')
{
$matt = mysqli_query($con,"SELECT * FROM `prj_vendor` WHERE `status`= '1'");	
}
else if($ityp == '3')
{
$matt = mysqli_query($con,"SELECT * FROM `prj_transport` WHERE `status`= '1'");	
}




?>
		<script>
      /*
	  $(document).ready(function () {
        $('#subproj').selectize({
            sortField: 'text'
        });
      });
	  */
       </script>
	   
<select name="nm[]" id="nm" class="form-control">
<option value="">---Select---</option>
<?php 
while ($rowms = mysqli_fetch_object($matt))
	{ 
       $id = $rowms->id;
	   
	   if($ityp =='1')
	   {
		   $nms = $rowms->supplier_name;
	   }
	   else if($ityp =='2')
	   {
		   $nms = $rowms->vendor_name;
	   }
	   else if($ityp =='3')
	   {
		   $nms = $rowms->transport_name;
	   }

?>

<option value=<?php echo $id; ?>><?php echo $nms;  ?></option>

<?php 	
}

?>
</select>