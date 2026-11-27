<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once("../../../config.php");

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['project_id']) || empty($data['project_id'])) {
    echo json_encode([
        "status" => 400,
        "message" => "project_id is required",
        "organisations" => []
    ]);
    exit;
}

$project_id = intval($data['project_id']);

// Fetch project details
$sql = "SELECT ptype, ptype_org FROM prj_project WHERE id = $project_id";
$project_result = mysqli_query($con, $sql);

if (!$project_result || mysqli_num_rows($project_result) == 0) {
    echo json_encode([
        "status" => 404,
        "message" => "Project not found",
        "organisations" => []
    ]);
    exit;
}

$project = mysqli_fetch_object($project_result);

$response = [
    "status" => 200,
    "message" => "Organisations fetched successfully",
    "organisations" => []
];

if ($project->ptype == "Corporate" && $project->ptype_org == '') {
    // Get all active organisations (except Surya Infra)
    $orgnmqr = mysqli_query($con, "SELECT id, organisation 
                                   FROM prj_organisation 
                                   WHERE status = '1' 
                                     AND organisation != 'Surya Infrastructure Pvt Ltd'");
    while ($row = mysqli_fetch_assoc($orgnmqr)) {
        $response['organisations'][] = [
            "id" => $row['id'],
            "name" => $row['organisation']
        ];
    }
} else {
    // Get only specific organisation
    $orgnmqr = mysqli_query($con, "SELECT id, organisation 
                                   FROM prj_organisation 
                                   WHERE id = '{$project->ptype_org}' 
                                     AND status = '1'");
    if ($organisation = mysqli_fetch_assoc($orgnmqr)) {
        $response['organisations'][] = [
            "id" => $organisation['id'],
            "name" => $organisation['organisation']
        ];
    }
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>
