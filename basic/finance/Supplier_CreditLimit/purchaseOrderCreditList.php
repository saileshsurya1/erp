<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php'); //-  for header 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
?>
<title>Purchase Order Credit Limit List Details</title>
<?php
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

    #pro_id thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    .table-responsive {
        overflow-x: unset;
    }
</style>

<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 mt-1">
            <div class="panel tabbed-panel panel-info mt-1">
                <div class="panel-heading clearfix p-0">
                    <div class="col-lg-4 col-0">
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <h4 class="text-center">Purchase Order List Credit Limit Details</h4>

                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                        <div class="list_icon text-right mr-1">
                            <span>
                                <!-- <button onClick='javascript:location.href="credit_limit_req_sup.php"' class="btn btn-primary btn-xs" style="font-weight: bold;">PO Credit Limit</button>  -->

                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="tab-content">
                    <div class="panel-heading clearfix p-0">
                        <div class="form-row">
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="org_id" id="org_id" class="form-control select2" onchange="load_data('',0);">
                                        <option value="">--Select Organisation --</option>
                                        <?php
                                        $getorg = mysqli_query($con, "SELECT x.org_id, y.id,y.organisation FROM `prj_po_order` x LEFT JOIN `prj_organisation` y ON x.org_id=y.id  WHERE x.status='1' AND x.po_acceptance_status='1' GROUP BY y.id ORDER BY y.organisation ASC");
                                        if ($getorg->num_rows > 0) {
                                            while ($ftch_org = $getorg->fetch_object()) {
                                                echo "<option value='" . $ftch_org->id . "'>" . $ftch_org->organisation . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="prj_id" id="prj_id" class="form-control select2" onchange="load_data('',0);">
                                        <option value="">--Select Project Name--</option>
                                        <?php
                                        $getprj = mysqli_query($con, "SELECT x.prj_id, y.id,y.pname FROM `prj_po_order` x INNER JOIN `prj_project` y ON x.prj_id=y.id  WHERE x.status='1' AND x.po_acceptance_status='1' GROUP BY y.id ORDER BY y.pname ASC");
                                        if ($getprj->num_rows > 0) {
                                            while ($ftch_prj = $getprj->fetch_object()) {
                                                echo "<option value='" . $ftch_prj->id . "'>" . $ftch_prj->pname . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="supplier_id" id="supplier_id" class="form-control select2" onchange="load_data('',0);">
                                        <option value="">--Select Supplier Name--</option>
                                        <?php
                                        $getsplr = mysqli_query($con, "SELECT x.supl_name, y.id,y.supplier_name,y.pan_or_tan_prefer,y.supplier_pan,y.supplier_tan,y.supplyplace,y.bilphone FROM `prj_po_order` x LEFT JOIN `prj_supplier` y ON x.supl_name=y.id  WHERE x.status='1' AND x.`po_acceptance_status` ='1' GROUP BY y.id ORDER BY y.supplier_name ASC");
                                        if ($getsplr->num_rows > 0) {
                                            while ($ftch_splr = $getsplr->fetch_object()) {
                                                $suplr_nm = $ftch_splr->supplier_name;
                                                if ($ftch_splr->pan_or_tan_prefer == '0') {
                                                    $pan = $ftch_splr->supplier_pan;
                                                } else if ($ftch_splr->pan_or_tan_prefer == '1') {
                                                    $pan = $ftch_splr->supplier_tan;
                                                }
                                                $phone = $ftch_splr->bilphone;
                                                $getstate = mysqli_query($con, "SELECT `sname`  FROM `prj_state` WHERE `id`= '" . $ftch_splr->supplyplace . "'");
                                                $statedeta = $getstate->fetch_object();
                                                $state = $statedeta->sname;
                                                $suppliervalue = $suplr_nm . " (" . $pan . "," . $phone . "," . $state . ")";
                                                echo "<option value='" . $ftch_splr->id . "'>" . $suppliervalue . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="po_id" id="po_id" class="form-control select2" onchange="load_data('',0);">
                                        <?php
                                        $getpo = mysqli_query($con, "SELECT id,po_no FROM `prj_po_order` WHERE status='1' AND `po_acceptance_status` ='1' ORDER BY po_no ASC");
                                        echo "<option value='' >--Select PO No--</option>";
                                        if ($getpo->num_rows > 0) {
                                            while ($ftch_p = $getpo->fetch_object()) {
                                                echo "<option value='" . $ftch_p->po_no . "'>" . $ftch_p->po_no . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="po_type" id="po_type" class="form-control" onchange="load_data('',0);">
                                        <option value="">PO Type</option>
                                        <option value="po_order">Purchase Order</option>
                                        <option value="job_order">Job Order</option>
                                        <option value="asset_purchase_order">Asset Purchase Order</option>
                                    </select>
                                </div>
                            </div>
                            <!-- <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <div class="input-group">
                                            <input type="text" name="from_date" class="form-control" id="from_date" value="" placeholder="From Date" onblur="load_data('',0)"  autocomplete="off">

                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <div class="input-group">
                                            <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                            </span>
                                       </div>
                                    </div>
                                </div> -->
                            <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                <div class="input-group mb-1 custom-search-form">
                                    <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('',0)" placeholder="Search..." autocomplete="off">
                                    <span class="input-group-btn">
                                        <button class="btn btn-primary" type="button">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-lg-9 col-0">
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-2 col-xs-2">
                                <a type="button" class="btn btn-info mr-2 pull-left" onClick="history.go(0);"><span class="glyphicon glyphicon-refresh"></span></a>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-2 col-xs-2">
                                <div class="num_rows pull-right">
                                    <!-- Show Numbers Of Rows -->
                                    <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                        <option value="200">200</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-2 col-xs-2">
                                <div class="dropdown">
                                    <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                <div class="panel-body p-0">
                    <div class="tab-content" id="">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
                                <thead>
                                    <tr class="bg-dark">
                                        <th>Sl.no</th>
                                        <th id="c.organisation" class="text-center sorting">Organisation </th>
                                        <th id="z.pname" class="text-center sorting">Project Name</th>
                                        <th id="b.supplier_name" class="text-center sorting">Supplier Name</th>
                                        <th id="y.po_no" class="text-center sorting">PO No</th>
                                        <th id="y.id" class="text-center sorting">PR No</th>
                                        <th id="y.po_type" class="text-center sorting">PO Type</th>
                                        <th id="y.id" class="text-center sorting">PO Term Type</th>
                                        <th id="y.total_sum_all" class="text-center sorting">PO Value</th>
                                        <th id="x.lc_amnt" class="text-center sorting">LC Amount</th>
                                        <th id="x.chque_amnt" class="text-center sorting">Cheque Amount</th>
                                        <th id="x.crdt_amnt" class="text-center sorting">Credit</th>
                                        <th id="x.advnc_amt" class="sorting" class="text-center">Advance Cash</th>
                                        <th id="x.intrm_amt" class="sorting" class="text-center">In between Cash</th>
                                        <th id="x.final_amt" class="sorting" class="text-center">Final Amount</th>
                                        <th id="y.id" class="sorting" class="text-center">Balance</th>
                                        <input type="hidden" id="col" name="col" value="">
                                        <input type="hidden" id="ord" name="ord" value="desc">
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div id="rows_count"></div>
                </div>
                <!-- /.panel-body -->
            </div>
        </div>
    </div>
</div>

<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
</script>
<script>
    $('#from_date,#to_date').datetimepicker({
        allowInputToggle: true,
        showClose: true,
        showClear: true,
        showTodayButton: true,
        format: "DD/MM/YYYY",
        //format: "DD/MM/YYYY hh:mm:ss A",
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
        var org_id = $('#org_id').val();
        var prj_id = $('#prj_id').val();
        var supplier_id = $('#supplier_id').val();
        var po_id = $('#po_id').val();
        var po_type = $('#po_type').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();

        /*var from_dt = $('#from_date').val().replace(/-/g, '/');
        if (from_dt) {
            var parts = from_dt.split('/');
            from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }

        var to_dt = $('#to_date').val().replace(/-/g, '/');
        if (to_dt) {
            var parts = to_dt.split('/');
            to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }*/
        $.ajax({
            url: "purchaseOrderCreditList_ajax.php",
            method: "POST",
            data: {
                action: "purchaseOrderCreditList_dtls",
                page: current,
                limit: limit,
                start: start,
                org_id: org_id,
                prj_id: prj_id,
                supplier_id: supplier_id,
                po_id: po_id,
                po_type: po_type,
                col: col,
                ord: ord,
                searchall: searchall
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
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
        //$('#pro_id th').addClass('sorting');            

    });
</script>
<script>
    // Santosh
    var module = "Finance";
    var sub_module = "Credit Limit";
    var sub_sub_module = "Supplier Credit Limit";
    var sub_sub_module2 = "Purchase Order Credit List";
    var module_dtls = "finance/Supplier_CreditLimit/purchaseOrderCreditList.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    // End
    function download_excelpdf(option) {

        var org_id = $('#org_id').val();
        var prj_id = $('#prj_id').val();
        var supplier_id = $('#supplier_id').val();
        var po_id = $('#po_id').val();
        var po_type = $('#po_type').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();

        /*var from_dt = $('#from_date').val().replace(/-/g, '/');
        if (from_dt) {
           var parts = from_dt.split('/');
           from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }

        var to_dt = $('#to_date').val().replace(/-/g, '/');
        if (to_dt) {
           var parts = to_dt.split('/');
           to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }*/
        if (option == 1) {
            var purchaseOrderCreditList_dtls = 'purchaseOrderCreditList_dtls';
            window.location.replace("purchaseOrderCreditList_pdf.php?action=" + purchaseOrderCreditList_dtls + "&org_id=" + org_id + "&prj_id=" + prj_id + "&supplier_id=" + supplier_id + "&po_id=" + po_id + "&po_type=" + po_type + "&searchall=" + searchall);
            // Santosh
            allActivity('PDF Data');
            // End
        }
        if (option == 2) {
            var purchaseOrderCreditList_dtls = 'purchaseOrderCreditList_dtls';
            window.location.replace("purchaseOrderCreditList_excel.php?action=" + purchaseOrderCreditList_dtls + "&org_id=" + org_id + "&prj_id=" + prj_id + "&supplier_id=" + supplier_id + "&po_id=" + po_id + "&po_type=" + po_type + "&searchall=" + searchall);
            // Santosh
            allActivity('Excel Data');
            // End
        }

    }
    // Santosh
    // AJAX function to all activity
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