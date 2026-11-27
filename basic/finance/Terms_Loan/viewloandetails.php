<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once "fin_loan/clsLoan.php";

/* ---------- tables / columns used by this page (Term Loan approval) ---------- */
if (!defined('AP_HIST_TABLE')) define('AP_HIST_TABLE', 'fin_loan_history');
if (!defined('AP_H_REQ'))      define('AP_H_REQ', 'parent_id');
if (!defined('AP_H_BY'))       define('AP_H_BY', 'approved_by');
if (!defined('AP_H_STATUS'))   define('AP_H_STATUS', 'status');
if (!defined('AP_H_STAGE'))    define('AP_H_STAGE', 'stage_no');
if (!defined('AP_H_GROUP'))    define('AP_H_GROUP', 'group_id');
if (!defined('AP_MAIN_TABLE')) define('AP_MAIN_TABLE', 'fin_loan_master');

/* file that saves Approve / Hold / Recheck / Reject / Release */
$submit_url = SITE_URL . '/basic/finance/Terms_Loan/submit_termloan_approval.php';

/* menu url of the Term Loan approval list (change if your menu path is different) */
$menuurl = "finance/Terms_Loan/pending_term_loan.php";

$id        = (int) ($_GET['id'] ?? 0);
$pg_type   = $_GET['type'] ?? 'pending';          // tab the user came from
$sessionid = $_SESSION['ERP_SESS_ID'] ?? 0;
$menuid    = getMenuById($con, $menuurl);
$objLoan   = new clsLoan($con);

/* where to go after Approve / Recheck / Hold / Reject / Release is saved (history.back() is not reliable) */
$redirect_url = ($pg_type == 'pending')
    ? SITE_URL . '/basic/' . $menuurl                                   // pending approval list
    : SITE_URL . '/basic/finance/Terms_Loan/manage_allloan.php';        // all loans list

/* one label : value cell, same markup as the Ledger Linking page */
function tl_field($label, $value, $raw = false)
{
    $value = ($value === '' || $value === null) ? 'Not Available' : ($raw ? $value : htmlspecialchars((string) $value));
    return '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"><div class="form-group mb-3"><p><strong>'
        . htmlspecialchars($label) . ' :</strong> ' . $value . '</p></div></div>';
}
function tl_money($v)
{
    return number_format((float) $v, 2, '.', '');
}

