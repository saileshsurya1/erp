<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once('../../../config.php');

function formatIndianCurrency($amount) {
    return number_format((float)$amount, 2, '.', ',');
}

$data = json_decode(file_get_contents("php://input"), true);

$cust_id            = $data['cust_id'];
$pending_requests    = $data['pending_requests'];
$assign_pending_amount    = $data['assign_pending_amount'];
$penToBankingImport = $data['banking_import_pending'];
$totInprocessAmount = $data['inprocess_amount'];

$actoname   = "NA";
$emp_status = "Unknown";

//Employee Info
if (!empty($cust_id)) {
    $sqlmove = mysqli_query($con, "
        SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name 
        FROM hr_employee_service_register x 
        JOIN mstr_emp y ON x.emp_name = y.id 
        JOIN hr_department d ON x.department_id = d.id 
        WHERE x.ref_id = 0 AND x.emp_name ='$cust_id' AND y.status = '1'
        UNION
        SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name 
        FROM hr_employee_service_register x 
        JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
        JOIN hr_department d ON x.department_id = d.id 
        WHERE x.ref_id <> 0 AND y.id ='$cust_id' AND y.status = '1'
    ");
    if ($sqlmove && $fetchmove = mysqli_fetch_object($sqlmove)) {
        $actoname   = $fetchmove->name . " (" . $fetchmove->dept_name . ", " . $fetchmove->position . ")";
        $emp_status = $fetchmove->status == '1' ? "Active Employee" : "Resigned Employee";
    }
}

//Response Array
$response = [
    "success" => 200,
    "message" => "In-Process Payment Details Fetched",
    "data" => [
        "employee" => [
            "id" => $cust_id,
            "name" => $actoname,
            "status" => $emp_status
        ],
        "payment_details" => [
            [
                "sl_no" => 1,
                "description" => "Total Pending Payment Request",
                "code" => "p1",
                "amount" => $pending_requests,
                "amount_formatted" => "₹ " . formatIndianCurrency($pending_requests)
            ],
            [
                "sl_no" => 2,
                "description" => "Total Request Amount pending for Banking Import",
                "code" => "p2",
                "amount" => $penToBankingImport,
                "amount_formatted" => "₹ " . formatIndianCurrency($penToBankingImport)
            ],
            [
                "sl_no" => 3,
                "description" => "Total Pending Amount For Assignments",
                "code" => "p3",
                "amount" => $assign_pending_amount,
                "amount_formatted" => "₹ " . formatIndianCurrency($assign_pending_amount)
            ]
        ],
        "grand_total" => [
            "amount" => $pending_requests + $penToBankingImport + $assign_pending_amount,
            "amount_formatted" => "₹ " . formatIndianCurrency($pending_requests + $penToBankingImport + $assign_pending_amount)
        ]
    ]
];

echo json_encode($response);
