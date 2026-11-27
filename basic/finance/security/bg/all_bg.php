<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

$sessionid  = $_SESSION['ERP_SESS_ID'];
$tab        = $_POST['tab'] ?? 'all';

$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN status = 1 THEN id END) AS approve_rows,
        COUNT(CASE WHEN status = 4 THEN id END) AS hold_rows,
        COUNT(CASE WHEN status = 3 THEN id END) AS recheck_rows,
        COUNT(CASE WHEN status in(0,2) THEN id END) AS pending_rows,
        COUNT(CASE WHEN status = 6 THEN id END) AS reject_rows
    FROM fin_bgdtls");

$status_list_result = mysqli_fetch_object($status_list_query);

// for destroy sessions
if (!empty($_POST['reset'])) {
    unset($_SESSION['pg_all_bg']);
    exit;
}
?>
<title>All BG : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/security/bg/css/bg_style.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                <h4 class="alert-success my-1 p-1 text-center"> <b>All BG Listing</b>
                </h4>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-6 col-md-5 col-sm-12 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <li class="<?= ($tab == 'all') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('all')">
                                        All <span class="badge"><?= $status_list_result->all_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'pending') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('pending')">
                                        Pending <span class="badge"><?= $status_list_result->pending_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'approved') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('approved')">
                                        Approved <span class="badge"><?= $status_list_result->approve_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'hold') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('hold')">
                                        Hold <span class="badge"><?= $status_list_result->hold_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'recheck') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('recheck')">
                                        Recheck <span class="badge"><?= $status_list_result->recheck_rows; ?></span>
                                    </a>
                                </li>
                                <li class="<?= ($tab == 'reject') ? 'active' : '' ?>">
                                    <a href="javascript:void(0)" onclick="tabType('reject')">
                                        Reject <span class="badge"><?= $status_list_result->reject_rows; ?></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class=" col-lg-6 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                                    title="Download PDF"><i class="fa-solid fa-file-pdf"
                                        style="color: #c12f2f;"></i></a>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download All Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-2">
                        <div class="tab-content p-0">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading p-1">
                                    <div class="row">
                                        <div class="form-row">
                                            <!-- BG Created Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <input type="date" name="from_date" id="from_date" class="form-control fields" title="BG Created Date" onkeydown="return false" onpaste="return false">
                                                </div>
                                            </div>

                                            <!-- BG Expiry Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <input type="date" name="to_date" id="to_date" class="form-control fields" title="BG Expiry Date" onkeydown="return false" onpaste="return false">
                                                </div>
                                            </div>

                                            <!-- Organisation -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="orgnstion" class="form-control select2 fields" id="orgnstion" onChange="load_data('', 0)">
                                                        <option value="">Select Organisation</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.orgnstion AS orgnstn, m.id, m.organisation FROM fin_bgdtls as f INNER JOIN prj_organisation as m on f.orgnstion = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- BG Document Number -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="bgdoc_no" class="form-control select2 fields" id="bgdoc_no" onChange="load_data('', 0)">
                                                        <option value="">Select BG Document No</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.bgdoc_no FROM fin_bgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->bgdoc_no; ?>"><?php echo $fetchemprs->bgdoc_no; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- BG Amount -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="bg_amnt" class="form-control select2 fields" id="bg_amnt" onChange="load_data('', 0)">
                                                        <option value="">Select BG Amount</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.bg_amnt FROM fin_bgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->bg_amnt; ?>"><?php echo $fetchemprs->bg_amnt; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Bank Name -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="bg_bnknm" class="form-control select2 fields" id="bg_bnknm" onChange="load_data('', 0)">
                                                        <option value="">Select Bank Name</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.bg_bnknm FROM fin_bgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->bg_bnknm; ?>"><?php echo $fetchemprs->bg_bnknm; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Department -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="dept_bg" class="form-control select2 fields" id="dept_bg" onChange="load_data('', 0)">
                                                        <option value="">Select Department</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.`dept_bg` FROM fin_bgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->dept_bg; ?>"><?php echo $fetchemprs->dept_bg; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Prepared By -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="fullname" class="form-control select2 fields" id="fullname" onChange="load_data('', 0)">
                                                        <option value="">Select Prepared By</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.created_by AS createBy, m.id, m.fullname FROM fin_bgdtls as f INNER JOIN mstr_emp as m on f.created_by = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Sanction ID -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="sanction_name" class="form-control select2 fields" id="sanction_name" onChange="load_data('', 0)">
                                                        <option value="">Select Sanction ID</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT sanction_name FROM fin_bgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->sanction_name; ?>"><?php echo $fetchemprs->sanction_name; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Issued To -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="isuedto" class="form-control select2 fields" id="isuedto" onChange="load_data('', 0)">
                                                        <option value="">Select Issued To</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT isuedto FROM fin_bgdtls as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->isuedto; ?>"><?php echo $fetchemprs->isuedto; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- State -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select name="state_bg" class="form-control select2 fields" id="state_bg" onChange="load_data('', 0)">
                                                        <option value="">Select State</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.state_bg AS stte, m.id, m.sname FROM fin_bgdtls as f INNER JOIN prj_state as m on f.state_bg = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->sname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Claim Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <input type="date" name="claim_date" id="claim_date" class="form-control fields" title="Claim Date" onkeydown="return false" onpaste="return false">
                                                </div>
                                            </div>

                                            <!-- Search -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group input-group mb-1">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control fields" placeholder="Search.." onblur="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button" onclick="load_data('', 0)">
                                                            <i class="fa-solid fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Records Per Page -->
                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <select class="form-control fields select2" name="state" id="maxRows" onChange="load_data()">
                                                        <option value="10" <?php if ($_SESSION['pg_all_bg'] == '10') {
                                                                                echo "selected";
                                                                            } ?>>10</option>
                                                        <option value="25" <?php if ($_SESSION['pg_all_bg'] == '25') {
                                                                                echo "selected";
                                                                            } ?>>25</option>
                                                        <option value="50" <?php if ($_SESSION['pg_all_bg'] == '50') {
                                                                                echo "selected";
                                                                            } ?>>50</option>
                                                        <option value="100" <?php if ($_SESSION['pg_all_bg'] == '100') {
                                                                                echo "selected";
                                                                            } ?>>100</option>
                                                        <option value="200" <?php if ($_SESSION['pg_all_bg'] == '200') {
                                                                                echo "selected";
                                                                            } ?>>200</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Reset and Column Filter -->
                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-6">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" id="reset">
                                                        <i class="fa-duotone fa-arrows-rotate"></i>
                                                    </a>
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
                                <div class="panel-body p-1">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id='listing_tableID1'>
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center sorting" data-field="x.created_on">BG Date</th>
                                                    <th class="text-center sorting" data-field="orgn">Organisation</th>
                                                    <th class="text-center sorting" data-field="pname">Project</th>
                                                    <th class="text-center sorting" data-field="spname">Sub Project</th>
                                                    <th class="text-center sorting" data-field="x.bgdoc_no">Document Number</th>
                                                    <th class="text-center sorting" data-field="x.bg_amnt">BG Amount</th>
                                                    <th class="text-center sorting" data-field="x.bg_bnknm">Bank Name</th>
                                                    <th class="text-center sorting" data-field="x.dept_bg">Department</th>
                                                    <th class="text-center sorting" data-field="x.bgexpr_dt">Expiry Date</th>
                                                    <th class="text-center sorting" data-field="raiser">Prepared By</th>
                                                    <th class="text-center sorting" data-field="x.bgd_dt">Created On</th>
                                                    <th class="text-center sorting" data-field="x.sanction_name">Sanction Id</th>
                                                    <th class="text-center sorting" data-field="x.isuedto">Issued To</th>
                                                    <th class="text-center sorting" data-field="stte">State</th>
                                                    <th class="text-center sorting" data-field="x.bgclaim_dt">Claim Date</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Status Details</th>
                                                    <?php
                                                    $histrytable   = "fin_bg_enquiry_msgs";
                                                    $history_stage = "stage_no";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                                    ?>
                                                    <th class="text-center">Stage Remark</th>
                                                    <th class="text-center">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`prj` , x.`subprj`, p.`pname` as pname, sp.`spname` as spname, x.`sanction_name`,  x.`status`, x.`stage_no`, x.`created_on`, x.`bgexpr_dt`, x.`dept_bg`, x.`isuedto`, x.`state_bg`, x.`purpose_bg`, x.`in_favour_of`, x.`bgclaim_dt`, x.`bg_attch`,x.`totl_amnt`, x.`bgdoc_no`, x.`bgd_dt`, x.`bg_amnt`, x.`totl_amnt`, x.`bg_bnknm`, x.`bgclaim_dt`, m.fullname as raiser, o.organisation as orgn, s.sname as stte FROM `fin_bgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_project` p ON x.`prj` = p.`id` LEFT JOIN `prj_subproject` sp ON x.`subprj` = sp.`id` INNER JOIN `prj_state` s ON x.`state_bg` = s.`id`";
                                                $queries = [
                                                    'pending'  => " WHERE x.status IN (0,2)",
                                                    'approved' => " WHERE x.status = 1",
                                                    'hold'     => " WHERE x.status = 4",
                                                    'recheck'  => " WHERE x.status = 3",
                                                    'reject'   => " WHERE x.status = 6"
                                                ];
                                                if ($tab == '' || $tab == 'all') {

                                                    $statusResult = mysqli_query($con, "SELECT DISTINCT status FROM fin_bgdtls");
                                                    $statusList = [];

                                                    while ($row = mysqli_fetch_object($statusResult)) {
                                                        $statusList[] = $row->status;
                                                    }

                                                    if (!empty($statusList)) {
                                                        $inClause = "'" . implode("','", $statusList) . "'";
                                                        $query .= " WHERE x.status IN ($inClause)";
                                                    }
                                                } elseif (isset($queries[$tab])) {
                                                    $query .= $queries[$tab];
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
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    let logo_url = "<?php echo SITE_URL; ?>/basic/settings/images/logo2.png";

    // All Activity
    let sub_sub_module = "BG";
    let sub_sub_module2 = "BG Processing";
    let module_dtls = "finance/security/bg/all_bg.php";
    let sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    let ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    let activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";


    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
            const key = 'all_bg_' + tab + '_' + id;
            const storedVal = sessionStorage.getItem(key);
            if (storedVal) {
                if ($(this).hasClass('select2')) {
                    $(this).val(storedVal).trigger('change');
                } else {
                    $(this).val(storedVal);
                }
            }
        });
        let tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        let page_current = 'all_bg_' + tab;
        let currentPage = sessionStorage.getItem(page_current) || 0;
        load_data(currentPage, 0);


        $('#from_date').on('change', function() {
            $('#to_date').attr('min', $(this).val());
        });
        $('#to_date').on('change', function() {
            $('#from_date').attr('max', $(this).val());
        });
        $(".fields").on('change keyup', function() {
            const id = $(this).attr('id');
            const val = $(this).val();
            const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
            const key = 'all_bg_' + tab + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });
