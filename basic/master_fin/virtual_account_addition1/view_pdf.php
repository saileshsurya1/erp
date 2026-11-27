<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');
include('functions.php');
if (session_id() == "") {
    session_start();
}
$sessionid    = $_SESSION['ERP_SESS_ID'];

// ====================================================
// Fetching Records From Query
// ====================================================
$query        = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$history      = isset($_GET['history']) ? urldecode($_GET['history']) : '';
if (empty($query)) {
    die("Invalid input.");
}
if (empty($history)) {
    die("Invalid input.");
}
$statement              = mysqli_query($con, $query);
$history_statement      = mysqli_query($con, $history);
if (!$statement) {
    die("Error in query: " . mysqli_error($con));
}
if (!$history_statement) {
    die("Error in history query: " . mysqli_error($con));
}
$total_data = mysqli_num_rows($statement);
$row        = mysqli_fetch_object($statement);

// ====================================================
// PDF RELETED 
// ====================================================
$mpdf       = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h4 align="center" class="bold">Virtual Account Addition Details</h4>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();

// ====================================================
// Status
// ====================================================
$table     = 'fin_beneficiary_virtual_accunt_apvl';
$fieldname = 'benficary_acunt_id';
$refid     = $row->id;
$getfield  = "remarks";
$statuscol = 'act_status';
/* function to get status */
$status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

// ====================================================
// IFSC OR SWIFT
// ====================================================
if (!empty($row->domtic_ifsc)) {
    $code = $row->domtic_ifsc . " (IFSC)";
} elseif (!empty($row->swift_code)) {
    $code = $row->swift_code . " (SWIFT)";
} else {
    $code = 'Not Available';
}

// ==============================================================
// ============= PHONE , GSTIN , EMAIL , PAN  ===================
// ==============================================================
$details = getBeneficiaryPanEmailPhoneGst($con, $row->lnkwith, $row->beneficiary_id);
?>
<style>
    h4 {
        color: darkred;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
    }

    .color {
        background-color: #b0ccc9ff;
    }

    .bold {
        font-weight: bold;
    }

    #stat {
        padding: 10px 0 0 0;
    }

    .details-box {
        border: 1px solid #000;
        width: 100%;
        border-collapse: collapse;
    }

    .details-box td {
        border: 1px solid #000;
        padding: 8px;
        vertical-align: top;
    }

    .label {
        font-weight: bold;
        width: 20%;
        background:  #b0ccc9ff;
    }

    .value {
        width: 30%;
    }
</style>
<div id="page_print">
    <div id="print_body">
        <div class="bold">Request Details :
            <div class="full_page">
                <table class="details-box">
                    <tr>
                        <td class="label">Request No</td>
                        <td class="value"><?= $row->req_no ?: 'Not Available'; ?></td>

                        <td class="label">Sub Type</td>
                        <td class="value"><?= $row->subtype_name ?: 'Not Available'; ?></td>
                    </tr>

                    <tr>
                        <td class="label">Beneficiary Name</td>
                        <td class="value"><?= $row->beneficiary_nm ?: 'Not Available'; ?></td>

                        <td class="label">Phone Number</td>
                        <td class="value"><?= $details['phone_no'] ?: 'Not Available'; ?></td>
                    </tr>

                    <tr>
                        <td class="label">PAN / TAN</td>
                        <td class="value"><?= $details['pan_tan'] ?: 'Not Available'; ?></td>

                        <td class="label">GSTIN</td>
                        <td class="value"><?= $details['gstin'] ?: 'Not Available'; ?></td>
                    </tr>

                    <tr>
                        <td class="label">Email</td>
                        <td class="value"><?= $details['email'] ?: 'Not Available'; ?></td>

                        <td class="label">Bank Name</td>
                        <td class="value"><?= $row->bank_name ?: 'Not Available'; ?></td>
                    </tr>

                    <tr>
                        <td class="label">Account Number</td>
                        <td class="value"><?= $row->finbnk_accunt ?: 'Not Available'; ?></td>

                        <td class="label">Finance Account No</td>
                        <td class="value"><?= $row->finbnkacunt_num ?: 'Not Available'; ?></td>
                    </tr>

                    <tr>
                        <td class="label">Branch Name</td>
                        <td class="value"><?= $row->finbnk_brnch ?: 'Not Available'; ?></td>

                        <td class="label">IFSC Code</td>
                        <td class="value"><?= $row->finbnk_ifsc ?: 'Not Available'; ?></td>
                    </tr>

                    <tr>
                        <td class="label">Prefix</td>
                        <td class="value"><?= $row->prefix ?: 'Not Available'; ?></td>

                        <td class="label">Virtual Account</td>
                        <td class="value"><?= $row->account_no ?: 'Not Available'; ?></td>
                    </tr>

                    <tr>
                        <td class="label">Bulk Import</td>
                        <td class="value"><?= ($row->import_type == 1) ? 'Yes' : 'No'; ?></td>

                        <td class="label">Status</td>
                        <td class="value"><?= $status; ?></td>
                    </tr>

                    <tr>
                        <td class="label">Created By</td>
                        <td class="value"><?= getAllemployeedetails($con, $row->created_by, 1); ?></td>

                        <td class="label">Created On</td>
                        <td class="value"><?= date(getdateformat($con) . ' H:i:s', strtotime($row->creation_on)); ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="bold" id="stat">Approval Trail :
            <div class="full_page">
                <table border="1">
                    <thead>
                        <tr class="color">
                            <th>Sl.NO</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action By</th>
                            <th class="text-center">Message</th>
                            <th class="text-center">Trail Date and Time</th>
                            <th class="text-center">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        if (mysqli_num_rows($history_statement) > 0) {
                            while ($row = mysqli_fetch_object($history_statement)) { ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $row->remarks; ?></td>
                                    <td><?php echo getAllemployeedetails($con, $row->aprvl_id, 1); ?></td>
                                    <td><?php echo $row->msg; ?></td>
                                    <td><?php echo date(getdateformat($con) . ' H:i:s', strtotime($row->updated_on)); ?></td>
                                    <td><?php echo $row->ip_address; ?></td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td>No Records Found</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('virtual_account_ddition_report_' . date("dmYHis") . '.pdf', 'D');
exit();
?>