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

// fetching part end hear







$mpdf = new mPDF('c', 'A4', 9, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader("<h2 align='center'> Journal Expense Request </h2>");

$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();


?>
<style>
    /* Updated CSS without variables */
    table {
        width: 100%;
    }

    th {
        background-color: #f9f9f9;
    }

    h2,
    h4 {
        color: darkred;
        padding: 2px;
    }

    h3 {
        padding: 2px;
    }



    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
    }

    th {
        background-color: #d7d7d7;
    }
</style>

<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <h3> Request Details </h3>
            <table border="1" cellspacing="0" cellpadding="6" width="100%">
                <tr>
                    <td width="50%" valign="top">
                        <strong>Reference No:</strong> <?php echo $ref_no; ?><br>
                        <strong>Created By:</strong> <?php echo $CreatorName; ?><br>
                        <strong>Created Date:</strong> <?php echo date('d-m-Y h:i:s A', strtotime($created_on)); ?><br>
                        <strong>Created by Employee Code:</strong> <?php echo $entered_by_empcode; ?><br>
                        <strong>Expense For:</strong> <?php echo $CreatedForName; ?><br>
                        <strong>Expense For Employee Code:</strong> <?php echo $enteredfor_empcode; ?><br>
                        <strong>Employee Type:</strong> <?php echo $addemptype; ?><br>
                        <strong>Project Coordinator:</strong> <?php echo $prj_co_name; ?><br>
                    </td>
                    <td width="50%" valign="top">
                        <strong>Department Head:</strong> <?php echo $dept_head_name; ?><br>
                        <strong>Organisation Name:</strong> <?php echo $organisation; ?><br>
                        <strong>Project Name:</strong> <?php echo $pname; ?><br>
                        <strong>Sub Project Name:</strong> <?php echo $spname; ?><br>
                        <strong>Bill Milestone:</strong> <?php echo $sub_bmsNm; ?><br>
                        <strong>Total Request Amount:</strong> <?php echo $total_amount; ?><br>
                        <strong>Message:</strong> <?php echo $msg; ?><br>
                    </td>
                </tr>
            </table>

            <h4>Orginal Expanditure Details (By The Creator)</h4>
            <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 11px; margin-top: 10px;">
                <thead>
                    <tr style="background-color: #343a40; color: white; text-align: center;">
                        <th>Sl. No</th>
                        <th>Expense Head </th>
                        <th>Head Sub Category </th>
                        <th>Expense Date </th>
                        <th>Remark</th>
                        <th>Petty Cash Request No</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $totaAmount = 0;
                    $directPayDetilsQ = mysqli_query($con, "SELECT x.id as JournalExpOrginlId, x.amount, x.expense_reasons, x.expense_reasons_subgroup,x.exp_dt,x.remark, y.subtypenm,y.lnkwith,y.col_nm,x.patty_request_no FROM `exp_journal_expenditure_orginal` x INNER JOIN fin_grouping_subtype y ON (x.expense_reasons=y.id) WHERE x.journal_id = '$jrnlExpentryId'");
                    while ($row87 = mysqli_fetch_object($directPayDetilsQ)) {
                        $JournalExpOrginlId = $row87->JournalExpOrginlId;
                        $amount = $row87->amount;
                        $expense_reasons = $row87->expense_reasons;
                        $expense_reasons_subgroup = $row87->expense_reasons_subgroup;
                        $exp_dt = $row87->exp_dt;
                        $remark = $row87->remark;
                        $subtypenm = $row87->subtypenm;
                        $lnkwith = $row87->lnkwith;
                        $col_nm = $row87->col_nm;
                        $patty_request_no = $row87->patty_request_no;
                        $subgroupReasonNm = shownamefromidAlt($con, "$col_nm", "$lnkwith", "id='$expense_reasons_subgroup'"); ?>
                        <tr style="text-align: center;">
                            <td><?php echo $i; ?></td>
                            <td><?php echo $subtypenm; ?></td>
                            <td><?php echo $subgroupReasonNm; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($exp_dt));  ?></td>
                            <td><?php echo $remark; ?></td>
                            <td><?php echo $patty_request_no; ?></td>
                            <td><?php echo $amount; ?></td>
                        </tr>
                    <?php $i++;
                        $totaAmount += $amount;
                    } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7" style="text-align: right;color:red"><label class="m-0 p-0"> Grand Total Amount : - <?php echo $totaAmount ?></label></td>
                    </tr>
                </tfoot>
            </table>

            <h4>Present Expanditure Details (Modification/Conformation did by the Approvers)</h4>
            <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 11px; margin-top: 10px;">
                <thead>
                    <tr style="background-color: #343a40; color: white; text-align: center;">
                        <th>Sl. No</th>
                        <th>Expense Head </th>
                        <th>Head Sub Category </th>
                        <th>Expense Date </th>
                        <th>Remark</th>
                        <th>Petty Cash Request No</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    $totaAmount = 0;
                    $directPayDetilsQ1 = mysqli_query($con, "SELECT x.id as JournExpnditureId, x.amount, x.expense_reasons, x.expense_reasons_subgroup,x.exp_dt,x.remark, y.subtypenm,y.lnkwith,y.col_nm,x.patty_request_no FROM `exp_journal_expenditure` x INNER JOIN fin_grouping_subtype y ON (x.expense_reasons=y.id) WHERE x.journal_id = '$jrnlExpentryId'");
                    while ($row8789 = mysqli_fetch_object($directPayDetilsQ1)) {
                        $JournExpnditureId = $row8789->JournExpnditureId;
                        $amount = $row8789->amount;
                        $expense_reasons = $row8789->expense_reasons;
                        $expense_reasons_subgroup = $row8789->expense_reasons_subgroup;
                        $exp_dt = $row8789->exp_dt;
                        $remark = $row8789->remark;
                        $subtypenm = $row8789->subtypenm;
                        $lnkwith = $row8789->lnkwith;
                        $col_nm = $row8789->col_nm;
                        $patty_request_no = $row8789->patty_request_no;
                        $subgroupReasonNm = shownamefromidAlt($con, "$col_nm", "$lnkwith", "id='$expense_reasons_subgroup'"); ?>
                        <tr style="text-align: center;">
                            <td><?php echo $i; ?></td>
                            <td><?php echo $subtypenm; ?></td>
                            <td><?php echo $subgroupReasonNm; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($exp_dt));  ?></td>
                            <td><?php echo $remark; ?></td>
                            <td><?php echo $patty_request_no; ?></td>
                            <td><?php echo $amount; ?></td>
                        </tr>
                    <?php $i++;
                        $totaAmount += $amount;
                    } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7" style="text-align: right;color:red"><label class="m-0 p-0"> Grand Total Amount : - <?php echo $totaAmount ?></label></td>
                    </tr>
                </tfoot>
            </table>

            <h4>Modification Details</h4>
            <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 11px; margin-top: 10px;">
                <thead>
                    <tr style="background-color: #343a40; color: white; text-align: center;">
                        <th>Designation</th>
                        <th>Modify By</th>
                        <th>Expense Date</th>
                        <th>Expense Head</th>
                        <th>Sub Category</th>
                        <th>Petty Cash Request No</th>
                        <th>Amount</th>
                        <th>Total Amount</th>
                        <th>Modify On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $hstry_details_q = mysqli_query($con, "SELECT h.*, e.fullname FROM exp_jrnl_hstry h INNER JOIN mstr_emp e ON h.modify_by = e.id WHERE h.journal_id = '$jrnlExpentryId' ");

                    if (mysqli_num_rows($hstry_details_q) > 0) {
                        while ($hstydata = mysqli_fetch_object($hstry_details_q)) {
                            // Fetch all appended history in one query
                            $append_q = mysqli_query($con, " SELECT a.*, s.subtypenm, s.col_nm, s.lnkwith  FROM exp_journal_append_hstry a INNER JOIN fin_grouping_subtype s ON a.rsn = s.id WHERE a.jid = '$jrnlExpentryId' AND a.jrnl_hsty_id = '$hstydata->id' ");

                            $expn_dt_list = [];
                            $subtypenm_list = [];
                            $subrsn_list = [];
                            $amnt_list = [];
                            $patty_request_list = [];

                            while ($append = mysqli_fetch_object($append_q)) {
                                // Append expense date
                                $expn_dt_list[] = "<li>" . date('d-m-Y', strtotime($append->exp_date)) . "</li>";
                                // Append subtype name
                                $subtypenm_list[] = "<li>" . $append->subtypenm . "</li>";
                                // Append sub reason
                                if ($append->sub_rsn == 0) {
                                    $subrsn_list[] = "<li>NA</li>";
                                } else {
                                    // Using helper function if provided
                                    $value = shownamefromidAlt($con, $append->col_nm, $append->lnkwith, "id='$append->sub_rsn'");
                                    $subrsn_list[] = "<li>" . $value . "</li>";
                                }
                                if (!empty($append->patty_request_no)) {
                                    $patty_request_list[] = '<li>' . htmlspecialchars($append->patty_request_no) . '</li>';
                                } else {
                                    $patty_request_list[] = '<li>Not Available</li>';
                                }
                                // Append amount
                                $amnt_list[] = "<li>" . $append->amnt . "</li>";
                            } ?>
                            <tr>
                                <td><?php echo $hstydata->designation; ?></td>
                                <td><?php echo $hstydata->fullname; ?></td>
                                <td><?php echo implode('', $expn_dt_list); ?></td>
                                <td><?php echo implode('', $subtypenm_list); ?></td>
                                <td><?php echo implode('', $subrsn_list); ?></td>
                                <td>
                                    <ul class="list-unstyled mb-0">
                                        <?php echo implode('', $patty_request_list); ?>
                                    </ul>
                                </td>
                                <td><?php echo implode('', $amnt_list); ?></td>
                                <td><?php echo $hstydata->total_amount; ?></td>
                                <td><?php echo date('d-m-Y h:i:s A', strtotime($hstydata->updt_on)); ?></td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='9' align='center'><b>No Modification Made Yet !!!</b></td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <h4> Approval Trail</h4>
            <table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 11px; margin-top: 10px;">
                <?php if ($is_new == 1) { ?>
                    <thead>
                        <tr style="background-color: #343a40; color: white; text-align: center;">
                            <th>Sl.NO</th>
                            <th>Stage Remark</th>
                            <th>Action By</th>
                            <th>Message/Instructions</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($con, "SELECT * FROM `exp_journal_approval_new` WHERE `jrnl_id`='$jrnlExpentryId'");
                        $st = 1;
                        while ($fetch = mysqli_fetch_object($result)) { ?>
                            <tr>
                                <td><?php echo $st; ?></td>
                                <td><?php echo $fetch->action; ?></td>
                                <td><?php echo shownamefromidAlt($con, "fullname", "mstr_emp", "id='$fetch->aprvl_id'"); ?> </td>
                                <td><?php echo $fetch->aprvl_msg; ?></td>
                                <td><?php echo date('d-m-Y', strtotime($fetch->created_on)); ?></td>
                                <td><?php echo date('h:i:s ', strtotime($fetch->created_on)); ?></td>
                                <td><?php echo $fetch->aprvl_ip; ?></td>
                            </tr>
                        <?php $st++;
                        } ?>

                    </tbody>

                <?php } else {
                    function renderRow($statusCode, $stage, $reason, $date, $empId, $db)
                    {
                        $statusMap = ['1' => 'Approved', '2' => 'Cancelled', '3' => 'Rechecked'];
                        $status = $statusMap[$statusCode] ?? 'Unknown';
                        $empName = shownamefromidAlt($con, "fullanme", "mstr_emp", "id='$empId'");
                        echo "<tr>
                                  <td>$status</td>
                                  <td>$stage</td>
                                  <td>$reason</td>
                                  <td>$date</td>
                                  <td>$empName</td>
                            </tr>";
                    } ?>
                    <tr>
                        <th width="10%" style="background:#85929E;color:white;">Status :</th>
                        <th width="25%" style="background:#85929E;color:white;">Approval Stage Status :</th>
                        <th width="25%" style="background:#85929E;color:white;">Message :</th>
                        <th width="15%" style="background:#85929E;color:white;">Date :</th>
                        <th width="25%" style="background:#85929E;color:white;">Status By:</th>
                    </tr>
                    <tr>
                        <td>Raised</td>
                        <td>Raised by <?php echo $CreatorName; ?></td>
                        <td><?php echo $msg ?></td>
                        <td><?php echo date('d-m-Y h:i:s', strtotime($created_on));  ?></td>
                        <td><?php echo $CreatorName; ?></td>
                    </tr>

                    <?php
                    $approvalStages = [
                        'pro_co' => 'Project Coordinator',
                        'depthd' => 'Department Head',
                        'comm_emp' => 'Commercial Employee',
                        'comm_hd' => 'Commercial Head',
                        'fin_emp' => 'Finance Employee',
                        'fin_hd' => 'Finance Head',
                    ];

                    $rejResults = mysqli_query($con, "SELECT * FROM exp_journal_approval_rej WHERE journal_id='$jrnlExpentryId'");
                    while ($row = mysqli_fetch_object($rejResults)) {
                        foreach ($approvalStages as $key => $label) {
                            $id = "{$key}_id";
                            $status = "{$key}_status";
                            $reason = "{$key}_apprv_rsn";
                            $date = "{$key}_appv_dt";

                            if (!empty($row->$id)) {
                                renderRow($row->$status, $label, $row->$reason, $row->$date, $row->$id, $db);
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
                            $date = "{$key}_appv_dt";

                            if (!empty($row->$id)) {
                                renderRow($row->$status, $label, $row->$reason, $row->$date, $row->$id, $db);
                            }
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center">No Records Found...</td></tr>';
                    }
                    ?>

                <?php } ?>
            </table>

        </div>
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Journal Expense Request' . '.pdf', 'd');
exit();
?>