<?php
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include('../../../approvalmatrixfunction.php');

$id = $_GET['id'] ? $_GET['id'] : null;
if (!$id) {
    die("Missing ID");
}

// Fetch main record
$main_q = mysqli_query($con, "SELECT * FROM internal_fund_transfer WHERE id = '$id'");
$main_data = mysqli_fetch_object($main_q);
if (!$main_data) die("Transfer record not found.");
if($main_data->payment_type == '1'){
    $payment_type = 'Urgent';
}else{
    $payment_type = 'Normal';
}
// Fetch FROM and TO details
$from_q = mysqli_query($con, "SELECT * FROM internal_fund_transfer_details WHERE parent_id = '$id' AND `type`='FROM'");
$from_data = mysqli_fetch_object($from_q);

// --- From Account Type Logic ---
if ($from_data->account_type == '1') {
    $from_type = 'Bank';
} else if ($from_data->account_type == '2') {
    $from_type = 'Working Capital';
} else {
    $from_type = 'Not Available';
}

$fromaccount_type  = $from_data->account_type;
$from_bank_name_id = $from_data->bank_name_id;
$from_bank_id      = $from_data->bank_id;
$from_acc_name_id  = $from_data->acc_name_id;
// ==================== FROM DETAILS CHECK ====================
if (empty($fromaccount_type) || $fromaccount_type == '0') {
    $from_bnk        = 'Not Available';
    $from_mainBnkNm  = 'Not Available';
    $from_bnk_acc    = 'Not Available';
} else {
    //===== Get From Bank Name
    if ($fromaccount_type == '1') {
        $from_bnk = !empty($from_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $from_bank_name_id) : 'Not Available';
    } else if ($fromaccount_type == '2') {
        $sql_wc = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.scndstg_apv='1' AND x.id = '$from_bank_name_id' LIMIT 1");
        if ($sql_wc && mysqli_num_rows($sql_wc) > 0) {
            $row = mysqli_fetch_object($sql_wc);
            $from_bnk = $row->bnkname;
        } else {
            $from_bnk = 'Not Available';
        }
    }

    //==== Get From main Bank name
    if ($fromaccount_type == '1') {
        $main_banknm_q = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE `status`='1' AND id = '$from_bank_id'");
        if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
            $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q); 
            $from_mainBnkNm = $ftch_mnbnknm->bankname;
        } else {
            $mainBnkNm = "Not Available";
        }
    } else if ($fromaccount_type == '2') {
        $main_banknm_q = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x WHERE x.scndstg_apv='1' AND x.id ='$from_bank_id' ");
        if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
            $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q);
            $from_mainBnkNm = $ftch_mnbnknm->alies_name;
        } else {
            $from_mainBnkNm = "Not Available";
        }
    }

    //==== Get From Account Name
    if ($fromaccount_type == '1') {
        $from_bnk_acc = !empty($from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $from_acc_name_id) : 'Not Available';
    } else if ($fromaccount_type == '2') {
        $acno_sql = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$from_acc_name_id' ");
        if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
            $row = mysqli_fetch_object($acno_sql); 
            $from_bnk_acc = $row->alies_name;
        }else {
            $from_bnk_acc = "Not Available";
        }
    }
    
}

$to_q = mysqli_query($con, "SELECT * FROM internal_fund_transfer_details WHERE parent_id = '$id' AND `type`='TO'");
$to_data = mysqli_fetch_object($to_q);

