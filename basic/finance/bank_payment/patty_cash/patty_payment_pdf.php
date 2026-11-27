<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/vendor/autoload.php");
// include_once('../../../mpdf/mpdf/mpdf.php');


// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$con) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed");
    }
    // $mpdf = new mPDF('c', 'A4-L', 11, 'Calibri', 10, 10, 10, 10, 5, 5, 'L');
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'c',
        'format' => 'A4-L',
        'default_font_size' => 11,
        'default_font' => 'Calibri',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 10,
        'margin_bottom' => 10,
        'margin_header' => 5,
        'margin_footer' => 5,
        'orientation' => 'L'
    ]);
    $mpdf->setFooter('{PAGENO}');
    // Log POST parameters
    $pg_type = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query = isset($_POST["query"]) ? $_POST["query"] : '';
    function getHeadName($con, $head_id)
    {
        if (empty($head_id)) {
            return '';
        }
        $query = mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id='$head_id' LIMIT 1");
        if ($row = mysqli_fetch_assoc($query)) {
            return $row['subtypenm'];
        }
        return '';
    }
    function getpartynmFromotherhead($con, $othrhead, $particular)
    {

        // Step 1: Fetch the lnkwith and col_nm
        $subtype_query = mysqli_query($con, "
        SELECT lnkwith, col_nm
        FROM fin_grouping_subtype
        WHERE id = '$othrhead'
    ");

        $subtype = mysqli_fetch_object($subtype_query);

        if (!$subtype) {
            return 'Subtype not found';
        }

        $lnkwith = $subtype->lnkwith;
        $col_nm = $subtype->col_nm;

        // Step 2: Special case: fin_gst_slab
        if ($lnkwith === 'fin_gst_slab') {
            $query = mysqli_query($con, "
            SELECT id, `$col_nm`
            FROM `$lnkwith`
            WHERE status = '1' AND id = '$particular'
        ");

            if ($row = mysqli_fetch_assoc($query)) {
                return htmlspecialchars($row[$col_nm]);
            } else {
                return 'No record found in fin_gst_slab';
            }
        }

        // Step 3: Special case: mstr_emp
        if ($lnkwith === 'mstr_emp') {
            return getemployeedetails($con, $particular); // Assuming it returns a string
        }

        // Step 4: Find PAN, TAN, and TIN columns
        $pan_col = '';
        $tan_col = '';
        $tin_col = '';

        $columns = mysqli_query($con, "SHOW COLUMNS FROM `$lnkwith`");
        while ($col = mysqli_fetch_assoc($columns)) {
            $colname = strtolower($col['Field']);
            if (in_array($colname, ['pan', 'supplier_pan', 'vendor_pan']) && !$pan_col) {
                $pan_col = $col['Field'];
            }
            if (in_array($colname, ['tan', 'supplier_tan', 'tsnprt_tan', 'vendor_tan']) && !$tan_col) {
                $tan_col = $col['Field'];
            }
            if (in_array($colname, ['gstin', 'sup_tin_no', 'tin_no']) && !$tin_col) {
                $tin_col = $col['Field'];
            }
        }

        if (!$pan_col || !$tan_col) {
            return 'PAN/TAN columns not found in the linked table';
        }

        // Optional filtering by group_subtype
        $where = "";
        $ids_query = mysqli_query($con, "
        SELECT id
        FROM fin_grouping_subtype
        WHERE col_nm LIKE '%$col_nm%'
    ");
        $ids = [];
        while ($id_row = mysqli_fetch_assoc($ids_query)) {
            $ids[] = $id_row['id'];
        }
        if (!empty($ids) && in_array($othrhead, $ids)) {
            $where = "AND group_subtype = '$othrhead'";
        }

        // Step 5: Final query to fetch party data
        $query = mysqli_query($con, "
        SELECT id, `$col_nm` AS name, `$pan_col` AS pan, `$tan_col` AS tan,
               `$tin_col` AS tin, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt
        FROM `$lnkwith`
        WHERE status = '1' AND id = '$particular' $where
    ");

        if ($row = mysqli_fetch_assoc($query)) {
            $state = '';
            $state_id = mysqli_real_escape_string($con, $row['supplyplace']);
            $state_query = mysqli_query($con, "SELECT sname FROM prj_state WHERE id = '$state_id'");
            if ($state_row = mysqli_fetch_object($state_query)) {
                $state = $state_row->sname;
            }
            return $row['name'] . " (" . $row['pan'] . ", " . $row['tin'] . ", " . $state . ", " . $row['bilphone'] . ", " . $row['dprtmnt'] . ")";
        } else {
            return 'Party not found';
        }
    }
    function getBeneficiaryAccWithDetails($con, $beneficiaryId, $subtype = '')
    {
        $beneficiaryId = mysqli_real_escape_string($con, $beneficiaryId);

        $q = mysqli_query($con, "SELECT x.`account_no`, x.`accunt_type`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`domtic_ifsc`,x.`subtype`,x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtype) AND `beneficiary_nm` = '" . $beneficiaryId . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'");

        $benedeatils = mysqli_fetch_object($q);
        return $benedeatils;
    }
    try {

?>
        <div id="page_print">
            <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <h2 align="center">Petty Cash Payment Deatils PDF</h2>
                    <table>
                        <thead>
                            <tr>
                                <th id="id" class="text-center sorting">SL.NO</th>
                                <th id="req_no" class="text-center sorting">Request No</th>
                                <th id="pay_req" class="text-center sorting">Payment Req.For</th>
                                <th id="pay_type" class="text-center sorting">Payment Type</th>
                                <th id="org" class="text-center sorting">Organisation</th>
                                <th id="Project" class="text-center sorting">Project</th>
                                <th id="sub_p" class="text-center sorting">Sub Project</th>
                                <th id="head" class="text-center sorting">Head</th>
                                <th id="pay_credited" class="text-center sorting">Payment Credited To</th>
                                <th id="patty_acc_no" class="text-center sorting">PettyCash Account No</th>
                                <th id="amount" class="text-center sorting">Amount</th>
                                <th id="crBy" class="text-center sorting">Created By</th>
                                <th id="crOn" class="text-center sorting">Created On</th>
                                <th id="bfAccount" class="text-center sorting">Beneficiary Bank</th>
                                <th id="branch" class="text-center sorting">Bank Branch</th>
                                <th id="ifscCode" class="text-center sorting">Ifsc Code</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sessionid = $_SESSION['ERP_SESS_ID'];
                            $result = mysqli_query($con, $query);

                            if (!$result) {
                                error_log("Query failed: " . mysqli_error($con));
                                die("Query failed: " . mysqli_error($con));
                            }

                            $i = 1;
                            $j = 1;
                            $url = "finance/bank_payment/patty_cash/patty_cash_payment.php?lo_type=all";
                            $menuid = getMenuById($con, $url);
                            while ($fetch = mysqli_fetch_object($result)) {
                                error_log("Processing row: " . json_encode($fetch));

                                $beneObj = getBeneficiaryAccWithDetails($con, $fetch->payment_creditor, $fetch->head);
                                $dataArr[] = $fetch; // For debuging purpose

                                $bankName = $beneObj->banknm ? $beneObj->banknm : 'Not Available';
                                $bankBranch = $beneObj->branchnam ? $beneObj->branchnam : 'Not Available';
                                $ifscCode = $beneObj->domtic_ifsc ? $beneObj->domtic_ifsc : 'Not Available';
                                $accountType = $beneObj->accunt_type ? $beneObj->accunt_type : 'N/A';

                                $payment_request_for = ($fetch->payment_request_for == '1') ? 'Petty Cash' : 'NA';
                                $bank_branch         = $fetch->bank_branch ?: 'NA';
                                $organisation        = $fetch->organisation  ?: 'NA';
                                $pname               = $fetch->pname  ?: 'NA';
                                $spname              = $fetch->spname  ?: 'NA';
                                $head                = $fetch->head  ?: 'NA';
                                $patty_acc_number    = $fetch->patty_acc_number  ?: 'NA';
                                $patty_operator      = $fetch->patty_operator ?: 'NA';
                                $patty_maxlimit      = $fetch->patty_maxlimit ?: 'NA';
                                $req_amount          = $fetch->req_amount  ?: 'NA';
                                $unique_id           = $fetch->unique_id  ?: 'NA';

                                if ($fetch->payment_type == 1) {
                                    $pay_type = 'Normal';
                                } elseif ($fetch->acc_type == 2) {
                                    $pay_type = 'Urgent';
                                } else {
                                    $pay_type = 'NA';
                                }
                                $createdby        = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
                                $created_on       = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
                                $head             =  getHeadName($con, $fetch->head);
                                $creditor_display = getpartynmFromotherhead($con, $fetch->head, $fetch->payment_creditor);

                                ////////////////////////////////////////////////////////////////
                                $sessionid       = $_SESSION['ERP_SESS_ID'];
                                $stat            = $fetch->patty_pay_appr_status;
                                $stage_no        = $fetch->patty_pay_stageno;
                                $creationDate    = $fetch->created_on;
                                $datefomat       = getdateformat($con); //D-M-Y
                                $formattedDate   = date($datefomat, strtotime($creationDate));
                                $table           = "fin_patty_cash_request_approval";
                                $fieldname       = "patty_pay_id";
                                $refid           = $fetch->patty_pay_id;
                                $refcolmn        = "appr_status";
                                $getfield        = "stage_remark";
                                $empid           = $fetch->created_by;
                                $deptid          = getdeptid($con, $empid);
                                $stage_nm        = "stage_no";
                                $statuscol       = "appr_status";
                                $project_id      = $fetch->prj_id;
                                $subproj_id      = $fetch->subprj_id;
                                $request_amount  = $fetch->req_amount;
                                $hstg_nm         = "stage_no";
                                $dtlsapprovercol = "act_prsn";
                                $organization_id = $fetch->org_id;
                                $approver_array  = array();

                                $maintable       = 'fin_patty_cash_request';
                                $maintbl_status  = 'patty_pay_appr_status';
                                $maintbl_stage   = 'patty_pay_stageno';

                                $group_id_nm = "group_id";
                                $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
                                $group_id = getDbResult($con, $group_id_nm, $table, $where);

                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $req_amount);

                                if ($stat == 1) {
                                    $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->patty_pay_approve_by'"));
                                    $data = "Approved By $upfetch->fullname";
                                } else {
                                    $data = ($stat == 0 || $stat == 2)
                                        ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                                        : statuswithother($con, 'fin_patty_cash_request_approval', 'patty_pay_id', $fetch->patty_pay_id, $stat, 'act_prsn', 'appr_status');
                                }

                                $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, $organization_id, $group_id_nm, $group_id);
                                $approver_array[] = $employeeid;

                                if ($pg_type == 'all') {
                                    $approver_values = explode(',', $approver_array[0]);
                                    if (in_array($sessionid, $approver_values)) {
                            ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><?= $unique_id; ?></td>
                                            <td><?= $payment_request_for; ?></td>
                                            <td><?= $pay_type; ?></td>
                                            <td><?= $organisation; ?></td>
                                            <td><?= $pname; ?></td>
                                            <td><?= $spname; ?></td>
                                            <td><?= $head; ?></td>
                                            <td><?= $creditor_display; ?></td>
                                            <td><?= $patty_acc_number; ?></td>
                                            <td><?= $req_amount; ?></td>
                                            <td><?= $createdby; ?></td>
                                            <td><b><?= $creationDate; ?></b></td>
                                            <td><?= $bankName; ?></td>
                                            <td> <?= $bankBranch; ?> </td>
                                            <td><?= $ifscCode; ?> <br> ( <?= $accountType; ?> )</td>
                                        </tr>
                                    <?php
                                    }
                                } else {
                                    error_log("Rendering row for patty_pay_id: {$fetch->patty_pay_id} (non-pending)");
                                    ?>
                                    <tr>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                        <td>N/A</td>
                                    </tr>
                                <?php
                                }
                                $j++;
                            }

                            if (mysqli_num_rows($result) == 0) {
                                error_log("No rows returned by query");
                                ?>
                                <tr>
                                    <td colspan="20">No data available</td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
<?php
        $html = ob_get_contents();
        error_log("Captured HTML: $html");
        ob_end_clean();
        $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
        $stylesheet = '<style>
    table {
        border-collapse: collapse !important;
        width: 100%;
        font-family: Arial;
        border: 1px solid #464646ff; 
    }
    th, td {
        border: 1px solid #424242ff !important;  
        padding: 6px;
        font-size: 30px;
    }
    thead th {
        background-color: #bce8f1   !important; 
        color: #000 !important;           
        font-weight: bold;
        text-align: center;
    }
</style>';


        $mpdf->WriteHTML($stylesheet, 1);
        $mpdf->WriteHTML($html, 2);
        $mpdf->Output('Patty_cash_Payment_' . strtotime(date('d-m-Y')) . '.pdf', 'D');
        exit;
    } catch (\Throwable $th) {
        echo $th->getMessage();
        exit;
    }
}
?>