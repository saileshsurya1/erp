<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    $sessionid = $_SESSION['ERP_SESS_ID'];

    if (session_id() == "") {
        session_start();
    }
    // $data    = $_POST['data']; //--org id
    // $reqtype = $_POST['type'];
    $data = $_POST['data'] ?? '';
    $reqtype = $_POST['type'] ?? '';
    $output1 = '';

    if ($reqtype == 'listing' || $reqtype == 'acno') {
        if ($reqtype == 'listing') {
            $sql = mysqli_query($con, "SELECT a.type_name, b.id as bankid, b.accnm FROM `fin_dyanamic_maping` a LEFT JOIN fin_bankaccount b ON (a.typeto_name = b.id) WHERE a.type_name = '".$data."'");
            $output1 .= '<option value="">--- Select ---</option>';
            while ($row = mysqli_fetch_assoc($sql)) {
                $output1 .= '<option value="' . $row['bankid'] . '">' . $row['accnm'] . '</option>';
            }
        } else if ($reqtype == 'acno') {
            $sql = mysqli_query($con, "SELECT a.id,a.type_name, b.id as bankid, b.bankname, a.ac_no FROM `fin_dyanamic_maping` a LEFT JOIN fin_bankname b ON (a.typeto_name = b.id) WHERE a.typeto_name ='$data'");
            
            $output1 .= '<option value="">--- Select ---</option>';
            while ($row = mysqli_fetch_assoc($sql)) {
                $output1 .= '<option value="' . $row['ac_no'] . '">' . $row['ac_no'] . '</option>';
            }
        }

        $response["pgHtml"] = $output1;
        echo json_encode($response);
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
?>