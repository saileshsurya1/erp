<?php 
    require_once('../../../config.php');

    if (isset($_POST['all_records'])) {
        $currentdate = date('d-m-Y');
        $data_records = json_decode($_POST['all_records'], true); //-all array 
        
        $orgId         = $data_records['orgId'] ?? null;
        $debit_banknameId= $data_records['debit_bankname'] ?? null;
        $debitaccount  = $data_records['debitaccount'] ?? null;
        $transfer_type = $data_records['transfer_type'] ?? null; //-NEFT, IFT, IMPS, RTGS
        $tablename     = $data_records['tablename'] ?? null;   //---hr_employee_salary_report table
        $modulename    = $data_records['modulename'] ?? null;
        $mode          = $data_records['mode'] ?? null;  // online payment mode
        $remarks       = $data_records['remarks'] ?? null;
        $min_amt       = $data_records['min_amt'] ?? null;
        $max_amt       = $data_records['max_amt'] ?? null;

        $insrtedRecords = $data_records['insertedRecords'] ?? [];
        //print_r($details); exit;
        if($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098'){
            //$customerid = $data_records['customerid'];
            $customerid = '53036446';
        }else{
            $customerid = '0';
        }

        //-orgnization name 
        $get_org = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$orgId' ");
        $ftch_org = mysqli_fetch_object($get_org);
        $organisation = $ftch_org->organisation;

        // get bank name 
        $getbnkdetails = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$debit_banknameId'");
        $getbnkname = mysqli_fetch_object($getbnkdetails);
        $debit_bankNm = $getbnkname->bankname;
        
        function generateCustomerReference($con) {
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
        function generateReferenceNumber($con, $prefix = "NEFTTESTTXNS") {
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
                $checkSql = "SELECT COUNT(*) as cnt FROM fin_online_payment_details WHERE customer_refnum = '$code'";
                $result = mysqli_query($con, $checkSql);
                $row = mysqli_fetch_assoc($result);

                $attempt++;
            } while ($row['cnt'] > 0);
            return $code;
        }
        function generatertgsReferenceNumber($con, $prefix = "RTGSTRANSACTION") {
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
                $checkSql = "SELECT COUNT(*) as cnt FROM fin_online_payment_details WHERE customer_refnum = '$code'";
                $result = mysqli_query($con, $checkSql);
                $row = mysqli_fetch_assoc($result);

                $attempt++;
            } while ($row['cnt'] > 0);
            return $code;
        }
        function generateiftReferenceNumber($con, $prefix = "IFTTESTTXNS") {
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
                $checkSql = "SELECT COUNT(*) as cnt FROM fin_online_payment_details WHERE customer_refnum = '$code'";
                $result = mysqli_query($con, $checkSql);
                $row = mysqli_fetch_assoc($result);

                $attempt++;
            } while ($row['cnt'] > 0);
            return $code;
        }
        function generateIMPSReferenceNumber($con, $prefix = "IMPSTRANSACTION") {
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
                $checkSql = "SELECT COUNT(*) as cnt FROM fin_online_payment_details WHERE customer_refnum = '$code'";
                $result = mysqli_query($con, $checkSql);
                $row = mysqli_fetch_assoc($result);

                $attempt++;
            } while ($row['cnt'] > 0);
            return $code;
        }
        function generateRandomStringBob($txnPaymode, $con)//bob customer reference generation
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
        
        <div class="p-1 panel-body">
            <div class="form-row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group mb-0">
                        <label>From: </label>
                        <?php echo $organisation; ?>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group mb-0">
                        <label>From Bank: </label>
                        <?php
                        echo $bankNm;
                        ?>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group mb-0">
                        <label>From Account Number: </label>
                        <?php
                        echo $debitaccount;
                        ?>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group mb-0">
                        <label>Transaction type: </label>
                        <?php
                        echo $transfer_type;
                        ?>
                    </div>
                </div>
            </div>
            <!-- </fieldset> -->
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
                        $i=1;
                        $pay_details = [];// Store all pay info

                        if (!empty($insrtedRecords) && is_array($insrtedRecords)) {
                            foreach ($insrtedRecords as $row) {
                                $insert_id      = $row['insert_id']; //-id of this table fin_online_payment_details
                                $paymentid      = $row['payment_id']; //-id of this table hr_employee_salary_report
                                $req_no         = $row['req_no'];  //-req_id of this table hr_employee_salary_report
                                
                                //--Beneficaiary details
                                $emp_id         = $row['emp_id'];
                                $tobeneficiary  = $row['emp_fullname']; //-Beneficaiary Bank Name
                                $request_amount = $row['amount'];
                                $benecode       = $row['benecode'];
                                $to_account     = $row['to_account']; //-Account number to which money will be shared 
                                $to_bank_name   = $row['to_bank_name'];
                                $to_ifsc        = $row['to_ifsc'];
                                $to_branch_name = $row['to_branch_name'];
                                
                                //$customerrefnum = substr(str_shuffle("89745632145632145632"), 0, 12); //-random number
                                $beneLEI = substr(str_shuffle("89745632145632145632"), 0, 20);
                                
                                // --- Generate unique reference per employee ---
                                if($debitaccount == '920030057733759'){
                                    if($transfer_type == 'NEFT'){
                                        $txnPaymode = "NE";
                                        $custUniqRef = generateReferenceNumber($con);// unique
                                    }else if($transfer_type == 'IFTO'){
                                        $txnPaymode = "FT";
                                        $custUniqRef = generateiftReferenceNumber($con);
                                    }else if($transfer_type == 'IMPS'){
                                        $txnPaymode = "PA";
                                        $custUniqRef = generateIMPSReferenceNumber($con);
                                    }else if($transfer_type == 'RTGS'){
                                        $txnPaymode = "RT";
                                        $custUniqRef = generatertgsReferenceNumber($con);
                                    }
                                    $date = date('d-m-Y');
                                }else if($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098'){
                                    //$custUniqRef = $customerrefnum;
                                    $custUniqRef = generateCustomerReference($con);
                                    $txnPaymode = '';
                                    $date = date('d-m-Y');
                                }else if($debitaccount == '61500200000013' || $debitaccount == '61500500000028'){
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
              
                               
                                // collect data for Pay API if both details are present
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
                                        'txnPaymode'     => $txnPaymode,
                                        'custUniqRef'    => $custUniqRef,
                                        'customerrefnum' => $customerrefnum,
                                        'beneLEI'        => $beneLEI
                                    ];
                                }
                                ?>
                                <tr style="text-align: center;">
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $tobeneficiary; ?></td>
                                    <td><?php echo $request_amount; ?></td>
                                    <td><?php echo $benecode; ?></td>
                                    <td><?php echo $to_account;; ?></td>
                                    <td><?php echo $to_bank_name; ?></td>
                                    <td><?php echo $to_ifsc; ?></td>
                                    <td><?php echo $to_branch_name; ?></td>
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
                <!--<button type="button" class="btn btn-outline btn-primary" onclick='transactionfunction(<?php echo json_encode($pay_details); ?>, event)'>Confirmation & proceed</button>-->
                <!--<button type="button" class="btn btn-outline btn-primary" onclick='axistransactionfunction(<?php echo json_encode($pay_details); ?>, event)'>Confirmation & proceed</button>-->
                <button type="button" class="btn btn-outline btn-primary" onclick='bobtransactionfunction(<?php echo json_encode($pay_details); ?>, event)'>Confirmation & proceed</button>
                <?php 
                if($debitaccount == '259692205054' || $debitaccount == '650014140074' || $debitaccount == '650014137098'){
                    ?>
                    <button type="button" class="btn btn-outline btn-primary" onclick='transactionfunction(<?php echo json_encode($pay_details); ?>, event)'>Confirmation & proceed</button>
                <?php } else if($debitaccount == '920030057733759'){ ?>
                    <button type="button" class="btn btn-outline btn-primary" onclick='axistransactionfunction(<?php echo json_encode($pay_details); ?>, event)'>Confirmation & proceed</button>
                <?php } else if ($debitaccount == '61500200000013' || $debitaccount == '61500500000028') { ?>
                    <button type="button" class="btn btn-outline btn-primary" onclick='bobtransactionfunction(<?php echo json_encode($pay_details); ?>, event)'>Confirmation & proceed</button>
                <?php }  ?>
            </div>
            
        </div>
        <script>
            /*
            debitaccount : debitaccount account from which amount is deducted
            debit_banknameId : debit_banknameId bank name from which bank name amount is deducted
            customer_id :  Customer ID shared by company
            */
            function transactionfunction(payDetails, event) {
                let payload = {
                    orgId: "<?php echo $orgId; ?>",
                    debit_banknameId: "<?php echo $debit_banknameId; ?>",
                    debit_bankNm: "<?php echo $debit_bankNm; ?>",
                    debitaccount: "<?php echo $debitaccount; ?>",
                    transfer_type: "<?php echo $transfer_type; ?>",
                    customerid: "<?php echo $customerid; ?>",
                    currentdate: "<?php echo date('Y-m-d'); ?>",
                    details: payDetails
                };

                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/Api/transaction.php",
                    data: { pay_details: JSON.stringify(payload) },
                    cache: false,
                    beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                    },
                    success: function(response){
                        var data = jQuery.parseJSON(response);
                        if (data['STATUSCODE'] == 'R000' && data['result'] == 1) {

                            //  each transaction if needed
                            if (data['transactions'] && data['transactions'].length > 0) {
                                $.each(data['transactions'], function(index, txn) {
                                    /* console.log("Record ID:", txn.recordid);
                                    console.log("Status:", txn.STATUS || txn.status);
                                    console.log("Error:", txn.error || "None");
                                    console.log("Customer Ref:", txn.customerrefnum); */
                                });
                            }

                            $.ajax({
                                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/payment_online_update.php",
                                type: "POST",
                                data: {
                                    action: "payment_updt_details",
                                    transactions: JSON.stringify(data['transactions']) 
                                },
                                success: function (response) {
                                    if (response == '1') {
                                        alert('Payment status updated successfully.');
                                    } else {
                                        alert('Payment update failed.');
                                    }
                                    setTimeout(function () {
                                        window.location.reload();
                                    }, 1000);  
                                }
                            });
                        }else if (data['STATUSCODE'] == 'R005') {
                            alert(data['message'] || 'No transactions processed, please try again!');
                        }
                    },
                    error: function(xhr, status, error) {
                        //$('.loader').hide();
                        alert("AJAX Error: " + error);
                    }
                });
            }
        </script>
        <script>
            function axistransactionfunction(payDetails, event) {
                var currentDate = new Date(); // Define currentDate as a new Date object
                let payload = {
                    channelId: "SURYAMIPL",
                    corpCode: "SURYAM",
                    orgId: "<?php echo $orgId; ?>",
                    corp_banknameId: "<?php echo $debit_banknameId; ?>",
                    corp_bankNm: "<?php echo $debit_bankNm; ?>",
                    corpAccNum: "<?php echo $debitaccount; ?>",
                    transfer_type: "<?php echo $transfer_type; ?>",
                    transactiondate: currentDate.toISOString().split('T')[0], // YYYY-MM-DD
                    beneAcType: "11",
                    beneCity: "",
                    beneState: "",
                    benePincode: "",
                    txnType: "",
                    //beneBankName: "",
                    details: payDetails
                };
            
                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/axisbank/transaction.php",
                    data: { pay_details: JSON.stringify(payload) },
                    cache: false,
                    beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                    },
                    success: function(response) {
                        try {
                            var data = jQuery.parseJSON(response);
                    
                            if (data.status === "completed") {
                                var successCount = 0;
                                var failCount = 0;
                    
                                data.results.forEach(function(item) {
                                    if (item.status === "success") {
                                        successCount++;
                                        console.log("Record", item.recordid, "Success:", item.response);
                                    } else {
                                        failCount++;
                                        console.warn("Record", item.recordid, "Error:", item.message);
                                    }
                                });
                                alert("AXIS Transaction Summary Success.");
                                
                                //alert("AXIS Transaction Summary:\n Success: " + successCount + "\n Failed: " + failCount);
                    
                                // Reload after 1 second delay
                                setTimeout(function () {
                                    window.location.reload(1);
                                }, 1000);
                    
                            } else {
                                alert("Unexpected response format!");
                            }
                    
                        } catch (e) {
                            console.error("Invalid JSON:", response);
                            alert("Invalid response received from server.");
                        }
                    
                        $('.loader').hide();
                    },
                    error: function(xhr, status, error) {
                        alert("AXIS API Error: " + error);
                    }
                });
            }
        </script>
        <script>
            function bobtransactionfunction(payDetails, event) {
                let payload = {
                    orgId: "<?php echo $orgId; ?>",
                    debit_banknameId: "<?php echo $debit_banknameId; ?>",
                    debit_bankNm: "<?php echo $debit_bankNm; ?>",
                    debitaccount: "<?php echo $debitaccount; ?>",
                    transfer_type: "<?php echo $transfer_type; ?>",
                    remitInfo1: "",
                    beneAccType: "",
                    beneMail: "",
                    beneID: "",
                    remarks: "<?php echo $remarks; ?>",
                    isSubmbr: "N",
                    valueDate: "<?php echo date('Y-m-d'); ?>",
                    txnDate: "<?php echo date('Y-m-d'); ?>",
                    invDtlReq: "N",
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
                    reservedfield3 : "",
                    reservedfield4: "",
                    reservedfield5 : "",
                    submbr_Rmtr_Name : "",
                    submbr_Rmtr_Acctype : "",
                    submbr_Rmtr_Purpcd : "",
                    submbr_Rmtr_Accno : "",
                    submbr_Rmtr_Addfld : "",
                    invAmount : "",
                    invDate : "",
                    invDesc : "",
                    invNumber : "",
                    payAmount : "",
                    additionalInvInfo : "",
                    checksum : "",
                    digiSign : "",
                    digiSign2 : "",
                    digiSign3 : "",
                    details: payDetails
                };
            
                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/bobbank/transaction.php",
                    data: { pay_details: JSON.stringify(payload) },
                    cache: false,
                    beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                    },
                    success: function(response) {
                        $('.loader').hide();

                        let data;
                        try {
                            data = JSON.parse(response);
                        } catch (e) {
                            alert("Invalid JSON from transaction.php");
                            console.error("Parse error:", e, response);
                            return;
                        }
                        let updatePayload = {
                            status: data.status, // overall status: SUCCESS / FAILED
                            success_records: data.success_records || [],
                            failed_records: data.failed_records || [],
                            message: data.message || ""
                        };
                        $.ajax({
                            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/bobbank/payment_online_bob_update.php",
                            type: "POST",
                            data: {
                                action: "bob_action",
                                update_data: JSON.stringify(updatePayload)
                            },
                            success: function (resp) {
                                //console.log("payment_online_bob_update.php resp:", resp);
                                if (resp == '1') {
                                    alert('Payment status updated successfully.');
                                } else {
                                    alert('Payment update failed.');
                                }
                                setTimeout(function () {
                                    window.location.reload();
                                }, 1000);
                            },
                            error: function (xhr, status, error) {
                                console.error("Error in payment_online_bob_update.php:", error);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        //$('.loader').hide();
                        alert("AJAX Error: " + error);
                    }
                });
            }
        </script>

        <?php 
    }
?>