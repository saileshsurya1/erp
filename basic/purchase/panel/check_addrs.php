<?php include("../../config.php"); ?>

<?php
if(isset($_POST['o_id'])) {
  $sql = "SELECT x.*,y.`sname` from `pur_address` x,`prj_state` y where x.`status`='1' AND x.`addrss_type` = 'Billing Address' AND x.`sid`=y.`id` AND x.`org_id`=". $_POST['o_id'];
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->sname."</option>";
    }
  }
  else{
  	 echo "<option value=''>--Select--</option>";
  }
} 
?>

<?php
if(isset($_POST['or_id'])) {
  $sql1 = "SELECT DISTINCT(y.`sname`),x.`sid` from `pur_address` x,`prj_state` y where x.`status`='1'  AND x.`sid`=y.`id` AND x.`org_id`=". $_POST['or_id'];
  $res1 = mysqli_query($con, $sql1);
  if(mysqli_num_rows($res1) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row1 = mysqli_fetch_object($res1)) {
      echo "<option value='".$row1->sid."'>".$row1->sname."</option>";
    }
  }
  else{
  	 echo "<option value=''>--Select--</option>";
  }
} 
?>


<?php
if(isset($_POST['bill_id'])) {
  $sql2 = "SELECT x.*,y.`distname` from `pur_address` x,`prj_district` y where x.`status`='1'  AND x.`did`=y.`id` AND x.`id`=". $_POST['bill_id'];
  $res2 = mysqli_query($con, $sql2);
  if(mysqli_num_rows($res2) > 0) {
   
    while($row2 = mysqli_fetch_object($res2)) {

    ?>	
	        <div class="col-lg-4">
				<div class="form-group">
	                <label for="dist">District</label>
	                <input type="text" name="dist" id="dist" class="form-control" value="<?php echo $row2->distname; ?>" readonly>
	            </div>
	        </div>
	                <div class="col-lg-4">
				<div class="form-group">
	                <label for="addrs_1">Address Line 1</label>
	                <input type="text" name="addrs_1" id="addrs_1" class="form-control" value="<?php echo $row2->addrs_1; ?>" readonly>
	            </div>
	        </div>
	                <div class="col-lg-4">
				<div class="form-group">
	                <label for="addrs_2">Address Line 2</label>
	                <input type="text" name="addrs_2" id="addrs_2" class="form-control" value="<?php echo $row2->addrs_2; ?>" readonly>
	            </div>
	        </div>
	                <div class="col-lg-4">
				<div class="form-group">
	                <label for="addrs_3">Address Line 3</label>
	                <input type="text" name="addrs_3" id="addrs_3" class="form-control" value="<?php echo $row2->addrs_3; ?>" readonly>
	            </div>
	        </div>
                            <div class="col-lg-4">
        <div class="form-group">
                  <label for="pin_code">PIN CODE</label>
                  <input type="text" name="pin_code" id="pin_code" class="form-control" value="<?php echo $row2->pin_code; ?>" readonly>
              </div>
          </div>
	        	                <div class="col-lg-4">
				<div class="form-group">
	                <label for="gst_no">GST No.</label>
	                <input type="text" name="gst_no" id="gst_no" class="form-control" value="<?php echo $row2->gst_no; ?>" readonly>
	            </div>
	        </div>
     
 <?php   }
  }

} 
?>
<?php
if(isset($_POST['ship_id'])) {
  $sql12 = "SELECT DISTINCT(y.`distname`),x.`did` from `pur_address` x,`prj_district` y where x.`status`='1'  AND x.`did`=y.`id` AND x.`sid`=". $_POST['ship_id'];
  $res12 = mysqli_query($con, $sql12);
  if(mysqli_num_rows($res12) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row12 = mysqli_fetch_object($res12)) {
      echo "<option value='".$row12->did."'>".$row12->distname."</option>";
    }
  } 
  else{
  	 echo "<option value=''>--Select--</option>";
  }
} 
?>
<?php
if(isset($_POST['d_id'])) {
$orgn_id = $_POST['orgn_id'];	
  $sql123 = "SELECT * from `pur_address` x where `status`='1' AND `org_id`='$orgn_id'   AND `did`=". $_POST['d_id'];
  $res123 = mysqli_query($con, $sql123);
  if(mysqli_num_rows($res123) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row123 = mysqli_fetch_object($res123)) {
      echo "<option value='".$row123->id."'>".$row123->addrs_1."</option>";
    }
  } 
  else{
  	 echo "<option value=''>--Select--</option>";
  }
} 
?>
<?php
if(isset($_POST['ad_id'])) {
  $sql3 = "SELECT * from `pur_address` x where `status`='1'   AND `id`=". $_POST['ad_id'];
  $res3 = mysqli_query($con, $sql3);
  if(mysqli_num_rows($res3) > 0) {
   
    while($row3 = mysqli_fetch_object($res3)) {

    ?>	

	                <div class="col-lg-4">
				<div class="form-group">
	                <label for="addrs_2">Address Line 2</label>
	                <input type="text" name="addrs_2" id="addrs_2" class="form-control" value="<?php echo $row3->addrs_2; ?>" readonly>
	            </div>
	        </div>
	                <div class="col-lg-4">
				<div class="form-group">
	                <label for="addrs_3">Address Line 3</label>
	                <input type="text" name="addrs_3" id="addrs_3" class="form-control" value="<?php echo $row3->addrs_3; ?>" readonly>
	            </div>
	        </div>
          <div class="col-lg-4">
                <div class="form-group">
                  <label for="pin_code">PIN CODE</label>
                  <input type="text" name="pin_code" id="pin_code" class="form-control" value="<?php echo $row3->pin_code; ?>" readonly>
              </div>
          </div>
	      <div class="col-lg-4">
				      <div class="form-group">
	                <label for="gst_no">GST No.</label>
	                <input type="text" name="gst_no" id="gst_no" class="form-control" value="<?php echo $row3->gst_no; ?>" readonly>
	            </div>
	        </div>
     
<?php   }
 }

} 
?> 




