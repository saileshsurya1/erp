<?php include("../../../config.php"); ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<style>
    .field_mandatory {
        color: red;
    }
</style>
<!-- Form Validation -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#paysbmt").click(function() {
            //var reqamt = $(".t_ttl").val();
            var reqamt = document.getElementsByName('reqamt[]');
            var balance = $('#balance').val();
            var prj_balance = $('#subprj_Incvalue').val();
            var trnsprtamt = $('#trnsprtamt').val();
            var inspcamt = $('#inspcamt').val();
            var trans_transport = $('#trans_req').val();
            var trans_inspection = $('#trans_inspection').val();
            var reqmsg = $('#reqmsg').val();
            var finalrequest = $('#final_req_amt').val();
            var blncAmntSplr = $('#balnceAmntSuplr').val();
            var subproject = $("#subproject");
            var prjid = $('#prjctnm').val();

            // santosh
            var currency = $("#currency_hidden").val();
            var exchangerate = $("#exchangerate").val();
            var po_balance = $("#po_balance").val();

            for (i = 0; i < reqamt.length; i++) {
                if (reqamt[i].value == "") {
                    reqamt[i].focus();
                    $("#rqstamnt_err_msg").show().delay(4000).fadeOut();
                    return false;
                }
            }
            if (currency != "INR" && (exchangerate == "" || Number(exchangerate) <= 0 || !Number.isFinite(Number(exchangerate)))) {
                $("#exchangerate_msg").html("! Please Enter The Exchange Rate");
                $("#error_exchangerate").show().delay(6000).fadeOut();
                $("#exchangerate").css("border", "2px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            } else if (currency != 'INR' && Number(po_balance) > Number(blncAmntSplr)) {
                $("#po_balance_msg").html("PO Balance Cannot Be Greater Than Supplier Balance");
                $("#error_po_balance").show().delay(6000).fadeOut();
                $("#po_balance").css("border", "2px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            } else if (currency != 'INR' && Number(po_balance) > Number(prj_balance)) {
                $("#po_balance_msg").html("PO Balance Cannot Be Greater Than Project Balance");
                $("#error_po_balance").show().delay(6000).fadeOut();
                $("#po_balance").css("border", "2px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            } else if (subproject == '') {
                $('#subproject').css("border", "1px solid #D3D3D3");
                $('#subproject').focus();
                return false;
            } else if (reqamt == '') {
                $('#payreqfor').css("border", "1px solid #D3D3D3");
                $('#reqamt').css("border", "2px solid #ec1313");
                $("#rqstamnt_err_msg").show().delay(8000).fadeOut();
                $('#reqamt').focus();
                return false;
            }
            /*else if(Number(reqamt) > Number(balance) ){
                    $('#payreqfor').css("border","1px solid #D3D3D3");
                    $('.t_ttl').css("border","2px solid #ec1313");
                    alert("Request Amount Should Be Less Than Or Equal To Balance");
                    $('.t_ttl').focus();
                    return false;
                  }else*/
            else if (Number(trans_transport) > Number(trnsprtamt)) {
                $('#trans_req').css("border", "2px solid #ec1313");
                alert("Transport Amount Should be Less Than Or Equal To Transport fees");
                $('.t_ttl').focus();
                return false;
            } else if (Number(trans_inspection) > Number(inspcamt)) {
                $('#payreqfor').css("border", "1px solid #D3D3D3");
                $('.t_ttl').css("border", "2px solid #ec1313");
                alert("Request Amount Should be Less Than Or Equal To Inspection fees");
                $('.t_ttl').focus();
                return false;
            } else if (Number(finalrequest) > Number(balance)) {
                $('#ttl_reqamt').css("border", "2px solid #ec1313");
                $('#balance').css("border", "2px solid #ec1313");
                $('#final_req_amt').css("border", "2px solid #ec1313");
                $("#po_err_msg").show().delay(8000).fadeOut();
                $('#ttl_reqamt').focus();
                return false;
            } else if (request_type != '1' && Number(finalrequest) > Number(prj_balance)) {
                $('#ttl_reqamt').css("border", "2px solid #ec1313");
                $('#subprj_Incvalue_SW').css("border", "2px solid #ec1313");
                $('#final_req_amt').css("border", "2px solid #ec1313");
                $("#prjblnc_err_msg").show().delay(8000).fadeOut();
                $('#ttl_reqamt').focus();
                return false;
            } else if (Number(finalrequest) > Number(blncAmntSplr)) {
                $('#ttl_reqamt').css("border", "2px solid #ec1313");
                $('#balnceAmntSuplr').css("border", "2px solid #ec1313");
                $('#final_req_amt').css("border", "2px solid #ec1313");
                $("#splrblnc_err_msg").show().delay(8000).fadeOut();
                $('#ttl_reqamt').focus();
                return false;
            } else if (Number(finalrequest) == 0 || Number(finalrequest) == '') {
                $('#final_req_amt').css("border", "2px solid #ec1313");
                $("#null_err_msg").show().delay(8000).fadeOut();
                $('#final_req_amt').focus();
                return false;
            } else if (reqmsg == '') {
                $('#payreqfor').css("border", "1px solid #D3D3D3");
                $('#reqmsg').css("border", "2px solid #ec1313");
                $("#text_err_msg").show().delay(8000).fadeOut();
                $('#reqmsg').focus();
                return false;
            } else {
                return true;
            }
        });
    });
</script>
<!-- End of Form Validation -->

<!-- Transportation Table Append -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#add_tbl_row").click(function(e) {
            $('#trns_tbl > tbody:nth-last-child(2)').append(
                '<tr>' // need to change closing tag to an opening `<tr>` tag.
                +
                '<td><select name="trns_rsn[]" id="trns_rsn" class="form-control" required><option value="">--- Select Reason ---</option><?php $trqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1'");
                                                                                                                                            while ($fthtr = mysqli_fetch_object($trqr)) { ?><option value="<?php echo $fthtr->id; ?>"><?php echo $fthtr->subtypenm; ?></option><?php } ?></select></td>' +
                '<td><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control treq_ttl" name="trans_req[]" id="trans_req" placeholder="9999.99" autocomplete="off" required></div></td>' +
                '<td><button type="button" class="btn btn-danger btn-xs" id="rmv_row"><strong>X</strong></button></td>' +
                '</tr>');
        });

        $("#trns_tbl").on("click", "#rmv_row", function() {
            $(this).closest("tr").remove();

            // Transport Total Update
            var t_trns_amt = 0;
            $(".treq_ttl").each(function() {
                t_trns_amt += +$(this).val();
            });
            $("#ttl_trns_amt").val(t_trns_amt);

            // Final Amount Update
            var fnlttl_amt = 0;
            var prttl = $("#ttl_reqamt").val();
            var trttl = $("#ttl_trns_amt").val();
            fnlttl_amt = +prttl + +trttl;
            $("#final_req_amt").val((fnlttl_amt).toFixed(2));
            $("#final_req_amt1").val((fnlttl_amt).toFixed(2));
        });
    });
</script>
<!-- End of Transportation Table Append -->

<!-- <script type="text/javascript">
  // function calculation(q) {
  //   var total_req_amt = 0;
  //   var reqamt = 0;
  //   var trnsamt = 0;
  //   var insamt = 0;

  //   reqamt = Number($("#reqamt"+q).val());
  //   trnsamt = Number($("#trans_reqamt"+q).val());
  //   insamt = Number($("#ins_reqamt"+q).val());

  //   total_req_amt = reqamt + trnsamt + insamt;
  //   $("#final_reqamt"+q).val(parseFloat(total_req_amt));

  //   // finalReqSum();
  //   // finalPaidSum();
  //   // finalBalSum();
  // }
