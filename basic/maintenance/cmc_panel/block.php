
<?php require_once('../../config.php'); ?>


<?php
if(isset($_POST['b_id']))
{
$id = $_POST['b_id'];
$ide = $_POST['ide']; ?>

 <select name="b_id[]" id="b_id<?php echo $ide; ?>" class="form-control block"  required>

<option value="">--Select-Block-Name--</option>

<?php
$block = mysqli_query($con,"SELECT * FROM `prj_block` WHERE `did` = '$id'AND status='1'");

echo $id;

while($block_name = mysqli_fetch_object($block))
{
  echo "<option value='".$block_name->id."'>".$block_name->blockname."</option>";
}
?>
</select>
<?php

}

?>

<script type="text/javascript">
  $(document).ready(function () {
      $('#b_id<?php echo $ide; ?>').selectize({
          sortField: 'text'
      });
  });
</script>




