<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
include_once('functions.php');
$created_by      = $_SESSION['ERP_SESS_ID'];
$created_by_name = $_SESSION['ERP_SESS_FULLNAME'];

// IF ACCOUNT NUMBER NOT FOUND IN BENEFICIARY THEN SHOW ERROR AND GO BACK
// if (!$accnumName_obj->account_no) {
//     echo "<script>alert('No matching account number found: {$accuntnum}');window.history.back();</script>";
//     exit;
// }

if (isset($_GET['id'])) {
    $id       = $_GET['id'];

    // ==============================
    // Main Query
    // ==============================
    $sql = mysqli_query($con, "SELECT id, bnk_stmt_id, sub_type, beneficiary_id, account_num, txn_id, txn_date, pstd_date, txn_type, cheque_no, credit_amt, debit_amt, txn_balance, txn_desc, msg, attmt, created_by, created_on, apv_status, stage, status FROM fin_coll_stmt_map WHERE id='$id' LIMIT 1");
    $row_main = mysqli_fetch_object($sql);

    // ==============================
    // Title
    // ==============================
    $title    = "Update Bank Statement Mapping ";
} else {
    $title = "Bank Statement Mapping ";

    $map_id     = $_GET['map_id'] ?? '';
    $txnId      = $_GET['txnId'] ?? '';
    $txnDate    = $_GET['txnDate'] ?? '';

    $pstdDate   = $_GET['pstdDate'] ?? '';
    $txnDesc    = $_GET['txnDesc'] ?? '';
    $chequeNo   = $_GET['chequeNo'] ?? '';

    $txnType    = $_GET['txnType'] ?? '';
    $creditAmt  = $_GET['creditAmt'] ?? '0.00';
    $debitAmt   = $_GET['debitAmt'] ?? '0.00';
    $txnBalance = $_GET['txnBalance'] ?? '0.00';
}

