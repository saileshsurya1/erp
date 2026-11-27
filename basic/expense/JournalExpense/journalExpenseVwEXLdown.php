<?php
ob_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');

if (session_id() == "") {
    session_start();
}

function shownamefromidAlt($con, $fieldname, $table, $where)
{
    $qry = "SELECT $fieldname FROM $table WHERE $where ";
    $result = $con->query($qry);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fieldname = $row[$fieldname];
        }
        return $fieldname;
    }
}
function getEmployeeDetails($con, $sessionid)
{
    $result = [
        'prj_co_id'       => 'NA',
        'prj_co_name'     => 'NA',
        'dept_head_id'    => 'NA',
        'dept_head_name'  => 'NA',
        'emp_type'        => 'NA',
        'addemptype'      => 'NA',
    ];

    $query = "SELECT prj_co, dept_head, emp_type FROM mstr_emp_type WHERE emp_id = '$sessionid' AND status = '1'";
    $res = mysqli_query($con, $query);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_object($res);

        $result['emp_type'] = $row->emp_type;
        $result['addemptype'] = ($row->emp_type == '0') ? "Site Employee" : "Office Employee";

        if (!empty($row->prj_co) && $row->prj_co != 0) {
            $result['prj_co_id'] = $row->prj_co;
            $result['prj_co_name'] = shownamefromidAlt($con, "fullname", "mstr_emp", "id='{$row->prj_co}'");
        }

        if (!empty($row->dept_head) && $row->dept_head != 0) {
            $result['dept_head_id'] = $row->dept_head;
            $result['dept_head_name'] = shownamefromidAlt($con, "fullname", "mstr_emp", "id='{$row->dept_head}'");
        }
    }

    return $result;
}

$sessionid = $_SESSION['ERP_SESS_ID'];


if (isset($_GET['id'])) {
    echo $jrnlExpentryId = $_GET['id'];
} else {
    echo "<script>alert('Something Went Wrong please try after Some time or Contact Support Team !') history.back()</script>";
}

$vnqr = mysqli_query($con, " SELECT x.*, a.pname, b.spname,e.organisation as OrgName, c.fullname as CreatorName, d.fullname as CreatedForName FROM `exp_journal_entry` x INNER JOIN prj_project a ON (x.project = a.id) INNER JOIN prj_subproject b ON (x.subproject = b.id) INNER JOIN prj_organisation e ON (x.organisation = e.id) INNER JOIN mstr_emp c ON (x.entered_by = c.id) INNER JOIN mstr_emp d ON (x.employee_name = d.id) WHERE x.id='$jrnlExpentryId'");
$fetch = mysqli_fetch_object($vnqr);

// Use $fetch instead of $fetchDtls
$pname              = $fetch->pname;
$spname             = $fetch->spname;
$organisation       = $fetch->OrgName;
$CreatorName        = $fetch->CreatorName;
$CreatedForName     = $fetch->CreatedForName;

$ref_no             = $fetch->ref_no;
$CreatorNameID      = $fetch->entered_by;
$entered_by_empcode = $fetch->entered_by_empcode;
$emptype            = $fetch->emptype;

$CreatedForNameID   = $fetch->employee_name;
$enteredfor_empcode = $fetch->enteredfor_empcode;
$projectID          = $fetch->project;
$subprojectID       = $fetch->subproject;
$billing_milestone  = $fetch->billing_milestone;
$total_amount       = $fetch->total_amount;

$apprvl_stg         = $fetch->apprvl_stg;
$finl_aprvl         = $fetch->finl_aprvl;
$orgId              = $fetch->organisation;
$shtno              = $fetch->shtno;
$sht_attch          = $fetch->sht_attch;
$msg                = $fetch->msg;
$created_by         = $fetch->created_by;
$created_on         = $fetch->created_on;
$status             = $fetch->status;
$is_new             = $fetch->is_new;

// get hear Project Cordinator and Depart Head and Employee type of Curent Time (Latest) for the Creator ($CreatorNameID)
$empDetails = getEmployeeDetails($con, $CreatorNameID);
$prj_co_id      = $empDetails['prj_co_id'];
$prj_co_name    = $empDetails['prj_co_name'];
$dept_head_id   = $empDetails['dept_head_id'];
$dept_head_name = $empDetails['dept_head_name'];
$emp_type       = $empDetails['emp_type']; // Emp type id 
$addemptype     = $empDetails['addemptype']; // Emp type Strng

// Additional details
$sub_bmsNm       = shownamefromidAlt($con, 'sub_bms', 'prj_sub_bms', "id='$billing_milestone'");

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="Journal Expense Request.csv"');

$output = fopen('php://output', 'w');

// Header Section
// ---- Request Details Table-Style CSV ----
fputcsv($output, []); // Blank line
fputcsv($output, ["Request Details"]);
fputcsv($output, ["Reference No", "Created By", "Created Date", "Created by Employee Code", "Expense For", "Expense For Employee Code", "Employee Type", "Project Coordinator", "Department Head", "Organisation Name", "Project Name", "Sub Project Name", "Bill Milestone", "Total Request Amount", "Message"]);

