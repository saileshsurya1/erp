<?php include("../config.php"); ?>
<?php
	if(isset($_POST['bike_id'])) {
		$byk = $_POST['bike_id'];
	  	$sql = "SELECT * FROM `bike_details`  WHERE id='$byk' AND status='1' ";
	
		$res = mysqli_query($con, $sql);

	  	if(mysqli_num_rows($res) > 0) {
		    while($row = mysqli_fetch_object($res)) {
		     	echo $row->bike_name.'*'.$row->engine_number;
		    }
		} 
	}

	
?>




<?php
if(isset($_POST['bikee_id'])) {
	
	  $biike_id = $_POST['bikee_id'];

	  $ftquery=mysqli_query($con, "SELECT * From bike_ownership where 	bike_no_id='$biike_id' AND status='1' ");

  if(mysqli_num_rows($ftquery) > 0) 
			{
	      
	      echo "This Bike Already Assigned To An Employee.-1";
            }
		
} 
?>
<?php
if(isset($_POST['prsn_id'])) {
	
	  $prsn_id = $_POST['prsn_id'];

	  $ftquery=mysqli_query($con, "SELECT * From bike_ownership where 	emp_id='$prsn_id' AND status='1' ");

  if(mysqli_num_rows($ftquery) > 0) 
			{
	      
	      echo "This Employee Has Already Assigned A Bike.-1";
            }
		
} 
?>


<?php
  if(isset($_POST['employe_id'])) {
    $empl = $_POST['employe_id'];
      $bksql = "SELECT x.*,y.`bike_number` FROM `bike_ownership` x, `bike_details` y WHERE x.`emp_id`='$empl' AND x.`bike_no_id`=y.`id` AND x.`status`='1' ";
  
    $resbyk = mysqli_query($con, $bksql);

      if(mysqli_num_rows($resbyk) > 0) {
        while($resl = mysqli_fetch_object($resbyk)) {
          echo $resl->bike_number.'*'.$resl->bike_no_id;
        }
    } 
  }

  
?>