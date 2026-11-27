<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_spbgdtls";
$histrytable = "fin_spbg_enquiry_msgs";
$status = "status";
$stage = "stage_no";
$dtlsrefidcol = "spbg_id";
$created_by = "created_by";
$sub_prjvar = '';
$typefield = "";
$typevalue = "";
$url = "finance/security/spbg_processing/allspbg.php";
$menuid = getMenuById($con, $url);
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
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="button" onkeyup="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                </button>
                                            </span>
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
                                            <tr style="background-color:#ADD8E6">
                                                <th class="text-center" id="sl_no">Sl No.</th>
                                                <th class="text-center" id="spbg_no">SPBG NO.</th>
                                                <th class="text-center" id="orgntn">Organisation</th>
                                                <th class="text-center" id="spbg_pprddt">Prepared Date</th>
                                                <th class="text-center" id="spbg_rtndt">Return Date</th>
                                                <th class="text-center" id="spbgs_amnt">Amount</th>
                                                <th class="text-center" id="spbg_tndno">Tender No</th>
                                                <th class="text-center" id="spbg_stte">State</th>
                                                <th class="text-center" id="fullnme">Prepared By</th>
                                                <th class="text-center" id="spbg_dpt">Dept</th>
                                                <th class="text-center" id="status">Status</th>
                                                <th class="text-center" id="status_details">Status Details</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result = "SELECT x.`id`, x.`spbgpreprd_dt`, x.`created_on`, x.`spbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`spbg_amnt`, x.`spbg_tender_no`, x.`state_spbg`, x.`created_by`, x.`spbg_dept`, x.`status`, x.`stage_no`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_spbgdtls` x LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_spbg` = s.`id` LEFT JOIN `tend_department` f ON x.`spbg_dept` = f.`id` LEFT JOIN `tend_searching` t ON x.`spbg_tender_no` = t.`id` WHERE (x.`status` = '2' OR x.`status` = '0') AND x.`stage_no` = '" . $pending_count[1] . "' ";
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

        var pgNm = "mngspbg";
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        query = "<?php echo $result; ?>";

        var pcount = "<?php echo $pcount; ?>";

        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (altbsurch != '') {
            let z = altbsurch;
            let sp = z.substring(0, 4);
            if (sp == 'SPBG') {
                altbsurch = z.match(/\d+/g).join('');
                query += " AND (x.id LIKE '%" + altbsurch + "%')";
            } else {
                altbsurch = z;
                query += " AND (x.`spbgpreprd_dt` ='" + altbsurch + "' OR  x.`return_dt` = '" + altbsurch + "' OR x.`spbg_amnt` LIKE '%" + altbsurch + "%' OR t.`tndrnum` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR s.`sname` LIKE '%" + altbsurch + "%' OR x.`spbg_dept` LIKE '%" + altbsurch + "%' OR o.organisation LIKE '%" + altbsurch + "%' OR f.`department` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%' OR x.`spbgd_dt` LIKE '%" + altbsurch + "%' OR x.`stage_no` LIKE '%" + altbsurch + "%' OR x.`orgnstion` LIKE '%" + altbsurch + "%' OR x.`created_by` LIKE '%" + altbsurch + "%')";
            }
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
            sortby = "ORDER BY x.`id` DESC";
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'spbg_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'spbg_pprddt') {
            query += " ORDER BY `x`.`spbgpreprd_dt` ";
        }
        if (field == 'spbg_rtndt') {
            query += " ORDER BY `x`.`return_dt` ";
        }
        if (field == 'orgntn') {
            query += " ORDER BY `x`.`orgnstion`";
        }
        if (field == 'spbgs_amnt') {
            query += " ORDER BY `x`.`spbg_amnt`";
        }
        if (field == 'spbg_tndno') {
            query += " ORDER BY `x`.`spbg_tender_no`";
        }
        if (field == 'spbg_stte') {
            query += " ORDER BY `x`.`state_spbg`";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
        }
        if (field == 'spbg_dpt') {
            query += " ORDER BY `x`.`spbg_dept` ";
        }
        if (field == 'status') {
            query += " ORDER BY `x`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `x`.`id`";
        }
        query += sortby;

        $.ajax({
            url: "finance/spbg_processing/get_spbg_table_data.php",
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
                console.log(obj.tbl);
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