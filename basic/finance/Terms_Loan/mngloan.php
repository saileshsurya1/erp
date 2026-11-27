<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>My Loan Details : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<?php
$uid = mysqli_real_escape_string($con, $sessionid);
$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN approvalstatus = '1' THEN id END) AS approve_rows,
        COUNT(CASE WHEN approvalstatus = '4' THEN id END) AS hold_rows,
        COUNT(CASE WHEN approvalstatus = '3' THEN id END) AS recheck_rows,
        COUNT(CASE WHEN approvalstatus IN ('0','2') THEN id END) AS pending_rows,
        COUNT(CASE WHEN approvalstatus = '6' THEN id END) AS reject_rows
    FROM fin_loan_master WHERE userid = '$uid'");
$status_list_result = mysqli_fetch_object($status_list_query);

// for destroy sessions
if (!empty($_POST['reset'])) {
    unset($_SESSION['pg_terms_loan']);
    exit;
}

$tab = $_GET['tab'] ?? 'all';
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-12 col-xs-12 pull-left px-2">
                            <input type="hidden" name="pg_type" id="pg_type" value="<?= htmlspecialchars($tab); ?>">
                            <ul class="nav nav-tabs">
                                <li class="<?php if ($tab == 'all' || $tab == '') echo 'active'; ?>">
                                    <a href="mngloan.php?tab=all">All <span
                                            class="badge"><?= $status_list_result->all_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'pending') ? 'active' : '' ?>">
                                    <a href="mngloan.php?tab=pending">Pending <span
                                            class="badge"><?= $status_list_result->pending_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'approved') ? 'active' : '' ?>">
                                    <a href="mngloan.php?tab=approved">Approved <span
                                            class="badge"><?= $status_list_result->approve_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'hold') ? 'active' : '' ?>">
                                    <a href="mngloan.php?tab=hold">Hold <span
                                            class="badge"><?= $status_list_result->hold_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'recheck') ? 'active' : '' ?>">
                                    <a href="mngloan.php?tab=recheck">Recheck <span
                                            class="badge"><?= $status_list_result->recheck_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'reject') ? 'active' : '' ?>">
                                    <a href="mngloan.php?tab=reject">Reject <span
                                            class="badge"><?= $status_list_result->reject_rows; ?></span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">My Loan Details Lists</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Loan Details Management</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-5 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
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
                                <a href="addloan.php" class="btn btn-primary btn-xs fw-bolder"><i class="fa fa-plus"></i> Add Loan</a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-2">
                        <div class="tab-content p-0">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading p-1">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="" onsubmit="return false;">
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
                                                            id="to_date" title="To Date"
                                                            onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="reffno" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Ref No</option>
                                                            <?php
                                                            $ref_query = mysqli_query($con, "SELECT DISTINCT reffno FROM fin_loan_master WHERE reffno IS NOT NULL AND TRIM(reffno)!='' ORDER BY reffno DESC");
                                                            while ($row = mysqli_fetch_object($ref_query)) {
                                                                echo "<option value='" . htmlspecialchars($row->reffno, ENT_QUOTES) . "'>" . htmlspecialchars($row->reffno) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="orgid" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Organization</option>
                                                            <?php
                                                            $org_query = mysqli_query($con, "SELECT DISTINCT po.id, po.organisation FROM fin_loan_master flm INNER JOIN prj_organisation po ON po.id = flm.orgid ORDER BY po.organisation ASC");
                                                            while ($row = mysqli_fetch_object($org_query)) {
                                                                echo "<option value='" . (int) $row->id . "'>" . htmlspecialchars($row->organisation) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="prj_id" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Project</option>
                                                            <?php
                                                            $prj_query = mysqli_query($con, "SELECT DISTINCT flm.prj_id, p.pname FROM fin_loan_master flm LEFT JOIN prj_project p ON p.id = flm.prj_id WHERE flm.prj_id IS NOT NULL AND flm.prj_id != '' ORDER BY p.pname ASC");
                                                            while ($row = mysqli_fetch_object($prj_query)) {
                                                                $label = !empty($row->pname) ? $row->pname : $row->prj_id;
                                                                echo "<option value='" . htmlspecialchars($row->prj_id, ENT_QUOTES) . "'>" . htmlspecialchars($label) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="subprj_id" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Sub Project</option>
                                                            <?php
                                                            $sprj_query = mysqli_query($con, "SELECT DISTINCT flm.subprj_id, sp.spname FROM fin_loan_master flm LEFT JOIN prj_subproject sp ON sp.id = flm.subprj_id WHERE flm.subprj_id IS NOT NULL AND flm.subprj_id != '' ORDER BY sp.spname ASC");
                                                            while ($row = mysqli_fetch_object($sprj_query)) {
                                                                $label = !empty($row->spname) ? $row->spname : $row->subprj_id;
                                                                echo "<option value='" . htmlspecialchars($row->subprj_id, ENT_QUOTES) . "'>" . htmlspecialchars($label) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="loan_category" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">All Category</option>
                                                            <?php
                                                            $cat_query = mysqli_query($con, "SELECT DISTINCT loan_category FROM fin_loan_master WHERE loan_category IS NOT NULL AND TRIM(loan_category)!='' ORDER BY loan_category ASC");
                                                            while ($row = mysqli_fetch_object($cat_query)) {
                                                                echo "<option value='" . htmlspecialchars($row->loan_category, ENT_QUOTES) . "'>" . htmlspecialchars($row->loan_category) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="loan_type" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Loan Type</option>
                                                            <?php
                                                            $type_query = mysqli_query($con, "SELECT DISTINCT loan_type FROM fin_loan_master WHERE loan_type IS NOT NULL AND TRIM(loan_type)!='' ORDER BY loan_type ASC");
                                                            while ($row = mysqli_fetch_object($type_query)) {
                                                                echo "<option value='" . htmlspecialchars($row->loan_type, ENT_QUOTES) . "'>" . htmlspecialchars($row->loan_type) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="inst_type" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">All Institution</option>
                                                            <?php
                                                            $inst_query = mysqli_query($con, "SELECT DISTINCT inst_type FROM fin_loan_master WHERE inst_type IS NOT NULL AND TRIM(inst_type)!='' ORDER BY inst_type ASC");
                                                            while ($row = mysqli_fetch_object($inst_query)) {
                                                                echo "<option value='" . htmlspecialchars($row->inst_type, ENT_QUOTES) . "'>" . htmlspecialchars($row->inst_type) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="bankname" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Bank</option>
                                                            <?php
                                                            $bank_query = mysqli_query($con, "SELECT DISTINCT bn.id, bn.bankname FROM fin_loan_master flm INNER JOIN fin_bankname bn ON bn.id = flm.bankname WHERE bn.bankname IS NOT NULL AND TRIM(bn.bankname)!='' ORDER BY bn.bankname ASC");
                                                            while ($row = mysqli_fetch_object($bank_query)) {
                                                                echo "<option value='" . (int) $row->id . "'>" . htmlspecialchars($row->bankname) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="nbfcname" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select NBFC</option>
                                                            <?php
                                                            $nbfc_query = mysqli_query($con, "SELECT DISTINCT nf.id, nf.nbfcname FROM fin_loan_master flm INNER JOIN fin_nbfc nf ON nf.id = flm.nbfcname WHERE nf.nbfcname IS NOT NULL AND TRIM(nf.nbfcname)!='' ORDER BY nf.nbfcname ASC");
                                                            while ($row = mysqli_fetch_object($nbfc_query)) {
                                                                echo "<option value='" . (int) $row->id . "'>" . htmlspecialchars($row->nbfcname) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="amount" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Amount</option>
                                                            <?php
                                                            $amt_query = mysqli_query($con, "SELECT DISTINCT rcvamnt FROM fin_loan_master WHERE rcvamnt IS NOT NULL AND rcvamnt > 0 ORDER BY rcvamnt ASC");
                                                            while ($row = mysqli_fetch_object($amt_query)) {
                                                                echo "<option value='" . htmlspecialchars($row->rcvamnt, ENT_QUOTES) . "'>" . number_format((float) $row->rcvamnt, 2) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" id="search"
                                                            placeholder="Search Ref No, Organization, Account No..."
                                                            class="form-control fields" onkeyup="debounceLoad()">
                                                        <span class="input-group-btn">
                                                            <a class="btn btn-primary" onclick="load_data('', 0)"><i
                                                                    class="fa-solid fa-magnifying-glass"></i>
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-3">
                                                    <div class="form-group mb-1">
                                                        <select class="form-control fields" id="maxRows" name="maxRows"
                                                            onchange="load_data('', 0)">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-3">
                                                    <div class="pull-right">
                                                        <a class="btn btn-bitbucket mr-2 pull-left" id="reset"
                                                            title="Reset Filters"><i
                                                                class="fa-duotone fa-arrows-rotate"></i></a>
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
                                        <table class="table table-bordered w-100" id="listing_tableID1">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="sorting" id="sl_no">SN</th>
                                                    <th class="text-center sorting" id="reffno_1">Ref No</th>
                                                    <th class="text-center sorting" id="orgname_1">Organization</th>
                                                    <th class="text-center sorting" id="prj_id_1">Project</th>
                                                    <th class="text-center sorting" id="subprj_id_1">Sub Project</th>
                                                    <th class="text-center sorting" id="loan_category_1">Category</th>
                                                    <th class="text-center sorting" id="loan_type_1">Loan Type</th>
                                                    <th class="text-center sorting" id="inst_type_1">Institution</th>
                                                    <th class="text-center sorting" id="account_no_1">Account No</th>
                                                    <th class="text-center sorting" id="rcvamnt_1">Received Amount</th>
                                                    <th class="text-center sorting" id="sancdate_1">Sanction Date</th>
                                                    <th class="text-center sorting" id="stus">Status</th>
                                                    <th class="text-center sorting" id="stus_dtls">Status Details</th>
                                                    <th class="text-center sorting" id="stg_mrk">Status Remark</th>
                                                    <th class="text-center sorting" id="oprtns">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // ===== BASE QUERY =====
                                                $query = "SELECT flm.id, flm.reffno, po.organisation AS orgname, flm.orgid, flm.prj_id, flm.subprj_id, flm.loan_category, flm.loan_type, flm.inst_type, bn.bankname AS bank_name, nf.nbfcname AS nbfc_name, flm.bankname, flm.nbfcname, flm.loan_accntno, flm.rcvamnt, flm.sancdate, flm.approvalstatus, flm.stage_no, flm.userid FROM fin_loan_master flm LEFT JOIN prj_organisation po ON po.id = flm.orgid LEFT JOIN fin_bankname bn ON bn.id = flm.bankname LEFT JOIN fin_nbfc nf ON nf.id = flm.nbfcname";
                                                $queries = [
                                                    'all'      => " AND flm.userid = '$sessionid'",
                                                    ''         => " AND flm.userid = '$sessionid'",
                                                    'pending'  => " AND flm.approvalstatus IN ('0','2') AND flm.userid = '$sessionid'",
                                                    'approved' => " AND flm.approvalstatus = '1' AND flm.userid = '$sessionid'",
                                                    'hold'     => " AND flm.approvalstatus = '4' AND flm.userid = '$sessionid'",
                                                    'recheck'  => " AND flm.approvalstatus = '3' AND flm.userid = '$sessionid'",
                                                    'reject'   => " AND flm.approvalstatus = '6' AND flm.userid = '$sessionid'"
                                                ];
                                                if (!isset($queries[$tab])) {
                                                    $tab = 'all';
                                                }
                                                $query .= " WHERE 1=1 " . $queries[$tab];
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
<?php require_once('../../new_footer.php'); ?>
<script>
    var globalQuery = '';
    var page_name = '';
    var xhrLoan = null;
    var searchTimer = null;

    // ======================================
    // COLUMN FILTER (hide / unhide)
    // ======================================
    let th = $('#listing_tableID1 th').map(function() {
        return $(this).text();
    }).get();
    $('.table_column_filter .toggles').append(
        $.map(th, function(ele) {
            return `<label>
                        <input type="checkbox" value="${ele}">
                        <span>${ele}</span>
                    </label>`;
        }).join('')
    );

    function saveVisibleColumns() {
        let visible = $('.table_column_filter .toggles :checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        sessionStorage.setItem('visibleLoanColumns', JSON.stringify(visible));
    }

    function applyColumnVisibility() {
        let savedColumns = JSON.parse(sessionStorage.getItem('visibleLoanColumns') || 'null');
        if (!savedColumns) return;
        savedColumns = savedColumns.filter(col => col !== "all");

        let th = $('#listing_tableID1 th').map(function() {
            return $(this).text().trim();
        }).get();

        th.forEach(function(columnName, index) {
            let isVisible = savedColumns.includes(columnName);
            $('#listing_tableID1 td:nth-child(' + (index + 1) + '), #listing_tableID1 th:nth-child(' + (index + 1) + ')')
                .toggle(isVisible);
            $('.table_column_filter .toggles :checkbox[value="' + columnName + '"]').prop('checked', isVisible);
        });
        $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', savedColumns.length === th.length);
    }

    $('.table_column_filter .toggles :checkbox').prop('checked', true);
    let $form = $('.table_column_filter .toggles :checkbox');

    function toggleColumn(event) {
        let value = event.target.value;
        let status = event.target.checked;
        if (value == 'all') {
            $('.table_column_filter .toggles :checkbox').prop('checked', status);
            $('#listing_tableID1 td, #listing_tableID1 th').toggle(status);
        } else {
            $('#listing_tableID1 td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID1 th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle(status);
            let total = $('.table_column_filter .toggles :checkbox[value!="all"]').length;
            let checked = $('.table_column_filter .toggles :checkbox[value!="all"]:checked').length;
            $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', total === checked);
        }
        saveVisibleColumns();
    }
    $form.on('change', toggleColumn);
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    $(document).on("click", function(event) {
        var trigger = $(".table_filtericon");
        var panel = $(".table_column_filter");
        if (!trigger.is(event.target) && trigger.has(event.target).length === 0 &&
            !panel.is(event.target) && panel.has(event.target).length === 0) {
            panel.removeClass("open");
        }
    });
    applyColumnVisibility();
    // End

    // ======================================
    // PAGE READY
    // ======================================
    $(document).ready(function() {
        const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';

        // Restore saved filters (before select2 is initialised)
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const key = 'my_terms_loan_' + tab + '_' + id;
            const storedVal = sessionStorage.getItem(key);
            if (storedVal) {
                $(this).val(storedVal);
            }
        });

        $('.select2').select2({
            matcher: customMatcher
        });

        if ($('#from_date').val()) {
            $('#to_date').attr('min', $('#from_date').val());
        }
        if ($('#to_date').val()) {
            $('#from_date').attr('max', $('#to_date').val());
        }
        $('#from_date').on('change', function() {
            $('#to_date').attr('min', $(this).val());
        });
        $('#to_date').on('change', function() {
            $('#from_date').attr('max', $(this).val());
        });

        $(".fields").on('change keyup', function() {
            const id = $(this).attr('id');
            const val = $(this).val();
            const key = 'my_terms_loan_' + tab + '_' + id;
            if (val !== '' && val !== null) {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });

        var page_current = 'my_terms_loan_' + tab;
        var currentPage = sessionStorage.getItem(page_current) || 1;
        load_data(currentPage, 0);
    });

    function customMatcher(params, data) {
        if (!params.term || $.trim(params.term) === '') {
            return data;
        }
        if (!data.text) {
            return null;
        }
        let searchTerm = $.trim(params.term).toLowerCase();
        let optionText = data.text.toLowerCase();
        if (optionText.indexOf(searchTerm) > -1) {
            return data;
        }
        return null;
    }

    // Search box (waits 300 ms after typing stops)
    function debounceLoad() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            load_data('', 0);
        }, 300);
    }

    // escape quotes / backslash before a value goes into the SQL text
    function escapeSql(value) {
        return String(value).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
    }

    // ======================================
    // AJAX DATA LOADING
    // ======================================
    function load_data(current, start) {
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        current = parseInt(current) || 1;
        start = start || 0;
        var page_current = 'my_terms_loan_' + tab;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val() || 10;
        var pageName = "All_Terms_Loan";
        page_name = pageName;
        var query = <?= json_encode($query); ?>;

        var from_date = $('#from_date').val() || '';
        var to_date = $('#to_date').val() || '';
        var reffno = $('#reffno').val() || '';
        var orgid = $('#orgid').val() || '';
        var prj_id = $('#prj_id').val() || '';
        var subprj_id = $('#subprj_id').val() || '';
        var loan_category = $('#loan_category').val() || '';
        var loan_type = $('#loan_type').val() || '';
        var inst_type = $('#inst_type').val() || '';
        var bankname = $('#bankname').val() || '';
        var nbfcname = $('#nbfcname').val() || '';
        var amount = $('#amount').val() || '';
        var allsearch = ($('#search').val() || '').trim();

        // Date filters (from / to work separately too)
        if (from_date !== '') {
            query += " AND DATE(flm.`sancdate`) >= '" + escapeSql(from_date) + "'";
        }
        if (to_date !== '') {
            query += " AND DATE(flm.`sancdate`) <= '" + escapeSql(to_date) + "'";
        }

        // Single value filters
        const singleSearch = {
            reffno,
            orgid,
            prj_id,
            subprj_id,
            loan_category,
            loan_type,
            inst_type,
            bankname,
            nbfcname,
            amount
        };
        const columnMap = {
            reffno: 'flm.`reffno`',
            orgid: 'flm.`orgid`',
            prj_id: 'flm.`prj_id`',
            subprj_id: 'flm.`subprj_id`',
            loan_category: 'flm.`loan_category`',
            loan_type: 'flm.`loan_type`',
            inst_type: 'flm.`inst_type`',
            bankname: 'flm.`bankname`',
            nbfcname: 'flm.`nbfcname`',
            amount: 'flm.`rcvamnt`'
        };
        for (let key in singleSearch) {
            if (!singleSearch[key]) continue;
            query += " AND " + columnMap[key] + " = '" + escapeSql(singleSearch[key]) + "'";
        }

        // Search box (all columns, kept inside brackets)
        if (allsearch !== '') {
            var s = escapeSql(allsearch);
            query += " AND (" +
                "flm.`reffno` LIKE '%" + s + "%' OR " +
                "po.`organisation` LIKE '%" + s + "%' OR " +
                "flm.`loan_category` LIKE '%" + s + "%' OR " +
                "flm.`loan_type` LIKE '%" + s + "%' OR " +
                "flm.`inst_type` LIKE '%" + s + "%' OR " +
                "bn.`bankname` LIKE '%" + s + "%' OR " +
                "nf.`nbfcname` LIKE '%" + s + "%' OR " +
                "flm.`loan_accntno` LIKE '%" + s + "%'" +
                ")";
        }

        // Sorting
        var ascsortfield, descsortfield, sortby = '',
            field = '';
        ascsortfield = $("#listing_tableID1 th.asc").attr('id');
        descsortfield = $("#listing_tableID1 th.desc").attr('id');
        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        }

        const sortMap = {
            sl_no: 'flm.`id`',
            reffno_1: 'flm.`reffno`',
            orgname_1: 'po.`organisation`',
            prj_id_1: 'flm.`prj_id`',
            subprj_id_1: 'flm.`subprj_id`',
            loan_category_1: 'flm.`loan_category`',
            loan_type_1: 'flm.`loan_type`',
            inst_type_1: 'flm.`inst_type`',
            account_no_1: 'flm.`loan_accntno`',
            rcvamnt_1: 'flm.`rcvamnt`',
            sancdate_1: 'flm.`sancdate`',
            stus: 'flm.`status`',
            stus_dtls: 'flm.`id`',
            stg_mrk: 'flm.`id`',
            oprtns: 'flm.`id`'
        };

        // only ONE ORDER BY is ever added
        if (field && sortMap[field]) {
            query += " ORDER BY " + sortMap[field] + sortby + ", flm.`id` DESC";
        } else {
            query += " ORDER BY flm.`id` DESC";
        }

        globalQuery = query;
        // alert(query)

        if (xhrLoan && xhrLoan.readyState !== 4) {
            xhrLoan.abort();
        }

        xhrLoan = $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/Terms_Loan/get_loan_data.php",
            method: "POST",
            dataType: "json",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start
            },
            beforeSend: function() {
                $('#listing_tableID1 tbody').html(
                    '<tr><td colspan="15" class="text-center">Loading...</td></tr>'
                );
            },
            success: function(obj) {
                if (obj.status == 'session_expired') {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }
                $('#listing_tableID1 tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                applyColumnVisibility();
            },
            error: function(xhr, status, error) {
                if (status === 'abort') return;
                console.log("AJAX Error:", error);
                console.log("Response:", xhr.responseText);
                $('#listing_tableID1 tbody').html(
                    '<tr><td colspan="15" class="text-center text-danger">Failed to load data.</td></tr>'
                );
            }
        });
    }

    // ======================================
    // PAGINATION
    // ======================================
    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current, 0);
    }

    // ======================================
    // COLUMN SORTING
    // ======================================
    $('#listing_tableID1 th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID1 th').removeClass('desc');
            $('#listing_tableID1 th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#listing_tableID1 th').removeClass('desc');
            $('#listing_tableID1 th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data('', 0);
    });

    // ======================================
    // EXPORT (3 separate files)
    // ======================================
    function exportLoan(file, newTab) {
        // visible columns = checked boxes in hide/unhide menu (Action column is never exported)
        var visibleCols = $('.table_column_filter .toggles :checkbox[value!="all"]:checked').map(function() {
            return $.trim($(this).val());
        }).get();

        var data = {
            tab: '<?= ($tab == '') ? 'all' : $tab; ?>',
            columns: JSON.stringify(visibleCols),
            from_date: $('#from_date').val() || '',
            to_date: $('#to_date').val() || '',
            reffno: $('#reffno').val() || '',
            orgid: $('#orgid').val() || '',
            prj_id: $('#prj_id').val() || '',
            subprj_id: $('#subprj_id').val() || '',
            loan_category: $('#loan_category').val() || '',
            loan_type: $('#loan_type').val() || '',
            inst_type: $('#inst_type').val() || '',
            bankname: $('#bankname').val() || '',
            nbfcname: $('#nbfcname').val() || '',
            amount: $('#amount').val() || '',
            search: ($('#search').val() || '').trim()
        };

        var $f = $('<form>', {
            method: 'POST',
            action: '<?php echo SITE_URL; ?>/basic/finance/Terms_Loan/' + file,
            target: newTab ? '_blank' : '_self'
        });
        $.each(data, function(name, value) {
            $('<input>', {
                type: 'hidden',
                name: name
            }).val(value).appendTo($f);
        });
        $f.appendTo('body').submit().remove();
    }

    // Download Excel     -> export_loan_excel.php    (tab + filters + visible columns)
    function downloadexcel() {
        exportLoan('export_loan_excel.php', false);
    }
    // Download All Excel -> export_loan_allexcel.php (all loans, all columns + approver trail)
    function downloadexcel_all() {
        exportLoan('export_loan_allexcel.php', false);
    }
    // Download PDF       -> export_loan_pdf.php      (tab + filters + visible columns)
    function downloadpdf() {
        exportLoan('export_loan_pdf.php', true);
    }

    // ======================================
    // RESET
    // ======================================
    $("#reset").click(function() {
        sessionStorage.clear();
        $.post(window.location.href, {
            reset: 1
        }, function() {
            const baseUrl = window.location.origin + window.location.pathname + '?tab=<?= ($tab == '') ? 'all' : $tab; ?>';
            window.location.href = baseUrl;
        });
    });
</script>