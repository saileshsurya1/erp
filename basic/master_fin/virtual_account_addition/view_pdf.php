<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/vendor/autoload.php");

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


if ($row->acc_typ == '1') {

    $sql_bank = mysqli_query($con, "SELECT cifno, bnkname, branch, ifsc FROM fin_bank WHERE id = '$row->bnkname'");
} elseif ($row->acc_typ == '2') {

    $sql_bank = mysqli_query($con, "SELECT NULL AS cifno, bnkname, bnkbranchnm AS branch, ifsc FROM fin_work_capital WHERE id = '$row->bnkname'");
}

$bank_row = mysqli_fetch_object($sql_bank);

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'c',
    'format' => 'A4',
    'orientation' => 'L',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 16,
    'margin_bottom' => 16,
    'margin_header' => 8,
    'margin_footer' => 8,
    'default_font' => 'Arial',
    'default_font_size' => 9,
]);
$mpdf->SetHTMLHeader('<div style="text-align: center; color: #8B0000; font-size: 16px; font-weight: bold;">Virtual Account Addition Details</div>');
$mpdf->SetFooter('<div style="text-align: center; font-size: 9px;">Page {PAGENO}</div>');
$mpdf->SetWatermarkImage("123.jpg", 0.15, 'F');
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImgBehind = true;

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
</style>
<div id="page_print">
    <div id="print_body">
        <div class="bold">Request Details :
            <div class="full_page">
                <table border="1">
                    <thead>
                        <tr class="color">
                            <th>Request No</th>
                            <th>SubType</th>
                            <th>Beneficiary Name</th>
                            <th>Account Type</th>
                            <th>Account Name</th>
                            <th>Account Number</th>
                            <th>Bank Name</th>
                            <th>Branch Name</th>
                            <th>IFSC Code</th>
                            <th>CIF Number</th>
                            <th>Virtual Account Number</th>
                            <th>Bulk Import</th>
                            <th>Created By</th>
                            <th>Created On</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td><?php echo !empty($row->req_no) ? htmlspecialchars($row->req_no) : 'Not Available'; ?></td>

                            <td><?php echo !empty($row->subtype_name) ? htmlspecialchars($row->subtype_name) : 'Not Available'; ?></td>

                            <td><?php echo !empty($row->beneficiary_nm) ? htmlspecialchars($row->beneficiary_nm) : 'Not Available'; ?></td>

                            <td>
                                <?php
                                if ($row->acc_typ == '1') {
                                    echo 'Bank Account';
                                } elseif ($row->acc_typ == '2') {
                                    echo 'Working Capital';
                                } else {
                                    echo 'Not Available';
                                }
                                ?>
                            </td>

                            <td><?php echo !empty($row->account_name) ? htmlspecialchars($row->account_name) : 'Not Available'; ?></td>

                            <td><?php echo !empty($row->acc_num) ? htmlspecialchars($row->acc_num) : 'Not Available'; ?></td>

                            <td><?php echo !empty($bank_row->bnkname) ? htmlspecialchars($bank_row->bnkname) : 'Not Available'; ?></td>

                            <td><?php echo !empty($bank_row->branch) ? htmlspecialchars($bank_row->branch) : 'Not Available'; ?></td>

                            <td><?php echo !empty($bank_row->ifsc) ? htmlspecialchars($bank_row->ifsc) : 'Not Available'; ?></td>

                            <td><?php echo !empty($bank_row->cifno) ? htmlspecialchars($bank_row->cifno) : 'Not Available'; ?></td>

                            <td><?php echo !empty($row->account_no) ? htmlspecialchars($row->account_no) : 'Not Available'; ?></td>

                            <td><?php echo ($row->import_type == '1') ? 'Yes' : 'No'; ?></td>

                            <td><?php echo !empty($row->created_by) ? htmlspecialchars(getAllemployeedetails($con, $row->created_by, 1)) : 'Not Available'; ?></td>

                            <td>
                                <?php echo !empty($row->creation_on) ? htmlspecialchars(date(getdateformat($con) . ' H:i:s', strtotime($row->creation_on))) : 'Not Available'; ?>
                            </td>

                            <td><?php echo !empty($status) ? htmlspecialchars($status) : 'Not Available'; ?></td>
                        </tr>
                    </tbody>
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