<?php require_once('../auth.php'); ?>
<?php
  if (isset($_GET['bimpid'])) {
  $bimpid = $_GET['bimpid'];
  $bankaccdi = $_GET['bankaccdi'];
  $paidamt = $_GET['paidamt'];

  $dtlsqr = mysqli_query($con, "SELECT x.*,y.* FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND x.`id`='$bimpid' AND y.`status`='1'");
  $fthimps = mysqli_fetch_object($dtlsqr);


$bnkacc = mysqli_query($con, "SELECT accnm FROM `fin_bankaccount` WHERE id='$bankaccdi'");
$fthbacc = mysqli_fetch_object($bnkacc);

  }
?>
<div class="row" style="margin-top: 20px;">
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">FD Assign</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">FD No.</label>
        <select class="form-control select2" name="fdno" id="fdno">
          <option value="">-- Select FD No. --</option>
          <?php
          $tdatel= date('Y-m-d');
            if (isset($_GET['bimpid'])) {
              /*$orgdd = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND `scnd_stgapv`='2' AND `status`='1' AND `orgnist`='$fthimps->orgnstn_id' AND `fd_banknm`='$fthbacc->accnm' AND `fd_amt` LIKE '$paidamt' ORDER BY `id` DESC");*/
              /*$orgdd = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND `status`='2' AND fdexpr_date > NOW()  AND `orgnist`='".$fthimps->orgnstn_id."' ORDER BY `id` DESC");*/ //commented for old assign in the data.
              $orgdd = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND `status`='1' AND `orgnist`='".$fthimps->orgnstn_id."' ORDER BY `id` DESC");
              $total_results = mysqli_num_rows($orgdd);
              if($total_results>0)
              {
                while ($fthodd = mysqli_fetch_object($orgdd)) { 
                  echo "<option value='".$fthodd->id ."'>".$fthodd->fd_no."</option>";
                } 
              }else{
                echo "<option value=''>No FD Found</option>";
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
        <input type="text" class="form-control" name="fdpurpose" id="fdpurpose" value="">
      </div>
    </div>
    <div class="col-lg-4">
      <label for="type">Message</label>
      <textarea class="form-control" name="fdmessage" id="fdmessage"></textarea>
    </div>
  </div>
  <div class="col-lg-12" id="rent_bind">
  </div>        
</div>
 <script type="text/javascript">
   $(function(){    
    $('.select2').select2();
      });
</script>