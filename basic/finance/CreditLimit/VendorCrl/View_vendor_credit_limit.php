<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once('function.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Vendor Overall Credit Limit View</title>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $get_data = "SELECT id, vndr_id, credit_type, req_no, fromdt , todt_Expdt , created_by, created_on, vendor_amount , attmt FROM `prj_credit_lmt_vndr` WHERE `id` = '$id'";
    $get_data_main = mysqli_query($con, $get_data);
    $row = mysqli_fetch_object($get_data_main);

    $table = 'prj_credit_lmt_vndr_approve';
    $fieldname = 'prjm_id';
    $refid = $id;
    $getfield = "sts_remark";
    $statuscol = 'status';
    /* function to get status */
    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
}
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    Vendor Overall Credit Limit Details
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
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group mb-3">
                                    <p><strong>Type :</strong> <?= $row->credit_type; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group mb-3">
                                    <p><strong>Request No :</strong> <?= $row->req_no; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group mb-3">
                                    <p><strong>Vendor Name :</strong> <?= renderVendorOptions($con, $row->vndr_id, '', 'text'); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group mb-3">
                                    <p><strong>From Date :</strong> <?= date('d-m-Y', strtotime($row->fromdt)); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group mb-3">
                                    <p><strong>To Date (Expiry Date) :</strong> <?= date('d-m-Y', strtotime($row->todt_Expdt)); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group mb-3">
                                    <p><strong>Request By :</strong> <?= getAllemployeedetails($con, $row->created_by); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <p><strong>Created On :</strong> <?= date('d-m-Y H:i:s', strtotime($row->created_on)); ?></p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <p><strong>Status :</strong> <?php echo $status; ?></p>
                                </div>
                            </div>
                            <?php
                            if (!empty($row->attmt)) {
                            ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group" style="display: flex; align-items: center; gap: 10px;">
                                        <strong>Attachment :</strong>
                                        <a href="uploads/<?= $row->attmt; ?>" target="_blank">
                                            <img src="uploads/<?= $row->attmt; ?>" height="60" alt="<?= $row->attmt; ?>">
                                        </a>
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group">
                                    <p><strong> Requested Amount :</strong> <?= $row->vendor_amount; ?></p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <p><strong>Requested Amount (as per Indian currency ) :
                                            <?php $words = convertToIndianCurrency(abs($row->vendor_amount));
                                            echo ucwords($words); ?>
                                            Only.</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $menuurl = "finance/CreditLimit/VendorCrl/vw_my_credit_limit_req_overall.php";
        $url = "finance/CreditLimit/VendorCrl/vw_approval_credit_limit_req_overall.php";
        $menuid = getMenuById($con, $menuurl);
        $total_aprv_stage = getTotalapprovalstage($con, $menuid);
        $main_table_query = mysqli_query($con, "SELECT req_no,`stage`,`status`,`created_by`,`vendor_amount` FROM prj_credit_lmt_vndr WHERE  id = '$id' ");
        $empcrdlmt_data = mysqli_fetch_object($main_table_query);
        $stage_no =  $empcrdlmt_data->stage;
        $created_by = $empcrdlmt_data->created_by;
        $apval_status = $empcrdlmt_data->status;
        $gettable = 'prj_credit_lmt_vndr_approve'; //history_table
        $colfield1 = 'prjm_id'; //history_table_column
        $colfield2 = 'approve_by'; //history_table_column
        $colfield3 = 'status'; //history_table_column
        $refdata1 = $id;
        $dept_id = getdeptid($con, $created_by);
        $request_amount = $empcrdlmt_data->vendor_amount;
        $stageColumnHistory = "stage";
        $tblid = 'id';
        $appfirstid = checkbutton($con, $menuid, $stage_no, $apval_status, '', '', $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, '');
        $approver = explode(',', $appfirstid);
        $cntapprvrs = count($approver);
        $appr_code = "";
        if ($apval_status == 1) {
            $appr_code = "post";
        } else {
            $appr_code = "during";
        }

        $approver_query = mysqli_query($con, "SELECT `approve_by` FROM prj_credit_lmt_vndr_approve WHERE  prjm_id = '$id' AND status = '4' ORDER BY `approve_date` DESC LIMIT 1");
        $mngopenbal_approver = mysqli_fetch_object($approver_query);
        $approved_by = $mngopenbal_approver->approve_by;

        $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

        $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1"); //
        ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
        </div>
        <?php
        $history = "SELECT sts_remark,dtlmsg,approve_date,approve_by,appv_ip FROM `prj_credit_lmt_vndr_approve` WHERE `prjm_id` = $id ORDER BY  `id`";
        $history_data = mysqli_query($con, $history);
        if (mysqli_num_rows($history_data) > 0) {
            $i = 1;
        ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
                                            <td><?= $row->sts_remark; ?></td>
                                            <td><?= getAllemployeedetails($con, $row->approve_by); ?></td>
                                            <td><?= $row->dtlmsg; ?></td>
                                            <td><?= date('d-m-Y H:i:s', strtotime($row->approve_date)); ?></td>
                                            <td><?= $row->appv_ip; ?></td>
                                        </tbody>
                                    <?php } ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </section>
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
            url: "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/VendorCrl/submit_vendor_credit_limit.php",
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
                        title: 'Vendor Credit Limit ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#DD6B55'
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
            }
        });


    }

    var query = "<?php echo $get_data; ?>";
    var history_query = "<?php echo $history; ?>";

    function downloadexcel() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/VendorCrl/View_vndr_credit_limit_excel.php",
            method: "POST",
            data: {
                query: query,
                history_query: history_query,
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
        var url = "View_vndr_credit_limit_pdf.php?query=" + encodeURIComponent(query) + "&history=" + encodeURIComponent(history_query);
        window.open(url, '_blank');
    }
</script>