<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../functions.php');
$created_by      = $_SESSION['ERP_SESS_ID'];
$created_by_name = $_SESSION['ERP_SESS_FULLNAME'];

if (isset($_GET['id'])) {
    $id       = $_GET['id'];

    // ==============================
    // Main Query
    // ==============================
    $sql      = mysqli_query($con, "SELECT subtype, beneficiary_id, beneficiary_nm, accuntNo_id, account_no, banknm, attmt FROM fin_beneficiary_virtual_accuntdtls WHERE id='$id'");
    $row_main = mysqli_fetch_object($sql);

    // ==============================
    // Get Beneficiary Name
    // ==============================
    $bene_sql = mysqli_query($con, "SELECT `lnkwith`,`col_nm`,`col_active`,`col_approval` FROM `fin_grouping_subtype` WHERE `id`='$row_main->subtype'");
    $beneObjt = mysqli_fetch_object($bene_sql);
    $beneData = getBeneficiaryBySubtype($con, $beneObjt->lnkwith, $beneObjt->col_nm, $beneObjt->col_active, $beneObjt->col_approval);

    // ==============================
    // Get Branch , IFSC , Finance Account Number
    // ==============================
    $brnch_ifsc_finAccunt = mysqli_query($con, "SELECT x.branch as branch,x.ifsc as ifsc,y.accntnum as finaccunt_no FROM `fin_bank` x LEFT JOIN fin_bankaccount y on y.bnkname = x.id WHERE x.`id` = '$row_main->accuntNo_id'");
    $obj_brnchIfsFnaccunt = mysqli_fetch_object($brnch_ifsc_finAccunt);

    // ==============================
    // Title
    // ==============================
    $title    = "Edit Prefix :";
} else {
    $title = "Add Prefix :";
}
?>
<title><?= $title ?> : Suryam Group</title>
<link rel="stylesheet" href="../styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center"><?= $title ?>
                    <span class="float-right list_icon mt-1">
                        <a href="virtual_account_prefix.php" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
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

                                    <!-- First Line -->
                                    <div class="row">
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="bank_name">Bank Name</label><span class="span"> *</span>
                                                <select name="bank_name" id="bank_name" class="form-control select2">
                                                    <option value="">--Select Bank Name--</option>
                                                    <?php
                                                    $sql_banknm = mysqli_query($con, "SELECT id,bankname FROM `fin_bankname` WHERE status = 1");
                                                    while ($row_banknm = mysqli_fetch_object($sql_banknm)) {
                                                        $sel = ($row_main->banknm == $row_banknm->id) ? 'selected' : '';
                                                        echo "<option value='{$row_banknm->id}' $sel>{$row_banknm->bankname}</option>";
                                                    }
                                                    ?>
                                                </select>
                                                </select>
                                                <div class="col-md-12" id="bank_name_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="bank_name_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="accunt_no">Account Number</label><span class="span"> *</span>

                                                <div class="accunt-wrapper">

                                                    <select name="accunt_no" id="accunt_no" class="form-control select2" <?php echo isset($id) ? '' : 'disabled'; ?>>
                                                        <option value=''>--Select Account Number--</option>;
                                                    </select>

                                                    <!-- spinner -->
                                                    <div id="accunt_loader" class="spinner"></div>

                                                </div>

                                                <div class="col-md-12" id="accunt_no_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="accunt_no_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="finAccunt_num" class="required">Finance Account Number</label>

                                                <div class="accunt-wrapper">

                                                    <input type="text" class="form-control" name="finAccunt_num" id="finAccunt_num" placeholder="Finance Bank Account Number" value="<?php echo (!$id) ? '' : (!empty($obj_brnchIfsFnaccunt->finaccunt_no) ? $obj_brnchIfsFnaccunt->finaccunt_no : 'Not Available'); ?>" disabled>

                                                    <!-- spinner -->
                                                    <div class="spinner branch_ifsc_accunt_loader"></div>

                                                </div>

                                                <div class="col-md-12" id="finaccunt_no_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="finaccunt_no_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="branchnam" class="required">Branch Name</label>

                                                <div class="accunt-wrapper">

                                                    <input type="text" class="form-control" name="branchnam" id="branchnam" placeholder="Branch Name" value="<?php echo (!$id) ? '' : (!empty($obj_brnchIfsFnaccunt->branch) ? $obj_brnchIfsFnaccunt->branch : 'Not Available'); ?>" disabled>

                                                    <!-- spinner -->
                                                    <div class="spinner branch_ifsc_accunt_loader"></div>

                                                </div>

                                                <div class="col-lg-12 col-md-12 col-sm-12" id="errordomtic_branchnam" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="domtic_branchnammsg"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="ifsc" class="required">IFSC Code</label>

                                                <div class="accunt-wrapper">

                                                    <input type="text" class="form-control" name="ifsc" id="ifsc" placeholder="IFSC Code" value="<?php echo (!$id) ? '' : (!empty($obj_brnchIfsFnaccunt->ifsc) ? $obj_brnchIfsFnaccunt->ifsc : 'Not Available'); ?>" disabled>

                                                    <!-- spinner -->
                                                    <div class="spinner branch_ifsc_accunt_loader"></div>

                                                </div>
                                                <div class="col-md-12" id="errordomtic_ifsc" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="domtic_ifscmsg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="prefix" class="required">Prefix</label><span class="span"> *</span>
                                                <input type="text" class="form-control" name="prefix" id="prefix" placeholder="Enter Prefix" value="<?php echo $row_main->prefix ?? ''; ?>" <?php echo isset($id) ? '' : 'disabled'; ?>>
                                                <div class="col-md-12" id="error_prefix" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="prefixmsg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mt-3">
                                            <div class="form-group pull-right">
                                                <button type="submit" class="form-control btn btn-success" id="prefix_submit"><?= isset($id) ? 'Update' : 'Submit';  ?></button>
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
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 erp-loader">

    </div>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Common_JS/validation.js"></script>
