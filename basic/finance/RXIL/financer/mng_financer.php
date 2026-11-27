<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once '../../../new_header.php';
$created_by = $_SESSION['ERP_SESS_ID'];
?>
<?php
//FOR COUNTING.....
$financer_type = isset($_GET['financer_type']) ? $_GET['financer_type'] : 'all';

$all = mysqli_query($con, "SELECT x.* FROM `fin_rxil_financer` x WHERE x.created_by='$created_by'");
$approve = mysqli_query($con, "SELECT x.* FROM `fin_rxil_financer` x WHERE x.`status`='1' AND x.created_by='$created_by'");
$recheck = mysqli_query($con, "SELECT x.* FROM `fin_rxil_financer` x WHERE x.`status`='3' AND x.created_by='$created_by'");
$reject = mysqli_query($con, "SELECT x.* FROM `fin_rxil_financer` x WHERE x.`status`='6' AND x.created_by='$created_by'");
$hold = mysqli_query($con, "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_financer` x JOIN `prj_creditor` y ON x.`financer_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_organisation` c ON x.`orgnz_id`=c.`id` JOIN (SELECT `financer_id`, MAX(created_on) AS max_time FROM `fin_rxil_financer_histry` GROUP BY `financer_id`) latest_d ON x.`id` = latest_d.`financer_id` JOIN `fin_rxil_financer_histry` d ON x.`id` = d.`financer_id` AND latest_d.max_time = d.`created_on` WHERE x.`status` = '4' AND d.`approved_by` = '$created_by' ORDER BY x.id DESC");


