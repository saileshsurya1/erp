
<?php require_once('../config.php'); ?>


<?php
if(isset($_POST['bid']))
{
$id = $_POST['bid'];
?>


<option value="">--Select-gp-Name--</option>

<?php
$gp = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE `bid` = '$id'");

echo $id;

while($gp_name = mysqli_fetch_object($gp))
{
  echo "<option value='".$gp_name->id."'>".$gp_name->gpname."</option>";
}
?>

<?php

}

?>






