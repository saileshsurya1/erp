
<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['v_id']))
{
$id = $_POST['v_id'];
$ide = $_POST['ide']; ?>

 <select name="v_id[]" id="v_id<?php echo $ide; ?>" class="form-control village" >

<option value="">--Select-Village-Name--</option>

<?php
$village = mysqli_query($con,"SELECT * FROM `prj_village` WHERE `gid` = '$id'AND status='1'");

echo $id;

while($village_name = mysqli_fetch_object($village))
{
  echo "<option value='".$village_name->id."'>".$village_name->villagename."</option>";
}
?>
</select>
<?php

}

?>

<script type="text/javascript">
  $(document).ready(function () {
      $('#v_id<?php echo $ide; ?>').selectize({
          sortField: 'text'
      });
  });
</script>




