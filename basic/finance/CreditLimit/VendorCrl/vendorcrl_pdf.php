<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/mpdf.php");
include_once('function.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

$query = $_POST['query'];

$mpdf = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');

// Header and Footer
header('Content-Type: text/html; charset=utf-8');
if (isset($_POST['pageName'])) {
    $mpdf->SetHTMLHeader('<h2 align="center">My Credit Limit Overall Invoice</h2>');
} else {
    $mpdf->SetHTMLHeader('<h2 align="center">All Credit Limit Overall Invoice</h2>');
}
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
// Start HTML
?>
<html>

<head>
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
</head>

<body>
    <table>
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
            $result = mysqli_query($con, $query);

            $i = 1;
            while ($fetch = mysqli_fetch_object($result)) {
                $req_no = $fetch->req_no;
                $vendor_name = renderVendorOptions($con, $fetch->vndr_id, '', 'text');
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

            if (mysqli_num_rows($result) === 0) {
                echo '<tr><td colspan="10">No Records Found</td></tr>';
            }
            ?>
        </tbody>
    </table>
</body>

</html>
<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
if (isset($_POST['pageName'])) {
    $mpdf->Output('my_credit_limit.pdf', 'D');
} else {
    $mpdf->Output('all_employee_credit_limit.pdf', 'D');
}
exit;
?>