<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('create_prty_function.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Add Party Type : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/master/legal/css/legal.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <?php if (!(isset($_GET['create_type'])) && $_GET['create_type'] == "") {
                            $atv = 'active';
                        } else $atv = "";
                        if ((isset($_GET['create_type'])) && $_GET['create_type'] == "approve") {
                            $aatv = 'active';
                        } else $aatv = "";
                        if ((isset($_GET['create_type'])) && $_GET['create_type'] == "reject") {
                            $ratv = 'active';
                        } else $ratv = "";
                        if ((isset($_GET['create_type'])) && $_GET['create_type'] == "hold") {
                            $hatv = 'active';
                        } else $hatv = "";
                        if ((isset($_GET['create_type'])) && $_GET['create_type'] == "recheck") {
                            $reatv = 'active';
                        } else $reatv = "";
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $atv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_party/my_prty_type.php" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = myallcount($con, $sessionid, '10'); ?></span></a></li>
                                <li class="<?php echo $aatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_party/my_prty_type.php?create_type=approve" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count =  checkcreatecount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $ratv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_party/my_prty_type.php?create_type=reject" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checkcreatecount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_party/my_prty_type.php?create_type=hold" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checkcreateholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_party/my_prty_type.php?create_type=recheck" onclick="tabfunction('3')">Recheck<span class="badge"><?php echo $count = checkcreatecount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 text-center">
                            <h4 class="fw-bolder m-0 pt-1">Add Party</h4>
                            <marquee behavior="scroll" direction="left">
                                <p class="mb-0 text-danger">Add Party Listing</p>
                            </marquee>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 text-right">
                            <div class="list_icon" id="currentstatus">
                                <a onclick="downloadexcel_all(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                </a>
                                <a onclick="downloadexcel(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel">
                                    <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                                </a>
                                <a onclick="downloadpdf(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF">
                                    <i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/basic/master/legal/create_party/add_create_party.php" class="btn btn-primary btn-xs fw-bolder">Add Party</a>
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
                                                    <?php
                                                    $fetchemp = mysqli_query($con, "SELECT DISTINCT m.id, m.party_type FROM `leg_party_type` as m INNER JOIN `leg_create_party` as f ON f.prty_type = m.id");
                                                    ?>
                                                    <select name="party_type" id="party_type" class="form-control select2" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select Party Type ---</option>
                                                        <?php while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->party_type; ?>"><?php echo $fetchemprs->party_type; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select name="party_name" id="party_name" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Party Name -- </option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.party_name FROM leg_create_party as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->party_name; ?>"><?php echo $fetchemprs->party_name; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select name="rspnsble_prsn" id="rspnsble_prsn" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Responsible Person -- </option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.rspnsble_prsn FROM leg_create_party as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->rspnsble_prsn; ?>"><?php echo $fetchemprs->rspnsble_prsn; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select name="gvtId_no" id="gvtId_no" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Govt. Id No. -- </option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.gvtId_no FROM leg_create_party as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->gvtId_no; ?>"><?php echo $fetchemprs->gvtId_no; ?></option>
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
                                                <th class="text-center" id="party_type">Party Type</th>
                                                <th class="text-center" id="party_name">Party Name</th>
                                                <th class="text-center" id="rspnsble_prsn">Responsible Person</th>
                                                <th class="text-center" id="gvtId_no">Govt. Id No.</th>
                                                <th class="text-center" id="phone_no">Phone No.</th>
                                                <th class="text-center" id="prty_email_id">Email Id</th>
                                                <th class="text-center" id="fullnme">Created By</th>
                                                <th class="text-center" id="from_date">Created On</th>
                                                <th class="text-center" id="stts">Status</th>
                                                <th class="text-center" id="status_details">Status Details</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($_GET['create_type']) && $_GET['create_type'] == 'approve') {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`party_type` FROM `leg_create_party` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_party_type` z ON x.`prty_type` = z.`id` WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "'";
                                            } else if ($_GET['create_type'] == 'reject') {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`party_type` FROM `leg_create_party` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_party_type` z ON x.`prty_type` = z.`id` WHERE x.`status` = '6' AND x.`created_by`= '" . $sessionid . "'";
                                            } else if ($_GET['create_type'] == 'hold') {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`party_type`, d.`check_status`, d.`created_by`, d.`crt_prty_id` FROM `leg_create_party` as x LEFT JOIN `mstr_emp` AS y ON x.`created_by` = y.`id` LEFT JOIN `leg_party_type` z ON x.`prty_type` = z.`id` LEFT JOIN `leg_create_party_history_dtls` as d on x.id = d.`crt_prty_id` WHERE x.`status` = '4' AND d.`check_status` = '4' AND x.`created_by` = '" . $sessionid . "' ";
                                            } else if ($_GET['create_type'] == 'recheck') {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`party_type` FROM `leg_create_party` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_party_type` z ON x.`prty_type` = z.`id` WHERE x.`status` = '3' AND x.`created_by`= '" . $sessionid . "'";
                                            } else {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` as raiser, z.`party_type` FROM `leg_create_party` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_party_type` z ON x.`prty_type` = z.`id` WHERE x.`created_by`= '" . $sessionid . "' ";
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

        var pgNm = "crt_prty";
        var create_type = $('#create_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var party_type = $('#party_type').val();
        var party_name = $('#party_name').val();
        var rspnsble_prsn = $('#rspnsble_prsn').val();
        var gvtId_no = $('#gvtId_no').val();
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
        if (party_type != '') {
            query += " AND z.`party_type` ='" + party_type + "' ";
        }
        if (party_name != '') {
            query += " AND x.`party_name` ='" + party_name + "' ";
        }
        if (rspnsble_prsn != '') {
            query += " AND x.`rspnsble_prsn` ='" + rspnsble_prsn + "' ";
        }
        if (gvtId_no != '') {
            query += " AND x.`gvtId_no` ='" + gvtId_no + "' ";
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
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' OR z.`party_type` LIKE '%" + altbsurch + "%' OR x.`gvtId_no` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`party_name` LIKE '%" + altbsurch + "%' OR x.`rspnsble_prsn` LIKE '%" + altbsurch + "%' OR x.`phone_no` LIKE '%" + altbsurch + "%' OR x.`prty_email_id` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (create_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'party_type') {
            query += " ORDER BY `x`.`prty_type` ";
        }
        if (field == 'party_name') {
            query += " ORDER BY `x`.`party_name` ";
        }
        if (field == 'rspnsble_prsn') {
            query += " ORDER BY `x`.`rspnsble_prsn` ";
        }
        if (field == 'gvtId_no') {
            query += " ORDER BY `x`.`gvtId_no` ";
        }
        if (field == 'phone_no') {
            query += " ORDER BY `x`.`phone_no` ";
        }
        if (field == 'prty_email_id') {
            query += " ORDER BY `x`.`prty_email_id` ";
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
        //alert(query);
        query += sortby;
        $.ajax({
            url: "get_create_myparty_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                create_type: create_type
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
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
    var sub_sub_module2 = "Create Party";
    var module_dtls = "master/legal/create_party/my_prty_type.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    
    
    function downloadexcel() {
        var pgNm = "crt_prty";
        var create_type = $('#create_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var party_type = $('#party_type').val();
        var party_name = $('#party_name').val();
        var rspnsble_prsn = $('#rspnsble_prsn').val();
        var gvtId_no = $('#gvtId_no').val();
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
        if (party_type != '') {
            query += " AND z.`party_type` ='" + party_type + "' ";
        }
        if (party_name != '') {
            query += " AND x.`party_name` ='" + party_name + "' ";
        }
        if (rspnsble_prsn != '') {
            query += " AND x.`rspnsble_prsn` ='" + rspnsble_prsn + "' ";
        }
        if (gvtId_no != '') {
            query += " AND x.`gvtId_no` ='" + gvtId_no + "' ";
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
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' OR z.`party_type` LIKE '%" + altbsurch + "%' OR x.`gvtId_no` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`party_name` LIKE '%" + altbsurch + "%' OR x.`rspnsble_prsn` LIKE '%" + altbsurch + "%' OR x.`phone_no` LIKE '%" + altbsurch + "%' OR x.`prty_email_id` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (create_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'party_type') {
            query += " ORDER BY `x`.`prty_type` ";
        }
        if (field == 'party_name') {
            query += " ORDER BY `x`.`party_name` ";
        }
        if (field == 'rspnsble_prsn') {
            query += " ORDER BY `x`.`rspnsble_prsn` ";
        }
        if (field == 'gvtId_no') {
            query += " ORDER BY `x`.`gvtId_no` ";
        }
        if (field == 'phone_no') {
            query += " ORDER BY `x`.`phone_no` ";
        }
        if (field == 'prty_email_id') {
            query += " ORDER BY `x`.`prty_email_id` ";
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
            url: "all_party_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                create_type: create_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'party_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
        allActivity('Excel Data');
    }

    function downloadexcel_all() {
        var pgNm = "crt_prty";
        var create_type = $('#create_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var party_type = $('#party_type').val();
        var party_name = $('#party_name').val();
        var rspnsble_prsn = $('#rspnsble_prsn').val();
        var gvtId_no = $('#gvtId_no').val();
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
        if (party_type != '') {
            query += " AND z.`party_type` ='" + party_type + "' ";
        }
        if (party_name != '') {
            query += " AND x.`party_name` ='" + party_name + "' ";
        }
        if (rspnsble_prsn != '') {
            query += " AND x.`rspnsble_prsn` ='" + rspnsble_prsn + "' ";
        }
        if (gvtId_no != '') {
            query += " AND x.`gvtId_no` ='" + gvtId_no + "' ";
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
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' OR z.`party_type` LIKE '%" + altbsurch + "%' OR x.`gvtId_no` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`party_name` LIKE '%" + altbsurch + "%' OR x.`rspnsble_prsn` LIKE '%" + altbsurch + "%' OR x.`phone_no` LIKE '%" + altbsurch + "%' OR x.`prty_email_id` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (create_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'party_type') {
            query += " ORDER BY `x`.`prty_type` ";
        }
        if (field == 'party_name') {
            query += " ORDER BY `x`.`party_name` ";
        }
        if (field == 'rspnsble_prsn') {
            query += " ORDER BY `x`.`rspnsble_prsn` ";
        }
        if (field == 'gvtId_no') {
            query += " ORDER BY `x`.`gvtId_no` ";
        }
        if (field == 'phone_no') {
            query += " ORDER BY `x`.`phone_no` ";
        }
        if (field == 'prty_email_id') {
            query += " ORDER BY `x`.`prty_email_id` ";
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
            url: "all_party_Allexcel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                create_type: create_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'party_Allexcel.csv';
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
        var party_type = $('#party_type').val();
        var party_name = $('#party_name').val();
        var rspnsble_prsn = $('#rspnsble_prsn').val();
        var gvtId_no = $('#gvtId_no').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();

        var empid = empid;
        var tabvalue = '<?php echo $_GET['create_type']; ?>';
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
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/legal/create_party/my_party_type_pdf_view.php?tabid=" + tabid + "&party_type=" + party_type + "&party_name=" + party_name + "&rspnsble_prsn=" + rspnsble_prsn + "&gvtId_no=" + gvtId_no + "&fdt=" + fdt + "&tdt=" + tdt + "&fullname=" + fullname + "&status=" + status + "&empid=" + empid + "&altbsurch=" + altbsurch);
        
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