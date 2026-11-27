<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
include_once('../../../erp_reports/all_activity/function.php');
?>
<title>Site Report Approval View : Suryam Group</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

<style>
/* ── Cards & Layout ─────────────────────────────────────────── */
.view-card      { background:#fff; border:1px solid #e0e0e0; border-radius:5px;
                  padding:12px 16px; margin-bottom:10px; box-shadow:0 1px 3px rgba(0,0,0,.06); }
.section-title  { color:#900c09; font-weight:700; font-size:13px;
                  border-left:4px solid #900c09; padding:3px 0 3px 10px; margin:0 0 10px 0; }
.detail-row     { display:flex; flex-wrap:wrap; }
.detail-cell    { padding:4px 12px 4px 0; }
.detail-label   { font-weight:600; color:#555; font-size:11px; display:block; margin-bottom:1px; }
.detail-value   { font-size:13px; color:#222; word-break:break-word; }

/* ── Photo gallery ──────────────────────────────────────────── */
.photo-grid     { display:flex; flex-wrap:wrap; gap:10px; }
.photo-card     { text-align:center; }
.photo-card p   { font-size:10px; font-weight:600; color:#666; margin:3px 0 0 0; }
.photo-card a img,
.photo-card img { width:85px; height:64px; object-fit:cover;
                  border:2px solid #ddd; border-radius:4px;
                  transition:transform .15s,box-shadow .15s; cursor:pointer; }
.photo-card a:hover img { transform:scale(1.08); box-shadow:0 3px 10px rgba(0,0,0,.3); }

/* ── Tables ─────────────────────────────────────────────────── */
.tbl-compact th,
.tbl-compact td { font-size:12px; padding:5px 8px; vertical-align:middle; }
.tbl-compact thead th { background:#343a40; color:#fff; }

/* ── Status colours ─────────────────────────────────────────── */
.stat-raised   { color:orange;  font-weight:700; }
.stat-passed   { color:#0056b3; font-weight:700; }
.stat-approved { color:green;   font-weight:700; }
.stat-recheck  { color:purple;  font-weight:700; }
.stat-hold     { color:#cc0000; font-weight:700; }
.stat-rejected { color:#cc0000; font-weight:700; }
.stat-released { color:green;   font-weight:700; }
.stat-holdcls  { color:#888;    font-weight:700; }

/* ── Header icon buttons ──────────────────────────────────────── */
.hdr-btn-wrap   { position:absolute; right:15px; top:50%; transform:translateY(-50%);
                  display:flex; gap:5px; }
</style>

<?php
/* ══════════════════════════════════════════════════════════════
   HELPERS
   ══════════════════════════════════════════════════════════════ */
function fmt_datetime($raw) {
    if (empty(trim((string)$raw))) return '—';
    $ts = strtotime($raw);
    return ($ts === false) ? htmlspecialchars($raw) : date('d-m-Y H:i:s', $ts);
}

// AFTER
function status_label($code) {
    // Numeric codes stored in main_sitereports.apprv_status
    $num_map = [
        '0'  => 'Raised',
        '1'  => 'Passed',
        '2'  => 'Approved',
        '3'  => 'Recheck',
        '4'  => 'Hold',
        '6'  => 'Rejected',
        '95' => 'Released',
        '96' => 'Hold Closed',
    ];
    // Action-name strings stored in main_sitereports_history.status
    // (these come from approval_layout.name via the AJAX handler)
    $str_map = [
        'approve'  => 'Approved',
        'reject'   => 'Rejected',
        'hold'     => 'Hold',
        'recheck'  => 'Recheck',
        'release'  => 'Released',
        'pass'     => 'Passed',
        'raised'   => 'Raised',
    ];
    $key = strtolower(trim((string)$code));
    if (isset($num_map[$key]))            return $num_map[$key];
    if (isset($str_map[$key]))            return $str_map[$key];
    // Last resort: title-case the raw value so it at least reads cleanly
    return ucfirst($key) ?: 'Unknown';
}

function status_class($label) {
    $map = ['Raised'=>'stat-raised','Passed'=>'stat-passed','Approved'=>'stat-approved',
            'Recheck'=>'stat-recheck','Hold'=>'stat-hold','Rejected'=>'stat-rejected',
            'Released'=>'stat-released','Hold Closed'=>'stat-holdcls'];
    return isset($map[$label]) ? $map[$label] : '';
}

/* ══════════════════════════════════════════════════════════════
   FETCH DATA
   ══════════════════════════════════════════════════════════════ */
$id = $_GET['id'];

$menulink_url = 'maintenance/manage_complaints/sitereport/approval_sitereport.php';
$menuid       = getMenuById($con, $menulink_url);
$sessionid    = $_SESSION['ERP_SESS_ID'];

/* ── Main sitereport ─────────────────────────────────────────── */
$query = mysqli_query($con,
    "SELECT x.*, y.pname, z.spname, s.sname AS complaint_status_name,
            e.sname AS state_name, f.distname, g.blockname, h.gpname,
            i.villagename, k.cname, l.inventory_name
     FROM   main_sitereports x
     LEFT JOIN main_complaints   a ON x.ticket_number = a.ticket_number
     LEFT JOIN prj_project       y ON x.costcent      = y.id
     LEFT JOIN prj_subproject    z ON x.sub_proj      = z.id
     LEFT JOIN mstr_status       s ON x.complaint_status = s.id
     LEFT JOIN prj_state         e ON x.sid           = e.id
     LEFT JOIN prj_district      f ON x.did           = f.id
     LEFT JOIN prj_block         g ON x.bid           = g.id
     LEFT JOIN prj_gpanchayat    h ON x.gpid          = h.id
     LEFT JOIN prj_village       i ON x.vid           = i.id
     LEFT JOIN main_complain_mstr k ON a.cid          = k.id
     LEFT JOIN prj_inventory     l ON x.dmgmatloc     = l.id
     WHERE x.id = '$id'"
);
$fetchp = mysqli_fetch_object($query);

/* ── Habitat ─────────────────────────────────────────────────── */
$habitat_query = mysqli_query($con,
    "SELECT a.hid, j.habitatname FROM main_sitereports a
     LEFT JOIN prj_order_add j ON a.hid = j.id WHERE a.id = '$id'"
);
$fetch_habitat = mysqli_fetch_object($habitat_query);

/* ── Core variables ──────────────────────────────────────────── */
$prj_id            = $fetchp->costcent;
$subprj_id         = $fetchp->sub_proj;
$pname             = $fetchp->pname;
$spname            = $fetchp->spname;
$complaint_stat_nm = $fetchp->complaint_status_name;
$ticket_number     = $fetchp->ticket_number;
$empfname          = $fetchp->empfname;
$created_on        = fmt_datetime($fetchp->created_on);
$approve_status    = $fetchp->apprv_status;
$stage_no          = $fetchp->apprv_stage;
$created_by        = $fetchp->empid;
$wrkdtls           = $fetchp->wrkdtls;
$unique_id         = $fetchp->unique_id;
$ip_address        = $_SERVER['REMOTE_ADDR'];
$deptid            = getdeptid($con, $created_by);
$orgn_id           = 0;

$habitat_display = !empty($fetch_habitat->habitatname)
    ? htmlspecialchars($fetch_habitat->habitatname)
    : (!empty($fetchp->hid) ? htmlspecialchars($fetchp->hid) : 'N/A');

/* ── Problems ────────────────────────────────────────────────── */
$problems_arr = [];
$que_prob = mysqli_query($con,
    "SELECT * FROM main_problems WHERE unique_id='$unique_id' AND status='1'"
);
while ($r = mysqli_fetch_object($que_prob)) { $problems_arr[] = $r; }

/* ── Materials ───────────────────────────────────────────────── */
$materials_arr = [];
$que_mat = mysqli_query($con,
    "SELECT a.*, b.organisation, c.inventory_name, d.material_name
     FROM   main_materials_replaced a
     LEFT JOIN prj_organisation b ON a.organisation = b.id
     LEFT JOIN prj_inventory    c ON a.godown       = c.id
     LEFT JOIN prj_material     d ON a.materials    = d.id
     WHERE  a.status='1' AND a.unique_id='$unique_id'"
);
while ($r = mysqli_fetch_object($que_mat)) { $materials_arr[] = $r; }

/* ── Txn qty map ─────────────────────────────────────────────── */
$txn_map = [];
$que_txn = mysqli_query($con,
    "SELECT transac_material, transac_category, SUM(transac_issuedQty) AS total_qty
     FROM   prj_store_material_transaction_svp
     WHERE  transac_refNo = '$unique_id'
       AND  transac_category IN (
                'Material Used in Maintenance Complaint',
                'Material Damage in Maintenance Complaint',
                'Material Theft in Maintenance Complaint'
            )
     GROUP BY transac_material, transac_category"
);
if ($que_txn) {
    while ($r = mysqli_fetch_object($que_txn)) {
        $mid = $r->transac_material;
        if (!isset($txn_map[$mid])) $txn_map[$mid] = ['used'=>0,'damage'=>0,'theft'=>0];
        if ($r->transac_category === 'Material Used in Maintenance Complaint')
            $txn_map[$mid]['used']   = $r->total_qty;
        elseif ($r->transac_category === 'Material Damage in Maintenance Complaint')
            $txn_map[$mid]['damage'] = $r->total_qty;
        elseif ($r->transac_category === 'Material Theft in Maintenance Complaint')
            $txn_map[$mid]['theft']  = $r->total_qty;
    }
}

/* ── Approval Trail ──────────────────────────────────────────── */
$trail_arr = [];
$resultapp = mysqli_query($con,
    "SELECT x.*, m.fullname FROM main_sitereports_history x
     LEFT JOIN mstr_emp m ON x.approve_by = m.id
     WHERE x.sitereport_id='$id' ORDER BY x.id DESC"
);
while ($r = $resultapp->fetch_object()) { $trail_arr[] = $r; }

/* ── Other expense photos ────────────────────────────────────── */
$otherpics_arr = [];
$otherpics = mysqli_query($con,
    "SELECT othrpics FROM main_sitereports_otherpics
     WHERE ticket_number='$ticket_number' AND status='1'"
);
while ($p = mysqli_fetch_object($otherpics)) { $otherpics_arr[] = $p->othrpics; }

/* ══════════════════════════════════════════════════════════════
   APPROVAL SECTION SETUP
   — done here (before HTML output) so $approver, $group_id,
     $hold_approver_id are ready when the panel is rendered
   ══════════════════════════════════════════════════════════════ */
$histrytable       = "main_sitereports_history";
$history_fornid    = "sitereport_id";
$histry_apvlid     = "approve_by";
$histry_act_status = "status";
$stagenocol        = "apvl_stage";
$request_amount    = '';
$group_id_nm       = "group_id";

$where_grp = "$history_fornid = '$id' ORDER BY id DESC LIMIT 1";
$group_id  = getDbResult($con, $group_id_nm, $histrytable, $where_grp);

/* checkbutton() returns comma-separated approver session IDs, or empty string.
   FIX: explode('', '') gives [''] which makes in_array always false and
   hides the buttons even for valid approvers. We filter out blank entries. */
$approver_dtls = checkbutton(
    $con, $menuid, $stage_no, $approve_status,
    $prj_id, $subprj_id, $deptid, $request_amount,
    $histrytable, $history_fornid, $id,
    $histry_apvlid, $histry_act_status,
    $created_by, $stagenocol, $orgn_id,
    $group_id_nm, $group_id
);

// Build clean approver array — filter blank entries from explode
if (!empty(trim((string)$approver_dtls))) {
    $approver = array_filter(array_map('trim', explode(',', $approver_dtls)));
} else {
    $approver = [];
}

$appr_code = ($approve_status == 1) ? "post" : "during";

/* Who placed the current Hold — Release button is only shown to that person */
$hold_approver_id = null;
if ($approve_status == 4) {
    $hold_q = mysqli_query($con,
        "SELECT approve_by
         FROM   main_sitereports_history
         WHERE  sitereport_id = '$id'
           AND  status = '4'
         ORDER  BY approve_date DESC LIMIT 1"
    );
    if ($hold_q && $hold_q->num_rows > 0) {
        $hold_approver_id = mysqli_fetch_object($hold_q)->approve_by;
    }
}
?>

<div id="page-wrapper">
<section class="top-sec" id="pageContent">

<!-- ══════════════════════════════════════════════════════════════
     HEADER
     ══════════════════════════════════════════════════════════════ -->
<div class="row">
    <div class="col-lg-12">
        <h4 class="alert-success p-3 fw-bolder text-center" style="position:relative;">
            Site Report Approval View
            <span class="hdr-btn-wrap">
                <button onclick="downloadExcel()" class="btn btn-success btn-sm"
                        data-toggle="tooltip" data-placement="bottom" title="Download Excel">
                    <i class="fa fa-file-excel fa-lg"></i>
                </button>
                <button onclick="downloadPDF()" class="btn btn-danger btn-sm"
                        data-toggle="tooltip" data-placement="bottom" title="Download PDF">
                    <i class="fa fa-file-pdf fa-lg"></i>
                </button>
                <a href="#" onclick="javascript:location.href=document.referrer;return false;"
                   class="btn btn-light btn-sm"
                   data-toggle="tooltip" data-placement="bottom" title="Go Back">
                    <i class="fa-duotone fa-square-left fa-2xl"></i>
                </a>
            </span>
        </h4>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 1 – BASIC INFO
     ══════════════════════════════════════════════════════════════ -->
<div class="view-card">
    <p class="section-title">Site Report Details</p>
    <div class="detail-row">
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Report ID (Unique ID)</span>
            <span class="detail-value"><?php echo htmlspecialchars($unique_id); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Ticket Number</span>
            <span class="detail-value"><?php echo htmlspecialchars($ticket_number); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Reported By</span>
            <span class="detail-value"><?php echo htmlspecialchars($empfname); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Report Date</span>
            <span class="detail-value"><?php echo $created_on; ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Project Name</span>
            <span class="detail-value"><?php echo htmlspecialchars($pname); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Sub Project Name</span>
            <span class="detail-value"><?php echo htmlspecialchars($spname); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Complaint Type</span>
            <span class="detail-value"><?php echo htmlspecialchars($fetchp->cname); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Complaint Status</span>
            <span class="detail-value">
                <span class="label label-info"><?php echo htmlspecialchars($complaint_stat_nm); ?></span>
            </span>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 2 – LOCATION
     ══════════════════════════════════════════════════════════════ -->
<div class="view-card">
    <p class="section-title">Location Details</p>
    <div class="detail-row">
        <div class="detail-cell col-lg-2 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">State</span>
            <span class="detail-value"><?php echo htmlspecialchars($fetchp->state_name); ?></span>
        </div>
        <div class="detail-cell col-lg-2 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">District</span>
            <span class="detail-value"><?php echo htmlspecialchars($fetchp->distname); ?></span>
        </div>
        <div class="detail-cell col-lg-2 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Block</span>
            <span class="detail-value"><?php echo htmlspecialchars($fetchp->blockname); ?></span>
        </div>
        <div class="detail-cell col-lg-2 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Gram Panchayat</span>
            <span class="detail-value"><?php echo htmlspecialchars($fetchp->gpname); ?></span>
        </div>
        <div class="detail-cell col-lg-2 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Village</span>
            <span class="detail-value"><?php echo htmlspecialchars($fetchp->villagename); ?></span>
        </div>
        <div class="detail-cell col-lg-2 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Habitat</span>
            <span class="detail-value"><?php echo $habitat_display; ?></span>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 3 – WORK JOURNEY
     ══════════════════════════════════════════════════════════════ -->
<div class="view-card">
    <p class="section-title">Work Journey Details</p>
    <div class="detail-row">
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Journey Started From</span>
            <span class="detail-value"><?php echo htmlspecialchars($fetchp->geoloc); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Starting Date &amp; Time</span>
            <span class="detail-value"><?php echo fmt_datetime($fetchp->geotime); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Reached Site At</span>
            <span class="detail-value"><?php echo fmt_datetime($fetchp->sitereachtime); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Last Location</span>
            <span class="detail-value"><?php echo htmlspecialchars($fetchp->lstloc); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Closure / Completion Time</span>
            <span class="detail-value"><?php echo fmt_datetime($fetchp->comptime); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Distance Covered</span>
            <span class="detail-value"><?php echo htmlspecialchars($fetchp->discvr); ?> Kms</span>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 4 – EXPENSES
     ══════════════════════════════════════════════════════════════ -->
<div class="view-card">
    <p class="section-title">Expenses</p>
    <div class="detail-row">
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Labour Expenses</span>
            <span class="detail-value">&#8377; <?php echo htmlspecialchars($fetchp->lbrexp); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Fuel Expenses</span>
            <span class="detail-value">&#8377; <?php echo htmlspecialchars($fetchp->fuelexp); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Other Expenses</span>
            <span class="detail-value">&#8377; <?php echo htmlspecialchars($fetchp->otherexp); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Other Expense Details</span>
            <span class="detail-value"><?php echo htmlspecialchars($fetchp->otherexpdtls); ?></span>
        </div>
        <div class="detail-cell col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <span class="detail-label">Storage Location (Damaged Material)</span>
            <span class="detail-value">
                <?php echo !empty($fetchp->inventory_name) ? htmlspecialchars($fetchp->inventory_name) : 'N/A'; ?>
            </span>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 5 – WORK DETAILS
     ══════════════════════════════════════════════════════════════ -->
<div class="view-card">
    <p class="section-title">Work Details In Brief</p>
    <p style="font-size:13px;color:#333;margin:0;line-height:1.7;">
        <?php echo nl2br(htmlspecialchars($wrkdtls)); ?>
    </p>
</div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 6 – PROBLEMS & ACTIONS
     ══════════════════════════════════════════════════════════════ -->
<div class="view-card">
    <p class="section-title">Problems Faced &amp; Actions Taken</p>
    <div class="table-responsive">
        <table class="table table-bordered table-hover tbl-compact">
            <thead><tr>
                <th style="width:50px;">Sl.No</th>
                <th>Problem</th>
                <th>Action Taken</th>
            </tr></thead>
            <tbody>
            <?php if (count($problems_arr) > 0) {
                $slno = 1;
                foreach ($problems_arr as $res) { ?>
                    <tr>
                        <td class="text-center"><?php echo $slno++; ?></td>
                        <td><?php echo nl2br(htmlspecialchars($res->prblm)); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($res->actiontkn)); ?></td>
                    </tr>
                <?php }
            } else { ?>
                <tr><td colspan="3" class="text-center text-muted">No Problems Recorded</td></tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 7 – MATERIAL REPLACEMENT
     ══════════════════════════════════════════════════════════════ -->
<div class="view-card">
    <p class="section-title">Material Replacement Status</p>
    <div class="table-responsive">
        <table class="table table-bordered table-hover tbl-compact" id="materialTable">
            <thead><tr>
                <th style="width:45px;">Sl.No</th>
                <th>Organisation</th>
                <th>Godown</th>
                <th>Material Name</th>
                <th>Qty Used</th>
                <th>Qty Damaged</th>
                <th>Qty Theft</th>
                <th>LPP</th>
            </tr></thead>
            <tbody>
            <?php if (count($materials_arr) > 0) {
                $slno = 1;
                foreach ($materials_arr as $res) {
                    $mid        = $res->materials;
                    $qty_used   = isset($txn_map[$mid]['used'])   ? $txn_map[$mid]['used']   : (isset($res->matslno) ? $res->matslno : 0);
                    $qty_damage = isset($txn_map[$mid]['damage']) ? $txn_map[$mid]['damage'] : (isset($res->damage)  ? $res->damage  : 0);
                    $qty_theft  = isset($txn_map[$mid]['theft'])  ? $txn_map[$mid]['theft']  : (isset($res->theft)   ? $res->theft   : 0);
                    ?>
                    <tr
                        data-mat="<?php echo htmlspecialchars($res->material_name); ?>"
                        data-org="<?php echo htmlspecialchars($res->organisation); ?>"
                        data-gdwn="<?php echo htmlspecialchars($res->inventory_name); ?>"
                        data-used="<?php echo $qty_used; ?>"
                        data-dmg="<?php echo $qty_damage; ?>"
                        data-thft="<?php echo $qty_theft; ?>"
                        data-lpp="<?php echo htmlspecialchars($res->lpp); ?>">
                        <td class="text-center"><?php echo $slno++; ?></td>
                        <td><?php echo htmlspecialchars($res->organisation); ?></td>
                        <td><?php echo htmlspecialchars($res->inventory_name); ?></td>
                        <td><?php echo htmlspecialchars($res->material_name); ?></td>
                        <td><?php echo $qty_used; ?></td>
                        <td><?php echo $qty_damage; ?></td>
                        <td><?php echo $qty_theft; ?></td>
                        <td><?php echo htmlspecialchars($res->lpp); ?></td>
                    </tr>
                <?php }
            } else { ?>
                <tr><td colspan="8" class="text-center text-muted">No Materials Replaced</td></tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 8 – PHOTOS GALLERY
     ══════════════════════════════════════════════════════════════ -->
<div class="view-card">
    <p class="section-title">Photos Gallery</p>
    <div class="photo-grid">
    <?php
    $photos = [
        ['label'=>'Site Photo',        'folder'=>'sites',      'file'=>$fetchp->sitepic],
        ['label'=>'Before Repair',     'folder'=>'beforewrk',  'file'=>$fetchp->befrpic],
        ['label'=>'During Work',       'folder'=>'works',      'file'=>$fetchp->wrkpic],
        ['label'=>'After Repair',      'folder'=>'afterwrk',   'file'=>$fetchp->aftrpic],
        ['label'=>'Labour Photo',      'folder'=>'labourpics', 'file'=>$fetchp->lbrpic],
        ['label'=>'Fuel Expense Photo','folder'=>'fuelpics',   'file'=>$fetchp->fuelpic],
    ];
    foreach ($photos as $photo) {
        $src = '../../images/'.$photo['folder'].'/'.$photo['file']; ?>
        <div class="photo-card">
            <?php if (!empty($photo['file'])) { ?>
                <a href="<?php echo $src; ?>" data-lightbox="sitework"
                   data-title="<?php echo htmlspecialchars($photo['label']); ?>">
                    <img src="<?php echo $src; ?>" alt="<?php echo htmlspecialchars($photo['label']); ?>">
                </a>
            <?php } else { ?>
                <img src="../../images/image1.jpg" alt="No Photo">
            <?php } ?>
            <p><?php echo htmlspecialchars($photo['label']); ?></p>
        </div>
    <?php } ?>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 9 – OTHER EXPENSE PHOTOS
     ══════════════════════════════════════════════════════════════ -->
<?php if (count($otherpics_arr) > 0) { ?>
<div class="view-card">
    <p class="section-title">Other Expense Photos</p>
    <div class="photo-grid">
    <?php foreach ($otherpics_arr as $picfile) {
        $src = '../../images/otherpics/'.$picfile; ?>
        <div class="photo-card">
            <a href="<?php echo $src; ?>" data-lightbox="otherpics">
                <img src="<?php echo $src; ?>" alt="Other Expense Photo">
            </a>
            <p>Expense Photo</p>
        </div>
    <?php } ?>
    </div>
</div>
<?php } ?>

<!-- ══════════════════════════════════════════════════════════════
     SECTION 10 – APPROVAL ACTION BUTTONS
     ══════════════════════════════════════════════════════════════ -->
<div id="loading">
<?php
/*
 *  CONDITION TO SHOW THE APPROVAL PANEL:
 *  - Current session user must be in the $approver array (returned by checkbutton)
 *  - Record must be in an actionable state: 0=Raised, 2=Approved-mid, 4=Hold
 *
 *  FIX 1 — removed-approver: checkbutton() returns '' when the approver was
 *  removed from the matrix mid-flow. explode(',','') gives [''], and
 *  in_array($sessionid, ['']) is always false — buttons never show.
 *  Fixed above: we use array_filter so blank entries are stripped.
 *
 *  FIX 2 — Release button: only the person who placed the Hold should
 *  see the Release tab, not any approver at the current stage.
 */
$can_act = !empty($approver)
        && in_array($sessionid, $approver)
        && ($approve_status == 0 || $approve_status == 2 || $approve_status == 4);

if ($can_act) :
    $qry_layout = mysqli_query($con,
        "SELECT name, apprv_type, apprv_code, color
         FROM   approval_layout
         WHERE  apprv_code = '$appr_code'
         ORDER  BY name"
    );
?>
<div class="view-card" style="border-left:4px solid #900c09;">
    <p class="section-title">Approval Actions</p>
    <div class="panel panel-default" style="border:none;box-shadow:none;margin:0;">

        <!-- Tab buttons -->
        <div class="panel-heading clearfix p-1 bg-dark" style="border-radius:4px;">
            <div class="pull-left">
                <div class="nav nav-pills">
                <?php
                // First pass — render the tab buttons
                $qry_tabs = mysqli_query($con,
                    "SELECT name, apprv_type, apprv_code, color
                     FROM   approval_layout
                     WHERE  apprv_code = '$appr_code'
                     ORDER  BY name"
                );
                while ($tab = mysqli_fetch_array($qry_tabs)) {

                    $show_tab = false;

                    if ($approve_status != 4 && $tab['name'] != 'Release') {
                        // Normal actions: show when NOT in Hold state
                        $show_tab = true;
                    } elseif ($tab['name'] == 'Release' && $approve_status == 4) {
                        // Release: only show to the approver who placed the Hold
                        if ($hold_approver_id !== null && (string)$hold_approver_id === (string)$sessionid) {
                            $show_tab = true;
                        }
                    }

                    if ($show_tab) { ?>
                        <a class="btn btn-sm"
                           href="#tab_<?php echo $tab['name']; ?>"
                           role="button" data-toggle="tab"
                           style="background-color:<?php echo $tab['color']; ?>;color:white;margin:2px;">
                            <?php echo $tab['name']; ?>
                        </a>
                    <?php }
                } ?>
                </div>
            </div>
        </div><!-- /.panel-heading -->

        <!-- Tab panes -->
        <div class="panel-body p-1">
            <div class="tab-content p-0">
            <?php
            // Second pass — render the tab pane + form for each action
            $qry_panes = mysqli_query($con,
                "SELECT name, apprv_type, apprv_code, color
                 FROM   approval_layout
                 WHERE  apprv_code = '$appr_code'
                 ORDER  BY name"
            );
            // Fetch first layout name (used as the dynamic_button hidden field)
            $tab_q_btn = mysqli_query($con, "SELECT name FROM approval_layout ORDER BY id ASC LIMIT 1");
            $fb        = mysqli_fetch_array($tab_q_btn);
            $dynamic_button_name = $fb['name'];

            while ($fetch1 = mysqli_fetch_array($qry_panes)) : ?>

                <div class="tab-pane fade" id="tab_<?php echo $fetch1['name']; ?>">
                    <form name="form" method="post" enctype="multipart/form-data"
                          id="submit<?php echo $fetch1['name']; ?>Form">
                        <div class="row" style="margin-top:10px;">

                            <?php if ($fetch1['name'] == 'Hold') : ?>
                            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Hold Days</label>
                                    <input type="number" class="form-control"
                                           name="hold_days" id="hold_days" min="1">
                                    <div id="hold_days_error"
                                         style="color:red;display:none;font-size:12px;">
                                        Please enter a valid number of days.
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>
                                        <strong><?php echo $fetch1['name']; ?> Reason</strong>
                                    </label>
                                    <textarea class="form-control"
                                        name="<?php echo $fetch1['name']; ?>"
                                        id="<?php echo $fetch1['name']; ?>"
                                        rows="3" style="resize:none;" required
                                        placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it">
                                    </textarea>
                                    <div id="<?php echo $fetch1['name']; ?>_error"
                                         style="color:red;display:none;font-size:12px;">
                                        Please enter a message.
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"
                                 style="margin-top:22px;">
                                <!-- All hidden fields the AJAX handler needs -->
                                <input type="hidden" name="main_id"       value="<?php echo $id; ?>">
                                <input type="hidden" name="menuid"        value="<?php echo $menuid; ?>">
                                <input type="hidden" name="apval_status"  value="<?php echo $approve_status; ?>">
                                <input type="hidden" name="creator"       value="<?php echo $created_by; ?>">
                                <input type="hidden" name="stage_no"      value="<?php echo $stage_no; ?>">
                                <input type="hidden" name="prj_name"      value="<?php echo htmlspecialchars($pname); ?>">
                                <input type="hidden" name="subprj_name"   value="<?php echo htmlspecialchars($spname); ?>">
                                <input type="hidden" name="group_id"      value="<?php echo $group_id; ?>">
                                <input type="hidden" name="prj_id"        value="<?php echo $prj_id; ?>">
                                <input type="hidden" name="subprj_id"     value="<?php echo $subprj_id; ?>">
                                <input type="hidden" name="ticket_number" value="<?php echo htmlspecialchars($ticket_number); ?>">
                                <input type="hidden" name="dynamic_button"
                                       value="<?php echo htmlspecialchars($dynamic_button_name); ?>">

                                <button type="button" class="btn btn-success"
                                    onclick="tab_submit('<?php echo $fetch1['name']; ?>')">
                                    Submit
                                </button>
                            </div>

                        </div><!-- /.row -->
                    </form>
                </div><!-- /.tab-pane -->

            <?php endwhile; ?>
            </div><!-- /.tab-content -->
        </div><!-- /.panel-body -->
    </div><!-- /.panel -->
</div><!-- /.view-card -->

<?php endif; // $can_act ?>
</div><!-- /#loading -->

<!-- ══════════════════════════════════════════════════════════════
     SECTION 11 – APPROVAL TRAIL
     ══════════════════════════════════════════════════════════════ -->
<?php if (count($trail_arr) > 0) { ?>
<div class="view-card">
    <p class="section-title"><i class="fa fa-list-alt"></i> Approval Trail</p>
    <div class="table-responsive">
        <table id="approvalTable" class="table table-striped table-bordered table-hover tbl-compact">
            <thead><tr>
                <th style="width:45px;">Sl.No</th>
                <th>Status</th>
                <th>Action By</th>
                <th>IP Address</th>
                <th>Date &amp; Time</th>
                <th>Message</th>
            </tr></thead>
            <tbody>
            <?php
            $a = 0;
            foreach ($trail_arr as $ftchappv) {
                $a++;
                $stat_plain = status_label($ftchappv->status);
                $stat_class  = status_class($stat_plain);
                $display_rmk = !empty($ftchappv->remark) ? $ftchappv->remark : $stat_plain;
                $dtlmsg      = $ftchappv->dtlmsg;
                ?>
                <tr data-status="<?php echo htmlspecialchars($display_rmk); ?>"
                    data-remark="<?php echo htmlspecialchars($dtlmsg); ?>">
                    <td class="text-center"><?php echo $a; ?></td>
                    <td><span class="<?php echo $stat_class; ?>"><?php echo $display_rmk; ?></span></td>
                    <td><?php echo htmlspecialchars($ftchappv->fullname); ?></td>
                    <td><?php echo htmlspecialchars($ftchappv->ip_address); ?></td>
                    <td><?php echo fmt_datetime($ftchappv->approve_date); ?></td>
                    <td><?php echo htmlspecialchars($dtlmsg); ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php } ?>

</section>
</div><!-- /#page-wrapper -->

<?php require_once('../../../new_footer.php'); ?>

<!-- ══════════════════════════════════════════════════════════════
     APPROVAL AJAX SUBMIT
     ══════════════════════════════════════════════════════════════ -->
<script>
function tab_submit(tab_name) {
    var msg = $('#' + tab_name).val().trim();
    var errorDiv = $('#' + tab_name + '_error');
    var rejform  = $('#submit' + tab_name + 'Form');
    var statusText = {Approve:'Approved',Reject:'Rejected',Hold:'Hold',Recheck:'Recheck',Release:'Released'}[tab_name] || tab_name;

    if (tab_name === 'Hold') {
        var holdDays = $('#hold_days').val();
        if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
            $('#hold_days').css('border','2px solid #ec1313').focus();
            $('#hold_days_error').show();
            return false;
        }
    }
    // AFTER
    if (msg.trim() === '') {
        $('#' + tab_name).val('');   // wipe any whitespace-only input
        $('#' + tab_name).css('border','2px solid #ec1313').focus();
        errorDiv.show();
        return false;
    }

    $.ajax({
        url:  'view_sitereport_apprv_ajax.php',
        data: rejform.serialize() + '&action=' + tab_name,
        type: 'POST',
        beforeSend: function () {
            $('#loading').html(
                '<div id="preloader-background">' +
                '<div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div>' +
                '<svg id="centre-logo" width="0.833in" height="0.931in">' +
                '<image x="0px" y="0px" width="70px" height="70px" ' +
                'xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png"/>' +
                '</svg></div>'
            );
        },
        success: function (data) {
            $('#loading').html('');
            if (String(data).trim() == '1') {
                Swal.fire({
                    title: 'Site Report ' + statusText,
                    text:  'Successfully ' + statusText + '!',
                    icon:  'success',
                    confirmButtonColor: '#5bc0de',
                    confirmButtonText:  'OK'
                }).then(function (r) {
                    if (r.isConfirmed) {
                        <?php
                        if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                            echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                        } else {
                            echo 'window.location.href="approval_sitereport.php";';
                        }
                        ?>
                    }
                });
            } else {
                Swal.fire({ icon:'error', title:'Oops…', text:'Something went wrong!', confirmButtonText:'OK' })
                    .then(function () { location.reload(); });
            }
        },
        error: function (xhr, status, error) {
            $('#loading').html('');
            Swal.fire({ icon:'error', title:'Error', text:'An error occurred: ' + error, confirmButtonText:'OK' });
        }
    });
}
</script>

<!-- ══════════════════════════════════════════════════════════════
     EXCEL EXPORT
     ══════════════════════════════════════════════════════════════ -->
<script>
function stripHtml(html){ var d=document.createElement('div'); d.innerHTML=html; return d.textContent||d.innerText||''; }

function downloadExcel() {
    var wb = XLSX.utils.book_new();
    var data = [
        ['SITE REPORT APPROVAL VIEW'],
        [],
        ['=== BASIC DETAILS ==='],
        ['Report ID (Unique ID)', '<?php echo addslashes($unique_id); ?>'],
        ['Ticket Number',         '<?php echo addslashes($ticket_number); ?>'],
        ['Reported By',           '<?php echo addslashes($empfname); ?>'],
        ['Report Date',           '<?php echo addslashes($created_on); ?>'],
        ['Project Name',          '<?php echo addslashes($pname); ?>'],
        ['Sub Project Name',      '<?php echo addslashes($spname); ?>'],
        ['Complaint Type',        '<?php echo addslashes($fetchp->cname); ?>'],
        ['Complaint Status',      '<?php echo addslashes($complaint_stat_nm); ?>'],
        [],
        ['=== LOCATION DETAILS ==='],
        ['State',          '<?php echo addslashes($fetchp->state_name); ?>'],
        ['District',       '<?php echo addslashes($fetchp->distname); ?>'],
        ['Block',          '<?php echo addslashes($fetchp->blockname); ?>'],
        ['Gram Panchayat', '<?php echo addslashes($fetchp->gpname); ?>'],
        ['Village',        '<?php echo addslashes($fetchp->villagename); ?>'],
        ['Habitat',        '<?php echo addslashes(strip_tags($habitat_display)); ?>'],
        [],
        ['=== WORK JOURNEY DETAILS ==='],
        ['Journey Started From',   '<?php echo addslashes($fetchp->geoloc); ?>'],
        ['Starting Date & Time',   '<?php echo addslashes(fmt_datetime($fetchp->geotime)); ?>'],
        ['Reached Site At',        '<?php echo addslashes(fmt_datetime($fetchp->sitereachtime)); ?>'],
        ['Last Location',          '<?php echo addslashes($fetchp->lstloc); ?>'],
        ['Closure / Completion',   '<?php echo addslashes(fmt_datetime($fetchp->comptime)); ?>'],
        ['Distance Covered (Kms)', '<?php echo addslashes($fetchp->discvr); ?>'],
        [],
        ['=== EXPENSES ==='],
        ['Labour Expenses (Rs.)',  '<?php echo addslashes($fetchp->lbrexp); ?>'],
        ['Fuel Expenses (Rs.)',    '<?php echo addslashes($fetchp->fuelexp); ?>'],
        ['Other Expenses (Rs.)',   '<?php echo addslashes($fetchp->otherexp); ?>'],
        ['Other Expense Details',  '<?php echo addslashes($fetchp->otherexpdtls); ?>'],
        ['Storage Loc (Damaged)',  '<?php echo addslashes(!empty($fetchp->inventory_name) ? $fetchp->inventory_name : "N/A"); ?>'],
        [],
        ['=== WORK DETAILS IN BRIEF ==='],
        ['<?php echo addslashes(str_replace(["\r\n","\n","\r"]," | ",$wrkdtls)); ?>'],
        [],
        ['=== PROBLEMS FACED & ACTIONS TAKEN ==='],
        ['Sl.No','Problem','Action Taken']
    ];

    <?php
    $slno = 1;
    foreach ($problems_arr as $res) {
        $p  = addslashes(strip_tags($res->prblm));
        $at = addslashes(strip_tags($res->actiontkn));
        echo "data.push([$slno,'$p','$at']);\n";
        $slno++;
    }
    if (count($problems_arr) === 0) echo "data.push(['—','No Problems Recorded','']);\n";
    ?>

    data.push([]);
    data.push(['=== MATERIAL REPLACEMENT STATUS ===']);
    data.push(['Sl.No','Organisation','Godown','Material Name','Qty Used','Qty Damaged','Qty Theft','LPP']);

    document.querySelectorAll('#materialTable tbody tr[data-mat]').forEach(function(row, idx) {
        data.push([
            idx + 1,
            row.getAttribute('data-org')  || '',
            row.getAttribute('data-gdwn') || '',
            row.getAttribute('data-mat')  || '',
            row.getAttribute('data-used') || '0',
            row.getAttribute('data-dmg')  || '0',
            row.getAttribute('data-thft') || '0',
            row.getAttribute('data-lpp')  || ''
        ]);
    });

    data.push([]);
    data.push(['=== APPROVAL TRAIL ===']);
    data.push(['Sl.No','Status','Action By','IP Address','Date & Time','Message']);

    document.querySelectorAll('#approvalTable tbody tr').forEach(function(row, idx) {
        data.push([
            idx + 1,
            row.getAttribute('data-status') || stripHtml(row.cells[1].innerHTML),
            row.cells[2].innerText.trim(),
            row.cells[3].innerText.trim(),
            row.cells[4].innerText.trim(),
            row.getAttribute('data-remark') || row.cells[5].innerText.trim()
        ]);
    });

    var ws = XLSX.utils.aoa_to_sheet(data);
    ws['!cols'] = [{wch:32},{wch:40},{wch:25},{wch:25},{wch:20},{wch:15},{wch:15},{wch:15}];
    XLSX.utils.book_append_sheet(wb, ws, 'Full Report');
    XLSX.writeFile(wb, 'SiteReport_Full_<?php echo $id; ?>_' + new Date().getTime() + '.xlsx');
}
</script>

<!-- ══════════════════════════════════════════════════════════════
     PDF EXPORT
     ══════════════════════════════════════════════════════════════ -->
<script>
function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation:'portrait', unit:'mm', format:'a4' });
    const margin = 12, pageW = doc.internal.pageSize.getWidth();
    const colW = (pageW - margin*2) / 2;
    const labelW = 32;
    let y = 14;

    doc.setFontSize(15); doc.setFont(undefined,'bold');
    doc.text('Site Report Approval View', pageW/2, y, {align:'center'}); y += 8;
    doc.setDrawColor(144,12,9); doc.setLineWidth(0.6);
    doc.line(margin, y, pageW-margin, y); y += 5;

    function heading(txt) {
        doc.setFontSize(10); doc.setFont(undefined,'bold');
        doc.setFillColor(220,220,220); doc.rect(margin, y-4, pageW-margin*2, 6, 'F');
        doc.text(txt, margin+2, y); y += 7;
        doc.setFont(undefined,'normal'); doc.setFontSize(9);
    }

    // Prints up to two label/value pairs side by side on one line
    function kvRow(label1, value1, label2, value2) {
        doc.setFont(undefined,'bold'); doc.setFontSize(9);
        doc.text(label1 + ':', margin+2, y);
        if (label2 !== undefined && label2 !== null) doc.text(label2 + ':', margin+colW+2, y);

        doc.setFont(undefined,'normal');
        var lines1 = doc.splitTextToSize(String(value1 || '—'), colW - labelW - 4);
        doc.text(lines1, margin+2+labelW, y);

        var lines2 = [];
        if (label2 !== undefined && label2 !== null) {
            lines2 = doc.splitTextToSize(String(value2 || '—'), colW - labelW - 4);
            doc.text(lines2, margin+colW+2+labelW, y);
        }

        var maxLines = Math.max(lines1.length, lines2.length, 1);
        y += (maxLines * 4.5) + 1.5;
        if (y > 270) { doc.addPage(); y = 14; }
    }

    // Takes an array of [label, value] pairs and lays them out two per row
    function kvSection(pairs) {
        for (var i = 0; i < pairs.length; i += 2) {
            var l1 = pairs[i][0], v1 = pairs[i][1];
            var l2 = pairs[i+1] ? pairs[i+1][0] : null;
            var v2 = pairs[i+1] ? pairs[i+1][1] : null;
            kvRow(l1, v1, l2, v2);
        }
    }

    function autoTbl(head, body) {
        doc.autoTable({
            head:[head], body:body, startY:y, theme:'grid',
            styles:     {fontSize:7.5, cellPadding:1.8, overflow:'linebreak'},
            headStyles: {fillColor:[52,58,64], fontStyle:'bold', halign:'center', textColor:255},
            margin:     {left:margin, right:margin}
        });
        y = doc.lastAutoTable.finalY + 4;
        if (y > 270) { doc.addPage(); y = 14; }
    }

    doc.setFont(undefined,'normal'); doc.setFontSize(9);

    heading('Basic Details');
    kvSection([
        ['Report ID (Unique ID)', '<?php echo addslashes($unique_id); ?>'],
        ['Ticket Number',         '<?php echo addslashes($ticket_number); ?>'],
        ['Reported By',           '<?php echo addslashes($empfname); ?>'],
        ['Report Date',           '<?php echo addslashes($created_on); ?>'],
        ['Project',               '<?php echo addslashes($pname); ?>'],
        ['Sub Project',           '<?php echo addslashes($spname); ?>'],
        ['Complaint Type',        '<?php echo addslashes($fetchp->cname); ?>'],
        ['Complaint Status',      '<?php echo addslashes($complaint_stat_nm); ?>']
    ]);
    y += 2;

    heading('Location Details');
    kvSection([
        ['State',          '<?php echo addslashes($fetchp->state_name); ?>'],
        ['District',       '<?php echo addslashes($fetchp->distname); ?>'],
        ['Block',          '<?php echo addslashes($fetchp->blockname); ?>'],
        ['Gram Panchayat', '<?php echo addslashes($fetchp->gpname); ?>'],
        ['Village',        '<?php echo addslashes($fetchp->villagename); ?>'],
        ['Habitat',        '<?php echo addslashes(strip_tags($habitat_display)); ?>']
    ]);
    y += 2;

    heading('Work Journey Details');
    kvSection([
        ['Journey Started From',   '<?php echo addslashes($fetchp->geoloc); ?>'],
        ['Starting Date & Time',   '<?php echo addslashes(fmt_datetime($fetchp->geotime)); ?>'],
        ['Reached Site At',        '<?php echo addslashes(fmt_datetime($fetchp->sitereachtime)); ?>'],
        ['Last Location',          '<?php echo addslashes($fetchp->lstloc); ?>'],
        ['Closure / Completion',   '<?php echo addslashes(fmt_datetime($fetchp->comptime)); ?>'],
        ['Distance Covered',       '<?php echo addslashes($fetchp->discvr); ?> Kms']
    ]);
    y += 2;

    heading('Expenses');
    kvSection([
        ['Labour Expenses',        'Rs. <?php echo addslashes($fetchp->lbrexp); ?>'],
        ['Fuel Expenses',          'Rs. <?php echo addslashes($fetchp->fuelexp); ?>'],
        ['Other Expenses',         'Rs. <?php echo addslashes($fetchp->otherexp); ?>'],
        ['Storage Loc (Damaged)',  '<?php echo addslashes(!empty($fetchp->inventory_name)?$fetchp->inventory_name:"N/A"); ?>'],
        ['Other Expense Details',  '<?php echo addslashes($fetchp->otherexpdtls); ?>']
    ]);
    y += 2;

    heading('Work Details In Brief');
    var wdLines = doc.splitTextToSize('<?php echo addslashes(str_replace(["\r\n","\n","\r"]," ",$wrkdtls)); ?>', pageW-margin*2-4);
    doc.text(wdLines, margin+2, y); y += wdLines.length*4.5+4;
    if (y > 270) { doc.addPage(); y = 14; }

    heading('Problems Faced & Actions Taken');
    var probBody = <?php
        $rows = []; $slno = 1;
        foreach ($problems_arr as $r) {
            $rows[] = [$slno++, addslashes(strip_tags($r->prblm)), addslashes(strip_tags($r->actiontkn))];
        }
        if (empty($rows)) $rows[] = [1,'No Problems Recorded',''];
        echo json_encode($rows);
    ?>;
    autoTbl(['Sl.No','Problem','Action Taken'], probBody);

    heading('Material Replacement Status');
    var matBody = [];
    document.querySelectorAll('#materialTable tbody tr[data-mat]').forEach(function(row, idx) {
        matBody.push([
            idx + 1,
            row.getAttribute('data-org')  || '',
            row.getAttribute('data-gdwn') || '',
            row.getAttribute('data-mat')  || '',
            row.getAttribute('data-used') || '0',
            row.getAttribute('data-dmg')  || '0',
            row.getAttribute('data-thft') || '0',
            row.getAttribute('data-lpp')  || ''
        ]);
    });
    if (matBody.length === 0) matBody.push([1,'No Materials Replaced','','','','','','']);
    autoTbl(['Sl.No','Organisation','Godown','Material','Qty Used','Qty Damaged','Qty Theft','LPP'], matBody);

    heading('Approval Trail');
    var trailBody = [];
    document.querySelectorAll('#approvalTable tbody tr').forEach(function(row, idx) {
        trailBody.push([
            idx + 1,
            row.getAttribute('data-status') || row.cells[1].innerText.trim(),
            row.cells[2].innerText.trim(),
            row.cells[3].innerText.trim(),
            row.cells[4].innerText.trim(),
            row.getAttribute('data-remark') || row.cells[5].innerText.trim()
        ]);
    });
    if (trailBody.length === 0) trailBody.push(['—','No Trail Available','','','','']);
    autoTbl(['Sl.No','Status','Action By','IP Address','Date & Time','Message'], trailBody);

    doc.save('SiteReport_Full_<?php echo $id; ?>_' + new Date().getTime() + '.pdf');
}
</script>