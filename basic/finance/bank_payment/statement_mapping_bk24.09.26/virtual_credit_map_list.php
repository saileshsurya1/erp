<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');

// Load config.php first, then set the error log so all errors from this page are saved in api_stmt_error.log.
// require_once __DIR__ . '/Erro_Log/error_config.php';
// setErrorLog('api_stmt_error.log');

require_once('../../../../approvalmatrixfunction.php');
require_once('../../../../new_header.php');
include_once('functions.php');

$sessionid  = $_SESSION['ERP_SESS_ID'];
$tab = $_POST['tab'] ?? 'pending';

//$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows, COUNT(CASE WHEN is_map = 0 THEN id END) AS pending_rows FROM bank_account_statement WHERE is_map = 0 AND txnType='C' AND txn_desc LIKE '%SIELZ%' AND NOT EXISTS (SELECT 1 FROM ( SELECT dscrptn AS match_value FROM fin_banking_imports UNION SELECT reference AS match_value FROM fin_banking_imports ) f WHERE f.match_value IN (txn_desc, txn_id) )");
$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows, COUNT(CASE WHEN b.is_map = 0 THEN id END) AS pending_rows FROM bank_account_statement b WHERE b.is_map = 0 AND b.txnType='C' AND b.txn_desc LIKE '%SIELZ%' AND NOT EXISTS (SELECT 1 FROM fin_banking_imports f WHERE TRIM(UPPER(COALESCE(f.dscrptn, ''))) = TRIM(UPPER(COALESCE(b.txn_desc, ''))) OR TRIM(UPPER(COALESCE(f.reference, ''))) = TRIM(UPPER(COALESCE(b.txn_desc, ''))) OR TRIM(UPPER(COALESCE(f.dscrptn, ''))) = TRIM(UPPER(COALESCE(b.txn_id, ''))) OR TRIM(UPPER(COALESCE(f.reference, ''))) = TRIM(UPPER(COALESCE(b.txn_id, ''))))");
$status_list_result = mysqli_fetch_object($status_list_query);

