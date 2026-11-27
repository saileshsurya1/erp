<?php
include('../../../auth.php');
include('../../../config.php');
include('../../../policy_function.php');
include('../../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_policy_details";
$histrytable = "fin_policy_history_details";
$status = "status";
$stage = "stage_no";
$created_by = "created_by";
$url = "master/master_policy/policy_approval.php?policy_type=pending";
$menuid = getMenuById($con, $url);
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

<title>Policy Master : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/master/master_policy/css/all_policy.css" rel="stylesheet">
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
                                                <th class="text-center" id="sl_no">Sl No.</th>
                                                <th class="text-center" id="policy">Policy</th>
                                                <th class="text-center" id="mnm_amnt">Minimum Amount</th>
                                                <th class="text-center" id="mxm_amnt">Maximum Amount</th>
                                                <th class="text-center" id="fullnme">Created By</th>
                                                <th class="text-center" id="from_date">Created On</th>
                                                <th class="text-center" id="dscrptn">Description</th>
                                                <th class="text-center" id="stts">Status</th>
                                                <th class="text-center" id="status_details">Status Details</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result1 = "SELECT x.`id`, x.`policy`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.`fullname` as raiser FROM `fin_policy_details` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.id WHERE (x.`status` = '2' OR x.`status` = '0') AND x.`stage_no`= '" . $pending_count[1] . "' ";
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

        var pgNm = "policy";
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        query = "<?php echo $result1; ?>";

        var pcount = "<?php echo $pcount; ?>";

        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.created_on, '%Y-%m-%d') LIKE '%" + altbsurch +
                "%' OR  x.`policy` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch +
                "%' OR x.`min_amount` LIKE '%" + altbsurch + "%' OR x.`max_amount` LIKE '%" + altbsurch +
                "%' OR x.`status` LIKE '%" + altbsurch + "%' OR x.`description` LIKE '%" + altbsurch + "%')";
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
            sortby = "ORDER BY x.id DESC"
        }
        if (field == 'sl_no') {
            query += " ORDER BY `x`.`id` ";
        }
        if (field == 'policy') {
            query += " ORDER BY `x`.`policy` ";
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
            query += " ORDER BY `x`.`status`";
        }
        query += sortby;
        $.ajax({
            url: "master/policy_master/get_policy_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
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