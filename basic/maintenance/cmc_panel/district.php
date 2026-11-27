
<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['s_id']))
{
$id = $_POST['s_id'];
$ide = $_POST['ide']; ?>

 <select name="d_id[]" id="d_id<?php echo $ide; ?>" class="form-control district" required style = "width: 100%;">

<option value="">--Select-District-Name--</option>

<?php
$distict = mysqli_query($con,"SELECT * FROM `prj_district` WHERE `sid` = '$id' AND status='1'");

echo $id;

while($district_name = mysqli_fetch_object($distict))
{
  echo "<option value='".$district_name->id."'>".$district_name->distname."</option>";
}
?>
</select>

<script type="text/javascript">
  	$(document).ready(function () {
      	$('#d_id<?php echo $ide; ?>').selectize({
          	sortField: 'text',


            

      	});
  	});
</script> 
<?php

}

?>