// ==============================
// Get Beneficiary Name By Account Number
// ==============================
$beneficiary_data = getBeneficiaryByAccountNumber($con, $accuntnum);
?>
<title><?php echo $title; ?> : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center"><?php echo $title; ?>
                    <span class="float-right list_icon mt-1">
                        <a href="bank_statement.php" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel-body p-1">
                    <form id="form_submit" class="form-row" method="post" enctype="multipart/form-data">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="row mt-2 mb-2">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                    <div class="row">

                                        <!-- Subtype -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="subtype">SubType</label><span class="span"> *</span>
                                                <select name="subtype" id="subtype" class="form-control select2">
                                                    <option value="">Select SubType</option>
                                                    <?php
                                                    $query_type = "SELECT `id`, `subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith` != 'Indivisual' AND `lnkwith`!=''";
                                                    $res = mysqli_query($con, $query_type);
                                                    while ($row = mysqli_fetch_object($res)) {
                                                        $sel = ($row_main->subtype == $row->id) ? 'selected' : '';
                                                        echo "<option value='{$row->id}' $sel>{$row->subtypenm}</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <small id="subtype_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <!-- Beneficiary Name -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="beneficiary">Beneficiary</label><span class="span"> *</span>

                                                <div class="accunt-wrapper">

                                                    <select name="beneficiary" id="beneficiary" class="form-control select2" <?php echo isset($id) ? '' : 'disabled'; ?>>
                                                        <?php
                                                        if (isset($id)) {
                                                            foreach ($beneData as $beneficiary) {
                                                                $selected = ($beneficiary['id'] == $row_main->beneficiary_id) ? 'selected' : '';
                                                                echo "<option value='{$beneficiary['id']}' data-benename='{$beneficiary['name']}' $selected>" . $beneficiary['name'] . "</option>";
                                                            }
                                                        } else {
                                                            echo "<option value=''>--Select Beneficiary--</option>";
                                                        }
                                                        ?>
                                                    </select>

                                                    <!-- spinner -->
                                                    <div id="bene_loader" class="spinner"></div>
                                                </div>
                                                <small id="beneficiary_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <!-- Account Number -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Account Number <span class="modal_error"> *</span></label>
                                                <input type="text" class="form-control" name="accunt_num" id="accunt_num" placeholder="Account Number" readonly value="<?php echo !($id) ? $statement_bene_name : $row_main->stmt_benenm; ?>">
                                                <small id="accunt_num_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="org">Organisation Name</label><span class="span"> *</span>
                                                <select name="org" id="org" class="form-control select2" <?php echo isset($id) ? '' : 'disabled'; ?>>
                                                    <option value="">Select Organisation</option>
                                                    <?php
                                                    $query_type = "SELECT id, organisation FROM `prj_organisation` WHERE status='1'";
                                                    $res = mysqli_query($con, $query_type);
                                                    while ($row = mysqli_fetch_object($res)) {
                                                        $sel = ($row_main->org_id == $row->id) ? 'selected' : '';
                                                        echo "<option value='{$row->id}' $sel>{$row->organisation}</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <small id="org_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="prj">Project Name</label><span class="span"> *</span>

                                                <div class="accunt-wrapper">

                                                    <select name="prj" id="prj" class="form-control select2" <?php echo isset($id) ? '' : 'disabled'; ?>>
                                                        <?php
                                                        if (isset($id)) {
                                                            foreach ($beneData as $beneficiary) {
                                                                $selected = ($beneficiary['id'] == $row_main->beneficiary_id) ? 'selected' : '';
                                                                echo "<option value='{$beneficiary['id']}' data-benename='{$beneficiary['name']}' $selected>" . $beneficiary['name'] . "</option>";
                                                            }
                                                        } else {
                                                            echo "<option value=''>--Select Project--</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                    <small id="prj_error" class="modal_error"></small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="subprj">Sub Project</label><span class="span"> *</span>
                                                <select name="subprj" id="subprj" class="form-control select2" <?php echo isset($id) ? '' : 'disabled'; ?>>
                                                    <?php
                                                    if (isset($id)) {
                                                        foreach ($beneData as $beneficiary) {
                                                            $selected = ($beneficiary['id'] == $row_main->beneficiary_id) ? 'selected' : '';
                                                            echo "<option value='{$beneficiary['id']}' data-benename='{$beneficiary['name']}' $selected>" . $beneficiary['name'] . "</option>";
                                                        }
                                                    } else {
                                                        echo "<option value=''>--Select Sub Project--</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <small id="subprj_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <!-- Transaction ID -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Customer Reference No. <span class="modal_error">*</span></label>

                                                <input type="text" class="form-control" name="txn_id" id="txn_id" placeholder="<?php empty($txnId) ? 'Not Available' : 'Customer Reference No.'; ?>" value="<?php echo htmlspecialchars($txnId ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                                <small id="txn_id_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <!-- Transaction Date -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Transaction Date <span class="modal_error">*</span></label>

                                                <input type="text" class="form-control" name="txn_date" id="txn_date" placeholder="<?php empty($txnDate) ? 'Not Available' : 'Transaction Date'; ?>" value="<?php echo htmlspecialchars($txnDate ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                                <small id="txn_date_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">

                                        <!-- Payment Date -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Payment Date <span class="modal_error">*</span></label>

                                                <input type="text" class="form-control" name="pstd_date" id="pstd_date" placeholder="<?php empty($pstdDate) ? 'Not Available' : 'Payment Date'; ?>" value="<?php echo htmlspecialchars($pstdDate ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                                <small id="pstd_date_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <!-- Transaction Type -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Transaction Type <span class="modal_error">*</span></label>

                                                <input type="text" class="form-control" name="txn_type" id="txn_type" placeholder="<?php empty($txnType) ? 'Not Available' : 'Transaction Type'; ?>" value="<?php echo htmlspecialchars($txnType ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                                <small id="txn_type_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <!-- Cheque Number -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Cheque Number </label>

                                                <input type="text" class="form-control" name="cheque_no" id="cheque_no" placeholder="<?php empty($chequeNo) ? 'Not Available' : 'Cheque Number'; ?>" value="<?php echo htmlspecialchars($chequeNo ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                            </div>
                                        </div>

                                        <!-- Credit Amount -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Credit Amount </label>

                                                <input type="text" class="form-control" name="credit_amt" id="credit_amt" placeholder="<?php empty($creditAmt) ? 'Not Available' : 'Credit Amount'; ?>" value="<?php echo htmlspecialchars($creditAmt ?? '0.00', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">

                                        <!-- Debit Amount -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Debit Amount </label>

                                                <input type="text" class="form-control" name="debit_amt" id="debit_amt" placeholder="<?php empty($debitAmt) ? 'Not Available' : 'Debit Amount'; ?>" value="<?php echo htmlspecialchars($debitAmt ?? '0.00', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                            </div>
                                        </div>

                                        <!-- Running Balance -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Running Balance</label>

                                                <input type="text" class="form-control" name="txn_balance" id="txn_balance" placeholder="<?php empty($txnBalance) ? 'Not Available' : 'Running Balance'; ?>" value="<?php echo htmlspecialchars($txnBalance ?? '0.00', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                                            </div>
                                        </div>

                                        <!-- Narrative -->
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Narrative</label>

                                                <textarea class="form-control" class="form-control" name="txn_desc" id="txn_desc" placeholder="<?php empty($txnDesc) ? 'Not Available' : 'Narrative'; ?>" readonly><?php echo htmlspecialchars($txnDesc ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">

                                        <!-- Attchment -->
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="attmt">Attachment</label><span class="span"> *</span>
                                                <input type="file" class="form-control" id="attmt" name="attmt" accept=".jpg,.jpeg,.png">
                                                <small class="form-text text-muted">
                                                    Allowed file types: JPG, JPEG, PNG.
                                                </small>
                                                <input type="hidden" name="old_attmt" id="old_attmt" value="<?= $row_main->attmt; ?>">
                                                <?php if (isset($_GET['id']) && !empty($row_main->attmt)) { ?>
                                                    <div style="margin-top:5px;">
                                                        <a href="images/<?= $row_main->attmt; ?>" target="_blank">View Current File</a>
                                                    </div>
                                                    <!-- For Download -->
                                                    <a href="images/<?= $row_main->attmt; ?>" download>Download</a>
                                                <?php  } ?>
                                                <small id="attmt_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <!-- Message -->
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="reqmsg" class="required">Message/Remarks</label><span class="span"> *</span>
                                                <textarea class="form-control" name="reqmsg" id="reqmsg" rows="2" placeholder="Any Remarks or Message" autocomplete="off"></textarea>
                                                <small id="reqmsg_error" class="modal_error"></small>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group mt-3">
                                                <button type="submit" class="form-control btn btn-success" id="submit"><?= isset($id) ? 'Update' : 'Submit';  ?></button>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 erp-loader"></div>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/Common_JS/validation.js"></script>
<script>
    // const original_subtype = "<?php //echo !($id) ? $subtype : $row_main->sub_type; 
                                    //                                 
                                    ?>";
    // const original_statement_bene_name = "<?php //echo !($id) ? $statement_bene_name : $row_main->stmt_benenm; 
                                                ?>";
    // const original_accuntnum = "<?php //echo !($id) ? $accuntnum : $row_main->stmt_accunt_num; 
                                    ?>";

    // const original_amount = "<?php //echo !($id) ? $amount : $row_main->amount; 
                                ?>";
    // const original_trans_type = "<?php //echo !($id) ? $trans_type : $row_main->trans_type; 
                                    ?>";

    const map_id = "<?php echo $map_id; ?>";
    const SITE_URL = "<?= SITE_URL; ?>/basic/finance/bank_payment/collection/submit_form.php";
    const id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
    const created_by = "<?php echo $created_by; ?>";
    const created_by_name = "<?php echo $created_by_name; ?>";

    $(document).ready(function() {

        // ===================================================
        // Validate file input for bank details and BHIM screenshot
        // ===================================================
        $('.attmt').on('change', function() {
            const file = this.files[0];

            if (!file) return;

            const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            const fileName = file.name.toLowerCase();
            const validExtensions = ['.jpg', '.jpeg', '.png'];

            const isValidType = validTypes.includes(file.type);
            const isValidExtension = validExtensions.some(ext => fileName.endsWith(ext));

            if (!isValidType || !isValidExtension) {
                alert('Only JPG, JPEG, and PNG files are allowed.');

                $(this).val(''); // reset input
            }
        });

        // ===================================================
        // On Change Of Subtype Get Beneficiary Names
        // =================================================== 
        $('#subtype').on('change', function() {

            const subtypeId = $(this).val();

            // Reset dropdown
            $('#beneficiary')
                .empty()
                .append('<option value="">Loading...</option>')
                .prop('readonly', true);

            // Show spinner
            $('#bene_loader').show();

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/fetch_beneficiary.php',
                data: {
                    subtype_id: subtypeId,
                    action: "actionSubtype"
                },
                dataType: 'json',
                beforeSend: function() {
                    $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                },
                success: function(data) {
                    if (
                        (typeof data === 'object' && data.status == 'session_expired') ||
                        (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                    ) {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }
                    $('#beneficiary')
                        .empty()
                        .append('<option value="">--Select Beneficiary--</option>');

                    if (Array.isArray(data) && data.length > 0) {

                        $.each(data, function(i, item) {
                            $('#beneficiary').append(
                                `<option value="${item.id}" data-benename="${item.name}">
                            ${item.name}
                        </option>`
                            );
                        });

                    } else {
                        $('#beneficiary').append('<option value="">No beneficiary found</option>');
                    }
                    // $('#phone_no,#pan_card,#gstin,#email').val('').prop('readonly', true);
                    $('#beneficiary').prop('disabled', false);
                },

                error: function(xhr) {
                    console.log("Error:", xhr.responseText);

                    $('#beneficiary')
                        .empty()
                        .append('<option value="">Error fetching beneficiaries</option>')
                        .prop('disabled', false);
                },

                complete: function() {
                    // ✅ ALWAYS hide spinner
                    $('#bene_loader').hide();
                    $('.erp-loader').html('');
                }
            });
        });

        // ===================================================
        // On Change Of Beneficiary Get Account Number
        // ===================================================
        $('#beneficiary').on('change', function() {

            const beneId = $(this).val();
            const subtype = $('#subtype').val();

            $('#accunt_loader').show();
            $('#org').prop('disabled', true);
            $('#prj').prop('disabled', true);
            $('#subprj').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/fetch_beneficiary.php',
                data: {
                    subtype: subtype,
                    beneficiary_id: beneId,
                    action: "actionBeneficiary"
                },
                dataType: 'json',
                beforeSend: function() {
                    $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                },
                success: function(data) {

                    if (
                        (typeof data === 'object' && data.status == 'session_expired') ||
                        (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                    ) {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }

                    if (data.status === "success") {
                        $("#accunt_num").val(data.account_no || "");
                        $('#org').prop('disabled', false);
                    } else {
                        $("#accunt_num").val("");
                    }
                },

                complete: function() {
                    $('#accunt_loader').hide();
                    $('.erp-loader').html('');
                }
            });
        });

        // ===================================================
        // On Change Of Beneficiary Get Account Number
        // ===================================================
        $('#org').on('change', function() {

            const org_id = $(this).val();

            // Reset Project dropdown
            $('#prj')
                .empty()
                .append('<option value="">Loading...</option>')
                .prop('disabled', true)
                .trigger('change');

            // Reset Sub Project dropdown
            $('#subprj')
                .empty()
                .append('<option value="">--Select Sub Project--</option>')
                .prop('disabled', true)
                .trigger('change');

            // If Organisation is not selected
            if (!org_id) {
                $('#prj')
                    .empty()
                    .append('<option value="">--Select Project--</option>')
                    .prop('disabled', true)
                    .trigger('change');

                return;
            }

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/fetch_beneficiary.php',

                data: {
                    org_id: org_id,
                    action: 'actionOrganisation'
                },

                dataType: 'json',

                beforeSend: function() {
                    $(".erp-loader").html(`
                <div id="preloader-background">
                    <div id="circle-loader"
                        style="position:fixed; left:0; right:0; margin:0 auto;">
                    </div>

                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image
                            x="0px"
                            y="0px"
                            width="70px"
                            height="70px"
                            xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png"
                        />
                    </svg>
                </div>
            `);
                },

                success: function(data) {

                    // Session expired
                    if (data.status === 'session_expired') {
                        window.location.href =
                            '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }

                    // Reset Project dropdown
                    $('#prj')
                        .empty()
                        .append('<option value="">--Select Project--</option>');

                    // Check API response
                    if (
                        data.status === 'success' &&
                        Array.isArray(data.data) &&
                        data.data.length > 0
                    ) {

                        $.each(data.data, function(index, item) {

                            $('#prj').append(
                                $('<option>', {
                                    value: item.id,
                                    text: item.name
                                })
                            );

                        });

                        $('#prj').prop('disabled', false);

                    } else {

                        $('#prj')
                            .append(
                                '<option value="">No Project Found</option>'
                            )
                            .prop('disabled', true);
                    }

                    // Refresh Select2
                    $('#prj').trigger('change');
                },

                error: function(xhr, status, error) {

                    console.log('AJAX Error:', xhr.responseText);

                    $('#prj')
                        .empty()
                        .append(
                            '<option value="">Error Loading Projects</option>'
                        )
                        .prop('disabled', true)
                        .trigger('change');
                },

                complete: function() {
                    $('.erp-loader').html('');
                }
            });

        });

        // ===================================================
        // On Change Of Beneficiary Get Account Number
        // ===================================================
        $('#subprj').on('change', function() {

            const prj_id = $(this).val();

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/fetch_beneficiary.php',
                data: {
                    prj_id: prj_id,
                    action: "actionProject"
                },
                dataType: 'json',
                beforeSend: function() {
                    $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                },
                success: function(data) {

                    if (
                        (typeof data === 'object' && data.status == 'session_expired') ||
                        (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                    ) {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }

                    if (data.status === "success") {
                        $("#accunt_num").val(data.account_no || "");
                        $('#org').prop('disabled', false);
                    } else {
                        $("#accunt_num").val("");
                    }
                },

                complete: function() {
                    $('#accunt_loader').hide();
                    $('.erp-loader').html('');
                }
            });
        });
    });
</script>