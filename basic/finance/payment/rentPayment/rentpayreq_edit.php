<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../new_header.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('../../reverseMaping/RentEmiFinanceService.php');
// $rentEmiService = new RentEmiFinanceService($con);


$sessionid = $_SESSION['ERP_SESS_ID'];

if (isset($_GET['id'])) {
    $payrqId = $_GET['id'];
    $previous = $_GET['prv'];
} else {
    echo "<script>alert('Something Went Wrong please try after Some time or Contact Support Team !') history.back()</script>";
}
?>
<?php
$fetch = mysqli_query($con, "SELECT x.reqbyid, x.reqby, x.payreqfor,x.created_on, y.payreq_amt, x.empcode, y.pay_request_id, y.id as allpayid, y.organisation_id, y.pr_num, y.payreq_status, y.current_aprvl_stage, z.year, z.month, z.type, z.purpose, z.attachments, z.id as RentrqstId FROM `fin_payment_request` x INNER JOIN fin_all_pay_request y ON (x.id = y.pay_request_id) INNER JOIN fin_payment_request_rent z ON (x.id = z.payreq_id) WHERE x.id = '$payrqId'");

if (!$fetch) {
    die('Invalid Payment Request ID');
}
$row = mysqli_fetch_object($fetch);
$reqbyid              = $row->reqbyid;
$reqby                = $row->reqby;
$empcode              = $row->empcode;
$payreqfor            = $row->payreqfor;
$created_on           = $row->created_on;

$pay_request_id       = $row->pay_request_id;
$allpayid             = $row->allpayid;
$RentrqstId             = $row->RentrqstId;
$organisation_id      = $row->organisation_id;
$pr_num               = $row->pr_num;
$payreq_amt           = $row->payreq_amt;
$payreq_status        = $row->payreq_status;
$current_aprvl_stage  = $row->current_aprvl_stage;

$year                 = $row->year;
$month                = $row->month;
$type                 = $row->type;
$purpose              = $row->purpose;
$attachments          = $row->attachments;

if (!$row) {
    die('Invalid Payment Request ID');
}

?>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />

<title>Rent Payment Request</title>

<style>
    /* Ensure table body has a defined height for scrolling */
    @media screen and (max-width: 430px) {
        #wrapper {
            padding-top: 67px;
        }
    }


    .fixed-table-container {
        max-height: 300px;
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
        z-index: 2;
    }

.tfootStick {
    position: sticky;
    bottom: 0;
    background-color: #fff; /* Solid background is required to hide rows sliding underneath */
    z-index: 10;            /* Keeps it above the body rows */
    box-shadow: 0 -2px 5px rgba(0,0,0,0.1); /* Optional: adds a small shadow to separate from rows */
}

