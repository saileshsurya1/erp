<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";
include('../../../workflownotif.php');
date_default_timezone_set("Asia/Kolkata");

$id       = isset($_GET['id']) ? intval($_GET['id']) : 0;
$editMode = ($id > 0);

$module          = "Finance";
$sub_module      = "Credit Limit";
$sub_sub_module  = "Transport Credit Limit";
$sub_sub_module2 = "";
$sessionid       = $_SESSION['ERP_SESS_ID'];

$transport_id  = $transport_name = $from_Dt = $exp_dt = '';
$org_id        = $project_id = $subproject_id = '';
$req_amount    = $msg = $unique_id = '';
$req_by_id     = $sessionid;
$createdby     = '';
$created_on    = '';

if ($editMode) {
    $stmt = mysqli_prepare($con, "SELECT x.*, e.transport_name, y.fullname
                                  FROM fin_transport_credit_lmt x  
                                  INNER JOIN prj_transport e ON e.id = x.transport_id                 
                                  INNER JOIN mstr_emp y ON x.created_by = y.id                      
                                  WHERE x.id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $fetch  = mysqli_fetch_object($result);

    if ($fetch) {
        $transport_id   = !empty($fetch->transport_id)          ? $fetch->transport_id          : '';
        $transport_name = !empty($fetch->transport_name)        ? $fetch->transport_name        : '';
        $from_Dt        = ($fetch->fromdt && $fetch->fromdt != '0000-00-00') ? date('Y-m-d', strtotime($fetch->fromdt)) : '';
        $exp_dt         = ($fetch->exp_dt && $fetch->exp_dt != '0000-00-00') ? date('Y-m-d', strtotime($fetch->exp_dt)) : '';
        $org_id         = !empty($fetch->org_id)                ? $fetch->org_id                : '';
        $project_id     = !empty($fetch->prj_id)                ? $fetch->prj_id                : '';
        $subproject_id  = !empty($fetch->sub_prj_id)            ? $fetch->sub_prj_id            : '';
        $req_amount     = !empty($fetch->trnsprt_crdt_lmt_amnt) ? $fetch->trnsprt_crdt_lmt_amnt : '';
        $msg            = !empty($fetch->msg)                   ? $fetch->msg                   : '';
        $unique_id      = !empty($fetch->unique_id)             ? $fetch->unique_id             : '';
        $req_by_id      = !empty($fetch->created_by)            ? $fetch->created_by            : $sessionid;
        $createdby      = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
        $created_on     = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '';
    }
}

/* ═══════════════════════════════════
   POST HANDLER — traditional submit
   (no AJAX on edit, per requirement)
════════════════════════════════════ */
if ($editMode && isset($_POST['sbmt'])) {

    /* ================= OWNERSHIP CHECK ================= */
    // Only the original creator can edit their own record
    if ((int)$req_by_id !== (int)$sessionid) {
        $db_error = "You are not authorized to edit this record. Only the original creator can make changes.";
    } else {

        /* ================= INPUT ================= */
        $upd_transport = isset($_POST['trns_crdt_lmt_reqfor']) ? (int)$_POST['trns_crdt_lmt_reqfor'] : 0;
        $upd_from      = mysqli_real_escape_string($con, $_POST['from_date']  ?? '');
        $upd_exp       = mysqli_real_escape_string($con, $_POST['exp_date']   ?? '');
        $upd_amount    = isset($_POST['reqAmnt'])   ? (float)$_POST['reqAmnt'] : 0;
        $upd_msg       = mysqli_real_escape_string($con, $_POST['message']    ?? '');
        $upd_org       = isset($_POST['org_id'])    ? (int)$_POST['org_id']   : 0;
        $upd_prj       = isset($_POST['prj_id'])    ? (int)$_POST['prj_id']   : 0;
        $upd_subprj    = isset($_POST['subprj_id']) ? (int)$_POST['subprj_id']: 0;
        $updated_on    = date('Y-m-d H:i:s');
        $ip_address    = $_SERVER['REMOTE_ADDR'];

        $remark      = "Request Updated";
        $histry_msg  = "Transport Credit Limit Updated Successfully";
        $stat        = 0;
        $stage_no    = 0;

        /* ================= TRANSACTION START ================= */
        mysqli_begin_transaction($con);

        try {

            /* ── 1. UPDATE MAIN RECORD ── */
            $sql = "UPDATE fin_transport_credit_lmt SET
                        transport_id          = '$upd_transport',
                        fromdt                = '$upd_from',
                        exp_dt                = '$upd_exp',
                        trnsprt_crdt_lmt_amnt = '$upd_amount',
                        msg                   = '$upd_msg',
                        approve_status        = '$stat',
                        stage_no              = '$stage_no'
                    WHERE id = '$id'";

            $run = mysqli_query($con, $sql);

            if (!$run) {
                throw new Exception('Update failed: ' . mysqli_error($con));
            }

            /* ── 2. WORKFLOW ── */
            $page_url        = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending";
            $menuid          = getMenuById($con, $page_url);
            $empid           = $sessionid;
            $deptid          = getdeptid($con, $empid);
            $project_id      = $upd_prj;
            $subproj_id      = $upd_subprj;
            $organization_id = $upd_org;
            $request_amount  = $upd_amount;
            $table           = "fin_transport_credit_lmt_histry";
            $fieldname       = "trnsprt_crdt_lmt_id";
            $refid           = $id;
            $refcolmn        = "aprv_status";
            $hstg_nm         = "stage_no";
            $dtlsapprovercol = "approve_by";
            $group_id        = 1;
            $group_id_nm     = "group_id";

            $employeeid = getapprover(
                $con, $menuid, $stage_no, $stat,
                $project_id, $subproj_id, $deptid,
                $request_amount, $empid,
                $table, $fieldname, $refid, $refcolmn,
                $hstg_nm, $dtlsapprovercol,
                $organization_id, $group_id_nm, $group_id
            );
            $expnmsg_sql=  "UPDATE fin_transport_credit_lmt_histry SET aprv_status ='94'  WHERE trnsprt_crdt_lmt_id = '".$id."'";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            /* ── 3. HISTORY INSERT ── */
            $histry = mysqli_query($con,
                "INSERT INTO fin_transport_credit_lmt_histry
                    (`trnsprt_crdt_lmt_id`, `message`, `remark`, `stage_no`,
                     `aprv_status`, `group_id`, `ip_address`, `approve_by`, `created_on`)
                 VALUES
                    ('$id', '$histry_msg', '$remark', '$stage_no',
                     '$stat', '1', '$ip_address', '$empid', '$updated_on')"
            );

            if (!$histry) {
                throw new Exception('History insert failed: ' . mysqli_error($con));
            }

            /* ── 4. NOTIFICATION ── */
            $notificationmsg = "Transport Credit Limit Updated By "
                             . $_SESSION['ERP_SESS_FULLNAME']
                             . " is Waiting for 1st Stage Approval on your side.";

            saveNotice(
                $con, $id, "Transport Credit Limit", '',
                "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending",
                '', $notificationmsg, $employeeid, $sessionid, $updated_on
            );

            /* ── 5. ACTIVITY LOG ── */
            $sts_dtls    = "Updated";
            $module_dtls = "finance/CreditLimit/TransportCrL/transport_crdt_lmt_view.php?id=" . $id;

            storeAllActivity(
                $con, $module, $sub_module,
                $module_dtls, $sts_dtls,
                $ip_address, $sessionid,
                $sub_sub_module, $sub_sub_module2
            );

            /* ── 6. COMMIT ── */
            mysqli_commit($con);
            ?>
<script>
    window.location.href = "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/TransportCrl/TransportCrList.php?page_type=mylist";
</script>
<?php
        } catch (Exception $e) {
            mysqli_rollback($con);
            $db_error = $e->getMessage();
        }

    } // end ownership check
}
?>

<title>Transport Credit Limit : Suryam Group</title>

<style>
    #page-wrapper {
        padding: 40px 15px 0px 15px;
    }

    .required-label::after {
        content: " *";
        color: red;
        font-weight: bold;
    }

    .divFildPCl {
        padding-bottom: 10px;
    }

    .form-header {
        position: relative;
        padding: 12px;
        border-radius: 0.375rem;
        background: linear-gradient(90deg, #e8f5e9 0%, #d0f0d0 100%);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .back-btn {
        position: absolute;
        top: 50%;
        right: 1rem;
        transform: translateY(-50%);
        color: #007bff;
        text-decoration: none;
        z-index: 10;
    }

    .form-header-title {
        font-weight: bold;
        font-size: 20px;
        color: #155724;
        letter-spacing: 0.5px;
    }

    .is-invalid {
        border: 1.5px solid #dc3545 !important;
        background-color: #f8d7da !important;
    }

    .select2-container--default .select2-selection--single.is-invalid {
        border: 1.5px solid #dc3545 !important;
        background-color: #f8d7da !important;
    }

    /* ── Inline field error text ── */
    .field-error {
        color: #dc3545;
        font-size: 11px;
        margin-top: 3px;
        display: none;
        /* hidden by default; JS shows on fail */
    }

    .amount-words {
        font-size: 11px;
        color: #0d6efd;
        font-weight: 600;
        margin-top: 3px;
        min-height: 16px;
    }
</style>


<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12">

                <section class="top-sec mb-4">
                    <div class="col-lg-12 p-0 mt-0">
                        <div class="form-header text-center">
                            <h4 class="form-header-title mb-0">
                                <?php echo $editMode ? 'Update' : 'Add'; ?> Transport Credit Limit
                            </h4>
                            <a href="javascript:history.go(-1)" aria-label="Go back" class="back-btn">
                                <i class="fa-lg fa-duotone fa-square-left fa-2x"></i>
                            </a>

                        </div>
                    </div>
                </section>

                <div class="panel panel-default">
                    <div class="panel-body">
                        <?php if (!empty($db_error)): ?>
                            <div class="alert alert-danger text-center" style="margin-top: 50px;">
                                <i class="fa fa-exclamation-triangle mr-2"></i>
                                <?php echo htmlspecialchars($db_error); ?>
                            </div>
                        <?php endif; ?>
                        <div class="col-lg-12 mt-2">

                            <!--
                ACTION points to self (?id=X) so the POST handler
                at the top of this file handles the UPDATE.
              -->
                            <form name="trns_crdt_lmt_Form"
                                method="POST"
                                enctype="multipart/form-data"
                                id="trns_crdt_lmt_Form"
                                action="?id=<?php echo $id; ?>">

                                <div class="row">

                                    <!-- Transporter Name -->
                                    <div class="col-lg-3 col-sm-6 divFildPCl">
                                        <label class="required-label">Transporter Name</label>
                                        <select class="form-control select2"
                                            name="trns_crdt_lmt_reqfor"
                                            id="trns_crdt_lmt_reqfor">
                                            <option value="">--- Select ---</option>
                                            <?php
                                            $sql = "SELECT DISTINCT id, transport_name FROM prj_transport
                                WHERE status = '1' AND unique_id != ''
                                ORDER BY transport_name ASC";
                                            $res = mysqli_query($con, $sql);
                                            while ($row = mysqli_fetch_assoc($res)) {
                                                $sel = ($row['id'] == $transport_id) ? 'selected' : '';
                                                echo '<option value="' . htmlspecialchars($row['id']) . '" ' . $sel . '>'
                                                    . htmlspecialchars($row['transport_name'])
                                                    . '</option>';
                                            }
                                            ?>
                                        </select>
                                        <!-- Inline error — sits directly after select, siblings() finds it -->
                                        <div class="field-error" id="err_transporter">Transporter Name is required.</div>
                                    </div>

                                    <!-- From Date -->
                                    <div class="col-lg-3 col-sm-6 divFildPCl">
                                        <label class="required-label">From Date</label>
                                        <input type="date" class="form-control" id="from_date" name="from_date"
                                            value="<?php echo htmlspecialchars($from_Dt); ?>"
                                            onkeydown="return false">
                                        <div class="field-error" id="err_from_date">From Date is required.</div>
                                    </div>

                                    <!-- Expiry Date -->
                                    <div class="col-lg-3 col-sm-6 divFildPCl">
                                        <label class="required-label">Expiry Date</label>
                                        <input type="date" class="form-control" id="exp_date" name="exp_date"
                                            value="<?php echo htmlspecialchars($exp_dt); ?>"
                                            <?php echo !empty($from_Dt) ? 'min="' . htmlspecialchars($from_Dt) . '"' : ''; ?>
                                            onkeydown="return false">
                                        <div class="field-error" id="err_exp_date">Expiry Date is required.</div>
                                        <div class="field-error" id="err_exp_date_logic">Expiry Date must be after From Date.</div>
                                    </div>

                                    <!-- Request Amount -->
                                    <div class="col-lg-3 col-sm-6 divFildPCl">
                                        <label class="required-label">Request Amount (₹)</label>
                                        <input type="text" inputmode="decimal" class="form-control"
                                            id="reqAmnt" name="reqAmnt"
                                            value="<?php echo htmlspecialchars($req_amount); ?>"
                                            placeholder="0.00" autocomplete="off">
                                        <div class="amount-words" id="amountWords"></div>
                                        <div class="field-error" id="err_amount">Request Amount is required.</div>
                                        <div class="field-error" id="err_amount_zero">Amount must be greater than 0.</div>
                                    </div>

                                    <!-- Message -->
                                    <div class="col-lg-6 col-sm-6 divFildPCl">
                                        <label class="required-label">Message</label>
                                        <!--
                      ✅ FIX: textarea MUST be inside its own wrapper div
                         so the field-error div is a true sibling and
                         .siblings('.field-error') reliably finds it.
                    -->
                                        <div id="msg_wrapper">
                                            <textarea class="form-control" id="msg" name="message"
                                                rows="3"><?php echo htmlspecialchars($msg); ?></textarea>
                                            <div class="field-error" id="err_msg">Message is required.</div>
                                        </div>
                                    </div>

                                    <!-- Hidden Fields -->
                                    <input type="hidden" id="org_id" name="org_id" value="<?php echo htmlspecialchars($org_id); ?>">
                                    <input type="hidden" id="prj_id" name="prj_id" value="<?php echo htmlspecialchars($project_id); ?>">
                                    <input type="hidden" id="sub_id" name="subprj_id" value="<?php echo htmlspecialchars($subproject_id); ?>">
                                    <input type="hidden" id="unique_id" name="unique_id" value="<?php echo htmlspecialchars($unique_id); ?>">
                                    <input type="hidden" name="request_by" id="request_by" value="<?php echo htmlspecialchars($req_by_id); ?>">
                                    <input type="hidden" name="request_date" id="request_date" value="<?php echo date('Y-m-d'); ?>">
                                    <!-- ✅ sbmt flag — POST handler checks isset($_POST['sbmt']) -->
                                    <input type="hidden" name="sbmt" value="1">

                                    <!-- Submit Button -->
                                    <div class="col-lg-6 col-sm-6 text-right" style="margin-top: 30px;">
                                        <button type="button" id="paysbmt" class="btn btn-success mr-2">
                                            <?php echo $editMode ? 'UPDATE' : 'SUBMIT'; ?>
                                        </button>
                                    </div>

                                </div>
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

<?php require_once('../../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- ══════════════════════════════════════════
     SELECT2 INIT
═════════════════════════════════════════════ -->
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%'
        });
    });
