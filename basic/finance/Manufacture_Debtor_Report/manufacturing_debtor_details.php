<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
require_once('../dbFunctions.php');
require_once('manufacturing_debtor_calculation_ajax.php');

$db = new Dbfunctions($con);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<title>Manufacturing Debtor Details : Suryam Group</title>

<?php



$sessionid = $_SESSION['ERP_SESS_ID'];
$cust_id = isset($_GET['cust_id']) ? (int)$_GET['cust_id'] : 0;

if (!$cust_id) {
    echo "<script>alert('Invalid Request');</script>";
    echo '<script>history.back()</script>';
    exit;
}

$fetchSql = mysqli_query($con, "SELECT id, companynm, cust_status FROM fin_customers WHERE id='$cust_id' LIMIT 1");
$row = $fetchSql ? mysqli_fetch_object($fetchSql) : null;
$customer_name = $row->companynm ?? '';


$creditLimitDetails = getDebtorCreditLimitDetails($con, $cust_id);
$credit_limit = (float)($creditLimitDetails['amount'] ?? 0);
$closingBalance = getDebitCreditBalanceValue($con, $cust_id);
$inprocessAmount = getInprocessAmountValue($con, $cust_id);
$customer_balance = ($credit_limit + $closingBalance) - $inprocessAmount;
?>
<style>
    .wrapped-text {
        word-wrap: break-word;
        max-width: 200px;
    }

    .custom-tooltip.bs-tooltip-top .tooltip-arrow::before {
        border-top-color: #4a4a4a;
    }

    .custom-tooltip.bs-tooltip-top {
        background-color: #4a4a4a;
        color: #f1f1f1;
        border-radius: 8px;
        font-size: 14px;
        padding: 10px 15px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.15);
    }

    .custom-tooltip .tooltip-inner {
        background-color: transparent;
    }
