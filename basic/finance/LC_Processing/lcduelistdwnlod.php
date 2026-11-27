<?php
// File name for the CSV
$filename = "LC_DueList.csv";

// Set headers to trigger download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");

// Include necessary files
require_once('../../auth.php');
require_once('../../config.php');

// Suppress error reporting
error_reporting(0);

// ✅ Write directly to output stream instead of creating a file
$file = fopen('php://output', "w");

// Define column headers
$lineData = ["Sl No.", "Organisation", "Loan Type", "Invoice No", "Due Date", "Invoice Date", "Amount", "Supplier", "LC No", "Credit Days", "Status"];
fputcsv($file, $lineData);

if (isset($_GET['type_downld'])) {
    $todaydate = date("Y-m-d");
    $prsntdate = $todaydate;
    $whr = "";

    // Date filter
    if (!empty($_GET['fdt']) && !empty($_GET['tdt'])) {
        $fdt = $_GET['fdt'];
        $tdt = $_GET['tdt'];
        $whr .= " AND CAST(A.invcdt AS DATE) BETWEEN '$fdt' AND '$tdt' ";
        $prsntdate = $fdt;
    }

    $page_type = $_GET['type_downld'];
    $i = 1;

    // ----------------------------
    // ✅ LIVE LIST
    // ----------------------------
    if ($page_type == 'live') {
        $live_result = mysqli_query($con, "
            SELECT A.*, B.splrid, B.cday, Org.organisation, Supl.supplier_name, 
                   LcName.lcnum, LcName.limits_type 
            FROM fin_lcasgn_dtls A 
            LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id 
            LEFT JOIN prj_organisation Org ON B.orgid = Org.id 
            LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id 
            LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id 
            WHERE A.paid_status='0' 
              AND (A.rcrdstatus='0' OR A.rcrdstatus='1') 
              AND B.aprv_status='2' 
              AND A.aprv_status='2' 
              $whr 
            ORDER BY A.id DESC
        ");

        while ($fetch = mysqli_fetch_object($live_result)) {
            // Fetch invoice details
            $invc_no = mysqli_query($con, "
                SELECT inv_no, invc_dte 
                FROM prj_dispatch 
                WHERE unique_id = '" . mysqli_real_escape_string($con, $fetch->PO_uniq_id) . "'
                  AND id = '" . mysqli_real_escape_string($con, $fetch->prj_dispatch_id) . "'
                ORDER BY id DESC LIMIT 1
            ");
            $data_invc_no = mysqli_fetch_object($invc_no);

            $invcno = $data_invc_no->inv_no ?? '';
            $invcdt = $data_invc_no->invc_dte ?? '';
            $duedte = !empty($invcdt) ? date('Y-m-d', strtotime($invcdt . ' + ' . $fetch->cday . ' days')) : '';

            // Status logic
            if ($fetch->rcrdstatus == '0') {
                $stts = ($duedte < date('Y-m-d')) ? "OVERDUE" : "LIVE";
            } elseif ($fetch->rcrdstatus == '1') {
                $stts = "COMPLETE";
            } else {
                $stts = "CANCELLED";
            }

            fputcsv($file, [
                $i++,
                $fetch->organisation,
                $fetch->limits_type,
                $invcno,
                $duedte,
                $invcdt,
                number_format($fetch->invcamnt, 2),
                $fetch->supplier_name,
                $fetch->lcnum,
                $fetch->cday,
                $stts
            ]);
        }

    // ----------------------------
    // ✅ CLOSE LIST
    // ----------------------------
    } elseif ($page_type == 'close') {
        $close_result = mysqli_query($con, "
            SELECT A.*, B.splrid, B.cday, Org.organisation, Supl.supplier_name, 
                   LcName.lcnum, LcName.limits_type
            FROM fin_lcasgn_dtls A
            LEFT JOIN fin_lcasgn B ON A.lcasgnid = B.id
            LEFT JOIN prj_organisation Org ON B.orgid = Org.id
            LEFT JOIN prj_supplier Supl ON B.splrid = Supl.id
            LEFT JOIN fin_lce LcName ON B.lcnumid = LcName.id
            WHERE (A.paid_status='1' OR A.rcrdstatus='2') 
              AND B.aprv_status = '2' 
              $whr
            ORDER BY A.id DESC
        ");

        while ($fetch = mysqli_fetch_object($close_result)) {
            // Fetch invoice details
            $invc_no = mysqli_query($con, "
                SELECT inv_no, invc_dte 
                FROM prj_dispatch 
                WHERE unique_id = '" . mysqli_real_escape_string($con, $fetch->PO_uniq_id) . "'
                  AND id = '" . mysqli_real_escape_string($con, $fetch->prj_dispatch_id) . "'
                ORDER BY id DESC LIMIT 1
            ");
            $data_invc_no = mysqli_fetch_object($invc_no);

            $invcno = $data_invc_no->inv_no ?? '';
            $invcdt = $data_invc_no->invc_dte ?? '';
            $duedte = !empty($invcdt) ? date('Y-m-d', strtotime($invcdt . ' + ' . $fetch->cday . ' days')) : '';

            // Status logic
            if ($fetch->rcrdstatus == '0') {
                $stts = ($duedte < date('Y-m-d')) ? "OVERDUE" : "LIVE";
            } elseif ($fetch->rcrdstatus == '1') {
                $stts = "COMPLETE";
            } else {
                $stts = "CANCELLED";
            }

            fputcsv($file, [
                $i++,
                $fetch->organisation,
                $fetch->limits_type,
                $invcno,
                $duedte,
                $invcdt,
                number_format($fetch->invcamnt, 2),
                $fetch->supplier_name,
                $fetch->lcnum,
                $fetch->cday,
                $stts
            ]);
        }
    }
}

// Close output stream
fclose($file);
exit();
?>
