<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once('Common_Pagination/pagination.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

if (!isset($_GET['id']) && !isset($_GET['pageName']) && !isset($_GET['type'])) {
    echo "<script>window.history.back();</script>";
} else {
    $id           = $_GET['id'];
    $pageName     = mysqli_real_escape_string($con, $_GET['pageName'] ?? '');
    $tab          = mysqli_real_escape_string($con, $_GET['tab'] ?? '');

    $getall_query = "SELECT x.id, x.req_no, x.subtype, z.subtypenm AS subtype_name, x.beneficiary_id, x.beneficiary_nm, x.acc_typ, x.accnm, y.accnm AS account_name, x.acc_num, x.account_no, x.import_type, x.created_by, y.bnkname, x.creation_on, x.attmt FROM fin_beneficiary_virtual_accuntdtls x LEFT JOIN fin_bankaccount y ON y.id = x.accnm LEFT JOIN fin_grouping_subtype z ON z.id = x.subtype WHERE x.id = '$id'";

    $get_data  = mysqli_query($con, $getall_query);
    $row       = mysqli_fetch_object($get_data);

    if ($row->acc_typ == '1') {

        $sql_bank = mysqli_query($con, "SELECT cifno, bnkname, branch, ifsc FROM fin_bank WHERE id = '$row->bnkname'");
    } elseif ($row->acc_typ == '2') {

        $sql_bank = mysqli_query($con, "SELECT NULL AS cifno, bnkname, bnkbranchnm AS branch, ifsc FROM fin_work_capital WHERE id = '$row->bnkname'");
    }

    if ($sql_bank) {
        $bank_row = mysqli_fetch_object($sql_bank);
    }

    /* Status */
    $table     = 'fin_beneficiary_virtual_accunt_apvl';
    $fieldname = 'benficary_acunt_id';
    $refid     = $id;
    $getfield  = "remarks";
    $statuscol = 'act_status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $backPages = [
        'My_Virtual_Account_Addition'      => 'my_virtual_account.php',
        'All_Virtual_Account_Addition'     => 'all_virtual_account.php',
        'Pending_Virtual_Account_Addition' => 'pending_virtual_account.php',
    ];
    $backUrl = $backPages[$pageName] ?? 'all_virtual_account.php';
}
?>
<title>Virtual Account Addition View</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Virtual Account Addition View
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
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details
                        </h5>
                    </div>
                    <div class="panel-body">
                        <div class="form-row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>Request No :</strong>
                                        <?php echo !empty($row->req_no) ? htmlspecialchars($row->req_no) : 'Not Available'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>SubType :</strong>
                                        <?php echo !empty($row->subtype_name) ? htmlspecialchars($row->subtype_name) : 'Not Available'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>Beneficiary Name :</strong>
                                        <?php echo !empty($row->beneficiary_nm) ? htmlspecialchars($row->beneficiary_nm) : 'Not Available'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>Account Type :</strong>
                                        <?php
                                        if ($row->acc_typ == '1') {
                                            echo 'Bank Account';
                                        } elseif ($row->acc_typ == '2') {
                                            echo 'Working Capital';
                                        } else {
                                            echo 'Not Available';
                                        }
                                        ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>Account Name :</strong>
                                        <?php echo !empty($row->account_name) ? htmlspecialchars($row->account_name) : 'Not Available'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>Account Number :</strong>
                                        <?php echo !empty($row->acc_num) ? htmlspecialchars($row->acc_num) : 'Not Available'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>Bank Name :</strong>
                                        <?php echo !empty($bank_row->bnkname) ? htmlspecialchars($bank_row->bnkname) : 'Not Available'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>Branch Name :</strong>
                                        <?php echo !empty($bank_row->branch) ? htmlspecialchars($bank_row->branch) : 'Not Available'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>IFSC Code :</strong>
                                        <?php echo !empty($bank_row->ifsc) ? htmlspecialchars($bank_row->ifsc) : 'Not Available'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>CIF Number :</strong>
                                        <?php echo !empty($bank_row->cifno) ? htmlspecialchars($bank_row->cifno) : 'Not Available'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>Virtual Account Number :</strong>
                                        <?php echo !empty($row->account_no) ? htmlspecialchars($row->account_no) : 'Not Available'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>Bulk Import :</strong>
                                        <?php echo ($row->import_type == '1') ? 'Yes' : 'No'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>Created By :</strong>
                                        <?php echo !empty($row->created_by) ? getAllemployeedetails($con, $row->created_by) : 'Not Available'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p>
                                        <strong>Created On :</strong>
                                        <?php echo !empty($row->creation_on) ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($row->creation_on))) : 'Not Available'; ?>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-3 col-md-6 col-sm-6 col-xs-12">
                                <p><strong>Status :</strong> <?php echo $status ?? 'Not Available'; ?></p>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <strong>Attachment :</strong>
                                    <?php $ext = strtolower(pathinfo($row->attmt, PATHINFO_EXTENSION));
                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) { ?>
                                        <a href="images/<?php echo $row->attmt; ?>" target="_blank">
                                            <img src="images/<?php echo $row->attmt; ?>" style="width: 100%; height: 60px; object-fit: contain;" alt="<?php echo !empty($row->attmt) ? $row->attmt : 'Not Available'; ?>">
                                        </a>
                                    <?php } else { ?>
                                        <span>Not Available</span>
                                    <?php }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $menuurl            = "master_fin/virtual_account_addition/pending_virtual_account.php";
        $menuid             = getMenuById($con, $menuurl);
        $total_aprv_stage   = getTotalapprovalstage($con, $menuid);
        $main_table_query   = mysqli_query($con, "SELECT req_no,`stage_no`,`apvl_status`,`created_by`,`org_id`,`prj_id`,`subprj_id` FROM fin_beneficiary_virtual_accuntdtls WHERE  id = '$id'");
        $benelist           = mysqli_fetch_object($main_table_query);
        $stage_no           = $benelist->stage_no;
        $created_by         = $benelist->created_by;
        $apval_status       = $benelist->apvl_status;
        $org_id             = $benelist->org_id;
        $prj_id             = $benelist->prj_id;
        $subprj_id          = $benelist->subprj_id;
        $gettable           = 'fin_beneficiary_virtual_accunt_apvl'; //history_table
        $colfield1          = 'benficary_acunt_id'; //history_table_column
        $colfield2          = 'aprvl_id'; //history_table_column
        $colfield3          = 'act_status'; //history_table_column
        $refdata1           = $id;
        $dept_id            = getdeptid($con, $created_by);
        $request_amount     = '';
        $stageColumnHistory = "aprvl_stage";
        $group_id_name      = 'group_id';
        $where              = "$colfield1 = '$refdata1' ORDER BY `id` DESC LIMIT 1";
        $groupid            = getDbResult($con, 'group_id', $gettable, $where);
        $appfirstid         = checkbutton($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id, $group_id_name, $groupid);
        $empdtls            = explode(',', $appfirstid);
        $actions            = [];
        if (in_array($sessionid, $empdtls)) {
            if ($apval_status == '4') {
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
        if ($pageName == 'Pending_Virtual_Account_Addition') :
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
        $history = "SELECT remarks,msg,updated_on,aprvl_id,ip_address FROM `fin_beneficiary_virtual_accunt_apvl` WHERE `benficary_acunt_id` = $id ORDER BY  `id` DESC";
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
                                            <td><?= $row1->remarks; ?></td>
                                            <td><?= getAllemployeedetails($con, $row1->aprvl_id); ?></td>
                                            <td><?= $row1->msg; ?></td>
                                            <td><?= date('d-m-Y H:i:s', strtotime($row1->updated_on)); ?></td>
                                            <td><?= $row1->ip_address; ?></td>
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
    const main_id = "<?php echo $id; ?>";
    const pageName = "<?php echo $pageName; ?>";
    const session_id = "<?php echo $sessionid; ?>";
    if (pageName == "Pending_Virtual_Account_Addition") {
        const key = "tab_" + session_id + main_id;
        // alert(localStorage.getItem(key));
        if (localStorage.getItem(key)) {
            alert("This record is already opened in another tab!");
            window.location.href = "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/pending_virtual_account.php";
        } else {
            localStorage.setItem(key, "opened");
        }
        window.addEventListener("beforeunload", function() {
            localStorage.removeItem(key);
        });
    }

    function historyDetails(btn, id, module) {
        let currentRow = $(btn).closest('tr');
        if (currentRow.next().hasClass('history-row')) {
            currentRow.next().remove();
            return;
        }
        $('.history-row').remove();
        let loader = `<tr class="history-row"> <td colspan="7" style="text-align:center; padding:15px;"> <img src="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" alt="Loading..." style="width:40px; height:40px;"> </td></tr>`;
        currentRow.after(loader);
        $.ajax({
            url: 'fetch_creditors.php',
            type: 'POST',
            data: {
                action: "view_history",
                id: id,
                module: module
            },
            success: function(response) {
                currentRow.next('.history-row').html(`
                <td colspan="7">${response}</td>
            `);
            },
            error: function() {
                currentRow.next('.history-row').html(`
                <td colspan="7" style="color:red; text-align:center;">
                    Failed to load history
                </td>
            `);
            }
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
            url: "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/submit_view_approval.php",
            type: 'POST',
            data: rejform.serialize() + "&action=" + tab_name + "&hold_days=" + holdDays,
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {

                let res = JSON.parse(data);

                if (res.status === 1) {
                    swal({
                        title: 'Virtual Account Addition ' + tab_name + plus_tabname,
                        text: 'Successfully!',
                        icon: 'success',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        window.location.href = "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/pending_virtual_account.php";
                    });
                } else {
                    swal({
                        title: 'Error',
                        text: res.message,
                        icon: 'error',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        window.location.href = "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/view_virtual_account.php";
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
            }
        });
    }

    var query = "<?= $getall_query; ?>";
    var history_query = "<?= $history; ?>";

    function downloadexcel() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/view_excel.php",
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
                link.download = 'Virtual_Account_Addition_View_' + Date.now() + '.csv';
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