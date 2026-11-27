<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/vendor/autoload.php');

if (session_id() == '') {
    session_start();
}

function getMenuByIdLocal($con, $menuurl)
{
    $getmenuid = mysqli_query($con, "SELECT `id` FROM `master_menu` WHERE menu_link LIKE '" . $menuurl . "'");
    $getmenid = mysqli_fetch_object($getmenuid);
    return $getmenid ? $getmenid->id : 0;
}

function getdateformatLocal($con)
{
    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE `code`= 'df'");
    $getdate = mysqli_fetch_assoc($getdateformatdetails);
    return $getdate ? $getdate['value'] : 'd-m-Y';
}

function getdeptidLocal($con, $employeeid)
{
    $deptdetails = mysqli_query($con, "SELECT x.department_id as department_id, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND y.id='" . $employeeid . "' UNION (SELECT x.department_id as department_id, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='" . $employeeid . "')");
    $deptcount = mysqli_num_rows($deptdetails);

    if ($deptcount > 0) {
        $deptcountdetails = mysqli_fetch_object($deptdetails);
        return $deptcountdetails->department_id;
    }

    return 0;
}

function escLocal($con, $value)
{
    return mysqli_real_escape_string($con, (string)$value);
}

$tabid = isset($_GET['id']) ? $_GET['id'] : '10';
$sesid = isset($_GET['sesid']) && $_GET['sesid'] !== '' ? $_GET['sesid'] : $_SESSION['ERP_SESS_ID'];
$date1 = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$date2 = isset($_GET['to_date']) ? $_GET['to_date'] : '';
$dd_no = isset($_GET['dd_no']) ? $_GET['dd_no'] : '';
$accnt_no = isset($_GET['account_no']) ? $_GET['account_no'] : '';
$emp_name = isset($_GET['emp_name']) ? $_GET['emp_name'] : '';
$bank_nm = isset($_GET['bank_nm']) ? $_GET['bank_nm'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$organisation = isset($_GET['organisation']) ? $_GET['organisation'] : '';
$altbsurch = isset($_GET['altbsurch']) ? $_GET['altbsurch'] : '';

$sesid = escLocal($con, $sesid);
$dd_no = escLocal($con, $dd_no);
$accnt_no = escLocal($con, $accnt_no);
$emp_name = escLocal($con, $emp_name);
$bank_nm = escLocal($con, $bank_nm);
$status = escLocal($con, $status);
$organisation = escLocal($con, $organisation);
$altbsurch = escLocal($con, $altbsurch);

$dates = '';
if ($date1 != '' && $date2 != '') {
    $date1 = date('Y-m-d', strtotime($date1));
    $date2 = date('Y-m-d', strtotime($date2));
    $dates .= " AND DATE(d.`dd_date`) BETWEEN '" . escLocal($con, $date1) . "' AND '" . escLocal($con, $date2) . "' ";
} elseif ($date1 != '') {
    $date1 = date('Y-m-d', strtotime($date1));
    $dates .= " AND DATE(d.`dd_date`) >= '" . escLocal($con, $date1) . "' ";
} elseif ($date2 != '') {
    $date2 = date('Y-m-d', strtotime($date2));
    $dates .= " AND DATE(d.`dd_date`) <= '" . escLocal($con, $date2) . "' ";
}

$statusFilter = '';
if ($status != '') {
    if ($status == '0') {
        $statusFilter = " AND (d.`status` = '0' OR d.`status` = '2') ";
    } else {
        $statusFilter = " AND d.`status` = '" . $status . "' ";
    }
}

$search = " AND d.`dd_no` LIKE '%" . $dd_no . "%' AND d.`dd_accntno` LIKE '%" . $accnt_no . "%' AND d.`created_by` LIKE '%" . $emp_name . "%' AND d.`dd_banknm` LIKE '%" . $bank_nm . "%' AND d.`orgns_dd` LIKE '%" . $organisation . "%' " . $statusFilter;
$search2 = " AND (d.`dd_no` LIKE '%" . $altbsurch . "%' OR d.`dd_accntno` LIKE '%" . $altbsurch . "%' OR d.`dd_banknm` LIKE '%" . $altbsurch . "%' OR d.`ddexpr_date` LIKE '%" . $altbsurch . "%' OR d.`dd_date` LIKE '%" . $altbsurch . "%' OR d.`dd_amt` LIKE '%" . $altbsurch . "%' OR d.`benfry_dd` LIKE '%" . $altbsurch . "%' OR d.`pbranch_dd` LIKE '%" . $altbsurch . "%' OR p.`organisation` LIKE '%" . $altbsurch . "%' OR m.`fullname` LIKE '%" . $altbsurch . "%') ";

$baseSelect = "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no`, m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname FROM fin_ddtls as d INNER JOIN mstr_emp as m on d.created_by = m.id INNER JOIN prj_organisation as p on d.orgns_dd = p.id ";

if ($tabid == '10') {
    $query = $baseSelect . " WHERE d.`status`!='10' " . $dates . $search . $search2 . " ORDER BY d.id DESC";
} elseif ($tabid == '0') {
    $query = $baseSelect . " WHERE (d.status = '0' OR d.status = '2') " . $dates . $search . $search2 . " ORDER BY d.id DESC";
} elseif ($tabid == '1') {
    $query = $baseSelect . " WHERE d.status = '1' AND d.`created_by`='" . $sesid . "' " . $dates . $search . $search2 . " ORDER BY d.id DESC";
} elseif ($tabid == '6') {
    $query = $baseSelect . " WHERE d.status = '6' AND d.`created_by`='" . $sesid . "' " . $dates . $search . $search2 . " ORDER BY d.id DESC";
} elseif ($tabid == '3') {
    $query = $baseSelect . " WHERE d.status = '3' AND d.`created_by`='" . $sesid . "' " . $dates . $search . $search2 . " ORDER BY d.id DESC";
} elseif ($tabid == '4') {
    $query = $baseSelect . " WHERE d.status = '4' " . $dates . $search . $search2 . " ORDER BY d.id DESC";
} else {
    $query = $baseSelect . " WHERE d.`status`!='10' " . $dates . $search . $search2 . " ORDER BY d.id DESC";
}

$result = mysqli_query($con, $query);
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'c',
    'format' => 'A4-L',
    'default_font' => 'Arial',
    'margin_left' => 8,
    'margin_right' => 8,
    'margin_top' => 10,
    'margin_bottom' => 10,
    'margin_header' => 5,
    'margin_footer' => 5,
    'orientation' => 'L'
]);
$mpdf->SetFooter('{PAGENO}');
ob_start();
$dateFormat = getdateformatLocal($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<style type="text/css">
    body { font-family: Arial; font-size: 10px; }
    table { border-collapse: collapse; width: 100%; }
    table, td, th { border: 1px solid #cfcfcf; }
    th, td { padding: 6px; }
    thead th { background-color: #bce8f1; }
    .title-row th { font-size: 14px; text-align: center; }
    .text-center { text-align: center; }
</style>
<table>
    <thead>
        <tr class="title-row">
            <th colspan="13">DD PDF REPORT</th>
        </tr>
        <tr>
            <th>Sl.No.</th>
            <th>Organisation</th>
            <th>DD Number</th>
            <th>DD Date</th>
            <th>DD EXP Date</th>
            <th>DD Amount</th>
            <th>Beneficiary</th>
            <th>Payable Branch</th>
            <th>Bank Name</th>
            <th>Account Number</th>
            <th>Raised By</th>
            <th>Status</th>
            <th>Status Details</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        $printed = 0;
        if ($result && mysqli_num_rows($result) > 0) {
            $url = 'finance/security/alldd.php';
            $menuid = getMenuByIdLocal($con, $url);
            while ($fetch = mysqli_fetch_object($result)) {
                $stat = $fetch->status;
                $stage_no = $fetch->stage_no;
                $table = 'fin_dd_enquiry_msgs';
                $fieldname = 'dd_id';
                $refid = $fetch->id;
                $refcolmn = 'check_status';
                $dtlsapprovercol = 'created_by';
                $tblid = 'id';
                $empid = $fetch->created_by;
                $deptid = getdeptidLocal($con, $empid);
                $project_id = '';
                $subproj_id = '';
                $request_amount = $fetch->dd_amt;
                $statusText = 'Request Raised';
                $statusDetails = '';
                $approverValues = array();

                if ($stat == 0 || $stat == 2) {
                    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                    $approverValues = explode(',', $employeeid);
                    $statusText = getstatus($con, $table, $fieldname, $refid, 'remark', $refcolmn);
                    $statusDetails = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid);
                } elseif ($stat == 1) {
                    $statusText = 'Approved';
                    $statusDetails = statuswithother($con, 'fin_dd_enquiry_msgs', 'dd_id', $fetch->id, $stat, 'created_by', 'check_status');
                } elseif ($stat == 6) {
                    $statusText = 'Reject';
                    $statusDetails = statuswithother($con, 'fin_dd_enquiry_msgs', 'dd_id', $fetch->id, $stat, 'created_by', 'check_status');
                } elseif ($stat == 4) {
                    $statusText = 'Hold';
                    $statusDetails = statuswithother($con, 'fin_dd_enquiry_msgs', 'dd_id', $fetch->id, $stat, 'created_by', 'check_status');
                } elseif ($stat == 3) {
                    $statusText = 'Recheck';
                    $statusDetails = statuswithother($con, 'fin_dd_enquiry_msgs', 'dd_id', $fetch->id, $stat, 'created_by', 'check_status');
                }

                if ($tabid == '0' && !in_array($sesid, $approverValues)) {
                    continue;
                }

                $ddDate = $fetch->dd_date != '' ? date($dateFormat, strtotime($fetch->dd_date)) : '';
                $ddExpDate = $fetch->ddexpr_date != '' ? date($dateFormat, strtotime($fetch->ddexpr_date)) : '';
                ?>
                <tr>
                    <td class="text-center"><?php echo $i; ?></td>
                    <td><?php echo $fetch->pname; ?></td>
                    <td><?php echo $fetch->dd_no; ?></td>
                    <td class="text-center"><?php echo $ddDate; ?></td>
                    <td class="text-center"><?php echo $ddExpDate; ?></td>
                    <td class="text-center"><?php echo $fetch->dd_amt; ?></td>
                    <td><?php echo $fetch->benfry_dd; ?></td>
                    <td><?php echo $fetch->pbranch_dd; ?></td>
                    <td><?php echo $fetch->dd_banknm; ?></td>
                    <td><?php echo $fetch->dd_accntno; ?></td>
                    <td><?php echo $fetch->mname; ?></td>
                    <td class="text-center"><?php echo $statusText; ?></td>
                    <td><?php echo $statusDetails; ?></td>
                </tr>
                <?php
                $i++;
                $printed++;
            }
        }

        if ($printed == 0) {
            ?>
            <tr>
                <td colspan="13" class="text-center">NO RECORDS FOUND.</td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
<?php
$content = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($content);
$mpdf->Output('dd_download_pdf.pdf', 'D');
exit();
?>
