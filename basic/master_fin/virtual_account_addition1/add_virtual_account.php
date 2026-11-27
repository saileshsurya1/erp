<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
require_once('../../new_header.php');
include('../../approvalmatrixfunction.php');
include_once('functions.php');
$created_by      = $_SESSION['ERP_SESS_ID'];
$created_by_name = $_SESSION['ERP_SESS_FULLNAME'];

if (isset($_GET['id'])) {
    $id       = $_GET['id'];

    // ==============================
    // ======== Main Query ==========
    // ==============================
    $sql      = mysqli_query($con, "SELECT x.subtype, x.beneficiary_id, x.beneficiary_nm, x.accuntNo_id, x.account_no, x.banknm, x.attmt , p.prefix as prefix FROM fin_beneficiary_virtual_accuntdtls x LEFT JOIN fin_beneficiary_virtual_prefixdtls p ON p.bankid = x.banknm AND p.accuntno_id = x.accuntNo_id AND p.status = 1 WHERE x.id='$id'");
    $row_main = mysqli_fetch_object($sql);

    // ==============================
    // ==== Get Beneficiary Name ====
    // ==============================
    $bene_sql = mysqli_query($con, "SELECT `lnkwith`,`col_nm`,`col_active`,`col_approval` FROM `fin_grouping_subtype` WHERE `id`='$row_main->subtype'");
    $beneObjt = mysqli_fetch_object($bene_sql);
    $beneData = getBeneficiaryBySubtype($con, $beneObjt->lnkwith, $beneObjt->col_nm, $beneObjt->col_active, $beneObjt->col_approval);

    // ==========================================
    // Get Branch , IFSC , Finance Account Number
    // ==========================================
    $brnch_ifsc_finAccunt = mysqli_query($con, "SELECT x.branch as branch,x.ifsc as ifsc,y.accntnum as finaccunt_no FROM `fin_bank` x LEFT JOIN fin_bankaccount y on y.bnkname = x.id WHERE x.`id` = '$row_main->accuntNo_id'");
    $obj_brnchIfsFnaccunt = mysqli_fetch_object($brnch_ifsc_finAccunt);

    // ==============================================================
    // ============= PHONE , GSTIN , EMAIL , PAN  ===================
    // ==============================================================
    $details = getBeneficiaryPanEmailPhoneGst($con, $beneObjt->lnkwith, $row_main->beneficiary_id);

    // ==============================
    // ========== Title =============
    // ==============================
    $title    = "Edit Virtual Account :";
} else {
    $title = "Add Virtual Account :";
}
?>
<title><?= $title ?> : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center"><?= $title ?>
                    <span class="float-right list_icon mt-1">
                        <a href="my_virtual_account.php" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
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
                                                <label for="subtype">SubType</label><span class="span"> *</span>
                                                <select name="subtype" id="subtype" class="form-control select2">
                                                    <option value="">Select SubType</option>
                                                    <?php
                                                    $query_type = "SELECT `id`, `subtypenm`,`lnkwith`,`col_nm`,`col_active`,`col_approval` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith` != 'Indivisual' AND `lnkwith`!=''";
                                                    $res = mysqli_query($con, $query_type);
                                                    while ($row = mysqli_fetch_object($res)) {
                                                        $sel = ($row_main->subtype == $row->id) ? 'selected' : '';
                                                        echo "<option value='{$row->id}' data-lnkwith='{$row->lnkwith}' data-name='{$row->col_nm}' data-actstatus='{$row->col_active}' data-apvstatus='{$row->col_approval}' $sel>{$row->subtypenm}</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="subtype_error" style="display:none;">
                                                    <small id="subtype_msg" style="color:red;font-size: 10px;"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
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

                                                <div class="col-md-12" id="beneficiary_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="beneficiary_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="phone_no" class="required">Phone Number</label>

                                                <div class="accunt-wrapper">
                                                    <input type="text" class="form-control" name="phone_no" id="phone_no" placeholder="Phone Number" value="<?php echo (!$id) ? '' : (!empty($details["phone_no"]) ? $details["phone_no"] : 'Not Available'); ?>" disabled>

                                                    <div class="spinner branch_ifsc_accunt_loader"></div>
                                                </div>

                                                <div class="col-lg-12 col-md-12 col-sm-12" id="error_phone_no" style="display:none;">
                                                    <small style="color:red;font-size:10px;" id="phone_no_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="pan_card" class="required">PAN / TAN</label>

                                                <div class="accunt-wrapper">
                                                    <input type="text" class="form-control" name="pan_card" id="pan_card" placeholder="PAN Card Number" value="<?php echo (!$id) ? '' : (!empty($details["pan_tan"]) ? $details["pan_tan"] : 'Not Available'); ?>" disabled>

                                                    <div class="spinner branch_ifsc_accunt_loader"></div>
                                                </div>

                                                <div class="col-lg-12 col-md-12 col-sm-12" id="error_pan_card" style="display:none;">
                                                    <small style="color:red;font-size:10px;" id="pan_card_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Second Line -->
                                    <div class="row">
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="gstin" class="required">GSTIN</label>

                                                <div class="accunt-wrapper">
                                                    <input type="text" class="form-control" name="gstin" id="gstin" placeholder="GSTIN Number" value="<?php echo (!$id) ? '' : (!empty($details["gstin"]) ? $details["gstin"] : 'Not Available'); ?>" disabled>

                                                    <div class="spinner branch_ifsc_accunt_loader"></div>
                                                </div>

                                                <div class="col-lg-12 col-md-12 col-sm-12" id="error_gstin" style="display:none;">
                                                    <small style="color:red;font-size:10px;" id="gstin_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="email" class="required">Email</label>

                                                <div class="accunt-wrapper">
                                                    <input type="text" class="form-control" name="email" id="email" placeholder="Email" value="<?php echo (!$id) ? '' : (!empty($details["email"]) ? $details["email"] : 'Not Available'); ?>" disabled>

                                                    <div class="spinner branch_ifsc_accunt_loader"></div>
                                                </div>

                                                <div class="col-lg-12 col-md-12 col-sm-12" id="error_email" style="display:none;">
                                                    <small style="color:red;font-size:10px;" id="email_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="bank_name">Bank Name</label><span class="span"> *</span>
                                                <select name="bank_name" id="bank_name" class="form-control select2" <?php echo isset($id) ? '' : 'disabled'; ?>>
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
                                                        <?php
                                                        if (isset($id)) {
                                                            $sql_accuntNum = mysqli_query($con, "SELECT id, accnum FROM fin_bank WHERE nickname = '$row_main->banknm' AND status = '1'");
                                                            while ($row_accuntNum = mysqli_fetch_object($sql_accuntNum)) {
                                                                $sel = ($row_main->accuntNo_id == $row_accuntNum->id) ? 'selected' : '';
                                                                echo "<option value='{$row_accuntNum->id}' data-accuntnum='{$row_accuntNum->accnum}' $sel>{$row_accuntNum->accnum}</option>";
                                                            }
                                                        } else {
                                                            echo "<option value=''>--Select Account Number--</option>";
                                                        }
                                                        ?>
                                                    </select>

                                                    <!-- spinner -->
                                                    <div id="accunt_loader" class="spinner"></div>

                                                </div>

                                                <div class="col-md-12" id="accunt_no_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="accunt_no_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Third Line -->
                                    <div class="row">
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="finAccunt_num" class="required">Finance Account Number</label>

                                                <div class="accunt-wrapper">

                                                    <input type="text" class="form-control" name="finAccunt_num" id="finAccunt_num" placeholder="Finance Bank Account Number" value="<?php echo (!$id) ? '' : (!empty($obj_brnchIfsFnaccunt->finaccunt_no) ? $obj_brnchIfsFnaccunt->finaccunt_no : 'Not Available'); ?>" disabled>

                                                    <!-- spinner -->
                                                    <div class="spinner branch_ifsc_accunt_loader"></div>

                                                </div>

                                                <div class="col-md-12" id="accunt_no_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="accunt_no_msg"></small>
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
                                                <label for="prefix" class="required">PREFIX</label>

                                                <div class="accunt-wrapper">

                                                    <input type="text" class="form-control" name="prefix" id="prefix" placeholder="PREFIX" value="<?php echo (!$id) ? '' : (!empty($row_main->prefix) ? $row_main->prefix : 'Not Available'); ?>" disabled>

                                                    <!-- spinner -->
                                                    <div class="spinner branch_prefix_accunt_loader"></div>

                                                </div>
                                                <div class="col-md-12" id="error_prefix" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="prefixmsg"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Fourth Line -->
                                    <div class="row">
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="virtualAccount_no" class="required">Virtual Account
                                                    Number</label><span class="span"> *</span>
                                                <div class="password-wrapper">
                                                    <input type="text" class="form-control numbr masked-input" autocomplete="off" name="virtualAccount_no" id="virtualAccount_no" placeholder="Enter Account Number" autocomplete="new-password" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" value="<?php echo !empty($row_main->account_no) ? $row_main->account_no : ''; ?>" <?php echo isset($id) ? '' : 'disabled'; ?>>
                                                    <span class="toggle-eye toggleaccunt">
                                                        <i class="fa fa-eye eye"></i>
                                                    </span>
                                                </div>
                                                <div class="col-md-12" id="error_virtualAccount_no" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="virtualAccount_nomsg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="reenter_virtualAccount_no" class="required">Re enter Virtual Account
                                                    Number</label><span class="span"> *</span>
                                                <input type="text" class="form-control numbr" name="reenter_virtualAccount_no" id="reenter_virtualAccount_no" placeholder="ReEnter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" value="<?php echo !empty($row_main->account_no) ? $row_main->account_no : ''; ?>" <?php echo isset($id) ? '' : 'disabled'; ?>>

                                                <div class="col-md-12" id="errorRe_virtualAccount_no" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="re_virtualAccount_nomsg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="attmt">Attachment</label><span class="span"> *</span>
                                                <input type="file" class="form-control" id="attmt" name="attmt" accept=".jpg,.jpeg,.png" <?php echo isset($id) ? '' : 'disabled'; ?>>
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
                                                <div class="col-md-12" id="attmt_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="attmt_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="reqmsg" class="required">Message/Remarks</label><span class="span"> *</span>
                                                <textarea class="form-control" name="reqmsg" id="reqmsg" rows="2" placeholder="Any Remarks or Message" autocomplete="off" <?php echo $id ? '' : 'disabled'; ?>></textarea>
                                                <div class="col-md-12" id="errorreqmsg" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="reqmsgmsg"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Fourth Line -->
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
                                            <div class="form-group pull-right">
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
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 erp-loader">

    </div>
</div>
<?php require_once('../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Common_JS/validation.js"></script>
<script>
    const SITE_URL = "<?= SITE_URL; ?>/basic/master_fin/virtual_account_addition/submit_form.php";
    var id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
    var created_by = "<?php echo $created_by; ?>";
    var created_by_name = "<?php echo $created_by_name; ?>";
    $(document).ready(function() {

        // ===================================================
        // Toggle password visibility for account number fields
        // ===================================================
        $('.toggleaccunt').on('click', function() {
            const wrapper = $(this).closest('.password-wrapper');
            const input = wrapper.find('input');
            const icon = $(this).find('.eye');

            if (input.hasClass('masked-input')) {
                input.removeClass('masked-input');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.addClass('masked-input');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        // ===================================================
        // IN ACCOUNT NUMBER FIELD ONLY ALPHANUMERIC
        // ===================================================
        $('.numbr').on('input', function() {
            this.value = this.value.replace(/\s/g, '');
        });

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
            const selectedOption = $('#subtype option:selected');

            const lnkwith = selectedOption.data('lnkwith');
            const name = selectedOption.data('name');
            const active_status = selectedOption.data('actstatus');
            const approval_status = selectedOption.data('apvstatus');

            // Reset dropdown
            $('#beneficiary')
                .empty()
                .append('<option value="">Loading...</option>')
                .prop('disabled', true);

            // Show spinner
            $('#bene_loader').show();

            // Validate And Hide Spinner
            if (!lnkwith || !subtypeId || !name) {
                $('#beneficiary')
                    .empty()
                    .append('<option value="">Select a Group Type first</option>')
                    .prop('disabled', true);

                $('#bene_loader').hide();
                return;
            }
            $('#beneficiary, #bank_name').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/fetch_beneficiary.php',
                data: {
                    subtype_id: subtypeId,
                    lnkwith: lnkwith,
                    name: name,
                    active_status: active_status,
                    approval_status: approval_status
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
                    $('#phone_no,#pan_card,#gstin,#email').val('').prop('disabled', true);
                    $('#beneficiary, #bank_name').prop('disabled', false);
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
        // On Change Of Beneficiary Get Phone Number,Pan , Gstin
        // ===================================================
        $('#beneficiary').on('change', function() {

            const beneId = $(this).val();
            const selectedOption = $('#subtype option:selected');

            const lnkwith = selectedOption.data('lnkwith');

            // Reset bank dropdown
            $('#phone_no, #gstin, #pan_card').val('Loading...').prop('disabled', true);

            $('#bene_loader').show();

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/fetch_beneficiary.php',
                data: {
                    lnkwith: lnkwith,
                    beneficiary_id: beneId,
                    action: "fetchPhone_Pan_Gstin_Email"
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

                        $("#phone_no").val(data.phone_no || "Not Available");

                        $("#gstin").val(data.gstin || "Not Available");

                        $("#pan_card").val(data.pan_tan || "Not Available");

                        $("#email").val(data.email || "Not Available");

                    } else {

                        $("#phone_no").val("Not Available");

                        $("#gstin").val("Not Available");

                        $("#pan_card").val("Not Available");

                        $("#email").val("Not Available");
                    }
                },

                complete: function() {
                    $('#bene_loader').hide();
                    $('.erp-loader').html('');
                }
            });
        });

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
                url: '<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/fetch_beneficiary.php',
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
                    if (
                        (typeof data === 'object' && data.status == 'session_expired') ||
                        (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                    ) {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }
                    $('#accunt_no').empty().append('<option value="">Select Account</option>');

                    if (Array.isArray(data) && data.length > 0) {
                        $.each(data, function(i, item) {
                            $('#accunt_no').append(`<option value="${item.id}" data-accuntnum="${item.name}">${item.name}</option>`);
                        });
                    } else {
                        $('#accunt_no').append('<option value="">No account found</option>');
                    }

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
            const bank_id = $('#bank_name').val();

            // Show loader
            $('.branch_ifsc_accunt_loader').show();

            // Show loading text
            $('#finAccunt_num, #branchnam, #ifsc').val('Loading...').prop('disabled', true);

            // Stop if empty
            if (!accunt_no) {
                $('.branch_ifsc_accunt_loader').hide();
                $('#finAccunt_num, #branchnam, #ifsc, #prefix')
                    .val('')
                    .attr('placeholder', 'Select Account First')
                    .prop('disabled', true);
                return;
            }

            $.ajax({
                type: 'POST',
                url: '<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/fetch_beneficiary.php',
                data: {
                    bank_id: bank_id,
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
                    if (
                        (typeof data === 'object' && data.status == 'session_expired') ||
                        (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                    ) {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }
                    if (data && Object.keys(data).length > 0) {

                        $('#finAccunt_num').val(data.finaccunt_no || "Not Available");
                        $('#branchnam').val(data.branch || "Not Available");
                        $('#ifsc').val(data.ifsc || "Not Available");

                        // Prefix
                        $('#prefix').val(data.prefix || "Not Available");
                        // Store prefix
                        $('#virtualAccount_no').data('prefix', data.prefix);
                        // Check Prefix
                        if (!data.prefix || data.prefix === "" || data.prefix === "Not Available") {

                            $("#prefixmsg").html(
                                "No active prefix found for the selected Bank and Account."
                            );

                            $("#error_prefix").show();

                            $("#prefix")
                                .css("border", "1px solid #ec1313")
                                .focus();

                            $("#submit").prop("disabled", true);

                        } else {

                            $("#error_prefix").hide();

                            $("#prefixmsg").html("");

                            $("#prefix").val(data.prefix);

                            $("#prefix").css("border", "");

                            $("#submit").prop("disabled", false);
                        }
                    } else {

                        $('#finAccunt_num').val('No Data Found');
                        $('#branchnam').val('No Data Found');
                        $('#ifsc').val('No Data Found');
                        $('#prefix').val('No Data Found');
                    }

                    $('#virtualAccount_no, #reenter_virtualAccount_no, #attmt, #reqmsg')
                        .val('')
                        .prop('disabled', false);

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

        // ===================================================
        // Check Virtual Account Already Registered Or Not
        // =================================================== 
        $("#virtualAccount_no").on("blur", function() {
            const account_numbr = $(this).val().trim();
            const subtype = $("#subtype").val();
            const accuntNo_id = $("#accunt_no").val();

            if (account_numbr !== "") {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/fetch_beneficiary.php",
                    type: "POST",
                    data: {
                        action: "check_accuntno",
                        account_numbr: account_numbr,
                        subtype: subtype,
                        accuntNo_id: accuntNo_id,
                        id: id
                    },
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
                    success: function(response) {
                        if (
                            (typeof response === 'object' && response.status == 'session_expired') ||
                            (typeof response === 'string' && response.indexOf('"status":"session_expired"') !== -1)
                        ) {
                            window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                            return;
                        }
                        // Handle error response from try-catch
                        try {
                            let res = JSON.parse(response);

                            if (res.status === "error") {
                                alert(res.message);
                                $("#error_virtualAccount_no").show();
                                $("#virtualAccount_nomsg").html(res.message);
                                $("#submit").prop("disabled", true);
                                return;
                            }

                        } catch (e) {
                            // Normal response: 1 or 0
                        }

                        if (response == 1) {
                            acunt_num = false;

                            $("#virtualAccount_nomsg").html(
                                "! Sorry.. Account Number Already Exists"
                            );

                            $("#error_virtualAccount_no").show();
                            $("#submit").prop("disabled", true);

                        } else if (response == 0) {
                            acunt_num = true;

                            $("#submit").prop("disabled", false);
                            $("#error_virtualAccount_no").hide();
                        }
                    },

                    error: function() {
                        alert("Server Error. Please try again.");
                        $("#submit").prop("disabled", true);
                    },
                    complete: function() {
                        $('.erp-loader').html('');
                    }
                });

            } else {
                $("#virtualAccount_no").val("");
                $("#error_virtualAccount_no").hide();
                $("#submit").prop("disabled", false);
            }
        });

        // ===================================================
        // Check Virtual Account Already Registered Or Not
        // =================================================== 
        $('#virtualAccount_no').on('focus', function() {

            let prefix = $(this).data('prefix');
            let currentVal = $(this).val().trim();

            if (prefix && prefix !== 'Not Available' && currentVal === '') {
                $(this).val(prefix);
            }
        });

        // ===================================================
        // Virtual Account Capital Letter
        // ===================================================
        $('#virtualAccount_no').on("input", function() {
            this.value = this.value.toUpperCase();
        });
    });
</script>