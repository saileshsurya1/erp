<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");
$sessionid = $_SESSION['ERP_SESS_ID'];

$query = $_GET['query'];

$mpdf = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');

// Header and Footer
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Opening Balance Invoice</h2>');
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
                <th>Sl No.</th>
                <th>Organisation</th>
                <th>Project</th>
                <th>Sub Project</th>
                <th>Type / Head</th>
                <th>Head Name</th>
                <th>Amount Type</th>
                <th>Opening Balance Amount</th>
                <th>Balance As On Date</th>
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

                // Head Name Santosh 23/07/2025
                if ($fetch->seltypname == -1) {
                    $head_name = "N/A";
                } else if ($fetch->supplier_name != '') { //Supplier
                    $head_name = $fetch->supplier_name;
                } else if ($fetch->vendor_name != '') { //Vendor
                    $head_name = $fetch->vendor_name;
                } else if ($fetch->transport_name != '') { //Transporter
                    $head_name = $fetch->transport_name;
                } else if ($fetch->fullname != '') { //Employee
                    $head_name = $fetch->fullname;
                } else if ($fetch->companynm != '') { //Manufacture Debtors
                    $head_name = $fetch->companynm;
                } else if ($fetch->gstslab != '') { //GST
                    $head_name = $fetch->gstslab . " ($fetch->iotyp)";
                }

                if ($fetch->amt_type == "Debit") {
                    $amt_type = $fetch->amt_type;
                } else {
                    $amt_type = $fetch->amt_type;
                }

                $url = "master_fin/manage_opening_balance/mngopenbal.php";
                $menuid = getMenuById($con, $url);
                $stage_no = $fetch->stage_no;
                $stat = $fetch->apv_status;
                $project_id = $fetch->prj_name;
                $subproj_id = $fetch->sprj_name;
                $empid = $fetch->created_by;
                $request_amount = $fetch->opnbalamt;
                $deptid = getdeptid($con, $empid);
                $table = 'fin_opening_balance_history';
                $fieldname = 'parent_id';
                $getfield_id = 'approved_by';
                $statuscol = 'status';
                $tblid = 'id';
                $refid = $fetch->id;
                $stage_nm = "stage_no";
                $orgn_id = $fetch->orgnsn;
                $group_id_nm = "group_id";
                $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $table, $where);
                $getfield = "remark";
                /* function to get status */
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

                /* function to get next approver */
                if ($stat == 1) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                } elseif ($stat == 0 || $stat == 2) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id);
                } elseif ($stat == 6) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                } elseif ($stat == 4) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                } elseif ($stat == 3) {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                }
                $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);
            ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= $fetch->organisation; ?></td>
                    <td><?= $fetch->pname; ?></td>
                    <td><?= $fetch->spname; ?></td>
                    <td><?= $fetch->subtypenm; ?></td>
                    <td><?= $head_name; ?></td>
                    <td><?= $amt_type; ?></td>
                    <td><?= $fetch->opnbalamt; ?></td>
                    <td><?= $fetch->opnbal_date; ?></td>
                    <td><?= $fetch->fullname; ?></td>
                    <td><?= $fetch->created_on; ?></td>
                    <td><?= $status; ?></td>
                    <td><?= $data; ?></td>
                    <td><?= $parallel_stageremark; ?></td>
                </tr>
            <?php
            }

            if (mysqli_num_rows($result) === 0) {
                echo '<tr><td colspan="14">No Records Found</td></tr>';
            }
            ?>
        </tbody>
    </table>
</body>

</html>
<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Opening_Balance_Report.pdf', 'D');
exit;
?>