<?php
require_once('../../auth.php');
require_once('../../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

if (session_id() == "") {
      session_start();
}

if(isset($_POST['bank_nm'])) {
    $bank_nm = mysqli_real_escape_string($con, $_POST['bank_nm']);
    $org_id = mysqli_real_escape_string($con, $_POST['orgid']);

    $sql = mysqli_query($con, "SELECT id, accntnum, bnkname FROM `fin_bankaccount` WHERE id='$bank_nm' AND `status`='1'");

    $response = ['status' => 'error', 'acc_options' => '', 'bank_name' => ''];

    if (mysqli_num_rows($sql) > 0) {
        $acc_options = "<option value=''>--- Select Account Number ---</option>";
        $bank_name = "";

        while ($actnum = mysqli_fetch_object($sql)) {
            $acc_number = $actnum->accntnum;

            // Fetch bank name
            $sql1 = mysqli_query($con, "SELECT bnkname,nickname,branch,ifsc FROM `fin_bank` WHERE id='$actnum->bnkname' AND `status`='1'");
            if ($bank = mysqli_fetch_object($sql1)) {
                $bank_name = $bank->bnkname;
                $branch = $bank->branch;
                $ifsc = $bank->ifsc;
                $bank_name = $bank->bnkname;
                // Fetch main bank name
                $sql2 = mysqli_query($con, "SELECT bankname FROM `fin_bankname` WHERE id='$bank->nickname' AND `status`='1'");
                if ($main_bank = mysqli_fetch_object($sql2)) {
                    $main_bank_name = $main_bank->bankname;
                }
            } 
        }

        $response = [
            'status' => 'success',
            'acc_number' => $acc_number,
            'bank_name' => $bank_name,
            'branch' => $branch,
            'ifsc' => $ifsc,
            'main_bank_name' => $main_bank_name
        ];
    } else {
        $response['acc_number'] = "No Account Number Found";
    }

    echo json_encode($response);
}
?>
