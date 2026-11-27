<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
include_once('classes/CommonFunction.php');
$session_id = $_SESSION['ERP_SESS_ID'];

if (!isset($_GET['id']) && !isset($_GET['pageName']) && !isset($_GET['type'])) {
    echo "<script>window.history.back();</script>";
} else {
    $id             = (int)($_GET['id'] ?? 0);
    $pageName       = mysqli_real_escape_string($con, $_GET['pageName'] ?? '');
    $tab            = mysqli_real_escape_string($con, $_GET['tab'] ?? '');
    $CommonFunction = new CommonFunction($con, $session_id, false);

    $row = $CommonFunction->getOCLViewDetails($id);

    if (!$row) {
        echo "Operator Credit Limit record not found.";
        exit;
    }

    $history_data = $row->history;
    $status       = $row->status;
    $dateFormat   = $row->dateFormat;

    // Back Page
    $backPages = [
        'My_Credit_Limit'      => 'my_credit_limit.php',
        'All_Credit_Limit'     => 'all_credit_limit.php',
        'Pending_Credit_Limit' => 'pending_credit_limit.php'
    ];

    $backUrl = $backPages[$pageName] ?? 'all_credit_limit.php';
}
?>
<title>View Operator Credit Limit Details : Suryam Group</title>
<link rel="stylesheet" href="css/skeleton.css">
<link rel="stylesheet" href="css/sweetalert.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">View Operator Credit Limit Details
                    <span class="float-right list_icon mb-2">
                        <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf"
                                style="color: #c12f2f;"></i></a>
                        <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download Excel"><i
                                class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <span class="float-right list_icon mt-1">
                            <form action="<?php echo $backUrl; ?>" method="POST" id="backView">
                                <input type="hidden" name="tab" value="<?php echo htmlspecialchars($tab); ?>">
                                <button type="submit" class="btn p-0 border-0 bg-transparent" title="Back">
                                    <i class="fa-duotone fa-square-left fa-2xl" style="--fa-primary-color: #1f4e8c; --fa-secondary-color: #4a90d9; --fa-secondary-opacity: 0.5;"></i>
                                </button>
                            </form>
                        </span>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Operator Credit Limit Details
                        </h5>
                    </div>

                    <div class="panel-body">
                        <div class="form-row">

                            <!-- Request Number -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Request No.: <strong><?php echo $CommonFunction->safe($row->req_no); ?></strong></p>
                                </div>
                            </div>

                            <!-- Operator Name -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Operator Name: <strong><?php echo $CommonFunction->safe($row->optr_nm); ?></strong></p>
                                </div>
                            </div>

                            <!-- Organisation -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Organisation: <strong><?php echo $CommonFunction->safe($row->orgn); ?></strong></p>
                                </div>
                            </div>

                            <!-- Project -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Project: <strong><?php echo $CommonFunction->safe($row->pname); ?></strong></p>
                                </div>
                            </div>

                            <!-- Sub Project -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Sub Project: <strong><?php echo $CommonFunction->safe($row->spname); ?></strong></p>
                                </div>
                            </div>

                            <!-- Prepared By -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Created By: <strong><?php echo !empty($row->created_by) ? getAllemployeedetails($con, $row->created_by) : 'Not Available'; ?></strong></p>
                                </div>
                            </div>

                            <!-- Prepared Date -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Created On: <strong><?php echo $CommonFunction->formatDateTime($row->created_on, $dateFormat . " H:i:s"); ?></strong></p>
                                </div>
                            </div>

                            <!-- From Date -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>From Date: <strong><?php echo $CommonFunction->formatDateTime($row->from_date, $dateFormat); ?></strong></p>
                                </div>
                            </div>

                            <!-- To Date -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>To Date: <strong><?php echo $CommonFunction->formatDateTime($row->to_date, $dateFormat); ?></strong></p>
                                </div>
                            </div>

                            <!-- Credit Limit Amount -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Credit Limit Amount: <strong>₹ <?php echo number_format((float)$row->amount, 2); ?></strong></p>
                                </div>
                            </div>

                            <!-- Approval Status -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>Status: <span class="badge" style="background-color:#1144a3;color:#fff;"><?php echo $CommonFunction->safe($status); ?></span></p>
                                </div>
                            </div>

                            <!-- Attachment -->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <strong>Attachment:</strong>
                                    <?php
                                    $attachment = trim($row->attmt ?? '');
                                    $fileName = basename($attachment);
                                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                    $fileUrl = "uploads/" . rawurlencode($fileName);
                                    ?>
                                    <div class="thumbnail text-center" style="width:100px; height:80px; margin:5px 0 0; padding:5px; display:flex; align-items:center; justify-content:center;">
                                        <?php if (!empty($attachment)) {
                                            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                        ?>
                                                <a href="<?php echo htmlspecialchars($fileUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank">
                                                    <img src="<?php echo htmlspecialchars($fileUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Attachment" style="max-width:100%; max-height:80px; object-fit:contain;">
                                                </a>
                                            <?php } elseif ($ext == 'pdf') { ?>
                                                <a href="<?php echo htmlspecialchars($fileUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" style="text-decoration:none; color:#d9534f; display:block;">
                                                    <div style="font-size:38px; font-weight:bold; line-height:45px;">PDF</div>
                                                    <div style="font-size:12px; color:#555;">Click to View</div>
                                                </a>
                                            <?php } else { ?>
                                                <a href="<?php echo htmlspecialchars($fileUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank">
                                                    <i class="fa fa-file-o" style="font-size:35px; display:block; margin-bottom:8px;"></i>
                                                    <?php echo $CommonFunction->safe($fileName); ?>
                                                </a>
                                            <?php }
                                        } else { ?>
                                            <div class="text-muted">
                                                <i class="fa fa-file-o" style="font-size:35px; display:block; margin-bottom:8px;"></i>
                                                Not Available
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
        <?php
        $menuurl          = "finance/CreditLimit/operator_credit_limit/pending_credit_limit.php";
        $menuid           = getMenuById($con, $menuurl);
        // $main_table_query = mysqli_query($con, "SELECT `org`, `prj`, `subprj`,`stage_no`,`status`,`created_by` FROM fin_optr_credit_limit WHERE id = '$id' LIMIT 1");
        // $main_table_obj   = mysqli_fetch_object($main_table_query);

        $stage       = $row->stage;
        $created_by  = $row->created_by;
        $apv_status  = $row->apv_status;

        $org_id      = $row->org_id;
        $prj_id      = $row->prj_id;
        $subprj_id   = $row->subprj_id;

        $request_amount = 'amount';

        $gettable           = 'fin_optr_credit_limit_history';
        $stageColumnHistory = "stage";
        $group_id_name      = 'group_id';

        $colfield1 = 'parent_id';
        $colfield2 = 'approve_by';
        $colfield3 = 'status';

        $refdata1 = $id;
        $dept_id  = getdeptid($con, $created_by);

        $where   = "$colfield1 = '$refdata1' ORDER BY `id` DESC LIMIT 1";
        $groupid = getDbResult($con, 'group_id', $gettable, $where);

        $empdtls = [];
        if ($pageName == 'Pending_Credit_Limit') {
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
            'req_no'        => $row->req_no,
            'menu_id'       => $menuid,
            'status'        => $apv_status,
            'stage'         => $stage,
            'created_by'    => $created_by,
            'org_id'        => $org_id,
            'prj_id'        => $prj_id,
            'subprj_id'     => $subprj_id,
            'amount'        => $request_amount,
            'amount_value'  => $row->amount,
            'hstatus_nm'    => $colfield3,
            'hstage_nm'     => $stageColumnHistory,
            'groupid_nm'    => $group_id_name,
            'htable'        => $gettable,
            'approveby_nm'  => $colfield2,
            'hparentid_nm'  => $colfield1
        ];

        if ($pageName == 'Pending_Credit_Limit') :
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
        if (count($history_data) > 0) : $i = 1; ?>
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
                                        <?php foreach ($history_data as $row) : ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td><?php echo $CommonFunction->safe($row->sts_remark); ?></td>
                                                <td><?php echo getAllemployeedetails($con, $row->approve_by); ?></td>
                                                <td><?php echo $CommonFunction->safe($row->msg); ?></td>
                                                <td><?php echo $CommonFunction->formatDateTime($row->approve_date, $dateFormat . ' H:i:s'); ?></td>
                                                <td><?php echo $CommonFunction->safe($row->appv_ip); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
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

    if (pageName === "Pending_Credit_Limit") {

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
<script src="js/commonFunctions.js"></script>
<script>
    // For browser back
    handleBrowserBack('backView');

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
            url: "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/operator_credit_limit/ajax/ocl_approval_ajax.php",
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
                        title: 'Operator Credit Limit ' + tab_name + plus_tabname,
                        text: res.message || 'Successfully!',
                        icon: 'success',
                        confirmButtonColor: buttonColor
                    }, function() {
                        window.location.href = "pending_credit_limit.php";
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

    function downloadexcel() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/operator_credit_limit/ajax/ocl_excel_pdf_view_ajax.php",
            method: "POST",
            data: {
                action: 'excel',
                ocl_id: <?php echo $id; ?>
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
        var url = "ajax/ocl_excel_pdf_view_ajax.php?action=" + "pdf" + "&ocl_id=" + <?php echo $id; ?>;
        window.open(url, '_blank');
    }
</script>