<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
require_once('../../approvalmatrixfunction.php');
$id = $_GET['id'];
$sql_fetch = mysqli_query($con, "SELECT x.*, y.organisation, z.accnm, a.fullname FROM `fin_statement_preview` x, `prj_organisation` y, `fin_bankaccount` z, `mstr_emp` a WHERE x.`orgnstn_id`=y.`id` AND x.`bnkacc_id`=z.`id` AND x.`upload_by`=a.`id` AND x.`status`='1' AND x.`id`='$id'");
$fetch = mysqli_fetch_object($sql_fetch);
$history = "-1";
$todaydate = date("Y-m-d");
?>
<?php
$main_table_id = $fetch->id;
$url = 'finance/bankassign/mngbankacc.php';
$menuid = getMenuById($con, $url);
$total_aprv_stage = getTotalapprovalstage($con, $menuid);
$parallel_stage =  $fetch->parallel_stage;
$parallel_approver_id =  $fetch->parallel_approver_id;
$stage = $fetch->current_aprvl_stage;
$status_ap = $fetch->is_approved;
$request_amount = '';
$gettable = 'bnkimp_req_aprvl_msg';
$colfield1 = 'request_id';
$colfield2 = 'stat_msg_by';
$colfield3 = 'req_status';
$project_id = '';
$subproj_id = '';
$stageColumnHistory = "reqaprvstg";
$created_by = $fetch->upload_by;
$dept_id = getdeptid($con, $created_by);
$refdata1 = $fetch->id;
$approver_query = mysqli_query($con, "SELECT `stat_msg_by` FROM bnkimp_req_aprvl_msg WHERE  request_id = '$main_table_id' AND req_status = '4' ORDER BY `created_on` DESC LIMIT 1");
$approver = mysqli_fetch_object($approver_query);
$hold_byid = $approver->stat_msg_by;
$orgn_id = $fetch->orgnstn_id;
$action_button_show = checkbutton($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id);
$empdtls = explode(',', $action_button_show);

