<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/vendor/autoload.php");
require_once('functions.php');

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

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'c',
    'format' => 'A4',
    'orientation' => 'L',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 16,
    'margin_bottom' => 16,
    'margin_header' => 8,
    'margin_footer' => 8,
    'default_font' => 'Arial',
    'default_font_size' => 9,
]);
$mpdf->SetHTMLHeader('<div style="text-align: center; color: #8B0000; font-size: 16px; font-weight: bold;">Virtual Account Addition Invoice</div>');
$mpdf->SetFooter('<div style="text-align: center; font-size: 9px;">Page {PAGENO}</div>');
$mpdf->SetWatermarkImage("123.jpg", 0.15, 'F');
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImgBehind = true;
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
                        <th>Account Type</th>
                        <th>Account Name</th>
                        <th>Account Number</th>
                        <th>Bank Name</th>
                        <th>Branch Name</th>
                        <th>IFSC Code</th>
                        <th>CIF Number</th>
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
                        $req_no         = safe($fetch->req_no);
                        $subtype_name   = safe($fetch->subtype_name);
                        $beneficiary_nm = safe($fetch->beneficiary_nm);
                        $accunt_typ     = safe($fetch->accunt_typ);
                        $accnm          = safe($fetch->account_name);
                        $acc_num        = safe($fetch->acc_num);
                        $bnkname        = safe($fetch->bnkname);
                        $branch         = safe($fetch->branch);
                        $ifsc           = safe($fetch->ifsc);
                        $cifno          = safe($fetch->cifno);
                        $account_no     = safe($fetch->account_no);

                        $bulk_import = ($fetch->import_type == '1') ? "Yes" : "No";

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
                                'req_no'         => $req_no,
                                'subtype_name'   => $subtype_name,
                                'beneficiary_nm' => $beneficiary_nm,
                                'accunt_typ'     => $accunt_typ,
                                'accnm'          => $accnm,
                                'acc_num'        => $acc_num,
                                'bnkname'        => $bnkname,
                                'branch'         => $branch,
                                'ifsc'           => $ifsc,
                                'cifno'          => $cifno,
                                'account_no'     => $account_no,
                                'bulk_import'    => $bulk_import,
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
                        $subtype_name   = safe($fetch->subtype_name);
                        $beneficiary_nm = safe($fetch->beneficiary_nm);
                        $accunt_typ     = safe($fetch->accunt_typ);
                        $accnm          = safe($fetch->account_name);
                        $acc_num        = safe($fetch->acc_num);
                        $bnkname        = safe($fetch->bnkname);
                        $branch         = safe($fetch->branch);
                        $ifsc           = safe($fetch->ifsc);
                        $cifno          = safe($fetch->cifno);
                        $account_no     = safe($fetch->account_no);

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
                            'req_no'         => $req_no,
                            'subtype_name'   => $subtype_name,
                            'beneficiary_nm' => $beneficiary_nm,
                            'accunt_typ'     => $accunt_typ,
                            'accnm'          => $accnm,
                            'acc_num'        => $acc_num,
                            'bnkname'        => $bnkname,
                            'branch'         => $branch,
                            'ifsc'           => $ifsc,
                            'cifno'          => $cifno,
                            'account_no'     => $account_no,
                            'bulk_import'    => $bulk_import,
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
                        $j = 1;
                        foreach ($rows as $fetch_data) {
                            echo "<tr class='text-center'>
                        <td>{$j}</td>
                        <td>{$fetch_data['req_no']}</td>
                        <td>{$fetch_data['subtype_name']}</td>
                        <td>{$fetch_data['beneficiary_nm']}</td>
                        <td>{$fetch_data['accunt_typ']}</td>
                        <td>{$fetch_data['accnm']}</td>
                        <td>{$fetch_data['acc_num']}</td>
                        <td>{$fetch_data['bnkname']}</td>
                        <td>{$fetch_data['branch']}</td>
                        <td>{$fetch_data['ifsc']}</td>
                        <td>{$fetch_data['cifno']}</td>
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
                        echo "<tr><td class='text-center' colspan='18' style='color:red;'>No Records Found</td></tr>";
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