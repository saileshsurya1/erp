<?php
include('../../config.php');
require_once('../../approvalmatrixfunction.php');

if (!isset($_POST['peid']) || empty($_POST['peid'])) {
    echo '<div class="alert alert-warning text-center">Invalid Request ID</div>';
    exit;
}

$rqstid = $_POST['peid'];

$msgqr = mysqli_query($con, "
    SELECT x.*, y.fullname 
    FROM payment_assign_cnfm_htry x 
    INNER JOIN mstr_emp y ON x.stat_msg_by = y.id 
    WHERE x.parent_id = '$rqstid' 
    ORDER BY x.id ASC
");

if (mysqli_num_rows($msgqr) > 0) {
?>
  <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover mb-0">
                    <thead class="bg-success text-white text-center">
                        <tr>
                            <th style="width: 60px;">Sl.No</th>
                            <th>Status</th>
                            <th>Action By</th>
                            <th>Message</th>
                            <th>Trail Date</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        while ($row = mysqli_fetch_object($msgqr)) {
                            $approveTime = date('h:i A', strtotime($row->created_on));
                            $dateFormat = getdateformat($con);
                            $formattedDate = date($dateFormat, strtotime($row->created_on));
                            ?>
                            <tr class="text-center">
                                <td><?php echo $i++; ?></td>
                                <td><?php echo htmlspecialchars($row->stage_remark); ?></td>
                                <td><?php echo htmlspecialchars($row->fullname); ?></td>
                                <td><?php echo htmlspecialchars($row->aprvlmsg); ?></td>
                                <td><?php echo $formattedDate . ' ' . $approveTime; ?></td>
                                <td><?php echo $row->ipaddress; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
<?php
} else {
    echo '<div class="alert alert-warning text-center mb-0">
            <i class="fa-solid fa-circle-info me-2"></i>No approval records found.
          </div>';
}
?>
