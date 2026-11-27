<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');
if (session_id() == "") {
    session_start();
}

$session_id    = $_SESSION['ERP_SESS_ID'];
$query         = $_POST['query'];
$tab           = $_POST['tab'];
$pageName      = $_POST['pageName'];
$pending_count = $_POST['pending_count'];
$statement     = mysqli_query($con, $query);
$total_data    = mysqli_num_rows($statement);

$mpdf          = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h4 align="center">Virtual Account Addition Invoice</h4>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();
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
                        <th>Beneficiary Name</th>
                        <th>Bank Name</th>
                        <th>Account Number</th>
                        <th>Finance Account Number</th>
                        <th>Branch Name</th>
                        <th>IFSC Code</th>
                        <th>Prefix</th>
                        <th>Virtual Account Number</th>
                        <th>Bulk Import</th>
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

                        $req_no          = htmlspecialchars($fetch->req_no ?? 'Not Available');
                        $subtype_name    = htmlspecialchars($fetch->subtype_name ?? 'Not Available');
                        $beneficiary_nm  = htmlspecialchars($fetch->beneficiary_nm ?? 'Not Available');
                        $bank_name       = htmlspecialchars($fetch->bank_name ?? 'N/A');
                        $finbnk_accunt   = htmlspecialchars($fetch->finbnk_accunt ?? 'Not Available');
                        $finbnkacunt_num = htmlspecialchars($fetch->finbnkacunt_num ?? 'Not Available');
                        $finbnk_brnch    = htmlspecialchars($fetch->finbnk_brnch ?? 'Not Available');
                        $finbnk_ifsc     = htmlspecialchars($fetch->finbnk_ifsc ?? 'Not Available');
                        $prefix          = htmlspecialchars($fetch->prefix ?? 'Not Available');
                        $account_no      = htmlspecialchars($fetch->account_no ?? 'Not Available');

                        $bulk_import = ($fetch->import_type == 1) ? "Yes" : "No";

                        // Created By
                        $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1) ?? 'Not Available';

                        $created_on = !empty($fetch->creation_on)
                            ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->creation_on)))
                            : 'Not Available';

                        // =======================================
                        // Status
                        // =======================================
                        $table       = 'fin_beneficiary_virtual_accunt_apvl';
                        $fieldname   = 'benficary_acunt_id';
                        $refid       = $fetch->id;
                        $getfield    = "remarks";
                        $statuscol   = 'act_status';
                        $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

                        $url         = "master_fin/virtual_account_addition/pending_virtual_account.php";
                        $menuid      = getMenuById($con, $url);

                        $stage_no    = $fetch->stage_no;
                        $stat        = $fetch->apvl_status;
                        $empid       = $fetch->created_by;
                        $deptid      = getdeptid($con, $empid);

                        $prj_id      = $fetch->prj_id;
                        $subprj_id   = $fetch->subprj_id;
                        $org_id      = $fetch->org_id;

                        $request_amt = '';
                        $getfield_id = 'aprvl_id';
                        $tblid       = 'id';
                        $stage_nm    = "aprvl_stage";

                        $group_id_name  = 'group_id';
                        $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                        $groupid        = getDbResult($con, 'group_id', $table, $where);
                        $maintable      = 'fin_beneficiary_virtual_accuntdtls';
                        $maintbl_status = 'apvl_status';
                        $maintbl_stage  = 'stage_no';

                        // =======================================
                        // Status details
                        // =======================================
                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
                        } else {
                            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                        }

                        // =======================================
                        // Stage Remark
                        // =======================================
                        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amt);

                        // =======================================
                        // For Finding Approver
                        // =======================================
                        $approverarray = [];
                        $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $groupid);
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
                                'req_no'           => htmlspecialchars($req_no),
                                'subtype_name'     => htmlspecialchars($subtype_name),
                                'beneficiary_nm'   => htmlspecialchars($beneficiary_nm),
                                'bank_name'        => htmlspecialchars($bank_name),
                                'finbnk_accunt'    => htmlspecialchars($finbnk_accunt),
                                'finbnkacunt_num'  => htmlspecialchars($finbnkacunt_num),
                                'finbnk_brnch'     => htmlspecialchars($finbnk_brnch),
                                'finbnk_ifsc'      => htmlspecialchars($finbnk_ifsc),
                                'prefix'           => htmlspecialchars($prefix),
                                'account_no'       => htmlspecialchars($account_no),
                                'bulk_import'      => htmlspecialchars($bulk_import),
                                'created_by'       => htmlspecialchars($created_by_name),
                                'created_on'       => $created_on,
                                'status'           => $status,
                                'data'             => $data,
                                'remark'           => $stageremark
                            ];
                        }
                    }
                    function getRowDataAllMy($con, $fetch)
                    {

                        $req_no          = htmlspecialchars($fetch->req_no ?? 'Not Available');
                        $subtype_name    = htmlspecialchars($fetch->subtype_name ?? 'Not Available');
                        $beneficiary_nm  = htmlspecialchars($fetch->beneficiary_nm ?? 'Not Available');
                        $bank_name       = htmlspecialchars($fetch->bank_name ?? 'N/A');
                        $finbnk_accunt   = htmlspecialchars($fetch->finbnk_accunt ?? 'Not Available');
                        $finbnkacunt_num = htmlspecialchars($fetch->finbnkacunt_num ?? 'Not Available');
                        $finbnk_brnch    = htmlspecialchars($fetch->finbnk_brnch ?? 'Not Available');
                        $finbnk_ifsc     = htmlspecialchars($fetch->finbnk_ifsc ?? 'Not Available');
                        $prefix          = htmlspecialchars($fetch->prefix ?? 'Not Available');
                        $account_no      = htmlspecialchars($fetch->account_no ?? 'Not Available');

                        $bulk_import = ($fetch->import_type == '1') ? "Yes" : "No";

                        // Created By
                        $created_by_name = getAllemployeedetails($con, $fetch->created_by, 1) ?? 'Not Available';

                        $created_on = !empty($fetch->creation_on)
                            ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($fetch->creation_on)))
                            : 'Not Available';

                        // Approval and status data
                        $table       = 'fin_beneficiary_virtual_accunt_apvl';
                        $fieldname   = 'benficary_acunt_id';
                        $refid       = $fetch->id;

                        $getfield    = "remarks";
                        $statuscol   = 'act_status';
                        $status      = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

                        $url         = "master_fin/virtual_account_addition/pending_virtual_account.php";
                        $menuid      = getMenuById($con, $url);

                        $stage_no    = $fetch->stage_no;
                        $stat        = $fetch->apvl_status;
                        $empid       = $fetch->created_by;
                        $deptid      = getdeptid($con, $empid);

                        $prj_id      = $fetch->prj_id;
                        $subprj_id   = $fetch->subprj_id;
                        $org_id      = $fetch->org_id;

                        $request_amt = '';
                        $getfield_id = 'aprvl_id';
                        $tblid       = 'id';
                        $stage_nm    = "aprvl_stage";

                        $group_id_name  = 'group_id';
                        $where          = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                        $groupid        = getDbResult($con, 'group_id', $table, $where);
                        $maintable      = 'fin_beneficiary_virtual_accuntdtls';
                        $maintbl_status = 'apvl_status';
                        $maintbl_stage  = 'stage_no';
                        $hist_status    = getDbResult($con, 'act_status', $table, $where);

                        // Status text
                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $deptid, $request_amt, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $groupid, $maintable, $maintbl_status, $maintbl_stage);
                        } else {
                            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                        }

                        // Stage remark
                        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amt);


                        return [
                            'req_no'           => htmlspecialchars($req_no),
                            'subtype_name'     => htmlspecialchars($subtype_name),
                            'beneficiary_nm'   => htmlspecialchars($beneficiary_nm),
                            'bank_name'        => htmlspecialchars($bank_name),
                            'finbnk_accunt'    => htmlspecialchars($finbnk_accunt),
                            'finbnkacunt_num'  => htmlspecialchars($finbnkacunt_num),
                            'finbnk_brnch'     => htmlspecialchars($finbnk_brnch),
                            'finbnk_ifsc'      => htmlspecialchars($finbnk_ifsc),
                            'prefix'           => htmlspecialchars($prefix),
                            'account_no'       => htmlspecialchars($account_no),
                            'bulk_import'      => htmlspecialchars($bulk_import),
                            'created_by'       => htmlspecialchars($created_by_name),
                            'created_on'       => $created_on,
                            'status'           => $status,
                            'data'             => $data,
                            'remark'           => $stageremark
                        ];
                    }
                    $rows = [];
                    $tab = $_POST['tab'];
                    if ($total_data > 0) {
                        while ($fetch = mysqli_fetch_object($statement)) {
                            if ($pageName == "Pending_Virtual_Account_Addition") {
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
                        <td>{$fetch_data['subtype_name']}</td>
                        <td>{$fetch_data['beneficiary_nm']}</td>
                        <td>{$fetch_data['bank_name']}</td>
                        <td>{$fetch_data['finbnk_accunt']}</td>
                        <td>{$fetch_data['finbnkacunt_num']}</td>
                        <td>{$fetch_data['finbnk_brnch']}</td>
                        <td>{$fetch_data['finbnk_ifsc']}</td>
                        <td>{$fetch_data['prefix']}</td>
                        <td>{$fetch_data['account_no']}</td>
                        <td>{$fetch_data['bulk_import']}</td>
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