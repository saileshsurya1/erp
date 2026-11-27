<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../new_header.php');
require_once('../../finance/dbFun.php');
$db = new Dbfun($con);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$createdDate = date('Y-m-d');
$createdDateTime = date('Y-m-d H:i:s');
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];

?>
<title> Journal Expense</title>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

<!-- Mobile Responseive Css -->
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

<!-- Attachment modal Style -->
<style>
    .verify-row {
        transition: all 0.4s ease;
    }

    .verify-row.removing {
        opacity: 0;
        transform: translateX(-20px);
    }

    .badge {
        font-size: 11px;
    }

    .premium-modal {
        border-radius: 8px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }

    #verifyList {
        margin-top: 10px;
    }

    .verify-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 10px;
        margin-bottom: 8px;
        border-radius: 6px;
        background: #f8f9fb;
        transition: all 0.3s ease;
    }

    .verify-row.success {
        background: #eafaf1;
    }

    .verify-row.error {
        background: #fdecea;
    }

    .file-name {
        font-weight: 500;
        color: #333;
    }

    .status-label {
        font-weight: 600;
    }

    .status-loading {
        color: #f0ad4e;
    }

    .status-success {
        color: #28a745;
    }

    .status-error {
        color: #dc3545;
    }

    #finalStatus {
        margin-top: 15px;
        font-size: 15px;
        font-weight: 600;
    }
</style>


<?php
if (isset($_GET['id'])) {
    $jrnlExpentryId = $_GET['id'];
    $previous = $_GET['prv'];
} else {
    echo "<script>alert('Something Went Wrong please try after Some time or Contact Support Team !') history.back()</script>";
}
?>
<?php
$vnqr = mysqli_query($con, " SELECT x.*, a.pname, b.spname,e.organisation as OrgName, c.fullname as CreatorName, d.fullname as CreatedForName FROM `exp_journal_entry` x INNER JOIN prj_project a ON (x.project = a.id) INNER JOIN prj_subproject b ON (x.subproject = b.id) INNER JOIN prj_organisation e ON (x.organisation = e.id) INNER JOIN mstr_emp c ON (x.entered_by = c.id) INNER JOIN mstr_emp d ON (x.employee_name = d.id) WHERE x.id='$jrnlExpentryId'");
$fetch = mysqli_fetch_object($vnqr);

// Use $fetch instead of $fetchDtls
$pname              = $fetch->pname;
$spname             = $fetch->spname;
$organisation       = $fetch->OrgName;
$CreatorName        = $fetch->CreatorName;
$CreatedForName     = $fetch->CreatedForName;

$ref_no             = $fetch->ref_no;
$CreatorNameID      = $fetch->entered_by;
$entered_by_empcode = $fetch->entered_by_empcode;
$emptype            = $fetch->emptype;

$CreatedForNameID   = $fetch->employee_name;
$enteredfor_empcode = $fetch->enteredfor_empcode;
$projectID          = $fetch->project;
$subprojectID       = $fetch->subproject;
$billing_milestone  = $fetch->billing_milestone;
$total_amount       = $fetch->total_amount;

$apprvl_stg         = $fetch->apprvl_stg;
$finl_aprvl         = $fetch->finl_aprvl;
$orgId              = $fetch->organisation;
$shtno              = $fetch->shtno;
$sht_attch          = $fetch->sht_attch;
$msg                = $fetch->msg;
$created_by         = $fetch->created_by;
$created_on         = $fetch->created_on;
$status             = $fetch->status;
$is_new             = $fetch->is_new;


// Store path based on created date   /// 18-11-2025 this one is updated for issue occurance
// $Storepath = (date('Y-m-d', strtotime($created_on)) < '2025-11-14') ? "../panel/uploads/exp_journal/" : "../JournalExpense/Uploads/"; 

function resolveAttachmentPath($filename, $created_on)
{
    $oldPath = "../panel/uploads/exp_journal/";
    $newPath = "../JournalExpense/Uploads/";
    $isOldDate = (date('Y-m-d', strtotime($created_on)) < '2025-11-14');

    $primaryPath   = $isOldDate ? $oldPath : $newPath;
    $alternatePath = $isOldDate ? $newPath : $oldPath;

    if (file_exists($primaryPath . $filename)) {
        return $primaryPath . $filename;
    }

    if (file_exists($alternatePath . $filename)) {
        return $alternatePath . $filename;
    }
    return false;
}


// get hear Project Cordinator and Depart Head and Employee type of Curent Time (Latest) for the Creator ($CreatorNameID)
$empDetails = $db->getEmployeeDetails($CreatorNameID);
$prj_co_id      = $empDetails['prj_co_id'];
$prj_co_name    = $empDetails['prj_co_name'];
$dept_head_id   = $empDetails['dept_head_id'];
$dept_head_name = $empDetails['dept_head_name'];
$emp_type       = $empDetails['emp_type']; // Emp type id 
$addemptype     = $empDetails['addemptype']; // Emp type Strng

// Additional details
$sub_bmsNm       = $db->shownamefromidAlt("sub_bms", "prj_sub_bms", "id='$billing_milestone'");

