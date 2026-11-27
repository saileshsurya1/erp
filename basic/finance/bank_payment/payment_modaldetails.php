<?php
require_once('../../config.php');
include('payfunction.php');
//shiva code 
error_reporting(E_ALL);
ini_set('display_errors', 0);
if (session_id() == "") {
    session_start();
}
$sessionEmployeeId = isset($_SESSION['ERP_SESS_ID'])
    ? trim($_SESSION['ERP_SESS_ID'])
    : '';
// end 
$paymentid = $_POST['paymentid']; // for expense row id, for finanace req id
$suppliername = $_POST['suppliername'];
$requestamount = $_POST['requestamount'];
$accountnumber = $_POST['accountnumber'];
$bnkifsc = $_POST['bnkifsc'];
$bnkbranch = $_POST['bnkbranch'];
$bnkname = $_POST['bankname'];
$tablename = $_POST['tablename'];
$modulename = $_POST['modulename'];
$benecode = $_POST['benecode'];
$bene_id = $_POST['bene_id'];
$subtype = $_POST['Subtypid'];
//$orgId = $_POST['orgId']; //now not pass
// shiva and puja code for canara ===========
// Added By Bibhu
global $con;

if (strtolower($modulename) == 'expense') {
    $recorddetails = mysqli_query($con, "SELECT created_on,created_by,req_no FROM `" . $tablename . "` WHERE `id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $req_no = $recorddata->req_no;
} else if (strtolower($modulename) == 'finance') {
    $recorddetails = mysqli_query($con, "SELECT request_for,payreq_by_id,payreq_dt,pr_num FROM `" . $tablename . "` WHERE `pay_request_id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $req_no = $recorddata->pr_num;
} else if (strtolower($modulename) == 'rent') {
    $recorddetails = mysqli_query($con, "SELECT a.payreq_by_id,a.payreq_dt,a.pr_num,x.rnt_rqst_num FROM `" . $tablename . "` x LEFT JOIN fin_all_pay_request a ON (a.pay_request_id = x.payreq_id) WHERE x.`id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $req_no = $recorddata->rnt_rqst_num;
} else if ($modulename == 'HR') {
    $recorddetails = mysqli_query($con, "SELECT x.req_id,x.net_pay,x.id FROM `" . $tablename . "` x  WHERE x.`id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $req_no = $recorddata->req_id;
} else if ($modulename == 'Arrear_Assignment') {
    $recorddetails = mysqli_query($con, "SELECT x.req_id,x.net_pay,x.id FROM `" . $tablename . "` x  WHERE x.`id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $req_no = $recorddata->req_id;
} else if (strtolower($modulename) == 'operator') {
    $recorddetails = mysqli_query($con, "SELECT a.payreq_by_id,a.payreq_dt,a.pr_num,x.rqstno FROM `" . $tablename . "` x LEFT JOIN fin_all_pay_request a ON (a.pay_request_id = x.pay_request_id) WHERE x.`id`='" . $paymentid . "'");
    $recorddata = mysqli_fetch_object($recorddetails);
    $req_no = $recorddata->rqstno;
} else {
    $req_no = '';
}

$details = array(
    'main_reqId'     => $paymentid, // request id
    'emp_id'         => $bene_id, // bene id
    'req_number'     => $req_no,  // request number
    'emp_Name'       => '', // not mandatory (request by name)
    'benifisryNm'    => $suppliername, // bene name
    'emp_fullname'   => $suppliername, // For Arrear_Assignment module
    'requestamount'  => $requestamount,
    'benecode'       => $benecode, // benecode (now only axis)
    'account_number' => $accountnumber, // bene accountnumber
    'bank_name'      => $bnkname, // bene bank name
    'ifsc'           => $bnkifsc, // bene accountnumber
    'branch_name'    => $bnkbranch, // bene branch name
    'subtype'        => $subtype // sub type id
);

// end 
?>
<div class="row">
    <!-- <div class="col-lg-1 col-md-1 col-sm-1"></div> -->
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-sm-12">
        <div class="panel panel-default">
            <div class="error text-center" style="color:red;font-size: 12px;"></div>
            <div class="panel-heading">
                <h5 class="fw-bolder m-0 text-center">Payment Modal</h5>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">
                <div class="form-group">
                    <label class="col-lg-4 mt-1">From Organisation </label>
                    <div class="col-lg-8 mb-1">
                        <input value="<?php echo $paymentid ?>" id="paymentid" type="hidden">
                        <input value="<?php echo $tablename ?>" id="tablename" type="hidden">
                        <input value="<?php echo $modulename ?>" id="modulename" type="hidden">
                        <!-- shiva codee -->
                        <input value="<?php echo htmlspecialchars($sessionEmployeeId); ?>" id="session_employee_id" type="hidden">
                        <!--  end -->
                        <select name="orgnist" id="orgnist" class="form-control select2" onchange="banklist()">
                            <option value="">---Select---</option>
                            <?php
                            $sqlforg = mysqli_query($con, "SELECT DISTINCT b.id as orgid, b.organisation FROM `fin_dyanamic_maping` a LEFT JOIN prj_organisation b ON (a.type_name = b.id)");
                            while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                echo "<option value='" . $fthorg->orgid . "'>" . $fthorg->organisation . "</option>";
                            }
                            ?>
                        </select>
                        <input type="hidden" name="orgId" id="orgId" value='<?php echo $orgId ?? ''; ?>'>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-lg-4 mt-1">From Bank</label>
                    <div class="col-lg-8 mb-1" id="bankfiled">
                        <select name="bankname" id="bankname" class="form-control select2">
                            <option value="">---Select Bank Name---</option>
                        </select>
                    </div>
                </div>
                <div class="form-group" id="debitdetails">
                    <label class="col-lg-4 mt-1">Demant Account </label>
                    <div class="col-lg-8 mb-1" id="debitaccountdiv">
                        <select name="debitaccount" id="debitaccount" class="form-control select2">
                            <option value="">---Select Demant Account</option>
                        </select>
                        <input class="form-control" value="" id="customerid" type="hidden">
                    </div>
                    <input type="hidden" name="minmum_balance" id="minmum_balance" value="" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label class="col-lg-4 mt-1">To</label>
                    <div class="col-lg-8 mb-1">
                        <input class="form-control" type="text" value="<?php echo $suppliername; ?>" readonly id="tobeneficiary">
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
                        <input type="radio" name="transfer_type" value="NEFT" checked="">NEFT
                    </div>
                    <div class="col-xs-3">
                        <input type="radio" name="transfer_type" value="IFTO">IFT
                    </div>
                    <div class="col-xs-3">
                        <input type="radio" name="transfer_type" value="IMPS">IMPS
                    </div>
                    <div class="col-xs-3">
                        <input type="radio" name="transfer_type" value="RTGS">RTGS
                    </div>
                </div></br>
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
                    <!--<input type="button" value="proceed" class="form-control btn btn-sm btn-success proceedModal">-->
                    <!-- shiva and puja code for canara -->
                    <input type="button" value="Proceed" id="btn_normal_proceed" class="form-control btn btn-sm btn-success proceedModal" style="display:none;">
                    <input type="button" value="Proceed Canara Bank" id="btn_canara_proceed" class="form-control btn btn-sm btn-primary" style="display:none;">
                    <!-- end -->
                </div>
                <div class="col-xs-6">
                    <!--<input type="submit" name="cancel" value="Cancel" class="form-control btn btn-sm btn-warning" data-dismiss="modal">-->
                    <!-- shiva  code for canara -->
                    <input type="button" name="cancel" value="Cancel" class="form-control btn btn-sm btn-warning" data-dismiss="modal">
                    <!-- end -->
                </div>
            </div>
            <!-- /.panel-body -->
        </div>
        <!-- /.panel -->
    </div>
    <!-- <div class="col-lg-1 col-md-1 col-sm-1"></div> -->
</div>
<!-- Modal -->
<!-- <script src="<?php echo SITE_URL; ?>/basic/finance/payment/js/online_payment.js" type="text/javascript"></script> -->
<script type="text/javascript">
    $(".proceedModal").click(function() {
        var orgnist = $('#orgnist').val(); // bank selected organization
        var bankname = $('#bankname').val();
        var debitaccount = $('#debitaccount').val();
        var customerid = $('#customerid').val();
        var tobeneficiary = $('#tobeneficiary').val();
        var toamount = $('#toamount').val();
        var transfer_type = document.querySelector('input[name="transfer_type"]:checked').value;
        var toaccnumber = $('#toaccnumber').val();
        var toifsc = $('#toifsc').val();
        var parameter = 'online';
        var paymentid = $('#paymentid').val(); //record id
        var tablename = $('#tablename').val();
        var modulename = $('#modulename').val();
        var mode = 'online';
        var benecode = $('#benecode').val();
        var remark = $('#remarks').val();
        var min_amt = parseFloat($('#min_amt').val());
        var max_amt = parseFloat($('#max_amt').val());
        var orgId = $('#orgId').val(); // request Organization
        if (orgnist == '') {
            $(".error").html('Please Select Organisation Name')
            $(".error").show().delay(1000).fadeOut();
            $('#orgnist').css("border", "1px solid #ec1313");
            $('#orgnist').focus();
            return false;
        } else if (orgId != '' && orgnist != '' && orgId != orgnist) {
            $(".error").html('Request organization and selected organization should be matched');
            $(".error").show().delay(1000).fadeOut();
            $('#orgnist').css("border", "1px solid #ec1313");
            $('#orgnist').focus();
        } else if (bankname == '') {
            $(".error").html('Please Select Bank Name')
            $(".error").show().delay(1000).fadeOut();
            $('#bankname').css("border", "1px solid #ec1313");
            $('#bankname').focus();
            return false;
        } else if (debitaccount == '') {
            $(".error").html('Debit Account is Required')
            $(".error").show().delay(1000).fadeOut();
            $('#debitaccount').css("border", "1px solid #ec1313");
            $('#debitaccount').focus();
            return false;
        } else if (toaccnumber == '') {
            $(".error").html('Account Number Is Required')
            $(".error").show().delay(1000).fadeOut();
            $('#toaccnumber').css("border", "1px solid #ec1313");
            $('#toaccnumber').focus();
            return false;
        } else if (toifsc == '') {
            $(".error").html('Account IFSC Is Required')
            $(".error").show().delay(1000).fadeOut();
            $('#toifsc').css("border", "1px solid #ec1313");
            $('#toifsc').focus();
            return false;
        } else if (min_amt != '' && toamount < min_amt) {
            $(".error").html('Amount must be greater than or equal to minimum amount')
            $(".error").show().delay(1000).fadeOut();
            $('#min_amt').css("border", "1px solid #ec1313");
            $('#min_amt').focus();
            return false;
        } else if (max_amt != '' && toamount > max_amt) {
            $(".error").html('Amount must be less than or equal to maximum amount')
            $(".error").show().delay(1000).fadeOut();
            $('#max_amt').css("border", "1px solid #ec1313");
            $('#max_amt').focus();
            return false;
        } else if (remark == '') {
            $(".error").html('Remark Is Required')
            $(".error").show().delay(1000).fadeOut();
            $('#remarks').css("border", "1px solid #ec1313");
            $('#remarks').focus();
            return false;
        } else {
            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_online_submit.php",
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
                            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_confirmationdetails.php",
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
                                tablename: tablename,
                                modulename: modulename
                            },
                            cache: false,
                            beforeSend: function() {
                                $('.loader').show(); // Assuming that you have some loader defined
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
        }
    });
    // dynamic bank and account number
    function banklist() {
        $("#minmum_balance").val('');
        var orgid = $("#orgnist").val();
        var paymentid = $("#paymentid").val(); // for canara 
        var tablename = $("#tablename").val(); // for canara 
        $.ajax({
            url: "ajax_get_list.php",
            method: "POST",
            data: {
                data: orgid,
                type: 'listing'
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data); // Changed 'data' to 'response'
                $('#bankfiled').html(obj['pgHtml']);
                $('.select2').select2();

            }
        })
    }

    //   function getDemantAcNo() { //Sree
    //     var bankid = $('#bankname').val();
    //     $.ajax({
    //       url: "ajax_get_list.php",
    //       method: "POST",
    //       data: {
    //         data: bankid,
    //         type: 'acno'
    //       },
    //       success: function(data) {
    //         var obj = jQuery.parseJSON(data); // Changed 'data' to 'response'
    //         //$('#debitaccount').val(obj['pgHtml']);
    //         $('#debitaccountdiv').html(obj['pgHtml']);
    //         $('#customerid').val('53036446');
    //       }
    //     })
    //   }
    // shiva code for canara bank 
    function getDemantAcNo() {
        $("#minmum_balance").val('');
        var bankid = $('#bankname').val();
        window.debitEmployeeIds = {};
        $('#btn_normal_proceed').hide();
        $('#btn_canara_proceed').hide();
        if (bankid === '') {
            $('#debitaccountdiv').html(
                '<select name="debitaccount" id="debitaccount" class="form-control select2">' +
                '<option value="">--- Select Demant Account ---</option>' +
                '</select>'
            );
            $('.select2').select2();
            return;
        }
        $.ajax({
            url: "ajax_get_list.php",
            method: "POST",
            data: {
                data: bankid,
                type: 'acno'
            },
            dataType: 'json',
            success: function(data) {
                // console.log('ACCOUNT AJAX RESPONSE:', data);

                if (!data || data.result != '1') {

                    $('#btn_normal_proceed').hide();
                    $('#btn_canara_proceed').hide();

                    console.log(
                        'Account loading failed:',
                        data ? data.message : 'Unknown error'
                    );

                    return;
                }
                window.debitEmployeeIds =
                    data.employeeIds || {};
                console.log(
                    'Debit Employee Mapping:',
                    window.debitEmployeeIds
                );
                $('#debitaccountdiv').html(data.pgHtml);
                $('.select2').select2();
                toggleProceedButton();
            },
            error: function(xhr, status, error) {
                console.log("AJAX Error:", error);
                console.log(
                    "Response:",
                    xhr.responseText
                );
                window.debitEmployeeIds = {};
                $('#btn_normal_proceed').hide();
                $('#btn_canara_proceed').hide();
            }

        });
    }
    // $(document).on('change', '#debitaccount', function() {
    //     max_min_amt();
    //     toggleProceedButton(); // For canara bank single
    //   });
    // $(document).on('change', 'input[name="transfer_type"]', function() {
    //     max_min_amt();
    //   });

    // Check balance By Bibhu
    function checkMinimumBalance() {
        var minBalanceStr = $('#minmum_balance').val();

        // IF BALANCE IS NOT LOADED YET: Skip validation and keep buttons hidden
        if (minBalanceStr === '') {
            return false;
        }

        // Now that we know it has a value, parse it to a number
        var minBalance = parseFloat(minBalanceStr) || 0;
        var reqAmnt = parseFloat($('#toamount').val()) || 0;

        // Only validate if they typed an amount greater than 0
        if (reqAmnt > 0) {
            if (minBalance === 0) {
                $(".error").html('Insufficient Balance to Pay').show().delay(5000).fadeOut();
                return false; // Fails validation
            } else if (reqAmnt > minBalance) {
                var needBalance = reqAmnt - minBalance;
                $(".error").html('Need ' + needBalance.toFixed(2) + ' Balance to Pay').show().delay(5000).fadeOut();
                return false; // Fails validation
            }
        }

        return true; // Passes validation (balance is sufficient)
    }

    function getMinimumBalance() {
        var bankid = $('#bankname').val();

        // If no bank is selected, clear the balance and stop
        if (bankid === '') {
            $("#minmum_balance").val('');
            toggleProceedButton(); // Hides buttons if bank is cleared
            return;
        }

        $.ajax({
            url: "ajax_get_list.php",
            method: "POST",
            data: {
                bankid: bankid,
                type: 'minimum_balance'
            },
            dataType: "json",
            success: function(data) {
                if (data.status == 1) {
                    var apiUrl;
                    var account;
                    var minBalance = parseFloat(data.min_balance) || 0;
                    var acNo = $('#debitaccount').val();

                    if (acNo == '259692205054' || acNo == '650014140074' || acNo == '650014137098' || acNo == '201002791761' || acNo == '255502112018') {
                        // Batch Accounts 201002791761 & 255502112018
                        // indus
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/Api/getbalance.php";
                        account = 'indus';
                    } else if (acNo == '920030057733759') {
                        // Axis
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/axisbank/get_balance.php";
                        account = 'axis';
                    } else if (acNo == '61500200000013' || acNo == '61500500000028') {
                        // BOB
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/bobbank/";
                        account = 'bob';
                    } else if (acNo == '120000122419' || acNo == '120001274405' || acNo == '125002084639') {
                        // Canara
                        apiUrl = "<?= SITE_URL; ?>/basic/finance/bank_payment/canara/UAT/get_balance.php";
                        account = 'canara';
                    }

                    // Call bank API
                    $.ajax({
                        url: apiUrl,
                        method: 'POST',
                        dataType: 'json', // Ensure response is parsed as JSON
                        data: {
                            account_no: acNo,
                        },
                        success: function(resp) {
                            console.log('Account Balance response: ', resp);

                            if (account == 'indus') {
                                if (resp.RespCode === 'R000') {
                                    var mnBlnc = parseFloat(resp.Accounts.AccDtls.AvailableBalance) || 0;

                                    if (mnBlnc == 0 || minBalance == 0) {
                                        $("#minmum_balance").val(mnBlnc);
                                    } else {
                                        // FIXED: Subtraction syntax corrected
                                        var fnlBlnc = mnBlnc - minBalance;
                                        $("#minmum_balance").val(fnlBlnc);
                                    }
                                }
                            } else if (account == 'axis') {
                                if (resp.statusCode === 1) {
                                    var mnBlnc = parseFloat(resp.resBody.availBalance) || 0;
                                    if (mnBlnc == 0 || minBalance == 0) {
                                        $("#minmum_balance").val(mnBlnc);
                                    } else {
                                        // FIXED: Subtraction syntax corrected
                                        var fnlBlnc = mnBlnc - minBalance;
                                        $("#minmum_balance").val(fnlBlnc);
                                    }
                                }
                            } else if (account == 'bob') {
                                // Here all dynamic code will go...
                                $("#minmum_balance").val(minBalance);
                            } else if (account == 'canara') {
                                // Here all dynamic code will go...
                                $("#minmum_balance").val(minBalance);
                            } else {
                                $("#minmum_balance").val(minBalance);
                            }

                            // MOVED HERE: Trigger button logic only AFTER the API responds and sets the value
                            toggleProceedButton();
                        },
                        error: function() {
                            console.log("Failed to fetch live balance from Bank API");
                            // Fallback to database minimum balance if API fails
                            $("#minmum_balance").val(minBalance);
                            toggleProceedButton();
                        }
                    });

                } else {
                    console.log("Status not 1 from ajax_get_list.php");
                }
            },
            error: function() {
                console.log("Failed to fetch minimum balance from DB");
            }
        });
    }
    // Code by Bibhu
    // shiva code 
    $(document).on('change', '#debitaccount', function() {
        // console.log('Debit account changed');
        $("#minmum_balance").val('');
        max_min_amt();
        toggleProceedButton();
        getMinimumBalance();
        // checkMinimumBalance();
    });

    $(document).on('change', 'input[name="transfer_type"]', function() {
        max_min_amt();
    });

    //end 

    function max_min_amt() {
        var orgid = $("#orgnist").val();
        var bankid = $('#bankname').val();
        var debitacc = $('#debitaccount').val();
        var transfer_type = $("input[name='transfer_type']:checked").val();
        $.ajax({
            url: "ajax_get_list.php",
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
    $(document).ready(function() {
        $('.select2').select2();

        // Check balance when the user types a requested amount (Fix: Use #toamount)
        $('#toamount').on('input', function() {
            toggleProceedButton(); // This handles showing errors and buttons automatically
        });

        // Fetch the balance when the user changes the bank
        $('#bankname').on('change', function() {
            getMinimumBalance();
        });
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
        // ==============for canara bank single payment===============//
        var canaraBankAccounts = [
            '120000122419',
            '120001274405',
            '125002084639'
        ];
        var selectedAccount = $.trim($('#debitaccount').val());
        var sessionEmployeeId = $.trim(
            $('#session_employee_id').val()
        );
        // Employee ID(s) of selected debit account
        var selectedEmployeeId = '';
        if (
            typeof window.debitEmployeeIds !== 'undefined' &&
            window.debitEmployeeIds[selectedAccount]
        ) {
            selectedEmployeeId = $.trim(
                window.debitEmployeeIds[selectedAccount]
            );
        }
        $('#btn_normal_proceed').hide();
        $('#btn_canara_proceed').hide();
        if (selectedAccount === '') {
            return;
        }
        if (sessionEmployeeId === '') {
            return;
        }

        // 4. CHECK MINIMUM BALANCE & REQUEST AMOUNT
        var hasEnoughBalance = checkMinimumBalance();

        // If the balance check returned false, stop the function right here.
        if (!hasEnoughBalance) {
            return;
        }
        // ==========================================

        var employeeList = selectedEmployeeId
            .split(',')
            .map(function(id) {
                return $.trim(id);
            })
            .filter(function(id) {
                return id !== '';
            });
        var employeeMatched = employeeList.indexOf(sessionEmployeeId) !== -1;
        console.log('Employee List:', employeeList);
        console.log('Employee Matched:', employeeMatched);
        if (canaraBankAccounts.indexOf(selectedAccount) !== -1) {
            if (employeeMatched) {
                $('#btn_canara_proceed').show();
                console.log(
                    'Canara button SHOW - Employee Matched'
                );
            } else {
                $('#btn_canara_proceed').hide();
                console.log(
                    'Canara button HIDE - Employee Not Matched'
                );
            }
            return;
        }
        if (employeeMatched) {
            $('#btn_normal_proceed').show();
            console.log(
                'Normal Proceed SHOW - Employee Matched'
            );
        } else {
            $('#btn_normal_proceed').hide();
            console.log(
                'Normal Proceed HIDE - Employee Not Matched'
            );
        }
    }

    function buildPayload(mode) {
        var details = <?php echo json_encode($details); ?>;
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
    // ======= CANARA BANK PROCEED BUTTON =======
    $(document).off('click', '#btn_canara_proceed');

    $(document).on('click', '#btn_canara_proceed', function(e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        if (!runValidation()) {
            return false;
        }

        //-----BUILD PAYLOAD
        var payload = buildPayload('online');
        console.log('CANARA PAYLOAD:', payload);
        //-----UPDATE STATUS
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_online_submit.php",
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
                console.log('UPDATE STATUS RESPONSE:', updateRes);
                //---STATUS CHECK
                if (!updateRes || updateRes.result != '1') {
                    hideLoadingOverlay();
                    var msg = (updateRes && updateRes.message) ? updateRes.message : 'Status update failed.';
                    $(".error").html(msg).show().delay(4000).fadeOut();
                    $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                    reloadPendingTable();
                    return false;
                }
                //---INSERTED DETAILS
                var insertedDetails = updateRes.insertDetails || [];
                //---ENRICHED DETAILS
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
                //--- CANARA BANK API
                updateLoadingText('Connecting to Canara Bank...');
                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/canara/UAT/batch_transaction_api.php", // Production will use for the live environment instead of UAT
                    data: {
                        pay_details: JSON.stringify(enrichedDetails)
                    },
                    cache: false,
                    dataType: 'json',
                    success: function(batchData) {
                        console.log('CANARA API RESPONSE:', batchData);
                        //--- BANK RESPONSE CHECK
                        if (!batchData || batchData.result != '1') {
                            var bankMsg = (batchData && batchData.message) ? batchData.message : 'Payment unsuccessful.';
                            alert('Bank Error [' + ((batchData && batchData.ErrorCode) ? batchData.ErrorCode : 'N/A') + ']: ' + bankMsg);
                            hideLoadingOverlay();
                            $('#paymentopenmodal').modal('hide');
                            $('#btn_canara_proceed').prop('disabled', false).val('Proceed Canara Bank');
                            reloadPendingTable();
                            return false;
                        }
                        //---- PAYMENT CONFIRMATION DATA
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
                            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_confirmationdetails.php",
                            data: {
                                action: 'Batch_payment_onlineconfrmtn',
                                all_records: JSON.stringify(sendData)
                            },
                            cache: false,
                            success: function(html) {
                                console.log('CONFIRMATION RESPONSE:', html);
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
                                console.log(xhr.responseText);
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
    // end 
    // ============================================================
    // Loading Overlay Helper Functions
    // ============================================================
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