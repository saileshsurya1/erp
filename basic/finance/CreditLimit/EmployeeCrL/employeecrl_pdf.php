<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/mpdf.php");
$sessionid = $_SESSION['ERP_SESS_ID'];

$query = $_POST['query'];

$mpdf = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');

// Header and Footer
header('Content-Type: text/html; charset=utf-8');
if (isset($_POST['pageName'])) {
    $mpdf->SetHTMLHeader('<h2 align="center">My Credit Limit Invoice</h2>');
} else {
    $mpdf->SetHTMLHeader('<h2 align="center">All Employee Credit Limit Invoice</h2>');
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
                <th>Employee Name</th>
                <th>From Date</th>
                <th>To Date</th>
                <th>Credit Limit</th>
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
                $emp_name   = getAllemployeedetails($con, $fetch->emp_name_spcl);
                $from_date       = !empty($fetch->from_date) ? date("d-m-Y", strtotime($fetch->from_date)) : 'Not Available';
                $to_date         = !empty($fetch->to_date) ? date("d-m-Y", strtotime($fetch->to_date)) : 'Not Available';
                $created_by_name = getAllemployeedetails($con, $fetch->created_by);
                $created_on = date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on));
                $req_no          = !empty($fetch->req_no) ? $fetch->req_no : 'Not Available';

                $table      = 'prj_credit_lmt_empl_approve';
                $fieldname  = 'prjm_id';
                $refid      = $fetch->id;
                $getfield   = "remark";
                $statuscol  = 'status';
                /* function to get status */
                if (date("Y-m-d", strtotime($fetch->created_on)) <= date("Y-m-d", strtotime('16-10-2025'))) {
                    if ($fetch->apv_status == 1) {
                        $status = "Approved";
                    } elseif ($fetch->apv_status == 6) {
                        $status = "Rejected";
                    } else {
                        $status = "Not Available";
                    }
                } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);
                }

                $url        = "finance/CreditLimit/EmployeeCrL/employeecrlist.php";
                $menuid     = getMenuById($con, $url);
                $stage_no   = $fetch->stage_no;
                $stat       = $fetch->apv_status;
                $empid      = $fetch->created_by;
                $deptid     = getdeptid($con, $empid);
                $request_amount = $fetch->crdt_amt_spcl;
                $getfield_id = 'approve_by';
                $tblid       = 'id';
                $stage_nm    = "stage_no";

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
                    <td><?= $emp_name; ?></td>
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