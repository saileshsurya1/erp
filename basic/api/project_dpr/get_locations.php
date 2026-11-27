<?php
/**
 * API Endpoint: Location Dropdowns (State / District / Block / GP / Village / Habitat)
 * Method: POST
 *
 * Send `type` to specify which dropdown to fetch:
 *
 *   type = "state"    → required: sub_proj
 *   type = "district" → required: sid
 *   type = "block"    → required: did
 *   type = "gp"       → required: bid
 *   type = "village"  → required: gid
 *   type = "habitat"  → required: vid, prj_id, sub_proj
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

// ─── Validate type ────────────────────────────────────────────────────────────
if (empty($data['type'])) {
    http_response_code(400);
    echo json_encode(["status" => "400", "message" => "type is required. (state | district | block | gp | village | habitat)"]);
    exit();
}

$type = trim($data['type']);

// ─── Helper ───────────────────────────────────────────────────────────────────
function fetchList($con, $sql, $id_col, $name_col) {
    $res = mysqli_query($con, $sql);
    if (!$res) {
        http_response_code(500);
        echo json_encode(["status" => "500", "message" => "Database query failed.", "error" => mysqli_error($con)]);
        exit();
    }
    $list = [];
    while ($row = mysqli_fetch_object($res)) {
        $list[] = [
            "id"   => $row->$id_col,
            "name" => $row->$name_col,
        ];
    }
    return $list;
}

// ─── Route by type ────────────────────────────────────────────────────────────
switch ($type) {

    // ── District ──────────────────────────────────────────────────────────────
    // ── District (directly from sub_proj) ────────────────────────────────────────
   case 'district':
    if (empty($data['sub_proj'])) {
        http_response_code(400);
        echo json_encode(["status" => "400", "message" => "sub_proj is required for type=district."]);
        exit();
    }
    $sub_proj = intval($data['sub_proj']);
    $sql = "SELECT DISTINCT z.id, z.distname
            FROM `prj_order_details` a
            JOIN `prj_order`     x ON a.unique_id = x.unique_id
            JOIN `prj_order_add` y ON a.unique_id = y.unique_id
            JOIN `prj_district`  z ON y.did = z.id
            WHERE a.sp_name = $sub_proj
              AND z.status = '1'
            ORDER BY z.distname ASC";
    $result = fetchList($con, $sql, 'id', 'distname');
    $label  = "Districts";
    break;

    // ── Block ─────────────────────────────────────────────────────────────────
    case 'block':
        if (empty($data['did'])) {
            http_response_code(400);
            echo json_encode(["status" => "400", "message" => "did is required for type=block."]);
            exit();
        }
        $did = mysqli_real_escape_string($con, $data['did']);
        $sql = "SELECT DISTINCT z.*
                FROM `prj_order` x
                JOIN `prj_order_details` a ON x.unique_id = a.unique_id
                JOIN `prj_order_add`     y ON a.unique_id = y.unique_id
                JOIN `prj_block`         z ON y.bid = z.id
                WHERE y.did = '$did'
                  AND z.status = '1'
                ORDER BY z.blockname ASC";
        $result = fetchList($con, $sql, 'id', 'blockname');
        $label  = "Blocks";
        break;

    // ── Gram Panchayat ────────────────────────────────────────────────────────
    case 'gp':
        if (empty($data['bid'])) {
            http_response_code(400);
            echo json_encode(["status" => "400", "message" => "bid is required for type=gp."]);
            exit();
        }
        $bid = mysqli_real_escape_string($con, $data['bid']);
        $sql = "SELECT DISTINCT z.*
                FROM `prj_order` x
                JOIN `prj_order_details` a ON x.unique_id = a.unique_id
                JOIN `prj_order_add`     y ON a.unique_id = y.unique_id
                JOIN `prj_gpanchayat`    z ON y.gid = z.id
                WHERE y.bid = '$bid'
                ORDER BY z.gpname ASC";
        $result = fetchList($con, $sql, 'id', 'gpname');
        $label  = "Gram Panchayats";
        break;

    // ── Village ───────────────────────────────────────────────────────────────
    case 'village':
        if (empty($data['gid'])) {
            http_response_code(400);
            echo json_encode(["status" => "400", "message" => "gid is required for type=village."]);
            exit();
        }
        $gid = mysqli_real_escape_string($con, $data['gid']);
        $sql = "SELECT DISTINCT z.*
                FROM `prj_order` x
                JOIN `prj_order_details` a ON x.unique_id = a.unique_id
                JOIN `prj_order_add`     y ON a.unique_id = y.unique_id
                JOIN `prj_village`       z ON y.vid = z.id
                WHERE y.gid = '$gid'
                ORDER BY z.villagename ASC";
        $result = fetchList($con, $sql, 'id', 'villagename');
        $label  = "Villages";
        break;

    // ── Habitat ───────────────────────────────────────────────────────────────
    case 'habitat':
        if (empty($data['vid']) || empty($data['prj_id']) || empty($data['sub_proj'])) {
            http_response_code(400);
            echo json_encode(["status" => "400", "message" => "vid, prj_id and sub_proj are required for type=habitat."]);
            exit();
        }
        $vid       = mysqli_real_escape_string($con, $data['vid']);
        $prj_id    = mysqli_real_escape_string($con, $data['prj_id']);
        $sub_prjid = mysqli_real_escape_string($con, $data['sub_proj']);
        $sql = "SELECT DISTINCT y.habitatname
                FROM `prj_order` x
                JOIN `prj_order_details` a ON x.unique_id = a.unique_id
                JOIN `prj_order_add`     y ON a.unique_id = y.unique_id
                WHERE y.vid = '$vid'
                  AND x.project_name = '$prj_id'
                  AND a.sp_name = '$sub_prjid'
                ORDER BY y.habitatname ASC";

        $res = mysqli_query($con, $sql);
        if (!$res) {
            http_response_code(500);
            echo json_encode(["status" => "500", "message" => "Database query failed.", "error" => mysqli_error($con)]);
            exit();
        }
        $result = [];
        while ($row = mysqli_fetch_object($res)) {
            $result[] = [
                "id"   => $row->habitatname,
                "name" => $row->habitatname,
            ];
        }
        $label = "Habitats";
        break;

    // ── Invalid type ──────────────────────────────────────────────────────────
    default:
        http_response_code(400);
        echo json_encode(["status" => "400", "message" => "Invalid type. Use: state | district | block | gp | village | habitat"]);
        exit();
}

// ─── Response ─────────────────────────────────────────────────────────────────
http_response_code(200);
echo json_encode([
    "status"        => "200",
    "message"       => "$label fetched successfully.",
    "total_records" => count($result),
    "resultset"     => $result,
]);
?>