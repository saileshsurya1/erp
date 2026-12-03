<?php include("../../../config.php"); ?>
<?php include("operator_validation_ajax.php"); ?>

<title>Operator Payment : Suryam Group</title>

<div class="row">
  <div class="col-lg-12">
    <div class="well well-sm text-center" id="setmsg" style="background-color:#6fb4e0; color:#fff; display:none"></div>
  </div>
</div>

  <form method="post" id="frm">

    <div class="row" style="margin-top: 10px;">

      <center><h5 style="text-decoration: underline; font-weight: bold; color: #37909e;">Operator Payment Details</h5></center>

      <div class="col-lg-12">

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

          <div class="form-group">

            <label for="orgnm">Organisation Name</label>

            <select class="form-control select2" name="orgnm" id="orgnm">
              <option value="">--Select Organisation--</option>
              <?php
              // 11-10-2026 start by sailesh
              $sql = "SELECT p.id,p.organisation FROM prj_organisation p WHERE p.status='1' ";
              // 11-10-2026 end by sailesh
              $gtpnm = mysqli_query($con, $sql);

              while($fthpnm = mysqli_fetch_object($gtpnm)){
                echo "<option value='$fthpnm->id' data-org='$fthpnm->ptype_org'> $fthpnm->organisation </option>";
              }?>
            </select>
            <input type="hidden" value="" name="orgn_id" id="orgn_id">
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 mb-2" id="errorprjctnm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="prjctnmmsg">Please select Organisation Name</strong>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

          <div class="form-group">

            <label for="prjnm">Project Name</label>

            <select class="form-control select2" name="prjnm" id="prjnm">
              <option value="">--Select Project--</option>
              <?php
              // 11-10-2026 start by sailesh
              $sql = "SELECT p.id,p.pname,p.ptype_org FROM prj_project p WHERE p.status='1' AND p.id IN (SELECT projectid FROM prj_optr_rate WHERE status = '1' AND aprvstatus = '2' UNION SELECT projectid FROM fin_individual_operator_rate WHERE aprvstatus = '1' AND is_renew = '1') GROUP BY p.id";
              // 11-10-2026 end by sailesh
              $gtpnm = mysqli_query($con, $sql);

              while($fthpnm = mysqli_fetch_object($gtpnm)){
                echo "<option value='$fthpnm->id' data-org='$fthpnm->ptype_org'> $fthpnm->pname </option>";
              }?>
            </select>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 mb-2" id="errorprjctnm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="prjctnmmsg">Please select Project Name</strong>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="sub project name">Sub Project</label>
            <select class="form-control select2" name="subprjnm" id="subprjnm">
              <option value="">--Select Subproject--</option>
            </select>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 mb-2" id="errorsprjctnm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="sprjctnmmsg">Please select Sub Project Name</strong>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="statename">State</label>
            <select class="form-control select2" name="selstate" id="selstate">
              <option value="">--Select State--</option>
            </select>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 mb-2" id="errorstnm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="stmsg">Please select State Name</strong>
          </div>
        </div>


      </div>

      <div class="col-lg-12">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="dist">District</label>
            <select class="form-control select2" name="seldistrict" id="seldistrict">
              <option value="">--Select District--</option>
            </select>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6 mb-2" id="errordistnm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="distmsg">Please select District Name</strong>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="block">Block</label>
            <select class="form-control select2" name="selblock" id="selblock">
              <option value="">--Select Block--</option>
            </select>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="errorblknm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="blkmsg">Please select Block Name</strong>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="gp">GP</label>
            <select class="form-control select2" name="selgp" id="selgp">
              <option value="">--Select GP--</option>
            </select>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="errorgpnm" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="gpmsg">Please select Grampanchayat Name</strong>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="operator_name">Select Operator</label>
            <select  class="form-control select2" name="operator_name" id="operator_name">
              <option value="">--Select Operator--</option>

            </select>
          </div>
        </div>

        <!-- 11-10-2026 start by sailesh -->

      </div>

      <div class="col-lg-12">

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="year">Select Year</label>
            <select  class="form-control select2" name="year" id="year">
              <option value="">--Select Year--</option>
              <?php
              $currentYear = date('Y');
              for ($y = $currentYear; $y >= 2015; $y--) {
                echo "<option value='$y'>$y</option>";
              }
              ?>
            </select>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="erryear" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="err_year">Please Select Year</strong>
          </div>
        </div>
        
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="payment_req_month">Select Payment Month</label>
            <select  class="form-control select2" name="payment_req_month" id="payment_req_month">
              <option value="">--Select Month--</option>
              <?php
              $currentMonth = date('n');
              $monthsArr = [
                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
              ];
              for ($i = 1; $i < $currentMonth; $i++) {
                $monthVal = str_pad($i, 2, '0', STR_PAD_LEFT);
                echo "<option value='$monthVal'>{$monthsArr[$i]}</option>";
              }
              ?>
            </select>
          </div>
        </div>

        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="payment_for_month">Payment Request For Month</label>
            <input type="text" name="payment_for_month" id="payment_for_month" class="form-control"  readonly /> <br />
            <input type="hidden" name="from_date" id="from_date" value="" />
            <input type="hidden" name="to_date" id="to_date" value="" />
          </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="textnoofmonth">No of Month Request</label>
            <input type="text" name="textnoofmonth" id="textnoofmonth" class="form-control" pattern="[0-9]+" onKeyPress="if(this.value.length==2) return false;" oninput="this.value=this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');" value="1" readonly/> <br/>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="errmsg" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="err_msg">Please Enter No of Months</strong>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="errmsgs" style="display:none; color:red;font-size: 12px;">
          </div>
        </div> 

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="optr_msg">Message</label>
            <textarea class="form-control" name="optr_msg" id="optr_msg" rows="3" required placeholder="Operator Payment Message"></textarea>
          </div>
          <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="optr_err_msg" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="err_optr_msg">Please Enter a Message</strong>
          </div>
        </div>
        
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2 text-center" id="optr_table_msg" style="display:none;">
        <strong style="color:red;font-size: 12px;" id="err_table_msg">Please Select any Operator</strong>
      </div>
      <div class="col-lg-12" id="optr_tbl_data">

        <div class="table-responsive">

          <table class="table table-bordered table-condensed table-striped" style="margin-bottom:0px;">
            <thead>
              <tr class="bg-primary">
                <th class="text-center" style="vertical-align:middle;">Slno</th>
                <th class="text-center" style="vertical-align:middle;"><input type="checkbox" id='allchkbtn' value="All" checked> All </th>
                <th class="text-center" style="vertical-align:middle;">Contact No</th>
                <th class="text-center" style="vertical-align:middle;">A/C Holder Name</th>
                <th class="text-center" style="vertical-align:middle;">Relationship</th>
                <th class="text-center" style="vertical-align:middle;">Bank Name</th> 
                <th class="text-center" style="vertical-align:middle;">A/C No</th>
                <th class="text-center" style="vertical-align:middle;">IFSC Code</th>
                <th class="text-center" style="vertical-align:middle;">Base Rate</th>
                <th class="text-center" style="vertical-align:middle;">Total Paid Amount</th>
                <th class="text-center" style="vertical-align:middle;">In-Progress Amount</th>
                <th class="text-center" style="vertical-align:middle;">Balance for Selected Month</th>
                <th class="text-center" style="vertical-align:middle;">Payment Type</th>
                <th class="text-center" style="vertical-align:middle;">Requested Amount</th>
              </tr>
            </thead>
            <tbody id="tbodydata"></tbody>
          </table>

        </div>

      </div>

    </div>

  </form>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Paid Breakdown Modal -->
  <div class="modal fade" id="paidBreakdownModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header bg-primary" style="color:#fff;">
          <h4 class="modal-title" style="display:inline-block;"><i class="fa fa-money"></i> Operator Total Paid Breakdown</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff; opacity:1;"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-body" id="paidModalBody">
          <div class="text-center p-4"><i class="fa fa-spinner fa-spin fa-2x"></i><p>Loading records...</p></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- In-Progress Breakdown Modal -->
  <div class="modal fade" id="inProgressBreakdownModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header bg-warning" style="color:#000;">
          <h4 class="modal-title" style="display:inline-block;"><i class="fa fa-clock-o"></i> Operator In-Progress Payment Details</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#000; opacity:1;"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-body" id="inProgressModalBody">
          <div class="text-center p-4"><i class="fa fa-spinner fa-spin fa-2x"></i><p>Loading records...</p></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

