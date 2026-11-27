<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
// 12-11-2026 start by sailesh
require_once('rate_helpers.php');
// 12-11-2026 end by sailesh
require_once '../../new_header.php';
date_default_timezone_set("Asia/Calcutta");

$sessionid = $_SESSION['ERP_SESS_ID'] ?? 0;
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "<script>alert('Invalid operator rate request ID'); window.location.href='All_individual_Operator_rate.php';</script>";
    exit;
}

$query = "SELECT a.*, b.organisation, c.pname, d.spname, e.distname, f.blockname,
                 g.operatorname, g.operatorid AS optr_code, h.sname, j.gpname,
                 emp.fullname AS created_by_name
          FROM fin_individual_operator_rate a
          LEFT JOIN prj_organisation b ON a.organisation_id = b.id
          LEFT JOIN prj_project c ON a.projectid = c.id
          LEFT JOIN prj_subproject d ON a.subprojectid = d.id
          LEFT JOIN prj_district e ON a.distid = e.id
          LEFT JOIN prj_block f ON a.blockid = f.id
          LEFT JOIN prj_optr_master g ON (a.operatorid = g.id OR a.operatorid = g.operatorid)
          LEFT JOIN prj_state h ON a.stateid = h.id
          LEFT JOIN prj_gpanchayat j ON a.gpid = j.id
          LEFT JOIN mstr_emp emp ON a.created_by = emp.id
          WHERE a.id = '" . mysqli_real_escape_string($con, $id) . "' LIMIT 1";

$result = mysqli_query($con, $query);
if (!$result || mysqli_num_rows($result) === 0) {
    echo "<script>alert('Operator rate request not found'); window.location.href='All_individual_Operator_rate.php';</script>";
    exit;
}

$optr_data = mysqli_fetch_object($result);

$status_badge = 'label-warning';
$status_text = 'Pending';
if ($optr_data->aprvstatus == 1) {
    $status_badge = 'label-success';
    $status_text = 'Approved';
} elseif ($optr_data->aprvstatus == 6) {
    $status_badge = 'label-danger';
    $status_text = 'Rejected';
} elseif ($optr_data->aprvstatus == 4) {
    $status_badge = 'label-info';
    $status_text = 'Hold';
} elseif ($optr_data->aprvstatus == 3) {
    $status_badge = 'label-primary';
    $status_text = 'Recheck';
} elseif ($optr_data->aprvstatus == 2) {
    $status_badge = 'label-warning';
    $status_text = 'In Process';
}

$menuurl = 'finance/individual_Operator_rate/Pending_individual_Operator_rate.php';
$menuid = getMenuById($con, $menuurl);
$dept_id = getdeptid($con, $optr_data->created_by);
$stage_no = !empty($optr_data->aprvl_stage_no) ? (int)$optr_data->aprvl_stage_no : 0;


if (!empty($menuid) && !empty($sessionid)) {
    $group_id_nm = 'group_id';
    $details_table = 'fin_individual_operator_rate_approval_details';
    $where = "rate_req_id = '$id' ORDER BY `id` DESC LIMIT 1";
    $group_id = getDbResult($con, $group_id_nm, $details_table, $where);
    $action_buttons = checkbutton($con, $menuid, $stage_no, $optr_data->aprvstatus, $optr_data->projectid, $optr_data->subprojectid, $dept_id, $optr_data->optrrate, $details_table, 'rate_req_id', $id, 'approvedby', 'approvalstatus', $optr_data->created_by, 'stage_no', $optr_data->organisation_id, $group_id_nm, $group_id);
    
    $approver = explode(',', $action_buttons);

    $appr_code = ($optr_data->aprvstatus == 1) ? "post" : "during";
    $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
    
}
?>

<title>Operator Rate Request Details : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.min.js"></script>