</script> -->

<script type="text/javascript">
    $(document).ready(function() {
        $(".t_ttl").keyup(function() {
            var ttl_amt = 0;
            //   santosh
            // var exchangeRateValue = parseFloat($("#exchangeRateValue").val()) || 1;
            // finance / Pending_apvl_payReq / Supplier_payRequest.php
            $(".t_ttl").each(function() {
                ttl_amt += Number($(this).val());
            });
            // ttl_amt *= exchangeRateValue; 
            $("#ttl_reqamt").val(ttl_amt);
        });
    });

    // function finalPaidSum() {
    //   var ttl_paid = 0;
    //   $(".t_paid").each(function(){
    //     ttl_paid += Number($(this).val());
    //   });
    //   $("#ttl_paid_amt").val(ttl_paid);
    // }

    // function finalBalSum() {
    //   var ttl_bal = 0;
    //   $(".t_bal").each(function(){
    //     ttl_bal += Number($(this).val());
    //   });
    //   $("#ttl_balance").val(ttl_bal);
    // }
</script>

<script type="text/javascript">
    $(document).on("keyup", "input[type='text']", function() {
        var t_trns_amt = 0;
        $(".treq_ttl").each(function() {
            t_trns_amt += +$(this).val();
        });
        $("#ttl_trns_amt").val(t_trns_amt);
    });
</script>

<script type="text/javascript">
    $(document).on("keyup", "input[type='text']", function() {
        var fnlttl_amt = 0;

        var prttl = $("#ttl_reqamt").val();
        var trttl = $("#ttl_trns_amt").val();

        fnlttl_amt = +prttl + +trttl;
        $("#final_req_amt").val((fnlttl_amt).toFixed(2));
        $("#final_req_amt1").val((fnlttl_amt).toFixed(2));
    });
</script>
<script type="text/javascript">
    function getrequestvalue(id) {
        var request = $("#reqamt" + id).val();
        var balance = $("#remain_bal" + id).val();
        if (Number(balance) < 0) {
            var ebalance = 0.00;
        }
        if (Number(request) > Number(ebalance)) {
            $("#reqamt" + id).val("");
            $("#reqamt" + id).css("border", "1px solid #ec1313");
            $("#pr_req_err_msg" + id).show().delay(8000).fadeOut();
            $("#reqamt" + id).focus();
            return false;
        }
    }

    function gettransvalue($value) {
        var transbalance = $value;
        var trans_transport = $('#trans_req').val();
        if (Number(trans_transport) > Number(transbalance)) {
            $("#trans_req").val("");
            $("#trans_req_msg").show().delay(8000).fadeOut();
            $("#trans_req").css("border", "1px solid #ec1313");
            $("#trans_req").focus();
        }
    }

    function getinspectionvalue($value) {
        var inspectbalance = $value;
        var trans_inspection = $('#trans_inspection').val();
        if (Number(trans_inspection) > Number(inspectbalance)) {
            $("#trans_inspection").val("");
            $("#trans_inspection_msg").show().delay(8000).fadeOut();
            $("#trans_inspection").css("border", "1px solid #ec1313");
            $("#trans_inspection").focus();
        }
    }
</script>

<!-- po details-->
<legend>
    <h6><strong style="color: #2bc59b;">PO Details</strong></h6>
