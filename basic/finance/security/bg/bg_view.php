<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
include_once('classes/BGFunction.php');
$session_id = $_SESSION['ERP_SESS_ID'];

if (!isset($_GET['id']) && !isset($_GET['pageName']) && !isset($_GET['type'])) {
    echo "<script>window.history.back();</script>";
} else {
    $id           = $_GET['id'];
    $pageName     = mysqli_real_escape_string($con, $_GET['pageName']) ?? '';
    $bgFunction   = new BGFunction($con, $session_id, false);
    $tab          = mysqli_real_escape_string($con, $_GET['tab'] ?? '');

    $getall_query = "SELECT x.`id`, x.`orgnstion`, x.`created_by`, x.`created_on`, x.`bgdoc_no`, x.`bgd_dt`, x.`bgexpr_dt`, x.`sanction_name`, x.`bg_bnknm`, x.`bg_amnt`, x.`dept_bg`, x.`isuedto`, x.`state_bg`, x.`purpose_bg`, x.`in_favour_of`, x.`bgclaim_dt`, x.`bg_attch`, x.`totl_amnt`, o.`organisation` AS org FROM `fin_bgdtls` x JOIN `prj_organisation` o ON o.`id` = x.`orgnstion` WHERE x.`id`='$id'";
    $get_data   = mysqli_query($con, $getall_query);
    $row        = mysqli_fetch_object($get_data);

    $dateFormat = getdateformat($con);
    // ====================================================
    // Status
    // ====================================================
    $table     = 'fin_bg_enquiry_msgs';
    $fieldname = 'bg_id';
    $refid     = $id;
    $getfield  = "remarks";
    $statuscol = 'bg_status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $backPages = [
        'My_BG'      => 'my_bg.php',
        'All_BG'     => 'all_bg.php',
        'Pending_BG' => 'pending_bg.php',
    ];
    $backUrl = $backPages[$pageName] ?? 'all_bg.php';
}
?>
<title>View BG Details : Suryam Group</title>
<link rel="stylesheet" href="css/bg_style.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">View BG Details
                    <span class="float-right list_icon mb-2">
                        <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf"
                                style="color: #c12f2f;"></i></a>
                        <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download Excel"><i
                                class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <form action="<?php echo $backUrl; ?>" method="POST" class="d-inline-block">
                            <input type="hidden" name="tab" value="<?php echo htmlspecialchars($tab); ?>">
                            <button type="submit" class="btn p-0 border-0 bg-transparent" title="Back" data-toggle="tooltip" data-placement="top">
                                <i class="fa-duotone fa-square-left fa-2xl"
                                    style="--fa-primary-color: #1f4e8c; --fa-secondary-color: #4a90d9; --fa-secondary-opacity: 0.5;"></i>
                            </button>
                        </form>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> BG Details

                        </h5>
                    </div>
                    <div class="panel-body">
                        <div class="form-row">

                            <!-- Organisation -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Organisation: <strong><?php echo $bgFunction->safe($row->org); ?></strong></p>
                                </div>
                            </div>

                            <!-- Prepared By -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Prepared By: <strong><?php echo !empty($row->created_by) ? getAllemployeedetails($con, $row->created_by) : 'Not Available'; ?></strong></p>
                                </div>
                            </div>

                            <!-- Prepared Date -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Prepared Date: <strong><?php echo $bgFunction->formatDateTime($row->created_on, $dateFormat); ?></strong></p>
                                </div>
                            </div>

                            <!-- Document Number -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Doc No.: <strong><?php echo $bgFunction->safe($row->bgdoc_no); ?></strong></p>
                                </div>
                            </div>

                            <!-- BG Date -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>BG Date: <strong><?php echo $bgFunction->formatDateTime($row->bgd_dt, $dateFormat); ?></strong></p>
                                </div>
                            </div>

                            <!-- Expiry Date -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Expiry Date: <strong><?php echo $bgFunction->formatDateTime($row->bgexpr_dt, $dateFormat); ?></strong></p>
                                </div>
                            </div>

                            <!-- Sanction ID -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Sanction ID: <strong><?php echo $bgFunction->safe($row->sanction_name); ?></strong></p>
                                </div>
                            </div>

                            <!-- Bank Name -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Bank Name: <strong><?php echo $bgFunction->safe($row->bg_bnknm); ?></strong></p>
                                </div>
                            </div>

                            <!-- BG Amount -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Amount: <strong>₹ <?php echo number_format((float)$row->bg_amnt, 2); ?></strong></p>
                                </div>
                            </div>

                            <!-- Total Amount -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Total Amount: <strong>₹ <?php echo number_format((float)$row->totl_amnt, 2); ?></strong></p>
                                </div>
                            </div>

                            <!-- Department -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Department: <strong><?php echo $bgFunction->safe($row->dept_bg); ?></strong></p>
                                </div>
                            </div>

                            <!-- Issued To -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Issued To: <strong><?php echo $bgFunction->safe($row->isuedto); ?></strong></p>
                                </div>
                            </div>

                            <!-- State -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>State: <strong><?php echo $bgFunction->safe($state_name); ?></strong></p>
                                </div>
                            </div>

                            <!-- Purpose -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Purpose: <strong><?php echo $bgFunction->safe($row->purpose_bg); ?></strong></p>
                                </div>
                            </div>

                            <!-- In Favour Of -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>In Favour Of: <strong><?php echo $bgFunction->safe($row->in_favour_of); ?></strong></p>
                                </div>
                            </div>

                            <!-- Claim Date -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Claim Date: <strong><?php echo $bgFunction->formatDateTime($row->bgclaim_dt, $dateFormat); ?></strong></p>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Status: <span class="badge" style="background-color:#1144a3;color:#fff;"><?php echo $bgFunction->safe($status); ?></span></p>
                                </div>
                            </div>

                            <!-- Main Attachment -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <strong>Attachment:</strong>
                                    <?php
                                    $attachment = $row->bg_attch ?? '';
                                    $ext        = strtolower(pathinfo($attachment, PATHINFO_EXTENSION));

                                    if (!empty($attachment)) {
                                        if (in_array($ext, ['gif', 'jpg', 'jpeg', 'png'])) {
                                    ?>
                                            <a href="uploads/<?php echo rawurlencode(basename($attachment)); ?>" target="_blank">
                                                <img src="uploads/<?php echo htmlspecialchars($attachment, ENT_QUOTES, 'UTF-8'); ?>" class="thumbnail" alt="Attachment" width="150" height="100" style="object-fit:contain;">
                                            </a>
                                        <?php } else { ?>
                                            <a href="../uploads/<?php echo rawurlencode(basename($attachment)); ?>" target="_blank" style="color:blue;">
                                                <?php echo $bgFunction->safe(basename($attachment)); ?>
                                            </a>
                                    <?php }
                                    } else {
                                        echo 'Not Available';
                                    }
                                    ?>
                                </div>
                            </div>

                            <!-- Other Attachments -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <strong>Other Attachments:</strong>
                                    <?php
                                    $attachQuery = mysqli_query($con, "SELECT `id`,`attach_file`,`bg_id` FROM `fin_bgapndtls` WHERE `bg_id` = $id ORDER BY `id` ");
                                    if ($attachQuery && mysqli_num_rows($attachQuery) > 0) {
                                        while ($attachmentData = mysqli_fetch_object($attachQuery)) {
                                            $otherAttachment = $attachmentData->attach_file;
                                            $ext = strtolower(pathinfo($otherAttachment, PATHINFO_EXTENSION));

                                            if (in_array($ext, ['gif', 'jpg', 'jpeg', 'png'])) {
                                    ?>
                                                <div class="mb-2">
                                                    <a href="uploads/<?php echo rawurlencode(basename($otherAttachment)); ?>" target="_blank">
                                                        <img src="uploads/<?php echo htmlspecialchars($otherAttachment, ENT_QUOTES, 'UTF-8'); ?>" class="thumbnail" alt="Attachment" width="150" height="100" style="object-fit:contain;">
                                                    </a>
                                                </div>
                                            <?php } else { ?>
                                                <div class="mb-2">
                                                    <a href="uploads/<?php echo rawurlencode(basename($otherAttachment)); ?>" target="_blank" style="color:blue;">
                                                        <?php echo $bgFunction->safe(basename($otherAttachment)); ?>
                                                    </a>
                                                </div>
                                    <?php }
                                        }
                                    } else {
                                        echo 'Not Available';
                                    }
                                    ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Security Details
                        </h5>
                    </div>

                    <div class="panel-body">
                        <div class="form-row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <h6 class="fw-bolder atch">Security Type:</h6>

                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th>Sl No</th>
                                                <th>Security Type</th>
                                                <th>Document No.</th>
                                                <th>Amount</th>
                                                <th>Amount Used</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sl       = 1;
                                            $slctapnd_qry = "SELECT `id`, `bg_id`, `secrytpe`, `document_number`, `fd_amount`, `amount_used` FROM `fin_bgapndtls` WHERE `bg_id`='$id'";
                                            $slctapnd     = mysqli_query($con, $slctapnd_qry);

                                            if (mysqli_num_rows($slctapnd) > 0) {
                                                while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                                                    if ($fetchbgap->secrytpe == "FD") {
                                                        $fin_fddDetails = mysqli_query($con, "SELECT `id`, `fd_no`, `fd_amt`, `remaingfd_amt` FROM `fin_fddtls` WHERE `id`='$fetchbgap->document_number'");
                                                        $fetchfdDetails = mysqli_fetch_object($fin_fddDetails);

                                                        $docnum     = $fetchfdDetails->fd_no ?? 'Not Available';
                                                        $amount     = $fetchfdDetails->fd_amt ?? '0.00';
                                                    } else {
                                                        $docnum = $fetchbgap->document_number;
                                                        $amount = $fetchbgap->amount_used;
                                                    }
                                            ?>
                                                    <tr>
                                                        <td><?php echo $sl; ?></td>
                                                        <td><?php echo $bgFunction->safe($fetchbgap->secrytpe); ?></td>
                                                        <td><?php echo $bgFunction->safe($docnum); ?></td>
                                                        <td><?php echo $bgFunction->safe($amount); ?></td>
                                                        <td><?php echo $bgFunction->safe($fetchbgap->amount_used); ?></td>
                                                    </tr>
                                            <?php
                                                    $sl++;
                                                }
                                            } else {
                                                echo '<tr><td colspan="5" class="text-center">No Records Found</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 float-right">
                                    <div class="form-group float-right">
                                        <label for="tol">Total Amount</label>
                                        <input type="text" name="tol" id="tol" value="<?php echo $bgFunction->safe($row->totl_amnt); ?>" class="form-control" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $menuurl          = "finance/security/bg/pending_bg.php";
        $menuid           = getMenuById($con, $menuurl);
        $main_table_query = mysqli_query($con, "SELECT `orgnstion`, `prj`, `subprj`,`stage_no`,`status`,`created_by` FROM fin_bgdtls WHERE id = '$id' LIMIT 1");
        $main_table_obj   = mysqli_fetch_object($main_table_query);

        $stage       = $main_table_obj->stage_no;
        $created_by  = $main_table_obj->created_by;
        $apv_status  = $main_table_obj->status;

        $org_id      = $main_table_obj->orgnstion;
        $prj_id      = $main_table_obj->prj;
        $subprj_id   = $main_table_obj->subprj;

        $request_amount = 'bg_amnt';

        $gettable           = 'fin_bg_enquiry_msgs';
        $stageColumnHistory = "stage_no";
        $group_id_name      = 'group_id';

        $colfield1 = 'bg_id';
        $colfield2 = 'created_by';
        $colfield3 = 'bg_status';

        $refdata1 = $id;
        $dept_id  = getdeptid($con, $created_by);

        $where   = "$colfield1 = '$refdata1' ORDER BY `id` DESC LIMIT 1";
        $groupid = getDbResult($con, 'group_id', $gettable, $where);

        $empdtls = [];
        if ($pageName == 'Pending_BG') {
            $appfirstid  = checkbutton($con, $menuid, $stage, $apv_status, $prj_id, $subprj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id, $group_id_name, $groupid);
            $empdtls     = explode(',', $appfirstid);
        }

        $actions     = [];

        if (in_array($session_id, $empdtls)) {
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
            'status'        => $apv_status,
            'stage'         => $stage,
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
            'hparentid_nm'  => $colfield1,
            'sub_type'      => $sub_type
        ];

        if ($pageName == 'Pending_BG') :
            if ($apv_status != '3' && in_array($session_id, $empdtls)) :
        ?>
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
                                                    <input type="hidden" name="old_sessionid" value="<?php echo $session_id; ?>">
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
            <?php
            endif;
        endif;
        $history      = "SELECT `id`, `bg_id`, `remarks`, `message`, `created_on`, `ip_address`, `created_by` FROM `fin_bg_enquiry_msgs` WHERE `bg_id`='$id' ORDER BY `id` DESC";
        $history_data = mysqli_query($con, $history);

        if (mysqli_num_rows($history_data) > 0) : $i = 1; ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail:</h5>
                        </div>
                        <div class="panel-body" style="padding: 5px;">
                            <div class="table-responsive fixed-table-container">
                                <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
                                    <thead>
                                        <tr class="bg-success">
                                            <th>Sl. No.</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Action By</th>
                                            <th class="text-center">Message</th>
                                            <th class="text-center">Trail Date and Time</th>
                                            <th class="text-center">IP Address</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <?php while ($row1 = mysqli_fetch_object($history_data)) : ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td><?php echo $bgFunction->safe($row1->remarks); ?></td>
                                                <td><?php echo getAllemployeedetails($con, $row1->created_by); ?></td>
                                                <td><?php echo $bgFunction->safe($row1->message); ?></td>
                                                <td><?php echo $bgFunction->formatDateTime($row1->created_on, $dateFormat . ' H:i:s'); ?></td>
                                                <td><?php echo $bgFunction->safe($row1->ip_address); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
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
    const session_id = "<?php echo $session_id; ?>";

    if (pageName === "Pending_BG") {

        const key = "tab_" + session_id + "_" + main_id;

        // Lock expires if not updated for 5 seconds
        const LOCK_TIMEOUT = 5000;

        // Update heartbeat every 2 seconds
        const HEARTBEAT_INTERVAL = 2000;

        const now = Date.now();

        const existingLock = JSON.parse(localStorage.getItem(key));

        if (existingLock) {

            // Lock still active
            if (now - existingLock.time < LOCK_TIMEOUT) {
                alert("This record is already opened in another tab!");
                window.location.href = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/bobbank/Collection/pending_statement.php";
            } else {
                localStorage.removeItem(key);
            }
        }

        // Create lock
        function updateHeartbeat() {
            localStorage.setItem(key, JSON.stringify({
                time: Date.now()
            }));
        }
        updateHeartbeat();

        const heartbeat = setInterval(updateHeartbeat, HEARTBEAT_INTERVAL);

        // Remove lock on normal close/refresh
        window.addEventListener("beforeunload", function() {
            clearInterval(heartbeat);
            localStorage.removeItem(key);

        });

    }
</script>
<script>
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
        // button color
        let buttonColor = {
            'Approve': '#198754', // Green
            'Release': '#0D6EFD', // Blue
            'Reject': '#DC3545', // Red
            'Recheck': '#FD7E14', // Orange
            'Hold': '#6C757D' // Grey
        } [tab_name] || '#0D6EFD';
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/security/bg/ajax/bg_approval_ajax.php",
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
            success: function(res) {
                res = typeof res === 'string' ? JSON.parse(res) : res;

                if (res.status == 1) {
                    swal({
                        title: 'BG ' + tab_name + plus_tabname,
                        text: res.message || 'Successfully!',
                        icon: 'success',
                        confirmButtonColor: buttonColor
                    }, function() {
                        window.location.href = "pending_bg.php";
                    });
                } else {
                    swal({
                        title: 'Error',
                        text: res.message || 'Something went wrong.',
                        icon: 'error',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        location.reload();
                    });
                }
            },

            error: function(xhr, status, error) {
                console.log('AJAX Error:', xhr.responseText);
                console.log('Status:', status);
                console.log('Error:', error);

                swal({
                    title: 'Error',
                    text: 'Unable to process your request. Please try again.',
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
    var append_query = "<?php echo $slctapnd_qry; ?>";
    var history_query = "<?php echo $history; ?>";

    function downloadexcel() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/security/bg/ajax/bg_view_pdf_excel_ajax.php",
            method: "POST",
            data: {
                query: query,
                append_query: append_query,
                history_query: history_query,
                action: 'excel'
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'view_bg_details_' + Date.now() + '.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadpdf() {
        var url = "ajax/bg_view_pdf_excel_ajax.php?query=" + encodeURIComponent(query) + "&append_query=" + encodeURIComponent(append_query) + "&history_query=" + encodeURIComponent(history_query) + "&action=" + "pdf";
        window.open(url, '_blank');
    }
</script>