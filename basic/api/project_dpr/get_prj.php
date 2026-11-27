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
$data = json_decode(file_get_contents("php://input"));
if (empty($data->user_id)) {
    http_response_code(400);
    echo json_encode([
        "status"  => "400",
        "message" => "Data is incomplete. 'user_id' is required."
    ]);
    exit();
}
$user_id = intval($data->user_id); // Cast to integer to prevent SQL injection
$sql = "
    SELECT DISTINCT
        y.`pname`,
        y.`id`
    FROM
        `prj_order`             x,
        `prj_project`           y,
        `prj_manpower`          a,
        `prj_supervisor_assign` b
    WHERE
        b.`company_supervisor`  = $user_id
        AND a.`prj_id`          = x.`id`
        AND x.`project_name`    = y.`id`
        AND x.`first_stage_aprrove` = '1'
        AND x.`sec_stage_approve`   = '1'
        AND a.`unique_id`       = b.`unique_id`
";

$res = $con->query($sql);
if (!$res) {
    http_response_code(500);
    echo json_encode([
        "status"  => "500",
        "message" => "Database query failed."
        ]);
    exit();
}
$resultset = $res->fetch_all(MYSQLI_ASSOC);

http_response_code(200);
echo json_encode([
    "status"    => "200",
    "message"   => "Projects fetched successfully.",
    "resultset" => $resultset
]);
?>