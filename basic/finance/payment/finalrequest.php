<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once '../../new_header.php';
?>
<?php
$tabtype = $_GET['payment_type'];
?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$sql1 = mysqli_query($con, "SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM`fin_payment_reqst_aprv` WHERE id='1'");
$fetchqapprv1 = mysqli_fetch_object($sql1);
$fetchqapprv1->first_approver;
$first = explode(",", $fetchqapprv1->first_approver);

$fetchqapprv1->sec_approver;
$second = explode(",", $fetchqapprv1->sec_approver);


$fetchqapprv1->third_approver;
$third = explode(",", $fetchqapprv1->third_approver);

$fetchqapprv1->repayment_apprv;
$repay_apprv = explode(",", $fetchqapprv1->repayment_apprv);

if (in_array($sessionid, $first)) {
    $frstappvid = $sessionid;
    $show = "1";
}
if (in_array($sessionid, $second)) {
    $secondappvid = $sessionid;
    $show = "1";
}
if (in_array($sessionid, $third)) {
    $thirdappvid = $sessionid;
    $show = "1";
}
if ($sessionid == $repay_apprv) {
    $repay_apprvid = $sessionid;
    $show = "1";
}
if ($sessionid == $frstappvid || $sessionid == $repay_apprvid) {
    $appcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2024-01-01' AND z.bank_payment_sts ='2' AND (z.request_for !='Rent' AND z.request_for !='Operator') AND z.`payment_status` = '0' group by fa.payreqid";

    $appstatement = mysqli_query($con, $appcntresult1);
    $total_app_data = mysqli_num_rows($appstatement);
    $pendcntresult1 = "SELECT y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.payreqid  payreqid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM  `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE z.`payreq_status` = '1' AND  fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.bank_payment_sts ='0' AND z.payment_status ='0' AND (z.request_for !='Rent' AND z.request_for !='Operator') AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num) group by payreqid";

    $pendstatement = mysqli_query($con, $pendcntresult1);
    $total_pend_data = mysqli_num_rows($pendstatement);

    $rejcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.bank_payment_sts ='4' AND (z.request_for !='Rent' AND z.request_for !='Operator') group by fa.payreqid";

    $rejdstatement = mysqli_query($con, $rejcntresult1);
    $total_rej_data = mysqli_num_rows($rejdstatement);
}
if ($sessionid == $secondappvid) {
    $appcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND (z.request_for !='Rent' AND z.request_for !='Operator') AND z.bank_payment_sts ='3' group by fa.payreqid";
    $appstatement = mysqli_query($con, $appcntresult1);
    $total_app_data = mysqli_num_rows($appstatement);


    $pendcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.bank_payment_sts ='2' AND (z.request_for !='Rent' AND z.request_for !='Operator') AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num) group by fa.payreqid";
    $pendstatement = mysqli_query($con, $pendcntresult1);
    $total_pend_data = mysqli_num_rows($pendstatement);

    $rejcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.bank_payment_sts ='5' AND (z.request_for !='Rent' AND z.request_for !='Operator') group by fa.payreqid";

    $rejdstatement = mysqli_query($con, $rejcntresult1);
    $total_rej_data = mysqli_num_rows($rejdstatement);
}
if ($sessionid == $thirdappvid) {
    $appcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND (z.request_for !='Rent' AND z.request_for !='Operator') AND z.bank_payment_sts ='1' group by fa.payreqid";
    $appstatement = mysqli_query($con, $appcntresult1);
    $total_app_data = mysqli_num_rows($appstatement);


    $pendcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.bank_payment_sts ='3' AND (z.request_for !='Rent' AND z.request_for !='Operator') AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num) group by fa.payreqid";
    $pendstatement = mysqli_query($con, $pendcntresult1);
    $total_pend_data = mysqli_num_rows($pendstatement);

    $rejcntresult1 = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND fa.created_on >='2025-04-01' AND z.bank_payment_sts ='6' AND (z.request_for !='Rent' AND z.request_for !='Operator') group by fa.payreqid";

    $rejdstatement = mysqli_query($con, $rejcntresult1);
    $total_rej_data = mysqli_num_rows($rejdstatement);
}

?>
<title>Manage Payment Request: Suryam Group</title>

