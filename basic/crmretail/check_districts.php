<?php include("../config.php"); ?>
<?php
if(isset($_POST['s_id'])) {
  $sql = "SELECT * from `crmwtp_district` where status='1' AND `sid`=".mysqli_real_escape_string($con, $_POST['s_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->distname."</option>";
    }
  }
} 
?>

<?php

if(isset($_POST['cust_id'])) {
  
  $c_id = $_POST['cust_id'];
  $sqll = "SELECT  y.`model_name`,y.`price` from `crmretail_enquiry` x,`crmretail_product_details` y,`crmretail_enquiry_prdcts` z where x.`unique_id`=z.`unique_id` AND z.`model_id` = y.`id` AND x.`id`=".$c_id;
  $resl = mysqli_query($con, $sqll);
$cnt=mysqli_num_rows($resl);
    for($k=0; $k < $cnt; $k++){
    while($rowl = mysqli_fetch_object($resl)) {?>
     <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="product_id">Name Of The Product</label>
                                     
                                 <input type="text" name="product_id" id="product_id" placeholder="Name Of The Product" value="<?php echo $rowl->model_name; ?>"  class="form-control" autocomplete="off" readonly="">
                                </div>
                            </div>
  <?php  }
  }

}


 ?>

 <?php
if(isset($_POST['prd_id'])) {
  $sql = "SELECT * from `crmretail_subprdct` where status='1' AND `prdct_id`=".mysqli_real_escape_string($con, $_POST['prd_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->sub_prdct_nme."</option>";
    }
  }
} 
?>

 <?php
if(isset($_POST['su_id']))  {
  $sql1 = "SELECT * from `crmretail_product_details` where status='1' AND  `sub_prdct_id` = ".mysqli_real_escape_string($con,$_POST['su_id']);
  $res1 = mysqli_query($con, $sql1);
  if(mysqli_num_rows($res1) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row1 = mysqli_fetch_object($res1)) {
      echo "<option value='".$row1->id."'>".$row1->model_name."</option>";
    }
  }
} 
?>