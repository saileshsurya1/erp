<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Ledger Linking Approval : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<?php
$table             = 'fin_ledger_linking';
$field             = 'status';
$field2            = 'stage';
$url               = "finance/Ledger_Linking/ledger_linking_approval.php";
$menuid            =  getMenuById($con, $url);
$sub_prjvar        = 'subprj_id';
$crt_empid         = 'created_by';
$historytable      = 'fin_ledger_linking_history';
$typefield         = '';
$typevalue         = '';
$dtlstable         =  $historytable;
$dtlsrefidcol      = 'parent_id';
$dtlsapprovercol   = 'approve_by';
$dtlsstatuscol     = 'status';
$tblid             = 'id';
$amntfield         = '';
$stageColNmHistory = 'stage';
$org               = 'org_id';
$group_id_nm       = 'group_id';

$pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id_nm);
$pendingcount = $pending[0];

$status_list_query = mysqli_query($con, "SELECT COUNT(CASE WHEN x.status = 4 and z.status=4 THEN x.id END) AS hold_rows,
        COUNT(CASE WHEN x.status = 3 and z.status=3 THEN x.id END) AS recheck_rows FROM fin_ledger_linking x inner join fin_ledger_linking_history z on (x.id = z.parent_id AND x.stage = z.stage) WHERE z.approve_by = '$sessionid'");

$status_list_result = mysqli_fetch_object($status_list_query);
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-5 pull-left px-2">
                            <input type="hidden" name="pg_type" id="pg_type"
                                value="<?php echo $_GET['tab'];
                                        $tab = $_GET['tab']; ?>">
                            <ul class="nav nav-tabs">
                                <li class="<?php if ($tab == 'pending' || $tab == '') echo 'active' ?>">
                                    <a href="ledger_linking_approval.php?tab=pending">Pending <span
                                            class="badge"><?= $pendingcount; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'hold') ? 'active' : '' ?>">
                                    <a href="ledger_linking_approval.php?tab=hold">Hold <span
                                            class="badge"><?= $status_list_result->hold_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'recheck') ? 'active' : '' ?>">
                                    <a href="ledger_linking_approval.php?tab=recheck">Recheck <span
                                            class="badge"><?= $status_list_result->recheck_rows; ?></span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-2 col-md-3 col-sm-12 col-xs-2">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Ledger Linking Approval</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Ledger Linking Approval</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-5 col-md-4 col-sm-12 col-xs-5 panel-title pull-right p-0">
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
                                                            $reqno_query = mysqli_query($con, "SELECT distinct(comp_name) FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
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
                                                            $reqno_query = mysqli_query($con, "SELECT pan_tan_no FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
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
                                                            $reqno_query = mysqli_query($con, "SELECT distinct(gst_no) FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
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
                                                            $reqno_query = mysqli_query($con, "SELECT distinct(biz_place) FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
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
                                                            $reqno_query = mysqli_query($con, "SELECT distinct(cont_person) FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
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
                                                            $reqno_query = mysqli_query($con, "SELECT distinct(desig) FROM `fin_ledger_linking`");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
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
                                                <!-- <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4"></div> -->
                                                <div class="col-lg-1 col-md-2 col-sm-3 col-xs-4">
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control fields" id="maxRows" name="maxRows" onchange="load_data()">
                                                            <option value="10" <?= ($_SESSION['pg_ledger_linking_approval'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_ledger_linking_approval'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_ledger_linking_approval'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_ledger_linking_approval'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_ledger_linking_approval'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_ledger_linking_approval'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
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
                                                    <th class="text-center sorting" id="stg_mrk">Stage Remark</th>
                                                    <th class="text-center sorting" id="oprtns">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT x.*, m.fullname as created_by_name, CASE WHEN x.from_where = 0 THEN 'Ledger Linking' ELSE s.subtypenm END as from_where FROM fin_ledger_linking x LEFT JOIN mstr_emp m ON m.id = x.created_by LEFT JOIN fin_grouping_subtype s ON s.id = x.from_where";
                                                $queries = [
                                                    'pending' => " WHERE x.status IN (0, 2)",
                                                    '' => " WHERE x.status IN (0, 2)",
                                                    'hold' => " INNER JOIN fin_ledger_linking_history z ON (x.id = z.parent_id AND x.stage = z.stage) WHERE x.status = '4' AND z.status = '4' AND z.approve_by = '$sessionid'",
                                                    'recheck' => " INNER JOIN fin_ledger_linking_history z ON (x.id = z.parent_id AND x.stage = z.stage) WHERE x.status = '3' AND z.status = '3' AND z.approve_by = '$sessionid'"
                                                ];
                                                if (isset($queries[$tab])) {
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
<!-- PAN/TAN Modal -->
<div class="modal fade" id="panTanModal" tabindex="-1" role="dialog" aria-labelledby="panTanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center panel-info panel-heading" id="panTanModalLabel">PAN/TAN Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="panTanModalBody">
                Loading...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
            const key = 'ledger_linking_approval_' + tab + '_' + id;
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
        var page_current = 'ledger_linking_approval_' + tab;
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
            const key = 'ledger_linking_approval_' + tab + '_' + id;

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
    var tab_name = '';

    function load_data(current, start) {
        var tab = '<?= ($tab == '') ? 'pending' : $tab; ?>';
        tab_name = tab;
        var page_current = 'ledger_linking_approval_' + tab;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val();
        var pageName = "Ledger_Linking_Approval";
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
        if (req_no !== '') {
            query += " AND x.`req_no` = '" + req_no + "'";
        }
        if (comp_name !== '') {
            query += " AND x.`comp_name` = '" + comp_name + "'";
        }
        if (pan_tan !== '') {
            query += " AND x.`pan_tan` = '" + pan_tan + "'";
        }
        if (pan_tan_no !== '') {
            query += " AND x.`pan_tan_no` = '" + pan_tan_no + "'";
        }
        if (gst_treat !== '') {
            query += " AND x.`gst_treat` = '" + gst_treat + "'";
        }
        if (gst_no !== '') {
            query += " AND x.`gst_no` = '" + gst_no + "'";
        }
        if (biz_place !== '') {
            query += " AND x.`biz_place` = '" + biz_place + "'";
        }
        if (cont_person !== '') {
            query += " AND x.`cont_person` = '" + cont_person + "'";
        }
        if (conn_no !== '') {
            query += " AND (x.`conn_no` = '" + conn_no + "' OR x.`cont_no` = '" + conn_no + "')";
        }
        if (desig !== '') {
            query += " AND x.`desig` = '" + desig + "'";
        }
        if (owner_type !== '') {
            query += " AND x.`owner_type` = '" + owner_type + "'";
        }
        if (from_where !== '') {
            query += " AND x.`from_where` = '" + from_where + "'";
        }
        if (created_by !== '') {
            query += ` AND x.created_by = '${created_by}'`;
        }
        if (status !== '') {
            query += " AND x.`status` = '" + status + "'";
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
            sortby = " ORDER BY `id` DESC";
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
            url: "<?php echo SITE_URL; ?>/basic/finance/Ledger_Linking/get_approval_ledger_linking.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start,
                tab: tab,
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
    var sub_sub_module = "Ledger Linking Approval";
    var sub_sub_module2 = "Ledger Linking Approval";
    var module_dtls = "finance/Ledger_Linking/ledger_linking_approval.php";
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
        const tab = tab_name;

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/Ledger_Linking/ledger_linking_approval_excel.php",
            method: "POST",
            data: {
                query: query,
                tab: tab
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'ledger_linking_approval_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadexcel_all() {
        const query = globalQuery;
        const tab = tab_name;

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/Ledger_Linking/ledger_linking_approval_excel.php",
            method: "POST",
            data: {
                query: query,
                tab: tab,
                type: "allExcel"
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'ledger_linking_approval_allexcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadpdf() {
        const query = globalQuery;
        const tab = tab_name;
        const pageName = page_name;

        const $form = $('<form>', {
            action: 'ledger_linking_approval_pdf.php',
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
            name: 'tab',
            value: tab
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

        $.ajax({
            url: 'check_pan_tan.php',
            type: 'POST',
            data: {
                pan_tan_no: panTanNo,
                pan_tan_type: panTanType
            },
            beforeSend: function() {
                // Show preloader inside modal body
                $('#panTanModalBody').html(`
                <div id="preloader-background" class="text-center p-5">
                    <div id="circle-loader"></div>
                    <svg id="centre-logo" width="70" height="70">
                        <image x="0" y="0" width="70" height="70"
                               xlink:href="<?= SITE_URL ?>/basic/settings/images/logo2.png" />
                    </svg>
                    <p class="mt-3">Please wait</p>
                </div>
            `);
            },
            success: function(data) {
                $('#panTanModalBody').html(data);
            },
            error: function() {
                $('#panTanModalBody').html('<p class="text-center text-danger">Error loading data. Please try again.</p>');
            }
        });
    }
</script>