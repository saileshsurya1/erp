<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/vendor/autoload.php");; // update path if your Composer autoload sits elsewhere

if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

$scope     = isset($_REQUEST['scope']) ? $_REQUEST['scope'] : 'all';
$ttype     = isset($_REQUEST['tab_t']) ? $_REQUEST['tab_t'] : '';
$from_date = isset($_REQUEST['from_date']) ? $_REQUEST['from_date'] : '';
$to_date   = isset($_REQUEST['to_date']) ? $_REQUEST['to_date'] : '';
$org       = isset($_REQUEST['org']) ? $_REQUEST['org'] : '';
$lcrno     = isset($_REQUEST['lcrno']) ? $_REQUEST['lcrno'] : '';
$suplr_nm  = isset($_REQUEST['suplr_nm']) ? $_REQUEST['suplr_nm'] : '';
$prj_id    = isset($_REQUEST['prj_id']) ? $_REQUEST['prj_id'] : '';
$amount    = isset($_REQUEST['amount']) ? $_REQUEST['amount'] : '';
$cdays     = isset($_REQUEST['cdays']) ? $_REQUEST['cdays'] : '';
$search    = isset($_REQUEST['search']) ? $_REQUEST['search'] : '';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'c',
    'format' => 'A4',
    'default_font_size' => 7,
    'default_font' => 'Arial',
    'margin_left' => 15,
    'margin_right' => 15,
    'margin_top' => 16,
    'margin_bottom' => 16,
    'margin_header' => 9,
    'margin_footer' => 9,
    'orientation' => 'L' // landscape - this table has more columns than the LC Discounting one
]);
$title = ($scope == 'my') ? 'My LC Request List' : 'All LC Request List';
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 align="center">' . $title . '</h2>
    </div>');
$mpdf->setFooter('{PAGENO}');

/* ---------- Base query (same joins as all_lcreqlist.php / lcreqlist.php) ---------- */

$query = "SELECT x.*, y.organisation,
        CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name,
        a.pname, sp.spname, c.fullname
    FROM fin_lcr x
    LEFT JOIN prj_organisation y ON x.org = y.id
    LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier'
    LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor'
    LEFT JOIN prj_project a ON x.pr_id = a.id
    LEFT JOIN prj_subproject sp ON x.spr_id = sp.id
    LEFT JOIN mstr_emp c ON x.enter_by = c.id
    WHERE x.`status`='1' ";

if ($scope == 'my') {
    $query .= " AND x.created_by = '" . mysqli_real_escape_string($con, $sessionid) . "' ";
}

if ($ttype == 'pending_list') {
    $query .= " AND (x.`aprv_status` = '0' OR x.`aprv_status` = '2') ";
} elseif ($ttype == 'recheck_list') {
    $query .= " AND x.aprv_status = 3 ";
} elseif ($ttype == 'aprv_list') {
    $query .= " AND x.aprv_status = 2 ";
} elseif ($ttype == 'hold_list') {
    $query .= " AND x.aprv_status = 4 ";
} elseif ($ttype == 'reject_list') {
    $query .= " AND x.aprv_status = 6 ";
}