<script>
var monthsMap = {
  1: 'January', 2: 'February', 3: 'March', 4: 'April',
  5: 'May', 6: 'June', 7: 'July', 8: 'August',
  9: 'September', 10: 'October', 11: 'November', 12: 'December'
};

function updateMonthOptions() {
  var selectedYear = parseInt($('#year').val(), 10);
  var now = new Date();
  var currentYear = now.getFullYear();
  var currentMonth = now.getMonth() + 1; // 1-12

  var monthSelect = $('#payment_req_month');
  var prevVal = monthSelect.val();
  monthSelect.empty().append('<option value="">--Select Month--</option>');

  if (isNaN(selectedYear) || !selectedYear) {
    monthSelect.trigger('change.select2');
    updateDateRange();
    return;
  }

  var maxMonth = 12;
  if (selectedYear === currentYear) {
    maxMonth = currentMonth - 1; // Previous months of same year
  } else if (selectedYear > currentYear) {
    maxMonth = 0;
  }

  for (var m = 1; m <= maxMonth; m++) {
    var mPad = (m < 10 ? '0' : '') + m;
    var selected = (prevVal === mPad) ? 'selected' : '';
    monthSelect.append('<option value="' + mPad + '" ' + selected + '>' + monthsMap[m] + '</option>');
  }
  monthSelect.trigger('change.select2');
  updateDateRange();
}

