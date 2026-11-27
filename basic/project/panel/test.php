<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="viewport" content="initial-scale=1, maximum-scale=1">
       </head>
<body>

<?php
	$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
	$efq=mysqli_query($con,$eq); 
?>

<form action="" method='post'>
  
	<input list="browsers" name="browser" value="0.Type-N-Select" onClick="if(this.value=='0.Type-N-Select'){ this.value=''};" onBlur="if(this.value==''){ this.value='0.Type-N-Select'};" autocomplete='off' required> 
  
  
  <datalist id="browsers">
<?php 
while ($egq = mysqli_fetch_object($efq))
	{ 
	echo '<option value="'. $egq->id.".".$egq->fullname . '">';
	} 
?>
  </datalist>

  <input type="submit" value="go">
  
</form>



<?php
if(isset($_POST['browser']))
{
$str = explode(".",$_POST['browser']);

echo $str[0];
}
?>



</body>
</html>