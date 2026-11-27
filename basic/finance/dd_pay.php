<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'DD') {
      $pid = $row->id;
      $fthdd = mysqli_query($con,"SELECT * FROM `fin_payment_entry_dd` WHERE `payent_id`='$pid'");
      $ddpe = mysqli_fetch_object($fthdd);
    }
  }
?>

<!-- DD Form -->
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">DD Assign</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">DD No.</label>
        <select class="form-control" name="ddno" id="ddno" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $prjid = $ddpe->ddno;
              $orgdd = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$prjid'");
              $total_results = mysqli_num_rows($orgdd);
              if($total_results>0)
              {
                while ($fthodd = mysqli_fetch_object($orgdd)) { 
                  echo "<option value='".$fthodd->id ."'>".$fthodd->dd_no."</option>";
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
        <input type="text" class="form-control" name="ddpurpose" id="ddpurpose" value="<?php echo $ddpe->purpose; ?>" readonly>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Expense Reasons</label>
        <select class="form-control" name="ddexprsn" id="ddexprsn" readonly>
            <?php 
              if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
                $exprsnid = $ddpe->exprsn;
                $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype` WHERE `id`='$exprsnid'");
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
      <div class="form-group">
        <label for="org_id">Benificiary</label>
        <select class="form-control" name="ddbenificiary" id="ddbenificiary" readonly>
          <?php 
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $exprsnid = $ddpe->exprsn;
              $benificid = $ddpe->benificiary;
              $sql = mysqli_query($con,"SELECT lnkwith,col_nm FROM fin_grouping_subtype WHERE `id`='$exprsnid'");
              $res = mysqli_fetch_object($sql);
              $lnkwith=$res->lnkwith;
              $col_nm=$res->col_nm;
                if($col_nm!='')
              { 
                  if($exprsnid==11 || $exprsnid==12 || $exprsnid==70)$where=" WHERE `id`=$benificid ";
                  else $where="";
                 $qury=mysqli_query($con,"SELECT id,$col_nm FROM $lnkwith WHERE `id`=$benificid");
                 ?>
                <?php  while($row = mysqli_fetch_object($qury)) 
                 {
                  echo "<option value='".$row->id."'>".$row->$col_nm."</option>";
                 }
              }else
              {
                echo "<option value='0'>NA</option>";
              }
            }
            ?>
        </select>
      </div>
    </div>
    <div class="col-lg-4">
      <label for="type">Message</label>
      <textarea class="form-control" name="ddmessage" id="ddmessage" readonly><?php echo $ddpe->dd_message; ?></textarea>
    </div>
  </div>
  <div class="col-lg-12" id="rent_bind">
  </div>        
</div>
<!-- End of DD Form -->