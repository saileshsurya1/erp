<?php 
    require_once('../../../auth.php'); 
    require_once('../../../config.php'); 
    require_once ('../../../new_header.php');
    require_once ('payfunction.php'); 

    $sessionid = $_SESSION['ERP_SESS_ID'];
?>
<!-- <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script> -->
<title>Pending for Batch Payment</title>
<link href="<?php echo SITE_URL; ?>/basic/css/pending-actions.css" rel="stylesheet">
<script>
    function callme(dk) {
        $("#" + dk).removeClass('active');
    }
</script>
<!-- <style>
    table#finpay th { 
        text-align: center
    }
    td.highlighted {
        color: blue;
        font-weight: 800;
    }
</style>  -->
<style>
    .table-responsive1 {
        overflow: scroll;
        height: 15em;
    }
    .table-responsive1 th {
        position: sticky;
        top: 0;
        white-space: nowrap;
    }
    .table-responsive {
        overflow: scroll;
        height: 40em;
    }
    .table-responsive th {
        position: sticky;
        top: 0;
        white-space: nowrap;
    }
    thead tr th {
        /* background-color:#a2fc8b; */
        background-color:#dcf0ff;
        padding: 10px 40px;
        z-index: 10;
    }
    .table-responsive td, .table-responsive th {      
        white-space: nowrap;
    }
    .table-responsive tfoot td {
        position: sticky;
        bottom: 0;
        white-space: nowrap;
        background: #d43f3a;
        font-weight: 600;
        color: #fff;
    }
    td.highlighted {
        color: blue;
        font-weight: 800;
    }
    .modal-body {
        overflow-y: auto;
    }
    .modal-content {
        max-height: 100%;
        overflow: hidden;
    }

