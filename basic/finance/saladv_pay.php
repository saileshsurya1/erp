<?php include("../config.php"); ?>
<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Salary Advance') {
      $pid = $row->id;
      $fthsa = mysqli_query($con,"SELECT * FROM `fin_payment_entry_sal_adv` WHERE `payent_id`='$pid'");
      $sape = mysqli_fetch_object($fthsa);
      $count  = mysqli_num_rows($fthsa); 

    }
  }
?>

<!-- Salary Advance Form -->
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Salary Advance Assign</h4></center>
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
        <label for="org_id">ESA ID</label>
        <?php if($count >= 0){ ?>
          <input type="text" class="form-control" name="esa_id" id="esa_id" value="<?php echo $sape->esadv_id;?>"readonly>
          <?php }else{ ?>
           <select class="form-control" name="esa_id" id="esa_id" readonly>
          <?php
            $sa = "SELECT * FROM `hr_earlysalary_request` WHERE `f_appr`='4' AND `status`='1'";
            $said=mysqli_query($con,$sa); 

            while ($esaid = mysqli_fetch_object($said))
            { 
            echo '<option value="'. $esaid->esadv_id . '">' . $esaid->esadv_id .'</option>';
            }
          ?>
        </select>
        <?php } ?>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Remark</label>
        <textarea class="form-control" name="message" id="message" readonly><?php echo $sape->message; ?></textarea>
      </div>
    </div>
  </div>      
</div>
<!-- End of Salary Advance Form -->