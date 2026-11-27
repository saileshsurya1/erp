<?php
/**
 * API Endpoint: DPR Add Material
 * Method: POST
 *
 * Handles two actions in one endpoint:
 *
 * ── Action 1: "list" ──────────────────────────────────────────────────────────
 * Returns the full material dropdown list with UOM + LPP + live stock
 * pre-loaded for each material so the frontend needs zero follow-up calls.
 *
 * Required POST fields:
 *   action         = "list"
 *   user_id        = logged-in user ID
 *   project_id     = prj_project.id
 *   sub_project_id = prj_subproject.id
 *   vendor_id      = prj_vendor.id
 *
 * Optional POST fields:
 *   sub_work_id         = prj_sub_bms.id  (filters by sub_work_new)
 *   exclude_material_ids = comma-separated IDs already added (to skip duplicates)
 *   unique_id           = prj_dpr_work.unique_id (edit mode: excludes own transactions)
 *
 * Response:
 * {
 *   "status": "200",
 *   "materials": [
 *     {
 *       "material_id":   "42",
 *       "material_name": "Cement OPC 53",
 *       "uom":           "Bags",
 *       "lpp":           "380.00",
 *       "live_stock":    "120.00",
 *       "pndng_qty":     "120.00"   ← live_stock - 0 (nothing used yet for new add)
 *     }, ...
 *   ]
 * }
 *
 * ── Action 2: "detail" ────────────────────────────────────────────────────────
 * Returns UOM + LPP + live stock for a single selected material.
 * Called when the user changes the material dropdown selection.
 *
 * Required POST fields:
 *   action         = "detail"
 *   user_id        = logged-in user ID
 *   material_id    = prj_material.id
 *   project_id     = prj_project.id
 *   sub_project_id = prj_subproject.id
 *   vendor_id      = prj_vendor.id
 *
 * Optional POST fields:
 *   unique_id = prj_dpr_work.unique_id (edit mode stock exclusion)
 *
 * Response:
 * {
 *   "status":     "200",
 *   "material_id": "42",
 *   "uom":        "Bags",
 *   "lpp":        "380.00",
 *   "live_stock": "120.00",
 *   "pndng_qty":  "120.00"
 * }
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once('../../config.php');

// ─── Read Input ───────────────────────────────────────────────────────────────
$data = json_decode(file_get_contents("php://input"), true);
if (empty($data)) $data = $_POST;

// ─── Validate common required fields ─────────────────────────────────────────
if (empty($data['user_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "401", "message" => "Unauthorized. user_id is required."]);
    exit();
}

$action = isset($data['action']) ? trim($data['action']) : '';

if (!in_array($action, ['list', 'detail'])) {
    http_response_code(400);
    echo json_encode(["status" => "400", "message" => "action must be 'list' or 'detail'."]);
    exit();
}

// ─── Sanitize shared context fields ──────────────────────────────────────────
$project_id     = isset($data['project_id'])     ? mysqli_real_escape_string($con, $data['project_id'])     : '';
$sub_project_id = isset($data['sub_project_id']) ? mysqli_real_escape_string($con, $data['sub_project_id']) : '';
$vendor_id      = isset($data['vendor_id'])      ? mysqli_real_escape_string($con, $data['vendor_id'])      : '';
$sub_work_id    = isset($data['sub_work_id'])     ? mysqli_real_escape_string($con, $data['sub_work_id'])    : '';
$unique_id      = isset($data['unique_id'])       ? mysqli_real_escape_string($con, $data['unique_id'])      : '';

if (empty($project_id) || empty($sub_project_id) || empty($vendor_id)) {
    http_response_code(400);
    echo json_encode(["status" => "400", "message" => "project_id, sub_project_id, and vendor_id are required."]);
    exit();
}

// ─── Helper: getLPP ───────────────────────────────────────────────────────────
/**
 * Mirrors matdpr_lpp.php exactly.
 * Source: approved CS quotations (cs_status='4') OR
 *         completed rate requests (no_of_stgs=current_no_of_stages, status='1')
 * Picks the entry with the most recent created_on, returns its rate.
 * Not vendor-specific (matches existing matdpr_lpp.php behaviour).
 */
