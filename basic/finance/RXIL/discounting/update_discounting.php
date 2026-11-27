<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once '../../../new_header.php';
require_once('../../../workflownotif.php');
require_once('../../../approvalmatrixfunction.php');
require_once('../../../erp_reports/all_activity/function.php');

date_default_timezone_set('Asia/Kolkata');

$menulink_url = 'finance/RXIL/discounting/pending_discounting.php';
$menuid       = getMenuById($con, $menulink_url);
$session_id   = $_SESSION['ERP_SESS_ID'];
$deptid       = getdeptid($con, $session_id);
$currentdate  = date('Y-m-d H:i:s');
$ip_address   = $_SERVER['REMOTE_ADDR'];

$module          = "Finance";
$sub_module      = "Bill Discounting";
$sub_sub_module  = "Discounting";
$sub_sub_module2 = "Update Discounting";
$sts_dtls        = "Updated";

if (isset($_POST['updatesbmt'])) {
    //print_r($_POST);exit;
    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);

    try {
        // -- Main Id
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if ($id <= 0) {
            throw new Exception("No ID provided for the update.");
        }

        // -- Basic Details
        $organ_id     = mysqli_real_escape_string($con, $_POST['organisation']);
        $finacer_id   = mysqli_real_escape_string($con, $_POST['financer']);
        $prj_id       = mysqli_real_escape_string($con, $_POST['project']);
        $subprj_id    = mysqli_real_escape_string($con, $_POST['subproject']);
        $total_amount = mysqli_real_escape_string($con, str_replace(',', '', $_POST['total_amount']));
        $credit_days  = mysqli_real_escape_string($con, $_POST['credit_days']);
        $description  = mysqli_real_escape_string($con, $_POST['description']);
        $inv_type     = mysqli_real_escape_string($con, $_POST['invoiceDetails']);
        $inv_name     = mysqli_real_escape_string($con, $_POST['inv_name']);

        $limit           = mysqli_real_escape_string($con, str_replace(',', '', $_POST['limit']));
        $limit_used      = mysqli_real_escape_string($con, str_replace(',', '', $_POST['limit_used']));
        $limit_process   = mysqli_real_escape_string($con, str_replace(',', '', $_POST['limit_process']));
        $limit_available = mysqli_real_escape_string($con, str_replace(',', '', $_POST['limit_available']));
        $req_amount      = mysqli_real_escape_string($con, str_replace(',', '', $_POST['req_amount']));

        $prjValue     =  mysqli_real_escape_string($con, str_replace(',', '', $_POST['subprj_value']));
        $prjCreditLimitValue     =  mysqli_real_escape_string($con, str_replace(',', '', $_POST['totInprcesAmntSubprjwise']));
        $prjDrCrBalance     =  mysqli_real_escape_string($con, str_replace(',', '', $_POST['sprjDRCRbalance']));
        $prjInprocessValue     =  mysqli_real_escape_string($con, str_replace(',', '', $_POST['totInprcesAmntSubprjwise']));
        $prjBalanceValue     =  mysqli_real_escape_string($con, str_replace(',', '', $_POST['subprj_Incvalue']));

        $app_status      = '0';
        $stage_no        = '0';
        $approved_by     = '0';

        // -------------------- VALIDATION -------------------- 
        // Note: Ensure strings are cast to float for accurate comparison
        if ((float)$req_amount > (float)$limit_available) {
            throw new Exception("Requested amount cannot exceed available limit!");
        }

        // -------------------- Attachment Handling ----------------------
        $oldattachment = [];
        if (isset($_POST['attchfile'])) {
            $oldattachment = is_array($_POST['attchfile']) ? $_POST['attchfile'] : [$_POST['attchfile']];
        }

        $file_names = $_FILES['attach']['name'] ?? [];
        $file_sizes = $_FILES['attach']['size'] ?? [];
        $file_tmps  = $_FILES['attach']['tmp_name'] ?? [];

        $uploaded_files = [];
        $errors = [];

        $allowed_ext = ["jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv"];
        $upload_dir = "bill_discount_uploads/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        //-- Normalize file arrays when single file upload present
        if (!is_array($file_names)) {
            $file_names = [$file_names];
            $file_sizes = [$file_sizes];
            $file_tmps  = [$file_tmps];
        }

        foreach ($file_names as $key => $file_name) {
            if (empty($file_name)) continue;

            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($file_ext, $allowed_ext)) {
                $errors[] = "File extension not allowed for $file_name.";
                continue;
            }

            if ((isset($file_sizes[$key]) && $file_sizes[$key] > 2097152)) {
                $errors[] = "File $file_name exceeds 2MB limit.";
                continue;
            }

            $new_file_name = time() . "_" . uniqid() . "." . $file_ext;
            $upload_path = $upload_dir . $new_file_name;

            if (!move_uploaded_file($file_tmps[$key], $upload_path)) {
                $errors[] = "Failed to upload $file_name.";
            } else {
                $uploaded_files[] = $new_file_name;
            }
        }

        //--- Attachment requirement
        if (empty($uploaded_files) && empty($oldattachment)) {
            throw new Exception("Attachment required. Please upload at least one file.");
        }

        if (!empty($errors)) {
            throw new Exception("Attachment errors: " . implode(", ", $errors));
        }

        //--- Combine old + new attachments
        $final_attachments = array_merge($oldattachment, $uploaded_files);
        $attachment_paths  = implode(",", $final_attachments);


        // Update main table
        $qry = "UPDATE `fin_rxil_discounting` SET `organ_id`='$organ_id',`finacer_id`='$finacer_id',`prj_id`='$prj_id',`subprj_id`='$subprj_id',`invoice_type`='$inv_type',`invoice_name`='$inv_name',`limit`='$limit',`limit_used`='$limit_used',`limit_process`='$limit_process',`limit_available`='$limit_available',`prjValue` = '$prjValue',`prjCreditLimitValue` = '$prjCreditLimitValue',`prjDrCrBalance` = '$prjDrCrBalance',`prjInprocessValue`='$prjInprocessValue',`prjBalanceValue` ='$prjBalanceValue',`request_amount`='$req_amount',`credit_days`='$credit_days',`message`='$description',`attachments`='$attachment_paths',`created_by`='$session_id',`created_on`='$currentdate',`status`='$app_status',`stage`='$stage_no',`approved_by`='$approved_by' WHERE `id`='$id'";
        if (!mysqli_query($con, $qry)) {
            throw new Exception("Error updating discounting: " . mysqli_error($con));
        }

        mysqli_query($con, "UPDATE `fin_rxil_discounting_history` SET `app_status`='94' WHERE `discounting_id`='$id'");

        // -------------------- Insert History -------------------- 
        $histry_qry = mysqli_query($con, "INSERT INTO `fin_rxil_discounting_history` (`discounting_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`, `ip_addrs`) VALUES ('$id','$session_id','0','$app_status','$stage_no','$description','Updated','$currentdate','$ip_address') ");

        if (!$histry_qry) {
            throw new Exception("Error inserting history: " . mysqli_error($con));
        }

        // Delete old details
        if (!mysqli_query($con, "DELETE FROM `fin_rxil_discounting_details` WHERE `discounting_id`='$id'")) {
            throw new Exception("Error deleting old details: " . mysqli_error($con));
        }
        if (!mysqli_query($con, "DELETE FROM `fin_lc_rxil_report` WHERE `discounting_id`='$id'")) {
            throw new Exception("Error deleting old Trade report details: " . mysqli_error($con));
        }

        // -------------------- Loop through Invoice Rows --------------------
        if (isset($_POST['inv_no'])) {
            foreach ($_POST['inv_no'] as $key => $invoice_val) {

                $invoice_number = mysqli_real_escape_string($con, $invoice_val);
                // Handle empty values gracefully
                if (empty($invoice_number)) continue;

                $reqinvamount     = str_replace(',', '', $_POST['reqinvamount'][$key]);

                $inprocessamount  = mysqli_real_escape_string($con, $_POST['inprocessamount'][$key]);
                $paidamount       = mysqli_real_escape_string($con, $_POST['paidamount'][$key]);
                $availableamount  = mysqli_real_escape_string($con, $_POST['availableamount'][$key]);

                // Access challan_dt as array
                $raw_date = isset($_POST['challan_dt'][$key]) ? $_POST['challan_dt'][$key] : '';
                $invoice_dt = mysqli_real_escape_string($con, $raw_date);

                if ((float)$reqinvamount > (float)$availableamount) {
                    throw new Exception("Requested amount cannot exceed Invoice Balance Amount for $invoice_number");
                }

                // --- SUPPLIER (Type 1) - Uses JSON Data ---
                if ($inv_type == 1) {

                    $invc_id          = mysqli_real_escape_string($con, $_POST['invc_id'][$key]);
                    $invc_amount      = mysqli_real_escape_string($con, $_POST['invc_amount'][$key]);
                    $lc_inprocess_amnt = mysqli_real_escape_string($con, $_POST['lc_inprocess_amnt'][$key]);
                    $lc_paid_amnt     = mysqli_real_escape_string($con, $_POST['lc_paid_amnt'][$key]);

                    $json_data = isset($_POST['po_data_json'][$key]) ? $_POST['po_data_json'][$key] : '';

                    if (!empty($json_data)) {
                        $po_data_array = json_decode(html_entity_decode($json_data), true);

                        if (is_array($po_data_array) && count($po_data_array) > 0) {

                            //--- Specific POs inside this invoice
                            foreach ($po_data_array as $po_row) {

                                $po_id        = mysqli_real_escape_string($con, $po_row['po_id']);
                                $po_no        = mysqli_real_escape_string($con, $po_row['po_no']);
                                $po_uniq_id   = mysqli_real_escape_string($con, $po_row['po_uniq_id']);
                                $prjdisptch_uniq_id = mysqli_real_escape_string($con, $po_row['prjdisptch_uniq_id']);

                                $po_amount    = mysqli_real_escape_string($con, str_replace(',', '', $po_row['po_amount']));
                                $trade_amount = mysqli_real_escape_string($con, str_replace(',', '', $po_row['po_trade_amount']));
                                $po_inprocess = mysqli_real_escape_string($con, str_replace(',', '', $po_row['in_process']));
                                $po_paid      = mysqli_real_escape_string($con, str_replace(',', '', $po_row['paid']));
                                $po_balance   = mysqli_real_escape_string($con, str_replace(',', '', $po_row['balance']));
                                $req_val      = mysqli_real_escape_string($con, str_replace(',', '', $po_row['amount']));

                                if ((float)$req_val > (float)$po_balance) {
                                    throw new Exception("Requested amount cannot exceed Balance for $po_no");
                                }

                                // Insert into Details Table -- FIXED VARIABLE: $id instead of $last_id
                                $sql_details = "INSERT INTO `fin_rxil_discounting_details`
                                    (`discounting_id`, `invoice_type`, `invoice_name`, `invoice_no`, `amount`, `total_amount`, `invc_amount`, `po_no`, `invoice_dt`, `po_id`, `po_uniq_id`, `prjdisptch_uniq_id`, `po_inprocess`, `po_paid`, `po_balance`, `po_amount`, `trade_amount`, `inprocessamount`, `paidamount`, `availableamount`, `lc_inprocess_amnt`, `lc_paid_amnt`, `reqinvamount`, `status`) 
                                    VALUES 
                                    ('$id','$inv_type','$inv_name','$invoice_number','$req_val','$total_amount','$invc_amount','$po_no','$invoice_dt','$po_id','$po_uniq_id','$prjdisptch_uniq_id','$po_inprocess','$po_paid','$po_balance','$po_amount','$trade_amount','$inprocessamount','$paidamount','$availableamount','$lc_inprocess_amnt','$lc_paid_amnt','$reqinvamount','0')";

                                if (!mysqli_query($con, $sql_details)) {
                                    throw new Exception("Supplier Details Insert Failed: " . mysqli_error($con));
                                }

                                // FIXED VARIABLE: $id instead of $last_id
                                $rpt_sql = "INSERT INTO fin_lc_rxil_report 
                                    (discounting_id,`type`,trader,inv_no,inv_dt,inv_id,org_id,sup_id,po_no,po_id,po_amnt,invc_amnt,trd_lc_amnt,inprcs_amnt,paid_amnt,pndg_amnt,raisd_amnt,balance_amnt,po_inprcs,po_paid,po_blnc,`status`) 
                                    VALUES
                                    ('$id','1','RXIL','$invoice_number','$invoice_dt','$invc_id','$organ_id','$inv_name','$po_no','$po_id','$po_amount','$invc_amount','$trade_amount','$inprocessamount','$paidamount','0.00','$req_val','$availableamount','$po_inprocess','$po_paid','$po_balance','1')";

                                if (!mysqli_query($con, $rpt_sql)) {
                                    throw new Exception("Report Insert Failed: " . mysqli_error($con));
                                }
                            }
                        }
                    }
                } else {
                    // --- Vendor / Transporter Mode (No POs) ---
                    $type_dtls = ($inv_type == '2') ? "Vendor" : "Transporter";

                    $inv_amount_vendor = mysqli_real_escape_string($con, str_replace(',', '', $_POST['amount'][$key]));

                    // FIXED VARIABLE: $id instead of $last_id
                    $sql_details = "INSERT INTO `fin_rxil_discounting_details`(`discounting_id`, `invoice_type`, `invoice_name`, `invoice_no`, `amount`, `total_amount`, `invc_amount`, `inprocessamount`, `paidamount`, `availableamount`, `lc_inprocess_amnt`, `lc_paid_amnt`, `reqinvamount`, `status`) VALUES ('$id','$inv_type','$inv_name','$invoice_number','$reqinvamount','$total_amount','$inv_amount_vendor','$inprocessamount','$paidamount','$availableamount','0','0','$reqinvamount','0')";

                    if (!mysqli_query($con, $sql_details)) {
                        throw new Exception($type_dtls . " Details Insert Failed: " . mysqli_error($con));
                    }
                }
            }
        }

        //---------------- notification ----------------
        $histrytable       = "fin_rxil_discounting_history"; //- history table 
        $history_fornid    = "discounting_id";
        $histry_act_status = 'app_status'; //= history table where aproval_status status store
        $stagenocol        = "stage_no"; //- history table stage no
        $histry_apvlid     = "approved_by"; //= history table aproval_status by id

        $employeeid = getapprover($con, $menuid, $stage_no, $app_status, $prj_id, $subprj_id, $deptid, $total_amount, $session_id, $histrytable, $history_fornid, $id, $histry_act_status, $stagenocol, $histry_apvlid, $organ_id);

        $approver_ids = explode(',', $employeeid);

        $notificationmsg = "RXIL Discounting Request No.- " . $auto_ser . " and Amount " . $total_amount . " is  Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";


        foreach ($approver_ids as $approver_id) {
            saveNotice($con, $id, "RXIL Discounting Request", "", $menulink_url, "", $notificationmsg, $approver_id, $session_id, $currentdate);
        }
        //---------------- notification end-------


        mysqli_commit($con);

        //--- Activity logg
        $module_dtls = "finance/RXIL/discounting/discounting_view.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id, $sub_sub_module, $sub_sub_module2);

        echo "<script>alert('Discounting request updated successfully.');window.location.replace('mng_discounting.php');</script>";
        exit;
    } catch (Exception $e) {
        mysqli_rollback($con);
        error_log("RXIL Discounting Update Error: " . $e->getMessage());
        echo "<script>alert('Error: " . addslashes($e->getMessage()) . "');window.location.replace('mng_discounting.php');</script>";
        exit;
    }
}

