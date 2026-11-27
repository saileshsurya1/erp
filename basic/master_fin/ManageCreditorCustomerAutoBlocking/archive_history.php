<?php
include('../../approvalmatrixfunction.php');
require_once('../../config.php');
// History details of block unblock in view page
if (isset($_POST['action']) && $_POST['action'] == 'view_history') {
    $id     = $_POST['id'];
    $query  = "SELECT sts_remark, msg, approve_date, approve_by, appv_ip FROM fin_creditor_customer_auto_blocking_history  WHERE parent_id = '$id' ORDER BY id DESC";
    $result = mysqli_query($con, $query);
    if (mysqli_num_rows($result) > 0) {
        $output = '<table class="table table-bordered mb-0">
        <tr class="bg-success">
            <th class="text-center">Sl No.</th>
            <th class="text-center">Remark</th>
            <th class="text-center">Message</th>
            <th class="text-center">Approved Date</th>
            <th class="text-center">Approved By</th>
            <th class="text-center">IP Address</th>
        </tr>';
        $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            $output .= "<tr>
            <td>" . $i++ . "</td>
            <td>{$row['sts_remark']}</td>
            <td>{$row['msg']}</td>
            <td>" . (!empty($row['approve_date']) ? date(getdateformat($con) . ' H:i:s', strtotime($row['approve_date'])) : 'Not Available') . "</td>
            <td>" . getAllemployeedetails($con, $row['approve_by']) . "</td>
            <td>{$row['appv_ip']}</td>
        </tr>";
        }
        $output .= '</table>';
        echo $output;
    }
}