function getLPP($con, $mat_id) {

    if ($mat_id === '') return '0';

    // Step 1: find the most recent approved rate date across both sources
    $max_sql = mysqli_query($con, "
        SELECT MAX(L.created_on) AS latest_date
        FROM (
            SELECT z.created_on
            FROM   prj_cs_approval          x
            JOIN   prj_cs_approval_msg       y  ON x.rfq_no    = y.rfq_no
            JOIN   prj_cs_quotation          z  ON z.quote_no  = y.quote_no
            JOIN   prj_cs_quotation_material a  ON z.unique_id = a.unique_id
            WHERE  y.cs_status = '4'
              AND  a.matid     = '$mat_id'

            UNION

            SELECT s.created_on
            FROM   pur_rate_request           s
            JOIN   pur_rate_request_materials  t ON s.unique_id = t.unique_id
            WHERE  s.no_of_stgs  = s.current_no_of_stages
              AND  s.status      = '1'
              AND  t.material_id = '$mat_id'
        ) AS L
    ");

    if (!$max_sql || mysqli_num_rows($max_sql) == 0) return '0';

    $max_row     = mysqli_fetch_object($max_sql);
    $latest_date = $max_row->latest_date ?? '';
    if ($latest_date === '' || $latest_date === null) return '0';
    $latest_date = mysqli_real_escape_string($con, $latest_date);

    // Step 2: fetch rate at that exact date
    $rate_sql = mysqli_query($con, "
        SELECT a.rate
        FROM   prj_cs_approval          x
        JOIN   prj_cs_approval_msg       y  ON x.rfq_no     = y.rfq_no
        JOIN   prj_cs_quotation          z  ON z.quote_no   = y.quote_no
                                          AND z.created_on  = '$latest_date'
        JOIN   prj_cs_quotation_material a  ON z.unique_id  = a.unique_id
        WHERE  y.cs_status = '4'
          AND  a.matid     = '$mat_id'

        UNION

        SELECT t.rate
        FROM   pur_rate_request           s
        JOIN   pur_rate_request_materials  t ON s.unique_id  = t.unique_id
                                           AND s.created_on  = '$latest_date'
        WHERE  s.no_of_stgs  = s.current_no_of_stages
          AND  s.status      = '1'
          AND  t.material_id = '$mat_id'

        LIMIT 1
    ");

    if ($rate_sql && mysqli_num_rows($rate_sql) > 0) {
        $rate_row = mysqli_fetch_object($rate_sql);
        return $rate_row->rate ?? '0';
    }

    return '0';
}

// ─── Helper: getLiveStock ─────────────────────────────────────────────────────
/**
 * Mirrors get_current_material_stock.php exactly.
 * Formula : SUM(transac_receivedQty - transac_issuedQty) WHERE stat='1'
 * Edit mode: excludes current DPR's own transactions via
 *            AND transac_refNo != unique_id
 */
function getLiveStock($con, $mat_id, $vendor_id, $project_id, $sub_project_id, $unique_id) {

    if ($mat_id === '' || $vendor_id === '' || $project_id === '' || $sub_project_id === '') {
        return 0.0;
    }

    $q = "
        SELECT COALESCE(SUM(transac_receivedQty - transac_issuedQty), 0) AS total_stock
        FROM `prj_vendor_material_transaction_svp`
        WHERE transac_material   = '$mat_id'
          AND transac_store      = '$vendor_id'
          AND transac_project    = '$project_id'
          AND transac_subProject = '$sub_project_id'
          AND transac_stat       = '1'
    ";

    if ($unique_id !== '') {
        $q .= " AND transac_refNo != '$unique_id'";
    }

    $res = mysqli_query($con, $q);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        return floatval($row['total_stock']);
    }

    return 0.0;
}

// ─── Helper: getMaterialDetail ────────────────────────────────────────────────
/**
 * Returns uom + lpp + live_stock + pndng_qty for a single material.
 * pndng_qty for a NEW add row = live_stock (nothing used yet).
 */
function getMaterialDetail($con, $mat_id, $vendor_id, $project_id, $sub_project_id, $unique_id) {

    // UOM — mirrors matdpr_uom.php (uses status='1' check like get_material_uom.php)
    $uom = '';
    $uom_sql = mysqli_query($con, "
        SELECT uom
        FROM `prj_material`
        WHERE id     = '$mat_id'
          AND status = '1'
        LIMIT 1
    ");
    if ($uom_sql && mysqli_num_rows($uom_sql) > 0) {
        $uom_row = mysqli_fetch_object($uom_sql);
        $uom     = $uom_row->uom ?? '';
    }

    // LPP
    $lpp = getLPP($con, $mat_id);

    // Live stock (edit mode excludes current DPR's own transactions)
    $live_stock = getLiveStock($con, $mat_id, $vendor_id, $project_id, $sub_project_id, $unique_id);

    // For a new add row: pndng_qty = live_stock (used=0, dmg=0, theft=0)
    $pndng_qty = $live_stock;

    return [
        "uom"        => $uom,
        "lpp"        => $lpp,
        "live_stock" => round($live_stock, 2),
        "pndng_qty"  => round($pndng_qty,  2),
    ];
}

// ═════════════════════════════════════════════════════════════════════════════
// ACTION: list
// Returns the full material dropdown with all data pre-loaded per material.
// Mirrors get_available_materials.php — same 4 source queries, same dedup,
// same exclude filter. Fixes the N+1 query problem with one IN() fetch.
// ═════════════════════════════════════════════════════════════════════════════
if ($action === 'list') {

    // Parse exclude list
    $exclude_raw  = isset($data['exclude_material_ids']) ? $data['exclude_material_ids'] : '';
    $excluded_ids = [];
    if ($exclude_raw !== '') {
        $excluded_ids = array_values(
            array_filter(
                array_map('trim', explode(',', $exclude_raw)),
                function($v) { return $v !== ''; }
            )
        );
    }

    $collected_ids = [];

    // ── Q1: BOM approved materials (prj_material_info) ────────────────────────
    // Mirrors Query 1 in get_available_materials.php
    $q1 = mysqli_query($con, "
        SELECT DISTINCT z.id AS sid
        FROM   prj_material_info x
        JOIN   prj_order         a ON x.project_id  = a.id
        JOIN   prj_material      z ON x.material_name = z.id
        WHERE  a.project_name  = '$project_id'
          AND  x.sub_id        = '$sub_project_id'
          AND  x.aprv_status   = '1'
    ");
    if ($q1) {
        while ($r = mysqli_fetch_object($q1)) $collected_ids[] = $r->sid;
    }

    // ── Q2: Additional requisition materials ──────────────────────────────────
    // Mirrors Query 2 in get_available_materials.php
    $q2 = mysqli_query($con, "
        SELECT a.id AS mid
        FROM   prj_requisition      x
        JOIN   prj_requisition_bom  y ON x.unique_id   = y.unique_id
        JOIN   prj_order            z ON z.project_name = '$project_id'
        JOIN   prj_material         a ON y.material_name = a.id
        WHERE  x.req_type    = 'Additional'
          AND  x.sp_id       = '$sub_project_id'
          AND  x.project_name = z.id
    ");
    if ($q2) {
        while ($r = mysqli_fetch_object($q2)) $collected_ids[] = $r->mid;
    }

    // ── Q3: PO materials (po_term_type = 2) ───────────────────────────────────
    // Mirrors Query 3 in get_available_materials.php
    $q3 = mysqli_query($con, "
        SELECT pm.id AS matid
        FROM   prj_quote_material_vitual_table qm
        JOIN   prj_po_order   po  ON qm.unique_id   = po.unique_id
        JOIN   prj_quotation  qt  ON qm.unique_id   = qt.unique_id
        JOIN   prj_material   pm  ON qm.material_id = pm.id
        WHERE  qt.po_term_type               = '2'
          AND  po.status                     = '1'
          AND  po.prj_id                     = '$project_id'
          AND  FIND_IN_SET('$sub_project_id', po.sp_id)
    ");
    if ($q3) {
        while ($r = mysqli_fetch_object($q3)) $collected_ids[] = $r->matid;
    }

    // ── Q4: BOM materials filtered by sub_work_new (only if sub_work_id given) ─
    // Mirrors Query 4 in get_available_materials.php
    if ($sub_work_id !== '') {
        $q4 = mysqli_query($con, "
            SELECT DISTINCT z.id AS sid
            FROM   prj_material_info x
            JOIN   prj_order         a ON x.project_id   = a.id
            JOIN   prj_material      z ON x.material_name = z.id
            WHERE  a.project_name  = '$project_id'
              AND  x.sub_id        = '$sub_project_id'
              AND  x.sub_work_new  = '$sub_work_id'
              AND  x.aprv_status   = '1'
        ");
        if ($q4) {
            while ($r = mysqli_fetch_object($q4)) $collected_ids[] = $r->sid;
        }
    }

    // ── Deduplicate and apply exclude filter ──────────────────────────────────
    $collected_ids = array_values(array_unique($collected_ids));

    if (!empty($excluded_ids)) {
        $collected_ids = array_values(array_diff($collected_ids, $excluded_ids));
    }

    if (empty($collected_ids)) {
        http_response_code(200);
        echo json_encode([
            "status"    => "200",
            "message"   => "No materials found.",
            "materials" => [],
        ]);
        exit();
    }

    // ── FIX: single IN() query instead of N+1 individual queries ─────────────
    // get_available_materials.php ran one SELECT per material ID (N+1 problem).
    // One IN() query fetches all names + UOMs in a single round-trip.
    $ids_placeholder = implode(',', array_map('intval', $collected_ids));

    $material_rows = [];
    $mat_sql = mysqli_query($con, "
        SELECT id, material_name, uom
        FROM   `prj_material`
        WHERE  id IN ($ids_placeholder)
          AND  status = '1'
        ORDER BY material_name ASC
    ");
    if ($mat_sql) {
        while ($r = mysqli_fetch_object($mat_sql)) {
            $material_rows[$r->id] = [
                "material_name" => $r->material_name,
                "uom"           => $r->uom,
            ];
        }
    }

    // ── Build response — UOM inline, LPP + stock per material ────────────────
    $materials = [];
    foreach ($collected_ids as $mat_id) {

        $mat_id_safe = mysqli_real_escape_string($con, $mat_id);

        // Skip if not found in prj_material (status='1' filter above may exclude)
        if (!isset($material_rows[$mat_id])) continue;

        $mat_name = $material_rows[$mat_id]['material_name'];
        $uom      = $material_rows[$mat_id]['uom'];

        // LPP + live stock for this material
        $lpp        = getLPP($con, $mat_id_safe);
        $live_stock = getLiveStock($con, $mat_id_safe, $vendor_id, $project_id, $sub_project_id, $unique_id);

        $materials[] = [
            "material_id"   => $mat_id,
            "material_name" => $mat_name,
            "uom"           => $uom,
            "lpp"           => $lpp,
            "live_stock"    => round($live_stock, 2),
            "pndng_qty"     => round($live_stock,  2), // new row: nothing used yet
        ];
    }

    http_response_code(200);
    echo json_encode([
        "status"    => "200",
        "message"   => "Materials fetched successfully.",
        "materials" => $materials,
    ]);
    exit();
}

// ═════════════════════════════════════════════════════════════════════════════
// ACTION: detail
// Returns UOM + LPP + live stock for a single material after dropdown selection.
// Called when the user picks a material from the dropdown.
// ═════════════════════════════════════════════════════════════════════════════
if ($action === 'detail') {

    if (empty($data['material_id'])) {
        http_response_code(400);
        echo json_encode(["status" => "400", "message" => "material_id is required for action=detail."]);
        exit();
    }

    $mat_id = mysqli_real_escape_string($con, $data['material_id']);

    $detail = getMaterialDetail($con, $mat_id, $vendor_id, $project_id, $sub_project_id, $unique_id);

    http_response_code(200);
    echo json_encode([
        "status"      => "200",
        "message"     => "Material detail fetched successfully.",
        "material_id" => $data['material_id'],
        "uom"         => $detail['uom'],
        "lpp"         => $detail['lpp'],
        "live_stock"  => $detail['live_stock'],
        "pndng_qty"   => $detail['pndng_qty'],
    ]);
    exit();
}
?>