<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
include_once('../functions.php');
$sessionid  = $_SESSION['ERP_SESS_ID'];

// for destroy sessions
if (!empty($_POST['reset'])) {
    unset($_SESSION['pg_prefix']);
    exit;
}
?>
<title>Prefix For Virtual Accounts : Suryam Group</title>
<link rel="stylesheet" href="../styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-12 col-xs-12 pull-left px-2">
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1">Prefix For Virtual Accounts</h4>
                            <div class="marquee">
                                <p class="mb-0 text-danger">Prefix For Virtual Accounts Prefix For Virtual Accounts
                                </p>
                            </div>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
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
                                <a href="add_prefix.php" class="btn btn-primary btn-xs fw-bolder">Raise</a>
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
                                                            $reqno_query = mysqli_query($con, "SELECT req_no FROM `fin_beneficiary_virtual_prefixdtls` ORDER BY id ASC");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->req_no . "'>" . $row->req_no . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="prefix" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Prefix</option>
                                                            <?php
                                                            $reqno_query = mysqli_query($con, "SELECT prefix FROM `fin_beneficiary_virtual_prefixdtls` ORDER BY id ASC");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->prefix . "'>" . $row->prefix . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="bnknm" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Bank Name</option>
                                                            <?php
                                                            $banknm_query = mysqli_query($con, "SELECT DISTINCT x.bankid,y.bankname FROM `fin_beneficiary_virtual_prefixdtls` x JOIN fin_bankname y on y.id = x.bankid ORDER BY y.bankname");
                                                            while ($row = mysqli_fetch_object($banknm_query)) {
                                                                if (!empty($row->bankname)) {
                                                                    echo "<option value='" . $row->bankid . "'>" . $row->bankname . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="acuntNum" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Account Number</option>
                                                            <?php
                                                            $accunt_query = mysqli_query($con, "SELECT DISTINCT x.accuntno_id,y.accnum as account_no FROM  `fin_beneficiary_virtual_prefixdtls` x JOIN fin_bank y on y.id = x.accuntno_id ORDER BY account_no");
                                                            while ($row = mysqli_fetch_object($accunt_query)) {
                                                                if (!empty($row->account_no)) {
                                                                    echo "<option value='" . $row->accuntno_id . "'>" . $row->account_no . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="finacuntNum" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select Finance Account Number</option>
                                                            <?php
                                                            $finaccunt_query = mysqli_query($con, "SELECT DISTINCT y.accntnum as fin_account_no FROM `fin_beneficiary_virtual_prefixdtls` x JOIN fin_bankaccount y on y.bnkname = x.accuntno_id ORDER BY fin_account_no");
                                                            while ($row = mysqli_fetch_object($finaccunt_query)) {
                                                                if (!empty($row->fin_account_no)) {
                                                                    echo "<option value='" . $row->fin_account_no . "'>" . $row->fin_account_no . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="branchnm" class="form-control select2 fields" onChange="load_data('', 0)">
                                                            <option value="">Select Branch Name</option>
                                                            <?php
                                                            $branchnm_query = mysqli_query($con, "SELECT DISTINCT y.branch as branch_name FROM `fin_beneficiary_virtual_prefixdtls` x JOIN fin_bank y on y.id = x.accuntno_id ORDER BY branch_name");
                                                            while ($row = mysqli_fetch_object($branchnm_query)) {
                                                                if (!empty($row->branch_name)) {
                                                                    echo "<option value='" . $row->branch_name . "'>" . $row->branch_name . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <select id="ifsc" class="form-control select2 fields"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Select IFSC Code</option>
                                                            <?php
                                                            $ifsc_query = mysqli_query($con, "SELECT DISTINCT y.ifsc FROM `fin_beneficiary_virtual_prefixdtls` x JOIN fin_bank y on y.id = x.accuntno_id ORDER BY ifsc");

                                                            while ($row = mysqli_fetch_object($ifsc_query)) {
                                                                if (!empty($row->ifsc)) {
                                                                    echo "<option value='" . $row->ifsc . "'>" . $row->ifsc . "</option>";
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
                                                            $reqno_query = mysqli_query($con, "SELECT DISTINCT created_by FROM `fin_beneficiary_virtual_prefixdtls`");
                                                            while ($row = mysqli_fetch_object($reqno_query)) {
                                                                echo "<option value='" . $row->created_by . "'>" . getAllemployeedetails($con, $row->created_by) . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" id="search" placeholder="Search.." class="form-control fields" onblur="load_data()">
                                                        <span class="input-group-btn">
                                                            <a class="btn btn-primary"><i
                                                                    class="fa-solid fa-magnifying-glass"></i>
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-6 col-sm-6 col-xs-6">
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control fields" id="maxRows" name="maxRows" onchange="load_data()">
                                                            <option value="10" <?= ($_SESSION['pg_prefix'] == '10') ? 'selected' : '' ?>>10</option>
                                                            <option value="25" <?= ($_SESSION['pg_prefix'] == '25') ? 'selected' : '' ?>>25</option>
                                                            <option value="50" <?= ($_SESSION['pg_prefix'] == '50') ? 'selected' : '' ?>>50</option>
                                                            <option value="100" <?= ($_SESSION['pg_prefix'] == '100') ? 'selected' : '' ?>>100</option>
                                                            <option value="200" <?= ($_SESSION['pg_prefix'] == '200') ? 'selected' : '' ?>>200</option>
                                                            <option value="5000" <?= ($_SESSION['pg_prefix'] == '5000') ? 'selected' : '' ?>>Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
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
                                                    <th class="text-center sorting" id="sl_no">Sl No.</th>
                                                    <th class="text-center sorting" id="req_no">Request No</th>
                                                    <th class="text-center sorting" id="prefix">Prefix</th>
                                                    <th class="text-center sorting" id="bnk_nm">Bank Name</th>
                                                    <th class="text-center sorting" id="acunt_num">Account Number</th>
                                                    <th class="text-center sorting" id="finbnkacunt_num">Finance Account Number</th>
                                                    <th class="text-center sorting" id="brnhch_nm">Branch Name</th>
                                                    <th class="text-center sorting" id="ifsc">IFSC Code</th>
                                                    <th class="text-center sorting" id="fullname">Created By</th>
                                                    <th class="text-center sorting" id="crtd_on">Created On</th>
                                                    <th class="text-center sorting" id="stus">Status</th>
                                                </tr>
                                            </thead>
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
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    // All Activity
    var sub_sub_module2 = "Prefix For Virtual Accounts";
    var module_dtls = "master_fin/virtual_account_addition/Master_Prefix/virtual_account_prefix.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

    $(document).ready(function() {
        $(".fields").each(function() {
            const id = $(this).attr('id');
            const tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
            const key = 'prefix_' + tab + '_' + id;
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
        var page_current = 'prefix_' + tab;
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
            const key = 'prefix_' + tab + '_' + id;

            if (val !== '') {
                sessionStorage.setItem(key, val);
            } else {
                sessionStorage.removeItem(key);
            }
        });
    });
</script>
<!-- Load data -->
<script src="<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Common_JS/function.js"></script>
<script>
    // Global Query 
    var globalQuery = '';
    var pageName = 'Prefix For Virtual Accounts';

    function load_data(current, start) {
        var tab = '<?= ($tab == '') ? 'all' : $tab; ?>';
        var page_current = 'prefix_' + tab;
        sessionStorage.setItem(page_current, current);
        var limit = $('#maxRows').val();
        var query = "";

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var req_no = $('#requestNo').val();
        var prefix = $('#prefix').val();
        var bnknm = $('#bnknm').val();
        var acuntNum = $('#acuntNum').val();
        var finacuntNum = $('#finacuntNum').val();
        var branchnm = $('#branchnm').val();
        var ifsc = $('#ifsc').val();
        var created_by = $('#created_by').val();
        var search = $('#search').val().trim();

        var conditions = [];

        if (from_date !== '' && to_date !== '')
            conditions.push(`DATE(x.created_on) BETWEEN '${from_date}' AND '${to_date}'`);

        if (req_no !== '')
            conditions.push(`x.req_no LIKE '%${req_no}%'`);

        if (prefix !== '')
            conditions.push(`x.prefix LIKE '%${prefix}%'`);

        if (bnknm !== '')
            conditions.push(`x.bankid LIKE '%${bnknm}%'`);

        if (acuntNum !== '')
            conditions.push(`x.accuntNo_id='${acuntNum}'`);

        if (finacuntNum !== '')
            conditions.push(`a.accntnum LIKE '%${finacuntNum}%'`);

        if (branchnm !== '')
            conditions.push(`z.branch LIKE '%${branchnm}%'`);

        if (ifsc !== '')
            conditions.push(`z.ifsc LIKE '%${ifsc}%'`);

        if (created_by !== '')
            conditions.push(`x.created_by LIKE '%${created_by}%'`);

        if (search !== '') {

            conditions.push(`(x.req_no LIKE '%${search}%' OR x.prefix LIKE '%${search}%' OR z.accnum LIKE '%${search}%' OR z.ifsc LIKE '%${search}%' OR z.branch LIKE '%${search}%' OR a.accntnum LIKE '%${search}%' OR b.bankname LIKE '%${search}%' OR m.fullname LIKE '%${search}%' OR DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%${search}%' OR DATE_FORMAT(x.created_on, '%d-%m-%Y') LIKE '%${search}%')`);

        }

        if (conditions.length > 0) {
            query += " WHERE " + conditions.join(" AND ");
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
                prefix: " ORDER BY x.prefix",
                bnk_nm: " ORDER BY b.bankname",
                acunt_num: " ORDER BY z.accnum",
                finbnkacunt_num: " ORDER BY a.accntnum",
                brnhch_nm: " ORDER BY z.branch",
                ifsc: " ORDER BY z.ifsc",
                fullname: " ORDER BY m.fullname",
                crtd_on: " ORDER BY x.created_on",
            };
            query += orderBy[field] || " ORDER BY x.id";
        }

        query += sortby;
        globalQuery = query;
        console.log(query)

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Master_Prefix/prefix_list.php",
            method: "POST",
            data: {
                query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start
            },

            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },

            success: function(data) {
                var obj = jQuery.parseJSON(data);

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
            }
        });
    }

    function changePrefixStatus(field, status) {
        if (confirm("Are you sure you want to change the status?")) {
            $.ajax({
                url: "changeStatusPrefix.php",
                type: "POST",
                dataType: "json",

                data: {
                    field: field,
                    status: status,
                    action: "change_status"
                },

                beforeSend: function() {
                    $("#bulk_submit")
                        .prop("disabled", true)
                        .text("Processing...");
                },

                success: function(response) {

                    if (
                        (typeof response === "object" &&
                            response.status == "session_expired")
                    ) {
                        window.location.href =
                            "<?php echo SITE_URL; ?>/index.php?msg=3";
                        return;
                    }

                    let icon =
                        response.status === "success" ?
                        "success" :
                        "error";

                    let color =
                        response.status === "success" ?
                        "#28a745" :
                        "#dc3545";

                    swal({
                        title: response.status === "success" ?
                            "Success" : "Error",

                        text: response.message ||
                            "Something went wrong",

                        type: icon,

                        confirmButtonColor: color

                    }, function() {

                        if (response.status === "success") {
                            location.reload();
                        }

                    });

                },

                error: function(xhr) {

                    console.log(xhr.responseText);

                    swal({
                        title: "Error",
                        text: "Server Error",
                        type: "error"
                    });

                },

                complete: function() {

                    $("#bulk_submit")
                        .prop("disabled", false)
                        .text("Upload");

                }

            });
        }
    }

    const excel_url = "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Master_Prefix/prefix_list_excel.php";
    const excel_name = 'prefix' + '_excel_' + Date.now() + '.csv';
    const allExcel_name = 'prefix' + '_allexcel_' + Date.now() + '.csv';
    const pdf_url = "<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Master_Prefix/prefix_pdf_list.php";
    const tab = '';
</script>
<script src="<?php echo SITE_URL; ?>/basic/master_fin/virtual_account_addition/Common_JS/filter.js"></script>