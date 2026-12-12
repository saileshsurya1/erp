<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
require_once('approval_report_helper.php');

$positions = ewar_getPositionCatalog($con);
$approvalTypes = ewar_getApprovalTypeCatalog();
$savedMaxRow = isset($_SESSION['ewar_maxRow']) ? (int)$_SESSION['ewar_maxRow'] : 10;
$totalCols = 6 + count($positions);
?>
<title>Employee Wise Set Approval Report : Suryam Group</title>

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
        margin-right: 12px;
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
                                <li class="active">
                                    <a href="employee_wise_approval_report.php" aria-expanded="true">Set Approval Count <span class="badge" id="badge_all">0</span></a>
                                </li>
                                <!-- <li>
                                    <a href="employee_wise_current_pending_report.php">Current Pending (Menu Wise)</a>
                                </li> -->
                            </ul>
                        </span>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Employee Wise Set Approval Count Report</h5>
                            <marquee>
                                <p class="mb-0 text-danger">Employee Wise Pending / Approval Menu Count || Position &amp; Approval Type Summary</p>
                            </marquee>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="list_icon text-right mr-1 mt-1">
                                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadListPdf()"><i class="fa-solid fa-file-pdf fa-lg" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="downloadListExcel()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                                <a href="javascript: history.go(-1)" title="Back"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>

 

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <form name="search_form" id="search_form" onsubmit="event.preventDefault(); load_data(1, 0);">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="emp_id"><b>Employee Name:</b></label>
                                                    <select name="emp_id" id="emp_id" class="form-control select2" onchange="load_data(1, 0)">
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
                                                    <select name="dept_id" id="dept_id" class="form-control select2" onchange="load_data(1, 0)">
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
                                                    <label for="menu_id"><b>Pending / Approval Menu:</b></label>
                                                    <select name="menu_id" id="menu_id" class="form-control select2" onchange="load_data(1, 0)">
                                                        <option value="">-- All Menus --</option>
                                                        <?php
                                                        $menuQry = mysqli_query($con, "
                                                            SELECT mam.menu_id, mm.menu_nme
                                                            FROM module_approval_matrix mam
                                                            INNER JOIN master_menu mm ON mm.id = mam.menu_id
                                                            WHERE COALESCE(mam.status, '1') != '0'
                                                            GROUP BY mam.menu_id, mm.menu_nme
                                                            ORDER BY mm.menu_nme ASC
                                                        ");
                                                        if ($menuQry) {
                                                            while ($menuRow = mysqli_fetch_object($menuQry)) {
                                                                echo '<option value="' . (int)$menuRow->menu_id . '">' . htmlspecialchars($menuRow->menu_nme) . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="position_type"><b>Position Type:</b></label>
                                                    <select name="position_type" id="position_type" class="form-control select2" onchange="load_data(1, 0)">
                                                        <option value="">-- All Positions --</option>
                                                        <?php foreach ($positions as $abbr => $pname) { ?>
                                                            <option value="<?php echo htmlspecialchars($abbr); ?>"><?php echo htmlspecialchars($abbr . ' - ' . $pname); ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="approval_type"><b>Approval Type:</b></label>
                                                    <select name="approval_type" id="approval_type" class="form-control select2" onchange="load_data(1, 0)">
                                                        <option value="">-- All Approval Types --</option>
                                                        <?php foreach ($approvalTypes as $tCode => $tLabel) { ?>
                                                            <option value="<?php echo htmlspecialchars($tCode); ?>"><?php echo htmlspecialchars($tLabel); ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="emp_status"><b>Employee Status:</b></label>
                                                    <select name="emp_status" id="emp_status" class="form-control" onchange="load_data(1, 0)">
                                                        <option value="1" selected>Active</option>
                                                        <option value="all">All Status</option>
                                                        <option value="0">Inactive / Resigned</option>
                                                        <option value="2">Blocked</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="num_rows mb-1">
                                                    <label for="maxRows"><b>Rows:</b></label>
                                                    <select class="form-control" name="maxRows" id="maxRows" onchange="load_data(1, 0)">
                                                        <option value="10" <?php echo ($savedMaxRow == 10) ? 'selected' : ''; ?>>10</option>
                                                        <option value="25" <?php echo ($savedMaxRow == 25) ? 'selected' : ''; ?>>25</option>
                                                        <option value="50" <?php echo ($savedMaxRow == 50) ? 'selected' : ''; ?>>50</option>
                                                        <option value="100" <?php echo ($savedMaxRow == 100) ? 'selected' : ''; ?>>100</option>
                                                        <option value="200" <?php echo ($savedMaxRow == 200) ? 'selected' : ''; ?>>200</option>
                                                        <option value="5000" <?php echo ($savedMaxRow == 5000) ? 'selected' : ''; ?>>Show All Records</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                <label for="search_input_all"><b>Search:</b></label>
                                                <div class="input-group mb-1 custom-search-form">
                                                    <input type="text" class="form-control" id="search_input_all" onkeyup="debouncedLoadData()" placeholder="Search employee, dept, menu, role...">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button" onclick="load_data(1, 0)"><i class="fa fa-search"></i></button>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12" style="margin-top:22px; position:relative;">
                                                <input type="button" value="Search" class="btn btn-success btn-sm" onclick="load_data(1, 0)">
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
                    <div class="legend-bar">
                        <b>Position Codes:</b>
                        <?php foreach ($positions as $abbr => $pname) { ?>
                            <span class="legend-item"><b><?php echo htmlspecialchars($abbr); ?></b>: <?php echo htmlspecialchars($pname); ?></span>
                        <?php } ?>
                    </div>
                            <div class="panel-body p-0" id="resultDetails">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover text-center w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="sl_no" class="text-center">Sl No.</th>
                                                <th id="fullname" class="text-left sorting">Employee Name (mstr_emp)</th>
                                                <th id="total_menus" class="text-center sorting desc" title="Distinct Pending / Approval Menus">Total Pending Menus</th>
                                                <th id="total_stages" class="text-center sorting" title="Total Stage Assignments Across Menus">Total Stages</th>
                                                <?php foreach ($positions as $abbr => $pname) { ?>
                                                    <th id="pos_<?php echo htmlspecialchars($abbr); ?>" class="text-center sorting" title="<?php echo htmlspecialchars($pname); ?>"><?php echo htmlspecialchars($abbr); ?></th>
                                                <?php } ?>
                                                <th id="approval_types_col" class="text-center">Approval Type Breakdown</th>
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
            load_data(1, 0);
        });

        load_data(1, 0);
    });

    function debouncedLoadData() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            load_data(1, 0);
        }, 300);
    }

    function resetFilters() {
        $('#emp_id').val('').trigger('change.select2');
        $('#dept_id').val('').trigger('change.select2');
        $('#menu_id').val('').trigger('change.select2');
        $('#position_type').val('').trigger('change.select2');
        $('#approval_type').val('').trigger('change.select2');
        $('#emp_status').val('1');
        $('#search_input_all').val('');
        load_data(1, 0);
    }

    function getFilterPayload() {
        var sortCol = 'total_menus';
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
            menu_id: $('#menu_id').val() || '',
            position_type: $('#position_type').val() || '',
            approval_type: $('#approval_type').val() || '',
            emp_status: $('#emp_status').val() || '1',
            search: $('#search_input_all').val() || '',
            limit: $('#maxRows').val() || 10,
            sort_col: sortCol,
            sort_dir: sortDir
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

    function load_data(current, start) {
        var payload = getFilterPayload();
        payload.page = current || 1;
        payload.start = (typeof start !== 'undefined') ? start : 0;

        $.ajax({
            type: 'POST',
            url: 'get_employee_wise_approval.php',
            data: payload,
            dataType: 'json',
            beforeSend: function() {
                $('#all_data').html('<tr><td colspan="<?php echo $totalCols; ?>" class="text-center"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</td></tr>');
            },
            success: function(obj) {
                $('#all_data').html(obj.tbl);
                $('.rows_count').html(obj.pgHtml);
                if (typeof obj.total_rows !== 'undefined') {
                    $('#badge_all').text(obj.total_rows);
                }
                applyColumnVisibility();
            },
            error: function(xhr) {
                if (xhr.status === 401) {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }
                $('#all_data').html('<tr><td colspan="<?php echo $totalCols; ?>" class="text-center text-danger">Failed to load data. Please try again.</td></tr>');
            }
        });
    }

    function navPage(current) {
        load_data(current, 1);
    }

    function submitExport(url, filename) {
        var payload = getFilterPayload();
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

    function downloadListExcel() {
        submitExport('employee_wise_approval_excel.php', 'employee_wise_approval_report.csv');
    }

    function downloadListPdf() {
        submitExport('employee_wise_approval_pdf.php', 'employee_wise_approval_report.pdf');
    }
</script>