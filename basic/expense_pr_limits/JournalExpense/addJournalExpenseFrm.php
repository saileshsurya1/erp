<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../new_header.php');
require_once('../../finance/dbFun.php');
$db = new Dbfun($con);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$createdDate = date('Y-m-d');
$createdDateTime = date('Y-m-d H:i:s');
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];

?>
<title> Journal Expense</title>
<style>
    .ui-datepicker .ui-state-disabled span {
        background: #f8d7da !important;
        color: #721c24 !important;
        border-radius: 3px;
        z-index: 4;
    }

    /* Style the text input to look like a native date input */
    input.expenseDate {
        background: url('data:image/svg+xml;utf8,<svg fill="%23999" height="20" viewBox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11z"/></svg>') no-repeat right 10px center;
        background-color: white;
        background-size: 20px 20px;
        padding-right: 35px;
        cursor: pointer;
        z-index: 3;
    }

    /* Optional: Show hand cursor on hover */
    input.expenseDate:hover {
        cursor: pointer;
    }


    /* Ensure table body has a defined height for scrolling */
    @media screen and (max-width: 430px) {
        #wrapper {
            padding-top: 7px;
        }
    }


    .fixed-table-container {
        max-height: 550px;
        overflow-y: auto;
        border: 1px solid #ccc;
    }

    .fixed-table-container table {
        width: 100%;
        border-collapse: collapse;
    }

    .fixed-table-container thead {
        position: sticky;
        top: 0;
        z-index: 1;
    }

    .fixed-table-container th,
    .fixed-table-container td {
        text-align: center;
        vertical-align: middle !important;
        padding: 5px !important;
        border: 1px solid #ddd;
    }

    .required-label::after {
        content: " *";
        color: red;
        font-weight: bold;
    }

    .divFildPCl {
        padding-left: 0px !important;
        padding-bottom: 5px;
    }

    .is-invalid {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }

    .select2-selection.is-invalid {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }
</style>


<style>
    /* Keep table scrollable on desktop */
    .table-responsive {
        overflow-x: auto;
    }

    /* Mobile responsive view */
    @media (max-width: 767px) {

        /* Hide table header */
        #example23 thead {
            display: none !important;
        }

        /* Make each row appear like a card */
        #example23 tr {
            display: block !important;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 6px;
            background: #fff;
        }

        #example23 td {
            display: block !important;
            width: 100% !important;
            padding: 5px 10px !important;
            border: none !important;
            white-space: normal !important;
            text-align: left !important;
        }

        /* Add labels dynamically */
        #example23 td:before {
            content: attr(data-label);
            font-weight: 600;
            margin-bottom: 3px;
            display: block;
            font-size: 13px;
            color: #444;
        }

        /* Make form controls full width */
        #example23 input,
        #example23 select,
        #example23 textarea {
            width: 100% !important;
            font-size: 14px;
            padding: 6px !important;
        }

        /* Select2 fix */
        .select2-container {
            width: 100% !important;
        }

        /* Action buttons */
        #example23 td button {
            margin-top: 5px;
        }
    }
</style>


