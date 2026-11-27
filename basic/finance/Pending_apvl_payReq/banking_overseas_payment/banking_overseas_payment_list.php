<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
require_once('functions.php');

$sessionid     = $_SESSION['ERP_SESS_ID'];
$frstappvid    = '';
$secondappvid  = '';
$thirdappvid   = '';
$repay_apprvid = '';
$show          = '0';

$approvers = getPaymentApprovers($con);

$first       = explode(",", $approvers['first_approver']);
$second      = explode(",", $approvers['sec_approver']);
$third       = explode(",", $approvers['third_approver']);
$repay_apprv = explode(",", $approvers['repayment_apprv']);

if (in_array($sessionid, $first)) {
    $frstappvid = $sessionid;
}
if (in_array($sessionid, $second)) {
    $secondappvid = $sessionid;
}
if (in_array($sessionid, $third)) {
    $thirdappvid = $sessionid;
}
if (in_array($sessionid, $repay_apprv)) {
    $repay_apprvid = $sessionid;
}

if ($sessionid == $frstappvid || $sessionid == $repay_apprvid) {
    $appcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2024-01-01' AND z.bank_payment_sts ='2' AND z.request_for ='Supplier' AND z.request_for !='INR' AND z.`payment_status` = '0' group by fa.payreqid";

    $appstatement = mysqli_query($con, $appcntresult1);
    $total_app_data = mysqli_num_rows($appstatement);
    $pendcntresult1 = "SELECT y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.payreqid  payreqid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM  `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE z.`payreq_status` = '1' AND  fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.bank_payment_sts ='0' AND z.payment_status ='0' AND z.request_for ='Supplier' AND z.currency !='INR' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num) group by payreqid";

    $pendstatement = mysqli_query($con, $pendcntresult1);
    $total_pend_data = mysqli_num_rows($pendstatement);

    $rejcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.bank_payment_sts ='4' AND z.request_for ='Supplier' AND z.currency !='INR' group by fa.payreqid";

    $rejdstatement = mysqli_query($con, $rejcntresult1);
    $total_rej_data = mysqli_num_rows($rejdstatement);
}
if ($sessionid == $secondappvid) {
    $appcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.request_for ='Supplier' AND z.currency !='INR' AND z.bank_payment_sts ='3' group by fa.payreqid";
    $appstatement = mysqli_query($con, $appcntresult1);
    $total_app_data = mysqli_num_rows($appstatement);


    $pendcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.bank_payment_sts ='2' AND z.request_for ='Supplier' AND z.currency !='INR' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num) group by fa.payreqid";
    $pendstatement = mysqli_query($con, $pendcntresult1);
    $total_pend_data = mysqli_num_rows($pendstatement);

    $rejcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.bank_payment_sts ='5' AND z.request_for ='Supplier' AND z.currency !='INR' group by fa.payreqid";

    $rejdstatement = mysqli_query($con, $rejcntresult1);
    $total_rej_data = mysqli_num_rows($rejdstatement);
}
if ($sessionid == $thirdappvid) {
    $appcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.request_for ='Supplier' AND z.currency !='INR' AND z.bank_payment_sts ='1' group by fa.payreqid";
    $appstatement = mysqli_query($con, $appcntresult1);
    $total_app_data = mysqli_num_rows($appstatement);


    $pendcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.bank_payment_sts ='3' AND z.request_for ='Supplier' AND z.currency !='INR' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num) group by fa.payreqid";
    $pendstatement = mysqli_query($con, $pendcntresult1);
    $total_pend_data = mysqli_num_rows($pendstatement);

    $rejcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.bank_payment_sts ='6' AND z.request_for ='Supplier' AND z.currency !='INR' group by fa.payreqid";

    $rejdstatement = mysqli_query($con, $rejcntresult1);
    $total_rej_data = mysqli_num_rows($rejdstatement);
}

$tabtype = $_GET['payment_type'] ?? '';

$atv  = ($tabtype == '') ? 'active' : '';
$aatv = ($tabtype == 'approve') ? 'active' : '';
$patv = ($tabtype == 'reject') ? 'active' : '';


$showPending = in_array($sessionid, $first) ||
    in_array($sessionid, $second) ||
    in_array($sessionid, $third) ||
    in_array($sessionid, $repay_apprv);

$showApproved = in_array($sessionid, $first) ||
    in_array($sessionid, $second) ||
    in_array($sessionid, $third);
