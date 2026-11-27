<?php include("../../../config.php"); ?>
<script>
// start 15-09-2026 sailesh
    $(document).ready(function () {
      $('#fdno').select2();
      $('#prjctnm_select').select2();
      $('#sbprjctnm_select').select2();
      $('#othres').select2();
    });
    $(document).on('change', '#prjctnm_select', function(){
      $("#sbprjctnm_select").html('<option value="">--- Select Sub Project ---</option>');
      var prjid = $(this).val();
      $("#prjctnm").val(prjid);
      $("#sbprjctnm").val('');
      if (prjid != "") {
        $.ajax({
          url:"<?php echo SITE_URL; ?>/basic/finance/payment_assign/other_pay_assign/get_data.php",
          data:{prjid:prjid,type:'prjnm'},
          type:'POST',
          success:function(response) {
            var rslt = $.trim(response);
            $("#sbprjctnm_select").html(rslt);
          }
        });
      }
    });
    $(document).on('change', '#sbprjctnm_select', function(){
      $("#sbprjctnm").val($(this).val());
    });
// 15-09-2026 sailesh
</script>
<script>
// start 15-09-2026 sailesh
  $("#fdno").change(function () {
    $("#oth_amount").val('');
    const selectedValue = $(this).val();
    if (!selectedValue) {
      $("#f_amount").val('0.00');
      $("#amount").val('0.00');
      $("#acc_no").val('');
      $("#bank_name").val('');
      $("#ifsc").val('');
      $("#orgnistid").val('');
      $("#orgnist").val('');
      $("#prjctnm").val('');
      $("#sbprjctnm").val('');
      $("#prjctid").val('');
      $("#sbprjctid").val('');
      $("#prj_readonly_box").hide();
      $("#prj_select_box").hide();
      $("#sbprj_readonly_box").hide();
      $("#sbprj_select_box").hide();
        noTxnMode = false;
        fdFullAmt = 0;
      $("#fdAssignTable").hide();
      $("#fd_transaction_body").html('<tr><td colspan="9" class="text-center" style="color:red; font-weight:bold;">No Data Found</td></tr>');
      calc();
      return;
    }
    $.ajax({
      url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/fd_pay_assign/cr_get_fd_details.php",
      type: 'GET',
      data: { fdno: selectedValue },
      success: function (response) {
        let res;
        try {
          res = typeof response === 'string' ? JSON.parse(response) : response;
        } catch (e) {
          console.error("Error parsing JSON response", e);
          return;
        }
        const data = res.fd_details || {};
        const transactions = res.transactions || [];

        $("#acc_no").val(data.accntno || '');
        $("#bank_name").val(data.fd_banknm || '');
        $("#ifsc").val(data.bank_ifsc || '');
        $("#orgnistid").val(data.orgnist || '');
        $("#orgnist").val(data.organisation || '');
        $("#amount").val(data.f_amt || '')
        // Project and subproject logic
        if (data.has_project && data.prj_id > 0) {
          // Found in fin_fddtls -> show readonly text, do NOT allow selecting again
          $("#prjctid").val(data.pname);
          $("#prjctnm").val(data.prj_id);
          $("#prj_readonly_box").show();
          $("#prj_select_box").hide();

          $("#sbprjctid").val(data.spname);
          $("#sbprjctnm").val(data.sprj_id);
          $("#sbprj_readonly_box").show();
          $("#sbprj_select_box").hide();
        } else {
          // No project found in fin_fddtls -> show dropdowns
          $("#prjctid").val('');
          $("#prjctnm").val('');
          $("#prj_readonly_box").hide();
          $("#prj_select_box").show();
          $("#prjctnm_select").val('').trigger('change.select2');

          $("#sbprjctid").val('');
          $("#sbprjctnm").val('');
          $("#sbprj_readonly_box").hide();
          $("#sbprj_select_box").show();
          $("#sbprjctnm_select").html('<option value="">--- Select Sub Project ---</option>');
        }

        // Transactions Table Population
        let tbodyHtml = '';
        if (!transactions || transactions.length === 0) {
          tbodyHtml = '<tr><td colspan="9" class="text-center" style="color:red; font-weight:bold;">No Data Found</td></tr>';
          noTxnMode = true;
          fdFullAmt = parseFloat(data.f_amt) || 0;
          $("#fdAssignTable").hide();
          $("#fd_transaction_body").html('');
        } else {
              noTxnMode = false;
              fdFullAmt = 0;
              $("#fdAssignTable").show();
          transactions.forEach(function (t) {
            let disabledAttr = (t.is_already_assigned == 1) ? 'disabled title="Already Assigned"' : '';
            let assignedBadge = (t.is_already_assigned == 1) ? ' <span class="label label-danger">Assigned</span>' : '';
            tbodyHtml += `<tr>
              <td class="text-center">
                <input type="checkbox" name="transaction_ids[]" class="fd_transaction_check" value="${t.id}" data-amount="${t.total_settlement_amt || 0}" ${disabledAttr}>
              </td>
              <td>${t.trans_code || ''}${assignedBadge}</td>
              <td>${t.trans_type || ''}</td>
              <td>${t.available_principal || ''}</td>
              <td>${t.requested_principal || ''}</td>
              <td>${t.interest_received || ''}</td>
              <td>${t.interest_adjustment || ''}</td>
              <td>${t.total_settlement_amt || ''}</td>
              <td>${t.balance_after_approval || ''}</td>
            </tr>`;
          });
        }
        $("#fd_transaction_body").html(tbodyHtml);

        // Reset FD amount and Total Amount to reflect only checked transactions (initially 0)
        calc();
      },
      error: function () {
        alert("Failed to fetch data");
      }
    });
  });
