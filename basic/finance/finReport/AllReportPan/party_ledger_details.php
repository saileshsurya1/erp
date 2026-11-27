<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('getReportAmountSp.php');

if (session_id() == "") {
    session_start();
}

$db = new Dbfunctions($con);

$source_ids_json = isset($_POST['source_ids_json']) ? $_POST['source_ids_json'] : '';
$pan_number = isset($_POST['pan_number']) ? $_POST['pan_number'] : 'Details';

$fdate = '1999-12-31';
$tdate = date('Y-m-d');

$is_ajax = isset($_POST['ajax_request']) && $_POST['ajax_request'] == '1';

if (empty($source_ids_json)) {
    die("<h3 style='color:red; text-align:center;'>No Party Data Provided. Please go back and try again.</h3>");
}

// 1. Fetch Transactions and Chart Summary Array from Backend
$dataPayload = $db->getPartyLedgerTransactions($con, $source_ids_json, $fdate, $tdate);
$transactions = $dataPayload['transactions'];
$chartSummary = $dataPayload['summary'];

// 2. Dynamically Fetch the correct Party Name
$partyName = "Unknown Party";
$roles_array = json_decode($source_ids_json, true);

if (is_array($roles_array)) {
    foreach ($roles_array as $type => $id) {
        $id = mysqli_real_escape_string($con, $id);

        $lnkQuery = mysqli_query($con, "SELECT lnkwith FROM fin_grouping_subtype WHERE id='$type'");
        $lnkwith = "";
        if ($lnkQuery && $row = mysqli_fetch_assoc($lnkQuery)) {
            $lnkwith = trim($row['lnkwith']);
        }

        if ($type == 1 && $partyName == "Unknown Party") {
            $res = mysqli_query($con, "SELECT supplier_name FROM prj_supplier WHERE id='$id'");
            if ($res && $row = mysqli_fetch_assoc($res)) $partyName = $row['supplier_name'];
        } else if ($type == 2 && $partyName == "Unknown Party") {
            $res = mysqli_query($con, "SELECT vendor_name FROM prj_vendor WHERE id='$id'");
            if ($res && $row = mysqli_fetch_assoc($res)) $partyName = $row['vendor_name'];
        } else if ($type == 3 && $partyName == "Unknown Party") {
            $res = mysqli_query($con, "SELECT transport_name FROM prj_transport WHERE id='$id'");
            if ($res && $row = mysqli_fetch_assoc($res)) $partyName = $row['transport_name'];
        } else if (($lnkwith == 'fin_customers' || $lnkwith == 'fin_customer') && $partyName == "Unknown Party") {
            $res = mysqli_query($con, "SELECT companynm FROM fin_customers WHERE id='$id'");
            if ($res && $row = mysqli_fetch_assoc($res)) $partyName = $row['companynm'];
        } else if ($partyName == "Unknown Party") {
            $res = mysqli_query($con, "SELECT companynm FROM prj_creditor WHERE id='$id'");
            if ($res && $row = mysqli_fetch_assoc($res)) $partyName = $row['companynm'];
        }
    }
}

// 3. Generate Stylish "Registered For" Badges perfectly synced with Chart Colors
$colorPalette = ['#007bff', '#ffc107', '#17a2b8', '#e83e8c', '#6f42c1'];
$registered_badges_html = '';
$colorIndex = 0;

foreach ($chartSummary as $headName => $summaryData) {
    $color = $colorPalette[$colorIndex % count($colorPalette)];
    $registered_badges_html .= '<span class="label-stylish" style="background-color:' . $color . ';"><i class="fa-solid fa-tag"></i> ' . htmlspecialchars($headName) . '</span>';
    $colorIndex++;
}

// =================================================================================
// HTML GENERATORS FOR AJAX AND PAGE LOAD
// =================================================================================