fputcsv($output, [$ref_no, $CreatorName, date('d-m-Y h:i:s A', strtotime($created_on)), $entered_by_empcode, $CreatedForName, $enteredfor_empcode, $addemptype, $prj_co_name, $dept_head_name, $organisation, $pname, $spname, $sub_bmsNm, $total_amount,  $msg]);




// ---- Original Expenditure Details CSV ----
fputcsv($output, []); // Blank line
fputcsv($output, ["Original Expenditure Details (By The Creator)"]); // Section title
fputcsv($output, ["Sl. No", "Expense Head", "Head Sub Category", "Expense Date", "Remark","Petty Cash Request No", "Amount"]);
$i = 1;
$totaAmount = 0;
$directPayDetilsQ = mysqli_query($con, " SELECT x.id as JournalExpOrginlId, x.amount, x.expense_reasons, x.expense_reasons_subgroup, x.exp_dt, x.remark, y.subtypenm, y.lnkwith, y.col_nm,x.patty_request_no  FROM exp_journal_expenditure_orginal x  INNER JOIN fin_grouping_subtype y ON (x.expense_reasons = y.id)  WHERE x.journal_id = '$jrnlExpentryId' ");
while ($row87 = mysqli_fetch_object($directPayDetilsQ)) {
    $JournalExpOrginlId = $row87->JournalExpOrginlId;
    $amount = $row87->amount;
    $expense_reasons_subgroup = $row87->expense_reasons_subgroup;
    $exp_dt = $row87->exp_dt;
    $remark = $row87->remark;
    $subtypenm = $row87->subtypenm;
    $col_nm = $row87->col_nm;
    $lnkwith = $row87->lnkwith;
    $patty_request_no = $row87->patty_request_no;

    $subgroupReasonNm = shownamefromidAlt($con, $col_nm, $lnkwith, "id='$expense_reasons_subgroup'");

    // Second row: data
    fputcsv($output, [$i, $subtypenm, $subgroupReasonNm, date('d-m-Y', strtotime($exp_dt)), $remark,$patty_request_no, $amount]);

    $i++;
    $totaAmount += $amount;
}
fputcsv($output, ["", "", "", "", "Grand Total Amount", $totaAmount]);


fputcsv($output, []); // Blank line
fputcsv($output, ["Present Expenditure Details (Modification/Confirmation by Approvers)"]); // Section title
fputcsv($output, ["Sl. No", "Expense Head", "Head Sub Category", "Expense Date", "Remark","Petty Cash Request No", "Amount"]);
$i = 1;
$totaAmount = 0;
$directPayDetilsQ1 = mysqli_query($con, " SELECT x.id as JournExpnditureId, x.amount, x.expense_reasons, x.expense_reasons_subgroup, x.exp_dt, x.remark, y.subtypenm, y.lnkwith, y.col_nm,x.patty_request_no  FROM exp_journal_expenditure x  INNER JOIN fin_grouping_subtype y ON (x.expense_reasons = y.id)  WHERE x.journal_id = '$jrnlExpentryId' ");
while ($row8789 = mysqli_fetch_object($directPayDetilsQ1)) {
    $JournExpnditureId = $row8789->JournExpnditureId;
    $amount = $row8789->amount;
    $expense_reasons_subgroup = $row8789->expense_reasons_subgroup;
    $exp_dt = $row8789->exp_dt;
    $remark = $row8789->remark;
    $subtypenm = $row8789->subtypenm;
    $col_nm = $row8789->col_nm;
    $lnkwith = $row8789->lnkwith;
    $patty_request_no = $row8789->patty_request_no;

    $subgroupReasonNm = shownamefromidAlt($con, $col_nm, $lnkwith, "id='$expense_reasons_subgroup'");

    // Add row to CSV
    fputcsv($output, [$i, $subtypenm, $subgroupReasonNm, date('d-m-Y', strtotime($exp_dt)), $remark,$patty_request_no, $amount]);

    $i++;
    $totaAmount += $amount;
}
fputcsv($output, ["", "", "", "", "Grand Total Amount", $totaAmount]);