function updateDateRange() {
  var y = $('#year').val();
  var m = $('#payment_req_month').val();

  if (y !== '' && m !== '') {
    var mInt = parseInt(m, 10);
    var yInt = parseInt(y, 10);
    var monthName = monthsMap[mInt] || m;
    $('#payment_for_month').val(monthName + ' - ' + y);

    var fDate = y + '-' + m + '-01';
    var lastDay = new Date(yInt, mInt, 0).getDate();
    var lastDayPad = (lastDay < 10 ? '0' : '') + lastDay;
    var tDate = y + '-' + m + '-' + lastDayPad;

    $('#from_date').val(fDate);
    $('#to_date').val(tDate);
  } else {
    $('#payment_for_month').val('');
    $('#from_date').val('');
    $('#to_date').val('');
  }
}

function fetchOperatorDetails() {
  var project_id  = $('#prjnm').val();
  var subp_id     = $('#subprjnm').val();
  var state_id    = $('#selstate').val();
  var district_id = $('#seldistrict').val();
  var block_id    = $('#selblock').val();
  var gramp_id    = $('#selgp').val();
  var operator_id = $('#operator_name').val();
  var year        = $('#year').val();
  var month       = $('#payment_req_month').val();
  var from_date   = $('#from_date').val();
  var to_date     = $('#to_date').val();
  var noofmonth   = $('#textnoofmonth').val() || 1;

  if (project_id != "" && subp_id != "" && state_id != "" && district_id != "" && block_id != "" && gramp_id != "" && operator_id != "" && year != "" && month != "") {
    $.ajax({
      url: "<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
      type: 'GET',
      data: {
        project_id: project_id,
        subp_id: subp_id,
        state_id: state_id,
        district_id: district_id,
        block_id: block_id,
        gramp_id: gramp_id,
        operator_id: operator_id,
        year: year,
        payment_req_month: month,
        noofmonth: noofmonth,
        from_date: from_date,
        to_date: to_date
      },
      success: function(response) {
        $("#optr_tbl_data").show();
        var resp = $.trim(response);
        $("#tbodydata").html(resp);
        updateTotalAmount();
      }
    });
  } else {
    $('#tbodydata').empty();
    $("#optr_tbl_data").hide();
    $('#nettotamount').val('0.00');
  }
}