</script>

<!-- ══════════════════════════════════════════
     AMOUNT — decimal filter + words display
═════════════════════════════════════════════ -->
<script>
    $(document).ready(function() {

        function updateAmountWords(val) {
            let n = parseFloat(val);
            if (!isNaN(n) && n > 0) {
                $('#amountWords').text('₹ ' + n.toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }));
            } else {
                $('#amountWords').text('');
            }
        }

        // Pre-fill on page load (edit mode)
        updateAmountWords($('#reqAmnt').val());

        $('#reqAmnt').on('input', function() {
            let val = this.value.replace(/[^0-9.]/g, '');
            let parts = val.split('.');
            if (parts.length > 2) {
                val = parts[0] + '.' + parts.slice(1).join('');
            }
            if (parts[1] !== undefined && parts[1].length > 2) {
                val = parts[0] + '.' + parts[1].substring(0, 2);
            }
            this.value = val;
            updateAmountWords(val);
        });

    });
</script>

<!-- ══════════════════════════════════════════
     DATE CHAINING
     From Date change → update Expiry min
═════════════════════════════════════════════ -->
<script>
    $(document).ready(function() {

        // Set initial min on expiry from loaded from_date
        let existingFrom = $('#from_date').val();
        if (existingFrom) $('#exp_date').attr('min', existingFrom);

        $('#from_date').on('change', function() {
            let fromDate = $(this).val();
            $('#exp_date').attr('min', fromDate);
            $('#exp_date').val('');
            $('#exp_date').removeClass('is-invalid');
            $('#err_exp_date, #err_exp_date_logic').hide();
        });

        // Auto-fill org/prj/subprj if empty (covers add mode; edit mode fields are pre-filled)
        let request_by = $('#request_by').val();
        if (request_by) {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/TransportCrl/check_duplicate_credit_limit.php",
                type: "POST",
                data: {
                    request_by: request_by
                },
                dataType: "json",
                success: function(response) {
                    if (response) {
                        if (!$('#org_id').val()) $('#org_id').val(response.org_nm);
                        if (!$('#prj_id').val()) $('#prj_id').val(response.prj_id);
                        if (!$('#sub_id').val()) $('#sub_id').val(response.subprj_id);
                    }
                }
            });
        }

    });
