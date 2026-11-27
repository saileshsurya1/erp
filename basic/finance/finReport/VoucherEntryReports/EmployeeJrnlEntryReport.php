<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../dbFun.php');
// include('../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
//======================================================================================
# Module Name: Finance Module
# Page Name: Journal Expense Voucher Entry List. 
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
<title>Journal Expense Entry Report : Suryam Group</title>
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

                                    $atvi = 'active';
                                } else {
                                    $atvi = "";
                                }
                                if ((isset($_GET['typ'])) && $_GET['typ'] == "emp") {
                                    $atv = 'active';
                                } else {
                                    $atv = "";
                                }


                                $sql = " SELECT COUNT(*) AS total FROM ( SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 UNION SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 ) AS t ";

                                $result = mysqli_query($con, $sql);
                                $row = mysqli_fetch_assoc($result);

                                $count = $row['total'];
                                $allcountSplr = $count;
                                if ($allcountSplr == '') $allcountSplr = 0;

                                $allcountInv = $db->noofRecordcheck('id', 'exp_journal_entry', "finl_aprvl ='1'", '');
                                if ($allcountInv == '') $allcountInv = 0;

                                ?>
                                <li class="<?php echo $atv; ?>"><a href="EmployeeJrnlEntryReport.php?typ=emp">Employee Wise <span class="badge badge-pill badge-primary   "> <?php echo $allcountSplr; ?></span></a></li>
                                <li class="<?php echo $atvi; ?>"><a href="EmployeeJrnlEntryReport.php">Journal Request Wise <span class="badge badge-pill badge-primary   "> <?php echo $allcountInv; ?></span></a></li>

                            </ul>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 p-2">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Journal Expense Tally Download Report </h5>
                        </div>
                        <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <button type="button" class="btn btn-success" onclick="openDownloadModal()" title="Download Excel">
                                    <i class="fa-solid fa-file-excel fa-lg mr-1"></i> All Employee Journal Expense Report
                                </button>

                                <button type="button" class="btn btn-warning" onclick="downloadMissingFinalApprovalDate()">
                                    <i class="fa fa-download"></i> Records Without Final Approval Date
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
                                                <div class="forim-group mb-1">
                                                    <select name="emp_name" id="emp_name" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Employee Name</option>

                                                        <?php $empQuery = "SELECT * FROM ( SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0  UNION SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0  ) AS t WHERE t.id IS NOT NULL   ORDER BY t.name ASC";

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
                                            <?php
                                            if (!(isset($_GET['typ'])) && $_GET['typ'] == "") { ?>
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
                                                        <select name="refNo" id="refNo" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Referance Number</option>

                                                            <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT ref_no   FROM exp_journal_entry WHERE `finl_aprvl` = '1' ORDER BY id DESC");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                                $ref_no = $fetchemprs->ref_no; ?>
                                                                <option value="<?php echo $ref_no; ?>"> <?php echo $fetchemprs->ref_no; ?> </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="forim-group mb-1">
                                                        <select name="reqAmnt" id="reqAmnt" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Reqeust Amount</option>

                                                            <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT total_amount FROM exp_journal_entry WHERE `finl_aprvl` = '1' ORDER BY id DESC ");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                                $total_amount = $fetchemprs->total_amount; ?>
                                                                <option value="<?php echo $total_amount; ?>"> <?php echo $total_amount; ?> </option>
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
                                                    <div class="forim-group mb-1">
                                                        <select name="createdBy" id="createdBy" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Expense For</option>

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
                                    <table class="table table-striped table-bordered table-hover w-100" id="DRrEntList" style="margin-bottom: 2px !important;">
                                        <thead class="bg-dark">
                                            <tr>
                                                <?php if (!(isset($_GET['typ'])) && $_GET['typ'] == "") { ?>
                                                    <th id="sn" class="text-center fw-bold">Sl. No</th>
                                                    <th id="cr_name" class="text-center fw-bold">Expense For</th>
                                                    <th id="invNo" class="text-center fw-bold">Ref. Number</th>
                                                    <th id="orgnm" class="text-center fw-bold">Organiastion Name</th>
                                                    <th id="pnm" class="text-center fw-bold">Project Name</th>
                                                    <th id="spnm" class="text-center fw-bold">Sub-Project Name</th>
                                                    <th id="amnt" class="text-center fw-bold">Request Amount</th>
                                                    <th id="" class="text-center fw-bold">Status</th>
                                                    <th id="cdt" class="text-center fw-bold">Created Dt.</th>
                                                    <th id="fdt" class="text-center fw-bold">Final Approve Dt.</th>
                                                <?php } else { ?>
                                                    <th id="sn" class="text-center fw-bold">Sl. No</th>
                                                    <th id="cr_name" class="text-center fw-bold">Employee Name</th>
                                                    <th id="gvl" class="text-center fw-bold">Total Expense Value </th>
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
                    <h5 class="modal-title" id="downloadModalLabel">All Journal Expense Entry Reqeust </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <small class="text-muted text-danger p-1 m-1" style="font-size: small;"> <i class="fa-light fa-hand-point-right fa-xl" style="color: #ff1100;"></i> Please provide a date range of up to 6 months only. The dates will be used to filter Journal Expense Entry Request by their Final Approval Date.</small>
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
        } else {
            sortby = " DESC";
        }

        if (ttype == '') {
            var fdate = $("#fdate").val();
            var todate = $("#todate").val();
            var organisation = $("#organisation").val();
            var refNo = $("#refNo").val();
            var reqAmnt = $("#reqAmnt").val();
            var prj_name = $("#prj_name").val();
            var sprj_name = $("#sprj_name").val();
            var createdBy = $("#createdBy").val();


            var query = `SELECT x.id, x.ref_no, x.employee_name,x.total_amount,x.finl_aprvl, x.is_new, x.dt as CreatedDt, x.lastUpdateDt, p.pname, sp.spname, org.organisation, emp.fullname FROM exp_journal_entry x LEFT JOIN prj_project p ON (x.project = p.id) LEFT JOIN prj_subproject sp ON (sp.id = x.subproject) LEFT JOIN prj_organisation org ON (org.id = x.organisation) LEFT JOIN mstr_emp emp ON (emp.id = x.employee_name) WHERE x.finl_aprvl ='1'  `;

            if (fdate !== '' && todate !== '') {
                query += " AND DATE(x.dt) BETWEEN STR_TO_DATE('" + fdate + "', '%Y-%m-%d') AND STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
            } else if (fdate !== '') {
                query += " AND DATE(x.dt) = STR_TO_DATE('" + fdate + "', '%Y-%m-%d')";
            } else if (todate !== '') {
                query += " AND DATE(x.dt) = STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
            }

            if (organisation !== '') {
                query += " AND org.id = '" + organisation + "'";
            }
            if (refNo !== '') {
                query += " AND x.ref_no = '" + refNo + "'";
            }
            if (prj_name !== '') {
                query += " AND p.id = '" + prj_name + "'";
            }
            if (sprj_name !== '') {
                query += " AND sp.id = '" + sprj_name + "'";
            }
            if (createdBy !== '') {
                query += " AND emp.id = '" + createdBy + "'";
            }


            if (field === 'cr_name') {
                query += " ORDER BY emp.fullname " + sortby;
            } else if (field === 'invNo') {
                query += " ORDER BY x.ref_no " + sortby;
            } else if (field === 'orgnm') {
                query += " ORDER BY org.organisation " + sortby;
            } else if (field === 'pnm') {
                query += " ORDER BY p.pname " + sortby;
            } else if (field === 'spnm') {
                query += " ORDER BY sp.spname " + sortby;
            } else if (field === 'amnt') {
                query += " ORDER BY x.total_amount " + sortby;
            } else if (field === 'cdt') {
                query += " ORDER BY x.dt " + sortby;
            } else if (field === 'fdt') {
                query += " ORDER BY x.lastUpdateDt " + sortby;
            } else if (field === 'sn') {
                query += " ORDER BY x.id " + sortby;
            } else if (!field) {
                query += " ORDER BY x.lastUpdateDt DESC";
            }


        } else {
            var query = `SELECT * FROM ( SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0  UNION SELECT x.position, x.employee_id, y.id, y.fullname AS name, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0  ) AS t WHERE t.id IS NOT NULL     `;

            if (emp_name !== '') {
                query += " AND t.id = '" + emp_name + "'";
            }

            if (field === 'cr_name') {
                query += " ORDER BY t.name " + sortby;
            } else if (!field) {
                query += " ORDER BY t.name ASC";
            }

        }


        // Ajax call
        if (ttype == 'emp') pageNam = 'JournalExpense';
        else if (ttype == '') pageNam = 'ApvJrnlExpEntryEmployee';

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
                "ExlDown_JExpense_EntryRprt_Indv.php?id=" + suplrId + '&type=0',
                "_blank"
            );
        } else {
            alert('Invalid Employee ID, cannot generate download.');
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
        DownlodMeExlAllSupplier(fdate, tdate);
        $("#downloadModal").modal("hide");
    }

    function downloadMissingFinalApprovalDate() {
        window.open("ExlDown_JExpense_EntryRprt_Indv.php?type=2", "_blank");
    }

    function DownlodMeExlAllSupplier(fdate, tdate) {
        window.open("ExlDown_JExpense_EntryRprt_Indv.php?fdate=" + fdate + "&tdate=" + tdate + "&type=1", "_blank");
    }
</script>