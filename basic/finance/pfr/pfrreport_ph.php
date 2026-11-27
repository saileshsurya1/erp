<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include('dbFuncation.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: PFR all list. 
# About Page: This page is used for All payment request listing.
# Creation By: Sreedhar Panigrahi
# Creation Date: 20-09-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Linked Page(s): get_pfr_list.php
# Database Tables: pfr,pfr_details,pfr_history,fin_payment_request_other
//======================================================================================

$sessionid = $_SESSION['ERP_SESS_ID'];

$edt = date('Y-m-d');
?>
<?php $ttype = isset($_GET['tab_type']) ? $_GET['tab_type'] : 'default_value';
$db = new dbFuncation($con);
?>
<title>PFR Report: Suryam Group</title>

<link rel="stylesheet" href="pfr_style.css">
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid ?>">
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
                            if (isset($ttype) && $ttype == "pending") {
                                $pgc = '#007BFF; color:black';
                                $patv = 'active';
                            } else {
                                $pgc = 'white ';
                                $patv = '';
                            }
                            ?>
                            <?php
                            if (isset($ttype) && $ttype == "complet") {
                                $rbgc = '#007BFF; color:black';
                                $ratv = 'active';
                            } else {
                                $rbgc = 'white';
                                $ratv = '';
                            }

                            $sljj = mysqli_query($con, "SELECT COUNT(a.id) as count FROM fin_all_pay_request a LEFT JOIN fin_payment_request_others b ON (b.payreq_id = a.pay_request_id) INNER JOIN pfr x ON (b.id = x.fin_oth_req_id) WHERE a.request_for = 'Others' AND a.payreq_status ='1' ");
                            $result = mysqli_fetch_object($sljj);
                            $count = $result->count;

                            $sql_my_pfr_assign = mysqli_query($con, "SELECT COUNT(x.id) as totPending FROM fin_all_pay_request a INNER JOIN fin_payment_request_others b ON (a.pay_request_id = b.payreq_id) INNER JOIN pfr x ON (b.id = x.fin_oth_req_id) WHERE a.payreq_status='1'  AND (x.apv_status ='6' OR x.`is_sub` IS NULL  OR x.apv_status ='3')");
                            if ($sql_my_pfr_assign) {
                                $result = mysqli_fetch_assoc($sql_my_pfr_assign);
                                $myPencount = $result['totPending'];
                            } else {
                                $myPencount = 0;
                            }

                            ?>
                            <ul class="nav nav-tabs">
                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="pfrreport_ph.php" style="border: 1px solid <?php echo  $bgc; ?>;border-bottom: none;">All Report <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $count; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $patv; ?>"><a href="pfrreport_ph.php?tab_type=pending" style="border: 1px solid <?php echo  $pgc; ?>;border-bottom: none;">Pending Assigns <span class="badge badge-pill badge-primary sriTotCntp"> <?php echo $myPencount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $ratv; ?>"><a href="pfrreport_ph.php?tab_type=complet" style="border: 1px solid  <?php echo  $rbgc; ?>;border-bottom: none;">Completed Assigns <span class="badge badge-pill badge-primary sriTotCntr"> <?php echo $count3 = $db->allcount("pfr", "apv_status NOT IN ('6','3') AND (total_amnt = amnt_asign OR is_sub='1')"); ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">All Purpose Fulfillment Report</h5>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div style="margin-left: auto; width:fit-content;">
                                <a class="btn btn-social-icon" onclick="load_data('', '' , 99)" title="Download Excel list fields"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" onclick="load_data('', '' , 999)" title="Download Excel all fields"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pname">Form Date</label>
                                                    <div class="form-group">
                                                        <input type="date" name="ddate" class="form-control" id="fdate" value="" placeholder="Form Date" oninput="handleDateSelection()">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pname">To Date</label>
                                                    <div class="form-group">
                                                        <input type="date" name="ddate" class="form-control" id="todate" value="" placeholder="To Date" oninput="handleDateSelection()">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="creditor">Creditor Name</label>
                                                    <select name="crname" id="crname" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Select Creditor</option>
                                                        <?php $result = mysqli_query($con, "SELECT organisation,id FROM prj_organisation WHERE status ='1'");
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                $id = $row['id'];
                                                                $values = $row['organisation']
                                                        ?><option value="<?= $id ?>"><?= $values ?></option>
                                                        <?php }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="pname">Project</label>
                                                    <select name="pnam" id="pnam" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Select Project</option>
                                                        <?php $result = mysqli_query($con, "SELECT pname,id FROM prj_project WHERE status ='1'");
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                $id = $row['id'];
                                                                $values = $row['pname'];
                                                        ?><option value="<?= $id ?>"><?= $values ?></option>
                                                        <?php }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="spname">Sub Project</label>
                                                    <select name="spnam" id="spnam" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Select Sub Project</option>
                                                        <?php $result = mysqli_query($con, "SELECT spname,id FROM prj_subproject WHERE status ='1'");
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                $id = $row['id'];
                                                                $values = $row['spname'];
                                                        ?><option value="<?= $id ?>"><?= $values ?></option>
                                                        <?php }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="reqby">Request By</label>
                                                    <select name="reqby" id="reqby" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Select Name</option>
                                                        <?php $result = mysqli_query($con, "SELECT fullname,id FROM mstr_emp WHERE status ='1'");
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                $id = $row['id'];
                                                                $values =  $row['fullname'];
                                                        ?><option value="<?= $id ?>"><?= $values ?></option>
                                                        <?php }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group mb-1">
                                                    <label for="resperson">Responsible Person</label>
                                                    <select name="resperson" id="resperson" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Select Name</option>
                                                        <?php $result = mysqli_query($con, "SELECT fullname,id FROM mstr_emp WHERE status ='1'");
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                $id = $row['id'];
                                                                $values =  $row['fullname'];
                                                        ?><option value="<?= $id ?>"><?= $values ?></option>
                                                        <?php }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                <div class="form-group mb-1">
                                                    <label for="reqamnt">Request Amount</label>
                                                    <select name="reqamnt" id="reqamnt" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Select Number</option>
                                                        <?php $result = $db->getRecordsfromDatabase("DISTINCT a.payreq_amt", "", "");
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {
                                                                $id = $row['payreq_amt'];
                                                        ?><option value="<?= $id ?>"><?= $id ?></option>
                                                        <?php }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="search">Search</label>
                                                <div class="form-group input-group ">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstSurp('', 0,'1')">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onClick="load_data('', 0,'1')"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 mt-2 p-0">
                                                <div class="col-lg-12 p-0 m-0">
                                                    <div class="col-lg-6 col-md-6 col-xs-6" style="padding-right:0px">
                                                        <select class="form-control" name="maxRow" id="maxRows" onChange="load_data('', '')">
                                                            <option value="10" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '10') ? 'selected' : ''; ?>>10</option>
                                                            <option value="25" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '25') ? 'selected' : ''; ?>>25</option>
                                                            <option value="50" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '50') ? 'selected' : ''; ?>>50</option>
                                                            <option value="100" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '100') ? 'selected' : ''; ?>>100</option>
                                                            <option value="200" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '200') ? 'selected' : ''; ?>>200</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-3 col-md-3 col-xs-3">
                                                        <div class="">
                                                            <button id="deselectAllBtn" class="btn btn-danger" onclick="clearForm()">Clear</button>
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
                                    <table class="table table-striped table-bordered table-hover w-100" id='AllPFRtable' style="overflow-x:auto;">
                                        <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                            <tr>
                                                <th id="sn" class="sn">SN</th>
                                                <!-- <th id="hreqno" class="text-center reqno">Req. No.</th> -->
                                                <th id="hcrname" class="text-center crname">Organisation Name</th>
                                                <th id="hpname" class="text-center pname">Project</th>
                                                <th id="hsubname" class="text-center subname">Sub Project</th>
                                                <th id="hreqdt" class="text-center reqdt">Request Dt.</th>
                                                <th id="hreqamnt" class="text-center reqamnt">Reqest Amount</th>
                                                <th id="hamntasi" class="text-center reqamntasign">Amount Assigned.</th>
                                                <th id="hamntpen" class="text-center asignpending">Assignment Pending</th>
                                                <th id="hpfrt" class="text-center pfrtime">PFR Time</th>
                                                <th id="hreqby" class="text-center reqby">Req. By</th>
                                                <th id="hresper" class="text-center respnp">Responsible Person</th>
                                                <th id="hsts" class="text-center sts">Status</th>
                                                <th id="hstsd" class="text-center stsdt">Status Details</th>
                                                <th id="hup" class="text-center upd">Update</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (!(isset($_GET['tab_type']))) {
                                                $result1 = "SELECT a.pay_request_id,a.payreq_dt,a.organisation_id,a.payreq_amt,a.payreq_by_id,a.pr_num,b.prjid,b.subprj_id,b.pfr_comp_time,b.res_person,b.id as otherid,b.othrhead,b.prtclr,b.attachments,x.organisation,y.pname,z.spname,zz.fullname as rqstperson,g.fullname as resPerson, ss.*,ss.id as pfrid FROM fin_all_pay_request a LEFT JOIN fin_payment_request_others b ON (b.payreq_id = a.pay_request_id) LEFT JOIN prj_organisation x ON (x.id =a.organisation_id) LEFT JOIN prj_project y ON(y.id =b.prjid) LEFT JOIN prj_subproject z ON(z.id =b.subprj_id) LEFT JOIN mstr_emp zz ON(zz.id = a.payreq_by_id) LEFT JOIN mstr_emp g ON (g.id = b.res_person) LEFT JOIN pfr ss ON (ss.fin_oth_req_id =b.id) WHERE a.payreq_status='1' AND a.request_for='Others' ";
                                            }
                                            if ((isset($ttype)) && $ttype == "pending") {
                                                $result1 = "SELECT a.pay_request_id,a.payreq_dt,a.organisation_id,a.payreq_amt,a.payreq_by_id,a.pr_num,b.prjid,b.subprj_id,b.pfr_comp_time,b.res_person,b.id as otherid,b.othrhead,b.prtclr,b.attachments,x.organisation,y.pname,z.spname,zz.fullname as rqstperson, g.fullname as resPerson,  ss.*,ss.id as pfrid FROM fin_all_pay_request a LEFT JOIN fin_payment_request_others b ON (b.payreq_id = a.pay_request_id) LEFT JOIN prj_organisation x ON (x.id =a.organisation_id) LEFT JOIN prj_project y ON(y.id =b.prjid) LEFT JOIN prj_subproject z ON(z.id =b.subprj_id) LEFT JOIN mstr_emp zz ON(zz.id = a.payreq_by_id)  LEFT JOIN mstr_emp g ON (g.id = b.res_person) LEFT JOIN pfr ss ON (ss.fin_oth_req_id =b.id) WHERE a.payreq_status='1' AND a.request_for='Others' AND (ss.is_sub IS NULL OR ss.apv_status='6' OR ss.apv_status='3' ) ";
                                            }
                                            if ((isset($ttype)) && $ttype == "complet") {
                                                $result1 = "SELECT a.pay_request_id,a.payreq_dt,a.organisation_id,a.payreq_amt,a.payreq_by_id,a.pr_num,b.prjid,b.subprj_id,b.pfr_comp_time,b.res_person,b.id as otherid,b.othrhead,b.prtclr,b.attachments,x.organisation,y.pname,z.spname,zz.fullname as rqstperson, g.fullname as resPerson, ss.*,ss.id as pfrid FROM fin_all_pay_request a LEFT JOIN fin_payment_request_others b ON (b.payreq_id = a.pay_request_id) LEFT JOIN prj_organisation x ON (x.id =a.organisation_id) LEFT JOIN prj_project y ON(y.id =b.prjid) LEFT JOIN prj_subproject z ON(z.id =b.subprj_id) LEFT JOIN mstr_emp zz ON(zz.id = a.payreq_by_id) LEFT JOIN mstr_emp g ON (g.id = b.res_person) LEFT JOIN pfr ss ON (ss.fin_oth_req_id =b.id) WHERE a.payreq_status='1' AND a.request_for='Others' AND (a.payreq_amt = ss.total_amnt OR ss.is_sub = '1') AND ss.apv_status NOT IN ('6','3') ";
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
</div>

<?php require_once('../../new_footer.php'); ?>

<script>
    $(document).ready(function() {
        let th = $('#AllPFRtable th').map(function() {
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
                    $('#AllPFRtable td, #AllPFRtable th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#AllPFRtable td, #AllPFRtable th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#AllPFRtable td, #AllPFRtable th').toggle(status);
            } else {
                $('#AllPFRtable td:nth-child(' + (th.indexOf(value) + 1) + '), #AllPFRtable th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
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
            load_data(current, start, typeS);
        } else {
            var len = altbsurch.length;
            if (len === 3 || len >= 3) {
                load_data(current, start, typeS);
            }
        }
    }

    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLsPFR', window.location.href);
    }

    function clearForm() {
        $("#fdate, #todate, #altbsurch").val("");
        $("#crname, #pnam, #spnam, #reqby,#resperson, #reqamnt, #status2")
            .prop("selectedIndex", 0).trigger("change");

        if (shouldTriggerChange) {
            load_data('', 0, '1');
        }
    }

    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;
        load_data('', 0, '1');
    }

    function load_data(current, start, getType) {
        // alert( 'me')
        var limit = $('#maxRows').val();
        $('#AllPFRtable td, #AllPFRtable th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "al"
        if (start != "") {
            var start = "<?php //echo $_SESSION['pgNum']; 
                            ?>";
        }
        var query = "<?php echo $result1; ?>";
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var crname = $('#crname').val();
        var pnam = $('#pnam').val();
        var spnam = $('#spnam').val();
        var reqby = $('#reqby').val();
        var resperson = $('#resperson').val();
        var reqamnt = $('#reqamnt').val();
        var altbsurch = $('#altbsurch').val();
        if (fdt != '' && tdt != '') {
            query += " AND `a`.`payreq_dt` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
        } else if (fdt != '') {
            query += " AND `a`.`payreq_dt` = '" + fdt + "' ";
        } else if (tdt != '') {
            query += " AND `a`.`payreq_dt` = '" + tdt + "' ";
        }
        if (crname != '') {
            query += " AND a.`organisation_id` ='" + crname + "' ";
        }
        if (pnam != '') {
            query += " AND b.`prjid`='" + pnam + "' ";
        }
        if (spnam != '') {
            query += " AND b.`subprj_id`='" + spnam + "'";
        }
        if (reqby != '') {
            query += " AND a.`payreq_by_id` = '" + reqby + "'";
        }
        if (resperson != '') {
            query += " AND b.`res_person` = '" + resperson + "'";
        }
        if (reqamnt != '') {
            query += " AND a.`payreq_amt` = '" + reqamnt + "'";
        }
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(`a`.`payreq_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR  x.organisation LIKE '%" + altbsurch + "%' OR DATE_FORMAT(b.`pfr_comp_time`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR z.spname LIKE '%" + altbsurch + "%' OR y.`pname` LIKE '%" + altbsurch + "%' OR a.`payreq_amt` LIKE '%" + altbsurch + "%' OR zz.`fullname` LIKE '%" + altbsurch + "%' OR g.`fullname` LIKE '%" + altbsurch + "%' OR ss.`amnt_pending` LIKE '%" + altbsurch + "%' )";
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
            sortby = " ORDER BY `a`.`id` DESC ";
        }
        if (field == 'sn') {
            query += "  ORDER BY `a`.`id` ";
        }
        if (field == 'hcrname') {
            query += " ORDER BY `x`.`organisation` ";
        }
        if (field == 'hpname') {
            query += "  ORDER BY `y`.`pname` ";
        }
        if (field == 'hsubname') {
            query += "  ORDER BY `z`.`spname` ";
        }
        if (field == 'hreqdt') {
            query += "  ORDER BY `a`.`payreq_dt` ";
        }
        if (field == 'hreqamnt') {
            query += " ORDER BY `a`.`payreq_amt` ";
        }
        if (field == 'hamntasi') {
            query += " ORDER BY `ss`.`total_amnt` ";
        }
        if (field == 'hamntpen') {
            query += " ORDER BY `ss`.`amnt_pending` ";
        }
        if (field == 'hpfrt') {
            query += " ORDER BY `b`.`pfr_comp_time` ";
        }
        if (field == 'hreqby') {
            query += " ORDER BY `rqstperson` ";
        }
        if (field == 'hresper') {
            query += " ORDER BY `rqstperson` ";
        }
        if (field == 'hsts') {
            query += " ORDER BY `ss`.`apv_status` ";
        }
        query += sortby;
        console.log(query);

        if (getType == '99' || getType == '999') { // 99 listting column excel  // 999 = all excel type
            $.ajax({
                url: "downExlpfrList.php",
                method: "POST",
                data: {
                    query: query,
                    caltype: getType
                },
                responseType: 'blob',
                success: function(data) {
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'PFR Report List.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
        } else {
            $.ajax({
                url: "get_pfr_list.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    pageName: pgNm,
                    start: start,
                    URL:1,//All_PFR Menu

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
        load_data(current, '');
    }
    $(document).ready(function() {
        load_data();
        $('#AllPFRtable th').addClass('sorting');
    });
    $('#AllPFRtable th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#AllPFRtable th').removeClass('desc');
            $('#AllPFRtable th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#AllPFRtable th').removeClass('desc');
            $('#AllPFRtable th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
</script>