<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success fw-bolder p-3 text-center">
                Individual Operator Rate Request
                <span class="float-right list_icon mt-1">
                    <!-- 11-10-2026 start by sailesh -->
                    <!-- 12-11-2026 start by sailesh -->
                    <?php if (canShowRenewButton($optr_data->aprvstatus, $optr_data->created_by, $sessionid, $optr_data->is_renew, $optr_data->todate)) { ?>
                    <!-- 12-11-2026 end by sailesh -->
                        <a href="renew_optr_rate.php?id=<?php echo $id; ?>" class="btn btn-warning btn-xs mr-2" style="color:white;"><i class="fa fa-refresh"></i> Renew</a>
                    <?php } ?>
                    <!-- 11-10-2026 end by sailesh -->
                    <!-- START: 25-09-2026 -->
                    <a href="view_individual_operator_rate_pdf.php?id=<?php echo $id; ?>" target="_blank" class="btn btn-danger btn-xs mr-2" style="color:white;"><i class="fa fa-file-pdf"></i> Download PDF</a>
                    <a href="view_individual_operator_rate_excel.php?id=<?php echo $id; ?>" target="_blank" class="btn btn-info btn-xs mr-2" style="color:white;"><i class="fa fa-file-excel"></i> Download Excel</a>
                    <!-- END: 25-09-2026 -->
                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                </span>
            </h4>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark text-white">
                    <h5 class="fw-bolder m-0"><i class="fa fa-file-text-o"></i> Operator Rate Information</h5>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Request ID:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($optr_data->uniqueid); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Organisation:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($optr_data->organisation ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Project:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($optr_data->pname ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Sub-project:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($optr_data->spname ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">State:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($optr_data->sname ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">District:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($optr_data->distname ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Block:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($optr_data->blockname ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Gram Panchayat:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($optr_data->gpname ?? 'N/A'); ?></p>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Operator:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($optr_data->operatorname ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Operator Code:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars($optr_data->optr_code ?? ($optr_data->operatorid ?? 'N/A')); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Requested Rate:</label>
                            <h4 class="m-0 text-primary font-weight-bold">₹<?php echo number_format((float)($optr_data->optrrate ?? 0), 2); ?></h4>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="text-muted">Approval Status:</label>
                            <p class="m-0"><span class="label <?php echo $status_badge; ?>" style="font-size:14px;"><?php echo $status_text; ?></span></p>
                        </div>

                    </div>
                    <div class="row mt-2">
                        <!-- 12-11-2026 start by sailesh -->
                        <div class="col-md-3 col-sm-6 mt-2">
                            <label class="text-muted">From Date:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars(formatMonthYearDisplay($optr_data->fromdate ?? '', 'N/A')); ?></p>
                        </div>
                        <div class="col-md-3 col-sm-6 mt-2">
                            <label class="text-muted">To Date:</label>
                            <p class="font-weight-bold"><?php echo htmlspecialchars(formatMonthYearDisplay($optr_data->todate ?? '', 'N/A')); ?></p>
                        </div>
                        <!-- 12-11-2026 end by sailesh -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-info" style="border-color:#17a2b8;">
                <div class="panel-heading text-white" style="background:#17a2b8;">
                    <h5 class="fw-bolder m-0"><i class="fa fa-info-circle"></i> Request Details</h5>
                </div>
                <div class="panel-body">
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-muted font-weight-bold">Created By:</label>
                                <p class="form-control-static bg-light p-2 border rounded">
                                    <i class="fa fa-user"></i> <?php echo htmlspecialchars($optr_data->created_by_name ?? 'N/A'); ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-muted font-weight-bold">Created Date:</label>
                                <p class="form-control-static bg-light p-2 border rounded">
                                    <?php echo !empty($optr_data->created_on) ? date('d-m-Y H:i:s', strtotime($optr_data->created_on)) : 'N/A'; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-muted font-weight-bold">Current Stage:</label>
                                <p class="form-control-static bg-light p-2 border rounded">
                                    <?php echo (!empty($optr_data->aprvl_stage_no) && $optr_data->aprvl_stage_no > 0) ? 'Stage ' . (int)$optr_data->aprvl_stage_no : 'Initial'; ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-1">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="text-muted font-weight-bold text-danger">Request Message:</label>
                                <div class="p-3 bg-light border rounded" style="font-size:14px;">
                                    <?php echo nl2br(htmlspecialchars($optr_data->message ?? 'No remarks provided')); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approval Action Panel -->
    <?php
     $approved_by = getDbResult($con, 'approvedby', 'fin_individual_operator_rate_approval_details', "rate_req_id = '$id' ORDER BY `id` DESC LIMIT 1");
     if (in_array($sessionid, $approver) && ($optr_data->aprvstatus == 0 || $optr_data->aprvstatus == 2 || $optr_data->aprvstatus == 4)) { ?>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading_action">
                <div class="panel panel-default">

                    <!-- ACTION BUTTONS -->
                    <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                            <div class="nav nav-pills">

                                <?php while ($f_btn = mysqli_fetch_array($qry)) { ?>

                                    <?php
                                    $optr_data->aprvstatus;
                                    if ($optr_data->aprvstatus != 4 && $f_btn['name'] != "Release") {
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
                                    } elseif (
                                        $f_btn['name'] == "Release" &&
                                        $optr_data->aprvstatus == 4 &&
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
                                                    value="<?php echo $id; ?>"
                                                    name="parent_id"
                                                    id="parent_id">

                                                <input type="hidden"
                                                    name="menu_id"
                                                    value="<?php echo $menuid; ?>"
                                                    id="menu_id">

                                                <input type="hidden"
                                                    name="apval_status"
                                                    value="<?php echo $optr_data->aprvstatus; ?>"
                                                    id="apval_status">

                                                <input type="hidden"
                                                    name="created_by"
                                                    value="<?php echo $optr_data->created_by; ?>"
                                                    id="created_by">

                                                <input type="hidden"
                                                    name="stage_no"
                                                    value="<?php echo $optr_data->aprvl_stage_no; ?>"
                                                    id="stage_no">

                                                <input type="hidden"
                                                    name="req_amntt"
                                                    value="<?php echo $optr_data->optrrate; ?>"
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

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark text-white">
                    <h5 class="fw-bolder m-0"><i class="fa fa-history"></i> Approval & Activity Trail</h5>
                </div>
                <div class="panel-body">
                    <?php
                    // 11-10-2026 start by sailesh
                    $trail_req_ids = [(int)$id];
                    $prev_rates_sql = mysqli_query($con, "SELECT id FROM fin_individual_operator_rate WHERE operatorid = '" . mysqli_real_escape_string($con, $optr_data->operatorid) . "' AND organisation_id = '" . mysqli_real_escape_string($con, $optr_data->organisation_id) . "' AND projectid = '" . mysqli_real_escape_string($con, $optr_data->projectid) . "' AND subprojectid = '" . mysqli_real_escape_string($con, $optr_data->subprojectid) . "' AND stateid = '" . mysqli_real_escape_string($con, $optr_data->stateid) . "' AND distid = '" . mysqli_real_escape_string($con, $optr_data->distid) . "' AND blockid = '" . mysqli_real_escape_string($con, $optr_data->blockid) . "' AND gpid = '" . mysqli_real_escape_string($con, $optr_data->gpid) . "' AND id <= '$id' ORDER BY id ASC");
                    if ($prev_rates_sql && mysqli_num_rows($prev_rates_sql) > 0) {
                        while ($pr_row = mysqli_fetch_object($prev_rates_sql)) {
                            $trail_req_ids[] = (int)$pr_row->id;
                        }
                    }
                    $trail_req_ids = array_values(array_unique(array_filter($trail_req_ids)));
                    $trail_req_ids_str = implode(',', $trail_req_ids);

                    $trail_sql = mysqli_query($con, "SELECT h.*, e.fullname, r.uniqueid AS req_uniqueid, r.optrrate AS req_rate, r.fromdate AS req_fromdate, r.todate AS req_todate, r.is_renew AS req_is_renew FROM fin_individual_operator_rate_approval_details h LEFT JOIN mstr_emp e ON e.id = h.approvedby LEFT JOIN fin_individual_operator_rate r ON r.id = h.rate_req_id WHERE h.rate_req_id IN ($trail_req_ids_str) ORDER BY h.id ASC");
                    if ($trail_sql && mysqli_num_rows($trail_sql) > 0) {
                    ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <thead class="bg-success text-white">
                                    <tr>
                                        <th class="text-center" style="width:60px;">#</th>
                                        <th class="text-center">Request ID</th>
                                        <th class="text-center">Rate (₹)</th>
                                        <th class="text-center">From Date</th>
                                        <th class="text-center">To Date</th>
                                        <th class="text-center">Status / Action</th>
                                        <th class="text-center">Action By</th>
                                        <th class="text-center">Message / Comments</th>
                                        <th class="text-center">Date & Time</th>
                                        <th class="text-center">IP Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $t_i = 1;
                                    while ($t_row = mysqli_fetch_object($trail_sql)) {
                                        $is_prev_trail = ((int)$t_row->rate_req_id !== (int)$id);
                                        $req_label = !empty($t_row->req_uniqueid) ? $t_row->req_uniqueid : ('#' . $t_row->rate_req_id);
                                        // 12-11-2026 start by sailesh
                                        $t_from = formatMonthYearDisplay($t_row->req_fromdate ?? '', 'N/A');
                                        $t_to   = formatMonthYearDisplay($t_row->req_todate ?? '', 'N/A');
                                        // 12-11-2026 end by sailesh
                                    ?>
                                        <tr>
                                            <td class="text-center"><?php echo $t_i++; ?></td>
                                            <td class="text-center">
                                                <?php echo htmlspecialchars($req_label); ?>
                                                <?php if ($is_prev_trail) { ?>
                                                    <span class="label label-default" style="margin-left:4px;">Previous</span>
                                                <?php } else { ?>
                                                    <span class="label label-info" style="margin-left:4px;">Current</span>
                                                <?php } ?>
                                            </td>
                                            <td class="text-center">₹<?php echo number_format((float)($t_row->req_rate ?? 0), 2); ?></td>
                                            <td class="text-center"><?php echo $t_from; ?></td>
                                            <td class="text-center"><?php echo $t_to; ?></td>
                                            <td class="text-center"><b><?php echo htmlspecialchars($t_row->remark ?? 'Action'); ?></b></td>
                                            <td class="text-center"><?php echo htmlspecialchars($t_row->fullname ?? 'Approver'); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($t_row->aprvl_msg ?? ''); ?></td>
                                            <td class="text-center"><?php echo !empty($t_row->created_on) ? date('d-m-Y H:i:s', strtotime($t_row->created_on)) : 'N/A'; ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($t_row->ip_address ?? 'N/A'); ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } else { ?>
                        <p class="text-muted p-2">No activity records found for this request.</p>
                    <?php }
                    // 11-10-2026 end by sailesh
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('../../new_footer.php'); ?>

<script>
    function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var form = $('#submit' + tab_name + 'Form');

        if (tab_name === 'Hold') {
            var holdDays = $('#hold_days').val();
            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                $('#hold_days').css('border', '2px solid #ec1313').focus();
                $('#Hold_error').text('Please enter a valid number of hold days.').show();
                return false;
            }
        }

        if (!msg || msg.trim() === '') {
            $('#' + tab_name).css('border', '2px solid #ec1313').focus();
            errorDiv.text('Please enter remarks.').show();
            return false;
        }

        $.ajax({
            url: 'submit_individual_operator_rate_approval.php',
            type: 'POST',
            data: form.serialize() + '&action=' + tab_name,
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'Action Processed',
                        text: 'Successfully completed ' + tab_name + ' action!',
                        type: 'success',
                        confirmButtonColor: '#28a745'
                    }, function() {
                        window.location.href = 'Pending_individual_Operator_rate.php';
                    });
                } else {
                    swal({
                        title: 'Error',
                        text: 'Failed to process action. Please try again.',
                        type: 'error'
                    });
                }
            },
            error: function() {
                swal({
                    title: 'Error',
                    text: 'Server connection failed.',
                    type: 'error'
                });
            }
        });
    }
</script>