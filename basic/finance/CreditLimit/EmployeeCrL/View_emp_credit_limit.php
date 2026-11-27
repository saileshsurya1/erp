<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Employee Credit Limit View</title>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $get_data = "SELECT * FROM `prj_credit_lmt_empl` WHERE status ='1' AND `id` = '$id'";
    $get_data_main = mysqli_query($con, $get_data);
    $row = mysqli_fetch_object($get_data_main);
    if ($row->type == 0) {
        $type = 'Individual Limit';
    } else {
        $type = 'Overall Limit';
    }
    $table = 'prj_credit_lmt_empl_approve';
    $fieldname = 'prjm_id';
    $refid = $id;
    $getfield = "remark";
    $statuscol = 'status';
    /* function to get status */
    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $get_details_query = "SELECT * FROM `prj_credit_lmt_empl_details` WHERE `parent_id` = '$id'";
    $get_details_data = mysqli_query($con, $get_details_query);
}
?>
<div id="wrapper">
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    Employee Credit Limit Details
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
                                <p><strong>Type :</strong> <?= !empty($type) ? $type : 'Not Available'; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group mb-3">
                                <p><strong>Request No :</strong> <?= !empty($row->req_no) ? $row->req_no : 'Not Available'; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group mb-3">
                                <p><strong>Request By :</strong> <?= getAllemployeedetails($con, $row->created_by); ?></p>
                            </div>
                        </div>

                        <?php if ($row->type == 0) { ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>From Date :</strong> <?= !empty($row->from_date) ? date("d-m-Y", strtotime($row->from_date)) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group mb-3">
                                    <p><strong>To Date (Expiry Date) :</strong> <?= !empty($row->to_date) ? date("d-m-Y", strtotime($row->to_date)) : 'Not Available'; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <p><strong>Employee Name :</strong> <?= getAllemployeedetails($con, $row->emp_name_spcl); ?></p>
                                </div>
                            </div>
                        <?php } ?>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Created On :</strong> <?= date(getdateformat($con) . ' H:i:s', strtotime($row->created_on)); ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Message :</strong> <?php echo $row->mymsg; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Status :</strong> <?php echo $status; ?></p>
                            </div>
                        </div>
                        <?php if ($row->type == 0) { ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <p><strong> Requested Amount :</strong> <?= number_format($row->crdt_amt_spcl, 2); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <p><strong>Requested Amount (as per Indian currency ) :
                                            <?php $words = convertToIndianCurrency(abs($row->crdt_amt_spcl));
                                            echo ucwords($words); ?>
                                            Only.</strong>
                                </div>
                            </div>
                        <?php }
                        if (!empty($row->attmt)) {
                        ?>
                            <div class="col-lg-12">
                                <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
                                    <strong>Attachment :</strong>
                                    <a href="uploads/<?= $row->attmt; ?>" target="_blank">
                                        <img src="uploads/<?= $row->attmt; ?>" height="60" alt="<?= $row->attmt; ?>">
                                    </a>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <?php
                    if ($row->type == 1) {
                        $i = 1; ?>
                        <div class="table-responsive fixed-table-container ">
                            <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
                                <thead>
                                    <tr class="bg-dark">
                                        <th class="text-center">Sl.NO</th>
                                        <th class="text-center">From Service Period</th>
                                        <th class="text-center">To Service Period</th>
                                        <?php if ($row->ca_status == 0) { ?>
                                            <th class="text-center">Request Amount</th>
                                        <?php } else { ?>
                                            <th class="text-center">Request Amount(In Percentage)</th>
                                        <?php } ?>

                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr>
                                        <td><?= $i; ?></td>
                                        <td><?= $row->s_period; ?></td>
                                        <td><?= $row->s_age; ?></td>
                                        <?php if ($row->ca_status == 0) { ?>
                                            <td><?= number_format($row->crdt_amt_spcl, 2); ?></td>
                                        <?php } else { ?>
                                            <td><?= $row->crdt_amt_spcl; ?></td>
                                        <?php } ?>
                                    </tr>
                                </tbody>
                                <?php while ($get_details = mysqli_fetch_object($get_details_data)) { ?>
                                    <tbody class="text-center">
                                        <tr>
                                            <td><?= ++$i; ?></td>
                                            <td><?= $get_details->service_period; ?></td>
                                            <td><?= $get_details->salary_percentage; ?></td>
                                            <?php if ($get_details->ca_status == 0) { ?>
                                                <td><?= number_format($get_details->amt, 2); ?></td>
                                            <?php } else { ?>
                                                <td><?= $get_details->amt; ?></td>
                                            <?php } ?>
                                        </tr>
                                    </tbody>
                                <?php } ?>
                            </table>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php
        if ($row->type == 0) {
            $menuurl = "finance/CreditLimit/EmployeeCrL/employeecrlist.php";
            $url = "finance/CreditLimit/EmployeeCrL/employeecrapproval.php";
        } else {
            $menuurl = "finance/CreditLimit/EmployeeCrL/employeecrlist_overall.php";
            $url = "finance/CreditLimit/EmployeeCrL/employeecrapproval_overall.php";
        }
        $menuid = getMenuById($con, $menuurl);
        $total_aprv_stage = getTotalapprovalstage($con, $menuid);
        $main_table_query = mysqli_query($con, "SELECT req_no,`stage_no`,`apv_status`,`created_by`,`emp_name_spcl`,`crdt_amt_spcl` FROM prj_credit_lmt_empl WHERE  id = '$id' ");
        $empcrdlmt_data = mysqli_fetch_object($main_table_query);
        $stage_no =  $empcrdlmt_data->stage_no;
        $created_by = $empcrdlmt_data->created_by;
        $apval_status = $empcrdlmt_data->apv_status;
        $gettable = 'prj_credit_lmt_empl_approve'; //history_table
        $colfield1 = 'prjm_id'; //history_table_column
        $colfield2 = 'approve_by'; //history_table_column
        $colfield3 = 'status'; //history_table_column
        $refdata1 = $id;
        $dept_id = getdeptid($con, $created_by);
        $request_amount = $empcrdlmt_data->crdt_amt_spcl;
        $stageColumnHistory = "stage_no";
        $group_id_nm = "group_id";
        $tblid = 'id';
        $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $gettable, $where);
        $appfirstid = checkbutton($con, $menuid, $stage_no, $apval_status, '', '', $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, '', $group_id_nm, $group_id);
        $approver = explode(',', $appfirstid);
        $cntapprvrs = count($approver);
        $appr_code = "";
        if ($apval_status == 1) {
            $appr_code = "post";
        } else {
            $appr_code = "during";
        }

        $approver_query = mysqli_query($con, "SELECT `approve_by` FROM prj_credit_lmt_empl_approve WHERE  prjm_id = '$id' AND status = '4' ORDER BY `approve_date` DESC LIMIT 1");
        $mngopenbal_approver = mysqli_fetch_object($approver_query);
        $approved_by = $mngopenbal_approver->approve_by;

        $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

        $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1"); //
        ?>
        <div class="row">
            <div class="panel panel-default">
                <?php if (isset($_GET['pageName'])) {
                    if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4)) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php while ($fetch = mysqli_fetch_array($qry)) {
                                        if ($apval_status != 4 && $fetch['name'] != "Release") {
                                    ?>
                                            <a class="btn <?php if ($fetch['name'] == "Approve") echo "btn-success";
                                                            else if ($fetch['name'] == "Hold") echo "btn-primary";
                                                            else if ($fetch['name'] == "Recheck") echo "btn-warning";
                                                            else if ($fetch['name'] == "Reject") echo "btn-danger" ?>"
                                                href="#tab_<?php echo $fetch['name']; ?>" role="button" data-toggle="tab"
                                                aria-expanded="false" style="color:white"><?php echo $fetch['name']; ?></a>
                                        <?php } else if ($fetch['name'] == "Release" && $apval_status == 4 && $approved_by == $sessionid) { ?>
                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php
                                        }
                                    } ?>

                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <?php
                                $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
                                while ($fetch1 = mysqli_fetch_array($qry2)) {
                                ?>

                                    <div class="tab-pane fade <?php if ($act_rels != '') {
                                                                    echo $act_rels;
                                                                } else {
                                                                    $act_rels == '';
                                                                } ?>"
                                        id="tab_<?php echo $fetch1['name']; ?>">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                            id="submit<?php echo $fetch1['name']; ?>Form">
                                            <div class="row">
                                                <?php if ($fetch1['name'] == "Hold") { ?>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="form-group">
                                                            <label>Hold Days</label>
                                                            <input type="number" class="form-control" name="hold_days"
                                                                id="hold_days">
                                                            <div class="error-message" id="hold_days_error"
                                                                style="color: red; display: none;">Please enter a valid number
                                                                of days.</div>
                                                        </div>
                                                    </div>
                                                <?php }
                                                if ($fetch['name'] != "Release") {

                                                    $act_rels = "";
                                                }
                                                ?>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                    Reason</h5>
                                                            </label>

                                                            <textarea class="form-control" name="<?php echo $fetch1['name']; ?>"
                                                                id="<?php echo $fetch1['name']; ?>" rows="3"
                                                                style="resize: none;" required=""
                                                                placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                            <div class="error-message" id="<?php echo $fetch1['name']; ?>_error"
                                                                style="color: red; display: none;">Please enter a message.
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" name="parent_id" value="<?= $id; ?>">
                                                    <input type="hidden" name="menu_id" value="<?= $menuid; ?>">
                                                    <input type="hidden" name="req_amt" value="<?= $request_amount; ?>">
                                                    <input type="hidden" name="apval_status" value="<?= $apval_status; ?>">
                                                    <input type="hidden" name="created_by" value="<?= $created_by; ?>">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>">
                                                    <input type="hidden" name="req_no" value="<?= $empcrdlmt_data->req_no; ?>">
                                                    <input type="hidden" name="url" value="<?= $url; ?>">
                                                    <input type="hidden" name="group_id" value="<?= $group_id; ?>">

                                                    <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                        $button_active = $fetch_button['name'];
                                                    } ?>
                                                    <input type="hidden" name="dynamic_button" value="<?= $button_active; ?>">
                                                    <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                        id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                        class="btn btn-success mr-2 mt-4"
                                                        onclick="tab_submit('<?php echo $fetch1['name']; ?>', this)">Submit
                                                    </button>

                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                <?php }
                                ?>
                            </div>
                        </div>
                <?php }
                } ?>
            </div>
        </div>
        <?php
        $history = "SELECT remark,dtlmsg,approve_date,approve_by,ip_address FROM `prj_credit_lmt_empl_approve` WHERE `prjm_id` = $id ORDER BY  `id`";
        $history_data = mysqli_query($con, $history);
        if (mysqli_num_rows($history_data) > 0) {
            $i = 1;
        ?>
            <div class="row">
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"><i
                                class="fa-duotone fa-rectangle-list fa-beat"></i>Approval Trail:</h5>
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
                                <?php while ($row = mysqli_fetch_object($history_data)) { ?>
                                    <tbody class="text-center">
                                        <td><?= $i++; ?></td>
                                        <td><?= !empty($row->remark) ? $row->remark : 'Not Available'; ?></td>
                                        <td><?= getAllemployeedetails($con, $row->approve_by); ?></td>
                                        <td><?= !empty($row->dtlmsg) ? $row->dtlmsg : 'Not Available'; ?></td>
                                        <td><?= !empty($row->approve_date) ? date("d-m-Y H:i:s", strtotime($row->approve_date)) : 'Not Available';?></td>
                                        <td><?= !empty($row->ip_address) ? $row->ip_address : 'Not Available'; ?></td>
                                    </tbody>
                                <?php } ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    isSubmitting = false;

    function tab_submit(tab_name, button) {
        if (isSubmitting) return false;
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');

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
        isSubmitting = true;
        $(button).prop('disabled', true).text('Submitting...');

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/EmployeeCrL/submit_emp_credit_limit.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            hold_days: holdDays,
            type: 'POST',
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'Employee Credit Limit ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        window.history.back();
                    });
                }
            }
        });


    }

    var query = "<?php echo $get_data; ?>";
    var history_query = "<?php echo $history; ?>";
    var get_details_query = "<?php echo $get_details_query; ?>";

    function downloadexcel() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/EmployeeCrL/View_emp_credit_limit_excel.php",
            method: "POST",
            data: {
                query: query,
                history_query: history_query,
                get_details_query: get_details_query,
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'view_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadpdf() {
        var url = "View_emp_credit_limit_pdf.php?query=" + encodeURIComponent(query) + "&history=" + encodeURIComponent(history_query) + "&get_details_query=" + encodeURIComponent(get_details_query);
        window.open(url, '_blank');
    }
</script>