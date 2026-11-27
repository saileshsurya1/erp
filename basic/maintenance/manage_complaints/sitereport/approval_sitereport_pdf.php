<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/mpdf.php");

while (ob_get_level()) {
    ob_end_clean();
}

$mpdf = new mPDF('c', 'A4-L', '7', 'Arial', 5, 5, 15, 10, 5, 5, 'L');
$mpdf->SetHTMLHeader('
    <div style="text-align:center; font-weight:600;">
        <h2 align="center">Site Report Approval List</h2>
    </div>
');
$mpdf->setFooter('{PAGENO}');

$sessionid = $_SESSION['ERP_SESS_ID'];

// ── Filter parameters ────────────────────────────────────────────────────────
$menuid              = isset($_REQUEST['menuid'])             ? $_REQUEST['menuid']             : '';
// ✅ FIX: was 'org_id', list page sends 'orgid'
$org_id              = isset($_REQUEST['orgid'])              ? $_REQUEST['orgid']              : '';
$prj_id              = isset($_REQUEST['p_id'])               ? $_REQUEST['p_id']               : '';
$subprj_id           = isset($_REQUEST['sub_id'])             ? $_REQUEST['sub_id']             : '';
// ✅ FIX: ticket_num was missing
$ticket_num          = isset($_REQUEST['ticket_num'])         ? $_REQUEST['ticket_num']         : '';
// ✅ NEW: report_id_search and reported_by_search
$report_id_search    = isset($_REQUEST['report_id_search'])   ? trim($_REQUEST['report_id_search'])   : '';
$reported_by_search  = isset($_REQUEST['reported_by_search']) ? trim($_REQUEST['reported_by_search']) : '';
$created_id          = isset($_REQUEST['created_id'])         ? $_REQUEST['created_id']         : '';
$from_dt             = isset($_REQUEST['from_dt'])            ? $_REQUEST['from_dt']            : '';
$to_dt               = isset($_REQUEST['to_dt'])              ? $_REQUEST['to_dt']              : '';
$sts                 = isset($_REQUEST['sts'])                ? $_REQUEST['sts']                : '';
$searchall           = isset($_REQUEST['searchall']) && $_REQUEST['searchall'] != 'undefined'
                       ? trim($_REQUEST['searchall']) : '';
$tab_listdata        = isset($_REQUEST['tab_listdata'])       ? $_REQUEST['tab_listdata']       : '';

// ── Table / history config ───────────────────────────────────────────────────
$table              = "main_sitereports_history";
$fieldname          = "sitereport_id";
$refcolmn           = "status";
$stage_nm           = "apvl_stage";
$getfield_id        = "approve_by";
$group_id_nm        = "group_id";
$stagenocol         = "apvl_stage";
$statuscol          = "status";
$main_table_nm      = 'main_sitereports';
$main_table_stat_nm = 'apprv_status';
$main_table_stg_nm  = 'apprv_stage';
$tblid              = 'id';
$getfield           = "remark";

// ── WHERE conditions ─────────────────────────────────────────────────────────
$wherecon  = "";
$wherecon1 = "";

if ($org_id != "" && $org_id != "null") {
    $wherecon .= " AND m.orgid = '$org_id'";
}
if ($prj_id != "" && $prj_id != "null") {
    $wherecon .= " AND m.costcent = '$prj_id' ";
}
if ($subprj_id != "" && $subprj_id != "null") {
    $wherecon .= " AND m.sub_proj = '$subprj_id' ";
}
// ✅ FIX: ticket_num filter now applied
if ($ticket_num != "" && $ticket_num != "null") {
    $wherecon .= " AND m.ticket_number = '$ticket_num' ";
}
// ✅ NEW: Report ID text search
if ($report_id_search != '') {
    $wherecon .= " AND m.unique_id LIKE '%" . mysqli_real_escape_string($con, $report_id_search) . "%' ";
}
// ✅ NEW: Reported By name search
if ($reported_by_search != '') {
    $esc = mysqli_real_escape_string($con, $reported_by_search);
    $wherecon .= " AND (m.empfname LIKE '%$esc%' OR e.fullname LIKE '%$esc%') ";
}
if ($created_id != "") {
    $wherecon .= " AND m.empid = '$created_id' ";
}
if ($sts != '') {
    if ($sts == '0') {
        $wherecon .= " AND m.apprv_status IN ('0','2') ";
    } else {
        $wherecon .= " AND m.apprv_status = '$sts' ";
    }
}
if ($from_dt != '' && $to_dt != '') {
    $fdt = date('Y-m-d', strtotime($from_dt));
    $tdt = date('Y-m-d', strtotime($to_dt));
    $wherecon .= " AND DATE(m.created_on) BETWEEN '$fdt' AND '$tdt' ";
}
if ($searchall != '') {
    $possible_formats = ['d/m/Y','d-m-Y','Y-m-d','Y/m/d'];
    $is_date = false;
    foreach ($possible_formats as $format) {
        $date = DateTime::createFromFormat($format, $searchall);
        if ($date !== false) {
            $searchall1 = $date->format('Y-m-d');
            $wherecon .= " AND DATE(m.created_on) = '$searchall1' ";
            $is_date = true;
            break;
        }
    }
    if (!$is_date) {
        $wherecon .= " AND (
            a.organisation  LIKE '%$searchall%' OR
            p.pname         LIKE '%$searchall%' OR
            sp.spname       LIKE '%$searchall%' OR
            e.fullname      LIKE '%$searchall%' OR
            m.ticket_number LIKE '%$searchall%' OR
            m.unique_id     LIKE '%$searchall%'
        )";
    }
}

