<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
require_once('approval_report_helper.php');

$empId = isset($_GET['emp_id']) ? (int)$_GET['emp_id'] : 0;
$empDetails = ($empId > 0) ? ewar_getEmployeeDetails($con, $empId) : null;
$context = ewar_loadApprovalContext($con);
$positions = $context['positions'];
$approvalTypes = $context['approval_types'];
$summary = $empDetails ? ewar_computeEmployeeApprovals($empId, $context) : null;

$empModules = array();
if ($summary && !empty($summary['assignments'])) {
    foreach ($summary['assignments'] as $asgn) {
        $empModules[(int)$asgn['main_menu_id']] = $asgn['module_name'];
    }
    asort($empModules);
}

$heldPosCount = ($summary && !empty($summary['held_position_rows'])) ? count($summary['held_position_rows']) : 0;
?>
<title>Employee Approval Details : Suryam Group</title>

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
                                Employee Wise Approval Details
                                <?php if ($empDetails) { ?>
                                    : <span class="text-primary"><?php echo htmlspecialchars($empDetails['fullname']); ?></span>
                                <?php } ?>
                            </h4>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 text-right">
                            <?php if ($empDetails) { ?>
                                <!-- <a class="btn btn-danger btn-xs" onclick="downloadViewPdf()" title="Download PDF"><i class="fa-solid fa-file-pdf"></i> PDF</a> -->
                                <!-- <a class="btn btn-success btn-xs" onclick="downloadViewExcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel"></i> Excel</a> -->
                            <?php } ?>
                            <a href="employee_wise_approval_report.php" class="btn btn-warning btn-xs" style="font-weight:bold;color:black;"><i class="fa fa-arrow-left"></i> Back to List</a>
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
                                        <b>Location:</b> <?php echo htmlspecialchars(!empty($empDetails['location_name']) ? $empDetails['location_name'] : 'N/A'); ?>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mt-1">
                                        <b>Status:</b> <?php echo htmlspecialchars(ewar_formatEmpStatusLabel($empDetails['status'])); ?>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-1">
                                        <b>Assigned Positions:</b> <span class="badge" style="background-color:#337ab7;"><?php echo $heldPosCount; ?></span>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-1">
                                        <b>Pending Menus:</b> <span class="badge" style="background-color:#28a745;"><?php echo (int)$summary['total_menus']; ?></span>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-1">
                                        <b>Total Stages:</b> <span class="badge" style="background-color:#17a2b8;"><?php echo (int)$summary['total_stages']; ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Assigned Positions / Authorities Listing Section -->
                            <div class="panel panel-primary" style="margin-bottom:15px;">
                                <div class="panel-heading clearfix">
                                    <b>Assigned Positions / Authorities</b>
                                    <span class="badge" style="background-color:#fff;color:#337ab7;"><?php echo $heldPosCount; ?></span>
                                </div>
                                <div class="panel-heading" style="background:#f5f5f5;color:#333;">
                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <label for="pos_list_filter"><b>Position Type:</b></label>
                                            <select id="pos_list_filter" class="form-control select2" onchange="loadPositionsData(1)">
                                                <option value="">-- All Assigned Positions --</option>
                                                <?php foreach ($positions as $abbr => $pname) {
                                                    if ($abbr == 'IN') {
                                                        continue;
                                                    } ?>
                                                    <option value="<?php echo htmlspecialchars($abbr); ?>"><?php echo htmlspecialchars($abbr . ' - ' . $pname); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-sm-6 col-xs-6">
                                            <label for="pos_maxRows"><b>Rows:</b></label>
                                            <select id="pos_maxRows" class="form-control" onchange="loadPositionsData(1)">
                                                <option value="10" selected>10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="5000">All</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4 col-md-5 col-sm-6 col-xs-6">
                                            <label for="pos_search"><b>Search Assigned Positions:</b></label>
                                            <input type="text" id="pos_search" class="form-control" onkeyup="debouncedPosLoad()" placeholder="Search position, dept, project, org...">
                                        </div>
                                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" style="margin-top:22px;">
                                            <button type="button" class="btn btn-success btn-sm" onclick="loadPositionsData(1)">Search</button>
                                            <button type="button" class="btn btn-info btn-sm" onclick="resetPosFilters()">Reset</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="panel-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100" id="pos_tableID" style="margin-bottom:0;">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center">Position Code</th>
                                                    <th>Position Name</th>
                                                    <th>Assigned Scope / Entity</th>
                                                    <th>Details / Menu / Employees</th>
                                                    <th>Assigned By</th>
                                                    <th class="text-center">Assigned On</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="pos_table_body">
                                                <tr>
                                                    <td colspan="8" class="text-center">Loading...</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="pos_rows_count clearfix p-2"></div>
                                </div>
                            </div>

                            <!-- Position-wise & Approval-type-wise Breakdown Strip -->
                            <div class="row mb-2">
                                <div class="col-lg-6 col-md-12 mb-1">
                                    <div class="panel panel-default" style="margin-bottom:10px;">
                                        <div class="panel-heading py-1"><b>Pending Menus Count by Position / Role</b> <small class="text-muted">(click to filter)</small></div>
                                        <div class="panel-body p-2">
                                            <?php foreach ($positions as $abbr => $pname) {
                                                $cnt = isset($summary['pos_menu_counts'][$abbr]) ? (int)$summary['pos_menu_counts'][$abbr] : 0;
                                            ?>
                                                <span class="summary-pill pos-pill" data-pos="<?php echo htmlspecialchars($abbr); ?>" onclick="quickFilterPos('<?php echo htmlspecialchars($abbr); ?>')" title="<?php echo htmlspecialchars($pname); ?>">
                                                    <b><?php echo htmlspecialchars($abbr); ?></b>:
                                                    <span class="badge" style="background-color:<?php echo ($cnt > 0) ? '#337ab7' : '#aaa'; ?>;"><?php echo $cnt; ?></span>
                                                </span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12 mb-1">
                                    <div class="panel panel-default" style="margin-bottom:10px;">
                                        <div class="panel-heading py-1"><b>Pending Menus Count by Approval Type</b> <small class="text-muted">(click to filter)</small></div>
                                        <div class="panel-body p-2">
                                            <?php
                                            $typeColors = array(
                                                'IND_NP'   => '#5cb85c',
                                                'PARALLEL' => '#0275d8',
                                                'POS_NP'   => '#5bc0de',
                                                'JP'       => '#f0ad4e',
                                                'SP'       => '#6f42c1',
                                            );
                                            foreach ($approvalTypes as $tCode => $tLabel) {
                                                $tCnt = isset($summary['type_menu_counts'][$tCode]) ? (int)$summary['type_menu_counts'][$tCode] : 0;
                                                $bg = ($tCnt > 0) ? (isset($typeColors[$tCode]) ? $typeColors[$tCode] : '#337ab7') : '#aaa';
                                            ?>
                                                <span class="summary-pill type-pill" data-type="<?php echo htmlspecialchars($tCode); ?>" onclick="quickFilterType('<?php echo htmlspecialchars($tCode); ?>')">
                                                    <b><?php echo htmlspecialchars($tLabel); ?></b>:
                                                    <span class="badge" style="background-color:<?php echo $bg; ?>;"><?php echo $tCnt; ?></span>
                                                </span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Approval / Pending Menus Listing Section -->
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <label for="main_menu_id"><b>Module:</b></label>
                                            <select id="main_menu_id" class="form-control select2" onchange="loadViewData(1)">
                                                <option value="">-- All Modules --</option>
                                                <?php foreach ($empModules as $mid => $mname) { ?>
                                                    <option value="<?php echo (int)$mid; ?>"><?php echo htmlspecialchars($mname); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <label for="view_approval_type"><b>Approval Type:</b></label>
                                            <select id="view_approval_type" class="form-control select2" onchange="loadViewData(1)">
                                                <option value="">-- All Approval Types --</option>
                                                <?php foreach ($approvalTypes as $tCode => $tLabel) { ?>
                                                    <option value="<?php echo htmlspecialchars($tCode); ?>"><?php echo htmlspecialchars($tLabel); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <label for="view_position_type"><b>Position / Role:</b></label>
                                            <select id="view_position_type" class="form-control select2" onchange="loadViewData(1)">
                                                <option value="">-- All Positions --</option>
                                                <?php foreach ($positions as $abbr => $pname) { ?>
                                                    <option value="<?php echo htmlspecialchars($abbr); ?>"><?php echo htmlspecialchars($abbr . ' - ' . $pname); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="col-lg-1 col-md-3 col-sm-4 col-xs-6">
                                            <label for="view_maxRows"><b>Rows:</b></label>
                                            <select id="view_maxRows" class="form-control" onchange="loadViewData(1)">
                                                <option value="10">10</option>
                                                <option value="25" selected>25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="5000">All</option>
                                            </select>
                                        </div>

                                        <div class="col-lg-2 col-md-5 col-sm-8 col-xs-6">
                                            <label for="view_search"><b>Search:</b></label>
                                            <input type="text" id="view_search" class="form-control" onkeyup="debouncedViewLoad()" placeholder="Menu, stage, scope...">
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-12 col-xs-12" style="margin-top:22px;">
                                            <button type="button" class="btn btn-success btn-sm" onclick="loadViewData(1)">Search</button>
                                            <button type="button" class="btn btn-info btn-sm" onclick="resetViewFilters()">Reset</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="panel-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100" id="view_tableID">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="text-center">Sl No.</th>
                                                    <th>Module</th>
                                                    <th>Sub-Module</th>
                                                    <th>Pending / Approval Menu</th>
                                                    <th class="text-center">Cash Range</th>
                                                    <th class="text-center">Stage No.</th>
                                                    <th>Stage Name</th>
                                                    <th class="text-center">Approval Type</th>
                                                    <th>Position / Role</th>
                                                    <th>Position Scope / Details</th>
                                                    <th class="text-center">TAT (Days)</th>
                                                    <th>Stage Remark / Status</th>
                                                </tr>
                                            </thead>
                                            <tbody id="view_table_body">
                                                <tr>
                                                    <td colspan="12" class="text-center">Loading...</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="rows_count clearfix p-2"></div>
                                </div>
                            </div>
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
        var posSearchTimer = null;

        $(document).ready(function() {
            $('.select2').select2();
            loadPositionsData(1);
            loadViewData(1);
        });

        function debouncedPosLoad() {
            clearTimeout(posSearchTimer);
            posSearchTimer = setTimeout(function() {
                loadPositionsData(1);
            }, 300);
        }

        function resetPosFilters() {
            $('#pos_list_filter').val('').trigger('change.select2');
            $('#pos_search').val('');
            loadPositionsData(1);
        }

        function loadPositionsData(page) {
            var payload = {
                section: 'positions',
                emp_id: $('#view_emp_id').val(),
                pos_filter: $('#pos_list_filter').val() || '',
                pos_search: $('#pos_search').val() || '',
                limit: $('#pos_maxRows').val() || 10,
                page: page || 1
            };

            $.ajax({
                type: 'POST',
                url: 'get_employee_wise_approval_view.php',
                data: payload,
                dataType: 'json',
                beforeSend: function() {
                    $('#pos_table_body').html('<tr><td colspan="8" class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>');
                },
                success: function(obj) {
                    $('#pos_table_body').html(obj.tbl);
                    $('.pos_rows_count').html(obj.pgHtml);
                },
                error: function(xhr) {
                    if (xhr.status === 401) {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }
                    $('#pos_table_body').html('<tr><td colspan="8" class="text-center text-danger">Failed to load assigned positions.</td></tr>');
                }
            });
        }

        function navPosPage(page) {
            loadPositionsData(page);
        }

        function debouncedViewLoad() {
            clearTimeout(viewSearchTimer);
            viewSearchTimer = setTimeout(function() {
                loadViewData(1);
            }, 300);
        }

        function quickFilterPos(pos) {
            var curr = $('#view_position_type').val();
            var next = (curr === pos) ? '' : pos;
            $('#view_position_type').val(next).trigger('change');
            $('.pos-pill').removeClass('active-pill');
            if (next !== '') {
                $('.pos-pill[data-pos="' + next + '"]').addClass('active-pill');
            }
        }

        function quickFilterType(typeCode) {
            var curr = $('#view_approval_type').val();
            var next = (curr === typeCode) ? '' : typeCode;
            $('#view_approval_type').val(next).trigger('change');
            $('.type-pill').removeClass('active-pill');
            if (next !== '') {
                $('.type-pill[data-type="' + next + '"]').addClass('active-pill');
            }
        }

        function resetViewFilters() {
            $('#main_menu_id').val('').trigger('change.select2');
            $('#view_approval_type').val('').trigger('change.select2');
            $('#view_position_type').val('').trigger('change.select2');
            $('#view_search').val('');
            $('.summary-pill').removeClass('active-pill');
            loadViewData(1);
        }

        function getViewPayload() {
            return {
                section: 'menus',
                emp_id: $('#view_emp_id').val(),
                main_menu_id: $('#main_menu_id').val() || '',
                approval_type: $('#view_approval_type').val() || '',
                position_type: $('#view_position_type').val() || '',
                search: $('#view_search').val() || '',
                pos_filter: $('#pos_list_filter').val() || '',
                pos_search: $('#pos_search').val() || '',
                limit: $('#view_maxRows').val() || 25
            };
        }

        function loadViewData(page) {
            var payload = getViewPayload();
            payload.page = page || 1;

            $.ajax({
                type: 'POST',
                url: 'get_employee_wise_approval_view.php',
                data: payload,
                dataType: 'json',
                beforeSend: function() {
                    $('#view_table_body').html('<tr><td colspan="12" class="text-center"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</td></tr>');
                },
                success: function(obj) {
                    $('#view_table_body').html(obj.tbl);
                    $('.rows_count').html(obj.pgHtml);
                },
                error: function(xhr) {
                    if (xhr.status === 401) {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }
                    $('#view_table_body').html('<tr><td colspan="12" class="text-center text-danger">Failed to load details.</td></tr>');
                }
            });
        }

        function navPage(page) {
            loadViewData(page);
        }

        function submitViewExport(url, filename) {
            var payload = getViewPayload();
            var formData = new FormData();
            Object.keys(payload).forEach(function(k) {
                formData.append(k, payload[k]);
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

        function downloadViewExcel() {
            submitViewExport('employee_wise_approval_view_excel.php', 'employee_approval_details_<?php echo $empId; ?>.csv');
        }

        function downloadViewPdf() {
            submitViewExport('employee_wise_approval_view_pdf.php', 'employee_approval_details_<?php echo $empId; ?>.pdf');
        }
    </script>
<?php } ?>