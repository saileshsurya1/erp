<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
require_once('../../new_header.php');
require_once('count_function.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$me = mysqli_real_escape_string($con, $sessionid);
 
/* ---------- Tab count : sabu kebala login user ra nijara request ---------- */
$tabconds = array(
    'all' => array('', ''),
    'approve' => array('', " AND x.check_status = '1' "),
    'pending' => array('', " AND x.check_status IN ('0','2') "),
    'reject' => array('', " AND x.check_status = '6' "),
    'hold' => array(" LEFT JOIN rent_apprvl_stgs g ON x.id = g.rent_req_id ", " AND x.check_status = '4' AND g.check_status = '4' "),
    'recheck' => array('', " AND x.check_status = '3' ")
);
$tabcount = array();
foreach ($tabconds as $tk => $tv) {
    $cq = mysqli_query($con, "SELECT COUNT(DISTINCT x.id) AS cnt FROM rent_approval x " . $tv[0] . " WHERE x.req_no_rt_by = '" . $me . "' " . $tv[1]);
    $cr = $cq ? mysqli_fetch_object($cq) : null;
    $tabcount[$tk] = $cr ? (int) $cr->cnt : 0;
}
?>
<title>My Rent Approval : Suryam Group</title>
<link rel="stylesheet" type="text/css" href="list.css">
<style>
    .form-row label {
        display: block;
        margin-bottom: 3px;
        font-weight: 600;
    }

    .form-row .form-group {
        margin-bottom: 8px;
    }

    .form-row .num_rows select {
        height: 34px;
    }

    .form-row .table_filtericon .btn {
        width: auto;
    }
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <?php
                        $rtype = isset($_GET['rent_type']) ? $_GET['rent_type'] : '';
                        $atv = ($rtype == "") ? 'active' : '';
                        $aatv = ($rtype == "approve") ? 'active' : '';
                        $patv = ($rtype == "pending") ? 'active' : '';
                        $ratv = ($rtype == "reject") ? 'active' : '';
                        $hatv = ($rtype == "hold") ? 'active' : '';
                        $reatv = ($rtype == "recheck") ? 'active' : '';
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $atv; ?>"><a
                                        href="<?php echo SITE_URL; ?>/basic/rent/rent_approval/my_rent_apprvl.php"
                                        onclick="tabfunction('10')">All<span
                                            class="badge"><?php echo $tabcount['all']; ?></span></a></li>
                                <li class="<?php echo $aatv; ?>"><a
                                        href="<?php echo SITE_URL; ?>/basic/rent/rent_approval/my_rent_apprvl.php?rent_type=approve"
                                        onclick="tabfunction('1')">Approved<span
                                            class="badge"><?php echo $tabcount['approve']; ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a
                                        href="<?php echo SITE_URL; ?>/basic/rent/rent_approval/my_rent_apprvl.php?rent_type=pending"
                                        onclick="tabfunction('0')">My Pending<span
                                            class="badge"><?php echo $tabcount['pending']; ?></span></a></li>
                                <li class="<?php echo $ratv; ?>"><a
                                        href="<?php echo SITE_URL; ?>/basic/rent/rent_approval/my_rent_apprvl.php?rent_type=reject"
                                        onclick="tabfunction('6')">My Reject<span
                                            class="badge"><?php echo $tabcount['reject']; ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a
                                        href="<?php echo SITE_URL; ?>/basic/rent/rent_approval/my_rent_apprvl.php?rent_type=hold"
                                        onclick="tabfunction('4')">My Hold<span
                                            class="badge"><?php echo $tabcount['hold']; ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a
                                        href="<?php echo SITE_URL; ?>/basic/rent/rent_approval/my_rent_apprvl.php?rent_type=recheck"
                                        onclick="tabfunction('3')">My Recheck<span
                                            class="badge"><?php echo $tabcount['recheck']; ?></span></a></li>
                            </ul>
                        </div>

                        <input type="hidden" name="rent_type" id="rent_type"
                            value="<?php echo htmlspecialchars($rtype); ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">My Rent Approval</h4>
                            <div class="col-lg-12 col-md-12 col-sm-12 mb-2">
                            </div>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel with all field"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/rent/rent_approval/add_rent_apprvl.php"
                                    class="btn btn-primary btn-xs fw-bolder">Add Rent Approval</a>
                            </div> 
                        </div>
                    </div>
                    <!-- /.row -->
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <input type="hidden" id="currentstatus" value="">
                                            <input type="hidden" id="sess_id" value="<?php echo $sessionid; ?>">

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <input type="date" name="from_date" id="from_date"
                                                        class="form-control" placeholder="From Date"
                                                        oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <input type="date" name="to_date" id="to_date" class="form-control"
                                                        placeholder="To Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="slctorg" class="form-control select2" id="slctorg"
                                                        onChange="load_data('', 0)">
                                                        <option value="">Select Organisation</option>
                                                        <?php $slctqry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation");
                                                        while ($fetchorg = mysqli_fetch_object($slctqry)) { ?>
                                                            <option value="<?php echo $fetchorg->id; ?>">
                                                                <?php echo $fetchorg->organisation; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="rntcd" class="form-control select2" id="rntcd"
                                                        onChange="load_data('', 0)">
                                                        <option value="">--Select Req No--</option>
                                                        <?php
                                                        $gtrntcd = mysqli_query($con, "SELECT DISTINCT `req_no_rt` FROM `rent_approval` WHERE `req_no_rt_by` = '" . $me . "' ORDER BY `req_no_rt` ASC");
                                                        while ($fthrntcd = mysqli_fetch_object($gtrntcd)) {
                                                            echo '<option value="' . $fthrntcd->req_no_rt . '">' . $fthrntcd->req_no_rt . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="req_no_rt_by" class="form-control select2"
                                                        id="req_no_rt_by" onChange="load_data('', 0)">
                                                        <option value="">--Select Req By--</option>
                                                        <?php
                                                        $gtreqby = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'");
                                                        while ($fthtreqby = mysqli_fetch_object($gtreqby)) {
                                                            echo '<option value="' . $fthtreqby->id . '">' . $fthtreqby->fullname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select class="form-control select2" name="projectnm" id="projectnm"
                                                        onChange="load_data('', 0)">
                                                        <option value="">-- Select Project--</option>
                                                        <?php
                                                        $gtpnm = mysqli_query($con, "SELECT `id`,`pname` FROM `prj_project` ORDER BY `pname` ASC");
                                                        while ($fthpnm = mysqli_fetch_object($gtpnm)) {
                                                            echo '<option value="' . $fthpnm->id . '">' . $fthpnm->pname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select id="subprojectid" name="subproject"
                                                        class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">--Select sub project--</option>
                                                        <?php
                                                        $gtspnm = mysqli_query($con, "SELECT `id`,`spname` FROM `prj_subproject` ORDER BY `spname` ASC");
                                                        while ($fthspnm = mysqli_fetch_object($gtspnm)) {
                                                            echo '<option value="' . $fthspnm->id . '">' . $fthspnm->spname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="rent_type_flt" class="form-control select2"
                                                        id="rent_type_flt" onChange="load_data('', 0)">
                                                        <option value="">-- Select Type---</option>
                                                        <option value="Machine">Machine</option>
                                                        <option value="House & Building">House & Building</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="purpose" class="form-control select2" id="purpose"
                                                        onChange="load_data('', 0)">
                                                        <option value="">--Select purpose--</option>
                                                        <option value="Project Work">Project Work</option>
                                                        <option value="For Office">For Office</option>
                                                        <option value="For Godown">For Godown</option>
                                                        <option value="For Staff room">For Staff room</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="owner_id" id="owner_id" class="form-control select2"
                                                        onChange="load_data('', 0)">
                                                        <option value="">--Select Owner--</option>
                                                        <?php
                                                        $ownr = mysqli_query($con, "SELECT * FROM `prj_creditor` WHERE `group_subtype`='73' AND `cred_status`='1' AND `status` = '1' ");
                                                        while ($rowownr = mysqli_fetch_object($ownr)) {
                                                            echo '<option value="' . $rowownr->id . '">' . $rowownr->companynm . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="rntrt" id="rntrt" class="form-control select2"
                                                        onChange="load_data('', 0)">
                                                        <option value="">--Select Rent Rate --</option>
                                                        <?php
                                                        $rate = mysqli_query($con, "SELECT DISTINCT rate FROM `rent_approval` WHERE `req_no_rt_by` = '" . $me . "'");
                                                        while ($rowrate = mysqli_fetch_object($rate)) {
                                                            echo '<option value="' . $rowrate->rate . '">' . $rowrate->rate . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="mode" id="mode" class="form-control select2"
                                                        onChange="load_data('', 0)">
                                                        <option value="">--Select Mode--</option>
                                                        <option value="Hour">Hour</option>
                                                        <option value="Day">Day</option>
                                                        <option value="Week">Week</option>
                                                        <option value="Month">Month</option>
                                                        <option value="Quarterly">Quarterly</option>
                                                        <option value="Half Yearly">Half Yearly</option>
                                                        <option value="Annually">Annually</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="status" class="form-control select2" id="status"
                                                        onChange="load_data('', 0)">
                                                        <option value="">Status</option>
                                                        <option value="0">Pending</option>
                                                        <option value="1">Approved</option>
                                                        <option value="4">Hold</option>
                                                        <option value="3">Recheck</option>
                                                        <option value="6">Reject</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1 input-group">
                                                    <input type="text" name="altbsurch" id="altbsurch"
                                                        class="form-control" placeholder="Search.."
                                                        onkeyup="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button"
                                                            onClick="load_data('', 0)"><i
                                                                class="fa-duotone fa-magnifying-glass"></i></button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="num_rows form-group mb-1">
                                                    <select class="form-control" name="state" id="maxRows"
                                                        onChange="load_data()">
                                                        <option value="10" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '10') {
                                                            echo "selected";
                                                        } ?>>10
                                                        </option>
                                                        <option value="25" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '25') {
                                                            echo "selected";
                                                        } ?>>25
                                                        </option>
                                                        <option value="50" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '50') {
                                                            echo "selected";
                                                        } ?>>50
                                                        </option>
                                                        <option value="100" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '100') {
                                                            echo "selected";
                                                        } ?>>100
                                                        </option>
                                                        <option value="200" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '200') {
                                                            echo "selected";
                                                        } ?>>200
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                                <label style="visibility:hidden">&nbsp;</label>
                                                <div class="clearfix">
                                                    <a class="btn btn-bitbucket mr-2 pull-left"
                                                        onclick="window.location.reload();">
                                                        <i class="fa-duotone fa-arrows-rotate"></i>
                                                    </a>
                                                    <span class="pull-right table_filtericon"
                                                        style="width: fit-content; margin-left: auto; display: block; float:right;"
                                                        data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="false">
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
                                </div>
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center" id="th_sl_no">Sl. No.</th>
                                                <th class="text-center" id="th_org">Organisation.</th>
                                                <th class="text-center" id="th_req_no">Req No.</th>

                                                <th class="text-center" id="th_project">Project</th>
                                                <th class="text-center" id="th_sub_project">Sub Project</th>
                                                <th class="text-center" id="th_type">Type</th>
                                                <th class="text-center" id="th_purpose">Purpose</th>
                                                <th class="text-center" id="th_owner">Owner</th>
                                                <th class="text-center" id="th_rate">Rent Rate</th>
                                                <th class="text-center" id="th_mode">Mode</th>
                                                <th class="text-center" id="th_cdate">Created Dt.</th>
                                                <th class="text-center" id="th_req_by">Req By</th>
                                                <th class="text-center" id="th_status">Status</th>
                                                <th class="text-center" id="th_status_details">Status Details</th>
                                                <th class="text-center" id="th_stage_remark">Stage Remark</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // sabu tab re kebala login user ra nijara request (req_no_rt_by = login user)
                                            $selcols = "x.*, y.pname, y.ptype_org, z.spname, a.fullname, o.organisation, c.companynm";
                                            $joins = " FROM rent_approval x LEFT JOIN prj_project y ON x.prj_id = y.id LEFT JOIN prj_subproject z ON x.sub_prj_id = z.id LEFT JOIN mstr_emp a ON x.req_no_rt_by = a.id LEFT JOIN prj_organisation o ON y.ptype_org = o.id LEFT JOIN prj_creditor c ON x.owner_id = c.id";

                                            if ($rtype == 'approve') {
                                                $result1 = "SELECT " . $selcols . $joins . " WHERE x.check_status = '1' AND x.req_no_rt_by = '" . $me . "'";
                                            } else if ($rtype == 'pending') {
                                                $result1 = "SELECT " . $selcols . $joins . " WHERE x.check_status IN ('0','2') AND x.req_no_rt_by = '" . $me . "'";
                                            } else if ($rtype == 'reject') {
                                                $result1 = "SELECT " . $selcols . $joins . " WHERE x.check_status = '6' AND x.req_no_rt_by = '" . $me . "'";
                                            } else if ($rtype == 'recheck') {
                                                $result1 = "SELECT " . $selcols . $joins . " WHERE x.check_status = '3' AND x.req_no_rt_by = '" . $me . "'";
                                            } else if ($rtype == 'hold') {
                                                $result1 = "SELECT DISTINCT " . $selcols . $joins . " LEFT JOIN rent_apprvl_stgs g ON x.id = g.rent_req_id WHERE x.check_status = '4' AND g.check_status = '4' AND x.req_no_rt_by = '" . $me . "'";
                                            } else {
                                                $result1 = "SELECT " . $selcols . $joins . " WHERE x.req_no_rt_by = '" . $me . "'";
                                            }
                                            $result1 = preg_replace('/\s+/', ' ', $result1);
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
<?php require_once('../../new_footer.php'); ?>
<!-- /#wrapper -->
<script>
    $(document).ready(function () {
        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function () {
            return $(this).text();
        }).get();
        var tab_link = window.location.href;
        var tab = tab_link.split('=')[1];
        if (tab == 'approve') {
            sessionStorage.setItem('current_status', 2);
        } else if (tab == 'pending') {
            sessionStorage.setItem('current_status', 0);
        } else if (tab == 'reject') {
            sessionStorage.setItem('current_status', 6);
        } else if (tab == 'recheck') {
            sessionStorage.setItem('current_status', 8);
        } else if (tab == 'hold') {
            sessionStorage.setItem('current_status', 4);
        } else {
            sessionStorage.setItem('current_status', 10);
        }
        // APPEND COLUMN NAMES TO FILTER
        $('.table_column_filter .toggles').append(
            $.map(th, function (ele) {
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
    $(".table_filtericon").click("on", function () {
        $(".table_column_filter").toggleClass("open");
    });

    function handleDateSelection() {
        load_data('', 0);
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "user_pmnt";
        var rent_type = $('#rent_type').val();
        if (start != "") {
            var start = "<?php echo isset($_SESSION['pgNum0C']) ? $_SESSION['pgNum0C'] : 0; ?>";
        }
        var query = <?php echo json_encode($result1); ?>;

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var org_id = $('#slctorg').val();
        var req_no = $('#rntcd').val();
        var req_by = $('#req_no_rt_by').val();
        var prj_id = $('#projectnm').val();
        var sub_prj_id = $('#subprojectid').val();
        var type = $('#rent_type_flt').val();
        var purpose = $('#purpose').val();
        var owner_id = $('#owner_id').val();
        var rate = $('#rntrt').val();
        var mode = $('#mode').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val().trim().replace(/\\/g, '\\\\').replace(/'/g, "\\'");
        var pcount = "<?php echo isset($pcount) ? $pcount : ''; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND CAST(x.created_on AS date) = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND CAST(x.created_on AS date) = '" + tdt + "'";
        }
        if (org_id != '') {
            query += " AND y.`ptype_org` = '" + org_id + "' ";
        }
        if (req_no != '') {
            query += " AND x.`req_no_rt` = '" + req_no + "' ";
        }
        if (req_by != '') {
            query += " AND x.`req_no_rt_by` = '" + req_by + "' ";
        }
        if (prj_id != '') {
            query += " AND x.`prj_id` = '" + prj_id + "' ";
        }
        if (sub_prj_id != '') {
            query += " AND x.`sub_prj_id` = '" + sub_prj_id + "' ";
        }
        if (type != '') {
            query += " AND x.`rent_type` = '" + type + "' ";
        }
        if (purpose != '') {
            query += " AND x.`purpose` = '" + purpose + "' ";
        }
        if (owner_id != '') {
            query += " AND x.`owner_id` = '" + owner_id + "' ";
        }
        if (rate != '') {
            query += " AND x.`rate` = '" + rate + "' ";
        }
        if (mode != '') {
            query += " AND x.`mode` = '" + mode + "' ";
        }
        if (status != '') {
            if (status == 0) {
                query += " AND (x.`check_status` = '0' OR x.`check_status` = '2')";
            } else {
                query += " AND x.`check_status` = '" + status + "'";
            }
        }

        if (altbsurch != '') {
            query += " AND (";
            query += "x.`req_no_rt` LIKE '%" + altbsurch + "%' ";
            query += "OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' ";
            query += "OR a.`fullname` LIKE '%" + altbsurch + "%' ";
            query += "OR y.`pname` LIKE '%" + altbsurch + "%' ";
            query += "OR z.`spname` LIKE '%" + altbsurch + "%' ";
            query += "OR o.`organisation` LIKE '%" + altbsurch + "%' ";
            query += "OR c.`companynm` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`owner_name` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`rent_type` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`purpose` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`mode` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`rate` LIKE '%" + altbsurch + "%' ";
            query += ")";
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
            sortby = " ORDER BY x.`id` DESC";
        }
        if (field == 'th_sl_no') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'th_org') {
            query += " ORDER BY o.`organisation` ";
        }
        if (field == 'th_req_no') {
            query += " ORDER BY x.`req_no_rt` ";
        }
        if (field == 'th_cdate') {
            query += " ORDER BY x.`created_on` ";
        }
        if (field == 'th_req_by') {
            query += " ORDER BY a.`fullname` ";
        }
        if (field == 'th_project') {
            query += " ORDER BY y.`pname` ";
        }
        if (field == 'th_sub_project') {
            query += " ORDER BY z.`spname` ";
        }
        if (field == 'th_type') {
            query += " ORDER BY x.`rent_type` ";
        }
        if (field == 'th_purpose') {
            query += " ORDER BY x.`purpose` ";
        }
        if (field == 'th_owner') {
            query += " ORDER BY c.`companynm` ";
        }
        if (field == 'th_rate') {
            query += " ORDER BY x.`rate` ";
        }
        if (field == 'th_mode') {
            query += " ORDER BY x.`mode` ";
        }
        if (field == 'th_status') {
            query += " ORDER BY x.`check_status` ";
        }
        if (field == 'th_status_details') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'th_stage_remark') {
            query += " ORDER BY x.`stage_no` ";
        }
        query += sortby;

        $.ajax({
            url: "my_rent_app_ajax.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                rent_type: rent_type,
                pcount: pcount
            },
            beforeSend: function () {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function (data) {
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
    $(document).ready(function () {
        load_data();
        $('#pro_id th').addClass('sorting');
    });
    $('#pro_id th').on("click", function () {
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
    function downloadexcel() {
        var pgNm = "all_pmnt";
        var rent_type = $('#rent_type').val();
        var query = <?php echo json_encode($result1); ?>;

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var org_id = $('#slctorg').val();
        var req_no = $('#rntcd').val();
        var req_by = $('#req_no_rt_by').val();
        var prj_id = $('#projectnm').val();
        var sub_prj_id = $('#subprojectid').val();
        var type = $('#rent_type_flt').val();
        var purpose = $('#purpose').val();
        var owner_id = $('#owner_id').val();
        var rate = $('#rntrt').val();
        var mode = $('#mode').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val().trim().replace(/\\/g, '\\\\').replace(/'/g, "\\'");

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND CAST(x.created_on AS date) = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND CAST(x.created_on AS date) = '" + tdt + "'";
        }
        if (org_id != '') {
            query += " AND y.`ptype_org` = '" + org_id + "' ";
        }
        if (req_no != '') {
            query += " AND x.`req_no_rt` = '" + req_no + "' ";
        }
        if (req_by != '') {
            query += " AND x.`req_no_rt_by` = '" + req_by + "' ";
        }
        if (prj_id != '') {
            query += " AND x.`prj_id` = '" + prj_id + "' ";
        }
        if (sub_prj_id != '') {
            query += " AND x.`sub_prj_id` = '" + sub_prj_id + "' ";
        }
        if (type != '') {
            query += " AND x.`rent_type` = '" + type + "' ";
        }
        if (purpose != '') {
            query += " AND x.`purpose` = '" + purpose + "' ";
        }
        if (owner_id != '') {
            query += " AND x.`owner_id` = '" + owner_id + "' ";
        }
        if (rate != '') {
            query += " AND x.`rate` = '" + rate + "' ";
        }
        if (mode != '') {
            query += " AND x.`mode` = '" + mode + "' ";
        }
        if (status != '') {
            if (status == 0) {
                query += " AND (x.`check_status` = '0' OR x.`check_status` = '2')";
            } else {
                query += " AND x.`check_status` = '" + status + "'";
            }
        }

        if (altbsurch != '') {
            query += " AND (";
            query += "x.`req_no_rt` LIKE '%" + altbsurch + "%' ";
            query += "OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' ";
            query += "OR a.`fullname` LIKE '%" + altbsurch + "%' ";
            query += "OR y.`pname` LIKE '%" + altbsurch + "%' ";
            query += "OR z.`spname` LIKE '%" + altbsurch + "%' ";
            query += "OR o.`organisation` LIKE '%" + altbsurch + "%' ";
            query += "OR c.`companynm` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`owner_name` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`rent_type` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`purpose` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`mode` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`rate` LIKE '%" + altbsurch + "%' ";
            query += ")";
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
            sortby = " ORDER BY x.`id` DESC";
        }
        if (field == 'th_sl_no') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'th_org') {
            query += " ORDER BY o.`organisation` ";
        }
        if (field == 'th_req_no') {
            query += " ORDER BY x.`req_no_rt` ";
        }
        if (field == 'th_cdate') {
            query += " ORDER BY x.`created_on` ";
        }
        if (field == 'th_req_by') {
            query += " ORDER BY a.`fullname` ";
        }
        if (field == 'th_project') {
            query += " ORDER BY y.`pname` ";
        }
        if (field == 'th_sub_project') {
            query += " ORDER BY z.`spname` ";
        }
        if (field == 'th_type') {
            query += " ORDER BY x.`rent_type` ";
        }
        if (field == 'th_purpose') {
            query += " ORDER BY x.`purpose` ";
        }
        if (field == 'th_owner') {
            query += " ORDER BY c.`companynm` ";
        }
        if (field == 'th_rate') {
            query += " ORDER BY x.`rate` ";
        }
        if (field == 'th_mode') {
            query += " ORDER BY x.`mode` ";
        }
        if (field == 'th_status') {
            query += " ORDER BY x.`check_status` ";
        }
        if (field == 'th_status_details') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'th_stage_remark') {
            query += " ORDER BY x.`stage_no` ";
        }
        query += sortby;

        $.ajax({
            url: "my_rent_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                rent_type: rent_type
            },
            success: function (data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'my_rent_approval_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }

    function downloadexcel_all() {
        var pgNm = "all_pmnt";
        var rent_type = $('#rent_type').val();
        var query = <?php echo json_encode($result1); ?>;

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var org_id = $('#slctorg').val();
        var req_no = $('#rntcd').val();
        var req_by = $('#req_no_rt_by').val();
        var prj_id = $('#projectnm').val();
        var sub_prj_id = $('#subprojectid').val();
        var type = $('#rent_type_flt').val();
        var purpose = $('#purpose').val();
        var owner_id = $('#owner_id').val();
        var rate = $('#rntrt').val();
        var mode = $('#mode').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val().trim().replace(/\\/g, '\\\\').replace(/'/g, "\\'");

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND CAST(x.created_on AS date) = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND CAST(x.created_on AS date) = '" + tdt + "'";
        }
        if (org_id != '') {
            query += " AND y.`ptype_org` = '" + org_id + "' ";
        }
        if (req_no != '') {
            query += " AND x.`req_no_rt` = '" + req_no + "' ";
        }
        if (req_by != '') {
            query += " AND x.`req_no_rt_by` = '" + req_by + "' ";
        }
        if (prj_id != '') {
            query += " AND x.`prj_id` = '" + prj_id + "' ";
        }
        if (sub_prj_id != '') {
            query += " AND x.`sub_prj_id` = '" + sub_prj_id + "' ";
        }
        if (type != '') {
            query += " AND x.`rent_type` = '" + type + "' ";
        }
        if (purpose != '') {
            query += " AND x.`purpose` = '" + purpose + "' ";
        }
        if (owner_id != '') {
            query += " AND x.`owner_id` = '" + owner_id + "' ";
        }
        if (rate != '') {
            query += " AND x.`rate` = '" + rate + "' ";
        }
        if (mode != '') {
            query += " AND x.`mode` = '" + mode + "' ";
        }
        if (status != '') {
            if (status == 0) {
                query += " AND (x.`check_status` = '0' OR x.`check_status` = '2')";
            } else {
                query += " AND x.`check_status` = '" + status + "'";
            }
        }

        if (altbsurch != '') {
            query += " AND (";
            query += "x.`req_no_rt` LIKE '%" + altbsurch + "%' ";
            query += "OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' ";
            query += "OR a.`fullname` LIKE '%" + altbsurch + "%' ";
            query += "OR y.`pname` LIKE '%" + altbsurch + "%' ";
            query += "OR z.`spname` LIKE '%" + altbsurch + "%' ";
            query += "OR o.`organisation` LIKE '%" + altbsurch + "%' ";
            query += "OR c.`companynm` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`owner_name` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`rent_type` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`purpose` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`mode` LIKE '%" + altbsurch + "%' ";
            query += "OR x.`rate` LIKE '%" + altbsurch + "%' ";
            query += ")";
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
            sortby = " ORDER BY x.`id` DESC";
        }
        if (field == 'th_sl_no') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'th_org') {
            query += " ORDER BY o.`organisation` ";
        }
        if (field == 'th_req_no') {
            query += " ORDER BY x.`req_no_rt` ";
        }
        if (field == 'th_cdate') {
            query += " ORDER BY x.`created_on` ";
        }
        if (field == 'th_req_by') {
            query += " ORDER BY a.`fullname` ";
        }
        if (field == 'th_project') {
            query += " ORDER BY y.`pname` ";
        }
        if (field == 'th_sub_project') {
            query += " ORDER BY z.`spname` ";
        }
        if (field == 'th_type') {
            query += " ORDER BY x.`rent_type` ";
        }
        if (field == 'th_purpose') {
            query += " ORDER BY x.`purpose` ";
        }
        if (field == 'th_owner') {
            query += " ORDER BY c.`companynm` ";
        }
        if (field == 'th_rate') {
            query += " ORDER BY x.`rate` ";
        }
        if (field == 'th_mode') {
            query += " ORDER BY x.`mode` ";
        }
        if (field == 'th_status') {
            query += " ORDER BY x.`check_status` ";
        }
        if (field == 'th_status_details') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'th_stage_remark') {
            query += " ORDER BY x.`stage_no` ";
        }
        query += sortby;

        $.ajax({
            url: "my_rent_Allexcel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                rent_type: rent_type
            },
            success: function (data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'my_rent_approval_Allexcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>