?>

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
                                <input type="text" id="dt" name="dt" class="form-control" value="<?php echo date('d-m-Y', strtotime($created_on)); ?>" readonly>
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
                                        $selected = '';
                                        if ($projectID == $pgq->id) $selected = 'selected';
                                        echo "<option value='{$pgq->id}' {$selected}>{$pgq->pname}</option>";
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
                                    <?php
                                    $query = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE pid = '$projectID' ORDER BY spname ASC");
                                    while ($spgq = mysqli_fetch_object($query)) {
                                        $selected = '';
                                        if ($subprojectID == $spgq->id) $selected = 'selected';
                                        echo "<option value='{$spgq->id}' {$selected}>{$spgq->spname}</option>";
                                    } ?>
                                </select>
                                <small class="text-danger error-msg" id="err-spjNm"></small>
                            </div>
                        </div>

                        <div class="row" style="margin-left:0px !important;">
                            <!-- Billing Milestone -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="bmsnm" class="">Billing Milestone</label> <!-- required-label is remoaved as per the janmajaya saying in telegram on 17-11-2025 -->
                                <select id="bmsnm" name="bmsnm" class="form-control select2 bmsnm">
                                    <option value="">---Select Billing Milestone---</option>
                                    <?php
                                    $query = mysqli_query($con, "SELECT id, sub_bms FROM `prj_sub_bms` WHERE project_id = '$projectID' AND sproject_id='$subprojectID' ORDER BY sub_bms ASC");
                                    while ($bmsp = mysqli_fetch_object($query)) {
                                        $selected = '';
                                        if ($billing_milestone == $bmsp->id) $selected = 'selected';
                                        echo "<option value='{$bmsp->id}' {$selected}>{$bmsp->sub_bms}</option>";
                                    } ?>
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
                                    while ($rsm = mysqli_fetch_object($sqs)) {
                                        $selected = '';
                                        if ($orgId == $rsm->id) $selected = 'selected';
                                        echo "<option value='{$rsm->id}' {$selected}>{$rsm->organisation}</option>";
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
                        <div class="table-responsive fixed-table-container ">
                            <input type="hidden" id="TotalDelet" name="TotalDelet" value="">
                            <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
                                <thead>
                                    <tr>
                                        <th class="bg-dark required-label" style="width: 15%;">Expense Head </th>
                                        <th class="bg-dark required-label" style="width: 20%;">Head Sub Category </th>
                                        <th class="bg-dark required-label" style="width: 10%;">Expense Date </th>
                                        <th class="bg-dark required-label" style="width: 10%;">Attachment</th>
                                        <th class="bg-dark required-label" style="width: 15%;">Remark</th>
                                        <th class="bg-dark required-label" style="width: 10%;">Petty Cash Request No</th>
                                        <th class="bg-dark required-label" style="width: 15%;">Amount</th>
                                        <th class="bg-dark" style="width: 5%;"> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    $totalAmount = 0;
                                    $directPayDetilsQ = mysqli_query($con, "SELECT x.id as JournalExpOrginlId, x.amount, x.expense_reasons, x.expense_reasons_subgroup,x.exp_dt,x.remark, y.subtypenm,y.lnkwith,y.col_nm,x.patty_request_no FROM `exp_journal_expenditure_orginal` x INNER JOIN fin_grouping_subtype y ON (x.expense_reasons = y.id) WHERE x.journal_id = '$jrnlExpentryId'");
                                    while ($row87 = mysqli_fetch_object($directPayDetilsQ)) {
                                        $JournalExpOrginlId = $row87->JournalExpOrginlId;
                                        $amount = $row87->amount;
                                        $totalAmount += $row87->amount;
                                        $expense_reasons = $row87->expense_reasons;
                                        $expense_reasons_subgroup = $row87->expense_reasons_subgroup;
                                        $exp_dt = date('d-m-Y', strtotime($row87->exp_dt));
                                        $remark = $row87->remark;
                                        $subtypenm = $row87->subtypenm;
                                        $lnkwith = $row87->lnkwith;
                                        $col_nm = $row87->col_nm;
                                        $patty_request_no = $row87->patty_request_no;


                                        $attachmentArry = [];
                                        $attachQuery = mysqli_query($con, "SELECT x.id,x.attachment FROM `exp_journal_attachment` x WHERE  x.journal_id='$jrnlExpentryId'  AND x.expenditure_id='$JournalExpOrginlId'");

                                        while ($row34 = mysqli_fetch_object($attachQuery)) {
                                            $attachmentArry[] = $row34->attachment;
                                        } ?>
                                        <tr class="expense-row">
                                            <td>
                                                <select id="expenseHead<?php echo $i; ?>" class="form-control expenseHead select2" name="expenseHead[]">
                                                    <option value=""> Select Head </option>
                                                    <?php $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype`  WHERE `status`='1'");
                                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                        $selected = '';
                                                        if ($expense_reasons == $fthbms->id) $selected = 'selected';
                                                        echo "<option value='" . $fthbms->id . "' $selected>" . $fthbms->subtypenm . "</option>";
                                                    } ?>
                                                </select>
                                                <small class="text-danger error-msg" id="err-expenseHead1"></small>
                                            </td>
                                            <td>
                                                <script>
                                                    var headId = "<?php echo $expense_reasons; ?>";
                                                    var subHeadID = "<?php echo $expense_reasons_subgroup; ?>";
                                                    if (headId !== '') {
                                                        $.ajax({
                                                            type: 'POST',
                                                            url: 'getDetailsofThis.php',
                                                            data: {
                                                                head_id: headId,
                                                                subHeadID: subHeadID,
                                                                action: 'getsubHeadCategory'
                                                            },
                                                            beforeSend: function() {
                                                                $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                                            },
                                                            success: function(response) {
                                                                $("#Loader").html('');
                                                                $("#expenseHeadSub<?php echo $i; ?>").html(response);
                                                            },
                                                            error: function() {
                                                                $("#expenseHeadSub<?php echo $i; ?>").html('<option value="">Error loading Sub Head</option>');
                                                            }
                                                        });
                                                        $('#expenseHeadSub<?php echo $i; ?>').select2({
                                                            width: '200px'
                                                        });

                                                    }
                                                </script>

                                                <select id="expenseHeadSub<?php echo $i; ?>" class="form-control expenseHeadSub select2" name="expenseHeadSub[]" style="width:200px;">
                                                    <option value=""> Select Sub Head </option>
                                                </select>
                                                <small class="text-danger error-msg" id="err-expenseHeadSub<?php echo $i; ?>"></small>
                                            </td>
                                            <td>
                                                <script>
                                                    // These PHP variables must be rendered in the JS properly
                                                    var journalId = "<?php echo $jrnlExpentryId; ?>";
                                                    var prjNmValue = "<?php echo $projectID; ?>";
                                                    var spjNmValue = "<?php echo $subprojectID; ?>";
                                                    var ExpenseFor = "<?php echo $CreatedForNameID; ?>";
                                                    var HeadId = "<?php echo $expense_reasons; ?>";
                                                    var SubheadId = "<?php echo $expense_reasons_subgroup; ?>";

                                                    if (HeadId !== '' && prjNmValue !== '' && spjNmValue !== '') {
                                                        $.ajax({
                                                            type: 'POST',
                                                            url: 'getDetailsofThis.php',
                                                            data: {
                                                                HeadId: HeadId,
                                                                SubheadId: SubheadId,
                                                                prjNmValue: prjNmValue,
                                                                spjNmValue: spjNmValue,
                                                                ExpenseFor: ExpenseFor,
                                                                journlId: journalId,
                                                                action: 'BlockDateSelection'
                                                            },
                                                            beforeSend: function() {
                                                                $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                                            },
                                                            success: function(response) {
                                                                $("#Loader").html('');

                                                                // --- convert journal created date (DD-MM-YYYY -> YYYY-MM-DD) ---
                                                                var journlEntDt = "<?php echo $created_on; ?>"; // expected dd-mm-YYYY
                                                                journlEntDt = journlEntDt.replace(/(\d{2})-(\d{2})-(\d{4})/, "$3-$2-$1");
                                                                var journalDate = new Date(journlEntDt);
                                                                journalDate.setHours(0, 0, 0, 0);

                                                                // --- cutoff date that decides full-past vs 30-day rule ---
                                                                var specialMersion = new Date("2026-04-01");
                                                                specialMersion.setHours(0, 0, 0, 0);
                                                                var sessionId = "<?php echo $_SESSION['ERP_SESS_ID'] ?>";

                                                                // --- compute minDate: null (allow all past) or a Date object (journalDate - 30) ---
                                                                var minDate = null;
                                                                if (journalDate > specialMersion && sessionId !='74') {
                                                                    minDate = new Date(journalDate);
                                                                    minDate.setDate(minDate.getDate() - 30);
                                                                    minDate.setHours(0, 0, 0, 0);
                                                                }

                                                                // --- safely parse blockedDates from response (server should return JSON array of dd-mm-yy strings) ---
                                                                var blockedDates = [];
                                                                try {
                                                                    if (typeof response === "string" && response.trim() !== "") {
                                                                        blockedDates = JSON.parse(response);
                                                                    } else if (Array.isArray(response)) {
                                                                        blockedDates = response;
                                                                    } else {
                                                                        blockedDates = [];
                                                                    }
                                                                    if (!Array.isArray(blockedDates)) blockedDates = [];
                                                                } catch (e) {
                                                                    console.warn("Blocked-dates parse failed, using empty array:", e, response);
                                                                    blockedDates = [];
                                                                }

                                                                // --- target element ---
                                                                var $dp = $("#expenseDate<?php echo $i; ?>");

                                                                // destroy previous instance if any
                                                                try {
                                                                    $dp.datepicker("destroy");
                                                                } catch (e) {}

                                                                // init datepicker using Date objects for min/max (ensures correct range)
                                                                $dp.datepicker({
                                                                    dateFormat: 'dd-mm-yy',
                                                                    maxDate: journalDate,
                                                                    minDate: minDate, // either null or Date object
                                                                    beforeShowDay: function(date) {
                                                                        var ymd = $.datepicker.formatDate('dd-mm-yy', date);
                                                                        if (blockedDates.includes(ymd)) {
                                                                            return [false, 'ui-state-disabled', 'Blocked Date'];
                                                                        }
                                                                        return [true, ''];
                                                                    },
                                                                    showAnim: 'slideDown'
                                                                });

                                                                // optional: if input already has a value (server rendered), validate and set it
                                                                var existingVal = $dp.val(); // expected dd-mm-YYYY
                                                                if (existingVal && existingVal.trim() !== "") {
                                                                    var parsed = existingVal.replace(/(\d{2})-(\d{2})-(\d{4})/, "$3-$2-$1");
                                                                    var existingDate = new Date(parsed);
                                                                    existingDate.setHours(0, 0, 0, 0);

                                                                    var allowed = true;
                                                                    if (existingDate > journalDate) allowed = false;
                                                                    if (minDate && existingDate < minDate) allowed = false;
                                                                    var existingStr = $.datepicker.formatDate('dd-mm-yy', existingDate);
                                                                    if (blockedDates.includes(existingStr)) allowed = false;

                                                                    if (allowed) {
                                                                        $dp.datepicker('setDate', existingDate);
                                                                        $("#err-expenseDate<?php echo $i; ?>").text('');
                                                                    } else {
                                                                        // value invalid — clear or show message
                                                                        $dp.val('');
                                                                        $("#err-expenseDate<?php echo $i; ?>").text("Existing date not allowed by rules; please choose another date.");
                                                                    }
                                                                }
                                                            }



                                                        });
                                                    } else {
                                                        $("#expenseDate<?php echo $i; ?>").val('');
                                                        $("#expenseSubmit").attr("disabled", false);
                                                    }
                                                </script>
                                                <input type="text" id="expenseDate<?php echo $i; ?>" class="form-control expenseDate" name="expenseDate[]" value="<?php echo $exp_dt; ?>" autocomplete="off" onkeydown="return false;" style="position: relative;z-index: 0;">
                                                <small class="text-danger error-msg" id="err-expenseDate1"></small>

                                            </td>
                                            <td>
                                                <div class="attachment-section">
                                                    <?php
                                                    $images = $pdfs = $otherDocs = [];

                                                    foreach ($attachmentArry as $path) {
                                                        $path = trim($path);
                                                        if (!$path) continue;

                                                        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                                        if (in_array($ext, ['jpeg', 'jpg', 'png', 'gif'])) {
                                                            $images[] = $path;
                                                        } elseif ($ext === 'pdf') {
                                                            $pdfs[] = $path;
                                                        } elseif (in_array($ext, ['xls', 'xlsx', 'doc', 'docx'])) {
                                                            $otherDocs[] = $path;
                                                        }
                                                    } ?>
                                                    <!--<div class="imgDiv" id="imgDiv<?php // echo $i; 
                                                                                        ?>" style="display: flex; flex-wrap: nowarp; gap: 6px;max-width:328px;">-->
                                                    <div class="imgDiv" id="imgDiv<?php echo $i; ?>" style="display: flex;  flex-wrap: nowrap;  gap: 6px; max-width:628px; justify-content:flex-start; align-items:flex-start;">
                                                        <?php
                                                        /* ------------------ IMAGE PREVIEWS ------------------ */
                                                        foreach ($images as $imgIndex => $img) {
                                                            $uniqueId = 'img_' . $i . '_' . $imgIndex;
                                                            $inputId  = 'input_' . $uniqueId;

                                                            $resolved = resolveAttachmentPath($img, $created_on);

                                                            echo '<div id="' . $uniqueId . '" style="position:relative;width:90px;height:90px;border:1px solid #ccc;border-radius:5px;overflow:hidden;text-align:center;">';

                                                            if ($resolved) {
                                                                echo '<img src="' . $resolved . '" alt="Image" style="width:100%;height:76%;object-fit:cover;">';
                                                            } else {
                                                                echo '<div style="padding:20px;font-size:11px;color:red;">Not Found</div>';
                                                            }

                                                            echo '<button type="button" class="btn btn-smC btn-danger mt-1"  onclick="removeAttachment(\'' . $uniqueId . '\', \'' . $inputId . '\', \'' . addslashes($img) . '\',\'' . $i . '\')"> Remove </button>';

                                                            echo '</div>';
                                                        }
                                                        ?>
                                                    </div>

                                                    <div class="mt-1">
                                                        <?php
                                                        /* ------------------ PDF FILES ------------------ */
                                                        if ($pdfs) {
                                                            echo '<label><strong>PDFs:</strong></label><br>';
                                                            echo '<div class="pdfDiv" style="display:flex;flex-wrap:wrap;gap:10px; max-width:320px;">';
                                                            foreach ($pdfs as $pdfIndex => $pdf) {
                                                                $uniqueId  = 'pdf_' . $i . '_' . $pdfIndex;
                                                                $inputId   = 'input_' . $uniqueId;
                                                                $filename  = basename(trim($pdf));
                                                                $displayName = (strlen($filename) > 18) ? substr($filename, 0, 18) . '...' : $filename;

                                                                $resolved = resolveAttachmentPath($pdf, $created_on);

                                                                echo '<div id="' . $uniqueId . '" style="display:flex;align-items:center;gap:10px;margin-bottom:5px;">';

                                                                if ($resolved) {
                                                                    echo '<a href="' . $resolved . '" target="_blank" class="text-primary">' . $displayName . '</a>';
                                                                } else {
                                                                    echo '<span class="text-danger">' . $displayName . ' (Not Found)</span>';
                                                                }

                                                                echo '<button type="button" class="btn btn-smC btn-danger"  onclick="removeAttachment(\'' . $uniqueId . '\', \'' . $inputId . '\', \'' . addslashes($pdf) . '\',\'' . $i . '\')"> Remove </button>';
                                                                echo '</div>';
                                                            }
                                                            echo '</div>';
                                                        }

                                                        /* ------------------ OTHER DOCUMENTS ------------------ */
                                                        if ($otherDocs) {
                                                            echo '<label><strong>Other Documents:</strong></label><br>';

                                                            foreach ($otherDocs as $docIndex => $doc) {
                                                                $uniqueId  = 'doc_' . $i . '_' . $docIndex;
                                                                $inputId   = 'input_' . $uniqueId;
                                                                $filename  = basename(trim($doc));
                                                                $displayName = (strlen($filename) > 18) ? substr($filename, 0, 18) . '...' : $filename;

                                                                $resolved = resolveAttachmentPath($doc, $created_on);

                                                                echo '<div id="' . $uniqueId . '" style="display:flex;align-items:center;gap:10px;margin-bottom:5px;">';

                                                                if ($resolved) {
                                                                    echo '<a href="' . htmlspecialchars($resolved) . '" target="_blank" class="text-primary" title="' . htmlspecialchars($filename) . '">' . htmlspecialchars($displayName) . '</a>';
                                                                } else {
                                                                    echo '<span class="text-danger" title="' . htmlspecialchars($filename) . '">' . htmlspecialchars($displayName) . ' (Not Found)</span>';
                                                                }
                                                                echo '<button type="button" class="btn btn-smC btn-danger"  onclick="removeAttachment(\'' . $uniqueId . '\', \'' . $inputId . '\', \'' . addslashes($doc) . '\', \'' . $i . '\')"> Remove </button>';
                                                                echo '</div>';
                                                            }
                                                        }
                                                        ?>
                                                    </div>
                                                    <div style="position:relative;">
                                                        <input type="file" id="attachment<?php echo $i; ?>" class="form-control attachment" name="attachment[<?php echo $i; ?>][]" accept=".pdf,.jpeg,.jpg,.png,.jpj,.image" capture="environment" multiple>
                                                        <span class="badge" id="fileCount<?php echo $i; ?>" style="position:absolute;top:8px;right:10px;display:none;background:#5cb85c;"> </span>
                                                    </div>
                                                    <input type="hidden" id="exeistAttacment<?php echo $i; ?>" class="form-control exeistAttacment" name="exeistAttacment[]" value="<?php echo implode(',', $attachmentArry); ?>">
                                                    <input type="hidden" id="removed_files_<?php echo $i; ?>" name="removed_files[]" value="">
                                                    <small class="text-danger error-msg" id="err-attachment1"></small>
                                                    <input type="hidden" name="apiAttachVerifi[<?php echo $i; ?>]" id="apiAttachVerifi<?php echo $i; ?>" value="0">
                                                    <input type="hidden" name="apiAttachVerifiMsg[<?php echo $i; ?>]" id="apiAttachVerifiMsg<?php echo $i; ?>" value="Not Found">
                                                    <small class="text-danger error-msg" id="err-exeistAttacment<?php echo $i; ?>"></small>
                                                    <small class="text-danger error-msg" id="err-apiAttachVerifi<?php echo $i; ?>"></small>
                                                </div>
                                            </td>
                                            <td>
                                                <textarea type="text" id="expenseRemark<?php echo $i; ?>" class="form-control expenseRemark" name="expenseRemark[]"><?php echo $remark; ?></textarea>
                                                <small class="text-danger error-msg" id="err-expenseRemark1"></small>
                                            </td>
                                            <td>
                                                <select id="patty_pay_id<?php echo $i; ?>" class="form-control select2" name="patty_pay_id[]">
                                                    <option value="">Select Petty Cash Request</option>
                                                    <?php
                                                    $getReq = mysqli_query($con, "SELECT id, unique_id FROM fin_patty_cash_request ORDER BY id DESC");
                                                    while ($req = mysqli_fetch_object($getReq)) {
                                                        $selected = ($patty_request_no == $req->unique_id) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $req->unique_id; ?>" <?php echo $selected; ?>>
                                                            <?php echo $req->unique_id; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <small class="text-danger error-msg" id="err-patty_pay_id<?php echo $i; ?>"></small>
                                            </td>
                                            <td>
                                                <input type="text" id="amount<?php echo $i; ?>" class="form-control amount" name="amount[]" value="<?php echo $amount;  ?>">
                                                <small class="text-danger error-msg" id="err-amount1"></small>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-tumblr btn-sm GetDetails" style="cursor: not-help" data-toggle="modal" data-target="#exampleModalCenter">Get Details</button>
                                                <!--<button type="button" class="btn btn-circle btn-sm  mt-1" onclick="removeAttachmentTotrow('<?php echo $uniqueId; ?>', '<?php echo $inputId; ?>', '<?php echo addslashes($img); ?>', '<?php echo $i; ?>' )"><i class="fa-solid fa-trash-can fa-xl" style="color: #7a0000;"></i></button>-->
                                                <button type="button" class="btn btn-circle btn-sm removeRow mt-1"><i class="fa-solid fa-trash-can fa-xl" style="color: #7a0000;"></i></button>
                                            </td>
                                        </tr>
                                    <?php $i++;
                                    } ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="6"> Grand Total Expense Amount</th>
                                        <th colspan="3">
                                            <input type="text" id="expenseTotalAmount" name="expenseTotalAmount" class="form-control expenseTotalAmount" value="<?php echo $db->formatIndianCurrencySP($totalAmount, ''); ?>" readonly>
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
                            <div style="flex: 1 1 9%; display: flex; align-items: flex-end; justify-content: flex-end;">
                                <button type="submit" id="expenseSubmit" name="UpdateEntry" class="btn btn-danger" style="width: 100%;">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!-- Jorunal Expense approval history taril  -->
        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail
                    </h5>
                </div>
                <div class="panel-body" style="padding: 5px;">
                    <div class="table-responsive fixed-table-container ">
                        <?php if ($is_new == 1) { ?>
                            <table class="table table-bordered table-fixed thead" id="example235" style="margin-bottom: 0px;">
                                <thead>
                                    <tr>
                                        <th class="bg-dark">Sl.NO</th>
                                        <th class="bg-dark">Stage Remark</th>
                                        <th class="bg-dark">Action By</th>
                                        <th class="bg-dark">Message/Instructions</th>
                                        <th class="bg-dark">Date</th>
                                        <th class="bg-dark">Time</th>
                                        <th class="bg-dark">IP Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $result = mysqli_query($con, "SELECT * FROM `exp_journal_approval_new` WHERE `jrnl_id`='$jrnlExpentryId'");
                                    $st = 1;
                                    while ($fetch = mysqli_fetch_object($result)) { ?>
                                        <tr>
                                            <td><?php echo $st; ?></td>
                                            <td><?php echo $fetch->action; ?></td>
                                            <td><?php echo $db->shownamefromidAlt("fullname", "mstr_emp", "id='$fetch->aprvl_id'"); ?> </td>
                                            <td><?php echo $fetch->aprvl_msg; ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($fetch->created_on)); ?></td>
                                            <td><?php echo date('h:i:s ', strtotime($fetch->created_on)); ?></td>
                                            <td><?php echo $fetch->aprvl_ip; ?></td>
                                        </tr>
                                    <?php $st++;
                                    } ?>

                                </tbody>
                            </table>
                        <?php } else { ?>
                            <?php
                            function renderRow($statusCode, $stage, $reason, $date, $empId, $db)
                            {
                                $statusMap = ['1' => 'Approved', '2' => 'Cancelled', '3' => 'Rechecked'];
                                if (is_null($statusMap[$statusCode])) $status = 'Unknown';
                                else $status = ($statusMap[$statusCode]);
                                $empName = $db->shownamefromidAlt("fullname", "mstr_emp", "id='$empId'");

                                $status   = !empty($status)   ? $status   : 'Not Available';
                                $stage    = !empty($stage)    ? $stage    : 'Not Available';
                                $reason   = !empty($reason)   ? $reason   : 'Not Available';
                                $empName  = !empty($empName)  ? $empName  : 'Not Available';

                                if (!empty($date) && $date != '0000-00-00' && $date != '0000-00-00 00:00:00') {
                                    $date = date('d-m-Y h:i:s', strtotime($date));
                                } else {
                                    $date = 'Not Available';
                                }

                                echo "<tr>
                                    <td>$status</td>
                                    <td>$stage</td>
                                    <td>$reason</td>
                                    <td>$date</td>
                                    <td>$empName</td>
                                    </tr>";
                            }
                            ?>
                            <table class="table table-bordered table-fixed thead" id="example235" style="margin-bottom: 0px;">
                                <tr>
                                    <th width="10%" style="background:#85929E;color:white;">Status :</th>
                                    <th width="25%" style="background:#85929E;color:white;">Approval Stage Status :</th>
                                    <th width="25%" style="background:#85929E;color:white;">Message :</th>
                                    <th width="15%" style="background:#85929E;color:white;">Date :</th>
                                    <th width="25%" style="background:#85929E;color:white;">Status By:</th>
                                </tr>

                                <!-- Raised Entry -->
                                <tr>
                                    <td>Raised</td>
                                    <td> Raised by <?php echo !empty($CreatorName) ? htmlspecialchars($CreatorName) : 'Not Available'; ?> </td>
                                    <td> <?php echo !empty($msg) ? htmlspecialchars($msg) : 'Not Available'; ?> </td>
                                    <td> <?php echo (!empty($created_on) && $created_on != '0000-00-00 00:00:00') ? date('d-m-Y h:i:s', strtotime($created_on)) : 'Not Available'; ?> </td>
                                    <td> <?php echo !empty($CreatorName) ? htmlspecialchars($CreatorName) : 'Not Available'; ?></td>

                                </tr>

                                <?php
                                $approvalStages = [
                                    'pro_co' => 'Project Coordinator',
                                    'depthd' => 'Department Head',
                                    'comm_emp' => 'Commercial Employee',
                                    'comm_hd' => 'Commercial Head',
                                    'fin_emp' => 'Finance Employee',
                                    'fin_hd' => 'Finance Head',
                                    'final_apv' => 'Final Approver',
                                ];

                                $rejResults = mysqli_query($con, "SELECT * FROM exp_journal_approval_rej WHERE journal_id='$jrnlExpentryId'");
                                while ($row = mysqli_fetch_object($rejResults)) {
                                    foreach ($approvalStages as $key => $label) {
                                        $id = "{$key}_id";
                                        $status = "{$key}_status";
                                        $reason = "{$key}_apprv_rsn";
                                        $date = "{$key}_appv_dt";
                                        $approverid = '';
                                        if ($key == 'pro_co') {
                                            $approverid = $row->pro_co_id;
                                        } else if ($key == 'depthd') {
                                            $approverid = $row->depthd_id;
                                        } else if ($key == 'comm_emp') {
                                            $approverid = $row->comm_emp_id;
                                        } else if ($key == 'comm_hd') {
                                            $approverid = $row->comm_hd_id;
                                        } else if ($key == 'fin_emp') {
                                            $approverid = $row->fin_emp_id;
                                        } else if ($key == 'fin_hd') {
                                            $approverid = $row->fin_hd_id;
                                        } else if ($key == 'final_apv') {
                                            // $approverid = $row->final_apv_id;
                                        }

                                        if (!empty($row->$id)) {
                                            renderRow($row->$status, $label, $row->$reason, $row->$date, $approverid, $db);
                                        }
                                    }
                                }

                                // Final approval stage
                                $final = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId'");
                                if ($final && mysqli_num_rows($final)) {
                                    $rowF = mysqli_fetch_object($final);
                                    foreach ($approvalStages as $key => $label) {
                                        $id = "{$key}_id";
                                        $status = "{$key}_status";
                                        $reason = "{$key}_apprv_rsn";
                                        $date = "{$key}_appv_dt";

                                        if ($key == 'pro_co') {
                                            $approverid = $rowF->pro_co_id;
                                        } else if ($key == 'depthd') {
                                            $approverid = $rowF->depthd_id;
                                        } else if ($key == 'comm_emp') {
                                            $approverid = $rowF->comm_emp_id;
                                        } else if ($key == 'comm_hd') {
                                            $approverid = $rowF->comm_hd_id;
                                        } else if ($key == 'fin_emp') {
                                            $approverid = $rowF->fin_emp_id;
                                        } else if ($key == 'fin_hd') {
                                            $approverid = $rowF->fin_hd_id;
                                        } else if ($key == 'final_apv') {
                                            $approverid = $rowF->final_apv_id;
                                        }

                                        if (!empty($rowF->$id)) {
                                            renderRow($rowF->$status, $label, $rowF->$reason, $rowF->$date, $approverid, $db);
                                        }
                                    }
                                } else {
                                    echo '<tr><td colspan="5" class="text-center">No Records Found...</td></tr>';
                                }
                                ?>
                            </table>

                            <?php
                            $result = mysqli_query($con, "SELECT * FROM `exp_journal_approval_new` WHERE `jrnl_id`='$jrnlExpentryId'");
                            if ($result) {
                                $rowCount = mysqli_num_rows($result);
                                if ($rowCount > 0) { ?>

                                    <table class="table table-bordered table-fixed thead" id="example235" style="margin-bottom: 0px;">
                                        <thead>
                                            <tr>
                                                <th class="bg-dark">Sl.NO</th>
                                                <th class="bg-dark">Stage Remark</th>
                                                <th class="bg-dark">Action By</th>
                                                <th class="bg-dark">Message/Instructions</th>
                                                <th class="bg-dark">Date</th>
                                                <th class="bg-dark">Time</th>
                                                <th class="bg-dark">IP Address</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result = mysqli_query($con, "SELECT * FROM `exp_journal_approval_new` WHERE `jrnl_id`='$jrnlExpentryId'");
                                            $st = 1;
                                            while ($fetch = mysqli_fetch_object($result)) { ?>
                                                <tr>
                                                    <td><?php echo $st; ?></td>
                                                    <td><?php echo $fetch->action; ?></td>
                                                    <td><?php echo $db->shownamefromidAlt("fullname", "mstr_emp", "id='$fetch->aprvl_id'"); ?> </td>
                                                    <td> <?php echo !empty($fetch->aprvl_msg) ? htmlspecialchars($fetch->aprvl_msg) : 'Not Available'; ?> </td>
                                                    <td> <?php echo !empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00' ? date('d-m-Y', strtotime($fetch->created_on)) : 'Not Available'; ?> </td>
                                                    <td> <?php echo !empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00' ? date('h:i:s ', strtotime($fetch->created_on)) : 'Not Available'; ?> </td>
                                                    <td> <?php echo !empty($fetch->aprvl_ip) ? $fetch->aprvl_ip : 'Not Available'; ?> </td>

                                                </tr>
                                            <?php $st++;
                                            } ?>

                                        </tbody>
                                    </table>
                            <?php  }
                            } ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Jorunal Expense histtory trail code -->

        <div id="Loader"></div>
    </section>

    <!-- Modal -->
    <div class="modal fade" id="exampleModalCenter" tabindex="-<?php echo $i; ?> role=" dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">My Journal Expense Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modal-body_f">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Attachment modal -->
    <div class="modal fade" id="verifyModal" tabindex="-1" role="dialog">
        <div class="modal-dialog premium-modal" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="Modal_title">Attachment Verification</h4>
                </div>
                <div class="modal-body">
                    <div class="progress" style="height: 10px; margin-bottom: 20px;">
                        <div id="verifyProgressBar" class="progress-bar progress-bar-striped active" role="progressbar" style="width: 0%;"></div>
                    </div>

                    <div id="verifyList"></div>
                    <div id="finalStatus" style="display:none;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" id="RemoveInvalidBtn" style="display:none;">Remove Invalid</button>
                    <button type="button" class="btn btn-primary" id="SubmitAllBtn" style="display:none;">Submit All</button>
                    <button type="button" class="btn btn-default" id="CloseModal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- End of modal -->
</div>
<?php require_once('../../new_footer.php'); ?>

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
            var $attachment = $row.find('.attachment');
            var $badge = $row.find('.badge');

            if (headId !== '') {
                $attachment.val('')
                $badge.html('')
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
                $attachment.val('')
                $badge.html('')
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
            var journlEntDt = "<?php echo $created_on; ?>";
            var journlId = "<?php echo $jrnlExpentryId; ?>";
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
                        journlId: journlId,
                        action: 'BlockDateSelection'
                    },
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        $("#Loader").html('');

                        var journlEntDt = "<?php echo $created_on; ?>";
                        journlEntDt = journlEntDt.replace(/(\d{2})-(\d{2})-(\d{4})/, "$3-$2-$1");
                        var journalDate = new Date(journlEntDt); // JS date object

                        var specialMersion = new Date("2026-04-01");
                        var sessionId = '<?php echo $_SESSION['ERP_SESS_ID'] ?>';

                        let minDate;
                        if (journalDate <= specialMersion) {
                            minDate = null;
                        } else if(specialMersionPerson == sessionId) {
                            block_dates = null;
                        } else {
                            let d = new Date(journalDate);
                            d.setDate(d.getDate() - 30);
                            minDate = d;
                        }

                        try {
                            const blockedDates = response;
                            $expenseDate.val('');
                            $expenseDate.datepicker('destroy'); // remove previous datepicker safely
                            $expenseDate.datepicker({
                                dateFormat: 'dd-mm-yy',
                                maxDate: journalDate,
                                minDate: minDate,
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
                        timer: 100000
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
                        $("#modal-body_f").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        $("#Loader").html('');
                        $("#modal-body_f").html(response)
                    },
                })
            } else {
                $("#modal-body_f").html('Please Select all the Required Filed First...')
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

<!-- Table Row Append Script -->
<script>
    $(document).ready(function() {
        let rowCount = $('#example23 tbody tr').length;

        // Append new row
        $('#appendButton').on('click', function() {
            rowCount++;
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
                    <div style="position:relative;">
                        <input type="file" id="attachmentNEW${rowCount}" class="form-control attachmentNEW attachment" name="attachment[${rowCount}][]" accept=".pdf,.jpeg,.jpg,.png,.jpj,.image" capture="environment" multiple>
                        <span class="badge"	id="fileCount${rowCount}" style="position:absolute;top:8px;right:10px;display:none;background:#5cb85c;"> </span>
                    </div>
                    <small class="text-danger error-msg" id="err-attachmentNEW${rowCount}"></small>
                    <input type="hidden" name="apiAttachVerifi[${rowCount}]" id="apiAttachVerifi${rowCount}" value="0">
                    <input type="hidden" name="apiAttachVerifiMsg[${rowCount}]" id="apiAttachVerifiMsg${rowCount}" value="Not Found">
                    <small class="text-danger error-msg" id="err-apiAttachVerifi${rowCount}"></small>
                </td>
                <td>
                    <textarea id="expenseRemark${rowCount}" class="form-control expenseRemark" name="expenseRemark[]"></textarea>
                    <small class="text-danger error-msg" id="err-expenseRemark${rowCount}"></small>
                </td>
                <td>
                    <select id="patty_pay_id${rowCount}" class="form-control select2" name="patty_pay_id[]">
                        <option value="">Select Petty Cash Request</option>
                        <?php
                        $getReq = mysqli_query($con, "SELECT id, unique_id FROM fin_patty_cash_request WHERE patty_pay_appr_status = '1' ORDER BY id DESC");
                        while ($row = mysqli_fetch_object($getReq)) {
                        ?>
                            <option value="<?php echo $row->unique_id; ?>">
                                <?php echo $row->unique_id; ?>
                            </option>
                        <?php } ?>
                    </select>
                    <small class="text-danger error-msg" id="err-patty_pay_id${rowCount}"></small>
                </td>
                <td>
                    <input type="text" id="amount${rowCount}" class="form-control amount" name="amount[]">
                    <small class="text-danger error-msg" id="err-amount${rowCount}"></small>
                </td>
                <td>
                    <button type="button" class="btn btn-default btn-sm removeRow mb-1"><i class="fa-solid fa-xmark" style="color: #f05151;"></i></button>
                    <button type="button" class="btn btn-tumblr btn-sm GetDetails" style="cursor: not-help" data-toggle="modal" data-target="#exampleModalCenter">Get Details</button>
                </td>
            </tr>`;
            let $newRow = $(newRow); // jQuery wrap
            $('#example23 tbody').append($newRow);

            // Re-initialize Select2 for new row
            $('.select2').select2();

        });

        // Remove specific row
        $('#example23').on('click', '.removeRow', function() {
            $(this).closest('tr').remove();
            updateTotal(); // optional: update total if needed
        });
    });