</style>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Manufacturing Debtor Details
                    <span class="float-right list_icon mt-1">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excel(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excel(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="#" onclick="history.back()"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <input id="ledger_customer_id" value="<?php echo $cust_id; ?>" type="hidden" />

        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Debtor Summary</h5>
            </div>
            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <label>Credit Limit:</label>
                        <b style="color:#0056b3"><?php echo number_format($credit_limit, 2); ?> Cr</b>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <label>Debit/Credit Balance:</label>
                            <b style="color:blue"><?php echo formatDrCrValue($closingBalance); ?></b>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <label>Inprocess Amount:</label>
                        <b style="color:brown"><?php echo number_format($inprocessAmount, 2); ?> Dr</b>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <label>Customer Balance:</label>
                        <b style="color:green"><?php echo formatCustomerBalanceValue($customer_balance); ?></b>
                    </div>
                </div>
            </div>
        </div> 

        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Debit/Credit Balance</h5>
                <button type="button" class="btn btn-sm btn-success" id="viewLedgerBtn" onclick="toggleLedgerSection()"><i class="fa-solid fa-eye"></i> View</button>
            </div>
            <div class="panel-body p-2" id="ledgerSection" style="display: none;">
                <div class="row mb-2">
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <label>From Date:</label>
                        <input type="date" class="form-control" id="from_date_ledger" name="from_date_ledger">
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <label>To Date:</label>
                        <input type="date" class="form-control" id="to_date_ledger" name="to_date_ledger">
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-primary" onclick="loadLedgerDetails()" style="margin-top: 22px;"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height: 500px; overflow-y: auto;" id="ledgerTableBody">
                    <div class="alert alert-info" style="margin-bottom:0;">Select date range and click Filter to load Debit/Credit Balance data</div>
                </div>
            </div>
        </div>

        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Inprocess Amount (Debtor)</h5>
            </div>
            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height: 500px; overflow-y: auto;" id="inprocessTableBody">
                    <div class="alert alert-info" style="margin-bottom:0;">Inprocess Amount (Debtor) is loading...</div>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
    $(document).ready(function() {
        loadInprocessDetails();
    });

    let ledgerSectionOpened = false;

    function toggleLedgerSection() {
        const section = $('#ledgerSection');
        const btn = $('#viewLedgerBtn');

        if (section.is(':visible')) {
            section.slideUp();
            btn.removeClass('btn-danger').addClass('btn-success');
            btn.html('<i class="fa-solid fa-eye"></i> View');
        } else {
            section.slideDown();
            btn.removeClass('btn-success').addClass('btn-danger');
            btn.html('<i class="fa-solid fa-eye-slash"></i> Close');

            if (!ledgerSectionOpened) {
                ledgerSectionOpened = true;
                setDefaultDateRange();
                loadLedgerDetails();
            }
        }
    }

    function setDefaultDateRange() {
        const today = new Date();
        const oneMonthAgo = new Date();
        oneMonthAgo.setDate(today.getDate() - 30);

        const toDate = today.toISOString().split('T')[0];
        const fromDate = oneMonthAgo.toISOString().split('T')[0];

        $('#to_date_ledger').val(toDate);
        $('#from_date_ledger').val(fromDate);
    }

    function loadLedgerDetails() {
        const custId = $('#ledger_customer_id').val() || '<?php echo (int)$cust_id; ?>';
        if (!custId) return;

        const fromDate = $('#from_date_ledger').val();
        const toDate = $('#to_date_ledger').val();

        if (!fromDate || !toDate) {
            $('#ledgerTableBody').html('<div class="alert alert-warning">Please select both From Date and To Date</div>');
            return;
        }

        $('#ledgerTableBody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/util.php",
            type: "POST",
            data: {
                action: "showledgerstmt",
                cust_id: custId,
                from_date: fromDate,
                to_date: toDate,
                orgns: 1000
            },
            success: function(res) {
                $('#ledgerTableBody').html(res);
                setTimeout(function() {
                    $('#ledgerTableBody').find('button, a').filter(function() {
                        return $(this).text().trim().match(/pdf|excel|print/i);
                    }).hide();
                }, 100);
            },
            error: function(xhr, status, error) {
                $('#ledgerTableBody').html('<div class="alert alert-danger">Error loading Debit/Credit Balance: ' + error + '</div>');
            }
        });
    }

    function loadInprocessDetails() {
        const custId = $('#ledger_customer_id').val() || '<?php echo (int)$cust_id; ?>';
        if (!custId) return;

        $('#inprocessTableBody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/dd_crm/panel/do_details/searching_data.php",
            type: "POST",
            dataType: "json",
            data: {
                Inprocess_Amount: custId
            },
            success: function(resp) {
                if (!resp || !resp.success) {
                    $('#inprocessTableBody').html('<div class="alert alert-info">No Inprocess Amount (Debtor) records found.</div>');
                    return;
                }

                const records = Array.isArray(resp.records) ? resp.records : [];
                const totalAmount = parseFloat(resp.total_inprocessamt || 0);

                if (!records.length) {
                    renderInprocessTable([], [], totalAmount);
                    return;
                }

                const doIds = records.map(function(item) {
                    return parseInt(item.do_id, 10) || 0;
                }).filter(function(id) {
                    return id > 0;
                });

                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/dd_crm/panel/do_details/searching_data.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        do_extra: doIds
                    },
                    success: function(extraRows) {
                        renderInprocessTable(records, Array.isArray(extraRows) ? extraRows : [], totalAmount);
                    },
                    error: function() {
                        renderInprocessTable(records, [], totalAmount);
                    }
                });
            },
            error: function(xhr, status, error) {
                $('#inprocessTableBody').html('<div class="alert alert-danger">Error loading Inprocess Amount (Debtor): ' + error + '</div>');
            }
        });
    }

    function renderInprocessTable(records, extraRows, totalAmount) {
        const detailsById = {};
        (extraRows || []).forEach(function(row) {
            detailsById[String(row.id)] = row;
        });

        let html = '<table class="table table-hover table-bordered" style="margin-bottom:0;" width="100%">';
        html += '<thead>';
        html += '<tr class="info">';
        html += '<th style="text-align:center;">S/N</th>';
        html += '<th style="text-align:center;">DO No</th>';
        html += '<th style="text-align:center;">Customer Name</th>';
        html += '<th style="text-align:center;">Created On</th>';
        html += '<th style="text-align:right;">Amount</th>';
        html += '</tr>';
        html += '</thead>';
        html += '<tbody>';

        let runningTotal = 0;

        if (!records.length) {
            html += '<tr><td colspan="5" style="text-align:center;">No records found</td></tr>';
        } else {
            records.forEach(function(item, index) {
                const detail = detailsById[String(item.do_id)] || {};
                const amount = parseFloat(item.amount || 0);
                runningTotal += amount;

                html += '<tr>';
                html += '<td style="text-align:center;">' + (index + 1) + '</td>';
                html += '<td style="text-align:center;">' + (detail.so_no || item.do_id || '') + '</td>';
                html += '<td style="text-align:center;">' + (detail.companynm || '') + '</td>';
                html += '<td style="text-align:center;">' + (detail.created_on || '') + '</td>';
                html += '<td style="text-align:right;">&#8377;' + amount.toFixed(2) + '</td>';
                html += '</tr>';
            });
        }

        const finalTotal = records.length ? totalAmount : totalAmount;
        html += '<tr class="warning">';
        html += '<td colspan="4" style="text-align:right;"><strong>Total</strong></td>';
        html += '<td style="text-align:right;"><strong>&#8377;' + (parseFloat(finalTotal || runningTotal) || 0).toFixed(2) + '</strong></td>';
        html += '</tr>';
        html += '</tbody>';
        html += '</table>';

        $('#inprocessTableBody').html(html);
    }

    function download_excel(type) {
        const custId = $('#ledger_customer_id').val() || '<?php echo (int)$cust_id; ?>';
        if (!custId) {
            return;
        }

        const fromDate = $('#from_date_ledger').val();
        const toDate = $('#to_date_ledger').val();

        if (type === 1) {
            let url = 'manufacturing_debtor_details_pdf.php?cust_id=' + encodeURIComponent(custId);
            if (fromDate) url += '&from_date=' + encodeURIComponent(fromDate);
            if (toDate) url += '&to_date=' + encodeURIComponent(toDate);
            window.open(url, '_blank');
            return;
        }

        if (type === 2) {
            let url = 'manufacturing_debtor_details_excel.php?cust_id=' + encodeURIComponent(custId);
            if (fromDate) url += '&from_date=' + encodeURIComponent(fromDate);
            if (toDate) url += '&to_date=' + encodeURIComponent(toDate);
            window.open(url, '_blank');
        }
    }
</script>

<?php require_once('../../new_footer.php'); ?>