/* Specific fix for table cell borders in some browsers */
.tfootStick td, 
.tfootStick th {
    position: sticky;
    bottom: 0;
    background-color: inherit; 
}
    .fixed-table-container th,
    .fixed-table-container td {
        text-align: center;
        /* Horizontal center alignment */
        vertical-align: middle;
        /* Vertical center alignment */
        padding: 10px;
        /* Adds spacing */
        border: 1px solid #ddd;
        /* Optional: Adds border */
    }

    .required-label::after {
        content: " *";
        color: red;
        font-weight: bold;
    }

    .divFildPCl {
        /*padding-left: 0px !important;*/
        padding-bottom: 8px;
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


<div id="page-wrapper">
    <section>
        <!-- <section class="col-lg-12 top-sec p-1"> -->
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center"> Update Rent Payment Request
                    <span class="float-right list_icon mt-1">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <!-- Payment Request Panel -->
        <div class="row mb-3">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark text-white py-2 px-3">
                    <h5 class="fw-bold m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details
                    </h5>
                </div>

                <div class="panel-body" style="padding:8px !important">
                    <form name="form" method="post" id="request_form" class="forms-sample" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2 text-danger fw-bolder">
                                <strong>Payment Request No:</strong> <?php echo $pr_num; ?>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
                                <strong>Request By:</strong> <?php echo $reqby; ?>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2 ">
                                <strong>Request By Empcode:</strong> <?php echo $empcode; ?>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
                                <strong>Created On:</strong> <?php echo date('d-m-Y H:i:s A', strtotime($created_on)); ?>
                            </div>
                        </div>

                        <!-- Attachments -->
                        <div class="row">
                            <div class="col-lg-12">
                                <label><strong>Attachments:</strong></label> (If you want to Update the Attachment then Please select your attachment)
                                <div id="imgDiv" style="display: flex; flex-wrap: wrap; gap: 10px;">
                                    <?php
                                    $paths = explode(",", $attachments);
                                    $images = [];
                                    $pdfs = [];
                                    $otherDocs = [];

                                    foreach ($paths as $path) {
                                        $path = trim($path);
                                        if (!empty($path)) {
                                            $fileInfo = pathinfo($path);
                                            $extension = strtolower($fileInfo['extension']);

                                            if (in_array($extension, ['jpeg', 'jpg', 'png', 'gif'])) {
                                                $images[] = $path;
                                            } elseif ($extension === 'pdf') {
                                                $pdfs[] = $path;
                                            } elseif (in_array($extension, ['xls', 'xlsx', 'doc', 'docx'])) {
                                                $otherDocs[] = $path;
                                            }
                                        }
                                    }

                                    // Display images
                                    foreach ($images as $path) {
                                        echo '<div style="width: 150px; height: 100px; border: 1px solid #ccc; border-radius: 5px; overflow: hidden;">';
                                        echo '<img src="../uploads/rentpayment/' . $path . '" alt="Image" style="width: 100%; height: 100%; object-fit: cover;">';
                                        echo '</div>';
                                    }

                                    echo '</div><div class="mt-1">';

                                    // Display PDFs
                                    if (!empty($pdfs)) {
                                        echo '<label><strong>PDFs:</strong></label><br>';
                                        foreach ($pdfs as $path) {
                                            echo '<a href="../uploads/rentpayment/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                                        }
                                    }

                                    // Display other docs
                                    if (!empty($otherDocs)) {
                                        echo '<label><strong>Other Documents:</strong></label><br>';
                                        foreach ($otherDocs as $path) {
                                            echo '<a href="../uploads/rentpayment/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <!-- End Attachments -->
                        <div class="row">
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="orgnstn">Organisation <span style="color:red">*</span></label>
                                <select class="form-control select2" name="OrgNmid" id="OrgNmid">
                                    <option value=""> - Select Organisation - </option>
                                    <?php
                                    $gtorgnm = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='$organisation_id' LIMIT 1");

                                    if ($fthorgnm = mysqli_fetch_object($gtorgnm)) {
                                        echo "<option value='" . $fthorgnm->id . "' selected>" . $fthorgnm->organisation . "</option>";
                                    }

                                    $orgqr = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`!='$organisation_id' ORDER BY `organisation` ASC");
                                    while ($fthorg = mysqli_fetch_object($orgqr)) {
                                        echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-OrgNmid"></small>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="year" class="required-label">Payment Year</label>
                                <select name="year" class="form-control select2" id="year">
                                    <option value=""> -Select Year -</option>
                                    <?php
                                    for ($i = date('Y'); $i > 2000; $i--) {
                                        $selected = ($i == $year) ? 'selected' : '';
                                        echo "<option value='$i' $selected>$i</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-year"></small>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="month" class="required-label">Payment Month</label>
                                <select name="month" class="form-control select2" id="month">
                                    <option value="">--Select--</option>
                                    <option value="01" <?= ($month == '01') ? 'selected' : '' ?>>January</option>
                                    <option value="02" <?= ($month == '02') ? 'selected' : '' ?>>February</option>
                                    <option value="03" <?= ($month == '03') ? 'selected' : '' ?>>March</option>
                                    <option value="04" <?= ($month == '04') ? 'selected' : '' ?>>April</option>
                                    <option value="05" <?= ($month == '05') ? 'selected' : '' ?>>May</option>
                                    <option value="06" <?= ($month == '06') ? 'selected' : '' ?>>June</option>
                                    <option value="07" <?= ($month == '07') ? 'selected' : '' ?>>July</option>
                                    <option value="08" <?= ($month == '08') ? 'selected' : '' ?>>August</option>
                                    <option value="09" <?= ($month == '09') ? 'selected' : '' ?>>September</option>
                                    <option value="10" <?= ($month == '10') ? 'selected' : '' ?>>October</option>
                                    <option value="11" <?= ($month == '11') ? 'selected' : '' ?>>November</option>
                                    <option value="12" <?= ($month == '12') ? 'selected' : '' ?>>December</option>
                                </select>
                                <small class="text-danger error-msg" id="err-month"></small>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="rntType" class="required-label">Rent Type</label>
                                <select name="rntType" class="form-control select2" id="rntType">
                                    <option value="">---Select Rent Type ---</option>
                                    <?php
                                    $selectedType = isset($type) ? $type : '';
                                    if (!empty($selectedType)) {
                                        echo "<option value='$selectedType' selected>$selectedType</option>";
                                    }

                                    $rnt_type = mysqli_query($con, "SELECT DISTINCT `rent_type` FROM `rent_approval` WHERE `status` = '1'");
                                    while ($typ_ftch = mysqli_fetch_object($rnt_type)) {
                                        echo "<option value='" . $typ_ftch->rent_type . "'>" . $typ_ftch->rent_type . "</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-rntType"></small>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="rntPrpse" class="required-label">Rent Purpose</label>
                                <select name="RntPurpose" class="form-control select2" id="RntPurpose">
                                    <option value="">---Select Rent Purpose---</option>
                                    <?php
                                    $selectedPurpose = isset($purpose) ? $purpose : '';
                                    if (!empty($selectedPurpose)) {
                                        echo "<option value='$selectedPurpose' selected>$selectedPurpose</option>";
                                    }

                                    $rnt_pr = mysqli_query($con, "SELECT DISTINCT `purpose` FROM `rent_approval` WHERE `status` = '1'");
                                    while ($pr_ftch = mysqli_fetch_object($rnt_pr)) {
                                        echo "<option value='" . $pr_ftch->purpose . "'>" . $pr_ftch->purpose . "</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-RntPurpose"></small>
                            </div>

                            <div class="col-lg-6 col-sm-6 col-xs-12 divFildPCl">
                                <label for="attachments" class="required-label text-danger">
                                    Attachment (PDF, Images, Word, Excel) Do you Want to Update the Attachment ?
                                </label>
                                <input type="file" name="attachments[]" id="attachments" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.doc,.docx">
                                <small class="text-danger error-msg" id="err-attachments"></small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12 divFildPCl">
                                <div class="table-responsive fixed-table-container mt-3" id="rent-details-output" style="max-height:512px!important;">
                                    <table class="table table-bordered table-fixed thead" style="margin-bottom: 0px;">
                                        <thead>
                                            <tr>
                                                <th class="bg-dark">✔</th>
                                                <th class="bg-dark">Rent Code</th>
                                                <th class="bg-dark">Rent EMI Code</th>
                                                <th class="bg-dark">EMI Date</th>
                                                <th class="bg-dark">Rent Client</th>
                                                <th class="bg-dark">Project</th>
                                                <th class="bg-dark">Sub Project</th>
                                                <th class="bg-dark">EMI Amount</th>
                                                <th class="bg-dark">Paid Amount</th>
                                                <th class="bg-dark">In-process Amount</th>
                                                <th class="bg-dark">Balance</th>
                                                <th class="bg-dark">Payment Option</th>
                                                <th class="bg-dark">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-tbody">
                                            <?php
                                            $editDetails = []; // safety initialization (does NOT change logic)

                                            $query = "SELECT   x.id AS RentEntid,  x.owner_id,  x.prj_id,  x.sp_id,  x.rent_code,  y.id AS EmiCodeId,  y.rent_emi_code,  y.day,  y.month,  y.year,  y.tot_EMI_Value,  a.pname,  b.spname,  f.companynm FROM rent_entry_details x INNER JOIN rent_emi_details y  ON x.unique_id = y.unique_id LEFT JOIN prj_project a     ON x.prj_id = a.id LEFT JOIN prj_subproject b     ON x.sp_id = b.id LEFT JOIN prj_creditor f     ON f.id = x.owner_id     AND f.group_subtype = '73' WHERE x.org_id = '$organisation_id'      AND y.year = '$year'      AND y.month = '$month'      AND x.requirement = '$type'      AND x.purpose  = '$purpose'      AND x.is_renew = '0'      AND x.ent_status = '1'      AND y.emi_Status IN ('0','2','3') ORDER BY x.id DESC";

                                            $result = mysqli_query($con, $query);

                                            if (!$result) {
                                                echo 'Query Error: ' . mysqli_error($con);
                                                exit;
                                            }

                                            $detailsEnt = mysqli_query($con, "SELECT x.id,x.rent_emi_code,x.paymentType,x.rate,x.client as rentVendorId, y.id AS rentEmiID  FROM fin_payment_request_rent_details x   INNER JOIN rent_emi_details y ON x.rent_emi_code = y.rent_emi_code  WHERE x.payreq_id = '$pay_request_id'");

                                            while ($result23 = mysqli_fetch_object($detailsEnt)) {
                                                $editDetails[$result23->rentEmiID] = [
                                                    'type'   => $result23->paymentType,
                                                    'amount' => $result23->rate
                                                ];
                                            }

                                            while ($row = mysqli_fetch_assoc($result)) {

                                                $summary = getInvoiceAndJoAmountsCashWise($con,$row['owner_id'],$row['rent_emi_code'],$row['EmiCodeId'], $pay_request_id);
                                                
                                                //  return [
                                                //     'RentVendorName' => $RentVendorName,
                                                //     'totalEmiValue' => $totalEmiValue,
                                                //     'TotRntCodeWiseImpsAmnt' => $TotRntCodeWiseImpsAmnt,
                                                //     'AssignApvAmountRnetEMi' => $AssignApvAmountRnetEMi,
                                                //     'balanceamntRentEmiWise' => $balanceamntRentEmiWise,
                                                //     'TotPendingBnkImprt' => $TotPendingBnkImprt,
                                                //     'AssignPendingAmountRnetEMi' => $AssignPendingAmountRnetEMi,
                                                //     'PendingRentAmount' => $PendingRentAmount,       // <-- Returned for Drill-Down
                                                //     'PendingAdvRentAmount' => $PendingAdvRentAmount, // <-- Returned for Drill-Down
                                                //     'debug_ledger' => $debug_ledger
                                                // ];
    

                                                $hasEdit        = isset($editDetails[$row['EmiCodeId']]);
                                                $checked        = $hasEdit ? 'checked' : '';
                                                $fullChecked    = ($hasEdit && $editDetails[$row['EmiCodeId']]['type'] == '1') ? 'checked' : '';
                                                $partialChecked = ($hasEdit && $editDetails[$row['EmiCodeId']]['type'] == '0') ? 'checked' : '';
                                                $amountVal      = ($hasEdit && isset($editDetails[$row['EmiCodeId']]['amount'])) ? $editDetails[$row['EmiCodeId']]['amount'] : '';
                                                $readonly       = ($partialChecked) ? '' : 'readonly';

                                                echo '
                                        <tr data-id="' . $row['EmiCodeId'] . '">
                                            <td>
                                                <input type="checkbox" class="row-check" data-id="' . $row['EmiCodeId'] . '" name="payments[' . $row['EmiCodeId'] . '][checked]" ' . $checked . '>
                                            </td>

                                            <td>' . $row['rent_code'] . '
                                                <input type="hidden" name="payments[' . $row['EmiCodeId'] . '][rent_code]" value="' . $row['rent_code'] . '">
                                            </td>

                                            <td>' . $row['rent_emi_code'] . '
                                                <input type="hidden" name="payments[' . $row['EmiCodeId'] . '][rent_emi_code]" value="' . $row['rent_emi_code'] . '">
                                            </td>

                                            <td>' . $row['day'] . '-' . $row['month'] . '-' . $row['year'] . '</td>
                                            <td>' . $row['companynm'] . '</td>
                                            <td>' . $row['pname'] . '</td>
                                            <td>' . $row['spname'] . '</td>

                                            <td class="rent-amount" data-full="' . $summary['totalEmiValue'] . '">
                                                ' . number_format($summary['totalEmiValue'], 2) . '
                                            </td>

                                            <td>' . number_format($summary['AssignApvAmountRnetEMi'], 2) . '</td>
                                            <td>' . number_format($summary['TotRntCodeWiseImpsAmnt'], 2) . '</td>

                                            <td class="rent-amount-balance" data-full="' . $summary['balanceamntRentEmiWise'] . '">
                                                ' . number_format($summary['balanceamntRentEmiWise'], 2) . '
                                            </td>

                                            <td>
                                                <label>
                                                    <input type="radio" class="payment-option" name="payments[' . $row['EmiCodeId'] . '][option]" value="full" data-id="' . $row['EmiCodeId'] . '" ' . ($checked ? '' : 'disabled') . ' ' . $fullChecked . '> Full
                                                </label>

                                                <label>
                                                    <input type="radio" class="payment-option" name="payments[' . $row['EmiCodeId'] . '][option]" value="partial" data-id="' . $row['EmiCodeId'] . '" ' . ($checked ? '' : 'disabled') . ' ' . $partialChecked . '> Partial
                                                </label>
                                            </td>

                                            <td>
                                                <input type="text" class="form-control payment-amount" name="payments[' . $row['EmiCodeId'] . '][amount]" data-id="' . $row['EmiCodeId'] . '" value="' . $amountVal . '" ' . $readonly . '>
                                            </td>
                                        </tr>';
                                            }
                                            ?>
                                        </tbody>



                                        <tfoot class="tfootStick bg-dark">
                                            <tr>
                                                <th colspan="10" class="text-end">
                                                    <small class="required-label text-danger">In above There is only Pending EMI are Present</small><br>
                                                    <strong>Grand Total</strong>
                                                </th>
                                                <th colspan="3" class="text-end">
                                                    <div class="input-group">
                                                        <span class="input-group-addon" id="grand_totalsIGN">₹</span>
                                                        <input type="text" id="grand_total" name="grand_total" class="form-control text-danger" value="<?php echo $payreq_amt; ?>" readonly>
                                                    </div>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <small class="text-danger error-msg" id="err-grand_total" style="text-align:right;display:block"></small>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12 divFildPCl">
                                <label for="reqmsg">Message <span style="color:red">*</span></label>
                                <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"></textarea>
                                <small class="text-danger error-msg" id="err-reqmsg"></small>
                            </div>
                            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <input type="submit" name="paysbmt" id="paysbmt" value="Update" class="btn btn-success mr-2" style="margin-top: 15px; float: right; display: block;">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- Reverse mapping approval history taril  -->
        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail
                    </h5>
                </div>
                <div class="panel-body" style="padding: 5px;">
                    <div class="table-responsive fixed-table-container ">
                        <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
                            <thead>
                                <tr>
                                    <th class="bg-dark">Sl.NO</th>
                                    <th class="bg-dark">Remark</th>
                                    <th class="bg-dark">Action By</th>
                                    <th class="bg-dark">Message/Instructions</th>
                                    <th class="bg-dark">Date</th>
                                    <th class="bg-dark">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;

                                $revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname  FROM fin_payreq_aprvl_msg x, mstr_emp y  WHERE x.stat_msg_by = y.id    AND x.payreqid = '$payrqId'  ORDER BY x.id DESC");

                                while ($gtmsg = mysqli_fetch_object($revmapHisTrail)) { ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td class="text-center"><?php echo $gtmsg->stage_remark; ?></td>
                                        <td><?php echo $gtmsg->fullname; ?></td>
                                        <td><?php echo $gtmsg->reqaprvlmsg; ?></td>
                                        <td><?php echo date('d-m-Y H:i:s A', strtotime($gtmsg->created_on)); ?></td>
                                        <td><?php echo $gtmsg->ipaddress; ?></td>
                                    </tr>
                                <?php
                                    $i++;
                                }
                                ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Reverse mapping histtory trail code -->

        <div id="Loader"></div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>

<!-- Form validatin Script -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Validation and Navigate Back and Form submission -->
<script>
    $(document).ready(function() {
        $('#backButton').on('click', navigateBack);
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });
    });
    function navigateBack(event) {
        if (event) event.preventDefault();
        var previousPageURLs = sessionStorage.getItem('previousPageURLdrpay');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = '../mngmypayreq.php';
            } else if ($previous == 'lst2') {
                $redirectUrl = '../mngpayrequest.php';
            } else if ($previous == 'lst3') {
                $redirectUrl = '../../Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
            } else {
                $redirectUrl = '../mngmypayreq.php';
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }
    }
    $(document).ready(function() {
        $('#reqAmnt').on('blur', function() {
            const val = $(this).val().trim();

            if (val === '' || isNaN(val) || parseFloat(val) < 0) {
                $(this).addClass('is-invalid');
                $(this).val(''); // Auto-clear invalid value
                $("#err-reqAmnt").text(`You have entered an invalid number: ${val}`);
            } else {
                $(this).removeClass('is-invalid');
                $("#err-reqAmnt").text('');
            }
        });


        let formSubmitted = false;

        $('#request_form').on('submit', function(e) {
            e.preventDefault();
            if (formSubmitted) return; // Prevent duplicate submission

            let isValid = true;

            const requiredFields = ['OrgNmid', 'year', 'month', 'rntType', 'RntPurpose', 'reqmsg', 'grand_total'];

            requiredFields.forEach(id => {
                const field = $('#' + id);
                const val = field.val()?.trim();
                const errMsg = $('#err-' + id);

                const isInvalidAmount = field.attr('name')?.toLowerCase().includes('grand_total') && (isNaN(val) || parseFloat(val) < 0);
                const isEmpty = val === '' || val === null;

                if (isEmpty || isInvalidAmount) {
                    isValid = false;
                    errMsg.text('This field is required and must be valid.');
                    field.addClass('is-invalid');

                    if (field.hasClass('select2')) {
                        field.next('.select2-container').find('.select2-selection').addClass('is-invalid');
                    }

                    setTimeout(() => {
                        errMsg.text('');
                        field.removeClass('is-invalid');
                        if (field.hasClass('select2')) {
                            field.next('.select2-container').find('.select2-selection').removeClass('is-invalid');
                        }
                    }, 5000);
                }
            });

            if (!validateAttachments()) {
                isValid = false;
            }

            // Validate reqAmnt < Blnce and > 0
            const grand_total = parseFloat($('#grand_total').val());


            if (isNaN(grand_total) || grand_total <= 0) {
                isValid = false;
                const field = $('#grand_totalsIGN');
                $('#err-grand_total').text('Requested amount must be greater than 0.');
                field.addClass('is-invalid');
                setTimeout(() => {
                    $('#err-grand_total').text('');
                    field.removeClass('is-invalid');
                }, 5000);
            }


            if (isValid) {
                formSubmitted = true;
                $('#paysbmt').prop('disabled', true); // disable submit button

                const formData = new FormData(this);
                formData.append('formType', 'UpdatePayEntry');
                formData.append('payreqid', '<?php echo $payrqId; ?>');
                formData.append('allpayid', '<?php echo $allpayid; ?>');
                formData.append('RentrqstId', '<?php echo $RentrqstId; ?>');
                // AJAX submission
                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/finance/payment/NewrentPayment/SubmissionHendling.php', // Replace with your actual PHP handler
                    method: 'POST',
                    data: formData,
                    processData: false, // Important!
                    contentType: false, // Important!
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        setTimeout(function() {
                            $("#Loader").html('');
                        }, 1500);
                        var msg = response.message;
                        console.log(msg)
                        try {
                            response = JSON.parse(response); // Parse JSON response safely
                        } catch (e) {
                            console.error("Invalid JSON response:", response);
                            Swal.fire({
                                position: "top",
                                icon: "error",
                                title: `Unexpected response from server : ${response}`,
                                showConfirmButton: true
                            }); // Refresh on invalid response
                            return;
                        }

                        var msg = response.message;
                        if (response.status === 'success') {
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

        });


    });

    function validateAttachments() {
        const files = $('#attachments')[0].files;
        const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'xls', 'xlsx', 'doc', 'docx'];
        const maxTotalSize = 8 * 1024 * 1024; // 8MB

        let totalSize = 0;
        let isValid = true;
        let errorMsg = "";

        if (files.length > 0) {
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const ext = file.name.split('.').pop().toLowerCase();

                if (!allowedExtensions.includes(ext)) {
                    errorMsg = "Invalid file type: " + file.name;
                    isValid = false;
                    break;
                }

                totalSize += file.size;
            }

            if (isValid && totalSize > maxTotalSize) {
                errorMsg = "Total attachment size must not exceed 8MB.";
                isValid = false;
            }
        }

        if (!isValid) {
            $('#err-attachments').text(errorMsg);
            $('#attachments').addClass('is-invalid');
            setTimeout(() => {
                $('#err-attachments').text('');
                $('#attachments').removeClass('is-invalid');
            }, 5000);

        } else {
            $('#err-attachments').text("");
            $('#attachments').removeClass('is-invalid');
        }

        return isValid;
    }
</script>

<!-- Dynamicly call script -->
<script>
    $(document).ready(function() {
        $(document).on('change', '#OrgNmid, #year, #month, #rntType, #RntPurpose', function() {

            var org = $('#OrgNmid').val();
            var year = $('#year').val();
            var month = $('#month').val();
            var type = $('#rntType').val();
            var purp = $('#RntPurpose').val();

            if (!org || !year || !month || !type || !purp) {
                $('#table-tbody').html(`<tr id="empty-row"><td colspan="13" class="text-danger fw-bolder text-center">Please select all the fields above to see the Rent EMI Payment Details </td></tr>`);
                calculateGrandTotal();
                return;
            }
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/NewrentPayment/getRentEmiDetails.php",
                type: 'POST',
                data: {
                    action: 'getRentEmiDetails',
                    payType:'Rentpay',
                    OrgNmid: org,
                    year: year,
                    month: month,
                    rntType: type,
                    RntPurpose: purp,
                    EditId: "<?php echo $pay_request_id; ?>"
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(response) {

                    $("#Loader").html('');
                    $("#empty-row").remove();

                    // IMPORTANT: this keeps all rows
                    $('#table-tbody').empty().append($.trim(response));
                    calculateGrandTotal();
                }
            });

        });


        $(document).on('change', '.row-check', function() {

            let id = $(this).data('id');
            let isChecked = this.checked;

            $('input[name="payments[' + id + '][option]"]')
                .prop('disabled', !isChecked)
                .prop('checked', false);

            $('input[name="payments[' + id + '][amount]"]')
                .val('')
                .prop('readonly', true);

            calculateGrandTotal();
        });

        $(document).on('change', '.payment-option', function() {

            let id = $(this).data('id');
            let row = $('tr[data-id="' + id + '"]');
            let balance = parseFloat(row.find('.rent-amount-balance').data('full')) || 0;

            if (this.value === 'full') {
                row.find('.payment-amount').val(balance.toFixed(2)).prop('readonly', true);
            } else {
                row.find('.payment-amount').val('').prop('readonly', false);
            }

            calculateGrandTotal();
        });

        $(document).on('input blur', '.payment-amount', function() {
            calculateGrandTotal();
        });

        function calculateGrandTotal() {
            let total = 0;
            let items = $('.payment-amount');

            if (items.length === 0) {
                $('#grand_total').val('0.00');
                return;
            }

            items.each(function() {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    total += val;
                }
            });

            $('#grand_total').val(total.toFixed(2));
        }
        
        
        $(document).on('blur', '.payment-amount', function() {
            let $input = $(this);
            let rawVal = $input.val();

            // Allow only digits and one decimal point
            rawVal = rawVal.replace(/[^0-9.]/g, '');

            // Remove extra decimal points
            const parts = rawVal.split('.');
            if (parts.length > 2) {
                rawVal = parts[0] + '.' + parts.slice(1).join('');
            }
            // Remove leading zeros (but keep 0.12 type)
            rawVal = rawVal.replace(/^0+(?!\.)/, '');

            // Prepend 0 if starts with '.'
            if (rawVal.startsWith('.')) {
                rawVal = '0' + rawVal;
            }
            let val = parseFloat(rawVal);
            const id = $input.data('id');
            const maxAmount = parseFloat($('tr[data-id="' + id + '"] .rent-amount-balance').data('full'));

            // Handle invalid or negative input
            if (isNaN(val) || val < 0) {
                $input.val('');
            } else if (val > maxAmount) {
                $input.val(maxAmount.toFixed(2));
            } else {
                $input.val(val.toFixed(2));
            }

            calculateGrandTotal(); // Recalculate total if needed
        });

    })
</script>