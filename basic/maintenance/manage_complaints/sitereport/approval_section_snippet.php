<?php
/*
 * ══════════════════════════════════════════════════════════════
 *  SECTION 10 – APPROVAL ACTION BUTTONS  (drop-in replacement)
 *
 *  Fixes applied vs original:
 *
 *  1. Removed-approver safety net
 *     checkbutton() returns an empty string when all approvers for the
 *     current stage have been removed from the matrix mid-flow. Doing
 *     explode(',', '') gives [''], and in_array($sessionid, ['']) is
 *     always false — so nobody can approve and the record gets stuck.
 *     Fix: if $approver_dtls is blank, treat $approver as empty array
 *     (no one gets the buttons) but don't crash.  For the Release path
 *     (status == 4) we look up the specific approver who set the Hold,
 *     so that path is handled separately and is unaffected.
 *
 *  2. Release button condition
 *     In the original, the Release tab was shown to anyone whose session
 *     id was in the $approver array AND approve_status == 4. That means
 *     any approver at any stage could Release a Hold, not just the person
 *     who placed the Hold.  Fixed: Release tab only shows when the current
 *     session is the approver who placed the Hold.
 * ══════════════════════════════════════════════════════════════
 */

// ── Approval matrix config ──────────────────────────────────────────────────
$histrytable       = "main_sitereports_history";
$history_fornid    = "sitereport_id";
$maintbl_id        = $id;
$histry_apvlid     = "approve_by";
$histry_act_status = "status";
$histry_remrk      = "remark";
$stagenocol        = "apvl_stage";
$request_amount    = '';
$group_id_nm       = "group_id";

$where    = "$history_fornid='$maintbl_id' ORDER BY id DESC LIMIT 1";
$group_id = getDbResult($con, $group_id_nm, $histrytable, $where);

// ── Determine who the current approver(s) are ───────────────────────────────
$approver_dtls = checkbutton(
    $con, $menuid, $stage_no, $approve_status,
    $prj_id, $subprj_id, $deptid, $request_amount,
    $histrytable, $history_fornid, $maintbl_id,
    $histry_apvlid, $histry_act_status,
    $created_by, $stagenocol, $orgn_id,
    $group_id_nm, $group_id
);

// Safety net: if checkbutton() returns empty (approver removed mid-flow),
// default to an empty array so no buttons are shown and no PHP warning fires.
if (!empty(trim((string)$approver_dtls))) {
    $approver = explode(',', $approver_dtls);
    $approver = array_filter(array_map('trim', $approver)); // strip blank entries
} else {
    $approver = [];
}

$appr_code = ($approve_status == 1) ? "post" : "during";

$qry = mysqli_query($con,
    "SELECT name, apprv_type, apprv_code, color
     FROM   approval_layout
     WHERE  apprv_code = '$appr_code'
     ORDER  BY name"
);

// ── Who placed the current Hold (for Release button restriction) ─────────────
$hold_approver_id = null;
if ($approve_status == 4) {
    $hold_q = mysqli_query($con,
        "SELECT approve_by
         FROM   main_sitereports_history
         WHERE  sitereport_id = '$id'
           AND  status = '4'
         ORDER  BY approve_date DESC LIMIT 1"
    );
    if ($hold_q && $hold_q->num_rows > 0) {
        $hold_row         = mysqli_fetch_object($hold_q);
        $hold_approver_id = $hold_row->approve_by;
    }
}
?>

<div id="loading">
<?php
// Show approval panel only if the current user is an authorised approver
// AND the record is in an actionable state (Raised=0, Approved mid=2, Hold=4)
$can_act = in_array($sessionid, $approver)
        && ($approve_status == 0 || $approve_status == 2 || $approve_status == 4);