</script>

<!-- ══════════════════════════════════════════
     CLEAR ERRORS on user interaction
     ✅ FIX: use a dedicated per-field clear
        so unrelated fields don't interfere.
═════════════════════════════════════════════ -->
<script>
    // Clear invalid state when user interacts with any field
    $(document).on('input change', '#trns_crdt_lmt_reqfor, #from_date, #exp_date, #reqAmnt', function() {
        $(this).removeClass('is-invalid');
        $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
        $(this).siblings('.field-error').hide();
    });

    // Textarea handled separately — find error inside its wrapper
    $(document).on('input', '#msg', function() {
        $(this).removeClass('is-invalid');
        // ✅ Look inside wrapper, not siblings of the col-div
        $('#err_msg').hide();
    });

    // Select2 custom event
    $(document).on('select2:select', '#trns_crdt_lmt_reqfor', function() {
        $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
        $('#err_transporter').hide();
    });
</script>

<!-- ══════════════════════════════════════════
     VALIDATION
═════════════════════════════════════════════ -->
<script>
    function validateTransportCreditForm() {

        let isValid = true;
        $('.is-invalid').removeClass('is-invalid');

        function invalidate(el) {
            if (el.hasClass('select2')) {
                el.next('.select2-container')
                    .find('.select2-selection')
                    .addClass('is-invalid');
            } else {
                el.addClass('is-invalid');
            }
            isValid = false;
        }

        let transporter = $('#trns_crdt_lmt_reqfor').val();
        let fromDate = $('#from_date').val();
        let expDate = $('#exp_date').val();
        let reqAmount = parseFloat($('#reqAmnt').val());
        let msg = $('#msg').val();

        /* REQUIRED CHECK */
        if (!transporter) invalidate($('#trns_crdt_lmt_reqfor'));
        if (!fromDate) invalidate($('#from_date'));
        if (!expDate) invalidate($('#exp_date'));
        if (!$('textarea[name="message"]').val()) invalidate($('textarea[name="message"]'));
        if (isNaN(reqAmount) || reqAmount === '') invalidate($('#reqAmnt'));

        if (!isValid) {
            Swal.fire('Validation Error', 'Please fill all required fields.', 'warning');
            return false;
        }

        /* DATE VALIDATION */

        let today = new Date();
        today.setHours(0, 0, 0, 0);
        let from = new Date(fromDate);

        // From date cannot be before today
        if (from < today) {
            invalidate($('#from_date'));
            Swal.fire('Invalid Date', 'From Date cannot be before today.', 'warning');
            return false;
        }

        // Expiry must be greater than From date
        if (expDate <= fromDate) {
            invalidate($('#exp_date'));
            Swal.fire('Invalid Date', 'Expiry Date must be greater than From Date.', 'warning');
            return false;
        }

        /* AMOUNT VALIDATION */

        if (!isNaN(reqAmount) && reqAmount <= 0) {
            invalidate($('#reqAmnt'));
            Swal.fire('Invalid Amount', 'Request amount must be greater than zero.', 'warning');
            return false;
        }

        return true;
    }
</script>

<!-- ══════════════════════════════════════════
     SUBMIT — NO AJAX on edit (direct submit)
═════════════════════════════════════════════ -->
<script>
    $(document).ready(function() {

        $('#paysbmt').on('click', function(e) {
            e.preventDefault();

            // Step 1: validate
            if (!validateTransportCreditForm()) return;

            // Step 2: SweetAlert confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to <?php echo $editMode ? "update" : "submit"; ?> this Transport Credit Limit?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<?php echo $editMode ? "Yes, Update" : "Yes, Submit"; ?>',
                cancelButtonText: 'No, Go Back',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // ✅ Direct traditional form submit — no AJAX
                    $('#trns_crdt_lmt_Form')[0].submit();
                }
            });

        });

    });
</script>