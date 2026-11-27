<?PHP 
include("../../../config.php");
if(isset($_POST['pageType']) && $_POST['pageType'] != ''){
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = " AND x.pay_request_id !='$editpageId' ";
    }else {
        $extraCondition = '';
    }

    // Start session
    session_start();

    // Get POST parameters
    $p_id = $_POST['p_id'];
    $Sp_id = $_POST['Sp_id'];
    $p_id = 261;
    $Sp_id = 612;



    // Initialize variables
    $variables = [
        'project_value' => 0,  // Project Value Sub-project wise
        'CrLimitID' => 0,      // Approved Project Crdit limit ID Sub-project Wise  
        'credit_amount' => 0,  //  Approved Proejct Credit Limit Amount Sub-project Wise

        'sprjReqApprovAmount' => 0, // Total  Approved Payment Request Amount (Vendor,Other, Transport, Suppllier,Rent,Expense By me, Lc, Cheq) with date >2024-01-01
        'sprjReqPendingAmount' => 0, // Total  Approved Payment Request Amount (Vendor,Other, Transport, Suppllier,Rent,Expense By me, Lc, Cheq)

        'sprjReqApvButNotAsignAmount' => 0, // Total Pending to assign Amount subprojec-filter basis ( Vendor,Other, Transport, Suppllier,Rent,Expense By me, Lc )
        'sprjReqBankingImpPending' =>0, // Request approved but banking import not done
        'TotImpsBalanceSubPrjBasis' =>0, // Subproject Wise In-process balance 

        'GrandTotSuprjBalance' =>0,   // Subproject wise balance after all calculation 
        
        'sprjWiseDRCRBalance' =>0, //  Subproject wise Debit /Credit Balance
        'sprjTotPaidBalance' =>0, // Sub-project wise total paid amount till now (Assign Approved =2)
        'totalCollAmt' =>0,    //  Subproject wise Collection Amount
    ];
    $AssignAllAmountSubprj = 0;
    $AssignPendingAmountSubprj = 0;
    $AssignApprovedAmountSubprj = 0;

    // Query for project valuation
    $squery = mysqli_query($con, "SELECT subprj_id, project_id, project_value FROM `prj_valuation` WHERE `project_id` = '$p_id' AND `subprj_id` = '$Sp_id' AND `second_stage_aprrove` = '1' ORDER BY `project_id` DESC");
    if ($squery && mysqli_num_rows($squery) > 0) {
        $res = mysqli_fetch_object($squery);
        $variables['project_value'] = $res->project_value;
    } else {
        $variables['project_value'] = '0.00';
    }

    // Query to get the Sub-project Wise credit Limit amount (Approved and Active)
    $squery2 = mysqli_query($con, "SELECT `id`, `credit_amount` FROM `project_cr_limit` WHERE `status` = 1 AND `form_date` <= CURDATE() AND `exp_date` >= CURDATE() AND `sprjid` = '$Sp_id' AND `project_id` = '$p_id' ORDER BY `created_dt` DESC LIMIT 1");
    if ($squery2 && mysqli_num_rows($squery2) > 0) {
        $res = mysqli_fetch_object($squery2);
        $variables['credit_amount'] = $res->credit_amount;
        $variables['CrLimitID'] = $res->id;
    } else {
        $variables['credit_amount'] = '0.00';
    }

    function calculateTotalAmounts($con, $Sp_id, $p_id,$extraCondition) {
        $totalApprovedAmount = 0.0;
        $totalPendingAmount = 0.0;
    
        // Define the sectors with table and conditions
        $sectors = [
            'Vendor' => [
                'table' => 'fin_payment_request_vendor',
                'join' => 'INNER JOIN `fin_payment_request_vendor_subprj` z ON z.vndr_req_id = y.id AND z.payreqid = x.pay_request_id',
                'conditions' => "x.sub_prj = '$Sp_id' AND y.prjnm = '$p_id' $extraCondition ",
                'amount_column' => 'x.payreq_amt'  // Default column for this sector
            ],
            'others' => [
                'table' => 'fin_payment_request_others',
                'conditions' => "y.subprj_id = '$Sp_id' AND y.prjid = '$p_id'",
                'amount_column' => 'x.payreq_amt'  // Default column for this sector
            ],
            'Transporter' => [
                'table' => 'fin_payment_request_transporter',
                'conditions' => "y.subprj_id = '$Sp_id' AND y.prjid = '$p_id'",
                'amount_column' => 'x.payreq_amt'  // Default column for this sector
            ],
            'Supplier' => [
                'table' => 'fin_payment_request_supplier',
                // 'join' => 'INNER JOIN `fin_payment_request_supplier_pr` z ON x.pay_request_id = z.payreq_id AND y.payreq_id = z.payreq_id',
                'conditions' => "y.prjctnm = '$p_id' AND y.sprjctnm = '$Sp_id'",
                'amount_column' => 'y.ttl_reqamt'  // Corrected column for supplier sector
            ],
            'rent' => [
                'table' => 'fin_payment_request_rent',
                'join' => 'INNER JOIN fin_payment_request_rent_details z ON y.id = z.last_rnt_req_id AND y.payreq_id = z.payreq_id',
                'conditions' => "z.p_id = '$p_id' AND z.sp_id = '$Sp_id'",
                'amount_column' => 'z.rate'  // Corrected column for rent sector
            ]
        ];
    
        foreach ($sectors as $sector => $data) {

            
            $query = "SELECT {$data['amount_column']} AS amount, x.payreq_status, x.payreq_dt FROM `fin_all_pay_request` x INNER JOIN `{$data['table']}` y ON y.payreq_id = x.pay_request_id " . (isset($data['join']) ? $data['join'] : '') . " WHERE x.request_for LIKE '$sector' AND x.payreq_status !='6' AND " . $data['conditions'] ; // This extraCondition is only for while eidt so do not remove it (vendor only)

            $result = mysqli_query($con, $query);
            if ($result) {
                while ($res = mysqli_fetch_object($result)) {
                    // Add to approved amount (with date condition)
                    if ($res->payreq_status == '1' && $res->payreq_dt > '2024-01-01' && $sector != 'Supplier') { // Supplier we did not consider becuase below is there seperatly
                        $totalApprovedAmount += $res->amount;
                    }
                    // Add to pending amount (without date condition)
                    if ($res->payreq_status != '1') {
                        $totalPendingAmount += $res->amount;
                    }
                }
            }
        }
    
        return [
            'totalApprovedAmount' => $totalApprovedAmount ?: '0.0',
            'totalPendingAmount' => $totalPendingAmount ?: '0.0',
        ];
    }
    // Call the function //###- Note:- This is returned Payment request of (vendor,others,Transporter,supplier,rent)
    $variablesSubprjFiltr = calculateTotalAmounts($con, $Sp_id, $p_id, $extraCondition);
    
    // Store the combined results in your variables
   echo $variables['sprjReqApprovAmount'] = $variablesSubprjFiltr['totalApprovedAmount'];  echo "<br>"; 
   echo $variables['sprjReqPendingAmount'] = $variablesSubprjFiltr['totalPendingAmount'];echo "<br>";