</legend>
<div class="table-responsive">
    <?php
    $prqid = $_POST['prqid'];

    $prqr = mysqli_query($con, "SELECT SUM(reqamt) AS reqamt FROM `fin_payment_request_supplier_pr` WHERE `payreq_id`='$prqid'");
    $fthpr = mysqli_fetch_object($prqr);
    $fthpr->reqamt = $fthpr->reqamt !== null ? $fthpr->reqamt : 0;

    $requestdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier` WHERE `payreq_id`='" . $_POST['prqid'] . "'");
    $fthttls = mysqli_fetch_object($requestdetails);
    ?>
    <table class="table table-bordered table-responsive">
        <thead>
            <tr>
                <th>Sl. No.</th>
                <th>PO No.</th>
                <th>Project</th>
                <th>Sub Project</th>
                <th>PO Amount</th>
                <th>PO Cash Amount (Amount For Rquest)</th>
                <!-- Santosh 15-07-2026 -->
                <?php //if ($fthttls->currency_cd !== 'INR'): 
                ?>
                <!-- <th id="exchangeRateHead">Exchange Rate</th> -->
                <?php //endif; 
                ?>
                <th>Request Amounts</th>
                <th>Paid</th>
                <th>Inprocess Amount</th>
                <th>Balance <br>
                    <small>
                        <b>
                            <span style="color:#0d6efd;">Balance</span>
                            <span style="color:#000;"> = </span>
                            <span style="color:#198754;">PO Cash Amount (Requested Amount)</span>
                            <span style="color:#dc3545;"> − </span>
                            <span style="color:#fd7e14;">(Paid</span>
                            <span style="color:#000;"> + </span>
                            <span style="color:#6f42c1;">In Process Amount)</span>
                        </b>
                    </small>
                </th>
            </tr>
        </thead>

        <?php
        $editId = $_POST['prqid'];
        if (isset($editId) && $editId != '') {
            $editpageId = ($editId);
            $extraCondition  = "  AND x.pay_request_id !='$editpageId'  ";
        } else {
            $extraCondition = '';
        }
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier` WHERE `payreq_id`='" . $_POST['prqid'] . "'");
        $fthttls = mysqli_fetch_object($requestdetails);
        $po_nm = $fthttls->po_num;

        $variablesSplrPOFiltr = [

            'suplrReqPendingAmnt' => 0,
            'suplrReqAllapvAmnt' => 0,
            'AssignAllAmountSupplier' => 0,
            'AssignPendingAmountSupplier' => 0,
            'AssignApproveAmountSupplier' => 0,


            'RevmappingReqPending_Oth' => 0,
            'RevmappingReqApprove_Oth' => 0,

            'AssignPending_Oth' => 0,
            'AssignAllAmount_Oth' => 0,
            'AssignApproveAmount_Oth' => 0,

        ];

        //$po_details = mysqli_query($con,"SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$po_nm'");
        $po_details = mysqli_query($con, "SELECT `prj_po_order`.`total_sum_all`,`prj_po_order`.`created_on`,`prj_po_order`.`prj_id`,`prj_po_order`.`sp_id`,`prj_po_order`.`transport_total`,`prj_po_order`.`inspection_total`,prj_po_order.`currency`,prj_organisation.`organisation`,pur_po_terms.`lc_amnt`,pur_po_terms.`chque_amnt`,pur_po_terms.`crdt_amnt`,pur_po_terms.`advnc_amt`,pur_po_terms.`intrm_amt`,pur_po_terms.`final_amt` FROM `prj_po_order` JOIN pur_po_terms ON prj_po_order.`unique_id`=pur_po_terms.`unique_id` JOIN prj_organisation ON prj_organisation.`id`= prj_po_order.`org_id` where prj_po_order.`status`='1' AND prj_po_order.`po_acceptance_status` = '1' AND prj_po_order.`po_no`='" . $po_nm . "'");
        $i = 1;
        $alltotal = 0;

        // santosh 10-10-2026
        $currency_icon = '';

        while ($pr_ftch = mysqli_fetch_object($po_details)) {
            $getprojectdtls = mysqli_query($con, "SELECT id,pname FROM `prj_project` WHERE `id`='$pr_ftch->prj_id'");
            $getsub_projectdtls = mysqli_query($con, "SELECT id,spname FROM `prj_subproject` WHERE `id`='$pr_ftch->sp_id' AND `pid`='$pr_ftch->prj_id' ");
            $fetchprojectdetails = mysqli_fetch_object($getprojectdtls);
            $fetchsubprjdetails = mysqli_fetch_object($getsub_projectdtls);
            $po_cash_Amount = (float)$pr_ftch->total_sum_all - ((float)$pr_ftch->chque_amnt + (float)$pr_ftch->lc_amnt);

            // ---------------------------------------------------Start of  Supplier Assignment & Reqeust part ------------------------------------
            function calculateAssignedAmounts($con, $po_nm)
            {
                $sql = "SELECT x.id AS EntId,  x.pr_paid_amnt AS PaidAmnt,   y.preqnum AS PayRequestNum, x.req_num as IndividualReqNumber,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate  FROM fin_payment_entry_supplier x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE  y.trnscto = 'Supplier' AND y.trnsc_type = 'Debit' AND x.ponum = '$po_nm' AND x.pr_numbr != '' AND (x.other_charges_id = '0' OR x.other_charges_id IS NULL) AND y.pay_approval_stat NOT IN ('3', '6') GROUP BY y.id";
                // echo $sql; echo "<hr>";
                $sqAssignEnt = mysqli_query($con, $sql);

                $amounts = [
                    'AssignAllAmount' => 0.0,
                    'AssignPendingAmount' => 0.0,
                    'AssignApproevAmount' => 0.0
                ];
                $PaidAmnt = 0;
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
                            $amounts['AssignApproevAmount'] += $PaidAmnt;
                        }
                        if ($BankTranscDate > '2024-01-01') {
                            // For approved payments, check if BankTranscDate and PayRequest conditions are met
                            if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                                $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' AND payreq_status = '1'";
                                $sqlCheckResult = mysqli_query($con, $sqlCheck);
                                if ($sqlCheckResult) {
                                    while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                        $payreq_dt = $resCheck->payreq_dt;
                                        // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                        if ($payreq_dt > '2024-01-01') {
                                            $amounts['AssignAllAmount'] += $PaidAmnt;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                return $amounts;
            }
            // Assginment Supplier
            $supplierAmounts = calculateAssignedAmounts($con, $po_nm);
            $variablesSplrPOFiltr['AssignAllAmountSupplier'] = $supplierAmounts['AssignAllAmount'];
            $variablesSplrPOFiltr['AssignPendingAmountSupplier'] = $supplierAmounts['AssignPendingAmount'];
            $variablesSplrPOFiltr['AssignApproveAmountSupplier'] = $supplierAmounts['AssignApproevAmount'];

            //Reqeust Supplier
            $supplierReqPendingQ = mysqli_query($con, "SELECT SUM(x.payreq_amt) AS suplrReqPen FROM fin_all_pay_request x INNER JOIN fin_payment_request_supplier y ON (x.pay_request_id = y.payreq_id) WHERE x.payreq_status NOT IN ('1','6')  AND y.po_num='" . $po_nm . "' $extraCondition"); #extraCondition
            $suplrReq34 = mysqli_fetch_object($supplierReqPendingQ);
            $variablesSplrPOFiltr['suplrReqPendingAmnt'] = (float)($suplrReq34->suplrReqPen ? $suplrReq34->suplrReqPen : 0);

            $supplierAllapvReq = mysqli_query($con, "SELECT SUM(x.payreq_amt) AS suplrReqAll FROM fin_all_pay_request x INNER JOIN fin_payment_request_supplier y ON (x.pay_request_id = y.payreq_id) WHERE x.payreq_status ='1'  AND y.po_num='" . $po_nm . "' AND x.payreq_dt > '2024-01-01'");
            $suplrReq347 = mysqli_fetch_object($supplierAllapvReq);
            $variablesSplrPOFiltr['suplrReqAllapvAmnt'] = (float)($suplrReq347->suplrReqAll ? $suplrReq347->suplrReqAll : 0);

            // -------------------------------------------------End of  Supplier Assignment & Reqeust part ------------------------------------



            // ---------------------------------------------------Start of  Reverse mapping part ------------------------------------// 
            $AssignPending_oth_amount = mysqli_query($con, "SELECT SUM(a.paid_othr_amt) AS oth_sum_pay FROM fin_payment_entry_others a INNER JOIN fin_payment_entry b ON a.payent_id = b.id INNER JOIN fin_reversMappingsp x ON x.payrqId = a.pay_rqst_id WHERE x.mapto_no = '" . $po_nm . "' AND b.pay_approval_stat IN ('0','1') AND x.status='1'");
            $AssignPending_oth_Amnt = mysqli_fetch_object($AssignPending_oth_amount); // After Revers mapping is approved then it will check as other paymetn entry  status 
            $variablesSplrPOFiltr['AssignPending_Oth'] = (float)(isset($AssignPending_oth_Amnt->oth_sum_pay) ? $AssignPending_oth_Amnt->oth_sum_pay : 0);

            $otherAssignAllAmount = mysqli_query($con, "SELECT b.preqnum AS PayRequestNum, a.pay_rqst_id AS PayRequestId, r.transac_amt as EntryAmount, b.pay_approval_stat  FROM fin_payment_entry_others a INNER JOIN fin_payment_entry b ON a.payent_id = b.id INNER JOIN fin_banking_imports r ON b.bnkimprt_id = r.id INNER JOIN fin_reversMappingsp c ON c.payrqId = a.pay_rqst_id  WHERE c.mapto_no = '" . $po_nm . "' AND b.pay_approval_stat NOT IN ('3','6') AND c.status ='1' AND r.transac_dt > '2024-01-01' GROUP BY b.id"); // After Revers mapping is approved then it will check as other paymetn request status 
            while ($res = mysqli_fetch_object($otherAssignAllAmount)) {
                $PaidAmnt = $res->EntryAmount;
                $PayRequestNum = $res->PayRequestNum;
                $PayRequestId = $res->PayRequestId;
                $AssignStatus = $res->pay_approval_stat;
                if ($AssignStatus == '2') {
                    $variablesSplrPOFiltr['AssignApproveAmount_Oth'] += $PaidAmnt;
                }
                // For approved payments, check if BankTranscDate and PayRequest conditions are met
                if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                    $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE payreq_status = '1' AND  (pay_request_id = '$PayRequestId'  OR pr_num ='$PayRequestNum') ";
                    $sqlCheckResult = mysqli_query($con, $sqlCheck);
                    if ($sqlCheckResult) {
                        while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                            $payreq_dt = $resCheck->payreq_dt;
                            // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                            if ($payreq_dt > '2024-01-01') {
                                $variablesSplrPOFiltr['AssignAllAmount_Oth'] += $PaidAmnt;
                            }
                        }
                    }
                }
            }

            $revmapingInproc = mysqli_query($con, "SELECT sum(payreq_amt) as inprocRev FROM fin_reversMappingsp WHERE mapto_no='" . $po_nm . "' AND status NOT IN ('1','6')"); // Before Rev mapping approval it will calcualted as inprocess maount of PO from rev mapping table AND (this is other payment reqeust data)
            $revMapinp = mysqli_fetch_object($revmapingInproc);
            $variablesSplrPOFiltr['RevmappingReqPending_Oth'] = (float)($revMapinp->inprocRev ? $revMapinp->inprocRev : 0);

            $revmapingApprove = mysqli_query($con, "SELECT sum(x.payreq_amt) as revApprove FROM fin_reversMappingsp x  INNER JOIN fin_all_pay_request y ON (x.allpayid = y.id) WHERE x.mapto_no='" . $po_nm . "' AND x.status ='1' AND y.payreq_dt > '2024-01-01' "); // Before Rev mapping approval it will calcualted as inprocess maount of PO from rev mapping table AND (this is other payment reqeust data)
            $revMapinp787 = mysqli_fetch_object($revmapingApprove);
            $variablesSplrPOFiltr['RevmappingReqApprove_Oth'] = (float)($revMapinp787->revApprove ? $revMapinp787->revApprove : 0);
            // -------------------------------------------------End of  Reverse mapping  part ------------------------------------



            // ---------------------------------------------------Start of  Direct Debit Payment part ------------------------------------// 
            $DirectDebitPOInvproc = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmount FROM `fin_direct_payments` WHERE paymentType_code IN ('1','2') AND paymentTypTo_no ='" . $po_nm . "' AND status NOT IN ('1','6')"); // Before Rev mapping approval it will calcualted as inprocess maount of PO from rev mapping table -25-06-2025
            $directDebitPO = mysqli_fetch_object($DirectDebitPOInvproc);
            $variablesSplrPOFiltr['DirectDebitReqstPendingPO'] = (float)($directDebitPO->reqAmount ? $directDebitPO->reqAmount : 0); // Sreedhar Direct debit PO 25-06-2025

            $DirectDebitPOpaid = mysqli_query($con, "SELECT SUM(reqAmount) as reqAmountApv FROM `fin_direct_payments` WHERE paymentType_code IN ('1','2') AND paymentTypTo_no ='" . $po_nm . "' AND status ='1'"); // Before Rev mapping approval it will calcualted as inprocess maount of PO from rev mapping table -25-06-2025
            $directDebitPOapv = mysqli_fetch_object($DirectDebitPOpaid);
            $variablesSplrPOFiltr['DirectDebitReqstApprovePO']  = (float)($directDebitPOapv->reqAmountApv ? $directDebitPOapv->reqAmountApv : 0); // Sreedhar Direct debit PO 25-06-2025
            // -------------------------------------------------End of  Direct Debit Payment  part ------------------------------------



            $GrandTotalSupplierAssignmentApprove       = $variablesSplrPOFiltr['AssignApproveAmountSupplier'];   // Payment Reqeust Approve
            $GrandTotalRevmappingAssignmentApprove     = $variablesSplrPOFiltr['AssignApproveAmount_Oth'];   // Reversemapping  Reqeust Approve
            $GrandTotalDirectDebitReqeustApprove    = $variablesSplrPOFiltr['DirectDebitReqstApprovePO'];   // Direct Debit  Reqeust Approve AS this was not the part of ASsignment so it is reqeust approve is equal to Assignment aprove

            $GrandTotalSupplierReqeustPending       = $variablesSplrPOFiltr['suplrReqPendingAmnt'];   // Payment Reqeust Pending
            $GrandTotalRevmappingReqeustPending     = $variablesSplrPOFiltr['RevmappingReqPending_Oth'];   // Reversemapping  Reqeust Pending
            $GrandTotalDirectDebitReqeustPending    = $variablesSplrPOFiltr['DirectDebitReqstPendingPO'];   // Direct Debit  Reqeust Pending


            $GrandTotalSuplrReqAllapvAmnt           = $variablesSplrPOFiltr['suplrReqAllapvAmnt'];
            $GrandTotalRevmappingReqApprove_Oth     = $variablesSplrPOFiltr['RevmappingReqApprove_Oth'];


            $GrandTotalAssignmnet      = $variablesSplrPOFiltr['AssignAllAmountSupplier'] + $variablesSplrPOFiltr['AssignAllAmount_Oth'];  // In payment Entry table All data (suupplier & other-Revmaping)
            $GrandTotalPaymentAssignPending    = ($variablesSplrPOFiltr['AssignPendingAmountSupplier'] + $variablesSplrPOFiltr['AssignPending_Oth']);  // Payment Assignment Pending (payment entry in )
            $GrandTotalReqPendingPO  =  $GrandTotalSupplierReqeustPending + $GrandTotalRevmappingReqeustPending + $GrandTotalDirectDebitReqeustPending;


            // echo 'GrandTotalSuplrReqAllapvAmnt ---' . $GrandTotalSuplrReqAllapvAmnt ; echo "<hr>";
            // echo 'GrandTotalRevmappingReqApprove_Oth ---' . $GrandTotalRevmappingReqApprove_Oth ; echo "<hr>";
            // echo 'GrandTotalAssignmnet ---' . $GrandTotalAssignmnet ; echo "<hr>";
            $GrandTotalBankingImpPendingAmount = (($GrandTotalSuplrReqAllapvAmnt + $GrandTotalRevmappingReqApprove_Oth) - $GrandTotalAssignmnet);
            // echo 'GrandTotalBankingImpPendingAmount ---' . $GrandTotalBankingImpPendingAmount ; echo "<hr>";


            $GrandTotalPaidAmountAgainstPO = $GrandTotalSupplierAssignmentApprove + $GrandTotalRevmappingAssignmentApprove + $GrandTotalDirectDebitReqeustApprove;     //Total Paid Amount Against PO
            $GrandTotalInprocessAmountAgainstPO = ($GrandTotalReqPendingPO + $GrandTotalPaymentAssignPending + $GrandTotalBankingImpPendingAmount);                     // Total All type of Pending Against PO



            $POCloseingBalance = $po_cash_Amount - ($GrandTotalPaidAmountAgainstPO + $GrandTotalInprocessAmountAgainstPO);

            // santosh 
            if ($pr_ftch->currency == '' || $pr_ftch->currency == 'INR') {
                $currency_icon = 'Rs';
            } elseif ($pr_ftch->currency == 'USD') {
                $currency_icon = '$';
            } elseif ($pr_ftch->currency == 'EURO') {
                $currency_icon = '€';
            } elseif ($pr_ftch->currency == 'GBP') {
                $currency_icon = '£';
            } elseif ($pr_ftch->currency == 'CNY') {
                $currency_icon = '¥';
            } else {
                $currency_icon = '';
            }
        ?>
            <tbody>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td>
                        <?php echo $po_nm; ?>
                        <input type="hidden" class="form-control" name="ponum[]" id="prnum<?php echo $i; ?>" value="<?php echo $po_nm; ?>" readonly>
                    </td>
                    <td>
                        <?php
                        $prj_nm = $fetchprojectdetails->pname;
                        if ($prj_nm) { ?>
                            <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $pr_ftch->prj_id; ?>" />
                        <?php echo  $prj_nm;
                        } else { ?>
                            <input type="hidden" name="prj_id" id="prj_id" value="" />
                        <?php
                            echo  "Not Available";
                        }

                        ?>
                    </td>
                    <td>
                        <?php
                        $sprj_nm = $fetchsubprjdetails->spname;
                        if ($sprj_nm) { ?>
                            <input type="hidden" name="sprj_id" id="sprj_id" value="<?php echo $pr_ftch->sp_id; ?>" />
                        <?php echo  $sprj_nm;
                        } else { ?>
                            <input type="hidden" name="sprj_id" id="sprj_id" value="" />
                        <?php
                            echo  "Not Available";
                        }

                        ?>
                    </td>
                    <td>
                        <?php
                        echo number_format((float)$pr_ftch->total_sum_all, 2, '.', '');
                        ?>
                    </td>
                    <td>
                        <?php
                        echo number_format((float)$po_cash_Amount, 2, '.', '');
                        if ($fthttls->currency != 'INR' && !empty($fthttls->currency)) { ?>
                            <br>
                            <span id="poCashAmountInrMsg" style="color: green;">
                                PO Cash Amount in INR: ₹<?php echo number_format((float)$fthttls->creditamt, 2, '.', ''); ?>
                            </span>
                        <?php } ?>
                    </td>
                    <!-- Santosh 15-07-2026 -->
                    <!-- <td class="exchangeRateTd"
                        <?php
                        // if (!isset($fthttls->currency_cd) || empty($fthttls->currency_cd) || $fthttls->currency_cd === 'INR') {
                        //     echo 'style="display:none;"';
                        // }
                        ?>>

                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="fa fa-exchange"></i>
                            </span>

                            <input type="text"
                                class="form-control exchangeRateValue"
                                id="exchangeRateValue"
                                value="<?php echo isset($fthttls->ex_rate) ? htmlspecialchars($fthttls->ex_rate) : ''; ?>"
                                disabled>
                        </div>
                    </td> -->
                    <td>
                        <div class="input-group">
                            <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                            <input type="text" class="form-control" name="po_req_amnt" id="final_req_amt1" value="<?php echo number_format((float)$fthttls->final_req_amt, 2, '.', ''); ?>" placeholder="0.00" autocomplete="off" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                            <input type="text" class="form-control" name="po_paid" value="<?php echo number_format($GrandTotalPaidAmountAgainstPO, 2); ?>" placeholder="0.00" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                            <input type="text" class="form-control" name="po_inprocess" value="<?php echo number_format($GrandTotalInprocessAmountAgainstPO, 2); ?>" placeholder="0.00" readonly>

                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-addon"><?php echo $currency_icon; ?></span>

                            <input type="text" class="form-control" name="balance" id="balance" value="<?php echo number_format((float)$POCloseingBalance, 2, '.', ''); ?>" placeholder="0.00" readonly>
                        </div>

                    </td>
                </tr>
            </tbody>
        <?php $i++;
            unset($sum_ttl);
        }
        ?>
    </table>
