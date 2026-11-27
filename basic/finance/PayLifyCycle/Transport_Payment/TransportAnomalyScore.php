<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
require_once('../../../approvalmatrixfunction.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
?>
<title>Transporter Payment Lifecycle Management : Suryam Group</title>
<?php
$sessionid    = $_SESSION['ERP_SESS_ID'];

$val_tab_list = $_GET['tab_list'] ?? '';
if ($val_tab_list != '') {
    if ($val_tab_list == 'live_tab') $acive_class1 = 'active';
    else $acive_class1 = '';
} else {
    $acive_class = 'active';
}

$all     = mysqli_query($con, "SELECT p.`id` FROM `prj_transport` p WHERE p.`status` ='1'");
$tot_all = mysqli_num_rows($all);
?>

<style>
    .table-responsive {
        max-height: calc(100vh - 150px);
        overflow-x: auto;
        overflow-y: auto;
        width: 100%;
        position: relative;
    }

    .table-responsive::-webkit-scrollbar {
        height: 8px;
        width: 8px;
        background: #f1f1f1;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .table-responsive thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background-color: #e1e0e0;
    }

    #listing_tab {
        width: 100%;
        table-layout: auto;
    }

    .table td,
    .table th {
        padding: 8px;
        text-align: center;
    }

    @media (max-width: 768px) {
        #listing_tab {
            display: table;
        }

        #listing_tab th,
        #listing_tab td {
            display: table-cell;
        }
    }

    @media (max-width: 480px) {
        .table-responsive {
            overflow-x: auto;
        }
    }

    .side {
        display: flex;
        justify-content: flex-end;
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
        max-height: 287px;
        overflow: auto;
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

    #showledgerstmtdiv {
        max-height: 400px;
        overflow-y: auto;
    }

    #showledgerstmtdiv thead th {
        position: sticky;
        top: 0;
        background: #d0d1d3;
        color: white;
        z-index: 10;
    }

    #showledgerstmtdiv tfoot th {
        position: sticky;
        bottom: 0;
        background: #f0f8ff;
        z-index: 2;
    }
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                <h4 class="alert-success my-1 p-1 text-center">Transporter Report</h4>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 px-2">
                            <ul class="nav nav-tabs" id="tab">
                                <li class="<?= $acive_class ?? '' ?>">
                                    <a href="TransportAnomalyScore.php" aria-expanded="true">
                                        All <span class="badge"><?php echo $tot_all; ?></span>
                                    </a>
                                </li>
                            </ul>
                            <input type="hidden" name="menuid" id="menuid" value="">
                        </div>
                        <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                            <div class="list_icon text-right mr-1">
                                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                                    data-original-title="Download PDF" onclick="download_excel(1);">
                                    <i class="fa-solid fa-file-pdf" style="color:#c12f2f;"></i>
                                </a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                                    data-original-title="Download Excel" onclick="download_excel(2)">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                                </a> -->
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="from_date" class="form-control"
                                                    id="from_date" placeholder="From Date"
                                                    onchange="load_data('',0)" value="">
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="to_date" class="form-control"
                                                    id="to_date" placeholder="To Date"
                                                    onchange="load_data('',0)" value="">
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <!-- FIX: name and id both use trnsprtId consistently -->
                                                <select name="trnsprtId" class="form-control select2"
                                                    id="trnsprtId" onChange="load_data('', 0)">
                                                    <option value="">-- Transporter Name --</option>
                                                    <?php
                                                    $fetchpro = mysqli_query($con, "SELECT id, transport_name FROM `prj_transport` WHERE `status` = '1'");
                                                    while ($fetchTransport = mysqli_fetch_object($fetchpro)) { ?>
                                                        <option value="<?php echo $fetchTransport->id; ?>">
                                                            <?php echo $fetchTransport->transport_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="input-group mb-1 custom-search-form">
                                                <input type="text" id="search_input_all" placeholder="Search.."
                                                    class="form-control"
                                                    onkeyup="load_data('', 0);" autocomplete="off">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-primary" type="button">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-0"></div>
                                        <div class="col-lg-2 col-0">
                                            <div style="display:flex;align-items:center;justify-content:space-between;gap:5px;">
                                                <div style="flex-grow:1;">
                                                    <select class="form-control select2" name="state"
                                                        id="maxRows" onChange="load_data('',0);"
                                                        style="width:100%;">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="200">200</option>
                                                        <option value="500">All (Max 500)</option>
                                                    </select>
                                                </div>
                                                <div style="display:flex;gap:4px;">
                                                    <a class="btn btn-bitbucket" onclick="window.location.reload();"
                                                        title="Reload" style="padding:6px 10px;">
                                                        <i class="fa-duotone fa-arrows-rotate"></i>
                                                    </a>
                                                    <div style="position:relative;">
                                                        <span class="table_filtericon"
                                                            style="cursor:pointer;display:block;"
                                                            data-toggle="dropdown"
                                                            aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-filter btn btn-success form-control"
                                                                aria-hidden="true"
                                                                style="width:auto;padding:6px 10px;"></i>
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
                                </div>
                            </div>

                            <div class="panel-body p-0" id="resultDetails">
                                <div class="tab-content">
                                    <div class="tab-pane fade active in" id="tab-info-1">
                                        <div class="table-responsive">
                                            <table class="table table-bordered w-100" id="listing_tab">
                                                <thead class="bg-dark">
                                                    <tr>
                                                        <th class="text-center">Sl. No.</th>
                                                        <th id="s.transport_name" class="text-center sorting">Transporter Name</th>
                                                        <th id="splrCredit" class="text-center sorting">Transporter Credit Limit</th>
                                                        <th class="text-center">Total Pending Payment Request</th>
                                                        <th class="text-center">Pending Journal Expense Request</th>
                                                        <th class="text-center">Pending Adjustment Invoice (Dr) Request</th>
                                                        <th class="text-center">Total Request Amount pending for Banking Import</th>
                                                        <th class="text-center">Total Pending Amount For Assignments</th>
                                                        <th class="text-center">Total Direct Debit Pending Payment</th>
                                                        <th class="text-center">Total Pending Amount</th>
                                                        <th class="text-center">DR/CR Balance</th>
                                                        <th class="text-center">Transporter Balance</th>
                                                        <th class="text-center">Action</th>
                                                        <input type="hidden" id="col" name="col" value="">
                                                        <input type="hidden" id="ord" name="ord" value="desc">
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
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

<!-- Paid Modal -->
<div class="modal fade" id="paidModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Transporter Payment Details</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="paidModalBody"></div>
        </div>
    </div>
</div>

<!-- Source Modal -->
<div class="modal fade" id="sourceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-center" id="source_wise_dtls">Source Wise Details</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="sourceModalBody"></div>
        </div>
    </div>
</div>

<?php require_once('../../../new_footer.php'); ?>

<script>
    // Tooltip init
    $(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });

    $(document).ready(function() {
        load_data();
    });

    // -------------------------------------------------------
    // Table column toggle filter
    // -------------------------------------------------------
    $(document).ready(function() {
        let th = $('#listing_tab th').map(function() {
            return $(this).text().trim();
        }).get().filter(Boolean);

        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label><input type="checkbox" value="${ele}"><span>${ele}</span></label>`;
            }).join('')
        );

        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            if (value === 'all') {
                $('#listing_tab td, #listing_tab th').toggle(status);
                $('.table_column_filter .toggles :checkbox').prop('checked', status);
            } else {
                let idx = th.indexOf(value) + 1;
                $('#listing_tab td:nth-child(' + idx + '), #listing_tab th:nth-child(' + idx + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });

    $(".table_filtericon").click(function() {
        $(".table_column_filter").toggleClass("open");
    });

    // -------------------------------------------------------
    // Sorting
    // -------------------------------------------------------
    $('#listing_tab th.sorting').on("click", function() {
        var col = $('#col').val();
        if ($(this).hasClass('asc')) {
            $('#listing_tab th').removeClass('desc asc');
            $(this).addClass('desc');
            $('#col').val($(this).attr("id"));
            $('#ord').val("desc");
        } else {
            $('#listing_tab th').removeClass('desc asc');
            $(this).addClass('asc');
            $('#col').val($(this).attr("id"));
            $('#ord').val("asc");
        }
        load_data();
    });

    // -------------------------------------------------------
    // Load data via AJAX
    // -------------------------------------------------------
    function load_data(current, start) {
        var limit = $('#maxRows').val();
        var trnsprtId = $('#trnsprtId').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();
        var from_dt = normaliseDate($('#from_date').val());
        var to_dt = normaliseDate($('#to_date').val());

        $.ajax({
            url: "TransportListAjax.php",
            method: "POST",
            data: {
                action: "list_dtls",
                page: current,
                limit: limit,
                start: start,
                col: col,
                ord: ord,
                from_dt: from_dt,
                to_dt: to_dt,
                trnsprtId: trnsprtId,
                searchall: searchall
            },
            beforeSend: function() {
                $('tbody').html(
                    '<tr><td colspan="13" class="text-center"><i class="fa fa-spinner fa-spin fa-2x text-muted"></i></td></tr>'
                );
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('#listing_tab tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                fetch_transportBalances();
            }
        });
    }

    function normaliseDate(val) {
        if (!val) return '';
        var parts = val.replace(/-/g, '/').split('/');
        return parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
    }

    // -------------------------------------------------------
    // Fetch per-transport financial balances
    // -------------------------------------------------------
    function fetch_transportBalances() {
        $('[id^="pendingApproval_"]').each(function() {
            const $el = $(this);
            const transportId = $el.attr('id').split('_')[1];

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
                type: "POST",
                data: {
                    action: 'trnsprtAmountdtls',
                    trnsprtid: transportId
                },
                success: function(res) {
                    var Response;
                    try {
                        Response = JSON.parse(res);
                    } catch (e) {
                        resetTransportCells(transportId);
                        return;
                    }

                    var TotPendingPayReq = Response.TotPendingPayReq ?? 0;
                    var ReqPendingAmountJrnlExp = Response.ReqPendingAmountJrnlExp ?? 0;
                    var ReqPendingAmountAdj = Response.ReqPendingAmountAdj ?? '0';
                    var TotPending4BankImport = Response.TotPending4BankImport ?? '0';
                    var TotPendingPayAssign = Response.TotPendingPayAssign ?? '0';
                    var DirectDebitPendingPay = Response.DirectDebitPendingPay ?? '0';
                    var GrandTotalPending = Response.TotInprocss4Transporter ?? '0';
                    var DR_CR_Balance = Response.debitCrdit ?? '0';
                    var TransportBalance = Response.TransporterBalance ?? '0';

                    // Transport Balance = Credit Limit + TransportBalance
                    var creditLimit = parseFloat($('.crlim_' + transportId).text().replace(/,/g, '')) || 0;

                    
                    var balnceAmntTransport = creditLimit + (parseFloat(TransportBalance) || 0);
                    
                    var balanceDisplay = '';
                    
                    if (balnceAmntTransport < 0) {
                        balanceDisplay = Math.abs(balnceAmntTransport).toFixed(2) + ' DR';
                    } else if (balnceAmntTransport > 0) {
                        balanceDisplay = balnceAmntTransport.toFixed(2) + ' CR';
                    } else {
                        balanceDisplay = '0.00';
                    }
                    //alert(balnceAmntTransport);
                    // FIX: removed reference to undefined `pendingApproval` variable
                    $el.html('<b data-toggle="tooltip" title="(Total Amount Pending – Total Requested)">-</b>');

                    $('.TotPendingPayReq_' + transportId).html('<b>' + TotPendingPayReq + '</b>');
                    $('.ReqPendingAmountJrnlExp_' + transportId).html('<b>' + ReqPendingAmountJrnlExp + '</b>');
                    $('.ReqPendingAmountAdj_' + transportId).html('<b>' + ReqPendingAmountAdj + '</b>');
                    $('.TotPending4BankImport_' + transportId).html('<b>' + TotPending4BankImport + '</b>');
                    $('.TotPendingPayAssign_' + transportId).html('<b>' + TotPendingPayAssign + '</b>');
                    $('.DirectDebitPendingPay_' + transportId).html('<b>' + DirectDebitPendingPay + '</b>');
                    $('.Grandtotal_' + transportId).html('<b>' + GrandTotalPending + '</b>');
                    $('.DR_CR_Balance_' + transportId).html('<b>' + DR_CR_Balance + '</b>');
                    $('.transportBalance_' + transportId).html('<b>' + balanceDisplay + '</b>');
                },
                error: function() {
                    resetTransportCells(transportId);
                }
            });
        });
    }

    function resetTransportCells(transportId) {
        var cells = [
            'TotPendingPayReq_', 'ReqPendingAmountJrnlExp_', 'ReqPendingAmountAdj_',
            'TotPending4BankImport_', 'TotPendingPayAssign_', 'DirectDebitPendingPay_',
            'Grandtotal_', 'DR_CR_Balance_', 'TransportBalance_'
        ];
        cells.forEach(function(prefix) {
            $('.' + prefix + transportId).html('0');
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
</script>

<!-- Activity + Download -->
<script>
    var module = "Finance";
    var sub_module = "Transport Report";
    var module_dtls = "finance/PayLifyCycle/Transport_Payment/TransportAnomalyScore.php";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

    function allActivity(action) {
        $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
            method: 'POST',
            data: {
                module: module,
                sub_module: sub_module,
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid
            },
            success: function(response) {
                console.log('All Activity:', response);
            },
            error: function(xhr, status, error) {
                console.error('Activity AJAX error:', error);
            }
        });
    }

    function download_excel(type) {
        // Collect current filter values — only fields that actually exist on this page
        var from_dt = normaliseDate($('#from_date').val());
        var to_dt = normaliseDate($('#to_date').val());
        var trnsprtId = $('#trnsprtId').val();
        var searchall = $('#search_input_all').val();

        var form = $('<form>', {
            method: 'POST',
            action: 'Transportreportdownload.php',
            target: (type === 1) ? '_blank' : '_self'
        });

        var fields = {
            action: 'download',
            type: type,
            from_dt: from_dt,
            to_dt: to_dt,
            trnsprtId: trnsprtId,
            searchall: searchall
        };

        $.each(fields, function(k, v) {
            form.append($('<input>', {
                type: 'hidden',
                name: k,
                value: v
            }));
        });

        $('body').append(form);
        form[0].submit();
        form.remove();

        allActivity(type === 1 ? 'Download PDF' : 'Download Excel');
    }
</script>