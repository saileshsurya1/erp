<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
require_once('../../new_header.php');
include('../../approvalmatrixfunction.php');
include_once('fetch_creditors.php');
$created_by      = $_SESSION['ERP_SESS_ID'];
$created_by_name = $_SESSION['ERP_SESS_FULLNAME'];
$type_value      = base64_decode($_GET['type'] ?? '');
$type_text       = getBlacklistingType($type_value);
if (isset($_GET['id'])) {
    $id    = mysqli_real_escape_string($con, base64_decode($_GET['id'])) ?? '';
    $title = "Update Creditor " . $type_text . " Request :";
    $sql   = mysqli_query($con, "SELECT x.blk_unblk_type, x.type, x.parent_id , x.attmt , m.fullname as erp_userName FROM fin_creditor_blacklisting x LEFT JOIN mstr_emp m ON m.id = x.created_by WHERE x.id='$id'");
    $row_main = mysqli_fetch_object($sql);
    $array = [
        1 => ['prj_supplier',  'supplier_name', 'sup_status', 'sup_tin_no', 'supplier_pan', 'supplier_tan'],
        2 => ['prj_vendor',    'vendor_name', 'vendor_status', 'tin_no', 'vendor_pan', 'vendor_tan'],
        3 => ['prj_transport', 'transport_name', 'tport_status', 'gstin', 'pan', 'tsnprt_tan']
    ];
    if (isset($array[$row_main->type])) {
        list($table, $name, $apv_status, $gstin, $pan, $tan) = $array[$row_main->type];
    } else {
        // default
        $table      = 'prj_creditor';
        $name       = 'companynm';
        $apv_status = 'cred_status';
        $gstin      = 'gstin';
        $pan        = 'pan';
        $tan        = 'tan';
    }
    $details = getCreditorDetailsByCreditorId($row_main->type, $row_main->parent_id, $con);
} else {
    $title = "Creditor " . $type_text . " Request :";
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
                        <a href="my_creditor_blacklisting.php?type=<?= $type_value ?>" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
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
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label for="subtype">Group Type</label><span class="span">*</span>
                                                <select name="subtype" id="subtype" class="form-control select2">
                                                    <option value="">Select Group Type</option>
                                                    <?php
                                                    $query_type = "SELECT `id`, `subtypenm` FROM `fin_grouping_subtype` WHERE `lnkwith` IN ('prj_vendor', 'prj_transport', 'prj_supplier','prj_creditor')";
                                                    $res = mysqli_query($con, $query_type);
                                                    while ($row = mysqli_fetch_object($res)) {
                                                        $sel = ($row_main->type == $row->id) ? 'selected' : '';
                                                        echo "<option value='{$row->id}' $sel>{$row->subtypenm}</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="subtype_error" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="subtype_msg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label for="creditor">Creditor</label><span class="span">*</span>
                                                <select name="creditor" id="creditor" class="form-control select2" <?= $id ? '' : 'disabled'; ?>>
                                                    <?php
                                                    if (isset($id)) {
                                                        $opposite_type = ($type_value == 1) ? "AND s.status in ('1','0')" : "AND s.status = '$type_value'";

                                                        $creditor_query = mysqli_query($con, "SELECT s.id, $name AS name, $gstin AS gstin, $pan AS pan, $tan AS tan FROM $table s WHERE s.group_subtype = '$row_main->type' $opposite_type AND s.$apv_status = '1' AND NOT EXISTS (SELECT 1 FROM fin_creditor_blacklisting bx WHERE bx.parent_id = s.id AND bx.type = '$row_main->type' AND bx.id != '$id' AND bx.apv_status NOT IN (1, 6)) AND NOT EXISTS (SELECT 1 FROM fin_creditor_blocking blx WHERE blx.parent_id = s.id AND blx.type = '$row_main->type' AND blx.apv_status NOT IN (1, 6)) ORDER BY name ASC");
                                                        while ($creditor_row = mysqli_fetch_object($creditor_query)) {
                                                            if ($creditor_row->id == $row_main->parent_id) $selected = 'selected';
                                                            else $selected = '';
                                                            if (!empty($creditor_row->pan)) {
                                                                $pan_tan       = "PAN : ";
                                                                $pan_tan_value = $creditor_row->pan;
                                                            } else {
                                                                $pan_tan       = "TAN : ";
                                                                $pan_tan_value = $creditor_row->tan;
                                                            }
                                                            echo "<option value='{$creditor_row->id}' $selected>" . $creditor_row->name . " (GSTIN / UIN : " . (!empty($creditor_row->gstin) ? $creditor_row->gstin : '') . (!empty($pan_tan_value) ? " , " . $pan_tan . $pan_tan_value : '') . ")</option>";
                                                        }
                                                    } else {
                                                        echo "<option value=''>Select Creditor</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="creditor_error" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="creditor_msg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label for="email">Email</label>
                                                <input type="text" class="form-control" id="email" placeholder="Email" value="<?= isset($id) ? (!empty($details['email']) ? $details['email'] : 'Not Available') : ''; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label for="ph_num">Phone Number</label>
                                                <input type="text" class="form-control" id="ph_num" placeholder="Phone Number" value="<?= isset($id) ? (!empty($details['contact']) ? $details['contact'] : 'Not Available') : ''; ?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="desig">Designation</label>
                                        <input type="text" class="form-control" id="desig" placeholder="Designation" value="<?= isset($id) ? (!empty($details['dsgntn']) ? $details['dsgntn'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="gst_treat">GST Treatment</label>
                                        <input type="text" class="form-control" id="gst_treat" placeholder="GST Treatment" value="<?= isset($id) ? (!empty($details['gsttreat']) ? $details['gsttreat'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="gstin_uin">GSTIN / UIN</label>
                                        <input type="text" class="form-control" id="gstin_uin" placeholder="GSTIN / UIN" value="<?= isset($id) ? (!empty($details['gstin']) ? $details['gstin'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="pan">PAN</label>
                                        <input type="text" class="form-control" id="pan" placeholder="PAN" value="<?= isset($id) ? (!empty($details['pan']) ? $details['pan'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="tan">TAN</label>
                                        <input type="text" class="form-control" id="tan" placeholder="TAN" value="<?= isset($id) ? (!empty($details['tan']) ? $details['tan'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="attn">Attention</label>
                                        <input type="text" class="form-control" id="attn" placeholder="Attention" value="<?= isset($id) ? (!empty($details['bilattn']) ? $details['bilattn'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="cntry">Country</label>
                                        <input type="text" class="form-control" id="cntry" placeholder="Country" value="<?= isset($id) ? (!empty($details['country']) ? $details['country'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="addrs">Address</label>
                                        <input type="text" class="form-control" id="addrs" placeholder="Address" value="<?= isset($id) ? (!empty($details['address']) ? $details['address'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="city">City</label>
                                        <input type="text" class="form-control" id="city" placeholder="City" value="<?= isset($id) ? (!empty($details['city']) ? $details['city'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="state">State</label>
                                        <input type="text" class="form-control" id="state" placeholder="State" value="<?= isset($id) ? (!empty($details['state']) ? $details['state'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="zip_code">Zip Code</label>
                                        <input type="text" class="form-control" id="zip_code" placeholder="Zip Code" value="<?= isset($id) ? (!empty($details['zip_code']) ? $details['zip_code'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="phone">Phone Number</label>
                                        <input type="text" class="form-control" id="phone" placeholder="Phone Number" value="<?= isset($id) ? (!empty($details['bill_phone']) ? $details['bill_phone'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="accunt">Account Type</label>
                                        <input type="text" class="form-control" id="accunt" placeholder="Account Type" value="<?= isset($id) ? (!empty($details['bill_phone']) ? $details['bill_phone'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="accunt_num">Account Number</label>
                                        <input type="text" class="form-control" id="accunt_num" placeholder="Account Number" value="<?= isset($id) ? (!empty($details['bill_phone']) ? $details['bill_phone'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="bnk_name">Bank Name</label>
                                        <input type="text" class="form-control" id="bnk_name" placeholder="Bank Name" value="<?= isset($id) ? (!empty($details['bill_phone']) ? $details['bill_phone'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="brnch_name">Branch Name</label>
                                        <input type="text" class="form-control" id="brnch_name" placeholder="Branch Name" value="<?= isset($id) ? (!empty($details['bill_phone']) ? $details['bill_phone'] : 'Not Available') : ''; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="row">
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label for="ifsc">IFSC Code</label>
                                                <input type="text" class="form-control" id="ifsc" placeholder="IFSC Code" value="<?= isset($id) ? (!empty($details['bill_phone']) ? $details['bill_phone'] : 'Not Available') : ''; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label for="swift">Swift Code</label>
                                                <input type="text" class="form-control" id="swift" placeholder="Swift Code" value="<?= isset($id) ? (!empty($details['bill_phone']) ? $details['bill_phone'] : 'Not Available') : ''; ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label for="attmt">Attachment</label><span class="span">*</span>
                                                <input type="file" class="form-control" id="attmt" name="attmt" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                <sm4567yall class="form-text text-muted">
                                                    Allowed file types: PDF, DOC, DOCX, JPG, JPEG, PNG.
                                                </sm4567yall>
                                                <input type="hidden" name="old_file" id="old_file" value="<?= $row_main->attmt; ?>">
                                                <?php if (isset($_GET['id']) && !empty($row_main->attmt)) { ?>
                                                    <div style="margin-top:5px;">
                                                        <a href="uploads/<?= $row_main->attmt; ?>" target="_blank">View Current File</a>
                                                    </div>
                                                <?php } ?>
                                                <div class="col-md-12" id="attmt_error" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="attmt_msg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label for="mymsg">Message</label><span class="span">*</span>
                                                <textarea name="mymsg" id="mymsg" class="form-control" rows="1" placeholder="Enter Message"></textarea>
                                                <div class="col-md-12" id="mymsg_error" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="mymsg_msg"></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="block_by">Request By</label>
                                        <input type="text" class="form-control" id="block_by" value="<?= isset($id) ? $row_main->erp_userName : $_SESSION['ERP_SESS_FULLNAME'];  ?>" readonly>
                                    </div>
                                </div>
                                <!-- Submit Button -->
                                <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 pull-right">
                                    <div class="form-group mt-3">
                                        <button type="submit" class="form-control <?= isset($id) ? 'btn btn-success' : 'bg-dark';  ?>" id="submit"><?= isset($id) ? 'Update' : 'Submit';  ?></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function() {
        var id = "<?= $id; ?>";

        $('#attmt').on('change', function() {
            const file = this.files[0];
            const validTypes = [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'image/jpeg',
                'image/png'
            ];

            if (file && !validTypes.includes(file.type)) {
                $(this).val('');
            }
        });

        $('#subtype').on('change', function() {
            const type = <?= $type_value; ?>;
            const subtypeId = $(this).val();
            $('#email, #ph_num, #desig, #gst_treat, #gstin_uin, #pan, #tan, #attn, #cntry, #addrs, #city, #state, #zip_code, #phone, #accunt, #accunt_num, #bnk_name, #brnch_name, #ifsc_swift')
                .val('');
            $('#creditor').empty().append('<option value="">Select Creditor</option>');
            if (type !== null && subtypeId) {
                $('#creditor').prop('disabled', true);
                $.ajax({
                    type: 'POST',
                    url: 'fetch_creditors.php',
                    data: {
                        subtype_id: subtypeId,
                        type: type
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (
                            (typeof data === 'object' && data.status == 'session_expired') ||
                            (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                        ) {
                            window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                            return;
                        }
                        if (data.length > 0) {
                            $.each(data, function(i, item) {
                                let panTanLabel = "";
                                let panTanValue = "";
                                if (item.pan && item.pan.trim() !== "") {
                                    panTanLabel = "PAN : ";
                                    panTanValue = item.pan;
                                } else if (item.tan && item.tan.trim() !== "") {
                                    panTanLabel = "TAN : ";
                                    panTanValue = item.tan;
                                }
                                $('#creditor').append('<option value="' + item.id + '">' + item.name + ' (GSTIN / UIN : ' + (item.gstin || '') + (panTanValue ? ', ' + panTanLabel + panTanValue : '') + ')</option>');
                            });
                        } else {
                            $('#creditor').append('<option value="">No creditors found</option>');
                        }
                        $('#creditor').prop('disabled', false);
                    },
                    error: function() {
                        $('#creditor')
                            .empty()
                            .append('<option value="">Error fetching creditors</option>')
                            .prop('disabled', false);
                    }
                });
            } else {
                $('#creditor')
                    .empty()
                    .append('<option value="">Select a Group Type first</option>')
                    .prop('disabled', true);
            }
        });

        $('#creditor').on('change', function() {
            const subtypeId = $('#subtype').val();
            const creditorId = $(this).val();
            $('#email, #ph_num, #desig, #gst_treat, #gstin_uin, #pan, #tan, #attn, #cntry, #addrs, #city, #state, #zip_code, #phone, #accunt, #accunt_num, #bnk_name, #brnch_name, #ifsc_swift')
                .val('');
            if (creditorId) {
                $.ajax({
                    type: 'POST',
                    url: 'fetch_creditors.php',
                    data: {
                        subtypeid: subtypeId,
                        creditor_Id: creditorId
                    },
                    dataType: 'json',
                    success: function(data) {
                        if (
                            (typeof data === 'object' && data.status == 'session_expired') ||
                            (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                        ) {
                            window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                            return;
                        }
                        const item = Array.isArray(data) ? data[0] : data;
                        $('#email').val(item.email || 'Not Available');
                        $('#ph_num').val(item.phone_number || 'Not Available');
                        $('#desig').val(item.designation || 'Not Available');
                        $('#gst_treat').val(item.gst_treatment || 'Not Available');
                        $('#gstin_uin').val(item.gstin || 'Not Available');
                        $('#pan').val(item.pan || 'Not Available');
                        $('#tan').val(item.tan || 'Not Available');
                        $('#attn').val(item.attention || 'Not Available');
                        $('#cntry').val(item.country || 'Not Available');
                        $('#addrs').val(item.address || 'Not Available');
                        $('#city').val(item.city || 'Not Available');
                        $('#state').val(item.state || 'Not Available');
                        $('#zip_code').val(item.zip_code || 'Not Available');
                        $('#phone').val(item.phone || 'Not Available');
                        $('#accunt').val(item.account_type || 'Not Available');
                        $('#accunt_num').val(item.account_no || 'Not Available');
                        $('#bnk_name').val(item.bank_name || 'Not Available');
                        $('#brnch_name').val(item.branch_name || 'Not Available');
                        $('#ifsc').val(item.ifsc || 'Not Available');
                        $('#swift').val(item.swift || 'Not Available');
                    },
                    error: function() {
                        $('#creditor').html('<option value="">Error fetching creditors</option>');
                    }
                });
            }
        });
        // Disable submit button initially if no id
        if (!id) $('#submit').prop('disabled', true);
        $('#creditor').on('change', function() {
            const creditorId = $(this).val();
            if (creditorId !== '') {
                $('#submit').prop('disabled', false).removeClass('bg-dark').addClass('btn-success');
            } else {
                $('#submit').prop('disabled', true).removeClass('btn-success').addClass('bg-dark');
            }
        });
        // Validation for form submission
        $("#submit").click(function(e) {
            e.preventDefault();

            const type = <?= $type_value; ?>;
            const subtype = $("#subtype").val();
            const creditor = $("#creditor").val();
            const attmt = $("#attmt")[0].files[0];
            const old_file = $("#old_file").val();
            const msg = $("#mymsg").val();

            // === Validation ===
            if (subtype === '') {
                $('#subtype_msg').html('Please Choose Group Type');
                $("#subtype_error").show().delay(6000).fadeOut();
                $('#subtype').next('.select2-container').find('.select2-selection')
                    .css("border", "1px solid #ec1313");
                setTimeout(() => {
                    $('#subtype').next('.select2-container').find('.select2-selection')
                        .css("border", "");
                }, 6000);
                return;
            }

            if (creditor === '') {
                $('#creditor_msg').html('Please Enter Creditor');
                $("#creditor_error").show().delay(6000).fadeOut();
                $('#creditor').next('.select2-container').find('.select2-selection')
                    .css("border", "1px solid #ec1313");
                setTimeout(() => {
                    $('#creditor').next('.select2-container').find('.select2-selection')
                        .css("border", "");
                }, 6000);
                return;
            }

            if (!attmt && !old_file) {
                $('#attmt_msg').html('Please Choose Attachment');
                $("#attmt_error").show().delay(6000).fadeOut();
                $('#attmt').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return;
            }

            if (msg === '') {
                $('#mymsg_msg').html('Please Enter Message');
                $("#mymsg_error").show().delay(6000).fadeOut();
                $('#mymsg').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return;
            }
            let confirmMessage = "";
            if (id) {
                confirmMessage = (type == 1) ? 'Are you sure you want to update this creditor blacklist?' : 'Are you sure you want to update this creditor whitelist?';
            } else {
                confirmMessage = (type == 1) ? "Are you sure you want to blacklist this creditor?" : "Are you sure you want to whitelist this creditor?";
            }
            if (confirm(confirmMessage)) {
                $('#submit').prop('disabled', true);
                const formData = new FormData();
                const action = id ? 'update' : 'submit';
                formData.append('action', action);
                formData.append('type', type);
                formData.append('subtype_id', subtype);
                formData.append('creditor', creditor);
                formData.append('msg', msg);
                formData.append('created_by', "<?= $created_by; ?>");
                formData.append('created_by_name', "<?= $created_by_name; ?>");
                formData.append('attmt', attmt);
                formData.append('old_file', old_file);
                formData.append('id', id);

                fetch("<?= SITE_URL; ?>/basic/master_fin/Manage_Creditor_Blacklisting/submit_form.php", {
                        method: "POST",
                        body: formData,
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (
                            (typeof data === 'object' && data.status == 'session_expired') ||
                            (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                        ) {
                            window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                            return;
                        }
                        if (data.status === "success" || data.status === "update") {
                            $('#submit')
                                .prop('disabled', true)
                                .removeClass('btn-success')
                                .addClass('bg-dark');
                            let message = {
                                "success": ["Record Added Successfully!", "#28a745"],
                                "update": ["Record Updated Successfully!", "#007bff"]
                            };
                            swal({
                                title: "Success!",
                                text: message[data.status][0],
                                type: "success",
                                confirmButtonColor: message[data.status][1]
                            }, function() {
                                window.location.replace("my_creditor_blacklisting.php?type=<?= $type_value; ?>");
                            });
                        } else {
                            $('#submit').prop('disabled', false);
                            swal({
                                title: data.message,
                                text: data.error || "Something went wrong!",
                                type: "error",
                                confirmButtonColor: "#dc3545"
                            });
                            console.error("Error Details:", data.error || "No additional error information provided.");
                        }
                    })
                    .catch(err => {
                        console.error("Fetch Error:", err);
                        toastr.error("Failed to connect to the server.");
                        $('#submit').prop('disabled', true);
                    });
            }
        });
    });
</script>