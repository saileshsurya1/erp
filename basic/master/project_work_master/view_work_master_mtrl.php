<?php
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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$type = isset($_GET['type'])
    ? strtolower(trim($_GET['type']))
    : 'virtual_material';

$isWorkMaster = ($type === 'work_master');
$error_message = '';
$record = null;
$materials = [];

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

    $remark = $record['remark'] ?? '';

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

                View Work Master Details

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

    <!-- Work Master information -->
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

            <?php if ($isWorkMaster) { ?>

                <div class="row request-info-row">
                    <div class="col-md-4 col-sm-6">
                        <div class="info-item">
                            <label>Unique ID:</label>
                            <div><?php echo esc($unique_id ?: '-'); ?></div>
                        </div>
                    </div>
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
                </div>

                <div class="row request-info-row">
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
                            <label>Remark:</label>
                            <div><?php echo nl2br(esc($remark ?: '-')); ?></div>
                        </div>
                    </div>
                </div>

            <?php } else { ?>

                <div class="row request-info-row">
                    <div class="col-md-4 col-sm-6">
                        <div class="info-item">
                            <label>Unique ID:</label>
                            <div><?php echo esc($unique_id ?: '-'); ?></div>
                        </div>
                    </div>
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
                </div>

                <div class="row request-info-row">
                    <div class="col-md-4 col-sm-6">
                        <div class="info-item">
                            <label>Organisation:</label>
                            <div><?php echo esc($organisation_name ?: '-'); ?></div>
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
                            <label>Request Remark:</label>
                            <div><?php echo nl2br(esc($remark ?: '-')); ?></div>
                        </div>
                    </div>
                </div>

            <?php } ?>

        </div>
    </div>

    <!-- Material details -->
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

</section>
</div>

<script>
function download_excelpdf(option, id) {
    if (option === 1) {
        window.location.href =
            'view_work_master_list_pdf.php?mtrl=' + encodeURIComponent(id);
    }

    if (option === 2) {
        window.location.href =
            'view_work_master_list_excel.php?mtrl=' + encodeURIComponent(id);
    }
}

</script>

<?php require_once('../../new_footer.php'); ?>