$(document).ready(function() {
  $('.select2').select2();
  $("#optr_tbl_data").hide();

  // Organisation change
  $("#orgnm").change(function(){
    var orgType = $(this).find(':selected').data('org');
    if (orgType) {
      $('#orgn_id').val(orgType);
    }
  });

  // Project change
  $("#prjnm").change(function(){
    var orgType = $(this).find(':selected').data('org');
    if (orgType) {
      $('#orgn_id').val(orgType);
    }
    $('#tbodydata').empty();
    $("#optr_tbl_data").hide();
    $('#subprjnm,#selstate,#seldistrict,#selblock,#selgp,#operator_name').empty();
    $('#subprjnm').append('<option value=""> --Select Subproject-- </option>').trigger('change.select2');
    $('#selstate').append('<option value=""> --Select State-- </option>').trigger('change.select2');
    $('#seldistrict').append('<option value=""> --Select District-- </option>').trigger('change.select2');
    $('#selblock').append('<option value=""> --Select Block-- </option>').trigger('change.select2');
    $('#selgp').append('<option value=""> --Select GP-- </option>').trigger('change.select2');
    $('#operator_name').append('<option value=""> --Select Operator-- </option>').trigger('change.select2');

    if($("#prjnm").val() != ""){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
        type:'GET',
        data:{proj_id:$('#prjnm').val()},
        success:function(response){
          var resp = $.trim(response);
          $("#subprjnm").html(resp).trigger('change.select2');
        }
      });
    } else {
      $('#errorprjctnm').css('display','block');
    }
  });

  // Subproject change
  $("#subprjnm").change(function(){
    $("#optr_tbl_data").hide();
    $('#tbodydata').empty();
    $('#selstate,#seldistrict,#selblock,#selgp,#operator_name').empty();
    $('#selstate').append('<option value=""> --Select State-- </option>').trigger('change.select2');
    $('#seldistrict').append('<option value=""> --Select District-- </option>').trigger('change.select2');
    $('#selblock').append('<option value=""> --Select Block-- </option>').trigger('change.select2');
    $('#selgp').append('<option value=""> --Select GP-- </option>').trigger('change.select2');
    $('#operator_name').append('<option value=""> --Select Operator-- </option>').trigger('change.select2');

    if($("#subprjnm").val() != ""){
      var sp_id = $('#subprjnm').val();
      var p_id = $('#prjnm').val();
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
        type:'GET',
        data:{sp_id:sp_id, p_id:p_id},
        success:function(response){
          var resp = $.trim(response);
          $("#selstate").html(resp).trigger('change.select2');
        }
      });
    }
  });

  // State change
  $("#selstate").change(function(){
    $("#optr_tbl_data").hide();
    $('#tbodydata').empty();
    $('#seldistrict,#selblock,#selgp,#operator_name').empty();
    $('#seldistrict').append('<option value=""> --Select District-- </option>').trigger('change.select2');
    $('#selblock').append('<option value=""> --Select Block-- </option>').trigger('change.select2');
    $('#selgp').append('<option value=""> --Select GP-- </option>').trigger('change.select2');
    $('#operator_name').append('<option value=""> --Select Operator-- </option>').trigger('change.select2');

    var stid = $('#selstate').val();
    if(stid != ""){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
        type:'GET',
        data:{stid:stid},
        success:function(response){
          var resp = $.trim(response);
          $("#seldistrict").html(resp).trigger('change.select2');
        }
      });
    }
  });

  // District change
  $("#seldistrict").change(function(){
    $("#optr_tbl_data").hide();
    $('#tbodydata').empty();
    $('#selblock,#selgp,#operator_name').empty();
    $('#selblock').append('<option value=""> --Select Block-- </option>').trigger('change.select2');
    $('#selgp').append('<option value=""> --Select GP-- </option>').trigger('change.select2');
    $('#operator_name').append('<option value=""> --Select Operator-- </option>').trigger('change.select2');

    var sttid = $('#selstate').val();
    var distid = $('#seldistrict').val();
    if(sttid != "" && distid != ""){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
        type:'GET',
        data:{sttid:sttid, distid:distid},
        success:function(response){
          var resp = $.trim(response);
          $("#selblock").html(resp).trigger('change.select2');
        }
      });
    }
  });

  // Block change
  $("#selblock").change(function(){
    $("#optr_tbl_data").hide();
    $('#tbodydata').empty();
    $('#selgp,#operator_name').empty();
    $('#selgp').append('<option value=""> --Select GP-- </option>').trigger('change.select2');
    $('#operator_name').append('<option value=""> --Select Operator-- </option>').trigger('change.select2');

    var stt_id = $('#selstate').val();
    var dist_id = $('#seldistrict').val();
    var blkid = $('#selblock').val();
    if(stt_id != "" && dist_id != "" && blkid != ""){
      $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
        type:'GET',
        data:{stt_id:stt_id, dist_id:dist_id, blkid:blkid},
        success:function(response){
          var resp = $.trim(response);
          $("#selgp").html(resp).trigger('change.select2');
        }
      });
    }
  });

  // GP change -> Fetch Operators for GP
  $("#selgp").change(function(){
    $("#optr_tbl_data").hide();
    $('#tbodydata').empty();
    $('#operator_name').empty().append('<option value=""> --Select Operator-- </option>').trigger('change.select2');

    var gpid = $('#selgp').val();
    var p_id = $('#prjnm').val();
    var sp_id = $('#subprjnm').val();
    var st_id = $('#selstate').val();
    var dist_id = $('#seldistrict').val();
    var blk_id = $('#selblock').val();

    if(gpid != "" && p_id != "" && sp_id != ""){
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
        type: 'GET',
        data: {
          get_operators_for_gp: 1,
          gpid: gpid,
          p_id: p_id,
          sp_id: sp_id,
          st_id: st_id,
          dist_id: dist_id,
          blk_id: blk_id
        },
        success: function(response){
          var resp = $.trim(response);
          $("#operator_name").html(resp).trigger('change.select2');
        }
      });
    }
  });

  // Operator change
  $("#operator_name").change(function(){
    fetchOperatorDetails();
  });

  // Year change
  $("#year").change(function(){
    updateMonthOptions();
    fetchOperatorDetails();
  });

  // Month change
  $("#payment_req_month").change(function(){
    updateDateRange();
    fetchOperatorDetails();
  });

});

