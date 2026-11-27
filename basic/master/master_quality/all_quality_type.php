<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include('quality_function.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_quality_details";
$histrytable = "fin_quality_history_details";
$status = "status";
$stage = "stage_no";
$created_by = "created_by";
$url = "master/master_quality/quality_approval.php?quality_type=pending";
$menuid = getMenuById($con, $url);
$sub_prjvar = '';
$dtlsrefidcol = "quality_id";
$created_by = "created_by";
$dtlsstatuscol = "check_status";
$tblid = 'id';
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $crt_empid = '', $historytable = '', $typefield = "", $typevalue = "", $histrytable, $dtlsrefidcol, $created_by, $dtlsstatuscol, $tblid);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>
<title>Quality Master : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/master/master_quality/css/all_quality.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <?php if (!(isset($_GET['quality_type'])) && $_GET['quality_type'] == "") {
                            $atv = 'active';
                        } else $atv = "";
                        if ((isset($_GET['quality_type'])) && $_GET['quality_type'] == "approve") {
                            $aatv = 'active';
                        } else $aatv = "";
                        if ((isset($_GET['quality_type'])) && $_GET['quality_type'] == "pending") {
                            $patv = 'active';
                        } else $patv = "";
                        if ((isset($_GET['quality_type'])) && $_GET['quality_type'] == "reject") {
                            $ratv = 'active';
                        } else $ratv = "";
                        if ((isset($_GET['quality_type'])) && $_GET['quality_type'] == "hold") {
                            $hatv = 'active';
                        } else $hatv = "";
                        if ((isset($_GET['quality_type'])) && $_GET['quality_type'] == "recheck") {
                            $reatv = 'active';
                        } else $reatv = "";
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $atv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/master_quality/all_quality_type.php" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = allcount($con, $maintable); ?></span></a></li>
                                <li class="<?php echo $aatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/master_quality/all_quality_type.php?quality_type=approve" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count =  checkqualitycount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $ratv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/master_quality/all_quality_type.php?quality_type=reject" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checkqualitycount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/master_quality/all_quality_type.php?quality_type=hold" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checkqualityholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="<?php echo SITE_URL; ?>/basic/master/master_quality/all_quality_type.php?quality_type=recheck" onclick="tabfunction('3')">Recheck<span class="badge"><?php echo $count = checkqualitycount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="quality_type" id="quality_type" value="<?php echo $_GET['quality_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">All Quality Types</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Quality Master Listing</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id" value=<?php echo $sessionid; ?>>
                                <a onclick="downloadexcel_all(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadpdf(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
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
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="Primary Contact"><b>Quality:</b></label>
                                                <div class="form-group">
                                                    <select name="quality" id="quality" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Quality-- </option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.quality FROM fin_quality_details as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->quality; ?>"><?php echo $fetchemprs->quality; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="min_amount"><b>Minimum Amount:</b></label>
                                                <div class="form-group">
                                                    <select name="min_amount" id="min_amount" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Minimum Amount-- </option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.min_amount FROM fin_quality_details as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->min_amount; ?>"><?php echo $fetchemprs->min_amount; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="max_amount"><b>Maximum Amount:</b></label>
                                                <div class="form-group">
                                                    <select name="max_amount" id="max_amount" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">-- Select Maximum Amount-- </option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.max_amount FROM fin_quality_details as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->max_amount; ?>"><?php echo $fetchemprs->max_amount; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="fullname"><b>Created By :</b></label>
                                                    <select name="fullname" id="fullname" class="form-control select2" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select name ---</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.created_by AS createBy, m.id, m.fullname FROM fin_quality_details as f INNER JOIN mstr_emp as m on f.created_by = m.id");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="description"><b>Description :</b></label>
                                                    <select name="description" id="description" class="form-control select2" onChange="load_data('', 0)">
                                                        <option class="w3-opacity" value="">--- Select name ---</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.description FROM fin_quality_details as f");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->description; ?>"><?php echo $fetchemprs->description; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- From Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pname">Created From:</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <!-- To Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pname">Created To:</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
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
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4 mt-2">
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
                                            <div class="col-lg-4 col-md-2 col-sm-2 col-xs-6 mt-2">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center" id="sl_no">Sl No.</th>
                                                <th class="text-center" id="quality">Quality</th>
                                                <th class="text-center" id="mnm_amnt">Minimum Amount</th>
                                                <th class="text-center" id="mxm_amnt">Maximum Amount</th>
                                                <th class="text-center" id="fullnme">Created By</th>
                                                <th class="text-center" id="dscrptn">Description</th>
                                                <th class="text-center" id="from_date">Created On</th>
                                                <th class="text-center" id="stts">Status</th>
                                                <th class="text-center" id="status_details">Status Details</th>
                                                <?php 
                                                    $histrytable = "fin_quality_history_details";
                                                    $history_stage = "stage_no";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                                ?>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($_GET['quality_type']) && $_GET['quality_type'] == 'approve') {
                                                $result1 = "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.`fullname` as raiser FROM `fin_quality_details` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.id WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else if ($_GET['quality_type'] == 'reject') {
                                                $result1 = "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.`fullname` as raiser FROM `fin_quality_details` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.id WHERE x.`status` = '6' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else if ($_GET['quality_type'] == 'hold') {
                                                $result1 = "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.`fullname` as raiser, y.`fullname` as approver, d.`quality_id`, d.`check_status` FROM `fin_quality_details` as x LEFT JOIN `fin_quality_history_details` as d on x.id = d.`quality_id` LEFT JOIN `mstr_emp` y ON x.`created_by` = y.id WHERE x.`status` = '4' AND d.`check_status` = '4' AND x.`created_by` ='" . $sessionid . "' ";
                                            } else if ($_GET['quality_type'] == 'recheck') {
                                                $result1 = "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.`fullname` as raiser FROM `fin_quality_details` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.id WHERE x.`status` = '3' AND x.`created_by`= '" . $sessionid . "' ";
                                            } else {
                                                $result1 = "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.`fullname` as raiser FROM `fin_quality_details` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.id WHERE 1=1";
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
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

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

        var pgNm = "quality";
        var quality_type = $('#quality_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1;
                        ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var quality = $('#quality').val();
        var min_amount = $('#min_amount').val();
        var max_amount = $('#max_amount').val();
        var fullname = $('#fullname').val();
        var description = $('#description').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (quality != '') {
            query += " AND x.`quality` ='" + quality + "' ";
        }
        if (min_amount != '') {
            query += " AND x.`min_amount` ='" + min_amount + "' ";
        }
        if (max_amount != '') {
            query += " AND x.`max_amount` ='" + max_amount + "' ";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (description != '') {
            query += " AND x.`description` = '" + description + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.status = '0' OR x.status = '2')";
            } else {
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (x.created_on LIKE '%" + altbsurch + "%' OR  x.`quality` LIKE '%" + altbsurch + 
            "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`min_amount` LIKE '%" + altbsurch + 
            "%' OR x.`max_amount` LIKE '%" + altbsurch + "%' OR x.`description` LIKE '%" + altbsurch +
            "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (quality_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else if (quality_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'quality') {
            query += " ORDER BY `x`.`quality` ";
        }
        if (field == 'mnm_amnt') {
            query += " ORDER BY `x`.`min_amount` ";
        }
        if (field == 'mxm_amnt') {
            query += " ORDER BY `x`.`max_amount` ";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'dscrptn') {
            query += " ORDER BY `x`.`description` ";
        }
        if (field == 'from_date') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'stts') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "get_quality_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                quality_type: quality_type,
                pcount: pcount
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                console.log(obj)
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
</script>
<script>

    var module = "Master Data";
    var sub_module = "General";
    var sub_sub_module = "Quality";
    var sub_sub_module2 = "All Quality";
    var sts_dtls = "Download Excel/PDF";
    var module_dtls = "master/master_quality/all_quality_type.php";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
    
    function downloadexcel() {

        var pgNm = "quality";
        var quality_type = $('#quality_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var quality = $('#quality').val();
        var min_amount = $('#min_amount').val();
        var max_amount = $('#max_amount').val();
        var fullname = $('#fullname').val();
        var description = $('#description').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (quality != '') {
            query += " AND x.`quality` ='" + quality + "' ";
        }
        if (min_amount != '') {
            query += " AND x.`min_amount` ='" + min_amount + "' ";
        }
        if (max_amount != '') {
            query += " AND x.`max_amount` ='" + max_amount + "' ";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (description != '') {
            query += " AND x.`description` = '" + description + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.status = '0' OR x.status = '2')";
            } else {
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (x.created_on LIKE '%" + altbsurch + "%' OR  x.`quality` LIKE '%" + altbsurch + 
            "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`min_amount` LIKE '%" + altbsurch + 
            "%' OR x.`max_amount` LIKE '%" + altbsurch + "%' OR x.`description` LIKE '%" + altbsurch + 
            "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (quality_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else if (quality_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'quality') {
            query += " ORDER BY `x`.`quality` ";
        }
        if (field == 'mnm_amnt') {
            query += " ORDER BY `x`.`min_amount` ";
        }
        if (field == 'mxm_amnt') {
            query += " ORDER BY `x`.`max_amount` ";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'dscrptn') {
            query += " ORDER BY `x`.`description` ";
        }
        if (field == 'from_date') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'stts') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "excels/all_quality_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                quality_type: quality_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'all_quality_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
        allActivity('Excel Data');
    }

    function downloadexcel_all() {

        var pgNm = "quality";
        var quality_type = $('#quality_type').val();
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var quality = $('#quality').val();
        var min_amount = $('#min_amount').val();
        var max_amount = $('#max_amount').val();
        var fullname = $('#fullname').val();
        var description = $('#description').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (quality != '') {
            query += " AND x.`quality` ='" + quality + "' ";
        }
        if (min_amount != '') {
            query += " AND x.`min_amount` ='" + min_amount + "' ";
        }
        if (max_amount != '') {
            query += " AND x.`max_amount` ='" + max_amount + "' ";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (description != '') {
            query += " AND x.`description` = '" + description + "'";
        }
        if (status != '') {
            if (status == 2) {
                query += " AND (x.status = '0' OR x.status = '2')";
            } else {
                query += " AND x.status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (x.created_on LIKE '%" + altbsurch + "%' OR  x.`quality` LIKE '%" + altbsurch + 
            "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`min_amount` LIKE '%" + altbsurch + 
            "%' OR x.`max_amount` LIKE '%" + altbsurch + "%' OR x.`description` LIKE '%" + altbsurch +
            "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
            if (quality_type == "hold") {
                sortby = "ORDER BY x.id DESC"
            } else if (quality_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'quality') {
            query += " ORDER BY `x`.`quality` ";
        }
        if (field == 'mnm_amnt') {
            query += " ORDER BY `x`.`min_amount` ";
        }
        if (field == 'mxm_amnt') {
            query += " ORDER BY `x`.`max_amount` ";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'dscrptn') {
            query += " ORDER BY `x`.`description` ";
        }
        if (field == 'from_date') {
            query += " ORDER BY `x`.`created_on` ";
        }
        if (field == 'stts') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "excels/all_quality_Allexcel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                quality_type: quality_type
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'all_quality_Allexcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
        allActivity('All Excel Data');
    }

    function downloadpdf(empid) {
        var quality_type = $('#quality_type').val();
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var quality = $('#quality').val();
        var min_amount = $('#min_amount').val();
        var max_amount = $('#max_amount').val();
        var fullname = $('#fullname').val();
        var description = $('#description').val();
        var tabvalue = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        //var tab_listdata = '<?php if ($_GET['quality_type'] = !'') {
                                    echo $_GET['quality_type'];
                                } else {
                                    echo '';
                                } ?>';

        var empid = empid;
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

        window.location.replace("<?php echo SITE_URL; ?>/basic/master/master_quality/pdfs/all_quality_pdf_view.php?tabid=" + tabid + "&quality=" + quality + "&altbsurch=" + altbsurch + "&min_amount=" + min_amount + "&max_amount=" + max_amount + "&fdt=" + fdt + "&tdt=" + tdt + "&fullname=" + fullname + "&description=" + description + "&status=" + status + "&empid=" + empid + "&quality_type=" + quality_type);
        
        allActivity('PDF Data');
    }
    
    // AJAX function to all activity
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
</script>