<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
require_once('../../new_header.php');
require_once('count_function.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$sess_esc  = mysqli_real_escape_string($con, $sessionid);
$rtype     = isset($_GET['rent_type']) ? $_GET['rent_type'] : 'pending';
if (!in_array($rtype, array('pending', 'hold', 'recheck'))) {
    $rtype = 'pending';
}

$url    = "rent/rent_approval/approve_rent_apprvl.php?rent_type=pending";
$menuid = getMenuById($con, $url);
if (empty($menuid)) {
    $menuid = getMenuById($con, "basic/rent/rent_approval/approve_rent_apprvl.php?rent_type=pending");
}

/* ---- main table / history table details ---- */
$table             = 'rent_approval';        // main table
$tblid             = 'id';                   // main table id
$field             = 'check_status';         // main table status
$field2            = 'stage_no';             // main table stage
$crt_empid         = 'req_no_rt_by';         // main table created by
$sub_prjvar        = 'sub_prj_id';           // main table sub project
$amntfield         = 'rate';                 // main table amount
$orgnid_nm         = 'orgnist';              // main table organisation
$historytable      = 'rent_apprvl_stgs';     // history table
$dtlsrefidcol      = 'rent_req_id';          // history parent id
$dtlsapprovercol   = 'approved_by';          // history approver
$dtlsstatuscol     = 'check_status';         // history status
$stageColNmHistory = 'stage_no';             // history stage
$group_id_nm       = 'group_id';             // history group id

/* ---------- PENDING with the logged-in user ---------- */
$pend_ids = array();
$pend_rs  = mysqli_query($con, "SELECT x.`id` FROM `rent_approval` x WHERE x.`status`='1' AND x.`check_status` IN ('0','2')");
while ($pend_rs && $pend_row = mysqli_fetch_object($pend_rs)) {
    $one = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, 'id', $pend_row->id, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);
    if (is_array($one) && $one[0] > 0) {
        $pend_ids[] = (int) $pend_row->id;
    }
}
$pcount = count($pend_ids);
// login user pakhre kichhi pending nahin => pending tab re kichhi dekhaibani
$pend_cond = $pcount > 0 ? " AND x.`id` IN (" . implode(',', $pend_ids) . ") " : " AND 1 = 0 ";

/* ---------- HOLD / RECHECK : history table ru ---------- */
$hist_recheck = " AND EXISTS (SELECT 1 FROM `rent_apprvl_stgs` h WHERE h.`rent_req_id` = x.`id` AND h.`check_status` = '3' AND h.`approved_by` = '$sess_esc') ";
$hist_hold    = " AND EXISTS (SELECT 1 FROM `rent_apprvl_stgs` h WHERE h.`rent_req_id` = x.`id` AND h.`check_status` = '4' AND h.`approved_by` = '$sess_esc') ";

$rc = mysqli_query($con, "SELECT x.`id` FROM `rent_approval` x WHERE x.`status`='1' AND x.`check_status` = '3' $hist_recheck");
$hd = mysqli_query($con, "SELECT x.`id` FROM `rent_approval` x WHERE x.`status`='1' AND x.`check_status` = '4' $hist_hold");
$recheck_count = $rc ? mysqli_num_rows($rc) : 0;
$hold_count    = $hd ? mysqli_num_rows($hd) : 0;

$base = "SELECT x.*, y.`pname`, y.`ptype_org`, z.`spname`, a.`fullname`, o.`organisation`, c.`companynm` FROM `rent_approval` x LEFT JOIN `prj_project` y ON x.`prj_id` = y.`id` LEFT JOIN `prj_subproject` z ON x.`sub_prj_id` = z.`id` LEFT JOIN `mstr_emp` a ON x.`req_no_rt_by` = a.`id` LEFT JOIN `prj_organisation` o ON y.`ptype_org` = o.`id` LEFT JOIN `prj_creditor` c ON x.`owner_id` = c.`id`";