</div>

<!-- po details end -->
<legend>
    <h6><strong style="color: #2bc59b;">PR Details</strong></h6>
</legend>
<div class="table-responsive">
    <table class="table table-bordered table-responsive">
        <thead>
            <tr>
                <th>Sl. No.</th>
                <th>PR No.</th>
                <th>Sub Project</th>
                <th>BMS</th>
                <th>Alias Name</th>
                <th>PR Amount</th>
                <th>Request Amounts</th>
                <th>InProcess Amounts</th>
                <th>Paid</th>
                <th>Balance <br>
                    <small>
                        <b>
                            <span style="color:#0d6efd;">Balance</span>
                            <span style="color:#000;"> = </span>
                            <span style="color:#198754;">PR Amount</span>
                            <span style="color:#dc3545;"> − </span>
                            <span style="color:#fd7e14;">(Paid</span>
                            <span style="color:#000;"> + </span>
                            <span style="color:#6f42c1;">In Process Amount)</span>
                        </b>
                    </small>
                </th>
            </tr>
        </thead>

        <?php
        $editId = $_POST['prqid'];
        if (isset($editId) && $editId != '') {
            $editpageId = ($editId);
            $extraCondition  = "  AND x.pay_request_id !='$editpageId'  ";
        } else {
            $extraCondition = '';
        }


        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier` WHERE `payreq_id`='" . $_POST['prqid'] . "'");
        $fthttls = mysqli_fetch_object($requestdetails);
        $po_nm = $fthttls->po_num;

        $pr_qry = mysqli_query($con, "SELECT DISTINCT(x.`pr_no`)as pr FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$po_nm' ");
        $i = 1;
        $alltotal = 0;
        $ttlReqAmtGrand = 0; // FIX: running total of each PR's saved request amount, used in the footer

        function calculateAssignedAmountsPR($con, $po_nm, $prNumber)
        {
            $sql = " SELECT  x.id AS EntDlsId, x.pr_paid_amnt AS PaidAmnt, x.req_num AS PayRequestNum, x.pay_rqst_id AS PayRequestId, y.pay_approval_stat, r.transac_dt AS BankTranscDate FROM fin_payment_entry_supplier x INNER JOIN fin_payment_entry y ON y.id = x.payent_id INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id WHERE y.trnscto = 'Supplier' AND y.trnsc_type = 'Debit' AND x.ponum = '$po_nm' AND x.pr_numbr = '$prNumber' AND (x.other_charges_id = '0' OR x.other_charges_id IS NULL) AND y.pay_approval_stat NOT IN ('3', '6') GROUP BY y.id ";

            $sqAssignEnt = mysqli_query($con, $sql);

            $amounts = [
                'AssignAllAmount' => 0.0,
                'AssignPendingAmount' => 0.0,
                'AssignApproevAmount' => 0.0
            ];

            if ($sqAssignEnt) {
                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                    $PaidAmnt = (float)$res->PaidAmnt;
                    $PayRequestNum = $res->PayRequestNum;
                    $AssignStatus = $res->pay_approval_stat;
                    $BankTranscDate = $res->BankTranscDate;

                    if ($AssignStatus == '2') {
                        $amounts['AssignApproevAmount'] += $PaidAmnt;
                    } else {
                        $amounts['AssignPendingAmount'] += $PaidAmnt;
                    }

                    if ($BankTranscDate > '2024-01-01' && !empty($PayRequestNum)) {
                        $sqlCheck = " SELECT y.payreq_dt FROM fin_payment_request_supplier_pr x INNER JOIN fin_all_pay_request y ON x.payreq_id = y.pay_request_id WHERE x.sreqnum = '$PayRequestNum' AND y.payreq_status = '1' AND x.po_num = '$po_nm' AND x.prnum = '$prNumber' ";

                        $sqlCheckResult = mysqli_query($con, $sqlCheck);
                        if ($sqlCheckResult) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                $payreq_dt = $resCheck->payreq_dt;
                                if ($payreq_dt > '2024-01-01') {
                                    $amounts['AssignAllAmount'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                }
            }

            return $amounts;
        }


        function getSavedReqAmtForPR($con, $editId, $po_nm, $prNumber)
        {
            $savedAmt = 0;
            if (isset($editId) && $editId != '') {
                $sql = " SELECT SUM(reqamt) AS reqamt FROM fin_payment_request_supplier_pr WHERE payreq_id = '$editId' AND po_num = '$po_nm' AND prnum = '$prNumber' ";
                $qry = mysqli_query($con, $sql);
                if ($qry) {
                    $res = mysqli_fetch_object($qry);
                    $savedAmt = $res && $res->reqamt !== null ? (float)$res->reqamt : 0;
                }
            }
            return $savedAmt;
        }

        $splr_prWise_Reqpenidng = 0;
        while ($pr_ftch = mysqli_fetch_object($pr_qry)) {
            $prNumber = $pr_ftch->pr;


            $GrandTotalAssignmnet = 0;
            $GrandTotalSupplierAssignmentApprovePR = 0;
            $GrandTotalSuplrReqAllapvAmntPR = 0;
            $GrandTotalReqPendingPR = 0;
            $GrandTotalPaymentAssignPendingPR = 0;
            $GrandTotalBankingImpPendingAmountPR = 0;
            $GrandTotalPaidAmountAgainstPR = 0;
            $GrandTotalInprocessAmountAgainstPR = 0;

            // ---------------------------------------------------Start of  Supplier Assignment & Reqeust part ------------------------------------

            // Assginment Supplier
            $supplierAmountsPR = calculateAssignedAmountsPR($con, $po_nm, $prNumber);
            $variablesSplrPRFiltr['AssignAllAmountSupplierPR'] = $supplierAmountsPR['AssignAllAmount'];
            $variablesSplrPRFiltr['AssignPendingAmountSupplierPR'] = $supplierAmountsPR['AssignPendingAmount'];
            $variablesSplrPRFiltr['AssignApproveAmountSupplierPR'] = $supplierAmountsPR['AssignApproevAmount'];

            // Reqeust Supplier - Pending
            $supplierReqPendingQPR = mysqli_query($con, " SELECT SUM(y.reqamt) AS suplrReqPenPR FROM fin_all_pay_request x INNER JOIN fin_payment_request_supplier_pr y ON x.pay_request_id = y.payreq_id WHERE x.payreq_status NOT IN ('1','6') AND y.po_num = '$po_nm' AND y.prnum = '$prNumber' $extraCondition"); #extraCondition
            $suplrReq34 = mysqli_fetch_object($supplierReqPendingQPR);
            $variablesSplrPRFiltr['suplrReqPendingAmntPR'] = (float)($suplrReq34->suplrReqPenPR ? $suplrReq34->suplrReqPenPR : 0);

            // Request Supplier - Approved
            $supplierAllapvReq = mysqli_query($con, " SELECT SUM(y.reqamt) AS suplrReqAll FROM fin_all_pay_request x INNER JOIN fin_payment_request_supplier_pr y ON x.pay_request_id = y.payreq_id WHERE x.payreq_status = '1' AND y.po_num = '$po_nm' AND y.prnum = '$prNumber' AND x.payreq_dt > '2024-01-01' ");
            $suplrReq3478 = mysqli_fetch_object($supplierAllapvReq);
            $variablesSplrPRFiltr['suplrReqAllapvAmntPR'] = (float)($suplrReq3478->suplrReqAll ? $suplrReq3478->suplrReqAll : 0);

            // -------------------------------------------------End of  Supplier Assignment & Reqeust part ------------------------------------

            $GrandTotalAssignmnet                   = $variablesSplrPRFiltr['AssignAllAmountSupplierPR'];

            $GrandTotalSupplierAssignmentApprovePR  = $variablesSplrPRFiltr['AssignApproveAmountSupplierPR'];
            $GrandTotalSuplrReqAllapvAmntPR         = $variablesSplrPRFiltr['suplrReqAllapvAmntPR'];

            $GrandTotalReqPendingPR                 = $variablesSplrPRFiltr['suplrReqPendingAmntPR'];
            $GrandTotalPaymentAssignPendingPR       = $variablesSplrPRFiltr['AssignPendingAmountSupplierPR'];

            $GrandTotalBankingImpPendingAmountPR    = $GrandTotalSuplrReqAllapvAmntPR - $GrandTotalAssignmnet;

            $GrandTotalPaidAmountAgainstPR          = $GrandTotalSupplierAssignmentApprovePR;
            $GrandTotalInprocessAmountAgainstPR     = $GrandTotalReqPendingPR + $GrandTotalPaymentAssignPendingPR + $GrandTotalBankingImpPendingAmountPR;


            $prSavedReqAmt = getSavedReqAmtForPR($con, $editId, $po_nm, $prNumber);
            $ttlReqAmtGrand += $prSavedReqAmt; // accumulate for the footer total

            // $inprocessamount = mysqli_query($con, "SELECT SUM(reqamt) as process_amt FROM fin_payment_request_supplier_pr where prnum = '" . $pr_ftch->pr . "' and po_num = '" . $po_nm . "' AND `status` != '6'");
            // $processamt = mysqli_fetch_object($inprocessamount);
            // $paidamount = mysqli_query($con, "SELECT SUM(paid_amt) as paid_sum FROM fin_payment_request_supplier_pr where prnum = '" . $pr_ftch->pr . "' and po_num = '" . $po_nm . "' AND `status` != '6'");
            // $paidamt = mysqli_fetch_object($paidamount); 
        ?>

            <tbody>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td>
                        <?php echo $pr_ftch->pr; ?>
                        <input type="hidden" class="form-control" name="prnum[]" id="prnum<?php echo $i; ?>" value="<?php echo $pr_ftch->pr; ?>" readonly>
                    </td>
                    <td>
                        <?php

                        $sub_qry = mysqli_query($con, "SELECT y.`id`,y.`spname` FROM `prj_subproject` y, `prj_requisition` x WHERE x.`sp_id`= y.`id` AND x.`reqno`='$pr_ftch->pr'");
                        $spftch = mysqli_fetch_object($sub_qry);
                        $spr_nm = $spftch->spname;
                        if ($spr_nm) {
                            echo $spftch->spname;
                        } else {
                            echo "Not Available";
                        }

                        ?>
                        <input type="hidden" class="form-control" name="subprj[]" id="subprj<?php echo $i; ?>" value="<?php echo $spftch->spname; ?>" readonly>
                        <input type="hidden" class="form-control" name="subprjid[]" id="subprjid<?php echo $i; ?>" value="<?php echo $spftch->id; ?>" readonly>
                    </td>
                    <td>
                        <?php
                        $bms_qry = mysqli_query($con, "SELECT y.`sub_bms` FROM `prj_sub_bms` y, `prj_requisition` x WHERE x.`sub_work`=y.`id` AND x.`reqno`='$pr_ftch->pr'");
                        $bms_ftch = mysqli_fetch_object($bms_qry);
                        $bms_nm = $bms_ftch->sub_bms;
                        if ($bms_nm) {
                            echo $bms_ftch->sub_bms;
                        } else {
                            echo "Not Available";
                        }


                        ?>
                        <input type="hidden" class="form-control" name="bmsnm[]" id="bmsnm<?php echo $i; ?>" value="<?php echo $bms_ftch->sub_bms; ?>" readonly>
                    </td>
                    <td>
                        <?php
                        if ($spftch->sprojid == '') {
                            $sub_projectid = mysqli_query($con, "SELECT y.`id` FROM `prj_subproject` y WHERE  y.`spname`='$spftch->spname'");
                            $spftchd = mysqli_fetch_object($sub_projectid);
                            $bms_qry = mysqli_query($con, "SELECT y.`alias_name` FROM `prj_sub_bms` y WHERE  y.`sub_bms`='$bms_ftch->sub_bms' AND  y.`sproject_id`='$spftchd->id'");
                            $bms_ftch = mysqli_fetch_object($bms_qry);
                            if (!empty($bms_ftch->alias_name)) {
                                echo $bms_ftch->alias_name;
                            } else {
                                echo "Not Available";
                            };
                        } elseif ($spftch->sprojid != '') {
                            $bms_qry = mysqli_query($con, "SELECT y.`alias_name` FROM `prj_sub_bms` y WHERE  y.`sub_bms`='$bms_ftch->sub_bms' AND  y.`sproject_id`='$spftch->sprojid'");
                            $bms_ftch = mysqli_fetch_object($bms_qry);
                            if (!empty($bms_ftch->alias_name)) {
                                echo $bms_ftch->alias_name;
                            } else {
                                echo "Not Available";
                            };
                        }
                        ?>
                        <input type="hidden" class="form-control" name="alias_name[]" id="alias_name<?php echo $i; ?>" value="<?php echo $bms_ftch->alias_name; ?>" readonly>
                    </td>
                    <td>
                        <?php
                        $mtrl = mysqli_query($con, "SELECT x.* FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$po_nm'AND x.`pr_no`='$pr_ftch->pr'");


                        while ($mtrl_ftch = mysqli_fetch_object($mtrl)) {

                            $mtrl_id = $mtrl_ftch->material_id;

                            $ttl = mysqli_query($con, "SELECT y.* FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y,`prj_po_order` z WHERE x.`unique_id`=y.`unique_id` AND z.`unique_id`=x.`unique_id` AND z.`po_no`='$po_nm' AND y.`matid`='$mtrl_id' AND x.`pr_no`= '$pr_ftch->pr'");

                            $ttl_ftch = mysqli_fetch_object($ttl);

                            $q_ty = $mtrl_ftch->qty;
                            $r_te = $ttl_ftch->rate;
                            $gst = $ttl_ftch->gst_rate;
                            $total = $q_ty * $r_te;
                            $gst_v = $total * ($gst / 100);
                            $sum_ttl[] = $total + $gst_v;
                            //$sum_ttl[] = $ttl_ftch->total_amount;
                        }

                        $alltotal += array_sum($sum_ttl);
                        //echo "&#8377; ".array_sum($sum_ttl);
                        $prindamt = array_sum($sum_ttl);
                        echo number_format((float)$prindamt, 2, '.', '');
                        ?>
                        <input type="hidden" class="form-control" name="pramt[]" id="pramt<?php echo $i; ?>" value="<?php echo array_sum($sum_ttl); ?>" readonly>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                            <input type="text" class="form-control t_ttl" name="reqamt[]" id="reqamt<?php echo $i; ?>" autocomplete="off" onblur="getrequestvalue('<?php echo $i; ?>')" onkeypress="return isNumber(event)" placeholder="0.00" value="<?php echo number_format((float)$prSavedReqAmt, 2, '.', ''); ?>">
                        </div>
                        <div class="input-group" id="rqstamnt_err_msg" style="display:none;">
                            <strong style="color:red;font-size: 10px;" id="err_msg">Provide Some Amount</strong>
                        </div>
                        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="pr_req_err_msg<?php echo $i; ?>" style="display:none;">
                            <strong style="color:red;font-size: 10px;" id="err_msg">Request Amount Should be less or equal to balance amount</strong>
                        </div>

                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                            <input type="text" class="form-control t_paid" name="process_amt[]" id="process_amt<?php echo $i; ?>" value="<?php echo $GrandTotalInprocessAmountAgainstPR; ?>" placeholder="0.00" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                            <input type="text" class="form-control t_paid" name="paid_amt[]" id="paid_amt<?php echo $i; ?>" value="<?php echo $GrandTotalPaidAmountAgainstPR;  ?>" placeholder="0.00" readonly>
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                            <?php
                            $prbalance = array_sum($sum_ttl) - ($GrandTotalInprocessAmountAgainstPR + $GrandTotalPaidAmountAgainstPR);
                            ?>
                            <input type="text" class="form-control t_bal" name="remain_bal[]" id="remain_bal<?php echo $i; ?>" readonly value="<?php echo number_format((float)$prbalance, 2, '.', ''); ?>">
                        </div>
                    </td>
                </tr>
            </tbody>
        <?php $i++;
            unset($sum_ttl);
        }
        ?>
        <tfoot>
            <tr>
                <th colspan="5">Total</th>
                <td>
                    <span><?php echo $currency_icon; ?> </span><?php echo number_format((float)$alltotal, 2, '.', ''); ?>
                    <input type="hidden" class="form-control" name="total_pramt" id="total_pramt" value="<?php echo $alltotal; ?>" readonly>
                </td>
                <td>
                    <div class="input-group">
                        <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                        <input type="text" class="form-control" name="ttl_reqamt" id="ttl_reqamt" value="<?php echo number_format((float)$ttlReqAmtGrand, 2, '.', ''); ?>" placeholder="0.00" readonly>
                    </div>
                    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="po_err_msg" style="display:none;">
                        <strong style="color:red;font-size: 10px;" id="err_msg">Final Request Amount Should Be Less Than Or Equal To PO Balance</strong>
                    </div>
                    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="splrblnc_err_msg" style="display:none;">
                        <strong style="color:red;font-size: 10px;" id="err_msg">Request Amount Should be Less or Equal to Balance (Supplier) Amount</strong>
                    </div>
                </td>
                <td>
                    <div class="input-group">
                        <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                        <input type="text" class="form-control" name="ttl_paid_amt" id="ttl_paid_amt" placeholder="0.00" readonly>
                    </div>
                </td>
                <td>
                    <div class="input-group">
                        <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                        <input type="text" class="form-control" name="ttl_balance" id="ttl_balance" placeholder="0.00" readonly>
                    </div>
                </td>
            </tr>
        </tfoot>
    </table>
</div>



<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <legend>
            <h6><strong style="color: #2bc59b;">Others Details</strong></h6>
        </legend>
        <div class="table-responsive">
            <table class="table table-bordered table-responsive" id="trns_tbl">
                <thead>
                    <tr>
                        <th>Reason</th>
                        <th>Actual Amount</th>
                        <th>Request Amount</th>
                        <th>Inprocess Amount</th>
                        <th>Paid Amount</th>
                        <th>Balance Amount <br>
                            <small>
                                <b>
                                    <span style="color:#0d6efd;">Balance</span>
                                    <span style="color:#000;"> = </span>
                                    <span style="color:#198754;">Actual Amount</span>
                                    <span style="color:#dc3545;"> − </span>
                                    <span style="color:#fd7e14;">(Paid</span>
                                    <span style="color:#000;"> + </span>
                                    <span style="color:#6f42c1;">In Process Amount)</span>
                                </b>
                            </small>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select class="form-control" name="trns_rsn[]" id="trns_rsn">
                                <?php
                                $trnsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype` WHERE `status`='1' AND `id` = '41'");
                                while ($fthtrns = mysqli_fetch_object($trnsqr)) {
                                    echo "<option value='" . $fthtrns->id . "'>" . $fthtrns->subtypenm . "</option>";
                                }
                                ?>
                            </select>
                        </td>
                        <?php
                        $po_nm = $po_nm;
                        $po_details1 = mysqli_query($con, "SELECT transport_total,inspection_total FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$po_nm'");
                        $i = 1;
                        $alltotal = 0;
                        while ($pr_ftch1 = mysqli_fetch_object($po_details1)) {
                            $transport_rate = $pr_ftch1->transport_total;
                            $inspection_rate = $pr_ftch1->inspection_total;
                            $inprocesstransportamount = mysqli_query($con, "SELECT SUM(trans_req) as sum_inprocess FROM fin_payment_request_supplier_transport where po_num = '" . $po_nm . "' AND trns_rsn = '41' AND status !='6'");
                            $processtranamt = mysqli_fetch_object($inprocesstransportamount);
                            $paidtransportamount = mysqli_query($con, "SELECT SUM(trans_paid_amount) as sum_paid FROM fin_payment_request_supplier_transport where po_num = '" . $po_nm . "' AND trns_rsn = '41' AND status !='6'");
                            $paidtranamt = mysqli_fetch_object($paidtransportamount);
                            $inprocessinspectionamount = mysqli_query($con, "SELECT SUM(trans_req) as sum_inprocess FROM fin_payment_request_supplier_transport where po_num = '" . $po_nm . "' AND trns_rsn = '98' AND status !='6'");
                            $processinspecamt = mysqli_fetch_object($inprocessinspectionamount);
                            $paidinspectionamount = mysqli_query($con, "SELECT SUM(trans_paid_amount) as sum_paid FROM fin_payment_request_supplier_transport where po_num = '" . $po_nm . "' AND trns_rsn = '98' AND status !='6'");
                            $paidinspectamt = mysqli_fetch_object($paidinspectionamount);
                            $trabalance = $transport_rate - $processtranamt->sum_inprocess;
                            $inspecbalance = $inspection_rate - $processinspecamt->sum_inprocess;
                        }
                        ?>
                        <td>
                            <div class="input-group">
                                <span><?php echo $currency_icon; ?></span> <?php echo $transport_rate; ?>
                            </div>
                        </td>
                        <td>
                            <div class="input-group">
                                <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                                <input type="text" class="form-control treq_ttl" name="trans_req[]" id="trans_req" placeholder="9999.99" autocomplete="off" <?php if ($transport_rate == "0.00") { ?> readonly <?php } ?> onblur="gettransvalue('<?php echo $trabalance; ?>')">
                            </div>
                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="trans_req_msg" style="display:none;">
                                <strong style="color:red;font-size: 10px;" id="err_msg">Request Amount Should be less or equal to balance amount.</strong>
                            </div>
                        </td>
                        <td>
                            <div class="input-group">
                                <span><?php echo $currency_icon; ?> </span><?php echo number_format((float)$processtranamt->sum_inprocess, 2, '.', ''); ?>
                            </div>
                        </td>
                        <td>
                            <div class="input-group">
                                <span><?php echo $currency_icon; ?> </span><?php echo number_format((float)$paidtranamt->sum_paid, 2, '.', ''); ?>
                            </div>
                        </td>
                        <td>
                            <span><?php echo $currency_icon; ?> </span><?php echo number_format((float)$trabalance, 2, '.', ''); ?>
                            <input type="hidden" class="form-control" name="" id="trans_balance" value="<?php echo $trabalance; ?>">
                        </td>
                    </tr>
                    <tr class="input_fields_wrap">

                    </tr>
                </tbody>
                <tbody>
                    <tr>
                        <td>
                            <select class="form-control" name="trns_rsn[]" id="trns_rsn">
                                <?php
                                $trnsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype` WHERE `status`='1' AND `id` = '98'");
                                while ($fthtrns = mysqli_fetch_object($trnsqr)) {
                                    echo "<option value='" . $fthtrns->id . "'>" . $fthtrns->subtypenm . "</option>";
                                }
                                ?>
                            </select>
                        </td>
                        <td>
                            <div class="input-group">
                                <span><?php echo $currency_icon; ?> </span><?php echo $inspection_rate; ?>
                            </div>
                        </td>
                        <td>
                            <div class="input-group">
                                <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                                <input type="text" class="form-control treq_ttl" name="trans_req[]" id="trans_inspection" placeholder="9999.99" autocomplete="off" <?php if ($inspection_rate == "0.00") { ?> readonly <?php } ?> onblur="getinspectionvalue('<?php echo $inspecbalance; ?>')">
                            </div>
                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="trans_inspection_msg" style="display:none;">
                                <strong style="color:red;font-size: 10px;" id="err_msg">Request Amount Should be less or equal to balance amount.</strong>
                            </div>
                        </td>
                        <td>
                            <div class="input-group">
                                <span><?php echo $currency_icon; ?> </span><?php echo number_format((float)$processinspecamt->sum_inprocess, 2, '.', ''); ?>
                            </div>
                        </td>
                        <td>
                            <span><?php echo $currency_icon; ?> </span><?php echo number_format((float)$paidinspectamt->sum_paid, 2, '.', ''); ?>
                        </td>
                        <td>
                            <span><?php echo $currency_icon; ?> </span><?php echo number_format((float)$inspecbalance, 2, '.', ''); ?>
                            <input type="hidden" class="form-control" name="" id="trans_balance" value="<?php echo $inspecbalance; ?>">
                        </td>
                    </tr>
                    <tr class="input_fields_wrap">

                    </tr>
                </tbody>
                <tbody>
                    <tr>
                        <th>Total Transportation Amount</th>
                        <td colspan="2">
                            <div class="input-group">
                                <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                                <input type="text" class="form-control ttl_trns_amt" name="ttl_trns_amt" id="ttl_trns_amt" value="" placeholder="9999.99" autocomplete="off" readonly>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-5 col-md-4 col-sm-4">
        <legend>
            <h6><strong style="color: #2bc59b;">Final Amount</strong></h6>
        </legend>
        <div class="form-group">
            <label for="final_req_amt">Final Request Amount</label>
            <div class="input-group">
                <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                <input type="text" class="form-control" name="final_req_amt" id="final_req_amt" value="<?php echo $fthttls->final_req_amt; ?>" placeholder="9999.99" autocomplete="off" readonly>
            </div>

            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="null_err_msg" style="display:none;">
                <strong style="color:red;font-size: 10px;" id="err_msg">Amount Can't Be Zero Or Null.</strong>
            </div>
        </div>
    </div>
    <div class="col-lg-7 col-md-4 col-sm-4">
        <legend>
            <h6><strong style="color: #2bc59b;">Attachment</strong></h6>
        </legend>
        <div class="form-group">
            <label for="other_attach">Bill_Meet Attachment <span
                    style="color: blue; font-size: 10px;">(Multiple Attachment)</span></label>
            <input type="file" name="other_attach[]" id="other_attach" class="form-control" value=""
                multiple>
            <?php
            $prqid = $_POST['prqid'];
            $paypoqr = mysqli_query($con, "SELECT attachments FROM `fin_all_pay_request` WHERE `pay_request_id` = '$prqid' ");
            $fetch = mysqli_fetch_object($paypoqr);

            $attachments = $fetch->attachments;
            $expldothrrarr = explode(",", $attachments);
            foreach ($expldothrrarr as $value) { ?>
                <a href="../uploads/supplierpayment/<?php echo $value; ?>"
                    target="_blank"><?php echo $value; ?></a><br>
                <input type="hidden" name="old_attach" value="<?php echo $fetch->attachments; ?>"
                    class="form-control">
            <?php } ?>
        </div>
        <div class="col-lg-12 col-md-6 col-sm-6" id="errorother_attach" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="other_attachmsg">Provide Attachments</strong>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="form-group">
            <h6><strong style="color: #2bc59b;" for="reqmsg">Message <span style="color:red">*</span></strong></h6>
            <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"><?php echo $fthttls->reqmsg; ?></textarea>
        </div>
        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-6" id="text_err_msg" style="display:none;">
            <strong style="color:red;font-size: 10px;" id="err_msg">Provide Some Message</strong>
        </div>
    </div>
</div>