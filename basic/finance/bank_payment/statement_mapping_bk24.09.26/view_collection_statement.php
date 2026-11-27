<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include('functions.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
$sessionid = $_SESSION['ERP_SESS_ID'];

if (!isset($_GET['id']) && !isset($_GET['pageName']) && !isset($_GET['type'])) {
    echo "<script>window.history.back();</script>";
} else {
    $id           = $_GET['id'];
    $subtypeResult = mysqli_query($con, "SELECT DISTINCT fgs.id, fgs.lnkwith, fgs.col_nm FROM fin_coll_stmt_map AS fcsm INNER JOIN fin_grouping_subtype AS fgs ON fgs.id = fcsm.sub_type");

    if (!$subtypeResult) {
        die("Subtype query failed: " . mysqli_error($con));
    }

    // ========================= Dynamic JOINs ============================

    $dynamicJoins = [];
    $beneficiaryCases = [];

    while ($subtypeRow = mysqli_fetch_assoc($subtypeResult)) {

        $subtypeId = (int)$subtypeRow['id'];

        $tableName  = trim($subtypeRow['lnkwith']);
        $columnName = trim($subtypeRow['col_nm']);

        // Create a unique alias for every subtype
        $tableAlias = "bene_" . $subtypeId;

        // Dynamic JOIN
        $dynamicJoins[] = "LEFT JOIN `$tableName` `$tableAlias` ON `$tableAlias`.`id` = x.`beneficiary_id`";

        // Select beneficiary name according to subtype
        $beneficiaryCases[] = "WHEN x.`sub_type` = '$subtypeId' THEN `$tableAlias`.`$columnName`";
    }
    $beneficiaryCaseSql = implode(' ', $beneficiaryCases);
    $dynamicJoinSql = implode(' ', $dynamicJoins);

    // $pageName     = mysqli_real_escape_string($con, $_GET['pageName']);
    $pageName = mysqli_real_escape_string($con, $_GET['pageName'] ?? '');
    // $getall_query = "SELECT x.id, x.req_no, x.bnk_stmt_id, x.sub_type, z.subtypenm, x.beneficiary_id, x.account_num, CASE $beneficiaryCaseSql ELSE '' END AS beneficiary_name, x.txn_id, x.txn_date, x.pstd_date, x.txn_type, x.cheque_no, x.credit_amt, x.debit_amt, x.txn_balance, x.txn_desc, x.created_on, x.created_by, x.stage, x.apv_status, x.org_id, x.prj_id, x.subprj_id, x.type, x.attmt, m.fullname AS created_by_name ,h.msg FROM `fin_coll_stmt_map` x LEFT JOIN `fin_grouping_subtype` z ON z.id = x.sub_type $dynamicJoinSql LEFT JOIN `mstr_emp` m ON m.id = x.created_by JOIN fin_coll_stmt_map_hstry h ON h.parent_id = x.id WHERE x.id = '$id' ORDER By h.id limit 1";
    // /*********************query change by shivaa 
    $getall_query = "SELECT x.id, x.req_no, x.bnk_stmt_id, x.sub_type, z.subtypenm, x.beneficiary_id, x.account_num, CASE $beneficiaryCaseSql ELSE '' END AS beneficiary_name, x.txn_id, x.txn_date, x.pstd_date, x.txn_type, x.cheque_no, CASE WHEN UPPER(x.txn_type) = 'DEBIT' THEN x.txn_amt ELSE '0.00' END AS debit_amt, CASE WHEN UPPER(x.txn_type) = 'CREDIT' THEN x.txn_amt ELSE '0.00' END AS credit_amt, x.txn_balance, x.txn_desc, x.created_on, x.created_by, x.stage, x.apv_status, x.org_id, x.prj_id, x.subprj_id, x.type, x.attmt, m.fullname AS created_by_name, h.msg FROM `fin_coll_stmt_map` x LEFT JOIN `fin_grouping_subtype` z ON z.id = x.sub_type $dynamicJoinSql LEFT JOIN `mstr_emp` m ON m.id = x.created_by JOIN fin_coll_stmt_map_hstry h ON h.parent_id = x.id WHERE x.id = '$id' ORDER BY h.id LIMIT 1";


    $get_data  = mysqli_query($con, $getall_query);
    $row       = mysqli_fetch_object($get_data);

    // ====================================================
    // Status
    // ====================================================
    $table     = 'fin_coll_stmt_map_hstry';
    $fieldname = 'parent_id';
    $refid     = $id;
    $getfield  = "sts_remark";
    $statuscol = 'hstry_status';
   
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
}
?>
<title>Collection Statement View</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Collection Statement View
                    <span class="float-right list_icon mb-2">
                        <!-- <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf"
                                style="color: #c12f2f;"></i></a>
                        <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download Excel"><i
                                class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                        <a href="#" onclick="history.back(); return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                        <!-- <a href="#" onclick="window.history.back(); return false;" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a> -->
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Collection Statement Details

                        </h5>
                    </div>
                    <div class="panel-body">
                        <div class="form-row">
                            <!-- Request Number -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Request No. :
                                        <strong><?php echo safe($row->req_no); ?></strong>
                                    </p>
                                </div>
                            </div>

                            <!-- Subtype -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Subtype : <strong><?php echo safe($row->subtypenm); ?></strong>
                                    </p>
                                </div>
                            </div>

                            <!-- ERP Beneficiary Name -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Beneficiary Name : <strong><?php echo safe($row->beneficiary_name); ?></strong>
                                    </p>
                                </div>
                            </div>

                            <!-- Beneficiary Account Number -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Account Number : <strong><?php echo safe($row->account_num); ?></strong>
                                    </p>
                                </div>
                            </div>

                            <!-- Transaction Date -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Transaction Date : <strong><?php
                                                                    echo !empty($row->txn_date)
                                                                        ? safe(date(getdateformat($con) . ' H:i:s', strtotime($row->txn_date)))
                                                                        : 'Not Available';
                                                                    ?></strong>
                                    </p>
                                </div>
                            </div>

                            <!-- Payment Date -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Payment Date : <strong><?php
                                                                echo !empty($row->pstd_date)
                                                                    ? safe(date(getdateformat($con) . ' H:i:s', strtotime($row->pstd_date)))
                                                                    : 'Not Available';
                                                                ?></strong>
                                    </p>
                                </div>
                            </div>

                            <!-- Narrative -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Narrative : <strong><?php echo safe($row->txn_desc); ?></strong>
                                    </p>
                                </div>
                            </div>
                            <!-- Project -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Project : <strong>
                                        <?php
                                        $project_name = 'Not Available';

                                        if (!empty($row->prj_id)) {
                                            $prj_id = (int)$row->prj_id;

                                            $project_query = mysqli_query(
                                                $con,
                                                "SELECT pname FROM prj_project WHERE id = '$prj_id' LIMIT 1"
                                            );

                                            if ($project_query && mysqli_num_rows($project_query) > 0) {
                                                $project_row = mysqli_fetch_object($project_query);
                                                $project_name = !empty($project_row->pname)
                                                    ? $project_row->pname
                                                    : 'Not Available';
                                            }
                                        }

                                        echo safe($project_name);
                                        ?>
                                    </strong></p>
                                </div>
                            </div>

                            <!-- Sub Project -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Sub Project : <strong>
                                        <?php
                                        $subproject_name = 'Not Available';

                                        if (!empty($row->subprj_id)) {
                                            $subprj_id = (int)$row->subprj_id;

                                            $subproject_query = mysqli_query(
                                                $con,
                                                "SELECT spname FROM prj_subproject WHERE id = '$subprj_id' LIMIT 1"
                                            );

                                            if ($subproject_query && mysqli_num_rows($subproject_query) > 0) {
                                                $subproject_row = mysqli_fetch_object($subproject_query);
                                                $subproject_name = !empty($subproject_row->spname)
                                                    ? $subproject_row->spname
                                                    : 'Not Available';
                                            }
                                        }

                                        echo safe($subproject_name);
                                        ?>
                                    </strong></p>
                                </div>
                            </div>

                            <!-- Customer Reference Number -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Customer Reference No. : <strong><?php echo safe($row->txn_id); ?></strong>
                                    </p>
                                </div>
                            </div>

                            <!-- Cheque Number -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Cheque No. : <strong><?php echo safe($row->cheque_no); ?></strong>
                                    </p>
                                </div>
                            </div>

                            <!-- Transaction Type -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p class="mb-0">
                                        <strong>Transaction Type :</strong>
                                        <?php if (trim($row->txn_type) == 'Credit') { ?>
                                            <span class="badge" style="background-color: #28a745; color: #ffffff;">Credit</span>
                                        <?php } elseif (trim($row->txn_type) == 'Debit') { ?>
                                            <span class="badge" style="background-color: #dc3545; color: #ffffff;">Debit</span>
                                        <?php } else { ?>
                                            <span class="badge" style="background-color: #6c757d; color: #ffffff;"><?php echo safe($row->txn_type); ?></span>
                                        <?php } ?>
                                    </p>
                                </div>
                            </div>

                            <!-- Debit Amount -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Debit Amount : <strong class="text-danger"> ₹ <?php echo number_format((float)($row->debit_amt ?? 0), 2); ?></strong></p>
                                </div>
                            </div>

                            <!-- Credit Amount -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Credit Amount : <strong class="text-success"> ₹ <?php echo number_format((float)($row->credit_amt ?? 0), 2); ?></strong></p>
                                </div>
                            </div>

                            <!-- Running Balance -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Running Balance : <strong class="text-primary"> ₹ <?php echo number_format((float)($row->txn_balance ?? 0), 2); ?></strong></p>
                                </div>
                            </div>

                            <!-- Message -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Message : <strong><?php echo safe($row->msg); ?></strong>
                                    </p>
                                </div>
                            </div>

                            <!-- Created By -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Created By : <strong><?php echo !empty($row->created_by_name) ? getAllemployeedetails($con, $row->created_by) : 'Not Available'; ?></strong>
                                    </p>
                                </div>
                            </div>

                            <!-- Created On -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Created On : <strong><?php echo !empty($row->created_on) ? safe(date(getdateformat($con) . ' H:i:s', strtotime($row->created_on))) : 'Not Available'; ?></strong>
                                    </p>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Status : <span class="badge" style="background-color: #1144a3; color: #ffffff;"> <?php echo safe($status); ?></span></p>
                                </div>
                            </div>

                            <!-- Attachment -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <strong>Attachment :</strong>
                                    <?php
                                    $attachment = $row->attmt ?? '';
                                    $ext = strtolower(pathinfo($attachment, PATHINFO_EXTENSION));

                                    if (!empty($attachment) && in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                    ?>
                                        <a href="images/<?php echo urlencode($attachment); ?>" target="_blank"><img src="images/<?php echo htmlspecialchars($attachment, ENT_QUOTES, 'UTF-8'); ?>" style="width: 100%; height: 60px; object-fit: contain;" alt="Attachment"></a>
                                    <?php } else {
                                        echo '<span>Not Available</span>';
                                    }
                                    ?>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php

        if ($row->type == '1') {
            $menuurl = "finance/bank_payment/statement_mapping/pending_statement.php";
        } else if ($row->type == '0') {
            $menuurl = "finance/bank_payment/statement_mapping/my_statement.php";
        }

        $menuid             = getMenuById($con, $menuurl);
        $total_aprv_stage   = getTotalapprovalstage($con, $menuid);
        // $main_table_query   = mysqli_query($con, "SELECT req_no, stage, apv_status, credit_amt, debit_amt, created_by, org_id, prj_id, subprj_id FROM fin_coll_stmt_map WHERE id = '$id' LIMIT 1");
        // /*********************query change by shivaa 
        $main_table_query = mysqli_query($con, "SELECT req_no, stage, apv_status, CASE WHEN UPPER(txn_type) = 'CREDIT' THEN txn_amt ELSE '0.00' END AS credit_amt, CASE WHEN UPPER(txn_type) = 'DEBIT' THEN txn_amt ELSE '0.00' END AS debit_amt, sub_type, created_by, org_id, prj_id, subprj_id FROM fin_coll_stmt_map WHERE id = '$id' LIMIT 1");

        $benelist           = mysqli_fetch_object($main_table_query);
        $stage       = $benelist->stage;
        $created_by  = $benelist->created_by;
        $apv_status  = $benelist->apv_status;

        $credit_amt  = $benelist->credit_amt;
        $debit_amt   = $benelist->debit_amt;

        $org_id      = $benelist->org_id;
        $prj_id      = $benelist->prj_id;
        $subprj_id   = $benelist->subprj_id; 
        $sub_type   = $benelist->sub_type;
         // $sub_type = 'sub_type';

        $request_amount = 'txn_balance';

        $gettable = 'fin_coll_stmt_map_hstry';
        $stageColumnHistory = "hstry_stage";
        $group_id_name      = 'group_id';

        $colfield1 = 'parent_id';
        $colfield2 = 'approve_by';
        $colfield3 = 'hstry_status';


        $refdata1 = $id;
        $dept_id  = getdeptid($con, $created_by);

        $where   = "$colfield1 = '$refdata1' ORDER BY `id` DESC LIMIT 1";
        $groupid = getDbResult($con, 'group_id', $gettable, $where);

        $appfirstid  = checkbutton($con, $menuid, $stage, $apv_status, $prj_id, $subprj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id, $group_id_name, $groupid);
        // $empdtls            = explode(',', $appfirstid);
        $empdtls = explode(',', $appfirstid ?? ''); //change by shiva
        $actions            = [];

        if (in_array($sessionid, $empdtls)) {
            if ($apv_status == '4') {
                $actions['release'] = ['label' => 'Release', 'color' => 'warning'];
            } else {
                $actions = [
                    'approve' => ['label' => 'Approver', 'color' => 'success'],
                    'recheck' => ['label' => 'Recheck', 'color' => 'info'],
                    'hold'    => ['label' => 'Hold',    'color' => 'warning'],
                    'reject'  => ['label' => 'Reject',  'color' => 'danger']
                ];
            }
        }

        $hidden_data = [
            'parent_id'     => $id,
            'menu_id'       => $menuid,
            'sub_type'       => $sub_type,
            'status'        => $apv_status,
            'stage'         => $stage,
            'req_no'        => $row->req_no,
            'created_by'    => $row->created_by,
            'org_id'        => $org_id,
            'prj_id'        => $prj_id,
            'subprj_id'     => $subprj_id,
            'amount'        => $request_amount,
            'hstatus_nm'    => $colfield3,
            'hstage_nm'     => $stageColumnHistory,
            'groupid_nm'    => $group_id_name,
            'htable'        => $gettable,
            'approveby_nm'  => $colfield2,
            'hparentid_nm' => $colfield1
        ];

        if ($pageName == 'Pending_Collection_Statement') :
            if ($apv_status != '3' && in_array($sessionid, $empdtls)) : ?>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-info panel-tight">
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="pull-left">
                                    <div class="nav nav-pills">
                                        <?php foreach ($actions as $act => $info): ?>
                                            <a class="btn btn-<?php echo $info['color'] ?>" href="#<?php echo $act; ?>-pills" data-toggle="tab" name="<?php echo $act; ?>" id="<?php echo $id; ?>"><?php echo ucfirst($act); ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-body p-1">
                                <div class="tab-content">
                                    <?php foreach ($actions as $action => $data): ?>
                                        <div class="tab-pane fade <?php echo $action == 'approve' || $action == 'release' ? 'active in' : ''; ?>" id="<?php echo $action; ?>-pills">
                                            <div class="row">
                                                <form id="submit<?= $action ?>" method="post" class="forms-sample" enctype="multipart/form-data">
                                                    <!-- Hidden Fields -->
                                                    <input type="hidden" name="form_data" value='<?php echo htmlspecialchars(json_encode($hidden_data), ENT_QUOTES, 'UTF-8'); ?>'>
                                                    <input type="hidden" name="action" value="<?php echo $action; ?>">
                                                    <input type="hidden" name="old_sessionid" value="<?php echo $sessionid; ?>">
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

                                                        <?php if ($action === 'hold'): ?>
                                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                                <div class="form-group">
                                                                    <label>
                                                                        <h5 class="fw-bolder m-0">Hold Days</h5>
                                                                    </label>
                                                                    <input type="number" id="holddays" name="hold_days" class="form-control" min="1" max="365" placeholder="Enter hold duration in days" onkeyup="this.value=this.value.replace(/[^1-9]|(?!^)\./g,'')" required>
                                                                    <div class="col-md-12" id="error_days_div" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 12px;" id="error_days_msg"></strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>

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
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif;
        endif;
        $history = "SELECT sts_remark,msg,approve_date,approve_by,appv_ip FROM `fin_coll_stmt_map_hstry` WHERE `parent_id` = $id ORDER BY  `id` DESC";
        $history_data = mysqli_query($con, $history);
        if (mysqli_num_rows($history_data) > 0) : $i = 1; ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i
                                    class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail:</h5>
                        </div>
                        <div class="panel-body" style="padding: 5px;">
                            <div class="table-responsive fixed-table-container ">
                                <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
                                    <thead>
                                        <tr class="bg-success">
                                            <th>Sl.NO</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Action By</th>
                                            <th class="text-center">Message</th>
                                            <th class="text-center">Trail Date and Time</th>
                                            <th class="text-center">IP Address</th>
                                        </tr>
                                    </thead>
                                    <?php while ($row1 = mysqli_fetch_object($history_data)) : ?>
                                        <tbody class="text-center">
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo safe($row1->sts_remark); ?></td>
                                            <td><?php echo getAllemployeedetails($con, $row1->approve_by); ?></td>
                                            <td><?php echo safe($row1->msg); ?></td>
                                            <td><?php echo date('d-m-Y H:i:s', strtotime(safe($row1->approve_date))); ?></td>
                                            <td><?php echo safe($row1->appv_ip); ?></td>
                                        </tbody>
                                    <?php endwhile; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </section>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 erp-loader">

    </div>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    const main_id = "<?php echo $id; ?>";
    const pageName = "<?php echo $pageName; ?>";
    const session_id = "<?php echo $sessionid; ?>";
    if (pageName === "Pending_Collection_Statement") {
        const key = "tab_" + session_id + main_id;
        if (localStorage.getItem(key)) {
            alert("This record is already opened in another tab!");
            window.location.href = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/pending_statement.php";
        } else {
            localStorage.setItem(key, "opened");
        }
        window.addEventListener("beforeunload", function() {
            localStorage.removeItem(key);
        });
    }

    function tab_submit(tab_name, button) {
        let tabLower = tab_name.toLowerCase();
        let msg = $('#' + tabLower + 'message').val().trim();
        let rejform = $('#submit' + tabLower);
        let holdDays = '';
        let type_name = "<?= $type_name ?>";

        if (!msg || msg.trim() === '') {
            $('#' + tabLower + '_error_msg').html('Please Enter Message');
            $('#' + tabLower + '_error_div').show().delay(6000).fadeOut();
            $('#' + tabLower + 'message').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                $(this).css("border", "");
                next();
            });
            return false;
        }
        if (tabLower === 'hold') {
            holdDays = $('#holddays').val();

            if (!holdDays || isNaN(holdDays) || parseInt(holdDays) <= 0 || parseInt(holdDays) >= 365) {
                $('#error_days_msg').html('Please enter a valid number of hold days (1-365).');
                $("#error_days_div").show().delay(6000).fadeOut();
                $('#holddays').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return false;
            }
        }
        let plus_tabname = '';
        tab_name = tab_name.charAt(0).toUpperCase() + tab_name.slice(1);
        if (tab_name == 'Reject' || tab_name == 'Recheck') {
            plus_tabname += 'ed';
        } else if (tab_name == 'Approve' || tab_name == 'Release') {
            plus_tabname += 'd';
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/submit_view_approval.php",
            type: 'POST',
            data: rejform.serialize() + "&action=" + tab_name + "&hold_days=" + holdDays,
            beforeSend: function() {
                $(".erp-loader").html(`
                    <div id="preloader-background">
                        <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                        <svg id="centre-logo" width="0.833in" height="0.931in">
                            <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                        </svg>
                    </div>
                `);
            },
            success: function(data) {

                let res = JSON.parse(data);

                if (res.status === 1) {
                    swal({
                            title: 'Collection Statement ' + tab_name + plus_tabname,
                            text: 'Successfully!',
                            icon: 'success',
                            confirmButtonColor: '#DD6B55'
                        },
                        function() {
                            window.location.href = "pending_statement.php";
                        });
                } else {
                    swal({
                        title: 'Error',
                        text: res.message,
                        icon: 'error',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        location.reload();
                    });
                }
            },
            error: function() {
                swal({
                    title: 'Error',
                    text: 'Unable to connect to the server at the moment. Please check your internet connection or contact the administrator if the issue persists.\n\nError details: ',
                    icon: 'error',
                    confirmButtonColor: '#DD6B55'
                });
            },
            complete: function() {
                $('.erp-loader').html('');
            }
        });
    }

    var query = "<?php echo $getall_query; ?>";
    var history_query = "<?php echo $history; ?>";

    function downloadexcel() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/view_excel.php",
            method: "POST",
            data: {
                query: query,
                history_query: history_query
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'collection_statement_view_' + Date.now() + '.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadpdf() {
        var url = "view_pdf.php?query=" + encodeURIComponent(query) + "&history=" + encodeURIComponent(history_query);
        window.open(url, '_blank');
    }
</script>