fputcsv($output, []); // Blank line
fputcsv($output, ["Modification Details"]); // Section title
fputcsv($output, ["Designation", "Modify By", "Expense Date", "Expense Head", "Sub Category","Petty Cash Request No", "Amount", "Total Amount", "Modify On"]);
$hstry_details_q = mysqli_query($con, " SELECT h.*, e.fullname  FROM exp_jrnl_hstry h  INNER JOIN mstr_emp e ON h.modify_by = e.id  WHERE h.journal_id = '$jrnlExpentryId' ");
if (mysqli_num_rows($hstry_details_q) > 0) {
    while ($hstydata = mysqli_fetch_object($hstry_details_q)) {
        // Fetch all appended history in one query
        $append_q = mysqli_query($con, " SELECT a.*, s.subtypenm, s.col_nm, s.lnkwith   FROM exp_journal_append_hstry a  INNER JOIN fin_grouping_subtype s ON a.rsn = s.id  WHERE a.jid = '$jrnlExpentryId' AND a.jrnl_hsty_id = '$hstydata->id' ");

        $expn_dt_list = [];
        $subtypenm_list = [];
        $subrsn_list = [];
        $amnt_list = [];
        $patty_request_list = [];

        while ($append = mysqli_fetch_object($append_q)) {
            $expn_dt_list[] = date('d-m-Y', strtotime($append->exp_date));
            $subtypenm_list[] = $append->subtypenm;

            if ($append->sub_rsn == 0) {
                $subrsn_list[] = "NA";
            } else {
                $value = shownamefromidAlt($con, $append->col_nm, $append->lnkwith, "id='$append->sub_rsn'");
                $subrsn_list[] = $value;
            }
            // Petty Cash Request No
            if (!empty($append->patty_request_no)) {
                $patty_request_list[] = $append->patty_request_no;
            } else {
                $patty_request_list[] = "NA";
            }
            $amnt_list[] = $append->amnt;
        }

        // Combine multiple appended entries into comma-separated strings
        $expense_dates   = implode(", ", $expn_dt_list);
        $expense_heads   = implode(", ", $subtypenm_list);
        $sub_categories  = implode(", ", $subrsn_list);
        $amounts         = implode(", ", $amnt_list);
        $petty_requests  = implode(", ", $patty_request_list);

        fputcsv($output, [$hstydata->designation, $hstydata->fullname, $expense_dates, $expense_heads, $sub_categories, $petty_requests, $amounts, $hstydata->total_amount, date('d-m-Y h:i:s A', strtotime($hstydata->updt_on))]);
    }
} else {
    fputcsv($output, ["No Modification Made Yet !!!"]);
}


fputcsv($output, []); // Blank line
fputcsv($output, ["Approval Trail"]); // Section title

if ($is_new == 1) {
    // CSV headings for new journal
    fputcsv($output, ["Sl.NO", "Stage Remark", "Action By", "Message/Instructions", "Date", "Time", "IP Address"]);
    $result = mysqli_query($con, "SELECT * FROM `exp_journal_approval_new` WHERE `jrnl_id`='$jrnlExpentryId'");
    $st = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        fputcsv($output, [$st, $fetch->action, shownamefromidAlt($con, "fullname", "mstr_emp", "id='$fetch->aprvl_id'"), $fetch->aprvl_msg, date('d-m-Y', strtotime($fetch->created_on)), date('h:i:s', strtotime($fetch->created_on)), $fetch->aprvl_ip]);
        $st++;
    }
} else {
    // CSV headings for older journal / detailed approval stages
    fputcsv($output, ["Status", "Approval Stage Status", "Message", "Date", "Status By"]);

    // First "Raised" row
    fputcsv($output, ["Raised", "Raised by $CreatorName", $msg, date('d-m-Y h:i:s', strtotime($created_on)), $CreatorName]);

    // Map approval stages
    $approvalStages = [
        'pro_co' => 'Project Coordinator',
        'depthd' => 'Department Head',
        'comm_emp' => 'Commercial Employee',
        'comm_hd' => 'Commercial Head',
        'fin_emp' => 'Finance Employee',
        'fin_hd' => 'Finance Head',
    ];

    // Rejected / intermediate approvals
    $rejResults = mysqli_query($con, "SELECT * FROM exp_journal_approval_rej WHERE journal_id='$jrnlExpentryId'");
    while ($row = mysqli_fetch_object($rejResults)) {
        foreach ($approvalStages as $key => $label) {
            $id = "{$key}_id";
            $status = "{$key}_status";
            $reason = "{$key}_apprv_rsn";
            $date  = "{$key}_appv_dt";

            if (!empty($row->$id)) {
                $statusMap = ['1' => 'Approved', '2' => 'Cancelled', '3' => 'Rechecked'];
                $statusText = $statusMap[$row->$status] ?? 'Unknown';
                $empName = shownamefromidAlt($con, "fullname", "mstr_emp", "id='$row->$id'");
                fputcsv($output, [$statusText, $label, $row->$reason, $row->$date, $empName]);
            }
        }
    }

    // Final approval stage
    $final = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId'");
    if ($final && mysqli_num_rows($final)) {
        $row = mysqli_fetch_object($final);
        foreach ($approvalStages as $key => $label) {
            $id = "{$key}_id";
            $status = "{$key}_status";
            $reason = "{$key}_apprv_rsn";
            $date  = "{$key}_appv_dt";

            if (!empty($row->$id)) {
                $statusMap = ['1' => 'Approved', '2' => 'Cancelled', '3' => 'Rechecked'];
                $statusText = $statusMap[$row->$status] ?? 'Unknown';
                $empName = shownamefromidAlt($con, "fullname", "mstr_emp", "id='$row->$id'");
                fputcsv($output, [$statusText, $label, $row->$reason, $row->$date, $empName]);
            }
        }
    }
}




fclose($output);
exit();
