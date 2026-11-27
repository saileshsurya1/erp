<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../finance/dbFun.php');
require_once('../../new_header.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$db = new Dbfun($con); ?>

<title>Journal Expense</title>
<style>
    .ui-datepicker .ui-state-disabled span {
        background: #f8d7da !important;
        color: #721c24 !important;
        border-radius: 3px;
    }

    /* Style the text input to look like a native date input */
    input.expenseDate {
        background: url('data:image/svg+xml;utf8,<svg fill="%23999" height="20" viewBox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11z"/></svg>') no-repeat right 10px center;
        background-color: white;
        background-size: 20px 20px;
        padding-right: 35px;
        cursor: pointer;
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

    table tfoot {
        position: sticky;
        bottom: 0;
        background: #fff;
        z-index: 1;
    }
</style>

<!-- tHIS BELOW STYLE FOR THE SMALL SCREEN AND SPEICAL FOR THE MOBILE BROWSING -->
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


    /*toll tip style*/
    .tooltipWrap {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }

    .tooltipText {
        visibility: hidden;
        width: 260px;
        background: #333;
        color: #fff;
        text-align: left;
        padding: 8px;
        border-radius: 6px;
        position: absolute;
        top: 120%;
        /* show BELOW instead of above */
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        transition: opacity .3s;
        font-size: 12px;
        z-index: 999999;
        line-height: 1.4;
        white-space: normal;
    }

    .tooltipWrap:hover .tooltipText {
        visibility: visible;
        opacity: 1;
    }
</style>

<link rel="stylesheet" href="custome_sty_Srp.css">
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
$created_on_formatted = !empty($created_on) ? date('d-m-Y h:i:s A', strtotime($created_on)) : '<p style="color:red">Not Available</p>';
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

// Function for show the Status of attachment
function getVerifyStatus($status, $reason)
{

    $reason = htmlspecialchars($reason);

    if ($status == 1) {
        return '<span class="tooltipWrap" style="color:green;font-weight:bold;"> (✔ Valid) <span class="tooltipText">' . $reason . '</span> </span>';
    }
    if ($status == 3) {
        return '<span class="tooltipWrap" style="color:#f0ad4e;font-weight:bold;">(⏳Not Verified)<span class="tooltipText">' . $reason . '</span> </span>';
    }
    return '<span class="tooltipWrap" style="color:red;font-weight:bold;"> (✖ Invalid) <span class="tooltipText">' . $reason . '</span> </span>';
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
<div id="page-wrapper" style='overflow:none'>
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center"> Journal Expense Entry Details
                    <span class="float-right list_icon mt-1">
                        <!--1= pdf download & 2= Excel-->
                        <a href="journalExpenseVwPDFdown.php?id=<?Php echo $jrnlExpentryId; ?>" id="downBtn" target="_blank"><i class="fa-solid fa-file-pdf fa-lg" style="color: #9d0202;"></i></a>
                        <a href="journalExpenseVwEXLdown.php?id=<?Php echo $jrnlExpentryId; ?>" id="downBtn" target="_blank"><i class="fa-solid fa-file-csv fa-lg" style="color: #1e0080;"></i></a>
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <!-- Payement REquest Details -->
        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Reqeust Details
                    </h5>
                </div>
                <div class="panel-body">
                    <div class="row" style="padding-bottom:3px">
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label for="Reference" class="text-danger">Reference No: <?php echo $ref_no; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label for="Created" class="text-danger">Created By : <?php echo $CreatorName; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="Created">Created Date : <?php echo $created_on_formatted; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="Createdby">Created by Employee Code : <?php echo $entered_by_empcode; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="expfor">Expense For : <?php echo $CreatedForName; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="expforemp">Expense For Employee Code : <?php echo $enteredfor_empcode; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="Employeetype">Employee Type : <?php echo $addemptype; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="prjCord">Project Coordinator : <?php echo $prj_co_name; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="dpthd">Department Head : <?php echo $dept_head_name; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="orgnm">Organisation Name : <?php echo $organisation; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="pname">Project Name : <?php echo $pname; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="spname">Sub Project Name : <?php echo $spname; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 ">
                                    <label for="bmsnm">Bill Milestone : <?php echo $sub_bmsNm; ?></label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label for="amnt" class="text-danger">Total Request Amount: <?php echo $db->formatIndianCurrencySP($total_amount, '1'); ?></label>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label for="descp"> Message : <?php echo $msg; ?></label>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;"> <!-- Expanditure Details By Approvers -->
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Present Expenditure Details (Modifications/Confirmations made by the Approvers)
                    </h5>
                </div>
                <div class="panel-body" style="padding: 5px;">
                    <div class="table-responsive fixed-table-container ">
                        <table class="table table-bordered table-fixed thead" id="example237" style="margin-bottom: 0px;">
                            <thead>
                                <tr>
                                    <th class="bg-dark">Sl. No</th>
                                    <th class="bg-dark">Expense Head </th>
                                    <th class="bg-dark">Head Sub Category </th>
                                    <th class="bg-dark">Expense Date </th>
                                    <th class="bg-dark">Attachment</th>
                                    <th class="bg-dark">Remark</th>
                                    <th class="bg-dark">Petty Cash Request No</th>
                                    <th class="bg-dark">Amount</th>
                                    <th class="bg-dark">Get Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                $totaAmount = 0;

                                $directPayDetilsQ1 = mysqli_query($con, "SELECT x.id as JournExpnditureId, x.amount, x.expense_reasons, x.attachment,x.patty_request_no, x.expense_reasons_subgroup,x.exp_dt,x.remark,x.patty_request_no, y.subtypenm,y.lnkwith,y.col_nm FROM `exp_journal_expenditure` x INNER JOIN fin_grouping_subtype y ON (x.expense_reasons=y.id) WHERE x.journal_id = '$jrnlExpentryId'");

                                while ($row8789 = mysqli_fetch_object($directPayDetilsQ1)) {
                                    $JournExpnditureId = $row8789->JournExpnditureId;
                                    $amount = $row8789->amount;
                                    $expense_reasons = $row8789->expense_reasons;
                                    $expense_reasons_subgroup = $row8789->expense_reasons_subgroup;
                                    $exp_dt = $row8789->exp_dt;

                                    $remark = !empty($row8789->remark) ? htmlspecialchars($row8789->remark) : 'Not Available';
                                    $patty_request_no = $row8789->patty_request_no;
                                    $subtypenm = $row8789->subtypenm;
                                    $lnkwith = $row8789->lnkwith;
                                    $col_nm = $row8789->col_nm;
                                    $attachment = $row8789->attachment;

                                    if ($lnkwith != '' && $lnkwith !='Indivisual') {
                                        $subgroupReasonNm = $db->shownamefromidAlt("$col_nm", "$lnkwith", "id='$expense_reasons_subgroup'");
                                    } else {
                                        $subgroupReasonNm = $col_nm;
                                    }
                                    $attachments = [];
                                    if (!empty($attachment)) {
                                        $attachments[] = [
                                            'path' => $attachment,
                                            'status' => 0,
                                            'reason' => 'Not Found',
                                        ];
                                    }
                                    $attachQuery = mysqli_query($con, "SELECT x.id,x.attachment,x.verifyStatus, x.verifyReason FROM `exp_journal_attachment` x WHERE x.journal_id='$jrnlExpentryId' AND x.expenditure_id='$JournExpnditureId'");

                                    while ($row34 = mysqli_fetch_object($attachQuery)) {

                                        $attachments[] = [
                                            'path' => $row34->attachment,
                                            'status' => $row34->verifyStatus,
                                            'reason' => $row34->verifyReason ?? 'Not Found',
                                        ];
                                    } ?>
                                    <tr>

                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center"><?php echo $subtypenm; ?></td>
                                        <td class="text-center">
                                            <?php echo !empty($subgroupReasonNm) ? $subgroupReasonNm : '<p style="color:red">Not Available</p>'; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php echo date('d-m-Y', strtotime($exp_dt)); ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="attachment-section">
                                                <?php
                                                if (empty($attachments)) {
                                                    echo '<p class="text-danger">Not Available..</p>';
                                                }

                                                $images = [];
                                                $pdfs = [];
                                                $otherDocs = [];

                                                foreach ($attachments as $att) {

                                                    $path = trim($att['path']);
                                                    $status = $att['status'];
                                                    $reason = $att['reason'];
                                                    if (!$path) continue;
                                                    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                                    $data = [
                                                        'path' => $path,
                                                        'status' => $status,
                                                        'reason' => $reason,
                                                    ];

                                                    if (in_array($ext, ['jpeg', 'jpg', 'png', 'gif'])) {
                                                        $images[] = $data;
                                                    } elseif ($ext == 'pdf') {
                                                        $pdfs[] = $data;
                                                    } else {
                                                        $otherDocs[] = $data;
                                                    }
                                                } ?>

                                                <div class="imgDiv" style="display:flex;flex-wrap:wrap;gap:6px;max-width:628px;overflow:visible;">
                                                    <?php
                                                    foreach ($images as $img) {
                                                        $resolved = resolveAttachmentPath($img['path'], $created_on);
                                                        $statusIcon = getVerifyStatus($img['status'], $img['reason']);

                                                        echo '<div style="width:150px;height:95px;border:1px solid #ccc;border-radius:5px;text-align:center;padding:3px;overflow:visible;position:relative;">';

                                                        if ($resolved) {
                                                            echo '<img src="' . $resolved . '" style="width:100%;height:76%;object-fit:cover;">';
                                                            echo '<a href="' . $resolved . '" download style="display:block;font-size:12px;color:blue;margin-top:2px;"> <i class="fa fa-download fa-lg"></i> ' . $statusIcon . ' </a>';
                                                        } else {
                                                            echo '<div style="padding:10px;color:red;font-size:12px;">Image Not Found</div>';
                                                        }
                                                        echo '</div>';
                                                    }  ?>

                                                </div>

                                                <div class="mt-1">

                                                    <?php
                                                    if ($pdfs) {

                                                        echo '<label><strong>PDF :</strong></label><br>';
                                                        echo '<div style="display:flex;flex-wrap:wrap;gap:6px; max-width:620px;">';
                                                        foreach ($pdfs as $pdf) {

                                                            $resolved = resolveAttachmentPath($pdf['path'], $created_on);
                                                            $statusIcon = getVerifyStatus($pdf['status'], $pdf['reason']);
                                                            echo '<div style="border:1px solid #ccc;border-radius:5px;padding:5px;text-align:center;width:150px;">';
                                                            if ($resolved) {
                                                                echo '<a href="' . $resolved . '" download style="font-size:12px;color:blue;"> Download PDF ' . $statusIcon . ' </a>';
                                                            } else {
                                                                echo '<div style="padding:10px;color:red;font-size:12px;">PDF Not Found</div>';
                                                            }
                                                            echo '</div>';
                                                        }
                                                        echo '</div>';
                                                    } ?>

                                                    <?php
                                                    if ($otherDocs) {

                                                        echo '<div class="mt-1">';
                                                        echo '<label><strong>Other Documents:</strong></label><br>';
                                                        foreach ($otherDocs as $doc) {
                                                            $resolved = resolveAttachmentPath($doc['path'], $created_on);
                                                            $statusIcon = getVerifyStatus($doc['status'], $doc['reason']);

                                                            if ($resolved) {
                                                                echo '<a href="' . $resolved . '" target="_blank" class="d-block text-primary" style="font-size:13px;">  ' . basename($doc['path']) . ' ' . $statusIcon . ' </a>';
                                                            } else {
                                                                echo '<span class="text-danger">' . basename($doc['path']) . ' - Not Found</span><br>';
                                                            }
                                                        }
                                                        echo '</div>';
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"> <?php echo wordwrap($remark, 40, "<br>", true); ?> </td>
                                        <td class="text-center">
                                            <?php echo !empty($patty_request_no)? htmlspecialchars($patty_request_no): '<span class="text-danger">Not Available</span>'; ?>
                                        </td>
                                        <td class="text-center text-danger"> <?php echo $db->formatIndianCurrencySP($amount, 1); ?> </td>
                                        <td>
                                            <button type="button" class="btn btn-tumblr btn-sm GetDetails2" onclick="getDetails2(<?php echo $expense_reasons; ?>,<?php echo $expense_reasons_subgroup; ?>)" style="cursor:not-help" data-toggle="modal" data-target="#exampleModalCenter"> Get Details </button>
                                        </td>
                                    </tr>
                                <?php
                                    $i++;
                                    $totaAmount += $amount;
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td class="text-danger" colspan="9" style="text-align: right;"><label class="m-0 p-0"> <?php echo $db->formatIndianCurrencySP($totaAmount, 1); ?> (<?php echo $db->AmountInWords($totaAmount) ?>)</label></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="panel panel-default" style="margin-bottom: 8px;"><!-- Orginal Expanditure Details (By The Creator) -->
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Original Expenditure Details (By The Creator)
                    </h5>
                </div>
                <div class="panel-body" style="padding: 5px;">
                    <div class="table-responsive fixed-table-container ">
                        <table class="table table-bordered table-fixed thead" id="example243" style="margin-bottom: 0px;">
                            <thead>
                                <tr>
                                    <th class="bg-dark">Sl. No</th>
                                    <th class="bg-dark">Expense Head </th>
                                    <th class="bg-dark">Head Sub Category </th>
                                    <th class="bg-dark">Expense Date </th>
                                    <th class="bg-dark">Attachment</th>
                                    <th class="bg-dark">Remark</th>
                                    <th class="bg-dark">Petty Cash Request No</th>
                                    <th class="bg-dark">Amount</th>
                                    <th class="bg-dark">Get Details</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                $i = 1;
                                $totaAmount = 0;

                                $directPayDetilsQ = mysqli_query($con, " SELECT x.id as JournalExpOrginlId, x.amount, x.attachment,x.patty_request_no, x.expense_reasons, x.expense_reasons_subgroup, x.exp_dt, x.remark, y.subtypenm, y.lnkwith, y.col_nm FROM exp_journal_expenditure_orginal x INNER JOIN fin_grouping_subtype y ON (x.expense_reasons=y.id) WHERE x.journal_id = '$jrnlExpentryId' ");

                                while ($row87 = mysqli_fetch_object($directPayDetilsQ)) {
                                    $JournalExpOrginlId = $row87->JournalExpOrginlId;
                                    $amount = $row87->amount;
                                    $expense_reasons = $row87->expense_reasons;
                                    $expense_reasons_subgroup = $row87->expense_reasons_subgroup;
                                    $exp_dt = $row87->exp_dt;
                                    $remark = !empty($row87->remark) ? htmlspecialchars($row87->remark) : 'Not Available';
                                    $subtypenm = $row87->subtypenm;
                                    $lnkwith = $row87->lnkwith;
                                    $col_nm = $row87->col_nm;
                                    $patty_request_no = $row87->patty_request_no;
                                    $attachment = $row87->attachment;

                                    if ($lnkwith != '' && $lnkwith !='Indivisual') {
                                        $subgroupReasonNm = $db->shownamefromidAlt("$col_nm", "$lnkwith", "id='$expense_reasons_subgroup'");
                                    } else {
                                        $subgroupReasonNm = $col_nm;
                                    }

                                    $attachments = [];

                                    if (!empty($attachment)) {
                                        $attachments[] = [
                                            'path' => $attachment,
                                            'status' => 0,
                                            'reason' => 'Not Found',
                                        ];
                                    }

                                    $attachQuery = mysqli_query($con, " SELECT x.id,x.attachment,x.verifyStatus,x.verifyReason FROM exp_journal_attachment x WHERE x.journal_id='$jrnlExpentryId' AND x.expenditure_id='$JournalExpOrginlId' ");

                                    while ($row34 = mysqli_fetch_object($attachQuery)) {

                                        $attachments[] = [
                                            'path' => $row34->attachment,
                                            'status' => $row34->verifyStatus,
                                            'reason' => $row34->verifyReason ?? 'Not Found',
                                        ];
                                    } ?>

                                    <tr>

                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center"><?php echo $subtypenm; ?></td>
                                        <td class="text-center">
                                            <?php echo !empty($subgroupReasonNm) ? $subgroupReasonNm : '<p style="color:red">Not Available</p>'; ?>
                                        </td>
                                        <td class="text-center"> <?php echo date('d-m-Y', strtotime($exp_dt)); ?> </td>
                                        <td class="text-center">
                                            <div class="attachment-section">
                                                <?php
                                                if (empty($attachments)) {
                                                    echo '<p class="text-danger">Not Available..</p>';
                                                }

                                                $images = [];
                                                $pdfs = [];
                                                $otherDocs = [];

                                                foreach ($attachments as $att) {

                                                    $path = trim($att['path']);
                                                    $status = $att['status'];
                                                    $reason = $att['reason'];
                                                    if (!$path) continue;
                                                    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                                    $data = [
                                                        'path' => $path,
                                                        'status' => $status,
                                                        'reason' => $reason,
                                                    ];

                                                    if (in_array($ext, ['jpeg', 'jpg', 'png', 'gif'])) {
                                                        $images[] = $data;
                                                    } elseif ($ext == 'pdf') {
                                                        $pdfs[] = $data;
                                                    } else {
                                                        $otherDocs[] = $data;
                                                    }
                                                } ?>

                                                <div class="imgDiv" style="display:flex;flex-wrap:wrap;gap:6px;max-width:628px;overflow:visible;">
                                                    <?php
                                                    foreach ($images as $img) {
                                                        $resolved = resolveAttachmentPath($img['path'], $created_on);
                                                        $statusIcon = getVerifyStatus($img['status'], $img['reason']);

                                                        echo '<div style="width:150px;height:95px;border:1px solid #ccc;border-radius:5px;text-align:center;padding:3px;overflow:visible;position:relative;">';

                                                        if ($resolved) {
                                                            echo '<img src="' . $resolved . '" style="width:100%;height:76%;object-fit:cover;">';
                                                            echo '<a href="' . $resolved . '" download style="display:block;font-size:12px;color:blue;margin-top:2px;"> <i class="fa fa-download fa-lg"></i> ' . $statusIcon . ' </a>';
                                                        } else {
                                                            echo '<div style="padding:10px;color:red;font-size:12px;">Image Not Found</div>';
                                                        }
                                                        echo '</div>';
                                                    }  ?>

                                                </div>

                                                <div class="mt-1">

                                                    <?php
                                                    if ($pdfs) {

                                                        echo '<label><strong>PDF :</strong></label><br>';
                                                        echo '<div style="display:flex;flex-wrap:wrap;gap:6px; max-width:620px;">';
                                                        foreach ($pdfs as $pdf) {

                                                            $resolved = resolveAttachmentPath($pdf['path'], $created_on);
                                                            $statusIcon = getVerifyStatus($pdf['status'], $pdf['reason']);
                                                            echo '<div style="border:1px solid #ccc;border-radius:5px;padding:5px;text-align:center;width:150px;">';
                                                            if ($resolved) {
                                                                echo '<a href="' . $resolved . '" download style="font-size:12px;color:blue;"> Download PDF ' . $statusIcon . ' </a>';
                                                            } else {
                                                                echo '<div style="padding:10px;color:red;font-size:12px;">PDF Not Found</div>';
                                                            }
                                                            echo '</div>';
                                                        }
                                                        echo '</div>';
                                                    } ?>

                                                    <?php
                                                    if ($otherDocs) {

                                                        echo '<div class="mt-1">';
                                                        echo '<label><strong>Other Documents:</strong></label><br>';
                                                        foreach ($otherDocs as $doc) {
                                                            $resolved = resolveAttachmentPath($doc['path'], $created_on);
                                                            $statusIcon = getVerifyStatus($doc['status'], $doc['reason']);

                                                            if ($resolved) {
                                                                echo '<a href="' . $resolved . '" target="_blank" class="d-block text-primary" style="font-size:13px;">  ' . basename($doc['path']) . ' ' . $statusIcon . ' </a>';
                                                            } else {
                                                                echo '<span class="text-danger">' . basename($doc['path']) . ' - Not Found</span><br>';
                                                            }
                                                        }
                                                        echo '</div>';
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"> <?php echo wordwrap($remark, 40, "<br>", true); ?> </td>
                                        <td class="text-center">
                                            <?php
                                            echo !empty($patty_request_no)? htmlspecialchars($patty_request_no) : '<span class="text-danger">Not Available</span>';
                                            ?>
                                        </td>
                                        <td class="text-center text-danger"> <?php echo $db->formatIndianCurrencySP($amount, 1); ?> </td>
                                        <td>
                                            <button type="button" class="btn btn-tumblr btn-sm GetDetails2" onclick="getDetails2(<?php echo $expense_reasons; ?>,<?php echo $expense_reasons_subgroup; ?>)" style="cursor:not-help" data-toggle="modal" data-target="#exampleModalCenter"> Get Details </button>
                                        </td>
                                    </tr>
                                <?php
                                    $i++;
                                    $totaAmount += $amount;
                                } ?>

                            </tbody>

                            <tfoot>
                                <tr>
                                    <td class="text-danger" colspan="9" style="text-align: right;"><label class="m-0 p-0"> <?php echo $db->formatIndianCurrencySP($totaAmount, 1); ?> (<?php echo $db->AmountInWords($totaAmount) ?>)</label></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="panel panel-default" style="margin-bottom: 8px;"> <!-- Expanditure Modification Details -->
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Modification Details By the Approvers
                    </h5>
                </div>
                <div class="panel-body" style="padding: 5px;">
                    <div class="table-responsive fixed-table-container ">
                        <table class="table table-bordered table-fixed thead" id="example237" style="margin-bottom: 0px;">
                            <thead>
                                <tr>
                                    <th class="bg-dark">Designation</th>
                                    <th class="bg-dark">Modify By</th>
                                    <th class="bg-dark">Expense Date</th>
                                    <th class="bg-dark">Expense Head</th>
                                    <th class="bg-dark">Sub Category</th>
                                    <th class="bg-dark">Petty Cash Request No</th>
                                    <th class="bg-dark">Amount</th>
                                    <th class="bg-dark">Total Amount</th>
                                    <th class="bg-dark">Modify On</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $hstry_details_q = mysqli_query($con, " SELECT h.*, e.fullname  FROM exp_jrnl_hstry h  INNER JOIN mstr_emp e ON h.modify_by = e.id  WHERE h.journal_id = '$jrnlExpentryId' ");

                                if (mysqli_num_rows($hstry_details_q) > 0) {
                                    while ($hstydata = mysqli_fetch_object($hstry_details_q)) {
                                        // Fetch appended history
                                        $append_q = mysqli_query($con, " SELECT a.*, s.subtypenm, s.col_nm, s.lnkwith   FROM exp_journal_append_hstry a  INNER JOIN fin_grouping_subtype s ON a.rsn = s.id  WHERE a.jid = '$jrnlExpentryId'  AND a.jrnl_hsty_id = '$hstydata->id' ");

                                        $expn_dt_list = [];
                                        $subtypenm_list = [];
                                        $subrsn_list = [];
                                        $amnt_list = [];
                                        $patty_request_list = [];

                                        while ($append = mysqli_fetch_object($append_q)) {
                                            if (!empty($append->exp_date) && $append->exp_date !== '0000-00-00') {
                                                $formattedDate = date('d-m-Y', strtotime($append->exp_date));
                                            } else {
                                                $formattedDate = 'Not Available';
                                            }

                                            $expn_dt_list[] = '<li>' . $formattedDate . '</li>';

                                            if (!empty($append->subtypenm)) {
                                                $subtypenm_list[] = '<li>' . htmlspecialchars($append->subtypenm) . '</li>';
                                            } else {
                                                $subtypenm_list[] = '<li>Not Available</li>';
                                            }
                                            if (empty($append->sub_rsn) || $append->sub_rsn == 0) {
                                                $subrsn_list[] = '<li>Not Available</li>';
                                            } else {
                                                $value = $db->shownamefromidAlt($append->col_nm, $append->lnkwith, "id='$append->sub_rsn'");
                                                $subrsn_list[] = '<li>' . htmlspecialchars($value) . '</li>';
                                            }
                                            if (!empty($append->amnt) && $append->amnt > 0) {
                                                $amnt_list[] = '<li>' . number_format($append->amnt, 2) . '</li>';
                                            } else {
                                                $amnt_list[] = '<li>Not Available</li>';
                                            }
                                            if (!empty($append->patty_request_no)) {
                                                $patty_request_list[] = '<li>' . htmlspecialchars($append->patty_request_no) . '</li>';
                                            } else {
                                                $patty_request_list[] = '<li>Not Available</li>';
                                            }
                                        } ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($hstydata->designation); ?></td>
                                            <td><?php echo htmlspecialchars($hstydata->fullname); ?></td>
                                            <td>
                                                <ul class="list-unstyled mb-0">
                                                    <?php echo implode('', $expn_dt_list); ?>
                                                </ul>
                                            </td>
                                            <td>
                                                <ul class="list-unstyled mb-0">
                                                    <?php echo implode('', $subtypenm_list); ?>
                                                </ul>
                                            </td>
                                            <td>
                                                <ul class="list-unstyled mb-0">
                                                    <?php echo implode('', $subrsn_list); ?>
                                                </ul>
                                            </td>
                                            <td>
                                                <ul class="list-unstyled mb-0">
                                                    <?php echo implode('', $patty_request_list); ?>
                                                </ul>
                                            </td>
                                            <td>
                                                <ul class="list-unstyled mb-0">
                                                    <?php echo implode('', $amnt_list); ?>
                                                </ul>
                                            </td>
                                            <td><?php echo number_format($hstydata->total_amount, 2); ?></td>
                                            <td><?php echo date('d-m-Y h:i:s A', strtotime($hstydata->updt_on)); ?></td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='9' class='text-center'><b>No Modification Made Yet !!!</b></td></tr>";
                                }
                                ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>

        <form action="" name="JrnlExpenseForm" id="JrnlExpenseForm" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
            <?Php
            // Write hear the get approver Details
            function isFinalApprover($orgId, $stage, $sessionid)
            {
                return ($orgId != "5" && $stage == "2" &&  in_array($sessionid, ["536", "1215"])) ||
                    ($orgId == "5" && $stage == "2" && $sessionid == "740") ||
                    ($stage == "9" && in_array($sessionid, ["1", "895", '42']));
            }


            $commempid = ($orgId == "5") ? ['740'] : ['536', '1215'];
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $test = $cnt = $ncnt = 0;
            $sectApprvrId=[];
            $sectApprvrName='';
            // Get approver IDs and names
            if ($emp_type == "0") {
                $frstApprvrId = $prj_co_id;
                $frstApprvrName = $prj_co_name;

                if ($dept_head_id == '1') {
                    $secsqlqwerty = mysqli_query($con, "SELECT id, fullname FROM mstr_emp WHERE id IN ('1','42')");
                    while ($secfetchqwerty = mysqli_fetch_object($secsqlqwerty)) {
                        $sectApprvrId[] = $secfetchqwerty->id;
                        $sectApprvrName = $secfetchqwerty->fullname;
                    }
                } else {
                    $sectApprvrId[] = $dept_head_id;
                    $sectApprvrName = $dept_head_name;
                }
            } else {
                if ($dept_head_id == '1') {
                    $secsqlqwerty = mysqli_query($con, "SELECT id, fullname FROM mstr_emp WHERE id IN ('1','42')");
                    while ($secfetchqwerty = mysqli_fetch_object($secsqlqwerty)) {
                        $sectApprvrId[] = $secfetchqwerty->id;
                        $sectApprvrName = $secfetchqwerty->fullname;
                    }
                } else {
                    $sectApprvrId[] = $dept_head_id;
                    $sectApprvrName = $dept_head_name;
                }
            }


            if ($is_new == '1') {
                $fetchqapprv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$jrnlExpentryId' ORDER BY `id` DESC"));
                // Approval stage logic
                if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $frstApprvrId == $sessionid) {
                    $test = 1;
                    $ncnt = 1;
                } elseif ($fetchqapprv->aprvl_stg == "1" && $emp_type == "0" && ($sectApprvrId == $sessionid || in_array($sessionid, $sectApprvrId))) {
                    $test = 2;
                    $ncnt = 1;
                } else if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "1" && ($sectApprvrId == $sessionid || in_array($sessionid, $sectApprvrId))) {
                    $test = 2;
                    $ncnt = "1";
                } else if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "1" && ($sectApprvrId == $sessionid || in_array($sessionid, $sectApprvrId))) {
                    $test = 2;
                    $ncnt = "1";
                } elseif (isFinalApprover($orgId, $fetchqapprv->aprvl_stg, $sessionid)) {
                    $test = 3;
                    $ncnt = 1;
                }
            } else {   // This section is not needed becuase from now allways new is generated but for the past refferenace i have keep on this below code but not usubale in current time
                $fetchqapprv = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId'"));

                // Approval logic
                if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $frstApprvrId == $sessionid) {
                    $test = 1;
                    $cnt = 1;
                } elseif ($fetchqapprv->depthd_status == "0" && ($sectApprvrId == $sessionid || in_array($sessionid, $sectApprvrId))) {
                    $test = 2;
                    $cnt = 1;
                } elseif ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && in_array($sessionid, $commempid)) {
                    $test = 3;
                    $cnt = 1;
                } elseif ($fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "1" && in_array($sessionid, ["1", "895", "42"])) {
                    $test = 3;
                    $ncnt = 1;
                }
            }

            ?>

            <?php if ($cnt == 1 || $ncnt == 1): ?>
                <div class="row">
                    <div class="panel panel-default" style="margin-bottom: 10px !important;"> <!-- Area of the Reverse mapping Approvals  -->
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <ul class="nav nav-tabs ">
                                        <li class="btn btn-github mr-1" onclick="callme('modifyApprove')">Modify Expanditure & Approve</li>
                                        <li class="btn btn-success mr-1" onclick="callme('approve')">Approve</li>
                                        <li class="btn btn-warning mr-1" onclick="callme('recheck')">Recheck</li>
                                        <li class="btn btn-danger mr-1" onclick="callme('reject')">Reject</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 ">
                                <div class="tab-content p-0" id="tab_cntent">
                                    <div class="tab-pane fade active in" id="approvel-pills">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <label for="approve">
                                                    <h5 class="fw-bolder m-0">Approver Message</h5>
                                                </label>
                                                <textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" placeholder="Mention Description"></textarea>
                                                <small class="text-danger error-msg" id="err-appr_msg"></small>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">

                                                <button type="submit" name="approve_submit" id="approve_Submit" onclick="return aprve(event)" class="btn btn-success mr-2 mt-4">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </form>
        <!-- End of approval and mdodification expense details JOurnal Expense  Form hear -->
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
                                    $result = mysqli_query($con, "SELECT * FROM `exp_journal_approval_new` WHERE `jrnl_id`='$jrnlExpentryId' ORDER BY id DESC");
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

                                $rejResults = mysqli_query($con, "SELECT * FROM exp_journal_approval_rej WHERE journal_id='$jrnlExpentryId' ORDER BY id DESC");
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
                                $final = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$jrnlExpentryId' ORDER BY id DESC");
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
                            $result = mysqli_query($con, "SELECT * FROM `exp_journal_approval_new` WHERE `jrnl_id`='$jrnlExpentryId' ORDER BY id DESC");
                            if ($result) {
                                $rowCount = mysqli_num_rows($result);
                                if ($rowCount > 0) { ?>
                                    <h5 class="fw-bolder m-1">
                                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Update Trail
                                    </h5>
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
                                            $result = mysqli_query($con, "SELECT * FROM `exp_journal_approval_new` WHERE `jrnl_id`='$jrnlExpentryId' ORDER BY id DESC");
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
        <?php
        if ($_SESSION['ERP_SESS_ID'] == 664) { ?>
            <a href="download_file.php?file=log.txt" class="btn btn-primary btn-xs" target="_blank"> Download LOG File </a>
        <?php
        }
        ?>
    </section>
</div>

<!-- /#page-wrapper -->

<?php require_once('../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<div id="Loader"></div>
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

<script>
    $(document).ready(function() {
        $('#backButton').on('click', navigateBack);
        $('.imgDiv').each(function() {
            let $imgs = $(this).find('img');
            ezoom.onInit($imgs, {
                hideControlBtn: false,
                onClose: function(result) {
                    console.log('Closed from', this, result);
                },
                onRotate: function(result) {
                    console.log('Rotated from', this, result);
                },
            });
        });

    });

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
</script>

<!-- Approval Script section -->
<script>
    function formSubmit(FormType) {
        var formElement = document.querySelector("form[name='JrnlExpenseForm']");
        var formData = new FormData(formElement); // Use form element to populate FormData

        var jrnlExpentryId = "<?php echo $jrnlExpentryId; ?>";
        var journlEntDt = "<?php echo $created_on; ?>";


        formData.append('actionType', 'formVerification');
        formData.append('formType', FormType);
        formData.append('jrnlExpentryId', jrnlExpentryId);
        formData.append('jrnlExpentryEntDate', journlEntDt);


        console.log([...formData]); // Log FormData content (converts FormData into an array to visualize)
        $.ajax({
            url: 'submission_hendling.php', // URL to handle the form
            type: 'POST',
            data: formData,
            contentType: false, // Important for file upload
            processData: false, // Important for file upload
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
                setTimeout(function() {
                    $("#Loader").html('');
                }, 1500);

                try {
                    response = JSON.parse(response); // Parse JSON response safely
                } catch (e) {
                    console.error("Invalid JSON response:", response);
                    Swal.fire({
                        position: "top",
                        icon: "error",
                        title: `Unexpected response from server : ${response}`,
                        showConfirmButton: true
                    }).then(() => navigateBack()); // Refresh on invalid response
                    return;
                }

                var msg = response.message;
                if (response.status === 'success') {
                    $("form[name='JrnlExpenseForm']")[0].reset();
                    Swal.fire({
                        position: "top",
                        icon: "success",
                        title: msg,
                        showConfirmButton: true,
                        timer: 5000
                    }).then(() => navigateBack()); // Redirect on success

                } else if (response.status === 'error') {
                    Swal.fire({
                        position: "top",
                        icon: "warning",
                        title: msg,
                        showConfirmButton: true,
                        timer: 5000
                    }).then(() => navigateBack()); // Refresh on error

                    console.log("Server Error Message:", response.errLog);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error submitting form:", xhr.responseText);
                Swal.fire({
                    position: "top",
                    icon: "error",
                    title: "There was an error submitting the form. Please try again.",
                    showConfirmButton: true
                }).then(() => navigateBack()); // Refresh on AJAX error
            }

        });
    }


    function callme(type) {
        if (type == 'modifyApprove') {
            $.ajax({
                url: "getDetailsofThis.php",
                method: "POST",
                data: {
                    action: 'GetExpanditureDtlsForEdit',
                    journlId: "<?php echo $jrnlExpentryId; ?>",
                    journlEntDt: "<?php echo $created_on; ?>",
                    prjNmValue: "<?php echo $projectID; ?>",
                    spjNmValue: "<?php echo $subprojectID; ?>",
                    ExpenseFor: "<?php echo $CreatedForNameID; ?>",
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    $("#Loader").html('');
                    $('#tab_cntent').html(data);
                    $(".select2").select2();
                    var TotalExpanditureRow = $("#rowCount").val();
                    CallDAteBlockConditoin(TotalExpanditureRow)
                }
            });

        } else {
            $.ajax({
                url: "modals.php",
                method: "POST",
                data: {
                    type: type
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    $("#Loader").html('');
                    var $tabContent = $('#tab_cntent');
                    $tabContent.empty();
                    var obj = JSON.parse(data);
                    $tabContent.html(obj['pgHtml']);
                }
            });
        }
    }

    // Generic validator function
    function validateMessageInput(inputId, errorId) {
        const $input = $('#' + inputId);
        const $error = $('#' + errorId);
        const msg = $input.val().trim();

        if (msg === '') {
            $input.css({
                'background-color': '#ffe8e8',
                'border-color': '#dc3545'
            });
            $error.text('Description is Required. Please provide here.').show();

            setTimeout(() => {
                $error.text('').hide();
                $input.css({
                    'background-color': '',
                    'border-color': ''
                });
            }, 5000);

            return false;
        }

        return true;
    }

    // Approve function
    function aprve(event) {
        event.preventDefault();
        if (!validateMessageInput('appr_msg', 'err-appr_msg')) return false;

        if (confirm("Are you sure you want to Approve?")) {
            formSubmit('ApproveSubmit');
        }
    }

    // Cancel function
    function cencel(event) {
        event.preventDefault();
        if (!validateMessageInput('cancel_rf', 'err-cancel_rf')) return false;

        if (confirm("Are you sure you want to Reject?")) {
            formSubmit('RejectSubmit');
        }
    }

    // Recheck function
    function reck(event) {
        event.preventDefault();
        if (!validateMessageInput('rechk_msg', 'err-rechk_msg')) return false;

        if (confirm("Are you sure you want to Recheck?")) {
            formSubmit('RecheckSubmit');
        }
    }


    let formSubmitted = false;
    document.getElementById('modiFyAppvSubmit').addEventListener('click', modifyApprove);

    function modifyApprove() {

        event.preventDefault();
        let isValid = true;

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
        if (!validateMessageInput('Modiappr_msg', 'err-Modiappr_msg')) isValid = false;
        if (isValid && !formSubmitted) {

            var confirmAction = confirm("Are you sure you want to Modify the Expanditure details and Approve ?");
            if (!confirmAction) {
                event.preventDefault(); // Cancel the default action if user cancels
            } else {
                $('#modiFyAppvSubmit').prop('disabled', true);
                event.preventDefault();
                formSubmit('UpdateWithApprove')
            }
        }



    }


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
            }
        ];

        // Function to apply error styles and reset them after a timeout
        function applyErrorStyles($input, $error, errorMessage, isSelect2) {
            // Apply error styles
            if (isSelect2) {
                $input.next('.select2-container').find('.select2-selection').addClass('is-invalid');
            } else {
                $input.css({
                    'background-color': '#ffe8e8',
                    'border-color': '#dc3545'
                });
            }

            // Show error message
            $error.text(errorMessage).show();

            // Reset styles and error message after 5 seconds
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

        rowFields.forEach(field => {
            const $input = $('#' + field.id);
            const $error = $('#err-' + field.id);
            const isSelect2 = $input.hasClass('select2');
            let errorMessage = '';

            const val = $input.val()?.trim();

            if (!val) {
                errorMessage = `${field.name} is required`;
            } else if (field.id.includes('amount') && (isNaN(val) || parseFloat(val) < 0)) {
                errorMessage = `${field.name} must be a valid number`;
            }

            // If there's an error, apply the error styles and show message
            if (errorMessage) {
                isValid = false;
                applyErrorStyles($input, $error, errorMessage, isSelect2);
            }

        });

        return isValid;
    }
</script>

<!-- Scritpt for get details dynamicly -->
<script>
    $(document).ready(function() {

        $(document).on('change', '.expenseHead', function() { // Get Sub Head Category Select field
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
                $row.find('.expenseHead').val('');
            }
        });

        $(document).on('change', '.expenseHeadSub', function() { // Get disbale Date selection 
            var $row = $(this).closest('tr'); // get the current row
            var SubheadId = $(this).val(); // get selected head ID
            var HeadId = $row.find('.expenseHead').val();

            var journalId = "<?php echo $jrnlExpentryId; ?>";
            var prjNmValue = "<?php echo $projectID; ?>";
            var spjNmValue = "<?php echo $subprojectID; ?>";
            var ExpenseFor = "<?php echo $CreatedForNameID; ?>";
            $("#modiFyAppvSubmit").attr("disabled", false);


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
                        ExpenseFor: ExpenseFor,
                        journlId: journalId,
                        action: 'BlockDateSelection'
                    },
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        $("#Loader").html('');
                        var journlEntDt = "<?php echo $created_on; ?>"; // Example: 15-01-2026
                        journlEntDt = journlEntDt.replace(/(\d{2})-(\d{2})-(\d{4})/, "$3-$2-$1");
                        var journalDate = new Date(journlEntDt); // JS date object
                        var specialMersion = new Date("2026-04-01");
                        let minDate;
                        if (journalDate <= specialMersion) {
                            minDate = null;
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
                $expenseDate.val('');
                $("#modiFyAppvSubmit").attr("disabled", true);
            }
        });

        $(document).on('click', '.GetDetails', function() {
            var $row = $(this).closest('tr'); // get the current row
            var HeadId = $row.find('.expenseHead').val();
            var expenseHeadSub = $row.find('.expenseHeadSub').val();
            var prjNmValue = "<?php echo $projectID; ?>";
            var spjNmValue = "<?php echo $subprojectID; ?>";
            var ExpenseFor = "<?php echo $CreatedForNameID; ?>";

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

        $(document).on('blur', '.amount', function() {
            const $input = $(this);
            const val = $input.val().trim();
            const id = $input.attr('id');
            const $errorBox = $('#err-' + id);

            if (val === '' || isNaN(val) || parseFloat(val) < 0) {
                $input.addClass('is-invalid').val('');
                $errorBox.text('Amount must be a valid Positive number.');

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

    });

    function CallDAteBlockConditoin(noOfExpanditureRow) {

        var journlEntDt = "<?php echo $created_on; ?>";
        var journalId = "<?php echo $jrnlExpentryId; ?>";
        var prjNmValue = "<?php echo $projectID; ?>";
        var spjNmValue = "<?php echo $subprojectID; ?>";
        var ExpenseFor = "<?php echo $CreatedForNameID; ?>";

        for (let i = 1; i <= noOfExpanditureRow; i++) {

            let rowIndex = i; // VERY IMPORTANT (closure fix)

            var HeadId = $("#expenseHead" + rowIndex).val();
            var SubheadId = $("#expenseHeadSub" + rowIndex).val();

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
                        action: 'BlockDateSelection',
                        // rowIndex: rowIndex // SEND ROW NUMBER
                    },

                    success: function(response) {
                        // rowIndex must be defined in your outer scope
                        let thisRow = rowIndex;
                        let $expDate = $("#expenseDate" + thisRow);
                        var journlEntDt = "<?php echo $created_on; ?>";

                        // validate format (optional but helpful)
                        if (!/^\d{2}-\d{2}-\d{4}$/.test(journlEntDt)) {
                            console.warn("created_on not in expected DD-MM-YYYY format:", journlEntDt);
                        }

                        // convert to YYYY-MM-DD for Date parsing
                        journlEntDt = journlEntDt.replace(/(\d{2})-(\d{2})-(\d{4})/, "$3-$2-$1");
                        var journalDate = new Date(journlEntDt);
                        journalDate.setHours(0, 0, 0, 0);

                        // cutoff date (same as your earlier logic)
                        var cutoff = new Date("2026-04-01");
                        cutoff.setHours(0, 0, 0, 0);

                        // compute minDate: null -> allow all past, or Date object for (journalDate - 30)
                        var minDate = null;
                        if (journalDate > cutoff) {
                            minDate = new Date(journalDate);
                            minDate.setDate(minDate.getDate() - 30);
                            minDate.setHours(0, 0, 0, 0);
                        }
                        var blockedDates = [];
                        try {
                            if (typeof response === "string" && response.trim() !== "") {
                                blockedDates = JSON.parse(response);
                            } else if (Array.isArray(response)) {
                                blockedDates = response;
                            }
                            if (!Array.isArray(blockedDates)) blockedDates = [];
                        } catch (e) {
                            console.warn("Blocked-dates parse failed, using empty array:", e, response);
                            blockedDates = [];
                        }

                        try {
                            $expDate.datepicker("destroy");
                        } catch (e) {}

                        $expDate.datepicker({
                            dateFormat: 'dd-mm-yy',
                            maxDate: journalDate, // <-- use the journal/expense date here
                            minDate: minDate, // either null or a Date object
                            beforeShowDay: function(date) {
                                var ymd = $.datepicker.formatDate('dd-mm-yy', date);
                                if (blockedDates.includes(ymd)) {
                                    return [false, 'ui-state-disabled', 'Blocked Date'];
                                }
                                return [true, ''];
                            },
                            showAnim: 'slideDown'
                        });

                        // Optional: if input already has value, validate and set it (same as earlier)
                        var existingVal = $expDate.val(); // expect dd-mm-YYYY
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
                                $expDate.datepicker('setDate', existingDate);
                                $("#err-expenseDate" + thisRow).text('');
                            } else {
                                $expDate.val('');
                                $("#err-expenseDate" + thisRow).text("Existing date not allowed by rules; please choose another date.");
                            }
                        }
                    }

                });

            }
        }
    }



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

