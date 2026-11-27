<?php
    require_once ('../../../auth.php');
    require_once ('../../../authadmin.php');
    require_once ('../../../config.php');
    require_once ('../../../new_header.php');
    include_once('../../../approvalmatrixfunction.php');
    // error_reporting(E_ALL);
    // ini_set('display_errors', 1);
    $empid = $_SESSION['ERP_SESS_ID'];
?>
<script>
    $(document).ready(function() {
        startclock();
    })
</script>

<style type="text/css">

    #alltab #listing_reqtab {
        max-height: 70vh;
        overflow-y: auto;
        overflow-x: auto;
        position: relative;
    }

    #pro_id thead th {
        position: sticky;
        top: 0;
        z-index: 999;
        background: #d3d3d3;   /* light grey heading */
        color: #333;           /* darker text so it stays readable on grey */
        box-shadow: 0 2px 2px -1px rgba(0,0,0,0.15);
    }

</style>



    <link href="<?php echo SITE_URL; ?>/basic/finance/payment/ddPayment/commonstyle.css" rel="stylesheet">
    <title>My Payment Request DD : Suryam Group</title>
<?php
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $pendingquery = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE request_for IN ('DD','dd') AND (payreq_status = '0' OR payreq_status = '2') AND payreq_by_id = '$sessionid'");
        $pcount = mysqli_num_rows($pendingquery);