</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="p-approvals float-left">
                    <h3 class="fw-bolder">Batch Payment Pending</h3>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <?php
                    // Database Connection Check
                    if (!$con) {
                        die("Database connection failed.");
                    }
                    // Define payment requests with query details
                    $requests = [
                        'sup' => ['label' => 'Supplier Request', 'query' => "SELECT COUNT(x.id) AS count FROM fin_payment_request x JOIN fin_all_pay_request z ON x.id = z.pay_request_id WHERE z.status = '1' AND z.payreq_status = '1' AND z.payment_status = '0' AND z.bank_payment_sts = '0' AND z.request_for = 'Supplier' AND z.payreq_dt >= '2025-01-01' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num)"],
                        //'supTra' => ['label' => 'Supplier Transport', 'query' => "SELECT COUNT(x.id) AS count FROM fin_payment_request x JOIN fin_all_pay_request z ON x.id = z.pay_request_id WHERE z.status = '1' AND z.payreq_status = '1' AND z.payment_status = '2' AND z.request_for = 'Supplier' AND z.payreq_dt >= '2025-01-01' AND z.pay_request_id IN ('17290','17291','17279') AND  EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num)"],
                        'vend' => ['label' => 'Vendor Request', 'query' => "SELECT COUNT(x.id) AS count FROM fin_payment_request x JOIN fin_all_pay_request z ON x.id = z.pay_request_id WHERE z.status = '1' AND z.payreq_status = '1' AND z.payment_status = '0' AND z.bank_payment_sts = '0' AND z.request_for = 'Vendor' AND z.payreq_dt >= '2025-01-01' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num)"],
                        'trans' => ['label' => 'Transport Request', 'query' => "SELECT COUNT(x.id) AS count FROM fin_all_pay_request x WHERE x.status = '1' AND x.payreq_status = '1' AND x.payment_status = '0' AND x.bank_payment_sts = '0' AND x.payreq_dt >= '2025-02-01' AND x.request_for = 'Transporter' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = x.pr_num)"],
                        'ren' => ['label' => 'Rent Request', 'query' => "SELECT COUNT(*) AS count FROM fin_payment_request_rent_details u LEFT JOIN fin_payment_request_rent t ON t.id = u.last_rnt_req_id LEFT JOIN fin_all_pay_request z ON t.payreq_id = z.pay_request_id WHERE u.payment_status = '0' AND z.payreq_status = '1' AND u.rnt_bank_payment_sts = '0' AND z.payreq_dt > '2025-01-01' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rnt_rqst_num)"],
                        'othr' => ['label' => 'Other Urgent Payment Request', 'query' => "SELECT COUNT(z.id) AS count FROM fin_all_pay_request z WHERE z.status = '1' AND z.payreq_status = '1' AND z.payment_status = '0' AND z.bank_payment_sts = '0' AND z.request_for = 'Others' AND z.payreq_dt >= '2025-01-01' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num)"],
                        'optr' => ['label' => 'Operator Request', 'query' => "SELECT COUNT(*) AS count FROM `prj_optr_payrqst` u LEFT JOIN `fin_payment_request` t ON t.`id` = u.`pay_request_id` LEFT JOIN `fin_all_pay_request` z ON t.`id` = z.`pay_request_id` WHERE u.payment_status = '0' AND z.payreq_status = '1' AND u.opr_bank_payment_sts = '0' AND z.payreq_dt > '2025-12-08' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rqstno) OR u.rqstno IN ('OP/PR3871','OP/PR4413','OP/PR4223','OP/PR4229','OP/PR4075','OP/PR4095')"]
                        //'optr' => ['label' => 'Operator Request', 'query' => "SELECT COUNT(*) AS count FROM `prj_optr_payrqst` u LEFT JOIN `fin_payment_request` t ON t.`id` = u.`pay_request_id` LEFT JOIN `fin_all_pay_request` z ON t.`id` = z.`pay_request_id` WHERE u.payment_status = '0' AND z.payreq_status = '1' AND u.opr_bank_payment_sts = '0' AND z.payreq_dt > '2025-08-08' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = u.rqstno)"]
                    ];

                    // Execute queries and store counts
                    foreach ($requests as $key => &$data) {
                        $result = mysqli_fetch_object(mysqli_query($con, $data['query']));
                        $data['count'] = $result->count ?? 0;
                    }

                    // Compute total finance count
                    $totcountfin = array_sum(array_column($requests, 'count'));

                    // HR Salary Processing Count
                    // $year = '2025';
                    // $month = date('m', strtotime('last month'));
                    // $currMonth = "$year-$month";
                    $year = date('Y');
                    $month = date('m') - 1;
                    if ($month == 0) {
                        $month = 12;
                        $year -= 1;
                    }
                    $currMonth = sprintf('%04d-%02d', $year, $month);
                    $hrQuery = "SELECT COUNT(id) AS hrcount FROM hr_employee_salary_processing WHERE month = '$currMonth' AND status = '1' AND f_appr = '3'";
                    $hrResult = mysqli_fetch_object(mysqli_query($con, $hrQuery));
                    $hrcountid = $hrResult->hrcount ?? 0;

                    // Expense Payment Request Count
                    $expenseQuery = "SELECT COUNT(x.id) AS excount FROM exp_payment_request x WHERE x.status = '1' AND x.is_approve_show = '1' AND x.payment_status = '0' AND x.bank_payment_sts = '0' AND x.req_time >= '2025-02-01' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = x.req_no)";
                    $expenseResult = mysqli_fetch_object(mysqli_query($con, $expenseQuery));
                    $excountid = $expenseResult->excount ?? 0;
                ?>
                <ul class="nav nav-pills parent-panel">
                    <li onclick="callme('expense-req')">
                        <a class="fancy-button px-2 py-2" data-attr="EXPENSE" role="tab">
                            <span>EXPENSE</span><span class="badge"><?php echo $excountid; ?></span>
                        </a>
                    </li>
                    <!-- <li onclick="callme('finance-req')">
                        <a class="fancy-button px-2 py-2" data-attr="FINANCE" role="tab">
                            <span>FINANCE</span><span class="badge"><?php echo $totcountfin; ?></span>
                        </a>
                    </li>
                     <li onclick="callme('hr-req')">
                        <a class="fancy-button px-2 py-2" data-attr="HR" role="tab">
                            <span>HR</span><span class="badge"><?php echo $hrcountid; ?></span>
                        </a>
                    </li> --> 
                </ul>
            </div>
            </div>
            <!-- Main heading menu hear end -->
            <input type="hidden" id="hidenpageiname" value=""> <!--- Do not delete this --->
            <div class="panel-body p-0" id="body_details">
                <div class="child-panel d-none" data-value="EXPENSE">
                    <div class="tender-sec">
                        <div class="col-lg-12 col-md-12">
                            <div class="ten-vertical">
                                <ul class="nav nav-pills">
                                    <li onclick="fetch_bodyexpreq('1','1','expreq')"><a href="#" class="btn-vertical" data-target="#expense-req" data-toggle="pill" role="tab"><span>Expense Request</span><span class="badge"><?php echo $excountid; ?></span></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="tab-content p-0">
                            <div class="tab-pane fade" id="expense-req" role="tabpanel">   
                                <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12 m-1">
                                    <div class="num_rows">
                                        <select class="form-control select2" name="state" id="maxRows" onChange="fetch_bodyexpreq('1','1','expreq')">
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
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 m-1">
                                    <div class="num_rows">
                                        <select name="organisation" id="organisation" class="form-control select2" onChange="fetch_bodyexpreq('1','1','')">
                                            <option value="">Select Organisation</option>
                                            <?php $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 m-1">
                                    <div class="num_rows">
                                        <select name="req_number" id="req_number" class="form-control select2" onChange="fetch_bodyexpreq('1','1','')">
                                            <option value="">Select Request Number</option>
                                            <?php $fetchemp = mysqli_query($con, "SELECT id, req_no FROM `exp_payment_request` x WHERE x.`is_approve_show` = '1' AND x.`payment_status` = '0' AND bank_payment_sts = '0' AND x.`req_time` >= '2025-02-01' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` f WHERE f.`preqnum` = x.`req_no`)");
                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                <option value="<?php echo $fetchemprs->req_no; ?>"><?php echo $fetchemprs->req_no; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 m-1">
                                    <div class="num_rows">
                                        <select name="req_to" id="req_to" class="form-control select2" onChange="fetch_bodyexpreq('1','1','')">
                                            <option value="">Select Request To</option>
                                            <?php $fetchemp = mysqli_query($con, "SELECT id, fullname FROM `mstr_emp` where status = '1'");
                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 m-1">
                                    <div class="num_rows">
                                        <select name="req_amount" id="req_amount" class="form-control select2" onChange="fetch_bodyexpreq('1','1','')">
                                            <option value="">Select Request Amount</option>
                                            <?php $fetchemp = mysqli_query($con, "SELECT id, total_amount FROM `exp_payment_request` x WHERE x.`is_approve_show` = '1' AND x.`payment_status` = '0' AND bank_payment_sts = '0' AND x.`req_time` >= '2025-02-01' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` f WHERE f.`preqnum` = x.`req_no`)");
                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                <option value="<?php echo $fetchemprs->total_amount; ?>"><?php echo $fetchemprs->total_amount; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 m-1" style="margin-bottom: 10px;">
                                    <button class="btn btn-success btn-sm" onclick="downdExcl_bodyexpreq('expreq_list')">
                                        <i class="fa fa-download"></i> Excel
                                    </button>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                    <div class="table-responsive" style="max-height:570px;">
                                        <table class="table table-striped table-bordered" id="exppay" style="overflow-x:auto;">
                                            <thead style="background-color: #dcf0ff; position: sticky; top: 0; z-index: 1;">
                                                <tr>
                                                    <th class="text-center" id="selall">
                                                        <!-- <input type="checkbox" id="selectAllExpReq" onclick="toggleSelectAllExpReq(this)"> -->
                                                        <input type="checkbox" id="selectAllExpReq" onclick="toggleSelectAllExpReq(this)">
                                                    </th>
                                                    <th class="text-center" id="sln">Sl No.</th>
                                                    <th class="text-center" id="orgname">Organisation Name</th>
                                                    <th class="text-center" id="reqno">Request No</th>
                                                    <th class="text-center" id="reqd">Request Date</th>
                                                    <th class="text-center" id="reqby">Request By</th>
                                                    <th class="text-center" id="">Request To</th>
                                                    <th class="text-center" id="purp">Purpose</th>
                                                    <th class="text-center" id="totam">Total Amount</th>
                                                    <th class="text-center" id="">Beneficiary Account</th>
                                                    <th class="text-center" id="">Beneficiary Name</th>
                                                    <th class="text-center" id="">Beneficiary Bank</th>
                                                    <th class="text-center" id="">Bank Branch</th>
                                                    <th class="text-center" id="">Ifsc Code</th>
                                                    <th class="text-center" id="">Beneficiary Sub Type</th>
                                                    <th class="text-center" id="">Beneficiary Code</th>
                                                    <th class="text-center" id="">Operations</th>
                                                </tr>
                                            </thead>
                                            <?php
                                            $query = "SELECT x.`id` as mainid,x.`req_by`,x.`prj_org_id`,x.`req_for` as beneficiary,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.`amt_range_id`,x.`nxt_aprvl_stage`,  a.`fullname`,b.`pname`,x.`payment_status` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b WHERE x.`req_for`=a.`id` AND x.`project_id`=b.`id`  AND x.`status`='1' AND x.`is_approve_show` = '1' AND x.`payment_status` = '0' AND bank_payment_sts = '0' AND x.`req_time` >= '2025-02-01' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` f WHERE f.`preqnum` = x.`req_no`)";
                                            ?>
                                            <tbody id="dk">

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1" id="rows_count"></div>
                                <div class="float-right mt-2">
                                    <input type="hidden" id="expns_selected_ids" name="expns_selected_ids">
                                    <input type="hidden" id="expns_org_id" name="expns_org_id" value="">
                                    <input type="hidden" id="expns_reqfor" name="expns_reqfor" value="">
                                    <input type="hidden" id="expns_req_no" name="expns_req_no" value="">
                                    <!-- <a class="btn btn-primary mr-1" href="#" onclick="if (validateAndPrepareExpReqPayment()) { paymentDetailsfunction(); } return false;">Process For Payment</a> -->
                                    <a class="btn btn-primary mr-1" href="#" onclick="validateAndPrepareExpReqPayment(); return false;"> Process For Payment </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- EXPENSE Section End Hear -->
                 <div class="child-panel d-none" data-value="FINANCE">
                    <div class="tender-sec">
                        <div class="col-lg-12 col-md-12">
                            <div class="ten-vertical">
                            <ul class="nav nav-pills">
                                <?php foreach ($requests as $key => &$data) { ?>
                                    <!--<li onclick="fetch_bodyFin('1','1','<?php //echo $key; ?>')">-->
                                    <!--    <a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-req" role="tab">-->
                                    <!--        <span><?php //echo $data['label']; ?></span>-->
                                    <!--        <span class="badge"><?php //echo $data['count']; ?></span>-->
                                    <!--    </a>-->
                                    <!--</li>-->
                                    <li onclick="fetch_bodyFin('1','1','<?php echo $key; ?>')">
                                        <a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-req" role="tab" style="<?php if($key == 'supTra') echo 'background:brown !important' ; ?>;">
                                            <span><?php echo $data['label']; ?></span>
                                            <span class="badge"><?php echo $data['count']; ?></span>
                                        </a>
                                    </li>
                                <?php }; ?>
                            </ul>
                            </div>
                        </div>
                    </div>
                    <!-- table hear -->
                    <div>
                        <div class="tab-content p-0">
                            <div class="tab-pane fade" id="finance-req" role="tabpanel">
                                <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12 m-1">
                                <div class="num_rows">
                                    <select class="form-control select2" name="state" id="maxRowsFin" onChange="fetch_bodyFin('1','1','')">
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
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 m-1">
                                <div class="num_rows">
                                    <select name="organisation_fin" id="organisation_fin" class="form-control select2" onChange="fetch_bodyFin('1','1','')">
                                        <option value="">Select Organisation</option>
                                        <?php $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 m-1">
                                <div class="num_rows">
                                    <select name="req_no_fin" id="req_no_fin" class="form-control select2" onChange="fetch_bodyFin('1','1','')">
                                        <option value="">Select Request No.</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 m-1">
                                <div class="num_rows">
                                    <select name="req_amount_fin" id="req_amount_fin" class="form-control select2" onChange="fetch_bodyFin('1','1','')">
                                        <option value="">Select Request Amount</option>
                                       
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-1 col-0">                                
                                <button class="btn btn-success btn-sm" onclick="downdExcl_bodyFin()">
                                    <i class="fa fa-download"></i> Excel
                                </button>
                            </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                    <div class="table-responsive" style="max-height:570px;">
                                        <table class="table table-striped table-bordered finpay" id="finpay" style="overflow-x:auto;">
                                            <thead style="background-color: #dcf0ff;">
                                                <tr>
                                                    <th>Sl No</th>
                                                    <th class="text-center" id="orgname">Organisation Name</th>
                                                    <th>Request No</th>
                                                    <th>Request Date</th>
                                                    <th>Request By</th>
                                                    <th>Request To</th>
                                                    <th>Project Name</th>
                                                    <th>Total Amount</th>
                                                    <th>Beneficiary Account</th>
                                                    <th>Beneficiary Name</th>
                                                    <th>Beneficiary Bank</th>
                                                    <th>Bank Branch</th>
                                                    <th>Ifsc Code</th>
                                                    <th>Beneficiary Sub Type</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody id="fintbody">

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1" id="rows_countfin"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Finance Section End hEAR -->
                <div class="child-panel d-none" data-value="HR">
                    <div class="tender-sec">
                        <div class="col-lg-12 col-md-12">
                            <div class="ten-vertical">
                                <ul class="nav nav-pills">
                                    <li onclick="fetch_bodyhrreq('1','1','hrreq')"><a href="#" class="btn-vertical" data-target="#hr-req" data-toggle="pill" role="tab"><span>HR Request</span><span class="badge"><?php echo $hrcountid; ?></span></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="tab-content p-0">
                            <div class="tab-pane fade" id="hr-req" role="tabpanel">
                                <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12 m-1">
                                    <div class="num_rows">
                                        <select class="form-control select2" name="state" id="maxRowsHr" onChange="fetch_bodyhrreq('1','1','hrreq')">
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
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                    <div class="table-responsive" style="max-height:570px;">
                                        <table class="table table-striped table-bordered" id="hrpay" style="overflow-x:auto;">
                                            <thead style="background-color: #dcf0ff; position: sticky; top: 0; z-index: 1;">
                                                <tr> 
                                                    <th>#</th>
                                                    <th>Date</th>
                                                    <th>Year</th>
                                                    <th>Month</th>
                                                    <th>Organisation</th>
                                                    <th>Location</th>
                                                    <th>Department</th>
                                                    <th>No. of Employee</th>
                                                    <th>Gross Salary</th> 
                                                    <th>EPF</th> 
                                                    <th>ESI</th>
                                                    <th>Deduction</th> 
                                                    <th>Net</th>
                                                    <th>Operations</th> 
                                                </tr> 
                                            </thead>
                                            <?php
                                            $hrquery = "SELECT z.* FROM  `hr_employee_salary_processing` z WHERE  z.`f_appr` = '3' AND z.`month`= '".$currMonth."' AND z.`status` = '1'";
                                            //$hrquery = "SELECT z.* FROM  `hr_employee_salary_processing` z WHERE  z.`f_appr` = '3' AND z.`month`= '2025-11' AND z.`status` = '1' AND id = '504'";
                                            ?>
                                            <tbody id="hrreq">

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-lg-12 mt-1" id="hr_count"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- hr SECTION END HEAR -->
                 <div class="child-panel d-none" data-value="OPERATOR">
                    <div class="tender-sec">
                        <div class="col-lg-12 col-md-12">
                            <div class="ten-vertical">
                                <ul class="nav nav-pills">
                                    <li onclick="fetch_bodyoperator('1','1','operatorreq')"><a href="#" class="btn-vertical" data-target="#hr-req" data-toggle="pill" role="tab"><span>OPERATOR REQUEST</span><span class="badge"><?php echo $hrcountid; ?></span></a></li>
                                </ul>                                   
                            </div>
                        </div>
                    </div>
                    <!-- table hear -->
                </div>
                <!-- operator end here -->
            </div>
            <!-- Panel body end hear -->
        </div>
    </section>
    <!-- Modal Start -->
    <div class="modal fade bd-example-modal-lg" id="payment_request_details" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Payment Details</h4>
                </div>
                <div class="modal-body payment_details_body">
                    <div class="loader">
                        Please wait, Your request is processing.....
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- <div class="modal fade" id="paymentopenmodal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog"> -->
    <div class="modal fade bd-example-modal-lg" id="paymentopenmodal" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Payment Details</h4>
                </div>
                <div class="modal-body paymentmodal-body">
                    <div class="loader">
                        Your request is processing.....please wait
                    </div>
                </div>
                <div class="modal-footer">
                    <!-- <button type="button" class="btn btn-default" data-dismiss="modal">x</button> -->
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <div class="modal fade" id="paymentalertmodal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="bg-info modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title  text-center">Payment Alert</h4>
                </div>
                <div class="modal-body">
                    <p class="fw-bolder"> Please add Beneficiary details.</p>
                </div>
                <div class="modal-footer">
                </div>
            </div>
        </div>
    </div>
    <!-- confirmation modal -->
    <div class="modal fade" id="confirmationModal" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="bg-info modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title text-center">confirmation</h4>
                </div>
                <div class="modal-body confirmationModal-body">
                    <div class="loader">
                        Your request is processing.....please wait
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- confirmation modal end -->
    <!-- Reject modal end -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">        
                <div class="modal-header">
                    <h5 class="modal-title">Reject Request</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" id="rejct_modlBody">
                    
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Reject modal end -->
    <!-- Modal End -->
</div>
<?php 
    require_once('../../../new_footer.php');
    include('payment_ajax.php');
?>