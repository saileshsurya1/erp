<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';

?>

<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>Register DD : Suryam Group</title>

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
                                <li class="tablinks"><a href="dd_register.php?pg_type=live" onclick="tabfunction('1')"
                                        style="border: 1px solid #28A745; background-color:<?php echo $abgc ?> ; color: <?php echo $atc ?>;padding: 6px 15px;"
                                        class="btn btn-md <?php echo $vatv ?>">Live <span class="badge"></span></a></li>
                                <li class="tablinks"><a href="dd_register.php?pg_type=closed" onclick="tabfunction('0')"
                                        style="border: 1px solid #DC3545; background-color:<?php echo $cbgc ?> ; color: <?php echo $catc ?>;padding: 6px 15px;"
                                        class="btn btn-md <?php echo $catv ?>">Closed <span class="badge"></span></a>
                                </li>
                            </ul>
                        </div>
                        <input type="hidden" name="pg_type" id="pg_type" value="<?php echo $_GET['pg_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center m-1">Register DD</h4>
                            <marquee>
                                <p class="mb-0 text-danger">All Register DD Listing</p>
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
                                        value=<?php echo $_SESSION['ERP_SESS_ID']; ?>>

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
                                                    $slctqry = mysqli_query($con, "SELECT x.*,y.`organisation` FROM `fin_ddtls` x, `prj_organisation` y WHERE x.`orgns_dd`=y.`id`   Group By x.`orgns_dd`");
                                                    while ($fetchorg = mysqli_fetch_object($slctqry)) {
                                                        echo '<option value="' . $fetchorg->orgns_dd . '">' . $fetchorg->organisation . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                                <!-- <input type="hidden" id="select_status" name="select_status" value=""> -->
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="dd_no" class="form-control select2" id="dd_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">DD NO</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT dd_no FROM fin_ddtls");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->dd_no; ?>">
                                                            <?php echo $fetchemprs->dd_no; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="account_no" class="form-control select2" id="account_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">ACCOUNT NO</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT dd_accntno FROM fin_ddtls ");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->dd_accntno; ?>">
                                                            <?php echo $fetchemprs->dd_accntno; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="bank_nm" class="form-control select2" id="bank_nm"
                                                    onChange="load_data('', 0)">
                                                    <option value="">BANK NAME</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT dd_banknm FROM fin_ddtls");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->dd_banknm; ?>">
                                                            <?php echo $fetchemprs->dd_banknm; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="assignby" class="form-control select2" id="emp_name"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Raised By</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT d.created_by AS createBy, m.id, m.fullname FROM fin_ddtls as d INNER JOIN mstr_emp as m on d.created_by = m.id");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->id; ?>">
                                                            <?php echo $fetchemprs->fullname; ?></option>
                                                    <?php } ?>

                                                </select>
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

                                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 ">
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
                                                <th class="text-center" id="organisation">Organisation</th>
                                                <th class="text-center" id="dd_no">DD No</th>
                                                <th class="text-center" id="dd_date">DD Date</th>
                                                <th class="text-center" id="dd_exp">DD Exp Date</th>
                                                <th class="text-center" id="dd_amt">DD Amount</th>
                                                <th class="text-center" id="beneficiary">Beneficiary</th>
                                                <th class="text-center" id="payable_branch">Payable Branch</th>
                                                <th class="text-center" id="dd_banknm">Bank Name</th>
                                                <th class="text-center" id="dd_bnk">Bank Ac</th>
                                                <th class="text-center" id="dd_rby">Raised By</th>
                                                <th class="text-center" id="status">Status</th>
                                                <th id="sl_no" class="text-center">Final Approved Date</th>
                                                <th id="sl_no" class="text-center">Final Approver Name</th>
                                                <th id="sl_no" class="text-center">Used At</th>
                                                <th class="text-center"> Operations</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        $tdatel = date('Y-m-d');
                                        if ($_GET['pg_type'] == 'live') {

                                            $result1 = "SELECT `id`,`orgns_dd`,`dd_date`,`ddexpr_date`,`dd_no`,`dd_amt`,`benfry_dd`,`pbranch_dd`,`dd_accntno`,`dd_banknm`,`dd_bnkifsc`,`dd_ciforcrno`,`purpose_dd`,`dd_attch`,`created_by`,`status`,`stage_no` FROM `fin_ddtls` WHERE `status`='1'  AND `ddexpr_date` >= '$tdatel' ";
                                        } else if ($_GET['pg_type'] == 'closed') {

                                            $result1 = "SELECT `id`,`orgns_dd`,`dd_date`,`ddexpr_date`,`dd_no`,`dd_amt`,`benfry_dd`,`pbranch_dd`,`dd_accntno`,`dd_banknm`,`dd_bnkifsc`,`dd_ciforcrno`,`purpose_dd`,`dd_attch`,`created_by`,`status`,`stage_no` FROM `fin_ddtls` WHERE ((`status`='1' and `ddexpr_date` < '$tdatel') or (`status`='5' or `status`='10' or `status`='11'))";
                                        } else {
                                            $result1 = "SELECT `id`,`orgns_dd`,`dd_date`,`ddexpr_date`,`dd_no`,`dd_amt`,`benfry_dd`,`pbranch_dd`,`dd_accntno`,`dd_banknm`,`dd_bnkifsc`,`dd_ciforcrno`,`purpose_dd`,`dd_attch`,`created_by`,`status`,`stage_no` FROM `fin_ddtls` WHERE `status`='1'  AND `ddexpr_date` >= '$tdatel' ";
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

        var pgNm = "regdd"; //sailesh 
        var pg_type = $('#pg_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var emp_name = $('#emp_name').val();
        var dd_no = $('#dd_no').val();
        var account_no = $('#account_no').val();
        var bank_nm = $('#bank_nm').val();
        var orgnisation = $('#slctorg').val();
        var altbsurch = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND CAST(`dd_date` AS DATE) >= '" + fdt + "' AND CAST(`ddexpr_date` AS DATE) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND `dd_date` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND `ddexpr_date` = '" + tdt + "'";
        }
        if (emp_name != '') {
            query += " AND `created_by` = '" + emp_name + "'";
        }
        if (dd_no != '') {
            query += " AND `dd_no` ='" + dd_no + "' ";
        }
        if (account_no != '') {
            query += " AND `dd_accntno`  ='" + account_no + "'";
        }
        if (bank_nm != '') {
            query += " AND `dd_banknm`  ='" + bank_nm + "'";
        }
        if (orgnisation != '') {
            query += " AND `orgns_dd` ='" + orgnisation + "'";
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
        if (field == 'dd_date') {
            query += " ORDER BY `dd_date` ";
        }
        if (field == 'dd_no') {
            query += " ORDER BY `dd_no`";
        }
        if (field == 'dd_amt') {
            query += " ORDER BY `dd_amt`";
        }
        if (field == 'dd_bnk') {
            query += "ORDER BY `accntno`";
        }
        if (field == 'dd_banknm') {
            query += " ORDER BY `dd_banknm`";
        }
        if (field == 'dd_exp') {
            query += " ORDER BY `ddexpr_date`";
        }
        if (field == 'dd_rby') {
            query += " ORDER BY `created_by` ";
        }
        if (field == 'status') {
            query += " ORDER BY `status`";
        }
        if (field == 'organisation') {
            query += " ORDER BY `orgns_dd`";
        }
        if (field == 'beneficiary') {
            query += " ORDER BY `benfry_dd`";
        }
        if (field == 'payable_branch') {
            query += " ORDER BY `pbranch_dd`";
        }



        query += sortby;
        //alert(query);
        $.ajax({
            url: "get_registerdd.php",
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
        var dd_no = $('#dd_no').val();
        var account_no = $('#account_no').val();
        var bank_nm = $('#bank_nm').val();
        var orgnisation = $('#slctorg').val();
        var altbsurch = $('#altbsurch').val();

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/allregister_dd_downlaod_excel.php?btnid=" +
            btn_id + "&from_date=" + fdt +
            "&to_date=" + tdt + "&emp_name=" + emp_name + "&dd_no=" + dd_no + "&account_no=" + account_no +
            "&bank_nm=" + bank_nm + "&orgnisation=" + orgnisation);
        // All Activity Details Santosh
        allActivity('All Excel Data');
        // End
    }

    function downloadexcel() {

        var btn_id = $('#pg_type').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var emp_name = $('#emp_name').val();
        var dd_no = $('#dd_no').val();
        var account_no = $('#account_no').val();
        var bank_nm = $('#bank_nm').val();
        var orgnisation = $('#slctorg').val();
        var altbsurch = $('#altbsurch').val();

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/register_dd_downlaod_excel.php?btnid=" +
            btn_id + "&from_date=" + fdt +
            "&to_date=" + tdt + "&emp_name=" + emp_name + "&dd_no=" + dd_no + "&account_no=" + account_no +
            "&bank_nm=" + bank_nm + "&orgnisation=" + orgnisation);
        // All Activity Details Santosh
        allActivity('Excel Data');
        // End
    }
    // AJAX function to all activity details Santosh 
    var module = "Finance";
    var sub_module = "All Security Type";
    var sub_sub_module = "DD";
    var sub_sub_module2 = "DD Register";
    var module_dtls = "finance/security/dd_register.php";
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