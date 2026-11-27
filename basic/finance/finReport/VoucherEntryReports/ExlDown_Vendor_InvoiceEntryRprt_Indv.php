<?php
ob_start();
require_once('../../../config.php');
if (session_id() == "") {
    session_start();
}

function shownamefromidAlt($con, $fieldname, $table, $where)
{
    $qry = "SELECT $fieldname FROM $table WHERE $where LIMIT 1";
    $result = $con->query($qry);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row[$fieldname];
    }
    return '';
}

// --- Collect subtype names ---
$SubtypnmArray = [];
$getSubTypQuery = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE `status`='1'");
while ($row = mysqli_fetch_assoc($getSubTypQuery)) {
    $SubtypnmArray[] = $row['subtypenm'];
}

// Validate type
if (!isset($_GET['type'])) {
    http_response_code(400);
    echo "Missing type parameter";
    exit;
}

$type = (int) $_GET['type'];

if ($type === 0) {
    // Single vendor
    $suplrId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($suplrId <= 0) {
        http_response_code(400);
        echo "Missing or invalid vendor ID";
        exit;
    }

    $VendorNameRaw = shownamefromidAlt($con, 'vendor_name', 'prj_vendor', "id='$suplrId'");
    $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $VendorNameRaw);

    // Safe vendor ID for SQL
    $extraConditoino = " AND x.vendornm = '$suplrId'";
} elseif ($type === 1) {
    // All Suppliers with Date Range
    $fdate = isset($_GET['fdate']) ? $_GET['fdate'] : '';
    $tdate = isset($_GET['tdate']) ? $_GET['tdate'] : '';

    // Validate date format (YYYY-MM-DD)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fdate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tdate)) {
        http_response_code(400);
        echo "Invalid date format, expected YYYY-MM-DD";
        exit;
    }

    $safeName = 'All_Vendor_Report_' . $fdate . '_to_' . $tdate;

    $extraConditoino = " AND DATE(h.created) BETWEEN STR_TO_DATE('" . mysqli_real_escape_string($con, $fdate) . "', '%Y-%m-%d') AND STR_TO_DATE('" . mysqli_real_escape_string($con, $tdate) . "', '%Y-%m-%d')";
} else {
    http_response_code(400);
    echo "Invalid type parameter";
    exit;
}

// Generate unique filename
$baseFilename = $safeName;
$outFilename = $baseFilename . '.csv';


$tmpDir = sys_get_temp_dir();
$tmpPath = $tmpDir . DIRECTORY_SEPARATOR . $outFilename;
$file = fopen($tmpPath, 'w');
if ($file === false) {
    http_response_code(500);
    echo "Unable to create temporary file for export.";
    exit;
}
fwrite($file, "\xEF\xBB\xBF");



$headers = ['Voucher Date', 'Voucher Type Name', 'Reference Number', 'Reference Date', 'Voucher Number', 'Ledger Name', 'Ledger Amount', 'Ledger Amount Dr/Cr', 'Cost Centre/Classes', 'Voucher Narration'];
fputcsv($file, $headers);

// Main invoices

$mainSql = "SELECT x.id AS InvoiceId, x.cdt as CreatedDate, x.userdt as VoucherDate, x.invno, x.vendornm, x.totalamount, x.is_tds, x.trs, x.empcode, x.tprs, x.trspamnt, x.org, o.organisation, x.billstate, p.gst_no as orgGst, y.vendor_name, y.tin_no as VendorGSt, y.bilstate as vendorState,y.vendor_address, h.id,h.remark FROM fin_voucher x LEFT JOIN prj_vendor y ON x.vendornm = y.id LEFT JOIN prj_organisation o ON (o.id = x.org) LEFT JOIN pur_address p ON (p.sid=x.billstate AND p.org_id=x.org AND p.addrss_type='Billing Address' AND p.status='1') LEFT JOIN ( SELECT fh.* FROM fin_voucher_history fh INNER JOIN ( SELECT voucher_id, MAX(id) AS max_id FROM fin_voucher_history WHERE status = 1 GROUP BY voucher_id ) latest ON fh.id = latest.max_id ) h ON h.voucher_id = x.id WHERE x.status = '1' $extraConditoino ORDER BY x.cdt ASC  ";

