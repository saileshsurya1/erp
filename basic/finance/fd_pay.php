<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'FD') {
      $pid = $row->id;
      $fthdd = mysqli_query($con,"SELECT * FROM `fin_payment_entry_fd` WHERE `payent_id`='$pid'");
      $ddpe = mysqli_fetch_object($fthdd);
    }
  }
?>

<!-- DD Form -->
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">FD Assign</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">FD No.</label>
        <select class="form-control" name="fdno" id="fdno" readonly>
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $prjid = $ddpe->fdno;
              $orgdd = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$prjid'");
              $total_results = mysqli_num_rows($orgdd);
              if($total_results>0)
              {
                while ($fthodd = mysqli_fetch_object($orgdd)) { 
                  echo "<option value='".$fthodd->id ."'>".$fthodd->fd_no."</option>";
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
        <input type="text" class="form-control" name="fdpurpose" id="fdpurpose" value="<?php echo $ddpe->fdpurpose; ?>" readonly>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <label for="type">Message</label>
      <textarea class="form-control" name="fd_message" id="fd_message" readonly><?php echo $ddpe->fd_message; ?></textarea>
    </div>
  </div>
  <div class="col-lg-12" id="rent_bind">
  </div>        
</div>
<!-- End of DD Form -->