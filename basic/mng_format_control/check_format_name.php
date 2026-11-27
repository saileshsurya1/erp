<?php
require_once('../auth.php');
require_once('../config.php');

if (isset($_POST['format_name'])) {
    $frm_name = mysqli_real_escape_string($con, $_POST['format_name']);
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    $query = "SELECT id FROM `raise_format_control` WHERE app_status != '6' AND app_status != '1' AND `format_name` = '$frm_name'";

    if ($id > 0) {
      $query .= " AND id != $id";
    }

    $result = mysqli_query($con, $query);
    echo (mysqli_num_rows($result) > 0) ? 'exists' : 'ok';
}
?>