echo "<hr>";
    $sqExpBymeReq = mysqli_query($con, "SELECT a.total_amount,a.is_approve_show,a.req_no,a.created_on  FROM exp_payment_request a WHERE a.project_id='$p_id' AND a.sub_project_id='$Sp_id' AND a.is_approve_show !='6'");
    $ExptotPendingReq = 0;
    $ExptotApproved = 0;
   
    if ($sqExpBymeReq) {
        while ($res = mysqli_fetch_object($sqExpBymeReq)) {
            $total_amount = $res->total_amount ?: '0.0';
            $is_approve_show = $res->is_approve_show;
            $created_on = $res->created_on;
            $dateObj = new DateTime($created_on);
            $comparisonDateObj = new DateTime('2024-01-01');
            if ($is_approve_show != '1') {   //  hear not equal to 3 Menas Pending Status without date range 
                $ExptotPendingReq += $total_amount;
            }
            if ($is_approve_show == '1' && ($dateObj > $comparisonDateObj)) { //  hear  equal to 3 Menas Approved Status With date range 
                $ExptotApproved += $total_amount;
            }
        }
    }
echo $ExptotPendingReq; echo "<br>";
echo $ExptotApproved; echo "<br>";
echo "<hr>";
    // Journal Expense only for Penidng Request not used for the Assignment and Banking import Added on  (13-02-2025)
    $sqJrnlExpBymeReq = mysqli_query($con, "SELECT `id`, `ref_no`, `entered_by`, `employee_name`, `enteredfor_empcode`, `project`, `subproject`, `billing_milestone`, `total_amount`, `dt`,  `finl_aprvl` FROM `exp_journal_entry` WHERE project='$p_id' AND subproject = '$Sp_id' AND finl_aprvl NOT IN ('1','2')");
     $JrnlExptotPendingReq = 0;
    if ($sqJrnlExpBymeReq) {
        while ($res = mysqli_fetch_object($sqJrnlExpBymeReq)) {
            $total_amount = $res->total_amount ?: '0.0';
            $is_approve_show = $res->finl_aprvl;   // 1 = Approve , 2= Cancel // Rest other in Penidng & Recheck
            $created_on = $res->dt;
            $JrnlExptotPendingReq += $total_amount;
        }
    }

