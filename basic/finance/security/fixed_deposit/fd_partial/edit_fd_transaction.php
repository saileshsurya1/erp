<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');
require_once '../../../../new_header.php';

$trx_id = intval($_GET['id'] ?? 0);
$sessionid = intval($_SESSION['ERP_SESS_ID']);
$trx_query = mysqli_query($con, "SELECT t.*, f.fd_no AS parent_fd_no, f.fd_amt, f.remaingfd_amt, f.orgnist, f.prj_id AS parent_prj_id, f.sprj_id AS parent_sprj_id, o.organisation 
    FROM fin_fd_transactions t 
    INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id 
    LEFT JOIN prj_organisation o ON o.id = f.orgnist 
    WHERE t.id = '$trx_id' AND t.created_by = '$sessionid' AND t.status IN ('0', '3')");
$trx = $trx_query ? mysqli_fetch_object($trx_query) : null;
if (!$trx) {
    echo '<div class="container mt-4"><div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Transaction not found or it is no longer editable (only pending or recheck requests can be edited).</div></div>';
    require_once('../../../../new_footer.php');
    exit;
}

// sailesh start 25-09-2026
$tot_approved_deductions = 0;
$tot_interest_to_bal = 0;
$calc_qry = mysqli_query($con, "SELECT 
    SUM(requested_principal) as tot_approved, 
    SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
    FROM fin_fd_transactions WHERE parent_fd_id = '{$trx->parent_fd_id}' AND status = 1");
if ($calc_row = mysqli_fetch_object($calc_qry)) {
    $tot_approved_deductions = floatval($calc_row->tot_approved);
    $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
}
$cur_available = floatval($trx->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
if (isset($trx->remaingfd_amt) && $trx->remaingfd_amt !== null && $trx->remaingfd_amt !== '' && $trx->remaingfd_amt != 0) {
    $cur_available = floatval($trx->remaingfd_amt);
}
$available = $cur_available;
// 25-09-2026 end
$fd_org_id = intval($trx->orgnist ?? $trx->org ?? 0);
$fd_org_name = $trx->organisation ?? '';
$fd_project_id = intval($trx->pr_id ?: ($trx->parent_prj_id ?? 0));
$fd_subproject_id = intval($trx->spr_id ?: ($trx->parent_sprj_id ?? 0));
$fd_project_context_locked = (!empty($trx->parent_prj_id) && !empty($trx->parent_sprj_id));

// Fetch projects for organisation or corporate
$fd_projects = array();
$project_query = mysqli_query($con, "SELECT id, pname, ptype FROM prj_project WHERE status = '1' AND (ptype_org = '$fd_org_id' OR LOWER(ptype) = 'corporate') ORDER BY pname ASC");
if ($project_query) {
    while ($project_row = mysqli_fetch_object($project_query)) {
        $fd_projects[] = $project_row;
    }
}

// Fetch subprojects
$fd_subprojects = array();
$subproject_query = mysqli_query($con, "SELECT id, pid, spname FROM prj_subproject WHERE status = '1' ORDER BY spname ASC");
if ($subproject_query) {
    while ($subproject_row = mysqli_fetch_object($subproject_query)) {
        $fd_subprojects[] = $subproject_row;
    }
}
?>
<title>Edit FD <?php echo htmlspecialchars($trx->trans_type); ?> Request : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<style>
    .panel-info {
        border-color: #17a2b8;
    }
    .panel-info > .panel-heading {
        background-color: #17a2b8;
        border-color: #17a2b8;
        color: white;
    }
    .required-field {
        color: red;
        font-weight: bold;
    }
</style>

<div id="page-wrapper">
    <section class="top-sec animatePageIn">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="panel panel-info">
                    <div class="panel-heading clearfix">
                        <h4 class="m-0 pull-left">
                            <i class="fa <?php echo ($trx->trans_type == 'Cancellation') ? 'fa-ban' : 'fa-money'; ?>"></i> 
                            Edit FD <?php echo htmlspecialchars($trx->trans_type); ?> Request (Parent FD: <?php echo htmlspecialchars($trx->parent_fd_no); ?>)
                        </h4>
                        <span class="pull-right">
                            <a href="view_fd_transaction.php?id=<?php echo $trx_id; ?>" class="btn btn-default btn-xs"><i class="fa fa-arrow-left"></i> Back to View</a>
                        </span>
                    </div>
                    <div class="panel-body">
                        <!-- Top Metadata Row -->
                        <div class="row mb-3" style="background:#f8f9fa; padding:12px 5px; border-radius:4px; margin-bottom:15px;">
                            <div class="col-md-3 col-sm-6">
                                <label class="text-muted">Transaction Code:</label>
                                <p class="font-weight-bold m-0"><span class="badge badge-info" style="font-size:13px; background:#17a2b8;"><?php echo htmlspecialchars($trx->trans_code); ?></span></p>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="text-muted">Parent FD No:</label>
                                <p class="font-weight-bold m-0"><a href="../../vwregstfd.php?id=<?php echo $trx->parent_fd_id; ?>" target="_blank" class="text-primary"><?php echo htmlspecialchars($trx->parent_fd_no); ?> <i class="fa fa-external-link"></i></a></p>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="text-muted">Transaction Type:</label>
                                <p class="font-weight-bold m-0"><span class="label <?php echo ($trx->trans_type == 'Cancellation') ? 'label-danger' : 'label-warning'; ?>"><?php echo htmlspecialchars($trx->trans_type); ?></span></p>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="text-muted">Available Principal at Request:</label>
                                <p class="font-weight-bold text-success m-0" style="font-size:15px;">₹<?php echo number_format($available, 2); ?></p>
                            </div>
                        </div>

                        <!-- Edit Form -->
                        <form method="post" action="update_fd_transaction.php" id="edit_fd_form" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $trx_id; ?>">

                            <!-- Row 1: Organisation, Project, Subproject -->
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Organisation</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($fd_org_name); ?>" readonly>
                                        <input type="hidden" name="org" value="<?php echo $fd_org_id; ?>">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label for="edit_project">Project <span class="required-field">*</span></label>
                                        <select class="form-control select2" name="<?php echo $fd_project_context_locked ? '' : 'pr_id'; ?>" id="edit_project" required onchange="filterFdSubprojects('edit_project', 'edit_subproject')" <?php echo $fd_project_context_locked ? 'disabled' : ''; ?>>
                                            <option value="">Select Project</option>
                                            <?php foreach ($fd_projects as $project_option) { ?>
                                                <option value="<?php echo intval($project_option->id); ?>" <?php echo ($fd_project_id == $project_option->id) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($project_option->pname); ?><?php echo (strtolower($project_option->ptype) == 'corporate') ? ' (Corporate)' : ''; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                        <?php if ($fd_project_context_locked) { ?><input type="hidden" name="pr_id" value="<?php echo $fd_project_id; ?>"><?php } ?>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label for="edit_subproject">Subproject</label>
                                        <select class="form-control select2" name="<?php echo $fd_project_context_locked ? '' : 'spr_id'; ?>" id="edit_subproject" data-selected="<?php echo $fd_subproject_id; ?>" <?php echo $fd_project_context_locked ? 'disabled' : ''; ?>>
                                            <option value="">Select Subproject</option>
                                            <?php foreach ($fd_subprojects as $subproject_option) { ?>
                                                <option value="<?php echo intval($subproject_option->id); ?>" data-project="<?php echo intval($subproject_option->pid); ?>" <?php echo ($fd_subproject_id == $subproject_option->id) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($subproject_option->spname); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                        <?php if ($fd_project_context_locked) { ?><input type="hidden" name="spr_id" value="<?php echo $fd_subproject_id; ?>"><?php } ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 2: Principal, Other Charges, Interest -->
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-6">
                                    <div class="form-group">
                                        <label>Available Principal (₹)</label>
                                        <input type="text" class="form-control" value="<?php echo number_format($available, 2); ?>" readonly style="font-weight:bold; background:#e9ecef;">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6">
                                    <div class="form-group">
                                        <label for="requested_principal">Proposed Partial Principal <span class="required-field">*</span></label>
                                        <input type="number" class="form-control" name="requested_principal" id="requested_principal"
                                            step="0.01" min="0.01" max="<?php echo $available; ?>" value="<?php echo number_format((float)$trx->requested_principal, 2, '.', ''); ?>" required oninput="calculateEditTransaction()">
                                        <small class="text-muted">Max: ₹<?php echo number_format($available, 2); ?></small>
                                        <div id="req_principal_error" style="color:red; display:none; font-size:12px; margin-top:3px;"></div>
                                    </div>
                                </div>
                                <!-- sailesh start 25-09-2026 -->
                                <div class="col-lg-3 col-md-3 col-sm-6">
                                    <div class="form-group">
                                        <label for="other_charges">Other Charges <span class="required-field">*</span></label>
                                        <select class="form-control select2" name="other_charges" id="other_charges" required onchange="calculateEditTransaction()">
                                            <option value="">Select Other Charges</option>
                                            <?php
                                            $queryoth = mysqli_query($con, "SELECT id, subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE 'Indivisual'");
                                            while ($other = mysqli_fetch_object($queryoth)) {
                                                $sel = ($trx->other_charges == $other->id) ? 'selected' : '';
                                                echo "<option value='$other->id' $sel>" . htmlspecialchars($other->subtypenm) . "</option>";
                                            }
                                            ?>
                                        </select>
                                        <div id="other_charges_error" style="color:red; display:none; font-size:12px; margin-top:3px;"></div>
                                    </div>
                                </div>
                                <!-- 25-09-2026 end -->
                                <div class="col-lg-3 col-md-3 col-sm-6">
                                    <div class="form-group">
                                        <label for="interest_received">Interest Received <span class="required-field">*</span></label>
                                        <input type="number" class="form-control" name="interest_received" id="interest_received"
                                            step="0.01" min="0" value="<?php echo number_format((float)$trx->interest_received, 2, '.', ''); ?>" required oninput="calculateEditTransaction()">
                                        <small class="text-muted">Credited to Account</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 3: Calculations, Attachment, Payment Ref -->
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-6">
                                    <div class="form-group">
                                        <label for="interest_adjustment">Interest Adjustment Method <span class="required-field">*</span></label>
                                        <select class="form-control select2" name="interest_adjustment" id="interest_adjustment" required onchange="calculateEditTransaction()">
                                            <option value="">Select Adjustment Method</option>
                                            <option value="balance_amount" <?php echo ($trx->interest_adjustment === 'balance_amount') ? 'selected' : ''; ?>>Adjust Interest Against Balance Amount</option>
                                            <option value="cancellation_amount" <?php echo ($trx->interest_adjustment === 'cancellation_amount') ? 'selected' : ''; ?>>Adjust Interest Against <?php echo ($trx->trans_type == 'Cancellation') ? 'Cancellation' : 'Encashment'; ?> Amount</option>
                                        </select>
                                        <div id="adj_error" style="color:red; display:none; font-size:12px; margin-top:3px;"></div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-6">
                                    <div class="form-group">
                                        <label>Total Settlement Amount (₹)</label>
                                        <input type="text" class="form-control" name="total_settlement" id="total_settlement"
                                            value="<?php echo number_format((float)$trx->total_settlement_amt, 2, '.', ''); ?>" readonly style="font-weight:bold; background:#d4edda; color:#155724;">
                                        <small class="text-muted" id="total_settlement_note"><?php echo ($trx->interest_adjustment === 'balance_amount') ? 'Principal Only (Interest Adjusted in Balance)' : 'Principal + Interest'; ?></small>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-6">
                                    <div class="form-group">
                                        <label>Balance After Approval (₹)</label>
                                        <input type="text" class="form-control" name="balance_after" id="balance_after"
                                            value="<?php echo number_format((float)$trx->balance_after_approval, 2, '.', ''); ?>" readonly style="font-weight:bold; background:#e2e3e5;">
                                        <small class="text-muted" id="balance_after_note"><?php echo ($trx->interest_adjustment === 'balance_amount') ? 'Remaining Principal + Interest' : 'Remaining Principal'; ?></small>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-6">
                                    <div class="form-group">
                                        <label for="attachment">Attachment</label>
                                        <input type="file" class="form-control" name="attachment" id="attachment">
                                        <?php if (!empty($trx->attachment)) { ?>
                                            <small class="text-muted">Current: <a href="../../../uploads/<?php echo htmlspecialchars($trx->attachment); ?>" target="_blank" class="text-primary"><i class="fa fa-file"></i> <?php echo htmlspecialchars($trx->attachment); ?></a></small>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6">
                                    <div class="form-group">
                                        <label for="payment_reference">Payment Reference / Cheque No.</label>
                                        <input type="text" class="form-control" name="payment_reference" id="payment_reference"
                                            value="<?php echo htmlspecialchars($trx->payment_reference ?? ''); ?>" placeholder="Enter bank reference or cheque number" maxlength="100">
                                    </div>
                                </div>
                            </div>

                            <!-- Row 4: Reason -->
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="reason" style="color: #de140e;"><?php echo htmlspecialchars($trx->trans_type); ?> Reason <span class="required-field">*</span></label>
                                        <textarea class="form-control" name="reason" id="reason" rows="3" style="resize: none;" required placeholder="State specific reason"><?php echo htmlspecialchars($trx->reason); ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="row mt-3">
                                <div class="col-lg-12 text-right">
                                    <a href="view_fd_transaction.php?id=<?php echo $trx_id; ?>" class="btn btn-default" style="margin-right:10px;"><i class="fa fa-times"></i> Cancel</a>
                                    <button type="submit" name="update_trx" id="update_btn" class="btn btn-primary" style="font-weight: bolder;">
                                        <i class="fa fa-save"></i> Update Request
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    function filterFdSubprojects(projectId, subprojectId) {
        var projectValue = jQuery('#' + projectId).val();
        var subprojectSelect = jQuery('#' + subprojectId);
        var selectedValue = subprojectSelect.val() || subprojectSelect.attr('data-selected');
        var allSubprojectOptions = subprojectSelect.data('fd-subproject-options');

        if (!allSubprojectOptions) {
            allSubprojectOptions = subprojectSelect.find('option[data-project]').clone();
            subprojectSelect.data('fd-subproject-options', allSubprojectOptions);
        }

        subprojectSelect.find('option[data-project]').remove();
        if (projectValue !== '') {
            allSubprojectOptions.each(function() {
                if (jQuery(this).attr('data-project') === projectValue) {
                    subprojectSelect.append(jQuery(this).clone());
                }
            });
        }

        var selectedStillValid = subprojectSelect.find('option[value="' + selectedValue + '"]').length > 0;
        subprojectSelect.val(selectedStillValid ? selectedValue : '').trigger('change');
    }

    function calculateEditTransaction() {
        var avail = parseFloat('<?php echo $available; ?>') || 0;
        var req = parseFloat(jQuery('#requested_principal').val()) || 0;
        var intr = parseFloat(jQuery('#interest_received').val()) || 0;
        var adj = jQuery('#interest_adjustment').val();
        var hasError = false;

        if (req > avail) {
            jQuery('#req_principal_error').text('Proposed principal cannot exceed available principal of ₹' + avail.toFixed(2)).show();
            hasError = true;
        } else if (req <= 0) {
            jQuery('#req_principal_error').text('Proposed principal must be greater than zero.').show();
            hasError = true;
        } else {
            jQuery('#req_principal_error').hide();
        }

        if (intr < 0) {
            hasError = true;
        }

        // sailesh start 25-09-2026
        var oth = jQuery('#other_charges').val();
        if (!oth) {
            jQuery('#other_charges_error').text('Please select other charges.').show();
            hasError = true;
        } else {
            jQuery('#other_charges_error').hide();
        }
        // 25-09-2026 end

        if (!adj) {
            jQuery('#adj_error').text('Please select an adjustment method.').show();
            hasError = true;
        } else {
            jQuery('#adj_error').hide();
        }

        jQuery('#update_btn').prop('disabled', hasError);

        var tot = 0;
        var bal = 0;

        if (adj === 'balance_amount') {
            // Interest is adjusted against the remaining balance amount (interest is added to remaining FD balance)
            tot = req;
            bal = (avail - req) + intr;
            jQuery('#total_settlement_note').text('Principal Only (Interest Adjusted in Balance)');
            jQuery('#balance_after_note').text('Remaining Principal + Interest');
        } else {
            // Interest is adjusted against Cancellation / Encashment amount (paid along with settlement)
            tot = req + intr;
            bal = avail - req;
            jQuery('#total_settlement_note').text('Principal + Interest');
            jQuery('#balance_after_note').text('Remaining Principal');
        }

        jQuery('#total_settlement').val(tot.toFixed(2));
        jQuery('#balance_after').val(bal.toFixed(2));
    }

    jQuery(document).ready(function() {
        filterFdSubprojects('edit_project', 'edit_subproject');
        // While update is open, show calculation immediately according to loaded values
        calculateEditTransaction();
        jQuery('#requested_principal, #interest_received').on('input change keyup', calculateEditTransaction);
        // sailesh start 25-09-2026
        jQuery('#interest_adjustment, #other_charges').on('change', calculateEditTransaction);
        // 25-09-2026 end
    });
</script>

<?php require_once('../../../../new_footer.php'); ?>