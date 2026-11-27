<?php
require_once('../../auth.php');
require_once('../../config.php');
//   error_reporting(E_ALL);
// ini_set('display_errors', '1');

 if(isset($_REQUEST['action']) && $_REQUEST['action'] == 'approveHeadLink'){
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $sessionid = $_SESSION['ERP_SESS_ID'];

    // Check if the record exists and is pending
    $check = mysqli_query($con, "SELECT `status`, `created_by` FROM `fin_head_link` WHERE `id`='$id'");
    $row = mysqli_fetch_assoc($check);

    if ($row && $row['status'] == 0) {
        // Update the status to approved
        $upd = mysqli_query($con, "UPDATE `fin_head_link` SET `status`='1' WHERE `id`='$id'");
        echo $upd ? 1 : 0;
    } else {
        echo 0; // Record not found or not pending or not created by the user
    }
    die();
}
?>
