<?php
/**
 * API Endpoint: Work Progress Report - Edit Details
 * Method: POST
 *
 * Required:
 *   - user_id : Logged-in user ID (ERP_SESS_ID)
 *   - id      : Work Progress Report ID (prj_dpr_work.id)
 *
 * Returns all IDs needed to pre-fill dropdowns on the edit page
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

include_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

// ─── Read Input ───────────────────────────────────────────────────────────────
$data = json_decode(file_get_contents("php://input"), true);
if (empty($data)) $data = $_POST;

// ─── Validate ─────────────────────────────────────────────────────────────────
if (empty($data['user_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "401", "message" => "Unauthorized. user_id is required."]);
    exit();
}
if (empty($data['id'])) {
    http_response_code(400);
    echo json_encode(["status" => "400", "message" => "id is required."]);
    exit();
}

$sessionid = mysqli_real_escape_string($con, $data['user_id']);
$id        = intval($data['id']);

// ─── 1. Main + Location + Work Details ───────────────────────────────────────
$main_query = mysqli_query($con, "
    SELECT
        x.id              AS main_id,
        x.unique_id,
        x.req_no,
        x.approve,
        x.apprv_stage,
        x.report_submit_by,
        x.dpr_value,
        d.work_value,
        x.having_wu,
        x.created_on,

        -- Project IDs & Names
        d.project_name    AS project_id,
        y.pname           AS project_name,
        d.sub_prj_id      AS sub_project_id,
        s.spname          AS sub_project_name,

        -- Location IDs & Names
        d.did             AS district_id,
        z.distname        AS district_name,
        d.bid             AS block_id,
        a.blockname       AS block_name,
        d.gid             AS gp_id,
        b.gpname          AS gp_name,
        d.vid             AS village_id,
        c.villagename     AS village_name,
        d.habitat         AS habitat,

        -- Work IDs & Names
        d.sub_work        AS sub_work_id,
        e.sub_bms         AS sub_work_bms,
        e.alias_name      AS sub_work_alias,
        d.vendor_name     AS vendor_id,
        f.vendor_name     AS vendor_name,
        d.jo_no           AS jo_no,

        -- Work Data
        d.no_of_labour,
        d.compl_vendor,
        d.wrkng_unit,
        d.work_percent,
        d.work_remark,
        d.activity,

        -- Submitted By
        k.id              AS submitted_by_id,
        k.fullname        AS submitted_by_name

    FROM `prj_dpr_work`    x
    JOIN `prj_dpr_subwork`  d ON x.id              = d.dprwrk_id
    JOIN `prj_project`      y ON d.project_name     = y.id
    JOIN `prj_subproject`   s ON d.sub_prj_id       = s.id
    JOIN `mstr_emp`         k ON x.report_submit_by = k.id
    JOIN `prj_district`     z ON d.did              = z.id
    JOIN `prj_block`        a ON d.bid              = a.id
    JOIN `prj_gpanchayat`   b ON d.gid              = b.id
    JOIN `prj_village`      c ON d.vid              = c.id
    JOIN `prj_sub_bms`      e ON d.sub_work         = e.id
    JOIN `prj_vendor`       f ON d.vendor_name      = f.id
    WHERE x.id     = $id
      AND x.status = '1'
");

if (!$main_query || mysqli_num_rows($main_query) == 0) {
    http_response_code(404);
    echo json_encode(["status" => "404", "message" => "Record not found."]);
    exit();
}

$fetchp = mysqli_fetch_object($main_query);

// ─── Sanitize context values used across all sub-queries ─────────────────────
$unique_id   = mysqli_real_escape_string($con, $fetchp->unique_id);
$sub_work_id = mysqli_real_escape_string($con, $fetchp->sub_work_id);
$habitat     = mysqli_real_escape_string($con, $fetchp->habitat);
$vendor_id   = mysqli_real_escape_string($con, $fetchp->vendor_id);
$project_id  = mysqli_real_escape_string($con, $fetchp->project_id);
$sub_prj_id  = mysqli_real_escape_string($con, $fetchp->sub_project_id);

// ─── Helper: getLPP ───────────────────────────────────────────────────────────
/**
 * Last Purchase Price — mirrors matdpr_lpp.php exactly.
 *
 * Source 1: Approved CS quotations
 *           (prj_cs_approval + prj_cs_approval_msg + prj_cs_quotation
 *            + prj_cs_quotation_material WHERE cs_status = '4')
 *
 * Source 2: Completed rate requests
 *           (pur_rate_request + pur_rate_request_materials
 *            WHERE no_of_stgs = current_no_of_stages AND status = '1')
 *
 * Logic: finds MAX(created_on) across both sources for this material,
 *        then fetches the rate at that exact date. NOT vendor-specific
 *        (matches existing matdpr_lpp.php behaviour).
 *
 * @param  mysqli  $con
 * @param  string  $mat_id  sanitized material ID (FK to prj_material)
 * @return string  rate, or '0' if not found
 */