// --- From Account Type Logic ---
if ($to_data->account_type == '1') {
    $to_type = 'Bank';
} else if ($to_data->account_type == '2') {
    $to_type = 'Working Capital';
} else {
    $to_type = 'Not Available';
}
$toaccount_type    = $to_data->account_type;
$to_bank_name_id   = $to_data->bank_name_id;
$to_bank_id        = $to_data->bank_id;
$to_acc_name_id    = $to_data->acc_name_id;
// ==================== TO DETAILS CHECK ====================
if (empty($toaccount_type) || $toaccount_type == '0') {
    $to_bnk        = 'Not Available';
    $to_mainBnkNm  = 'Not Available';
    $to_bnk_acc    = 'Not Available';
} else {
    //==== Get To Bank Name
    if ($toaccount_type == '1') {
        $to_bnk = !empty($to_bank_name_id ) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $to_bank_name_id ) : 'Not Available';
    } else if ($toaccount_type == '2') {
        $sql_wc = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.scndstg_apv='1' AND x.id = '$to_bank_name_id ' LIMIT 1");
        if ($sql_wc && mysqli_num_rows($sql_wc) > 0) {
            $row = mysqli_fetch_object($sql_wc);
            $to_bnk = $row->bnkname;
        } else {
            $to_bnk = 'Not Available';
        }
    }

    //==== Get to main Bank name
    if ($toaccount_type == '1') {
        $main_banknm_q = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE `status`='1' AND id = '$to_bank_id'");
        if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
            $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q); 
            $to_mainBnkNm = $ftch_mnbnknm->bankname;
        } else {
            $to_mainBnkNm = "Not Available";
        }
    } else if ($toaccount_type == '2') {
        $main_banknm_q = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$to_bank_id' ");
        if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
            $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q);
            $to_mainBnkNm = $ftch_mnbnknm->alies_name;
        } else {
            $to_mainBnkNm = "Not Available";
        }
    }

    //==== Get To Account Name
    if ($toaccount_type == '1') {
        $to_bnk_acc = !empty($to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $to_acc_name_id) : 'Not Available';
    } else if ($toaccount_type == '2') {
        $acno_sql = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE x.scndstg_apv='1' AND x.id ='$to_acc_name_id' ");
        if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
            $row = mysqli_fetch_object($acno_sql); 
            $to_bnk_acc = $row->alies_name;
        }else {
            $to_bnk_acc = "Not Available";
        }
    }
}

// Helper function to get names
function getDtls($con, $field, $table, $idField, $idVal) {
    $res = mysqli_query($con, "SELECT $field FROM $table WHERE $idField='$idVal'");
    $row = mysqli_fetch_object($res);
    return $row->$field ? $row->$field : 'Not Available';
}
$main_table_id = $main_data->id;
$url = 'finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php';
$menuid = getMenuById($con, $url);
$total_aprv_stage = getTotalapprovalstage($con, $menuid);
$parallel_stage =  $main_data->parallel_stage;
$parallel_approver_id =  $main_data->parallel_approver_id;
$stage = $main_data->current_aprvl_stage;
$status_ap = $main_data->approval_status;
$request_amount = $main_data->transfer_amt;
$gettable = 'internal_fund_aprvl_msg';
$colfield1 = 'request_id';
$colfield2 = 'stat_msg_by';
$colfield3 = 'req_status';
$project_id = $from_data->prjId;
$subproj_id = $from_data->subprjId;
$stageColumnHistory = "reqaprvstg";
$created_by = $main_data->created_by;
$dept_id = getdeptid($con, $created_by);
$refdata1 = $main_data->id;
$approver_query = mysqli_query($con, "SELECT `stat_msg_by` FROM internal_fund_aprvl_msg WHERE  request_id = '$main_table_id' AND req_status = '4' ORDER BY `created_on` DESC LIMIT 1");
$approver = mysqli_fetch_object($approver_query);
$hold_byid = $approver->stat_msg_by;
$orgn_id = $from_data->org_id;
$action_button_show = checkbutton($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id);
$empdtls = explode(',', $action_button_show);