// 15-09-2026 sailesh
</script>
<!-- FD -->
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">FD Payment Details</h4></center>
  <div class="col-lg-12">
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="org_id">FD No.<span style="color:red">*</span></label>
        <select class="form-control" name="fdno" id="fdno">
        <option value="">-- Select FD No. --</option>
        <?php
          // start 15-09-2026 sailesh
          $org_id = isset($_GET['org_id']) ? $_GET['org_id'] : (isset($_GET['organisation_id']) ? $_GET['organisation_id'] : '');
          $orgdd = mysqli_query($con, "SELECT a.id, a.fd_no, a.unique_fd_id FROM fin_fddtls a INNER JOIN fin_fd_transactions b ON a.id = b.parent_fd_id WHERE b.status = '1' AND a.orgnist='$org_id' ORDER BY a.id DESC");// uni
          // 15-09-2026 sailesh
          $total_results = mysqli_num_rows($orgdd);
          if($total_results>0)
          {
            while ($fthodd = mysqli_fetch_object($orgdd)) { 
            echo "<option value='".$fthodd->id ."'>".$fthodd->fd_no."</option>";
            } 
          }else{
            echo "<option value=''>No FD Found</option>";
          }
        ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="org_name">Organisation Name<span style="color:red">*</span></label>
        <input type="text" class="form-control" name="orgnist" id="orgnist" readonly>
        <input type="hidden" class="form-control" name="orgnistid" id="orgnistid" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="prjctnm">Project Name<span style="color:red">*</span></label>
        <!-- start 15-09-2026 sailesh -->
        <input type="hidden" name="prj_name" id="prjctnm">
        <div id="prj_readonly_box" style="display: block;">
          <input type="text" class="form-control" name="prjctid" id="prjctid" readonly>
        </div>
        <div id="prj_select_box" style="display: none;">
          <select class="form-control select2" id="prjctnm_select" style="width:100%;">
            <option value="">--- Select Project ---</option>
            <?php
              $prjqr = mysqli_query($con, "SELECT id,pname FROM `prj_project` WHERE `status`='1' AND (`ptype_org`='$org_id' OR `ptype`='Corporate') ORDER BY `pname` ASC");
              while ($prjnm = mysqli_fetch_object($prjqr)) {
                echo "<option value='$prjnm->id'>".$prjnm->pname."</option>";
              }
            ?>
          </select>
        </div>
        <!-- 15-09-2026 sailesh -->
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="sbprjctnm">Sub Project Name<span style="color:red">*</span></label>
        <!-- start 15-09-2026 sailesh -->
        <input type="hidden" name="sprj_name" id="sbprjctnm">
        <div id="sbprj_readonly_box" style="display: block;">
          <input type="text" class="form-control" name="sbprjctid" id="sbprjctid" readonly>
        </div>
        <div id="sbprj_select_box" style="display: none;">
          <select class="form-control select2" id="sbprjctnm_select" style="width:100%;">
            <option value="">--- Select Sub Project ---</option>
          </select>
        </div>
        <!-- 15-09-2026 sailesh -->
      </div>
    </div>
    <!-- 11-9-26 start -->

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="acc_no">Account No<span style="color:red">*</span></label>
        <input type="text" class="form-control" name="acc_no" id="acc_no" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="bank_name">Bank Name<span style="color:red">*</span></label>
        <input type="text" class="form-control" name="bank_name" id="bank_name" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="ifsc">Bank IFSC<span style="color:red">*</span></label>
        <input type="text" class="form-control" name="ifsc" id="ifsc" readonly>
      </div>
    </div>
    <!-- 11-9-26 end -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="purpose">Purpose<span style="color:red">*</span></label>
        <input type="text" class="form-control" name="fdpurpose" id="purpose">
      </div>
    </div>
    
    <!-- //11-9-26 start -->

    <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="amount">FD Amount</label>
        <input type="text" class="form-control" name="fd_rqst_amt" id="f_amount" readonly>
      </div>
    </div> -->
    <input type="hidden" name="fd_rqst_amt" id="f_amount" value="0">

    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="fdAssignTable" style="display:;">
      <div class="form-group">
        <label for=""> Multiple Cancellation/Encashment<span style="color:red">*</span></label>
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>Select</th>
              <th>Request No.</th>
              <th>Type</th>
              <th>available_principal</th>
              <th>requested_principal</th>
              <th>interest_received</th>
              <th>interest_adjustment</th>
              <th>total_settlement_amt</th>
              <th>balance_after_approval</th>
            </tr>
          </thead>
          <tbody id="fd_transaction_body"></tbody>
        </table>

      </div>
    </div>


    <!-- //11-9-26 end -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="amount">Other Charges Reason</label>
        <select class="form-control" name="other_reason" id="othres">
          <option value="">---Select---</option>
          <?php 
            $queryoth = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE 'Indivisual'");
            while($other = mysqli_fetch_object($queryoth))
            {
              echo "<option value='$other->id'>".$other->subtypenm."</option>"; 
            }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="amount">Other Charges</label>
        <input type="text" class="form-control" name="other_amt" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..*)\\./g, '$1')" id="oth_amount" onkeyup="calc();">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="amount">Total Amount</label>
        <input type="text" class="form-control" name="total_amt" id="amount" readonly>
      </div>
    </div>
    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="message">Message<span style="color:red">*</span></label>
        <textarea name="fdmessage" id="message" class="form-control"></textarea>
      </div>
    </div>
    <!-- 11-9-26 start -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="fd_attch">Attachment</label>

        <input type="file" name="fd_attch" id="fd_attch" class="form-control" autocomplete="off">
      </div>
    </div>

    <!-- 11-9-26 end -->
  </div>        
