
<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['g_id']))
{
$id = $_POST['g_id'];
$ide = $_POST['ide']; ?>

 <select name="g_id[]" id="g_id<?php echo $ide; ?>" class="form-control gram" style ="width: 100%;" required>

<option value="">--Select-gp-Name--</option>

<?php
$gp = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE `bid` = '$id' AND status='1'");

echo $id;

while($gp_name = mysqli_fetch_object($gp))
{
  echo "<option value='".$gp_name->id."'>".$gp_name->gpname."</option>";
}
?>
</select>
<?php

}

?>

<script type="text/javascript">
  $(document).ready(function () {
      $('#g_id<?php echo $ide; ?>').selectize({
          sortField: 'text'
      });
  });
</script>




