<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
require_once('current_pending_helper.php');

$menuMeta = ecpr_resolveMenuMetadata($con);
$modules = $menuMeta['modules'];
$allMenus = $menuMeta['menus'];
$savedMaxRow = isset($_SESSION['ecpr_maxRow']) ? (int)$_SESSION['ecpr_maxRow'] : 10;
$totalCols = 6;
?>
<title>Employee Wise Current Pending Count (Menu Wise) : Suryam Group</title>

<style type="text/css">
    .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 220px;
        max-height: 350px;
        overflow-y: auto;
        padding: 10px 18px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.25);
    }

    .table_column_filter {
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 42px;
        position: absolute;
        z-index: 9999;
        display: none;
    }

    .table_column_filter.open {
        display: block;
    }

    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }

    .table_column_filter .toggles span {
        font-size: 12px;
    }

    .pagination>li {
        float: left;
        list-style-type: none;
        cursor: pointer;
    }

    table th.sorting {
        cursor: pointer;
        white-space: nowrap;
    }

    table th.sorting:after,
    table th.sorting.asc:after,
    table th.sorting.desc:after {
        float: none;
        font-family: "Font Awesome 6 Pro";
        color: rgba(255, 255, 255, .65);
        margin-left: 0.4em;
    }

    table th.sorting:after {
        content: "\f0dc";
    }

    table th.sorting.asc:after {
        content: "\f0de";
        color: #fff;
    }

    table th.sorting.desc:after {
        content: "\f0dd";
        color: #fff;
    }

    .legend-bar {
        background: #f8f9fa;
        border-bottom: 1px solid #e3e6ea;
        padding: 6px 12px;
        font-size: 11px;
    }

    .legend-bar span.legend-item {
        display: inline-block;
        margin-right: 14px;
    }

    #listing_tableID thead {
        position: sticky;
        top: 0px !important;
        z-index: 999;
        background: #f9f9f9;
    }
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <span class="col-lg-5 col-md-5 col-sm-12 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs" id="tab">
                                <li>
                                    <a href="employee_wise_approval_report.php">Set Approval Count</a>
                                </li>
                                <!-- <li class="active">
                                    <a href="employee_wise_current_pending_report.php" aria-expanded="true">Current Pending (Menu Wise) <span class="badge" id="badge_pending_emps">0</span></a>
                                </li> -->
                            </ul>
                        </span>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Employee Wise Current Pending Count (Menu Wise)</h5>
                            <marquee>
                                <p class="mb-0 text-danger">Live Current Approval Pending Count For Each Employee || Menu Wise Breakdown</p>
                            </marquee>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="list_icon text-right mr-1">
                                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadPendingListPdf()"><i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i></a> -->
                                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="downloadPendingListExcel()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                                <a href="javascript: history.go(-1)" title="Back"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="legend-bar">
                        <span class="legend-item"><b>Menus Tracked:</b> <span class="badge" style="background:#337ab7;" id="summary_menus_count"><?php echo count($allMenus); ?></span></span>
                        <span class="legend-item"><b>Employees Shown:</b> <span class="badge" style="background:#5cb85c;" id="summary_emp_count">0</span></span>
                        <span class="legend-item"><b>Employees With Pending:</b> <span class="badge" style="background:#f0ad4e;" id="summary_with_pending">0</span></span>
                        <span class="legend-item"><b>Total Pending Approvals:</b> <span class="badge" style="background:#d9534f;" id="summary_grand_pending">0</span></span>
                        <span class="legend-item text-muted"><b>Last Refreshed:</b> <span id="summary_refreshed_at">-</span></span>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <form name="search_form" id="search_form" onsubmit="event.preventDefault(); load_data(1, 0, 0);">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="emp_id"><b>Employee Name:</b></label>
                                                    <select name="emp_id" id="emp_id" class="form-control select2" onchange="load_data(1, 0, 0)">
                                                        <option value="">-- All Employees --</option>
                                                        <?php
                                                        $empQry = mysqli_query($con, "SELECT id, fullname, designation, status FROM mstr_emp ORDER BY fullname ASC");
                                                        if ($empQry) {
                                                            while ($empRow = mysqli_fetch_object($empQry)) {
                                                                $stText = ($empRow->status == '1') ? '' : ' (' . ewar_formatEmpStatusLabel($empRow->status) . ')';
                                                                $desigText = !empty($empRow->designation) ? ' - ' . $empRow->designation : '';
                                                                echo '<option value="' . (int)$empRow->id . '">' . htmlspecialchars($empRow->fullname . $desigText . $stText) . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="dept_id"><b>Department:</b></label>
                                                    <select name="dept_id" id="dept_id" class="form-control select2" onchange="load_data(1, 0, 0)">
                                                        <option value="">-- All Departments --</option>
                                                        <?php
                                                        $deptQry = mysqli_query($con, "SELECT id, dept_name FROM hr_department ORDER BY dept_name ASC");
                                                        if ($deptQry) {
                                                            while ($deptRow = mysqli_fetch_object($deptQry)) {
                                                                echo '<option value="' . (int)$deptRow->id . '">' . htmlspecialchars($deptRow->dept_name) . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="module_name"><b>Module:</b></label>
                                                    <select name="module_name" id="module_name" class="form-control select2" onchange="onModuleFilterChange()">
                                                        <option value="">-- All Modules --</option>
                                                        <?php foreach ($modules as $modName) { ?>
                                                            <option value="<?php echo htmlspecialchars($modName); ?>"><?php echo htmlspecialchars($modName); ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="menu_key"><b>Pending / Approval Menu:</b></label>
                                                    <select name="menu_key" id="menu_key" class="form-control select2" onchange="load_data(1, 0, 0)">
                                                        <option value="">-- All Menus --</option>
                                                        <?php foreach ($allMenus as $mItem) { ?>
                                                            <option value="<?php echo htmlspecialchars($mItem['key']); ?>"><?php echo htmlspecialchars($mItem['module'] . ' - ' . $mItem['label']); ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pending_filter"><b>Pending Filter:</b></label>
                                                    <select name="pending_filter" id="pending_filter" class="form-control" onchange="load_data(1, 0, 0)">
                                                        <option value="all" selected>All Employees</option>
                                                        <option value="has_pending">Has Pending (&gt; 0)</option>
                                                        <option value="zero_pending">Zero Pending (0)</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="emp_status"><b>Status:</b></label>
                                                    <select name="emp_status" id="emp_status" class="form-control" onchange="load_data(1, 0, 0)">
                                                        <option value="1" selected>Active</option>
                                                        <option value="all">All</option>
                                                        <option value="0">Inactive</option>
                                                        <option value="2">Blocked</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="num_rows mb-1">
                                                    <label for="maxRows"><b>Rows:</b></label>
                                                    <select class="form-control" name="maxRows" id="maxRows" onchange="load_data(1, 0, 0)">
                                                        <option value="10" <?php echo ($savedMaxRow == 10) ? 'selected' : ''; ?>>10</option>
                                                        <option value="25" <?php echo ($savedMaxRow == 25) ? 'selected' : ''; ?>>25</option>
                                                        <option value="50" <?php echo ($savedMaxRow == 50) ? 'selected' : ''; ?>>50</option>
                                                        <option value="100" <?php echo ($savedMaxRow == 100) ? 'selected' : ''; ?>>100</option>
                                                        <option value="200" <?php echo ($savedMaxRow == 200) ? 'selected' : ''; ?>>200</option>
                                                        <option value="5000" <?php echo ($savedMaxRow == 5000) ? 'selected' : ''; ?>>Show All Records</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                                                <label for="search_input_all"><b>Search:</b></label>
                                                <div class="input-group mb-1 custom-search-form">
                                                    <input type="text" class="form-control" id="search_input_all" onkeyup="debouncedLoadData()" placeholder="Search employee, dept, designation, menu...">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button" onclick="load_data(1, 0, 0)"><i class="fa fa-search"></i></button>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12" style="margin-top:22px; position:relative;">
                                                <input type="button" value="Search" class="btn btn-success btn-sm" onclick="load_data(1, 0, 0)">
                                                <button type="button" class="btn btn-warning btn-sm" onclick="load_data(1, 0, 1)" style="color:#000;font-weight:bold;"><i class="fa fa-refresh"></i> Refresh Live Counts</button>
                                                <button type="button" class="btn btn-info btn-sm" onclick="resetFilters()"><i class="fa-duotone fa-arrows-rotate"></i> Reset</button>
                                                <span class="table_filtericon" style="display:inline-block; cursor:pointer;" title="Toggle Columns">
                                                    <i class="fa fa-filter btn btn-default btn-sm" aria-hidden="true"></i> Columns
                                                </span>
                                                <div class="table_column_filter">
                                                    <div class="toggles">
                                                        <label>
                                                            <input type="checkbox" value="all" checked>
                                                            <span>All Columns</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="panel-body p-0" id="resultDetails">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover text-center w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="sl_no" class="text-center">Sl No.</th>
                                                <th id="fullname" class="text-left sorting">Employee Name (mstr_emp)</th>
                                                <th id="pending_menus" class="text-center sorting" title="Menus With Current Pending > 0">Pending Menus</th>
                                                <th id="total_pending" class="text-center sorting desc" title="Total Current Approval Pending Count">Total Pending Count</th>
                                                <th id="menu_breakdown" class="text-left">Menu-Wise Current Pending Count</th>
                                                <th id="action_col" class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="all_data">
                                            <tr>
                                                <td colspan="<?php echo $totalCols; ?>" class="text-center">Loading...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="rows_count clearfix p-2"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>

<script>
    var searchTimer = null;
    var ecprAllMenus = <?php
        $jsMenus = array();
        foreach ($allMenus as $mItem) {
            $jsMenus[] = array(
                'key'    => $mItem['key'],
                'module' => $mItem['module'],
                'label'  => $mItem['label'],
            );
        }
        echo json_encode($jsMenus);
    ?>;

    $(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });

    $(document).ready(function() {
        $('.select2').select2();

        var th = $('#listing_tableID thead th').map(function() {
            return $(this).text().trim();
        }).get();

        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return '<label><input type="checkbox" value="' + ele + '" checked><span>' + ele + '</span></label>';
            }).join('')
        );

        $('.table_column_filter .toggles').on('change', ':checkbox', function(event) {
            var value = event.target.value;
            var status = event.target.checked;
            if (value === 'all') {
                $('#listing_tableID td, #listing_tableID th').toggle(status);
                $('.table_column_filter .toggles :checkbox').prop('checked', status);
            } else {
                var colIdx = th.indexOf(value) + 1;
                if (colIdx > 0) {
                    $('#listing_tableID td:nth-child(' + colIdx + '), #listing_tableID th:nth-child(' + colIdx + ')').toggle(status);
                }
            }
        });

        $(".table_filtericon").on("click", function(e) {
            e.stopPropagation();
            $(".table_column_filter").toggleClass("open");
        });

        $(document).on("click", function(e) {
            if (!$(e.target).closest(".table_column_filter, .table_filtericon").length) {
                $(".table_column_filter").removeClass("open");
            }
        });

        $('#listing_tableID th.sorting').on("click", function() {
            var wasDesc = $(this).hasClass("desc");
            $('#listing_tableID th.sorting').removeClass('desc asc');
            if (wasDesc) {
                $(this).addClass('asc');
            } else {
                $(this).addClass('desc');
            }
            load_data(1, 0, 0);
        });

        load_data(1, 0, 0);
    });

    function onModuleFilterChange() {
        var mod = $('#module_name').val() || '';
        var $menuSel = $('#menu_key');
        $menuSel.empty();
        $menuSel.append($('<option>', { value: '', text: '-- All Menus --' }));
        for (var i = 0; i < ecprAllMenus.length; i++) {
            var m = ecprAllMenus[i];
            if (mod === '' || m.module === mod) {
                $menuSel.append($('<option>', {
                    value: m.key,
                    text: m.module + ' - ' + m.label
                }));
            }
        }
        $menuSel.val('').trigger('change.select2');
        load_data(1, 0, 0);
    }

    function debouncedLoadData() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            load_data(1, 0, 0);
        }, 300);
    }

    function resetFilters() {
        $('#emp_id').val('').trigger('change.select2');
        $('#dept_id').val('').trigger('change.select2');
        $('#module_name').val('').trigger('change.select2');
        onModuleFilterChange();
        $('#pending_filter').val('all');
        $('#emp_status').val('1');
        $('#search_input_all').val('');
    }

    function getFilterPayload(forceRefresh) {
        var sortCol = 'total_pending';
        var sortDir = 'DESC';
        var ascEl = $('#listing_tableID th.sorting.asc');
        var descEl = $('#listing_tableID th.sorting.desc');
        if (ascEl.length) {
            sortCol = ascEl.attr('id');
            sortDir = 'ASC';
        } else if (descEl.length) {
            sortCol = descEl.attr('id');
            sortDir = 'DESC';
        }

        return {
            emp_id: $('#emp_id').val() || '',
            dept_id: $('#dept_id').val() || '',
            module_name: $('#module_name').val() || '',
            menu_key: $('#menu_key').val() || '',
            pending_filter: $('#pending_filter').val() || 'all',
            emp_status: $('#emp_status').val() || '1',
            search: $('#search_input_all').val() || '',
            limit: $('#maxRows').val() || 10,
            sort_col: sortCol,
            sort_dir: sortDir,
            refresh: forceRefresh ? 1 : 0
        };
    }

    function applyColumnVisibility() {
        var th = $('#listing_tableID thead th').map(function() {
            return $(this).text().trim();
        }).get();
        $('.table_column_filter .toggles :checkbox').each(function() {
            var val = $(this).val();
            if (val !== 'all') {
                var colIdx = th.indexOf(val) + 1;
                if (colIdx > 0) {
                    $('#listing_tableID td:nth-child(' + colIdx + '), #listing_tableID th:nth-child(' + colIdx + ')').toggle($(this).is(':checked'));
                }
            }
        });
    }

    function load_data(current, start, forceRefresh) {
        var payload = getFilterPayload(forceRefresh);
        payload.page = current || 1;
        payload.start = (typeof start !== 'undefined') ? start : 0;

        $.ajax({
            type: 'POST',
            url: 'get_employee_wise_current_pending.php',
            data: payload,
            dataType: 'json',
            beforeSend: function() {
                $('#all_data').html('<tr><td colspan="<?php echo $totalCols; ?>" class="text-center"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading current pending counts...</td></tr>');
            },
            success: function(obj) {
                $('#all_data').html(obj.tbl);
                $('.rows_count').html(obj.pgHtml);
                if (typeof obj.total_rows !== 'undefined') {
                    $('#badge_pending_emps').text(obj.total_rows);
                    $('#summary_emp_count').text(obj.total_rows);
                }
                if (typeof obj.with_pending_rows !== 'undefined') {
                    $('#summary_with_pending').text(obj.with_pending_rows);
                }
                if (typeof obj.grand_pending !== 'undefined') {
                    $('#summary_grand_pending').text(obj.grand_pending);
                }
                if (typeof obj.refreshed_at !== 'undefined') {
                    $('#summary_refreshed_at').text(obj.refreshed_at);
                }
                applyColumnVisibility();
            },
            error: function(xhr, status, err) {
                if (xhr.status === 401) {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }
                var detail = (xhr && xhr.status) ? (' (HTTP ' + xhr.status + (err ? ': ' + err : '') + ')') : '';
                $('#all_data').html('<tr><td colspan="<?php echo $totalCols; ?>" class="text-center text-danger">Failed to load data' + detail + '. Please try again.</td></tr>');
            }
        });
    }

    function navPage(current) {
        load_data(current, 1, 0);
    }

    function submitExport(url, filename) {
        var payload = getFilterPayload(0);
        var formData = new FormData();
        Object.keys(payload).forEach(function(key) {
            formData.append(key, payload[key]);
        });

        var xhr = new XMLHttpRequest();
        xhr.open('POST', url, true);
        xhr.responseType = 'blob';
        xhr.onload = function() {
            if (xhr.status === 200) {
                var blob = xhr.response;
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = filename;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            } else {
                alert('Failed to download file. Please try again.');
            }
        };
        xhr.send(formData);
    }

    function downloadPendingListExcel() {
        submitExport('employee_wise_current_pending_excel.php', 'employee_wise_current_pending_report.csv');
    }

    function downloadPendingListPdf() {
        submitExport('employee_wise_current_pending_pdf.php', 'employee_wise_current_pending_report.pdf');
    }
</script>
