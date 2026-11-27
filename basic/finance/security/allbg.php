<?php
require_once('../../auth.php');
require_once('../../config.php');
include('mng_bg_count_fuction.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
require_once '../../new_header.php';
?>
<script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>All BG : Suryam Group</title>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_bgdtls";
$histrytable = "fin_bg_enquiry_msgs";
$status = "status";
$stage = "stage_no";
$created_by = "created_by";
$sub_prjvar = '';
$dtlsrefidcol = "bg_id";
$dtlsstatuscol = "bg_status";
$tblid = 'id';
$url = "finance/security/allbg.php";
$menuid = getMenuById($con, $url);
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable);
// $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar='', $crt_empid='', $historytable='', $typefield = "", $typevalue="", $histrytable, $dtlsrefidcol, $created_by, $dtlsstatuscol, $tblid);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 pull-left">
                            <?php if (!(isset($_GET['bg_type'])) && $_GET['bg_type'] == "") {
                                $atv = 'active';
                            } else $atv = "";
                            if ((isset($_GET['bg_type'])) && $_GET['bg_type'] == "approve") {
                                $aatv = 'active';
                            } else $aatv = "";
                            if ((isset($_GET['bg_type'])) && $_GET['bg_type'] == "pending") {
                                $patv = 'active';
                            } else $patv = "";
                            if ((isset($_GET['bg_type'])) && $_GET['bg_type'] == "reject") {
                                $ratv = 'active';
                            } else $ratv = "";
                            if ((isset($_GET['bg_type'])) && $_GET['bg_type'] == "hold") {
                                $hatv = 'active';
                            } else $hatv = "";
                            if ((isset($_GET['bg_type'])) && $_GET['bg_type'] == "recheck") {
                                $reatv = 'active';
                            } else $reatv = "";
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="<?php echo  $atv; ?>"><a href="allbg.php" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = allbgcount($con); ?></span></a></li>
                                <li class="<?php echo $aatv; ?>"><a href="allbg.php?bg_type=approve" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count = checkbgcount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a href="allbg.php?bg_type=pending" onclick="tabfunction('0')">Pending<span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class="<?php echo  $ratv; ?>"><a href="allbg.php?bg_type=reject" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checkbgcount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="allbg.php?bg_type=hold" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checkbgholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="allbg.php?bg_type=recheck" onclick="tabfunction('3')">Recheck<span class="badge"><?php echo $count = checkbgcount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="bg_type" id="bg_type" value="<?php echo $_GET['bg_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">All BG</h4>
                            <marquee>
                                <p class="mb-0 text-danger">All BG Listing</p>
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
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <a onclick="downloadexcel_all(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/finance/security/add_bg.php" class="btn btn-primary btn-xs fw-bolder">ADD BG</a>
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
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group mb-1">
                                                    <label for="from_date">BG Created Date:</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="to_date">BG Expiry Date:</label>
                                                <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()" />
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cmpny_nme">Organisation : </label>
                                                    <select name="orgnstion" class="form-control select2" id="orgnstion" onChange="load_data('', 0)">
                                                        <option value="">Organisation</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.orgnstion AS orgnstn, m.id, m.organisation FROM fin_bgdtls as f INNER JOIN prj_organisation as m on f.orgnstion = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="bgdoc_no">BG Document No:</label>
                                                    <select name="bgdoc_no" class="form-control select2" id="bgdoc_no" onChange="load_data('', 0)">
                                                        <option value="">BG Document No</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.bgdoc_no FROM fin_bgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->bgdoc_no; ?>"><?php echo $fetchemprs->bgdoc_no; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="bg_amnt">BG Amount:</label>
                                                    <select name="bg_amnt" class="form-control select2" id="bg_amnt" onChange="load_data('', 0)">
                                                        <option value="">BG Amount:</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.bg_amnt FROM fin_bgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->bg_amnt; ?>"><?php echo $fetchemprs->bg_amnt; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="bg_bnknm">BANK NAME:</label>
                                                    <select name="bg_bnknm" class="form-control select2" id="bg_bnknm" onChange="load_data('', 0)">
                                                        <option value="">BANK NAME</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.bg_bnknm FROM fin_bgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->bg_bnknm; ?>"><?php echo $fetchemprs->bg_bnknm; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="dept_bg">Department:</label>
                                                    <select name="dept_bg" class="form-control select2" id="dept_bg" onChange="load_data('', 0)">
                                                        <option value="">Department</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.`dept_bg` FROM fin_bgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->dept_bg; ?>"><?php echo $fetchemprs->dept_bg; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="fullname">Prepared By:</label>
                                                    <select name="fullname" class="form-control select2" id="fullname" onChange="load_data('', 0)">
                                                        <option value="">Prepared By</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.created_by AS createBy, m.id, m.fullname FROM fin_bgdtls as f INNER JOIN mstr_emp as m on f.created_by = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="sanction_name">Sanction Id:</label>
                                                    <select name="sanction_name" class="form-control select2" id="sanction_name" onChange="load_data('', 0)">
                                                        <option value="">Sanction Id</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT sanction_name FROM fin_bgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->sanction_name; ?>"><?php echo $fetchemprs->sanction_name; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="isuedto">Issued To:</label>
                                                    <select name="isuedto" class="form-control select2" id="isuedto" onChange="load_data('', 0)">
                                                        <option value="">Issued To</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT isuedto FROM fin_bgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->isuedto; ?>"><?php echo $fetchemprs->isuedto; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="state_bg">State:</label>
                                                    <select name="state_bg" class="form-control select2" id="state_bg" onChange="load_data('', 0)">
                                                        <option value="">Select State</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.state_bg AS stte, m.id, m.sname FROM fin_bgdtls as f INNER JOIN prj_state as m on f.state_bg = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->sname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group mb-1">
                                                    <label for="from_date">Claim Date:</label>
                                                    <input type="date" name="claim_date" id="claim_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="status">Status:</label>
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
                                                <label for="pname">Search:</label>
                                                <div class="form-group input-group ">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search.." onkeyup="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onkeyup="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-2">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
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
                                            <div class="col-lg-6 col-md-6 col-sm-10 col-xs-12 mt-2">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                        <i class="fa-duotone fa-arrows-rotate"></i>
                                                    </a>
                                                    <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block; float:right;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center" id="sl_no">Sl No.</th>
                                                <th class="text-center" id="bgs_dt">BG Date</th>
                                                <th class="text-center" id="orgntn">Organisation</th>
                                                <th class="text-center" id="bgdocmnt_no">Document Number</th>
                                                <th class="text-center" id="bg_amount">BG Amount</th>
                                                <th class="text-center" id="bg_banknm">Bank Name</th>
                                                <th class="text-center" id="deptmnt_bg">Department</th>
                                                <th class="text-center" id="bgexpry_dt">Expiry Date</th>
                                                <th class="text-center" id="fullnme">Prepared By</th>
                                                <th class="text-center" id="sancname">Sanction Id</th>
                                                <th class="text-center" id="issdto">Issued To</th>
                                                <th class="text-center" id="state">State</th>
                                                <th class="text-center" id="clmdte">Claim Date</th>
                                                <th class="text-center" id="status">Status</th>
                                                <th class="text-center" id="status_details">Status Details</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($_GET['bg_type']) && $_GET['bg_type'] == 'approve') {
                                                $result1 = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`sanction_name`, x.`status`, x.`stage_no`, x.`created_on`, x.`bgexpr_dt`, x.`dept_bg`, x.`isuedto`, x.`state_bg`, x.`purpose_bg`, x.`in_favour_of`, x.`bgclaim_dt`, x.`bg_attch`,x.`totl_amnt`, x.`bgdoc_no`, x.`bgd_dt`, x.`bg_amnt`, x.`totl_amnt`, x.`bg_bnknm`, x.`bgclaim_dt`, m.fullname as raiser, o.organisation as orgn, s.sname as stte FROM `fin_bgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` INNER JOIN `prj_state` s ON x.`state_bg` = s.`id` WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else if ($_GET['bg_type'] == 'pending') {
                                                $result1 = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`sanction_name`, x.`status`, x.`stage_no`, x.`created_on`, x.`bgexpr_dt`, x.`dept_bg`, x.`isuedto`, x.`state_bg`, x.`purpose_bg`, x.`in_favour_of`, x.`bgclaim_dt`, x.`bg_attch`,x.`totl_amnt`, x.`bgdoc_no`, x.`bgd_dt`, x.`bg_amnt`, x.`totl_amnt`, x.`bg_bnknm`, x.`bgclaim_dt`, m.fullname as raiser, o.organisation as orgn, s.sname as stte FROM `fin_bgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` INNER JOIN `prj_state` s ON x.`state_bg` = s.`id` WHERE (x.`status` = '2' OR x.`status` = '0') AND x.`stage_no` = '" . $pending_count[1] . "'";
                                            } else if ($_GET['bg_type'] == 'reject') {
                                                $result1 = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`sanction_name`, x.`status`, x.`stage_no`, x.`created_on`, x.`bgexpr_dt`, x.`dept_bg`, x.`isuedto`, x.`state_bg`, x.`purpose_bg`, x.`in_favour_of`, x.`bgclaim_dt`, x.`bg_attch`,x.`totl_amnt`, x.`bgdoc_no`, x.`bgd_dt`, x.`bg_amnt`, x.`totl_amnt`, x.`bg_bnknm`, x.`bgclaim_dt`, m.fullname as raiser, o.organisation as orgn, s.sname as stte FROM `fin_bgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` INNER JOIN `prj_state` s ON x.`state_bg` = s.`id` WHERE x.`status` = '6' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else if ($_GET['bg_type'] == 'hold') {
                                                $result1 = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`sanction_name`, x.`status`, x.`stage_no`, x.`created_on`, x.`bgexpr_dt`, x.`dept_bg`, x.`isuedto`, x.`state_bg`, x.`purpose_bg`, x.`in_favour_of`, x.`bgclaim_dt`, x.`bg_attch`,x.`totl_amnt`, x.`bgdoc_no`, x.`bgd_dt`, x.`bg_amnt`, x.`totl_amnt`, x.`bg_bnknm`, x.`bgclaim_dt`, d.`bg_id`, e.`fullname` as raiser, emp.fullname as approver, o.organisation as orgn, s.sname as stte FROM fin_bgdtls as x LEFT JOIN fin_bg_enquiry_msgs as d on x.id = d.bg_id LEFT JOIN mstr_emp as e ON e.`id` = x.`created_by` LEFT JOIN mstr_emp as emp on emp.`id` = d.`created_by` LEFT JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` INNER JOIN `prj_state` s ON x.`state_bg` = s.`id` WHERE x.`status` = '4' AND d.`created_by` ='" . $sessionid . "' ";
                                            } else if ($_GET['bg_type'] == 'recheck') {
                                                $result1 = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`sanction_name`, x.`status`, x.`stage_no`, x.`created_on`, x.`bgexpr_dt`, x.`dept_bg`, x.`isuedto`, x.`state_bg`, x.`purpose_bg`, x.`in_favour_of`, x.`bgclaim_dt`, x.`bg_attch`,x.`totl_amnt`, x.`bgdoc_no`, x.`bgd_dt`, x.`bg_amnt`, x.`totl_amnt`, x.`bg_bnknm`, x.`bgclaim_dt`, m.fullname as raiser, o.organisation as orgn, s.sname as stte FROM `fin_bgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` INNER JOIN `prj_state` s ON x.`state_bg` = s.`id` WHERE x.`status` = '3' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else {
                                                $result1 = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`sanction_name`,  x.`status`, x.`stage_no`, x.`created_on`, x.`bgexpr_dt`, x.`dept_bg`, x.`isuedto`, x.`state_bg`, x.`purpose_bg`, x.`in_favour_of`, x.`bgclaim_dt`, x.`bg_attch`,x.`totl_amnt`, x.`bgdoc_no`, x.`bgd_dt`, x.`bg_amnt`, x.`totl_amnt`, x.`bg_bnknm`, x.`bgclaim_dt`, m.fullname as raiser, o.organisation as orgn, s.sname as stte FROM `fin_bgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` INNER JOIN `prj_state` s ON x.`state_bg` = s.`id`";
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

        var pgNm = "mngbg";
        var bg_type = $('#bg_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cdt = $('#claim_date').val();
        var orgnstion = $('#orgnstion').val();
        var bgdoc_no = $('#bgdoc_no').val();
        var bg_amnt = $('#bg_amnt').val();
        var bg_bnknm = $('#bg_bnknm').val();
        var dept_bg = $('#dept_bg').val();
        var fullname = $('#fullname').val();
        var sanction_name = $('#sanction_name').val();
        var isuedto = $('#isuedto').val();
        var state_bg = $('#state_bg').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.bgexpr_dt AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`bgexpr_dt` = '" + tdt + "'";
        } else if (cdt != '') {
            query += " AND x.`bgclaim_dt` = '" + cdt + "'";
        }
        if (orgnstion != '') {
            query += " AND x.`orgnstion` ='" + orgnstion + "' ";
        }
        if (bgdoc_no != '') {
            query += " AND x.`bgdoc_no` ='" + bgdoc_no + "' ";
        }
        if (bg_amnt != '') {
            query += " AND x.`bg_amnt` = '" + bg_amnt + "'";
        }
        if (bg_bnknm != '') {
            query += " AND x.`bg_bnknm`  ='" + bg_bnknm + "'";
        }
        if (dept_bg != '') {
            query += " AND x.`dept_bg`  ='" + dept_bg + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (sanction_name != '') {
            query += " AND x.`sanction_name` = '" + sanction_name + "'";
        }
        if (isuedto != '') {
            query += " AND x.`isuedto` = '" + isuedto + "'";
        }
        if (state_bg != '') {
            query += " AND x.`state_bg` = '" + state_bg + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.status = '0' OR x.status = '2')";
            } else {
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`bgexpr_dt` LIKE '%" + altbsurch +
                "%' OR  x.`bgexpr_dt` LIKE '%" + altbsurch + "%' OR x.`bgdoc_no` LIKE '%" + altbsurch +
                "%' OR x.`bg_amnt` LIKE '%" + altbsurch + "%' OR x.`bg_bnknm` LIKE '%" + altbsurch +
                "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR x.`isuedto` LIKE '%" + altbsurch +
                "%' OR x.`sanction_name` LIKE '%" + altbsurch + "%' OR x.`state_bg` LIKE '%" + altbsurch +
                "%' OR x.`dept_bg` LIKE '%" + altbsurch + "%' OR o.organisation LIKE '%" + altbsurch +
                "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (bg_type == "hold") {
                sortby = "GROUP BY x.id DESC"
            } else if (bg_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'bgs_dt') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'clmdte') {
            query += " ORDER BY `x`.`bgclaim_dt` ";
        }
        if (field == 'bgexpry_dt') {
            query += " ORDER BY `x`.`bgexpr_dt` ";
        }
        if (field == 'orgntn') {
            query += " ORDER BY `x`.`orgnstion`";
        }
        if (field == 'bgdocmnt_no') {
            query += " ORDER BY `x`.`bgdoc_no`";
        }
        if (field == 'bg_amount') {
            query += " ORDER BY `x`.`bg_amnt`";
        }
        if (field == 'bg_banknm') {
            query += " ORDER BY `x`.`bg_bnknm`";
        }
        if (field == 'deptmnt_bg') {
            query += " ORDER BY `x`.`dept_bg`";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'sancname') {
            query += " ORDER BY `x`.`sanction_name` ";
        }
        if (field == 'issdto') {
            query += " ORDER BY `x`.`isuedto` ";
        }
        if (field == 'state') {
            query += " ORDER BY `x`.`state_bg` ";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }
        query += sortby;
        $.ajax({
            url: "get_bg_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                bg_type: bg_type,
                pcount: pcount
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

    function tabfunction(val) {
        var tabvalue = val;
        sessionStorage.setItem('current_status', tabvalue);
    }

    function downloadexcel() {
        var pgNm = "mngbg";
        var bg_type = $('#bg_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cdt = $('#claim_date').val();
        var orgnstion = $('#orgnstion').val();
        var bgdoc_no = $('#bgdoc_no').val();
        var bg_amnt = $('#bg_amnt').val();
        var bg_bnknm = $('#bg_bnknm').val();
        var dept_bg = $('#dept_bg').val();
        var fullname = $('#fullname').val();
        var sanction_name = $('#sanction_name').val();
        var isuedto = $('#isuedto').val();
        var state_bg = $('#state_bg').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.bgexpr_dt AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`bgexpr_dt` = '" + tdt + "'";
        } else if (cdt != '') {
            query += " AND x.`bgclaim_dt` = '" + cdt + "'";
        }
        if (orgnstion != '') {
            query += " AND x.`orgnstion` ='" + orgnstion + "' ";
        }
        if (bgdoc_no != '') {
            query += " AND x.`bgdoc_no` ='" + bgdoc_no + "' ";
        }
        if (bg_amnt != '') {
            query += " AND x.`bg_amnt` = '" + bg_amnt + "'";
        }
        if (bg_bnknm != '') {
            query += " AND x.`bg_bnknm`  ='" + bg_bnknm + "'";
        }
        if (dept_bg != '') {
            query += " AND x.`dept_bg`  ='" + dept_bg + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (sanction_name != '') {
            query += " AND x.`sanction_name` = '" + sanction_name + "'";
        }
        if (isuedto != '') {
            query += " AND x.`isuedto` = '" + isuedto + "'";
        }
        if (state_bg != '') {
            query += " AND x.`state_bg` = '" + state_bg + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.status = '0' OR x.status = '2')";
            } else {
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`bgexpr_dt` LIKE '%" + altbsurch +
                "%' OR  x.`bgexpr_dt` LIKE '%" + altbsurch + "%' OR x.`bgdoc_no` LIKE '%" + altbsurch +
                "%' OR x.`bg_amnt` LIKE '%" + altbsurch + "%' OR x.`bg_bnknm` LIKE '%" + altbsurch +
                "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR x.`isuedto` LIKE '%" + altbsurch +
                "%' OR x.`sanction_name` LIKE '%" + altbsurch + "%' OR x.`state_bg` LIKE '%" + altbsurch +
                "%' OR x.`dept_bg` LIKE '%" + altbsurch + "%' OR o.organisation LIKE '%" + altbsurch +
                "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (bg_type == "hold") {
                sortby = "GROUP BY x.id DESC"
            } else if (bg_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'bgs_dt') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'clmdte') {
            query += " ORDER BY `x`.`bgclaim_dt` ";
        }
        if (field == 'bgexpry_dt') {
            query += " ORDER BY `x`.`bgexpr_dt` ";
        }
        if (field == 'orgntn') {
            query += " ORDER BY `x`.`orgnstion`";
        }
        if (field == 'bgdocmnt_no') {
            query += " ORDER BY `x`.`bgdoc_no`";
        }
        if (field == 'bg_amount') {
            query += " ORDER BY `x`.`bg_amnt`";
        }
        if (field == 'bg_banknm') {
            query += " ORDER BY `x`.`bg_bnknm`";
        }
        if (field == 'deptmnt_bg') {
            query += " ORDER BY `x`.`dept_bg`";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'sancname') {
            query += " ORDER BY `x`.`sanction_name` ";
        }
        if (field == 'issdto') {
            query += " ORDER BY `x`.`isuedto` ";
        }
        if (field == 'state') {
            query += " ORDER BY `x`.`state_bg` ";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }

        query += sortby;
        $.ajax({
            url: "bg_excel_download.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                bg_type: bg_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'allbg_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
        // All Activity Details Santosh
        allActivity('Excel Data');
        // End
    }

    function downloadexcel_all() {
        var pgNm = "mngbg";
        var bg_type = $('#bg_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cdt = $('#claim_date').val();
        var orgnstion = $('#orgnstion').val();
        var bgdoc_no = $('#bgdoc_no').val();
        var bg_amnt = $('#bg_amnt').val();
        var bg_bnknm = $('#bg_bnknm').val();
        var dept_bg = $('#dept_bg').val();
        var fullname = $('#fullname').val();
        var sanction_name = $('#sanction_name').val();
        var isuedto = $('#isuedto').val();
        var state_bg = $('#state_bg').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.bgexpr_dt AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`bgexpr_dt` = '" + tdt + "'";
        } else if (cdt != '') {
            query += " AND x.`bgclaim_dt` = '" + cdt + "'";
        }
        if (orgnstion != '') {
            query += " AND x.`orgnstion` ='" + orgnstion + "' ";
        }
        if (bgdoc_no != '') {
            query += " AND x.`bgdoc_no` ='" + bgdoc_no + "' ";
        }
        if (bg_amnt != '') {
            query += " AND x.`bg_amnt` = '" + bg_amnt + "'";
        }
        if (bg_bnknm != '') {
            query += " AND x.`bg_bnknm`  ='" + bg_bnknm + "'";
        }
        if (dept_bg != '') {
            query += " AND x.`dept_bg`  ='" + dept_bg + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (sanction_name != '') {
            query += " AND x.`sanction_name` = '" + sanction_name + "'";
        }
        if (isuedto != '') {
            query += " AND x.`isuedto` = '" + isuedto + "'";
        }
        if (state_bg != '') {
            query += " AND x.`state_bg` = '" + state_bg + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.status = '0' OR x.status = '2')";
            } else {
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`bgexpr_dt` LIKE '%" + altbsurch +
                "%' OR  x.`bgexpr_dt` LIKE '%" + altbsurch + "%' OR x.`bgdoc_no` LIKE '%" + altbsurch +
                "%' OR x.`bg_amnt` LIKE '%" + altbsurch + "%' OR x.`bg_bnknm` LIKE '%" + altbsurch +
                "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR x.`isuedto` LIKE '%" + altbsurch +
                "%' OR x.`sanction_name` LIKE '%" + altbsurch + "%' OR x.`state_bg` LIKE '%" + altbsurch +
                "%' OR x.`dept_bg` LIKE '%" + altbsurch + "%' OR o.organisation LIKE '%" + altbsurch +
                "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (bg_type == "hold") {
                sortby = "GROUP BY x.id DESC"
            } else if (bg_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'bgs_dt') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'clmdte') {
            query += " ORDER BY `x`.`bgclaim_dt` ";
        }
        if (field == 'bgexpry_dt') {
            query += " ORDER BY `x`.`bgexpr_dt` ";
        }
        if (field == 'orgntn') {
            query += " ORDER BY `x`.`orgnstion`";
        }
        if (field == 'bgdocmnt_no') {
            query += " ORDER BY `x`.`bgdoc_no`";
        }
        if (field == 'bg_amount') {
            query += " ORDER BY `x`.`bg_amnt`";
        }
        if (field == 'bg_banknm') {
            query += " ORDER BY `x`.`bg_bnknm`";
        }
        if (field == 'deptmnt_bg') {
            query += " ORDER BY `x`.`dept_bg`";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'sancname') {
            query += " ORDER BY `x`.`sanction_name` ";
        }
        if (field == 'issdto') {
            query += " ORDER BY `x`.`isuedto` ";
        }
        if (field == 'state') {
            query += " ORDER BY `x`.`state_bg` ";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }

        query += sortby;
        $.ajax({
            url: "bg_all_excel_download.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                bg_type: bg_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'allbg_allexcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
        // All Activity Details Santosh
        allActivity('All Excel Data');
        // End
    }
    // AJAX function to all activity details Santosh 
    var module = "Finance";
    var sub_module = "All Security Type";
    var sub_sub_module = "BG";
    var sub_sub_module2 = "BG Processing";
    var module_dtls = "finance/security/allbg.php";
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