// Tab-specific stage conditions
if ($tab_listdata == "recheck_tab") {
    $wherecon1 .= " AND m.apprv_status = '3' AND h.approve_by = '$sessionid' ";
} elseif ($tab_listdata == "hold_tab") {
    $wherecon1 .= " AND m.apprv_status = '4' AND h.approve_by = '$sessionid' ";
} else {
    if ($menuid != '') {
        $sql = "SELECT s.id, m.is_parallel, m.stage_no, m.min_amt, m.max_amt
                FROM module_approval_matrix s
                RIGHT JOIN module_approval_matrix_details m ON s.id = m.parent_id
                INNER JOIN module_approval_employee_details d ON d.parent_id = m.id
                WHERE s.menu_id = '$menuid' AND d.emp_id = '$sessionid'";
        $res           = mysqli_query($con, $sql);
        $stage_details = mysqli_fetch_object($res);

        if ($stage_details) {
            $stage_no  = $stage_details->stage_no;
            $prllel_id = $stage_details->is_parallel;
            $min_amnt  = $stage_details->min_amt;
            $max_amnt  = $stage_details->max_amt;
            $totalstage = getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);

            if ($stage_no == 0) {
                if ($prllel_id == '1') {
                    $sv = $totalstage - 1;
                    $wherecon1 .= " AND m.apprv_status IN ('0','2') AND (m.apprv_stage = '$sv' OR m.apprv_stage < '$sv') ";
                } else {
                    $wherecon1 .= " AND m.apprv_status IN ('0','2') ";
                }
            } else {
                if ($prllel_id == '1') {
                    $sv  = $stage_no - 1;
                    $sv2 = $totalstage - 1;
                    $wherecon1 .= " AND m.apprv_status IN ('0','2') AND (m.apprv_stage = '$sv' OR m.apprv_stage = '$sv2') ";
                } else {
                    $wherecon1 .= " AND m.apprv_status IN ('0','2') ";
                }
            }
        } else {
            $wherecon1 .= " AND m.apprv_status IN ('0','2') ";
        }
    } else {
        $wherecon1 .= " AND m.apprv_status IN ('0','2') ";
    }
}

