<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Expense') {
      $pid = $row->id;
      $fthexpns = mysqli_query($con, "SELECT * FROM `fin_payment_entry_expense` WHERE `payent_id`='$pid'");
      $expnspe = mysqli_fetch_object($fthexpns);
    }
  }
?>


<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Expense Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="expns_for">Expense for</label>
        <select class="form-control" name="expns_for" id="expns_for" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $empid = $expnspe->expns_for;
              $gt_expemp= mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empid'");
              $fthemp = mysqli_fetch_object($gt_expemp);

              echo "<option value='".$fthemp->id."'>".$fthemp->fullname."</option>";
            }
          ?>
          <option value="">--- Employee Name ---</option>
          
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="exp_for_empcode">Employee Code</label>
        <input type="text" class="form-control" name="exp_for_empcode" id="exp_for_empcode" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $expnspe->exp_for_empcode; } ?>" placeholder="Employee Code" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="prjct">Project</label>
        <select class="form-control" name="prjct" id="prjct" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $prj = $expnspe->prjct;
              $gt_prj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prj'");
              $fthprjd = mysqli_fetch_object($gt_prj);

              echo "<option value='".$fthprjd->id."'>".$fthprjd->pname."</option>";
            }
          ?>
          <option value="">--- Project Name ---</option>
         
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="sub_prjct">Sub-Project</label>
        <select class="form-control" name="sub_prjct" id="sub_prjct" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $sbprj = $expnspe->sub_prjct;
              $gt_sbprj = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$sbprj'");
              $fchsbprj = mysqli_fetch_object($gt_sbprj);

              echo "<option value='".$fchsbprj->id."'>".$fchsbprj->spname."</option>";
            }
          ?>
          <option value="">--- Sub-Project Name ---</option>
        </select>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="bmsnm">Billing Milestone</label>
        <select class="form-control" name="bmsnm" id="bmsnm" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $bms = $expnspe->bmsnm;
              $gt_bms = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE `id`='$bms'");
              $fthbms = mysqli_fetch_object($gt_bms);

              echo "<option value='".$fthbms->id."'>".$fthbms->sub_bms."</option>";
            }
          ?>
          <option value="">--- BMS Name ---</option>
        </select>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="expreqno">Request No</label>
        <input type="" name="expreqno" id="expreqno" readonly="" class="form-control" value="<?php echo $expnspe->expreqno?>">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="paid_exp_amt">Request Amount</label>
        <input type="" name="paid_exp_amt" id="paid_exp_amt" readonly="" class="form-control" value="<?php echo $expnspe->paid_exp_amt?>">
      </div>
    </div>
    <?php if ($expnspe->other_charge!="") { ?>
      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="paid_exp_amt">Other Charges</label>
        <input type="" name="other_charge" id="other_charge" readonly="" class="form-control" value="<?php echo $expnspe->other_charge?>">
      </div>
    </div>
    <?php  } ?>
    <?php if ($expnspe->other_charge_amnt!="") { ?>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="paid_exp_amt">Other Amount</label>
        <input type="" name="other_charge_amnt" id="other_charge_amnt" readonly="" class="form-control" value="<?php echo $expnspe->other_charge_amnt?>">
      </div>
    </div>
    <?php  } ?>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="paid_exp_amt">Total Amount</label>
        <input type="" name="total_amnt" id="total_amnt" readonly="" class="form-control" value="<?php echo $expnspe->total_amnt?>">
      </div>
    </div>
  </div>
</div>