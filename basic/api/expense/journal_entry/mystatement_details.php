<?php
// Set response headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// DB connection
include_once '../../../config.php';
include_once('../../../expense/panel/payment_reqst_by_me/dbFunctions.php');
$data = json_decode(file_get_contents("php://input"));
$db = new Dbfunctions($con);
// Input
$from_date = date("Y-m-d", strtotime($data->from_date));
$to_date = date("Y-m-d", strtotime($data->to_date));
$orgns = $data->orgns;
$cust_id = $data->cust_id;
// Output response
$response = [];
$response1 = [];
$en_ledgdtls=$db->getEmpLedgerstatement($from_date,$to_date,$orgns,$cust_id);
$ledgdtls = json_decode($en_ledgdtls, true);
$companynm = $ledgdtls['companynm'];
$organisation=$ledgdtls['organisation'];
$fromdate=$ledgdtls['fromdate'];
$todate=$ledgdtls['todate'];
$period = $fromdate.' to '.$todate;
$ob=$ledgdtls['ob'];
$all_dr = $all_cr = 0;
$rows = [];
foreach ($ledgdtls['filter_ledg_array'] as $custrec) {
    $dr = floatval($custrec['dr']);
    $cr = floatval($custrec['cr']);
    $balance = floatval($custrec['bal']);
    $type = $custrec['type'];
    $id = $custrec['id'];
    $all_dr += $dr;
    $all_cr += $cr;
    $rows[] = [
        "created_date" => date("d-m-Y", strtotime($custrec['createddate'])),
        "reference" => $custrec['invoice_no'],
        "particular_name" => $custrec['particular_name'],
        "dr" => number_format($dr, 2),
        "cr" => number_format($cr, 2),
        "balance" => number_format($balance, 2),
        "type"=>$type,
        "id"=>$id,
        "value"=>"4"
    ];
}
$response[] = [
    "employee_name" => $companynm,
    "organisation" => $organisation,
    "period" => $period,
    "opening_balance" => $ob,
    "all_details" => $rows,
    "total_dr" => number_format($all_dr, 2),
    "total_cr" => number_format($all_cr, 2),
    "total_balance" => number_format(end($ledgdtls['filter_ledg_array'])['bal'], 2)
];

$response1['status'] = 'success';
$response1['my_statement'] = $response;


echo json_encode($response1);
?>