echo $JrnlExptotPendingReq; echo "<br>";
echo "<hr>";
    $sqCheqReq = mysqli_query($con, "SELECT b.chquniqnm, a.pono, a.project, c.po_no, c.sp_id , b.entrydate, b.aprvl_status ,b.amount FROM chq_rqentry_apnd a INNER JOIN chq_rqentry b ON a.chq_rqentryid = b.id INNER JOIN prj_po_order c ON a.pono = c.po_no WHERE a.project = '$p_id' AND c.sp_id = '$Sp_id' AND b.aprvl_status != '4' ");  //fetching all data those are not cancel
    $CheqtotPendingReq = 0;
    $CheqtotApproved = 0;
      if ($sqCheqReq) {
        while ($res = mysqli_fetch_object($sqCheqReq)) {
            $amount = $res->amount ?: '0.0';
            $aprvl_status = $res->aprvl_status;
            $created_on = $res->entrydate;
            $dateObj = new DateTime($created_on);
            $comparisonDateObj = new DateTime('2024-01-01');
            if ($aprvl_status != '3') {   //  hear not equal to 3 Menas Pending Status without date range 
                $CheqtotPendingReq += $amount;
            }
            if ($aprvl_status == '3' && ($dateObj > $comparisonDateObj)) { //  hear  equal to 3 Menas Approved Status With date range 
                $CheqtotApproved += $amount;
            }
        }
    }
    echo $CheqtotPendingReq; echo "<br>";
    echo $CheqtotApproved; echo "<br>";
    echo "<hr>";
    $sqLCReq = mysqli_query($con, "SELECT a.lcrno,a.dt as entrydate,a.aprv_status, b.amnt FROM `fin_lcr` a INNER JOIN `fin_lcr_po_dtls` b ON (a.id = b.lcr_id) INNER JOIN `prj_po_order` c ON (b.po_no = c.id) WHERE c.prj_id = '$p_id' AND c.sp_id = '$Sp_id' AND a.aprv_status NOT IN ('10','11','12')  ");  //fetching all data those are not cancel
    $LCtotPendingReq = 0;
    $LCtotApproved = 0;
      if ($sqLCReq) {
        while ($res = mysqli_fetch_object($sqLCReq)) {
            $amount = $res->amnt ?: '0.0';
            $aprvl_status = $res->aprv_status;
            $created_on = $res->entrydate;
            $dateObj = new DateTime($created_on);
            $comparisonDateObj = new DateTime('2024-01-01');

            if ($aprvl_status != '3') {   //  hear not equal to 3 Menas Pending Status without date range 
                $LCtotPendingReq += $amount;
            }
            if ($aprvl_status == '3' && ($dateObj > $comparisonDateObj)) { //  hear  equal to 3 Menas Approved Status With date range 
                $LCtotApproved += $amount;
            }
        }
    }
    echo $LCtotPendingReq; echo "<br>";
    echo $LCtotApproved; echo "<br>";
echo "<hr>";
   echo 'GrandApproveReq' . $variables['sprjReqApprovAmount'] +=  ($ExptotApproved + $CheqtotApproved + $LCtotApproved);  // This is total Approved Payment request (2024-01-01)  --- Subproject Filter 
 echo "<br>";  echo 'GrandPendingReq' . $variables['sprjReqPendingAmount'] += ($JrnlExptotPendingReq + $ExptotPendingReq + $CheqtotPendingReq + $LCtotPendingReq); // This is total pending payment reqeust (2024-01-01)--- Subproject Filter
