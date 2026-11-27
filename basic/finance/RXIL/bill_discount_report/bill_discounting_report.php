<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once '../../../new_header.php';
?>
<?php
//FOR COUNTING.....
$all = mysqli_query($con, "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_discounting` x,`prj_creditor` y,`mstr_emp` b,`prj_organisation` c WHERE x.`finacer_id`=y.`id` AND x.`created_by`=b.`id` AND x.`organ_id`=c.`id` GROUP BY y.`companynm`,x.`organ_id` ORDER BY x.`id` DESC");
$tot_all = mysqli_num_rows($all);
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

    .table_column_filter.open {
        display: block;
    }

    /* #listing_tableID th,
    #listing_tableID td {
        display: none;
    } */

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

    .click {
        cursor: pointer;
        user-select: none;
        z-index: 1;
    }

    @media (min-width: 320px) and (max-width: 480px) {
        #listing_tableID thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }

        .top-sec {
            margin-top: 30%;
        }
    }

    #tab-info-1 .table-responsive {
        overflow-x: unset;
    }

    #data_Tbl thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs" id="tab">
                                <?php
                                $financer_type = isset($_GET['financer_type']) ? $_GET['financer_type'] : 'all';
                                ?>
                                <li class="<?php echo ($financer_type == 'all') ? 'active' : ''; ?>"><a href="bill_discounting_report.php" onclick="getPagination('11')" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-3 col-sm-3 col-xs-12">
                            <h4 class="fw-bolder m-0 mt-1 pt-1 text-center">Bill Discounting Report</h4>
                        </div>
                        <div class=" col-lg-4 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <input type="hidden" name="financer_type" id="financer_type" value="<?php echo $_GET['financer_type'] ?>">
                                <input type="hidden" id="tabValue" value="">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel_all()" title="Download Excel With all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <form class="" name="search" method="get" action="">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="input-group date">
                                                        <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="input-group date">
                                                        <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="financer" id="financer" class="form-control select2" onchange="load_data('',0)">
                                                        <option class="w3-opacity" value="">Financer</option>
                                                        <?php
                                                        // PHP to fetch financers from the database
                                                        $financer_list = mysqli_query($con, "SELECT x.finacer_id, x.id, y.companynm, y.id as sub_id FROM fin_rxil_discounting x INNER JOIN prj_creditor y ON x.finacer_id = y.id WHERE y.group_subtype = 141 GROUP BY x.finacer_id");
                                                        while ($org = mysqli_fetch_object($financer_list)) {
                                                            $selected = ($finacer_id === $org->sub_id) ? "selected" : "";
                                                            echo "<option value='$org->sub_id' $selected>$org->companynm</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="organ" id="organ" class="form-control select2" onchange="load_data('',0)">
                                                        <option class="w3-opacity" value="">Organisation</option>
                                                        <?php
                                                        // PHP to fetch organisations from the database
                                                        $organisation_list = mysqli_query($con, "SELECT DISTINCT x.organ_id, o.organisation FROM fin_rxil_discounting AS x INNER JOIN prj_organisation AS o ON o.id = x.organ_id ORDER BY `organisation` ASC");
                                                        while ($org = mysqli_fetch_object($organisation_list)) {
                                                            echo "<option value='{$org->organ_id}' $selected>{$org->organisation}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                                <div class="input-group mb-1 custom-search-form ">
                                                    <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-4 col-sm-3 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onclick="load_data()">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-12 col-sm-12 col-xs-12">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-1 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                    </form>
                                </div>
                            </div>
                            <div class="panel-body p-0" id="resultDetails">
                                <div class="tab-content">
                                    <div class="tab-pane fade active in" id="tab-info-1">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered w-100" id="listing_tableID">
                                                <thead>
                                                    <tr class="bg-dark">
                                                        <th class="text-center" id="id">Sl No.</th>
                                                        <th class="text-center" id="financer_id">Financer</th>
                                                        <th class="text-center" id="orgnz_id">Organisation</th>
                                                        <th class="text-center" id="total_limit">Total Limit</th>
                                                        <th class="text-center" id="limit_used">Limit Used</th>
                                                        <th class="text-center" id="limit_process">Limit Process</th>
                                                        <th class="text-center" id="limit_available">Limit Available (limit - (limit used + limit process))</th>
                                                        <th class="text-center" id="act">Operations</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="all_data">
                                                    <?php
                                                    if (isset($_GET['financer_type']) && $_GET['financer_type'] == 'approve') {
                                                        $res = "";
                                                    } else {
                                                        $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_discounting` x,`prj_creditor` y,`mstr_emp` b,`prj_organisation` c WHERE x.`finacer_id`=y.`id` AND x.`created_by`=b.`id` AND x.`organ_id`=c.`id`";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                            <div id="rows_count"></div>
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
<?php require_once('../../../new_footer.php'); ?>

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
    $(document).on('click', function(e) {
        // $(".table_column_filter").removeClass("open");
    });
    $(document).ready(function() {
        var genType = getParameterByName('financer_type') || 'all';
        var intValue = getTabValueByGenType(genType);

        getPagination(intValue);

        // Other code...

        function getPagination(intValue) {
            $("#tabValue").val(intValue);
            // Additional code related to pagination...
        }

        function getParameterByName(name, url) {
            if (!url) url = window.location.href;
            name = name.replace(/[\[\]]/g, '\\$&');
            var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                results = regex.exec(url);
            if (!results) return null;
            if (!results[2]) return '';
            return decodeURIComponent(results[2].replace(/\+/g, ' '));
        }

        function getTabValueByGenType(genType) {
            switch (genType) {
                case 'approve':
                    return '1';
                default:
                    return '11'; // Default to 'all'
            }
        }
    });
</script>
<script type="text/javascript">
    // All Activity Details Santosh
    var module = "Finance";
    var sub_module = "Bill Discounting";
    var sub_sub_module = "Bill Discounting Report";
    var sub_sub_module2 = "N/A";
    var module_dtls = "finance/RXIL/bill_discount_report/bill_discounting_report.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    // End
    function getPagination(intValue) {
        $("#tabValue").val(intValue);
    }

    function downloadexcel() {
        var query = "<?php echo $res; ?>";
        var tabValue = $('#tabValue').val();
        var organisation = $("#organ").val();
        var financer = $("#financer").val();
        var search_input_all = $('#search_input_all').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/bill_discount_report/report_excel.php?query=" + query + "&tabValue=" + tabValue + "&organisation=" + organisation + "&financer=" + financer + "&search_input_all=" + search_input_all);
        // All Activity Details Santosh
        allActivity('Excel Data');
        // End
    }

    function downloadexcel_all() {
        var query = "<?php echo $res; ?>";
        var tabValue = $('#tabValue').val();
        var organisation = $("#organ").val();
        var financer = $("#financer").val();
        var search_input_all = $('#search_input_all').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/bill_discount_report/report_excel_all.php?query=" + query + "&tabValue=" + tabValue + "&organisation=" + organisation + "&financer=" + financer + "&search_input_all=" + search_input_all);
        // All Activity Details Santosh
        allActivity('All Excel Data');
        // End
    }

    function downloadpdf() {
        var query = "<?php echo $res; ?>";
        var tabValue = $('#tabValue').val();
        var organisation = $("#organ").val();
        var financer = $("#financer").val();
        var search_input_all = $('#search_input_all').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/bill_discount_report/report_pdf.php?query=" + query + "&tabValue=" + tabValue + "&organisation=" + organisation + "&financer=" + financer + "&search_input_all=" + search_input_all);
        // All Activity Details Santosh
        allActivity('PDF Data');
        // End
    }
    // AJAX function to all activity details Santosh 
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
    $('.date').datetimepicker({
        allowInputToggle: true,
        showClose: true,
        showClear: true,
        showTodayButton: true,
        format: 'DD-MM-YYYY',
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
    function load_data(current, start) {
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var query = "<?php echo $res; ?>";
        var tabValue = $('#tabValue').val();
        var date1 = $("#from_date").val();
        var fromDate = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate = date2.split("-").reverse().join("/");
        var organisation = $("#organ").val();
        var financer = $("#financer").val();
        var search_input_all = $('#search_input_all').val();

        if (fromDate != '' && toDate != '') {
            query += " AND DATE(x.created_dt) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (organisation) {
            query += " AND x.organ_id = '" + organisation + "' ";
        }
        if (financer) {
            query += " AND x.finacer_id  = '" + financer + "' ";
        }

        if (search_input_all != '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            var is_date = false;
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += " AND (DATE(x.created_on) = '" + search_input_all1 + "' OR DATE(x.valid_dt) = '" + search_input_all1 + "' OR DATE(x.valid_upto) = '" + search_input_all1 + "')";

                    is_date = true;
                    break;
                }
            }
            if (!is_date) {
                query += " AND (c.organisation LIKE '%" + search_input_all + "%' || y.companynm LIKE '%" + search_input_all + "%' )";
            }
        }
        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#tabValue").val();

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
            sortby = " GROUP BY y.companynm,x.organ_id ORDER BY x.`id` DESC";
        }
        if (field == 'financer_id') {
            query += " GROUP BY y.companynm,x.organ_id ORDER BY x.finacer_id";
        }
        if (field == 'orgnz_id') {
            query += " GROUP BY y.companynm,x.organ_id ORDER BY x.organ_id";
        }
        if (field == 'total_limit') {
            query += " GROUP BY y.companynm,x.organ_id ORDER BY x.id";
        }
        if (field == 'limit_used') {
            query += " GROUP BY y.companynm,x.organ_id ORDER BY x.id";
        }
        if (field == 'limit_process') {
            query += " GROUP BY y.companynm,x.organ_id ORDER BY x.id";
        }
        if (field == 'limit_available') {
            query += " GROUP BY y.companynm,x.organ_id ORDER BY x.id";
        }
        if (field == 'id' || field == 'act') {
            query += " GROUP BY y.companynm,x.organ_id ORDER BY x.`id`";
        }

        query += sortby;
        console.log(query);
        $.ajax({
            url: "report_pagination.php",
            method: "POST",
            data: {
                query: query,
                page: pgNo,
                limit: limit,
                pageName: 'report_dtls',
                tab_ID: tab_ID,
                start: start
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                //console.log(data);
                var obj = jQuery.parseJSON(data);
                $('#all_data').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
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