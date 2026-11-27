<?php 
require_once('../../auth.php'); 
require_once('../../config.php'); 
require_once '../../new_header.php';

function getdateformat($con)
{ // get currency form dynamic table

    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

    $getdate = mysqli_fetch_assoc($getdateformatdetails);

    return $getdate['value'];
}
?>
<title>Online payment report</title>
<style>
    .redcls{
        color:blue;
        font-weight:800px;
    }
    #listing_tableID thead {
    position: sticky;
    top: -1px;
    z-index: 999;
    background: #f9f9f9;
    }
    #listing_reqtab .table-responsive {
        overflow-x: auto;
        overflow-y: auto;
        max-height: 500px;
    }
</style>
<div id="page-wrapper"> 
        <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 panel-title p-0"></div>
                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 panel-title p-0">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Online Payment Report</h5>
                            <marquee><p class="mb-0 text-danger">Online Payment Report</p></marquee>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1">
                                 <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                     </div>
                     <?php
                        // SELECT trimmed to only the columns needed for the filter dropdowns below.
                        $query = "SELECT request_number, debit_account, IBLRefNo, customer_refnum, payment_mode,bene_ficiary_account_number,bene_ficiary_name
                                   FROM `fin_online_payment_details`";
                        $fetch_data = mysqli_query($con, $query);
                        // Store the results in an array
                        $all_data = [];
                        while ($row = mysqli_fetch_object($fetch_data)) {
                            $all_data[] = $row;
                        }
                     ?>
                     <div class="panel-body p-0">
                       <div class="panel-body p-0">
    <div class="tab-content">
        <div class="tab-pane fade active in" id="listing_reqtab">

            <div class="panel-heading">
                <div class="row">

                    <form class="" name="search" method="get" action="">

                        <!-- ===================== ROW 1 ===================== -->
                        <div class="form-row">

                            <!-- Organisation -->
                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-1">
                                    <label for="org_name"><b>Organisation:</b></label>

                                    <select name="org_name"
                                            id="org_name"
                                            class="form-control select2"
                                            onChange="load_data('', 0)">

                                        <option value="">Select Organisation</option>

                                        <?php
                                        $fetchemp = mysqli_query(
                                            $con,
                                            "SELECT id, organisation
                                             FROM prj_organisation
                                             WHERE status = '1'
                                             ORDER BY organisation ASC"
                                        );

                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                        ?>
                                            <option value="<?php echo htmlspecialchars($fetchemprs->id); ?>">
                                                <?php echo htmlspecialchars($fetchemprs->organisation); ?>
                                            </option>
                                        <?php
                                        }
                                        ?>

                                    </select>
                                </div>
                            </div>

                            <!-- Debit Account Number -->
                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-1">

                                    <label for="dem_acc">
                                        <b>Debit Account Number:</b>
                                    </label>

                                    <select name="dem_acc"
                                            id="dem_acc"
                                            class="form-control select2"
                                            onChange="load_data('', 0)">

                                        <option value="">Debit Account Number</option>

                                        <?php
                                        $unique_dem_acc = [];

                                        foreach ($all_data as $row3) {

                                            if (
                                                !empty($row3->debit_account) &&
                                                !in_array($row3->debit_account, $unique_dem_acc)
                                            ) {

                                                $unique_dem_acc[] = $row3->debit_account;
                                        ?>

                                                <option value="<?php echo htmlspecialchars($row3->debit_account); ?>">
                                                    <?php echo htmlspecialchars($row3->debit_account); ?>
                                                </option>

                                        <?php
                                            }
                                        }
                                        ?>

                                    </select>
                                </div>
                            </div>

                             <!-- Beneficiary Name -->
                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-1">
                                    <label for="ben_acc_nm">
                                        <b>Beneficiary Name:</b>
                                    </label>

                                    <select name="ben_acc_nm"
                                            id="ben_acc_nm"
                                            class="form-control select2"
                                            onChange="load_data('', 0)">
                                        <option value="">Beneficiary Name</option>

                                        <?php
                                        $unique_ben_name = [];

                                        foreach ($all_data as $rowbenm) {
                                            if ($rowbenm->bene_ficiary_name != '' &&
                                                !in_array($rowbenm->bene_ficiary_name, $unique_ben_name)) {

                                                $unique_ben_name[] = $rowbenm->bene_ficiary_name;

                                                echo '<option value="' .
                                                     htmlspecialchars($rowbenm->bene_ficiary_name) .
                                                     '">' .
                                                     htmlspecialchars($rowbenm->bene_ficiary_name) .
                                                     '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Transaction Reference Number -->
                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-1">

                                    <label for="txn_ref_no">
                                        <b>Customer Reference Number:</b>
                                    </label>

                                    <select name="txn_ref_no"
                                            id="txn_ref_no"
                                            class="form-control select2"
                                            onChange="load_data('', 0)">

                                        <option value="">Transaction Reference Number</option>

                                        <?php
                                        $unique_txn_ref = [];

                                        foreach ($all_data as $row) {

                                            if (
                                                !empty($row->customer_refnum) &&
                                                !in_array(
                                                    $row->customer_refnum,
                                                    $unique_txn_ref
                                                )
                                            ) {

                                                $unique_txn_ref[] =
                                                    $row->customer_refnum;
                                        ?>

                                                <option value="<?php echo htmlspecialchars($row->customer_refnum); ?>">
                                                    <?php echo htmlspecialchars($row->customer_refnum); ?>
                                                </option>

                                        <?php
                                            }
                                        }
                                        ?>

                                    </select>
                                </div>
                            </div>
                        </div>
                        <br>
                        <!-- ===================== ROW 2 ===================== -->
                        <div class="form-row">

                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group mb-1">
                                <label for="utr_num">
                                    <b>IBLRefNo/UTR:</b>
                                </label>
                                <select name="utr_num"
                                        id="utr_num"
                                        class="form-control select2"
                                        onChange="load_data('', 0)">
                                    <option value="">UTR </option>

                                    <?php
                                    $unique_IBLRefNo = [];
                                    foreach ($all_data as $row) {
                                        if (!empty($row->IBLRefNo) &&
                                            !in_array($row->IBLRefNo, $unique_IBLRefNo)) {

                                            $unique_IBLRefNo[] = $row->IBLRefNo;
                                    ?>
                                        <option value="<?php echo htmlspecialchars($row->IBLRefNo); ?>">
                                            <?php echo htmlspecialchars($row->IBLRefNo); ?>
                                        </option>
                                    <?php
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Payment Mode -->
                        <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group mb-1">
                                <label for="payment_mode">
                                    <b>Payment Mode:</b>
                                </label>
                                <select name="payment_mode"
                                        id="payment_mode"
                                        class="form-control select2"
                                        onChange="load_data('', 0)">
                                    <option value="">Payment Mode</option>

                                    <?php
                                    $unique_payment_mode = [];
                                    foreach ($all_data as $row) {
                                        if (!empty($row->payment_mode) &&
                                            !in_array($row->payment_mode, $unique_payment_mode)) {

                                            $unique_payment_mode[] = $row->payment_mode;
                                    ?>
                                        <option value="<?php echo htmlspecialchars($row->payment_mode); ?>">
                                            <?php echo htmlspecialchars($row->payment_mode); ?>
                                        </option>
                                    <?php
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>


                        <!-- Request Number -->
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group mb-1">
                                <label for="req_num">
                                    <b>Request Number:</b>
                                </label>

                                <select name="req_num"
                                        id="req_num"
                                        class="form-control select2"
                                        onChange="load_data('', 0)">
                                    <option value="">Request Number</option>

                                    <?php
                                    $unique_req_num = [];
                                    foreach ($all_data as $row1) {
                                        if (!empty($row1->request_number) &&
                                            !in_array($row1->request_number, $unique_req_num)) {

                                            $unique_req_num[] = $row1->request_number;
                                    ?>
                                        <option value="<?php echo htmlspecialchars($row1->request_number); ?>">
                                            <?php echo htmlspecialchars($row1->request_number); ?>
                                        </option>
                                    <?php
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>


                            <!-- Request For -->
                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group mb-1">
                                    <label for="requestfor">
                                        <b>Request For:</b>
                                    </label>

                                    <?php
                                    $query = "SELECT DISTINCT request_for
                                              FROM fin_online_payment_details
                                              WHERE request_for IS NOT NULL
                                              AND request_for != ''
                                              ORDER BY request_for ASC";

                                    $fetch_data = mysqli_query($con, $query);
                                    ?>

                                    <select name="requestfor"
                                            id="requestfor"
                                            class="form-control select2"
                                            onChange="load_data('', 0)">
                                        <option value="">Request For</option>

                                        <?php
                                        while ($request_for = mysqli_fetch_object($fetch_data)) {
                                            $value = htmlspecialchars($request_for->request_for);
                                        ?>
                                            <option value="<?php echo $value; ?>">
                                                <?php echo $value; ?>
                                            </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>


                                <!-- Beneficiary Account -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <label for="ben_acc_num">
                                            <b>Beneficiary Account:</b>
                                        </label>

                                        <select name="ben_acc_num"
                                                id="ben_acc_num"
                                                class="form-control select2"
                                                onChange="load_data('', 0)">
                                            <option value="">Beneficiary Account</option>

                                            <?php
                                            $unique_ben_acc = [];

                                            foreach ($all_data as $rowf) {
                                                if ($rowf->bene_ficiary_account_number != '' &&
                                                    !in_array($rowf->bene_ficiary_account_number, $unique_ben_acc)) {

                                                    $unique_ben_acc[] = $rowf->bene_ficiary_account_number;

                                                    echo '<option value="' .
                                                         htmlspecialchars($rowf->bene_ficiary_account_number) .
                                                         '">' .
                                                         htmlspecialchars($rowf->bene_ficiary_account_number) .
                                                         '</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>


                                <!-- Master Search -->
                                <div class="col-lg-2 col-md-5 col-sm-8 col-xs-12">
                                    <div class="form-group mb-1">
                                        <label for="altbsurch">
                                            <b>Master Search:</b>
                                        </label>

                                        <div class="input-group">
                                            <input type="text"
                                                   name="altbsurch"
                                                   id="altbsurch"
                                                   class="form-control"
                                                   placeholder="Search Request No / Account / Name / UTR / Organisation"
                                                   onkeyup="load_data('', 0)">

                                            <span class="input-group-btn">
                                                <button class="btn btn-default"
                                                        type="button"
                                                        onClick="load_data('', 0)">
                                                    <i class="fa-duotone fa-magnifying-glass"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>


                                <!-- Rows -->
                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                    <div class="num_rows mb-1">
                                        <label>&nbsp;</label>

                                        <select class="form-control"
                                                name="state"
                                                id="maxRows"
                                                onChange="load_data('', 0)">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="5000">Show ALL Rows</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- Refresh -->
                                <div class="col-lg-1 col-md-3 col-sm-4 col-xs-6">
                                    <div class="num_rows mb-1">
                                        <label>&nbsp;</label>
                                        <label>&nbsp;</label>
                                        <a href="<?php echo SITE_URL; ?>/basic/finance/bank_payment/online_payment_false_report.php"
                                           class="btn btn-default"
                                           onClick="history.go(0);">
                                            Refresh Page
                                        </a>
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
                                                <th class="sorting">SN</th>
                                                <th class="text-center sorting">Organization  Name</th>
                                                <th class="text-center sorting">Debit Account</th>
                                                <th class="text-center sorting">Debit Account Name</th>
                                                <th class="text-center sorting">Transaction Date</th>
                                                <th class="text-center sorting">Customer Refnum</th>
                                                <th class="text-center sorting">IBLRefNo/UTR</th>
                                                <th class="text-center sorting">Payment Mode</th>
                                                <th class="text-center sorting">Payment By</th>
                                                <th class="text-center sorting">Request Number</th>
                                                <th class="text-center sorting">Request To/For</th>
                                                <th class="text-center sorting">Request BY</th>
                                                <th class="text-center sorting">Request Date</th>
                                                <th class="text-center sorting">Request Amount</th>
                                                <th class="text-center sorting">Beneficiary Name</th>
                                                <th class="text-center sorting">Beneficiary Account</th>
                                                <th class="text-center sorting">API Status</th>
                                                <th class="text-center sorting">API Status Code</th>
                                                <th class="text-center sorting">Status Code</th>
                                                <th class="text-center sorting">Status Description</th>
                                                <th class="text-center sorting">Pending With</th>
                                                <th class="text-center sorting">Reflecting Ledger</th>
                                                <th class="text-center sorting">Operation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            // FIX: base query now ends with "WHERE 1=1 " (previously just "WHERE ").
                                            // The transaction_date filter used to be the very first condition (without an
                                            // "AND"), so with it removed every remaining condition starts with " AND ...".
                                            // "1=1" keeps the SQL valid even when NO filter is selected.
                                            $baseQuery = "SELECT x.*,y.organisation,z.fullname FROM `fin_online_payment_details` x LEFT JOIN `prj_organisation` y ON x.organisation_id = y.id LEFT JOIN `mstr_emp` z ON x.`request_by` = z.id WHERE 1=1 ";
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
    <?php require_once('../../new_footer.php'); ?>
</div>
<!-- /#wrapper -->

<script type="text/javascript">
    // ------------------------------------------------------------------
    // All PHP values are handed to JavaScript ONCE, here, through json_encode().
    // Previously the session page number was echoed by PHP directly inside a JS string.
    // If pgNum was not set in the session (fresh login) PHP printed a "Warning: Undefined array key"
    // block (with quotes + new lines) into the script -> JavaScript SYNTAX ERROR -> the whole script
    // stopped, load_data() never ran and get_online_payment_false_report.php was never called.
    // ------------------------------------------------------------------
    var OPR_CFG = {
        baseQuery : <?php echo json_encode(isset($baseQuery) ? $baseQuery : ''); ?>,
        pgNum     : <?php echo (int)(isset($_SESSION['pgNum']) ? $_SESSION['pgNum'] : 1); ?>,
        siteUrl   : <?php echo json_encode(defined('SITE_URL') ? SITE_URL : ''); ?>
    };
    OPR_CFG.ajaxUrl = OPR_CFG.siteUrl + '/basic/finance/bank_payment/get_online_payment_false_report.php';

    // Show any JavaScript error on the page instead of failing silently
    window.addEventListener('error', function (ev) {
        var box = document.getElementById('rows_count');
        if (box) {
            box.innerHTML = '<div class="text-danger"><b>JS error:</b> ' + String(ev.message) +
                ' (line ' + ev.lineno + ')</div>';
        }
    });

    function build_filter_conditions() {
        var conditions = "";
        var org_name = $('#org_name').val();
        var dem_acc = $('#dem_acc').val();
        var txn_ref_no = $('#txn_ref_no').val();
        var payment_mode = $('#payment_mode').val();
        var utr_num = $('#utr_num').val();
        var req_num = $('#req_num').val();
        var requestfor = $('#requestfor').val();
        var altbsurch = $('#altbsurch').val();

        if (org_name) {
            conditions += " AND organisation_id = '" + org_name + "'";
        }
        if (dem_acc) {
            conditions += " AND x.debit_account like '" + dem_acc + "' ";
        }
        if (txn_ref_no) {
            conditions += " AND x.customer_refnum like '" + txn_ref_no + "' ";
        }
        if (payment_mode) {
            conditions += " AND x.payment_mode like '" + payment_mode + "' ";
        }
        if (utr_num) {
            conditions += " AND x.IBLRefNo like '" + utr_num + "' ";
        }
        if (req_num) {
            conditions += " AND request_number like '" + req_num + "' ";
        }
        if (requestfor) {
            conditions += " AND request_for = '" + requestfor + "'";
        }

        if (altbsurch) {
            conditions += " AND (request_number LIKE '%" + altbsurch +
                "%' OR bene_ficiary_account_number LIKE '%" + altbsurch +
                "%' OR debit_account LIKE '%" + altbsurch +
                "%' OR bene_ficiary_name LIKE '%" + altbsurch +
                "%' OR organisation LIKE '%" + altbsurch +
                "%' OR fullname LIKE '%" + altbsurch +
                "%' OR DATE_FORMAT(transaction_date, '%d-%m-%y') LIKE '%" + altbsurch +
                "%' OR request_amount LIKE '%" + altbsurch +
                "%' OR customer_refnum LIKE '%" + altbsurch +
                "%' OR status_description LIKE '%" + altbsurch +
                "%' OR request_for LIKE '%" + altbsurch +
                "%' OR pending_status LIKE '%" + altbsurch +
                "%' OR payment_mode LIKE '%" + altbsurch +
                "%' OR IBLRefNo LIKE '%" + altbsurch +
                "%' OR status_code LIKE '%" + altbsurch +
                "%' OR expire_status LIKE '%" + altbsurch + "%')";
        }

        return conditions;
    }

    function load_data(current, start){ 
        var limit = $('#maxRows').val() || 10; 
        var pgNm = "onlinepaymentList"; 
        if (start != "") { 
            start = OPR_CFG.pgNum; 
        } 
        var query = OPR_CFG.baseQuery; 
        var requestfor = $('#requestfor').val(); 
        var ben_acc_num = $('#ben_acc_num').val(); 
        var ben_acc_nm = $('#ben_acc_nm').val(); 
        query += build_filter_conditions(); 
        var ascsortfield, descsortfield, sortby, field = ''; 
        ascsortfield = $(".asc").attr('id'); 
        descsortfield = $(".desc").attr('id'); 
        if (ascsortfield) { 
            sortby = " ORDER BY " + ascsortfield + " ASC"; 
            field = ascsortfield;
        } else if (descsortfield) { 
            sortby = " ORDER BY " + descsortfield + " DESC"; 
            field = descsortfield;
        } else { 
            sortby = " ORDER BY id DESC"; 
        } 

        // Beneficiary Account Search
        if (ben_acc_num) { 
            query += " AND bene_ficiary_account_number LIKE '%" + ben_acc_num + "%' "; 
        } 

        // Beneficiary Name Search
        if (ben_acc_nm) { 
            query += " AND bene_ficiary_name LIKE '%" + ben_acc_nm + "%' "; 
        }

        // Request For Search
        if (requestfor) { 
            query += " AND request_for LIKE '%" + requestfor + "%' "; 
        }

        query += sortby;

        console.log('AJAX ->', OPR_CFG.ajaxUrl);
        console.log(query); 

        $.ajax({ 
            url: OPR_CFG.ajaxUrl,
            method:"POST",                    
            data:{
                query:query,
                page:current,
                limit:limit,
                pageName:pgNm,
                start:start,
                requestfor:requestfor
            },                     

            beforeSend: function() { 
                $('tbody').html('<tr><td colspan="23" class="text-center">Loading...</td></tr>'); 
            },                   

            success:function(data) { 
                var obj;
                try {
                    obj = (typeof data === 'string') ? jQuery.parseJSON(data) : data;
                } catch (e) {
                    // Server did not return valid JSON -> show what it returned instead of a blank table
                    console.log('RAW RESPONSE:', data);
                    $('tbody').html('<tr><td colspan="23" class="text-danger"><b>Server response is not valid JSON:</b><pre style="white-space:pre-wrap;max-height:300px;overflow:auto;">' +
                        $('<div>').text(String(data).substring(0, 3000)).html() + '</pre></td></tr>');
                    return;
                }
                $('tbody').html(obj['tbl']); 
                $('#rows_count').html(obj['pgHtml']); 
            },
            error: function(xhr, status, err) {
                $('tbody').html('<tr><td colspan="23" class="text-danger">AJAX error: ' + status + ' ' + err +
                    ' (HTTP ' + xhr.status + ') URL: ' + OPR_CFG.ajaxUrl + '<pre style="white-space:pre-wrap;">' +
                    $('<div>').text(String(xhr.responseText || '').substring(0, 3000)).html() + '</pre></td></tr>');
            }
        }); 
    }
    function navPage(current){
      $('li.page-item').removeClass('active');
      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      load_data(current);
    }

    // Start-up: wait (max ~10s) until jQuery is really available, then run.
    (function boot(tries) {
        if (window.jQuery) {
            jQuery(function ($) {
                $('#listing_tableID th').addClass('sorting');

                $('#listing_tableID th').on("click", function () {
                    if ($(this).hasClass("desc")) {
                        $('#listing_tableID th').removeClass('desc').removeClass('asc');
                        $(this).addClass('asc');
                    } else {
                        $('#listing_tableID th').removeClass('desc').removeClass('asc');
                        $(this).addClass('desc');
                    }
                    load_data('', 0);
                });

                load_data('', 0);
            });
        } else if (tries < 100) {
            setTimeout(function () { boot(tries + 1); }, 100);
        } else {
            document.body.insertAdjacentHTML('afterbegin',
                '<div style="background:#c00;color:#fff;padding:8px;">jQuery is not loaded on this page.</div>');
        }
    })(0);
</script>
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function () {
        const tables = document.querySelectorAll(
            "#listing_tableID, #listing_vendor, #listing_transport, #listing_rent, #listing_operator, #listing_others"
        );

        tables.forEach((table) => {
            const thead = table.querySelector("thead");

            if (thead) {
                const tableContainer = table.closest(".table-responsive");

                tableContainer.addEventListener("scroll", function () {
                    let scrollTop = tableContainer.scrollTop;
                    thead.style.position = "sticky";
                    thead.style.top = "0"; // Stick to the top of the container
                    thead.style.zIndex = "999";
                    thead.style.background = "#f9f9f9"; // Ensure visibility
                });
            }
        });
    });
    function addToUrl(requestfor) {
      let url = new URL(window.location.href);
            url.searchParams.set('requestfor', requestfor);
            window.location.href = url.toString(); // Reloads the page with updated URL
    }
    function downloadexcel_all() {
        var pgNm = "onlinepaymentList";
        var query = OPR_CFG.baseQuery;
        var requestfor = $('#requestfor').val();

        query += build_filter_conditions();

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if (ascsortfield) {
            sortby = " ORDER BY " + ascsortfield + " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " ORDER BY " + descsortfield + " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY id ASC";
        }
        
        query += sortby;
        console.log(query);
        $.ajax({
            url: "online_payment_excel_download.php",
            method: "POST",
            data:{query:query,pageName:pgNm,requestfor:requestfor},    
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'online_payment_All.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }

    function viewRequest(request_number, request_for, requ_num, IBLRefNo) {

        const url = OPR_CFG.siteUrl + "/basic/finance/bank_payment/view_online_payment_false_report.php"
            + "?request_number=" + encodeURIComponent(request_number)
            + "&request_for=" + encodeURIComponent(request_for)
            + "&requ_num=" + encodeURIComponent(requ_num)
            + "&IBLRefNo=" + encodeURIComponent(IBLRefNo);

        window.open(url, "_blank");
    }
</script>