?>
<title>Manage Payment Request: Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">
                            <ul class="nav nav-tabs">
                                <?php if ($showPending) { ?>
                                    <li class="<?php echo $atv; ?>">
                                        <a href="banking_overseas_payment_list.php" onclick="tabfunction('10')">My Pending <span class="badge"><?php echo $total_pend_data; ?></span></a>
                                    </li>
                                <?php } ?>

                                <?php if ($showApproved) { ?>
                                    <li class="<?php echo $aatv; ?>">
                                        <a href="banking_overseas_payment_list.php?payment_type=approve" onclick="tabfunction('1')">My Approved <span class="badge"><?php echo $total_app_data; ?></span></a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                        <div class="col-lg-2 col-md-3 col-sm-6 col-xs-2">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Bank Approval List</h4>
                            <div class="marquee">
                                <p class="mb-0 text-danger">Bank Approval List</p>
                            </div>
                        </div>
                        <div class=" col-lg-5 col-md-4 col-sm-6 col-xs-4 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in table-responsive" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <div class="form-group">
                                                    <input type="date" name="from_date" class="form-control fields" id="from_date" value="" placeholder="Date From" oninput="handleDateSelection()">

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <div class="form-group">
                                                    <input type="date" name="to_date" class="form-control fields" id="to_date" value="" placeholder="Date To" oninput="handleDateSelection()">

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="org_name" id="org_name" class="form-control select2 fields" onChange="load_data('', 0)">
                                                    <option value="">Select Organisation</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="r_number" id="r_number" class="form-control select2 fields" onChange="load_data('', 0)">
                                                    <option value="">Request Number</option>
                                                    <?php $fetchdept = mysqli_query($con, "SELECT id,pr_num,is_multiple_prnum  FROM `fin_all_pay_request` WHERE `status`='1' AND (request_for !='Rent' AND request_for !='Operator') $condition   ORDER BY `id` DESC");
                                                    while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                        if ($fetchdeptrs->is_multiple_prnum == 0) {
                                                            $pr_num = $fetchdeptrs->pr_num;
                                                        } else {
                                                            $prnums = explode('#', $fetchdeptrs->pr_num);
                                                            $pr_num =  $prnums[0] . ' - ' . end($prnums);
                                                        }
                                                    ?>
                                                        <option value="<?php echo $fetchdeptrs->id; ?>"><?php echo $pr_num; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1 ">
                                                <select name="r_amount" id="r_amount" class="form-control select2 fields" onChange="load_data('', 0)">
                                                    <option value="">Request Amount</option>
                                                    <?php $fetchdept = mysqli_query($con, "SELECT DISTINCT payreq_amt FROM `fin_all_pay_request`  WHERE `status`='1' AND (request_for !='Rent' AND request_for !='Operator') $condition   ORDER BY `id` DESC");
                                                    while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                        $payreq_amt = $fetchdeptrs->payreq_amt;
                                                    ?>
                                                        <option value="<?php echo $payreq_amt; ?>">&#8377 <?php echo $payreq_amt; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="emp_name" id="emp_name" class="form-control select2 fields" onChange="load_data('', 0)">
                                                    <option value="">Pay Request By - (Employee)</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-1 col-md-6 col-sm-6 col-xs-3">
                                            <div class="Form-group mb-1">
                                                <select class="form-control fields" id="maxRows" name="maxRows" onchange="load_data()">
                                                    <option value="10" <?= ($_SESSION['pg_overseas'] == '10') ? 'selected' : '' ?>>10</option>
                                                    <option value="25" <?= ($_SESSION['pg_overseas'] == '25') ? 'selected' : '' ?>>25</option>
                                                    <option value="50" <?= ($_SESSION['pg_overseas'] == '50') ? 'selected' : '' ?>>50</option>
                                                    <option value="100" <?= ($_SESSION['pg_overseas'] == '100') ? 'selected' : '' ?>>100</option>
                                                    <option value="200" <?= ($_SESSION['pg_overseas'] == '200') ? 'selected' : '' ?>>200</option>
                                                    <option value="5000" <?= ($_SESSION['pg_overseas'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-6 col-sm-6 col-xs-4">
                                            <div class="pull-right">
                                                <a class="btn btn-bitbucket mr-2 pull-left" id="reset"><i
                                                        class="fa-duotone fa-arrows-rotate"></i></a>
                                                <span class="pull-left table_filtericon"
                                                    style="width: fit-content; margin-left: auto; display: block;"
                                                    data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                    <i class="fa fa-filter btn btn-success form-control"
                                                        aria-hidden="true"></i>
                                                </span>
                                                <div class="table_column_filter">
                                                    <div class="toggles">
                                                        <label>
                                                            <input type="checkbox" value="all">
                                                            <span>All</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id='listing_tableID1'>
                                        <thead>
                                            <tr style="background-color:#ADD8E6;">
                                                <th>Sl#</th>
                                                <th id="Organisation" class="text-center">Organisation Name </th>
                                                <th id="Request" class="text-center">Request For</th>
                                                <th id="rNumber" class="text-center pi ">Request Number</th>
                                                <th id="rDate" class="invoicenum ">Request Date</th>
                                                <th id="currency" class="text-center currency ">Currency</th>
                                                <th id="ex_rate" class="text-center ex_rate ">Exchange Rate</th>
                                                <th id="rAmount" class="text-center piinvoicedate ">Request Amount</th>
                                                <th id="rBy" class="text-center status ">Request By</th>
                                                <th id="Creditor" class="text-center platform ">Creditor Name</th>
                                                <th id="Project" class="text-center engineversion ">Project Name</th>
                                                <th id="Project" class="text-center engineversion ">Approve Date</th>
                                                <th id="dStatus" class="text-center viewp ">Status Details</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        $result1 = "SELECT DISTINCT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND z.request_for ='Supplier' AND z.currency !='INR' AND fa.created_on >='2025-04-01' ";
                                        if ($frstappvid || $repay_apprvid) {
                                            if ($tabtype == 'approve') {
                                                $result1 .= " AND z.bank_payment_sts = '2' GROUP BY fa.payreqid ";
                                            } else {
                                                $result1 .= " AND z.bank_payment_sts = '0' AND z.payment_status = '0' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num) GROUP BY fa.payreqid ";
                                            }
                                        }

                                        if ($secondappvid) {
                                            if ($tabtype == 'approve') {
                                                $result1 .= " AND z.bank_payment_sts = '3' GROUP BY fa.payreqid ";
                                            } else {
                                                $result1 .= " AND z.bank_payment_sts = '2' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num) GROUP BY fa.payreqid ";
                                            }
                                        }

                                        if ($thirdappvid) {
                                            if ($tabtype == 'approve') {
                                                $result1 .= " AND z.bank_payment_sts = '1' GROUP BY fa.payreqid ";
                                            } else {
                                                $result1 .= " AND z.bank_payment_sts = '3' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num) GROUP BY fa.payreqid ";
                                            }
                                        }
                                        ?>
                                        <tbody>

                                        </tbody>
                                    </table>
                                    <div id="rows_count"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    // For Filtration Start GET ALL COLUMN NAMES
    let th = $('#listing_tableID1 th').map(function() {
        return $(this).text();
    }).get();
    // APPEND COLUMN NAMES TO FILTER
    $('.table_column_filter .toggles').append(
        $.map(th, function(ele) {
            return `<label>
                                <input type="checkbox" value="${ele}">
                                <span>${ele}</span>
                            </label>`;
        }).join('')
    );

    function saveVisibleColumns() {
        let visible = $('.table_column_filter .toggles :checkbox:checked').map(function() {
            return $(this).val();
        }).get();

        sessionStorage.setItem('visibleColumns', JSON.stringify(visible));
    }

    function applyColumnVisibility() {
        let savedColumns = JSON.parse(sessionStorage.getItem('visibleColumns') || 'null');
        if (!savedColumns) return;
        savedColumns = savedColumns.filter(col => col !== "all");

        let th = $('#listing_tableID1 th').map(function() {
            return $(this).text().trim();
        }).get();

        th.forEach(function(columnName, index) {
            let isVisible = savedColumns.includes(columnName);
            $('#listing_tableID1 td:nth-child(' + (index + 1) + '), #listing_tableID1 th:nth-child(' + (index + 1) + ')')
                .toggle(isVisible);
            $('.table_column_filter .toggles :checkbox[value="' + columnName + '"]').prop('checked', isVisible);
        });
        if (savedColumns.length === th.length) {
            $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', true);
        } else {
            $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', false);
        }
    }

    // CHECK ALL CHECKBOXES WHEN PAGE LOAD
    $('.table_column_filter .toggles :checkbox').prop('checked', true);
    let $form = $('.table_column_filter .toggles :checkbox');

    function toggleColumn(event) {
        let value = event.target.value;
        let status = event.target.checked;
        // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
        if (value == 'all') {
            if (status) {
                $('#listing_tableID1 td, #listing_tableID1 th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
                $('#listing_tableID1 td, #listing_tableID1 th').hide();
                $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#listing_tableID1 td, #listing_tableID1 th').toggle(status);
        } else {
            $('#listing_tableID1 td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID1 th:nth-child(' + (th
                .indexOf(
                    value) + 1) + ')').toggle();
        }
        saveVisibleColumns();
    }
    $form.on('change', toggleColumn);
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    $(document).on("click", function(event) {
        var trigger = $(".table_filtericon");
        var panel = $(".table_column_filter");
        if (!trigger.is(event.target) && trigger.has(event.target).length === 0 &&
            !panel.is(event.target) && panel.has(event.target).length === 0) {
            panel.removeClass("open");
        }
    });
    applyColumnVisibility();
    // End
    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const tab = '<?= ($tabtype == '') ? 'all' : $tabtype; ?>';
            const key = 'my_ledger_linking_' + tab + '_' + id;
            const storedVal = sessionStorage.getItem(key);
            if (storedVal) {
                if ($(this).hasClass('select2')) {
                    $(this).val(storedVal).trigger('change');
                } else {
                    $(this).val(storedVal);
                }
            }
        });
        var tab = '<?= ($tabtype == '') ? 'all' : $tabtype; ?>';
        var page_current = 'my_ledger_' + tab;
        var currentPage = sessionStorage.getItem(page_current) || 0;
        load_data(currentPage, 0);


        $('#from_date').on('change', function() {
            $('#to_date').attr('min', $(this).val());
        });
        $('#to_date').on('change', function() {
            $('#from_date').attr('max', $(this).val());
        });
        $(".fields").on('change keyup', function() {
            const id = $(this).attr('id');
            const val = $(this).val();
            const tab = '<?= ($tabtype == '') ? 'all' : $tabtype; ?>';
            const key = 'my_ledger_linking_' + tab + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });

    // Global Query 
    var globalQuery = '';
    var page_name = '';

    function load_data(current, start) {

        var tab = '<?php echo ($tabtype == '') ? '' : $tabtype; ?>';

        var page_current = 'my_ledger_' + tab;

        sessionStorage.setItem(page_current, current);

        var limit = $('#maxRows').val();

        var query = "<?php echo $result1; ?>";

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();

        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.`id` DESC";
        }

        if (field == 'sl_no') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'req_no') {
            query += " ORDER BY x.`req_no` ";
        }
        if (field == 'comp_name_1') {
            query += " ORDER BY x.`comp_name` ";
        }
        if (field == 'pan_tan_1') {
            query += " ORDER BY x.`pan_tan` ";
        }
        if (field == 'pan_tan_no_1') {
            query += " ORDER BY x.`pan_tan_no` ";
        }
        if (field == 'gst_treat_1') {
            query += " ORDER BY x.`gst_treat` ";
        }
        if (field == 'gst_no_1') {
            query += " ORDER BY x.`gst_no` ";
        }
        if (field == 'biz_place_1') {
            query += " ORDER BY x.`biz_place` ";
        }
        if (field == 'cont_person_1') {
            query += " ORDER BY x.`cont_person` ";
        }
        if (field == 'conn_no_1') {
            query += " ORDER BY x.`conn_no` ";
        }
        if (field == 'desig_1') {
            query += " ORDER BY x.`desig` ";
        }
        if (field == 'owner_type_1') {
            query += " ORDER BY x.`owner_type` ";
        }
        if (field == 'cont_no_1') {
            query += " ORDER BY x.`cont_no` ";
        }
        if (field == 'frm_whr') {
            query += " ORDER BY s.`subtypenm` ";
        }
        if (field == 'crt_by') {
            query += " ORDER BY m.`fullname` ";
        }
        if (field == 'crt_on') {
            query += " ORDER BY x.`created_on` ";
        }
        if (field == 'stus') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'stus_dtls') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'stg_mrk') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'oprtns') {
            query += " ORDER BY x.`id` ";
        }

        query += sortby;
        globalQuery = query;
        // alert(query)
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/Pending_apvl_payReq/banking_overseas_payment/get_overseas_suppliers.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                start: start,
                tab : tab
            },
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                if (
                    (typeof obj === 'object' && obj.status == 'session_expired') ||
                    (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                ) {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }

                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                applyColumnVisibility();
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);

                $('tbody').html(`
                <tr>
                    <td colspan="20" class="text-center text-danger">
                        Failed to load data.
                    </td>
                </tr>
            `);

            },

            complete: function() {
                // Always runs, success or error
                $('#preloader-background').remove();
            }
        })
    }

    // For Pagination Santosh 10/07/2025
    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $('#listing_tableID1 th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID1 th').removeClass('desc');
            $('#listing_tableID1 th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#listing_tableID1 th').removeClass('desc');
            $('#listing_tableID1 th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });

    // function downloadexcel() {
    //     const query = globalQuery;

    //     $.ajax({
    //         url: "<?php echo SITE_URL; ?>/basic/finance/Ledger_Linking/my_&_all_ledger_linking_excel.php",
    //         method: "POST",
    //         data: {
    //             query: query,
    //         },
    //         responseType: 'blob',
    //         success: function(data) {
    //             var blob = new Blob([data], {
    //                 type: 'text/csv'
    //             });
    //             var link = document.createElement('a');
    //             link.href = window.URL.createObjectURL(blob);
    //             link.download = 'my_ledger_linking_excel.csv';
    //             document.body.appendChild(link);
    //             link.click();
    //             document.body.removeChild(link);
    //         }
    //     });
    // }

    $("#reset").click(function() {
        sessionStorage.clear();
        $.post(window.location.href, {
            reset: 1
        }, function() {
            const baseUrl = window.location.origin + window.location.pathname;
            window.location.href = baseUrl;
        });
    });
</script>