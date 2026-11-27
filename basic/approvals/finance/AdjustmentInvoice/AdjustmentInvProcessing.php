<?php
include("../../../auth.php");
include("../../../config.php");
include('../../../approvalmatrixfunction.php');
include('../../conditionsformatrix.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: Adjustment invocie Entry list . By Sreedhar Panigrahi
# About Page: This page is used for Adjustmentinvoice entry list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 04-03-2023 
# Database Tables: 
//======================================================================================
// Fetch total pending count for the tab badge
$url = "finance/AdjustmentAll/adjustmentEntList.php";
$menuid = getMenuById($con, $url);
$sessionid = $_SESSION['ERP_SESS_ID'];

$pendingcaount = gettotal_pendingcount($con, 'adjustment_entry', 'status', 'stageNo', $menuid, '', 'empcode', 'adjustment_actn_history', '', '', 'adjustment_actn_history', 'adj_id', 'CreatedBy', 'status', 'id', 'InvAmount', 'stageNo');
$pendingcaount = $pendingcaount[0];


$Holdck_list = mysqli_query($con, "SELECT COUNT(DISTINCT a.id) AS hold FROM adjustment_entry a LEFT JOIN adjustment_actn_history b ON (a.id = b.adj_id AND a.MapCulmn = b.MapCulmn AND a.status = b.status) WHERE a.status='4' AND b.CreatedBy = '$sessionid'");
$resultspf = mysqli_fetch_object($Holdck_list);
$Holdist = $resultspf->hold;


// Default SQL query

$sql = "SELECT a.id AS AdjId, a.adj_no, a.entry_date, a.manualdate, a.org_id, a.refno, a.enterby,a.empcode, a.status,a.stageNo,a.uniqid,a.InvAmount,b.organisation, c.id as HistyId,c.remark, c.statusDtls FROM `adjustment_entry` a LEFT JOIN prj_organisation b ON (a.org_id = b.id) LEFT JOIN adjustment_actn_history c ON (a.id = c.adj_id AND a.MapCulmn = c.MapCulmn) WHERE a.id IS NOT NULL  ";

$pending = " AND (a.status ='0' OR a.status ='2') ";
$Hold = " AND a.status ='4'  AND c.CreatedBy ='$sessionid'";
?>

<style>
    .head_style {
        background-color: #e7ecf3;
    }

    .table>thead>tr>th,
    .table>tbody>tr>td {
        text-align: center;
        vertical-align: middle;
    }

    .nav-tabs .active a {
        background-color: #007BFF;
        color: white;
    }

    .rchkstyles {
        --bg-clr: #ffbe93;
        --font-clr-white-rglr: #a74402;
        --width: 100;
        vertical-align: middle;
    }

    .penstyles {
        --bg-clr: #fbb10f3d;
        --font-clr-white-rglr: #cf8e09;
        --width: 100;
        vertical-align: middle;
    }

    .initialstyle {
        --bg-clr: #e7e7ff;
        --font-clr-white-rglr: #696cff;
        --width: 100;
    }

    .canstyle {
        --bg-clr: #f5c0cd;
        --font-clr-white-rglr: #ed063ed6;
        --width: 100;
        vertical-align: middle;
    }

    .appstyle {
        --bg-clr: #4ee1043d;
        --font-clr-white-rglr: #419f0f;
        --width: 100;
        vertical-align: middle;
    }

    .hldstyles {
        --bg-clr: #a09a1a9c;
        --font-clr-white-rglr: #5b6118;
        --width: 100;
        vertical-align: middle;
    }

    .notststyles {
        --bg-clr: #0f91fb3d;
        --font-clr-white-rglr: #053967;
        --width: 100;
        vertical-align: middle;
    }

    /* stsdetails style */
    .rchksdatasts {
        font-weight: bold;
        color: #a74402;
        vertical-align: middle;
    }

    .pensdatasts {
        color: #cf8e09;
        font-weight: bold;
        vertical-align: middle;
    }

    .initialdatasts {
        font-weight: bold;
        color: #696cff;
        vertical-align: middle;

    }

    .candatasts {
        font-weight: bold;
        color: #ed063ed6;
        vertical-align: middle;

    }

    .appdatasts {
        font-weight: bold;
        color: #419f0f;
        vertical-align: middle;
    }

    .hldsdatasts {
        font-weight: bold;
        color: #82530d;
        vertical-align: middle;
    }

    .notsdatasts {
        font-weight: bold;
        color: #053967;
        vertical-align: middle;
    }
</style>
<!--<link rel="stylesheet" href="pfr_style.css">-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<body>
    <div class="panel tabbed-panel panel-info">
        <div class="panel-heading clearfix">
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                <ul class="nav nav-tabs">
                    <li class="p-1 pb-0 active" id="approval-pending">
                        <a href="javascript:void(0);" onclick="loadData('pending',0, 1);" style="border: 1px solid white; border-bottom: none;">
                            Approval Pending <span class="badge"><?php echo $pendingcaount; ?></span>
                        </a>
                    </li>
                    <li class="p-1 pb-0" id="approval-hold">
                        <a href="javascript:void(0);" onclick="loadData('Hold',0, 1);" style="border: 1px solid white; border-bottom: none;">
                            Hold <span class="badge"><?php echo $Holdist; ?></span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <h5 class="fw-bolder m-0 pt-1 text-center">Pending Adjustment Invoice</h5>
            </div>
        </div>

        <div class="panel-body">
            <div class="row" id="listing_reqtab2">
                <div class="col-lg-12 col-sm-12">
                    <div class="row">
                        <div class="form-row">

                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group input-group  mb-1 ml-1">
                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstSurp('', 0,'1')">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" onclick="loadData('', 0,'1')"><i class="fa-duotone fa-magnifying-glass"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                <div class="num_rows mb-1 ml-1">
                                    <select class="form-control" name="state" id="maxRows" onChange="loadData('',0, 1)">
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
                                <div class="input-group mb-1 ml-1">
                                    <div class="input-group">
                                        <a class="btn btn-bitbucket mr-2" onclick="srclear()"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-lg-12 table-responsive">
                    <table class="table table-striped table-bordered table-hover w-100" id="AdjustmentEntList">
                        <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th id="slno" class="text-center fw-bold">S/N</th>
                                <th id="InvNo" class="text-center fw-bold">Invoice No.</th>
                                <th id="Org" class="text-center fw-bold">Organisation Name</th>
                                <th id="TotAmnt" class="text-center fw-bold">Invoice Value</th>
                                <th id="InvDt" class="text-center fw-bold">Invoice Dt</th>
                                <th id="CrBy" class="text-center fw-bold">Created By</th>
                                <th id="CrOn" class="text-center fw-bold">Created On</th>
                                <th id="sts" class="text-center fw-bold">Status</th>
                                <th id="stsDtls" class="text-center fw-bold">Status Details</th>
                                <th id="actn" class="text-center fw-bold" style="width: 150px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="pending_tab_data">
                            <!-- Data will be dynamically inserted here -->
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
        $('#AdjustmentEntList th').addClass('sorting');
        loadData('pending', 0, 1); // Load default tab data on page load

        $('#AdjustmentEntList th').on("click", function() {
            if ($(this).hasClass("desc")) {
                $('#AdjustmentEntList th').removeClass('desc');
                $('#AdjustmentEntList th').removeClass('asc');
                $(this).addClass('asc');
            } else {
                $('#AdjustmentEntList th').removeClass('desc');
                $('#AdjustmentEntList th').removeClass('asc');
                $(this).addClass('desc');
            }
            loadData('', 0, 1);
        });
    });

    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLs', window.location.href);
    }

    function mstSurp(current, start, typeS) {
        var altbsurch = $("#altbsurch").val();
        if (altbsurch === null || altbsurch === undefined || altbsurch === '') {
            load_data(current, start, typeS);
        } else {
            var len = altbsurch.length;
            if (len === 3 || len >= 3) {
                loadData(current, start, typeS);
            }
        }
    }

    function srclear() {
        $("#altbsurch").val("");
        $("#maxRows").prop("selectedIndex", 0).trigger("change");
        loadData('', 0, '1');
    }

    function loadData(typeS, start, current) {
        var limit = $('#maxRows').val(); // Get the selected rows limit
        if (typeS == '') {
            typeS = $('#approval-pending').hasClass('active') ? 'pending' : 'Hold';
        }
        // Modify active state of tabs
        if (typeS === 'Hold') {
            $('#approval-hold').addClass('active');
            $('#approval-pending').removeClass('active');
        } else {
            $('#approval-pending').addClass('active');
            $('#approval-hold').removeClass('active');
        }

        var query = "<?php echo $sql; ?>" + (typeS === 'pending' ? "<?php echo $pending; ?>" : "<?php echo $Hold; ?>");
        var altbsurch = $('#altbsurch').val();

        if (altbsurch != "") {
            query += " AND ( a.`adj_no` LIKE '%" + altbsurch + "%' " +
                "OR b.organisation LIKE '%" + altbsurch + "%' " +
                "OR a.InvAmount LIKE '%" + altbsurch + "%' " +
                "OR a.enterby LIKE '%" + altbsurch + "%' " +
                "OR DATE_FORMAT(a.entry_date, '%d-%m-%Y') LIKE '%" + altbsurch + "%' " +
                "OR DATE_FORMAT(a.manualdate, '%d-%m-%Y') LIKE '%" + altbsurch + "%' " +
                "OR c.remark LIKE '%" + altbsurch + "%' " +
                "OR c.statusDtls LIKE '%" + altbsurch + "%' )";
        }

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
            sortby = " ORDER BY a.`id` DESC ";
        }
        if (field == 'slno') {
            query += " ORDER BY `a`.`id` ";
        } else if (field == 'InvNo') {
            query += " ORDER BY `a`.`adj_no` ";
        } else if (field == 'Org') {
            query += " ORDER BY b.organisation ";
        } else if (field == 'TotAmnt') {
            query += " ORDER BY a.InvAmount ";
        } else if (field == 'CrBy') {
            query += " ORDER BY a.enterby ";
        } else if (field == 'InvDt') {
            query += " ORDER BY `a`.`entry_date` ";
        } else if (field == 'CrOn') {
            query += " ORDER BY `a`.`manualdate` ";
        } else if (field == 'sts') {
            query += " ORDER BY c.remark ";
        } else if (field == 'stsDtls') {
            query += " ORDER BY c.statusDtls ";
        } else if (field == 'actn') {
            query += " ORDER BY a.id ";
        }

        query += sortby;

        $.ajax({
            url: "finance/AdjustmentInvoice/ajax_adjApvList.php",
            method: "POST",
            data: {
                query: query,
                limit: limit,
                page: current,
                start: start,
                pageNam: typeS,
            },
            beforeSend: function() {
                $('tbody').html(`
                    <div id="preloader-background">
                        <div id="circle-loader"></div>
                        <svg id="centre-logo" width="0.833in" height="0.931in">
                            <image x="0px" y="0px" width="70px" height="70px" xlink:href="../basic/settings/images/logo2.png" />
                        </svg>
                    </div>
                `);
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data); // Parse JSON response
                $('tbody').html(obj.tbl); // Insert table data
                $('#rows_count').html(obj.pgHtml); // Insert pagination
            },
            error: function(xhr, status, error) {
                console.error('Error fetching data:', error);
                $('tbody').html('<p>Error loading data.</p>');
            }
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        var typeS = '';
        typeS = $('#approval-pending').hasClass('active') ? 'pending' : 'hold';
        typeS = $('#approval-hold').hasClass('active') ? 'hold' : 'pending';
        loadData(typeS, '', current);
    }
</script>