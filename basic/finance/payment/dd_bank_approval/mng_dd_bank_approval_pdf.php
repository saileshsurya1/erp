<?php
session_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');

function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
{
  $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
   while ($fetchs = mysqli_fetch_object($sqlqry)) 
   {
  	 $returnfld = $fetchs->$scrchfld;
   }
   return $returnfld;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Direct access not allowed.");
}

if (!$con) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed");
}

// ── POST params  (match the JS: page_type, not pg_type) ──
$pg_type   = isset($_POST["page_type"]) ? trim($_POST["page_type"]) : '';
$query     = isset($_POST["query"])     ? $_POST["query"]           : '';
$sessionid = $_SESSION['ERP_SESS_ID'];

if (empty($query)) {
    die("No query provided.");
}

// ── approval-matrix config ──
$url                = "finance/payment/dd_bank_approval/pending_payment_request_dd.php";
$menuid             = getMenuById($con, $url);
$table              = "fin_payreq_aprvl_msg";
$fieldname          = "allpayreqid";
$refcolmn           = "payreq_status";
$stage_nm           = "reqaprvstg";
$getfield           = "stage_remark";
$getfield_id        = "stat_msg_by";
$group_id_nm        = "group_id";
$stagenocol         = "reqaprvstg";
$statuscol          = "payreq_status";
$main_table_nm      = 'fin_dd_pay_request';
$main_table_stat_nm = 'payreq_status';
$main_table_stg_nm  = 'current_aprvl_stage';
$tblid              = 'id';
$hstg_nm            = "reqaprvstg";
$dtlsapprovercol    = "stat_msg_by";

// ── run query ──
$result = mysqli_query($con, $query);
if (!$result) {
    error_log("Query failed: " . mysqli_error($con));
    die("Query failed: " . mysqli_error($con));
}

// ── collect rows ──
$mArray = [];

