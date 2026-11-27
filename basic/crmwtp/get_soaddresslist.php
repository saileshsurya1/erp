
<?php include("../config.php");
 $id = $_POST['custmr_id'];

$sql_fetch = mysqli_query($con,"SELECT x.*, y.fullname, z.sname,a.typenm,b.subtypenm FROM `fin_customers` x, `mstr_emp` y, `prj_state` z,fin_grouping_type a, fin_grouping_subtype b WHERE x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`='1' AND x.`group_type`=a.`id` AND x.`group_subtype`=b.`id` AND x.`id`=".$id);

$fetch = mysqli_fetch_object($sql_fetch);

$do_no=$_POST['do_no'];


$sql = "SELECT x.*,y.* FROM `crmwtp_solist` x,crmwtp_po_details y WHERE x.`status` = '1' AND x.`so_status`='1' AND x.`id`='$do_no'    and x.`po_no`=y.`po_no` and y.customer='$id'";
$res = mysqli_query($con, $sql);
$row = mysqli_fetch_object($res);


if(isset($_POST['custmr_id'])){
 ?>

<div class="col-lg-12">
    <div class="col-lg-6">
      <h5><strong style="text-decoration: underline; color: #465213;">BILLING ADDRESS</strong></h5>
      <div class="row">
        <div class="col-lg-3">
          <label>Contact Person: </label>
        </div>
        <div class="col-lg-9">
          <?php echo $fetch->prmcontnm; ?>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>Country: </label>
        </div>
        <div class="col-lg-9">
          <?php echo $fetch->bilcntry; ?>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>Address: </label>
        </div>
        <div class="col-lg-9">
          <?php echo $fetch->biladd; ?>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>City: </label>
        </div>
        <div class="col-lg-9">
          <?php echo $fetch->bilcity; ?>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>State: </label>
        </div>
        <div class="col-lg-9">
          <?php echo getStateName($con,$fetch->bilstate); ?>
          <input type="hidden" name="cu_sid" id="cu_sid" class="form-control" value="<?php echo $fetch->bilstate; ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>Zip Code: </label>
        </div>
        <div class="col-lg-9">
          <?php echo $fetch->bilzip; ?>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>Phone: </label>
        </div>
        <div class="col-lg-9">
          <?php echo $fetch->bilphone; ?>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>Fax: </label>
        </div>
        <div class="col-lg-9">
          <?php echo $fetch->bilfax; ?>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <h5><strong style="text-decoration: underline; color: #465213;">SHIPPING ADDRESS</strong></h5>
      <div class="row">
        <div class="col-lg-3">
          <label>Contact Person: </label>
        </div>
        <div class="col-lg-9">
          <input type="text" name="shipping_contperson" class="form-control" value="<?php echo $row->shipping_contperson; ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>Country: </label>
        </div>
        <div class="col-lg-9">
          <input type="text" name="shipping_country" class="form-control" value="<?php echo $row->shipping_country; ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>Address: </label>
        </div>
        <div class="col-lg-9">
          <input type="text" name="shipping_address" class="form-control" value="<?php echo $row->shipping_address; ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>City: </label>
        </div>
        <div class="col-lg-9">
          <input type="text" name="shipping_city" class="form-control" value="<?php echo $row->shipping_city; ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>State: </label>
        </div>
        <div class="col-lg-9">
           <select class="form-control selectized" name="shipping_state" id="shipping_state">
            <?php
                $stid = $row->shipping_state;
                $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
                $fthst = mysqli_fetch_object($splyqr);
                echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";
            ?>
            <option value="">--- Select ---</option>
            <?php
              $plcqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
              while ($fthplc = mysqli_fetch_object($plcqr)) {
                echo "<option value='".$fthplc->id."'>".$fthplc->sname."</option>";
              }
            ?>
          </select>
         <!-- <input type="text" name="shipping_state" class="form-control" value="<?php echo $fetch->shpstate; ?>"> --> 
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>Zip Code: </label>
        </div>
        <div class="col-lg-9">
          <input type="text" name="shipping_pin" class="form-control" value="<?php echo $row->shipping_pin; ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>Phone: </label>
        </div>
        <div class="col-lg-9">
          <input type="text" name="shipping_phone" class="form-control" value="<?php echo $row->shipping_phone; ?>">
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <label>Fax: </label>
        </div>
        <div class="col-lg-9">
         <input type="text" name="shipping_fax" class="form-control" value="<?php echo $row->shipping_fax; ?>">
        </div>
      </div>
    </div>
    <br>
  </div>

  <?php }
  function getStateName($con,$stid)
  {
    $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->sname;
  }
   ?>  
