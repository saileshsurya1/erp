<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('create_court_function.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>All Courts : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/master/legal/css/legal.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <?php if (!(isset($_GET['court_type'])) && $_GET['court_type'] == "") {
                            $atv = 'active';
                        } else $atv = "";
                        if ((isset($_GET['court_type'])) && $_GET['court_type'] == "approve") {
                            $aatv = 'active';
                        } else $aatv = "";
                        if ((isset($_GET['court_type'])) && $_GET['court_type'] == "pending") {
                            $patv = 'active';
                        } else $patv = "";
                        if ((isset($_GET['court_type'])) && $_GET['court_type'] == "reject") {
                            $ratv = 'active';
                        } else $ratv = "";
                        if ((isset($_GET['court_type'])) && $_GET['court_type'] == "hold") {
                            $hatv = 'active';
                        } else $hatv = "";
                        if ((isset($_GET['court_type'])) && $_GET['court_type'] == "recheck") {
                            $reatv = 'active';
                        } else $reatv = "";
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $atv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_court/all_court_type.php" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = allcount($con, $sessionid, '10'); ?></span></a></li>
                                <li class="<?php echo $aatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_court/all_court_type.php?court_type=approve" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count =  checkcreatecountAll($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $ratv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_court/all_court_type.php?court_type=reject" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checkcreatecountAll($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_court/all_court_type.php?court_type=hold" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checkcreateholdcountAll($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_court/all_court_type.php?court_type=recheck" onclick="tabfunction('3')">Recheck<span class="badge"><?php echo $count = checkcreatecountAll($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 text-center">
                            <h4 class="fw-bolder m-0 pt-1">All Courts</h4>
                            <marquee behavior="scroll" direction="left">
                                <p class="mb-0 text-danger">All Court Listing</p>
                            </marquee>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 text-right">
                            <div class="list_icon" id="currentstatus">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadpdf(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <input type="hidden" id="currentstatus" value="">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="crt_type" id="crt_type" class="form-control select2" onChange="load_data(this.value, 0)">
                                                        <option class="w3-opacity" value="">--- Select Court Type ---</option>
                                                        <?php
                                                        $fetchemp = mysqli_query($con, "SELECT DISTINCT m.id, m.court_type FROM `leg_court_type` as m INNER JOIN `leg_create_court` as f ON f.crt_court_type = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->court_type; ?>"><?php echo $fetchemprs->court_type; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select name="court_name" id="court_name" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Court Name -- </option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.court_name FROM leg_create_court as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->court_name; ?>"><?php echo $fetchemprs->court_name; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select name="state" id="state" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select State Name -- </option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.`state` AS snme, a.`id`, a.`sname` FROM `leg_create_court` as f INNER JOIN `prj_state` as a on f.`state` = a.`id`");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->sname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select name="district" id="district" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select District Name -- </option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.`district` AS dstrct, b.`id`, b.`distname` FROM `leg_create_court` as f INNER JOIN `prj_district` as b on f.`district` = b.`id`");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->distname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="fullname" id="fullname" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value=""> --- Select Created By --- </option>
                                                    <?php echo getallEmployeeselectOption($con); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- From Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <!-- To Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select name="status" class="form-control select2" id="status" onChange="load_data('', 0)">
                                                        <option value="">Status</option>
                                                        <option value="1">Approved</option>
                                                        <option value="2">Pending</option>
                                                        <option value="3">Recheck</option>
                                                        <option value="4">Hold</option>
                                                        <option value="6">Reject</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group input-group ">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control" name="state" id="maxRows" onChange="load_data('', 0)">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="200">200</option>
                                                        <option value="10000">All</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-2 col-sm-2 col-xs-6">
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
                                </div>
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center" id="sl_no">Sl No.</th>
                                                <th class="text-center" id="crt_type">Court Type</th>
                                                <th class="text-center" id="court_name">Court Name</th>
                                                <th class="text-center" id="state">State</th>
                                                <th class="text-center" id="district">District</th>
                                                <th class="text-center" id="phone_no">Phone No.</th>
                                                <th class="text-center" id="email_id">Email Id</th>
                                                <th class="text-center" id="fullnme">Created By</th>
                                                <th class="text-center" id="from_date">Created On</th>
                                                <th class="text-center" id="stts">Status</th>
                                                <th class="text-center" id="status_details">Status Details</th>
                                                <?php
                                                // ADDED: approver delay dynamic headers (Status Details ke baad, Operations se pehle)
                                                echo getApprover_delay_dynamic_th($con, "leg_create_court_history_dtls", "stage_no");
                                                ?>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($_GET['court_type']) && $_GET['court_type'] == 'approve') {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`court_type`, a.`sname`, b.`distname` FROM `leg_create_court` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_court_type` z ON x.`crt_court_type` = z.`id` INNER JOIN `prj_state` a ON x.`state` = a.`id` INNER JOIN `prj_district` b ON x.`district` = b.`id` WHERE x.`status` = '1'";
                                            } else if ($_GET['court_type'] == 'reject') {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`court_type`, a.`sname`, b.`distname` FROM `leg_create_court` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_court_type` z ON x.`crt_court_type` = z.`id` INNER JOIN `prj_state` a ON x.`state` = a.`id` INNER JOIN `prj_district` b ON x.`district` = b.`id` WHERE x.`status` = '6'";
                                            } else if ($_GET['court_type'] == 'hold') {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`court_type`, a.`sname`, b.`distname`, d.`check_status`,d.`created_by`, d.`crt_court_id` FROM `leg_create_court` as x LEFT JOIN `mstr_emp` AS y ON x.`created_by` = y.`id` LEFT JOIN `leg_court_type` z ON x.`crt_court_type` = z.`id` LEFT JOIN `leg_create_court_history_dtls` as d on x.id = d.`crt_court_id` INNER JOIN `prj_state` a ON x.`state` = a.`id` INNER JOIN `prj_district` b ON x.`district` = b.`id` WHERE x.`status` = '4' AND d.`check_status` = '4' ";
                                            } else if ($_GET['court_type'] == 'recheck') {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`court_type`, a.`sname`, b.`distname` FROM `leg_create_court` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_court_type` z ON x.`crt_court_type` = z.`id` INNER JOIN `prj_state` a ON x.`state` = a.`id` INNER JOIN `prj_district` b ON x.`district` = b.`id` WHERE x.`status` = '3'";
                                            } else {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`court_type`, a.`sname`, b.`distname` FROM `leg_create_court` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_court_type` z ON x.`crt_court_type` = z.`id` INNER JOIN `prj_state` a ON x.`state` = a.`id` INNER JOIN `prj_district` b ON x.`district` = b.`id` WHERE 1=1";
                                            }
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
<?php require_once('../../../new_footer.php'); ?>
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
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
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

        var pgNm = "crt_court";
        var court_type = $('#court_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var crt_type = $('#crt_type').val();
        var court_name = $('#court_name').val();
        var state = $('#state').val();
        var district = $('#district').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (crt_type != '') {
            query += " AND z.`court_type` ='" + crt_type + "' ";
        }
        if (court_name != '') {
            query += " AND x.`court_name` ='" + court_name + "' ";
        }
        if (state != '') {
            query += " AND x.`state` ='" + state + "' ";
        }
        if (district != '') {
            query += " AND x.`district` ='" + district + "' ";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.status = '0' OR x.status = '2')";
            } else {
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' OR z.`court_type` LIKE '%" + altbsurch + "%' OR b.`distname` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`court_name` LIKE '%" + altbsurch + "%' OR a.`sname` LIKE '%" + altbsurch + "%' OR x.`phone_no` LIKE '%" + altbsurch + "%' OR x.`email_id` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (court_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'crt_type') {
            query += " ORDER BY `z`.`court_type` ";
        }
        if (field == 'court_name') {
            query += " ORDER BY `x`.`court_name` ";
        }
        if (field == 'state') {
            query += " ORDER BY `a`.`sname` ";
        }
        if (field == 'district') {
            query += " ORDER BY `b`.`distname` ";
        }
        if (field == 'phone_no') {
            query += " ORDER BY `x`.`phone_no` ";
        }
        if (field == 'email_id') {
            query += " ORDER BY `x`.`email_id` ";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'from_date') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'stts') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "get_create_court_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                court_type: court_type
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                //alert(data);
                var obj = jQuery.parseJSON(data);
                $('tbody').html(obj['tbl']);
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
</script>
<script>

    var module = "Master";
    var sub_module = "General";
    var sub_sub_module = "Legal";
    var sub_sub_module2 = "Create Court";
    var module_dtls = "master/legal/create_court/all_court_type.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    
    
    function downloadexcel() {
        var pgNm = "crt_court";
        var court_type = $('#court_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var crt_type = $('#crt_type').val();
        var court_name = $('#court_name').val();
        var state = $('#state').val();
        var district = $('#district').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (crt_type != '') {
            query += " AND z.`court_type` ='" + crt_type + "' ";
        }
        if (court_name != '') {
            query += " AND x.`court_name` ='" + court_name + "' ";
        }
        if (state != '') {
            query += " AND x.`state` ='" + state + "' ";
        }
        if (district != '') {
            query += " AND x.`district` ='" + district + "' ";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.status = '0' OR x.status = '2')";
            } else {
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' OR z.`court_type` LIKE '%" + altbsurch + "%' OR b.`distname` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`court_name` LIKE '%" + altbsurch + "%' OR a.`sname` LIKE '%" + altbsurch + "%' OR x.`phone_no` LIKE '%" + altbsurch + "%' OR x.`email_id` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (court_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else if (court_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'crt_type') {
            query += " ORDER BY `z`.`court_type` ";
        }
        if (field == 'court_name') {
            query += " ORDER BY `x`.`court_name` ";
        }
        if (field == 'state') {
            query += " ORDER BY `a`.`sname` ";
        }
        if (field == 'district') {
            query += " ORDER BY `b`.`distname` ";
        }
        if (field == 'phone_no') {
            query += " ORDER BY `x`.`phone_no` ";
        }
        if (field == 'email_id') {
            query += " ORDER BY `x`.`email_id` ";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'from_date') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'stts') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "all_court_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                court_type: court_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'court_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
        allActivity('Excel Data');
    }

    function downloadexcel_all() {
        var pgNm = "crt_court";
        var court_type = $('#court_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var crt_type = $('#crt_type').val();
        var court_name = $('#court_name').val();
        var state = $('#state').val();
        var district = $('#district').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (crt_type != '') {
            query += " AND z.`court_type` ='" + crt_type + "' ";
        }
        if (court_name != '') {
            query += " AND x.`court_name` ='" + court_name + "' ";
        }
        if (state != '') {
            query += " AND x.`state` ='" + state + "' ";
        }
        if (district != '') {
            query += " AND x.`district` ='" + district + "' ";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.status = '0' OR x.status = '2')";
            } else {
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' OR z.`court_type` LIKE '%" + altbsurch + "%' OR b.`distname` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`court_name` LIKE '%" + altbsurch + "%' OR a.`sname` LIKE '%" + altbsurch + "%' OR x.`phone_no` LIKE '%" + altbsurch + "%' OR x.`email_id` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (court_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else if (court_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'crt_type') {
            query += " ORDER BY `z`.`court_type` ";
        }
        if (field == 'court_name') {
            query += " ORDER BY `x`.`court_name` ";
        }
        if (field == 'state') {
            query += " ORDER BY `a`.`sname` ";
        }
        if (field == 'district') {
            query += " ORDER BY `b`.`distname` ";
        }
        if (field == 'phone_no') {
            query += " ORDER BY `x`.`phone_no` ";
        }
        if (field == 'email_id') {
            query += " ORDER BY `x`.`email_id` ";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'from_date') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'stts') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "all_court_Allexcel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                court_type: court_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'court_Allexcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
        
        allActivity('Excel All Data');
    }

    function downloadpdf(empid) {
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var crt_type = $('#crt_type').val();
        var court_name = $('#court_name').val();
        var state = $('#state').val();
        var district = $('#district').val();
        var email_id = $('#email_id').val();
        var phone_no = $('#phone_no').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var empid = empid;
        var tabid;
        var tabvalue = '<?php echo $_GET['court_type']; ?>';
        if (tabvalue == 'approve') {
            var tabid = 1;
        } else if (tabvalue == 'pending') {
            var tabid = 0;
        } else if (tabvalue == 'reject') {
            var tabid = 6;
        } else if (tabvalue == 'hold') {
            var tabid = 4;
        } else if (tabvalue == 'recheck') {
            var tabid = 3;
        } else {
            var tabid = 10;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/legal/create_court/all_court__type_pdf_view.php?tabid=" + tabid + "&crt_type=" + crt_type + "&court_name=" + court_name + "&state=" + state + "&district=" + district + "&email_id=" + email_id + "&phone_no=" + phone_no + "&fdt=" + fdt + "&tdt=" + tdt + "&fullname=" + fullname + "&status=" + status + "&empid=" + empid + "&altbsurch=" + altbsurch
        
        
        allActivity('PDF Data');
    }
    
    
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
            success: function (response) {
                console.log('All Activity:', response);
            },
            error: function (xhr, status, error) {
                console.error('Error in All Activity AJAX request:', error);
            }
        });
    }
</script>