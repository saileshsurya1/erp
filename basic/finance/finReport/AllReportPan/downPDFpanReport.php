<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('getReportAmountSp.php');
include_once('../../../mpdf/mpdf/mpdf.php'); // Adjust path to mPDF if necessary

if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$db = new Dbfunctions($con);

// 1. Capture GET variables securely (Since JS uses window.open with a query string)
$pan_numb = isset($_GET['pan_numb']) ? mysqli_real_escape_string($con, trim($_GET['pan_numb'])) : '';
$cust_name = isset($_GET['cust_name']) ? mysqli_real_escape_string($con, trim($_GET['cust_name'])) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($con, trim($_GET['search'])) : '';
$sort_field = isset($_GET['sort_field']) ? mysqli_real_escape_string($con, trim($_GET['sort_field'])) : '';
$sort_dir = isset($_GET['sort_dir']) && $_GET['sort_dir'] === 'ASC' ? 'ASC' : 'DESC';
$headType = isset($_GET['headType']) ? mysqli_real_escape_string($con, $_GET['headType']) : 'Universal Ledger Report';

// 2. The Universal CTE (Matches the Listing Page & Excel Exactly)
$base_cte = "
WITH CombinedParties AS (
    SELECT 
        p.id, p.group_subtype, CONVERT(p.supplier_name USING utf8mb4) AS customer_name, 
        COALESCE(NULLIF(TRIM(CONVERT(p.supplier_pan USING utf8mb4)), ''), NULLIF(SUBSTRING(CONVERT(p.sup_tin_no USING utf8mb4), 3, 10), '')) AS final_pan,
        CASE WHEN NULLIF(TRIM(CONVERT(p.supplier_pan USING utf8mb4)), '') IS NULL AND NULLIF(SUBSTRING(CONVERT(p.sup_tin_no USING utf8mb4), 3, 10), '') IS NOT NULL THEN 1 ELSE 0 END AS is_extracted_pan,
        CONVERT(p.sup_tin_no USING utf8mb4) AS gstin, f.subtypenm AS head
    FROM prj_supplier p
    LEFT JOIN fin_grouping_subtype f ON p.group_subtype = f.id
    WHERE p.supplier_name IS NOT NULL AND TRIM(p.supplier_name) != ''
    
    UNION ALL
    
    SELECT 
        p.id, p.group_subtype, CONVERT(p.vendor_name USING utf8mb4) AS customer_name, 
        COALESCE(NULLIF(TRIM(CONVERT(p.vendor_pan USING utf8mb4)), ''), NULLIF(SUBSTRING(CONVERT(p.tin_no USING utf8mb4), 3, 10), '')) AS final_pan,
        CASE WHEN NULLIF(TRIM(CONVERT(p.vendor_pan USING utf8mb4)), '') IS NULL AND NULLIF(SUBSTRING(CONVERT(p.tin_no USING utf8mb4), 3, 10), '') IS NOT NULL THEN 1 ELSE 0 END AS is_extracted_pan,
        CONVERT(p.tin_no USING utf8mb4) AS gstin, f.subtypenm AS head
    FROM prj_vendor p
    LEFT JOIN fin_grouping_subtype f ON p.group_subtype = f.id
    WHERE p.vendor_name IS NOT NULL AND TRIM(p.vendor_name) != ''
    
    UNION ALL
    
    SELECT 
        p.id, p.group_subtype, CONVERT(p.transport_name USING utf8mb4) AS customer_name, 
        COALESCE(NULLIF(TRIM(CONVERT(p.pan USING utf8mb4)), ''), NULLIF(SUBSTRING(CONVERT(p.gstin USING utf8mb4), 3, 10), '')) AS final_pan,
        CASE WHEN NULLIF(TRIM(CONVERT(p.pan USING utf8mb4)), '') IS NULL AND NULLIF(SUBSTRING(CONVERT(p.gstin USING utf8mb4), 3, 10), '') IS NOT NULL THEN 1 ELSE 0 END AS is_extracted_pan,
        CONVERT(p.gstin USING utf8mb4) AS gstin, f.subtypenm AS head
    FROM prj_transport p
    LEFT JOIN fin_grouping_subtype f ON p.group_subtype = f.id
    WHERE p.transport_name IS NOT NULL AND TRIM(p.transport_name) != ''
    
    UNION ALL
    
    SELECT 
        p.id, p.group_subtype, CONVERT(p.companynm USING utf8mb4) AS customer_name, 
        COALESCE(NULLIF(TRIM(CONVERT(p.pan USING utf8mb4)), ''), NULLIF(SUBSTRING(CONVERT(p.gstin USING utf8mb4), 3, 10), '')) AS final_pan,
        CASE WHEN NULLIF(TRIM(CONVERT(p.pan USING utf8mb4)), '') IS NULL AND NULLIF(SUBSTRING(CONVERT(p.gstin USING utf8mb4), 3, 10), '') IS NOT NULL THEN 1 ELSE 0 END AS is_extracted_pan,
        CONVERT(p.gstin USING utf8mb4) AS gstin, f.subtypenm AS head
    FROM prj_creditor p
    LEFT JOIN fin_grouping_subtype f ON p.group_subtype = f.id
    WHERE p.companynm IS NOT NULL AND TRIM(p.companynm) != ''
    
    UNION ALL
    
    SELECT 
        p.id, p.group_subtype, CONVERT(p.companynm USING utf8mb4) AS customer_name, 
        COALESCE(NULLIF(TRIM(CONVERT(p.pan USING utf8mb4)), ''), NULLIF(SUBSTRING(CONVERT(p.gstin USING utf8mb4), 3, 10), '')) AS final_pan,
        CASE WHEN NULLIF(TRIM(CONVERT(p.pan USING utf8mb4)), '') IS NULL AND NULLIF(SUBSTRING(CONVERT(p.gstin USING utf8mb4), 3, 10), '') IS NOT NULL THEN 1 ELSE 0 END AS is_extracted_pan,
        CONVERT(p.gstin USING utf8mb4) AS gstin, f.subtypenm AS head
    FROM fin_customers p
    LEFT JOIN fin_grouping_subtype f ON p.group_subtype = f.id
    WHERE p.companynm IS NOT NULL AND TRIM(p.companynm) != ''

    UNION ALL
    
    SELECT 
        p.id, 78 as group_subtype, CONVERT(p.fullname USING utf8mb4) AS customer_name, 
        NULLIF(TRIM(CONVERT(q.statutory_pan_no USING utf8mb4)), '') AS final_pan,
        0 AS is_extracted_pan,
        NULL AS gstin, f.subtypenm AS head
    FROM mstr_emp p 
    INNER JOIN hr_employee_service_register q ON (p.contact = q.contact_no AND p.gender = q.gender)
    LEFT JOIN fin_grouping_subtype f ON f.id = 78
    WHERE p.fullname IS NOT NULL AND TRIM(p.fullname) != ''
),
ConsolidatedView AS (
    SELECT 
        MAX(customer_name) AS Party_Name,
        COALESCE(final_pan, 'Not Available') AS PAN_Card_Number,
        MAX(is_extracted_pan) AS Is_Extracted_Pan,
        COALESCE(NULLIF(TRIM(MAX(gstin)), ''), 'Not Available') AS GSTIN_Number,
        GROUP_CONCAT(DISTINCT head SEPARATOR ' | ') AS Head,
        COUNT(DISTINCT group_subtype) AS Type_Count,
        COALESCE(final_pan, CONCAT(head, '_', id)) AS final_grouping_key,
        CONCAT('{', GROUP_CONCAT(CONCAT('\"', group_subtype, '\":\"', id, '\"') SEPARATOR ','), '}') AS source_ids_json
    FROM CombinedParties
    WHERE customer_name IS NOT NULL AND TRIM(customer_name) != ''
    GROUP BY COALESCE(final_pan, CONCAT(head, '_', id))
)
";

