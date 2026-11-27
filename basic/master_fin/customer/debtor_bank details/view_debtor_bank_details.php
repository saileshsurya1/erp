<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

$sessionid = mysqli_real_escape_string($con, $_SESSION['ERP_SESS_ID'] ?? 0);
$id = (int) ($_GET['id'] ?? 0);

// debtor_bank_details.status
$statusMap = [
    -1 => ['Pending Approval', 'label-warning'],
    0  => ['Pending Approval', 'label-warning'],
    1  => ['Finally Approved', 'label-success'],
    2  => ['Initially Approved', 'label-info'],
    3  => ['Cancel', 'label-danger'],
];

// approval menu url of this module
$menuurl = 'master_fin/customer/debtor_bank_details/approve_debtor_bank_details.php';

// Request (opened from My / All / Approve list, so no created_by check here)
$rq = mysqli_query($con, "SELECT x.*, cb.fullname AS created_by_name, ab.fullname AS approve_by_name, c.prmcontnm AS debtor_name FROM debtor_bank_details x LEFT JOIN mstr_emp cb ON cb.id = x.created_by  LEFT JOIN mstr_emp ab ON ab.id = x.approve_by  LEFT JOIN fin_customers c ON c.id = x.debtor_id  WHERE x.id = '$id'");
$fetch = $rq ? mysqli_fetch_object($rq) : null;

// one cell of the Old / New row (new value is highlighted only when it differs from old)
function bankCell($old, $new, $isNew)
{
    $old = trim((string) $old);
    $new = trim((string) $new);
    if (!$isNew) {
        return '<td>' . htmlspecialchars($old !== '' ? $old : 'NA') . '</td>';
    }
    $cls = ($old !== $new) ? 'new-dt' : '';
    return '<td><span class="' . $cls . '">' . htmlspecialchars($new !== '' ? $new : '-') . '</span></td>';
}

// search a folder (and its sub folders) for a file name
function findByName($dir, $name, $maxDepth = 6)
{
    if (!is_dir($dir)) { return ''; }
    try {
        $it = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::LEAVES_ONLY,
            RecursiveIteratorIterator::CATCH_GET_CHILD
        );
        $it->setMaxDepth($maxDepth);
        foreach ($it as $f) {
            if ($f->getFilename() === $name) { return $f->getPathname(); }
        }
    } catch (Throwable $e) {
    }
    return '';
}

