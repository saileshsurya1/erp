<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('getReportAmountSp.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_id() == "") {
    session_start();
}

$db = new Dbfunctions($con);

// 1. Capture POST variables securely
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
$pan_numb = isset($_POST['pan_numb']) ? mysqli_real_escape_string($con, trim($_POST['pan_numb'])) : '';
$cust_name = isset($_POST['cust_name']) ? mysqli_real_escape_string($con, trim($_POST['cust_name'])) : '';
$search = isset($_POST['search']) ? mysqli_real_escape_string($con, trim($_POST['search'])) : '';
$sort_field = isset($_POST['sort_field']) ? mysqli_real_escape_string($con, trim($_POST['sort_field'])) : '';
$sort_dir = isset($_POST['sort_dir']) && $_POST['sort_dir'] === 'ASC' ? 'ASC' : 'DESC';

// 2. Handle Pagination Logic
$page = 1;
if (isset($_POST['page']) && $_POST['page'] > 1) {
    $start = (($_POST['page'] - 1) * $limit);
    $page = $_POST['page'];
} else if (isset($_SESSION['pgNum']) && isset($_POST['start']) && $_POST['start'] != 0) {
    $start = (($_SESSION['pgNum'] - 1) * $limit);
    $page = $_SESSION['pgNum'];
} else {
    $start = 0;
}

$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;

// 3. Simple Base CTE (With Extracted PAN Detection Flags)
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
    FROM mstr_emp p INNER JOIN hr_employee_service_register q ON (p.contact = q.contact_no AND p.gender = q.gender)
    LEFT JOIN fin_grouping_subtype f ON 78 = f.id
    WHERE p.fullname IS NOT NULL AND TRIM(p.fullname) != ''

),

ConsolidatedView AS (
    SELECT 
        MAX(customer_name) AS Party_Name,
        COALESCE(final_pan, 'Not Available') AS PAN_Card_Number,
        MAX(is_extracted_pan) AS Is_Extracted_Pan,
        COALESCE(NULLIF(TRIM(MAX(gstin)), ''), 'Not Available') AS GSTIN_Number,
        GROUP_CONCAT(DISTINCT head SEPARATOR ', ') AS Head,
        COUNT(DISTINCT group_subtype) AS Type_Count, /* <-- NEW: Counts how many roles they have! */
        COALESCE(final_pan, CONCAT(head, '_', id)) AS final_grouping_key,
        CONCAT('{', GROUP_CONCAT(CONCAT('\"', group_subtype, '\":\"', id, '\"') SEPARATOR ','), '}') AS source_ids_json
    FROM CombinedParties
    WHERE customer_name IS NOT NULL AND TRIM(customer_name) != ''
    GROUP BY COALESCE(final_pan, CONCAT(head, '_', id))
)
";

// ConsolidatedView AS (
//     SELECT 
//         MAX(customer_name) AS Party_Name,
//         COALESCE(final_pan, 'Not Available') AS PAN_Card_Number,
//         MAX(is_extracted_pan) AS Is_Extracted_Pan,
//         COALESCE(NULLIF(TRIM(MAX(gstin)), ''), 'Not Available') AS GSTIN_Number,
//         GROUP_CONCAT(DISTINCT head SEPARATOR ', ') AS Head,
//         COALESCE(final_pan, CONCAT(head, '_', id)) AS final_grouping_key,
//         CONCAT('{', GROUP_CONCAT(CONCAT('\"', group_subtype, '\":\"', id, '\"') SEPARATOR ','), '}') AS source_ids_json
//     FROM CombinedParties
//     WHERE customer_name IS NOT NULL AND TRIM(customer_name) != ''
//     GROUP BY COALESCE(final_pan, CONCAT(head, '_', id))
// )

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

// // 5. Build Dynamic ORDER BY
// $order_by = " ORDER BY Party_Name ASC ";
// if ($sort_field == 'custno') {
//     $order_by = " ORDER BY Party_Name $sort_dir ";
// } else if ($sort_field == 'panno') {
//     $order_by = " ORDER BY PAN_Card_Number $sort_dir ";
// } else if ($sort_field == 'gstNo') {
//     $order_by = " ORDER BY GSTIN_Number $sort_dir ";
// }


