<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../dbFun.php');
// include('../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
//======================================================================================
# Module Name: Finance Module
# Page Name: Vendor Voucher Entry List. 
# About Page: This page is used for Detect proxy payment and transction.
# Creation By: Sreedhar Panigrahi
# Creation Date: 07-11-2025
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
<title>Vendor Voucher Entry Report : Suryam Group</title>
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
                                if ((isset($_GET['typ'])) && $_GET['typ'] == "inv") {
                                    $atvi = 'active';
                                } else {
                                    $atvi = "";
                                }

                                $allcountSplr = $db->noofRecordcheck('vendor_name', 'prj_vendor', "vendor_status ='1'", '');
                                if ($allcountSplr == '') $allcountSplr = 0;

                                $allcountInv = $db->noofRecordcheck('id', 'fin_voucher', "status ='1'", '');
                                if ($allcountInv == '') $allcountInv = 0;

                                ?>
                                <li class="<?php echo $atv; ?>"><a href="VendorInvoiceEntryReport.php">Vendor Wise <span class="badge badge-pill badge-primary   "> <?php echo $allcountSplr; ?></span></a></li>
                                <li class="<?php echo $atvi; ?>"><a href="VendorInvoiceEntryReport.php?typ=inv">Invoice Wise <span class="badge badge-pill badge-primary   "> <?php echo $allcountInv; ?></span></a></li>

                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 p-2">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Vendor Invoice Tally Download Report </h5>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <button type="button" class="btn btn-success" onclick="openDownloadModal()" title="Download Excel">
                                    <i class="fa-solid fa-file-excel fa-lg mr-1"></i> All Vendor Voucher Report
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
                                                <div class="forim-group mb-1">
                                                    <select name="vendor_name" id="vendor_name" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Vendor Name</option>

                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT id, vendor_name FROM `prj_vendor` WHERE vendor_status ='1' ORDER BY `vendor_name` ASC ");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                            $vendor_name = $fetchemprs->vendor_name;
                                                            $id = $fetchemprs->id; ?>
                                                            <option value="<?php echo $id; ?>"> <?php echo $vendor_name; ?> </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <?php
                                            if ((isset($_GET['typ'])) && $_GET['typ'] == "inv") { ?>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="forim-group mb-1">
                                                        <select name="organisation" id="organisation" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Organisation Name</option>

                                                            <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT id, organisation FROM `prj_organisation` WHERE status ='1' ORDER BY `organisation` ASC ");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                                $organisation = $fetchemprs->organisation;
                                                                $id = $fetchemprs->id; ?>
                                                                <option value="<?php echo $id; ?>"> <?php echo $organisation; ?> </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="forim-group mb-1">
                                                        <select name="joNumber" id="joNumber" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Job Order Number</option>

                                                            <?php $fetchemp = mysqli_query($con, "SELECT id,jon FROM `prj_joborder_req` WHERE app_status='1' AND jon !='' ORDER BY jon DESC ");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                                $id = $fetchemprs->id; ?>
                                                                <option value="<?php echo $id; ?>"> Jo-  <?php echo $fetchemprs->jon; ?> </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="forim-group mb-1">
                                                        <select name="invNumber" id="invNumber" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Invoice Number</option>

                                                            <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT b.invno FROM  `fin_voucher` b WHERE status='1' ORDER BY b.invno DESC ");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                                $invno = $fetchemprs->invno; ?>
                                                                <option value="<?php echo $invno; ?>"> <?php echo $invno; ?> </option>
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
                                                    <div class="forim-group mb-1">
                                                        <select name="createdBy" id="createdBy" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Created By</option>

                                                            <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT  id,fullname FROM `mstr_emp` WHERE status ='1' ORDER BY `fullname` ASC ");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                                $id = $fetchemprs->id;
                                                                $fullname = $fetchemprs->fullname;
                                                            ?>
                                                                <option value="<?php echo $id; ?>"> <?php echo $fullname; ?> </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>

                                            <?php } ?>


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
                                    <table class="table table-striped table-bordered table-hover w-100" id="DRrEntList" style="margin-bottom:2px !important;">
                                        <thead class="bg-dark">
                                            <tr>
                                                <?php if ((isset($_GET['typ'])) && $_GET['typ'] == "inv") { ?>
                                                    <th id="sn" class="text-center fw-bold">Sl. No</th>
                                                    <th id="cr_name" class="text-center fw-bold">Creditor Name</th>
                                                    <th id="invNo" class="text-center fw-bold">Invoice Number</th>
                                                    <th id="jono" class="text-center fw-bold">JO Number</th>
                                                    <th id="org" class="text-center fw-bold">Organisation</th>
                                                    <th id="crby" class="text-center fw-bold">Created By</th>
                                                    <th id="gvl" class="text-center fw-bold">Voucher Value </th>
                                                    <th id="sts" class="text-center fw-bold">Status</th>
                                                    <th id="sdtls" class="text-center fw-bold">Status Details</th>
                                                    <th id="cdt" class="text-center fw-bold">Created Dt.</th>
                                                    <th id="fdt" class="text-center fw-bold">Final Approve Dt.</th>
                                                <?php } else { ?>
                                                    <th id="sn" class="text-center fw-bold">Sl. No</th>
                                                    <th id="cr_name" class="text-center fw-bold">Creditor Name</th>
                                                    <th id="gstin" class="text-center fw-bold">GSTIN No.</th>
                                                    <th id="loc" class="text-center fw-bold">Location</th>
                                                    <th id="cdt" class="text-center fw-bold">Created Date</th>
                                                    <th id="gvl" class="text-center fw-bold">Total Voucher Value </th>
                                                    <th id="" class="text-center fw-bold">Action</th>
                                                <?php } ?>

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
                    <h5 class="modal-title" id="downloadModalLabel">All Vendors Voucher Report </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <small class="text-muted text-danger p-1 m-1" style="font-size: small;"><i class="fa-light fa-hand-point-right fa-xl" style="color: #ff1100;"></i>  Please provide a date range of up to 6 months only. The dates will be used to filter Vendor Invoices by their Final approval Date.</small>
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
    var ttype = "<?php echo isset($_GET['typ']) ? $_GET['typ'] : ''; ?>";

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
        var vendor_name = $("#vendor_name").val();
        var fdate = $("#fdate").val();
        var todate = $("#todate").val();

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
            var organisation = $("#organisation").val();
            var joNumber = $("#joNumber").val();
            var invNumber = $("#invNumber").val();
            var createdBy = $("#createdBy").val();

            var query = `SELECT a.id AS invId, b.vendor_name, z.id AS orgId, emp.id as crbyid, z.organisation, a.invno AS invoice_number, j.jon, a.vendornm, b.tin_no, b.vendor_address, a.totalamount AS total_billed_value, a.status, emp.fullname, a.cdt AS invoice_created_on, h.status AS latest_status, a.stageNo, h.created AS latest_action_date FROM fin_voucher a INNER JOIN prj_vendor b ON a.vendornm = b.id INNER JOIN prj_organisation z ON z.id = a.org LEFT JOIN mstr_emp emp ON a.empcode = emp.id LEFT JOIN prj_joborder_req j ON a.joborder = j.id LEFT JOIN ( SELECT voucher_id, status, created FROM fin_voucher_history h1 WHERE h1.id = ( SELECT MAX(h2.id) FROM fin_voucher_history h2 WHERE h2.voucher_id = h1.voucher_id ) ) h ON a.id = h.voucher_id WHERE a.status = 1  `;

            if (fdate !== '' && todate !== '') {
                query += " AND DATE(h.created) BETWEEN STR_TO_DATE('" + fdate + "', '%Y-%m-%d') AND STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
            } else if (fdate !== '') {
                query += " AND DATE(h.created) = STR_TO_DATE('" + fdate + "', '%Y-%m-%d')";
            } else if (todate !== '') {
                query += " AND DATE(h.created) = STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
            }

            if (vendor_name !== '') {
                query += " AND b.id = '" + vendor_name + "'";
            }
            if (organisation !== '') {
                query += " AND z.id = '" + organisation + "'";
            }
            if (joNumber !== '') {
                query += " AND a.joborder = '" + joNumber + "'";
            }
            if (invNumber !== '') {
                query += " AND a.invno = '" + invNumber + "'";
            }
            if (createdBy !== '') {
                query += " AND emp.id = '" + createdBy + "'";
            }


            if (field === 'cr_name') {
                query += " ORDER BY b.vendor_name " + sortby;
            } else if (field === 'invNo') {
                query += " ORDER BY a.invno " + sortby;
            } else if (field === 'pono') {
                query += " ORDER BY a.po_no " + sortby;
            } else if (field === 'org') {
                query += " ORDER BY z.organisation " + sortby;
            } else if (field === 'crby') {
                query += " ORDER BY emp.fullname " + sortby;
            } else if (field === 'gvl') {
                query += " ORDER BY a.totalamount " + sortby;
            } else if (field === 'sts') {
                query += " ORDER BY a.status " + sortby;
            } else if (field === 'sdtls') {
                query += " ORDER BY a.stageNo " + sortby;
            } else if (field === 'cdt') {
                query += " ORDER BY a.cdt " + sortby;
            } else if (field === 'fdt') {
                query += " ORDER BY h.created " + sortby;
            } else if (!field) {
                query += " ORDER BY h.created DESC";
            }

        } else {
            var query = `SELECT z.id, z.vendor_name, z.tin_no, z.vendor_address, z.created_on, SUM(x.totalamount) AS totBilledInvoiceValue FROM prj_vendor z LEFT JOIN fin_voucher x ON x.vendornm = z.id AND x.status = 1 WHERE z.vendor_status = '1'  `;

            if (fdate !== '' && todate !== '') {
                query += " AND DATE(z.created_on) BETWEEN STR_TO_DATE('" + fdate + "', '%Y-%m-%d') AND STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
            } else if (fdate !== '') {
                query += " AND DATE(z.created_on) = STR_TO_DATE('" + fdate + "', '%Y-%m-%d')";
            } else if (todate !== '') {
                query += " AND DATE(z.created_on) = STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
            }

            if (vendor_name !== '') {
                query += " AND z.id = '" + vendor_name + "'";
            }


            query += ' GROUP BY z.id ';

            if (field === 'cr_name') {
                query += " ORDER BY z.vendor_name " + sortby;
            } else if (field === 'gstin') {
                query += " ORDER BY z.tin_no " + sortby;
            } else if (field === 'loc') {
                query += " ORDER BY z.vendor_address " + sortby;
            } else if (field === 'cdt') {
                query += " ORDER BY z.created_on " + sortby;
            } else if (field === 'gvl') {
                query += " ORDER BY x.totalamount " + sortby;
            } else if (!field) {
                query += " ORDER BY z.vendor_name ASC";
            }

        }




        // Ajax call
        if (ttype == '') pageNam = 'VendorReport';
        else if (ttype == 'inv') pageNam = 'ApvInvReportVndor';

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
    function DownlodMeExl(suplrId) {
        if (suplrId && suplrId > 0) {
            window.open(
                "ExlDown_Vendor_InvoiceEntryRprt_Indv.php?id=" + suplrId + '&type=0',
                "_blank"
            );
        } else {
            alert('Invalid Vendor ID, cannot generate download.');
        }
    }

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
        DownlodMeExlAllVendor(fdate, tdate);
        $("#downloadModal").modal("hide");
    }

    function DownlodMeExlAllVendor(fdate, tdate) {
        window.open(
            "ExlDown_Vendor_InvoiceEntryRprt_Indv.php?fdate=" + fdate + "&tdate=" + tdate + "&type=1",
            "_blank"
        );
    }
</script>