$tblid = "id"; // primary key of main table
$refid = $main_data->id;
if ($status_ap == 0 || $status_ap == 2) {
    $data =  payliststatuswith($con, $menuid, $stage, $status_ap, $project_id, $subproj_id, $dept_id, $request_amount, $created_by, $gettable, $colfield1, $colfield2, $colfield3, $tblid, $refid, $stageColumnHistory, $orgn_id);
} else {
    $data = statuswithother($con, 'internal_fund_aprvl_msg', 'request_id', $main_data->id, $status_ap, 'stat_msg_by');
}
// Approval status
if ($status_ap == '0') {
    $status = 'Request Raised';
    $color = 'color: Orange';
} elseif ($status_ap != '1') {
    $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $main_data->id, 'stage_remark', 'req_status');
    $color = 'color: Red';
    $status = $status;
} elseif ($status_ap == '1') {
    $status = 'Approved';
    $color = 'color: green';
}
//Start banking approval
$bnk_url = 'finance/payment/inbnk_fund_transefer/banking_approval_list.php';
$bnk_menuid = getMenuById($con, $bnk_url);
$bnk_total_aprv_stage = getTotalapprovalstage($con, $bnk_menuid);
// $bnk_parallel_stage =  $main_data->parallel_stage;
// $bnk_parallel_approver_id =  $main_data->parallel_approver_id;
$bnk_stage = $main_data->banking_approval_stage;
$bnk_status_ap = $main_data->banking_status;
$bnk_request_amount = $main_data->transfer_amt;
$bnk_gettable = 'internal_fund_bnk_aprvl_msg';
$bnk_colfield1 = 'request_id';
$bnk_colfield2 = 'stat_msg_by';
$bnk_colfield3 = 'req_status';
$bnk_project_id = $from_data->prjId;
$bnk_subproj_id = $from_data->subprjId;
$bnk_stageColumnHistory = "reqaprvstg";
$bnk_created_by = $main_data->created_by;
$bnk_dept_id = getdeptid($con, $created_by);
$bnk_refdata1 = $main_data->id;
$bnk_approver_query = mysqli_query($con, "SELECT `stat_msg_by` FROM internal_fund_bnk_aprvl_msg WHERE  request_id = '$main_table_id' AND req_status = '4' ORDER BY `created_on` DESC LIMIT 1");
$bnk_approver = mysqli_fetch_object($approver_query);
$bnk_orgn_id = $from_data->org_id;

$bnk_tblid = "id"; // primary key of main table
$bnk_refid = $main_data->id;
if ($bnk_status_ap == 0 || $bnk_status_ap == 2) {
    $bnk_data =  payliststatuswith($con, $bnk_menuid, $bnk_stage, $bnk_status_ap, $bnk_project_id, $bnk_subproj_id, $bnk_dept_id, $bnk_request_amount, $bnk_created_by, $bnk_gettable, $bnk_colfield1, $bnk_colfield2, $bnk_colfield3, $bnk_tblid, $bnk_refid, $bnk_stageColumnHistory, $bnk_orgn_id);
} else {
    $bnk_data = statuswithother($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $main_data->id, $bnk_status_ap, 'stat_msg_by');
}
if ($bnk_status_ap == '0') {
    $bnk_status = 'Banking approval pending';
    $bnk_color = 'color: Orange';
} elseif ($bnk_status_ap != '1') {
    $bnk_status = getstatus($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $main_data->id, 'stage_remark', 'req_status');
    $bnk_color = 'color: Red';
    $bnk_status = $bnk_status;
} elseif ($bnk_status_ap == '1') {
    $bnk_status = 'Approved';
    $bnk_color = 'color: green';
}
//End Banking approval
// Start mPDF
$mpdf = new mPDF('c', '', 9, 'Calibri', 15, 15, 16, 16, 9, 9, 'P');
ob_start();
?>

