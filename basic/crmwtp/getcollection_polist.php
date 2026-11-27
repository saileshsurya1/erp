<?php include("../config.php"); ?>

<?php
	if(isset($_POST['custmr_id'])) {
		echo'<option value="">Select</option>';
      $sql = "SELECT x.* FROM `crmwtp_po_details` x WHERE x.`status` = '1' AND x.`po_status`='1' and customer='".$_POST['custmr_id']."'  ";
        $res = mysqli_query($con, $sql);
          if(mysqli_num_rows($res) > 0) {
            while($row = mysqli_fetch_object($res)) {

              echo "<option value='".$row->po_no."'>".$row->ref_id."</option>"; 

            }
            echo "<option value='unlisted'>Unlisted</option>"; 
        } 
	}
  if(isset($_POST['socustmr_id'])) {
    echo'<option value="">Select</option>';
      $sql = "SELECT x.* FROM `crmwtp_po_details` x WHERE x.`status` = '1' AND x.`po_status`='1' and customer='".$_POST['socustmr_id']."'  ";
        $res = mysqli_query($con, $sql);
          if(mysqli_num_rows($res) > 0) {
            while($row = mysqli_fetch_object($res)) {

              echo "<option value='".$row->po_no."'>".$row->ref_id."</option>"; 

            }
        } 
  }
?>