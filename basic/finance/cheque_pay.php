<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Cheque') {
      $pid = $row->id;
      $fthdd = mysqli_query($con,"SELECT * FROM `fin_payment_entry_chq` WHERE `payent_id`='$pid'");
      $ddpe = mysqli_fetch_object($fthdd);
    }
  }
?>

<!-- DD Form -->
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Cheque Assign</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Cheque No.</label>
        <select class="form-control" name="chqno" id="chqno" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $prjid = $ddpe->chqno;
              $orgdd = mysqli_query($con, "SELECT * FROM `chqissueentry` WHERE `id`='$prjid'");
              $total_results = mysqli_num_rows($orgdd);
              if($total_results>0)
              {
                while ($fthodd = mysqli_fetch_object($orgdd)) { 
                  echo "<option value='".$fthodd->id ."'>".$fthodd->chqno."</option>";
                } 
              }else{
                echo "<option value=''>No Records Found</option>";
              }
              
            }
          ?>
        </select>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Purpose</label>
        <input type="text" class="form-control" name="chqpurpose" id="chqpurpose" value="<?php echo $ddpe->purpose; ?>" readonly>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Client</label>
        <select class="form-control" name="chqclient" id="chqclient" readonly>
            <?php 
              if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
                $exprsnid = $ddpe->chqclient;
                $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype` WHERE `id`='$ddpe->chqclient'");
                 while ($fthbms = mysqli_fetch_object($getbmsqr)) { 
                  echo "<option value='".$fthbms->id."'>".$fthbms->subtypenm."</option>";
                }
              }  
            ?>
        </select>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <label for="type">Message</label>
      <textarea class="form-control" name="chqmessage" id="chqmessage" readonly><?php echo $ddpe->chqmessage; ?></textarea>
    </div>
  </div>
  <div class="col-lg-12" id="rent_bind">
  </div>        
</div>
<!-- End of DD Form -->