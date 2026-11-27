<?php
ini_set("log_errors", 1);
ini_set("error_log", __DIR__ . "/error_log.txt");
error_reporting(E_ALL);
ini_set('max_execution_time', 120); // 120 seconds

$encryptedData = "";
$decryptedData = "";
// $aesKey = "";
$CLIENT_ID      = "a45b582276e9043749383f4843758598";
$CLIENT_SECRET  = "3a88d8bf2b1f86b69d895269450cfc0f";


$hexKey = "BZGS536SHET4634234E4445434243444";
// $hexIV  = "E1E592E87225847C11D948684F3B070D";

$key = $hexKey;
// $iv  = hex2bin($hexIV);
$iv  = "cM5ApI1nitVect0r";



function calculateCheckSum($content)
{
    try {
        return hash('sha256', $content);
    } catch (Exception $e) {
        error_log(
            "Exception in calculateCheckSum : " .
                $e->getMessage()
        );
        return "";
    }
}

// =================encrypting individual passwords
function encryptPayload($plainText, $key, $iv)
{
    $tag = '';

    $cipherText = openssl_encrypt(
        $plainText,
        'AES-256-CBC',
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );

    if ($cipherText === false) {
        throw new Exception('Encryption failed');
    }

    // Append tag with ciphertext
    return base64_encode($cipherText);
}
function decryptPayload($encryptedText, $key, $iv)
{
    $plain = openssl_decrypt(
        base64_decode($encryptedText),
        'AES-256-CBC',
        trim($key),
        OPENSSL_RAW_DATA,
        trim($iv)
    );
    // var_dump($plain);
    return $plain;
}

