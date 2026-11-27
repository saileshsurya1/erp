<?php
ob_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: Final_Unassigned_Payments  excel downlod. By Sreedhar Panigrahi
# About Page: This page is used for Final_Unassigned_Payments request data download in EXCEL
# Creation By: Sreedhar Panigrahi
# Creation Date: 02-09-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 02-09-2025
# Database Tables: fin_statement_preview, fin_bankaccount, fin_bank, fin_work_capital, prj_organisation, mstr_emp
//======================================================================================
if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$query     = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$pageName  = isset($_GET['pageNam']) ? mysqli_real_escape_string($con, $_GET['pageNam']) : '';

if (empty($query) || empty($pageName)) {
    die("Invalid input.");
}

$url    = "finance/bankassign/confirmation_approval.php";
$menuid = getMenuById($con, $url);
$SiteDateFrmt = getdateformat($con);

$statement = mysqli_query($con, $query);
if (!$statement) {
    die("Error in query: " . mysqli_error($con));
}

$total_data = mysqli_num_rows($statement);

// Initialize mPDF
$mpdf = new mPDF('c', 'A4-L', 9, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Final Un-Assigned Payments</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage   = true;
$mpdf->watermarkImageAlpha  = 0.1;
$mpdf->watermarkImgBehind   = true;
$mpdf->watermarkImageSize   = 28;
ob_start();
?>

<style>
    table {
        border-collapse: collapse;
        width: 100%;
        font-size: 10px;
    }
    th, td {
        border: 1px solid #000;
        padding: 6px;
        text-align: center;
    }
    th {
        background-color: #dcecf2;
        font-weight: bold;
    }
    .nodata {
        text-align: center;
        padding: 15px;
        font-weight: bold;
        color: red;
    }
</style>

<table>
    <thead>
        <tr>
            <th>Sl. No</th>
            <th>Organisation Name</th>
            <th>Bank Name</th>
            <th>Branch Name</th>
            <th>Account Name</th>
            <th>Account Number</th>
            <th>Uploaded By</th>
            <th>Transaction Date</th>
            <th>Payment Req. No.</th>
            <th>Payee Name</th>
            <th>Payment Mode</th>
            <th>Transaction Type</th>
            <th>Transaction Amount</th>
            <th>Status</th>
            <th>Status Details</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($total_data > 0) {
            $i = 1;
            mysqli_data_seek($statement, 0);

            while ($fetchp = mysqli_fetch_object($statement)) {
                $payentid      = $fetchp->payentid;
                $organisation  = $fetchp->organisation;
                $bnkname       = $fetchp->bnkname;
                $branch        = $fetchp->branch;
                $accntname     = $fetchp->accntname;
                $accntnumber   = $fetchp->accntnumber;
                $UploadedByfullname = $fetchp->fullname;
                $transac_dt    = $fetchp->transac_dt;
                $pr_num        = $fetchp->pr_num;
                $payee_name    = $fetchp->payee_name;
                $payment_mode  = $fetchp->payment_mode;
                $transac_type  = $fetchp->transac_type;
                $TransAmnt     = $fetchp->TransAmnt;
                $stat          = $fetchp->confirmation_status;
                $stage_no      = $fetchp->confirmation_stage;
                $CrbyId        = $fetchp->frst_apprv;
                $CreatorDptId  = getdeptid($con, $CrbyId);

                $statusNM = ($stat == '0') ? 'Request Raised' : getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $payentid, 'stage_remark', 'status');

                if ($stat == 0 || $stat == 2) {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $CreatorDptId, $TransAmnt, $CrbyId, 'payment_assign_cnfm_htry', 'parent_id', 'stat_msg_by', 'status', 'id', $payentid, 'aprvstg', $fetchp->orgId);
                } else {
                    $data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $payentid, $stat, 'stat_msg_by', 'status');
                }

                echo "<tr>
                        <td>{$i}</td>
                        <td>" . (!empty($organisation) ? $organisation : "<b style='color:darkred'>Not Available</b>") . "</td>
                        <td>" . (!empty($bnkname) ? $bnkname : "<b style='color:darkred'>Not Available</b>") . "</td>
                        <td>" . (!empty($branch) ? $branch : "<b style='color:darkred'>Not Available</b>") . "</td>
                        <td>" . (!empty($accntname) ? $accntname : "<b style='color:darkred'>Not Available</b>") . "</td>
                        <td>" . (!empty($accntnumber) ? $accntnumber : "<b style='color:darkred'>Not Available</b>") . "</td>
                        <td>" . (!empty($UploadedByfullname) ? $UploadedByfullname : "<b style='color:darkred'>Not Available</b>") . "</td>
                        <td>" . (!empty($transac_dt) ? $transac_dt : "<b style='color:darkred'>Not Available</b>") . "</td>
                        <td>" . (!empty($pr_num) ? $pr_num : "<b style='color:darkred'>Not Available</b>") . "</td>
                        <td>" . (!empty($payee_name) ? $payee_name : "<b style='color:darkred'>Not Available</b>") . "</td>
                        <td>" . (!empty($payment_mode) ? $payment_mode : "<b style='color:darkred'>Not Available</b>") . "</td>
                        <td>" . (!empty($transac_type) ? $transac_type : "<b style='color:darkred'>Not Available</b>") . "</td>
                        <td>" . (!empty($TransAmnt) ? number_format($TransAmnt, 2) : "<b style='color:darkred'>Not Available</b>") . "</td>
                        <td>{$statusNM}</td>
                        <td>" . (!empty($data) ? $data : "<b style='color:darkred'>Not Available</b>") . "</td>
                    </tr>";
                $i++;
            }
        } else {
            echo "<tr><td colspan='15' class='nodata'>No data was found. Please try your request again or check the listing.</td></tr>";
        }
        ?>
    </tbody>
</table>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Final_unAssigned_Payments' . '.pdf', 'D');
exit();
?>
