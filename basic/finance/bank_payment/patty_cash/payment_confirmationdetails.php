<?php
require_once('../../../config.php');
global $con;
if (isset($_POST['action']) && $_POST['action'] == 'Batch_payment_onlineconfrmtn') {

    $all_records = isset($_POST['all_records']) ? json_decode($_POST['all_records'], true) : [];

    if (!is_array($all_records)) {
        $all_records = [];
    }

    $orgId               = $all_records['orgId'] ?? '';
    $debit_banknameId    = $all_records['debit_bankname'] ?? '';
    $debitaccount        = $all_records['debitaccount'] ?? '';
    $tablename           = $all_records['tablename'] ?? '';
    $modulename          = $all_records['modulename'] ?? '';
    $benecode            = $all_records['benecode'] ?? '';  //--Benecode
    $total_toamount      = $all_records['total_toamount'] ?? '';
    $mode                = $all_records['mode'] ?? '';

    $BatchRequestID      = $all_records['BatchRequestID'] ?? '';
    $ExternalReferenceNo = $all_records['ExternalReferenceNo'] ?? '';
    $TotalRecords        = $all_records['TotalRecords'] ?? '';
    $SumAmount           = $all_records['SumAmount'] ?? '';
    $insertedRecords     = [];

    if (!empty($all_records['insertedRecords']) && is_array($all_records['insertedRecords'])) {
        $insertedRecords = $all_records['insertedRecords'];
    }

    $organizationname = '';
    if ($orgId !== '') {
        $orgIdEscaped = mysqli_real_escape_string($con, $orgId);
        $r = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = '" . $orgIdEscaped . "'");
        if ($r) {
            $o = mysqli_fetch_object($r);
            if ($o) {
                $organizationname = $o->organisation ?? '';
            }
        }
    }

    // get debit bank name 
    $getbnkdetails = mysqli_query($con, "SELECT accnm FROM `fin_bankaccount` WHERE `id`='$debit_banknameId'");
    $getbnkname = mysqli_fetch_object($getbnkdetails);
    $debit_bankNm = $getbnkname->accnm;

    /*
    |--------------------------------------------------------------------------
    | Build payload for the Canara batch button (same technique as the
    | single-payment $payloadJson below: htmlspecialchars + ENT_QUOTES so it
    | can be safely echoed inside a single-quoted onclick="" attribute).
    |--------------------------------------------------------------------------
    */
    //$finalPayloadJson = htmlspecialchars(json_encode($all_records, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP ), ENT_QUOTES, 'UTF-8' );

    //--- Is this batch a Canara Bank debit account?
    $canaraBankAccounts = ['125002084639', '120001274405', '120000122419'];

    $isCanaraAccount = in_array($debitaccount, $canaraBankAccounts);
    $payload = [];
?>

    <div class="confirmation-wrapper">
        <div class="form-row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="form-group mb-0">
                    <label>Batch Request ID: </label>
                    <?php echo htmlspecialchars($BatchRequestID); ?>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="form-group mb-0">
                    <label>External Reference No.: </label>
                    <?php echo htmlspecialchars($ExternalReferenceNo); ?>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 d-none">
                <div class="form-group mb-0">
                    <label>Total Records: </label>
                    <?php echo htmlspecialchars($TotalRecords); ?>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 d-none">
                <div class="form-group mb-0">
                    <label>Sum Amount(Total Amount): </label>
                    <?php echo htmlspecialchars($SumAmount); ?>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="form-group mb-0">
                    <label>From: </label>
                    <?php echo htmlspecialchars($organizationname); ?>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="form-group mb-0">
                    <label>From Bank: </label>
                    <?php echo htmlspecialchars($debit_bankNm); ?>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="form-group mb-0">
                    <label>From Account Number: </label>
                    <?php echo htmlspecialchars($debitaccount); ?>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="form-group mb-0">
                    <label>Benecode: </label>
                    <span style="color:#007bff;font-weight:bold;">
                        <?php echo htmlspecialchars($benecode); ?>
                    </span>
                </div>
            </div>
        </div>
        <!-- </fieldset> -->
        <div class="clearfix"></div>
        <div class="row" style="padding:15px 20px;">
            <div class="col-lg-12" style="margin-top:15px;">
                <h5 style="color:#28a745;">
                    <strong>Beneficiary Details</strong>
                </h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead style="background:#eaf3fb;">
                            <tr>
                                <th>#</th>
                                <th>Beneficiary Name</th>
                                <th>Amount</th>
                                <th>Benecode</th>
                                <th>Account Number</th>
                                <th>Bank Name</th>
                                <th>IFSC/SWIFT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $pay_details = []; // Store all pay info
                            if (!empty($insertedRecords)) {
                                $i = 1;
                                foreach ($insertedRecords as $rec) {
                                    $recordBenecode = '';
                                    if (isset($rec['benecode'])) {
                                        $recordBenecode = trim($rec['benecode']);
                                    }
                                    if ($recordBenecode === '') {
                                        $recordBenecode = $benecode;
                                    }
                                    $insert_id      = $rec['insert_id']; //-id of this table fin_online_payment_details
                                    $paymentid      = $rec['payment_id']; //-id of this table exp_payment_request
                                    $req_number     = $rec['req_number'];  //-req_id of this table exp_payment_request
                                    //--Beneficaiary details
                                    $emp_id         = $rec['emp_id'];
                                    $tobeneficiary  = $rec['bene_ficiary_name']; //-Beneficaiary Bank Name
                                    $request_amount = $rec['requestamount'];
                                    $benecode       = $rec['benecode'];
                                    $to_account     = $rec['to_account']; //-Account number to which money will be shared 
                                    $to_bank_name   = $rec['to_bank_name'];
                                    $to_ifsc        = $rec['to_ifsc'];
                                    $to_branch_name = $rec['to_branch_name'];
                                    $to_subtype     = $rec['to_subtype'];
                                    $transfer_type  = $rec['transfer_type'];
                                    // collect data for Pay API if both details are present
                                    if (!empty($to_account)) {
                                        $pay_details[] = [
                                            'insert_id'      => $insert_id,
                                            'recordid'       => $paymentid, //-- this table exp_payment_request primary id 
                                            'req_number'     => $req_number,
                                            'emp_id'         => $emp_id,
                                            'tobeneficiary'  => $tobeneficiary,
                                            'request_amount' => $request_amount,
                                            'benecode'       => $benecode,
                                            'to_account'     => $to_account,
                                            'to_bank_name'   => $to_bank_name,
                                            'to_ifsc'        => $to_ifsc,
                                            'to_branch_name' => $to_branch_name,
                                            'to_subtype'     => $to_subtype,
                                            'transfer_type'  => $transfer_type,
                                        ];
                                    }
                            ?>
                                    <tr>
                                        <td>
                                            <?php echo $i; ?>
                                        </td>
                                        <td>
                                            <?php
                                            echo htmlspecialchars($rec['bene_ficiary_name'] ?? '');
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo htmlspecialchars($rec['requestamount'] ?? '');
                                            ?>
                                        </td>
                                        <td>
                                            <strong style="color:#007bff;">
                                                <?php echo htmlspecialchars($recordBenecode); ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <?php
                                            echo htmlspecialchars($rec['to_account'] ?? '');
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            echo htmlspecialchars($rec['to_bank_name'] ?? '');
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            echo htmlspecialchars($rec['to_ifsc'] ?? '');
                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                    $i++;
                                }
                                $payload = [
                                    'orgId'              => $orgId,
                                    'debit_banknameId'   => $debit_banknameId,
                                    'debit_bankNm'       => $debit_bankNm,
                                    'debitaccount'       => $debitaccount,
                                    'currentdate'        => date('Y-m-d'),
                                    'modulename'         => $modulename,
                                    'tablename'          => $tablename,
                                    'mode'               => $mode,
                                    'BatchRequestID'     => $BatchRequestID,
                                    'ExternalReferenceNo' => $ExternalReferenceNo,
                                    'details'            => $pay_details
                                ];
                            } else {
                                ?>
                                <tr>
                                    <td colspan="7" class="text-center"> No records found </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ==============================================================
				CANARA BATCH CONFIRM & PROCEED BUTTON
				(only shown when this batch's debit account is a Canara account;
				remove the if-wrapper if you want it to always show)
			================================================================ -->
            <div class="col-lg-12">
                <div class="confirmation text-center" style="margin-top:15px;">
                    <?php if ($isCanaraAccount) {
                        $finalPayloadJson = htmlspecialchars(json_encode($payload, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP), ENT_QUOTES, 'UTF-8');
                    ?>
                        <button type="button" class="btn btn-outline btn-primary" id="btn_canara_confirm_proceed" onclick='transactionfunction_canaraBnk(<?php echo $finalPayloadJson; ?>);'> Confirmation &amp; proceed for Canara Bank
                        </button>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ===CANARA BANK FUNCTION (must live here too, because this branch exits before reaching the normal-flow <script> block below)=== -->
    <script>
        function transactionfunction_canaraBnk(payload) {
            console.log("Canara Payload:", payload);
            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/payment_online_canara_update.php",
                data: {
                    action: 'canara_update_BatchIdStatus_dtls',
                    updt_pay_details: JSON.stringify(payload)
                },
                cache: false,
                dataType: 'json',
                beforeSend: function() {
                    $('#btn_canara_confirm_proceed').prop('disabled', true).text('Processing...');
                    showLoadingOverlay('Updating BatchRequestID payment status...');
                },
                success: function(updateResponse) {
                    if (!updateResponse || updateResponse.result != '1') {
                        hideLoadingOverlay();
                        $('#confirmationModal').modal('hide');
                        alert(
                            (updateResponse && updateResponse.message) ? updateResponse.message : 'Status update failed.');
                        return;
                    }
                    hideLoadingOverlay();
                    $('#confirmationModal').modal('hide');
                    alert(updateResponse.message || 'Status updated successfully');
                    setTimeout(function() {
                        window.location.reload(1);
                    }, 1000);
                },
                error: function(xhr, status, err) {
                    hideLoadingOverlay();
                    alery('Update Status failed!<br>' + 'Status: ' + status + '<br>Error: ' + err + '<br>Response: ' + xhr.responseText);
                    setTimeout(function() {
                        window.location.reload(1);
                    }, 1000);
                }
            });
        }

        function showLoadingOverlay(msg) {
            if ($('#canara-loading-overlay').length === 0) {
                $('body').append(`
					<div id="canara-loading-overlay" style="position:fixed; top:0; left:0;width:100%;height:100%;background:rgba(0,0,0,0.55);z-index:99999;display:flex;flex-direction:column;align-items:center;justify-content:center;">
						<div style="background:#fff;border-radius:10px;padding:36px 48px; text-align:center;box-shadow:0 4px 24px rgba(0,0,0,0.18); min-width:280px;">
							<div id="canara-spinner" style="width:48px;height:48px;margin:0 auto 18px;border:5px solid #e0e0e0;border-top:5px solid #1a6fc4;
								border-radius:50%;animation:canara-spin 0.9s linear infinite;"></div>

								<div id="canara-loading-text" style="font-size:15px;color:#333;font-weight:600;margin-bottom:8px;">${msg}</div>
							    <div style="font-size:12px;color:#888;margin-top:4px;">Please do not close or refresh this page
							</div>
						</div>
					</div>
					<style>
						@keyframes canara-spin {
							0% {
								transform:rotate(0deg);
							}
							100% {
								transform:rotate(360deg);
							}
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
            fetch_bodyexpreq(1, '', 'expreq');
        }

        function showResultAlert(message, callback) {
            $('#resultAlertMsg').html(message);
            $('#resultAlertModal').modal('show');
            $('#resultAlertOkBtn').off('click').on('click', function() {
                $('#resultAlertModal').modal('hide');
                if (typeof callback === 'function') {
                    callback();
                }
            });
        }
    </script>

<?php

    exit;
}

// /*
// |--------------------------------------------------------------------------
// | NORMAL SINGLE PAYMENT FLOW
// |--------------------------------------------------------------------------
// */
$orgnist = $_POST['orgnist'];
$banknameID = $_POST['bankname'];
$debitaccount = $_POST['debitaccount'];
if ($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098') {
    $customerid = '53036446';
} else {
    $customerid = '0';
}
$tobeneficiary = $_POST['tobeneficiary'];
$toamount = $_POST['toamount'];
$transfer_type = $_POST['transfer_type'];
$toaccnumber = $_POST['toaccnumber'];
$toifsc = $_POST['toifsc'];
$toBankBranch = $_POST['toBankBranch'];
$toBankName = $_POST['toBankName'];
$benecode = $_POST['benecode'];
$remark = $_POST['remark'];

// get organization name 
$getorgdetails = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE id = '" . $orgnist . "'");
$getorgname = mysqli_fetch_object($getorgdetails);
$organizationname = $getorgname->organisation;

// get bank name 
$getbnkdetails = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id` = '" . $banknameID . "'");
$getbnkname = mysqli_fetch_object($getbnkdetails);
$formBankName = $getbnkname->bankname;
function generateCustomerReference($con)
{
    $attempt = 0;
    $maxAttempts = 15;
    $custUniqRef = '';

    do {
        // Generate a 12-digit random number (improved)
        $custUniqRef = str_pad(mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT);

        // Check if it already exists
        $checkSql = "SELECT COUNT(*) AS cnt FROM fin_online_payment_details WHERE customer_refnum = '$custUniqRef'";
        $result = mysqli_query($con, $checkSql);

        if (!$result) {
            // Query failed – break and log error
            error_log("MySQL error: " . mysqli_error($con));
            break;
        }

        $row = mysqli_fetch_assoc($result);
        $count = isset($row['cnt']) ? (int)$row['cnt'] : 0;

        $attempt++;
    } while ($count > 0 && $attempt < $maxAttempts);

    // Fallback if still duplicate after max attempts
    if ($count > 0) {
        $custUniqRef = substr(time() . mt_rand(100, 999), 0, 12);
    }

    return $custUniqRef;
}

//$customerrefnum = substr(str_shuffle("89745632145632145632"), 0, 12); for indusind bank
$beneLEI = substr(str_shuffle("89745632145632145632"), 0, 20);
$recordid = $_POST['paymentid']; // request_num
$lastinsertid = $_POST['lastinsertid']; // request_num
$date = date('d-m-Y');
if ($debitaccount == '920030057733759') {
    if ($transfer_type == 'NEFT') {
        $txnPaymode = "NE";
        $custUniqRef = generateReferenceNumber($con); // unique
    } else if ($transfer_type == 'IFTO') {
        $txnPaymode = "FT";
        $custUniqRef = generateiftReferenceNumber($con);
    } else if ($transfer_type == 'IMPS') {
        $txnPaymode = "PA";
        $custUniqRef = generateIMPSReferenceNumber($con);
    } else if ($transfer_type == 'RTGS') {
        $txnPaymode = "RT";
        $custUniqRef = generatertgsReferenceNumber($con);
    }
    $date = date('d-m-Y');
} else if ($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098') {
    //$custUniqRef = $customerrefnum;
    $custUniqRef = generateCustomerReference($con);
    $txnPaymode = '';
    $date = date('d-m-Y');
} else if ($debitaccount == '61500200000013' || $debitaccount == '61500500000028') {
    if ($transfer_type == 'NEFT') {
        $txnPaymode = "NEFT";
    } else if ($transfer_type == 'IFTO') {
        $txnPaymode = "IFT";
    } else if ($transfer_type == 'IMPS') {
        $txnPaymode = "IMPS";
    } else if ($transfer_type == 'RTGS') {
        $txnPaymode = "RTGS";
    }
    $custUniqRef = generateRandomStringBob($txnPaymode, $con);
    $date = date("Y-m-d");
}

function generateReferenceNumber($con, $prefix = "NEFTTESTTXNS")
{
    $attempt = 0;         // track how many tries
    $maxAttempts = 2;    // after 50 duplicates, expand range
    $range = 9999;        // initial range (4 digits)
    do {
        if ($attempt > $maxAttempts) {
            // expand range after too many collisions
            $range = 99999;
        }
        // Generate padded random number based on range
        $randomSuffix = mt_rand(1, $range);
        $code = $prefix . $randomSuffix;
        // check if already exists in DB
        $checkSql = "SELECT COUNT(*) as cnt 
                        FROM fin_online_payment_details 
                        WHERE customer_refnum = '$code'";
        $result = mysqli_query($con, $checkSql);
        $row = mysqli_fetch_assoc($result);

        $attempt++;
    } while ($row['cnt'] > 0);
    return $code;
}
function generatertgsReferenceNumber($con, $prefix = "RTGSTRANSACTION")
{
    $attempt = 0;         // track how many tries
    $maxAttempts = 2;    // after 50 duplicates, expand range
    $range = 9999;        // initial range (4 digits)
    do {
        if ($attempt > $maxAttempts) {
            // expand range after too many collisions
            $range = 99999;
        }
        // Generate padded random number based on range
        $randomSuffix = mt_rand(1, $range);
        $code = $prefix . $randomSuffix;
        // check if already exists in DB
        $checkSql = "SELECT COUNT(*) as cnt 
                        FROM fin_online_payment_details 
                        WHERE customer_refnum = '$code'";
        $result = mysqli_query($con, $checkSql);
        $row = mysqli_fetch_assoc($result);

        $attempt++;
    } while ($row['cnt'] > 0);
    return $code;
}
function generateiftReferenceNumber($con, $prefix = "IFTTESTTXNS")
{
    $attempt = 0;         // track how many tries
    $maxAttempts = 2;    // after 50 duplicates, expand range
    $range = 9999;        // initial range (4 digits)
    do {
        if ($attempt > $maxAttempts) {
            // expand range after too many collisions
            $range = 99999;
        }
        // Generate padded random number based on range
        $randomSuffix = mt_rand(1, $range);
        $code = $prefix . $randomSuffix;
        // check if already exists in DB
        $checkSql = "SELECT COUNT(*) as cnt 
                        FROM fin_online_payment_details 
                        WHERE customer_refnum = '$code'";
        $result = mysqli_query($con, $checkSql);
        $row = mysqli_fetch_assoc($result);

        $attempt++;
    } while ($row['cnt'] > 0);
    return $code;
}
function generateIMPSReferenceNumber($con, $prefix = "IMPSTRANSACTION")
{
    $attempt = 0;         // track how many tries
    $maxAttempts = 2;    // after 50 duplicates, expand range
    $range = 9999;        // initial range (4 digits)
    do {
        if ($attempt > $maxAttempts) {
            // expand range after too many collisions
            $range = 99999;
        }
        // Generate padded random number based on range
        $randomSuffix = mt_rand(1, $range);
        $code = $prefix . $randomSuffix;
        // check if already exists in DB
        $checkSql = "SELECT COUNT(*) as cnt 
                        FROM fin_online_payment_details 
                        WHERE customer_refnum = '$code'";
        $result = mysqli_query($con, $checkSql);
        $row = mysqli_fetch_assoc($result);

        $attempt++;
    } while ($row['cnt'] > 0);
    return $code;
}
function generateRandomStringBob($txnPaymode, $con) //bob customer reference generation
{
    do {
        $randomNumber = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
        $code = $txnPaymode . "BOB" . $randomNumber;
        // check if already exists in DB
        $checkSql = "SELECT COUNT(*) as cnt FROM fin_online_payment_details WHERE customer_refnum = '$code'";
        $result = mysqli_query($con, $checkSql);
        $row = mysqli_fetch_assoc($result);
    } while ($row['cnt'] > 0); // repeat if duplicate found

    return $code;
}

$customerrefnum = substr(str_shuffle("89745632145632145632"), 0, 12);

$pay_details[] = [
    'insert_id'      => $_POST['lastinsertid'],
    'recordid'       => $recordid,
    'tobeneficiary'  => $tobeneficiary,
    'request_amount' => $toamount,
    'benecode'       => $benecode,
    'to_account'     => $toaccnumber,
    'to_ifsc'        => $toifsc,
    'txnPaymode'     => $txnPaymode ? $txnPaymode : $transfer_type,
    'custUniqRef'    => $custUniqRef,
    'customerrefnum' => $customerrefnum,
    'beneLEI'        => $beneLEI
];
?>

<div class="row">
    <div class="col-lg-5">
        <div class="heading-cls">
            <h5 class="fw-bolder">From :</h5>
            <h5 class="fw-bolder">Bank Name :</h5>
            <h5 class="fw-bolder">Account Number :</h5>
            <h5 class="fw-bolder">Transaction type :</h5>
            <h5 class="fw-bolder">To Account :</h5>
            <h5 class="fw-bolder">Amount :</h5>
            <h5 class="fw-bolder">To Bank:</h5>
            <h5 class="fw-bolder">To Branch :</h5>
            <h5 class="fw-bolder">Account Number :</h5>
            <h5 class="fw-bolder">Ifsc Code :</h5>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="heading-cls">
            <h5><?= $organizationname; ?></h5>
            <h5><?= $formBankName; ?></h5>
            <h5><?= $debitaccount; ?></h5>
            <h5><?= $transfer_type; ?></h5>
            <h5><?= $tobeneficiary; ?></h5>
            <h5><?= $toamount ? $toamount : 'NA'; ?></h5>
            <h5><?= $toBankName; ?></h5>
            <h5><?= $toBankBranch; ?></h5>
            <h5><?= $toaccnumber ? $toaccnumber : 'NA'; ?></h5>
            <h5><?= $toifsc ? $toifsc : 'NA'; ?></h5>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="confirmation text-center">
            <?php if ($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098') { ?>
                <button type="button" class="btn btn-outline btn-primary" onclick="transactionfunction('<?php echo $debitaccount; ?>','<?php echo $customerid; ?>','<?php echo $toaccnumber; ?>','<?php echo $toifsc; ?>','<?php echo $custUniqRef; ?>','<?php echo $toamount ?>','<?php echo $formBankName ?>','<?php echo $recordid ?>','<?php echo $lastinsertid ?>','<?php echo $date ?>','<?php echo $tobeneficiary ?>','<?php echo $transfer_type; ?>');">Confirmation & proceed</button>
            <?php } else if (in_array($debitaccount, ['201002791761', '255502112018'])) {
                // Indusind Bank Batch Account Process
                echo "<button type='button' class='btn btn-outline btn-primary' onclick='batchTransactionIndus(" . json_encode($pay_details) . ", event)'>Confirmation & Proceed IB</button>";

            ?>
            <?php } else if ($debitaccount == '920030057733759') { ?>
                <button type="button" class="btn btn-outline btn-primary" onclick="axistransactionfunction('<?php echo $transfer_type; ?>','<?php echo $debitaccount; ?>','<?php echo $toamount ?>','<?php echo $beneLEI; ?>','<?php echo $tobeneficiary; ?>','<?php echo $toaccnumber; ?>','<?php echo $toifsc; ?>','<?php echo $benecode; ?>','<?php echo $custUniqRef; ?>','<?php echo $txnPaymode; ?>','<?php echo $lastinsertid ?>','<?php echo $recordid ?>');">Confirmation & proceed2</button>
            <?php } else if ($debitaccount == '61500200000013' || $debitaccount == '61500500000028') { ?>
                <button type="button" class="btn btn-outline btn-primary" onclick="bobtransactionfunction('<?php echo $debitaccount; ?>','<?php echo $toamount ?>','<?php echo $tobeneficiary; ?>','<?php echo $toaccnumber; ?>','<?php echo $toifsc; ?>','<?php echo $benecode; ?>','<?php echo $custUniqRef; ?>','<?php echo $txnPaymode; ?>','<?php echo $lastinsertid ?>','<?php echo $recordid ?>','<?php echo $date ?>','<?php echo $remark ?>');">Confirmation & proceed3</button>
            <?php } else if ($debitaccount == '409001644785') { ?>
                <button type="button" class="btn btn-outline btn-primary rblProcessBtn" onclick="rblTransactionFunction('<?php echo $debitaccount; ?>','<?php echo $toifsc; ?>','<?php echo $toaccnumber; ?>','<?php echo $tobeneficiary; ?>','<?php echo $transfer_type ?? $txnPaymode; ?>','<?php echo $toamount ?>','<?php echo $toBankBranch; ?>','<?php echo $toBankName; ?>','<?php echo $lastinsertid ?>','<?php echo $recordid ?>','<?php echo $remark ?>');">Confirmation & Proceed RBL</button>
            <?php } ?>
        </div>
    </div>
</div>

<script type="text/javascript">
    // For Batch Transaction (Indus Bank)
    function batchTransactionIndus(payDetails, event) {
        let payload = {
            orgId: "<?php echo $orgnist; ?>",
            debit_banknameId: "<?php echo $banknameID; ?>",
            debit_bankNm: "<?php echo $formBankName; ?>",
            debitaccount: "<?php echo $debitaccount; ?>",
            transfer_type: "<?php echo $transfer_type; ?>",
            customerid: "<?php echo $customerid; ?>",
            currentdate: "<?php echo $date; ?>",
            batchAmount: "<?= $toamount; ?>",
            batchCount: "1",
            details: payDetails
        };

        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/Api/batch_UAT/batch_transaction.php",
            data: {
                pay_details: JSON.stringify(payload)
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show();
            },
            success: function(response) {
                console.log('Indus Batch Response: ', response);
                // return false;

                let data;
                try {
                    // If it's a string, parse it. If jQuery already parsed it, just use it as-is.
                    data = (typeof response === "string") ? JSON.parse(response) : response;
                } catch (e) {
                    alert("Invalid JSON from transaction.php for bank payment: " + e.message);
                    console.error("JSON Parse Error:", e, response);
                    return;
                }

                console.log('Parse Data: ', data);
                // return false;

                if (data['StatusCode'] == 'R000') {
                    $.ajax({
                        url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/payment_online_update.php",
                        type: "POST",
                        data: {
                            action: "payment_updt_details",
                            transactions: JSON.stringify(data['transactions'])
                        },
                        success: function(updateResp) {
                            if (updateResp == '1') {
                                alert('Payment status updated successfully.');
                            } else {
                                alert('Payment update failed.');
                            }
                            setTimeout(function() {
                                window.location.reload(1);
                            }, 1000);
                        }
                    });
                } else if (data['httpCode'] == 404) {
                    // alert('Error: ' + data['httpMessage'] + ': more information: ' + data['moreInformation'] || 'No transactions processed, please try again!');
                    alert('Error: ' + data['moreInformation'] || 'No transactions processed, please try again!');

                    setTimeout(function() {
                        window.location.reload(1);
                    }, 1000);
                    $('.loader').hide();
                } else {
                    alert(data['StatusDesc'] + ' with status ' + data['StatusCode'] || 'No transactions processed, please try again!');

                    setTimeout(function() {
                        window.location.reload(1);
                    }, 1000);
                    $('.loader').hide();
                }
            },
            error: function(xhr, status, error) {
                alert("AJAX Error: " + error);
                $('.loader').hide();
            }
        });
    }

    // Indusind Single Payment
    function transactionfunction(debitac, customerid, toaccnumber, toifsc, customerrefnum, amount, benbankname, recordid, lastinsertid, currentdate, benename, transfer_type) {
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/Api/transaction.php",
            data: {
                debitac: debitac,
                customerid: customerid,
                toaccnumber: toaccnumber,
                toifsc: toifsc,
                customerrefnum: customerrefnum,
                amount: amount,
                benbankname: benbankname,
                recordid: recordid,
                lastinsertid: lastinsertid,
                currentdate: currentdate,
                benename: benename,
                transfer_type: transfer_type
            },
            cache: false,
            beforeSend: function() {
                // $('.loader').show(); // Assuming that you have some loader defined
                showLoadingOverlay('Please wait while processing');
            },
            success: function(response) {
                var data = jQuery.parseJSON(response);
                if (data['STATUSCODE'] == 'R000') {
                    var iblrefno = data['IBLREFNO'];
                    var recordid = data['recordid'];
                    var lastinsertid = data['lastinsertid'];
                    var statuscode = data['STATUSCODE'];
                    var statusdesc = data['STATUSDESC'];
                    var customerrefnum = data['customerrefnum'];
                    var MakerId = data['MakerId'];
                    var CheckerId = data['CheckerId'];
                    var transaction_date = data['transaction_date'];
                    $.ajax({
                        url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_online_update.php",
                        type: "POST",
                        data: {
                            iblrefno: iblrefno,
                            recordid: recordid,
                            lastinsertid: lastinsertid,
                            statuscode: statuscode,
                            statusdesc: statusdesc,
                            customerrefnum: customerrefnum,
                            MakerId: MakerId,
                            CheckerId: CheckerId,
                            transaction_date: transaction_date,
                        },
                        success: function(response) {
                            if (response == '1') {
                                setTimeout(function() {
                                    window.location.reload(1);
                                }, 1000);
                            } else {
                                setTimeout(function() {
                                    window.location.reload(1);
                                }, 1000);
                            }
                        }
                    });
                } else if (data['STATUSCODE'] == 'R005') {
                    alert('please try again!');
                }
            },
        });
    }

    // Axis transaction process
    function axistransactionfunction(transfer_type, debitac, amount, beneLEI, tobeneficiary, toaccnumber, toifsc, benecode, custUniqRef, txnPaymode, lastid, recordid) {
        var channelId = "SURYAMIPL";
        var corpCode = "SURYAM";
        // if(transfer_type == 'NEFT'){
        //   var txnPaymode = "NE";
        //   var custUniqRef = "NEFTTESTTXNS2";// unique
        // }else if(transfer_type == 'RTGS'){
        //   var txnPaymode = "";
        //   var custUniqRef = "";
        // }
        var txnPaymode = txnPaymode;
        var custUniqRef = custUniqRef;
        var corpAccNum = debitac;
        var currentDate = new Date(); // Define currentDate as a new Date object
        var transactiondate = currentDate.toISOString().split('T')[0]; //YYYY-MM-DD
        var txnAmount = amount;
        var beneLEI = beneLEI;
        var beneName = tobeneficiary;
        var beneCode = benecode; // should fetech from beneficiary details 
        var beneAccNum = toaccnumber;
        var beneAcType = '11';
        var beneCity = '';
        var beneState = '';
        var benePincode = '';
        var beneIfscCode = toifsc;
        var beneBankName = '';
        var txnType = '';
        var lastid = lastid;
        var recordid = recordid;
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/axisbank/transaction.php",
            data: {
                channelId: channelId,
                corpCode: corpCode,
                txnPaymode: txnPaymode,
                custUniqRef: custUniqRef,
                corpAccNum: corpAccNum,
                transactiondate: transactiondate,
                txnAmount: txnAmount,
                beneLEI: beneLEI,
                beneName: beneName,
                beneCode: beneCode,
                beneAccNum: beneAccNum,
                beneAcType: beneAcType,
                beneCity: beneCity,
                beneState: beneState,
                benePincode: benePincode,
                beneIfscCode: beneIfscCode,
                beneBankName: beneBankName,
                txnType: txnType,
                lastid: lastid,
                recordid: recordid
            },
            cache: false,
            beforeSend: function() {
                // $('.loader').show(); 
                // Assuming that you have some loader defined
                showLoadingOverlay('Please wait while processing');
            },
            success: function(response) {
                // console.log('AXIS RESP: ' + response);
                // return false;
                if (confirm(response)) {
                    setTimeout(function() {
                        window.location.reload(1);
                    }, 1000);
                } else {
                    window.location.reload(1);
                }
            },
        });
    }

    // BOB Transation Process
    function bobtransactionfunction(debitac, amount, tobeneficiary, toaccnumber, toifsc, benecode, custUniqRef, txnPaymode, lastid, recordid, date, remarks) {
        var paymentType = txnPaymode;
        var custTxnRef = custUniqRef;
        var debitAcNo = debitac;
        var tranAmount = amount;
        var remitInfo1 = '';
        var beneAccType = '';
        var beneMail = ''
        var beneName = tobeneficiary;
        var beneCode = ''; // should fetech from beneficiary details 
        var beneAccNo = toaccnumber;
        var IFSC = toifsc;
        var lastid = lastid;
        var recordid = recordid;
        var beneID = '';
        var remarks = remarks;
        var isSubmbr = "N";
        var valueDate = date;
        var invDtlReq = 'N';
        var beneAddr1 = '';
        var beneAddr2 = '';
        var beneAddr3 = '';
        var beneMobile = '';
        var enrichment1 = '';
        var enrichment2 = '';
        var enrichment3 = '';
        var enrichment4 = '';
        var enrichment5 = '';
        var reservedfield1 = '';
        var reservedfield2 = '';
        var reservedfield3 = '';
        var reservedfield4 = '';
        var reservedfield5 = '';
        var submbr_Rmtr_Name = '';
        var submbr_Rmtr_Acctype = '';
        var submbr_Rmtr_Purpcd = '';
        var submbr_Rmtr_Accno = '';
        var submbr_Rmtr_Addfld = '';
        var invAmount = '';
        var invDate = '';
        var invDesc = '';
        var invNumber = '';
        var payAmount = '';
        var additionalInvInfo = '';
        var checksum = '';
        var digiSign = '';
        var digiSign2 = '';
        var digiSign3 = '';

        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/bobbank/transaction.php",
            data: {
                custTxnRef: custUniqRef,
                beneAccNo: beneAccNo,
                beneID: beneID,
                beneName: beneName,
                beneAddr1: beneAddr1,
                beneAddr2: beneAddr2,
                beneAddr3: beneAddr3,
                IFSC: IFSC,
                valueDate: valueDate,
                txnDate: valueDate,
                tranAmount: tranAmount,
                remitInfo1: remitInfo1,
                paymentType: txnPaymode,
                beneAccType: beneAccType,
                remarks: remarks,
                beneMail: beneMail,
                beneMobile: beneMobile,
                enrichment1: enrichment1,
                enrichment2: enrichment2,
                enrichment3: enrichment3,
                enrichment4: enrichment4,
                enrichment5: enrichment5,
                reservedfield1: reservedfield1,
                reservedfield2: reservedfield2,
                reservedfield3: reservedfield3,
                reservedfield4: reservedfield4,
                reservedfield5: reservedfield5,
                debitAcNo: debitAcNo,
                isSubmbr: isSubmbr,
                submbr_Rmtr_Name: submbr_Rmtr_Name,
                submbr_Rmtr_Acctype: submbr_Rmtr_Acctype,
                submbr_Rmtr_Purpcd: submbr_Rmtr_Purpcd,
                submbr_Rmtr_Accno: submbr_Rmtr_Accno,
                submbr_Rmtr_Addfld: submbr_Rmtr_Addfld,
                invDtlReq: invDtlReq,
                invAmount: invAmount,
                invDate: invDate,
                invDesc: invDesc,
                invNumber: invNumber,
                payAmount: payAmount,
                additionalInvInfo: additionalInvInfo,
                checksum: checksum,
                digiSign: digiSign,
                digiSign2: digiSign2,
                digiSign3: digiSign3,
                beneCode: beneCode,
                lastid: lastid,
                recordid: recordid
            },
            cache: false,
            beforeSend: function() {
                // $('.loader').show(); // Assuming that you have some loader defined
                showLoadingOverlay('Please wait while processing');
            },
            success: function(response) {
                var data = jQuery.parseJSON(response);
                var dateTime = data.dateTime;
                var statusDesc = data.statusDesc;
                var errorDesc = data.errorDesc;
                var clientCode = data.clientCode;
                var errorCode = data.errorCode;
                var custRef = data.custRef;
                var status = data.status;
                var cmsRef = data.cmsRef;
                var action = "bob_action";
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/payment_online_bob_update.php",
                    type: "POST",
                    data: {
                        dateTime: dateTime,
                        statusDesc: statusDesc,
                        errorDesc: errorDesc,
                        clientCode: clientCode,
                        errorCode: errorCode,
                        custRef: custRef,
                        status: status,
                        action: action,
                        cmsRef: cmsRef,
                        recordid: recordid,
                    },
                    success: function(response) {
                        if (response == '1') {
                            setTimeout(function() {
                                window.location.reload(1);
                            }, 1000);
                        } else {
                            setTimeout(function() {
                                window.location.reload(1);
                            }, 1000);
                        }
                    }
                });
            },
        });
    }


    // RBL Transaction Process
    function rblTransactionFunction(debitac, toifsc, toaccnumber, tobeneficiary, txnPaymode, amount, beneBankBranch, benbankname, lastInsId, recordid, remarks) {
        var Debit_TrnParticulars = '';
        var Debit_PartTrnRmks = '';
        var Ben_IFSC = toifsc;
        var Ben_Acct_No = toaccnumber;
        var Ben_Name = tobeneficiary;
        var Ben_Address = '';
        var Ben_BankName = benbankname;
        var Ben_BankCd = '';
        var Ben_BranchCd = '';
        var Ben_Email = '';
        var Ben_Mobile = '';
        var Ben_TrnParticulars = '';
        var Ben_PartTrnRmks = '';
        var request_amount = amount;
        var mode_of_pay = txnPaymode;

        $.ajax({
            type: "POST",
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/rbl/UAT/RBL_transaction.php",
            data: {
                debitac: debitac,
                Debit_TrnParticulars: Debit_TrnParticulars,
                Debit_PartTrnRmks: Debit_PartTrnRmks,
                Ben_IFSC: Ben_IFSC,
                Ben_Acct_No: Ben_Acct_No,
                Ben_Name: Ben_Name,
                Ben_Address: Ben_Address,
                Ben_BankName: Ben_BankName,
                Ben_BankCd: Ben_BankCd,
                Ben_BranchCd: Ben_BranchCd,
                Ben_Email: Ben_Email,
                Ben_Mobile: Ben_Mobile,
                Ben_TrnParticulars: Ben_TrnParticulars,
                Ben_PartTrnRmks: Ben_PartTrnRmks,
                request_amount: request_amount,
                mode_of_pay: mode_of_pay,
                remarks: remarks
            },
            cache: false,
            beforeSend: function() {
                $('.rblProcessBtn').hide();
                $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(response) {
                // console.log(response);
                try {
                    var data = jQuery.parseJSON(response);
                } catch (e) {
                    console.error("Invalid JSON response:", response);
                    alert("A server error occurred. Please check the console.");
                    $('.loader').hide();
                    $('.rblProcessBtn').show();
                    return false;
                }

                if (data['status'] === 'SUCCESS' || data['status'] === 'INITIATED' || data['status'] === 'ON HOLD' || data['status'] === 'FAILURE') {

                    alert(data['message']);

                    var TranID = data['TranID'] || '';
                    var Corp_ID = data['Corp_ID'] || '';
                    var Maker_ID = data['Maker_ID'] || '';
                    var Checker_ID = data['Checker_ID'] || '';
                    var Approver_ID = data['Approver_ID'] || '';
                    var Resp_cde = data['Resp_cde'] || '';
                    var RefNo = data['RefNo'] || '';
                    var Amount = data['Amount'] || '';
                    var BenIFSC = data['BenIFSC'] || '';
                    var Txn_Time = data['Txn_Time'] || '';
                    var Ben_Acct_No = data['Ben_Acct_No'] || '';

                    // UTRNo will only exist for NEFT/RTGS. For IMPS, you need to save the RRN as the customerrefnum.
                    var UTRNo = data['UTRNo'] || '';
                    var rrn = data['RRN'] || '';
                    var customerRef = (UTRNo !== '') ? UTRNo : rrn;

                    var channelpartnerrefno = data['channelpartnerrefno'] || '';

                    // FIX: Convert "SUCCESS" to "Success" or "INITIATED" to "Initiated"
                    var rawStatus = data['status'];
                    var status = rawStatus.charAt(0).toUpperCase() + rawStatus.slice(1).toLowerCase();

                    var message = data['message'] || '';

                    $.ajax({
                        url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/patty_cash/payment_online_update.php",
                        type: "POST",
                        data: {
                            iblrefno: RefNo,
                            recordid: recordid,
                            lastinsertid: lastInsId,
                            statuscode: status,
                            statusdesc: message,
                            customerrefnum: customerRef, // FIX: Passes UTR for NEFT/RTGS, or RRN for IMPS
                            MakerId: Maker_ID,
                            CheckerId: Checker_ID,
                            transaction_date: Txn_Time,
                        },
                        success: function(dbResponse) {
                            // Reloading whether response is 1 or not based on your original logic
                            if (response == '1') {

                                setTimeout(function() {
                                    window.location.reload(1);
                                }, 1000);
                            } else {
                                setTimeout(function() {
                                    window.location.reload(1);
                                }, 1000);
                            }
                        }
                    });

                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error: ", error);
                alert("Network error while connecting to the server. Error:" + error);
                $('.loader').hide();
                $('.rblProcessBtn').show();
            }
        });
    }

    // End 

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
</script>