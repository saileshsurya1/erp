<?php
// Set memory limit for PDF generation
ini_set('memory_limit', '256M');

require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'] ?? '';
// Note: Passing raw SQL via $_GET is a security risk. Ensure only authorized users access this.
$query = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$pageName = isset($_GET['pageNam']) ? mysqli_real_escape_string($con, $_GET['pageNam']) : '';
$headType = isset($_GET['headType']) ? mysqli_real_escape_string($con, $_GET['headType']) : 'Advance Rent Payments';

if (empty($query) || empty($pageName)) {
    die("Invalid input.");
}

// Fixed function to accept the extra parameters passed in the loop
function shownamefromidAlt($con, $fieldname, $table, $where, $order = '', $limit = '')
{
    $qry = "SELECT $fieldname FROM $table WHERE $where $order $limit";
    $result = $con->query($qry);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row[$fieldname];
    }
    return '';
}

$url = "finance/payment/AdvanceRentPayment/pendingAdvanceRent_payRequest.php";
$menuid = getMenuById($con, $url);

$stme12 = mysqli_query($con, $query);
if (!$stme12) {
    die("Error in query: " . mysqli_error($con));
}

$total_data = mysqli_num_rows($stme12);

// Initialize mPDF
$mpdf = new mPDF('c', 'A4-L', 9, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
$mpdf->SetHTMLHeader('<h2 align="center">' . htmlspecialchars($headType) . '</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("https://dev-test-erp.co.in/basic/settings/images/logo2.png");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.08;
$mpdf->watermarkImgBehind = true;

// Start buffering HTML content
ob_start();
?>

<style>
    table { border-collapse: collapse; width: 100%; font-size: 10px; font-family: Arial, sans-serif; }
    th, td { border: 1px solid #000; padding: 6px; text-align: center; }
    th { background-color: #dcecf2; font-weight: bold; }
    h2 { color: #4b4b4b; text-align: center; margin-bottom: 20px; }
    .nodata { text-align: center; padding: 15px; font-weight: bold; color: red; }
</style>

<table>
    <thead>
        <tr>
            <th> Sl. No </th>
            <th> Req. Type </th>
            <th> Req. No. </th>
            <th> Organization </th>
            <th> Creditor </th>
            <th> Rent Type </th>
            <th> Rent Purpose </th>
            <th> Req. Amount </th>
            <th> Created By </th>
            <th> Created Dt. </th>
            <th> Status </th>
            <th> Status Details </th>
        </tr>
    </thead>
    <tbody>
        <?php
        $rowCount = 0;
        if ($total_data > 0) {
            $i = 1;             
            while ($fetchp = mysqli_fetch_object($stme12)) {
                $pay_request_id  = $fetchp->pay_request_id;
                $organisation_id = $fetchp->organisation_id;
                $payreq_by_id    = $fetchp->payreq_by_id;
                $payreq_amt      = $fetchp->payreq_amt;
                $status          = $fetchp->payreq_status;
                $stageNo         = $fetchp->current_aprvl_stage;

                $group_idFrmHis = shownamefromidAlt($con, 'group_id', 'fin_payreq_aprvl_msg', "payreqid = '$pay_request_id'", 'ORDER BY id DESC', 'LIMIT 1');
                $CreatorDptId   = getdeptid($con, $payreq_by_id);
                $created_on     = date('d-m-Y H:i:s', strtotime($fetchp->CreatedDtTime));
                
                $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, 'stage_remark', 'payreq_status');

                if ($status == 0 || $status == 2) {
                    $data = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $CreatorDptId, $payreq_amt, $payreq_by_id, 'fin_payreq_aprvl_msg', 'payreqid', 'stat_msg_by', 'payreq_status', 'id', $pay_request_id, 'reqaprvstg', $organisation_id, 'group_id', $group_idFrmHis, 'fin_all_pay_request', 'payreq_status', 'current_aprvl_stage');
                } else {
                    $data = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, $status, 'stat_msg_by', 'payreq_status');
                }
                
                $parallel_stageremark = getapprovalremark($con, $menuid, 'fin_payreq_aprvl_msg', $pay_request_id, $stageNo, 'payreqid', 'reqaprvstg', 'payreq_status', $payreq_amt);
                $full_details = $data . ' [' . $parallel_stageremark . ' ]';

                $showRow = true;
                if ($pageName == 'approvalPending') {
                    $action_button_show = checkbutton($con, $menuid, $stageNo, $status, '', '', $CreatorDptId, $payreq_amt, 'fin_payreq_aprvl_msg', 'payreqid', $pay_request_id, 'stat_msg_by', 'payreq_status', $payreq_by_id, 'reqaprvstg', $organisation_id, 'group_id', $group_idFrmHis);
                    $approverIds = explode(',', $action_button_show);
                    if (!in_array($sessionid, $approverIds)) {
                        $showRow = false;
                    }
                }

                if ($showRow) {
                    $rowCount++;
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo htmlspecialchars($fetchp->request_for); ?></td>
                        <td><?php echo htmlspecialchars($fetchp->pr_num); ?></td>
                        <td><?php echo htmlspecialchars($fetchp->organisation); ?></td>
                        <td><?php echo htmlspecialchars($fetchp->companynm); ?></td>
                        <td><?php echo htmlspecialchars($fetchp->rentType); ?></td>
                        <td><?php echo htmlspecialchars($fetchp->rentPurpose); ?></td>
                        <td><?php echo number_format($payreq_amt, 2); ?></td>
                        <td><?php echo htmlspecialchars($fetchp->fullname); ?></td>
                        <td><?php echo $created_on; ?></td>
                        <td><?php echo htmlspecialchars($statusNM); ?></td>
                        <td><?php echo htmlspecialchars($full_details); ?></td>
                    </tr>
                    <?php
                    $i++;
                }
            }
        }

        if ($rowCount === 0) {
            echo "<tr><td colspan='12' class='nodata'>No data was found. Please try your request again or check the listing.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
if (ob_get_length()) ob_end_clean(); 

$mpdf->Output('Advance-Rent-Payment_' . $pageName . '.pdf', 'D');
exit();
?>