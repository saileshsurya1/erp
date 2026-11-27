<?php
require_once('../../../config.php');
global $con;
// echo 1;exit;
// Canara Bank Batch Payment Confirmation Details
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

    // /*
    // |--------------------------------------------------------------------------
    // | Build payload for the Canara batch button (same technique as the
    // | single-payment $payloadJson below: htmlspecialchars + ENT_QUOTES so it
    // | can be safely echoed inside a single-quoted onclick="" attribute).
    // |--------------------------------------------------------------------------
    // */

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
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="form-group mb-0">
                    <label>Total Records: </label>
                    <?php echo htmlspecialchars($TotalRecords); ?>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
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
                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_online_canara_update.php",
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
                        showResultAlert(
                            (updateResponse && updateResponse.message) ? updateResponse.message : 'Status update failed.',
                            function() {
                                window.location.reload();
                            }
                        );
                        return;
                    }
                    hideLoadingOverlay();
                    $('#confirmationModal').modal('hide');
                    showResultAlert(updateResponse.message || 'Status updated successfully',
                        function() {
                            window.location.reload();
                        }
                    );
                },
                error: function(xhr, status, err) {
                    hideLoadingOverlay();
                    showResultAlert('Update Status failed!<br>' + 'Status: ' + status + '<br>Error: ' + err + '<br>Response: ' + xhr.responseText,
                        function() {
                            window.location.reload();
                        }
                    );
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


        // old one before initiation part 17.09 .2026
        // function transactionfunction_canaraBnk(payload) {
        //     console.log("Canara Payload:", payload);
        //     $.ajax({
        //         type: 'POST',
        //         url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_online_canara_update.php",
        //         data: {
        //             action: 'canara_update_BatchIdStatus_dtls',
        //             updt_pay_details: JSON.stringify(payload)
        //         },
        //         cache: false,
        //         dataType: 'json',
        //         beforeSend: function() {
        //             $('#btn_canara_confirm_proceed').prop('disabled', true).text('Processing...');
        //             showLoadingOverlay('Updating BatchRequestID payment status...');
        //         },
        //         success: function(updateResponse) {
        //             try {
        //                 if (!updateResponse || updateResponse.result != '1') {
        //                     throw new Error(updateResponse.message || 'Status update failed.');
        //                 }
        //             } catch (e) {
        //                 hideLoadingOverlay();
        //                 showResultAlert(e.message,
        //                     function() {
        //                         window.location.reload();
        //                     }
        //                 );
        //                 return;
        //             }
        //             //--- CANARA BATCH INITIATION
        //             updateLoadingText('Connecting to Canara Bank Batch Initiation...');
        //             $.ajax({
        //                 type: 'POST',
        //                 url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/canara/Production/batch_Initiation.php",
        //                 data: {
        //                     pay_details: JSON.stringify(payload)
        //                 },
        //                 cache: false,
        //                 dataType: 'json',
        //                 success: function(resp_initiation) {
        //                     //---SAVE BANK RESPONSE
        //                     updateLoadingText('Saving bank response...');
        //                     $.ajax({
        //                         type: 'POST',
        //                         url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_batch_onlinepaymnt/expense_btch_paymnt/payment_online_canara_update.php",
        //                         data: {
        //                             action: 'save_canara_bank_response',
        //                             bank_response: JSON.stringify(resp_initiation),
        //                             pay_details: JSON.stringify(payload)
        //                         },
        //                         cache: false,
        //                         dataType: 'json',
        //                         success: function(saveResp) {
        //                             hideLoadingOverlay();
        //                             //---- DATABASE SAVE FAILED
        //                             if (!saveResp || saveResp.result_data != 1) {
        //                                 $('#confirmationModal').modal('hide');
        //                                 showResultAlert(saveResp && saveResp.message_data ? saveResp.message_data : 'Database transaction failed.',
        //                                     function() {
        //                                         window.location.reload();
        //                                     }
        //                                 );
        //                                 return;
        //                             }
        //                             //------- BANK RESULT
        //                             var bankResult = parseInt(resp_initiation.result);
        //                             $('#confirmationModal').modal('hide');
        //                             if (bankResult === 1) {
        //                                 showResultAlert('<b>Payment Successful.</b><br><br>' + (resp_initiation.message || ''),
        //                                     function() {
        //                                         window.location.reload();
        //                                     }
        //                                 );

        //                             } else {
        //                                 showResultAlert(
        //                                     resp_initiation.message ||
        //                                     'Bank returned an unexpected response.',
        //                                     function() {
        //                                         window.location.reload();
        //                                     }
        //                                 );
        //                             }

        //                         },
        //                         error: function() {
        //                             hideLoadingOverlay();
        //                             showResultAlert('Unable to save bank response in database.',
        //                                 function() {
        //                                     window.location.reload();
        //                                 }
        //                             );
        //                         }
        //                     });
        //                 },
        //                 error: function(xhr, status, err) {
        //                     hideLoadingOverlay();
        //                     showResultAlert('Server error while contacting bank API. Please try again.',
        //                         function() {
        //                             window.location.reload();
        //                         }
        //                     );
        //                 }
        //             });
        //         },
        //         error: function(xhr, status, err) {
        //             hideLoadingOverlay();
        //             showResultAlert('Update Status failed!<br>' + 'Status: ' + status + '<br>Error: ' + err + '<br>Response: ' + xhr.responseText,
        //                 function() {
        //                     window.location.reload();
        //                 }
        //             );
        //         }
        //     });
        // }
    </script>

    <?php

    exit;
}