$tblid = "id"; // primary key of main table
$refid = $fetch->id;
if ($status_ap == 0 || $status_ap == 2) {
    $data =  payliststatuswith($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $created_by, $gettable, $colfield1, $colfield2, $colfield3, $tblid, $refid, $stageColumnHistory, $orgn_id);
} else {
    $data = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $status_ap, 'stat_msg_by');
}
if ($status_ap == '0') {
    $status = 'Request Raised';
    $color = 'color: Orange';
} elseif ($status_ap != '1') {
    $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
    $color = 'color: Red';
    $status = $status;
} elseif ($status_ap == '1') {
    $status = 'Approved';
    $color = 'color: green';
}
?>
<link rel="stylesheet" type="text/css" href="list.css">
<title>Bank Statement Details</title>
<!-- /#page-wrapper Start -->
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success p-3 fw-bolder text-center"> Uploaded Bank Statement Details
                <span class="float-right list_icon mt-1">
                    <a href="javascript:history.go(-1)" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
        </div>
    </div>
    <!-- /.col-lg-12 -->
    <div class="row">
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0">
                    <i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Request Details
                </h5>
            </div>
            <div class="panel-body">
                <div class="row" style="padding-bottom:3px">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Statement Upload Date: </label>
                            <?php echo $fetch->upload_dt; ?>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Under Organisation: </label>
                            <?php echo $fetch->organisation; ?>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Bank Account Name: </label>
                            <?php echo $fetch->accnm; ?>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Uploaded By: </label>
                            <?php echo $fetch->fullname; ?>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Uploaded File: </label>
                            <a href="<?php echo SITE_URL; ?>/basic/finance/excel_upload/<?php echo $fetch->upload_file; ?>" download><?php echo $fetch->upload_file; ?></a>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Approval Status: </label>
                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>Approval Status details: </label>
                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <div class="panel panel-default duplicate-panel">
                <div class="panel-heading d-flex justify-content-between align-items-center">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list"></i> Duplicate Transaction Details
                    </h5>
                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excel(2)" data-original-title="Download Excel" style="margin-left:auto;"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                </div>
                <div class="panel-body">
                    <div class="alert alert-info duplicate-note">
                            <strong>Note:</strong>
                            All transactions belonging to this duplicate statement
                            upload are displayed below. Duplicate transactions
                            are highlighted in red.
                        </div>
                    <?php
                    $duplicateCount = 0;
                    $excelDuplicateCount = 0;
                    $dbDuplicateCount = 0;
                    $bothDuplicateCount = 0;
                    $normalCount = 0;
                    $rowNo = 1;
                     $prvwid = $fetch->id;
                    $previewIdEsc = mysqli_real_escape_string($con,(string)$prvwid);
                    $duplicateQuery = mysqli_query(
                        $con, "SELECT *
                        FROM fin_statement_details
                        WHERE preview_id = '$previewIdEsc'
                        ORDER BY
                            CASE
                                WHEN duplicate_type = '3' THEN 1
                                WHEN duplicate_type = '2' THEN 2
                                WHEN duplicate_type = '1' THEN 3
                                ELSE 4
                            END,id ASC");
                    ?>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped duplicate-table">
                            <thead>
                                <tr>
                                    <th>Sl.No</th>
                                    <th>Transaction Date</th>
                                    <th>Payment Request No.</th>
                                    <th>Account No.</th>
                                    <th>Amount Type</th>
                                    <th>Amount</th>
                                    <th>Payee Name</th>
                                    <th>Description</th>
                                    <th>Reference</th>
                                    <th>Closing Balance</th>
                                    <th>Duplicate Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                if ($duplicateQuery) {
                                    while (
                                        $row = mysqli_fetch_object($duplicateQuery)
                                    ) {

                                        // Numeric duplicate_type mapping:
                                        // 0 = Normal
                                        // 1 = Database Duplicate
                                        // 2 = Excel Duplicate
                                        // 3 = Excel + Database

                                        $duplicateType = (string)($row->duplicate_type ?? '0');
                                        $isDuplicate = in_array($duplicateType, ['1', '2', '3'],true);

                                        if ($isDuplicate) {
                                            $duplicateCount++;
                                        } else {
                                            $normalCount++;
                                        }

                                        if ($duplicateType === '2') {
                                            $excelDuplicateCount++;
                                        } elseif ($duplicateType === '1') {
                                            $dbDuplicateCount++;
                                        } elseif ($duplicateType === '3') {
                                            $bothDuplicateCount++;
                                        }

                                        $displayDate = '';
                                        if (!empty($row->transac_dt)) {
                                            $displayDate = date('d-m-Y', strtotime($row->transac_dt));
                                        }

                                        $badgeClass = 'normal-badge';
                                        $badgeText = 'Normal';

                                        switch ($duplicateType) {
                                            case '1':
                                                $badgeClass = 'db-duplicate-badge';
                                                $badgeText = 'System Duplicate';
                                                break;
                                            case '2':
                                                $badgeClass = 'duplicate-badge';
                                                $badgeText = 'Excel Duplicate';
                                                break;
                                            case '3':
                                                $badgeClass = 'both-duplicate-badge';
                                                $badgeText = 'Excel + System';
                                                break;
                                            case '0':
                                            default:
                                                $badgeClass = 'normal-badge';
                                                $badgeText = 'Normal';
                                                break;
                                        }
                                ?>
                                        <tr class="<?php
                                            echo $isDuplicate ? 'duplicate-row' : '';
                                        ?>">
                                            <td><?php echo $rowNo++; ?></td>
                                            <td><?php echo htmlspecialchars($displayDate, ENT_QUOTES,'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars((string)($row->pr_num ?? ''), ENT_QUOTES,'UTF-8'); ?>
                                            </td>
                                            <td><?php echo htmlspecialchars((string)($row->account_num ?? ''), ENT_QUOTES,'UTF-8'); ?></td>
                                            <td>
                                                <?php echo htmlspecialchars((string)($row->transac_type ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars((string)($row->transac_amt ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars((string)($row->payee_name ?? ''), ENT_QUOTES,'UTF-8'); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars((string)($row->dscrptn ?? ''), ENT_QUOTES,'UTF-8'); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars((string)($row->reference ?? ''), ENT_QUOTES,'UTF-8'); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars((string)($row->closing_balance ?? ''), ENT_QUOTES,'UTF-8'); ?>
                                            </td>
                                            <td><span class="<?php echo $badgeClass; ?>"><?php echo $badgeText; ?></span>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="11" class="text-center text-danger"> Unable to retrieve transaction records.
                                        </td>
                                    </tr>
                                <?php
                                }
                                if ($rowNo === 1 && $duplicateQuery) {
                                ?>
                                    <tr>
                                        <td colspan="11" class="text-center">No transaction records found.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Approval Section -->
    <?php if ($status_ap != '4' && $status_ap != '6' && $status_ap != '3' && in_array($sessionid, $empdtls)) { ?>
        <div class="row">
            <div class="panel panel-default">
                <div class="panel-heading clearfix p-1 bg-dark">
                    <div class="pull-left">
                        <div class="nav nav-pills">
                            <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                            <!-- <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a> -->
                            <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                            <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold " id="<?= $id; ?>">Hold</a>
                        </div>
                    </div>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body p-1">
                    <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="approvel-pills">
                            <div class="row" id="approveform">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                                        <div class="form-group">
                                            <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Approver Reason</h5>
                                            </label>
                                            <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            <strong style="color:red;font-size: 10px;" id="emessage"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','approved','<?php echo $main_table_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>')" value="SUBMIT">
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="recheck-pills">
                            <div class="row">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                                        <div class="form-group">
                                            <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                            </label>
                                            <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            <strong style="color:red;font-size: 10px;" id="recheckemessage"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','recheck','<?php echo $main_table_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>')" value="SUBMIT">
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="reject-pills">
                            <div class="row">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Cancel Reason</h5>
                                            </label>
                                            <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            <strong style="color:red;font-size: 10px;" id="cancelemessage"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','reject','<?php echo $main_table_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>')" value="SUBMIT">
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="hold-pills">
                            <div class="row">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Hold Days</label>
                                            <input type="number" class="form-control" name="hold_days"
                                                id="hold_days">
                                            <div class="error-message" id="hold_days_error"
                                                style="color: red; display: none;">Please enter a valid number
                                                of days.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Hold Reason</h5>
                                            </label>
                                            <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            <strong style="color:red;font-size: 10px;" id="holdemessage"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" class="btn btn-warning mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','hold','<?php echo $main_table_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>')" value="SUBMIT">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.panel-body -->
            </div>
        </div>
    <?php } else if ($status_ap == '4' && in_array($sessionid, $empdtls)  && $hold_byid == $sessionid) { ?>
        <div class="row">
            <div class="panel panel-default">
                <div class="panel-heading clearfix p-1 bg-dark">
                    <div class="pull-left">
                        <div class="nav nav-pills">
                            <a class="btn btn-success" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false" name="release" id="<?= $id; ?>">Release</a>
                            <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                        </div>
                    </div>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body p-1">
                    <div class="tab-content p-0">
                        <div class="tab-pane fade active in" id="release-pills">
                            <div class="row" id="approveform">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                                        <div class="form-group">
                                            <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Release Reason</h5>
                                            </label>
                                            <textarea class="form-control" name="message" id="releasemessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            <strong style="color:red;font-size: 10px;" id="releaseemessage"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" class="btn btn-success mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','release','<?php echo $main_table_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>')" value="SUBMIT">
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="reject-pills">
                            <div class="row">
                                <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                                        <div class="form-group">
                                            <label for="cancel_rf">
                                                <h5 class="fw-bolder m-0">Reject Reason</h5>
                                            </label>
                                            <textarea class="form-control" name="msg" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                            <strong style="color:red;font-size: 10px;" id="cancelemessage"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                        <input type="button" class="btn btn-danger mr-2 approvalbtn" onclick="actionfunction('<?php echo $menuid ?>','reject','<?php echo $main_table_id; ?>','<?php echo $status_ap; ?>','<?php echo $stage; ?>')" value="SUBMIT">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

    <!------- dynamic btn and approval end------------>
    <!-- Approval Trail -->
    <?php
    if (isset($_GET['id']) && $_GET['id'] != "") {
        $rqstid = $_GET['id'];
        $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `bnkimp_req_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`request_id`='$rqstid' ORDER BY x.id ASC");
    }
    if (mysqli_num_rows($msgqr) > 0) { ?>

        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail
                    </h5>
                </div>
                <div class="panel-body" style="padding: 5px;">
                    <div class="table-responsive fixed-table-container ">

                        <table class="table table-striped table-bordered table-hover">
                            <thead class="bg-success">
                                <th style="width: 73px;" class="text-center">Sl.NO</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action By</th>
                                <th class="text-center">Message</th>
                                <th class="text-center">Trail Date</th>
                                <th class="text-center">IP Address</th>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                while ($row = mysqli_fetch_object($msgqr)) {
                                    $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->stat_msg_by");
                                    $employee = mysqli_fetch_object($employeeQuery);

                                    $approveTime = $row->created_on;
                                    $newapproveTime = date('h:i A', strtotime($approveTime)); ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center"><?php echo $row->stage_remark; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php echo $employee->fullname; ?></td>
                                        <td class="text-center"><?php echo $row->reqaprvlmsg; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php
                                            $created_on = $row->created_on;
                                            $con_datefomat = getdateformat($con); //D-M-Y
                                            $con_dt = date($con_datefomat, strtotime($created_on));
                                            $your_array = explode(" ", $created_on);
                                            ?>
                                            <?php echo $con_dt . " " . $newapproveTime; ?></td>
                                        <td class="text-center">
                                            <?php echo $row->ipaddress; ?></td>
                                    </tr>
                                <?php
                                    $i++;
                                }
                                ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>

    <?php } ?>
    <!-- Approval Trail End-->
    <div id="loader" class="loader" style="display: none;"></div>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
    function togglePreview(btn) {
        const container = document.getElementById('statementTableContainer');
        container.classList.toggle('expanded');

        const icon = btn.querySelector('i');
        if (container.classList.contains('expanded')) {
            icon.classList.remove('fa-expand');
            icon.classList.add('fa-compress');
            btn.title = "Collapse Full Statement";
        } else {
            icon.classList.remove('fa-compress');
            icon.classList.add('fa-expand');
            btn.title = "Preview Full Statement";
        }
    }

    function actionfunction(menuid, action, rowid, status, stageno) {
        let message = '';
        let holdDays = '';
        let errorMessageElement = '';
        let buttonSelector = '';
        switch (action) {
            case 'approved':
                message = $('#message').val();
                errorMessageElement = '#emessage';
                buttonSelector = ".approvalbtn.btn-success";
                break;
            case 'recheck':
                message = $('#recheckmessage').val();
                errorMessageElement = '#recheckemessage';
                buttonSelector = ".approvalbtn.btn-success";
                break;
            case 'reject':
                message = $('#cancelmessage').val();
                errorMessageElement = '#cancelemessage';
                buttonSelector = ".approvalbtn.btn-danger";
                break;
            case 'release':
                message = $('#releasemessage').val();
                errorMessageElement = '#releaseemessage';
                buttonSelector = ".approvalbtn.btn-success";
                break;
            case 'hold':
                message = $('#holdmessage').val();
                holdDays = $('#hold_days').val();
                errorMessageElement = '#holdemessage';
                buttonSelector = ".approvalbtn.btn-warning";

                if (holdDays.trim() === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                    $('#hold_days').css('border', '2px solid #ec1313');
                    $('#hold_days_error').text('Please enter a valid number of days.').show().delay(4000).fadeOut();
                    $('#hold_days').focus();
                    return false;
                }
                break;
        }

        if (message.trim() === '') {
            $(errorMessageElement).html('! Kindly provide your desired instructions or message').show().delay(4000).fadeOut();
            $(`${errorMessageElement.replace('message', '')}`).css('border', '1px solid #ec1313').focus();
            return false;
        }
        var $textmessage, $actionmessage;

        if (action == 'approved') {
            $textmessage = 'Successfully Approved !';
            $actionmessage = "Do you want to approve the Payment Request!";
        } else if (action == 'hold') {
            $textmessage = 'Successfully Hold !';
            $actionmessage = "Do you want to hold the Payment Request!";
        } else if (action == 'reject') {
            $textmessage = 'Successfully Rejected !';
            $actionmessage = "Do you want to reject the Payment Request!";
        } else if (action == 'release') {
            $textmessage = 'Successfully Released !';
            $actionmessage = "Do you want to release the Payment Request!";
        } else if (action == 'recheck') {
            $textmessage = 'Successfully Rechecked !';
            $actionmessage = "Do you want to recheck the Payment Request!";
        }

        //var redireurl = (gettypes == 'pendings') ? '../approvals/pendingapprovals.php' : redirecturl;
        var confirmation = confirm($actionmessage);
        let clickedBtn = $(buttonSelector).filter(function() {
            return $(this).val().toUpperCase() === "SUBMIT";
        });
        clickedBtn.prop('disabled', true).val('Submitting...');
        if (confirmation == true) {
            $(".approvalbtn").attr('disabled', 'disabled'); // Disable the button immediately
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/bankassign/approval_submit.php",
                data: {
                    'reqaprvlmsg': message,
                    'menuid': menuid,
                    'action': action,
                    'rowid': rowid,
                    'status': status,
                    'stageno': stageno,
                    'holdDays': holdDays
                },
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Banking Statement Imports!',
                            text: $textmessage,
                            type: 'success',
                            confirmButtonText: 'Ok'
                        }, function() {
                            window.location.href = "<?php echo SITE_URL; ?>/basic/finance/bankassign/pending_mngimprtstmnt.php";
                        });
                    } else if (data == 2) {
                        swal({
                            title: 'Banking Statement Imports!',
                            text: $textmessage,
                            type: 'error',
                            confirmButtonText: 'Ok'
                        }, function() { // This is the callback function
                            location.reload(); // Refreshes the page
                        });
                    } else {
                        swal({
                            title: 'Banking Statement Imports!',
                            text: data,
                            type: 'error',
                            confirmButtonText: 'Ok'
                        }, function() { // This is the callback function
                            location.reload(); // Refreshes the page
                        });
                    }
                },
                error: function() {
                    swal("Error", "There was an issue with your request. Please try again.", "error");
                }
            });
        } else {
            $(".approvalbtn").removeAttr('disabled'); // Re-enable button if the action is canceled
            return false;
        }
        //}
    }

    function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');
        var submitBtn = $('#' + tab_name + '_Submit'); // Match your button ID
        if (submitBtn.prop('disabled')) {
            return false; // prevent duplicate submission
        }
        if (tab_name == "Hold") {
            var holdDays = $('#hold_days').val();
            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <=
                0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text(
                    "Please enter a valid number of days.").show();
                return false;
            }
        }
        if (msg == '') {
            $('#' + tab_name).css("border",
                "2px solid #ec1313");
            $('#' + tab_name).focus();
            errorDiv.text("Please enter a message.").show();
            return false;
        }
        submitBtn.prop('disabled', true).text('Submitting...');
        $.ajax({
            url: "approval_submit.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            type: 'POST',
            beforeSend: function() {
                $('#loading').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'Banking statement ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        <?php
                        $redirectUrl = '';
                        $redirectUrl = SITE_URL . "/basic/finance/bankassign/mngimprtstmnt.php";
                        echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                        ?>
                    });
                } else {
                    swal({
                        title: "Submission Failed",
                        text: "Banking statement " + tab_name + " could not be processed. Please try again.",
                        type: "error",
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        location.reload(); // Reload after user clicks OK
                    });
                }
            }
        });


    }
</script>
<script>
    //----Excel-----
    function download_excel(option) {
    var id = '<?php echo $id;?>';
    if (option == 2) {
        $.ajax({
            url: "vwstatement_onlybnk_excel.php",
            method: "POST",
            data: { action: "paymnt_statment_dtls", id: id },
            success: function(data) {
                // Remove BOM and any leading blank lines/spaces
                data = data.replace(/^\uFEFF/, '');      // strip BOM
                data = data.replace(/^[\r\n\s]+/, '');   // strip leading blank lines/spaces

                var blob = new Blob([data], { type: 'text/csv;charset=utf-8;' });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'Payment_Statement_List.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }
}
</script>