// for destroy sessions
if (!empty($_POST['reset'])) {
    unset($_SESSION['pg_bank_statement']);
    exit;
}
?>
<title>Virtual Credit Mapping Statement : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo ($tab == 'pending' || $tab == '') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('pending')">
                                        Pending <span class="badge"><?php echo $status_list_result->pending_rows; ?></span>
                                    </a>
                                </li>
                                <!--<li class="<?php //($tab == 'all') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('all')">
                                        All <span class="badge"><?//= $status_list_result->all_rows; ?></span>
                                    </a>
                                </li>-->
                            </ul>
                        </div>
                        <div class="col-lg-6 col-md-3 col-sm-12 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Virtual Credit Mapping Statement</h4>
                            <div class="marquee">
                                <p class="mb-0 text-danger">Virtual Credit Mapping Statement</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <!--<a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                                    title="Download PDF"><i class="fa-solid fa-file-pdf"
                                        style="color: #c12f2f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>-->
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-2">
                        <div class="tab-content p-0">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading p-1">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">

                                                <!-- Transaction Date From -->
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" class="form-control fields"
                                                            id="from_date" title="Transaction Date From" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>

                                                <!-- Transaction Date To -->
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" class="form-control fields"
                                                            id="to_date" title="Transaction Date To" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>

                                                <!-- Account Number -->
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select id="accunt" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">-- Select Account Number -- </option>
                                                            <option value="61500200000013">61500200000013</option>
                                                            <option value="61500500000028">61500500000028</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Virtual Account Number -->
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="vrtual_accut" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Virtual Account Number</option>
                                                            <?php
                                                            $accuntNo_query = mysqli_query($con, "SELECT DISTINCT account_no FROM `fin_beneficiary_virtual_accuntdtls` WHERE apvl_status='1' ORDER BY account_no");
                                                            while ($row = mysqli_fetch_object($accuntNo_query)) {
                                                                echo "<option value='" . $row->account_no . "'>" . $row->account_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Reference Number -->
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select id="txn_id" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">-- Select Customer Reference No -- </option>
                                                            <?php
                                                            $txn_qry = mysqli_query($con, "SELECT txn_id FROM bank_account_statement");
                                                            while ($txnId_obj = mysqli_fetch_object($txn_qry)) {
                                                                echo '<option value="' . $txnId_obj->txn_id . '">' . $txnId_obj->txn_id . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Cheque Number -->
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select id="cheque_no" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">-- Select Cheque No -- </option>
                                                            <?php
                                                            $chequeNo_qry = mysqli_query($con, "SELECT cheque_no FROM bank_account_statement");
                                                            while ($chequeNo = mysqli_fetch_object($chequeNo_qry)) {
                                                                echo '<option value="' . $chequeNo->cheque_no . '">' . $chequeNo->cheque_no . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Transaction Type -->
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select id="txn_type" class="form-control select2 fields" onchange="load_data()">
                                                            <option value="">-- Transaction Type --</option>
                                                            <option value="C">Credit</option>
                                                            <option value="D">Debit</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" id="search" placeholder="Search.." class="form-control fields" onblur="load_data()">
                                                        <span class="input-group-btn">
                                                            <a class="btn btn-primary"><i
                                                                    class="fa-solid fa-magnifying-glass"></i>
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control fields" id="maxRows" name="maxRows" onchange="load_data()">
                                                            <option value="10" <?= ($_SESSION['pg_bank_statement'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_bank_statement'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_bank_statement'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_bank_statement'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_bank_statement'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_bank_statement'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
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
                                        </form>
                                    </div>
                                </div>
                                <div class="panel-body p-1">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100"
                                            id="listing_tableID1">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="text-center sorting" id="id">Sl No.</th>
                                                    <th class="text-center sorting" id="acc_no">Account Number</th>
                                                    <th class="text-center sorting" id="txn_date">Transaction Date</th>
                                                    <th class="text-center sorting" id="pstdDate">Payment Date</th>
                                                    <th class="text-center sorting" id="txn_desc">Narrative</th>
                                                    <th class="text-center sorting" id="txn_id">Customer Reference No.</th>
                                                    <th class="text-center sorting" id="cheque_no">Cheque No.</th>
                                                    <th class="text-center sorting" id="txnType">Transaction Type</th>
                                                    <th class="text-center sorting" id="debit_amt">Debit</th>
                                                    <th class="text-center sorting" id="credit_amt">Credit</th>
                                                    <th class="text-center sorting" id="txn_bal">Running Balance</th>
                                                    <th class="text-center sorting" id="txn_map">Operation</th>


                                                    <?php if ($_SESSION['ERP_SESS_ID'] == 520) { ?>
                                                        <th class="text-center">Operations</th>
                                                    <?php } ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if ($tab == 'pending' || $tab == '') {
                                                    $where = "WHERE is_map = 0";
                                                } elseif ($tab == 'all') {
                                                    $where = "WHERE is_map IN (0, 1)";
                                                } else {
                                                    $where = "WHERE is_map = 0";
                                                }

                                                //$query = "SELECT id, acc_no, txn_date, pstdDate, txn_desc, txn_id, cheque_no, txnType, is_map, CASE WHEN UPPER(txnType) = 'C' THEN 'Credit' WHEN UPPER(txnType) = 'D' THEN 'Debit' ELSE txnType END AS txn_type_nm, CASE WHEN UPPER(txnType) = 'D' THEN txn_amt ELSE '0.00' END AS debit_amt, CASE WHEN UPPER(txnType) = 'C' THEN txn_amt ELSE '0.00' END AS credit_amt, txn_bal FROM bank_account_statement WHERE is_map = '0' AND txnType='C' AND txn_desc LIKE '%SIELZ%' AND NOT EXISTS (SELECT 1 FROM ( SELECT dscrptn AS match_value FROM fin_banking_imports UNION SELECT reference AS match_value FROM fin_banking_imports ) f WHERE f.match_value IN (txn_desc, txn_id) )";
                                                $query = "SELECT id, acc_no, txn_date, pstdDate, txn_desc, txn_id, cheque_no, txnType, is_map, CASE WHEN UPPER(txnType) = 'C' THEN 'Credit' WHEN UPPER(txnType) = 'D' THEN 'Debit' ELSE txnType END AS txn_type_nm, CASE WHEN UPPER(txnType) = 'D' THEN txn_amt ELSE '0.00' END AS debit_amt, CASE WHEN UPPER(txnType) = 'C' THEN txn_amt ELSE '0.00' END AS credit_amt, txn_bal FROM bank_account_statement b WHERE is_map = '0' AND txnType='C' AND txn_desc LIKE '%SIELZ%' AND NOT EXISTS (SELECT 1       FROM fin_banking_imports f WHERE TRIM(UPPER(COALESCE(f.dscrptn, ''))) = TRIM(UPPER(COALESCE(b.txn_desc, ''))) OR TRIM(UPPER(COALESCE(f.reference, ''))) = TRIM(UPPER(COALESCE(b.txn_desc, ''))) OR TRIM(UPPER(COALESCE(f.dscrptn, ''))) = TRIM(UPPER(COALESCE(b.txn_id, ''))) OR TRIM(UPPER(COALESCE(f.reference, ''))) = TRIM(UPPER(COALESCE(b.txn_id, ''))))";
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
        </div>
    </section>
</div>
<?php require_once('../../../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/Common_JS/function.js"></script>
<script>
    logo_url = "<?php echo SITE_URL; ?>/basic/settings/images/logo2.png";

    // All Activity
    var sub_sub_module = "Statement";
    var sub_sub_module2 = "API Imported Bank Statement";
    var module_dtls = "finance/bank_payment/statement_mapping/my_statement.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

    // Global Query 
    var globalQuery = '';
    var pageName = 'My_Bank_Statement';

    $(document).ready(function() {
        /*const formatDate = date => {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');

            return `${year}-${month}-${day}`;
        };

        const today = new Date();
        const fromDate = new Date();

        // From Date = Today - 3 months
        fromDate.setMonth(fromDate.getMonth() - 3);

        // Default values
        $('#from_date').val(formatDate(fromDate));
        $('#to_date').val(formatDate(today));

        function updateDateLimit() {
            const from = new Date($('#from_date').val() + 'T00:00:00');
            const to = new Date($('#to_date').val() + 'T00:00:00');

            if (!isNaN(from)) {
                const maxTo = new Date(from);
                maxTo.setFullYear(maxTo.getFullYear() + 1);

                $('#to_date').attr({
                    min: formatDate(from),
                    max: formatDate(maxTo > today ? today : maxTo)
                });
            }

            if (!isNaN(to)) {
                const minFrom = new Date(to);
                minFrom.setFullYear(minFrom.getFullYear() - 1);

                $('#from_date').attr({
                    min: formatDate(minFrom),
                    max: formatDate(to)
                });
            }
        }

        updateDateLimit();*/

        $('#from_date, #to_date').on('change', function() {
            //updateDateLimit();
            load_data('', 0);
        });
    });

    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const key = 'bank_statement_' + pageName + '_' + id;
            const storedVal = sessionStorage.getItem(key);
            if (storedVal) {
                if ($(this).hasClass('select2')) {
                    $(this).val(storedVal).trigger('change');
                } else {
                    $(this).val(storedVal);
                }
            }
        });

        var page_current = 'bank_statement_' + pageName;
        var currentPage = sessionStorage.getItem(page_current) || 0;
        load_data(currentPage, 0);

        $(".fields").on('change keyup', function() {
            const id = $(this).attr('id');
            const val = $(this).val();
            const key = 'bank_statement_' + pageName + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });

    $(document).on('click', '.check-map', function(e) {
        e.preventDefault();

        const button = $(this);
        const mapId = button.data('map-id');
        const url = button.attr('href');

        $.ajax({
            type: 'POST',
            url: 'action.php',
            data: {
                action: 'checkMapStatus',
                map_id: mapId
            },
            dataType: 'json',

            success: function(response) {
                if (response.status === 'success') {
                    window.open(url, '_blank');
                } else {
                    alert(response.message);
                    // reload the current page
                    window.location.reload();
                }
            },

            error: function(xhr) {
                console.log(xhr.responseText);
                alert('Something went wrong. Please try again later.');
            }
        });
    });
</script>
<!-- Load data -->
<script src="<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/Common_JS/function.js"></script>
<script>
    function load_data(current, start) {
        var page_current = 'bank_statement_' + pageName;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val();
        var query = "<?php echo $query; ?>";

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var accunt = $('#accunt').val();
        var vrtual_accut = $('#vrtual_accut').val();
        var txn_id = $('#txn_id').val();
        var cheque_no = $('#cheque_no').val();
        var txn_type = $('#txn_type').val();
        var search = $('#search').val().trim();

        if (from_date !== '' && to_date !== '') {
            query += ` AND DATE(txn_date ) BETWEEN '${from_date}' AND '${to_date}'`;
        }

        if (vrtual_accut !== '') {
            query += ` AND txn_desc LIKE '%/${vrtual_accut}/%'`;
        }

        query += addFilter('acc_no', accunt);
        query += addFilter('txn_id', txn_id);
        query += addFilter('cheque_no', cheque_no);
        query += addFilter('UPPER(txnType)', txn_type);

        if (search !== '') {
            query += ` AND (txn_id LIKE '%${search}%' OR cheque_no LIKE '%${search}%' OR txn_desc LIKE '%${search}%' OR (CASE WHEN txnType = 'C' THEN 'CREDIT' WHEN txnType = 'D' THEN 'DEDIT' ELSE txnType END) LIKE '%${search}%' OR (CASE WHEN UPPER(txnType) = 'D' THEN txn_amt ELSE '0.00' END) LIKE '%${search}%' OR (CASE WHEN UPPER(txnType) = 'C' THEN txn_amt ELSE '0.00' END) LIKE '%${search}%' OR txn_bal LIKE '%${search}%' OR DATE_FORMAT(txn_date, '%d-%m-%Y %H:%i:%s') LIKE '%${search}%' OR DATE_FORMAT(txn_date, '%d-%m-%Y') LIKE '%${search}%' OR DATE_FORMAT(pstdDate, '%d-%m-%Y %H:%i:%s') LIKE '%${search}%')`;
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
            sortby = " ORDER BY `txn_date` DESC";
        }

        if (field) {
            query += sorting(field);
        }

        query += sortby;
        globalQuery = query;
        // alert(query)
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/get_virtual_credit_map_list.php",
            method: "POST",
            data: {
                query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start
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

    const excel_url = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/bank_statement_excel.php";
    const excel_name = 'bank_statement_excel_' + Date.now() + '.csv';
    const pdf_url = "<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/bank_statement_pdf.php";
    const tab = '';
</script>
<script src="<?php echo SITE_URL; ?>/basic/finance/bank_payment/statement_mapping/Common_JS/filter.js"></script>