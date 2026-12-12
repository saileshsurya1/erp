<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
require_once('current_pending_helper.php');

$empId = isset($_GET['emp_id']) ? (int)$_GET['emp_id'] : 0;
$initModule = isset($_GET['module_name']) ? trim((string)$_GET['module_name']) : '';
$empDetails = ($empId > 0) ? ewar_getEmployeeDetails($con, $empId) : null;
$pendingData = $empDetails ? ecpr_computeCurrentPendingData($con, '', '', false) : null;

$empMenuCounts = ($pendingData && isset($pendingData['emp_menu_counts'][$empId])) ? $pendingData['emp_menu_counts'][$empId] : array();
$menusByKey = $pendingData ? $pendingData['menus_by_key'] : array();
$modules = $pendingData ? $pendingData['modules'] : array();

$pendingMenuTotal = 0;
$totalPendingCount = 0;
$modulePendingTotals = array();

foreach ($empMenuCounts as $mKey => $cnt) {
    $cnt = (int)$cnt;
    if ($cnt <= 0 || !isset($menusByKey[$mKey])) {
        continue;
    }
    $pendingMenuTotal++;
    $totalPendingCount += $cnt;
    $mod = $menusByKey[$mKey]['module'];
    if (!isset($modulePendingTotals[$mod])) {
        $modulePendingTotals[$mod] = 0;
    }
    $modulePendingTotals[$mod] += $cnt;
}
arsort($modulePendingTotals);
?>
<title>Employee Current Pending Menu Details : Suryam Group</title>

