<?php include("../config.php"); ?>
<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Asset Finance') {
      $pid = $row->id;
      $fthsa = mysqli_query($con,"SELECT * FROM `fin_payment_entry_asset_fin` WHERE `payent_id`='$pid'");
      $sape = mysqli_fetch_object($fthsa);
      $count  = mysqli_num_rows($fthsa); 
    }
  }
?>
<div class="row" style="margin-top: 20px;">
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Asset Finance</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Benificiary A/c</label>
        <select class="form-control" name="benif_acc" id="benif_acc">
          <?php
            $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$sape->name_id'";
            $efq=mysqli_query($con,$eq); 

            while ($egq = mysqli_fetch_object($efq))
            { 
              echo '<option value="'. $egq->id . '">' . $egq->fullname .'</option>';
            }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">AF ID</label>
        <?php if($count == 0){ ?>
          <input type="text" class="form-control" name="af_id" id="af_id" value="<?php echo $fthreq->astfinl_id;?>"readonly>
          <?php }else{ ?>
           <select class="form-control" name="af_id" id="af_id" readonly>
          <?php
            $sa = "SELECT * FROM `hr_assetfinance_request` WHERE `f_appr`='4' AND `status`='1'";
            $said=mysqli_query($con,$sa); 

            while ($esaid = mysqli_fetch_object($said))
            { 
            echo '<option value="'. $esaid->astfinl_id . '">' . $esaid->astfinl_id .'</option>';
            }
          ?>
        </select>
        <?php } ?>
      </div>
    </div>
    <div class="col-lg-4">
      <label for="type">Remarks</label>
      <textarea class="form-control" name="af_remarks" id="af_remarks"><?php echo $sape->message;  ?></textarea>
    </div>
  </div>
  <div class="col-lg-12" id="rent_bind">
  </div>        
</div>