<div id="page-wrapper" style="overflow: hidden;">
    <section class="col-lg-12 top-sec p-1">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center"> Journal Expense
                    <span class="float-right list_icon mt-1">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <!-- Payment Request Panel -->
        <form name="expenseForm" id="expenseForm" method="post" enctype="multipart/form-data">
            <div class="row mb-3">
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-body" style="padding:8px !important">
                        <?php

                        $res = mysqli_query($con, "SELECT prj_co,dept_head,emp_type from mstr_emp_type where `emp_id`='$sessionid' and status='1'");
                        if (mysqli_num_rows($res) > 0) {
                            $row = mysqli_fetch_object($res);
                            $prj_co = $row->prj_co;
                            $dept_head = $row->dept_head;
                            $emp_type = $row->emp_type;
                            if ($row->emp_type == '0') {
                                $addemptype = "Site Employee";
                            } else {
                                $addemptype = "Office Employee";
                            }
                            $prj_co_name = $prj_co != 0 ? $db->shownamefromidAlt("fullname", "mstr_emp", "id='$prj_co'") : 'NA';
                            $dept_head_name = $dept_head != 0 ? $db->shownamefromidAlt("fullname", "mstr_emp", "id='$dept_head'") : 'NA';
                        } else {
                            $prj_co_name = 'NA';
                            $dept_head_name = 'NA';
                            $addemptype = "NA";
                        }
                        ?>
                        <div class="row" style="margin-left:0px !important;">
                            <!-- Entered By -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="Crby" class="required-label">Journal Expense For </label>
                                <input type="text" id="Crby" name="Crby" class="form-control" value="<?php echo $Sessionname; ?>" readonly>
                                <input type="hidden" name="Crby_id" value="<?php echo $sessionid; ?>">
                                <small class="text-danger error-msg" id="err-Crby"></small>
                            </div>

                            <!-- Created By ID -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="empcode" class="required-label">Expense For Employee Code</label>
                                <?php
                                $empcode = "SELECT x.id AS empID,x.position as desig, y.fullname AS name,d.dept_name,x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '" . $sessionid . "' UNION SELECT x.id AS empID,x.position as desig, x.emp_name AS name,d.dept_name,x.employee_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '" . $sessionid . "'";
                                $empcodequery = mysqli_query($con, $empcode);
                                $empcodedata = mysqli_fetch_object($empcodequery);
                                ?>
                                <input type="text" id="entbyempcod" name="entbyempcod" class="form-control" value="<?php echo ($empcodedata ? $empcodedata->employee_id : 'NA'); ?>" readonly>
                                <small class="text-danger error-msg" id="err-entbyempcod"></small>
                            </div>

                            <!-- Employee Type -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="emptype" class="required-label">Employee Type</label>
                                <input type="text" id="emptype" name="emptype" class="form-control" value="<?php echo $addemptype; ?>" readonly>
                                <small class="text-danger error-msg" id="err-emptype"></small>
                            </div>

                            <!-- Date -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="dt" class="required-label">Created Date</label>
                                <input type="text" id="dt" name="dt" class="form-control" value="<?php echo date('d-m-Y'); ?>" readonly>
                                <small class="text-danger error-msg" id="err-dt"></small>
                            </div>
                        </div>

                        <div class="row" style="margin-left:0px !important;">
                            <!-- Project Coordinator -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="empprjcord" class="required-label">Project Coordinator</label>
                                <input type="text" id="empprjcord" name="empprjcord" class="form-control" value="<?php echo $prj_co_name; ?>" readonly>
                                <small class="text-danger error-msg" id="err-empprjcord"></small>
                            </div>

                            <!-- Department Head -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="empdepthd" class="required-label">Department Head</label>
                                <input type="text" id="empdepthd" name="empdepthd" class="form-control" value="<?php echo $dept_head_name; ?>" readonly>
                                <small class="text-danger error-msg" id="err-empdepthd"></small>
                            </div>


                            <!-- Project -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="prjNm" class="required-label">Project</label>
                                <select id="prjNm" name="prjNm" class="form-control select2 prjNm">
                                    <option value=''>Choose Project</option>
                                    <?php
                                    $pfq = mysqli_query($con, "SELECT pname,id FROM prj_project WHERE status='1'");
                                    while ($pgq = mysqli_fetch_object($pfq)) {
                                        echo "<option value='{$pgq->id}'>{$pgq->pname}</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-prjNm"></small>
                            </div>

                            <!-- Sub-project -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="spjNm" class="required-label">Sub-project</label>
                                <select id="spjNm" name="spjNm" class="form-control select2 spjNm">
                                    <option value=''>--Choose Sub Project--</option>
                                </select>
                                <small class="text-danger error-msg" id="err-spjNm"></small>
                            </div>
                        </div>

                        <div class="row" style="margin-left:0px !important;">
                            <!-- Billing Milestone -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="bmsnm" class="">Billing Milestone</label> <!-- required-label BMS validatio is removed as per the Janamajaya on 17-11-2025 telegram message -->
                                <select id="bmsnm" name="bmsnm" class="form-control select2 bmsnm">
                                    <option value="">---Select Billing Milestone---</option>
                                </select>
                                <small class="text-danger error-msg" id="err-bmsnm"></small>
                            </div>

                            <!-- Organization -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="org" class="required-label">Organization</label>
                                <select id="org" name="org" class="form-control select2 org">
                                    <option value=''>---Select Organisation---</option>
                                    <?php
                                    $sqs = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE status='1'");
                                    while ($rsm = mysqli_fetch_array($sqs)) {
                                        echo "<option value='{$rsm['id']}'>{$rsm['organisation']}</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-org"></small>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Journal Expense Detials part -->
            <div class="row mb-3">
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-heading bg-dark d-flex align-items-center" style="justify-content: space-between;">
                        <h5 class="fw-bolder m-0 text-white">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Journal Expense Details
                        </h5>

                        <button type="button" id="appendButton" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-plus"></i> Add More
                        </button>
                    </div>


                    <div class="panel-body" style="padding: 5px;">
                        <div class="table-responsive fixed-table-container">
                            <table class="table table-bordered table-fixed" id="example23" style="margin-bottom: 0px;">

                                <!-- THEAD hidden on phones (<=576px), visible on tablet/desktop -->
                                <thead>
                                    <tr>
                                        <th class="bg-dark required-label" style="width: 15%;">Expense Head</th>
                                        <th class="bg-dark required-label" style="width: 20%;">Head Sub Category</th>
                                        <th class="bg-dark required-label" style="width: 20%;">Expense Date</th>
                                        <th class="bg-dark required-label" style="width: 10%;">Attachment</th>
                                        <th class="bg-dark required-label" style="width: 15%;">Remark</th>
                                        <th class="bg-dark required-label" style="width: 15%;">Amount</th>
                                        <th class="bg-dark" style="width: 5%;">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr class="expense-row">
                                        <td data-label="Expense Head">
                                            <select id="expenseHead0" class="form-control expenseHead select2" name="expenseHead[]">
                                                <option value="">Select Head</option>
                                                <?php
                                                $getbmsqr = mysqli_query($con, "SELECT id, subtypenm FROM fin_grouping_subtype WHERE status='1'");
                                                while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                    echo "<option value='{$fthbms->id}'>{$fthbms->subtypenm}</option>";
                                                }
                                                ?>
                                            </select>
                                            <small class="text-danger error-msg" id="err-expenseHead0"></small>
                                        </td>

                                        <td data-label="Head Sub Category">
                                            <select id="expenseHeadSub0" class="form-control expenseHeadSub select2" name="expenseHeadSub[]">
                                                <option value="">Select Sub Head</option>
                                            </select>
                                            <small class="text-danger error-msg" id="err-expenseHeadSub0"></small>
                                        </td>

                                        <td data-label="Expense Date">
                                            <input type="text" id="expenseDate0" class="form-control expenseDate" name="expenseDate[]" autocomplete="off" onkeydown="return false;" style="position: relative;z-index: 0;">
                                            <small class="text-danger error-msg" id="err-expenseDate0"></small>
                                        </td>

                                        <td data-label="Attachment">
                                            <input type="file" id="attachment0" class="form-control attachment" name="attachment[0][]" accept=".pdf,.jpeg,.jpg,.png" multiple>
                                            <small class="text-danger error-msg" id="err-attachment0"></small>
                                        </td>

                                        <td data-label="Remark">
                                            <textarea id="expenseRemark0" class="form-control expenseRemark" name="expenseRemark[]"></textarea>
                                            <small class="text-danger error-msg" id="err-expenseRemark0"></small>
                                        </td>

                                        <td data-label="Amount">
                                            <input type="text" id="amount0" class="form-control amount" name="amount[]">
                                            <small class="text-danger error-msg" id="err-amount0"></small>
                                        </td>

                                        <td data-label="Actions">
                                            <button type="button" class="btn btn-tumblr btn-sm GetDetails" data-toggle="modal" data-target="#exampleModalCenter">
                                                Get Details
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="4">Grand Total Expense Amount</th>
                                        <th colspan="3">
                                            <input type="text" id="expenseTotalAmount" name="expenseTotalAmount" class="form-control expenseTotalAmount" value="0" readonly>
                                        </th>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>


                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-body" style="padding: 8px !important;">
                        <div style="display: flex; flex-wrap: wrap;">
                            <div style="flex: 1 1 91%; padding-right: 10px;">
                                <label for="description" class="required-label">Description</label>
                                <textarea name="description" id="description" class="form-control description"></textarea>
                                <small class="text-danger error-msg" id="err-description"></small>
                            </div>
                            <div class="mt-1" style="flex: 1 1 9%; display: flex; align-items: flex-end; justify-content: flex-end;">
                                <button type="submit" id="expenseSubmit" name="newEntry" class="btn btn-danger" style="width: 100%;">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div id="Loader"></div>
    </section>

    <!-- Modal -->
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">My Journal Expense Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- End of modal -->
</div>
<?php require_once('../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script> -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>


<!-- Scritpt for get details dynamicly -->
<script>
    $(document).ready(function() {
        $('#prjNm').on('change', function() {
            var project_id = $(this).val();

            $('#spjNm').html('<option value="">Loading...</option>');
            $('#bmsnm').html('<option value="">Loading...</option>');

            if (project_id !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        project_id: project_id,
                        action: 'getSubproject'
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        $("#Loader").html('');
                        var options = '<option value="">Select Sub-project</option>';
                        $.each(response, function(index, item) {
                            options += '<option value="' + item.id + '">' + item.spname + '</option>';
                        });
                        $('#spjNm').html(options);
                    },
                    error: function() {
                        $('#spjNm').html('<option value="">Error loading Sub-project list</option>');
                    }
                });
            } else {
                $('#spjNm').html('<option value="">Select Sub-project</option>');
                $('#bmsnm').html('<option value="">Select Billing Milestone</option>');
            }
        });

        $('#spjNm').on('change', function() {
            var subprojectId = $(this).val();
            var project_id = $("#prjNm").val();
            $('#bmsnm').html('<option value="">Loading...</option>');

            if (project_id !== '' && subprojectId != '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        project_id: project_id,
                        subprojectId: subprojectId,
                        action: 'getBillingMilestone'
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response2) {
                        $("#Loader").html('');
                        var options = '<option value="">Select Billing Milestone</option>';
                        $.each(response2, function(index, item) {
                            options += '<option value="' + item.id + '">' + item.sub_bms + '</option>';
                        });
                        $('#bmsnm').html(options);
                    },
                    error: function() {
                        $('#bmsnm').html('<option value="">Error loading Billing Milestone list</option>');
                    }
                });
            } else {
                $('#bmsnm').html('<option value="">Select Billing Milestone</option>');
            }
        });

        $('#example23').on('change', '.expenseHead', function() { // Get Sub Head Category Select field
            var $row = $(this).closest('tr'); // get the current row
            var headId = $(this).val(); // get selected head ID
            var $subHeadDropdown = $row.find('.expenseHeadSub'); // find the sub-head dropdown in same row

            if (headId !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        head_id: headId,
                        action: 'getsubHeadCategory'
                    },
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        $("#Loader").html('');
                        $subHeadDropdown.html(response); // ðŸ”¥ directly inject <option> tags into select
                    },
                    error: function() {
                        $subHeadDropdown.html('<option value="">Error loading Sub Head</option>');
                    }
                });
            } else {
                $subHeadDropdown.html('<option value="">Select Sub Head</option>');
            }
        });

        $('#example23').on('change', '.expenseHeadSub', function() { // Get disbale Date selection 

            var $row = $(this).closest('tr'); // get the current row
            var SubheadId = $(this).val(); // get selected head ID
            var HeadId = $row.find('.expenseHead').val();
            var prjNmValue = $(".prjNm").val();
            var spjNmValue = $(".spjNm").val();
            // var orgValue = $(".org").val();
            var ExpenseFor = "<?php echo $sessionid; ?>";
            $("#expenseSubmit").attr("disabled", false);


            var $expenseDate = $row.find('.expenseDate'); // find the sub-head dropdown in same row

            if (HeadId !== '' && prjNmValue !== '' && spjNmValue !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        HeadId: HeadId,
                        SubheadId: SubheadId,
                        prjNmValue: prjNmValue,
                        spjNmValue: spjNmValue,
                        // orgValue: orgValue,
                        ExpenseFor: ExpenseFor,
                        action: 'BlockDateSelection'
                    },
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        $("#Loader").html('');
                        var TodayDate = new Date();
                        var specialMersion = new Date('2026-03-01');

                        let block_dates;
                        if (TodayDate <= specialMersion) {
                            block_dates = null;
                        } else {
                            block_dates = -30;
                        }

                        try {
                            const blockedDates = response; // Example: ["2025-07-09", "2025-07-15"]
                            $expenseDate.val('');
                            $expenseDate.datepicker('destroy'); // Destroy old instance if any
                            $expenseDate.datepicker({
                                dateFormat: 'dd-mm-yy',
                                maxDate: 0, // Today
                                minDate: block_dates, // 30 days before today
                                beforeShowDay: function(date) {
                                    const ymd = $.datepicker.formatDate('dd-mm-yy', date);
                                    if (blockedDates.includes(ymd)) {
                                        return [false, 'ui-state-disabled', 'Blocked Date'];
                                    }
                                    return [true, '', ''];
                                },
                                showAnim: 'slideDown'
                            });

                        } catch (e) {
                            console.error('Invalid response:', response);
                        }
                    },

                    error: function() {
                        $("#expenseSubmit").prop("disabled", true);
                    }
                });
            } else {
                if (SubheadId != '') {
                    $row.find('.expenseHead').val('').trigger('change'); // for select2
                    $(this).val('').trigger('change');
                    Swal.fire({
                        position: "middle",
                        icon: "warning",
                        title: 'Please select all these options in the following order: Project, Sub-Project, Organization, Head, Head Subcategory',
                        showConfirmButton: true,
                        timer: 5000
                    });
                }
            }
        });

        $("#example23").on('click', '.GetDetails', function() {
            var $row = $(this).closest('tr'); // get the current row
            var HeadId = $row.find('.expenseHead').val();
            var expenseHeadSub = $row.find('.expenseHeadSub').val();
            var prjNmValue = $(".prjNm").val();
            var spjNmValue = $(".spjNm").val();
            var ExpenseFor = "<?php echo $sessionid; ?>";

            if (HeadId != '' && prjNmValue != '' && spjNmValue != '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        HeadId: HeadId,
                        SubheadId: expenseHeadSub,
                        prjNmValue: prjNmValue,
                        spjNmValue: spjNmValue,
                        ExpenseFor: ExpenseFor,
                        action: 'getPastRequestDetails'
                    },
                    beforeSend: function() {
                        $("#modal-body").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        $("#Loader").html('');
                        $(".modal-body").html(response)
                        //  .modal-body 
                        // hear in modal will be apend the data 
                    },
                })
            } else {
                $(".modal-body").html('Please Select all the Required Filed First...')
            }
        })

        $(document).on('input', '.amount', function() {
            let total = 0;
            $('.amount').each(function() {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    total += val;
                }
            });
            $('#expenseTotalAmount').val(total.toFixed(2));
        });

    });

    function updateTotal() {
        let total = 0;
        $('.amount').each(function() {
            const val = parseFloat($(this).val());
            if (!isNaN(val)) {
                total += val;
            }
        });
        $('#expenseTotalAmount').val(total.toFixed(2));
    }
