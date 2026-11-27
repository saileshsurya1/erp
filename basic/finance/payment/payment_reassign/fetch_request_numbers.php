<?php
require_once('../../../config.php');

if (isset($_POST['request_for'])) {
    $requestFor = trim(mysqli_real_escape_string($con, $_POST['request_for']));
    $options = '<option value="">-- Select Request No --</option>';
    
    $query = "SELECT DISTINCT a.`pr_num`, b.id as payEntid FROM `fin_all_pay_request` a INNER JOIN `fin_payment_entry` b ON a.`pr_num` = b.`preqnum` LEFT JOIN `fin_payment_reassgn` r ON a.`pr_num` = r.`request_no` WHERE a.`request_for` = '$requestFor' AND a.`payreq_status` = '1' AND a.`pr_num` IS NOT NULL AND (r.`id` IS NULL OR r.`approve_status` = 6) AND b.pay_approval_stat = '2'  ORDER BY a.`pr_num` ASC";

    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $options .= '<option value="' . $row['payEntid'] . '">' . $row['pr_num'] . '</option>';
        }
    }

    echo $options;
    mysqli_close($con);
}
