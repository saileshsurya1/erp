<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';

?>

<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>Live_Register EMD : Suryam Group</title>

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
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">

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


                            <ul class="nav nav-tabs mt-2">
                                <li class="tablinks"><a href="emd_register.php?pg_type=live" onclick="tabfunction('1')" style="border: 1px solid #28A745; background-color:<?php echo $abgc ?> ; color: <?php echo $atc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $vatv ?>">Live <span class="badge"></span></a></li>
                                <li class="tablinks"><a href="emd_register.php?pg_type=closed" onclick="tabfunction('0')" style="border: 1px solid #DC3545; background-color:<?php echo $cbgc ?> ; color: <?php echo $catc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $catv ?>">Closed <span class="badge"></span></a>
                                </li>
                            </ul>
                        </div>
                        <input type="hidden" name="pg_type" id="pg_type" value="<?php echo $_GET['pg_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Register EMD</h4>
                            <marquee>
                                <p class="mb-0 text-danger">All Register EMD Listing</p>
                            </marquee>
                            <div class="col-lg-12 col-md-12 col-sm-12 mb-2">
                                <?php
                                if (isset($_GET['msg'])) {
                                    $msg = $_GET['msg'];
                                    echo "<center><i style=color:#33D15B;><strong>" . $msg . "</strong></i></center>";
                                }
                                if (isset($_GET['existmsg'])) {
                                    $existmsg = $_GET['existmsg'];
                                    echo "<center><i style=color:Red;font-weight:bold><strong>" . $existmsg . "</strong></i></center>";
                                }
                                ?>
                            </div>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">

                                    <label>Total Amount:<font color='Red'><b><span id="sumval"></span></b></font>
                                    </label>
                                    <input type="hidden" name="session_id" id="session_id" value=<?php echo $_SESSION[ERP_SESS_ID]; ?>>



                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="slctorg">Oraganisation:</label>
                                                <select name="slctorg" id="slctorg" class="form-control select2"
                                                    onChange="load_data('', 0)">
                                                    <option value="">-- Select Oraganisation --</option>
                                                    <?php
                                                    $slctqry = mysqli_query($con, "SELECT x.*,y.`organisation` FROM `fin_emddtls` x, `prj_organisation` y WHERE x.`orgnstion`=y.`id`  Group By x.`orgnstion`");
                                                    while ($fetchorg = mysqli_fetch_object($slctqry)) {
                                                        echo '<option value="' . $fetchorg->orgnstion . '">' . $fetchorg->organisation . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="to_date">Date:</label>
                                                <input type="date" name="to_date" id="to_date" class="form-control"
                                                    placeholder="To Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="fd_no">Tender No:</label>
                                                <select name="emd_tender_no" class="form-control select2" id="emd_tender_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Tender NO</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.emd_tender_no FROM fin_emddtls as f");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->emd_tender_no; ?>">
                                                            <?php echo $fetchemprs->emd_tender_no; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="fd_no">State:</label>
                                                <select name="state_emd" class="form-control select2" id="state_emd"
                                                    onChange="load_data('', 0)">
                                                    <option value="">State</option>
                                                    <?php
                                                    $fetchemp = mysqli_query($con, "SELECT x.*,y.`sname` FROM `fin_emddtls` x, `prj_state` y WHERE x.`state_emd`=y.`id`  Group By x.`state_emd`");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->state_emd; ?>">
                                                            <?php echo $fetchemprs->sname; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="bank_nm">Department:</label>
                                                <select name="dept_emd" class="form-control select2" id="dept_emd"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Department</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT x.*,y.`department` FROM `fin_emddtls` x, `tend_department` y WHERE x.`dept_emd`=y.`id`  Group By x.`dept_emd`");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->dept_emd; ?>">
                                                            <?php echo $fetchemprs->department; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="emp_name">Prepared By:</label>
                                                <select name="assignby" class="form-control select2" id="assignby"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Prepared By</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.created_by AS createBy, m.id, m.fullname FROM fin_emddtls as f INNER JOIN mstr_emp as m on f.created_by = m.id");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->id; ?>">
                                                            <?php echo $fetchemprs->fullname; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <label for="pname">Search </label>
                                            <div class="form-group input-group ">
                                                <input type="text" name="altbsurch" id="altbsurch" class="form-control"
                                                    placeholder="Search " onkeyup="load_data('', 0)">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                        onClick="load_data('', 0)"><i
                                                            class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="num_rows  mt-2 mb-1">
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
                                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2 mb-2">
                                            <div class="text-center">
                                                <a class="btn btn-bitbucket" onClick="window.location.reload();"><i
                                                        class="fa-duotone fa-arrows-rotate"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                            <div class="mr-3">
                                                <span class="table_filtericon mb-1"
                                                    style="width: fit-content; margin-left: auto; display: block;"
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

                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-responsive w-100" id='pro_id'>
                                        <thead>
                                            <tr class="bg-info">
                                                <th id="sl_no" class="text-center">#</th>
                                                <th id="orgnstion" class="text-center">Organisation</th>
                                                <th id="emdpreprd_dt" class="text-center"> Date</th>
                                                <th id="emd_amnt" class="text-center">Amount</th>
                                                <th id="emd_tender_no" class="text-center">Tender No</th>
                                                <th id="state_emd" class="text-center">State</th>
                                                <th id="created_by" class="text-center">Prepared By</th>
                                                <th id="dept_emd" class="text-center">Dept.</th>
                                                <th id="status" class="text-center">Status</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        if (isset($_GET['pg_type'])) {
                                            if ($_GET['pg_type'] == 'live') {
                                                $result = "SELECT * FROM `fin_emddtls` WHERE `status`='2'  ";
                                            } else if ($_GET['pg_type'] == 'closed') {
                                                $result = "SELECT * FROM `fin_emddtls` WHERE (`status`='4' or `status`='5' or `status`='3' or `status`='10')  ";
                                            }
                                        } else {
                                            $result =  "SELECT * FROM `fin_emddtls` WHERE `status`='2' ";
                                        }
                                        ?>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-heading -->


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

        var pgNm = "regdfd";
        var pg_type = $('#pg_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result; ?>";
        // Search panel section..............
        var prepby = $('#assignby').val();
        var dept = $('#dept_emd').val();
        var state = $('#state_emd').val();
        var tender_no = $('#emd_tender_no').val();
        var date = $('#to_date').val();
        var orgnisation = $('#slctorg').val();
        var altbsurch = $('#altbsurch').val();

        if (prepby != '') {
            query += " AND `created_by` = '" + prepby + "'";
        }
        if (dept != '') {
            query += " AND `dept_emd` = '" + dept + "'";
        }
        if (state != '') {
            query += " AND `state_emd` ='" + state + "' ";
        }
        if (tender_no != '') {
            query += " AND `emd_tender_no`  ='" + tender_no + "'";
        }
        if (date != '') {
            query += " AND `emdpreprd_dt`  ='" + date + "'";
        }
        if (orgnisation != '') {
            query += " AND `orgnstion` ='" + orgnisation + "'";
        }
        if (altbsurch != '') {
            query += " AND (`orgnstion` LIKE '%" + altbsurch + "%' OR  `emdpreprd_dt` LIKE '%" + altbsurch +
                "%' OR `emd_tender_no` LIKE '%" + altbsurch + "%' OR `state_emd` LIKE '%" + altbsurch +
                "%' OR `dept_emd` LIKE '%" + altbsurch + "%' OR `created_by` LIKE '%" + altbsurch +
                "%' )";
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
        if (field == 'emdpreprd_dt') {
            query += " ORDER BY `emdpreprd_dt` ";
        }
        if (field == 'orgnstion') {
            query += " ORDER BY `orgnstion`";
        }
        if (field == 'emd_tender_no') {
            query += " ORDER BY `emd_tender_no`";
        }
        if (field == 'state_emd') {
            query += "ORDER BY `state_emd`";
        }
        if (field == 'dept_emd') {
            query += " ORDER BY `dept_emd`";
        }
        if (field == 'created_by') {
            query += " ORDER BY `created_by`";
        }
        if (field == 'status') {
            query += " ORDER BY `status`";
        }

        query += sortby;

        $.ajax({
            url: "get_registeremd.php",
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

    $(document).ready(function() {
        load_data();
    });




    function downloadexcel_all() {
        var btn_id = $('#pg_type').val();
        var prepby = $('#assignby').val();
        var dept = $('#dept_emd').val();
        var state = $('#state_emd').val();
        var tender_no = $('#emd_tender_no').val();
        var date = $('#to_date').val();
        var orgnisation = $('#slctorg').val();
        var altbsurch = $('#altbsurch').val();

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/allregister_emd_downlaod_excel.php?btnid=" + btn_id + "&prepby=" + prepby + "&dept=" + dept + "&state=" + state + "&tender_no=" + tender_no + "&date=" + date + "&orgnisation=" + orgnisation + "&altbsurch=" + altbsurch);
        // All Activity Details Santosh
        allActivity('All Excel Data');
        // End
    }

    function downloadexcel() {
        var btn_id = $('#pg_type').val();
        var prepby = $('#assignby').val();
        var dept = $('#dept_emd').val();
        var state = $('#state_emd').val();
        var tender_no = $('#emd_tender_no').val();
        var date = $('#to_date').val();
        var orgnisation = $('#slctorg').val();
        var altbsurch = $('#altbsurch').val();

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/register_emd_downlaod_excel.php?btnid=" + btn_id + "&prepby=" + prepby + "&dept=" + dept + "&state=" + state + "&tender_no=" + tender_no + "&date=" + date + "&orgnisation=" + orgnisation + "&altbsurch=" + altbsurch);
        // All Activity Details Santosh
        allActivity('Excel Data');
        // End
    }
    // AJAX function to all activity details Santosh 
    var module = "Finance";
    var sub_module = "All Security Type";
    var sub_sub_module = "EMD";
    var sub_sub_module2 = "EMD Register";
    var module_dtls = "finance/security/emd_register.php";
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