// ── Main query ───────────────────────────────────────────────────────────────
$sql_main = "SELECT
                m.*,
                p.pname,
                sp.spname,
                s.sname    AS complaint_status_name,
                e.fullname AS reporter_name,
                st.sname   AS state_name,
                f.distname,
                g.blockname,
                gp.gpname,
                v.villagename,
                k.cname,
                l.inventory_name,
                a.organisation
             FROM main_sitereports m
             LEFT JOIN main_complaints   ac ON m.ticket_number    = ac.ticket_number
             LEFT JOIN prj_project       p  ON m.costcent         = p.id
             LEFT JOIN prj_subproject    sp ON m.sub_proj         = sp.id
             LEFT JOIN mstr_status       s  ON m.complaint_status = s.id
             LEFT JOIN mstr_emp          e  ON m.empid            = e.id
             LEFT JOIN prj_state         st ON m.sid              = st.id
             LEFT JOIN prj_district      f  ON m.did              = f.id
             LEFT JOIN prj_block         g  ON m.bid              = g.id
             LEFT JOIN prj_gpanchayat    gp ON m.gpid             = gp.id
             LEFT JOIN prj_village       v  ON m.vid              = v.id
             LEFT JOIN main_complain_mstr k  ON ac.cid            = k.id
             LEFT JOIN prj_inventory     l  ON m.dmgmatloc        = l.id
             LEFT JOIN prj_organisation  a  ON m.orgid            = a.id
             LEFT JOIN main_sitereports_history h ON m.id         = h.sitereport_id
             WHERE m.status = '1'
               AND m.complaint_status = '5'
               $wherecon $wherecon1
             GROUP BY m.id
             ORDER BY m.id DESC";

ob_start();
?>
<div id="page_print">
<div class="full_page">
<table border="1" cellpadding="4" cellspacing="0"
       style="border-collapse:collapse;font-family:Arial;width:100%;font-size:7px;">
    <thead>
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
            <th>Gram Panchayat</th>
            <th>Village</th>
            <th>Report Date</th>
            <th>Journey Start</th>
            <th>Reached Site At</th>
            <th>Completion Time</th>
            <th>Distance (Km)</th>
            <th>Labour Exp (Rs)</th>
            <th>Fuel Exp (Rs)</th>
            <th>Other Exp (Rs)</th>
            <th>Status</th>
            <th>Status With</th>
            <th>Stage Remark</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = mysqli_query($con, $sql_main);
        if (!$result) { die('SQL Error: ' . mysqli_error($con)); }

        $i = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_object($result)) {
                $main_id        = $row->id;
                $prj_id_val     = $row->costcent;
                $subprj_id_val  = $row->sub_proj;
                $approve_status = $row->apprv_status;
                $apprv_stage    = $row->apprv_stage;
                $created_by     = $row->empid;
                $orgn_id        = 0;
                $request_amount = '';
                $deptid         = getdeptid($con, $created_by);

                $where    = "$fieldname = '$main_id' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $table, $where);

                if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
                    $approver_array = [$sessionid];
                } else {
                    $employeeid     = getapprover($con, $menuid, $apprv_stage, $approve_status, $prj_id_val, $subprj_id_val, $deptid, $request_amount, $created_by, $table, $fieldname, $main_id, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
                    $approver_array = explode(',', $employeeid);
                }

                if (!in_array($sessionid, $approver_array)) continue;

                if ($approve_status == '0' || $approve_status == '2') {
                    $data = payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $prj_id_val, $subprj_id_val, $deptid, $request_amount, $created_by, $table, $fieldname, $getfield_id, $statuscol, $tblid, $main_id, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                } else {
                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                }

                $status = getstatus($con, $table, $fieldname, $main_id, $getfield, $refcolmn);
                if (!$status || $status == '') {
                    $map = ['0'=>'Request Raised','1'=>'Approved','2'=>'Pending','3'=>'Recheck','4'=>'Hold','6'=>'Rejected'];
                    $status = isset($map[$approve_status]) ? $map[$approve_status] : 'Unknown';
                }

                $stageremark  = getapprovalremark($con, $menuid, $table, $main_id, $apprv_stage, $fieldname, $stagenocol, $statuscol, $request_amount);
                $data_clean   = strip_tags($data)        ?: '-';
                $remark_clean = strip_tags($stageremark) ?: '-';
        ?>
            <tr>
                <td style="text-align:center;"><?php echo $i; ?></td>
                <td style="text-align:center;"><?php echo htmlspecialchars($row->unique_id); ?></td>
                <td style="text-align:center;"><?php echo htmlspecialchars($row->ticket_number); ?></td>
                <td><?php echo htmlspecialchars($row->organisation    ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->pname           ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->spname          ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->reporter_name   ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->cname           ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->state_name      ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->distname        ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->blockname       ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->gpname          ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->villagename     ?: '-'); ?></td>
                <td style="text-align:center;"><?php echo date('d-m-Y H:i:s', strtotime($row->created_on)); ?></td>
                <td><?php echo htmlspecialchars($row->geotime         ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->sitereachtime   ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->comptime        ?: '-'); ?></td>
                <td style="text-align:center;"><?php echo htmlspecialchars($row->discvr  ?: '0'); ?></td>
                <td style="text-align:right;"><?php echo htmlspecialchars($row->lbrexp   ?: '0'); ?></td>
                <td style="text-align:right;"><?php echo htmlspecialchars($row->fuelexp  ?: '0'); ?></td>
                <td style="text-align:right;"><?php echo htmlspecialchars($row->otherexp ?: '0'); ?></td>
                <td><?php echo htmlspecialchars($status); ?></td>
                <td><?php echo htmlspecialchars($data_clean); ?></td>
                <td><?php echo htmlspecialchars($remark_clean); ?></td>
            </tr>
        <?php
                $i++;
            }
        }
        if ($i == 1) {
            echo '<tr><td colspan="24" style="text-align:center;">No Record Found</td></tr>';
        }
        ?>
    </tbody>
