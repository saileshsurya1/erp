<?php include("../../../config.php"); ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- <?php include("payment_includes/validationfunction.php"); ?> -->
<style>
.field_mandatory{
  color:red;
}
  </style>
<!-- Form Validation -->
<script type="text/javascript">
  $(document).ready(function(){
    $("#paysbmt").click(function() {
      //var reqamt = $(".t_ttl").val();
      var reqamt = document.getElementsByName('reqamt[]');
      var balance = $('#balance').val();
      var trnsprtamt = $('#trnsprtamt').val();
      var inspcamt = $('#inspcamt').val();
      var trans_transport = $('#trans_req').val();
      var trans_inspection = $('#trans_inspection').val();
      var reqmsg = $('#reqmsg').val();
      var finalrequest = $('#final_req_amt').val();
     for (i = 1; i <= reqamt.length; i++) {
          if ($("#reqamt"+i).val()== '') {
          $("#reqamt"+i).css("border","2px solid #D3D3D3");
          $("#msgida"+i).html("! Provide The Request Amount");
          $("#errorreqa"+i).show().delay(6000).fadeOut();
          $('#reqmsga'+i).focus();
          return false;
        //   alert("Provide The Request Amount");
        //   reqamt[i].focus(); 
          return false;
        }
      }
      // Checking for Blank Fields.
      /*if(reqamt =='') {
        $('#payreqfor').css("border","1px solid #D3D3D3");
        $('#reqamt').css("border","2px solid #ec1313");
        alert("Provide The Request Amount");
        $('#reqamt').focus();
        return false;
      }else if(Number(reqamt) > Number(balance) ){
        $('#payreqfor').css("border","1px solid #D3D3D3");
        $('.t_ttl').css("border","2px solid #ec1313");
        alert("Request Amount Should Be Less Than Or Equal To Balance");
        $('.t_ttl').focus();
        return false;
      }else*/ 
      if(Number(trans_transport) > Number(trnsprtamt)){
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
      }else if(Number(finalrequest) > Number(balance) ){
        $('#final_req_amt').css("border","2px solid #ec1313");
        alert("Final Request Amount Should Be Less Than Or Equal To Balance");
        $('#final_req_amt').focus();
        return false;
      }else if(reqmsg =='') {
        $('#reqmsg').css("border","2px solid #D3D3D3");
        $("#msgid").html("! Please Provide Message");
        $("#errorreq").show().delay(6000).fadeOut();
        $('#reqmsg').focus();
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
    $("#final_req_amt1").val((fnlttl_amt).toFixed(2));
  });
</script>
<script type="text/javascript">
  function getrequestvalue(id){
    var request = $("#reqamt"+id).val();
    var balance = $("#remain_bal"+id).val();
    if(Number(request) > Number(balance)) {
      $("#reqamt"+id).val("");
      alert("Request Amount Should be less or equal to balance amount");
      $("#reqamt"+id).css("border","1px solid #ec1313");
      $("#reqamt"+id).focus();
    }
  }
  function gettransvalue($value){
    var transbalance = $value;
    var trans_transport = $('#trans_req').val();
    if(Number(trans_transport) > Number(transbalance)) {
      $("#trans_req").val("");
      alert("Request Amount Should be less or equal to balance amount");
      $("#trans_req").css("border","1px solid #ec1313");
      $("#trans_req").focus();
    }
  }
  function getinspectionvalue($value){
    var inspectbalance = $value;
    var trans_inspection = $('#trans_inspection').val();
    if(Number(trans_inspection) > Number(inspectbalance)) {
      $("#trans_inspection").val("");
      alert("Request Amount Should be less or equal to balance amount");
      $("#trans_inspection").css("border","1px solid #ec1313");
      $("#trans_inspection").focus();
    }
  }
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
    if(isset($_POST['ponm'])) { 
      $po_nm = $_POST['ponm'];
      $po_details = mysqli_query($con,"SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$po_nm'");
      $i = 1;
      $alltotal = 0;
      while($pr_ftch= mysqli_fetch_object($po_details)) {
        $getprojectdtls = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$pr_ftch->prj_id'");
        $fetchprojectdetails = mysqli_fetch_object($getprojectdtls);
        $inprocessamount = mysqli_query($con, "SELECT SUM(final_req_amt) as sum_pay FROM fin_payment_request_supplier where po_num = '".$po_nm."' AND `status` != '6'");
        $processamt = mysqli_fetch_object($inprocessamount);
        $paidamount = mysqli_query($con, "SELECT SUM(pr_paid_amnt) as paid_sum FROM fin_payment_entry_supplier where ponum = '".$po_nm."'");
        $paidamt = mysqli_fetch_object($paidamount);
        if($pr_ftch->currency == '' || $pr_ftch->currency == 'INR'){
            $currency =  'Rs';
        }else if($pr_ftch->currency == 'USD'){
          $currency =  '$';
        }else if($pr_ftch->currency == 'EURO'){
          $currency = '€';
        }else if($pr_ftch->currency == 'GBP'){
          $currency = '£';
        }else if($pr_ftch->currency == 'CNY'){
          $currency = '¥';
        }
  ?>
    <tbody>
      <tr>
        <td><?php echo $i; ?></td>
        <td>
          <?php echo $_POST['ponm']; ?>
          <input type="hidden" class="form-control" name="ponum[]" id="prnum<?php echo $i; ?>" value="<?php echo $_POST['ponm']; ?>" readonly>
        </td>
        <td>
          <?php 
          echo $fetchprojectdetails->pname;
          ?>    
        </td>
        <td>
          <?php
          echo $pr_ftch->total_sum_all;
          ?>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><?php echo $currency;?></span>
            <input type="text" class="form-control" id="final_req_amt1" value="<?php if(isset($_GET['prid'])) { echo $srow->final_req_amt; } ?>" placeholder="9999.99" autocomplete="off" readonly>
          </div>
        </td>
        <td>
          <div class="input-group">
          <span class="input-group-addon"><?php echo $currency;?></span></span>
          <input type="text" class="form-control" value="<?php echo $paidamt->paid_sum; ?>" readonly>
          </div>
        </td>
        <td>
          <div class="input-group">
          <span class="input-group-addon"><?php echo $currency;?></span></span>
          <input type="text" class="form-control" value="<?php echo $processamt->sum_pay;?>" readonly>
          </div>
        </td>
         <td>
          <div class="input-group">
          <span class="input-group-addon"><?php echo $currency;?></span></span>
          <?php $balanceamount = $pr_ftch->total_sum_all-$processamt->sum_pay;?>
          <input type="text" class="form-control" name="balance"  id="balance" value="<?php echo number_format((float)$balanceamount, 2, '.', ''); ?>" readonly>
        </div>  
        </td>
      </tr>
    </tbody>
    <?php $i++; unset($sum_ttl); } } ?>
  </table>
</div>
<!-- po details end -->
<legend><h6><strong style="color: #2bc59b;">PR Details</strong></h6></legend>
<div class="table-responsive">
  <table class="table table-bordered table-responsive">
    <thead>
      <tr>
        <th>Sl. No.</th>
        <th>PR No.</th>
        <th>Sub Project</th>
        <th>BMS</th>
        <th>Alias Name</th>
        <th>PR Amount</th>
        <th>Request Amounts</th>
        <th>Process Amounts</th>
        <th>Paid</th>
        <th>Balance</th>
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
        $inprocessamount = mysqli_query($con, "SELECT SUM(reqamt) as process_amt FROM fin_payment_request_supplier_pr where prnum = '".$pr_ftch->pr."' and po_num = '".$po_nm."' AND `status` != '6'");
        $processamt = mysqli_fetch_object($inprocessamount);
        $paidamount = mysqli_query($con, "SELECT SUM(paid_amt) as paid_sum FROM fin_payment_request_supplier_pr where prnum = '".$pr_ftch->pr."' and po_num = '".$po_nm."' AND `status` != '6'");
        $paidamt = mysqli_fetch_object($paidamount);
  ?>

    <tbody>
      <tr>
        <td><?php echo $i; ?></td>
        <td>
          <?php echo $pr_ftch->pr; ?>
          <input type="hidden" class="form-control" name="prnum[]" id="prnum<?php echo $i; ?>" value="<?php echo $pr_ftch->pr; ?>" readonly>
        </td>
        <td>
          <?php 
            $sub_qry = mysqli_query($con,"SELECT y.`spname` FROM `prj_subproject` y, `prj_requisition` x WHERE x.`sp_id`= y.`id` AND x.`reqno`='$pr_ftch->pr'"); 
            $spftch = mysqli_fetch_object($sub_qry);
            echo $spftch->spname;
          ?>
          <input type="hidden" class="form-control" name="subprj[]" id="subprj<?php echo $i; ?>" value="<?php echo $spftch->spname; ?>" readonly>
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
          if($spftch->sprojid ==''){
            $sub_projectid = mysqli_query($con,"SELECT y.`id` FROM `prj_subproject` y WHERE  y.`spname`='$spftch->spname'"); 
            $spftchd = mysqli_fetch_object($sub_projectid);
            $bms_qry = mysqli_query($con,"SELECT y.`alias_name` FROM `prj_sub_bms` y WHERE  y.`sub_bms`='$bms_ftch->sub_bms' AND  y.`sproject_id`='$spftchd->id'");
            $bms_ftch = mysqli_fetch_object($bms_qry);
            if(!empty($bms_ftch->alias_name)){echo $bms_ftch->alias_name;}else{echo "Not Available"; };
          }elseif($spftch->sprojid !=''){
            $bms_qry = mysqli_query($con,"SELECT y.`alias_name` FROM `prj_sub_bms` y WHERE  y.`sub_bms`='$bms_ftch->sub_bms' AND  y.`sproject_id`='$spftch->sprojid'");
            $bms_ftch = mysqli_fetch_object($bms_qry);
            if(!empty($bms_ftch->alias_name)){echo $bms_ftch->alias_name;}else{echo "Not Available"; };
          }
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
            //echo "&#8377; ".array_sum($sum_ttl);
            $prindamt = array_sum($sum_ttl);
            echo number_format((float)$prindamt, 2, '.', '');
          ?>
          <input type="hidden" class="form-control" name="pramt[]" id="pramt<?php echo $i; ?>" value="<?php echo array_sum($sum_ttl); ?>" readonly>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control t_ttl" name="reqamt[]" id="reqamt<?php echo $i; ?>" autocomplete="off"  onblur="getrequestvalue('<?php echo $i; ?>')" onkeypress="return isNumber(event)">
          </div>
          <div class="col-md-12" id="errorreqa<?php echo $i; ?>" style="display:none;" align="center">
         <strong style="color:red;font-size: 12px;" id="msgida<?php echo $i; ?>"></strong>
         </div>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control t_paid" name="process_amt[]" id="process_amt<?php echo $i; ?>" value="<?php echo $processamt->process_amt;?>" readonly>
          </div>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control t_paid" name="paid_amt[]" id="paid_amt<?php echo $i; ?>" value="<?php echo $paidamt->paid_sum;  ?>" readonly>
          </div>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <?php $prbalance = array_sum($sum_ttl)-$processamt->process_amt; ?>
            <input type="text" class="form-control t_bal" name="remain_bal[]" id="remain_bal<?php echo $i; ?>" readonly value="<?php echo number_format((float)$prbalance, 2, '.', ''); ?>">
          </div>
        </td>
      </tr>
    </tbody>
    <?php $i++; unset($sum_ttl); } } ?>
    <tbody>
      <tr>
        <th colspan="5">Total</th>
        <td>
          <?php echo "&#8377; ".number_format((float)$alltotal, 2, '.', '');?>
          <input type="hidden" class="form-control" name="total_pramt" id="total_pramt" value="<?php echo $alltotal; ?>" readonly>
        </td>
        <td>
          <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" class="form-control" name="ttl_reqamt" id="ttl_reqamt" value=""  readonly>
          </div>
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
      </tr>
    </tbody>
  </table>
</div>
<?php /*
hide for temporary basis .it will open when po transport section
<div class="row">
  <div class="col-lg-7 col-md-8 col-sm-8">
    <legend><h6><strong style="color: #2bc59b;">Others Details</strong></h6></legend>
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
*/?>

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
                $po_nm = $_POST['ponm'];
                $po_details1 = mysqli_query($con,"SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$po_nm'");
                $i = 1;
                $alltotal = 0;
                while($pr_ftch1= mysqli_fetch_object($po_details1)) {
                  $transport_rate = $pr_ftch1->transport_total;
                  $inspection_rate = $pr_ftch1->inspection_total;
                  $inprocesstransportamount = mysqli_query($con, "SELECT SUM(trans_req) as sum_inprocess FROM fin_payment_request_supplier_transport where po_num = '".$po_nm."' AND trns_rsn = '41' AND status !='6'");
                  $processtranamt = mysqli_fetch_object($inprocesstransportamount);
                  $paidtransportamount = mysqli_query($con, "SELECT SUM(trans_paid_amount) as sum_paid FROM fin_payment_request_supplier_transport where po_num = '".$po_nm."' AND trns_rsn = '41' AND status !='6'");
                  $paidtranamt = mysqli_fetch_object($paidtransportamount);
                  $inprocessinspectionamount = mysqli_query($con, "SELECT SUM(trans_req) as sum_inprocess FROM fin_payment_request_supplier_transport where po_num = '".$po_nm."' AND trns_rsn = '98' AND status !='6'");
                  $processinspecamt = mysqli_fetch_object($inprocessinspectionamount);
                  $paidinspectionamount = mysqli_query($con, "SELECT SUM(trans_paid_amount) as sum_paid FROM fin_payment_request_supplier_transport where po_num = '".$po_nm."' AND trns_rsn = '98' AND status !='6'");
                  $paidinspectamt = mysqli_fetch_object($paidinspectionamount);
                  $trabalance = $transport_rate - $processtranamt->sum_inprocess; 
                  $inspecbalance = $inspection_rate - $processinspecamt->sum_inprocess; 
                }
            ?>
            <td>
              <div class="input-group">
                 &#x20B9;<?php echo $transport_rate; ?>
              </div>
            </td>
            <td>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" class="form-control treq_ttl" name="trans_req[]" id="trans_req" placeholder="9999.99" autocomplete="off" <?php if($transport_rate == "0.00"){?> readonly <?php }?> onblur="gettransvalue('<?php echo $trabalance; ?>')">
              </div>
            </td>
            <td >
              <div class="input-group">
                 &#x20B9;<?php echo number_format((float)$processtranamt->sum_inprocess, 2, '.', ''); ?>
              </div>
            </td>
            <td>
              <div class="input-group">
                &#x20B9;<?php echo number_format((float)$paidtranamt->sum_paid, 2, '.', ''); ?>
              </div>
            </td>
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
            <td>
              <div class="input-group">
                 &#x20B9;<?php echo $inspection_rate; ?>
              </div>
            </td>
            <td>
              <div class="input-group">
                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                <input type="text" class="form-control treq_ttl" name="trans_req[]" id="trans_inspection" placeholder="9999.99" autocomplete="off" <?php if($inspection_rate == "0.00"){?> readonly <?php }?> onblur="getinspectionvalue('<?php echo $inspecbalance; ?>')">
              </div>
            </td>
            <td >
              <div class="input-group">
                 &#x20B9;<?php echo number_format((float)$processinspecamt->sum_inprocess, 2, '.', ''); ?>
              </div>
            </td>
            <td>
                &#x20B9;<?php echo number_format((float)$paidinspectamt->sum_paid, 2, '.', ''); ?>
            </td>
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
                <input type="text" class="form-control ttl_trns_amt" name="ttl_trns_amt" id="ttl_trns_amt" value="<?php if(isset($_GET['prid'])) { echo $srow->ttl_trns_amt; } ?>" placeholder="9999.99"  autocomplete="off" readonly>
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
        <input type="text" class="form-control" name="final_req_amt" id="final_req_amt" value="<?php if(isset($_GET['prid'])) { echo $srow->final_req_amt; } ?>" placeholder="9999.99" autocomplete="off" readonly>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="form-group">
      <h6><strong style="color: #2bc59b;" for="reqmsg">Message <span style="color:red">*</span></strong></h6>
      <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"></textarea>
    </div>
     <div class="col-md-12" id="errorreq" style="display:none;" align="center">
     <strong style="color:red;font-size: 12px;" id="msgid"></strong>
     </div>
  </div>
</div>