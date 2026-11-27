<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');

if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$query = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$pageName = isset($_GET['pageNam']) ? mysqli_real_escape_string($con, $_GET['pageNam']) : '';
$headType = isset($_GET['headType']) ? mysqli_real_escape_string($con, $_GET['headType']) : 'Direct Debit Payments';

if (empty($query) || empty($pageName)) {
    die("Invalid input.");
}
function shownamefromidAlt($con, $fieldname, $table, $where)
{
    $qry = "SELECT $fieldname FROM $table WHERE $where ";
    $result = $con->query($qry);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fieldname = $row[$fieldname];
        }
        return $fieldname;
    }
}
$url = "finance/DirectPayment/directPaylist.php";
$menuid = getMenuById($con, $url);

$stme12 = mysqli_query($con, $query);
if (!$stme12) {
    die("Error in query: " . mysqli_error($con));
}

$total_data = mysqli_num_rows($stme12);

// Initialize mPDF
$mpdf = new mPDF('c', 'A4-L', 9, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">' . $headType . '</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
// SetWatermarkImage parameters: 
// 2. Alpha/Opacity (0.1)
// 3. Size in millimeters (array(width, height) OR a single number for width)
// 4. Position ('P' centers it on the page)
$mpdf->SetWatermarkImage("https://erpsurya.co.in/basic/settings/images/logo2.png", 0.1, array(60, 60), 'P');


ob_start();
?>

<style>
    table {
        border-collapse: collapse;
        width: 100%;
        font-size: 10px;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 6px;
        text-align: center;
    }

    th {
        background-color: #dcecf2;
        font-weight: bold;
    }

    h2 {
        color: #4b4b4b;
        text-align: center;
        margin-bottom: 20px;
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
            <th>Req. Type</th>
            <th>Req. No.</th>
            <th>Organisation</th>
            <th>Project</th>
            <th>Sub-Project</th>
            <th>Head Category</th>
            <th>Particular Name</th>
            <th>Order Number</th>
            <th>Req. Amount</th>
            <th>Created By</th>
            <th>Created Dt.</th>
            <th>Status.</th>
            <th>Status Details</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($total_data > 0) {
            $i = $start + 1;
            mysqli_data_seek($stme12, 0); // Reset result pointer

            while ($fetchp = mysqli_fetch_object($stme12)) {
                $DirectId = $fetchp->DirectId;
                $paymentType = $fetchp->paymentType;
                $CrbyId = $fetchp->CrbyId;
                $createdDt = $fetchp->createdDt;
                $reqNo = $fetchp->reqNo;
                $orgId = $fetchp->orgId;
                $prjId = $fetchp->prjId;
                $sprjId = $fetchp->sprjId;
                $paymentTypTo_no = $fetchp->paymentTypTo_no;    // PO  || JO || Rent number
                $paymentLedgerTo_no = $fetchp->paymentLedgerTo_no;   // Vendor || Supplier || Rent Vendor
                $reqAmount = $fetchp->reqAmount;
                $status = $fetchp->status;
                $stageNo = $fetchp->stageNo;
                $fullname = $fetchp->fullname;
                $organisation = $fetchp->organisation;
                $pname = $fetchp->pname;
                $spname = $fetchp->spname;
                $CreatorDptId = getdeptid($con, $CrbyId);
                
                $subtypenm = $fetchp->subtypenm;
                $paymentType_code = $fetchp->paymentType_code;
                switch ($paymentType_code) {
                    case '1': //Debit to PO
                        $paymentTypTo_no = 'PO-' . $paymentTypTo_no;
                        break;
                    case '2': //Debit to PO & Ledger
                        $paymentTypTo_no = 'PO-' . $paymentTypTo_no;
                        break;
                    case '3': //Debit to JO
                        $paymentTypTo_no = 'JO-' . $paymentTypTo_no;
                        break;
                    case '4'://Debit to JO & Ledger
                        $paymentTypTo_no = 'JO-' . $paymentTypTo_no;
                        break;
                    case '5'://Debit to Ledger
                        $paymentTypTo_no = '<b style="color:black;">Not Used</b>';
                        break;
                    default:
                        $paymentTypTo_no = '<b style="color:black;">Not Used</b>';
                        $textColor = 'black';
                        break;
                }
                

                $showRow = true;
                if ($pageName === 'approvalPending') {
                    $gettable = 'fin_direct_payments_his';
                    $colfield1 = 'directPayid';
                    $colfield2 = 'createdBy';
                    $colfield3 = 'status';
                    $stageColumnHistory = 'stageNo';
                    $action_button_show = checkbutton( $con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $gettable, $colfield1, $DirectId, $colfield2, $colfield3, $CrbyId, $stageColumnHistory,$orgId);
                    $approverIds = explode(',', $action_button_show);
                    $showRow = in_array($sessionid, $approverIds);
                }

                if ($showRow) {
                    $lnkwith = $fetchp->lnkwith;
                    $col_nm = $fetchp->col_nm;
                    $partcularNm = !empty($col_nm) ? shownamefromidAlt($con, $col_nm, $lnkwith, "id=$paymentLedgerTo_no") : '';

                    $created_on = date('d-m-Y H:i:s', strtotime($createdDt));
                    $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_direct_payments_his', 'directPayid', $DirectId, 'dynamicRemark', 'status');

                    if ($status == 0 || $status == 2) {
                        $data = payliststatuswith($con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $CrbyId, 'fin_direct_payments_his', 'directPayid', 'createdBy', 'status', 'id', $DirectId, 'stageNo', $orgId);
                    } else {
                        $data = statuswithother($con, 'fin_direct_payments_his', 'directPayid', $DirectId, $status, 'createdBy', 'status');
                    }

                    echo "<tr>
                            <td>{$i}</td>
                            <td>{$paymentType}</td>
                            <td>{$reqNo}</td>
                            <td>{$organisation}</td>
                            <td>{$pname}</td>
                            <td>{$spname}</td>
                            <td>{$subtypenm}</td>
                            <td>{$partcularNm}</td>
                            <td>{$paymentTypTo_no}</td>
                            <td>" . number_format($reqAmount, 2) . "</td>
                            <td>{$fullname}</td>
                            <td>{$created_on}</td>
                            <td>{$statusNM}</td>
                            <td>{$data}</td>
                        </tr>";
                    $i++;
                }
            }

            if ($i === $start + 1) {
                echo "<tr><td colspan='12' class='nodata'>No data was found. Please try your request again or check the listing.</td></tr>";
            }
        } else {
            echo "<tr><td colspan='12' class='nodata'>No data was found. Please try your request again or check the listing.</td></tr>";
        }

        ?>
    </tbody>
</table>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output($pageName . '.pdf', 'D');
exit();
?>