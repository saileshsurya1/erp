<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>All Ledger Linking: Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<?php
$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN status = 1 THEN id END) AS approve_rows,
        COUNT(CASE WHEN status = 4 THEN id END) AS hold_rows,
        COUNT(CASE WHEN status = 3 THEN id END) AS recheck_rows,
        COUNT(CASE WHEN status in(0,2) THEN id END) AS pending_rows,
        COUNT(CASE WHEN status = 6 THEN id END) AS reject_rows
    FROM fin_ledger_linking");

$status_list_result = mysqli_fetch_object($status_list_query);

// for destroy sessions
if (!empty($_POST['reset'])) {
    unset($_SESSION['pg_my_ledger_linking']);
    exit;
}
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-6 pull-left px-2">
                            <input type="hidden" name="pg_type" id="pg_type"
                                value="<?php echo $_GET['tab'];
                                        $tab = $_GET['tab']; ?>">
                            <ul class="nav nav-tabs">
                                <li class="<?php if ($tab == 'all' || $tab == '') echo 'active'; ?>">
                                    <a href="ledger_linking_report.php?tab=all">All <span
                                            class="badge"><?= $status_list_result->all_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'pending') ? 'active' : '' ?>">
                                    <a href="ledger_linking_report.php?tab=pending">Pending <span
                                            class="badge"><?= $status_list_result->pending_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'approved') ? 'active' : '' ?>">
                                    <a href="ledger_linking_report.php?tab=approved">Approved <span
                                            class="badge"><?= $status_list_result->approve_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'hold') ? 'active' : '' ?>">
                                    <a href="ledger_linking_report.php?tab=hold">Hold <span
                                            class="badge"><?= $status_list_result->hold_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'recheck') ? 'active' : '' ?>">
                                    <a href="ledger_linking_report.php?tab=recheck">Recheck <span
                                            class="badge"><?= $status_list_result->recheck_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'reject') ? 'active' : '' ?>">
                                    <a href="ledger_linking_report.php?tab=reject">Reject <span
                                            class="badge"><?= $status_list_result->reject_rows; ?></span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-2 col-md-3 col-sm-6 col-xs-2">
                            <h4 class="fw-bolder m-0 pt-1 text-center">All Ledger Linking</h4>
                            <marquee>
                                <p class="mb-0 text-danger">All Ledger Linking </p>
                            </marquee>
                        </div>
                        <div class=" col-lg-5 col-md-4 col-sm-6 col-xs-4 panel-title pull-right p-0">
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
                                                <div class="col-lg-1 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="from_date" class="form-control fields"
                                                            id="from_date" title="From Date"
                                                            onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="to_date" class="form-control fields"
                                                            id="to_date" title="To Date" onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="requestNo" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Request No</option>
                                                            <?php
                                                            $reqno_query = mysqli_query($con, "SELECT req_no FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->req_no . "'>" . $row->req_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="comp_name" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Company Name</option>
                                                            <?php
                                                            $compnm_query = mysqli_query($con, "SELECT distinct(comp_name) FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($compnm_query)) {
                                                                echo "<option value='" . $row->comp_name . "'>" . $row->comp_name . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="pan_tan" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select PAN / TAN</option>
                                                            <option value="0">PAN</option>
                                                            <option value="1">TAN</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="pan_tan_no" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select PAN / TAN No.</option>
                                                            <?php
                                                            $pantan_query = mysqli_query($con, "SELECT pan_tan_no FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($pantan_query)) {
                                                                echo "<option value='" . $row->pan_tan_no . "'>" . $row->pan_tan_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="gst_treat" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select GST Treatment</option>
                                                            <option value="Registered Business - Regular">Registered Business - Regular</option>
                                                            <option value="Registered Business - Composition">Registered Business - Composition</option>
                                                            <option value="Unregistered Business">Unregistered Business</option>
                                                            <option value="Consumer">Consumer</option>
                                                            <option value="Overseas">Overseas</option>
                                                            <option value="Special Economic Zone">Special Economic Zone</option>
                                                            <option value="Deemed Export">Deemed Export</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="gst_no" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select GST No.</option>
                                                            <?php
                                                            $gstno_query = mysqli_query($con, "SELECT distinct(gst_no) FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($gstno_query)) {
                                                                echo "<option value='" . $row->gst_no . "'>" . $row->gst_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="biz_place" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Place of Business</option>
                                                            <?php
                                                            $plcbuis_query = mysqli_query($con, "SELECT distinct(biz_place) FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($plcbuis_query)) {
                                                                echo "<option value='" . $row->biz_place . "'>" . $row->biz_place . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="cont_person" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Contact Person</option>
                                                            <?php
                                                            $contpers_query = mysqli_query($con, "SELECT distinct(cont_person) FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($contpers_query)) {
                                                                echo "<option value='" . $row->cont_person . "'>" . $row->cont_person . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="conn_no" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Contact Number</option>
                                                            <?php
                                                            $contno_query = mysqli_query($con, "SELECT distinct(conn_no) as nm FROM `fin_ledger_linking` UNION SELECT distinct(cont_no) as nm FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($contno_query)) {
                                                                echo "<option value='" . $row->nm . "'>" . $row->nm . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="desig" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Designation</option>
                                                            <?php
                                                            $desig_query = mysqli_query($con, "SELECT distinct(desig) FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($desig_query)) {
                                                                echo "<option value='" . $row->desig . "'>" . $row->desig . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="owner_type" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Owner Type</option>
                                                            <option value="Owner">Owner</option>
                                                            <option value="Director">Director</option>
                                                            <option value="CEO">CEO</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="from_where" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select From Where</option>
                                                            <?php
                                                            $desig_query = mysqli_query($con, "SELECT DISTINCT x.from_where , CASE WHEN x.from_where = 0 THEN 'Ledger Linking' ELSE s.subtypenm END as from_where_nm FROM fin_ledger_linking x LEFT JOIN fin_grouping_subtype s ON s.id = x.from_where");
                                                            while ($row = mysqli_fetch_object($desig_query)) {
                                                                echo "<option value='" . $row->from_where . "'>" . $row->from_where_nm . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="created_by" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Created By</option>
                                                            <?php
                                                            $createdby_query = mysqli_query($con, "SELECT DISTINCT created_by FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($createdby_query)) {
                                                                echo "<option value='" . $row->created_by . "'>" . getAllemployeedetails($con, $row->created_by) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select class="form-control select2 fields" id="status"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Status</option>
                                                            <option value="0">Pending</option>
                                                            <option value="1">Approved</option>
                                                            <option value="4">Hold</option>
                                                            <option value="3">Recheck</option>
                                                            <option value="6">Reject</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" id="search" placeholder="Search.." class="form-control fields" onkeyup="load_data()">
                                                        <span class="input-group-btn">
                                                            <a class="btn btn-primary"><i
                                                                    class="fa-solid fa-magnifying-glass"></i>
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <a class="btn btn-primary square-btn"></a>
                                                        <label>Original PAN/TAN</label><br>

                                                        <a class="btn btn-danger square-btn"></a>
                                                        <label>Duplicate PAN/TAN</label>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-3">
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control fields" id="maxRows" name="maxRows" onchange="load_data()">
                                                            <option value="10" <?= ($_SESSION['pg_all_ledger_linking'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_all_ledger_linking'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_all_ledger_linking'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_all_ledger_linking'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_all_ledger_linking'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_all_ledger_linking'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-4">
                                                    <div class="pull-right">
                                                        <a class="btn btn-bitbucket mr-2 pull-left" id="reset"><i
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
                                        <table class="table table-striped table-bordered table-hover w-100"
                                            id="listing_tableID1">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="sorting" id="sl_no">Sl No</th>
                                                    <th class="text-center sorting" id="req_no">Request No</th>
                                                    <th class="text-center sorting" id="comp_name_1">Company Name</th>
                                                    <th class="text-center sorting" id="pan_tan_1">PAN / TAN</th>
                                                    <th class="text-center sorting" id="pan_tan_no_1">PAN / TAN No</th>
                                                    <th class="text-center sorting" id="gst_treat_1">GST Treatment</th>
                                                    <th class="text-center sorting" id="gst_no_1">GST No</th>
                                                    <th class="text-center sorting" id="biz_place_1">Place of Business</th>
                                                    <th class="text-center sorting" id="cont_person_1">Contact Person</th>
                                                    <th class="text-center sorting" id="conn_no_1">Contact Number</th>
                                                    <th class="text-center sorting" id="desig_1">Designation</th>
                                                    <th class="text-center sorting" id="owner_type_1">Owner / Director / CEO</th>
                                                    <th class="text-center sorting" id="cont_no_1">Contact Number</th>
                                                    <th class="text-center sorting" id="frm_whr">From Where</th>
                                                    <th class="text-center sorting" id="crt_by">Created By</th>
                                                    <th class="text-center sorting" id="crt_on">Created On</th>
                                                    <th class="text-center sorting" id="stus">Status</th>
                                                    <th class="text-center sorting" id="stus_dtls">Status Details</th>
                                                    <!-- 22/09/2026 santosh -->
                                                    <?php 
                                                        $histrytable = "fin_ledger_linking_history";
                                                        $history_stage = "stage";
                                                        echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                                    ?>
                                                    <!-- 22/09/2026 santosh -->
                                                    <th class="text-center sorting" id="stg_mrk">Stage Remark</th>
                                                    <th class="text-center sorting" id="oprtns">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT x.*, m.fullname as created_by_name , CASE WHEN x.from_where = 0 THEN 'Ledger Linking' ELSE s.subtypenm END as from_where FROM fin_ledger_linking x LEFT JOIN mstr_emp m ON m.id = x.created_by LEFT JOIN fin_grouping_subtype s ON s.id = x.from_where";
                                                $queries = [
                                                    'pending'  => " WHERE x.status IN (0,2)",
                                                    'approved' => " WHERE x.status = '1'",
                                                    'hold'     => " WHERE x.status = '4'",
                                                    'recheck'  => " WHERE x.status = '3'",
                                                    'reject'   => " WHERE x.status = '6'"
                                                ];
                                                if (isset($queries[$tab])) {
                                                    $query .= $queries[$tab];
                                                } else {
                                                    $statusList = [0, 1, 2, 3, 4, 6]; // List of all statuses
                                                    $inClause = implode(',', $statusList);
                                                    $query .= " WHERE x.status IN ($inClause)";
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

<!-- PAN/TAN Modal -->
<div class="modal fade" id="panTanModal" tabindex="-1" role="dialog" aria-labelledby="panTanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center panel-heading" id="panTanModalLabel">PAN/TAN Details<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button></h5>
            </div>
            <div class="modal-body" id="panTanModalBody">
                Loading...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dangere" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php require_once('../../new_footer.php'); ?>

<script>
    // For Filtration Start GET ALL COLUMN NAMES
    let th = $('#listing_tableID1 th').map(function() {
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

    function saveVisibleColumns() {
        let visible = $('.table_column_filter .toggles :checkbox:checked').map(function() {
            return $(this).val();
        }).get();

        sessionStorage.setItem('visibleColumns', JSON.stringify(visible));
    }

    function applyColumnVisibility() {
        let savedColumns = JSON.parse(sessionStorage.getItem('visibleColumns') || 'null');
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
        if (savedColumns.length === th.length) {
            $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', true);
        } else {
            $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', false);
        }
    }

    // CHECK ALL CHECKBOXES WHEN PAGE LOAD
    $('.table_column_filter .toggles :checkbox').prop('checked', true);
    let $form = $('.table_column_filter .toggles :checkbox');

    function toggleColumn(event) {
        let value = event.target.value;
        let status = event.target.checked;
        // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
        if (value == 'all') {
            if (status) {
                $('#listing_tableID1 td, #listing_tableID1 th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
                $('#listing_tableID1 td, #listing_tableID1 th').hide();
                $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#listing_tableID1 td, #listing_tableID1 th').toggle(status);
        } else {
            $('#listing_tableID1 td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID1 th:nth-child(' + (th
                .indexOf(
                    value) + 1) + ')').toggle();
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
    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
            const key = 'all_ledger_linking_' + tab + '_' + id;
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
        var page_current = 'all_ledger_linking_' + tab;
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
            const key = 'all_ledger_linking_' + tab + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });

    // Global Query 
    var globalQuery = '';
    var page_name = '';

    function load_data(current, start) {
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        var page_current = 'all_ledger_linking_' + tab;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val();
        var pageName = "All_Ledger_Linking";
        page_name = pageName;
        var query = "<?php echo $query; ?>";

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#requestNo').val();
        var comp_name = $('#comp_name').val();
        var pan_tan = $('#pan_tan').val();
        var pan_tan_no = $('#pan_tan_no').val();
        var gst_treat = $('#gst_treat').val();
        var gst_no = $('#gst_no').val();
        var biz_place = $('#biz_place').val();
        var cont_person = $('#cont_person').val();
        var conn_no = $('#conn_no').val();
        var desig = $('#desig').val();
        var owner_type = $('#owner_type').val();
        var from_where = $('#from_where').val();
        var created_by = $('#created_by').val();
        var status = $('#status').val();
        var allsearch = $('#search').val().trim();

        if (from_date !== '' && to_date !== '') {
            query += " AND DATE(x.`created_on`) BETWEEN '" + from_date + "' AND '" + to_date + "'";
        }
        const singleSearch = {
            req_no,
            comp_name,
            pan_tan,
            pan_tan_no,
            gst_treat,
            gst_no,
            biz_place,
            cont_person,
            conn_no,
            desig,
            owner_type,
            from_where,
            created_by,
            status
        };
        for (let key in singleSearch) {
            if (!singleSearch[key]) continue;
            if (key === 'conn_no') {
                query += ` AND x.${key} = '${singleSearch[key]}' OR x.cont_no = '${singleSearch[key]}'`;
            } else {
                query += ` AND x.${key} = '${singleSearch[key]}'`;
            }
        }
        if (allsearch !== '') {
            const date_seacrh = dateFunction(allsearch);
            const panTanValue = identifyPanTan(allsearch);

            query += " AND (" +
                "x.`req_no` LIKE '%" + allsearch + "%' OR " +
                "x.`comp_name` LIKE '%" + allsearch + "%' OR " +
                "x.`pan_tan` LIKE '%" + panTanValue + "%' OR " +
                "x.`pan_tan_no` LIKE '%" + allsearch + "%' OR " +
                "x.`gst_treat` LIKE '%" + allsearch + "%' OR " +
                "x.`gst_no` LIKE '%" + allsearch + "%' OR " +
                "x.`biz_place` LIKE '%" + allsearch + "%' OR " +
                "x.`cont_person` LIKE '%" + allsearch + "%' OR " +
                "x.`conn_no` LIKE '%" + allsearch + "%' OR " +
                "x.`desig` LIKE '%" + allsearch + "%' OR " +
                "x.`cont_no` LIKE '%" + allsearch + "%' OR " +
                "x.`owner_type` LIKE '%" + allsearch + "%' OR " +
                "(CASE WHEN x.from_where = 0 THEN 'Ledger Linking' ELSE s.subtypenm END) LIKE '%" + allsearch + "%' OR " +
                "m.`fullname` LIKE '%" + allsearch + "%' OR " +
                "x.`created_on` LIKE '%" + date_seacrh + "%'" +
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

        if (field == 'sl_no') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'req_no') {
            query += " ORDER BY x.`req_no` ";
        }
        if (field == 'comp_name_1') {
            query += " ORDER BY x.`comp_name` ";
        }
        if (field == 'pan_tan_1') {
            query += " ORDER BY x.`pan_tan` ";
        }
        if (field == 'pan_tan_no_1') {
            query += " ORDER BY x.`pan_tan_no` ";
        }
        if (field == 'gst_treat_1') {
            query += " ORDER BY x.`gst_treat` ";
        }
        if (field == 'gst_no_1') {
            query += " ORDER BY x.`gst_no` ";
        }
        if (field == 'biz_place_1') {
            query += " ORDER BY x.`biz_place` ";
        }
        if (field == 'cont_person_1') {
            query += " ORDER BY x.`cont_person` ";
        }
        if (field == 'conn_no_1') {
            query += " ORDER BY x.`conn_no` ";
        }
        if (field == 'desig_1') {
            query += " ORDER BY x.`desig` ";
        }
        if (field == 'owner_type_1') {
            query += " ORDER BY x.`owner_type` ";
        }
        if (field == 'cont_no_1') {
            query += " ORDER BY x.`cont_no` ";
        }
        if (field == 'frm_whr') {
            query += " ORDER BY s.`subtypenm` ";
        }
        if (field == 'crt_by') {
            query += " ORDER BY m.`fullname` ";
        }
        if (field == 'crt_on') {
            query += " ORDER BY x.`created_on` ";
        }
        if (field == 'stus') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'stus_dtls') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'stg_mrk') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'oprtns') {
            query += " ORDER BY x.`id` ";
        }

        query += sortby;
        globalQuery = query;
        // alert(query)
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/Ledger_Linking/get_my_ledger_linking.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start,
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
    //For trim the select value
    $(document).ready(function() {
        $('.select2').select2({
            matcher: customMatcher
        });
    });

    function customMatcher(params, data) {
        // If no search term → show all
        if (!params.term || $.trim(params.term) === '') {
            return data;
        }
        // Skip if no text
        if (!data.text) {
            return null;
        }
        // Trim & lowercase search
        let searchTerm = $.trim(params.term).toLowerCase();
        let optionText = data.text.toLowerCase();
        // Match
        if (optionText.indexOf(searchTerm) > -1) {
            return data;
        }
        return null;
    }
    // For Pagination Santosh 10/07/2025
    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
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
        load_data();
    });

    // All Activity
    var module = "Finance";
    var sub_module = "Ledger Linking";
    var sub_sub_module = "All Ledger Linking";
    var sub_sub_module2 = "All Ledger Linking";
    var module_dtls = "finance/Ledger_Linking/ledger_linking_report.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

    function allActivity(action) {
        $.ajax({
            url: activity_url,
            method: "POST",
            data: {
                module: module,
                sub_module: sub_module,
                sub_sub_module: sub_sub_module,
                sub_sub_module2: sub_sub_module2,
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid,
            },
            success: function(response) {
                console.log("All Activity:", response);
            },
            error: function(xhr, status, error) {
                console.error("Error in All Activity AJAX request:", error);
            },
        });
    }

    function downloadexcel() {
        const query = globalQuery;

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/Ledger_Linking/my_&_all_ledger_linking_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName:page_name
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'all_ledger_linking_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadexcel_all() {
        const query = globalQuery;

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/Ledger_Linking/my_&_all_ledger_linking_excel.php",
            method: "POST",
            data: {
                query: query,
                type: "allExcel"
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'all_ledger_linking_allexcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadpdf() {
        const query = globalQuery;
        const pageName = page_name;

        const $form = $('<form>', {
            action: 'my_&_all_ledger_linking_pdf.php',
            method: 'POST',
            target: '_blank'
        });

        $('<input>', {
            type: 'hidden',
            name: 'query',
            value: query
        }).appendTo($form);

        $('<input>', {
            type: 'hidden',
            name: 'pageName',
            value: pageName
        }).appendTo($form);

        $('body').append($form);
        $form.submit();
        $form.remove();
    }

    function dateFunction(dateInput) {
        if (!/^\d{1,2}-\d{1,2}-\d{4}/.test(dateInput)) return dateInput;
        const [d, m, y, time = ''] = dateInput.replace(/\s+/, ' ').split(/[-\s]/);
        return `${y}-${m}-${d}${time ? ' ' + time : ''}`;
    }

    function identifyPanTan(input) {
        if (input === 'PAN') {
            return 0;
        } else if (input === 'TAN') {
            return 1;
        }
    }
    $("#reset").click(function() {
        sessionStorage.clear();
        $.post(window.location.href, {
            reset: 1
        }, function() {
            const baseUrl = window.location.origin + window.location.pathname;
            window.location.href = baseUrl;
        });
    });

    function getPanTan(panTanNo, panTanType) {
        // Show modal
        $('#panTanModal').modal('show');
        $('#panTanModalBody').html('<p class="text-center">Loading...</p>');
        $.post('check_pan_tan.php', {
                pan_tan_no: panTanNo,
                pan_tan_type: panTanType
            },
            function(data) {
                $('#panTanModalBody').html(data);
            }
        );
    }
</script>