</script>


<script>
    $(document).ready(function() {
        let rowCount = $('#example23 tbody tr').length;

        function initializePlugins($row) {
            $row.find('.select2').select2({
                width: '100%'
            });
        }
        initializePlugins($('#example23 tbody tr').first());

        // Append new row
        $('#appendButton').on('click', function() {
            let newRow = `
            <tr class="expense-row">
                <td>
                    <select id="expenseHead${rowCount}" class="form-control expenseHead select2" name="expenseHead[]">
                        <option value=""> Select Head </option>
                        <?php
                        $getbmsqr = mysqli_query($con, "SELECT id, subtypenm FROM fin_grouping_subtype WHERE status='1'");
                        while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                            echo "<option value='{$fthbms->id}'>{$fthbms->subtypenm}</option>";
                        }
                        ?>
                    </select>
                    <small class="text-danger error-msg" id="err-expenseHead${rowCount}"></small>
                </td>
                <td>
                    <select id="expenseHeadSub${rowCount}" class="form-control expenseHeadSub select2" name="expenseHeadSub[]">
                        <option value=""> Select Sub Head </option>
                    </select>
                    <small class="text-danger error-msg" id="err-expenseHeadSub${rowCount}"></small>
                </td>
                <td>
                    <input type="text" id="expenseDate${rowCount}" class="form-control expenseDate" name="expenseDate[]" autocomplete="off" onkeydown="return false;" style="position: relative;z-index: 0;">
                    <small class="text-danger error-msg" id="err-expenseDate${rowCount}"></small>
                </td>
                <td>
                    <input type="file" id="attachment${rowCount}" class="form-control attachment" name="attachment[${rowCount}][]" accept=".pdf,.jpeg,.jpg,.png" multiple>
                    <small class="text-danger error-msg" id="err-attachment${rowCount}"></small>
                </td>
                <td>
                    <textarea id="expenseRemark${rowCount}" class="form-control expenseRemark" name="expenseRemark[]"></textarea>
                    <small class="text-danger error-msg" id="err-expenseRemark${rowCount}"></small>
                </td>
                <td>
                    <input type="text" id="amount${rowCount}" class="form-control amount" name="amount[]">
                    <small class="text-danger error-msg" id="err-amount${rowCount}"></small>
                </td>
                <td>
                    <button type="button" class="btn btn-default btn-sm removeRow"><i class="fa-solid fa-xmark" style="color: #f05151;"></i></button>
                    <button type="button" class="btn btn-tumblr btn-sm GetDetails" data-toggle="modal" data-target="#exampleModalCenter">Get Details</button>
                </td>
            </tr>`;

            let $newRow = $(newRow);
            $('#example23 tbody').append($newRow);
            initializePlugins($newRow);
            rowCount++;
        });

        $('#example23').on('click', '.removeRow', function() {
            $(this).closest('tr').remove();
            updateTotal();
        });
    });