if ($from_date != '' && $to_date != '') {
    $query .= " AND CAST(x.`esd` AS DATE) >= '" . mysqli_real_escape_string($con, $from_date) . "' AND CAST(x.`eed` AS DATE) <= '" . mysqli_real_escape_string($con, $to_date) . "'";
} elseif ($from_date != '') {
    $query .= " AND x.`esd` LIKE '%" . mysqli_real_escape_string($con, $from_date) . "%'";
} elseif ($to_date != '') {
    $query .= " AND x.`eed` LIKE '%" . mysqli_real_escape_string($con, $to_date) . "%'";
}
if ($org != '') {
    $query .= " AND x.`org` = '" . mysqli_real_escape_string($con, $org) . "'";
}
if ($lcrno != '') {
    $query .= " AND x.`lcrno` = '" . mysqli_real_escape_string($con, $lcrno) . "'";
}
if ($suplr_nm != '') {
    $query .= " AND x.`party` = '" . mysqli_real_escape_string($con, $suplr_nm) . "'";
}
if ($prj_id != '') {
    $query .= " AND x.`pr_id` = '" . mysqli_real_escape_string($con, $prj_id) . "'";
}
if ($subproj_id != '') {
    $query .= " AND x.`spr_id` = '" . mysqli_real_escape_string($con, $subproj_id) . "'";
}
if ($cdays != '') {
    $query .= " AND x.`cday` = '" . mysqli_real_escape_string($con, $cdays) . "'";
}
if ($amount != '') {
    $query .= " AND x.`amntt` = '" . mysqli_real_escape_string($con, $amount) . "'";
}
if ($search != '') {
    $s = mysqli_real_escape_string($con, $search);
    $query .= " AND (x.`esd` LIKE '%$s%' OR x.`eed` LIKE '%$s%' OR y.`organisation` LIKE '%$s%'
                OR a.`pname` LIKE '%$s%' OR s.`supplier_name` LIKE '%$s%' OR c.`fullname` LIKE '%$s%'
                OR x.`amntt` LIKE '%$s%' OR x.`cday` LIKE '%$s%')";
}

$query .= " ORDER BY x.`id` DESC";

$result = mysqli_query($con, $query);
if (!$result) {
    die('SQL Error: ' . mysqli_error($con));
}

/* ---------- Approver / status setup (same tables/columns as LCRequestList.php) ---------- */

$url = "finance/LC_Processing/LC_Request/pending_lcreqlist.php"; // update if your registered menu URL differs
$menuid = getMenuById($con, $url);

$table          = "fin_lcr_req_aprv";
$fieldname      = "lc_rq_id";
$refcolmn       = "check_status";
$stage_nm       = "aprvr_stg";
$getfield_id    = "aprvr_id";
$group_id_nm    = "group_id";
$stagenocol     = "aprvr_stg";
$statuscol      = "check_status";
$getfield       = "remark";
$main_table_nm  = 'fin_lcr';
$main_table_stat_nm = 'aprv_status';
$main_table_stg_nm  = 'stage_no';
$tblid          = 'id';

$rows_out = [];

