<?php include("../../../config.php"); ?>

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
<script type="text/javascript">
  $(document).ready(function(){
  
    $("#paysbmt").click(function() {
    
      var reqamt = $(".t_ttl").val();
      var balance = $('.t_bal').val();
      var trnsprtamt = $('#trnsprtamt').val();
      var inspcamt = $('#inspcamt').val();
      var trans_transport = $('#trans_req').val();
      var trans_inspection = $('#trans_inspection').val();
      var previous_request = $('#previous_request').val();
      var requiredbalance = Number(balance)+Number(previous_request);
      // Checking for Blank Fields.
      if(reqamt =='') {
        $('#payreqfor').css("border","1px solid #D3D3D3");
        $('#reqamt').css("border","2px solid #ec1313");
        alert("Provide The Request Amount");
        $('#reqamt').focus();
        return false;
      }else if(reqamt =='' && Number(reqamt) > Number(requiredbalance) ){
        $('#payreqfor').css("border","1px solid #D3D3D3");
        $('.t_ttl').css("border","2px solid #ec1313");
        alert("Request Amount Should Be Less Than Or Equal To Balance");
        $('.t_ttl').focus();
        return false;
      }else if(Number(trans_transport) > Number(trnsprtamt)){
        $('#trans_req').css("border","2px solid #ec1313");
        alert("Transport Amount Should be Less Than Or Equal To Transport fees");
        $('.t_ttl').focus();
        return false;
      }else if(Number(trans_inspection) > Number(inspcamt)){
        $('#payreqfor').css("border","1px solid #D3D3D3");
        $('.t_ttl').css("border","2px solid #ec1313");
        alert("Request Amount Should be Less Than Or Equal To Inspection fees");
        $('.t_ttl').focus();
        return false;
      }else{
        return true;
      }
    });
  });
</script>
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
      $("#final_req_amt1").val((fnlttl_amt).toFixed(2));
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
    $("#final_req_amt1").val((fnlttl_amt).toFixed(2));
  });
</script>

