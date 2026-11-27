<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
include('mng_loc_count_fuction.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
?>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_ddtls";
$histrytable = "fin_dd_enquiry_msgs";
$status = "status";
$stage = "stage_no";
$created_by = "created_by";
$url = "finance/security/alldd.php";
$menuid = getMenuById($con, $url);
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable, '', '', $histrytable, 'dd_id', 'created_by', 'check_status', 'id', 'dd_amt', 'stage_no', 'orgns_dd');

if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
$pgType = isset($_GET['pg_type']) ? $_GET['pg_type'] : '';
?>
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
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>ALL DD : Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row mt-2">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-1">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 p-0">
                            <?php
                            $today = date("Y-m-d");
                            $allcount = mysqli_query($con, "SELECT id FROM `fin_ddtls`");
                            $count_rows = mysqli_num_rows($allcount);

                            $dd_aprv = mysqli_query($con, "SELECT id FROM `fin_ddtls` WHERE  `status`='1' AND  ddexpr_date > '$today' AND  `created_by`= '" . $sessionid . "'  ");
                            $cntaprv = mysqli_num_rows($dd_aprv);

                            $dd_rechk = mysqli_query($con, "SELECT id FROM `fin_ddtls` WHERE `created_by`='" . $_SESSION['ERP_SESS_ID'] . "' AND `status`='3' ");
                            $cntrchk = mysqli_num_rows($dd_rechk);

                            $ddcancel = mysqli_query($con, "SELECT id FROM `fin_ddtls` WHERE `status`='6'  And `created_by`='" . $_SESSION['ERP_SESS_ID'] . "'");
                            $dcancel = mysqli_num_rows($ddcancel);

                            $ddhold = mysqli_query($con, "SELECT x.id as ddid, h.dd_id as foreingid, h.check_status, h.created_by as hc_by FROM fin_ddtls as x INNER JOIN fin_dd_enquiry_msgs as h ON x.id = h.dd_id WHERE h.check_status = '4' AND x.status= '4' AND h.created_by ='" . $sessionid . " '");
                            $ddhold_count = mysqli_num_rows($ddhold);

                            ?>
                            <ul class="nav nav-tabs " id="menu">
                                <li class="active" id="menu_all"><a href="alldd.php" onclick="tabfunction('10')"
                                        class="btn btn-md ">ALL<span
                                            class="badge"><?php if ($count_rows != 0) {
                                                                echo $count_rows;
                                                            } ?></span></a>
                                </li>
                                <li class="" id="menu_apprv"><a href="alldd.php?pg_type=approve"
                                        onclick="tabfunction('1')" class="btn btn-md ">Approved <span
                                            class="badge"><?php if ($cntaprv != 0) {
                                                                echo $cntaprv;
                                                            } ?></span></a> </li>
                                <li class="" id="menu_pending"><a href="alldd.php?pg_type=pending"
                                        onclick="tabfunction('0')" class="btn btn-md ">Pending<span
                                            class="badge"><?php if ($pcount != 0) {
                                                                echo $pcount;
                                                            } ?></span> </a></li>
                                <li class="" id="menu_cancel"><a href="alldd.php?pg_type=cancel"
                                        onclick="tabfunction('6')" class="btn btn-md">Cancel <span
                                            class="badge"><?php if ($dcancel != 0) {
                                                                echo $dcancel;
                                                            } ?></span></a> </li>
                                <li class="" id="menu_recheck"><a href="alldd.php?pg_type=recheck"
                                        onclick="tabfunction('3')" class="btn btn-md ">Recheck <span
                                            class="badge"><?php if ($cntrchk != 0) {
                                                                echo $cntrchk;
                                                            } ?></span></a></li>
                                <li class="" id="menu_hold"><a href="alldd.php?pg_type=hold" onclick="tabfunction('4')"
                                        class="btn btn-md ">Hold <span
                                            class="badge"><?php if ($ddhold_count != 0) {
                                                                echo $ddhold_count;
                                                            } ?></span></a>
                                </li>
                            </ul>

                        </div>
                        <input type="hidden" name="pg_type" id="pg_type" value="<?php echo $pgType; ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">All DD</h4>
                            <marquee>
                                <p class="mb-0 text-danger">All DD Listing</p>
                            </marquee>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id"
                                    value=<?php echo $_SESSION['ERP_SESS_ID']; ?>>
                                <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download PDF"><i
                                        class="fa-sharp fa-solid fa-file-pdf fa-lg" style="color: #ea5455;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel with all field"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/finance/security/add_dd.php"
                                    class="btn btn-primary btn-xs fw-bolder">ADD DD</a>
                                <a href="javascript: history.go(-1)"><i
                                        class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading p-0">
                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <input type="date" name="from_date" id="from_date"
                                                    class="form-control" placeholder="From Date"
                                                    oninput="handleDateSelection()" />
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

                                                <select name="organisation" class="form-control select2"
                                                    id="organisation" onChange="load_data('', 0)">
                                                    <option value="">Organisation Name</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT p.id , p.organisation FROM  prj_organisation as p ");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->id; ?>">
                                                            <?php echo $fetchemprs->organisation; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="dd_no" class="form-control select2" id="dd_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">DD NO</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT d.dd_no FROM fin_ddtls as d");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->dd_no; ?>">
                                                            <?php echo $fetchemprs->dd_no; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">

                                                <select name="account_no" class="form-control select2"
                                                    id="account_no" onChange="load_data('', 0)">
                                                    <option value="">ACCOUNT NO</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT d.dd_accntno FROM fin_ddtls as d");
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
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT d.dd_banknm FROM fin_ddtls as d");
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
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">

                                            <div class="form-group input-group ">
                                                <input type="text" name="altbsurch" id="altbsurch" class="form-control"
                                                    placeholder="Search " onkeyup="load_data('', 0)">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                        onkeyup="load_data('', 0)"><i
                                                            class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4">
                                            <div class="num_rows">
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
                                        <div class="col-lg-4 col-md-4 col-sm-2 col-xs-6 ">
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
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered" id='pro_id'>
                                        <thead>
                                            <tr class="bg-dark">
                                                <th class="text-center" id="sl_no">Sl No.</th>
                                                <th class="text-center" id="organisation">Organisation</th>
                                                <th class="text-center" id="dd_no">DD No</th>
                                                <th class="text-center" id="dd_date">DD Date</th>
                                                <th class="text-center" id="dd_exp">DD Exp Date</th>
                                                <th class="text-center" id="dd_amt">DD Amount</th>
                                                <th class="text-center" id="dd_beneficiary">Beneficiary</th>
                                                <th class="text-center" id="paybleBranch">Payable Branch</th>
                                                <th class="text-center" id="dd_banknm">Bank Name</th>
                                                <th class="text-center" id="dd_accntno">Account No.</th>
                                                <th class="text-center" id="dd_rby">Raised By</th>
                                                <th class="text-center" id="status">Status</th>
                                                <th class="text-center" id="status">Approved Status</th>
                                                 <!---------------rani 22-09-2026--->
                                                <?php 
                                                    $histrytable = "fin_dd_enquiry_msgs";
                                                    $stagenocol = "stage_no";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $stagenocol);
                                                ?>
                                                <!---------------rani 22-09-2026--->

                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>


                                        <?php
                                        if ($pgType == 'approve') {
                                            $result1 = "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no`, m.id as mid, m.fullname as mname , p.id as pid, p.organisation as pname FROM fin_ddtls as d INNER JOIN mstr_emp as m on d.created_by = m.id INNER JOIN prj_organisation as p on d.orgns_dd = p.id where d.status = '1' AND d.`created_by`= '" . $sessionid . "' ";
                                        } else if ($pgType == 'pending') {
                                            $result1 = "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no`, m.id as mid, m.fullname as mname , p.id as pid, p.organisation as pname FROM fin_ddtls as d INNER JOIN mstr_emp as m on d.created_by = m.id INNER JOIN prj_organisation as p on d.orgns_dd = p.id where (d.`status` = '0' OR d.`status` = '2') ";
                                        } else if ($pgType == 'cancel') {
                                            $result1 = "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no`, m.id as mid, m.fullname as mname , p.id as pid, p.organisation as pname FROM fin_ddtls as d INNER JOIN mstr_emp as m on d.created_by = m.id INNER JOIN prj_organisation as p on d.orgns_dd = p.id where d.status = '6'  And d.`created_by`='" . $_SESSION['ERP_SESS_ID'] . "'  ";
                                        } else if ($pgType == 'recheck') {
                                            $result1 = "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no`, m.id as mid, m.fullname as mname , p.id as pid, p.organisation as pname FROM fin_ddtls as d INNER JOIN mstr_emp as m on d.created_by = m.id INNER JOIN prj_organisation as p on d.orgns_dd = p.id where d.status = '3'  And d.`created_by`='" . $_SESSION['ERP_SESS_ID'] . "' ";
                                        } else if ($pgType == 'hold') {
                                            $result1 = "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no`, m.id as mid, m.fullname as mname, p.id as pid, p.organisation as pname FROM `fin_ddtls` d INNER JOIN `mstr_emp` m ON d.`created_by` = m.`id` INNER JOIN prj_organisation as p on d.orgns_dd = p.id WHERE d.status = '4' ";
                                        } else {
                                            $result1 = "SELECT d.`id`,d.`orgns_dd`,d.`dd_date`,d.`ddexpr_date`,d.`dd_no`,d.`dd_amt`,d.`benfry_dd`,d.`pbranch_dd`,d.`dd_accntno`,d.`dd_banknm`,d.`dd_bnkifsc`,d.`dd_ciforcrno`,d.`purpose_dd`,d.`dd_attch`,d.`created_by`,d.`status`,d.`stage_no`, m.id as mid, m.fullname as mname , p.id as pid, p.organisation as pname FROM fin_ddtls as d INNER JOIN mstr_emp as m on d.created_by = m.id INNER JOIN prj_organisation as p on d.orgns_dd = p.id WHERE d.`status`!='10' ";
                                        } 
                                        ?>

                                        <tbody>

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

