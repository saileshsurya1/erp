<?php include("../config.php"); ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- Form Validation -->
<script type="text/javascript">
  /*$(document).ready(function(){
    $("#paysbmt").click(function() {
      var reqamt = $("#reqamt").val();
      // Checking for Blank Fields.
      if(reqamt =='') {
        $('#payreqfor').css("border","1px solid #D3D3D3");
        $('#reqamt').css("border","2px solid #ec1313");
        alert("Provide The Request Amount");
        $('#reqamt').focus();
        return false;
      }else {
        return true;
      }
    });
  });*/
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
    });
  });
</script>
<!-- End of Transportation Table Append -->

<!-- <script type="text/javascript">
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

  //   // finalReqSum();
  //   // finalPaidSum();
  //   // finalBalSum();
  // }
</script> -->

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

<!-- po details-->
<?php /* commented by gayatri temporary  dont remove
<legend><h6><strong style="color: #2bc59b;">PR Amount Details</strong></h6></legend>
<div class="table-responsive">
  <table class="table table-bordered table-responsive">
    <thead>
      <tr>
        <th>PO Amount</th>
        <th>Used Amount</th>
         <th>Balance</th>
        <th>Request Amount</th>
      </tr>
    </thead>

  <?php
    if(isset($_POST['ponm'])) { 
      $po_nm = $_POST['ponm'];
      $prqry = mysqli_query($con,"SELECT x.*,y.* FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$po_nm' group by `po_no`");
      $i = 1;
      $alltotal = 0;
      while($prftch= mysqli_fetch_object($prqry)) {
  ?>
    <tbody>
      <tr>
        <td>
          <?php echo "&#8377; ".$prftch->total_sum_all; ?>
        </td>
        <td>
          
        </td>
        <td>
          
        </td>
        <td>
          
        </td>
      </tr>
    </tbody>
    <?php $i++; unset($sum_ttl); } } ?>
  </table>
</div>
<?php */?>
<!-- pr details-->
<legend><h6><strong style="color: #2bc59b;">PR Details</strong></h6></legend>
<div class="table-responsive">
  <table class="table table-bordered table-responsive">
    <thead>
      <tr>
        <!-- <th>Sl. No.</th>
        <th>PR No.</th> -->
        <th>Sub Project</th>
        <th>BMS</th>
        <th>Alias Name</th>
        <th>PR Amount</th>
        <th>Paid</th>
        <th>Balance</th>
        <th>Request Amounts</th>
      </tr>
      <!-- <tr style="text-align: center;">
        <th>Amount</th>
        <th>Transport</th>
        <th>Inspection</th>
        <th>Total</th>
      </tr> -->
    </thead>

  <?php
    if(isset($_POST['ponm'])) { 
      $po_nm = $_POST['ponm'];
      $pr_qry = mysqli_query($con,"SELECT DISTINCT(x.`pr_no`)as pr FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$po_nm' ");
      $i = 1;
      $alltotal = 0;
      while($pr_ftch= mysqli_fetch_object($pr_qry)) {
  ?>

    <tbody>
      <tr>
        <?php /*?>
        <td><?php echo $i; ?></td>
        <td>
          <?php echo $pr_ftch->pr; ?>
        </td>
        <?php */?>
        <input type="hidden" class="form-control" name="prnum[]" id="prnum<?php echo $i; ?>" value="<?php echo $pr_ftch->pr; ?>" readonly>
        <td>
          <?php 
            $sub_qry = mysqli_query($con,"SELECT y.`spname`,y.`id` as sprojid FROM `prj_subproject` y, `prj_requisition` x WHERE x.`sp_id`= y.`id` AND x.`reqno`='$pr_ftch->pr'"); 
            $spftch = mysqli_fetch_object($sub_qry);
            echo $spftch->spname;
          ?>
          <input type="hidden" class="form-control" name="subprj[]" id="subprj<?php echo $i; ?>" value="<?php echo $spftch->spname; ?>">
          <input type="hidden" class="form-control" name="subprjid[]" id="subprjid<?php echo $i; ?>" value="<?php echo $spftch->sprojid; ?>">
        </td>
        <td>
          <?php
            $bms_qry = mysqli_query($con,"SELECT y.`sub_bms` FROM `prj_sub_bms` y, `prj_requisition` x WHERE x.`sub_work`=y.`id` AND x.`reqno`='$pr_ftch->pr'");
            $bms_ftch = mysqli_fetch_object($bms_qry);
            echo $bms_ftch->sub_bms;
          ?>
          <input type="hidden" class="form-control" name="bmsnm[]" id="bmsnm<?php echo $i; ?>" value="<?php echo $bms_ftch ->sub_bms; ?>" readonly>
        </td>
        <td>
          <?php
            $bms_qry = mysqli_query($con,"SELECT y.`alias_name` FROM `prj_sub_bms` y WHERE  y.`sub_bms`='$bms_ftch->sub_bms' AND  y.`sproject_id`='$spftch->sprojid'");
            $bms_ftch = mysqli_fetch_object($bms_qry);
            if(!empty($bms_ftch->alias_name)){echo $bms_ftch->alias_name;}else{echo "Not Available"; };
          ?>
          <input type="hidden" class="form-control" name="alias_name[]" id="alias_name<?php echo $i; ?>" value="<?php echo $bms_ftch ->alias_name; ?>" readonly> 
        </td>
        <td>
          <?php 
            $mtrl = mysqli_query($con,"SELECT x.* FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$po_nm'AND x.`pr_no`='$pr_ftch->pr'");


            while($mtrl_ftch = mysqli_fetch_object($mtrl)){

              $mtrl_id = $mtrl_ftch->material_id;

              $ttl = mysqli_query($con,"SELECT y.* FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y,`prj_po_order` z WHERE x.`unique_id`=y.`unique_id` AND z.`unique_id`=x.`unique_id` AND z.`po_no`='$po_nm' AND y.`matid`='$mtrl_id' AND x.`pr_no`= '$pr_ftch->pr'");

              $ttl_ftch = mysqli_fetch_object($ttl);

              $q_ty = $mtrl_ftch->qty;
              $r_te =$ttl_ftch->rate;
              $gst = $ttl_ftch->gst_rate;
              $total = $q_ty * $r_te;
              $gst_v = $total * ($gst/100);
              $sum_ttl[] = $total + $gst_v;
            }

            $alltotal += array_sum($sum_ttl);
            echo "&#8377; ".array_sum($sum_ttl);
          ?>
          <input type="hidden" class="form-control" name="pramt[]" id="pramt<?php echo $i; ?>" value="<?php echo array_sum($sum_ttl); ?>" readonly>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control t_paid" name="paid_amt[]" id="paid_amt<?php echo $i; ?>" value="0" readonly>
          </div>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control t_bal" name="remain_bal[]" id="remain_bal<?php echo $i; ?>" readonly>
          </div>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="number" class="form-control t_ttl" name="reqamt[]" id="reqamt<?php echo $i; ?>" autocomplete="off" required step="0.1">
          </div>
        </td>
      </tr>
    </tbody>
    <?php $i++; unset($sum_ttl); } } ?>
    <tbody>
      <tr>
        <th colspan="3">Total</th>
        <td>
          <?php echo "&#8377; ".$alltotal; ?>
          <input type="hidden" class="form-control" name="total_pramt" id="total_pramt" value="<?php echo $alltotal; ?>" readonly>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="ttl_paid_amt" id="ttl_paid_amt" readonly>
          </div>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="ttl_balance" id="ttl_balance" readonly>
          </div>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="ttl_reqamt" id="ttl_reqamt" value=""  readonly>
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
        <tbody>
          <tr>
            <td>
              <select class="form-control" name="trns_rsn[]" id="trns_rsn">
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
                <input type="text" class="form-control treq_ttl" name="trans_req[]" id="trans_req" placeholder="9999.99" autocomplete="off">
              </div>
            </td>
            <td><button type="button" class="btn btn-primary btn-xs" id="add_tbl_row"><strong>+</strong></button></td>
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
                <input type="text" class="form-control ttl_trns_amt" name="ttl_trns_amt" id="ttl_trns_amt" value="<?php if(isset($_GET['prid'])) { echo $srow->ttl_trns_amt; } ?>" placeholder="9999.99"  autocomplete="off" readonly>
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
        <input type="text" class="form-control" name="final_req_amt" id="final_req_amt" value="<?php if(isset($_GET['prid'])) { echo $srow->final_req_amt; } ?>" placeholder="9999.99" autocomplete="off" readonly>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-lg-12">
    <div class="form-group">
      <label for="reqmsg" style="color: #d78b01;">Message</label>
      <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"></textarea>
    </div>
  </div>
</div>