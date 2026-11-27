<?php
require_once('../../../config.php');
include('payfunction.php');
global $con;

if (session_id() == "") {
  session_start();
}

$paymentid = $_POST['paymentid'] ?? ''; // for Fund Transfer primary id
$req_no = $_POST['req_number'] ?? '';
$orgname = $_POST['orgname'] ?? '';
$requestamount = $_POST['requestamount'] ?? '';
$accountnumber = $_POST['accountnumber'] ?? '';
$bnkifsc = $_POST['bnkifsc'] ?? '';
$bnkbranch = $_POST['bnkbranch'] ?? '';
$bnkname = $_POST['bnkaccname'] ?? '';
$tablename = $_POST['tablename'] ?? '';
$modulename = $_POST['modulename'] ?? '';
$benecode = $_POST['benecode'] ?? '';
$orgId = $_POST['orgId'] ?? '';
$fromaccount_no = $_POST['fromaccount_no'] ?? '';
$fromorgnameid = $_POST['fromorgnameid'] ?? '';
$frombanknameid = $_POST['frombanknameid'] ?? '';
$fromaccname = $_POST['fromaccname'] ?? '';
$frombnkname = $_POST['frombnkname'] ?? '';
$frombankid = $_POST['frombankid'] ?? '';

if (isset($_REQUEST['fromaccount_no'])) {
  $fromaccount_no = $_REQUEST['fromaccount_no'];
  $bankacc_mapping = mysqli_query($con, "SELECT id FROM fin_dyanamic_maping WHERE ac_no='$fromaccount_no'");
  $account_count = mysqli_num_rows($bankacc_mapping);
  if ($account_count == 0) {
    die();
  }
}

$from_organ_name = !empty($fromorgnameid) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fromorgnameid) : 'Not Available';
$from_bnk = !empty($frombanknameid) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $frombanknameid) : 'Not Available';

// Get Selected Employee mappings for the bank
$sql = mysqli_query($con, "SELECT a.id, a.employee_id, a.type_name, b.id as bankid, b.accnm as bankname, a.ac_no FROM `fin_dyanamic_maping` a LEFT JOIN fin_bankaccount b ON (a.typeto_name = b.id) WHERE a.typeto_name = '$frombankid'");

$debitMapping = [];

// Loop through results and group employee IDs by Account Number (ac_no)
if ($sql && mysqli_num_rows($sql) > 0) {
  while ($row = mysqli_fetch_object($sql)) {
    $ac_no = trim($row->ac_no);
    $emp_id = trim($row->employee_id);

    if (!empty($ac_no) && !empty($emp_id)) {
      if (!isset($debitMapping[$ac_no])) {
        $debitMapping[$ac_no] = [];
      }
      $debitMapping[$ac_no][] = $emp_id; // Add employee to this account's array
    }
  }
}

// Convert the arrays into comma-separated strings for the JavaScript logic
$finalDebitEmployeeIds = [];
foreach ($debitMapping as $acc => $empArray) {
  $finalDebitEmployeeIds[$acc] = implode(',', $empArray);
}

// print_r($finalDebitEmployeeIds);


$details = array(
  'main_reqId'     => $paymentid, // request id
  'emp_id'         => $fromorgnameid,
  'req_number'     => $req_no,  // request number
  'emp_Name'       => '', // not mandatory (request by name)
  'benifisryNm'    => $orgname, // bene name
  'emp_fullname'   => $orgname, // For Arrear_Assignment module
  'requestamount'  => $requestamount,
  'benecode'       => $benecode, // benecode (now only axis)
  'account_number' => $accountnumber, // bene accountnumber
  'bank_name'      => $bnkname, // bene bank name
  'ifsc'           => $bnkifsc, // bene accountnumber
  'branch_name'    => $bnkbranch, // bene branch name
  'subtype'        => '' // sub type id
);
?>

<!-- Output the mapping directly to the JavaScript window object -->
<script type="text/javascript">
  window.debitEmployeeIds = <?php echo json_encode($finalDebitEmployeeIds); ?>;
  // Example Output: window.debitEmployeeIds = {"120000122419": "EMP1,EMP2", "120001274405": "EMP3"};
</script>

