<?php
ob_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
// include_once('../../../../mpdf/mpdf/mpdf.php');
include_once("../../../mpdf/mpdf/vendor/autoload.php");
include('../../functions.php');
if (session_id() == "") {
    session_start();
}
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
$session_id    = $_SESSION['ERP_SESS_ID'];
$query         = $_POST['query'];
$tab           = $_POST['tab'];

$pageName      = $_POST['pageName'];
$pending_count = $_POST['pending_count'];
$statement     = mysqli_query($con, $query);
$total_data    = mysqli_num_rows($statement);

// print_r($_POST); die();
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'c',
    'format' => 'A4',
    'default_font_size' => 15,
    'default_font' => 'Arial',
    'margin_left' => 15,
    'margin_right' => 15,
    'margin_top' => 16,
    'margin_bottom' => 16,
    'margin_header' => 9,
    'margin_footer' => 9,
    'orientation' => 'P'
]);

// $mpdf          = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
// header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h4 align="center">Collection Statement Mapping Invoice</h4>');
// $mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
// $mpdf->showWatermarkImage = true;
// $mpdf->watermarkImageAlpha = 0.1;
// $mpdf->watermarkImgBehind = true;
// $mpdf->watermarkImageSize = 28;
// ob_start();

function safe($value)
{
    return !empty($value) ? htmlspecialchars($value) : 'Not Available';
}
?>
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

