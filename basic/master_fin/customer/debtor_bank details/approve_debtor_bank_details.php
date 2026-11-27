<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
include_once "../../../erp_reports/all_activity/function.php";

$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type = isset($_GET['type']) ? $_GET['type'] : 'pending';
$approval_menu = ['pending', 'recheck', 'hold'];
if (!in_array($lo_type, $approval_menu)) {
    $lo_type = 'pending';
}

/* ------------------------------------------------------------------
   Approval menu settings
   status: -1/0 Pending, 2 Initially Approved, 1 Finally Approved, 3 Recheck, 4 Hold, 6 Reject
------------------------------------------------------------------- */
$url = "master_fin/customer/debtor_bank_details/approve_debtor_bank_details.php";
$menuid = getMenuById($con, $url);
$table = 'debtor_bank_details';                       // main table name
$tblid = 'id';                                   // main table id column
$field = 'status';                               // main table approval status
$field2 = 'stage_no';                            // main table stage no
$crt_empid = "created_by";                       // main table created by
$historytable = "debtor_bank_details_history"; // history table
$dtlsrefidcol = "dd_id";             // history table parent id
$dtlsapprovercol = "created_by";                // history table approver id
$dtlsstatuscol = "status";                       // history table approval status
$stageColNmHistory = "stage_no";                 // history table stage no
$typefield = '';
$typevalue = '';
$amntfield = '';   // no amount column in this module
$sub_prjvar = '';  // no sub project column in this module
$orgnid_nm = 'org_id';  // debtor_bank_details.org_id
$group_id_nm = "group_id";

$pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);
$pcount = ($pending_count[0] > 0) ? $pending_count[0] : 0;

// recheck / hold = only the requests this logged-in user has acted on
$mine = " AND EXISTS (SELECT 1 FROM {$historytable} h WHERE h.{$dtlsrefidcol} = x.id AND h.{$dtlsapprovercol} = '$sessionid') ";
$recheck_rs = mysqli_query($con, "SELECT x.id FROM debtor_bank_details x WHERE x.status = '3' {$mine}");
$hold_rs = mysqli_query($con, "SELECT x.id FROM debtor_bank_details x WHERE x.status = '4' {$mine}");

$tabs = [
    'pending' => [
        'label' => 'PENDING',
        'badge_count' => $pcount,
        'header' => '<b>Pending Debtor Bank Details</b>',
        'query_cond' => " AND x.status IN (-1,0,2) ",
    ],
    'recheck' => [
        'label' => 'RECHECK',
        'badge_count' => mysqli_num_rows($recheck_rs),
        'header' => '<b>Recheck Debtor Bank Details</b>',
        'query_cond' => " AND x.status = '3' {$mine}",
    ],
    'hold' => [
        'label' => 'HOLD',
        'badge_count' => mysqli_num_rows($hold_rs),
        'header' => '<b>Hold Debtor Bank Details</b>',
        'query_cond' => " AND x.status = '4' {$mine}",
    ],
];

$current_tab = $lo_type;
$page_file = 'approve_debtor_bank_details.php';
// $cust_col = 'companynm'; // customer (company) name column of fin_customers
$cust_col = 'prmcontnm'; // customer (prmcontnm) name column of fin_customers

// project / sub project / organisation columns of debtor_bank_details
$prj_expr = "x.project_id";
$sub_expr = "x.subproj_id";
$org_expr = "x.org_id";

$res = "SELECT x.*, x.id AS req_id, a.fullname AS created_by_name, c.{$cust_col} AS debtor_name, o.organisation AS org_name, p.pname AS project_name, sp.spname AS subproject_name
        FROM debtor_bank_details x LEFT JOIN mstr_emp a ON a.id = x.created_by LEFT JOIN fin_customers c ON c.id = x.debtor_id
        LEFT JOIN prj_project p ON p.id = {$prj_expr}  LEFT JOIN prj_subproject sp ON sp.id = {$sub_expr}
        LEFT JOIN prj_organisation o ON o.id = {$org_expr}  WHERE x.id != '' {$tabs[$current_tab]['query_cond']}";