<div class="row">
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-sm-12">
    <div class="panel panel-default">
      <div class="error text-center" style="color:red;font-size: 12px;"></div>
      <div class="panel-heading">
        <h5 class="fw-bolder m-0 text-center">Payment Modal</h5>
      </div>
      <!-- /.panel-heading -->
      <div class="panel-body">

        <!-- HIDDEN SESSION & ORG ID INPUTS ADDED HERE FOR JS TO WORK -->
        <input type="hidden" id="session_employee_id" value="<?php echo $_SESSION['ERP_SESS_ID'] ?? ''; ?>">
        <input type="hidden" id="orgId" value="<?php echo $orgId; ?>">

        <div class="form-group">
          <label class="col-lg-4 mt-1">From Organisation </label>
          <div class="col-lg-8 mb-1">
            <input value="<?php echo $paymentid ?>" id="paymentid" type="hidden">
            <input value="<?php echo $tablename ?>" id="tablename" type="hidden">
            <input value="<?php echo $modulename ?>" id="modulename" type="hidden">
            <input type="hidden" name="minmum_balance" id="minmum_balance" value="" class="form-control" readonly>

            <input class="form-control" name="orgnistname" id="orgnistname" type="text" value="<?php echo $from_organ_name; ?>" readonly>
            <input type="hidden" name="orgnist" id="orgnist" value='<?php echo $fromorgnameid; ?>'>
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-4 mt-1">From Bank</label>
          <div class="col-lg-8 mb-1" id="bankfiled" readonly>
            <input class="form-control" name="bankid" id="bankid" type="text" value="<?php echo $fromaccname; ?>" readonly>
            <input class="form-control" value="<?php echo $frombankid; ?>" id="bankname" name="bankname" type="hidden">
          </div>
        </div>
        <div class="form-group" id="debitdetails">
          <label class="col-lg-4 mt-1">Demant Account </label>
          <div class="col-lg-8 mb-1" id="debitaccountdiv">
            <input class="form-control" name="debitaccount" id="debitaccount" type="text" value="<?php echo $fromaccount_no; ?>" readonly>
            <input class="form-control" value="" id="customerid" type="hidden">
            <input class="form-control" value="<?php echo $frombnkname; ?>" id="frombnkname" type="hidden">
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-4 mt-1">To</label>
          <div class="col-lg-8 mb-1">
            <input class="form-control" type="text" value="<?php echo $orgname; ?>" readonly id="tobeneficiary">
            <input class="form-control" value="<?php echo $benecode; ?>" id="benecode" type="hidden">
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-4 mt-1">Amount</label>
          <div class="col-lg-8 mb-1">
            <input class="form-control" value="<?php echo $requestamount; ?>" readonly id="toamount">
          </div>
        </div>
        <div class="col-xs-6">
          <h5>Account Number</h5>
          <input class="form-control" value="<?php echo $accountnumber; ?>" readonly id="toaccnumber">
        </div>
        <div class="col-xs-6">
          <h5>IFSC/SWIFT Code</h5>
          <input class="form-control" value="<?php echo $bnkifsc; ?>" readonly id="toifsc">
        </div>
        <div class="col-xs-6">
          <h5>Bank Name</h5>
          <input class="form-control" value="<?php echo $bnkname; ?>" readonly>
        </div>
        <div class="col-xs-6">
          <h5>Branch Name</h5>
          <input class="form-control" value="<?php echo $bnkbranch; ?>" readonly>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12">
          <h5>Transform Type</h5>
          <div class="col-xs-3">
            <input type="radio" name="transfer_type" value="NEFT" onchange="fetchAmnt()" checked="">NEFT
          </div>
          <div class="col-xs-3">
            <input type="radio" name="transfer_type" value="IFTO" onchange="fetchAmnt()">IFT
          </div>
          <div class="col-xs-3">
            <input type="radio" name="transfer_type" value="IMPS" onchange="fetchAmnt()">IMPS
          </div>
          <div class="col-xs-3">
            <input type="radio" name="transfer_type" value="RTGS" onchange="fetchAmnt()">RTGS
          </div>
        </div><br>
        <div class="col-xs-6">
          <h5>Minimum Amount</h5>
          <input class="form-control" id="min_amt" readonly>
        </div>
        <div class="col-xs-6">
          <h5>Maximum Amount</h5>
          <input class="form-control" id="max_amt" readonly>
        </div>
        <div class="col-xs-12">
          <h5>Remark</h5>
          <textarea class="form-control mb-2" id="remarks"></textarea>
        </div>
        <div class="col-xs-6">
          <!-- Modified By Bibhu For Canara And Indusind Batch -->
          <input type="button" value="Proceed" id="btn_normal_proceed" class="form-control btn btn-sm btn-success proceedModal" style="display:none;">
          <input type="button" value="Proceed Canara Bank" id="btn_canara_proceed" class="form-control btn btn-sm btn-primary" style="display:none;">
          <!-- end -->
        </div>
        <div class="col-xs-6">
          <input type="submit" name="cancel" value="Cancel" class="form-control btn btn-sm btn-warning" data-dismiss="modal">
        </div>
      </div>
      <!-- /.panel-body -->
    </div>
    <!-- /.panel -->
  </div>