while ($fetch = mysqli_fetch_object($result)) {

    $stat           = $fetch->payreq_status;
    $stage_no       = $fetch->current_aprvl_stage;
    $refid          = $fetch->id;
    $empid          = $fetch->payreq_by_id;
    $deptid         = getdeptid($con, $empid);
    $project_id     = $fetch->project_id;
    $subproj_id     = $fetch->sub_prj;
    $orgn_id        = $fetch->organisation_id;
    $request_amount = $fetch->payreq_amt;

    // date
    $dd_datefomat = getdateformat($con);
    $dd_cdt = (!empty($fetch->payreq_dt) && $fetch->payreq_dt != '0000-00-00 00:00:00')
                ? date($dd_datefomat, strtotime($fetch->payreq_dt))
                : '0000-00-00';

    // approval chain
    $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
    $group_id    = getDbResult($con, $group_id_nm, $table, $where);
    $hist_status = getDbResult($con, $statuscol,   $table, $where);

    $status               = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
    $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);

    $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id,
                        $deptid, $request_amount, $empid, $table, $fieldname, $refid,
                        $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
    $approver_array = explode(',', $employeeid);

    if ($stat == 1) {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
    } elseif ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id,
                    $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id,
                    $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id,
                    $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
    } else {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
    }

    // DD Head label
    $cre_by = !empty($fetch->cre_by)
                ? getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $fetch->cre_by)
                : 'Not Available';

    // Payment To (beneficiary name lookup)
    $cre_to = $fetch->cre_to ?? '';
    if (!empty($fetch->cre_to) && !empty($fetch->cre_by)) {
        $ddHeadQry = mysqli_query($con,
            "SELECT `lnkwith`, `col_nm`
             FROM `fin_grouping_subtype`
             WHERE `id` = '" . mysqli_real_escape_string($con, $fetch->cre_by) . "'");
        if ($ddHeadQry && mysqli_num_rows($ddHeadQry) > 0) {
            $ddHead = mysqli_fetch_object($ddHeadQry);
            if (!empty($ddHead->lnkwith) && !empty($ddHead->col_nm)) {
                $ddCredQry = mysqli_query($con,
                    "SELECT `{$ddHead->col_nm}` AS creditor_name
                     FROM `{$ddHead->lnkwith}`
                     WHERE `id` = '" . mysqli_real_escape_string($con, $fetch->cre_to) . "'");
                if ($ddCredQry && mysqli_num_rows($ddCredQry) > 0) {
                    $ddCred = mysqli_fetch_object($ddCredQry);
                    $cre_to = $ddCred->creditor_name;
                }
            }
        }
    }

    $rowData = [
        'organ_name'      => $fetch->organ_name    ?? 'NA',
        'pr_num'          => $fetch->pr_num         ?? 'NA',
        'c_dt'            => $dd_cdt,
        'amount'          => trim(($fetch->currency ?? '') . ' ' . ($fetch->payreq_amt ?? '')),
        'fullname'        => $fetch->fullname        ?? 'NA',
        'cre_by'          => $cre_by                 ?: 'NA',
        'cre_to'          => $cre_to                 ?: 'NA',
        'prjname'         => $fetch->prjname          ?? 'NA',
        'sbprname'        => $fetch->sbprname         ?? 'NA',
        'payment_type'    => $fetch->payment_type     ?? 'NA',
        'status'          => strip_tags($status),
        'data'            => strip_tags($data),
        'stageremark'     => strip_tags($parallel_stageremark),
        'approver_values' => $approver_array,
    ];

    // pending tab: only rows where current user is the next approver
    if ($pg_type === 'pending') {
        if (in_array($sessionid, $approver_array)) {
            $mArray[] = $rowData;
        }
    } else {
        $mArray[] = $rowData;
    }
}

// ── build HTML string directly (no ob_start needed) ──
$tableRows = '';
$i = 1;
if (!empty($mArray)) {
    foreach ($mArray as $row) {
        $tableRows .= '<tr>
            <td>'  . $i++                              . '</td>
            <td>'  . htmlspecialchars($row['organ_name'])   . '</td>
            <td>'  . htmlspecialchars($row['pr_num'])        . '</td>
            <td>'  . htmlspecialchars($row['c_dt'])          . '</td>
            <td>'  . htmlspecialchars($row['amount'])        . '</td>
            <td>'  . htmlspecialchars($row['fullname'])      . '</td>
            <td>'  . htmlspecialchars($row['cre_by'])        . '</td>
            <td>'  . htmlspecialchars($row['cre_to'])        . '</td>
            <td>'  . htmlspecialchars($row['prjname'])       . '</td>
            <td>'  . htmlspecialchars($row['sbprname'])      . '</td>
            <td>'  . htmlspecialchars($row['payment_type'])  . '</td>
            <td>'  . htmlspecialchars($row['status'])        . '</td>
            <td>'  . htmlspecialchars($row['data'])          . '</td>
            <td>'  . htmlspecialchars($row['stageremark'])   . '</td>
        </tr>';
    }
} else {
    $tableRows = '<tr><td colspan="14" align="center">No data available</td></tr>';
}

$html = '
<div id="page_print">
  <div id="print_body">
    <div class="full_page">
      <h2 style="text-align:center;">DD Bank Approvals</h2>
      <table>
        <thead>
          <tr>
            <th>Sl.No</th>
            <th>Organisation</th>
            <th>Request No</th>
            <th>Request Date</th>
            <th>Amount</th>
            <th>Request By</th>
            <th>DD Head</th>
            <th>Payment To</th>
            <th>Project</th>
            <th>Sub Project</th>
            <th>Payment Type</th>
            <th>Approval Status</th>
            <th>Status Details</th>
            <th>Stage Remark</th>
          </tr>
        </thead>
        <tbody>
          ' . $tableRows . '
        </tbody>
      </table>
    </div>
  </div>
</div>';

// ── mPDF output ──
$stylesheet = '
table {
    border-collapse: collapse;
    width: 100%;
    font-family: Arial;
}
th, td {
    border: 1px solid #424242;
    padding: 5px;
    font-size: 9px;
    text-align: center;
}
thead th {
    background-color: #bce8f1;
    color: #000;
    font-weight: bold;
    text-align: center;
}';

$mpdf = new mPDF('c', 'A4-L', 9, 'Arial', 10, 10, 10, 10, 5, 5, 'L');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("../123.jpg");
$mpdf->showWatermarkImage    = true;
$mpdf->watermarkImageAlpha   = 0.1;
$mpdf->watermarkImgBehind    = true;
$mpdf->watermarkImageSize    = 28;

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);
$mpdf->Output('DD Bank Approvals.pdf', 'D');
exit;
?>