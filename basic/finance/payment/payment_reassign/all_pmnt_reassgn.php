<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
require_once('pmnt_reassgn_count_function.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
?>

<title>All Reassign Payment Request : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <?php if (!(isset($_GET['pmnt_type'])) && $_GET['pmnt_type'] == "") {
                            $atv = 'active';
                        } else $atv = "";
                        if ((isset($_GET['pmnt_type'])) && $_GET['pmnt_type'] == "approve") {
                            $aatv = 'active';
                        } else $aatv = "";
                        if ((isset($_GET['pmnt_type'])) && $_GET['pmnt_type'] == "reject") {
                            $ratv = 'active';
                        } else $ratv = "";
                        if ((isset($_GET['pmnt_type'])) && $_GET['pmnt_type'] == "hold") {
                            $hatv = 'active';
                        } else $hatv = "";
                        if ((isset($_GET['pmnt_type'])) && $_GET['pmnt_type'] == "recheck") {
                            $reatv = 'active';
                        } else $reatv = "";
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $atv; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/payment/payment_reassign/all_pmnt_reassgn.php" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = allcount($con, '10'); ?></span></a></li>
                                <li class="<?php echo $aatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/payment/payment_reassign/all_pmnt_reassgn.php?pmnt_type=approve" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count =  checkpmntcountAll($con, '1'); ?></span></a></li>
                                <li class="<?php echo $ratv; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/payment/payment_reassign/all_pmnt_reassgn.php?pmnt_type=reject" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checkpmntcountAll($con, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/payment/payment_reassign/all_pmnt_reassgn.php?pmnt_type=hold" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checkcreateholdcountAll($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/payment/payment_reassign/all_pmnt_reassgn.php?pmnt_type=recheck" onclick="tabfunction('3')">Recheck<span class="badge"><?php echo $count = checkpmntcountAll($con, '3'); ?></span></a></li>
                            </ul>
                        </div>

                        <input type="hidden" name="pmnt_type" id="pmnt_type" value="all">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">All Reassign Payment Request</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Reassign payment for further reassignment</p>
                            </marquee>
                            <div class="col-lg-12 col-md-12 col-sm-12 mb-2">
                            </div>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadpdf('<?php echo $_SESSION['ERP_SESS_ID']; ?>')" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- /.row -->
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <input type="hidden" id="currentstatus" value="">

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group mb-1">
                                                    <label for="from_date">Created From</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group mb-1">
                                                    <label for="to_date">Created To</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="rqst_no">Request Number:</label>
                                                    <select name="request_no" class="form-control select2" id="request_no" onChange="load_data('', 0)">
                                                        <option value="">Select Request Number:</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.request_no FROM fin_payment_reassgn as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <<option value="<?php echo $fetchemprs->request_no; ?>"><?php echo $fetchemprs->request_no; ?></option>
                                                            <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="request_for">Payment Request For:</label>
                                                    <select name="request_for" class="form-control select2" id="request_for" onChange="load_data('', 0)">
                                                        <option value="">Select Payment Request For:</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.request_for FROM fin_payment_reassgn as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->request_for; ?>"><?php echo $fetchemprs->request_for; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="party_name">Party Name:</label>
                                                    <?php
                                                        $partyQry = mysqli_query($con, "
                                                            SELECT DISTINCT 
                                                                COALESCE(
                                                                    s.supplier_name,
                                                                    v.vendor_name,
                                                                    t.transport_name,
                                                                    cr.companynm
                                                                ) AS party_name
                                                            FROM fin_payment_reassgn x
                                                            LEFT JOIN prj_supplier s ON x.reqst_prsn_id = s.id
                                                            LEFT JOIN prj_vendor v ON x.reqst_prsn_id = v.id
                                                            LEFT JOIN prj_transport t ON x.reqst_prsn_id = t.id
                                                            LEFT JOIN prj_creditor cr ON x.reqst_prsn_id = cr.id
                                                            WHERE COALESCE(
                                                                    s.supplier_name,
                                                                    v.vendor_name,
                                                                    t.transport_name,
                                                                    cr.companynm
                                                                  ) IS NOT NULL
                                                        ");
                                                    ?>
                                                    <select name="party_name" class="form-control select2" id="party_name" onchange="load_data('', 0)">
                                                        <option value="">Select Party Name</option>
                                                        <?php
                                                        while ($row = mysqli_fetch_object($partyQry)) {
                                                            echo '<option value="' . htmlspecialchars($row->party_name) . '">' .
                                                                 htmlspecialchars($row->party_name) .
                                                                 '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="emp_code">Employee Code:</label>
                                                    <select name="emp_code" class="form-control select2" id="emp_code" onChange="load_data('', 0)">
                                                        <option value="">Select Employee Code</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.emp_code FROM fin_payment_reassgn as f ");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->emp_code; ?>"><?php echo $fetchemprs->emp_code; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="org_id">Organisation : </label>
                                                    <select name="org_id" class="form-control select2" id="org_id" onChange="load_data('', 0)">
                                                        <option value="">Select Organisation</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.org_id AS orgnstn, m.id, m.organisation FROM fin_payment_reassgn as f INNER JOIN prj_organisation as m on f.org_id = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="prjct_id"><b>Project Name:</b></label>
                                                <div class="form-group">
                                                    <select class="form-control select2" name="prjct_id" id="prjct_id" onChange="load_data('', 0)">
                                                        <option value="">Select Project Name:</option>
                                                        <?php
                                                        $plcqr = mysqli_query($con, "SELECT DISTINCT f.prjct_id AS prjct, m.id, m.pname FROM fin_payment_reassgn as f INNER JOIN prj_project as m on f.prjct_id = m.id");
                                                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                            echo "<option value='" . $fthplc->id . "'>" . $fthplc->pname . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="sbprjct_id">Sub Project Name:</label>
                                                <select class="form-control select2" name="sbprjct_id" id="sbprjct_id" onChange="load_data('', 0)">
                                                    <option value="">Select Sub Project Name</option>
                                                    <?php
                                                    $plcqr = mysqli_query($con, "SELECT DISTINCT y.`id`, y.`spname` FROM `fin_payment_reassgn` x INNER JOIN `prj_subproject` y ON x.`sbprjct_id` = y.`id` ORDER BY y.`spname`");
                                                    while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                        echo "<option value='" . $fthplc->id . "'>" . $fthplc->spname . "</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="order_no">Order No:</label>
                                                    <select name="order_no" class="form-control select2" id="order_no" onChange="load_data('', 0)">
                                                        <option value="">Select Order No</option>
                                                        <?php
                                                        $plcqr = mysqli_query($con, "SELECT MIN(y.`id`) as id, y.`order_num` FROM `fin_payment_reassgn` x INNER JOIN `fin_all_pay_request` y ON x.`order_no` = y.`id` GROUP BY y.`order_num` ORDER BY y.`order_num`");
                                                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                            echo "<option value='" . $fthplc->id . "'>" . htmlspecialchars($fthplc->order_num) . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="fullname">Request By:</label>
                                                    <select name="fullname" class="form-control select2" id="fullname" onChange="load_data('', 0)">
                                                        <option value=""> --- Select Created By --- </option>
                                                        <?php echo getallEmployeeselectOption($con); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="status">Status:</label>
                                                    <select name="status" class="form-control select2" id="status" onChange="load_data('', 0)">
                                                        <option value="">Status</option>
                                                        <option value="1">Approved</option>
                                                        <option value="2">Pending</option>
                                                        <option value="3">Recheck</option>
                                                        <option value="4">Hold</option>
                                                        <option value="6">Reject</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="pname">Search:</label>
                                                <div class="form-group input-group ">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search.." onkeyup="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onkeyup="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-2">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="200">200</option>
                                                        <option value="10000">All</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col-md-6 col-sm-10 col-xs-12 mt-2">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                        <i class="fa-duotone fa-arrows-rotate"></i>
                                                    </a>
                                                    <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block; float:right;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                    </div>
                                </div>
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center" id="sl_no">Sl No.</th>
                                                <th class="text-center" id="request_no">Request Number</th>
                                                <th class="text-center" id="emp_code">Employee Code</th>
                                                <th class="text-center" id="request_for">Payment Request For</th>
                                                <th class="text-center" id="party_name">Party Name</th>
                                                <th class="text-center" id="prjct_id">Project Name</th>
                                                <th class="text-center" id="sbprjct_id">Sub Project Name</th>
                                                <th class="text-center" id="org_id">Organisation</th>
                                                <th class="text-center" id="order_no">Order No</th>
                                                <th class="text-center" id="fullname">Request By</th>
                                                <th class="text-center" id="request_dt">Request Date</th>
                                                <th class="text-center" id="stts">Status</th>
                                                <th class="text-center" id="stts_dtls">Status Details</th>
                                                <!---------------rani 23-09-2026--->
                                                <?php 
                                                    $histrytable = "fin_payment_reassgn_hstry_dtls";
                                                    $stagenocol = "stage_no";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $stagenocol);
                                                ?>
                                                <!---------------rani 23-09-2026--->
                                                
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($_GET['pmnt_type']) && $_GET['pmnt_type'] == 'approve') {
                                                $result1 = "SELECT x.`id`, x.`created_on`, x.`emp_code`, x.`request_for`, x.`request_no`, x.`reqst_amnt`, x.`assgn_dt`, x.`assgn_amnt`, x.`message`, x.`prjct_id`, x.`sbprjct_id`, x.`org_id`, x.`stage_no`, x.`approve_status`, x.`request_by`, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, f.`accnm`, h.`pname`, i.`spname`, o.`organisation`, COALESCE(s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`) AS party_name FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` cr ON x.`reqst_prsn_id` = cr.`id` WHERE x.`approve_status` = '1' ";
                                            } else if ($_GET['pmnt_type'] == 'reject') {
                                                $result1 = "SELECT x.`id`, x.`created_on`, x.`emp_code`, x.`request_for`, x.`request_no`, x.`reqst_amnt`, x.`assgn_dt`, x.`assgn_amnt`, x.`message`, x.`prjct_id`, x.`sbprjct_id`, x.`org_id`, x.`stage_no`, x.`approve_status`, x.`request_by`, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, f.`accnm`, h.`pname`, i.`spname`, o.`organisation`, COALESCE(s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`) AS party_name FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` cr ON x.`reqst_prsn_id` = cr.`id` WHERE x.`approve_status` = '6' ";
                                            } else if ($_GET['pmnt_type'] == 'hold') {
                                                $result1 = "SELECT x.`id`, x.`created_on`, x.`emp_code`, x.`request_for`, x.`request_no`, x.`reqst_amnt`, x.`assgn_dt`, x.`assgn_amnt`, x.`message`, x.`prjct_id`, x.`sbprjct_id`, x.`org_id`, x.`stage_no`, x.`approve_status`, x.`request_by`, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, f.`accnm`, h.`pname`, i.`spname`, o.`organisation`, COALESCE(s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`) AS party_name FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` AS s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`reqst_prsn_id` = cr.`id` LEFT JOIN `fin_payment_reassgn_hstry_dtls` as g on x.`id` = g.`payment_id` WHERE x.`approve_status` = '4' AND g.`check_status` = '4' AND g.`check_status` = '4' ";
                                            } else if ($_GET['pmnt_type'] == 'recheck') {
                                                $result1 = "SELECT x.`id`, x.`created_on`, x.`emp_code`, x.`request_for`, x.`request_no`, x.`reqst_amnt`, x.`assgn_dt`, x.`assgn_amnt`, x.`message`, x.`prjct_id`, x.`sbprjct_id`, x.`org_id`, x.`stage_no`, x.`approve_status`, x.`request_by`, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, f.`accnm`, h.`pname`, i.`spname`, o.`organisation`, COALESCE(s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`) AS party_name FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` cr ON x.`reqst_prsn_id` = cr.`id` WHERE x.`approve_status` = '3' ";
                                            } else {
                                                $result1 = "SELECT x.`id`, x.`created_on`, x.`emp_code`, x.`request_for`, x.`request_no`, x.`reqst_amnt`, x.`assgn_dt`, x.`assgn_amnt`, x.`message`, x.`prjct_id`, x.`sbprjct_id`, x.`org_id`, x.`stage_no`, x.`approve_status`, x.`request_by`, a.`payreq_dt`, a.`payreq_amt`, a.`order_num`, c.`fullname`, f.`accnm`, h.`pname`, i.`spname`, o.`organisation`, COALESCE(s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`) AS party_name FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` cr ON x.`reqst_prsn_id` = cr.`id` WHERE 1=1";
                                            }
                                            $result = mysqli_query($con, $result1);
                                            ?>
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
<?php require_once('../../../new_footer.php'); ?>
<!-- /#wrapper -->
<script>
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function() {
            return $(this).text();
        }).get();
        var tab_link = window.location.href;
        var tab = tab_link.split('=')[1];
        if (tab == 'approve') {
            sessionStorage.setItem('current_status', 2);
        } else if (tab == 'pending') {
            sessionStorage.setItem('current_status', 0);
        } else if (tab == 'reject') {
            sessionStorage.setItem('current_status', 6);
        } else if (tab == 'recheck') {
            sessionStorage.setItem('current_status', 8);
        } else if (tab == 'hold') {
            sessionStorage.setItem('current_status', 4);
        } else {
            sessionStorage.setItem('current_status', 10);
        }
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

    function handleDateSelection() {
        var startDate = document.getElementById("from_date").value;
        var endDate = document.getElementById("to_date").value;
        load_data('', 0);
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "all_pmnt";
        var pmnt_type = $('#pmnt_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum0A']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var request_no = $('#request_no').val().trim();
        var emp_code = $('#emp_code').val().trim();
        var request_for = $('#request_for').val();
        var party_name = $('#party_name').val().trim();
        var org_id = $('#org_id').val();
        var prjct_id = $('#prjct_id').val();
        var sbprjct_id = $('#sbprjct_id').val();
        var order_no = $('#order_no').val().trim();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val().trim();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND CAST(x.created_on AS date) = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND CAST(x.created_on AS date) = '" + tdt + "'";
        }
        if (request_no != '') {
            query += " AND TRIM(x.`request_no`) = '" + request_no + "' ";
        }
        if (emp_code != '') {
            query += " AND TRIM(x.`emp_code`) ='" + emp_code + "' ";
        }
        if (request_for != '') {
            query += " AND x.`request_for` ='" + request_for + "' ";
        }
        if (party_name != '') {
            query += " AND COALESCE(s.`supplier_name`, v.`vendor_name`, t.`transport_name`, cr.`companynm`) = '" + party_name + "' ";
        }

        if (org_id != '') {
            query += " AND x.`org_id` ='" + org_id + "' ";
        }
        if (prjct_id != '') {
            query += " AND x.`prjct_id` ='" + prjct_id + "' ";
        }
        if (sbprjct_id != '') {
            query += " AND x.`sbprjct_id` ='" + sbprjct_id + "' ";
        }
        if (order_no != '') {
            query += " AND x.`order_no` ='" + order_no + "' ";
        }
        if (fullname != '') {
            query += " AND x.`request_by` = '" + fullname + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.`approve_status` = '0' OR x.`approve_status` = '2')";
            } else {
                query += " AND x.`approve_status` = '" + status + "'";
            }
        }

        if (altbsurch != '') {
            query += " AND (";
            query += "TRIM(x.`request_no`) LIKE '%" + altbsurch + "%' ";
            query += "OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' ";
            query += "OR TRIM(x.`emp_code`) LIKE '%" + altbsurch + "%' ";
            query += "OR x.`request_for` LIKE '%" + altbsurch + "%' ";
            query += "OR h.`pname` LIKE '%" + altbsurch + "%' ";
            query += "OR i.`spname` LIKE '%" + altbsurch + "%' ";
            query += "OR o.`organisation` LIKE '%" + altbsurch + "%' ";
            query += "OR c.`fullname` LIKE '%" + altbsurch + "%' ";
            query += "OR s.`supplier_name` LIKE '%" + altbsurch + "%' ";
            query += "OR v.`vendor_name` LIKE '%" + altbsurch + "%' ";
            query += "OR t.`transport_name` LIKE '%" + altbsurch + "%' ";
            query += "OR cr.`companynm` LIKE '%" + altbsurch + "%' ";
            query += "OR TRIM(a.`order_num`) LIKE '%" + altbsurch + "%' ";

            // Only add numeric filters if altbsurch is a number
            if (!isNaN(altbsurch)) {
                query += "OR x.`approve_status` = '" + altbsurch + "' ";
                query += "OR a.`payreq_amt` = '" + altbsurch + "' ";
            }

            query += ")";
        }

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            if (pmnt_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else if (pmnt_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'request_no') {
            query += " ORDER BY `x`.`request_no` ";
        }
        if (field == 'request_for') {
            query += " ORDER BY `x`.`request_for` ";
        }
        if (field == 'emp_code') {
            query += " ORDER BY `x`.`emp_code` ";
        }
        if (field == 'party_name') {
            query += " ORDER BY party_name ";
        }

        if (field == 'prjct_id') {
            query += " ORDER BY `h`.`pname` ";
        }
        if (field == 'sbprjct_id') {
            query += " ORDER BY `i`.`spname` ";
        }
        if (field == 'org_id') {
            query += " ORDER BY `o`.`organisation` ";
        }
        if (field == 'order_no') {
            query += " ORDER BY `a`.`order_num` ";
        }
        if (field == 'fullname') {
            query += " ORDER BY `x`.`request_by` ";
        }
        if (field == 'request_dt') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'stts') {
            query += " ORDER BY `x`.`approve_status`";
        }
        if (field == 'stts_dtls') {
            query += " ORDER BY `x`.`id`";
        }
        //alert(query);
        query += sortby;
        $.ajax({
            url: "get_all_pmnt_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                pmnt_type: pmnt_type,
                pcount: pcount
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                console.log(obj)
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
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
</script>
<script>
    function downloadexcel() {
        var pgNm = "all_pmnt";
        var pmnt_type = $('#pmnt_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var request_no = $('#request_no').val().trim();
        var emp_code = $('#emp_code').val().trim();
        var request_for = $('#request_for').val();
        var party_name = $('#party_name').val().trim();
        var org_id = $('#org_id').val();
        var prjct_id = $('#prjct_id').val();
        var sbprjct_id = $('#sbprjct_id').val();
        var order_no = $('#order_no').val().trim();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val().trim();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND CAST(x.created_on AS date) = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND CAST(x.created_on AS date) = '" + tdt + "'";
        }
        if (request_no != '') {
            query += " AND TRIM(x.`request_no`) = '" + request_no + "' ";
        }
        if (emp_code != '') {
            query += " AND TRIM(x.`emp_code`) ='" + emp_code + "' ";
        }
        if (request_for != '') {
            query += " AND x.`request_for` ='" + request_for + "' ";
        }
        if (party_name != '') {
            query += " AND (";
            query += "s.`supplier_name` = '" + party_name + "' ";
            query += "OR v.`vendor_name` = '" + party_name + "' ";
            query += "OR t.`transport_name` = '" + party_name + "' ";
            query += "OR cr.`companynm` = '" + party_name + "' ";
            query += ")";
        }
        if (org_id != '') {
            query += " AND x.`org_id` ='" + org_id + "' ";
        }
        if (prjct_id != '') {
            query += " AND x.`prjct_id` ='" + prjct_id + "' ";
        }
        if (sbprjct_id != '') {
            query += " AND x.`sbprjct_id` ='" + sbprjct_id + "' ";
        }
        if (order_no != '') {
            query += " AND x.`order_no` ='" + order_no + "' ";
        }
        if (fullname != '') {
            query += " AND x.`request_by` = '" + fullname + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.`approve_status` = '0' OR x.`approve_status` = '2')";
            } else {
                query += " AND x.`approve_status` = '" + status + "'";
            }
        }

        if (altbsurch != '') {
            query += " AND (";
            query += "TRIM(x.`request_no`) LIKE '%" + altbsurch + "%' ";
            query += "OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' ";
            query += "OR TRIM(x.`emp_code`) LIKE '%" + altbsurch + "%' ";
            query += "OR x.`request_for` LIKE '%" + altbsurch + "%' ";
            query += "OR h.`pname` LIKE '%" + altbsurch + "%' ";
            query += "OR i.`spname` LIKE '%" + altbsurch + "%' ";
            query += "OR o.`organisation` LIKE '%" + altbsurch + "%' ";
            query += "OR c.`fullname` LIKE '%" + altbsurch + "%' ";
            query += "OR s.`supplier_name` LIKE '%" + altbsurch + "%' ";
            query += "OR v.`vendor_name` LIKE '%" + altbsurch + "%' ";
            query += "OR t.`transport_name` LIKE '%" + altbsurch + "%' ";
            query += "OR cr.`companynm` LIKE '%" + altbsurch + "%' ";
            query += "OR TRIM(a.`order_num`) LIKE '%" + altbsurch + "%' ";

            // Only add numeric filters if altbsurch is a number
            if (!isNaN(altbsurch)) {
                query += "OR x.`approve_status` = '" + altbsurch + "' ";
                query += "OR a.`payreq_amt` = '" + altbsurch + "' ";
            }

            query += ")";
        }

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            if (pmnt_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else if (pmnt_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'request_no') {
            query += " ORDER BY `x`.`request_no` ";
        }
        if (field == 'request_for') {
            query += " ORDER BY `x`.`request_for` ";
        }
        if (field == 'emp_code') {
            query += " ORDER BY `x`.`emp_code` ";
        }
        if (field == 'party_name') {
            query += " ORDER BY `x`.`reqst_prsn_id` ";
        }
        if (field == 'prjct_id') {
            query += " ORDER BY `h`.`pname` ";
        }
        if (field == 'sbprjct_id') {
            query += " ORDER BY `i`.`spname` ";
        }
        if (field == 'org_id') {
            query += " ORDER BY `o`.`organisation` ";
        }
        if (field == 'order_no') {
            query += " ORDER BY `a`.`order_num` ";
        }
        if (field == 'fullname') {
            query += " ORDER BY `x`.`request_by` ";
        }
        if (field == 'request_dt') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'stts') {
            query += " ORDER BY `x`.`approve_status`";
        }
        if (field == 'stts_dtls') {
            query += " ORDER BY `x`.`id`";
        }

        query += sortby;
        $.ajax({
            url: "all_reassigned_pmnt_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                pmnt_type: pmnt_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'all_reassigned_pmnt_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }

    function downloadexcel_all() {
        var pgNm = "all_pmnt";
        var pmnt_type = $('#pmnt_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var request_no = $('#request_no').val().trim();
        var emp_code = $('#emp_code').val().trim();
        var request_for = $('#request_for').val();
        var party_name = $('#party_name').val().trim();
        var org_id = $('#org_id').val();
        var prjct_id = $('#prjct_id').val();
        var sbprjct_id = $('#sbprjct_id').val();
        var order_no = $('#order_no').val().trim();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val().trim();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND CAST(x.created_on AS date) = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND CAST(x.created_on AS date) = '" + tdt + "'";
        }
        if (request_no != '') {
            query += " AND TRIM(x.`request_no`) = '" + request_no + "' ";
        }
        if (emp_code != '') {
            query += " AND TRIM(x.`emp_code`) ='" + emp_code + "' ";
        }
        if (request_for != '') {
            query += " AND x.`request_for` ='" + request_for + "' ";
        }
        if (party_name != '') {
            query += " AND (";
            query += "s.`supplier_name` = '" + party_name + "' ";
            query += "OR v.`vendor_name` = '" + party_name + "' ";
            query += "OR t.`transport_name` = '" + party_name + "' ";
            query += "OR cr.`companynm` = '" + party_name + "' ";
            query += ")";
        }
        if (org_id != '') {
            query += " AND x.`org_id` ='" + org_id + "' ";
        }
        if (prjct_id != '') {
            query += " AND x.`prjct_id` ='" + prjct_id + "' ";
        }
        if (sbprjct_id != '') {
            query += " AND x.`sbprjct_id` ='" + sbprjct_id + "' ";
        }
        if (order_no != '') {
            query += " AND x.`order_no` ='" + order_no + "' ";
        }
        if (fullname != '') {
            query += " AND x.`request_by` = '" + fullname + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.`approve_status` = '0' OR x.`approve_status` = '2')";
            } else {
                query += " AND x.`approve_status` = '" + status + "'";
            }
        }

        if (altbsurch != '') {
            query += " AND (";
            query += "TRIM(x.`request_no`) LIKE '%" + altbsurch + "%' ";
            query += "OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' ";
            query += "OR TRIM(x.`emp_code`) LIKE '%" + altbsurch + "%' ";
            query += "OR x.`request_for` LIKE '%" + altbsurch + "%' ";
            query += "OR h.`pname` LIKE '%" + altbsurch + "%' ";
            query += "OR i.`spname` LIKE '%" + altbsurch + "%' ";
            query += "OR o.`organisation` LIKE '%" + altbsurch + "%' ";
            query += "OR c.`fullname` LIKE '%" + altbsurch + "%' ";
            query += "OR s.`supplier_name` LIKE '%" + altbsurch + "%' ";
            query += "OR v.`vendor_name` LIKE '%" + altbsurch + "%' ";
            query += "OR t.`transport_name` LIKE '%" + altbsurch + "%' ";
            query += "OR cr.`companynm` LIKE '%" + altbsurch + "%' ";
            query += "OR TRIM(a.`order_num`) LIKE '%" + altbsurch + "%' ";

            // Only add numeric filters if altbsurch is a number
            if (!isNaN(altbsurch)) {
                query += "OR x.`approve_status` = '" + altbsurch + "' ";
                query += "OR a.`payreq_amt` = '" + altbsurch + "' ";
            }

            query += ")";
        }

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            if (pmnt_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else if (pmnt_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'request_no') {
            query += " ORDER BY `x`.`request_no` ";
        }
        if (field == 'request_for') {
            query += " ORDER BY `x`.`request_for` ";
        }
        if (field == 'emp_code') {
            query += " ORDER BY `x`.`emp_code` ";
        }
        if (field == 'party_name') {
            query += " ORDER BY `x`.`reqst_prsn_id` ";
        }
        if (field == 'prjct_id') {
            query += " ORDER BY `h`.`pname` ";
        }
        if (field == 'sbprjct_id') {
            query += " ORDER BY `i`.`spname` ";
        }
        if (field == 'org_id') {
            query += " ORDER BY `o`.`organisation` ";
        }
        if (field == 'order_no') {
            query += " ORDER BY `a`.`order_num` ";
        }
        if (field == 'fullname') {
            query += " ORDER BY `x`.`request_by` ";
        }
        if (field == 'request_dt') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'stts') {
            query += " ORDER BY `x`.`approve_status`";
        }
        if (field == 'stts_dtls') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "all_reassigned_pmnt_Allexcel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                pmnt_type: pmnt_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'all_reassigned_pmnt_Allexcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }

    function downloadpdf(empid) {
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var request_no = $('#request_no').val().trim();
        var emp_code = $('#emp_code').val().trim();
        var request_for = $('#request_for').val();
        var party_name = $('#party_name').val().trim();
        var org_id = $('#org_id').val();
        var prjct_id = $('#prjct_id').val();
        var sbprjct_id = $('#sbprjct_id').val();
        var order_no = $('#order_no').val().trim();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val().trim();

        var empid = empid;
        var tabvalue = '<?php echo $_GET['pmnt_type']; ?>';
        if (tabvalue == 'approve') {
            var tabid = 1;
        } else if (tabvalue == 'pending') {
            var tabid = 0;
        } else if (tabvalue == 'reject') {
            var tabid = 6;
        } else if (tabvalue == 'hold') {
            var tabid = 4;
        } else if (tabvalue == 'recheck') {
            var tabid = 3;
        } else {
            var tabid = 10;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/payment/payment_reassign/all_reassigned_pmnt_pdf_view.php?tabid=" + tabid + "&request_no=" + request_no + "&emp_code=" + emp_code + "&request_for=" + request_for + "&party_name=" + party_name + "&altbsurch=" + altbsurch + "&fdt=" + fdt + "&tdt=" + tdt + "&org_id=" + org_id + "&prjct_id=" + prjct_id + "&sbprjct_id=" + sbprjct_id + "&order_no=" + order_no + "&fullname=" + fullname + "&status=" + status + "&empid=" + empid);
    }
</script>