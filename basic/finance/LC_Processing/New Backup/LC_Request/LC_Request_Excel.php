<?php
header("Cache-Control: no-cache, must-revalidate");
header('Content-Type: text/csv');
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
$filename = "LC_Request_List_" . time() . ".xls";
header("Content-Disposition: attachment; filename=$filename");
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header("Expires: 0");

require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

$scope         = isset($_REQUEST['scope']) ? $_REQUEST['scope'] : 'all'; // 'all' | 'my'
$ttype         = isset($_REQUEST['tab_t']) ? $_REQUEST['tab_t'] : '';
$from_date     = isset($_REQUEST['from_date']) ? $_REQUEST['from_date'] : '';
$to_date       = isset($_REQUEST['to_date']) ? $_REQUEST['to_date'] : '';
$org           = isset($_REQUEST['org']) ? $_REQUEST['org'] : '';
$lcrno         = isset($_REQUEST['lcrno']) ? $_REQUEST['lcrno'] : '';
$suplr_nm      = isset($_REQUEST['suplr_nm']) ? $_REQUEST['suplr_nm'] : '';
$prj_id        = isset($_REQUEST['prj_id']) ? $_REQUEST['prj_id'] : '';
$subproj_id    = isset($_REQUEST['subproj_id']) ? $_REQUEST['subproj_id'] : '';
$amount        = isset($_REQUEST['amount']) ? $_REQUEST['amount'] : '';
$cdays         = isset($_REQUEST['cdays']) ? $_REQUEST['cdays'] : '';
$search        = isset($_REQUEST['search']) ? $_REQUEST['search'] : '';
$download_type = isset($_REQUEST['download_type']) ? $_REQUEST['download_type'] : 99;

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

/* ---------- Tab filter (same as the listing pages) ---------- */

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

/* ---------- Search/filter panel (same fields as the JS filter block) ---------- */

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

    // Approval type (matches "Action" column header text pattern, but reference-only for export)
    $approval_type = ($fetch->purpose == 'Supplier' || $fetch->purpose == 'Vendor') ? $fetch->purpose : '';

    // PO / JO numbers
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

    // Only apply approver-based filtering for the pending tab, same as LCRequestList.php
    $include_row = true;
    if ($ttype == 'pending_list') {
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
        $approver_values = explode(',', $employeeid);
        $include_row = in_array($sessionid, $approver_values);
    }

    if (!$include_row) {
        continue;
    }

    $row = [
        'lcrno'          => $fetch->lcrno,
        'date'           => $lcr_dt,
        'organisation'   => $organ,
        'project'        => $fetch->pname,
        'subproject'        => $fetch->spname,
        'purpose'        => $fetch->purpose,
        'po_jo_no'       => $allpono,
        'party_name'     => $fetch->party_name,
        'amount'         => 'Rs ' . $rate,
        'cday'           => $fetch->cday . ' Days',
        'created_by'     => $fetch->fullname,
        'status'         => strip_tags($status),
        'status_details' => strip_tags($data),
        'approval_type'  => $approval_type,
        'stage_remark'   => strip_tags($parallel_stageremark),
    ];

    if ($download_type == 999) {
        $row['lcr_id']      = $fetch->id;
        $row['org_id']      = $fetch->org;
        $row['prj_id']      = $fetch->pr_id;
        $row['subproj_id']  = $fetch->sp_id;
        $row['party_id']    = $fetch->party;
        $row['stage_no']    = $fetch->stage_no;
        $row['aprv_status'] = $fetch->aprv_status;
        $row['created_on']  = $fetch->created_on;
    }

    $rows_out[] = $row;
}
?>
<table border="1">
    <thead>
        <tr>
            <td colspan="<?php echo ($download_type == 999) ? 21 : 14; ?>">
                <h2 style="text-align:center;">LC Request List<?php echo ($scope == 'my') ? ' - My Requests' : ' - All Requests'; ?></h2>
            </td>
        </tr>
        <tr>
            <th>Sl. No.</th>
            <th>LCR No.</th>
            <th>Date</th>
            <th>Organisation</th>
            <th>Project</th>
            <th>Sub Project</th>
            <th>Purpose</th>
            <th>Po/Jo Number</th>
            <th>Party Name</th>
            <th>Amount</th>
            <th>Credit Days</th>
            <th>Created By</th>
            <th>Status</th>
            <th>Status Details</th>
            <th>Approval Type</th>
            <?php if ($download_type == 999) { ?>
                <th>Stage Remark</th>
                <th>LCR ID</th>
                <th>Org ID</th>
                <th>Project ID</th>
                <th>Party ID</th>
                <th>Stage No</th>
                <th>Approval Status Code</th>
                <th>Created On (raw)</th>
            <?php } ?>
        </tr>
    </thead>
    <tbody>
        <?php if (count($rows_out) > 0) {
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
                echo '<td>' . $r['approval_type'] . '</td>';
                if ($download_type == 999) {
                    echo '<td>' . $r['stage_remark'] . '</td>';
                    echo '<td>' . $r['lcr_id'] . '</td>';
                    echo '<td>' . $r['org_id'] . '</td>';
                    echo '<td>' . $r['subproj_id'] . '</td>';
                    echo '<td>' . $r['party_id'] . '</td>';
                    echo '<td>' . $r['stage_no'] . '</td>';
                    echo '<td>' . $r['aprv_status'] . '</td>';
                    echo '<td>' . $r['created_on'] . '</td>';
                }
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="' . (($download_type == 999) ? 21 : 14) . '" style="color:red;text-align:center;">Record Not Found</td></tr>';
        }
        ?>
    </tbody>
</table>