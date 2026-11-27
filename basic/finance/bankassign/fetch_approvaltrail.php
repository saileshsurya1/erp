<?php
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');
if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo '<div class="alert alert-warning text-center">Invalid Request ID</div>';
    exit;
}

$id = $_POST['id'];

$msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM bnkimp_req_aprvl_msg x INNER JOIN mstr_emp y ON x.stat_msg_by = y.id WHERE x.request_id = '$id' ORDER BY x.id ASC");
// echo "SELECT x.*, y.fullname FROM bnkimp_req_aprvl_msg x INNER JOIN mstr_emp y ON x.stat_msg_by = y.id WHERE x.request_id = '$id' ORDER BY x.id ASC";
// exit;

if (mysqli_num_rows($msgqr) > 0) {
    echo '<div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th>Sl.No</th>
                        <th>Status</th>
                        <th>Action By</th>
                        <th>Message</th>
                        <th>Trail Date</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>';
    
    $i = 1;
    while ($row = mysqli_fetch_object($msgqr)) {
        $approveTime = date('h:i A', strtotime($row->created_on));
        $dateFormat = getdateformat($con); // your date format function
        $formattedDate = date($dateFormat, strtotime($row->created_on));

        echo '<tr class="text-center">
                <td>' . $i++ . '</td>
                <td>' . htmlspecialchars($row->stage_remark) . '</td>
                <td>' . htmlspecialchars($row->fullname) . '</td>
                <td>' . htmlspecialchars($row->reqaprvlmsg) . '</td>
                <td>' . $formattedDate . ' ' . $approveTime . '</td>
                <td>' . $row->ipaddress . '</td>
            </tr>';
    }

    echo '</tbody></table></div>';
} else {
    echo '<div class="alert alert-warning text-center mb-0">
            <i class="fa-solid fa-circle-info me-2"></i>No approval records found.
          </div>';
}
?>
