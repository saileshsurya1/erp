<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
?>
<!-- <script src="https://cdn.jsdelivr.net/gh/linways/table-to-excel@v1.0.4/dist/tableToExcel.js"></script> -->
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<title>All Activities Record List : Suryam Group</title>

<style type="text/css">
    .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }

    .table_column_filter {
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
    }

    .table_column_filter.open {
        display: block;
    }

    #listing_tableID th.actv,
    #listing_tableID td.actv {
        display: table-cell;
    }

    /**.table_column_filter */
    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }

    .table_column_filter .toggles span {
        font-size: 12px;
    }

    /*Deenabandhu*/
    .dropdown-filter-dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-filter-icon:hover {
        cursor: pointer;
    }

    .checkbox-container {
        max-height: 400px;
        overflow-y: scroll;
    }

    .dropdown-filter-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
        padding-bottom: 5px;
        padding-top: 5px;
        padding-right: 5px;
        padding-left: 5px;
        top: 26px;
    }

    .dropdown-filter-content div {
        margin-top: 5px;
        margin-left: 5px;
        margin-right: 5px;
        margin-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-search {
        margin-bottom: 10px;
        margin-top: 10px;
    }

    .dropdown-filter-content div.dropdown-filter-sort {
        padding-top: 5px;
        padding-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-sort:hover {
        background-color: #e1e5e7;
        cursor: pointer;
    }

    .dropdown-filter-content div.dropdown-filter-sort span {
        margin-right: 5px;
        margin-left: 5px;
        margin-top: 5px;
        margin-bottom: 5px;
        color: #000000;
    }

    .pagination>li {
        float: left;
        list-style-type: none;
        cursor: pointer;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #listing_tableID thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }

    .side {
        justify-content: end;
    }

    th#act {
        width: 7%;
    }

    table th.sorting:after,
    table th.sorting.asc:after,
    table th.sorting.desc:after {
        float: none;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
        margin-left: 0.5em;
    }

    table th.sorting:after {
        content: "\f0dc";
    }

    table th.sorting.asc:after {
        content: "\f0de";
    }

    table th.sorting.desc:after {
        content: "\f0dd";
    }
</style>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 mt-3">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <span class="col-lg-3 col-md-3 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs" id="tab">
                                <?php
                                $result = mysqli_query($con, "SELECT COUNT(*) as ttl_count FROM tbl_all_activity");
                                $total_results = mysqli_fetch_object($result);
                                ?>
                                <li class="active">
                                    <a href="all_activity_report.php" onclick="" aria-expanded="true">All <span class="badge"><?php echo $total_results->ttl_count; ?></span></a>
                                </li>
                            </ul>
                        </span>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">All Activities Record Lists</h5>
                            <marquee>
                                <p class="mb-0 text-danger">All Activities Record Lists || All Activities Record Lists</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF" onclick="pdfWithAllAllActvts()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" id="dataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="customExcel()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <!-- <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllAllActvts()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                            </div>
                        </div>
                    </div>
                    <!-- ...... table ...... -->
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <form class="" name="search" method="get" action="">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="srcname" id="srcname" class="form-control select2">
                                                        <option value="">-- Select Employee --</option>
                                                        <?php
                                                        $getNames = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` ORDER BY `fullname`");
                                                        $numrows = mysqli_num_rows($getNames);
                                                        if ($numrows > 0) {
                                                            while ($fetchDetails = mysqli_fetch_object($getNames)) {
                                                                $name = $fetchDetails->fullname;
                                                                $id = $fetchDetails->id;
                                                        ?>
                                                                <option value="<?= $id; ?>"> <?= $name; ?> </option>
                                                        <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="srcempid" id="srcempid" class="form-control select2">
                                                        <option value="">-- Select Employee ID --</option>
                                                        <?php
                                                        $getemp_id = mysqli_query($con, "SELECT `employee_id` FROM `hr_employee_service_register` GROUP BY employee_id ORDER BY employee_id");
                                                        $numrows = mysqli_num_rows($getemp_id);
                                                        if ($numrows > 0) {
                                                            while ($fetchempidDetails = mysqli_fetch_object($getemp_id)) {
                                                                $emp_id = $fetchempidDetails->employee_id;
                                                        ?>
                                                                <option value="<?= $emp_id; ?>"> <?= $emp_id; ?> </option>
                                                        <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="srcdepartment" id="srcdepartment" class="form-control select2">
                                                        <option value="">-- Select Department --</option>
                                                        <?php
                                                        $getdeptames = mysqli_query($con, "SELECT `id`,`dept_name` FROM `hr_department` ORDER BY `dept_name` ASC");
                                                        $numrows = mysqli_num_rows($getdeptames);
                                                        if ($numrows > 0) {
                                                            while ($fetchlctnDetails = mysqli_fetch_object($getdeptames)) {
                                                                $lctnid = $fetchlctnDetails->id;
                                                                $deptame = $fetchlctnDetails->dept_name;
                                                        ?>
                                                                <option value="<?= $lctnid; ?>"> <?= $deptame; ?> </option>
                                                        <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="srclocation" id="srclocation" class="form-control select2">
                                                        <option value="">-- Select Location --</option>
                                                        <?php
                                                        $getlctnNames = mysqli_query($con, "SELECT `id`,`lname` FROM `hr_location` ORDER BY `lname` ASC");
                                                        $numrows = mysqli_num_rows($getlctnNames);
                                                        if ($numrows > 0) {
                                                            while ($fetchlctnDetails = mysqli_fetch_object($getlctnNames)) {
                                                                $lctnid = $fetchlctnDetails->id;
                                                                $lctnname = $fetchlctnDetails->lname;
                                                        ?>
                                                                <option value="<?= $lctnid; ?>"> <?= $lctnname; ?> </option>
                                                        <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="input-group">
                                                        <input type="text" name="frmdate" class="form-control frmdatepkr" id="frmdate" value="" placeholder="Form Date">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="input-group">
                                                        <input type="text" name="todate" class="form-control todatepkr" id="todate" value="" placeholder="To Date">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="srcposition" id="srcposition" class="form-control select2">
                                                        <option value="">-- Select Position --</option>
                                                        <?php
                                                        $getPositions = mysqli_query($con, "SELECT `position` FROM `hr_employee_service_register` WHERE `position` IS NOT NULL AND `position` != '' GROUP BY position ORDER BY position");
                                                        $numrows = mysqli_num_rows($getPositions);
                                                        if ($numrows > 0) {
                                                            while ($fetchPositionDetails = mysqli_fetch_object($getPositions)) {
                                                                $position = $fetchPositionDetails->position;
                                                        ?>
                                                                <option value="<?= $position; ?>"> <?= $position; ?> </option>
                                                        <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="srcmodule" id="srcmodule" class="form-control select2">
                                                        <option value="">-- Select Module --</option>
                                                        <?php
                                                        $getmodules = mysqli_query($con, "SELECT `module` FROM `tbl_all_activity` GROUP BY module ORDER BY module");
                                                        $numrows = mysqli_num_rows($getmodules);
                                                        if ($numrows > 0) {
                                                            while ($fetchmodulesDetails = mysqli_fetch_object($getmodules)) {
                                                                $module = $fetchmodulesDetails->module;
                                                        ?>
                                                                <option value="<?= $module; ?>"> <?= $module; ?> </option>
                                                        <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" id="srcsubmodule" name="srcsubmodule">
                                                        <option value="">-- Select Sub Module --</option>
                                                        <?php
                                                        $getsubmodules = mysqli_query($con, "SELECT `sub_module` FROM `tbl_all_activity` GROUP BY sub_module ORDER BY sub_module");
                                                        $numrows = mysqli_num_rows($getsubmodules);
                                                        if ($numrows > 0) {
                                                            while ($fetchsubmodulesDetails = mysqli_fetch_object($getsubmodules)) {
                                                                $submodule = $fetchsubmodulesDetails->sub_module;
                                                        ?>
                                                                <option value="<?= $submodule; ?>"> <?= $submodule; ?> </option>
                                                        <?php }
                                                        } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="num_rows mb-1">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control" name="state" id="maxRows" onChange="load_data('',0)">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="200">200</option>
                                                        <option value="5000">Show All Records</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
                                                <div class="input-group mb-1 custom-search-form">
                                                    <input type="text" class="form-control" id="search_input_all" onkeyup="load_data()" placeholder="Search...">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button"><i class="fa fa-search"></i></button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="pull-right">
                                                    <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success" onclick="load_data('',0)">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                    <span class="pull-left table_filtericon mr-2" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                    </form>
                                </div>
                            </div>
                            <div class="panel-body p-0" id="resultDetails">
                                <div class="tab-content">
                                    <div class="tab-pane fade active in" id="tab-info-1">
                                        <div class="table-responsive">

                                            <table class="table table-striped table-bordered table-hover text-center w-100" id="listing_tableID">
                                                <thead class="bg-dark">
                                                    <tr>
                                                        <th id="slnocol" class="sorting">Sl No.</th>
                                                        <th id="empname" class="text-center sorting">Employee Name</th>
                                                        <th id="empid" class="text-center sorting">Employee ID</th>
                                                        <th id="dept" class="text-center sorting">Department</th>
                                                        <th id="location" class="text-center sorting">Location</th>
                                                        <th id="position" class="text-center sorting">Position</th>
                                                        <th id="module" class="text-center sorting">Module</th>
                                                        <th id="sub_module" class="text-center sorting">Sub Module</th>
                                                        <th id="sub_sub_module" class="text-center sorting">Sub Sub Module</th>
                                                        <th id="sub_sub_module2" class="text-center sorting">Sub Sub Module 2</th>
                                                        <th id="status" class="text-center sorting">Status</th>
                                                        <th id="ip_address" class="text-center sorting">IP Address</th>
                                                        <th id="datecol" class="text-center sorting">Created On</th>
                                                        <th id="operation" class="text-center sorting">Operation</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="all_data">
                                                    <?php
                                                    $res = "SELECT t.*, b.fullname, a.employee_id, a.position, l.lname, d.dept_name FROM tbl_all_activity t JOIN mstr_emp b ON t.emp_id = b.id LEFT JOIN hr_employee_service_register a ON ( (a.ref_id = 0 AND a.emp_name = b.id) OR (a.ref_id != 0 AND b.mstr_ref_id = a.ref_id) ) LEFT JOIN hr_department d ON a.department_id = d.id LEFT JOIN hr_location l ON a.location_id = l.id WHERE t.status = '1'";
                                                    ?>
                                                </tbody>

                                            </table>
                                            <div class="rows_count"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
    //tooltip mouseover PDF / xsl
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
    // Table column filter dynamic
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#listing_tableID th').map(function() {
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
                    $('#listing_tableID td, #listing_tableID th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#listing_tableID td, #listing_tableID th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#listing_tableID td, #listing_tableID th').toggle(status);
            } else {
                $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });

    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    // $(document).on('click', function(e) {
    //     $(".table_column_filter").removeClass("open");
    // });
</script>

<script>
    function convertDateFormat(inputDate) {
        var dateArray = inputDate.split('/');
        var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);
        if (isNaN(formattedDate.getTime())) {
            return null;
        }
        var year = formattedDate.getFullYear();
        var month = String(formattedDate.getMonth() + 1).padStart(2, '0');
        var day = String(formattedDate.getDate()).padStart(2, '0');
        var result = year + '-' + month + '-' + day;
        return result;
    }

    function load_data(current, start) {
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNo = current;
        var frmdate = $("#frmdate").val();
        var newfrmDate = convertDateFormat(frmdate);

        var todate = $("#todate").val();
        var newtoDate = convertDateFormat(todate);
        var srcname = $("#srcname").val();
        var srcempid = $("#srcempid").val();
        var srcdepartment = $("#srcdepartment").val();
        var srclocation = $("#srclocation").val();
        var srcposition = $("#srcposition").val();
        var srcmodule = $("#srcmodule").val();
        var srcsubmodule = $("#srcsubmodule").val();
        var search_input_all = $("#search_input_all").val();

        var limit = $('#maxRows').val();
        query = "<?php echo $res; ?>";

        if (newfrmDate !== null && newtoDate !== null) {
            query += " AND date(t.`created_on`) BETWEEN '" + newfrmDate + "' AND '" + newtoDate + "'";
        } else if (newfrmDate !== null) {
            query += " AND t.`created_on` LIKE '%" + newfrmDate + "%'";
        } else if (newtoDate !== null) {
            query += " AND t.`created_on` LIKE '%" + newtoDate + "%'";
        }
        if (srcname != '') {
            query += " AND b.`id`='" + srcname + "'";
        }
        if (srcempid != '') {
            query += " AND a.`employee_id`='" + srcempid + "'";
        }
        if (srclocation != '') {
            query += " AND l.`id`='" + srclocation + "'";
        }
        if (srcdepartment != '') {
            query += " AND d.`id`='" + srcdepartment + "'";
        }
        if (srcposition != '') {
            query += " AND a.`position`='" + srcposition + "'";
        }
        if (srcmodule != '') {
            query += " AND t.`module`='" + srcmodule + "'";
        }
        if (srcsubmodule != '') {
            query += " AND t.`sub_module`='" + srcsubmodule + "'";
        }

        if (search_input_all != '') {
            query += " AND ( b.`fullname` LIKE '%" + search_input_all + "%' OR a.`employee_id` LIKE '%" + search_input_all + "%' OR d.`dept_name` LIKE '%" + search_input_all + "%' OR l.`lname` LIKE '%" + search_input_all + "%' OR a.`position` LIKE '%" + search_input_all + "%' OR t.`module` LIKE '%" + search_input_all + "%' OR t.`sub_module` LIKE '%" + search_input_all + "%' OR t.`sub_sub_module` LIKE '%" + search_input_all + "%' OR t.`sub_sub_module2` LIKE '%" + search_input_all + "%' OR DATE_FORMAT(t.`created_on`, '%d-%m-%Y') LIKE '%" + search_input_all + "%')";
        }

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY t.created_on DESC ";
        }
        if (field == 'slnocol') {
            query += " ORDER BY t.`id`";
        }
        if (field == 'empname') {
            query += " ORDER BY b.`fullname`";
        }
        if (field == 'empid') {
            query += " ORDER BY a.`employee_id`";
        }
        if (field == 'dept') {
            query += " ORDER BY d.`dept_name`";
        }
        if (field == 'location') {
            query += " ORDER BY l.`lname`";
        }
        if (field == 'position') {
            query += " ORDER BY a.`position`";
        }
        if (field == 'module') {
            query += " ORDER BY t.`module`";
        }
        if (field == 'sub_module') {
            query += " ORDER BY t.`sub_module`";
        }
        if (field == 'sub_sub_module') {
            query += " ORDER BY t.`sub_sub_module`";
        }
        if (field == 'sub_sub_module2') {
            query += " ORDER BY t.`sub_sub_module2`";
        }
        if (field == 'status') {
            query += " ORDER BY t.`status_details`";
        }
        if (field == 'ip_address') {
            query += " ORDER BY t.`ip_address`";
        }
        if (field == 'datecol') {
            query += " ORDER BY t.`created_on`";
        }
        if (field == 'operation') {
            query += " ORDER BY t.`id`";
        }

        query += sortby;

        $.ajax({
            type: 'POST',
            url: 'get_all_activity.php',
            data: {
                query: query,
                page: pgNo,
                limit: limit,
                start: start
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('tbody').html(obj['tbl']);
                $('.rows_count').html(obj['pgHtml']);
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
        $('#listing_tableID th').addClass('sorting');
    });
    $('#listing_tableID th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
</script>


<script>
    // Sorting data  
    $('.sorting').click(function() {
        var table = $(this).parents('table').eq(0)
        console.log(table);
        var rows = table.find('tr:gt(0)').toArray().sort(comparer($(this).index()))
        this.asc = !this.asc
        if (!this.asc) {
            rows = rows.reverse()
        }
        for (var i = 0; i < rows.length; i++) {
            table.append(rows[i])
        }
    })

    function comparer(index) {
        return function(a, b) {
            var valA = getCellValue(a, index),
                valB = getCellValue(b, index)
            return $.isNumeric(valA) && $.isNumeric(valB) ?
                valA - valB : valA.localeCompare(valB)
        }
    }

    function getCellValue(row, index) {
        return $(row).children('td').eq(index).html()
    }
</script>

<script type="text/javascript">
    // function excelWithAllAllActvts() {
    //     var formData = new FormData();
    //     formData.append('action', 'all_track_list');
    //     var xhr = new XMLHttpRequest();
    //     xhr.open('POST', "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activities_excel_report.php", true);
    //     xhr.responseType = 'blob';
    //     xhr.onload = function () {
    //       if (xhr.status === 200) {
    //         var blob = xhr.response;
    //         var link = document.createElement('a');
    //         link.href = window.URL.createObjectURL(blob);
    //         link.download = "all_activities_report.csv";
    //         link.click();
    //       } else {
    //         alert('Failed to download file. Please try again.');
    //       }
    //     };

    //     xhr.send(formData);
    // }

    function customExcel() {
        var frmdate = $("#frmdate").val();
        var newfrmDate = convertDateFormat(frmdate);
        var todate = $("#todate").val();
        var newtoDate = convertDateFormat(todate);
        var srcname = $("#srcname").val();
        var srcempid = $("#srcempid").val();
        var srcdepartment = $("#srcdepartment").val();
        var srclocation = $("#srclocation").val();
        var srcposition = $("#srcposition").val();
        var srcmodule = $("#srcmodule").val();
        var srcsubmodule = $("#srcsubmodule").val();
        var search_input_all = $("#search_input_all").val();
        var query = "<?php echo $res; ?>";

        var formData = new FormData();
        formData.append('action', 'all_track_list');
        formData.append('query', query);
        formData.append('fromDate', newfrmDate);
        formData.append('toDate', newtoDate);
        formData.append('srcname', srcname);
        formData.append('srcempid', srcempid);
        formData.append('srcdepartment', srcdepartment);
        formData.append('srclocation', srclocation);
        formData.append('srcposition', srcposition);
        formData.append('srcmodule', srcmodule);
        formData.append('srcsubmodule', srcsubmodule);
        formData.append('search_input_all', search_input_all);

        var xhr = new XMLHttpRequest();
        xhr.open('POST', "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activities_excel_report.php", true);
        xhr.responseType = 'blob';
        xhr.onload = function() {
            if (xhr.status === 200) {
                var blob = xhr.response;
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = "all_activities_report.csv";
                link.click();
            } else {
                alert('Failed to download file. Please try again.');
            }
        };

        xhr.send(formData);
    }

    function pdfWithAllAllActvts() {
        var frmdate = $("#frmdate").val();
        var newfrmDate = convertDateFormat(frmdate);
        var todate = $("#todate").val();
        var newtoDate = convertDateFormat(todate);
        var srcname = $("#srcname").val();
        var srcempid = $("#srcempid").val();
        var srcdepartment = $("#srcdepartment").val();
        var srclocation = $("#srclocation").val();
        var srcposition = $("#srcposition").val();
        var srcmodule = $("#srcmodule").val();
        var srcsubmodule = $("#srcsubmodule").val();
        var search_input_all = $("#search_input_all").val();
        var query = "<?php echo $res; ?>";

        var formData = new FormData();
        formData.append('action', 'all_track_list');
        formData.append('query', query);
        formData.append('fromDate', newfrmDate);
        formData.append('toDate', newtoDate);
        formData.append('srcname', srcname);
        formData.append('srcempid', srcempid);
        formData.append('srcdepartment', srcdepartment);
        formData.append('srclocation', srclocation);
        formData.append('srcposition', srcposition);
        formData.append('srcmodule', srcmodule);
        formData.append('srcsubmodule', srcsubmodule);
        formData.append('search_input_all', search_input_all);

        var xhr = new XMLHttpRequest();
        xhr.open('POST', "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activities_pdf_report.php", true);
        xhr.responseType = 'blob';
        xhr.onload = function() {
            if (xhr.status === 200) {
                var blob = xhr.response;
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = "all_activities_report.pdf";
                link.click();
            } else {
                alert('Failed to download file. Please try again.');
            }
        };

        xhr.send(formData);
    }
</script>

<script>
    $(document).ready(function() {
        // Set todate as today
        var today = new Date();
        $('.todatepkr').val(formatDate(today));

        // Set fromdate as 15 days before today
        var fifteenDaysAgo = new Date();
        fifteenDaysAgo.setDate(today.getDate() - 15);
        $('.frmdatepkr').val(formatDate(fifteenDaysAgo));

        // Initialize the datetimepickers with default values
        $('.frmdatepkr').datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format: "DD/MM/YYYY",
            defaultDate: fifteenDaysAgo,
            icons: {
                time: 'fa-sharp fa-solid fa-alarm-clock',
                date: 'fa-duotone fa-trash-can',
                up: 'fa fa-chevron-up',
                down: 'fa fa-chevron-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-chevron-up',
                clear: 'fa fa-trash',
                close: 'fa fa-close'
            },
            useCurrent: false
        });

        $('.todatepkr').datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format: "DD/MM/YYYY",
            defaultDate: today,
            icons: {
                time: 'fa-sharp fa-solid fa-alarm-clock',
                date: 'fa-duotone fa-trash-can',
                up: 'fa fa-chevron-up',
                down: 'fa fa-chevron-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-chevron-up',
                clear: 'fa fa-trash',
                close: 'fa fa-close'
            },
            useCurrent: false
        });

        // Set initial date range restrictions
        setInitialDateRange();

        // Link the two datetimepickers for 15-day range
        $('.frmdatepkr').on('dp.change', function(e) {
            if (e.date) {
                var minToDate = new Date(e.date);
                minToDate.setDate(minToDate.getDate() + 1); // Next day as minimum

                var maxToDate = new Date(e.date);
                maxToDate.setDate(maxToDate.getDate() + 15); // 15 days after as maximum

                $('.todatepkr').data("DateTimePicker").minDate(minToDate);
                $('.todatepkr').data("DateTimePicker").maxDate(maxToDate);

                // If todate is already set and outside the new range, clear it
                var currentToDate = $('.todatepkr').data("DateTimePicker").date();
                if (currentToDate && (currentToDate < minToDate || currentToDate > maxToDate)) {
                    $('.todatepkr').data("DateTimePicker").clear();
                }
            } else {
                // If from date is cleared, remove restrictions from to date
                $('.todatepkr').data("DateTimePicker").minDate(false);
                $('.todatepkr').data("DateTimePicker").maxDate(false);
            }
        });

        $('.todatepkr').on('dp.change', function(e) {
            if (e.date) {
                var minFromDate = new Date(e.date);
                minFromDate.setDate(minFromDate.getDate() - 15); // 15 days before as minimum

                var maxFromDate = new Date(e.date);
                maxFromDate.setDate(maxFromDate.getDate() - 1); // Previous day as maximum

                $('.frmdatepkr').data("DateTimePicker").minDate(minFromDate);
                $('.frmdatepkr').data("DateTimePicker").maxDate(maxFromDate);

                // If fromdate is already set and outside the new range, clear it
                var currentFromDate = $('.frmdatepkr').data("DateTimePicker").date();
                if (currentFromDate && (currentFromDate < minFromDate || currentFromDate > maxFromDate)) {
                    $('.frmdatepkr').data("DateTimePicker").clear();
                }
            } else {
                // If to date is cleared, remove restrictions from from date
                $('.frmdatepkr').data("DateTimePicker").minDate(false);
                $('.frmdatepkr').data("DateTimePicker").maxDate(false);
            }
        });

        // Load data with default date range on page load
        load_data();

        $('#listing_tableID th').addClass('sorting');
    });

    // Helper function to format date as DD/MM/YYYY
    function formatDate(date) {
        var day = String(date.getDate()).padStart(2, '0');
        var month = String(date.getMonth() + 1).padStart(2, '0');
        var year = date.getFullYear();
        return day + '/' + month + '/' + year;
    }

    // Function to set initial date range restrictions
    function setInitialDateRange() {
        var fifteenDaysAgo = new Date();
        fifteenDaysAgo.setDate(fifteenDaysAgo.getDate() - 15);

        var today = new Date();

        // Set initial restrictions
        $('.frmdatepkr').data("DateTimePicker").maxDate(new Date(today.getTime() - (1 * 24 * 60 * 60 * 1000))); // Yesterday as max for from date
        $('.todatepkr').data("DateTimePicker").minDate(new Date(fifteenDaysAgo.getTime() + (1 * 24 * 60 * 60 * 1000))); // Next day from 15 days ago as min for to date
    }
</script>