<script>
    const SITE_URL = "<?= SITE_URL; ?>/basic/master_fin/virtual_account_addition/submit_form.php";
    var id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
    var created_by = "<?php echo $created_by; ?>";
    var created_by_name = "<?php echo $created_by_name; ?>";
    $(document).ready(function() {

        // ===================================================
        // On Change Of Bank Get Account Number , IFSC Code , Branch Name
        // =================================================== 
        $('#bank_name').on('change', function() {

            const bank_id = $(this).val();

            // Show spinner
            $('#accunt_loader').show();

            // Clear & disable dropdown
            $('#accunt_no')
                .empty()
                .append('<option value="">Loading...</option>')
                .prop('disabled', true);

            // Stop if empty
            if (!bank_id) {
                $('#accunt_loader').hide();
                $('#accunt_no')
                    .empty()
                    .append('<option value="">Select Bank First</option>')
                    .prop('disabled', true);
                return;
            }

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Master_Prefix/changeStatusPrefix.php',
                data: {
                    bank_id: bank_id,
                    action: "fetchAccount_Number"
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

                    $('#accunt_no').empty().append('<option value="">Select Account</option>');

                    if (Array.isArray(data) && data.length > 0) {
                        $.each(data, function(i, item) {
                            $('#accunt_no').append(`<option value="${item.id}" data-accuntnum="${item.name}">${item.name}</option>`);
                        });
                    } else {
                        $('#accunt_no').append('<option value="">No account found</option>');
                    }
                    $('#branchnam,#finAccunt_num,#ifsc,#prefix').val('').prop('disabled', true);
                    $('#accunt_no').prop('disabled', false);
                },

                error: function() {
                    $('#accunt_no')
                        .empty()
                        .append('<option value="">Error loading</option>')
                        .prop('disabled', false);
                },

                complete: function() {
                    // Hide loader after request
                    $('#accunt_loader').hide();
                    $('.erp-loader').html('');
                }
            });
        });

        // ===================================================
        // On Change Of Account Number Get Account Number From Fin Bank Account Table , IFSC Code & Branch Name From Fin Bank
        // =================================================== 
        $('#accunt_no').on('change', function() {

            const accunt_no = $(this).val();

            // Show loader
            $('.branch_ifsc_accunt_loader').show();

            // Show loading text
            $('#finAccunt_num, #branchnam, #ifsc')
                .val('Loading...')
                .prop('disabled', true);

            // Stop if empty
            if (!accunt_no) {
                $('.branch_ifsc_accunt_loader').hide();
                $('#finAccunt_num, #branchnam, #ifsc')
                    .val('')
                    .attr('placeholder', 'Select Account First')
                    .prop('disabled', true);
                return;
            }

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Master_Prefix/changeStatusPrefix.php',
                data: {
                    accunt_no: accunt_no,
                    action: "fetchAccount_dtls"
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

                    if (data && Object.keys(data).length > 0) {

                        $('#finAccunt_num').val(data.finaccunt_no || "Not Available");
                        $('#branchnam').val(data.branch || "Not Available");
                        $('#ifsc').val(data.ifsc || "Not Available");

                    } else {
                        $('#finAccunt_num, #branchnam, #ifsc').val('No Data Found');
                    }

                    $('#prefix').val('').prop('disabled', false);

                    $("#error_virtualAccount_no").hide();
                    $("#virtualAccount_nomsg").html('');
                    $('#submit').prop('disabled', true);
                },

                error: function(xhr) {
                    console.log(xhr.responseText);

                    $('#finAccunt_num, #branchnam, #ifsc')
                        .val('Error loading data')
                        .prop('disabled', false);
                },

                complete: function() {
                    // Hide loader (correct class)
                    $('.branch_ifsc_accunt_loader').hide();
                    $('.erp-loader').html('');
                }
            });
        });

        // =============== Bank Name & Account Number Validation ===============
        $("#bank_name").on("change", function() {

            validateField("#bank_name", "#bank_name_error", "#bank_name_msg", "! Please select a bank name");

        });

        $("#accunt_no").on("change", function() {

            validateField("#accunt_no", "#accunt_no_error", "#accunt_no_msg", "! Please select an account number");

        });

        $("#prefix").on("input", function() {
            this.value = this.value.toUpperCase();
        });

    });
</script>