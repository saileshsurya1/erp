<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';

?>
<!-- for sticky only -->
<style type="text/css">
    #alltab .table-responsive {
        overflow-x: unset;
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
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>Register BG : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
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
                                <li class="tablinks"><a href="bg_register.php?pg_type=live" onclick="tabfunction('1')" style="border: 1px solid #28A745; background-color:<?php echo $abgc ?> ; color: <?php echo $atc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $vatv ?>">Live <span class="badge"></span></a></li>
                                <li class="tablinks"><a href="bg_register.php?pg_type=closed" onclick="tabfunction('0')" style="border: 1px solid #DC3545; background-color:<?php echo $cbgc ?> ; color: <?php echo $catc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $catv ?>">Closed <span class="badge"></span></a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="pg_type" id="pg_type" value="<?php echo $_GET['pg_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center m-1">Register BG</h4>
                            <marquee>
                                <p class="mb-0 text-danger">All Register BG Listing</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">

                            <div class="list_icon text-right" id="currentstatus">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content  p-2">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading p-0">
                                    <label>Total Amount:<font color='Red'><b><span id="sumval"></span></b></font></label>
                                    <input type="hidden" name="session_id" id="session_id" value=<?php echo $_SESSION['ERP_SESS_ID']; ?>>

                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">

                                            <div class="form-group mb-1">
                                                <select name="slctorg" id="slctorg" class="form-control select2" onChange="load_data('', 0)">
                                                    <option value="">-- Select Oraganisation --</option>
                                                    <?php
                                                    $slctqry = mysqli_query($con, "SELECT y.`organisation`,y.`id` FROM `prj_organisation` y WHERE y.status = '1'");
                                                    while ($fetchorg = mysqli_fetch_object($slctqry)) {
                                                        echo '<option value="' . $fetchorg->id . '">' . $fetchorg->organisation . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="doc_no" class="form-control select2" id="doc_no" onChange="load_data('', 0)">
                                                    <option value="">Doc No</option>
                                                    <?php $sql_doc_no = mysqli_query($con, "SELECT f.bgdoc_no FROM fin_bgdtls as f");
                                                    while ($fetch_doc_no = mysqli_fetch_object($sql_doc_no)) { ?>
                                                        <option value="<?php echo $fetch_doc_no->bgdoc_no; ?>"><?php echo $fetch_doc_no->bgdoc_no; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="amnt" class="form-control select2" id="amnt" onChange="load_data('', 0)">
                                                    <option value="">Amount</option>
                                                    <?php $fetchamnt_sql = mysqli_query($con, "SELECT DISTINCT f.bg_amnt FROM fin_bgdtls as f");
                                                    while ($fetchamnt = mysqli_fetch_object($fetchamnt_sql)) { ?>
                                                        <option value="<?php echo $fetchamnt->bg_amnt; ?>"><?php echo $fetchamnt->bg_amnt; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="doc_dt" class="form-control select2" id="doc_dt" onChange="load_data('', 0)">
                                                    <option value="">Doc Date</option>
                                                    <?php $fetch_sql_docdt = mysqli_query($con, "SELECT DISTINCT f.bgd_dt FROM fin_bgdtls as f");
                                                    while ($fetch_docdt = mysqli_fetch_object($fetch_sql_docdt)) { ?>
                                                        <option value="<?php echo $fetch_docdt->bgd_dt; ?>"><?php echo $fetch_docdt->bgd_dt; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>


                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="bank_nm" class="form-control select2" id="bank_nm" onChange="load_data('', 0)">
                                                    <option value="">BANK NAME</option>
                                                    <?php $fetchbnk_sql = mysqli_query($con, "SELECT DISTINCT f.bg_bnknm FROM fin_bgdtls as f");
                                                    while ($fetch_bnknm = mysqli_fetch_object($fetchbnk_sql)) { ?>
                                                        <option value="<?php echo $fetch_bnknm->bg_bnknm; ?>"><?php echo $fetch_bnknm->bg_bnknm; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="expry" class="form-control select2" id="expry" onChange="load_data('', 0)">
                                                    <option value="">Expiry Date</option>
                                                    <?php $fetchexpry_sql = mysqli_query($con, "SELECT DISTINCT f.bgexpr_dt FROM fin_bgdtls as f");
                                                    while ($fetchexpry = mysqli_fetch_object($fetchexpry_sql)) { ?>
                                                        <option value="<?php echo $fetchexpry->bgexpr_dt; ?>"><?php echo $fetchexpry->bgexpr_dt; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="isued" class="form-control select2" id="isued" onChange="load_data('', 0)">
                                                    <option value="">Isued To</option>
                                                    <?php $fetchissue_sql = mysqli_query($con, "SELECT DISTINCT f.isuedto FROM fin_bgdtls as f");
                                                    while ($fetchissue = mysqli_fetch_object($fetchissue_sql)) { ?>
                                                        <option value="<?php echo $fetchissue->isuedto; ?>"><?php echo $fetchissue->isuedto; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="state" class="form-control select2" id="state" onChange="load_data('', 0)">
                                                    <option value="">State</option>
                                                    <?php $fetchstate_sql = mysqli_query($con, "SELECT * FROM `prj_state` WHERE status = '1'");
                                                    while ($fetchstate = mysqli_fetch_object($fetchstate_sql)) { ?>
                                                        <option value="<?php echo $fetchstate->id; ?>"><?php echo $fetchstate->sname; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="assignby" class="form-control select2" id="emp_name" onChange="load_data('', 0)">
                                                    <option value="">Prepared By</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT m.id, m.fullname FROM mstr_emp as m WHERE m.status ='1' ");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="dept" class="form-control select2" id="dept" onChange="load_data('', 0)">
                                                    <option value="">Dept</option>
                                                    <?php $fetchdept_sql = mysqli_query($con, "SELECT DISTINCT dept_bg FROM fin_bgdtls ");
                                                    while ($fetchdept = mysqli_fetch_object($fetchdept_sql)) { ?>
                                                        <option value="<?php echo $fetchdept->dept_bg; ?>"><?php echo $fetchdept->dept_bg; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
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

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group input-group mb-1">
                                                <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12 ">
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
                                                <th id="sl_no" class="text-center">Sl No</th>
                                                <th id="organisation" class="text-center">Organisation</th>
                                                <th id="bg_date" class="text-center">BG Date</th>
                                                <th id="doc_no" class="text-center">Doc No</th>
                                                <th id="doc_dt" class="text-center">Doc Date</th>
                                                <th id="amount" class="text-center">Amount</th>
                                                <th id="banknm" class="text-center">Bank Name</th>
                                                <th id="exp" class="text-center">Expiry Date</th>
                                                <th id="issue" class="text-center">Issued</th>
                                                <th id="state" class="text-center">State</th>
                                                <th id="bg_pby" class="text-center">Prepared By</th>
                                                <th id="dept" class="text-center">Dept</th>
                                                <th id="status" class="text-center">Status</th>
                                                <th id="sl_no" class="text-center">Final Approved Date</th>
                                                <th id="sl_no" class="text-center">Final Approver Name</th>
                                                <th id="sl_no" class="text-center">Used At</th>
                                                <th class="text-center">Operations</th>

                                            </tr>
                                        </thead>
                                        <?php
                                        if ($_GET['pg_type'] == 'live') {
                                            $result1 = "SELECT x.* FROM fin_bgdtls x JOIN prj_organisation o ON x.orgnstion = o.id JOIN mstr_emp m ON x.created_by = m.id JOIN prj_state s ON x.state_bg = s.id WHERE (x.status = '1' AND x.bg_encashed != '5') AND x.bgexpr_dt > NOW()";
                                        } else if ($_GET['pg_type'] == 'closed') {
                                            $result1 = "SELECT x.* FROM fin_bgdtls x JOIN prj_organisation o ON x.orgnstion = o.id JOIN mstr_emp m ON x.created_by = m.id JOIN prj_state s ON x.state_bg = s.id WHERE (x.bg_encashed IN ('5','7','10') OR (NOW() >= x.bgexpr_dt AND x.status = '1')) ";
                                        } else {
                                            $result1 = "SELECT x.* FROM fin_bgdtls x JOIN prj_organisation o ON x.orgnstion = o.id JOIN mstr_emp m ON x.created_by = m.id JOIN prj_state s ON x.state_bg = s.id WHERE (x.status = '1' AND x.bg_encashed != '5') AND x.bgexpr_dt > NOW()";
                                        }
                                        ?>
                                        <tbody id="result1">
                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>
                                <!-- /.table-responsive -->

                                <!-- /.panel-body -->
                                <div id="rows_count"></div>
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

        var pgNm = "regdbg"; //sailesh 
        var pg_type = $('#pg_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var emp_name = $('#emp_name').val();
        var doc_no = $('#doc_no').val();
        var doc_dt = $('#doc_dt').val();
        var bank_nm = $('#bank_nm').val();
        var amnt = $('#amnt').val();
        var expry = $('#expry').val();
        var isued = $('#isued').val();
        var state = $('#state').val();
        var dept = $('#dept').val();
        var orgnisation = $('#slctorg').val();
        var altbsurch = $('#altbsurch').val();


        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.`bgpreprd_dt` AS DATE) >= '" + fdt + "' AND CAST(x.`bgexpr_dt` AS DATE) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`bgpreprd_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`bgexpr_dt` = '" + tdt + "'";
        }
        if (emp_name != '') {
            query += " AND x.`created_by` = '" + emp_name + "'";
        }
        if (doc_no != '') {
            query += " AND x.`bgdoc_no` ='" + doc_no + "' ";
        }
        if (doc_dt != '') {
            query += " AND x.`bgd_dt`  ='" + doc_dt + "'";
        }
        if (bank_nm != '') {
            query += " AND x.`bg_bnknm`  ='" + bank_nm + "'";
        }
        if (amnt != '') {
            query += " AND x.`bg_amnt`  ='" + amnt + "'";
        }
        if (expry != '') {
            query += " AND x.`bgexpr_dt`  ='" + expry + "'";
        }
        if (isued != '') {
            query += " AND x.`isuedto`  ='" + isued + "'";
        }
        if (state != '') {
            query += " AND x.`state_bg`  ='" + state + "'";
        }
        if (dept != '') {
            query += " AND x.`dept_bg`  ='" + dept + "'";
        }
        if (orgnisation != '') {
            query += " AND x.`orgnstion` ='" + orgnisation + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`bgpreprd_dt` LIKE '%" + altbsurch + "%' OR  x.`bgexpr_dt` LIKE '%" + altbsurch + "%' OR x.`bgdoc_no` LIKE '%" + altbsurch + "%' OR x.`bgd_dt` LIKE '%" + altbsurch + "%' OR x.`bg_bnknm` LIKE '%" + altbsurch + "%' OR x.`bg_amnt` LIKE '%" + altbsurch + "%' OR x.`isuedto` LIKE '%" + altbsurch + "%' OR x.`dept_bg` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR s.`sname` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%')";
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

        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'organisation') {
            query += " ORDER BY `x`.`orgnstion` ";
        }
        if (field == 'bg_date') {
            query += " ORDER BY `x`.`bgd_dt`";
        }
        if (field == 'doc_no') {
            query += " ORDER BY `x`.`bgdoc_no`";
        }
        if (field == 'doc_dt') {
            query += " ORDER BY `x`.`bgd_dt`";
        }
        if (field == 'banknm') {
            query += " ORDER BY `x`.`bg_bnknm`";
        }
        if (field == 'amount') {
            query += " ORDER BY `x`.`bg_amnt`";
        }
        if (field == 'exp') {
            query += " ORDER BY `x`.`bgexpr_dt` ";
        }
        if (field == 'bg_pby') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'state') {
            query += " ORDER BY `x`.`state_bg`";
        }
        if (field == 'issue') {
            query += " ORDER BY `x`.`isuedto`";
        }
        if (field == 'dept') {
            query += " ORDER BY `x`.`dept_bg`";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }



        query += sortby;
        // alert(query);
        $.ajax({
            url: "get_registerbg.php",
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
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var formatter = new Intl.NumberFormat('en-IN', {
                    style: 'currency',
                    currency: 'INR',
                    minimumFractionDigits: 2,
                });
                var obj = jQuery.parseJSON(data);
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
        load_data('1', '1');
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
        var doc_no = $('#doc_no').val();
        var doc_dt = $('#doc_dt').val();
        var bank_nm = $('#bank_nm').val();
        var amnt = $('#amnt').val();
        var expry = $('#expry').val();
        var isued = $('#isued').val();
        var state = $('#state').val();
        var dept = $('#dept').val();
        var orgnisation = $('#slctorg').val();
        var altbsurch = $('#altbsurch').val();

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/allregister_bg_downlaod_excel.php?btnid=" + btn_id + "&from_date=" + fdt +
            "&to_date=" + tdt + "&emp_name=" + emp_name + "&doc_no=" + doc_no + "&doc_dt=" + doc_dt + "&bank_nm=" + bank_nm + "&amnt=" + amnt + "&expry=" + expry + "&isued=" + isued + "&state=" + state + "&dept=" + dept + "&orgnisation=" + orgnisation + "&altbsurch=" + altbsurch);
        // All Activity Details Santosh
        allActivity('All Excel Data');
        // End
    }

    function downloadexcel() {

        var btn_id = $('#pg_type').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var emp_name = $('#emp_name').val();
        var doc_no = $('#doc_no').val();
        var doc_dt = $('#doc_dt').val();
        var bank_nm = $('#bank_nm').val();
        var amnt = $('#amnt').val();
        var expry = $('#expry').val();
        var isued = $('#isued').val();
        var state = $('#state').val();
        var dept = $('#dept').val();
        var orgnisation = $('#slctorg').val();
        var altbsurch = $('#altbsurch').val();

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/register_bg_downlaod_excel.php?btnid=" + btn_id + "&from_date=" + fdt +
            "&to_date=" + tdt + "&emp_name=" + emp_name + "&doc_no=" + doc_no + "&doc_dt=" + doc_dt + "&bank_nm=" + bank_nm + "&amnt=" + amnt + "&expry=" + expry + "&isued=" + isued + "&state=" + state + "&dept=" + dept + "&orgnisation=" + orgnisation + "&altbsurch=" + altbsurch);
        // All Activity Details Santosh
        allActivity('Excel Data');
        // End
    }
    // AJAX function to all activity details Santosh 
    var module = "Finance";
    var sub_module = "All Security Type";
    var sub_sub_module = "BG";
    var sub_sub_module2 = "BG Register";
    var module_dtls = "finance/security/bg_register.php";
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