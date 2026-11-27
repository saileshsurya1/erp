<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include('mng_emd_count_fuction.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>

<title>All EMD : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url = "finance/security/emd_processing/allemd.php";
$menuid = getMenuById($con, $url);
$maintable = "fin_emddtls";
$histrytable = "fin_emd_enquiry_msgs";
$status = "status";
$stage = "stage_no";
$created_by = "created_by";
$sub_prjvar = '';
$typefield = "";
$typevalue = "";
// $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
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
                        <input type="hidden" name="emd_type" id="emd_type" value="<?php echo $_GET['emd_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 pull-left">
                            <?php if (!(isset($_GET['emd_type'])) && $_GET['emd_type'] == "") {
                                $atv = 'active';
                            } else $atv = "";
                            if ((isset($_GET['emd_type'])) && $_GET['emd_type'] == "approve") {
                                $aatv = 'active';
                            } else $aatv = "";
                            if ((isset($_GET['emd_type'])) && $_GET['emd_type'] == "pending") {
                                $patv = 'active';
                            } else $patv = "";
                            if ((isset($_GET['emd_type'])) && $_GET['emd_type'] == "reject") {
                                $ratv = 'active';
                            } else $ratv = "";
                            if ((isset($_GET['emd_type'])) && $_GET['emd_type'] == "hold") {
                                $hatv = 'active';
                            } else $hatv = "";
                            if ((isset($_GET['emd_type'])) && $_GET['emd_type'] == "recheck") {
                                $reatv = 'active';
                            } else $reatv = "";
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="<?php echo  $atv; ?>"><a href="allemd.php" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = allemdcount($con); ?></span></a></li>
                                <li class="<?php echo $aatv; ?>"><a href="allemd.php?emd_type=approve" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count = checkemdcount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a href="allemd.php?emd_type=pending" onclick="tabfunction('0')">Pending<span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class="<?php echo  $ratv; ?>"><a href="allemd.php?emd_type=reject" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checkemdcount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="allemd.php?emd_type=hold" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checkemdholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="allemd.php?emd_type=recheck" onclick="tabfunction('3')">Recheck<span class="badge"><?php echo $count = checkemdcount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">All EMD</h4>
                            <marquee>
                                <p class="mb-0 text-danger">All EMD Listing</p>
                            </marquee>
                            <div class="col-lg-12 col-md-12 col-sm-12 mb-2">
                                <?php
                                if (isset($_GET['msg'])) {
                                    $msg = $_GET['msg'];
                                    echo "<center><i style=color:#33D15B;><strong>" . $msg . "</strong></i></center>";
                                }
                                ?>
                            </div>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id" value=<?php echo $sessionid; ?>>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/finance/security/emd_processing/add_emd.php" class="btn btn-primary btn-xs fw-bolder">ADD EMD</a>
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
                                                <div class="form-group">
                                                    <label for="cmpny_nme">Organisation : </label>
                                                    <select name="orgnstion" class="form-control select2" id="orgnstion" onChange="load_data('', 0)">
                                                        <option value="">Organisation</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.orgnstion AS orgnstn, m.id, m.organisation FROM fin_emddtls as f INNER JOIN prj_organisation as m on f.orgnstion = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="emd_id">EMD Id:</label>
                                                    <select name="emd_id" class="form-control select2" id="emd_id" onChange="load_data('', 0)">
                                                        <option value="">EMD Id:</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.id FROM fin_emddtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo "EMD" . $fetchemprs->id; ?>"><?php echo "EMD" . $fetchemprs->id; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group">
                                                    <label for="from_date">Prepared From Date</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="to_date">Prepared To Date:</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="emd_amnt">Amount:</label>
                                                    <select name="emd_amnt" class="form-control select2" id="emd_amnt" onChange="load_data('', 0)">
                                                        <option value="">EMD Amount:</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.emd_amnt FROM fin_emddtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->emd_amnt; ?>"><?php echo $fetchemprs->emd_amnt; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="emd_tender_no">Tender No:</label>
                                                    <select name="emd_tender_no" class="form-control select2" id="emd_tender_no" onChange="load_data('', 0)">
                                                        <option value="">Tender No</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.emd_tender_no, t.id, t.tndrnum as tndrnm FROM fin_emddtls as f INNER JOIN `tend_searching` t ON f.`emd_tender_no` = t.`id`");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->tndrnm; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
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
                                                <div class="form-group">
                                                    <label for="fullname">Prepared By:</label>
                                                    <select name="fullname" class="form-control select2" id="fullname" onChange="load_data('', 0)">
                                                        <option value="">Prepared By</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.created_by AS createBy, m.id, m.fullname FROM fin_emddtls as f INNER JOIN mstr_emp as m on f.created_by = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group">
                                                    <label for="from_date">Date:</label>
                                                    <input type="date" name="claim_date" id="claim_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="department">Department:</label>
                                                    <select name="department" class="form-control select2" id="department" onChange="load_data('', 0)">
                                                        <option value="">Department</option>
                                                        <?php
                                                        $fetchemp = mysqli_query($con, "SELECT id, department FROM `tend_department`");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->department; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group ">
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
                                                <th class="text-center" id="emd_id">EMD ID</th>
                                                <th class="text-center" id="orgntn">Organisation</th>
                                                <th class="text-center" id="emd_date">Prepared Date</th>
                                                <th class="text-center" id="emd_dt">Date</th>
                                                <th class="text-center" id="emd_amount">Amount</th>
                                                <th class="text-center" id="emd_tndrno">Tender No</th>
                                                <th class="text-center" id="emd_state">State</th>
                                                <th class="text-center" id="fullnme">Prepared By</th>
                                                <th class="text-center" id="dprtmnt">Department</th>
                                                <th class="text-center" id="status">Status</th>
                                                <th class="text-center" id="status_details">Status Details</th>

                                                <!---------------rani 24-09-2026--->
                                                <?php 
                                                    $histrytable = "fin_emd_enquiry_msgs";
                                                    $stagenocol = "stage_no";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $stagenocol);
                                                ?>
                                                <!---------------rani 24-09-2026--->
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($_GET['emd_type']) && $_GET['emd_type'] == 'approve') {
                                                $result = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.totl_amnt, x.emd_amnt, x.emdpreprd_dt, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else if ($_GET['emd_type'] == 'pending') {
                                                $result = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.totl_amnt, x.emd_amnt, x.emdpreprd_dt, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` WHERE (x.`status` = '2' OR x.`status` = '0') AND x.`stage_no` = '" . $pending_count[1] . "' ";
                                            } else if ($_GET['emd_type'] == 'reject') {
                                                $result = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.totl_amnt, x.emd_amnt, x.emdpreprd_dt, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` WHERE x.`status` = '6' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else if ($_GET['emd_type'] == 'hold') {
                                                $result = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.totl_amnt, x.emd_amnt, x.emdpreprd_dt, d.`emd_id`, m.`fullname` as raiser, emp.fullname as approver, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` as x LEFT JOIN `fin_emd_enquiry_msgs` as d on x.id = d.emd_id LEFT JOIN `mstr_emp` as m ON m.`id` = x.`created_by` LEFT JOIN `mstr_emp` as emp on emp.`id` = d.`created_by` LEFT JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` WHERE x.`status` = '4' AND d.`check_status` = '4' AND d.`created_by` ='" . $sessionid . "' ";
                                            } else if ($_GET['emd_type'] == 'recheck') {
                                                $result = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.totl_amnt, x.emd_amnt, x.emdpreprd_dt, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` WHERE x.`status` = '3' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else {
                                                $result = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.totl_amnt, x.emd_amnt, x.emdpreprd_dt, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` WHERE 1=1";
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

        var pgNm = "mngemd";
        var emd_type = $('#emd_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cdt = $('#claim_date').val();
        var orgnstion = $('#orgnstion').val();
        var emd_id = $('#emd_id').val();
        var emd_amnt = $('#emd_amnt').val();
        var emd_tender_no = $('#emd_tender_no').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        var department = $('#department').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.emdpreprd_dt AS date) >= '" + fdt + "' AND CAST(x.emdpreprd_dt AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`emdpreprd_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`emdpreprd_dt` = '" + tdt + "'";
        }
        if (cdt != '') {
            query += " AND CAST(x.emdd_dt AS date) >= '" + cdt + "' ";
        }
        if (emd_id != '') {
            // Assuming emd_id is something like 'EMD19'
            var numeric_id = emd_id.replace('EMD', ''); // Extract the numeric part
            query += " AND x.`id` = '" + numeric_id + "' ";
        }
        if (orgnstion != '') {
            query += " AND x.`orgnstion` ='" + orgnstion + "' ";
        }
        if (emd_amnt != '') {
            query += " AND x.`emd_amnt` ='" + emd_amnt + "' ";
        }
        if (emd_tender_no != '') {
            query += " AND x.`emd_tender_no` = '" + emd_tender_no + "'";
        }
        if (sname != '') {
            query += " AND x.`state_emd`  ='" + sname + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (department != '') {
            query += " AND x.`dept_emd` = '" + department + "'";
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
            let sp = z.substring(0, 3);
            if (sp == 'EMD') {
                altbsurch = z.match(/\d+/g).join('');
                query += " AND (x.id LIKE '%" + altbsurch + "%')";
            } else {
                altbsurch = z;
                query += " AND (x.`emdpreprd_dt` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch +
                    "%' OR x.`emd_amnt` LIKE '%" + altbsurch + "%' OR x.`emdd_dt` LIKE '%" + altbsurch +
                    "%' OR t.`tndrnum` LIKE '%" + altbsurch + "%' OR s.`sname` LIKE '%" + altbsurch +
                    "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR f.`department` LIKE '%" + altbsurch +
                    "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (emd_type == "hold") {
                sortby = "GROUP BY x.id DESC"
            } else if (emd_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'emd_id') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'emd_date') {
            query += " ORDER BY `x`.`emdpreprd_dt` ";
        }
        if (field == 'emd_dt') {
            query += " ORDER BY `x`.`emdd_dt` ";
        }
        if (field == 'orgntn') {
            query += " ORDER BY `x`.`orgnstion`";
        }
        if (field == 'emd_amount') {
            query += " ORDER BY `x`.`emd_amnt`";
        }
        if (field == 'emd_tndrno') {
            query += " ORDER BY `x`.`emd_tender_no`";
        }
        if (field == 'emd_state') {
            query += " ORDER BY `x`.`state_emd`";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'dprtmnt') {
            query += " ORDER BY `x`.`dept_emd` ";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        //alert(query);
        $.ajax({
            url: "get_emd_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                emd_type: emd_type,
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

        var pgNm = "mngemd";
        var emd_type = $('#emd_type').val();
        var query = "<?php echo $result; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cdt = $('#claim_date').val();
        var orgnstion = $('#orgnstion').val();
        var emd_id = $('#emd_id').val();
        var emd_amnt = $('#emd_amnt').val();
        var emd_tender_no = $('#emd_tender_no').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        var department = $('#department').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.emdpreprd_dt AS date) >= '" + fdt + "' AND CAST(x.emdpreprd_dt AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`emdpreprd_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`emdpreprd_dt` = '" + tdt + "'";
        }
        if (cdt != '') {
            query += " AND CAST(x.emdd_dt AS date) >= '" + cdt + "' ";
        }
        if (emd_id != '') {
            // Assuming emd_id is something like 'EMD19'
            var numeric_id = emd_id.replace('EMD', ''); // Extract the numeric part
            query += " AND x.`id` = '" + numeric_id + "' ";
        }
        if (orgnstion != '') {
            query += " AND x.`orgnstion` ='" + orgnstion + "' ";
        }
        if (emd_amnt != '') {
            query += " AND x.`emd_amnt` ='" + emd_amnt + "' ";
        }
        if (emd_tender_no != '') {
            query += " AND x.`emd_tender_no` = '" + emd_tender_no + "'";
        }
        if (sname != '') {
            query += " AND x.`state_emd`  ='" + sname + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (department != '') {
            query += " AND x.`dept_emd` = '" + department + "'";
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
            let sp = z.substring(0, 3);
            if (sp == 'EMD') {
                altbsurch = z.match(/\d+/g).join('');
                query += " AND (x.id LIKE '%" + altbsurch + "%')";
            } else {
                altbsurch = z;
                query += " AND (x.`emdpreprd_dt` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch +
                    "%' OR x.`emd_amnt` LIKE '%" + altbsurch + "%' OR x.`emdd_dt` LIKE '%" + altbsurch +
                    "%' OR t.`tndrnum` LIKE '%" + altbsurch + "%' OR s.`sname` LIKE '%" + altbsurch +
                    "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR f.`department` LIKE '%" + altbsurch +
                    "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (emd_type == "hold") {
                sortby = "GROUP BY x.id DESC"
            } else if (emd_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'emd_id') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'emd_date') {
            query += " ORDER BY `x`.`emdpreprd_dt` ";
        }
        if (field == 'emd_dt') {
            query += " ORDER BY `x`.`emdd_dt` ";
        }
        if (field == 'orgntn') {
            query += " ORDER BY `x`.`orgnstion`";
        }
        if (field == 'emd_amount') {
            query += " ORDER BY `x`.`emd_amnt`";
        }
        if (field == 'emd_tndrno') {
            query += " ORDER BY `x`.`emd_tender_no`";
        }
        if (field == 'emd_state') {
            query += " ORDER BY `x`.`state_emd`";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'dprtmnt') {
            query += " ORDER BY `x`.`dept_emd` ";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "allemd_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                emd_type: emd_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'allemd_excel.csv';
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

        var pgNm = "mngemd";
        var emd_type = $('#emd_type').val();
        var query = "<?php echo $result; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cdt = $('#claim_date').val();
        var orgnstion = $('#orgnstion').val();
        var emd_id = $('#emd_id').val();
        var emd_amnt = $('#emd_amnt').val();
        var emd_tender_no = $('#emd_tender_no').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        var department = $('#department').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.emdpreprd_dt AS date) >= '" + fdt + "' AND CAST(x.emdpreprd_dt AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`emdpreprd_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`emdpreprd_dt` = '" + tdt + "'";
        }
        if (cdt != '') {
            query += " AND CAST(x.emdd_dt AS date) >= '" + cdt + "' ";
        }
        if (emd_id != '') {
            // Assuming emd_id is something like 'EMD19'
            var numeric_id = emd_id.replace('EMD', ''); // Extract the numeric part
            query += " AND x.`id` = '" + numeric_id + "' ";
        }
        if (orgnstion != '') {
            query += " AND x.`orgnstion` ='" + orgnstion + "' ";
        }
        if (emd_amnt != '') {
            query += " AND x.`emd_amnt` ='" + emd_amnt + "' ";
        }
        if (emd_tender_no != '') {
            query += " AND x.`emd_tender_no` = '" + emd_tender_no + "'";
        }
        if (sname != '') {
            query += " AND x.`state_emd`  ='" + sname + "'";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (department != '') {
            query += " AND x.`dept_emd` = '" + department + "'";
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
            let sp = z.substring(0, 3);
            if (sp == 'EMD') {
                altbsurch = z.match(/\d+/g).join('');
                query += " AND (x.id LIKE '%" + altbsurch + "%')";
            } else {
                altbsurch = z;
                query += " AND (x.`emdpreprd_dt` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch +
                    "%' OR x.`emd_amnt` LIKE '%" + altbsurch + "%' OR x.`emdd_dt` LIKE '%" + altbsurch +
                    "%' OR t.`tndrnum` LIKE '%" + altbsurch + "%' OR s.`sname` LIKE '%" + altbsurch +
                    "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR f.`department` LIKE '%" + altbsurch +
                    "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (emd_type == "hold") {
                sortby = "GROUP BY x.id DESC"
            } else if (emd_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'emd_id') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'emd_date') {
            query += " ORDER BY `x`.`emdpreprd_dt` ";
        }
        if (field == 'emd_dt') {
            query += " ORDER BY `x`.`emdd_dt` ";
        }
        if (field == 'orgntn') {
            query += " ORDER BY `x`.`orgnstion`";
        }
        if (field == 'emd_amount') {
            query += " ORDER BY `x`.`emd_amnt`";
        }
        if (field == 'emd_tndrno') {
            query += " ORDER BY `x`.`emd_tender_no`";
        }
        if (field == 'emd_state') {
            query += " ORDER BY `x`.`state_emd`";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'dprtmnt') {
            query += " ORDER BY `x`.`dept_emd` ";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "allemd_Allexcel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                emd_type: emd_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'allemd_Allexcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
        // All Activity Details Santosh
        allActivity('All Excel Data');
        // End
    }



    function openCity(evt, cityName) {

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

        evt.currentTarget.className += " active";
    }
    document.getElementById("defaultOpen").click();
</script>

<script>
    function downloadpdf(empid) {
        var emd_type = $('#emd_type').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cdt = $('#claim_date').val();
        var orgnstion = $('#orgnstion').val();
        var emd_id = $('#emd_id').val();
        var emd_amnt = $('#emd_amnt').val();
        var emd_tender_no = $('#emd_tender_no').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        var department = $('#department').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var tabvalue = '<?php echo $_GET['emd_type']; ?>';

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
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/emd_processing/emd_processing_pdf_view.php?tabid=" + tabid + "&orgnstion=" + orgnstion + "&altbsurch=" + altbsurch + "&emd_id=" + emd_id + "&emd_amnt=" + emd_amnt + "&fdt=" + fdt + "&tdt=" + tdt + "&cdt=" + cdt + "&emd_tender_no=" + emd_tender_no + "&sname=" + sname + "&fullname=" + fullname + "&department=" + department + "&status=" + status + "&empid=" + empid + "&emd_type=" + emd_type);
        // All Activity Details Santosh
        allActivity('PDF Data');
        // End
    }
    // AJAX function to all activity details Santosh 
    var module = "Finance";
    var sub_module = "All Security Type";
    var sub_sub_module = "EMD";
    var sub_sub_module2 = "EMD Processing";
    var module_dtls = "finance/security/emd_processing/allemd.php";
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