<style type="text/css">
    .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }

    .table_column_filter {
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
    }

    .table_column_filter.open {
        display: block;
    }

    #pro_id th {
        cursor: pointer;
    }

    #pro_id th,
    #pro_id td {
        white-space: nowrap;
    }

    #pro_id th.sorting:after,
    #pro_id th.sorting.asc:after,
    #pro_id th.sorting.desc:after {
        float: none;
        margin-left: 0.5em;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
    }

    #pro_id th.sorting:after {
        content: "\f0dc";
    }

    #pro_id th.sorting.asc:after {
        content: "\f0de";

    }

    #pro_id th.sorting.desc:after {
        content: "\f0dd";

    }

    #pro_id th.actv,
    #pro_id td.actv {
        display: table-cell;
        white-space: nowrap;
    }

    /**.table_column_filter */
    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }

    .table_column_filter .toggles span {
        font-size: 12px;
    }

    /*Deenabandhu*/
    .dropdown-filter-dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-filter-icon:hover {
        cursor: pointer;
    }

    .checkbox-container {
        max-height: 400px;
        overflow-y: scroll;
    }

    .dropdown-filter-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
        padding-bottom: 5px;
        padding-top: 5px;
        padding-right: 5px;
        padding-left: 5px;
        top: 26px;
    }

    .dropdown-filter-content div {
        margin-top: 5px;
        margin-left: 5px;
        margin-right: 5px;
        margin-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-search {
        margin-bottom: 10px;
        margin-top: 10px;
    }

    .dropdown-filter-content div.dropdown-filter-sort {
        padding-top: 5px;
        padding-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-sort:hover {
        background-color: #e1e5e7;
        cursor: pointer;
    }

    .dropdown-filter-content div.dropdown-filter-sort span {
        margin-right: 5px;
        margin-left: 5px;
        margin-top: 5px;
        margin-bottom: 5px;
        color: #000000;
    }

    .pagination>li {
        float: left;
        list-style-type: none;
        cursor: pointer;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
        <div class="row">
            <div class="panel-heading clearfix p-0">
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                    <a href="finalrequest.php" style="border: 1px solid #007BFF; background-color:#007BFF ; color: white;padding: 6px 15px;" class="btn btn-md <?php echo $atv ?>">Finance Request</a>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">
                            <ul class="nav nav-tabs">
                                <?php if (!(isset($_GET['payment_type'])) && $_GET['payment_type'] == "") {
                                    $atv = 'active';
                                } else $atv = "";
                                if ((isset($_GET['payment_type'])) && $_GET['payment_type'] == "approve") {
                                    $aatv = 'active';
                                } else $aatv = "";
                                if ((isset($_GET['payment_type'])) && $_GET['payment_type'] == "reject") {
                                    $patv = 'active';
                                } else $renatv = "";  // End of  Sreedhar code for the tab active as per Url

                                ?>
                                <?php
                                if (in_array($sessionid, $first)) { ?>
                                    <li class="<?php echo  $atv; ?>"><a href="finalrequest.php" onclick="tabfunction('10')">My Pending <span class="badge"><?php echo $total_pend_data; ?></span> </a> </li>
                                    <li class="<?php echo $aatv; ?>"><a href="finalrequest.php?payment_type=approve" onclick="tabfunction('1')">My Approved <span class="badge"><?php echo $total_app_data; ?></span></a></li>
                                    <!--<li class="<?php echo $patv; ?>"><a href="finalrequest.php?payment_type=reject" onclick="tabfunction('2')">My Reject <span class="badge"><?php echo $total_rej_data; ?></span></a></li>-->
                                <?php  } ?>
                                <?php if (in_array($sessionid, $second)) { ?>
                                    <li class="<?php echo  $atv; ?>"><a href="finalrequest.php" onclick="tabfunction('10')">My Pending <span class="badge"><?php echo $total_pend_data; ?></span> </a> </li>
                                    <li class="<?php echo $aatv; ?>"><a href="finalrequest.php?payment_type=approve" onclick="tabfunction('1')">My Approved <span class="badge"><?php echo $total_app_data; ?></span></a></li>
                                    <!--<li class="<?php echo $patv; ?>"><a href="finalrequest.php?payment_type=reject" onclick="tabfunction('2')">My Reject <span class="badge"><?php echo $total_rej_data; ?></span></a></li>-->
                                <?php  } ?>
                                <?php if (in_array($sessionid, $third)) { ?>
                                    <li class="<?php echo  $atv; ?>"><a href="finalrequest.php" onclick="tabfunction('10')">My Pending <span class="badge"><?php echo $total_pend_data; ?></span> </a> </li>
                                    <li class="<?php echo $aatv; ?>"><a href="finalrequest.php?payment_type=approve" onclick="tabfunction('1')">My Approved <span class="badge"><?php echo $total_app_data; ?></span></a></li>
                                    <!--<li class="<?php echo $patv; ?>"><a href="finalrequest.php?payment_type=reject" onclick="tabfunction('2')">My Reject <span class="badge"><?php echo $total_rej_data; ?></span></a></li>-->
                                <?php  } ?>
                                <?php if ($sessionid == $repay_apprv) { ?>
                                    <li class="<?php echo  $atv; ?>"><a href="finalrequest.php" onclick="tabfunction('10')">My Pending <span class="badge"><?php echo $total_pend_data; ?></span> </a> </li>
                                <?php  } ?>

                            </ul>
                        </div>
                        <input type="hidden" name="tab_type" id="tab_type" value="<?php echo $_GET['payment_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-left">Bank Approval List</h4>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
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
                                        <div class="form-row">
                                            <input type="hidden" name="" id="gettab" value="1">
                                            <input type="hidden" name="" id="firstids" value="<?php echo $frstappvid; ?>">
                                            <input type="hidden" name="" id="secids" value="<?php echo $secondappvid; ?>">
                                            <input type="hidden" name="" id="third" value="<?php echo $thirdappvid; ?>">
                                            <input type="hidden" name="" id="repay_apprids" value="<?php echo $repay_apprvid; ?>">
                                            <input type="hidden" id="currentstatus" value="">
                                            <input type="hidden" id="sess_id" value="<?php echo $sessionid; ?>">

                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="form-group">
                                                        <input type="date" name="fdate" class="form-control" id="fdate" value="" placeholder="Date From" oninput="handleDateSelection()">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="form-group">
                                                        <input type="date" name="edate" class="form-control" id="todate" value="" placeholder="Date To" oninput="handleDateSelection()">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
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
                                                    <select name="r_number" id="r_number" class="form-control select2" onChange="load_data('', 0)">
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
                                                    <select name="r_amount" id="r_amount" class="form-control select2" onChange="load_data('', 0)">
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
                                                    <select name="emp_name" id="emp_name" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">Pay Request By - (Employee)</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" name="payreqfor" id="payreqfor" onChange="load_data('', 0)">
                                                        <option value="">Payment Request For</option>
                                                        <option value="Supplier">Supplier</option>
                                                        <option value="Vendor">Vendor</option>
                                                        <option value="Transporter">Transporter</option>
                                                        <option value="GST">GST</option>
                                                        <option value="Withdraw">Withdraw</option>
                                                        <option value="Collection">Collection</option>
                                                        <!-- <option value="Rent">Rent</option> -->
                                                        <option value="Others">Others</option>
                                                        <option value="Advance Rent">Advance Rent</option>
                                                        <!-- <option value="Operator">Operator</option> -->
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" id="creditor">
                                                <!-- Sreeo onload this is required do not remove this div-->
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                                    <div class="text-center">
                                                        <input type="button" value="Clear" class="btn btn-success form-control" onclick="clearForm()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="dropdown">
                                                        <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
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
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <!-- <div class="form-group mb-1">
                                                        <?php if (!(isset($_GET['payment_type'])) && $_GET['payment_type'] == '') { ?>
                                                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all fields" href="<?php echo SITE_URL; ?>/basic/finance/payment/all_payment_excel_downlod.php?action=alltab"><i class="fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                        <?php }
                                                        if (isset($_GET['payment_type']) && $_GET['payment_type'] == 'apprv') { ?>
                                                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all fields" href="<?php echo SITE_URL; ?>/basic/finance/payment/all_payment_excel_downlod.php?action=approv"><i class="fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                        <?php }
                                                        if (isset($_GET['payment_type']) && $_GET['payment_type'] == 'reject') { ?>
                                                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all fields" href="<?php echo SITE_URL; ?>/basic/finance/payment/all_payment_excel_downlod.php?action=reject"><i class="fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                        <?php } ?>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-3"></div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-3">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows">
                                                            <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                                                    echo "selected";
                                                                                } ?>>10</option>
                                                            <option value="25" <?php if ($_SESSION['maxRow'] == '25') {
                                                                                    echo "selected";
                                                                                } ?>>25</option>
                                                            <option value="50" <?php if ($_SESSION['maxRow'] == '50') {
                                                                                    echo "selected";
                                                                                } ?>>50</option>
                                                            <option value="100" <?php if ($_SESSION['maxRow'] == '100') {
                                                                                    echo "selected";
                                                                                } ?>>100</option>
                                                            <option value="200" <?php if ($_SESSION['maxRow'] == '200') {
                                                                                    echo "selected";
                                                                                } ?>>200</option>

                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3">
                                                    <div class="dropdown">
                                                        <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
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
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead>
                                            <tr style="background-color:#ADD8E6;">
                                                <th>Sl#</th>
                                                <th id="Organisation" class="text-center">Organisation Name </th>
                                                <th id="Request" class="text-center">Request For</th>
                                                <th id="rNumber" class="text-center pi ">Request Number</th>
                                                <th id="rDate" class="invoicenum ">Request Date</th>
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
                                        if ($show == "1") {
                                            $result1 = "SELECT DISTINCT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.payreq_status ='1' AND (z.request_for !='Rent' AND z.request_for !='Operator') AND fa.created_on >='2025-04-01' ";
                                        }
                                        ?>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function() {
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
        // CHECK ALL CHECKBOXES WHEN PAGE LOAD
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
                if (status) {
                    $('#pro_id td, #pro_id th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#pro_id td, #pro_id th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#pro_id td, #pro_id th').toggle(status);
            } else {
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>
<script>
    function sreecall() {
        if ($('#cr_otheName').length) {
            $('#cr_otheName').prop('selectedIndex', 0).trigger('change');
        }
        load_data('', 0);
    }

    function clearForm() {
        $("#fdate, #todate").val("");
        $("#emp_name, #org_name, #payreqfor, #r_number, #r_amount, #status").prop('selectedIndex', 0).trigger('change');
        $("#position").val("");
        if ($("#cr_nameVendor").length) {
            $("#cr_nameVendor").prop('selectedIndex', 0).trigger('change');
        }
        if ($("#cr_nameSupplier").length) {
            $("#cr_nameSupplier").prop('selectedIndex', 0).trigger('change');
        }
        if ($("#cr_nameTransporter").length) {
            $("#cr_nameTransporter").prop('selectedIndex', 0).trigger('change');
        }
        if ($("#cr_nameHead").length) {
            $("#cr_nameHead").prop('selectedIndex', 0).trigger('change');
        }
        if ($("#cr_otheName").length) {
            $("#cr_otheName").prop('selectedIndex', 0).trigger('change');
        }
        load_data('', 0);
        var tabType = <?= json_encode($tabtype) ?>;
        statusfun(tabType);
    }

    function statusfun(sri) {
        if (sri === 'apprv') {
            document.getElementById("status").selectedIndex = 2;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
        if (sri === 'reject') {
            document.getElementById("status").selectedIndex = 3;
            document.getElementById("status").dispatchEvent(new Event('change'));
        }
    }

    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;
        load_data('', 0);
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var pgNm = "all"

        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var apprvr = $('#sess_id').val();
        var query = "<?php echo $result1; ?>";
        var frst = $('#firstids').val();
        var secnd = $('#secids').val();
        var third = $('#third').val();
        var repay = $('#repay_apprids').val();
        var gettab = $('#tab_type').val();
        //alert(repay);
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var emp_name = $('#emp_name').val();
        var org_name = $('#org_name').val();
        var payreqfor = $('#payreqfor').val();
        var forcreditor = $('#payreqfor').val();
        var cr_name = '';
        var headname = '';
        var cr_otheName = '';
        if (forcreditor == '') {
            forcreditor = 'blank';
        } else if (forcreditor == 'Supplier') {
            if ($('#cr_nameSupplier').length) {
                cr_name = $('#cr_nameSupplier').val();
            }
        } else if (forcreditor == 'Vendor') {
            if ($('#cr_nameVendor').length) {
                cr_name = $('#cr_nameVendor').val();
            }
        } else if (forcreditor == 'Transporter') {
            if ($('#cr_nameTransporter').length) {
                cr_name = $('#cr_nameTransporter').val();
            }
        } else if (forcreditor == 'Advance Rent') {
            if ($('#cr_nameAdvanceRent').length) {
                cr_name = $('#cr_nameAdvanceRent').val();
            }
        } else if (forcreditor == 'Others') {
            if ($('#cr_nameHead').length) {
                headname = $('#cr_nameHead').val();
                if ($('#cr_otheName').length) {
                    cr_otheName = $('#cr_otheName').val();
                }
            }
        }
        var r_number = $('#r_number').val();
        var r_amount = $('#r_amount').val();
        var pf = $('#pf').val();
        if (fdt != '' && tdt != '') {
            query += " AND x.`payreqdt` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
        } else if (fdt != '') {
            query += " AND x.`payreqdt` = '" + fdt + "' ";
        } else if (tdt != '') {
            query += " AND x.`payreqdt` = '" + tdt + "' ";
        }
        if (emp_name != '') {
            query += " AND x.`reqbyid` ='" + emp_name + "' ";
        }
        if (org_name != '') {
            query += " AND z.`organisation_id` ='" + org_name + "' ";
        }
        if (payreqfor != '') {
            query += " AND x.payreqfor  LIKE '%" + payreqfor + "%' ";
        }
        if (r_number != '') {
            query += " AND z.id  ='" + r_number + "'";
        }
        if (status != '') {
            query += " AND z.`payreq_status` ='" + status + "'";
        }
        if (r_amount != '') {
            query += " AND z.`payreq_amt` LIKE '%" + r_amount + "%' ";
        }
        if (cr_name !== '') {
            query += " AND z.party_name ='" + cr_name + "'  ";
            var crid = cr_name;
        }
        if (headname !== '') {
            query += " AND p.`othrhead` ='" + headname + "'  ";
        }
        if (cr_otheName !== '') {
            query += " AND p.`prtclr` ='" + cr_otheName + "'  ";
        }
        if (apprvr == frst || apprvr == repay) {
            if (gettab == 'approve') {
                query += " AND z.bank_payment_sts ='2'  group by fa.payreqid ";
            } else if (gettab == 'reject') {
                query += " AND z.bank_payment_sts ='4' group by fa.payreqid ";
            } else {
                query += " AND  z.bank_payment_sts ='0' AND z.payment_status ='0' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num) group by fa.payreqid ";
            }
        }
        if (apprvr == secnd) {
            if (gettab == 'approve') {
                query += " AND z.bank_payment_sts ='3' group by fa.payreqid ";
            } else if (gettab == 'reject') {
                query += " AND z.bank_payment_sts ='5' group by fa.payreqid ";
            } else {
                query += " AND z.bank_payment_sts ='2' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num) group by fa.payreqid ";
            }
        }
        if (apprvr == third) {
            if (gettab == 'approve') {
                query += " AND z.bank_payment_sts ='1' group by fa.payreqid ";
            } else if (gettab == 'reject') {
                query += " AND z.bank_payment_sts ='6' group by fa.payreqid ";
            } else {
                query += " AND z.bank_payment_sts ='3' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num) group by fa.payreqid ";
            }
        }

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
            sortby = "ORDER BY `x`.`id` DESC ";
        }
        if (field == 'Organisation') {
            query += " ORDER BY `s`.`organisation` ";
        }
        if (field == 'Request') {
            query += " ORDER BY `x`.`payreqfor`";
        }
        if (field == 'rNumber') {
            query += " ORDER BY `z`.`pr_num`";
        }
        if (field == 'rDate') {
            query += "ORDER BY `x`.`payreqdt`";
        }
        if (field == 'rAmount') {
            query += " ORDER BY `z`.`payreq_amt`";
        }
        if (field == 'rBy') {
            query += " ORDER BY `y`.`fullname`";
        }
        if (field == 'Creditor') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'Project') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'Status') {
            query += " ORDER BY `z`.`payreq_status`";
        }
        if (field == 'dStatus') {
            query += " ORDER BY `z`.`payreq_status`";
        }
        query += sortby;
        //alert(query)
        console.log(query);
        $.ajax({
            url: "get_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                gettab: gettab,
                payreqfor: forcreditor,
                crid: crid,
                headname: headname,
                cr_otheName: cr_otheName,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);

                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                $('#creditor').html(obj['creditors']);
                $('#removesection').remove();
                if (obj['Othercreditors']) {
                    $('#creditor').after(obj['Othercreditors']);
                } else {
                    $('#removesection').remove();
                }
            }
        })
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');

        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        load_data();
        $('#pro_id th').addClass('sorting');
    });
    $('#pro_id th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('desc');


        }
        load_data();
    });

    function downloadexcel_all() {
        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var pgNm = "all"
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var apprvr = $('#sess_id').val();
        var query = "<?php echo $result1; ?>";
        var frst = $('#firstids').val();
        var secnd = $('#secids').val();
        var third = $('#third').val();
        var repay = $('#repay_apprids').val();
        var gettab = $('#tab_type').val();
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var emp_name = $('#emp_name').val();
        var org_name = $('#org_name').val();
        var payreqfor = $('#payreqfor').val();
        var forcreditor = $('#payreqfor').val();
        var cr_name = '';
        var headname = '';
        var cr_otheName = '';
        if (forcreditor == '') {
            forcreditor = 'blank';
        } else if (forcreditor == 'Supplier') {
            if ($('#cr_nameSupplier').length) {
                cr_name = $('#cr_nameSupplier').val();
            }
        } else if (forcreditor == 'Vendor') {
            if ($('#cr_nameVendor').length) {
                cr_name = $('#cr_nameVendor').val();
            }
        } else if (forcreditor == 'Transporter') {
            if ($('#cr_nameTransporter').length) {
                cr_name = $('#cr_nameTransporter').val();
            }
        } else if (forcreditor == 'Others') {
            if ($('#cr_nameHead').length) {
                headname = $('#cr_nameHead').val();
                if ($('#cr_otheName').length) {
                    cr_otheName = $('#cr_otheName').val();
                    // alert(cr_otheName)
                }
            }
        }
        var r_number = $('#r_number').val();
        var r_amount = $('#r_amount').val();
        var pf = $('#pf').val();
        if (fdt != '' && tdt != '') {
            query += " AND x.`payreqdt` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
        } else if (fdt != '') {
            query += " AND x.`payreqdt` = '" + fdt + "' ";
        } else if (tdt != '') {
            query += " AND x.`payreqdt` = '" + tdt + "' ";
        }
        if (emp_name != '') {
            query += " AND x.`reqbyid` ='" + emp_name + "' ";
        }
        if (org_name != '') {
            query += " AND z.`organisation_id` ='" + org_name + "' ";
        }
        if (payreqfor != '') {
            query += " AND x.payreqfor  LIKE '%" + payreqfor + "%' ";
        }
        if (r_number != '') {
            query += " AND z.id  ='" + r_number + "'";
        }
        if (status != '') {
            query += " AND z.`payreq_status` ='" + status + "'";
        }
        if (r_amount != '') {
            query += " AND z.`payreq_amt` LIKE '%" + r_amount + "%' ";
        }
        if (cr_name !== '') {
            query += " AND z.party_name ='" + cr_name + "'  ";
            var crid = cr_name;
        }
        if (headname !== '') {
            query += " AND p.`othrhead` ='" + headname + "'  ";
        }
        if (cr_otheName !== '') {
            query += " AND p.`prtclr` ='" + cr_otheName + "'  ";
        }
        if (apprvr == frst || apprvr == repay) {
            if (gettab == 'approve') {
                query += " AND z.bank_payment_sts ='2'  ";
            } else if (gettab == 'reject') {
                query += " AND z.bank_payment_sts ='4' ";
            } else {
                query += " AND (z.bank_payment_sts ='0' OR z.bank_payment_sts ='4' OR z.bank_payment_sts ='5' OR z.bank_payment_sts ='6') ";
            }
        }
        if (apprvr == secnd) {
            if (gettab == 'approve') {
                query += " AND z.bank_payment_sts ='3'  ";
            } else if (gettab == 'reject') {
                query += " AND z.bank_payment_sts ='5' ";
            } else {
                query += " AND z.bank_payment_sts ='2' ";
            }
        }
        if (apprvr == third) {
            if (gettab == 'approve') {
                query += " AND z.bank_payment_sts ='1'  ";
            } else if (gettab == 'reject') {
                query += " AND z.bank_payment_sts ='6' ";
            } else {
                query += " AND z.bank_payment_sts ='3' ";
            }
        }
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
            sortby = "ORDER BY `x`.`id` DESC ";
        }
        if (field == 'Organisation') {
            query += " ORDER BY `s`.`organisation` ";
        }
        if (field == 'Request') {
            query += " ORDER BY `x`.`payreqfor`";
        }
        if (field == 'rNumber') {
            query += " ORDER BY `z`.`pr_num`";
        }
        if (field == 'rDate') {
            query += "ORDER BY `x`.`payreqdt`";
        }
        if (field == 'rAmount') {
            query += " ORDER BY `z`.`payreq_amt`";
        }
        if (field == 'rBy') {
            query += " ORDER BY `y`.`fullname`";
        }
        if (field == 'Creditor') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'Project') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'Status') {
            query += " ORDER BY `z`.`payreq_status`";
        }
        if (field == 'dStatus') {
            query += " ORDER BY `z`.`payreq_status`";
        }
        query += sortby;
        //alert(query);

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/payment/all_final_req_excel.php?query=" + query + "&gettab=" + gettab + "&apprvr=" + apprvr);
    }
</script>