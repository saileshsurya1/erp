<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
require_once '../../new_header.php';
//======================================================================================
# Module Name: Finance Module
# Page Name: ALL paymnet request. 
# About Page: This page is used for All payment request listing.
# Creation By: Gayatri Gochhayat
# Linked Page(s): mngpayrequest.php
# Database Tables: 
//======================================================================================

$tabtype = $_GET['tab_type'];
if ($tabtype == '') {
    $condition = '';
} else if ($tabtype == 'apprv') {
    $condition = ' AND `payreq_status` ="1" ';
} else if ($tabtype == 'reject') {
    $condition = ' AND `payreq_status` ="6" ';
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

    #mypayreqtablid th.sorting:after,
    #mypayreqtablid th.sorting.asc:after,
    #mypayreqtablid th.sorting.desc:after {
        float: none;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
        margin-left: 0.5em;
    }

    #mypayreqtablid th.sorting:after {
        content: "\f0dc";
    }

    #mypayreqtablid th.sorting.asc:after {
        content: "\f0de";

    }

    #mypayreqtablid th.sorting.desc:after {
        content: "\f0dd";

    }

    #mypayreqtablid th.actv,
    #mypayreqtablid td.actv {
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


    .roller::-webkit-scrollbar-track {
        background: #d3c9c9;
    }

    .roller::-webkit-scrollbar-thumb {
        background: #bbb;

    }

    .roller::-webkit-scrollbar {
        width: 5px;
    }
