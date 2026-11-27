<?php
require_once('../../config.php');

if (isset($_POST['id']) && isset($_POST['status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    
    // Update the status in master_tds table
    $query = "UPDATE master_tds SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "ii", $status, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo 'success';
    } else {
        echo 'error';
    }
    
    mysqli_stmt_close($stmt);
} else {
    echo 'error';
}
?>