// Payment Type Change Handler
function onPaymentTypeChange(slid) {
  var pType = $('#payment_type' + slid).val();
  var monthBalance = parseFloat($('#month_balance' + slid).val()) || 0;
  var baseRate = parseFloat($('#permonthrate' + slid).val()) || 0;
  var advBalance = parseFloat($('#adv_balance' + slid).val()) || 0;
  var rqstAmtInput = $('#rqstamount' + slid);

  if (pType === 'Full') {
    rqstAmtInput.prop('readonly', true);
    rqstAmtInput.val(monthBalance.toFixed(2));
    $('#err_part_msg' + slid).text('');
  } else if (pType === 'Partial') {
    rqstAmtInput.prop('readonly', false);
    var curVal = parseFloat(rqstAmtInput.val()) || 0;
    if (curVal <= 0 || curVal > monthBalance) {
      rqstAmtInput.val(monthBalance.toFixed(2));
    }
    $('#err_part_msg' + slid).text('');
    rqstAmtInput.focus().select();
  } else if (pType === 'Advance') {
    rqstAmtInput.prop('readonly', false);
    var curVal = parseFloat(rqstAmtInput.val()) || 0;
    if (curVal <= 0) {
      var defVal = (monthBalance > 0) ? monthBalance : baseRate;
      rqstAmtInput.val(defVal.toFixed(2));
    }
    var entered = parseFloat(rqstAmtInput.val()) || 0;
    if (advBalance <= 0 || entered > advBalance) {
      $('#err_part_msg' + slid).text('Max Avl Balance: ' + advBalance.toFixed(2));
    } else {
      $('#err_part_msg' + slid).text('');
    }
    rqstAmtInput.focus().select();
  }

  updateTotalAmount();
}

// Advance Deduction Input Handler (placeholder for compatibility)
function onAdvanceDeductInput(slid) {
  updateTotalAmount();
}

// Partial / Advance Amount Input Handler
function onPartialAmountInput(slid) {
  var pType = $('#payment_type' + slid).val();
  var inputEl = $('#rqstamount' + slid);
  var rawVal = inputEl.val().replace(/[^0-9.]/g, '');
  var parts = rawVal.split('.');
  if (parts.length > 2) {
    rawVal = parts[0] + '.' + parts.slice(1).join('');
  }
  inputEl.val(rawVal);
  var entered = parseFloat(rawVal);

  if (pType === 'Partial') {
    var monthBalance = parseFloat($('#month_balance' + slid).val()) || 0;

    if (isNaN(entered) || entered <= 0) {
      $('#err_part_msg' + slid).text('Enter amount > 0');
    } else if (entered > monthBalance) {
      $('#err_part_msg' + slid).text('Max balance: ' + monthBalance.toFixed(2));
    } else {
      $('#err_part_msg' + slid).text('');
    }
  } else if (pType === 'Advance') {
    var advBalance = parseFloat($('#adv_balance' + slid).val()) || 0;

    if (isNaN(entered) || entered <= 0) {
      $('#err_part_msg' + slid).text('Enter amount > 0');
    } else if (advBalance <= 0 || entered > advBalance) {
      $('#err_part_msg' + slid).text('Max Avl Balance: ' + advBalance.toFixed(2));
    } else {
      $('#err_part_msg' + slid).text('');
    }
  } else {
    $('#err_part_msg' + slid).text('');
  }

  updateTotalAmount();
}

