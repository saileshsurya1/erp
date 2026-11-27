<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

$sessionid = ($_SESSION['ERP_SESS_ID'] ?? 0);

/* ------------------------------------------------------------------
   EDIT MODE: ?id=<debtor_bank_details.id> loads the request raised by
   the logged-in user that is still pending at stage 0.
   ------------------------------------------------------------------ */
$edit_id = (int) ($_GET['id'] ?? 0);
$edit = null;
if ($edit_id > 0) {
    $er = mysqli_query($con, "SELECT * FROM debtor_bank_details WHERE id = '$edit_id' AND created_by = '$sessionid' AND ((status = '0' AND stage_no = '0') OR status = '3')") or die(mysqli_error($con));

   
    $edit = mysqli_fetch_assoc($er);
}

/* ------------------------------------------------------------------
   Debtor combo: active customers (fin_customers) that have bank details
   in fin_beneficiary_accuntdtls (from_where = 7 -> Customer).
   fin_beneficiary_accuntdtls.beneficiary_nm = fin_customers.id
   ------------------------------------------------------------------ */
$subtypes = [];
$sr = mysqli_query($con, "SELECT id, subtypenm FROM fin_grouping_subtype ORDER BY subtypenm ASC") or die(mysqli_error($con));
while ($s = mysqli_fetch_object($sr)) {
    $subtypes[$s->id] = $s->subtypenm;
}

$debtorQuery = mysqli_query($con, "SELECT a.id, a.prmcontnm
    FROM fin_customers a
    INNER JOIN fin_beneficiary_accuntdtls b ON b.beneficiary_nm = a.id
    WHERE a.cust_status = 1 AND b.from_where = 7 AND b.entry_stats = '1'
    GROUP BY a.id, a.prmcontnm
    ORDER BY a.prmcontnm ASC") or die(mysqli_error($con));

$debtorOptions = '';
while ($debtor = mysqli_fetch_object($debtorQuery)) {
    $debtorOptions .= '<option value="' . $debtor->id . '">' . htmlspecialchars($debtor->prmcontnm) . '</option>';
}

// all existing bank accounts of customers, grouped by customer id (primary account first)
$bankData = [];
$bq = mysqli_query($con, "SELECT id, subtype, beneficiary_nm, accunt_type, account_no, banknm, branchnam, domtic_ifsc,
        swift_code, bnkdtls_attch, bhimscrnshot_attch, chqbook_attch, primry_ac_stus FROM fin_beneficiary_accuntdtls
    WHERE from_where = 7 AND entry_stats = '1' ORDER BY primry_ac_stus DESC, id ASC") or die(mysqli_error($con));
while ($b = mysqli_fetch_assoc($bq)) {
    $bankData[$b['beneficiary_nm']][] = $b;
}
?>
<style>
    body {
        background: #f4f6f9;
    }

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

    .debtor-header h4 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #3c763d;
    }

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

    .debtor-header .btn-back:hover {
        background: #7aa7cb;
        color: #1d4f7a;
    }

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

    .debtor-box label {
        font-weight: 600;
        color: #444;
        margin-bottom: 6px;
        display: block;
    }

    .sec-title {
        font-weight: 700;
        color: #3c763d;
        border-bottom: 1px solid #dce3eb;
        padding-bottom: 6px;
        margin: 22px 0 12px;
    }

    .hint {
        font-size: 12px;
        color: #777;
        font-weight: 400;
    }

    .bank-card {
        background: #fff;
        border: 1px solid #dce3eb;
        border-radius: 5px;
        padding: 14px;
        margin-bottom: 15px;
    }

    .bank-card .card-title {
        font-weight: 700;
        margin-bottom: 10px;
    }

    .bank-card .col-md-4 {
        margin-bottom: 12px;
    }

    @media (max-width: 768px) {
        #page-wrapper {
            padding: 55px 15px 20px;
        }
    }
</style>