// 5. Build Dynamic ORDER BY
// Default: Sort by the most roles first, then alphabetically by name!
$order_by = " ORDER BY Type_Count DESC, Party_Name ASC "; 

if ($sort_field == 'custno') { $order_by = " ORDER BY Party_Name $sort_dir "; } 
else if ($sort_field == 'panno') { $order_by = " ORDER BY PAN_Card_Number $sort_dir "; } 
else if ($sort_field == 'gstNo') { $order_by = " ORDER BY GSTIN_Number $sort_dir "; }

// 6. Get Total Rows for Pagination
$count_query = $base_cte . " SELECT COUNT(*) as total FROM ConsolidatedView " . $where;
$count_stmt = mysqli_query($con, $count_query);
$total_data = 0;
if ($count_stmt) {
    $count_row = mysqli_fetch_assoc($count_stmt);
    $total_data = $count_row['total'];
}

// 7. Final Paginated Query
$final_query = $base_cte . " SELECT * FROM ConsolidatedView " . $where . $order_by . " LIMIT $start, $limit";
$statement = mysqli_query($con, $final_query);

$output = '';
$output1 = '';

if (!$statement) {
    $output .= '<tr align="center"><td colspan="9"><b style="color:red;">MySQL Error: ' . mysqli_error($con) . '</b></td></tr>';
} else if ($total_data > 0) {
    $i = $start + 1;

    // Define color palette for Head Badges
    $colorPalette = ['#007bff', '#ffc107', '#17a2b8', '#e83e8c', '#6f42c1', '#28a745', '#fd7e14'];

    while ($fetchp = mysqli_fetch_object($statement)) {

        $partyName = htmlspecialchars($fetchp->Party_Name);
        $panNo = htmlspecialchars($fetchp->PAN_Card_Number);
        $gstNo = htmlspecialchars($fetchp->GSTIN_Number);
        $rawHead = htmlspecialchars($fetchp->Head);
        $groupKey = htmlspecialchars($fetchp->final_grouping_key);
        $sourceIdsJson = $fetchp->source_ids_json;
        $isExtracted = $fetchp->Is_Extracted_Pan;

        $safeJson = htmlspecialchars($sourceIdsJson, ENT_QUOTES, 'UTF-8');
        $safePan = htmlspecialchars($panNo, ENT_QUOTES, 'UTF-8');

        // =========================================================================
        // EXTRACTED PAN TOOLTIP & COLOR LOGIC
        // =========================================================================
        $panColor = ($panNo == 'Not Available') ? 'text-danger' : '';
        $panIcon = '';

        if ($isExtracted == 1) { //&& $panNo != 'Not Available'
            $panColor = 'text-primary fw-bold';
            $panIcon = ' <i class="fa-solid fa-circle-exclamation text-info" title="Extracted from GSTIN" style="cursor:help;"></i>';
        }

        $gstColor = ($gstNo == 'Not Available') ? 'text-danger' : '';

        // =========================================================================
        // MAKE THE HEAD COLUMN STYLISH
        // =========================================================================
        $headArray = explode(', ', $rawHead);
        $stylishHeadHtml = '';
        $cIndex = 0;
        foreach ($headArray as $h) {
            if (trim($h) != '') {
                $bgColor = $colorPalette[$cIndex % count($colorPalette)];
                $badgeStyle = "display:inline-block; padding:4px 8px; margin:2px; border-radius:12px; color:#fff; font-size:11px; font-weight:600; box-shadow:0 1px 2px rgba(0,0,0,0.2); white-space:nowrap;";
                $stylishHeadHtml .= "<span style='{$badgeStyle} background-color:{$bgColor};'>{$h}</span>";
                $cIndex++;
            }
        }

        $balances = $db->getSinglePartyBalances($con, $sourceIdsJson);

        //Below is the Debug Purpose Only do not open 
        // $debugSql = $db->getSinglePartySQL($con, $sourceIdsJson);
        // $safeDebugSql = htmlspecialchars($debugSql, ENT_QUOTES, 'UTF-8');

        $totalCreditRaw = $balances['cr'];
        $totalDebitRaw  = $balances['dr'];
        $closingBalRaw  = $balances['bal'];

        if (method_exists($db, 'formatIndianCurrencySP')) {
            $totalCredit = $db->formatIndianCurrencySP($totalCreditRaw, '1');
            $totalDebit = $db->formatIndianCurrencySP($totalDebitRaw, '1');
            $closingBalance = $db->formatIndianCurrencySP($closingBalRaw, '1');
        } else {
            $totalCredit = number_format($totalCreditRaw, 2);
            $totalDebit = number_format($totalDebitRaw, 2);
            $closingBalance = number_format($closingBalRaw, 2);
        }

        // Output the Row
        $output .= '<tr style="vertical-align:middle" data-ben_id="' . $groupKey . '">';
        $output .= '<td class="text-center vlnSp">' . $i . '</td>';
        $output .= '<td class="text-left vlnSp fw-bold">' . $partyName  . '</td>';

        // Print PAN Card Cell with specific Icon & Colors
        $output .= '<td class="text-center vlnSp ' . $panColor . ' ">' . $panNo . $panIcon . '</td>';

        $output .= '<td class="text-center vlnSp ' . $gstColor . '">' . $gstNo . '</td>';
        $output .= '<td class="text-center vlnSp" style="min-width:120px;">' . $stylishHeadHtml . '</td>';
        $output .= '<td class="text-right vlnSp text-success fw-bold">' . $totalCredit . '</td>';
        $output .= '<td class="text-right vlnSp text-danger fw-bold">' . $totalDebit . '</td>';
        $output .= '<td class="text-right vlnSp fw-bold">' . $closingBalance . '</td>';

        $output .= '<td class="text-center vlnSp" style="width:200px">';
        $output .= '<input type="hidden" class="hidden-ben_id" value="' . $groupKey . '">';
        $output .= '<a href="javascript:void(0);" class="btn btn-primary btn-xs" onclick="viewDetails(\'' . $safePan . '\', \'' . $safeJson . '\')"><i class="fa-solid fa-eye"></i> Details</a>';

        //Below is the Debug Purpose Only do not open 
        // $output .= '<details style="margin-top:5px; text-align:left;">
        //                 <summary style="cursor:pointer; font-size:11px; color:#555;">View SQL</summary>
        //                 <textarea class="form-control" rows="5" style="font-size:10px; width:100%;" readonly>' . $safeDebugSql . '</textarea>
        //             </details>';

        $output .= '</td>';
        $output .= '</tr>';
        $i++;
    }
} else {
    $output .= '<tr align="center"><td colspan="9"><b style="color:red;">" No data was found. Please try your request again ! "</b></td></tr>';
}