</div>

<script type="text/javascript">
  $(document).ready(function() {
    $('.select2').select2();

    // 1. Fetch the transaction limits (min_amt, max_amt) immediately
    max_min_amt();

    // 2. Fetch the live bank balance. 
    // This function automatically calls toggleProceedButton() when it finishes fetching!
    getMinimumBalance();
  });
  $(".proceedModal").click(function() {

    if (!runValidation()) {
      return false;
    }

    var orgnist = $('#orgnist').val();
    var bankname = $('#bankname').val();
    var debitaccount = $('#debitaccount').val();
    var customerid = $('#customerid').val();
    var tobeneficiary = $('#tobeneficiary').val();
    var toamount = $('#toamount').val();
    var transfer_type = document.querySelector('input[name="transfer_type"]:checked').value;
    var toaccnumber = $('#toaccnumber').val();
    var toifsc = $('#toifsc').val();
    var parameter = 'online';
    var paymentid = $('#paymentid').val();
    var tablename = $('#tablename').val();
    var modulename = $('#modulename').val();
    var mode = 'online';
    var benecode = $('#benecode').val();
    var remark = $('#remarks').val();
    var min_amt = parseFloat($('#min_amt').val());
    var max_amt = parseFloat($('#max_amt').val());
    var orgId = $('#orgId').val();
    var frombnkname = $('#frombnkname').val(); 

    $.ajax({
      type: 'POST',
      url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/Inft/payment_online_submit.php",
      data: {
        orgnist: orgnist,
        bankname: bankname,
        debitaccount: debitaccount,
        tobeneficiary: tobeneficiary,
        toamount: toamount,
        transfer_type: transfer_type,
        toifsc: toifsc,
        toaccnumber: toaccnumber,
        customerid: customerid,
        parameter: parameter,
        paymentid: paymentid,
        tablename: tablename,
        modulename: modulename,
        mode: mode,
        benecode: benecode,
        remark: remark
      },
      cache: false,
      beforeSend: function() {
        $(".proceedModal").prop("disabled", true).text("Proceeding...");
      },
      success: function(response) {
        var data = jQuery.parseJSON(response);
        if (data['result'] == '1') {
          var lastinsertid = data['insertid'];
          $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/Inft/payment_confirmationdetails.php",
            data: {
              orgnist: orgnist,
              bankname: bankname,
              debitaccount: debitaccount,
              tobeneficiary: tobeneficiary,
              toamount: toamount,
              transfer_type: transfer_type,
              toifsc: toifsc,
              toaccnumber: toaccnumber,
              customerid: customerid,
              lastinsertid: lastinsertid,
              paymentid: paymentid,
              benecode: benecode,
              remark: remark,
              frombnkname: frombnkname
            },
            cache: false,
            beforeSend: function() {
              $('.loader').show();
            },
            success: function(html) {
              $('#paymentopenmodal').modal('hide');
              $('#confirmationModal').modal('show');
              $("#confirmationModal").find(".confirmationModal-body").empty();
              $("#confirmationModal").find(".confirmationModal-body").append(html);
            },
          });
        } else if (data['result'] == '2') {
          $('#paymentopenmodal').modal('hide');
          alert('Please Try Again !Payment is Unsuccessful');
        }
      },
      complete: function() {
        $(".proceedModal").prop("disabled", false).text("Proceed");
      }
    });

  });

  // $(document).on('change', '#debitaccount, input[name="transfer_type"]', function() {
  //   max_min_amt();
  // });

  function fetchAmnt() {
    max_min_amt();
    return;
  }

  function max_min_amt() {
    var orgid = $("#orgnist").val();
    var bankid = $('#bankname').val();
    var debitacc = $('#debitaccount').val();
    var transfer_type = $("input[name='transfer_type']:checked").val();
    $.ajax({
      url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/ajax_get_list.php",
      method: "POST",
      data: {
        orgid: orgid,
        bankid: bankid,
        debitacc: debitacc,
        transfer_type: transfer_type,
        type: 'min_max_amt'
      },
      dataType: "json",
      success: function(data) {
        $("#min_amt").val(data.min_amt);
        $("#max_amt").val(data.max_amt);
        $('.select2').select2();
      }
    })
  }

  function checkMinimumBalance() {
    var minBalanceStr = $('#minmum_balance').val();
    if (minBalanceStr === '') {
      return false;
    }
    var minBalance = parseFloat(minBalanceStr) || 0;
    var reqAmnt = parseFloat($('#toamount').val()) || 0;

    if (reqAmnt > 0) {
      if (minBalance === 0) {
        $(".error").html('Insufficient Balance to Pay').show().delay(5000).fadeOut();
        return false;
      } else if (reqAmnt > minBalance) {
        // FIXED: Subtraction on one line
        var needBalance = reqAmnt - minBalance;
        $(".error").html('Need ' + needBalance.toFixed(2) + ' Balance to Pay').show().delay(5000).fadeOut();
        return false;
      }
    }
    return true;
  }

  function getMinimumBalance() {
    var bankid = $('#bankname').val();
    if (bankid === '') {
      $("#minmum_balance").val('');
      toggleProceedButton();
      return;
    }

    $.ajax({
      url: "<?= SITE_URL; ?>/basic/finance/bank_payment/ajax_get_list.php",
      method: "POST",
      data: {
        bankid: bankid,
        type: 'minimum_balance'
      },
      dataType: "json",
      success: function(data) {
        if (data.status == 1) {
          var apiUrl, account;
          var minBalance = parseFloat(data.min_balance) || 0;
          var acNo = $('#debitaccount').val();

          if (acNo == '259692205054' || acNo == '650014140074' || acNo == '650014137098' || acNo == '201002791761' || acNo == '255502112018') {
            // Batch Accounts 201002791761 & 255502112018
            apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/Api/getbalance.php";
            account = 'indus';
          } else if (acNo == '920030057733759') {
            apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/axisbank/get_balance.php";
            account = 'axis';
          } else if (acNo == '61500200000013' || acNo == '61500500000028') {
            apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/bobbank/";
            account = 'bob';
          } else if (acNo == '120000122419' || acNo == '120001274405' || acNo == '125002084639') {
            apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/canara/UAT/get_balance.php";
            account = 'canara';
          }

          // Other banks can be added here with their respective API URLs and account Identifiers.

          if (apiUrl) {
            $.ajax({
              url: apiUrl,
              method: 'POST',
              dataType: 'json',
              data: {
                account_no: acNo
              },
              success: function(resp) {
                // console.log('MINIMUM BALANCE RESP: ', resp);

                if (account == 'indus' && resp.RespCode === 'R000') {
                  var mnBlnc = parseFloat(resp.Accounts.AccDtls.AvailableBalance) || 0;
                  if (mnBlnc == 0 || minBalance == 0) {
                    $("#minmum_balance").val(mnBlnc);
                  } else {
                    $("#minmum_balance").val(mnBlnc - minBalance);
                  }
                } else if (account == 'axis' && resp.statusCode === 1) {
                  var mnBlnc = parseFloat(resp.resBody.availBalance) || 0;
                  if (mnBlnc == 0 || minBalance == 0) {
                    $("#minmum_balance").val(mnBlnc);
                  } else {
                    $("#minmum_balance").val(mnBlnc - minBalance);
                  }
                } else if (account == 'canara' && resp.statusCode === 200) {
                  var mnBlnc = parseFloat(resp.balAvailable) || 0;
                  if (mnBlnc == 0 || minBalance == 0) {
                    $("#minmum_balance").val(mnBlnc);
                  } else {
                    var actualBalance = mnBlnc - minBalance;
                    // console.log('Actual Balance: ', actualBalance);
                    $("#minmum_balance").val(actualBalance);
                  }
                } else if (account == 'bob') {
                  $("#minmum_balance").val(minBalance);
                } else {
                  $("#minmum_balance").val(minBalance);
                }

                toggleProceedButton();
              },
              error: function() {
                // $("#minmum_balance").val('70000'); // For testing purposes, during error response, we can set default value to handle the UI flow.
                $("#minmum_balance").val(minBalance);
                toggleProceedButton();
              }
            });
          } else {
            $("#minmum_balance").val(minBalance);
            toggleProceedButton();
          }
        }
      }
    });
  }

  $(document).ready(function() {
    $('.select2').select2();
  });

  function showError(msg, selector) {
    $(".error").html(msg).show().delay(4000).fadeOut();
    if (selector) {
      $(selector).css("border", "1px solid #ec1313").focus();
      setTimeout(function() {
        $(selector).css("border", "");
      }, 4000);
    }
  }

  function toggleProceedButton() {
    var canaraBankAccounts = ['120000122419', '120001274405', '125002084639'];
    var selectedAccount = $.trim($('#debitaccount').val());
    var sessionEmployeeId = $.trim($('#session_employee_id').val());

    var selectedEmployeeId = '';
    if (typeof window.debitEmployeeIds !== 'undefined' && window.debitEmployeeIds[selectedAccount]) {
      selectedEmployeeId = $.trim(window.debitEmployeeIds[selectedAccount]);
    }

    $('#btn_normal_proceed').hide();
    $('#btn_canara_proceed').hide();

    if (selectedAccount === '' || sessionEmployeeId === '') {
      return;
    }

    var hasEnoughBalance = checkMinimumBalance();
    if (!hasEnoughBalance) {
      return;
    }

    var employeeList = selectedEmployeeId.split(',').map(function(id) {
      return $.trim(id);
    }).filter(function(id) {
      return id !== '';
    });
    var employeeMatched = employeeList.indexOf(sessionEmployeeId) !== -1;

    if (canaraBankAccounts.indexOf(selectedAccount) !== -1) {
      if (employeeMatched) {
        $('#btn_canara_proceed').show();
      }
      return;
    }

    if (employeeMatched) {
      $('#btn_normal_proceed').show();
    }
  }

  function buildPayload(mode) {
    // FIXED: Safely setup details since PHP variable was missing
    var details = <?php echo isset($details) ? json_encode($details) : '{}'; ?>;
    if (!details || typeof details !== 'object') {
      details = {};
    }

    details.orgId = $.trim($('#orgnist').val());
    details.debit_bankname = $.trim($('#bankname').val());
    details.debitaccount = $.trim($('#debitaccount').val());
    details.customerid = $.trim($('#customerid').val());
    details.benecode = $.trim($('#benecode').val());
    details.transfer_type = $("input[name='transfer_type']:checked").val() || '';
    details.min_amt = parseFloat($.trim($('#min_amt').val())) || 0;
    details.max_amt = parseFloat($.trim($('#max_amt').val())) || 0;
    details.remarks = $.trim($('#remarks').val());

    return {
      orgId: details.orgId,
      debit_bankname: details.debit_bankname,
      debitaccount: details.debitaccount,
      customerid: details.customerid,
      tablename: $.trim($('#tablename').val()),
      modulename: $.trim($('#modulename').val()),
      total_toamount: $.trim($('#toamount').val()),
      benecode: details.benecode,
      total_number: "1",
      mode: mode,
      details: details,
      remarks: details.remarks
    };
  }

  function runValidation() {
    var orgnist = $.trim($('#orgnist').val());
    var debit_bankname = $.trim($('#bankname').val());
    var debitaccount = $.trim($('#debitaccount').val());
    var amountVal = $.trim($('#toamount').val());
    var remarks = $.trim($('#remarks').val());
    var transferType = $("input[name='transfer_type']:checked").val();

    if (orgnist === '') {
      showError('Please Select Organisation Name', '#orgnist');
      return false;
    }
    if (debit_bankname === '') {
      showError('Please Select Bank Name', '#bankname');
      return false;
    }
    if (debitaccount === '') {
      showError('Debit Account is Required', '#debitaccount');
      return false;
    }
    if (amountVal === '' || isNaN(parseFloat(amountVal))) {
      showError('Amount is blank or invalid.', '#toamount');
      return false;
    }

    var amount = parseFloat(amountVal);
    if (!transferType) {
      $(".error").html('Please Select Transfer Type').show().delay(5000).fadeOut();
      return false;
    }

    var minVal = $.trim($('#min_amt').val());
    var maxVal = $.trim($('#max_amt').val());
    if (minVal === '' || maxVal === '') {
      $(".error").html('Min/Max amount not loaded. Please select Transfer Type.').show().delay(5000).fadeOut();
      return false;
    }

    var min_amt = parseFloat(minVal);
    var max_amt = parseFloat(maxVal);

    if (isNaN(min_amt) || isNaN(max_amt)) {
      $(".error").html('Min/Max amount value is invalid.').show().delay(5000).fadeOut();
      return false;
    }
    if (amount < min_amt) {
      $(".error").html(transferType + ': ₹' + amount.toFixed(2) + ' is less than minimum ₹' + min_amt.toFixed(2)).show().delay(5000).fadeOut();
      return false;
    }
    if (amount > max_amt) {
      $(".error").html(transferType + ': ₹' + amount.toFixed(2) + ' exceeds maximum ₹' + max_amt.toFixed(2)).show().delay(5000).fadeOut();
      return false;
    }
    if (remarks === '') {
      showError('Remark Is Required', '#remarks');
      return false;
    }
    return true;
  }

  $(document).off('click', '#btn_canara_proceed');
  $(document).on('click', '#btn_canara_proceed', function(e) {
    e.preventDefault();
    e.stopImmediatePropagation();

    if (!runValidation()) {
      return false;
    }

    var payload = buildPayload('online');

    $.ajax({
      type: 'POST',
      url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/inft/canara_batch_payment_online_submit.php",
      data: {
        action: 'update_status_details',
        pay_details: JSON.stringify(payload)
      },
      cache: false,
      dataType: 'json',
      beforeSend: function() {
        $('#btn_canara_proceed').prop('disabled', true).val('Processing...');
        showLoadingOverlay('Updating payment status...');
      },
      success: function(updateRes) {
        if (!updateRes || updateRes.result != '1') {
          hideLoadingOverlay();
          var msg = (updateRes && updateRes.message) ? updateRes.message : 'Status update failed.';
          $(".error").html(msg).show().delay(4000).fadeOut();
          $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
          reloadPendingTable();
          return false;
        }

        var insertedDetails = updateRes.insertDetails || [];
        var enrichedDetails = {
          orgId: payload.orgId,
          debit_bankname: payload.debit_bankname,
          debitaccount: payload.debitaccount,
          customerid: payload.customerid,
          tablename: payload.tablename,
          modulename: payload.modulename,
          total_toamount: payload.total_toamount,
          total_number: payload.total_number,
          mode: payload.mode,
          benecode: payload.benecode,
          remarks: payload.remarks,
          records_details: insertedDetails
        };

        updateLoadingText('Connecting to Canara Bank...');
        $.ajax({
          type: 'POST',
          url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/canara/UAT/batch_transaction_api.php",
          data: {
            pay_details: JSON.stringify(enrichedDetails)
          },
          cache: false,
          dataType: 'json',
          success: function(batchData) {
            if (!batchData || batchData.result != '1') {
              var bankMsg = (batchData && batchData.message) ? batchData.message : 'Payment unsuccessful.';
              alert('Bank Error [' + ((batchData && batchData.ErrorCode) ? batchData.ErrorCode : 'N/A') + ']: ' + bankMsg);
              hideLoadingOverlay();
              $('#paymentopenmodal').modal('hide');
              $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
              reloadPendingTable();
              return false;
            }

            var sendData = {
              orgId: enrichedDetails.orgId,
              debit_bankname: enrichedDetails.debit_bankname,
              debitaccount: enrichedDetails.debitaccount,
              customerid: enrichedDetails.customerid,
              tablename: enrichedDetails.tablename,
              modulename: enrichedDetails.modulename,
              total_toamount: enrichedDetails.total_toamount,
              total_number: enrichedDetails.total_number,
              mode: enrichedDetails.mode,
              remarks: enrichedDetails.remarks,
              benecode: enrichedDetails.benecode,
              insertedRecords: enrichedDetails.records_details,
              BatchRequestID: batchData.BatchRequestID || '',
              ExternalReferenceNo: batchData.ExternalReferenceNo || '',
              TotalRecords: batchData.TotalRecords || '',
              SumAmount: batchData.SumAmount || '',
              txnList: batchData.txnList || []
            };

            $.ajax({
              type: 'POST',
              url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/inft/payment_confirmationdetails.php",
              data: {
                action: 'Batch_payment_onlineconfrmtn',
                all_records: JSON.stringify(sendData)
              },
              cache: false,
              success: function(html) {
                if (!html || $.trim(html) === '') {
                  hideLoadingOverlay();
                  alert('Confirmation page returned empty.');
                  $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                  reloadPendingTable();
                  return false;
                }
                hideLoadingOverlay();
                $('#paymentopenmodal').modal('hide');
                $('#confirmationModal').modal('show');
                $("#confirmationModal").find(".confirmationModal-body").empty().append(html);
                $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
              },
              error: function(xhr, status, err) {
                hideLoadingOverlay();
                alert('Confirmation page failed!\nStatus: ' + status + '\nError: ' + err);
                $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                reloadPendingTable();
              }
            });
          },
          error: function(xhr, status, err) {
            hideLoadingOverlay();
            if (status === 'timeout') {
              alert('Bank API Timeout! The bank server did not respond within 60 seconds.');
            } else {
              alert('Canara Bank API failed!\nStatus: ' + status + '\nError: ' + err + '\nResponse: ' + xhr.responseText);
            }
            $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
            reloadPendingTable();
          }
        });
      },
      error: function(xhr, status, err) {
        hideLoadingOverlay();
        alert('Update Status failed!\nStatus: ' + status + '\nError: ' + err + '\nResponse: ' + xhr.responseText);
        $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
        reloadPendingTable();
      }
    });

    return false;
  });

  function showLoadingOverlay(msg) {
    if ($('#canara-loading-overlay').length === 0) {
      $('body').append(`
        <div id="canara-loading-overlay" style="
          position:fixed; top:0; left:0; width:100%; height:100%;
          background:rgba(0,0,0,0.55); z-index:99999;
          display:flex; flex-direction:column;
          align-items:center; justify-content:center;">
          <div style="
            background:#fff; border-radius:10px;
            padding:36px 48px; text-align:center;
            box-shadow:0 4px 24px rgba(0,0,0,0.18); min-width:280px;">
            <div id="canara-spinner" style="
              width:48px; height:48px; margin:0 auto 18px;
              border:5px solid #e0e0e0;
              border-top:5px solid #1a6fc4;
              border-radius:50%;
              animation:canara-spin 0.9s linear infinite;">
            </div>
            <div id="canara-loading-text" style="
              font-size:15px; color:#333;
              font-weight:600; margin-bottom:8px;">
              ${msg}
            </div>
            <div style="font-size:12px; color:#888; margin-top:4px;">
              Please do not close or refresh this page
            </div>
          </div>
        </div>
        <style>
          @keyframes canara-spin {
            0%   { transform: rotate(0deg);   }
            100% { transform: rotate(360deg); }
          }
        </style>
      `);
    } else {
      $('#canara-loading-text').text(msg);
      $('#canara-loading-overlay').show();
    }
  }

  function updateLoadingText(msg) {
    $('#canara-loading-text').text(msg);
  }

  function hideLoadingOverlay() {
    $('#canara-loading-overlay').hide();
  }

  function reloadPendingTable() {
    window.addEventListener('load', function() {
      // reload pending table here
    });
  }
</script>