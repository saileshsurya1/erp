<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
include('other_function.php');

// error_reporting(E_ALL);
// ini_set('display_errors', '1');
?>

<?php
if (isset($_GET['id'])) {
    $prid = $_GET['id'];
    $sql = "SELECT x.id AS all_pay_id, x.pay_request_id, x.payreq_dt AS payreqdt, x.request_for AS payreqfor, f.created_on AS created_on, x.bank_payment_sts, x.emergency_pay, x.payreq_status, x.payment_status, x.organisation_id, x.project_id, x.sub_prj, x.pr_num, x.payreq_by_id, f.*, y.id as empid
            FROM `fin_dd_pay_request` x
            LEFT JOIN `fin_payment_request_dd` f ON (x.`id` = f.`payreq_id` OR x.`pay_request_id` = f.`payreq_id`)
            LEFT JOIN `mstr_emp` y ON x.`payreq_by_id` = y.`id`
            WHERE x.`id` = '$prid' AND x.`request_for` IN ('dd')";

    $getpr = mysqli_query($con, $sql);

    if (!$getpr) {
        echo '<div class="alert alert-danger">SQL Error: ' . mysqli_error($con) . '</div>';
        require_once('../../../new_footer.php');
        exit;
    }
    $fthpr = mysqli_fetch_object($getpr);
    if (!$fthpr) {
        echo '<div class="alert alert-danger">No DD payment request data found for ID: ' . htmlspecialchars($prid) . '</div>';
        require_once('../../../new_footer.php');
        exit;
    }
    $getempcodedtls = mysqli_query($con, "SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='$fthpr->empid' UNION (SELECT x.employee_id as empcode FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fthpr->empid')");
    $getempcode = mysqli_fetch_object($getempcodedtls);
} else {
    echo '<div class="alert alert-danger text-center" style="font-size:18px;margin:50px;"><b>ERROR:</b> No ID parameter provided in URL. Please use: ?id=406</div>';
    require_once('../../../new_footer.php');
    exit;
}
?>
<title>Payment Request DD Details : Suryam Group</title>

