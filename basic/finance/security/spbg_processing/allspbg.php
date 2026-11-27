<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('mng_spbg_count_fuction.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
?>
<title>All SPBG : Suryam Group</title>
<script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_spbgdtls";
$histrytable = "fin_spbg_enquiry_msgs";
$status = "status";
$stage = "stage_no";
$dtlsrefidcol = "spbg_id";
$created_by = "created_by";
$sub_prjvar = '';
$typefield = "";
$typevalue = "";
$url = "finance/security/spbg_processing/allspbg.php";
$menuid = getMenuById($con, $url);
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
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
                            <?php if (!(isset($_GET['spbg_type'])) && $_GET['spbg_type'] == "") {
                                $atv = 'active';
                            } else $atv = "";
                            if ((isset($_GET['spbg_type'])) && $_GET['spbg_type'] == "approve") {
                                $aatv = 'active';
                            } else $aatv = "";
                            if ((isset($_GET['spbg_type'])) && $_GET['spbg_type'] == "pending") {
                                $patv = 'active';
                            } else $patv = "";
                            if ((isset($_GET['spbg_type'])) && $_GET['spbg_type'] == "reject") {
                                $ratv = 'active';
                            } else $ratv = "";
                            if ((isset($_GET['spbg_type'])) && $_GET['spbg_type'] == "hold") {
                                $hatv = 'active';
                            } else $hatv = "";
                            if ((isset($_GET['spbg_type'])) && $_GET['spbg_type'] == "recheck") {
                                $reatv = 'active';
                            } else $reatv = "";
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="<?php echo  $atv; ?>"><a href="allspbg.php" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = allspbgcount($con); ?></span></a></li>
                                <li class="<?php echo $aatv; ?>"><a href="allspbg.php?spbg_type=approve" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count = checkspbgcount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a href="allspbg.php?spbg_type=pending" onclick="tabfunction('0')">Pending<span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class="<?php echo  $ratv; ?>"><a href="allspbg.php?spbg_type=reject" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checkspbgcount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="allspbg.php?spbg_type=hold" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checkspbgholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="allspbg.php?spbg_type=recheck" onclick="tabfunction('3')">Recheck<span class="badge"><?php echo $count = checkspbgcount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="spbg_type" id="spbg_type" value="<?php echo $_GET['spbg_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">All SPBG</h4>
                            <marquee>
                                <p class="mb-0 text-danger">All SPBG Listing</p>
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
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/finance/security/spbg_processing/add_spbg.php" class="btn btn-primary btn-xs fw-bolder">ADD SPBG</a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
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

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group mb-1">
                                                    <label for="from_date">Prepared Date</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group mb-1">
                                                    <label for="to_date">Returnable Date</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group mb-1">
                                                    <label for="to_date">Date</label>
                                                    <input type="date" name="ddate" id="ddate" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="spbg_id">SPBG Number:</label>
                                                    <select name="spbg_id" class="form-control select2" id="spbg_id" onChange="load_data('', 0)">
                                                        <option value="">SPBG Number:</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.id FROM fin_spbgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo "SPBG" . $fetchemprs->id; ?>"><?php echo "SPBG" . $fetchemprs->id; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cmpny_nme">Organisation : </label>
                                                    <select name="orgnstion" class="form-control select2" id="orgnstion" onChange="load_data('', 0)">
                                                        <option value="">Organisation</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.orgnstion AS orgnstn, m.id, m.organisation FROM fin_spbgdtls as f INNER JOIN prj_organisation as m on f.orgnstion = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="spbg_amnt">Amount:</label>
                                                    <select name="spbg_amnt" class="form-control select2" id="spbg_amnt" onChange="load_data('', 0)">
                                                        <option value="">SPBG Amount:</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.spbg_amnt FROM fin_spbgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->spbg_amnt; ?>"><?php echo $fetchemprs->spbg_amnt; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="spbg_tender_no">Tender No:</label>
                                                    <select name="spbg_tender_no" class="form-control select2" id="spbg_tender_no" onChange="load_data('', 0)">
                                                        <option value="">Tender No</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.spbg_tender_no, t.id, t.tndrnum as tndrnm FROM fin_spbgdtls as f INNER JOIN `tend_searching` t ON f.`spbg_tender_no` = t.`id`");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->tndrnm; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="sname">State:</label>
                                                    <select name="sname" class="form-control select2" id="sname" onChange="load_data('', 0)">
                                                        <option value="">State</option>
                                                        <?php
                                                        $fetchemp = mysqli_query($con, "SELECT id,sname FROM `prj_state`");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->sname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="fullname">Prepared By:</label>
                                                    <select name="fullname" class="form-control select2" id="fullname" onChange="load_data('', 0)">
                                                        <option value="">Prepared By</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.created_by AS createBy, m.id, m.fullname FROM fin_spbgdtls as f INNER JOIN mstr_emp as m on f.created_by = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="department">Department:</label>
                                                    <select name="department" class="form-control select2" id="department" onChange="load_data('', 0)">
                                                        <option value="">Department</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.spbg_dept AS dptmnt, m.id, m.department FROM fin_spbgdtls as f INNER JOIN tend_department as m on f.spbg_dept = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->department; ?></option>
                                                        <?php } ?>
                                                    </select>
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
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="200">200</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-10 col-md-6 col-sm-10 col-xs-12">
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
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center" id="sl_no">Sl No.</th>
                                                <th class="text-center" id="spbg_no">SPBG NO.</th>
                                                <th class="text-center" id="orgntn">Organisation</th>
                                                <th class="text-center" id="spbg_pprddt">Prepared Date</th>
                                                <th class="text-center" id="spbg_rtndt">Return Date</th>
                                                <th class="text-center" id="spbg_ddt">Date</th>
                                                <th class="text-center" id="spbgs_amnt">Amount</th>
                                                <th class="text-center" id="spbg_tndno">Tender No</th>
                                                <th class="text-center" id="spbg_stte">State</th>
                                                <th class="text-center" id="fullnme">Prepared By</th>
                                                <th class="text-center" id="spbg_dpt">Department</th>
                                                <th class="text-center" id="status">Status</th>
                                                <th class="text-center" id="status_details">Status Details</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($_GET['spbg_type']) && $_GET['spbg_type'] == 'approve') {
                                                $result = "SELECT x.`id`, x.`spbgpreprd_dt`, x.`created_on`, x.`totl_amnt`, x.`spbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`spbg_amnt`, x.`spbg_tender_no`, x.`state_spbg`, x.`created_by`, x.`spbg_dept`, x.`status`, x.`stage_no`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_spbgdtls` x LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_spbg` = s.`id` LEFT JOIN `tend_department` f ON x.`spbg_dept` = f.`id` LEFT JOIN `tend_searching` t ON x.`spbg_tender_no` = t.`id` WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else if ($_GET['spbg_type'] == 'pending') {
                                                $result = "SELECT x.`id`, x.`spbgpreprd_dt`, x.`created_on`, x.`totl_amnt`, x.`spbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`spbg_amnt`, x.`spbg_tender_no`, x.`state_spbg`, x.`created_by`, x.`spbg_dept`, x.`status`, x.`stage_no`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_spbgdtls` x LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_spbg` = s.`id` LEFT JOIN `tend_department` f ON x.`spbg_dept` = f.`id` LEFT JOIN `tend_searching` t ON x.`spbg_tender_no` = t.`id` WHERE (x.`status` = '2' OR x.`status` = '0') AND x.`stage_no` = '" . $pending_count[1] . "'";
                                            } else if ($_GET['spbg_type'] == 'reject') {
                                                $result = "SELECT x.`id`, x.`spbgpreprd_dt`, x.`created_on`, x.`totl_amnt`, x.`spbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`spbg_amnt`, x.`spbg_tender_no`, x.`state_spbg`, x.`created_by`, x.`spbg_dept`, x.`status`, x.`stage_no`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_spbgdtls` x LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_spbg` = s.`id` LEFT JOIN `tend_department` f ON x.`spbg_dept` = f.`id` LEFT JOIN `tend_searching` t ON x.`spbg_tender_no` = t.`id` WHERE x.`status` = '6' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else if ($_GET['spbg_type'] == 'hold') {
                                                $result = "SELECT x.`id`, x.`spbgpreprd_dt`, x.`created_on`, x.`totl_amnt`, x.`spbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`spbg_amnt`, x.`spbg_tender_no`, x.`state_spbg`, x.`created_by`, x.`spbg_dept`, x.`status`, x.`stage_no`, d.`spbg_id`, m.`fullname` as raiser, emp.fullname as approver, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_spbgdtls` as x LEFT JOIN `fin_spbg_enquiry_msgs` as d on x.id = d.spbg_id LEFT JOIN `mstr_emp` as m ON x.`created_by` = m.`id`  LEFT JOIN `mstr_emp` as emp on emp.`id` = d.`created_by` LEFT JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_spbg` = s.`id` LEFT JOIN `tend_department` f ON x.`spbg_dept` = f.`id` LEFT JOIN `tend_searching` t ON x.`spbg_tender_no` = t.`id` WHERE x.`status` = '4'  AND d.`check_status` = '4' AND d.`created_by` ='" . $sessionid . "' ";
                                            } else if ($_GET['spbg_type'] == 'recheck') {
                                                $result = "SELECT x.`id`, x.`spbgpreprd_dt`, x.`created_on`, x.`totl_amnt`, x.`spbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`spbg_amnt`, x.`spbg_tender_no`, x.`state_spbg`, x.`created_by`, x.`spbg_dept`, x.`status`, x.`stage_no`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_spbgdtls` x LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_spbg` = s.`id` LEFT JOIN `tend_department` f ON x.`spbg_dept` = f.`id` LEFT JOIN `tend_searching` t ON x.`spbg_tender_no` = t.`id` WHERE x.`status` = '3' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else {
                                                $result = "SELECT x.`id`, x.`spbgpreprd_dt`, x.`created_on`, x.`totl_amnt`, x.`spbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`spbg_amnt`, x.`spbg_tender_no`, x.`state_spbg`, x.`created_by`, x.`spbg_dept`, x.`status`, x.`stage_no`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_spbgdtls` x LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_spbg` = s.`id` LEFT JOIN `tend_department` f ON x.`spbg_dept` = f.`id` LEFT JOIN `tend_searching` t ON x.`spbg_tender_no` = t.`id` WHERE 1=1 ";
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
<!-- /#wrapper -->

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
        var deDate = document.getElementById("ddate").value;
        load_data('', 0);
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "mngspbg";
        var spbg_type = $('#spbg_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var ddt = $('#ddate').val();
        var spbg_id = $('#spbg_id').val();
        var orgnstion = $('#orgnstion').val();
        var spbg_amnt = $('#spbg_amnt').val();
        var spbg_tender_no = $('#spbg_tender_no').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        var department = $('#department').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.`spbgpreprd_dt` AS date) >= '" + fdt + "' AND CAST(x.`return_dt` AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`spbgpreprd_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`return_dt` = '" + tdt + "'";
        }
        if (ddt != '') {
            query += " AND x.`spbgd_dt` = '" + ddt + "'";
        }
        if (spbg_id != '') {
            // Assuming spbg_id is something like 'SPBG19'
            var numeric_id = spbg_id.replace('SPBG', ''); // Extract the numeric part
            query += " AND x.`id` = '" + numeric_id + "' ";
        }
        if (orgnstion != '') {
            query += " AND x.`orgnstion` ='" + orgnstion + "' ";
        }
        if (spbg_amnt != '') {
            query += " AND x.`spbg_amnt` ='" + spbg_amnt + "' ";
        }
        if (spbg_tender_no != '') {
            query += " AND x.`spbg_tender_no` = '" + spbg_tender_no + "'";
        }
        if (sname != '') {
            query += " AND x.`state_spbg`  ='" + sname + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (department != '') {
            query += " AND x.`spbg_dept` = '" + department + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.status = '0' OR x.status = '2')";
            } else {
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            let z = altbsurch;
            let sp = z.substring(0, 4);
            if (sp == 'SPBG') {
                altbsurch = z.match(/\d+/g).join('');
                query += " AND (x.id LIKE '%" + altbsurch + "%')";
            } else {
                altbsurch = z;
                query += " AND (x.`spbgpreprd_dt` ='" + altbsurch + "' OR  x.`return_dt` = '" + altbsurch + "' OR  x.`spbgd_dt` = '" + altbsurch + "' OR x.`spbg_amnt` LIKE '%" + altbsurch + "%' OR t.`tndrnum` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR s.`sname` LIKE '%" + altbsurch + "%' OR x.`spbg_dept` LIKE '%" + altbsurch + "%' OR o.organisation LIKE '%" + altbsurch + "%' OR f.`department` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%' OR x.`spbgd_dt` LIKE '%" + altbsurch + "%' OR x.`stage_no` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%')";
            }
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
            if (spbg_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else if (spbg_type == "pending") {
                sortby = "ORDER BY x.`id` DESC";
            } else {
                sortby = "ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'spbg_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'spbg_pprddt') {
            query += " ORDER BY `x`.`spbgpreprd_dt` ";
        }
        if (field == 'spbg_rtndt') {
            query += " ORDER BY `x`.`return_dt` ";
        }
        if (field == 'spbg_ddt') {
            query += " ORDER BY `x`.`spbgd_dt` ";
        }
        if (field == 'orgntn') {
            query += " ORDER BY `x`.`orgnstion`";
        }
        if (field == 'spbgs_amnt') {
            query += " ORDER BY `x`.`spbg_amnt`";
        }
        if (field == 'spbg_tndno') {
            query += " ORDER BY `x`.`spbg_tender_no`";
        }
        if (field == 'spbg_stte') {
            query += " ORDER BY `x`.`state_spbg`";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'spbg_dpt') {
            query += " ORDER BY `x`.`spbg_dept` ";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "get_spbg_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                spbg_type: spbg_type,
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

    function downloadexcel() {
        var pgNm = "mngspbg";
        var spbg_type = $('#spbg_type').val();
        var query = "<?php echo $result; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var spbg_id = $('#spbg_id').val();
        var orgnstion = $('#orgnstion').val();
        var spbg_amnt = $('#spbg_amnt').val();
        var spbg_tender_no = $('#spbg_tender_no').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        var department = $('#department').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.`spbgpreprd_dt` AS date) >= '" + fdt + "' AND CAST(x.`return_dt` AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`spbgpreprd_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`return_dt` = '" + tdt + "'";
        }
        if (spbg_id != '') {
            // Assuming spbg_id is something like 'SPBG19'
            var numeric_id = spbg_id.replace('SPBG', ''); // Extract the numeric part
            query += " AND x.`id` = '" + numeric_id + "' ";
        }
        if (orgnstion != '') {
            query += " AND x.`orgnstion` ='" + orgnstion + "' ";
        }
        if (spbg_amnt != '') {
            query += " AND x.`spbg_amnt` ='" + spbg_amnt + "' ";
        }
        if (spbg_tender_no != '') {
            query += " AND x.`spbg_tender_no` = '" + spbg_tender_no + "'";
        }
        if (sname != '') {
            query += " AND x.`state_spbg`  ='" + sname + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (department != '') {
            query += " AND x.`spbg_dept` = '" + department + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.status = '0' OR x.status = '2')";
            } else {
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            let z = altbsurch;
            let sp = z.substring(0, 4);
            if (sp == 'SPBG') {
                altbsurch = z.match(/\d+/g).join('');
                query += " AND (x.id LIKE '%" + altbsurch + "%')";
            } else {
                altbsurch = z;
                query += " AND (x.`spbgpreprd_dt` ='" + altbsurch + "' OR  x.`return_dt` = '" + altbsurch + "' OR x.`spbg_amnt` LIKE '%" + altbsurch + "%' OR t.`tndrnum` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR s.`sname` LIKE '%" + altbsurch + "%' OR x.`spbg_dept` LIKE '%" + altbsurch + "%' OR o.organisation LIKE '%" + altbsurch + "%' OR f.`department` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%' OR x.`spbgd_dt` LIKE '%" + altbsurch + "%' OR x.`stage_no` LIKE '%" + altbsurch + "%' OR x.`orgnstion` LIKE '%" + altbsurch + "%' OR x.`created_by` LIKE '%" + altbsurch + "%')";
            }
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
            if (spbg_type == "hold") {
                sortby = "GROUP BY x.id DESC"
            } else if (spbg_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'spbg_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'spbg_pprddt') {
            query += " ORDER BY `x`.`spbgpreprd_dt` ";
        }
        if (field == 'spbg_rtndt') {
            query += " ORDER BY `x`.`return_dt` ";
        }
        if (field == 'orgntn') {
            query += " ORDER BY `x`.`orgnstion`";
        }
        if (field == 'spbgs_amnt') {
            query += " ORDER BY `x`.`spbg_amnt`";
        }
        if (field == 'spbg_tndno') {
            query += " ORDER BY `x`.`spbg_tender_no`";
        }
        if (field == 'spbg_stte') {
            query += " ORDER BY `x`.`state_spbg`";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'spbg_dpt') {
            query += " ORDER BY `x`.`spbg_dept` ";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "allspbg_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                spbg_type: spbg_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'allspbg_excel.csv';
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

        var pgNm = "mngspbg";
        var spbg_type = $('#spbg_type').val();
        var query = "<?php echo $result; ?>";

        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var spbg_id = $('#spbg_id').val();
        var orgnstion = $('#orgnstion').val();
        var spbg_amnt = $('#spbg_amnt').val();
        var spbg_tender_no = $('#spbg_tender_no').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        var department = $('#department').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.`spbgpreprd_dt` AS date) >= '" + fdt + "' AND CAST(x.`return_dt` AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`spbgpreprd_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`return_dt` = '" + tdt + "'";
        }
        if (spbg_id != '') {
            // Assuming spbg_id is something like 'SPBG19'
            var numeric_id = spbg_id.replace('SPBG', ''); // Extract the numeric part
            query += " AND x.`id` = '" + numeric_id + "' ";
        }
        if (orgnstion != '') {
            query += " AND x.`orgnstion` ='" + orgnstion + "' ";
        }
        if (spbg_amnt != '') {
            query += " AND x.`spbg_amnt` ='" + spbg_amnt + "' ";
        }
        if (spbg_tender_no != '') {
            query += " AND x.`spbg_tender_no` = '" + spbg_tender_no + "'";
        }
        if (sname != '') {
            query += " AND x.`state_spbg`  ='" + sname + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (department != '') {
            query += " AND x.`spbg_dept` = '" + department + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.status = '0' OR x.status = '2')";
            } else {
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            let z = altbsurch;
            let sp = z.substring(0, 4);
            if (sp == 'SPBG') {
                altbsurch = z.match(/\d+/g).join('');
                query += " AND (x.id LIKE '%" + altbsurch + "%')";
            } else {
                altbsurch = z;
                query += " AND (x.`spbgpreprd_dt` ='" + altbsurch + "' OR  x.`return_dt` = '" + altbsurch + "' OR x.`spbg_amnt` LIKE '%" + altbsurch + "%' OR t.`tndrnum` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR s.`sname` LIKE '%" + altbsurch + "%' OR x.`spbg_dept` LIKE '%" + altbsurch + "%' OR o.organisation LIKE '%" + altbsurch + "%' OR f.`department` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%' OR x.`spbgd_dt` LIKE '%" + altbsurch + "%' OR x.`stage_no` LIKE '%" + altbsurch + "%' OR x.`orgnstion` LIKE '%" + altbsurch + "%' OR x.`created_by` LIKE '%" + altbsurch + "%')";
            }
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
            if (spbg_type == "hold") {
                sortby = "GROUP BY x.id DESC"
            } else if (spbg_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'spbg_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'spbg_pprddt') {
            query += " ORDER BY `x`.`spbgpreprd_dt` ";
        }
        if (field == 'spbg_rtndt') {
            query += " ORDER BY `x`.`return_dt` ";
        }
        if (field == 'orgntn') {
            query += " ORDER BY `x`.`orgnstion`";
        }
        if (field == 'spbgs_amnt') {
            query += " ORDER BY `x`.`spbg_amnt`";
        }
        if (field == 'spbg_tndno') {
            query += " ORDER BY `x`.`spbg_tender_no`";
        }
        if (field == 'spbg_stte') {
            query += " ORDER BY `x`.`state_spbg`";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'spbg_dpt') {
            query += " ORDER BY `x`.`spbg_dept` ";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "allspbg_Allexcel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                spbg_type: spbg_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'allspbg_Allexcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
        // All Activity Details Santosh
        allActivity('All Excel Data');
        // End
    }

    function openCity(evt, cityName, val) {

        var i, tabcontent, tablinks;

        tabcontent = document.getElementsByClassName("tabcontent");

        for (i = 0; i < tabcontent.length; i++) {

            tabcontent[i].style.display = "none";

        }

        tablinks = document.getElementsByClassName("tablinks");

        for (i = 0; i < tablinks.length; i++) {

            tablinks[i].className = tablinks[i].className.replace(" active", "");

        }

        document.getElementById(cityName).style.display = "block";
        document.getElementById('currentstatus').value = val;
        evt.currentTarget.className += " active";

    }
</script>

<script>
    function downloadpdf(empid) {
        var spbg_type = $('#spbg_type').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var spbg_id = $('#spbg_id').val();
        var orgnstion = $('#orgnstion').val();
        var spbg_amnt = $('#spbg_amnt').val();
        var spbg_tender_no = $('#spbg_tender_no').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        var department = $('#department').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var tabvalue = '<?php echo $_GET['spbg_type']; ?>';

        var tabid;
        if (tabvalue == '') {
            var tabid = '10';
        } else if (tabvalue == 'approve') {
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
            var tabid = tabvalue;
        }

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/spbg_processing/spbg_processing_pdf_view.php?tabid=" + tabid + "&orgnstion=" + orgnstion + "&altbsurch=" + altbsurch + "&spbg_id=" + spbg_id + "&spbg_amnt=" + spbg_amnt + "&fdt=" + fdt + "&tdt=" + tdt + "&spbg_tender_no=" + spbg_tender_no + "&sname=" + sname + "&fullname=" + fullname + "&department=" + department + "&status=" + status + "&empid=" + empid + "&spbg_type=" + spbg_type);
        // All Activity Details Santosh
        allActivity('PDF Data');
        // End
    }
    // AJAX function to all activity details Santosh 
    var module = "Finance";
    var sub_module = "All Security Type";
    var sub_sub_module = "SPBG";
    var sub_sub_module2 = "SPBG Processing";
    var module_dtls = "finance/security/spbg_processing/allspbg.php";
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