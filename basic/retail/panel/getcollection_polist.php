<?php include("../../config.php"); ?>

<?php
// The below part is not required for getting the SO No of a particular Customer in DO Details
	if(isset($_POST['custmr_id'])) {
		echo'<option value="">Select</option>';
      $sql = "SELECT x.* FROM `rtl_add_so` x WHERE x.`status` = '1' AND x.`po_status`='1' and customer='".$_POST['custmr_id']."'  ";
        $res = mysqli_query($con, $sql);
          if(mysqli_num_rows($res) > 0) {
            while($row = mysqli_fetch_object($res)) {

              echo "<option value='".$row->po_no."'>".$row->ref_id."</option>"; 

            }
            echo "<option value='unlisted'>Unlisted</option>"; 
        } 
	}

// The below part is required for getting the SO No of a particular Customer in DO Details
  
  if(isset($_POST['socustmr_id'])) {
    echo'<option value="">Select</option>';
      $sql = "SELECT x.* FROM `rtl_add_so` x WHERE x.`status` = '1' AND x.`po_status`='1' and customer='".$_POST['socustmr_id']."'  ";
        $res = mysqli_query($con, $sql);
          if(mysqli_num_rows($res) > 0) {
            while($row = mysqli_fetch_object($res)) {

              echo "<option value='".$row->po_no."'>".$row->ref_id."</option>"; 

            }
        } 
  }
?>