<style>
    #wrapper {
        width: 100%;
        overflow-x: hidden;
    }

    #page-wrapper {
        padding: 15px;
        overflow-x: hidden;
    }

    .panel {
        overflow: visible !important;
    }

    .panel-body {
        overflow: visible !important;
    }

    .tab-content {
        overflow: visible !important;
    }

    .tab-pane {
        overflow: visible !important;
        padding: 15px 10px;
    }

    .section-gap {
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .custom-btn-align {
        margin-top: 28px;
    }

    .custom-btn-align .btn {
        width: auto;
        min-width: 120px;
    }

    .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    textarea.form-control {
        width: 100% !important;
    }

    @media(max-width:768px) {

        .custom-btn-align {
            margin-top: 10px;
        }

        .custom-btn-align .btn {
            width: 100%;
        }

    }
</style>
<!-- wrapper is opened in new_header.php -->
<div id="page-wrapper">
    <!-- Page Header -->
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0" style="margin-top: 20px;">
            <h4 class="alert-success fw-bolder p-3 text-center">
                Payment Request DD Details
                <span class="float-right list_icon mt-1">
                    <a href="all_payment_request_dd.php">
                        <i class="fa-lg fa-duotone fa-square-left"></i>
                    </a>
                </span>
            </h4>
        </div>
    </div>
    <div class="row" style="margin:auto;">
        <!-- Basic Details -->
        <fieldset>
            <div class="panel-heading bg-dark">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                    <div class="list_icon text-right m-0">
                        <?php $vid = rawurlencode($prid); ?>
                        <a class="btn btn-social-icon"
                           data-toggle="tooltip"
                           data-placement="top"
                           title="Download PDF"
                           href="dd_view_pdf.php?view_id=<?php echo $vid; ?>"
                           target="_blank"
                           rel="noopener">
                            <i class="fa-solid fa-file-pdf" style="color:#c12f2f;"></i>
                        </a>
                        
                        <a class="btn btn-social-icon"
                           data-toggle="tooltip"
                           data-placement="top"
                           title="Download Excel"
                           href="dd_view_excel.php?view_id=<?php echo $vid; ?>"
                           target="_blank"
                           rel="noopener">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg"
                               style="color:#28c76f;"></i>
                        </a>
                    </div>
                </div>
                <h5 class="fw-bolder m-0">Basic Details</h5>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Request No -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request No.:</label>
                            <b class="clblue">
                                <?php echo $fthpr->pr_num; ?>
                            </b>
                        </div>
                    </div>

                    <!-- Request Date -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request Date:</label>
                            <?php
                            $reqdt = $fthpr->payreqdt;
                            $con_datefomat = getdateformat($con);
                            $con_dt = date($con_datefomat, strtotime($reqdt));
                            echo $con_dt;
                            ?>
                        </div>
                    </div>
                    <!-- Employee Code -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Employee Code:</label>
                            <?php
                            echo $getempcode->empcode
                                ? $getempcode->empcode
                                : "Not Available";

                            ?>
                        </div>
                    </div>

                    <!-- Payment Request For -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Payment Request For:</label>
                            <?php echo $fthpr->payreqfor; ?>
                        </div>
                    </div>
                    <!-- Created On -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Created On:</label>
                            <?php
                            $approveTime = $fthpr->created_on;
                            $newapproveTime = date('h:i:s', strtotime($approveTime));
                            $con_datefomat = getdateformat($con);
                            $con_dt = date($con_datefomat, strtotime($approveTime));
                            echo $con_dt . " " . $newapproveTime;
                            ?>
                        </div>
                    </div>
                    <!-- Request By -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request By:</label>
                            <?php
                            echo getAllemployeedetails(
                                $con,
                                $fthpr->payreq_by_id
                            );
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </fieldset>

        <?php
        if ($fthpr->emergency_pay == '1') {
            $emer_col_cls_oth = 'bg-org-emer-oth';
        } else {
            $emer_col_cls_oth = 'bg-org';
        }
        ?>
        <!-- DD Payment Request Details -->
        <div class="row section-gap">
            <fieldset>
                <legend>
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"> DD Payment Request Details:</h5>
                    </div>
                </legend>
                <div class="form-row mt-1">
                    <!-- Organization Name -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Organization Name:</label>
                            <?php
                            echo getDtls(
                                $con,
                                'organisation',
                                'prj_organisation',
                                'id',
                                $fthpr->organisation_id
                            );
                            ?>
                        </div>
                    </div>
                    <!-- Project Name -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Project Name:</label>
                            <?php
                                echo $prjname = !empty($fthpr->project_id)
                                    ? getDtls(
                                        $con,
                                        'pname',
                                        'prj_project',
                                        'id',
                                        $fthpr->project_id
                                    )
                                    : "Not Available";
                            ?>
                        </div>
                    </div>
                    <!-- Sub Project Name -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Sub Project Name:</label>
                            <?php
                                echo $subprjname = !empty($fthpr->sub_prj)
                                    ? getDtls(
                                        $con,
                                        'spname',
                                        'prj_subproject',
                                        'id',
                                        $fthpr->sub_prj
                                    )
                                    : "Not Available";

                            ?>
                        </div>
                    </div>
                    <!-- Head -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Head:</label>
                            <?php
                            echo getDtls(
                                $con,
                                'subtypenm',
                                'fin_grouping_subtype',
                                'id',
                                $fthpr->dd_head
                            );
                            ?>
                        </div>
                    </div>
                    <!-- Payment Credit -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Payment to be Credit to:</label>
                            <?php
                            $othrhead = $fthpr->dd_head;
                            $particular = $fthpr->beneficiary_name;
                            echo getpartynmFromotherhead(
                                $con,
                                $othrhead,
                                $particular
                            );
                            ?>
                        </div>
                    </div>
                    <!-- Account No -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Account No:</label>
                            <?php
                            echo !empty($fthpr->dd_accntno)
                                ? $fthpr->dd_accntno
                                : "Not Available";
                            ?>
                        </div>
                    </div>
                    <!-- Bank Name -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Bank Name:</label>
                            <?php
                            echo !empty($fthpr->dd_banknm)
                                ? $fthpr->dd_banknm
                                : "Not Available";
                            ?>
                        </div>
                    </div>
                    <!-- Bank IFSC -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Bank IFSC:</label>
                            <?php
                            echo !empty($fthpr->dd_bnkifsc)
                                ? $fthpr->dd_bnkifsc
                                : "Not Available";
                            ?>
                        </div>
                    </div>
                    <!-- CIF No/CRN No -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>CIF No/CRN No:</label>
                            <?php
                            echo !empty($fthpr->dd_ciforcrno)
                                ? $fthpr->dd_ciforcrno
                                : "Not Available";
                            ?>
                        </div>
                    </div>
                    <!-- Payable Branch -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Payable Branch:</label>
                            <?php
                            echo !empty($fthpr->payable_branch)
                                ? $fthpr->payable_branch
                                : "Not Available";
                            ?>
                        </div>
                    </div>
                    <!-- Project Value -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Project Value:</label>
                            <?php
                            echo !empty($fthpr->prj_value_amnt)
                                ? $fthpr->prj_value_amnt
                                : "0.00";
                            ?>
                        </div>
                    </div>
                    <!-- Project Credit Limit -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Project Credit Limit:</label>
                            <?php
                            echo !empty($fthpr->prj_credit_lmt_amnt)
                                ? $fthpr->prj_credit_lmt_amnt
                                : "0.00";
                            ?>
                        </div>
                    </div>

                    <!-- Project Dr Cr Balance -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Project Dr/Cr Balance:</label>
                            <?php
                            echo !empty($fthpr->prj_drCr_blnc_amnt)
                                ? $fthpr->prj_drCr_blnc_amnt
                                : "0.00";
                            ?>
                        </div>
                    </div>

                    <!-- Project Inprocess Amount -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Project Inprocess Amount:</label>
                            <?php
                            echo !empty($fthpr->prj_inprcs_amnt)
                                ? $fthpr->prj_inprcs_amnt
                                : "0.00";
                            ?>
                        </div>
                    </div>

                    <!-- Project Balance Amount -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Project Balance Amount:</label>
                            <?php
                            echo !empty($fthpr->prj_blnc_amnt)
                                ? $fthpr->prj_blnc_amnt
                                : "0.00";
                            ?>
                        </div>
                    </div>
                    <!-- Remark -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Remark:</label>
                            <?php
                            echo !empty($fthpr->remark)
                                ? $fthpr->remark
                                : "Not Available";
                            ?>
                        </div>
                    </div>
                    <!-- Request Amount -->
                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label>Request Amount (In Words):</label>
                            <b class="clblue">
                                &#x20B9;
                                <?php
                                $amount = preg_replace(
                                    "/[^0-9.]/",
                                    "",
                                    $fthpr->amount
                                );
                                $amountinwords = convertToIndianCurrency(
                                    (float)$amount
                                );
                                echo $fthpr->amount .
                                    " (<span style='color:blue;'>" .
                                    $amountinwords .
                                    " Only /-</span>)";
                                ?>
                            </b>
                        </div>
                    </div>
                    <!-- Attachments -->
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <label for="Product">Attachments:</label>
                        <br>
                        <div class="form-group" style="display:flex;"></div>
                        <div>
                            <?php
                            $attachments = explode(',', $fthpr->attachment);
                            $attachments = array_filter(
                                array_map('trim', $attachments)
                            );
                            if (!empty($attachments)) {
                                echo '<div class="attachment-container">';
                                foreach ($attachments as $attachment) {
                                    $safeFilename = htmlspecialchars($attachment);
                                    $filePath = "../uploads/ddpayment/" . $attachment;
                                    echo '<div class="attachment-item">';
                                    echo '<a href="' . $filePath . '" 
                                                        target="_blank" 
                                                        class="clblue">'
                                        . basename($safeFilename) .
                                        '</a>';
                                    echo '</div>';
                                }
                                echo '</div>';
                            } else {
                                echo '<center>
                                            <strong class="carousel-indicators" style="color:red;">
                                                !! No Record Found
                                            </strong>
                                         </center>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>

        <!-- Messages -->
        <?php
        $types = $_GET['type'] ?? '';
        $i = 1;
        if (isset($_GET['id']) && $_GET['id'] != "") {
            $rqstid = $fthpr->pay_request_id;
            $msgqr = mysqli_query(
                $con,
                "SELECT x.*, y.fullname
                                FROM `fin_dd_payreq_aprvl_msg` x,
                                    `mstr_emp` y
                                WHERE x.`stat_msg_by` = y.`id`
                                AND x.`payreqid` = '" . $rqstid . "'
                                ORDER BY x.id DESC"
            );
        }
        if (mysqli_num_rows($msgqr) > 0) {
        }
        ?>
    </div>
    <!-- Approval Section Starts Here-->
    <?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menuurl = 'finance/payment/ddPayment/pending_payment_request_dd.php';
    $menuid = getMenuById($con, $menuurl);
    //******** Use Here Main Table*******
    //$dd_docs = mysqli_query($con,"SELECT `current_aprvl_stage`,`payreq_status`,`pay_request_id` FROM fin_dd_pay_request WHERE  id = '$id' ");
    $dd_docs = mysqli_query($con, "SELECT  `id`,`current_aprvl_stage`,`payreq_status`,`pay_request_id`,`payreq_by_id`,`payreq_amt`,`project_id`,`sub_prj`,`organisation_id` FROM fin_dd_pay_request WHERE id = '$prid' ");

    $dd_data = mysqli_fetch_object($dd_docs);
    $stage_no =  $dd_data->current_aprvl_stage;
    $created_by = $fthpr->payreq_by_id;
    $apval_status = $dd_data->payreq_status;
    $gettable = 'fin_dd_payreq_aprvl_msg';
    $colfield1 = 'payreqid';
    $colfield2 = 'stat_msg_by';
    $colfield3 = 'payreq_status ';
    $refdata1 = $fthpr->pay_request_id;                                                    //this binds fin_payment_request id with fin_dd_payreq_aprvl_msg.
    $dept_id = getdeptid($con, $created_by);
    $project_id = $dd_data->project_id;
    $subproj_id = $dd_data->sub_prj;
    $orgn_id = $dd_data->organisation_id;
    $request_amount = $dd_data->payreq_amt;
    $stageColumnHistory = "reqaprvstg";
    $group_id_nm = "group_id";
    $tblid = 'id';
    $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";  //this binds fin_payment_request id with fin_dd_payreq_aprvl_msg.
    $group_id = getDbResult($con, $group_id_nm, $gettable, $where);

    $appfirstid = checkbutton($con, $menuid, $stage_no, $apval_status, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id);
    //print_r($appfirstid);
    $approver = explode(',', $appfirstid);
    $cntapprvrs = count($approver);
    $appr_code = "";
    if ($apval_status == 1) {

        $appr_code = "post";
    } else {
        $appr_code = "during";
    }

    $approver_query = mysqli_query($con, "SELECT `stat_msg_by` FROM fin_dd_payreq_aprvl_msg WHERE payreqid = '$fthpr->pay_request_id' AND payreq_status = '4' ORDER BY `created_on` DESC LIMIT 1");
    $dd_approver = mysqli_fetch_object($approver_query);
    $approved_by = ($dd_approver && isset($dd_approver->stat_msg_by)) ? $dd_approver->stat_msg_by : '';
    $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . mysqli_real_escape_string($con, $appr_code) . "' ORDER BY layout.name");
    $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
    ?>

    <!-- Approval Section HTML-->
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 section-gap" id="loading">
        <div class="panel panel-default">

            <?php if ((in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4)) || (!in_array($sessionid, $approver) && $apval_status == 4 && $approved_by == $sessionid)) { ?>

                <!-- PANEL HEADING -->
                <div class="panel-heading clearfix p-1 bg-dark">
                    <div class="pull-left">
                        <div class="nav nav-pills">

                            <?php
                            while ($fetch = mysqli_fetch_array($qry)) {

                                if ($apval_status != 4 && $fetch['name'] != "Release") {
                            ?>
                                    <a class="btn"
                                        href="#tab_<?php echo $fetch['name']; ?>"
                                        role="button"
                                        data-toggle="tab"
                                        aria-expanded="false"
                                        style="background-color: <?php echo $fetch['color']; ?>; color:white; margin-right:5px;">

                                        <?php echo $fetch['name']; ?>

                                    </a>

                                <?php
                                } else if ($fetch['name'] == "Release" && $apval_status == 4 && $approved_by == $sessionid) {
                                ?>

                                    <a class="btn"
                                        href="#tab_<?php echo $fetch['name']; ?>"
                                        role="button"
                                        data-toggle="tab"
                                        aria-expanded="false"
                                        style="background-color: <?php echo $fetch['color']; ?>; color:white; margin-right:5px;">
                                        <?php echo $fetch['name']; ?>
                                    </a>
                            <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- PANEL BODY -->
                <div class="panel-body p-3">
                    <div class="tab-content">
                        <?php
                        $qry2 = mysqli_query(
                            $con,
                            "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color
                            FROM approval_layout layout
                            WHERE layout.apprv_code='" . $appr_code . "'
                            ORDER BY layout.name"
                        );

                        while ($fetch1 = mysqli_fetch_array($qry2)) {
                        ?>

                            <div class="tab-pane fade <?php echo ($act_rels != '') ? $act_rels : ''; ?>"
                                id="tab_<?php echo $fetch1['name']; ?>">

                                <form name="form"
                                    method="post"
                                    class="forms-sample"
                                    enctype="multipart/form-data"
                                    id="submit<?php echo $fetch1['name']; ?>Form">

                                    <div class="row">

                                        <!-- HOLD DAYS -->
                                        <?php if ($fetch1['name'] == "Hold") { ?>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                                <div class="form-group">
                                                    <label>Hold Days</label>
                                                    <input type="number"
                                                        class="form-control"
                                                        name="hold_days"
                                                        id="hold_days">

                                                    <div class="error-message"
                                                        id="hold_days_error"
                                                        style="color:red; display:none;">
                                                        Please enter a valid number of days.
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>

                                        <!-- REASON -->
                                        <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                                            <div class="form-group">
                                                <label for="<?php echo $fetch1['name']; ?>">
                                                    <h5 class="fw-bolder m-0">
                                                        <?php echo $fetch1['name']; ?> Reason
                                                    </h5>
                                                </label>

                                                <textarea class="form-control"
                                                    name="<?php echo $fetch1['name']; ?>"
                                                    id="<?php echo $fetch1['name']; ?>"
                                                    rows="3"
                                                    style="resize:none;"
                                                    required
                                                    placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>

                                                <div class="error-message"
                                                    id="<?php echo $fetch1['name']; ?>_error"
                                                    style="color:red; display:none;">

                                                    Please enter a message.
                                                </div>
                                            </div>
                                        </div>

                                        <!-- BUTTON -->
                                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 custom-btn-align">

                                            <input type="hidden"
                                                value="<?php echo $fthpr->all_pay_id; ?>"
                                                name="parent_id"
                                                id="parent_id">

                                            <input type="hidden"
                                                value="<?php echo $fthpr->pay_request_id; ?>"
                                                name="main_parent_id"
                                                id="main_parent_id">

                                            <input type="hidden"
                                                name="menu_id"
                                                value="<?= $menuid; ?>"
                                                id="menu_id">

                                            <input type="hidden"
                                                name="rent_amt"
                                                value="<?= $request_amount; ?>"
                                                id="rent_amt">

                                            <input type="hidden"
                                                name="apval_status"
                                                value="<?= $apval_status; ?>"
                                                id="apval_status">

                                            <input type="hidden"
                                                name="created_by"
                                                value="<?= $created_by; ?>"
                                                id="created_by">

                                            <input type="hidden"
                                                name="stage_no"
                                                value="<?= $stage_no; ?>"
                                                id="stage_no">

                                            <input type="hidden"
                                                name="group_id"
                                                value="<?= $group_id; ?>"
                                                id="group_id">

                                            <?php
                                            while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                $button_active = $fetch_button['name'];
                                            }
                                            ?>

                                            <input type="hidden"
                                                name="dynamic_button"
                                                value="<?= $button_active; ?>"
                                                id="dynamic_button">

                                            <?php
                                            $btnClass = 'btn-success';
                                            $nm = strtolower($fetch1['name']);
                                            if ($nm === 'hold') {
                                                $btnClass = 'btn-warning';
                                            } elseif ($nm === 'recheck') {
                                                $btnClass = 'btn-info';
                                            } elseif ($nm === 'reject') {
                                                $btnClass = 'btn-danger';
                                            } elseif ($nm === 'release') {
                                                $btnClass = 'btn-primary';
                                            }
                                            ?>
                                            <button type="button"
                                                name="<?php echo $fetch1['name']; ?>_Submit"
                                                id="<?php echo $fetch1['name']; ?>_Submit"
                                                value="Submit"
                                                class="btn <?php echo $btnClass; ?>"
                                                onclick="tab_submit('<?php echo $fetch1['name']; ?>')">

                                                Submit

                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- Approval Trail -->
    <?php
    $resultapp = mysqli_query($con, "SELECT x.*,m.`fullname` FROM `fin_dd_payreq_aprvl_msg` x LEFT JOIN `mstr_emp` m ON x.`stat_msg_by`= m.id WHERE x.payreqid ='$fthpr->pay_request_id' ORDER BY id DESC");
    if ($resultapp->num_rows > 0) {
    ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i>Approval Trail:</h5>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="table-responsive" style="max-height:230px">
                            <table class="table table-striped table-bordered table-hover" style="overflow-x:auto;">
                                <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                    <tr class="bg-success" id="disp1">
                                        <th style="width: 73px;">Sl.NO</th>
                                        <th>Status</th>
                                        <th>Action By</th>
                                        <th>IP Address</th>
                                        <th>Date Time</th>
                                        <th>Message</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    $a = 0;
                                    while ($ftchappv = $resultapp->fetch_object()) {
                                        $a++;
                                        $emp_name =  $ftchappv->fullname;
                                        $remark = $ftchappv->stage_remark;
                                        $ip_address = $ftchappv->ipaddress;
                                        $message_all = $ftchappv->reqaprvlmsg;
                                        $created_on = $ftchappv->created_on;
                                        $remark_stat = $remark;

                                    ?>
                                        <tr>
                                            <td><?php echo $a; ?></td>
                                            <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                            <td><?php echo $emp_name; ?></td>
                                            <td><?php echo $ip_address; ?></td>
                                            <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->created_on)); ?></td>
                                            <td><?php echo $message_all; ?></td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }
    ?>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>
    function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');
        var submitBtn = $('#' + tab_name + '_Submit');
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
            url: "submit_dd_pay_apvl.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            type: 'POST',
            beforeSend: function() {
                submitBtn.prop('disabled', true).text('Please Wait...');

            },
            success: function(data) {
                data = $.trim(data);
                if (data == 1) {
                    swal({
                        title: 'DD Payment Request ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                            window.location.replace("<?php echo SITE_URL; ?>/basic/finance/payment/ddPayment/pending_payment_request_dd.php");
                        });
                } else {
                    swal({
                        title: 'Error',
                        text: data ? data : 'DD Payment Request approval submission failed.',
                        type: 'error',
                        confirmButtonColor: '#DD6B55'
                    });
                    submitBtn.prop('disabled', false).text('Submit');
                }
            },
            error: function(xhr) {
                swal({
                    title: 'Error',
                    text: xhr.responseText ? xhr.responseText : 'Something went wrong while submitting approval.',
                    type: 'error',
                    confirmButtonColor: '#DD6B55'
                });
                submitBtn.prop('disabled', false).text('Submit');
            }
        });
    }
