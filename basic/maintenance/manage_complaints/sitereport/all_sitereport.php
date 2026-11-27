<?php
    require_once('../../../auth.php'); 
    require_once('../../../config.php'); 
    require_once('../../../new_header.php'); 
    include_once('../../../approvalmatrixfunction.php');
?>
    <title>All Site Reports</title>
    <?php
        $menulink_url = 'maintenance/manage_complaints/sitereport/approval_sitereport.php';
        $menuid = getMenuById($con, $menulink_url);
        $sessionid = $_SESSION['ERP_SESS_ID'];
    ?>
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
      .table_column_filter.open { display: block; }
      #listing_tableID th.actv,
      #listing_tableID td.actv { display: table-cell; }
      .table_column_filter .toggles input { margin: 0; margin-right: 10px; }
      .table_column_filter .toggles span { font-size: 12px; }
      .dropdown-filter-dropdown { position: relative; display: inline-block; }
      .dropdown-filter-icon:hover { cursor: pointer; }
      .checkbox-container { max-height: 400px; overflow-y: scroll; }
      .dropdown-filter-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
        padding: 5px;
        top: 26px;
      }
      .dropdown-filter-content div { margin: 5px; }
      .dropdown-filter-content div.dropdown-filter-sort { padding: 5px 0; }
      .dropdown-filter-content div.dropdown-filter-sort:hover { background-color: #e1e5e7; cursor: pointer; }
      .dropdown-filter-content div.dropdown-filter-sort span { margin: 5px; color: #000; }
      .pagination > li { float: left; list-style-type: none; cursor: pointer; }
      @media (min-width: 320px) and (max-width: 480px) {
        #listing_tableID thead { position: sticky; top: 0px; z-index: 999; background: #f9f9f9; }
        .top-sec { margin-top: 30%; }
      }
      .side { display: flex; justify-content: flex-end; }
      th#act { width: 7%; }
    </style>

    <div id="page-wrapper">
        <section class="top-sec" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success my-1 p-1 text-center">All Site Reports</h4>
                </div>
            </div>
            <div class="row">
                <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                <div class="col-lg-12 col-md-12">
                    <div class="panel tabbed-panel panel-info mt-1">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                                <?php
                                $val_tab_list = isset($_GET['tab_list']) ? $_GET['tab_list'] : '';
                                if ($val_tab_list != '') {
                                    $acive_class1 = ($val_tab_list == 'pending_tab')  ? 'active' : '';
                                    $acive_class2 = ($val_tab_list == 'approval_tab') ? 'active' : '';
                                    $acive_class3 = ($val_tab_list == 'recheck_tab')  ? 'active' : '';
                                    $acive_class4 = ($val_tab_list == 'reject_tab')   ? 'active' : '';
                                    $acive_class5 = ($val_tab_list == 'hold_tab')     ? 'active' : '';
                                    $acive_class  = '';
                                } else {
                                    $acive_class  = 'active';
                                    $acive_class1 = $acive_class2 = $acive_class3 = $acive_class4 = $acive_class5 = '';
                                }

                                // NOTE: All counts use complaint_status='5' AND status='1' to stay consistent
                                // with AJAX, PDF and Excel queries.
                                $all_cunt  = mysqli_query($con, "SELECT x.id FROM main_sitereports x WHERE x.status='1' AND x.complaint_status='5'");
                                $pend_cunt = mysqli_query($con, "SELECT x.id FROM main_sitereports x WHERE x.status='1' AND x.complaint_status='5' AND x.apprv_status IN ('0','2')");
                                $apvl_cunt = mysqli_query($con, "SELECT x.id FROM main_sitereports x WHERE x.status='1' AND x.complaint_status='5' AND x.apprv_status='1'");
                                $rechk_cunt= mysqli_query($con, "SELECT x.id FROM main_sitereports x WHERE x.status='1' AND x.complaint_status='5' AND x.apprv_status='3'");
                                $rejct_cunt= mysqli_query($con, "SELECT x.id FROM main_sitereports x WHERE x.status='1' AND x.complaint_status='5' AND x.apprv_status='6'");
                                $hold_cunt = mysqli_query($con, "SELECT x.id FROM main_sitereports x WHERE x.status='1' AND x.complaint_status='5' AND x.apprv_status='4'");
                                ?>
                                <ul class="nav nav-tabs">
                                    <li class="<?php echo $acive_class; ?>">
                                        <a href="all_sitereport.php">ALL <span id="all_tab" class="badge badge-light"><?php echo $all_cunt->num_rows; ?></span></a>
                                    </li>
                                    <li class="<?php echo $acive_class1; ?>">
                                        <a href="all_sitereport.php?tab_list=pending_tab">Pending <span id="pending_tab" class="badge badge-light"><?php echo $pend_cunt->num_rows; ?></span></a>
                                    </li>
                                    <li class="<?php echo $acive_class2; ?>">
                                        <a href="all_sitereport.php?tab_list=approval_tab">Approved <span id="approval_tab" class="badge badge-light"><?php echo $apvl_cunt->num_rows; ?></span></a>
                                    </li>
                                    <li class="<?php echo $acive_class3; ?>">
                                        <a href="all_sitereport.php?tab_list=recheck_tab">Recheck <span id="recheck_tab" class="badge badge-light"><?php echo $rechk_cunt->num_rows; ?></span></a>
                                    </li>
                                    <li class="<?php echo $acive_class5; ?>">
                                        <a href="all_sitereport.php?tab_list=hold_tab">Hold <span id="hold_tab" class="badge badge-light"><?php echo $hold_cunt->num_rows; ?></span></a>
                                    </li>
                                    <li class="<?php echo $acive_class4; ?>">
                                        <a href="all_sitereport.php?tab_list=reject_tab">Reject <span id="reject_tab" class="badge badge-light"><?php echo $rejct_cunt->num_rows; ?></span></a>
                                    </li>
                                </ul>
                                <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid; ?>">
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                    <span>
                                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel (Filtered)" onclick="download_excelpdf(2)"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel (All Columns)" onclick="download_excelpdf(3)"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #1a7a46;"></i></a>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="tab-content">
                            <div class="panel-heading clearfix p-0">
                                <div class="form-row">

                                    <!-- Org Filter -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="orgid" id="orgid" class="form-control select2" onchange="load_data('',0);">
                                                <?php
                                                $getorg = mysqli_query($con, "SELECT DISTINCT y.id, y.organisation FROM main_sitereports x LEFT JOIN prj_organisation y ON x.orgid = y.id WHERE x.status='1' AND x.complaint_status='5' AND y.organisation != '' ORDER BY y.organisation ASC");
                                                echo "<option value=''>--Select Organisation--</option>";
                                                while ($ftch_org = $getorg->fetch_object()) {
                                                    echo "<option value='" . $ftch_org->id . "'>" . $ftch_org->organisation . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Project Filter -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="p_id" id="p_id" class="form-control select2" onchange="load_data('',0);">
                                                <?php
                                                $getprj = mysqli_query($con, "SELECT DISTINCT y.id, y.pname FROM main_sitereports x LEFT JOIN prj_project y ON x.costcent = y.id WHERE x.status='1' AND x.complaint_status='5' AND y.pname != '' ORDER BY y.pname ASC");
                                                echo "<option value=''>--Select Project--</option>";
                                                while ($ftch_prj = $getprj->fetch_object()) {
                                                    echo "<option value='" . $ftch_prj->id . "'>" . $ftch_prj->pname . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Sub Project Filter -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="sub_id" id="sub_id" class="form-control select2" onchange="load_data('',0);">
                                                <?php
                                                $getsubprj = mysqli_query($con, "SELECT DISTINCT z.id, z.spname FROM main_sitereports x LEFT JOIN prj_subproject z ON x.sub_proj = z.id WHERE x.status='1' AND x.complaint_status='5' AND z.spname != '' ORDER BY z.spname ASC");
                                                echo "<option value=''>--Select Sub Project--</option>";
                                                while ($ftch_sub = $getsubprj->fetch_object()) {
                                                    echo "<option value='" . $ftch_sub->id . "'>" . $ftch_sub->spname . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Ticket Number Filter -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="ticket_num" id="ticket_num" class="form-control select2" onchange="load_data('',0);">
                                                <?php
                                                $getticket = mysqli_query($con, "SELECT DISTINCT ticket_number FROM main_sitereports WHERE status='1' AND complaint_status='5' ORDER BY ticket_number ASC");
                                                echo "<option value=''>--Select Ticket No--</option>";
                                                while ($ftch_tkt = $getticket->fetch_object()) {
                                                    echo "<option value='" . $ftch_tkt->ticket_number . "'>" . $ftch_tkt->ticket_number . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- *** NEW: Report ID Filter *** -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="report_id" id="report_id" class="form-control select2" onchange="load_data('',0);">
                                                <?php
                                                $getrptid = mysqli_query($con, "SELECT DISTINCT unique_id FROM main_sitereports WHERE status='1' AND complaint_status='5' AND unique_id != '' ORDER BY unique_id ASC");
                                                echo "<option value=''>--Select Report ID--</option>";
                                                while ($ftch_rpt = $getrptid->fetch_object()) {
                                                    echo "<option value='" . $ftch_rpt->unique_id . "'>" . $ftch_rpt->unique_id . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- *** NEW: Reported By Filter *** -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="reported_by" id="reported_by" class="form-control select2" onchange="load_data('',0);">
                                                <?php
                                                $getrptby = mysqli_query($con, "SELECT DISTINCT empid, empfname FROM main_sitereports WHERE status='1' AND complaint_status='5' AND empfname != '' ORDER BY empfname ASC");
                                                echo "<option value=''>--Select Reported By--</option>";
                                                while ($ftch_rptby = $getrptby->fetch_object()) {
                                                    echo "<option value='" . $ftch_rptby->empid . "'>" . $ftch_rptby->empfname . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Complaint Status Filter -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="comp_status" id="comp_status" class="form-control select2" onchange="load_data('',0);">
                                                <option value="">--Complaint Status--</option>
                                                <?php
                                                $getsts = mysqli_query($con, "SELECT DISTINCT s.id, s.sname FROM main_sitereports x LEFT JOIN mstr_status s ON x.complaint_status = s.id WHERE x.status='1' AND x.complaint_status='5' ORDER BY s.sname ASC");
                                                while ($ftch_sts = $getsts->fetch_object()) {
                                                    echo "<option value='" . $ftch_sts->id . "'>" . $ftch_sts->sname . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Approval Status Filter -->
                                    <!--<div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">-->
                                    <!--    <div class="form-group mb-1">-->
                                    <!--        <select name="sts" id="sts" class="form-control select2" onchange="load_data('',0);">-->
                                    <!--            <option value="">All Approval Status</option>-->
                                    <!--            <option value="0">Pending</option>-->
                                    <!--            <option value="1">Approved</option>-->
                                    <!--            <option value="6">Rejected</option>-->
                                    <!--            <option value="3">Recheck</option>-->
                                    <!--            <option value="4">Hold</option>-->
                                    <!--        </select>-->
                                    <!--    </div>-->
                                    <!--</div>-->

                                    <!-- From Date -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <div class="input-group">
                                                <input type="text" name="from_date" class="form-control" id="from_date" value="" placeholder="From Date" onblur="validateDates()" autocomplete="off">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days"></i></span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- To Date -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <div class="input-group">
                                                <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="validateDates()">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days"></i></span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Search -->
                                    <div class="col-lg-2 col-md-4 col-sm-3 col-xs-12">
                                        <div class="input-group mb-1 custom-search-form">
                                            <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('',0)" placeholder="Search..." autocomplete="off">
                                            <span class="input-group-btn">
                                                <button class="btn btn-primary" type="button"><i class="fa fa-search"></i></button>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Rows per page -->
                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                        <div class="num_rows mb-1">
                                            <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="200">200</option>
                                                <option value="5000">Show ALL Rows</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Refresh + Column Filter -->
                                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-6">
                                        <div class="pull-right">
                                            <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                            <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                            </span>
                                            <div class="table_column_filter">
                                                <div class="toggles">
                                                    <label><input type="checkbox" value="all"><span>All</span></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="panel-body p-0" id="resultDetails">
                            <div class="tab-content">
                                <div class="tab-pane fade active in" id="tab-info-1">
                                    <div class="table-responsive">
                                        <table class="table table-bordered w-100" id="listing_tableID">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th>Sl.No</th>
                                                    <th id="x.unique_id" class="text-center sorting">Report ID</th>
                                                    <th id="x.ticket_number" class="text-center sorting">Ticket Number</th>
                                                    <th id="a.organisation" class="text-center sorting">Organisation Name</th>
                                                    <th id="y.pname" class="text-center sorting">Project Name</th>
                                                    <th id="z.spname" class="text-center sorting">Sub Project Name</th>
                                                    <th id="x.empfname" class="text-center sorting">Reported By</th>
                                                    <th id="x.created_on" class="text-center sorting">Report Date & Time</th>
                                                    <th id="s.sname" class="text-center sorting">Complaint Status</th>
                                                    <th id="x.apprv_status" class="text-center sorting">Approval Status</th>
                                                    <th>Status With</th>
                                                    <th id="x.id" class="text-center sorting">Stage Remark</th>
                                                    <th>Operations</th>
                                                    <input type="hidden" id="col" name="col" value="">
                                                    <input type="hidden" id="ord" name="ord" value="desc">
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div id="rows_count"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php require_once('../../../new_footer.php'); ?>

    <script>
        // Date picker
        $('#from_date,#to_date').datetimepicker({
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

        function validateDates() {
            var from_date = $('#from_date').val();
            var to_date   = $('#to_date').val();
            if (from_date && to_date) {
                var from = moment(from_date, 'DD/MM/YYYY');
                var to   = moment(to_date,   'DD/MM/YYYY');
                if (from.isAfter(to)) {
                    swal({ title: "Invalid Date Range", text: "From Date cannot be later than To Date", icon: "error", button: "OK" });
                    $('#to_date').val('');
                    return false;
                }
            }
            load_data('', 0);
            return true;
        }
    </script>

    <script>
        $(function () { $('[data-toggle="tooltip"]').tooltip(); });
    </script>

    <script>
        // Table column filter
        $(document).ready(function () {
            let th = $('#listing_tableID th').map(function () { return $(this).text(); }).get();
            $('.table_column_filter .toggles').append(
                $.map(th, function (ele) {
                    return `<label><input type="checkbox" value="${ele}"><span>${ele}</span></label>`;
                }).join('')
            );
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            let $form = $('.table_column_filter .toggles :checkbox');
            function toggleColumn(event) {
                let value  = event.target.value;
                let status = event.target.checked;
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
        $(".table_filtericon").click("on", function () { $(".table_column_filter").toggleClass("open"); });
    </script>

    <script>
        // Sorting
        $('#listing_tableID th.sorting').on("click", function () {
            var col = $('#col').val();
            var ord = $('#ord').val();
            if (col == "") {
                $('#listing_tableID th').removeClass('desc asc');
                $(this).addClass('asc');
                $('#col').val($(this).attr("id"));
                $('#ord').val("asc");
            } else {
                if ($(this).hasClass('asc')) {
                    $('#listing_tableID th').removeClass('desc asc');
                    $(this).addClass('desc');
                    $('#col').val($(this).attr("id"));
                    $('#ord').val("desc");
                } else {
                    $('#listing_tableID th').removeClass('desc asc');
                    $(this).addClass('asc');
                    $('#col').val($(this).attr("id"));
                    $('#ord').val("asc");
                }
            }
            load_data();
        });

        // ── Helper: convert DD/MM/YYYY datepicker value to YYYY-MM-DD for server ──
        function convertDate(val) {
            if (!val) return '';
            var parts = val.replace(/-/g, '/').split('/');
            if (parts.length === 3) {
                // DD/MM/YYYY → YYYY-MM-DD
                return parts[2] + '-' + parts[1].padStart(2, '0') + '-' + parts[0].padStart(2, '0');
            }
            return val;
        }

        function load_data(current, start) {
            var limit        = $('#maxRows').val();
            var p_id         = $('#p_id').val();
            var orgid        = $('#orgid').val();
            var sub_id       = $('#sub_id').val();
            var ticket_num   = $('#ticket_num').val();
            var report_id    = $('#report_id').val();       // NEW
            var reported_by  = $('#reported_by').val();     // NEW
            var comp_status  = $('#comp_status').val();
            var sts          = $('#sts').val();
            var col          = $('#col').val();
            var ord          = $('#ord').val();
            var searchall    = $('#search_input_all').val();
            var menuid       = $('#menuid').val();
            var tab_listdata = "<?php echo isset($_GET['tab_list']) ? $val_tab_list : ''; ?>";
            var from_dt      = convertDate($('#from_date').val());
            var to_dt        = convertDate($('#to_date').val());

            $.ajax({
                url: "all_sitereport_ajax.php",
                method: "POST",
                data: {
                    action:       "all_sitereport_ajax",
                    page:         current,
                    limit:        limit,
                    start:        start,
                    orgid:        orgid,
                    p_id:         p_id,
                    sub_id:       sub_id,
                    ticket_num:   ticket_num,
                    report_id:    report_id,        // NEW
                    reported_by:  reported_by,      // NEW
                    comp_status:  comp_status,
                    sts:          sts,
                    col:          col,
                    ord:          ord,
                    searchall:    searchall,
                    from_dt:      from_dt,
                    to_dt:        to_dt,
                    tab_listdata: tab_listdata,
                    menuid:       menuid
                },
                beforeSend: function () {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png"/></svg></div>');
                },
                success: function (data) {
                    var obj = jQuery.parseJSON(data);
                    $('#listing_tableID tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);
                }
            });
        }

        function navPage(current) {
            $('li.page-item').removeClass('active');
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
        }

        $(document).ready(function () { load_data(); });
    </script>

    <script>
        function download_excelpdf(option) {
            var p_id         = $('#p_id').val();
            var orgid        = $('#orgid').val();
            var sub_id       = $('#sub_id').val();
            var ticket_num   = $('#ticket_num').val();
            var report_id    = $('#report_id').val();       // NEW
            var reported_by  = $('#reported_by').val();     // NEW
            var comp_status  = $('#comp_status').val();
            var sts          = $('#sts').val();
            var searchall    = $('#search_input_all').val();
            var menuid       = $('#menuid').val();
            var tab_listdata = "<?php echo isset($_GET['tab_list']) ? $val_tab_list : ''; ?>";
            var from_dt      = convertDate($('#from_date').val());
            var to_dt        = convertDate($('#to_date').val());

            // Build param string — ALL filters passed so download matches list view
            var params = "?action=all_sitereport"
                + "&orgid="       + encodeURIComponent(orgid)
                + "&p_id="        + encodeURIComponent(p_id)
                + "&sub_id="      + encodeURIComponent(sub_id)
                + "&ticket_num="  + encodeURIComponent(ticket_num)
                + "&report_id="   + encodeURIComponent(report_id)
                + "&reported_by=" + encodeURIComponent(reported_by)
                + "&comp_status=" + encodeURIComponent(comp_status)
                + "&sts="         + encodeURIComponent(sts)
                + "&searchall="   + encodeURIComponent(searchall)
                + "&from_dt="     + encodeURIComponent(from_dt)
                + "&to_dt="       + encodeURIComponent(to_dt)
                + "&tab_listdata="+ encodeURIComponent(tab_listdata)
                + "&menuid="      + encodeURIComponent(menuid);

            if (option == 1) { window.location.href = "all_sitereport_pdf.php"         + params; }
            if (option == 2) { window.location.href = "all_sitereport_excel.php"       + params; }
            if (option == 3) { window.location.href = "all_sitereport_excel_all.php"   + params; }
            // NOTE: window.location.href triggers a file download without opening a new tab.
            // window.open() was causing the "opens in new tab with no download" issue.
        }
    </script>

    <script>
        <?php if (isset($_SESSION['msg'])): ?>
            swal({ title: "Success", text: "<?php echo $_SESSION['msg']; ?>", icon: "success", button: "OK" }).then(() => { <?php unset($_SESSION['msg']); ?> });
        <?php endif; ?>
        <?php if (isset($_SESSION['existmsg'])): ?>
            swal({ title: "Error", text: "<?php echo $_SESSION['existmsg']; ?>", icon: "error", button: "OK" }).then(() => { <?php unset($_SESSION['existmsg']); ?> });
        <?php endif; ?>
    </script>