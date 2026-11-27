<?php require_once('auth.php'); ?>
<?php require_once('config.php'); ?>

<?php
if(isset($_POST['savebtn']))
{
	$from = trim($_POST['txtfromno']);
  	$to = trim($_POST['txttono']);

  	//$selqry = mysqli_query($con, "SELECT `id` FROM `hr_employee_service_register` WHERE id >='$from' AND id <='$to' ORDER BY `id`");

  	$sql = "SELECT y.id AS empID, y.fullname AS name 
  			FROM hr_employee_service_register x, mstr_emp y 
  			WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' 
  			UNION ( SELECT y.id AS empID, x.emp_name AS name 
  					FROM hr_employee_service_register x, mstr_emp y 
  					WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' ) 
  			Order BY empID";

  	$selqry = mysqli_query($con, $sql);
	
	$numrows = mysqli_num_rows($selqry); 
	if($numrows > 0){
		$startid = 1;
	    while($getRecord = mysqli_fetch_object($selqry)){
	    	echo $employee_rowid = $getRecord->empID;

	    	echo "<br/>";

	    	$str = "SGC/00000";
	    	$EmpCode = $str.$startid;

			//$qry = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `employee_id`='$EmpCode' WHERE `id`='$employee_rowid'");
			$startid = $startid + 1;
	    }
	}
}
?>

<!DOCTYPE html>
<html lang="en">
    <head></head>
    <body>
    	<form method="post">
    		From No : <input type="text" name="txtfromno"  />
    		To No : <input type="text" name="txttono"  />

    		<button type='submit' name='savebtn'> Update </button>
    	</form>
    </body>
</html>