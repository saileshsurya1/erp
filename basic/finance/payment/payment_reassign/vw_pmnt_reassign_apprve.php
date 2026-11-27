<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');  // Workflow Notification 

$id = $_GET['id'];
$sessionid = $_SESSION['ERP_SESS_ID'];
$result1 = mysqli_query($con, "SELECT x.`id`, x.`created_on`, x.`emp_code`, x.`request_for`, x.`request_no`, x.`reqst_amnt`, x.`assgn_dt`, x.`assgn_amnt`, x.`message`, x.`prjct_id`, x.`sbprjct_id`, x.`org_id`, x.`stage_no`, x.`approve_status`, x.`request_by`, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, d.`attachment`, f.`accnm`, h.`pname`, i.`spname`, s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`, o.`organisation` FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` AS s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`reqst_prsn_id` = cr.`id` LEFT JOIN `fin_paymnt_reassgn_docs` AS d ON x.`id` = d.`pmnt_id` WHERE x.`id`= '$id'");
$fetch = mysqli_fetch_object($result1);
?>
<title>View Reassign Payment Request: Suryam Group</title>
<div id="wrapper">
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    View Reassign Payment Request
                    <span class="float-right list_icon">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="download_pdf('<?php echo $id; ?>');">
                            <i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i>
                        </a>
                        <!-- Excel Download Button -->
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" href="vw_pmnt_reassgn_excel.php?id=<?php echo $id; ?>"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="<?php echo (!empty($_SERVER['HTTP_REFERER'])) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : 'javascript:history.back();'; ?>" id="backButton">
                            <i class="fa-solid fa-square-left fa-xl"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Basic Details
                    </h5>
                </div>
                <div class="panel-body" style="padding:12px 0px 0px 0px !important">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="row" style="margin-left: 2px;">
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Request Date:</label>
                                    <?php
                                    $dts = $fetch->created_on;
                                    $datefomat = getdateformat($con); //D-M-Y
                                    $dtsl = date($datefomat, strtotime($dts));
                                    $dtntm = explode(" ", $dts);
                                    if (!empty($dts)) {
                                        echo $dtsl . " " . $dtntm[1];
                                    } else {
                                        echo "Not Available";
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Employee Code:</label>
                                    <?php
                                    echo $fetch->emp_code;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Payment Request For:</label>
                                    <?php
                                    echo $fetch->request_for;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Request Number:</label>
                                    <?php
                                    echo $fetch->request_no;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Request To:</label>
                                    <?php
                                    if (!empty($fetch->request_for)) {
                                        if ($fetch->request_for == 'Supplier') {
                                            echo $fetch->supplier_name;
                                        } elseif ($fetch->request_for == 'Vendor') {
                                            echo $fetch->vendor_name;
                                        } elseif ($fetch->request_for == 'Transporter') {
                                            echo $fetch->transport_name;
                                        } else {
                                            echo $fetch->companynm;
                                        }
                                    } else {
                                        echo "Not Available";
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Request Amount (In Words):</label>
                                    <?php
                                    $amount = preg_replace("/[^0-9.]/", "", $fetch->reqst_amnt);
                                    $amountinwords = convertToIndianCurrency((float)$amount);
                                    $reqst_amnt_wrds = '₹' . $fetch->reqst_amnt . ' (' . $amountinwords . ' Only /-)';
                                    echo $reqst_amnt_wrds;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Project Name:</label>
                                    <?php echo $fetch->pname; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Sub Project Name:</label>
                                    <?php
                                    echo $fetch->spname;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Organization Name:</label>
                                    <?php
                                    echo $fetch->organisation;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Order Number:</label>
                                    <?php
                                    echo $fetch->order_num;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Assign Date:</label>
                                    <?php
                                    $asndt = $fetch->assgn_dt;
                                    if (!empty($dt) && $dt !== '0000-00-00') {
                                        $datefomat = getdateformat($con); // e.g., D-M-Y
                                        $assgndts = date($datefomat, strtotime($asndt));
                                        echo $assgndts;
                                    } else {
                                        echo "Not Available";
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Bank Account Name:</label>
                                    <?php
                                    echo $fetch->accnm;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Assign Amount:</label>
                                    <?php
                                    $amount = preg_replace("/[^0-9.]/", "", $fetch->assgn_amnt);
                                    $amountinwords = convertToIndianCurrency((float)$amount);
                                    $assgn_amnt_wrds = '₹' . $fetch->assgn_amnt . ' (' . $amountinwords . ' Only /-)';
                                    echo $assgn_amnt_wrds;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Created By:</label>
                                    <?php
                                    echo getAllemployeedetails($con, $fetch->request_by, true);
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Created On:</label>
                                    <?php
                                    $dt = $fetch->payreq_dt;
                                    if (!empty($dt) && $dt !== '0000-00-00') {
                                        $datefomat = getdateformat($con); // e.g., D-M-Y
                                        $dts = date($datefomat, strtotime($dt));
                                        echo $dts;
                                    } else {
                                        echo "Not Available";
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Message:</label>
                                    <?php echo $fetch->message; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Attachment:</label>
                                    <div class="form-group mb-0" id="imgDiv">
                                        <?php
                                        $supported_image = array('gif', 'jpg', 'jpeg', 'png');
                                        $attachment_arr = explode(',', $fetch->attachment);
                                        echo '<div style="display: flex; flex-wrap: wrap; gap: 15px;">';

                                        foreach ($attachment_arr as $file) {
                                            $file = trim($file);
                                            if (empty($file)) continue;

                                            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                            $file_path = 'reassgn_paymnt_docs/' . $file;

                                            echo '<div style="width: 150px; text-align: center;">';

                                            if (in_array($ext, $supported_image)) {
                                                echo '<img src="' . $file_path . '" width="120" height="100" style="border:1px solid #ccc;">';
                                            } elseif ($ext === 'pdf') {
                                                echo '<a href="' . $file_path . '" target="_blank" style="text-decoration:none; color:#007bff; display:inline-block; word-break:break-word;">'
                                                    . basename($file) .
                                                    '</a>';
                                            }
                                            echo '</div>';
                                        }
                                        echo '</div>';
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $created_by = $fetch->request_by;
        $url = "finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending";
        $menuid = getMenuById($con, $url);
        $deptid = getdeptid($con, $created_by); // to get dept id
        $stage_no = $fetch->stage_no;
        $status = $fetch->approve_status;
        $gettable = 'fin_payment_reassgn_hstry_dtls'; //refference table
        $colfield1 = 'payment_id'; //refference table  ref_id column name
        $colfield2 = 'approve_by'; //reffernece tbale column name
        $colfield3 = 'check_status'; //reffernce table status column name
        $refdata1 = $fetch->id; //main table id
        $project_id = $fetch->prjct_id;
        $subproj_id = $fetch->sbprjct_id;
        $request_amount = $fetch->reqst_amnt;
        $stageColumnHistory = "stage_no";
        $orgn_id = $fetch->org_id;
        $approver_dtls = checkbutton($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id);
        $approver = explode(",", $approver_dtls);
        //print_r($approver);
        $cntapprvrs = count($approver);

        if ($status == 1) {
            $appr_code = "post";
        } else {
            $appr_code = "during";
        }

        $approver_query = mysqli_query($con, "SELECT `approve_by` FROM fin_payment_reassgn_hstry_dtls WHERE `check_status` = '4' ORDER BY `created_on` DESC LIMIT 1");
        $cheqEnty_approver = mysqli_fetch_object($approver_query);
        $approved_by = $cheqEnty_approver->approve_by;

        $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

        $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
        ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0" id="loading">
                <?php if (in_array($sessionid, $approver) && ($status == 0 || $status == 2 || $status == 4)) { ?>
                    <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">

                            <div class="nav nav-pills">
                                <?php while ($fetch = mysqli_fetch_array($qry)) {
                                    if ($status != 4 && $fetch['name'] != "Release") {
                                ?>
                                        <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button" data-toggle="tab" aria-expanded="false" style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php } else if ($fetch['name'] == "Release" && $status == 4 && $approved_by == $sessionid) { ?>
                                        <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button" data-toggle="tab" aria-expanded="false" style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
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
                                                            } ?>" id="tab_<?php echo $fetch1['name']; ?>">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submit<?php echo $fetch1['name']; ?>Form">
                                        <div class="row">
                                            <?php if ($fetch1['name'] == "Hold") { ?>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label>Hold Days</label>
                                                        <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                        <div class="error-message" id="hold_days_error" style="color: red; display: none;">Please enter a valid number
                                                            of days.</div>
                                                    </div>
                                                </div>
                                            <?php }
                                            if ($fetch['name'] != "Release") {

                                                $act_rels = "";
                                            } ?>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                Reason</h5>
                                                        </label>

                                                        <textarea class="form-control" name="<?php echo $fetch1['name']; ?>" id="<?php echo $fetch1['name']; ?>" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                        <div class="error-message" id="<?php echo $fetch1['name']; ?>_error" style="color: red; display: none;">Please enter a message.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $id; ?>" name="mainId" id="mainId">
                                                <input type="hidden" name="menuid" value="<?php echo $menuid; ?>" id="menuid">
                                                <input type="hidden" name="aprvl_status" value="<?php echo $status; ?>" id="aprvl_status">
                                                <input type="hidden" name="created_id" value="<?php echo $created_by; ?>" id="created_id">
                                                <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">

                                                <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                    $button_active = $fetch_button['name'];
                                                } ?>
                                                <input type="hidden" name="dynamic_button" value="<?php echo $button_active; ?>" id="dynamic_button">
                                                <button type="button" name="<?php echo $fetch1['name']; ?>_Submit" id="<?php echo $fetch1['name']; ?>_Submit" value="Submit" class="btn mr-2 mt-4" onclick="tab_submit('<?php echo $fetch1['name']; ?>')" style="background-color: <?php echo $fetch1['color']; ?>;color:white">Submit
                                                </button>

                                            </div>
                                        </div>
                                    </form>
                                </div>
                            <?php }
                            ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
        <!-- approval trail -->
        <?php
        $prtyhistry = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payment_reassgn_hstry_dtls` x, `mstr_emp` y  WHERE x.`payment_id` = " . $id . " AND x.`approve_by`= y.`id` ORDER BY x.`id` DESC");
        if (mysqli_num_rows($prtyhistry) > 0) {
        ?>
            <div class="row">
                <div class="panel tabbed-panel panel-success">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Approval Trail:</h4>
                        </div>
                    </div>
                    <div class="panel-body table-responsive" id="table-container" style="padding: 5px;">
                        <table class="table table-bordered table-fixed thead" id="example2" style="margin-bottom: 0px;">
                            <thead>
                                <tr class="bg-dark">
                                    <th class="text-center">Sl.NO</th>
                                    <th class="text-center">Stage Remark</th>
                                    <th class="text-center">Action By</th>
                                    <th class="text-center">Message</th>
                                    <th class="text-center">Date & Time</th>
                                    <th class="text-center">Ip Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                while ($row = mysqli_fetch_object($prtyhistry)) {
                                    $dt = $row->created_on;
                                    $datefomat = getdateformat($con); //D-M-Y
                                    $dts = date($datefomat, strtotime($dt));
                                    $dtntm = explode(" ", $dt);
                                    if ($row->status == '2') {
                                        $status = 'Pending';
                                    } else if ($row->check_status == '4') {
                                        $status = 'Hold';
                                    } else if ($row->check_status == '1') {
                                        $status = 'Approved';
                                    } else if ($row->check_status == '6') {
                                        $status = 'Reject';
                                    } else if ($row->check_status == '3') {
                                        $status = 'Recheck';
                                    }
                                ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i ?></td>
                                        <td class="text-center"><?php echo $row->remarks; ?></td>
                                        <td class="text-center"><?php echo getAllemployeedetails($con, $row->approve_by, true); ?></td>
                                        <td class="text-center"><?php echo $row->message; ?></td>
                                        <td class="text-center"><?php echo $dts . " " . $dtntm[1]; ?></td>
                                        <td class="text-center"><?php echo $row->ip_address; ?></td>
                                    </tr>
                                <?php $i++;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    function tab_submit(tab_name) {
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

        $.ajax({
            url: "ajax_reassign_pmnt_status_updt.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            type: 'POST',
            //beforeSend: function() {
            //  $('#loading').html(
            //    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
            //);
            //},
            success: function(data) {
                console.log(data)
                //return false;
                if (data == 1) {
                    swal({
                        title: 'Reassigned Payment ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#31b0d5'
                    }, function() {
                        //window.history.back();
                        <?php
                        if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                            echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                        } else {
                            echo 'window.location.href="apprve_pmnt_reassgn.php?pmnt_type=pending"';
                        }
                        ?>
                    });
                } else {
                    setTimeout(function() {
                        swal({
                            icon: "error",
                            title: "Oops...",
                            text: "Something went wrong in " + tab_name + "Process",
                        }, function() {
                            location.reload(); // this is your location reload.
                        });
                    }, 1000);

                }
            }
        });


    }
</script>
<script>
    function download_pdf(id, assignid) {
        window.location.replace("vw_pmnt_reassign_pdf.php?id=" + id + "&assignid=" + assignid);
    }
</script>
<script type="text/javascript">
    $(document).ready(function() {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(fetch) {
                console.log(fetch);
            },
            onRotate: function(fetch) {
                console.log(fetch);
            },
        });
    });
</script>