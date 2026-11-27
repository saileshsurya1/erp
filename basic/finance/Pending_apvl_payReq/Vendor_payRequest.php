<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once('../../new_header.php');

//======================================================================================
# Module Name: Finance Module
# Page Name: Payment Request Pending all list. 
# About Page: This page is used for All payment request listing.
# Creation By: Sreedhar Panigrahi
# Creation Date: 08-01-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 08-01-2025 
# Linked Page(s): 
# Database Tables: 
//======================================================================================

$sessionid = $_SESSION['ERP_SESS_ID'];

$presentDt = date('Y-m-d');
?>
<?php $ttype = isset($_GET['tab_type']) ? $_GET['tab_type'] : 'default_value';

?>
<title>Vendor Payment Pending Report: Suryam Group</title>

<link rel="stylesheet" href="../pfr/pfr_style.css">
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid ?>">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">Vendor Pending Payment Request List </h4>
            </div>
        </div>
        <div class="row">

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">

                <div class="panel tabbed-panel panel-info">

                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <?php
                            if (!isset($_GET['tab_type'])) {
                                $bgc = '#007BFF; color:black';
                                $atv = 'active';
                            } else {
                                $bgc = 'white';
                                $atv = '';
                            }
                            ?>
                            <?php
                            if (isset($ttype) && $ttype == "hld") {
                                $hgc = '#007BFF; color:black';
                                $hatv = 'active';
                            } else {
                                $hgc = 'white ';
                                $hatv = '';
                            }

                            $url = "finance/Pending_apvl_payReq/Vendor_payRequest.php";
                            $menuid = getMenuById($con, $url);
                            $table = 'fin_all_pay_request';  // main table
                            $field = 'payreq_status'; // main table approval status filed name
                            $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
                            $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
                            $historytable = 'fin_payreq_aprvl_msg';  // history table name 
                            $typefield = 'request_for';
                            $typevalue = 'Vendor';
                            $sub_prjvar = 'sub_prj';
                            $dtlsrefidcol = "allpayreqid";
                            $dtlsstatuscol = "payreq_status";
                            $dtlsapprovercol = "stat_msg_by";
                            $tblid = 'id';
                            $amntfield = "payreq_amt";
                            $stageColNmHistory = "reqaprvstg";
                            $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, 'organisation_id', 'group_id');

                            $count = $ld[0];

                            $sql = "select DISTINCT(a.id), a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'Vendor'";
                            $res3 = mysqli_query($con, $sql);
                            $Hldcount = mysqli_num_rows($res3);

                            ?>
                            <ul class="nav nav-tabs">
                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="Vendor_payRequest.php" style="border: 1px solid <?php echo  $bgc; ?>;border-bottom: none;">Pending <span class="badge badge-pill badge-primary "> <?php echo $count; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $hatv; ?>"><a href="Vendor_payRequest.php?tab_type=hld" style="border: 1px solid <?php echo  $hgc; ?>;border-bottom: none;">Hold <span class="badge badge-pill badge-primary "> <?php echo $Hldcount; ?> </span></a></li>
                            </ul>
                        </div>
                        <div class=" col-lg-8 col-md-8 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div style="margin-left: auto; width:fit-content;">
                                <!-- <a class="btn btn-social-icon" onclick="getDatasp('', '' , 99)" title="Download Excel list fileds"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                <a class="btn btn-social-icon" onclick="getDatasp('', '' , 999)" title="Download Excel all fileds"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" style="padding: 0px 0px 0px 5px;">
                                                <div class="form-group input-group mb-0">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstSurp('', 0,'1')">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onClick="load_data('', 0,'1')"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 p-0 ">
                                                <div class="col-lg-12 p-0 m-0">
                                                    <div class="col-lg-6 col-md-6 col-xs-6" style="padding-right:0px">
                                                        <select class="form-control" name="maxRow" id="maxRows" onChange="getDatasp('1', '0','')">
                                                            <option value="10" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '10')  ? 'selected' : ''; ?>>10</option>
                                                            <option value="25" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '25')  ? 'selected' : ''; ?>>25</option>
                                                            <option value="50" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '50')  ? 'selected' : ''; ?>>50</option>
                                                            <option value="100" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '100') ? 'selected' : ''; ?>>100</option>
                                                            <option value="200" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '200') ? 'selected' : ''; ?>>200</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-3 col-md-3 col-xs-3">
                                                        <div class="">
                                                            <button id="deselectAllBtn" class="btn btn-danger" onclick="clearForm()"><i class="fa-solid fa-retweet fa-xl" style="color: #ffffff;"></i></button>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 col-md-3 col-xs-3">
                                                        <div class="dropdown">
                                                            <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                            </span>
                                                            <div class="table_column_filter">
                                                                <div class="toggles">
                                                                    <label name="label">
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
                                    </div>
                                </div>
                                <div class="table-responsive mystys" role="region" aria-labelledby="HeadersCol" tabindex="0" class="rowheaders">
                                    <table class="table table-striped table-bordered table-hover w-100" id='Vnd_pay_req' style="overflow-x:auto;">
                                        <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                            <tr>
                                                <th id="slno">Sl. No.</th>
                                                <th id="InvNo">Request No</th>
                                                <th id="reqBy">Request By</th>
                                                <th id="InvDt">Request Date</th>
                                                <th id="TotAmnt">Request Amount</th>
                                                <th id="CreTo">Party Name</th>
                                                <th id="pname">Project Name</th>
                                                <th id="spname">Sub-Project Name</th>
                                                <th id="OrderNo">Order No</th>
                                                <th id="sts">Status</th>
                                                <th id="stsDtls">Status Details</th>
                                                <th id="Action">Action </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (!(isset($_GET['tab_type']))) {
                                                $result1 = "SELECT a.*, b.pname,c.spname,d.fullname,e.vendor_name FROM fin_all_pay_request a LEFT JOIN prj_project b ON (a.project_id = b.id) LEFT JOIN prj_subproject c ON (a.sub_prj = c.id) LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_vendor e ON (a.party_name = e.id) WHERE a.request_for='Vendor'  AND (a.payreq_status = '2' OR a.payreq_status = '0')     ";
                                            } else if ($ttype == 'hld') {
                                                $result1 = "SELECT DISTINCT(a.id),a.*, b.pname,c.spname,d.fullname,e.vendor_name FROM fin_all_pay_request a  LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id LEFT JOIN prj_project b ON (a.project_id = b.id) LEFT JOIN prj_subproject c ON (a.sub_prj = c.id) LEFT JOIN mstr_emp d ON (a.payreq_by_id = d.id) LEFT JOIN prj_vendor e ON (a.party_name = e.id) WHERE a.request_for='Vendor' AND w.payreq_status='4' AND a.payreq_status = '2'  ";
                                            }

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
    </section>
    <!-- Modal -->