function generateTableBody($transactions, $db)
{
    $html = '';
    if (!empty($transactions)) {
        $running_balance = 0;
        $sl_no = 1;
        foreach ($transactions as $tx) {
            $cr = (float)$tx['cr'];
            $dr = (float)$tx['dr'];
            $running_balance += ($cr - $dr);

            $cr_fmt = method_exists($db, 'formatIndianCurrencySP') ? $db->formatIndianCurrencySP($cr, '1') : number_format($cr, 2);
            $dr_fmt = method_exists($db, 'formatIndianCurrencySP') ? $db->formatIndianCurrencySP($dr, '1') : number_format($dr, 2);
            $bal_fmt = method_exists($db, 'formatIndianCurrencySP') ? $db->formatIndianCurrencySP($running_balance, '1') : number_format($running_balance, 2);
            $date_disp = date('d-m-Y', strtotime($tx['tx_date']));

            $row_style = ($tx['extra_details'] == 'Opening Balance (Brought Forward)') ? 'background-color:#e8f4f8; font-weight:bold;' : '';

            $html .= "<tr style='{$row_style}'>";
            $html .= "<td class='text-center vlnSp'>{$sl_no}</td>";
            $html .= "<td class='text-center vlnSp'>" . htmlspecialchars($tx['from_head']) . "</td>";
            $html .= "<td class='text-center vlnSp'>" . htmlspecialchars($tx['ref_no']) . "</td>";
            $html .= "<td class='text-center vlnSp'>" . htmlspecialchars($tx['extra_details']) . "</td>";
            $html .= "<td class='text-center vlnSp'>{$date_disp}</td>";
            $html .= "<td class='text-right vlnSp val-positive'>{$cr_fmt}</td>";
            $html .= "<td class='text-right vlnSp val-negative'>{$dr_fmt}</td>";
            $html .= "<td class='text-right vlnSp fw-bold'>{$bal_fmt}</td>";
            $html .= "</tr>";
            $sl_no++;
        }
    } else {
        $html .= "<tr><td colspan='8' class='text-center text-danger' style='padding:20px; font-weight:bold;'>No Transaction History Found.</td></tr>";
    }
    return $html;
}

function generateSidePanel($summary, $db)
{
    $html = '';

    // 1. Calculate Grand Totals First!
    $grand_cr = 0;
    $grand_dr = 0;
    $grand_bal = 0;

    foreach ($summary as $data) {
        $grand_cr += (float)$data['cr'];
        $grand_dr += (float)$data['dr'];
        $grand_bal += (float)$data['bal'];
    }

    // Format Grand Totals
    $g_cr_fmt = method_exists($db, 'formatIndianCurrencySP') ? $db->formatIndianCurrencySP($grand_cr, '1') : number_format($grand_cr, 2);
    $g_dr_fmt = method_exists($db, 'formatIndianCurrencySP') ? $db->formatIndianCurrencySP($grand_dr, '1') : number_format($grand_dr, 2);
    $g_bal_fmt = method_exists($db, 'formatIndianCurrencySP') ? $db->formatIndianCurrencySP($grand_bal, '1') : number_format($grand_bal, 2);
    $g_bal_color = ($grand_bal >= 0) ? '#1e7e34' : '#dc3545';

    // Add Grand Total Card at the Top of the List
    $html .= '<li class="list-group-item" style="background-color:#e8f4f8; border: 2px solid #bce8f1; margin-bottom: 10px; border-radius: 4px;">';
    $html .= '<h4 class="list-group-item-heading text-center" style="color:#337ab7; font-weight:bold; text-transform:uppercase;">Overall Balance</h4>';
    $html .= '<p class="list-group-item-text" style="margin-top:8px;">';
    $html .= '<span class="text-success fw-bold">Total Cr: ' . $g_cr_fmt . '</span><br>';
    $html .= '<span class="text-danger fw-bold">Total Dr: ' . $g_dr_fmt . '</span><br>';
    $html .= '<hr style="margin:5px 0; border-top:1px solid #bce8f1;">';
    $html .= '<span style="font-size:18px; font-weight:bold; color:' . $g_bal_color . ';">Net Bal: ' . $g_bal_fmt . '</span>';
    $html .= '</p></li>';

    // 2. Output the Individual Types below it
    $colorPalette = ['#007bff', '#ffc107', '#17a2b8', '#e83e8c', '#6f42c1'];
    $colorIndex = 0;

    foreach ($summary as $head => $data) {
        $color = $colorPalette[$colorIndex % count($colorPalette)];
        $cr_fmt = method_exists($db, 'formatIndianCurrencySP') ? $db->formatIndianCurrencySP($data['cr'], '1') : number_format($data['cr'], 2);
        $dr_fmt = method_exists($db, 'formatIndianCurrencySP') ? $db->formatIndianCurrencySP($data['dr'], '1') : number_format($data['dr'], 2);
        $bal_fmt = method_exists($db, 'formatIndianCurrencySP') ? $db->formatIndianCurrencySP($data['bal'], '1') : number_format($data['bal'], 2);
        $bal_color = ($data['bal'] >= 0) ? '#1e7e34' : '#dc3545';

        $html .= '<li class="list-group-item" style="border-left: 5px solid ' . $color . '; margin-bottom: 5px; border-radius: 4px;">';
        $html .= '<h5 class="list-group-item-heading" style="color:#333; font-weight:bold; margin-bottom:5px;">' . $head . '</h5>';
        $html .= '<p class="list-group-item-text" style="margin-top:2px;">';
        $html .= '<span class="text-success fw-bold" style="font-size:12px;">Cr: ' . $cr_fmt . '</span><br>';
        $html .= '<span class="text-danger fw-bold" style="font-size:12px;">Dr: ' . $dr_fmt . '</span><br>';
        $html .= '<span style="font-size:14px; font-weight:bold; color:' . $bal_color . ';">Bal: ' . $bal_fmt . '</span>';
        $html .= '</p></li>';
        $colorIndex++;
    }
    return $html;
}

