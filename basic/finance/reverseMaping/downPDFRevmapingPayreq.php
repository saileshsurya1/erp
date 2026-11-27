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
$url = "finance/reverseMaping/OthpayReversemapList.php";
$menuid = getMenuById($con, $url);

$stme12 = mysqli_query($con, $query);
if (!$stme12) {
    die("Error in query: " . mysqli_error($con));
}

$total_data = mysqli_num_rows($stme12);

// Initialize mPDF
$mpdf = new mPDF('c', 'A4-L', 9, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Reverse Mapping Pending - Work vendor to Job Order</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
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
            <th>S/N</th>
            <th>Req. Number</th>
            <th>Request Date</th>
            <th>Request Amount</th>
            <th>Organisation</th>
            <th>Project Name</th>
            <th>Sub-Project Name</th>
            <th>Head Name</th>
            <th>Particular Name</th>
            <th>Responsible Persion</th>
            <th>Map to- Number</th>
            <th>Created By</th>
            <th>Status</th>
            <th>Status Details</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($total_data > 0) {
            $url = "finance/reverseMaping/OthpayReversemapList.php";
            $menuid = getMenuById($con, $url);
            $i = $start + 1;
            mysqli_data_seek($stme12, 0); // Reset result pointer

            while ($fetchp = mysqli_fetch_object($stme12)) {
                if ($pageName == 'rvmpF') {
                    // Extract data for rvmpF
                    $pr_num = $fetchp->pr_num;
                    $created_on = date('d-m-Y', strtotime($fetchp->payreq_dt));
                    $payreq_amt = $fetchp->payreq_amt;
                    $organisation = $fetchp->organisation;
                    $pname = $fetchp->pname;
                    $spname = $fetchp->spname;
                    $subtypenm = $fetchp->subtypenm;
                    $prtclrId = $fetchp->prtclr;
                    $jo_number = 'Not Available';
                    $fullname = $fetchp->fullname;
                    $RespersonName = $fetchp->RespersonName;
                    $status = 'Not Created';
                    $status_details = 'Rev. Mapping Pending';

                    $lnkwith = $fetchp->lnkwith;
                    $col_nm = $fetchp->col_nm;
                    $prtclrNm = shownamefromidAlt($con, "$col_nm", "$lnkwith", "id='$prtclrId'");

                    echo "<tr>
                        <td>{$i}</td>
                        <td>{$pr_num}</td>
                        <td>{$created_on}</td>
                        <td>" . number_format($payreq_amt, 2) . "</td>
                        <td>{$organisation}</td>
                        <td>{$pname}</td>
                        <td>{$spname}</td>
                        <td>{$subtypenm}</td>
                        <td>{$prtclrNm}</td>
                        <td>{$RespersonName}</td>
                        <td>{$jo_number}</td>
                        <td>{$fullname}</td>
                        <td>{$status}</td>
                        <td>{$status_details}</td>
                    </tr>";
                    $i++;
                } else if ($pageName == 'approvalPending') {
                    $revmapId = $fetchp->revmapId;
                    $status = $fetchp->status;
                    $stageNo = $fetchp->stageNo;
                    $createdDt = $fetchp->createdDt;
                    $pr_num = $fetchp->revmap_pr_num;
                    $payreq_amt = $fetchp->payreq_amt;
                    $prtclrId = $fetchp->prtclrId;
                    $prjid = $fetchp->prjid;
                    $subprj_id = $fetchp->subprj_id;
                    $organisation = $fetchp->organisation;
                    $pname = $fetchp->pname;
                    $spname = $fetchp->spname;
                    $createdBy = $fetchp->createdBy;
                    $mapto_no = $fetchp->mapto_no;
                    $fullname = $fetchp->fullname;
                    $RespersonName = $fetchp->RespersonName;
                    $subtypenm = $fetchp->subtypenm;
                    $isRequired = $fetchp->isRequired;

                    $CreatorDptId = getdeptid($con, $createdBy);
                    $gettable = 'fin_reversMappingsp_history';
                    $colfield1 = 'revmapId';
                    $colfield2 = 'CreatedBy';
                    $colfield3 = 'status';
                    $stageColumnHistory = 'stageNo';
                    if ($isRequired == '0') {
                        $url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
                        $menuid = getMenuById($con, $url);
                        $mapto_no = "<small style='color:red'>Mapping Not Required<small>";
                        $bkClr = "background: cornsilk;";
                    } else {
                        if ($othrhead == '1') {
                            $mapto_no = 'PO-' . $mapto_no;
                        } else if ($othrhead == '2') {
                            $mapto_no = 'JO-' . $mapto_no;
                        }
                        $bkClr = '';
                    }

                    $action_button_show = checkbutton($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $CreatorDptId, $payreq_amt, $gettable, $colfield1, $revmapId, $colfield2, $colfield3, $createdBy, $stageColumnHistory);
                    $approverIds = explode(',', $action_button_show);

                    if (in_array($sessionid, $approverIds)) {
                        $lnkwith = $fetchp->lnkwith;
                        $col_nm = $fetchp->col_nm;

                        $prtclrNm = shownamefromidAlt($con, "$col_nm", "$lnkwith", "id='$prtclrId'");
                        $created_on = date('d-m-Y H:i:s', strtotime($createdDt));
                        $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, 'remark', 'status');

                        if ($status == 0 || $status == 2) {
                            $data = payliststatuswith($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $CreatorDptId, $payreq_amt, $createdBy, 'fin_reversMappingsp_history', 'revmapId', 'CreatedBy', 'status', 'id', $revmapId, 'stageNo');
                        } else {
                            $data = statuswithother($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, $status, 'createdBy', 'status');
                        }

                        echo "<tr>
                            <td>{$i}</td>
                            <td>{$pr_num}</td>
                            <td>{$created_on}</td>
                            <td>" . number_format($payreq_amt, 2) . "</td>
                            <td>{$organisation}</td>
                            <td>{$pname}</td>
                            <td>{$spname}</td>
                            <td>{$subtypenm}</td>
                            <td>{$prtclrNm}</td>
                            <td>{$RespersonName}</td>
                            <td>{$mapto_no}</td>
                            <td>{$fullname}</td>
                            <td>{$statusNM}</td>
                            <td>{$data}</td>
                        </tr>";
                        $i++;
                    }
                } else {
                    if ($total_data > 0) {
                        $i = $start + 1;
                        mysqli_data_seek($stme12, 0); // Reset pointer

                        while ($fetchp = mysqli_fetch_object($stme12)) {

                            $pr_num = $fetchp->revmap_pr_num;
                            $created_on = date('d-m-Y H:i:s', strtotime($fetchp->createdDt));
                            $payreq_amt = $fetchp->payreq_amt;
                            $organisation = $fetchp->organisation;
                            $pname = $fetchp->pname;
                            $spname = $fetchp->spname;
                            $subtypenm = $fetchp->subtypenm;
                            $prtclrId = $fetchp->prtclrId;
                            $isRequired = $fetchp->isRequired;
                            $mapto_no = $fetchp->mapto_no;
                            $fullname = $fetchp->fullname;
                            $RespersonName = $fetchp->RespersonName;
                            $status = $fetchp->status;
                            $revmapId = $fetchp->revmapId;
                            $createdBy = $fetchp->createdBy;
                            $stageNo = $fetchp->stageNo;
                            $prjid = $fetchp->prjid;
                            $subprj_id = $fetchp->subprj_id;
                            $CreatorDptId = getdeptid($con, $createdBy);

                            $lnkwith = $fetchp->lnkwith;
                            $col_nm = $fetchp->col_nm;
                            if ($isRequired == '0') {
                                $url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
                                $menuid = getMenuById($con, $url);
                                $mapto_no = "<small style='color:red'>Mapping Not Required<small>";
                                $bkClr = "background: cornsilk;";
                            } else {
                                if ($othrhead == '1') {
                                    $mapto_no = 'PO-' . $mapto_no;
                                } else if ($othrhead == '2') {
                                    $mapto_no = 'JO-' . $mapto_no;
                                }
                                $bkClr = '';
                            }
                            $prtclrNm = shownamefromidAlt($con, "$col_nm", "$lnkwith", "id='$prtclrId'");

                            if ($status == '0') {
                                $statusNM = 'Request Raised';
                            } else {
                                $statusNM = getstatus($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, 'remark', 'status');
                            }

                            if ($status == 0 || $status == 2) {
                                $status_details = payliststatuswith($con, $menuid, $stageNo, $status, $prjid, $subprj_id, $CreatorDptId, $payreq_amt, $createdBy, 'fin_reversMappingsp_history', 'revmapId', 'CreatedBy', 'status', 'id', $revmapId, 'stageNo');
                            } else {
                                $status_details = statuswithother($con, 'fin_reversMappingsp_history', 'revmapId', $revmapId, $status, 'createdBy', 'status');
                            }

                            echo '
                            <tr>
                                <td>' . $i . '</td>
                                <td>' . $pr_num . '</td>
                                <td>' . $created_on . '</td>
                                <td>' . number_format($payreq_amt, 2) . '</td>
                                <td>' . $organisation . '</td>
                                <td>' . $pname . '</td>
                                <td>' . $spname . '</td>
                                <td>' . $subtypenm . '</td>
                                <td>' . $prtclrNm . '</td>
                                <td>' . $RespersonName . '</td>
                                <td>' . $mapto_no . '</td>
                                <td>' . $fullname . '</td>
                                <td>' . $statusNM . '</td>
                                <td>' . $status_details . '</td>
                            </tr>';
                            $i++;
                        }
                    }
                }
            }
            if ($i == $start + 1) {
                echo "<tr><td colspan='13' class='nodata'>No data was found. Please try your request again or check the listing.</td></tr>";
            }
        } else {
            echo "<tr><td colspan='13' class='nodata'>No data was found. Please try your request again or check the listing.</td></tr>";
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