</style>
<?php $ttype = $_GET['tab_type']; ?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <!-- Body Starts Here -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                            <?php
                            if (!isset($_GET['tab_type'])) {
                                $bgc = '#007BFF; color:black';
                                $ava = 'active';
                            } else {
                                $bgc = 'white';
                                $ava = '';
                            }
                            if (isset($ttype) && $ttype == "apprv") {
                                $bgap = '#007BFF; color:black';
                                $avap = 'active';
                            } else {
                                $bgap = 'white';
                                $avap = '';
                            }
                            if (isset($ttype) && $ttype == "reject") {
                                $bgr = '#007BFF; color:black';
                                $avr = 'active';
                            } else {
                                $bgr = 'white';
                                $avr = '';
                            }
                            if (isset($ttype) && $ttype == "overseas") {
                                $avo = 'active';
                            } else {
                                $avo = '';
                            }
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $ava ?>"><a href="mngmypayreq.php" class="btn btn-md <?php echo $ava ?>">All Request</a></li>
                                <li class="<?php echo $avap ?>"><a href="mngmypayreq.php?tab_type=apprv" class="btn btn-md <?php echo $avap ?>">Approved</a></li>
                                <li class="<?php echo $avr; ?>"><a href="mngmypayreq.php?tab_type=reject" class="btn btn-md <?php echo $avr; ?>">Reject</a></li>
                                <li class="<?php echo $avo ?>"><a href="mngmypayreq.php?tab_type=overseas" class="btn btn-md <?php echo $avo ?>">Overseas</a></li><!-- Santosh 15-07-2026-->
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">My Payment Request</h5>
                            <!-- <marquee><p class="mb-0 text-danger">All Payment Request</p></marquee> -->

                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="text-align: right;">
                            <a href="<?php echo SITE_URL; ?>/basic/finance/payment/addpayrequest.php" class="btn btn-primary btn-xs fw-bolder">ADD PAYMENT REQUEST</a>
                            <a href="<?php echo SITE_URL; ?>/basic/finance/payment/addpayrequest_urgent.php" class="btn btn-primary btn-xs fw-bolder">Urgent PAYMENT REQUEST</a>
                            <!-- <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a> -->
                        </div>

                    </div>
                    <div class="panel-heading clearfix">
                        <div class="form-row">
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

                                        <?php $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE status = '1'");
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
                                        <?php $fetchdept = mysqli_query($con, "SELECT id,pr_num,is_multiple_prnum  FROM `fin_all_pay_request` WHERE status='1' $condition   ORDER BY `id` DESC");
                                        while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                            if ($fetchdeptrs->is_multiple_prnum == 0) {
                                                $pr_num = $fetchdeptrs->pr_num;
                                                $id = $fetchdeptrs->id;
                                            } else {
                                                $prnums = explode('#', $fetchdeptrs->pr_num);
                                                $pr_num =  $prnums[0] . ' - ' . end($prnums);
                                            }
                                        ?>
                                            <option value="<?php echo $id; ?>"><?php echo $pr_num; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1 ">
                                    <select name="r_amount" id="r_amount" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Request Amount</option>
                                        <?php $fetchdept = mysqli_query($con, "SELECT DISTINCT payreq_amt FROM `fin_all_pay_request`  WHERE status='1' $condition   ORDER BY `id` DESC");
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
                                    <select name="status" id="status" class="form-control" <?php if (isset($_GET['tab_type'])) {
                                                                                                echo 'disabled';
                                                                                            } ?> onChange="load_data('', 0)">
                                        <option value="">All Status</option>
                                        <option value="0">Pending</option>
                                        <option value="1" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'apprv') {
                                                                echo 'selected';
                                                            } ?>>Approved</option>
                                        <option value="6" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'reject') {
                                                                echo 'selected';
                                                            } ?>>Reject</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select class="form-control select2" name="payreqfor" id="payreqfor" onChange="load_data('', 0)">
                                        <option value="">Payment Request For</option>
                                        <option value="Supplier">Supplier</option>
                                        <option value="Vendor">Vendor</option>
                                        <option value="oldTransporter">OLDTransporter</option>
                                        <option value="Transporter">Transporter</option>
                                        <option value="GST">GST</option>
                                        <option value="Withdraw">Withdraw</option>
                                        <option value="Collection">Collection</option>
                                        <option value="Rent">Rent</option>
                                        <option value="Others">Others</option>
                                        <option value="Operator">Operator</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" id="creditor">
                                <!-- onload this is required do not remove this div-->
                            </div>
                            <div class="col-lg-1 col-md-2 col-sm-4 col-xs-12 mt-1">
                                <div class="num_rows">
                                    <select class="form-control" name="state" id="maxRows" onChange="load_data()">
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
                            <div class="col-lg-1 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                <div class="text-center">
                                    <input type="button" value="Clear" class="btn btn-success form-control" onclick="clearForm()">
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-4 col-sm-4 col-xs-4">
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
                            <div class="col-lg-1 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                <div class="list_icon text-right mr-1">
                                    <input type="hidden" name="session_id" id="session_id" value=<?php echo $_SESSION['ERP_SESS_ID']; ?>>
                                    <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="panel-body p-1">
                        <div class="table-responsive roller" style="max-height:539px;">
                            <table class="table table-striped table-bordered table-hover w-100" id='mypayreqtablid' style="overflow-x:auto;">
                                <thead style="background-color: antiquewhite;position: sticky; top: 0; z-index: 1;">
                                    <tr>
                                        <th>#</th>
                                        <th id="Organisation" class="text-center">Organisation Name </th>
                                        <th id="Request" class="text-center">Request For</th>
                                        <th id="rNumber" class="text-center pi ">Request Number</th>
                                        <th id="rDate" class="invoicenum ">Request Date</th>
                                        <?php if (isset($ttype) && $ttype == "overseas") { ?>
                                            <th id="currency" class="text-center currency ">Currency</th>
                                            <th id="ex_rate" class="text-center ex_rate ">Exchange Rate</th>
                                        <?php } ?>
                                        <th id="rAmount" class="text-center piinvoicedate ">Request Amount</th>
                                        <th id="rBy" class="text-center status ">Request By</th>
                                        <th id="Creditor" class="text-center platform ">Creditor Name</th>
                                        <th id="Project" class="text-center engineversion ">Project Name</th>
                                        <th id="Status" class="text-center operations ">Status</th>
                                        <th id="dStatus" class="text-center viewp ">Status Details</th>
                                        <!-- santosh -->
                                        <?php
                                        $histrytable   = "fin_payreq_aprvl_msg";
                                        $history_stage = "reqaprvstg";
                                        echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                        ?>
                                        <!-- santosh -->
                                        <th>Operations</th>
                                    </tr>
                                </thead>
                                <?php
                                $_GET['tab_type'];
                                ?>
                                <?php if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'apprv')) {
                                    $result1 = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE z.request_for !='Advance Rent' AND x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND x.reqbyid='" . $_SESSION['ERP_SESS_ID'] . "'";
                                } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'reject')) {
                                    $result1 = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE z.request_for !='Advance Rent' AND x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '6' AND x.reqbyid='" . $_SESSION['ERP_SESS_ID'] . "'";
                                } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'overseas')) {
                                    $result1 = "SELECT x.payreqfor, x.id, x.payreqdt, x.reqbyid, y.fullname, z.payreq_status, z.pay_request_id, z.organisation_id, z.project_id, z.sub_prj, z.is_multiple_prnum, z.pr_num, z.payreq_amt, z.current_aprvl_stage, z.total_aprv_stage, z.nxt_aprvl_stage, z.currency, /* organisation */ s.organisation, /* Others Payment */ p.othrhead, p.prtclr, /* Supplier Payment */ fs.splrnm, fs.prjctnm, fs.po_num, fs.currency_cd AS supplier_currency, fs.ex_rate, ps.supplier_name, pj.pname FROM fin_payment_request x INNER JOIN mstr_emp y ON y.id = x.reqbyid INNER JOIN fin_all_pay_request z ON z.pay_request_id = x.id LEFT JOIN prj_organisation s ON s.id = z.organisation_id LEFT JOIN fin_payment_request_others p ON p.payreq_id = z.pay_request_id LEFT JOIN fin_payment_request_supplier fs ON fs.payreq_id = z.pay_request_id LEFT JOIN prj_supplier ps ON ps.id = fs.splrnm LEFT JOIN prj_project pj ON pj.id = fs.prjctnm WHERE x.status = '1' AND x.reqbyid = '" . $_SESSION['ERP_SESS_ID'] . "' AND x.payreqfor = 'Supplier' AND fs.currency_cd IS NOT NULL AND fs.currency_cd <> '' AND fs.currency_cd <> 'INR'";
                                } else {
                                    $result1 = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE z.request_for !='Advance Rent' AND x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND x.reqbyid='" . $_SESSION['ERP_SESS_ID'] . "'";
                                } ?>

                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <div class="col-lg-12 mt-1" id="rows_count"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function() {
        let th = $('#mypayreqtablid th').map(function() {
            return $(this).text();
        }).get();
        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label>
                                  <input type="checkbox" value="${ele}">
                                  <span>${ele}</span>
                              </label>`;
            }).join('')
        );
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            if (value == 'all') {
                if (status) {
                    $('#mypayreqtablid td, #mypayreqtablid th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#mypayreqtablid td, #mypayreqtablid th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#mypayreqtablid td, #mypayreqtablid th').toggle(status);
            } else {
                $('#mypayreqtablid td:nth-child(' + (th.indexOf(value) + 1) + '), #mypayreqtablid th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>
<script>
    function storeCurrentPageURL() { //Vendor Payment Request
        sessionStorage.setItem('previousPageURLPmtV', window.location.href);
    }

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
        // if ($("#cr_nameTestTransporter").length) {
        //     $("#cr_nameTestTransporter").prop('selectedIndex', 0).trigger('change');
        // }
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
        $('#mypayreqtablid td, #mypayreqtablid th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        <?php if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'apprv')) { ?>
            var pgNm = "apprv";
        <?php } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'reject')) { ?>
            var pgNm = "reject";
        <?php } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'overseas')) { ?>
            var pgNm = "overseas";
        <?php } else { ?>
            var pgNm = "all"
        <?php } ?>
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";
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
        } else if (forcreditor == 'oldTransporter') {
            if ($('#cr_nameoldTransporter').length) {
                cr_name = $('#cr_nameoldTransporter').val();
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
        var status = $('#status').val();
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
        // alert(query);
        $.ajax({
            url: "get_data_Mypayreq.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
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
        $('#mypayreqtablid th').addClass('sorting');
        var a = window.location.href;
        var tab = a.split('=')[1];
        if (tab == 'apprv') {
            sessionStorage.setItem('current_status', 1);
        } else if (tab == 'reject') {
            sessionStorage.setItem('current_status', 2);
        } else {
            sessionStorage.setItem('current_status', 10);
        }
    });
    $('#mypayreqtablid th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#mypayreqtablid th').removeClass('desc');
            $('#mypayreqtablid th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#mypayreqtablid th').removeClass('desc');
            $('#mypayreqtablid th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });

    function downloadexcel() {
        <?php if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'apprv')) { ?>
            var pgNm = "apprv";
        <?php } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'reject')) { ?>
            var pgNm = "reject";
        <?php } else { ?>
            var pgNm = "all"
        <?php } ?>
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";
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
        } else if (forcreditor == 'oldTransporter') {
            if ($('#cr_nameoldTransporter').length) {
                cr_name = $('#cr_nameoldTransporter').val();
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
        var status = $('#status').val();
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
        // alert(query);
        $.ajax({
            url: "MypaymentExlsrDwnld.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'myPaymentRequest.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }

        })
    }
</script>