if ($is_ajax) {
    $response = [
        'table_html' => generateTableBody($transactions, $db),
        'side_panel' => generateSidePanel($chartSummary, $db),
        'chart_data' => $chartSummary
    ];
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Ledger Dashboard - <?php echo htmlspecialchars($pan_number); ?></title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            padding: 20px;
            background-color: #f4f6f9;
        }

        /* Dashboard Container Cards */
        .dashboard-card {
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .top-header {
            border-top: 4px solid #337ab7;
            border-radius: 5px;
            padding: 15px 20px;
        }

        /* Stylish Badges */
        .label-stylish {
            display: inline-block;
            padding: 6px 14px;
            margin-right: 8px;
            border-radius: 20px;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Table Styling */
        .table-custom {
            background: #fff;
            width: 100% !important;
            margin-bottom: 0;
        }

        .table-custom thead th {
            background-color: #337ab7;
            color: #fff;
            text-align: center;
            border-bottom: none !important;
        }

        .vlnSp {
            vertical-align: middle !important;
        }

        .val-positive {
            color: #1e7e34;
            font-weight: bold;
        }

        .val-negative {
            color: #dc3545;
            font-weight: bold;
        }

        /* DataTable UI Polishing */
        .dataTables_wrapper .row:first-child {
            margin-bottom: 15px;
        }

        .dataTables_wrapper .row:last-child {
            margin-top: 15px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
        }

        /* Charts */
        .chart-container {
            position: relative;
            height: 320px;
            width: 100%;
            margin-top: 15px;
        }

        /* Custom Checkbox Legend Styling */
        .custom-legend {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 15px;
            gap: 15px;
        }

        .custom-legend label {
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            font-size: 13px;
            font-weight: bold;
            color: #555;
            background: #f8f9fa;
            padding: 5px 12px;
            border-radius: 4px;
            border: 1px solid #ddd;
            transition: 0.2s;
        }

        .custom-legend label:hover {
            background: #e2e6ea;
        }

        .custom-legend input[type="checkbox"] {
            margin: 0;
            margin-right: 8px;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="container-fluid">

        <input type="hidden" id="hidden_json" value="<?php echo htmlspecialchars($source_ids_json, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="hidden" id="hidden_pan" value="<?php echo htmlspecialchars($pan_number, ENT_QUOTES, 'UTF-8'); ?>">

        <div class="row">
            <div class="col-md-12">
                <div class="dashboard-card top-header">
                    <div class="row">
                        <div class="col-md-8">
                            <h3 style="margin:0; color:#333;"><strong>Party Name:</strong> <?php echo htmlspecialchars($partyName); ?></h3>
                        </div>
                        <div class="col-md-4 text-right">
                            <h3 style="margin:0; color:#333;"><strong>PAN No:</strong> <?php echo htmlspecialchars($pan_number); ?></h3>
                        </div>
                        <div class="col-lg-12">
                            <p style="margin:0; font-size:16px; padding-top: 5px;">
                                <strong>Registered For:</strong> &nbsp;
                                <?php echo $registered_badges_html; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-9">
                <div class="dashboard-card">
                    <table id="ledgerTable" class="table table-bordered table-striped table-hover table-custom">
                        <thead>
                            <tr>
                                <th>Sl. No</th>
                                <th>From Head</th>
                                <th>Reference Number</th>
                                <th>Extra Details</th>
                                <th>Date</th>
                                <th>Credit Amount</th>
                                <th>Debit Amount</th>
                                <th>Closing Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php echo generateTableBody($transactions, $db); ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-3">
                <div class="panel panel-primary" style="box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <div class="panel-heading text-center" style="font-weight:bold; font-size:16px;">
                        <i class="fa fa-money-bill-wave"></i> Summary Balances
                    </div>
                    <ul class="list-group" id="sidePanelContainer" style="padding: 10px; background: #fdfdfd;">
                        <?php echo generateSidePanel($chartSummary, $db); ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top: 10px;">
            <div class="col-md-6">
                <div class="dashboard-card">
                    <h4 class="text-center" style="color:#555; margin-bottom:5px;"><strong>Volume per Group (Cr + Dr)</strong></h4>
                    <div class="chart-container">
                        <canvas id="pieChart"></canvas>
                    </div>
                    <div id="pieLegendContainer" class="custom-legend"></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dashboard-card">
                    <h4 class="text-center" style="color:#555; margin-bottom:5px;"><strong>Credit vs Debit by Group</strong></h4>
                    <div class="chart-container">
                        <canvas id="barChart"></canvas>
                    </div>
                    <div id="barLegendContainer" class="custom-legend"></div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

    <script>
        function formatIndCurrency(num) {
            return Number(num).toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        var table;
        var pieChartInstance = null;
        var barChartInstance = null;
        var initialChartData = <?php echo json_encode($chartSummary); ?>;

        function initDataTable() {
            if ($.fn.DataTable.isDataTable('#ledgerTable')) {
                $('#ledgerTable').DataTable().destroy();
            }

            table = $('#ledgerTable').DataTable({
                dom: "<'row'<'col-sm-4'l><'col-sm-4 text-center'B><'col-sm-4'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-5'i><'col-sm-7'p>>",
                buttons: [{
                        extend: 'excelHtml5',
                        text: '<i class="fa-solid fa-file-excel"></i> Excel',
                        className: 'btn btn-success btn-sm'
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fa-solid fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm',
                        orientation: 'landscape'
                    }
                ],
                scrollY: "600px",
                scrollCollapse: true,
                pageLength: 20,
                lengthMenu: [
                    [20,30, 50, 100, -1],
                    [20,30, 50, 100, "All"]
                ],
                ordering: false,
                language: {
                    search: "Filter Rows:"
                }
            });
        }

        function renderCharts(summaryObj) {
            var labels = [];
            var pieData = [];
            var barCrData = [];
            var barDrData = [];

            var bgColors = ['#007bff', '#ffc107', '#17a2b8', '#e83e8c', '#6f42c1'];

            for (var key in summaryObj) {
                labels.push(key);
                pieData.push(parseFloat(summaryObj[key].cr) + parseFloat(summaryObj[key].dr));
                barCrData.push(summaryObj[key].cr);
                barDrData.push(summaryObj[key].dr);
            }

            // PIE CHART
            var ctxPie = document.getElementById('pieChart').getContext('2d');
            if (pieChartInstance) pieChartInstance.destroy();

            pieChartInstance = new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: pieData,
                        backgroundColor: bgColors.slice(0, labels.length),
                        hoverOffset: 10,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    var label = context.label || '';
                                    var item = summaryObj[label];
                                    return [
                                        label + " Breakdown:",
                                        "Credit: ₹" + formatIndCurrency(item.cr),
                                        "Debit: ₹" + formatIndCurrency(item.dr),
                                        "Balance: ₹" + formatIndCurrency(item.bal)
                                    ];
                                }
                            }
                        }
                    }
                }
            });

            var pieLegendHtml = '';
            labels.forEach(function(label, index) {
                var color = bgColors[index % bgColors.length];
                pieLegendHtml += '<label>' +
                    '<input type="checkbox" class="pie-legend-cb" data-index="' + index + '" checked style="accent-color:' + color + ';">' +
                    label + '</label>';
            });
            $('#pieLegendContainer').html(pieLegendHtml);

            // BAR CHART
            var ctxBar = document.getElementById('barChart').getContext('2d');
            if (barChartInstance) barChartInstance.destroy();

            var barColors = ['#28a745', '#dc3545'];
            var barDatasetLabels = ['Credit Amount (+)', 'Debit Amount (-)'];

            barChartInstance = new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                            label: barDatasetLabels[0],
                            data: barCrData,
                            backgroundColor: barColors[0],
                            borderRadius: 4
                        },
                        {
                            label: barDatasetLabels[1],
                            data: barDrData,
                            backgroundColor: barColors[1],
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            var barLegendHtml = '';
            barDatasetLabels.forEach(function(label, index) {
                var color = barColors[index];
                barLegendHtml += '<label>' +
                    '<input type="checkbox" class="bar-legend-cb" data-dataset="' + index + '" checked style="accent-color:' + color + ';">' +
                    label + '</label>';
            });
            $('#barLegendContainer').html(barLegendHtml);
        }

        $(document).on('change', '.pie-legend-cb', function() {
            var index = $(this).data('index');
            pieChartInstance.toggleDataVisibility(index);
            pieChartInstance.update();
        });

        $(document).on('change', '.bar-legend-cb', function() {
            var datasetIndex = $(this).data('dataset');
            var meta = barChartInstance.getDatasetMeta(datasetIndex);
            meta.hidden = !$(this).is(':checked');
            barChartInstance.update();
        });

        $(document).ready(function() {
            initDataTable();
            renderCharts(initialChartData);
        });
    </script>

</body>

</html>