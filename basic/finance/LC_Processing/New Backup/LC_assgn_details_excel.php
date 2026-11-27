<?php
// File name for the CSV
$filename = "LC_assgn_details_excel.csv";

// Set headers to trigger download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");

// Include necessary files
require_once('../../auth.php');
require_once('../../config.php');

// Suppress error reporting
error_reporting(0);

// Open the file for writing
$file = fopen($filename, "w");

// Define column headers
$lineData = ["SL.NO", "INVOICE DATE", "PARTICULARS", "INVOICED", "LC BALANCE", "PAID", "DUE BALANCE", "STATUS"];
fputcsv($file, $lineData);

if (isset($_GET['query'])) {
    $query = $_GET["query"];
    $lcamnt = $_GET["lcamnt"];
    $lcid = $_GET["lcid"];
    $result = mysqli_query($con, $query);

    $i = 1;
    $pyblc = 0;
    $lcbal = $lcamnt;
    $ttlinvc = 0;
    $ttlpaid = 0;

    while ($fetch = mysqli_fetch_object($result)) {
        $id = $fetch->id;
        $slno = $i++;

        $invoice = mysqli_query($con, "SELECT IPM.unique_id, IPM.po_no, Prj_dis.inv_no, Prj_dis.invc_dte
                                    FROM prj_dispatch_initial_po_material AS IPM
                                    LEFT JOIN prj_dispatch AS Prj_dis ON IPM.unique_id=Prj_dis.unique_id
                                    WHERE IPM.unique_id='" . $fetch->PO_uniq_id . "'");
        $res_invoice = mysqli_fetch_object($invoice);
        $inv_date = date('d-m-Y', strtotime($res_invoice->invc_dte));

        $particular = $res_invoice->inv_no . "(" . $res_invoice->po_no . ")";
        $invcamnt = $fetch->invcamnt;
        $invcamntt = $fetch->invcamnt;

        $lcbal -= $invcamnt;
        $lc_bal = number_format($lcbal, 2);

        $payment_entry = mysqli_query($con, "SELECT lc.payent_id, lc.lc_id, entry.id, entry.bankacc_id, entry.pay_assgn_stat, entry.pay_approval_stat, lcasgn.paid_status
       FROM fin_payment_entry_lc AS lc
       JOIN fin_payment_entry AS entry ON lc.payent_id = entry.id
       JOIN fin_lcasgn_dtls AS lcasgn ON lcasgn.payment_id = entry.id
       WHERE lc.lc_id = '" . $lcid . "'
         AND lcasgn.invcno = '" . $fetch->invcno . "' ");
        $fetch_payment_entry = mysqli_fetch_object($payment_entry);

        if ($payment_entry->num_rows > 0) {
            if ($fetch_payment_entry->pay_assgn_stat == '1' && $fetch_payment_entry->pay_approval_stat == '2' && $fetch_payment_entry->paid_status == '1') {
                $paid = $invcamntt;
            } else {
                $paid = 0;
            }
        } else {
            $paid = 0;
        }
        $paid_amt = number_format($paid, 2);

        $pyblc = $invcamnt - $paid;
        

        if ($fetch->paid_status == 1) {
            $stat = 'Paid';
        } else {
                $stat = 'Unpaid';
        }

        $lineData = [$slno, $inv_date, $particular, $invcamnt, $lc_bal, $paid_amt, $pyblc, $stat];
        fputcsv($file, $lineData);
    }
}

// Close the file
fclose($file);

// Output the file to the browser
readfile($filename);

// Delete the file
unlink($filename);
exit();
?>