while ($fetch = mysqli_fetch_object($result)) {
    $stat       = $fetch->aprv_status;
    $stage_no   = $fetch->stage_no;
    $refid      = $fetch->id;
    $empid      = $fetch->created_by;
    $deptid     = getdeptid($con, $empid);
    $project_id = $fetch->pr_id;
    $subproj_id = $fetch->spr_id;
    $orgn_id    = $fetch->org;
    $request_amount = $fetch->amntt;

    $lcr_datefomat = getdateformat($con);
    $lcr_dt = date($lcr_datefomat, strtotime($fetch->created_on));
    $rate   = number_format($fetch->amntt, 2);

    $organ = "Organisation Not Available";
    if ($orgn_id != '') {
        $orgn_sql = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = " . intval($orgn_id));
        $fetch_orgn = mysqli_fetch_object($orgn_sql);
        if ($fetch_orgn) $organ = $fetch_orgn->organisation;
    }

    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
    $where  = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
    $hist_status = getDbResult($con, $statuscol, $table, $where);
    $group_id    = getDbResult($con, $group_id_nm, $table, $where);

    if ($stat == 1 || $stat == 6 || $stat == 4 || $stat == 3) {
        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
    } else {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
    }

    $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol, $request_amount);

    $allpo = [];
    $alljo = [];
    if ($fetch->purpose == "Supplier") {
        $lc_po_details = mysqli_query($con, "SELECT y.po_no AS ponoorginal FROM fin_lcr_po_dtls AS x LEFT JOIN prj_po_order AS y ON x.po_no = y.id WHERE x.status = '1' AND x.lcr_id = '{$fetch->id}'");
        while ($fetchd = mysqli_fetch_object($lc_po_details)) {
            $allpo[] = $fetchd->ponoorginal;
        }
        $allpono = implode(",", $allpo);
    } elseif ($fetch->purpose == "Vendor") {
        $lc_jo_details = mysqli_query($con, "SELECT y.jon AS jobnorginal FROM fin_lcr_po_dtls AS x LEFT JOIN prj_joborder_req AS y ON x.po_no = y.id WHERE x.status = '1' AND x.lcr_id = '{$fetch->id}'");
        while ($fetchd = mysqli_fetch_object($lc_jo_details)) {
            $alljo[] = $fetchd->jobnorginal;
        }
        $allpono = implode(",", $alljo);
    } else {
        $allpono = '';
    }

    $include_row = true;
    if ($ttype == 'pending_list') {
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
        $approver_values = explode(',', $employeeid);
        $include_row = in_array($sessionid, $approver_values);
    }

    if (!$include_row) {
        continue;
    }

    $rows_out[] = [
        'lcrno'          => $fetch->lcrno,
        'date'           => $lcr_dt,
        'organisation'   => $organ,
        'project'        => $fetch->pname,
        'subproject'     => $fetch->spname,
        'purpose'        => $fetch->purpose,
        'po_jo_no'       => $allpono,
        'party_name'     => $fetch->party_name,
        'amount'         => 'Rs ' . $rate,
        'cday'           => $fetch->cday . ' Days',
        'created_by'     => $fetch->fullname,
        'status'         => strip_tags($status),
        'status_details' => strip_tags($data),
        'stage_remark'   => strip_tags($parallel_stageremark),
    ];
}
?>
<div id="page_print">
    <div id="print_body">
        <table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; font-family: Arial; width:100%;">
            <thead>
                <tr>
                    <th class="text-center">SL.No</th>
                    <th class="text-center">LCR No.</th>
                    <th class="text-center">Date</th>
                    <th class="text-center">Organisation</th>
                    <th class="text-center">Project</th>
                    <th class="text-center">Sub Project</th>
                    <th class="text-center">Purpose</th>
                    <th class="text-center">Po/Jo Number</th>
                    <th class="text-center">Party Name</th>
                    <th class="text-center">Amount</th>
                    <th class="text-center">Credit Days</th>
                    <th class="text-center">Created By</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Status Details</th>
                    <th class="text-center">Stage Remark</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (count($rows_out) > 0) {
                    $sl = 0;
                    foreach ($rows_out as $r) {
                        $sl++;
                        echo '<tr>';
                        echo '<td>' . $sl . '</td>';
                        echo '<td>' . $r['lcrno'] . '</td>';
                        echo '<td>' . $r['date'] . '</td>';
                        echo '<td>' . $r['organisation'] . '</td>';
                        echo '<td>' . $r['project'] . '</td>';
                        echo '<td>' . $r['subproject'] . '</td>';
                        echo '<td>' . $r['purpose'] . '</td>';
                        echo '<td>' . $r['po_jo_no'] . '</td>';
                        echo '<td>' . $r['party_name'] . '</td>';
                        echo '<td>' . $r['amount'] . '</td>';
                        echo '<td>' . $r['cday'] . '</td>';
                        echo '<td>' . $r['created_by'] . '</td>';
                        echo '<td>' . $r['status'] . '</td>';
                        echo '<td>' . $r['status_details'] . '</td>';
                        echo '<td>' . $r['stage_remark'] . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="14" style="color:red;"><center>Record Not Found</center></td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content = ob_get_contents();
ob_end_clean();

$customCss = '
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
    .table td, .table th {
        font-size: 10px;
    }
';

$mpdf->WriteHTML($customCss, 1);
$mpdf->WriteHTML($content, 2);
$mpdf->Output('LC_Request_List.pdf', 'D');
