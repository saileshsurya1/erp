<?php
// NOTE: No whitespace before opening tag — required for headers to work correctly.
header("Cache-Control: no-cache, must-revalidate");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
$filename = "Site_Report_List_All_" . time() . ".xls";
header("Content-Disposition: attachment; filename=$filename");
header("Expires: 0");

require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

// FIX: Use $_REQUEST throughout — download is a GET request (window.location.href).
// $_POST was always empty, causing the "all excel opens in tab with no download" problem.
$sessionid    = $_SESSION['ERP_SESS_ID'];
$menuid       = isset($_REQUEST['menuid'])       ? $_REQUEST['menuid']       : '';
$org_id       = isset($_REQUEST['orgid'])        ? $_REQUEST['orgid']        : '';
$prj_id       = isset($_REQUEST['p_id'])         ? $_REQUEST['p_id']         : '';
$subprj_id    = isset($_REQUEST['sub_id'])       ? $_REQUEST['sub_id']       : '';
$ticket_num   = isset($_REQUEST['ticket_num'])   ? $_REQUEST['ticket_num']   : '';
$report_id    = isset($_REQUEST['report_id'])    ? $_REQUEST['report_id']    : '';   // NEW
$reported_by  = isset($_REQUEST['reported_by'])  ? $_REQUEST['reported_by']  : '';   // NEW
$comp_status  = isset($_REQUEST['comp_status'])  ? $_REQUEST['comp_status']  : '';
$from_dt      = isset($_REQUEST['from_dt'])      ? $_REQUEST['from_dt']      : '';
$to_dt        = isset($_REQUEST['to_dt'])        ? $_REQUEST['to_dt']        : '';
$sts          = isset($_REQUEST['sts'])          ? $_REQUEST['sts']          : '';
$searchall    = isset($_REQUEST['searchall'])    ? trim($_REQUEST['searchall']) : '';
$tab_listdata = isset($_REQUEST['tab_listdata']) ? $_REQUEST['tab_listdata'] : '';

$wherecon  = "";
$wherecon2 = "";

// ── Filters ──────────────────────────────────────────────────────────────────
if ($org_id != "" && $org_id != "null") {
    $wherecon .= " AND x.orgid = '$org_id'";
}
if ($prj_id != "" && $prj_id != "null") {
    $wherecon .= " AND x.costcent = '$prj_id'";
}
if ($subprj_id != "" && $subprj_id != "null") {
    $wherecon .= " AND x.sub_proj = '$subprj_id'";
}
if ($ticket_num != "" && $ticket_num != "null") {
    $wherecon .= " AND x.ticket_number = '$ticket_num'";
}
// NEW: Report ID filter
if ($report_id != "" && $report_id != "null") {
    $wherecon .= " AND x.unique_id = '" . mysqli_real_escape_string($con, $report_id) . "'";
}
// NEW: Reported By filter
if ($reported_by != "" && $reported_by != "null") {
    $wherecon .= " AND x.empid = '" . mysqli_real_escape_string($con, $reported_by) . "'";
}
if ($comp_status != "" && $comp_status != "null") {
    $wherecon .= " AND x.complaint_status = '$comp_status'";
}

// Approval filter
if ($sts != '') {
    if ($sts == '0') {
        $wherecon .= " AND x.apprv_status IN ('0','2')";
    } else {
        $wherecon .= " AND x.apprv_status = '$sts'";
    }
}

// Date filter
if ($from_dt != '' && $to_dt != '') {
    $fdt = date('Y-m-d', strtotime($from_dt));
    $tdt = date('Y-m-d', strtotime($to_dt));
    $wherecon .= " AND DATE(x.created_on) BETWEEN '$fdt' AND '$tdt'";
}

// Search
if ($searchall != '') {
    $possible_formats = array('d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d');
    $is_date = false;
    foreach ($possible_formats as $format) {
        $date = DateTime::createFromFormat($format, $searchall);
        if ($date !== false) {
            $searchall1 = $date->format('Y-m-d');
            $wherecon  .= " AND DATE(x.created_on) = '$searchall1'";
            $is_date    = true;
            break;
        }
    }
    if (!$is_date) {
        $searchall_esc = mysqli_real_escape_string($con, $searchall);
        $wherecon .= " AND (
            x.ticket_number LIKE '%$searchall_esc%' OR
            x.unique_id     LIKE '%$searchall_esc%' OR
            x.empfname      LIKE '%$searchall_esc%'
        )";
    }
}