<div id="page-wrapper">
    <section class="top-sec">

        <div class="debtor-header">
            <h4>Debtor Bank Details Change Request</h4>
            <a href="my_debtor_bank_details.php" class="btn btn-back" title="Back to My Requests">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
        </div>

        <div class="debtor-details">
            <form id="debtor-bank-form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="edit_id" value="<?php echo (int) $edit_id; ?>">
                <div class="debtor-box">
                    <div class="row">
                        <div class="col-md-4 col-sm-6">
                            <label>Debtor Name <span class="text-danger">*</span></label>
                            <select name="debtor_id" id="debtor_id" class="form-control select2" style="width:100%;"
                                required>
                                <option value="">--- Select Debtor ---</option>
                                <?php echo $debtorOptions; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Existing bank details of the selected customer (editable) -->
                    <div id="bank-section" style="display:none;">
                        <div class="sec-title">Bank Details </div>
                        <div id="bank-list"></div>

                        <div class="sec-title">Request Message &amp; Attachment</div>
                        <div class="row">
                            <div class="col-md-6">
                                <label>Message / Reason <span class="text-danger">*</span></label>
                                <textarea name="message" id="message" class="form-control" rows="3" maxlength="1000"
                                    placeholder="Enter reason for bank details change"></textarea>
                            </div>
                            <div class="col-md-4">
                                <label>Supporting Document (Optional)</label>
                                <input type="file" name="attachment" class="form-control"
                                    accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
                            </div>
                        </div>
                        <div style="margin-top:15px;"><button type="submit" class="btn btn-success">Submit
                                Request</button></div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<script>
    var bankData = <?php echo json_encode($bankData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_PARTIAL_OUTPUT_ON_ERROR); ?>;
    var subtypes = <?php echo json_encode($subtypes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    var editReq = <?php echo json_encode($edit, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

    (function init() {
        if (!window.jQuery) { return setTimeout(init, 100); }
        jQuery(function ($) {

            function esc(v) { return $('<div>').text(v == null ? '' : v).html().replace(/"/g, '&quot;'); }

            function textField(i, name, label, val, extra) {
                return '<div class="col-md-4 col-sm-6"><label>' + label + '</label>' +
                    '<input type="text" class="form-control" name="bank[' + i + '][' + name + ']" value="' + esc(val) + '" ' + (extra || '') + '></div>';
            }

            function fileField(i, name, label, path) {
                var cur = path ? '<small>Current: <a href="' + encodeURI(path) + '" target="_blank"><i class="fa fa-paperclip"></i> View</a> (choose a file only to replace it)</small>' : '';
                return '<div class="col-md-4 col-sm-6"><label>' + label + '</label>' +
                    '<input type="file" class="form-control" name="' + name + '_' + i + '" accept=".pdf,.jpg,.jpeg,.png">' + cur + '</div>';
            }

            function renderCard(b, i) {
                var opts = '<option value="">--- Select ---</option>';
                $.each(subtypes, function (id, nm) {
                    opts += '<option value="' + id + '"' + (String(id) === String(b.subtype) ? ' selected' : '') + '>' + esc(nm) + '</option>';
                });
                return '<div class="bank-card"><div class="card-title">Account ' + (i + 1) + (b.primry_ac_stus == '1' ? ' (Primary)' : '') + '</div>' +
                    '<input type="hidden" name="bank[' + i + '][id]" value="' + b.id + '">' +
                    '<div class="row">' +
                    '<div class="col-md-4 col-sm-6"><label>Beneficiary Sub-type</label><select class="form-control" name="bank[' + i + '][subtype]">' + opts + '</select></div>' +
                    textField(i, 'accunt_type', 'Account Type', b.accunt_type) +
                    textField(i, 'account_no', 'Account Number', b.account_no, 'maxlength="20"') +
                    textField(i, 'banknm', 'Bank Name', b.banknm) +
                    textField(i, 'branchnam', 'Branch Name', b.branchnam) +
                    textField(i, 'domtic_ifsc', 'Domestic IFSC Code', b.domtic_ifsc, 'maxlength="11" style="text-transform:uppercase;"') +
                    textField(i, 'swift_code', 'Swift Code', b.swift_code) +
                    fileField(i, 'bnkdtls_attch', 'Bank Details Attachment', b.bnkdtls_attch) +
                    '</div></div>';
            }

            // choose debtor -> load that customer's bank details, editable
            $(document).on('change select2:select', '#debtor_id', function () {
                var list = bankData[$('#debtor_id').val()];
                if (!list || !list.length) { $('#bank-section').hide(); $('#bank-list').empty(); return; }
                var html = '';
                $.each(list, function (i, b) { html += renderCard(b, i); });
                $('#bank-list').html(html);
                $('#bank-section').show();
            });

            $('#debtor-bank-form').on('submit', function (e) {
                e.preventDefault();
                if (!$('#debtor_id').val()) { alert('Please select a debtor.'); return; }
                if ($.trim($('#message').val()) === '') { alert('Message / Reason is mandatory.'); $('#message').focus(); return; }

                var $btn = $(this).find('button[type=submit]').prop('disabled', true);
                $.ajax({
                    url: 'debtor_details_bank_ajax.php', type: 'POST', data: new FormData(this),
                    processData: false, contentType: false, dataType: 'json',
                    success: function (r) {
                        if (r.status === 'success') { allActivity(r.sts_dtls, r.request_id, function () { window.location.href = 'my_debtor_bank_details.php'; }); }
                        else { alert(r.message); $btn.prop('disabled', false); }
                    },
                    error: function () { alert('Server error. Please try again.'); $btn.prop('disabled', false); }
                });
            });

            // EDIT MODE (?id=...): pre-select debtor, show the requested values and message
            if (editReq) { $.each(bankData[editReq.debtor_id] || [], function (i, b) { if (b.account_no == editReq.old_account_no) { $.extend(b, { accunt_type: editReq.new_accunt_type, account_no: editReq.new_account_no, banknm: editReq.new_banknm, branchnam: editReq.new_branchnam, domtic_ifsc: editReq.new_domtic_ifsc, swift_code: editReq.new_swift_code, bnkdtls_attch: editReq.new_bnkdtls_attch }); bankData[editReq.debtor_id] = [b]; } }); $('#debtor_id').val(editReq.debtor_id).trigger('change'); $('#message').val(editReq.msg); }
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
                sub_sub_module: "Debtor Bank Details",
                sub_sub_module2: "Debtor Bank Details Form",
                sts_dtls: action,
                module_dtls: "master_fin/customer/debtor_bank_details/approve_debtor_bank_details.php&request_id=" + request_id,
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