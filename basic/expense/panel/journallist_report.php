<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
?>
<title>All Journal Expense List : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/expense/panel/css/common_css.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 "></div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder  text-center">All Journal Expense List</h4>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a class="btn btn-social-icon" data-toggle="modal" data-target="#exampleModal" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color:rgb(157, 5, 0);"></i></a>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <input type="hidden" id="currentstatus" value="">
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Created From:</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Created To:</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onChange="load_data('', 0,'1')" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label><b>Expense For:</b></label>
                                                    <select name="eid" id="eid" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">--Select Employee--</option>
                                                        <?php

                                                        $result = mysqli_query($con, "SELECT x.ref_id, x.position, y.id,y.fullname AS name, y.status, d.dept_name, p.employee_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN exp_journal_entry p ON p.employee_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND x.emp_name = p.employee_name UNION SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name, p.employee_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN exp_journal_entry p ON p.employee_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = p.employee_name ORDER BY employee_name ASC");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            $details = '';
                                                            //echo '<option value="' . $fetch->employee_name . '">' . $fetch->fullname . '</option>';
                                                            if ($fetch->employee_name == 0) {
                                                                $details = 'Other';
                                                            } else {
                                                                $details = $fetch->name;
                                                                if (!empty($fetch->dept_name) && !empty($fetch->position)) {
                                                                    $details .= ' (' . $fetch->dept_name . ', ' . $fetch->position . ')';
                                                                }
                                                            }
                                                            echo '<option value="' . $fetch->employee_name . '">' . $details . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pid"><b>Reference No.:</b></label>
                                                    <select name="refn_no" id="refn_no" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option class="w3-opacity" value=""> ---Select Reference No.--- </option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT `ref_no` FROM `exp_journal_entry` ORDER BY id ASC");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->ref_no . '">' . $fetch->ref_no . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pname">Project</label>
                                                    <select class="form-control select2" name="projectnm" id="projectnm" onChange="load_data('', 0,'1')">
                                                        <option class="w3-opacity" value=""> ---Select Project --- </option>
                                                        <?php
                                                        $result =  mysqli_query($con, "SELECT y.`pname`, y.`id` FROM `prj_project` y WHERE y.`status`='1' ");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->id . '">' . $fetch->pname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pid"><b>Sub Project:</b></label>
                                                    <select id="subprojectid" name="subproject" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option class="w3-opacity" value=""> ---Select Sub Project --- </option>
                                                         <?php
                                                        $result =  mysqli_query($con, "SELECT y.`spname`, y.`id` FROM `prj_subproject` y WHERE y.status='1'");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            echo '<option value="' . $fetch->id . '">' . $fetch->spname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Expense date:</label>
                                                    <input type="date" name="exp_date" id="exp_date" class="form-control" placeholder="To Date" onChange="load_data('', 0,'1')" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="fullname">Created By:</label>
                                                    <select class="form-control select2" name="fullname" id="fullname" onChange="load_data('', 0,'1')">
                                                        <option class="w3-opacity" value=""> ---Select Created By--- </option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT x.ref_id, x.position, y.id,y.fullname AS fullname, y.status, d.dept_name, p.employee_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN exp_journal_entry p ON p.employee_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND x.emp_name = p.employee_name UNION SELECT x.ref_id, x.position, y.id, y.fullname AS fullname, y.status, d.dept_name, p.employee_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN exp_journal_entry p ON p.employee_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id = p.employee_name ORDER BY employee_name ASC");
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                            $details = '';
                                                            if ($fetch->employee_name == '0') {
                                                                $details = 'Other';
                                                            } else {
                                                                $details = $fetch->fullname;
                                                                if (!empty($fetch->dept_name) && !empty($fetch->position)) {
                                                                    $details .= ' (' . $fetch->dept_name . ', ' . $fetch->position . ')';
                                                                }
                                                            }
                                                            echo '<option value="' . $fetch->fullname . '">' . $details . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="tamnt">Total amount:</label>
                                                    <input type="text" class="form-control" id="searchTamnt" name="searchTamnt" placeholder="Search  Amount" onChange="load_data('', 0,'1')">
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                <label for="pname">Search:</label>
                                                <div class="form-group input-group">
                                                    <input type="text" name="altbsurch" id="altbsurch" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control" name="state" id="maxRows" onChange="load_data('', 0,'1')">
                                                        <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                                                echo "selected";
                                                                            } ?>>10</option>
                                                        <option value="25" <?php if ($_SESSION['maxRow'] == '25') {
                                                                                echo "selected";
                                                                            } ?>>25</option>
                                                        <option value="50" <?php if ($_SESSION['maxRow'] == '50') {
                                                                                echo "selected";
                                                                            } ?>>50</option>
                                                        <option value="100" <?php if ($_SESSION['maxRow'] == '100') {
                                                                                echo "selected";
                                                                            } ?>>100</option>
                                                        <option value="200" <?php if ($_SESSION['maxRow'] == '200') {
                                                                                echo "selected";
                                                                            } ?>>200</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                                                <div class="text-center">
                                                    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0,'1')">
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-9 col-sm-4 col-xs-12 mt-2">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                    <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead>
                                            <tr class="bg-dark">
                                                <th class="text-center">Slno</th>
                                                <th class="text-center" id="refrn_no">Ref No.</th>
                                                <th class="text-center" id="expe_dt">Expense date</th>
                                                <th class="text-center" id="expesht_no">Expense Sheet Number</th>
                                                <th class="text-center" id="expn_for">Expense For</th>
                                                <th class="text-center" id="prjct">Project</th>
                                                <th class="text-center" id="subprjct">Sub Project</th>
                                                <th class="text-center" id="total_amt">Total Amount</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center" id="fullname">Created By</th>
                                                <th class="text-center" id="create">Created On</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        $result = "SELECT x.`id`, x.`ref_no`, x.`entered_by`, x.`entered_by_empcode`, x.`empcode`, x.`emptype`, x.`empprjcord`, x.`empdepthd`, x.`employee_name`, x.`enteredfor_empcode`, x.`project`, x.`subproject`, x.`billing_milestone`, x.`total_amount`, x.`dt`, x.`apprvl_stg`, x.`finl_aprvl`, x.`organisation`, x.`shtno`, x.`sht_attch`, x.`msg`, x.`created_by`, x.`created_on`, x.`status`, x.`is_new`,y.fullname, p.pname, psp.spname, o.organisation AS orgname,a.`fullname` FROM `exp_journal_entry` x INNER JOIN  mstr_emp y ON x.employee_name = y.id INNER JOIN prj_project p ON x.project = p.id INNER JOIN prj_subproject psp ON x.subproject = psp.id INNER JOIN prj_organisation o ON x.organisation = o.id INNER JOIN `mstr_emp` a ON x.`created_by` = a.`id` WHERE x.status = '1'";
                                        ?>
                                        <tbody></tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sreedhar part started hear -->
                <style>
                    @keyframes blink {
                        0% {
                            opacity: 1;
                        }

                        50% {
                            opacity: 50%;
                        }

                        100% {
                            opacity: 1;
                        }
                    }
                </style>
                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <h4 class="modal-title" id="exampleModalLabel">Download Detailed Excel Report</h4>
                            </div>
                            <div class="modal-body">
                                <small style="text-align:center;color:red; display:block; margin-bottom:10px; animation: blink 1s infinite;">
                                    The report will include records created in the last 9 months, based on the dates you select.
                                </small>

                                <form id="dateRangeForm">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="startdate">From Date (Minimum):</label>
                                                <input type="date" id="startdate" name="startdate" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="todate">To Date (Maximum):</label>
                                                <input type="date" id="todate" name="todate" class="form-control" required>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-danger" onclick="validateAndSubmit()">Download Report</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="loader" style="display:none">
                    <div id="preloader-background">
                        <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in">
                            <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                        </svg>
                    </div>
                </div>
                <!-- Sreedhar part end hear 21-12*-2024 -->

            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<!-- Excle Downlod Script  Sreedhar part start-->
