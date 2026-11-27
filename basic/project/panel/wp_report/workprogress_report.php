<?php
require_once("../../../auth.php");
require_once("../../../config.php");
require_once("../../../new_header.php");
?>
<title>Manage Daily Report : Suryam Group</title>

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

    #pro_id th {
        cursor: pointer;
    }

    #pro_id th.sorting:after,
    #pro_id th.sorting.asc:after,
    #pro_id th.sorting.desc:after {
        float: none;
        margin-left: 0.5em;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
    }

    #pro_id th.sorting:after {
        content: "\f0dc";
    }

    #pro_id th.sorting.asc:after {
        content: "\f0de";
    }

    #pro_id th.sorting.desc:after {
        content: "\f0dd";
    }

    #pro_id th.actv,
    #pro_id td.actv {
        display: table-cell;
        white-space: nowrap;
    }

    /**.table_column_filter */
    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }

    .table_column_filter .toggles span {
        font-size: 12px;
    }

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

    /*#pro_id thead{
            position: sticky;
            top: 50px;
            z-index: 999;
            background: #f9f9f9;
            }
        .table-responsive {
            overflow-x: unset;
        }
        table.table-bordered tbody td {
            border-left-width: 0;
            border-bottom-width: 0;
            max-width: 100px;
            overflow: hidden;
            text-overflow: ellipsis;
        }*/
    .table-responsive {
        max-height: calc(100vh - 316px);
        overflow: scroll;
    }

    table thead tr th {
        position: sticky !important;
        background-color: #e1e0e0;
        top: 0;
    }

    .h-7 {
        height: 28px;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">DAILY WORK PROGRESS REPORT </h4>
            </div>
        </div>
        <div class="row">
            <?php if (isset($delmsg)) {
                echo "<i style=color:#D71313;>" . $delmsg . "</i>";
            } ?>

            <div class="col-lg-12 col-md-12">
                <div class="panel tabbed-panel panel-info mt-1">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                            <?php
                            $val_tab_list = $_GET['tab_list'];
                            if ($val_tab_list != '') {

                                if ($val_tab_list == 'pending_tab') $acive_class1 = 'active';
                                else $acive_class1 = '';
                            } else {
                                $acive_class = 'active';
                            }

                            //-approval-//
                            $apvl_cunt = mysqli_query($con, "SELECT DISTINCT z.pname, e.alias_name, e.uom, x.created_on AS report_date, d.fullname, a.vendor_name AS vanm, f.spname, k.dpr_date, h.distname, y.* FROM prj_dpr_work x LEFT JOIN prj_dpr_subwork y ON x.unique_id = y.unique_id LEFT JOIN prj_dpr k ON x.last_dpr_id = k.id LEFT JOIN prj_district h ON y.did = h.id LEFT JOIN prj_project z ON y.project_name = z.id LEFT JOIN mstr_emp d ON x.report_submit_by = d.id LEFT JOIN prj_subproject f ON y.sub_prj_id = f.id LEFT JOIN prj_vendor a ON y.vendor_name = a.id LEFT JOIN prj_sub_bms e ON y.sub_work = e.id WHERE x.status = '1' AND x.approve = '1' ");
                            ///-pending-///
                            $pend_cunt = mysqli_query($con, "SELECT DISTINCT z.pname, e.alias_name, e.uom, x.created_on AS report_date, d.fullname, a.vendor_name AS vanm, f.spname, k.dpr_date, h.distname, y.* FROM prj_dpr_work x LEFT JOIN prj_dpr_subwork y ON x.unique_id = y.unique_id LEFT JOIN prj_dpr k ON x.last_dpr_id = k.id LEFT JOIN prj_district h ON y.did = h.id LEFT JOIN prj_project z ON y.project_name = z.id LEFT JOIN mstr_emp d ON x.report_submit_by = d.id LEFT JOIN prj_subproject f ON y.sub_prj_id = f.id LEFT JOIN prj_vendor a ON y.vendor_name = a.id LEFT JOIN prj_sub_bms e ON y.sub_work = e.id WHERE x.status = '1' AND `approve`= '0' ");

                            ?>
                            <ul class="nav nav-tabs">
                                <li class="<?= $acive_class ?>">
                                    <a href="workprogress_report.php">Approved <span id="approval_tab" class="badge badge-light"><?= $apvl_cunt->num_rows; ?></span></a>
                                </li>

                                <li class="<?= $acive_class1 ?>">
                                    <a href="workprogress_report.php?tab_list=<?php echo 'pending_tab'; ?>">Pending <span id="pending_tab" class="badge badge-light"><?= $pend_cunt->num_rows; ?></span></a>
                                </li>
                            </ul>

                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <span>

                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--...... table.... -->
        <div class="panel-body p-0">
            <div class="tab-content">
                <div class="panel-heading">
                    <div class="row">
                        <form class="" name="search" method="get" action="">
                            <div class="form-row">
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <div class="input-group">
                                            <input type="text" name="fdate" class="form-control" id="fdate" value="" placeholder="From Date" onblur="load_data('',0)" autocomplete="off">

                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <div class="input-group">
                                            <input type="text" name="tdate" class="form-control" id="tdate" value="" placeholder="To Date" onblur="load_data('',0)">
                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="vendor_name" name="vendor_name" class="form-control select2" onchange="load_data('',0);">

                                            <option value=""> -- Select Vendor -- </option>
                                            <?php
                                            $qryorg = mysqli_query($con, "SELECT * FROM prj_vendor WHERE status = '1' ");

                                            while ($rorg = mysqli_fetch_object($qryorg)) {

                                                $sel = (isset($_POST['vendor_name']) && $_POST['vendor_name'] == $rorg->id) ? "selected" : '';

                                                echo "<option value='" . $rorg->id . "' " . $sel . ">" . $rorg->vendor_name . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="pct_id" id="pct_id" class="form-control select2" onchange="load_data('',0);">

                                            <option value=""> -- Select Project -- </option>
                                            <?php
                                            $qryprj = mysqli_query($con, "SELECT * FROM prj_project WHERE status = '1' ");
                                            while ($rprj = mysqli_fetch_object($qryprj)) {

                                                $sel = (isset($_POST['pct_id']) && $_POST['pct_id'] == $rprj->id) ? "selected" : '';

                                                echo "<option value='" . $rprj->id . "' " . $sel . ">" . $rprj->pname . "</option>";
                                            }
                                            ?>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="subpct_id" id="subpct_id" class="form-control select2" onchange="load_data('',0);">

                                            <option value=""> -- Select Sub Project -- </option>
                                            <?php
                                            $qryprj = mysqli_query($con, "SELECT * FROM prj_subproject WHERE status = '1' ");
                                            while ($subprj = mysqli_fetch_object($qryprj)) {

                                                $sel = (isset($_POST['subpct_id']) && $_POST['subpct_id'] == $subprj->id) ? "selected" : '';

                                                echo "<option value='" . $subprj->id . "' " . $sel . ">" . $subprj->spname . "</option>";
                                            }
                                            ?>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="job_id" id="job_id" class="form-control select2" onchange="load_data('',0);">

                                            <option value=""> -- Select job order NO. -- </option>
                                            <?php
                                            $sql = "SELECT * from `prj_joborder_req` where `first_stage_approve`= '1' and `second_stage_approve`= '1'  ";
                                            $res = mysqli_query($con, $sql);

                                            if (mysqli_num_rows($res) > 0) {

                                                while ($row = mysqli_fetch_object($res)) {

                                                    $sel = (isset($_POST['job_id']) && $_POST['job_id'] == $row->id) ? "selected" : '';

                                                    echo "<option value='" . $row->id . "' " . $sel . ">" . $row->jon . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="dist_name" name="dist_name" class="form-control select2" onchange="load_data('',0);">

                                            <option value=""> -- Select District -- </option>
                                            <?php
                                            $qryorg = mysqli_query($con, "SELECT * FROM prj_district WHERE status = '1' ");

                                            while ($rorg = mysqli_fetch_object($qryorg)) {

                                                $sel = (isset($_POST['dist_name']) && $_POST['dist_name'] == $rorg->id) ? "selected" : '';

                                                echo "<option value='" . $rorg->id . "' " . $sel . ">" . $rorg->distname . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select id="habitat_name" name="habitat_name" class="form-control select2" onchange="load_data('',0);">

                                            <option value=""> -- Select Site Habitat -- </option>
                                            <?php
                                            $qryorg = mysqli_query($con, "SELECT * FROM prj_dpr_subwork WHERE status = '1' GROUP BY habitat");

                                            while ($ror = mysqli_fetch_object($qryorg)) {

                                                $sel = (isset($_POST['habitat_name']) && $_POST['habitat_name'] == $ror->habitat) ? "selected" : '';

                                                echo "<option value='" . $ror->habitat . "' " . $sel . ">" . $ror->habitat . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- STATUS -->
                                <!-- <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="sts" id="sts" class="form-control" onchange="load_data('',0);">
                                            <option value="">All Status</option>
                                            <option value="0">Pending</option>
                                            <option value="1">Approved</option>

                                        </select>
                                    </div>
                                </div> -->

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="input-group mb-1 custom-search-form">
                                        <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('',0)" placeholder="Search..." autocomplete="off">
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                    <div class="num_rows mb-1">
                                        <!--Show Numbers Of Rows -->
                                        <select class="form-control " name="state" id="maxRows" onChange="load_data();">

                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="5000">Show ALL Rows</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                    <div class="pull-right">
                                        <!-- <input type="button" name="srcbtn" id="Searchalldata" value="Search" class="btn btn-success" onclick="load_data('',0)"> -->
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
                <div class="panel-body p-0">
                    <div class="tab-content" id="">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
                                <thead>
                                    <tr class="bg-dark">

                                        <th id="x.id" class="text-center sorting">Sl.no</th>
                                        <th id="x.id" class="text-center sorting">DPR Date</th>
                                        <th id="x.id" class="text-center sorting">Creation Date</th>
                                        <th id="x.id" class="text-center sorting">Employee Name</th>
                                        <th id="x.id" class="text-center sorting">Project</th>
                                        <th id="x.id" class="text-center sorting">Sub Project</th>
                                        <th id="x.id" class="text-center sorting">District</th>
                                        <th id="x.id" class="text-center sorting">Site / Habitat Name</th>
                                        <th id="x.id" class="text-center sorting">vendor</th>
                                        <th id="x.id" class="text-center sorting">jobno</th>
                                        <th id="x.id" class="text-center sorting">work type</th>
                                        <th id="x.id" class="text-center sorting">UOM</th>
                                        <th id="x.id" class="text-center sorting">No Of Labor Used</th>
                                        <th id="x.id" class="text-center sorting">Assign Qty</th>
                                        <th id="x.id" class="text-center sorting">Unit Rate</th>
                                        <th id="x.id" class="text-center sorting">Complete Qty</th>
                                        <th id="x.id" class="text-center sorting">acv %</th>
                                        <th id="x.id" class="text-center sorting">acv amount</th>
                                        <th id="x.id" class="text-center sorting">Remarks</th>
                                        <input type="hidden" id="col" name="col" value="">
                                        <input type="hidden" id="ord" name="ord" value="desc">

                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.table-responsive -->
                    </div>
                    <div id="rows_count"></div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
            <!-- //Body Ends Here -->
        </div>
        <!-- /.row -->
    </section>
</div>


<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>
    $('#fdate,#tdate').datetimepicker({
        allowInputToggle: true,
        showClose: true,
        showClear: true,
        showTodayButton: true,
        format: 'DD/MM/YYYY',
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
    });
</script>
<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
</script>
<script>
    // Table column filter dynamic             
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function() {
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO filterR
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
</script>

<script>
    $('#pro_id th.sorting').on("click", function() {
        var col = $('#col').val();
        var ord = $('#ord').val();
        if (col == "") {
            // Reset sorting classes for all headers
            $('#pro_id th').removeClass('desc asc');
            // Add ascending class to the clicked header
            $(this).addClass('asc');
            // Set column and order values
            var col = $(this).attr("id");
            var ord = "asc";
            $('#col').val(col);
            $('#ord').val(ord);
        } else {
            if ($(this).hasClass('asc')) {
                // Reset sorting classes for all headers
                $('#pro_id th').removeClass('desc asc');
                // Add descending class to the clicked header
                $(this).addClass('desc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "desc";
                $('#col').val(col);
                $('#ord').val(ord);
            } else {
                // Reset sorting classes for all headers
                $('#pro_id th').removeClass('desc asc');
                // Add ascending class to the clicked header
                $(this).addClass('asc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "asc";
                $('#col').val(col);
                $('#ord').val(ord);
            }
        }
        load_data();
    });

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        // var creator = $('#creator').val();
        var vendor_name = $('#vendor_name').val();
        var project = $('#pct_id').val();
        var subproject = $('#subpct_id').val();
        var job_id = $('#job_id').val();
        var dist_name = $('#dist_name').val();
        var habitat_name = $('#habitat_name').val();
        var search_input_all = $('#search_input_all').val();
        // var sts = $('#sts').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var tab_listdata = "<?php if (isset($_GET['tab_list'])) {
                                echo $val_tab_list;
                            } else {
                                echo '';
                            } ?>";

        var from_dt = $('#fdate').val().replace(/-/g, '/');
        if (from_dt) {
            var parts = from_dt.split('/');
            from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        var to_dt = $('#tdate').val().replace(/-/g, '/');
        if (to_dt) {
            var parts = to_dt.split('/');
            to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        $.ajax({
            url: "WP_report_Ajax.php",
            method: "POST",
            data: {
                action: "wp_report",
                page: current,
                limit: limit,
                start: start,
                // creator: creator,
                vendor_name: vendor_name,
                project: project,
                subproject: subproject,
                job_id: job_id,
                dist_name: dist_name,
                habitat_name: habitat_name,
                srch_input_all: search_input_all,
                // sts :sts,
                col: col,
                ord: ord,
                from_dt: from_dt,
                to_dt: to_dt,
                tab_listdata: tab_listdata,

            },
            success: function(data) {
                console.log();
                var obj = jQuery.parseJSON(data);
                $('#pro_id tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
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
</script>

<script>
    // Success message
    <?php if (isset($_SESSION['msg'])): ?>
        swal({
            title: "Success",
            text: "<?php echo $_SESSION['msg']; ?>",
            icon: "success",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['msg']); ?>
        });
    <?php endif; ?>

    // Error message
    <?php if (isset($_SESSION['existmsg'])): ?>
        swal({
            title: "Error",
            text: "<?php echo $_SESSION['existmsg']; ?>",
            icon: "error",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['existmsg']); ?>
        });
    <?php endif; ?>
</script>

<script>
    function download_excelpdf(option) {
        // var creator = $('#creator').val();
        var vendor_name = $('#vendor_name').val();
        var project = $('#pct_id').val();
        var subproject = $('#subpct_id').val();
        var state_name = $('#state_name').val();
        var dist_name = $('#dist_name').val();
        var habitat_name = $('#habitat_name').val();
        var search_input_all = $('#search_input_all').val();
        // var sts = $('#sts').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var tab_listdata = "<?php if (isset($_GET['tab_list'])) {
                                echo $val_tab_list;
                            } else {
                                echo '';
                            } ?>";

        var from_dt = $('#fdate').val().replace(/-/g, '/');
        if (from_dt) {
            var parts = from_dt.split('/');
            from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        var to_dt = $('#tdate').val().replace(/-/g, '/');
        if (to_dt) {
            var parts = to_dt.split('/');
            to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        if (option == 1) {
            var wp_report = 'wp_report';
            window.location.replace("workprogress_report_pdf.php?action=" + wp_report + "&vendor_name=" + vendor_name + "&project=" + project + "&subproject=" + subproject + "&state_name=" + state_name + "&dist_name=" + dist_name + "&habitat_name=" + habitat_name + "&search_input_all=" + search_input_all + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&tab_listdata=" + tab_listdata);
        }
        if (option == 2) {
            var wp_report = 'wp_report';
            window.location.replace("workprogress_report_excel.php?action=" + wp_report + "&vendor_name=" + vendor_name + "&project=" + project + "&subproject=" + subproject + "&state_name=" + state_name + "&dist_name=" + dist_name + "&habitat_name=" + habitat_name + "&search_input_all=" + search_input_all + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&tab_listdata=" + tab_listdata);
        }

    }
</script>