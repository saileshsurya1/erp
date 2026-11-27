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
    $trnsprtId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($trnsprtId <= 0) {
        http_response_code(400);
        echo "Missing or invalid vendor ID";
        exit;
    }

    $VendorNameRaw = shownamefromidAlt($con, 'transport_name', 'prj_transport', "id='$trnsprtId'");
    $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $VendorNameRaw);

    // Safe vendor ID for SQL
    $extraConditoino = " AND x.transporter = '$trnsprtId'";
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

    $safeName = 'All_Transporter_Report_' . $fdate . '_to_' . $tdate;

    $extraConditoino = " AND DATE(a.updt) BETWEEN STR_TO_DATE('" . mysqli_real_escape_string($con, $fdate) . "', '%Y-%m-%d') AND STR_TO_DATE('" . mysqli_real_escape_string($con, $tdate) . "', '%Y-%m-%d')";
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

// UTF-8 BOM
fwrite($file, "\xEF\xBB\xBF");

// CSV Headers
$headers = [
    'Voucher Date', 'Voucher Type Name', 'Reference Number', 'Reference Date',
    'Voucher Number', 'Ledger Name', 'Ledger Amount', 'Ledger Amount Dr/Cr',
    'Cost Centre/Classes', 'Voucher Narration'
];
fputcsv($file, $headers);

// Main invoice query
$mainSql = "
SELECT a.id AS InvoiceId, a.cdat, a.invtype, a.invno, a.userdate, a.transporter, 
       a.is_rcm_applicable, a.billstate, a.org, a.inv_tot_Amt,
       d.transport_name, d.gstin, d.bilstate,
       sp.spname, a.descpp
FROM transport_entry a  
LEFT JOIN prj_transport d ON a.transporter = d.id
LEFT JOIN prj_subproject sp ON sp.id = a.subproj
WHERE a.status = '1' $extraConditoino
ORDER BY a.updt ASC
";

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

    while ($rowQuery1 = mysqli_fetch_object($mainInvQuery)) {

        $InvoiceId         = $rowQuery1->InvoiceId;
        $transport_name    = $rowQuery1->transport_name ?? '';
        $Trnsport_tin_no   = $rowQuery1->gstin ?? '';
        $TransportState    = $rowQuery1->bilstate ?? '';
        $invno             = $rowQuery1->invno ?? '';
        $totalamount       = $rowQuery1->inv_tot_Amt ?? 0;   // FIXED : wrong property earlier
        $createNarration   = $rowQuery1->descpp ?? '';  // descpp not available in select, remove to avoid undefined notice

        $VoucherDate       = $rowQuery1->userdate ?? '';
        $sbprjName         = $rowQuery1->spname ?? '';

        // FIX: Undefined variables earlier (stateid, org)
        $orgId             = $rowQuery1->org;
        $org_state         = $rowQuery1->billstate;

        // FIX: Correct variable names
        $Org_gst_no = shownamefromidAlt(
            $con,
            "gst_no",
            "pur_address",
            "sid=$org_state AND org_id=$orgId AND addrss_type='Billing Address' AND status='1'"
        );

        $TrnsGstSlice = substr($Trnsport_tin_no, 0, 2);
        $orggstSlice  = substr($Org_gst_no, 0, 2);

        // GST Type Decision
        if ($Org_gst_no != '' && $Trnsport_tin_no != '') {
            $isIGST = ($orggstSlice != $TrnsGstSlice);
        } else {
            $isIGST = ($org_state != $TransportState);
        }

        // Fetch Transport Details
        $detailsQuery = mysqli_query($con,
            "SELECT x.*, y.subtypenm AS ChargeName
             FROM transport_details x
             INNER JOIN fin_grouping_subtype y ON x.transportig_charg = y.id
             WHERE x.trans_inv_id = '$InvoiceId'"
        );

        if ($detailsQuery) {

            $gstGroups = [];

            while ($rowQuery2 = mysqli_fetch_object($detailsQuery)) {

                // GST Key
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

                // Items
                $gstGroups[$gstKey]['items'][] = [
                    'workName' => $rowQuery2->ChargeName,
                    'amnt'     => $rowQuery2->amnt
                ];

                // Tax totals
                $gstGroups[$gstKey]['igstTotal'] += $rowQuery2->igstamnt;
                $gstGroups[$gstKey]['cgstTotal'] += $rowQuery2->cgstamnt;
                $gstGroups[$gstKey]['sgstTotal'] += $rowQuery2->sgstamnt;
            }

            // Print items
            $first = true;
            foreach ($gstGroups as $grp) {
                foreach ($grp['items'] as $item) {

                    if ($first) {
                        fputcsv($file, [
                            $VoucherDate, 'JOURNAL', $invno, $VoucherDate, $invno,
                            $item['workName'], $item['amnt'], 'DR', $sbprjName, $createNarration
                        ]);
                        $first = false;

                    } else {
                        fputcsv($file, ['', '', '', '', '',
                            $item['workName'], $item['amnt'], 'DR', '', ''
                        ]);
                    }
                }
            }

            // GST Summary
            $gstSummary = ["IGST" => [], "CGST" => [], "SGST" => []];

            foreach ($gstGroups as $grp) {
                if ($grp["igstPercent"] > 0) {
                    $gstSummary["IGST"][$grp["igstPercent"]] =
                        ($gstSummary["IGST"][$grp["igstPercent"]] ?? 0)
                        + $grp["igstTotal"];
                }
                if ($grp["cgstPercent"] > 0) {
                    $gstSummary["CGST"][$grp["cgstPercent"]] =
                        ($gstSummary["CGST"][$grp["cgstPercent"]] ?? 0)
                        + $grp["cgstTotal"];
                }
                if ($grp["sgstPercent"] > 0) {
                    $gstSummary["SGST"][$grp["sgstPercent"]] =
                        ($gstSummary["SGST"][$grp["sgstPercent"]] ?? 0)
                        + $grp["sgstTotal"];
                }
            }

            // GST Summary Output
            foreach (["IGST", "CGST", "SGST"] as $type) {
                if (!empty($gstSummary[$type])) {
                    ksort($gstSummary[$type]);
                    foreach ($gstSummary[$type] as $percent => $amount) {
                        if ($amount > 0) {
                            fputcsv($file, [
                                '', '', '', '', '',
                                "Input $type " . rtrim(rtrim($percent, '0'), '.') . '%',
                                abs($amount), 'DR', '', ''
                            ]);
                        }
                    }
                }
            }
        }

        // Transporter (Cr)
        fputcsv($file, ['', '', '', '', '',
            $transport_name, $totalamount, 'CR', '', ''
        ]);

    }

} else {
    fputcsv($file, ["No records found for the selected criteria."]);
}

fclose($file);

if (ob_get_length()) {
    @ob_end_clean();
}

// Output file for download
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
