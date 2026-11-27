<?php
require_once('../../../config.php');

if (isset($_POST['vndr_val'])) {
    $vndr_val = mysqli_real_escape_string($con, $_POST['vndr_val']);
    $result = mysqli_query($con, "SELECT vndr_id FROM prj_credit_lmt_vndr WHERE vndr_id = '$vndr_val' AND status != '1' AND credit_type = 'Overalllimt'");
    if (mysqli_num_rows($result) > 0) {
        echo 1;
    } else {
        echo 0;
    }
}