// 3. Build Dynamic WHERE Clause
$where = " WHERE 1=1 ";
if ($pan_numb != '') {
    $where .= " AND PAN_Card_Number = '$pan_numb' ";
}
if ($cust_name != '') {
    $where .= " AND PAN_Card_Number = '$cust_name' ";
}
if ($search != '') {
    $where .= " AND (
        Party_Name LIKE '%$search%' OR 
        PAN_Card_Number LIKE '%$search%' OR 
        GSTIN_Number LIKE '%$search%' OR 
        Head LIKE '%$search%'
    )";
}

// 4. Build ORDER BY
$order_by = " ORDER BY Type_Count DESC, Party_Name ASC ";
if ($sort_field == 'custno') {
    $order_by = " ORDER BY Party_Name $sort_dir ";
} else if ($sort_field == 'panno') {
    $order_by = " ORDER BY PAN_Card_Number $sort_dir ";
} else if ($sort_field == 'gstNo') {
    $order_by = " ORDER BY GSTIN_Number $sort_dir ";
}

// Execute Query WITHOUT LIMIT
$final_query = $base_cte . " SELECT * FROM ConsolidatedView " . $where . $order_by;
$statement = mysqli_query($con, $final_query);
$total_data = mysqli_num_rows($statement);


// ==========================================================
// MPDF INITIALIZATION
// ==========================================================
$mpdf = new mPDF('c', 'A4-L', 9, 'Arial', 8, 8, 15, 15, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Universal Consolidated Ledger Report</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
$mpdf->SetWatermarkImage("https://erpsurya.co.in/basic/settings/images/logo2.png", 0.1, array(60, 60), 'P');

ob_start();
?>

<style>
    table {
        border-collapse: collapse;
        width: 100%;
        font-size: 11px;
        font-family: Arial, sans-serif;
    }

    th,
    td {
        border: 1px solid #444;
        padding: 8px;
        text-align: center;
        vertical-align: middle;
    }

    th {
        background-color: #337ab7;
        color: #ffffff;
        font-weight: bold;
    }

    h2 {
        color: #333;
        text-align: center;
        margin-bottom: 20px;
        font-family: Arial, sans-serif;
    }

    .nodata {
        text-align: center;
        padding: 20px;
        font-weight: bold;
        color: red;
        font-size: 14px;
    }

    .val-positive {
        color: #1e7e34;
        font-weight: bold;
    }

    .val-negative {
        color: #dc3545;
        font-weight: bold;
    }

    .extracted-note {
        font-size: 9px;
        color: #555;
        font-style: italic;
    }
</style>

<table>
    <thead>
        <tr>
            <th style="width: 5%;">Sl. No</th>
            <th style="width: 20%;">Party Name</th>
            <th style="width: 12%;">PAN Card No.</th>
            <th style="width: 12%;">GSTIN No.</th>
            <th style="width: 21%;">Registered Types</th>
            <th style="width: 10%;">Total Credit</th>
            <th style="width: 10%;">Total Debit</th>
            <th style="width: 10%;">Closing Bal.</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($total_data > 0) {
            $i = 1;
            while ($fetchp = mysqli_fetch_object($statement)) {

                $partyName = htmlspecialchars($fetchp->Party_Name);
                $panNo = htmlspecialchars($fetchp->PAN_Card_Number);
                $gstNo = htmlspecialchars($fetchp->GSTIN_Number);
                $head = htmlspecialchars($fetchp->Head);
                $sourceIdsJson = $fetchp->source_ids_json;

                // Handle Extracted PAN visuals for PDF
                $panDisplay = $panNo;
                if ($fetchp->Is_Extracted_Pan == 1 && $panNo != 'Not Available') {
                    $panDisplay = "<b>" . $panNo . "</b><br><span class='extracted-note'>(Extracted)</span>";
                }

                // Fetch Live Balances mathematically
                $balances = $db->getSinglePartyBalances($con, $sourceIdsJson);

                // Format Currency
                if (method_exists($db, 'formatIndianCurrencySP')) {
                    $totalCredit = $db->formatIndianCurrencySP($balances['cr'], '1');
                    $totalDebit = $db->formatIndianCurrencySP($balances['dr'], '1');
                    $closingBalance = $db->formatIndianCurrencySP($balances['bal'], '1');
                } else {
                    $totalCredit = number_format($balances['cr'], 2);
                    $totalDebit = number_format($balances['dr'], 2);
                    $closingBalance = number_format($balances['bal'], 2);
                }

                echo "<tr>
                        <td>{$i}</td>
                        <td style='text-align: left; font-weight: bold;'>{$partyName}</td>
                        <td>{$panDisplay}</td>
                        <td>{$gstNo}</td>
                        <td style='font-size: 10px;'>{$head}</td>
                        <td class='val-positive'>{$totalCredit}</td>
                        <td class='val-negative'>{$totalDebit}</td>
                        <td style='font-weight: bold;'>{$closingBalance}</td>
                      </tr>";
                $i++;
            }
        } else {
            echo "<tr><td colspan='8' class='nodata'>No records found for the selected filters.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$pdfFileName = 'Universal_Ledger_Report_' . date('Ymd_Hi') . '.pdf';
$mpdf->Output($pdfFileName, 'D');
exit();
?>