function showAdvanceCalculationModal(slid, reqAmount) {
  var opName = $('#optr_name' + slid).val() || '';
  var opId = $('#optrID' + slid).val() || '';
  var rateSource = $('#rate_source' + slid).val() || 'Rate';
  var fromDt = $('#rate_fromdate' + slid).val() || 'NA';
  var toDt = $('#rate_todate' + slid).val() || 'NA';
  var months = parseInt($('#assigned_months' + slid).val(), 10) || 0;
  var monthlyRate = parseFloat($('#permonthrate' + slid).val()) || 0;
  var totalPayable = parseFloat($('#adv_total_payable' + slid).val()) || 0;
  var totalPaid = parseFloat($('#total_paid_all' + slid).val()) || 0;
  var totalInp = parseFloat($('#total_inp_all' + slid).val()) || 0;
  var advBalance = parseFloat($('#adv_balance' + slid).val()) || 0;

  var reasonText = (months <= 0 || advBalance <= 0)
    ? 'No remaining contract balance available for Advance Payment.'
    : 'Requested Advance Amount exceeds the Remaining Assigned Balance.';

  var htmlContent =
    '<div style="text-align:left; font-size:13px;">' +
      '<p style="color:#c0392b; font-weight:bold; margin-bottom:10px;">' + reasonText + '</p>' +
      '<table class="table table-bordered table-condensed" style="margin-bottom:0; font-size:12px;">' +
        '<tr><th style="width:52%; background:#f7f7f7;">Operator</th><td><strong>' + opName + '</strong> (' + opId + ')</td></tr>' +
        '<tr><th style="background:#f7f7f7;">Rate Source</th><td>' + rateSource + '</td></tr>' +
        '<tr><th style="background:#f7f7f7;">Assigned Duration</th><td>' + fromDt + ' to ' + toDt + ' (<strong>' + months + ' Month(s)</strong>)</td></tr>' +
        '<tr><th style="background:#f7f7f7;">Monthly Rate</th><td>Rs. ' + monthlyRate.toFixed(2) + '</td></tr>' +
        '<tr><th style="background:#f7f7f7;">Total Payable (' + months + ' &times; ' + monthlyRate.toFixed(2) + ')</th><td><strong>Rs. ' + totalPayable.toFixed(2) + '</strong></td></tr>' +
        '<tr><th style="background:#f7f7f7;">Till Now Paid Amount</th><td class="text-success">Rs. ' + totalPaid.toFixed(2) + '</td></tr>' +
        '<tr><th style="background:#f7f7f7;">Till Now In-Process Amount</th><td class="text-warning">Rs. ' + totalInp.toFixed(2) + '</td></tr>' +
        '<tr><th style="background:#eef5ff;">Available Advance Balance</th><td style="background:#eef5ff; color:#2980b9; font-weight:bold;">Rs. ' + advBalance.toFixed(2) + '</td></tr>' +
        '<tr><th style="background:#fdecea;">Requested Advance Amount</th><td style="background:#fdecea; color:#c0392b; font-weight:bold;">Rs. ' + reqAmount.toFixed(2) + '</td></tr>' +
      '</table>' +
    '</div>';

  if (typeof Swal !== 'undefined') {
    Swal.fire({
      icon: 'error',
      title: 'Advance Request Blocked',
      html: htmlContent,
      confirmButtonText: 'OK',
      width: '560px'
    });
  } else if (typeof swal !== 'undefined') {
    swal({
      title: 'Advance Request Blocked',
      text: reasonText + '\nDuration: ' + fromDt + ' to ' + toDt + ' (' + months + ' months)\nMonthly Rate: Rs. ' + monthlyRate.toFixed(2) + '\nTotal Payable: Rs. ' + totalPayable.toFixed(2) + '\nPaid: Rs. ' + totalPaid.toFixed(2) + ' | In-Process: Rs. ' + totalInp.toFixed(2) + '\nAvailable Balance: Rs. ' + advBalance.toFixed(2) + '\nRequested: Rs. ' + reqAmount.toFixed(2),
      type: 'error'
    });
  } else {
    alert(reasonText + '\nAvailable Balance: Rs. ' + advBalance.toFixed(2) + ' | Requested: Rs. ' + reqAmount.toFixed(2));
  }
}

