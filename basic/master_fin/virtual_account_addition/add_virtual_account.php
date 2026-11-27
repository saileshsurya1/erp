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

    $id = mysqli_real_escape_string($con, $_GET['id']);

    /* Main Query */
    $sql = mysqli_query($con, "SELECT x.id, x.subtype, x.beneficiary_id, x.beneficiary_nm, x.acc_typ, x.account_no, x.acc_num, x.attmt, x.accnm, y.accnm AS account_name, y.bnkname FROM fin_beneficiary_virtual_accuntdtls x LEFT JOIN fin_bankaccount y ON y.id = x.accnm WHERE x.id = '$id'");

    $row_main = mysqli_fetch_object($sql);

    /* Get Beneficiary Name */
    $bene_sql = mysqli_query($con, "SELECT lnkwith, col_nm, col_active, col_approval FROM fin_grouping_subtype WHERE id = '$row_main->subtype'");

    $beneObjt = mysqli_fetch_object($bene_sql);

    $beneData = getBeneficiaryBySubtype($con, $beneObjt->lnkwith, $beneObjt->col_nm, $beneObjt->col_active, $beneObjt->col_approval);

    /* Get Bank / Working Capital Details */
    if ($row_main->acc_typ == '1') {

        $sql_bank = mysqli_query($con, "SELECT cifno, bnkname, branch, ifsc FROM fin_bank WHERE id = '$row_main->bnkname'");
    } elseif ($row_main->acc_typ == '2') {

        $sql_bank = mysqli_query($con, "SELECT NULL AS cifno, bnkname, bnkbranchnm AS branch, ifsc FROM fin_work_capital WHERE id = '$row_main->bnkname'");
    }

    $bank_row = mysqli_fetch_object($sql_bank);

    /* Title */
    $title = "Edit Virtual Account :";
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
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="subtype">SubType</label><span class="span"> *</span>
                                                <select name="subtype" id="subtype" class="form-control select2">
                                                    <option value="">Select SubType</option>
                                                    <?php
                                                    $query_type = "SELECT `id`, `subtypenm`,`lnkwith`,`col_nm`,`col_active`,`col_approval` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith` != 'Indivisual' AND `lnkwith`!=''";
                                                    $res = mysqli_query($con, $query_type);
                                                    while ($row = mysqli_fetch_object($res)) {
                                                        $sel = ($row_main->subtype == $row->id) ? 'selected' : '';
                                                        echo "<option value='{$row->id}' data-lnkwith='{$row->lnkwith}' data-name='{$row->col_nm}' data-actstatus='{$row->col_active}' data-apvstatus='{$row->col_approval}' $sel>{$row->subtypenm} (ERPSUB_{$row->id})</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="subtype_error" style="display:none;">
                                                    <small id="subtype_msg" style="color:red;font-size: 10px;"></small>
                                                </div>
                                            </div>
                                        </div>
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

                                                <div class="col-md-12" id="beneficiary_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="beneficiary_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="accunt_typ">Account Type</label><span class="span"> *</span>
                                                <select name="accunt_typ" id="accunt_typ" class="form-control select2" <?php echo isset($id) ? '' : 'disabled'; ?>>
                                                    <option value="">--Select Account Type--</option>
                                                    <option value="1" <?php echo ($row_main->acc_typ == '1') ? 'selected' : ''; ?>> Bank Account</option>
                                                    <option value="2" <?php echo ($row_main->acc_typ == '2') ? 'selected' : ''; ?>> Working Capital</option>
                                                </select>
                                                </select>
                                                <div class="col-md-12" id="accunt_typ_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="accunt_typ_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="accunt_name">Account Name</label><span class="span"> *</span>
                                                <div class="accunt-wrapper">

                                                    <select name="accunt_name" id="accunt_name" class="form-control select2" <?php echo isset($id) ? '' : 'disabled'; ?>>
                                                        <?php
                                                        if (isset($id)) {

                                                            $acc_sql = mysqli_query($con, "SELECT id, accnm FROM fin_bankaccount WHERE acc_type = '$row_main->acc_typ' AND status = '1'");

                                                            while ($acc_row = mysqli_fetch_object($acc_sql)) {

                                                                $selected = ($acc_row->id == $row_main->accnm) ? 'selected' : '';

                                                                echo "<option value='{$acc_row->id}' $selected>{$acc_row->accnm}</option>";
                                                            }

                                                            if (mysqli_num_rows($acc_sql) == 0) {
                                                                echo "<option value=''>--No Account Found--</option>";
                                                            }
                                                        } else {

                                                            echo "<option value=''>--Select Account Name--</option>";
                                                        }
                                                        ?>
                                                    </select>

                                                    <!-- spinner -->
                                                    <div id="accunt_name_loader" class="spinner"></div>

                                                </div>
                                                <div class="col-md-12" id="accunt_name_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="accunt_name_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Second Line -->
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="accunt_no">Account Number</label><span class="span"> *</span>

                                                <div class="accunt-wrapper">
                                                    <input type="text" class="form-control" name="accunt_no" id="accunt_no" placeholder="Account Number" value="<?php echo isset($id) ? htmlspecialchars($row_main->acc_num ?? '') : ''; ?>" disabled>

                                                    <!-- spinner -->
                                                    <div class="spinner accunt_bnk_branch_ifsc_cif_loader"></div>

                                                </div>

                                                <div class="col-md-12" id="accunt_no_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="accunt_no_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="bnknm">Bank Name</label><span class="span"> *</span>

                                                <div class="accunt-wrapper">
                                                    <input type="text" class="form-control" name="bnknm" id="bnknm" placeholder="Bank Name" value="<?php echo isset($id) ? htmlspecialchars($bank_row->bnkname ?? '') : ''; ?>" disabled>

                                                    <!-- spinner -->
                                                    <div class="spinner accunt_bnk_branch_ifsc_cif_loader"></div>

                                                </div>

                                                <div class="col-md-12" id="bnknm_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="bnknm_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="branchnam" class="required">Branch Name</label>

                                                <div class="accunt-wrapper">

                                                    <input type="text" class="form-control" name="branchnam" id="branchnam" placeholder="Branch Name" value="<?php echo isset($id) ? htmlspecialchars($bank_row->branch ?? '') : ''; ?>" disabled>

                                                    <!-- spinner -->
                                                    <div class="spinner accunt_bnk_branch_ifsc_cif_loader"></div>

                                                </div>

                                                <div class="col-lg-12 col-md-12 col-sm-12" id="branchnam_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="branchnam_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="ifsc" class="required">IFSC Code</label>

                                                <div class="accunt-wrapper">

                                                    <input type="text" class="form-control" name="ifsc" id="ifsc" placeholder="IFSC Code" value="<?php echo isset($id) ? htmlspecialchars($bank_row->ifsc ?? '') : ''; ?>" disabled>

                                                    <!-- spinner -->
                                                    <div class="spinner accunt_bnk_branch_ifsc_cif_loader"></div>

                                                </div>
                                                <div class="col-md-12" id="ifsc_error" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="ifsc_msg"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="cifno" class="required">CIF Number</label>

                                                <div class="accunt-wrapper">

                                                    <input type="text" class="form-control" name="cifno" id="cifno" placeholder="IFSC Code" value="<?php echo isset($id) ? htmlspecialchars($bank_row->cifno ?? '') : ''; ?>" disabled>

                                                    <!-- spinner -->
                                                    <div class="spinner accunt_bnk_branch_ifsc_cif_loader"></div>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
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
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="reenter_virtualAccount_no" class="required">Re enter Virtual Account
                                                    Number</label><span class="span"> *</span>
                                                <input type="text" class="form-control numbr" name="reenter_virtualAccount_no" id="reenter_virtualAccount_no" placeholder="ReEnter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" value="<?php echo !empty($row_main->account_no) ? $row_main->account_no : ''; ?>" <?php echo isset($id) ? '' : 'disabled'; ?>>

                                                <div class="col-md-12" id="errorRe_virtualAccount_no" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="re_virtualAccount_nomsg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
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
                                    </div>

                                    <!-- Third Line -->
                                    <div class="row">

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label for="reqmsg" class="required">Message/Remarks</label><span class="span"> *</span>
                                                <textarea class="form-control" name="reqmsg" id="reqmsg" rows="2" placeholder="Any Remarks or Message" autocomplete="off" <?php echo $id ? '' : 'disabled'; ?>></textarea>
                                                <div class="col-md-12" id="errorreqmsg" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="reqmsgmsg"></small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-3 mt-3">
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

        /* Toggle password visibility for account number fields */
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

        /* IN ACCOUNT NUMBER FIELD ONLY ALPHANUMERIC */
        $('.numbr').on('input', function() {
            this.value = this.value.replace(/\s/g, '');
        });

        /* Validate file input for bank details and BHIM screenshot */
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

        /* On Change Of Subtype Get Beneficiary Names */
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
            $('#beneficiary, #accunt_name, #accunt_typ').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'fetch_beneficiary.php',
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
                    if (data.error) {
                        swal({
                            title: 'Error',
                            text: data.error,
                            type: 'error',
                            confirmButtonColor: '#d33'
                        });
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

                    $('#beneficiary, #accunt_name, #accunt_typ').prop('disabled', false);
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

        /* accunt_typ on change get account name */
        $('#accunt_typ').on('change', function() {

            const accunt_typ = $(this).val();

            $('#accunt_name_loader').show();

            $('#accunt_name')
                .empty()
                .append('<option value="">Loading...</option>')
                .prop('disabled', true);

            // Stop if no account type selected
            if (!accunt_typ) {
                $('#accunt_name_loader').hide();

                $('#accunt_name')
                    .empty()
                    .append('<option value="">Select Account Type First</option>')
                    .prop('disabled', true);

                return;
            }

            $.ajax({
                type: 'POST',

                // Same page
                url: "fetch_beneficiary.php",

                data: {
                    accunt_typ: accunt_typ,
                    action: "fetchBankName"
                },

                dataType: 'json',

                beforeSend: function() {
                    $(".erp-loader").html(`
                <div id="preloader-background">
                    <div id="circle-loader"
                         style="position:fixed;left:0;right:0;margin:0 auto;">
                    </div>

                    <svg id="centre-logo"
                         width="0.833in"
                         height="0.931in">
                        <image x="0px"
                               y="0px"
                               width="70px"
                               height="70px"
                               xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
                },

                success: function(data) {
                    if (data.error) {
                        swal({
                            title: 'Error',
                            text: data.error,
                            type: 'error',
                            confirmButtonColor: '#d33'
                        });
                        return;
                    }
                    $('#accunt_name')
                        .empty()
                        .append('<option value="">Select Account</option>');

                    if (Array.isArray(data) && data.length > 0) {

                        $.each(data, function(i, item) {

                            $('#accunt_name').append(
                                `<option value="${item.id}"
                                 data-accuntnum="${item.name}">
                            ${item.name}
                        </option>`
                            );

                        });

                    } else {

                        $('#accunt_name')
                            .append('<option value="">No account found</option>');
                    }

                    $('#accunt_name').prop('disabled', false);
                },

                error: function(xhr) {

                    console.log(xhr.responseText);

                    $('#accunt_name')
                        .empty()
                        .append('<option value="">Error loading</option>')
                        .prop('disabled', false);
                },

                complete: function() {

                    $('#accunt_name_loader').hide();
                    $('.erp-loader').html('');
                }
            });
        });

        /* accunt_name on change get account num , bank nm , ifsc, cif no , branch nm */
        $('#accunt_name').on('change', function() {

            const accuntnm_id = $(this).val();
            const accunt_typ = $("#accunt_typ").val();

            $('.accunt_bnk_branch_ifsc_cif_loader').show();

            $('#accunt_no, #bnknm, #ifsc, #branchnam, #cifno').val('Loading...').prop('disabled', true);

            if (!accuntnm_id) {
                $('.accunt_bnk_branch_ifsc_cif_loader').hide();
                $('#accunt_no, #bnknm, #ifsc, #branchnam, #cifno').val('').attr('placeholder', 'Select Account First').prop('disabled', true);
                return;
            }


            // Decide action based on Account Type
            let action = '';

            if (accunt_typ == '1') {
                // Bank Account
                action = 'fetchBankAccount_dtls';
            } else if (accunt_typ == '2') {
                // Working Capital
                action = 'fetchWorkingCapital_dtls';
            }

            $.ajax({
                type: 'POST',
                url: 'fetch_beneficiary.php',
                data: {
                    accunt_typ: accunt_typ,
                    accuntnm_id: accuntnm_id,
                    action: action
                },
                dataType: 'json',

                beforeSend: function() {
                    $('.erp-loader').html(`<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>`);
                },

                success: function(data) {

                    if (data.error) {
                        swal({
                            title: 'Error',
                            text: data.error,
                            type: 'error',
                            confirmButtonColor: '#d33'
                        });
                        return;
                    }

                    if (data && Object.keys(data).length > 0) {
                        $('#accunt_no').val(data.accunt_num || '');
                        $('#bnknm').val(data.bnkname || '');
                        $('#branchnam').val(data.branch || '');
                        $('#ifsc').val(data.ifsc || '');
                        $('#cifno').val(data.cifno || '');
                        $('#virtualAccount_no, #reenter_virtualAccount_no, #attmt, #reqmsg').prop('disabled', false);
                    } else {
                        $('#accunt_no, #bnknm, #ifsc, #branchnam, #cifno').val('No Data Found');
                    }
                },

                error: function(xhr) {

                    console.log(xhr.responseText);

                    $('#accunt_no, #bnknm, #ifsc, #branchnam, #cifno').val('Error loading data').prop('disabled', false);
                },

                complete: function() {

                    $('.accunt_bnk_branch_ifsc_cif_loader').hide();
                    $('.erp-loader').html('');
                }
            });
        });

        /* Check Virtual Account Already Registered Or Not */
        $("#virtualAccount_no").on("blur", function() {
            const account_numbr = $(this).val().trim();
            const subtype = $("#subtype").val();
            const accuntNo_id = $("#accunt_no").val();

            if (account_numbr !== "") {
                $.ajax({
                    url: "fetch_beneficiary.php",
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
    });
</script>