// 9. Generate Pagination HTML 
$total_links = ceil($total_data / $limit);
$page_links = [];
$start_page = max(1, $page - 1);
$end_page = min($total_links, $page + 1);

$showing_start = ($total_data == 0) ? 0 : ($page - 1) * $limit + 1;
$showing_end = min($total_data, $page * $limit);

if ($start_page > 2) {
    $page_links[] = 1;
    $page_links[] = 2;
    $page_links[] = '...';
} else {
    for ($k = 1; $k < $start_page; $k++) {
        $page_links[] = $k;
    }
}
for ($k = $start_page; $k <= $end_page; $k++) {
    $page_links[] = $k;
}
if ($end_page < $total_links - 2) {
    $page_links[] = '...';
    $page_links[] = $total_links - 1;
    $page_links[] = $total_links;
} else {
    for ($k = $end_page + 1; $k <= $total_links; $k++) {
        $page_links[] = $k;
    }
}

$output1 = '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">Showing ' . $showing_start . ' to ' . $showing_end . ' of ' . $total_data . ' entries</div><div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right"><div class="pagination-container"><nav><ul class="pagination m-0">';
if ($page > 1) {
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(1)">First</a></li><li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . ($page - 1) . ')">Previous</a></li>';
} else {
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">First</a></li><li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
}
foreach ($page_links as $p) {
    if ($p === '...') {
        $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
    } elseif ($p == $page) {
        $output1 .= '<li class="page-item active"><a class="page-link" href="#">' . $p . '</a></li>';
    } else {
        $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
    }
}
if ($page < $total_links) {
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . ($page + 1) . ')">Next</a></li><li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $total_links . ')">Last</a></li>';
} else {
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li><li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
}
$output1 .= '</ul></nav></div></div>';

echo json_encode(["tbl" => $output, "pgHtml" => $output1]);
