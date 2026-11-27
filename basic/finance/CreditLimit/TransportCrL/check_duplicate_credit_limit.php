<?php
include("../../../config.php");
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

?>


<?php


/* ================= UTR UNIQUE CHECK ================= */
if (isset($_POST['expdt'])) {

$transport_id = $_POST['transport_id'];
$fromdt = $_POST['fromdt'];
$expdt = $_POST['expdt'];

$response = ['exists' => false];

$query = "SELECT id FROM fin_transport_credit_lmt WHERE transport_id = '$transport_id' AND 	approve_status IN ('0','2')"; // (('$fromdt' BETWEEN fromdt AND exp_dt) OR ('$expdt' BETWEEN fromdt AND exp_dt) OR (fromdt BETWEEN '$fromdt' AND '$expdt'))

$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) > 0) {
    $response['exists'] = true;
    $response['message'] = "A credit limit already exists for this transporter in pending stage.";
}

echo json_encode($response);
}

if(isset($_POST['request_by'])){
    $request_by = $_POST['request_by'];

    $query = "SELECT org_nm, prj_id, subprj_id FROM hr_employee_service_register WHERE emp_name = '$request_by'";

    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        $response['prj_id']    = $row['prj_id'];
        $response['subprj_id'] = $row['subprj_id'];
        $response['org_nm']    = $row['org_nm'];
    }

    echo json_encode($response);
}




?>