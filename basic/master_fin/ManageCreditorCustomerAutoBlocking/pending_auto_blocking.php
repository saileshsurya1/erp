<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
$sessionid         = $_SESSION['ERP_SESS_ID'];
$table             = 'fin_creditor_customer_auto_blocking'; //main table name
$field             = 'apv_status'; //main table status name
$field2            = 'stage_no'; //main stage number name
$url               = "master_fin/ManageCreditorCustomerAutoBlocking/pending_auto_blocking.php";
$menuid            =  getMenuById($con, $url); //menu id
$sub_prjvar        = 'subprj_id'; //sub project
$crt_empid         = 'created_by'; //created by
$historytable      = 'fin_creditor_customer_auto_blocking_history'; //history table
$typefield         = '';
$typevalue         = '';
$dtlstable         =  $historytable; // history table name
$dtlsrefidcol      = 'parent_id'; // history table parent id
$dtlsapprovercol   = 'approve_by'; //approver id column name
$dtlsstatuscol     = 'status'; // status column name from history table
$tblid             = 'id'; // primary key name of main table
$amntfield         = ''; //amount column name in main table
$stageColNmHistory = 'stage'; //history table stage column name
$org               = 'org_id'; //organissation

$pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
$pendingcount = $pending[0];

$status_list_query = mysqli_query($con, "SELECT COUNT(CASE WHEN x.apv_status = 4 and z.status=4 THEN x.id END) AS hold_rows,
        COUNT(CASE WHEN x.apv_status = 3 and z.status=3 THEN x.id END) AS recheck_rows FROM fin_creditor_customer_auto_blocking x inner join fin_creditor_customer_auto_blocking_history z on (x.id = z.parent_id AND x.stage_no = z.stage) WHERE z.approve_by = '$sessionid' AND x.status = 1");

$status_list_result = mysqli_fetch_object($status_list_query);
?>
<title>Creditor & Customer Auto-Blocking Approval : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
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
                                    <a href="pending_auto_blocking.php?tab=pending">Pending <span
                                            class="badge"><?= $pendingcount; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'hold') ? 'active' : '' ?>">
                                    <a href="pending_auto_blocking.php?tab=hold">Hold <span
                                            class="badge"><?= $status_list_result->hold_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'recheck') ? 'active' : '' ?>">
                                    <a href="pending_auto_blocking.php?tab=recheck">Recheck <span
                                            class="badge"><?= $status_list_result->recheck_rows; ?></span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-2 col-md-3 col-sm-12 col-xs-2">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Creditor & Customer Auto-Blocking Approval</h4>
                            <div class="marquee">
                                <p class="mb-0 text-danger">
                                    Creditor & Customer Auto-Blocking Approval
                                </p>
                            </div>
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
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="from_date" class="form-control fields"
                                                            id="from_date" title="From Date"
                                                            onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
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
                                                            $reqno_query = mysqli_query($con, "SELECT req_no FROM `fin_creditor_customer_auto_blocking` where status = 1 ORDER BY id");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->req_no . "'>" . $row->req_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="head" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Head</option>
                                                            <option value='1'>Supplier</option>
                                                            <option value='2'>Vendor</option>
                                                            <option value='3'>Transport</option>
                                                            <option value='4'>Creditor</option>
                                                            <option value='5'>Customer</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-4">
                                                    <div class="form-group mb-1">
                                                        <select id="created_by" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Created By</option>
                                                            <?php
                                                            $reqno_query = mysqli_query($con, "SELECT DISTINCT created_by FROM `fin_customer_blocking`");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->created_by . "'>" . getAllemployeedetails($con, $row->created_by) . "</option>";
                                                            }
                                                            ?>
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
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control fields" id="maxRows" name="maxRows" onchange="load_data()">
                                                            <option value="10" <?= ($_SESSION['pg_pending_auto_blocking'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_pending_auto_blocking'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_pending_auto_blocking'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_pending_auto_blocking'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_pending_auto_blocking'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_pending_auto_blocking'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-8 col-md-4 col-sm-1 col-xs-4"></div>
                                                <div class="col-lg-1 col-md-2 col-sm-1 col-xs-2">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" id="reset"><i
                                                            class="fa-duotone fa-arrows-rotate"></i></a>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-4 col-xs-2">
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
                                                    <th class="text-center sorting" id="sl_no">Sl No.</th>
                                                    <th class="text-center sorting" id="req_no">Request No</th>
                                                    <th class="text-center sorting" id="head_name">Head Name</th>
                                                    <th class="text-center sorting" id="days_count">Time Set (Days)</th>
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
                                                $query = "SELECT x.id , x.req_no , x.head , x.no_of_days , x.org_id , x.prj_id , x.subprj_id , x.created_by , x.stage_no , x.apv_status , x.created_on, m.fullname AS created_by_name FROM fin_creditor_customer_auto_blocking x LEFT JOIN mstr_emp m ON m.id = x.created_by";
                                                $queries = [
                                                    'pending' => " WHERE x.status = 1 AND x.apv_status IN (0, 2)",
                                                    ''        => " WHERE x.status = 1 AND x.apv_status IN (0, 2)",
                                                    'hold'    => " INNER JOIN fin_creditor_customer_auto_blocking_history z ON (x.id = z.parent_id AND x.stage_no = z.stage) WHERE x.apv_status = '4' AND z.status = '4' AND z.approve_by = '$sessionid' AND x.status = 1",
                                                    'recheck' => " INNER JOIN fin_creditor_customer_auto_blocking_history z ON (x.id = z.parent_id AND x.stage_no = z.stage) WHERE x.apv_status = '3' AND z.status = '3' AND z.approve_by = '$sessionid' AND x.status = 1"
                                                ];
                                                if (isset($queries[$tab])) {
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
<script src="<?php echo SITE_URL; ?>/basic/master_fin/ManageCreditorCustomerAutoBlocking/Common_JS/filter.js"></script>
<script>
    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const tab = '<?= ($tab == '') ? 'pending' : $tab; ?>';
            const key = 'auto_blocking_approval_' + tab + '_' + id;
            const storedVal = sessionStorage.getItem(key);
            if (storedVal) {
                if ($(this).hasClass('select2')) {
                    $(this).val(storedVal).trigger('change');
                } else {
                    $(this).val(storedVal);
                }
            }
        });
        var tab = '<?= ($tab == '') ? 'pending' : $tab; ?>';
        var page_current = 'auto_blocking_approval_' + tab;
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
            const tab = '<?= ($tab == '') ? 'pending' : $tab; ?>';
            const key = 'auto_blocking_approval_' + tab + '_' + id;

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
    var pageName = 'Pending_Auto_Blocking';
    var tab = '<?= ($tab == '') ? 'pending' : $tab; ?>';

    function load_data(current, start) {
        var page_current = 'auto_blocking_approval_' + tab;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val();
        var query = "<?php echo $query; ?>";
        var pendingCount = (tab == 'pending') ? "<?= $pendingcount; ?>" : '';

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#requestNo').val();
        var head = $('#head').val();
        var created_by = $('#created_by').val();
        var search = $('#search').val().trim();

        if (from_date !== '' && to_date !== '') {
            query += ` AND DATE(x.created_on) BETWEEN '${from_date}' AND '${to_date}'`;
        }
        if (req_no !== '') {
            query += ` AND x.req_no = '${req_no}'`;
        }
        if (head !== '') {
            query += ` AND x.head = '${head}'`;
        }
        if (created_by !== '') {
            query += ` AND x.created_by = '${created_by}'`;
        }
        if (search !== '') {
            const HEAD_NAME = headNameSearch(search);
            query += ` AND (x.req_no LIKE '%${search}%' OR x.head LIKE '%${HEAD_NAME}%' OR x.no_of_days LIKE '%${search}%' OR m.fullname LIKE '%${search}%' OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%${search}%' OR DATE_FORMAT(x.created_on, '%d-%m-%Y') LIKE '%${search}%')`;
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
            const orderBy = {
                head: " ORDER BY g.subtypenm ",

                days_count: " ORDER BY x.no_of_days ",

                fullname: " ORDER BY m.fullname ",

                crtd_on: " ORDER BY x.created_on "
            };
            query += orderBy[field] ?? " ORDER BY x.id ";
        }

        query += sortby;
        globalQuery = query;
        // alert(query)
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/ManageCreditorCustomerAutoBlocking/get_approval_auto_blocking.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start,
                tab: tab,
                pendingCount: '<?= $pendingcount ?>'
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

    function headNameSearch(input) {
        if (input == 'Supplier') return 1;
        else if (input == 'Vendor') return 2;
        else if (input == 'Transport') return 3;
        else if (input == 'Creditor') return 4;
        else if (input == 'Customer') return 5;
        else return input;
    }
</script>
<script>
    function downloadexcel() {
        const query = globalQuery;

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/ManageCreditorCustomerAutoBlocking/auto_blocking_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pageName,
                tab: tab
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = '<?= "pending_auto_blocking_excel_" . date("dmYHis") . ".csv"; ?>';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadexcel_all() {
        const query = globalQuery;

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/ManageCreditorCustomerAutoBlocking/auto_blocking_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pageName,
                tab: tab
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = '<?= "pending_auto_blocking_allexcel_" . date("dmYHis") . ".csv"; ?>';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadpdf() {
        const query = globalQuery;

        const $form = $('<form>', {
            action: 'auto_blocking_pdf.php',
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

        $('<input>', {
            type: 'hidden',
            name: 'pageName',
            value: pageName
        }).appendTo($form);

        $('body').append($form);
        $form.submit();
        $form.remove();
    }
</script>