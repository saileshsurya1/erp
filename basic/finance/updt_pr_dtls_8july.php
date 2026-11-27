<?php include("../config.php"); ?>

<!-- Form Validation -->
<!-- <script type="text/javascript">
  $(document).ready(function(){
  
    $("#paysbmt").click(function() {
    
      var reqamt = $("#reqamt").val();
      var trans_reqamt = $("#trans_reqamt").val();
      var ins_reqamt = $("#ins_reqamt").val();

      // Checking for Blank Fields.

      if(reqamt =='') {
        $('#payreqfor').css("border","1px solid #D3D3D3");

        $('#reqamt').css("border","2px solid #ec1313");
        alert("Provide The Request Amount");
        $('#reqamt').focus();
        return false;
      }

      else if (trans_reqamt =='') {
        $('#reqamt').css("border","1px solid #D3D3D3");

        $('#trans_reqamt').css("border","2px solid #ec1313");
        alert("Provide The Transport Request Amount");
        $('#trans_reqamt').focus();
        return false;
      }

      else if (ins_reqamt =='') {
        $('#reqamt, #trans_reqamt').css("border","1px solid #D3D3D3");

        $('#ins_reqamt').css("border","2px solid #ec1313");
        alert("Provide The Inspection Request Amount");
        $('#ins_reqamt').focus();
        return false;
      }

      else {
        return true;
      }
    });
  });
</script> -->
<!-- End of Form Validation -->

<!-- Transportation Table Append -->
<script type="text/javascript">
  $(document).ready(function() {
    $("#add_tbl_row").click(function(e){ 
      $('#trns_tbl > tbody:nth-last-child(2)').append(
      '<tr>'// need to change closing tag to an opening `<tr>` tag.
      +'<td><select name="trns_rsn[]" id="trns_rsn" class="form-control" required><option value="">--- Select Reason ---</option><?php $trqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1'"); while ($fthtr = mysqli_fetch_object($trqr)) { ?><option value="<?php echo $fthtr->id; ?>"><?php echo $fthtr->subtypenm; ?></option><?php } ?></select></td>'
      +'<td><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control treq_ttl" name="trans_req[]" id="trans_req" placeholder="9999.99" autocomplete="off" required></div></td>'
      +'<td><button type="button" class="btn btn-danger btn-xs" id="rmv_row"><strong>X</strong></button></td>'
      +'</tr>');
    });

    $("#trns_tbl").on("click", "#rmv_row", function() {
      $(this).closest("tr").remove();

      // Transport Total Update
      var t_trns_amt = 0;
      $(".treq_ttl").each(function(){
        t_trns_amt += +$(this).val(); 
      });
      $("#ttl_trns_amt").val(t_trns_amt);

      // Final Amount Update
      var fnlttl_amt = 0;
      var prttl = $("#ttl_reqamt").val();
      var trttl = $("#ttl_trns_amt").val();
      fnlttl_amt = +prttl + +trttl;
      $("#final_req_amt").val((fnlttl_amt).toFixed(2));
    });
  });
</script>
<!-- End of Transportation Table Append -->

<script type="text/javascript">
  // function calculation(q) {
  //   var total_req_amt = 0;
  //   var reqamt = 0;
  //   var trnsamt = 0;
  //   var insamt = 0;

  //   reqamt = Number($("#reqamt"+q).val());
  //   trnsamt = Number($("#trans_reqamt"+q).val());
  //   insamt = Number($("#ins_reqamt"+q).val());

  //   total_req_amt = reqamt + trnsamt + insamt;
  //   $("#final_reqamt"+q).val(parseFloat(total_req_amt));

  //   finalReqSum();
  //   finalPaidSum();
  //   finalBalSum();
  // }
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $(".t_ttl").keyup(function(){
      var ttl_amt = 0;
      $(".t_ttl").each(function(){
        ttl_amt += Number($(this).val()); 
      });
      $("#ttl_reqamt").val(ttl_amt);
    });
  });

  // function finalPaidSum() {
  //   var ttl_paid = 0;
  //   $(".t_paid").each(function(){
  //     ttl_paid += Number($(this).val());
  //   });
  //   $("#ttl_paid_amt").val(ttl_paid);
  // }

  // function finalBalSum() {
  //   var ttl_bal = 0;
  //   $(".t_bal").each(function(){
  //     ttl_bal += Number($(this).val());
  //   });
  //   $("#ttl_balance").val(ttl_bal);
  // }