echo "<hr>";

    // Below section for the Payment Assignment
    function calculateAssignedAmounts($table, $request_for, $paid_amount_column,$adionlCondition, $con) {
        $sql = " SELECT x.id AS EntId,  $paid_amount_column AS PaidAmnt, y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate,y.trnscto  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6')";
    echo $sql;echo "<br>";
        $sqAssignEnt = mysqli_query($con, $sql);
    
        $amounts = [
            'AssignPendingAmount' => 0.0,
            'AssignApprovedAmount' => 0.0,
            'AssignAllAmountWithDateRange' => 0.0,
        ];
    
        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->PaidAmnt;
                $PayRequestNum = $res->PayRequestNum;
                $PayRequestId = $res->PayRequestId;
                $AssignStatus = $res->pay_approval_stat;
                $BankTranscDate = $res->BankTranscDate;
    
                // Add to pending by default, unless it is an approved record
                if ($AssignStatus != '2') {
                    $amounts['AssignPendingAmount'] += $PaidAmnt;
                } 
                if ($AssignStatus == '2') {
                    $amounts['AssignApprovedAmount'] += $PaidAmnt;
                } 
                // need changes hear becuase hear Expense payment not present in fin_all_pay_request 
                if($BankTranscDate > '2024-01-01' && $request_for != 'Expense') {
                    // For approved payments, check if BankTranscDate and PayRequest conditions are met
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' OR pr_num = '$PayRequestNum'";
                        $sqlCheckResult = mysqli_query($con, $sqlCheck);
                        if ($sqlCheckResult) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                $payreq_dt = $resCheck->payreq_dt;
                                // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                if ($payreq_dt > '2024-01-01') {
                                    $amounts['AssignAllAmountWithDateRange'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                } else if ($BankTranscDate > '2024-01-01' && $request_for == 'Expense') {
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck1 = "SELECT a.created_on AS payreq_dt FROM exp_payment_request a  WHERE a.id = '$PayRequestId' OR a.req_no = '$PayRequestNum'";
                        $sqlCheckResult1 = mysqli_query($con, $sqlCheck1);
                        if ($sqlCheckResult1) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult1)) {
                                $payreq_dt1 = $resCheck->payreq_dt;
                                // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                if ($payreq_dt1 > '2024-01-01') {
                                    $amounts['AssignAllAmountWithDateRange'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                }
            }
        }
        return $amounts;
    }
    
    $vendorAssignment = calculateAssignedAmounts('fin_payment_entry_vendor', 'Vendor', 'x.paid_amnt', " AND x.prjct_name ='$p_id' AND x.subprjct_nm ='$Sp_id' ", $con);
    echo '$AssignAllAmountSubprjV ' .$vendorAssignment['AssignAllAmountWithDateRange'];  echo "<br>";  $AssignAllAmountSubprj += $vendorAssignment['AssignAllAmountWithDateRange'];
    echo '$AssignPendingAmountSubprjV ' .$vendorAssignment['AssignPendingAmount'];  echo "<br>";  $AssignPendingAmountSubprj += $vendorAssignment['AssignPendingAmount'];
    echo '$AssignApprovedAmountSubprjV ' .$vendorAssignment['AssignApprovedAmount'];  echo "<br>";  $AssignApprovedAmountSubprj += $vendorAssignment['AssignApprovedAmount'];
    echo "<hr>";
    $OtherAssignment = calculateAssignedAmounts('fin_payment_entry_others', 'Others', 'x.paid_othr_amt', " AND x.proj_id ='$p_id' AND x.subproj_id ='$Sp_id' ", $con);
    echo ' $AssignAllAmountSubprjO ' . $OtherAssignment['AssignAllAmountWithDateRange'];echo "<br>"; $AssignAllAmountSubprj += $OtherAssignment['AssignAllAmountWithDateRange'];
    echo ' $AssignPendingAmountSubprjO ' . $OtherAssignment['AssignPendingAmount'];echo "<br>"; $AssignPendingAmountSubprj += $OtherAssignment['AssignPendingAmount'];
    echo ' $AssignApprovedAmountSubprjO ' . $OtherAssignment['AssignApprovedAmount'];echo "<br>"; $AssignApprovedAmountSubprj += $OtherAssignment['AssignApprovedAmount'];
    echo "<hr>";
    $TransAssignment = calculateAssignedAmounts('fin_payment_entry_transporter', 'Transporter','x.paidamnt', " AND x.prjctnm ='$p_id' AND x.subprjnm ='$Sp_id' ", $con);
    echo '$AssignAllAmountSubprjT '.$TransAssignment['AssignAllAmountWithDateRange']; echo "<br>";  $AssignAllAmountSubprj += $TransAssignment['AssignAllAmountWithDateRange'];
    echo '$AssignPendingAmountSubprjT '.$TransAssignment['AssignPendingAmount']; echo "<br>";  $AssignPendingAmountSubprj += $TransAssignment['AssignPendingAmount'];
    echo '$AssignApprovedAmountSubprjT '.$TransAssignment['AssignApprovedAmount']; echo "<br>";  $AssignApprovedAmountSubprj += $TransAssignment['AssignApprovedAmount'];
    echo "<hr>";
    // Supplier part Removed From hear as the Supplier payment request have some different approach (One payment request having sub-payment child payments) #sree 14-02-2025
    echo "<hr>";
    $RentAssignment = calculateAssignedAmounts('fin_payment_entry_rent', 'Rent','x.paid_rent_amt', " AND x.prjct ='$p_id' AND x.sub_prj ='$Sp_id' ", $con);
    echo '$AssignAllAmountSubprjR '.$RentAssignment['AssignAllAmountWithDateRange']; echo "<br>";  $AssignAllAmountSubprj += $RentAssignment['AssignAllAmountWithDateRange'];
    echo '$AssignPendingAmountSubprjR '.$RentAssignment['AssignPendingAmount']; echo "<br>";  $AssignPendingAmountSubprj += $RentAssignment['AssignPendingAmount'];
    echo '$AssignApprovedAmountSubprjR '.$RentAssignment['AssignApprovedAmount']; echo "<br>";  $AssignApprovedAmountSubprj += $RentAssignment['AssignApprovedAmount'];