$res = preg_replace('/\s+/', ' ', $res);
?>
<title><?php echo strip_tags($tabs[$current_tab]['header']); ?></title>
<link rel="stylesheet" type="text/css" href="list.css">
<style>
    .form-row label {
        display: block;
        margin-bottom: 3px;
        font-weight: 600;
    }

    .form-row .form-group {
        margin-bottom: 8px;
    }

    .form-row .num_rows select {
        height: 34px;
    }

    .form-row .table_filtericon .btn {
        width: auto;
    }

    /* column hide/unhide dropdown: hidden by default, opens only on the filter button click */
    .col_filter_wrap {
        position: relative;
    }

    .col_filter_wrap .table_column_filter {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        z-index: 1050;
        min-width: 210px;
        max-height: 350px;
        overflow-y: auto;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
        padding: 8px 12px;
        text-align: left;
    }

    .col_filter_wrap .table_column_filter.open {
        display: block;
    }

    .col_filter_wrap .table_column_filter label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0 0 4px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }

    .list_icon .ex-pdf {
        color: #d9230f;
    }

    .list_icon .ex-xls {
        color: #1d9b57;
    }

    /* export icons */
    .list_icon a {
        margin-left: 12px;
        font-size: 22px;
        text-decoration: none;
        cursor: pointer;
    }

    .col_filter_wrap .table_column_filter input[type=checkbox] {
        margin: 0;
    }
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 pt-1">
                <h4 class="alert-success my-1 p-1 text-center"><?php echo $tabs[$current_tab]['header']; ?></h4>
            </div>
            <div class="col-lg-12">
                <div class="panel tabbed-panel panel-info">

                    <!-- Tabs -->
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-9 col-md-8 col-sm-12 col-xs-12 px-2">
                            <ul class="nav nav-tabs" id="tab">
                                <?php foreach ($tabs as $key => $tab): ?>
                                    <li class="<?php echo ($current_tab === $key) ? 'active' : ''; ?>">
                                        <a href="<?php echo $page_file; ?>?type=<?php echo $key; ?>">
                                            <?php echo $tab['label']; ?>
                                            <span class="badge"><?php echo $tab['badge_count']; ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
                            <div class="list_icon text-right mr-1">
                                <input type="hidden" id="lo_type" value="<?= $lo_type; ?>">

                                <a class="ex-pdf" title="PDF" onclick="exportData('pdf')"><i
                                        class="fa-solid fa-file-pdf"></i></a>

                                <a class="ex-xls" title="Excel" onclick="exportData('excel')"><i
                                        class="fa-solid fa-file-excel"></i></a>

                                <a class="ex-xls" title="All Excel" onclick="exportData('all')"><i
                                        class="fa-solid fa-file-excel"></i></a>
                            </div>
                        </div>

                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">

                            <!-- Filters -->
                            <div class="panel-heading">
                                <div class="row">
                                    <form name="search" onsubmit="return false;">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1"><input type="date" id="from_date"
                                                        class="form-control" onchange="load_data('',0)"></div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1"><input type="date" id="to_date"
                                                        class="form-control" onchange="load_data('',0)"></div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select id="slctorg" class="form-control select2"
                                                        onchange="load_data('',0)">
                                                        <option value="">--Select Organisation--</option>
                                                        <?php
                                                        $q = mysqli_query($con, "SELECT `id`,`organisation` FROM `prj_organisation` ORDER BY `organisation` ASC");
                                                        while ($r = mysqli_fetch_object($q)) {
                                                            echo '<option value="' . $r->id . '">' . htmlspecialchars($r->organisation) . '</option>';
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select id="projectnm" class="form-control select2"
                                                        onchange="load_data('',0)">
                                                        <option value="">--Select Project--</option>
                                                        <?php
                                                        $q = mysqli_query($con, "SELECT `id`,`pname` FROM `prj_project` ORDER BY `pname` ASC");
                                                        while ($r = mysqli_fetch_object($q)) {
                                                            echo '<option value="' . $r->id . '">' . htmlspecialchars($r->pname) . '</option>';
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select id="subprojectid" class="form-control select2"
                                                        onchange="load_data('',0)">
                                                        <option value="">--Select Sub Project--</option>
                                                        <?php
                                                        $q = mysqli_query($con, "SELECT `id`,`spname` FROM `prj_subproject` ORDER BY `spname` ASC");
                                                        while ($r = mysqli_fetch_object($q)) {
                                                            echo '<option value="' . $r->id . '">' . htmlspecialchars($r->spname) . '</option>';
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select id="created_by" class="form-control select2"
                                                        onchange="load_data('',0)">
                                                        <option value="">--CREATED BY--</option>
                                                        <?php echo getallEmployeeselectOption($con); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="input-group mb-1 custom-search-form">
                                                    <input type="text" id="search_input_all"
                                                        placeholder="Search req no, debtor, project.."
                                                        class="form-control" onkeyup="load_data('',0);">
                                                    <span class="input-group-btn"><button class="btn btn-primary"
                                                            type="button" onclick="load_data('',0)"><i
                                                                class="fa fa-search"></i></button></span>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="num_rows mb-1">
                                                    <select class="form-control select2" id="maxRows"
                                                        onchange="load_data('',0)">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="5000">Show ALL Rows</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="pull-right col_filter_wrap">
                                                    <a class="btn btn-bitbucket mr-2 pull-left"
                                                        onclick="window.location.reload();"><i
                                                            class="fa-duotone fa-arrows-rotate"></i></a>
                                                    <!-- Column hide / unhide (opens only on click) -->
                                                    <span class="pull-left table_filtericon" style="cursor:pointer;">
                                                        <i class="fa fa-filter btn btn-success form-control"
                                                            aria-hidden="true"></i>
                                                    </span>
                                                    <div class="table_column_filter">
                                                        <div class="toggles"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Table -->
                            <div class="panel-body p-0" id="resultDetails">
                                <div class="table-responsive">
                                    <table class="table table-bordered w-100" id="listing_tab">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="th_sl" class="text-center">SL.NO</th>
                                                <th id="th_org" class="text-center">Organisation</th>
                                                <th id="th_debtor" class="text-center">Debtor</th>
                                                <th id="th_req" class="text-center">Req. No.</th>
                                                <th id="th_project" class="text-center">Project</th>
                                                <th id="th_subproject" class="text-center">Sub Project</th>
                                                <th id="th_old_accno" class="text-center">Old Account No</th>
                                                <th id="th_old_bank" class="text-center">Old Bank Name</th>
                                                <th id="th_old_branch" class="text-center">Old Branch</th>
                                                <th id="th_old_ifsc" class="text-center">Old IFSC</th>
                                                <th id="th_new_accno" class="text-center">New Account No</th>
                                                <th id="th_new_bank" class="text-center">New Bank Name</th>
                                                <th id="th_new_branch" class="text-center">New Branch</th>
                                                <th id="th_new_ifsc" class="text-center">New IFSC</th>
                                                <th id="th_cby" class="text-center">Created By</th>
                                                <th id="th_created_on" class="text-center">Created On</th>
                                                <th id="th_status" class="text-center">Status</th>
                                                <th id="th_stage" class="text-center">Status Details</th>
                                                <th id="th_remark" class="text-center">Stage Remark</th>
                                                <th id="th_act" class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody id="all_data"></tbody>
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

<?php require_once('../../../new_footer.php'); ?>

<script>
    // header id => sort expression (Operations is not sortable)
    var sortMap = {
        th_sl: 'x.id',
        th_org: 'o.organisation',
        th_debtor: 'c.<?= $cust_col; ?>',
        th_req: 'x.req_no',
        th_project: 'p.pname',
        th_subproject: 'sp.spname',
        th_old_accno: 'x.old_account_no',
        th_old_bank: 'x.old_banknm',
        th_old_branch: 'x.old_branchnam',
        th_old_ifsc: 'x.old_domtic_ifsc',
        th_new_accno: 'x.new_account_no',
        th_new_bank: 'x.new_banknm',
        th_new_branch: 'x.new_branchnam',
        th_new_ifsc: 'x.new_domtic_ifsc',
        th_cby: 'a.fullname',
        th_created_on: 'x.created_date',
        th_status: 'x.status',
        th_stage: 'x.stage_no',
        th_remark: '(SELECT h.remark FROM debtor_bank_details_history h WHERE h.dd_id = x.id ORDER BY h.id DESC LIMIT 1)'
    };

    var hiddenCols = {};   // column index => true when hidden
    var exportQuery = '';   // last query used by the listing (used by PDF / Excel / All Excel)

    $(function () {
        // from/to date validation
        $('#from_date').on('change', function () { $('#to_date').attr('min', $(this).val()); });
        $('#to_date').on('change', function () { $('#from_date').attr('max', $(this).val()); });

        // ---- column hide / unhide ----
        var html = '<label><input type="checkbox" value="all" checked><span>All</span></label>';
        $('#listing_tab thead th').each(function (i) {
            html += '<label><input type="checkbox" class="colchk" value="' + i + '" checked><span>' + $.trim($(this).text()) + '</span></label>';
        });
        $('.table_column_filter .toggles').html(html);

        $('.table_filtericon').on('click', function (e) {
            e.stopPropagation();
            $('.table_column_filter').toggleClass('open');
        });
        $('.table_column_filter').on('click', function (e) { e.stopPropagation(); });
        $(document).on('click', function () { $('.table_column_filter').removeClass('open'); });

        $('.table_column_filter .toggles').on('change', 'input[type=checkbox]', function () {
            if (this.value === 'all') {
                var on = this.checked;
                $('.colchk').prop('checked', on);
                $('.colchk').each(function () { hiddenCols[this.value] = !on; });
            } else {
                hiddenCols[this.value] = !this.checked;
                $('.toggles input[value=all]').prop('checked', $('.colchk:not(:checked)').length === 0);
            }
            applyCols();
        });

        // ---- sorting (click on header) ----
        $('#listing_tab thead th').each(function () {
            if (sortMap[this.id]) $(this).addClass('sorting');
        });
        $('#listing_tab thead th').on('click', function () {
            if (!sortMap[this.id]) return;
            var d = $(this).hasClass('desc');
            $('#listing_tab th').removeClass('asc desc');
            $(this).addClass(d ? 'asc' : 'desc');
            load_data('', 0);
        });

        // remember page number per tab
        load_data(sessionStorage.getItem('approve_debtor_bank_<?= $lo_type; ?>') || 0, 0);
    });

    // keep hidden columns hidden after every reload of the table body
    function applyCols() {
        $('#listing_tab tr').each(function () {
            var cells = $(this).children();
            if (cells.length < 2) return;          // "No data" / "Loading" rows
            cells.each(function (i) { $(this).toggle(!hiddenCols[i]); });
        });
    }

    function sqlEsc(v) { return v.replace(/\\/g, '\\\\').replace(/'/g, "\\'"); }

    function load_data(current, start) {
        sessionStorage.setItem('approve_debtor_bank_<?= $lo_type; ?>', current);

        var query = <?= json_encode($res); ?>;
        var from = $('#from_date').val(), to = $('#to_date').val();
        var created_by = $('#created_by').val();
        var org = $('#slctorg').val(), prj = $('#projectnm').val(), sub = $('#subprojectid').val();
        var s = sqlEsc($('#search_input_all').val().trim());

        // filters
        if (from && to) query += " AND DATE(x.created_date) BETWEEN '" + from + "' AND '" + to + "'";
        else if (from) query += " AND DATE(x.created_date) >= '" + from + "'";
        else if (to) query += " AND DATE(x.created_date) <= '" + to + "'";

        if (created_by) query += " AND x.created_by = '" + created_by + "'";
        if (org) query += " AND <?= $org_expr; ?> = '" + org + "'";
        if (prj) query += " AND <?= $prj_expr; ?> = '" + prj + "'";
        if (sub) query += " AND <?= $sub_expr; ?> = '" + sub + "'";

        // search: req no, debtor, org, project, sub project, created by, account no, bank, IFSC, date
        if (s) {
            var like = "LIKE LOWER('%" + s + "%')";
            query += " AND ("
                + "LOWER(x.req_no) " + like
                + " OR LOWER(c.<?= $cust_col; ?>) " + like
                + " OR LOWER(o.organisation) " + like
                + " OR LOWER(p.pname) " + like
                + " OR LOWER(sp.spname) " + like
                + " OR LOWER(a.fullname) " + like
                + " OR LOWER(x.old_account_no) " + like
                + " OR LOWER(x.new_account_no) " + like
                + " OR LOWER(x.old_banknm) " + like
                + " OR LOWER(x.new_banknm) " + like
                + " OR LOWER(x.old_domtic_ifsc) " + like
                + " OR LOWER(x.new_domtic_ifsc) " + like
                + " OR DATE_FORMAT(x.created_date,'%d-%m-%Y') LIKE '%" + s + "%')";
        }

        // sorting
        var th = $('#listing_tab th.asc, #listing_tab th.desc').first();
        var col = th.length ? sortMap[th.attr('id')] : '';
        query += col ? " ORDER BY " + col + (th.hasClass('asc') ? " ASC" : " DESC") + ", x.id DESC" : " ORDER BY x.id DESC";

        exportQuery = query;   // <<< saved for export

        var colCount = $('#listing_tab thead th').length;

        $.ajax({
            url: 'approve_debtor_bank_details_ajax.php',
            method: 'POST',
            data: { query: query, page: current, limit: $('#maxRows').val(), pg_type: $('#lo_type').val(), start: start },
            beforeSend: function () { $('#all_data').html('<tr><td colspan="' + colCount + '" class="text-center">Loading...</td></tr>'); },
            success: function (data) {
                try {
                    var obj = JSON.parse(data);
                    $('#all_data').html(obj.tbl);
                    $('#rows_count').html(obj.pgHtml);
                    applyCols();
                } catch (e) {
                    $('#all_data').html('<tr><td colspan="' + colCount + '" style="color:red;text-align:left;">' + data + '</td></tr>');
                }
            },
            error: function (xhr) {
                $('#all_data').html('<tr><td colspan="' + colCount + '" style="color:red;text-align:left;">Error ' + xhr.status + ': ' + xhr.responseText + '</td></tr>');
            }
        });
    }
    function navPage(current) { load_data(current, 0); }
</script>
<script type="text/javascript">
    var lo_type = "<?= $lo_type; ?>";
    var module_dtls = "master_fin/customer/debtor_bank_details/approve_debtor_bank_details.php?type=" + lo_type;
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";

    function allActivity(action) {
        $.ajax({
            url: '<?= SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
            method: 'POST',
            data: {
                module: "Finance",
                sub_module: "Amendment",
                sub_sub_module: "Debtor Bank Details",
                sub_sub_module2: "Approve Debtor Bank Details",
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid
            }, 
            success: function (r) { console.log('All Activity logged:', r); },
            error: function (xhr, s, e) { console.error('All Activity AJAX error:', e); }
        });
    }
    // mode: pdf | excel (visible columns) | all (all columns)
    function exportData(mode) {
        var files = { pdf: 'approve_debtor_bank_details_pdf.php', excel: 'approve_debtor_bank_details_excel.php', all: 'approve_debtor_bank_details_all_excel.php' };
        var cols = [];
        $('.colchk').each(function () { if (this.checked) cols.push(this.value); });

        var f = $('<form method="post" action="' + files[mode] + '"></form>');
        if (mode === 'pdf') f.attr('target', '_blank');
        f.append($('<input type="hidden" name="query">').val(exportQuery));
        f.append($('<input type="hidden" name="cols">').val(cols.join(',')));
        f.append($('<input type="hidden" name="pg_type">').val(lo_type));   // pending tab filters by current approver
        $('body').append(f);
        f.submit();
        f.remove();
    }
</script>