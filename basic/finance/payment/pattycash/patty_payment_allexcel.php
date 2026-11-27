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
include_once('get_head.php');
include_once('fetch_payee_name.php');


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

    $lineData = ["SL.NO", "Request No", "Payment Req.For","Employee Code","Payment Type","PettyCash Account No","Account Name","Bank & Branch","Account Type","Organisation", "Project", "Sub Project", "Head", "Payment Credited To","UTR NO","Max Transaction Limit","Account Operator Name","Amount","Expense Submission TGT Dt","Expense RequestNo", "Total Expense Submitted","Expense Need To Submit","Remark" ,"Created By", "Created On", "Assignment Status","Approval Status", "Stage"];
    fputcsv($output, $lineData);
    ////////////////////////////

    $i = 1;
    $url = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {

        $payment_request_for = ($fetch->payment_request_for == '1') ? 'Petty Cash' : 'NA';
        $bank_branch         = $fetch->bank_branch?: 'NA';
        $organisation        = $fetch->organisation  ?: 'NA';
        $pname               = $fetch->pname  ?: 'NA';
        $spname              = $fetch->spname  ?: 'NA';
        $head                = $fetch->head  ?: 'NA';
        $patty_acc_number    = $fetch->patty_acc_number  ?: 'NA';
        $patty_operator      = $fetch->patty_operator?: 'NA';
        $patty_maxlimit      = $fetch->patty_maxlimit?: 'NA';
        $req_amount          = $fetch->req_amount  ?: 'NA';
        $unique_id           = $fetch->unique_id  ?: 'NA';
        $remark              = $fetch->remark  ?: 'NA';
        $utr_no              = $fetch->utr_no  ?: 'NA';

        $getRefNo     = mysqli_query($con, "SELECT GROUP_CONCAT(DISTINCT je.ref_no ORDER BY je.id SEPARATOR ', ') AS ref_no , SUM(je.total_amount) AS total_amount FROM exp_journal_expenditure_orginal eo INNER JOIN exp_journal_entry je ON je.id = eo.journal_id LEFT  JOIN exp_jrnl_hstry jh
        ON jh.journal_id = je.id WHERE eo.patty_request_no = '".$fetch->unique_id."' AND je.finl_aprvl NOT IN ('2','3')");
        $refData      = mysqli_fetch_assoc($getRefNo);
        $ref_no       = !empty($refData['ref_no']) ? $refData['ref_no'] : 'NA';
        $total_amount = !empty($refData['total_amount']) ? $refData['total_amount'] : 0;

        $balance_amount = $req_amount - $total_amount;

        $balance_bg = ($balance_amount >= 0) ? '#d4edda' : '#f8d7da';
        $balance_text = ($balance_amount >= 0) ? '#155724' : '#721c24';

        $acc_name    = 'NA';
        $bank_branch = 'NA';
        $acc_type    = 'NA';

        if (!empty($patty_acc_number) && $patty_acc_number != 'NA') {
            $acc_sql = "SELECT acc_name, bank_branch, acc_type FROM fin_patty_cash 
                WHERE acc_number = '" . mysqli_real_escape_string($con, $patty_acc_number) . "' LIMIT 1";

            $acc_res = mysqli_query($con, $acc_sql);
            if ($acc_res && mysqli_num_rows($acc_res) > 0) {
                $acc_row = mysqli_fetch_object($acc_res);

                $acc_name    = $acc_row->acc_name ?: 'NA';
                $bank_branch = $acc_row->bank_branch ?: 'NA';
                if ($acc_row->acc_type == 1) {
                    $acc_type = 'Bank';
                } elseif ($acc_row->acc_type == 2) {
                    $acc_type = 'Working Capital';
                }
            }
        }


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
        $expense_tgt_dt   = ($fetch->expense_tgt_dt && $fetch->expense_tgt_dt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->expense_tgt_dt)): 'NA';
        
        ////////////////////////////////////////////////////////////////

        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->patty_pay_appr_status;
        $stage_no        = $fetch->patty_pay_stageno;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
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

        $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id,$group_id_nm,$group_id);                   
        $approver_array[] = $employeeid;


        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $req_amount);

        
        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->patty_pay_approve_by'"));
            $data = "Approved By $upfetch->fullname";
        } else {
        $data = ($stat == 0 || $stat == 2)
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
            : statuswithother($con, 'fin_patty_cash_request_approval', 'patty_pay_id', $fetch->patty_pay_id, $stat, 'act_prsn','appr_status');
        }
                           

          $st_style = $colors['style'];
          $stg_cl = $colors['stage'];

        if ($pg_type == 'pending') {
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
                $lineData = [$slno, $unique_id, $payment_request_for, $emp_code, $pay_type,$patty_acc_number,$acc_name,$bank_branch,$acc_type, $organisation, $pname, $spname, $head, $creditor_display, $utr_no, $patty_maxlimit,$patty_operator, $req_amount, $expense_tgt_dt,$ref_no, $total_amount, $balance_amount, $remark, $createdby, $created_on,$stageremark, $status, $data];
                fputcsv($output, $lineData);
            }
        }
        else {
            $slno = $i++;
            $lineData = [$slno, $unique_id, $payment_request_for, $emp_code, $pay_type,$patty_acc_number,$acc_name, $bank_branch,$acc_type, $organisation, $pname, $spname, $head, $creditor_display,$utr_no, $patty_maxlimit,$patty_operator, $req_amount,$expense_tgt_dt, $ref_no, $total_amount, $balance_amount, $remark, $createdby, $created_on,$stageremark, $status, $data];
            fputcsv($output, $lineData);
        }
    }

    if (mysqli_num_rows($result) == 0) {
         error_log("No rows returned by query");
    }
}

fclose($output);
ob_end_flush();
exit();
?>