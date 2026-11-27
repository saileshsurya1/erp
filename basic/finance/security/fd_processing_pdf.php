<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/vendor/autoload.php');

if (session_id() == '') {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

$tabid = $_GET['id'] ?? '11';
$sesid = $_GET['sesid'] ?? $sessionid;
$date1 = $_GET['from_date'] ?? '';
$date2 = $_GET['to_date'] ?? '';
$fd_no = mysqli_real_escape_string($con, $_GET['fd_no'] ?? '');
$accnt_no = mysqli_real_escape_string($con, $_GET['account_no'] ?? '');
$emp_name = mysqli_real_escape_string($con, $_GET['emp_name'] ?? '');
$bank_nm = mysqli_real_escape_string($con, $_GET['bank_nm'] ?? '');
$status = mysqli_real_escape_string($con, $_GET['status'] ?? '');
$altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch'] ?? '');
$org = mysqli_real_escape_string($con, $_GET['org'] ?? '');

$dates = "";
if ($date1 != '' && $date2 != '') {
    $d1 = date("Y-m-d", strtotime($date1));
    $d2 = date("Y-m-d", strtotime($date2));
    $dates .= " AND CAST(f.`fd_date` AS DATE) >= '$d1' AND CAST(f.`fdexpr_date` AS DATE) <= '$d2' ";
} elseif ($date1 != '') {
    $d1 = date("Y-m-d", strtotime($date1));
    $dates .= " AND DATE(f.`fd_date`) = '$d1' ";
} elseif ($date2 != '') {
    $d2 = date("Y-m-d", strtotime($date2));
    $dates .= " AND DATE(f.`fdexpr_date`) = '$d2' ";
}

$statusFilter = "";
if ($status !== '') {
    if ($status == '0') {
        $statusFilter = " AND (f.`status` = '0' OR f.`status` = '2') ";
    } else {
        $statusFilter = " AND f.`status` = '$status' ";
    }
}

$search = " AND p.`id` LIKE '%$org%' AND f.`fd_no` LIKE '%$fd_no%' AND f.`accntno` LIKE '%$accnt_no%' AND f.`created_by` LIKE '%$emp_name%' AND f.`fd_banknm` LIKE '%$bank_nm%' $statusFilter ";
$search_2 = "";
if (!empty($altbsurch)) {
    $search_2 = " AND (f.`fd_no` LIKE '%$altbsurch%' OR f.`accntno` LIKE '%$altbsurch%' OR f.`fd_banknm` LIKE '%$altbsurch%' OR f.`fdexpr_date` LIKE '%$altbsurch%' OR f.`fd_date` LIKE '%$altbsurch%' OR f.`fd_amt` LIKE '%$altbsurch%' OR f.`fd_lien` LIKE '%$altbsurch%' OR p.`organisation` LIKE '%$altbsurch%' OR m.`fullname` LIKE '%$altbsurch%') ";
}

$baseSelect = "SELECT f.`id`,f.`orgnist`,f.`accntno`,f.`bank_ifsc`,f.`fd_banknm`,f.`ciforcrn_no`,f.`fd_no`,f.`fd_amt`,f.`remaingfd_amt`,f.`fd_date`,f.`fdexpr_date`,f.`fd_days`,f.`instcrdfq`,f.`fb_rateint`,f.`matr_amt`,f.`autornw_fd`,f.`fd_lien`,f.`fd_attch`,f.`created_by`,f.`status`,f.`stage_no`, p.id as pid, p.organisation as pname, m.id as mid, m.fullname as mname 
               FROM fin_fddtls as f 
               INNER JOIN prj_organisation as p on f.orgnist = p.id 
               INNER JOIN mstr_emp as m on f.created_by = m.id ";

$tab_title = "All FD Listing";
if ($tabid == 'my') {
    $query = $baseSelect . " WHERE f.created_by = '$sesid' $dates $search $search_2 ORDER BY f.id DESC";
    $tab_title = "My FD Listing";
} elseif ($tabid == '0') {
    $query = $baseSelect . " WHERE (f.status = '0' OR f.status = '2') $dates $search $search_2 ORDER BY f.id DESC";
    $tab_title = "Pending FD Listing";
} elseif ($tabid == '1') {
    $query = $baseSelect . " WHERE f.status = '1' AND f.created_by = '$sesid' $dates $search $search_2 ORDER BY f.id DESC";
    $tab_title = "Approved FD Listing";
} elseif ($tabid == '6') {
    $query = $baseSelect . " WHERE f.status = '6' AND f.created_by = '$sesid' $dates $search $search_2 ORDER BY f.id DESC";
    $tab_title = "Rejected FD Listing";
} elseif ($tabid == '3') {
    $query = $baseSelect . " WHERE f.status = '3' AND f.created_by = '$sesid' $dates $search $search_2 ORDER BY f.id DESC";
    $tab_title = "Recheck FD Listing";
} elseif ($tabid == '4') {
    $query = $baseSelect . " WHERE f.status = '4' $dates $search $search_2 ORDER BY f.id DESC";
    $tab_title = "Hold FD Listing";
} else {
    $query = $baseSelect . " WHERE 1=1 $dates $search $search_2 ORDER BY f.id DESC";
}

$result = mysqli_query($con, $query);

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4-L',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 12,
    'margin_bottom' => 12,
]);
$mpdf->SetTitle('FD Processing Report');