<!-- Get Expenditure Details Script -->
<script>
    function getDetails2(headId, SubHeadid) {
        var HeadId = headId;
        var expenseHeadSub = SubHeadid;
        var prjNmValue = "<?php echo $projectID; ?>";
        var spjNmValue = "<?php echo $subprojectID; ?>";
        var ExpenseFor = "<?php echo $CreatedForNameID; ?>";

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
    }
    $(document).ready(function() {
        const today = new Date().toISOString().split('T')[0];
        const alertData = JSON.parse(localStorage.getItem("attachmentAlertData")) || {
            date: today,
            count: 0
        };

        if (alertData.date !== today) {
            alertData.date = today;
            alertData.count = 0;
            localStorage.setItem("attachmentAlertData", JSON.stringify(alertData));
        }

        if (alertData.count < 4) {
            Swal.fire({
                icon: "warning",
                title: "Attachment Verification Notice",
                width: "650px",
                html: `
                <div style="text-align:left;font-size:15px;line-height:1.6">
                    <p><b>Please note the attachment verification status displayed beside each file:</b></p>
                    <ul style="margin-left:18px">
                       <li>
                            <span style="color:green;font-weight:bold;font-size:16px;">✔ Valid</span> : The attachment was automatically verified and matched the required criteria.
                        </li>
                        <li>
                            <span style="color:red;font-weight:bold;font-size:16px;">✖ Invalid</span> : The attachment failed validation. To see the reason for the failure, please hover your mouse cursor over the 'Invalid' text.
                        </li>
                        <li>
                            <span style="color:#f0ad4e;font-weight:bold;font-size:16px;">⏳ Not Verified</span> : This attachment was not automatically validated (Validation is not yet available for this expense Head).
                        </li>
                    </ul>

                    <p style="margin-top:10px">
                        <b>Note :</b> The <b>Valid / Invalid</b> status is automatically determined based on the internal attachment structure defined for the respective <b>Expense Head </b>.
                    </p>
                </div>
            `,
                confirmButtonText: "OK, Understood",
                confirmButtonColor: "#3085d6"

            }).then((result) => {

                if (result.isConfirmed) {
                    alertData.count++;
                    localStorage.setItem(
                        "attachmentAlertData",
                        JSON.stringify(alertData)
                    );

                }
            });
        }
    });
</script>