if ($rtype == 'hold') {
    $result1 = $base . " WHERE x.`status`='1' AND x.`check_status` = '4' " . $hist_hold . " ";
} elseif ($rtype == 'recheck') {
    $result1 = $base . " WHERE x.`status`='1' AND x.`check_status` = '3' " . $hist_recheck . " ";
} else {
    // Pending : kebala login user pakhre thiba record
    $result1 = $base . " WHERE x.`status`='1' AND x.`check_status` IN ('0','2') " . $pend_cond . " ";
}
$result1 = preg_replace('/\s+/', ' ', $result1);
?>

<title>Approve Rent Approval : Suryam Group</title>
<link rel="stylesheet" type="text/css" href="list.css">
<style>
    .form-row label { display: block; margin-bottom: 3px; font-weight: 600; }
    .form-row .form-group { margin-bottom: 8px; }
    .form-row .num_rows select { height: 34px; }
    .form-row .table_filtericon .btn { width: auto; }
</style>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <?php
                        $patv = ($rtype == "pending") ? 'active' : '';
                        $hatv = ($rtype == "hold") ? 'active' : '';
                        $ratv = ($rtype == "recheck") ? 'active' : '';
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $patv; ?>">
                                    <a href="<?php echo SITE_URL; ?>/basic/rent/rent_approval/approve_rent_apprvl.php?rent_type=pending">
                                        Pending <span class="badge"><?php echo $pcount; ?></span>
                                    </a>
                                </li>
                                <li class="<?php echo $hatv; ?>">
                                    <a href="<?php echo SITE_URL; ?>/basic/rent/rent_approval/approve_rent_apprvl.php?rent_type=hold">
                                        Hold <span class="badge"><?php echo $hold_count; ?></span>
                                    </a>
                                </li>
                                <li class="<?php echo $ratv; ?>">
                                    <a href="<?php echo SITE_URL; ?>/basic/rent/rent_approval/approve_rent_apprvl.php?rent_type=recheck">
                                        Recheck <span class="badge"><?php echo $recheck_count; ?></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <input type="hidden" name="rent_type" id="rent_type" value="<?php echo htmlspecialchars($rtype); ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Approve Rent Approval</h4>
                            <div class="col-lg-12 col-md-12 col-sm-12 mb-2">
                            </div>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- /.row -->
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                                                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group mb-1">
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group mb-1">
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="slctorg" class="form-control select2" id="slctorg" onChange="load_data('', 0)">
                                                        <option value="">Select Organisation</option>
                                                        <?php $slctqry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation");
                                                        while ($fetchorg = mysqli_fetch_object($slctqry)) { ?>
                                                            <option value="<?php echo (int)$fetchorg->id; ?>"><?php echo htmlspecialchars($fetchorg->organisation); ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="rntcd" class="form-control select2" id="rntcd" onChange="load_data('', 0)">
                                                        <option value="">--Select Req No--</option>
                                                        <?php
                                                        $gtrntcd = mysqli_query($con, "SELECT DISTINCT `req_no_rt` FROM `rent_approval` ORDER BY `req_no_rt` ASC");
                                                        while ($fthrntcd = mysqli_fetch_object($gtrntcd)) {
                                                            echo '<option value="' . htmlspecialchars($fthrntcd->req_no_rt) . '">' . htmlspecialchars($fthrntcd->req_no_rt) . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="req_no_rt_by" class="form-control select2" id="req_no_rt_by" onChange="load_data('', 0)">
                                                        <option value="">--Select Req By--</option>
                                                        <?php
                                                        $gtreqby = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'");
                                                        while ($fthtreqby = mysqli_fetch_object($gtreqby)) {
                                                            echo '<option value="' . (int)$fthtreqby->id . '">' . htmlspecialchars($fthtreqby->fullname) . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" name="projectnm" id="projectnm" onChange="load_data('', 0)">
                                                        <option value="">-- Select Project--</option>
                                                        <?php
                                                        $gtpnm = mysqli_query($con, "SELECT `id`,`pname` FROM `prj_project` ORDER BY `pname` ASC");
                                                        while ($fthpnm = mysqli_fetch_object($gtpnm)) {
                                                            echo '<option value="' . (int)$fthpnm->id . '">' . htmlspecialchars($fthpnm->pname) . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select id="subprojectid" name="subproject" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">--Select sub project--</option>
                                                        <?php
                                                        $gtspnm = mysqli_query($con, "SELECT `id`,`spname` FROM `prj_subproject` ORDER BY `spname` ASC");
                                                        while ($fthspnm = mysqli_fetch_object($gtspnm)) {
                                                            echo '<option value="' . (int)$fthspnm->id . '">' . htmlspecialchars($fthspnm->spname) . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="rent_type_flt" class="form-control select2" id="rent_type_flt" onChange="load_data('', 0)">
                                                        <option value="">-- Select Type---</option>
                                                        <option value="Machine">Machine</option>
                                                        <option value="House & Building">House & Building</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="purpose" class="form-control select2" id="purpose" onChange="load_data('', 0)">
                                                        <option value="">--Select purpose--</option>
                                                        <option value="Project Work">Project Work</option>
                                                        <option value="For Office">For Office</option>
                                                        <option value="For Godown">For Godown</option>
                                                        <option value="For Staff room">For Staff room</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="owner_id" id="owner_id" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">--Select Owner--</option>
                                                        <?php
                                                        $ownr = mysqli_query($con, "SELECT * FROM `prj_creditor` WHERE `group_subtype`='73' AND `cred_status`='1' AND `status` = '1' ");
                                                        while ($rowownr = mysqli_fetch_object($ownr)) {
                                                            echo '<option value="' . (int)$rowownr->id . '">' . htmlspecialchars($rowownr->companynm) . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="rntrt" id="rntrt" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">--Select Rent Rate --</option>
                                                        <?php
                                                        $rate = mysqli_query($con, "SELECT DISTINCT rate FROM `rent_approval`");
                                                        while ($rowrate = mysqli_fetch_object($rate)) {
                                                            echo '<option value="' . htmlspecialchars($rowrate->rate) . '">' . htmlspecialchars($rowrate->rate) . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="mode" id="mode" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">--Select Mode--</option>
                                                        <option value="Hour">Hour</option>
                                                        <option value="Day">Day</option>
                                                        <option value="Week">Week</option>
                                                        <option value="Month">Month</option>
                                                        <option value="Quarterly">Quarterly</option>
                                                        <option value="Half Yearly">Half Yearly</option>
                                                        <option value="Annually">Annually</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="status" class="form-control select2" id="status" onChange="load_data('', 0)">
                                                        <option value="">Status</option>
                                                        <option value="2">Pending</option>
                                                        <option value="3">Recheck</option>
                                                        <option value="4">Hold</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1 input-group">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search.." onkeyup="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="200">200</option>
                                                        <option value="10000">All</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12"><label style="visibility:hidden">&nbsp;</label>
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                        <i class="fa-duotone fa-arrows-rotate"></i>
                                                    </a>
                                                    <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block; float:right;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                    </span>
                                                    <div class="table_column_filter">
                                                        <div class="toggles">
                                                            <label>
                                                                <input type="checkbox" value="all">
                                                                <span>All</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center" id="th_sl_no">Sl. No.</th>
                                                <th class="text-center" id="th_org">Organisation.</th>
                                                <th class="text-center" id="th_req_no">Req No.</th>
                                                <th class="text-center" id="th_cdate">Created Dt.</th>
                                                <th class="text-center" id="th_req_by">Req By</th>
                                                <th class="text-center" id="th_project">Project</th>
                                                <th class="text-center" id="th_sub_project">Sub Project</th>
                                                <th class="text-center" id="th_type">Type</th>
                                                <th class="text-center" id="th_purpose">Purpose</th>
                                                <th class="text-center" id="th_owner">Owner</th>
                                                <th class="text-center" id="th_rate">Rent Rate</th>
                                                <th class="text-center" id="th_mode">Mode</th>
                                                <th class="text-center" id="th_status">Status</th>
                                                <th class="text-center" id="th_status_details">Status Details</th>
                                                <th class="text-center" id="th_stage_remark">Stage Remark</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>
<!-- /#wrapper -->
<script>
    /* ---------- helpers ---------- */
    // escape a value before it goes inside a '...' SQL literal
    function sq(v) {
        return String(v == null ? '' : v).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
    }

    var SORT_MAP = {
        th_sl_no: 'x.`id`',
        th_org: 'o.`organisation`',
        th_req_no: 'x.`req_no_rt`',
        th_cdate: 'x.`created_on`',
        th_req_by: 'a.`fullname`',
        th_project: 'y.`pname`',
        th_sub_project: 'z.`spname`',
        th_type: 'x.`rent_type`',
        th_purpose: 'x.`purpose`',
        th_owner: 'c.`companynm`',
        th_rate: 'x.`rate`',
        th_mode: 'x.`mode`',
        th_status: 'x.`check_status`',
        th_status_details: 'x.`id`',
        th_stage_remark: 'x.`stage_no`'
    };

    // ONE place that builds the query (list + both excel downloads use it)
    function buildQuery() {
        var query = <?php echo json_encode($result1); ?>;
        var dateRe = /^\d{4}-\d{2}-\d{2}$/;

        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var org_id = $('#slctorg').val();
        var req_no = ($('#rntcd').val() || '').trim();
        var req_by = $('#req_no_rt_by').val();
        var prj_id = $('#projectnm').val();
        var sub_prj_id = $('#subprojectid').val();
        var type = $('#rent_type_flt').val();
        var purpose = $('#purpose').val();
        var owner_id = $('#owner_id').val();
        var rate = $('#rntrt').val();
        var mode = $('#mode').val();
        var status = $('#status').val();
        var altbsurch = ($('#altbsurch').val() || '').trim();

        if (dateRe.test(fdt)) {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "'";
        }
        if (dateRe.test(tdt)) {
            query += " AND CAST(x.created_on AS date) <= '" + tdt + "'";
        }
        if (org_id) query += " AND y.`ptype_org` = '" + sq(org_id) + "' ";
        if (req_no) query += " AND TRIM(x.`req_no_rt`) = '" + sq(req_no) + "' ";
        if (req_by) query += " AND x.`req_no_rt_by` = '" + sq(req_by) + "' ";
        if (prj_id) query += " AND x.`prj_id` = '" + sq(prj_id) + "' ";
        if (sub_prj_id) query += " AND x.`sub_prj_id` = '" + sq(sub_prj_id) + "' ";
        if (type) query += " AND x.`rent_type` = '" + sq(type) + "' ";
        if (purpose) query += " AND x.`purpose` = '" + sq(purpose) + "' ";
        if (owner_id) query += " AND x.`owner_id` = '" + sq(owner_id) + "' ";
        if (rate) query += " AND x.`rate` = '" + sq(rate) + "' ";
        if (mode) query += " AND x.`mode` = '" + sq(mode) + "' ";
        if (status) {
            if (status == 2) {
                query += " AND (x.`check_status` = '0' OR x.`check_status` = '2')";
            } else {
                query += " AND x.`check_status` = '" + sq(status) + "'";
            }
        }

        if (altbsurch !== '') {
            var s = sq(altbsurch);
            query += " AND (";
            query += "TRIM(x.`req_no_rt`) LIKE '%" + s + "%' ";
            query += "OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + s + "%' ";
            query += "OR a.`fullname` LIKE '%" + s + "%' ";
            query += "OR y.`pname` LIKE '%" + s + "%' ";
            query += "OR z.`spname` LIKE '%" + s + "%' ";
            query += "OR o.`organisation` LIKE '%" + s + "%' ";
            query += "OR c.`companynm` LIKE '%" + s + "%' ";
            query += "OR x.`owner_name` LIKE '%" + s + "%' ";
            query += "OR x.`rent_type` LIKE '%" + s + "%' ";
            query += "OR x.`purpose` LIKE '%" + s + "%' ";
            query += "OR x.`mode` LIKE '%" + s + "%' ";
            query += "OR x.`rate` LIKE '%" + s + "%' ";
            if (/^\d+$/.test(altbsurch)) {
                query += "OR x.`check_status` = '" + altbsurch + "' ";
            }
            query += ")";
        }

        // sorting (an unknown column can no longer leave a dangling " ASC")
        var field = '', dir = '';
        var $asc = $('#pro_id th.asc'),
            $desc = $('#pro_id th.desc');
        if ($asc.length) {
            field = $asc.attr('id');
            dir = ' ASC';
        } else if ($desc.length) {
            field = $desc.attr('id');
            dir = ' DESC';
        }
        if (field && SORT_MAP[field]) {
            query += " ORDER BY " + SORT_MAP[field] + dir;
        } else {
            query += " ORDER BY x.`id` DESC";
        }
        return query;
    }

    /* ---------- column show/hide ---------- */
    $(document).ready(function() {
        let th = $('#pro_id th').map(function() {
            return $(this).text();
        }).get();

        var tab = new URLSearchParams(window.location.search).get('rent_type');
        var map = {
            approve: 2,
            pending: 0,
            reject: 6,
            recheck: 8,
            hold: 4
        };
        sessionStorage.setItem('current_status', (tab in map) ? map[tab] : 10);

        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return '<label><input type="checkbox" value="' + ele + '"><span>' + ele + '</span></label>';
            }).join('')
        );
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            if (value == 'all') {
                $('.table_column_filter .toggles :checkbox').prop('checked', status);
                $('#pro_id td, #pro_id th').toggle(status);
            } else {
                var n = th.indexOf(value) + 1;
                $('#pro_id td:nth-child(' + n + '), #pro_id th:nth-child(' + n + ')').toggle(status);
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click(function() {
        $(".table_column_filter").toggleClass("open");
    });

    function handleDateSelection() {
        load_data('', 0);
    }

    /* ---------- list ---------- */
    function load_data(current, start) {
        var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        $.ajax({
            url: "approve_rent_app_ajax.php",
            method: "POST",
            dataType: "text",
            data: {
                query: buildQuery(),
                page: current || '',
                limit: limit,
                pageName: "apprv_pmnt",
                // 0 = fresh search (page 1); anything else = restore last page
                start: (start === 0) ? 0 : 1,
                rent_type: $('#rent_type').val()
            },
            beforeSend: function() {
                $('#pro_id tbody').html('<tr><td colspan="16" class="text-center">Loading...</td></tr>');
            },
            success: function(data) {
                try {
                    var obj = JSON.parse(data);
                    $('#pro_id tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);
                } catch (e) {
                    console.error(data);
                    $('#pro_id tbody').html('<tr><td colspan="16" class="text-center" style="color:red;">Could not load data. Please refresh.</td></tr>');
                }
            },
            error: function() {
                $('#pro_id tbody').html('<tr><td colspan="16" class="text-center" style="color:red;">Server error. Please try again.</td></tr>');
            }
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function() {
        load_data();
        $('#pro_id th').addClass('sorting');
    });

    $('#pro_id th').on("click", function() {
        var wasDesc = $(this).hasClass("desc");
        $('#pro_id th').removeClass('desc asc');
        $(this).addClass(wasDesc ? 'asc' : 'desc');
        load_data('', 0);
    });

    /* ---------- excel downloads ---------- */
    function csvDownload(url, fileName) {
        $.ajax({
            url: url,
            method: "POST",
            data: {
                query: buildQuery(),
                pageName: "apprv_pmnt",
                rent_type: $('#rent_type').val()
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = fileName;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadexcel() {
        allActivity("Excel Data");
        csvDownload("all_rent_excel.php", 'apprv_rent_approval_excel.csv');
    }

    function downloadexcel_all() {
        allActivity("All Excel Data");
        csvDownload("all_rent_Allexcel.php", 'apprv_rent_approval_Allexcel.csv');
    }

    /* ---------- activity log ---------- */
    var module = "Rent";
    var sub_module = "Rent Approval";
    var sub_sub_module = "Approve Rent Approval";
    var sub_sub_module2 = "Approve Rent Approval List";
    var module_dtls = "basic/rent/rent_approval/approve_rent_apprvl.php";
    var sessionid = "<?php echo (int)$_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo htmlspecialchars($_SERVER['REMOTE_ADDR']); ?>";
    var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

    function allActivity(action) {
        $.ajax({
            url: activity_url,
            method: "POST",
            data: {
                module: module,
                sub_module: sub_module,
                sub_sub_module: sub_sub_module,
                sub_sub_module2: sub_sub_module2,
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid
            }
        });
    }
</script>