echo "<hr>";
    $ExpBymeAssignment = calculateAssignedAmounts('fin_payment_entry_expense', 'Expense','x.paid_exp_amt', " AND x.prjct ='$p_id' AND x.sub_prjct ='$Sp_id' ", $con);
    echo '$AssignAllAmountSubprjE '.$ExpBymeAssignment['AssignAllAmountWithDateRange']; echo "<br>";  $AssignAllAmountSubprj += $ExpBymeAssignment['AssignAllAmountWithDateRange'];
    echo '$AssignPendingAmountSubprjE '.$ExpBymeAssignment['AssignPendingAmount']; echo "<br>";  $AssignPendingAmountSubprj += $ExpBymeAssignment['AssignPendingAmount'];
    echo '$AssignApprovedAmountSubprjE '.$ExpBymeAssignment['AssignApprovedAmount']; echo "<br>";  $AssignApprovedAmountSubprj += $ExpBymeAssignment['AssignApprovedAmount'];
echo "<hr>";
    // New Type of Supplier payment Reuqst Assign and banking import Checking #Sree 14-02-2025
    $fin_payment_request_supplier_pr = []; // pending to banking import payment request ID's (payreq_id)
    $fin_payment_request_supplier_transport = []; // pending to banking import payment request ID's (payreq_id)
    $BankingImpPendingAmtSubprj = 0;

    $sqlReqSplr = mysqli_query($con, "SELECT x.pr_num AS mainPayreqNum, y.payreq_id, y.splrnm AS suplrNmid, y.prjctnm, y.sprjctnm, x.payreq_amt AS mainPayReqamnt, x.payreq_status, x.payreq_dt  FROM fin_all_pay_request x  INNER JOIN fin_payment_request_supplier y ON y.payreq_id = x.pay_request_id WHERE x.request_for LIKE 'Supplier'  AND x.payreq_status = '1'  AND y.prjctnm = '$p_id'  AND y.sprjctnm = '$Sp_id'  AND x.payreq_dt > '2024-01-01'  GROUP BY y.payreq_id ");

    // Check if any results exist
    if (mysqli_num_rows($sqlReqSplr) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqSplr)) {
            $mainPayreqNum = $fetchReq->mainPayreqNum;
            $payreq_id = $fetchReq->payreq_id;
            $mainPayReqamnt = $fetchReq->mainPayReqamnt;

            if ($payreq_id) {
                // Fetch supplier requests
                $sql_pr = mysqli_query($con, "SELECT payreq_id, sreqnum, po_num, subprjid, reqamt  FROM fin_payment_request_supplier_pr  WHERE payreq_id = '$payreq_id'  AND reqamt != '0' ");

                while ($fetch_pr = mysqli_fetch_array($sql_pr)) {
                    $sreqnum = $fetch_pr['sreqnum'];
                    $reqamt = $fetch_pr['reqamt'];

                    if (!empty($sreqnum) && $reqamt > 0) {
                        // Check if request is assigned
                        $sqlCheckAssign = mysqli_query($con, "SELECT 1 FROM fin_payment_entry x  INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id  INNER JOIN fin_banking_imports b ON x.bnkimprt_id = b.id  WHERE x.preqnum = '$sreqnum'  AND x.pay_approval_stat NOT IN ('3','6')  LIMIT 1 ");

                        if (mysqli_num_rows($sqlCheckAssign) == 0) {
                            $BankingImpPendingAmtSubprj += $reqamt;
                            $fin_payment_request_supplier_pr[] = [
                                'reqNum' => $sreqnum,
                                'id' => $payreq_id,
                            ];
                        }
                    }
                }
                $sql_tr = mysqli_query($con, "SELECT payreq_id, streqnum, trans_req  FROM fin_payment_request_supplier_transport  WHERE trans_req != 0  AND payreq_id = '$payreq_id' ");
                while ($fetch_tr = mysqli_fetch_array($sql_tr)) {
                    $streqnum = $fetch_tr['streqnum'];
                    $trans_req = $fetch_tr['trans_req'];

                    if (!empty($streqnum) && $trans_req > 0) {
                        // Check if transport request is assigned
                        $sqlCheckAssign = mysqli_query($con, "SELECT 1 FROM fin_payment_entry x INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id INNER JOIN fin_banking_imports b ON x.bnkimprt_id = b.id WHERE x.preqnum = '$streqnum' AND x.pay_approval_stat NOT IN ('3','6') LIMIT 1 ");

                        if (mysqli_num_rows($sqlCheckAssign) == 0) {
                            $BankingImpPendingAmtSubprj += $trans_req;
                            $fin_payment_request_supplier_transport[] = [
                                'reqNum' => $streqnum,
                                'id' => $payreq_id,
                            ];
                        }
                    }
                }
            }
        }
    }

    $sqlAssignPenSplr = mysqli_query($con, "SELECT b.transac_amt, x.pay_approval_stat FROM fin_payment_entry x INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id INNER JOIN fin_banking_imports b ON x.bnkimprt_id = b.id WHERE y.prj_name = '$p_id' AND y.subprjid = '$Sp_id' AND x.pay_approval_stat NOT IN ('3','6') ");
    if (mysqli_num_rows($sqlAssignPenSplr) > 0) {
        while ($fetchAssign = mysqli_fetch_object($sqlAssignPenSplr)) {
            $transac_amt = $fetchAssign->transac_amt;
            $pay_approval_stat = $fetchAssign->pay_approval_stat;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
            }else {
                $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }
    // End of new Supplier payment Request Assign and banking impoprt chekcing

    


    $sqLCEnt = mysqli_query($con, "SELECT y.payent_id,y.lc_id, x.preqnum,x.pay_approval_stat,z.transac_dt,a.dt AS requestDt y.total_amt FROM fin_payment_entry x INNER JOIN fin_payment_entry_lc y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) INNER JOIN fin_lcr a ON (x.preqnum = a.lcrno) INNER JOIN fin_lcr_po_dtls b ON (a.id = b.lcr_id) INNER JOIN prj_po_order  c ON (b.po_no = c.id) WHERE a.aprv_status = '3' AND x.pay_approval_stat NOT IN ('6','3') AND c.prj_id = '$p_id' AND c.sp_id = '$Sp_id' ");   

    $AssignAllAmountWithDateRange = 0;
    $AssignPendingAmount = 0;
    $AssignApprovedAmount = 0;
    if ($sqLCEnt) {
        while ($res = mysqli_fetch_object($sqLCEnt)) {
            $PaidAmnt = $res->total_amt;
            $PayRequestNum = $res->preqnum;
            $PayRequestId = $res->PayRequestId;
            $AssignStatus = $res->pay_approval_stat;
            $BankTranscDate = $res->transac_dt;
            $requestDt = $res->requestDt;

            // Add to pending by default, unless it is an approved record
            if ($AssignStatus != '2') {
                $AssignPendingAmount += $PaidAmnt;
            }
            if ($AssignStatus == '2') {
                $AssignApprovedAmount += $PaidAmnt;
            }
            if ($BankTranscDate > '2024-01-01' && $requestDt > '2024-01-01') {
                $AssignAllAmountWithDateRange += $PaidAmnt;
            }
        }
    }
    // Cheque processing Payment Assignment Unable to find (There is no data present in table and no column referent present for filter sub-project wise & project wise)

    $AssignAllAmountSubprj += $AssignAllAmountWithDateRange; 
    $AssignPendingAmountSubprj += $AssignPendingAmount;
    $AssignApprovedAmountSubprj += $AssignApprovedAmount;

    $variables['sprjTotPaidBalance'] = $AssignApprovedAmountSubprj;

    // Calculate overall balances
    $variables['sprjReqApvButNotAsignAmount'] = $AssignPendingAmountSubprj;   // Pending to Assign

    $variables['sprjReqBankingImpPending'] = $variables['sprjReqApprovAmount'] - $AssignAllAmountSubprj;  // Banking Import Pending
    if($variables['sprjReqBankingImpPending'] < 0) $variables['sprjReqBankingImpPending'] = 0;
    $variables['sprjReqBankingImpPending'] += $BankingImpPendingAmtSubprj; // Supplier payment Request banking import adding 

    $variables['TotImpsBalanceSubPrjBasis'] = $variables['sprjReqPendingAmount'] + $variables['sprjReqBankingImpPending'] + $variables['sprjReqApvButNotAsignAmount'];


    $sprjCrBalanceQ = mysqli_query($con, "SELECT sum(b.coll_amount) as collection_amount FROM `prj_billprint_ei` a INNER JOIN coll_collection b ON (a.EI_inv_no = b.EI_invoice_no) WHERE a.EI_inv_no != '' AND b.collection_approve = '7' AND a.sp_id = '$Sp_id' AND a.project_id = '$p_id' GROUP BY a.sp_id");

    if($sprjCrBalanceQ) {
        $result = mysqli_fetch_object($sprjCrBalanceQ);  // Fetch the result directly as an object
        if ($result) {
            $variables['totalCollAmt'] = $result->collection_amount;  // Assign the collection amount to the variable
        } else {
            $variables['totalCollAmt'] = 0;  // In case no rows are returned, set to 0
        }
    }
    
    $sprjWiseDRCRBalance = ($variables['totalCollAmt'] - $variables['sprjTotPaidBalance']);
    $variables['sprjWiseDRCRBalance'] = $sprjWiseDRCRBalance;
    $variables['sprjWiseDRCRBalance_sw'] = abs($sprjWiseDRCRBalance) . ($sprjWiseDRCRBalance < 0 ? ' Dr' : ($sprjWiseDRCRBalance > 0 ? ' Cr' : ''));

    $OverAllBalance = ($sprjWiseDRCRBalance - $variables['TotImpsBalanceSubPrjBasis']) + $variables['credit_amount'];
    if($OverAllBalance > $variables['project_value']) {$OverAllBalance =  $variables['project_value'];} 
    $variables['GrandTotSuprjBalance'] = $OverAllBalance;
    $variables['GrandTotSuprjBalance_SW'] = abs($OverAllBalance) . ($OverAllBalance < 0 ? ' Dr' : ($OverAllBalance > 0 ? ' Cr' : ''));
    
    $variables['fin_payment_request_supplier_pr'] = $fin_payment_request_supplier_pr; // Penidng banking import Array sending only for Suplr
    $variables['fin_payment_request_supplier_transport'] = $fin_payment_request_supplier_transport; // Penidng banking import Array sending only for Suplr

    // Return response
    echo json_encode($variables);