</script>
<script src="<?php echo SITE_URL; ?>/basic/finance/security/bg/js/functions.js"></script>
<script src="<?php echo SITE_URL; ?>/basic/finance/security/bg/js/filter.js"></script>
<script>
    // Global Query 
    let globalQuery = '';
    let pageName = 'All_BG';

    function load_data(current, start) {
        let tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        let page_current = 'all_bg_' + tab;
        sessionStorage.setItem(page_current, current);
        let limit = $('#maxRows').val();
        let query = "<?php echo $query; ?>";

        let from_date = $('#from_date').val();
        let to_date = $('#to_date').val();
        let claim_date = $('#claim_date').val();
        let orgnstion = $('#orgnstion').val();
        let bgdoc_no = $('#bgdoc_no').val();
        let bg_amnt = $('#bg_amnt').val();
        let bg_bnknm = $('#bg_bnknm').val();
        let dept_bg = $('#dept_bg').val();
        let fullname = $('#fullname').val();
        let sanction_name = $('#sanction_name').val();
        let isuedto = $('#isuedto').val();
        let state_bg = $('#state_bg').val();
        let altbsurch = $('#altbsurch').val().trim();

        if (from_date !== '' && to_date !== '') {
            query += ` AND CAST(x.created_on AS DATE) >= '${from_date}' AND CAST(x.bgexpr_dt AS DATE) <= '${to_date}'`;
        } else if (from_date !== '') {
            query += ` AND x.created_on = '${from_date}'`;
        } else if (to_date !== '') {
            query += ` AND x.bgexpr_dt = '${to_date}'`;
        } else if (claim_date !== '') {
            query += ` AND x.bgclaim_dt = '${claim_date}'`;
        }

        query += addFilter('x.orgnstion', orgnstion);
        query += addFilter('x.bgdoc_no', bgdoc_no);
        query += addFilter('x.bg_amnt', bg_amnt);
        query += addFilter('x.bg_bnknm', bg_bnknm);
        query += addFilter('x.dept_bg', dept_bg);
        query += addFilter('x.created_by', fullname);
        query += addFilter('x.sanction_name', sanction_name);
        query += addFilter('x.isuedto', isuedto);
        query += addFilter('x.state_bg', state_bg);

        if (altbsurch !== '') {
            query += ` AND (
            x.created_on LIKE '${altbsurch}'
            OR x.bgexpr_dt LIKE '${altbsurch}'
            OR x.bgexpr_dt LIKE '${altbsurch}'
            OR x.bgdoc_no LIKE '${altbsurch}'
            OR x.bg_amnt LIKE '${altbsurch}'
            OR x.bg_bnknm LIKE '${altbsurch}'
            OR m.fullname LIKE '${altbsurch}'
            OR x.isuedto LIKE '${altbsurch}'
            OR x.sanction_name LIKE '${altbsurch}'
            OR x.state_bg LIKE '${altbsurch}'
            OR x.dept_bg LIKE '${altbsurch}'
            OR o.organisation LIKE '${altbsurch}'
            OR x.status LIKE '${altbsurch}'
        )`;
        }

        let ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").data('field');
        descsortfield = $(".desc").data('field');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.`id` DESC";
        }

        if (field) {
            query += sorting(field);
        }

        query += sortby;
        globalQuery = query;

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/security/bg/ajax/bg_list_ajax.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start
            },
            beforeSend: function() {
                showBGSkeleton(10, 20);
            },
            success: function(data) {
                let obj = jQuery.parseJSON(data);

                if (
                    (typeof obj === 'object' && obj.status == 'session_expired') ||
                    (typeof data === 'string' && data.indexOf('"status":"session_expired"') !== -1)
                ) {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }

                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                applyColumnVisibility();
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);

                $('tbody').html(`
                <tr>
                    <td colspan="20" class="text-center text-danger">
                        Failed to load data.
                    </td>
                </tr>
            `);
            },
            complete: function() {
                $('#preloader-background').remove();
            }
        });
    }

    const excel_url = "<?php echo SITE_URL; ?>/basic/finance/security/bg/ajax/bg_excel_allexcel_ajax.php";
    const excel_name = 'all_bg_excel_' + Date.now() + '.csv';
    const allExcel_name = 'all_bg_allexcel_' + Date.now() + '.csv';
    const pdf_url = "<?php echo SITE_URL; ?>/basic/finance/security/bg/ajax/bg_pdf_ajax.php";
    const tab = '';
</script>