<script>
    $(document).ready(function() {

        var tab_link = window.location.href;
        var tab = tab_link.split('=')[1];
        if (tab == 'approve') {
            sessionStorage.setItem('current_status', 1);
            $('#menu_apprv').addClass('active');
            $('#menu_all').removeClass('active');
            $('#menu_pending').removeClass('active');
            $('#menu_cancel').removeClass('active');
            $('#menu_recheck').removeClass('active');
            $('#menu_hold').removeClass('active');

        } else if (tab == 'pending') {
            sessionStorage.setItem('current_status', 0);
            $('#menu_apprv').removeClass('active');
            $('#menu_all').removeClass('active');
            $('#menu_pending').addClass('active');
            $('#menu_cancel').removeClass('active');
            $('#menu_recheck').removeClass('active');
            $('#menu_hold').removeClass('active');

        } else if (tab == 'cancel') {
            sessionStorage.setItem('current_status', 6);
            $('#menu_apprv').removeClass('active');
            $('#menu_all').removeClass('active');
            $('#menu_pending').removeClass('active');
            $('#menu_cancel').addClass('active');
            $('#menu_recheck').removeClass('active');
            $('#menu_hold').removeClass('active');

        } else if (tab == 'recheck') {
            sessionStorage.setItem('current_status', 3);
            $('#menu_apprv').removeClass('active');
            $('#menu_all').removeClass('active');
            $('#menu_pending').removeClass('active');
            $('#menu_cancel').removeClass('active');
            $('#menu_recheck').addClass('active');
            $('#menu_hold').removeClass('active');

        } else if (tab == 'hold') {
            sessionStorage.setItem('current_status', 4);
            $('#menu_apprv').removeClass('active');
            $('#menu_all').removeClass('active');
            $('#menu_pending').removeClass('active');
            $('#menu_cancel').removeClass('active');
            $('#menu_recheck').removeClass('active');
            $('#menu_hold').addClass('active');
        } else {
            sessionStorage.setItem('current_status', 10);
            $('#menu_apprv').removeClass('active');
            $('#menu_all').addClass('active');
            $('#menu_pending').removeClass('active');
            $('#menu_cancel').removeClass('active');
            $('#menu_recheck').removeClass('active');
            $('#menu_hold').removeClass('active');
        }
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

        var pgNm = "mngdd"; //sailesh 
        var pg_type = $('#pg_type').val() || '';
        current = current || 1;
        start = (start === undefined || start === null || start === '') ? 0 : start;
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var emp_name = $('#emp_name').val();
        var dd_no = $('#dd_no').val();
        var account_no = $('#account_no').val();
        var bank_nm = $('#bank_nm').val();
        var status = $('#status').val();
        var organisation = $('#organisation').val();
        var pf = $('#pf').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND DATE(d.`dd_date`) BETWEEN '" + fdt + "' AND '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND DATE(d.`dd_date`) >= '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND DATE(d.`dd_date`) <= '" + tdt + "'";
        }
        if (emp_name != '') {
            query += " AND d.`created_by` = '" + emp_name + "'";
        }
        if (dd_no != '') {
            query += " AND d.`dd_no` ='" + dd_no + "' ";
        }
        if (account_no != '') {
            query += " AND d.`dd_accntno`  ='" + account_no + "'";
        }
        if (bank_nm != '') {
            query += " AND d.`dd_banknm`  ='" + bank_nm + "'";
        }
        if (organisation != '') {
            query += " AND d.`orgns_dd`  ='" + organisation + "'";
        }
        if (status != '') {
            if (status == '0') {
                query += " AND (d.`status` ='" + 0 + "' OR d.`status` ='" + 2 + "') ";
            } else {
                query += " AND d.`status` ='" + status + "' ";
            }
        }
        if (altbsurch != '') {
            query += " AND (d.`dd_date` LIKE '%" + altbsurch + "%' OR  d.`ddexpr_date` LIKE '%" + altbsurch +
                "%' OR d.`dd_no` LIKE '%" + altbsurch + "%' OR d.`dd_accntno` LIKE '%" + altbsurch +
                "%' OR d.`dd_banknm` LIKE '%" + altbsurch + "%' OR d.`dd_amt` LIKE '%" + altbsurch +
                "%' OR d.`benfry_dd` LIKE '%" + altbsurch + "%' OR d.`pbranch_dd` LIKE '%" + altbsurch + "%' OR p.`organisation` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%')";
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
            sortby = " ORDER BY `d`.`id` DESC";
        }

        if (field == 'sl_no') {
            query += " ORDER BY `d`.`id`  ";
        }
        if (field == 'organisation') {
            query += " ORDER BY `d`.`orgns_dd` ";
        }
        if (field == 'dd_no') {
            query += " ORDER BY `d`.`dd_no`";
        }
        if (field == 'dd_date') {
            query += " ORDER BY `d`.`dd_date`";
        }
        if (field == 'dd_exp') {
            query += " ORDER BY `d`.`ddexpr_date`";
        }
        if (field == 'dd_amt') {
            query += " ORDER BY `d`.`dd_amt`";
        }
        if (field == 'dd_beneficiary') {
            query += " ORDER BY `d`.`benfry_dd`";
        }
        if (field == 'paybleBranch') {
            query += " ORDER BY `d`.`pbranch_dd` ";
        }
        if (field == 'dd_banknm') {
            query += " ORDER BY `d`.`dd_banknm` ";
        }
        if (field == 'dd_accntno') {
            query += " ORDER BY `d`.`dd_accntno` ";
        }
        if (field == 'dd_rby') {
            query += " ORDER BY `d`.`created_by` ";
        }
        if (field == 'status') {
            query += " ORDER BY `d`.`status`";
        }

        query += sortby;
        //alert(query);
        $.ajax({
            url: "get_dd_table_data.php",
            method: "POST",
            dataType: "json",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                pg_type: pg_type,
                pcount: pcount
            },
            beforeSend: function() {
                $('#preloader-background').remove();
                $('body').append(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                $('tbody').html(data.tbl);
                $('#rows_count').html(data.pgHtml);
            },
            error: function() {
                $('tbody').html('<tr><td class="text-center" colspan="13">No Records Found</td></tr>');
                $('#rows_count').html('');
            },
            complete: function() {
                $('#preloader-background').remove();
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


    function tabfunction(val) {
        var tabvalue = val;
        sessionStorage.setItem('current_status', tabvalue);
    }

    function getCurrentTabId() {
        var tabvalue = sessionStorage.getItem('current_status');
        var pgType = $('#pg_type').val();

        if (tabvalue) {
            return tabvalue;
        }

        if (pgType == 'approve') {
            return '1';
        }
        if (pgType == 'pending') {
            return '0';
        }
        if (pgType == 'cancel') {
            return '6';
        }
        if (pgType == 'recheck') {
            return '3';
        }
        if (pgType == 'hold') {
            return '4';
        }

        return '10';
    }

    function downloadpdf() {
        var tabid = getCurrentTabId();
        var session_id = $('#session_id').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var emp_name = $('#emp_name').val();
        var dd_no = $('#dd_no').val();
        var account_no = $('#account_no').val();
        var bank_nm = $('#bank_nm').val();
        var status = $('#status').val();
        var organisation = $('#organisation').val();
        var altbsurch = $('#altbsurch').val();

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/dd_download_pdf.php?id=" + tabid +
            "&sesid=" + session_id + "&from_date=" + fdt +
            "&to_date=" + tdt + "&emp_name=" + emp_name + "&dd_no=" + dd_no + "&account_no=" + account_no +
            "&bank_nm=" + bank_nm + "&organisation=" + organisation + "&status=" + status + "&altbsurch=" + altbsurch);
        allActivity('PDF Data');
    }

    function downloadexcel() {
        var tabid = getCurrentTabId();
        var session_id = $('#session_id').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var emp_name = $('#emp_name').val();
        var dd_no = $('#dd_no').val();
        var account_no = $('#account_no').val();
        var bank_nm = $('#bank_nm').val();
        var status = $('#status').val();
        var organisation = $('#organisation').val();
        var altbsurch = $('#altbsurch').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/dd_downlaod_excel.php?id=" + tabid +
            "&sesid=" + session_id + "&from_date=" + fdt +
            "&to_date=" + tdt + "&emp_name=" + emp_name + "&dd_no=" + dd_no + "&account_no=" + account_no +
            "&bank_nm=" + bank_nm + "&organisation=" + organisation + "&status=" + status + "&altbsurch=" + altbsurch);
        // All Activity Details Santosh
        allActivity('Excel Data');
        // End
    }



    function downloadexcel_all() {
        var tabid = getCurrentTabId();
        var session_id = $('#session_id').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var emp_name = $('#emp_name').val();
        var dd_no = $('#dd_no').val();
        var account_no = $('#account_no').val();
        var bank_nm = $('#bank_nm').val();
        var status = $('#status').val();
        var organisation = $('#organisation').val();
        var altbsurch = $('#altbsurch').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/alldd_downlaod_excel.php?id=" + tabid +
            "&sesid=" + session_id + "&from_date=" + fdt +
            "&to_date=" + tdt + "&emp_name=" + emp_name + "&dd_no=" + dd_no + "&account_no=" + account_no +
            "&bank_nm=" + bank_nm + "&organisation=" + organisation + "&status=" + status + "&altbsurch=" + altbsurch);
        // All Activity Details Santosh
        allActivity('All Excel Data');
        // End
    }
    // AJAX function to all activity details Santosh 
    var module = "Finance";
    var sub_module = "All Security Type";
    var sub_sub_module = "DD";
    var sub_sub_module2 = "DD Processing";
    var module_dtls = "finance/security/alldd.php";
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