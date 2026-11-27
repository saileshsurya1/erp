<?php 
    require_once('../../../../config.php');
    require_once('payment_ajax.php');
    // print_r($_POST);exit;


    // Array ( [action] => Batch_payment_onlineconfrmtn [all_records] => {"orgId":"4","debit_bankname":"47","debitaccount":"7413761290","customerid":"53036446","tablename":"fin_all_pay_request","modulename":"Supplier","total_toamount":"32.00","total_number":"2","mode":"online","remarks":"rtegreter","insertedRecords":[{"insert_id":8867,"payment_id":"211","req_number":"S/PR16","emp_id":"1069","bene_ficiary_name":"JANMJAYA BALASORE","requestamount":"2.00","benecode":"ERP00370531069","to_account":"9876543210123","to_bank_name":"hjfjk","to_ifsc":"SJHJFJKFY","to_branch_name":"jfjjhh","to_subtype":"","transfer_type":"NEFT","min_amt":0,"max_amt":40000},{"insert_id":8868,"payment_id":"356","req_number":"SPR/38846","emp_id":"1069","bene_ficiary_name":"JANMJAYA BALASORE","requestamount":"30.00","benecode":"ERP00370531069","to_account":"9876543210123","to_bank_name":"hjfjk","to_ifsc":"SJHJFJKFY","to_branch_name":"jfjjhh","to_subtype":"","transfer_type":"NEFT","min_amt":0,"max_amt":40000}],"BatchRequestID":"56767567567344","ExternalReferenceNo":"CANAREF202607291520242333","TotalRecords":"2","SumAmount":"12","txnList":[]} ) 


    
    $action = $_REQUEST['action'];
    if ($action === "Batch_payment_onlineconfrmtn") {
        $currentdate = date('d-m-Y');
        $allRecords = json_decode($_POST['all_records'], true); //-all array 
        
        $orgId         = $allRecords['orgId'] ?? null;
        $debit_banknameId= $allRecords['debit_bankname'] ?? null;
        $debitaccount  = $allRecords['debitaccount'] ?? null;
        $tablename     = $allRecords['tablename'] ?? null;   //---exp_payment_request table
        $modulename    = $allRecords['modulename'] ?? null;
        $mode          = $allRecords['mode'] ?? null;  // online payment mode
        $total_toamount= $allRecords['total_toamount'] ?? null;
        $total_record  = $allRecords['total_number'] ?? null;
        $remarks       = $allRecords['remarks'] ?? null;

        $insrtedRecords = $allRecords['insertedRecords'] ?? []; // array of rows 

        // Canara Bank API response
        $BatchRequestID      = $allRecords['BatchRequestID'];
        $ExternalReferenceNo = $allRecords['ExternalReferenceNo'];
        $TotalRecords        = $allRecords['TotalRecords'];
        $SumAmount           = $allRecords['SumAmount'];
        $txnList             = $allRecords['txnList']; // saare TxnRefNo

        //-orgnization name 
        $get_org = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$orgId' ");
        $ftch_org = mysqli_fetch_object($get_org);
        $organisation = $ftch_org->organisation;

        // get bank name 
        $getbnkdetails = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$debit_banknameId'");
        $getbnkname = mysqli_fetch_object($getbnkdetails);
        $debit_bankNm = $getbnkname->bankname;
       
        ?>
        
        <div class="p-1 panel-body">
            <div class="form-row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group mb-0">
                        <label>Batch Request ID: </label>
                        <?php echo $BatchRequestID; ?>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group mb-0">
                        <label>External Reference No.: </label>
                        <?php echo $ExternalReferenceNo; ?>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group mb-0">
                        <label>Total Records: </label>
                        <?php echo $TotalRecords; ?>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group mb-0">
                        <label>Sum Amount: </label>
                        <?php echo $SumAmount; ?>
                    </div>
                </div>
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
                        echo $debit_bankNm;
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
                                $paymentid      = $row['payment_id']; //-id of this table exp_payment_request
                                $req_number     = $row['req_number'];  //-req_id of this table exp_payment_request
                                
                                //--Beneficaiary details
                                $emp_id         = $row['emp_id'];
                                $tobeneficiary  = $row['bene_ficiary_name']; //-Beneficaiary Bank Name
                                $request_amount = $row['requestamount'];
                                $benecode       = $row['benecode'];
                                $to_account     = $row['to_account']; //-Account number to which money will be shared 
                                $to_bank_name   = $row['to_bank_name'];
                                $to_ifsc        = $row['to_ifsc'];
                                $to_branch_name = $row['to_branch_name'];
                                $to_subtype     = $row['to_subtype'];
                                $transfer_type  = $row['transfer_type'];
                                // collect data for Pay API if both details are present
                                if ($benecode != '' && !empty($to_account)) {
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
                                'ExternalReferenceNo'=> $ExternalReferenceNo,
                                'details'            => $pay_details
                            ];
                        } else {
                            echo "<tr><td colspan='8' class='text-center text-danger'>No records found.</td></tr>";
                        }
                        
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="text-center">
                <!-- <button type="button" class="btn btn-outline btn-primary" onclick='transactionfunction(<?php //echo json_encode($pay_details); ?>, event)'>Confirmation & proceed</button> -->
                <button id="btnConfirmPayment" class="btn btn-outline btn-primary" data-payload='<?php echo htmlspecialchars(json_encode($payload), ENT_QUOTES, "UTF-8"); ?>'> Confirmation & proceed </button>
            </div>
            
        </div>
        <?php 
    }
    
?>