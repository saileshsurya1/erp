<?php
include('../../../../auth.php');
include('../../../../config.php');
include('../../../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "leg_crt_witness";
$histrytable = "leg_crt_wtnss_history_dtls";
$field = "status";
$field2 = "stage_no";
$created_by = "created_by";
$url = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
$menuid = getMenuById($con, $url);
$sub_prjvar = '';
$typefield = "";
$typevalue = "";
$dtlsrefidcol = "crt_wtnss_id";
$dtlsapprovercol = "created_by";
$dtlsstatuscol = "check_status";
$tblid = "id";
$amntfield = '';
$stageColNmHistory = "stage_no";
$pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>

<title>Create Court : Suryam Group</title>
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
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="200">200</option>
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
                                                <th class="text-center" id="cs_no">Case Number</th>
                                                <th class="text-center" id="cs_id">Case Id</th>
                                                <th class="text-center" id="cs_type">Case Type</th>
                                                <th class="text-center" id="state">State</th>
                                                <th class="text-center" id="court">Court</th>
                                                <th class="text-center" id="party_name">Party Name</th>
                                                <th class="text-center" id="assgn_lwyr">Assign Lawyer</th>
                                                <th class="text-center" id="regd_dt">Registration Date</th>
                                                <th class="text-center" id="fullnme">Created By</th>
                                                <th class="text-center" id="from_date">Created On</th>
                                                <th class="text-center" id="stts">Status</th>
                                                <th class="text-center" id="status_details">Status Details</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result1 = "SELECT DISTINCT x.*, y.`fullname` AS raiser, a.`id` as csid, a.`case_no`, a.`case_id`, a.`case_typ_id`, a.`state_id`, a.`court_id`, a.`regd_date`, a.`assign_lawyer_id`, b.`id` as stid, b.`sname`, c.`id` as cstpid, c.`case_type`, d.`id` as crtid, d.`court_name`, e.`id` as prtyid, e.`party_name`, f.`id` AS lawyer_id, f.`lawyer_name` FROM `leg_crt_witness` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.`id` LEFT JOIN `leg_create_case_dtl` a ON x.`cs_no` = a.`id` LEFT JOIN `prj_state` b ON a.`state_id` = b.`id` LEFT JOIN `leg_case_type` c ON a.`case_typ_id` = c.`id` LEFT JOIN `leg_create_court` d ON a.`court_id` = d.`id` LEFT JOIN `leg_create_party` e ON x.`party_nm` = e.`id` LEFT JOIN `leg_create_lawyer` f ON a.`assign_lawyer_id` = f.`id` WHERE (x.`status` = '2' OR x.`status` = '0') ";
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

        var pgNm = "apprv_wtnss";
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        query = "<?php echo $result1; ?>";

        var pcount = "<?php echo $pcount; ?>";
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR a.`case_no` LIKE '%" + altbsurch + "%' OR a.`case_id` LIKE '%" + altbsurch + "%' OR a.`case_typ_id` LIKE '%" + altbsurch + "%' OR a.`state_id` LIKE '%" + altbsurch + "%' OR a.`court_id` LIKE '%" + altbsurch + "%' OR a.`regd_date` LIKE '%" + altbsurch + "%' OR a.`assign_lawyer_id` LIKE '%" + altbsurch + "%'  OR b.`sname` LIKE '%" + altbsurch + "%' OR c.`case_type` LIKE '%" + altbsurch + "%' OR d.`court_name` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR e.`party_name` LIKE '%" + altbsurch + "%' OR f.`lawyer_name` LIKE '%" + altbsurch + "%' OR x.`status` LIKE '%" + altbsurch + "%')";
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
        if (field == 'cs_no') {
            query += " ORDER BY `a`.`case_no` ";
        }
        if (field == 'cs_id') {
            query += " ORDER BY `a`.`case_id` ";
        }
        if (field == 'cs_type') {
            query += " ORDER BY `c`.`case_type` ";
        }
        if (field == 'state') {
            query += " ORDER BY b.`sname` ";
        }
        if (field == 'court') {
            query += " ORDER BY `d`.`court_name` ";
        }
        if (field == 'party_name') {
            query += " ORDER BY `e`.`party_name` ";
        }
        if (field == 'assgn_lwyr') {
            query += " ORDER BY `f`.`lawyer_name` ";
        }
        if (field == 'regd_dt') {
            query += " ORDER BY `a`.`regd_date` ";
        }
        if (field == 'fullnme') {
            query += " ORDER BY `x`.`created_by` ";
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
            url: "master/legal/create_witness/get_wtnss_apprvl_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start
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