</script>
<?php
function numToWordsRec($number)
{
    $words = array(
        0 => 'Zero',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety'

    );
    if ($number < 20) {
        return $words[$number];
    }
    if ($number < 100) {
        return $words[10 * floor($number / 10)] .
            ($number % 10 > 0 ? ' ' . $words[$number % 10] : '');
    }
    if ($number < 1000) {
        return $words[floor($number / 100)] . ' Hundred'
            . ($number % 100 > 0 ? ' ' . numToWordsRec($number % 100) : '');
    }
    if ($number < 100000) { // Less than 1 lakh
        return numToWordsRec(floor($number / 1000)) .
            ' Thousand' . ($number % 1000 > 0 ? ' ' . numToWordsRec($number % 1000) : '');
    }
    if ($number < 10000000) { // Less than 1 crore
        return numToWordsRec(floor($number / 100000)) .
            ' Lakh' . ($number % 100000 > 0 ? ' ' . numToWordsRec($number % 100000) : '');
    }
    return numToWordsRec(floor($number / 10000000)) .
        ' Crore' . ($number % 10000000 > 0 ? ' ' . numToWordsRec($number % 10000000) : '');
}
function amountInWordsINR($amount)
{
    $amount_parts = explode('.', number_format($amount, 2, '.', ''));
    $rupees = (int)$amount_parts[0];
    $paisa = (int)$amount_parts[1];
    $rupees_part = numToWordsRec($rupees) . ' Rupees';
    $paisa_part = '';
    if ($paisa > 0) {
        $paisa_part = ' and ' . numToWordsRec($paisa) . ' Paisa';
    }
    return $rupees_part . $paisa_part;
}

?>
<script type="text/javascript">
    function downloadexcel() {
        var val = $('#page_type').val();
        var page_type = (!val || val.trim() === '') ? 'all' : val;
        var session_id = $('#session_id').val();
        var query = $('#query').val();

        submitTdsDownloadForm("<?php echo SITE_URL; ?>/basic/finance/payment/ddPayment/dd_view_excel.php", query, session_id, page_type);
        allActivity("Download File");
    }

    function downloadpdf() {
        var val = $('#page_type').val();
        var page_type = (!val || val.trim() === '') ? 'all' : val;
        var session_id = $('#session_id').val();
        var query = $('#query').val();
        submitTdsDownloadForm("<?php echo SITE_URL; ?>/basic/finance/payment/ddPayment/dd_view_pdf.php", query, session_id, page_type);
        allActivity("Download File");
    }
</script>