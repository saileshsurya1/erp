<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Rent') {
      $pid = $row->id;
      $fthrnt = mysqli_query($con, "SELECT * FROM `fin_payment_entry_rent` WHERE `payent_id`='$pid'");
      $rentpe = mysqli_fetch_object($fthrnt);
    }
  }
?>

<!-- Start of Scripts -->

<!-- End of Scripts -->

<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Rent Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="orgnstn">Organisation</label>
        <select class="form-control" name="orgnstn" id="orgnstn" readonly>
        <?php
          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            $orgid = $rentpe->orgnstn;
            $getorg = mysqli_query($con, "SELECT `id`,`organisation` FROM `prj_organisation` WHERE `id`='$orgid'");
            $fthorg = mysqli_fetch_object($getorg);
            echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
          }
        ?>
          <option value="">-- Select Organisation --</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="rent_yr">Rent Year</label>
        <input type="text" class="form-control" name="rent_yr" id="rent_yr" value="<?php echo $rentpe->rent_yr; ?>" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="rnt_month">Month</label>
        <select class="form-control" name="rnt_month" id="rnt_month" readonly>
        <?php
          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            $mnthid = $rentpe->rnt_month;
            if ($mnthid == '01') {
              $mnth = 'Janaury';
            }
            else if($mnthid == '02') {
              $mnth = 'February';
            }
            else if($mnthid == '03') {
              $mnth = 'March';
            }
            else if($mnthid == '04') {
              $mnth = 'April';
            }
            else if($mnthid == '05') {
              $mnth = 'May';
            }
            else if($mnthid == '06') {
              $mnth = 'June';
            }
            else if($mnthid == '07') {
              $mnth = 'July';
            }
            else if($mnthid == '08') {
              $mnth = 'August';
            }
            else if($mnthid == '09') {
              $mnth = 'September';
            }
            else if($mnthid == '10') {
              $mnth = 'October';
            }
            else if($mnthid == '11') {
              $mnth = 'November';
            }
            else if($mnthid == '12') {
              $mnth = 'December';
            }
            
            echo "<option value='".$rentpe->rnt_month."'>".$mnth."</option>";
          }
        ?>
          <option value="">-- Select Month --</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="rent_typ">Rent Type</label>
        <select class="form-control" name="rent_typ" id="rent_typ" readonly>
        <?php
          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            echo "<option value='".$rentpe->rent_typ."'>".$rentpe->rent_typ."</option>";
          }
        ?>
          <option value="">--- Type ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="purpose">Purpose</label>
        <select class="form-control" name="purpose" id="purpose" readonly>
        <?php
          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            echo "<option value='".$rentpe->purpose."'>".$rentpe->purpose."</option>";
          }
        ?>
          <option value="">--- Purpose ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="rnt_code">Rent Code</label>
        <input type="text" class="form-control" name="rnt_code" id="rnt_code" value="<?php echo $rentpe->rnt_code; ?>" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="rnt_dt">Rent Date</label>
        <input type="text" class="form-control" name="rnt_dt" id="rnt_dt" value="<?php echo $rentpe->rnt_dt; ?>" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="client">Client</label>
        <input type="text" class="form-control" name="client" id="client" value="<?php echo $rentpe->client; ?>" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="prjct">Project</label>
        <select class="form-control" name="prjct" id="prjct" readonly>
        <?php
          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            $prjid = $rentpe->prjct;
            $getprj = mysqli_query($con, "SELECT `id`,`pname` FROM `prj_project` WHERE `id`='$prjid'");
            $fthprj = mysqli_fetch_object($getprj);
            echo "<option value='".$fthprj->id."'>".$fthprj->pname."</option>";
          }
        ?>
          <option value="">-- Select Project --</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="sub_prj">Subproject</label>
        <select class="form-control" name="sub_prj" id="sub_prj" readonly>
        <?php
          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            $sprjid = $rentpe->sub_prj;
            $getspj = mysqli_query($con, "SELECT `id`,`spname` FROM `prj_subproject` WHERE `id`='$sprjid'");
            $fthspj = mysqli_fetch_object($getspj);
            echo "<option value='".$fthspj->id."'>".$fthspj->spname."</option>";
          }
        ?>
          <option value="">-- Select Subproject --</option>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" id="shwRAmt">
      <div class="form-group">
        <label for="rent_req_amt">Request Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="rent_req_amt" id="rent_req_amt" value="<?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $rentpe->rent_req_amt; } ?>" placeholder="9999.99" autocomplete="off" readonly>
        </div>
      </div>
    </div>
  </div>
</div>