<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
?>

<script>
    $(document).ready(function () {
      $("#party_name").select2();
      $("#party_cat").select2();
      $("#code").select2();
      $("#pan_no").select2();
    });
</script>
<title>Debit Ageing: Suryam Group</title>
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

    #debitagetabid th.sorting:after,
    #debitagetabid th.sorting.asc:after,
    #debitagetabid th.sorting.desc:after {
        float: none;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
        margin-left: 0.5em;
    }

    #debitagetabid th.sorting:after {
        content: "\f0dc";
    }

    #debitagetabid th.sorting.asc:after {
        content: "\f0de";

    }

    #debitagetabid th.sorting.desc:after {
        content: "\f0dd";

    }

    #debitagetabid th.actv,
    #debitagetabid td.actv {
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


    .roller::-webkit-scrollbar-track {
        background: #d3c9c9;
    }

    .roller::-webkit-scrollbar-thumb {
        background: #bbb;

    }

    .roller::-webkit-scrollbar {
        width: 5px;
    }
    .panel-default>.panel-heading {
     color: #31708f !important;
     background-color: #d9edf7 !important;
     border-color: #bce8f1 !important;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <!-- Body Starts Here -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel panel-default">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Debit Ageing</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Debit ageing report</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-2 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-1">
                        <div class="panel-heading">
                            <?php
                                $result1 = "(SELECT 1 AS type,id, supplier_name AS username, CASE WHEN pan_or_tan_prefer = 0 THEN supplier_pan WHEN pan_or_tan_prefer = 1 THEN supplier_tan ELSE supplier_pan END AS pan_no, 'Supplier' AS party_category, CONCAT('ERPSUP', id) AS party_code,sup_tin_no AS gstin FROM prj_supplier WHERE status='1') UNION (SELECT 2 AS type,id, vendor_name AS username, CASE WHEN pan_or_tan_prefer = 0 THEN vendor_pan WHEN pan_or_tan_prefer = 1 THEN vendor_tan ELSE vendor_pan END AS pan_no, 'Vendor' AS party_category, CONCAT('ERPVEN', id) AS party_code,tin_no AS gstin FROM prj_vendor WHERE status='1') UNION (SELECT 3 AS type, id, transport_name AS username, CASE WHEN pan_or_tan_prefer = 0 THEN pan WHEN pan_or_tan_prefer = 1 THEN tsnprt_tan ELSE pan END AS pan_no, 'Transporter' AS party_category, CONCAT('ERPTRA', id) AS party_code,gstin FROM prj_transport WHERE status='1') UNION (SELECT 8 AS type,id, companynm AS username, CASE WHEN pan_or_tan_prefer = 0 THEN pan WHEN pan_or_tan_prefer = 1 THEN tan ELSE pan END AS pan_no, 'Customer' AS party_category, CONCAT('ERPCUS', id) AS party_code,gstin FROM fin_customers WHERE status='1') UNION (SELECT 9 AS type, id, prmcontact AS party_name, CASE WHEN pan_or_tan_prefer = 0 THEN pan WHEN pan_or_tan_prefer = 1 THEN tan ELSE pan END AS pan_no, 'Creditor' AS party_category, CONCAT('ERPCRED', id) AS party_code,gstin FROM prj_creditor WHERE status='1')";
                                $fetch_data = mysqli_query($con, $result1);
                                // Store the results in an array
                                $party_data = [];
                                while ($row = mysqli_fetch_object($fetch_data)) {
                                    $party_data[] = $row;
                                }
                            ?>
                            <div class="form-row">
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <label for="Primary Contact"><b>Party Category:</b></label>
                                    <div class="form-group">
                                        <select name="contact_person" id="party_cat" class="form-control select2">
                                            <option class="w3-opacity" value="">--- Select Party Category ---</option>
                                            <option value="1">Supplier</option>
                                            <option value="2">Vendor</option>
                                            <option value="3">Transporter</option>
                                            <option value="73">Creditor</option>
                                            <option value="11,12,70">Customer</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <label for="Primary Contact"><b>GSTIN:</b></label>
                                    <div class="form-group">
                                        <select name="gstin_select" id="gstin_select" class="form-control select2">
                                            <option class="w3-opacity" value="">--- Select ---</option>
                                            <?php
                                                $unique_gst = []; // Array to store unique PAN gstin
                                                foreach ($party_data as $row2) {
                                                    if ($row2->gstin != '' && !in_array($row2->gstin, $unique_gst)) {
                                                        echo '<option value="' . $row2->gstin . '">' . $row2->gstin . '</option>';
                                                        $unique_gst[] = $row2->gstin; // Store gstin to prevent duplicates
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <label for="Primary Contact"><b>Party Name:</b></label>
                                    <div class="form-group">
                                        <select name="party_name" id="party_name" class="form-control select2">
                                            <option class="w3-opacity" value="">--- Select ---</option>
                                            <?php
                                                $unique_pname = []; // Array to store unique party name
                                                foreach ($party_data as $row3) {
                                                    if ($row3->username != '' && !in_array($row3->username, $unique_pname)) {
                                                        echo '<option value="' . $row3->username . '">' . $row3->username . '</option>';
                                                        $unique_pname[] = $row3->username; // Store party name to prevent duplicates
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <label for="Primary Contact"><b>Pan No:</b></label>
                                    <div class="form-group">
                                        <select name="pan_no" id="pan_no" class="form-control select2">
                                            <option class="w3-opacity" value="">--- Select ---</option>
                                            <?php
                                                $unique_pan = []; // Array to store unique pan no
                                                foreach ($party_data as $row4) {
                                                    if ($row4->pan_no != '' && !in_array($row4->pan_no, $unique_pan)) {
                                                        echo '<option value="' . $row4->pan_no . '">' . $row4->pan_no . '</option>';
                                                        $unique_pan[] = $row4->pan_no; // Store party name to prevent duplicates
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <label for="from_date"><b>From Date:</b></label>
                                    <input type="date" id="from_date" class="form-control">
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <label for="to_date"><b>To Date:</b></label>
                                    <input type="date" id="to_date" class="form-control">
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-2">
                                    <div class="form-group input-group ">
                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-2">
                                    <div class="num_rows">
                                        <select class="form-control" name="state" id="maxRows" onChange="load_data()">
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
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6 mt-2">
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
                        <div class="table-responsive roller" style="max-height:539px;">
                            <table class="table table-striped table-bordered table-hover w-100" id='debitagetabid' style="overflow-x:auto;">
                                <thead style="background-color: rgb(6 213 156 / 71%);position: sticky; top: 0; z-index: 1;">
                                    <tr class="bg-dark">
                                        <th class="text-center fw-bold" id="sl_no">SLNO.</th>
                                        <th class="text-center fw-bold" id="part_cat">Party Category</th>
                                        <th class="text-center fw-bold" id="party_nm">Party Name</th>
                                        <th class="text-center fw-bold" id="p_code">Code</th>
                                        <th class="text-center fw-bold" id="pan">PAN NO.</th>
                                        <th class="text-center fw-bold" id="gst">GSTIN</th>
                                        <th class="text-center fw-bold" id="total_dr">Total Debit</th>
                                        <th class="text-center fw-bold" id="op_bal">Opening Balance</th>
                                        <th class="text-center fw-bold" id="total_cr">Total Credit</th>
                                        <th class="text-center fw-bold" id="cl_bal">Closing Balance</th>
                                        <th class="text-center fw-bold" id="dr_cr">Dr/Cr</th>
                                        <th class="text-center fw-bold" id="last_dr">Last Debit</th>
                                        <th class="text-center fw-bold" id="total_dr_amt">Last Dr Amt</th>
                                        <th class="text-center fw-bold" id="last_cr">Last Credit</th>
                                        <th class="text-center fw-bold" id="last_cr_amt">Last Cr Amt</th>
                                        <th class="text-center fw-bold" id="ageing">Ageing From DR</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <div class="col-lg-12 mt-1" id="rows_count"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function() {
        let th = $('#debitagetabid th').map(function() {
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
                    $('#debitagetabid td, #debitagetabid th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#debitagetabid td, #debitagetabid th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#debitagetabid td, #debitagetabid th').toggle(status);
            } else {
                $('#debitagetabid td:nth-child(' + (th.indexOf(value) + 1) + '), #debitagetabid th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    let today = new Date();
    let sixMonthsAgo = new Date();
    sixMonthsAgo.setMonth(today.getMonth() - 6);

    let formatDate = (date) => date.toISOString().split("T")[0];

    // Set default values
    $("#from_date").val(formatDate(sixMonthsAgo));
    $("#to_date").val(formatDate(today));

    // Ensure "From Date" cannot be later than "To Date"
    $("#from_date").on("change", function () {
        let fromDate = $(this).val();
        $("#to_date").attr("min", fromDate); // Restrict "To Date" to be >= "From Date"
    });

    // Ensure "To Date" cannot be earlier than "From Date"
    $("#to_date").on("change", function () {
        let toDate = $(this).val();
        $("#from_date").attr("max", toDate); // Restrict "From Date" to be <= "To Date"
    });

    // Set initial min/max constraints
    $("#from_date").attr("max", formatDate(today));
    $("#to_date").attr("min", formatDate(sixMonthsAgo));

    // Fetch data when dates change
    $("#from_date, #to_date").change(function () {
        load_data();
    });
    //Fetch when category change
    $("#party_cat").change(function () {
        load_data();
    });
    //Fetch when gst change
    $("#gstin_select").change(function () {
        load_data();
    });
    $("#party_name").change(function () {
        load_data();
    });
    $("#pan_no").change(function () {
        load_data();
    });
    function load_data(current, start) {
        var limit = $('#maxRows').val();
        var f_date = $('#from_date').val();
        var l_date = $('#to_date').val();
        var party_cat = $('#party_cat').val();
        var gstin = $("#gstin_select").val();
        var party_name = $("#party_name").val();
        var pan_no = $("#pan_no").val();
        var altbsurch = $('#altbsurch').val();
        var extra_query = "";
        console.log(f_date);
        console.log(l_date);
        console.log("limit:"+limit);
        $('#debitagetabid td, #debitagetabid th').show();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
            console.log("hii");
        }
        console.log("start:"+start);
        var pf = $('#pf').val();
        var pgNm = "all";
        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        // **Convert multiple values into an array**
        var selectedCategories = party_cat.includes(",") ? party_cat.split(",") : [party_cat];
        console.log("Selected Categories:", selectedCategories);
        if (party_cat !== '') {
            var selectedCategories = party_cat.includes(",") ? party_cat.split(",") : [party_cat];
            extra_query = "usertype IN ('" + selectedCategories.join("','") + "')";
        }

        if (gstin !== '') {
            extra_query += (extra_query ? " AND " : "") + `gstin='${gstin}'`;
        }
        if (party_name !== '') {
            extra_query += (extra_query ? " AND " : "") + `username='${party_name}'`;
        }
        if (pan_no !== '') {
            extra_query += (extra_query ? " AND " : "") + `pan_no='${pan_no}'`;
        }
        if (altbsurch != '') {
            extra_query += " AND (request_number LIKE '%" + altbsurch +
                    "%' OR bene_ficiary_account_number LIKE '%" + altbsurch + "%' OR debit_account LIKE '%" + altbsurch +
                    "%' OR bene_ficiary_name LIKE '%" + altbsurch + "%' OR organisation LIKE '%" + altbsurch + "%' OR fullname LIKE '%" + altbsurch + "%' OR DATE_FORMAT(request_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(transaction_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR request_amount LIKE '%" + altbsurch + "%' OR customer_refnum LIKE '%" + altbsurch + "%' OR status_description LIKE '%" + altbsurch + "%')";
        }
        // Final query format
        if (extra_query !== '') {
            extra_query = "AS combined_table WHERE " + extra_query;
        } else {
            extra_query = "";
        }

        // query += sortby;
        // console.log(query);
        // alert(query);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/agingreport/debit_get_age_data.php",
            method: "POST",
            data: {
                f_date:f_date,
                l_date:l_date,
                extra_query:extra_query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);

                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                $('#removesection').remove(); 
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
        $('#debitagetabid th').addClass('sorting');
    });
    $('#debitagetabid th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#debitagetabid th').removeClass('desc');
            $('#debitagetabid th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#debitagetabid th').removeClass('desc');
            $('#debitagetabid th').removeClass('asc');
            $(this).addClass('desc');
        }
        console.log()
        load_data();
    });
    function downloadexcel_all() {
        var limit = $('#maxRows').val();
        var f_date = $('#from_date').val();
        var l_date = $('#to_date').val();
        var party_cat = $('#party_cat').val();
        var gstin = $("#gstin_select").val();
        var party_name = $("#party_name").val();
        var pan_no = $("#pan_no").val();
        var altbsurch = $('#altbsurch').val();
        var extra_query = "";
        var pf = $('#pf').val();
        var pgNm = "debit_ageing";
        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        // **Convert multiple values into an array**
        var selectedCategories = party_cat.includes(",") ? party_cat.split(",") : [party_cat];
        console.log("Selected Categories:", selectedCategories);
        if (party_cat !== '') {
            var selectedCategories = party_cat.includes(",") ? party_cat.split(",") : [party_cat];
            extra_query = "usertype IN ('" + selectedCategories.join("','") + "')";
        }

        if (gstin !== '') {
            extra_query += (extra_query ? " AND " : "") + `gstin='${gstin}'`;
        }
        if (party_name !== '') {
            extra_query += (extra_query ? " AND " : "") + `username='${party_name}'`;
        }
        if (pan_no !== '') {
            extra_query += (extra_query ? " AND " : "") + `pan_no='${pan_no}'`;
        }
        if (altbsurch != '') {
            extra_query += " AND (request_number LIKE '%" + altbsurch +
                    "%' OR bene_ficiary_account_number LIKE '%" + altbsurch + "%' OR debit_account LIKE '%" + altbsurch +
                    "%' OR bene_ficiary_name LIKE '%" + altbsurch + "%' OR organisation LIKE '%" + altbsurch + "%' OR fullname LIKE '%" + altbsurch + "%' OR DATE_FORMAT(request_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(transaction_date, '%d-%m-%y') LIKE '%" + altbsurch + "%' OR request_amount LIKE '%" + altbsurch + "%' OR customer_refnum LIKE '%" + altbsurch + "%' OR status_description LIKE '%" + altbsurch + "%')";
        }
        // Final query format
        if (extra_query !== '') {
            extra_query = "AS combined_table WHERE " + extra_query;
        } else {
            extra_query = "";
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/agingreport/debit_download_age_data.php",
            method: "POST",
            data: {
                f_date:f_date,
                l_date:l_date,
                extra_query:extra_query,
                pageName: pgNm
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'debit_ageing.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>
<script>
        $(document).ready(function () {
            // When FROM DATE is selected
            $("#from_date").on("change", function () {
                var fromDate = $(this).val();
                $("#to_date").attr("min", fromDate); // Set min date for To Date
            });
    
            // When TO DATE is selected
            $("#to_date").on("change", function () {
                var toDate = $(this).val();
                $("#from_date").attr("max", toDate); // Set max date for From Date
            });
        });
    </script>