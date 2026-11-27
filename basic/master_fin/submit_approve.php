<?php
require_once('../auth.php');
require_once('../config.php');
require_once('../approval_supplier.php');
// print_r($_POST);exit;
if (isset($_POST['reason']) && isset($_POST['supplierid']) && $_POST['parameter'] == 'Approval') {
    $id = $_POST['supplierid'];
    //$sql = mysqli_query($con, "UPDATE fin_local_supplier SET isapprove='1' WHERE id='$id'");
    $table_name="fin_local_supplier";
    $sts=1;
    $sql= approval_supplier($con, $table_name,$id,$sts);
    if ($sql== 1) {
        $message = $_POST['reason'];
        $createdBy = $_SESSION['ERP_SESS_ID'];
        $createdAt = date('Y-m-d H:i:s'); // Get current date and time
        $query = "INSERT INTO fin_local_supplier_history_details (`supplier_id`, `message`, `created_at`, `created_by`, `status`, `Remark`)
                VALUES ('$id', '$message', '$createdAt', '$createdBy', '1', '')";
        $result = mysqli_query($con, $query);
        if ($result) {
            // Insertion successful
            echo 1;
        } else {
            echo 3;
        }
    } else {
        echo 2;
    }
} elseif (isset($_POST['reason']) && isset($_POST['supplierid']) && $_POST['parameter'] == 'Reject') {
    $id = $_POST['supplierid'];
    //$sql = mysqli_query($con, "UPDATE fin_local_supplier SET isapprove='3' WHERE id='$id'");
    $table_name="fin_local_supplier";
    $sts=3;
    $sql= approval_supplier($con, $table_name,$id,$sts);
    if ($sql== 1) {
        $message = $_POST['reason'];
        $createdBy = $_SESSION['ERP_SESS_ID'];
        $createdAt = date('Y-m-d H:i:s'); // Get current date and time
        $query = "INSERT INTO fin_local_supplier_history_details (`supplier_id`, `message`, `created_at`, `created_by`, `status`, `Remark`)
                VALUES ('$id', '$message', '$createdAt', '$createdBy', '3', '')";
        $result = mysqli_query($con, $query);
        if ($result) {
            echo 1;
        } else {
            echo 3;
        }
    } else {
        echo 2;
    }
}

// Close the database connection
mysqli_close($con);
?>