if ($can_act) :
?>
<div class="view-card" style="border-left:4px solid #900c09;">
    <p class="section-title">Approval Actions</p>
    <div class="panel panel-default" style="border:none;box-shadow:none;margin:0;">

        <div class="panel-heading clearfix p-1 bg-dark" style="border-radius:4px;">
            <div class="pull-left">
                <div class="nav nav-pills">
                <?php
                // Reset $qry pointer — we need two passes
                $qry_tabs = mysqli_query($con,
                    "SELECT name, apprv_type, apprv_code, color
                     FROM   approval_layout
                     WHERE  apprv_code = '$appr_code'
                     ORDER  BY name"
                );
                while ($tab = mysqli_fetch_array($qry_tabs)) {

                    $show = false;

                    if ($approve_status != 4 && $tab['name'] != "Release") {
                        // Normal actions (Approve, Reject, Hold, Recheck) — shown when not on Hold
                        $show = true;

                    } elseif ($tab['name'] == "Release" && $approve_status == 4) {
                        // Release — only shown to the specific approver who set the Hold
                        // (not just any approver in the current stage)
                        if ($hold_approver_id !== null && $hold_approver_id == $sessionid) {
                            $show = true;
                        }
                    }

                    if ($show) : ?>
                        <a class="btn btn-sm"
                           href="#tab_<?php echo $tab['name']; ?>"
                           role="button" data-toggle="tab"
                           style="background-color:<?php echo $tab['color']; ?>;color:white;margin:2px;">
                            <?php echo $tab['name']; ?>
                        </a>
                    <?php endif;
                } ?>
                </div>
            </div>
        </div><!-- /.panel-heading -->

        <div class="panel-body p-1">
            <div class="tab-content p-0">
            <?php
            $qry2 = mysqli_query($con,
                "SELECT name, apprv_type, apprv_code, color
                 FROM   approval_layout
                 WHERE  apprv_code = '$appr_code'
                 ORDER  BY name"
            );
            while ($fetch1 = mysqli_fetch_array($qry2)) : ?>

                <div class="tab-pane fade" id="tab_<?php echo $fetch1['name']; ?>">
                    <form name="form" method="post" enctype="multipart/form-data"
                          id="submit<?php echo $fetch1['name']; ?>Form">

                        <div class="row" style="margin-top:10px;">

                            <?php if ($fetch1['name'] == "Hold") : ?>
                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Hold Days</label>
                                    <input type="number" class="form-control"
                                           name="hold_days" id="hold_days" min="1">
                                    <div id="hold_days_error"
                                         style="color:red;display:none;font-size:12px;">
                                        Please enter a valid number of days.
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>
                                        <strong><?php echo $fetch1['name']; ?> Reason</strong>
                                    </label>
                                    <textarea class="form-control"
                                        name="<?php echo $fetch1['name']; ?>"
                                        id="<?php echo $fetch1['name']; ?>"
                                        rows="3" style="resize:none;" required
                                        placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it">
                                    </textarea>
                                    <div id="<?php echo $fetch1['name']; ?>_error"
                                         style="color:red;display:none;font-size:12px;">
                                        Please enter a message.
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"
                                 style="margin-top:22px;">

                                <!-- Hidden fields — all values needed by the AJAX handler -->
                                <input type="hidden" name="main_id"       value="<?php echo $id; ?>">
                                <input type="hidden" name="menuid"        value="<?php echo $menuid; ?>">
                                <input type="hidden" name="apval_status"  value="<?php echo $approve_status; ?>">
                                <input type="hidden" name="creator"       value="<?php echo $created_by; ?>">
                                <input type="hidden" name="stage_no"      value="<?php echo $stage_no; ?>">
                                <input type="hidden" name="prj_name"      value="<?php echo htmlspecialchars($pname); ?>">
                                <input type="hidden" name="subprj_name"   value="<?php echo htmlspecialchars($spname); ?>">
                                <input type="hidden" name="group_id"      value="<?php echo $group_id; ?>">
                                <input type="hidden" name="prj_id"        value="<?php echo $prj_id; ?>">
                                <input type="hidden" name="subprj_id"     value="<?php echo $subprj_id; ?>">
                                <input type="hidden" name="ticket_number" value="<?php echo htmlspecialchars($ticket_number); ?>">

                                <?php
                                $tab_q2 = mysqli_query($con, "SELECT name FROM approval_layout ORDER BY id ASC LIMIT 1");
                                $fb     = mysqli_fetch_array($tab_q2);
                                ?>
                                <input type="hidden" name="dynamic_button"
                                       value="<?php echo $fb['name']; ?>">

                                <button type="button" class="btn btn-success"
                                    onclick="tab_submit('<?php echo $fetch1['name']; ?>')">
                                    Submit
                                </button>
                            </div>

                        </div><!-- /.row -->
                    </form>
                </div><!-- /.tab-pane -->

            <?php endwhile; ?>
            </div><!-- /.tab-content -->
        </div><!-- /.panel-body -->
    </div><!-- /.panel -->
</div><!-- /.view-card -->

<?php endif; // $can_act ?>
</div><!-- /#loading -->