<style>
body { font-family: sans-serif; font-size: 10pt; }
table { border-collapse: collapse; width: 100%; margin-bottom: 15px; }
th, td { border: 1px solid #000; padding: 5px; }
th { background: #f5f5f5; }
.title { text-align: center; font-size: 14pt; font-weight: bold; margin-bottom: 10px; }
.section { background: #eee; font-weight: bold; }
</style>

<div class="title">INTERNAL FUND TRANSFER</div>

<!-- FROM Section -->
<table>
    <tr class="section"><th colspan="9">FROM ACCOUNT</th></tr>
    <tr>
        <td>Project</td><td>Sub Project</td><td>Main Bank Name</td><td>Type</td><td>Bank Name</td>
        <td>Account Name</td><td>Account Number</td><td>Available Balance</td><td>Organization</td>
    </tr>
    <tr>
        <td><?= getDtls($con, 'pname', 'prj_project', 'id', $from_data->prjId) ?></td>
        <td><?= getDtls($con, 'spname', 'prj_subproject', 'id', $from_data->subprjId) ?></td>
        <td><?= $from_mainBnkNm ?></td>
        <td><?= $from_type ?></td>
        <td><?= $from_bnk ?></td>
        <td><?= $from_bnk_acc ?></td>
        <td><?= $from_data->acc_number ?></td>
        <td><?= $from_data->avail_bal ?></td>
        <td><?= getDtls($con, 'organisation', 'prj_organisation', 'id', $from_data->org_id) ?></td>
    </tr>
</table>

<!-- TO Section -->
<table>
    <tr class="section"><th colspan="9">TO ACCOUNT</th></tr>
    <tr>
        <td>Project</td><td>Sub Project</td><td>Main Bank</td><td>Type</td><td>Bank Name</td>
        <td>Account Name</td><td>Account Number</td><td>Available Balance</td><td>Organization</td>
    </tr>
    <tr>
        <td><?= getDtls($con, 'pname', 'prj_project', 'id', $to_data->prjId) ?></td>
        <td><?= getDtls($con, 'spname', 'prj_subproject', 'id', $to_data->subprjId) ?></td>
        <td><?= $to_mainBnkNm ?></td>
        <td><?= $to_type ?></td>
        <td><?= $to_bnk ?></td>
        <td><?= $to_bnk_acc ?></td>
        <td><?= $to_data->acc_number ?></td>
        <td><?= $to_data->avail_bal ?></td>
        <td><?= getDtls($con, 'organisation', 'prj_organisation', 'id', $to_data->org_id) ?></td>
    </tr>
</table>

<!-- Transaction Details -->
<table>
    <tr class="section"><th colspan="4">TRANSACTION DETAILS</th></tr>
    <tr>
        <td>Amount</td><td>Responsible Person</td><td>Created By</td><td>Creation Date</td>
    </tr>
    <tr>
        <td><?= number_format($main_data->transfer_amt, 2) ?></td>
        <td><?= getDtls($con, 'fullname', 'mstr_emp', 'id', $main_data->respose_person) ?></td>
        <td><?= getDtls($con, 'fullname', 'mstr_emp', 'id', $main_data->created_by) ?></td>
        <td><?= date('d-M-Y', strtotime($main_data->created_at)) ?></td>
    </tr>
    <tr>
        <td colspan="2">Purpose</td><td colspan="2"><?= nl2br(htmlspecialchars($main_data->purpose_desc)) ?></td>
    </tr>
    <tr>
        <td colspan="2">Remarks</td><td colspan="2"><?= nl2br(htmlspecialchars($main_data->remark)) ?></td>
    </tr>
    <tr>
        <td colspan="2">Payment Type</td><td colspan="2"><?= nl2br(htmlspecialchars($payment_type)) ?></td>
    </tr>
</table>

<!-- Approval Details -->
<table>
    <tr class="section"><th colspan="2">APPROVAL DETAILS</th></tr>
    <tr>
        <td>Status</td><td>Status Details</td>
    </tr>
    <tr>
        <td style="color: <?= $color ?>"><?= $status ?></td>
        <td><?= $data ?></td>
    </tr>
</table>
<!-- Banking Approval Details -->
<?php if($status_ap == '1'){ ?>
<table>
    <tr class="section"><th colspan="2">Banking APPROVAL DETAILS</th></tr>
    <tr>
        <td>Status</td><td>Status Details</td>
    </tr>
    <tr>
        <td style="color: <?= $bnk_color ?>"><?= $bnk_status ?></td>
        <td><?= $bnk_data ?></td>
    </tr>
</table>
<?php } ?>

<?php
$html = ob_get_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

$mpdf->WriteHTML($html);
$filename = 'InternalFundTransfer_' . $main_data->id . '.pdf';
$mpdf->Output($filename, 'I'); // Inline display
exit;
?>
