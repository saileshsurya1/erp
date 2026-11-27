<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once('Common_Pagination/pagination.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $getall_query = "SELECT x.id , x.req_no , x.head , x.no_of_days , x.created_by , x.stage_no , x.apv_status , x.created_on, m.fullname AS created_by_name FROM fin_creditor_customer_auto_blocking x LEFT JOIN mstr_emp m ON m.id = x.created_by WHERE x.`id` = '$id'";

    $get_data  = mysqli_query($con, $getall_query);
    $row       = mysqli_fetch_object($get_data);

    $table     = 'fin_creditor_customer_auto_blocking_history';
    $fieldname = 'parent_id';
    $refid     = $id;
    $getfield  = "sts_remark";
    $statuscol = 'status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $head_name = [
        1 => 'Supplier',
        2 => 'Vendor',
        3 => 'Transport',
        4 => 'Creditor',
        5 => 'Customer'
    ];
}
?>
<title>Creditor & Customer Auto-Blocking View</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Creditor & Customer Auto-Blocking
                    <span class="float-right list_icon mb-2">
                        <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf"
                                style="color: #c12f2f;"></i></a>
                        <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download Excel"><i
                                class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="javascript:history.back()" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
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
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Request No :</strong> <?= htmlspecialchars($row->req_no); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Head :</strong> <?= $head_name[$row->head]; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Time Set (Days) :</strong> <?= htmlspecialchars($row->no_of_days); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <p><strong>Created On :</strong> <?= date('d-m-Y H:i:s', strtotime($row->created_on)); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>Request By :</strong> <?= getAllemployeedetails($con, $row->created_by); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <p><strong>Status :</strong> <?= $status; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $menuurl            = "master_fin/ManageCreditorCustomerAutoBlocking/pending_auto_blocking.php";
        $menuid             = getMenuById($con, $menuurl);
        $total_aprv_stage   = getTotalapprovalstage($con, $menuid);
        $main_table_query   = mysqli_query($con, "SELECT `req_no`,`stage_no`,`apv_status`,`created_by`,org_id,prj_id,subprj_id FROM fin_creditor_customer_auto_blocking WHERE  id = '$id' ");
        $main_data          = mysqli_fetch_object($main_table_query);
        $stage_no           = $main_data->stage_no;
        $created_by         = $main_data->created_by;
        $apval_status       = $main_data->apv_status;
        $prj_id             = $main_data->prj_id;
        $subprj_id          = $main_data->subprj_id;
        $org_id             = $main_data->org_id;
        $gettable           = 'fin_creditor_customer_auto_blocking_history'; //history_table
        $colfield1          = 'parent_id'; //history_table_column
        $colfield2          = 'approve_by'; //history_table_column
        $colfield3          = 'status'; //history_table_column
        $refdata1           = $id;
        $dept_id            = getdeptid($con, $created_by);
        $request_amount     = '';
        $stageColumnHistory = "stage";
        $tblid              = 'id';
        $appfirstid = checkbutton($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id);
        $empdtls    = explode(',', $appfirstid);
        $actions    = [];

        if (in_array($sessionid, $empdtls)) {
            if ($apval_status == '4') {
                // Show only 'release' if on hold
                $actions['release'] = ['label' => 'Release', 'color' => 'warning'];
            } else {
                // Normal actions if not on hold
                $actions = [
                    'approve' => ['label' => 'Approver', 'color' => 'success'],
                    'recheck' => ['label' => 'Recheck', 'color' => 'info'],
                    'hold'    => ['label' => 'Hold',    'color' => 'warning'],
                    'reject'  => ['label' => 'Reject',  'color' => 'danger']
                ];
            }
        }
        if (isset($_GET['pageName']) && $_GET['pageName'] == 'Pending_Auto_Blocking') :
            if ($apval_status != '3' && in_array($sessionid, $empdtls)) : ?>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-info panel-tight">
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="pull-left">
                                    <div class="nav nav-pills">
                                        <?php foreach ($actions as $act => $info): ?>
                                            <a class="btn btn-<?= $info['color'] ?>" href="#<?= $act ?>-pills" data-toggle="tab" name="<?= $act ?>" id="<?= $id ?>"><?= ucfirst($act) ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-body p-1">
                                <div class="tab-content">
                                    <?php foreach ($actions as $action => $data): ?>
                                        <div class="tab-pane fade <?= $action == 'approve' || $action == 'release' ? 'active in' : '' ?>" id="<?= $action ?>-pills">
                                            <div class="row">
                                                <form id="submit<?= $action ?>" method="post" class="forms-sample" enctype="multipart/form-data">
                                                    <!-- Hidden Fields -->
                                                    <input type="hidden" name="parent_id" value="<?= $id; ?>">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>">
                                                    <input type="hidden" name="status" value="<?= $apval_status; ?>">
                                                    <input type="hidden" name="stage" value="<?= $stage_no; ?>">
                                                    <input type="hidden" name="action" value="<?= $action; ?>">
                                                    <input type="hidden" name="req_no" value="<?= $row->req_no; ?>">
                                                    <input type="hidden" name="created_by" value="<?= $row->created_by; ?>">
                                                    <input type="hidden" name="org_id" value="<?= $org_id; ?>">
                                                    <input type="hidden" name="prj_id" value="<?= $prj_id; ?>">
                                                    <input type="hidden" name="subprj_id" value="<?= $subprj_id; ?>">
                                                    <input type="hidden" name="old_sessionid" value="<?= $sessionid; ?>">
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
        $history = "SELECT sts_remark,msg,approve_date,approve_by,appv_ip FROM `fin_creditor_customer_auto_blocking_history` WHERE `parent_id` = $id ORDER BY  `id` desc";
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
                                            <td><?= $i++; ?></td>
                                            <td><?= $row1->sts_remark; ?></td>
                                            <td><?= getAllemployeedetails($con, $row1->approve_by); ?></td>
                                            <td><?= $row1->msg; ?></td>
                                            <td><?= date('d-m-Y H:i:s', strtotime($row1->approve_date)); ?></td>
                                            <td><?= $row1->appv_ip; ?></td>
                                        </tbody>
                                    <?php endwhile; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif;
        $archive_history = "SELECT id,req_no,head,no_of_days,created_on,created_by,status from fin_creditor_customer_auto_blocking where head = '$row->head' and status = '0' AND id != '$id' ORDER BY `id` DESC";
        $archive_history_data = mysqli_query($con, $archive_history);
        if (mysqli_num_rows($archive_history_data) > 0) : $i = 1; ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i
                                    class="fa-duotone fa-rectangle-list fa-beat"></i> Archived Trail: </h5>
                        </div>
                        <div class="panel-body" style="padding: 5px;">
                            <div class="table-responsive fixed-table-container ">
                                <table class="table table-bordered table-fixed thead mb-0">
                                    <thead>
                                        <tr class="bg-success">
                                            <th>Sl.NO</th>
                                            <th class="text-center">Request No.</th>
                                            <th class="text-center">Head</th>
                                            <th class="text-center">Time Set (Days)</th>
                                            <th class="text-center">Action By</th>
                                            <th class="text-center">Action Date</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Details</th>
                                        </tr>
                                    </thead>
                                    <?php while ($row = mysqli_fetch_object($archive_history_data)) :
                                        $colors   = colorOptionsPagination('6');
                                        $st_style = $colors['style']; ?>

                                        <tbody class="text-center">
                                            <td><?= $i++; ?></td>
                                            <td><?= $row->req_no; ?></td>
                                            <td><?= $head_name[$row->head]; ?></td>
                                            <td><?= $row->no_of_days; ?></td>
                                            <td><?= getAllemployeedetails($con, $row->created_by); ?></td>
                                            <td><?= date(getdateformat($con) . ' H:i:s', strtotime($row->created_on)); ?></td>
                                            <td><span class="badgepending" style="<?= $st_style; ?>">Archived</span></td>
                                            <td><button type="button"
                                                    class="btn btn-success btn-xs mb-1"
                                                    onclick="historyDetails(this, <?php echo $row->id; ?>)">
                                                    <i class="fa-solid fa-eye"></i> Details
                                                </button></td>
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
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    const url = new URLSearchParams(window.location.search);
    const main_id = url.get('id');
    const pageName = url.get('pageName');
    const session_id = "<?php echo $sessionid; ?>";
    if (pageName === "Pending_Auto_Blocking") {
        const key = "tab_" + session_id + main_id;
        if (localStorage.getItem(key)) {
            alert("This record is already opened in another tab!");
            window.location.href = "pending_auto_blocking.php";
        } else {
            localStorage.setItem(key, "opened");
        }
        window.addEventListener("beforeunload", function() {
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
        const tabName = {
            approve: [' Approved', '#28a745 !important'],
            recheck: [' Rechecked', '#17a2b8 !important'],
            reject: [' Rejected', '#dc3545 !important'],
            hold: [' Hold', '#ffc107 !important'],
            release: [' Released', '#fd7e14 !important']
        };
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/ManageCreditorCustomerAutoBlocking/submit_view_approval.php",
            type: 'POST',
            data: rejform.serialize() + "&action=" + tab_name + "&hold_days=" + holdDays,
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'Auto-Bocking ' + tabName[tab_name][0],
                        text: 'Successfully!',
                        type: 'success',
                        confirmButtonColor: tabName[tab_name][1]
                    }, function() {
                        window.history.back();
                    });
                } else {
                    swal({
                        title: 'Error',
                        text: 'There was an error processing your request. Please try again.',
                        type: 'error',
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
                    type: 'error',
                    confirmButtonColor: '#DD6B55'
                });
            }
        });
    }

    function historyDetails(btn, id) {
        let currentRow = $(btn).closest('tr');
        if (currentRow.next().hasClass('history-row')) {
            currentRow.next().remove();
            return;
        }
        $('.history-row').remove();
        let loader = `<tr class="history-row">
            <td colspan="8" style="text-align:center; padding:15px;">
                <i class="fa fa-spinner fa-spin" style="font-size:25px;"></i>
            </td>
        </tr>`;
        currentRow.after(loader);
        $.ajax({
            url: 'archive_history.php',
            type: 'POST',
            data: {
                action: "view_history",
                id: id
            },
            success: function(response) {
                currentRow.next('.history-row').html(`
                <td colspan="8">${response}</td>
            `);
            },
            error: function() {
                currentRow.next('.history-row').html(`
                <td colspan="8" style="color:red; text-align:center;">
                    Failed to load history
                </td>
            `);
            }
        });
    }
    var query = "<?= $getall_query; ?>";
    var history_query = "<?= $history; ?>";
    var archive_history = "<?= $archive_history; ?>";

    function downloadexcel() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/ManageCreditorCustomerAutoBlocking/view_excel.php",
            method: "POST",
            data: {
                query: query,
                history_query: history_query,
                archive_history: archive_history
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = '<?= "view_excel_" . date("dmYHis") . ".csv"; ?>';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadpdf() {
        var url = "view_pdf.php?query=" + encodeURIComponent(query) + "&history=" + encodeURIComponent(history_query) + "&archive_history=" + encodeURIComponent(archive_history);
        window.open(url, '_blank');
    }
</script>