<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table border="1">
                <thead>
                    <tr>
                        <th>Sl No.</th>
                        <th>Request No</th>
                        <th>SubType</th>
                        <th>Erp Beneficiary Name</th>
                        <th>Beneficiary Account Number</th>
                        <th>Amount</th>
                        <th>Deposit / Withdrawal</th>
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Status</th>
                        <th>Status Details</th>
                        <th>Stage Remark</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    function getRowDataPending($con, $fetch, $session_id, $tab)
                    {
                        $req_no         = safe($fetch->req_no);
                        $sub_type       = safe($fetch->sub_type);
                        $beneficiary_nm = safe($fetch->beneficiary_nm);

                        $account_no = safe($fetch->account_no);
                        $amount     = safe($fetch->amount);
                        $trans_type = safe($fetch->trans_type);

                        $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1) ?? 'Not Available';
                        $created_on      = !empty($fetch->created_on)
                            ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on)))
                            : 'Not Available';

                        // Approval and status data
                        $table       = 'fin_coll_stmt_map_hstry';
                        $fieldname   = 'parent_id';
                        $refid       = $fetch->id;

                        $getfield    = "sts_remark";
                        $hstatus     = 'hstry_status';
                        $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $hstatus);

                        if ($fetch->type == '0') {
                            $menuid = getMenuById($con, "finance/bank_payment/collection/pending_statement.php");
                        } else if ($fetch->type == '1') {
                            $menuid = getMenuById($con, "finance/bank_payment/collection/my_statement.php");
                        }

                        $stage_no    = $fetch->stage;
                        $stat        = $fetch->apv_status;
                        $empid       = $fetch->created_by;
                        $deptid      = getdeptid($con, $empid);

                        $prj_id      = $fetch->prj_id;
                        $subprj_id   = $fetch->subprj_id;
                        $org_id      = $fetch->org_id;

                        $request_amt = 'amount';
                        $getfield_id = 'approve_by';
                        $tblid       = 'id';
                        $hstage      = "hstry_stage";

                        $group_id_name  = 'group_id';
                        $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                        $groupid        = getDbResult($con, 'group_id', $table, $where);

                        $maintable      = 'fin_coll_stmt_map';
                        $maintbl_status = 'apv_status';
                        $maintbl_stage  = 'stage';
                        $hist_status    = getDbResult($con, 'act_status', $table, $where);

                        // =======================================
                        // Status details
                        // =======================================
                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $hstatus, $tblid, $refid, $hstage, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
                        } else {
                            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $hstatus);
                        }

                        // =======================================
                        // Stage Remark
                        // =======================================
                        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $hstage, $hstatus, $request_amt);

                        // =======================================
                        // For Finding Approver
                        // =======================================
                        $approverarray = [];
                        $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $refid, $hstatus, $hstage, $getfield_id, $org_id, $group_id_name, $groupid);
                        if (strpos($approver, ',') !== false) {
                            $approverarray = array_map('trim', explode(',', $approver));
                        } else {
                            $approverarray = [$approver];
                        }

                        // When isPending is true or ispending == 'pending', session_id must be in approverarray
                        // Only the session user who is an approver can see the row
                        if (!in_array($session_id, $approverarray) && $tab == 'pending') {
                            return null;
                        } else {
                            return [
                                'req_no'         => $req_no,
                                'sub_type'       => $sub_type,
                                'beneficiary_nm' => $beneficiary_nm,
                                'account_no'     => $account_no,
                                'amount'         => $amount,
                                'trans_type'     => $trans_type,
                                'created_by'     => $created_by_name,
                                'created_on'     => $created_on,
                                'status'         => $status,
                                'data'           => $data,
                                'remark'         => $stageremark
                            ];
                        }
                    }
                    function getRowDataAllMy($con, $fetch)
                    {
                        $req_no         = safe($fetch->req_no);
                        $sub_type       = safe($fetch->sub_type);
                        $beneficiary_nm = safe($fetch->beneficiary_nm);

                        $account_no = safe($fetch->account_no);
                        $amount     = safe($fetch->amount);
                        $trans_type = safe($fetch->trans_type);

                        $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1) ?? 'Not Available';
                        $created_on      = !empty($fetch->created_on)
                            ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on)))
                            : 'Not Available';

                        // Approval and status data
                        $table       = 'fin_coll_stmt_map_hstry';
                        $fieldname   = 'parent_id';
                        $refid       = $fetch->id;

                        $getfield    = "sts_remark";
                        $hstatus     = 'hstry_status';
                        $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $hstatus);

                        if ($fetch->type == '0') {
                            $url = "finance/bank_payment/statement_mapping/pending_statement.php";
                        } else if ($fetch->type == '1') {
                            $url = "finance/bank_payment/statement_mapping/my_statement.php";
                        }
                        $menuid      = getMenuById($con, $url);

                        $stage_no    = $fetch->stage;
                        $stat        = $fetch->apv_status;
                        $empid       = $fetch->created_by;
                        $deptid      = getdeptid($con, $empid);

                        $prj_id      = $fetch->prj_id;
                        $subprj_id   = $fetch->subprj_id;
                        $org_id      = $fetch->org_id;

                        $request_amt = 'amount';
                        $getfield_id = 'approve_by';
                        $tblid       = 'id';
                        $hstage      = "hstry_stage";

                        $group_id_name  = 'group_id';
                        $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                        $groupid        = getDbResult($con, 'group_id', $table, $where);

                        $maintable      = 'fin_coll_stmt_map';
                        $maintbl_status = 'apv_status';
                        $maintbl_stage  = 'stage';
                        $hist_status    = getDbResult($con, 'hstry_status', $table, $where);

                        // Status text
                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $hstatus, $tblid, $refid, $hstage, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
                        } else {
                            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $hstatus);
                        }

                        // Stage remark
                        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $hstage, $hstatus, $request_amt);

                        return [
                            'req_no'         => $req_no,
                            'sub_type'       => $sub_type,
                            'beneficiary_nm' => $beneficiary_nm,
                            'account_no'     => $account_no,
                            'amount'         => $amount,
                            'trans_type'     => $trans_type,
                            'created_by'     => $created_by_name,
                            'created_on'     => $created_on,
                            'status'         => $status,
                            'data'           => $data,
                            'remark'         => $stageremark
                        ];
                    }
                    $rows = [];
                    $tab = $_POST['tab'];
                    if ($total_data > 0) {
                        while ($fetch = mysqli_fetch_object($statement)) {
                            if ($pageName == "Pending_Collection_Statement") {
                                $row = getRowDataPending($con, $fetch, $session_id, $tab);
                                if ($row) $rows[] = $row;
                            } else {
                                $row = getRowDataAllMy($con, $fetch);
                                if ($row) $rows[] = $row;
                            }
                        }
                    }
                    if (count($rows) > 0) {
                        $j = $start + 1;
                        foreach ($rows as $fetch_data) {
                            echo "<tr class='text-center'>
                        <td>{$j}</td>
                        <td>{$fetch_data['req_no']}</td>
                        <td>{$fetch_data['sub_type']}</td>
                        <td>{$fetch_data['beneficiary_nm']}</td>
                        <td>{$fetch_data['account_no']}</td>
                        <td>{$fetch_data['amount']}</td>
                        <td>{$fetch_data['trans_type']}</td>
                        <td>{$fetch_data['created_by']}</td>
                        <td>{$fetch_data['created_on']}</td>
                        <td>{$fetch_data['status']}</td>
                        <td>{$fetch_data['data']}</td>
                        <td>{$fetch_data['remark']}</td>
                    </tr>";
                            $j++;
                        }
                    } else {
                        echo "<tr><td class='text-center' colspan='19' style='color:red;'>No Records Found</td></tr>";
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
$mpdf->Output(strtolower($pageName) . '_' . date("dmYHis") . '.pdf', 'D');
exit();
?>