// attachment link: the saved value can be a full relative path (uploads/debtor_bank_details/x.pdf)
// or only a file name (old file saved by the customer master, e.g. download-1775728338.png).
// Find the real file on disk and build a link from the web root so it always opens.
function fileLink($path)
{
    static $cache = [];
    $path = trim((string) $path);
    if ($path === '') { return 'Not Available'; }
    $icon = '<i class="fa fa-paperclip"></i> View';
    if (preg_match('#^https?://#i', $path)) {
        return '<a href="' . htmlspecialchars($path) . '" target="_blank">' . $icon . '</a>';
    }

    if (!isset($cache[$path])) {
        $found = '';
        $rel = ltrim(str_replace('\\', '/', $path), '/');
        if ($rel !== '' && strpos($rel, '..') === false) {
            // 1) this folder and its parent folders
            $d = str_replace('\\', '/', __DIR__);
            while (true) {
                if (is_file($d . '/' . $rel)) { $found = $d . '/' . $rel; break; }
                $up = dirname($d);
                if ($up === $d || strlen($up) < 4) { break; }
                $d = $up;
            }
            // 2) search by file name: customer folder -> master_fin -> project root
            if ($found === '') {
                $name = basename($rel);
                $base = __DIR__;
                for ($k = 0; $k < 3 && $found === ''; $k++) {
                    $base = dirname($base);
                    $found = findByName($base, $name);
                }
            }
        }
        $cache[$path] = $found;
    }

    $found = $cache[$path];
    $root = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    if ($found === '' || !$root) { return 'File not found'; }

    $root = rtrim(str_replace('\\', '/', $root), '/');
    $abs  = str_replace('\\', '/', $found);
    if (stripos($abs, $root) !== 0) { return 'File not found'; }

    $url = implode('/', array_map('rawurlencode', explode('/', substr($abs, strlen($root)))));
    return '<a href="' . $url . '" target="_blank">' . $icon . '</a>';
}
?>
<title>Debtor Bank Details Change Request</title>
<style>
    .new-dt { color: #198754; font-weight: 600; }
</style>
<div id="wrapper">
    <div id="page-wrapper">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success fw-bolder p-3 text-center">Debtor Bank Details Change Request
                    <span class="float-right list_icon mt-1">
                        <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <?php if (!$fetch) { ?>
            <div class="alert alert-danger text-center">Request not found.</div>
        <?php } else {

            $st = isset($statusMap[$fetch->status]) ? $statusMap[$fetch->status] : ['Unknown', 'label-default'];
            $datefomat = getdateformat($con); // D-M-Y

            // Project / Sub Project / Organisation names
            $prjId =  ($fetch->project_id ?? 0);     // -> prj_project.id
            $subId =  ($fetch->subproj_id ?? 0);     // -> prj_subproject.id
            $orgId =  ($fetch->org_id ?? 0);         // -> prj_organisation.id

            $project_name    = getDbResult($con, 'pname', 'prj_project', "id = '$prjId' LIMIT 1");
            $subproject_name = getDbResult($con, 'spname', 'prj_subproject', "id = '$subId' LIMIT 1");
            $org_name        = getDbResult($con, 'organisation', 'prj_organisation', "id = '$orgId' LIMIT 1");

            // Pending With (same call as the list page)
            $pw = '-';
            if (in_array($fetch->status, [-1, 0, 2])) {
                $menuid   = getMenuById($con, $menuurl);
                $deptId   = getdeptid($con, $fetch->created_by);
                $group_id = getDbResult($con, 'group_id', 'debtor_bank_details_history', "dd_id = '$id' ORDER BY id DESC LIMIT 1");
                $pw = payliststatuswith($con, $menuid, $fetch->stage_no, $fetch->status, $fetch->project_id ?? 0, $fetch->subproj_id ?? 0, $deptId, 0, $fetch->created_by, 'debtor_bank_details_history', 'dd_id', 'created_by', 'status', 'id', $id, 'stage_no', $fetch->org_id ?? 0, 'group_id', $group_id, 'debtor_bank_details', 'status', 'stage_no');
                if (!is_string($pw) || strpos($pw, 'Error') === 0) {
                    $pw = '-';
                }
            }
            ?>

            <div class="row">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h5 class="fw-bolder border-bottom">Basic:</h5>
                        <form>
                            <div class="form-row">
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Debtor: </label>
                                        <?php echo htmlspecialchars($fetch->debtor_name ? $fetch->debtor_name : 'Not Available'); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Request No: </label>
                                        <?php echo htmlspecialchars($fetch->req_no ? $fetch->req_no : 'Not Available'); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Project: </label>
                                        <?php echo htmlspecialchars($project_name ? $project_name : 'Not Available'); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Sub Project: </label>
                                        <?php echo htmlspecialchars($subproject_name ? $subproject_name : 'Not Available'); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Organisation: </label>
                                        <?php echo htmlspecialchars($org_name ? $org_name : 'Not Available'); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Created On: </label>
                                        <?php echo !empty($fetch->created_date) ? date($datefomat, strtotime($fetch->created_date)) . ' ' . date('H:i:s', strtotime($fetch->created_date)) : 'NA'; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Created By: </label>
                                        <?php echo htmlspecialchars($fetch->created_by_name ? $fetch->created_by_name : '-'); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Status: </label>
                                        <span class="label <?php echo $st[1]; ?>"><?php echo $st[0]; ?></span>
                                    </div>
                                </div>
                                <?php if ($pw != '-') { ?>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Pending With: </label>
                                            <?php echo htmlspecialchars($pw); ?>
                                        </div>
                                    </div>
                                <?php } ?>
                                <?php if ($fetch->status == 1 && !empty($fetch->approve_date)) { ?>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Approved By: </label>
                                            <?php echo htmlspecialchars($fetch->approve_by_name ? $fetch->approve_by_name : '-'); ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Approved On: </label>
                                            <?php echo date($datefomat, strtotime($fetch->approve_date)) . ' ' . date('H:i:s', strtotime($fetch->approve_date)); ?>
                                        </div>
                                    </div>
                                <?php } ?>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Attachment: </label>
                                        <?php echo fileLink($fetch->attachment); ?>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <label>Message: </label>
                                        <?php echo nl2br(htmlspecialchars($fetch->msg)); ?>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- Change details (Old -> New) -->
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <legend>
                                <h5><b>Change Details:-</b></h5>
                            </legend>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr id="disp">
                                            <th class="text-center">Details</th>
                                            <th class="text-center">Account Type</th>
                                            <th class="text-center">Account Number</th>
                                            <th class="text-center">Bank Name</th>
                                            <th class="text-center">Branch Name</th>
                                            <th class="text-center">Domestic IFSC Code</th>
                                            <th class="text-center">Swift Code</th>
                                            <th class="text-center">Bank Details Attachment</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr align="center">
                                            <td><b>Old Details</b></td>
                                            <?php
                                            echo bankCell($fetch->old_accunt_type, $fetch->new_accunt_type, false);
                                            echo bankCell($fetch->old_account_no, $fetch->new_account_no, false);
                                            echo bankCell($fetch->old_banknm, $fetch->new_banknm, false);
                                            echo bankCell($fetch->old_branchnam, $fetch->new_branchnam, false);
                                            echo bankCell($fetch->old_domtic_ifsc, $fetch->new_domtic_ifsc, false);
                                            echo bankCell($fetch->old_swift_code, $fetch->new_swift_code, false);
                                            ?>
                                            <td><?php echo fileLink($fetch->old_bnkdtls_attch); ?></td>
                                        </tr>
                                        <tr align="center">
                                            <td><b>New Details</b></td>
                                            <?php
                                            echo bankCell($fetch->old_accunt_type, $fetch->new_accunt_type, true);
                                            echo bankCell($fetch->old_account_no, $fetch->new_account_no, true);
                                            echo bankCell($fetch->old_banknm, $fetch->new_banknm, true);
                                            echo bankCell($fetch->old_branchnam, $fetch->new_branchnam, true);
                                            echo bankCell($fetch->old_domtic_ifsc, $fetch->new_domtic_ifsc, true);
                                            echo bankCell($fetch->old_swift_code, $fetch->new_swift_code, true);
                                            ?>
                                            <td><?php echo fileLink($fetch->new_bnkdtls_attch); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- ================= Action Trail ================= -->
                    <?php
                    $fdhistry = mysqli_query($con, "SELECT h.*, e.fullname FROM `debtor_bank_details_history` h
                                                    LEFT JOIN mstr_emp e ON e.id = h.`created_by`
                                                    WHERE h.`dd_id` = '$id' ORDER BY h.id DESC");
                    if ($fdhistry && mysqli_num_rows($fdhistry) > 0) {
                        $trailStatus = array(-1 => 'Request Raised', 0 => 'Request Raised', 1 => 'Finally Approved', 2 => 'Initially Approved', 3 => 'Cancel');
                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="panel panel-default">
                                <div class="panel-heading bg-dark">
                                    <h5 class="fw-bolder m-0">Action Trail:</h5>
                                </div>
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead class="bg-success">
                                                <tr>
                                                    <th style="width: 73px;" class="text-center">SLNO</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Action By</th>
                                                    <th class="text-center">Date</th>
                                                    <th class="text-center">Account No</th>
                                                    <th class="text-center">Bank Name</th>
                                                    <th class="text-center">IFSC</th>
                                                    <th class="text-center">Swift Code</th>
                                                    <th class="text-center">IP Address</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $n = 1;
                                                while ($row = mysqli_fetch_object($fdhistry)) {
                                                    $cs   =  $row->status;
                                                    $stxt = !empty($row->remark) ? $row->remark : (isset($trailStatus[$cs]) ? $trailStatus[$cs] : ('Status ' . $cs));
                                                    ?>
                                                    <tr>
                                                        <td class="text-center"><?php echo $n++; ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($stxt); ?></td>
                                                        <td class="text-center">
                                                            <?php echo htmlspecialchars($row->fullname ? $row->fullname : 'Not Available'); ?>
                                                            <?php if ($row->fullname) { ?><span style="color:green;font-weight:bold;">(Active Employee)</span><?php } ?>
                                                        </td>
                                                        <td class="text-center"><?php echo !empty($row->created_on) ? date($datefomat, strtotime($row->created_on)) . ' ' . date('h:i:s A', strtotime($row->created_on)) : 'Not Available'; ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($row->new_account_no ?: '-'); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($row->new_banknm ?: '-'); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($row->new_domtic_ifsc ?: '-'); ?></td>
                                                        <td class="text-center"><?php echo !empty($row->new_swift_code) ? nl2br(htmlspecialchars($row->new_swift_code)) : 'Not Available'; ?></td>
                                                        <td class="text-center"><?php echo !empty($row->ip_address) ? htmlspecialchars($row->ip_address) : '-'; ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>

        <?php } ?>

    </div>
</div>
<?php require_once('../../../new_footer.php'); ?>