<?php
require_once("../../../auth.php");
require_once("../../../config.php");
require_once("../../../new_header.php");
include_once("../../../approvalmatrixfunction.php");

//made changes by rakesh dt:12/08/25
function allcount($con, $sessionid, $tabId)
{
    $count = 0;
    $query = "SELECT COUNT(*) as cnt FROM leg_case_type x INNER JOIN mstr_emp y ON x.created_by = y.id WHERE 1=1";

    $res = mysqli_query($con, $query);
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $count = $row['cnt'];
    }
    return $count;
}
$atv = 'active';
//end dt:12/08/2025
?>
<title>All Case Type Details : Suryam Group</title>

<style type="text/css">
    .table-responsive {
        max-height: calc(100vh - 30vh);
        overflow: scroll;
    }

    .table-responsive thead tr {
        position: sticky;
        top: 0;
        background: #e1e0e0 !important;
    }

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

    #listingtab_id th.actv,
    #listingtab_id td.actv {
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

    @media (min-width: 320px) and (max-width: 480px) {
        #listingtab_id thead {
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
                        <!-- made changes by rakesh dt:12/08/25 -->
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $atv; ?>">
                                    <a href="<?php echo SITE_URL; ?>/basic/master/legal/case_type.php" onclick="tabfunction('10')">
                                        All
                                        <span class="badge">
                                            <?php echo $count = allcount($con, $sessionid, '10'); ?>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!-- end dt:12/08/2025 -->
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">ALL CASE TYPE</h5>
                            <marquee>
                                <p class="mb-0 text-danger">All Case type || All Case type</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                            <div class="list_icon text-right mr-1">
                                <input type="hidden" name="assess_type" id="assess_type" value="<?php echo $_GET['assess_type'] ?>">
                                <input type="hidden" id="tabValue" value="">

                                <a class="btn btn-social-icon" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF" onclick="pdfWithAllCase()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                <a class="btn btn-social-icon" id="dataexcelformat" data-toggle="tooltip" data-placement="top" title="Download Excel with filter field" onclick="customExcel()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                <a class="btn btn-social-icon" id="alldataexcel" data-toggle="tooltip" data-placement="top" title="Download Excel with all data" onclick="excelWithAllForCase()"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                <a href="case_type_add.php" class="btn btn-primary btn-xs fw-bolder">ADD CASE TYPE</a>
                            </div>
                        </div>
                    </div>
                    <!--...... table.... -->
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <div class="input-group date">
                                                    <input type="text" name="frmdate" id="frmdate" class="form-control timepkr" placeholder="Form Date">
                                                    <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <div class="input-group date">
                                                    <input type="text" name="txttodate2" id="todate" class="form-control timepkr" value="" placeholder="To Date">
                                                    <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="searchcase_type" id="searchcase_type" class="form-control select2">
                                                    <option value="">-- Select Case Type --</option>
                                                    <?php
                                                    $getcasetype = mysqli_query($con, "SELECT * FROM `leg_case_type`  ORDER BY id");
                                                    $numrows = mysqli_num_rows($getcasetype);
                                                    if ($numrows > 0) {
                                                        while ($fetchcasedetails = mysqli_fetch_object($getcasetype)) {
                                                            $case_type = $fetchcasedetails->case_type;
                                                    ?>
                                                            <option value="<?= $case_type; ?>"> <?= $case_type; ?> </option>
                                                    <?php
                                                        }
                                                    } ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select class="form-control select2" id="creator" name="creator">
                                                    <option value=""> --- Select Created By --- </option>
                                                    <?php echo getallEmployeeselectOption($con); ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                            <div class="input-group mb-1 custom-search-form">
                                                <input type="text" class="form-control" id="search_input_all" onkeyup="load_data()" placeholder="Search...">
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
                                                <select class="form-control " name="state" id="maxRows" onChange="load_data()">

                                                    <option value="10">10</option>
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                    <option value="100">100</option>
                                                    <option value="200">200</option>
                                                    <option value="5000">Show ALL Rows</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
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
                                </div>
                            </div>
                            <div class="tab-pane fade active in mt-1" id="tab-info-1">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="listingtab_id">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="slnocol" class="text-center sorting">Sl No</th>
                                                <th id="sortcasetype" class="text-center sorting">Case Type</th>
                                                <th id="sortcomment" class="text-center sorting">Comment </th>
                                                <th id="sortcreatedt" class="text-center sorting">Created On</th>
                                                <th id="sortcreateby" class="text-center sorting">Created By</th>
                                                <th id="oprtn" class="text-center sorting oprtn">Operation</th>

                                            </tr>
                                        </thead>
                                        <tbody id="all_data">
                                            <?php
                                            $res = "SELECT c.*,e.fullname FROM leg_case_type c INNER JOIN mstr_emp e ON c.`created_by` = e.id";
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>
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
        let th = $('#listingtab_id th').map(function() {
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
                    $('#listingtab_id td, #listingtab_id th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#listingtab_id td, #listingtab_id th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#listingtab_id td, #listingtab_id th').toggle(status);
            } else {
                $('#listingtab_id td:nth-child(' + (th.indexOf(value) + 1) + '), #listingtab_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });

    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>

<script>
    function convertDateFormat(inputDate) {
        var dateArray = inputDate.split('/');
        var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);
        if (isNaN(formattedDate.getTime())) {
            return null;
        }
        var year = formattedDate.getFullYear();
        var month = String(formattedDate.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
        var day = String(formattedDate.getDate()).padStart(2, '0');
        var result = year + '-' + month + '-' + day;
        return result;
    }

    function load_data(current, start) {

        $('#listingtab_id td, #listingtab_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNo = current;
        var frmdate = $("#frmdate").val();
        var newfrmDate = convertDateFormat(frmdate);

        var todate = $("#todate").val();
        var newtoDate = convertDateFormat(todate);

        var searchcase_type = $("#searchcase_type").val();
        var creator = $("#creator").val();
        var search_input_all = $("#search_input_all").val();

        var limit = $('#maxRows').val();
        var query = "<?php echo $res; ?>";
        var tab_ID = $("#tabValue").val();

        // Date range filtering

        if (newfrmDate !== null && newtoDate !== null) {
            query += " AND date(c.`created_on`) BETWEEN '" + newfrmDate + "' AND '" + newtoDate + "'";
        } else if (newfrmDate !== null) {
            query += " AND c.`created_on` LIKE '%" + newfrmDate + "%'";
        } else if (newtoDate !== null) {
            query += " AND c.`created_on` LIKE '%" + newtoDate + "%'";
        }

        // Case type filtering
        if (searchcase_type != '') {
            query += " AND c.`case_type`='" + searchcase_type + "'";
        }

        // Creator filtering
        if (creator != '') {
            query += " AND c.`created_by`='" + creator + "'";
        }

        // Search across multiple fields
        if (search_input_all != '') {
            query += " AND (c.`id` LIKE '%" + search_input_all + "%' OR c.`comment` LIKE '%" + search_input_all + "%' OR c.`case_type` LIKE '%" + search_input_all + "%' OR e.`fullname` LIKE '%" + search_input_all + "%')";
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
            sortby = " ORDER BY c.`id` DESC ";
        }


        if (field == 'slnocol') {
            query += " ORDER BY c.`id`";
        } else if (field == 'sortcasetype') {
            query += " ORDER BY c.`id`";

        } else if (field == 'sortcomment') {
            query += " ORDER BY c.`id`";
        } else if (field == 'sortcreatedt') {
            query += " ORDER BY c.`created_on`";
        }
        if (field == 'sortcreateby') {
            query += " ORDER BY e.`fullname`";
        } else if (field == 'oprtn') {
            query += " ORDER BY c.`id`";
        }

        query += sortby;
        $.ajax({
            url: "case_type_get.php",
            method: "POST",
            data: {
                query: query,
                page: pgNo,
                limit: limit,
                pageName: 'case_details',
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
        $('#listingtab_id th').addClass('sorting');
    });
    $('#listingtab_id th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#listingtab_id th').removeClass('desc');
            $('#listingtab_id th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listingtab_id th').removeClass('desc');
            $('#listingtab_id th').removeClass('asc');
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
    function excelWithAllForCase() {
        var query = "<?php echo $res; ?>";
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/legal/case_type/case_type_excel_alldata_report.php?query=" + query);
    }

    function customExcel() {
        var query = "<?php echo $res; ?>";
        var frmdate = $("#frmdate").val();
        var newfrmDate = convertDateFormat(frmdate);

        var todate = $("#todate").val();
        var newtoDate = convertDateFormat(todate);

        var searchcase_type = $("#searchcase_type").val();
        var search_comment = $("#search_comment").val();
        var creator = $("#creator").val();
        var search_input_all = $("#search_input_all").val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/legal/case_type/case_type_excel_report.php?query=" + query + "&action=filter&fromDate=" + newfrmDate + "&toDate=" + newtoDate + "&searchcase_type=" + searchcase_type + "&search_comment=" + search_comment + "&creator=" + creator + "&search_input_all=" + search_input_all);

    }

    function excelWithAllForCase() {
        var query = "<?php echo $res; ?>";
        var frmdate = $("#frmdate").val();
        var newfrmDate = convertDateFormat(frmdate);

        var todate = $("#todate").val();
        var newtoDate = convertDateFormat(todate);

        var searchcase_type = $("#searchcase_type").val();
        var search_comment = $("#search_comment").val();
        var creator = $("#creator").val();
        var search_input_all = $("#search_input_all").val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/legal/case_type/case_type_excel_alldata_report.php?query=" + query + "&action=filter&fromDate=" + newfrmDate + "&toDate=" + newtoDate + "&searchcase_type=" + searchcase_type + "&search_comment=" + search_comment + "&creator=" + creator + "&search_input_all=" + search_input_all);

    }

    function pdfWithAllCase() {
        var query = "<?php echo $res; ?>";
        var frmdate = $("#frmdate").val();
        var newfrmDate = convertDateFormat(frmdate);

        var todate = $("#todate").val();
        var newtoDate = convertDateFormat(todate);

        var searchcase_type = $("#searchcase_type").val();
        var search_comment = $("#search_comment").val();
        var creator = $("#creator").val();
        var search_input_all = $("#search_input_all").val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/legal/case_type/case_type_pdf_report.php?query=" + query + "&action=filter&fromDate=" + newfrmDate + "&toDate=" + newtoDate + "&searchcase_type=" + searchcase_type + "&search_comment=" + search_comment + "&creator=" + creator + "&search_input_all=" + search_input_all);

    }
</script>