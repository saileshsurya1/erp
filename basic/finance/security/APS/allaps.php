<?php
require_once('../../../auth.php');

require_once('../../../config.php');
//include('mng_loc_count_fuction.php'); 
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');
require_once '../../../new_header.php';
?>
<title>ALL APS : Suryam Group</title>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_apsdtls";
$histrytable = "fin_aps_enquiry_msgs";
$status = "status";
$stage = "stage_no";
$created_by = "created_by";
$url = "finance/security/APS/allaps.php";
$menuid = getMenuById($con, $url);
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable, '', '');
//die;
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}

$notificationmsg = "APS No: " . $financ_no . "  approved by approver :  " . $created_nm . "Now Waiting For Your Approval"; //die;//notification msg
sendWfnotification($con, $notificationmsg, $last_id, "APS", '0', $amount, $emp_id_dtls, "finance/security/APS/allaps.php", $sessionid);
saveNotice($con, $last_id, "APS No", '0', $menuurl, $amount, $notificationmsg, $emp_id_dtls, $_SESSION['ERP_SESS_ID'], $datetime);

?>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<style type="text/css">
    /*table sticky Deenabandhu*/
    #pro_id thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    .table-responsive {
        overflow-x: unset;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #pro_id thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }

    /*table sticky End*/
</style>