// Checkbox All Toggle
$(document).on('change', '#allchkbtn', function() {
  var isChecked = $(this).is(':checked');
  $('input[name="optrcode[]"]').prop('checked', isChecked);
  updateTotalAmount();
});

// Row Checkbox Toggle
function addOptrAmount(id) {
  updateTotalAmount();
}

// Update Total Net Amount
function updateTotalAmount() {
  var total = 0;
  $('input[name="optrcode[]"]:checked').each(function() {
    var slid = $(this).attr("data-id");
    var amt = parseFloat($('#rqstamount' + slid).val()) || 0;
    total += amt;
  });
  $('#nettotamount').val(total.toFixed(2));
}

// Modal View Functions
function viewPaidDetails(optrid) {
  if (!optrid) return;
  $('#paidModalBody').html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin fa-2x"></i><p>Loading records...</p></div>');
  $('#paidBreakdownModal').modal('show');
  $.ajax({
    url: "<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
    type: 'GET',
    data: {
      get_paid_modal_details: 1,
      optrid: optrid
    },
    success: function(resp) {
      $('#paidModalBody').html(resp);
    },
    error: function() {
      $('#paidModalBody').html('<div class="alert alert-danger">Failed to load paid breakdown.</div>');
    }
  });
}

function viewInProgressDetails(optrid) {
  if (!optrid) return;
  $('#inProgressModalBody').html('<div class="text-center p-4"><i class="fa fa-spinner fa-spin fa-2x"></i><p>Loading records...</p></div>');
  $('#inProgressBreakdownModal').modal('show');
  $.ajax({
    url: "<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/ajaxprojdetails.php",
    type: 'GET',
    data: {
      get_inprogress_modal_details: 1,
      optrid: optrid
    },
    success: function(resp) {
      $('#inProgressModalBody').html(resp);
    },
    error: function() {
      $('#inProgressModalBody').html('<div class="alert alert-danger">Failed to load in-progress details.</div>');
    }
  });
}

