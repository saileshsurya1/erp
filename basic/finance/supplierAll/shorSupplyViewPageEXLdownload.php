<?php
require_once('../../config.php'); // your DB connection

header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=short_supply_invoice.csv");
header("Pragma: no-cache");
header("Expires: 0");

$output = fopen("php://output", "w");

// ==== Step 1: Fetch your data (reuse your existing logic) ====
$parentMRNid = $_GET['parentMRN'] ? $_GET['parentMRN'] : '';
$smrnID = $_GET['smrn'] ? $_GET['smrn'] : '';

$challan_no = $challan_dt = $supplier_name = $suplr_addr = $supl_gst = $pname = $spname = '';
$organisation = $fulladdr = $org_gst = $unique_id = $Mainchallan_dt = $po_no = '';
$totinvoiceAmnt = $tcs_amountShsupply = 0;

// Use your original queries here to populate above variables like:
$shmrnCrDate = '';
$sqlsmrn = mysqli_query($con, "SELECT * FROM prj_smrn WHERE id='$smrnID'");
while ($row3 = mysqli_fetch_object($sqlsmrn)) {
    $shmrnCrDate = date('d-m-Y', strtotime($row3->created_on));
}

// Fetch Parent Invoice Details
$invQueryDt = mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier` WHERE `mrnid`='$parentMRNid'");
$invFetch = mysqli_fetch_object($invQueryDt);
if ($invFetch) {
    $mymrn = $invFetch->mrnid;
    $ParentMRNsInvId = $invFetch->id;
    $org_id = $invFetch->org_id;
    $po_no = $invFetch->po_no;
    $userdt = $invFetch->created_on;
    $suplr_id = $invFetch->suplr_id;
    $Mainchallan_dt = $invFetch->challan_dt;
    $Mainchallan_dt = date('d-m-Y', strtotime($Mainchallan_dt));
    $Maindispatch_dt = $invFetch->challan_dt;
    $Maindispatch_dt = date('d-m-Y', strtotime($Maindispatch_dt));
    $challan_no = $invFetch->challan_no;
    $dispatch_dt = $invFetch->dispatch_dt;
    $is_tcs = $invFetch->is_tcs;
    $subtypes = $invFetch->subtypes;
    $tcstot = $invFetch->tcstot;
    $tcsprcnt = $invFetch->tcsprcnt;
    $mrn_attachment = $invFetch->voucher_doc;
}
// Fetch short supply Invoice Details
$invQueryDt2 = mysqli_query($con, "SELECT  x.suplr_inv_id, x.smrn_id, x.id, x.totinvoiceAmnt, x.invNo, x.suplr_id, x.org_id, x.prj_id, x.sprj_id, x.smrn_dt, x.challan_dt, x.created_by, x.created_dt, x.status, x.stageNo,  x.is_tcs,x.tcs_types, x.tcs_prcnt, x.tcs_amount, a.organisation, b.pname, c.spname, d.fullname, e.supplier_name FROM `fin_inv_proc_supplier_SHMRN` x LEFT JOIN prj_organisation a ON (x.org_id = a.id) LEFT JOIN prj_project b ON (x.prj_id = b.id) LEFT JOIN prj_subproject c ON (x.sprj_id = c.id) LEFT JOIN prj_supplier e ON (x.suplr_id = e.id) LEFT JOIN mstr_emp d ON (x.created_by = d.id)  WHERE x.smrn_id = '$smrnID'");
$invFetch2 = mysqli_fetch_object($invQueryDt2);
if ($invFetch2) {
    $ShupplyInvid = $invFetch2->id;
    $invNo = $invFetch2->invNo;
    $suplr_id = $invFetch2->suplr_id;
    $org_idSHMRN = $invFetch2->org_id;
    $prj_id = $invFetch2->prj_id;
    $sprj_id = $invFetch2->sprj_id;
    $smrn_dt = $invFetch2->smrn_dt;
    $smrn_dt = date('d-m-Y', strtotime($smrn_dt));
    $challan_dt = $invFetch2->challan_dt;
    $challan_dt = date('d-m-Y', strtotime($challan_dt));
    $status = $invFetch2->status;
    $stageNo = $invFetch2->stageNo;
    $created_by = $invFetch2->created_by;
    $totinvoiceAmnt = $invFetch2->totinvoiceAmnt;
    $organisation = $invFetch2->organisation;
    $pname = $invFetch2->pname;
    $spname = $invFetch2->spname;
    $supplier_name = $invFetch2->supplier_name;
    $is_tcsShsupply = $invFetch2->is_tcs;
    $tcs_typesShsupply = $invFetch2->tcs_types;
    $tcs_prcntShsupply = $invFetch2->tcs_prcnt;
    $tcs_amountShsupply = $invFetch2->tcs_amount ? $invFetch2->tcs_amount : 0;
    $supl_gst = $suplr_addr = "";
    $qry0 = mysqli_query($con, "SELECT sup_tin_no, supplier_address FROM prj_supplier WHERE id='$suplr_id'");
    $qry0res = mysqli_fetch_object($qry0);
    if ($qry0res) {
        $supl_gst = $qry0res->sup_tin_no;
        $suplr_addr = $qry0res->supplier_address;
    }
}
// Fetch MRN Details
$query = "SELECT  a.`unique_id` FROM `prj_mrn` x JOIN `prj_dispatch` a ON x.`inv_no` = a.`inv_no` WHERE x.`status` = '1' AND x.`id` = '$mymrn'";
$result = mysqli_query($con, $query) or die(mysqli_error($con));
$fet = mysqli_fetch_object($result);
if ($fet) {
    $unique_id = $fet->unique_id; // transit referance number : as per the manage mrn view page 
}

$po_array = array();
$po_qry = mysqli_query($con, "SELECT DISTINCT( y.`ref_po_no`) AS ref_po_no FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$challan_no' AND x.`suplr_name_id` = '$suplr_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$unique_id' AND x.`status` = '1' GROUP BY y.`pr_no`");
while ($ft_po = mysqli_fetch_object($po_qry)) {
    $po_array[] = trim($ft_po->ref_po_no);
}
$po_string = trim(implode(",", $po_array));
$pos_no = isset($po_array[0]) ? $po_array[0] : "";

$org_gst = $addrs_1 = $addrs_2 = $addrs_3 = "";

$gstQuery = "SELECT y.gst_no as org_gst, y.addrs_1, y.addrs_2, y.addrs_3 FROM prj_po_order x JOIN pur_address y ON x.bill_addrss_id = y.id WHERE x.po_no = '$po_no'";

$gstt = mysqli_query($con, $gstQuery);
$fe = mysqli_fetch_object($gstt);
if ($fe) {
    $org_gst = $fe->org_gst;
    $addrs_1 = $fe->addrs_1;
    $addrs_2 = $fe->addrs_2;
    $addrs_3 = $fe->addrs_3;
}

$fulladdr = trim("$addrs_1, $addrs_2, $addrs_3");

// ==== Step 2: Output CSV ====

fputcsv($output, ['Short Supply MRN Supplier Invoice']);
fputcsv($output, []);

fputcsv($output, ['Main Invoice No.:', $challan_no, '', 'Organisation Name:', $organisation]);
fputcsv($output, ['Invoice Date:', $challan_dt, '', 'Organisation Address:', $fulladdr]);
fputcsv($output, ['Supplier Name:', $supplier_name, '', 'Organisation GST No.:', $org_gst]);
fputcsv($output, ['Supplier Address:', $suplr_addr, '', 'Transit Reference No.:', $unique_id]);
fputcsv($output, ['Supplier GST No.:', $supl_gst, '', 'Main MRN Date:', $Mainchallan_dt]);
fputcsv($output, ['Project Name:', $pname, '',         'PO No.:', $po_no]);
fputcsv($output, ['Sub-Project Name:', $spname]);
fputcsv($output, []);

// ==== Step 3: Line Items ====
fputcsv($output, ['Orginal MRN Supplier Invoice with Matched Material Details']);
fputcsv($output, []);

// === Step 4: Write Table Headers ===
fputcsv($output, ['Sl', 'Type', 'Description', 'HSN', 'UOM', 'QTY Billed', 'QTY Actual', 'Rate', 'Amount', 'IGST (%)', 'CGST (%)', 'SGST (%)', 'GST Amount', 'Total']);

// === Step 4: Fetch and write material rows ===
$i = 1;
$materialQuery = mysqli_query($con, "SELECT * FROM fin_inv_proc_meterial WHERE status = '1' AND inv_supplier_id = '$ParentMRNsInvId' AND qty_billed > 0") or die(mysqli_error($con));


while ($row = mysqli_fetch_object($materialQuery)) {
    $acttotal = $row->qty_actual * $row->rate;
    $totacttotal += $acttotal;

    // GST Calculation
    if ($row->igst > 0) {
        $totgst = ($acttotal * $row->igst) / 100;
    } elseif ($row->cgst > 0 && $row->sgst > 0) {
        $totgst = ($acttotal * ($row->cgst + $row->sgst)) / 100;
    } else {
        $totgst = 0;
    }
    $totactgst += $totgst;

    // Fetch description if numeric
    if (is_numeric($row->descp)) {
        $sqlq = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE status = '1' AND id = '$row->descp'") or die(mysqli_error($con));
        if ($rowq = mysqli_fetch_object($sqlq)) {
            $row->descp = $rowq->subtypenm;
        }
    }

    $gstamnt = $row->igstamnt + $row->cgstamnt + $row->sgstamnt;
    $gstotls += $row->gstamnt;
    $gst_rate = $row->igst + $row->cgst + $row->sgst;

    // Type-based calculations
    if ($row->type == 0) {
        if ($row->igst != 0 || $row->cgst != 0 || $row->sgst != 0) {
            $totam -= $row->total;
            $totls -= $row->totl;
            $gstotls -= $row->gstamnt;
        } else {
            $otherdeduction += $row->total;
        }
    } else {
        $totam += $row->total;
        $totls += $row->totl;
    }

    $trtype = ($row->type == 1) ? 'CR' : 'DR';

    fputcsv($output, [
        $i++,
        $trtype,
        $row->descp,
        $row->hsn,
        $row->uom,
        $row->qty_billed,
        $row->qty_actual,
        $row->rate,
        $row->total,
        $row->igst,
        $row->cgst,
        $row->sgst,
        $gstamnt,
        $row->totl,
    ]);
}

// === Step 5: Write Totals Row ===
fputcsv($output, []);
fputcsv($output, [
    '',
    '',
    '',
    '',
    '',
    '',
    '',
    'Total Amount:',
    number_format($totam, 2),
    '',
    '',
    '',
    number_format($gstotls, 2),
    number_format($totls, 2)
]);

// === Step 6: TCS Summary ===
$is_tcs = 0;
$tcsprcnt = 0;
$tcstot = 0;
$subtypes = '';

$parentQuery = mysqli_query($con, "SELECT * FROM fin_inv_proc_supplier WHERE id = '$ParentMRNsInvId'");
if ($parent = mysqli_fetch_object($parentQuery)) {
    $is_tcs = $parent->is_tcs;
    $tcsprcnt = $parent->tcsprcnt;
    $tcstot = $parent->tcstot;
    $subtypes = $parent->subtypes;
}

$tcs_category = '----';
if ($is_tcs == '1' && $subtypes != '') {
    $getbmsqr = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE status = '1' AND id='$subtypes'");
    if ($fthbms = mysqli_fetch_object($getbmsqr)) {
        $tcs_category = $fthbms->subtypenm;
    }
}

fputcsv($output, []);
fputcsv($output, [
    'Is TCS Applicable:',
    $is_tcs == '1' ? 'Yes' : 'No',
    'TCS Category:',
    $tcs_category,
    'TCS Percentage:',
    $is_tcs == '1' ? $tcsprcnt . '%' : '---',
    'TCS Value:',
    number_format($tcstot, 2)
]);

// === Step 7: Add Value / GST / TCS / Total Comparison Table ===
fputcsv($output, []);
fputcsv($output, ['Billed vs Actual vs Difference Table']);

$billed = $actual = $diff = ['val' => 0, 'gst' => 0, 'tcs' => 0, 'tot' => 0];

// Fetch values
$sql = "SELECT billed_val, billed_gst, billed_tcs, billed_tot, actl_val, actl_gst, actl_tcs, actl_tot, diff_val, diff_gst, diff_tcs, diff_tot 
        FROM fin_inv_proc_supplier_tcs 
        WHERE status='1' AND sup_id='$ParentMRNsInvId'";
$sqz = mysqli_query($con, $sql) or die(mysqli_error($con));

if ($rz = mysqli_fetch_assoc($sqz)) {
    $billed = [
        'val' => $rz['billed_val'],
        'gst' => $rz['billed_gst'],
        'tcs' => $rz['billed_tcs'],
        'tot' => $rz['billed_tot']
    ];
    $actual = [
        'val' => $rz['actl_val'],
        'gst' => $rz['actl_gst'],
        'tcs' => $rz['actl_tcs'],
        'tot' => $rz['actl_tot']
    ];
    $diff = [
        'val' => $rz['diff_val'],
        'gst' => $rz['diff_gst'],
        'tcs' => $rz['diff_tcs'],
        'tot' => $rz['diff_tot']
    ];
}

// Output headers
$headerRow = [''];
$headerRow[] = 'Value';
$headerRow[] = 'GST';
if ($is_tcs == '1') {
    $headerRow[] = 'TCS';
}
$headerRow[] = 'Total';
fputcsv($output, $headerRow);

// Output rows
$rows = ['Billed' => $billed, 'Actual' => $actual, 'Difference' => $diff];
foreach ($rows as $label => $data) {
    $row = [$label];
    $row[] = number_format($data['val'], 2);
    $row[] = number_format($data['gst'], 2);
    if ($is_tcs == '1') {
        $row[] = number_format($data['tcs'], 2);
    }
    $row[] = number_format($data['tot'], 2);
    fputcsv($output, $row);
}


// === Step 6: Short Supply MRN Supplier Invoice ===
fputcsv($output, []);
fputcsv($output, ['Short Supply MRN Supplier Invoice']);
fputcsv($output, ['Short Supply Invoice No:', $invNo, '', 'Short Supply MRN Date:', $shmrnCrDate]);

fputcsv($output, []); // empty line before the table
fputcsv($output, ['Type', 'Material Name', 'HSN Code', 'UOM', 'Quantity', 'Rate', 'Amount', 'IGST', 'CGST', 'SGST', 'GST Amount', 'Total Amount']);

$totAmountWithoutGSt = 0;
$gstTotalAmnt = 0;
$withgstTotalAmnt = 0;

$query692 = mysqli_query($con, "SELECT * FROM `fin_inv_proc_meterial_shmrn` WHERE shmrn_inv_id = '$ShupplyInvid'");
while ($fet = mysqli_fetch_object($query692)) {
    $totAmountWithoutGSt += $fet->actual_total;
    $gstTotalAmnt += $fet->actual_totl_gstAmnt;
    $withgstTotalAmnt += $fet->actual_grandTotl;

    $type = ($fet->type == '1') ? "CR" : (($fet->type == '0') ? "DR" : "--");
    $igst = ($fet->actual_igst == 0) ? '--' : 'IGST@ ' . $fet->actual_igst . '%';
    $cgst = ($fet->actual_cgst == 0) ? '--' : 'CGST@ ' . $fet->actual_cgst . '%';
    $sgst = ($fet->actual_sgst == 0) ? '--' : 'SGST@ ' . $fet->actual_sgst . '%';

    fputcsv($output, [
        $type,
        ucwords(strtolower($fet->descp)),
        $fet->hsn,
        $fet->uom,
        $fet->actual_qty,
        $fet->actual_rate,
        $fet->actual_total,
        $igst,
        $cgst,
        $sgst,
        $fet->actual_totl_gstAmnt,
        $fet->actual_grandTotl
    ]);
}

// === Totals row
fputcsv($output, []);
fputcsv($output, [
    '',
    '',
    '',
    '',
    '',
    'Grand Total:',
    number_format($totAmountWithoutGSt, 2),
    '',
    '',
    'GST Total & Grand Total:',
    number_format($gstTotalAmnt, 2),
    number_format($withgstTotalAmnt, 2)
]);

// === TCS row
$tcs_category_sh = '----';
if ($is_tcsShsupply == '1') {
    $getbmsqr = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE `status`='1' AND id='$tcs_typesShsupply'");
    if ($fthbms = mysqli_fetch_object($getbmsqr)) {
        $tcs_category_sh = $fthbms->subtypenm;
    }
}

fputcsv($output, [
    'Is TCS Applicable:',
    $is_tcsShsupply == '1' ? 'Yes' : 'No',
    'TCS Category:',
    $tcs_category_sh,
    'TCS Percentage:',
    $is_tcsShsupply == '1' ? $tcs_prcntShsupply . '%' : '---',
    'TCS Value:',
    number_format($tcs_amountShsupply, 2)
]);

// === Final Short Supply Billed Summary
$GrandTotalofShmrnSupInvoice = $withgstTotalAmnt;
if ($is_tcsShsupply == '1') {
    $GrandTotalofShmrnSupInvoice += $tcs_amountShsupply;
}

fputcsv($output, []);
$shortSupplyHeader = ['', 'Value', 'GST'];
if ($is_tcsShsupply == '1') $shortSupplyHeader[] = 'TCS';
$shortSupplyHeader[] = 'Total';
fputcsv($output, $shortSupplyHeader);

$row = ['Short Supply Billed', number_format($totAmountWithoutGSt, 2), number_format($gstTotalAmnt, 2)];
if ($is_tcsShsupply == '1') $row[] = number_format($tcs_amountShsupply, 2);
$row[] = number_format($GrandTotalofShmrnSupInvoice, 2);
fputcsv($output, $row);
// === Step 7: Short Supply Supplier Invoice Approval Trail ===
fputcsv($output, []);
fputcsv($output, ['Short Supply Supplier Invoice Approval Trail']);
fputcsv($output, []);
fputcsv($output, ['Sl.NO', 'Stage Remark', 'Action By', 'Message/Instructions', 'Date', 'Time', 'IP Address']);

$i = 1;
$msgqr = mysqli_query($con, "SELECT x.*, y.fullname 
    FROM fin_inv_proc_supplier_history_shmrn x 
    LEFT JOIN mstr_emp y ON (x.created_by = y.id) 
    WHERE shmrn_inv_id = '$ShupplyInvid' 
    ORDER BY x.id ASC");

while ($getmsg = mysqli_fetch_object($msgqr)) {
    $approveTime = $getmsg->created_dt;
    $newTime = date('h:i A', strtotime($approveTime));
    $newDate = date('d-m-Y', strtotime($approveTime));

    fputcsv($output, [
        $i++,
        $getmsg->remark ?: 'Not Available',
        $getmsg->fullname,
        $getmsg->descp,
        $newDate,
        $newTime,
        $getmsg->ip_address
    ]);
}




fclose($output);
exit;
