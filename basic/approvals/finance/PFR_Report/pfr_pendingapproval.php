<?php
include("../../../auth.php");
include("../../../config.php");
include('../../../approvalmatrixfunction.php');
include('../../conditionsformatrix.php');

//======================================================================================
# Module Name: Finance Module
# Page Name: PENDING APPROAL OF PFR REPORT .php
# About Page: This page is used by approval person for viewing List of Pending PFR Report.
# Creation By: Sreedhar Panigrahi
# Creation Date: 2023-07-12
# Modification Date: 
# Linked Page(s): approval_types.php
# Database Tables: pfr,pfr_details,pfr_history,fin_payment_request_other
//====================================================================

// Fetch total pending count for the tab badge
$url = "finance/pfr/pfrapproval.php";
$menuid = getMenuById($con, $url);

$ld = gettotal_pendingcount($con, 'pfr', 'apv_status', 'current_aprvl_stage', $menuid, '', 'res_person', 'pfr_history', '', '', 'pfr_history', 'pfr_id', 'created_by', 'act_status', 'id', 'total_amnt');
$pendcount = $ld[0];

$sql_my_pfr_assign = mysqli_query($con, "SELECT COUNT(x.id) as totPending FROM fin_all_pay_request a INNER JOIN fin_payment_request_others b ON (a.pay_request_id = b.payreq_id) INNER JOIN pfr x ON (b.id = x.fin_oth_req_id) WHERE a.payreq_status='1' AND b.res_person = '$sessionid' AND (x.apv_status IS NULL OR x.apv_status ='6' OR x.`is_sub` IS NULL)");
if ($sql_my_pfr_assign) {
    $result = mysqli_fetch_assoc($sql_my_pfr_assign);
    $my_pfr_count = $result['totPending'];
} else {
    $my_pfr_count = 0;
}


// Default SQL query

$sql = "SELECT a.pay_request_id, a.payreq_dt, a.organisation_id, a.payreq_amt, a.payreq_by_id, a.pr_num,b.prjid, b.subprj_id, b.pfr_comp_time, b.res_person, b.id AS otherid,c.organisation,d.pname, e.spname, f.fullname as rqstperson, g.fullname AS resperson_fullname, x.* FROM fin_all_pay_request a INNER JOIN fin_payment_request_others b ON (a.pay_request_id = b.payreq_id) INNER JOIN pfr x ON (b.id = x.fin_oth_req_id) LEFT JOIN prj_organisation c ON (c.id = a.organisation_id) LEFT JOIN prj_project d ON (d.id = b.prjid) LEFT JOIN prj_subproject e ON (e.id= b.subprj_id) LEFT JOIN mstr_emp f ON (f.id = a.payreq_by_id) LEFT JOIN mstr_emp g ON (g.id = b.res_person OR g.id= x.res_person) WHERE a.payreq_status='1'  ";

$queryPFR_Mypn = " AND b.res_person = '$sessionid' AND (x.apv_status IS NULL OR x.apv_status ='6' OR x.`is_sub` IS NULL) ";
$queryPFR_ApprovalPending = " AND x.`is_sub` = '1' AND (x.apv_status = '0' OR x.apv_status = '2') ";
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
                    <li class="p-1 pb-0" id="approval-tab">
                        <a href="javascript:void(0);" onclick="loadData('Appendingpfr',0, 1);" style="border: 1px solid white; border-bottom: none;">
                            Approval Pending <span class="badge"><?php echo $pendcount; ?></span>
                        </a>
                    </li>
                    <li class="p-1 pb-0" id="mypending-tab">
                        <a href="javascript:void(0);" onclick="loadData('Mypn',0, 1);" style="border: 1px solid white; border-bottom: none;">
                            My Assign Pending <span class="badge"><?php echo $my_pfr_count; ?></span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <h5 class="fw-bolder m-0 pt-1 text-center">Pending Leave Applied List</h5>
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
                    <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID_pending_tab">
                        <thead class="bg-dark">
                            <tr>
                                <th class="text-center">SN</th>
                                <th class="text-center">Organisation</th>
                                <th class="text-center">Project</th>
                                <th class="text-center">Sub Project</th>
                                <th class="text-right">Request Amount</th>
                                <th class="text-right">Amount Assigned</th>
                                <th class="text-center">Created By</th>
                                <th class="text-center">Res. Person</th>
                                <th class="text-center">PFR Completion Dt</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Status Details</th>
                                <th class="text-center">Action</th>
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
        loadData('Appendingpfr', 0, 1); // Load default tab data on page load
    });
    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLsPFR', window.location.href);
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
        $("#maxRows")
            .prop("selectedIndex", 0).trigger("change");

        if (shouldTriggerChange) {
            loadData('', 0, '1');
        }
    }

    function loadData(typeS, start, current) {
        var limit = $('#maxRows').val(); // Get the selected rows limit
        if (typeS == '') {
            typeS = $('#approval-tab').hasClass('active') ? 'Appendingpfr' : 'Mypn';
        }
        // Modify active state of tabs
        if (typeS === 'Mypn') {
            $('#mypending-tab').addClass('active');
            $('#approval-tab').removeClass('active');
        } else {
            $('#approval-tab').addClass('active');
            $('#mypending-tab').removeClass('active');
        }

        var query = "<?php echo $sql; ?>" + (typeS === 'Mypn' ? "<?php echo $queryPFR_Mypn; ?>" : "<?php echo $queryPFR_ApprovalPending; ?>");
        var altbsurch = $('#altbsurch').val();
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(`a`.`payreq_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR  c.organisation LIKE '%" + altbsurch + "%' OR DATE_FORMAT(b.`pfr_comp_time`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR e.spname LIKE '%" + altbsurch + "%' OR d.`pname` LIKE '%" + altbsurch + "%' OR a.`payreq_amt` LIKE '%" + altbsurch + "%' OR f.`fullname` LIKE '%" + altbsurch + "%' OR g.fullname LIKE '%" + altbsurch + "%' OR x.`amnt_pending` LIKE '%" + altbsurch + "%' )";
        }

        $.ajax({
            url: "finance/PFR_Report/pfr_ajaxPegination.php",
            method: "POST",
            data: {
                query: query,
                limit: limit,
                caltype: typeS,
                page: current,
                start: start,
                URL:4,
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
        var typeS = $('#approval-tab').hasClass('active') ? 'Appendingpfr' : 'Mypn';
        loadData(typeS, '', current);
    }
</script>