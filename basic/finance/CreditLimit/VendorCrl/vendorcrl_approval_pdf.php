<?php
ob_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('function.php');
if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$query = $_POST['query'];
$tab = $_POST['page_type'];
$pending_count = $_POST['pending_count'];

$statement = mysqli_query($con, $query);

$total_data = mysqli_num_rows($statement);
$mpdf = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');

header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Employee Credit Limit Approval Invoice</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();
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
                        <th>Sl No</th>
                        <th>Request No</th>
                        <th>Vendor Name</th>
                        <th>From Date</th>
                        <th>To Date (Expiry Date)</th>
                        <th>Amount</th>
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Status</th>
                        <th>Status Details</th>
                        <th>Stage Remark</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($tab == 'pending' || $tab == '') {
                        if ($total_data > 0) {
                            $i = $start + 1;
                            while ($fetch = mysqli_fetch_object($statement)) {
                                $vendor_name = renderVendorOptions($con, $fetch->vndr_id, '', 'text');
                                $from_date = date("d-m-Y", strtotime($fetch->fromdt));
                                $to_date = date("d-m-Y", strtotime($fetch->todt_Expdt));
                                $created_on = date("d-m-Y" . ' H:i:s', strtotime($fetch->created_on));
                                $created_by_name = $fetch->created_by_name;
                                $req_no = $fetch->req_no;

                                $table = 'prj_credit_lmt_vndr_approve';
                                $fieldname = 'prjm_id';
                                $refid = $fetch->id;
                                $getfield = "sts_remark";
                                $statuscol = 'status';
                                /* function to get status */
                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

                                $menuurl = "finance/CreditLimit/VendorCrl/vw_my_credit_limit_req_overall.php";
                                $menuid = getMenuById($con, $menuurl);
                                $stage_no = $fetch->stage;
                                $stat = $fetch->status;
                                $empid = $fetch->created_by;
                                $deptid = getdeptid($con, $empid);
                                $request_amount = $fetch->vendor_amount;
                                $getfield_id = 'approve_by';
                                $tblid = 'id';
                                $stage_nm = "stage";

                                $approverarray = [];
                                $approver = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, '');
                                if (strpos($approver, ',') !== false) {
                                    $approverarray = array_map('trim', explode(',', $approver));
                                } else {
                                    $approverarray = array(trim($approver));
                                }

                                if (in_array($sessionid, $approverarray)) {
                                    if ($stat == 0 || $stat == 2) {
                                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, '');
                                    } else {
                                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                                    }

                                    $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);
                    ?>
                                    <tr class="text-center">
                                        <td><?= $i++; ?></td>
                                        <td><?= $req_no; ?></td>
                                        <td><?= $vendor_name; ?></td>
                                        <td><?= $from_date; ?></td>
                                        <td><?= $to_date; ?></td>
                                        <td><?= $request_amount; ?></td>
                                        <td><?= $created_by_name; ?></td>
                                        <td><?= $created_on; ?></td>
                                        <td><?= $status; ?></td>
                                        <td><?= $data; ?></td>
                                        <td><?= $stageremark; ?></td>
                                    </tr>
                                <?php
                                }
                            }
                            if ($pending_count == 0) {
                                echo '<tr align="center"><td colspan="14">No data available</td></tr>';
                            }
                        } else {
                            echo '<tr align="center"><td colspan="14">No data available</td></tr>';
                        }
                    } else {
                        if ($total_data > 0) {
                            $i = $start + 1;
                            while ($fetch = mysqli_fetch_object($statement)) {
                                $req_no = $fetch->req_no;
                                $vendor_name = $fetch->vendor_name;
                                $from_date = date("d-m-Y", strtotime($fetch->fromdt));
                                $to_date = date("d-m-Y", strtotime($fetch->todt_Expdt));
                                $created_on = date("d-m-Y" . ' H:i:s', strtotime($fetch->created_on));
                                $created_by_name = $fetch->created_by_name;

                                $table = 'prj_credit_lmt_vndr_approve';
                                $fieldname = 'prjm_id';
                                $refid = $fetch->id;
                                $getfield = "sts_remark";
                                $statuscol = 'status';
                                /* function to get status */
                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

                                $menuurl = "finance/CreditLimit/VendorCrl/vw_my_credit_limit_req_overall.php";
                                $menuid = getMenuById($con, $menuurl);
                                $stage_no = $fetch->stage;
                                $stat = $fetch->status;
                                $empid = $fetch->created_by;
                                $deptid = getdeptid($con, $empid);
                                $request_amount = $fetch->vendor_amount;
                                $getfield_id = 'approve_by';
                                $tblid = 'id';
                                $stage_nm = "stage";

                                if ($stat == 0 || $stat == 2) {
                                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, '');
                                } else {
                                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                                }

                                $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);
                                ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= $req_no; ?></td>
                                    <td><?= $vendor_name; ?></td>
                                    <td><?= $from_date; ?></td>
                                    <td><?= $to_date; ?></td>
                                    <td><?= $request_amount; ?></td>
                                    <td><?= $created_by_name; ?></td>
                                    <td><?= $created_on; ?></td>
                                    <td><?= $status; ?></td>
                                    <td><?= $data; ?></td>
                                    <td><?= $stageremark; ?></td>
                                </tr>
                    <?php
                            }
                        } else {
                            echo '<tr align="center"><td colspan="11">No data available</td></tr>';
                        }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('employee_credit_limit_approval.pdf', 'D');
exit();
?>