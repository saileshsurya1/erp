<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once "../../erp_reports/all_activity/function.php";

$sessionid = $_SESSION['ERP_SESS_ID'];
$lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'my';

// Current page file name (used for tab links) - works for any file name
$current_page = basename($_SERVER['PHP_SELF']);

// Support old tab name if used elsewhere
if ($lo_type == 'my_tab') {
    $lo_type = 'my';
}

function rentCount($con, $cond)
{
    $rs = mysqli_query(
        $con,
        "SELECT COUNT(x.id) AS cnt
         FROM rent_entry_details x
         WHERE x.is_renew = '0' " . $cond
    );

    if (!$rs) {
        return 0;
    }

    $row = mysqli_fetch_object($rs);
    return $row ? (int)$row->cnt : 0;
}

$mine = " AND x.created_by = '" .
    mysqli_real_escape_string($con, $sessionid) . "' ";

// All tab names and their corresponding conditions
$status_map = [
    'my'         => ['label' => 'All',      'cond' => ''],
    'my_approve' => ['label' => 'Approved', 'cond' => " AND x.ent_status = '1' "],
    'my_pending' => ['label' => 'Pending',  'cond' => " AND x.ent_status IN ('0','2') "],
    'my_recheck' => ['label' => 'Recheck',  'cond' => " AND x.ent_status = '3' "],
    'my_hold'    => ['label' => 'Hold',     'cond' => " AND x.ent_status = '4' "],
    'my_reject'  => ['label' => 'Reject',   'cond' => " AND x.ent_status = '6' "]
];

$tabs = [];

foreach ($status_map as $key => $st) {
    $tabs[$key] = [
        'label'       => $st['label'],
        'header'      => 'My Rent Details',
        'badge_count' => rentCount($con, $st['cond'] . $mine),
        'query_cond'  => $st['cond'] . $mine
    ];
}

// Default to My / All if an invalid tab is selected
if (!isset($tabs[$lo_type])) {
    $lo_type = 'my';
}

$current_tab = $lo_type;

$res = "SELECT
            x.*,
            y.companynm,
            z.organisation,
            a.pname,
            b.spname,
            c.fullname
        FROM rent_entry_details x
        LEFT JOIN prj_creditor y ON x.owner_id = y.id
        LEFT JOIN prj_organisation z ON x.org_id = z.id
        LEFT JOIN prj_project a ON x.prj_id = a.id
        LEFT JOIN prj_subproject b ON x.sp_id = b.id
        LEFT JOIN mstr_emp c ON x.created_by = c.id
        WHERE x.is_renew = '0' "
        . $tabs[$current_tab]['query_cond'];

$page_title = $tabs[$current_tab]['header'];
?>

<title><?php echo htmlspecialchars($page_title); ?></title>

