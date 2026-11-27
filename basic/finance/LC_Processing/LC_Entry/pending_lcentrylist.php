<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', 1);

include('../../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'] ?? 0;

/* ─────────────────────────────────────────────
   Force default tab — no empty state
   ───────────────────────────────────────────── */
$ttype = $_GET['tab_t'] ?? 'approve_pending_list';
?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<link rel="stylesheet" href="table_style_newDesign.css">

<title>Pending LC Entry List : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <?php
                                $apvtb   = ($ttype === 'approve_pending_list') ? 'active' : '';
                                $holdtab = ($ttype === 'hold_list')            ? 'active' : '';

                                /* Resolve menu id — fail closed if missing */
                                $pending_menuurl = 'finance/LC_Processing/LC_Entry/pending_lcentrylist.php';
                                $pending_menuid  = (int) getMenuById($con, $pending_menuurl);

                                if ($pending_menuid > 0) {
                                    $pending_count = gettotal_pendingcount(
                                        $con,
                                        'fin_lce',
                                        'aprv_status',
                                        'stage_no',
                                        $pending_menuid,
                                        'subprj_id',
                                        'created_by',
                                        'fin_lce_aprv',
                                        '',
                                        '',
                                        'fin_lce_aprv',
                                        'lce_id',
                                        'aprvr_id',
                                        'check_status',
                                        'id',
                                        'amnt',
                                        'aprvr_stg',
                                        'orgid',
                                        'group_id'
                                    );
                                    $pcount = (!empty($pending_count[0]) && $pending_count[0] > 0) ? (int) $pending_count[0] : 0;
                                } else {
                                    error_log('pending_lcentrylist: getMenuById returned 0 for [' . $pending_menuurl . ']');
                                    $pcount = 0;
                                }

                                /* Hold count — only my holds */
                                $hold_lce = mysqli_query($con, "
                                    SELECT COUNT(a.id) AS myhold_lce
                                    FROM fin_lce a
                                    INNER JOIN fin_lce_aprv b ON a.id = b.lce_id
                                    WHERE a.aprv_status = 4
                                      AND b.check_status = 4
                                      AND b.aprvr_id = '" . (int) $sessionid . "'
                                ");
                                $tot_hold_lce = $hold_lce ? mysqli_fetch_object($hold_lce) : null;
                                $hold_count   = $tot_hold_lce ? (int) $tot_hold_lce->myhold_lce : 0;
                                ?>

                                <li class="<?= $apvtb ?>">
                                    <a href="pending_lcentrylist.php?tab_t=approve_pending_list">Pending
                                        <span class="badge badge-pill badge-primary"><?= $pcount ?></span>
                                    </a>
                                </li>
                                <li class="<?= $holdtab ?>">
                                    <a href="pending_lcentrylist.php?tab_t=hold_list">Hold
                                        <span class="badge badge-pill badge-primary"><?= $hold_count ?></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Pending LC Entry List</h5>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" onclick="downloadPdfLC()" title="Download PDF">
                                    <i class="fa-solid fa-file-pdf fa-lg" style="color:#c12f2f;"></i>
                                </a>
                                <a class="btn btn-social-icon" onclick="load_data('', '', 999)" title="Download Excel with all fields">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                                </a>
                                <a class="btn btn-social-icon" onclick="load_data('', '', 99)" title="Download Excel">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:#28c76f;"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="fdate" class="form-control" id="fdate" placeholder="From Date" oninput="handleDateSelection()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="edate" class="form-control" id="todate" placeholder="To Date" oninput="handleDateSelection()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="slctorg" id="slctorg" class="form-control select2" onChange="load_data('', 0,'')">
                                                            <option value="">Select Organisation</option>
                                                            <?php
                                                            $slctqry = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE status='1' ORDER BY organisation ASC");
                                                            while ($fo = mysqli_fetch_object($slctqry)) { ?>
                                                                <option value="<?= $fo->id ?>"><?= htmlspecialchars($fo->organisation) ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="lcnum" id="lcnum" class="form-control select2" onChange="load_data('', 0,'')">
                                                            <option value="">Select LC Number</option>
                                                            <?php
                                                            $slctqry = mysqli_query($con, "SELECT DISTINCT lcnum FROM fin_lce WHERE lcnum != '' ORDER BY lcnum ASC");
                                                            while ($f = mysqli_fetch_object($slctqry)) { ?>
                                                                <option value="<?= htmlspecialchars($f->lcnum) ?>"><?= htmlspecialchars($f->lcnum) ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="amount" id="amount" class="form-control select2" onChange="load_data('', 0,'')">
                                                            <option value="">Select Amount</option>
                                                            <?php
                                                            $slctqry = mysqli_query($con, "SELECT DISTINCT amnt FROM fin_lce ORDER BY amnt ASC");
                                                            while ($f = mysqli_fetch_object($slctqry)) { ?>
                                                                <option value="<?= $f->amnt ?>"><?= $f->amnt ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="crted_by" id="crted_by" class="form-control select2" onChange="load_data('', 0,'')">
                                                            <option value="">Select Created By</option>
                                                            <?php
                                                            $slctqry = mysqli_query($con, "SELECT DISTINCT a.created_by, c.fullname FROM fin_lce a INNER JOIN mstr_emp c ON a.created_by = c.id ORDER BY c.fullname ASC");
                                                            while ($f = mysqli_fetch_object($slctqry)) { ?>
                                                                <option value="<?= $f->created_by ?>"><?= htmlspecialchars($f->fullname) ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="bank_nm" id="bank_nm" class="form-control select2" onChange="load_data('', 0,'')">
                                                            <option value="">Select Issuing Bank</option>
                                                            <?php
                                                            $slctqry = mysqli_query($con, "SELECT DISTINCT x.id,
                                                                CASE
                                                                    WHEN z.fin_inst_type = 'Bank'         THEN (SELECT bankname FROM fin_bankname WHERE id = z.bank_nbfc_id)
                                                                    WHEN z.fin_inst_type = 'NBFC/Others'  THEN (SELECT nbfcname FROM fin_nbfc WHERE id = z.bank_nbfc_id)
                                                                END AS bank_name
                                                                FROM fin_lclimit x
                                                                LEFT JOIN fin_loan_sanction z ON (x.sanctionID = z.id AND x.orgid = z.org_id)
                                                                WHERE x.status='1' AND z.status='1'
                                                                ORDER BY bank_name ASC");
                                                            while ($f = mysqli_fetch_object($slctqry)) {
                                                                if (!empty($f->bank_name)) { ?>
                                                                    <option value="<?= $f->id ?>"><?= htmlspecialchars($f->bank_name) ?></option>
                                                                <?php }
                                                            } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search" onkeyup="load_data('', 0,'')">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" onClick="load_data('', 0,'')">
                                                                <i class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-2 col-xs-5" style="padding:0 0 0 5px;margin:0 0 1px 0;">
                                                    <div class="num_rows">
                                                        <select class="form-control" name="state" id="maxRows" onchange="load_data(1,'','')">
                                                            <option value="10"  <?= ($_SESSION['maxRow'] ?? '') == '10'  ? 'selected' : '' ?>>10</option>
                                                            <option value="25"  <?= ($_SESSION['maxRow'] ?? '') == '25'  ? 'selected' : '' ?>>25</option>
                                                            <option value="50"  <?= ($_SESSION['maxRow'] ?? '') == '50'  ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['maxRow'] ?? '') == '100' ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['maxRow'] ?? '') == '200' ? 'selected' : '' ?>>200</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3 mt-1">
                                                    <input type="button" value="Clear" class="btn btn-success form-control" onclick="srclear()">
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="table-responsive" style="max-height:589px;margin-bottom:6px;">
                                    <table class="table table-striped table-bordered table-hover w-100" id="LCsEntlst" style="overflow-x:auto;">
                                        <thead class="bg-dark" style="position:sticky;top:0;z-index:1;">
                                            <tr>
                                                <th class="text-center" id="sl">Sl. No.</th>
                                                <th class="text-center" id="reqno">REQ No.</th>
                                                <th class="text-center" id="lcn">LC Number</th>
                                                <th class="text-center" id="amnt">Amount</th>
                                                <th class="text-center" id="isud">Issue Date</th>
                                                <th class="text-center" id="lshd">Last Shipment Date</th>
                                                <th class="text-center" id="expd">Expiry Date</th>
                                                <th class="text-center" id="crday">Credit Days</th>
                                                <th class="text-center" id="isub">Issuing Bank</th>
                                                <th class="text-center" id="acno">Acc No.</th>
                                                <th class="text-center" id="clint">Client</th>
                                                <th class="text-center" id="cred">Created By</th>
                                                <th class="text-center" id="sts">Status</th>
                                                <th class="text-center" id="std">Status Details</th>
                                                <th class="text-center" id="apt">Approval Type</th>
                                                <th class="text-center" id="actn">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        /* ─────────────────────────────────────────
                                           Base query — filtered by tab
                                           ───────────────────────────────────────── */
                                        $query = '';

                                        if ($ttype === 'approve_pending_list') {
                                            $query = "SELECT x.*, y.`organisation`,
                                                CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name`
                                                     WHEN a.`purpose` = 'Vendor'   THEN v.`vendor_name` END AS party_name,
                                                a.`lcrno`, c.`fullname`
                                                FROM `fin_lce` x
                                                LEFT JOIN `fin_lcr`              a ON x.`lcrreqnum` = a.`id`
                                                LEFT JOIN `prj_supplier`         s ON x.`partyid`   = s.`id` AND a.`purpose` = 'Supplier'
                                                LEFT JOIN `prj_vendor`           v ON x.`partyid`   = v.`id` AND a.`purpose` = 'Vendor'
                                                LEFT JOIN `prj_organisation`     y ON x.`orgid`     = y.`id`
                                                LEFT JOIN `mstr_emp`             c ON x.`created_by` = c.`id`
                                                WHERE x.`status` = '1'
                                                  AND x.`aprv_status` IN ('0','2')";
                                        } elseif ($ttype === 'hold_list') {
                                            $query = "SELECT x.*, y.`organisation`,
                                                CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name`
                                                     WHEN a.`purpose` = 'Vendor'   THEN v.`vendor_name` END AS party_name,
                                                a.`lcrno`, c.`fullname`
                                                FROM `fin_lce` x
                                                LEFT JOIN `fin_lcr`              a ON x.`lcrreqnum` = a.`id`
                                                LEFT JOIN `prj_supplier`         s ON x.`partyid`   = s.`id` AND a.`purpose` = 'Supplier'
                                                LEFT JOIN `prj_vendor`           v ON x.`partyid`   = v.`id` AND a.`purpose` = 'Vendor'
                                                LEFT JOIN `prj_organisation`     y ON x.`orgid`     = y.`id`
                                                LEFT JOIN `mstr_emp`             c ON x.`created_by` = c.`id`
                                                WHERE x.`aprv_status` = '4'
                                                  AND EXISTS (
                                                      SELECT 1 FROM `fin_lce_aprv` h
                                                      WHERE h.`lce_id`      = x.`id`
                                                        AND h.`check_status` = 4
                                                        AND h.`aprvr_id`     = '" . (int) $sessionid . "'
                                                  )";
                                        } else {
                                            /* Fail closed — unknown tab shows nothing */
                                            $query = "SELECT x.*, y.`organisation`,
                                                      NULL AS party_name, NULL AS lcrno, NULL AS fullname
                                                      FROM `fin_lce` x
                                                      LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id`
                                                      WHERE 1 = 0";
                                        }
                                        ?>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                    <div id="table_rows"></div>
                                </div>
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
    /* ─────────────────────────────────────────────
       Helpers
       ───────────────────────────────────────────── */
    function srclear() {
        $("#fdate, #todate, #altbsurch").val("");
        $("#slctorg, #lcnum, #amount, #crted_by, #bank_nm").val("").trigger("change");
        load_data('', 0, '');
    }

    function handleDateSelection() {
        load_data('', 0, '');
    }

    /* ─────────────────────────────────────────────
       Query builder — used by table AND exports
       so all three stay in sync
       ───────────────────────────────────────────── */
    function buildExportQuery() {
        var query = <?= json_encode($query) ?>;

        var fdt        = $('#fdate').val();
        var tdt        = $('#todate').val();
        var org        = $('#slctorg').val();
        var lcnum      = $('#lcnum').val();
        var amount     = $('#amount').val();
        var created_by = $('#crted_by').val();
        var bank_nm    = $('#bank_nm').val();
        var altbsurch  = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.`issudt` AS DATE) >= '" + fdt + "' AND CAST(x.`issudt` AS DATE) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND CAST(x.`issudt` AS DATE) >= '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND CAST(x.`issudt` AS DATE) <= '" + tdt + "'";
        }

        if (org != '')        query += " AND x.`orgid` = '" + org + "'";
        if (lcnum != '')      query += " AND x.`lcnum` = '" + lcnum + "'";
        if (amount != '')     query += " AND x.`amnt` = '" + amount + "'";
        if (created_by != '') query += " AND x.`created_by` = '" + created_by + "'";
        if (bank_nm != '')    query += " AND x.`issuebank` = '" + bank_nm + "'";

        if (altbsurch != '') {
            var s = altbsurch.trim().replace(/\\/g, "\\\\").replace(/'/g, "\\'");
            query += " AND (" +
                "x.`lcnum` LIKE '%" + s + "%' " +
                "OR a.`lcrno` LIKE '%" + s + "%' " +
                "OR y.`organisation` LIKE '%" + s + "%' " +
                "OR c.`fullname` LIKE '%" + s + "%' " +
                "OR x.`amnt` LIKE '%" + s + "%' " +
                "OR x.`cday` LIKE '%" + s + "%' " +
                "OR s.`supplier_name` LIKE '%" + s + "%' " +
                "OR v.`vendor_name` LIKE '%" + s + "%' " +
                "OR DATE_FORMAT(x.`issudt`, '%d-%m-%Y') LIKE '%" + s + "%' " +
                "OR DATE_FORMAT(x.`exprdt`, '%d-%m-%Y') LIKE '%" + s + "%' " +
                "OR DATE_FORMAT(x.`lstshipmntdt`, '%d-%m-%Y') LIKE '%" + s + "%' " +
                "OR EXISTS (SELECT 1 FROM `lclimitentry_type` lt " +
                "   WHERE lt.`limits` = x.`limits_type` " +
                "     AND lt.`fin_lclimit_id` = x.`issuebank` " +
                "     AND lt.`account_no` LIKE '%" + s + "%') " +
                "OR EXISTS (SELECT 1 FROM `lclimitentry_type` lt2 " +
                "   INNER JOIN `fin_bankaccount` ba ON ba.`id` = lt2.`fin_bankacc_id` " +
                "       AND ba.`orgid` = x.`orgid` AND ba.`status` = '1' " +
                "   WHERE lt2.`limits` = x.`limits_type` " +
                "     AND lt2.`fin_lclimit_id` = x.`issuebank` " +
                "     AND (lt2.`account_no` IS NULL OR lt2.`account_no` = '') " +
                "     AND ba.`accntnum` LIKE '%" + s + "%')" +
                ")";
        }

        query += " ORDER BY x.`id` DESC";
        return query;
    }

    /* ─────────────────────────────────────────────
       Main loader
       ───────────────────────────────────────────── */
    function load_data(current, start, caltype) {
        var limit   = $('#maxRows').val();
        var pg_type = "<?= $ttype ?>";

        if (start === "") {
            start = "<?php echo $_SESSION['pgNum'] ?? 1; ?>";
        }

        var query = buildExportQuery();

        /* Keep the latest query for the PDF button */
        window.lcPdfQuery = query;

        /* ── Excel ── */
        if (caltype == '99' || caltype == '999') {
            if (caltype == '99')       allActivity("Excel Data");
            else if (caltype == '999') allActivity("All Excel Data");

            var form = document.createElement('form');
            form.action = 'LCtblExcelAjax.php';
            form.method = 'POST';

            var q1 = document.createElement('input'); q1.type = 'hidden'; q1.name = 'query'; q1.value = query;
            var q2 = document.createElement('input'); q2.type = 'hidden'; q2.name = 'type';  q2.value = caltype;
            form.appendChild(q1);
            form.appendChild(q2);

            document.body.appendChild(form);
            form.submit();
            setTimeout(function () { document.body.removeChild(form); }, 1000);
            return;
        }

        /* ── Table ── */
        $.ajax({
            url: "LCtblDataAjax.php",
            method: "POST",
            data: {
                query:   query,
                page:    current,
                limit:   limit,
                start:   start,
                pageNam: 'lc_entry',
                pg_type: pg_type
            },
            beforeSend: function () {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?= SITE_URL ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function (data) {
                try {
                    var obj = jQuery.parseJSON(data);
                    $('tbody').html(obj['tbl']);
                    $('#table_rows').html(obj['pgHtml']);
                } catch (e) {
                    console.error('LCtblDataAjax parse failed:', e, data);
                }
            },
            error: function (xhr, status, err) {
                console.error('LCtblDataAjax request failed:', status, err, xhr.responseText);
            }
        });
    }

    /* ─────────────────────────────────────────────
       PDF button
       ───────────────────────────────────────────── */
    function downloadPdfLC() {
        if (!window.lcPdfQuery || window.lcPdfQuery.trim() === '') {
            alert('Please wait for the LC list to load, then try again.');
            return;
        }

        allActivity("PDF Data");

        var form = document.createElement('form');
        form.method = 'POST';
        form.action = 'LCtblPDFAjax.php';
        form.target = '_blank';

        var q = document.createElement('input');
        q.type = 'hidden'; q.name = 'query'; q.value = window.lcPdfQuery;

        var t = document.createElement('input');
        t.type = 'hidden'; t.name = 'tab'; t.value = "<?= $ttype ?>";

        form.appendChild(q);
        form.appendChild(t);

        document.body.appendChild(form);
        form.submit();
        setTimeout(function () { document.body.removeChild(form); }, 1000);
    }

    /* ─────────────────────────────────────────────
       Activity logger
       ───────────────────────────────────────────── */
    var module          = "Finance";
    var sub_module      = "LC Processing";
    var sub_sub_module  = "LC Entry";
    var sub_sub_module2 = "Pending LC Entry List";
    var module_dtls     = "finance/LC_Processing/pending_lcentrylist.php";
    var sessionid       = "<?= (int) $sessionid ?>";
    var ip_address      = "<?= $_SERVER['REMOTE_ADDR'] ?>";
    var activity_url    = "<?= SITE_URL ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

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
            },
            success: function (response) { console.log("All Activity:", response); },
            error: function (xhr, status, error) { console.error("All Activity error:", error); }
        });
    }

    /* ─────────────────────────────────────────────
       Pagination + init + sorting
       ───────────────────────────────────────────── */
    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function () {
        load_data();
        $('#LCsEntlst th').addClass('sorting');
    });

    $('#LCsEntlst th').on("click", function () {
        if ($(this).hasClass("desc")) {
            $('#LCsEntlst th').removeClass('desc').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#LCsEntlst th').removeClass('desc').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
</script>
</body>
</html>