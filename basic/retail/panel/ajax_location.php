<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['a'])) {
	$s_id = $_POST['a'];
  $sql = mysqli_query($con, "SELECT * FROM rtl_mid_loc  WHERE unique_id ='$s_id' ");

  if(mysqli_num_rows($sql) > 0) 
  {
    echo "<option value=''>------- Select --------</option>";
    while($row = mysqli_fetch_object($sql)) {
      echo "<option value='".$row->id."'>".$row->loc."</option>";
    }
   
  }else{

  	 echo "<option value=''>------- SELECT --------</option>";
  }
} 


?>
