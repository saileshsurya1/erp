<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../authadmin.php'); // Set This Page For Only Admin Accessible 
?>
<?php require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php';


?>
<style>
    .btn-font {
        font-size: 11px !important;
    }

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

    #listing_tableID th {
        cursor: pointer;
    }

    #listing_tableID th.sorting:after,
    #listing_tableID th.sorting.asc:after,
    #listing_tableID th.sorting.desc:after {
        float: none;
        margin-left: 0.5em;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
    }

    #listing_tableID th.sorting:after {
        content: "\f0dc";
    }

    #listing_tableID th.sorting.asc:after {
        content: "\f0de";

    }

    #listing_tableID th.sorting.desc:after {
        content: "\f0dd";

    }

    #listing_tableID th.actv,
    #listing_tableID td.actv {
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
</style>
<title>All Payment Unassigned List : Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-left p-0">
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <h5 class="fw-bolder m-0 pt-1 text-center">All Payment Unassigned List</h5>
                                <marquee>
                                    <p class="mb-0 text-danger">All Payment Unassigned List</p>
                                </marquee>
                            </div>
                            <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                    <a onclick="downloadexcel()" class="btn btn-social-icon mt-1" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a onclick="downloadpdf()" class="btn btn-social-icon mt-1" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-pdf fa-lg" style="color: #f33c09ff;"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="">Transaction From:</label>
                                                        <input type="date" name="from_date" id="from_date" class="form-control" onchange="validateDates(); load_data('', 0);" placeholder="From Date">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="">Transaction To:</label>
                                                        <input type="date" name="to_date" id="to_date" class="form-control" onchange="validateDates(); load_data('', 0);" placeholder="To Date">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="">Organization:</label>
                                                        <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select Organization</option>
                                                            <option value="">-- Select Organisation Name-- </option>
                                                            <?php
                                                            $organidels = "SELECT `id`,`organisation` FROM `prj_organisation` WHERE `status`='1' order by id desc";
                                                            $fetorgan = mysqli_query($con, $organidels);

                                                            while ($getorganname = mysqli_fetch_object($fetorgan)) {
                                                                echo '<option value="' . $getorganname->id . '">' . $getorganname->organisation . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="">Account Name:</label>
                                                        <select name="account_name" id="account_name" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">-- Select Account Name-- </option>
                                                            <?php
                                                            $bankaccoun = "SELECT `id`,`accnm` FROM `fin_bankaccount` ORDER by `id` desc";
                                                            $fetbankaccoun = mysqli_query($con, $bankaccoun);
                                                            while ($getfetbankaccoun = mysqli_fetch_object($fetbankaccoun)) {
                                                                echo '<option value="' . $getfetbankaccoun->id . '">' . $getfetbankaccoun->accnm . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="">Account Number:</label>
                                                        <select name="account_num" id="account_num" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">-- Select Account Number-- </option>
                                                            <?php
                                                            $bankaccounnum = "SELECT `id`,`accntnum` FROM `fin_bankaccount` ORDER by `id` desc";
                                                            $fetbankaccounnum = mysqli_query($con, $bankaccounnum);
                                                            while ($getdptj = mysqli_fetch_object($fetbankaccounnum)) {
                                                                echo '<option value="' . $getdptj->accntnum . '">' . $getdptj->accntnum . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="">Payee Name:</label>
                                                        <select name="payee_name" id="payee_name" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">-- Select Payee Name-- </option>
                                                            <?php
                                                            $dptqry = "SELECT DISTINCT `payee_name` FROM `fin_banking_imports` ORDER by `payee_name` desc";
                                                            $fetdptqry = mysqli_query($con, $dptqry);
                                                            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                                echo '<option value="' . $getdptj->payee_name . '">' . $getdptj->payee_name . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="pname">Transaction Type</label>
                                                        <select name="transac_type" id="transac_type" class="form-control" onChange="load_data('', 0)">
                                                            <option value="">-- Select Transaction Type-- </option>
                                                            <option value="Debit">Debit</option>
                                                            <option value="Credit">Credit </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="num_rows input-group mt-2">
                                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1 mt-2">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onChange="load_data('', 0)">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1 mt-2">
                                                        <a href="unassignedlist.php" class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                            <i class="fa-duotone fa-arrows-rotate"></i>
                                                        </a>
                                                        <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                    <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th>SL No.</th>
                                                <th id="org" class="text-center sorting">Organisation Name</th>
                                                <th id="accnm" class="text-center sorting">Account Name</th>
                                                <th id="accnum" class="text-center sorting">Account Number</th>
                                                <th id="accnum" class="text-center sorting">Bank Name</th>
                                                <th id="accnum" class="text-center sorting">Branch Name</th>
                                                <th id="uplby" class="text-center sorting">Upload By</th>
                                                <th id="trndt" class="text-center sorting">Transaction Date</th>
                                                <th id="prno" class="text-center sorting">PR No.</th>
                                                <th id="payee" class="text-center sorting">Payee Name</th>
                                                <th id="trntype" class="text-center sorting">Transaction Type</th>
                                                <th id="credit" class="text-center sorting">Credit</th>
                                                <th id="debit" class="text-center sorting">Debit</th>
                                                <!-- <th class="text-center sorting">Stages</th> -->
                                                <th class="text-center sorting">Pending With</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Previous Query
                                            // $result1 = "SELECT x.*, x.id as paymntid, y.*, y.id as stmntid FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND y.`status`='1' AND x.is_pay_aprvd = '0'";

                                        // y.`status`='1' AND x.is_pay_asgnd = '0' AND x.is_pay_aprvd = '1'
                                            // Current Query 
                                            $result1 =  "SELECT y.bnkacc_id, x.transac_type,x.transac_amt,x.is_pay_aprvd,x.transac_dt,x.pr_num,x.payee_name, x.id as paymntid, y.upload_by, y.id as stmntid FROM `fin_banking_imports` x INNER JOIN `fin_statement_preview` y ON x.preview_id = y.id WHERE  NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.bnkimprt_id = x.id)";
                                            
                                            ?>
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
</div>
<!-- /#wrapper -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#listing_tableID th').addClass('sorting');
        load_data();
    });
    $('#listing_tableID th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
    let th = $('#listing_tableID th').map(function() {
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
                $('#listing_tableID td, #listing_tableID th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
                $('#listing_tableID td, #listing_tableID th').hide();
                $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#listing_tableID td, #listing_tableID th').toggle(status);
        } else {
            $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
        }
    }
    $form.on('change', toggleColumn);

    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });

    function validateDates() {
        var fromDate = $('#from_date').val();
        var toDate = $('#to_date').val();
        if (fromDate && toDate && new Date(fromDate) > new Date(toDate)) {
            alert('From Date cannot be greater than To Date.');
            $('#from_date').val('');
        }
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var pgNm = "unassignedlist";
        // alert(pgNm);
        if (start != "") {
            var start = "0";
        }
        var query = "<?php echo $result1; ?>";
        var org_name = $('#org_name').val();
        var bnkacc_id = $('#account_name').val();
        var acc_num = $('#account_num').val();
        var pay_nm = $('#payee_name').val();
        var trns_type = $('#transac_type').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var altbsurch = $('#altbsurch').val();

        if (org_name != '') {
            query += " AND y.`orgnstn_id` = '" + org_name + "'";
        }
        if (bnkacc_id != '') {
            query += " AND y.`bnkacc_id` = '" + bnkacc_id + "'";
        }
        if (acc_num != '') {
            query += " AND x.`account_num` = '" + acc_num + "'";
        }
        if (pay_nm != '') {
            query += " AND x.`payee_name` = '" + pay_nm + "'";
        }
        if (trns_type != '') {
            query += " AND x.`transac_type` = '" + trns_type + "'";
        }
        if (from_date != '') {
            query += " AND DATE( x.transac_dt) >= '" + from_date + "'";
        }
        if (to_date != '') {
            query += " AND DATE(x.`transac_dt`) <= '" + to_date + "'";
        }
        if (altbsurch != '') {
            query += " AND (";
            query += " y.orgnstn_id IN (SELECT id FROM prj_organisation WHERE organisation LIKE '%" + altbsurch + "%') ";
            query += " OR y.bnkacc_id IN (SELECT id FROM fin_bankaccount WHERE accnm LIKE '%" + altbsurch + "%') ";
            query += " OR x.account_num LIKE '%" + altbsurch + "%' ";
            query += " OR x.payee_name LIKE '%" + altbsurch + "%' ";
            query += " OR x.transac_type LIKE '%" + altbsurch + "%' ";
            query += " OR x.transac_dt LIKE '%" + altbsurch + "%' ";
            query += " OR x.pr_num LIKE '%" + altbsurch + "%' ";
            query += " OR x.transac_amt LIKE '%" + altbsurch + "%' ";
            query += " )";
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
            sortby = " ORDER BY x.id DESC";
        }
        if (field == 'org') {
            query += " ORDER BY y.orgnstn_id";
        }
        if (field == 'accnm') {
            query += " ORDER BY y.bnkacc_id";
        }
        if (field == 'accnum') {
            query += " ORDER BY x.account_num";
        }
        if (field == 'uplby') {
            query += " ORDER BY y.upload_by";
        }
        if (field == 'trndt') {
            query += " ORDER BY x.transac_dt";
        }
        if (field == 'prno') {
            query += " ORDER BY x.pr_num";
        }
        if (field == 'payee') {
            query += " ORDER BY x.payee_name";
        }
        if (field == 'trntype') {
            query += " ORDER BY x.transac_type";
        }
        if (field == 'credit') {
            query += " ORDER BY x.transac_amt";
        }
        if (field == 'debit') {
            query += " ORDER BY x.transac_amt";
        }
        query += sortby;
        console.log(query);
        // return false;
        $.ajax({
            url: "get_unassignedlist.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                // console.log(data);
                var obj = jQuery.parseJSON(data);
                //var obj = JSON.stringify(data);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
    }

    function downloadexcel() {
        var pgNm = "unassignedExport";
        var query = "<?php echo $result1; ?>";
        var org_name = $('#org_name').val();
        var bnkacc_id = $('#account_name').val();
        var acc_num = $('#account_num').val();
        var pay_nm = $('#payee_name').val();
        var trns_type = $('#transac_type').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var altbsurch = $('#altbsurch').val();
        if (org_name != '') {
            query += " AND y.`orgnstn_id` = '" + org_name + "'";
        }
        if (bnkacc_id != '') {
            query += " AND y.`bnkacc_id` = '" + bnkacc_id + "'";
        }
        if (acc_num != '') {
            query += " AND x.`account_num` = '" + acc_num + "'";
        }
        if (pay_nm != '') {
            query += " AND x.`payee_name` = '" + pay_nm + "'";
        }
        if (trns_type != '') {
            query += " AND x.`transac_type` = '" + trns_type + "'";
        }
        if (from_date != '') {
            query += " AND DATE( x.transac_dt) >= '" + from_date + "'";
        }
        if (to_date != '') {
            query += " AND DATE(x.`transac_dt`) <= '" + to_date + "'";
        }
        if (altbsurch != '') {
            query += " AND (";
            query += " y.orgnstn_id IN (SELECT id FROM prj_organisation WHERE organisation LIKE '%" + altbsurch + "%') ";
            query += " OR y.bnkacc_id IN (SELECT id FROM fin_bankaccount WHERE accnm LIKE '%" + altbsurch + "%') ";
            query += " OR x.account_num LIKE '%" + altbsurch + "%' ";
            query += " OR x.payee_name LIKE '%" + altbsurch + "%' ";
            query += " OR x.transac_type LIKE '%" + altbsurch + "%' ";
            query += " OR x.transac_dt LIKE '%" + altbsurch + "%' ";
            query += " OR x.pr_num LIKE '%" + altbsurch + "%' ";
            query += " OR x.transac_amt LIKE '%" + altbsurch + "%' ";
            query += " )";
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
            sortby = " ORDER BY x.id ASC";
        }
        query += sortby;
        $.ajax({
            url: "unassignedExport_download.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'unassignedPayment.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }

    function downloadpdf() {
        var pgNm = "unassignedPdf";
        var query = "<?php echo $result1; ?>";

        // ---------- Filters ----------
        var org_name = $('#org_name').val();
        var bnkacc_id = $('#account_name').val();
        var acc_num = $('#account_num').val();
        var pay_nm = $('#payee_name').val();
        var trns_type = $('#transac_type').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var altbsurch = $('#altbsurch').val();
        if (org_name != '') {
            query += " AND y.`orgnstn_id` = '" + org_name + "'";
        }
        if (bnkacc_id != '') {
            query += " AND y.`bnkacc_id` = '" + bnkacc_id + "'";
        }
        if (acc_num != '') {
            query += " AND x.`account_num` = '" + acc_num + "'";
        }
        if (pay_nm != '') {
            query += " AND x.`payee_name` = '" + pay_nm + "'";
        }
        if (trns_type != '') {
            query += " AND x.`transac_type` = '" + trns_type + "'";
        }
        if (from_date != '') {
            query += " AND DATE( x.transac_dt) >= '" + from_date + "'";
        }
        if (to_date != '') {
            query += " AND DATE(x.`transac_dt`) <= '" + to_date + "'";
        }
        if (altbsurch != '') {
            query += " AND (";
            query += " y.orgnstn_id IN (SELECT id FROM prj_organisation WHERE organisation LIKE '%" + altbsurch + "%') ";
            query += " OR y.bnkacc_id IN (SELECT id FROM fin_bankaccount WHERE accnm LIKE '%" + altbsurch + "%') ";
            query += " OR x.account_num LIKE '%" + altbsurch + "%' ";
            query += " OR x.payee_name LIKE '%" + altbsurch + "%' ";
            query += " OR x.transac_type LIKE '%" + altbsurch + "%' ";
            query += " OR x.transac_dt LIKE '%" + altbsurch + "%' ";
            query += " OR x.pr_num LIKE '%" + altbsurch + "%' ";
            query += " OR x.transac_amt LIKE '%" + altbsurch + "%' ";
            query += " )";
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
            sortby = " ORDER BY x.id ASC";
        }

        query += sortby;

        // Trigger PDF download via POST (invisible form method)
        var form = $('<form>', {
            method: 'POST',
            action: 'unassigned_pdf.php',
            target: '_blank'
        });

        form.append($('<input>', {
            type: 'hidden',
            name: 'query',
            value: query
        }));
        form.append($('<input>', {
            type: 'hidden',
            name: 'pageName',
            value: pgNm
        }));
        $('body').append(form);
        form.submit();
        form.remove();
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
</script>