<?php
include("../../../auth.php");
include("../../../config.php");
include('../../../approvalmatrixfunction.php');
include('../../conditionsformatrix.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Transport invocie Entry list . By Sreedhar Panigrahi
# About Page: This page is used for vendor invoice entry list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 04-03-2023 
# Database Tables: 
//======================================================================================
// Fetch total pending count for the tab badge
$url = "finance/TransportAll/TransportApvList.php";
$menuid = getMenuById($con, $url);


$table             = 'transport_entry';
$field             = 'status';
$field2            = 'stageNo';
$menuid            = $menuid;
$sub_prjvar        = 'subproj';
$crt_empid         = 'empcode';
$historytable      = 'transport_actn_history';
$typefield         = '';
$typevalue         = '';
$dtlstable         = 'transport_actn_history';
$dtlsrefidcol      = 'trns_id';
$dtlsapprovercol   = 'created_by';
$dtlsstatuscol     = 'status';
$tblid             = 'id';
$amntfield         = 'inv_tot_Amt';
$stageColNmHistory = 'stageNo';

$pendingcaount = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
$pendingcaount = $pendingcaount[0];

$Holdck_list = mysqli_query($con, "SELECT COUNT(a.id) AS hold FROM transport_entry a INNER JOIN transport_actn_history b ON (a.id = b.trns_id AND a.stageNo = b.stageNo) WHERE a.status='4' AND b.status='4' AND b.created_by =$sessionid  ");
$resultspf = mysqli_fetch_object($Holdck_list);
$Holdist = $resultspf->hold;

// Default SQL query

$pendingsql = "SELECT a.id as mainId,a.cdat,a.empcode,a.enterby,a.invtype,a.invno,a.cinvno,a.userdate,a.transporter,a.project,a.subproj,a.is_rcm_applicable,a.billstate,a.org,a.uniqids,a.stageNo,a.status,a.inv_tot_Amt, b.pname, c.spname , d.transport_name,e.sname, f.organisation FROM `transport_entry` a LEFT JOIN prj_project b ON (a.project = b.id) LEFT join prj_subproject c ON (a.subproj=c.id) LEFT JOIN prj_transport d ON (a.transporter = d.id) LEFT JOIN prj_state e ON (a.billstate = e.id) LEFT JOIN  prj_organisation f ON (f.id = a.org) WHERE a.id IS NOT NULL AND (a.status ='0' OR a.status ='2') ";


$Holdsql = "SELECT a.id as mainId,a.cdat,a.empcode,a.enterby,a.invtype,a.invno,a.cinvno,a.userdate,a.transporter,a.project,a.subproj,a.is_rcm_applicable,a.billstate,a.org,a.uniqids,a.stageNo,a.status,a.inv_tot_Amt, b.pname, c.spname , d.transport_name,e.sname, f.organisation FROM `transport_entry` a LEFT JOIN transport_actn_history z ON (a.id=z.trns_id AND a.stageNo = z.stageNo ) LEFT JOIN prj_project b ON (a.project = b.id) LEFT join prj_subproject c ON (a.subproj=c.id) LEFT JOIN prj_transport d ON (a.transporter = d.id) LEFT JOIN prj_state e ON (a.billstate = e.id) LEFT JOIN  prj_organisation f ON (f.id = a.org) WHERE a.id IS NOT NULL AND a.status ='4' AND z.status='4' AND z.created_by = '$sessionid' ";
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
                <h5 class="fw-bolder m-0 pt-1 text-center">Pending Tranport Invoice</h5>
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
                    <table class="table table-striped table-bordered table-hover w-100" id="TrnsEntList">
                        <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th id="sn" class="text-center fw-bold">S/N</th>
                                <th id="invno" class="text-center fw-bold">Invoice No.</th>
                                <th id="invd" class="text-center fw-bold">Invoice Date</th>
                                <th id="vnam" class="text-center fw-bold">Organisation Name</th>
                                <th id="pnam" class="text-center fw-bold">Project Name</th>
                                <th id="spnam" class="text-center fw-bold">Sub Project Name</th>
                                <th id="invamnt" class="text-center fw-bold">Transporter Name</th>
                                <th id="bilstate" class="text-center fw-bold">Billing State</th>
                                <th id="crby" class="text-center fw-bold">Created By</th>
                                <th id="crdt" class="text-center fw-bold">Created Dt</th>
                                <th id="sts" class="text-center fw-bold">Status</th>
                                <th id="stsd" class="text-center fw-bold">Status Details</th>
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
        $('#TrnsEntList th').addClass('sorting');

        loadData('pending', 0, 1); // Load default tab data on page load

        $('#TrnsEntList th').on("click", function() {
            if ($(this).hasClass("desc")) {
                $('#TrnsEntList th').removeClass('desc');
                $('#TrnsEntList th').removeClass('asc');
                $(this).addClass('asc');
            } else {
                $('#TrnsEntList th').removeClass('desc');
                $('#TrnsEntList th').removeClass('asc');
                $(this).addClass('desc');
            }
            load_data();
        });
    });

    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLsTrns', window.location.href);
    }

    function mstSurp(current, start, typeS) {
        var altbsurch = $("#altbsurch").val();
        if (altbsurch === null || altbsurch === undefined || altbsurch === '') {
            load_data(current, start, typeS);
        } else {
            var len = altbsurch.length;
            if (len === 3 || len >= 3) {
                loadData('', start, typeS);
            }
        }
    }

    function srclear() {
        $("#altbsurch").val("");
        $("#maxRows")
            .prop("selectedIndex", 0).trigger("change");

        if (shouldTriggerChange) {
            loadData('', 0, '1');
        }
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

        var query = (typeS === 'pending' ? "<?php echo $pendingsql; ?>" : "<?php echo $Holdsql; ?>");
        var altbsurch = $('#altbsurch').val();

        if (altbsurch != "") {
            query += " AND ( a.`invno` LIKE '%" + altbsurch + "%' OR a.`cinvno` LIKE '%" + altbsurch + "%' OR f.organisation LIKE '%" + altbsurch + "%' OR b.`pname` LIKE '%" + altbsurch + "%' OR c.spname LIKE '%" + altbsurch + "%' OR d.transport_name LIKE '%" + altbsurch + "%' OR e.`sname` LIKE '%" + altbsurch + "%' OR a.enterby LIKE '%" + altbsurch + "%' OR DATE_FORMAT(`a`.`cdat`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(`a`.`userdate`, '%d-%m-%Y') LIKE '%" + altbsurch + "%'  )"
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
        if (field == 'sn') {
            query += " ORDER BY `a`.`id` ";
        } else if (field == 'invno') {
            query += " ORDER BY `a`.`invno` ";
        } else if (field == 'invd') {
            query += " ORDER BY `a`.`userdate` ";
        } else if (field == 'orgname') {
            query += " ORDER BY f.organisation ";
        } else if (field == 'pnam') {
            query += " ORDER BY b.pname ";
        } else if (field == 'spnam') {
            query += " ORDER BY c.spname ";
        } else if (field == 'trnspnm') {
            query += " ORDER BY d.transport_name ";
        } else if (field == 'bilstate') {
            query += " ORDER BY e.sname ";
        } else if (field == 'crby') {
            query += " ORDER BY a.enterby ";
        } else if (field == 'crdt') {
            query += " ORDER BY a.cdat ";
        } else if (field == 'sts') {
            query += " ORDER BY a.status ";
        } else if (field == 'stsd') {
            query += " ORDER BY a.stageNo ";
        } else if (field == 'actn') {
            query += " ORDER BY `a`.`id` ";
        }

        query += sortby;
        $.ajax({
            url: "finance/TransportInvoice/ajax_transApvList.php",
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
        typeS = $('#approval-pending').hasClass('active') ? 'pending' : 'Hold';
        typeS = $('#approval-hold').hasClass('active') ? 'Hold' : 'pending';
        loadData(typeS, '', current);
    }
</script>