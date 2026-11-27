<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once '../../new_header.php' ?>
<?php require_once 'payfunction.php';?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<title>Check Payment Status</title>
<link href="<?php echo SITE_URL; ?>/basic/css/pending-actions.css" rel="stylesheet">

<script>
    function callme(dk) {
        $("#" + dk).removeClass('active');
    }
</script>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="p-approvals float-left">
                    <h3 class="fw-bolder">Payment Status</h3>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-pills parent-panel">
                    <?php
                    $condition = "payreq_status = '1' AND payment_status = '2' AND request_for != 'Rent'"; //finance count condition
                    $expensecondition = "is_approve_show = '1' AND payment_status = '2' "; // expense count condition
                    $fincount = getalltablecount($con, 'fin_all_pay_request', $condition);
                    $countid = getrenttableappcount($con);   // this is only for the rent payment request added extra sreedhar
                    $totcountfin = ($fincount + $countid);
                    $hrcountid = gethrtableappcount($con);   // hr section 
                    ?>
                    <li onclick="callme('finance-req')"><a class="fancy-button px-2 py-2" data-attr="EXPENSE" role="tab"><span>EXPENSE</span><span class="badge"><?php echo getalltablecount($con, 'exp_payment_request', $expensecondition); ?></span></a></li>
                    <li onclick="callme('expense-req')"><a class="fancy-button px-2 py-2" data-attr="FINANCE" role="tab"><span>FINANCE</span><span class="badge"><?php echo $totcountfin; ?></span></a></li>
                    <li onclick="callme('hr-req')"><a class="fancy-button px-2 py-2" data-attr="HR" role="tab"><span>HR</span><span class="badge"><?php echo $hrcountid; ?></span></a></li>
                </ul>
            </div>
            <!-- Main heading menu hear end -->
            <input type="hidden" id="hidenpageiname" value=""> <!--- Do not delete this --->
            <div class="panel-body p-0" id="body_details">
                <div class="child-panel d-none" data-value="EXPENSE">
                    <div class="tender-sec">
                        <div class="col-lg-12 col-md-12">
                            <div class="ten-vertical">
                                <ul class="nav nav-pills">
                                    <li onclick="fetch_aprvexpreq('1','1','aprexpreq')"><a href="#" class="btn-vertical" data-target="#expense-req" data-toggle="pill" role="tab"><span>Expense Request</span><span class="badge"><?php echo getalltablecount($con, 'exp_payment_request', $expensecondition); ?></span></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="tab-content p-0">
                            <div class="tab-pane fade" id="expense-req" role="tabpanel">
                                <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12 m-1">
                                    <div class="num_rows">
                                        <select class="form-control select2" name="state" id="maxRows" onChange="fetch_aprvexpreq('1','1','aprexpreq')">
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
                                        <table class="table table-striped table-bordered" id="exppay" style="overflow-x:auto;">
                                            <thead style="background-color: #dcf0ff; position: sticky; top: 0; z-index: 1;">
                                                <tr>
                                                    <th class="text-center" id="sln">Sl No#</th>
                                                    <th class="text-center" id="reqno">Request No</th>
                                                    <th class="text-center" id="reqby">Request By</th>
                                                    <th class="text-center" id="">Request for</th>
                                                    <th class="text-center" id="totam">Total Amount</th>
                                                    <th class="text-center" id="purp">Purpose</th>
                                                    <th class="text-center" id="reqd">Request Date</th>
                                                    <th class="text-center" id="">Transaction Date</th>
                                                    <th class="text-center" id="">Transaction Num</th>
                                                    <th class="text-center" id="">Payment From (Demant Account) </th>
                                                    <th class="text-center" id="">Beneficiary Account</th>
                                                    <th class="text-center" id="">Beneficiary Code</th>
                                                    <th class="text-center" id="">Payment Mode</th>
                                                    <th class="text-center" id="">Payment Status</th>
                                                    <th class="text-center" id="">Status Code</th>
                                                    <th class="text-center" id="">Status Description</th>
                                                    <th class="text-center">Operations</th>
                                                </tr>
                                            </thead>
                                            <?php

                                            $query = "SELECT x.`id` as mainid,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,x.`amt_range_id`,x.`nxt_aprvl_stage`,  a.`fullname`,b.`pname`,x.`payment_status` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id`  AND x.`status`='1' AND x.`is_approve_show` = '1' AND x.`payment_status` = '2' ORDER BY x.id DESC";
                                            ?>
                                            <tbody id="apvdk">

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-lg-12 mt-1" id="rows_count"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- eXPENSE Section End Hear -->

                <div class="child-panel d-none" data-value="FINANCE">
                    <div class="tender-sec">
                        <div class="col-lg-12 col-md-12">
                            <div class="ten-vertical">
                                <ul class="nav nav-pills">
                                    <li onclick="fetch_aprvFin('1','1','apvsup')"><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-req" role="tab"><span>Supplier Request</span><span class="badge"><?php echo getalltablecount($con, 'fin_all_pay_request', "payreq_status = '1' AND payment_status = '2' AND request_for = 'Supplier'"); ?></span></a></li>

                                    <li onclick="fetch_aprvFin('1','1','apvvend')"><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-req" role="tab"><span>Vendor Request</span><span class="badge"><?php echo getalltablecount($con, 'fin_all_pay_request', "payreq_status = '1' AND payment_status = '2' AND request_for = 'Vendor'"); ?></span></a></li>

                                    <li onclick="fetch_aprvFin('1','1','apvtrans')"><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-req" role="tab"><span>Transport Request</span><span class="badge"><?php echo getalltablecount($con, 'fin_all_pay_request', "payreq_status = '1' AND payment_status = '2' AND request_for = 'Transporter'"); ?></span></a></li>

                                    <li onclick="fetch_aprvFin('1','1','apvothr')"><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-req" role="tab"><span>Other Request</span><span class="badge"><?php echo getalltablecount($con, 'fin_all_pay_request', "payreq_status = '1' AND payment_status = '2' AND request_for = 'Others'"); ?></span></a></li>

                                    <li onclick="fetch_aprvFin('1','1','apvren')"><a href="#" class="btn-vertical" data-toggle="pill" data-target="#finance-req" role="tab"><span>Rent Request</span><span class="badge"><?php echo $countid; ?></span></a></li>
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
                                        <select class="form-control select2" name="state" id="maxRowsFin" onChange="fetch_aprvFin('1','1','')">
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
                                        <table class="table table-striped table-bordered finpay" id="finpay" style="overflow-x:auto;">
                                            <thead style="background-color: #dcf0ff; position: sticky; top: 0; z-index: 1;">
                                                <tr>
                                                    <th>Sl No</th>
                                                    <th>Request No</th>
                                                    <th>Request By</th>
                                                    <th>Project Name</th>
                                                    <th>Creditor Name</th>
                                                    <th>Request Date</th>
                                                    <th>Total Amount</th>
                                                    <th>Transaction Date</th>
                                                    <th>Transaction Number</th>
                                                    <th>Payment From</th>
                                                    <th>Payment Mode</th>
                                                    <th>Payment Status</th>
                                                    <th>Status Code</th>
                                                    <th>Status Description</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody id="apvfintbody">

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
                                    <li onclick="fetch_aprvhrreq('1','1','apvhrreq')"><a href="#" class="btn-vertical" data-target="#hr-req" data-toggle="pill" role="tab"><span>HR Request</span><span class="badge"><?php echo $hrcountid; ?></span></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="tab-content p-0">
                            <div class="tab-pane fade" id="hr-req" role="tabpanel">
                                <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12 m-1">
                                    <div class="num_rows">
                                        <select class="form-control select2" name="state" id="maxRowsHr" onChange="fetch_aprvhrreq('1','1','apvhrreq')">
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
                                                <!--<tr> -->
                                                <!--    <th>#</th>-->
                                                <!--    <th>Date</th>-->
                                                <!--    <th>Year</th>-->
                                                <!--    <th>Month</th>-->
                                                <!--    <th>Organisation</th>-->
                                                <!--    <th>Location</th>-->
                                                <!--    <th>Department</th>-->
                                                <!--    <th>No. of Employee</th>-->
                                                <!--    <th>Gross Salary</th> -->
                                                <!--    <th>EPF</th> -->
                                                <!--    <th>ESI</th>-->
                                                <!--    <th>Deduction</th> -->
                                                <!--    <th>Net</th>-->
                                                <!--    <th>Operations</th> -->
                                                <!--</tr> -->
                                                <tr>
                                                    <th>Sl No</th>
                                                    <th>Request No</th>
                                                    <th>Total Amount</th>
                                                    <th>Beneficaiary Name</th>
                                                    <th>Beneficaiary Account </th>
                                                    <th>Beneficaiary Ifsc</th>
                                                    <th>Transaction Date</th>
                                                    <th>Transaction Number</th>
                                                    <th>Payment From</th>
                                                    <th>Payment Mode</th>
                                                    <th>Payment Status</th>
                                                    <th>Status Code</th>
                                                    <th>Status Description</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>
                                            <?php
                                            $hrquery = "SELECT z.* FROM  `hr_employee_salary_report` z WHERE z.`payment_status` = '2' ORDER BY ID DESC";
                                            ?>
                                            <tbody id="apvhrreq">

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

            </div>
            <!-- Panel body end hear -->
        </div>
    </section>

    <div class="modal fade" id="payment_request_details" tabindex="-1" role="dialog">
        <div class="modal-dialog" style="width: 50%;"> <!-- Set the width as per your requirement -->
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
    <div class="modal fade" id="paymentopenmodal" tabindex="-1" role="dialog">
        <div class="modal-dialog">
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

    <div class="modal fade" id="paymentalertmodal" tabindex="-1" role="dialog">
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
    <div class="modal fade" id="confirmationModal" role="dialog">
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
    <!-- Modal End -->

</div>
</div>

<?php 
require_once('../../new_footer.php');
include('payment_ajax.php'); ?>