// Form Submit Code
$(document).off('click', '#paysbmt').on('click', '#paysbmt', function(e) {
  e.preventDefault();

  var optr_prjnm = $('#prjnm').val();
  if (optr_prjnm == '') {
    $('#prjnm').focus();
    $("#errorprjctnm").show().delay(8000).fadeOut();
    return false;
  }
  var optr_sprjnm = $('#subprjnm').val();
  if (optr_sprjnm == '') {
    $('#subprjnm').focus();
    $("#errorsprjctnm").show().delay(8000).fadeOut();
    return false;
  }
  var optr_state = $('#selstate').val();
  if (optr_state == '') {
    $('#selstate').focus();
    $("#errorstnm").show().delay(8000).fadeOut();
    return false;
  }
  var optr_dist = $('#seldistrict').val();
  if (optr_dist == '') {
    $('#seldistrict').focus();
    $("#errordistnm").show().delay(8000).fadeOut();
    return false;
  }
  var optr_blk = $('#selblock').val();
  if (optr_blk == '') {
    $('#selblock').focus();
    $("#errorblknm").show().delay(8000).fadeOut();
    return false;
  }
  var optr_gp = $('#selgp').val();
  if (optr_gp == '') {
    $('#selgp').focus();
    $("#errorgpnm").show().delay(8000).fadeOut();
    return false;
  }
  var optr_name = $('#operator_name').val();
  if (optr_name == '') {
    $('#operator_name').focus();
    alert('Please select Operator');
    return false;
  }
  var optr_year = $('#year').val();
  if (optr_year == '') {
    $('#year').focus();
    $("#erryear").show().delay(8000).fadeOut();
    return false;
  }
  var optr_month = $('#payment_req_month').val();
  if (optr_month == '') {
    $('#payment_req_month').focus();
    alert('Please select Payment Month');
    return false;
  }
  var optr_msgs = $('#optr_msg').val();
  if (optr_msgs == '') {
    $('#optr_msg').focus();
    $("#optr_err_msg").show().delay(8000).fadeOut();
    $('#optr_msg').css("border", "1px solid #ec1313");
    return false;
  } else {
    $('#optr_msg').css("border", "1px solid");
  }

  var count = $('input[name="optrcode[]"]:checked').length;
  if (count < 1) {
    $("#optr_table_msg").show().delay(8000).fadeOut();
    return false;
  }

  var hasValidationError = false;
  var opidlist = [];

  $('input[name="optrcode[]"]:checked').each(function() {
    var $this = $(this);
    var slno = $this.attr("data-id");
    var opid = $this.val();
    var opamnt = parseFloat($('#permonthrate' + slno).val()) || 0;
    var acntno = $('#optracntno' + slno).val();
    var pType = $('#payment_type' + slno).val() || 'Full';
    var advAdjusted = 0.00;
    var reqAmount = parseFloat($('#rqstamount' + slno).val()) || 0;
    var monthBalance = parseFloat($('#month_balance' + slno).val()) || 0;
    var advBalance = parseFloat($('#adv_balance' + slno).val()) || 0;

    if (isNaN(reqAmount) || reqAmount <= 0) {
      alert('Please enter a valid requested amount for Operator (' + opid + ')');
      $('#rqstamount' + slno).focus();
      hasValidationError = true;
      return false;
    }

    if (pType === 'Partial') {
      if (reqAmount > monthBalance) {
        alert('Partial amount (' + reqAmount.toFixed(2) + ') cannot exceed balance (' + monthBalance.toFixed(2) + ') for Operator (' + opid + ')');
        $('#rqstamount' + slno).focus();
        hasValidationError = true;
        return false;
      }
      var balAmount = Math.max(0, monthBalance - reqAmount);
    } else if (pType === 'Advance') {
      if (advBalance <= 0 || reqAmount > advBalance) {
        showAdvanceCalculationModal(slno, reqAmount);
        $('#rqstamount' + slno).focus();
        hasValidationError = true;
        return false;
      }
      var balAmount = Math.max(0, advBalance - reqAmount);
    } else {
      var balAmount = 0.00;
    }

    // Format: opid#opamnt#acntno#reqAmount#pType#advAdjusted#balAmount
    opidlist.push(opid + "#" + opamnt.toFixed(2) + "#" + acntno + "#" + reqAmount.toFixed(2) + "#" + pType + "#" + advAdjusted.toFixed(2) + "#" + balAmount.toFixed(2));
  });

  if (hasValidationError) {
    return false;
  }

  var rqstdate = $('#payreqdt').val();
  var rqstby = $('#reqby').val();
  var reqbyid = $('#reqbyid').val();
  var orgn_id = $('#orgn_id').val();
  var projectid = $('#prjnm').val();
  var subprojectid = $('#subprjnm').val();
  var states_id = $('#selstate').val();
  var districts_id = $('#seldistrict').val();
  var blocks_id = $('#selblock').val();
  var grmps_id = $('#selgp').val();
  var rqstamount = $('#nettotamount').val();
  var noofmonth = $('#textnoofmonth').val() || 1;
  var from_date = $('#from_date').val();
  var to_date = $('#to_date').val();
  var empcode = $('#empcode').val();
  var optr_msg = $('#optr_msg').val();
  var year = $('#year').val();
  var month = $('#payment_req_month').val();

  var btnval = "ADD";
  var edtid = "000";
  if ($('#paysbmt').val() != "ADD") {
    btnval = $('#paysbmt').val();
  }

  var final_data = {
    request_date: rqstdate,
    request_by: rqstby,
    reqbyid: reqbyid,
    emp_code: empcode,
    orgn_id: orgn_id,
    project_id: projectid,
    subproject_id: subprojectid,
    states_id: states_id,
    districts_id: districts_id,
    blocks_id: blocks_id,
    grmps_id: grmps_id,
    totmonth: noofmonth,
    year: year,
    payment_year: year,
    payment_month: month,
    from_date: from_date,
    to_date: to_date,
    request_amount: rqstamount,
    opids: opidlist,
    optr_msg: optr_msg,
    btnValue: btnval,
    eid: edtid
  };

  var strdata = JSON.stringify(final_data);
  $.ajax({
    type: "POST",
    url: "<?php echo SITE_URL; ?>/basic/finance/payment/operator_payment/submit_optr_data.php",
    data: {
      stringDatas: strdata
    },
    success: function(response) {
      if (response == 1) {
        alert('Data saved successfully.');
        document.location = '<?php echo SITE_URL; ?>/basic/finance/payment/mngmypayreq.php';
      } else {
        alert('Something Went Wrong. Try again ! ' + response);
        location.reload();
      }
      $("#frm").trigger("reset");
      $("#showForm").empty();
      $("#showForm").hide();
    }
  });
});
</script>