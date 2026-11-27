<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
?>

<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>Register SPBG : Suryam Group</title>
<style type="text/css">
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    #pro_id thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #pro_id thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
</style>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="margin: 0px; padding: 5px;">

                            <?php if (isset($_GET['pg_type']) && $_GET['pg_type'] == "live" || $_GET['pg_type'] == "") {
                                $abgc = '#28A745';
                                $atc = 'white';
                                $vatv = 'active';
                            } else {
                                $abgc = 'white';
                                $atc = '#28A745';
                                $vatv = "";
                            } ?>
                            <?php if (isset($_GET['pg_type']) && $_GET['pg_type'] == "closed") {
                                $cbgc = '#DC3545';
                                $catc = 'white';
                                $catv = 'active';
                            } else {
                                $cbgc = 'white';
                                $catc = '#DC3545';
                                $catv = "";
                            } ?>


                            <ul class="nav nav-tabs mt-1">
                                <li class="tablinks"><a href="spbg_register.php?pg_type=live" onclick="tabfunction('1')"
                                        style="border: 1px solid #28A745; background-color:<?php echo $abgc ?> ; color: <?php echo $atc ?>;padding: 6px 15px;"
                                        class="btn btn-md <?php echo $vatv ?>">Live <span class="badge"></span></a></li>
                                <li class="tablinks"><a href="spbg_register.php?pg_type=closed" onclick="tabfunction('0')"
                                        style="border: 1px solid #DC3545; background-color:<?php echo $cbgc ?> ; color: <?php echo $catc ?>;padding: 6px 15px;"
                                        class="btn btn-md <?php echo $catv ?>">Closed <span class="badge"></span></a>
                                </li>
                            </ul>
                        </div>
                        <input type="hidden" name="pg_type" id="pg_type" value="<?php echo $_GET['pg_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center m-1">Register SPBG</h4>
                            <marquee>
                                <p class="mb-0 text-danger">All Register SPBG Listing</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12" style="padding: 5px; margin: 0px;">

                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel with all field"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="javascript: history.go(-1)"><i
                                        class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0 ">
                        <div class="tab-content p-2">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading p-0">

                                    <label>Total Amount:<font color='Red'><b><span id="sumval"></span></b></font>
                                    </label>
                                    <input type="hidden" name="session_id" id="session_id"
                                        value=<?php echo $_SESSION[ERP_SESS_ID]; ?>>

                                    <div class="form-row ">
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <input type="date" name="from_date" id="from_date" class="form-control"
                                                    placeholder="From Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <input type="date" name="to_date" id="to_date" class="form-control"
                                                    placeholder="To Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">

                                            <div class="form-group mb-1">

                                                <select name="slctorg" id="slctorg" class="form-control select2"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Oraganisation</option>
                                                    <?php
                                                    $slctqry = mysqli_query($con, "SELECT y.`organisation` , y.`id` FROM `prj_organisation` y");
                                                    while ($fetchorg = mysqli_fetch_object($slctqry)) {
                                                        echo '<option value="' . $fetchorg->id . '">' . $fetchorg->organisation . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                                <!-- <input type="hidden" id="select_status" name="select_status" value=""> -->
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="spbg_no" class="form-control select2" id="spbg_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">SPBG NO</option>
                                                    <?php $fetchcpbg = mysqli_query($con, "SELECT id  FROM fin_spbgdtls");
                                                    while ($fetchcpbgs = mysqli_fetch_object($fetchcpbg)) { ?>
                                                        <option value="<?php echo $fetchcpbgs->id; ?>">
                                                            <?php echo "SPBG" . $fetchcpbgs->id; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="account_no" class="form-control select2" id="account_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Tender No</option>
                                                    <?php $fetchtend = mysqli_query($con, "SELECT id,tndrnum FROM tend_searching");
                                                    while ($fetchtends = mysqli_fetch_object($fetchtend)) { ?>
                                                        <option value="<?php echo $fetchtends->id; ?>">
                                                            <?php echo $fetchtends->tndrnum; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="state" class="form-control select2" id="state"
                                                    onChange="load_data('', 0)">
                                                    <option value="">State Name</option>
                                                    <?php $fetchstate = mysqli_query($con, "SELECT id,sname FROM prj_state");
                                                    while ($fetchstates = mysqli_fetch_object($fetchstate)) { ?>
                                                        <option value="<?php echo $fetchstates->id; ?>">
                                                            <?php echo $fetchstates->sname; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="dept" class="form-control select2" id="dept"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Dept Name</option>
                                                    <?php $fetchdept = mysqli_query($con, "SELECT id,department FROM tend_department");
                                                    while ($fetchdepts = mysqli_fetch_object($fetchdept)) { ?>
                                                        <option value="<?php echo $fetchdepts->id; ?>">
                                                            <?php echo $fetchdepts->department; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="amnt" class="form-control select2" id="amnt"
                                                    onChange="load_data('', 0)">
                                                    <option value="">SPBG AMOUNT</option>
                                                    <?php $fetchamnt = mysqli_query($con, "SELECT spbg_amnt FROM fin_spbgdtls");
                                                    while ($fetchamnts = mysqli_fetch_object($fetchamnt)) { ?>
                                                        <option value="<?php echo $fetchamnts->spbg_amnt; ?>">
                                                            <?php echo $fetchamnts->spbg_amnt; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="assignby" class="form-control select2" id="emp_name"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Raised By</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT m.id, m.fullname FROM mstr_emp as m");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->id; ?>">
                                                            <?php echo $fetchemprs->fullname; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group input-group ">
                                                <input type="text" name="altbsurch" id="altbsurch" class="form-control"
                                                    placeholder="Search" onkeyup="mstrsearch()">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                        onClick="mstrsearch()"><i
                                                            class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="num_rows mb-1">
                                                <!--Show Numbers Of Rows -->
                                                <select class="form-control" name="state" id="maxRows"
                                                    onChange="load_data()">
                                                    <option value="10"
                                                        <?php if ($_SESSION['maxRow'] == '10') {
                                                            echo "selected";
                                                        } ?>>10
                                                    </option>
                                                    <option value="25"
                                                        <?php if ($_SESSION['maxRow'] == '25') {
                                                            echo "selected";
                                                        } ?>>25
                                                    </option>
                                                    <option value="50"
                                                        <?php if ($_SESSION['maxRow'] == '50') {
                                                            echo "selected";
                                                        } ?>>50
                                                    </option>
                                                    <option value="100"
                                                        <?php if ($_SESSION['maxRow'] == '100') {
                                                            echo "selected";
                                                        } ?>>100
                                                    </option>
                                                    <option value="200"
                                                        <?php if ($_SESSION['maxRow'] == '200') {
                                                            echo "selected";
                                                        } ?>>200
                                                    </option>

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                            <div class="pull-right">
                                                <a class="btn btn-bitbucket mr-2 pull-left"
                                                    onclick="window.location.reload();">
                                                    <i class="fa-duotone fa-arrows-rotate"></i>
                                                </a>
                                                <span class="pull-left table_filtericon"
                                                    style="width: fit-content; margin-left: auto; display: block; float:right;"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-filter btn btn-success form-control"
                                                        aria-hidden="true"></i>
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
                                <!-- /.panel-heading -->

                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered" id='pro_id'>
                                        <thead>
                                            <tr class="bg-dark">
                                                <th class="text-center" id="sl_no">#</th>
                                                <th class="text-center" id="cpbg_no">SPBG NO.</th>
                                                <th class="text-center" id="org">Organisation</th>
                                                <th class="text-center" id="tndr_id">Tender No</th>
                                                <th class="text-center" id="state_id">State</th>
                                                <th class="text-center" id="dept_id">Dept</th>
                                                <th class="text-center" id="amnt_id">Amount</th>
                                                <th class="text-center" id="pdate">P. Date</th>
                                                <th class="text-center" id="rdate">R. Date</th>
                                                <th class="text-center" id="cby">Created By</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">View & Operate</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        $tdatel = date('Y-m-d');
                                        if ($_GET['pg_type'] == 'live') {
                                            $result1 = "SELECT * FROM `fin_spbgdtls` WHERE `status`='2'  AND `return_dt` >= '$tdatel' ";
                                        } else if ($_GET['pg_type'] == 'closed') {

                                            $result1 = "SELECT * FROM `fin_spbgdtls` WHERE ((`status`='2' and `return_dt` < '$tdatel') or (`status`='3' or `status`='4' or `status`='5' or `status`='10'))";
                                        } else {
                                            $result1 = "SELECT * FROM `fin_spbgdtls` WHERE `status`='2'  AND `return_dt` >= '$tdatel'  ";
                                        }
                                        ?>
                                        <tbody id="result1">
                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>
                                <!-- /.table-responsive -->


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>


<script>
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
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(
                    value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });

    function handleDateSelection() {
        var startDate = document.getElementById("from_date").value;
        var endDate = document.getElementById("to_date").value;
        load_data('', 0);
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "regspbg"; //sailesh 
        var pg_type = $('#pg_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var emp_name = $('#emp_name').val();
        var spbg_no = $('#spbg_no').val();
        var account_no = $('#account_no').val();
        var state = $('#state').val();
        var dept = $('#dept').val();
        var amnt = $('#amnt').val();
        var orgnisation = $('#slctorg').val();
        //var altbsurch = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND CAST(`spbgpreprd_dt` AS DATE) >= '" + fdt + "' AND CAST(`return_dt` AS DATE) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND `spbgpreprd_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND `return_dt` = '" + tdt + "'";
        }
        if (emp_name != '') {
            query += " AND `created_by` = '" + emp_name + "'";
        }
        if (spbg_no != '') {
            query += " AND `id` ='" + spbg_no + "' ";
        }
        if (account_no != '') {
            query += " AND `spbg_tender_no`  ='" + account_no + "'";
        }
        if (state != '') {
            query += " AND `state_spbg`  ='" + state + "'";
        }
        if (dept != '') {
            query += " AND `spbg_dept`  ='" + dept + "'";
        }
        if (amnt != '') {
            query += " AND `spbg_amnt`  ='" + amnt + "'";
        }
        if (orgnisation != '') {
            query += " AND `orgnstion` ='" + orgnisation + "'";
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
            sortby = "ORDER BY `id` DESC";
        }
        if (field == 'sl_no') {
            query += " ORDER BY `id` ";
        }
        if (field == 'cpbg_no') {
            query += " ORDER BY `id` ";
        }
        if (field == 'org') {
            query += " ORDER BY `orgnstion`";
        }
        if (field == 'tndr_id') {
            query += " ORDER BY `spbg_tender_no`";
        }
        if (field == 'state_id') {
            query += "ORDER BY `state_spbg`";
        }
        if (field == 'dept_id') {
            query += " ORDER BY `spbg_dept`";
        }
        if (field == 'amnt_id') {
            query += " ORDER BY `spbg_amnt`";
        }
        if (field == 'pdate') {
            query += " ORDER BY `spbgpreprd_dt` ";
        }
        if (field == 'rdate') {
            query += " ORDER BY `return_dt`";
        }
        if (field == 'cby') {
            query += " ORDER BY `created_by`";
        }

        query += sortby;
        //alert(query);
        $.ajax({
            url: "get_register_spbg.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                pg_type: pg_type
            },
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                // alert(data);
                var formatter = new Intl.NumberFormat('en-IN', {
                    style: 'currency',
                    currency: 'INR',
                    minimumFractionDigits: 2,
                });
                var obj = jQuery.parseJSON(data);
                // alert(obj['toal']);
                //var obj = JSON.stringify(data);
                // console.log(obj['tbl']);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                $('#sumval').text(formatter.format(obj['toal']));

            }
        })
    }

    function mstrsearch() {
        var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
        var input, filter, table, tr, td, i;
        input = document.getElementById("altbsurch");
        var input_value = document.getElementById("altbsurch").value;
        filter = input.value.toLowerCase();
        if (input_value != '') {
            table = document.getElementById("pro_id");
            tr = table.getElementsByTagName("tr");

            // Loop through all table rows, and hide those who don't match the search query
            for (i = 1; i < tr.length; i++) {
                var flag = 0;
                for (j = 0; j < count; j++) {
                    td = tr[i].getElementsByTagName("td")[j];
                    if (td) {
                        var td_text = td.innerHTML;
                        if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                            //var td_text = td.innerHTML;  
                            //td.innerHTML = 'shaban';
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

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        load_data();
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

        load_data();
    });





    function downloadexcel_all() {

        var btn_id = $('#pg_type').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var emp_name = $('#emp_name').val();
        var spbg_no = $('#spbg_no').val();
        var account_no = $('#account_no').val();
        var state = $('#state').val();
        var dept = $('#dept').val();
        var amnt = $('#amnt').val();
        var orgnisation = $('#slctorg').val();

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/all_spbg_register_download_excel.php?btnid=" +
            btn_id + "&from_date=" + fdt +
            "&to_date=" + tdt + "&emp_name=" + emp_name + "&spbg_no=" + spbg_no + "&account_no=" + account_no +
            "&state=" + state + "&dept=" + dept + "&amnt=" + amnt + "&orgnisation=" + orgnisation);
        // All Activity Details Santosh
        allActivity('All Excel Data');
        // End
    }

    function downloadexcel() {

        var btn_id = $('#pg_type').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var emp_name = $('#emp_name').val();
        var spbg_no = $('#spbg_no').val();
        var account_no = $('#account_no').val();
        var state = $('#state').val();
        var dept = $('#dept').val();
        var amnt = $('#amnt').val();
        var orgnisation = $('#slctorg').val();

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/spbg_register_download_excel.php?btnid=" +
            btn_id + "&from_date=" + fdt +
            "&to_date=" + tdt + "&emp_name=" + emp_name + "&spbg_no=" + spbg_no + "&account_no=" + account_no +
            "&state=" + state + "&dept=" + dept + "&amnt=" + amnt + "&orgnisation=" + orgnisation);
        // All Activity Details Santosh
        allActivity('Excel Data');
        // End
    }
    // AJAX function to all activity details Santosh 
    var module = "Finance";
    var sub_module = "All Security Type";
    var sub_sub_module = "SPBG";
    var sub_sub_module2 = "SPBG Register";
    var module_dtls = "finance/security/spbg_register.php";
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