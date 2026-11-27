<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

$sessionid = ($_SESSION['ERP_SESS_ID'] ?? 0);

$edit_id   = (int) ($_GET['id'] ?? 0);
$reqRow    = null;
$editError = '';
 
if ($edit_id > 0) {
    // editable: fresh request (status 0, stage 0) OR sent back for recheck (status 3)
    $reqQuery = mysqli_query($con, "SELECT * FROM debtor_details WHERE id = '$edit_id' AND created_by = '$sessionid' AND ((status = '0' AND stage_no = '0') OR status = '3')")
        or die(mysqli_error($con));
    $reqRow = mysqli_fetch_object($reqQuery);

    if (!$reqRow) {
        $editError = "Request #$edit_id was not found, belongs to another user, or can no longer be edited.";
        $edit_id = 0;
    }
}
$is_edit = ($reqRow !== null);

$editDebtor = $is_edit ? (int) $reqRow->debtor_id : 0;
$editType   = $is_edit ? ([1 => 'pan', 2 => 'gstin', 3 => 'both'][(int) $reqRow->change_type] ?? '') : '';

/* ------------------------------------------------------------------
   Debtor combo:
   once a request is raised for a debtor, that debtor is NOT shown again.
   It is shown again only if its request was REJECTED (status = 6).
   (the request being edited is excluded, so edit mode still works)
------------------------------------------------------------------- */
$debtorQuery = mysqli_query($con, "SELECT a.id, a.prmcontnm, a.companynm, a.group_subtype, a.workph, a.dprtmnt, a.gstin, a.pan, a.tan, b.subtypenm
    FROM fin_customers a
    INNER JOIN fin_grouping_subtype b ON a.group_subtype = b.id
    WHERE a.cust_status = 1
      AND NOT EXISTS (
            SELECT 1 FROM debtor_details d
            WHERE d.debtor_id = a.id
              AND d.status != 6
              AND d.id != '$edit_id'
      )
    ORDER BY a.id ASC") or die(mysqli_error($con));

$debtorData = [];
$debtorOptions = '';
while ($debtor = mysqli_fetch_object($debtorQuery)) {
    $debtorData[$debtor->id] = [
        'contact' => $debtor->prmcontnm,
        'company' => $debtor->companynm,
        'subtype' => $debtor->subtypenm,
        'phone'   => $debtor->workph,
        'dept'    => $debtor->dprtmnt,
        'gstin'   => $debtor->gstin,
        'pan'     => $debtor->pan,
        'tan'     => $debtor->tan,
    ];
    $debtorOptions .= '<option value="' . $debtor->id . '"' . ($debtor->id == $editDebtor ? ' selected' : '') . '>' . htmlspecialchars($debtor->prmcontnm) . '</option>';
}

// edit mode: make sure the request's own debtor is always in the combo
if ($is_edit && $editDebtor > 0 && !isset($debtorData[$editDebtor])) {
    $eq = mysqli_query($con, "SELECT a.id, a.prmcontnm, a.companynm, a.workph, a.dprtmnt, a.gstin, a.pan, a.tan, b.subtypenm
        FROM fin_customers a
        LEFT JOIN fin_grouping_subtype b ON a.group_subtype = b.id
        WHERE a.id = '$editDebtor'") or die(mysqli_error($con));
    if ($debtor = mysqli_fetch_object($eq)) {
        $debtorData[$debtor->id] = [
            'contact' => $debtor->prmcontnm,
            'company' => $debtor->companynm,
            'subtype' => $debtor->subtypenm,
            'phone'   => $debtor->workph,
            'dept'    => $debtor->dprtmnt,
            'gstin'   => $debtor->gstin,
            'pan'     => $debtor->pan,
            'tan'     => $debtor->tan,
        ];
        $debtorOptions .= '<option value="' . $debtor->id . '" selected>' . htmlspecialchars($debtor->prmcontnm) . '</option>';
    }
}
?>
<style>
    body { background: #f4f6f9; }

    #page-wrapper {
        min-height: calc(100vh - 120px);
        background: #f4f6f9;
        padding: 55px 25px 30px;
    }

    .debtor-header {
        position: relative;
        background: #dff0d8;
        border: 1px solid #d0e9c6;
        border-radius: 3px;
        padding: 12px 50px;
        margin: 0 0 20px;
        text-align: center;
    }
    .debtor-header h4 { margin: 0; font-size: 16px; font-weight: 700; color: #3c763d; }

    .debtor-header .btn-back {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: #8fb8d8;
        border: 1px solid #7aa7cb;
        color: #2a6496;
        padding: 2px 7px;
        font-size: 13px;
        line-height: 1.4;
        border-radius: 3px;
    }
    .debtor-header .btn-back:hover { background: #7aa7cb; color: #1d4f7a; }

    .debtor-details {
        padding: 20px;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .debtor-box {
        background: #f8fafc;
        border: 1px solid #dce3eb;
        border-radius: 6px;
        padding: 18px;
    }
    .debtor-box label { font-weight: 600; color: #444; margin-bottom: 6px; display: block; }

    .debtor-table { margin-bottom: 0; background: #fff; }
    .debtor-table th { font-weight: 600; white-space: nowrap; background: #f7f9fc; text-align: center; }
    .debtor-table td { vertical-align: middle !important; }

    .change-question {
        margin-top: 20px;
        padding: 12px 15px;
        background: #fff;
        border: 1px solid #dce3eb;
        border-radius: 5px;
    }
    .change-question .q-title { font-weight: 600; margin-bottom: 8px; }
    .change-question label.radio-inline { display: inline-block; font-weight: 500; margin-right: 22px; cursor: pointer; }
    .change-question input[type=radio] { margin-right: 5px; }

    .field-group { margin-top: 15px; }

    @media (max-width: 768px) {
        #page-wrapper { padding: 55px 15px 20px; }
    }
</style>

<div id="page-wrapper">
    <section class="top-sec">

        <div class="debtor-header">
            <h4><?php echo $is_edit ? 'Edit Debtor Details' : 'Add Debtor Details'; ?></h4>
            <a href="my_debtor_details.php" class="btn btn-back" title="Back to My Requests">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
        </div>

        <?php if ($editError) { ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($editError); ?></div>
        <?php } ?>

        <div class="debtor-details">
            <form id="debtor-extension-form" method="post" enctype="multipart/form-data">
                <!-- 0 = new request, >0 = edit -->
                <input type="hidden" name="request_id" value="<?php echo $edit_id; ?>">

                <div class="debtor-box">

                    <div class="row">
                        <div class="col-md-4 col-sm-6">
                            <label>Select Debtor <span class="text-danger">*</span></label>
                            <select name="debtor_id" id="debtor_id" class="form-control select2" style="width:100%;" required>
                                <option value="">--- Select Debtor ---</option>
                                <?php echo $debtorOptions; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Debtor details table -->
                    <div class="table-responsive" id="debtor-info" style="display:none; margin-top:20px;">
                        <table class="table table-bordered debtor-table text-center">
                            <thead>
                                <tr>
                                    <th>Primary Contact</th>
                                    <th>Company Name</th>
                                    <th>Sub Type</th>
                                    <th>Work Phone</th>
                                    <th>Department</th>
                                    <th>GSTIN / UIN</th>
                                    <th>PAN</th>
                                    <th>TAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="d_contact"></td>
                                    <td id="d_company"></td>
                                    <td id="d_subtype"></td>
                                    <td id="d_phone"></td>
                                    <td id="d_dept"></td>
                                    <td id="d_gstin"></td>
                                    <td id="d_pan"></td>
                                    <td id="d_tan"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="change-question" id="change-question" style="display:none;">
                        <div class="q-title">Do you want to change the PAN or GST details?</div>
                        <label class="radio-inline">
                            <input type="radio" name="change_type" value="pan" <?php echo $editType === 'pan' ? 'checked' : ''; ?>> PAN
                        </label>
                        <label class="radio-inline">
                            <input type="radio" name="change_type" value="gstin" <?php echo $editType === 'gstin' ? 'checked' : ''; ?>> GSTIN / UIN
                        </label>
                        <label class="radio-inline">
                            <input type="radio" name="change_type" value="both" <?php echo $editType === 'both' ? 'checked' : ''; ?>> Both (PAN &amp; GSTIN / UIN)
                        </label>
                    </div>

                    <!-- PAN fields -->
                    <div class="row field-group" id="pan-fields" style="display:none;">
                        <div class="col-md-4 col-sm-6">
                            <label>New PAN Number <span class="text-danger">*</span></label>
                            <input type="text" name="new_pan" id="new_pan" class="form-control" maxlength="10"
                                placeholder="e.g. ABCDE1234F" style="text-transform:uppercase;" disabled
                                value="<?php echo ($is_edit && $reqRow->pan_number) ? htmlspecialchars($reqRow->pan_number) : ''; ?>">
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <label>PAN Supporting Document <span class="text-danger">*</span></label>
                            <input type="file" name="pan_document" id="pan_document" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png" disabled
                                data-has-file="<?php echo ($is_edit && !empty($reqRow->pan_attachment)) ? '1' : '0'; ?>">
                            <?php if ($is_edit && !empty($reqRow->pan_attachment)) { ?>
                                <small>Current: <a href="<?php echo htmlspecialchars($reqRow->pan_attachment); ?>" target="_blank"><i class="fa fa-paperclip"></i> View</a>
                                    (choose a file only to replace it)</small>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- GSTIN fields -->
                    <div class="row field-group" id="gstin-fields" style="display:none;">
                        <div class="col-md-4 col-sm-6">
                            <label>New GSTIN / UIN <span class="text-danger">*</span></label>
                            <input type="text" name="new_gstin" id="new_gstin" class="form-control" maxlength="15"
                                placeholder="e.g. 21ABCDE1234F1Z5" style="text-transform:uppercase;" disabled
                                value="<?php echo ($is_edit && $reqRow->gstin_number) ? htmlspecialchars($reqRow->gstin_number) : ''; ?>">
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <label>GST Supporting Document <span class="text-danger">*</span></label>
                            <input type="file" name="gst_document" id="gst_document" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png" disabled
                                data-has-file="<?php echo ($is_edit && !empty($reqRow->gstin_attachment)) ? '1' : '0'; ?>">
                            <?php if ($is_edit && !empty($reqRow->gstin_attachment)) { ?>
                                <small>Current: <a href="<?php echo htmlspecialchars($reqRow->gstin_attachment); ?>" target="_blank"><i class="fa fa-paperclip"></i> View</a>
                                    (choose a file only to replace it)</small>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="row field-group" id="common-fields" style="display:none;">
                        <div class="col-md-6">
                            <label>Message / Reason <span class="text-danger">*</span></label>
                            <textarea name="message" id="message" class="form-control" rows="3" maxlength="1000"
                                placeholder="Enter reason for PAN/GST change" disabled><?php echo $is_edit ? htmlspecialchars($reqRow->msg) : ''; ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label>Supporting Attachment (Optional)</label>
                            <input type="file" name="attachment" id="attachment" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" disabled>
                            <?php if ($is_edit && !empty($reqRow->attachment)) { ?>
                                <small>Current: <a href="<?php echo htmlspecialchars($reqRow->attachment); ?>" target="_blank"><i class="fa fa-paperclip"></i> View</a>
                                    (choose a file only to replace it)</small>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="field-group" id="submit-wrap" style="display:none;">
                        <button type="submit" class="btn btn-success">
                            <?php echo $is_edit ? 'Update Request' : 'Submit Request'; ?>
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </section>
</div>

<script>
var debtorData = <?php echo json_encode($debtorData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_PARTIAL_OUTPUT_ON_ERROR); ?>;
var editDebtor = <?php echo (int) $editDebtor; ?>;
var editType   = '<?php echo $editType; ?>';

(function init() {
    if (!window.jQuery) { return setTimeout(init, 100); }

    jQuery(function ($) {

        function toggleGroup($group, show) {
            $group.toggle(show);
            $group.find('input, textarea').prop('disabled', !show);
            $group.find('input[type=text], input[type=file]').each(function () {
                var optional = ($(this).attr('name') === 'attachment');
                var hasFile  = ($(this).attr('data-has-file') === '1');   // edit: old file exists -> not required
                $(this).prop('required', show && !optional && !hasFile);
            });
        }

        function updateFields() {
            var type = $('input[name="change_type"]:checked').val();

            toggleGroup($('#pan-fields'),   type === 'pan'   || type === 'both');
            toggleGroup($('#gstin-fields'), type === 'gstin' || type === 'both');

            var hasType = !!type;
            toggleGroup($('#common-fields'), hasType);
            $('#message').prop('required', hasType);
            $('#submit-wrap').toggle(hasType);
        }

        // Debtor select
        $(document).on('change select2:select', '#debtor_id', function () {
            var d = debtorData[$('#debtor_id').val()];

            if (!d) {
                $('#debtor-info, #change-question').hide();
                $('input[name="change_type"]').prop('checked', false);
                updateFields();
                return;
            }

            $('#d_contact').text(d.contact);
            $('#d_company').text(d.company);
            $('#d_subtype').text(d.subtype);
            $('#d_phone').text(d.phone);
            $('#d_dept').text(d.dept);
            $('#d_gstin').text(d.gstin);
            $('#d_pan').text(d.pan);
            $('#d_tan').text(d.tan);

            $('#debtor-info').show();
            $('#change-question').show();
        });

        $(document).on('change', 'input[name="change_type"]', updateFields);

        $('#debtor-extension-form').on('submit', function (e) {
            e.preventDefault();

            if (!$('#debtor_id').val()) { alert('Please select a debtor.'); return; }

            var type = $('input[name="change_type"]:checked').val();
            if (!type) { alert('Please select PAN, GSTIN / UIN or Both.'); return; }

            if ($.trim($('#message').val()) === '') { alert('Message / Reason is mandatory.'); $('#message').focus(); return; }

            if ((type === 'pan' || type === 'both') && !/^[A-Za-z]{5}[0-9]{4}[A-Za-z]$/.test($.trim($('#new_pan').val()))) {
                alert('Enter a valid PAN (e.g. ABCDE1234F).'); $('#new_pan').focus(); return;
            }
            if ((type === 'gstin' || type === 'both') && !/^[0-9]{2}[A-Za-z]{5}[0-9]{4}[A-Za-z][0-9A-Za-z]Z[0-9A-Za-z]$/.test($.trim($('#new_gstin').val()))) {
                alert('Enter a valid GSTIN / UIN (15 characters).'); $('#new_gstin').focus(); return;
            }

            var $btn = $(this).find('button[type=submit]').prop('disabled', true);

            $.ajax({
                url: 'debtor_details_ajax.php',
                type: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (r) {
                    if (r.status === 'success') {
                        allActivity(r.sts_dtls, r.request_id, function () {
                            window.location.href = 'my_debtor_details.php';
                        });
                    } else {
                        alert(r.message);
                        $btn.prop('disabled', false);
                    }
                },
                error: function () {
                    alert('Server error. Please try again.');
                    $btn.prop('disabled', false);
                }
            });
        });

        // edit mode: select + radio are already set by PHP, just show the sections
        function fillEdit() {
            if (!editDebtor) { return; }
            $('#debtor_id').val(String(editDebtor)).trigger('change');
            if (editType) {
                $('input[name="change_type"][value="' + editType + '"]').prop('checked', true);
            }
            updateFields();
        }
        fillEdit();
        setTimeout(fillEdit, 300);   // again after select2 from the footer is ready
    });
})();
</script>
<script type="text/javascript">
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";

    function allActivity(action, request_id, done) {
        $.ajax({
            url: '<?= SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
            method: 'POST',
            data: {
                module: "Finance",
                sub_module: "Amendment",
                sub_sub_module: "Debtor Details",
                sub_sub_module2: "Debtor Details Form",
                sts_dtls: action,
                module_dtls: "master_fin/customer/debtor_details/approve_debtor_details.php?type=pending&request_id=" + request_id,
                ip_address: ip_address,
                sessionid: sessionid
            },
            success: function (r) { console.log('All Activity logged:', r); },
            error: function (xhr, s, e) { console.error('All Activity AJAX error:', e); },
            complete: function () { if (typeof done === 'function') done(); }
        });
    }
</script>

<?php require_once('../../../new_footer.php'); ?>