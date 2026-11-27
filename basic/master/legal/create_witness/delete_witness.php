<?php
require_once('../../../config.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    $id = intval($_POST['id']);
    $delete = "DELETE FROM leg_crt_witness_dtls WHERE id = $id";
    if (mysqli_query($con, $delete)) echo 'success';
    else echo 'error: ' . mysqli_error($con);
} else {
    echo 'error: invalid';
}
?>

