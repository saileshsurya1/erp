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
$dtlsstatuscol = "check_status";
$tblid = 'id';
$url = "finance/security/allspbg.php";
$menuid = getMenuById($con, $url);
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar = '', $crt_empid = '', $historytable = '', $typefield = "", $typevalue = "", $histrytable, $dtlsrefidcol, $created_by, $dtlsstatuscol, $tblid);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">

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
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-2">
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
                                    </div>
                                </div>
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <tr style=" background-color:#ADD8E6">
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
                                            $result = "SELECT x.`id`, x.`spbgpreprd_dt`, x.`created_on`, x.`spbgd_dt`, x.`return_dt`, x.`orgnstion`, x.`spbg_amnt`, x.`spbg_tender_no`, x.`state_spbg`, x.`created_by`, x.`spbg_dept`, x.`status`, x.`stage_no`, m.`fullname` as raiser, o.`organisation` as orgn, s.`sname` as stte, f.`department` as dptmnt, t.`tndrnum` as tndrnm FROM `fin_spbgdtls` x LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN `prj_organisation` o ON x.`orgnstion` = o.`id` LEFT JOIN `prj_state` s ON x.`state_spbg` = s.`id` LEFT JOIN `tend_department` f ON x.`spbg_dept` = f.`id` LEFT JOIN `tend_searching` t ON x.`spbg_tender_no` = t.`id` WHERE (x.`status` = '2' OR x.`status` = '0') AND x.`stage_no` = '" . $pending_count[1] . "'";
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

        //alert(query);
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
            sortby = " ORDER BY x.`id` ASC";
        }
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

    });
</script>