<?php
if(isset($_POST['supl_id'])){

$supl_id = $_POST['supl_id'];

$spl_qry = mysqli_query($con,"SELECT x.*,y.`sname` FROM `prj_supplier` x, `prj_state` y WHERE x.`id`='$supl_id' AND x.`bilstate`=y.`id`");
$spl_ftch = mysqli_fetch_object($spl_qry);

echo '<span style="color:darkred;">State - </span>'.'<span style="color:#08c411;">'.$spl_ftch->sname.'</span>'.' , <span style="color:darkred;">GST - </span>'.'<span style="color:#08c411;">'.$spl_ftch->sup_tin_no.'</span>';

}

 ?>
 <?php

if(isset($_POST['lcr_no'])){



$lcr_no = $_POST['lcr_no'];



$spl_qry = mysqli_query($con,"SELECT `issudt` FROM `fin_lce` WHERE `id`='$lcr_no'");

$spl_ftch = mysqli_fetch_object($spl_qry);


$lcrdte = $spl_ftch->issudt;
$lcrdt = date('d/m/Y', strtotime($spl_ftch->issudt));


$response = array("lcrDt" => $lcrdt, "lcrDte" => $lcrdte);
              echo json_encode($response);

}
if(isset($_POST['suplr_id'])){



$suplr_id = $_POST['suplr_id'];
$prj_id = $_POST['prj_id'];
$org_id = $_POST['org_id'];
$spl_qry = mysqli_query($con,"SELECT `id`, `lcrno` FROM `fin_lcr` WHERE `party`='$suplr_id' AND `pr_id` = '$prj_id' AND `org` = '$org_id' AND `status` = '1'");

if(mysqli_num_rows($spl_qry) > 0) {

    echo "<option value=''>--Select--</option>";

    while($spl_ftch = mysqli_fetch_object($spl_qry)) {

      echo "<option value='".$spl_ftch->id."'>".$spl_ftch->lcrno."</option>";

    }

  } 

  else{

     echo "<option value=''>--Select--</option>";

  }



}
if(isset($_POST['lc_rqst_no'])){



$lc_rqst_no = $_POST['lc_rqst_no'];


$query = mysqli_query($con,"SELECT x.`lcnum`, x.`id` FROM `fin_lce` x,`fin_lcr` a WHERE x.`lcrreqnum`=a.`id`and a.`id`='".$lc_rqst_no."'");
//$spl_qry = mysqli_query($con,"SELECT `lcrdt` FROM `fin_lcr` WHERE `lcrno`='$lc_rqst_no'");




if(mysqli_num_rows($query) > 0) {

    echo "<option value=''>--Select--</option>";

    while($spl_ftch = mysqli_fetch_object($query)) {

      echo "<option value='".$spl_ftch->id."'>".$spl_ftch->lcnum."</option>";

    }

  } 

  else{

     echo "<option value=''>--Select--</option>";

  }

}

 ?>