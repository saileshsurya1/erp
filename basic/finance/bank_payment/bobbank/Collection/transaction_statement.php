<?php
     require_once('../../../../config.php');
    ini_set("log_errors", 1);
    ini_set("error_log", __DIR__ . "/error_log.txt");
    error_reporting(E_ALL);
    
    
    $encryptedData = "";
    $decryptedData = "";
    
    
    $hexKey = "FFNDEMi8VJgYWk3zXm9hMsyp0Wh3yedG";
    
    $key = $hexKey;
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
        $encryptedData = encryptPayload($innerDataJson, $key, $iv);
        $decencResult = decryptPayload($encryptedData, $key, $iv);
        $requestChecksum = calculateCheckSum($innerDataJson);
        $finalPayload = json_encode([
            "accountStmtReq"  => $encryptedData,
            "checksum" => $requestChecksum
        ], JSON_UNESCAPED_SLASHES);
        
        
        
        $headers = [
            "Content-type: application/json",
            "ClientCode:SURYAINT"
        ];
        // ================= EXECUTE API CALL ================= 
        $ch = curl_init("https://api.barodadiginext.com:4443/olive/publisher/accStatementInquiry");
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $finalPayload,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_TIMEOUT => 300
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($response === false) {
            die("CURL Error: $curlError\n");
        }
        $resArray = json_decode($response, true);
        if (isset($resArray['accountStmtResp'])) {
            // ================= Decrypt Response =================
            $decrypted = decryptPayload($resArray['accountStmtResp'], $key, $iv);
            // JSON invalid hele { add kariba
            if (substr(trim($decrypted), 0, 1) != '{') {
                $decrypted = '{' . trim($decrypted) . '}';
            }
            // $responseArray = json_decode($decrypted, true);
            // if (!empty($responseArray['PaginatedAccountStatement']['transactionDetails'])) {
            //     foreach ($responseArray['PaginatedAccountStatement']['transactionDetails'] as $row) {
            //         $txnId = mysqli_real_escape_string($conn, trim($row['txnId']));
            //         // Check duplicate
            //         $checktxnId = mysqli_query($conn, "SELECT id FROM bank_account_statement WHERE txn_id='$txnId' LIMIT 1");
            //         if (mysqli_num_rows($checktxnId) == 0) {
            //             $pstdDate = date('Y-m-d H:i:s', strtotime($row['pstdDate']));
            //             $txnSrlNo = trim($row['txnSrlNo']);
            //             $txnType = $row['txnType'];
            //             $valueDate = date('Y-m-d', strtotime($row['valueDate']));
            //             $txnDesc = mysqli_real_escape_string($conn, $row['txnDesc']);
            //             $txnAmt = $row['txnAmt'];
            //             $txnDate = date('Y-m-d', strtotime($row['txnDate']));
            //             $txnBalance = $row['txnBalance'];
            //             $txnId = $row['txnId'];
            //             $sql = "INSERT INTO  bank_account_statement
            //                 (pstdDate, txnSrlNo, txnType, val_date, txn_desc, txn_amt, txn_date, txn_bal, txn_id,created_at)
            //                 VALUES
            //                 ('$pstdDate','$txnSrlNo','$txnType','$valueDate','$txnDesc','$txnAmt','$txnDate','$txnBalance','$txnId',NOW())";
                
            //             if (!mysqli_query($con, $sql)) {
            //                 throw new Exception('Main table insert failed: ' . mysqli_error($con));
            //             }
            //         }
            //     }
               
                
            // }
            $responseArray = json_decode($decrypted, true);

            if (!empty($responseArray['PaginatedAccountStatement']['transactionDetails'])) {
            
                $insertCount = 0;
            
                foreach ($responseArray['PaginatedAccountStatement']['transactionDetails'] as $row) {
            
                    $txnId = mysqli_real_escape_string($con, trim($row['txnId']));
            
                    // Check duplicate
                    $checktxnId = mysqli_query($con, "SELECT id FROM bank_account_statement WHERE txn_id='$txnId' LIMIT 1");
            
                    if (mysqli_num_rows($checktxnId) == 0) {
            
                        $pstdDate   = date('Y-m-d H:i:s', strtotime($row['pstdDate']));
                        $txnSrlNo   = trim($row['txnSrlNo']);
                        $txnType    = $row['txnType'];
                        $valueDate  = date('Y-m-d', strtotime($row['valueDate']));
                        $txnDesc    = mysqli_real_escape_string($con, $row['txnDesc']);
                        $txnAmt     = $row['txnAmt'];
                        $txnDate    = date('Y-m-d', strtotime($row['txnDate']));
                        $txnBalance = $row['txnBalance'];
            
                        $sql = "INSERT INTO bank_account_statement
                                (pstdDate, txnSrlNo, txnType, val_date, txn_desc, txn_amt, txn_date, txn_bal, txn_id, created_at)
                                VALUES
                                ('$pstdDate','$txnSrlNo','$txnType','$valueDate','$txnDesc','$txnAmt','$txnDate','$txnBalance','$txnId',NOW())";
            
                        if (!mysqli_query($con, $sql)) {
                            throw new Exception('Main table insert failed: ' . mysqli_error($con));
                        }
            
                        $insertCount++;
                    }
                }
                if ($insertCount > 0) {
                    echo "<script>
                            alert('Transactions inserted successfully.');
                            window.location.href = window.location.pathname;
                          </script>";
                    exit;
                }
                
                if ($insertCount == 0) {
                    echo "<script>
                            alert('No new transactions found.');
                            window.location.href = window.location.pathname;
                          </script>";
                    exit;
                }
            
            } else {
                throw new Exception('No transaction details found in API response.');
            }
            
        } else {
            echo "Unexpected response";
            print_r($resArray);
        }
    }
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