ob_start();
?>
<style>
    body { font-family: sans-serif; font-size: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    th { background-color: #2c3e50; color: #ffffff; padding: 6px 4px; font-size: 9px; text-align: center; border: 1px solid #ddd; }
    td { padding: 5px 4px; font-size: 9px; border: 1px solid #ddd; vertical-align: middle; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .font-bold { font-weight: bold; }
    .header-table { border: none; margin-bottom: 10px; }
    .header-table td { border: none; padding: 2px; }
</style>

<table class="header-table">
    <tr>
        <td style="width: 70%;">
            <h2 style="margin:0; color:#2c3e50;">SURYAM GROUP</h2>
            <h4 style="margin:2px 0; color:#555;">FD Processing Report - <?php echo $tab_title; ?></h4>
        </td>
        <td style="width: 30%; text-align: right;">
            <p style="margin:0;"><b>Date:</b> <?php echo date('d-m-Y H:i'); ?></p>
            <p style="margin:0;"><b>Printed By:</b> <?php echo htmlspecialchars($_SESSION['ERP_SESS_FULLNAME'] ?? 'User'); ?></p>
        </td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th style="width: 25px;">#</th>
            <th>Organisation</th>
            <th>FD No</th>
            <th>FD Date</th>
            <th>Exp Date</th>
            <th>Original Amount</th>
            <th>Available Principal</th>
            <th>Bank Name</th>
            <th>Account No</th>
            <th>Raised By</th>
            <th>Status</th>
            <th>Status Details</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $i = 1;
    $tot_orig = 0;
    $tot_avail = 0;
    $menuurl = "finance/security/allfd.php";
    $menuid = getMenuById($con, $menuurl);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($fetch = mysqli_fetch_object($result)) {
// sailesh start 25-09-2026
            $tot_approved_deductions = 0;
            $tot_interest_to_bal = 0;
            $calc_qry = mysqli_query($con, "SELECT 
                SUM(requested_principal) as tot_approved, 
                SUM(CASE WHEN interest_adjustment = 'balance_amount' THEN interest_received ELSE 0 END) as tot_interest_to_bal 
                FROM fin_fd_transactions WHERE parent_fd_id = '$fetch->id' AND status = 1");
            if ($calc_row = mysqli_fetch_object($calc_qry)) {
                $tot_approved_deductions = floatval($calc_row->tot_approved);
                $tot_interest_to_bal = floatval($calc_row->tot_interest_to_bal);
            }
            $avail = floatval($fetch->fd_amt) - $tot_approved_deductions + $tot_interest_to_bal;
            if (isset($fetch->remaingfd_amt) && $fetch->remaingfd_amt !== null && $fetch->remaingfd_amt !== '' && $fetch->remaingfd_amt != 0) {
                $avail = floatval($fetch->remaingfd_amt);
            }
// 25-09-2026 end
            $tot_orig += floatval($fetch->fd_amt);
            $tot_avail += $avail;

            $stat = $fetch->status;
            $statusText = 'Pending';
            $statusDetails = '';
            if ($stat == 1) {
                $statusText = 'Approved';
            } elseif ($stat == 6) {
                $statusText = 'Rejected';
            } elseif ($stat == 4) {
                $statusText = 'Hold';
            } elseif ($stat == 3) {
                $statusText = 'Recheck';
            } elseif ($stat == 9) {
                $statusText = 'Cancelled';
            } elseif ($stat == 5) {
                $statusText = 'Encashed';
            }

            // Get last history details
            $h_sql = mysqli_query($con, "SELECT h.remark, h.message, m.fullname FROM fin_fd_enquiry_msgs h LEFT JOIN mstr_emp m ON m.id = h.created_by WHERE h.fd_id = '{$fetch->id}' ORDER BY h.id DESC LIMIT 1");
            if ($h_row = mysqli_fetch_object($h_sql)) {
                $statusDetails = htmlspecialchars($h_row->remark . ' - ' . $h_row->fullname);
            }
            ?>
            <tr>
                <td class="text-center"><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($fetch->pname); ?></td>
                <td class="text-center font-bold"><?php echo htmlspecialchars($fetch->fd_no); ?></td>
                <td class="text-center"><?php echo date('d-m-Y', strtotime($fetch->fd_date)); ?></td>
                <td class="text-center"><?php echo date('d-m-Y', strtotime($fetch->fdexpr_date)); ?></td>
                <td class="text-right">₹<?php echo number_format($fetch->fd_amt, 2); ?></td>
                <td class="text-right font-bold" style="color:#27ae60;">₹<?php echo number_format($avail, 2); ?></td>
                <td><?php echo htmlspecialchars($fetch->fd_banknm); ?></td>
                <td class="text-center"><?php echo htmlspecialchars($fetch->accntno); ?></td>
                <td><?php echo htmlspecialchars($fetch->mname); ?></td>
                <td class="text-center font-bold"><?php echo $statusText; ?></td>
                <td><?php echo $statusDetails; ?></td>
            </tr>
            <?php
        }
        ?>
        <tr style="background-color: #f2f2f2; font-weight: bold;">
            <td colspan="5" class="text-right">Total:</td>
            <td class="text-right">₹<?php echo number_format($tot_orig, 2); ?></td>
            <td class="text-right" style="color:#27ae60;">₹<?php echo number_format($tot_avail, 2); ?></td>
            <td colspan="5"></td>
        </tr>
        <?php
    } else {
        ?>
        <tr>
            <td colspan="12" class="text-center" style="padding: 15px;">NO RECORDS FOUND.</td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('FD_Processing_Report.pdf', 'I');
exit;