function getLPP($con, $mat_id) {

    if ($mat_id === '') return '0';

    // Step 1: most recent approved rate date across both sources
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

    // Step 2: fetch rate at that date from whichever source matched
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
 * Live stock — mirrors get_current_material_stock.php exactly.
 *
 * Formula : SUM(transac_receivedQty - transac_issuedQty)
 *           WHERE transac_stat = '1'
 *
 * EDIT MODE FIX: excludes this DPR's own transactions via
 *   AND transac_refNo != '$unique_id'
 * Without this, the stock is over-counted because the DPR's own
 * previously saved transactions (stat = '1') are still in the table
 * and would be subtracted again when pndng_qty is calculated.
 *
 * @param  mysqli  $con
 * @param  string  $mat_id      sanitized material ID
 * @param  string  $vendor_id   sanitized vendor ID
 * @param  string  $project_id  sanitized project ID
 * @param  string  $sub_prj_id  sanitized sub-project ID
 * @param  string  $unique_id   sanitized DPR unique_id (edit exclusion)
 * @return float
 */
function getLiveStock($con, $mat_id, $vendor_id, $project_id, $sub_prj_id, $unique_id) {

    if ($mat_id === '' || $vendor_id === '' || $project_id === '' || $sub_prj_id === '') {
        return 0.0;
    }

    $stock_query = "
        SELECT COALESCE(SUM(transac_receivedQty - transac_issuedQty), 0) AS total_stock
        FROM `prj_vendor_material_transaction_svp`
        WHERE transac_material   = '$mat_id'
          AND transac_store      = '$vendor_id'
          AND transac_project    = '$project_id'
          AND transac_subProject = '$sub_prj_id'
          AND transac_stat       = '1'
    ";

    // Edit mode: exclude current DPR's own old transactions
    if ($unique_id !== '') {
        $stock_query .= " AND transac_refNo != '$unique_id'";
    }

    $result = mysqli_query($con, $stock_query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return floatval($row['total_stock']);
    }

    return 0.0;
}

// ─── 2. Material Details ──────────────────────────────────────────────────────
//
// FIX 1 : Join only on lastdpr_id (removed broken double unique_id join).
// FIX 2 : BOM matqty sums across ALL DPRs, not just current id.
// FIX 3 : MAX(l.qty) prevents duplicate BOM row discard.
// FIX 4 : getLiveStock() excludes current DPR's own transactions to prevent
//          stock over-count in edit mode.
// FIX 5 : getLPP() now mirrors matdpr_lpp.php — queries approved CS quotations
//          and completed rate requests, NOT the transaction table.
//
$material_list = [];

$sql_material = mysqli_query($con, "
    SELECT
        z.id            AS material_row_id,
        z.material_name AS material_id,
        a.material_name AS material_name,
        a.uom           AS uom,
        z.used_quantity,
        z.quantity_dmg,
        z.theft_qty,
        z.sub_work      AS material_sub_work
    FROM `prj_dpr_material` z
    JOIN `prj_material`     a ON z.material_name = a.id
    WHERE z.lastdpr_id = $id
      AND z.status     = '1'
    ORDER BY z.id ASC
");

if ($sql_material && mysqli_num_rows($sql_material) > 0) {

    while ($mat = mysqli_fetch_object($sql_material)) {

        $mat_id = mysqli_real_escape_string($con, $mat->material_id);

        // ── BOM qty + cumulative village usage ────────────────────────────────
        $bomqty = null;
        $matqty = null;

        if ($sub_work_id !== '' && $habitat !== '') {
            $bom_sql = mysqli_query($con, "
                SELECT
                    MAX(l.qty)           AS bomqty,
                    SUM(z.used_quantity) AS matqty
                FROM `prj_dpr_work`      x
                JOIN `prj_dpr_material`  z ON x.id           = z.lastdpr_id
                JOIN `prj_dpr_subwork`   k ON x.id           = k.dprwrk_id
                JOIN `prj_material_info` l ON l.sub_id        = k.sub_prj_id
                                          AND l.material_name = z.material_name
                WHERE z.material_name = '$mat_id'
                  AND k.sub_work      = '$sub_work_id'
                  AND k.habitat       = '$habitat'
                  AND x.status        = '1'
                  AND z.status        = '1'
            ");

            if ($bom_sql && mysqli_num_rows($bom_sql) > 0) {
                $bom_data = mysqli_fetch_object($bom_sql);
                $bomqty   = $bom_data->bomqty;
                $matqty   = $bom_data->matqty !== null ? floatval($bom_data->matqty) : null;
            }
        }

        // ── Live stock + pending qty ──────────────────────────────────────────
        $live_stock = getLiveStock(
            $con,
            $mat_id,
            $vendor_id,
            $project_id,
            $sub_prj_id,
            $unique_id      // excludes this DPR's own old transactions
        );

        $total_used = floatval($mat->used_quantity)
                    + floatval($mat->quantity_dmg)
                    + floatval($mat->theft_qty);

        $live_pndng = $live_stock - $total_used;

        // ── LPP ───────────────────────────────────────────────────────────────
        $lpp = getLPP($con, $mat_id);

        // ── Build entry ───────────────────────────────────────────────────────
        $material_list[] = [
            "material_row_id"            => $mat->material_row_id,
            "material_id"                => $mat->material_id,
            "material_name"              => $mat->material_name,
            "uom"                        => $mat->uom,
            "used_quantity"              => $mat->used_quantity,
            "quantity_dmg"               => $mat->quantity_dmg,
            "theft_qty"                  => $mat->theft_qty,
            "live_stock"                 => round($live_stock, 2),
            "pndng_qty"                  => round($live_pndng, 2),
            "lpp"                        => $lpp,
            "bom_qty"                    => $bomqty,
            "total_village_material_qty" => $matqty,
        ];
    }
}

// ─── 3. Approval Trail ────────────────────────────────────────────────────────
$approval_trail = [];

$status_map = [
    '0'  => 'Pending',
    '1'  => 'Approved',
    '2'  => 'Rejected',
    '3'  => 'Recheck',
    '98' => 'Superseded',
    '99' => 'On Hold',
];

$sql_approval = mysqli_query($con, "
    SELECT
        s.status,
        s.approve_by,
        s.ip_address,
        s.approve_date,
        s.dtlmsg,
        s.remark,
        s.approve_by AS approver_id
    FROM `prj_dpr_aprrove` s
    WHERE s.dpr_id = $id
    ORDER BY s.id ASC
");

if ($sql_approval && mysqli_num_rows($sql_approval) > 0) {
    while ($apv = mysqli_fetch_object($sql_approval)) {
        $remark_stat = ($apv->remark != '')
            ? $apv->remark
            : ($status_map[$apv->status] ?? 'Unknown');

        $approval_trail[] = [
            "status"       => $apv->status,
            "status_label" => $remark_stat,
            "approver_id"  => $apv->approver_id,
            "action_by"    => getAllemployeedetails($con, $apv->approve_by),
            "ip_address"   => $apv->ip_address,
            "approve_date" => date('d-m-Y h:i:s A', strtotime($apv->approve_date)),
            "message"      => $apv->dtlmsg,
        ];
    }
}

// ─── Edit Permission Check ────────────────────────────────────────────────────
$approve_status = $fetchp->approve;
$can_edit = ($sessionid == $fetchp->report_submit_by && $approve_status == '0')
            || ($approve_status == '3');

// ─── Final Response ───────────────────────────────────────────────────────────
http_response_code(200);
echo json_encode([
    "status"   => "200",
    "message"  => "Work progress edit details fetched successfully.",
    "can_edit" => $can_edit,

    "location_details" => [
        "wp_id"             => $fetchp->main_id,
        "unique_id"         => $fetchp->unique_id,
        "req_no"            => $fetchp->req_no,
        "project_id"        => $fetchp->project_id,
        "project_name"      => $fetchp->project_name,
        "sub_project_id"    => $fetchp->sub_project_id,
        "sub_project_name"  => $fetchp->sub_project_name,
        "district_id"       => $fetchp->district_id,
        "district_name"     => $fetchp->district_name,
        "block_id"          => $fetchp->block_id,
        "block_name"        => $fetchp->block_name,
        "gp_id"             => $fetchp->gp_id,
        "gp_name"           => $fetchp->gp_name,
        "village_id"        => $fetchp->village_id,
        "village_name"      => $fetchp->village_name,
        "habitat"           => $fetchp->habitat,
        "submitted_by_id"   => $fetchp->submitted_by_id,
        "submitted_by_name" => $fetchp->submitted_by_name,
    ],

    "work_details" => [
        "sub_work_id"   => $fetchp->sub_work_id,
        "sub_work_name" => $fetchp->sub_work_alias . ' (' . $fetchp->sub_work_bms . ')',
        "vendor_id"     => $fetchp->vendor_id,
        "vendor_name"   => $fetchp->vendor_name,
        "jo_no"         => $fetchp->jo_no,
        "working_unit"  => $fetchp->wrkng_unit,
        "work_value"    => $fetchp->work_value,
        "work_percent"  => $fetchp->work_percent,
        "activity"      => $fetchp->activity,
        "remarks"       => $fetchp->work_remark,
    ],

    // material_details fields:
    // material_row_id, material_id, material_name, uom,
    // used_quantity, quantity_dmg, theft_qty,
    // live_stock, pndng_qty, lpp,
    // bom_qty, total_village_material_qty
    "material_details" => $material_list,

]);
?>