<!-- po details-->
<legend><h6><strong style="color: #2bc59b;">PO Details</strong></h6></legend>
<div class="table-responsive">
  <table class="table table-bordered table-responsive">
    <thead>
      <tr>
        <th>Sl. No.</th>
        <th>PO No.</th>
        <th>Project</th>
        <th>PO Amount</th>
        <th>Request Amounts</th>
        <th>Paid</th>
        <th>Inprocess Amount</th>
        <th>Balance</th>
      </tr>
    </thead>
  <?php
      $requestdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier` WHERE `payreq_id`='".$_POST['prqid']."'");
      $fthttls = mysqli_fetch_object($requestdetails);
      $po_nm = $fthttls->po_num;
      $po_details = mysqli_query($con,"SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$po_nm'");
      $i = 1;
      $alltotal = 0;
      while($pr_ftch= mysqli_fetch_object($po_details)) {
        $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$pr_ftch->prj_id'");
        $fthpnm = mysqli_fetch_object($gtpnm);
        $inprocessamount = mysqli_query($con, "SELECT SUM(final_req_amt) as sum_pay FROM fin_payment_request_supplier where po_num = '".$po_nm."'");
        $processamt = mysqli_fetch_object($inprocessamount);
        $paidamount = mysqli_query($con, "SELECT SUM(pr_paid_amnt) as paid_sum FROM fin_payment_entry_supplier where ponum = '".$po_nm."'");
        $paidamt = mysqli_fetch_object($paidamount);
  ?>
    <tbody>
      <tr>
        <td><?php echo $i; ?></td>
        <td>
          <?php echo $po_nm; ?>
          <input type="hidden" class="form-control" name="ponum[]" id="prnum<?php echo $i; ?>" value="<?php echo $po_nm; ?>" readonly>
        </td>
        <td>
          <?php 
          echo $fthpnm->pname;
          ?>    
        </td>
        <td>
          <?php
          echo $pr_ftch->total_sum_all;
          ?>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" id="final_req_amt1" value="<?php echo $fthttls->final_req_amt ?>" placeholder="9999.99" autocomplete="off" readonly>
        </td>
        <td>
          <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" value="<?php if($paidamt->paid_sum == ''){ echo '0.00';}else{ echo $paidamt->paid_sum;} ?>" readonly>
          </div>
        </td>
        <td>
          <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" value="<?php echo $processamt->sum_pay - $paidamt->paid_sum; ?>" readonly>
          </div>
        </td>
         <td>
          <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="balance"  id="balance" value="<?php echo $pr_ftch->total_sum_all-$processamt->sum_pay; ?>" readonly>
        </div>  
        </td>
      </tr>
    </tbody>
    <?php $i++; unset($sum_ttl); }  ?>
  </table>
</div>
<!-- po details end -->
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
        <th>InProcess Amounts</th>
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
      $inprocessamount = mysqli_query($con, "SELECT SUM(reqamt) as process_amt FROM fin_payment_request_supplier_pr where prnum = '".$fthpr->prnum."' and po_num = '".$po_nm."'");
        $processamt = mysqli_fetch_object($inprocessamount);
        $paidamount = mysqli_query($con, "SELECT SUM(paid_amt) as paid_sum FROM fin_payment_request_supplier_pr where prnum = '".$fthpr->prnum."' and po_num = '".$po_nm."'");
        $paidamt = mysqli_fetch_object($paidamount); 
  ?>

    <tbody>
      <tr>
        <td><?php echo $i; ?></td>
        <td style="display: none;">
          <?php echo $fthpr->sreqnum ?>
          <input type="hidden" class="form-control" name="sreqnum[]" id="sreqnum<?php echo $i; ?>" value="<?php echo $fthpr->sreqnum; ?>" readonly>
        </td>
        <td>
          <?php echo $fthpr->subprj; ?>
          <input type="hidden" class="form-control" name="subprj[]" id="subprj<?php echo $i; ?>" value="<?php echo $fthpr->subprj; ?>" readonly>
        </td>
        <td>
          <?php echo $fthpr->bmsnm; ?>
          <input type="hidden" class="form-control" name="bmsnm[]" id="bmsnm<?php echo $i; ?>" value="<?php echo $fthpr->bmsnm; ?>" readonly>
        </td>
        <td>
          <?php
            $bms_qry = mysqli_query($con,"SELECT y.`alias_name` FROM `prj_sub_bms` y WHERE  y.`sub_bms`='$fthpr->bmsnm' AND  y.`sproject_id`='$fthpr->subprjid'");
            $bms_ftch = mysqli_fetch_object($bms_qry);
            if(!empty($bms_ftch->alias_name)){echo $bms_ftch->alias_name;}else{echo "Not Available"; }
          ?>
          <input type="hidden" class="form-control" name="alias_name[]" id="alias_name<?php echo $i; ?>" value="<?php echo $bms_ftch ->alias_name; ?>" readonly> 
        </td>
        <td>
          <?php echo "&#8377; ".$fthpr->pramt; ?>
          <input type="hidden" class="form-control" name="pramt[]" id="pramt<?php echo $i; ?>" value="<?php echo $fthpr->pramt; ?>" readonly>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="hidden" id="previous_request" name="previous_request" value="<?php echo $fthpr->reqamt; ?>">
            <input type="text" class="form-control t_ttl" name="reqamt[]" id="reqamt<?php echo $i; ?>" value="<?php echo $fthpr->reqamt; ?>" autocomplete="off" required>
            <?php /* old code 
            <input type="text" class="form-control t_ttl" name="reqamt[]" id="reqamt<?php echo $i; ?>" value="<?php echo $fthpr->reqamt; ?>" onkeyup="calculation(<?php echo $i; ?>)" autocomplete="off" required>
            <?php */?>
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
<?php /*?>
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
<?php */?>
<div class="row">
  <div class="col-lg-12 col-md-12 col-sm-12">
    <legend><h6><strong style="color: #2bc59b;">Others Details</strong></h6></legend>
    <div class="table-responsive">
      <table class="table table-bordered table-responsive" id="trns_tbl">
        <thead>
          <tr>
            <th>Reason</th>
            <th>Actual Amount</th>
            <th>Request Amount</th>
            <th>Inprocess Amount</th>
            <th>Paid Amount</th>
            <th>Balance Amount</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <select class="form-control" name="trns_rsn[]" id="trns_rsn">
                <?php
                  $trnsqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' AND `id` = '41'");
                  while ($fthtrns = mysqli_fetch_object($trnsqr)) {
                    echo "<option value='".$fthtrns->id."'>".$fthtrns->subtypenm."</option>";
                  }
                ?>
              </select>
            </td>
            <?php
                $preqid = $_POST['prqid'];
                $splrid = $fthttls->id;
                $po_details1 = mysqli_query($con,"SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$po_nm'");
                $getpo = mysqli_fetch_object($po_details1);
                $transport_rate = $getpo->transport_total;
                $inspection_rate = $getpo->inspection_total;
                $trqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier_transport` WHERE `payreq_id`='$preqid' AND `splr_req_id`='$splrid' AND `trns_rsn` = '41' AND `po_num`='$po_nm'");
                $x = 1;
                $gettrns = mysqli_fetch_object($trqr);
                $inprocesstransportamount = mysqli_query($con, "SELECT SUM(trans_req) as sum_inprocess FROM fin_payment_request_supplier_transport where po_num = '".$po_nm."' AND trns_rsn = '41'");
                $processtranamt = mysqli_fetch_object($inprocesstransportamount);
                $paidtransportamount = mysqli_query($con, "SELECT SUM(trans_paid_amount) as sum_paid FROM fin_payment_request_supplier_transport where po_num = '".$po_nm."' AND trns_rsn = '41'");
                $paidtranamt = mysqli_fetch_object($paidtransportamount);
                $inprocessinspectionamount = mysqli_query($con, "SELECT SUM(trans_req) as sum_inprocess FROM fin_payment_request_supplier_transport where po_num = '".$po_nm."' AND trns_rsn = '98'");
                $processinspecamt = mysqli_fetch_object($inprocessinspectionamount);
                $paidinspectionamount = mysqli_query($con, "SELECT SUM(trans_paid_amount) as sum_paid FROM fin_payment_request_supplier_transport where po_num = '".$po_nm."' AND trns_rsn = '98'");
                $paidinspectamt = mysqli_fetch_object($paidinspectionamount);
                $trabalance = $transport_rate - $processtranamt->sum_inprocess; 
                $inspecbalance = $inspection_rate - $processinspecamt->sum_inprocess;
                
              ?>
            <td>&#x20B9;<?php echo $transport_rate;?></td>
            <td>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control treq_ttl" name="trans_req[]" id="trans_req" value="<?php echo $gettrns->trans_req; ?>" placeholder="9999.99" autocomplete="off">
              </div>
            </td>
            <td> &#x20B9;<?php echo number_format((float)$processtranamt->sum_inprocess, 2, '.', ''); ?></td>
            <td>&#x20B9;<?php echo number_format((float)$paidtranamt->sum_paid, 2, '.', ''); ?></td>
            <td>
              &#x20B9;<?php echo number_format((float)$trabalance, 2, '.', ''); ?>
              <input type="hidden" class="form-control" name="" id="trans_balance" value="<?php echo $trabalance; ?>">
            </td>
          </tr>
          <tr class="input_fields_wrap">
            
          </tr>
        </tbody>
        <tbody>
          <tr>
            <td>
              <select class="form-control" name="trns_rsn[]" id="trns_rsn">
                <?php
                  $trnsqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' AND `id` = '98'");
                  while ($fthtrns = mysqli_fetch_object($trnsqr)) {
                    echo "<option value='".$fthtrns->id."'>".$fthtrns->subtypenm."</option>";
                  }
                ?>
              </select>
            </td>
            <?php
                $preqid = $_POST['prqid'];
                $splrid = $fthttls->id;
                $trqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier_transport` WHERE `payreq_id`='$preqid' AND `splr_req_id`='$splrid' AND `trns_rsn` = '98'");
                $x = 1;
                $gettrns = mysqli_fetch_object($trqr);
              ?>
            <td> &#x20B9;<?php echo $inspection_rate;?></td>
            <td>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control treq_ttl" name="trans_req[]" id="trans_inspection" placeholder="9999.99" autocomplete="off" value="<?php echo $gettrns->trans_req; ?>">
              </div>
            </td>
            <td> &#x20B9;<?php echo number_format((float)$processinspecamt->sum_inprocess, 2, '.', ''); ?></td>
            <td>&#x20B9;<?php echo number_format((float)$paidinspectamt->sum_paid, 2, '.', ''); ?></td>
            <td>
              &#x20B9;<?php echo number_format((float)$inspecbalance, 2, '.', ''); ?>
              <input type="hidden" class="form-control" name="" id="trans_balance" value="<?php echo $inspecbalance; ?>">
            </td>
          </tr>
          <tr class="input_fields_wrap">
            
          </tr>
        </tbody>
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
</div>
<div class="row">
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