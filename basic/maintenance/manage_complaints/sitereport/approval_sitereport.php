<?php
require_once('../../../auth.php'); 
require_once('../../../config.php'); 
require_once('../../../new_header.php');
include_once('../../../approvalmatrixfunction.php');
?>
<title>Site Report Approval List</title>
<?php
$menulink_url = 'maintenance/manage_complaints/sitereport/approval_sitereport.php';
$menuid = getMenuById($con, $menulink_url);
$sessionid = $_SESSION['ERP_SESS_ID'];
?>

<style type="text/css">
.toggles {
    display: flex;
    flex-direction: column;
    position: absolute;
    background: #efefef;
    min-width: 200px;
    padding: 10px 20px;
    border-radius: 10px;
    right: 0;
    box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
}
.table_column_filter {
    right: 0;
    padding: 0;
    box-shadow: unset;
    border: unset;
    top: 60px;
    position: absolute;
    z-index: 9999;
    display: none;
}
.table_column_filter.open {
    display: block;
}
#listing_tableID th.actv,
#listing_tableID td.actv {
    display: table-cell;
}
.table_column_filter .toggles input {
    margin: 0;
    margin-right: 10px;
}
.table_column_filter .toggles span {
    font-size: 12px;
}
.pagination > li {
    float: left;
    list-style-type: none;
    cursor: pointer;
}
@media (min-width: 320px) and (max-width: 480px) {
    #listing_tableID thead {
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
    }
    .top-sec {
        margin-top: 30%;
    }
}
.side {
    display: flex;
    justify-content: flex-end;
}
th#act {
    width: 7%;
}
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">Site Report Approval List</h4>
            </div>
        </div>
        <div class="row">
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>

            <div class="col-lg-12 col-md-12">
                <div class="panel tabbed-panel panel-info mt-1">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                            <?php
                            $val_tab_list = isset($_GET['tab_list']) ? $_GET['tab_list'] : '';

                            $acive_class  = '';
                            $acive_class3 = '';
                            $acive_class5 = '';

                            if ($val_tab_list != '') {
                                if ($val_tab_list == 'recheck_tab') {
                                    $acive_class3 = 'active';
                                } else if ($val_tab_list == 'hold_tab') {
                                    $acive_class5 = 'active';
                                }
                            } else {
                                $acive_class = 'active';
                            }

                            // Pending count using approval matrix function
                            $table             = 'main_sitereports';
                            $tblid             = 'id';
                            $field             = 'apprv_status';
                            $field2            = 'apprv_stage';
                            $created_by        = 'empid';
                            $historytable      = 'main_sitereports_history';
                            $dtlsrefidcol      = 'sitereport_id';
                            $dtlsapprovercol   = 'approve_by';
                            $dtlsstatuscol     = 'status';
                            $stageColNmHistory = 'apvl_stage';
                            $typefield         = '';
                            $typevalue         = '';
                            $amntfield         = '';
                            $historytable12    = 'main_sitereports_history';
                            $sub_prjvar        = 'sub_proj';
                            $orgnid            = '';
                            $group_id          = 'group_id';

                            $pending_count = gettotal_pendingcount(
                                $con,
                                $table,
                                $field,
                                $field2,
                                $menuid,
                                $sub_prjvar,
                                $created_by,
                                $historytable,
                                $typefield,
                                $typevalue,
                                $historytable12,
                                $dtlsrefidcol,
                                $dtlsapprovercol,
                                $dtlsstatuscol,
                                $tblid,
                                $amntfield,
                                $stageColNmHistory,
                                $orgnid,
                                $group_id
                            );

                            $pend_cunt = ($pending_count[0] > 0) ? $pending_count[0] : 0;

                            $rechk_cunt = mysqli_query($con, "SELECT h.sitereport_id
                                FROM main_sitereports_history h
                                INNER JOIN main_sitereports m ON h.sitereport_id = m.id
                                WHERE m.apprv_status = '3'
                                  AND h.approve_by = '$sessionid'
                                  AND m.status = '1'
                                  AND m.complaint_status = '5'
                                GROUP BY h.sitereport_id");

                            $hold_cunt = mysqli_query($con, "SELECT h.sitereport_id
                                FROM main_sitereports_history h
                                INNER JOIN main_sitereports m ON h.sitereport_id = m.id
                                WHERE m.apprv_status = '4'
                                  AND h.approve_by = '$sessionid'
                                  AND m.status = '1'
                                  AND m.complaint_status = '5'
                                GROUP BY h.sitereport_id");
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="<?= $acive_class ?>">
                                    <a href="approval_sitereport.php">Pending <span id="pending_tab" class="badge badge-light"><?= $pend_cunt; ?></span></a>
                                </li>
                                <li class="<?= $acive_class3 ?>">
                                    <a href="approval_sitereport.php?tab_list=recheck_tab">Recheck <span id="recheck_tab" class="badge badge-light"><?= $rechk_cunt->num_rows; ?></span></a>
                                </li>
                                <li class="<?= $acive_class5 ?>">
                                    <a href="approval_sitereport.php?tab_list=hold_tab">Hold <span id="hold_tab" class="badge badge-light"><?= $hold_cunt->num_rows; ?></span></a>
                                </li>
                            </ul>
                            <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid; ?>">
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <span>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="download_excelpdf(2)"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content">
                        <div class="panel-heading clearfix p-0">
                            <div class="form-row">

                                <!-- Org Filter -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="orgid" id="orgid" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                            $getorg = mysqli_query($con, "SELECT DISTINCT y.id, y.organisation FROM main_sitereports x LEFT JOIN prj_organisation y ON x.orgid = y.id WHERE x.status = '1' AND x.complaint_status='5' AND y.organisation != '' ORDER BY y.organisation ASC");
                                            echo "<option value=''>--Select Organisation--</option>";
                                            while ($ftch_org = $getorg->fetch_object()) {
                                                echo "<option value='" . $ftch_org->id . "'>" . $ftch_org->organisation . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Project -->
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="p_id" id="p_id" class="form-control select2" onchange="load_data('',0),getSubProject();">
                                            <?php
                                            $getprj = mysqli_query($con, "SELECT DISTINCT y.id, y.pname
                                                FROM main_sitereports x
                                                LEFT JOIN prj_project y ON x.costcent = y.id
                                                WHERE x.status = '1' AND x.complaint_status = '5' AND y.pname != ''
                                                ORDER BY y.pname ASC");
                                            echo "<option value=''>--Select Project--</option>";
                                            if ($getprj->num_rows > 0) {
                                                while ($ftch_prj = $getprj->fetch_object()) {
                                                    echo "<option value='" . $ftch_prj->id . "'>" . $ftch_prj->pname . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Sub Project -->
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="sub_id" id="sub_id" class="form-control select2" onchange="load_data('',0);">
                                            <option value="">--Select Sub Project--</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Ticket Number -->
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="ticket_num" id="ticket_num" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                            $getticket = mysqli_query($con, "SELECT DISTINCT ticket_number
                                                FROM main_sitereports
                                                WHERE status = '1' AND complaint_status = '5'
                                                ORDER BY ticket_number ASC");
                                            echo "<option value=''>--Select Ticket No--</option>";
                                            if ($getticket->num_rows > 0) {
                                                while ($ftch_tkt = $getticket->fetch_object()) {
                                                    echo "<option value='" . $ftch_tkt->ticket_number . "'>" . $ftch_tkt->ticket_number . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- ✅ NEW: Report ID search -->
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="text" name="report_id_search" id="report_id_search"
                                               class="form-control" placeholder="Search Report ID..."
                                               onkeyup="load_data('',0);" autocomplete="off">
                                    </div>
                                </div>

                                <!-- Reported By (dropdown) -->
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="created_id" id="created_id" class="form-control select2" onchange="load_data('',0);">
                                            <option value="">--Reported By--</option>
                                            <?php echo getallEmployeeselectOption($con); ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- ✅ NEW: Reported By name text search -->
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <input type="text" name="reported_by_search" id="reported_by_search"
                                               class="form-control" placeholder="Search Reported By..."
                                               onkeyup="load_data('',0);" autocomplete="off">
                                    </div>
                                </div>

                                <!-- Approval Status -->
                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="sts" id="sts" class="form-control" onchange="load_data('',0);">
                                            <option value="">--Select Status--</option>
                                            <option value="0">Pending</option>
                                            <option value="1">Approved</option>
                                            <option value="6">Rejected</option>
                                            <option value="3">Recheck</option>
                                            <option value="4">Hold</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- From Date -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="date" name="from_date" class="form-control" id="from_date" value="" placeholder="From Date" autocomplete="off" onblur="load_data('',0)">
                                    </div>
                                </div>

                                <!-- To Date -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="date" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" autocomplete="off" onblur="load_data('',0)">
                                    </div>
                                </div>

                                <!-- Rows per page -->
                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                    <div class="num_rows mb-1">
                                        <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="5000">Show ALL Rows</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Refresh + Column Filter -->
                                <div class="col-lg-2 col-md-10 col-sm-3 col-xs-6">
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

                    <div class="panel-body p-0" id="resultDetails">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="tab-info-1">
                                <div class="table-responsive">
                                    <table class="table table-bordered w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center">SL.No</th>
                                                <th id="m.unique_id" class="text-center sorting">Report ID</th>
                                                <th id="m.ticket_number" class="text-center sorting">Ticket Number</th>
                                                <th id="a.organisation" class="text-center sorting">Organisation Name</th>
                                                <th id="p.pname" class="text-center sorting">Project</th>
                                                <th id="sp.spname" class="text-center sorting">Sub Project</th>
                                                <th id="m.empfname" class="text-center sorting">Reported By</th>
                                                <th id="m.created_on" class="text-center sorting">Report Date & Time</th>
                                                <th id="m.apprv_status" class="text-center sorting">Status</th>
                                                <th class="text-center">Status With</th>
                                                <th class="text-center">Stage Remark</th>
                                                <th class="text-center">Action</th>
                                                <input type="hidden" id="col" name="col" value="">
                                                <input type="hidden" id="ord" name="ord" value="desc">
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="rows_count"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../../new_footer.php'); ?>

<script>
$(function() {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>

<script>
// Table column filter dynamic
$(document).ready(function() {
    let th = $('#listing_tableID th').map(function() {
        return $(this).text();
    }).get();

    $('.table_column_filter .toggles').append(
        $.map(th, function(ele) {
            return `<label><input type="checkbox" value="${ele}"><span>${ele}</span></label>`;
        }).join('')
    );

    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    let $form = $('.table_column_filter .toggles :checkbox');

    function toggleColumn(event) {
        let value  = event.target.value;
        let status = event.target.checked;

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
</script>

<script>
$('#listing_tableID th.sorting').on("click", function() {
    var col = $('#col').val();
    var ord = $('#ord').val();

    if (col == "") {
        $('#listing_tableID th').removeClass('desc asc');
        $(this).addClass('asc');
        var col = $(this).attr("id");
        var ord = "asc";
        $('#col').val(col);
        $('#ord').val(ord);
    } else {
        if ($(this).hasClass('asc')) {
            $('#listing_tableID th').removeClass('desc asc');
            $(this).addClass('desc');
            var col = $(this).attr("id");
            var ord = "desc";
            $('#col').val(col);
            $('#ord').val(ord);
        } else {
            $('#listing_tableID th').removeClass('desc asc');
            $(this).addClass('asc');
            var col = $(this).attr("id");
            var ord = "asc";
            $('#col').val(col);
            $('#ord').val(ord);
        }
    }
    load_data();
});

function load_data(current, start) {
    var limit             = $('#maxRows').val();
    var orgid             = $('#orgid').val();
    var p_id              = $('#p_id').val();
    var sub_id            = $('#sub_id').val();
    var ticket_num        = $('#ticket_num').val();
    var report_id_search  = $('#report_id_search').val();   // ✅ NEW
    var reported_by_search= $('#reported_by_search').val(); // ✅ NEW
    var created_id        = $('#created_id').val();
    var sts               = $('#sts').val();
    var col               = $('#col').val();
    var ord               = $('#ord').val();
    var tab_listdata      = "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo ''; } ?>";
    var menuid            = $('#menuid').val();
    var pg_type           = tab_listdata ? 'all' : 'pending';

    var from_dt = $('#from_date').val().replace(/-/g, '/');
    if (from_dt) {
        var parts = from_dt.split('/');
        from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
    }
    var to_dt = $('#to_date').val().replace(/-/g, '/');
    if (to_dt) {
        var parts = to_dt.split('/');
        to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
    }
    $.ajax({
        url: "approval_sitereport_ajax.php",
        method: "POST",
        data: {
            action:              "approval_sitereport_ajax",
            page:                current,
            limit:               limit,
            start:               start,
            orgid:               orgid,
            p_id:                p_id,
            sub_id:              sub_id,
            ticket_num:          ticket_num,
            report_id_search:    report_id_search,    // ✅ NEW
            reported_by_search:  reported_by_search,  // ✅ NEW
            created_id:          created_id,
            sts:                 sts,
            col:                 col,
            ord:                 ord,
            from_dt:             from_dt,
            to_dt:               to_dt,
            tab_listdata:        tab_listdata,
            menuid:              menuid,
            pg_type:             pg_type
        },
        success: function(data) {
            var obj = jQuery.parseJSON(data);
            $('#listing_tableID tbody').html(obj['tbl']);
            $('#rows_count').html(obj['pgHtml']);
        }
    });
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

<script>
$(document).ready(function() {
    getSubProject();
});

function getSubProject() {
    var p_id = $("#p_id").val();
    $("#sub_id").val('');
    $.ajax({
        url: "getSubproject_ajax.php",
        method: "POST",
        data: { p_id: p_id },
        dataType: "html",
        success: function(data) {
            $("#sub_id").html(data);
        }
    });
}
</script>

<script>
// ✅ FIX: Use window.location.href instead of window.open so Excel downloads directly
function download_excelpdf(option) {
    var orgid              = $('#orgid').val();
    var p_id               = $('#p_id').val();
    var sub_id             = $('#sub_id').val();
    var ticket_num         = $('#ticket_num').val();
    var report_id_search   = $('#report_id_search').val();
    var reported_by_search = $('#reported_by_search').val();
    var created_id         = $('#created_id').val();
    var searchall          = '';
    var menuid             = $('#menuid').val();
    var sts                = $('#sts').val();
    var tab_listdata       = "<?php if(isset($_GET['tab_list'])){ echo $val_tab_list; }else{ echo ''; } ?>";
    var from_dt            = $('#from_date').val();
    var to_dt              = $('#to_date').val();

    var params = "?action=all_list_dtls"
        + "&orgid="               + encodeURIComponent(orgid)
        + "&p_id="                + encodeURIComponent(p_id)
        + "&sub_id="              + encodeURIComponent(sub_id)
        + "&ticket_num="          + encodeURIComponent(ticket_num)
        + "&report_id_search="    + encodeURIComponent(report_id_search)
        + "&reported_by_search="  + encodeURIComponent(reported_by_search)
        + "&created_id="          + encodeURIComponent(created_id)
        + "&searchall="           + encodeURIComponent(searchall)
        + "&from_dt="             + encodeURIComponent(from_dt)
        + "&to_dt="               + encodeURIComponent(to_dt)
        + "&sts="                 + encodeURIComponent(sts)
        + "&tab_listdata="        + encodeURIComponent(tab_listdata)
        + "&menuid="              + encodeURIComponent(menuid);

    if (option == 1) {
        // PDF — new tab is fine for PDF preview/download
        window.open("approval_sitereport_pdf.php" + params, '_blank');
    }
    if (option == 2) {
        // ✅ FIX: use location.href so the browser triggers a file download instead of opening a tab
        window.location.href = "approval_sitereport_excel.php" + params;
    }
}
</script>

<script>
<?php if(isset($_SESSION['msg'])): ?>
    swal({
        title: "Success",
        text: "<?php echo $_SESSION['msg']; ?>",
        icon: "success",
        button: "OK",
    }).then(() => {
        <?php unset($_SESSION['msg']); ?>
    });
<?php endif; ?>

<?php if(isset($_SESSION['existmsg'])): ?>
    swal({
        title: "Error",
        text: "<?php echo $_SESSION['existmsg']; ?>",
        icon: "error",
        button: "OK",
    }).then(() => {
        <?php unset($_SESSION['existmsg']); ?>
    });
<?php endif; ?>

$(document).ready(function() {
    const today = new Date().toISOString().split('T')[0];
    $('#from_date, #to_date').attr('max', today);

    $('#from_date').on('change', function() {
        const from = $(this).val();
        $('#to_date').attr('min', from);
        const to = $('#to_date').val();
        if (!to) { $('#to_date').val(from); }
        if (to && from > to) { $('#to_date').val(''); }
    });

    $('#to_date').on('change', function() {
        const to = $(this).val();
        $('#from_date').attr('max', to);
        const from = $('#from_date').val();
        if (from && to < from) { $('#from_date').val(''); }
    });
});
</script>