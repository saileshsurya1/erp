<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');
include_once('../../../../approvalmatrixfunction.php');
include_once('../../../../workflownotif.php');
require_once '../../../../new_header.php';
date_default_timezone_set("Asia/Calcutta");

$sessionid = $_SESSION['ERP_SESS_ID'];
$trx_id = intval($_GET['id'] ?? 0);

if ($trx_id <= 0) {
    echo "<script>alert('Invalid transaction ID'); window.location.href='fd_transactions_register.php';</script>";
    exit;
}

// sailesh start 25-09-2026
$trx_query = mysqli_query($con, "SELECT t.*, f.unique_fd_id, f.fd_no as parent_fd_no, f.fd_amt as orig_fd_amt, f.remaingfd_amt as current_avail_principal, f.accntno, f.fd_banknm, f.bank_ifsc, f.fd_date, f.fdexpr_date, f.orgnist, o.organisation, m.fullname as raised_by_name ,pr.pname as project, sp.spname as subproject
    FROM fin_fd_transactions t 
    INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id 
    LEFT JOIN prj_organisation o ON o.id = f.orgnist 
    LEFT JOIN prj_project pr ON pr.id = t.pr_id
    LEFT JOIN prj_subproject sp ON sp.id = t.spr_id
    LEFT JOIN mstr_emp m ON m.id = t.created_by 
    WHERE t.id = '$trx_id'");

$trx = mysqli_fetch_object($trx_query);
if (!$trx) {
    echo "<script>alert('Transaction not found'); window.location.href='fd_transactions_register.php';</script>";
    exit;
}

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
$cur_available = floatval($trx->orig_fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
if (isset($trx->current_avail_principal) && $trx->current_avail_principal !== null && $trx->current_avail_principal !== '' && $trx->current_avail_principal != 0) {
    $cur_available = floatval($trx->current_avail_principal);
}
// 25-09-2026 end

$menuurl = 'finance/security/fixed_deposit/fd_partial/pending_fd_transactions_register.php';
$menuid = getMenuById($con, $menuurl);
$dept_id = getdeptid($con, $trx->created_by);
$colfield1 = 'trans_id';
$colfield2 = 'created_by';
$colfield3 = 'check_status';
$refdata1 = $trx_id;
$stageColumnHistory = 'stage_no';
$gettable = 'fin_fd_trans_enquiry_msgs';
$request_amount = $trx->requested_principal;
$project_id = $trx->pr_id;
$subproj_id = $trx->spr_id;
$group_id_nm = 'group_id';
$where = "$colfield1 = '$refdata1' ORDER BY `id` DESC LIMIT 1";
$group_id = getDbResult($con, $group_id_nm, $gettable, $where);
$appfirstid = checkbutton($con, $menuid, $trx->stage_no, $trx->status,$project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $trx->created_by, $stageColumnHistory, $trx->orgnist, $group_id_nm, $group_id);

$approver = explode(',', $appfirstid);

$appr_code = ($trx->status == 1) ? "post" : "during";
$qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

$status_badge = 'label-warning';
$status_text = 'Pending';
if ($trx->status == 1) { $status_badge = 'label-success'; $status_text = 'Approved'; }
elseif ($trx->status == 6) { $status_badge = 'label-danger'; $status_text = 'Rejected'; }
elseif ($trx->status == 4) { $status_badge = 'label-info'; $status_text = 'Hold'; }
elseif ($trx->status == 3) { $status_badge = 'label-primary'; $status_text = 'Recheck'; }
?>

<title>FD Transaction Details: <?php echo htmlspecialchars($trx->trans_code ?? ('TRX-' . $trx->id)); ?> : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.min.js"></script>

<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success fw-bolder p-3 text-center">
                FD <?php echo $trx->trans_type; ?> Request (<?php echo htmlspecialchars($trx->trans_code ?? ('TRX-' . $trx->id)); ?>)
                <span class="float-right list_icon mt-1">

                    <a href="fd_transaction_pdf.php?id=<?php echo $trx_id; ?>" target="_blank" class="btn btn-danger btn-xs mr-2" style="color:white;"><i class="fa fa-file-pdf"></i> Download PDF</a>

                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                </span>
            </h4>
        </div>
    </div>

    <!-- Parent FD Summary -->
    <div class="row mt-2">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark text-white">
                    <h5 class="fw-bolder m-0"><i class="fa fa-file-text-o"></i> Parent FD Information</h5>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <!-- sailesh start 25-09-2026 -->
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Parent Unique FD ID:</label>
                            <p class="font-weight-bold"><b><?php echo !empty($trx->unique_fd_id) ? htmlspecialchars($trx->unique_fd_id) : ('FD/' . $trx->parent_fd_id); ?></b></p>
                        </div>
                        <!-- 25-09-2026 end -->
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Parent FD No:</label>
                            <p class="font-weight-bold"><a class="text-primary"><?php echo htmlspecialchars($trx->parent_fd_no); ?></a></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Organisation:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($trx->organisation ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Project:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($trx->project ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Sub-project:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($trx->subproject ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Bank & Account:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($trx->fd_banknm); ?> (<?php echo htmlspecialchars($trx->accntno); ?>)</p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">FD Dates:</label>
                            <p class="font-weight-bold"><?php echo date('d-m-Y', strtotime($trx->fd_date)); ?> to <?php echo date('d-m-Y', strtotime($trx->fdexpr_date)); ?></p>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="atch">Attachment:</label>
                                <strong>
                                    <?php

                                    $supported_image = array(
                                        'gif',
                                        'jpg',
                                        'jpeg',
                                        'png',
                                        'jfif'
                                    );

                                    $src_file_name = $trx->attachment;
                                    $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                    if (in_array($ext, $supported_image)) {
                                        echo '<div class="form-group mb-0" id="imgDiv">
                                        <img src="../../../uploads/' . $trx->attachment . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                    } else {
                                        echo '<div class="form-group mb-0" id="imgDiv">
                                        <img src="../../uploads/logo2.png" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                        </div>';
                                    }


                                    ?>

                                </strong>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Original Principal:</label>
                            <h4 class="m-0 text-primary font-weight-bold">₹<?php echo number_format($trx->orig_fd_amt, 2); ?></h4>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Current Available Principal (in FD):</label>
                            <!-- sailesh start 25-09-2026 -->
                            <h4 class="m-0 text-success font-weight-bold">₹<?php echo number_format($cur_available, 2); ?></h4>
                            <!-- 25-09-2026 end -->
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Principal Available at Request Time:</label>
                            <h4 class="m-0 text-dark font-weight-bold">₹<?php echo number_format($trx->available_principal, 2); ?></h4>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Approval Status:</label>
                            <p class="m-0"><span class="label <?php echo $status_badge; ?>" style="font-size:14px;"><?php echo $status_text; ?></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Request Breakdown -->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info" style="border-color:#17a2b8;">
                <div class="panel-heading text-white" style="background:#17a2b8;">
                    <h5 class="fw-bolder m-0"><i class="fa fa-calculator"></i> Transaction Details & Calculation Breakdown</h5>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="well well-sm text-center" style="background:#eef7ff; border-left:4px solid #007bff;">
                                <small class="text-muted text-uppercase">Proposed Principal to Deduct</small>
                                <h3 class="m-0 font-weight-bold text-primary">₹<?php echo number_format($trx->requested_principal, 2); ?></h3>
                                <small class="text-muted"><?php echo ($trx->is_partial == 1) ? 'Partial' : 'Full'; ?> <?php echo $trx->trans_type; ?></small>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="well well-sm text-center" style="background:#fffbe6; border-left:4px solid #ffc107;">
                                <small class="text-muted text-uppercase">Interest Received</small>
                                <h3 class="m-0 font-weight-bold text-warning">₹<?php echo number_format($trx->interest_received, 2); ?></h3>
                                <small class="text-muted">Credited to Account</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="well well-sm text-center" style="background:#e8f5e9; border-left:4px solid #28a745;">
                                <small class="text-muted text-uppercase">Total Settlement Amount</small>
                                <h3 class="m-0 font-weight-bold text-success">₹<?php echo number_format($trx->total_settlement_amt, 2); ?></h3>
                                <small class="text-muted"><?php echo ($trx->interest_adjustment === 'balance_amount') ? 'Principal Only (Interest in Balance)' : 'Principal + Interest'; ?></small>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="well well-sm text-center" style="background:#f5f5f5; border-left:4px solid #6c757d;">
                                <small class="text-muted text-uppercase">Projected Balance After Approval</small>
                                <h3 class="m-0 font-weight-bold text-secondary">₹<?php echo number_format($trx->balance_after_approval, 2); ?></h3>
                                <small class="text-muted"><?php echo ($trx->interest_adjustment === 'balance_amount') ? 'Remaining Principal + Interest' : 'Remaining in Parent FD'; ?></small>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="text-muted font-weight-bold">Interest Adjustment Mode:</label>
                                <p class="form-control-static bg-light p-2 border rounded">
                                    <i class="fa fa-info-circle text-info"></i> 
                                    <b><?php echo ($trx->interest_adjustment == 'cancellation_amount') ? 'Adjust Interest Against Cancellation / Encashment Amount' : 'Adjust Interest Against Balance Amount'; ?></b>
                                </p>
                            </div>
                        </div>
                        <!-- sailesh start 25-09-2026 -->
                        <?php
                        $other_charges_name = 'Not Applicable / None';
                        if (!empty($trx->other_charges)) {
                            $oth_q = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id = '{$trx->other_charges}'");
                            if ($oth_row = mysqli_fetch_object($oth_q)) {
                                $other_charges_name = $oth_row->subtypenm;
                            }
                        }
                        ?>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="text-muted font-weight-bold">Other Charges:</label>
                                <p class="form-control-static bg-light p-2 border rounded font-weight-bold text-primary">
                                    <i class="fa fa-tag"></i> <?php echo htmlspecialchars($other_charges_name); ?>
                                </p>
                            </div>
                        </div>
                        <!-- 25-09-2026 end -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="text-muted font-weight-bold">Payment Reference / Cheque No:</label>
                                <p class="form-control-static bg-light p-2 border rounded font-weight-bold">
                                    <?php echo htmlspecialchars($trx->payment_reference ? $trx->payment_reference : 'Not Provided'); ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="text-muted font-weight-bold">Raised By & Date:</label>
                                <p class="form-control-static bg-light p-2 border rounded">
                                    <i class="fa fa-user"></i> <?php echo htmlspecialchars($trx->raised_by_name ?? 'User'); ?> on <?php echo date('d-m-Y H:i', strtotime($trx->created_on)); ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-1">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="text-muted font-weight-bold text-danger">Reason for Request:</label>
                                <div class="p-3 bg-light border rounded" style="font-size:14px;">
                                    <?php echo nl2br(htmlspecialchars($trx->reason)); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approval Action Panel -->
    <?php if (in_array($sessionid, $approver) && ($trx->status == 0 || $trx->status == 2 || $trx->status == 4)) { ?>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading_action">
                <div class="panel panel-default">

                    <!-- ACTION BUTTONS -->
                    <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                            <div class="nav nav-pills">

                                <?php while ($f_btn = mysqli_fetch_array($qry)) { ?>

                                    <?php
                                    /*
                                    * STATUS 0, 2:
                                    * Show all buttons except Release
                                    */
                                    if ($trx->status != 4 && $f_btn['name'] != "Release") {
                                    ?>

                                        <a class="btn"
                                        href="#tab_<?php echo $f_btn['name']; ?>"
                                        role="button"
                                        data-toggle="tab"
                                        aria-expanded="false"
                                        style="background-color: <?php echo $f_btn['color']; ?>;
                                                color:white;
                                                margin-right:5px;">

                                            <?php echo $f_btn['name']; ?>

                                        </a>

                                    <?php
                                    /*
                                    * STATUS 4:
                                    * Show Release only to the person who approved it
                                    */
                                    } elseif (
                                        $f_btn['name'] == "Release" &&
                                        $trx->status == 4 &&
                                        $approved_by == $sessionid
                                    ) {
                                    ?>

                                        <a class="btn"
                                        href="#tab_<?php echo $f_btn['name']; ?>"
                                        role="button"
                                        data-toggle="tab"
                                        aria-expanded="false"
                                        style="background-color: <?php echo $f_btn['color']; ?>;
                                                color:white;
                                                margin-right:5px;">

                                            <?php echo $f_btn['name']; ?>

                                        </a>

                                    <?php } ?>

                                <?php } ?>

                            </div>
                        </div>
                    </div>


                    <!-- ACTION FORMS -->
                    <div class="panel-body p-2">
                        <div class="tab-content p-0">

                            <?php
                            $qry2 = mysqli_query(
                                $con,
                                "SELECT 
                                    layout.name,
                                    layout.apprv_type,
                                    layout.apprv_code,
                                    layout.color
                                FROM approval_layout layout
                                WHERE layout.apprv_code='" . $appr_code . "'
                                ORDER BY layout.name"
                            );

                            while ($fetch1 = mysqli_fetch_array($qry2)) {
                            ?>

                                <div class="tab-pane fade"
                                    id="tab_<?php echo $fetch1['name']; ?>">

                                    <form name="form"
                                        method="post"
                                        enctype="multipart/form-data"
                                        class="forms-sample"
                                        id="submit<?php echo $fetch1['name']; ?>Form">

                                        <div class="row">

                                            <!-- HOLD DAYS -->
                                            <?php if ($fetch1['name'] == "Hold") { ?>

                                                <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">

                                                    <div class="form-group">

                                                        <label>
                                                            Hold Days
                                                            <span class="text-danger">*</span>
                                                        </label>

                                                        <input type="number"
                                                            class="form-control"
                                                            name="hold_days"
                                                            id="hold_days"
                                                            min="1">

                                                        <div class="error-message"
                                                            id="hold_days_error"
                                                            style="color:red; display:none;">
                                                            Enter valid days.
                                                        </div>

                                                    </div>

                                                </div>

                                            <?php } ?>


                                            <!-- REASON / COMMENTS -->
                                            <div class="<?php echo ($fetch1['name'] == 'Hold')
                                                ? 'col-lg-7 col-md-7 col-sm-8 col-xs-12'
                                                : 'col-lg-9 col-md-9 col-sm-10 col-xs-12'; ?>">

                                                <div class="form-group">

                                                    <label>
                                                        <h5 class="fw-bolder m-0">
                                                            <?php echo $fetch1['name']; ?>
                                                            Reason / Comments
                                                            <span class="text-danger">*</span>
                                                        </h5>
                                                    </label>

                                                    <textarea
                                                        class="form-control"
                                                        name="<?php echo $fetch1['name']; ?>"
                                                        id="<?php echo $fetch1['name']; ?>"
                                                        rows="3"
                                                        style="resize:none;"
                                                        required
                                                        placeholder="Mention briefly why you want to <?php echo strtolower($fetch1['name']); ?> it"></textarea>

                                                    <div class="error-message"
                                                        id="<?php echo $fetch1['name']; ?>_error"
                                                        style="color:red; display:none;">
                                                        Please enter comments.
                                                    </div>

                                                </div>

                                            </div>


                                            <!-- SUBMIT BUTTON + HIDDEN VALUES -->
                                            <div class="col-lg-2 col-md-2 col-sm-12 mt-4">

                                                <input type="hidden"
                                                    value="<?php echo $trx_id; ?>"
                                                    name="parent_id"
                                                    id="parent_id">

                                                <input type="hidden"
                                                    name="menu_id"
                                                    value="<?php echo $menuid; ?>"
                                                    id="menu_id">

                                                <input type="hidden"
                                                    name="apval_status"
                                                    value="<?php echo $trx->status; ?>"
                                                    id="apval_status">

                                                <input type="hidden"
                                                    name="created_by"
                                                    value="<?php echo $trx->created_by; ?>"
                                                    id="created_by">

                                                <input type="hidden"
                                                    name="stage_no"
                                                    value="<?php echo $trx->stage_no; ?>"
                                                    id="stage_no">

                                                <input type="hidden"
                                                    name="req_amntt"
                                                    value="<?php echo $trx->total_settlement_amt; ?>"
                                                    id="req_amntt">

                                                <input type="hidden"
                                                    name="group_id"
                                                    value="<?php echo $group_id; ?>"
                                                    id="group_id">


                                                <button type="button"
                                                        name="<?php echo $fetch1['name']; ?>_Submit"
                                                        id="<?php echo $fetch1['name']; ?>_Submit"
                                                        value="Submit"
                                                        class="btn btn-success btn-block mt-4"
                                                        onclick="tab_submit('<?php echo $fetch1['name']; ?>')">

                                                    <i class="fa fa-check"></i>
                                                    Submit <?php echo $fetch1['name']; ?>

                                                </button>

                                            </div>

                                        </div>

                                    </form>

                                </div>

                            <?php } ?>

                        </div>
                    </div>

                </div>
            </div>
        </div>

    <?php } ?>

    <!-- Chronological Approval / Activity Trail -->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark text-white">
                    <h5 class="fw-bolder m-0"><i class="fa fa-history"></i> Approval & Activity Trail</h5>
                </div>
                <div class="panel-body">
                    <?php
                    $trail_sql = mysqli_query($con, "SELECT h.*, e.fullname FROM fin_fd_trans_enquiry_msgs h LEFT JOIN mstr_emp e ON e.id = h.created_by WHERE h.trans_id = '$trx_id' ORDER BY h.id ASC");
                    if (mysqli_num_rows($trail_sql) > 0) {
                    ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th class="text-center" style="width:60px;">#</th>
                                    <th class="text-center">Status / Action</th>
                                    <th class="text-center">Action By</th>
                                    <th class="text-center">Message / Comments</th>
                                    <th class="text-center">Date & Time</th>
                                    <th class="text-center">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $t_i = 1; while ($t_row = mysqli_fetch_object($trail_sql)) { ?>
                                <tr>
                                    <td class="text-center"><?php echo $t_i++; ?></td>
                                    <td class="text-center"><b><?php echo htmlspecialchars($t_row->remark ?? 'Action'); ?></b></td>
                                    <td class="text-center"><?php echo htmlspecialchars($t_row->fullname ?? 'Approver'); ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($t_row->message); ?></td>
                                    <td class="text-center"><?php echo date('d-m-Y H:i:s', strtotime($t_row->created_on)); ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($t_row->ip_address ?? 'N/A'); ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <?php } else { ?>
                        <p class="text-muted p-2">No activity records found for this transaction.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('../../../../new_footer.php'); ?>

<script>
function tab_submit(tab_name) {
    var msg = $('#' + tab_name).val();
    var errorDiv = $('#' + tab_name + '_error');
    var form = $('#submit' + tab_name + 'Form');
    
    if (tab_name == "Hold") { 
        var holdDays = $('#hold_days').val();
        if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
            $('#hold_days').css("border", "2px solid #ec1313").focus();
            $('#hold_days_error').show();
            return false;
        }
    } 

    if (!msg || msg.trim() == '') {
        $('#' + tab_name).css("border", "2px solid #ec1313").focus();
        errorDiv.text("Please enter remarks.").show();
        return false;
    }

    $.ajax({
        url: "submit_fd_transaction_approval.php",
        data: form.serialize() + "&action=" + tab_name,
        type: 'POST',
        beforeSend: function() {
            $('#loading_action').html('<div class="text-center p-3"><i class="fa fa-spinner fa-spin fa-2x"></i> Processing action...</div>');
        },
        success: function(data) {
            if (data == 1) {
                swal({
                    title: 'Action Processed',
                    text: 'Successfully completed ' + tab_name + ' action!',
                    type: 'success',
                    confirmButtonColor: '#28a745'
                }, function() {
                    window.location.reload();
                });
            } else {
                swal({
                    title: 'Error',
                    text: 'Failed to process action. Please try again.',
                    type: 'error'
                }, function() {
                    window.location.reload();
                });
            }
        }
    });
}
</script>

<script>
    $(document).ready(function() {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });

    });
</script>