</script>

<!-- histry back Script -->
<script>
    function navigateBack(event) {
        if (event) event.preventDefault();
        var previousPageURLs = sessionStorage.getItem('previousPageURLJrnlPay');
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
                $redirectUrl = '../../index.php';
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";

            ?>
        }
    }


    $(document).ready(function() {
        $('#backButton').on('click', navigateBack);
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });
        ezoom.onInit($('.imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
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
                }, 100000);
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
                // {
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
                    }, 100000);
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
                return;
            }


            // If all validations pass, proceed to submit
            if (isValid && !formSubmitted) {
                formSubmitted = true;
                $('#expenseSubmit').prop('disabled', true);
                const formData = new FormData(this);
                formData.append('formType', 'UpdateJournlExpEntry');
                formData.append('UpdateJournalEntryId', "<?php echo $jrnlExpentryId; ?>");
                formData.append('refNo', "<?php echo $ref_no; ?>");
                formData.append('jrnlExpentryEntDate', "<?php echo $created_on; ?>");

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
                    dataType: 'json', // ✅ Let jQuery parse JSON automatically
                    beforeSend: function() {
                        $("#Loader").html(`<div id="preloader-background"> <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div> <svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px" xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>`);
                    },
                    success: function(response) {
                        setTimeout(() => {
                            $("#Loader").html('');
                        }, 1500);

                        const msg = response.message;

                        if (response.success === true) { // ✅ server returns "success: true"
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
                                title: response.error || "Something went wrong",
                                showConfirmButton: true,
                                timer: 5000
                            });

                            console.log("Server Error Message:", response.errLog);
                        }
                    },
                    error: function(xhr) {
                        console.error("Submission failed:", xhr.responseText);
                        Swal.fire({
                            position: "top",
                            icon: "error",
                            title: `Error submitting form. Please try again ! -  ${xhr.responseText}`,
                            showConfirmButton: true
                        }).then(() => navigateBack());
                    }
                });

            } else {
                // Swal.fire({
                //     position: "center",
                //     icon: "error",
                //     title: "All required (star-marked) fields are mandatory. Please check — some fields are still incomplete.",
                //     showConfirmButton: true
                // });
            }
        });
    });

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
                id: `expenseRemark${rowIndex}`,
                name: 'Remark'
            },
            {
                id: `amount${rowIndex}`,
                name: 'Amount'
            },
            {
                id: `apiAttachVerifi${rowIndex}`,
                name: 'Attachment_'
            },
            {
                id: `exeistAttacment${rowIndex}`,
                name: 'At least one Attachment '
            }
        ];

        // Attachments handled separately
        const $attachmentOld = $(`#attachment${rowIndex}`);
        const $attachmentNew = $(`#attachmentNEW${rowIndex}`);

        // Function to apply error styles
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
                    $input.next('.select2-container').find('.select2-selection').removeClass('is-invalid');
                } else {
                    $input.css({
                        'background-color': '',
                        'border-color': ''
                    });
                }
            }, 100000);
        }

        // ✅ Validate attachment logic
        (function validateAttachment() {
            let errorMessage = '';
            let $input = null;
            let $error = null;

            // Case 1: New row → must have a file
            if ($attachmentNew.length) {
                $input = $attachmentNew;
                $error = $(`#err-attachmentNEW${rowIndex}`);
                const files = $attachmentNew[0].files;

                if (!files || files.length === 0) {
                    errorMessage = `Attachment is required`;
                } else {
                    errorMessage = validateFiles(files);
                }
            }

            // Case 2: Existing row → optional, only validate if chosen
            else if ($attachmentOld.length) {
                $input = $attachmentOld;
                $error = $(`#err-attachment${rowIndex}`);
                const files = $attachmentOld[0].files;

                if (files && files.length > 0) {
                    errorMessage = validateFiles(files);
                }
            }

            if (errorMessage) {
                isValid = false;
                applyErrorStyles($input, $error, errorMessage, $input.hasClass('select2'));

                Swal.fire({
                    icon: 'error',
                    title: errorMessage,
                    showConfirmButton: true
                });
            }
        })();

        rowFields.forEach(field => {
            const $input = $('#' + field.id);
            const $error = $('#err-' + field.id);
            const isSelect2 = $input.hasClass('select2');
            let errorMessage = '';

            const val = $input.val()?.trim();

            if (!val && field.id != `exeistAttacment${rowIndex}` && field.id != `apiAttachVerifi${rowIndex}`) {
                errorMessage = `${field.name} is required`;
            } else if (field.id.includes('amount') && (isNaN(val) || parseFloat(val) < 0)) {
                errorMessage = `${field.name} must be a valid number`;
            } else if (field.id.includes('exeistAttacment')) {
                if (!val && $attachmentOld.val() == '') {
                    errorMessage = `${field.name} is required`;
                } else {
                    var removeFile = $("#removed_files_" + rowIndex).val();
                    if (removeFile == val && $attachmentOld.val() == '') {
                        errorMessage = `${field.name} is required`;
                    }
                }
            } else if (field.id.includes('apiAttachVerifi') && (val == '')) {
                errorMessage = `${field.name} Verification Process failed Please contacct to Support Team`;
            }

            if (errorMessage) {
                isValid = false;
                applyErrorStyles($input, $error, errorMessage, isSelect2);
            }
        });

        if (isValid) {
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
                            return `${parts[0].padStart(4,'0')}-${parts[1].padStart(2,'0')}-${parts[2].padStart(2,'0')}`;
                        } else {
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

            $('.expense-row').each(function() {
                if (duplicateFound) return;

                const $row = $(this);

                const $otherDateInput = $row.find('[id^="expenseDate"]');
                const $otherHeadInput = $row.find('[id^="expenseHead"]:not([id^="expenseHeadSub"])'); // avoid matching sub id
                const $otherSubInput = $row.find('[id^="expenseHeadSub"]');

                if ($otherDateInput.length === 0 || $otherHeadInput.length === 0 || $otherSubInput.length === 0) {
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
                $(`#expenseDate${rowIndex}, #expenseHead${rowIndex}, #expenseHeadSub${rowIndex}`)
                    .css({
                        backgroundColor: '#ffe8e8',
                        borderColor: '#dc3545'
                    });
                if (duplicateIndex !== null) {
                    $(`#expenseDate${duplicateIndex}, #expenseHead${duplicateIndex}, #expenseHeadSub${duplicateIndex}`)
                        .css({
                            backgroundColor: '#ffe8e8',
                            borderColor: '#dc3545'
                        });
                }

                setTimeout(() => {
                    $(`#expenseDate${rowIndex}, #expenseHead${rowIndex}, #expenseHeadSub${rowIndex}`).css({
                        backgroundColor: '',
                        borderColor: ''
                    });

                    $(`#expenseDate${duplicateIndex}, #expenseHead${duplicateIndex}, #expenseHeadSub${duplicateIndex}`).css({
                        backgroundColor: '',
                        borderColor: ''
                    });
                }, 100000);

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

        function validateFiles(files) {
            const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'jpj'];
            const maxFileSize = 10 * 1024 * 1024; // 10MB
            const maxTotalSize = 50 * 1024 * 1024; // 50MB
            let totalSize = 0;

            var count = 0;
            for (const file of files) {
                count++;
                const ext = file.name.split('.').pop().toLowerCase();
                const size = file.size;

                if (!allowedExtensions.includes(ext)) {
                    return `Invalid file type: .${ext}`;
                }
                if (size > maxFileSize) {
                    return `File size is too big. It must be 10MB or less. (File Name: ${file.name} - Current Size: ${size} MB).`;
                }
                totalSize += size;
                if (totalSize > maxTotalSize) {
                    return `The total size of your ${count} files is too big. It must be 50 MB or less. (Your current size: ${totalSize})`;
                }
            }
            return '';
        }
    }
</script>

<!-- Attachmetn AI verificaiton script -->
<script>
    $(document).on("change", ".attachment", function() {
        let input = this;
        let files = Array.from(input.files);
        let rowIndex = input.id.match(/\d+/)[0];
        let hiddenField = $("#apiAttachVerifi" + rowIndex);
        let messageField = $("#apiAttachVerifiMsg" + rowIndex);
        let HeadId = $("#expenseHead" + rowIndex).val();
        let badge = $("#fileCount" + rowIndex);

        if (!files.length) {
            hiddenField.val(0);
            messageField.val("");
            badge.hide();
            return;
        }

        var ApiLink, apiKey;
        var needsVerification = false;

        // --- API Configuration ---
        if (HeadId === '34') {
            ApiLink = "https://sieplindia.co.in/automobile_test1/Automobile/extract.php";
            apiKey = "automobile_api369";
            $("#Modal_title").html('Automobile Expense');
            needsVerification = true;
        } else if (HeadId === '72') {
            ApiLink = "https://sieplindia.co.in/test1/extract.php";
            apiKey = "fuel_sec_8f9a2b3c4d5e6f7a8b9c0d1e2f3a4b5c";
            $("#Modal_title").html('Fuel Expense');
            needsVerification = true;
        } else if (HeadId === '29') {
            ApiLink = "https://sieplindia.co.in/test_api/stationary_val_log/extract.php";
            apiKey = "x9k7p2z4m6q8t1y3u5w7r9n2c4d6f8sbv";
            $("#Modal_title").html('Stationary Expense');
            needsVerification = true;
        } else if (HeadId === '41') {
            ApiLink = "https://sieplindia.co.in/test_api/transportation_val_log/extract.php";
            apiKey = "tbv_x9k7p2z4m6q8t1y3u5w7r9n2c4";
            $("#Modal_title").html('Transportation Expense');
            needsVerification = true;
        } else if (HeadId === '49' || HeadId === '56') {
            ApiLink = "https://sieplindia.co.in/test_api/materialpur_val_log/extract.php";
            apiKey = "abwerc2suryannastcucbrgroupkijzzz";
            $("#Modal_title").html('Material Expense');
            needsVerification = true;
        } else if (HeadId === '33') {
            ApiLink = "https://sieplindia.co.in/test_api/hotel_bill_log/extract.php";
            apiKey = "s8K9hmX4vYtQpoH1jL6fR2utWz8aBeqN3dPlf";
            $("#Modal_title").html('Lodging Expense');
            needsVerification = true;
        }

        if (!needsVerification) {
            hiddenField.val("3");
            messageField.val("Not Implemented");
            badge.text(files.length + " Files").show();
            return;
        }

        // --- UI Reset ---
        $("#verifyList").html("");
        $("#finalStatus").hide().html("");
        $("#RemoveInvalidBtn, #SubmitAllBtn").hide();
        $("#verifyProgressBar").css("width", "0%").removeClass("progress-bar-success progress-bar-danger");
        $("#verifyModal").modal({
            backdrop: 'static',
            keyboard: false
        });
        $("#CloseModal").prop("disabled", true).html('<i class="glyphicon glyphicon-refresh glyphicon-spin"></i> Verifying...');

        let totalFiles = files.length;
        let completed = 0;
        let individualStatuses = [];
        let individualMessages = [];

        files.forEach((file, index) => {
            $("#verifyList").append(`
            <div class="verify-row" id="file_row_${index}">
                <span class="file-name">${file.name}</span>
                <span class="status-label status-loading" id="status_${index}">
                    <i class="glyphicon glyphicon-refresh glyphicon-spin"></i> Waiting
                </span>
            </div>
        `);
        });

        function verifyFile(index) {
            if (index >= totalFiles) {
                finalizeUI();
                return;
            }

            let formData = new FormData();
            formData.append('image', files[index]);

            fetch(ApiLink, {
                    method: "POST",
                    headers: {
                        "x-api-key": apiKey
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    let isSuccess = false;
                    let msg = "";

                    if (HeadId === '29') { // Stationary
                        isSuccess = (data.status === "success" && data.valid == 1);
                        msg = isSuccess ? "Verified Stationary" : (data.extracted?.summary || data.message || "Invalid Item");
                    } else if (HeadId === '41') { // Transportation
                        isSuccess = (data.status === "Sucess" && data.result == 1);
                        msg = isSuccess ? "Verified Transport" : (data.justification || "Invalid Transport Bill");
                    } else if (HeadId === '49' || HeadId === '56') { // Materials
                        isSuccess = (data.status === "sucess" && data.valid == 1);
                        msg = isSuccess ? "Verified Materials" : (data.message || "Invalid Materials Bill");
                    } else if (HeadId === '33') { // Lodging
                        isSuccess = (data.status === "success" && data.result == 1);
                        msg = isSuccess ? "Verified Lodging" : (data.reason || "Invalid Lodging Bill");
                    } else { // Default/Legacy APIs (Automobile/Fuel)
                        isSuccess = (data.status === "success" && data.result == 1);
                        msg = data.reason || (data.reasons && data.reasons.join(", ")) || (isSuccess ? "Verified" : "Invalid Attachment");
                    }

                    // Update Arrays and UI
                    individualStatuses[index] = isSuccess ? 1 : 0;
                    individualMessages[index] = msg.replace(/[|]/g, '-');

                    if (isSuccess) {
                        $(`#file_row_${index}`).addClass("success");
                        $(`#status_${index}`).removeClass("status-loading").addClass("status-success").html("✅ Verified");
                    } else {
                        $(`#file_row_${index}`).addClass("error");
                        $(`#status_${index}`).removeClass("status-loading").addClass("status-error").html("❌ " + individualMessages[index]);
                    }
                })
                .catch(() => {
                    individualStatuses[index] = 0;
                    individualMessages[index] = "Connection Error";
                    $(`#file_row_${index}`).addClass("error");
                    $(`#status_${index}`).html("⚠️ Error");
                })
                .finally(() => {
                    completed++;
                    $("#verifyProgressBar").css("width", Math.round((completed / totalFiles) * 100) + "%");
                    verifyFile(index + 1);
                });
        }

        function finalizeUI() {
            hiddenField.val(individualStatuses.join(','));
            messageField.val(individualMessages.join('|'));
            $("#finalStatus").fadeIn();
            $("#CloseModal").prop("disabled", false).hide();

            if (individualStatuses.every(s => s === 1)) {
                $("#verifyProgressBar").addClass("progress-bar-success");
                $("#finalStatus").html("✔ All attachments verified.");
            } else {
                $("#verifyProgressBar").addClass("progress-bar-danger");
                $("#finalStatus").html("✖ Verification Completed. Check results.");
            }
            $("#SubmitAllBtn, #RemoveInvalidBtn").show();
        }

        // Button Handlers
        $("#RemoveInvalidBtn").off("click").on("click", function() {
            let dt = new DataTransfer();
            let newStatuses = [];
            let newMessages = [];
            individualStatuses.forEach((s, i) => {
                if (s === 1) {
                    dt.items.add(files[i]);
                    newStatuses.push(1);
                    newMessages.push(individualMessages[i]);
                }
            });
            input.files = dt.files;
            hiddenField.val(newStatuses.join(','));
            messageField.val(newMessages.join('|'));
            badge.text(input.files.length + " Files").show();
            $("#verifyModal").modal("hide");
        });

        $("#SubmitAllBtn").off("click").on("click", function() {
            badge.text(input.files.length + " Files").show();
            $("#verifyModal").modal("hide");
        });

        verifyFile(0);
    });
</script>

<!-- Sreedhra Dynamic Reset Script -->
<script>
    $(document).ready(function() {
        const fieldOrderUsedForOnchange = [ // Organisation, Bms name reset is removed as this is an individual filed
            'prjNm', 'spjNm', //'bmsnm', //'org' ,
        ];
        const fieldOrder = [ // Organisation reset is removed as this is an individual filed
            'prjNm', 'spjNm', //'bmsnm', //'org',
            'expenseHead', 'expenseHeadSub', 'expenseDate',
            'attachment', 'attachmentNEW', 'exeistAttacment', 'expenseRemark', 'amount'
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

            $(".imgDiv").html('');
        }

        // Delegate handler for all defined field classes
        fieldOrderUsedForOnchange.forEach(cls => {
            $(document).on('change', `.${cls}`, function() {
                resetFollowingFields(this);
            });
        });
    });
</script>

<!-- Remove attachment button script -->
<script>
    function removeAttachment(divId, inputId, fileName, rowId) {
        // Remove the visual element
        const div = document.getElementById(divId);
        if (div) div.remove();

        // Clear the corresponding hidden input
        const input = document.getElementById(inputId);
        if (input) input.value = '';

        // Update only that row's removed file tracker
        const removedField = document.getElementById('removed_files_' + rowId);
        if (removedField) {
            removedField.value += (removedField.value ? ',' : '') + fileName;
        }
    }

    function removeAttachmentTotrow(divId, inputId, fileName, rowId) {

        const div = document.getElementById(divId);
        if (div) div.remove();

        const input = document.getElementById(inputId);
        if (input) input.value = '';

        const removedField = document.getElementById('#TotalDelet');
        if (removedField) {
            removedField.value += (removedField.value ? ',' : '') + fileName;
        }


        $(this).closest('tr').remove();
        updateTotal();
    }
</script>