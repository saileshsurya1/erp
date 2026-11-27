<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');

    $from_date = isset($_POST['from_date']) ? $_POST['from_date'] : '';
    $to_date   = isset($_POST['to_date'])   ? $_POST['to_date']   : '';

    $dateCondition = '';
    if ($from_date != '' && $to_date != '') {
        $dateCondition = " AND DATE(x.`transaction_date`) BETWEEN '$from_date' AND '$to_date'";
    } elseif ($from_date != '') {
        $dateCondition = " AND DATE(x.`transaction_date`) >= '$from_date'";
    } elseif ($to_date != '') {
        $dateCondition = " AND DATE(x.`transaction_date`) <= '$to_date'";
    }

    $requestTypes = ['pending_release', 'released'];
    $pendingCounts = [];

    foreach ($requestTypes as $type) {
        if ($type == 'released') {
            $wherecon_data = " AND x.`expire_status` = '1' ";
        } else {
            $wherecon_data = " AND x.`expire_status` = '0' AND ( (x.`debit_account` IN ('61500200000013', '61500500000028') AND ( (x.`pending_status` = 'Rejected by Bank' AND x.`status_code` != 'S') OR (x.`pending_status` = 'Pending for Authorization/Release' AND (x.`status_code` != 'S' AND x.`status_code` IS NOT NULL)) OR (x.`pending_status` = 'Rejected by Bank' AND (x.`status_code` = '' OR x.`status_code` IS NULL))) ) OR (x.`debit_account` = '920030057733759' AND x.`status_code` = 'REJECTED') OR (x.`status_code` = 'J') )";
        }

        $query_data = "SELECT COUNT(*) AS count FROM `fin_online_payment_details` x WHERE 1=1 $wherecon_data $dateCondition AND NOT EXISTS ( SELECT 1 FROM `fin_payment_entry` fpe WHERE fpe.`preqnum` = x.`request_number` AND fpe.`pay_approval_stat` = '2' )";

        $result_data = mysqli_query($con, $query_data);
        $row_data    = mysqli_fetch_assoc($result_data);
        $pendingCounts[$type] = $row_data['count'];
    }

    echo json_encode($pendingCounts);
?>