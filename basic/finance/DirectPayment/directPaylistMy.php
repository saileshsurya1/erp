<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once('../dbFun.php');
require_once '../../new_header.php';
$db = new Dbfun($con);
$ttype = isset($_GET['tpe']) ? $_GET['tpe'] : 'Alldata';
//======================================================================================
# Module Name: Finance Module
# Page Name: Orher payment REquest reverse mapping  . By Sreedhar Panigrahi
# About Page: This page is used for Orher payment REquest reverse mapping  list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 01-04-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 01-04-2025
# Database Tables: 
//======================================================================================
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Direct Debit Payment: Suryam Group</title>
<link rel="stylesheet" href="custome_sty_Srp.css">
<style type="text/css">
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    .vlnSp {
        vertical-align: middle !important;
    }

    #directPayment thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #directPayment thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
</style>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center"> My Direct Debit Payments </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 pull-left px-2">
                            <?php
                            if (!isset($_GET['tpe'])) {
                                $bgc = '#007BFF; color:black';
                                $atv = 'active';
                            } else {
                                $bgc = 'white';
                                $atv = '';
                            }
                            if (isset($ttype) && $ttype == "apv") {
                                $apvbgc = '#007BFF; color:black';
                                $apvatv = 'active';
                            } else {
                                $apvbgc = 'white';
                                $apvatv = '';
                            }
                            if (isset($ttype) && $ttype == "pen") {
                                $penbgc = '#007BFF; color:black';
                                $penatv = 'active';
                            } else {
                                $penatv = 'white';
                                $penatv = '';
                            }
                            if (isset($ttype) && $ttype == "rhk") {
                                $pgc = '#007BFF; color:black';
                                $patv = 'active';
                            } else {
                                $pgc = 'white ';
                                $patv = '';
                            }
                            if (isset($ttype) && $ttype == "rj") {
                                $rjbgc = '#007BFF; color:black';
                                $rjatv = 'active';
                            } else {
                                $rjbgc = 'white';
                                $rjatv = '';
                            }
                            if (isset($ttype) && $ttype == "hld") {
                                $hldbgc = '#007BFF; color:black';
                                $hldatv = 'active';
                            } else {
                                $hldbgc = 'white';
                                $hldatv = '';
                            }

                            $allcount = $db->noofRecordcheck('id', "fin_direct_payments", "createdBy='$sessionid'", '');
                            $recheckCount = $db->noofRecordcheck('id', "fin_direct_payments", "status='3' AND createdBy='$sessionid'", '');
                            $apvatvCount = $db->noofRecordcheck('id', "fin_direct_payments", "status='1' AND createdBy='$sessionid'", '');
                            $penatvCount = $db->noofRecordcheck('id', "fin_direct_payments", "status in ('0','2') AND createdBy='$sessionid'", '');
                            $rjatvCount = $db->noofRecordcheck('id', "fin_direct_payments", "status='6' AND  createdBy='$sessionid'", '');
                            $hldatvCount = $db->noofRecordcheck('id', "fin_direct_payments", "status='4' AND createdBy='$sessionid' ", '');
                            if ($allcount == '') $allcount = 0;
                            if ($penatvCount == '') $penatvCount = 0;
                            if ($apvatvCount == '') $apvatvCount = 0;
                            if ($recheckCount == '') $recheckCount = 0;
                            if ($rjatvCount == '') $rjatvCount = 0;
                            if ($hldatvCount == '') $hldatvCount = 0;
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="directPaylistMy.php" style="<?php echo  $bgc; ?>;border-bottom: none;"> All <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $allcount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $penatv; ?>"><a href="directPaylistMy.php?tpe=pen" style="<?php echo  $penbgc; ?>;border-bottom: none;"> Pendings <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $penatvCount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $patv; ?>"><a href="directPaylistMy.php?tpe=rhk" style="<?php echo  $pgc; ?>;border-bottom: none;"> Rechecked <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $recheckCount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $rjatv; ?>"><a href="directPaylistMy.php?tpe=rj" style="<?php echo  $rjbgc; ?>;border-bottom: none;"> Rejected <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $rjatvCount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $hldatv; ?>"><a href="directPaylistMy.php?tpe=hld" style="<?php echo  $hldbgc; ?>;border-bottom: none;"> Hold <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $hldatvCount; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $apvatv; ?>"><a href="directPaylistMy.php?tpe=apv" style="<?php echo  $apvbgc; ?>;border-bottom: none;"> Approved <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $apvatvCount; ?> </span></a></li>
                            </ul>
                        </div>
                        <div class=" col-lg-2 col-md-2 col-sm-12 col-xs-12 panel-title pull-right" style="padding:7px 4px">
                            <div style="margin-left: auto; width:fit-content;">
                                <button class="btn btn-danger" data-toggle="modal" data-target="#paymentTypeModal" title="Add Payment">Add Payment</button>
                                 <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="load_data('', '' , 88)"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a> 
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download All Excel" onclick="load_data('', '' , 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                 <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Normal Excel" onclick="load_data('', '' , 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> 
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="fdate" class="form-control" id="fdate" value="" oninput="handleDateSelection()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="edate" class="form-control" id="todate" value="" oninput="handleDateSelection()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="reqType" id="reqType" class="form-control select2" onChange="load_data('', 0,'1')">
                                                           <option value="">Request Type</option>
                                                            <option value="1">Debit to PO</option>
                                                            <option value="2">Debit to PO & Leadger</option>
                                                            <option value="3">Debit to JO</option>
                                                            <option value="4">Debit to JO & Leadger</option>
                                                            <option value="5">Debit to Leadger</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="reqNo" id="reqNo" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Request Number</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT DISTINCT reqNo FROM `fin_direct_payments` ORDER BY reqNo ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $reqNo = $res->reqNo; ?>
                                                                <option value="<?php echo $reqNo; ?>"><?php echo $reqNo; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="orgName" id="orgName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Organisation Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.organisation FROM `prj_organisation` a  WHERE status='1' AND a.id IS NOT NULL ORDER BY a.organisation ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $organisation = $res->organisation;
                                                                $organisationId = $res->id; ?>
                                                                <option value="<?php echo $organisationId; ?>"><?php echo $organisation; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="prjName" id="prjName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Project Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.pname FROM `prj_project` a  WHERE status='1' AND  a.id IS NOT NULL ORDER BY a.pname ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $pname = $res->pname;
                                                                $pnameId = $res->id; ?>
                                                                <option value="<?php echo $pnameId; ?>"><?php echo $pname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="spjName" id="spjName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Sub-Project Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.spname FROM `prj_subproject` a  WHERE status='1' AND  a.id IS NOT NULL ORDER BY a.spname ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $spname = $res->spname;
                                                                $spnameId = $res->id; ?>
                                                                <option value="<?php echo $spnameId; ?>"><?php echo $spname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                        
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <?php
                                                        $statusOptions = [
                                                            "pen" => ["value" => "0", "label" => "Pending"],
                                                            "apv" => ["value" => "1", "label" => "Approved"],
                                                            "rhk" => ["value" => "3", "label" => "Rechecked"],
                                                            "hld" => ["value" => "4", "label" => "Hold"],
                                                            "rjd" => ["value" => "6", "label" => "Rejected"],
                                                        ];
                                                        $selectedType = $_GET['tpe'] ? $_GET['tpe'] : '';
                                                        ?>
                                                        <select name="statusF" id="statusF" class="form-control select2" onChange="load_data('', 0, '1')">
                                                            <option value="">Approval Status</option>
                                                            <?php foreach ($statusOptions as $key => $option): ?>
                                                                <option value="<?php echo $option['value']; ?>" <?php echo ($selectedType === $key) ? 'selected' : ''; ?>> - <?php echo $option['label']; ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="maptoNo" id="maptoNo" class="form-control select2" onChange="load_data('', 0, '1')">
                                                            <option value="">Order Number (PO/JO)</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT DISTINCT (paymentTypTo_no) AS mapToNo,paymentTpyTo FROM `fin_direct_payments` WHERE paymentTypTo_no IS NOT NULL AND paymentTypTo_no !='' ORDER BY paymentTypTo_no ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $mapToNo = $res->mapToNo;
                                                                $maptoNoShow = '';
                                                                $mapto_colmn = $res->paymentTpyTo;
                                                                if ($mapto_colmn == 'prj_joborder_req') $maptoNoShow = 'JO- ' . $mapToNo;
                                                                if ($mapto_colmn == 'prj_po_order') $maptoNoShow = 'PO- ' . $mapToNo;
                                                                ?>

                                                                <option value="<?php echo $mapToNo; ?>"> <?php echo $maptoNoShow; ?></option>
                                                            <?php }; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="headNm" id="headNm" class="form-control select2" onChange="load_data('', 0,'1'); fetchSelectBOx();">
                                                            <option value="">Select Head</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT id,lnkwith, subtypenm FROM fin_grouping_subtype WHERE id IN ('1','2','3','11','12','70','73','78','108') ORDER BY subtypenm ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                echo "<option value='{$res->id}'>{$res->subtypenm}</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" id="loadSelectBox"></div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstSurp('', 0,'1')">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" onClick="load_data('', 0,'1')"><i class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                                        <div class="text-center">
                                                            <input type="button" value="Clear" class="btn btn-success form-control" onclick="srclear()">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="dropdown">
                                                            <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0">
                                                        <div class="num_rows ">
                                                            <select class="form-control" name="state" id="maxRows" onchange="load_data(1,'','1')">
                                                                <option value="10"> 10 </option>
                                                                <option value="25"> 25 </option>
                                                                <option value="50"> 50 </option>
                                                                <option value="100"> 100 </option>
                                                                <option value="200"> 200 </option>
                                                                <option value="500"> All (Max 500) </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="directPayment" style="margin-bottom:0px">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center vlnSp" id="sl">Sl. No</th>
                                                <th class="text-center vlnSp" id="RqTyp">Req. Type</th>
                                                <th class="text-center vlnSp" id="RqNo">Req. No.</th>
                                                <th class="text-center vlnSp" id="org">Organiation</th>
                                                <th class="text-center vlnSp" id="pnm">Project</th>
                                                <th class="text-center vlnSp" id="spnm">Sub-Project</th>
                                                <th class="text-center vlnSp" id="head">Head</th>
                                                <th class="text-center vlnSp" id="">Particular</th>
                                                <th class="text-center vlnSp" id="OrdNo">Order No.</th>
                                                <th class="text-center vlnSp" id="raAmnt">Req. Amount</th>
                                                <th class="text-center vlnSp" id="crBy">Created By</th>
                                                <th class="text-center vlnSp" id="crDt">Created Dt.</th>
                                                <th class="text-center vlnSp" id="sts">Status.</th>
                                                <th class="text-center vlnSp" id="stsd">Status Details</th>
                                                <th class="text-center vlnSp" id="">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query = "SELECT x.id AS DirectId, x.*, a.fullname, b.organisation, c.pname, d.spname, g.subtypenm, g.lnkwith, g.col_nm FROM `fin_direct_payments` x INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) INNER JOIN fin_grouping_subtype g ON (g.id = x.paymentLdrHdId) WHERE x.createdBy ='$sessionid' "
                                            ?>

                                        </tbody>
                                    </table>


                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                    <div id="rows_count" style="margin-top:10px"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="Loader"></div>
</div>
<!-- Modal -->
<div class="modal fade" id="paymentTypeModal" tabindex="-1" role="dialog" aria-labelledby="paymentTypeModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="paymentTypeModalLabel">Select Payment Type to Add</h4>
            </div>
            <div class="modal-body">
                <div class="list-group">
                    <a href="#" class="btn btn-primary btn-block mb-1" onclick="openChildTab('addDirectPOpayment.php'); return false;" style="cursor:pointer;">Debit to PO</a>
                    <a href="#" class="btn btn-success btn-block mb-1" onclick="openChildTab('addDirectJOpayment.php'); return false;" style="cursor:pointer;">Debit to JO</a>
                    <a href="#" class="btn btn-info btn-block mb-1" onclick="openChildTab('addDirectPOledger.php'); return false;" style="cursor:pointer;">Debit to PO with Ledger</a>
                    <a href="#" class="btn btn-warning btn-block mb-1" onclick="openChildTab('addDirectJOledger.php'); return false;" style="cursor:pointer;">Debit to JO with Ledger</a>
                    <!--<a href="#" class="btn btn-danger btn-block mb-1" onclick="openChildTab('addDirectLedger.php'); return false;" style="cursor:pointer;" disabled>Old Debit to Ledger (Only for Ref.)</a>-->
                    <a href="#" class="btn btn-github btn-block mb-1" onclick="openChildTab('addDirectLedger_newDev.php'); return false;" style="cursor:pointer;">New Debit to Ledger</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<!-- Script for the Filter button cilck to show the table column -->
<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
    $(document).ready(function() {
        let th = $('#directPayment th').map(function() {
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
                    $('#directPayment td, #directPayment th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#directPayment td, #directPayment th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#directPayment td, #directPayment th').toggle(status);
            } else {
                $('#directPayment td:nth-child(' + (th.indexOf(value) + 1) + '), #directPayment th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>

<script>
    var dk = "<?php echo $_GET['tpe'] ?>";
    if (dk == '') {
        dk = 'Alldata';
    }
    
    const sripOpenWindows = {};
    function openChildTab(url) {
        // If already opened and not closed, focus it and alert the user
        if (sripOpenWindows[url] && !sripOpenWindows[url].closed) {
            alert("You have already opened this form page.\nPlease complete or close it before opening again.");
            sripOpenWindows[url].focus();
            return;
        }
        // Otherwise open and store reference
        const win = window.open(url, '_blank');
        if (win) {
            sripOpenWindows[url] = win;
    
            // Optional: clean up if child window is closed manually
            const timer = setInterval(() => {
                if (win.closed) {
                    clearInterval(timer);
                    delete sripOpenWindows[url];
                }
            }, 500);
            
            win.focus();
        } else {
            alert("Popup blocked. Please allow popups for this site.");
        }
    }



    function fetchSelectBOx() {
        var headNm = $("#headNm").val();
        if (headNm !== '') {
            $.ajax({
                url: "getDetailsofThis.php",
                method: "POST",
                data: {
                    action: 'SelectOptionFetch',
                    headNm: headNm
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    setTimeout(function() {
                        $("#Loader").html('');
                        $("#loadSelectBox").html(data);
                        $(".select2").select2();
                    }, 1000);
                }
            });
        } else {
            $("#loadSelectBox").html('');
        }
    }

    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLdrpay', window.location.href);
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

    function srclear() {
        location.reload();
    }

    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;

        load_data('', 0, '1');
    }

    function load_data(current, start, srp) {
        if (typeof current === 'undefined' || current === '') {
            current = 1;
        }
        var caltype = srp;
        var limit = $('#maxRows').val();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var query = " <?php echo $query; ?> ";


        <?php if ($ttype == 'pen') { ?>
            query += " AND (x.status ='0' OR x.status ='2') "
        <?php } else if ($ttype == 'rhk') { ?>
            query += " AND  x.status ='3' ";
        <?php } else if ($ttype == 'rj') { ?>
            query += " AND x.status ='6' "
        <?php } else if ($ttype == 'apv') { ?>
            query += " AND x.status ='1' "
        <?php } else if ($ttype == 'hld') { ?>
            query += " AND x.status ='4' "
        <?php }  ?>

        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }

        var fdate = $("#fdate").val();
        var todate = $("#todate").val();
        var reqType = $("#reqType").val();
        var reqNo = $("#reqNo").val();
        var orgName = $("#orgName").val();
        var prjName = $("#prjName").val();
        var spjName = $("#spjName").val();
        // var empName = $("#empName").val();
        var headNm = $("#headNm").val();
        var maptoNo = $("#maptoNo").val();
        var reqAmount = $("#reqAmount").val();

        if ($('#prtclrNm').length) {
            var prtclrNm = $("#prtclrNm").val();
        }
        var altbsurch = $("#altbsurch").val();
        var statusF = $("#statusF").length ? $("#statusF").val() : "";


        if (fdate !== '' && todate !== '') {
            query += " AND DATE(x.createdDt) BETWEEN STR_TO_DATE('" + fdate + "', '%Y-%m-%d') AND STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
        } else if (fdate !== '') {
            query += " AND DATE(x.createdDt) = STR_TO_DATE('" + fdate + "', '%Y-%m-%d')";
        } else if (todate !== '') {
            query += " AND DATE(x.createdDt) = STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
        }
        
        if (reqType != '') {
            query += " AND x.paymentType_code = '" + reqType + "'";
        }
        if (reqNo != '') {
            query += " AND x.reqNo = '" + reqNo + "'";
        }
        if (orgName != '') {
            query += " AND x.orgId = " + orgName + "";
        }
        if (prjName != '') {
            query += " AND x.prjId = '" + prjName + "'";
        }
        if (spjName != '') {
            query += " AND x.sprjId = '" + spjName + "'";
        }
        // if (empName != '') {
        //     query += " AND x.createdBy = '" + empName + "'";
        // }
        if (headNm != '') {
            query += " AND x.paymentLdrHdId = '" + headNm + "'";
        }
        
        if (maptoNo != '') {
            query += " AND x.paymentTypTo_no = '" + maptoNo + "'";
        }

        if (($('#prtclrNm').length) && prtclrNm != '') {
            query += " AND x.paymentLedgerTo_no = '" + prtclrNm + "'";
        }

        if (statusF != '' && dk == 'Alldata') {
            if (statusF == 0) {
                query += " AND (x.`status` = '0' OR x.`status` = '2')";
            } else {
                query += " AND x.`status` = '" + statusF + "'";
            }
        }


        if (altbsurch != "") {

            query += "AND ( x.reqNo  LIKE '%" + altbsurch + "%' " +
                " OR x.paymentType LIKE '%" + altbsurch + "%' " +
                " OR a.fullname LIKE '%" + altbsurch + "%' " +
                " OR b.organisation LIKE '%" + altbsurch + "%' " +
                " OR c.pname LIKE '%" + altbsurch + "%' " +
                " OR d.spname LIKE '%" + altbsurch + "%' " +
                " OR DATE_FORMAT(x.createdDt, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' )";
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
            sortby = " ORDER BY x.id DESC ";
        }
        if (field == 'sl') {
            query += " ORDER BY x.id ";
        }
        if (field == 'RqTyp') {
            query += " ORDER BY x.paymentType ";
        }
        if (field == 'RqNo') {
            query += " ORDER BY x.reqNo ";
        }
        if (field == 'org') {
            query += " ORDER BY b.organisation ";
        }
        if (field == 'pnm') {
            query += " ORDER BY c.pname ";
        }
        if (field == 'spnm') {
            query += " ORDER BY d.spname ";
        }
        if (field == 'head') {
            query += " ORDER BY g.subtypenm ";
        }
        if (field == 'raAmnt') {
            query += " ORDER BY x.reqAmount ";
        }
        if (field == 'crBy') {
            query += " ORDER BY a.fullname ";
        }
        if (field == 'crDt') {
            query += " ORDER BY x.createdDt ";
        }
        if (field == 'sts') {
            query += " ORDER BY x.status ";
        }
        if (field == 'stsd') {
            query += " ORDER BY x.stageNo ";
        }
        if (field == 'OrdNo') {
            query += " ORDER BY x.paymentTypTo_no ";
        }


        query += sortby;
        if (caltype == '99' || caltype == '999') {
            
                        //rashmi's all activity start
            if (caltype == '99')
                allActivity('Excel Data');
            else if (caltype == '999')
                allActivity('All Excel Data');
            //rashmi's all activity start
            
            $.ajax({
                url: "downEXLdirectDebit.php",
                method: "POST",
                data: {
                    query: query,
                    caltype: caltype,
                    pageNam: dk,
                    returntype:'lst3'
                },
                beforeSend: function() {
                    $("#loader").show();
                },
                responseType: 'blob',
                success: function(data) {
                    setTimeout(function() {
                        $("#loader").hide();
                    }, 1000);
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'Direct_debit_Payments.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
        } else if (caltype == '88') {
            
             //Rashmi's All activity Start
            allActivity('PDF data');
            //Rashmi's All activity End
            
            var url = "downPDFdirectDebit.php?query=" + encodeURIComponent(query) + 
              "&caltype=" + encodeURIComponent(caltype) + 
              "&pageNam=" + encodeURIComponent(dk) + 
              "&headType=" + encodeURIComponent("My Direct Debit Payments");
                      
            window.open(url, '_blank'); // Open in new tab
        } else {
            $.ajax({
                url: "ajax_directPayData.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    start: start,
                    pageNam: dk,
                    returntype:'lst3'
                },
                beforeSend: function() {
                    $("tbody").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);

                }
            })
        }

    }
    
        //Rashmi's All activity start
    var module = "Finance";
    var sub_module = "Direct Debit Payments";
    var sub_sub_module = "My Payment Request";
    var sub_sub_module2 = "My Direct Debit Payments";
    var module_dtls = "finance/DirectPayment/directPaylistMy.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

    function allActivity(action) {
        $.ajax({
            url: activity_url,
            method: "POST",
            data: {
                module: module,
                sub_module: sub_module,
                sub_sub_module: sub_sub_module,
                sub_sub_module2: sub_sub_module2,
                sts_dtls: action,
                module_dtls: module_dtls,
                ip_address: ip_address,
                sessionid: sessionid,
            },
            success: function(response) {
                console.log("All Activity:", response);
            },
            error: function(xhr, status, error) {
                console.error("Error in All Activity AJAX request:", error);
            },
        });
    }
    //Rashmi's All activity end
    

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function() {
        // alert('dkd');
        load_data();
        $('#directPayment th').addClass('sorting');
        $(document).on('change', '#nm', function() {
            load_data('', 0, '1');
        });
    });

    $('#directPayment th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#directPayment th').removeClass('desc');
            $('#directPayment th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#directPayment th').removeClass('desc');
            $('#directPayment th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
</script>