<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");
include_once('function.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

$query = $_POST['query'];

$mpdf = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');

// Header and Footer
header('Content-Type: text/html; charset=utf-8');
if (isset($_POST['pageName']) && $_POST['pageName'] == 'My_Ledger_Linking') {
    $mpdf->SetHTMLHeader('<h4 align="center">My Ledger Linking</h4>');
} else {
    $mpdf->SetHTMLHeader('<h4 align="center">All Ledger Linking</h4>');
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
        h4 {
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
                <th>Company Name</th>
                <th>PAN / TAN</th>
                <th>PAN / TAN No</th>
                <th>GST Treatment</th>
                <th>GST No</th>
                <th>Place of Business</th>
                <th>Contact Person</th>
                <th>Contact Number</th>
                <th>Designation</th>
                <th>Owner / Director / CEO</th>
                <th>Contact Number</th>
                <th>From Where</th>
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
                $req_no          = safe($fetch->req_no);
                $comp_name       = safe($fetch->comp_name);
                $pan_tan         = ($fetch->pan_tan == 0) ? "PAN" : "TAN";

                $pan_tan_no      = safe($fetch->pan_tan_no);
                $pan_tan_exists  = checkPanTanExists($con, $fetch->pan_tan_no);
                $pan_tan_color   = ($pan_tan_exists == 1) ? 'color:red;' : '';

                $gst_treat       = safe($fetch->gst_treat);
                $gst_no          = safe($fetch->gst_no);

                $biz_place       = safe($fetch->biz_place);
                $cont_person     = safe($fetch->cont_person);
                $conn_no         = safe($fetch->conn_no);

                $desig           = safe($fetch->desig);
                $owner_type      = safe($fetch->owner_type);
                $cont_no         = safe($fetch->cont_no);

                $org_id          = safe($fetch->org_id);
                $prj_id          = safe($fetch->prj_id);
                $subprj_id       = safe($fetch->subprj_id);

                $from_where      = safe($fetch->from_where);
                $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1);

                $created_on      = !empty($fetch->created_on)
                    ? date("d-m-Y H:i:s", strtotime($fetch->created_on))
                    : 'Not Available';

                $table     = 'fin_ledger_linking_history';
                $fieldname = 'parent_id';
                $refid     = $fetch->id;
                $getfield  = "sts_remark";
                $statuscol = 'status';
                /* function to get status */
                $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

                $menuurl        = "finance/Ledger_Linking/ledger_linking_approval.php";
                $menuid         = getMenuById($con, $menuurl);
                $stage_no       = $fetch->stage;
                $stat           = $fetch->status;
                $empid          = $fetch->created_by;
                $deptid         = getdeptid($con, $empid);
                $request_amount = '';
                $getfield_id    = 'approve_by';
                $tblid          = 'id';
                $stage_nm       = "stage";

                $group_id_name  = 'group_id';
                $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                $groupid        = getDbResult($con, $group_id_name, $table, $where);
                $maintable      = 'fin_ledger_linking';
                $maintbl_status = $statuscol;
                $maintbl_stage  = $stage_nm;

                if ($stat == 0 || $stat == 2) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
                } else {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                }

                $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);
            ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= $req_no; ?></td>
                    <td><?= $comp_name; ?></td>
                    <td><?= $pan_tan; ?></td>
                    <td><?= $pan_tan_no; ?></td>
                    <td><?= $gst_treat; ?></td>
                    <td><?= $gst_no; ?></td>
                    <td><?= $biz_place; ?></td>
                    <td><?= $cont_person; ?></td>
                    <td><?= $conn_no; ?></td>
                    <td><?= $desig; ?></td>
                    <td><?= $owner_type; ?></td>
                    <td><?= $cont_no; ?></td>
                    <td><?= $from_where; ?></td>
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
if (isset($_POST['pageName']) && $_POST['pageName'] == 'My_Ledger_Linking') {
    $mpdf->Output('my_ledger_linking.pdf', 'D');
} else {
    $mpdf->Output('all_ledger_linking.pdf', 'D');
}
exit;
?>