// Other Bank Payment Confirmation Details (AXIS, BOB, INDUSIND SINGLE & BATCH, etc.)
if (isset($_POST['action']) && $_POST['action'] == 'payment_onlineconfrmtn') {
    try {

        $currentdate = date('d-m-Y');

        if (empty($_POST['all_records'])) {
            throw new Exception("No records provided for payment confirmation.");
        }

        $data_records = json_decode($_POST['all_records'], true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON data provided: " . json_last_error_msg());
        }

        $orgId         = $data_records['orgId'] ?? null;
        $debit_banknameId = $data_records['debit_bankname'] ?? null;
        $debitaccount  = $data_records['debitaccount'] ?? null;
        $transfer_type = $data_records['transfer_type'] ?? null;
        $tablename     = $data_records['tablename'] ?? null;
        $modulename    = $data_records['modulename'] ?? null;
        $requestedAmount = $data_records['requestamount'] ?? null;
        $totalRecords  = $data_records['total_number'] ?? 0;
        $mode          = $data_records['mode'] ?? null;
        $remarks       = $data_records['remarks'] ?? null;
        $min_amt       = $data_records['min_amt'] ?? null;
        $max_amt       = $data_records['max_amt'] ?? null;

        $insrtedRecords = $data_records['insertedRecords'] ?? [];

        if (in_array($debitaccount, ['259692205054', '650014140074', '650014137098'])) {
            $customerid = '53036446';
        } else {
            $customerid = '0';
        }



        // Fetch organization name 
        $get_org = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$orgId'");
        if (!$get_org) {
            throw new Exception("Failed to fetch organization details: " . mysqli_error($con));
        }

        $ftch_org = mysqli_fetch_object($get_org);
        $organisation = $ftch_org ? $ftch_org->organisation : 'Unknown Organization';

        // Fetch bank name 
        $getbnkdetails = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$debit_banknameId'");
        if (!$getbnkdetails) {
            throw new Exception("Failed to fetch bank details: " . mysqli_error($con));
        }
        $getbnkname = mysqli_fetch_object($getbnkdetails);
        $debit_bankNm = $getbnkname ? $getbnkname->bankname : 'Unknown Bank';

        // print_r($insrtedRecords); exit;

    ?>

        <div class="p-1 panel-body">
            <div class="form-row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group mb-0">
                        <label>From: </label>
                        <?php echo htmlspecialchars($organisation); ?>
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
                        <label>Transaction type: </label>
                        <?php echo htmlspecialchars($transfer_type); ?>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group mb-0">
                        <label>Total Amount: </label>
                        <?php echo htmlspecialchars($requestedAmount); ?>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group mb-0">
                        <label>Total Record: </label>
                        <?php echo htmlspecialchars($totalRecords); ?>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
            <h5 class="m-1"><b style="color: #2bc59b;">Beneficiary Details</b></h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Beneficiary Name</th>
                            <th>Amount</th>
                            <th>Benecode</th>
                            <th>Account Number</th>
                            <th>Bank Name</th>
                            <th>IFSC/SWIFT Code</th>
                            <th>Branch Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $pay_details = [];

                        if (!empty($insrtedRecords) && is_array($insrtedRecords)) {
                            foreach ($insrtedRecords as $row) {
                                // Extract Data
                                $insert_id      = $row['insert_id'] ?? '';
                                $paymentid      = $row['payment_id'] ?? '';
                                $req_no         = $row['req_no'] ?? '';
                                $emp_id         = $row['emp_id'] ?? '';
                                $tobeneficiary  = $row['emp_fullname'] ?? '';
                                $request_amount = $row['amount'] ?? '';
                                $benecode       = $row['benecode'] ?? '';
                                $to_account     = $row['to_account'] ?? '';
                                $to_bank_name   = $row['to_bank_name'] ?? '';
                                $to_ifsc        = $row['to_ifsc'] ?? '';
                                $to_branch_name = $row['to_branch_name'] ?? '';

                                $customerrefnum = substr(str_shuffle("89745632145632145632"), 0, 12);
                                $beneLEI = substr(str_shuffle("89745632145632145632"), 0, 20);

                                $custUniqRef = '';
                                $txnPaymode = '';

                                if ($debitaccount == '920030057733759') {
                                    if ($transfer_type == 'NEFT') {
                                        $txnPaymode = "NE";
                                        $custUniqRef = generateReferenceNumber($con);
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
                                } else if (in_array($debitaccount, ['259692205054', '650014140074', '650014137098'])) {
                                    $custUniqRef = generateCustomerReference($con);
                                } else if (in_array($debitaccount, ['61500200000013', '61500500000028'])) {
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
                                }

                                if ($benecode != '' && !empty($to_account)) {
                                    $pay_details[] = [
                                        'insert_id'      => $insert_id,
                                        'recordid'       => $paymentid,
                                        'emp_id'         => $emp_id,
                                        'tobeneficiary'  => $tobeneficiary,
                                        'request_amount' => $request_amount,
                                        'benecode'       => $benecode,
                                        'to_account'     => $to_account,
                                        'to_bank_name'   => $to_bank_name,
                                        'to_ifsc'        => $to_ifsc,
                                        'to_branch_name' => $to_branch_name,
                                        'txnPaymode'     => $txnPaymode ? $txnPaymode : $transfer_type,
                                        'custUniqRef'    => $custUniqRef,
                                        'customerrefnum' => $customerrefnum,
                                        'beneLEI'        => $beneLEI
                                    ];
                                }
                        ?>
                                <tr style="text-align: center;">
                                    <td><?= $i++; ?></td>
                                    <td><?= htmlspecialchars($tobeneficiary); ?></td>
                                    <td><?= htmlspecialchars($request_amount); ?></td>
                                    <td><?= htmlspecialchars($benecode); ?></td>
                                    <td><?= htmlspecialchars($to_account); ?></td>
                                    <td><?= htmlspecialchars($to_bank_name); ?></td>
                                    <td><?= htmlspecialchars($to_ifsc); ?></td>
                                    <td><?= htmlspecialchars($to_branch_name); ?></td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center text-danger'>No records found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="text-center">
                <?php
                // Assign buttons based on account
                if (in_array($debitaccount, ['259692205054', '650014140074', '650014137098'])) {
                    echo "<button type='button' class='btn btn-outline btn-primary' onclick='transactionfunction(" . json_encode($pay_details) . ", event)'>Confirmation & Proceed </button>";
                } else if ($debitaccount == '920030057733759') {
                    echo "<button type='button' class='btn btn-outline btn-primary' onclick='axistransactionfunction(" . json_encode($pay_details) . ", event)'>Confirmation & Proceed Axis</button>";
                } else if (in_array($debitaccount, ['61500200000013', '61500500000028'])) {
                    echo "<button type='button' class='btn btn-outline btn-primary' onclick='bobtransactionfunction(" . json_encode($pay_details) . ", event)'>Confirmation & Proceed BOB</button>";
                }

                // For Indus Bank Batch transaction new condition will added here and function will be batchTransactionIndus()
                ?>
            </div>
        </div>

        <!-- Scripts with Try-Catch wrapped JSON parsing -->
        <script>
            // For Batch Transaction (Indus Bank)
            function batchTransactionIndus(payDetails, event) {
                let payload = {
                    orgId: "<?php echo $orgId; ?>",
                    debit_banknameId: "<?php echo $debit_banknameId; ?>",
                    debit_bankNm: "<?php echo $debit_bankNm; ?>",
                    debitaccount: "<?php echo $debitaccount; ?>",
                    transfer_type: "<?php echo $transfer_type; ?>",
                    customerid: "<?php echo $customerid; ?>",
                    currentdate: "<?php echo date('Y-m-d'); ?>",
                    batchAmount: "<?= $requestedAmount; ?>",
                    batchCount: "<?= $totalRecords; ?>",
                    details: payDetails
                };

                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/Api/batch_UAT/batch_transaction.php",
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
                            data = JSON.parse(response);
                        } catch (e) {
                            alert("Invalid response from server.");
                            console.error("JSON Parse Error:", e, response);
                            $('.loader').hide();
                            return;
                        }
                        console.log('Parse Data: ', data['StatusCode']);
                        // return false;

                        if (data['StatusCode'] == 'R000') {
                            $.ajax({
                                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/payment_online_update.php",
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
                                        window.location.reload();
                                    }, 1000);
                                }
                            });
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

            // For Single Transaction (Indus Bank)
            function transactionfunction(payDetails, event) {
                let payload = {
                    orgId: "<?php echo $orgId; ?>",
                    debit_banknameId: "<?php echo $debit_banknameId; ?>",
                    debit_bankNm: "<?php echo $debit_bankNm; ?>",
                    debitaccount: "<?php echo $debitaccount; ?>",
                    transfer_type: "<?php echo $transfer_type; ?>",
                    customerid: "<?php echo $customerid; ?>",
                    currentdate: "<?php echo date('Y-m-d'); ?>",
                    batchAmount: "<?= $requestedAmount; ?>",
                    batchCount: "<?= $totalRecords; ?>",
                    details: payDetails
                };

                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/Api/transaction.php",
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
                            data = JSON.parse(response);
                        } catch (e) {
                            alert("Invalid response from server.");
                            console.error("JSON Parse Error:", e, response);
                            $('.loader').hide();
                            return;
                        }
                        console.log('Parse Data: ', data['StatusCode']);
                        // return false;

                        if (data['STATUSCODE'] == 'R000') {
                            $.ajax({
                                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/payment_online_update.php",
                                type: "POST",
                                data: {
                                    action: "payment_updt_details",
                                    transactions: JSON.stringify(data['transactions'])
                                },
                                success: function(updateResp) {
                                    if (updateResp == '1') {
                                        // Hide the button that the user clicked
                                        if (event && event.target) {
                                            $(event.target).hide();
                                        }
                                        alert('Payment status updated successfully.');
                                    } else {
                                        alert('Payment update failed.');
                                    }
                                    setTimeout(function() {
                                        window.location.reload();
                                    }, 1000);
                                }
                            });
                        } else {
                            alert(data['message'] + ' with status ' + data['STATUSCODE'] || 'No transactions processed, please try again!');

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

            function axistransactionfunction(payDetails, event) {
                var currentDate = new Date();
                let payload = {
                    channelId: "SURYAMIPL",
                    corpCode: "SURYAM",
                    orgId: "<?php echo $orgId; ?>",
                    corp_banknameId: "<?php echo $debit_banknameId; ?>",
                    corp_bankNm: "<?php echo $debit_bankNm; ?>",
                    corpAccNum: "<?php echo $debitaccount; ?>",
                    transfer_type: "<?php echo $transfer_type; ?>",
                    transactiondate: currentDate.toISOString().split('T')[0],
                    beneAcType: "11",
                    beneCity: "",
                    beneState: "",
                    benePincode: "",
                    txnType: "",
                    details: payDetails
                };
                console.log('axis pay details', payload);
                // return false;

                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/axisbank/transaction.php",
                    data: {
                        pay_details: JSON.stringify(payload)
                    },
                    cache: false,
                    beforeSend: function() {
                        $('.loader').show();
                    },
                    success: function(response) {
                        let data;
                        try {
                            // Check if jQuery already parsed it into an object
                            data = (typeof response === "string") ? JSON.parse(response) : response;
                        } catch (e) {
                            alert("Invalid response received from server.");
                            console.error("JSON Parse Error:", e, response);
                            $('.loader').hide();
                            return;
                        }

                        if (data.status === "completed") {
                            var successCount = 0;
                            var failCount = 0;

                            // Loop through the results array we generated in PHP
                            data.results.forEach(function(item) {
                                if (item.status === "success") {
                                    successCount++;
                                    console.log("Record", item.recordid, "Success:", item.response);
                                } else {
                                    failCount++;
                                    console.warn("Record", item.recordid, "Error:", item.message);
                                }
                            });

                            alert("AXIS Transaction Summary:\n Success: " + successCount + "\n Failed: " + failCount);

                            setTimeout(function() {
                                window.location.reload(1);
                            }, 1000);
                        } else {
                            alert("Unexpected response format!");
                        }
                        $('.loader').hide();
                    },
                    error: function(xhr, status, error) {
                        alert("AXIS API Error: " + error);
                        $('.loader').hide();
                    }
                });
            }

            function bobtransactionfunction(payDetails, event) {
                let payload = {
                    orgId: "<?php echo $orgId; ?>",
                    debit_banknameId: "<?php echo $debit_banknameId; ?>",
                    debit_bankNm: "<?php echo $debit_bankNm; ?>",
                    debitaccount: "<?php echo $debitaccount; ?>",
                    transfer_type: "<?php echo $transfer_type; ?>",
                    remarks: "<?php echo $remarks; ?>",
                    valueDate: "<?php echo date('Y-m-d'); ?>",
                    txnDate: "<?php echo date('Y-m-d'); ?>",
                    isSubmbr: "N",
                    invDtlReq: "N",
                    remitInfo1: "",
                    beneAccType: "",
                    beneMail: "",
                    beneID: "",
                    beneAddr1: "",
                    beneAddr2: "",
                    beneAddr3: "",
                    beneMobile: "",
                    enrichment1: "",
                    enrichment2: "",
                    enrichment3: "",
                    enrichment4: "",
                    enrichment5: "",
                    reservedfield1: "",
                    reservedfield2: "",
                    reservedfield3: "",
                    reservedfield4: "",
                    reservedfield5: "",
                    submbr_Rmtr_Name: "",
                    submbr_Rmtr_Acctype: "",
                    submbr_Rmtr_Purpcd: "",
                    submbr_Rmtr_Accno: "",
                    submbr_Rmtr_Addfld: "",
                    invAmount: "",
                    invDate: "",
                    invDesc: "",
                    invNumber: "",
                    payAmount: "",
                    additionalInvInfo: "",
                    checksum: "",
                    digiSign: "",
                    digiSign2: "",
                    digiSign3: "",
                    details: payDetails
                };

                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/bobbank/transaction.php",
                    data: {
                        pay_details: JSON.stringify(payload)
                    },
                    cache: false,
                    beforeSend: function() {
                        $('.loader').show();
                    },
                    success: function(response) {
                        console.log('BOB MULTI PAYMENT: ', response);
                        $('.loader').hide();
                        let data;

                        try {
                            // If it's a string, parse it. If jQuery already parsed it, just use it as-is.
                            data = (typeof response === "string") ? JSON.parse(response) : response;
                        } catch (e) {
                            alert("Invalid JSON from transaction.php for BOB bank payment: " + e.message);
                            console.error("JSON Parse Error:", e, response);
                            return;
                        }

                        let updatePayload = {
                            status: data.status,
                            success_records: data.success_records || [],
                            failed_records: data.failed_records || [],
                            message: data.message || ""
                        };

                        console.log("Updated Payloads for Update:", updatePayload);

                        $.ajax({
                            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/bobbank/payment_online_bob_update.php",
                            type: "POST",
                            data: {
                                action: "bob_action",
                                update_data: JSON.stringify(updatePayload)
                            },
                            success: function(resp) {
                                if (resp == '1') {
                                    // Hide the button that the user clicked
                                    if (event && event.target) {
                                        $(event.target).hide();
                                    }
                                    alert('Payment status updated successfully.');
                                } else {
                                    alert('Payment update failed.');
                                }
                                setTimeout(function() {
                                    window.location.reload();
                                }, 1000);
                            },
                            error: function(xhr, status, error) {
                                console.error("Error in update:", error);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        alert("AJAX Error: " + error);
                        $('.loader').hide();
                    }
                });
            }
        </script>
<?php
    } catch (Exception $e) {
        // This catch block handles any DB failures, missing payload data, or JSON decode errors gracefully.
        echo "<div class='alert alert-danger m-3 p-3 text-center'><strong>System Error:</strong> " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    exit;
}




// /*
// |--------------------------------------------------------------------------
// | NORMAL SINGLE PAYMENT FLOW  BACKUP CODE WILL BE KEPT HERE FOR REFERENCE
// |--------------------------------------------------------------------------
// */
$orgnist = $_POST['orgnist'];
$bankname = $_POST['bankname'];
$debitaccount = $_POST['debitaccount'];
if ($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098') {
    //$customerid = $_POST['customerid'];
    $customerid = '53036446';
} else {
    $customerid = '0';
}
$tobeneficiary = $_POST['tobeneficiary'];
$toamount = $_POST['toamount'];
$transfer_type = $_POST['transfer_type'];
$toaccnumber = $_POST['toaccnumber'];
$toifsc = $_POST['toifsc'];
$benecode = $_POST['benecode'];
$remark = $_POST['remark'];
// get organization name 
$getorgdetails = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE id = '" . $orgnist . "'");
$getorgname = mysqli_fetch_object($getorgdetails);
$organizationname = $getorgname->organisation;
// get bank name 
$getbnkdetails = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE id = '" . $bankname . "'");
$getbnkname = mysqli_fetch_object($getbnkdetails);
$bankname = $getorgname->bankname;
$custUniqRef = '';
function generateCustomerReference($con)
{
    $attempt = 0;
    $maxAttempts = 15;
    $count = 0;

    do {
        // Generate a 12-digit random number (improved)
        $custUniqRef = str_pad(mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT);

        // Check if it already exists
        $checkSql = "SELECT COUNT(*) AS cnt 
                         FROM fin_online_payment_details 
                         WHERE customer_refnum = '$custUniqRef'";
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
$txnPaymode = '';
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
?>
<div class="row">
    <div class="col-lg-6">
        <div class="heading-cls">
            <h5 class="fw-bolder">From :</h5>
            <h5 class="fw-bolder">Bank Name :</h5>
            <h5 class="fw-bolder">Account Number :</h5>
            <h5 class="fw-bolder">Transaction type :</h5>
            <h5 class="fw-bolder">To Account :</h5>
            <h5 class="fw-bolder">Amount :</h5>
            <h5 class="fw-bolder">Account Number :</h5>
            <h5 class="fw-bolder">Ifsc Code :</h5>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="heading-cls">
            <h5><?php echo $organizationname; ?></h5>
            <h5><?php echo $bankname; ?></h5>
            <h5><?php echo $debitaccount; ?></h5>
            <h5><?php echo $transfer_type; ?></h5>
            <h5><?php echo $tobeneficiary; ?></h5>
            <h5><?php echo $toamount ? $toamount : 'NA'; ?></h5>
            <h5><?php echo $toaccnumber ? $toaccnumber : 'NA'; ?></h5>
            <h5><?php echo $toifsc ? $toifsc : 'NA'; ?></h5>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="confirmation text-center">
            <?php
            if (
                $debitaccount == '259692205054' ||
                $debitaccount == '650014140074' ||
                $debitaccount == '650014137098'
            ) { ?>
                <button type="button" class="btn btn-outline btn-primary" onclick="transactionfunction('<?php echo $debitaccount; ?>','<?php echo $customerid; ?>','<?php echo $toaccnumber; ?>','<?php echo $toifsc; ?>','<?php echo $custUniqRef; ?>','<?php echo $toamount ?>','<?php echo $bankname ?>','<?php echo $recordid ?>','<?php echo $lastinsertid ?>','<?php echo $date ?>','<?php echo $tobeneficiary ?>','<?php echo $transfer_type; ?>');">Confirmation & proceed</button>
            <?php } else if ($debitaccount == '920030057733759') { ?>
                <!-- AXIS BANK -->
                <button type="button" class="btn btn-outline btn-primary" onclick="axistransactionfunction('<?php echo $transfer_type; ?>','<?php echo $debitaccount; ?>','<?php echo $toamount ?>','<?php echo $beneLEI; ?>','<?php echo $tobeneficiary; ?>','<?php echo $toaccnumber; ?>','<?php echo $toifsc; ?>','<?php echo $benecode; ?>','<?php echo $custUniqRef; ?>','<?php echo $txnPaymode; ?>','<?php echo $lastinsertid ?>','<?php echo $recordid ?>');">Confirmation & proceed2</button>
            <?php } else if (
                $debitaccount == '61500200000013' ||
                $debitaccount == '61500500000028'
            ) { ?>
                <!-- BOB BANK -->
                <button type="button" class="btn btn-outline btn-primary" onclick="bobtransactionfunction('<?php echo $debitaccount; ?>','<?php echo $toamount ?>','<?php echo $tobeneficiary; ?>','<?php echo $toaccnumber; ?>','<?php echo $toifsc; ?>','<?php echo $benecode; ?>','<?php echo $custUniqRef; ?>','<?php echo $txnPaymode; ?>','<?php echo $lastinsertid ?>','<?php echo $recordid ?>','<?php echo $date ?>','<?php echo $remark ?>');">Confirmation & proceed3</button>
            <?php } ?>
        </div>
    </div>
</div>

<script type="text/javascript">
    //   /*
    //   debitac : debit account from which amount is deducted
    //   customerid :  Customer ID shared by company
    //   toaccnumber : Account number to which money will be shared 
    //   toifsc :  beneficiary Ifsc code
    //   customerrefnum : random number
    //   amount : Amount 
    //   benbankname : Beneficaiary Bank Name
    //   recordid : record id 
    //   lastinsertid :  last insert id 
    //   currentdate : Current Date
    //   transfer_type : transfer type (imps/rtgs)
    //   */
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
                $('.loader').show(); // Assuming that you have some loader defined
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
                $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(response) {
                setTimeout(function() {
                    window.location.reload(1);
                }, 1000);
            },
        });
    }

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
                $('.loader').show(); // Assuming that you have some loader defined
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
</script>