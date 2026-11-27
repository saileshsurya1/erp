<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once('fetch_customers.php');
$sessionid  = $_SESSION['ERP_SESS_ID'];
$type_value = $_GET['type'];
$type_text  = getBlockingType($type_value);
$tab        = $_POST['tab'] ?? 'all';

$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN apv_status = 1 THEN id END) AS approve_rows,
        COUNT(CASE WHEN apv_status = 4 THEN id END) AS hold_rows,
        COUNT(CASE WHEN apv_status = 3 THEN id END) AS recheck_rows,
        COUNT(CASE WHEN apv_status in(0,2) THEN id END) AS pending_rows,
        COUNT(CASE WHEN apv_status = 6 THEN id END) AS reject_rows
    FROM fin_customer_blocking WHERE blk_unblk_type ='$type_value'");

$status_list_result = mysqli_fetch_object($status_list_query);

// for destroy sessions
if (!empty($_POST['reset'])) {
    unset($_SESSION['pg_all_customer_blocking']);
    exit;
}
?>
<title>All Customer <?= $type_text ?>: Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-5 col-sm-5 col-xs-5 pull-left px-2">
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
                        <div class="col-lg-2 col-md-3 col-sm-3 col-xs-3">
                            <h4 class="fw-bolder m-0 pt-1 text-center">All Customer <?= $type_text ?></h4>
                            <marquee>
                                <p class="mb-0 text-danger">All Customer <?= $type_text ?> All Customer <?= $type_text ?></p>
                            </marquee>
                        </div>
                        <div class=" col-lg-5 col-md-4 col-sm-4 col-xs-4 panel-title pull-right p-0">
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
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="from_date" class="form-control fields"
                                                            id="from_date" title="From Date"
                                                            onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="to_date" class="form-control fields"
                                                            id="to_date" title="To Date" onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="requestNo" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Request No</option>
                                                            <?php
                                                            $reqno_query = mysqli_query($con, "SELECT req_no FROM `fin_customer_blocking` WHERE blk_unblk_type ='$type_value'");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->req_no . "'>" . $row->req_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="type" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Type</option>
                                                            <?php
                                                            $type_query = mysqli_query($con, "SELECT DISTINCT x.type,f.subtypenm FROM `fin_customer_blocking` x INNER JOIN fin_grouping_subtype f on f.id = x.type AND x.blk_unblk_type ='$type_value' ORDER BY f.subtypenm ASC");
                                                            while ($row = mysqli_fetch_object($type_query)) {
                                                                echo "<option value='" . $row->type . "'>" . $row->subtypenm . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="comp_name" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Comapeny Name</option>
                                                            <?php
                                                            $comp_query = mysqli_query($con, "SELECT DISTINCT c.companynm as company_name , c.gstin as gstin , c.pan as pan , c.tan as tan FROM fin_customer_blocking x LEFT JOIN fin_customers c ON c.id = x.parent_id WHERE x.blk_unblk_type ='$type_value' AND c.companynm IS NOT NULL AND c.companynm <> '' ORDER BY company_name ASC");
                                                            while ($row = mysqli_fetch_object($comp_query)) {
                                                                $pan_tan     = !empty($row->pan) ? $row->pan : $row->tan;
                                                                $pan_tnatype = !empty($row->pan) ? 'PAN' : (!empty($row->tan) ? 'TAN' : '');
                                                                $details = [];
                                                                if (!empty($row->gstin)) {
                                                                    $details[] = "GSTIN/UIN : {$row->gstin}";
                                                                }

                                                                if (!empty($pan_tan)) {
                                                                    $details[] = "{$pan_tnatype} : {$pan_tan}";
                                                                }

                                                                // Final display name
                                                                $display_name = $row->company_name;
                                                                if (!empty($details)) {
                                                                    $display_name .= " (" . implode(', ', $details) . ")";
                                                                }
                                                                echo "<option value='" . htmlspecialchars($row->company_name) . "'>"
                                                                    . htmlspecialchars($display_name) .
                                                                    "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="primary_cont" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">Select Primary Contact</option>
                                                            <?php
                                                            $pmcont_query = mysqli_query($con, "SELECT DISTINCT c.prmcontnm as contact_person FROM fin_customer_blocking x LEFT JOIN fin_customers c ON c.id = x.parent_id WHERE x.blk_unblk_type ='$type_value' AND c.prmcontnm IS NOT NULL AND c.prmcontnm <> '' ORDER BY contact_person ASC");
                                                            while ($row = mysqli_fetch_object($pmcont_query)) {
                                                                if (!empty($row->contact_person)) {
                                                                    echo "<option value='" . $row->contact_person . "'>" . $row->contact_person . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="workph" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Work Phone</option>
                                                            <?php
                                                            $workph_query = mysqli_query($con, "SELECT DISTINCT c.workph as contact_number FROM fin_customer_blocking x LEFT JOIN fin_customers c ON c.id = x.parent_id WHERE x.blk_unblk_type ='$type_value' AND c.workph IS NOT NULL AND c.workph <> '' ORDER BY contact_number ASC");
                                                            while ($row = mysqli_fetch_object($workph_query)) {
                                                                if (!empty($row->contact_number)) {
                                                                    echo "<option value='" . $row->contact_number . "'>" . $row->contact_number . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="gst_treat" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select GST Treatment</option>
                                                            <?php
                                                            $workph_query = mysqli_query($con, "SELECT DISTINCT c.gsttreat as gst_treatment FROM fin_customer_blocking x LEFT JOIN fin_customers c ON c.id = x.parent_id WHERE x.blk_unblk_type ='$type_value' AND c.gsttreat IS NOT NULL AND c.gsttreat <> '' ORDER BY gst_treatment ASC");
                                                            while ($row = mysqli_fetch_object($workph_query)) {
                                                                if (!empty($row->gst_treatment)) {
                                                                    echo "<option value='" . $row->gst_treatment . "'>" . $row->gst_treatment . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="gstin" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select GSTIN / UIN</option>
                                                            <?php
                                                            $workph_query = mysqli_query($con, "SELECT DISTINCT c.gstin gstin_number FROM fin_customer_blocking x LEFT JOIN fin_customers c ON c.id = x.parent_id WHERE x.blk_unblk_type ='$type_value' AND c.gstin IS NOT NULL AND c.gstin <> '' ORDER BY gstin_number ASC");
                                                            while ($row = mysqli_fetch_object($workph_query)) {
                                                                if (!empty($row->gstin_number)) {
                                                                    echo "<option value='" . $row->gstin_number . "'>" . $row->gstin_number . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="pan_tan" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">Select PAN / TAN</option>

                                                            <?php
                                                            $panTan_query = mysqli_query($con, "SELECT DISTINCT c.pan as pan , c.tan as tan FROM fin_customer_blocking x LEFT JOIN fin_customers c ON c.id = x.parent_id WHERE x.blk_unblk_type ='$type_value'");

                                                            while ($row = mysqli_fetch_object($panTan_query)) {

                                                                if (!empty($row->pan)) {
                                                                    echo "<option value='{$row->pan}'>PAN : {$row->pan}</option>";
                                                                }

                                                                if (!empty($row->tan)) {
                                                                    echo "<option value='{$row->tan}'>TAN : {$row->tan}</option>";
                                                                }
                                                            }
                                                            ?>

                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="created_by" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Created By</option>
                                                            <?php
                                                            $reqno_query = mysqli_query($con, "SELECT DISTINCT created_by FROM `fin_customer_blocking` WHERE blk_unblk_type ='$type_value'");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->created_by . "'>" . getAllemployeedetails($con, $row->created_by) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" id="search" placeholder="Search.." class="form-control fields" onkeyup="load_data()">
                                                        <span class="input-group-btn">
                                                            <a class="btn btn-primary"><i
                                                                    class="fa-solid fa-magnifying-glass"></i>
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-10 col-md-8 col-sm-6"></div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-5">
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control fields" id="maxRows" name="maxRows" onchange="load_data()">
                                                            <option value="10" <?= ($_SESSION['pg_all_customer_blocking'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_all_customer_blocking'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_all_customer_blocking'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_all_customer_blocking'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_all_customer_blocking'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_all_customer_blocking'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" id="reset"><i
                                                            class="fa-duotone fa-arrows-rotate"></i></a>
                                                    <div class="pull-right">
                                                        <span class="pull-left table_filtericon"
                                                            style="width: fit-content; margin-left: auto; display: block;"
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
                                        </form>
                                    </div>
                                </div>
                                <div class="panel-body p-1">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100"
                                            id="listing_tableID1">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="text-center" id="sl_no">Sl No.</th>
                                                    <th class="text-center sorting" id="req_no">Request No</th>
                                                    <th class="text-center sorting" id="type">Type</th>
                                                    <th class="text-center sorting" id="cmpny_name">Company Name</th>
                                                    <th class="text-center sorting" id="pm_cont">Contact Person</th>
                                                    <th class="text-center sorting" id="wrkphone">Work Phone</th>
                                                    <th class="text-center sorting" id="gsttrmnt">GST Treatment</th>
                                                    <th class="text-center sorting" id="gstinn">GSTIN / UIN</th>
                                                    <th class="text-center sorting" id="panTan">PAN / TAN</th>
                                                    <th class="text-center sorting" id="fullname">Created By</th>
                                                    <th class="text-center sorting" id="crtd_on">Created On</th>
                                                    <th class="text-center sorting" id="stus">Status</th>
                                                    <th class="text-center sorting" id="stus_dtls">Status Details</th>
                                                    <th class="text-center sorting" id="stg_mrk">Stage Remark</th>
                                                    <th class="text-center sorting" id="oprtns">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT x.id , x.blk_unblk_type , x.req_no , x.org_id , x.prj_id , x.subprj_id, x.created_by , x.stage_no , x.apv_status , g.subtypenm AS subtype_name, x.attmt, x.created_on, m.fullname AS created_by_name, f.companynm as company_name, f.prmcontnm as contact_person, f.workph as contact_number, f.gsttreat as gst_treatment, f.gstin as gstin_number , f.status as all_status , f.pan as pan, f.tan as tan FROM fin_customer_blocking x LEFT JOIN mstr_emp m ON m.id = x.created_by LEFT JOIN fin_grouping_subtype g ON g.id = x.type LEFT JOIN fin_customers f ON f.id = x.parent_id WHERE blk_unblk_type ='$type_value'";
                                                $queries = [
                                                    'pending'  => " AND x.apv_status IN (0,2)",
                                                    'approved' => " AND x.apv_status = 1",
                                                    'hold'     => " AND x.apv_status = 4",
                                                    'recheck'  => " AND x.apv_status = 3",
                                                    'reject'   => " AND x.apv_status = 6"
                                                ];

                                                // status filter
                                                if ($tab == '' || $tab == 'all') {

                                                    $statusResult = mysqli_query($con, "SELECT DISTINCT apv_status FROM fin_customer_blocking");
                                                    $statusList = [];

                                                    while ($row = mysqli_fetch_object($statusResult)) {
                                                        $statusList[] = $row->apv_status;
                                                    }

                                                    if (!empty($statusList)) {
                                                        $inClause = implode(',', $statusList);
                                                        $query .= " AND x.apv_status IN ($inClause)";
                                                    }
                                                } elseif (isset($queries[$tab])) {
                                                    $query .= $queries[$tab];
                                                }

                                                ?>
                                            </tbody>
                                        </table>
                                        <div id="rows_count"></div>
                                    </div>
                                </div>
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
    const Type_Value = "<?= $type_value ?>";
    const Type_Text = "<?= $type_text ?>";
    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
            const key = 'all_customer_blocking_' + tab + '_' + id;
            const storedVal = sessionStorage.getItem(key);
            if (storedVal) {
                if ($(this).hasClass('select2')) {
                    $(this).val(storedVal).trigger('change');
                } else {
                    $(this).val(storedVal);
                }
            }
        });
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        var page_current = 'all_customer_blocking_' + tab;
        var currentPage = sessionStorage.getItem(page_current) || 0;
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
            const key = 'all_customer_blocking_' + tab + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });
</script>
<script>
    // Global Query 
    var globalQuery = '';
    var pageName = 'All_Customer_Blocking';

    function load_data(current, start) {
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        var page_current = 'all_customer_blocking_' + tab;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val();
        var query = "<?php echo $query; ?>";

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#requestNo').val();
        var type = $('#type').val();
        var comp_name = $('#comp_name').val();
        var pm_cont = $('#primary_cont').val();
        var workph = $('#workph').val();
        var gst_treat = $('#gst_treat').val();
        var gstin = $('#gstin').val();
        var pan_tan = $('#pan_tan').val();
        var created_by = $('#created_by').val();
        var search = $('#search').val().trim();

        if (from_date !== '' && to_date !== '') {
            query += " AND DATE(x.`created_on`) BETWEEN '" + from_date + "' AND '" + to_date + "'";
        }
        if (req_no !== '') {
            query += " AND x.`req_no` = '" + req_no + "'";
        }
        if (type !== '') {
            query += " AND x.`type` = '" + type + "'";
        }
        if (comp_name !== '') {
            query += " AND f.`companynm` = '" + comp_name + "'";
        }
        if (pm_cont !== '') {
            query += " AND f.`prmcontnm` = '" + pm_cont + "'";
        }
        if (workph !== '') {
            query += " AND f.`workph` = '" + workph + "'";
        }
        if (gst_treat !== '') {
            query += " AND f.`gsttreat` = '" + gst_treat + "'";
        }
        if (gstin !== '') {
            query += " AND f.`gstin` = '" + gstin + "'";
        }
        if (created_by !== '') {
            query += " AND  x.`created_by` = '" + created_by + "'";
        }
        if (pan_tan !== '') {
            query += " AND (f.`pan` = '" + pan_tan + "' OR f.`pan` = '" + pan_tan + "')";
        }
        if (search !== '') {
            query += " AND (" +
                "x.`req_no` LIKE '%" + search + "%' OR " +
                "g.`subtypenm` LIKE '%" + search + "%' OR " +
                "f.`companynm` LIKE '%" + search + "%' OR " +
                "f.`prmcontnm` LIKE '%" + search + "%' OR " +
                "f.`workph` LIKE '%" + search + "%' OR " +
                "f.`gsttreat` LIKE '%" + search + "%' OR " +
                "f.`gstin` LIKE '%" + search + "%' OR " +
                "f.`pan` LIKE '%" + search + "%' OR " + "f.`tan` LIKE '%" + search + "%' OR " + "m.`fullname` LIKE '%" + search + "%' OR " +
                "DATE_FORMAT(x.`created_on`, '%d-%m-%Y %H:%i:%s') LIKE '%" + search + "%' OR " +
                "DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" + search + "%'" +
                ")";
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
            sortby = " ORDER BY x.`id` DESC";
        }

        if (field) {
            switch (field) {
                case 'type':
                    query += " ORDER BY g.`subtypenm` ";
                    break;
                case 'cmpny_name':
                    query += " ORDER BY f.`companynm` ";
                    break;
                case 'pm_cont':
                    query += " ORDER BY f.`prmcontnm` ";
                    break;
                case 'wrkphone':
                    query += " ORDER BY f.`workph` ";
                    break;
                case 'gsttrmnt':
                    query += " ORDER BY f.`gsttreat` ";
                    break;
                case 'gstinn':
                    query += " ORDER BY f.`gstin` ";
                    break;
                case 'fullname':
                    query += " ORDER BY m.`fullname` ";
                    break;
                case 'crtd_on':
                    query += " ORDER BY x.`created_on` ";
                    break;
                default:
                    query += " ORDER BY x.`id` ";
                    break;
            }
        }

        query += sortby;
        globalQuery = query;
        // alert(query)
        // console.log(query)
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/Manage_Customer_Blocking/get_customer_blocking.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start,
                type: Type_Value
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
                applyColumnVisibility();
            }
        })
    }

    const excel_url = "<?php echo SITE_URL; ?>/basic/master_fin/Manage_Customer_Blocking/customer_blocking_excel.php";
    const excel_name = 'all_customer_' + Type_Text.toLowerCase() + '_excel_' + Date.now() + '.csv';
    const allExcel_name = 'all_customer_' + Type_Text.toLowerCase() + '_allexcel_' + Date.now() + '.csv';
    const pdf_url = "<?php echo SITE_URL; ?>/basic/master_fin/Manage_Customer_Blocking/customer_blocking_pdf.php";
    const tab = '';
</script>
<script src="<?php echo SITE_URL; ?>/basic/master_fin/Manage_Customer_Blocking/Common_JS/filter.js"></script>