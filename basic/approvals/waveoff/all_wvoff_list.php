<?php
include('../../auth.php');
include('../../config.php');
include('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "prj_waveoff";
$histrytable = "prj_waveoff_history_dtls";
$status = "status";
$stage = "stage_no";
$created_by = "created_by";
$url = "wave_off/approve_waveoff.php?waveoff_type=pending";
$menuid = getMenuById($con, $url);
$sub_prjvar = "";
$typefield = "";
$typevalue = "";
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>

<title>All WaveOff : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/penalty/css/all_penalty.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<body>
    <div class="panel tabbed-panel panel-primary">
        <div class="panel-heading clearfix">
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                <ul class="nav nav-tabs">
                    <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">My Pendings (<?php echo $pcount; ?>)</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <h5 class="fw-bolder m-0 pt-1 text-center">Pending Waveoff List</h5>
            </div>
        </div>
        <div class="panel-body">
            <div class="row" id="listing_reqtab2">
                <div class="col-lg-12 col-sm-12">
                    <div class="row">
                        <div class="form-row">
                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group input-group mb-1 ml-1">
                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" onclick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                <div class="num_rows mb-1">
                                    <select class="form-control" name="state" id="maxRows" onChange="load_data('', 0)">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                        <option value="200">200</option>
                                        <option value="5000">ALL</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                <div class="input-group mb-1">
                                    <div class="input-group">
                                        <a class="btn btn-bitbucket pull-left" onclick="window.location.reload();">
                                            <i class="fa-solid fa-arrows-rotate fa-xl"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-4 col-sm-6 col-xs-12">
                                <div class="pull-right mr-1">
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
                    </div>
                </div>
                <input type="hidden" name="waveoff_type" id="waveoff_type" value="pending_tab">
                <div class="col-lg-12 table-responsive">
                    <table class="table table-striped table-bordered table-hover w-100">
                        <thead class="bg-dark" id="pro_id">
                            <tr style="background-color:#ADD8E6">
                                <th class="text-center" id="sl_no">Sl No.</th>
                                <th class="text-center" id="prty_nm">Party Type</th>
                                <th class="text-center" id="prty_type">Party Name</th>
                                <th class="text-center" id="rqst_no">Penalty Request No</th>
                                <th class="text-center" id="wvoff_clrfctn">Wave Off Clarification</th>
                                <th class="text-center" id="cost_no">Cost Center</th>
                                <th class="text-center" id="sbcost_no">Sub Cost Center</th>
                                <th class="text-center" id="bsnss_unit">Business Unit</th>
                                <th class="text-center" id="pnalty_vlue">Total Penalty Value</th>
                                <th class="text-center" id="wvoff_vlue">Waveoff Request Amount</th>
                                <th class="text-center" id="lst_dtof_wvoff">Last Date of Wave off</th>
                                <th class="text-center" id="orgnstn">Organization Name</th>
                                <th class="text-center" id="crtdby">Created By</th>
                                <th class="text-center" id="crtd_on">Created On</th>
                                <th class="text-center" id="stts">Status</th>
                                <th class="text-center" id="status_details">Status Details</th>
                                <th class="text-center">Operations</th>
                            </tr>
                        </thead>
                        <tbody id="pending_tab_data">
                            <?php
                            $result1 = "SELECT f.`id` as `mainId`, f.`pnlty_id`, f.`total_pnlty_val`, f.wvoff_rqst_amnt as wvamnt, f.wvoff_clrfctn, f.`totl_sggstd_mn_amnt`, f.`totl_sggstd_mx_amnt`, f.`created_by`, f.`status`, f.`stage_no`, f.`remark`, f.`created_on`, x.`id` as pnltyId, x.`party_name`, x.`penalty_hldr_name`, x.`order_value`, x.`organization_name`, x.`order_place_date`, x.`expctd_cmpltn_date`, x.`last_date_of_wave_off`, x.`cost_center`, x.`business_unit`, x.`sub_cost_center`, x.`request_no`, x.`penalty_for`, y1.`id`, y1.`fullname` AS raiser1, y2.`fullname` AS raiser2, z.`id`, z.`unit_name` AS bsnss_unit, a.`id`, a.`pname` AS cst_cntr, b.`id`, b.`spname` AS sbcst_cntr, c.`id`, c.`organisation` AS orgn_nm, e.`id`, e.`subtypenm` AS prtynm, s.`supplier_name`, v.`vendor_name`, t.`transport_person`, cr.`prmcontact`, fc.`prmcontnm` FROM prj_waveoff AS f LEFT JOIN `prj_penalty_dtls` AS x ON f.`pnlty_id` = x.`id` LEFT JOIN `mstr_emp` AS y1 ON f.`created_by` = y1.`id` LEFT JOIN `mstr_emp` AS y2 ON x.`penalty_hldr_name` = y2.`id` LEFT JOIN `module_bsns_unit` AS z ON x.`business_unit` = z.`id` LEFT JOIN `prj_project` AS a ON x.`cost_center` = a.`id` LEFT JOIN `prj_subproject` AS b ON x.`sub_cost_center` = b.`id` LEFT JOIN `prj_organisation` AS c ON x.`organization_name` = c.`id` LEFT JOIN `fin_grouping_subtype` AS e ON x.`party_name` = e.`id` LEFT JOIN `prj_supplier` AS s ON x.`penalty_hldr_name` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`penalty_hldr_name` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`penalty_hldr_name` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`penalty_hldr_name` = cr.`id` LEFT JOIN `fin_customers` AS fc ON x.`penalty_hldr_name` = fc.`id` WHERE (f.`status` = '2' OR f.`status` = '0') ";
                            ?>
                        </tbody>
                    </table>
                </div>
                <div id="rows_count"></div>
            </div>
        </div>
    </div>
</body>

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

        var pgNm = "wvoff";
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        query = "<?php echo $result1; ?>";

        var pcount = "<?php echo $pcount; ?>";
        var waveoff_type = $('#waveoff_type').val();
        var altbsurch = $('#altbsurch').val();
        var pcount = "<?php echo $pcount; ?>";

        if (altbsurch != '') {
            if (altbsurch.toLowerCase() === 'employee') {
                query += " AND x.`penalty_for` = 'employee' "; // Special case for Employee search
            } else {
                query += " AND (DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' " + " OR e.`subtypenm` LIKE '%" + altbsurch + "%' " + " OR x.`id` LIKE '%" + altbsurch + "%' " + " OR y1.`fullname` LIKE '%" + altbsurch + "%' " + " OR y2.`fullname` LIKE '%" + altbsurch + "%' " + " OR fc.`prmcontnm` LIKE '%" + altbsurch + "%' " + " OR s.`supplier_name` LIKE '%" + altbsurch + "%' " + " OR v.`vendor_name` LIKE '%" + altbsurch + "%' " + " OR t.`transport_person` LIKE '%" + altbsurch + "%' " + " OR cr.`prmcontact` LIKE '%" + altbsurch + "%' " + " OR x.`penalty_hldr_name` LIKE '%" + altbsurch + "%' " + " OR a.`pname` LIKE '%" + altbsurch + "%' " + " OR b.`spname` LIKE '%" + altbsurch + "%' " + " OR f.`status` LIKE '%" + altbsurch + "%' " + " OR c.`organisation` LIKE '%" + altbsurch + "%' " + " OR x.`total_pnlty_impse` LIKE '%" + altbsurch + "%' " + " OR f.`wvoff_rqst_amnt` LIKE '%" + altbsurch + "%' " + " OR f.`wvoff_clrfctn` LIKE '%" + altbsurch + "%' " + " OR z.`unit_name` LIKE '%" + altbsurch + "%' " + " OR DATE_FORMAT(x.`last_date_of_wave_off`, '%d-%m-%Y') LIKE '%" + altbsurch + "%') ";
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
            sortby = "ORDER BY f.`id` DESC"
        }
        if (field == 'sl_no') {
            query += " ORDER BY `f`.`id` ";
        }
        if (field == 'prty_nm') {
            query += " ORDER BY `x`.`party_name` ";
        }
        if (field == 'prty_type') {
            query += " ORDER BY `x`.`party_name` ";
        }
        if (field == 'rqst_no') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'wvoff_clrfctn') {
            query += " ORDER BY `f`.`id` ";
        }
        if (field == 'cost_no') {
            query += " ORDER BY `x`.`cost_center` ";
        }
        if (field == 'sbcost_no') {
            query += " ORDER BY `x`.`sub_cost_center` ";
        }
        if (field == 'bsnss_unit') {
            query += " ORDER BY `x`.`business_unit` ";
        }
        if (field == 'pnalty_vlue') {
            query += " ORDER BY `f`.`total_pnlty_val` ";
        }
        if (field == 'wvoff_vlue') {
            query += " ORDER BY `f`.`wvoff_rqst_amnt` ";
        }
        if (field == 'lst_dtof_wvoff') {
            query += " ORDER BY `x`.`last_date_of_wave_off` ";
        }
        if (field == 'orgnstn') {
            query += " ORDER BY `x`.`organization_name` ";
        }
        if (field == 'crtdby') {
            query += " ORDER BY `f`.`created_by` ";
        }
        if (field == 'crtd_on') {
            query += " ORDER BY `f`.`created_on` ";
        }
        if (field == 'stts') {
            query += " ORDER BY `f`.`status`";
        }
        if (field == 'status_details') {
            query += " ORDER BY `f`.`id`";
        }
        query += sortby;
        $.ajax({
            url: "waveoff/get_wvoff_approval_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                pcount: pcount,
                waveoff_type: waveoff_type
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