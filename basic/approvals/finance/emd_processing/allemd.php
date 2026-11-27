<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$url = "finance/security/emd_processing/allemd.php";
$menuid = getMenuById($con, $url);
$maintable = "fin_emddtls";
$histrytable = "fin_emd_enquiry_msgs";
$status = "status";
$stage = "stage_no";
$created_by = "created_by";
$sub_prjvar = '';
$typefield = "";
$typevalue = "";
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="panel tabbed-panel panel-primary">
                    <div class="panel-heading clearfix">
                        <div style="margin-left:20px;">
                            <ul class="nav nav-tabs" style="font-weight: bold">
                                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">My Pendings (<?php echo $pcount; ?>)</a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- /.row -->
                    <div class="panel-body p-0">
                        <div class="tab-pane fade active in" id="alltab">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group input-group ">
                                            <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search.." onkeyup="load_data('', 0)">
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="num_rows">
                                            <!--Show Numbers Of Rows -->
                                            <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                                        echo "selected";
                                                                    } ?>>10</option>
                                                <option value="25" <?php if ($_SESSION['maxRow'] == '25') {
                                                                        echo "selected";
                                                                    } ?>>25</option>
                                                <option value="50" <?php if ($_SESSION['maxRow'] == '50') {
                                                                        echo "selected";
                                                                    } ?>>50</option>
                                                <option value="100" <?php if ($_SESSION['maxRow'] == '100') {
                                                                        echo "selected";
                                                                    } ?>>100</option>
                                                <option value="200" <?php if ($_SESSION['maxRow'] == '200') {
                                                                        echo "selected";
                                                                    } ?>>200</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-md-4 col-sm-6 col-xs-12">
                                        <div class="pull-right">
                                            <a class="btn btn-bitbucket pull-left" onclick="window.location.reload();">
                                                <i class="fa-solid fa-arrows-rotate fa-xl"></i>
                                            </a>
                                            <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block; float:right;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <tr style=" background-color:#ADD8E6">
                                                <th class="text-center">Sl No.</th>
                                                <th class="text-center">EMD ID</th>
                                                <th class="text-center">Organisation</th>
                                                <th class="text-center">Prepared Date</th>
                                                <th class="text-center">Date</th>
                                                <th class="text-center">Amount</th>
                                                <th class="text-center">Tender No</th>
                                                <th class="text-center">State</th>
                                                <th class="text-center">Prepared By</th>
                                                <th class="text-center">Department</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Status Details</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result = "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`state_emd`, x.`dept_emd`, x.`emd_tender_no`, x.`status`, x.`stage_no`, x.`emdd_dt`, x.`emd_amnt`, x.totl_amnt, x.emd_amnt, x.emdpreprd_dt, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_emddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_emd` = s.`id` LEFT JOIN `tend_department` f ON x.`dept_emd` = f.`id` LEFT JOIN `tend_searching` t ON x.`emd_tender_no` = t.`id` WHERE (x.`status` = '2' OR x.`status` = '0') AND x.`stage_no` = '" . $pending_count[1] . "' ";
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
<!-- /#wrapper -->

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

    function load_data(current, start) {
        var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "mngemd";
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result; ?>";
        var pcount = "<?php echo $pcount; ?>";

        // Search panel section..............
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (altbsurch != '') {
            let z = altbsurch;
            let sp = z.substring(0, 3);
            if (sp == 'EMD') {
                altbsurch = z.match(/\d+/g).join('');
                query += " AND (x.id LIKE '%" + altbsurch + "%')";
            } else {
                altbsurch = z;
                query += " AND (x.`emdpreprd_dt` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch +
                    "%' OR x.`emd_amnt` LIKE '%" + altbsurch + "%' OR x.`emdd_dt` LIKE '%" + altbsurch +
                    "%' OR t.`tndrnum` LIKE '%" + altbsurch + "%' OR s.`sname` LIKE '%" + altbsurch +
                    "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR f.`department` LIKE '%" + altbsurch +
                    "%' OR x.`status` LIKE '%" + altbsurch + "%')";
            }
        }

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = "ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = "DESC";
            field = descsortfield;
        } else {
            sortby = "ORDER BY x.`id` DESC";
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'emd_id') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'emd_date') {
            query += " ORDER BY `x`.`emdpreprd_dt` ";
        }
        if (field == 'emd_dt') {
            query += " ORDER BY `x`.`emdd_dt` ";
        }
        if (field == 'orgntn') {
            query += " ORDER BY `x`.`orgnstion`";
        }
        if (field == 'emd_amount') {
            query += " ORDER BY `x`.`emd_amnt`";
        }
        if (field == 'emd_tndrno') {
            query += " ORDER BY `x`.`emd_tender_no`";
        }
        if (field == 'emd_state') {
            query += " ORDER BY `x`.`state_emd`";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'dprtmnt') {
            query += " ORDER BY `x`.`dept_emd` ";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "finance/emd_processing/get_emd_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                pcount: pcount
            },

            success: function(data) {
                var obj = jQuery.parseJSON(data);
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