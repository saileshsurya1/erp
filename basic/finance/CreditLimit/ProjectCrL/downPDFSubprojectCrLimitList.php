<?php
ob_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');

if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

$query = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$pageName = isset($_GET['pageNam']) ? mysqli_real_escape_string($con, $_GET['pageNam']) : '';


if (empty($query) || empty($pageName)) {
    die("Invalid input.");
}
$statement = mysqli_query($con, $query);
if (!$statement) {
    die("Error in query: " . mysqli_error($con));
}

$total_data = mysqli_num_rows($statement);
$mpdf = new mPDF('c', 'A4-L', 8, 'Arial', 8, 8, 12, 12, 3, 3);

header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Sub-Project Credit Limit</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("https://erpsurya.co.in/basic/settings/images/logo2.png");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 10;
ob_start();
$url = "finance/CreditLimit/ProjectCrL/projectCrList.php";
$menuid = getMenuById($con, $url);
?>
<style>
    h2 {
        color: darkred;
    }


    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
    }

    th {
        background-color: #b0ccc9ff;
    }
</style>

<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table border="1">
                <thead>
                    <tr>
                        <th id="sn" class="text-center fw-bold">Sl. No</th>
                        <th id="Name" class="text-center fw-bold"> Project Name</th>
                        <th id="Value" class="text-center fw-bold" style="width: 120px;"> Project Value</th>
                        <th id="Percentage" class="text-center fw-bold" style="width: 50px;">Credit(%)</th>
                        <th id="Amount" class="text-center fw-bold"> Credit Amount</th>
                        <th id="Active" class="text-center fw-bold" style="width:74px">Active Date </th>
                        <th id="Expiry" class="text-center fw-bold" style="width:74px">Expiry Date</th>
                        <th id="Created" class="text-center fw-bold"> Created By</th>
                        <th id="On" class="text-center fw-bold" style="width:74px"> Created On</th>
                        <th id="sts" class="text-center fw-bold" style="width: 70px;">Status </th>
                        <th id="stsd" class="text-center fw-bold" style="width: 150px;"> Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($pageName == 'all') {
                        if ($total_data > 0) {
                            $i = 1; // Assuming no pagination
                            while ($fetchp = mysqli_fetch_object($statement)) {
                                $id = $fetchp->id;
                                $credit_type = $fetchp->credit_type;
                                $req_no = $fetchp->req_no;
                                $project_id = $fetchp->project_id;
                                $Orginal_value = $fetchp->Orginal_value;
                                $credit_prcnt = $fetchp->credit_prcnt;
                                $credit_amount = $fetchp->credit_amount;
                                $form_date = date('d-m-Y', strtotime($fetchp->form_date));
                                $exp_date = date('d-m-Y', strtotime($fetchp->exp_date));
                                $status = $fetchp->status;
                                $stage_no = $fetchp->stageNo;
                                $created_by = $fetchp->created_by;
                                $created_dt = date('d-m-Y', strtotime($fetchp->created_dt));
                                $fullname = $fetchp->fullname;
                                $pname = $fetchp->pname;

                                $deptid = getdeptid($con, $created_by);
                                $dtlstable = "project_cr_limit_history";
                                $dtlsrefidcol = "ref_id";
                                $dtlsapprovercol = "approve_by";
                                $dtlsstatuscol = "status";
                                $tblid = $id;
                                $refid = 'id';

                                if ($status == 0 || $status == 2) {
                                    $data = payliststatuswith($con, $menuid, $stage_no, $status, $project_id, '', $deptid, $credit_amount, $created_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid);
                                } else {
                                    $data = statuswithother($con, 'project_cr_limit_history', 'ref_id', $id, $status, 'approve_by');
                                }
                                $stname = getstatus($con, 'project_cr_limit_history', 'ref_id', $id, 'remark', 'status');
                                if ($stname == 'Not Available') {
                                    $stname = 'Raised';
                                }

                                $SpStatusFun = getStsandStsdtlsStyle($status);
                                $ststyle = $SpStatusFun['ststyle'];
                                $stsbatch = $SpStatusFun['stsbatch'];
                                $detststyle = $SpStatusFun['detststyle'];

                                echo '<tr>';
                                echo '<td class="text-center">' . $i . '</td>';
                                echo '<td class="text-left">' . $pname . '</td>';
                                echo '<td class="text-right">' . $Orginal_value . '</td>';
                                echo '<td class="text-center">' . $credit_prcnt . ' &#37;</td>';
                                echo '<td class="text-right fw-bold" style="color:darkblue;">' . $credit_amount . '</td>';
                                echo '<td class="text-center" style="color:cornflowerblue;">' . $form_date . '</td>';
                                echo '<td class="text-center"style="color:darkred;">' . $exp_date . '</td>';
                                echo '<td class="text-center">' . $fullname . '</td>';
                                echo '<td class="text-center">' . $created_dt . '</td>';
                                echo '<td class="text-center fw-bold"><span class="' . $stsbatch . ' ' . $ststyle . '" style="width:100%">' . $stname . '</span> </td>';
                                echo '<td class="text-left ' . $detststyle . '">' . $data . '</td>';
                                echo '</tr>';
                                $i++;
                            }
                        } else {
                            echo '<tr align="center"><td colspan="8">No data available</td></tr>';
                        }
                    } else if ($pageName == 'mypen') {
                        if ($total_data > 0) {
                            $i = 1; // Assuming no pagination
                            while ($fetchp = mysqli_fetch_object($statement)) {
                                $id = $fetchp->id;
                                $credit_type = $fetchp->credit_type;
                                $req_no = $fetchp->req_no;
                                $project_id = $fetchp->project_id;
                                $Orginal_value = $fetchp->Orginal_value;
                                $credit_prcnt = $fetchp->credit_prcnt;
                                $credit_amount = $fetchp->credit_amount;
                                $form_date = date('d-m-Y', strtotime($fetchp->form_date));
                                $exp_date = date('d-m-Y', strtotime($fetchp->exp_date));
                                $status = $fetchp->status;
                                $stage_no = $fetchp->stageNo;
                                $created_by = $fetchp->created_by;
                                $created_dt = date('d-m-Y', strtotime($fetchp->created_dt));
                                $fullname = $fetchp->fullname;
                                $pname = $fetchp->pname;
                                $deptid = getdeptid($con, $created_by);


                                $approverarray = [];
                                $approver = getapprover($con, $menuid, $stage_no, $status, $project_id, '', $deptid, $credit_amount, $created_by, 'project_cr_limit_history', 'ref_id', $id, 'status', 'stage');
                                if (strpos($approver, ',') !== false) {
                                    $approverarray = array_map('trim', explode(',', $approver));
                                } else {
                                    $approverarray = array(trim($approver));
                                }
                                if (in_array($sessionid, $approverarray)) {

                                    $dtlstable = "project_cr_limit_history";
                                    $dtlsrefidcol = "ref_id";
                                    $dtlsapprovercol = "approve_by";
                                    $dtlsstatuscol = "status";
                                    $tblid = $id;
                                    $refid = 'id';

                                    if ($status == 0 || $status == 2) {
                                        $data = payliststatuswith($con, $menuid, $stage_no, $status, $project_id, '', $deptid, $credit_amount, $created_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid);
                                    } else {
                                        $data = statuswithother($con, 'project_cr_limit_history', 'ref_id', $id, $status, 'approve_by');
                                    }
                                    $stname = getstatus($con, 'project_cr_limit_history', 'ref_id', $id, 'remark', 'status');
                                    if ($stname == 'Not Available') {
                                        $stname = 'Raised';
                                    }

                                    $SpStatusFun = getStsandStsdtlsStyle($status);
                                    $ststyle = $SpStatusFun['ststyle'];
                                    $stsbatch = $SpStatusFun['stsbatch'];
                                    $detststyle = $SpStatusFun['detststyle'];

                                    echo '<tr>';
                                    echo '<td class="text-center">' . $i . '</td>';
                                    echo '<td class="text-left">' . $pname . '</td>';
                                    echo '<td class="text-right">' . $Orginal_value . '</td>';
                                    echo '<td class="text-center">' . $credit_prcnt . ' &#37;</td>';
                                    echo '<td class="text-right fw-bold" style="color:darkblue;">' . $credit_amount . '</td>';
                                    echo '<td class="text-center" style="color:cornflowerblue;">' . $form_date . '</td>';
                                    echo '<td class="text-center"style="color:darkred;">' . $exp_date . '</td>';
                                    echo '<td class="text-center">' . $fullname . '</td>';
                                    echo '<td class="text-center">' . $created_dt . '</td>';
                                    echo '<td class="text-center fw-bold"><span class="' . $stsbatch . ' ' . $ststyle . '" style="width:100%">' . $stname . '</span> </td>';
                                    echo '<td class="text-left ' . $detststyle . '">' . $data . '</td>';
                                    echo '</tr>';
                                    $i++;
                                }
                            }
                        } else {
                            echo '<tr align="center"><td colspan="8">No data available</td></tr>';
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Transport-invoice' . $pageName . '.pdf', 'd');
exit();
?>