<div id="page-wrapper">
    <section class="top-sec">
        <div class="row mt-2">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="clearfix p-1 panel-heading">
                        <input type="hidden" name="pg_type" id="pg_type" value="<?php echo $_GET['pg_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 p-0">
                            <?php
                            $allcount = mysqli_query($con, "SELECT `id` FROM `fin_apsdtls`");
                            $count_rows = mysqli_num_rows($allcount);

                            $fd_apprv = mysqli_query($con, "SELECT `id` FROM `fin_apsdtls` WHERE  `status`='1' AND  `created_by`= '" . $sessionid . " ' ");
                            $cntaprv = mysqli_num_rows($fd_apprv);

                            $fd_rechk = mysqli_query($con, "SELECT `id` FROM `fin_apsdtls` WHERE `created_by`='$_SESSION[ERP_SESS_ID]' AND `status`='3' ");
                            $cntrchk = mysqli_num_rows($fd_rechk);

                            $fd_cancel = mysqli_query($con, "SELECT `id` FROM `fin_apsdtls` WHERE `status`='6'  AND  `created_by`= '" . $sessionid . " ' ");
                            $cnt_cancel = mysqli_num_rows($fd_cancel);

                            $fdhold = mysqli_query($con, "SELECT x.id as fdid, h.aps_id as foreingid, h.check_status, h.created_by as hc_by FROM fin_apsdtls as x INNER JOIN fin_aps_enquiry_msgs as h ON x.id = h.aps_id WHERE h.check_status = '4' AND x.status= '4' AND h.created_by ='" . $sessionid . " '");
                            $fdhold_count = mysqli_num_rows($fdhold);


                            // $fdhold = mysqli_query($con, "SELECT DISTINCT x.financ_no, x.*, m.fullname, o.organisation, b.bnkname, f.subtypenm FROM `fin_financer_dtls` AS x INNER JOIN mstr_emp AS m ON m.id = x.created_by INNER JOIN prj_organisation AS o ON o.id = x.orgnz_id INNER JOIN fin_bank AS b ON b.id = x.bank_id INNER JOIN fin_grouping_subtype AS f ON f.id = x.finacer_id INNER JOIN fin_fincr_hist_msgs AS h ON x.financ_no = h.finacer_id INNER JOIN mstr_emp AS emp ON emp.id = h.created_by WHERE h.check_status = '4' AND x.status= '4' AND h.created_by ='" . $sessionid . " ' GROUP BY `financ_no`");

                            $fdhold_count = mysqli_num_rows($fdhold);

                            ?>
                            <ul class="nav nav-tabs" id="menu">
                                <li class="active" id="menu_all"><a href="allaps.php?pg_type=all"
                                        onclick="tabfunction('10')" class="btn btn-md">ALL <span
                                            class="badge"><?php if ($count_rows != 0) {
                                                                echo $count_rows;
                                                            } ?></span></a>
                                </li>
                                <li class="" id="menu_apprv"><a href="allaps.php?pg_type=approve"
                                        onclick="tabfunction('1')" class="btn btn-md">Approved <span
                                            class="badge"><?= $cntaprv ?: 0 ?></span></a></li>
                                <li class="" id="menu_pending"><a href="allaps.php?pg_type=pending"
                                        onclick="tabfunction('0')" class="btn btn-md ">Pending <span
                                            class="badge"><?= $pcount ?: 0 ?></span></a></li>
                                <li class="" id="menu_cancel"><a href="allaps.php?pg_type=cancel"
                                        onclick="tabfunction('6')" class="btn btn-md ">Reject <span
                                            class="badge"><?= $cnt_cancel ?: 0 ?></span></a>
                                </li>
                                <li class="" id="menu_recheck"><a href="allaps.php?pg_type=recheck"
                                        onclick="tabfunction('3')" class="btn btn-md">Recheck <span
                                            class="badge"><?= $cntrchk ?: 0 ?></span></a></li>
                                <li class="" id="menu_hold"><a href="allaps.php?pg_type=hold" onclick="tabfunction('4')"
                                        class="btn btn-md">Hold <span
                                            class="badge"><?= $fdhold_count ?: 0 ?></a>
                                </li>
                            </ul>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                            <h4 class="fw-bolder text-center">All APS</h4>
                            <marquee>
                                <p class="mb-0 text-danger">All APS Listing</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id"
                                    value=<?php echo $_SESSION[ERP_SESS_ID]; ?>>
                                <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel with all field"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/finance/security/APS/add_aps.php"
                                    class="btn btn-primary btn-xs fw-bolder">ADD APS</a>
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
                                                <select name="slctorg" class="form-control select2" id="slctorg"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Oraganisation</option>
                                                    <?php $slctqry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation");
                                                    while ($fetchorg = mysqli_fetch_object($slctqry)) { ?>
                                                        <option value="<?php echo $fetchorg->id; ?>">
                                                            <?php echo $fetchorg->organisation; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="slcdept" class="form-control select2" id="slcdept"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Department</option>
                                                    <?php $slctqry = mysqli_query($con, "SELECT id,department FROM tend_department");
                                                    while ($fetchorg = mysqli_fetch_object($slctqry)) { ?>
                                                        <option value="<?php echo $fetchorg->id; ?>">
                                                            <?php echo $fetchorg->department; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="fd_no" class="form-control select2" id="fd_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select APS No</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.id FROM fin_apsdtls as f");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->id; ?>">
                                                            <?php echo "aps" . $fetchemprs->id; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="tender_no" class="form-control select2" id="tender_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Tender No</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.`aps_tender_no`, t.`order_entry_id` FROM `fin_apsdtls` AS f INNER JOIN `tend_loi` AS t ON t.`id` = f.`aps_tender_no`");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->aps_tender_no; ?>">
                                                            <?php echo $fetchemprs->order_entry_id; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="sname" class="form-control select2" id="sname"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select State Name</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.`state_aps`, t.`sname`FROM fin_apsdtls AS f INNER JOIN prj_state AS t ON t.id = f.state_aps");

                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->state_aps; ?>">
                                                            <?php echo $fetchemprs->sname; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="assignby" class="form-control select2" id="emp_name"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Raised By</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT m.id, m.fullname FROM  mstr_emp as m ");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                        <option value="<?php echo $fetchemprs->id; ?>">
                                                            <?php echo $fetchemprs->fullname; ?></option>
                                                    <?php } ?>

                                                </select>

                                            </div>
                                        </div>
                                        <?php
                                        $tttype = $_GET['pg_type']; ?>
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

                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6">
                                            <div class="num_rows">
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

                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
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
                                                <th id="aps_id" class="text-center">APS NO.</th>
                                                <th class="text-center" id="organz">Organisation</th>
                                                <th class="text-center" id="tend">Tender No</th>
                                                <th class="text-center" id="state">State</th>
                                                <th class="text-center" id="dept">Dept</th>
                                                <th class="text-center" id="aps_amnt">Amount</th>
                                                <th class="text-center" id="aps_dt">APS Date</th>
                                                <th class="text-center" id="return_dt">Returnable Date</th>
                                                <th class="text-center" id="raised">Raised By</th>
                                                <th class="text-center" id="status">Status Details</th>
                                                <th class="text-center" id="aprov_sts">Approved Status</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        if ($_GET['pg_type'] == 'approve') {
                                            $result1 = "SELECT x.`id`,x.`orgnstion`,x.`aps_amnt`,x.`apsd_dt`,x.`created_on`,x.`return_dt`,x.`aps_tender_no`,x.`dept_aps`,x.`created_by`,x.`status`,x.`stage_no`, m.fullname, o.organisation , t.order_entry_id , d.department ,s.sname FROM fin_apsdtls x INNER JOIN mstr_emp m ON x.created_by = m.id INNER JOIN prj_organisation o ON o.id = x.orgnstion INNER JOIN tend_loi t ON t.id = x.aps_tender_no INNER JOIN tend_department d ON d.id = x.dept_aps INNER JOIN prj_state s ON s.id = x.state_aps WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "'";
                                        } else if ($_GET['pg_type'] == 'pending') {
                                            $result1 = "SELECT x.`id`,x.`orgnstion`,x.`aps_amnt`,x.`apsd_dt`,x.`created_on`,x.`return_dt`,x.`aps_tender_no`,x.`dept_aps`,x.`created_by`,x.`status`,x.`stage_no`, m.fullname, o.organisation , t.order_entry_id , d.department ,s.sname FROM fin_apsdtls x INNER JOIN mstr_emp m ON x.created_by = m.id INNER JOIN prj_organisation o ON o.id = x.orgnstion INNER JOIN tend_loi t ON t.id = x.aps_tender_no INNER JOIN tend_department d ON d.id = x.dept_aps INNER JOIN prj_state s ON s.id = x.state_aps WHERE (x.`status` = '0' OR x.`status` = '2') ";
                                        } else if ($_GET['pg_type'] == 'cancel') {
                                            $result1 = "SELECT    x.`id`,x.`orgnstion`,x.`aps_amnt`,x.`aps_tender_no`,x.`apsd_dt`,t.`order_entry_id`,x.`state_aps`,x.`dept_aps`,x.`aps_amnt`,x.`created_on`,x.`return_dt`,x.`created_by`,x.`status`,x.`stage_no`,m.fullname,o.organisation,d.department,s.sname FROM fin_apsdtls x INNER JOIN mstr_emp m ON x.created_by = m.id INNER JOIN prj_organisation o ON o.id = x.orgnstion INNER JOIN tend_loi t ON t.id = x.aps_tender_no INNER JOIN tend_department d ON d.id = x.dept_aps INNER JOIN prj_state s ON s.id = x.state_aps WHERE x.`status` = '6' AND x.`created_by`= '" . $sessionid . "' ";
                                        } else if ($_GET['pg_type'] == 'recheck') {
                                            $result1 = "SELECT x.*,m.fullname , o.organisation,d.department,t.`order_entry_id`,s.sname, h.aps_id , h.check_status, h.created_by as hc_by FROM fin_apsdtls as x INNER JOIN fin_aps_enquiry_msgs as h ON x.id = h.aps_id INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN prj_organisation o ON o.id = x.orgnstion INNER JOIN prj_state s ON s.id = x.state_aps INNER JOIN tend_loi t ON t.id = x.aps_tender_no INNER JOIN tend_department d ON d.id = x.dept_aps WHERE h.check_status = '3' AND x.`status` = '3'  AND h.`created_by`= '" . $sessionid . "' ";
                                        } else if ($_GET['pg_type'] == 'hold') {
                                            $result1 = "SELECT x.*,m.fullname , o.organisation,d.department,t.`order_entry_id`,s.sname, h.aps_id , h.check_status, h.created_by as hc_by FROM fin_apsdtls as x INNER JOIN fin_aps_enquiry_msgs as h ON x.id = h.aps_id INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN prj_organisation o ON o.id = x.orgnstion INNER JOIN prj_state s ON s.id = x.state_aps INNER JOIN tend_loi t ON t.id = x.aps_tender_no INNER JOIN tend_department d ON d.id = x.dept_aps WHERE h.check_status = '4' AND x.status= '4' AND h.created_by ='" . $sessionid . "'";
                                        } else {
                                            $result1 = "SELECT x.`id`,x.`orgnstion`,x.`aps_amnt`,x.`apsd_dt`,x.`created_on`,x.`return_dt`,x.`aps_tender_no`,x.`dept_aps`,x.`created_by`,x.`status`,x.`stage_no`, m.fullname, o.organisation , t.order_entry_id , d.department ,s.sname FROM fin_apsdtls x INNER JOIN mstr_emp m ON x.created_by = m.id INNER JOIN prj_organisation o ON o.id = x.orgnstion INNER JOIN tend_loi t ON t.id = x.aps_tender_no INNER JOIN tend_department d ON d.id = x.dept_aps INNER JOIN prj_state s ON s.id = x.state_aps WHERE x.status != '10'";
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
<?php require_once('../../../new_footer.php'); ?>

<script>
    //tooltip mouseover PDF / xsl
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
    $(document).ready(function() {

        var tab_link = window.location.href;
        var tab = tab_link.split('=')[1];
        if (tab == 'approve') {
            $('#menu_apprv').addClass('active');
            $('#menu_all').removeClass('active');
            $('#menu_pending').removeClass('active');
            $('#menu_cancel').removeClass('active');
            $('#menu_recheck').removeClass('active');
            $('#menu_hold').removeClass('active');
            sessionStorage.setItem('current_status', 1);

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

        var pgNm = "mngaps";
        var pg_type = $('#pg_type').val();

        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
            //alert(start);
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var emp_name = $('#emp_name').val();
        var fd_no = $('#fd_no').val();
        var tender_no = $('#tender_no').val();
        var sname = $('#sname').val();
        var status = $('#status').val();
        var org = $('#slctorg').val();
        var dept = $('#slcdept').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";


        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.`apsd_dt` AS DATE) >= '" + fdt + "' AND CAST(x.`return_dt` AS DATE) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`apsd_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`return_dt` = '" + tdt + "'";
        }
        if (emp_name != '') {
            query += " AND x.`created_by` = '" + emp_name + "'";
        }
        if (fd_no != '') {
            query += " AND x.`id` ='" + fd_no + "' ";
        }
        if (tender_no != '') {
            query += " AND x.`aps_tender_no`  ='" + tender_no + "'";
        }
        if (sname != '') {
            query += " AND x.`state_aps`  ='" + sname + "'";
        }
        if (org != '') {
            query += " AND o.`id`  ='" + org + "'";
        }
        if (dept != '') {
            query += " AND x.`dept_aps`  ='" + dept + "'";
        }
        if (field == 'aps_dt') {
            query += " ORDER BY `x`.`apsd_dt` ";
        }
        if (status != '') {
            if (status == '0') {
                query += " AND (x.`status` ='" + 0 + "' OR x.`status` ='" + 2 + "') ";
            } else {
                query += " AND x.`status` ='" + status + "' ";
            }

        }
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.`apsd_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR " +
                "DATE_FORMAT(x.`return_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR " +
                "CONCAT('aps', x.`id`) LIKE '%" + altbsurch + "%' OR " +
                "x.`aps_amnt` LIKE '%" + altbsurch + "%' OR " +
                "o.`organisation` LIKE '%" + altbsurch + "%' OR " +
                "d.`department` LIKE '%" + altbsurch + "%' OR " +
                "s.`sname` LIKE '%" + altbsurch + "%' OR " +
                "m.`fullname` LIKE '%" + altbsurch + "%' OR " +
                "t.`order_entry_id` LIKE '%" + altbsurch + "%')";
        }

        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DEuSC";
            field = descsortfield;
        } else {
            sortby = "ORDER BY `x`.`id` DESC ";
        }

        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'aps_id') {
            query += " ORDER BY `x`.`apsd_dt` ";
        }
        if (field == 'organz') {
            query += " ORDER BY `x`.`orgnstion`";
        }
        if (field == 'tend') {
            query += " ORDER BY `x`.`aps_tender_no`";
        }
        if (field == 'state') {
            query += "ORDER BY `x`.`state_aps`";
        }
        if (field == 'dept') {
            query += " ORDER BY `x`.`dept_aps`";
        }
        if (field == 'aps_amnt') {
            query += " ORDER BY `x`.`aps_amnt`";
        }
        if (field == 'raised') {
            query += " ORDER BY `x`.`created_by`";
        }
        if (field == 'return_dt') {
            query += " ORDER BY `x`.`return_dt` ";
        }


        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'aprov_sts') {
            query += " ORDER BY `o`.`status`";
        }


        query += sortby;
        console.log(query);
        $.ajax({
            url: "get_table_data.php",
            method: "POST",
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
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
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


    function tabfunction(val) {
        var tabvalue = val;
        sessionStorage.setItem('current_status', tabvalue);
    }

    function downloadexcel() {
        var tabvalue = sessionStorage.getItem('current_status');
        var session_id = $('#session_id').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var aps_id = $('#fd_no').val();
        var organz = $('#slctorg').val();
        var tend = $('#tender_no').val();
        var state = $('#sname').val();
        var dept = $('#slcdept').val();
        var aps_amnt = $('#aps_amnt').val();
        var return_dt = $('#return_dt').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pg_type = $('#pg_type').val();
        var raised = $('#emp_name').val();



        if (tabvalue == '') {
            var tabid = '10';

        } else {
            var tabid = tabvalue;

        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/APS/aps_downlaod_excel.php?id=" + tabid + "&sesid=" + session_id + "&from_date=" + fdt + "&to_date=" + tdt + "&organz=" + organz +
            "&tend=" + tend + "&state=" + state + "&dept=" + dept + "&aps_amnt=" + aps_amnt +
            "&return_dt=" + return_dt + "&status=" + status + "&aps_id=" + aps_id + "&pg_type=" + pg_type + "&altbsurch=" + altbsurch + "&raised=" + raised);
        // All Activity Details Santosh
        allActivity('Excel Data');
        // End
    }

    function downloadexcel_all() {
        var tabvalue = sessionStorage.getItem('current_status');
        var session_id = $('#session_id').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var aps_id = $('#fd_no').val();
        var organz = $('#slctorg').val();
        var tend = $('#tender_no').val();
        var state = $('#sname').val();
        var dept = $('#slcdept').val();
        var aps_amnt = $('#aps_amnt').val();
        var return_dt = $('#return_dt').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pg_type = $('#pg_type').val();
        var raised = $('#emp_name').val();

        //alert(state);
        //alert(altbsurch);return false;
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;

        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/APS/allaps_downlaod_excel.php?id=" + tabid +
            "&sesid=" + session_id + "&from_date=" + fdt + "&to_date=" + tdt + "&organz=" + organz +
            "&tend=" + tend + "&state=" + state + "&dept=" + dept + "&aps_amnt=" + aps_amnt +
            "&return_dt=" + return_dt + "&status=" + status + "&aps_id=" + aps_id + "&pg_type=" + pg_type + "&altbsurch=" + altbsurch + "&raised=" + raised);
        // All Activity Details Santosh
        allActivity('All Excel Data');
        // End
    }

    function downloadpdf() {
        var tabvalue = sessionStorage.getItem('current_status');
        var session_id = $('#session_id').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var aps_id = $('#fd_no').val();
        var organz = $('#slctorg').val();
        var tend = $('#tender_no').val();
        var state = $('#sname').val();
        var dept = $('#slcdept').val();
        var aps_amnt = $('#aps_amnt').val();
        var return_dt = $('#return_dt').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pg_type = $('#pg_type').val();
        var raised = $('#emp_name').val();



        if (tabvalue == '') {
            var tabid = '10';

        } else {
            var tabid = tabvalue;

        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/APS/aps_downlaod_pdf.php?id=" + tabid + "&sesid=" + session_id + "&from_date=" + fdt + "&to_date=" + tdt + "&organz=" + organz +
            "&tend=" + tend + "&state=" + state + "&dept=" + dept + "&aps_amnt=" + aps_amnt +
            "&return_dt=" + return_dt + "&status=" + status + "&aps_id=" + aps_id + "&pg_type=" + pg_type + "&altbsurch=" + altbsurch + "&raised=" + raised);
        // All Activity Details Santosh
        allActivity('PDF Data');
        // End
    }
    // AJAX function to all activity details Santosh 
    var module = "Finance";
    var sub_module = "All Security Type";
    var sub_sub_module = "APS";
    var sub_sub_module2 = "APS Processing";
    var module_dtls = "finance/security/APS/allaps.php";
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