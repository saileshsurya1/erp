<?php require_once('../auth.php'); ?>
<script type="text/javascript">
  $(document).ready(function(){
      $("#ddno").change(function(){
        var ddno = $(this).val();
        if (ddno != "") {
          $.ajax({
            url:"get_purpose.php",
            data:{ddno:ddno},
            type:'GET',
            success:function(response) {
              var resp = $.trim(response);
              document.getElementById("ddpurpose").value = resp;
            }
          });
        }
        else {
          $("#ddpurpose").val("");
        }
      });
    });

</script>
<script type="text/javascript">
  $(document).ready(function(){
    $("#ddexprsn").change(function(){  
    var ddexprsn = $("#ddexprsn").val(); 
    if( ddexprsn != ''){
    $.ajax({
    url:"ddbenif.php",
    data:{ddexprsn:ddexprsn},
    type:'GET',
    success:function(hulk){
    var pd = $.trim(hulk);
    $("#ddbenificiary").html(pd);
    }
    });
    }
    else {
    $("#ddbenificiary").html('<option value="">Select Expense Reason</option>');
    }
    });
  });
</script>
<?php
  if (isset($_GET['bimpid'])) {
  $bimpid = $_GET['bimpid'];
  $paidamt = round($_GET['paidamt']);
  $dtlsqr = mysqli_query($con, "SELECT x.*,y.* FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND x.`id`='$bimpid' AND y.`status`='1'");
  $fthimps = mysqli_fetch_object($dtlsqr);

$bnkifsc = mysqli_query($con, "SELECT x.*,y.`lname`, z.`id` AS `orgid`, z.`organisation` FROM `fin_bank` x, `fin_location` y, `prj_organisation` z WHERE x.`location`=y.`id` AND x.`orgname`=z.`id` AND x.`id`='1'");
$fthbifsc = mysqli_fetch_object($bnkifsc);
  }
?>
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">DD Assign</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">DD No.</label>
        <select class="form-control" name="ddno" id="ddno">
          <option value="">-- Select DD No. --</option>
          <?php
          $tdatel= date('Y-m-d');
            if (isset($_GET['bimpid'])) {
              /*$orgdd = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE '$tdatel' < `ddexpr_date` AND `scndstg_apv`='2' AND `finaldd_status`='1' AND `status`='1' AND `orgns_dd`='$fthimps->orgnstn_id' AND `dd_bnkifsc`='$fthbifsc->ifsc' AND `dd_amt`='$paidamt' ORDER BY `id` DESC");*/
              $orgdd = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `status`='1' AND `orgns_dd`='$fthimps->orgnstn_id' AND `dd_amt`='$paidamt' ORDER BY `id` DESC");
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
        <input type="text" class="form-control" name="ddpurpose" id="ddpurpose" value="" readonly>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Expense Reasons</label>
        <select class="form-control" name="ddexprsn" id="ddexprsn">
          <option value=''>--select expense reason--</option>
            <?php 
              $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1' AND lnkwith!='Indivisual'");
               while ($fthbms = mysqli_fetch_object($getbmsqr)) { 
                echo "<option value='".$fthbms->id."'>".$fthbms->subtypenm."</option>";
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
        <select class="form-control" name="ddbenificiary" id="ddbenificiary">
        </select>
      </div>
    </div>
    <div class="col-lg-4">
      <label for="type">Message</label>
      <textarea class="form-control" name="ddmessage" id="ddmessage"></textarea>
    </div>
  </div>
  <div class="col-lg-12" id="rent_bind">
  </div>        
</div>