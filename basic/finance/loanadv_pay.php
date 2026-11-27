<?php include("../config.php"); ?>
<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Loan Advance') {
      $pid = $row->id;
      $fthsa = mysqli_query($con,"SELECT * FROM `fin_payment_entry_loan_adv` WHERE `payent_id`='$pid'");
      $sape = mysqli_fetch_object($fthsa);
      $count  = mysqli_num_rows($fthsa); 

      $dtlsqr = mysqli_query($con, "SELECT x.*,y.* FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND x.`id`='$bimpid' AND y.`status`='1'");
      $fthimps = mysqli_fetch_object($dtlsqr);

    }
  }
?>

<!-- Loan Advance Form -->
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Loan Advance Assign</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Benificiary A/c</label>
        <select class="form-control" name="benif_acc" id="benif_acc" readonly>
          <?php
            $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$sape->fullname_id'";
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
        <label for="org_id">Loan Id</label>
          <input type="text" class="form-control" name="loan_id" id="loan_id" value="<?php echo $sape->loan_id;?>"readonly>
        </select>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Remark</label>
        <textarea class="form-control" name="la_remarks" id="la_remarks" readonly><?php echo $sape->message; ?></textarea>
      </div>
    </div>
  </div>      
</div>
<!-- End of Loan Advance Form -->