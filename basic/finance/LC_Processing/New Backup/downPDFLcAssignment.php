<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');

if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$query     = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$pageName  = isset($_GET['pageNam']) ? mysqli_real_escape_string($con, $_GET['pageNam']) : '';
$headType  = isset($_GET['headType']) ? mysqli_real_escape_string($con, $_GET['headType']) : 'LC Assignments';

if (empty($query) || empty($pageName)) {
    die("Invalid input.");
}

$url = "finance/LC_Processing/lc_pending/lc_Assignmnt_list_apvl.php?tab_t=pen38";
$menuid = getMenuById($con, $url);

/* Approval Config */
$table = "fin_lcasgn_aprv";
$fieldname = "fin_lcasgn_id";
$refcolmn = "aprv_status";
$stage_nm = "stage_no";
$getfield_id = "aprver_id";
$group_id_nm = "group_id";
$stagenocol = "stage_no";
$statuscol = "aprv_status";
$main_table_nm = 'fin_lcasgn';
$main_table_stat_nm = 'aprv_status';
$main_table_stg_nm = 'current_stage';
$tblid = 'id';
$getfield = "remark";

/* Execute Query */
$result = mysqli_query($con, $query);
if (!$result) {
    die("Query Error: " . mysqli_error($con));
}

/* mPDF */
$mpdf = new mPDF('c', 'A4-L', 9, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
$mpdf->SetHTMLHeader('<h2 align="center">'.$headType.'</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;

ob_start();
?>

<style>
table { border-collapse: collapse; width:100%; font-size:10px; }
th, td { border:1px solid #000; padding:6px; text-align:center; }
th { background:#dcecf2; }
</style>

<table>
<thead>
<tr>
<th>Sl</th>
<th>LC Name</th>
<th>Organisation</th>
<th>Loan Type</th>
<th>Bank Name</th>
<th>A/C No</th>
<th>Supplier</th>
<th>Loan Sanction Name</th>
<th>Request Amount</th>
<th>Created Date</th>
<th>Created By</th>
<th>Status</th>
<th>Status Details</th>
<th>Approval Details</th>
</tr>
</thead>
<tbody>

<?php
$i = 1;
$today_date = date('Y-m-d');

if (mysqli_num_rows($result) > 0) {

    while ($fetch = mysqli_fetch_object($result)) {

        $stat = $fetch->aprv_status;
        $stage_no = $fetch->current_stage;
        $refid = $fetch->id;
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $orgn_id = $fetch->orgid;
        $request_amount = $fetch->totalinvcamnt;

        $create_dt = date(getdateformat($con), strtotime($fetch->created_on));
        $rate = number_format($request_amount, 2);

        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
        $where = "$fieldname='$refid' ORDER BY $tblid DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);

        $approvers = getapprover(
            $con, $menuid, $stage_no, $stat, '', '', $deptid,
            $request_amount, $empid, $table, $fieldname,
            $refid, $refcolmn, $stage_nm, $getfield_id,
            $orgn_id, $group_id_nm, $group_id
        );

        $approverArr = explode(',', $approvers);
        if (!in_array($sessionid, $approverArr) && $pageName == 'pen38') {
            continue;
        }

        /* Status Style */
        if ($stat == 1) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
            $badge = '#4ee1043d'; $font = '#419f0f';
        } elseif ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con,$menuid,$stage_no,$stat,'','',$deptid,$request_amount,$empid,
                    $table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stage_nm,$orgn_id,
                    $group_id_nm,$group_id,$main_table_nm,$main_table_stat_nm,$main_table_stg_nm);
            $badge = '#fbb10f3d'; $font = '#cf8e09';
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
            $badge = '#e7e7ff'; $font = '#696cff';
        }

        /* Bank */
        if ($fetch->fin_inst_type == 'Bank') {
            $bnk = mysqli_fetch_object(mysqli_query($con,"SELECT bankname FROM fin_bankname WHERE id=".$fetch->bank_nbfc_id));
            $institutename = $bnk->bankname ?? '';
        } else {
            $nbfc = mysqli_fetch_object(mysqli_query($con,"SELECT nbfcname FROM fin_nbfc WHERE id=".$fetch->bank_nbfc_id));
            $institutename = $nbfc->nbfcname ?? '';
        }

        /* Account */
        
        if ($fetch->account_no != '') {
            $account_no = $fetch->account_no;
        } else {
            $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE orgid='" . $fetch->orgid . "' AND id='" . $fetch->fin_bankacc_id . "' AND `status`='1' ORDER BY `accnm` ASC");
            $getbnk_acc = mysqli_fetch_object($bank_account);
            $account_name = $getbnk_acc->accnm;
            $account_no = $getbnk_acc->accntnum . "(" . $account_name . ")";
        }

        $show = ($fetch->do_exp >= $today_date)
            ? "<br><b style='color:blue'>(Live Loan Limit)</b>"
            : "<br><b style='color:red'>(Expired Loan Limit)</b>";

        $parallel = getapprovalremark($con,$menuid,$table,$refid,$stage_no,$fieldname,$stagenocol,$statuscol,$request_amount);

        echo "<tr>
        <td>$i</td>
        <td>{$fetch->lcnum}</td>
        <td>{$fetch->organisation}</td>
        <td>{$fetch->limits_type}</td>
        <td>$institutename</td>
        <td>$account_no</td>
        <td>".ucwords(strtolower($fetch->supplier_name))."</td>
        <td>{$fetch->sanc_id_name} $show</td>
        <td>Rs $rate</td>
        <td>$create_dt</td>
        <td>{$fetch->fullname}</td>
        <td><span style='background:$badge;color:$font;padding:4px;'>$status</span></td>
        <td>$data</td>
        <td><font color='red'>$parallel</font></td>
        </tr>";

        $i++;
    }

} else {
    echo "<tr><td colspan='14' style='color:red;font-weight:bold'>No data found</td></tr>";
}
?>

</tbody>
</table>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output($pageName.'.pdf', 'D');
exit;
?>