</script>

<!-- histry back Script -->
<script>
    function navigateBack(event) {
        if (event) event.preventDefault();

        var previousPageURLs = sessionStorage.getItem('previousPageURLjexp');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = '../panel/journallistbyme.php';
            } else if ($previous == 'lst2') {
                $redirectUrl = '../panel/journallistforme.php';
            } else if ($previous == 'lst3') {
                $redirectUrl = '../panel/journalrequest.php';
            } else if ($previous == 'lst4') {
                $redirectUrl = '../panel/canceljournallist.php';
            } else if ($previous == 'lst5') {
                $redirectUrl = '../panel/journallist_report.php';
            } else {
                $redirectUrl = '../panel/journallistbyme.php';
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }
    }


    $(document).ready(function() {
        $('#backButton').on('click', navigateBack);
        document.addEventListener('contextmenu', function(e) {
            // alert('Right Cliks Not Allowed')
            e.preventDefault();
        });
    });
</script>

<!-- Validation Script -->
<script>
    $(document).ready(function() {
        // Amount field validation (blur event)
        $(document).on('blur', '.amount', function() {
            const $input = $(this);
            const val = $input.val().trim();
            const id = $input.attr('id');
            const $errorBox = $('#err-' + id);

            if (val === '' || isNaN(val) || parseFloat(val) < 0) {
                $input.addClass('is-invalid').val('');
                $errorBox.text('Amount must be a valid non-negative number.');

                setTimeout(() => {
                    $input.removeClass('is-invalid');
                    $errorBox.text('');
                }, 5000);
            } else {
                $input.removeClass('is-invalid');
                $errorBox.text('');
            }
            updateTotal();
        });

        let formSubmitted = false;

        // Main Form Submission
        $('#expenseForm').on('submit', function(e) {
            e.preventDefault();
            let isValid = true;

            var empType = '<?php echo $addemptype; ?>';
            if (empType == '' || empType == 'NA') {
                isValid = false;
                $("#emptype").css({
                    'background-color': '#ffe8e8',
                    'border-color': '#dc3545'
                });
                $("#err-emptype").text('Employee Type Can not be NA').show();
            }

            const fieldsToValidate = [{
                    id: 'prjNm',
                    name: 'Project'
                },
                {
                    id: 'spjNm',
                    name: 'Sub-project'
                },
                // {   // BMS validation is Removed as per the Janmjaya on 17/11/2025 telegram message 
                //     id: 'bmsnm',
                //     name: 'Billing Milestone'
                // },
                {
                    id: 'org',
                    name: 'Organization'
                },
                {
                    id: 'description',
                    name: 'Message'
                }
            ];

            fieldsToValidate.forEach(field => {
                const $input = $('#' + field.id);
                const $error = $('#err-' + field.id);
                const val = $input.val()?.trim();
                const isSelect2 = $input.hasClass('select2');
                let errorMessage = '';

                if (!val) {
                    errorMessage = `${field.name} is required`;
                }

                if (errorMessage) {
                    isValid = false;

                    if (isSelect2) {
                        $input.next('.select2-container').find('.select2-selection').addClass('is-invalid');
                    } else {
                        $input.css({
                            'background-color': '#ffe8e8',
                            'border-color': '#dc3545'
                        }).focus();
                    }

                    $error.text(errorMessage).show();

                    setTimeout(() => {
                        $error.text('').hide();
                        if (isSelect2) {
                            $input.next('.select2-container').find('.select2-selection').removeClass('is-invalid');
                        } else {
                            $input.css({
                                'background-color': '',
                                'border-color': ''
                            });
                        }
                    }, 5000);
                }
            });

            // Row-wise validation
            $('.expenseDate').each(function() {
                const inputId = $(this).attr('id'); // e.g. 'expenseDate5'
                const rowIndex = inputId.replace('expenseDate', ''); // Get the number part

                if (!validateRowInputs(rowIndex)) {
                    isValid = false;
                }
            });

            var JrnlExpTotalValue = $("#expenseTotalAmount").val();
            if ((JrnlExpTotalValue == '' || JrnlExpTotalValue == 0 || JrnlExpTotalValue < 0) && isValid == true) {
                isValid = false;
                $("#expenseTotalAmount").css({
                    'background-color': '#ffe8e8',
                    'border-color': '#dc3545'
                });
                Swal.fire({
                    position: "center",
                    icon: "error",
                    title: "Grand Total Expense Amount Can't be Empty or Zero.",
                    showConfirmButton: true
                });
            }


            // If all validations pass, proceed to submit
            if (isValid && !formSubmitted) {
                formSubmitted = true;
                $('#expenseSubmit').prop('disabled', true);
                const formData = new FormData(this);
                formData.append('formType', 'NewJournlExpEntry');
                console.log("Form Data Details:");
                for (let [key, value] of formData.entries()) {
                    console.log(`${key}:`, value);
                }

                $.ajax({
                    url: 'submission_hendling.php',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $("#Loader").html(`
                            <div id="preloader-background">
                                <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                                <svg id="centre-logo" width="0.833in" height="0.931in">
                                    <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" />
                                </svg>
                            </div>
                        `);
                    },
                    success: function(response) {
                        setTimeout(() => {
                            $("#Loader").html('');
                        }, 1500);

                        try {
                            response = JSON.parse(response);
                        } catch (e) {
                            Swal.fire({
                                position: "top",
                                icon: "error",
                                title: `Unexpected response from server: ${response}`,
                                showConfirmButton: true
                            });
                            return;
                        }

                        const msg = response.message;

                        if (response.success === true) {
                            $('#expenseForm')[0].reset();
                            Swal.fire({
                                position: "top",
                                icon: "success",
                                title: msg,
                                showConfirmButton: true,
                                timer: 5000
                            }).then(() => navigateBack());
                        } else {
                            Swal.fire({
                                position: "top",
                                icon: "warning",
                                title: msg,
                                showConfirmButton: true,
                                timer: 5000
                            });
                            formSubmitted = false;
                            $('#expenseSubmit').prop('disabled', false);
                            // }).then(() => navigateBack());

                            console.log("Server Error Message:", response.errLog);
                        }
                    },
                    error: function(xhr) {
                        console.error("Submission failed:", xhr.responseText);
                        Swal.fire({
                            position: "top",
                            icon: "error",
                            title: "Error submitting form. Please try again.",
                            showConfirmButton: true
                        }).then(() => navigateBack());
                    }
                });
            } else {
                Swal.fire({
                    position: "center",
                    icon: "error",
                    title: "All required (star-marked) fields are mandatory. Please check — some fields are still incomplete.",
                    showConfirmButton: true
                });
            }
        });
    });

    // Validate Dynamic Row Fields
    function validateRowInputs(rowIndex) {
        let isValid = true;

        const rowFields = [{
                id: `expenseDate${rowIndex}`,
                name: 'Expense Date'
            },
            {
                id: `expenseHead${rowIndex}`,
                name: 'Expense Head'
            },
            {
                id: `expenseHeadSub${rowIndex}`,
                name: 'Sub Head'
            },
            {
                id: `attachment${rowIndex}`,
                name: 'Attachment'
            },
            {
                id: `expenseRemark${rowIndex}`,
                name: 'Remark'
            },
            {
                id: `amount${rowIndex}`,
                name: 'Amount'
            }
        ];

        // Function to apply error styles and reset them after a timeout
        function applyErrorStyles($input, $error, errorMessage, isSelect2) {
            if (isSelect2) {
                $input.next('.select2-container').find('.select2-selection').addClass('is-invalid');
            } else {
                $input.css({
                    'background-color': '#ffe8e8',
                    'border-color': '#dc3545'
                }).focus();
            }

            $error.text(errorMessage).show();

            setTimeout(() => {
                $error.text('').hide();
                if (isSelect2) {
                    $input.next('.select2-container').find('.select2-selection')
                        .removeClass('is-invalid');
                } else {
                    $input.css({
                        'background-color': '',
                        'border-color': ''
                    });
                }
            }, 5000);
        }

        rowFields.forEach(field => {
            const $input = $('#' + field.id);
            const $error = $('#err-' + field.id);
            const isSelect2 = $input.hasClass('select2');
            let errorMessage = '';

            if (field.id.includes('attachment')) {
                const fileInput = $input[0];
                const files = fileInput?.files;
                const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'jpj'];
                const maxFileSize = 10 * 1024 * 1024;
                const maxTotalSize = 50 * 1024 * 1024;
                let totalSize = 0;

                if (!files || files.length === 0) {
                    errorMessage = `${field.name} is required`;
                } else {
                    var count = 0;
                    for (const file of files) {
                        count++;
                        const ext = file.name.split('.').pop().toLowerCase();
                        const size = file.size;

                        if (!allowedExtensions.includes(ext)) {
                            errorMessage = `Invalid file type: .${ext}`;
                            break;
                        }

                        if (size > maxFileSize) {
                            errorMessage = `File size is too big. It must be 10MB or less. (File Name: ${file.name} - Current Size: ${size} MB).`;
                            break;
                        }

                        totalSize += size;

                        if (totalSize > maxTotalSize) {
                            errorMessage = `The total size of your ${count} files is too big. It must be 50 MB or less. (Your current size: ${totalSize})`;
                            break;
                        }
                    }
                }

                if (errorMessage) {
                    isValid = false;
                    applyErrorStyles($input, $error, errorMessage, isSelect2);

                    Swal.fire({
                        icon: 'error',
                        title: errorMessage,
                        showConfirmButton: true
                    });
                }

            } else {
                const val = $input.val()?.trim();

                if (!val) {
                    errorMessage = `${field.name} is required`;
                } else if (field.id.includes('amount') && (isNaN(val) || parseFloat(val) < 0)) {
                    errorMessage = `${field.name} must be a valid number`;
                }

                if (errorMessage) {
                    isValid = false;
                    applyErrorStyles($input, $error, errorMessage, isSelect2);
                }
            }
        });

        if (isValid) {
            // helper: get numeric suffix from an element's id like expenseDate12 -> 12
            function getIdSuffix($el, prefix) {
                const id = $el.attr('id') || '';
                const m = id.match(new RegExp(prefix + '(\\d+)$'));
                return m ? m[1] : null;
            }

            function normalizeDate(dateStr) {
                if (!dateStr) return '';
                dateStr = dateStr.trim();
                if (dateStr.includes('/')) {
                    const parts = dateStr.split('/');
                    if (parts.length === 3) {
                        if (parts[0].length === 4) {
                            return `${parts[0].padStart(4,'0')}-${parts[1].padStart(2,'0')}-${parts[2].padStart(2,'0')}`;
                        } else {
                            return `${parts[2].padStart(4,'0')}-${parts[1].padStart(2,'0')}-${parts[0].padStart(2,'0')}`;
                        }
                    }
                } else if (dateStr.includes('-')) {
                    const parts = dateStr.split('-');
                    if (parts.length === 3) {
                        if (parts[0].length === 4) {
                            // yyyy-mm-dd already
                            return `${parts[0].padStart(4,'0')}-${parts[1].padStart(2,'0')}-${parts[2].padStart(2,'0')}`;
                        } else {
                            // dd-mm-yyyy -> convert
                            return `${parts[2].padStart(4,'0')}-${parts[1].padStart(2,'0')}-${parts[0].padStart(2,'0')}`;
                        }
                    }
                }
                // fallback: return trimmed string
                return dateStr;
            }

            const $currentDateInput = $(`#expenseDate${rowIndex}`);
            const $currentHeadInput = $(`#expenseHead${rowIndex}`);
            const $currentSubInput = $(`#expenseHeadSub${rowIndex}`);

            const currDateNorm = normalizeDate($currentDateInput.val());
            const currHead = ($currentHeadInput.val() ?? '').toString().trim();
            const currSub = ($currentSubInput.val() ?? '').toString().trim();

            let duplicateFound = false;
            let duplicateIndex = null;

            // iterate the actual rows rather than assuming sequential numeric ids
            $('.expense-row').each(function() {
                if (duplicateFound) return; // already found, exit early

                const $row = $(this);

                // Try to find the date/head/sub inputs inside this row.
                // This avoids relying on global id indices.
                const $otherDateInput = $row.find('[id^="expenseDate"]');
                const $otherHeadInput = $row.find('[id^="expenseHead"]:not([id^="expenseHeadSub"])'); // avoid matching sub id
                const $otherSubInput = $row.find('[id^="expenseHeadSub"]');

                if ($otherDateInput.length === 0 || $otherHeadInput.length === 0 || $otherSubInput.length === 0) {
                    // If this row doesn't have expected fields, skip it.
                    return;
                }

                const otherSuffix = getIdSuffix($otherDateInput, 'expenseDate');
                if (otherSuffix === null) return;

                // skip same row
                if (otherSuffix.toString() === rowIndex.toString()) return;

                const otherDateNorm = normalizeDate($otherDateInput.val());
                const otherHead = ($otherHeadInput.val() ?? '').toString().trim();
                const otherSub = ($otherSubInput.val() ?? '').toString().trim();

                // Compare normalized values (strict equality)
                if (currDateNorm === otherDateNorm && currHead === otherHead && currSub === otherSub) {
                    duplicateFound = true;
                    duplicateIndex = otherSuffix;
                }
            });

            if (duplicateFound) {
                isValid = false;

                // highlight current row's inputs
                $(`#expenseDate${rowIndex}, #expenseHead${rowIndex}, #expenseHeadSub${rowIndex}`)
                    .css({
                        backgroundColor: '#ffe8e8',
                        borderColor: '#dc3545'
                    });

                // highlight duplicate row's inputs (if exists)
                if (duplicateIndex !== null) {
                    $(`#expenseDate${duplicateIndex}, #expenseHead${duplicateIndex}, #expenseHeadSub${duplicateIndex}`)
                        .css({
                            backgroundColor: '#ffe8e8',
                            borderColor: '#dc3545'
                        });
                }

                Swal.fire({
                    icon: "error",
                    title: "Duplicate Row Not Allowed",
                    html: `Row <b>${rowIndex}</b> and Row <b>${duplicateIndex}</b> have the same:
                   <br><b>Expense Date, Expense Head, Sub Head</b>`,
                    confirmButtonText: "Okay"
                });

                return false;
            }
        }

        return isValid;
    }
