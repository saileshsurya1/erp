<?php
require_once('../auth.php');
require_once('../config.php');
require_once('../new_header.php');
?>
<title> Project Credit Limit Report : Suryam Group</title>
<?php
$sessionid    = $_SESSION['ERP_SESS_ID'];

$val_tab_list = $_GET['tab_list'];
if ($val_tab_list != '') {
    if ($val_tab_list == 'live_tab') $acive_class1 = 'active';
    else $acive_class1 = '';
} else {
    $acive_class = 'active';
}

$firdt = date('d-m-Y');
$firdts = date('01-m-Y', strtotime($firdt));

//$all   = mysqli_query($con, "SELECT p.`id` FROM `prj_project` p WHERE p.`status` ='1' AND p.`ptype` IN ('EPC','RESCO','Powerplant')");
$all   = mysqli_query($con, "SELECT p.`id` FROM `prj_project` p WHERE p.`status` ='1'");
$tot_all = mysqli_num_rows($all);

?>

<style>
    .table-responsive {
        max-height: calc(100vh - 150px);
        overflow-x: auto;
        overflow-y: auto;
        width: 100%;
        position: relative;
    }

    /* Show both horizontal and vertical scrollbars */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
        /* Horizontal scrollbar */
        width: 8px;
        /* Vertical scrollbar */
        background: #f1f1f1;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    /* Sticky header for table */
    .table-responsive thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background-color: #e1e0e0;
    }

    #listing_tab {
        width: 100%;
        table-layout: auto;
    }

    .table td,
    .table th {
        padding: 8px;
        text-align: center;
    }

    @media (max-width: 768px) {
        #listing_tab {
            display: table;
        }

        #listing_tab th,
        #listing_tab td {
            display: table-cell;
        }
    }

    @media (max-width: 480px) {
        .table-responsive {
            overflow-x: auto;
        }
    }

    .side {
        display: flex;
        justify-content: flex-end;
    }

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
        max-height: 287px;
        overflow: auto;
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

    #showledgerstmtdiv {
        max-height: 400px;
        overflow-y: auto;
    }

    #showledgerstmtdiv thead th {
        position: sticky;
        top: 0;
        background: #8fa1c4;
        color: white;
        z-index: 10;
    }

    #showledgerstmtdiv tfoot th {
        position: sticky;
        bottom: 0;
        background: #f0f8ff;
        z-index: 2;
    }

    #loader {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.6);
        /* Overlay */
        z-index: 99999;
        cursor: wait;
    }

    #loader .spinner {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 50px;
        height: 50px;
        margin-top: -25px;
        margin-left: -25px;
        border: 5px solid #f3f3f3;
        border-top: 5px solid #007bff;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                <h4 class="alert-success my-1 p-1 text-center">Project Wise Ledger Report</h4>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 px-2">
                            <ul class="nav nav-tabs" id="tab">
                                <li class="<?= $acive_class ?>">
                                    <a href="index.php" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a>
                                </li>
                            </ul>
                            <input type="hidden" name="menuid" id="menuid" value="<?php //echo $menuid;
                                                                                    ?>"> <!--menu-->
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 px-2 text-center">
                            <!-- <p class="mb-0 text-white bg-primary p-2 text-center">
                                   <strong>Note :- </strong> Only EPC, RESCO, and Powerplant type projects are being displayed.
                                </p> -->
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 ">
                            <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excel(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excel(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>
                    <!--...... table.... -->
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <!-- <form class="" name="search" method="get" action=""> -->
                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="from_date" class="form-control " id="from_date" placeholder="From Date" onchange="load_data('',0)" value="<?php echo date('Y-m-d', strtotime($firdts)); ?>">
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="to_date" class="form-control" id="to_date" placeholder="To Date" onchange="load_data('',0)" value="<?php echo date('Y-m-d', strtotime($firdt)); ?>">
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="orgid" id="orgid" class="form-control select2" onchange="onOrgChange()">
                                                    <?php
                                                    $getorg = mysqli_query($con, "SELECT `id`,`organisation` FROM `prj_organisation` WHERE `status`='1' ORDER BY organisation ASC");
                                                    echo "<option value=''>-- Organisation --</option>";
                                                    if ($getorg->num_rows > 0) {
                                                        while ($ftch_org = $getorg->fetch_object()) {
                                                            echo "<option value='" . $ftch_org->id . "'>" . $ftch_org->organisation . "</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12" id="prj_type_wrap" style="display:none;">
                                            <div class="form-group mb-1">
                                                <select class="form-control" name="prj_type" id="prj_type" onChange="onPtypeChange()">
                                                    <option value="">-- Project Type --</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12" id="prjId_wrap" style="display:none;">
                                            <div class="form-group mb-1">
                                                <select name="prjId" class="form-control select2" id="prjId" onChange="load_data('', 0)">
                                                    <option value="">-- Project Name --</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="num_rows mb-1">
                                                <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                    <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                                            echo "selected";
                                                                        } ?>>10
                                                    </option>
                                                    <option value="25" <?php if ($_SESSION['maxRow'] == '25') {
                                                                            echo "selected";
                                                                        } ?>>25
                                                    </option>
                                                    <option value="50" <?php if ($_SESSION['maxRow'] == '50') {
                                                                            echo "selected";
                                                                        } ?>>50
                                                    </option>
                                                    <option value="100" <?php if ($_SESSION['maxRow'] == '100') {
                                                                            echo "selected";
                                                                        } ?>>100
                                                    </option>
                                                    <option value="200" <?php if ($_SESSION['maxRow'] == '200') {
                                                                            echo "selected";
                                                                        } ?>>200
                                                    </option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                 <a class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                    <i class="fa-duotone fa-arrows-rotate"></i>
                                                </a>
                                            </div>
                                        </div>



                                    </div>
                                    <!-- </form> -->
                                </div>
                            </div>
                            <div class="panel-body p-0" id="resultDetails">
                                <div class="tab-content">
                                    <div class="tab-pane fade active in" id="tab-info-1">
                                        <div class="table-responsive">
                                            <table class="table table-bordered w-100" id="listing_tab">
                                                <thead class="bg-dark">
                                                    <tr>
                                                        <th class="text-center">Sl. No.</th>
                                                        <th id="p.pname" class="text-center sorting">Project Name</th>
                                                        <th id="p.ptype" class="text-center sorting">Project Type</th>
                                                        <th id="o.organisation" class="text-center sorting">Organization</th>
                                                        <th id="prjVal" class="text-center sorting">Project Value</th>
                                                        <th id="p.pname" class="text-center sorting">Openeing Balance</th>
                                                        <th id="p.pname" class="text-center sorting">Total Debit / Paid Amount</th>
                                                        <th id="p.pname" class="text-center sorting">Total Credit / Collection</th>
                                                        <th id="p.pname" class="text-center sorting">Closing Balance</th>
                                                        <input type="hidden" id="col" name="col" value="">
                                                        <input type="hidden" id="ord" name="ord" value="desc">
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
        </div>
    </section>
    <div id="loader">
        <div class="spinner"></div>
    </div>
</div>
<!-- /#page-wrapper -->
<div class="modal fade" id="paidModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center">Project Payment Details</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="paidModalBody">
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="sourceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-center" id="source_wise_dtls">Source Wise Details</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body" id="sourceModalBody">
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="dtlsModal" tabindex="-1">
    <div class="modal-dialog modal-lg" style='width: 80%;'>
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title text-center" id="headermodelDtls"></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="dtlsModalBody">
            </div>
        </div>
    </div>
</div>
<!----Paid Amount ---->
<div class="modal fade" id="myModal69" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
                <h4 class="modal-title" id="invdtlmodhead3">Vendor Invoice Note Details</h4>
            </div>
            <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php require_once('../new_footer.php'); ?>
<script>
    //tooltip mouseover PDF / xsl
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });

    $(document).ready(function() {
        load_data();
        //$('#listing_tab th').addClass('sorting');            

    });
</script>
<script>
    $('#listing_tab th.sorting').on("click", function() {
        var col = $('#col').val();
        var ord = $('#ord').val();
        if (col == "") {
            // Reset sorting classes for all headers
            $('#listing_tab th').removeClass('desc asc');
            // Add ascending class to the clicked header
            $(this).addClass('asc');
            // Set column and order values
            var col = $(this).attr("id");
            var ord = "asc";
            $('#col').val(col);
            $('#ord').val(ord);
        } else {
            if ($(this).hasClass('asc')) {
                // Reset sorting classes for all headers
                $('#listing_tab th').removeClass('desc asc');
                // Add descending class to the clicked header
                $(this).addClass('desc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "desc";
                $('#col').val(col);
                $('#ord').val(ord);
            } else {
                // Reset sorting classes for all headers
                $('#listing_tab th').removeClass('desc asc');
                // Add ascending class to the clicked header
                $(this).addClass('asc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "asc";
                $('#col').val(col);
                $('#ord').val(ord);
            }
        }
        load_data();
    });


    function load_data(current, start) {
        var limit = $('#maxRows').val();
        var orgid = $('#orgid').val();
        var prjId = $('#prjId').val();
        var prj_type = $('#prj_type').val();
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

        // alert("From Date: " + from_dt + "\nTo Date: " + to_dt); // Debugging alert

        $.ajax({
            url: "projectwise_ledger_list_ajax.php",
            method: "POST",
            data: {
                action: "list_dtls",
                page: current,
                limit: limit,
                start: start,
                from_dt: from_dt,
                to_dt: to_dt,
                orgid: orgid,
                prjId: prjId,
                prj_type: prj_type
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('#listing_tab tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                fetch_projectBalances(from_dt, to_dt);
            }
        });
    }

    function fetch_projectBalances(from_dt, to_dt) {
        $('[id^="DRCRbalance_"]').each(function() {
            const $balanceEl = $(this);
            const id = $balanceEl.attr('id');
            const projectId = id.split('_')[1];

            // ---- existing closing balance / debit / credit call (UNCHANGED) ----
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/getcrdrbalance.php",
                type: "POST",
                data: {
                    action: 'getProjectReportValueNew',
                    p_id: projectId,
                    from_dt: from_dt,
                    to_dt: to_dt
                },
                success: function(res) {
                    let parsedResponse;
                    try {
                        parsedResponse = JSON.parse(res);
                    } catch (e) {
                        $(`#DRCRbalance_${projectId}`).html('0');
                        $(`.paid_${projectId}`).html('0');
                        $(`.collection_${projectId}`).html('0');
                        return;
                    }
                    const balance_sw = parsedResponse.totals.sprjWiseDRCRBalance_sw ?? 0;
                    const paid = parsedResponse.totals.A_ApprovedAssignment ?? '0';
                    const collection = parsedResponse.ProjectDtls.totalCollAmt ?? '0';

                    $balanceEl.html(`<b style="color:blue; cursor:pointer" data-toggle="tooltip" title="(Total Amount Paid – Total Collection)">${balance_sw}</b>`);
                    $(`.paid_${projectId}`).html(`<b style="color:brown">${paid.toFixed(2)}</b>`);
                    $(`.collection_${projectId}`).html(`<b style="color:green">${collection.toFixed(2)}</b>`);
                },
                error: function() {
                    $(`#DRCRbalance_${projectId}`).html('0');
                    $(`.paid_${projectId}`).html('0');
                    $(`.collection_${projectId}`).html('0');
                }
            });

            // ---- NEW: opening balance = everything before the selected from_dt ----
            if (from_dt) {
                const openingToDt = getPreviousDate(from_dt);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/getcrdrbalance.php",
                    type: "POST",
                    data: {
                        action: 'getProjectReportValueNew',
                        p_id: projectId,
                        from_dt: '2000-01-01',
                        to_dt: openingToDt
                    },
                    success: function(res) {
                        let parsedResponse;
                        try {
                            parsedResponse = JSON.parse(res);
                        } catch (e) {
                            $(`#openBal_${projectId}`).data('ob', 0).html('0');
                            return;
                        }
                        const opening_sw = parsedResponse.totals.sprjWiseDRCRBalance_sw ?? 0;
                        $(`#openBal_${projectId}`).data('ob', opening_sw).html(`<b>${opening_sw}</b>`);
                    },
                    error: function() {
                        $(`#openBal_${projectId}`).data('ob', 0).html('0');
                    }
                });
            } else {
                $(`#openBal_${projectId}`).data('ob', 0).html('0');
            }
        });
    }

    // yyyy-mm-dd -> (yyyy-mm-dd - 1 day)
    function getPreviousDate(dateStr) {
        const d = new Date(dateStr);
        d.setDate(d.getDate() - 1);
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
    }



    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    function onOrgChange() {
        var orgid = $('#orgid').val();

        // reset dependent filters
        $('#prj_type').html('<option value="">-- Project Type --</option>');
        $('#prjId').html('<option value="">-- Project Name --</option>');
        $('#prjId_wrap').hide();
        $('#prj_type_wrap').hide();

        if (orgid) {
            $.ajax({
                url: "projectwise_ledger_list_ajax.php",
                method: "POST",
                data: {
                    action: "get_ptypes",
                    orgid: orgid
                },
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('#prj_type').html(obj['options']);
                    $('#prj_type_wrap').show();
                }
            });
        }
        load_data('', 0);
    }

    function onPtypeChange() {
        var orgid = $('#orgid').val();
        var prj_type = $('#prj_type').val();

        $('#prjId').html('<option value="">-- Project Name --</option>');
        $('#prjId_wrap').hide();

        if (prj_type) {
            $.ajax({
                url: "projectwise_ledger_list_ajax.php",
                method: "POST",
                data: {
                    action: "get_pnames",
                    orgid: orgid,
                    prj_type: prj_type
                },
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('#prjId').html(obj['options']);
                    $('#prjId_wrap').show();
                }
            });
        }
        load_data('', 0);
    }


    var ledgerCtx = {};

    function openSubPrjpup(projectId, projectNm, total_projectval, action_type, from_dt, to_dt, page) {
        page = page || 1;
        let ob_balance = $(`#openBal_${projectId}`).text().trim();

        ledgerCtx = {
            projectId,
            projectNm,
            total_projectval,
            action_type,
            from_dt,
            to_dt
        };

        $('#dtlsModal').modal('show');
        let action = "";

        if (action_type === 'prjLedger_details') {
            action = "get_prjLedger_details";
            $('#headermodelDtls').text('Project Wise Ledger Details');
        }
        if (!action) {
            $('#dtlsModalBody').html(`<div class="alert alert-warning text-center m-3">No records found</div>`);
            return;
        }

        $('#dtlsModalBody').html('<i class="fa fa-spinner fa-spin"></i> Loading...');

        $.ajax({
            url: "projectwise_ledger_list_ajax.php",
            type: "POST",
            data: {
                action: action,
                p_id: projectId,
                projectNm: projectNm,
                total_projectval: total_projectval,
                from_dt: from_dt,
                to_dt: to_dt,
                ob_balance: ob_balance,
                page: page,
                limit: 10
            },
            success: function(res) {
                $('#dtlsModalBody').html(res);
            },
            error: function() {
                $('#dtlsModalBody').html(`<div class="alert alert-danger text-center m-3"><strong>Error!</strong> Could not load the payment data.</div>`);
            }
        });
    }

    function ledgerNavPage(page) {
        openSubPrjpup(ledgerCtx.projectId, ledgerCtx.projectNm, ledgerCtx.total_projectval,
            ledgerCtx.action_type, ledgerCtx.from_dt, ledgerCtx.to_dt, page);
    }


    function printLedger(projectId, from_dt, to_dt) {
        // alert('sss')
        var ob = $('#openBal_' + projectId).text().trim();
        var url = "projectwise_ledger_print.php?p_id=" + encodeURIComponent(projectId) +
            "&from_dt=" + encodeURIComponent(from_dt) +
            "&to_dt=" + encodeURIComponent(to_dt) +
            "&ob=" + encodeURIComponent(ob);
        window.open(url, '_blank');
    }

    function excelLedger(projectId, from_dt, to_dt) {
        var ob = $('#openBal_' + projectId).text().trim();
        allActivity('Excel Data');

        var params = {p_id: projectId, from_dt: from_dt, to_dt: to_dt, ob: ob};
        var getUrl = "projectwise_ledger_excel.php?" + $.param(params);   // kama karuthiba rasta

        $("#loader").show();
        $.ajax({
            url: "projectwise_ledger_excel.php",
            method: "POST",
            data: params,
            dataType: "text",
            success: function(data) {
                $("#loader").hide();

                // CSV na hele (error text ba login page), GET rasta re download kara
                if (!data || data.indexOf('Project Wise Ledger Statement') === -1) {
                    console.warn('Excel ajax returned unexpected data:', data);
                    window.location.href = getUrl;
                    return;
                }

                var blob = new Blob([data], {type: 'text/csv'});
                var url  = window.URL.createObjectURL(blob);
                var link = document.createElement('a');
                link.href = url;
                link.download = 'Projectwise_Ledger_Report.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                setTimeout(function() { window.URL.revokeObjectURL(url); }, 1000);
            },
            error: function(xhr) {
                $("#loader").hide();
                console.warn('Excel ajax failed:', xhr.status, xhr.responseText);
                window.location.href = getUrl;
            }
        });
    }

    function download_excel(option) {
        var orgid = $('#orgid').val();
        var prjId = $('#prjId').val();
        var prj_type = $('#prj_type').val();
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
        var list_dtls = 'list_dtls';
        if (option == 2) {
            allActivity('Excel Data');
            $.ajax({
                url: "projectwise_ledger_list_excel.php",
                method: "POST",
                data: {
                    action: "list_dtls",
                    from_dt: from_dt,
                    to_dt: to_dt,
                    orgid: orgid,
                    prjId: prjId,
                    prj_type: prj_type
                },
                beforeSend: function() {
                    $("#loader").show();
                },
                success: function(data) {
                    $("#loader").hide();
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'Project_CreditLimit_Report.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }

            })
        }
        if (option == '1') {
            window.location.replace("projectwise_ledger_list_pdf.php?action=" + list_dtls + "&orgid=" + orgid + "&prjId=" + prjId + "&prj_type=" + prj_type + "&from_dt=" + from_dt + "&to_dt=" + to_dt);
            allActivity('PDF Data');
        }

    }
    var module = "Finance";
    var sub_module = "Projectwise Ledger Report";
    var sts_dtls = "Download Excel/PDF";
    var module_dtls = "finance/projectwise_ledger_report.php";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
    // AJAX function to all activity
    function allActivity(action) {
        $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
            method: 'POST',
            data: {
                module: module,
                sub_module: sub_module,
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