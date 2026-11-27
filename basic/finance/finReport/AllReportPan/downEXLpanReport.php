<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('getReportAmountSp.php');

$sessionid = $_SESSION['ERP_SESS_ID'];

if (session_id() == "") {
    session_start();
}

$db = new Dbfunctions($con);

// 1. Set headers to force Excel CSV download
header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=Universal_Ledger_Report_" . date('Ymd') . ".csv");
header("Pragma: no-cache");
header("Expires: 0");
$output = fopen("php://output", "w");

// 2. Capture POST variables securely
$pan_numb = isset($_POST['pan_numb']) ? mysqli_real_escape_string($con, trim($_POST['pan_numb'])) : '';
$cust_name = isset($_POST['cust_name']) ? mysqli_real_escape_string($con, trim($_POST['cust_name'])) : '';
$search = isset($_POST['search']) ? mysqli_real_escape_string($con, trim($_POST['search'])) : '';
$sort_field = isset($_POST['sort_field']) ? mysqli_real_escape_string($con, trim($_POST['sort_field'])) : '';
$sort_dir = isset($_POST['sort_dir']) && $_POST['sort_dir'] === 'ASC' ? 'ASC' : 'DESC';

// 3. The Universal CTE (Matches the Listing Page Exactly)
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

// 4. Build Dynamic WHERE Clause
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

// 5. Build ORDER BY
$order_by = " ORDER BY Type_Count DESC, Party_Name ASC ";
if ($sort_field == 'custno') {
    $order_by = " ORDER BY Party_Name $sort_dir ";
} else if ($sort_field == 'panno') {
    $order_by = " ORDER BY PAN_Card_Number $sort_dir ";
} else if ($sort_field == 'gstNo') {
    $order_by = " ORDER BY GSTIN_Number $sort_dir ";
}

// 6. Execute Query WITHOUT LIMIT (To get all rows for Excel)
$final_query = $base_cte . " SELECT * FROM ConsolidatedView " . $where . $order_by;
$statement = mysqli_query($con, $final_query);

// 7. Write Headers to CSV
fputcsv($output, array('Sl No', 'Party Name', 'PAN Card No', 'GSTIN No', 'Registered Types', 'Total Credit Amount', 'Total Debit Amount', 'Closing Balance'));

if ($statement && mysqli_num_rows($statement) > 0) {
    $i = 1;
    while ($fetchp = mysqli_fetch_object($statement)) {

        $partyName = $fetchp->Party_Name;
        $panNo = $fetchp->PAN_Card_Number;
        $gstNo = $fetchp->GSTIN_Number;
        $head = $fetchp->Head;
        $sourceIdsJson = $fetchp->source_ids_json;

        // Add a note in Excel if the PAN was extracted from GSTIN
        if ($fetchp->Is_Extracted_Pan == 1 && $panNo != 'Not Available') {
            $panNo = $panNo . " (Extracted)";
        }

        // Fetch Balances
        $balances = $db->getSinglePartyBalances($con, $sourceIdsJson);

        // Output raw numbers so Excel can perform math on them safely
        $cr = number_format($balances['cr'], 2, '.', '');
        $dr = number_format($balances['dr'], 2, '.', '');
        $bal = number_format($balances['bal'], 2, '.', '');

        fputcsv($output, array($i, $partyName, $panNo, $gstNo, $head, $cr, $dr, $bal));
        $i++;
    }
} else {
    // If no data found
    fputcsv($output, array('No records found for the selected filters.'));
}

fclose($output);
exit;