// Tab filter
if ($tab_listdata == "approval_tab") {
    $wherecon2 = " AND x.apprv_status = '1' AND x.empid = '$sessionid'";
} else if ($tab_listdata == "pending_tab") {
    $wherecon2 = " AND x.apprv_status IN ('0','2') AND x.empid = '$sessionid'";
} else if ($tab_listdata == "recheck_tab") {
    $wherecon2 = " AND x.apprv_status = '3' AND x.empid = '$sessionid'";
} else if ($tab_listdata == "reject_tab") {
    $wherecon2 = " AND x.apprv_status = '6' AND x.empid = '$sessionid'";
} else if ($tab_listdata == "hold_tab") {
    $wherecon2 = " AND x.apprv_status = '4' AND x.empid = '$sessionid'";
} else {
    $wherecon2 = "AND x.empid = '$sessionid'";
}

// ── Main Query — FIX: complaint_status='5' added to match list/AJAX query ────
$sql = "SELECT
            x.*,
            y.pname,
            z.spname,
            s.sname AS complaint_status_name,
            st.sname AS state_name,
            f.distname,
            g.blockname,
            gp.gpname,
            v.villagename,
            k.cname,
            a.organisation
        FROM main_sitereports x
        LEFT JOIN prj_project      y  ON x.costcent        = y.id
        LEFT JOIN prj_subproject   z  ON x.sub_proj        = z.id
        LEFT JOIN mstr_status      s  ON x.complaint_status= s.id
        LEFT JOIN prj_state        st ON x.sid             = st.id
        LEFT JOIN prj_district     f  ON x.did             = f.id
        LEFT JOIN prj_block        g  ON x.bid             = g.id
        LEFT JOIN prj_gpanchayat   gp ON x.gpid            = gp.id
        LEFT JOIN prj_village      v  ON x.vid             = v.id
        LEFT JOIN prj_organisation a  ON x.orgid           = a.id
        LEFT JOIN main_complaints  ac ON x.ticket_number   = ac.ticket_number
        LEFT JOIN main_complain_mstr k ON ac.cid           = k.id
        WHERE x.status = '1' AND x.complaint_status = '5'
        $wherecon
        $wherecon2
        ORDER BY x.id DESC";