?>
                            <div id="page-wrapper">
                                <section class="top-sec" id="pageContent">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                                            <div class="panel tabbed-panel panel-info">
                                                <div class="panel-heading clearfix p-0">
                                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                                                    <input type="hidden" name="page_type" id="page_type" value="<?php echo htmlspecialchars($_GET['page_type'] ?? ''); ?>">

                            <?php
                                    $sessionid = $_SESSION['ERP_SESS_ID'];
                                    $currentType = isset($_GET['page_type']) ? $_GET['page_type'] : 'all';

                                    // Status-wise counts for Pending DD requests
                                    $allquery = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE request_for IN ('dd') AND payreq_by_id = '$sessionid'");
                                    $allrec = mysqli_num_rows($allquery);

                                    $approvedquery = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE request_for IN ('dd') AND payreq_status = '1' AND payreq_by_id = '$sessionid'");
                                    $approvedrec = mysqli_num_rows($approvedquery);

                                    $pendingquery = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE request_for IN ('dd') AND (payreq_status = '0' OR payreq_status = '2') AND payreq_by_id = '$sessionid'");
                                    $pendingrec = mysqli_num_rows($pendingquery);
                                    $pcount = $pendingrec;

                                    $holdquery = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE request_for IN ('dd') AND payreq_status = '4' AND payreq_by_id = '$sessionid'");
                                    $holdrec = mysqli_num_rows($holdquery);

                                    $rejectquery = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE request_for IN ('dd') AND payreq_status = '6' AND payreq_by_id = '$sessionid'");
                                    $rejectrec = mysqli_num_rows($rejectquery);

                                    $recheckquery = mysqli_query($con, "SELECT id FROM fin_dd_pay_request WHERE request_for IN ('dd') AND payreq_status = '3' AND payreq_by_id = '$sessionid'");
                                    $recheckrec = mysqli_num_rows($recheckquery);
                            ?>

                           <ul class="nav nav-tabs"  id="menu">
                                <li class="active" id="menu_all"><a href="my_payment_request_dd.php?page_type=all" class="btn btn-md" onclick="tabfunction('10')">All <span class="badge"><?php echo $allrec; ?></span></a></li>

                                <li class="" id="menu_apprv"><a href="my_payment_request_dd.php?page_type=approve" class="btn btn-md" onclick="tabfunction('1')">My Approved <span class="badge"><?php echo $approvedrec; ?></span></a></li>

                                <li class="" id="menu_pending"><a href="my_payment_request_dd.php?page_type=pending" class="btn btn-md" onclick="tabfunction('0')">My Pending <span class="badge"><?php echo $pcount; ?></span></a></li>

                                <li class="" id="menu_hold"><a href="my_payment_request_dd.php?page_type=hold" class="btn btn-md" onclick="tabfunction('4')">My Hold <span class="badge"><?php echo $holdrec; ?>
                                </span></a></li>

                                <li class="" id="menu_cancel"><a href="my_payment_request_dd.php?page_type=reject" class="btn btn-md" onclick="tabfunction('6')">My Reject <span class="badge"><?php echo $rejectrec; ?></span></a></li>

                                <li class="" id="menu_recheck"><a href="my_payment_request_dd.php?page_type=recheck" class="btn btn-md" onclick="tabfunction('3')">My Recheck <span class="badge"><?php echo $recheckrec; ?></span></a></li>
                            </ul>
                        </div>
                        
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">My Payment Request DD</h4>
                        </div>
                        <div lass="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id"
                                    value=<?php echo $_SESSION['ERP_SESS_ID'];?>>
                               
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                <!-- <a onclick="downloadAllExcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download All Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->

                                <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download PDF"><i
                                        class="fa-sharp fa-solid fa-file-pdf fa-lg" style="color: #1b38db;"></i></a>
                                 <a href="../addpayrequest.php" class="btn btn-primary btn-xs fw-bolder" id="add_dd">Add DD </a>
                                <a href="javascript: history.go(-1)"><i
                                        class="fa-duotone fa-square-left fa-2xl "></i></a>
                            </div>
                        </div>
                    </div> 
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading p-0">
                                    <!--
                                    ------------------------------------------
                                    ***Filter section starts here***
                                    ------------------------------------------
                                    -->
                                    <div class="row">
                                        <input type="hidden" id="currentstatus" value="">
                                        <input type="hidden" id="sess_id" value="<?php echo $empid; ?>">

                                        <!-- From Date -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <input type="date" name="from_date" id="from_date"
                                                class="form-control"
                                                placeholder="From Date"
                                                oninput="handleDateSelection()" />
                                        </div>
                                    </div>

                                    <!-- To Date -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <input type="date" name="to_date" id="to_date"
                                                class="form-control"
                                                placeholder="To Date"
                                                oninput="handleDateSelection()" />
                                        </div>
                                    </div>

                                    <!-- Organization -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="org_id" class="form-control select2"
                                                onchange="load_data('',0)">
                                                <option value="">Organization</option>
                                                <?php 
                                                $orgs = mysqli_query($con, "SELECT id, organisation FROM prj_organisation ORDER BY organisation ASC");
                                                while ($o = mysqli_fetch_object($orgs)) {
                                                    echo '<option value="'.$o->id.'">'.$o->organisation.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Request No -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="req_no" class="form-control select2" onchange="load_data('',0)">
                                                <option value="">Request No</option>
                                                <?php
                                                $reqNos = mysqli_query($con, "SELECT DISTINCT unique_id FROM fin_payment_request_dd WHERE unique_id IS NOT NULL AND unique_id != '' ORDER BY unique_id ASC");
                                                while ($r = mysqli_fetch_object($reqNos)) {
                                                    echo '<option value="'.$r->unique_id.'">'.$r->unique_id.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- DD Head -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="dd_head" class="form-control select2" onchange="load_data('',0)">
                                                <option value="">DD Head</option>
                                                <?php 
                                                $ddheads = mysqli_query($con, "SELECT DISTINCT s.id, s.subtypenm FROM fin_payment_request_dd d JOIN fin_grouping_subtype s ON s.id = d.dd_head WHERE d.dd_head IS NOT NULL AND d.dd_head <> '' ORDER BY s.subtypenm ASC");
                                                while ($h = mysqli_fetch_object($ddheads)) {
                                                    echo '<option value="'.$h->id.'">'.$h->subtypenm.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                     <!-- Payment To -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="payment_to" class="form-control select2" onchange="load_data('',0)" >
                                                <option value="">Payment To</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Project -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="project_id" class="form-control select2"
                                                onchange="load_data('',0)">
                                                <option value="">Project</option>
                                                <?php 
                                                $projects = mysqli_query($con, "SELECT id, pname FROM prj_project ORDER BY pname ASC");
                                                while ($p = mysqli_fetch_object($projects)) {
                                                    echo '<option value="'.$p->id.'">'.$p->pname.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Sub Project -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="sub_project_id" class="form-control select2"
                                                onchange="load_data('',0)">
                                                <option value="">Sub Project</option>
                                                <?php 
                                                $subps = mysqli_query($con, "SELECT id, spname FROM prj_subproject ORDER BY spname ASC");
                                                while ($s = mysqli_fetch_object($subps)) {
                                                    echo '<option value="'.$s->id.'">'.$s->spname.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Request By -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="request_by" class="form-control select2" onchange="load_data('',0)">
                                                <option value="">Request By</option>
                                                <?php
                                                $requestBys = mysqli_query($con, "SELECT DISTINCT x.payreq_by_id, e.fullname FROM fin_dd_pay_request x JOIN mstr_emp e ON x.payreq_by_id = e.id WHERE x.payreq_by_id IS NOT NULL AND e.status='1' ORDER BY e.fullname ASC");
                                                while ($rb = mysqli_fetch_object($requestBys)) {
                                                    echo '<option value="'.$rb->payreq_by_id.'">'.$rb->fullname.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Payment Type -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="payment_type" class="form-control select2"
                                                onchange="load_data('',0)">
                                                <option value="">Payment Type</option>
                                                <option value="normal">Normal</option>
                                                <option value="urgent">Urgent</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Bank Name -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="bank_name" class="form-control select2" onchange="load_data('',0)">
                                                <option value="">Bank Name</option>
                                                <?php
                                                $bankNames = mysqli_query($con, "SELECT DISTINCT dd_banknm FROM fin_payment_request_dd WHERE dd_banknm IS NOT NULL AND dd_banknm != '' ORDER BY dd_banknm ASC");
                                                while ($bank = mysqli_fetch_object($bankNames)) {
                                                    echo '<option value="'.$bank->dd_banknm.'">'.$bank->dd_banknm.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- Account No -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="account_no" class="form-control select2" onchange="load_data('',0)">
                                                <option value="">Account No</option>
                                                <?php
                                                $accNos = mysqli_query($con, "SELECT DISTINCT dd_accntno FROM fin_payment_request_dd WHERE dd_accntno IS NOT NULL AND dd_accntno != '' ORDER BY dd_accntno ASC");
                                                while ($acc = mysqli_fetch_object($accNos)) {
                                                    echo '<option value="'.$acc->dd_accntno.'">'.$acc->dd_accntno.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Bank IFSC Code -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="bank_ifsc" class="form-control select2" onchange="load_data('',0)">
                                                <option value="">Bank IFSC Code</option>
                                                <?php
                                                $ifscCodes = mysqli_query($con, "SELECT DISTINCT dd_bnkifsc FROM fin_payment_request_dd WHERE dd_bnkifsc IS NOT NULL AND dd_bnkifsc != '' ORDER BY dd_bnkifsc ASC");
                                                while ($ifsc = mysqli_fetch_object($ifscCodes)) {
                                                    echo '<option value="'.$ifsc->dd_bnkifsc.'">'.$ifsc->dd_bnkifsc.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- CIF No/CRN No -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="cif_crn_no" class="form-control select2" onchange="load_data('',0)">
                                                <option value="">CIF No/CRN No</option>
                                                <?php
                                                $cifCrnNos = mysqli_query($con, "SELECT DISTINCT dd_ciforcrno FROM fin_payment_request_dd WHERE dd_ciforcrno IS NOT NULL AND dd_ciforcrno != '' ORDER BY dd_ciforcrno ASC");
                                                while ($cif = mysqli_fetch_object($cifCrnNos)) {
                                                    echo '<option value="'.$cif->dd_ciforcrno.'">'.$cif->dd_ciforcrno.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Created By -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select id="created_by"
                                                class="form-control select2"
                                                style="width:100%;"
                                                onchange="load_data('',0)">
                                                <option value="">Created By</option>

                                                <?php 
                                                $query = "SELECT x.position, x.employee_id, y.id,
                                                        y.fullname AS name, d.dept_name, y.status
                                                        FROM hr_employee_service_register x
                                                        JOIN mstr_emp y ON x.emp_name = y.id
                                                        JOIN hr_department d ON x.department_id = d.id
                                                        WHERE x.ref_id = 0 AND y.status = '1'

                                                        UNION

                                                        SELECT x.position, x.employee_id, y.id,
                                                        y.fullname AS name, d.dept_name, y.status
                                                        FROM hr_employee_service_register x
                                                        JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id
                                                        JOIN hr_department d ON x.department_id = d.id
                                                        WHERE x.ref_id <> 0 AND y.status = '1'

                                                        ORDER BY id ASC";

                                                $sql = mysqli_query($con, $query);

                                                while ($data = mysqli_fetch_object($sql)) {
                                                    echo '<option value="'.$data->id.'">'.$data->name.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Status -->
                                    <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <select name="status" class="form-control select2"
                                                id="status"
                                                onchange="load_data('',0)">
                                                <option value="">Status</option>
                                                <option value="0">Pending</option>
                                                <option value="1">Approved</option>
                                                <option value="4">Hold</option>
                                                <option value="3">Recheck</option>
                                                <option value="6">Reject</option>
                                            </select>
                                        </div>
                                    </div>

                                        <div class="col-lg-2 col-md-3 col-sm-6 col-xs-12">
                                            <div class="form-group input-group mb-1">
                                                <input type="text"
                                                    name="altbsurch"
                                                    id="altbsurch"
                                                    class="form-control"
                                                    placeholder="Search"
                                                    onkeyup="load_data('',0)">

                                                <span class="input-group-btn">
                                                    <button class="btn btn-default"
                                                        type="button"
                                                        onclick="load_data('',0)">
                                                        <i class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="col-lg-1 col-md-2 col-sm-4 col-xs-6">
                                            <div class="form-group mb-1">
                                                <select class="form-control"
                                                    name="state"
                                                    id="maxRows"
                                                    onchange="load_data()">

                                                    <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";} ?>>10</option>
                                                    <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";} ?>>25</option>
                                                    <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";} ?>>50</option>
                                                    <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";} ?>>100</option>
                                                    <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";} ?>>200</option>
                                                    <option value="500" <?php if($_SESSION['maxRow']=='500'){echo "selected";} ?>>ALL</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Reload + Filter -->
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div style="display:flex; gap:8px; align-items:center; justify-content:flex-end;">

                                            <!-- Reload -->
                                            <a class="btn btn-bitbucket"
                                                style="width:36px; height:34px; display:flex; align-items:center; justify-content:center;"
                                                onclick="window.location.reload();">
                                                <i class="fa-duotone fa-arrows-rotate"></i>
                                            </a>

                                            <!-- Filter -->
                                            <div class="dropdown">
                                                <span class="table_filtericon"
                                                    data-toggle="dropdown"
                                                    style="cursor:pointer;">

                                                    <i class="fa fa-filter btn btn-success"
                                                        style="width:36px; height:34px; display:flex; align-items:center; justify-content:center;"></i>
                                                </span>

                                                <div class="table_column_filter dropdown-menu dropdown-menu-right p-3"
                                                    style="min-width:200px;">

                                                    <div class="toggles">
                                                        <label style="display:flex; align-items:center; gap:8px;">
                                                            <input type="checkbox" value="all">
                                                            <span>All</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                    <!--
                                    -----------------------------------------
                                    ***Filter section ends here***
                                    -----------------------------------------
                                    -->
                                </div>
                                <input id="query" type="hidden" />
                                
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered" id='pro_id'>
                                        <thead>
                                            <tr class="bg-dark">
                                            <th class="text-center" id="sl_no">Sl. No.</th>
                                            <th class="text-center" id="org">Organization</th>
                                            <th class="text-center" id="pr_num">Request No</th>
                                            <th class="text-center" id="cdate">Request Date</th>
                                            <th class="text-center" id="amount">Amount</th>
                                            <th class="text-center" id="c_by">Request By</th>
                                            <th class="text-center" id="dd_head">DD Head</th>
                                            <th class="text-center" id="credit_to">Payment To</th>
                                            <th class="text-center" id="project">Project</th>
                                            <th class="text-center" id="sub_project">Sub Project</th>
                                            <th class="text-center" id="dd_accntno">Account No</th>
                                            <th class="text-center" id="dd_banknm">Bank Name</th>
                                            <th class="text-center" id="dd_bnkifsc">Bank IFSC</th>
                                            <th class="text-center" id="dd_ciforcrno">CIF No/CRN No</th>
                                            <th class="text-center" id="pay_type">Payment Type</th>
                                            <th class="text-center" id="status">Status</th>
                                            <th class="text-center" id="status_details">Status Details</th>
                                            <th class="text-center" id="payment_mode">Stage Remark</th>
                                            <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>

	
                                        <?php
                                            if(isset($_GET['page_type']) && $_GET['page_type'] == 'approve') {
                                                $result1 = "SELECT x.*, x.`payreq_by_id` AS created_by, x.`payreq_dt` AS created_at, x.`payreq_status` AS aprvl_status, o.`organisation` AS organ_name, a.`fullname`, IF(x.`emergency_pay`='1','Urgent','Normal') AS payment_type, p.pname AS prjname, sp.spname AS sbprname, dd.beneficiary_name AS cre_to, dd.project AS dd_project, dd.sub_project AS dd_subproject, dd.dd_head AS cre_by, dd.unique_id AS unique_id, dd.dd_accntno AS dd_accntno, dd.dd_banknm AS dd_banknm, dd.dd_bnkifsc AS dd_bnkifsc, dd.dd_ciforcrno AS dd_ciforcrno FROM fin_dd_pay_request x LEFT JOIN mstr_emp a ON x.`payreq_by_id` = a.`id` LEFT JOIN prj_organisation o ON x.`organisation_id` = o.`id` LEFT JOIN prj_project p ON x.`project_id` = p.`id` LEFT JOIN prj_subproject sp ON x.`sub_prj` = sp.`id` LEFT JOIN fin_payment_request_dd dd ON (x.`id` = dd.`payreq_id` OR x.`pay_request_id` = dd.`payreq_id`) WHERE x.`request_for` = 'dd' AND x.`payreq_status` = '1'";

                                            } else if(isset($_GET['page_type']) && $_GET['page_type'] == 'pending') {
                                                $stats = "(x.`payreq_status` = '0' OR x.`payreq_status` = '2')";
                                                $result1 = "SELECT x.*, x.`payreq_by_id` AS created_by, x.`payreq_dt` AS created_at, x.`payreq_status` AS aprvl_status, o.`organisation` AS organ_name, a.`fullname`, IF(x.`emergency_pay`='1','Urgent','Normal') AS payment_type, p.pname AS prjname, sp.spname AS sbprname, dd.beneficiary_name AS cre_to, dd.project AS dd_project, dd.sub_project AS dd_subproject, dd.dd_head AS cre_by, dd.unique_id AS unique_id, dd.dd_accntno AS dd_accntno, dd.dd_banknm AS dd_banknm, dd.dd_bnkifsc AS dd_bnkifsc, dd.dd_ciforcrno AS dd_ciforcrno FROM fin_dd_pay_request x LEFT JOIN mstr_emp a ON x.`payreq_by_id` = a.`id` LEFT JOIN prj_organisation o ON x.`organisation_id` = o.`id` LEFT JOIN prj_project p ON x.`project_id` = p.`id` LEFT JOIN prj_subproject sp ON x.`sub_prj` = sp.`id` LEFT JOIN fin_payment_request_dd dd ON (x.`id` = dd.`payreq_id` OR x.`pay_request_id` = dd.`payreq_id`) WHERE x.`request_for` = 'dd' AND $stats";

                                            } else if(isset($_GET['page_type']) && $_GET['page_type'] == 'reject') {
                                                $result1 = "SELECT x.*, x.`payreq_by_id` AS created_by, x.`payreq_dt` AS created_at, x.`payreq_status` AS aprvl_status, o.`organisation` AS organ_name, a.`fullname`, IF(x.`emergency_pay`='1','Urgent','Normal') AS payment_type, p.pname AS prjname, sp.spname AS sbprname, dd.beneficiary_name AS cre_to, dd.project AS dd_project, dd.sub_project AS dd_subproject, dd.dd_head AS cre_by, dd.unique_id AS unique_id, dd.dd_accntno AS dd_accntno, dd.dd_banknm AS dd_banknm, dd.dd_bnkifsc AS dd_bnkifsc, dd.dd_ciforcrno AS dd_ciforcrno FROM fin_dd_pay_request x LEFT JOIN mstr_emp a ON x.`payreq_by_id` = a.`id` LEFT JOIN prj_organisation o ON x.`organisation_id` = o.`id` LEFT JOIN prj_project p ON x.`project_id` = p.`id` LEFT JOIN prj_subproject sp ON x.`sub_prj` = sp.`id` LEFT JOIN fin_payment_request_dd dd ON (x.`id` = dd.`payreq_id` OR x.`pay_request_id` = dd.`payreq_id`) WHERE x.`request_for` = 'dd' AND x.`payreq_status` = '6'";

                                            } else if(isset($_GET['page_type']) && $_GET['page_type'] == 'recheck') {
                                                $result1 = "SELECT x.*, x.`payreq_by_id` AS created_by, x.`payreq_dt` AS created_at, x.`payreq_status` AS aprvl_status, o.`organisation` AS organ_name, a.`fullname`, IF(x.`emergency_pay`='1','Urgent','Normal') AS payment_type, p.pname AS prjname, sp.spname AS sbprname, dd.beneficiary_name AS cre_to, dd.project AS dd_project, dd.sub_project AS dd_subproject, dd.dd_head AS cre_by, dd.unique_id AS unique_id, dd.dd_accntno AS dd_accntno, dd.dd_banknm AS dd_banknm, dd.dd_bnkifsc AS dd_bnkifsc, dd.dd_ciforcrno AS dd_ciforcrno FROM fin_dd_pay_request x LEFT JOIN mstr_emp a ON x.`payreq_by_id` = a.`id` LEFT JOIN prj_organisation o ON x.`organisation_id` = o.`id` LEFT JOIN prj_project p ON x.`project_id` = p.`id` LEFT JOIN prj_subproject sp ON x.`sub_prj` = sp.`id` LEFT JOIN fin_payment_request_dd dd ON (x.`id` = dd.`payreq_id` OR x.`pay_request_id` = dd.`payreq_id`) WHERE x.`request_for` = 'dd' AND x.`payreq_status` = '3'";

                                            } else if(isset($_GET['page_type']) && $_GET['page_type'] == 'hold') {
                                                $result1 = "SELECT x.*, x.`payreq_by_id` AS created_by, x.`payreq_dt` AS created_at, x.`payreq_status` AS aprvl_status, o.`organisation` AS organ_name, a.`fullname`, IF(x.`emergency_pay`='1','Urgent','Normal') AS payment_type, p.pname AS prjname, sp.spname AS sbprname, dd.beneficiary_name AS cre_to, dd.project AS dd_project, dd.sub_project AS dd_subproject, dd.dd_head AS cre_by, dd.unique_id AS unique_id, dd.dd_accntno AS dd_accntno, dd.dd_banknm AS dd_banknm, dd.dd_bnkifsc AS dd_bnkifsc, dd.dd_ciforcrno AS dd_ciforcrno FROM fin_dd_pay_request x LEFT JOIN mstr_emp a ON x.`payreq_by_id` = a.`id` LEFT JOIN prj_organisation o ON x.`organisation_id` = o.`id` LEFT JOIN prj_project p ON x.`project_id` = p.`id` LEFT JOIN prj_subproject sp ON x.`sub_prj` = sp.`id` LEFT JOIN fin_payment_request_dd dd ON (x.`id` = dd.`payreq_id` OR x.`pay_request_id` = dd.`payreq_id`) WHERE x.`request_for` = 'dd' AND x.`payreq_status` = '4'";

                                            } else {
                                                $result1 = "SELECT x.*, x.`payreq_by_id` AS created_by, x.`payreq_dt` AS created_at, x.`payreq_status` AS aprvl_status, o.`organisation` AS organ_name, a.`fullname`, IF(x.`emergency_pay`='1','Urgent','Normal') AS payment_type, p.pname AS prjname, sp.spname AS sbprname, dd.beneficiary_name AS cre_to, dd.project AS dd_project, dd.sub_project AS dd_subproject, dd.dd_head AS cre_by, dd.unique_id AS unique_id, dd.dd_accntno AS dd_accntno, dd.dd_banknm AS dd_banknm, dd.dd_bnkifsc AS dd_bnkifsc, dd.dd_ciforcrno AS dd_ciforcrno FROM fin_dd_pay_request x LEFT JOIN mstr_emp a ON x.`payreq_by_id` = a.`id` LEFT JOIN prj_organisation o ON x.`organisation_id` = o.`id` LEFT JOIN prj_project p ON x.`project_id` = p.`id` LEFT JOIN prj_subproject sp ON x.`sub_prj` = sp.`id` LEFT JOIN fin_payment_request_dd dd ON (x.`id` = dd.`payreq_id` OR x.`pay_request_id` = dd.`payreq_id`) WHERE x.`request_for` = 'dd'";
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
<?php require_once ('../../../new_footer.php'); ?>

<script>
        window.load_data = window.load_data || function() {};
        //tooltip mouseover PDF / xsl
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        });
        $(document).ready(function() {

            /*
            ---------------------------------------------
            ***Tab active status section starts here***
            ---------------------------------------------
            */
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

            } else if (tab == 'reject') {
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
            /*
            ----------------------------------------------------
            ***Tab active status section ends here***
            ----------------------------------------------------
            */

            /*
            -----------------------------------------------------
            ***Column show hide filter section starts here***
            -----------------------------------------------------
            */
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
            /*
            -----------------------------------------------------
            ***Column show hide filter section ends here***
            -----------------------------------------------------
            */
        });
        $(".table_filtericon").click("on", function() {
            $(".table_column_filter").toggleClass("open");
        });


        function handleDateSelection() {
            var startDate = document.getElementById("from_date").value;
            var endDate = document.getElementById("to_date").value;
            load_data('', 0);
        }

        /*
        -----------------------------------------------------
        ***Filter query and listing ajax section starts here***
        -----------------------------------------------------
        */
        function load_data(current, start) {
            var limit = $('#maxRows').val();

            $('#pro_id td, #pro_id th').show();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);

            var pgNm = "mngrent";
            var page_type = $('#page_type').val();
            if (start != "") {
                var start = "<?php echo $_SESSION['pgNum'];?>";
            }
            var query = "<?php echo addslashes($result1); ?> ";
            if (query.toLowerCase().indexOf('where') == -1) {
                query += " WHERE 1=1 ";
            }

            // Search panel section..............
            var sess_id = $('#sess_id').val();
            var fdt = $('#from_date').val();
            var tdt = $('#to_date').val();
            var org_id = $('#org_id').val();
            var req_no = $('#req_no').val();
            var payment_to = $('#payment_to').val();
            var dd_head = $('#dd_head').val();
            var project_id = $('#project_id').val();
            var sub_project_id = $('#sub_project_id').val();
            var payment_type = $('#payment_type').val();
            var request_by = $('#request_by').val();
            var account_no = $('#account_no').val();
            var bank_name = $('#bank_name').val();
            var bank_ifsc = $('#bank_ifsc').val();
            var cif_crn_no = $('#cif_crn_no').val();
            var created_by = $('#created_by').val();
            var status = $('#status').val();
            var altbsurch = $('#altbsurch').val();
            var pcount = "<?php echo $pcount;?>";

            if (fdt != '' && tdt != '') {
                query += " AND DATE(x.`payreq_dt`) >= '" + fdt + "' ";
                query += " AND DATE(x.`payreq_dt`) <= '" + tdt + "' ";
            } else if (fdt != '') {
                query += " AND DATE(x.`payreq_dt`) >= '" + fdt + "' ";
            } else if (tdt != '') {
                query += " AND DATE(x.`payreq_dt`) <= '" + tdt + "' ";
            }
            if (sess_id != '') {
                query += " AND x.`payreq_by_id` = '" + sess_id + "' ";
            }
            if (created_by != '') { query += " AND x.`payreq_by_id` = '" + created_by + "'"; }
            if (status != '') {
                if (status == '0') {
                    query += " AND (x.`payreq_status` ='" + 0 + "' OR x.`payreq_status` ='" + 2 + "') ";
                } else {
                    query += " AND x.`payreq_status` ='" + status + "' ";
                }
            }
            if (altbsurch != '') {
                query += " AND (";
                query += " x.`pr_num` LIKE '%" + altbsurch + "%'";
                query += " OR a.`fullname` LIKE '%" + altbsurch + "%'";
                query += " OR o.`organisation` LIKE '%" + altbsurch + "%'";
                query += " OR x.`payreq_amt` LIKE '%" + altbsurch + "%'";
                query += " OR p.`pname` LIKE '%" + altbsurch + "%'";
                query += " OR sp.`spname` LIKE '%" + altbsurch + "%'";
                query += " OR dd.`beneficiary_name` LIKE '%" + altbsurch + "%'";
                query += " OR dd.`dd_accntno` LIKE '%" + altbsurch + "%'";
                query += " OR dd.`dd_banknm` LIKE '%" + altbsurch + "%'";
                query += " OR dd.`dd_bnkifsc` LIKE '%" + altbsurch + "%'";
                query += " OR dd.`dd_ciforcrno` LIKE '%" + altbsurch + "%'";
                query += " OR dd.`unique_id` LIKE '%" + altbsurch + "%'";
                query += ")";
            }

            if (org_id != '') {
                query += " AND x.`organisation_id` = '" + org_id + "' ";
            }
            if (req_no != '') {
                query += " AND x.`pr_num` LIKE '%" + req_no + "%' ";
            }
            if (project_id != '') {
                query += " AND (x.`project_id` = '" + project_id + "' OR x.`pay_request_id` IN (SELECT payreq_id FROM fin_payment_request_dd WHERE `project` = '" + project_id + "')) ";
            }
            if (sub_project_id != '') {
                query += " AND (x.`sub_prj` = '" + sub_project_id + "' OR x.`pay_request_id` IN (SELECT payreq_id FROM fin_payment_request_dd WHERE `sub_project` = '" + sub_project_id + "')) ";
            }
            if (payment_type != '') {
                if (payment_type == 'urgent') {
                    query += " AND x.`emergency_pay` = '1' ";
                } else if (payment_type == 'normal') {
                    query += " AND (x.`emergency_pay` = '0' OR x.`emergency_pay` IS NULL) ";
                }
            }
            if (payment_to != '') {
                query += " AND ( x.`pay_request_id` IN (SELECT payreq_id FROM fin_payment_request_dd WHERE `beneficiary_name` LIKE '%" + payment_to + "%') ) ";
            }
            if (dd_head != '') {
                query += " AND ( x.`pay_request_id` IN (SELECT payreq_id FROM fin_payment_request_dd WHERE `dd_head` = '" + dd_head + "') ) ";
            }
            if (request_by != '') {
                query += " AND x.`payreq_by_id` = '" + request_by + "' ";
            }
            if (account_no != '') {
                query += " AND ( x.`pay_request_id` IN (SELECT payreq_id FROM fin_payment_request_dd WHERE `dd_accntno` = '" + account_no + "') ) ";
            }
            if (bank_name != '') {
                query += " AND ( x.`pay_request_id` IN (SELECT payreq_id FROM fin_payment_request_dd WHERE `dd_banknm` = '" + bank_name + "') ) ";
            }
            if (bank_ifsc != '') {
                query += " AND ( x.`pay_request_id` IN (SELECT payreq_id FROM fin_payment_request_dd WHERE `dd_bnkifsc` = '" + bank_ifsc + "') ) ";
            }
            if (cif_crn_no != '') {
                query += " AND ( x.`pay_request_id` IN (SELECT payreq_id FROM fin_payment_request_dd WHERE `dd_ciforcrno` = '" + cif_crn_no + "') ) ";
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
                sortby = "ORDER BY x.`id` DESC ";
            }

            if (field == 'sl_no') {
                query += " ORDER BY x.`id` ";
            }

            if (field == 'cdate') {
                query += " ORDER BY x.`payreq_dt` ";
            }
            if (field == 'c_by') {
                query += " ORDER BY x.`payreq_by_id` ";
            }

            if (field == 'status') {
                query += " ORDER BY x.`payreq_status` ";
            }
            if (field == 'status_details') {
                query += " ORDER BY x.`payreq_status` ";
            }
            if (field == 'payment_mode') {
                query += " ORDER BY x.`payreq_status` ";
            }
            if (field == 'org') {
                query += " ORDER BY x.`organisation_id` ";
            }

            query += " " + sortby;
            $('#query').val(query);
            $.ajax({
                url: "ajax_all_payment_request_dd.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    pageName: pgNm,
                    start: start,
                    page_type: page_type,
                    pcount: pcount,
                    show_status_cols: 1,
                    page_source: 'my'
                },
                beforeSend: function() {
                    $('#pro_id tbody').html('<tr><td colspan="17"><div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div></td></tr>');
                },
                success: function(data) {
                    try {
                        var obj = (typeof data === 'string') ? jQuery.parseJSON(data) : data;
                        $('#pro_id tbody').html(obj['tbl'] || '');
                        $('#rows_count').html(obj['pgHtml'] || '');
                    } catch (e) {
                        var raw = (typeof data === 'string') ? data : JSON.stringify(data);
                        var safe = $('<div>').text(raw).html();
                        $('#pro_id tbody').html('<tr><td colspan="17"><pre style="white-space:pre-wrap;">'+safe+'</pre></td></tr>');
                        $('#rows_count').html('');
                    }
                }

            })
        }
        window.load_data = load_data;
        /*
        -----------------------------------------------------------
        ***Filter query and listing ajax section ends here***
        -----------------------------------------------------------
        */
        /*
        -----------------------------------------------------------
        ***Pagination click section starts here***
        -----------------------------------------------------------
        */
        function navPage(current) {
            $('li.page-item').removeClass('active');
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
        }

        // Event delegation for pagination links
        $(document).on('click', '.pagination a.page-link:not([href="#"])', function(e) {
            e.preventDefault();
            var page = $(this).data('page_number');
            if (page) {
                navPage(page);
            }
        });
        /*
        -----------------------------------------------------------
        ***Pagination click section ends here***
        -----------------------------------------------------------
        */
        $(document).ready(function() {
            $('.select2').select2();
            load_data();
            $('#pro_id th').addClass('sorting');
            // Dependent Payment To options based on DD Head
            function fillPaymentTo(dd_head) {
                var $pt = $('#payment_to');
                $pt.prop('disabled', true).empty().append('<option value="">Payment To</option>');
                if (!dd_head) { $pt.trigger('change.select2'); return; }
                $.ajax({
                    url: 'ajax_all_payment_request_dd.php',
                    method: 'POST',
                    dataType: 'json',
                    data: { action: 'get_payment_to', dd_head: dd_head },
                    success: function(res){
                        if (res && res.options) {
                            $.each(res.options, function(_, opt){
                                $pt.append($('<option>', {value: opt.value, text: opt.label}));
                            });
                            $pt.prop('disabled', false);
                            $pt.trigger('change.select2');
                        }
                    }
                });
            }
            $('#dd_head').on('change', function(){ fillPaymentTo($(this).val()); });
            if ($('#dd_head').val()) { fillPaymentTo($('#dd_head').val()); }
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

        function updateStatusActive(id, status) {
            var newStatus = (status == 1) ? 0 : 1;
            var statusText = (newStatus == 1) ? 'Active' : 'In Active';

            if (confirm('Are you sure you want to change this TDS status to ' + statusText + '?')) {
                $.ajax({
                    url: "ajax_tds_status_toggle.php",
                    method: "POST",
                    data: {
                        id: id,
                        status: newStatus
                    },
                    success: function(response) {
                        if ($.trim(response) == 'success') {
                            alert('TDS status changed to ' + statusText + ' successfully.');
                            load_data();
                        } else {
                            alert('Unable to update TDS status.');
                        }
                    }
                });
            }
        }
</script>
<script type="text/javascript">
        function downloadexcel() {
                var val = $('#page_type').val();
                var page_type = (!val || val.trim() === '') ? 'all' : val;
                var session_id = $('#session_id').val();
                var query = $('#query').val();

                submitTdsDownloadForm("<?php echo SITE_URL; ?>/basic/finance/payment/ddPayment/mng_payment_request_dd_excel.php", query, session_id, page_type);
                allActivity("Download File");
        }
        function downloadpdf() {
                var val = $('#page_type').val();
                var page_type = (!val || val.trim() === '') ? 'all' : val;
                var session_id = $('#session_id').val();
                var query = $('#query').val();
                submitTdsDownloadForm("<?php echo SITE_URL; ?>/basic/finance/payment/ddPayment/mng_payment_request_dd_pdf.php", query, session_id, page_type);
                allActivity("Download File");
        }
        function downloadAllExcel() {
                var val = $('#page_type').val();
                var page_type = (!val || val.trim() === '') ? 'all' : val;
                var session_id = $('#session_id').val();

                submitTdsDownloadForm("<?php echo SITE_URL; ?>/basic/finance/payment/ddPayment/mng_payment_request_dd_excel_all.php", '', session_id, page_type);
                allActivity("Download All File");
        }
        function submitTdsDownloadForm(url, query, session_id, page_type) {
                var form = $('<form>', {
                    method: 'POST',
                    action: url,
                    target: '_blank'
                    });
                    form.append($('<input>', {type: 'hidden', name: 'query', value: query}));
                    form.append($('<input>', {type: 'hidden', name: 'sesid', value: session_id}));
                    form.append($('<input>', {type: 'hidden', name: 'page_type', value: page_type}));
                    $('body').append(form);
                    form.submit();
                    form.remove();
        }
                var module          = "Finance";
                var sub_module      = "Payment";
                var sub_sub_module  = "Payment Request DD";
                var sub_sub_module2 = "";
                var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
                var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
                var module_dtls     = "finance/payment/ddPayment/pending_payment_request_dd.php";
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
                    console.log('All Activity logged:', response);
                },
                error: function (xhr, status, error) {
                    console.error('Error in All Activity AJAX request:', error);
                }
                });
            }
</script>