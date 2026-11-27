<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../dbFun.php');
// include('../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
//======================================================================================
# Module Name: Finance Module
# Page Name: Transport  Voucher Entry List. 
# About Page: This page is used for Detect proxy payment and transction.
# Creation By: Sreedhar Panigrahi
# Creation Date: 10-12-2025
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
<title>Transport Invoice Report : Suryam Group</title>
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

                                $allcountInv = $db->noofRecordcheck('id', 'transport_entry', "status ='1'", '');
                                if ($allcountInv == '') $allcountInv = 0;

                                ?>
                                <li class="<?php echo $atv; ?>"><a href="TransportInvoiceEntryReport.php">All Invoice <span class="badge badge-pill badge-primary   "> <?php echo $allcountInv; ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 p-2">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Transport Invoice Tally Download Report </h5>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <button type="button" class="btn btn-success" onclick="openDownloadModal()" title="Download Excel">
                                    <i class="fa-solid fa-file-excel fa-lg mr-1"></i> All Transport Invoice Report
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
                                                        $supquery = mysqli_query($con, "SELECT DISTINCT a.invno FROM `transport_entry` a  WHERE a.status ='1'  ORDER BY a.invno ASC");
                                                        while ($res = mysqli_fetch_object($supquery)) {
                                                            $invno = $res->invno;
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
                                                        $fetchdept = mysqli_query($con, "SELECT DISTINCT inv_tot_Amt FROM `transport_entry` ORDER BY `inv_tot_Amt` ASC ");

                                                        while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                            $inv_tot_Amt =  $fetchdeptrs->inv_tot_Amt; ?>
                                                            <option value="<?php echo $inv_tot_Amt; ?>"><?php echo $inv_tot_Amt; ?></option>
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
                                                    <select name="trans_name" id="trans_name" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Transporter Name</option>
                                                        <?php
                                                        $fetchdept = mysqli_query($con, "SELECT id,transport_name FROM `prj_transport` ORDER BY `transport_name` ASC ");

                                                        while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                            $transport_name =  $fetchdeptrs->transport_name;
                                                            $id =  $fetchdeptrs->id;
                                                        ?>
                                                            <option value="<?php echo $id; ?>"><?php echo $transport_name; ?></option>
                                                        <?php } ?>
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
                                                <th id="sn" class="text-center fw-bold">S/N</th>
                                                <th id="invno" class="text-center fw-bold">Invoice No.</th>
                                                <th id="orgname" class="text-center fw-bold">Organisation</th>
                                                <th id="pnam" class="text-center fw-bold">Project </th>
                                                <th id="spnam" class="text-center fw-bold">Sub Project </th>
                                                <th id="trnspnm" class="text-center fw-bold">Transporter </th>
                                                <th id="InvDt" class="text-center fw-bold">Invoice Date.</th>
                                                <th id="Totamnt" class="text-center fw-bold">Invoice Amount</th>
                                                <th id="crby" class="text-center fw-bold">Created By</th>
                                                <th id="crdt" class="text-center fw-bold">Created Dt</th>
                                                <th id="sts" class="text-center fw-bold">Status</th>
                                                <th id="stsd" class="text-center fw-bold">Status Details</th>
                                                <th id="fdt" class="text-center fw-bold">Final Approval Dt.</th>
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
                    <h5 class="modal-title" id="downloadModalLabel">All Transport Invoice </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <small class="text-muted text-danger p-1 m-1" style="font-size: small;"> <i class="fa-light fa-hand-point-right fa-xl" style="color: #ff1100;"></i> Please provide a date range of up to 6 months only. The dates will be used to filter Trnsport Invoices by their Approval Date.</small>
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

            var inv_numb = $("#inv_numb").val();
            var org_name = $("#org_name").val();
            var prj_name = $("#prj_name").val();
            var sprj_name = $("#sprj_name").val();
            var totAmount = $("#totAmount").val();
            var createdBy = $("#createdBy").val();
            var trans_name = $("#trans_name").val();
            var altbsurch = $("#altbsurch").val();



            var query = `SELECT  a.updt, a.id as mainId,a.cdat,a.empcode,a.enterby,a.invtype,a.invno,a.cinvno,a.userdate,a.transporter,a.project,a.subproj,a.is_rcm_applicable,a.billstate,a.org,a.uniqids,a.stageNo,a.status,a.inv_tot_Amt, b.pname, c.spname , d.transport_name, f.organisation FROM transport_entry a LEFT JOIN prj_project b ON (a.project = b.id) LEFT join prj_subproject c ON (a.subproj=c.id) LEFT JOIN prj_transport d ON (a.transporter = d.id) LEFT JOIN  prj_organisation f ON (f.id = a.org) WHERE a.status='1'  `;

            if (fdate !== '' && todate !== '') {
                query += " AND DATE(a.cdat) BETWEEN STR_TO_DATE('" + fdate + "', '%Y-%m-%d') AND STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
            } else if (fdate !== '') {
                query += " AND DATE(a.cdat) = STR_TO_DATE('" + fdate + "', '%Y-%m-%d')";
            } else if (todate !== '') {
                query += " AND DATE(a.cdat) = STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
            }

            if (org_name !== '') {
                query += " AND a.org = '" + org_name + "'";
            }
            if (inv_numb !== '') {
                query += " AND a.invno = '" + inv_numb + "'";
            }
            if (totAmount !== '') {
                query += " AND a.inv_tot_Amt = '" + totAmount + "'";
            }
            if (createdBy !== '') {
                query += " AND a.empcode = '" + createdBy + "'";
            }
            if (prj_name != '') {
                query += " AND a.project = '" + prj_name + "' ";
            }
            if (sprj_name != '') {
                query += " AND a.subproj = '" + sprj_name + "' ";
            }


            if (altbsurch != "") {
                query += " AND ( a.`invno` LIKE '%" + altbsurch + "%' OR a.`cinvno` LIKE '%" + altbsurch + "%' OR f.organisation LIKE '%" + altbsurch + "%' OR b.`pname` LIKE '%" + altbsurch + "%' OR c.spname LIKE '%" + altbsurch + "%' OR d.transport_name LIKE '%" + altbsurch + "%'  OR a.enterby LIKE '%" + altbsurch + "%' OR DATE_FORMAT(`a`.`cdat`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(`a`.`userdate`, '%d-%m-%Y') LIKE '%" + altbsurch + "%'  )"
            }





            if (field == 'sn') {
                query += " ORDER BY `a`.`id` " + sortby;
            } else if (field == 'invno') {
                query += " ORDER BY `a`.`invno` " + sortby;
            } else if (field == 'orgname') {
                query += " ORDER BY f.organisation " + sortby;
            } else if (field == 'Totamnt') {
                query += " ORDER BY a.inv_tot_Amt " + sortby;
            } else if (field == 'pnam') {
                query += " ORDER BY b.pname " + sortby;
            } else if (field == 'spnam') {
                query += " ORDER BY c.spname " + sortby;
            } else if (field == 'trnspnm') {
                query += " ORDER BY d.transport_name " + sortby;
            } else if (field == 'InvDt') {
                query += " ORDER BY a.userdate " + sortby;
            } else if (field == 'crby') {
                query += " ORDER BY a.enterby " + sortby;
            } else if (field == 'crdt') {
                query += " ORDER BY `a`.`cdat` " + sortby;
            } else if (field == 'sts') {
                query += " ORDER BY a.status " + sortby;
            } else if (field == 'stsd') {
                query += " ORDER BY c.stageNo " + sortby;
            } else if (field === 'fdt') {
                query += " ORDER BY a.updt " + sortby;
            } else if (!field) {
                query += " ORDER BY a.updt DESC";
            }

        }

        if (ttype == 'inv') pageNam = 'ApvTransoprtEntryInv';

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
            "ExlDown_Transport_EntryRprt_Indv.php?fdate=" + fdate + "&tdate=" + tdate + "&type=1",
            "_blank"
        );
    }
</script>