</div>

<!-- End of FD -->
<script>
  // Function to calculate total
  // function calc() {
  //   var fd_amt = parseFloat($("#f_amount").val()) || 0.00;
  //   var oth_amt = parseFloat($("#oth_amount").val()) || 0.00;
  //   var all_total = parseFloat(fd_amt) + parseFloat(oth_amt);
  //   $("#amount").val(all_total.toFixed(2));
  // }
  // start 15-09-2026 sailesh
    // start 26-10-2026 sailesh
    var noTxnMode = false;   // true when FD has no cancellation/encashment rows
    var fdFullAmt = 0;       // FD amount used when there is no transaction table
    
    function calc() {
      var fd_amt = 0;
    
      if (noTxnMode) {
        fd_amt = fdFullAmt;
      } else {
        $(".fd_transaction_check:checked:not(:disabled)").each(function () {
          fd_amt += parseFloat($(this).attr("data-amount")) || 0;
        });
      }
    
      var other_amt = parseFloat($("#oth_amount").val()) || 0;
    
      $("#f_amount").val(fd_amt.toFixed(2));
      $("#amount").val((fd_amt + other_amt).toFixed(2));
    }
    // 26-10-2026 sailesh

  $(document).on('change', '.fd_transaction_check', function () {
    calc();
  });

  $("#oth_amount").on("keyup", function () {
    calc();
  });

  $(document).ready(function () {
    $('#othres').select2();
    // Disable the 'Other Amount' field initially
    $('#oth_amount').prop('disabled', true);
    // Enable 'Other Amount' field when a valid option is selected
    $('#othres').on('change', function () {
      if ($(this).val() === '') {
        $('#oth_amount').prop('disabled', true).val('');
        calc();
      } else {
        $('#oth_amount').prop('disabled', false);
      }
    });
  });

    $(document).on("submit", "form", function (e) {
      // only require a selection when the table is actually shown
      if ($("#fdAssignTable").is(":visible") &&
          $(".fd_transaction_check:checked:not(:disabled)").length == 0) {
        e.preventDefault();
        alert("Please select at least one Cancellation / Encashment.");
        return false;
      }
    });
  // 15-09-2026 sailesh
</script>