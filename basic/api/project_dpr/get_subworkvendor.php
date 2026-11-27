<?php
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
$data = json_decode(file_get_contents("php://input"), true);
if (empty($data)) $data = $_POST;
if (empty($data['type'])) {
    http_response_code(400);
    echo json_encode(["status" => "400", "message" => "type is required. (subwork | vendor)"]);
    exit();
}

$type = trim($data['type']);

switch ($type) {
    case 'subwork':
        if (empty($data['p_id']) || empty($data['sid']) || empty($data['sp_id'])) {
            http_response_code(400);
            echo json_encode(["status" => "400", "message" => "p_id, sid and sp_id are required for type=subwork."]);
            exit();
        }

        $p_id  = intval($data['p_id']);
        $s_id  = intval($data['sid']);
        $sp_id = intval($data['sp_id']);

        $sql = "SELECT DISTINCT b.`alias_name`, b.`sub_bms`, b.`id` AS tid
                FROM `prj_order`            x
                JOIN `prj_manpower`         y ON y.prj_id = x.id
                JOIN `prj_supervisor_assign` z ON y.unique_id = z.unique_id
                JOIN `prj_sub_bms`          b ON x.project_name = b.project_id
                WHERE x.project_name        = $p_id
                  AND z.company_supervisor  = $s_id
                  AND b.bms_type            = 'Work'
                  AND FIND_IN_SET($sp_id, b.sproject_id)
                ORDER BY b.alias_name ASC";

        $res = mysqli_query($con, $sql);

        if (!$res) {
            http_response_code(500);
            echo json_encode(["status" => "500", "message" => "Database query failed.", "error" => mysqli_error($con)]);
            exit();
        }

        $result = [];
        while ($row = mysqli_fetch_object($res)) {
            $result[] = [
                "id"         => $row->tid,
                "alias_name" => $row->alias_name,
                "sub_bms"    => $row->sub_bms,
                "label"      => $row->alias_name . ' - ' . $row->sub_bms,
            ];
        }

        echo json_encode([
            "status"        => "200",
            "message"       => "Sub works fetched successfully.",
            "total_records" => count($result),
            "resultset"     => $result,
        ]);
        break;
    case 'vendor':
        if (empty($data['p_id']) || empty($data['hab_nm']) || empty($data['sub_work'])) {
            http_response_code(400);
            echo json_encode(["status" => "400", "message" => "p_id, hab_nm and sub_work are required for type=vendor."]);
            exit();
        }

        $p_id     = intval($data['p_id']);
        $hab_nm   = mysqli_real_escape_string($con, trim($data['hab_nm']));
        $sub_work = mysqli_real_escape_string($con, trim($data['sub_work']));
        $vlg      = isset($data['vlg']) ? mysqli_real_escape_string($con, trim($data['vlg'])) : '';

        $sql = "SELECT DISTINCT c.id, c.vendor_name
                FROM `prj_order`              x
                JOIN `prj_vendor_assign`       a ON a.project_id = x.id
                JOIN `prj_vndr_all_assign`     b ON a.unique_id  = b.unique_id
                JOIN `prj_vendor`              c ON a.vendor_id  = c.id
                JOIN `prj_vndr_bms_assign`     v ON v.unique_id  = a.unique_id
                WHERE x.project_name = $p_id
                  AND b.habitat      = '$hab_nm'
                  AND v.bms          = '$sub_work'
                  AND b.habitat      = v.habitat
                ORDER BY c.vendor_name ASC";

        $res = mysqli_query($con, $sql);

        if (!$res) {
            http_response_code(500);
            echo json_encode(["status" => "500", "message" => "Database query failed.", "error" => mysqli_error($con)]);
            exit();
        }

        $result = [];
        while ($row = mysqli_fetch_object($res)) {
            $result[] = [
                "id"          => $row->id,
                "vendor_name" => $row->vendor_name,
            ];
        }

        echo json_encode([
            "status"        => "200",
            "message"       => "Vendors fetched successfully.",
            "total_records" => count($result),
            "resultset"     => $result,
        ]);
        break;
    default:
        http_response_code(400);
        echo json_encode(["status" => "400", "message" => "Invalid type. Use: subwork | vendor"]);
        exit();
}
?>