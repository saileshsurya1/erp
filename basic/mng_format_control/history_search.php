<?php
require_once('../auth.php'); 
require_once('../config.php');
include('../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Kolkata");

if (isset($_POST['id'])) {
    $id = $_POST['id']; 
    // Replace with your actual query logic
    $resqry = "SELECT * FROM raise_format_control_history WHERE rfc_id='$id' ORDER BY id DESC";
    $resultapp = mysqli_query($con, $resqry);

    echo '<div class="table-responsive"><table class="table table-striped table-bordered">
    <thead>
    <tr class="bg-success">
    <th>Sl.NO</th>
    <th>Status</th>
    <th>Action By</th>
    <th>Date</th>
    <th>Message</th>
    <th>IP Address</th>
    </tr>
    </thead><tbody>';

    if (mysqli_num_rows($resultapp) == 0) {
        echo '<tr><td colspan="7" class="text-center">No record found</td></tr>';
    } else {
        $i = 1;
        while ($ftchappv = mysqli_fetch_object($resultapp)) {
            $empQry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchappv->approve_by' AND status='1'");
            $empData = mysqli_fetch_object($empQry);
            $empName = $empData ? $empData->fullname : 'Unknown';

            echo "<tr>
            <td>$i</td>
            <td class='text-warning2 fw-bolder'>{$ftchappv->stage_remark}</td>
            <td>$empName</td>
            <td>" . date('d-m-Y H:i:s', strtotime($ftchappv->approve_date)) . "</td>
            <td>{$ftchappv->dtlmsg}</td>
            <td>{$ftchappv->ip_add}</td>
            </tr>";
            $i++;
        }
    }

    echo '</tbody></table></div>';
} else {
    echo 'Please provide a valid ID.';
}
?>
