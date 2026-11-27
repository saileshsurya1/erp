<?php require_once('../auth.php'); ?>
<script type="text/javascript">
  $(document).ready(function(){
      $("#chqno").change(function(){
        var chqno = $(this).val();
        if (chqno != "") {
          $.ajax({
            url:"get_purpose.php",
            data:{chqno:chqno},
            type:'GET',
            success:function(response) {
              var resp = $.trim(response);
              document.getElementById("chqpurpose").value = resp;
            }
          });
        }
        else {
          $("#chqpurpose").val("");
        }
      });


      $("#chqno").change(function(){
        var chqno = $(this).val();
        if (chqno != "") {
          $.ajax({
            url:"get_client.php",
            data:{chqno:chqno},
            type:'GET',
            success:function(response) {
              var resp = $.trim(response);
                $("#chqclient").html(resp);
            }
          });
        }
        else {
          $("#chqclient").val("");
        }
      });

    });

</script>
<?php
  if (isset($_GET['bimpid'])) {
  $bimpid = $_GET['bimpid'];
  $bankaccdi = $_GET['bankaccdi'];
  $paidamt = $_GET['paidamt'];
  $dtlsqr = mysqli_query($con, "SELECT x.*,y.* FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND x.`id`='$bimpid' AND y.`status`='1'");
  $fthimps = mysqli_fetch_object($dtlsqr);

$bnkacc = mysqli_query($con, "SELECT bnkname FROM `fin_bankaccount` WHERE id='$bankaccdi'");
$fthbacc = mysqli_fetch_object($bnkacc);
  }
?>
<div class="row" style="margin-top: 20px;">
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Cheque Assign</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Cheque No.</label>
        <select class="form-control" name="chqno" id="chqno">
          <option value="">-- Select Cheque No. --</option>
          <?php
          $tdatel= date('Y-m-d');
            if (isset($_GET['bimpid'])) {
              $orgdd = mysqli_query($con, "SELECT * FROM `chqissueentry` WHERE '$tdatel' BETWEEN `validfrom` AND `validupto` AND `approvestatus`='0' AND `status`='1' AND `organisation`='$fthimps->orgnstn_id' AND `issuebank`='$fthbacc->bnkname' AND `amount`='$paidamt'");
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
        <input type="text" class="form-control" name="chqpurpose" id="chqpurpose" value="" readonly>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Client</label>
        <select class="form-control" name="chqclient" id="chqclient">
          <option value=''>--Select Client--</option>
            
        </select>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <label for="type">Message</label>
      <textarea class="form-control" name="chqmessage" id="chqmessage"></textarea>
    </div>
  </div>
  <div class="col-lg-12" id="rent_bind">
  </div>        
</div>