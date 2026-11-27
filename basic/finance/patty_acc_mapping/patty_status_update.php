<?php
require_once('../../auth.php'); 
require_once('../../config.php'); 



if (isset($_POST['id'], $_POST['status'])) {

    $patty_id = intval($_POST['id']);
    $status   = ($_POST['status'] == 1) ? 1 : 0;

    $action_status = ($status == 1) ? '1' : '0';
    $action_by     = $_SESSION['ERP_SESS_ID'];
    $ip_address    = $_SERVER['REMOTE_ADDR'];

    // Fetch Account Number
    mysqli_begin_transaction($con);

    try {

        $updateQry = "UPDATE fin_patty_cash SET active_status = '$status' WHERE id = '$patty_id'";

        if (!mysqli_query($con, $updateQry)) {
            throw new Exception('Update failed');
        }

        //  Insert history trail
        $historyQry = "INSERT INTO fin_pattycash_status_histry
            (patty_id, active_status, action_by, action_time, ip_address)
            VALUES
            ('$patty_id', '$action_status', '$action_by', NOW(), '$ip_address')";

        if (!mysqli_query($con, $historyQry)) {
            throw new Exception('History insert failed');
        }


        mysqli_commit($con);
        echo 'success';

    } catch (Exception $e) {
        mysqli_rollback($con);
        echo 'error';
    }
}
?>

