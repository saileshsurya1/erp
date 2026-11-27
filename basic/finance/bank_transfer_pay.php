<?php include("../config.php"); ?>
<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Bank Transfer') {
      $pid = $row->id;
      $fthbt = mysqli_query($con,"SELECT * FROM `fin_payment_entry_bank_trans` WHERE `payent_id`='$pid'");
      $btpe = mysqli_fetch_object($fthbt);
      $count  = mysqli_num_rows($fthbt); 
    }
    $orgfetch = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$btpe->org_nm'");
    $orgrow = mysqli_fetch_object($orgfetch);

    $bnkfetch = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='$btpe->bnkaccnt'");
    $bnkrow = mysqli_fetch_object($bnkfetch);

    $bnkaccfetch = mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `id`='$btpe->bnkaccnt'");
    $bnkaccrow = mysqli_fetch_object($bnkaccfetch);

    $locqry=mysqli_query($con,"SELECT * FROM `fin_location` WHERE `id`='$bnkaccrow->location'");
    $getloc = mysqli_fetch_object($locqry);
  }
?>
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Bank Transfer</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3">
      <div class="form-group">
        <label for="org_id">Organization</label>
        <input type="text" class="form-control" name="org_nm" value="<?php echo $orgrow->organisation; ?>" readonly>
      </div>
    </div>
    <div class="col-lg-3">
      <div class="form-group">
        <label for="org_id">Bank Allias Name</label>
        <input type="text" class="form-control" name="bnka_nm" id="bnka_nm" value="<?php echo $bnkrow->accnm; ?>" readonly>
      </div>
    </div>
    <div class="col-lg-3">
      <div class="form-group">
        <label for="org_id">Bank Acc no.</label>
        <input type="text" class="form-control" name="bnkaccnt" id="bnkaccnt" value="<?php echo $bnkrow->accntnum; ?>" readonly>
      </div>
    </div>
    <div class="col-lg-3">
      <div class="form-group">
        <label for="org_id">Branch</label>
        <input type="text" class="form-control" name="brnch_nm" id="brnch_nm" value="<?php echo $bnkaccrow->branch;?>" readonly>
      </div>
    </div>
    <div class="col-lg-3">
      <div class="form-group splpr">
        <label for="org_id">Location</label>
        <input type="text" class="form-control" name="loc_nm" id="loc_nm" value="<?php echo $getloc->lname;?>" readonly>
      </div>
    </div>
    <div class="col-lg-3">
      <div class="form-group">
        <label for="org_id">IFSC Code</label>
        <input type="text" class="form-control" name="ifsc_cd" id="ifsc_cd" value="<?php echo $bnkaccrow->ifsc;?>" readonly>
      </div>
    </div>
    <div class="col-lg-3">
      <div class="form-group">
        <label for="org_id">CIF No/ CRN No</label>
        <input type="text" class="form-control" name="cif_no" id="cif_no" value="<?php echo $bnkaccrow->cifno;?>" readonly>
      </div>
    </div>
    <div class="col-lg-3">
      <label for="type">Remarks</label>
      <textarea class="form-control" name="bnktrn_remarks" id="bnktrn_remarks" readonly><?php echo $btpe->bnktrn_remarks; ?></textarea>
    </div>
  </div>
  <div class="col-lg-12" id="rent_bind">
  </div>        
</div>