</div>



<?php require_once('../../new_footer.php'); ?>

<script>
    $(document).ready(function() {
        let th = $('#Vnd_pay_req th').map(function() {
            return $(this).text();
        }).get();
        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label>
                                  <input type="checkbox" value="${ele}">
                                  <span>${ele}</span>
                              </label>`;
            }).join('')
        );
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            if (value == 'all') {
                if (status) {
                    $('#Vnd_pay_req td, #Vnd_pay_req th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#Vnd_pay_req td, #Vnd_pay_req th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#Vnd_pay_req td, #Vnd_pay_req th').toggle(status);
            } else {
                $('#Vnd_pay_req td:nth-child(' + (th.indexOf(value) + 1) + '), #Vnd_pay_req th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);

    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>

<script>
    var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
    if (ttype == "") {
        ttype = 'all'
    }

    function mstSurp(current, start, typeS) {
        var altbsurch = $("#altbsurch").val();
        if (altbsurch === null || altbsurch === undefined || altbsurch === '') {
            getDatasp(current, start, typeS);
        } else {
            var len = altbsurch.length;
            if (len === 3 || len >= 3) {
                getDatasp(current, start, typeS);
            }
        }
    }

    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLPmtV', window.location.href);
    }

    function clearForm() {
        location.reload();

    }

    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;
        getDatasp('', 0, '1');
    }

    function getDatasp(current, start, getType) {
        // alert( 'me')
        var limit = $('#maxRows').val();
        $('#Vnd_pay_req td, #Vnd_pay_req th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "Vendorpnd"
        if (start != "") {
            var start = "0";
        }
        var query = "<?php echo $result1; ?>";

        var altbsurch = $("#altbsurch").val();

        if (altbsurch != "") {
            query += " AND ( a.`pr_num` LIKE '%" + altbsurch + "%' " +
                "OR d.fullname LIKE '%" + altbsurch + "%' " +
                "OR DATE_FORMAT(a.payreq_dt, '%d-%m-%Y') LIKE '%" + altbsurch + "%' " +
                "OR a.payreq_amt LIKE '%" + altbsurch + "%' " +
                "OR e.vendor_name LIKE '%" + altbsurch + "%' " +
                "OR b.pname LIKE '%" + altbsurch + "%' " +
                "OR a.order_num LIKE '%" + altbsurch + "%' " +
                "OR c.spname LIKE '%" + altbsurch + "%' )";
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
            query += " ORDER BY `a`.`pr_num` ";
        } else if (field == 'reqBy') {
            query += " ORDER BY d.fullname ";
        } else if (field == 'TotAmnt') {
            query += " ORDER BY a.payreq_amt ";
        } else if (field == 'CreTo') {
            query += " ORDER BY e.vendor_name ";
        } else if (field == 'InvDt') {
            query += " ORDER BY `a`.`payreq_dt` ";
        } else if (field == 'pname') {
            query += " ORDER BY `b`.`pname` ";
        } else if (field == 'spname') {
            query += " ORDER BY c.spname ";
        } else if (field == 'stsDtls') {
            query += " ORDER BY a.current_aprvl_stage ";
        } else if (field == 'sts') {
            query += " ORDER BY a.payreq_status ";
        } else if (field == 'OrderNo') {
            query += " ORDER BY a.order_num ";
        } else if (field == 'Action') {
            query += " ORDER BY a.id ";
        }

        query += sortby;


        if (getType == '99' || getType == '999') { // 99 listting column excel  // 999 = all excel type


            if (caltype == '999') allActivity('All Excel Data');
            if (caltype == '99') allActivity('Excel Data');

        } else {
            $.ajax({
                url: "Ajax_request_response_Vnd.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    pageName: pgNm,
                    tabName: ttype,
                    start: start

                },
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);
                }
            })
        }

    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        getDatasp(current, '');
    }
    $(document).ready(function() {
        getDatasp(1, '0', '');
        $('#Vnd_pay_req th').addClass('sorting');
    });
    $('#Vnd_pay_req th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#Vnd_pay_req th').removeClass('desc');
            $('#Vnd_pay_req th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#Vnd_pay_req th').removeClass('desc');
            $('#Vnd_pay_req th').removeClass('asc');
            $(this).addClass('desc');
        }
        getDatasp(1, '0', '');
    });
</script>
<!--activity Script Sreedhar-->
<script>
    var module = "Finance";
    var sub_module = "Invoice Entry";
    var sub_sub_module = "Supplier Invoice";
    var sub_sub_module2 = "Supplier Invoice";
    var module_dtls = "finance/supplierAll/supplier_entrylist.php";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

    function allActivity(action) {
        $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
            method: 'POST',
            data: {
                module: module,
                sub_module: sub_module,
                sub_sub_module: sub_sub_module,
                sub_sub_module2: sub_sub_module2,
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