<?php include("../config.php"); ?>
<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Salary Processing') {
      $pid = $row->id;
      $fthsa = mysqli_query($con,"SELECT * FROM `fin_payment_entry_sal_pro` WHERE `payent_id`='$pid'");
      $sape = mysqli_fetch_object($fthsa);
      $count  = mysqli_num_rows($fthsa); 
    }
  }
?>
<div class="row" style="margin-top: 20px;">
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Salary Processing</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3">
      <div class="form-group">
        <label for="org_id">Benificiary A/c</label>
        <select class="form-control" name="benif_acc" id="benif_acc" readonly>
          <?php
            $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$sape->benif_acc'";
            $efq=mysqli_query($con,$eq); 

            while ($egq = mysqli_fetch_object($efq))
                { 
              echo '<option value="'. $egq->id . '">' . $egq->fullname .'</option>';
                }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3">
      <div class="form-group">
        <label for="org_id">Location</label>
        <select class="form-control" name="location" id="location" readonly>
          <?php
            $eq = "SELECT * FROM `hr_location` WHERE `id`='$sape->location'";
            $efq=mysqli_query($con,$eq); 

            while ($egq = mysqli_fetch_object($efq))
                { 
              echo '<option value="'. $egq->id . '">' . $egq->lname .'</option>';
                }
          ?>
        </select>
      </div>
    </div>
   <div class="col-lg-3">
      <div class="form-group">
        <label for="org_id">Month</label>
        <input type="text" class="form-control" name="year" value="<?php echo $sape->month;?>" readonly>
      </div>
    </div>
    <div class="col-lg-4">
      <label for="type">Remarks</label>
      <textarea class="form-control" name="af_remarks" id="af_remarks"><?php echo $sape->sp_remarks; ?></textarea>
    </div>
  </div>
  <div class="col-lg-12" id="rent_bind">
  </div>        
</div>