<script>
    $(document).ready(function() {
        $('#exampleModal').on('shown.bs.modal', function() {
            var today = new Date();
            var todayFormatted = today.toISOString().split('T')[0];

            $('#todate').val(todayFormatted);
            $('#todate').attr('max', todayFormatted); // Restrict future dates

            var NineMonthsAgo = new Date();
            NineMonthsAgo.setMonth(NineMonthsAgo.getMonth() - 9);
            NineMonthsAgo.setDate(NineMonthsAgo.getDate() + 2);
            var NineMonthsAgoFormatted = NineMonthsAgo.toISOString().split('T')[0];

            $('#startdate').val(NineMonthsAgoFormatted);
            $('#startdate').attr('max', todayFormatted); // Restrict future dates
        });

    });
    $('#startdate, #todate').on('change', function() {
        var startDate = $('#startdate').val();
        var endDate = $('#todate').val();

        if (startDate && endDate) {
            var start = new Date(startDate);
            var end = new Date(endDate);
            var NineMonthsLater = new Date(start);
            NineMonthsLater.setMonth(NineMonthsLater.getMonth() + 9);

            if (end > NineMonthsLater) {
                alert('The date range cannot exceed 9 months.');
                $('#todate').val('');
            }
        }
    });


    function validateAndSubmit() {
        var startDate = $('#startdate').val();
        var endDate = $('#todate').val();
        if (!startDate || !endDate) {
            alert('Please select both start and end dates.');
            return;
        }

        if (startDate > endDate) {
            alert('Start Date cannot be later than End Date.');
            return;
        }

        load_data('', 0, 999);
        // AJAX function to all activity || Santosh
        allActivity('All Excel Data');
        // End
    }
