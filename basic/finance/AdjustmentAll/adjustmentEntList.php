<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once('../dbFun.php');
require_once '../../new_header.php';
$db = new Dbfun($con);
$ttype = $_GET['tab_type'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Transport invocie Entry list . By Sreedhar Panigrahi
# About Page: This page is used for Tranport Invoice list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 04-03-2023 
# Database Tables: transport_actn_history,transport_details,transport_entry
//======================================================================================
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Adjustment Invoice: Suryam Group</title>
<link rel="stylesheet" href="custome_sty_Srp.css">
<style type="text/css">
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    #AdjustmentEntList thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #AdjustmentEntList thead {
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
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <?php
                                if (!(isset($_GET['tab_type'])) && $_GET['tab_type'] == "") {
                                    $atv = 'active';
                                } else {
                                    $atv = "";
                                } ?>
                                <?php if ((isset($_GET['tab_type'])) && $_GET['tab_type'] == "pending") {
                                    $patv = 'active';
                                } else {
                                    $patv = "";
                                } ?>
                                <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "apprv") {
                                    $eatv = 'active';
                                } else {
                                    $eatv = "";
                                } ?>
                                <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "recheck") {
                                    $reatv = 'active';
                                } else {
                                    $reatv = "";
                                }
                                if (isset($_GET['tab_type']) && $_GET['tab_type'] == "cancel") {
                                    $ratv = 'active';
                                } else {
                                    $ratv = "";
                                }
                                if (isset($_GET['tab_type']) && $_GET['tab_type'] == "hold") {
                                    $hltv = 'active';
                                } else {
                                    $hltv = "";
                                }

                                $all_list = mysqli_query($con, "SELECT COUNT(id) AS allcount FROM `adjustment_entry` WHERE `status` !='13' ");
                                $resultsp1 = mysqli_fetch_object($all_list);

                                $url = "finance/AdjustmentAll/adjustmentEntList.php";
                                $menuid = getMenuById($con, $url);

                                $pen_list = mysqli_query($con, "SELECT COUNT(id) AS penCount FROM `adjustment_entry` WHERE `status` IN ('0','2') ");
                                $resultsp12 = mysqli_fetch_object($pen_list);
                                $panlistc = $resultsp12->penCount;

                                $appvlist = mysqli_query($con, "SELECT COUNT(id) AS apvlistcount FROM adjustment_entry WHERE  `status` ='1' ");
                                $apvlistf = mysqli_fetch_object($appvlist);
                                $apvlist = $apvlistf->apvlistcount;

                                $canclist = mysqli_query($con, "SELECT COUNT(id) AS canlistcount FROM adjustment_entry WHERE   `status` ='6' ");
                                $canlistf = mysqli_fetch_object($canclist);
                                $canlist = $canlistf->canlistcount;

                                $Rechecklist = mysqli_query($con, "SELECT COUNT(id) AS recheck FROM adjustment_entry WHERE   `status` ='3' ");
                                $Rechecklistf = mysqli_fetch_object($Rechecklist);
                                $Reclist = $Rechecklistf->recheck;

                                $Holdck_list = mysqli_query($con, "SELECT COUNT(id) AS hold FROM adjustment_entry WHERE status='4'  ");
                                $resultspf = mysqli_fetch_object($Holdck_list);
                                $Holdist = $resultspf->hold;

                                ?>

                                <li class="<?php echo $atv; ?>"><a href="adjustmentEntList.php">All <span class="badge badge-pill badge-primary   "> <?php echo $resultsp1->allcount; ?></span> </a></li>
                                <li class="<?php echo $patv; ?>"><a href="adjustmentEntList.php?tab_type=pending"> Pending <span class="badge badge-pill badge-primary   "> <?php echo $panlistc; ?></span> </a></li>

                                <li class="<?php echo $eatv; ?>"><a href="adjustmentEntList.php?tab_type=apprv">Approve <span class="badge badge-pill badge-primary"><?php echo $apvlist ?></span></a></li>

                                <li class="<?php echo $ratv; ?>"><a href="adjustmentEntList.php?tab_type=cancel"> Cancel <span class="badge badge-pill badge-primary   "> <?php echo $canlist; ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="adjustmentEntList.php?tab_type=recheck"> Recheck <span class="badge badge-pill badge-primary   "> <?php echo $Reclist; ?></span></a></li>
                                <li class="<?php echo $hltv; ?>"><a href="adjustmentEntList.php?tab_type=hold"> Hold <span class="badge badge-pill badge-primary   "> <?php echo $Holdist; ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">ADJUSTMENT INVOICES</h5>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right " style="padding: 5px 0 0 0 ;">
                            <div class="list_icon text-right mr-1">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="load_data('', '' , 88)"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download All Excel" onclick="load_data('', '' , 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Normal Excel" onclick="load_data('', '' , 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="adjustmentInEntryForm.php?&prv=mnlst" class="btn btn-danger btn-xs fw-bolder" onclick="storeCurrentPageURL()"> <i class="fa-regular fa-square-plus fa-fade fa-xl" style="color: #000000;"></i> Add Invoice </a>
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
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="inv_numb" id="inv_numb" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Invoice Number</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT DISTINCT a.adj_no FROM `adjustment_entry` a  WHERE a.id IS NOT NULL ORDER BY a.adj_no ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $invno = $res->adj_no;
                                                            ?>
                                                                <option value="<?php echo $invno; ?>"><?php echo $invno ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Organisation Name</option>

                                                            <?php $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` ORDER BY `organisation` ASC ");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                                <option value="<?php echo $fetchemprs->id; ?>"> <?php echo $fetchemprs->organisation; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="prj_name" id="prj_name" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Project Name</option>
                                                        <?php
                                                        $fetchdept = mysqli_query($con, "SELECT id,pname FROM `prj_project` WHERE status='1' ORDER BY `id` DESC ");
                                                        while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                            $pname =  $fetchdeptrs->pname;
                                                            $id =  $fetchdeptrs->id;
                                                        ?>
                                                            <option value="<?php echo $id; ?>"><?php echo $pname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="sprj_name" id="sprj_name" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Sub-Project Name</option>
                                                        <?php
                                                        $fetchdept = mysqli_query($con, "SELECT id,spname FROM `prj_subproject` WHERE status='1' ORDER BY `id` DESC ");
                                                        while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                            $spname =  $fetchdeptrs->spname;
                                                            $id =  $fetchdeptrs->id;
                                                        ?>
                                                            <option value="<?php echo $id; ?>"><?php echo $spname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="totAmount" id="totAmount" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Invoice Amount</option>
                                                            <?php
                                                            $fetchdept = mysqli_query($con, "SELECT DISTINCT InvAmount FROM `adjustment_entry` ORDER BY `InvAmount` ASC ");

                                                            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                                $InvAmount =  $fetchdeptrs->InvAmount;
                                                            ?>
                                                                <option value="<?php echo $InvAmount; ?>"><?php echo $InvAmount; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="crtedBy" id="crtedBy" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Created By</option>
                                                            <?php
                                                            $fetchdept = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` ORDER BY `fullname` ASC ");

                                                            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                                $fullname =  $fetchdeptrs->fullname;
                                                                $id =  $fetchdeptrs->id;
                                                            ?>
                                                                <option value="<?php echo $id; ?>"><?php echo $fullname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="status" id="status" class="form-control select2" <?php if (isset($_GET['tab_type'])) {
                                                                                                                            echo 'disabled';
                                                                                                                        } ?> onChange="load_data('', 0,'1')">
                                                            <option value="">Approval Status</option>
                                                            <option value="2" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'pending') {
                                                                                    echo 'selected';
                                                                                } ?>> Pending</option>
                                                            <option value="1" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'apprv') {
                                                                                    echo 'selected';
                                                                                } ?>>Approved</option>
                                                            <option value="3" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'recheck') {
                                                                                    echo 'selected';
                                                                                } ?>>Recheck</option>
                                                            <option value="4" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'hold') {
                                                                                    echo 'selected';
                                                                                } ?>>Hold</option>
                                                            <option value="6" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'cancel') {
                                                                                    echo 'selected';
                                                                                } ?>>Cancel</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group input-group ">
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
                                                                <option value="10">10</option>
                                                                <option value="25">25</option>
                                                                <option value="50">50</option>
                                                                <option value="100">100</option>
                                                                <option value="200">200</option>

                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="prtculrs" id="prtculrs" class="form-control select2" onChange="load_data('', 0,'1');getName(this.value);">
                                                            <option value=""> Particulars </option>
                                                            <?php
                                                            $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype`  WHERE `status`='1'");
                                                            while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                                $subtypenm = $fthbms->subtypenm;
                                                                $subtypenm = ucwords(strtolower($subtypenm)); ?>
                                                                <option value="<?php echo $fthbms->id; ?>"><?= $subtypenm ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1" id="SubFilterList">
                                                    </div>
                                                </div>

                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="AdjustmentEntList" style="margin-bottom:0px">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="slno" class="text-center fw-bold">S/N</th>
                                                <th id="InvNo" class="text-center fw-bold">Invoice No.</th>
                                                <th id="Org" class="text-center fw-bold">Organisation Name</th>
                                                <th id="pname" class="text-center fw-bold">Project Name</th>
                                                <th id="spname" class="text-center fw-bold">Sub-Project Name</th>
                                                <th id="" class="text-center fw-bold">Debit Party</th>
                                                <th id="" class="text-center fw-bold">Credit Party</th>
                                                <th id="TotAmnt" class="text-center fw-bold">Invoice Value</th>
                                                <th id="InvDt" class="text-center fw-bold">Invoice Dt</th>
                                                <th id="CrBy" class="text-center fw-bold">Created By</th>
                                                <th id="CrOn" class="text-center fw-bold">Created On</th>
                                                <th id="sts" class="text-center fw-bold">Status</th>
                                                <th id="stsDtls" class="text-center fw-bold">Status Details</th>
                                                <th id="actn" class="text-center fw-bold">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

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
    <div id="loader" style="display:none">
        <div id="preloader-background">
            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in">
                <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
            </svg>
        </div>
    </div>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });

    $(document).ready(function() {
        let th = $('#AdjustmentEntList th').map(function() {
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
                    $('#AdjustmentEntList td, #AdjustmentEntList th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#AdjustmentEntList td, #AdjustmentEntList th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#AdjustmentEntList td, #AdjustmentEntList th').toggle(status);
            } else {
                $('#AdjustmentEntList td:nth-child(' + (th.indexOf(value) + 1) + '), #AdjustmentEntList th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>


<script>
    var dk = "<?php echo $_GET['tab_t'] ?>";
    if (dk == '') {
        dk = 'all';
    }

    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLsadj', window.location.href);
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

    // function srclear() {
    //     $("#fdate, #todate, #altbsurch").val("");

    //     $("#inv_numb, #org_name, #totAmount,#crtedBy, #status")
    //         .prop("selectedIndex", 0).trigger("change");

    //     if (shouldTriggerChange) {
    //         load_data('', 0, '1');
    //     }

    // }

    function srclear() {
        location.reload();
    }
    
    function getName(ityp) {
        if (ityp != "") {
            $.ajax({
                url: 'getDetailsField.php',
                data: {
                    action: "getnm",
                    ityp: ityp,
                },
                type: 'POST',
                beforeSend: function () {
                    $("#loader").show(); },
                success: function (response) {
                    setTimeout(function () { $("#loader").hide(); }, 1000);
                    $('#SubFilterList').html(response);
                    $('#SubFilterList select').select2();
                }
            });
        } else {
            $('#SubFilterList').html('');
        }
    }
    


    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;

        load_data('', 0, '1');
    }

    function load_data(current, start, srp) {
        var caltype = srp;
        var limit = $('#maxRows').val();
        $('#sRiD td, #sRiD th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var query = "SELECT a.id AS AdjId, a.adj_no, prj.pname,sprj.spname, a.entry_date, a.manualdate, a.org_id, a.refno, a.enterby,a.empcode, a.status,a.stageNo,a.uniqid,a.InvAmount,b.organisation, c.id as HistyId,c.remark, c.statusDtls FROM `adjustment_entry` a INNER JOIN `adjustment_entry_details` p on (a.id = p.adj_id) LEFT JOIN prj_organisation b ON (a.org_id = b.id) LEFT JOIN prj_project prj ON (prj.id = a.prjId) LEFT JOIN prj_subproject sprj ON (sprj.id =a.sprjId) LEFT JOIN adjustment_actn_history c ON (a.id = c.adj_id AND a.MapCulmn = c.MapCulmn) WHERE a.id IS NOT NULL ";

        var dk = 'Alldata';
        <?php if ($ttype == 'pending') { ?>
            query += " AND (a.status ='0' OR a.status ='2') "
        <?php } else if ($ttype == 'recheck') { ?>
            query += " AND  a.status ='3' ";
        <?php } else if ($ttype == 'cancel') { ?>
            query += " AND a.status ='6' "
        <?php } else if ($ttype == 'apprv') { ?>
            query += " AND a.status ='1' "
        <?php } else if ($ttype == 'hold') { ?>
            query += " AND a.status ='4' "
        <?php }  ?>

        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var fdate = $("#fdate").val();
        var todate = $("#todate").val();
        var inv_numb = $("#inv_numb").val();
        var org_name = $("#org_name").val();
        var prj_name = $("#prj_name").val();
        var sprj_name = $("#sprj_name").val();
        var TotAmnt = $("#totAmount").val();
        var crBy = $("#crtedBy").val();
        var status = $("#status").val();
        var altbsurch = $("#altbsurch").val();
        
        var prtculrs = $("#prtculrs").val();
        var prtculrsNM = $("#nm").length ? $("#nm").val() : "";


        if (fdate !== '' && todate !== '') {
            query += " AND (a.`entry_date` BETWEEN '" + fdate + "' AND '" + todate + "')";
        } else if (fdate !== '') {
            query += " AND a.`entry_date` = '" + fdate + "'";
        } else if (todate !== '') {
            query += " AND a.`entry_date` = '" + todate + "'";
        }
        if (inv_numb != '') {
            query += " AND a.`adj_no` = '" + inv_numb + "'";
        }
        if (org_name != '') {
            query += " AND b.`id` = " + org_name + "";
        }
        if (prj_name != '') {
            query += " AND prjId.`id` = " + prj_name + "";
        }
        if (sprj_name != '') {
            query += " AND a.`sprjId` = " + prj_name + "";
        }
        if (TotAmnt != '') {
            query += " AND a.`InvAmount` = '" + TotAmnt + "'";
        }
        if (crBy != '') {
            query += " AND a.`empcode` = '" + crBy + "'";
        }

        if (status != '' && dk == 'Alldata') {
            if (status == 2) {
                query += " AND (a.`status` = '0' OR a.`status` = '2')";
            } else {
                query += " AND a.`status` = '" + status + "'";
            }
        }
        if (altbsurch != "") {
            query += " AND ( a.`adj_no` LIKE '%" + altbsurch + "%' " +
                "OR b.organisation LIKE '%" + altbsurch + "%' " +
                "OR a.InvAmount LIKE '%" + altbsurch + "%' " +
                "OR a.enterby LIKE '%" + altbsurch + "%' " +
                "OR DATE_FORMAT(a.entry_date, '%d-%m-%Y') LIKE '%" + altbsurch + "%' " +
                "OR DATE_FORMAT(a.manualdate, '%d-%m-%Y') LIKE '%" + altbsurch + "%' " +
                "OR c.remark LIKE '%" + altbsurch + "%' " +
                 "OR prj.pname LIKE '%" + altbsurch + "%' " +
                "OR sprj.spname LIKE '%" + altbsurch + "%' " +
                "OR c.statusDtls LIKE '%" + altbsurch + "%' )";
        }

        if(prtculrs !=''){
            query += " AND p.inv_typ = '" + prtculrs + "' ";
        }
        if(prtculrsNM !=''){
            query += " AND p.nm = '" + prtculrsNM + "' ";
        }

        query += " GROUP BY a.id "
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
        }else if (field == 'spname') {
            query += " ORDER BY `prj`.`pname` ";
        }else if (field == 'pname') {
            query += " ORDER BY `sprj`.`spname` ";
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
        if (caltype == '99' || caltype == '999') {
            $.ajax({
                url: "downExlAdjustmentList.php",
                method: "POST",
                data: {
                    query: query,
                    caltype: caltype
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
                    link.download = 'AdjustmentInvoice.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
        } else if (caltype == '88') {
            var url = "downPDFAdjustmentInvList.php?query=" + encodeURIComponent(query) + "&caltype=" + caltype + "&pageNam=" + dk;
            window.open(url, '_blank'); // Open in new tab
        } else {
            $.ajax({
                url: "ajax_adjustment_list.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    start: start,
                    pageNam: dk,

                },
                beforeSend: function() {
                    // $("#loader").show();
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

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        // alert('dkd');
        load_data();
        $('#AdjustmentEntList th').addClass('sorting');
        $(document).on('change', '#nm', function() {
           load_data('', 0, '1');
        });
    });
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
        load_data();
    });
</script>