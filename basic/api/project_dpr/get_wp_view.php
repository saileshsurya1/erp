<?php
/**
 * API Endpoint: Work Progress Report - View Details
 * Method: POST
 *
 * Required:
 *   - user_id  : Logged-in user ID (ERP_SESS_ID)
 *   - id             : Work Progress Report ID (prj_dpr_work.id)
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

// ─── Auth ─────────────────────────────────────────────────────────────────────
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

// ─── 1. Main Details ──────────────────────────────────────────────────────────
$main_query = mysqli_query($con, "
    SELECT 
        x.*, x.id AS main_id,
        y.pname, s.spname,
        d.sub_work AS su,
        z.distname,
        a.blockname,
        b.gpname,
        c.villagename,
        d.habitat,
        d.work_remark,
        d.*,
        e.sub_bms AS allsnm, e.alias_name,
        f.vendor_name AS vndrnm,
        k.fullname
    FROM `prj_dpr_work` x
    JOIN `prj_dpr_subwork`   d ON x.id = d.dprwrk_id
    JOIN `prj_project`       y ON d.project_name = y.id
    JOIN `prj_subproject`    s ON d.sub_prj_id = s.id
    JOIN `mstr_emp`          k ON x.report_submit_by = k.id
    JOIN `prj_district`      z ON d.did = z.id
    JOIN `prj_block`         a ON d.bid = a.id
    JOIN `prj_gpanchayat`    b ON d.gid = b.id
    JOIN `prj_village`       c ON d.vid = c.id
    JOIN `prj_sub_bms`       e ON d.sub_work = e.id
    JOIN `prj_vendor`        f ON d.vendor_name = f.id
    WHERE x.id = $id AND x.status = '1'
");

if (!$main_query || $main_query->num_rows == 0) {
    http_response_code(404);
    echo json_encode(["status" => "404", "message" => "Record not found."]);
    exit();
}

$fetchp = $main_query->fetch_object();

// ─── 2. Material Details ──────────────────────────────────────────────────────
$material_list = [];
$sql_material  = mysqli_query($con, "
    SELECT z.*, a.*
    FROM `prj_dpr_work` x, `prj_dpr_material` z, `prj_material` a
    WHERE x.id = $id
      AND x.unique_id = z.unique_id
      AND z.material_name = a.id
      AND x.status = '1'
      AND z.status = '1'
      AND x.id = z.lastdpr_id
");

if ($sql_material && $sql_material->num_rows > 0) {
    while ($mat = mysqli_fetch_object($sql_material)) {

        $bomqty = '';
        $matqty = '';

        if (isset($fetchp->sub_work) && isset($fetchp->habitat)) {
            $habitat   = mysqli_real_escape_string($con, $fetchp->habitat);
            $sub_work  = mysqli_real_escape_string($con, $fetchp->sub_work);
            $mat_name  = mysqli_real_escape_string($con, $mat->material_name);

            $add_sql = mysqli_query($con, "
                SELECT 
                    l.qty AS bomqty,
                    SUM(z.used_quantity) AS matqty
                FROM prj_dpr_work x
                INNER JOIN prj_dpr_material z  ON x.id = z.lastdpr_id
                INNER JOIN prj_dpr_subwork  k  ON x.id = k.dprwrk_id
                INNER JOIN prj_material_info l ON l.sub_id = k.sub_prj_id
                                               AND z.material_name = l.material_name
                WHERE x.id = $id
                  AND x.status = '1'
                  AND k.sub_work = '$sub_work'
                  AND x.id = z.lastdpr_id
                  AND k.habitat = '$habitat'
                  AND z.material_name = '$mat_name'
                GROUP BY z.material_name, l.qty
            ");

            if ($add_sql && $add_sql->num_rows > 0) {
                $add_data = mysqli_fetch_object($add_sql);
                $bomqty   = $add_data->bomqty;
                $matqty   = $add_data->matqty;
            }
        }

        $material_list[] = [
            "material_name" => $mat->material_name ?? '',
            "uom"           => $mat->uom           ?? '',
            "used_quantity" => $mat->used_quantity  ?? '',
            "quantity_dmg"  => $mat->quantity_dmg   ?? '',
            "theft_qty"     => $mat->theft_qty      ?? '',
            "pndng_qty"     => $mat->pndng_qty      ?? '',
            "bom_qty"       => $bomqty,
            "total_village_material_qty" => $matqty,
        ];
    }
}

// ─── 3. Labour Details ────────────────────────────────────────────────────────
$labour_list = [];
$sql_labour  = mysqli_query($con, "
    SELECT x.labour_name, x.labour_contact
    FROM prj_dpr_labour_details x, prj_dpr_work y
    WHERE y.id = '$id'
      AND y.id = x.wrkupdt_id
      AND x.unique_id = y.unique_id
");

if ($sql_labour && $sql_labour->num_rows > 0) {
    while ($lbr = mysqli_fetch_object($sql_labour)) {
        $labour_list[] = [
            "labour_name"    => $lbr->labour_name,
            "labour_contact" => $lbr->labour_contact,
        ];
    }
}

// ─── 4. Approval Trail ────────────────────────────────────────────────────────
$approval_trail = [];
$status_map     = ['0' => 'Raised', '1' => 'Approved', '2' => 'Passed', '6' => 'Rejected'];

$sql_approval = mysqli_query($con, "
    SELECT x.*, m.fullname
    FROM `prj_dpr_aprrove` x
    LEFT JOIN prj_dpr_work y ON x.prjm_id = y.unique_id AND x.dpr_id = y.id
    LEFT JOIN `mstr_emp`   m ON x.approve_by = m.id
    WHERE y.id = '$id'
    ORDER BY x.id DESC
");

if ($sql_approval && $sql_approval->num_rows > 0) {
    while ($apv = mysqli_fetch_object($sql_approval)) {
        $remark_stat = ($apv->remark != '')
            ? $apv->remark
            : ($status_map[$apv->status] ?? 'Unknown');

        $approval_trail[] = [
            "status"       => $apv->status,
            "status_label" => $remark_stat,
            "action_by"    => getAllemployeedetails($con, $apv->approve_by),
            "ip_address"   => $apv->ip_address,
            "approve_date" => date('d-m-Y h:i:s A', strtotime($apv->approve_date)),
            "message"      => $apv->dtlmsg,
        ];
    }
}

// ─── Final Response ───────────────────────────────────────────────────────────
http_response_code(200);
echo json_encode([
    "status"  => "200",
    "message" => "Work progress details fetched successfully.",

    // Location Details
    "location_details" => [
        "wp_id"          => $fetchp->main_id,
        "req_no"         => $fetchp->req_no,
        "project_name"   => $fetchp->pname,
        "sub_project"    => $fetchp->spname,
        "district"       => $fetchp->distname,
        "block"          => $fetchp->blockname,
        "gram_panchayat" => $fetchp->gpname,
        "village"        => $fetchp->villagename,
        "habitat"        => $fetchp->habitat,
        "submitted_by"   => $fetchp->fullname,
    ],

    // Work Details
    "work_details" => [
        "req_no"        => $fetchp->req_no,
        "sub_work_name" => $fetchp->allsnm . ' (' . $fetchp->alias_name . ')',
        "jo_no"         => $fetchp->jo_no,
        "vendor_name"   => $fetchp->vndrnm,
        "no_of_labour"  => $fetchp->no_of_labour,
        "site_completed"=> $fetchp->compl_vendor,
        "working_unit"  => $fetchp->wrkng_unit,
        "work_value"    => $fetchp->work_value,
        "work_percent"  => $fetchp->work_percent,
        "achievement"   => $fetchp->activity,
        "remarks"       => $fetchp->work_remark,
        "created_on"    => date('d-m-Y H:i:s', strtotime($fetchp->created_on)),
        "approve_code"  => $fetchp->approve,
    ],

    // Material Details
    "material_details" => $material_list,

    // Labour Details
    "labour_details" => $labour_list,

    // Approval Trail
    "approval_trail" => $approval_trail,
]);
?>