</script>

<!-- Sreedhra Dynamic Reset Script -->
<script>
    $(document).ready(function() {
        const fieldOrderUsedForOnchange = [ // Organisation reset is removed as this is an individual filed
            'prjNm', 'spjNm', 'bmsnm', //'org' 
        ];
        const fieldOrder = [ // Organisation reset is removed as this is an individual filed
            'prjNm', 'spjNm', 'bmsnm', //'org',
            'expenseHead', 'expenseHeadSub', 'expenseDate',
            'attachment', 'expenseRemark', 'amount'
        ];

        function resetFollowingFields(changedElement) {
            const $changed = $(changedElement);
            const changedClasses = $changed.attr('class').split(/\s+/);
            const changedClass = changedClasses.find(cls => fieldOrder.includes(cls));
            if (!changedClass) return;

            let startReset = false;

            fieldOrder.forEach(cls => {
                if (cls === changedClass) {
                    startReset = true;
                    return; // skip the changed one itself
                }

                if (startReset) {
                    // Reset all matching fields
                    $(`.${cls}`).each(function() {
                        const $el = $(this);
                        if ($el.is('input[type="text"], input[type="date"], input[type="file"], textarea')) {
                            $el.val('');
                        } else if ($el.is('select')) {
                            $el.val('').trigger('change'); // for select2
                        }
                    });
                }
            });
        }

        // Delegate handler for all defined field classes
        fieldOrderUsedForOnchange.forEach(cls => {
            $(document).on('change', `.${cls}`, function() {
                resetFollowingFields(this);
            });
        });
    });
</script>