</table>
</div>
</div>
<?php
$html = ob_get_contents();
ob_end_clean();

$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

$stylesheet = '
<style>
    table { border-collapse: collapse; width: 100%; font-size: 7px; }
    th, td { border: 1px solid #000; padding: 3px 4px; text-align: left; vertical-align: middle; }
    th { background-color: #bce8f1; font-weight: bold; text-align: center; }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);

$filename = 'SiteReport_Approval_List_' . date('Y-m-d_H-i-s') . '.pdf';
$mpdf->Output($filename, 'D');
exit();
?><?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/mpdf.php");

// Clear any previous output
while (ob_get_level()) {
    ob_end_clean();
}

// Landscape A4, small margins to fit wide table
$mpdf = new mPDF('c', 'A4-L', '7', 'Arial', 5, 5, 15, 10, 5, 5, 'L');
$mpdf->SetHTMLHeader('
    <div style="text-align:center; font-weight:600;">
        <h2 align="center">Site Report Approval List</h2>
    </div>
');
$mpdf->setFooter('{PAGENO}');

$sessionid = $_SESSION['ERP_SESS_ID'];

// ── Filter parameters ────────────────────────────────────────────────────────
$menuid     = isset($_REQUEST['menuid'])     ? $_REQUEST['menuid']     : '';
$org_id     = isset($_REQUEST['org_id'])       ? $_REQUEST['org_id']       : '';
$prj_id     = isset($_REQUEST['p_id'])       ? $_REQUEST['p_id']       : '';
$subprj_id  = isset($_REQUEST['sub_id'])     ? $_REQUEST['sub_id']     : '';
$created_id = isset($_REQUEST['created_id']) ? $_REQUEST['created_id'] : '';
$from_dt    = isset($_REQUEST['from_dt'])    ? $_REQUEST['from_dt']    : '';
$to_dt      = isset($_REQUEST['to_dt'])      ? $_REQUEST['to_dt']      : '';
$sts        = isset($_REQUEST['sts'])        ? $_REQUEST['sts']        : '';
$searchall  = isset($_REQUEST['searchall']) && $_REQUEST['searchall'] != 'undefined'
              ? trim($_REQUEST['searchall']) : '';
$tab_listdata = isset($_REQUEST['tab_listdata']) ? $_REQUEST['tab_listdata'] : '';

// ── Table / history config (mirrors approval view page) ──────────────────────
$table             = "main_sitereports_history";
$fieldname         = "sitereport_id";
$refcolmn          = "status";
$stage_nm          = "apvl_stage";
$getfield_id       = "approve_by";
$group_id_nm       = "group_id";
$stagenocol        = "apvl_stage";
$statuscol         = "status";
$main_table_nm     = 'main_sitereports';
$main_table_stat_nm = 'apprv_status';
$main_table_stg_nm  = 'apprv_stage';
$tblid             = 'id';
$getfield          = "remark";

// ── Build WHERE conditions ───────────────────────────────────────────────────
$wherecon  = "";
$wherecon1 = "";
if ($org_id != "" && $org_id != "null") {
            $wherecon .= " AND m.orgid = '$org_id'";
        }
if ($prj_id != "" && $prj_id != "null") {
    $wherecon .= " AND m.costcent = '$prj_id' ";
}
if ($subprj_id != "" && $subprj_id != "null") {
    $wherecon .= " AND m.sub_proj = '$subprj_id' ";
}
if ($created_id != "") {
    $wherecon .= " AND m.empid = '$created_id' ";
}
if ($sts != '') {
    if ($sts == '0') {
        $wherecon .= " AND m.apprv_status IN ('0','2') ";
    } else {
        $wherecon .= " AND m.apprv_status = '$sts' ";
    }
}
if ($from_dt != '' && $to_dt != '') {
    $fdt = date('Y-m-d', strtotime($from_dt));
    $tdt = date('Y-m-d', strtotime($to_dt));
    $wherecon .= " AND DATE(m.created_on) BETWEEN '$fdt' AND '$tdt' ";
}
if ($searchall != '') {
    $possible_formats = ['d/m/Y','d-m-Y','Y-m-d','Y/m/d'];
    $is_date = false;
    foreach ($possible_formats as $format) {
        $date = DateTime::createFromFormat($format, $searchall);
        if ($date !== false) {
            $searchall1 = $date->format('Y-m-d');
            $wherecon .= " AND DATE(m.created_on) = '$searchall1' ";
            $is_date = true;
            break;
        }
    }
    if (!$is_date) {
        $wherecon .= " AND (
            a.organisation   LIKE '%$searchall%' OR
            p.pname    LIKE '%$searchall%' OR
            sp.spname  LIKE '%$searchall%' OR
            e.fullname LIKE '%$searchall%' OR
            m.ticket_number LIKE '%$searchall%' OR
            m.unique_id     LIKE '%$searchall%'
        )";
    }
}

// Tab-specific stage conditions
if ($tab_listdata == "recheck_tab") {
    $wherecon1 .= " AND m.apprv_status = '3' AND h.approve_by = '$sessionid' ";
} elseif ($tab_listdata == "hold_tab") {
    $wherecon1 .= " AND m.apprv_status = '4' AND h.approve_by = '$sessionid' ";
} else {
    if ($menuid != '') {
        $sql = "SELECT s.id, m.is_parallel, m.stage_no, m.min_amt, m.max_amt
                FROM module_approval_matrix s
                RIGHT JOIN module_approval_matrix_details m ON s.id = m.parent_id
                INNER JOIN module_approval_employee_details d ON d.parent_id = m.id
                WHERE s.menu_id = '$menuid' AND d.emp_id = '$sessionid'";
        $res           = mysqli_query($con, $sql);
        $stage_details = mysqli_fetch_object($res);

        if ($stage_details) {
            $stage_no  = $stage_details->stage_no;
            $prllel_id = $stage_details->is_parallel;
            $min_amnt  = $stage_details->min_amt;
            $max_amnt  = $stage_details->max_amt;
            $totalstage = getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);

            if ($stage_no == 0) {
                if ($prllel_id == '1') {
                    $sv = $totalstage - 1;
                    $wherecon1 .= " AND m.apprv_status IN ('0','2') AND (m.apprv_stage = '$sv' OR m.apprv_stage < '$sv') ";
                } else {
                    $wherecon1 .= " AND m.apprv_status IN ('0','2') ";
                }
            } else {
                if ($prllel_id == '1') {
                    $sv  = $stage_no - 1;
                    $sv2 = $totalstage - 1;
                    $wherecon1 .= " AND m.apprv_status IN ('0','2') AND (m.apprv_stage = '$sv' OR m.apprv_stage = '$sv2') ";
                } else {
                    $wherecon1 .= " AND m.apprv_status IN ('0','2') ";
                }
            }
        } else {
            $wherecon1 .= " AND m.apprv_status IN ('0','2') ";
        }
    } else {
        $wherecon1 .= " AND m.apprv_status IN ('0','2') ";
    }
}

// ── Main query ───────────────────────────────────────────────────────────────
$sql_main = "SELECT
                m.*,
                p.pname,
                sp.spname,
                s.sname   AS complaint_status_name,
                e.fullname AS reporter_name,
                st.sname  AS state_name,
                f.distname,
                g.blockname,
                gp.gpname,
                v.villagename,
                k.cname,
                l.inventory_name,a.organisation
             FROM main_sitereports m
             LEFT JOIN main_complaints   ac ON m.ticket_number    = ac.ticket_number
             LEFT JOIN prj_project       p  ON m.costcent         = p.id
             LEFT JOIN prj_subproject    sp ON m.sub_proj         = sp.id
             LEFT JOIN mstr_status       s  ON m.complaint_status = s.id
             LEFT JOIN mstr_emp          e  ON m.empid            = e.id
             LEFT JOIN prj_state         st ON m.sid              = st.id
             LEFT JOIN prj_district      f  ON m.did              = f.id
             LEFT JOIN prj_block         g  ON m.bid              = g.id
             LEFT JOIN prj_gpanchayat    gp ON m.gpid             = gp.id
             LEFT JOIN prj_village       v  ON m.vid              = v.id
             LEFT JOIN main_complain_mstr k  ON ac.cid            = k.id
             LEFT JOIN prj_inventory     l  ON m.dmgmatloc        = l.id
             LEFT JOIN prj_organisation a ON m.orgid = a.id
             LEFT JOIN main_sitereports_history h ON m.id = h.sitereport_id
             WHERE m.status = '1' $wherecon $wherecon1
             GROUP BY m.id
             ORDER BY m.id DESC";

// ── Build HTML ───────────────────────────────────────────────────────────────
ob_start();
?>
<div id="page_print">
<div class="full_page">
<table border="1" cellpadding="4" cellspacing="0"
       style="border-collapse:collapse;font-family:Arial;width:100%;font-size:7px;">
    <thead>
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
            <th>Gram Panchayat</th>
            <th>Village</th>
            <th>Report Date</th>
            <th>Journey Start</th>
            <th>Reached Site At</th>
            <th>Completion Time</th>
            <th>Distance (Km)</th>
            <th>Labour Exp (Rs)</th>
            <th>Fuel Exp (Rs)</th>
            <th>Other Exp (Rs)</th>
            <th>Status</th>
            <th>Status With</th>
            <th>Stage Remark</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = mysqli_query($con, $sql_main);
        if (!$result) { die('SQL Error: ' . mysqli_error($con)); }

        $i = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_object($result)) {
                $main_id        = $row->id;
                $prj_id_val     = $row->costcent;
                $subprj_id_val  = $row->sub_proj;
                $approve_status = $row->apprv_status;
                $apprv_stage    = $row->apprv_stage;
                $created_by     = $row->empid;
                $orgn_id        = 0;  // sitereports don't use orgnn_id
                $request_amount = '';
                $deptid         = getdeptid($con, $created_by);

                // Get latest group_id from history
                $where    = "$fieldname = '$main_id' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $table, $where);

                // Skip approver check for recheck/hold tabs
                if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
                    $approver_array = [$sessionid];
                } else {
                    $employeeid     = getapprover($con, $menuid, $apprv_stage, $approve_status, $prj_id_val, $subprj_id_val, $deptid, $request_amount, $created_by, $table, $fieldname, $main_id, $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
                    $approver_array = explode(',', $employeeid);
                }

                if (!in_array($sessionid, $approver_array)) continue;

                // Status With
                if ($approve_status == '0' || $approve_status == '2') {
                    $data = payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $prj_id_val, $subprj_id_val, $deptid, $request_amount, $created_by, $table, $fieldname, $getfield_id, $statuscol, $tblid, $main_id, $stage_nm, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                } else {
                    $data = statuswithother($con, $table, $fieldname, $main_id, $approve_status, $getfield_id, $refcolmn);
                }

                // Status text
                $status = getstatus($con, $table, $fieldname, $main_id, $getfield, $refcolmn);
                if (!$status || $status == '') {
                    $map = ['0'=>'Request Raised','1'=>'Approved','2'=>'Pending','3'=>'Recheck','4'=>'Hold','6'=>'Rejected'];
                    $status = isset($map[$approve_status]) ? $map[$approve_status] : 'Unknown';
                }

                // Stage remark
                $stageremark = getapprovalremark($con, $menuid, $table, $main_id, $apprv_stage, $fieldname, $stagenocol, $statuscol, $request_amount);

                $data_clean   = strip_tags($data)        ?: '-';
                $remark_clean = strip_tags($stageremark) ?: '-';
        ?>
            <tr>
                <td style="text-align:center;"><?php echo $i; ?></td>
                <td style="text-align:center;"><?php echo htmlspecialchars($row->unique_id); ?></td>
                <td style="text-align:center;"><?php echo htmlspecialchars($row->ticket_number); ?></td>
                <td><?php echo htmlspecialchars($row->organisation    ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->pname    ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->spname   ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->reporter_name ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->cname    ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->state_name  ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->distname    ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->blockname   ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->gpname      ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->villagename ?: '-'); ?></td>
                <td style="text-align:center;"><?php echo date('d-m-Y H:i:s', strtotime($row->created_on)); ?></td>
                <td><?php echo htmlspecialchars($row->geotime       ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->sitereachtime ?: '-'); ?></td>
                <td><?php echo htmlspecialchars($row->comptime      ?: '-'); ?></td>
                <td style="text-align:center;"><?php echo htmlspecialchars($row->discvr ?: '0'); ?></td>
                <td style="text-align:right;"><?php echo htmlspecialchars($row->lbrexp   ?: '0'); ?></td>
                <td style="text-align:right;"><?php echo htmlspecialchars($row->fuelexp  ?: '0'); ?></td>
                <td style="text-align:right;"><?php echo htmlspecialchars($row->otherexp ?: '0'); ?></td>
                <td><?php echo htmlspecialchars($status); ?></td>
                <td><?php echo htmlspecialchars($data_clean); ?></td>
                <td><?php echo htmlspecialchars($remark_clean); ?></td>
            </tr>
        <?php
                $i++;
            }
        }
        if ($i == 1) {
            echo '<tr><td colspan="23" style="text-align:center;">No Record Found</td></tr>';
        }
        ?>
    </tbody>
</table>
</div>
</div>
<?php
$html = ob_get_contents();
ob_end_clean();

$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

$stylesheet = '
<style>
    table { border-collapse: collapse; width: 100%; font-size: 7px; }
    th, td { border: 1px solid #000; padding: 3px 4px; text-align: left; vertical-align: middle; }
    th { background-color: #bce8f1; font-weight: bold; text-align: center; }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);

$filename = 'SiteReport_Approval_List_' . date('Y-m-d_H-i-s') . '.pdf';
$mpdf->Output($filename, 'D');

echo '<script>setTimeout(function(){ window.close(); }, 500);</script>';
exit();
?>