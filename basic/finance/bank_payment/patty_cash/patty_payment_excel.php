<?php
ob_start();

$filename = "petty_payment_excel.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
global $con;

// Check database connection
if (!$con) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed");
}
ob_clean();
$output = fopen('php://output', 'w');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type   = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query     = isset($_POST["query"]) ? $_POST["query"] : '';

    $result = mysqli_query($con, $query);
    if (!$result) {
        error_log("Query failed: " . mysqli_error($con));
        die("Query failed: " . mysqli_error($con));
    }

    $lineData = ["SL.NO", "Request No", "Payment Req.For", "Employee Code", "Payment Type", "PettyCash Account No", "Organisation", "Project", "Sub Project", "Head", "Payment Credited To", "UTR NO", "Max Transaction Limit", "Account Operator Name", "Amount", "Created By", "Created On", "Beneficiary Bank", "Bank Branch", "Ifsc Code"];
    fputcsv($output, $lineData);
    ////////////////////////////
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

    $i = 1;
    $url = "finance/bank_payment/patty_cash/patty_cash_payment.php?lo_type=all";
    $menuid = getMenuById($con, $url);

    try {

        while ($fetch = mysqli_fetch_object($result)) {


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
            $remark              = $fetch->remark  ?: 'NA';
            $utr_no              = $fetch->utr_no  ?: 'NA';


            if ($fetch->payment_type == 1) {
                $pay_type = 'Normal';
            } elseif ($fetch->acc_type == 2) {
                $pay_type = 'Urgent';
            } else {
                $pay_type = 'NA';
            }

            $createdby_raw  = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
            $createdby     = strip_tags($createdby_raw);

            $patty_operator_raw  = !empty(getAllemployeedetails($con, $fetch->patty_operator)) ? getAllemployeedetails($con, $fetch->patty_operator) : "Not Available";
            $patty_operator     = strip_tags($patty_operator_raw);

            // ---- Extract Employee Code ----
            $emp_code = 'NA';

            if ($createdby !== 'Not Available') {
                // Match: (Desig, Dept, EMP123)
                if (preg_match('/\(([^,]+),\s*([^,]+),\s*([^)]+)\)/', $createdby, $matches)) {
                    $emp_code = trim($matches[3]); // EMP123
                }
            }

            $created_on       = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
            $head             =  getHeadName($con, $fetch->head);
            $creditor_display = getpartynmFromotherhead($con, $fetch->head, $fetch->payment_creditor);
            $expense_tgt_dt   = ($fetch->expense_tgt_dt && $fetch->expense_tgt_dt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->expense_tgt_dt)) : 'NA';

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

            if ($pg_type == 'all') {
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values)) {
                    $slno = $i++;
                    $lineData = [$slno, $unique_id, $payment_request_for, $emp_code, $pay_type, $patty_acc_number, $organisation, $pname, $spname, $head, $creditor_display, $utr_no, $patty_maxlimit, $patty_operator, $req_amount, $createdby, $created_on, $bankName, $bankBranch, $ifscCode];
                    fputcsv($output, $lineData);
                }
            } else {
                $slno = $i++;
                $lineData = [$slno, $unique_id, $payment_request_for, $emp_code, $pay_type, $patty_acc_number, $organisation, $pname, $spname, $head, $creditor_display, $utr_no, $patty_maxlimit, $patty_operator, $req_amount, $createdby, $created_on, $bankName, $bankBranch, $ifscCode];
                fputcsv($output, $lineData);
            }
        }

        if (mysqli_num_rows($result) == 0) {
            error_log("No rows returned by query");
        }
    } catch (\Throwable $th) {
        echo $th->getMessage();
    }
}

fclose($output);
ob_end_flush();
exit();
