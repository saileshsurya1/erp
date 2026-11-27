<?php
require_once('../../auth.php');
require_once('../../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

if (session_id() == "") {
    session_start();
}
$data = $_POST['data'];
$reqtype = $_POST['type'];
$output1 = '';
/*if ($reqtype == 'listing' || $reqtype == 'acno') {
    if ($reqtype == 'listing') {
        $sql = mysqli_query($con, "SELECT a.type_name, b.id as bankid, b.accnm FROM `fin_dyanamic_maping` a LEFT JOIN fin_bankaccount b ON (a.typeto_name = b.id) WHERE a.type_name = '".$data."'");
        $output1 .= '<select name="bankname" id="bankname" class="form-control select2" onchange="getDemantAcNo()">
                                  <option value="">--- Select ---</option>';
        while ($row = mysqli_fetch_assoc($sql)) {
            $output1 .= '<option value="' . $row['bankid'] . '">' . $row['accnm'] . '</option>';
        }
        $output1 .= '</select>';
    } else if ($reqtype == 'acno') {
        $sql = mysqli_query($con, "SELECT a.id,a.type_name, b.id as bankid, b.bankname, a.ac_no FROM `fin_dyanamic_maping` a LEFT JOIN fin_bankname b ON (a.typeto_name = b.id) WHERE a.typeto_name ='$data'");
        $output1 .= '<select name="debitaccount" id="debitaccount" class="form-control select2">
                    <option value="">--- Select ---</option>';
        while ($row = mysqli_fetch_assoc($sql)) {
            $output1 .= '<option value="' . $row['ac_no'] . '">' . $row['ac_no'] . '</option>';
        }
        $output1 .= '</select>';
    }

$response["pgHtml"] = $output1;
echo json_encode($response);
}*/
// CHANGES FOR CANARA BANK AND PAY NOW DYNAMIC 
if ($reqtype == 'listing' || $reqtype == 'acno') {

    //---BANK LIST
    if ($reqtype == 'listing') {
        $data = mysqli_real_escape_string($con, $data);
        $sql = mysqli_query($con, "SELECT a.type_name, b.id as bankid, b.accnm FROM `fin_dyanamic_maping` a LEFT JOIN fin_bankaccount b ON (a.typeto_name = b.id) WHERE a.type_name = '" . $data . "'");
        if (!$sql) {
            echo json_encode(array(
                'result'  => '0',
                'pgHtml'  => '',
                'message' => mysqli_error($con)
            ));
            exit;
        }

        $output1 .= '<select name="bankname" id="bankname" class="form-control select2" onchange="getDemantAcNo()">
                <option value="">--- Select ---</option>
        ';
        while ($row = mysqli_fetch_assoc($sql)) {
            $output1 .= '<option value="' . $row['bankid'] . '">' . $row['accnm'] . '</option>';
        }
        $output1 .= '</select>';
    }
    // DEBIT ACCOUNT LIST
    else if ($reqtype == 'acno') {
        $data = mysqli_real_escape_string($con, $data);
        $sql = mysqli_query($con, "SELECT a.id,a.employee_id,a.type_name, b.id as bankid, b.accnm as bankname, a.ac_no FROM `fin_dyanamic_maping` a LEFT JOIN fin_bankaccount b ON (a.typeto_name = b.id) WHERE a.typeto_name ='$data'");

        if (!$sql) {
            echo json_encode(array(
                'result'  => '0',
                'pgHtml'  => '',
                'employeeIds' => array(),
                'message' => mysqli_error($con)
            ));

            exit;
        }

        $output1 .= '<select name="debitaccount" id="debitaccount" class="form-control select2">
                <option value="">--- Select ---</option>';
        while ($row = mysqli_fetch_assoc($sql)) {
            $accountNumber = trim($row['ac_no']);
            $employeeId    = trim($row['employee_id']);
            $employeeIds[$accountNumber] = $employeeId;
            $output1 .= '<option value="' .
                htmlspecialchars($accountNumber) .
                '">' .
                htmlspecialchars($accountNumber) .
                '</option>';
        }
        $output1 .= '</select>';
    }
    //ONLY ONE JSON RESPONSE

    $response = array(
        'result' => '1',
        'pgHtml' => $output1,
        'employeeIds' => isset($employeeIds) ? $employeeIds : array()
    );
    echo json_encode($response);

    exit;
}

if ($reqtype == 'min_max_amt') {
    $orgid = $_POST['orgid'];
    $bankid = $_POST['bankid'];
    $debitacc = $_POST['debitacc'];
    $transfer_type = $_POST['transfer_type'];
    $sql = mysqli_query($con, "SELECT dmp.min_amt, dmp.max_amt FROM fin_dyanamic_maping dm LEFT JOIN fin_dyanamic_maping_paymode dmp ON dm.id = dmp.parent_id LEFT JOIN fin_dyanamic_payment_mode dpm ON dmp.mode_id = dpm.id WHERE dm.type_name = '$orgid' AND dm.typeto_name = '$bankid' AND dm.ac_no = '$debitacc' AND dpm.mode_name = '$transfer_type'");
    $result = mysqli_fetch_object($sql);
    echo json_encode(
        [
            "min_amt" => $result->min_amt,
            "max_amt" => $result->max_amt
        ]
    );
}


if ($reqtype == 'minimum_balance') {

    // 1. Sanitize the input to prevent SQL Injection
    $bankId = mysqli_real_escape_string($con, $_POST['bankid']);
    try {

        $sql = mysqli_query($con, "SELECT a.id, a.employee_id, a.type_name, b.id as bankid, b.accnm as bankname, a.ac_no, a.chest_balance FROM `fin_dyanamic_maping` a LEFT JOIN fin_bankaccount b ON (a.typeto_name = b.id) WHERE a.typeto_name ='$bankId'");

        $fetch = mysqli_fetch_object($sql);

        // 2. Safely check if a row was found before grabbing the balance
        // If no row is found, or chest_balance is null, default to 0
        $balance = ($fetch && isset($fetch->chest_balance)) ? $fetch->chest_balance : 0;

        // 3. Set the correct header so JS knows it's receiving JSON
        header('Content-Type: application/json');

        echo json_encode([
            'status' => 1,
            "min_balance" => $balance
        ]);

        // 4. Always exit after sending an AJAX response so no extra HTML is appended to the JSON
        exit;
    } catch (\Throwable $th) {
        header('Content-Type: application/json');

        echo json_encode([
            'status' => 0,
            "min_balance" => 0,
            'errorMsg' => $th->getMessage(),
        ]);
        exit;
    }
}