if (isset($_POST['response'])) {
    $from_date      = date("Y-m-d", strtotime($_POST['from_date']));
    $to_date        = date("Y-m-d", strtotime($_POST['to_date']));
    $demand_account = trim($_POST['demand_account']);

    $multiPayReq = [
        "accNo" => $demand_account,
        "fromDate" => $from_date,
        "toDate" => $to_date,
        "paginationDetail" => [
            "lastTxnDate" => "",
            "lastTxnId" => "",
            "lastTxnSrlNo" => "",
            "lastTxnAmount" => "",
            "lastPstdDate" => "",
        ]
    ];

    $innerDataJson = json_encode($multiPayReq);
    $innerDataJson = substr($innerDataJson, 1, -1);

    // ================= ENCRYPTED REQUEST =================
    $encryptedData = encryptPayload($innerDataJson, $key, $iv);

    // ================= DECRYPTED REQUEST =================
    $decencResult = decryptPayload($encryptedData, $key, $iv);

    // ================= GENERATE CHECKSUM =================
    $requestChecksum = calculateCheckSum($innerDataJson);


    // ================= FINAL PLAYLOAD AS PER BANK DOCUMENTATION =================
    $finalPayload = json_encode([
        "accountStmtReq"  => $encryptedData,
        "checksum" => $requestChecksum
    ], JSON_UNESCAPED_SLASHES);

    // ================= Headers =================
    $headers = [
        "Content-type: application/json",
        "IBL-Client-Id: $CLIENT_ID",
        "IBL-Client-Secret: $CLIENT_SECRET",
        "ClientCode:059361561"
    ];

    // ================= API Call =================
    $ch = curl_init("https://apiuat.bankofbaroda.co.in:4443/olive/publisher/accStatementInquiry");

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $finalPayload,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    //================= CURL Error =================
    if ($response === false) {
        die("CURL Error: $curlError\n");
    }


    // ================= Decode Response =================
    /*$response = '{"accountStmtResp":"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","checksum":"ce0c1d59eb64f0b68d42ca3070c2d7018a1cc05c8d9b7fba7935520afb7355d9"}'; */
    $resArray = json_decode($response, true);

    if (isset($resArray['accountStmtResp'])) {

        // ================= Decrypt Response =================
        $decrypted = decryptPayload($resArray['accountStmtResp'], $key, $iv);

        // JSON invalid hele { add kariba
        if (substr(trim($decrypted), 0, 1) != '{') {
            $decrypted = '{' . trim($decrypted) . '}';
        }

        $responseArray = json_decode($decrypted, true);

        $transactions = $responseArray['PaginatedAccountStatement']['transactionDetails'] ?? [];

        if (!empty($transactions)) {

            try {

                // ================= START TRANSACTION =================
                $con->begin_transaction();

                // ================= ACCOUNT NUMBER =================
                $accNo = $responseArray['PaginatedAccountStatement']['accNo'] ?? $demand_account;

                foreach ($transactions as $txn) {

                    // Get transaction ID from API
                    $txnId = trim($txn['txnId']);

                    // Check whether txn_id already exists
                    $checkStmt = $con->prepare("SELECT id FROM bank_account_statement WHERE txn_id = ? LIMIT 1");
                    $checkStmt->bind_param("s", $txnId);
                    $checkStmt->execute();
                    $result = $checkStmt->get_result();

                    // If txn_id exists, skip this record
                    if ($result->num_rows > 0) {
                        continue;
                    }
                    $txnDate     = date('Y-m-d', strtotime($txn['txnDate']));            // 2026-05-02
                    $txnDateTime = date('Y-m-d H:i:s', strtotime($txn['txnDate']));      // 2026-05-02 00:00:00
                    $valueDate   = date('Y-m-d H:i:s', strtotime($txn['valueDate']));    // 2026-05-02 00:00:00
                    $pstdDate    = date('Y-m-d H:i:s', strtotime($txn['pstdDate']));      // 2026-05-02 12:26:18

                    $chequeNo = null;

                    $insert = $con->prepare("
                        INSERT INTO bank_account_statement
                        (
                            acc_no,
                            txn_id,
                            txn_date,
                            txn_datetime,
                            val_date,
                            txn_desc,
                            cust_ref,
                            txn_amt,
                            txn_bal,
                            txn_type,
                            pstd_date,
                            txn_srl,
                            cheque_no
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");

                    $insert->bind_param(
                        "sssssssssssis",
                        $accNo,
                        $txn['txnId'],
                        $txnDate,
                        $txnDateTime,
                        $valueDate,
                        $txn['txnDesc'],
                        $txn['txnId'],
                        $txn['txnAmt'],
                        $txn['txnBalance'],
                        $txn['txnType'],
                        $pstdDate,
                        $txn['txnSrlNo'],
                        $chequeNo
                    );

                    $insert->execute();
                }

                // ================= COMMIT =================
                $con->commit();

                echo "Data inserted successfully";
            } catch (Exception $e) {

                // ================= ROLLBACK =================
                $con->rollback();

                echo "Transaction failed: " . $e->getMessage();
            }
        } else {
            echo "No transaction data found";
        }
    } else {

        echo "Unexpected response";
        print_r($resArray);
    }
}


// ================= Convert to JSON 
$innerDataJson = json_encode($innerData);
echo "<pre>";
print_r($multiPayReq);
echo "</pre>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Statement Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- CARD -->
                <div class="card shadow-sm border-0">
                    <!-- HEADER -->
                    <div class="card-header bg-primary text-white fw-semibold text-center">
                        Statement Request Form
                    </div>
                    <!-- BODY -->
                    <div class="card-body p-4">

                        <form method="post" id="statementForm">

                            <!-- SECTION TITLE -->
                            <h6 class="text-primary fw-bold mb-3">
                                Statement Details
                            </h6>

                            <div class="row g-3">

                                <!-- FROM DATE -->
                                <div class="col-md-4">
                                    <label class="form-label">From Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="from_date" id="from_date">
                                    <div class="form-text text-danger" id="fromdatemsg"></div>
                                </div>

                                <!-- TO DATE -->
                                <div class="col-md-4">
                                    <label class="form-label">To Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="to_date" id="to_date">
                                    <div class="form-text text-danger" id="todatemsg"></div>
                                </div>

                                <!-- ACCOUNT -->
                                <div class="col-md-4">
                                    <label class="form-label">Demand Account <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="demand_account" id="demand_account" placeholder="Enter Account Number">
                                    <div class="form-text text-danger" id="demandaccountmsg"></div>
                                </div>

                            </div>

                            <!-- BUTTON -->
                            <div class="d-grid mt-4">
                                <button type="submit" name="response" class="btn btn-primary">
                                    Submit Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- RESPONSE BOX -->
                <?php if (!empty($decryptedResponse)) { ?>
                    <div class="card mt-4 shadow-sm border-0">
                        <div class="card-header bg-dark text-white">
                            API Response
                        </div>
                        <div class="card-body">
                            <textarea class="form-control" rows="15" readonly><?php echo htmlspecialchars($decryptedResponse); ?></textarea>
                        </div>
                    </div>
                <?php } ?>

            </div>
        </div>
    </div>
</body>

</html>

<script>
    $(function() {

        // =====================================================================
        // ======================== DATE VALIDATION ============================
        // =====================================================================
        $('#from_date').on('change', function() {
            var from = $(this).val();
            $('#to_date').attr('min', from);
        });

        $('#to_date').on('change', function() {
            var to = $(this).val();
            $('#from_date').attr('max', to);
        });

        // ========================================================================
        // =============== FORM VALIDATION ON SUBMISSION ==========================
        // ========================================================================

        $('#statementForm').on('submit', function(e) {

            let valid = true;

            valid &= validateStatementField("#from_date", "#fromdatemsg", "Please Select From Date", true);
            valid &= validateStatementField("#to_date", "#todatemsg", "Please Select To Date", true);
            valid &= validateStatementField("#demand_account", "#demandaccountmsg", "Please Enter Demand Account", true);

            if (!valid) {
                e.preventDefault();
            }
        });

        // =====================================================================
        // ================ FORM VALIDATION ON CHANGE ==========================
        // =====================================================================

        $("#from_date, #to_date, #demand_account").on("blur change", function() {
            validateStatementField("#from_date", "#fromdatemsg", "Please Select From Date");
            validateStatementField("#to_date", "#todatemsg", "Please Select To Date");
            validateStatementField("#demand_account", "#demandaccountmsg", "Please Enter Demand Account");
        });

        // ======================================================================
        // ================ FUNCTION TO VALIDATE FIELDS =========================
        // ======================================================================
        function validateStatementField(selector, errorSelector, message, showTimeout = false) {

            let value = $(selector).val().trim();

            if (value === "") {

                $(errorSelector).text(message);
                $(selector).css("border", "1px solid #ec1313");

                if (showTimeout) {
                    setTimeout(function() {
                        $(errorSelector).text("");
                        $(selector).css("border", "");
                    }, 6000);
                }

                return false;

            } else {

                $(errorSelector).text("");
                $(selector).css("border", "1px solid #ced4da");
                return true;
            }
        }

        // ======================================================================
        // =================== ALLOW ONLY ALPHANUMERIC INPUT ====================
        // ======================================================================
        $("#demand_account").on("input", function() {
            $(this).val($(this).val().replace(/[^a-zA-Z0-9]/g, ""));
        });
    });
</script>