<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="list.css">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">

                <div class="panel tabbed-panel panel-info">

                    <div class="panel-heading clearfix p-0">

                        <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 pull-left">
                            <ul class="nav nav-tabs" id="tab">

                                <?php foreach ($tabs as $key => $tab) { ?>
                                    <li class="<?php echo ($current_tab === $key) ? 'active' : ''; ?>">
                                        <a href="<?php echo htmlspecialchars($current_page); ?>?lo_type=<?php echo urlencode($key); ?>">
                                            <?php echo htmlspecialchars($tab['label']); ?>
                                            <span class="badge"><?php echo $tab['badge_count']; ?></span>
                                        </a>
                                    </li>
                                <?php } ?>

                            </ul>
                        </div>

                        <input type="hidden"
                               name="lo_type"
                               id="lo_type"
                               value="<?php echo htmlspecialchars($lo_type, ENT_QUOTES); ?>">

                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">
                                <?php echo htmlspecialchars($page_title); ?>
                            </h4>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">

                                <a onclick="downloadFile('mngrentdtls_all_excel.php', 'Rent_Details_all_Excel.csv', {}, 'Download All Excel');"
                                   class="btn btn-social-icon"
                                   data-toggle="tooltip"
                                   data-placement="top"
                                   title="Download Excel with all field">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg"
                                       style="color: #28c76f;"></i>
                                </a>

                                <a onclick="downloadFile('mngrentdtls_list_excel.php', 'Rent_Details_Excel.csv', {}, 'Download Excel');"
                                   class="btn btn-social-icon"
                                   data-toggle="tooltip"
                                   data-placement="top"
                                   title="Download Excel">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg"
                                       style="color: #28c76f;"></i>
                                </a>

                                <a href="add_rent_dtls.php"
                                   class="btn btn-primary btn-xs fw-bolder">
                                    Add Rent Details
                                </a>

                            </div>
                        </div>

                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">

                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="from_date">Created From</label>
                                                    <input type="date"
                                                           name="from_date"
                                                           id="from_date"
                                                           class="form-control"
                                                           oninput="handleDateSelection()">
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="to_date">Created To</label>
                                                    <input type="date"
                                                           name="to_date"
                                                           id="to_date"
                                                           class="form-control"
                                                           oninput="handleDateSelection()">
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="rent_code">Rent Code:</label>
                                                    <select name="rent_code"
                                                            class="form-control select2"
                                                            id="rent_code"
                                                            onchange="load_data('', 0)">
                                                        <option value="">Select Rent Code</option>

                                                        <?php
                                                        $q = mysqli_query(
                                                            $con,
                                                            "SELECT DISTINCT f.rent_code
                                                             FROM rent_entry_details f
                                                             WHERE f.is_renew = '0'
                                                             AND f.rent_code IS NOT NULL
                                                             AND f.rent_code <> ''
                                                             ORDER BY f.rent_code"
                                                        );

                                                        while ($r = mysqli_fetch_object($q)) {
                                                        ?>
                                                            <option value="<?php echo htmlspecialchars($r->rent_code); ?>">
                                                                <?php echo htmlspecialchars($r->rent_code); ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="owner_id">Owner:</label>
                                                    <select name="owner_id"
                                                            class="form-control select2"
                                                            id="owner_id"
                                                            onchange="load_data('', 0)">
                                                        <option value="">Select Owner</option>

                                                        <?php
                                                        $q = mysqli_query(
                                                            $con,
                                                            "SELECT DISTINCT y.id, y.companynm
                                                             FROM rent_entry_details f
                                                             INNER JOIN prj_creditor y ON f.owner_id = y.id
                                                             WHERE f.is_renew = '0'
                                                             ORDER BY y.companynm"
                                                        );

                                                        while ($r = mysqli_fetch_object($q)) {
                                                        ?>
                                                            <option value="<?php echo $r->id; ?>">
                                                                <?php echo htmlspecialchars($r->companynm); ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="orgn">Organisation:</label>
                                                    <select name="org"
                                                            id="orgn"
                                                            class="form-control select2"
                                                            onchange="load_data('', 0)">
                                                        <option value="">Select Organisation</option>

                                                        <?php
                                                        $q = mysqli_query(
                                                            $con,
                                                            "SELECT DISTINCT m.id, m.organisation
                                                             FROM rent_entry_details f
                                                             INNER JOIN prj_organisation m ON f.org_id = m.id
                                                             WHERE f.is_renew = '0'
                                                             ORDER BY m.organisation"
                                                        );

                                                        while ($r = mysqli_fetch_object($q)) {
                                                        ?>
                                                            <option value="<?php echo $r->id; ?>">
                                                                <?php echo htmlspecialchars($r->organisation); ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="project">Project Name:</label>
                                                    <select name="project"
                                                            id="project"
                                                            class="form-control select2"
                                                            onchange="load_data('', 0)">
                                                        <option value="">Select Project Name</option>

                                                        <?php
                                                        $q = mysqli_query(
                                                            $con,
                                                            "SELECT DISTINCT m.id, m.pname
                                                             FROM rent_entry_details f
                                                             INNER JOIN prj_project m ON f.prj_id = m.id
                                                             WHERE f.is_renew = '0'
                                                             ORDER BY m.pname"
                                                        );

                                                        while ($r = mysqli_fetch_object($q)) {
                                                        ?>
                                                            <option value="<?php echo $r->id; ?>">
                                                                <?php echo htmlspecialchars($r->pname); ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="subproject">Sub Project Name:</label>
                                                    <select name="subproject"
                                                            id="subproject"
                                                            class="form-control select2"
                                                            onchange="load_data('', 0)">
                                                        <option value="">Select Sub Project Name</option>

                                                        <?php
                                                        $q = mysqli_query(
                                                            $con,
                                                            "SELECT DISTINCT m.id, m.spname
                                                             FROM rent_entry_details f
                                                             INNER JOIN prj_subproject m ON f.sp_id = m.id
                                                             WHERE f.is_renew = '0'
                                                             ORDER BY m.spname"
                                                        );

                                                        while ($r = mysqli_fetch_object($q)) {
                                                        ?>
                                                            <option value="<?php echo $r->id; ?>">
                                                                <?php echo htmlspecialchars($r->spname); ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="fullname">Created By:</label>
                                                    <select name="fullname"
                                                            class="form-control select2"
                                                            id="fullname"
                                                            onchange="load_data('', 0)">
                                                        <option value="">--- Select Created By ---</option>
                                                        <?php echo getallEmployeeselectOption($con); ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="status">Status:</label>
                                                    <select name="status"
                                                            class="form-control select2"
                                                            id="status"
                                                            onchange="load_data('', 0)">
                                                        <option value="">Status</option>
                                                        <option value="1">Approved</option>
                                                        <option value="2">Pending</option>
                                                        <option value="3">Recheck</option>
                                                        <option value="4">Hold</option>
                                                        <option value="6">Reject</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="search_input_all">Search:</label>
                                                <div class="form-group input-group">
                                                    <input type="text"
                                                           id="search_input_all"
                                                           class="form-control"
                                                           placeholder="Search.."
                                                           onkeyup="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button">
                                                            <i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-2">
                                                <div class="num_rows">
                                                    <select class="form-control"
                                                            name="state"
                                                            id="maxRows"
                                                            onchange="load_data('', 0)">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="200">200</option>
                                                        <option value="5000">All</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-8 col-md-6 col-sm-10 col-xs-12 mt-2">
                                                <div class="pull-right">

                                                    <a class="btn btn-bitbucket mr-2 pull-left"
                                                       onclick="window.location.reload();">
                                                        <i class="fa-duotone fa-arrows-rotate"></i>
                                                    </a>

                                                    <span class="pull-left table_filtericon"
                                                          style="width: fit-content; margin-left: auto; display: block; float:right;"
                                                          data-toggle="dropdown"
                                                          aria-haspopup="true"
                                                          aria-expanded="false">
                                                        <i class="fa fa-filter btn btn-success form-control"
                                                           aria-hidden="true"></i>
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
                                    <table class="table table-striped table-bordered table-hover"
                                           id="listing_tab">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center" id="id">Sl No.</th>
                                                <th class="text-center" id="idd">Rent Code</th>
                                                <th class="text-center" id="pr_num">Rent Rate</th>
                                                <th class="text-center" id="owner">Owner</th>
                                                <th class="text-center" id="org">Organisation</th>
                                                <th class="text-center" id="Project">Project</th>
                                                <th class="text-center" id="sub_p">Sub Project</th>
                                                <th class="text-center" id="rent_start_date">Rent Start Date</th>
                                                <th class="text-center" id="rent_end_date">Rent End Date</th>
                                                <th class="text-center" id="c_by">Created By</th>
                                                <th class="text-center" id="created_on">Created On</th>
                                                <th class="text-center" id="status_col">Status</th>
                                                <th class="text-center" id="stage">Approval Status Details</th>
                                                <th class="text-center" id="act">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody id="all_data"></tbody>
                                    </table>
                                </div>

                                <div id="rows_count"></div>
                                <div id="modal"></div>
                                <div id="dynamicModalContainer"></div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
var global = "";
var lo_type = <?php echo json_encode($lo_type); ?>;

$(document).ready(function () {

    $('[data-toggle="tooltip"]').tooltip();

    // Get all column names
    let th = $('#listing_tab th').map(function () {
        return $(this).text().trim();
    }).get();

    // Append column names to filter
    $('.table_column_filter .toggles').append(
        $.map(th, function (ele) {
            return `<label>
                <input type="checkbox" value="${ele}">
                <span>${ele}</span>
            </label>`;
        }).join('')
    );

    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    let $form = $('.table_column_filter .toggles :checkbox');

    function toggleColumn(event) {
        let value = event.target.value;
        let status = event.target.checked;

        if (value == 'all') {
            $('#listing_tab td, #listing_tab th').toggle(status);
            $('.table_column_filter .toggles :checkbox').prop('checked', status);
        } else {
            let index = th.indexOf(value) + 1;

            if (index > 0) {
                $('#listing_tab td:nth-child(' + index + '), #listing_tab th:nth-child(' + index + ')').toggle(status);
            }

            let allChecked = true;

            $('.table_column_filter .toggles :checkbox').not('[value="all"]').each(function () {
                if (!this.checked) {
                    allChecked = false;
                }
            });

            $('.table_column_filter .toggles input[value="all"]').prop('checked', allChecked);
        }
    }

    $form.on('change', toggleColumn);

    $('#listing_tab th').addClass('sorting');

    load_data('', 0);
});

$(document).on('click', '.table_filtericon', function () {
    $('.table_column_filter').toggleClass('open');
});

function handleDateSelection() {
    var from = $('#from_date').val();
    var to = $('#to_date').val();

    if (from) {
        $('#to_date').attr('min', from);
    } else {
        $('#to_date').removeAttr('min');
    }

    if (to) {
        $('#from_date').attr('max', to);
    } else {
        $('#from_date').removeAttr('max');
    }

    load_data('', 0);
}

function load_data(current, start) {

    $('#listing_tab td, #listing_tab th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var limit = $('#maxRows').val();
    var pg_type = $('#lo_type').val();

    // Base query for the currently selected tab
    var query = <?php echo json_encode($res); ?>;

    // Search panel values
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var rent_code = ($('#rent_code').val() || '').trim();
    var owner_id = $('#owner_id').val();
    var orgn = $('#orgn').val();
    var project = $('#project').val();
    var subproject = $('#subproject').val();
    var fullname = $('#fullname').val();
    var status = $('#status').val();
    var altbsurch = ($('#search_input_all').val() || '').trim();

    // Created date filter
    if (fdt != '' && tdt != '') {
        query += " AND DATE(x.created_on) >= '" + fdt + "' AND DATE(x.created_on) <= '" + tdt + "'";
    } else if (fdt != '') {
        query += " AND DATE(x.created_on) = '" + fdt + "'";
    } else if (tdt != '') {
        query += " AND DATE(x.created_on) = '" + tdt + "'";
    }

    if (rent_code != '') {
        query += " AND TRIM(x.rent_code) = '" + rent_code + "' ";
    }

    if (owner_id != '') {
        query += " AND x.owner_id = '" + owner_id + "' ";
    }

    if (orgn != '') {
        query += " AND x.org_id = '" + orgn + "' ";
    }

    if (project != '') {
        query += " AND x.prj_id = '" + project + "' ";
    }

    if (subproject != '') {
        query += " AND x.sp_id = '" + subproject + "' ";
    }

    if (fullname != '') {
        query += " AND x.created_by = '" + fullname + "' ";
    }

    // Status filter
    if (status != '') {
        if (status == 2) {
            query += " AND x.ent_status IN ('0','2') ";
        } else {
            query += " AND x.ent_status = '" + status + "' ";
        }
    }

    // Master search
    if (altbsurch != '') {

        var safeSearch = altbsurch.replace(/'/g, "\\'");

        query += " AND (";
        query += "TRIM(x.rent_code) LIKE '%" + safeSearch + "%' ";
        query += "OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + safeSearch + "%' ";
        query += "OR y.companynm LIKE '%" + safeSearch + "%' ";
        query += "OR z.organisation LIKE '%" + safeSearch + "%' ";
        query += "OR a.pname LIKE '%" + safeSearch + "%' ";
        query += "OR b.spname LIKE '%" + safeSearch + "%' ";
        query += "OR c.fullname LIKE '%" + safeSearch + "%' ";

        if (!isNaN(altbsurch)) {
            query += "OR x.rent_rate = '" + safeSearch + "' ";
        }

        query += ")";
    }

    // Sorting
    var ascsortfield = $('.asc').attr('id');
    var descsortfield = $('.desc').attr('id');

    var sortby = '';
    var field = '';

    if (ascsortfield) {
        sortby = ' ASC';
        field = ascsortfield;
    } else if (descsortfield) {
        sortby = ' DESC';
        field = descsortfield;
    }

    var sortMap = {
        'id': 'x.id',
        'idd': 'x.rent_code',
        'pr_num': 'x.rent_rate',
        'owner': 'y.companynm',
        'org': 'z.organisation',
        'Project': 'a.pname',
        'sub_p': 'b.spname',
        'rent_start_date': 'x.rent_start_dt',
        'rent_end_date': 'x.rent_end_dt',
        'c_by': 'c.fullname',
        'created_on': 'x.created_on',
        'status_col': 'x.ent_status',
        'stage': 'x.id',
        'act': 'x.id'
    };

    if (field != '' && sortMap[field]) {
        query += " ORDER BY " + sortMap[field] + sortby;
    } else {
        query += " ORDER BY x.id DESC";
    }

    global = query;

    $.ajax({
        url: 'all_pagination.php',
        method: 'POST',
        data: {
            query: query,
            page: current,
            limit: limit,
            pageName: 'all_rent',
            start: start,
            pg_type: pg_type
        },

        beforeSend: function () {
            $('#all_data').html(
                '<tr><td colspan="14" class="text-center">' +
                '<div id="preloader-background">' +
                '<div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div>' +
                '<svg id="centre-logo" width="0.833in" height="0.931in">' +
                '<image x="0px" y="0px" width="70px" height="70px" ' +
                'xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />' +
                '</svg></div></td></tr>'
            );
        },

        success: function (data) {
            try {
                var obj = (typeof data === 'string') ? JSON.parse(data) : data;

                $('#all_data').html(obj.tbl || '');
                $('#rows_count').html(obj.pgHtml || '');
            } catch (e) {
                console.error('Invalid response from all_pagination.php:', data);
                $('#all_data').html(
                    '<tr><td colspan="14" class="text-center text-danger">' +
                    'Unable to load rent details. Please check the server response.' +
                    '</td></tr>'
                );
            }
        },

        error: function (xhr, status, error) {
            console.error('Rent listing AJAX error:', error);
            console.error(xhr.responseText);

            $('#all_data').html(
                '<tr><td colspan="14" class="text-center text-danger">' +
                'Failed to load rent details.' +
                '</td></tr>'
            );
        }
    });
}

function navPage(current) {
    $('li.page-item').removeClass('active');

    $("li.page-item")
        .find("[data-page_number='" + current + "']")
        .parent()
        .addClass('active');

    load_data(current, 0);
}

// Column sorting
$(document).on('click', '#listing_tab th', function () {

    if ($(this).hasClass('desc')) {
        $('#listing_tab th').removeClass('desc').removeClass('asc');
        $(this).addClass('asc');
    } else {
        $('#listing_tab th').removeClass('desc').removeClass('asc');
        $(this).addClass('desc');
    }

    load_data('', 0);
});
</script>

<script type="text/javascript">

var module_dtls = <?php echo json_encode('rent/rent_details/' . $current_page . '?lo_type='); ?> + encodeURIComponent(lo_type);
var module = "rent";
var sub_module = "rent_details";
var sub_sub_module = "";
var sub_sub_module2 = "";

var sessionid = <?php echo json_encode($_SESSION['ERP_SESS_ID']); ?>;
var ip_address = <?php echo json_encode($_SERVER['REMOTE_ADDR']); ?>;

function downloadFile(endpoint, filename, filters = {}, actionLabel = "") {

    var formData = new FormData();

    formData.append('pg_type', $('#lo_type').val());
    formData.append('query', global);

    for (var key in filters) {
        formData.append(key, filters[key]);
    }

    var xhr = new XMLHttpRequest();

    xhr.open(
        'POST',
        "<?php echo SITE_URL; ?>/basic/rent/rent_details/" + endpoint,
        true
    );

    xhr.responseType = 'blob';

    xhr.onload = function () {

        if (xhr.status === 200) {

            var contentType = xhr.getResponseHeader('Content-Type');

            if (contentType && contentType.indexOf('text/html') !== -1) {

                var reader = new FileReader();

                reader.onload = function () {
                    console.error('Server returned HTML/error:', reader.result);
                    alert('Server returned an error. Check the console.');
                };

                reader.readAsText(xhr.response);
                return;
            }

            var link = document.createElement('a');

            link.href = window.URL.createObjectURL(xhr.response);
            link.download = filename;

            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            window.URL.revokeObjectURL(link.href);

            allActivity(actionLabel || 'Download File');

        } else {
            alert('Download failed. HTTP Status: ' + xhr.status);
        }
    };

    xhr.onerror = function () {
        alert('Network error while downloading the Excel file.');
    };

    xhr.send(formData);
}

function allActivity(action) {

    $.ajax({
        url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
        method: 'POST',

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

        success: function (response) {
            console.log('All Activity logged:', response);
        }
    });
}

function updateStatusActive(id, status) {

    $.ajax({
        url: 'changestatusajax.php',

        data: {
            action: 'updaterentdtls',
            id: id,
            status: status
        },

        type: 'POST',

        success: function () {
            location.reload();
        },

        error: function (xhr) {
            console.error(xhr.responseText);
            alert('Unable to update rent status.');
        }
    });
}

</script>