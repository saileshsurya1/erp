<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../dbFun.php');
// include('../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
//======================================================================================
# Module Name: Finance Module
# Page Name: Adjustment Entry Voucher Entry List. 
# About Page: This page is used for Detect proxy payment and transction.
# Creation By: Sreedhar Panigrahi
# Creation Date: 02-12-2025
# Modification By: Sreedhar Panigrahi
# Modification Date:  
# Linked Page(s): Ajax_getTAbleData.php
# Database Tables: 
//======================================================================================

$db = new Dbfun($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
$curentDate = date('Y-m-d');
?>
<?php $ttype = $_GET['typ']; ?>
<title>Adjustment Entry Report : Suryam Group</title>
<link rel="stylesheet" href="custome_sty_Srp.css">
<style type="text/css">
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    #DRrEntList thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #DRrEntList thead {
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
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs ">
                                <?php
                                if (!(isset($_GET['typ'])) && $_GET['typ'] == "") {
                                    $atv = 'active';
                                } else {
                                    $atv = "";
                                }

                                $allcountInv = $db->noofRecordcheck('id', 'adjustment_entry', "status ='1'", '');
                                if ($allcountInv == '') $allcountInv = 0;

                                ?>
                                <li class="<?php echo $atv; ?>"><a href="AdjustmentInvoiceEntryReport.php">All Invoice <span class="badge badge-pill badge-primary   "> <?php echo $allcountInv; ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 p-2">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Adjustment Invoice Tally Download Report </h5>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <button type="button" class="btn btn-success" onclick="openDownloadModal()" title="Download Excel">
                                        <i class="fa-solid fa-file-excel fa-lg mr-1"></i> All Adjustment Invoice Report
                                    </button>
                            </div>
                        </div>

                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">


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
                                                <div class="forim-group mb-1">
                                                    <select name="createdBy" id="createdBy" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Created By</option>

                                                        <?php $empQuery = "SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name  FROM hr_employee_service_register x  JOIN mstr_emp y ON x.emp_name = y.id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id = 0 AND y.status = '1' UNION  SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name  FROM hr_employee_service_register x  JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id <> 0 AND y.status = '1'   ORDER BY id ASC";

                                                        $sqs = mysqli_query($con, $empQuery);
                                                        while ($rsm = mysqli_fetch_assoc($sqs)) {
                                                            $idds = $rsm['id'];
                                                            $fullname = $rsm['name'];
                                                            $position = $rsm['position'];
                                                            $dept_name = $rsm['dept_name'];
                                                            $employee_id = $rsm['employee_id'];

                                                            if ($fullname != '') {
                                                                echo "<option value=\"$idds\" >$fullname - $position, ($employee_id), ($dept_name)</option>";
                                                            }
                                                        } ?>
                                                    </select>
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


                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 d-flex justify-content-end align-items-center">
                                                <div class="input-group">
                                                    <a class="btn btn-bitbucket mr-2" onclick="srclear()"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                </div>

                                                <div class="form-gorup">
                                                    <div class="dropdown ">
                                                        <span class="table_filtericon mb-1" style="width: fit-content; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                <div class="form-group mb-1" style="padding-left: 10px;">
                                                    <select class="form-control" name="state" id="maxRows" onchange="load_data(1,'','1')">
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


                                        </form>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="DRrEntList" style="margin-bottom: 2px !important;">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="slno" class="text-center fw-bold">S/N</th>
                                                <th id="InvNo" class="text-center fw-bold">Invoice No.</th>
                                                <th id="Org" class="text-center fw-bold">Organisation Name</th>
                                                <th id="pname" class="text-center fw-bold">Project Name</th>
                                                <th id="spname" class="text-center fw-bold">Sub-Project Name</th>
                                                <th id="" class="text-center fw-bold">Debit Party</th>
                                                <th id="" class="text-center fw-bold">Credit Party</th>
                                                <th id="InvDt" class="text-center fw-bold">Invoice Dt</th>
                                                <th id="CrBy" class="text-center fw-bold">Created By</th>
                                                <th id="CrOn" class="text-center fw-bold">Created On</th>
                                                <th id="sts" class="text-center fw-bold">Status</th>
                                                <th id="stsDtls" class="text-center fw-bold">Status Details</th>
                                                <th id="fdt" class="text-center fw-bold">Final Approve Dt.</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>


                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                    <div id="rows_count"></div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="loader"></div>
        <!-- <iframe id="downloadFrame" style="display:none;"></iframe> -->

    </section>
    <div class="modal fade" id="downloadModal" tabindex="-1" role="dialog" aria-labelledby="downloadModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="downloadModalLabel">All Adjustment Invoice </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <small class="text-muted text-danger p-1 m-1" style="font-size: small;"> <i class="fa-light fa-hand-point-right fa-xl" style="color: #ff1100;"></i> Please provide a date range of up to 6 months only. The dates will be used to filter Adjustment Entry by their Approval Date.</small>
                    <div class="form-group">
                        <label for="fromDate">From Date</label>
                        <input type="date" id="fromDate" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="toDate">To Date</label>
                        <input type="date" id="toDate" class="form-control">
                    </div>
                    <small class="text-muted"> Allowed range is maximum 6 months only.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" onclick="validateAndDownload()"><i class="fa-solid fa-receipt"></i> Download </button></button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>

<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });

    $(document).ready(function() {
        let th = $('#DRrEntList th').map(function() {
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
                    $('#DRrEntList td, #DRrEntList th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#DRrEntList td, #DRrEntList th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#DRrEntList td, #DRrEntList th').toggle(status);
            } else {
                $('#DRrEntList td:nth-child(' + (th.indexOf(value) + 1) + '), #DRrEntList th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>

<script>
    var ttype = "<?php echo isset($_GET['typ']) ? $_GET['typ'] : 'inv'; ?>";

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
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var limit = $('#maxRows').val();
        var emp_name = $("#emp_name").val();


        var ascsortfield = $(".asc").attr('id');
        var descsortfield = $(".desc").attr('id');
        var sortby = '';
        var field = '';

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        }

        if (ttype == 'inv') {
            var fdate = $("#fdate").val();
            var todate = $("#todate").val();
            var organisation = $("#org_name").val();
            var refNo = $("#inv_numb").val();
            var reqAmnt = $("#totAmount").val();
            var createdBy = $("#createdBy").val();
            var prj_name = $("#prj_name").val();
            var sprj_name = $("#sprj_name").val();
            var prtculrs = $("#prtculrs").val();
            var prtculrsNM = $("#nm").length ? $("#nm").val() : "";


            var query = `SELECT a.id AS AdjId, a.adj_no, a.entry_date, a.manualdate, a.org_id, a.refno, a.enterby,a.empcode, a.status,a.stageNo,a.uniqid,a.InvAmount,b.organisation, a.updated, prj.pname,sp.spname FROM adjustment_entry a INNER JOIN adjustment_entry_details p on (a.id = p.adj_id) LEFT JOIN prj_organisation b ON (a.org_id = b.id) LEFT JOIN prj_project prj ON (prj.id = a.prjId) LEFT JOIN prj_subproject sp ON (sp.id = a.sprjId)  WHERE a.status='1' `;

            if (fdate !== '' && todate !== '') {
                query += " AND DATE(a.updated) BETWEEN STR_TO_DATE('" + fdate + "', '%Y-%m-%d') AND STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
            } else if (fdate !== '') {
                query += " AND DATE(a.updated) = STR_TO_DATE('" + fdate + "', '%Y-%m-%d')";
            } else if (todate !== '') {
                query += " AND DATE(a.updated) = STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
            }

            if (organisation !== '') {
                query += " AND b.id = '" + organisation + "'";
            }
            if (refNo !== '') {
                query += " AND a.adj_no = '" + refNo + "'";
            }
            if (reqAmnt !== '') {
                query += " AND a.InvAmount = '" + reqAmnt + "'";
            }
            if (createdBy !== '') {
                query += " AND a.empcode = '" + createdBy + "'";
            }
            if (prtculrs !== '') {
                query += " AND p.inv_typ = '" + prtculrs + "'";
            }
            if (prtculrsNM != '') {
                query += " AND p.nm = '" + prtculrsNM + "' ";
            }

            if (prj_name != '') {
                query += " AND prj.id = '" + prj_name + "' ";
            }
            if (sprj_name != '') {
                query += " AND sp.id = '" + sprj_name + "' ";
            }
    
            query += " GROUP BY a.id ";
            
            if (field == 'slno') {
                query += " ORDER BY `a`.`id` " + sortby;
            } else if (field == 'InvNo') {
                query += " ORDER BY `a`.`adj_no` " + sortby;
            } else if (field == 'Org') {
                query += " ORDER BY b.organisation " + sortby;
            } else if (field == 'TotAmnt') {
                query += " ORDER BY a.InvAmount " + sortby;
            } else if (field == 'CrBy') {
                query += " ORDER BY a.enterby " + sortby;
            } else if (field == 'InvDt') {
                query += " ORDER BY `a`.`entry_date` " + sortby;
            } else if (field == 'CrOn') {
                query += " ORDER BY `a`.`manualdate` " + sortby;
            } else if (field == 'sts') {
                query += " ORDER BY c.remark " + sortby;
            } else if (field == 'stsDtls') {
                query += " ORDER BY c.statusDtls " + sortby;
            } else if (field == 'pname') {
                query += " ORDER BY prj.pname " + sortby;
            } else if (field == 'spname') {
                query += " ORDER BY sp.spname " + sortby;
            } else if (field === 'fdt') {
                query += " ORDER BY a.updated " + sortby;
            } else if (!field) {
                query += " ORDER BY a.updated DESC";
            }


        }
        
        
        
        if (ttype == 'inv') pageNam = 'ApvAdjustmentEntryInv';

        if (caltype == '99' || caltype == '999') {
            alert('Currently Not Available');
        } else if (caltype == '777') {

        } else {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/finReport/VoucherEntryReports/Ajax_getTAbleData.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    start: start,
                    pageNam: pageNam
                },
                beforeSend: function() {
                    $('tbody').html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="../../../settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                },
                success: function(data) {
                    try {
                        var obj = jQuery.parseJSON(data);
                        if (obj.error) {
                            console.error('Error: ' + obj.error);
                            alert('Error: ' + obj.error);
                        } else {
                            $('tbody').html(obj['tbl']);
                            $('#rows_count').html(obj['pgHtml']);
                        }
                    } catch (e) {
                        console.error('Invalid JSON: ' + data);
                        alert('Error: Invalid server response. Please try again later.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error: ' + status + ' - ' + error);
                    alert('AJAX Error: ' + status + ' - ' + error);
                }
            });
        }
    }

    function getName(ityp) {
        if (ityp != "") {
            $.ajax({
                url: '../../AdjustmentAll/getDetailsField.php',
                data: {
                    action: "getnm",
                    ityp: ityp,
                },
                type: 'POST',
                beforeSend: function() {
                    $("#loader").show();
                },
                success: function(response) {
                    setTimeout(function() {
                        $("#loader").hide();
                    }, 1000);
                    $('#SubFilterList').html(response);
                    $('#SubFilterList select').select2();
                }
            });
        } else {
            $('#SubFilterList').html('');
        }
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function() {
        load_data();
        $('#DRrEntList th').addClass('sorting');
        $(document).on('change', '#nm', function() {
            load_data('', 0, '1');
        });

        $('#DRrEntList th').on("click", function() {
            if ($(this).hasClass("desc")) {
                $('#DRrEntList th').removeClass('desc asc');
                $(this).addClass('asc');
            } else {
                $('#DRrEntList th').removeClass('desc asc');
                $(this).addClass('desc');
            }
            load_data();
        });

    });
</script>


<!-- Excel Download Script with brower loader-->
<script>
    function openDownloadModal() {
        // Reset fields when modal opens
        document.getElementById("fromDate").value = "";
        document.getElementById("toDate").value = "";
        $("#downloadModal").modal("show");
    }

    function validateAndDownload() {
        let fdate = document.getElementById("fromDate").value;
        let tdate = document.getElementById("toDate").value;

        if (!fdate || !tdate) {
            alert("тЪая╕П Please select both From Date and To Date.");
            return;
        }

        let from = new Date(fdate);
        let to = new Date(tdate);

        if (to < from) {
            alert("тЪая╕П To Date cannot be earlier than From Date.");
            return;
        }

        // Check 6 months limit
        let diffMonths = (to.getFullYear() - from.getFullYear()) * 12 + (to.getMonth() - from.getMonth());
        if (diffMonths > 6 || (diffMonths === 6 && to.getDate() > from.getDate())) {
            alert("тЪая╕П Date range cannot exceed 6 months.");
            return;
        }

        // All good тЖТ call download
        DownlodMeExlAllSupplier(fdate, tdate);
        $("#downloadModal").modal("hide");
    }

    function DownlodMeExlAllSupplier(fdate, tdate) {
        window.open(
            "ExlDown_Adjstment_EntryRprt_Indv.php?fdate=" + fdate + "&tdate=" + tdate + "&type=1",
            "_blank"
        );
    }
</script>