$today  = date('Y-m-d');

if (isset($_GET['id'])) {
    $isEdit = true;
    $id = $_GET['id'];
    $edit_data = mysqli_query($con, "SELECT * FROM `fin_rxil_discounting` WHERE `id`=' $id' ");

    $edit_value = mysqli_fetch_object($edit_data);
    $edit_finacer_id  = $edit_value->finacer_id;
    $edit_organ_id    = $edit_value->organ_id;
    $edit_prj_id      = $edit_value->prj_id;
    $edit_subprj_id   = $edit_value->subprj_id;
    $edit_request_amount =  $edit_value->request_amount;
    $created_dt_data = date('Y-m-d', strtotime($edit_value->created_on));
    $cutoff          = '2026-03-15';
}
?>
<style>
    #quantity {
        table-layout: fixed;
        width: 100%;
    }

    #quantity th,
    #quantity td {
        word-wrap: break-word;
    }

    /* Style for invalid fields */
    input:invalid,
    select:invalid {
        border: 1px solid red;
    }

    /* Optionally, add style for showing error messages */
    small.error {
        color: red;
        display: block;
        margin-top: 5px;
    }
</style>
<!-- Sreedhar New Script  -->
<script>
    $(document).ready(function() {
        function updatePresentReqAmount() {

            let joWiseTotal = {};
            $('.invoiceTables tbody tr').each(function() {
                let jobNo = $(this).find('.invoiceJobNo').val();
                let reqAmt = parseFloat($(this).find('.reqinvamount').val()) || 0;
                if (jobNo) {
                    jobNo = jobNo.toString().trim();
                    if (!joWiseTotal[jobNo]) {
                        joWiseTotal[jobNo] = 0;
                    }
                    joWiseTotal[jobNo] += reqAmt;
                }
            });
            $('.present_reqAmountSumry').val('0.00');
            $('.joSummaryRow').each(function() {
                let currentJobNo = $(this).find('.jobodrNoSumry').val();
                if (!currentJobNo) return;
                currentJobNo = currentJobNo.toString().trim();
                if (joWiseTotal.hasOwnProperty(currentJobNo)) {
                    $(this).find('.present_reqAmountSumry').val(joWiseTotal[currentJobNo].toFixed(2));

                } else {
                    $(this).find('.present_reqAmountSumry').val('0.00');
                }
            });
        }
        $(document).on('keyup change', '.reqinvamount', function() {
            updatePresentReqAmount();
        });

        $(document).on('click', '.remove_field', function(e) {
            e.preventDefault();
            $(this).closest('tr').remove();
            updatePresentReqAmount();
        });

        $(document).on('click', '.invoiceJobNo', function(event) {
            event.preventDefault();
            let joNo = $(this).val();
            if (!joNo) {
                alert('Please Select Job Order Number First!');
                return;
            }

            $("#invdtlmodbdy").html('Please wait...');
            $("#invdtlmodhead").html('Loading...');
            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/payment_includes/joborder_details.php",
                data: {
                    jobid: joNo
                },
                beforeSend: function() {
                    $("#Loader").html(`
                    <div id="preloader-background">
                        <div id="circle-loader"
                            style="position: fixed; left:0; right:0; margin:0 auto;">
                        </div>
                        <svg id="centre-logo" width="0.833in" height="0.931in">
                            <image x="0px" y="0px" width="70px" height="70px"
                            xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                        </svg>
                    </div>
                `);
                },
                success: function(html) {
                    $("#Loader").html('');
                    $("#invdtlmodhead").html('Job Order Details');
                    $("#invdtlmodbdy").html(html);
                    $("#myModal2").modal('show');
                }
            });
        });


        $(document).on('click', '.joTradeValueSumry', function(event) {
            event.preventDefault();
            let row = $(this).closest('tr');
            let joNo = row.find('.jobodrNoSumry').val();
            let joValue = row.find('input[name="JobOrderTotValue[]"]').val();
            if (!joNo) return;
            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'JoValueClassfificatoin',
                    joNo: joNo,
                    joValue: joValue
                },
                success: function(html) {
                    $("#invdtlmodhead").html('Job Order Value Classification Details');
                    $("#invdtlmodbdy").html(html);
                    $("#myModal2").modal('show');
                }
            });
        });

        $(document).on('click', '.joInpAmountSumry', function(event) {
            event.preventDefault();
            let row = $(this).closest('tr');
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                type: "POST",
                data: {
                    // The below one is Commented beucase of the overall clculation 
                    action: "JoWiseDetailsViewTrade",
                    vnd_id: $('#inv_name_1').val(),
                    j_o_no: row.find('.jobodrNoSumry').val(),
                    resButNotApprv: row.find('.JObReqPendingAmountVSumry').val(),
                    penToAssign: row.find('.AssignPendingAmountVenJobSumry').val(),
                    penToBankingImport: row.find('.TotPendingBnkImprtSumry').val(),
                    totInprocessAmount: row.find('.joInpAmountSumry').val(),
                    variable1: '',
                    DisEditId: "<?php echo $_GET['id']; ?>",
                    
                    // action : "JoWiseDetailsView",
                    // vnd_id: $('#inv_name_1').val(),
                    // j_o_no: row.find('.jobodrNoSumry').val(),
                    // resButNotApprv : row.find('.vendrPayreqpending').val(), // Total Payment request pending Jo wise
                    // penToAssign : row.find('.AssignPendingAmountVenJobSumry').val(), // Total amount Assignment Pending Jo wise
                    // penToBankingImport : row.find('.TotPendingBnkImprtSumry').val(), // Banking import pending jo wise
                    // totInprocessAmount :  row.find('.joInpAmountSumry').val(),// Total inprocess amount Jo Wise
                    // variable2 : row.find('.directDbtReqPeindg').val(), // Total pending direct debit payment amount Jo Wise
                    // variable3 : row.find('.JObReqPendingAmountVSumry').val(), // Total pending Discounting payment amount Jo Wise
                },

                beforeSend: function() {
                    $("#invdtlmodhead").html('Please Wait...');
                    $("#invdtlmodbdy").html('Loading...');
                },

                success: function(res) {
                    $("#invdtlmodhead").html('Job Order Wise : Trade Total In-process Amount');
                    $("#invdtlmodbdy").html(res);
                    $('#myModal2').modal('show');
                }
            });
        });

    });

    function prjChangeFun() {
        var prjid = $('#project').val();
        if (prjid != "") {

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'getProjectReportValueNew',
                    p_id: prjid,
                    pageType: "<?php echo $_GET['id']; ?>",
                    requestType: 'Bill_Discounting',

                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                type: 'POST',
                success: function(response) {
                    $("#Loader").html('');

                    // Parse the JSON response
                    var parsedResponse = JSON.parse(response);

                    // ==========================================
                    // 1. PROJECT DETAILS (From ProjectDtls array)
                    // ==========================================
                    $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                    $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                    $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                    $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

                    // ==========================================
                    // 2. THE MAIN TOTALS (From totals array)
                    // ==========================================
                    $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                    $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026
                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);

                    // The Overall Balances
                    $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                    $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

                    // The Dr/Cr Balances
                    $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                    $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);

                    // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                    $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);

                    // ==========================================
                    // 3. DEBUG LEDGER SAVING (For Note 2!)
                    // ==========================================
                    sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                }
            });
        } else {
            $("#subprj_value").val('');
            $("#SprjCrL").val('');
            $("#SprjCrLId").val('');
            $("#sprjOveralCollection").val('');
            $("#totInprcesAmntSubprjwise").val('');
            $("#totPenPayreqSubprjWise").val('');
            $("#H_PendingChequeEntry").val('');
            $("#I_ApprovedChequeEntryNotIssued").val('');
            $("#totPenBankImpSubprjWise").val('');
            $("#totPenPayAsignSubprjWise").val('');
            $("#subprj_Incvalue").val('');
            $("#subprj_Incvalue_SW").val('');
            $("#sprjDRCRbalance").val('');
            $("#sprjDRCRbalance_sw").val('');
            $("#sprjOveralPaidAmount").val('');

        }
    }

    function extractDetails(usrtype, clickedInputField) {
        var p_no = $('#project').val();

        var action = "";
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';
        var variable4 = '';
        var variable5 = '';
        var variable6 = '';
        var variable7 = '';

        if (clickedInputField != 'getSubdetails') {
            $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        } else {
            $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        }

        if (clickedInputField == 'SubPrjCrlView') {
            action = "SubPrjCrlView";
            variable1 = $('#SprjCrLId').val();
            variable2 = p_no;

        } else if (clickedInputField == 'sprjDtlsview') {
            action = "sprjDtlsview";
            variable1 = p_no;
            variable3 = $("#totInprcesAmntSubprjwise").val();
            variable4 = $("#totPenPayreqSubprjWise").val();
            variable5 = $("#totPenPayAsignSubprjWise").val();
            variable6 = $("#totPenBankImpSubprjWise").val();
            variable2 = $('#H_PendingChequeEntry').val();
            variable7 = $('#I_ApprovedChequeEntryNotIssued').val();

        } else if (clickedInputField == 'sprjDRCRDtlsview') {
            action = "sprjDRCRDtlsview";
            variable1 = p_no;
            variable3 = $('#sprjOveralCollection').val(); //this varible name are not realted to it's name
            variable4 = $('#sprjDRCRbalance').val(); //this varible name are not realted to it's name
            variable5 = $('#sprjOveralPaidAmount').val(); //this varible name are not realted to it's name            

        } else if (clickedInputField == 'getSubdetails') {
            action = "getSubdetails";
            variable1 = p_no;
            variable3 = usrtype;
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: action,
                variable1: variable1,
                variable2: variable2,
                variable3: variable3,
                variable4: variable4,
                variable5: variable5,
                variable6: variable6,
                variable7: variable7,
                pageType: "<?php echo $_GET['id']; ?>",
                requestType: 'Bill_Discounting',
            },

            success: function(res) {
                if (clickedInputField == 'getSubdetails') {
                    $("#invdtlmodhead3").html("Details view ");
                    $("#invdtlmodbdy3").empty().html(res);
                } else {
                    $("#invdtlmodbdy").empty().html(res);
                    if (clickedInputField == "SubPrjCrlView") {
                        $("#invdtlmodhead").html('Project Credit Limit Details');
                    } else if (clickedInputField == "sprjDtlsview") {
                        $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                    } else if (clickedInputField == 'jobodervalue') {
                        $("#invdtlmodhead").html('Job Oder Details View ');
                    } else if (clickedInputField == 'sprjDRCRDtlsview') {
                        $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                    }
                }

            }
        });
    }

    // function DetailsViewofThis(Types, category) {

    //     $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

    //     var p_no = $('#project').val();

    //     $("#invdtlmodhead3").html(Types);
    //     $.ajax({
    //         url: "<?php // echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
    //         type: "POST",
    //         data: {
    //             action: 'DetailsViewofThis',
    //             subAction: category,
    //             p_no: p_no,
    //             pageType: "<?php // echo $_GET['id']; ?>",
    //             requestType: 'Bill_Discounting',

    //         },
    //         success: function(res) {
    //             $("#invdtlmodbdy3").html(res);
    //         }
    //     });
    // }
    
    function DetailsViewofThis(Types, category) {
        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
        var vnd_id = '';
        var JoId = "";
        var invType = $('input[name="invoiceDetails"]:checked').val() || 0;
        if (invType == '2') {
            vnd_id = $("#inv_name_1").val();
            if ($("#joNo").length) {
                JoId = $("#joNo").val();
            }
        }
        var p_no = $('#project').val();
        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                p_no: p_no,
                sp_no: '',
                vnd_id: vnd_id,
                JoId: JoId,
                bmsid: '',
                DispageType: "<?php echo $_GET['id']; ?>",
            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }
    

    function DetailsViewofDis(Types, category) {
        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
        var vnd_id = '';
        var JoId = "";
        var invType = $('input[name="invoiceDetails"]:checked').val() || 0;
        if (invType == '2') {
            vnd_id = $("#inv_name_1").val();
            if ($("#joNo").length) {
                JoId = $("#joNo").val();
            }
        }
        var p_no = $('#project').val();
        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofDis',
                subAction: category,
                p_no: p_no,
                sp_no: '',
                vnd_id: vnd_id,
                JoNo: JoId,
                pageType: "<?php echo $_GET['id']; ?>",
            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }

    // job related
    function fethAllJoDetials(orgId, prjId, sprjId, vndId) {

        if (vndId != '') {
            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'fethAllJoDetials',
                    orgId: orgId,
                    prjId: prjId,
                    sprjId: sprjId,
                    vndId: vndId,
                    pageType: "<?php echo $_GET['id']; ?>"
                },
                beforeSend: function() {
                    $("#Loader").html(`
                    <div id="preloader-background">
                        <div id="circle-loader"
                        style="position: fixed; left:0; right:0; margin:0 auto;">
                        </div>
                        <svg id="centre-logo" width="0.833in" height="0.931in">

                            <image x="0px" y="0px"
                            width="70px"
                            height="70px"

                            xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />

                        </svg>

                    </div>
                `);
                },

                cache: false,
                success: function(html) {
                    $("#Loader").html('');
                    $(".AllTotalJoDtails").html(html);
                },
                error: function(xhr, status, error) {
                    $("#Loader").html('');
                    console.error(status + " - " + error);
                    $(".AllTotalJoDtails").html(`
                    <div class="alert alert-danger text-center">
                        Failed to load Job Order details.
                    </div>
                `);
                }
            });
        } else {
            $(".AllTotalJoDtails").html(`
                    <div class="alert alert-danger text-center">
                        Please select Vendor .
                    </div>
                `);
        }
    }