$mainInvQuery = mysqli_query($con, $mainSql);
if (!$mainInvQuery) {
    fputcsv($file, ["ERROR", "SQL error: " . mysqli_error($con)]);
    fclose($file);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $outFilename . '"');
    readfile($tmpPath);
    unlink($tmpPath);
    exit;
}
if (mysqli_num_rows($mainInvQuery) > 0) {
    $slNo = 1;
    while ($rowQuery1 = mysqli_fetch_object($mainInvQuery)) {
        $InvoiceId        = $rowQuery1->InvoiceId;
        $vendor_name      = $rowQuery1->vendor_name ?? '';
        $vnd_tin_no       = $rowQuery1->VendorGSt ? $rowQuery1->VendorGSt : '';
        $vendorState      = $rowQuery1->vendorState ?? '';
        $vendor_address   = $rowQuery1->vendor_address ?? '';
        $CretedByid   = $rowQuery1->empcode ?? '';
        $VoucherDate   = $rowQuery1->VoucherDate ?? '';
        $CreatedDate   = $rowQuery1->CreatedDate ?? '';
        $invno   = $rowQuery1->invno ?? '';
        $totalamount   = $rowQuery1->totalamount ?? '';



        $is_tds          = $rowQuery1->is_tds;
        $trs             = $rowQuery1->trs;
        $tprs            = $rowQuery1->tprs;
        $trspamnt        = $rowQuery1->trspamnt;


        $finlApproveRemarks     = $rowQuery1->remark ?? '';


        $org_gst    = $rowQuery1->orgGst ? $rowQuery1->orgGst : '';
        $org_state  = $rowQuery1->billstate;

        $vndGstSlice = substr($vnd_tin_no, 0, 2);
        $orggstSlice = substr($org_gst, 0, 2);

        if ($org_gst != '' || $vnd_tin_no != '') {
            if ($org_state != $vendorState) {
                $PurType = 'Interstate  Purchase @ ';
                $PurType2 = 'IGST ';
            } else {
                $PurType = 'Intrastate Purchase @ ';
                $PurType2 = 'CGST & SGST ';
            }
            $isIGST = ($org_state != $vendorState);
        } else {
            if ($orggstSlice != $vndGstSlice) {
                $PurType = 'Interstate  Purchase @ ';
                $PurType2 = 'IGST ';
            } else {
                $PurType = 'Intrastate Purchase @ ';
                $PurType2 = 'CGST & SGST ';
            }
            $isIGST = ($orggstSlice != $vndGstSlice);
        }


        $createNarration = '';
        $sqlforCrNr = mysqli_query($con,  "SELECT remark  FROM fin_voucher_history  WHERE fin_inv_sup_id = '$InvoiceId' AND status ='0' AND created_by ='$CretedByid'  ORDER BY id ASC LIMIT 1");

        if ($sqlforCrNr && mysqli_num_rows($sqlforCrNr) > 0) {
            $createNarration = mysqli_fetch_object($sqlforCrNr)->remark ?? '';
        }

        if ($createNarration === '') {
            $fallbackQuery = mysqli_query($con, "SELECT descpp  FROM fin_voucher  WHERE id = '$InvoiceId' LIMIT 1");
            if ($fallbackQuery && mysqli_num_rows($fallbackQuery) > 0) {
                $createNarration = mysqli_fetch_object($fallbackQuery)->descpp ?? '';
            }
        }


        $sumCgst = $sumSgst = $sumIgst = $sumGross = 0;



        $detailsQuery = mysqli_query($con, "SELECT `id`, `voucher_id`, `subproj`, `bm`, `wnm`, `qty`, `rt`, `amnt`, `igst`, `igstamnt`, `cgst`, `cgstamnt`, `sgst`, `sgstamnt`, `totl`, `date`, `created_by`, `status` FROM `fin_voucher_details` WHERE voucher_id = '$InvoiceId' ORDER BY id ASC ");

        if ($detailsQuery) {

            // -------------------------------
            // CORRECTED NEW GST GROUPING
            // -------------------------------
            $gstGroups = [];

            while ($rowQuery2 = mysqli_fetch_object($detailsQuery)) {

                $sbprjId = $rowQuery2->subproj;

                // Unique GST key (correct)
                if ($rowQuery2->igst > 0) {
                    $gstKey = "IGST_" . $rowQuery2->igst;
                } else {
                    $gstKey = "CGST_" . $rowQuery2->cgst . "_SGST_" . $rowQuery2->sgst;
                }

                if (!isset($gstGroups[$gstKey])) {
                    $gstGroups[$gstKey] = [
                        'igstPercent' => $rowQuery2->igst,
                        'cgstPercent' => $rowQuery2->cgst,
                        'sgstPercent' => $rowQuery2->sgst,
                        'igstTotal' => 0,
                        'cgstTotal' => 0,
                        'sgstTotal' => 0,
                        'items' => []
                    ];
                }

                // Store items (same as old output)
                $gstGroups[$gstKey]['items'][] = [
                    'workName' => $rowQuery2->wnm,
                    'qty'   => $rowQuery2->qty,
                    'rate'  => $rowQuery2->rt,
                    'amnt'  => $rowQuery2->amnt,
                    'totl'  => $rowQuery2->totl
                ];

                // Add tax totals
                $gstGroups[$gstKey]['igstTotal'] += $rowQuery2->igstamnt;
                $gstGroups[$gstKey]['cgstTotal'] += $rowQuery2->cgstamnt;
                $gstGroups[$gstKey]['sgstTotal'] += $rowQuery2->sgstamnt;
            }


            // -------------------------------
            // PRINT ITEMS (same old style)
            // -------------------------------
            $first = true;
            foreach ($gstGroups as $grp) {


                foreach ($grp['items'] as $item) {

                    if ($first) {
                        $sbprjName = shownamefromidAlt($con, 'spname', 'prj_subproject', "id='$sbprjId'");
                        fputcsv($file, [
                            $VoucherDate,
                            'JOURNAL',
                            $invno,
                            $VoucherDate,
                            $invno,
                            $item['workName'],
                            $item['amnt'],
                            'DR',
                            $sbprjName,
                            $createNarration
                        ]);
                        $first = false;
                    } else {
                        fputcsv($file, [
                            '',
                            '',
                            '',
                            '',
                            '',
                            $item['workName'],
                            $item['amnt'],
                            'DR',
                            '',
                            ''
                        ]);
                    }
                }
            }


            // -------------------------------
            // GROUPED GST SUMMARY (FIXED)
            // -------------------------------
            $gstSummary = [
                "IGST" => [],
                "CGST" => [],
                "SGST" => []
            ];

            // Group totals
            foreach ($gstGroups as $grp) {

                if ($grp["igstPercent"] > 0) {
                    $p = $grp["igstPercent"];
                    $gstSummary["IGST"][$p] = ($gstSummary["IGST"][$p] ?? 0) + $grp["igstTotal"];
                }

                if ($grp["cgstPercent"] > 0) {
                    $p = $grp["cgstPercent"];
                    $gstSummary["CGST"][$p] = ($gstSummary["CGST"][$p] ?? 0) + $grp["cgstTotal"];
                }

                if ($grp["sgstPercent"] > 0) {
                    $p = $grp["sgstPercent"];
                    $gstSummary["SGST"][$p] = ($gstSummary["SGST"][$p] ?? 0) + $grp["sgstTotal"];
                }
            }

            // Print sorted summary
            foreach (["IGST", "CGST", "SGST"] as $type) {

                if (!empty($gstSummary[$type])) {

                    ksort($gstSummary[$type]); // sort % ascending

                    foreach ($gstSummary[$type] as $percent => $amount) {

                        if ($amount > 0) {
                            fputcsv($file, [
                                '',
                                '',
                                '',
                                '',
                                '',
                                "Input $type " . rtrim(rtrim($percent, '0'), '.') . '%',
                                abs($amount),
                                'DR',
                                '',
                                ''
                            ]);
                        }
                    }
                }
            }
        }



        // Finally, TDS OR TCS
        if ($is_tds == '1') {
            $tdsTypenam = shownamefromidAlt($con, 'subtypenm', 'fin_grouping_subtype', "id='$trs'");
            fputcsv($file, ['', '', '',  '', '',  $tdsTypenam, $trspamnt, 'CR', '', '']);
        }

        fputcsv($file, ['', '', '',  '', '',  $vendor_name, abs($totalamount - $trspamnt) , 'CR', '', '']);


    }
} else {
    fputcsv($file, ["No records found for the selected criteria."]);
}

fclose($file);
if (ob_get_length()) {
    @ob_end_clean();
}
header('Content-Description: File Transfer');
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $outFilename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($tmpPath));
readfile($tmpPath);
@unlink($tmpPath);
exit;
