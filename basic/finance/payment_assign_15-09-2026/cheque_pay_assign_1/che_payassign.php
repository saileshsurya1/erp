<?php 
include("../../../config.php");
// Ensure the required variable is set
if (!isset($_GET['request_num'])) {
  echo "<p style='color: red;'>Error: Payment Request number is missing.</p>";
  exit;
}else{
    $request_no = mysqli_real_escape_string($con, $_GET['request_num']);
}
$chequedetails = mysqli_query($con, "SELECT y.*,y.id FROM `chq_rqentry` y WHERE y.status = '1' AND y.chquniqnm = '".$request_no."' ORDER BY y.id DESC");
$chequerecord = mysqli_fetch_object($chequedetails);
?>
<script>
    function chequenochanges(value) {
        console.log("Selected Cheque ID:", value);
        $.ajax({
            url: "cheque_pay_assign/ajax_cheque_details.php",  // Corrected URL format
            type: "POST",
            data: { cheque_id: value },  // Corrected parameter name
            dataType: "json",
            success: function (response) {
                console.log(response);  // Debugging in the console
                
                // if (response.status === "success") {
                //     // Populate form fields with returned data
                //     $("#chqpurpose").val(response.purpose);
                //     $("#chqclient").val(response.client);
                //     $("#issuedate").val(response.issuedate);
                //     $("#chqrqamnt").val(response.amount);
                //     $("#party_other_nm").val(response.party_name);
                // } else {
                //     alert("Error: " + response.message);
                // }
            },
            error: function () {
                alert("Failed to fetch data");
            }
        });
    }

</script>
<div class="row" style="margin-top: 20px;">
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Cheque Assign Details</h4></center>
    <div class="col-lg-12">
        <div class="col-lg-3">
          <div class="form-group">
            <label for="org_id">Cheque No</label>
            <select class="form-control" name="chqno" id="chqno" onchange="chequenochanges(this.value)">
                <option value="">-- Select Cheque No. --</option>
              <?php
                $entrydetails = "SELECT x.chqno,x.id as entryid FROM `chqissueentry` x WHERE x.status = '1' AND x.reqno = '".$chequerecord->id."' AND NOT EXISTS ( SELECT 1 FROM `fin_payment_entry` p WHERE p.preqnum = x.chqno ) ORDER BY x.id DESC";
                $entryrecord = mysqli_query($con,$entrydetails);
                while ($exf = mysqli_fetch_object($entryrecord))
                {
                  echo '<option value="'. $exf->entryid . '">' . $exf->chqno .'</option>';
                }
              ?>
            </select>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="orga_name">Organization Name</label>
            <select class="form-control" name="e_organization_name" id="e_organization" readonly>
              <?php
                    $sql1 = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE id='$fthex->prj_org_id'");
                    $fthorg = mysqli_fetch_object($sql1);
                    echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
              ?>
            </select>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="form-group">
            <label for="org_id">Purpose</label>
            <input type="text" class="form-control" name="chqpurpose" id="chqpurpose" value="" readonly>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="form-group">
            <label for="org_id">Client</label>
            <input type="text" class="form-control" name="chqclient" id="chqclient" value="" readonly>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="form-group">
            <label for="sub_prjct">Issue Date</label>
            <input type="text" class="form-control" name="issuedate" id="issuedate" value="" readonly>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="form-group">
            <label for="bmsnm">chqrqamnt</label>
            <input type="text" class="form-control" name="chqrqamnt" id="chqrqamnt" value="" readonly>
          </div>
        </div> 
        <div class="col-lg-3">
          <div class="form-group">
            <label for="bmsnm">party Name</label>
            <input type="text" class="form-control" name="party_other_nm" id="party_other_nm" value="" readonly>
          </div>
        </div> 
        <div class="col-lg-3">
          <div class="form-group">
            <label for="org_id">Total Amount</label>
            <input type="text" class="form-control" id="all_total" name="expns_total_amt" value="<?php echo $fthex->total_amount;?>" readonly>
          </div>
        </div>
    </div>  
    
    <div class="col-lg-12">
        <div class="col-lg-4">
          <label for="type">Message</label>
          <textarea class="form-control" name="chqmessage" id="chqmessage"></textarea>
        </div>
      </div>
</div>