</script>

<script type="text/javascript">
    $(document).on("keyup", "input[type='text']", function() {
      var t_trns_amt = 0;
      $(".treq_ttl").each(function(){
        t_trns_amt += +$(this).val(); 
      });
      $("#ttl_trns_amt").val(t_trns_amt);
    });
</script>

<script type="text/javascript">
 $(document).on("keyup", "input[type='text']", function() {
    var fnlttl_amt = 0;

    var prttl = $("#ttl_reqamt").val();
    var trttl = $("#ttl_trns_amt").val();

    fnlttl_amt = +prttl + +trttl;
    $("#final_req_amt").val((fnlttl_amt).toFixed(2));
  });
</script>


<legend><h6><strong style="color: #2bc59b;">PR Details</strong></h6></legend>
<div class="table-responsive">
  <table class="table table-bordered table-responsive">
    <thead>
      <tr>
        <!-- <th>Sl. No.</th> -->
        <!-- <th>PR No.</th> -->
        <th>Sub Project</th>
        <th>BMS</th>
        <th>Alias Name</th>
        <th>PR Amount</th>
        <th>Request Amounts</th>
        <th>Paid</th>
        <th>Balance</th>
      </tr>
    </thead>

  <?php

    if(isset($_POST['prqid'])) // Fetch query 
    {
      $prqid = $_POST['prqid'];
      $prqr = mysqli_query($con,"SELECT * FROM `fin_payment_request_supplier_pr` WHERE `payreq_id`='$prqid'");
      $i = 1;
      $alltotal = 0;
      while ($fthpr = mysqli_fetch_object($prqr)) { 
  ?>

    <tbody>
      <tr>
        <!-- <td><?php //echo $i; ?></td> -->
        <td style="display: none;">
          <?php echo $fthpr->sreqnum ?>
          <input type="hidden" class="form-control" name="sreqnum[]" id="sreqnum<?php echo $i; ?>" value="<?php echo $fthpr->sreqnum; ?>" readonly>
        </td>
        <!-- <td>
          <?php //echo $fthpr->prnum; ?>
          <input type="hidden" class="form-control" name="prnum[]" id="prnum<?php //echo $i; ?>" value="<?php //echo $fthpr->prnum; ?>" readonly>
        </td> -->
        <td>
          <?php echo $fthpr->subprj; ?>
          <input type="hidden" class="form-control" name="subprj[]" id="subprj<?php echo $i; ?>" value="<?php echo $fthpr->subprj; ?>" readonly>
        </td>
        <td>
          <?php echo $fthpr->bmsnm; ?>
          <input type="hidden" class="form-control" name="bmsnm[]" id="bmsnm<?php echo $i; ?>" value="<?php echo $fthpr ->bmsnm; ?>" readonly>
        </td>
        <td>
          <?php echo $fthpr->alias_name; ?>
          <input type="hidden" class="form-control" name="alias_name[]" id="alias_name<?php echo $i; ?>" value="<?php echo $fthpr ->alias_name; ?>" readonly>
          ?> 
        </td>
        <td>
          <?php echo "&#8377; ".$fthpr->pramt; ?>
          <input type="hidden" class="form-control" name="pramt[]" id="pramt<?php echo $i; ?>" value="<?php echo $fthpr->pramt; ?>" readonly>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control t_ttl" name="reqamt[]" id="reqamt<?php echo $i; ?>" value="<?php echo $fthpr->reqamt; ?>" onkeyup="calculation(<?php echo $i; ?>)" autocomplete="off" required>
          </div>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control t_paid" name="paid_amt[]" id="paid_amt<?php echo $i; ?>" value="<?php echo $fthpr->paid_amt; ?>" value="0" readonly>
          </div>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control t_bal" name="remain_bal[]" id="remain_bal<?php echo $i; ?>" value="<?php echo $fthpr->remain_bal; ?>" value="0" readonly>
          </div>
        </td>
      </tr>
    </tbody>
    <?php $i++; } } ?>
    <?php
      $prq_id = $_POST['prqid'];
      $totalqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier` WHERE `payreq_id`='$prq_id'");
      $fthttls = mysqli_fetch_object($totalqr);
    ?>
    <tbody>
      <tr>
        <th colspan="4">Total</th>
        <td>
          <?php echo "&#8377; ".$fthttls->total_pramt; ?>
          <input type="hidden" class="form-control" name="total_pramt" id="total_pramt" value="<?php echo $fthttls->total_pramt; ?>" readonly>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="ttl_reqamt" id="ttl_reqamt" value="<?php echo $fthttls->ttl_reqamt ?>" readonly>
          </div>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="ttl_paid_amt" id="ttl_paid_amt" value="<?php echo $fthttls->ttl_paid_amt ?>" readonly>
          </div>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="ttl_balance" id="ttl_balance" value="<?php echo $fthttls->ttl_balance ?>" readonly>
          </div>
        </td>
      </tr>
    </tbody>
  </table>
</div>

<div class="row">
  <div class="col-lg-7 col-md-8 col-sm-8">
    <legend><h6><strong style="color: #2bc59b;">Transportation Details</strong></h6></legend>
    <div class="table-responsive">
      <table class="table table-bordered table-responsive" id="trns_tbl">
        <thead>
          <tr>
            <th>Transportation Reason</th>
            <th>Request Amount</th>
            <th>Action</th>
          </tr>
        </thead>

      <?php
        $preqid = $_POST['prqid'];
        $splrid = $fthttls->id;
        $trqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier_transport` WHERE `payreq_id`='$preqid' AND `splr_req_id`='$splrid'");
        $x = 1;
        while ($gettrns = mysqli_fetch_object($trqr)) {
      ?>
        <tbody>
          <tr>
            <td style="display: none;">
              <input type="text" name="st_req" id="st_req" value="<?php echo $gettrns->streqnum; ?>" readonly>
            </td>
            <td>
              <select class="form-control" name="trns_rsn[]" id="trns_rsn">
              <?php
                $rsnid = $gettrns->trns_rsn;
                $rsnqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`='$rsnid'");
                $fthrsn = mysqli_fetch_object($rsnqr);
                echo "<option value='".$fthrsn->id."'>".$fthrsn->subtypenm."</option>";
              ?>
                <option value="">--- Select Reason ---</option>
              <?php
                $trnsqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1'");
                while ($fthtrns = mysqli_fetch_object($trnsqr)) {
                  echo "<option value='".$fthtrns->id."'>".$fthtrns->subtypenm."</option>";
                }
              ?>
              </select>
            </td>
            <td>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control treq_ttl" name="trans_req[]" id="trans_req" value="<?php echo $gettrns->trans_req; ?>" placeholder="9999.99" autocomplete="off">
              </div>
            </td>
            <td>
            <?php if ($x == 1) { ?>
              <button type="button" class="btn btn-primary btn-xs" id="add_tbl_row"><strong>+</strong></button>
            <?php } else { ?>
              <button type="button" class="btn btn-danger btn-xs" id="rmv_row"><strong>x</strong></button>
            <?php } ?>
            </td>
          </tr>

          <tr class="input_fields_wrap">
            
          </tr>
        </tbody>
      <?php $x++; } ?>
        <tbody>
          <tr>
            <th>Total Transportation Amount</th>
            <td colspan="2">
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control" name="ttl_trns_amt" id="ttl_trns_amt" value="<?php echo $fthttls->ttl_trns_amt ?>" placeholder="9999.99" autocomplete="off" readonly>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
  <div class="col-lg-5 col-md-4 col-sm-4">
    <legend><h6><strong style="color: #2bc59b;">Final Amount</strong></h6></legend>
    <div class="form-group">
      <label for="final_req_amt">Final Request Amount</label>
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
        <input type="text" class="form-control" name="final_req_amt" id="final_req_amt" value="<?php echo $fthttls->final_req_amt ?>" placeholder="9999.99" autocomplete="off" readonly>
      </div>
    </div>
  </div>
</div>