$result = mysqli_query($con, $sql);
if (!$result) {
    die('SQL Error: ' . mysqli_error($con));
}
?>
<table border="1">
<thead>
<tr>
<td colspan="25"><center><b>Site Report List (Full Data)</b></center></td>
</tr>
<tr>
<th>Sl.No</th>
<th>Report ID</th>
<th>Ticket No</th>
<th>Organisation</th>
<th>Project</th>
<th>Sub Project</th>
<th>Reported By</th>
<th>Complaint Type</th>
<th>State</th>
<th>District</th>
<th>Block</th>
<th>GP</th>
<th>Village</th>
<th>Habitat</th>
<th>Report Date</th>
<th>Journey Start From</th>
<th>Journey Start</th>
<th>Journey End At</th>
<th>Reached Site</th>
<th>Completion Time</th>
<th>Distance</th>
<th>Labour Exp</th>
<th>Fuel Exp</th>
<th>Other Exp</th>
<th>Complaint Status</th>
<th>Approval Status</th>
<th>Status With</th>
<th>Remark</th>
</tr>
</thead>
<tbody>
<?php
$i = 1;
if (mysqli_num_rows($result) > 0) {
    while ($fetchp = mysqli_fetch_object($result)) {

        $main_id        = $fetchp->id;
        $created_by     = $fetchp->empid;
        $approve_status = $fetchp->apprv_status;
        $apprv_stage    = $fetchp->apprv_stage;
        $deptid         = getdeptid($con, $created_by);
        $orgn_id        = 0;
        $request_amount = '';

        $group_id = getDbResult($con, "group_id", "main_sitereports_history",
            "sitereport_id='$main_id' ORDER BY id DESC LIMIT 1");

        if ($approve_status == '0' || $approve_status == '2') {
            $data = payliststatuswith(
                $con, $menuid, $apprv_stage, $approve_status,
                $fetchp->costcent, $fetchp->sub_proj,
                $deptid, $request_amount, $created_by,
                "main_sitereports_history", "sitereport_id",
                "approve_by", "status", "id", $main_id,
                "apvl_stage", $orgn_id, "group_id", $group_id,
                "main_sitereports", "apprv_status", "apprv_stage"
            );
        } else {
            $data = statuswithother(
                $con, "main_sitereports_history", "sitereport_id",
                $main_id, $approve_status, "approve_by", "status"
            );
        }

        $stat = getstatus(
            $con, "main_sitereports_history", "sitereport_id",
            $main_id, "remark", "status"
        );
        if (!$stat) {
            $map = array('0'=>'Request Raised','1'=>'Approved','2'=>'Pending','3'=>'Recheck','4'=>'Hold','6'=>'Rejected');
            $stat = isset($map[$approve_status]) ? $map[$approve_status] : 'Unknown';
        }

        $remark = getapprovalremark(
            $con, $menuid, "main_sitereports_history",
            $main_id, $apprv_stage, "sitereport_id",
            "apvl_stage", "status", $request_amount
        );
?>
<tr>
<td><?php echo $i; ?></td>
<td><?php echo $fetchp->unique_id; ?></td>
<td><?php echo $fetchp->ticket_number; ?></td>
<td><?php echo $fetchp->organisation ? $fetchp->organisation : '-'; ?></td>
<td><?php echo $fetchp->pname    ? $fetchp->pname    : '-'; ?></td>
<td><?php echo $fetchp->spname   ? $fetchp->spname   : '-'; ?></td>
<td><?php echo $fetchp->empfname; ?></td>
<td><?php echo $fetchp->cname    ? $fetchp->cname    : '-'; ?></td>
<td><?php echo $fetchp->state_name  ? $fetchp->state_name  : '-'; ?></td>
<td><?php echo $fetchp->distname    ? $fetchp->distname    : '-'; ?></td>
<td><?php echo $fetchp->blockname   ? $fetchp->blockname   : '-'; ?></td>
<td><?php echo $fetchp->gpname      ? $fetchp->gpname      : '-'; ?></td>
<td><?php echo $fetchp->villagename ? $fetchp->villagename : '-'; ?></td>
<td><?php echo $fetchp->hid ? $fetchp->hid : '-'; ?></td>
<td><?php echo date('d-m-Y H:i:s', strtotime($fetchp->created_on)); ?></td>
<td><?php echo $fetchp->geoloc ? $fetchp->geoloc : '-'; ?></td>
<td><?php echo $fetchp->geotime       ? date('d-m-Y H:i:s', strtotime($fetchp->geotime))       : '-'; ?></td>
<td><?php echo $fetchp->lstloc ? $fetchp->lstloc : '-'; ?></td>
<td><?php echo $fetchp->sitereachtime ? date('d-m-Y H:i:s', strtotime($fetchp->sitereachtime)) : '-'; ?></td>
<td><?php echo $fetchp->comptime      ? date('d-m-Y H:i:s', strtotime($fetchp->comptime))      : '-'; ?></td>
<td><?php echo $fetchp->discvr        ? $fetchp->discvr        : '0'; ?></td>
<td><?php echo $fetchp->lbrexp        ? $fetchp->lbrexp        : '0'; ?></td>
<td><?php echo $fetchp->fuelexp       ? $fetchp->fuelexp       : '0'; ?></td>
<td><?php echo $fetchp->otherexp      ? $fetchp->otherexp      : '0'; ?></td>
<td><?php echo $fetchp->complaint_status_name; ?></td>
<td><?php echo strip_tags($stat); ?></td>
<td><?php echo strip_tags($data); ?></td>
<td><?php echo strip_tags($remark); ?></td>
</tr>
<?php
        $i++;
    }
} else {
    echo '<tr><td colspan="25"><center>No Record Found</center></td></tr>';
}
?>
</tbody>
</table>