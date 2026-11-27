<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

$sessionid = mysqli_real_escape_string($con, $_SESSION['ERP_SESS_ID'] ?? 0);
$id = (int) ($_GET['id'] ?? 0);

// debtor_details.status
$statusMap = [
    -1 => ['Pending Approval', 'label-warning'],
    0  => ['Pending Approval', 'label-warning'],
    1  => ['Finally Approved', 'label-success'],
    2  => ['Initially Approved', 'label-info'],
    3  => ['Cancel', 'label-danger'],
];
$changeType = [1 => 'PAN', 2 => 'GSTIN', 3 => 'PAN & GSTIN'];

// Request (opened from My / All / Approve list, so no created_by check here)
$rq = mysqli_query($con, "SELECT x.*, cb.fullname AS created_by_name, ab.fullname AS approve_by_name, c.companynm AS debtor_name
                          FROM debtor_details x
                          LEFT JOIN mstr_emp cb ON cb.id = x.created_by
                          LEFT JOIN mstr_emp ab ON ab.id = x.approve_by
                          LEFT JOIN fin_customers c ON c.id = x.debtor_id
                          WHERE x.id = '$id'");
$fetch = $rq ? mysqli_fetch_object($rq) : null;
?>
<title>Debtor Details Change Request</title>
<style>
    .new-dt { color: #198754; font-weight: 600; }
</style>
<div id="wrapper">
    <div id="page-wrapper">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success fw-bolder p-3 text-center">Debtor Details Change Request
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
            // !! debtor_details columns holding these ids - change here if your columns are named differently !!
            $prjId = (int) ($fetch->project_id ?? $fetch->project_id ?? 0);     // -> prj_project.id
            $subId = (int) ($fetch->subproj_id ?? $fetch->subproj_id ?? 0);  // -> prj_subproject.id
            $orgId = (int) ($fetch->org_id ?? 0);                              // -> prj_organisation.id

            $project_name    = getDbResult($con, 'pname', 'prj_project', "id = '$prjId' LIMIT 1");
            $subproject_name = getDbResult($con, 'spname', 'prj_subproject', "id = '$subId' LIMIT 1");
            $org_name        = getDbResult($con, 'organisation', 'prj_organisation', "id = '$orgId' LIMIT 1");

            // Pending With (same call as the list page)
            $pw = '-';
            if (in_array($fetch->status, [-1, 0, 2])) {
                $menuid   = getMenuById($con, 'master_fin/customer/debtor_details/approve_debtor_details.php?type=pending');
                $deptId   = getdeptid($con, $fetch->created_by);
                $group_id = getDbResult($con, 'group_id', 'debtor_details_history', "dd_id = '$id' ORDER BY id DESC LIMIT 1");
                $pw = payliststatuswith($con, $menuid, $fetch->stage_no, $fetch->status, $fetch->project_id ?? 0, $fetch->subproj_id ?? 0, $deptId, 0, $fetch->created_by, 'debtor_details_history', 'dd_id', 'created_by', 'status', 'id', $id, 'stage_no', $fetch->org_id ?? 0, 'group_id', $group_id, 'debtor_details', 'status', 'stage_no');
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
                                        <label>Debtor Request No: </label>
                                        <?php echo htmlspecialchars($fetch->deb_req ? $fetch->deb_req : 'Not Available'); ?>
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
                                        <label>Change Type: </label>
                                        <?php echo isset($changeType[$fetch->change_type]) ? $changeType[$fetch->change_type] : 'NA'; ?>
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
                                        <?php if (!empty($fetch->attachment)) { ?>
                                            <a href="<?php echo htmlspecialchars($fetch->attachment); ?>" target="_blank"><i class="fa fa-paperclip"></i> View</a>
                                        <?php } else { echo 'Not Available'; } ?>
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
                                            <th class="text-center">Doc Name</th>
                                            <th class="text-center">Old Details</th>
                                            <th class="text-center">New Details</th>
                                            <th class="text-center">Attachment</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($fetch->change_type == 1 || $fetch->change_type == 3) { ?>
                                            <tr align="center">
                                                <td><b>PAN</b></td>
                                                <td><?php echo htmlspecialchars($fetch->old_pan ?: 'NA'); ?></td>
                                                <td><span class="new-dt"><?php echo htmlspecialchars($fetch->pan_number ?: '-'); ?></span></td>
                                                <td><?php echo !empty($fetch->pan_attachment) ? '<a href="' . htmlspecialchars($fetch->pan_attachment) . '" target="_blank"><i class="fa fa-paperclip"></i> View</a>' : 'Not Available'; ?></td>
                                            </tr>
                                        <?php } ?>
                                        <?php if ($fetch->change_type == 2 || $fetch->change_type == 3) { ?>
                                            <tr align="center">
                                                <td><b>GSTIN</b></td>
                                                <td><?php echo htmlspecialchars($fetch->old_gstin ?: 'NA'); ?></td>
                                                <td><span class="new-dt"><?php echo htmlspecialchars($fetch->gstin_number ?: '-'); ?></span></td>
                                                <td><?php echo !empty($fetch->gstin_attachment) ? '<a href="' . htmlspecialchars($fetch->gstin_attachment) . '" target="_blank"><i class="fa fa-paperclip"></i> View</a>' : 'Not Available'; ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- ================= Action Trail ================= -->
                    <?php
                    $fdhistry = mysqli_query($con, "SELECT h.*, e.fullname FROM `debtor_details_history` h
                                                    LEFT JOIN mstr_emp e ON e.id = h.`created_by`
                                                    WHERE h.`dd_id` = '$id' ORDER BY h.id ASC");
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
                                                    <th class="text-center">PAN</th>
                                                    <th class="text-center">GSTIN</th>
                                                    <th class="text-center">Message</th>
                                                    <th class="text-center">IP Address</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $n = 1;
                                                while ($row = mysqli_fetch_object($fdhistry)) {
                                                    $cs   = (int) $row->status;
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
                                                        <td class="text-center"><?php echo htmlspecialchars($row->pan ?: '-'); ?></td>
                                                        <td class="text-center"><?php echo htmlspecialchars($row->gstin ?: '-'); ?></td>
                                                        <td class="text-center"><?php echo !empty($row->msg) ? nl2br(htmlspecialchars($row->msg)) : 'Not Available'; ?></td>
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