$tot_all = mysqli_num_rows($all);
$tot_approve = mysqli_num_rows($approve);
//$tot_pending = mysqli_num_rows($pending);
$tot_hold = mysqli_num_rows($hold);
$tot_recheck = mysqli_num_rows($recheck);
$tot_reject = mysqli_num_rows($reject);
?>
<link rel="stylesheet" type="text/css" href="../css/bill_discount.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs" id="tab">
                                <?php
                                $financer_type = isset($_GET['financer_type']) ? $_GET['financer_type'] : 'all';
                                ?>
                                <li class="<?php echo ($financer_type == 'all') ? 'active' : ''; ?>"><a href="mng_financer.php" onclick="getPagination('10')" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a></li>
                                <li class="<?php echo ($financer_type == 'approve') ? 'active' : ''; ?>"><a href="mng_financer.php?financer_type=approve" onclick="getPagination('1')" aria-expanded="false">Approved <span class="badge"><?php echo $tot_approve; ?></span></a>
                                </li>
                                <li class="<?php echo ($financer_type == 'reject') ? 'active' : ''; ?>"><a href="mng_financer.php?financer_type=reject" onclick="getPagination('6')" aria-expanded="false">Reject<span class="badge"><?php echo $tot_reject; ?></span></a></li>
                                <li class="<?php echo ($financer_type == 'recheck') ? 'active' : ''; ?>"><a href="mng_financer.php?financer_type=recheck" onclick="getPagination('3')" aria-expanded="false">Recheck<span class="badge"><?php echo $tot_recheck; ?></span></a></li>
                                <li class="<?php echo ($financer_type == 'hold') ? 'active' : ''; ?>"><a href="mng_financer.php?financer_type=hold" onclick="getPagination('4')" aria-expanded="false">Hold<span class="badge"><?php echo $tot_hold; ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <h4 class="fw-bolder m-0 mt-1 pt-1 text-center">Manage Financer</h4>
                        </div>
                        <div class=" col-lg-4 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <input type="hidden" name="financer_type" id="financer_type" value="<?php echo $_GET['financer_type'] ?>">
                                <input type="hidden" id="tabValue" value="">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel_all()" title="Download Excel With all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <?php
                                if ($financer_type == 'all') {
                                ?>
                                    <a href="add_financer.php" class="btn btn-primary btn-xs fw-bolder">Add Financer</a>
                                <?php } ?>

                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <form class="" name="search" method="get" action="">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="input-group date">
                                                        <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="input-group date">
                                                        <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="req_no" id="req_no" class="form-control select2" onchange="load_data('',0)">
                                                        <option class="w3-opacity" value="">Financer Req No</option>
                                                        <?php
                                                        $reqno_list = mysqli_query($con, "SELECT DISTINCT x.id FROM fin_rxil_financer AS x ORDER BY x.`id` ASC");
                                                        while ($req_no = mysqli_fetch_object($reqno_list)) {
                                                            echo "<option value='{$req_no->id}'>Financer Req No.{$req_no->id}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="organisation" id="organisation" class="form-control select2" onchange="load_data('',0)">
                                                        <option class="w3-opacity" value="">Organisation</option>
                                                        <?php
                                                        $organisation_list = mysqli_query($con, "SELECT DISTINCT x.orgnz_id, o.organisation FROM fin_rxil_financer AS x INNER JOIN prj_organisation AS o ON o.id = x.orgnz_id ORDER BY `organisation` ASC");
                                                        while ($org = mysqli_fetch_object($organisation_list)) {
                                                            echo "<option value='{$org->orgnz_id}' $selected>{$org->organisation}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="financer" id="financer" class="form-control select2" onchange="load_data('',0)">
                                                        <option class="w3-opacity" value="">Financer</option>
                                                        <?php
                                                        $financer_list = mysqli_query($con, "SELECT DISTINCT x.financer_id, o.companynm FROM fin_rxil_financer AS x INNER JOIN prj_creditor AS o ON o.id = x.financer_id ORDER BY `companynm` ASC");
                                                        while ($financer = mysqli_fetch_object($financer_list)) {
                                                            echo "<option value='{$financer->financer_id}' $selected>{$financer->companynm}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="total_amount" id="total_amount" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">Total Amount </option>
                                                        <?php
                                                        $gstqry = "SELECT id,total_amount FROM fin_rxil_financer";
                                                        $fetchgstqry = mysqli_query($con, $gstqry);

                                                        while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                            echo '<option value="' .
                                                                $getgstin->id .
                                                                '">' .
                                                                $getgstin->total_amount .
                                                                "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="creatby" id="creatby" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">Created By </option>
                                                        <?php
                                                        $gstqry = "SELECT id,fullname FROM mstr_emp GROUP BY fullname";
                                                        $fetchgstqry = mysqli_query($con, $gstqry);

                                                        while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                            echo '<option value="' .
                                                                $getgstin->id .
                                                                '">' .
                                                                $getgstin->fullname .
                                                                "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <!-- <label for="status"><b>Status :</b></label> -->
                                                    <select name="status" id="status" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">Status</option>
                                                        <option value="'0','2'">Pending</option>
                                                        <option value="1">Approved</option>
                                                        <option value="3">Recheck</option>
                                                        <option value="6">Reject</option>
                                                        <option value="4">Hold</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>
                                            <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                                <div class="input-group mb-1 custom-search-form ">
                                                    <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-4 col-sm-3 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onclick="load_data()">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-12 col-sm-12 col-xs-12">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-1 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                    </form>
                                </div>
                            </div>
                            <div class="panel-body p-0" id="resultDetails">
                                <div class="tab-content">
                                    <div class="tab-pane fade active in" id="tab-info-1">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered w-100" id="listing_tableID">
                                                <thead>
                                                    <tr class="bg-dark">
                                                        <th class="text-center" id="id">Sl No.</th>
                                                        <th class="text-center" id="req_no">Financer Req No.</th>
                                                        <th class="text-center" id="created_by">Created By</th>
                                                        <th class="text-center" id="created_dt">Created On</th>
                                                        <th class="text-center" id="orgnz_id">Organisation</th>
                                                        <th class="text-center" id="financer_id">Financer</th>
                                                        <th class="text-center" id="total_lim">Total Amount</th>
                                                        <!-- <th class="text-center" id="nofinancer">No of Financer</th> -->
                                                        <th class="text-center" id="valid_dt">Valid From</th>
                                                        <th class="text-center" id="valid_upto">Valid Upto</th>
                                                        <th class="text-center" id="sts">Status</th>
                                                        <th class="text-center" id="stg">Status Details</th>
                                                        <th class="text-center" id="act">Operations</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="all_data">
                                                    <?php
                                                    if (isset($_GET['financer_type']) && $_GET['financer_type'] == 'approve') {

                                                        $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_financer` x,`prj_creditor` y,`mstr_emp` b,`prj_organisation` c WHERE x.`financer_id`=y.`id` AND x.`created_by`=b.`id` AND x.`orgnz_id`=c.`id` AND x.`status`='1' AND x.`created_by`='$created_by'";
                                                    } elseif ($_GET['financer_type'] == 'all_pending') {

                                                        $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_financer` x,`prj_creditor` y,`mstr_emp` b,`prj_organisation` c WHERE x.`financer_id`=y.`id` AND x.`created_by`=b.`id` AND x.`orgnz_id`=c.`id` AND x.`status` IN ( '0','2') AND x.`created_by`='$created_by'";
                                                    } elseif ($_GET['financer_type'] == 'hold') {

                                                        $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_financer` x JOIN `prj_creditor` y ON x.`financer_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_organisation` c ON x.`orgnz_id`=c.`id` JOIN (SELECT `financer_id`, MAX(created_on) AS max_time FROM `fin_rxil_financer_histry` GROUP BY `financer_id`) latest_d ON x.`id` = latest_d.`financer_id` JOIN `fin_rxil_financer_histry` d ON x.`id` = d.`financer_id` AND latest_d.max_time = d.`created_on` WHERE x.`status` = '4' AND d.`approved_by` = '$created_by'";
                                                    } elseif ($_GET['financer_type'] == 'recheck') {

                                                        $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_financer` x,`prj_creditor` y,`mstr_emp` b,`prj_organisation` c WHERE x.`financer_id`=y.`id` AND x.`created_by`=b.`id` AND x.`orgnz_id`=c.`id` AND x.`status`='3' AND x.`created_by`='$created_by'";
                                                    } elseif ($_GET['financer_type'] == 'reject') {

                                                        $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_financer` x,`prj_creditor` y,`mstr_emp` b,`prj_organisation` c WHERE x.`financer_id`=y.`id` AND x.`created_by`=b.`id` AND x.`orgnz_id`=c.`id` AND x.`status`='6' AND x.`created_by`='$created_by'";
                                                    } else {
                                                        $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_financer` x,`prj_creditor` y,`mstr_emp` b,`prj_organisation` c WHERE x.`financer_id`=y.`id` AND x.`created_by`=b.`id` AND x.`orgnz_id`=c.`id` AND x.`created_by`='$created_by'";
                                                    }
                                                    $encodedSql = base64_encode($res);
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
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>

<script>
    //tooltip mouseover PDF / xsl
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
    // Table column filter dynamic 
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#listing_tableID th').map(function() {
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
                    $('#listing_tableID td, #listing_tableID th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#listing_tableID td, #listing_tableID th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#listing_tableID td, #listing_tableID th').toggle(status);
            } else {
                $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });

    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    $(document).on('click', function(e) {
        // $(".table_column_filter").removeClass("open");
    });
    $(document).ready(function() {
        var genType = getParameterByName('financer_type') || 'all';
        var intValue = getTabValueByGenType(genType);

        getPagination(intValue);

        // Other code...

        function getPagination(intValue) {
            $("#tabValue").val(intValue);
            // Additional code related to pagination...
        }

        function getParameterByName(name, url) {
            if (!url) url = window.location.href;
            name = name.replace(/[\[\]]/g, '\\$&');
            var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                results = regex.exec(url);
            if (!results) return null;
            if (!results[2]) return '';
            return decodeURIComponent(results[2].replace(/\+/g, ' '));
        }

        function getTabValueByGenType(genType) {
            switch (genType) {
                case 'approve':
                    return '1';
                case 'reject':
                    return '6';
                case 'recheck':
                    return '3';
                case 'hold':
                    return '4';
                default:
                    return '10'; // Default to 'all'
            }
        }
    });
</script>
<script type="text/javascript">
    // All Activity Details Santosh
    var module = "Finance";
    var sub_module = "Bill Discounting";
    var sub_sub_module = "Financer";
    var sub_sub_module2 = "Manage Financer";
    var module_dtls = "finance/RXIL/financer/mng_financer.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    // End
    function getPagination(intValue) {
        $("#tabValue").val(intValue);
    }

    function downloadexcel() {
        var query = "<?php echo $encodedSql; ?>";
        var tabValue = $('#tabValue').val();
        var req_no = $('#req_no').val();
        var date1 = $("#from_date").val();
        var fromDate = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate = date2.split("-").reverse().join("/");
        var organisation = $("#organisation").val();
        var financer = $("#financer").val();
        var total_amount = $("#total_amount").val();
        var creatby = $('#creatby').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/financer/financer_excel.php?query=" + query + "&tabValue=" + tabValue + "&req_no=" + req_no + "&fromDate=" + fromDate + "&toDate=" + toDate + "&organisation=" + organisation + "&financer=" + financer + "&total_amount=" + total_amount + "&creatby=" + creatby + "&status=" + status + "&search_input_all=" + search_input_all);
        // All Activity Details Santosh
        allActivity('Excel Data');
        // End
    }

    function downloadexcel_all() {
        var query = "<?php echo $encodedSql; ?>";
        var tabValue = $('#tabValue').val();
        var req_no = $('#req_no').val();
        var date1 = $("#from_date").val();
        var fromDate = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate = date2.split("-").reverse().join("/");
        var organisation = $("#organisation").val();
        var financer = $("#financer").val();
        var total_amount = $("#total_amount").val();
        var creatby = $('#creatby').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/financer/financer_excel_all.php?query=" + query + "&tabValue=" + tabValue + "&req_no=" + req_no + "&fromDate=" + fromDate + "&toDate=" + toDate + "&organisation=" + organisation + "&financer=" + financer + "&total_amount=" + total_amount + "&creatby=" + creatby + "&status=" + status + "&search_input_all=" + search_input_all);
        // All Activity Details Santosh
        allActivity('All Excel Data');
        // End
    }

    function downloadpdf() {
        var query = "<?php echo $encodedSql; ?>";
        var tabValue = $('#tabValue').val();
        var req_no = $('#req_no').val();
        var date1 = $("#from_date").val();
        var fromDate = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate = date2.split("-").reverse().join("/");
        var organisation = $("#organisation").val();
        var financer = $("#financer").val();
        var total_amount = $("#total_amount").val();
        var creatby = $('#creatby').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/financer/financer_pdf.php?query=" + query + "&tabValue=" + tabValue + "&req_no=" + req_no + "&fromDate=" + fromDate + "&toDate=" + toDate + "&organisation=" + organisation + "&financer=" + financer + "&total_amount=" + total_amount + "&creatby=" + creatby + "&status=" + status + "&search_input_all=" + search_input_all);
        // All Activity Details Santosh
        allActivity('PDF Data');
        // End
    }
    // AJAX function to all activity details Santosh 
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
    $('.date').datetimepicker({
        allowInputToggle: true,
        showClose: true,
        showClear: true,
        showTodayButton: true,
        format: 'DD-MM-YYYY',
        icons: {
            time: 'fa-sharp fa-solid fa-alarm-clock',
            date: 'fa-duotone fa-trash-can',
            up: 'fa fa-chevron-up',
            down: 'fa fa-chevron-down',
            previous: 'fa fa-chevron-left',
            next: 'fa fa-chevron-right',
            today: 'fa fa-chevron-up',
            clear: 'fa fa-trash',
            close: 'fa fa-close'
        },
    });
</script>

<script>
    function load_data(current, start) {
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var query = "<?php echo $res; ?>";
        var tabValue = $('#tabValue').val();
        var req_no = $('#req_no').val();
        var date1 = $("#from_date").val();
        var fromDate = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate = date2.split("-").reverse().join("/");
        var organisation = $("#organisation").val();
        var financer = $("#financer").val();
        var total_amount = $("#total_amount").val();
        var creatby = $('#creatby').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val();

        if (fromDate != '' && toDate != '') {
            query += " AND DATE(x.created_dt) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (req_no) {
            query += " AND x.id = '" + req_no + "' ";
        }
        if (organisation) {
            query += " AND x.orgnz_id = '" + organisation + "' ";
        }
        if (financer) {
            query += " AND x.financer_id  = '" + financer + "' ";
        }
        if (total_amount) {
            query += " AND x.id = '" + total_amount + "' ";
        }
        if (creatby) {
            query += " AND x.created_by = '" + creatby + "' ";
        }
        if (status) {
            query += " AND x.`status` IN (" + status + ") ";
        }

        if (search_input_all != '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            var is_date = false;
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += " AND (DATE(x.created_dt) = '" + search_input_all1 + "' OR DATE(x.valid_dt) = '" + search_input_all1 + "' OR DATE(x.valid_upto) = '" + search_input_all1 + "')";

                    is_date = true;
                    break;
                }
            }
            if (!is_date) {
                query += " AND (c.organisation LIKE '%" + search_input_all + "%' || y.companynm LIKE '%" + search_input_all + "%'||  x.total_amount LIKE '%" + search_input_all + "%'||  b.fullname LIKE '%" + search_input_all + "%' )";
            }
        }


        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#tabValue").val();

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
        if (field == 'req_no') {
            query += " ORDER BY x.id";
        }
        if (field == 'orgnz_id') {
            query += " ORDER BY c.organisation";
        }
        if (field == 'financer_id') {
            query += " ORDER BY x.financer_id";
        }
        if (field == 'total_lim') {
            query += " ORDER BY x.total_amount";
        }
        if (field == 'nofinancer') {
            query += " ORDER BY x.id";
        }
        if (field == 'valid_dt') {
            query += " ORDER BY x.valid_dt";
        }
        if (field == 'valid_upto') {
            query += " ORDER BY x.valid_upto";
        }
        if (field == 'created_dt') {
            query += " ORDER BY x.created_dt";
        }
        if (field == 'created_by') {
            query += " ORDER BY x.created_by";
        }
        if (field == 'sts') {
            query += " ORDER BY x.id";
        }
        if (field == 'stg') {
            query += " ORDER BY x.id";
        }
        if (field == 'id' || field == 'act') {
            query += " ORDER BY x.`id`";
        }

        query += sortby;
        $.ajax({
            url: "financer_pagination.php",
            method: "POST",
            data: {
                query: query,
                page: pgNo,
                limit: limit,
                pageName: 'financer_dtls',
                tab_ID: tab_ID,
                start: start
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                //console.log(data);
                var obj = jQuery.parseJSON(data);
                $('#all_data').html(obj['tbl']);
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
        $('#listing_tableID th').addClass('sorting');
    });
    $('#listing_tableID th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('desc');


        }
        load_data();
    });
</script>