<style type="text/css">
    .summary-pill {
        display: inline-block;
        margin: 3px 4px;
        padding: 5px 10px;
        border-radius: 4px;
        border: 1px solid #d0d7de;
        background: #fff;
        cursor: pointer;
        font-size: 12px;
    }

    .summary-pill:hover,
    .summary-pill.active-pill {
        border-color: #337ab7;
        background: #e8f2fc;
    }

    .pagination>li {
        float: left;
        list-style-type: none;
        cursor: pointer;
    }
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
                <div class="panel panel-info">
                    <div class="panel-heading clearfix">
                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1">
                                Employee Current Pending Count (Menu Wise)
                                <?php if ($empDetails) { ?>
                                    : <span class="text-primary"><?php echo htmlspecialchars($empDetails['fullname']); ?></span>
                                <?php } ?>
                            </h4>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 text-right">
                            <?php if ($empDetails) { ?>
                                <a class="btn btn-danger btn-xs" onclick="downloadPendingViewPdf()" title="Download PDF"><i class="fa-solid fa-file-pdf"></i> PDF</a>
                                <a class="btn btn-success btn-xs" onclick="downloadPendingViewExcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel"></i> Excel</a>
                            <?php } ?>
                            <a href="employee_wise_current_pending_report.php" class="btn btn-warning btn-xs" style="font-weight:bold;color:black;"><i class="fa fa-arrow-left"></i> Back to List</a>
                        </div>
                    </div>

                    <?php if (!$empDetails) { ?>
                        <div class="panel-body">
                            <div class="alert alert-danger">Employee record not found in <code>mstr_emp</code>. Please go back and select a valid employee.</div>
                        </div>
                    <?php } else { ?>
                        <div class="panel-body">
                            <input type="hidden" id="view_emp_id" value="<?php echo $empId; ?>">

                            <!-- Employee Profile Card -->
                            <div class="well well-sm" style="background:#f9fbfd; margin-bottom:15px;">
                                <div class="row">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <b>Employee Name:</b> <?php echo htmlspecialchars($empDetails['fullname']); ?>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <b>Employee Code:</b> <?php echo htmlspecialchars(!empty($empDetails['employee_code']) ? $empDetails['employee_code'] : 'N/A'); ?>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <b>Designation:</b> <?php echo htmlspecialchars(!empty($empDetails['hr_position']) ? $empDetails['hr_position'] : (!empty($empDetails['designation']) ? $empDetails['designation'] : 'N/A')); ?>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <b>Department:</b> <?php echo htmlspecialchars(!empty($empDetails['dept_name']) ? $empDetails['dept_name'] : 'N/A'); ?>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mt-1">
                                        <b>Pending Menus:</b> <span class="badge" style="background:#337ab7;" id="view_pending_menus_badge"><?php echo $pendingMenuTotal; ?></span>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mt-1">
                                        <b>Total Current Pending:</b> <span class="badge" style="background:#d9534f;" id="view_total_pending_badge"><?php echo $totalPendingCount; ?></span>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mt-1">
                                        <b>Total Menus Tracked:</b> <span class="badge" style="background:#5cb85c;"><?php echo count($pendingData['menus']); ?></span>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mt-1">
                                        <b>Last Refreshed:</b> <span id="view_refreshed_at"><?php echo htmlspecialchars($pendingData['refreshed_label']); ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Module Wise Quick Summary Pills -->
                            <div class="well well-sm" style="margin-bottom:15px;">
                                <b>Module-Wise Pending Count (Click to filter):</b>
                                <div class="mt-1">
                                    <?php if (!empty($modulePendingTotals)) {
                                        foreach ($modulePendingTotals as $modName => $modCnt) { ?>
                                            <span class="summary-pill" onclick="filterByModulePill('<?php echo htmlspecialchars(addslashes($modName)); ?>', this)">
                                                <b><?php echo htmlspecialchars($modName); ?></b>:
                                                <span class="badge" style="background:#d9534f;"><?php echo (int)$modCnt; ?></span>
                                            </span>
                                        <?php }
                                    } else { ?>
                                        <span class="text-muted">No current pending approvals in any module for this employee.</span>
                                    <?php } ?>
                                </div>
                            </div>

                            <!-- Filters -->
                            <div class="row" style="margin-bottom:10px;">
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <label for="view_module_name"><b>Module:</b></label>
                                    <select id="view_module_name" class="form-control select2" onchange="loadViewData(1, 0)">
                                        <option value="">-- All Modules --</option>
                                        <?php foreach ($modules as $modName) {
                                            $sel = ($initModule === $modName) ? 'selected' : '';
                                            echo '<option value="' . htmlspecialchars($modName) . '" ' . $sel . '>' . htmlspecialchars($modName) . '</option>';
                                        } ?>
                                    </select>
                                </div>

                                <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                    <label for="view_pending_filter"><b>Show Menus:</b></label>
                                    <select id="view_pending_filter" class="form-control" onchange="loadViewData(1, 0)">
                                        <option value="has_pending" selected>Only Pending (&gt; 0)</option>
                                        <option value="all">All Menus</option>
                                        <option value="zero_pending">Zero Pending (0)</option>
                                    </select>
                                </div>

                                <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                    <label for="view_maxRows"><b>Rows:</b></label>
                                    <select id="view_maxRows" class="form-control" onchange="loadViewData(1, 0)">
                                        <option value="10">10</option>
                                        <option value="25" selected>25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                        <option value="5000">Show All</option>
                                    </select>
                                </div>

                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <label for="view_search"><b>Search Menu:</b></label>
                                    <input type="text" id="view_search" class="form-control" onkeyup="debouncedViewSearch()" placeholder="Search module, menu name, link...">
                                </div>

                                <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12" style="margin-top:22px;">
                                    <button type="button" class="btn btn-warning btn-sm" onclick="loadViewData(1, 1)" style="color:#000;font-weight:bold;"><i class="fa fa-refresh"></i> Refresh</button>
                                    <button type="button" class="btn btn-info btn-sm" onclick="resetViewFilters()"><i class="fa fa-undo"></i> Reset</button>
                                </div>
                            </div>

                            <!-- Menu-wise Table -->
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover" id="view_pending_table">
                                    <thead class="bg-dark">
                                        <tr>
                                            <th class="text-center">Sl No.</th>
                                            <th class="text-left">Module</th>
                                            <th class="text-left">Approval / Pending Menu</th>
                                            <!-- <th class="text-left">Menu URL</th> -->
                                            <th class="text-center">Current Pending Count</th>
                                            <!-- <th class="text-center">Action</th> -->
                                        </tr>
                                    </thead>
                                    <tbody id="view_all_data">
                                        <tr>
                                            <td colspan="6" class="text-center">Loading...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="rows_count clearfix p-2" id="view_pg_html"></div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>

<?php if ($empDetails) { ?>
<script>
    var viewSearchTimer = null;

    $(document).ready(function() {
        $('.select2').select2();
        loadViewData(1, 0);
    });

    function debouncedViewSearch() {
        clearTimeout(viewSearchTimer);
        viewSearchTimer = setTimeout(function() {
            loadViewData(1, 0);
        }, 300);
    }

    function filterByModulePill(modName, el) {
        var wasActive = $(el).hasClass('active-pill');
        $('.summary-pill').removeClass('active-pill');
        if (wasActive) {
            $('#view_module_name').val('').trigger('change.select2');
        } else {
            $(el).addClass('active-pill');
            $('#view_module_name').val(modName).trigger('change.select2');
        }
        loadViewData(1, 0);
    }

    function resetViewFilters() {
        $('.summary-pill').removeClass('active-pill');
        $('#view_module_name').val('').trigger('change.select2');
        $('#view_pending_filter').val('has_pending');
        $('#view_search').val('');
        loadViewData(1, 0);
    }

    function getViewPayload(forceRefresh) {
        return {
            emp_id: $('#view_emp_id').val(),
            module_name: $('#view_module_name').val() || '',
            pending_filter: $('#view_pending_filter').val() || 'has_pending',
            search: $('#view_search').val() || '',
            limit: $('#view_maxRows').val() || 25,
            refresh: forceRefresh ? 1 : 0
        };
    }

    function loadViewData(page, forceRefresh) {
        var payload = getViewPayload(forceRefresh);
        payload.page = page || 1;

        $.ajax({
            type: 'POST',
            url: 'get_employee_wise_current_pending_view.php',
            data: payload,
            dataType: 'json',
            beforeSend: function() {
                $('#view_all_data').html('<tr><td colspan="6" class="text-center"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</td></tr>');
            },
            success: function(obj) {
                $('#view_all_data').html(obj.tbl);
                $('#view_pg_html').html(obj.pgHtml);
                if (typeof obj.refreshed_at !== 'undefined') {
                    $('#view_refreshed_at').text(obj.refreshed_at);
                }
            },
            error: function(xhr) {
                if (xhr.status === 401) {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }
                $('#view_all_data').html('<tr><td colspan="6" class="text-center text-danger">Failed to load details.</td></tr>');
            }
        });
    }

    function navPage(page) {
        loadViewData(page, 0);
    }

    function submitViewExport(url, filename) {
        var payload = getViewPayload(0);
        var formData = new FormData();
        Object.keys(payload).forEach(function(k) {
            formData.append(k, payload[k]);
        });
        var xhr = new XMLHttpRequest();
        xhr.open('POST', url, true);
        xhr.responseType = 'blob';
        xhr.onload = function() {
            if (xhr.status === 200) {
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(xhr.response);
                link.download = filename;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            } else {
                alert('Failed to download file.');
            }
        };
        xhr.send(formData);
    }

    function downloadPendingViewExcel() {
        submitViewExport('employee_wise_current_pending_view_excel.php', 'employee_current_pending_menu_wise_<?php echo $empId; ?>.csv');
    }

    function downloadPendingViewPdf() {
        submitViewExport('employee_wise_current_pending_view_pdf.php', 'employee_current_pending_menu_wise_<?php echo $empId; ?>.pdf');
    }
</script>
<?php } ?>
