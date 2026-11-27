<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');

if (!function_exists('esc')) {
    function esc($value) {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}


if (!function_exists('wmGetSpGroupId')) {
    function wmGetSpGroupId($con, $menuId, $stageNo, $historyGroupId = 0) {
        if ((int)$historyGroupId > 0) {
            return (int)$historyGroupId;
        }

        $parentId = 0;
        $stmt = $con->prepare("SELECT id FROM module_approval_matrix WHERE menu_id = ? LIMIT 1");
        $stmt->bind_param('i', $menuId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$row) return 0;
        $parentId = (int)$row['id'];

        $stmt = $con->prepare("
            SELECT id, emp_type, is_parallel
            FROM module_approval_matrix_details
            WHERE parent_id = ? AND stage_no > ?
            ORDER BY stage_no ASC
            LIMIT 1
        ");
        $stmt->bind_param('ii', $parentId, $stageNo);
        $stmt->execute();
        $detail = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$detail) {
            $stmt = $con->prepare("
                SELECT id, emp_type, is_parallel
                FROM module_approval_matrix_details
                WHERE parent_id = ? AND stage_no = 0
                ORDER BY id ASC
                LIMIT 1
            ");
            $stmt->bind_param('i', $parentId);
            $stmt->execute();
            $detail = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        }

        if (!$detail || $detail['emp_type'] !== 'SP' || (int)$detail['is_parallel'] !== 3) {
            return 0;
        }

        $detailId = (int)$detail['id'];
        $stmt = $con->prepare("
            SELECT MIN(group_id) AS group_id
            FROM module_approval_matrix_sp_details
            WHERE parent_id = ?
        ");
        $stmt->bind_param('i', $detailId);
        $stmt->execute();
        $group = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return (int)($group['group_id'] ?? 0);
    }
}

if (!function_exists('workMasterStatusText')) {
    function workMasterStatusText($status) {
        switch ((int)$status) {
            case 0:
            case 2: return 'Pending';
            case 1: return 'Approved';
            case 3: return 'Recheck';
            case 4: return 'Hold';
            case 6: return 'Rejected';
            default: return 'Unknown';
        }
    }
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$type = isset($_GET['type'])
    ? strtolower(trim($_GET['type']))
    : 'virtual_material';

$isWorkMaster = ($type === 'work_master');
$isApprovalPage = (
    $isWorkMaster &&
    isset($_GET['page_name']) &&
    $_GET['page_name'] === 'approval'
);

$sessionid = (int)($_SESSION['ERP_SESS_ID'] ?? 0);

$error_message = '';
$record = null;
$materials = [];
$historyRecords = [];
$approver = [];
$qry = false;
$deptid = 0;
$menuid = 0;

if (!in_array($type, ['virtual_material', 'work_master'], true)) {
    $error_message = 'Invalid view type.';
} elseif ($id <= 0) {
    $error_message = 'Invalid request ID.';
} else {
    $sql = "
        SELECT
            x.*,
            p.pname AS project_name,
            o.organisation AS organisation_name,
            me.fullname AS creator_name
        FROM prj_work_master x
        LEFT JOIN prj_project p
            ON p.id = x.project_id
        LEFT JOIN prj_organisation o
            ON o.id = x.org_id
        LEFT JOIN mstr_emp me
            ON me.id = x.created_by
        WHERE x.id = ?
        LIMIT 1
    ";

    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $record = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if (!$record) {
        $error_message = 'Record not found.';
    }
}

if ($record) {
    $unique_id = $record['unique_id'] ?? '';
    $project_id = (int)($record['project_id'] ?? 0);
    $project_name = $record['project_name'] ?? '';
    $org_id = (int)($record['org_id'] ?? 0);
    $organisation_name = $record['organisation_name'] ?? '';
    $created_by = (int)($record['created_by'] ?? 0);
    $created_by_name = $record['creator_name'] ?? '';

    if ($created_by_name === '' && $created_by > 0) {
        $created_by_name = getAllemployeedetails($con, $created_by);
    }

    $created_on_raw = $record['created_on'] ?? '';
    $created_on = $created_on_raw !== ''
        ? date('d-m-Y H:i:s', strtotime($created_on_raw))
        : '-';

    $status = (int)($record['status'] ?? -1);
    $stage_no = (int)($record['stage'] ?? 0);
    $remark = $record['remark'] ?? '';

    /*
     * Load child material rows for BOTH the normal Virtual Material view
     * and the Work Master approver view. The approval page uses the same
     * parent record ID and prj_work_material.work_master_id relationship.
     */
    {
        $materialSql = "
            SELECT
                wm.alias,
                wm.hsn_code,
                wm.uom,
                pm.material_name
            FROM prj_work_material wm
            LEFT JOIN prj_material pm
                ON pm.id = wm.material_id
            WHERE wm.work_master_id = ?
            ORDER BY wm.id ASC
        ";

        $stmt = mysqli_prepare($con, $materialSql);
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);

        $materialResult = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($materialResult)) {
            $materials[] = $row;
        }

        mysqli_stmt_close($stmt);
    }

    /*
     * Approval history.
     */
    $historySql = "
        SELECT
            h.id,
            h.work_master_id,
            h.action,
            h.status,
            h.remark,
            h.action_by,
            h.action_on,
            me.fullname AS action_by_name
        FROM project_work_master_history h
        LEFT JOIN mstr_emp me
            ON me.id = h.action_by
        WHERE h.work_master_id = ?
        ORDER BY h.id DESC
    ";

    $stmt = mysqli_prepare($con, $historySql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    $historyResult = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_object($historyResult)) {
        $historyRecords[] = $row;
    }

    mysqli_stmt_close($stmt);

    /*
     * Dynamic approval is initialized only on the approval page.
     */
    if ($isApprovalPage) {
        $approvalMenuUrl = 'master/work_master/work_master_aprvl_list.php';
        $menuid = (int)getMenuById($con, $approvalMenuUrl);
        $deptid = getdeptid($con, $created_by);

        $appr_code = ($status === 1) ? 'post' : 'during';
        $appr_code_sql = mysqli_real_escape_string($con, $appr_code);

        $qry = mysqli_query(
            $con,
            "SELECT name, apprv_type, apprv_code, color
             FROM approval_layout
             WHERE apprv_code = '$appr_code_sql'
             ORDER BY name"
        );

        $approverDetails = '';

        if ($status == 4) {
            foreach ($historyRecords as $historyItem) {
                if (!empty($historyItem->action_by)) {
                    $approverDetails = (string)$historyItem->action_by;
                    break;
                }
            }
        } else {
            // Resolve the active SP group when the initial history row has NULL group_id.
            $lastHistoryGroupId = 0;
            $groupStmt = $con->prepare("
                SELECT group_id
                FROM project_work_master_history
                WHERE work_master_id = ?
                ORDER BY id DESC
                LIMIT 1
            ");
            $groupStmt->bind_param('i', $id);
            $groupStmt->execute();
            $groupRow = $groupStmt->get_result()->fetch_assoc();
            $groupStmt->close();

            if ($groupRow) {
                $lastHistoryGroupId = (int)($groupRow['group_id'] ?? 0);
            }

            $spGroupId = wmGetSpGroupId($con, $menuid, $stage_no, $lastHistoryGroupId);

            $approverDetails = checkbutton(
                $con,
                $menuid,
                $stage_no,
                $status,
                $project_id,
                0,
                $deptid,
                '',
                'project_work_master_history',
                'work_master_id',
                $id,
                'action_by',
                'status',
                $created_by,
                'stage',
                $org_id,
                'group_id',
                $spGroupId
            );
        }

        if (is_array($approverDetails)) {
            $approver = $approverDetails;
        } elseif (trim((string)$approverDetails) !== '') {
            $approver = explode(',', (string)$approverDetails);
        }

        $approver = array_map('intval', $approver);
    } else {
        $menuid = (int)getMenuById(
            $con,
            'master/manage_material/virtual_mtrl_list.php'
        );
    }
}
?>

<title>
    <?php echo $isWorkMaster ? 'View Work Master' : 'View Virtual Material'; ?>
</title>

<style>
.request-info-body {
    padding: 12px 16px !important;
}
.request-info-row {
    margin-bottom: 10px;
}
.request-info-row:last-child {
    margin-bottom: 0;
}
.info-item label {
    display: block;
    margin-bottom: 3px;
    font-weight: 600;
}
.info-item div {
    overflow-wrap: anywhere;
    line-height: 1.4;
}
.approval-reason {
    resize: vertical;
}
@media (max-width: 767px) {
    .request-info-row [class*="col-"] {
        margin-bottom: 10px;
    }
}
</style>

<div id="page-wrapper">
<section class="top-sec">

<?php if ($error_message !== '') { ?>

    <div class="alert alert-danger">
        <?php echo esc($error_message); ?>
    </div>

<?php } else { ?>

    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

            <h4 class="alert-success p-2 text-center">

                <?php
                echo $isWorkMaster
                    ? 'View Work Master Details'
                    : 'View Virtual Material Details';
                ?>

                <span class="pull-right">

                    <a class="btn btn-social-icon"
                           title="Download PDF"
                           onclick="download_excelpdf(1, <?php echo $id; ?>)">
                            <i class="fa-solid fa-file-pdf"
                               style="color:#c12f2f"></i>
                        </a>

                        <a class="btn btn-social-icon"
                           title="Download Excel"
                           onclick="download_excelpdf(2, <?php echo $id; ?>)">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg"
                               style="color:#28c76f"></i>
                        </a>

                    <a href="#"
                       onclick="if(document.referrer){location.href=document.referrer;}else{history.back();}return false;">
                        <i class="fa-solid fa-square-left fa-lg"></i>
                    </a>

                </span>
            </h4>

        </div>
    </div>

    <!-- Request / Work Master information -->
    <div class="panel panel-default">

        <div class="panel-heading bg-dark">
            <h5 class="m-0">
                <b>
                    <?php echo $isWorkMaster
                        ? 'Work Master Information'
                        : 'Request Information'; ?>
                </b>
            </h5>
        </div>

        <div class="panel-body request-info-body">

            <div class="row request-info-row">

                <div class="col-md-4 col-sm-6">
                    <div class="info-item">
                        <label>Unique ID:</label>
                        <div><?php echo esc($unique_id ?: '-'); ?></div>
                    </div>
                </div>

                <?php if ($isWorkMaster) { ?>

                    <div class="col-md-4 col-sm-6">
                        <div class="info-item">
                            <label>Project Name:</label>
                            <div><?php echo esc($project_name ?: '-'); ?></div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="info-item">
                            <label>Organisation:</label>
                            <div><?php echo esc($organisation_name ?: '-'); ?></div>
                        </div>
                    </div>

                <?php } else { ?>

                    <div class="col-md-4 col-sm-6">
                        <div class="info-item">
                            <label>Project ID:</label>
                            <div><?php echo esc($project_name ?: '-'); ?></div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="info-item">
                            <label>Created By:</label>
                            <div><?php echo esc($created_by_name ?: '-'); ?></div>
                        </div>
                    </div>

                <?php } ?>

            </div>

            <div class="row request-info-row">

                <?php if ($isWorkMaster) { ?>

                    <div class="col-md-4 col-sm-6">
                        <div class="info-item">
                            <label>Created By:</label>
                            <div><?php echo esc($created_by_name ?: '-'); ?></div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="info-item">
                            <label>Created On:</label>
                            <div><?php echo esc($created_on); ?></div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="info-item">
                            <label>Current Stage:</label>
                            <div><?php echo esc($stage_no); ?></div>
                        </div>
                    </div>

                <?php } else { ?>

                    <div class="col-md-4 col-sm-6">
                        <div class="info-item">
                            <label>Created On:</label>
                            <div><?php echo esc($created_on); ?></div>
                        </div>
                    </div>

                    <div class="col-md-8 col-sm-6">
                        <div class="info-item">
                            <label>Request Remark:</label>
                            <div><?php echo nl2br(esc($remark ?: '-')); ?></div>
                        </div>
                    </div>

                <?php } ?>

            </div>

            <?php if ($isWorkMaster) { ?>

                <div class="row request-info-row">

                    <div class="col-md-4 col-sm-6">
                        <div class="info-item">
                            <label>Status:</label>
                            <div><?php echo esc(workMasterStatusText($status)); ?></div>
                        </div>
                    </div>

                    <div class="col-md-8 col-sm-6">
                        <div class="info-item">
                            <label>Remark:</label>
                            <div><?php echo nl2br(esc($remark ?: '-')); ?></div>
                        </div>
                    </div>

                </div>

            <?php } ?>

        </div>
    </div>

    <!-- Material details are required on both Virtual Material and approver pages -->
    <?php { ?>

        <div class="panel panel-default">

            <div class="panel-heading bg-dark">
                <h5 class="m-0"><b><?php echo $isWorkMaster ? 'Work Master Material Details' : 'Virtual Material Details'; ?></b></h5>
            </div>

            <div class="panel-body">
                <div class="table-responsive">

                    <table class="table table-striped table-bordered table-hover">

                        <thead>
                            <tr class="bg-success">
                                <th>Sl. No.</th>
                                <th>Material Name</th>
                                <th>Alias</th>
                                <th>HSN Code</th>
                                <th>UOM</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if ($materials) { ?>

                            <?php $sl = 0; ?>

                            <?php foreach ($materials as $material) { ?>

                                <?php
                                $sl++;
                                $materialName = !empty($material['material_name'])
                                    ? $material['material_name']
                                    : ($material['alias'] ?? '');
                                ?>

                                <tr>
                                    <td><?php echo $sl; ?></td>
                                    <td><?php echo esc($materialName); ?></td>
                                    <td><?php echo esc($material['alias'] ?? ''); ?></td>
                                    <td><?php echo esc($material['hsn_code'] ?? ''); ?></td>
                                    <td><?php echo esc($material['uom'] ?? ''); ?></td>
                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="5" class="text-center">
                                    No material details found.
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    <?php } ?>

    <!-- Dynamic approval: ONLY on Work Master approval page -->
    <?php if ($isApprovalPage) { ?>

        <div class="row">
            <div class="col-lg-12" id="approval-container">

                <div class="panel panel-default">

                    <?php
                    $canApprove =
                        in_array($sessionid, $approver, true) &&
                        in_array($status, [0, 2, 4], true) &&
                        ($qry instanceof mysqli_result);
                    ?>

                    <?php if ($canApprove) { ?>

                        <div class="panel-heading clearfix p-1 bg-dark">

                            <div class="nav nav-pills">

                                <?php
                                mysqli_data_seek($qry, 0);

                                while ($layout = mysqli_fetch_assoc($qry)) {

                                    $layoutName = $layout['name'];

                                    $showLayout = ($status == 4)
                                        ? ($layoutName === 'Release')
                                        : ($layoutName !== 'Release');

                                    if (!$showLayout) {
                                        continue;
                                    }
                                ?>

                                    <a class="btn"
                                       href="#tab_<?php echo esc($layoutName); ?>"
                                       role="button"
                                       data-toggle="tab"
                                       style="background-color:<?php echo esc($layout['color'] ?? '#777'); ?>;color:white">
                                        <?php echo esc($layoutName); ?>
                                    </a>

                                <?php } ?>

                            </div>
                        </div>

                        <div class="panel-body p-1">
                            <div class="tab-content p-0">

                                <?php
                                mysqli_data_seek($qry, 0);

                                while ($layoutForm = mysqli_fetch_assoc($qry)) {

                                    $tabName = $layoutForm['name'];

                                    $showLayout = ($status == 4)
                                        ? ($tabName === 'Release')
                                        : ($tabName !== 'Release');

                                    if (!$showLayout) {
                                        continue;
                                    }
                                ?>

                                    <div class="tab-pane fade"
                                         id="tab_<?php echo esc($tabName); ?>">

                                        <form method="post"
                                              class="forms-sample"
                                              id="submit<?php echo esc($tabName); ?>Form">

                                            <div class="row">

                                                <?php if ($tabName === 'Hold') { ?>

                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                                        <div class="form-group">

                                                            <label>Hold Days</label>

                                                            <input type="number"
                                                                   class="form-control"
                                                                   name="hold_days"
                                                                   id="hold_days"
                                                                   min="1">

                                                            <div id="hold_days_error"
                                                                 style="display:none;color:red">
                                                                Please enter a valid number of days.
                                                            </div>

                                                        </div>
                                                    </div>

                                                <?php } ?>

                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                                                    <div class="form-group">

                                                        <label for="<?php echo esc($tabName); ?>">
                                                            <h5 class="fw-bolder m-0">
                                                                <?php echo esc($tabName); ?> Reason
                                                            </h5>
                                                        </label>

                                                        <textarea class="form-control approval-reason"
                                                                  name="<?php echo esc($tabName); ?>"
                                                                  id="<?php echo esc($tabName); ?>"
                                                                  rows="3"
                                                                  required
                                                                  placeholder="Mention briefly why you want to <?php echo esc($tabName); ?> it"></textarea>

                                                        <div id="<?php echo esc($tabName); ?>_error"
                                                             style="display:none;color:red">
                                                            Please enter a message.
                                                        </div>

                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">

                                                    <input type="hidden"
                                                           name="main_id"
                                                           value="<?php echo $id; ?>">

                                                    <input type="hidden"
                                                           name="menuid"
                                                           value="<?php echo (int)$menuid; ?>">

                                                    <input type="hidden"
                                                           name="apval_status"
                                                           value="<?php echo $status; ?>">

                                                    <input type="hidden"
                                                           name="creator"
                                                           value="<?php echo $created_by; ?>">

                                                    <input type="hidden"
                                                           name="stage_no"
                                                           value="<?php echo $stage_no; ?>">

                                                    <input type="hidden"
                                                           name="prj_name"
                                                           value="<?php echo $project_id; ?>">

                                                    <input type="hidden"
                                                           name="orgid"
                                                           value="<?php echo $org_id; ?>">

                                                    <input type="hidden"
                                                           name="dynamic_button"
                                                           value="<?php echo esc($tabName); ?>">

                                                    <button type="button"
                                                            class="btn btn-success mt-4"
                                                            onclick="tab_submit('<?php echo esc($tabName); ?>')">
                                                        Submit
                                                    </button>

                                                </div>

                                            </div>
                                        </form>
                                    </div>

                                <?php } ?>

                            </div>
                        </div>

                    <?php } elseif (in_array($status, [0, 2, 4], true)) { ?>

                        <div class="panel-body">
                            Approval actions are not available for your account
                            or approval is not assigned at this stage.
                        </div>

                    <?php } ?>

                </div>
            </div>
        </div>

    <?php } ?>

    <!-- Approval history -->
    <?php if ($historyRecords) { ?>

        <div class="panel panel-default">

            <div class="panel-heading bg-dark">
                <h5 class="m-0"><b>Approval Trail</b></h5>
            </div>

            <div class="panel-body">
                <div class="table-responsive">

                    <table class="table table-striped table-bordered table-hover">

                        <thead>
                            <tr class="bg-success">
                                <th>Sl. No.</th>
                                <th>Action</th>
                                <!-- Status column removed as requested. -->
                                <!-- <th>Stage</th> -->
                                <th>Action By</th>
                                <th>Action Date &amp; Time</th>
                                <th>Remark</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php $sl = 0; ?>

                        <?php foreach ($historyRecords as $history) { ?>

                            <?php $sl++; ?>

                            <tr>
                                <td><?php echo $sl; ?></td>
                                <td>
                                    <?php
                                    $historyAction = trim((string)($history->action ?? ''));
                                   
                                    if (
                                        $historyAction === '' ||
                                        strtolower($historyAction) === '0' ||
                                        strtolower($historyAction) === 'created'
                                    ) {
                                        $historyAction = 'Request Raised';
                                    }
                                    echo esc($historyAction);
                                    ?>
                                </td>
                             <td>
                                    <?php
                                    echo esc(
                                        $history->action_by_name
                                            ?: (
                                                !empty($history->action_by)
                                                    ? 'Employee ID: ' . $history->action_by
                                                    : '-'
                                            )
                                    );
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    echo !empty($history->action_on)
                                        ? esc(date(
                                            'd-m-Y H:i:s',
                                            strtotime($history->action_on)
                                        ))
                                        : '-';
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    echo !empty($history->remark)
                                        ? nl2br(esc($history->remark))
                                        : '-';
                                    ?>
                                </td>
                            </tr>

                        <?php } ?>

                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    <?php } ?>

<?php } ?>

</section>
</div>

<script>
function download_excelpdf(option, id) {
    if (option === 1) {
        window.location.href =
            'view_virtual_mtrl_pdf.php?mtrl=' + encodeURIComponent(id);
    }

    if (option === 2) {
        window.location.href =
            'view_virtual_mtrl_excel.php?mtrl=' + encodeURIComponent(id);
    }
}

function tab_submit(tab_name) {
    var form = $('#submit' + tab_name + 'Form');
    var message = $.trim($('#' + tab_name).val() || '');
    var errorDiv = $('#' + tab_name + '_error');

    if (tab_name === 'Hold') {
        var days = $('#hold_days').val();

        if (days === '' || isNaN(days) || parseInt(days, 10) <= 0) {
            $('#hold_days_error').show();
            $('#hold_days').focus();
            return false;
        }

        $('#hold_days_error').hide();
    }

    if (message === '') {
        errorDiv.text('Please enter a message.').show();
        $('#' + tab_name).focus();
        return false;
    }

    errorDiv.hide();

    $.ajax({
        url: '../work_master/work_master_approval_ajax.php',
        type: 'POST',
        data: form.serialize() + '&action=' + encodeURIComponent(tab_name),

        beforeSend: function() {
            $('#approval-container').css('opacity', '0.6');
        },

        success: function(response) {
            if ($.trim(response) === '1') {
                if (typeof swal === 'function') {
                    swal({
                        title: 'Work Master ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success'
                    }, function() {
                        <?php if (isset($_GET['types']) && $_GET['types'] === 'pending') { ?>
                            window.location.href =
                                '../../approvals/pendingapprovals.php';
                        <?php } else { ?>
                            window.location.href =
                                '../work_master/work_master_aprvl_list.php';
                        <?php } ?>
                    });
                } else {
                    alert('Successfully ' + tab_name + '!');
                    window.location.reload();
                }
            } else {
                alert(
                    'Approval failed. Server response: ' +
                    $.trim(response)
                );
                window.location.reload();
            }
        },

        error: function() {
            alert(
                'Approval AJAX request failed. ' +
                'Please verify the Work Master approval AJAX path.'
            );
            $('#approval-container').css('opacity', '1');
        }
    });
}
</script>

<?php require_once('../../new_footer.php'); ?>
