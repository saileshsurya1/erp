<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('create_witnss_function.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Add Witness : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/master/legal/css/legal.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <?php if (!(isset($_GET['wtness_type'])) && $_GET['wtness_type'] == "") {
                            $atv = 'active';
                        } else $atv = "";
                        if ((isset($_GET['wtness_type'])) && $_GET['wtness_type'] == "approve") {
                            $aatv = 'active';
                        } else $aatv = "";
                        if ((isset($_GET['wtness_type'])) && $_GET['wtness_type'] == "pending") {
                            $patv = 'active';
                        } else $patv = "";
                        if ((isset($_GET['wtness_type'])) && $_GET['wtness_type'] == "reject") {
                            $ratv = 'active';
                        } else $ratv = "";
                        if ((isset($_GET['wtness_type'])) && $_GET['wtness_type'] == "hold") {
                            $hatv = 'active';
                        } else $hatv = "";
                        if ((isset($_GET['wtness_type'])) && $_GET['wtness_type'] == "recheck") {
                            $reatv = 'active';
                        } else $reatv = "";
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $atv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_witness/my_wtnss_lists.php" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = myallcount($con, $sessionid, '10'); ?></span></a></li>
                                <li class="<?php echo $aatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_witness/my_wtnss_lists.php?wtness_type=approve" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count =  checkcreatecount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $ratv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_witness/my_wtnss_lists.php?wtness_type=reject" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checkcreatecount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_witness/my_wtnss_lists.php?wtness_type=hold" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checkcreateholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/legal/create_witness/my_wtnss_lists.php?wtness_type=recheck" onclick="tabfunction('3')">Recheck<span class="badge"><?php echo $count = checkcreatecount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 text-center">
                            <h4 class="fw-bolder m-0 pt-1">Add Witness</h4>
                            <marquee behavior="scroll" direction="left">
                                <p class="mb-0 text-danger">Add Witness Listing</p>
                            </marquee>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 text-right">
                            <div class="list_icon" id="currentstatus">
                                <a onclick="downloadexcel_all(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadpdf(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/master/legal/create_witness/add_witness.php" class="btn btn-primary btn-xs fw-bolder">Add Witness</a>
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
                                                    <select name="cs_no" id="cs_no" class="form-control select2" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select Case No ---</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.cs_no AS csno, m.id, m.case_no FROM leg_crt_witness as f INNER JOIN leg_create_case_dtl as m on f.cs_no = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->case_no; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="cs_id" id="cs_id" class="form-control select2" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select Case Id ---</option>
                                                        <?php
                                                        $fetchemp = mysqli_query($con, "SELECT DISTINCT f.cs_no AS csno, m.id, m.case_id FROM leg_crt_witness as f INNER JOIN leg_create_case_dtl as m on f.cs_no = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->case_id; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="cs_tp" id="cs_tp" class="form-control select2" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select Case Type ---</option>
                                                        <?php
                                                        $query = "SELECT DISTINCT n.id, n.case_type 
                                                                  FROM leg_case_type AS n 
                                                                  INNER JOIN leg_create_case_dtl AS m ON m.case_typ_id = n.id";
                                                        
                                                        $fetchemp = mysqli_query($con, $query);
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                        ?>
                                                            <option value="<?php echo htmlspecialchars($fetchemprs->id); ?>">
                                                                <?php echo htmlspecialchars($fetchemprs->case_type); ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="cs_state" id="cs_state" class="form-control select2" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select State ---</option>
                                                        <?php
                                                        echo $query = "SELECT DISTINCT s.id, s.sname FROM leg_crt_witness as x LEFT JOIN leg_create_case_dtl AS m ON x.`cs_no` = m.`id` LEFT JOIN prj_state AS s ON m.state_id = s.id";
                                                        $fetchemp = mysqli_query($con, $query);
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                        ?>
                                                            <option value="<?php echo htmlspecialchars($fetchemprs->id); ?>">
                                                                <?php echo htmlspecialchars($fetchemprs->sname); ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select name="cs_court" id="cs_court" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Court --</option>
                                                        <?php
                                                        $fetchemp = mysqli_query($con, "SELECT DISTINCT m.court_id AS crtid, d.court_name FROM leg_crt_witness AS f INNER JOIN leg_create_case_dtl AS m ON f.cs_no = m.id INNER JOIN leg_create_court AS d ON m.court_id = d.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->crtid; ?>"><?php echo $fetchemprs->court_name; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select name="prty_nm" id="prty_nm" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Party Name --</option>
                                                        <?php
                                                        $fetchemp = mysqli_query($con, "SELECT DISTINCT e.id, e.`party_name` FROM leg_crt_witness AS f LEFT JOIN `leg_create_party` e ON f.`party_nm` = e.`id`");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->party_name; ?></option>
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
                                                    <select class="form-control" name="maxRows" id="maxRows" onChange="load_data('', 0)">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="200">200</option>
                                                        <option value="10000">All</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 col-md-2 col-sm-2 col-xs-6">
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
                                                <th class="text-center" id="cs_no">Case Number</th>
                                                <th class="text-center" id="cs_id">Case Id</th>
                                                <th class="text-center" id="cs_type">Case Type</th>
                                                <th class="text-center" id="state">State</th>
                                                <th class="text-center" id="court">Court</th>
                                                <th class="text-center" id="party_name">Party Name</th>
                                                <th class="text-center" id="regd_dt">Registration Date</th>
                                                <th class="text-center" id="fullnme">Created By</th>
                                                <th class="text-center" id="from_date">Created On</th>
                                                <th class="text-center" id="stts">Status</th>
                                                <th class="text-center" id="status_details">Status Details</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($_GET['wtness_type']) && $_GET['wtness_type'] == 'approve') {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` AS raiser, a.`id` as csid, a.`case_no`, a.`case_id`, a.`case_typ_id`, a.`state_id`, a.`court_id`, a.`regd_date`, b.`id` as stid, b.`sname`, c.`id` as cstpid, c.`case_type`, d.`id` as crtid, d.`court_name`, e.`id` as prtyid, e.`party_name` FROM `leg_crt_witness` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_create_case_dtl` a ON x.`cs_no` = a.`id` LEFT JOIN `prj_state` b ON a.`state_id` = b.`id` LEFT JOIN `leg_case_type` c ON a.`case_typ_id` = c.`id` LEFT JOIN `leg_create_court` d ON a.`court_id` = d.`id` LEFT JOIN `leg_create_party` e ON x.`party_nm` = e.`id` WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "'";
                                            } else if ($_GET['wtness_type'] == 'reject') {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` AS raiser, a.`id` as csid, a.`case_no`, a.`case_id`, a.`case_typ_id`, a.`state_id`, a.`court_id`, a.`regd_date`, b.`id` as stid, b.`sname`, c.`id` as cstpid, c.`case_type`, d.`id` as crtid, d.`court_name`, e.`id` as prtyid, e.`party_name` FROM `leg_crt_witness` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_create_case_dtl` a ON x.`cs_no` = a.`id` LEFT JOIN `prj_state` b ON a.`state_id` = b.`id` LEFT JOIN `leg_case_type` c ON a.`case_typ_id` = c.`id` LEFT JOIN `leg_create_court` d ON a.`court_id` = d.`id` LEFT JOIN `leg_create_party` e ON x.`party_nm` = e.`id` WHERE x.`status` = '6' AND x.`created_by`= '" . $sessionid . "'";
                                            } else if ($_GET['wtness_type'] == 'hold') {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` AS raiser, a.`id` as csid, a.`case_no`, a.`case_id`, a.`case_typ_id`, a.`state_id`, a.`court_id`, a.`regd_date`, b.`id` as stid, b.`sname`, c.`id` as cstpid, c.`case_type`, d.`id` as crtid, d.`court_name`, e.`id` as prtyid, e.`party_name`, g.`crt_wtnss_id`, g.`check_status` FROM `leg_crt_witness` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_create_case_dtl` a ON x.`cs_no` = a.`id` LEFT JOIN `prj_state` b ON a.`state_id` = b.`id` LEFT JOIN `leg_case_type` c ON a.`case_typ_id` = c.`id` LEFT JOIN `leg_create_court` d ON a.`court_id` = d.`id` LEFT JOIN `leg_create_party` e ON x.`party_nm` = e.`id` LEFT JOIN `leg_crt_wtnss_history_dtls` as g on x.`id` = g.`crt_wtnss_id` WHERE x.`status` = '4' AND g.`check_status` = '4' AND x.`created_by` = '" . $sessionid . "' ";
                                            } else if ($_GET['wtness_type'] == 'recheck') {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` AS raiser, a.`id` as csid, a.`case_no`, a.`case_id`, a.`case_typ_id`, a.`state_id`, a.`court_id`, a.`regd_date`, b.`id` as stid, b.`sname`, c.`id` as cstpid, c.`case_type`, d.`id` as crtid, d.`court_name`, e.`id` as prtyid, e.`party_name` FROM `leg_crt_witness` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_create_case_dtl` a ON x.`cs_no` = a.`id` LEFT JOIN `prj_state` b ON a.`state_id` = b.`id` LEFT JOIN `leg_case_type` c ON a.`case_typ_id` = c.`id` LEFT JOIN `leg_create_court` d ON a.`court_id` = d.`id` LEFT JOIN `leg_create_party` e ON x.`party_nm` = e.`id` WHERE x.`status` = '3' AND x.`created_by`= '" . $sessionid . "'";
                                            } else {
                                                $result1 = "SELECT DISTINCT x.*, y.`fullname` AS raiser, a.`id` as csid, a.`case_no`, a.`case_id`, a.`case_typ_id`, a.`state_id`, a.`court_id`, a.`regd_date`, b.`id` as stid, b.`sname`, c.`id` as cstpid, c.`case_type`, d.`id` as crtid, d.`court_name`, e.`id` as prtyid, e.`party_name` FROM `leg_crt_witness` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_create_case_dtl` a ON x.`cs_no` = a.`id` LEFT JOIN `prj_state` b ON a.`state_id` = b.`id` LEFT JOIN `leg_case_type` c ON a.`case_typ_id` = c.`id` LEFT JOIN `leg_create_court` d ON a.`court_id` = d.`id` LEFT JOIN `leg_create_party` e ON x.`party_nm` = e.`id` WHERE x.`created_by` = '" . $sessionid . "' ";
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

        var pgNm = "crt_wtnss";
        var wtness_type = $('#wtness_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cs_no = $('#cs_no').val();
        var cs_id = $('#cs_id').val();
        var cs_tp = $('#cs_tp').val();
        var cs_state = $('#cs_state').val();
        var prty_nm = $('#prty_nm').val();
        var cs_court = $('#cs_court').val();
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
        if (cs_no != '') {
            query += " AND x.`cs_no` ='" + cs_no + "' ";
        }
        if (cs_id != '') {
            query += " AND x.`cs_no` ='" + cs_id + "' ";
        }
        if (cs_court != '') {
            query += " AND d.`id` ='" + cs_court + "' ";
        }
        if (cs_tp != '') {
            query += " AND a.`case_typ_id` ='" + cs_tp + "' ";
        }
        if (cs_state != '') {
            query += " AND a.`state_id` ='" + cs_state + "' ";
        }
        if (prty_nm != '') {
            query += " AND x.`party_nm` ='" + prty_nm + "' ";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.`status` = '0' OR x.`status` = '2')";
            } else {
                query += " AND x.`status` = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' OR a.`case_no` LIKE '%" + altbsurch + "%' OR a.`case_id` LIKE '%" + altbsurch + "%' OR a.`case_typ_id` LIKE '%" + altbsurch + "%' OR a.`state_id` LIKE '%" + altbsurch + "%' OR a.`court_id` LIKE '%" + altbsurch + "%' OR DATE_FORMAT(a.`regd_date`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR b.`sname` LIKE '%" + altbsurch + "%' OR c.`case_type` LIKE '%" + altbsurch + "%' OR d.`court_name` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR e.`party_name` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (wtness_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else if (wtness_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'cs_no') {
            query += " ORDER BY `a`.`case_no` ";
        }
        if (field == 'cs_id') {
            query += " ORDER BY `a`.`case_id` ";
        }
        if (field == 'cs_type') {
            query += " ORDER BY `c`.`case_type` ";
        }
        if (field == 'state') {
            query += " ORDER BY b.`sname` ";
        }
        if (field == 'court') {
            query += " ORDER BY `d`.`court_name` ";
        }
        if (field == 'party_name') {
            query += " ORDER BY `e`.`party_name` ";
        }
        if (field == 'regd_dt') {
            query += " ORDER BY `a`.`regd_date` ";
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
            url: "get_crt_mywtnss_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                wtness_type: wtness_type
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

    var module = "Master Data";
   var sub_module = "General";
   var sub_sub_module = "Leagl";
   var sub_sub_module2 = "Create Withness";
   var sts_dtls = "Download Excel/PDF";
   var module_dtls = "master/legal/create_witness/my_wtnss_lists.php";
   var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
   var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
   
    function downloadexcel() {
        var pgNm = "crt_wtnss";
        var wtness_type = $('#wtness_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cs_no = $('#cs_no').val();
        var cs_id = $('#cs_id').val();
        var cs_tp = $('#cs_tp').val();
        var cs_state = $('#cs_state').val();
        var prty_nm = $('#prty_nm').val();
        var cs_court = $('#cs_court').val();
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
        if (cs_no != '') {
            query += " AND x.`cs_no` ='" + cs_no + "' ";
        }
        if (cs_id != '') {
            query += " AND x.`cs_no` ='" + cs_id + "' ";
        }
        if (cs_court != '') {
            query += " AND d.`id` ='" + cs_court + "' ";
        }
        if (cs_tp != '') {
            query += " AND a.`case_typ_id` ='" + cs_tp + "' ";
        }
        if (cs_state != '') {
            query += " AND a.`state_id` ='" + cs_state + "' ";
        }
        if (prty_nm != '') {
            query += " AND x.`party_nm` ='" + prty_nm + "' ";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.`status` = '0' OR x.`status` = '2')";
            } else {
                query += " AND x.`status` = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' OR a.`case_no` LIKE '%" + altbsurch + "%' OR a.`case_id` LIKE '%" + altbsurch + "%' OR a.`case_typ_id` LIKE '%" + altbsurch + "%' OR a.`state_id` LIKE '%" + altbsurch + "%' OR a.`court_id` LIKE '%" + altbsurch + "%' OR DATE_FORMAT(a.`regd_date`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR b.`sname` LIKE '%" + altbsurch + "%' OR c.`case_type` LIKE '%" + altbsurch + "%' OR d.`court_name` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR e.`party_name` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (wtness_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else if (wtness_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'cs_no') {
            query += " ORDER BY `a`.`case_no` ";
        }
        if (field == 'cs_id') {
            query += " ORDER BY `a`.`case_id` ";
        }
        if (field == 'cs_type') {
            query += " ORDER BY `c`.`case_type` ";
        }
        if (field == 'state') {
            query += " ORDER BY b.`sname` ";
        }
        if (field == 'court') {
            query += " ORDER BY `d`.`court_name` ";
        }
        if (field == 'party_name') {
            query += " ORDER BY `e`.`party_name` ";
        }
        if (field == 'regd_dt') {
            query += " ORDER BY `a`.`regd_date` ";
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
            url: "all_wtnss_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                wtness_type: wtness_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'witness_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
        allActivity('Excel Data');
    }

    function downloadexcel_all() {
        var pgNm = "crt_wtnss";
        var wtness_type = $('#wtness_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cs_no = $('#cs_no').val();
        var cs_id = $('#cs_id').val();
        var cs_tp = $('#cs_tp').val();
        var cs_state = $('#cs_state').val();
        var prty_nm = $('#prty_nm').val();
        var cs_court = $('#cs_court').val();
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
        if (cs_no != '') {
            query += " AND x.`cs_no` ='" + cs_no + "' ";
        }
        if (cs_id != '') {
            query += " AND x.`cs_no` ='" + cs_id + "' ";
        }
        if (cs_court != '') {
            query += " AND d.`id` ='" + cs_court + "' ";
        }
        if (cs_tp != '') {
            query += " AND a.`case_typ_id` ='" + cs_tp + "' ";
        }
        if (cs_state != '') {
            query += " AND a.`state_id` ='" + cs_state + "' ";
        }
        if (prty_nm != '') {
            query += " AND x.`party_nm` ='" + prty_nm + "' ";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.`status` = '0' OR x.`status` = '2')";
            } else {
                query += " AND x.`status` = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' OR a.`case_no` LIKE '%" + altbsurch + "%' OR a.`case_id` LIKE '%" + altbsurch + "%' OR a.`case_typ_id` LIKE '%" + altbsurch + "%' OR a.`state_id` LIKE '%" + altbsurch + "%' OR a.`court_id` LIKE '%" + altbsurch + "%' OR DATE_FORMAT(a.`regd_date`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR b.`sname` LIKE '%" + altbsurch + "%' OR c.`case_type` LIKE '%" + altbsurch + "%' OR d.`court_name` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR e.`party_name` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (wtness_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else if (wtness_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'cs_no') {
            query += " ORDER BY `a`.`case_no` ";
        }
        if (field == 'cs_id') {
            query += " ORDER BY `a`.`case_id` ";
        }
        if (field == 'cs_type') {
            query += " ORDER BY `c`.`case_type` ";
        }
        if (field == 'state') {
            query += " ORDER BY b.`sname` ";
        }
        if (field == 'court') {
            query += " ORDER BY `d`.`court_name` ";
        }
        if (field == 'party_name') {
            query += " ORDER BY `e`.`party_name` ";
        }
        if (field == 'regd_dt') {
            query += " ORDER BY `a`.`regd_date` ";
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
            url: "all_wtnss_all_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                wtness_type: wtness_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'witness_Allexcel.csv';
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
        var cs_no = $('#cs_no').val();
        var cs_id = $('#cs_id').val();
        var cs_tp = $('#cs_tp').val();
        var cs_state = $('#cs_state').val();
        var prty_nm = $('#prty_nm').val();
        var cs_court = $('#cs_court').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();

        var empid = empid;
        var tabvalue = '<?php echo $_GET['wtness_type']; ?>';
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
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/legal/create_witness/my_wtnss_lits_pdf_view.php?tabid=" + tabid + "&cs_no=" + cs_no + "&cs_id=" + cs_id + "&cs_tp=" + cs_tp + "&cs_state=" + cs_state + "&prty_nm=" + prty_nm + "&cs_court=" + cs_court + "&fdt=" + fdt + "&tdt=" + tdt + "&fullname=" + fullname + "&status=" + status + "&empid=" + empid + "&altbsurch=" + altbsurch);
        
        allActivity('PDF Data');
    }
    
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
</script>