<?php include("../../config.php"); ?>
<?php
  if(isset($_POST['cmpny'])) {
  $id = $_POST['cmpny'];
  $rq_sql = mysqli_query($con,"SELECT * FROM `prj_creditor` WHERE `id`= '$id' ");
  $rq_ftch = mysqli_fetch_object($rq_sql);
?>
  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
      <label for="owner_cntct_no">Owner Contact No.</label>
      <input type="text" class="form-control" name="owner_cntct_no" id="owner_cntct_no" value="<?php echo $rq_ftch->workph; ?>" placeholder="Contact No." autocomplete="off" readonly="">
    </div>
  </div>
  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
      <label for="owner_alt_no">Owner Alternative Contact No.</label>
      <input type="text" class="form-control" name="owner_alt_no" id="owner_alt_no" value="<?php echo $rq_ftch->mobileno; ?>" placeholder="Alternative Contact No." autocomplete="off" readonly="">
    </div>
  </div>
  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
      <label for="owner_email">Owner Email</label>
      <input type="email" class="form-control" name="owner_email" id="owner_email" value="<?php echo $rq_ftch->cusmail; ?>" placeholder="Email" autocomplete="off" readonly="">
    </div>
  </div>
  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
    <div class="form-group">
      <label for="owner_addrs">Owner Address</label>
      <textarea class="form-control" name="owner_addrs" id="owner_addrs" value="" placeholder="Address" autocomplete="off" readonly=""><?php echo $rq_ftch->biladd; ?>,<?php echo $rq_ftch->bilcity; ?>,<?php echo $rq_ftch->bilzip; ?></textarea> 
    </div>
  </div>
<?php } ?>