</script>
<!-- Sreedhar part End hear -->


<script>
    function FilterkeyWord_all_table() {
        // Count td if you want to search on all table instead of specific column
        var count = $('table').children('tbody').children('tr:first-child').children('td').length;
        // Declare variables
        var input, filter, table, tr, td, i;
        input = document.getElementById("altbsurch");
        var input_value = document.getElementById("altbsurch").value;
        filter = input.value.toLowerCase();
        if (input_value != '') {
            var table = document.getElementById("pro_id");
            var tr = table.getElementsByTagName("tr");
            // Loop through all table rows, and hide those who don't match the search query
            for (i = 1; i < tr.length; i++) {
                var flag = 0;
                for (j = 0; j < count; j++) {
                    td = tr[i].getElementsByTagName("td")[j];
                    if (td) {
                        var td_text = td.innerHTML;
                        if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                            flag = 1;
                        } else {
                            //DO NOTHING
                        }
                    }
                }
                if (flag == 1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        } else {
            //RESET TABLE
            $('#maxRows').trigger('change');
        }
    }
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function() {
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO FILTER
        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label>
                           <input type="checkbox" value="${ele}">
                           <span>${ele}</span>
                       </label>`;
            }).join('')
        );
        // CHECK ALL CHECKBOXES WHEN PAGE LOAD
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all') {
                if (status) {
                    $('#pro_id td, #pro_id th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#pro_id td, #pro_id th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#pro_id td, #pro_id th').toggle(status);
            } else {
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    var menuItems = document.querySelectorAll('.nav.nav-tabs li');
    menuItems.forEach(function(menuItem) {
        menuItem.addEventListener('click', function() {
            // Remove the 'active' class from all menu items
            menuItems.forEach(function(item) {
                item.classList.remove('active');
            });
            // Add the 'active' class to the clicked menu item
            this.classList.add('active');
        });
    });
    document.getElementById('searchTamnt').addEventListener('input', function() {
        // Get the search value
        var searchValue = this.value.toLowerCase();
        // Get all options in the select dropdown
        var options = document.getElementById('tamnt').options;
        // Iterate through each option and hide/show based on the search value
        for (var i = 0; i < options.length; i++) {
            var optionText = options[i].text.toLowerCase();
            var optionValue = options[i].value.toLowerCase();
            var option = options[i];
            if (optionText.includes(searchValue) || optionValue.includes(searchValue)) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        }
    });
</script>
<script>
    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLJrnlPay', window.location.href);
    }

    function load_data(current, start, CallType) {
        // CallType == 1 - Normal Pagintion , 999 - Advance Excel (sreedhar)  -- Created
        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "journallist_report"; //chetan 
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var expdt = $('#exp_date').val();
        var eid = $('#eid').val();
        var refn_no = $('#refn_no').val();
        var projectnm = $('#projectnm').val();
        var subprojectid = $('#subprojectid').val();
        var total_amount = $('#searchTamnt').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (expdt != '') {
            query += " AND x.`dt` = '" + expdt + "'";
        }
        if (eid != '') {
            query += " AND x.employee_name = '" + eid + "'";
        }
        if (refn_no != '') {
            query += " AND x.`ref_no` = '" + refn_no + "'";
        }
        if (projectnm != '') {
            query += " AND p.`id` = '" + projectnm + "'";
        }
        if (subprojectid != '' && subprojectid != '0') {
            query += " AND psp.`id` = '" + subprojectid + "'";
        }
        if (total_amount != '') {
            query += " AND x.`total_amount` = '" + total_amount + "'";
        }
        if (fullname != '') {
            query += " AND a.`fullname` = '" + fullname + "'";
        }

        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +
                "%' OR x.`dt` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" + altbsurch + "%' OR p.`pname` LIKE '%" + altbsurch + "%' OR psp.`spname` LIKE '%" + altbsurch + "%' OR x.`req_no` LIKE '%" + altbsurch + "%' OR x.`employee_name` LIKE '%" + altbsurch +
                "%' )";
        }

        if (CallType == '999') {
            var startdate = $("#startdate").val();
            var todate = $("#todate").val();
            query += " AND x.`dt` BETWEEN '" + startdate + "' AND '" + todate + "'";
        }

        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.`id` DESC";
        }

        if (field == 'refrn_no') {
            query += " ORDER BY x.`ref_no`";
        }
        if (field == 'expe_dt') {
            query += " ORDER BY x.`dt`";
        }
        if (field == 'expesht_no') {
            query += " ORDER BY x.`shtno`";
        }
        if (field == 'expn_for') {
            query += " ORDER BY x.`employee_name`";
        }
        if (field == 'prjct') {
            query += " ORDER BY p.`pname`";
        }
        if (field == 'subprjct') {
            query += " ORDER BY psp.`spname`";
        }
        if (field == 'total_amt') {
            query += " ORDER BY x.`total_amount`";
        }
        if (field == 'create') {
            query += " ORDER BY x.`created_on`";
        }
        if (field == 'fullname') {
            query += " ORDER BY x.`created_by`";
        }

        query += sortby;


        if (CallType == '999') {

            $.ajax({
                url: "downExljournallist.php",
                method: "POST",
                data: {
                    query: query,
                    startdate: startdate,
                    todate: todate
                },
                beforeSend: function() {
                    $("#loader").show();
                },
                responseType: 'blob',
                success: function(data) {
                    setTimeout(function() {
                        $("#loader").hide();
                    }, 1000);
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'JournalExpenseEntryReports.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
        } else { // This is for the pagination 
            $.ajax({
                url: "journallist_get_data.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    pageName: pgNm,
                    start: start
                },
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    //alert(data);
                    var obj = jQuery.parseJSON(data);
                    //var obj = JSON.stringify(data);
                    // console.log(obj['tbl']);
                    $('tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);
                }
            })
        }
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        load_data('', 0, '1');
        $('#pro_id th').addClass('sorting');
    });
    $('#pro_id th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data('', 0, '1');
    });

    //  live search of total amount 
    $('#searchTamnt').on('input', function() {
        var searchValue = $(this).val().toLowerCase();
        $('#pro_id tbody tr').each(function() {
            var totalAmount = $(this).find('td:eq(4)').text().toLowerCase();
            if (totalAmount.includes(searchValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
</script>
<script>
    function downloadexcel() {
        var query = "<?php echo $result; ?>";
        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var expdt = $('#exp_date').val();
        var eid = $('#eid').val();
        var refn_no = $('#refn_no').val();
        var projectnm = $('#projectnm').val();
        var subprojectid = $('#subprojectid').val();
        var total_amount = $('#searchTamnt').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (expdt != '') {
            query += " AND x.`dt` = '" + expdt + "'";
        }
        if (eid != '') {
            query += " AND x.employee_name = '" + eid + "'";
        }
        if (refn_no != '') {
            query += " AND x.`ref_no` = '" + refn_no + "'";
        }
        if (projectnm != '') {
            query += " AND p.`id` = '" + projectnm + "'";
        }
        if (subprojectid != '' && subprojectid != '0') {
            query += " AND psp.`id` = '" + subprojectid + "'";
        }
        if (total_amount != '') {
            query += " AND x.`total_amount` = '" + total_amount + "'";
        }
        if (fullname != '') {
            query += " AND a.`fullname` = '" + fullname + "'";
        }

        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +
                "%' OR x.`dt` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" + altbsurch + "%' OR p.`pname` LIKE '%" + altbsurch + "%' OR psp.`spname` LIKE '%" + altbsurch + "%' OR x.`req_no` LIKE '%" + altbsurch + "%' OR x.`employee_name` LIKE '%" + altbsurch +
                "%' )";
        }
        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.`id` DESC";
        }

        if (field == 'refrn_no') {
            query += " ORDER BY x.`ref_no`";
        }
        if (field == 'expe_dt') {
            query += " ORDER BY x.`dt`";
        }
        if (field == 'expesht_no') {
            query += " ORDER BY x.`shtno`";
        }
        if (field == 'expn_for') {
            query += " ORDER BY x.`employee_name`";
        }
        if (field == 'prjct') {
            query += " ORDER BY p.`pname`";
        }
        if (field == 'subprjct') {
            query += " ORDER BY psp.`spname`";
        }
        if (field == 'total_amt') {
            query += " ORDER BY x.`total_amount`";
        }
        if (field == 'create') {
            query += " ORDER BY x.`created_on`";
        }
        if (field == 'fullname') {
            query += " ORDER BY x.`created_by`";
        }

        query += sortby;
        //alert(query);

        window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/journallist_rprt_download_excel.php?query=" + query);
        // AJAX function to all activity || Santosh
        allActivity('Excel Data');
        // End
    }

    function downloadexcel_all() {
        var query = "<?php echo $result; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var expdt = $('#exp_date').val();
        var eid = $('#eid').val();
        var refn_no = $('#refn_no').val();
        var projectnm = $('#projectnm').val();
        var subprojectid = $('#subprojectid').val();
        var total_amount = $('#searchTamnt').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (expdt != '') {
            query += " AND x.`dt` = '" + expdt + "'";
        }
        if (eid != '') {
            query += " AND x.employee_name = '" + eid + "'";
        }
        if (refn_no != '') {
            query += " AND x.`ref_no` = '" + refn_no + "'";
        }
        if (projectnm != '') {
            query += " AND p.`id` = '" + projectnm + "'";
        }
        if (subprojectid != '' && subprojectid != '0') {
            query += " AND psp.`id` = '" + subprojectid + "'";
        }
        if (total_amount != '') {
            query += " AND x.`total_amount` = '" + total_amount + "'";
        }
        if (fullname != '') {
            query += " AND a.`fullname` = '" + fullname + "'";
        }

        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +
                "%' OR x.`dt` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" + altbsurch + "%' OR p.`pname` LIKE '%" + altbsurch + "%' OR psp.`spname` LIKE '%" + altbsurch + "%' OR x.`req_no` LIKE '%" + altbsurch + "%' OR x.`employee_name` LIKE '%" + altbsurch +
                "%' )";
        }
        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.`id` DESC";
        }

        if (field == 'refrn_no') {
            query += " ORDER BY x.`ref_no`";
        }
        if (field == 'expe_dt') {
            query += " ORDER BY x.`dt`";
        }
        if (field == 'expesht_no') {
            query += " ORDER BY x.`shtno`";
        }
        if (field == 'expn_for') {
            query += " ORDER BY x.`employee_name`";
        }
        if (field == 'prjct') {
            query += " ORDER BY p.`pname`";
        }
        if (field == 'subprjct') {
            query += " ORDER BY psp.`spname`";
        }
        if (field == 'total_amt') {
            query += " ORDER BY x.`total_amount`";
        }
        if (field == 'create') {
            query += " ORDER BY x.`created_on`";
        }
        if (field == 'fullname') {
            query += " ORDER BY x.`created_by`";
        }

        query += sortby;
        //alert(query);

        window.location.replace("<?php echo SITE_URL; ?>/basic/expense/panel/journallist_rprt_download_with_all_excel.php?query=" + query);
        // AJAX function to all activity || Santosh
        allActivity('All Excel Data');
        // End
    }
</script>
<script type="text/javascript">

// #Sreedhar Commented this as no need of this 30-07-2026
    // $("#projectnm").change(function() {
    //     var projectnm = $("#projectnm").val();
    //     if (projectnm != '') {
    //         $.ajax({
    //             url: "sbprojectnm.php",
    //             data: {
    //                 prjnm: projectnm
    //             },
    //             type: 'POST',
    //             success: function(hulk) {
    //                 var pd = $.trim(hulk);
    //                 $("#subprojectid").html(pd);
    //             }
    //         });
    //     }
    // })
    // AJAX function to all activity || Santosh
    var module = "Expense";
    var sub_module = "Expense Report";
    var sub_sub_module = "All Expense Report";
    var sub_sub_module2 = "All Journal Expense List";
    var module_dtls = "expense/panel/journallist_report.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";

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
            success: function(response) {
                console.log('All Activity:', response);
            },
            error: function(xhr, status, error) {
                console.error('Error in All Activity AJAX request:', error);
            }
        });
    }
    // End
</script>