/* ---------- loan ---------- */
$rq    = mysqli_query($con, "SELECT * FROM `" . AP_MAIN_TABLE . "` WHERE `id` = '$id' LIMIT 1");
$fetch = $rq ? mysqli_fetch_object($rq) : null;
?>
<title>Term Loan Details : Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Term Loan Details
                    <span class="float-right list_icon mb-2">
                        <a href="pending_term_loan.php" id="backButton" title="Back to Pending Term Loan">
                            <i class="fa-duotone fa-square-left fa-xl"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>

        <?php if (!$fetch) { ?>
            <div class="alert alert-danger">Loan not found.</div>
        <?php } else {
            $datefomat = getdateformat($con); // D-M-Y
            $reffno    = mysqli_real_escape_string($con, $fetch->reffno);

            $apr_status = (string) $fetch->approvalstatus;
            $apr_stage  = (int) $fetch->stage_no;
            $apr_deptid = getdeptid($con, $fetch->userid);

            /* latest group id of this request (SP stages); 1 when there is none */
            $apr_group = getDbResult($con, AP_H_GROUP, AP_HIST_TABLE, "`" . AP_H_REQ . "` = '$id' ORDER BY id DESC LIMIT 1");
            if (empty($apr_group)) {
                $apr_group = 1;
            }

            /* status text (same function as the Ledger Linking page) */
            $status = getstatus($con, AP_HIST_TABLE, AP_H_REQ, $id, 'sts_remark', AP_H_STATUS);

            /* ---------- names ---------- */
            $orgname = $objLoan->getOrganisationName($fetch->orgid);
            $prjname = getDbResult($con, 'pname', 'prj_project', "id = '" . (int) $fetch->prj_id . "' LIMIT 1");
            $subname = getDbResult($con, 'spname', 'prj_subproject', "id = '" . (int) $fetch->subprj_id . "' LIMIT 1");

            $bankname = 'NA';
            if ($fetch->bankname != 'NA' && $fetch->bankname != '') {
                $b = $objLoan->getBankName($fetch->bankname);
                $bankname = $b->bankname ?? 'NA';
            }
            $nbfcname = 'NA';
            if ($fetch->nbfcname != 'NA' && $fetch->nbfcname != '') {
                $n = $objLoan->getNBFCName($fetch->nbfcname);
                $nbfcname = $n->nbfcname ?? 'NA';
            }
            $loanTypes = ['TL' => 'Term Loan', 'WC' => 'Working Capital'];

            /* ---------- EMI ---------- */
            $emiq = mysqli_query($con, "SELECT * FROM fin_loan_emi_details WHERE flmreffno='$reffno' LIMIT 1");
            $emi  = $emiq ? mysqli_fetch_object($emiq) : null;
            ?>

            <!-- ================= Request Details ================= -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0">
                                <i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details
                            </h5>
                        </div>
                        <div class="panel-body">
                            <div class="form-row">
                                <?= tl_field('Reff No', $fetch->reffno); ?>
                                <?= tl_field('Created On', !empty($fetch->createdon) ? date($datefomat . ' H:i:s', strtotime($fetch->createdon)) : ''); ?>
                                <?= tl_field('Created By', getAllemployeedetails($con, $fetch->userid), true); ?>
                                <?= tl_field('Status', $status); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= Basic Information ================= -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0">
                                <i class="fa-duotone fa-rectangle-list fa-beat"></i> Basic Information
                            </h5>
                        </div>
                        <div class="panel-body">
                            <div class="form-row">
                                <?= tl_field('Organization', $orgname->organisation ?? 'NA'); ?>
                                <?= tl_field('Project', $prjname ? $prjname : 'NA'); ?>
                                <?= tl_field('Sub Project', $subname ? $subname : 'NA'); ?>
                                <?= tl_field('Loan Category', ucfirst(strtolower($fetch->loan_category))); ?>
                                <?= tl_field('Loan Type', $loanTypes[$fetch->loan_type] ?? $fetch->loan_type); ?>
                                <?= tl_field('Institution Type', $fetch->inst_type); ?>
                                <?php if ($fetch->inst_type == 'BANK') { ?>
                                    <?= tl_field('Bank Name', $bankname); ?>
                                    <?= tl_field('IFSC Code', $fetch->bankifsc); ?>
                                    <?= tl_field('Bank Location', $fetch->banklocation); ?>
                                <?php } else { ?>
                                    <?= tl_field('NBFC Name', $nbfcname); ?>
                                    <?= tl_field('NBFC Location', $fetch->nbfclocation); ?>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= Loan Details ================= -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0">
                                <i class="fa-duotone fa-rectangle-list fa-beat"></i> Loan Details
                            </h5>
                        </div>
                        <div class="panel-body">
                            <div class="form-row">
                                <?= tl_field('Loan A/C No', $fetch->loan_accntno); ?>
                                <?= tl_field('Amount Received', tl_money($fetch->rcvamnt)); ?>
                                <?= tl_field('Sanctioned Date', (!empty($fetch->sancdate) && $fetch->sancdate != '0000-00-00') ? date($datefomat, strtotime($fetch->sancdate)) : ''); ?>
                                <?= tl_field('Loan Amount', tl_money($fetch->loanamnt)); ?>
                                <?= tl_field('Processing Fee', tl_money($fetch->processfee)); ?>
                                <?= tl_field('Insurance', tl_money($fetch->insrncamnt)); ?>
                                <?= tl_field('Refundable', tl_money($fetch->refundamnt)); ?>
                                <?= tl_field('Others Amount', tl_money($fetch->otheramnt)); ?>
                                <?= tl_field('Total Deduction', tl_money($fetch->deductionamnt)); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= EMI Details ================= -->
            <?php if ($emi) {
                $emipaybank = $objLoan->getEMIPayBankName($emi->emi_pay_accnt);
                $emiPayText = is_object($emipaybank) ? ($emipaybank->bankname ?? $emi->emi_pay_accnt) : ($emipaybank ? $emipaybank : $emi->emi_pay_accnt);
                ?>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0">
                                    <i class="fa-duotone fa-rectangle-list fa-beat"></i> EMI Details
                                </h5>
                            </div>
                            <div class="panel-body">
                                <div class="form-row">
                                    <?= tl_field('Tenure (in Month)', $emi->tenure); ?>
                                    <?= tl_field('EMI Type', ucfirst($emi->emi_type)); ?>
                                    <?= tl_field('No. of EMI', $emi->noofemi); ?>
                                    <?= tl_field('EMI Start Date', (!empty($emi->emi_startdate) && $emi->emi_startdate != '0000-00-00') ? date($datefomat, strtotime($emi->emi_startdate)) : ''); ?>
                                    <?= tl_field('EMI End Date', (!empty($emi->emi_enddate) && $emi->emi_enddate != '0000-00-00') ? date($datefomat, strtotime($emi->emi_enddate)) : ''); ?>
                                    <?= tl_field('Rate of Interest (%)', tl_money($emi->intrst_rate)); ?>
                                    <?= tl_field('Total EMI Amount', tl_money($emi->emi_amount)); ?>
                                    <?= tl_field('Total Interest', tl_money($emi->total_interest)); ?>
                                    <?= tl_field('EMI Payment Account', $emiPayText); ?>
                                    <?= tl_field('Payment Mode', $emi->emi_paymode); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <!-- ================= Collateral Details (SECURED only) ================= -->
            <?php
            if ($fetch->loan_category == 'SECURED') {
                $cq = mysqli_query($con, "SELECT * FROM fin_loan_collateral_details WHERE flmreffno='$reffno' ORDER BY id ASC");
                if ($cq && mysqli_num_rows($cq) > 0) {
                    $colTypes = ['FD' => 'FD', 'BG' => 'BG', 'CSHD' => 'Cash Deposit', 'Others' => 'Others'];
                    $ci = 1; ?>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="panel panel-default">
                                <div class="panel-heading bg-dark">
                                    <h5 class="fw-bolder m-0">
                                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Collateral Details
                                    </h5>
                                </div>
                                <div class="panel-body p-1">
                                    <div class="table-responsive fixed-table-container">
                                        <table class="table table-bordered table-fixed thead text-center" id="tl_collateral" style="margin-bottom: 0;">
                                            <thead class="bg-success">
                                                <tr>
                                                    <th class="text-center">Sl.NO</th>
                                                    <th class="text-center">Collateral Type</th>
                                                    <th class="text-center">Document No</th>
                                                    <th class="text-center">Other Amount</th>
                                                    <th class="text-center">FD Amount</th>
                                                    <th class="text-center">Avail. FD Amount</th>
                                                    <th class="text-center">Used FD Amount</th>
                                                    <th class="text-center">Remaining FD Amount</th>
                                                    <th class="text-center">Expire Date</th>
                                                    <th class="text-center">Bank Name</th>
                                                    <th class="text-center">IFSC Code</th>
                                                    <th class="text-center">FD Status</th>
                                                    <th class="text-center">Remarks</th>
                                                    <th class="text-center">Attachment</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($c = mysqli_fetch_object($cq)) {
                                                    $docno      = mysqli_real_escape_string($con, $c->doc_no);
                                                    $documentNo = $c->doc_no;
                                                    if ($c->collateral_type == 'FD') {
                                                        $fdQuery = mysqli_query($con, "SELECT fd_no FROM fin_fddtls WHERE id='$docno' LIMIT 1");
                                                        if ($fdQuery && mysqli_num_rows($fdQuery) > 0) {
                                                            $fdData = mysqli_fetch_assoc($fdQuery);
                                                            $documentNo = $fdData['fd_no'];
                                                        }
                                                    } elseif ($c->collateral_type == 'BG') {
                                                        $bgQuery = mysqli_query($con, "SELECT bgdoc_no FROM fin_bgdtls WHERE id='$docno' LIMIT 1");
                                                        if ($bgQuery && mysqli_num_rows($bgQuery) > 0) {
                                                            $bgData = mysqli_fetch_assoc($bgQuery);
                                                            $documentNo = $bgData['bgdoc_no'];
                                                        }
                                                    }
                                                    $isOther = ($c->collateral_type == 'CSHD' || $c->collateral_type == 'Others');
                                                    $attName = $isOther ? basename((string) $c->attach_file) : '';
                                                    ?>
                                                    <tr>
                                                        <td><?= $ci++; ?></td>
                                                        <td><?= htmlspecialchars($colTypes[$c->collateral_type] ?? $c->collateral_type); ?></td>
                                                        <td><?= htmlspecialchars((string) $documentNo); ?></td>
                                                        <td><?= htmlspecialchars((string) ($c->othr_amt ?? '')); ?></td>
                                                        <td><?= htmlspecialchars((string) ($c->fd_amnt ?? '')); ?></td>
                                                        <td><?= htmlspecialchars((string) ($c->avail_fd_namt ?? '')); ?></td>
                                                        <td><?= htmlspecialchars((string) ($c->fd_used_amnt ?? '')); ?></td>
                                                        <td><?= htmlspecialchars((string) ($c->rem_fd_namt ?? '')); ?></td>
                                                        <td><?= (!empty($c->expiry_date) && $c->expiry_date != '0000-00-00') ? date($datefomat, strtotime($c->expiry_date)) : '-'; ?></td>
                                                        <td><?= htmlspecialchars((string) ($c->bank_name ?? '')); ?></td>
                                                        <td><?= htmlspecialchars((string) ($c->bank_ifsc ?? '')); ?></td>
                                                        <td><?= htmlspecialchars((string) ($c->fd_status ?? '')); ?></td>
                                                        <td><?= !empty($c->remark_details) ? htmlspecialchars($c->remark_details) : '-'; ?></td>
                                                        <td>
                                                            <?php if ($attName !== '') { ?>
                                                                <a href="fin_loan/uploads/<?= htmlspecialchars($attName); ?>" target="_blank">
                                                                    <i class="fa-solid fa-paperclip"></i> View
                                                                </a>
                                                            <?php } else { ?>-<?php } ?>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
            } ?>

            <!-- ================= EMI Installment Schedule ================= -->
            <?php
            $eq = mysqli_query($con, "SELECT * FROM fin_loan_emi_entry_details WHERE flmreffno='$reffno' ORDER BY id ASC");
            if ($eq && mysqli_num_rows($eq) > 0) { ?>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0">
                                    <i class="fa-duotone fa-rectangle-list fa-beat"></i> EMI Installment Schedule
                                </h5>
                            </div>
                            <div class="panel-body p-1">
                                <div class="table-responsive fixed-table-container">
                                    <table class="table table-bordered table-fixed thead text-center" id="tl_emi" style="margin-bottom: 0;">
                                        <thead class="bg-success">
                                            <tr>
                                                <th class="text-center">Sl.NO</th>
                                                <th class="text-center">EMI Date</th>
                                                <th class="text-center">Principle Amount</th>
                                                <th class="text-center">EMI Interest Amount</th>
                                                <th class="text-center">Total EMI</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $ix = 1; $totP = 0; $totI = 0; $totE = 0;
                                            while ($er = mysqli_fetch_object($eq)) {
                                                $p = (float) ($er->principlamount ?: ($er->princple_amnt ?? 0));
                                                $iv = (float) ($er->interstamount ?: ($er->emi_interest ?? 0));
                                                $t = (float) $er->emi_amount;
                                                if ($t <= 0 && ($p > 0 || $iv > 0)) {
                                                    $t = $p + $iv;
                                                }
                                                $totP += $p; $totI += $iv; $totE += $t;
                                                ?>
                                                <tr>
                                                    <td><?= $ix++; ?></td>
                                                    <td><?= (!empty($er->emi_date) && $er->emi_date != '0000-00-00') ? date($datefomat, strtotime($er->emi_date)) : 'NA'; ?></td>
                                                    <td>Rs <?= number_format($p, 2); ?></td>
                                                    <td>Rs <?= number_format($iv, 2); ?></td>
                                                    <td>Rs <?= number_format($t, 2); ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                        <tfoot>
                                            <tr style="font-weight:bold;">
                                                <td colspan="2" class="text-right">Total:</td>
                                                <td>Rs <?= number_format($totP, 2); ?></td>
                                                <td>Rs <?= number_format($totI, 2); ?></td>
                                                <td>Rs <?= number_format($totE, 2); ?></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <?php
            /* ================= approval section (same flow as view_ledger_linking.php) ================= */
            $apr_btn = checkbutton($con, $menuid, $apr_stage, $apr_status, $fetch->prj_id, $fetch->subprj_id, $apr_deptid, $fetch->loanamnt,
                AP_HIST_TABLE, AP_H_REQ, $id, AP_H_BY, AP_H_STATUS, $fetch->userid,
                AP_H_STAGE, $fetch->orgid, AP_H_GROUP, $apr_group);
            $empdtls = array_map('trim', explode(',', (string) $apr_btn));
            $actions = [];
            if (in_array((string) $sessionid, $empdtls)) {
                if ($apr_status == '4') {
                    $actions['release'] = ['label' => 'Release', 'color' => 'warning'];
                } else {
                    $actions = [
                        'approve' => ['label' => 'Approve', 'color' => 'success'],
                        'recheck' => ['label' => 'Recheck', 'color' => 'info'],
                        'hold'    => ['label' => 'Hold',    'color' => 'warning'],
                        'reject'  => ['label' => 'Reject',  'color' => 'danger']
                    ];
                }
            }
            // Pending (0 / 2) requests opened from the Pending tab, or a request on Hold (4) -> Release
            $show_apr_panel = !empty($actions)
                && (($apr_status == '4') || (in_array($apr_status, ['0', '2']) && $pg_type == 'pending'));
            ?>

            <?php if ($show_apr_panel) { ?>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-info panel-tight">
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="pull-left">
                                    <div class="nav nav-pills">
                                        <?php foreach ($actions as $act => $info) { ?>
                                            <a class="btn btn-<?= $info['color'] ?>" href="#<?= $act ?>-pills" data-toggle="tab" name="<?= $act ?>" id="<?= $id ?>"><?= ucfirst($act) ?></a>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-body p-1">
                                <div class="tab-content">
                                    <?php foreach ($actions as $action => $data) { ?>
                                        <div class="tab-pane fade <?= ($action == 'approve' || $action == 'release') ? 'active in' : '' ?>" id="<?= $action ?>-pills">
                                            <div class="row">
                                                <form id="submit<?= $action ?>" method="post" class="forms-sample" enctype="multipart/form-data">
                                                    <!-- Hidden Fields: only what is needed to identify the request.
                                                         Organisation / project / creator / amount are read from the database in submit_termloan_approval.php -->
                                                    <input type="hidden" name="parent_id" value="<?= (int) $id ?>">
                                                    <input type="hidden" name="status" value="<?= htmlspecialchars($apr_status) ?>">
                                                    <input type="hidden" name="stage" value="<?= (int) $apr_stage ?>">
                                                    <input type="hidden" name="action" value="<?= $action ?>">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                            <div class="form-group">
                                                                <label>
                                                                    <h5 class="fw-bolder m-0"><?= $data['label'] ?> Reason</h5>
                                                                </label>
                                                                <textarea class="form-control" id="<?= $action ?>message" name="message" rows="3" style="resize: none;" placeholder="Enter your message here..." required></textarea>
                                                                <div class="col-md-12" id="<?= $action ?>_error_div" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="<?= $action ?>_error_msg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <?php if ($action === 'hold') { ?>
                                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                                <div class="form-group">
                                                                    <label>
                                                                        <h5 class="fw-bolder m-0">Hold Days</h5>
                                                                    </label>
                                                                    <input type="number" id="holddays" name="hold_days" class="form-control" min="1" max="365" placeholder="Enter hold duration in days" onkeyup="this.value=this.value.replace(/[^0-9]/g,'')" required>
                                                                    <div class="col-md-12" id="error_days_div" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 12px;" id="error_days_msg"></strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php } ?>

                                                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 mt-3 p-0">
                                                            <input type="button"
                                                                class="btn btn-warning fw-bolder"
                                                                data-action="<?= $action ?>" onclick="tab_submit('<?= $action ?>',this)"
                                                                value="SUBMIT">
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <!-- approval section end -->

            <!-- ================= Approval Trail ================= -->
            <?php
            $history_data = mysqli_query($con, "SELECT sts_remark, message, `approve_date`, approved_by, ip_address FROM `" . AP_HIST_TABLE . "` WHERE `" . AP_H_REQ . "` = '$id' ORDER BY `id` DESC");
            if ($history_data && mysqli_num_rows($history_data) > 0) { $ti = 1; ?>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail:</h5>
                            </div>
                            <div class="panel-body p-1">
                                <div class="table-responsive fixed-table-container">
                                    <table class="table table-bordered table-fixed thead text-center" id="tl_trail" style="margin-bottom: 0px;">
                                        <thead class="bg-success">
                                            <tr>
                                                <th class="text-center">Sl.NO</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Action By</th>
                                                <th class="text-center">Message</th>
                                                <th class="text-center">Trail Date and Time</th>
                                                <th class="text-center">IP Address</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($hr = mysqli_fetch_object($history_data)) { ?>
                                                <tr>
                                                    <td><?= $ti++; ?></td>
                                                    <td><?= htmlspecialchars((string) $hr->sts_remark); ?></td>
                                                    <td><?= htmlspecialchars(strip_tags((string) getAllemployeedetails($con, $hr->approved_by))); ?></td>
                                                    <td><?= !empty($hr->message) ? nl2br(htmlspecialchars($hr->message)) : 'Not Available'; ?></td>
                                                    <td><?= !empty($hr->approve_date) ? date($datefomat . ' H:i:s', strtotime($hr->approve_date)) : 'Not Available'; ?></td>
                                                    <td><?= !empty($hr->ip_address) ? htmlspecialchars($hr->ip_address) : '-'; ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    // Approve / Hold / Recheck / Reject / Release (same flow as view_ledger_linking.php)
    // go to the list page - runs only once even if the popup callback, promise and timer all fire
    var tlRedirected = false;
    function tlGoToList() {
        if (tlRedirected) { return; }
        tlRedirected = true;
        window.location.href = "<?php echo $redirect_url; ?>";
    }

    function tab_submit(tab_name, button) {
        var tabLower = tab_name.toLowerCase();
        var msg = $.trim($('#' + tabLower + 'message').val());
        var rejform = $('#submit' + tabLower);

        if (!msg) {
            $('#' + tabLower + '_error_msg').html('Please Enter Message');
            $('#' + tabLower + '_error_div').show().delay(6000).fadeOut();
            $('#' + tabLower + 'message').css("border", "1px solid #ec1313").focus().delay(6000).queue(function (next) {
                $(this).css("border", "");
                next();
            });
            return false;
        }
        if (tabLower === 'hold') {
            var holdDays = $('#holddays').val();
            if (!holdDays || isNaN(holdDays) || parseInt(holdDays) <= 0 || parseInt(holdDays) > 365) {
                $('#error_days_msg').html('Please enter a valid number of hold days (1-365).');
                $("#error_days_div").show().delay(6000).fadeOut();
                $('#holddays').css("border", "1px solid #ec1313").focus().delay(6000).queue(function (next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
        }
        var plus_tabname = '';
        tab_name = tab_name.charAt(0).toUpperCase() + tab_name.slice(1);
        if (tab_name == 'Reject' || tab_name == 'Recheck') {
            plus_tabname += 'ed';
        } else if (tab_name == 'Approve' || tab_name == 'Release') {
            plus_tabname += 'd';
        }
        var $btn = $(button);
        $.ajax({
            url: "<?php echo $submit_url; ?>",
            type: 'POST',
            data: rejform.serialize(),
            beforeSend: function () {
                $btn.prop('disabled', true);
                $(".erp-loader").html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function (data) {
                $(".erp-loader").html('');
                data = $.trim(data);
                // server sends  1  |  3  |  2|<reason>
                var parts  = String(data).split('|');
                var code   = parts[0];
                var reason = parts.slice(1).join('|');
                $btn.prop('disabled', false);
                if (code == 1) {
                    var okPopup = swal({
                        title: 'Term Loan ' + tab_name + plus_tabname,
                        text: 'Successfully!',
                        type: 'success',
                        icon: 'success',
                        confirmButtonColor: '#DD6B55'
                    }, tlGoToList);                                   // SweetAlert v1: callback on OK
                    if (okPopup && typeof okPopup.then === 'function') {
                        okPopup.then(tlGoToList);                     // SweetAlert v2: promise
                    }
                    setTimeout(tlGoToList, 3000);                     // fallback - never stay on this page after a successful action
                } else if (code == 3) {
                    swal({
                        title: 'Already Actioned',
                        text: 'This request has already been actioned by someone else. The page will be refreshed.',
                        type: 'warning',
                        icon: 'warning',
                        confirmButtonColor: '#DD6B55'
                    }, function () {
                        location.reload();
                    });
                } else {
                    swal({
                        title: 'Error',
                        text: 'There was an error processing your request. Please try again.' + (reason ? '\n\nReason: ' + reason : (code != 2 ? '\n\nServer said: ' + String(data).substring(0, 300) : '')),
                        type: 'error',
                        icon: 'error',
                        confirmButtonColor: '#DD6B55'
                    }, function () {
                        location.reload();
                    });
                }
            },
            error: function () {
                $btn.prop('disabled', false);
                $(".erp-loader").html('');
                swal({
                    title: 'Error',
                    text: 'Unable to connect to the server at the moment. Please check your internet connection or contact the administrator if the issue persists.',
                    type: 'error',
                    icon: 'error',
                    confirmButtonColor: '#DD6B55'
                });
            }
        });
    }
</script>