</script>
<!--  sreedhar new script end hear-->
<div id="page-wrapper" style="overflow:hidden;">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Update Discounting
                    <span class="float-right list_icon mt-1">
                        <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                        <input type="hidden" id="discId" value="<?php echo $_GET['id']; ?>">
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form class="form-row" method="POST" id="discountForm" enctype="multipart/form-data">

                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="organisation">Organisation</label>
                                    <select name="organisation" class="form-control select2" id="organisation">
                                        <option value="">-- Select Organisation --</option>
                                        <?php
                                        $organisation_list = mysqli_query($con, "SELECT DISTINCT x.orgnz_id, o.organisation,o.id as orgid FROM fin_rxil_financer AS x INNER JOIN prj_organisation AS o ON o.id = x.orgnz_id WHERE x.status=1 ORDER BY `organisation` ASC");
                                        while ($org = mysqli_fetch_object($organisation_list)) {
                                            $selected = ($edit_organ_id == $org->orgid) ? 'selected' : '';
                                            echo '<option value=' . $org->orgid . ' ' . $selected . '>' . $org->organisation . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <small id="organisation_error" style="color: red; display: none;">Please select an organisation.</small>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="financer">Financer</label>
                                    <select name="financer" class="form-control select2" id="financer" onchange="fetch_finance_data();">
                                        <option value="">-- Select Financer --</option>
                                        <?php
                                        $org_id_to_fetch = (isset($edit_organ_id)) ? $edit_organ_id : 0;
                                        $saved_financer_id = (isset($edit_finacer_id)) ? $edit_finacer_id : 0;
                                        $added_financers = [];
                                        $is_expired_selected = false;

                                        if ($org_id_to_fetch > 0) {
                                            $sql_valid = "SELECT x.`financer_id`, y.`id` AS sub_id, y.`companynm`, d.`bank_id` FROM `fin_rxil_financer` x INNER JOIN `fin_rxil_financer_dtls` d ON x.`id` = d.`financer_id` INNER JOIN `prj_creditor` y ON x.`financer_id` = y.`id` WHERE x.`status`='1' AND x.`orgnz_id` ='$org_id_to_fetch' AND x.`valid_dt` <= '$today' AND x.`valid_upto` >= '$today' GROUP BY x.`financer_id` ORDER BY y.`companynm` ASC";

                                            $result_valid = mysqli_query($con, $sql_valid);

                                            while ($row = mysqli_fetch_assoc($result_valid)) {
                                                $bank_id = intval($row['bank_id']);
                                                $limitqry = mysqli_query($con, "SELECT 1 FROM fin_rxil_bnk_limit WHERE bank_id ='$bank_id' AND orgnz_id='$org_id_to_fetch' AND status = '1' AND valid_dt <= '$today' AND valid_upto >= '$today' LIMIT 1");
                                                if ($limitqry && mysqli_num_rows($limitqry) > 0) {
                                                    $selected = ($saved_financer_id == $row['sub_id']) ? 'selected' : '';
                                                    echo '<option value="' . $row['sub_id'] . '" ' . $selected . '>' . $row['companynm'] . '</option>';
                                                    $added_financers[] = $row['sub_id'];
                                                }
                                            }
                                            // If we are in edit mode AND the saved financer hasn't been added yet (because it's expired/invalid)
                                            if ($saved_financer_id > 0 && !in_array($saved_financer_id, $added_financers)) {
                                                $sql_saved = "SELECT y.`id` AS sub_id, y.`companynm` FROM `prj_creditor` y WHERE y.`id` = '$saved_financer_id'";

                                                $result_saved = mysqli_query($con, $sql_saved);
                                                if ($row_saved = mysqli_fetch_assoc($result_saved)) {
                                                    echo '<option value="' . $row_saved['sub_id'] . '" selected>' . $row_saved['companynm'] . ' (Expired/Invalid)</option>';
                                                    $is_expired_selected = true;
                                                }
                                            }
                                        }
                                        ?>
                                    </select>
                                    <?php
                                    if ($is_expired_selected) {
                                        echo '<small id="expired_msg" style="color: red; font-weight: bold; display: block; margin-top: 5px;">This financer is Invalid/Expired</small>';
                                    }
                                    ?>
                                    <small id="financer_error" style="color: red; display: none;">Please select a financer.</small>
                                </div>
                            </div>
                            <?php if (!$is_expired_selected) {
                                $totalLimit  = 0;
                                $totalLimit1 = 0;
                                $Limit_Val   = 0.00;
                                $limit_used  = 0.00;

                                $banks = [];
                                $sql = "SELECT d.`bank_id` FROM `fin_rxil_financer_dtls` d JOIN `fin_rxil_financer` a ON a.`id` = d.`financer_id` WHERE a.`financer_id` = $edit_finacer_id AND a.`orgnz_id` ='$edit_organ_id' AND a.`status` ='1' ";

                                $result = mysqli_query($con, $sql);
                                if ($result) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $banks[] = $row;
                                    }
                                }

                                foreach ($banks as $bank) {
                                    $bank_id = intval($bank['bank_id']);

                                    $limitqry = mysqli_query($con, "SELECT limit_val, valid_dt, valid_upto  FROM fin_rxil_bnk_limit  WHERE bank_id = $bank_id AND orgnz_id ='$edit_organ_id' AND status ='1' AND valid_dt <= '$today' AND valid_upto >= '$today' ORDER BY valid_dt DESC  LIMIT 1 ");

                                    if ($limitqry && mysqli_num_rows($limitqry) > 0) {
                                        $limitdata = mysqli_fetch_assoc($limitqry);
                                        $limit = (float)$limitdata['limit_val'];
                                    } else {
                                        $limit = 0.00;
                                    }

                                    $Limit_Val += $limit;
                                }
                                $paid_qry = mysqli_query($con, "SELECT SUM(y.amount) AS total_paid_amnt FROM `fin_payment_entry_rxil` y INNER JOIN `fin_payment_entry` p ON y.`payent_id`=p.`id` INNER JOIN `fin_rxil_discounting` x ON y.`req_no`=x.`discount_req_no` WHERE y.`organ_id`='$edit_organ_id' AND y.`financer_id`='$edit_finacer_id' AND p.pay_approval_stat IN ('2')");
                                $ftch_paid_qry    = mysqli_fetch_object($paid_qry);
                                $total_paid_amnt  = $ftch_paid_qry->total_paid_amnt ?? 0;

                                $limit_used       = (float)$total_paid_amnt;


                                //--inprocess Ammount 
                                $sql_qry = mysqli_query($con, "SELECT SUM(x.request_amount) AS Tolat_inprcsAmount, p.pay_approval_stat FROM `fin_rxil_discounting` x LEFT JOIN `fin_payment_entry_rxil` y ON y.req_no = x.discount_req_no LEFT JOIN fin_payment_entry p ON y.payent_id = p.id WHERE x.organ_id = '$edit_organ_id' AND x.finacer_id = '$edit_finacer_id' AND x.status != '6' AND (p.pay_approval_stat IS NULL OR p.pay_approval_stat NOT IN ('2','3','6')) AND x.id != '$id'");

                                $ftch_disAmount = mysqli_fetch_object($sql_qry);
                                $totalAmount = $ftch_disAmount->Tolat_inprcsAmount ?? 0;

                                $limit_process = (float) $totalAmount;
                            } ?>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <label for="limit">Financer Limit</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="limit" id="limit" value="<?php echo $Limit_Val ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="limit_val">Financer Limit Used/Limit Assigned</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="limit_used" id="limit_used" value="<?php echo $limit_used; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="limit_process">Financer Limit In Process</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="limit_process" id="limit_process" value="<?php echo $limit_process; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="limit_avail">Financer Limit Available</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="limit_available" id="limit_available" value="" readonly>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="project">Project</label>
                                    <select name="project" id="project" class="form-control select2" onchange="get_subproject();prjChangeFun(); get_particular_users_list();">
                                        <?php
                                        $prjqr = mysqli_query($con, "SELECT `id`, `pname` FROM `prj_project` WHERE `status`='1' AND `ptype_org`='$edit_organ_id' "); //AND (OR ptype='Corporate') Removed Sreedhar as per Request of Gayatri mam 13-10-2025
                                        echo '<option value="">-- Select Project --</option>';
                                        while ($fthprj = mysqli_fetch_object($prjqr)) {
                                            $selected = ($edit_prj_id == $fthprj->id) ? 'selected' : '';
                                            echo "<option value='" . htmlspecialchars($fthprj->id, ENT_QUOTES) . "' $selected>" . htmlspecialchars($fthprj->pname, ENT_QUOTES) . "</option>";
                                        }
                                        ?>
                                    </select>
                                    <small id="project_error" style="color: red; display: none;">Please select a Project.</small>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="subproject">Sub project:</label>
                                    <select name="subproject" id="subproject" class="form-control select2" onchange="get_particular_users_list();">
                                        <?php
                                        $subprjqr = mysqli_query($con, "SELECT `id`, `spname` FROM `prj_subproject` WHERE `status`='1' AND `pid`='$edit_prj_id' ");
                                        echo '<option value="">-- Select Sub Project --</option>';
                                        while ($fthsubprj = mysqli_fetch_object($subprjqr)) {
                                            $selected = ($edit_subprj_id == $fthsubprj->id) ? 'selected' : '';
                                            echo "<option value='" . htmlspecialchars($fthsubprj->id, ENT_QUOTES) . "' $selected>" . htmlspecialchars($fthsubprj->spname, ENT_QUOTES) . "</option>";
                                        }
                                        ?>
                                    </select>
                                    <small id="subproject_error" style="color: red; display: none;">Please select a Sub project.</small>
                                </div>
                            </div>

                            <!-- Newly added Sreedhar-->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 15px;">
                                <label for="totvendorpaid">Project Value </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="subprj_value" id="subprj_value" placeholder="0.00" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 15px;">
                                <label for="prjnm">Project Credit Limit <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="SprjCrL" id="SprjCrL" onclick="extractDetails('creditLimitview', 'SubPrjCrlView')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 15px;">
                                <label for="totvendorpaid">Project Debit/Credit Balance </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="sprjDRCRbalance_sw" id="sprjDRCRbalance_sw" onclick="extractDetails('', 'sprjDRCRDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly> <!----Subproject wise total Collection Amount--->
                                    <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly> <!----Subproject wise total Collection Amount--->
                                    <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly> <!---- Subproject Wise total paid Amount ='2' --->
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 15px;">
                                <label for="prjnm">Inprocess Amount (Project Wise) <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly> <!----Payment Request Pending Sub-project Wise--->
                                    <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly> <!----Cheque Entry Pending Project  Wise //Newly did 16-04-2026--->
                                    <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly> <!----Cheque Entry aprpoved but not Issued Project  Wise //Newly did 16-04-2026--->
                                    <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                    <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 15px;">
                                <label for="sprjnmb">Project Balance <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="hidden" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" placeholder="0.00" readonly>
                                    <input type="text" class="form-control" name="subprj_Incvalue_SW" id="subprj_Incvalue_SW" placeholder="0.00" readonly>
                                    <small id="projectBlanace_error" style="color: red; display: none;">Project balance Needed.</small>
                                </div>
                            </div>
                            <!-- End of New added sreedhar -->

                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="req_amount">Request Amount</label>
                                    <div class="input-group" style="width: 100%;">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control" name="req_amount" id="req_amount" value=" <?php echo (float)$edit_request_amount; ?>" readonly>
                                    </div>
                                </div>
                                <div id="error_message" style="color: red; display: none;"></div>
                            </div>

                            <!-- <div id="error_message" style="color: red; display: none;"></div> -->
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="credit_days">Credit Days</label>
                                    <input type="text" class="form-control" name="credit_days" id="credit_days" value="<?php echo $edit_value->credit_days ?>" onkeypress="return isNumber(event)">
                                    <small id="credit_days_error" style="color: red; display: none;">Please enter a valid number.</small>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="description">Message :</label>
                                    <textarea name="description" id="description" class="form-control" rows="2"></textarea>
                                    <small id="message_error" style="color: red; display: none;">Please enter your message here...</small>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="attachment">Attachment <span style="color:blue;">(multiple attachment) </span><span class="field_mandatory">*</span></label>

                                    <?php
                                    if (isset($_GET['id'])) { ?>
                                        <input type="hidden" name="attchfile[]" value="<?= htmlspecialchars($edit_value->attachments) ?>">
                                        <input type="file" class="form-control" name="attach[]" id="attach" multiple>
                                    <?php
                                        if ($created_dt_data < $cutoff) {
                                            $attachments = explode(',', $edit_value->attachments);
                                            foreach ($attachments as $attachment) {
                                                $attachment = trim($attachment);
                                                if (!empty($attachment)) {
                                                    // echo '<div style="margin-bottom: 10px;">';
                                                    echo '<a href="' . SITE_URL . '/basic/finance/RXIL/bill_discount_uploads/' . $attachment . '" target="_blank">' . $attachment . '</a>';
                                                    // echo ' <button type="button" class="btn btn-danger btn-sm remove-attachment" data-file="' . $attachment . '">X</button>';
                                                    // echo '</div>';
                                                }
                                            }
                                        } else {
                                            $attachments = explode(',', $edit_value->attachments);
                                            foreach ($attachments as $attachment) {
                                                $attachment = trim($attachment);
                                                if (!empty($attachment)) {
                                                    // echo '<div style="margin-bottom: 10px;">';
                                                    echo '<a href="bill_discount_uploads/' . $attachment . '" target="_blank">' . $attachment . '</a>';
                                                    // echo ' <button type="button" class="btn btn-danger btn-sm remove-attachment" data-file="' . $attachment . '">X</button>';
                                                    // echo '</div>';
                                                }
                                            }
                                        }
                                    } ?>
                                </div>
                            </div>
                            <?php
                            $qry = mysqli_query($con, "SELECT * FROM fin_rxil_discounting_details WHERE discounting_id = $id");
                            $ftch = mysqli_fetch_object($qry) ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <h5 class="border-bottom fw-bolder">Invoice Details:</h5>
                                <div class="form-group">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td>
                                                <label for="supplier">Invoice Details For:</label>
                                            </td>
                                            <td>
                                                <input type="radio" id="supplier" name="invoiceDetails" value="1" <?php echo ($ftch->invoice_type == 1) ? 'checked' : ''; ?>>
                                                <label for="supplier">Supplier</label>
                                            </td>
                                            <td>
                                                <input type="radio" id="vendor" name="invoiceDetails" value="2" <?php echo ($ftch->invoice_type == 2) ? 'checked' : ''; ?>>
                                                <label for="vendor">Vendor</label>
                                            </td>
                                            <td>
                                                <input type="radio" id="transporter" name="invoiceDetails" value="3" <?php echo ($ftch->invoice_type == 3) ? 'checked' : ''; ?>>
                                                <label for="transporter">Transporter</label>
                                            </td>
                                            <td>
                                                <select name="inv_name" id="inv_name_1" class="form-control inv_name select2" data-index="1" onchange="all_editdata();">
                                                    <?php
                                                    if ($ftch->invoice_type == 1) {
                                                        // Query to fetch all Supplier names
                                                        $supplier_query = "SELECT z.id as MrnID,a.prj_id,a.sp_id,x.id AS xid,c.id as OrgId,c.organisation, x.supplier_name AS name FROM prj_mrn z ,prj_inventory y ,prj_supplier x ,prj_dispatch a ,prj_organisation c ,fin_inv_proc_supplier b WHERE z.suplr_name_id = x.id AND z.godwn_id = y.id AND z.inv_no = a.inv_no AND z.suplr_name_id = a.suplr_name_id AND z.ordr_dt = a.ordr_dte AND z.godwn_id = a.godwn_id AND a.org_name_id=c.id AND z.is_supplier_assign='1' AND z.is_cancel=0 AND z.mrn_status='3' AND a.status='1' AND z.status = '1' AND x.id = b.suplr_id AND a.org_name_id = '$edit_value->organ_id' AND a.prj_id= '$edit_value->prj_id' AND a.sp_id= '$edit_value->subprj_id' AND x.status = '1' GROUP BY name ORDER BY x.id DESC";
                                                        $result = mysqli_query($con, $supplier_query);
                                                        while ($row = mysqli_fetch_assoc($result)) {
                                                            echo "<option value='{$row['xid']}' " . ($ftch->invoice_name == $row['xid'] ? 'selected' : '') . ">{$row['name']}</option>";
                                                        }
                                                    } elseif ($ftch->invoice_type == 2) {
                                                        // Query to fetch all Vendor names
                                                        $vendor_query = "SELECT x.id AS xid, x.vendor_name AS name FROM prj_vendor x JOIN fin_voucher y ON x.id = y.vendornm JOIN fin_voucher_details z ON y.id = z.voucher_id WHERE y.org = '$edit_value->organ_id' AND y.projnm= '$edit_value->prj_id' AND z.subproj= '$edit_value->subprj_id' GROUP BY name ORDER BY x.id DESC";

                                                        $result = mysqli_query($con, $vendor_query);
                                                        while ($row = mysqli_fetch_assoc($result)) {
                                                            echo "<option value='{$row['xid']}' " . ($ftch->invoice_name == $row['xid'] ? 'selected' : '') . ">{$row['name']}</option>";
                                                        }
                                                    } elseif ($ftch->invoice_type == 3) {
                                                        // Query to fetch all Transporter names
                                                        $transporter_query = "SELECT x.id AS xid, x.transport_name AS name FROM prj_transport x JOIN transport_entry y  ON x.id = y.transporter WHERE y.org = '$edit_value->organ_id' AND y.project= '$edit_value->prj_id' AND y.subproj= '$edit_value->subprj_id' AND y.status='1' GROUP BY name ORDER BY x.id DESC";
                                                        $result = mysqli_query($con, $transporter_query);
                                                        while ($row = mysqli_fetch_assoc($result)) {
                                                            echo "<option value='{$row['xid']}' " . ($ftch->invoice_name == $row['xid'] ? 'selected' : '') . ">{$row['name']}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="5">
                                                <small id="invoicename_error" style="color: red; display: none;">Please select invoice name acoording to invoice type</small>
                                            </td>
                                            <small id="invoiceDetails_error" style="color: red; display: none;">Please select any radio</small>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <!-- For Supplier only -->
                            <div id="suppler_details">
                                <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12" style="padding:5px;">
                                    <label for="note" style="color:red"> ** Note :</label>
                                    <label for="" style="color:blue">Invoice Amount = </label> <label style="color:darkred"> ( </label> Get Invoice Amount from Invoice Number <label style="color:darkred"> ) </label> <label style="color: #1cbb0e;"> , </label>
                                    <label for="" style="color:blue">Trade Inorocess Amount = </label> <label style="color:darkred"> ( </label> RXIL Discounting Amount which is Not Canceled Or Rejected and Not Paid <label style="color:darkred"> ) </label> <label style="color: #1cbb0e;"> , </label>
                                    <label for="" style="color:blue">Trade Paid Amount = </label> <label style="color:darkred"> ( </label> RXIL Discounting Amount which Approved and Paid <label style="color:darkred"> ) </label> <label style="color: #1cbb0e;"> , </label>
                                    <label for="" style="color:blue">Balance Amount = </label> <label style="color:darkred"> ( </label> Trade Inprocess Amount <label style="color:red"> + </label> Trade Paid Amount <label style="color:red"> + </label>LC Inprocess Amount <label style="color:red"> + </label>LC Paid Amount) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Invoice Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label><br>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped append_feild" id="quantity">
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th class="text-center">Slno</th>
                                                    <th class="text-center">Invoice No</th>
                                                    <th class="text-center">Invoice Amount</th>
                                                    <!--  <th class="text-center">Po No</th>
                                                        <th class="text-center">Po Amount</th>
                                                        <th class="text-center">Po Trade Amount</th>
                                                        <th class="text-center">Inprocess Amount</th>
                                                        <th class="text-center">Paid Amount</th>
                                                        <th class="text-center">Available Amount</th>
                                                        <th class="text-center">Request Amount</th> -->
                                                    <th class="text-center">Trade Inprocess Amount</th>
                                                    <th class="text-center">Trade paid Amount</th>
                                                    <th class="text-center">LC Inprocess Amount</th>
                                                    <th class="text-center">LC paid Amount</th>
                                                    <th class="text-center">Invoice Balance Amount</th>
                                                    <th class="text-center">Request Amount</th>
                                                    <th class="text-center">
                                                        <button class="btn btn-primary btn-xs add_append_button">+</button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody_dtls">

                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="8" class="text-right"><strong>Total Amount:</strong></td>
                                                    <td>
                                                        <div class="input-group" style="width: 100%;">
                                                            <input type="text" name="total_amount" id="total_amount" class="form-control" value="" readonly>
                                                        </div>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                                <span id="no_invoice_error" style="display:none; color:red;"></span>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!--tranpoter -->
                            <div class="col-lg-12 col-md-12" id="tansptr_details">
                                <div class="table-responsive">
                                    <table class="table table-striped append_feild" id="quantity">
                                        <thead>
                                            <tr class="bg-dark">
                                                <th class="text-center">Slno</th>
                                                <th class="text-center">Invoice No</th>
                                                <th class="text-center">Amount</th>
                                                <th class="text-center">Inprocess Amount</th>
                                                <th class="text-center">Paid Amount</th>
                                                <th class="text-center">Available Amount</th>
                                                <th class="text-center">Request Inv Amount</th>
                                                <th class="text-center">
                                                    <button class="btn btn-primary btn-xs add_append_button">+</button>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_dtls_transport">
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="6" class="text-right"><strong>Total Amount:</strong></td>
                                                <td>
                                                    <div class="input-group" style="width: 100%;">
                                                        <input type="text" name="total_amount" id="total_amount" class="form-control" value="" readonly>
                                                    </div>
                                                </td>
                                                <td></td>
                                            </tr>
                                            <span id="no_invoice_error" style="display:none; color:red;"></span>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <!-- // 11-05-2026 #Sreedhar Changed hear from New -->
                            <!--Vendor -->
                            <div class="col-lg-12 col-md-12" id="vnder_details">
                                <div class="AllTotalJoDtails"></div>
                                <small class="text-danger" style="margin: auto;font-weight: bold;text-align: right;display: block; ">
                                    JO Balance = (JO Credit Limit + Selected Invoice Value) - (JO In-Process Amount + JO Paid Amount)
                                </small>
                                <small class="text-primary" style="margin: auto;font-weight: bold;text-align: right;display: block; ">
                                    If the JO Balance is greater than the JO Trade Value, the JO Balance will be set to the JO Trade Amount.
                                </small>
                                <div class="table-responsive" style=" overflow-y: auto;">
                                    <table class="table table-striped append_feild invoiceTables" id="quantity" style="min-width: 1100px;">
                                        <thead class="bg-dark text-white">
                                            <tr>
                                                <th style="width:50px;" class="text-center">Slno</th>
                                                <th style="width:120px;" class="text-center">Invoice No</th>
                                                <th style="width:150px;" class="text-center">Invoice Amount</th>
                                                <th style="width:150px;" class="text-center">Invoice Inprocess Amount</th>
                                                <th style="width:150px;" class="text-center">Invoice Paid Amount</th>
                                                <th style="width:150px;" class="text-center">Invoice Available Amount</th>
                                                <th style="width:120px;" class="text-center">JO Number</th>
                                                <th style="width:150px;" class="text-center">Request Inv Amount</th>
                                                <th style="width:50px;" class="text-center">
                                                    <button type="button" class="btn btn-primary btn-xs add_append_button">+</button>
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody id="tbody_dtls_vendor">
                                            <!-- dynamic rows -->
                                        </tbody>

                                        <tfoot>
                                            <tr>
                                                <td colspan="7" class="text-end">
                                                    <strong>Total Amount:</strong>
                                                </td>

                                                <td colspan="2">
                                                    <input type="text" name="total_amount" id="total_amount" class="form-control" value="" readonly>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <span id="no_invoice_error" style="display:none; color:red;"></span>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <input type="submit" name="updatesbmt" id="updatesbmt" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<div id="Loader"></div>

<!-- modal Invoice No wise-->
<div class="modal fade" id="reqAmountDetailsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Select PO Amount AND Invoice Number </h4>
            </div>
            <div class="modal-body" id="req_amount_modal_body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Select</th>
                            <th>PO No</th>
                            <th>PO Amount</th>
                            <th>PO Trade Amount</th>
                            <th>In Process</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th>Request</th>
                        </tr>
                    </thead>
                    <tbody id="poTableBody"></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="7" align="right"><b>Total</b></td>
                            <td>
                                <input type="text" id="total_req_amount" class="form-control" readonly>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" onclick="applyPoAmount()">Apply</button>
            </div>
        </div>
    </div>
</div>
<!-- modal Invoice No wise-->

<!-- modal -->
<div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">PO Details</h4>
            </div>
            <div class="modal-body">
                <div class="loader">
                    Your request is processing.....please wait
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="poopenmodal_amnt" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">PO Amount Details</h4>
            </div>
            <div class="modal-body">
                <div class="loader">
                    Your request is processing.....please wait
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /#page-wrapper -->

<!-- Sreedhar Modals for the Project Creidt Limit and other  -->
<div class="modal fade" id="myModal2" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #fafafa;">
            <div class="modal-header">
                <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
                <h4 class="modal-title" id="invdtlmodhead">Invoice Note Details</h4>
            </div>
            <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="myModal69" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
                <h4 class="modal-title" id="invdtlmodhead3">Vendor Invoice Note Details</h4>
            </div>
            <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- End hear Sreedhar Modals for the Project Creidt Limit and other  -->

<?php require_once('../../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $("#organisation").change(function() {
        $("#project").html('<option value="">-- Select Project --</option>');
        $("#subproject").html('<option value="">-- Select Sub-Project --</option>');
        $("#financer").html('<option value="">-- Select Financer --</option>');

        $("#inv_name_1").html('<option value="">Select</option>');
        $("#inv_name_1").val('').trigger('change');

        $("#limit").val('0.00');
        $("#limit_used").val('0.00');
        $("#limit_process").val('0.00');
        $("#limit_available").val('0.00');
        $("#req_amount").val('');
        $("#total_amount").val('');
        $("#error_message").hide();
        $("#req_amount").css('border', '1px solid #ccc');

        //--Fetch New Data
        get_financer();
        get_project();
    });

    //===== For Financer 
    function get_financer() {
        $('#expired_msg').hide();
        var orgname = $('#organisation').val();
        if (orgname != '') {
            $.ajax({
                url: "function_ajax.php",
                type: "POST",
                data: {
                    action: "Financer_Dtls",
                    orgname: orgname
                },
                success: function(response) {
                    // CORRECTED: Use .html() to insert the <option> tags
                    $("#financer").html(response);
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                }
            });
        } else {
            $("#financer").html('<option value="">-- Select Financer --</option>');
        }
    }

    //==== For Project 
    function get_project() {
        var organnm = $('#organisation').val();
        if (organnm !== '') {
            $.ajax({
                url: "function_ajax.php",
                data: {
                    action: "Project_Dtls",
                    organnm: organnm
                },
                type: 'POST',
                success: function(data) {
                    var sd = $.trim(data);
                    $("#project").html(sd);
                }
            });
        }
        //get_subproject();
    }

    //===== For Sub Project
    function get_subproject() {
        var pname = $('#project').val();
        if (pname != '') {
            $.ajax({
                url: "function_ajax.php",
                data: {
                    action: "SubProject_Dtls",
                    prj_id: pname
                },
                type: 'POST',
                success: function(data) {
                    var sd = $.trim(data);
                    $("#subproject").html(sd);
                }
            });
        } else {
            $("#subproject").html('<option value="">-- Select Sub Project --</option>');
        }
    }

    //===== For Limit, Limit Used/Limit Assigned, Limit In Process, Limit Available
    function fetch_finance_data() {
        var fincerId = $('#financer').val();
        var orgId = $('#organisation').val();
        var discId = $('#discId').val();

        if (fincerId != '') {
            $.ajax({
                url: "function_ajax.php",
                type: 'POST',
                data: {
                    action: "finance_Calculation_data_Dtls",
                    fincerId: fincerId,
                    orgId: orgId,
                    discId: discId
                },
                dataType: 'json',
                success: function(response) {
                    if (response) {
                        $("#limit").val(response.limit || '0.00');
                        $("#limit_process").val(response.limit_process || '0.00');
                        $("#limit_used").val(response.limit_used || '0.00');

                        calculate_available_limit();
                    } else {
                        console.error('Invalid response from the server.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error: " + error);
                }
            });
        } else {
            $("#limit").val('0.00');
            $("#limit_process").val('0.00');
            $("#limit_used").val('0.00');
        }
    }

    //===Calculate available amount 
    function calculate_available_limit() {
        var limit = parseFloat($("#limit").val().replace(/[₹, ]/g, '').trim()) || 0;
        var limit_used = parseFloat($("#limit_used").val().replace(/[₹, ]/g, '').trim()) || 0;
        var limit_process = parseFloat($("#limit_process").val().replace(/[₹, ]/g, '').trim()) || 0;

        var available_limit = limit - (limit_used + limit_process);
        //var available_limit = limit - limit_process;

        $("#limit_available").val(available_limit.toFixed(2));
    }

    $(document).ready(function() {
        all_editdata();
        $("#limit, #limit_used, #limit_process").on("input", calculate_available_limit);
        calculate_available_limit();
        prjChangeFun();
    });

    function all_editdata() {
        var discId = $('#discId').val();
        var invType = $('input[name="invoiceDetails"]:checked').val() || 0;
        var organisation = $('#organisation').val();
        var project = $('#project').val();
        var subproject = $('#subproject').val();
        var finnacer = $('#financer').val();
        var inv_name_1 = $('#inv_name_1').val();
        $.ajax({
            url: 'get_discounting_clcutn_dtls_ajax.php',
            type: 'POST',
            dataType: 'html',
            data: {
                action: "listed_data",
                organisation: organisation,
                finnacer: finnacer,
                project: project,
                subproject: subproject,
                inv_type: invType,
                disc_id: discId,
                inv_name: inv_name_1
            },
            beforeSend: function() {
                if (invType == '1') {
                    var loadingRow = '<tr><td colspan="10" class="text-center" style="padding:20px; font-weight:bold; color:#555;">' +
                        '<i class="fa fa-spinner fa-spin" style="font-size:24px;"></i><br>Loading Details...</td></tr>';
                    $('#tbody_dtls').html(loadingRow);
                } else {
                    var loadingRow = '<tr><td colspan="8" class="text-center" style="padding:20px; font-weight:bold; color:#555;">' +
                        '<i class="fa fa-spinner fa-spin" style="font-size:24px;"></i><br>Loading Details...</td></tr>';
                    $('#tbody_dtls_vendor').html(loadingRow);
                }
            },
            success: function(response) {
                if (invType == '1') {
                    if (response.trim() !== "") {
                        $('#tbody_dtls').html(response);
                    } else {
                        $('#tbody_dtls').empty(); // for clean
                    }
                } else if (invType == '2') {
                    if (response.trim() !== "") {
                        $('#tbody_dtls_vendor').html(response);
                    } else {
                        $('#tbody_dtls_vendor').empty(); // for clean
                    }
                    fethAllJoDetials(organisation, project, subproject, inv_name_1);
                } else if (invType == '3') {
                    if (response.trim() !== "") {
                        $('#tbody_dtls_transport').html(response);
                    } else {
                        $('#tbody_dtls_transport').empty(); // for clean
                    }
                }

                if ($.fn.select2) {
                    $('.select2').select2();
                }
                updateTotalAmount();
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error: " + error);
            }
        });
    }

    //========= fetch Invoice Name / Bank List
    function get_particular_users_list() {
        const organ = $('#organisation').val();
        const project = $('#project').val();
        const subproject = $('#subproject').val();

        const selectedType = $('input[name="invoiceDetails"]:checked').val() || '1';

        if (organ && project) {
            $.ajax({
                url: 'function_ajax.php',
                type: 'POST',
                data: {
                    action: "Particular_type_Dtls",
                    invoice_type: selectedType,
                    organ: organ,
                    project: project,
                    subproject: subproject
                },
                success: function(response) {
                    const dropdown = $('#inv_name_1');
                    dropdown.empty();
                    dropdown.append(response);

                    // If using Select2, refresh it
                    if ($.fn.select2) {
                        dropdown.trigger('change');
                    }
                },
                error: function() {
                    console.log('Error fetching invoice names.');
                }
            });
        } else {
            $('#inv_name_1').html('<option value="">Select</option>');
        }
    }

    function toggleTableVisibility() {
        var invType = $('input[name="invoiceDetails"]:checked').val();

        // 11-05-2026 #Sreedhar
        if (invType == 1) {
            // Supplier
            $('#suppler_details').show();
            $('#vnder_details').hide();
            $('#tansptr_details').hide();
        } else if (invType == 2) {
            $('#suppler_details').hide();
            $('#vnder_details').show();
            $('#tansptr_details').hide();
        } else if (invType == 3) {
            $('#suppler_details').hide();
            $('#vnder_details').hide();
            $('#tansptr_details').show();
        } else {
            $('#suppler_details').hide();
            $('#vnder_details').hide();
            $('#tansptr_details').hide();
        }
    }

    //=== Get Invoice Name/ Particular type id AND Clear Previous Data
    $('input[name="invoiceDetails"]').on('change', function() {

        toggleTableVisibility();

        const selectedType = $(this).val();

        //-DATA CLEAR LOGIC
        if (selectedType == 1) {
            $('#tbody_dtls_vendor').empty();
        } else {
            $('#tbody_dtls').empty();
        }

        //-Total Amount reset
        $('#total_amount').val('');
        $('#req_amount').val('');
        updateTotalAmount();
        updateSerialNumbers();
        get_particular_users_list();
    });



    //===== ADD MORE BUTTON LOGIC ---
    $(document).ready(function() {
        toggleTableVisibility();
        all_editdata();
        //var rowCount = 1; 
        $(".add_append_button").click(function(e) {
            e.preventDefault();

            var organisation = $('#organisation').val();
            var project = $('#project').val();
            var subproject = $('#subproject').val();
            var inv_name = $('#inv_name_1').val();
            var inv_type = $('input[name="invoiceDetails"]:checked').val();

            // Validate that main fields are selected
            if (!organisation || !project || !inv_name) {
                alert("Please select Organisation, Project and Invoice details first.");
                return;
            }

            $.ajax({
                url: "function_ajax.php",
                type: "POST",
                data: {
                    action: "get_invoice_list_options",
                    organisation: organisation,
                    project: project,
                    subproject: subproject,
                    inv_name: inv_name,
                    inv_type: inv_type
                },
                success: function(responseOptions) {

                    // --- NEW DYNAMIC ID CALCULATION START ---
                    if (inv_type == 1) {
                        var tableBodyId = "#tbody_dtls";
                    } else if (inv_type == 2) {
                        var tableBodyId = "#tbody_dtls_vendor";
                    } else if (inv_type == 3) {
                        var tableBodyId = "#tbody_dtls_transport";
                    }

                    var maxId = 0;
                    $(tableBodyId).find('.inv_no').each(function() {
                        var currentIdStr = $(this).attr('id');
                        if (currentIdStr) {
                            var num = parseInt(currentIdStr.replace('inv_no', ''));
                            if (!isNaN(num) && num > maxId) maxId = num;
                        }
                    });
                    var rowCount = maxId + 1;

                    // --- CALCULATION END ---
                    var newRow = '';
                    if (inv_type == 1) {
                        // --- SUPPLIER ROW STRUCTURE ---
                        newRow = `
								<tr id="append_row_${rowCount}">
									<td class="text-center serial_no"></td>
									<td>
										<div class="form-group" style="width: 100%;">
											<select name="inv_no[]" class="form-control inv_no select2" id="inv_no${rowCount}" data-rowid="${rowCount}">
												${responseOptions} 
											</select>
											<small id="inv_no_error_${rowCount}" class="inv_no_error" style="color: red; display: none;">Invoice number is required.</small>
										</div>
									</td>
									<td>
										<div class="form-group" style="width: 100%;">
										<input type="text" name="invc_amount[]" class="form-control invc_amount" id="invc_amount${rowCount}" autocomplete="off" value="" readonly>
										<input type="hidden" name="invc_id[]" class="form-control invc_id" id="invc_id${rowCount}" autocomplete="off" value="" readonly>
										<input type="hidden" name="challan_dt[]" class="form-control challan_dt" id="challan_dt${rowCount}" autocomplete="off" value="" readonly>
										</div>
									</td>
									<td>
										<div class="form-group" style="width: 100%;">
											<input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount${rowCount}" autocomplete="off" value="" readonly>
										</div>
									</td>
									<td>
										<div class="form-group" style="width: 100%;">
										<input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount${rowCount}" autocomplete="off" value="" readonly>
										</div>
									</td>
									<td>
										<div class="form-group" style="width: 100%;">
											<input type="text" name="lc_inprocess_amnt[]" class="form-control lc_inprocess_amnt" id="lc_inprocess_amnt${rowCount}" autocomplete="off" value="" readonly>
										</div>
									</td>
									<td>
										<div class="form-group" style="width: 100%;">
											<input type="text" name="lc_paid_amnt[]" class="form-control lc_paid_amnt" id="lc_paid_amnt${rowCount}" autocomplete="off" value="" readonly>
										</div>
									</td>
									<td>
										<div class="form-group" style="width: 100%;">
											<input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount${rowCount}" autocomplete="off" value="" readonly>
										</div>
									</td>
									<td>
										<div class="input-group" style="width: 100%;">
											<input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount${rowCount}" autocomplete="off" onkeypress="return isNumber(event)" readonly placeholder="Click hear">
										</div>
										<small id="reqinvamount_error_${rowCount}" class="reqinvamount_error" style="color: red; display: none;">Amount field may not be blank.</small>
										<div id="reqinverror_message_${rowCount}" class="reqinverror_message" style="color: red; display: none;"></div>
                                        <input type="hidden" name="po_data_json[]" id="po_meta_${rowCount}" value="">
									</td>
									<td class="text-center">
										<button class="btn btn-danger btn-xs remove_field" type="button" style="margin-top:3px;">X</button>
									</td>
								</tr>`;

                        $("#suppler_details #tbody_dtls").append(newRow);

                    } else if (inv_type == 3) {
                        newRow = `
							<tr id="append_row_${rowCount}">
								<td class="text-center serial_no"></td>
								<td>
									<div class="form-group" style="width: 100%;">
										<select name="inv_no[]" class="form-control inv_no select2" id="inv_no${rowCount}" data-rowid="${rowCount}">
											${responseOptions}
										</select>
										<small id="inv_no_error_${rowCount}" class="inv_no_error" style="color: red; display: none;">Required</small>
									</div>
								</td>
								<td><div class="form-group"><input type="text" name="amount[]" class="form-control amount" id="amount${rowCount}" readonly></div></td>
								<td><div class="form-group"><input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount${rowCount}" readonly></div></td>
								<td><div class="form-group"><input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount${rowCount}" readonly></div></td>
								<td><div class="form-group"><input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount${rowCount}" readonly></div></td>
								<td>
									<div class="input-group">
									<input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount${rowCount}" onkeypress="return isNumber(event)" placeholder="Enter Request Amount"></div>
									<small class="reqinvamount_error" style="color:red;display:none;">Required</small>
									<div id="reqinverror_message_${rowCount}" class="reqinverror_message" style="color:red;display:none;"></div>
								</td>
								<td class="text-center"><button class="btn btn-danger btn-xs remove_field">X</button></td>
							</tr>`;

                        $("#tbody_dtls_transport").append(newRow);
                    } else if (inv_type == '2') {
                        newRow = `
                            <tr id="append_row_${rowCount}" class="invoiceRow">
                                <td class="text-center serial_no"></td>
                                <td>
                                    <div class="form-group" style="width:100%;">
                                        <select name="inv_no[]" class="form-control inv_no select2" id="inv_no${rowCount}" data-rowid="${rowCount}">
                                            ${responseOptions}
                                        </select>
                                        <small id="inv_no_error_${rowCount}" class="inv_no_error" style="color:red;display:none;"> Required </small>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="amount[]" class="form-control amount" id="amount${rowCount}" readonly>
                                </td>
                                <td>
                                    <input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount${rowCount}" readonly>
                                </td>
                                <td>
                                    <input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount${rowCount}" readonly>
                                </td>
                                <td>
                                    <input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount${rowCount}" readonly>
                                </td>
                                <td>
                                    <input type="text" class="form-control pointer-cursor invoiceJobNo" name="invoiceJobNo[]" id="invoiceJobNo${rowCount}" placeholder="Job Order Number" data-toggle="modal" data-target="#myModal2" readonly>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount${rowCount}" onkeypress="return isNumber(event)" placeholder="Enter Request Amount">
                                    </div>
                                    <small id="reqinvamount_error_${rowCount}" class="reqinvamount_error" style="color:red;display:none;"> Required </small>
                                    <div id="reqinverror_message_${rowCount}" class="reqinverror_message" style="color:red;display:none;"> </div>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-xs remove_field"> X </button>
                                </td>
                            </tr>
                        `;
                        $("#tbody_dtls_vendor").append(newRow);
                    }

                    // Initialize Select2 for the new element
                    $("#inv_no" + rowCount).select2();

                    updateSerialNumbers();
                    filterInvoiceDropdowns();
                    updateTotalAmount();
                },
                error: function() {
                    alert("Error fetching invoice list.");
                }
            });
        });

        // --- REMOVE ROW LOGIC ---
        $(document).on('click', '.remove_field', function() {
            var clickedRow = $(this).closest('tr');
            if (!$(this).prop('disabled')) {
                clickedRow.remove();
                updateSerialNumbers();
                filterInvoiceDropdowns();
                updateTotalAmount();
                // Assuming you have a function to calculate total request amount
                //if(typeof updateTotalAmount === "function") { updateTotalAmount(); }
            }
        });

    });


    $(document).on('change', '.inv_no', function() {
        var rowId = $(this).attr('id').replace('inv_no', '');

        // --- Clear previous data immediately ---
        $('#reqinvamount' + rowId).val('');
        $('#po_meta_' + rowId).val('');

        $('#invc_amount' + rowId).val('');
        $('#inprocessamount' + rowId).val(''); // Trade Inprocess
        $('#paidamount' + rowId).val(''); // Trade Paid
        $('#lc_inprocess_amnt' + rowId).val(''); // LC Inprocess
        $('#lc_paid_amnt' + rowId).val(''); // LC Paid
        $('#availableamount' + rowId).val('');

        //Reset border color if it was red due to validation
        $('#reqinvamount' + rowId).css('border', '1px solid #ccc');
        // --------------------------------------------------

        filterInvoiceDropdowns();
        get_invoice_data(rowId);
        updateTotalAmount();
    });

    //====== Update Serial Numbers (1, 2, 3...)
    function updateSerialNumbers() {
        $('#suppler_details tbody tr').each(function(index) {
            $(this).find('.serial_no').text(index + 1);
        });

        // 2. Reset Vendor/Transporter Table (Count from 1)
        // $('#tansptr_vnder_details tbody tr').each(function(index) {
        //     $(this).find('.serial_no').text(index + 1);
        // });

        // 11-05-2026 #Sreedhar
        $('#tansptr_details tbody tr').each(function(index) {
            $(this).find('.serial_no').text(index + 1);
        });
        $('#vnder_details tbody tr').each(function(index) {
            $(this).find('.serial_no').text(index + 1);
        });
    }


    //====== Filter Dropdowns (Prevent Duplicate Selection)
    function filterInvoiceDropdowns() {
        var selectedValues = [];

        // Get all selected values
        $('.inv_no').each(function() {
            var val = $(this).val();
            if (val) selectedValues.push(val);
        });

        // Disable those values in other dropdowns
        $('.inv_no').each(function() {
            var $currentSelect = $(this);
            var currentVal = $currentSelect.val();

            $currentSelect.find('option').each(function() {
                var $option = $(this);
                var optionVal = $option.val();

                if (!optionVal) return;

                // If value is selected elsewhere, disable it
                if (selectedValues.indexOf(optionVal) > -1 && optionVal != currentVal) {
                    $option.prop('disabled', true);
                } else {
                    $option.prop('disabled', false);
                }
            });

            // Refresh Select2 to show disabled state
            if ($currentSelect.hasClass("select2-hidden-accessible")) {
                $currentSelect.select2();
            }
        });
    }

    //===== Getting all select invoice amount total
    function updateTotalAmount() {
        var total = 0;

        //-Only sum VISIBLE rows. 
        $('.reqinvamount:visible').each(function() {
            var val = $(this).val().replace(/[₹, ]/g, '');
            var floatVal = parseFloat(val);
            if (!isNaN(floatVal)) {
                total += floatVal;
            }
        });

        var formattedTotal = total.toFixed(2);


        $('#req_amount').val(formattedTotal);
        $('input[name="total_amount"]').val(formattedTotal);
        // -------------------

        //--Validate against "Limit Available" immediately
        var limitAvailable = parseFloat($('#limit_available').val().replace(/[₹, ]/g, '')) || 0;

        if (total > limitAvailable) {
            $('#error_message').text('Total requested amount exceeds the available limit.').show();
            $('#req_amount').css('border', '1px solid red');
        } else {
            $('#error_message').hide();
            $('#req_amount').css('border', '1px solid #ccc');
        }
    }

    //===== Get Data for a Single Row (AJAX) invoice number wise
    function get_invoice_data(rowId) {
        //alert(rowId);
        var inv_num = $("#inv_no" + rowId).val();
        var inv_type = $('input[name="invoiceDetails"]:checked').val();
        var organisation = $('#organisation').val();
        var project = $('#project').val();
        var subproject = $('#subproject').val();
        var financer = $('#financer').val();
        var inv_name = $('#inv_name_1').val();
        var discId = $('#discId').val();

        if (inv_num == '') {
            $("#invc_amount" + rowId).val('');
            $("#po_no" + rowId).val('');
            $("#amount" + rowId).val('');
            $("#availableamount" + rowId).val('');
            $("#reqinvamount" + rowId).val('');
            return;
        }

        $.ajax({
            url: "function_ajax.php",
            type: "POST",
            dataType: "json",
            data: {
                action: "fetch_single_invoice_details",
                inv_num: inv_num,
                inv_type: inv_type,
                organisation: organisation,
                project: project,
                subproject: subproject,
                financer: financer,
                inv_name: inv_name,
                discId: discId
            },
            success: function(response) {
                if (response) {
                    if (inv_type == '2') {
                        $("#amount" + rowId).val(response.amount);
                        $("#invoiceJobNo" + rowId).val(response.joborderNo);
                        $("#availableamount" + rowId).val(response.availableamount);
                        $("#inprocessamount" + rowId).val(response.inprocess);
                        $("#paidamount" + rowId).val(response.paid);
                    } else {
                        $("#invc_amount" + rowId).val(response.inv_amount);
                        $("#invc_id" + rowId).val(response.invc_id);
                        $("#challan_dt" + rowId).val(response.challan_dt);
                        $("#amount" + rowId).val(response.amount);
                        $("#inprocessamount" + rowId).val(response.inprocess);
                        $("#paidamount" + rowId).val(response.paid);
                        $("#lc_inprocess_amnt" + rowId).val(response.lc_inprocess_amnt);
                        $("#lc_paid_amnt" + rowId).val(response.lc_paidAmnt);
                        $("#availableamount" + rowId).val(response.availableamount);
                    }
                    // Optional: Recalculate global totals
                    updateTotalAmount();

                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error: " + error);
            }
        });
    }
    // ===============INPUT EVENT (Handles Validation for Vendor/Transporter)===
    $(document).on('keyup input', '.reqinvamount', function() {
        var inv_type = $('input[name="invoiceDetails"]:checked').val();

        // Only for Vendor (Type 2) or Transporter (Type 3)
        if (inv_type != 1) {
            var row = $(this).closest("tr");
            var currentInput = $(this);

            var errorDiv = currentInput.closest('td').find('.reqinverror_message');

            // --- CHECK IF INVOICE IS SELECTED ---
            var selectedInvoice = row.find('.inv_no').val();

            if (selectedInvoice === "" || selectedInvoice === null || selectedInvoice === undefined) {
                currentInput.val('');
                alert("Please select an Invoice Number for this row first.");
                return;
                /* errorDiv.text("Please select an Invoice first.").show();
                currentInput.css('border', '1px solid red');
                return;  */
            }
            var reqAmount = parseFloat(currentInput.val().replace(/[₹, ]/g, '')) || 0;
            var amount = parseFloat(row.find(".amount").val().replace(/[₹, ]/g, '')) || 0;
            var available = parseFloat(row.find(".availableamount").val().replace(/[₹, ]/g, '')) || 0;

            //-- Reset State (Hide error initially)
            errorDiv.hide().text("");
            currentInput.css('border', '1px solid #ccc');

            // Validation 1: Cannot exceed Total Invoice Amount
            if (reqAmount > amount) {
                currentInput.val('');
                errorDiv.text("Exceeds Invoice Amount.").show();
                currentInput.css('border', '1px solid red');
            }
            // Validation 2: Cannot exceed Available Balance
            else if (reqAmount > available) {
                currentInput.val('');
                errorDiv.text("Exceeds Available Balance.").show();
                currentInput.css('border', '1px solid red');
            }

            // #Sreedhar 14-05-2026 i want hear that jo summery validation 
            if (inv_type == '2') {
                let joNo = row.find('.invoiceJobNo').val();
                if (joNo) {
                    let reqAmountForJO = parseFloat(currentInput.val().replace(/[₹, ]/g, '')) || 0;
                    let summaryRow = $('.joSummaryRow').filter(function() {
                        return $(this).find('.jobodrNoSumry').val() == joNo;
                    });

                    if (summaryRow.length > 0) {
                        let joBalance = parseFloat(
                            summaryRow.find('.joBalanceAmountSumry').val().replace(/[₹, ]/g, '')
                        ) || 0;

                        let presentReq = parseFloat(
                            summaryRow.find('.present_reqAmountSumry').val().replace(/[₹, ]/g, '')
                        ) || 0;

                        let projectedTotal = presentReq + reqAmountForJO;
                        if (projectedTotal > joBalance) {
                            currentInput.val('');
                            alert("Exceeds JO Balance. Available: " + joBalance)
                            errorDiv.text("Exceeds JO Balance. Available: " + joBalance).show();
                            currentInput.css('border', '1px solid red');
                            return;
                        }
                    }
                }
            } // Ended hear Sreedhar New code 

            // Update the Main Total
            if (typeof updateTotalAmount === "function") {
                updateTotalAmount();
            }
        }
    });
</script>
<script>
    //===== Get Invoice Details wise POPup

    $(document).on('click', '.reqinvamount', function() {
        var inv_type = $('input[name="invoiceDetails"]:checked').val();

        if (inv_type == 1) { // Only for Supplier
            var row = $(this).closest('tr');
            var selectElement = row.find('.inv_no');
            var row_no = selectElement.attr('id').replace('inv_no', '');
            var inv_no = selectElement.val();
            var inv_text = selectElement.find('option:selected').text();
            var organisation = $('#organisation').val();
            var project = $('#project').val();
            var subproject = $('#subproject').val();
            var invc_id = $('#invc_id' + row_no).val();
            var dis_dtls_mainId = $('#dis_dtls_mainId' + row_no).val();
            var discId = $('#discId').val();

            if (!inv_no) {
                alert("Please select an Invoice Number first.");
                return;
            }

            // Open Modal
            $('#reqAmountDetailsModal').modal('show');
            $('#reqAmountDetailsModal').data('row-id-number', row_no);
            $('#reqAmountDetailsModal .modal-title').text('Select PO Amount For Invoice: ' + inv_text);
            $('#poTableBody').html('<div class="text-center p-3"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');

            $.ajax({
                url: "Get_invoicewise_po_details_ajax.php",
                type: "POST",
                data: {
                    action: "get_invoice_popup_Updt_details",
                    inv_no: inv_no,
                    row_no: row_no,
                    inv_type: inv_type,
                    orgId: organisation,
                    suplrId: $('#inv_name_1').val(),
                    invc_id: invc_id,
                    prjId: project,
                    subprjId: subproject,
                    discId: discId,
                    dis_dtls_mainId: dis_dtls_mainId
                },
                success: function(response) {
                    $('#poTableBody').html(response);

                    var hiddenInputId = 'po_meta_' + row_no;
                    var storedJson = $('#' + hiddenInputId).val();

                    console.log("Hidden Input ID:", hiddenInputId);
                    console.log("Stored JSON Data:", storedJson);

                    if (storedJson && storedJson.trim() !== "" && storedJson !== "[]") {
                        try {
                            var savedPOs = JSON.parse(storedJson);

                            var savedMap = {};
                            $.each(savedPOs, function(index, item) {
                                savedMap[String(item.po_id)] = item.amount;
                            });

                            console.log("Saved Map:", savedMap);

                            $('#poTableBody tr').each(function() {
                                var row = $(this);

                                var poId = String(row.find('.po_id').val());

                                var checkbox = row.find('.po-check');
                                var amountInput = row.find('.po_reqamount');

                                if (savedMap.hasOwnProperty(poId)) {
                                    //console.log("Overriding PO " + poId + " with value: " + savedMap[poId]);

                                    checkbox.prop('checked', true);
                                    amountInput.prop('readonly', false).val(savedMap[poId]).css('border', '1px solid #ccc');
                                } else {
                                    checkbox.prop('checked', false);
                                    amountInput.prop('readonly', true).val('0.00').css('border', '1px solid #ccc');
                                }
                            });
                            calculateModalTotal();

                        } catch (e) {
                            console.error("JSON Parse Error:", e);
                        }
                    } else {
                        console.log("No local JSON found. Showing Database values.");
                        calculateModalTotal();
                    }
                }
            });
        }
    });


    //======= Modal Interaction: Checkbox & Calculations =====
    $(document).on('change', '.po-check', function() {
        var row = $(this).closest('tr');
        var input = row.find('.po_reqamount');

        if ($(this).is(':checked')) {
            input.prop('readonly', false).val('').focus();
        } else {
            input.prop('readonly', true).val('0.00');
            input.css('border', '1px solid #ccc'); // Reset border color
            calculateModalTotal();
        }
    });

    $(document).on('keyup input', '.po_reqamount', function() {
        var row = $(this).closest('tr');
        var val = parseFloat($(this).val()) || 0;

        var balanceInput = row.find('.po_balance').val();
        var bal = parseFloat(balanceInput.replace(/,/g, '')) || 0;

        // Debugging: Check console to see values (Press F12 in browser)
        console.log("Req Amount:", val, "Available Balance:", bal);

        if (val > bal) {
            alert("Amount cannot exceed PO Balance: " + bal.toFixed(2));
            $(this).val('');
            $(this).css('border', '1px solid red');
        } else {
            $(this).css('border', '1px solid #ccc');
        }

        calculateModalTotal();
    });

    function calculateModalTotal() {
        var total = 0;
        $('.po-check:checked').each(function() {
            var val = parseFloat($(this).closest('tr').find('.po_reqamount').val()) || 0;
            total += val;
        });
        $('#total_req_amount').val(total.toFixed(2));
    }

    // ======= Apply Button Logic (Saves to Hidden Input) ---
    function applyPoAmount() {
        var rowId = $('#reqAmountDetailsModal').data('row-id-number');
        var checkedCount = $('.po-check:checked').length;

        //---Check if any PO is selected
        if (checkedCount === 0) {
            alert("Please select at least one PO.");
            return;
        }

        var totalReq = parseFloat($('#total_req_amount').val()) || 0;
        var mainBal = parseFloat($('#availableamount' + rowId).val().replace(/,/g, '')) || 0;

        //---Check Total vs Balance
        if (totalReq > mainBal) {
            alert("Total exceeds Invoice Available Balance (" + mainBal + ")");
            return;
        }

        var selectedPOs = [];
        var hasError = false;

        //--- selected POs
        $('.po-check:checked').each(function() {
            var row = $(this).closest('tr');
            var amountInput = row.find('.po_reqamount');

            // Get value and clean it
            var rawVal = amountInput.val();
            if (typeof rawVal === 'string') {
                rawVal = rawVal.replace(/,/g, '');
            }
            var cleanAmount = parseFloat(rawVal) || 0;

            // --- NEW VALIDATION: Check for 0 or Empty ---
            if (cleanAmount <= 0) {
                alert("Request Amount cannot be 0.00 or empty for selected POs.");

                amountInput.css('border', '1px solid red');
                amountInput.focus();

                hasError = true;
                return false;
            }

            // Remove red border if valid
            amountInput.css('border', '1px solid #ccc');
            // ---------------------------------------------

            var finalAmountString = cleanAmount.toFixed(2);

            selectedPOs.push({
                po_id: row.find('input[name*="[po_id]"]').val(),
                po_uniq_id: row.find('input[name*="[po_uniq_id]"]').val(),
                prjdisptch_uniq_id: row.find('input[name*="[prjdisptch_uniq_id]"]').val(),
                po_no: row.find('input[name*="[po_no]"]').val(),

                po_amount: row.find('input[name*="[po_amount]"]').val(),
                po_trade_amount: row.find('input[name*="[po_trade_amount]"]').val(),
                in_process: row.find('input[name*="[in_process]"]').val(),
                paid: row.find('input[name*="[paid]"]').val(),
                balance: row.find('input[name*="[balance]"]').val(),

                amount: finalAmountString
            });
        });

        // --- STOP if error flag was set
        if (hasError) {
            return;
        }

        // --- Update Visual Field in Main Table
        $('#reqinvamount' + rowId).val(totalReq.toFixed(2));

        // --- Update Existing Hidden Input with FULL JSON
        $('#po_meta_' + rowId).val(JSON.stringify(selectedPOs));

        // --- Close and Recalculate
        $('#reqAmountDetailsModal').modal('hide');

        if (typeof updateTotalAmount === "function") {
            updateTotalAmount();
        }
    }

    // ====== FORM SUBMISSION VALIDATION =====
    $('#discountForm').on('submit', function(e) {

        if ($('#organisation').val() == '') {
            alert("Please select an Organisation.");
            $('#organisation').focus(); // Focus on the empty field
            e.preventDefault();
            return false;
        }

        if ($('#financer').val() == '') {
            alert("Please select a Financer.");
            $('#financer').focus();
            e.preventDefault();
            return false;
        }

        if ($('#project').val() == '') {
            alert("Please select a Project.");
            $('#project').focus();
            e.preventDefault();
            return false;
        }
        if ($('#subproject').val() == '') {
            alert("Please select a Sub Project.");
            $('#subproject').focus();
            e.preventDefault();
            return false;
        }
        if ($('#credit_days').val() == '') {
            alert("Please Enter Credit Days.");
            $('#credit_days').focus();
            e.preventDefault();
            return false;
        }
        if ($('#description').val() == '') {
            alert("Please Enter Message .");
            $('#description').focus();
            e.preventDefault();
            return false;
        }
        // --- ATTACHMENT VALIDATION (UPDATED) ---
        var fileInput = document.getElementById('attach');
        var fileErrorElement = $('#attach_error'); // Using jQuery for the element
        var allowedExtensions = ['jpeg', 'jpg', 'png', 'pdf', 'xls', 'xlsx', 'doc', 'docx', 'csv'];
        var maxFileSize = 2 * 1024 * 1024; // 2 MB
        var fileErrors = [];
        fileErrorElement.hide().html('');
        if (fileInput.files.length === 0) {
            alert("Please Choose a Attachment File.");
            $('#attach').focus();
            e.preventDefault();
            return false;
        }

        //--Extension and Size
        if (fileInput.files.length > 0) {
            for (var i = 0; i < fileInput.files.length; i++) {
                var file = fileInput.files[i];
                var fileName = file.name;
                var fileExt = fileName.split('.').pop().toLowerCase();
                if (!allowedExtensions.includes(fileExt)) {
                    fileErrors.push("File '" + fileName + "' has an invalid extension.");
                }
                if (file.size > maxFileSize) {
                    fileErrors.push("File '" + fileName + "' exceeds the maximum allowed size of 2 MB.");
                }
            }
        }

        //--- If there are file errors, stop submission
        if (fileErrors.length > 0) {
            var errorMsg = fileErrors.join('<br>');

            //-- Show error in the small tag
            fileErrorElement.html(errorMsg).show();
            fileErrorElement.css('color', 'red');

            //-- Also alert the user (consistent with other validations)
            alert("Attachment Error:\n" + fileErrors.join('\n'));

            $('#attach').focus();
            e.preventDefault();
            return false;
        }

        var inv_type = $('input[name="invoiceDetails"]:checked').val();
        var rowCount = 0;
        var rowErrorFound = false;

        var selector = (inv_type == 1) ? '#tbody_dtls tr' : '#tbody_dtls_vendor tr';

        // Loop through each row
        $(selector).each(function() {
            rowCount++;
            var row = $(this);
            row.find('.reqinvamount').css('border', '1px solid #ccc');
            row.find('.inv_no').next('.select2-container').css('border', '1px solid #aaa');

            // Get values
            var invNo = row.find('.inv_no').val();
            var reqAmtVal = row.find('.reqinvamount').val();
            var reqAmt = parseFloat(reqAmtVal.replace(/,/g, '')) || 0;

            //--- Check A: Is Invoice Selected?
            if (!invNo) {
                alert("Row " + rowCount + ": Please select an Invoice Number.");
                row.find('.inv_no').next('.select2-container').css('border', '1px solid red');
                $('html, body').animate({
                    scrollTop: row.offset().top - 100
                }, 500);

                rowErrorFound = true;
                return false; // BREAK the loop
            }

            //--- Check B: Is Amount entered?
            if (reqAmt <= 0) {
                alert("Row " + rowCount + ": Request Amount cannot be zero.");
                row.find('.reqinvamount').css('border', '1px solid red').focus();
                rowErrorFound = true;
                return false; // BREAK the loop
            }

            // Check C: (SUPPLIER ONLY) Is Hidden JSON Data present?
            if (inv_type == 1) {
                var hiddenJson = row.find('input[name="po_data_json[]"]').val();

                if (hiddenJson == "" || hiddenJson == "[]") {
                    alert("Row " + rowCount + ": Please click the amount box and select PO details via the popup.");
                    row.find('.reqinvamount').css('border', '1px solid red');
                    rowErrorFound = true;
                    return false; // BREAK the loop
                }
            }
        });

        // If error found inside the loop, stop form
        if (rowErrorFound) {
            e.preventDefault();
            return false;
        }

        if (rowCount === 0) {
            alert("Please add at least one invoice row.");
            e.preventDefault();
            return false;
        }

        // 3. Global Limit Validation
        var totalReq = parseFloat($('#total_amount').val().replace(/,/g, '')) || 0;
        var globalAvail = parseFloat($('#limit_available').val().replace(/,/g, '')) || 0;
        var subprj_Incvalue = parseFloat($('#subprj_Incvalue').val().replace(/,/g, '')) || 0;

        if (totalReq > globalAvail) {
            alert("Total Request Amount (" + totalReq + ") exceeds Global Available Limit (" + globalAvail + ").");
            $('#req_amount').css('border', '1px solid red');
            e.preventDefault();
            return false;
        }

        if (totalReq > subprj_Incvalue) { // #Sreedhar NewlyAdded
            alert("Total Request Amount (" + totalReq + ") exceeds Project Balance Limit (" + subprj_Incvalue + ").");
            $('#req_amount').css('border', '1px solid red');
            e.preventDefault();
            return false;
        }

        // New Submission only for the Vendor (invoice type 2) #Sreedhar 14-05-2026
        if (inv_type == 2) {

            event.preventDefault(); // stop normal form submit

            let formElement = document.getElementById('discountForm');
            let payload = new FormData(formElement);

            payload.append('action', 'UpdateFinalInvoiceSubmitEntry');
            payload.append('editPageId', "<?php echo $_GET['id']; ?>");

            console.log("FORM PAYLOAD:", Object.fromEntries(payload.entries()));

            $.ajax({
                url: 'UpdDiscountSubmission_Vndr.php',
                type: 'POST',
                data: payload,
                processData: false,
                contentType: false,
                success: function(response) {

                    $("#Loader").html('');

                    if (response.status === 'success') {

                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Discounting Request Added Successfully.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = 'mng_discounting.php';
                        });

                    } else {

                        $("#itemsbmt")
                            .prop('disabled', false)
                            .text('Submit');

                        Swal.fire(
                            'Error',
                            response.message || 'Something went wrong during submission.',
                            'error'
                        );
                    }
                },

                error: function() {

                    $("#Loader").html('');

                    $("#itemsbmt")
                        .prop('disabled', false)
                        .text('Submit');

                    Swal.fire(
                        'Error',
                        'Server error during submission.',
                        'error'
                    );
                }
            });

        } else {

            // normal form submit happens automatically
            return true;
        }
    });

    //===== For Number Validation only 
    function isNumber(evt) {
        evt = evt || window.event;
        const charCode = evt.which ? evt.which : evt.keyCode;
        if (
            charCode === 8 || charCode === 46 || // backspace/delete
            charCode === 37 || charCode === 39 || // left/right arrows
            charCode === 9 || charCode === 27 // tab/esc
        ) {
            return true;
        }
        const charStr = String.fromCharCode(charCode);

        // Allow numbers and only one dot
        const input = evt.target.value;
        if (!/[0-9.]/.test(charStr) || (charStr === '.' && input.includes('.'))) {
            evt.preventDefault();
            return false;
        }

        return true;
    }
</script>